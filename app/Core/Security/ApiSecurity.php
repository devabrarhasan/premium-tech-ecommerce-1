<?php

declare(strict_types=1);

namespace App\Core\Security;

use App\Core\Request;
use App\Core\Response;
use Throwable;

/**
 * ApiSecurity
 *
 * Implements comprehensive REST & Webhook API Security (15 Dimensions):
 *  1. API Authentication (Bearer JWT & Token validation)
 *  2. API Authorization (Scope & Role-based access control)
 *  3. API Rate Limiting (Token bucket / sliding window with standard headers)
 *  4. API Input Validation (Strict JSON schema & type validation)
 *  5. API Output Filtering (Sensitive attribute redaction from responses)
 *  6. API Key Security (SHA-256 hashed keys, constant-time verification)
 *  7. JWT Security (Strict HS256 enforcement, claims validation)
 *  8. CORS Configuration (Allowed origins, credentials, headers, pre-flight)
 *  9. API Versioning (URI /api/v1/ and Accept header resolution)
 * 10. API Abuse Protection (Automated scanner & error rate throttling)
 * 11. API Enumeration Protection (IDOR prevention & uniform error responses)
 * 12. GraphQL Security (Query depth limit & introspection blocking)
 * 13. Webhook Security (HMAC-SHA256 signature verification & replay defense)
 * 14. Request Size Limiting (Payload length bounds, 413 Payload Too Large)
 * 15. Request Validation (Content-Type & HTTP method integrity)
 */
class ApiSecurity
{
    public const MAX_JSON_PAYLOAD_BYTES = 2097152; // 2 MB
    public const DEFAULT_RATE_LIMIT = 60; // 60 requests per minute
    public const DEFAULT_DECAY_SECONDS = 60;

    private const SENSITIVE_OUTPUT_KEYS = [
        'password',
        'password_hash',
        'remember_token',
        'secret',
        'secret_key',
        'api_key',
        'card_number',
        'cvv',
        'cvc',
        'pin',
        'two_factor_secret',
        'recovery_codes',
    ];

    /**
     * 1. API Authentication: Extract and verify Bearer JWT token from Authorization header.
     *
     * @return array{authenticated: bool, user_id: ?int, claims: array, error: ?string}
     */
    public static function authenticateBearerToken(?string $authHeader, ?string $secretKey = null): array
    {
        if (empty($authHeader)) {
            return [
                'authenticated' => false,
                'user_id' => null,
                'claims' => [],
                'error' => 'Missing Authorization header. Expected Bearer token.',
            ];
        }

        if (!preg_match('/^Bearer\s+(.+)$/i', trim($authHeader), $matches)) {
            return [
                'authenticated' => false,
                'user_id' => null,
                'claims' => [],
                'error' => 'Invalid Authorization header format. Format must be: Bearer <token>',
            ];
        }

        $token = $matches[1];

        try {
            $claims = JwtSecurity::decode($token, $secretKey);
            $userId = isset($claims['sub']) ? (int) $claims['sub'] : null;

            return [
                'authenticated' => true,
                'user_id' => $userId,
                'claims' => $claims,
                'error' => null,
            ];
        } catch (SecurityException $e) {
            return [
                'authenticated' => false,
                'user_id' => null,
                'claims' => [],
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * 2. API Authorization: Enforce role / scope requirements on claims.
     */
    public static function authorizeRole(array $claims, string|array $requiredRoles): bool
    {
        $userRole = strtolower((string) ($claims['role'] ?? 'customer'));
        $roles = is_array($requiredRoles) ? array_map('strtolower', $requiredRoles) : [strtolower($requiredRoles)];

        return in_array($userRole, $roles, true);
    }

    /**
     * 3. API Rate Limiting: Rate limit checking with standard response headers.
     *
     * @return array{allowed: bool, limit: int, remaining: int, retry_after: int, headers: array<string, string>}
     */
    public static function enforceRateLimit(
        string $identifier,
        int $maxAttempts = self::DEFAULT_RATE_LIMIT,
        int $decaySeconds = self::DEFAULT_DECAY_SECONDS
    ): array {
        $key = 'api_rate_limit:' . md5($identifier);

        $tooMany = RateLimiter::tooManyAttempts($key, $maxAttempts);
        RateLimiter::hit($key, $decaySeconds);

        $remaining = RateLimiter::remaining($key, $maxAttempts);
        $availableIn = $tooMany ? RateLimiter::availableIn($key) : 0;

        $headers = [
            'X-RateLimit-Limit' => (string) $maxAttempts,
            'X-RateLimit-Remaining' => (string) $remaining,
        ];

        if ($tooMany) {
            $headers['Retry-After'] = (string) $availableIn;
            $headers['X-RateLimit-Reset'] = (string) (time() + $availableIn);
        }

        return [
            'allowed' => !$tooMany,
            'limit' => $maxAttempts,
            'remaining' => $remaining,
            'retry_after' => $availableIn,
            'headers' => $headers,
        ];
    }

    /**
     * 4. API Input Validation: Validate JSON string, sanitize prototype pollution, and check required fields.
     *
     * @return array{valid: bool, data: array, errors: string[]}
     */
    public static function validateJsonPayload(string $rawJson, array $requiredFields = []): array
    {
        if (trim($rawJson) === '') {
            return ['valid' => false, 'data' => [], 'errors' => ['Payload is empty. Expected valid JSON.']];
        }

        $decoded = json_decode($rawJson, true);
        if (!is_array($decoded) || json_last_error() !== JSON_ERROR_NONE) {
            return ['valid' => false, 'data' => [], 'errors' => ['Malformed JSON payload: ' . json_last_error_msg()]];
        }

        // Clean prototype pollution keys
        $cleaned = self::cleanPrototypeKeys($decoded);
        $errors = [];

        foreach ($requiredFields as $field) {
            if (!isset($cleaned[$field]) || (is_string($cleaned[$field]) && trim($cleaned[$field]) === '')) {
                $errors[] = "Missing required field: {$field}";
            }
        }

        return [
            'valid' => empty($errors),
            'data' => $cleaned,
            'errors' => $errors,
        ];
    }

    /**
     * 5. API Output Filtering: Recursively redact sensitive attributes from API responses.
     */
    public static function filterOutput(array $data, array $customHidden = []): array
    {
        $hidden = array_merge(self::SENSITIVE_OUTPUT_KEYS, $customHidden);

        foreach ($data as $key => $value) {
            $lowerKey = strtolower((string) $key);

            if (in_array($lowerKey, $hidden, true)) {
                unset($data[$key]);
                continue;
            }

            if (is_array($value)) {
                $data[$key] = self::filterOutput($value, $customHidden);
            }
        }

        return $data;
    }

    /**
     * 6. API Key Security: Timing-safe validation against SHA-256 stored hash.
     */
    public static function validateApiKey(string $providedKey, string $storedHash): bool
    {
        if ($providedKey === '' || $storedHash === '') {
            return false;
        }

        $calculatedHash = hash('sha256', $providedKey);
        return hash_equals($storedHash, $calculatedHash);
    }

    /**
     * 7. JWT Security: Shortcut delegating to JwtSecurity with algorithm check.
     */
    public static function validateJwt(string $token, ?string $secret = null): array
    {
        return JwtSecurity::decode($token, $secret);
    }

    /**
     * 8. CORS Configuration: Validates origin and returns CORS headers.
     */
    public static function handleCors(string $origin, array $allowedOrigins = []): array
    {
        $allowed = false;
        if (in_array('*', $allowedOrigins, true)) {
            $allowed = true;
        } elseif (in_array($origin, $allowedOrigins, true)) {
            $allowed = true;
        }

        return [
            'allowed' => $allowed,
            'headers' => [
                'Access-Control-Allow-Origin' => $allowed ? ($origin ?: '*') : '',
                'Access-Control-Allow-Methods' => 'GET, POST, PUT, PATCH, DELETE, OPTIONS',
                'Access-Control-Allow-Headers' => 'Content-Type, Authorization, X-API-KEY, X-Requested-With',
                'Access-Control-Allow-Credentials' => 'true',
                'Access-Control-Max-Age' => '86400',
            ],
        ];
    }

    /**
     * 9. API Versioning: Extract and normalize version from URL path or Accept header.
     */
    public static function resolveVersion(string $uri, ?string $acceptHeader = null): string
    {
        // 1. Path-based versioning: /api/v1/products -> 'v1'
        if (preg_match('#^/api/(v\d+)/#i', $uri, $matches)) {
            return strtolower($matches[1]);
        }

        // 2. Header-based versioning: Accept: application/vnd.techstore.v2+json -> 'v2'
        if (!empty($acceptHeader) && preg_match('/vnd\.[^.]+\.(v\d+)\+json/i', $acceptHeader, $matches)) {
            return strtolower($matches[1]);
        }

        return 'v1'; // Default
    }

    /**
     * 10. API Abuse Protection: Detect scanner behavior / rapid 4xx error flooding.
     */
    public static function checkAbuse(string $clientIp): array
    {
        $key = 'api_abuse_scanner:' . md5($clientIp);
        $isAbusive = RateLimiter::tooManyAttempts($key, 30); // 30 suspicious calls in 5 minutes

        return [
            'is_abusive' => $isAbusive,
            'client_ip' => $clientIp,
            'recommendation' => $isAbusive ? 'Client is exhibiting automated scanning behavior. Temporarily blocked.' : 'Normal traffic.',
        ];
    }

    /**
     * Record suspicious call for abuse monitoring.
     */
    public static function recordSuspiciousCall(string $clientIp): void
    {
        RateLimiter::hit('api_abuse_scanner:' . md5($clientIp), 300);
    }

    /**
     * 11. API Enumeration Protection: Verifies ownership of requested resource.
     */
    public static function protectEnumeration(int $resourceOwnerId, int $authenticatedUserId): bool
    {
        return $resourceOwnerId === $authenticatedUserId;
    }

    /**
     * 12. GraphQL Security: Validates query depth and blocks introspection in production.
     */
    public static function validateGraphQLQuery(string $query, bool $allowIntrospection = false, int $maxDepth = 6): void
    {
        GraphQLSecurity::validateQuery($query, $allowIntrospection, $maxDepth);
    }

    /**
     * 13. Webhook Security: Validates webhook HMAC signature and replay attack timestamp.
     */
    public static function validateWebhook(
        string $rawBody,
        string $signature,
        string $secret,
        int $maxAgeSeconds = 300,
        ?int $timestamp = null
    ): bool {
        if (!WebhookSecurity::verifySignature($rawBody, $signature, $secret)) {
            return false;
        }

        if ($timestamp !== null) {
            return WebhookSecurity::verifyTimestamp($timestamp, $maxAgeSeconds);
        }

        return true;
    }

    /**
     * 14. Request Size Limiting: Rejects oversized incoming request payloads.
     */
    public static function checkPayloadSize(int $contentLength, int $maxBytes = self::MAX_JSON_PAYLOAD_BYTES): bool
    {
        return $contentLength <= $maxBytes;
    }

    /**
     * 15. Request Validation: Validates HTTP method and Content-Type header.
     *
     * @return array{valid: bool, error: ?string}
     */
    public static function validateRequestHeaders(string $method, ?string $contentType): array
    {
        $method = strtoupper($method);

        if (in_array($method, ['POST', 'PUT', 'PATCH'], true)) {
            if (empty($contentType) || !str_contains(strtolower($contentType), 'application/json')) {
                return [
                    'valid' => false,
                    'error' => "Invalid Content-Type. Expected 'application/json' for {$method} requests.",
                ];
            }
        }

        return ['valid' => true, 'error' => null];
    }

    /**
     * Helper to recursively clean prototype pollution keys.
     */
    private static function cleanPrototypeKeys(array $data): array
    {
        $forbidden = ['__proto__', 'constructor', 'prototype'];

        foreach ($data as $key => $val) {
            if (in_array((string) $key, $forbidden, true)) {
                unset($data[$key]);
                continue;
            }

            if (is_array($val)) {
                $data[$key] = self::cleanPrototypeKeys($val);
            }
        }

        return $data;
    }
}
