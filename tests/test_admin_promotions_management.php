<?php

declare(strict_types=1);

/**
 * Test Suite: Phase 10 — Step 35: Admin Coupons & Promotions Management
 * Verification of PRD Section 95 (Promotion Admin), Section 96 (Flash Sale), and Worklog Page 21.
 */

require_once __DIR__ . '/../app/Helpers/Env.php';
require_once __DIR__ . '/../app/Helpers/Config.php';
require_once __DIR__ . '/../app/Helpers/functions.php';

if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__DIR__));
}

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
date_default_timezone_set(config('app.timezone', 'Asia/Dhaka'));
\App\Core\Session::start();

$router = \App\Core\Router::getInstance();
require ROOT_PATH . '/routes/web.php';

use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Security\Csrf;
use App\Core\Session;
use App\Models\Promotion;
use App\Repositories\PromotionRepository;
use App\Repositories\ProductRepository;
use App\Controllers\Admin\AdminPromotionController;

$db = Database::getConnection();

$testsPassed = 0;
$testsFailed = 0;

function assertCondition(bool $condition, string $description): void
{
    global $testsPassed, $testsFailed;
    if ($condition) {
        echo "  [PASS] {$description}\n";
        $testsPassed++;
    } else {
        echo "  [FAIL] {$description}\n";
        $testsFailed++;
    }
}

function makeTestRequest(string $method, string $uri, array $params = [], array $headers = []): Request
{
    $parsed = parse_url($uri);
    $path = $parsed['path'] ?? '/';
    $urlQuery = [];
    if (!empty($parsed['query'])) {
        parse_str($parsed['query'], $urlQuery);
    }

    $get = $method === 'GET' ? array_merge($urlQuery, $params) : $urlQuery;
    $post = $method === 'POST' ? $params : [];

    $serverVars = [
        'REQUEST_METHOD' => $method,
        'REQUEST_URI' => $uri,
        'HTTP_HOST' => 'localhost',
        'REMOTE_ADDR' => '127.0.0.1',
    ];

    foreach ($headers as $k => $v) {
        $serverVars['HTTP_' . strtoupper(str_replace('-', '_', $k))] = $v;
    }

    return new Request($get, $post, [], $serverVars, []);
}

echo "======================================================\n";
echo " STEP 35 VERIFICATION: ADMIN PROMOTIONS & FLASH SALES  \n";
echo "======================================================\n\n";

$promoRepo = new PromotionRepository($db);
$productRepo = new ProductRepository($db);

// Clean up any test promotions before starting
$db->exec("DELETE FROM `promotions` WHERE `slug` LIKE 'test-promo-%' OR `slug` LIKE 'test-flash-%'");

// --------------------------------------------------------------------------
// GROUP 1: Route Protection & Authentication
// --------------------------------------------------------------------------
echo "--- Group 1: Route Security & Admin Authentication ---\n";

Session::destroy();
Session::start();

$guestReq = makeTestRequest('GET', '/admin/promotions');
$guestResp = $router->dispatch($guestReq);
assertCondition(
    $guestResp->getStatusCode() === 302 && str_contains($guestResp->getHeader('Location') ?? '', '/admin/login'),
    "Unauthenticated access to /admin/promotions redirects to /admin/login"
);

// Customer session cannot access admin promotions
Session::set('user_id', 999);
Session::set('user_role', 'customer');
$custReq = makeTestRequest('GET', '/admin/promotions');
$custResp = $router->dispatch($custReq);
assertCondition(
    $custResp->getStatusCode() === 302 && str_contains($custResp->getHeader('Location') ?? '', '/admin/login'),
    "Customer session without admin role redirects to /admin/login"
);

// Admin authenticated session
Session::set('user_id', 1);
Session::set('admin_logged_in', true);
Session::set('admin_id', 1);
Session::set('admin_role', 'admin');
Session::set('admin_email', 'admin@techstore.com');
Session::set('admin_name', 'Tech Admin');

$adminReq = makeTestRequest('GET', '/admin/promotions');
$adminResp = $router->dispatch($adminReq);
assertCondition(
    $adminResp->getStatusCode() === 200,
    "Admin session successfully accesses /admin/promotions (HTTP 200)"
);

// --------------------------------------------------------------------------
// GROUP 2: Database Schema Integrity
// --------------------------------------------------------------------------
echo "\n--- Group 2: Database Schema Integrity ---\n";

$tablesStmt = $db->query("SHOW TABLES LIKE 'promotions'");
assertCondition($tablesStmt->rowCount() === 1, "`promotions` table exists in database");

$pivotStmt = $db->query("SHOW TABLES LIKE 'promotion_products'");
assertCondition($pivotStmt->rowCount() === 1, "`promotion_products` table exists in database");

// Check required columns on promotions table
$colStmt = $db->query("SHOW COLUMNS FROM `promotions`");
$columns = array_column($colStmt->fetchAll(\PDO::FETCH_ASSOC), 'Field');

$expectedCols = [
    'id', 'name', 'slug', 'description', 'banner_image',
    'discount_type', 'discount_value', 'start_date', 'end_date',
    'is_flash_sale', 'status', 'created_at', 'updated_at'
];
$allColsExist = count(array_intersect($expectedCols, $columns)) === count($expectedCols);
assertCondition($allColsExist, "`promotions` contains all PRD required campaign columns");

// Check pivot table columns
$pivotColStmt = $db->query("SHOW COLUMNS FROM `promotion_products`");
$pivotCols = array_column($pivotColStmt->fetchAll(\PDO::FETCH_ASSOC), 'Field');
$pivotColsExist = in_array('promotion_id', $pivotCols) && in_array('product_id', $pivotCols);
assertCondition($pivotColsExist, "`promotion_products` contains foreign key relationship columns");

// --------------------------------------------------------------------------
// GROUP 3: Promotion Domain Model
// --------------------------------------------------------------------------
echo "\n--- Group 3: Promotion Domain Model & Lifecycle Helpers ---\n";

$activeModel = new Promotion([
    'name' => 'Active Promo',
    'slug' => 'active-promo',
    'discount_type' => 'percentage',
    'discount_value' => 20.00,
    'start_date' => date('Y-m-d H:i:s', strtotime('-1 day')),
    'end_date' => date('Y-m-d H:i:s', strtotime('+3 days')),
    'is_flash_sale' => 0,
    'status' => 'active',
]);

assertCondition($activeModel->isPercentage() === true, "Promotion isPercentage() correctly detects percentage type");
assertCondition($activeModel->isCurrentlyActive() === true, "Promotion isCurrentlyActive() evaluates true for running campaign");
assertCondition($activeModel->getLifecycleStatus() === 'active', "Promotion getLifecycleStatus() returns 'active'");
assertCondition($activeModel->getFormattedDiscount() === '20% OFF', "Promotion getFormattedDiscount() formats '20% OFF'");
assertCondition($activeModel->calculateDiscount(100.00) === 20.00, "Promotion calculateDiscount(100.00) calculates 20.00");

$scheduledModel = new Promotion([
    'name' => 'Scheduled Promo',
    'slug' => 'scheduled-promo',
    'discount_type' => 'fixed',
    'discount_value' => 50.00,
    'start_date' => date('Y-m-d H:i:s', strtotime('+2 days')),
    'end_date' => date('Y-m-d H:i:s', strtotime('+5 days')),
    'is_flash_sale' => 1,
    'status' => 'active',
]);

assertCondition($scheduledModel->isScheduled() === true, "Promotion isScheduled() evaluates true for future date");
assertCondition($scheduledModel->isFlashSale() === true, "Promotion isFlashSale() evaluates true");
assertCondition($scheduledModel->getLifecycleStatus() === 'scheduled', "Promotion getLifecycleStatus() returns 'scheduled'");
assertCondition($scheduledModel->getFormattedDiscount() === '-$50.00', "Promotion getFormattedDiscount() formats '-$50.00'");

$expiredModel = new Promotion([
    'name' => 'Expired Promo',
    'slug' => 'expired-promo',
    'discount_type' => 'percentage',
    'discount_value' => 10.00,
    'start_date' => date('Y-m-d H:i:s', strtotime('-10 days')),
    'end_date' => date('Y-m-d H:i:s', strtotime('-2 days')),
    'is_flash_sale' => 0,
    'status' => 'active',
]);

assertCondition($expiredModel->isExpired() === true, "Promotion isExpired() evaluates true for past end date");
assertCondition($expiredModel->getLifecycleStatus() === 'expired', "Promotion getLifecycleStatus() returns 'expired'");

// --------------------------------------------------------------------------
// GROUP 4: PromotionRepository CRUD & Product Relationships
// --------------------------------------------------------------------------
echo "\n--- Group 4: PromotionRepository CRUD & Product Assignment ---\n";

// Get 2 sample products
$sampleProducts = $promoRepo->getAllActiveProductsForSelection();
$pid1 = !empty($sampleProducts[0]['id']) ? (int) $sampleProducts[0]['id'] : 1;
$createdTestProduct = false;
if (count($sampleProducts) < 2) {
    $db->prepare("INSERT INTO `products` (`category_id`, `brand_id`, `name`, `slug`, `sku`, `price`, `stock`, `status`) VALUES (?, ?, ?, ?, ?, ?, ?, ?)")
       ->execute([14, 34, 'Test Integration Product 2', 'test-integration-product-2', 'TEST-PROD-2', 50000.00, 10, 'published']);
    $pid2 = (int) $db->lastInsertId();
    $createdTestProduct = true;
} else {
    $pid2 = (int) $sampleProducts[1]['id'];
}

$newPromoId = $promoRepo->createPromotion([
    'name' => 'Test Promo Summer 2026',
    'slug' => 'test-promo-summer-2026',
    'description' => 'Great summer tech deals',
    'banner_image' => '/assets/images/promotions/summer.jpg',
    'discount_type' => 'percentage',
    'discount_value' => 15.00,
    'start_date' => date('Y-m-d H:i:s', strtotime('-1 hour')),
    'end_date' => date('Y-m-d H:i:s', strtotime('+4 days')),
    'is_flash_sale' => 0,
    'status' => 'active',
], [$pid1, $pid2]);

assertCondition($newPromoId > 0, "createPromotion() creates campaign and returns insert ID");

$fetchedPromo = $promoRepo->findById($newPromoId);
assertCondition($fetchedPromo !== null, "findById() retrieves campaign record");
assertCondition(($fetchedPromo['name'] ?? '') === 'Test Promo Summer 2026', "Campaign name matches inserted data");
assertCondition(count($fetchedPromo['product_ids'] ?? []) === 2, "Campaign has 2 assigned product IDs");
assertCondition(in_array($pid1, $fetchedPromo['product_ids'] ?? []) && in_array($pid2, $fetchedPromo['product_ids'] ?? []), "Assigned product IDs match {$pid1} and {$pid2}");

// Retrieve by slug
$bySlug = $promoRepo->findBySlug('test-promo-summer-2026');
assertCondition($bySlug !== null && (int) $bySlug['id'] === $newPromoId, "findBySlug() retrieves promotion by unique slug");

// Update promotion: update discount and change product assignment to only pid1
$updated = $promoRepo->updatePromotion($newPromoId, [
    'name' => 'Test Promo Summer Updated',
    'slug' => 'test-promo-summer-2026',
    'description' => 'Updated summer tech deals',
    'banner_image' => '/assets/images/promotions/summer_v2.jpg',
    'discount_type' => 'fixed',
    'discount_value' => 30.00,
    'start_date' => date('Y-m-d H:i:s', strtotime('-1 hour')),
    'end_date' => date('Y-m-d H:i:s', strtotime('+4 days')),
    'is_flash_sale' => 0,
    'status' => 'active',
], [$pid1]);

assertCondition($updated === true, "updatePromotion() returns true");

$fetchedUpdated = $promoRepo->findById($newPromoId);
assertCondition(($fetchedUpdated['name'] ?? '') === 'Test Promo Summer Updated', "Updated campaign name persisted");
assertCondition(($fetchedUpdated['discount_type'] ?? '') === 'fixed', "Updated discount type persisted");
assertCondition(count($fetchedUpdated['product_ids'] ?? []) === 1, "Product assignment resynchronized to 1 product");

// --------------------------------------------------------------------------
// GROUP 5: Flash Sale & Active Promotion Queries
// --------------------------------------------------------------------------
echo "\n--- Group 5: Flash Sale & Storefront Queries ---\n";

$flashSaleId = $promoRepo->createPromotion([
    'name' => 'Test Flash Mega Sale',
    'slug' => 'test-flash-mega-sale',
    'description' => 'Midnight lightning sale',
    'banner_image' => '/assets/images/promotions/flash.webp',
    'discount_type' => 'percentage',
    'discount_value' => 40.00,
    'start_date' => date('Y-m-d H:i:s', strtotime('-10 minutes')),
    'end_date' => date('Y-m-d H:i:s', strtotime('+2 hours')),
    'is_flash_sale' => 1,
    'status' => 'active',
], [$pid2]);

$activePromos = $promoRepo->getActivePromotions();
$flashFound = false;
foreach ($activePromos as $ap) {
    if ((int) $ap['id'] === $flashSaleId) {
        $flashFound = true;
        break;
    }
}
assertCondition($flashFound, "getActivePromotions() includes running flash sale campaign");

// Check active promotion for product
$promoForP2 = $promoRepo->getActivePromotionForProduct($pid2);
assertCondition($promoForP2 !== null && (int) $promoForP2['id'] === $flashSaleId, "getActivePromotionForProduct() finds highest active promotion for assigned product");

// --------------------------------------------------------------------------
// GROUP 6: KPI Stats, Status Filtering, Toggle & Deletion
// --------------------------------------------------------------------------
echo "\n--- Group 6: KPI Stats, Filtering, Status Toggle & Cascade Delete ---\n";

$allStats = $promoRepo->getAllWithStats();
assertCondition(($allStats['stats']['total_promotions'] ?? 0) >= 2, "getAllWithStats() computes total_promotions KPI");
assertCondition(($allStats['stats']['active_promotions'] ?? 0) >= 2, "getAllWithStats() computes active_promotions KPI");
assertCondition(($allStats['stats']['flash_sales_count'] ?? 0) >= 1, "getAllWithStats() computes flash_sales_count KPI");

// Status filter: flash_sales
$flashFiltered = $promoRepo->getAllWithStats(['status' => 'flash_sales']);
$onlyFlash = true;
foreach ($flashFiltered['promotions'] as $p) {
    if (empty($p['is_flash_sale'])) {
        $onlyFlash = false;
        break;
    }
}
assertCondition($onlyFlash && count($flashFiltered['promotions']) >= 1, "Status filter 'flash_sales' only returns flash sale campaigns");

// Toggle status: pause the flash sale
$toggled = $promoRepo->toggleStatus($flashSaleId);
assertCondition($toggled === true, "toggleStatus() successfully toggles status");

$toggledPromo = $promoRepo->findById($flashSaleId);
assertCondition(($toggledPromo['status'] ?? '') === 'inactive', "Campaign status changed from 'active' to 'inactive'");

// Verify inactive promotion is NO LONGER returned by getActivePromotions() or getActivePromotionForProduct()
$activePromosAfterToggle = $promoRepo->getActivePromotions();
$foundAfterToggle = false;
foreach ($activePromosAfterToggle as $ap) {
    if ((int) $ap['id'] === $flashSaleId) {
        $foundAfterToggle = true;
        break;
    }
}
assertCondition(!$foundAfterToggle, "Paused campaign is excluded from getActivePromotions()");

// Cascade delete
$deleted = $promoRepo->deletePromotion($flashSaleId);
assertCondition($deleted === true, "deletePromotion() deletes campaign");

$deletedPromo = $promoRepo->findById($flashSaleId);
assertCondition($deletedPromo === null, "Deleted campaign no longer exists in `promotions`");

// Verify cascade delete on promotion_products
$pivotCheck = $db->prepare("SELECT COUNT(*) FROM `promotion_products` WHERE `promotion_id` = ?");
$pivotCheck->execute([$flashSaleId]);
$remainingPivot = (int) $pivotCheck->fetchColumn();
assertCondition($remainingPivot === 0, "Cascade deletion cleanly cleared pivot records in `promotion_products`");

// --------------------------------------------------------------------------
// GROUP 7: AdminPromotionController HTTP Endpoints
// --------------------------------------------------------------------------
echo "\n--- Group 7: AdminPromotionController HTTP Workflows ---\n";

$controller = new AdminPromotionController($promoRepo);

// 1. Index view endpoint
$indexReq = makeTestRequest('GET', '/admin/promotions');
$indexResp = $controller->index($indexReq);
assertCondition($indexResp->getStatusCode() === 200, "AdminPromotionController::index() returns HTTP 200");
assertCondition(str_contains($indexResp->getContent(), 'Promotions &amp; Flash Sales') || str_contains($indexResp->getContent(), 'Promotions'), "Index view renders promotional header");

// 2. Create form endpoint
$createReq = makeTestRequest('GET', '/admin/promotions/create');
$createResp = $controller->create($createReq);
assertCondition($createResp->getStatusCode() === 200, "AdminPromotionController::create() returns HTTP 200");
assertCondition(str_contains($createResp->getContent(), 'Create Promotional Campaign'), "Create view renders campaign form");

// 3. Store endpoint with CSRF
$csrfToken = Csrf::token();
$storeReq = makeTestRequest('POST', '/admin/promotions', [
    'csrf_token' => $csrfToken,
    'name' => 'Controller Test Campaign',
    'slug' => 'controller-test-campaign',
    'description' => 'Test campaign via controller',
    'discount_type' => 'percentage',
    'discount_value' => '25.00',
    'start_date' => date('Y-m-d H:i', strtotime('-1 hour')),
    'end_date' => date('Y-m-d H:i', strtotime('+5 days')),
    'is_flash_sale' => '1',
    'status' => 'active',
    'product_ids' => [$pid1],
]);
$storeResp = $controller->store($storeReq);
assertCondition($storeResp->getStatusCode() === 302, "AdminPromotionController::store() redirects upon success (HTTP 302)");

$createdPromo = $promoRepo->findBySlug('controller-test-campaign');
assertCondition($createdPromo !== null, "New campaign 'controller-test-campaign' persisted via controller");

if ($createdPromo) {
    $cPromoId = (int) $createdPromo['id'];

    // 4. Edit view endpoint
    $editReq = makeTestRequest('GET', "/admin/promotions/{$cPromoId}/edit");
    $editResp = $controller->edit($editReq, $cPromoId);
    assertCondition($editResp->getStatusCode() === 200, "AdminPromotionController::edit() returns HTTP 200");
    assertCondition(str_contains($editResp->getContent(), 'Edit Campaign: Controller Test Campaign'), "Edit view renders prefilled campaign");

    // 5. Update endpoint
    $updateReq = makeTestRequest('POST', "/admin/promotions/{$cPromoId}", [
        'csrf_token' => $csrfToken,
        'name' => 'Controller Test Campaign Updated',
        'slug' => 'controller-test-campaign',
        'discount_type' => 'percentage',
        'discount_value' => '35.00',
        'start_date' => date('Y-m-d H:i', strtotime('-1 hour')),
        'end_date' => date('Y-m-d H:i', strtotime('+5 days')),
        'is_flash_sale' => '0',
        'status' => 'active',
        'product_ids' => [$pid1, $pid2],
    ]);
    $updateResp = $controller->update($updateReq, $cPromoId);
    assertCondition($updateResp->getStatusCode() === 302, "AdminPromotionController::update() redirects upon success");

    $afterUpdate = $promoRepo->findById($cPromoId);
    assertCondition(($afterUpdate['name'] ?? '') === 'Controller Test Campaign Updated', "Updated name persisted via controller");
    assertCondition(count($afterUpdate['product_ids'] ?? []) === 2, "Updated product count matches 2 products");

    // 6. Toggle status endpoint
    $toggleReq = makeTestRequest('POST', "/admin/promotions/{$cPromoId}/toggle-status", ['csrf_token' => $csrfToken]);
    $toggleResp = $controller->toggleStatus($toggleReq, $cPromoId);
    assertCondition($toggleResp->getStatusCode() === 302, "AdminPromotionController::toggleStatus() redirects upon success");

    // 7. Delete endpoint
    $delReq = makeTestRequest('POST', "/admin/promotions/{$cPromoId}/delete", ['csrf_token' => $csrfToken]);
    $delResp = $controller->delete($delReq, $cPromoId);
    assertCondition($delResp->getStatusCode() === 302, "AdminPromotionController::delete() redirects upon success");
    assertCondition($promoRepo->findById($cPromoId) === null, "Deleted campaign removed via controller");
}

// Clean up remaining test promo
if ($newPromoId > 0) {
    $promoRepo->deletePromotion($newPromoId);
}
if (!empty($createdTestProduct) && !empty($pid2)) {
    $db->exec("DELETE FROM `products` WHERE `id` = " . (int) $pid2);
}

// --------------------------------------------------------------------------
// GROUP 8: Commercial Scope & 50 Active Products Cap Constraint
// --------------------------------------------------------------------------
echo "\n--- Group 8: Commercial Scope & 50 Active Products Cap ---\n";

$activeCountStmt = $db->query("SELECT COUNT(*) FROM `products` WHERE `status` = 'published'");
$activeProductsCount = (int) $activeCountStmt->fetchColumn();

assertCondition(
    $activeProductsCount <= 50,
    "Active products cap strictly enforced: current active products = {$activeProductsCount} (<= 50)"
);

// --------------------------------------------------------------------------
// SUMMARY
// --------------------------------------------------------------------------
echo "\n======================================================\n";
echo " STEP 35 TEST RESULTS: {$testsPassed} PASSED, {$testsFailed} FAILED\n";
echo "======================================================\n";

exit($testsFailed > 0 ? 1 : 0);
