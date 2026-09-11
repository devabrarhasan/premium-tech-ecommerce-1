<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use App\Models\User;
use PDO;

class UserRepository extends BaseRepository
{
    protected string $table = 'users';
    protected ?string $modelClass = User::class;

    public function __construct(?PDO $db = null)
    {
        parent::__construct($db ?? Database::getConnection());
    }

    public function findByEmail(string $email): ?User
    {
        $stmt = $this->getConnection()->prepare("SELECT * FROM `{$this->table}` WHERE `email` = :email LIMIT 1");
        $stmt->execute(['email' => strtolower(trim($email))]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? new User($row) : null;
    }

    public function findByResetToken(string $token): ?User
    {
        $stmt = $this->getConnection()->prepare(
            "SELECT * FROM `{$this->table}` WHERE `reset_token` = :token LIMIT 1"
        );
        $stmt->execute(['token' => $token]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        // Check expiration in PHP to avoid server timezone discrepancies
        if (!empty($row['reset_token_expires_at'])) {
            if (strtotime($row['reset_token_expires_at']) < time()) {
                return null;
            }
        }

        return new User($row);
    }

    public function updatePassword(int $userId, string $hashedPassword): bool
    {
        $stmt = $this->getConnection()->prepare(
            "UPDATE `{$this->table}` SET `password` = :pw, `reset_token` = NULL, `reset_token_expires_at` = NULL WHERE `id` = :id"
        );
        return $stmt->execute([
            'pw' => $hashedPassword,
            'id' => $userId,
        ]);
    }

    public function setResetToken(int $userId, string $token, string $expiresAt): bool
    {
        $stmt = $this->getConnection()->prepare(
            "UPDATE `{$this->table}` SET `reset_token` = :token, `reset_token_expires_at` = :exp WHERE `id` = :id"
        );
        return $stmt->execute([
            'token' => $token,
            'exp' => $expiresAt,
            'id' => $userId,
        ]);
    }

    public function clearResetToken(int $userId): bool
    {
        $stmt = $this->getConnection()->prepare(
            "UPDATE `{$this->table}` SET `reset_token` = NULL, `reset_token_expires_at` = NULL WHERE `id` = :id"
        );
        return $stmt->execute(['id' => $userId]);
    }

    public function markEmailVerified(int $userId): bool
    {
        $stmt = $this->getConnection()->prepare(
            "UPDATE `{$this->table}` SET `email_verified_at` = CURRENT_TIMESTAMP WHERE `id` = :id"
        );
        return $stmt->execute(['id' => $userId]);
    }
}
