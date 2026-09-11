<?php

declare(strict_types=1);

namespace App\Core\Security;

class Hash
{
    /**
     * Hash a plain-text password using default secure algorithm (Bcrypt/Argon2).
     */
    public static function make(string $password): string
    {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }

    /**
     * Check a plain-text password against a stored hash.
     */
    public static function check(string $password, string $hashedValue): bool
    {
        if ($hashedValue === '' || !password_get_info($hashedValue)['algo']) {
            return false;
        }

        return password_verify($password, $hashedValue);
    }

    /**
     * Check if the given hash needs to be re-hashed with updated algorithm or cost.
     */
    public static function needsRehash(string $hashedValue): bool
    {
        return password_needs_rehash($hashedValue, PASSWORD_BCRYPT, ['cost' => 12]);
    }
}
