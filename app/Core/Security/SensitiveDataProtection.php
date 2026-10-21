<?php

declare(strict_types=1);

namespace App\Core\Security;

/**
 * SensitiveDataProtection
 *
 * Implements masking, redaction, and protection of Personally Identifiable
 * Information (PII) and financial data when displaying, logging, or exporting
 * database records.
 */
class SensitiveDataProtection
{
    private const SENSITIVE_KEYS = [
        'password',
        'password_hash',
        'remember_token',
        'api_key',
        'secret',
        'secret_key',
        'token',
        'access_token',
        'refresh_token',
        'card_number',
        'credit_card',
        'cvv',
        'cvc',
        'pin',
        'two_factor_secret',
        'recovery_codes',
        'auth_token',
    ];

    /**
     * Mask an email address (e.g. "abrar.hasan@example.com" -> "a***n@example.com").
     */
    public static function maskEmail(?string $email): string
    {
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return '***@***.***';
        }

        [$username, $domain] = explode('@', $email, 2);
        $len = strlen($username);

        if ($len <= 2) {
            $maskedUser = substr($username, 0, 1) . '*';
        } else {
            $maskedUser = substr($username, 0, 1) . str_repeat('*', min(5, $len - 2)) . substr($username, -1);
        }

        return $maskedUser . '@' . $domain;
    }

    /**
     * Mask a phone number (e.g. "+8801712345678" -> "+88017****5678").
     */
    public static function maskPhone(?string $phone): string
    {
        if (empty($phone)) {
            return '****';
        }

        $clean = preg_replace('/[^\d+]/', '', $phone);
        $len = strlen($clean);

        if ($len <= 4) {
            return str_repeat('*', $len);
        }

        $start = substr($clean, 0, min(5, $len - 4));
        $end = substr($clean, -4);

        return $start . '****' . $end;
    }

    /**
     * Mask a credit or debit card number (e.g. "4532-1234-5678-9012" -> "****-****-****-9012").
     */
    public static function maskCard(?string $card): string
    {
        if (empty($card)) {
            return '****-****-****-****';
        }

        $digits = preg_replace('/\D/', '', $card);
        $len = strlen($digits);

        if ($len < 4) {
            return '****';
        }

        $last4 = substr($digits, -4);
        return '****-****-****-' . $last4;
    }

    /**
     * Mask a generic string retaining only first and last characters.
     */
    public static function maskString(?string $str, int $visible = 2): string
    {
        if (empty($str)) {
            return '';
        }

        $len = strlen($str);
        if ($len <= ($visible * 2)) {
            return str_repeat('*', $len);
        }

        return substr($str, 0, $visible) . str_repeat('*', min(6, $len - ($visible * 2))) . substr($str, -$visible);
    }

    /**
     * Sanitize a database row or entity array, redacting sensitive fields.
     *
     * @param array<string, mixed> $record
     * @param string[] $additionalSensitiveFields
     * @return array<string, mixed>
     */
    public static function sanitizeRecord(array $record, array $additionalSensitiveFields = []): array
    {
        $sensitive = array_merge(self::SENSITIVE_KEYS, $additionalSensitiveFields);

        foreach ($record as $key => $value) {
            $lowerKey = strtolower((string) $key);

            if (in_array($lowerKey, $sensitive, true)) {
                $record[$key] = '[REDACTED]';
                continue;
            }

            if (str_contains($lowerKey, 'email') && is_string($value)) {
                $record[$key] = self::maskEmail($value);
            } elseif ((str_contains($lowerKey, 'phone') || str_contains($lowerKey, 'mobile')) && is_string($value)) {
                $record[$key] = self::maskPhone($value);
            } elseif ((str_contains($lowerKey, 'card') || str_contains($lowerKey, 'account_no')) && is_string($value)) {
                $record[$key] = self::maskCard($value);
            } elseif (is_array($value)) {
                $record[$key] = self::sanitizeRecord($value, $additionalSensitiveFields);
            }
        }

        return $record;
    }
}
