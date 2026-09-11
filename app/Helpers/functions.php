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
