<?php

declare(strict_types=1);

namespace App\Core\Security;

use RuntimeException;

/**
 * DatabaseEncryption
 *
 * Implements field-level database column encryption & decryption
 * using OpenSSL AES-256-GCM (Authenticated Encryption with Associated Data).
 *
 * Protects sensitive columns (e.g., API keys, secrets, recovery codes, PII)
 * before storing them in database tables.
 */
class DatabaseEncryption
{
    private const CIPHER = 'aes-256-gcm';
    private const TAG_LENGTH = 16;
    private const IV_LENGTH = 12; // 96-bit recommended for GCM

    /**
     * Get or derive the 256-bit encryption key.
     */
    private static function getKey(?string $customKey = null): string
    {
        $rawKey = $customKey ?: (string) env('DB_ENCRYPTION_KEY', env('APP_KEY', 'default_sec_db_key_32_bytes_2026!'));
        return hash('sha256', $rawKey, true); // Always 32 bytes binary
    }

    /**
     * Encrypt a plaintext value.
     * Returns a base64-encoded payload containing IV + Tag + Ciphertext.
     */
    public static function encrypt(string|int|float $value, ?string $key = null, string $aad = ''): string
    {
        $plaintext = (string) $value;
        $binaryKey = self::getKey($key);
        $iv = random_bytes(self::IV_LENGTH);
        $tag = '';

        $ciphertext = openssl_encrypt(
            $plaintext,
            self::CIPHER,
            $binaryKey,
            OPENSSL_RAW_DATA,
            $iv,
            $tag,
            $aad,
            self::TAG_LENGTH
        );

        if ($ciphertext === false) {
            throw new RuntimeException('Database field encryption failed: ' . openssl_error_string());
        }

        // Pack: IV (12) + TAG (16) + CIPHERTEXT
        $packed = $iv . $tag . $ciphertext;

        return 'enc:v1:' . base64_encode($packed);
    }

    /**
     * Decrypt an encrypted database field.
     * Returns the original plaintext string, or null on failure.
     */
    public static function decrypt(string $payload, ?string $key = null, string $aad = ''): ?string
    {
        if (!str_starts_with($payload, 'enc:v1:')) {
            // Not encrypted or legacy plaintext
            return $payload;
        }

        $rawEncoded = substr($payload, 7);
        $packed = base64_decode($rawEncoded, true);

        if ($packed === false || strlen($packed) < (self::IV_LENGTH + self::TAG_LENGTH)) {
            return null;
        }

        $binaryKey = self::getKey($key);
        $iv = substr($packed, 0, self::IV_LENGTH);
        $tag = substr($packed, self::IV_LENGTH, self::TAG_LENGTH);
        $ciphertext = substr($packed, self::IV_LENGTH + self::TAG_LENGTH);

        $decrypted = openssl_decrypt(
            $ciphertext,
            self::CIPHER,
            $binaryKey,
            OPENSSL_RAW_DATA,
            $iv,
            $tag,
            $aad
        );

        return ($decrypted !== false) ? $decrypted : null;
    }

    /**
     * Check whether a value is encrypted with this service.
     */
    public static function isEncrypted(string $value): bool
    {
        return str_starts_with($value, 'enc:v1:');
    }

    /**
     * Encrypt an associative array of columns for a model/record.
     *
     * @param array<string, mixed> $data
     * @param string[] $columns
     * @return array<string, mixed>
     */
    public static function encryptColumns(array $data, array $columns, ?string $key = null): array
    {
        foreach ($columns as $column) {
            if (isset($data[$column]) && is_scalar($data[$column])) {
                $data[$column] = self::encrypt((string) $data[$column], $key, $column);
            }
        }
        return $data;
    }

    /**
     * Decrypt an associative array of columns for a model/record.
     *
     * @param array<string, mixed> $data
     * @param string[] $columns
     * @return array<string, mixed>
     */
    public static function decryptColumns(array $data, array $columns, ?string $key = null): array
    {
        foreach ($columns as $column) {
            if (isset($data[$column]) && is_string($data[$column])) {
                $dec = self::decrypt($data[$column], $key, $column);
                if ($dec !== null) {
                    $data[$column] = $dec;
                }
            }
        }
        return $data;
    }
}
