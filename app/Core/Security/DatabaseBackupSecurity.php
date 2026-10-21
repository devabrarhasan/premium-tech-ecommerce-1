<?php

declare(strict_types=1);

namespace App\Core\Security;

use RuntimeException;

/**
 * DatabaseBackupSecurity
 *
 * Implements cryptographic backup security and Encryption at Rest for database dumps.
 * Uses AES-256-CBC with PBKDF2 key derivation and HMAC-SHA256 authentication (Encrypt-then-MAC).
 * Sets restrictive file permissions (0600) on generated files.
 */
class DatabaseBackupSecurity
{
    private const CIPHER = 'aes-256-cbc';
    private const PBKDF2_ITERATIONS = 100000;
    private const SALT_LENGTH = 16;
    private const IV_LENGTH = 16;
    private const HMAC_ALGO = 'sha256';

    /**
     * Derive encryption and HMAC keys from passphrase and salt.
     */
    private static function deriveKeys(string $passphrase, string $salt): array
    {
        // 64 bytes total: 32 bytes for encryption, 32 bytes for HMAC
        $keyMaterial = hash_pbkdf2('sha256', $passphrase, $salt, self::PBKDF2_ITERATIONS, 64, true);
        return [
            'encKey' => substr($keyMaterial, 0, 32),
            'macKey' => substr($keyMaterial, 32, 32),
        ];
    }

    /**
     * Get default passphrase from environment or app key.
     */
    private static function getPassphrase(?string $customPassphrase = null): string
    {
        return $customPassphrase ?: (string) env('BACKUP_ENCRYPTION_KEY', env('APP_KEY', 'default_backup_master_key_2026!'));
    }

    /**
     * Encrypt a database SQL backup file.
     * Output format: [HEADER: 8 bytes] + [SALT: 16 bytes] + [IV: 16 bytes] + [HMAC: 32 bytes] + [CIPHERTEXT]
     *
     * @param string $sourceSqlPath Path to plaintext .sql backup
     * @param string|null $outputEncPath Destination path (defaults to $sourceSqlPath . '.enc')
     * @param string|null $passphrase Custom encryption passphrase
     * @return string The output encrypted file path
     */
    public static function encryptBackup(string $sourceSqlPath, ?string $outputEncPath = null, ?string $passphrase = null): string
    {
        if (!file_exists($sourceSqlPath)) {
            throw new RuntimeException("Source SQL backup not found: {$sourceSqlPath}");
        }

        $outputPath = $outputEncPath ?: ($sourceSqlPath . '.enc');
        $secret = self::getPassphrase($passphrase);

        $plaintext = file_get_contents($sourceSqlPath);
        if ($plaintext === false) {
            throw new RuntimeException("Failed to read source SQL backup: {$sourceSqlPath}");
        }

        $salt = random_bytes(self::SALT_LENGTH);
        $iv = random_bytes(self::IV_LENGTH);

        $keys = self::deriveKeys($secret, $salt);
        $ciphertext = openssl_encrypt($plaintext, self::CIPHER, $keys['encKey'], OPENSSL_RAW_DATA, $iv);

        if ($ciphertext === false) {
            throw new RuntimeException("Encryption of backup failed: " . openssl_error_string());
        }

        // Encrypt-then-MAC: HMAC over (SALT + IV + CIPHERTEXT)
        $mac = hash_hmac(self::HMAC_ALGO, $salt . $iv . $ciphertext, $keys['macKey'], true);

        // Header: "PTBCK_V1" (8 bytes)
        $header = "PTBCK_V1";
        $finalPayload = $header . $salt . $iv . $mac . $ciphertext;

        if (file_put_contents($outputPath, $finalPayload) === false) {
            throw new RuntimeException("Failed to write encrypted backup to: {$outputPath}");
        }

        // Restrict file permissions to owner read/write only (0600)
        @chmod($outputPath, 0600);

        return $outputPath;
    }

    /**
     * Decrypt an encrypted database backup file.
     *
     * @param string $sourceEncPath Path to encrypted .sql.enc backup
     * @param string|null $outputSqlPath Destination path for decrypted SQL
     * @param string|null $passphrase Custom encryption passphrase
     * @return string The output decrypted SQL file path
     */
    public static function decryptBackup(string $sourceEncPath, ?string $outputSqlPath = null, ?string $passphrase = null): string
    {
        if (!file_exists($sourceEncPath)) {
            throw new RuntimeException("Encrypted backup not found: {$sourceEncPath}");
        }

        $outputPath = $outputSqlPath ?: (str_ends_with($sourceEncPath, '.enc') ? substr($sourceEncPath, 0, -4) : ($sourceEncPath . '.sql'));
        $secret = self::getPassphrase($passphrase);

        $data = file_get_contents($sourceEncPath);
        if ($data === false) {
            throw new RuntimeException("Failed to read encrypted backup: {$sourceEncPath}");
        }

        $minLen = 8 + self::SALT_LENGTH + self::IV_LENGTH + 32; // Header (8) + Salt (16) + IV (16) + MAC (32)
        if (strlen($data) < $minLen) {
            throw new RuntimeException("Invalid or truncated encrypted backup file format.");
        }

        $header = substr($data, 0, 8);
        if ($header !== "PTBCK_V1") {
            throw new RuntimeException("Unsupported backup encryption format or corrupted header.");
        }

        $offset = 8;
        $salt = substr($data, $offset, self::SALT_LENGTH);
        $offset += self::SALT_LENGTH;
        $iv = substr($data, $offset, self::IV_LENGTH);
        $offset += self::IV_LENGTH;
        $expectedMac = substr($data, $offset, 32);
        $offset += 32;
        $ciphertext = substr($data, $offset);

        $keys = self::deriveKeys($secret, $salt);

        // Verify HMAC integrity
        $calculatedMac = hash_hmac(self::HMAC_ALGO, $salt . $iv . $ciphertext, $keys['macKey'], true);
        if (!hash_equals($expectedMac, $calculatedMac)) {
            throw new RuntimeException("Backup integrity check failed: HMAC mismatch (corrupted or tampered backup).");
        }

        $plaintext = openssl_decrypt($ciphertext, self::CIPHER, $keys['encKey'], OPENSSL_RAW_DATA, $iv);
        if ($plaintext === false) {
            throw new RuntimeException("Decryption of backup failed: " . openssl_error_string());
        }

        if (file_put_contents($outputPath, $plaintext) === false) {
            throw new RuntimeException("Failed to write decrypted SQL to: {$outputPath}");
        }

        @chmod($outputPath, 0600);

        return $outputPath;
    }

    /**
     * Check if a backup file is encrypted with our format.
     */
    public static function isEncrypted(string $filePath): bool
    {
        if (!file_exists($filePath) || filesize($filePath) < 8) {
            return false;
        }

        $handle = fopen($filePath, 'rb');
        if (!$handle) {
            return false;
        }

        $header = fread($handle, 8);
        fclose($handle);

        return $header === "PTBCK_V1";
    }
}
