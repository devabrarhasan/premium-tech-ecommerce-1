<?php

declare(strict_types=1);

/**
 * Migration: Add 6-digit verification code & inactivity tracking columns to users table.
 */
use App\Core\Migration;

return new class extends Migration {
    public function up(PDO $db): void
    {
        $cols = $db->query("SHOW COLUMNS FROM `users` LIKE 'verification_code'")->fetchAll();
        if (empty($cols)) {
            $db->exec("ALTER TABLE `users` ADD COLUMN `verification_code` VARCHAR(6) NULL DEFAULT NULL AFTER `email_verified_at`");
        }

        $cols = $db->query("SHOW COLUMNS FROM `users` LIKE 'verification_code_expires_at'")->fetchAll();
        if (empty($cols)) {
            $db->exec("ALTER TABLE `users` ADD COLUMN `verification_code_expires_at` TIMESTAMP NULL DEFAULT NULL AFTER `verification_code`");
        }

        $cols = $db->query("SHOW COLUMNS FROM `users` LIKE 'verification_attempts'")->fetchAll();
        if (empty($cols)) {
            $db->exec("ALTER TABLE `users` ADD COLUMN `verification_attempts` TINYINT(3) UNSIGNED NOT NULL DEFAULT 0 AFTER `verification_code_expires_at`");
        }

        $cols = $db->query("SHOW COLUMNS FROM `users` LIKE 'inactivity_warning_3d_at'")->fetchAll();
        if (empty($cols)) {
            $db->exec("ALTER TABLE `users` ADD COLUMN `inactivity_warning_3d_at` TIMESTAMP NULL DEFAULT NULL AFTER `verification_attempts`");
        }

        $cols = $db->query("SHOW COLUMNS FROM `users` LIKE 'inactivity_warning_7d_at'")->fetchAll();
        if (empty($cols)) {
            $db->exec("ALTER TABLE `users` ADD COLUMN `inactivity_warning_7d_at` TIMESTAMP NULL DEFAULT NULL AFTER `inactivity_warning_3d_at`");
        }
    }

    public function down(PDO $db): void
    {
        // Non-destructive down
    }
};
