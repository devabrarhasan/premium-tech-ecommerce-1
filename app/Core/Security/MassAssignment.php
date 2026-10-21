<?php

declare(strict_types=1);

namespace App\Core\Security;

class MassAssignment
{
    /**
     * Globally protected fields that must never be set through generic mass assignment.
     */
    private const GLOBALLY_PROTECTED = [
        'id',
        'role',
        'is_admin',
        'admin',
        'is_super_admin',
        'permissions',
        'password_hash',
        'email_verified_at',
        'remember_token',
        'balance',
        'wallet_balance',
        'loyalty_points',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    /**
     * Filter input data to only include specified allowed fillable fields.
     *
     * @param array $data Input key-value pairs
     * @param array $allowedFields Whitelist of allowed field names
     * @param array $additionalProtected Optional additional protected keys
     * @return array Sanitized array containing only permitted keys
     */
    public static function filter(array $data, array $allowedFields, array $additionalProtected = []): array
    {
        $filtered = [];
        $protected = array_merge(self::GLOBALLY_PROTECTED, $additionalProtected);

        foreach ($allowedFields as $field) {
            if (in_array($field, $protected, true)) {
                continue; // Skip globally protected field even if accidentally whitelisted
            }

            if (array_key_exists($field, $data)) {
                $filtered[$field] = $data[$field];
            }
        }

        return $filtered;
    }

    /**
     * Strip protected fields from an array.
     */
    public static function stripProtected(array $data, array $additionalProtected = []): array
    {
        $protected = array_merge(self::GLOBALLY_PROTECTED, $additionalProtected);

        foreach ($protected as $key) {
            unset($data[$key]);
        }

        return $data;
    }
}
