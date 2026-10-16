<?php

declare(strict_types=1);

/**
 * Migration: Add columns for refund appeals, promotion ending alerts, and notification types.
 */
use App\Core\Migration;

return new class extends Migration {
    public function up(PDO $db): void
    {
        // 1. orders.delivered_at
        $cols = $db->query("SHOW COLUMNS FROM orders LIKE 'delivered_at'")->fetchAll();
        if (empty($cols)) {
            $db->exec("ALTER TABLE orders ADD COLUMN delivered_at TIMESTAMP NULL DEFAULT NULL AFTER placed_at");
        }

        // 2. return_requests refund details
        $cols = $db->query("SHOW COLUMNS FROM return_requests LIKE 'refund_method'")->fetchAll();
        if (empty($cols)) {
            $db->exec("ALTER TABLE return_requests ADD COLUMN refund_method VARCHAR(50) NULL DEFAULT NULL AFTER status");
            $db->exec("ALTER TABLE return_requests ADD COLUMN refund_account_details VARCHAR(255) NULL DEFAULT NULL AFTER refund_method");
        }

        // 3. promotions alerts
        $cols = $db->query("SHOW COLUMNS FROM promotions LIKE 'alert_before_end_at'")->fetchAll();
        if (empty($cols)) {
            $db->exec("ALTER TABLE promotions ADD COLUMN alert_before_end_at DATETIME NULL DEFAULT NULL AFTER end_date");
            $db->exec("ALTER TABLE promotions ADD COLUMN alert_sent_at DATETIME NULL DEFAULT NULL AFTER alert_before_end_at");
        }

        // 4. notifications.type VARCHAR(50)
        $db->exec("ALTER TABLE notifications MODIFY COLUMN type VARCHAR(50) NOT NULL DEFAULT 'system'");

        // 5. users.original_email
        $cols = $db->query("SHOW COLUMNS FROM users LIKE 'original_email'")->fetchAll();
        if (empty($cols)) {
            $db->exec("ALTER TABLE users ADD COLUMN original_email VARCHAR(150) NULL DEFAULT NULL AFTER email");
        }
    }

    public function down(PDO $db): void
    {
        // Non-destructive down
    }
};
