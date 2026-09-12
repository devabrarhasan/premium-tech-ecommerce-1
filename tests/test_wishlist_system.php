<?php

declare(strict_types=1);

/**
 * Step 19 Verification: Wishlist System & Login-Aware State
 * Single Source of Truth: PRD Section 53 & Worklog Step 19
 * 
 * Verifies:
 * - Guest Wishlist storage by session_id
 * - Adding, removing, toggling, and clearing items
 * - Idempotency and count tracking
 * - User Wishlist storage by user_id
 * - Guest-to-User Wishlist migration upon authentication (mergeGuestWishlist)
 * - Wishlist Controller endpoints (index, toggle, add, remove, clear, count, items)
 * - Wishlist page rendering with Apple-level aesthetic, item card/table, prices, and stock badges
 * - Wishlist empty state rendering ("Save products you love and come back later.")
 * - Recommended flagships carousel/grid integration
 * - Product Details page & Product Card wishlist toggle button integration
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
use App\Repositories\WishlistRepository;
use App\Repositories\ProductRepository;
use App\Repositories\UserRepository;
use App\Services\AuthService;

echo "======================================================\n";
echo " STEP 19: WISHLIST SYSTEM VERIFICATION SUITE         \n";
echo "======================================================\n\n";

$db = Database::getConnection();

// Seed catalog to guarantee published products exist
require_once ROOT_PATH . '/database/seeders/CatalogSeeder.php';
$catalogSeeder = new \CatalogSeeder();
$catalogSeeder->run($db);

$wishlistRepo = new WishlistRepository();
$productRepo = new ProductRepository();
$userRepo = new UserRepository();
$authService = new AuthService($userRepo);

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

// Fetch 3 active test products
$products = $productRepo->getAllWithRelations(['status' => 'published'], 5);
if (count($products) < 3) {
    echo "[ERROR] Insufficient products in database to test wishlist.\n";
    exit(1);
}

$prod1 = $products[0];
$prod2 = $products[1];
$prod3 = $products[2];

$pid1 = (int) $prod1->id;
$pid2 = (int) $prod2->id;
$pid3 = (int) $prod3->id;

// ----------------------------------------------------
// 1. Guest Wishlist Operations (Session-Based)
// ----------------------------------------------------
echo "\n--- Group 1: Guest Wishlist Operations ---\n";

$guestSession = 'test_guest_session_' . bin2hex(random_bytes(8));

// Clean any pre-existing test data for this session
$wishlistRepo->clear(null, $guestSession);

assertTest("Guest initial wishlist count is 0", 
    $wishlistRepo->getWishlistCount(null, $guestSession) === 0
);

assertTest("Guest initial isInWishlist returns false",
    !$wishlistRepo->isInWishlist($pid1, null, $guestSession)
);

// Add item to guest wishlist
$added = $wishlistRepo->add($pid1, null, $guestSession);
assertTest("Guest can add product to wishlist", $added);

assertTest("Guest wishlist count increments to 1", 
    $wishlistRepo->getWishlistCount(null, $guestSession) === 1
);

assertTest("Guest isInWishlist returns true for added product", 
    $wishlistRepo->isInWishlist($pid1, null, $guestSession)
);

// Idempotency: adding same product again
$wishlistRepo->add($pid1, null, $guestSession);
assertTest("Adding same product again does not create duplicate (idempotent)", 
    $wishlistRepo->getWishlistCount(null, $guestSession) === 1
);

// Add second product
$wishlistRepo->add($pid2, null, $guestSession);
assertTest("Guest can add second product and count becomes 2", 
    $wishlistRepo->getWishlistCount(null, $guestSession) === 2
);

// Fetch items and verify models and relations
$guestItems = $wishlistRepo->getWishlistItems(null, $guestSession);
assertTest("getWishlistItems returns array of WishlistItem instances", 
    count($guestItems) === 2 && $guestItems[0] instanceof \App\Models\WishlistItem
);

assertTest("WishlistItem contains product name, slug, price, and stock", 
    !empty($guestItems[0]->product_name) &&
    !empty($guestItems[0]->product_slug) &&
    isset($guestItems[0]->product_price) &&
    isset($guestItems[0]->product_stock)
);

// Toggle: remove product 1
$toggleOff = $wishlistRepo->toggle($pid1, null, $guestSession);
assertTest("toggle() on existing item removes it and returns in_wishlist = false", 
    $toggleOff['success'] === true &&
    $toggleOff['in_wishlist'] === false &&
    $toggleOff['count'] === 1
);

// Toggle: re-add product 1
$toggleOn = $wishlistRepo->toggle($pid1, null, $guestSession);
assertTest("toggle() on absent item adds it and returns in_wishlist = true", 
    $toggleOn['success'] === true &&
    $toggleOn['in_wishlist'] === true &&
    $toggleOn['count'] === 2
);

// Remove specific product
$removed = $wishlistRepo->remove($pid2, null, $guestSession);
assertTest("remove() deletes specified product from guest wishlist", 
    $removed && $wishlistRepo->getWishlistCount(null, $guestSession) === 1
);

// Clear guest wishlist
$cleared = $wishlistRepo->clear(null, $guestSession);
assertTest("clear() removes all items from guest wishlist", 
    $cleared && $wishlistRepo->getWishlistCount(null, $guestSession) === 0
);

// ----------------------------------------------------
// 2. Logged-in Customer Wishlist Operations
// ----------------------------------------------------
echo "\n--- Group 2: Customer User Wishlist Operations ---\n";

// Find or create test customer
$testUser = $userRepo->findByEmail('customer_wishlist_test@example.com');
if (!$testUser) {
    $userId = $userRepo->create([
        'name' => 'Wishlist Test User',
        'email' => 'customer_wishlist_test@example.com',
        'password' => password_hash('Secret123!', PASSWORD_BCRYPT),
        'status' => 'active',
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s'),
    ]);
    $testUser = $userRepo->find($userId);
}
$userId = (int) $testUser->id;

// Clean user's wishlist
$wishlistRepo->clear($userId, null);

assertTest("User initial wishlist count is 0", 
    $wishlistRepo->getWishlistCount($userId, null) === 0
);

// Add products for user
$wishlistRepo->add($pid1, $userId, null);
$wishlistRepo->add($pid2, $userId, null);

assertTest("User wishlist holds multiple items", 
    $wishlistRepo->getWishlistCount($userId, null) === 2
);

assertTest("isInWishlist verifies user wishlist contents", 
    $wishlistRepo->isInWishlist($pid1, $userId, null) &&
    $wishlistRepo->isInWishlist($pid2, $userId, null) &&
    !$wishlistRepo->isInWishlist($pid3, $userId, null)
);

// ----------------------------------------------------
// 3. Guest to User Wishlist Migration (mergeGuestWishlist)
// ----------------------------------------------------
echo "\n--- Group 3: Guest-to-User Wishlist Merge ---\n";

$mergeGuestSession = 'merge_guest_' . bin2hex(random_bytes(8));
$wishlistRepo->clear(null, $mergeGuestSession);

// Guest has Product 1 and Product 3
$wishlistRepo->add($pid1, null, $mergeGuestSession);
$wishlistRepo->add($pid3, null, $mergeGuestSession);

// User already has Product 1 and Product 2
// After merge, user should have Product 1, 2, and 3 with NO duplicates
$wishlistRepo->mergeGuestWishlist($mergeGuestSession, $userId);

$mergedItems = $wishlistRepo->getWishlistItems($userId, null);
$mergedIds = array_map(fn($item) => (int) $item->product_id, $mergedItems);
sort($mergedIds);
$expectedIds = [$pid1, $pid2, $pid3];
sort($expectedIds);

assertTest("mergeGuestWishlist correctly migrates and deduplicates items into user account", 
    $mergedIds === $expectedIds && count($mergedItems) === 3
);

assertTest("Guest session wishlist record is cleaned up after merge", 
    $wishlistRepo->getWishlistCount(null, $mergeGuestSession) === 0
);

// Clean up user wishlist for subsequent tests
$wishlistRepo->clear($userId, null);

// ----------------------------------------------------
// 4. HTTP Controller Routing & Page Rendering
// ----------------------------------------------------
echo "\n--- Group 4: Controller & View Rendering ---\n";

// Set active session for controller
Session::set('user_id', null);
Session::set('guest_session_id', $guestSession);

// Add product to session for rendering
$wishlistRepo->add($pid1, null, $guestSession);
$wishlistRepo->add($pid2, null, $guestSession);

// Dispatch GET /wishlist
$reqWishlist = makeTestRequest('GET', '/wishlist');
$respWishlist = $router->dispatch($reqWishlist);

assertTest("GET /wishlist returns HTTP 200", 
    $respWishlist->getStatusCode() === 200
);

$html = $respWishlist->getContent();

assertTest("Wishlist page contains heading 'Your Wishlist'", 
    strpos($html, 'Your Wishlist') !== false
);

assertTest("Wishlist page renders Breadcrumbs (Home > Wishlist)", 
    strpos($html, 'breadcrumb-nav') !== false &&
    strpos($html, 'Wishlist') !== false
);

assertTest("Wishlist items table (#wishlist-table) is present", 
    strpos($html, 'id="wishlist-table"') !== false &&
    strpos($html, 'class="wishlist-row"') !== false
);

assertTest("Wishlist displays product name, pricing, and stock status", 
    strpos($html, $prod1->name) !== false &&
    strpos($html, 'In Stock') !== false
);

assertTest("Wishlist has Add to Cart and Remove buttons for each item", 
    strpos($html, 'btn-wishlist-cart') !== false &&
    strpos($html, 'btn-remove-wishlist') !== false
);

assertTest("Wishlist page renders 'Recommended For You' curated section", 
    strpos($html, 'Recommended For You') !== false &&
    strpos($html, 'recommended-grid') !== false
);

// Test Empty State Rendering
$wishlistRepo->clear(null, $guestSession);
$reqEmpty = makeTestRequest('GET', '/wishlist');
$respEmpty = $router->dispatch($reqEmpty);
$htmlEmpty = $respEmpty->getContent();

assertTest("Empty wishlist displays PRD Section 53 copy: 'Save products you love and come back later.'", 
    strpos($htmlEmpty, 'Save products you love and come back later.') !== false
);

assertTest("Empty wishlist features CTA button to explore hardware catalog", 
    strpos($htmlEmpty, 'Explore Flagship Hardware') !== false &&
    strpos($htmlEmpty, '/shop') !== false
);

// ----------------------------------------------------
// 5. JSON APIs & Interactive Endpoints
// ----------------------------------------------------
echo "\n--- Group 5: JSON Endpoints & AJAX APIs ---\n";

// POST /wishlist/toggle (JSON)
$toggleReq = makeTestRequest('POST', '/wishlist/toggle', [], [
    'product_id' => $pid1,
], ['Accept' => 'application/json', 'Content-Type' => 'application/json']);

$toggleResp = $router->dispatch($toggleReq);
assertTest("POST /wishlist/toggle returns HTTP 200 JSON", 
    $toggleResp->getStatusCode() === 200
);

$toggleData = json_decode($toggleResp->getContent(), true);
assertTest("POST /wishlist/toggle returns in_wishlist and count", 
    isset($toggleData['in_wishlist']) &&
    isset($toggleData['count']) &&
    $toggleData['in_wishlist'] === true &&
    $toggleData['count'] === 1
);

// GET /wishlist/count
$countReq = makeTestRequest('GET', '/wishlist/count', [], [], ['Accept' => 'application/json']);
$countResp = $router->dispatch($countReq);
$countData = json_decode($countResp->getContent(), true);
assertTest("GET /wishlist/count returns valid count JSON", 
    $countResp->getStatusCode() === 200 &&
    isset($countData['count']) &&
    $countData['count'] === 1
);

// GET /api/wishlist
$itemsReq = makeTestRequest('GET', '/api/wishlist', [], [], ['Accept' => 'application/json']);
$itemsResp = $router->dispatch($itemsReq);
$itemsData = json_decode($itemsResp->getContent(), true);
assertTest("GET /api/wishlist returns items array with product metadata", 
    $itemsResp->getStatusCode() === 200 &&
    is_array($itemsData['items']) &&
    count($itemsData['items']) === 1 &&
    (int) $itemsData['items'][0]['product_id'] === $pid1
);

// POST /wishlist/remove/{id}
$removeReq = makeTestRequest('POST', "/wishlist/remove/{$pid1}", [], [], ['Accept' => 'application/json']);
$removeResp = $router->dispatch($removeReq);
$removeData = json_decode($removeResp->getContent(), true);
assertTest("POST /wishlist/remove/{id} removes product via JSON", 
    $removeResp->getStatusCode() === 200 &&
    $removeData['in_wishlist'] === false &&
    $removeData['count'] === 0
);

// POST /wishlist/clear
$wishlistRepo->add($pid1, null, $guestSession);
$wishlistRepo->add($pid2, null, $guestSession);
$clearReq = makeTestRequest('POST', '/wishlist/clear', [], [], ['Accept' => 'application/json']);
$clearResp = $router->dispatch($clearReq);
$clearData = json_decode($clearResp->getContent(), true);
assertTest("POST /wishlist/clear wipes wishlist via JSON", 
    $clearResp->getStatusCode() === 200 &&
    $clearData['count'] === 0 &&
    $wishlistRepo->getWishlistCount(null, $guestSession) === 0
);

// ----------------------------------------------------
// 6. Product Details & Header Integration
// ----------------------------------------------------
echo "\n--- Group 6: Product Details & Header Integration ---\n";

// Add product 1 to wishlist and view its product details page
$wishlistRepo->add($pid1, null, $guestSession);
$detailsReq = makeTestRequest('GET', "/products/{$prod1->slug}");
$detailsResp = $router->dispatch($detailsReq);
$detailsHtml = $detailsResp->getContent();

assertTest("Product details page renders interactive #btn-wishlist-toggle with data-product-id", 
    strpos($detailsHtml, 'id="btn-wishlist-toggle"') !== false &&
    strpos($detailsHtml, "data-product-id=\"{$pid1}\"") !== false
);

assertTest("Product details page reflects active wishlist state if already in wishlist", 
    strpos($detailsHtml, 'class="action-btn-circle btn-wishlist-toggle active"') !== false ||
    strpos($detailsHtml, 'btn-wishlist-toggle active') !== false
);

// Clean up
$wishlistRepo->clear(null, $guestSession);

// ----------------------------------------------------
// Final Summary
// ----------------------------------------------------
echo "\n======================================================\n";
echo " STEP 19 RESULTS: {$passed} / {$total} TESTS PASSED (" . round(($passed / $total) * 100) . "%)\n";
echo "======================================================\n";

if ($passed === $total) {
    echo ">>> ALL STEP 19 WISHLIST TESTS PASSED CLEANLY! <<<\n";
    exit(0);
} else {
    echo ">>> SOME STEP 19 TESTS FAILED! <<<\n";
    exit(1);
}
