<?php

declare(strict_types=1);

/**
 * Migration: Create refund_proofs table and enhance order return & refund lifecycle tracking.
 */
use App\Core\Migration;

return new class extends Migration {
    public function up(PDO $db): void
    {
        // 1. Add returned_at, refunded_at, return_requested, return_reason, return_requested_at, refund_requested, refund_requested_at, cancel_reason to orders table if not present
        $cols = $db->query("SHOW COLUMNS FROM `orders` LIKE 'returned_at'")->fetchAll();
        if (empty($cols)) {
            $db->exec("ALTER TABLE `orders` ADD COLUMN `returned_at` TIMESTAMP NULL DEFAULT NULL AFTER `delivered_at`");
        }

        $cols = $db->query("SHOW COLUMNS FROM `orders` LIKE 'refunded_at'")->fetchAll();
        if (empty($cols)) {
            $db->exec("ALTER TABLE `orders` ADD COLUMN `refunded_at` TIMESTAMP NULL DEFAULT NULL AFTER `returned_at`");
        }

        $cols = $db->query("SHOW COLUMNS FROM `orders` LIKE 'return_requested'")->fetchAll();
        if (empty($cols)) {
            $db->exec("ALTER TABLE `orders` ADD COLUMN `return_requested` TINYINT(1) NOT NULL DEFAULT 0 AFTER `refunded_at`");
        }

        $cols = $db->query("SHOW COLUMNS FROM `orders` LIKE 'return_reason'")->fetchAll();
        if (empty($cols)) {
            $db->exec("ALTER TABLE `orders` ADD COLUMN `return_reason` TEXT NULL DEFAULT NULL AFTER `return_requested`");
        }

        $cols = $db->query("SHOW COLUMNS FROM `orders` LIKE 'return_requested_at'")->fetchAll();
        if (empty($cols)) {
            $db->exec("ALTER TABLE `orders` ADD COLUMN `return_requested_at` TIMESTAMP NULL DEFAULT NULL AFTER `return_reason`");
        }

        $cols = $db->query("SHOW COLUMNS FROM `orders` LIKE 'refund_requested'")->fetchAll();
        if (empty($cols)) {
            $db->exec("ALTER TABLE `orders` ADD COLUMN `refund_requested` TINYINT(1) NOT NULL DEFAULT 0 AFTER `return_requested_at`");
        }

        $cols = $db->query("SHOW COLUMNS FROM `orders` LIKE 'refund_requested_at'")->fetchAll();
        if (empty($cols)) {
            $db->exec("ALTER TABLE `orders` ADD COLUMN `refund_requested_at` TIMESTAMP NULL DEFAULT NULL AFTER `refund_requested`");
        }

        $cols = $db->query("SHOW COLUMNS FROM `orders` LIKE 'cancel_reason'")->fetchAll();
        if (empty($cols)) {
            $db->exec("ALTER TABLE `orders` ADD COLUMN `cancel_reason` TEXT NULL DEFAULT NULL AFTER `refund_requested_at`");
        }

        // 2. Create refund_proofs table
        $db->exec("CREATE TABLE IF NOT EXISTS `refund_proofs` (
            `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
            `order_id` INT(10) UNSIGNED NOT NULL,
            `transaction_id` VARCHAR(100) NOT NULL,
            `amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
            `refund_date` DATE NOT NULL,
            `proof_image` VARCHAR(255) NULL DEFAULT NULL,
            `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uniq_refund_proof_order` (`order_id`),
            KEY `idx_refund_proof_tx` (`transaction_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    }

    public function down(PDO $db): void
    {
        // Non-destructive down
    }
};
