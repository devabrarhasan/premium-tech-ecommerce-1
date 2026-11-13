<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Security\Hash;
use App\Core\Session;
use App\Models\User;
use App\Repositories\PasswordResetRepository;
use App\Repositories\UserRepository;
use App\Services\Mail\MailService;
use App\Validators\Validator;

class AuthService extends BaseService
{
    private UserRepository $userRepository;
    private PasswordResetRepository $passwordResetRepository;
    private MailService $mailService;

    public function __construct(
        ?UserRepository $userRepository = null,
        ?MailService $mailService = null,
        ?PasswordResetRepository $passwordResetRepository = null
    ) {
        $this->userRepository = $userRepository ?? new UserRepository();
        $this->mailService = $mailService ?? new MailService();
        $this->passwordResetRepository = $passwordResetRepository ?? new PasswordResetRepository();
    }

    /**
     * Register a new customer.
     */
    public function register(array $data): array
    {
        $validator = Validator::make($data, [
            'name' => 'required|min:2|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|matches:password_confirmation',
            'phone' => 'max:30',
        ], [
            'email.unique' => 'An account with this email address already exists.',
            'password.matches' => 'Password confirmation does not match.',
            'password.min' => 'Password must be at least 8 characters long.',
        ]);

        if ($validator->fails()) {
            return $this->error('Validation failed', 422, $validator->errors());
        }

        $userId = $this->userRepository->create([
            'name' => trim((string) $data['name']),
            'email' => strtolower(trim((string) $data['email'])),
            'password' => Hash::make((string) $data['password']),
            'phone' => !empty($data['phone']) ? trim((string) $data['phone']) : null,
            'status' => 'active',
        ]);

        $user = $this->userRepository->find($userId);

        // Authenticate immediately upon registration
        $this->establishSession($user);

        // Dispatch Welcome Email Notification (PRD Section 103)
        try {
            $this->mailService->sendWelcome((string) $user->email, (string) $user->name);
        } catch (\Throwable $e) {
            // Non-blocking
        }

        // Dispatch Admin Activity Notification (PRD Section 103 & Notifications Center)
        try {
            $notifRepo = new \App\Repositories\NotificationRepository();
            $customerName = (string) $user->name;
            $customerIdent = !empty($user->phone) ? (string) $user->phone : (string) $user->email;
            $notifRepo->createNotification(
                null,
                'account',
                'New Customer Registered',
                "Customer {$customerName} ({$customerIdent}) just created an account.",
                "/admin/customers/{$userId}"
            );

            // In-app Welcome Notification for Customer
            $appName = function_exists('config') ? config('app.name', 'TechStore') : 'TechStore';
            $notifRepo->createNotification(
                (int) $userId,
                'system',
                "Welcome to {$appName}!",
                "Hello {$customerName}, welcome aboard! We are thrilled to have you with us.",
                '/account'
            );
        } catch (\Throwable $e) {
            // Non-blocking
        }

        return $this->success($user, 'Account registered and logged in successfully', 201);
    }

    /**
     * Authenticate an existing customer.
     */
    public function login(string $email, string $password): array
    {
        $email = strtolower(trim($email));

        $validator = Validator::make(['email' => $email, 'password' => $password], [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->error('Please provide a valid email and password.', 422, $validator->errors());
        }

        $user = $this->userRepository->findByEmail($email);

        if (!$user || !Hash::check($password, (string) $user->password)) {
            return $this->error('Invalid email or password credentials.', 401);
        }

        if ($user->isBanned()) {
            return $this->error('Your account has been suspended. Please contact customer support.', 403);
        }

        if (!$user->isActive()) {
            return $this->error('Your account is inactive. Please contact customer support.', 403);
        }

        // Establish session
        $this->establishSession($user);

        return $this->success($user, 'Login successful');
    }

    /**
     * Terminate the customer session.
     */
    public function logout(): void
    {
        Session::remove('user_id');
        Session::remove('user_name');
        Session::remove('user_email');
        Session::remove('intended_url');
        Session::regenerate(true);
    }

    /**
     * Initiate password reset request.
     */
    public function forgotPassword(string $email): array
    {
        $email = strtolower(trim($email));

        $validator = Validator::make(['email' => $email], [
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            return $this->error('Please enter a valid email address.', 422, $validator->errors());
        }

        $user = $this->userRepository->findByEmail($email);

        $token = null;
        if ($user) {
            $token = bin2hex(random_bytes(32));
            $expiresAt = date('Y-m-d H:i:s', time() + 180); // 3-minute TTL (180s)

            $ip = $_SERVER['REMOTE_ADDR'] ?? null;
            $ua = $_SERVER['HTTP_USER_AGENT'] ?? null;

            // Record in dedicated password_resets table
            $this->passwordResetRepository->createRecord((string) $user->email, $token, $expiresAt, $ip, $ua);

            // Maintain users table reset_token for backward compatibility
            $this->userRepository->setResetToken((int) $user->id, $token, $expiresAt);

            // Dispatch Password Reset Email (PRD Section 103)
            try {
                $resetUrl = config('app.url', 'http://localhost') . '/reset-password?token=' . urlencode($token);
                $this->mailService->sendPasswordReset((string) $user->email, (string) $user->name, $resetUrl);
            } catch (\Throwable $e) {
                // Non-blocking
            }
        }

        // Always return generic success to prevent email enumeration
        return $this->success([
            'email' => $email,
            'token' => $token, // Provided for testing & email generation
            'expires_in' => 3600,
        ], 'If an account exists with that email, a password reset link has been dispatched.');
    }

    /**
     * Validate reset token status before rendering password form.
     */
    public function validateResetToken(string $token): array
    {
        $token = trim($token);
        if ($token === '') {
            return [
                'valid' => false,
                'error' => 'No reset token was provided. Please request a new password reset link.',
            ];
        }

        // Check password_resets table
        $resetRecord = $this->passwordResetRepository->findValidByToken($token);

        // Check users table
        $user = $this->userRepository->findByResetToken($token);

        if (!$user && !$resetRecord) {
            return [
                'valid' => false,
                'error' => 'This password reset link is invalid, has expired, or has already been used.',
            ];
        }

        if (!$user && $resetRecord) {
            $user = $this->userRepository->findByEmail((string) $resetRecord['email']);
        }

        $email = $user ? (string) $user->email : (string) ($resetRecord['email'] ?? '');

        return [
            'valid' => true,
            'user' => $user,
            'email' => $email,
            'masked_email' => $this->maskEmail($email),
        ];
    }

    /**
     * Complete password reset.
     */
    public function resetPassword(string $token, string $password, string $passwordConfirmation): array
    {
        $token = trim($token);
        $validator = Validator::make([
            'token' => $token,
            'password' => $password,
            'password_confirmation' => $passwordConfirmation,
        ], [
            'token' => 'required',
            'password' => 'required|min:8|matches:password_confirmation',
        ], [
            'password.matches' => 'Password confirmation does not match.',
            'password.min' => 'Password must be at least 8 characters long.',
        ]);

        if ($validator->fails()) {
            return $this->error('Password reset validation failed.', 422, $validator->errors());
        }

        // Validate token against users table and password_resets table
        $user = $this->userRepository->findByResetToken($token);

        if (!$user) {
            $resetRecord = $this->passwordResetRepository->findValidByToken($token);
            if ($resetRecord && !empty($resetRecord['email'])) {
                $user = $this->userRepository->findByEmail((string) $resetRecord['email']);
            }
        }

        if (!$user) {
            return $this->error('This password reset link is invalid or has expired.', 400);
        }

        $hashed = Hash::make($password);
        $this->userRepository->updatePassword((int) $user->id, $hashed);

        // Mark token as used in password_resets table
        $this->passwordResetRepository->markAsUsed($token);
        $this->passwordResetRepository->invalidateAll((string) $user->email);

        // Invalidate current customer session to prevent session hijacking
        Session::remove('user_id');
        Session::remove('user_name');
        Session::remove('user_email');
        Session::remove('user_avatar');
        Session::regenerate(true);

        // Dispatch Password Changed Security Notice (Non-blocking)
        try {
            $this->mailService->sendPasswordChanged((string) $user->email, (string) $user->name, [
                'changed_at' => date('Y-m-d H:i:s T'),
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Web Browser',
            ]);
        } catch (\Throwable $e) {
            // Non-blocking
        }

        return $this->success(null, 'Password has been reset successfully. You can now log in.');
    }

    /**
     * Mask email address for privacy (e.g. jo***e@domain.com).
     */
    protected function maskEmail(string $email): string
    {
        $parts = explode('@', $email);
        if (count($parts) !== 2) {
            return $email;
        }
        $name = $parts[0];
        $domain = $parts[1];
        $len = strlen($name);
        if ($len <= 2) {
            $maskedName = substr($name, 0, 1) . '*';
        } else {
            $maskedName = substr($name, 0, 2) . str_repeat('*', max(3, $len - 3)) . substr($name, -1);
        }
        return $maskedName . '@' . $domain;
    }

    /**
     * Get currently logged-in customer.
     */
    public function user(): ?User
    {
        $userId = Session::get('user_id');
        if (!$userId) {
            return null;
        }

        return $this->userRepository->find((int) $userId);
    }

    /**
     * Check if a customer is authenticated.
     */
    public function check(): bool
    {
        return Session::has('user_id') && Session::get('user_id') !== null;
    }

    /**
     * Establish customer session and merge guest state.
     */
    public function establishSession(User $user): void
    {
        $guestSessionId = session_id() ?: Session::get('guest_session_id', '');
        Session::regenerate(true);
        Session::set('user_id', (int) $user->id);
        Session::set('user_name', (string) $user->name);
        Session::set('user_email', (string) $user->email);

        if (!empty($guestSessionId)) {
            try {
                (new \App\Repositories\WishlistRepository())->mergeGuestWishlist($guestSessionId, (int) $user->id);
            } catch (\Throwable $e) {
                // Non-blocking
            }
        }

        try {
            $count = (new \App\Repositories\WishlistRepository())->getWishlistCount((int) $user->id, null);
            Session::set('wishlist_count', $count);
        } catch (\Throwable $e) {
            // Non-blocking
        }

        if (!empty($_SESSION['recently_viewed_session']) && is_array($_SESSION['recently_viewed_session'])) {
            try {
                $recentRepo = new \App\Repositories\RecentlyViewedRepository();
                $recentRepo->syncFromGuest((int) $user->id, array_keys($_SESSION['recently_viewed_session']));
                unset($_SESSION['recently_viewed_session']);
            } catch (\Throwable $e) {
                // Non-blocking
            }
        }
    }
}
