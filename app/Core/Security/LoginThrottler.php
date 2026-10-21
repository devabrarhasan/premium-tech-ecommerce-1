<?php

declare(strict_types=1);

namespace App\Core\Security;

use App\Core\Session;

/**
 * LoginThrottler
 *
 * Implements:
 * - Brute-force protection (per IP and per account email)
 * - Credential stuffing detection (monitoring multi-account targeting from single IP)
 * - Account lockout management
 * - Progressive cooldown delay
 */
class LoginThrottler
{
    public const MAX_ACCOUNT_ATTEMPTS = 5;
    public const MAX_IP_ATTEMPTS = 15;
    public const MAX_DISTINCT_ACCOUNTS_PER_IP = 5;
    public const LOCKOUT_SECONDS = 900; // 15 minutes

    /**
     * Check if login attempt is blocked by brute force or credential stuffing lockout.
     *
     * @return array{blocked: bool, available_in: int, reason: ?string}
     */
    public static function check(string $email, ?string $ip = null): array
    {
        $clientIp = $ip ?: ($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1');
        $emailNorm = strtolower(trim($email));

        $accountKey = 'login_acc:' . md5($emailNorm);
        $ipKey = 'login_ip:' . md5($clientIp);
        $stuffingKey = 'login_stuffing:' . md5($clientIp);

        // 1. Check IP lockout
        if (RateLimiter::tooManyAttempts($ipKey, self::MAX_IP_ATTEMPTS)) {
            $time = RateLimiter::availableIn($ipKey);
            return [
                'blocked' => true,
                'available_in' => $time > 0 ? $time : self::LOCKOUT_SECONDS,
                'reason' => 'Too many failed login attempts from this network. Please try again later.',
            ];
        }

        // 2. Check Credential stuffing lockout
        if (RateLimiter::tooManyAttempts($stuffingKey, self::MAX_DISTINCT_ACCOUNTS_PER_IP)) {
            $time = RateLimiter::availableIn($stuffingKey);
            return [
                'blocked' => true,
                'available_in' => $time > 0 ? $time : self::LOCKOUT_SECONDS,
                'reason' => 'Multiple account login failures detected. Access temporarily restricted.',
            ];
        }

        // 3. Check Account-specific lockout
        if ($emailNorm !== '' && RateLimiter::tooManyAttempts($accountKey, self::MAX_ACCOUNT_ATTEMPTS)) {
            $time = RateLimiter::availableIn($accountKey);
            return [
                'blocked' => true,
                'available_in' => $time > 0 ? $time : self::LOCKOUT_SECONDS,
                'reason' => 'Too many failed attempts on this account. Account is temporarily locked.',
            ];
        }

        return ['blocked' => false, 'available_in' => 0, 'reason' => null];
    }

    /**
     * Record a failed login attempt.
     */
    public static function recordFailedAttempt(string $email, ?string $ip = null): void
    {
        $clientIp = $ip ?: ($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1');
        $emailNorm = strtolower(trim($email));

        $accountKey = 'login_acc:' . md5($emailNorm);
        $ipKey = 'login_ip:' . md5($clientIp);
        $stuffingKey = 'login_stuffing:' . md5($clientIp);

        if ($emailNorm !== '') {
            RateLimiter::hit($accountKey, self::LOCKOUT_SECONDS);
        }

        RateLimiter::hit($ipKey, self::LOCKOUT_SECONDS);

        // Credential stuffing tracker: track distinct accounts attempted
        $attemptedListKey = 'login_accounts_seen:' . md5($clientIp);
        $seen = Session::get($attemptedListKey, []);
        if (!in_array($emailNorm, $seen, true)) {
            $seen[] = $emailNorm;
            Session::set($attemptedListKey, $seen);
            RateLimiter::hit($stuffingKey, self::LOCKOUT_SECONDS);
        }

        // Audit log failed attempt
        AdminAuditLogger::log(
            null,
            'failed_login',
            'auth',
            0,
            "Failed login attempt for [{$emailNorm}] from IP [{$clientIp}]"
        );
    }

    /**
     * Reset login attempt counters upon successful authentication.
     */
    public static function clear(string $email, ?string $ip = null): void
    {
        $clientIp = $ip ?: ($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1');
        $emailNorm = strtolower(trim($email));

        $accountKey = 'login_acc:' . md5($emailNorm);
        $ipKey = 'login_ip:' . md5($clientIp);

        RateLimiter::clear($accountKey);
        RateLimiter::clear($ipKey);
        RateLimiter::clear('login_stuffing:' . md5($clientIp));
        Session::remove('login_accounts_seen:' . md5($clientIp));
    }
}
