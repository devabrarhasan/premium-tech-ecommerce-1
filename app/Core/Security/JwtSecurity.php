<?php

declare(strict_types=1);

namespace App\Core\Security;

use App\Core\Database;
use Throwable;

/**
 * JwtSecurity
 *
 * Implements JWT authentication and Refresh Token Rotation:
 * - HS256 strict algorithm enforcement (blocks algorithm confusion and 'none' exploit)
 * - HMAC-SHA256 signature verification
 * - Expiration and Not-Before claims verification
 * - Single-use refresh token generation and rotation
 * - Revoked refresh token reuse detection (breach mitigation)
 */
class JwtSecurity
{
    private const SUPPORTED_ALGORITHM = 'HS256';
    private const DEFAULT_ACCESS_TTL = 900; // 15 minutes
    private const DEFAULT_REFRESH_TTL = 604800; // 7 days

    /**
     * Encode a payload into a signed JWT token using HS256.
     *
     * @param array $payload Token claims
     * @param string|null $secretKey Signing secret (falls back to APP_KEY or config)
     * @param int $ttlSeconds Lifetime in seconds (default 900 = 15 minutes)
     * @return string
     */
    public static function encode(array $payload, ?string $secretKey = null, int $ttlSeconds = self::DEFAULT_ACCESS_TTL): string
    {
        $key = self::resolveKey($secretKey);

        $header = [
            'typ' => 'JWT',
            'alg' => self::SUPPORTED_ALGORITHM,
        ];

        $now = time();
        $claims = array_merge([
            'iss' => config('app.url', 'https://ubuyee.abrarhasan.dev'),
            'jti' => bin2hex(random_bytes(16)),
            'iat' => $now,
            'nbf' => $now,
            'exp' => $now + $ttlSeconds,
        ], $payload);

        $encodedHeader = self::base64UrlEncode(json_encode($header, JSON_UNESCAPED_SLASHES));
        $encodedPayload = self::base64UrlEncode(json_encode($claims, JSON_UNESCAPED_SLASHES));

        $signature = hash_hmac('sha256', "{$encodedHeader}.{$encodedPayload}", $key, true);
        $encodedSignature = self::base64UrlEncode($signature);

        return "{$encodedHeader}.{$encodedPayload}.{$encodedSignature}";
    }

    /**
     * Decode and strictly verify a JWT token.
     * Rejects 'none' algorithm, signature mismatches, expired tokens, and prematurely presented tokens.
     *
     * @param string $token
     * @param string|null $secretKey
     * @return array Decoded payload claims
     * @throws SecurityException
     */
    public static function decode(string $token, ?string $secretKey = null): array
    {
        $key = self::resolveKey($secretKey);
        $parts = explode('.', trim($token));

        if (count($parts) !== 3) {
            throw new SecurityException("Malformed JWT token structure.", 401, 'jwt_malformed');
        }

        [$encodedHeader, $encodedPayload, $encodedSignature] = $parts;

        // 1. Decode and verify Header
        $headerJson = self::base64UrlDecode($encodedHeader);
        $header = json_decode($headerJson, true);

        if (!is_array($header) || empty($header['alg'])) {
            throw new SecurityException("Invalid JWT header.", 401, 'jwt_header');
        }

        // Critical: Reject algorithm confusion and 'none' exploit
        if ($header['alg'] !== self::SUPPORTED_ALGORITHM) {
            throw new SecurityException("Unsupported JWT algorithm [{$header['alg']}]. Only HS256 is permitted.", 401, 'jwt_alg_mismatch');
        }

        // 2. Verify Signature
        $expectedSignature = hash_hmac('sha256', "{$encodedHeader}.{$encodedPayload}", $key, true);
        $providedSignature = self::base64UrlDecode($encodedSignature);

        if (!hash_equals($expectedSignature, $providedSignature)) {
            throw new SecurityException("JWT signature verification failed.", 401, 'jwt_invalid_signature');
        }

        // 3. Decode and verify Payload claims
        $payloadJson = self::base64UrlDecode($encodedPayload);
        $payload = json_decode($payloadJson, true);

        if (!is_array($payload)) {
            throw new SecurityException("Invalid JWT payload claims.", 401, 'jwt_payload');
        }

        $now = time();

        // Expiration check
        if (isset($payload['exp']) && $now >= (int) $payload['exp']) {
            throw new SecurityException("JWT token has expired.", 401, 'jwt_expired');
        }

        // Not Before check
        if (isset($payload['nbf']) && $now < (int) $payload['nbf']) {
            throw new SecurityException("JWT token is not active yet.", 401, 'jwt_immature');
        }

        return $payload;
    }

    /**
     * Issue a single-use Refresh Token.
     */
    public static function issueRefreshToken(int $userId, ?string $secretKey = null, int $ttlSeconds = self::DEFAULT_REFRESH_TTL): string
    {
        return self::encode([
            'sub' => $userId,
            'type' => 'refresh',
        ], $secretKey, $ttlSeconds);
    }

    /**
     * Rotate a Refresh Token:
     * - Verifies token is valid and of type 'refresh'
     * - Checks if token was already used (reuse detection)
     * - Issues a new Access Token AND a new Refresh Token
     *
     * @param string $refreshToken
     * @param string|null $secretKey
     * @return array{access_token: string, refresh_token: string, user_id: int}
     * @throws SecurityException
     */
    public static function rotateRefreshToken(string $refreshToken, ?string $secretKey = null): array
    {
        $claims = self::decode($refreshToken, $secretKey);

        if (($claims['type'] ?? '') !== 'refresh') {
            throw new SecurityException("Invalid token type. Expected refresh token.", 401, 'jwt_invalid_type');
        }

        $jti = (string) ($claims['jti'] ?? '');
        $userId = (int) ($claims['sub'] ?? 0);

        // Check if token was already revoked (Reuse Detection)
        $revokedKey = 'revoked_jwt:' . $jti;
        if (RateLimiter::tooManyAttempts($revokedKey, 1)) {
            // Breach detection: Token reuse attempt! Invalidate all refresh tokens for this user
            RateLimiter::hit('user_revoked_all:' . $userId, 86400 * 30);
            throw new SecurityException("Refresh token reuse detected! All active sessions have been revoked for security.", 401, 'jwt_token_reuse');
        }

        // Check if user has global revocation active
        if (RateLimiter::tooManyAttempts('user_revoked_all:' . $userId, 1)) {
            throw new SecurityException("User authentication has been globally revoked.", 401, 'jwt_global_revoked');
        }

        // Mark current refresh token JTI as used/revoked
        RateLimiter::hit($revokedKey, self::DEFAULT_REFRESH_TTL);

        // Issue fresh token pair (Rotation)
        $newAccessToken = self::encode([
            'sub' => $userId,
            'type' => 'access',
        ], $secretKey, self::DEFAULT_ACCESS_TTL);

        $newRefreshToken = self::issueRefreshToken($userId, $secretKey, self::DEFAULT_REFRESH_TTL);

        return [
            'access_token' => $newAccessToken,
            'refresh_token' => $newRefreshToken,
            'user_id' => $userId,
        ];
    }

    /**
     * Revoke all tokens for a user globally.
     */
    public static function revokeAllUserTokens(int $userId): void
    {
        RateLimiter::hit('user_revoked_all:' . $userId, 86400 * 30);
    }

    private static function resolveKey(?string $key): string
    {
        $resolved = $key ?? config('app.key') ?? env('APP_KEY', 'ubuyee_jwt_master_secret_2026_secured');
        if (strlen($resolved) < 16) {
            $resolved = str_pad($resolved, 32, '0');
        }
        return $resolved;
    }

    private static function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private static function base64UrlDecode(string $data): string
    {
        $remainder = strlen($data) % 4;
        if ($remainder) {
            $data .= str_repeat('=', 4 - $remainder);
        }
        return (string) base64_decode(strtr($data, '-_', '+/'));
    }
}
