<?php

declare(strict_types=1);

/**
 * Automated Verification Script for Step 06: Marketing & Management Tables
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
echo " STEP 06: MARKETING & MANAGEMENT SCHEMA \n";
echo "========================================\n\n";

$errors = [];
$db = \App\Core\Database::getConnection();

// 1. Verify existence of all Step 06 tables
$requiredTables = [
    'coupons',
    'coupon_usages',
    'reviews',
    'notifications',
    'newsletter_subscribers',
    'homepage_sections',
    'banners',
    'settings',
    'admin_logs',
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

// 2. Functional Data & Constraints Verification
try {
    // Setup Admin
    $db->exec("INSERT INTO `admins` (`name`, `email`, `password`, `role`) VALUES ('Super Admin', 'admin@techstore.com', 'hashed_pw', 'superadmin')");
    $adminId = (int) $db->lastInsertId();

    // Setup Customer
    $db->exec("INSERT INTO `users` (`name`, `email`, `password`) VALUES ('John Buyer', 'john@buyer.com', 'hashed_user')");
    $userId = (int) $db->lastInsertId();

    // Setup Product
    $db->exec("INSERT INTO `products` (`name`, `slug`, `sku`, `price`, `stock`, `status`) VALUES ('RTX 5070 Gaming PC', 'rtx-5070-pc', 'PC-5070-01', 90000.00, 5, 'published')");
    $prodId = (int) $db->lastInsertId();

    // Setup Order
    $db->exec("INSERT INTO `orders` (`order_number`, `user_id`, `customer_name`, `customer_email`, `customer_phone`, `shipping_address`, `shipping_district`, `subtotal`, `total_amount`) 
        VALUES ('TN-99881', {$userId}, 'John Buyer', 'john@buyer.com', '01711111111', 'Banani', 'Dhaka', 90000.00, 89500.00)");
    $orderId = (int) $db->lastInsertId();

    // Coupon & Usage test
    $stmtCoupon = $db->prepare("INSERT INTO `coupons` (`code`, `discount_type`, `discount_amount`, `min_order_amount`, `status`) 
        VALUES ('SAVE500', 'fixed', 500.00, 5000.00, 'active')");
    $stmtCoupon->execute();
    $couponId = (int) $db->lastInsertId();

    $stmtUsage = $db->prepare("INSERT INTO `coupon_usages` (`coupon_id`, `user_id`, `order_id`, `discount_amount`) VALUES ({$couponId}, {$userId}, {$orderId}, 500.00)");
    $stmtUsage->execute();
    echo "[PASS] Coupon and Coupon Usage insertion verified.\n";

    // Review test
    $stmtReview = $db->prepare("INSERT INTO `reviews` (`product_id`, `user_id`, `customer_name`, `rating`, `title`, `comment`, `is_verified_purchase`, `status`) 
        VALUES ({$prodId}, {$userId}, 'John Buyer', 5, 'Incredible Beast!', 'Handles all 4K games with ease.', 1, 'pending')");
    $stmtReview->execute();
    $reviewId = (int) $db->lastInsertId();
    echo "[PASS] Product review created with pending moderation status.\n";

    // Notification test
    $stmtNotif = $db->prepare("INSERT INTO `notifications` (`user_id`, `type`, `title`, `message`, `link`) 
        VALUES ({$userId}, 'order', 'Order Confirmed', 'Your order #TN-99881 is being processed.', '/account/orders/{$orderId}')");
    $stmtNotif->execute();
    echo "[PASS] Customer order notification created.\n";

    // Newsletter subscriber test
    $db->prepare("INSERT INTO `newsletter_subscribers` (`email`, `status`) VALUES ('subscriber@example.com', 'subscribed')")->execute();
    echo "[PASS] Newsletter subscriber insertion verified.\n";

    // Homepage section CMS test
    $heroContent = json_encode([
        'badge' => 'New Generation Technology',
        'heading' => 'Power your next move.',
        'subheading' => 'Discover premium technology built for work, play and everything between.',
        'cta_text' => 'Shop Products',
        'cta_link' => '/shop',
    ]);
    $db->prepare("INSERT INTO `homepage_sections` (`section_key`, `title`, `content`, `is_active`, `sort_order`) 
        VALUES ('hero', 'Hero Section', :content, 1, 1)")->execute(['content' => $heroContent]);
    echo "[PASS] Homepage CMS section content verified.\n";

    // Banner manager test
    $db->prepare("INSERT INTO `banners` (`title`, `subtitle`, `desktop_image`, `cta_text`, `cta_link`, `status`) 
        VALUES ('Build Your Setup', 'Everything for your desk and gaming', '/assets/images/banner1.webp', 'Explore Collection', '/shop', 'active')")->execute();
    echo "[PASS] Banner manager record insertion verified.\n";

    // Admin Audit Log test
    $db->prepare("INSERT INTO `admin_logs` (`admin_id`, `action`, `target_type`, `target_id`, `description`, `ip_address`) 
        VALUES ({$adminId}, 'price_change', 'product', {$prodId}, 'Admin changed RTX 5070 price from ৳90,000 → ৳87,000.', '127.0.0.1')")->execute();
    echo "[PASS] Admin audit log recorded correctly.\n";

    // Clean up test data
    $db->exec("DELETE FROM `orders` WHERE `id` = {$orderId}");
    $db->exec("DELETE FROM `coupons` WHERE `id` = {$couponId}");
    $db->exec("DELETE FROM `products` WHERE `id` = {$prodId}");
    $db->exec("DELETE FROM `users` WHERE `id` = {$userId}");
    $db->exec("DELETE FROM `admins` WHERE `id` = {$adminId}");
    echo "[PASS] Cleaned up temporary test records.\n";

} catch (\Throwable $e) {
    $errors[] = "Functional test exception: " . $e->getMessage();
    echo "[FAIL] Functional test exception: " . $e->getMessage() . "\n";
}

// 3. Complete Migration Set Verification (Clean Database Test)
try {
    $migrator = new \App\Core\Migrator();
    
    // Rollback all migrations to clean slate
    while (true) {
        $rolled = $migrator->rollback();
        if (empty($rolled)) {
            break;
        }
    }
    echo "[PASS] Complete rollback to clean database executed.\n";

    // Run all migrations fresh from clean database
    $freshMigrated = $migrator->migrate();
    echo "[PASS] Fresh migration executed (" . count($freshMigrated) . " migrations applied):\n";
    foreach ($freshMigrated as $m) {
        echo "       - {$m}\n";
    }

    // Run master seeder
    $seeder = new \App\Core\SeedRunner();
    $seeder->run();
    echo "[PASS] Master seeders executed successfully.\n";

} catch (\Throwable $e) {
    $errors[] = "Complete Migration Set Exception: " . $e->getMessage();
    echo "[FAIL] Complete Migration Set: " . $e->getMessage() . "\n";
}

echo "\n========================================\n";
if (empty($errors)) {
    echo "  ALL STEP 06 TESTS PASSED PERFECTLY!   \n";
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
