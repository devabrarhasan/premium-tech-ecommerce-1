<?php

declare(strict_types=1);

/**
 * Step 20 Verification: Recently Viewed Products System
 * Single Source of Truth: PRD Section 54 & Worklog Step 20
 * 
 * Verifies:
 * - Database tracking for logged-in users (recently_viewed table)
 * - Record creation, duplicate update/timestamp bump, and limit pruning
 * - getRecentProductsForUser ordering and exclusion of active product
 * - Guest-to-database synchronization (syncFromGuest / POST /api/recently-viewed/sync)
 * - Clear history for customer
 * - Controller endpoints (index, record, items, sync, clear)
 * - Storefront Recently Viewed page rendering (grid, badges, empty state)
 * - Product Details page auto-recording and recently viewed section rendering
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
\App\Core\Session::start();

$router = \App\Core\Router::getInstance();
require ROOT_PATH . '/routes/web.php';

use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Repositories\RecentlyViewedRepository;
use App\Repositories\ProductRepository;
use App\Repositories\UserRepository;

echo "======================================================\n";
echo " STEP 20: RECENTLY VIEWED VERIFICATION SUITE         \n";
echo "======================================================\n\n";

$db = Database::getConnection();

// Seed catalog to guarantee published products exist
require_once ROOT_PATH . '/database/seeders/CatalogSeeder.php';
$catalogSeeder = new \CatalogSeeder();
$catalogSeeder->run($db);

$recentRepo = new RecentlyViewedRepository();
$productRepo = new ProductRepository();
$userRepo = new UserRepository();

// Helper for test assertions
$passed = 0;
$total = 0;

function assertTest(string $description, bool $condition, string $detail = ''): void {
    global $passed, $total;
    $total++;
    if ($condition) {
        $passed++;
        echo "[PASS] {$description}\n";
    } else {
        echo "[FAIL] {$description}\n";
        if (!empty($detail)) {
            echo "       Detail: {$detail}\n";
        }
    }
}

function makeTestRequest(string $method, string $uri, array $query = [], array $body = [], array $headers = []): Request {
    $parsed = parse_url($uri);
    $path = $parsed['path'] ?? '/';
    if (!empty($parsed['query'])) {
        parse_str($parsed['query'], $urlQuery);
        $query = array_merge($urlQuery, $query);
    }

    $server = [
        'REQUEST_METHOD' => strtoupper($method),
        'REQUEST_URI' => $uri,
        'SCRIPT_NAME' => '/index.php',
        'REMOTE_ADDR' => '127.0.0.1',
    ];

    foreach ($headers as $k => $v) {
        $server['HTTP_' . strtoupper(str_replace('-', '_', $k))] = $v;
    }

    return new Request($query, $body, [], $server, []);
}

// Fetch test products
$products = $productRepo->getAllWithRelations(['status' => 'published'], 10);
if (count($products) < 5) {
    echo "[ERROR] Insufficient products in database to test recently viewed.\n";
    exit(1);
}

$p1 = (int) $products[0]->id;
$p2 = (int) $products[1]->id;
$p3 = (int) $products[2]->id;
$p4 = (int) $products[3]->id;
$p5 = (int) $products[4]->id;

// Find or create test customer
$testUser = $userRepo->findByEmail('recent_test_user@example.com');
if (!$testUser) {
    $userId = $userRepo->create([
        'name' => 'Recently Viewed Tester',
        'email' => 'recent_test_user@example.com',
        'password' => password_hash('Secret123!', PASSWORD_BCRYPT),
        'status' => 'active',
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s'),
    ]);
    $testUser = $userRepo->find($userId);
}
$userId = (int) $testUser->id;

// ----------------------------------------------------
// 1. Repository Database Operations (Logged-in User)
// ----------------------------------------------------
echo "\n--- Group 1: Repository Database Tracking ---\n";

// Start clean
$recentRepo->clearForUser($userId);

assertTest("Initial recently viewed history for user is empty", 
    count($recentRepo->getRecentProductsForUser($userId, 8)) === 0
);

// Record product 1
$rec1 = $recentRepo->recordView($userId, $p1);
assertTest("recordView successfully records product in recently_viewed table", $rec1);

$ids1 = $recentRepo->getRecentProductIdsForUser($userId, 8);
assertTest("Product ID 1 is in recently viewed list", 
    count($ids1) === 1 && $ids1[0] === $p1
);

// Record product 2 and product 3
sleep(1); // Ensure distinct timestamp
$recentRepo->recordView($userId, $p2);
sleep(1);
$recentRepo->recordView($userId, $p3);

$items = $recentRepo->getRecentProductsForUser($userId, 8);
assertTest("Recent products are ordered by most recently viewed first (DESC)", 
    count($items) === 3 &&
    (int) $items[0]->id === $p3 &&
    (int) $items[1]->id === $p2 &&
    (int) $items[2]->id === $p1
);

// Re-view Product 1: duplicate check and timestamp bump
sleep(1);
$recentRepo->recordView($userId, $p1);

$reItems = $recentRepo->getRecentProductsForUser($userId, 8);
assertTest("Viewing an existing product bumps it to the top without duplicate entries", 
    count($reItems) === 3 && (int) $reItems[0]->id === $p1
);

// Test exclusion parameter (e.g. current product page)
$excluded = $recentRepo->getRecentProductsForUser($userId, 8, $p1);
assertTest("Exclude parameter correctly filters out the specified product ID", 
    count($excluded) === 2 &&
    !in_array($p1, array_map(fn($item) => (int) $item->id, $excluded), true)
);

// Test limit parameter (PRD Section 54: Maximum 8 products)
for ($i = 0; $i < min(8, count($products)); $i++) {
    $recentRepo->recordView($userId, (int) $products[$i]->id);
}
$limited = $recentRepo->getRecentProductsForUser($userId, 5);
assertTest("Query limit parameter is strictly enforced", count($limited) === 5);

// Remove single product
$recentRepo->removeProductForUser($userId, $p2);
$afterRemove = $recentRepo->getRecentProductIdsForUser($userId, 10);
assertTest("removeProductForUser deletes individual entry", !in_array($p2, $afterRemove, true));

// Clear history
$recentRepo->clearForUser($userId);
assertTest("clearForUser deletes all viewed history for user", 
    count($recentRepo->getRecentProductsForUser($userId, 10)) === 0
);

// ----------------------------------------------------
// 2. Guest-to-User Synchronization
// ----------------------------------------------------
echo "\n--- Group 2: Guest-to-User History Sync ---\n";

$guestProductIds = [$p1, $p2, $p4];
$recentRepo->syncFromGuest($userId, $guestProductIds);

$syncedIds = $recentRepo->getRecentProductIdsForUser($userId, 10);
assertTest("syncFromGuest records all guest product IDs into user DB", 
    in_array($p1, $syncedIds, true) &&
    in_array($p2, $syncedIds, true) &&
    in_array($p4, $syncedIds, true)
);

// ----------------------------------------------------
// 3. HTTP Controller & View Rendering
// ----------------------------------------------------
echo "\n--- Group 3: Controller & Page Rendering ---\n";

Session::set('user_id', $userId);

// GET /recently-viewed
$reqPage = makeTestRequest('GET', '/recently-viewed');
$respPage = $router->dispatch($reqPage);

assertTest("GET /recently-viewed returns HTTP 200", 
    $respPage->getStatusCode() === 200
);

$html = $respPage->getContent();

assertTest("Page contains heading 'Recently Viewed'", 
    strpos($html, 'Recently Viewed') !== false
);

assertTest("Page renders Breadcrumbs (Home > Recently Viewed)", 
    strpos($html, 'breadcrumb-nav') !== false &&
    strpos($html, 'Recently Viewed') !== false
);

assertTest("Page renders product grid with product cards", 
    strpos($html, 'id="recently-viewed-main-grid"') !== false &&
    strpos($html, 'class="product-card"') !== false
);

assertTest("Page contains 'Clear History' button", 
    strpos($html, 'Clear History') !== false
);

assertTest("Page renders 'Recommended For You' curated hardware section", 
    strpos($html, 'Recommended For You') !== false
);

// Test Empty State Rendering
$recentRepo->clearForUser($userId);
$reqEmpty = makeTestRequest('GET', '/recently-viewed');
$respEmpty = $router->dispatch($reqEmpty);
$htmlEmpty = $respEmpty->getContent();

assertTest("Empty recently viewed page renders empty state", 
    strpos($htmlEmpty, 'No recently viewed products') !== false &&
    strpos($htmlEmpty, 'Explore Flagship Hardware') !== false
);

// ----------------------------------------------------
// 4. JSON Endpoints & Interactive APIs
// ----------------------------------------------------
echo "\n--- Group 4: JSON Endpoints & AJAX APIs ---\n";

// POST /api/recently-viewed/record
$recordReq = makeTestRequest('POST', '/api/recently-viewed/record', [], [
    'product_id' => $p1,
], ['Accept' => 'application/json', 'Content-Type' => 'application/json']);

$recordResp = $router->dispatch($recordReq);
assertTest("POST /api/recently-viewed/record returns HTTP 200 JSON", 
    $recordResp->getStatusCode() === 200
);

$recordData = json_decode($recordResp->getContent(), true);
assertTest("Record response confirms recorded_in_db is true for logged-in user", 
    $recordData['success'] === true && $recordData['recorded_in_db'] === true
);

// Invalid product ID rejected
$invalidReq = makeTestRequest('POST', '/api/recently-viewed/record', [], [
    'product_id' => -99,
], ['Accept' => 'application/json', 'Content-Type' => 'application/json']);
$invalidResp = $router->dispatch($invalidReq);
assertTest("Invalid product ID returns HTTP 400 error", 
    $invalidResp->getStatusCode() === 400
);

// GET /api/recently-viewed (Logged-in user)
$itemsReq = makeTestRequest('GET', '/api/recently-viewed', [], [], ['Accept' => 'application/json']);
$itemsResp = $router->dispatch($itemsReq);
$itemsData = json_decode($itemsResp->getContent(), true);
assertTest("GET /api/recently-viewed returns items array", 
    $itemsResp->getStatusCode() === 200 &&
    $itemsData['success'] === true &&
    $itemsData['count'] >= 1
);

// GET /api/recently-viewed (Guest with IDs query)
Session::set('user_id', null); // Switch to guest
$guestApiReq = makeTestRequest('GET', "/api/recently-viewed?ids={$p1},{$p2},{$p3}", [], [], ['Accept' => 'application/json']);
$guestApiResp = $router->dispatch($guestApiReq);
$guestApiData = json_decode($guestApiResp->getContent(), true);
assertTest("GET /api/recently-viewed?ids=... resolves guest product objects", 
    $guestApiResp->getStatusCode() === 200 &&
    $guestApiData['count'] === 3 &&
    isset($guestApiData['items'][0]['name'])
);

// POST /api/recently-viewed/sync
Session::set('user_id', $userId);
$syncReq = makeTestRequest('POST', '/api/recently-viewed/sync', [], [
    'product_ids' => [$p2, $p3, $p5],
], ['Accept' => 'application/json', 'Content-Type' => 'application/json']);
$syncResp = $router->dispatch($syncReq);
$syncData = json_decode($syncResp->getContent(), true);
assertTest("POST /api/recently-viewed/sync syncs product array", 
    $syncResp->getStatusCode() === 200 && $syncData['success'] === true
);

// POST /recently-viewed/clear via API
$clearApiReq = makeTestRequest('POST', '/api/recently-viewed/clear', [], [], ['Accept' => 'application/json']);
$clearApiResp = $router->dispatch($clearApiReq);
$clearApiData = json_decode($clearApiResp->getContent(), true);
assertTest("POST /api/recently-viewed/clear wipes user history", 
    $clearApiResp->getStatusCode() === 200 &&
    $clearApiData['success'] === true &&
    count($recentRepo->getRecentProductsForUser($userId, 10)) === 0
);

// ----------------------------------------------------
// 5. Product Details Integration
// ----------------------------------------------------
echo "\n--- Group 5: Product Details Page Integration ---\n";

// Logged-in customer visits Product 1
Session::set('user_id', $userId);
$prodSlug = $products[0]->slug;

// Pre-seed product 2 in history
$recentRepo->recordView($userId, $p2);

// Visit product 1 details page
$detailReq = makeTestRequest('GET', "/products/{$prodSlug}");
$detailResp = $router->dispatch($detailReq);
$detailHtml = $detailResp->getContent();

assertTest("Viewing product details automatically records product in user history", 
    in_array($p1, $recentRepo->getRecentProductIdsForUser($userId, 10), true)
);

assertTest("Product details page renders #recently-viewed-section container", 
    strpos($detailHtml, 'id="recently-viewed-section"') !== false &&
    strpos($detailHtml, 'id="recently-viewed-grid"') !== false
);

assertTest("Product details page includes #btn-clear-recently-viewed action", 
    strpos($detailHtml, 'id="btn-clear-recently-viewed"') !== false
);

// Clean up test user's history
$recentRepo->clearForUser($userId);

// ----------------------------------------------------
// Final Summary
// ----------------------------------------------------
echo "\n======================================================\n";
echo " STEP 20 RESULTS: {$passed} / {$total} TESTS PASSED (" . round(($passed / $total) * 100) . "%)\n";
echo "======================================================\n";

if ($passed === $total) {
    echo ">>> ALL STEP 20 RECENTLY VIEWED TESTS PASSED CLEANLY! <<<\n";
    exit(0);
} else {
    echo ">>> SOME STEP 20 TESTS FAILED! <<<\n";
    exit(1);
}
