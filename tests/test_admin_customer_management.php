<?php

declare(strict_types=1);

/**
 * Test Suite: Phase 10 — Step 33: Admin Customer Management
 * Verification of PRD Section 92 (Customer Admin) and Worklog Page 20 (Step 33 — Admin Customers).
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
\App\Core\Session::start();

$router = \App\Core\Router::getInstance();
require ROOT_PATH . '/routes/web.php';

use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Security\Csrf;
use App\Core\Security\Hash;
use App\Core\Session;
use App\Repositories\AddressRepository;
use App\Repositories\OrderRepository;
use App\Repositories\ReviewRepository;
use App\Repositories\UserRepository;
use App\Repositories\WishlistRepository;
use App\Services\AuthService;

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
echo " STEP 33 VERIFICATION: ADMIN CUSTOMER MANAGEMENT      \n";
echo "======================================================\n\n";

$userRepo = new UserRepository($db);
$orderRepo = new OrderRepository($db);
$reviewRepo = new ReviewRepository($db);
$wishlistRepo = new WishlistRepository($db);
$addressRepo = new AddressRepository($db);

// --------------------------------------------------------------------------
// TEST 1: Authentication & Access Protection (PRD Section 92)
// --------------------------------------------------------------------------
echo "--- Group 1: Authentication & Protection (PRD Section 92) ---\n";
Session::destroy();
Session::start();

$unauthReq = makeTestRequest('GET', '/admin/customers');
$unauthRes = $router->dispatch($unauthReq);
assertCondition(
    $unauthRes->getStatusCode() === 302 && $unauthRes->getHeader('Location') === '/admin/login',
    'Unauthenticated GET /admin/customers redirects to /admin/login'
);
assertCondition(
    Session::get('admin_intended_url') === '/admin/customers',
    'Admin intended URL saved in session'
);

$unauthShowReq = makeTestRequest('GET', '/admin/customers/1');
$unauthShowRes = $router->dispatch($unauthShowReq);
assertCondition(
    $unauthShowRes->getStatusCode() === 302 && $unauthShowRes->getHeader('Location') === '/admin/login',
    'Unauthenticated GET /admin/customers/{id} redirects to /admin/login'
);

// Customer session cannot access admin customers
Session::destroy();
Session::start();
Session::set('user_id', 9999);
Session::set('user_role', 'customer');

$custReq = makeTestRequest('GET', '/admin/customers');
$custRes = $router->dispatch($custReq);
assertCondition(
    $custRes->getStatusCode() === 302 && $custRes->getHeader('Location') === '/admin/login',
    'Customer session denied access to /admin/customers (redirects to /admin/login)'
);

// --------------------------------------------------------------------------
// SETUP ADMIN SESSION & FIXTURES
// --------------------------------------------------------------------------
$adminUser = $db->query("SELECT * FROM `admins` LIMIT 1")->fetch(PDO::FETCH_ASSOC);
if (!$adminUser) {
    $db->exec("
        INSERT INTO `admins` (`name`, `email`, `password`, `role`, `status`, `created_at`)
        VALUES ('Super Admin', 'admin@techstore.test', '" . Hash::make('AdminSecret123!') . "', 'superadmin', 'active', NOW())
    ");
    $adminUser = $db->query("SELECT * FROM `admins` LIMIT 1")->fetch(PDO::FETCH_ASSOC);
}
$adminId = (int) $adminUser['id'];
$adminName = (string) $adminUser['name'];

$loginAsAdmin = function () use ($adminId, $adminName, $adminUser) {
    Session::destroy();
    Session::start();
    Session::set('admin_id', $adminId);
    Session::set('admin_name', $adminName);
    Session::set('admin_role', $adminUser['role'] ?? 'superadmin');
    Session::set('csrf_token', Csrf::token());
};

// Create Test Customer 1: Active, with orders, reviews, wishlist, addresses
$cust1Email = 'test_cust1_' . uniqid() . '@example.com';
$cust1Phone = '01711' . mt_rand(100000, 999999);
$cust1Name = 'Farhan Ahmed ' . mt_rand(100, 999);

$c1Id = (int) $userRepo->create([
    'name' => $cust1Name,
    'email' => $cust1Email,
    'password' => Hash::make('CustomerPass123!'),
    'phone' => $cust1Phone,
    'status' => 'active',
]);

// Create Test Customer 2: Banned, 0 orders
$cust2Email = 'test_cust2_' . uniqid() . '@example.com';
$cust2Phone = '01822' . mt_rand(100000, 999999);
$cust2Name = 'Suspended User ' . mt_rand(100, 999);

$c2Id = (int) $userRepo->create([
    'name' => $cust2Name,
    'email' => $cust2Email,
    'password' => Hash::make('CustomerPass123!'),
    'phone' => $cust2Phone,
    'status' => 'banned',
]);

// Product for order/review/wishlist
$prod = $db->query("SELECT id, name, sku, price, stock FROM `products` WHERE `status` = 'published' LIMIT 1")->fetch(PDO::FETCH_ASSOC);
$prodId = (int) $prod['id'];
$prodName = (string) $prod['name'];
$prodSku = (string) $prod['sku'];
$prodPrice = (float) $prod['price'];

// Connect Data 1: Order for Customer 1
$ordNum = 'ORD-CUST-' . mt_rand(10000, 99999);
$db->prepare("
    INSERT INTO `orders` (
        `order_number`, `user_id`, `customer_name`, `customer_email`, `customer_phone`,
        `shipping_address`, `shipping_district`, `shipping_area`, `subtotal`, `shipping_cost`,
        `discount_amount`, `total_amount`, `payment_method`, `payment_status`, `order_status`,
        `placed_at`, `created_at`
    ) VALUES (
        :num, :uid, :name, :email, :phone,
        'House 44, Road 11, Dhanmondi', 'Dhaka', 'Dhanmondi', :subtotal, 60.00,
        0.00, :total, 'zinipay', 'completed', 'delivered',
        DATE_ADD(NOW(), INTERVAL 1 HOUR), NOW()
    )
")->execute([
    'num' => $ordNum,
    'uid' => $c1Id,
    'name' => $cust1Name,
    'email' => $cust1Email,
    'phone' => $cust1Phone,
    'subtotal' => $prodPrice,
    'total' => $prodPrice + 60.00,
]);
$ordId = (int) $db->lastInsertId();

$db->prepare("
    INSERT INTO `order_items` (`order_id`, `product_id`, `product_name`, `sku`, `price`, `quantity`, `subtotal`, `created_at`)
    VALUES (:oid, :pid, :name, :sku, :price, 1, :subtotal, NOW())
")->execute([
    'oid' => $ordId,
    'pid' => $prodId,
    'name' => $prodName,
    'sku' => $prodSku,
    'price' => $prodPrice,
    'subtotal' => $prodPrice,
]);

// Connect Data 2: Review for Customer 1
$reviewComment = 'Excellent quality and fast delivery! Very pleased with the sound clarity.';
$db->prepare("
    INSERT INTO `reviews` (
        `product_id`, `user_id`, `customer_name`, `rating`, `title`, `comment`,
        `is_verified_purchase`, `status`, `created_at`
    ) VALUES (
        :pid, :uid, :cname, 5, 'Outstanding Product', :comment,
        1, 'approved', NOW()
    )
")->execute([
    'pid' => $prodId,
    'uid' => $c1Id,
    'cname' => $cust1Name,
    'comment' => $reviewComment,
]);
$revId = (int) $db->lastInsertId();

// Connect Data 3: Wishlist for Customer 1
$wishlistId = $wishlistRepo->getOrCreateWishlist($c1Id, null);
$db->prepare("
    INSERT INTO `wishlist_items` (`wishlist_id`, `product_id`, `created_at`)
    VALUES (:wid, :pid, NOW())
")->execute([
    'wid' => $wishlistId,
    'pid' => $prodId,
]);

// Connect Data 4: Address for Customer 1
$db->prepare("
    INSERT INTO `customer_addresses` (
        `user_id`, `name`, `phone`, `division`, `district`, `area`, `address`, `type`, `is_default`, `created_at`
    ) VALUES (
        :uid, :name, :phone, 'Dhaka', 'Dhaka', 'Dhanmondi', 'House 44, Road 11', 'home', 1, NOW()
    )
")->execute([
    'uid' => $c1Id,
    'name' => $cust1Name,
    'phone' => $cust1Phone,
]);
$addrId = (int) $db->lastInsertId();

// --------------------------------------------------------------------------
// TEST 2: Admin Customers Listing & KPIs (PRD Section 92)
// --------------------------------------------------------------------------
echo "\n--- Group 2: Admin Customers Listing & KPIs (PRD Section 92) ---\n";
$loginAsAdmin();

$indexReq = makeTestRequest('GET', '/admin/customers');
$indexRes = $router->dispatch($indexReq);

assertCondition($indexRes->getStatusCode() === 200, 'Authenticated GET /admin/customers returns HTTP 200');
assertCondition(
    str_contains($indexRes->getContent(), 'Customers Management'),
    'Customers listing contains main page heading "Customers Management"'
);
assertCondition(
    str_contains($indexRes->getContent(), 'Total Customers'),
    'Customers listing renders Total Customers KPI card'
);
assertCondition(
    str_contains($indexRes->getContent(), 'Customer Lifetime Value'),
    'Customers listing renders Customer Lifetime Value KPI card'
);
assertCondition(
    str_contains($indexRes->getContent(), $cust1Name),
    'Customer 1 name rendered in customers table'
);
assertCondition(
    str_contains($indexRes->getContent(), $cust1Email),
    'Customer 1 email rendered in customers table'
);

// --------------------------------------------------------------------------
// TEST 3: Search & Filters (PRD Section 92 & Worklog Step 33)
// --------------------------------------------------------------------------
echo "\n--- Group 3: Search & Filters (PRD Section 92) ---\n";

// Search by Customer Name
$searchNameReq = makeTestRequest('GET', '/admin/customers', ['search' => $cust1Name]);
$searchNameRes = $router->dispatch($searchNameReq);
assertCondition(
    str_contains($searchNameRes->getContent(), $cust1Name) && !str_contains($searchNameRes->getContent(), $cust2Name),
    "Search by customer name isolates Customer 1 ({$cust1Name})"
);

// Search by Customer Email
$searchEmailReq = makeTestRequest('GET', '/admin/customers', ['search' => $cust1Email]);
$searchEmailRes = $router->dispatch($searchEmailReq);
assertCondition(
    str_contains($searchEmailRes->getContent(), $cust1Email) && !str_contains($searchEmailRes->getContent(), $cust2Email),
    'Search by customer email correctly isolates customer'
);

// Search by Customer Phone
$searchPhoneReq = makeTestRequest('GET', '/admin/customers', ['search' => $cust1Phone]);
$searchPhoneRes = $router->dispatch($searchPhoneReq);
assertCondition(
    str_contains($searchPhoneRes->getContent(), $cust1Phone),
    'Search by customer phone returns matching customer'
);

// Filter by Status: active
$filterActiveReq = makeTestRequest('GET', '/admin/customers', ['status' => 'active', 'search' => 'test_cust']);
$filterActiveRes = $router->dispatch($filterActiveReq);
assertCondition(
    str_contains($filterActiveRes->getContent(), $cust1Email) && !str_contains($filterActiveRes->getContent(), $cust2Email),
    'Filter by status=active includes Customer 1 and excludes banned Customer 2'
);

// Filter by Status: banned
$filterBannedReq = makeTestRequest('GET', '/admin/customers', ['status' => 'banned', 'search' => 'test_cust']);
$filterBannedRes = $router->dispatch($filterBannedReq);
assertCondition(
    str_contains($filterBannedRes->getContent(), $cust2Email) && !str_contains($filterBannedRes->getContent(), $cust1Email),
    'Filter by status=banned includes Customer 2 and excludes active Customer 1'
);

// Sort by orders_desc
$sortOrdersReq = makeTestRequest('GET', '/admin/customers', ['sort' => 'orders_desc', 'search' => 'test_cust']);
$sortOrdersRes = $router->dispatch($sortOrdersReq);
assertCondition(
    strpos($sortOrdersRes->getContent(), $cust1Name) < strpos($sortOrdersRes->getContent(), $cust2Name),
    'Sort by orders_desc ranks customer with orders ahead of customer with 0 orders'
);

// --------------------------------------------------------------------------
// TEST 4: Customer Profile Inspection & Metrics (PRD Section 92)
// --------------------------------------------------------------------------
echo "\n--- Group 4: Customer Profile Inspection & Lifetime Metrics ---\n";
$loginAsAdmin();

$showReq = makeTestRequest('GET', "/admin/customers/{$c1Id}");
$showRes = $router->dispatch($showReq);

assertCondition($showRes->getStatusCode() === 200, "Authenticated GET /admin/customers/{$c1Id} returns HTTP 200");
assertCondition(
    str_contains($showRes->getContent(), $cust1Name),
    'Customer profile displays customer full name'
);
assertCondition(
    str_contains($showRes->getContent(), $cust1Email),
    'Customer profile displays customer email'
);
assertCondition(
    str_contains($showRes->getContent(), $cust1Phone),
    'Customer profile displays customer phone'
);
assertCondition(
    str_contains($showRes->getContent(), 'Total Orders'),
    'Customer profile displays Total Orders KPI'
);
assertCondition(
    str_contains($showRes->getContent(), 'Lifetime Spend'),
    'Customer profile displays Lifetime Spend KPI'
);

// Non-existent customer redirect
$nonExistReq = makeTestRequest('GET', '/admin/customers/999999');
$nonExistRes = $router->dispatch($nonExistReq);
assertCondition(
    $nonExistRes->getStatusCode() === 302 && $nonExistRes->getHeader('Location') === '/admin/customers',
    'Non-existent customer ID redirects to /admin/customers'
);
assertCondition(
    str_contains((string) Session::getFlash('error'), 'could not be found'),
    'Non-existent customer ID flashes error message'
);

// --------------------------------------------------------------------------
// TEST 5: Connected Customer Data Tabs (Worklog Step 33 & PRD Section 92)
// --------------------------------------------------------------------------
echo "\n--- Group 5: Connected Customer Data Tabs (Orders, Reviews, Wishlist, Addresses) ---\n";
$loginAsAdmin();

// 1. Orders Tab
$tabOrdersReq = makeTestRequest('GET', "/admin/customers/{$c1Id}", ['tab' => 'orders']);
$tabOrdersRes = $router->dispatch($tabOrdersReq);
assertCondition(
    str_contains($tabOrdersRes->getContent(), $ordNum),
    "Connected Orders tab renders customer order #{$ordNum}"
);
assertCondition(
    str_contains($tabOrdersRes->getContent(), 'delivered'),
    'Connected Orders tab renders order status badge'
);

// 2. Reviews Tab
$tabReviewsReq = makeTestRequest('GET', "/admin/customers/{$c1Id}", ['tab' => 'reviews']);
$tabReviewsRes = $router->dispatch($tabReviewsReq);
assertCondition(
    str_contains($tabReviewsRes->getContent(), 'Outstanding Product'),
    'Connected Reviews tab renders review headline'
);
assertCondition(
    str_contains($tabReviewsRes->getContent(), $reviewComment),
    'Connected Reviews tab renders review comment text'
);

// 3. Wishlist Tab
$tabWishReq = makeTestRequest('GET', "/admin/customers/{$c1Id}", ['tab' => 'wishlist']);
$tabWishRes = $router->dispatch($tabWishReq);
assertCondition(
    str_contains($tabWishRes->getContent(), $prodName),
    "Connected Wishlist tab renders saved product {$prodName}"
);
assertCondition(
    str_contains($tabWishRes->getContent(), $prodSku),
    'Connected Wishlist tab renders product SKU'
);

// 4. Addresses Tab
$tabAddrReq = makeTestRequest('GET', "/admin/customers/{$c1Id}", ['tab' => 'addresses']);
$tabAddrRes = $router->dispatch($tabAddrReq);
assertCondition(
    str_contains($tabAddrRes->getContent(), 'House 44, Road 11'),
    'Connected Addresses tab renders saved street address'
);
assertCondition(
    str_contains($tabAddrRes->getContent(), 'Dhanmondi'),
    'Connected Addresses tab renders address area/district'
);
assertCondition(
    str_contains($tabAddrRes->getContent(), 'DEFAULT'),
    'Connected Addresses tab highlights default address badge'
);

// --------------------------------------------------------------------------
// TEST 6: Account Status Management & Storefront Access Control
// --------------------------------------------------------------------------
echo "\n--- Group 6: Account Status Management & Storefront Access Control ---\n";
$loginAsAdmin();

// 1. Admin bans Customer 1
$banReq = makeTestRequest('POST', "/admin/customers/{$c1Id}/status", [
    'csrf_token' => Csrf::token(),
    'status' => 'banned',
]);
$banRes = $router->dispatch($banReq);
assertCondition($banRes->getStatusCode() === 302, 'POST status update to "banned" redirects 302');

// Verify in database
$stCheck = $db->prepare("SELECT `status` FROM `users` WHERE `id` = :id");
$stCheck->execute(['id' => $c1Id]);
assertCondition($stCheck->fetchColumn() === 'banned', 'Database customer status updated to "banned"');

// Verify banned customer cannot login to storefront
$authService = new AuthService();
$loginAttempt = $authService->login($cust1Email, 'CustomerPass123!');
assertCondition(
    !$loginAttempt['success'] && ($loginAttempt['code'] ?? 0) === 403,
    'Storefront login rejected with 403 when customer status is banned'
);
assertCondition(
    str_contains($loginAttempt['message'], 'suspended'),
    'Login rejection message explains account suspension'
);

// 2. Admin restores Customer 1 to active
$restoreReq = makeTestRequest('POST', "/admin/customers/{$c1Id}/status", [
    'csrf_token' => Csrf::token(),
    'status' => 'active',
]);
$restoreRes = $router->dispatch($restoreReq);
assertCondition($restoreRes->getStatusCode() === 302, 'POST status update to "active" redirects 302');

$stCheck->execute(['id' => $c1Id]);
assertCondition($stCheck->fetchColumn() === 'active', 'Database customer status restored to "active"');

// Verify active customer can now log in successfully
$loginSuccess = $authService->login($cust1Email, 'CustomerPass123!');
assertCondition(
    $loginSuccess['success'] === true,
    'Storefront customer login succeeds when status is restored to active'
);

// 3. Rejection of invalid status transition
$invalidStatusReq = makeTestRequest('POST', "/admin/customers/{$c1Id}/status", [
    'csrf_token' => Csrf::token(),
    'status' => 'invalid_super_status',
]);
$router->dispatch($invalidStatusReq);
assertCondition(
    str_contains((string) Session::getFlash('error'), 'Invalid account status'),
    'Rejects invalid status update with error flash message'
);

// --------------------------------------------------------------------------
// TEST 7: Commercial Scope Constraint Check
// --------------------------------------------------------------------------
echo "\n--- Group 7: Commercial Scope Constraint ---\n";
$stmt = $db->query("SELECT COUNT(*) as active_cnt FROM `products` WHERE `status` = 'published'");
$activeCount = (int) $stmt->fetch(PDO::FETCH_ASSOC)['active_cnt'];
assertCondition(
    $activeCount <= 50,
    "Strict 50 active products cap verified: currently {$activeCount} published products in database"
);

// --------------------------------------------------------------------------
// CLEANUP TEST FIXTURES
// --------------------------------------------------------------------------
$db->prepare("DELETE FROM `customer_addresses` WHERE `user_id` IN (?, ?)")->execute([$c1Id, $c2Id]);
$db->prepare("DELETE FROM `wishlist_items` WHERE `wishlist_id` = ?")->execute([$wishlistId]);
$db->prepare("DELETE FROM `wishlists` WHERE `id` = ?")->execute([$wishlistId]);
$db->prepare("DELETE FROM `reviews` WHERE `id` = ?")->execute([$revId]);
$db->prepare("DELETE FROM `order_items` WHERE `order_id` = ?")->execute([$ordId]);
$db->prepare("DELETE FROM `orders` WHERE `id` = ?")->execute([$ordId]);
$db->prepare("DELETE FROM `users` WHERE `id` IN (?, ?)")->execute([$c1Id, $c2Id]);

echo "\n======================================================\n";
echo " STEP 33 TEST RESULTS: {$testsPassed} PASSED, {$testsFailed} FAILED\n";
echo "======================================================\n";

if ($testsFailed > 0) {
    exit(1);
}
exit(0);
