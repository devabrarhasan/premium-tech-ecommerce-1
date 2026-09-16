<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Session Lifetime
    |--------------------------------------------------------------------------
    |
    | Number of seconds the session cookie should remain valid.
    | Defaults to 7 days (604,800 seconds).
    |
    */
    'lifetime' => (int) env('SESSION_LIFETIME', 86400 * 7),

    /*
    |--------------------------------------------------------------------------
    | Session Cookie Path & Domain
    |--------------------------------------------------------------------------
    |
    | The path and domain where the session cookie is available.
    |
    */
    'path' => '/',
    'domain' => env('SESSION_DOMAIN', ''),

    /*
    |--------------------------------------------------------------------------
    | Secure Cookies (HTTPS Only)
    |--------------------------------------------------------------------------
    |
    | If true, the session cookie will only be transmitted over secure HTTPS
    | connections. In production, this must always be enabled.
    |
    */
    'secure' => (function () {
        $envSetting = env('SESSION_SECURE_COOKIE');
        if ($envSetting !== null) {
            return (bool) filter_var($envSetting, FILTER_VALIDATE_BOOLEAN);
        }

        // Auto-detect HTTPS or production
        $isHttps = (
            (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
            (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443) ||
            (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
        );

        return $isHttps || env('APP_ENV') === 'production';
    })(),

    /*
    |--------------------------------------------------------------------------
    | HTTP-Only & SameSite Protection
    |--------------------------------------------------------------------------
    |
    | Ensures cookies cannot be accessed by client-side scripts (XSS defense)
    | and mitigates cross-site request forgery attacks (CSRF defense).
    |
    */
    'httponly' => true,
    'samesite' => env('SESSION_SAMESITE', 'Lax'),
];
