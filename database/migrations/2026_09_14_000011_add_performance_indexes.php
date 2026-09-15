<?php

declare(strict_types=1);

use App\Core\Migration;

return new class extends Migration {
    private function addIndexIfNotExists(PDO $db, string $table, string $indexName, string $columns): void
    {
        $stmt = $db->prepare("SHOW INDEX FROM `{$table}` WHERE `Key_name` = :idx");
        $stmt->execute(['idx' => $indexName]);
        if (!$stmt->fetch()) {
            $db->exec("ALTER TABLE `{$table}` ADD INDEX `{$indexName}` ({$columns})");
        }
    }

    private function dropIndexIfExists(PDO $db, string $table, string $indexName): void
    {
        $stmt = $db->prepare("SHOW INDEX FROM `{$table}` WHERE `Key_name` = :idx");
        $stmt->execute(['idx' => $indexName]);
        if ($stmt->fetch()) {
            $db->exec("ALTER TABLE `{$table}` DROP INDEX `{$indexName}`");
        }
    }

    public function up(PDO $db): void
    {
        // 1. Products Table: status + brand, status + sort keys
        $this->addIndexIfNotExists($db, 'products', 'idx_products_status_brand', '`status`, `brand_id`');
        $this->addIndexIfNotExists($db, 'products', 'idx_products_status_created', '`status`, `created_at`');
        $this->addIndexIfNotExists($db, 'products', 'idx_products_status_views', '`status`, `views_count`');
        $this->addIndexIfNotExists($db, 'products', 'idx_products_status_sales', '`status`, `sales_count`');
        $this->addIndexIfNotExists($db, 'products', 'idx_products_status_rating', '`status`, `rating`');

        // 2. Orders Table: customer order history & admin status sorting
        $this->addIndexIfNotExists($db, 'orders', 'idx_orders_user_placed', '`user_id`, `placed_at`');
        $this->addIndexIfNotExists($db, 'orders', 'idx_orders_status_placed', '`order_status`, `placed_at`');

        // 3. Reviews Table: customer reviews chronological lookup
        $this->addIndexIfNotExists($db, 'reviews', 'idx_reviews_user_created', '`user_id`, `created_at`');

        // 4. Inventory Table: fast quantity check by product
        $this->addIndexIfNotExists($db, 'inventory', 'idx_inventory_prod_stock', '`product_id`, `quantity`');
    }

    public function down(PDO $db): void
    {
        $this->dropIndexIfExists($db, 'products', 'idx_products_status_brand');
        $this->dropIndexIfExists($db, 'products', 'idx_products_status_created');
        $this->dropIndexIfExists($db, 'products', 'idx_products_status_views');
        $this->dropIndexIfExists($db, 'products', 'idx_products_status_sales');
        $this->dropIndexIfExists($db, 'products', 'idx_products_status_rating');

        $this->dropIndexIfExists($db, 'orders', 'idx_orders_user_placed');
        $this->dropIndexIfExists($db, 'orders', 'idx_orders_status_placed');

        $this->dropIndexIfExists($db, 'reviews', 'idx_reviews_user_created');

        $this->dropIndexIfExists($db, 'inventory', 'idx_inventory_prod_stock');
    }
};
