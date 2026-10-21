<?php

declare(strict_types=1);

namespace App\Core\Security;

class SecurityHeaders
{
    /**
     * Get default production-grade security headers.
     *
     * @return array<string, string>
     */
    public static function getHeaders(): array
    {
        $headers = [
            'X-Frame-Options' => 'SAMEORIGIN',
            'X-Content-Type-Options' => 'nosniff',
            'X-XSS-Protection' => '1; mode=block',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            'Permissions-Policy' => 'camera=(), microphone=(), geolocation=(), payment=(self)',
            'Cross-Origin-Opener-Policy' => 'same-origin-allow-popups',
            'Cross-Origin-Resource-Policy' => 'cross-origin',
        ];

        // Content Security Policy (allowing trusted assets, CDNs, inline scripts for dynamic UI & analytics)
        $csp = [
            "default-src 'self'",
            "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://www.googletagmanager.com https://connect.facebook.net https://cdnjs.cloudflare.com",
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com",
            "img-src 'self' data: blob: https:",
            "font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com data:",
            "connect-src 'self' https://www.google-analytics.com https://analytics.google.com https://region1.google-analytics.com https://api.zinipay.com https://sandbox.zinipay.com",
            "frame-src 'self' https://www.facebook.com https://web.facebook.com https://accounts.google.com",
            "frame-ancestors 'self'",
            "form-action 'self' https://accounts.google.com https://www.facebook.com https://api.zinipay.com https://sandbox.zinipay.com",
        ];

        $headers['Content-Security-Policy'] = implode('; ', $csp);

        // HSTS if running over HTTPS
        $isHttps = (
            (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
            (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443) ||
            (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
        );

        if ($isHttps) {
            $headers['Strict-Transport-Security'] = 'max-age=31536000; includeSubDomains; preload';
        }

        return $headers;
    }

    /**
     * Send headers directly if headers have not been sent yet.
     */
    public static function send(): void
    {
        if (headers_sent()) {
            return;
        }

        foreach (self::getHeaders() as $name => $value) {
            header("{$name}: {$value}", true);
        }
    }

    /**
     * Apply security headers directly to a Response object.
     *
     * @param \App\Core\Response $response
     * @return \App\Core\Response
     */
    public static function apply(\App\Core\Response $response): \App\Core\Response
    {
        foreach (self::getHeaders() as $name => $value) {
            $response->setHeader($name, $value);
        }
        return $response;
    }
}
