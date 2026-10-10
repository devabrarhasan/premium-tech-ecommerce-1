<?php

declare(strict_types=1);

/**
 * Test Suite: Phase 10 — Step 32: Admin Order Management
 * Verification of PRD Section 90 (Order Admin), Section 91 (Admin Order Details),
 * and Worklog Pages 19-20 (Status Management & Valid Transitions).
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
use App\Repositories\NotificationRepository;
use App\Repositories\OrderRepository;
use App\Repositories\ProductRepository;
use App\Repositories\UserRepository;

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
echo " STEP 32 VERIFICATION: ADMIN ORDER MANAGEMENT         \n";
echo "======================================================\n\n";

$orderRepo = new OrderRepository($db);
$userRepo = new UserRepository($db);
$notifRepo = new NotificationRepository($db);

// --------------------------------------------------------------------------
// TEST 1: Unauthenticated Route Protection
// --------------------------------------------------------------------------
echo "--- Group 1: Authentication & Protection (PRD Section 90) ---\n";
Session::destroy();
Session::start();

$unauthReq = makeTestRequest('GET', '/admin/orders');
$unauthRes = $router->dispatch($unauthReq);
assertCondition(
    $unauthRes->getStatusCode() === 302 && $unauthRes->getHeader('Location') === '/admin/login',
    'Unauthenticated GET /admin/orders redirects to /admin/login'
);
assertCondition(
    Session::get('admin_intended_url') === '/admin/orders',
    'Admin intended URL saved in session'
);

$unauthShowReq = makeTestRequest('GET', '/admin/orders/1');
$unauthShowRes = $router->dispatch($unauthShowReq);
assertCondition(
    $unauthShowRes->getStatusCode() === 302 && $unauthShowRes->getHeader('Location') === '/admin/login',
    'Unauthenticated GET /admin/orders/{id} redirects to /admin/login'
);

// Customer session cannot access admin orders
Session::destroy();
Session::start();
Session::set('user_id', 9999);
Session::set('user_role', 'customer');

$custReq = makeTestRequest('GET', '/admin/orders');
$custRes = $router->dispatch($custReq);
assertCondition(
    $custRes->getStatusCode() === 302 && $custRes->getHeader('Location') === '/admin/login',
    'Customer session denied access to /admin/orders (redirects to /admin/login)'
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

// Create test customer
$custEmail = 'customer_step32_' . uniqid() . '@example.com';
$testCustomer = $userRepo->create([
    'name' => 'Munir Chowdhury',
    'email' => $custEmail,
    'password' => Hash::make('Pass12345!'),
    'phone' => '01712998877',
    'status' => 'active',
]);
$custId = (int) ($testCustomer->id ?? $testCustomer['id'] ?? $testCustomer);

// Fetch or create a published product for order items
$prod = $db->query("SELECT id, name, sku, price, stock FROM `products` WHERE `status` = 'published' LIMIT 1")->fetch(PDO::FETCH_ASSOC);
if (!$prod) {
    $db->exec("
        INSERT INTO `products` (`category_id`, `brand_id`, `name`, `slug`, `sku`, `price`, `stock`, `status`, `created_at`)
        VALUES (1, 1, 'Admin Order Test Item', 'admin-order-test-item', 'ADM-ORD-01', 75000.00, 20, 'published', NOW())
    ");
    $prod = $db->query("SELECT id, name, sku, price, stock FROM `products` WHERE `sku` = 'ADM-ORD-01' LIMIT 1")->fetch(PDO::FETCH_ASSOC);
}
$testProdId = (int) $prod['id'];
$testProdSku = (string) $prod['sku'];
$testProdName = (string) $prod['name'];
$testProdPrice = (float) $prod['price'];

// Seed Order 1: Status = pending, Method = cod, Payment = pending
$ordNum1 = 'ORD-ADM-' . mt_rand(10000, 99999);
$db->prepare("
    INSERT INTO `orders` (
        `order_number`, `user_id`, `customer_name`, `customer_email`, `customer_phone`,
        `shipping_address`, `shipping_district`, `shipping_area`, `subtotal`, `shipping_cost`,
        `discount_amount`, `total_amount`, `payment_method`, `payment_status`, `order_status`,
        `placed_at`, `created_at`
    ) VALUES (
        :num, :uid, 'Munir Chowdhury', :email, '01712998877',
        'House 21, Road 7, Block C', 'Dhaka', 'Banani', :subtotal, 60.00,
        0.00, :total, 'cod', 'pending', 'pending',
        DATE_ADD(NOW(), INTERVAL 100 DAY), NOW()
    )
")->execute([
    'num' => $ordNum1,
    'uid' => $custId,
    'email' => $custEmail,
    'subtotal' => $testProdPrice,
    'total' => $testProdPrice + 60.00,
]);
$ord1Id = (int) $db->lastInsertId();

$db->prepare("
    INSERT INTO `order_items` (`order_id`, `product_id`, `product_name`, `sku`, `price`, `quantity`, `subtotal`, `created_at`)
    VALUES (:oid, :pid, :name, :sku, :price, 2, :subtotal, NOW())
")->execute([
    'oid' => $ord1Id,
    'pid' => $testProdId,
    'name' => $testProdName,
    'sku' => $testProdSku,
    'price' => $testProdPrice,
    'subtotal' => $testProdPrice * 2,
]);

$db->prepare("
    INSERT INTO `order_status_history` (`order_id`, `status`, `notes`, `notified_customer`, `created_at`)
    VALUES (:oid, 'pending', 'Order placed by customer', 1, NOW())
")->execute(['oid' => $ord1Id]);

// Seed Order 2: Status = delivered, Method = zinipay, Payment = completed
$ordNum2 = 'ORD-ADM-' . mt_rand(10000, 99999);
$db->prepare("
    INSERT INTO `orders` (
        `order_number`, `user_id`, `customer_name`, `customer_email`, `customer_phone`,
        `shipping_address`, `shipping_district`, `shipping_area`, `subtotal`, `shipping_cost`,
        `discount_amount`, `total_amount`, `payment_method`, `payment_status`, `order_status`,
        `placed_at`, `created_at`
    ) VALUES (
        :num, :uid, 'Munir Chowdhury', :email, '01712998877',
        'House 21, Road 7, Block C', 'Dhaka', 'Banani', :subtotal, 60.00,
        500.00, :total, 'zinipay', 'completed', 'delivered',
        DATE_ADD(NOW(), INTERVAL 99 DAY), NOW()
    )
")->execute([
    'num' => $ordNum2,
    'uid' => $custId,
    'email' => $custEmail,
    'subtotal' => $testProdPrice,
    'total' => max(0, $testProdPrice + 60.00 - 500.00),
]);
$ord2Id = (int) $db->lastInsertId();

$db->prepare("
    INSERT INTO `order_items` (`order_id`, `product_id`, `product_name`, `sku`, `price`, `quantity`, `subtotal`, `created_at`)
    VALUES (:oid, :pid, :name, :sku, :price, 1, :subtotal, NOW())
")->execute([
    'oid' => $ord2Id,
    'pid' => $testProdId,
    'name' => $testProdName,
    'sku' => $testProdSku,
    'price' => $testProdPrice,
    'subtotal' => $testProdPrice,
]);

$testTxnId = 'ZINI-TXN-' . uniqid();
$testInvId = 'INV-ZINI-' . uniqid();
$db->prepare("
    INSERT INTO `payments` (`order_id`, `transaction_id`, `invoice_id`, `gateway`, `amount`, `status`, `created_at`)
    VALUES (:oid, :txnid, :invid, 'zinipay', :amt, 'completed', DATE_SUB(NOW(), INTERVAL 5 DAY))
")->execute([
    'oid' => $ord2Id,
    'txnid' => $testTxnId,
    'invid' => $testInvId,
    'amt' => max(0, $testProdPrice + 60.00 - 500.00),
]);

// --------------------------------------------------------------------------
// TEST 2: Admin Orders Listing View & KPIs (PRD Section 90)
// --------------------------------------------------------------------------
echo "\n--- Group 2: Admin Orders Listing & KPIs (PRD Section 90) ---\n";
$loginAsAdmin();

$indexReq = makeTestRequest('GET', '/admin/orders');
$indexRes = $router->dispatch($indexReq);

assertCondition($indexRes->getStatusCode() === 200, 'Authenticated GET /admin/orders returns HTTP 200');
assertCondition(
    str_contains($indexRes->getContent(), 'Orders Management'),
    'Orders listing contains main page heading "Orders Management"'
);
assertCondition(
    str_contains($indexRes->getContent(), 'Total Orders'),
    'Orders listing renders Total Orders KPI card'
);
assertCondition(
    str_contains($indexRes->getContent(), 'Gross Revenue'),
    'Orders listing renders Gross Revenue KPI card'
);
assertCondition(
    str_contains($indexRes->getContent(), $ordNum1),
    'Order 1 order number rendered in table'
);
assertCondition(
    str_contains($indexRes->getContent(), 'Munir Chowdhury'),
    'Customer name rendered in table'
);

// --------------------------------------------------------------------------
// TEST 3: Admin Search & Filtering (PRD Section 90)
// --------------------------------------------------------------------------
echo "\n--- Group 3: Search & Filters (PRD Section 90) ---\n";

// Search by Order Number
$searchNumReq = makeTestRequest('GET', '/admin/orders', ['search' => $ordNum1]);
$searchNumRes = $router->dispatch($searchNumReq);
assertCondition(
    str_contains($searchNumRes->getContent(), $ordNum1) && !str_contains($searchNumRes->getContent(), $ordNum2),
    "Search by order number correctly isolates Order 1 ({$ordNum1})"
);

// Search by Customer Phone
$searchPhoneReq = makeTestRequest('GET', '/admin/orders', ['search' => '01712998877']);
$searchPhoneRes = $router->dispatch($searchPhoneReq);
assertCondition(
    str_contains($searchPhoneRes->getContent(), $ordNum1),
    'Search by customer phone number successfully returns customer orders'
);

// Filter by Status: pending
$filterPendingReq = makeTestRequest('GET', '/admin/orders', ['status' => 'pending']);
$filterPendingRes = $router->dispatch($filterPendingReq);
assertCondition(
    str_contains($filterPendingRes->getContent(), $ordNum1) && !str_contains($filterPendingRes->getContent(), $ordNum2),
    'Filter by status=pending includes Order 1 and excludes delivered Order 2'
);

// Filter by Status: delivered
$filterDeliveredReq = makeTestRequest('GET', '/admin/orders', ['status' => 'delivered']);
$filterDeliveredRes = $router->dispatch($filterDeliveredReq);
assertCondition(
    str_contains($filterDeliveredRes->getContent(), $ordNum2) && !str_contains($filterDeliveredRes->getContent(), $ordNum1),
    'Filter by status=delivered includes Order 2 and excludes pending Order 1'
);

// Filter by Payment Method: cod
$filterCodReq = makeTestRequest('GET', '/admin/orders', ['payment_method' => 'cod']);
$filterCodRes = $router->dispatch($filterCodReq);
assertCondition(
    str_contains($filterCodRes->getContent(), $ordNum1) && !str_contains($filterCodRes->getContent(), $ordNum2),
    'Filter by payment_method=cod returns Order 1 and excludes Order 2'
);

// Filter by Payment Method: zinipay
$filterZiniReq = makeTestRequest('GET', '/admin/orders', ['payment_method' => 'zinipay']);
$filterZiniRes = $router->dispatch($filterZiniReq);
assertCondition(
    str_contains($filterZiniRes->getContent(), $ordNum2) && !str_contains($filterZiniRes->getContent(), $ordNum1),
    'Filter by payment_method=zinipay returns Order 2 and excludes Order 1'
);

// --------------------------------------------------------------------------
// TEST 4: Admin Order Details Inspection (PRD Section 91)
// --------------------------------------------------------------------------
echo "\n--- Group 4: Admin Order Details Inspection (PRD Section 91) ---\n";
$loginAsAdmin();

$showReq = makeTestRequest('GET', "/admin/orders/{$ord1Id}");
$showRes = $router->dispatch($showReq);

assertCondition($showRes->getStatusCode() === 200, "Authenticated GET /admin/orders/{$ord1Id} returns HTTP 200");
assertCondition(
    str_contains($showRes->getContent(), "Order #{$ordNum1}"),
    'Order details header displays order number'
);
assertCondition(
    str_contains($showRes->getContent(), 'Hardware Line Items'),
    'Order details displays hardware items section'
);
assertCondition(
    str_contains($showRes->getContent(), $testProdSku),
    'Order details displays product SKU'
);
assertCondition(
    str_contains($showRes->getContent(), 'Fulfillment Audit Timeline'),
    'Order details displays fulfillment audit timeline section'
);
assertCondition(
    str_contains($showRes->getContent(), 'Customer Information'),
    'Order details displays customer info card'
);
assertCondition(
    str_contains($showRes->getContent(), 'House 21, Road 7, Block C'),
    'Order details displays shipping street address'
);

// Non-existent order test
$nonExistentReq = makeTestRequest('GET', '/admin/orders/999999');
$nonExistentRes = $router->dispatch($nonExistentReq);
assertCondition(
    $nonExistentRes->getStatusCode() === 302 && $nonExistentRes->getHeader('Location') === '/admin/orders',
    'Non-existent order ID redirects to /admin/orders'
);
assertCondition(
    str_contains((string) Session::getFlash('error'), 'not be found'),
    'Non-existent order ID flashes error message'
);

// --------------------------------------------------------------------------
// TEST 5: Status Management & Valid Transitions (Worklog Pages 19-20)
// --------------------------------------------------------------------------
echo "\n--- Group 5: Status Management & Valid Transitions (Worklog Pages 19-20) ---\n";
$loginAsAdmin();

$transitions = [
    'confirmed' => 'Payment verified, preparing warehouse allocation',
    'processing' => 'Order assigned to packaging station',
    'packed' => 'Items boxed, sealed, and labeled for dispatch',
    'shipped' => 'Handed over to courier express rider',
    'delivered' => 'Delivered to customer address and verified',
];

foreach ($transitions as $targetStatus => $auditNote) {
    $statusReq = makeTestRequest('POST', "/admin/orders/{$ord1Id}/status", [
        'csrf_token' => Csrf::token(),
        'order_status' => $targetStatus,
        'status_notes' => $auditNote,
    ]);
    $statusRes = $router->dispatch($statusReq);

    assertCondition($statusRes->getStatusCode() === 302, "POST status update to '{$targetStatus}' redirects with 302");

    // Verify in database
    $stCheck = $db->prepare("SELECT order_status FROM `orders` WHERE `id` = :id");
    $stCheck->execute(['id' => $ord1Id]);
    $currentStatusInDb = $stCheck->fetchColumn();
    assertCondition(
        $currentStatusInDb === $targetStatus,
        "Database order_status successfully updated to '{$targetStatus}'"
    );

    // Verify audit record in order_status_history
    $histCheck = $db->prepare("
        SELECT * FROM `order_status_history`
        WHERE `order_id` = :oid AND `status` = :st
        ORDER BY id DESC LIMIT 1
    ");
    $histCheck->execute(['oid' => $ord1Id, 'st' => $targetStatus]);
    $histRow = $histCheck->fetch(PDO::FETCH_ASSOC);
    assertCondition(
        !empty($histRow) && str_contains($histRow['notes'], $auditNote),
        "Audit trail record created with note: '{$auditNote}'"
    );
}

// Verify customer notification dispatch for status changes
$notifCheck = $db->prepare("
    SELECT * FROM `notifications`
    WHERE `user_id` = :uid AND `title` LIKE :title
    ORDER BY id DESC LIMIT 1
");
$notifCheck->execute(['uid' => $custId, 'title' => "%{$ordNum1}%"]);
$notifRow = $notifCheck->fetch(PDO::FETCH_ASSOC);
assertCondition(
    !empty($notifRow),
    'Customer received automated notification for order status transition'
);

// Test invalid status rejection
$invalidStatusReq = makeTestRequest('POST', "/admin/orders/{$ord1Id}/status", [
    'csrf_token' => Csrf::token(),
    'order_status' => 'invalid_bogus_status',
]);
$router->dispatch($invalidStatusReq);
assertCondition(
    str_contains((string) Session::getFlash('error'), 'Invalid order status'),
    'Rejects invalid/unsupported order status transition'
);

// --------------------------------------------------------------------------
// TEST 6: Payment Status Management
// --------------------------------------------------------------------------
echo "\n--- Group 6: Payment Status Management ---\n";
$loginAsAdmin();

$payReq = makeTestRequest('POST', "/admin/orders/{$ord1Id}/payment", [
    'csrf_token' => Csrf::token(),
    'payment_status' => 'completed',
]);
$payRes = $router->dispatch($payReq);

assertCondition($payRes->getStatusCode() === 302, 'Payment status update redirects with 302');
$payCheck = $db->prepare("SELECT payment_status FROM `orders` WHERE `id` = :id");
$payCheck->execute(['id' => $ord1Id]);
assertCondition(
    $payCheck->fetchColumn() === 'completed',
    'Database payment_status updated to "completed"'
);

// --------------------------------------------------------------------------
// TEST 7: Internal Staff Notes & Confidentiality (PRD Section 91)
// --------------------------------------------------------------------------
echo "\n--- Group 7: Internal Notes & Confidentiality (PRD Section 91) ---\n";
$loginAsAdmin();

$confidentialNote = "CONFIDENTIAL_ADMIN_NOTE: Customer verified via phone call. Tracking ID: PATHAO-XYZ-998877";
$noteReq = makeTestRequest('POST', "/admin/orders/{$ord1Id}/notes", [
    'csrf_token' => Csrf::token(),
    'internal_notes' => $confidentialNote,
]);
$noteRes = $router->dispatch($noteReq);
assertCondition($noteRes->getStatusCode() === 302, 'Internal notes POST redirects with 302');

// Verify stored in database
$noteCheck = $db->prepare("SELECT internal_notes FROM `orders` WHERE `id` = :id");
$noteCheck->execute(['id' => $ord1Id]);
assertCondition(
    $noteCheck->fetchColumn() === $confidentialNote,
    'Internal note stored in database'
);

// Verify customer order view never exposes internal notes
$custOrder = $orderRepo->findCustomerOrderByNumber($custId, $ordNum1);
assertCondition(
    empty($custOrder['internal_notes']) || !str_contains((string) $custOrder['internal_notes'], 'CONFIDENTIAL'),
    'Customer order query does not expose admin internal notes (PRD Section 91)'
);

// --------------------------------------------------------------------------
// TEST 8: Order Cancellation & Inventory Stock Restoration
// --------------------------------------------------------------------------
echo "\n--- Group 8: Order Cancellation & Stock Restoration ---\n";
$loginAsAdmin();

// Check initial stock of product
$initStockStmt = $db->prepare("SELECT stock FROM `products` WHERE `id` = :id");
$initStockStmt->execute(['id' => $testProdId]);
$stockBefore = (int) $initStockStmt->fetchColumn();

// Cancel Order 1 (which had quantity = 2 of $testProdId)
$cancelReq = makeTestRequest('POST', "/admin/orders/{$ord1Id}/cancel", [
    'csrf_token' => Csrf::token(),
    'cancel_reason' => 'Customer requested cancellation due to travel schedule',
]);
$cancelRes = $router->dispatch($cancelReq);
assertCondition($cancelRes->getStatusCode() === 302, 'Order cancellation redirects with 302');
assertCondition(
    str_contains((string) Session::getFlash('success'), 'cancelled and inventory stock has been restored'),
    'Success flash message confirms cancellation and stock restoration'
);

// Verify order status in DB
$stCheck->execute(['id' => $ord1Id]);
assertCondition(
    $stCheck->fetchColumn() === 'cancelled',
    'Order status updated to "cancelled" in database'
);

// Verify inventory restored (+2 units)
$initStockStmt->execute(['id' => $testProdId]);
$stockAfter = (int) $initStockStmt->fetchColumn();
assertCondition(
    $stockAfter === $stockBefore + 2,
    "Inventory stock incremented by 2 units (from {$stockBefore} to {$stockAfter})"
);

// --------------------------------------------------------------------------
// TEST 9: Commercial Scope Constraint Check
// --------------------------------------------------------------------------
echo "\n--- Group 9: Commercial Scope Constraint ---\n";
$stmt = $db->query("SELECT COUNT(*) as active_cnt FROM `products` WHERE `status` = 'published'");
$activeCount = (int) $stmt->fetch(PDO::FETCH_ASSOC)['active_cnt'];
assertCondition(
    $activeCount <= 50,
    "Strict 50 active products cap verified: currently {$activeCount} published products in database"
);

// --------------------------------------------------------------------------
// CLEANUP TEST FIXTURES
// --------------------------------------------------------------------------
$db->prepare("DELETE FROM `notifications` WHERE `user_id` = :uid")->execute(['uid' => $custId]);
$db->prepare("DELETE FROM `payments` WHERE `order_id` IN (?, ?)")->execute([$ord1Id, $ord2Id]);
$db->prepare("DELETE FROM `order_status_history` WHERE `order_id` IN (?, ?)")->execute([$ord1Id, $ord2Id]);
$db->prepare("DELETE FROM `order_items` WHERE `order_id` IN (?, ?)")->execute([$ord1Id, $ord2Id]);
$db->prepare("DELETE FROM `orders` WHERE `id` IN (?, ?)")->execute([$ord1Id, $ord2Id]);
$db->prepare("DELETE FROM `users` WHERE `id` = :uid")->execute(['uid' => $custId]);

echo "\n======================================================\n";
echo " STEP 32 TEST RESULTS: {$testsPassed} PASSED, {$testsFailed} FAILED\n";
echo "======================================================\n";

if ($testsFailed > 0) {
    exit(1);
}
exit(0);
