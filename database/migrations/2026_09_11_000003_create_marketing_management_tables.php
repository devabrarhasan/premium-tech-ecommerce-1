<?php

declare(strict_types=1);

use App\Core\Migration;

return new class extends Migration {
    public function up(PDO $db): void
    {
        // 1. Coupons Table
        $db->exec("CREATE TABLE IF NOT EXISTS `coupons` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `code` VARCHAR(50) NOT NULL UNIQUE,
            `discount_type` ENUM('percentage', 'fixed') NOT NULL DEFAULT 'percentage',
            `discount_amount` DECIMAL(10, 2) NOT NULL,
            `min_order_amount` DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
            `max_discount_amount` DECIMAL(10, 2) NULL,
            `usage_limit` INT UNSIGNED NULL,
            `per_customer_limit` INT UNSIGNED NOT NULL DEFAULT 1,
            `used_count` INT UNSIGNED NOT NULL DEFAULT 0,
            `start_date` DATETIME NULL,
            `end_date` DATETIME NULL,
            `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX `idx_coupons_code` (`code`),
            INDEX `idx_coupons_status_dates` (`status`, `start_date`, `end_date`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        // 2. Coupon Usages Table
        $db->exec("CREATE TABLE IF NOT EXISTS `coupon_usages` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `coupon_id` INT UNSIGNED NOT NULL,
            `user_id` INT UNSIGNED NULL,
            `order_id` INT UNSIGNED NOT NULL,
            `discount_amount` DECIMAL(12, 2) NOT NULL,
            `used_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT `fk_coupon_usages_coupon` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE CASCADE,
            CONSTRAINT `fk_coupon_usages_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
            CONSTRAINT `fk_coupon_usages_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
            INDEX `idx_coupon_usages_lookup` (`coupon_id`, `user_id`),
            INDEX `idx_coupon_usages_order` (`order_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        // 3. Reviews Table
        $db->exec("CREATE TABLE IF NOT EXISTS `reviews` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `product_id` INT UNSIGNED NOT NULL,
            `user_id` INT UNSIGNED NULL,
            `customer_name` VARCHAR(100) NOT NULL,
            `rating` TINYINT UNSIGNED NOT NULL DEFAULT 5,
            `title` VARCHAR(150) NULL,
            `comment` TEXT NOT NULL,
            `is_verified_purchase` TINYINT(1) NOT NULL DEFAULT 0,
            `status` ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            CONSTRAINT `fk_reviews_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
            CONSTRAINT `fk_reviews_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
            INDEX `idx_reviews_product_status` (`product_id`, `status`),
            INDEX `idx_reviews_status` (`status`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        // 4. Notifications Table
        $db->exec("CREATE TABLE IF NOT EXISTS `notifications` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `user_id` INT UNSIGNED NULL,
            `type` ENUM('order', 'payment', 'delivery', 'promotion', 'stock', 'system') NOT NULL DEFAULT 'system',
            `title` VARCHAR(150) NOT NULL,
            `message` TEXT NOT NULL,
            `link` VARCHAR(255) NULL,
            `is_read` TINYINT(1) NOT NULL DEFAULT 0,
            `read_at` TIMESTAMP NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT `fk_notifications_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
            INDEX `idx_notifications_user_read` (`user_id`, `is_read`),
            INDEX `idx_notifications_type` (`type`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        // 5. Newsletter Subscribers Table
        $db->exec("CREATE TABLE IF NOT EXISTS `newsletter_subscribers` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `email` VARCHAR(150) NOT NULL UNIQUE,
            `status` ENUM('subscribed', 'unsubscribed') NOT NULL DEFAULT 'subscribed',
            `token` VARCHAR(100) NULL,
            `subscribed_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `unsubscribed_at` TIMESTAMP NULL,
            INDEX `idx_newsletter_email` (`email`),
            INDEX `idx_newsletter_status` (`status`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        // 6. Homepage Sections Table (CMS)
        $db->exec("CREATE TABLE IF NOT EXISTS `homepage_sections` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `section_key` VARCHAR(50) NOT NULL UNIQUE,
            `title` VARCHAR(150) NULL,
            `subtitle` VARCHAR(255) NULL,
            `content` LONGTEXT NULL,
            `is_active` TINYINT(1) NOT NULL DEFAULT 1,
            `sort_order` INT NOT NULL DEFAULT 0,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX `idx_hp_sections_sort` (`is_active`, `sort_order`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        // 7. Banners Table (Banner Manager)
        $db->exec("CREATE TABLE IF NOT EXISTS `banners` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `title` VARCHAR(150) NULL,
            `subtitle` VARCHAR(255) NULL,
            `desktop_image` VARCHAR(255) NOT NULL,
            `mobile_image` VARCHAR(255) NULL,
            `cta_text` VARCHAR(50) NULL,
            `cta_link` VARCHAR(255) NULL,
            `start_date` DATETIME NULL,
            `end_date` DATETIME NULL,
            `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
            `sort_order` INT NOT NULL DEFAULT 0,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX `idx_banners_status_dates` (`status`, `start_date`, `end_date`),
            INDEX `idx_banners_sort` (`sort_order`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        // 8. Admin Audit Logs Table
        $db->exec("CREATE TABLE IF NOT EXISTS `admin_logs` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `admin_id` INT UNSIGNED NULL,
            `action` VARCHAR(100) NOT NULL,
            `target_type` VARCHAR(50) NOT NULL,
            `target_id` INT UNSIGNED NULL,
            `description` TEXT NOT NULL,
            `ip_address` VARCHAR(45) NULL,
            `user_agent` VARCHAR(255) NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT `fk_admin_logs_admin` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL,
            INDEX `idx_admin_logs_action` (`action`),
            INDEX `idx_admin_logs_target` (`target_type`, `target_id`),
            INDEX `idx_admin_logs_created` (`created_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");
    }

    public function down(PDO $db): void
    {
        $db->exec("DROP TABLE IF EXISTS `admin_logs`;");
        $db->exec("DROP TABLE IF EXISTS `banners`;");
        $db->exec("DROP TABLE IF EXISTS `homepage_sections`;");
        $db->exec("DROP TABLE IF EXISTS `newsletter_subscribers`;");
        $db->exec("DROP TABLE IF EXISTS `notifications`;");
        $db->exec("DROP TABLE IF EXISTS `reviews`;");
        $db->exec("DROP TABLE IF EXISTS `coupon_usages`;");
        $db->exec("DROP TABLE IF EXISTS `coupons`;");
    }
};
