<?php

declare(strict_types=1);

/**
 * Global Application Helper Functions
 */

if (!function_exists('env')) {
    /**
     * Retrieve an environment variable with default fallback and type casting.
     */
    function env(string $key, mixed $default = null): mixed
    {
        $val = $_ENV[$key] ?? getenv($key);

        if ($val === false || $val === null) {
            return $default;
        }

        return match (strtolower(trim((string) $val))) {
            'true', '(true)' => true,
            'false', '(false)' => false,
            'null', '(null)' => null,
            'empty', '(empty)' => '',
            default => $val,
        };
    }
}

if (!function_exists('config')) {
    /**
     * Retrieve configuration value using dot notation.
     */
    function config(string $key, mixed $default = null): mixed
    {
        return \App\Helpers\Config::get($key, $default);
    }
}

if (!function_exists('e')) {
    /**
     * Escape HTML output safely against XSS.
     */
    function e(mixed $value): string
    {
        return \App\Core\Security\Sanitizer::escape($value);
    }
}

if (!function_exists('csrf_token')) {
    /**
     * Get the active CSRF token.
     */
    function csrf_token(): string
    {
        return \App\Core\Security\Csrf::token();
    }
}

if (!function_exists('csrf_field')) {
    /**
     * Generate an HTML hidden input containing the CSRF token.
     */
    function csrf_field(): string
    {
        return \App\Core\Security\Csrf::field();
    }
}

if (!function_exists('session')) {
    /**
     * Helper to get/set session values.
     */
    function session(?string $key = null, mixed $default = null): mixed
    {
        if ($key === null) {
            return \App\Core\Session::class;
        }
        return \App\Core\Session::get($key, $default);
    }
}
