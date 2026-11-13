<?php

declare(strict_types=1);

namespace App\Core;

class Request
{
    private string $method;
    private string $uri;
    private array $get;
    private array $post;
    private array $files;
    private array $server;
    private array $cookies;
    private ?array $json = null;

    public function __construct(
        array $get = [],
        array $post = [],
        array $files = [],
        array $server = [],
        array $cookies = []
    ) {
        $this->get = $get;
        $this->post = $post;
        $this->files = $files;
        $this->server = $server;
        $this->cookies = $cookies;
        $this->method = strtoupper($this->server['REQUEST_METHOD'] ?? 'GET');
        $this->uri = $this->parseUri();
    }

    /**
     * Create a Request instance from PHP superglobals.
     */
    public static function capture(): self
    {
        return new self($_GET, $_POST, $_FILES, $_SERVER, $_COOKIE);
    }

    /**
     * Normalize and parse request URI, automatically stripping project subdirectories.
     */
    private function parseUri(): string
    {
        $uri = $this->server['REQUEST_URI'] ?? '/';

        // Strip query string
        if (false !== ($pos = strpos($uri, '?'))) {
            $uri = substr($uri, 0, $pos);
        }

        $uri = rawurldecode($uri);

        // Detect base directory from SCRIPT_NAME or PHP_SELF
        $scriptName = $this->server['SCRIPT_NAME'] ?? '';
        $baseDir = str_replace('\\', '/', dirname($scriptName));

        // If running in subfolder like /premium-tech-ecommerce-1/public or /premium-tech-ecommerce-1
        if ($baseDir !== '/' && $baseDir !== '' && str_starts_with($uri, $baseDir)) {
            $uri = substr($uri, strlen($baseDir));
        }

        // Also check if base directory ends in /public and strip if present
        $baseDirWithoutPublic = preg_replace('#/public$#', '', $baseDir);
        if ($baseDirWithoutPublic !== '/' && $baseDirWithoutPublic !== '' && str_starts_with($uri, $baseDirWithoutPublic)) {
            $uri = substr($uri, strlen($baseDirWithoutPublic));
        }

        if (str_starts_with($uri, '/public')) {
            $uri = substr($uri, 7);
        }

        $uri = '/' . ltrim($uri, '/');

        return rtrim($uri, '/') ?: '/';
    }

    /**
     * Get the HTTP request method.
     */
    public function method(): string
    {
        if ($this->method === 'POST') {
            $override = $this->post['_method'] ?? $this->server['HTTP_X_HTTP_METHOD_OVERRIDE'] ?? null;
            if ($override) {
                return strtoupper((string) $override);
            }
        }
        return $this->method;
    }

    /**
     * Get the normalized URI path.
     */
    public function uri(): string
    {
        return $this->uri;
    }

    /**
     * Get the request path (alias for uri).
     */
    public function path(): string
    {
        return $this->uri;
    }

    /**
     * Get all inputs combined (GET, POST, and parsed JSON).
     *
     * NOTE: When the request is multipart/form-data (file upload), php://input
     * is unavailable. We skip JSON parsing in that case to prevent hangs.
     */
    public function all(): array
    {
        $json = [];
        if (!$this->isMultipart()) {
            $json = $this->json() ?? [];
        }
        return array_merge($this->get, $this->post, $json);
    }

    /**
     * Check if the request Content-Type is multipart/form-data.
     */
    public function isMultipart(): bool
    {
        $contentType = $this->server['CONTENT_TYPE'] ?? $this->server['HTTP_CONTENT_TYPE'] ?? '';
        return str_contains(strtolower($contentType), 'multipart/form-data');
    }

    /**
     * Retrieve a specific input value with fallback default.
     */
    public function input(string $key, mixed $default = null): mixed
    {
        $data = $this->all();
        return $data[$key] ?? $default;
    }

    /**
     * Retrieve query parameter ($_GET), or all query parameters if key is null.
     */
    public function query(?string $key = null, mixed $default = null): mixed
    {
        if ($key === null) {
            return $this->get;
        }
        return $this->get[$key] ?? $default;
    }

    /**
     * Retrieve POST field ($_POST), or all POST fields if key is null.
     */
    public function post(?string $key = null, mixed $default = null): mixed
    {
        if ($key === null) {
            return $this->post;
        }
        return $this->post[$key] ?? $default;
    }

    /**
     * Retrieve parsed JSON body.
     */
    public function json(?string $key = null, mixed $default = null): mixed
    {
        if ($this->json === null) {
            $this->json = [];
            if (!$this->isMultipart()) {
                $content = file_get_contents('php://input');
                if (!empty($content)) {
                    $decoded = json_decode($content, true);
                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                        $this->json = $decoded;
                    }
                }
            }
        }

        if ($key === null) {
            return $this->json;
        }

        return $this->json[$key] ?? $default;
    }

    /**
     * Check if request has JSON payload.
     */
    public function isJson(): bool
    {
        $contentType = $this->server['CONTENT_TYPE'] ?? $this->server['HTTP_CONTENT_TYPE'] ?? '';
        return str_contains(strtolower($contentType), 'application/json');
    }

    /**
     * Check if request was made via AJAX/Fetch.
     */
    public function isAjax(): bool
    {
        $requestedWith = $this->server['HTTP_X_REQUESTED_WITH'] ?? '';
        return strtolower($requestedWith) === 'xmlhttprequest' || $this->isJson();
    }

    /**
     * Retrieve uploaded file metadata or instance.
     */
    public function file(string $key): ?array
    {
        return $this->files[$key] ?? null;
    }

    /**
     * Retrieve request header.
     */
    public function header(string $key, ?string $default = null): ?string
    {
        $formattedKey = 'HTTP_' . strtoupper(str_replace('-', '_', $key));
        if (isset($this->server[$formattedKey])) {
            return $this->server[$formattedKey];
        }
        if (isset($this->server[strtoupper($key)])) {
            return $this->server[strtoupper($key)];
        }
        if (isset($this->server[$key])) {
            return $this->server[$key];
        }

        // Fallback to getallheaders() if running under Apache/FastCGI
        if (function_exists('getallheaders')) {
            $allHeaders = getallheaders();
            foreach ($allHeaders as $hName => $hVal) {
                if (strcasecmp((string) $hName, $key) === 0) {
                    return (string) $hVal;
                }
            }
        }

        return $default;
    }

    /**
     * Retrieve client IP address.
     */
    public function ip(): string
    {
        return $this->server['HTTP_CF_CONNECTING_IP']
            ?? $this->server['HTTP_X_FORWARDED_FOR']
            ?? $this->server['REMOTE_ADDR']
            ?? '127.0.0.1';
    }
}
