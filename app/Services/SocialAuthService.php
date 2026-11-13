<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Security\Hash;
use App\Core\Session;
use App\Models\User;
use App\Repositories\NotificationRepository;
use App\Repositories\UserRepository;
use App\Services\Admin\SettingService;
use App\Services\Mail\MailService;
use Exception;

class SocialAuthService extends BaseService
{
    private UserRepository $userRepository;
    private AuthService $authService;
    private MailService $mailService;
    private SettingService $settingService;

    // Google OAuth 2.0 Endpoints
    private const GOOGLE_AUTH_URL     = 'https://accounts.google.com/o/oauth2/v2/auth';
    private const GOOGLE_TOKEN_URL    = 'https://oauth2.googleapis.com/token';
    private const GOOGLE_USERINFO_URL = 'https://www.googleapis.com/oauth2/v3/userinfo';

    // Facebook Graph API OAuth Endpoints
    private const FACEBOOK_AUTH_URL     = 'https://www.facebook.com/v19.0/dialog/oauth';
    private const FACEBOOK_TOKEN_URL    = 'https://graph.facebook.com/v19.0/oauth/access_token';
    private const FACEBOOK_USERINFO_URL = 'https://graph.facebook.com/v19.0/me';

    public function __construct(
        ?UserRepository $userRepository = null,
        ?AuthService $authService = null,
        ?MailService $mailService = null,
        ?SettingService $settingService = null
    ) {
        $this->userRepository = $userRepository ?? new UserRepository();
        $this->authService    = $authService ?? new AuthService();
        $this->mailService    = $mailService ?? new MailService();
        $this->settingService = $settingService ?? SettingService::getInstance();
    }

    /**
     * Check if a social provider is enabled in admin settings or config.
     */
    public function isEnabled(string $provider): bool
    {
        $provider = strtolower(trim($provider));
        if ($provider === 'google') {
            $setting = $this->settingService->get('google_auth_enabled');
            if ($setting !== null && $setting !== '') {
                return (string) $setting === '1';
            }
            return (bool) config('services.google.enabled', true);
        }

        if ($provider === 'facebook') {
            $setting = $this->settingService->get('facebook_auth_enabled');
            if ($setting !== null && $setting !== '') {
                return (string) $setting === '1';
            }
            return (bool) config('services.facebook.enabled', true);
        }

        return false;
    }

    /**
     * Check if client credentials (ID & Secret) are configured for provider.
     */
    public function isConfigured(string $provider): bool
    {
        $credentials = $this->getCredentials($provider);
        return !empty($credentials['client_id']) && !empty($credentials['client_secret']);
    }

    /**
     * Retrieve credentials prioritizing Admin DB Settings over .env / config.
     */
    public function getCredentials(string $provider): array
    {
        $provider = strtolower(trim($provider));

        if ($provider === 'google') {
            $clientId = (string) ($this->settingService->get('google_client_id') ?: config('services.google.client_id', ''));
            $clientSecret = (string) ($this->settingService->get('google_client_secret') ?: config('services.google.client_secret', ''));
            $redirectUri = (string) config('services.google.redirect_uri', url('/auth/google/callback'));

            return [
                'client_id'     => trim($clientId),
                'client_secret' => trim($clientSecret),
                'redirect_uri'  => trim($redirectUri),
            ];
        }

        if ($provider === 'facebook') {
            $clientId = (string) ($this->settingService->get('facebook_client_id') ?: config('services.facebook.client_id', ''));
            $clientSecret = (string) ($this->settingService->get('facebook_client_secret') ?: config('services.facebook.client_secret', ''));
            $redirectUri = (string) config('services.facebook.redirect_uri', url('/auth/facebook/callback'));

            return [
                'client_id'     => trim($clientId),
                'client_secret' => trim($clientSecret),
                'redirect_uri'  => trim($redirectUri),
            ];
        }

        return ['client_id' => '', 'client_secret' => '', 'redirect_uri' => ''];
    }

    /**
     * Build Google OAuth 2.0 Authorization URL with CSRF protection state.
     */
    public function getGoogleAuthUrl(string $mode = 'login'): string
    {
        $credentials = $this->getCredentials('google');
        $state = bin2hex(random_bytes(32));

        Session::set('oauth_state', $state);
        Session::set('oauth_provider', 'google');
        Session::set('oauth_mode', $mode);

        // If credentials are not configured, return sandbox mock login endpoint
        if (empty($credentials['client_id'])) {
            return url('/auth/sandbox?provider=google&state=' . urlencode($state) . '&mode=' . urlencode($mode));
        }

        $params = [
            'client_id'     => $credentials['client_id'],
            'redirect_uri'  => $credentials['redirect_uri'],
            'response_type' => 'code',
            'scope'         => 'openid email profile',
            'access_type'   => 'online',
            'state'         => $state,
            'prompt'        => 'select_account',
        ];

        return self::GOOGLE_AUTH_URL . '?' . http_build_query($params);
    }

    /**
     * Build Facebook OAuth Authorization URL with CSRF protection state.
     */
    public function getFacebookAuthUrl(string $mode = 'login'): string
    {
        $credentials = $this->getCredentials('facebook');
        $state = bin2hex(random_bytes(32));

        Session::set('oauth_state', $state);
        Session::set('oauth_provider', 'facebook');
        Session::set('oauth_mode', $mode);

        // If credentials are not configured, return sandbox mock login endpoint
        if (empty($credentials['client_id'])) {
            return url('/auth/sandbox?provider=facebook&state=' . urlencode($state) . '&mode=' . urlencode($mode));
        }

        $params = [
            'client_id'     => $credentials['client_id'],
            'redirect_uri'  => $credentials['redirect_uri'],
            'response_type' => 'code',
            'scope'         => 'email,public_profile',
            'state'         => $state,
        ];

        return self::FACEBOOK_AUTH_URL . '?' . http_build_query($params);
    }

    /**
     * Validate OAuth CSRF State Token.
     */
    public function validateState(?string $state): bool
    {
        $savedState = Session::get('oauth_state');
        if (empty($state) || empty($savedState) || !hash_equals((string) $savedState, (string) $state)) {
            return false;
        }

        return true;
    }

    /**
     * Handle Google OAuth Callback.
     */
    public function handleGoogleCallback(string $code, string $state): array
    {
        if (!$this->validateState($state)) {
            return $this->error('Security validation failed: invalid OAuth state. Please try again.', 403);
        }

        // Clean state
        Session::remove('oauth_state');
        $credentials = $this->getCredentials('google');

        // Check for mock sandbox code (used in local development or automated testing)
        if (str_starts_with($code, 'mock_') || empty($credentials['client_id'])) {
            return $this->handleMockCallback('google', $code);
        }

        // 1. Exchange authorization code for access token
        $tokenResponse = $this->makeHttpRequest(self::GOOGLE_TOKEN_URL, 'POST', [
            'code'          => $code,
            'client_id'     => $credentials['client_id'],
            'client_secret' => $credentials['client_secret'],
            'redirect_uri'  => $credentials['redirect_uri'],
            'grant_type'    => 'authorization_code',
        ]);

        if (empty($tokenResponse['access_token'])) {
            $err = $tokenResponse['error_description'] ?? $tokenResponse['error'] ?? 'Failed to exchange authorization token with Google';
            return $this->error('Google Authentication Error: ' . $err, 400);
        }

        $accessToken = $tokenResponse['access_token'];

        // 2. Fetch User Profile
        $profile = $this->makeHttpRequest(
            self::GOOGLE_USERINFO_URL,
            'GET',
            [],
            ['Authorization: Bearer ' . $accessToken]
        );

        if (empty($profile['sub']) || empty($profile['email'])) {
            return $this->error('Failed to retrieve verified email profile from Google.', 400);
        }

        $googleId = (string) $profile['sub'];
        $email    = strtolower(trim((string) $profile['email']));
        $name     = trim((string) ($profile['name'] ?? explode('@', $email)[0]));
        $avatar   = !empty($profile['picture']) ? (string) $profile['picture'] : null;

        return $this->processSocialUser('google', $googleId, $email, $name, $avatar);
    }

    /**
     * Handle Facebook OAuth Callback.
     */
    public function handleFacebookCallback(string $code, string $state): array
    {
        if (!$this->validateState($state)) {
            return $this->error('Security validation failed: invalid OAuth state. Please try again.', 403);
        }

        // Clean state
        Session::remove('oauth_state');
        $credentials = $this->getCredentials('facebook');

        // Check for mock sandbox code
        if (str_starts_with($code, 'mock_') || empty($credentials['client_id'])) {
            return $this->handleMockCallback('facebook', $code);
        }

        // 1. Exchange authorization code for access token
        $tokenUrl = self::FACEBOOK_TOKEN_URL . '?' . http_build_query([
            'client_id'     => $credentials['client_id'],
            'client_secret' => $credentials['client_secret'],
            'redirect_uri'  => $credentials['redirect_uri'],
            'code'          => $code,
        ]);

        $tokenResponse = $this->makeHttpRequest($tokenUrl, 'GET');

        if (empty($tokenResponse['access_token'])) {
            $err = $tokenResponse['error']['message'] ?? 'Failed to obtain access token from Facebook';
            return $this->error('Facebook Authentication Error: ' . $err, 400);
        }

        $accessToken = $tokenResponse['access_token'];

        // 2. Fetch User Profile with picture
        $profileUrl = self::FACEBOOK_USERINFO_URL . '?' . http_build_query([
            'fields'       => 'id,name,email,picture.type(large)',
            'access_token' => $accessToken,
        ]);

        $profile = $this->makeHttpRequest($profileUrl, 'GET');

        if (empty($profile['id'])) {
            return $this->error('Failed to retrieve profile data from Facebook.', 400);
        }

        $facebookId = (string) $profile['id'];
        $name       = trim((string) ($profile['name'] ?? 'Facebook User'));
        // If Facebook does not return an email (rare, e.g. phone-only Facebook accounts), generate a secure synthetic identity
        $email      = !empty($profile['email'])
            ? strtolower(trim((string) $profile['email']))
            : 'fb_' . $facebookId . '@ubuyee-social.internal';

        $avatar = null;
        if (!empty($profile['picture']['data']['url'])) {
            $avatar = (string) $profile['picture']['data']['url'];
        }

        return $this->processSocialUser('facebook', $facebookId, $email, $name, $avatar);
    }

    /**
     * Unified processor for social accounts (linking, auto-registration, session login).
     */
    public function processSocialUser(
        string $provider,
        string $providerId,
        string $email,
        string $name,
        ?string $avatar = null
    ): array {
        $email = strtolower(trim($email));
        $provider = strtolower(trim($provider));

        // 1. Check if user already exists by provider ID
        $user = $this->userRepository->findByProvider($provider, $providerId);
        $isNewUser = false;

        if ($user) {
            // Update avatar if provided and not already set
            if (!empty($avatar) && empty($user->avatar)) {
                $this->userRepository->updateProfile((int) $user->id, ['avatar' => $avatar]);
                $user = $this->userRepository->find((int) $user->id);
            }
        } else {
            // 2. Check if user exists by email (Account Linking Flow)
            $existingByEmail = $this->userRepository->findByEmail($email);

            if ($existingByEmail) {
                // Link social account to existing user
                $this->userRepository->linkSocialAccount((int) $existingByEmail->id, $provider, $providerId, $avatar);
                $user = $this->userRepository->find((int) $existingByEmail->id);
            } else {
                // 3. New User Registration Flow
                $isNewUser = true;

                // Generate secure random fallback password hash for OAuth accounts
                $randomPasswordHash = Hash::make(bin2hex(random_bytes(24)));

                $createData = [
                    'name'              => !empty($name) ? $name : ucfirst($provider) . ' Member',
                    'email'             => $email,
                    'original_email'    => $email,
                    'password'          => $randomPasswordHash,
                    'avatar'            => $avatar,
                    'auth_provider'     => $provider,
                    'status'            => 'active',
                    'email_verified_at' => date('Y-m-d H:i:s'),
                ];

                if ($provider === 'google') {
                    $createData['google_id'] = $providerId;
                } elseif ($provider === 'facebook') {
                    $createData['facebook_id'] = $providerId;
                }

                $newUserId = $this->userRepository->create($createData);
                $user = $this->userRepository->find($newUserId);

                // Dispatch Admin Notification for new social signup
                try {
                    $notifRepo = new NotificationRepository();
                    $notifRepo->createNotification(
                        null,
                        'account',
                        'New Social Registration (' . ucfirst($provider) . ')',
                        "Customer {$user->name} ({$user->email}) signed up via {$provider}.",
                        "/admin/customers/{$newUserId}"
                    );
                } catch (\Throwable $e) {
                    // Non-blocking
                }
            }
        }

        // 1. Dispatch Customer In-App Welcome Notification to User Panel (if not already received)
        try {
            $notifRepo = new NotificationRepository();
            $hasWelcomeNotif = false;

            // Check if user has already received a welcome notification
            $existingNotifs = $notifRepo->getByUserId((int) $user->id, 20);
            foreach ($existingNotifs as $notif) {
                $nTitle = is_object($notif) ? ($notif->title ?? '') : ($notif['title'] ?? '');
                if (stripos($nTitle, 'Welcome') !== false) {
                    $hasWelcomeNotif = true;
                    break;
                }
            }

            if ($isNewUser || !$hasWelcomeNotif) {
                $storeName = function_exists('setting')
                    ? (string) (setting('store_name') ?: config('app.name', 'ubuyee'))
                    : config('app.name', 'ubuyee');
                $customerName = !empty($user->name) ? (string) $user->name : 'Member';

                $notifRepo->createNotification(
                    (int) $user->id,
                    'system',
                    "Welcome to {$storeName}!",
                    "Hello {$customerName}, welcome aboard! We are thrilled to have you with us. Your account is active and verified via " . ucfirst($provider) . ".",
                    '/account'
                );
            }
        } catch (\Throwable $e) {
            // Non-blocking
        }

        // 2. Dispatch Official Welcome Email (template: customer/welcome from Admin SMTP & Email Engine)
        try {
            $emailLogRepo = new \App\Repositories\EmailLogRepository();
            $hasSentWelcomeEmail = false;

            // Check if welcome email has already been successfully sent to this customer
            $sentLogs = $emailLogRepo->getLogs([
                'search' => (string) $user->email,
                'template' => 'customer/welcome',
                'status' => 'sent',
            ], 1);
            if (!empty($sentLogs)) {
                $hasSentWelcomeEmail = true;
            }

            if ($isNewUser || !$hasSentWelcomeEmail) {
                $this->mailService->sendWelcome((string) $user->email, (string) $user->name);
            }
        } catch (\Throwable $e) {
            // Non-blocking
        }

        // Account status guard checks
        if ($user->isBanned()) {
            return $this->error('Your account has been suspended. Please contact customer support.', 403);
        }

        if (!$user->isActive()) {
            return $this->error('Your account is currently inactive. Please contact customer support.', 403);
        }

        // 4. Establish Session
        $this->authService->establishSession($user);

        return $this->success([
            'user'       => $user,
            'is_new'     => $isNewUser,
            'provider'   => $provider,
        ], $isNewUser
            ? 'Account registered and logged in successfully with ' . ucfirst($provider) . '!'
            : 'Welcome back, ' . htmlspecialchars((string) $user->name, ENT_QUOTES, 'UTF-8') . '!'
        );
    }

    /**
     * Mock Sandbox Handler for developer simulation & automated tests.
     */
    public function handleMockCallback(string $provider, string $code): array
    {
        $mockData = Session::get('oauth_mock_data');
        Session::remove('oauth_mock_data');

        if (!empty($mockData) && is_array($mockData)) {
            $providerId = $mockData['provider_id'] ?? 'mock_' . $provider . '_' . time();
            $email      = $mockData['email'] ?? 'mock.' . $provider . '.' . time() . '@ubuyee-demo.com';
            $name       = $mockData['name'] ?? 'Demo ' . ucfirst($provider) . ' User';
            $avatar     = $mockData['avatar'] ?? null;
        } else {
            // Default mock values
            $providerId = 'mock_' . $provider . '_' . substr(md5($code), 0, 16);
            $email      = 'test.' . $provider . '@example.com';
            $name       = 'Demo ' . ucfirst($provider) . ' Customer';
            $avatar     = null;
        }

        return $this->processSocialUser($provider, $providerId, $email, $name, $avatar);
    }

    /**
     * HTTP Request Helper with curl and JSON decoding.
     */
    private function makeHttpRequest(string $url, string $method = 'GET', array $params = [], array $headers = []): ?array
    {
        $ch = curl_init();

        if (strtoupper($method) === 'POST') {
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));
        } else {
            $fullUrl = !empty($params) ? $url . '?' . http_build_query($params) : $url;
            curl_setopt($ch, CURLOPT_URL, $fullUrl);
        }

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);

        $defaultHeaders = ['Accept: application/json'];
        curl_setopt($ch, CURLOPT_HTTPHEADER, array_merge($defaultHeaders, $headers));

        $response = curl_exec($ch);
        $errCode = curl_errno($ch);
        $errMsg  = curl_error($ch);
        curl_close($ch);

        if ($errCode || $response === false) {
            return ['error' => 'cURL Error (' . $errCode . '): ' . $errMsg];
        }

        $decoded = json_decode((string) $response, true);
        return is_array($decoded) ? $decoded : ['raw' => $response];
    }
}
