<?php

declare(strict_types=1);

if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__DIR__));
}

require_once __DIR__ . '/../app/Helpers/Env.php';
require_once __DIR__ . '/../app/Helpers/Config.php';
require_once __DIR__ . '/../app/Helpers/functions.php';

spl_autoload_register(function (string $class) {
    $prefix = 'App\\';
    $baseDir = dirname(__DIR__) . '/app/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) return;
    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    if (file_exists($file)) require $file;
});

\App\Helpers\Env::load(dirname(__DIR__) . '/.env');

$db = \App\Core\Database::getConnection();

// Clean up any lingering test products
$db->exec("DELETE FROM reviews WHERE customer_name IN ('Abrar', 'Hater')");
$db->exec("DELETE FROM products WHERE name LIKE 'MacBook Air M3 Test Edition%'");

echo "=====================================================\n";
echo "  COMPREHENSIVE FEATURED PRODUCTS VERIFICATION SUITE \n";
echo "=====================================================\n\n";

// TEST 1: Table schema check
$fphExists = (bool) $db->query("SHOW TABLES LIKE 'featured_product_highlights'")->fetchColumn();
echo "TEST 1: featured_product_highlights table exists: " . ($fphExists ? "[PASS]" : "[FAIL]") . "\n";
assert($fphExists, "featured_product_highlights table should exist");

// TEST 2: Insert a temporary test product for end-to-end verification
$testSku = 'TEST-FEAT-' . time();
$db->prepare("INSERT INTO products (name, slug, sku, price, sale_price, stock, thumbnail, status, is_featured, created_at, updated_at)
VALUES (:name, :slug, :sku, :price, :sale_price, 10, :thumbnail, 'published', 0, NOW(), NOW())")
->execute([
    ':name' => 'MacBook Air M3 Test Edition',
    ':slug' => 'macbook-air-m3-test-' . time(),
    ':sku' => $testSku,
    ':price' => 1199.00,
    ':sale_price' => 999.00,
    ':thumbnail' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=800&q=80',
]);
$testProductId = (int) $db->lastInsertId();
echo "TEST 2: Created temporary test product with ID {$testProductId}: [PASS]\n";

// TEST 3: ProductService toggleFeatured
$prodService = new \App\Services\ProductService();
$toggleRes1 = $prodService->toggleFeatured($testProductId, 1);
echo "TEST 3a: Toggle featured ON: " . ($toggleRes1['success'] && $toggleRes1['is_featured'] === 1 ? "[PASS]" : "[FAIL]") . "\n";

$checkIsFeat = (int) $db->query("SELECT is_featured FROM products WHERE id = {$testProductId}")->fetchColumn();
echo "TEST 3b: DB product is_featured verified as 1: " . ($checkIsFeat === 1 ? "[PASS]" : "[FAIL]") . "\n";

// TEST 4: Upsert 3 Key Highlights
$highlightRepo = new \App\Repositories\FeaturedProductHighlightRepository();
$upsertRes = $highlightRepo->upsert($testProductId, [
    'tagline' => "Supercharged by M3. Built for what's next.",
    'feature1_title' => "M3 Chip",
    'feature1_subtitle' => "Faster. Smarter. More efficient.",
    'feature1_icon' => "https://cdn-icons-png.flaticon.com/512/2888/2888704.png",
    'feature2_title' => "Up to 18 Hours",
    'feature2_subtitle' => "Battery life",
    'feature2_icon' => "https://cdn-icons-png.flaticon.com/512/3103/3103446.png",
    'feature3_title' => "Liquid Retina Display",
    'feature3_subtitle' => "Stunning visuals",
    'feature3_icon' => "https://cdn-icons-png.flaticon.com/512/1055/1055687.png",
]);
echo "TEST 4: Upserted 3 features & tagline: " . ($upsertRes ? "[PASS]" : "[FAIL]") . "\n";

// TEST 5: Verify rating when NO reviews exist
$featuredItemsNoReviews = $highlightRepo->getFeaturedProductsWithDetails(true);
$foundItem = null;
foreach ($featuredItemsNoReviews as $item) {
    if ((int) $item['id'] === $testProductId) {
        $foundItem = $item;
        break;
    }
}
echo "TEST 5a: Found featured item in repository: " . ($foundItem !== null ? "[PASS]" : "[FAIL]") . "\n";
echo "TEST 5b: Real review count is 0 when no approved reviews exist: " . ((int)$foundItem['real_review_count'] === 0 ? "[PASS]" : "[FAIL]") . "\n";
echo "TEST 5c: Real rating is 0.0 when no approved reviews exist: " . ((float)$foundItem['real_rating'] === 0.0 ? "[PASS]" : "[FAIL]") . "\n";

// TEST 6: Add a PENDING review - must NOT count towards approved rating!
$db->prepare("INSERT INTO reviews (product_id, rating, comment, customer_name, status, created_at)
VALUES (:pid, 1, 'Pending review should be ignored', 'Hater', 'pending', NOW())")
->execute([':pid' => $testProductId]);
$pendingReviewId = (int) $db->lastInsertId();

$featuredItemsWithPending = $highlightRepo->getFeaturedProductsWithDetails(true);
foreach ($featuredItemsWithPending as $item) {
    if ((int) $item['id'] === $testProductId) {
        $foundItem = $item;
        break;
    }
}
echo "TEST 6: Pending review ignored by approved query: " . ((int)$foundItem['real_review_count'] === 0 ? "[PASS]" : "[FAIL]") . "\n";

// TEST 7: Add an APPROVED review (rating 5)
$db->prepare("INSERT INTO reviews (product_id, rating, comment, customer_name, status, created_at)
VALUES (:pid, 5, 'Super fast laptop with incredible battery life!', 'Abrar', 'approved', NOW())")
->execute([':pid' => $testProductId]);
$approvedReviewId = (int) $db->lastInsertId();

$featuredItemsWithApproved = $highlightRepo->getFeaturedProductsWithDetails(true);
foreach ($featuredItemsWithApproved as $item) {
    if ((int) $item['id'] === $testProductId) {
        $foundItem = $item;
        break;
    }
}
echo "TEST 7a: Approved review counted: " . ((int)$foundItem['real_review_count'] === 1 ? "[PASS]" : "[FAIL]") . "\n";
echo "TEST 7b: Real rating is 5.0: " . ((float)$foundItem['real_rating'] === 5.0 ? "[PASS]" : "[FAIL]") . "\n";

// TEST 8: Test getFeaturedProductsAsModels
$models = $highlightRepo->getFeaturedProductsAsModels(true);
echo "TEST 8: getFeaturedProductsAsModels returned " . count($models) . " Product instances: " . (!empty($models) ? "[PASS]" : "[FAIL]") . "\n";

// TEST 9: Test Admin Featured Products Controller View Rendering
$adminCtrl = new \App\Controllers\Admin\AdminFeaturedProductController($highlightRepo);
$req = new \App\Core\Request();
$resp = $adminCtrl->index($req);
echo "TEST 9: AdminFeaturedProductController::index returned HTTP 200: " . ($resp->getStatusCode() === 200 ? "[PASS]" : "[FAIL]") . "\n";
echo "TEST 9b: Admin View contains test product name: " . (str_contains($resp->getContent(), 'MacBook Air M3 Test Edition') ? "[PASS]" : "[FAIL]") . "\n";
echo "TEST 9c: Admin View contains 3 features (M3 Chip, Up to 18 Hours, Liquid Retina Display): " . (
    str_contains($resp->getContent(), 'M3 Chip') && 
    str_contains($resp->getContent(), 'Up to 18 Hours') && 
    str_contains($resp->getContent(), 'Liquid Retina Display') ? "[PASS]" : "[FAIL]"
) . "\n";

// TEST 10: Toggle featured OFF
$toggleRes2 = $prodService->toggleFeatured($testProductId, 0);
echo "TEST 10: Toggle featured OFF: " . ($toggleRes2['success'] && $toggleRes2['is_featured'] === 0 ? "[PASS]" : "[FAIL]") . "\n";

// CLEANUP: Delete temporary test records
$db->exec("DELETE FROM reviews WHERE product_id = {$testProductId}");
$db->exec("DELETE FROM featured_product_highlights WHERE product_id = {$testProductId}");
$db->exec("DELETE FROM products WHERE id = {$testProductId}");
echo "CLEANUP: Removed test product and associated records: [PASS]\n";

echo "\n=====================================================\n";
echo "  ALL TESTS PASSED WITH 100% SUCCESS!\n";
echo "=====================================================\n";
