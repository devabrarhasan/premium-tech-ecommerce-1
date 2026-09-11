<?php

declare(strict_types=1);

use App\Core\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(PDO $db): void
    {
        $settings = [
            ['group' => 'general', 'key' => 'store_name', 'value' => 'TechStore'],
            ['group' => 'general', 'key' => 'store_email', 'value' => 'info@techstore.com'],
            ['group' => 'general', 'key' => 'store_phone', 'value' => '+880 1700-000000'],
            ['group' => 'general', 'key' => 'store_address', 'value' => 'Dhaka, Bangladesh'],
            ['group' => 'commerce', 'key' => 'currency_code', 'value' => 'BDT'],
            ['group' => 'commerce', 'key' => 'currency_symbol', 'value' => '৳'],
            ['group' => 'commerce', 'key' => 'product_limit', 'value' => '50'],
            ['group' => 'shipping', 'key' => 'delivery_inside_dhaka', 'value' => '60'],
            ['group' => 'shipping', 'key' => 'delivery_outside_dhaka', 'value' => '120'],
        ];

        $stmt = $db->prepare("
            INSERT INTO `settings` (`group`, `key`, `value`)
            VALUES (:group, :key, :value)
            ON DUPLICATE KEY UPDATE `value` = VALUES(`value`), `updated_at` = CURRENT_TIMESTAMP
        ");

        foreach ($settings as $setting) {
            $stmt->execute($setting);
        }

        // Run Admin Seeder
        require_once __DIR__ . '/AdminSeeder.php';
        $adminSeeder = new \AdminSeeder();
        $adminSeeder->run($db);

        // Run Specification Seeder
        require_once __DIR__ . '/SpecificationSeeder.php';
        $specSeeder = new \SpecificationSeeder();
        $specSeeder->run($db);

        // Run Catalog Seeder (Categories, Brands, Flagship Products, Inventory, Reviews)
        require_once __DIR__ . '/CatalogSeeder.php';
        $catalogSeeder = new \CatalogSeeder();
        $catalogSeeder->run($db);
    }
}
