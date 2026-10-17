<?php

declare(strict_types=1);

use App\Core\Migration;

/**
 * Migration: Add custom_image column to featured_product_highlights table.
 * Allows store admins to upload/set a dedicated showcase image for featured products.
 */
return new class extends Migration {
    public function up(PDO $db): void
    {
        $columns = $db->query("SHOW COLUMNS FROM `featured_product_highlights` LIKE 'custom_image'")->fetchAll();
        if (empty($columns)) {
            $db->exec("ALTER TABLE `featured_product_highlights` 
                ADD COLUMN `custom_image` VARCHAR(500) NULL DEFAULT NULL AFTER `tagline`;");
        }
    }

    public function down(PDO $db): void
    {
        $columns = $db->query("SHOW COLUMNS FROM `featured_product_highlights` LIKE 'custom_image'")->fetchAll();
        if (!empty($columns)) {
            $db->exec("ALTER TABLE `featured_product_highlights` DROP COLUMN `custom_image`;");
        }
    }
};
