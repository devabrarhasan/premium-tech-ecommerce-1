<?php

declare(strict_types=1);

use App\Core\Migration;

return new class extends Migration {
    public function up(PDO $db): void
    {
        // 1. Customer Addresses Table (PRD Section 71 & Phase 09 - Step 30)
        $db->exec("CREATE TABLE IF NOT EXISTS `customer_addresses` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `user_id` INT UNSIGNED NOT NULL,
            `name` VARCHAR(100) NOT NULL,
            `phone` VARCHAR(30) NOT NULL,
            `division` VARCHAR(100) NULL,
            `district` VARCHAR(100) NOT NULL,
            `area` VARCHAR(100) NULL,
            `address` TEXT NOT NULL,
            `type` ENUM('home', 'office', 'other') NOT NULL DEFAULT 'home',
            `is_default` TINYINT(1) NOT NULL DEFAULT 0,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            CONSTRAINT `fk_customer_addresses_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
            INDEX `idx_cust_addr_user` (`user_id`),
            INDEX `idx_cust_addr_default` (`user_id`, `is_default`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");
    }

    public function down(PDO $db): void
    {
        $db->exec("DROP TABLE IF EXISTS `customer_addresses`;");
    }
};
