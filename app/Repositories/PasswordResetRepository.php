<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use PDO;

class PasswordResetRepository extends BaseRepository
{
    protected string $table = 'password_resets';

    public function __construct(?PDO $db = null)
    {
        parent::__construct($db ?? Database::getConnection());
    }

    /**
     * Create a new password reset tracking record.
     * Automatically invalidates prior unused tokens for this email.
     */
    public function createRecord(
        string $email,
        string $token,
        string $expiresAt,
        ?string $ipAddress = null,
        ?string $userAgent = null
    ): bool {
        $db = $this->getConnection();

        // Invalidate prior unused tokens for this email
        $invalidateStmt = $db->prepare(
            "UPDATE `{$this->table}` SET `used_at` = CURRENT_TIMESTAMP WHERE `email` = :email AND `used_at` IS NULL"
        );
        $invalidateStmt->execute(['email' => strtolower(trim($email))]);

        // Insert fresh token record
        $stmt = $db->prepare(
            "INSERT INTO `{$this->table}` (`email`, `token`, `ip_address`, `user_agent`, `expires_at`, `created_at`)
             VALUES (:email, :token, :ip, :ua, :expires_at, CURRENT_TIMESTAMP)"
        );

        return $stmt->execute([
            'email' => strtolower(trim($email)),
            'token' => trim($token),
            'ip' => $ipAddress,
            'ua' => $userAgent ? substr($userAgent, 0, 500) : null,
            'expires_at' => $expiresAt,
        ]);
    }

    /**
     * Find a valid, unexpired and unused token record.
     */
    public function findValidByToken(string $token): ?array
    {
        $token = trim($token);
        if ($token === '') {
            return null;
        }

        $stmt = $this->getConnection()->prepare(
            "SELECT * FROM `{$this->table}` 
             WHERE `token` = :token 
               AND `used_at` IS NULL 
             LIMIT 1"
        );
        $stmt->execute(['token' => $token]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        // Verify expiration in PHP to prevent database timezone skew
        if (strtotime($row['expires_at']) < time()) {
            return null;
        }

        return $row;
    }

    /**
     * Mark a reset token as used.
     */
    public function markAsUsed(string $token): bool
    {
        $stmt = $this->getConnection()->prepare(
            "UPDATE `{$this->table}` SET `used_at` = CURRENT_TIMESTAMP WHERE `token` = :token"
        );
        return $stmt->execute(['token' => trim($token)]);
    }

    /**
     * Invalidate all tokens for an email.
     */
    public function invalidateAll(string $email): bool
    {
        $stmt = $this->getConnection()->prepare(
            "UPDATE `{$this->table}` SET `used_at` = CURRENT_TIMESTAMP WHERE `email` = :email AND `used_at` IS NULL"
        );
        return $stmt->execute(['email' => strtolower(trim($email))]);
    }

    /**
     * Check cooldown remaining in seconds for an email (e.g. 60 seconds).
     * Returns remaining seconds to wait, or 0 if allowed.
     */
    public function getCooldownRemaining(string $email, int $cooldownSeconds = 60): int
    {
        $stmt = $this->getConnection()->prepare(
            "SELECT UNIX_TIMESTAMP(`created_at`) as req_time 
             FROM `{$this->table}` 
             WHERE `email` = :email 
             ORDER BY `id` DESC 
             LIMIT 1"
        );
        $stmt->execute(['email' => strtolower(trim($email))]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row || empty($row['req_time'])) {
            return 0;
        }

        $elapsed = time() - (int) $row['req_time'];
        if ($elapsed < $cooldownSeconds) {
            return $cooldownSeconds - $elapsed;
        }

        return 0;
    }
}
