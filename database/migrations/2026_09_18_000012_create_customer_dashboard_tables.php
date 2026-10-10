<?php

declare(strict_types=1);

use App\Core\Migration;

return new class extends Migration {
    public function up(PDO $db): void
    {
        // 1. Enhance orders table with courier tracking columns
        $existingCols = [];
        $stmt = $db->query("SHOW COLUMNS FROM `orders`");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $existingCols[] = $row['Field'];
        }

        if (!in_array('courier_name', $existingCols, true)) {
            $db->exec("ALTER TABLE `orders` ADD COLUMN `courier_name` VARCHAR(100) NULL AFTER `shipping_division`;");
        }
        if (!in_array('tracking_code', $existingCols, true)) {
            $db->exec("ALTER TABLE `orders` ADD COLUMN `tracking_code` VARCHAR(100) NULL AFTER `courier_name`;");
        }
        if (!in_array('estimated_delivery', $existingCols, true)) {
            $db->exec("ALTER TABLE `orders` ADD COLUMN `estimated_delivery` DATE NULL AFTER `tracking_code`;");
        }

        // 2. Return Requests Table
        $db->exec("CREATE TABLE IF NOT EXISTS `return_requests` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `return_number` VARCHAR(50) NOT NULL UNIQUE,
            `user_id` INT UNSIGNED NOT NULL,
            `order_id` INT UNSIGNED NOT NULL,
            `order_item_id` INT UNSIGNED NULL,
            `product_id` INT UNSIGNED NULL,
            `reason` ENUM('damaged', 'defective', 'wrong_product', 'missing_item', 'size_mismatch', 'other') NOT NULL DEFAULT 'other',
            `quantity` INT UNSIGNED NOT NULL DEFAULT 1,
            `description` TEXT NOT NULL,
            `image_url` VARCHAR(255) NULL,
            `status` ENUM('requested', 'under_review', 'approved', 'pickup_scheduled', 'received', 'refund_processing', 'refunded', 'rejected') NOT NULL DEFAULT 'requested',
            `refund_amount` DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
            `admin_notes` TEXT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            CONSTRAINT `fk_returns_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
            CONSTRAINT `fk_returns_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
            INDEX `idx_returns_user_status` (`user_id`, `status`),
            INDEX `idx_returns_order` (`order_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        // 3. Warranty Service Requests Table
        $db->exec("CREATE TABLE IF NOT EXISTS `service_requests` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `request_number` VARCHAR(50) NOT NULL UNIQUE,
            `user_id` INT UNSIGNED NOT NULL,
            `order_id` INT UNSIGNED NOT NULL,
            `product_id` INT UNSIGNED NOT NULL,
            `issue_type` ENUM('hardware_defect', 'performance_issue', 'display_screen', 'battery_power', 'connectivity', 'other') NOT NULL DEFAULT 'hardware_defect',
            `description` TEXT NOT NULL,
            `attachment_url` VARCHAR(255) NULL,
            `contact_phone` VARCHAR(30) NOT NULL,
            `status` ENUM('submitted', 'reviewing', 'approved', 'in_service', 'completed', 'rejected') NOT NULL DEFAULT 'submitted',
            `admin_notes` TEXT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            CONSTRAINT `fk_service_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
            CONSTRAINT `fk_service_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
            INDEX `idx_service_user_status` (`user_id`, `status`),
            INDEX `idx_service_order` (`order_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        // 4. Support Tickets Table
        $db->exec("CREATE TABLE IF NOT EXISTS `support_tickets` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `ticket_number` VARCHAR(50) NOT NULL UNIQUE,
            `user_id` INT UNSIGNED NOT NULL,
            `order_id` INT UNSIGNED NULL,
            `subject` VARCHAR(255) NOT NULL,
            `category` ENUM('order_issue', 'payment_issue', 'delivery_issue', 'product_problem', 'return_refund', 'warranty', 'account_problem', 'other') NOT NULL DEFAULT 'other',
            `priority` ENUM('low', 'medium', 'high') NOT NULL DEFAULT 'medium',
            `status` ENUM('open', 'in_progress', 'waiting_for_customer', 'resolved', 'closed') NOT NULL DEFAULT 'open',
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            CONSTRAINT `fk_tickets_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
            CONSTRAINT `fk_tickets_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL,
            INDEX `idx_tickets_user_status` (`user_id`, `status`),
            INDEX `idx_tickets_order` (`order_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        // 5. Support Messages Table
        $db->exec("CREATE TABLE IF NOT EXISTS `support_messages` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `ticket_id` INT UNSIGNED NOT NULL,
            `user_id` INT UNSIGNED NOT NULL,
            `is_admin` TINYINT(1) NOT NULL DEFAULT 0,
            `message` TEXT NOT NULL,
            `attachment_url` VARCHAR(255) NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT `fk_support_msg_ticket` FOREIGN KEY (`ticket_id`) REFERENCES `support_tickets` (`id`) ON DELETE CASCADE,
            INDEX `idx_support_msg_ticket` (`ticket_id`, `created_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");
    }

    public function down(PDO $db): void
    {
        $db->exec("DROP TABLE IF EXISTS `support_messages`;");
        $db->exec("DROP TABLE IF EXISTS `support_tickets`;");
        $db->exec("DROP TABLE IF EXISTS `service_requests`;");
        $db->exec("DROP TABLE IF EXISTS `return_requests`;");
    }
};
