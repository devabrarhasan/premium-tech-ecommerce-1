<?php

declare(strict_types=1);

use App\Core\Seeder;
use App\Core\Security\Hash;

class AdminSeeder extends Seeder
{
    public function run(PDO $db): void
    {
        $password = Hash::make('AdminPassword2026!');

        $stmt = $db->prepare("
            INSERT INTO `admins` (`name`, `email`, `password`, `role`, `status`)
            VALUES ('System Administrator', 'admin@techstore.com', :password, 'superadmin', 'active')
            ON DUPLICATE KEY UPDATE 
                `name` = VALUES(`name`),
                `password` = VALUES(`password`),
                `role` = VALUES(`role`),
                `status` = VALUES(`status`)
        ");

        $stmt->execute(['password' => $password]);
    }
}
