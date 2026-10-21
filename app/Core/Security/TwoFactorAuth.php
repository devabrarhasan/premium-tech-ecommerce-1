<?php

declare(strict_types=1);

namespace App\Core\Security;

class TwoFactorAuth
{
    private const BASE32_ALPHABET = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

    /**
     * Generate a new 16-character Base32 secret for TOTP.
     */
    public static function generateSecret(int $length = 16): string
    {
        $alphabet = self::BASE32_ALPHABET;
        $secret = '';
        $bytes = random_bytes($length);

        for ($i = 0; $i < $length; $i++) {
            $secret .= $alphabet[ord($bytes[$i]) % 32];
        }

        return $secret;
    }

    /**
     * Generate standard otpauth:// URL for QR code generation.
     */
    public static function getQrCodeUri(string $accountName, string $secret, string $issuer = 'TechStore'): string
    {
        return sprintf(
            'otpauth://totp/%s:%s?secret=%s&issuer=%s&algorithm=SHA1&digits=6&period=30',
            rawurlencode($issuer),
            rawurlencode($accountName),
            $secret,
            rawurlencode($issuer)
        );
    }

    /**
     * Verify a 6-digit TOTP code against a secret key.
     * Supports clock drift tolerance of +/- 1 time-step (30 seconds).
     *
     * @param string $secret Base32 secret key
     * @param string $code 6-digit user-provided code
     * @param int $window Window tolerance (+/- 1 step)
     * @return bool
     */
    public static function verifyCode(string $secret, string $code, int $window = 1): bool
    {
        $code = trim($code);
        if (strlen($code) !== 6 || !ctype_digit($code)) {
            return false;
        }

        $currentTimeSlice = (int) floor(time() / 30);

        for ($i = -$window; $i <= $window; $i++) {
            $calculatedCode = self::calculateCode($secret, $currentTimeSlice + $i);
            if (hash_equals($calculatedCode, $code)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Calculate 6-digit TOTP code for a specific time-slice using RFC 6238 / RFC 4226.
     */
    public static function calculateCode(string $secret, int $timeSlice): string
    {
        $secretKey = self::base32Decode($secret);

        // Pack time slice into 8-byte big-endian binary string
        $timeData = pack('N*', 0) . pack('N*', $timeSlice);

        // Compute HMAC-SHA1
        $hash = hash_hmac('sha1', $timeData, $secretKey, true);

        // Dynamic truncation (RFC 4226)
        $offset = ord(substr($hash, -1)) & 0x0F;
        $truncatedHash = substr($hash, $offset, 4);

        // Unpack into unsigned 32-bit integer
        $value = unpack('N', $truncatedHash)[1];
        $value = $value & 0x7FFFFFFF;

        $modulo = $value % 1000000;

        return str_pad((string) $modulo, 6, '0', STR_PAD_LEFT);
    }

    /**
     * Generate set of single-use backup recovery codes.
     *
     * @param int $count Number of codes to generate
     * @return array<string>
     */
    public static function generateRecoveryCodes(int $count = 8): array
    {
        $codes = [];
        for ($i = 0; $i < $count; $i++) {
            $codes[] = sprintf('%04d-%04d', random_int(1000, 9999), random_int(1000, 9999));
        }
        return $codes;
    }

    /**
     * Decode a Base32 string to binary.
     */
    private static function base32Decode(string $b32): string
    {
        $b32 = strtoupper(trim($b32));
        $alphabet = self::BASE32_ALPHABET;
        $buffer = 0;
        $bitsLeft = 0;
        $output = '';

        for ($i = 0; $i < strlen($b32); $i++) {
            $val = strpos($alphabet, $b32[$i]);
            if ($val === false) {
                continue;
            }

            $buffer = ($buffer << 5) | $val;
            $bitsLeft += 5;

            if ($bitsLeft >= 8) {
                $bitsLeft -= 8;
                $output .= chr(($buffer >> $bitsLeft) & 0xFF);
            }
        }

        return $output;
    }
}
