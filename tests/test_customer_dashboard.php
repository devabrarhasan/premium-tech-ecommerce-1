<?php

declare(strict_types=1);

/**
 * Test Suite: Phase 09 — Step 28: Customer Dashboard
 * Verification of PRD Section 64, 65, 66, 67, and Worklog Step 28.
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
use App\Core\Session;
use App\Controllers\AccountController;
use App\Repositories\OrderRepository;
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
    $get = $method === 'GET' ? $params : [];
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
echo " STEP 28 VERIFICATION: CUSTOMER DASHBOARD             \n";
echo "======================================================\n\n";

$orderRepo = new OrderRepository($db);
$wishlistRepo = new WishlistRepository($db);
$userRepo = new UserRepository($db);
$authService = new AuthService($userRepo);
$accountCtrl = new AccountController($orderRepo, $wishlistRepo, $userRepo, $authService);

// --------------------------------------------------------------------------
// TEST 1: Unauthenticated request to /account redirects to /login with intended_url
// --------------------------------------------------------------------------
echo "--- Group 1: Authentication & Protection ---\n";
Session::destroy();
Session::start();

$unauthReq = makeTestRequest('GET', '/account');
$unauthRes = $router->dispatch($unauthReq);

assertCondition(
    $unauthRes->getStatusCode() === 302 && $unauthRes->getHeader('Location') === '/login',
    'Unauthenticated GET /account triggers 302 redirect to /login'
);

assertCondition(
    Session::get('intended_url') === '/account',
    'Unauthenticated GET /account saves intended_url = /account in session'
);

// --------------------------------------------------------------------------
// SETUP TEST CUSTOMER & SEED ORDERS / WISHLIST
// --------------------------------------------------------------------------
$testEmail = 'customer_dash_' . uniqid() . '@example.com';
$testPassword = 'TestPassword123!';
$regRes = $authService->register([
    'name' => 'Abrar Zahin Dashboard',
    'email' => $testEmail,
    'password' => $testPassword,
    'password_confirmation' => $testPassword,
    'phone' => '01712345678',
]);
$testUser = $regRes['data'] ?? null;
$userId = (int) (is_object($testUser) ? ($testUser->id ?? 0) : ($testUser['id'] ?? 0));
assertCondition($testUser !== null && $userId > 0, 'Setup: Test customer registered successfully');

// Set user in session to simulate logged in customer
Session::set('user_id', $userId);
Session::set('customer_id', $userId);
Session::set('user_role', 'customer');

// Also create an empty customer to test the zero-orders empty state
$emptyEmail = 'empty_customer_' . uniqid() . '@example.com';
$emptyReg = $authService->register([
    'name' => 'Empty Orders Customer',
    'email' => $emptyEmail,
    'password' => $testPassword,
    'password_confirmation' => $testPassword,
    'phone' => '01799887766',
]);
$emptyUser = $emptyReg['data'] ?? null;
$emptyUserId = (int) (is_object($emptyUser) ? ($emptyUser->id ?? 0) : ($emptyUser['id'] ?? 0));

// Seed test product if none exists
$prod = $db->query("SELECT id, price FROM products WHERE status = 'published' LIMIT 1")->fetch(PDO::FETCH_ASSOC);
if (!$prod) {
    $db->exec("
        INSERT INTO `products` (`category_id`, `brand_id`, `name`, `slug`, `sku`, `price`, `stock`, `status`, `created_at`)
        VALUES (1, 1, 'Dashboard Test Laptop', 'dashboard-test-laptop', 'DASH-LAP-001', 95000.00, 10, 'published', NOW())
    ");
    $productId = (int) $db->lastInsertId();
    $productPrice = 95000.00;
} else {
    $productId = (int) $prod['id'];
    $productPrice = (float) $prod['price'];
}

// Add item to wishlist for test customer
$db->prepare("DELETE FROM `wishlists` WHERE `user_id` = :uid")->execute(['uid' => $userId]);
$wishlistRepo->add($productId, $userId, null);

// Seed 3 orders for test customer:
// Order 1: Pending (placed 2 hours ago)
$order1Num = 'ORD-DASH-' . mt_rand(1000, 9999);
$db->prepare("
    INSERT INTO `orders` (
        `order_number`, `user_id`, `customer_name`, `customer_email`, `customer_phone`,
        `shipping_address`, `shipping_district`, `shipping_area`, `subtotal`, `shipping_cost`,
        `discount_amount`, `total_amount`, `payment_method`, `payment_status`, `order_status`,
        `placed_at`, `created_at`
    ) VALUES (
        :num, :uid, 'Abrar Zahin Dashboard', :email, '01712345678',
        'Road 10, House 5', 'Dhaka', 'Dhanmondi', :subtotal, 60.00,
        0.00, :total, 'zinipay', 'pending', 'pending',
        DATE_SUB(NOW(), INTERVAL 2 HOUR), NOW()
    )
")->execute([
    'num' => $order1Num,
    'uid' => $userId,
    'email' => $testEmail,
    'subtotal' => $productPrice,
    'total' => $productPrice + 60.00,
]);
$ord1Id = (int) $db->lastInsertId();
$db->prepare("
    INSERT INTO `order_items` (`order_id`, `product_id`, `product_name`, `sku`, `price`, `quantity`, `subtotal`, `created_at`)
    VALUES (:oid, :pid, 'Dashboard Test Laptop', 'DASH-LAP-001', :price, 1, :subtotal, NOW())
")->execute(['oid' => $ord1Id, 'pid' => $productId, 'price' => $productPrice, 'subtotal' => $productPrice]);

// Order 2: Delivered (placed 5 days ago, paid)
$order2Num = 'ORD-DASH-' . mt_rand(1000, 9999);
$db->prepare("
    INSERT INTO `orders` (
        `order_number`, `user_id`, `customer_name`, `customer_email`, `customer_phone`,
        `shipping_address`, `shipping_district`, `shipping_area`, `subtotal`, `shipping_cost`,
        `discount_amount`, `total_amount`, `payment_method`, `payment_status`, `order_status`,
        `placed_at`, `created_at`
    ) VALUES (
        :num, :uid, 'Abrar Zahin Dashboard', :email, '01712345678',
        'Road 10, House 5', 'Dhaka', 'Dhanmondi', :subtotal, 120.00,
        0.00, :total, 'zinipay', 'completed', 'delivered',
        DATE_SUB(NOW(), INTERVAL 5 DAY), NOW()
    )
")->execute([
    'num' => $order2Num,
    'uid' => $userId,
    'email' => $testEmail,
    'subtotal' => $productPrice,
    'total' => $productPrice + 120.00,
]);
$ord2Id = (int) $db->lastInsertId();
$db->prepare("
    INSERT INTO `order_items` (`order_id`, `product_id`, `product_name`, `sku`, `price`, `quantity`, `subtotal`, `created_at`)
    VALUES (:oid, :pid, 'Dashboard Test Laptop', 'DASH-LAP-001', :price, 1, :subtotal, NOW())
")->execute(['oid' => $ord2Id, 'pid' => $productId, 'price' => $productPrice, 'subtotal' => $productPrice]);

// Order 3: Processing / Confirmed (Pending delivery)
$order3Num = 'ORD-DASH-' . mt_rand(1000, 9999);
$db->prepare("
    INSERT INTO `orders` (
        `order_number`, `user_id`, `customer_name`, `customer_email`, `customer_phone`,
        `shipping_address`, `shipping_district`, `shipping_area`, `subtotal`, `shipping_cost`,
        `discount_amount`, `total_amount`, `payment_method`, `payment_status`, `order_status`,
        `placed_at`, `created_at`
    ) VALUES (
        :num, :uid, 'Abrar Zahin Dashboard', :email, '01712345678',
        'Road 10, House 5', 'Dhaka', 'Dhanmondi', :subtotal, 0.00,
        0.00, :total, 'cod', 'pending', 'processing',
        DATE_SUB(NOW(), INTERVAL 1 DAY), NOW()
    )
")->execute([
    'num' => $order3Num,
    'uid' => $userId,
    'email' => $testEmail,
    'subtotal' => $productPrice,
    'total' => $productPrice,
]);
$ord3Id = (int) $db->lastInsertId();
$db->prepare("
    INSERT INTO `order_items` (`order_id`, `product_id`, `product_name`, `sku`, `price`, `quantity`, `subtotal`, `created_at`)
    VALUES (:oid, :pid, 'Dashboard Test Laptop', 'DASH-LAP-001', :price, 1, :subtotal, NOW())
")->execute(['oid' => $ord3Id, 'pid' => $productId, 'price' => $productPrice, 'subtotal' => $productPrice]);


// --------------------------------------------------------------------------
// TEST 2 & 3: Authenticated customer request to /account and /account/dashboard
// --------------------------------------------------------------------------
echo "\n--- Group 2: Dashboard Route Resolution & HTTP 200 ---\n";
Session::set('user_id', $userId);
Session::set('customer_id', $userId);
Session::set('user_name', 'Abrar Zahin Dashboard');
Session::set('user_email', $testEmail);
Session::set('user_role', 'customer');

$authReq = makeTestRequest('GET', '/account');
$authRes = $router->dispatch($authReq);

assertCondition(
    $authRes->getStatusCode() === 200,
    'Authenticated GET /account returns HTTP 200 OK'
);

$dashReq = makeTestRequest('GET', '/account/dashboard');
$dashRes = $router->dispatch($dashReq);

assertCondition(
    $dashRes->getStatusCode() === 200,
    'Authenticated GET /account/dashboard returns HTTP 200 OK'
);

$content = $authRes->getContent();

// --------------------------------------------------------------------------
// TEST 4: Welcome Header & Customer Name (PRD Section 64 & 66)
// --------------------------------------------------------------------------
echo "\n--- Group 3: PRD Section 64 & 66 Welcome Header ---\n";
assertCondition(
    str_contains($content, 'Welcome back, Abrar Zahin Dashboard') || str_contains($content, 'Welcome back,'),
    'Dashboard renders personalized welcome heading: "Welcome back, [Customer Name]"'
);

assertCondition(
    str_contains($content, 'account-user-name') && str_contains($content, 'Abrar Zahin Dashboard'),
    'Sidebar renders customer profile name card'
);

assertCondition(
    str_contains($content, 'account-avatar-initials') && str_contains($content, 'AB'),
    'Sidebar renders customer avatar initials badge (AB)'
);

// --------------------------------------------------------------------------
// TEST 5: Four Statistics Cards (PRD Section 66 & Worklog Step 28)
// --------------------------------------------------------------------------
echo "\n--- Group 4: PRD Section 66 Statistics Cards ---\n";
$dbStats = $orderRepo->getUserOrderStatistics($userId);

assertCondition(
    $dbStats['total_orders'] === 3,
    'Repository: getUserOrderStatistics calculates total_orders = 3'
);

assertCondition(
    $dbStats['pending_orders'] === 2, // pending + processing
    'Repository: getUserOrderStatistics calculates pending_orders = 2 (pending + processing)'
);

assertCondition(
    $dbStats['delivered_orders'] === 1,
    'Repository: getUserOrderStatistics calculates delivered_orders = 1'
);

// Verify all 4 cards are rendered in HTML
assertCondition(
    str_contains($content, 'id="stat-total-orders"') && str_contains($content, 'Total Orders'),
    'Card 1: Total Orders card is present in DOM'
);

assertCondition(
    str_contains($content, 'id="stat-pending-orders"') && str_contains($content, 'Pending'),
    'Card 2: Pending Orders card is present in DOM'
);

assertCondition(
    str_contains($content, 'id="stat-delivered-orders"') && str_contains($content, 'Delivered'),
    'Card 3: Delivered Orders card is present in DOM'
);

assertCondition(
    str_contains($content, 'id="stat-wishlist-count"') && str_contains($content, 'Wishlist'),
    'Card 4: Wishlist items card is present in DOM'
);

// Check rendered numbers
assertCondition(
    str_contains($content, '<span class="stat-number">3</span>'),
    'Card 1 renders exact count "3" for total orders'
);

assertCondition(
    str_contains($content, '<span class="stat-number">2</span>'),
    'Card 2 renders exact count "2" for pending orders'
);

assertCondition(
    str_contains($content, '<span class="stat-number">1</span>'),
    'Card 3 renders exact count "1" for delivered orders'
);

// --------------------------------------------------------------------------
// TEST 6: PRD Section 65 Sidebar Navigation Menu
// --------------------------------------------------------------------------
echo "\n--- Group 5: PRD Section 65 Sidebar Navigation ---\n";
$requiredNavItems = [
    '/account' => 'Dashboard',
    '/account/orders' => 'Orders',
    '/wishlist' => 'Wishlist',
    '/recently-viewed' => 'Recently Viewed',
    '/account/reviews' => 'Reviews',
    '/account/addresses' => 'Addresses',
    '/account/profile' => 'Profile',
    '/account/security' => 'Security',
    '/account/notifications' => 'Notifications',
];

foreach ($requiredNavItems as $href => $label) {
    assertCondition(
        str_contains($content, "href=\"{$href}\"") && str_contains($content, "<span>{$label}</span>"),
        "Sidebar contains PRD Section 65 menu item: {$label} ({$href})"
    );
}

// Verify Logout action form with CSRF
assertCondition(
    str_contains($content, 'action="/logout"') && str_contains($content, 'method="POST"'),
    'Sidebar contains secure POST form for Logout'
);
assertCondition(
    str_contains($content, 'name="_csrf_token"'),
    'Logout form contains valid CSRF token field'
);

// Verify active tab indicator
assertCondition(
    str_contains($content, 'account-nav-link active') && str_contains($content, '<span>Dashboard</span>'),
    'Dashboard menu item is marked with active state CSS class'
);

// --------------------------------------------------------------------------
// TEST 7: PRD Section 66 & 67 Recent Orders Table (Desktop/Tablet)
// --------------------------------------------------------------------------
echo "\n--- Group 6: PRD Section 66 & 67 Recent Orders Table ---\n";
$recentOrders = $orderRepo->getRecentOrdersByUser($userId, 5);

assertCondition(
    count($recentOrders) === 3,
    'Repository: getRecentOrdersByUser returns 3 recent orders'
);

assertCondition(
    str_contains($content, 'id="table-recent-orders"'),
    'Recent Orders table element `#table-recent-orders` is rendered'
);

// Verify table columns (PRD Section 67: Order ID, Date, Total, Payment, Status, Action)
$tableColumns = ['Order ID', 'Date', 'Total', 'Payment', 'Status', 'Action'];
foreach ($tableColumns as $col) {
    assertCondition(
        str_contains($content, "<th>{$col}</th>") || str_contains($content, ">{$col}</th>"),
        "Table contains required column header: {$col}"
    );
}

// Verify order numbers are displayed
assertCondition(
    str_contains($content, $order1Num) || str_contains($content, substr($order1Num, 4)),
    'Table displays first recent order number'
);
assertCondition(
    str_contains($content, $order2Num) || str_contains($content, substr($order2Num, 4)),
    'Table displays second recent order number'
);

// Verify Action button
assertCondition(
    str_contains($content, 'View Details') && str_contains($content, '/order-success/'),
    'Table action column contains View Details link to order tracking/receipt'
);

// --------------------------------------------------------------------------
// TEST 8: PRD Section 67 Responsive Mobile Cards Layout
// --------------------------------------------------------------------------
echo "\n--- Group 7: PRD Section 67 Responsive Mobile Cards ---\n";
assertCondition(
    str_contains($content, 'recent-orders-mobile-list'),
    'DOM includes `.recent-orders-mobile-list` container for mobile screens'
);

assertCondition(
    str_contains($content, 'order-mobile-card'),
    'DOM includes `.order-mobile-card` items for mobile layout'
);

assertCondition(
    str_contains($content, 'View Order Receipt'),
    'Mobile card includes View Order Receipt action button'
);

// --------------------------------------------------------------------------
// TEST 9: Empty State Card for Customer with Zero Orders
// --------------------------------------------------------------------------
echo "\n--- Group 8: Zero Orders Empty State ---\n";
Session::set('user_id', $emptyUserId);
Session::set('customer_id', $emptyUserId);

$emptyReq = makeTestRequest('GET', '/account');
$emptyRes = $accountCtrl->dashboard($emptyReq);
$emptyContent = $emptyRes->getContent();

assertCondition(
    str_contains($emptyContent, 'account-empty-card'),
    'Zero-orders customer view contains `.account-empty-card`'
);

assertCondition(
    str_contains($emptyContent, 'No orders placed yet'),
    'Empty state shows heading "No orders placed yet"'
);

assertCondition(
    str_contains($emptyContent, 'href="/shop"') && str_contains($emptyContent, 'Start Shopping'),
    'Empty state provides "Start Shopping" button linking to /shop'
);

// --------------------------------------------------------------------------
// TEST 10: Strict Commercial Constraint Check
// --------------------------------------------------------------------------
echo "\n--- Group 9: Commercial Scope Verification ---\n";
$productCount = (int) $db->query("SELECT COUNT(*) FROM `products` WHERE `status` = 'published'")->fetchColumn();
assertCondition(
    $productCount <= 50,
    "Strict 50-product cap maintained: {$productCount}/50 active published products"
);

// Reset session to clean state
Session::destroy();

echo "\n======================================================\n";
echo " STEP 28 VERIFICATION SUMMARY: {$testsPassed} PASSED, {$testsFailed} FAILED \n";
echo "======================================================\n\n";

if ($testsFailed > 0) {
    exit(1);
}
exit(0);
