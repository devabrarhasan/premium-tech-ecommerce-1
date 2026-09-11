<?php

declare(strict_types=1);

use App\Core\Migration;

return new class extends Migration {
    public function up(PDO $db): void
    {
        // 1. Users Table (Customers)
        $db->exec("CREATE TABLE IF NOT EXISTS `users` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `name` VARCHAR(100) NOT NULL,
            `email` VARCHAR(150) NOT NULL UNIQUE,
            `password` VARCHAR(255) NOT NULL,
            `phone` VARCHAR(30) NULL,
            `avatar` VARCHAR(255) NULL,
            `status` ENUM('active', 'inactive', 'banned') DEFAULT 'active',
            `email_verified_at` TIMESTAMP NULL,
            `remember_token` VARCHAR(100) NULL,
            `reset_token` VARCHAR(100) NULL,
            `reset_token_expires_at` TIMESTAMP NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX `idx_users_email` (`email`),
            INDEX `idx_users_status` (`status`),
            INDEX `idx_users_phone` (`phone`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        // 2. Admins Table
        $db->exec("CREATE TABLE IF NOT EXISTS `admins` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `name` VARCHAR(100) NOT NULL,
            `email` VARCHAR(150) NOT NULL UNIQUE,
            `password` VARCHAR(255) NOT NULL,
            `role` ENUM('superadmin', 'admin', 'manager') DEFAULT 'admin',
            `avatar` VARCHAR(255) NULL,
            `status` ENUM('active', 'inactive') DEFAULT 'active',
            `last_login_at` TIMESTAMP NULL,
            `last_login_ip` VARCHAR(45) NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX `idx_admins_email` (`email`),
            INDEX `idx_admins_status` (`status`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        // 3. Categories Table
        $db->exec("CREATE TABLE IF NOT EXISTS `categories` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `parent_id` INT UNSIGNED NULL,
            `name` VARCHAR(100) NOT NULL,
            `slug` VARCHAR(120) NOT NULL UNIQUE,
            `description` TEXT NULL,
            `image` VARCHAR(255) NULL,
            `banner` VARCHAR(255) NULL,
            `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
            `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
            `sort_order` INT NOT NULL DEFAULT 0,
            `meta_title` VARCHAR(200) NULL,
            `meta_description` VARCHAR(255) NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            CONSTRAINT `fk_categories_parent` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
            INDEX `idx_categories_slug` (`slug`),
            INDEX `idx_categories_status_sort` (`status`, `sort_order`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        // 4. Brands Table
        $db->exec("CREATE TABLE IF NOT EXISTS `brands` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `name` VARCHAR(100) NOT NULL,
            `slug` VARCHAR(120) NOT NULL UNIQUE,
            `logo` VARCHAR(255) NULL,
            `description` TEXT NULL,
            `website` VARCHAR(255) NULL,
            `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
            `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
            `sort_order` INT NOT NULL DEFAULT 0,
            `meta_title` VARCHAR(200) NULL,
            `meta_description` VARCHAR(255) NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX `idx_brands_slug` (`slug`),
            INDEX `idx_brands_status_sort` (`status`, `sort_order`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        // 5. Products Table
        $db->exec("CREATE TABLE IF NOT EXISTS `products` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `category_id` INT UNSIGNED NULL,
            `brand_id` INT UNSIGNED NULL,
            `name` VARCHAR(255) NOT NULL,
            `slug` VARCHAR(255) NOT NULL UNIQUE,
            `sku` VARCHAR(100) NOT NULL UNIQUE,
            `short_description` VARCHAR(500) NULL,
            `description` LONGTEXT NULL,
            `price` DECIMAL(12, 2) NOT NULL,
            `sale_price` DECIMAL(12, 2) NULL,
            `stock` INT NOT NULL DEFAULT 0,
            `low_stock_threshold` INT NOT NULL DEFAULT 5,
            `thumbnail` VARCHAR(255) NULL,
            `status` ENUM('draft', 'published', 'hidden', 'out_of_stock', 'archived') NOT NULL DEFAULT 'draft',
            `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
            `is_bestseller` TINYINT(1) NOT NULL DEFAULT 0,
            `rating` DECIMAL(3, 2) NOT NULL DEFAULT 0.00,
            `reviews_count` INT UNSIGNED NOT NULL DEFAULT 0,
            `views_count` INT UNSIGNED NOT NULL DEFAULT 0,
            `sales_count` INT UNSIGNED NOT NULL DEFAULT 0,
            `warranty` VARCHAR(100) NULL,
            `meta_title` VARCHAR(200) NULL,
            `meta_description` VARCHAR(255) NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
            CONSTRAINT `fk_products_brand` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE SET NULL,
            INDEX `idx_products_slug` (`slug`),
            INDEX `idx_products_sku` (`sku`),
            INDEX `idx_products_status_category` (`status`, `category_id`),
            INDEX `idx_products_price` (`price`),
            INDEX `idx_products_featured` (`is_featured`),
            INDEX `idx_products_bestseller` (`is_bestseller`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        // 6. Product Images Table
        $db->exec("CREATE TABLE IF NOT EXISTS `product_images` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `product_id` INT UNSIGNED NOT NULL,
            `image_path` VARCHAR(255) NOT NULL,
            `alt_text` VARCHAR(255) NULL,
            `sort_order` INT NOT NULL DEFAULT 0,
            `is_primary` TINYINT(1) NOT NULL DEFAULT 0,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT `fk_product_images_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
            INDEX `idx_prod_images_order` (`product_id`, `sort_order`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        // 7. Product Variants Table
        $db->exec("CREATE TABLE IF NOT EXISTS `product_variants` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `product_id` INT UNSIGNED NOT NULL,
            `name` VARCHAR(150) NOT NULL,
            `sku` VARCHAR(100) NOT NULL UNIQUE,
            `price` DECIMAL(12, 2) NOT NULL,
            `sale_price` DECIMAL(12, 2) NULL,
            `stock` INT NOT NULL DEFAULT 0,
            `image` VARCHAR(255) NULL,
            `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            CONSTRAINT `fk_product_variants_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
            INDEX `idx_prod_variants_sku` (`sku`),
            INDEX `idx_prod_variants_product` (`product_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        // 8. Specification Groups Table
        $db->exec("CREATE TABLE IF NOT EXISTS `specification_groups` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `category_id` INT UNSIGNED NULL,
            `name` VARCHAR(100) NOT NULL,
            `sort_order` INT NOT NULL DEFAULT 0,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            CONSTRAINT `fk_spec_groups_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
            INDEX `idx_spec_groups_category` (`category_id`, `sort_order`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        // 9. Specification Fields Table
        $db->exec("CREATE TABLE IF NOT EXISTS `specification_fields` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `group_id` INT UNSIGNED NOT NULL,
            `name` VARCHAR(100) NOT NULL,
            `field_type` ENUM('text', 'number', 'select', 'boolean') NOT NULL DEFAULT 'text',
            `options` TEXT NULL,
            `unit` VARCHAR(20) NULL,
            `is_filterable` TINYINT(1) NOT NULL DEFAULT 1,
            `sort_order` INT NOT NULL DEFAULT 0,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            CONSTRAINT `fk_spec_fields_group` FOREIGN KEY (`group_id`) REFERENCES `specification_groups` (`id`) ON DELETE CASCADE,
            INDEX `idx_spec_fields_group` (`group_id`, `sort_order`),
            INDEX `idx_spec_fields_filter` (`is_filterable`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        // 10. Product Specifications Table
        $db->exec("CREATE TABLE IF NOT EXISTS `product_specifications` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `product_id` INT UNSIGNED NOT NULL,
            `field_id` INT UNSIGNED NOT NULL,
            `value` TEXT NOT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            CONSTRAINT `fk_prod_specs_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
            CONSTRAINT `fk_prod_specs_field` FOREIGN KEY (`field_id`) REFERENCES `specification_fields` (`id`) ON DELETE CASCADE,
            UNIQUE KEY `unique_prod_field` (`product_id`, `field_id`),
            INDEX `idx_prod_specs_field_val` (`field_id`, `value`(100))
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        // 11. Inventory Table
        $db->exec("CREATE TABLE IF NOT EXISTS `inventory` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `product_id` INT UNSIGNED NOT NULL,
            `variant_id` INT UNSIGNED NULL,
            `sku` VARCHAR(100) NOT NULL,
            `quantity` INT NOT NULL DEFAULT 0,
            `low_stock_threshold` INT NOT NULL DEFAULT 5,
            `status` ENUM('in_stock', 'low_stock', 'out_of_stock') NOT NULL DEFAULT 'in_stock',
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            CONSTRAINT `fk_inventory_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
            CONSTRAINT `fk_inventory_variant` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE CASCADE,
            UNIQUE KEY `unique_inv_prod_variant` (`product_id`, `variant_id`),
            INDEX `idx_inventory_sku` (`sku`),
            INDEX `idx_inventory_status` (`status`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        // 12. Inventory Logs Table
        $db->exec("CREATE TABLE IF NOT EXISTS `inventory_logs` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `product_id` INT UNSIGNED NOT NULL,
            `variant_id` INT UNSIGNED NULL,
            `admin_id` INT UNSIGNED NULL,
            `order_id` INT UNSIGNED NULL,
            `change_type` ENUM('restock', 'sale', 'refund', 'adjustment', 'return') NOT NULL,
            `quantity_change` INT NOT NULL,
            `previous_stock` INT NOT NULL,
            `current_stock` INT NOT NULL,
            `reason` VARCHAR(255) NOT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT `fk_inv_logs_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
            CONSTRAINT `fk_inv_logs_variant` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE CASCADE,
            CONSTRAINT `fk_inv_logs_admin` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL,
            INDEX `idx_inv_logs_prod` (`product_id`),
            INDEX `idx_inv_logs_type` (`change_type`),
            INDEX `idx_inv_logs_created` (`created_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");
    }

    public function down(PDO $db): void
    {
        $db->exec("DROP TABLE IF EXISTS `inventory_logs`;");
        $db->exec("DROP TABLE IF EXISTS `inventory`;");
        $db->exec("DROP TABLE IF EXISTS `product_specifications`;");
        $db->exec("DROP TABLE IF EXISTS `specification_fields`;");
        $db->exec("DROP TABLE IF EXISTS `specification_groups`;");
        $db->exec("DROP TABLE IF EXISTS `product_variants`;");
        $db->exec("DROP TABLE IF EXISTS `product_images`;");
        $db->exec("DROP TABLE IF EXISTS `products`;");
        $db->exec("DROP TABLE IF EXISTS `brands`;");
        $db->exec("DROP TABLE IF EXISTS `categories`;");
        $db->exec("DROP TABLE IF EXISTS `admins`;");
        $db->exec("DROP TABLE IF EXISTS `users`;");
    }
};
