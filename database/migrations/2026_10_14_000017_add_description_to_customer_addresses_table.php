<?php

declare(strict_types=1);

use App\Core\Migration;

/**
 * Migration: Add optional description field to customer_addresses table.
 */
return new class extends Migration {
    public function up(PDO $db): void
    {
        try {
            $cols = $db->query("SHOW COLUMNS FROM `customer_addresses` LIKE 'description'")->fetchAll();
            if (empty($cols)) {
                $db->exec("ALTER TABLE `customer_addresses` ADD COLUMN `description` TEXT NULL AFTER `address`");
            }
        } catch (\Throwable $e) {
            // Column may already exist
        }
    }

    public function down(PDO $db): void
    {
        try {
            $cols = $db->query("SHOW COLUMNS FROM `customer_addresses` LIKE 'description'")->fetchAll();
            if (!empty($cols)) {
                $db->exec("ALTER TABLE `customer_addresses` DROP COLUMN `description`");
            }
        } catch (\Throwable $e) {
            // Ignored
        }
    }
};
