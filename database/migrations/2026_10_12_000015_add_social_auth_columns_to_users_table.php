<?php

declare(strict_types=1);

use App\Core\Migration;

/**
 * Migration: Add OAuth social login columns (Google, Facebook) to users table.
 */
return new class extends Migration {
    public function up(PDO $db): void
    {
        // 1. Check & add google_id
        $cols = $db->query("SHOW COLUMNS FROM `users` LIKE 'google_id'")->fetchAll();
        if (empty($cols)) {
            $db->exec("ALTER TABLE `users` ADD COLUMN `google_id` VARCHAR(100) NULL DEFAULT NULL AFTER `original_email`");
            $db->exec("ALTER TABLE `users` ADD INDEX `idx_users_google_id` (`google_id`)");
        }

        // 2. Check & add facebook_id
        $cols = $db->query("SHOW COLUMNS FROM `users` LIKE 'facebook_id'")->fetchAll();
        if (empty($cols)) {
            $db->exec("ALTER TABLE `users` ADD COLUMN `facebook_id` VARCHAR(100) NULL DEFAULT NULL AFTER `google_id`");
            $db->exec("ALTER TABLE `users` ADD INDEX `idx_users_facebook_id` (`facebook_id`)");
        }

        // 3. Check & add auth_provider
        $cols = $db->query("SHOW COLUMNS FROM `users` LIKE 'auth_provider'")->fetchAll();
        if (empty($cols)) {
            $db->exec("ALTER TABLE `users` ADD COLUMN `auth_provider` VARCHAR(50) NOT NULL DEFAULT 'local' AFTER `facebook_id`");
            $db->exec("ALTER TABLE `users` ADD INDEX `idx_users_auth_provider` (`auth_provider`)");
        }

        // 4. Make password nullable for OAuth users & expand avatar length for OAuth profile photos
        $db->exec("ALTER TABLE `users` MODIFY COLUMN `password` VARCHAR(255) NULL DEFAULT NULL");
        $db->exec("ALTER TABLE `users` MODIFY COLUMN `avatar` VARCHAR(500) NULL DEFAULT NULL");
    }

    public function down(PDO $db): void
    {
        // Non-destructive down or rollback
        try {
            $db->exec("ALTER TABLE `users` DROP INDEX `idx_users_google_id`");
            $db->exec("ALTER TABLE `users` DROP COLUMN `google_id`");
        } catch (\Throwable $e) {}

        try {
            $db->exec("ALTER TABLE `users` DROP INDEX `idx_users_facebook_id`");
            $db->exec("ALTER TABLE `users` DROP COLUMN `facebook_id`");
        } catch (\Throwable $e) {}

        try {
            $db->exec("ALTER TABLE `users` DROP INDEX `idx_users_auth_provider`");
            $db->exec("ALTER TABLE `users` DROP COLUMN `auth_provider`");
        } catch (\Throwable $e) {}
    }
};
