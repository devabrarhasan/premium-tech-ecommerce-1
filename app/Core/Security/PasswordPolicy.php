<?php

declare(strict_types=1);

namespace App\Core\Security;

/**
 * PasswordPolicy
 *
 * Enforces strong password rules:
 * - Minimum character length
 * - Complexity requirements (uppercase, lowercase, digits, symbols)
 * - Blacklist of common/breached passwords
 * - Username/email similarity rejection
 * - Password entropy & strength scoring
 */
class PasswordPolicy
{
    private const COMMON_PASSWORDS = [
        'password', 'password123', 'admin', 'admin123', '123456', '12345678',
        '123456789', 'qwerty', 'letmein', 'welcome', 'monkey', 'football',
        'superman', 'iloveyou', 'root', 'default', 'pass1234', 'secret',
    ];

    /**
     * Validate password against policy requirements.
     *
     * @param string $password
     * @param string|null $userIdentifier (email or username to check against similarity)
     * @param int $minLength
     * @return array{valid: bool, score: int, errors: string[]}
     */
    public static function validate(string $password, ?string $userIdentifier = null, int $minLength = 8): array
    {
        $errors = [];

        // 1. Minimum length
        if (mb_strlen($password) < $minLength) {
            $errors[] = "Password must be at least {$minLength} characters long.";
        }

        // 2. Uppercase letter requirement
        if (!preg_match('/[A-Z]/', $password)) {
            $errors[] = "Password must contain at least one uppercase letter (A-Z).";
        }

        // 3. Lowercase letter requirement
        if (!preg_match('/[a-z]/', $password)) {
            $errors[] = "Password must contain at least one lowercase letter (a-z).";
        }

        // 4. Digit requirement
        if (!preg_match('/[0-9]/', $password)) {
            $errors[] = "Password must contain at least one number (0-9).";
        }

        // 5. Special character requirement
        if (!preg_match('/[!@#$%^&*()_+\-=\[\]{};\':"\\\\|,.<>\/?~`]/', $password)) {
            $errors[] = "Password must contain at least one special character (!@#$%^&*...).";
        }

        // 6. Prohibit common weak passwords
        $lowerPassword = strtolower($password);
        if (in_array($lowerPassword, self::COMMON_PASSWORDS, true)) {
            $errors[] = "This password is too common and easily guessed. Please choose a more secure password.";
        }

        // 7. Prohibit similarity to username / email
        if (!empty($userIdentifier)) {
            $identParts = explode('@', strtolower($userIdentifier));
            $localPart = $identParts[0];

            if (strlen($localPart) >= 3 && str_contains($lowerPassword, $localPart)) {
                $errors[] = "Password cannot contain your name, email, or username.";
            }
        }

        $score = self::getStrengthScore($password);

        return [
            'valid' => empty($errors),
            'score' => $score,
            'errors' => $errors,
        ];
    }

    /**
     * Convenience method to check if password is valid.
     */
    public static function isValid(string $password, ?string $userIdentifier = null, int $minLength = 8): bool
    {
        $res = self::validate($password, $userIdentifier, $minLength);
        return $res['valid'];
    }

    /**
     * Calculate password strength score from 0 to 100.
     */
    public static function getStrengthScore(string $password): int
    {
        $len = strlen($password);
        if ($len === 0) {
            return 0;
        }

        $score = 0;

        // Length contribution (up to 40 pts)
        $score += min(40, $len * 3);

        // Character diversity (up to 40 pts)
        if (preg_match('/[a-z]/', $password)) $score += 10;
        if (preg_match('/[A-Z]/', $password)) $score += 10;
        if (preg_match('/[0-9]/', $password)) $score += 10;
        if (preg_match('/[^a-zA-Z0-9]/', $password)) $score += 10;

        // Variety bonus (up to 20 pts)
        $uniqueChars = count(count_chars($password, 1));
        if ($uniqueChars > 8) $score += 10;
        if ($uniqueChars > 12) $score += 10;

        return min(100, $score);
    }
}
