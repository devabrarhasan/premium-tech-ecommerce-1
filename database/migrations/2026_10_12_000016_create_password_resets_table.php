<?php

declare(strict_types=1);

use App\Core\Migration;

/**
 * Migration: Create production password_resets table and add performance indexes.
 */
return new class extends Migration {
    public function up(PDO $db): void
    {
        // 1. Create dedicated password_resets tracking table
        $db->exec("CREATE TABLE IF NOT EXISTS `password_resets` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `email` VARCHAR(150) NOT NULL,
            `token` VARCHAR(128) NOT NULL,
            `ip_address` VARCHAR(45) NULL DEFAULT NULL,
            `user_agent` TEXT NULL DEFAULT NULL,
            `expires_at` TIMESTAMP NOT NULL,
            `used_at` TIMESTAMP NULL DEFAULT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX `idx_password_resets_email` (`email`),
            INDEX `idx_password_resets_token` (`token`),
            INDEX `idx_password_resets_expires_at` (`expires_at`),
            INDEX `idx_password_resets_used_at` (`used_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        // 2. Ensure reset_token index on users table for fast lookup
        try {
            $indexes = $db->query("SHOW INDEX FROM `users` WHERE `Key_name` = 'idx_users_reset_token'")->fetchAll();
            if (empty($indexes)) {
                $db->exec("ALTER TABLE `users` ADD INDEX `idx_users_reset_token` (`reset_token`)");
            }
        } catch (\Throwable $e) {
            // Already indexed or ignored
        }
    }

    public function down(PDO $db): void
    {
        try {
            $db->exec("DROP TABLE IF EXISTS `password_resets`");
        } catch (\Throwable $e) {}

        try {
            $db->exec("ALTER TABLE `users` DROP INDEX `idx_users_reset_token`");
        } catch (\Throwable $e) {}
    }
};
