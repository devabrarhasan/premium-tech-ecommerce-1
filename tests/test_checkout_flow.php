<?php

declare(strict_types=1);

/**
 * Step 24 Verification: Checkout Flow
 * Single Source of Truth: PRD Sections 58-62 & Worklog Step 24
 * 
 * Verifies:
 * - Domain Models (Order, OrderItem, OrderStatusHistory)
 * - Nationwide Shipping Calculation (Dhaka ৳60, Outside ৳120, Free >= ৳50,000)
 * - Server-Side Validation Pipeline (Name, Email, Bangladeshi Phone regex, Address, District, Payment Method)
 * - Cart Availability & Real-Time Stock Barriers
 * - Cash on Delivery (COD) atomic order creation, item snapshotting, inventory deduction & audit logging
 * - ZiniPay order creation in pending state
 * - Coupon redemption tracking (coupon_usages insertion & coupon used_count increment)
 * - Cart clearing post order placement
 * - CheckoutController endpoints (GET /checkout, POST /checkout, POST /api/checkout, POST /api/checkout/calculate, GET /order-success/{orderNumber})
 * - Storefront Checkout & Order Confirmed View Rendering (PRD Section 58 & 62)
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
use App\Controllers\CheckoutController;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Repositories\CartRepository;
use App\Repositories\CouponRepository;
use App\Repositories\OrderRepository;
use App\Repositories\UserRepository;

echo "======================================================\n";
echo " STEP 24: CHECKOUT FLOW VERIFICATION SUITE            \n";
echo "======================================================\n\n";

$db = Database::getConnection();
$orderRepo = new OrderRepository($db);
$cartRepo = new CartRepository($db);
$couponRepo = new CouponRepository($db);
$userRepo = new UserRepository($db);

$testsPassed = 0;
$totalTests = 0;

function assertTest(bool $condition, string $description): void
{
    global $testsPassed, $totalTests;
    $totalTests++;
    if ($condition) {
        $testsPassed++;
        echo "  [PASS] {$description}\n";
    } else {
        echo "  [FAIL] {$description}\n";
    }
}

function makeTestRequest(string $method, string $uri, array $query = [], array $body = [], array $headers = []): Request
{
    $parsed = parse_url($uri);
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

    if (str_starts_with($uri, '/api/')) {
        $server['HTTP_X_REQUESTED_WITH'] = 'XMLHttpRequest';
        $server['HTTP_ACCEPT'] = 'application/json';
    }

    return new Request($query, $body, [], $server, []);
}

// ----------------------------------------------------
// Section 1: Domain Models (Order, OrderItem, OrderStatusHistory)
// ----------------------------------------------------
echo "--- 1. Testing Domain Models (Order, OrderItem, History) ---\n";

$orderModel = new Order([
    'id' => 501,
    'order_number' => 'ORD-TN-10245',
    'customer_name' => 'Tanvir Ahmed',
    'customer_email' => 'tanvir@example.com',
    'customer_phone' => '01712345678',
    'shipping_address' => 'House 12, Road 4, Banani',
    'shipping_district' => 'Dhaka',
    'subtotal' => 85000.00,
    'discount_amount' => 500.00,
    'shipping_cost' => 0.00,
    'total_amount' => 84500.00,
    'payment_method' => 'zinipay',
    'payment_status' => 'pending',
    'order_status' => 'pending',
]);

assertTest($orderModel->order_number === 'ORD-TN-10245', "Order model loads order_number attribute");
assertTest($orderModel->isZiniPay() === true, "Order::isZiniPay() returns true for zinipay payment_method");
assertTest($orderModel->isCod() === false, "Order::isCod() returns false for zinipay payment_method");
assertTest($orderModel->isPending() === true, "Order::isPending() returns true for pending order_status");
assertTest($orderModel->isPaid() === false, "Order::isPaid() returns false when payment_status is pending");
assertTest($orderModel->formattedTotal() === '৳84,500', "Order::formattedTotal() formats currency correctly");
assertTest($orderModel->formattedSubtotal() === '৳85,000', "Order::formattedSubtotal() formats subtotal correctly");
assertTest($orderModel->formattedShipping() === 'Free', "Order::formattedShipping() returns Free when cost is 0");
assertTest($orderModel->formattedDiscount() === '-৳500', "Order::formattedDiscount() formats discount correctly");

$codOrder = new Order([
    'payment_method' => 'cod',
    'order_status' => 'confirmed',
    'payment_status' => 'pending',
    'shipping_cost' => 60.00,
]);
assertTest($codOrder->isCod() === true, "Order::isCod() returns true for cod payment_method");
assertTest($codOrder->isConfirmed() === true, "Order::isConfirmed() returns true for confirmed order_status");
assertTest($codOrder->formattedShipping() === '৳60', "Order::formattedShipping() formats ৳60 shipping fee");

$itemModel = new OrderItem([
    'id' => 12,
    'order_id' => 501,
    'product_name' => 'MacBook Pro M3 Max',
    'sku' => 'MBP-M3-MAX',
    'price' => 385000.00,
    'quantity' => 1,
    'subtotal' => 385000.00,
]);
assertTest($itemModel->formattedPrice() === '৳385,000', "OrderItem::formattedPrice() formats unit price");
assertTest($itemModel->formattedSubtotal() === '৳385,000', "OrderItem::formattedSubtotal() formats subtotal");

$historyModel = new OrderStatusHistory([
    'order_id' => 501,
    'status' => 'pending',
    'notes' => 'Order placed',
]);
assertTest($historyModel->status === 'pending', "OrderStatusHistory model loads status attribute");

// ----------------------------------------------------
// Section 2: Shipping Fee Calculation Engine
// ----------------------------------------------------
echo "\n--- 2. Testing Shipping Fee Engine ---\n";

$shippingDhaka = $orderRepo->calculateShipping(5000.00, 'Dhaka');
assertTest($shippingDhaka === 60.00, "calculateShipping returns ৳60 for Dhaka (subtotal < ৳50,000)");

$shippingChattogram = $orderRepo->calculateShipping(5000.00, 'Chattogram');
assertTest($shippingChattogram === 120.00, "calculateShipping returns ৳120 for Chattogram (outside Dhaka)");

$shippingSylhet = $orderRepo->calculateShipping(12000.00, 'Sylhet');
assertTest($shippingSylhet === 120.00, "calculateShipping returns ৳120 for Sylhet (outside Dhaka)");

$shippingFreeDhaka = $orderRepo->calculateShipping(50000.00, 'Dhaka');
assertTest($shippingFreeDhaka === 0.00, "calculateShipping returns ৳0 (Free) for Dhaka when subtotal >= ৳50,000");

$shippingFreeOutside = $orderRepo->calculateShipping(85000.00, 'Rajshahi');
assertTest($shippingFreeOutside === 0.00, "calculateShipping returns ৳0 (Free) nationwide when subtotal >= ৳50,000");

// ----------------------------------------------------
// Section 3: Test Fixture Setup (Products & Cart)
// ----------------------------------------------------
echo "\n--- 3. Setting Up Test Fixtures (Products & Cart) ---\n";

$validCat = $db->query("SELECT `id` FROM `categories` LIMIT 1")->fetchColumn();
$validCatId = $validCat !== false ? (int) $validCat : null;

$validBrand = $db->query("SELECT `id` FROM `brands` LIMIT 1")->fetchColumn();
$validBrandId = $validBrand !== false ? (int) $validBrand : null;

// Ensure dedicated product with fixed unit price = 4500.00
$insP = $db->prepare(
    "INSERT INTO `products` (`category_id`, `brand_id`, `name`, `slug`, `sku`, `price`, `stock`, `status`, `created_at`, `updated_at`)
     VALUES (?, ?, 'Pro Wireless Headset', 'pro-wireless-headset-chk', 'SKU-HEADSET-CHK', 4500.00, 50, 'published', NOW(), NOW())
     ON DUPLICATE KEY UPDATE `price` = 4500.00, `stock` = 50, `status` = 'published'"
);
$insP->execute([$validCatId, $validBrandId]);
$prodStmt = $db->query("SELECT `id`, `price` FROM `products` WHERE `sku` = 'SKU-HEADSET-CHK' LIMIT 1");
$testProduct = $prodStmt->fetch(PDO::FETCH_ASSOC);
$prodId = (int) $testProduct['id'];

// Also get or create an out of stock product for barriers
$oosP = $db->prepare(
    "INSERT INTO `products` (`category_id`, `brand_id`, `name`, `slug`, `sku`, `price`, `stock`, `status`, `created_at`, `updated_at`)
     VALUES (?, ?, 'OOS Flagship Lens', 'oos-flagship-lens', 'SKU-OOS-CHK', 95000.00, 0, 'published', NOW(), NOW())
     ON DUPLICATE KEY UPDATE `stock` = 0"
);
$oosP->execute([$validCatId, $validBrandId]);
$oosProdStmt = $db->query("SELECT `id` FROM `products` WHERE `sku` = 'SKU-OOS-CHK' LIMIT 1");
$oosProdId = (int) $oosProdStmt->fetchColumn();

// Create test user
$db->exec(
    "INSERT INTO `users` (`name`, `email`, `password`, `phone`, `status`, `created_at`, `updated_at`)
     VALUES ('Abrar Fahim', 'abrar_checkout@test.com', 'hashed_pw', '01711223344', 'active', NOW(), NOW())
     ON DUPLICATE KEY UPDATE `id` = LAST_INSERT_ID(`id`), `phone` = '01711223344'"
);
$testUserId = (int) $db->lastInsertId();

// Create coupon for checkout test
$db->exec("DELETE FROM `coupon_usages` WHERE `coupon_id` IN (SELECT `id` FROM `coupons` WHERE `code` = 'CHKPROMO500')");
$db->exec(
    "INSERT INTO `coupons` (`code`, `discount_type`, `discount_amount`, `min_order_amount`, `max_discount_amount`, `usage_limit`, `per_customer_limit`, `used_count`, `status`, `created_at`, `updated_at`)
     VALUES ('CHKPROMO500', 'fixed', 500.00, 2000.00, NULL, 50, 2, 0, 'active', NOW(), NOW())
     ON DUPLICATE KEY UPDATE `status` = 'active', `used_count` = 0"
);
$couponRow = $couponRepo->findByCode('CHKPROMO500');

assertTest($prodId > 0, "Active product available for checkout tests (ID: {$prodId}, Price: ৳4,500)");
assertTest($oosProdId > 0, "Out of stock test product exists (ID: {$oosProdId})");
assertTest($testUserId > 0, "Test customer exists in database (ID: {$testUserId})");
assertTest($couponRow !== null, "Test promotional coupon CHKPROMO500 exists");

// ----------------------------------------------------
// Section 4: Cart Availability & Stock Barriers
// ----------------------------------------------------
echo "\n--- 4. Testing Cart & Stock Verification Barriers ---\n";

// 4.1 Empty Cart Barrier
$emptyCart = $cartRepo->getOrCreateCart(null, 'chk_sess_empty_' . uniqid());
$emptyCartId = (int) $emptyCart->id;

try {
    $orderRepo->createOrderFromCart(
        $emptyCartId,
        ['name' => 'John Doe', 'email' => 'john@example.com', 'phone' => '01711223344'],
        ['address' => 'House 1, Road 1', 'district' => 'Dhaka'],
        'cod'
    );
    assertTest(false, "createOrderFromCart must throw RuntimeException on empty cart");
} catch (\RuntimeException $e) {
    assertTest(str_contains(strtolower($e->getMessage()), 'empty'), "createOrderFromCart rejects empty cart with informative error");
}

// 4.2 Out of Stock Product Barrier
$oosCart = $cartRepo->getOrCreateCart(null, 'chk_sess_oos_' . uniqid());
$oosCartId = (int) $oosCart->id;
$db->prepare("INSERT INTO `cart_items` (`cart_id`, `product_id`, `quantity`, `price`, `created_at`) VALUES (?, ?, 1, 95000.00, NOW())")
   ->execute([$oosCartId, $oosProdId]);

try {
    $orderRepo->createOrderFromCart(
        $oosCartId,
        ['name' => 'John Doe', 'email' => 'john@example.com', 'phone' => '01711223344'],
        ['address' => 'House 1, Road 1', 'district' => 'Dhaka'],
        'cod'
    );
    assertTest(false, "createOrderFromCart must throw RuntimeException on out of stock item");
} catch (\RuntimeException $e) {
    assertTest(str_contains(strtolower($e->getMessage()), 'out of stock'), "createOrderFromCart blocks out-of-stock items in real-time");
}

// ----------------------------------------------------
// Section 5: Server-Side Form Validation (PRD Section 59)
// ----------------------------------------------------
echo "\n--- 5. Testing Server-Side Validation Pipeline (PRD Section 59) ---\n";

$checkoutCtrl = new CheckoutController($cartRepo, $orderRepo, $userRepo);

// Helper cart with items for controller testing
$currentSession = session_id();
$validCart = $cartRepo->getOrCreateCart($testUserId, $currentSession);
$validCartId = (int) $validCart->id;
$cartRepo->clearCart($validCartId);
$cartRepo->addItem($validCartId, $prodId, 2);

Session::set('user_id', $testUserId);

// 5.1 Missing Full Name
$reqMissingName = makeTestRequest('POST', '/api/checkout', [], [
    'customer_name' => '',
    'customer_email' => 'tanvir@example.com',
    'customer_phone' => '01711223344',
    'shipping_address' => 'House 12, Road 4, Banani',
    'shipping_district' => 'Dhaka',
    'payment_method' => 'cod',
], ['Accept' => 'application/json']);
$respMissingName = $checkoutCtrl->process($reqMissingName);
$jsonMissingName = json_decode($respMissingName->getContent(), true);
assertTest($respMissingName->getStatusCode() === 422, "API checkout returns 422 for missing full name");
assertTest(isset($jsonMissingName['errors']['customer_name']), "Validation response flags customer_name error");

// 5.2 Invalid Email Address
$reqBadEmail = makeTestRequest('POST', '/api/checkout', [], [
    'customer_name' => 'Tanvir Ahmed',
    'customer_email' => 'not-an-email',
    'customer_phone' => '01711223344',
    'shipping_address' => 'House 12, Road 4, Banani',
    'shipping_district' => 'Dhaka',
    'payment_method' => 'cod',
], ['Accept' => 'application/json']);
$respBadEmail = $checkoutCtrl->process($reqBadEmail);
$jsonBadEmail = json_decode($respBadEmail->getContent(), true);
assertTest($respBadEmail->getStatusCode() === 422, "API checkout returns 422 for invalid email address");
assertTest(isset($jsonBadEmail['errors']['customer_email']), "Validation response flags customer_email error");

// 5.3 Bangladeshi Phone Number Validation
$badPhones = ['12345', '01212345678', '017123', '015123456789999', 'abc01711223344'];
$phoneRejections = 0;
foreach ($badPhones as $bp) {
    $reqBadPhone = makeTestRequest('POST', '/api/checkout', [], [
        'customer_name' => 'Tanvir Ahmed',
        'customer_email' => 'tanvir@example.com',
        'customer_phone' => $bp,
        'shipping_address' => 'House 12, Road 4, Banani',
        'shipping_district' => 'Dhaka',
        'payment_method' => 'cod',
    ], ['Accept' => 'application/json']);
    $respBadPhone = $checkoutCtrl->process($reqBadPhone);
    $data = json_decode($respBadPhone->getContent(), true);
    if ($respBadPhone->getStatusCode() === 422 && isset($data['errors']['customer_phone'])) {
        $phoneRejections++;
    }
}
assertTest($phoneRejections === count($badPhones), "Validation rejects non-Bangladeshi / malformed phone numbers ({$phoneRejections}/" . count($badPhones) . ")");

// 5.4 Short Street Address
$reqShortAddr = makeTestRequest('POST', '/api/checkout', [], [
    'customer_name' => 'Tanvir Ahmed',
    'customer_email' => 'tanvir@example.com',
    'customer_phone' => '01711223344',
    'shipping_address' => 'No',
    'shipping_district' => 'Dhaka',
    'payment_method' => 'cod',
], ['Accept' => 'application/json']);
$respShortAddr = $checkoutCtrl->process($reqShortAddr);
$jsonShortAddr = json_decode($respShortAddr->getContent(), true);
assertTest($respShortAddr->getStatusCode() === 422, "API checkout returns 422 for address < 5 characters");
assertTest(isset($jsonShortAddr['errors']['shipping_address']), "Validation flags shipping_address length error");

// 5.5 Missing District
$reqNoDist = makeTestRequest('POST', '/api/checkout', [], [
    'customer_name' => 'Tanvir Ahmed',
    'customer_email' => 'tanvir@example.com',
    'customer_phone' => '01711223344',
    'shipping_address' => 'House 12, Road 4, Banani',
    'shipping_district' => '',
    'payment_method' => 'cod',
], ['Accept' => 'application/json']);
$respNoDist = $checkoutCtrl->process($reqNoDist);
$jsonNoDist = json_decode($respNoDist->getContent(), true);
assertTest($respNoDist->getStatusCode() === 422, "API checkout returns 422 for missing district");
assertTest(isset($jsonNoDist['errors']['shipping_district']), "Validation flags shipping_district error");

// 5.6 Invalid Payment Method
$reqBadPay = makeTestRequest('POST', '/api/checkout', [], [
    'customer_name' => 'Tanvir Ahmed',
    'customer_email' => 'tanvir@example.com',
    'customer_phone' => '01711223344',
    'shipping_address' => 'House 12, Road 4, Banani',
    'shipping_district' => 'Dhaka',
    'payment_method' => 'bitcoin',
], ['Accept' => 'application/json']);
$respBadPay = $checkoutCtrl->process($reqBadPay);
$jsonBadPay = json_decode($respBadPay->getContent(), true);
assertTest($respBadPay->getStatusCode() === 422, "API checkout returns 422 for unapproved payment method");
assertTest(isset($jsonBadPay['errors']['payment_method']), "Validation flags payment_method error");

// ----------------------------------------------------
// Section 6: Atomic Order Creation — Cash on Delivery (COD)
// ----------------------------------------------------
echo "\n--- 6. Testing Atomic Order Creation (Cash on Delivery) ---\n";

// Fresh cart for COD order
$codCart = $cartRepo->getOrCreateCart($testUserId, session_id());
$codCartId = (int) $codCart->id;
$cartRepo->clearCart($codCartId);
$cartRepo->addItem($codCartId, $prodId, 2);

// Check initial product stock
$initStockStmt = $db->prepare("SELECT `stock` FROM `products` WHERE `id` = ?");
$initStockStmt->execute([$prodId]);
$initStock = (int) $initStockStmt->fetchColumn();

// Place COD order via OrderRepository
$codOrderResult = $orderRepo->createOrderFromCart(
    $codCartId,
    [
        'name' => 'Fahim Morshed',
        'email' => 'fahim@example.com',
        'phone' => '01811223344',
        'user_id' => $testUserId,
    ],
    [
        'address' => 'Sector 7, Road 12, Uttara',
        'district' => 'Dhaka',
        'area' => 'Uttara',
    ],
    'cod',
    'Please call before delivering.'
);

assertTest($codOrderResult['success'] === true, "OrderRepository::createOrderFromCart succeeds for COD");
assertTest(!empty($codOrderResult['order_number']), "Order number generated: {$codOrderResult['order_number']}");
assertTest(str_starts_with($codOrderResult['order_number'], 'ORD-'), "Order number adheres to format (ORD-YYYYMMDD-XXXXX)");

// Verify database record
$savedOrder = $orderRepo->findByOrderNumber($codOrderResult['order_number']);
assertTest($savedOrder !== null, "Order record retrieved from database by order_number");
assertTest($savedOrder['payment_method'] === 'cod', "Saved order payment_method is cod");
assertTest($savedOrder['order_status'] === 'confirmed', "COD order is confirmed immediately");
assertTest($savedOrder['payment_status'] === 'pending', "COD order payment_status is pending");
assertTest($savedOrder['customer_name'] === 'Fahim Morshed', "Saved customer_name matches");
assertTest($savedOrder['customer_phone'] === '01811223344', "Saved customer_phone matches");
assertTest($savedOrder['shipping_district'] === 'Dhaka', "Saved shipping_district matches");
assertTest((float) $savedOrder['shipping_cost'] === 60.00, "Shipping cost calculated as ৳60 for Dhaka");
assertTest($savedOrder['customer_notes'] === 'Please call before delivering.', "Customer delivery notes preserved");

// Verify snapshotted items
assertTest(count($savedOrder['items']) === 1, "Order items snapshot stored (1 distinct item)");
$savedItem = $savedOrder['items'][0];
assertTest((int) $savedItem['quantity'] === 2, "Order item quantity is 2");
assertTest((float) $savedItem['price'] === 4500.00, "Order item locked price is ৳4,500");
assertTest((float) $savedItem['subtotal'] === 9000.00, "Order item subtotal calculated as ৳9,000");
assertTest(!empty($savedItem['product_name']), "Order item snapshot stores product_name");
assertTest(!empty($savedItem['sku']), "Order item snapshot stores sku");

// Verify inventory stock deduction
$postStockStmt = $db->prepare("SELECT `stock` FROM `products` WHERE `id` = ?");
$postStockStmt->execute([$prodId]);
$postStock = (int) $postStockStmt->fetchColumn();
assertTest($postStock === ($initStock - 2), "Product stock correctly decremented by 2 units ({$initStock} -> {$postStock})");

// Verify inventory audit log
$logStmt = $db->prepare("SELECT * FROM `inventory_logs` WHERE `order_id` = ? ORDER BY `id` DESC LIMIT 1");
$logStmt->execute([(int) $savedOrder['id']]);
$invLog = $logStmt->fetch(PDO::FETCH_ASSOC);
assertTest($invLog !== false, "Inventory audit log entry created in inventory_logs");
assertTest((int) $invLog['quantity_change'] === -2, "Inventory log quantity_change is -2");
assertTest($invLog['change_type'] === 'sale', "Inventory log change_type is sale");

// Verify order status history
assertTest(!empty($savedOrder['history']), "Order status history timeline recorded");
assertTest($savedOrder['history'][0]['status'] === 'confirmed', "Initial status history is confirmed for COD");

// Verify cart is cleared
$remainingCartItems = $db->prepare("SELECT COUNT(*) FROM `cart_items` WHERE `cart_id` = ?");
$remainingCartItems->execute([$codCartId]);
assertTest((int) $remainingCartItems->fetchColumn() === 0, "Cart items completely cleared after order placement");

// ----------------------------------------------------
// Section 7: Atomic Order Creation with Coupon & ZiniPay
// ----------------------------------------------------
echo "\n--- 7. Testing Order Creation with Coupon & ZiniPay Gateway ---\n";

// Fresh cart with applied coupon
$couponCart = $cartRepo->getOrCreateCart($testUserId, session_id());
$couponCartId = (int) $couponCart->id;
$cartRepo->clearCart($couponCartId);
$cartRepo->addItem($couponCartId, $prodId, 1); // 4500.00 BDT
$applyCouponRes = $cartRepo->applyCoupon($couponCartId, 'CHKPROMO500', $testUserId);
assertTest($applyCouponRes['success'] === true, "Coupon CHKPROMO500 applied to test cart");

$prevCouponUsageCount = (int) $couponRepo->findByCode('CHKPROMO500')->used_count;

// Create ZiniPay order Outside Dhaka (e.g. Chattogram)
$ziniOrderResult = $orderRepo->createOrderFromCart(
    $couponCartId,
    [
        'name' => 'Abrar Fahim',
        'email' => 'abrar@example.com',
        'phone' => '01711223344',
        'user_id' => $testUserId,
    ],
    [
        'address' => 'GEC Circle, Nasirabad',
        'district' => 'Chattogram',
        'area' => 'Nasirabad',
    ],
    'zinipay'
);

assertTest($ziniOrderResult['success'] === true, "ZiniPay order created successfully");
$ziniOrder = $orderRepo->findByOrderNumber($ziniOrderResult['order_number']);

assertTest($ziniOrder['payment_method'] === 'zinipay', "ZiniPay order payment_method is zinipay");
assertTest($ziniOrder['order_status'] === 'pending', "ZiniPay order status is pending awaiting gateway confirmation");
assertTest($ziniOrder['payment_status'] === 'pending', "ZiniPay order payment_status is pending");
assertTest($ziniOrder['coupon_code'] === 'CHKPROMO500', "Coupon code recorded in order");
assertTest((float) $ziniOrder['discount_amount'] === 500.00, "Discount amount ৳500 applied to order");
assertTest((float) $ziniOrder['shipping_cost'] === 120.00, "Shipping fee calculated as ৳120 for Chattogram");
// Subtotal 4500 - Discount 500 + Shipping 120 = 4120
assertTest((float) $ziniOrder['total_amount'] === 4120.00, "Total amount accurately calculated (4500 - 500 + 120 = ৳4,120)");

// Verify coupon redemption logged in coupon_usages
$usageStmt = $db->prepare("SELECT * FROM `coupon_usages` WHERE `order_id` = ?");
$usageStmt->execute([(int) $ziniOrder['id']]);
$usageRow = $usageStmt->fetch(PDO::FETCH_ASSOC);
assertTest($usageRow !== false, "Redemption record created in coupon_usages");
assertTest((float) $usageRow['discount_amount'] === 500.00, "coupon_usages recorded correct discount amount");

// Verify coupon used_count incremented
$newCouponUsageCount = (int) $couponRepo->findByCode('CHKPROMO500')->used_count;
assertTest($newCouponUsageCount === ($prevCouponUsageCount + 1), "coupons.used_count incremented atomically ({$prevCouponUsageCount} -> {$newCouponUsageCount})");

// ----------------------------------------------------
// Section 8: Dynamic AJAX Summary Endpoint (/api/checkout/calculate)
// ----------------------------------------------------
echo "\n--- 8. Testing Dynamic Shipping Calculation Endpoint ---\n";

// Set up cart with 1 item (4500 BDT)
$calcCart = $cartRepo->getOrCreateCart($testUserId, session_id());
$cartRepo->clearCart((int) $calcCart->id);
$cartRepo->addItem((int) $calcCart->id, $prodId, 1); // 4500 BDT
Session::set('user_id', $testUserId);

// Test Dhaka calculation
$calcReqDhaka = makeTestRequest('POST', '/api/checkout/calculate', [], ['district' => 'Dhaka'], ['Accept' => 'application/json']);
$calcRespDhaka = $checkoutCtrl->calculateSummary($calcReqDhaka);
$calcDataDhaka = json_decode($calcRespDhaka->getContent(), true);

assertTest($calcRespDhaka->getStatusCode() === 200, "POST /api/checkout/calculate returns HTTP 200");
assertTest((float) ($calcDataDhaka['shipping'] ?? 0) === 60.0, "API returns ৳60 shipping for Dhaka");
assertTest((float) ($calcDataDhaka['total'] ?? 0) === 4560.0, "API returns ৳4,560 total for Dhaka");

// Test Rajshahi calculation
$calcReqRajshahi = makeTestRequest('POST', '/api/checkout/calculate', [], ['district' => 'Rajshahi'], ['Accept' => 'application/json']);
$calcRespRajshahi = $checkoutCtrl->calculateSummary($calcReqRajshahi);
$calcDataRajshahi = json_decode($calcRespRajshahi->getContent(), true);

assertTest((float) ($calcDataRajshahi['shipping'] ?? 0) === 120.0, "API returns ৳120 shipping for Rajshahi");
assertTest((float) ($calcDataRajshahi['total'] ?? 0) === 4620.0, "API returns ৳4,620 total for Rajshahi");

// ----------------------------------------------------
// Section 9: HTTP Endpoints & View Rendering
// ----------------------------------------------------
echo "\n--- 9. Testing View Rendering & Controller Routing ---\n";

// 9.1 Empty cart redirect guard
Session::remove('user_id');
$guestCart = $cartRepo->getOrCreateCart(null, session_id());
$cartRepo->clearCart((int) $guestCart->id);

$reqEmptyIndex = makeTestRequest('GET', '/checkout');
$respEmptyIndex = $checkoutCtrl->index($reqEmptyIndex);
assertTest($respEmptyIndex->getStatusCode() === 302, "GET /checkout redirects when cart is empty");
assertTest($respEmptyIndex->getHeader('Location') === '/cart', "Redirect target is /cart");

// 9.2 Cart with items renders checkout view
Session::set('user_id', $testUserId);
$cartRepo->addItem((int) $calcCart->id, $prodId, 1);

$reqFilledIndex = makeTestRequest('GET', '/checkout');
$respFilledIndex = $checkoutCtrl->index($reqFilledIndex);
assertTest($respFilledIndex->getStatusCode() === 200, "GET /checkout returns HTTP 200 when cart has items");
$htmlIndex = $respFilledIndex->getContent();
assertTest(str_contains($htmlIndex, 'Customer Information'), "Checkout view contains Section 01: Customer Information");
assertTest(str_contains($htmlIndex, 'Delivery Information'), "Checkout view contains Section 02: Delivery Information");
assertTest(str_contains($htmlIndex, 'Payment Method'), "Checkout view contains Section 03: Payment Method");
assertTest(str_contains($htmlIndex, 'ZiniPay Escrow Gateway'), "Checkout view contains ZiniPay option");
assertTest(str_contains($htmlIndex, 'Cash on Delivery (COD)'), "Checkout view contains Cash on Delivery option");
assertTest(str_contains($htmlIndex, 'Order Summary'), "Checkout view contains Order Summary");
assertTest(str_contains($htmlIndex, 'csrf_token'), "Checkout view contains CSRF token protection");

// 9.3 Order Confirmed Success Page (PRD Section 62)
$reqSuccess = makeTestRequest('GET', '/order-success/' . $codOrderResult['order_number']);
$respSuccess = $checkoutCtrl->success($reqSuccess, $codOrderResult['order_number']);
assertTest($respSuccess->getStatusCode() === 200, "GET /order-success/{orderNumber} returns HTTP 200");
$htmlSuccess = $respSuccess->getContent();
assertTest(str_contains($htmlSuccess, 'Order Confirmed'), "Order Confirmed view displays headline (PRD Section 62)");
assertTest(str_contains($htmlSuccess, 'Thank you for your purchase'), "Order Confirmed view displays gratitude copy");
assertTest(str_contains($htmlSuccess, str_replace('ORD-', '', $codOrderResult['order_number'])), "Order Confirmed view displays generated order number");
assertTest(str_contains($htmlSuccess, 'Track Order'), "Order Confirmed view displays [Track Order] button (PRD Section 62)");
assertTest(str_contains($htmlSuccess, 'Continue Shopping'), "Order Confirmed view displays [Continue Shopping] button (PRD Section 62)");

// ----------------------------------------------------
// Section 10: Full API Checkout Submission
// ----------------------------------------------------
echo "\n--- 10. Testing Full API Checkout Submission ---\n";

// Fresh items in user cart
Session::set('user_id', $testUserId);
$apiCart = $cartRepo->getOrCreateCart($testUserId, session_id());
$cartRepo->clearCart((int) $apiCart->id);
$cartRepo->addItem((int) $apiCart->id, $prodId, 1);

$reqApiCheckout = makeTestRequest('POST', '/api/checkout', [], [
    'customer_name' => 'Sadman Sakib',
    'customer_email' => 'sadman@techstore.bd',
    'customer_phone' => '01911223344',
    'shipping_address' => 'Plot 4, Road 11, Gulshan-1',
    'shipping_district' => 'Dhaka',
    'shipping_area' => 'Gulshan',
    'payment_method' => 'cod',
]);

$respApiCheckout = $checkoutCtrl->process($reqApiCheckout);
$dataApiCheckout = json_decode($respApiCheckout->getContent(), true) ?? [];

assertTest($respApiCheckout->getStatusCode() === 200, "POST /api/checkout returns HTTP 200 on valid order");
assertTest(!empty($dataApiCheckout['success']), "API response success flag is true");
assertTest(!empty($dataApiCheckout['order_number']), "API response returns order_number");
assertTest(str_contains((string) ($dataApiCheckout['redirect'] ?? ''), '/order-success/'), "API response returns redirect URL to /order-success/{orderNumber}");

// Verify API order in database
$apiOrderNum = (string) ($dataApiCheckout['order_number'] ?? '');
$apiSavedOrder = $apiOrderNum !== '' ? $orderRepo->findByOrderNumber($apiOrderNum) : null;
assertTest($apiSavedOrder !== null, "API order exists in database");
assertTest(($apiSavedOrder['customer_name'] ?? '') === 'Sadman Sakib', "API order customer name saved accurately");

echo "\n======================================================\n";
echo " STEP 24 VERIFICATION RESULT: {$testsPassed} / {$totalTests} TESTS PASSED\n";
echo "======================================================\n";

if ($testsPassed === $totalTests) {
    echo ">>> ALL STEP 24 CHECKOUT TESTS ARE 100% GREEN!\n\n";
    exit(0);
} else {
    echo ">>> SOME TESTS FAILED! PLEASE FIX ERRORS BEFORE PROCEEDING.\n\n";
    exit(1);
}
