<?php

declare(strict_types=1);

use App\Core\Migration;

return new class extends Migration {
    public function up(PDO $db): void
    {
        // 1. Wishlists Table
        $db->exec("CREATE TABLE IF NOT EXISTS `wishlists` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `user_id` INT UNSIGNED NULL,
            `session_id` VARCHAR(100) NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            CONSTRAINT `fk_wishlists_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
            INDEX `idx_wishlists_user` (`user_id`),
            INDEX `idx_wishlists_session` (`session_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        // 2. Wishlist Items Table
        $db->exec("CREATE TABLE IF NOT EXISTS `wishlist_items` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `wishlist_id` INT UNSIGNED NOT NULL,
            `product_id` INT UNSIGNED NOT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT `fk_wishlist_items_wishlist` FOREIGN KEY (`wishlist_id`) REFERENCES `wishlists` (`id`) ON DELETE CASCADE,
            CONSTRAINT `fk_wishlist_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
            UNIQUE KEY `unique_wishlist_product` (`wishlist_id`, `product_id`),
            INDEX `idx_wishlist_items_prod` (`product_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        // 3. Recently Viewed Table (Database for logged-in users)
        $db->exec("CREATE TABLE IF NOT EXISTS `recently_viewed` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `user_id` INT UNSIGNED NOT NULL,
            `product_id` INT UNSIGNED NOT NULL,
            `viewed_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            CONSTRAINT `fk_rec_viewed_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
            CONSTRAINT `fk_rec_viewed_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
            UNIQUE KEY `unique_user_product_view` (`user_id`, `product_id`),
            INDEX `idx_rec_viewed_user` (`user_id`, `viewed_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        // 4. Carts Table
        $db->exec("CREATE TABLE IF NOT EXISTS `carts` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `user_id` INT UNSIGNED NULL,
            `session_id` VARCHAR(100) NULL,
            `coupon_code` VARCHAR(50) NULL,
            `discount_amount` DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            CONSTRAINT `fk_carts_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
            INDEX `idx_carts_user` (`user_id`),
            INDEX `idx_carts_session` (`session_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        // 5. Cart Items Table
        $db->exec("CREATE TABLE IF NOT EXISTS `cart_items` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `cart_id` INT UNSIGNED NOT NULL,
            `product_id` INT UNSIGNED NOT NULL,
            `variant_id` INT UNSIGNED NULL,
            `quantity` INT UNSIGNED NOT NULL DEFAULT 1,
            `price` DECIMAL(12, 2) NOT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            CONSTRAINT `fk_cart_items_cart` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE,
            CONSTRAINT `fk_cart_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
            CONSTRAINT `fk_cart_items_variant` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE SET NULL,
            INDEX `idx_cart_items_cart` (`cart_id`),
            INDEX `idx_cart_items_product` (`product_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        // 6. Orders Table
        $db->exec("CREATE TABLE IF NOT EXISTS `orders` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `order_number` VARCHAR(50) NOT NULL UNIQUE,
            `user_id` INT UNSIGNED NULL,
            `customer_name` VARCHAR(100) NOT NULL,
            `customer_email` VARCHAR(150) NOT NULL,
            `customer_phone` VARCHAR(30) NOT NULL,
            `shipping_address` TEXT NOT NULL,
            `shipping_area` VARCHAR(100) NULL,
            `shipping_district` VARCHAR(100) NOT NULL,
            `shipping_division` VARCHAR(100) NULL,
            `subtotal` DECIMAL(12, 2) NOT NULL,
            `discount_amount` DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
            `coupon_code` VARCHAR(50) NULL,
            `shipping_cost` DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
            `tax_amount` DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
            `total_amount` DECIMAL(12, 2) NOT NULL,
            `payment_method` ENUM('zinipay', 'cod') NOT NULL DEFAULT 'zinipay',
            `payment_status` ENUM('pending', 'processing', 'completed', 'failed', 'cancelled', 'refunded') NOT NULL DEFAULT 'pending',
            `order_status` ENUM('pending', 'confirmed', 'processing', 'packed', 'shipped', 'delivered', 'cancelled', 'failed', 'returned', 'refunded') NOT NULL DEFAULT 'pending',
            `customer_notes` TEXT NULL,
            `internal_notes` TEXT NULL,
            `placed_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
            INDEX `idx_orders_number` (`order_number`),
            INDEX `idx_orders_user` (`user_id`),
            INDEX `idx_orders_status` (`order_status`),
            INDEX `idx_orders_payment_status` (`payment_status`),
            INDEX `idx_orders_phone` (`customer_phone`),
            INDEX `idx_orders_placed` (`placed_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        // 7. Order Items Table (Historical Snapshot Protected)
        $db->exec("CREATE TABLE IF NOT EXISTS `order_items` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `order_id` INT UNSIGNED NOT NULL,
            `product_id` INT UNSIGNED NULL,
            `variant_id` INT UNSIGNED NULL,
            `product_name` VARCHAR(255) NOT NULL,
            `sku` VARCHAR(100) NOT NULL,
            `price` DECIMAL(12, 2) NOT NULL,
            `variant_info` VARCHAR(255) NULL,
            `quantity` INT UNSIGNED NOT NULL DEFAULT 1,
            `subtotal` DECIMAL(12, 2) NOT NULL,
            `thumbnail` VARCHAR(255) NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
            CONSTRAINT `fk_order_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL,
            CONSTRAINT `fk_order_items_variant` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE SET NULL,
            INDEX `idx_order_items_order` (`order_id`),
            INDEX `idx_order_items_product` (`product_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        // 8. Order Status History Table (Audit Timeline)
        $db->exec("CREATE TABLE IF NOT EXISTS `order_status_history` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `order_id` INT UNSIGNED NOT NULL,
            `status` VARCHAR(50) NOT NULL,
            `notes` TEXT NULL,
            `notified_customer` TINYINT(1) NOT NULL DEFAULT 0,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT `fk_order_history_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
            INDEX `idx_order_history_order` (`order_id`, `created_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        // 9. Payments Table (ZiniPay & Gateway Verification)
        $db->exec("CREATE TABLE IF NOT EXISTS `payments` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `order_id` INT UNSIGNED NOT NULL,
            `gateway` VARCHAR(50) NOT NULL DEFAULT 'zinipay',
            `invoice_id` VARCHAR(100) NULL UNIQUE,
            `transaction_id` VARCHAR(100) NULL UNIQUE,
            `amount` DECIMAL(12, 2) NOT NULL,
            `currency` VARCHAR(10) NOT NULL DEFAULT 'BDT',
            `status` ENUM('pending', 'processing', 'completed', 'failed', 'cancelled', 'refunded') NOT NULL DEFAULT 'pending',
            `payment_url` TEXT NULL,
            `signature` VARCHAR(255) NULL,
            `raw_payload` LONGTEXT NULL,
            `verified_at` TIMESTAMP NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            CONSTRAINT `fk_payments_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
            INDEX `idx_payments_order` (`order_id`),
            INDEX `idx_payments_invoice` (`invoice_id`),
            INDEX `idx_payments_transaction` (`transaction_id`),
            INDEX `idx_payments_status` (`status`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");
    }

    public function down(PDO $db): void
    {
        $db->exec("DROP TABLE IF EXISTS `payments`;");
        $db->exec("DROP TABLE IF EXISTS `order_status_history`;");
        $db->exec("DROP TABLE IF EXISTS `order_items`;");
        $db->exec("DROP TABLE IF EXISTS `orders`;");
        $db->exec("DROP TABLE IF EXISTS `cart_items`;");
        $db->exec("DROP TABLE IF EXISTS `carts`;");
        $db->exec("DROP TABLE IF EXISTS `recently_viewed`;");
        $db->exec("DROP TABLE IF EXISTS `wishlist_items`;");
        $db->exec("DROP TABLE IF EXISTS `wishlists`;");
    }
};
