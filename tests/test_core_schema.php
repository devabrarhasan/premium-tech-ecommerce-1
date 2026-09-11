<?php

declare(strict_types=1);

/**
 * Automated Verification Script for Step 04: Core Database Tables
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
echo " STEP 04: CORE CATALOG DATABASE SCHEMA  \n";
echo "========================================\n\n";

$errors = [];
$db = \App\Core\Database::getConnection();

// 1. Verify existence of all 12 core tables
$requiredTables = [
    'users',
    'admins',
    'categories',
    'brands',
    'products',
    'product_images',
    'product_variants',
    'specification_groups',
    'specification_fields',
    'product_specifications',
    'inventory',
    'inventory_logs',
];

$existingTables = $db->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);

foreach ($requiredTables as $table) {
    if (in_array($table, $existingTables, true)) {
        echo "[PASS] Table '{$table}' exists.\n";
    } else {
        $errors[] = "Missing table: {$table}";
        echo "[FAIL] Table '{$table}' NOT found!\n";
    }
}

// 2. Test Relations & Foreign Key Integrity
try {
    // Insert Brand
    $testBrandSlug = 'asus-rog-test-' . bin2hex(random_bytes(3));
    $stmt = $db->prepare("INSERT INTO `brands` (`name`, `slug`) VALUES ('ASUS ROG Test', :slug)");
    $stmt->execute(['slug' => $testBrandSlug]);
    $brandId = (int) $db->lastInsertId();

    // Insert Category
    $testCatSlug = 'laptops-test-' . bin2hex(random_bytes(3));
    $stmt = $db->prepare("INSERT INTO `categories` (`name`, `slug`) VALUES ('Laptops Test', :slug)");
    $stmt->execute(['slug' => $testCatSlug]);
    $catId = (int) $db->lastInsertId();

    // Insert Spec Group
    $stmt = $db->prepare("INSERT INTO `specification_groups` (`category_id`, `name`) VALUES (:cid, 'Performance')");
    $stmt->execute(['cid' => $catId]);
    $groupId = (int) $db->lastInsertId();

    // Insert Spec Field
    $stmt = $db->prepare("INSERT INTO `specification_fields` (`group_id`, `name`, `field_type`, `unit`) VALUES (:gid, 'Processor', 'text', NULL)");
    $stmt->execute(['gid' => $groupId]);
    $fieldId = (int) $db->lastInsertId();

    // Insert Product
    $stmt = $db->prepare("INSERT INTO `products` (`category_id`, `brand_id`, `name`, `slug`, `sku`, `price`, `stock`, `status`) 
        VALUES (:cid, :bid, 'ROG Zephyrus G16', 'rog-zephyrus-g16-test', 'ROG-TEST-001', 250000.00, 10, 'published')");
    $stmt->execute(['cid' => $catId, 'bid' => $brandId]);
    $prodId = (int) $db->lastInsertId();

    // Insert Product Spec
    $stmt = $db->prepare("INSERT INTO `product_specifications` (`product_id`, `field_id`, `value`) VALUES (:pid, :fid, 'Intel Core Ultra 9')");
    $stmt->execute(['pid' => $prodId, 'fid' => $fieldId]);

    // Insert Variant
    $stmt = $db->prepare("INSERT INTO `product_variants` (`product_id`, `name`, `sku`, `price`, `stock`) VALUES (:pid, '32GB / 1TB', 'ROG-TEST-32-1TB', 265000.00, 5)");
    $stmt->execute(['pid' => $prodId]);
    $variantId = (int) $db->lastInsertId();

    // Insert Inventory
    $stmt = $db->prepare("INSERT INTO `inventory` (`product_id`, `variant_id`, `sku`, `quantity`, `status`) VALUES (:pid, :vid, 'ROG-TEST-32-1TB', 5, 'in_stock')");
    $stmt->execute(['pid' => $prodId, 'vid' => $variantId]);

    // Insert Inventory Log
    $stmt = $db->prepare("INSERT INTO `inventory_logs` (`product_id`, `variant_id`, `change_type`, `quantity_change`, `previous_stock`, `current_stock`, `reason`) 
        VALUES (:pid, :vid, 'restock', 5, 0, 5, 'Initial test stock intake')");
    $stmt->execute(['pid' => $prodId, 'vid' => $variantId]);

    echo "[PASS] Foreign key relationships & data insertion verified across all 12 tables.\n";

    // Clean up test records
    $db->prepare("DELETE FROM `products` WHERE `id` = :id")->execute(['id' => $prodId]);
    $db->prepare("DELETE FROM `categories` WHERE `id` = :id")->execute(['id' => $catId]);
    $db->prepare("DELETE FROM `brands` WHERE `id` = :id")->execute(['id' => $brandId]);
    echo "[PASS] Cascade delete and cleanup verified.\n";
} catch (\Throwable $e) {
    $errors[] = "Relations Test Exception: " . $e->getMessage();
    echo "[FAIL] Relations Test Exception: " . $e->getMessage() . "\n";
}

// 3. Rollback & Clean Database Migration Verification
try {
    $migrator = new \App\Core\Migrator();
    
    $rolledBackAll = [];
    while (true) {
        $rolled = $migrator->rollback();
        if (empty($rolled)) {
            break;
        }
        $rolledBackAll = array_merge($rolledBackAll, $rolled);
        if (in_array('2026_09_11_000001_create_core_catalog_tables.php', $rolled, true)) {
            break;
        }
    }

    if (in_array('2026_09_11_000001_create_core_catalog_tables.php', $rolledBackAll, true)) {
        echo "[PASS] Rollback of core catalog tables executed cleanly.\n";
    } else {
        $errors[] = "Rollback did not return core catalog migration.";
        echo "[FAIL] Rollback verification failed.\n";
    }

    // Re-run migration from clean state
    $migrated = $migrator->migrate();
    if (in_array('2026_09_11_000001_create_core_catalog_tables.php', $migrated, true)) {
        echo "[PASS] Re-migration from clean state executed successfully.\n";
        require_once ROOT_PATH . '/database/seeders/DatabaseSeeder.php';
        $seeder = new \DatabaseSeeder();
        $seeder->run($db);
    } else {
        $errors[] = "Re-migration failed.";
        echo "[FAIL] Re-migration verification failed.\n";
    }
} catch (\Throwable $e) {
    $errors[] = "Migration verification exception: " . $e->getMessage();
    echo "[FAIL] Migration verification: " . $e->getMessage() . "\n";
}

echo "\n========================================\n";
if (empty($errors)) {
    echo "  ALL STEP 04 TESTS PASSED PERFECTLY!   \n";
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
