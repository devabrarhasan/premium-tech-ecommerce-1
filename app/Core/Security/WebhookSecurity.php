<?php

declare(strict_types=1);

namespace App\Core\Security;

class WebhookSecurity
{
    /**
     * Verify HMAC SHA-256 webhook signature.
     *
     * @param string $rawPayload Raw request body
     * @param string $signature Provided signature from header or payload
     * @param string $secret Shared webhook secret
     * @return bool
     */
    public static function verifySignature(string $rawPayload, string $signature, string $secret): bool
    {
        $signature = trim($signature);
        if ($signature === '' || $secret === '') {
            return false;
        }

        // Strip prefix if formatted like sha256=...
        if (str_starts_with($signature, 'sha256=')) {
            $signature = substr($signature, 7);
        }

        $expected = hash_hmac('sha256', $rawPayload, $secret);

        return hash_equals($expected, $signature);
    }

    /**
     * Verify webhook timestamp to prevent replay attacks.
     *
     * @param int|string $timestamp Unix timestamp or ISO-8601 string
     * @param int $toleranceSeconds Max allowable drift (default 300s = 5 minutes)
     * @return bool
     */
    public static function verifyTimestamp(int|string $timestamp, int $toleranceSeconds = 300): bool
    {
        $epoch = is_numeric($timestamp) ? (int) $timestamp : strtotime((string) $timestamp);

        if (!$epoch || $epoch <= 0) {
            return false;
        }

        $diff = abs(time() - $epoch);

        return $diff <= $toleranceSeconds;
    }
}
