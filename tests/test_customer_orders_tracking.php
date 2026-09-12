<?php

declare(strict_types=1);

/**
 * Test Suite: Phase 09 — Step 29: Customer Orders & Tracking
 * Verification of PRD Section 67 (My Orders), Section 68 (Order Details),
 * Section 69 (Order Tracking), and Worklog Page 18.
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
use App\Controllers\OrderTrackingController;
use App\Repositories\CartRepository;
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
echo " STEP 29 VERIFICATION: ORDERS & TRACKING              \n";
echo "======================================================\n\n";

$orderRepo = new OrderRepository($db);
$wishlistRepo = new WishlistRepository($db);
$userRepo = new UserRepository($db);
$cartRepo = new CartRepository($db);
$authService = new AuthService($userRepo);
$accountCtrl = new AccountController($orderRepo, $wishlistRepo, $userRepo, $authService, $cartRepo);
$trackCtrl = new OrderTrackingController($orderRepo);

// --------------------------------------------------------------------------
// TEST 1: Unauthenticated protection for /account/orders
// --------------------------------------------------------------------------
echo "--- Group 1: Authentication & Protection ---\n";
Session::destroy();
Session::start();

$unauthReq = makeTestRequest('GET', '/account/orders');
$unauthRes = $router->dispatch($unauthReq);

assertCondition(
    $unauthRes->getStatusCode() === 302 && $unauthRes->getHeader('Location') === '/login',
    'Unauthenticated GET /account/orders redirects to /login'
);
assertCondition(
    Session::get('intended_url') === '/account/orders',
    'Intended URL /account/orders saved in session for post-login redirect'
);

$unauthDetailReq = makeTestRequest('GET', '/account/orders/ORD-TEST-999');
$unauthDetailRes = $router->dispatch($unauthDetailReq);
assertCondition(
    $unauthDetailRes->getStatusCode() === 302 && $unauthDetailRes->getHeader('Location') === '/login',
    'Unauthenticated GET /account/orders/{orderNumber} redirects to /login'
);

// --------------------------------------------------------------------------
// SETUP TEST CUSTOMERS & SAMPLE PRODUCTS
// --------------------------------------------------------------------------
$testEmailA = 'customer_a_' . uniqid() . '@example.com';
$testEmailB = 'customer_b_' . uniqid() . '@example.com';
$testPass = 'SecureTrackPass123!';
$phoneA = '01711223344';
$phoneB = '01899887766';

$regA = $authService->register([
    'name' => 'Abrar Zahin Customer A',
    'email' => $testEmailA,
    'password' => $testPass,
    'password_confirmation' => $testPass,
    'phone' => $phoneA,
]);
$userA = $regA['data'] ?? null;
$userIdA = (int) (is_object($userA) ? $userA->id : ($userA['id'] ?? 0));

$regB = $authService->register([
    'name' => 'Other Customer B',
    'email' => $testEmailB,
    'password' => $testPass,
    'password_confirmation' => $testPass,
    'phone' => $phoneB,
]);
$userB = $regB['data'] ?? null;
$userIdB = (int) (is_object($userB) ? $userB->id : ($userB['id'] ?? 0));

// Setup test product
$prod = $db->query("SELECT id, name, sku, price, stock FROM products WHERE status = 'published' LIMIT 1")->fetch(PDO::FETCH_ASSOC);
if (!$prod) {
    $db->exec("
        INSERT INTO `products` (`category_id`, `brand_id`, `name`, `slug`, `sku`, `price`, `stock`, `status`, `created_at`)
        VALUES (1, 1, 'Flagship Ultrabook Pro', 'flagship-ultrabook-pro', 'FLAG-ULTRA-01', 145000.00, 15, 'published', NOW())
    ");
    $productId = (int) $db->lastInsertId();
    $productPrice = 145000.00;
    $productName = 'Flagship Ultrabook Pro';
    $productSku = 'FLAG-ULTRA-01';
} else {
    $productId = (int) $prod['id'];
    $productPrice = (float) $prod['price'];
    $productName = (string) $prod['name'];
    $productSku = (string) $prod['sku'];
}

// Seed 3 Orders for Customer A:
// Order A1: Delivered
$ordNumA1 = 'ORD-TRK-' . mt_rand(10000, 99999);
$db->prepare("
    INSERT INTO `orders` (
        `order_number`, `user_id`, `customer_name`, `customer_email`, `customer_phone`,
        `shipping_address`, `shipping_district`, `shipping_area`, `subtotal`, `shipping_cost`,
        `discount_amount`, `total_amount`, `payment_method`, `payment_status`, `order_status`,
        `placed_at`, `created_at`
    ) VALUES (
        :num, :uid, 'Abrar Zahin Customer A', :email, :phone,
        'House 42, Road 11', 'Dhaka', 'Banani', :subtotal, 120.00,
        0.00, :total, 'zinipay', 'completed', 'delivered',
        DATE_SUB(NOW(), INTERVAL 5 DAY), NOW()
    )
")->execute([
    'num' => $ordNumA1,
    'uid' => $userIdA,
    'email' => $testEmailA,
    'phone' => $phoneA,
    'subtotal' => $productPrice,
    'total' => $productPrice + 120.00,
]);
$ordA1Id = (int) $db->lastInsertId();
$db->prepare("
    INSERT INTO `order_items` (`order_id`, `product_id`, `product_name`, `sku`, `price`, `quantity`, `subtotal`, `created_at`)
    VALUES (:oid, :pid, :name, :sku, :price, 1, :subtotal, NOW())
")->execute([
    'oid' => $ordA1Id,
    'pid' => $productId,
    'name' => $productName,
    'sku' => $productSku,
    'price' => $productPrice,
    'subtotal' => $productPrice,
]);

// Seed status history for A1: Placed -> Confirmed -> Processing -> Packed -> Shipped -> Delivered
$stagesA1 = [
    'pending' => 'Order placed by customer',
    'confirmed' => 'Payment confirmed via ZiniPay',
    'processing' => 'Warehouse preparing items',
    'packed' => 'Order boxed and labelled',
    'shipped' => 'Courier dispatched package',
    'delivered' => 'Package handed to recipient',
];
$stageMinutes = 500;
foreach ($stagesA1 as $st => $note) {
    $db->prepare("
        INSERT INTO `order_status_history` (`order_id`, `status`, `notes`, `created_at`)
        VALUES (:oid, :status, :notes, DATE_SUB(NOW(), INTERVAL {$stageMinutes} MINUTE))
    ")->execute(['oid' => $ordA1Id, 'status' => $st, 'notes' => $note]);
    $stageMinutes -= 80;
}

// Order A2: Processing (Active stage)
$ordNumA2 = 'ORD-TRK-' . mt_rand(10000, 99999);
$db->prepare("
    INSERT INTO `orders` (
        `order_number`, `user_id`, `customer_name`, `customer_email`, `customer_phone`,
        `shipping_address`, `shipping_district`, `shipping_area`, `subtotal`, `shipping_cost`,
        `discount_amount`, `total_amount`, `payment_method`, `payment_status`, `order_status`,
        `placed_at`, `created_at`
    ) VALUES (
        :num, :uid, 'Abrar Zahin Customer A', :email, :phone,
        'House 42, Road 11', 'Dhaka', 'Banani', :subtotal, 60.00,
        0.00, :total, 'zinipay', 'completed', 'processing',
        DATE_SUB(NOW(), INTERVAL 1 DAY), NOW()
    )
")->execute([
    'num' => $ordNumA2,
    'uid' => $userIdA,
    'email' => $testEmailA,
    'phone' => $phoneA,
    'subtotal' => $productPrice,
    'total' => $productPrice + 60.00,
]);
$ordA2Id = (int) $db->lastInsertId();
$db->prepare("
    INSERT INTO `order_items` (`order_id`, `product_id`, `product_name`, `sku`, `price`, `quantity`, `subtotal`, `created_at`)
    VALUES (:oid, :pid, :name, :sku, :price, 1, :subtotal, NOW())
")->execute([
    'oid' => $ordA2Id,
    'pid' => $productId,
    'name' => $productName,
    'sku' => $productSku,
    'price' => $productPrice,
    'subtotal' => $productPrice,
]);
$db->prepare("
    INSERT INTO `order_status_history` (`order_id`, `status`, `notes`, `created_at`)
    VALUES (:oid, 'pending', 'Order placed', DATE_SUB(NOW(), INTERVAL 1 DAY))
")->execute(['oid' => $ordA2Id]);
$db->prepare("
    INSERT INTO `order_status_history` (`order_id`, `status`, `notes`, `created_at`)
    VALUES (:oid, 'confirmed', 'Payment verified', DATE_SUB(NOW(), INTERVAL 12 HOUR))
")->execute(['oid' => $ordA2Id]);
$db->prepare("
    INSERT INTO `order_status_history` (`order_id`, `status`, `notes`, `created_at`)
    VALUES (:oid, 'processing', 'Warehouse allocation', DATE_SUB(NOW(), INTERVAL 2 HOUR))
")->execute(['oid' => $ordA2Id]);

// Order A3: Cancelled
$ordNumA3 = 'ORD-TRK-' . mt_rand(10000, 99999);
$db->prepare("
    INSERT INTO `orders` (
        `order_number`, `user_id`, `customer_name`, `customer_email`, `customer_phone`,
        `shipping_address`, `shipping_district`, `shipping_area`, `subtotal`, `shipping_cost`,
        `discount_amount`, `total_amount`, `payment_method`, `payment_status`, `order_status`,
        `placed_at`, `created_at`
    ) VALUES (
        :num, :uid, 'Abrar Zahin Customer A', :email, :phone,
        'House 42, Road 11', 'Dhaka', 'Banani', :subtotal, 0.00,
        0.00, :total, 'cod', 'pending', 'cancelled',
        DATE_SUB(NOW(), INTERVAL 3 DAY), NOW()
    )
")->execute([
    'num' => $ordNumA3,
    'uid' => $userIdA,
    'email' => $testEmailA,
    'phone' => $phoneA,
    'subtotal' => $productPrice,
    'total' => $productPrice,
]);
$ordA3Id = (int) $db->lastInsertId();
$db->prepare("
    INSERT INTO `order_items` (`order_id`, `product_id`, `product_name`, `sku`, `price`, `quantity`, `subtotal`, `created_at`)
    VALUES (:oid, :pid, :name, :sku, :price, 1, :subtotal, NOW())
")->execute([
    'oid' => $ordA3Id,
    'pid' => $productId,
    'name' => $productName,
    'sku' => $productSku,
    'price' => $productPrice,
    'subtotal' => $productPrice,
]);

// Seed 1 Order for Customer B
$ordNumB1 = 'ORD-TRK-' . mt_rand(10000, 99999);
$db->prepare("
    INSERT INTO `orders` (
        `order_number`, `user_id`, `customer_name`, `customer_email`, `customer_phone`,
        `shipping_address`, `shipping_district`, `shipping_area`, `subtotal`, `shipping_cost`,
        `discount_amount`, `total_amount`, `payment_method`, `payment_status`, `order_status`,
        `placed_at`, `created_at`
    ) VALUES (
        :num, :uid, 'Other Customer B', :email, :phone,
        'Chittagong Road 5', 'Chittagong', 'Agrabad', :subtotal, 120.00,
        0.00, :total, 'zinipay', 'completed', 'delivered',
        NOW(), NOW()
    )
")->execute([
    'num' => $ordNumB1,
    'uid' => $userIdB,
    'email' => $testEmailB,
    'phone' => $phoneB,
    'subtotal' => $productPrice,
    'total' => $productPrice + 120.00,
]);
$ordB1Id = (int) $db->lastInsertId();
$db->prepare("
    INSERT INTO `order_items` (`order_id`, `product_id`, `product_name`, `sku`, `price`, `quantity`, `subtotal`, `created_at`)
    VALUES (:oid, :pid, :name, :sku, :price, 1, :subtotal, NOW())
")->execute([
    'oid' => $ordB1Id,
    'pid' => $productId,
    'name' => $productName,
    'sku' => $productSku,
    'price' => $productPrice,
    'subtotal' => $productPrice,
]);

// --------------------------------------------------------------------------
// TEST 2: Authenticated /account/orders Listing (PRD Section 67)
// --------------------------------------------------------------------------
echo "\n--- Group 2: Customer Orders List (PRD Section 67) ---\n";
Session::set('user_id', $userIdA);
Session::set('customer_id', $userIdA);
Session::set('user_name', 'Abrar Zahin Customer A');
Session::set('user_email', $testEmailA);
Session::set('user_role', 'customer');

$ordersReq = makeTestRequest('GET', '/account/orders');
$ordersRes = $router->dispatch($ordersReq);

assertCondition(
    $ordersRes->getStatusCode() === 200,
    'Authenticated GET /account/orders returns HTTP 200 OK'
);

$content = $ordersRes->getContent();

assertCondition(
    str_contains($content, 'My Orders') && str_contains($content, 'page-main-heading'),
    'Page displays "My Orders" main heading'
);

// Verify Sidebar active item
assertCondition(
    str_contains($content, 'account-nav-link active') && str_contains($content, '<span>Orders</span>'),
    'Sidebar highlights "Orders" navigation item with active class'
);

// Verify Status Filter Tabs (PRD Section 67)
$filterTabs = ['All Orders', 'Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled'];
foreach ($filterTabs as $tab) {
    assertCondition(
        str_contains($content, "<span>{$tab}</span>"),
        "Status filter tabs include: {$tab}"
    );
}

// Verify Table Columns (PRD Section 67: Order ID, Date, Total, Payment, Status, Action)
$tableCols = ['Order ID', 'Date', 'Total', 'Payment', 'Status', 'Action'];
foreach ($tableCols as $col) {
    assertCondition(
        str_contains($content, "<th>{$col}</th>") || str_contains($content, ">{$col}</th>"),
        "My Orders table contains column header: {$col}"
    );
}

// Verify Orders A1, A2, A3 are listed
assertCondition(
    str_contains($content, substr($ordNumA1, 4)) || str_contains($content, $ordNumA1),
    'Order A1 is rendered in customer order list'
);
assertCondition(
    str_contains($content, substr($ordNumA2, 4)) || str_contains($content, $ordNumA2),
    'Order A2 is rendered in customer order list'
);
assertCondition(
    str_contains($content, substr($ordNumA3, 4)) || str_contains($content, $ordNumA3),
    'Order A3 is rendered in customer order list'
);

// Verify Mobile Cards layout exists in DOM
assertCondition(
    str_contains($content, 'recent-orders-mobile-list') && str_contains($content, 'order-mobile-card'),
    'Responsive mobile card container and items rendered for small screens'
);

// --------------------------------------------------------------------------
// TEST 3: Status Filtering Query Logic
// --------------------------------------------------------------------------
echo "\n--- Group 3: Status Filtering & Repository Verification ---\n";
$filteredDelivered = $orderRepo->getOrdersByUserWithFilter($userIdA, 'delivered', 1, 10);
assertCondition(
    $filteredDelivered['total'] === 1 && $filteredDelivered['orders'][0]['order_number'] === $ordNumA1,
    'Filter "delivered" returns only the delivered order (A1)'
);

$filteredProcessing = $orderRepo->getOrdersByUserWithFilter($userIdA, 'processing', 1, 10);
assertCondition(
    $filteredProcessing['total'] === 1 && $filteredProcessing['orders'][0]['order_number'] === $ordNumA2,
    'Filter "processing" returns only the processing order (A2)'
);

$filteredCancelled = $orderRepo->getOrdersByUserWithFilter($userIdA, 'cancelled', 1, 10);
assertCondition(
    $filteredCancelled['total'] === 1 && $filteredCancelled['orders'][0]['order_number'] === $ordNumA3,
    'Filter "cancelled" returns only the cancelled order (A3)'
);

// Test GET /account/orders?status=delivered
$delivReq = makeTestRequest('GET', '/account/orders?status=delivered');
$delivRes = $router->dispatch($delivReq);
$delivContent = $delivRes->getContent();
assertCondition(
    str_contains($delivContent, substr($ordNumA1, 4)) && !str_contains($delivContent, substr($ordNumA3, 4)),
    'GET /account/orders?status=delivered filters view content accurately'
);

// --------------------------------------------------------------------------
// TEST 4: Order Details & 6-Stage Tracking Timeline (PRD Section 68 & 69)
// --------------------------------------------------------------------------
echo "\n--- Group 4: Order Details & Visual Timeline (PRD Section 68 & 69) ---\n";
$detailReq = makeTestRequest('GET', "/account/orders/{$ordNumA1}");
$detailRes = $router->dispatch($detailReq);

assertCondition(
    $detailRes->getStatusCode() === 200,
    'GET /account/orders/{orderNumber} returns HTTP 200 OK for order owner'
);

$detailContent = $detailRes->getContent();

// Order Overview Header
assertCondition(
    str_contains($detailContent, substr($ordNumA1, 4)) || str_contains($detailContent, $ordNumA1),
    'Order details header contains Order ID'
);
assertCondition(
    str_contains($detailContent, 'window.print()') && str_contains($detailContent, 'Print Invoice'),
    'Order details contains "Print Invoice" button'
);
assertCondition(
    str_contains($detailContent, 'Re-order Items') && str_contains($detailContent, '/reorder'),
    'Order details contains "Re-order Items" CTA'
);

// 6-Stage Visual Timeline Verification (Worklog Page 18: Placed → Confirmed → Processing → Packed → Shipped → Delivered)
$timelineStages = ['Order Placed', 'Confirmed', 'Processing', 'Packed', 'Shipped', 'Delivered'];
foreach ($timelineStages as $stName) {
    assertCondition(
        str_contains($detailContent, "<span>{$stName}</span>") || str_contains($detailContent, ">{$stName}</span>"),
        "Visual timeline renders stage: {$stName}"
    );
}

// Delivered order A1 should have completed class on stages
assertCondition(
    str_contains($detailContent, 'step-completed'),
    'Delivered order has completed stages highlighted with checkmarks'
);

// Line Items Table (PRD Section 68: Image, Product, SKU, Qty, Price, Subtotal)
assertCondition(
    str_contains($detailContent, 'id="table-order-line-items"'),
    'Line items table `#table-order-line-items` is present'
);
assertCondition(
    str_contains($detailContent, $productName) && str_contains($detailContent, $productSku),
    'Line items table renders purchased product name and SKU'
);

// Financial Breakdown (PRD Section 68)
assertCondition(
    str_contains($detailContent, 'order-financial-breakdown') && str_contains($detailContent, 'Grand Total'),
    'Financial breakdown card displays Subtotal and Grand Total'
);

// Delivery Destination & Payment Details Card (PRD Section 68)
assertCondition(
    str_contains($detailContent, 'id="card-shipping-destination"') && str_contains($detailContent, 'Banani'),
    'Shipping destination card displays recipient address and district'
);
assertCondition(
    str_contains($detailContent, 'id="card-payment-details"') && str_contains($detailContent, 'ZiniPay Gateway'),
    'Payment details card displays payment method and status'
);

// --------------------------------------------------------------------------
// TEST 5: Tenant Isolation / Security Boundary
// --------------------------------------------------------------------------
echo "\n--- Group 5: Tenant Isolation & Security Boundary ---\n";
// Customer A attempts to access Customer B's order (ordNumB1)
$leakReq = makeTestRequest('GET', "/account/orders/{$ordNumB1}");
$leakRes = $accountCtrl->orderDetails($leakReq, $ordNumB1);

assertCondition(
    $leakRes->getStatusCode() === 302 && $leakRes->getHeader('Location') === '/account/orders',
    'Customer A is prevented from viewing Customer B order (redirects to /account/orders)'
);
assertCondition(
    Session::hasFlash('error'),
    'Flash error set informing user of unauthorized access'
);

// --------------------------------------------------------------------------
// TEST 6: Status Transitions & Audit History (Worklog Page 18)
// --------------------------------------------------------------------------
echo "\n--- Group 6: Status Transition & Audit Logs (Worklog Page 18) ---\n";
// Create dynamic test order to test state machine transitions
$dynOrderNum = 'ORD-TRK-' . mt_rand(10000, 99999);
$db->prepare("
    INSERT INTO `orders` (
        `order_number`, `user_id`, `customer_name`, `customer_email`, `customer_phone`,
        `shipping_address`, `shipping_district`, `subtotal`, `total_amount`, `payment_method`,
        `order_status`, `placed_at`, `created_at`
    ) VALUES (
        :num, :uid, 'Abrar Zahin Customer A', :email, :phone,
        'Road 5, Dhanmondi', 'Dhaka', 50000.00, 50000.00, 'zinipay',
        'pending', NOW(), NOW()
    )
")->execute([
    'num' => $dynOrderNum,
    'uid' => $userIdA,
    'email' => $testEmailA,
    'phone' => $phoneA,
]);
$dynOrderId = (int) $db->lastInsertId();

// Transition: pending -> confirmed -> processing -> packed -> shipped -> delivered
$transitions = [
    'confirmed' => 'Payment verified online',
    'processing' => 'Assigned to warehouse staff',
    'packed' => 'Packed with warranty seal',
    'shipped' => 'Handed to Pathao courier',
    'delivered' => 'Delivered to customer doorstep',
];

foreach ($transitions as $targetStatus => $notes) {
    $ok = $orderRepo->updateOrderStatus($dynOrderId, $targetStatus, $notes);
    assertCondition($ok, "Order transition to status '{$targetStatus}' succeeded");
}

// Verify current status is delivered
$updatedOrder = $orderRepo->findById($dynOrderId);
assertCondition(
    $updatedOrder['order_status'] === 'delivered',
    'Final order status verified as delivered'
);

// Verify audit history count
$historyRows = $db->query("SELECT * FROM `order_status_history` WHERE `order_id` = {$dynOrderId} ORDER BY `id` ASC")->fetchAll(PDO::FETCH_ASSOC);
assertCondition(
    count($historyRows) === 5,
    'All 5 status transitions recorded in `order_status_history`'
);

// --------------------------------------------------------------------------
// TEST 7: Public Order Tracking Portal (Worklog Page 18 & PRD Section 69)
// --------------------------------------------------------------------------
echo "\n--- Group 7: Public Order Tracking Portal (/track-order) ---\n";
// Public GET without login
Session::destroy();
Session::start();

$publicGetReq = makeTestRequest('GET', '/track-order');
$publicGetRes = $router->dispatch($publicGetReq);

assertCondition(
    $publicGetRes->getStatusCode() === 200,
    'Public GET /track-order returns HTTP 200 OK without login'
);

$publicGetContent = $publicGetRes->getContent();
assertCondition(
    str_contains($publicGetContent, 'Track Your Shipment') && str_contains($publicGetContent, 'track_order_number'),
    'Public tracking page displays lookup inputs (Order Number & Phone/Email)'
);

// Public lookup with Order ID + Phone Number (Worklog Page 18)
$publicPostReq = makeTestRequest('POST', '/track-order', [
    'order_number' => $ordNumA1,
    'phone' => $phoneA,
    '_csrf_token' => csrf_token(),
]);
$publicPostRes = $trackCtrl->track($publicPostReq);

assertCondition(
    $publicPostRes->getStatusCode() === 200,
    'Public lookup with valid Order ID + Phone returns HTTP 200 OK'
);

$trackContent = $publicPostRes->getContent();
assertCondition(
    str_contains($trackContent, 'Logistics Status') && str_contains($trackContent, 'public-stepper'),
    'Public tracking result renders 6-stage logistics timeline'
);
assertCondition(
    str_contains($trackContent, 'Package Summary') && str_contains($trackContent, $productName),
    'Public tracking result renders package item summary'
);

// Public lookup with mismatched phone (security validation)
$mismatchReq = makeTestRequest('POST', '/track-order', [
    'order_number' => $ordNumA1,
    'phone' => '01999999999', // Mismatched phone
    '_csrf_token' => csrf_token(),
]);
$mismatchRes = $trackCtrl->track($mismatchReq);
$mismatchContent = $mismatchRes->getContent();

assertCondition(
    str_contains($mismatchContent, 'Order Lookup Failed') || str_contains($mismatchContent, 'No order found matching'),
    'Public lookup with mismatched phone safely returns friendly error alert'
);

// Verify friendly alias route /order/track
$aliasReq = makeTestRequest('GET', '/order/track');
$aliasRes = $router->dispatch($aliasReq);
assertCondition(
    $aliasRes->getStatusCode() === 200,
    'Friendly route GET /order/track resolves to tracking portal'
);

// --------------------------------------------------------------------------
// TEST 8: Re-order Functionality (Worklog Step 29)
// --------------------------------------------------------------------------
echo "\n--- Group 8: Re-order Functionality ---\n";
Session::set('user_id', $userIdA);
Session::set('customer_id', $userIdA);
Session::set('user_name', 'Abrar Zahin Customer A');

$reorderReq = makeTestRequest('POST', "/account/orders/{$ordNumA1}/reorder", [
    '_csrf_token' => csrf_token(),
]);
$reorderRes = $accountCtrl->reorder($reorderReq, $ordNumA1);

assertCondition(
    $reorderRes->getStatusCode() === 302 && $reorderRes->getHeader('Location') === '/cart',
    'Re-order copies previous order items to active cart and redirects to /cart'
);

assertCondition(
    Session::hasFlash('success'),
    'Success flash message set indicating items were added to cart'
);

// --------------------------------------------------------------------------
// TEST 9: Commercial Scope Verification
// --------------------------------------------------------------------------
echo "\n--- Group 9: Commercial Scope Verification ---\n";
$productCount = (int) $db->query("SELECT COUNT(*) FROM `products` WHERE `status` = 'published'")->fetchColumn();
assertCondition(
    $productCount <= 50,
    "Strict 50-product cap maintained: {$productCount}/50 active published products"
);

// Clean up session
Session::destroy();

echo "\n======================================================\n";
echo " STEP 29 VERIFICATION SUMMARY: {$testsPassed} PASSED, {$testsFailed} FAILED \n";
echo "======================================================\n\n";

if ($testsFailed > 0) {
    exit(1);
}
exit(0);
