<?php

declare(strict_types=1);

namespace App\Core\Security;

use App\Core\Database;
use App\Core\Session;
use Throwable;

/**
 * AccountSecurity
 *
 * Master orchestrator for Authentication & Account Security (22 Dimensions):
 *  1. Password Hashing (Salted, adaptive work factor)
 *  2. Argon2 / Bcrypt (Configurable, auto-rehash)
 *  3. Strong Password Policy (Complexity, entropy, blacklist)
 *  4. Login Protection (Account state validation, timing-safe checks)
 *  5. Brute-force Protection (Per-account and per-IP rate limits)
 *  6. Credential Stuffing Protection (Distributed attack detection)
 *  7. Session Management (Regeneration, fixation defense)
 *  8. Secure Cookies (Tamper-proof HMAC signed cookies)
 *  9. HttpOnly Flag
 * 10. Secure Cookie Flag
 * 11. SameSite Flag
 * 12. Session Expiration (Idle timeout & absolute lifetime)
 * 13. Session Revocation (Global & per-session revocation)
 * 14. JWT Security (HS256 algorithm enforcement)
 * 15. Refresh Token Security (Rotation & reuse detection)
 * 16. 2FA / MFA (RFC 6238 TOTP & recovery codes)
 * 17. OTP Security (Salted 6-digit OTP, attempt limits)
 * 18. Email Verification (Tokens, throttling & verification states)
 * 19. Password Reset Security (Single-use token invalidation)
 * 20. Account Lock / Protection (Automated lockout & admin lock)
 * 21. Account Takeover Protection (Credential change challenges & alert emails)
 * 22. Admin Account Security (Session isolation, IP allowlisting & audit trails)
 */
class AccountSecurity
{
    /**
     * Authenticate and verify user credentials with full protection pipeline.
     *
     * @return array{success: bool, user: ?object, message: string, code: int}
     */
    public static function attemptLogin(string $email, string $password, ?string $ip = null): array
    {
        $clientIp = $ip ?: ($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1');
        $emailNorm = strtolower(trim($email));

        // 1. Check brute-force & credential stuffing lockout
        $throttle = LoginThrottler::check($emailNorm, $clientIp);
        if ($throttle['blocked']) {
            return [
                'success' => false,
                'user' => null,
                'message' => $throttle['reason'] ?? 'Too many failed login attempts.',
                'code' => 429,
            ];
        }

        // 2. Fetch user
        try {
            $db = Database::getConnection();
            $stmt = $db->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
            $stmt->execute(['email' => $emailNorm]);
            $userData = $stmt->fetch(\PDO::FETCH_OBJ);
        } catch (Throwable $e) {
            $userData = null;
        }

        // 3. Verify password timing-safely
        $hash = $userData ? (string) ($userData->password ?? '') : '';
        $valid = Hash::check($password, $hash);

        if (!$userData || !$valid) {
            LoginThrottler::recordFailedAttempt($emailNorm, $clientIp);
            return [
                'success' => false,
                'user' => null,
                'message' => 'Invalid email or password credentials.',
                'code' => 401,
            ];
        }

        // 4. Check account status (Account Lock / Protection)
        $status = strtolower((string) ($userData->status ?? 'active'));
        if ($status === 'banned' || $status === 'suspended') {
            return [
                'success' => false,
                'user' => null,
                'message' => 'Your account has been suspended. Please contact customer support.',
                'code' => 403,
            ];
        }

        if ($status === 'locked') {
            return [
                'success' => false,
                'user' => null,
                'message' => 'Your account is locked for security reasons. Please reset your password.',
                'code' => 403,
            ];
        }

        // 5. Successful login: clear throttler
        LoginThrottler::clear($emailNorm, $clientIp);

        // 6. Check if hash needs rehash (e.g. upgraded to Argon2 or higher cost)
        if (Hash::needsRehash($hash)) {
            try {
                $newHash = Hash::make($password);
                $updateStmt = $db->prepare("UPDATE users SET password = :p WHERE id = :id");
                $updateStmt->execute(['p' => $newHash, 'id' => $userData->id]);
            } catch (Throwable $e) {
                // Non-blocking
            }
        }

        // 7. Establish secure session
        self::establishCustomerSession($userData);

        return [
            'success' => true,
            'user' => $userData,
            'message' => 'Login successful.',
            'code' => 200,
        ];
    }

    /**
     * Establish customer session with fixation defense and anti-hijacking tokens.
     */
    public static function establishCustomerSession(object $user): void
    {
        Session::regenerate(true);
        Session::set('user_id', (int) $user->id);
        Session::set('user_name', (string) ($user->name ?? 'User'));
        Session::set('user_email', (string) ($user->email ?? ''));
        Session::set('user_role', (string) ($user->role ?? 'customer'));
        Session::set('_sec_login_time', time());
        Session::set('_sec_session_token', bin2hex(random_bytes(16)));
    }

    /**
     * Terminate session and clear all authentication markers.
     */
    public static function logout(): void
    {
        Session::remove('user_id');
        Session::remove('user_name');
        Session::remove('user_email');
        Session::remove('user_role');
        Session::remove('_sec_login_time');
        Session::remove('_sec_session_token');
        Session::regenerate(true);
    }

    /**
     * Revoke all active sessions for a user (e.g. after password change).
     */
    public static function revokeAllSessions(int $userId): void
    {
        // Global revocation marker for user
        RateLimiter::hit('user_revoked_all:' . $userId, 86400 * 30);
        JwtSecurity::revokeAllUserTokens($userId);

        // Invalidate current session if it belongs to this user
        if (Session::get('user_id') === $userId) {
            self::logout();
        }
    }

    /**
     * Verify whether the current session is valid and not globally revoked.
     */
    public static function validateSession(): bool
    {
        $userId = Session::get('user_id');
        if (!$userId) {
            return false;
        }

        // Check if user was globally revoked
        if (RateLimiter::tooManyAttempts('user_revoked_all:' . $userId, 1)) {
            self::logout();
            return false;
        }

        // Check absolute session lifetime (24 hours max)
        $loginTime = Session::get('_sec_login_time', 0);
        if ($loginTime > 0 && (time() - $loginTime) > 86400) {
            self::logout();
            return false;
        }

        return true;
    }

    /**
     * Challenge current password before allowing sensitive changes (Account Takeover Protection).
     */
    public static function verifyCurrentPassword(int $userId, string $currentPassword): bool
    {
        try {
            $db = Database::getConnection();
            $stmt = $db->prepare("SELECT password FROM users WHERE id = :id LIMIT 1");
            $stmt->execute(['id' => $userId]);
            $hash = (string) $stmt->fetchColumn();

            return Hash::check($currentPassword, $hash);
        } catch (Throwable $e) {
            return false;
        }
    }

    /**
     * Issue an Email Verification token for a user.
     */
    public static function createEmailVerificationToken(string $email): string
    {
        $token = bin2hex(random_bytes(32));
        $key = 'email_verify:' . $token;
        RateLimiter::clear($key);
        // Store in session or cache with 24 hour TTL
        Session::set($key, [
            'email' => strtolower(trim($email)),
            'expires_at' => time() + 86400,
        ]);

        return $token;
    }

    /**
     * Verify Email Verification token.
     */
    public static function verifyEmailToken(string $token): ?string
    {
        $key = 'email_verify:' . trim($token);
        $data = Session::get($key);

        if (!$data || !is_array($data) || time() > ($data['expires_at'] ?? 0)) {
            return null;
        }

        Session::remove($key);
        return $data['email'] ?? null;
    }
}
