<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use App\Models\Admin;
use PDO;

class AdminRepository extends BaseRepository
{
    protected string $table = 'admins';
    protected ?string $modelClass = Admin::class;

    public function __construct(?PDO $db = null)
    {
        parent::__construct($db ?? Database::getConnection());
    }

    public function findByEmail(string $email): ?Admin
    {
        $stmt = $this->getConnection()->prepare("SELECT * FROM `{$this->table}` WHERE `email` = :email LIMIT 1");
        $stmt->execute(['email' => strtolower(trim($email))]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? new Admin($row) : null;
    }

    public function updateLastLogin(int $adminId, string $ip): bool
    {
        $stmt = $this->getConnection()->prepare(
            "UPDATE `{$this->table}` SET `last_login_at` = CURRENT_TIMESTAMP, `last_login_ip` = :ip WHERE `id` = :id"
        );
        return $stmt->execute([
            'ip' => $ip,
            'id' => $adminId,
        ]);
    }

    public function updatePassword(int $adminId, string $hashedPassword): bool
    {
        $stmt = $this->getConnection()->prepare(
            "UPDATE `{$this->table}` SET `password` = :pw WHERE `id` = :id"
        );
        return $stmt->execute([
            'pw' => $hashedPassword,
            'id' => $adminId,
        ]);
    }
}
