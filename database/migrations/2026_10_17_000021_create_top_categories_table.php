<?php

declare(strict_types=1);

use App\Core\Migration;

/**
 * Migration: Create top_categories table for Homepage Bestselling / Top Categories Showcase (Max 4 cards).
 */
return new class extends Migration {
    public function up(PDO $db): void
    {
        $db->exec("CREATE TABLE IF NOT EXISTS `top_categories` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `category_id` INT UNSIGNED NOT NULL,
            `title` VARCHAR(150) NULL DEFAULT NULL,
            `subtitle` VARCHAR(255) NULL DEFAULT NULL,
            `image` VARCHAR(255) NOT NULL,
            `custom_url` VARCHAR(255) NULL DEFAULT NULL,
            `sort_order` TINYINT UNSIGNED NOT NULL DEFAULT 1,
            `is_active` TINYINT(1) NOT NULL DEFAULT 1,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX `idx_top_cat_category_id` (`category_id`),
            INDEX `idx_top_cat_is_active` (`is_active`),
            INDEX `idx_top_cat_sort_order` (`sort_order`),
            CONSTRAINT `fk_top_categories_cat` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        // Seed the default 4 cards matching current homepage design if table is empty
        $count = (int) $db->query("SELECT COUNT(*) FROM `top_categories`")->fetchColumn();
        if ($count === 0) {
            $initialSlots = [
                [
                    'category_id' => 13, // Laptop
                    'title' => 'Laptops',
                    'subtitle' => 'Work. Create. Play.',
                    'image' => '/assets/images/bestselling/cat_laptop.png',
                    'custom_url' => null,
                    'sort_order' => 1,
                    'is_active' => 1,
                ],
                [
                    'category_id' => 14, // Smartphone
                    'title' => 'Smartphones',
                    'subtitle' => 'Capture. Connect. Do more.',
                    'image' => '/assets/images/bestselling/cat_smartphone.png',
                    'custom_url' => null,
                    'sort_order' => 2,
                    'is_active' => 1,
                ],
                [
                    'category_id' => 15, // Accessories
                    'title' => 'Accessories',
                    'subtitle' => 'Small things. Big difference.',
                    'image' => '/assets/images/bestselling/cat_accessories.png',
                    'custom_url' => null,
                    'sort_order' => 3,
                    'is_active' => 1,
                ],
                [
                    'category_id' => 11, // TV
                    'title' => "TV's",
                    'subtitle' => 'Cinematic view. Pure clarity.',
                    'image' => '/assets/images/bestselling/cat_tv.png',
                    'custom_url' => null,
                    'sort_order' => 4,
                    'is_active' => 1,
                ],
            ];

            $stmt = $db->prepare("INSERT INTO `top_categories` 
                (`category_id`, `title`, `subtitle`, `image`, `custom_url`, `sort_order`, `is_active`) 
                VALUES (:category_id, :title, :subtitle, :image, :custom_url, :sort_order, :is_active)");

            foreach ($initialSlots as $slot) {
                // Verify category exists
                $catExists = $db->query("SELECT id FROM `categories` WHERE id = " . (int) $slot['category_id'])->fetchColumn();
                if ($catExists) {
                    $stmt->execute([
                        ':category_id' => $slot['category_id'],
                        ':title' => $slot['title'],
                        ':subtitle' => $slot['subtitle'],
                        ':image' => $slot['image'],
                        ':custom_url' => $slot['custom_url'],
                        ':sort_order' => $slot['sort_order'],
                        ':is_active' => $slot['is_active'],
                    ]);
                }
            }
        }
    }

    public function down(PDO $db): void
    {
        try {
            $db->exec("DROP TABLE IF EXISTS `top_categories`");
        } catch (\Throwable $e) {}
    }
};
