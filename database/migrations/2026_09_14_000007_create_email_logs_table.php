<?php

declare(strict_types=1);

use App\Core\Migration;

return new class extends Migration {
    public function up(PDO $db): void
    {
        $db->exec("CREATE TABLE IF NOT EXISTS `email_logs` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `recipient_email` VARCHAR(150) NOT NULL,
            `recipient_name` VARCHAR(150) NULL,
            `subject` VARCHAR(255) NOT NULL,
            `template` VARCHAR(100) NOT NULL,
            `payload` LONGTEXT NULL,
            `status` ENUM('sent', 'failed', 'queued', 'simulated') NOT NULL DEFAULT 'sent',
            `error_message` TEXT NULL,
            `sent_at` TIMESTAMP NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX `idx_email_logs_recipient` (`recipient_email`),
            INDEX `idx_email_logs_template` (`template`),
            INDEX `idx_email_logs_status` (`status`),
            INDEX `idx_email_logs_created` (`created_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");
    }

    public function down(PDO $db): void
    {
        $db->exec("DROP TABLE IF EXISTS `email_logs`;");
    }
};
