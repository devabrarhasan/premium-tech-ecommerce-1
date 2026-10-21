<?php

declare(strict_types=1);

namespace App\Core\Security;

class OpenRedirect
{
    /**
     * Whitelist of permitted external hostnames for redirects (e.g. payment gateways, OAuth providers).
     */
    private const ALLOWED_HOSTS = [
        'accounts.google.com',
        'facebook.com',
        'www.facebook.com',
        'api.zinipay.com',
        'sandbox.zinipay.com',
        'wa.me',
        'api.whatsapp.com',
    ];

    /**
     * Sanitize and validate a redirect destination URL.
     * If the URL is determined to be an open redirect attempt, returns $fallback.
     *
     * @param string $url
     * @param string $fallback
     * @return string
     */
    public static function sanitize(string $url, string $fallback = '/'): string
    {
        $trimmed = trim($url);

        if ($trimmed === '') {
            return $fallback;
        }

        // 1. Block control characters and null bytes
        if (preg_match('/[\x00-\x1F\x7F]/', $trimmed)) {
            return $fallback;
        }

        // 2. Block pseudo-protocols (javascript:, data:, vbscript:)
        if (preg_match('/^(?:javascript|data|vbscript|file|about):/i', $trimmed)) {
            return $fallback;
        }

        // 3. Block protocol-relative URLs (e.g. //evil.com or /\evil.com or \/evil.com)
        if (str_starts_with($trimmed, '//') || str_starts_with($trimmed, '/\\') || str_starts_with($trimmed, '\\/')) {
            return $fallback;
        }

        // 4. Relative paths starting with '/' are safe internal redirects
        if (str_starts_with($trimmed, '/')) {
            // Ensure no leading double slashes or sneaky backslashes
            if (!preg_match('#^/[^/\\\\]#', $trimmed) && $trimmed !== '/') {
                return $fallback;
            }
            return $trimmed;
        }

        // 5. Absolute URLs (http:// or https://)
        $parsed = parse_url($trimmed);
        if (!$parsed || empty($parsed['scheme']) || !in_array(strtolower($parsed['scheme']), ['http', 'https'], true)) {
            return $fallback;
        }

        $host = strtolower($parsed['host'] ?? '');
        if ($host === '') {
            return $fallback;
        }

        // Check if host matches the current application host
        $appUrl = (string) config('app.url', '');
        $appHost = strtolower((string) parse_url($appUrl, PHP_URL_HOST));
        $serverHost = strtolower($_SERVER['HTTP_HOST'] ?? '');

        // Remove port if present
        $serverHost = preg_replace('/:\d+$/', '', $serverHost);

        if ($host === $appHost || $host === $serverHost || $host === 'localhost' || $host === '127.0.0.1') {
            return $trimmed;
        }

        // Check if host is in the trusted allowed hosts whitelist
        foreach (self::ALLOWED_HOSTS as $allowed) {
            if ($host === $allowed || str_ends_with($host, '.' . $allowed)) {
                return $trimmed;
            }
        }

        // Untrusted external redirect blocked
        return $fallback;
    }

    /**
     * Check if a URL is considered safe for redirection.
     */
    public static function isSafe(string $url): bool
    {
        return self::sanitize($url, '__UNSAFE__') !== '__UNSAFE__';
    }
}
