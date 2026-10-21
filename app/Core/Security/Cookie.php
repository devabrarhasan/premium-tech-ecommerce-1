<?php

declare(strict_types=1);

namespace App\Core\Security;

class Cookie
{
    /**
     * Set a cookie with robust security options.
     *
     * @param string $name
     * @param string $value
     * @param int $lifetime Seconds from now (0 = session cookie)
     * @param string $path
     * @param string|null $domain
     * @param bool|null $secure
     * @param bool $httpOnly
     * @param string $sameSite 'Lax' | 'Strict' | 'None'
     * @return bool
     */
    public static function set(
        string $name,
        string $value,
        int $lifetime = 86400 * 30,
        string $path = '/',
        ?string $domain = null,
        ?bool $secure = null,
        bool $httpOnly = true,
        string $sameSite = 'Lax'
    ): bool {
        if (headers_sent()) {
            return false;
        }

        $isHttps = (
            (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
            (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443) ||
            (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
        );

        $secureFlag = $secure !== null ? $secure : $isHttps;
        $expires = $lifetime > 0 ? time() + $lifetime : 0;

        $options = [
            'expires' => $expires,
            'path' => $path,
            'domain' => $domain ?? '',
            'secure' => $secureFlag,
            'httponly' => $httpOnly,
            'samesite' => $sameSite,
        ];

        return setcookie($name, $value, $options);
    }

    /**
     * Retrieve a cookie value by name.
     */
    public static function get(string $name, ?string $default = null): ?string
    {
        return $_COOKIE[$name] ?? $default;
    }

    /**
     * Set a tamper-proof HMAC signed cookie.
     */
    public static function setSigned(string $name, string $value, int $lifetime = 86400 * 30): bool
    {
        $key = config('app.key', 'cookie_signing_secret_2026');
        $signature = hash_hmac('sha256', $value, $key);
        $payload = base64_encode($value) . '.' . $signature;

        return self::set($name, $payload, $lifetime);
    }

    /**
     * Retrieve and verify an HMAC signed cookie.
     * Returns null if cookie was tampered with or absent.
     */
    public static function getSigned(string $name, ?string $default = null): ?string
    {
        $raw = self::get($name);
        if (!$raw || !str_contains($raw, '.')) {
            return $default;
        }

        [$encodedValue, $signature] = explode('.', $raw, 2);
        $value = base64_decode($encodedValue, true);
        if ($value === false) {
            return $default;
        }

        $key = config('app.key', 'cookie_signing_secret_2026');
        $expectedSignature = hash_hmac('sha256', $value, $key);

        if (!hash_equals($expectedSignature, $signature)) {
            // Tampered cookie rejected
            return $default;
        }

        return $value;
    }

    /**
     * Expire/remove a cookie.
     */
    public static function delete(string $name, string $path = '/'): bool
    {
        if (isset($_COOKIE[$name])) {
            unset($_COOKIE[$name]);
        }
        return self::set($name, '', -3600, $path);
    }
}
