<?php

declare(strict_types=1);

/**
 * Automated Verification Script for Step 05: Commerce Database Tables
 */

require_once __DIR__ . '/../app/Helpers/Env.php';
require_once __DIR__ . '/../app/Helpers/Config.php';
require_once __DIR__ . '/../app/Helpers/functions.php';

define('ROOT_PATH', dirname(__DIR__));

spl_autoload_register(function (string $class) {
    $prefix = 'App\\';
    $baseDir = ROOT_PATH . '/app/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

\App\Helpers\Env::load(ROOT_PATH . '/.env');

echo "========================================\n";
echo " STEP 05: COMMERCE DATABASE SCHEMA TEST \n";
echo "========================================\n\n";

$errors = [];
$db = \App\Core\Database::getConnection();

// 1. Verify existence of commerce tables
$commerceTables = [
    'wishlists',
    'wishlist_items',
    'recently_viewed',
    'carts',
    'cart_items',
    'orders',
    'order_items',
    'order_status_history',
    'payments',
];

$existingTables = $db->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);

foreach ($commerceTables as $table) {
    if (in_array($table, $existingTables, true)) {
        echo "[PASS] Table '{$table}' exists.\n";
    } else {
        $errors[] = "Missing table: {$table}";
        echo "[FAIL] Table '{$table}' NOT found!\n";
    }
}

// 2. Test Foreign Keys & Historical Snapshot Integrity
try {
    // Setup test user
    $db->exec("INSERT INTO `users` (`name`, `email`, `password`) VALUES ('Test Customer', 'customer@example.com', 'hash123')");
    $userId = (int) $db->lastInsertId();

    // Setup test product
    $db->exec("INSERT INTO `products` (`name`, `slug`, `sku`, `price`, `stock`, `status`) 
        VALUES ('ROG Flow Z13', 'rog-flow-z13', 'FLOW-Z13-01', 180000.00, 10, 'published')");
    $prodId = (int) $db->lastInsertId();

    // Setup test variant
    $db->exec("INSERT INTO `product_variants` (`product_id`, `name`, `sku`, `price`, `stock`) 
        VALUES ({$prodId}, '16GB / 512GB', 'FLOW-Z13-16-512', 180000.00, 5)");
    $variantId = (int) $db->lastInsertId();

    // Wishlist test
    $db->exec("INSERT INTO `wishlists` (`user_id`) VALUES ({$userId})");
    $wishlistId = (int) $db->lastInsertId();
    $db->exec("INSERT INTO `wishlist_items` (`wishlist_id`, `product_id`) VALUES ({$wishlistId}, {$prodId})");
    echo "[PASS] Wishlist and wishlist_items relation verified.\n";

    // Cart test
    $db->exec("INSERT INTO `carts` (`user_id`) VALUES ({$userId})");
    $cartId = (int) $db->lastInsertId();
    $db->exec("INSERT INTO `cart_items` (`cart_id`, `product_id`, `variant_id`, `quantity`, `price`) 
        VALUES ({$cartId}, {$prodId}, {$variantId}, 1, 180000.00)");
    echo "[PASS] Cart and cart_items relation verified.\n";

    // Recently viewed test
    $db->exec("INSERT INTO `recently_viewed` (`user_id`, `product_id`) VALUES ({$userId}, {$prodId})");
    echo "[PASS] Recently viewed tracking verified.\n";

    // Create Order with historical snapshot
    $orderNumber = 'TN-' . rand(10000, 99999);
    $stmtOrder = $db->prepare("INSERT INTO `orders` (
        `order_number`, `user_id`, `customer_name`, `customer_email`, `customer_phone`,
        `shipping_address`, `shipping_district`, `subtotal`, `total_amount`, `payment_method`, `payment_status`, `order_status`
    ) VALUES (
        :order_number, :user_id, 'Test Customer', 'customer@example.com', '+8801700000000',
        'House 1, Road 2, Gulshan', 'Dhaka', 180000.00, 180060.00, 'zinipay', 'pending', 'pending'
    )");
    $stmtOrder->execute([
        'order_number' => $orderNumber,
        'user_id' => $userId,
    ]);
    $orderId = (int) $db->lastInsertId();

    // Insert Order Item with Historical Snapshot
    $stmtItem = $db->prepare("INSERT INTO `order_items` (
        `order_id`, `product_id`, `variant_id`, `product_name`, `sku`, `price`, `variant_info`, `quantity`, `subtotal`
    ) VALUES (
        :order_id, :product_id, :variant_id, 'ROG Flow Z13', 'FLOW-Z13-16-512', 180000.00, 'RAM: 16GB / SSD: 512GB', 1, 180000.00
    )");
    $stmtItem->execute([
        'order_id' => $orderId,
        'product_id' => $prodId,
        'variant_id' => $variantId,
    ]);
    $orderItemId = (int) $db->lastInsertId();

    // Insert Payment record
    $invoiceId = 'INV-' . uniqid();
    $stmtPayment = $db->prepare("INSERT INTO `payments` (
        `order_id`, `gateway`, `invoice_id`, `amount`, `currency`, `status`
    ) VALUES (
        :order_id, 'zinipay', :invoice_id, 180060.00, 'BDT', 'pending'
    )");
    $stmtPayment->execute([
        'order_id' => $orderId,
        'invoice_id' => $invoiceId,
    ]);

    // Insert Order Status History
    $db->prepare("INSERT INTO `order_status_history` (`order_id`, `status`, `notes`) VALUES (:oid, 'pending', 'Order created')")
        ->execute(['oid' => $orderId]);

    echo "[PASS] Order, historical order_items, payments, and order_status_history inserted.\n";

    // 3. Historical Snapshot Test: Product price changes later in master table
    $db->prepare("UPDATE `products` SET `price` = 220000.00, `name` = 'ROG Flow Z13 Updated Name' WHERE `id` = :id")
        ->execute(['id' => $prodId]);

    $snapshotItem = $db->query("SELECT `product_name`, `price`, `sku`, `variant_info` FROM `order_items` WHERE `id` = {$orderItemId}")->fetch(PDO::FETCH_ASSOC);

    if ($snapshotItem['price'] == 180000.00 && $snapshotItem['product_name'] === 'ROG Flow Z13') {
        echo "[PASS] CRITICAL PRD RULE VERIFIED: Historical snapshot preserved in order_items after master product update.\n";
    } else {
        $errors[] = "Historical snapshot failed: Price changed to " . $snapshotItem['price'];
        echo "[FAIL] Historical snapshot failed!\n";
    }

    // 4. Cascade & Cleanup Verification
    // Delete product: order_items.product_id should be SET NULL, preserving the order record
    $db->prepare("DELETE FROM `products` WHERE `id` = :id")->execute(['id' => $prodId]);
    $itemAfterProdDelete = $db->query("SELECT `id`, `product_id`, `product_name` FROM `order_items` WHERE `id` = {$orderItemId}")->fetch(PDO::FETCH_ASSOC);
    if ($itemAfterProdDelete && $itemAfterProdDelete['product_id'] === null) {
        echo "[PASS] ON DELETE SET NULL on products verified (historical order_items record retained intact).\n";
    } else {
        $errors[] = "ON DELETE SET NULL failed for order_items.";
        echo "[FAIL] ON DELETE SET NULL failed.\n";
    }

    // Delete user: orders.user_id should be SET NULL, preserving accounting record
    $db->prepare("DELETE FROM `users` WHERE `id` = :id")->execute(['id' => $userId]);
    $orderAfterUserDelete = $db->query("SELECT `id`, `user_id` FROM `orders` WHERE `id` = {$orderId}")->fetch(PDO::FETCH_ASSOC);
    if ($orderAfterUserDelete && $orderAfterUserDelete['user_id'] === null) {
        echo "[PASS] ON DELETE SET NULL on users verified (historical order record retained intact).\n";
    } else {
        $errors[] = "ON DELETE SET NULL failed for orders.";
        echo "[FAIL] ON DELETE SET NULL on orders failed.\n";
    }

    // Clean up test order (cascades to order_items, order_status_history, payments)
    $db->prepare("DELETE FROM `orders` WHERE `id` = :id")->execute(['id' => $orderId]);
    $itemsCount = (int) $db->query("SELECT COUNT(*) FROM `order_items` WHERE `order_id` = {$orderId}")->fetchColumn();
    $paymentsCount = (int) $db->query("SELECT COUNT(*) FROM `payments` WHERE `order_id` = {$orderId}")->fetchColumn();
    if ($itemsCount === 0 && $paymentsCount === 0) {
        echo "[PASS] CASCADE delete on orders verified (order_items and payments cleaned up).\n";
    } else {
        $errors[] = "CASCADE delete failed on order deletion.";
        echo "[FAIL] CASCADE delete failed.\n";
    }

} catch (\Throwable $e) {
    $errors[] = "Commerce Schema Test Exception: " . $e->getMessage();
    echo "[FAIL] Commerce Schema Test Exception: " . $e->getMessage() . "\n";
}

// 5. Rollback & Re-migration Test
try {
    $migrator = new \App\Core\Migrator();
    $rolledBack = $migrator->rollback();
    if (in_array('2026_09_11_000002_create_commerce_tables.php', $rolledBack, true)) {
        echo "[PASS] Rollback of commerce tables executed cleanly.\n";
    } else {
        $errors[] = "Rollback did not return commerce migration.";
        echo "[FAIL] Rollback verification failed.\n";
    }

    $migrated = $migrator->migrate();
    if (in_array('2026_09_11_000002_create_commerce_tables.php', $migrated, true)) {
        echo "[PASS] Re-migration of commerce tables executed successfully.\n";
    } else {
        $errors[] = "Re-migration failed.";
        echo "[FAIL] Re-migration verification failed.\n";
    }
} catch (\Throwable $e) {
    $errors[] = "Commerce Migration verification exception: " . $e->getMessage();
    echo "[FAIL] Commerce Migration: " . $e->getMessage() . "\n";
}

echo "\n========================================\n";
if (empty($errors)) {
    echo "  ALL STEP 05 TESTS PASSED PERFECTLY!   \n";
    echo "========================================\n";
    exit(0);
} else {
    echo "  TEST FAILURES DETECTED:\n";
    foreach ($errors as $err) {
        echo "  - {$err}\n";
    }
    echo "========================================\n";
    exit(1);
}
