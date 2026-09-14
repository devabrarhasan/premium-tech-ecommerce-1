<?php

declare(strict_types=1);

use App\Core\Migration;

return new class extends Migration {
    public function up(PDO $db): void
    {
        // 1. Promotions Table (PRD Section 95 & 96, Worklog Step 35)
        $db->exec("CREATE TABLE IF NOT EXISTS `promotions` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `name` VARCHAR(150) NOT NULL,
            `slug` VARCHAR(180) NOT NULL UNIQUE,
            `description` TEXT NULL,
            `banner_image` VARCHAR(255) NULL,
            `discount_type` ENUM('percentage', 'fixed') NOT NULL DEFAULT 'percentage',
            `discount_value` DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
            `start_date` DATETIME NOT NULL,
            `end_date` DATETIME NOT NULL,
            `is_flash_sale` TINYINT(1) NOT NULL DEFAULT 0,
            `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX `idx_promotions_slug` (`slug`),
            INDEX `idx_promotions_status_dates` (`status`, `start_date`, `end_date`),
            INDEX `idx_promotions_flash_sale` (`is_flash_sale`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        // 2. Promotion Products Pivot Table
        $db->exec("CREATE TABLE IF NOT EXISTS `promotion_products` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `promotion_id` INT UNSIGNED NOT NULL,
            `product_id` INT UNSIGNED NOT NULL,
            `custom_discount` DECIMAL(10, 2) NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT `fk_promotion_products_promo` FOREIGN KEY (`promotion_id`) REFERENCES `promotions` (`id`) ON DELETE CASCADE,
            CONSTRAINT `fk_promotion_products_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
            UNIQUE KEY `uniq_promo_product` (`promotion_id`, `product_id`),
            INDEX `idx_promo_prod_product` (`product_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");
    }

    public function down(PDO $db): void
    {
        $db->exec("DROP TABLE IF EXISTS `promotion_products`;");
        $db->exec("DROP TABLE IF EXISTS `promotions`;");
    }
};
