<?php

declare(strict_types=1);

/**
 * Top Categories Management System Comprehensive Test Suite
 */

define('ROOT_PATH', dirname(__DIR__));
require_once ROOT_PATH . '/app/Helpers/Env.php';
require_once ROOT_PATH . '/app/Helpers/Config.php';
require_once ROOT_PATH . '/app/Helpers/functions.php';

spl_autoload_register(function (string $class) {
    $prefix = 'App\\';
    $baseDir = ROOT_PATH . '/app/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) return;
    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    if (file_exists($file)) require $file;
});

\App\Helpers\Env::load(ROOT_PATH . '/.env');

echo "======================================================\n";
echo " TOP CATEGORIES SHOWCASE MANAGEMENT TEST SUITE       \n";
echo "======================================================\n\n";

$db = \App\Core\Database::getConnection();
$passed = 0;
$total = 0;

function assertCondition(bool $cond, string $msg, &$passed, &$total) {
    $total++;
    if ($cond) {
        $passed++;
        echo "  [PASS] {$msg}\n";
    } else {
        echo "  [FAIL] {$msg}\n";
    }
}

// --------------------------------------------------------------------------
// TEST 1: Database Table & Schema
// --------------------------------------------------------------------------
echo "Test 1: Database Table & Schema Verification\n";
$stmt = $db->query("SHOW TABLES LIKE 'top_categories'");
assertCondition($stmt->rowCount() > 0, "'top_categories' table exists in database", $passed, $total);

$cols = $db->query("DESCRIBE `top_categories`")->fetchAll(PDO::FETCH_COLUMN);
assertCondition(in_array('category_id', $cols, true), "Column 'category_id' exists", $passed, $total);
assertCondition(in_array('title', $cols, true), "Column 'title' exists", $passed, $total);
assertCondition(in_array('subtitle', $cols, true), "Column 'subtitle' exists", $passed, $total);
assertCondition(in_array('image', $cols, true), "Column 'image' exists", $passed, $total);
assertCondition(in_array('custom_url', $cols, true), "Column 'custom_url' exists", $passed, $total);
assertCondition(in_array('sort_order', $cols, true), "Column 'sort_order' exists", $passed, $total);
assertCondition(in_array('is_active', $cols, true), "Column 'is_active' exists", $passed, $total);

// --------------------------------------------------------------------------
// TEST 2: Seeded Cards & Category Integrity
// --------------------------------------------------------------------------
echo "\nTest 2: Seeded Cards & Foreign Category Integrity\n";
$repo = new \App\Repositories\TopCategoryRepository();
$allCards = $repo->getAll();
assertCondition(count($allCards) === 4, "Exactly 4 top category cards seeded (count = " . count($allCards) . ")", $passed, $total);

foreach ($allCards as $c) {
    assertCondition(!empty($c->category_id), "Card #{$c->sort_order} has category_id ({$c->category_id})", $passed, $total);
    assertCondition(!empty($c->category_name), "Card #{$c->sort_order} category_name joined: '{$c->category_name}'", $passed, $total);
    assertCondition(!empty($c->category_slug), "Card #{$c->sort_order} category_slug joined: '{$c->category_slug}'", $passed, $total);
    assertCondition(!empty($c->image), "Card #{$c->sort_order} has image: '{$c->image}'", $passed, $total);
}

// --------------------------------------------------------------------------
// TEST 3: URL Generation (Auto vs Custom)
// --------------------------------------------------------------------------
echo "\nTest 3: URL Generation (Auto Category vs Custom Override)\n";
$card1 = $allCards[0];
$expectedAutoUrl = url('/products?category=' . $card1->category_slug);
assertCondition($card1->getEffectiveUrl() === $expectedAutoUrl, "Card #1 auto-links to '{$expectedAutoUrl}'", $passed, $total);

// Test custom URL override
$card1->custom_url = 'https://example.com/special-laptops';
assertCondition($card1->getEffectiveUrl() === 'https://example.com/special-laptops', "Custom URL overrides default category link", $passed, $total);
$card1->custom_url = null; // revert

// --------------------------------------------------------------------------
// TEST 4: Admin Controller Endpoints & Category Validation
// --------------------------------------------------------------------------
echo "\nTest 4: Admin Controller Endpoints & Category Validation\n";
$adminCtrl = new \App\Controllers\Admin\AdminTopCategoryController($repo);
$adminReq = new \App\Core\Request();
$adminViewResp = $adminCtrl->index($adminReq);
assertCondition($adminViewResp->getStatusCode() === 200, "GET /admin/top-categories responds with HTTP 200", $passed, $total);

// Test invalid category rejection
$invalidCatReq = new \App\Core\Request([], [
    'slot_number' => 1,
    'category_id' => 88888, // non existent
    'title' => 'Alien Tech',
    'existing_image' => '/assets/images/bestselling/cat_laptop.png',
], [], ['HTTP_ACCEPT' => 'application/json']);
$invalidResp = $adminCtrl->saveSlot($invalidCatReq);
assertCondition($invalidResp->getStatusCode() === 422, "Saving non-existent category returns HTTP 422 Unprocessable Entity", $passed, $total);
$invalidJson = json_decode($invalidResp->getContent(), true);
assertCondition(!empty($invalidJson['error']), "Error message returned: '{$invalidJson['error']}'", $passed, $total);

// Test valid slot update
$validUpdateReq = new \App\Core\Request([], [
    'id' => $card1->id,
    'slot_number' => 1,
    'category_id' => $card1->category_id,
    'title' => 'Flagship Laptops',
    'subtitle' => 'Work. Play. Create.',
    'existing_image' => $card1->image,
    'is_active' => 1,
], [], ['HTTP_ACCEPT' => 'application/json']);
$validResp = $adminCtrl->saveSlot($validUpdateReq);
assertCondition($validResp->getStatusCode() === 200, "Valid slot update responds with HTTP 200", $passed, $total);
$validJson = json_decode($validResp->getContent(), true);
assertCondition($validJson['success'] === true, "JSON success status is true", $passed, $total);
assertCondition($validJson['title'] === 'Flagship Laptops', "Saved title matches payload", $passed, $total);

// Revert title back
$repo->updateCard((int) $card1->id, [
    'category_id' => $card1->category_id,
    'title' => 'Laptops',
    'subtitle' => 'Work. Create. Play.',
    'image' => $card1->image,
    'custom_url' => null,
    'sort_order' => 1,
    'is_active' => 1,
]);

// Test AJAX toggle status
$toggleReq = new \App\Core\Request([], ['id' => $card1->id]);
$toggleResp = $adminCtrl->toggleStatus($toggleReq);
assertCondition($toggleResp->getStatusCode() === 200, "AJAX toggle-status responds with HTTP 200", $passed, $total);
$toggleJson = json_decode($toggleResp->getContent(), true);
assertCondition(isset($toggleJson['is_active']), "Toggle returns new is_active state (" . ($toggleJson['is_active'] ? '1' : '0') . ")", $passed, $total);
// Toggle back to active
$adminCtrl->toggleStatus($toggleReq);

// --------------------------------------------------------------------------
// TEST 5: Homepage Storefront Rendering
// --------------------------------------------------------------------------
echo "\nTest 5: Homepage Storefront Dynamic Rendering\n";
$homeCtrl = new \App\Controllers\HomeController();
$homeResp = $homeCtrl->index(new \App\Core\Request());
assertCondition($homeResp->getStatusCode() === 200, "GET / responds with HTTP 200", $passed, $total);

$homeHtml = $homeResp->getContent();
assertCondition(str_contains($homeHtml, 'id="bestselling-categories"'), "Homepage contains #bestselling-categories section", $passed, $total);
assertCondition(str_contains($homeHtml, 'Bestselling Categories'), "Homepage contains 'Bestselling Categories' heading", $passed, $total);
assertCondition(str_contains($homeHtml, 'Laptops'), "Homepage contains card title 'Laptops'", $passed, $total);
assertCondition(str_contains($homeHtml, 'Smartphones'), "Homepage contains card title 'Smartphones'", $passed, $total);
assertCondition(str_contains($homeHtml, 'Accessories'), "Homepage contains card title 'Accessories'", $passed, $total);
assertCondition(str_contains($homeHtml, htmlspecialchars("TV's")), "Homepage contains card title \"TV's\"", $passed, $total);
assertCondition(str_contains($homeHtml, '/products?category=laptop'), "Homepage contains category link '/products?category=laptop'", $passed, $total);
assertCondition(str_contains($homeHtml, '/products?category=smartphone'), "Homepage contains category link '/products?category=smartphone'", $passed, $total);

echo "\n======================================================\n";
echo " TOP CATEGORIES RESULTS: {$passed} / {$total} PASSED\n";
echo "======================================================\n";

if ($passed === $total) {
    echo " [SUCCESS] All Top Categories system tests passed flawlessly!\n";
    exit(0);
} else {
    echo " [FAILURE] Some tests failed.\n";
    exit(1);
}
