<?php

declare(strict_types=1);

use App\Core\Migration;

/**
 * Migration: Create featured_product_highlights table.
 * Stores customizable 3 features (titles, subtitles, icons) and tagline for featured products.
 */
return new class extends Migration {
    public function up(PDO $db): void
    {
        $db->exec("CREATE TABLE IF NOT EXISTS `featured_product_highlights` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `product_id` INT UNSIGNED NOT NULL UNIQUE,
            `tagline` VARCHAR(255) NULL DEFAULT NULL,
            `feature1_title` VARCHAR(100) NULL DEFAULT NULL,
            `feature1_subtitle` VARCHAR(255) NULL DEFAULT NULL,
            `feature1_icon` VARCHAR(500) NULL DEFAULT NULL,
            `feature2_title` VARCHAR(100) NULL DEFAULT NULL,
            `feature2_subtitle` VARCHAR(255) NULL DEFAULT NULL,
            `feature2_icon` VARCHAR(500) NULL DEFAULT NULL,
            `feature3_title` VARCHAR(100) NULL DEFAULT NULL,
            `feature3_subtitle` VARCHAR(255) NULL DEFAULT NULL,
            `feature3_icon` VARCHAR(500) NULL DEFAULT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX `idx_fph_product_id` (`product_id`),
            CONSTRAINT `fk_featured_highlights_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");
    }

    public function down(PDO $db): void
    {
        $db->exec("DROP TABLE IF EXISTS `featured_product_highlights`;");
    }
};
