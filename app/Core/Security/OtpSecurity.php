<?php

declare(strict_types=1);

namespace App\Core\Security;

use App\Core\Session;

class OtpSecurity
{
    private const SESSION_PREFIX = '_sec_otp_';
    private const MAX_ATTEMPTS = 3;
    private const DEFAULT_TTL_SECONDS = 300; // 5 minutes
    private const RESEND_COOLDOWN_SECONDS = 60; // 1 minute

    /**
     * Generate and store a secure 6-digit OTP for a specific action/identifier.
     *
     * @param string $action Purpose identifier (e.g. 'email_verify_123', 'admin_2fa_1')
     * @param int $ttlSeconds Time to live in seconds
     * @return string Plain 6-digit OTP to be delivered via Email/SMS
     */
    public static function generate(string $action, int $ttlSeconds = self::DEFAULT_TTL_SECONDS): string
    {
        $sessionKey = self::SESSION_PREFIX . md5($action);

        // Check resend cooldown
        $existing = Session::get($sessionKey);
        if ($existing && isset($existing['created_at'])) {
            $elapsed = time() - (int) $existing['created_at'];
            if ($elapsed < self::RESEND_COOLDOWN_SECONDS) {
                $wait = self::RESEND_COOLDOWN_SECONDS - $elapsed;
                throw new SecurityException("Please wait {$wait} seconds before requesting a new verification code.", 429, 'otp_cooldown');
            }
        }

        // Generate cryptographically secure 6-digit number
        $code = (string) random_int(100000, 999999);
        $salt = bin2hex(random_bytes(16));
        $hash = hash_hmac('sha256', $code, $salt);

        Session::set($sessionKey, [
            'hash' => $hash,
            'salt' => $salt,
            'attempts' => 0,
            'expires_at' => time() + $ttlSeconds,
            'created_at' => time(),
        ]);

        return $code;
    }

    /**
     * Verify a submitted OTP code.
     *
     * @param string $action
     * @param string $submittedCode
     * @return bool True if valid, false otherwise
     */
    public static function verify(string $action, string $submittedCode): bool
    {
        $sessionKey = self::SESSION_PREFIX . md5($action);
        $data = Session::get($sessionKey);

        if (!$data || !is_array($data)) {
            return false;
        }

        // 1. Check expiration
        if (time() > ($data['expires_at'] ?? 0)) {
            Session::remove($sessionKey);
            return false;
        }

        // 2. Increment attempts and enforce maximum
        $data['attempts'] = ($data['attempts'] ?? 0) + 1;
        Session::set($sessionKey, $data);

        if ($data['attempts'] > self::MAX_ATTEMPTS) {
            Session::remove($sessionKey);
            throw new SecurityException("Too many invalid verification attempts. This code has been invalidated.", 429, 'otp_exhausted');
        }

        // 3. Constant-time hash verification
        $salt = (string) ($data['salt'] ?? '');
        $expectedHash = (string) ($data['hash'] ?? '');
        $computedHash = hash_hmac('sha256', trim($submittedCode), $salt);

        if (hash_equals($expectedHash, $computedHash)) {
            // Once verified, invalidate OTP immediately (single-use)
            Session::remove($sessionKey);
            return true;
        }

        return false;
    }

    /**
     * Invalidate any active OTP for an action.
     */
    public static function invalidate(string $action): void
    {
        Session::remove(self::SESSION_PREFIX . md5($action));
    }
}
