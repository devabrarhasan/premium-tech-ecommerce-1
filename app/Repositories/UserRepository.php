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

    /**
     * Update customer profile details (PRD Section 70: Name, Email, Phone, Avatar).
     *
     * @param int $userId
     * @param array $data
     * @return bool
     */
    public function updateProfile(int $userId, array $data): bool
    {
        $fields = [];
        $params = ['id' => $userId];

        if (isset($data['name'])) {
            $fields[] = "`name` = :name";
            $params['name'] = trim((string) $data['name']);
        }

        if (isset($data['phone'])) {
            $fields[] = "`phone` = :phone";
            $params['phone'] = trim((string) $data['phone']);
        }

        if (isset($data['avatar'])) {
            $fields[] = "`avatar` = :avatar";
            $params['avatar'] = trim((string) $data['avatar']);
        }

        if (isset($data['email'])) {
            $fields[] = "`email` = :email";
            $params['email'] = strtolower(trim((string) $data['email']));
        }

        if (empty($fields)) {
            return true;
        }

        $fields[] = "`updated_at` = NOW()";
        $sql = "UPDATE `{$this->table}` SET " . implode(', ', $fields) . " WHERE `id` = :id";
        $stmt = $this->getConnection()->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Verify customer plain password against database password hash.
     *
     * @param int $userId
     * @param string $plainPassword
     * @return bool
     */
    public function verifyPassword(int $userId, string $plainPassword): bool
    {
        $user = $this->find($userId);
        if (!$user || empty($user->password)) {
            return false;
        }

        return \App\Core\Security\Hash::check($plainPassword, (string) $user->password);
    }

    /**
     * Find a user by ID.
     *
     * @param int $id
     * @return User|null
     */
    public function findById(int $id): ?User
    {
        $user = $this->find($id);
        return $user instanceof User ? $user : null;
    }
}

