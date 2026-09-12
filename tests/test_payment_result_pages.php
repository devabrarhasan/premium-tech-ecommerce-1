<?php

declare(strict_types=1);

/**
 * Test Suite: Phase 08 — Step 27: Order Success & Failure Pages
 * Verification of PRD Section 62 (Order Success), Section 63 (Payment Failed), and Worklog Page 17.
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
use App\Controllers\CheckoutController;
use App\Controllers\PaymentController;
use App\Repositories\CartRepository;
use App\Repositories\OrderRepository;
use App\Repositories\PaymentRepository;
use App\Repositories\UserRepository;
use App\Services\PaymentService;
use App\Services\ZiniPayService;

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

    if (str_starts_with($uri, '/api/')) {
        $serverVars['HTTP_X_REQUESTED_WITH'] = 'XMLHttpRequest';
        $serverVars['HTTP_ACCEPT'] = 'application/json';
        $serverVars['CONTENT_TYPE'] = 'application/json';
    }

    return new Request($get, $post, [], $serverVars, []);
}

echo "======================================================\n";
echo " STEP 27 VERIFICATION: ORDER SUCCESS & FAILURE PAGES  \n";
echo "======================================================\n\n";

$orderRepo = new OrderRepository($db);
$paymentRepo = new PaymentRepository($db);
$cartRepo = new CartRepository($db);
$userRepo = new UserRepository($db);
$ziniService = new ZiniPayService();
$paymentService = new PaymentService($paymentRepo, $ziniService, $orderRepo);

$checkoutCtrl = new CheckoutController($cartRepo, $orderRepo, $userRepo, $paymentService, $paymentRepo);
$paymentCtrl = new PaymentController($paymentService, $paymentRepo, $orderRepo);

// Seed a sample product for testing line items if needed
$prodRow = $db->query("SELECT id, name, price, stock FROM products WHERE status = 'published' LIMIT 1")->fetch(PDO::FETCH_ASSOC);
if (!$prodRow) {
    $db->exec("
        INSERT INTO `products` (`category_id`, `brand_id`, `name`, `slug`, `sku`, `price`, `stock`, `status`, `created_at`)
        VALUES (1, 1, 'Result Page Test Laptop', 'result-page-test-laptop', 'RST-LAP-101', 85000.00, 20, 'published', NOW())
    ");
    $testProductId = (int) $db->lastInsertId();
} else {
    $testProductId = (int) $prodRow['id'];
}

// -----------------------------------------------------------
// SECTION 1: Order Success Page — ZiniPay Online (PRD Section 62)
// -----------------------------------------------------------
echo "--- Section 1: Order Success Page (ZiniPay Online Payment) ---\n";

$successOrderNum = 'ORD-TN-10245';
// Remove pre-existing if any
$db->prepare("DELETE FROM `orders` WHERE `order_number` = :num")->execute(['num' => $successOrderNum]);

$db->prepare("
    INSERT INTO `orders` (
        `order_number`, `customer_name`, `customer_email`, `customer_phone`,
        `shipping_address`, `shipping_district`, `shipping_area`, `subtotal`, `shipping_cost`, `total_amount`,
        `payment_method`, `payment_status`, `order_status`, `placed_at`, `created_at`
    ) VALUES (
        :num, 'Abrar Fahim', 'abrar@example.com', '01712345678',
        'Road 11, House 42, Banani', 'Dhaka', 'Banani', 85000.00, 0.00, 85000.00,
        'zinipay', 'completed', 'confirmed', NOW(), NOW()
    )
")->execute(['num' => $successOrderNum]);
$successOrderId = (int) $db->lastInsertId();

// Attach Line Item
$db->prepare("
    INSERT INTO `order_items` (
        `order_id`, `product_id`, `product_name`, `sku`, `price`, `quantity`, `subtotal`, `created_at`
    ) VALUES (
        :order_id, :product_id, 'MacBook Pro 14 M3', 'MBP-14-M3', 85000.00, 1, 85000.00, NOW()
    )
")->execute([
    'order_id' => $successOrderId,
    'product_id' => $testProductId,
]);

// Attach Payment record
$successInvoiceId = 'INV-SBX-SUCC-10245';
$successTxnId = 'TXN-ZP-998877';
$paymentRepo->createPaymentRecord($successOrderId, $successInvoiceId, 85000.00, 'https://gateway.zinipay.com/pay/' . $successInvoiceId);
$paymentRepo->updateStatusByInvoiceId($successInvoiceId, 'completed', $successTxnId);

// Request Order Success by route parameter: /order-success/{orderNumber}
$reqSuccess = makeTestRequest('GET', '/order-success/' . $successOrderNum);
$respSuccess = $checkoutCtrl->success($reqSuccess, $successOrderNum);

assertCondition($respSuccess->getStatusCode() === 200, "Order success route returns HTTP 200 OK");
$successHtml = $respSuccess->getContent();

// PRD Section 62 Mandated Strings
assertCondition(strpos($successHtml, 'Order Confirmed') !== false, "PRD Section 62: View displays 'Order Confirmed' headline");
assertCondition(strpos($successHtml, 'Thank you for your purchase') !== false, "PRD Section 62: View displays 'Thank you for your purchase.'");
assertCondition(strpos($successHtml, 'Order #TN-10245') !== false, "PRD Section 62: View displays formatted 'Order #TN-10245'");
assertCondition(strpos($successHtml, 'Total: ৳85,000') !== false, "PRD Section 62: View displays 'Total: ৳85,000'");
assertCondition(strpos($successHtml, 'Track Order') !== false, "PRD Section 62: View contains '[Track Order]' CTA");
assertCondition(strpos($successHtml, 'Continue Shopping') !== false, "PRD Section 62: View contains '[Continue Shopping]' CTA");
assertCondition(strpos($successHtml, 'Print Receipt') !== false, "View provides 'Print Receipt' capability for customer invoice");

// Detailed Breakdown Verification
assertCondition(strpos($successHtml, 'MacBook Pro 14 M3') !== false, "Order summary lists purchased product title");
assertCondition(strpos($successHtml, 'Road 11, House 42, Banani') !== false, "Delivery destination renders shipping address");
assertCondition(strpos($successHtml, 'Abrar Fahim') !== false, "Delivery destination renders customer name");
assertCondition(strpos($successHtml, '01712345678') !== false, "Delivery destination renders customer phone");
assertCondition(strpos($successHtml, 'Paid') !== false, "Payment status badge indicates 'Paid'");
assertCondition(strpos($successHtml, $successInvoiceId) !== false, "Gateway invoice ID is displayed");
assertCondition(strpos($successHtml, $successTxnId) !== false, "Gateway transaction ID is displayed");

// -----------------------------------------------------------
// SECTION 2: Order Success Page — Cash on Delivery (COD)
// -----------------------------------------------------------
echo "\n--- Section 2: Order Success Page (Cash on Delivery) ---\n";

$codOrderNum = 'ORD-TN-COD' . rand(10000, 99999);
$db->prepare("
    INSERT INTO `orders` (
        `order_number`, `customer_name`, `customer_email`, `customer_phone`,
        `shipping_address`, `shipping_district`, `subtotal`, `shipping_cost`, `total_amount`,
        `payment_method`, `payment_status`, `order_status`, `placed_at`, `created_at`
    ) VALUES (
        :num, 'COD Customer', 'cod@example.com', '01899001122',
        'GEC Circle, Nasirabad', 'Chattogram', 12000.00, 120.00, 12120.00,
        'cod', 'pending', 'pending', NOW(), NOW()
    )
")->execute(['num' => $codOrderNum]);
$codOrderId = (int) $db->lastInsertId();

$reqCod = makeTestRequest('GET', '/order-success/' . $codOrderNum);
$respCod = $checkoutCtrl->success($reqCod, $codOrderNum);

assertCondition($respCod->getStatusCode() === 200, "COD order success returns HTTP 200 OK");
$codHtml = $respCod->getContent();
assertCondition(strpos($codHtml, 'Cash on Delivery') !== false, "Payment method correctly identified as Cash on Delivery");
assertCondition(strpos($codHtml, 'Order Confirmed') !== false, "COD order confirmed headline rendered");
assertCondition(strpos($codHtml, 'Total: ৳12,120') !== false, "COD grand total rendered accurately");

// -----------------------------------------------------------
// SECTION 3: Payment Failed Page (PRD Section 63)
// -----------------------------------------------------------
echo "\n--- Section 3: Payment Failed Page (PRD Section 63) ---\n";

$failedOrderNum = 'ORD-TN-FL' . rand(10000, 99999);
$db->prepare("
    INSERT INTO `orders` (
        `order_number`, `customer_name`, `customer_email`, `customer_phone`,
        `shipping_address`, `shipping_district`, `subtotal`, `shipping_cost`, `total_amount`,
        `payment_method`, `payment_status`, `order_status`, `placed_at`, `created_at`
    ) VALUES (
        :num, 'Failed Payment User', 'faileduser@example.com', '01911223344',
        'Uttara Sector 7', 'Dhaka', 45000.00, 60.00, 45060.00,
        'zinipay', 'failed', 'pending', NOW(), NOW()
    )
")->execute(['num' => $failedOrderNum]);
$failedOrderId = (int) $db->lastInsertId();

// Attach item to failed order
$db->prepare("
    INSERT INTO `order_items` (
        `order_id`, `product_id`, `product_name`, `sku`, `price`, `quantity`, `subtotal`, `created_at`
    ) VALUES (
        :order_id, :product_id, 'Mechanical Gaming Keyboard', 'MEC-KB-99', 45000.00, 1, 45000.00, NOW()
    )
")->execute([
    'order_id' => $failedOrderId,
    'product_id' => $testProductId,
]);

$failedInvoiceId = 'INV-SBX-FL-' . uniqid();
$paymentRepo->createPaymentRecord($failedOrderId, $failedInvoiceId, 45060.00, 'https://gateway.zinipay.com/pay/' . $failedInvoiceId);
$paymentRepo->updateStatusByInvoiceId($failedInvoiceId, 'failed');

// Add failure note in status history
$orderRepo->markOrderPaymentFailed($failedOrderId, "Customer bank declined insufficient balance transaction.");

// Request Payment Failed via route parameter: /payment/failed/{orderNumber}
$reqFailed = makeTestRequest('GET', '/payment/failed/' . $failedOrderNum);
$respFailed = $paymentCtrl->failed($reqFailed, $failedOrderNum);

assertCondition($respFailed->getStatusCode() === 200, "Payment failed route returns HTTP 200 OK");
$failedHtml = $respFailed->getContent();

// PRD Section 63 Mandated Strings
assertCondition(strpos($failedHtml, 'Payment Unsuccessful') !== false, "PRD Section 63: Displays 'Payment Unsuccessful'");
assertCondition(strpos($failedHtml, 'Your payment could not be completed.') !== false, "PRD Section 63: Displays 'Your payment could not be completed.'");
assertCondition(strpos($failedHtml, 'Your order has not been confirmed.') !== false, "PRD Section 63: Displays 'Your order has not been confirmed.'");
assertCondition(strpos($failedHtml, 'Try Again') !== false, "PRD Section 63: Contains '[Try Again]' button");
assertCondition(strpos($failedHtml, 'Back to Checkout') !== false, "PRD Section 63: Contains '[Back to Checkout]' button");

// Worklog Step 27 Elements on Failure Page
$cleanFailedNum = str_replace('ORD-', '', $failedOrderNum);
assertCondition(strpos($failedHtml, 'Order #' . $cleanFailedNum) !== false, "Worklog Step 27: Displays Order ID on failure page");
assertCondition(strpos($failedHtml, 'Payment Failed') !== false, "Worklog Step 27: Displays Payment Failed status");
assertCondition(strpos($failedHtml, 'Mechanical Gaming Keyboard') !== false, "Worklog Step 27: Displays Order Summary with line items");
assertCondition(strpos($failedHtml, '45,060') !== false, "Worklog Step 27: Displays Total Due amount");
assertCondition(strpos($failedHtml, '/payment/zinipay/pay/' . urlencode($failedOrderNum)) !== false, "Retry button links to direct pay endpoint");
assertCondition(strpos($failedHtml, '/checkout') !== false, "Back to checkout button links to /checkout");

// -----------------------------------------------------------
// SECTION 4: Payment Cancelled Page
// -----------------------------------------------------------
echo "\n--- Section 4: Payment Cancelled Page ---\n";

$cancelOrderNum = 'ORD-TN-CNCL' . rand(10000, 99999);
$db->prepare("
    INSERT INTO `orders` (
        `order_number`, `customer_name`, `customer_email`, `customer_phone`,
        `shipping_address`, `shipping_district`, `subtotal`, `shipping_cost`, `total_amount`,
        `payment_method`, `payment_status`, `order_status`, `placed_at`, `created_at`
    ) VALUES (
        :num, 'Cancelled User', 'cancel@example.com', '01711224455',
        'Mohakhali DOHS', 'Dhaka', 30000.00, 0.00, 30000.00,
        'zinipay', 'pending', 'pending', NOW(), NOW()
    )
")->execute(['num' => $cancelOrderNum]);
$cancelOrderId = (int) $db->lastInsertId();

$cancelInvoiceId = 'INV-SBX-CNCL-' . uniqid();
$paymentRepo->createPaymentRecord($cancelOrderId, $cancelInvoiceId, 30000.00, 'https://gateway.zinipay.com/pay/' . $cancelInvoiceId);

$reqCancel = makeTestRequest('GET', '/payment/zinipay/cancel/' . $cancelOrderNum);
$respCancel = $paymentCtrl->cancel($reqCancel, $cancelOrderNum);

assertCondition($respCancel->getStatusCode() === 200, "Payment cancel route returns HTTP 200 OK");
$cancelHtml = $respCancel->getContent();
assertCondition(strpos($cancelHtml, 'Payment Cancelled') !== false, "Displays 'Payment Cancelled' headline");
assertCondition(strpos($cancelHtml, 'Retry Payment with ZiniPay') !== false, "Contains 'Retry Payment with ZiniPay' CTA");
assertCondition(strpos($cancelHtml, 'Back to Checkout') !== false, "Contains 'Back to Checkout' CTA");
assertCondition(strpos($cancelHtml, '/payment/zinipay/pay/' . urlencode($cancelOrderNum)) !== false, "Retry CTA points to pay route");

// -----------------------------------------------------------
// SECTION 5: Edge Cases & Missing Order Handling
// -----------------------------------------------------------
echo "\n--- Section 5: Edge Cases & Non-Existent Order Handling ---\n";

// Accessing order-success with non-existent order number
$reqNonExistent = makeTestRequest('GET', '/order-success/ORD-NON-EXISTENT-999');
$respNonExistent = $checkoutCtrl->success($reqNonExistent, 'ORD-NON-EXISTENT-999');

assertCondition($respNonExistent->getStatusCode() === 302, "Non-existent order redirects (HTTP 302)");
$loc = $respNonExistent->getHeader('Location');
assertCondition($loc === '/shop', "Non-existent order redirects to /shop");

// Accessing order-success with empty order number and empty session
Session::forget('last_order_number');
$reqEmpty = makeTestRequest('GET', '/order-success');
$respEmpty = $checkoutCtrl->success($reqEmpty, '');

assertCondition($respEmpty->getStatusCode() === 302, "Empty order number redirects to /shop");

// -----------------------------------------------------------
// SECTION 6: Commercial Scope Protection
// -----------------------------------------------------------
echo "\n--- Section 6: Commercial Scope Protection ---\n";
$activeCount = (int) $db->query("SELECT COUNT(*) FROM products WHERE status = 'published'")->fetchColumn();
assertCondition($activeCount <= 50, "Strict commercial barrier: active products count ({$activeCount}) does not exceed 50");

// -----------------------------------------------------------
// FINAL SUMMARY
// -----------------------------------------------------------
echo "\n======================================================\n";
echo " STEP 27 TEST RESULTS SUMMARY                         \n";
echo "======================================================\n";
echo "  Total Tests Passed: {$testsPassed}\n";
echo "  Total Tests Failed: {$testsFailed}\n";

if ($testsFailed === 0) {
    echo "  >>> SUCCESS: ALL TESTS PASSED (100% GREEN) <<<\n";
    echo "======================================================\n";
    exit(0);
} else {
    echo "  >>> FAILURE: SOME TESTS FAILED <<<\n";
    echo "======================================================\n";
    exit(1);
}
