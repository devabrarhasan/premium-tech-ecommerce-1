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

if (!function_exists('auth')) {
    /**
     * Retrieve current authentication context helper.
     */
    function auth(): object
    {
        return new class {
            public function user(): object
            {
                $id = \App\Core\Session::get('user_id') ?? \App\Core\Session::get('customer_id');
                $name = \App\Core\Session::get('user_name') 
                    ?? (\App\Core\Session::get('user')['name'] ?? (\App\Core\Session::get('customer_name') ?? ''));
                $email = \App\Core\Session::get('user_email') 
                    ?? (\App\Core\Session::get('user')['email'] ?? (\App\Core\Session::get('customer_email') ?? ''));

                return new class($id, $name, $email) {
                    public ?int $id;
                    public ?string $name;
                    public ?string $email;

                    public function __construct($id, $name, $email) {
                        $this->id = $id ? (int)$id : null;
                        $this->name = $name ?: '';
                        $this->email = $email ?: '';
                    }

                    public function __get(string $name): mixed {
                        return '';
                    }
                };
            }

            public function check(): bool
            {
                return (bool) (\App\Core\Session::get('user_id') ?? \App\Core\Session::get('customer_id'));
            }

            public function id(): ?int
            {
                $id = \App\Core\Session::get('user_id') ?? \App\Core\Session::get('customer_id');
                return $id ? (int)$id : null;
            }

            public function guest(): bool
            {
                return !$this->check();
            }
        };
    }
}

if (!function_exists('old')) {
    /**
     * Retrieve flashed or remembered old input value or default.
     */
    function old(string $key, mixed $default = null): mixed
    {
        $old = \App\Core\Session::get('_old_input', []);
        return $old[$key] ?? $default;
    }
}

if (!function_exists('str_slug')) {
    /**
     * Generate a URL-friendly "slug" from a given string.
     */
    function str_slug(string $title, string $separator = '-'): string
    {
        // Convert dashes/underscores into separator
        $title = preg_replace('![' . preg_quote($separator === '-' ? '_' : '-') . ']+!u', $separator, $title);
        // Remove all characters that are not the separator, letters, numbers, or whitespace
        $title = preg_replace('![^\pL\pN\s' . preg_quote($separator) . ']+!u', '', mb_strtolower($title, 'UTF-8'));
        // Replace all separator characters and whitespace by a single separator
        $title = preg_replace('![' . preg_quote($separator) . '\s]+!u', $separator, $title);
        return trim($title, $separator);
    }
}

if (!function_exists('whatsapp')) {
    /**
     * Access the WhatsApp integration service (Phase 12 — Step 39).
     */
    function whatsapp(): \App\Services\WhatsApp\WhatsAppService
    {
        return \App\Services\WhatsApp\WhatsAppService::getInstance();
    }
}

if (!function_exists('analytics')) {
    /**
     * Access the Google Analytics service (Phase 13 — Step 40).
     */
    function analytics(): \App\Services\Analytics\AnalyticsService
    {
        return \App\Services\Analytics\AnalyticsService::getInstance();
    }
}

if (!function_exists('seo')) {
    /**
     * Access the SEO service (Phase 13 — Step 41).
     */
    function seo(): \App\Services\SEO\SeoService
    {
        return \App\Services\SEO\SeoService::getInstance();
    }
}

if (!function_exists('setting')) {
    /**
     * Retrieve a system setting from the database or defaults (Phase 15 — Step 44).
     */
    function setting(?string $key = null, mixed $default = null): mixed
    {
        $service = \App\Services\Admin\SettingService::getInstance();
        if ($key === null) {
            return $service;
        }
        return $service->get($key, $default);
    }
}

if (!function_exists('cache')) {
    /**
     * Access the global cache system (Phase 17 — Step 47).
     *
     * @param string|null $key
     * @param mixed $default
     * @return mixed
     */
    function cache(?string $key = null, mixed $default = null): mixed
    {
        if ($key === null) {
            return \App\Core\Cache::class;
        }
        return \App\Core\Cache::get($key, $default);
    }
}

if (!function_exists('abort')) {
    /**
     * Abort the current request with an HTTP status code and message.
     */
    function abort(int $code, string $message = ''): never
    {
        http_response_code($code);

        $isJson = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
        $isJson = $isJson || (isset($_SERVER['CONTENT_TYPE']) && str_contains(strtolower($_SERVER['CONTENT_TYPE']), 'application/json'));

        if ($isJson) {
            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode([
                'status' => 'error',
                'code' => $code,
                'message' => $message ?: match ($code) {
                    403 => 'Forbidden - Access Denied',
                    404 => 'Page or Resource Not Found',
                    500 => 'Internal Server Error',
                    default => "Error {$code}",
                },
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            exit;
        }

        header('Content-Type: text/html; charset=UTF-8');

        $viewFile = match ($code) {
            403 => ROOT_PATH . '/resources/views/layouts/403.php',
            404 => ROOT_PATH . '/resources/views/layouts/404.php',
            500 => ROOT_PATH . '/resources/views/layouts/500.php',
            default => null,
        };

        if ($viewFile && file_exists($viewFile)) {
            $uri = $_SERVER['REQUEST_URI'] ?? '/';
            require $viewFile;
            exit;
        }

        echo "<h1>HTTP Error {$code}</h1><p>" . htmlspecialchars($message ?: 'An error occurred.', ENT_QUOTES, 'UTF-8') . "</p>";
        exit;
    }
}

if (!function_exists('base_path_url')) {
    /**
     * Get the web base path URL for assets and routes.
     */
    function base_path_url(): string
    {
        // In CLI tests without HTTP_HOST, default to empty
        if (PHP_SAPI === 'cli' && empty($_SERVER['HTTP_HOST'])) {
            return '';
        }

        $requestUri = $_SERVER['REQUEST_URI'] ?? '';
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        $dir = str_replace('\\', '/', dirname($scriptName));

        if ($dir !== '/' && $dir !== '.' && $dir !== '') {
            // If accessed via root without /public in REQUEST_URI
            if (str_ends_with($dir, '/public') && !str_contains($requestUri, '/public')) {
                return rtrim(substr($dir, 0, -7), '/');
            }
            return rtrim($dir, '/');
        }

        // Fallback to APP_URL from configuration or .env
        $appUrl = env('APP_URL') ?: (function_exists('config') ? config('app.url', '') : '');
        if (!empty($appUrl)) {
            $parsedPath = parse_url((string)$appUrl, PHP_URL_PATH);
            if (!empty($parsedPath) && $parsedPath !== '/') {
                return rtrim($parsedPath, '/');
            }
        }

        return '';
    }
}

if (!function_exists('asset')) {
    /**
     * Generate an absolute or base-aware URL for an asset.
     */
    function asset(?string $path): string
    {
        if ($path === null || $path === '') {
            return '';
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '//') || str_starts_with($path, 'data:')) {
            return $path;
        }

        $base = base_path_url();
        $cleanPath = '/' . ltrim($path, '/');
        return $base . $cleanPath;
    }
}

if (!function_exists('url')) {
    /**
     * Generate a base-aware URL for a route or path.
     */
    function url(?string $path = ''): string
    {
        if ($path === null || $path === '') {
            $base = base_path_url();
            return $base !== '' ? $base . '/' : '/';
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '//')) {
            return $path;
        }

        $base = base_path_url();
        $cleanPath = '/' . ltrim($path, '/');
        if ($cleanPath === '/') {
            return $base !== '' ? $base . '/' : '/';
        }

        if ($base !== '' && (str_starts_with($cleanPath, $base . '/') || $cleanPath === $base || str_starts_with($cleanPath, $base . '?') || str_starts_with($cleanPath, $base . '#'))) {
            return $cleanPath;
        }

        return $base . $cleanPath;
    }
}


