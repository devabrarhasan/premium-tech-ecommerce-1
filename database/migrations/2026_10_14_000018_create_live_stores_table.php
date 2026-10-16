<?php

declare(strict_types=1);

use App\Core\Migration;

/**
 * Migration: Create live_stores table for offline physical store locations.
 */
return new class extends Migration {
    public function up(PDO $db): void
    {
        $db->exec("CREATE TABLE IF NOT EXISTS `live_stores` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `name` VARCHAR(150) NOT NULL,
            `branch_name` VARCHAR(100) NULL DEFAULT NULL,
            `badge` VARCHAR(60) NULL DEFAULT 'Live Store',
            `address` TEXT NOT NULL,
            `city` VARCHAR(80) NULL DEFAULT 'Dhaka',
            `phone` VARCHAR(60) NULL DEFAULT NULL,
            `email` VARCHAR(120) NULL DEFAULT NULL,
            `operating_hours` VARCHAR(255) NULL DEFAULT NULL,
            `map_link` VARCHAR(500) NULL DEFAULT NULL,
            `sort_order` INT NOT NULL DEFAULT 0,
            `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX `idx_live_stores_status` (`status`),
            INDEX `idx_live_stores_sort_order` (`sort_order`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");
    }

    public function down(PDO $db): void
    {
        try {
            $db->exec("DROP TABLE IF EXISTS `live_stores`");
        } catch (\Throwable $e) {}
    }
};
