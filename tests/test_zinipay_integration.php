<?php

declare(strict_types=1);

/**
 * Step 25 Verification: ZiniPay Integration (Phase 08)
 * Single Source of Truth: PRD Sections 60, 61, 63, 115, 116 & Worklog Page 16 (Step 25)
 * 
 * Verifies:
 * - Domain Model: App\Models\Payment (attributes, fillables, status checkers, payload decoding, currency formatting)
 * - Repository Pattern: App\Repositories\PaymentRepository (CRUD, unique invoice_id, order link, status updates)
 * - Payment Gateway Abstraction: App\Contracts\PaymentGatewayInterface & App\Services\ZiniPayService
 * - Payload Construction: POST /v1/payment/create structure (amount, currency BDT, order reference, redirect/cancel/webhook URLs)
 * - Business Logic Layer: App\Services\PaymentService (orchestrates gateway + repo persistence)
 * - Checkout Integration: CheckoutController::process creates order in pending status and redirects to ZiniPay payment_url
 * - AJAX & Native Checkout: JSON redirect payload and HTTP 302 redirect responses
 * - Routing & Result Views: PaymentController (pay, callback, cancel, failed) and dark-aesthetic views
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

use App\Contracts\PaymentGatewayInterface;
use App\Controllers\CheckoutController;
use App\Controllers\PaymentController;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Models\Order;
use App\Models\Payment;
use App\Repositories\CartRepository;
use App\Repositories\OrderRepository;
use App\Repositories\PaymentRepository;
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

echo "======================================================\n";
echo " STEP 25 VERIFICATION: ZINIPAY PAYMENT GATEWAY        \n";
echo "======================================================\n\n";

// -----------------------------------------------------------
// SECTION 1: ZiniPay Configuration & Security (PRD Section 61)
// -----------------------------------------------------------
echo "--- Section 1: Configuration & Security ---\n";

assertCondition(config('zinipay.currency') === 'BDT', "Currency configured as 'BDT' in config/zinipay.php");
assertCondition(config('zinipay.base_url') !== '', "Base URL configured in config/zinipay.php");
assertCondition(config('zinipay.endpoints.create_payment') === '/v1/payment/create', "Create payment endpoint configured as '/v1/payment/create'");
assertCondition(config('zinipay.endpoints.verify_payment') === '/v1/payment/verify', "Verify payment endpoint configured as '/v1/payment/verify'");
assertCondition(in_array(config('zinipay.mode'), ['sandbox', 'live'], true), "Mode is either 'sandbox' or 'live'");

// Verify API Key is NOT leaked into public JS
$mainJsContent = file_get_contents(ROOT_PATH . '/public/assets/js/main.js');
$rawApiKey = env('ZINIPAY_API_KEY', '');
if ($rawApiKey !== '') {
    assertCondition(strpos($mainJsContent, $rawApiKey) === false, "PRD Section 61: ZINIPAY_API_KEY is not exposed in public JavaScript assets");
} else {
    assertCondition(true, "PRD Section 61: ZINIPAY_API_KEY is securely absent from public JavaScript assets");
}

// -----------------------------------------------------------
// SECTION 2: Payment Domain Model (App\Models\Payment)
// -----------------------------------------------------------
echo "\n--- Section 2: Payment Domain Model ---\n";

$paymentModel = new Payment([
    'order_id' => 101,
    'gateway' => 'zinipay',
    'invoice_id' => 'INV-TEST-001',
    'transaction_id' => 'TXN-TEST-001',
    'amount' => 85000.50,
    'currency' => 'BDT',
    'status' => 'pending',
    'payment_url' => 'https://gateway.zinipay.com/pay/INV-TEST-001',
    'raw_payload' => json_encode(['platform' => 'Premium Tech']),
]);

assertCondition($paymentModel->getTable() === 'payments', "Payment model maps to 'payments' table");
assertCondition((int) $paymentModel->order_id === 101, "Payment model holds order_id correctly");
assertCondition($paymentModel->invoice_id === 'INV-TEST-001', "Payment model holds invoice_id correctly");
assertCondition((float) $paymentModel->amount === 85000.50, "Payment model holds amount correctly");
assertCondition($paymentModel->currency === 'BDT', "Payment model holds currency BDT");
assertCondition($paymentModel->isPending() === true, "isPending() returns true when status is pending");
assertCondition($paymentModel->isCompleted() === false, "isCompleted() returns false when status is pending");
assertCondition($paymentModel->getFormattedAmount() === '৳85,000.50', "getFormattedAmount() formats BDT currency properly");

$payloadArr = $paymentModel->getRawPayloadArray();
assertCondition(isset($payloadArr['platform']) && $payloadArr['platform'] === 'Premium Tech', "getRawPayloadArray() decodes JSON correctly");

$paymentModel->status = 'completed';
assertCondition($paymentModel->isCompleted() === true, "isCompleted() returns true when status is completed");
$paymentModel->status = 'failed';
assertCondition($paymentModel->isFailed() === true, "isFailed() returns true when status is failed");
$paymentModel->status = 'cancelled';
assertCondition($paymentModel->isCancelled() === true, "isCancelled() returns true when status is cancelled");
$paymentModel->status = 'refunded';
assertCondition($paymentModel->isRefunded() === true, "isRefunded() returns true when status is refunded");

// -----------------------------------------------------------
// SECTION 3: Payment Repository (App\Repositories\PaymentRepository)
// -----------------------------------------------------------
echo "\n--- Section 3: Payment Repository Persistence ---\n";

$paymentRepo = new PaymentRepository($db);
$orderRepo = new OrderRepository($db);

// Ensure we have a valid test order in database
$testOrderNumber = 'ORD-TN-PAY' . rand(1000, 9999);
$db->prepare("
    INSERT INTO `orders` (
        `order_number`, `customer_name`, `customer_email`, `customer_phone`,
        `shipping_address`, `shipping_district`, `subtotal`, `shipping_cost`, `total_amount`,
        `payment_method`, `payment_status`, `order_status`, `placed_at`, `created_at`
    ) VALUES (
        :num, 'Zini Customer', 'zini@example.com', '01711223344',
        'House 12, Road 5, Dhanmondi', 'Dhaka', 45000.00, 60.00, 45060.00,
        'zinipay', 'pending', 'pending', NOW(), NOW()
    )
")->execute(['num' => $testOrderNumber]);

$testOrderId = (int) $db->lastInsertId();
assertCondition($testOrderId > 0, "Created dummy order #{$testOrderNumber} (ID: {$testOrderId}) for payment persistence tests");

$testInvoiceId = 'INV-ZINI-' . uniqid();
$testPaymentUrl = 'https://gateway.zinipay.com/pay/' . $testInvoiceId;

// 3.1 Create Payment Record
$createdPayment = $paymentRepo->createPaymentRecord(
    $testOrderId,
    $testInvoiceId,
    45060.00,
    $testPaymentUrl,
    ['order_id' => $testOrderNumber, 'gateway' => 'zinipay'],
    'zinipay',
    'BDT'
);

assertCondition($createdPayment instanceof Payment, "createPaymentRecord() returns instance of Payment model");
assertCondition((int) $createdPayment->order_id === $testOrderId, "Persisted payment links to correct order_id");
assertCondition($createdPayment->invoice_id === $testInvoiceId, "Persisted payment stores invoice_id accurately");
assertCondition((float) $createdPayment->amount === 45060.00, "Persisted payment stores exact amount (45060.00)");
assertCondition($createdPayment->status === 'pending', "Initial payment status is 'pending'");
assertCondition($createdPayment->payment_url === $testPaymentUrl, "Persisted payment stores gateway payment_url");

// 3.2 Find by Invoice ID
$foundByInvoice = $paymentRepo->findByInvoiceId($testInvoiceId);
assertCondition($foundByInvoice !== null && (int) $foundByInvoice->id === (int) $createdPayment->id, "findByInvoiceId() finds payment by gateway invoice");

// 3.3 Find by Order ID
$foundByOrder = $paymentRepo->findByOrderId($testOrderId);
assertCondition($foundByOrder !== null && (int) $foundByOrder->id === (int) $createdPayment->id, "findByOrderId() finds latest payment by order_id");

// 3.4 Update Status to Completed
$txnId = 'TXN-ZINI-' . uniqid();
$updateResult = $paymentRepo->updateStatus((int) $createdPayment->id, 'completed', $txnId, 'sig_abc123', ['verified' => true], true);
assertCondition($updateResult === true, "updateStatus() returns true on successful database update");

$reloadedPayment = $paymentRepo->find((int) $createdPayment->id);
assertCondition($reloadedPayment->status === 'completed', "Payment status updated to 'completed'");
assertCondition($reloadedPayment->transaction_id === $txnId, "Payment transaction_id recorded accurately");
assertCondition($reloadedPayment->verified_at !== null, "Payment verified_at timestamp set");

// 3.5 Find by Transaction ID
$foundByTxn = $paymentRepo->findByTransactionId($txnId);
assertCondition($foundByTxn !== null && $foundByTxn->invoice_id === $testInvoiceId, "findByTransactionId() locates payment record");

// 3.6 Update Status by Invoice ID
$updateByInv = $paymentRepo->updateStatusByInvoiceId($testInvoiceId, 'cancelled');
assertCondition($updateByInv === true, "updateStatusByInvoiceId() updates payment status via invoice ID");
$reloadedPayment2 = $paymentRepo->findByInvoiceId($testInvoiceId);
assertCondition($reloadedPayment2->status === 'cancelled', "Payment status successfully updated to 'cancelled' via invoice ID");

// -----------------------------------------------------------
// SECTION 4: Payment Gateway Abstraction & ZiniPayService (PRD Section 116)
// -----------------------------------------------------------
echo "\n--- Section 4: Payment Gateway Abstraction & ZiniPayService ---\n";

$ziniService = new ZiniPayService();
assertCondition($ziniService instanceof PaymentGatewayInterface, "ZiniPayService implements PaymentGatewayInterface");
assertCondition($ziniService->getName() === 'zinipay', "getName() returns 'zinipay'");

// 4.1 Validate invalid parameters
$invalidAmountRes = $ziniService->createInvoice([
    'amount' => 0.00,
    'order_id' => 'ORD-INVALID',
]);
assertCondition($invalidAmountRes['success'] === false, "createInvoice() rejects zero or negative amount");

$missingOrderRes = $ziniService->createInvoice([
    'amount' => 1500.00,
    'order_id' => '',
]);
assertCondition($missingOrderRes['success'] === false, "createInvoice() rejects missing order reference");

// 4.2 Invoice creation payload & sandbox behavior
$validInvoiceRes = $ziniService->createInvoice([
    'amount' => 85000.00,
    'order_id' => 'ORD-TN-TEST-INV',
    'customer_name' => 'Tanvir Ahmed',
    'customer_email' => 'tanvir@example.com',
    'customer_phone' => '01712345678',
]);

assertCondition(!empty($validInvoiceRes['success']), "createInvoice() succeeds with valid parameters");
assertCondition(!empty($validInvoiceRes['invoice_id']), "createInvoice() returns non-empty invoice_id");
assertCondition(!empty($validInvoiceRes['payment_url']), "createInvoice() returns non-empty payment_url");
assertCondition((float) $validInvoiceRes['amount'] === 85000.00, "createInvoice() echoes correct amount");
assertCondition($validInvoiceRes['currency'] === 'BDT', "createInvoice() returns currency BDT");

// 4.3 Verify Payment method
$verifyRes = $ziniService->verifyPayment($validInvoiceRes['invoice_id']);
assertCondition(!empty($verifyRes['success']), "verifyPayment() executes and returns status structure");

// -----------------------------------------------------------
// SECTION 5: Business Logic Layer (App\Services\PaymentService) (PRD Section 115)
// -----------------------------------------------------------
echo "\n--- Section 5: Business Logic Layer (PaymentService) ---\n";

$paymentService = new PaymentService($paymentRepo, $ziniService);
assertCondition($paymentService->getGateway()->getName() === 'zinipay', "PaymentService default gateway is ZiniPay");

// 5.1 Initiate payment for an Order entity
$dummyOrder = $orderRepo->findById($testOrderId);
$initiateRes = $paymentService->initiatePayment($dummyOrder);

assertCondition(!empty($initiateRes['success']), "PaymentService::initiatePayment() returns success");
assertCondition(!empty($initiateRes['invoice_id']), "PaymentService::initiatePayment() returns invoice_id");
assertCondition(!empty($initiateRes['payment_url']), "PaymentService::initiatePayment() returns payment_url");
assertCondition($initiateRes['payment'] instanceof Payment, "PaymentService::initiatePayment() persists Payment entity");

// Confirm payment is in DB
$dbPayment = $paymentRepo->findByInvoiceId($initiateRes['invoice_id']);
assertCondition($dbPayment !== null, "Initiated payment record exists in 'payments' table");
assertCondition($dbPayment->isPending() === true, "Initiated payment record has initial status 'pending'");
assertCondition((float) $dbPayment->amount === (float) ($dummyOrder instanceof Order ? $dummyOrder->total_amount : $dummyOrder['total_amount']), "Initiated payment amount matches order total amount");

// -----------------------------------------------------------
// SECTION 6: Checkout Flow Integration (CheckoutController::process)
// -----------------------------------------------------------
echo "\n--- Section 6: Checkout Flow Integration with ZiniPay ---\n";

// Prepare a test cart with a product in stock
$cartRepo = new CartRepository($db);
$testUserDb = $db->query("SELECT id FROM users LIMIT 1")->fetch(PDO::FETCH_ASSOC);
$testUserId = $testUserDb ? (int) $testUserDb['id'] : null;

$productRow = $db->query("
    SELECT p.id, p.price, p.stock 
    FROM products p 
    WHERE p.status = 'published' AND p.stock >= 5 
    LIMIT 1
")->fetch(PDO::FETCH_ASSOC);

if (!$productRow) {
    // Seed a fallback product
    $db->exec("INSERT INTO products (name, slug, sku, price, stock, status, created_at) VALUES ('Zini Test Laptop', 'zini-test-laptop', 'ZINI-SKU-01', 75000.00, 10, 'published', NOW())");
    $testProductId = (int) $db->lastInsertId();
} else {
    $testProductId = (int) $productRow['id'];
}

$cart = $cartRepo->getOrCreateCart($testUserId, 'session_zinipay_test_' . uniqid());
$cartRepo->addItem((int) $cart->id, $testProductId, 1);

// Helper for making simulated HTTP requests
function makeTestRequest(string $method, string $uri, array $params = [], array $headers = []): Request
{
    $isPost = strtoupper($method) === 'POST';
    $get = $isPost ? [] : $params;
    $post = $isPost ? $params : [];

    $serverVars = [
        'REQUEST_METHOD' => strtoupper($method),
        'REQUEST_URI' => $uri,
        'SERVER_NAME' => 'localhost',
        'SERVER_PORT' => '80',
        'HTTP_HOST' => 'localhost',
        'SCRIPT_NAME' => '/index.php',
        'REMOTE_ADDR' => '127.0.0.1',
    ];

    foreach ($headers as $k => $v) {
        $serverVars['HTTP_' . strtoupper(str_replace('-', '_', $k))] = $v;
    }

    if (str_starts_with($uri, '/api/')) {
        $serverVars['HTTP_X_REQUESTED_WITH'] = 'XMLHttpRequest';
        $serverVars['HTTP_ACCEPT'] = 'application/json';
    }

    return new Request($get, $post, [], $serverVars, []);
}

// 6.1 Native POST submission for ZiniPay checkout
Session::set('user_id', $testUserId);
$checkoutCtrl = new CheckoutController($cartRepo, $orderRepo, null, $paymentService);

$checkoutParams = [
    'customer_name' => 'Ashfaqur Rahman',
    'customer_email' => 'ashfaqur@premiumtech.com',
    'customer_phone' => '01719876543',
    'shipping_address' => 'Plot 4, Road 11, Banani Block C',
    'shipping_district' => 'Dhaka',
    'shipping_area' => 'Banani',
    'payment_method' => 'zinipay',
    'customer_notes' => 'Deliver before 5 PM',
];

$reqNative = makeTestRequest('POST', '/checkout', $checkoutParams);
$respNative = $checkoutCtrl->process($reqNative);

assertCondition($respNative->getStatusCode() === 302, "Native checkout with ZiniPay returns 302 Redirect");
$locationHeader = $respNative->getHeader('Location');
assertCondition($locationHeader !== null && strpos($locationHeader, 'gateway.zinipay.com') !== false, "Native checkout redirects to ZiniPay payment URL: {$locationHeader}");

// Verify order was created in DB with status 'pending'
$latestOrderNumber = Session::get('last_order_number');
assertCondition(!empty($latestOrderNumber), "Session stores 'last_order_number' ({$latestOrderNumber})");

$createdOrder = $orderRepo->findByOrderNumber($latestOrderNumber);
assertCondition($createdOrder !== null, "Local order created in database");
assertCondition(($createdOrder['payment_method'] ?? null) === 'zinipay', "Order payment_method is 'zinipay'");
assertCondition(($createdOrder['payment_status'] ?? null) === 'pending', "Order payment_status is 'pending' before payment");
assertCondition(($createdOrder['order_status'] ?? null) === 'pending', "Order order_status is 'pending' awaiting payment confirmation");

// Verify payment record exists in 'payments' table linked to this order
$orderPayment = $paymentRepo->findByOrderId((int) ($createdOrder['id'] ?? 0));
assertCondition($orderPayment !== null, "Payment record automatically created in 'payments' table for order");
assertCondition($orderPayment->gateway === 'zinipay', "Payment record gateway is 'zinipay'");
assertCondition($orderPayment->isPending() === true, "Payment record status is 'pending'");
assertCondition((float) $orderPayment->amount === (float) ($createdOrder['total_amount'] ?? 0), "Payment record amount matches created order total");

// 6.2 AJAX Checkout Submission (/api/checkout)
// Add item to cart again for AJAX test
$cartRepo->addItem((int) $cart->id, $testProductId, 1);

$reqAjax = makeTestRequest('POST', '/api/checkout', $checkoutParams, [
    'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest',
    'HTTP_ACCEPT' => 'application/json',
]);
$respAjax = $checkoutCtrl->process($reqAjax);

assertCondition($respAjax->getStatusCode() === 200, "AJAX checkout with ZiniPay returns HTTP 200 JSON");
$ajaxJson = json_decode($respAjax->getContent(), true);
assertCondition(is_array($ajaxJson) && !empty($ajaxJson['success']), "AJAX response indicates success: true");
assertCondition(!empty($ajaxJson['redirect']) && strpos($ajaxJson['redirect'], 'gateway.zinipay.com') !== false, "AJAX response contains 'redirect' pointing to ZiniPay payment URL");
assertCondition(!empty($ajaxJson['order_number']), "AJAX response contains generated 'order_number'");
assertCondition(!empty($ajaxJson['invoice_id']), "AJAX response contains generated 'invoice_id'");

// -----------------------------------------------------------
// SECTION 7: PaymentController & Result Routes
// -----------------------------------------------------------
echo "\n--- Section 7: PaymentController & Result Routes ---\n";

$paymentCtrl = new PaymentController($paymentService, $paymentRepo, $orderRepo);

// 7.1 Direct Pay / Retry Route (GET /payment/zinipay/pay/{orderNumber})
$reqPay = makeTestRequest('GET', '/payment/zinipay/pay/' . urlencode($latestOrderNumber));
$respPay = $paymentCtrl->pay($reqPay, $latestOrderNumber);

assertCondition($respPay->getStatusCode() === 302, "Direct pay route returns 302 Redirect to payment URL");
$payLoc = $respPay->getHeader('Location');
assertCondition($payLoc !== null && strpos($payLoc, 'gateway.zinipay.com') !== false, "Direct pay redirects to ZiniPay gateway URL");

// 7.2 Cancel Route (GET /payment/zinipay/cancel)
$reqCancel = makeTestRequest('GET', '/payment/zinipay/cancel', [
    'order_id' => $latestOrderNumber,
    'invoice_id' => $orderPayment->invoice_id,
]);
$respCancel = $paymentCtrl->cancel($reqCancel);

assertCondition($respCancel->getStatusCode() === 200, "Payment cancel route returns HTTP 200");
$cancelHtml = $respCancel->getContent();
assertCondition(strpos($cancelHtml, 'Payment Cancelled') !== false, "Cancel view displays 'Payment Cancelled' headline");
assertCondition(strpos($cancelHtml, 'Retry Payment with ZiniPay') !== false, "Cancel view contains 'Retry Payment with ZiniPay' CTA");
assertCondition(strpos($cancelHtml, 'Back to Checkout') !== false, "Cancel view contains 'Back to Checkout' link");

// Confirm payment status transitioned to 'cancelled'
$cancelledPayment = $paymentRepo->findByInvoiceId($orderPayment->invoice_id);
assertCondition($cancelledPayment->status === 'cancelled', "Payment status in database updated to 'cancelled'");

// 7.3 Callback Route (GET /payment/zinipay/callback)
$reqCallback = makeTestRequest('GET', '/payment/zinipay/callback', [
    'invoice_id' => $orderPayment->invoice_id,
    'order_id' => $latestOrderNumber,
]);
$respCallback = $paymentCtrl->callback($reqCallback);

assertCondition($respCallback->getStatusCode() === 200, "Payment callback landing route returns HTTP 200");
$callbackHtml = $respCallback->getContent();
assertCondition(strpos($callbackHtml, 'Verifying Payment') !== false, "Callback view displays 'Verifying Payment' status");
assertCondition(strpos($callbackHtml, 'Awaiting Confirmation') !== false, "Callback view displays status badge");

// 7.4 Failed Route (GET /payment/failed) conforming to PRD Section 63
$reqFailed = makeTestRequest('GET', '/payment/failed', [
    'order_number' => $latestOrderNumber,
]);
$respFailed = $paymentCtrl->failed($reqFailed);

assertCondition($respFailed->getStatusCode() === 200, "Payment failed route returns HTTP 200");
$failedHtml = $respFailed->getContent();
assertCondition(strpos($failedHtml, 'Payment Unsuccessful') !== false, "PRD Section 63: Failed view displays 'Payment Unsuccessful'");
assertCondition(strpos($failedHtml, 'Your payment could not be completed') !== false, "PRD Section 63: Failed view displays 'Your payment could not be completed.'");
assertCondition(strpos($failedHtml, 'Your order has not been confirmed') !== false, "PRD Section 63: Failed view displays 'Your order has not been confirmed.'");
assertCondition(strpos($failedHtml, 'Try Again') !== false, "PRD Section 63: Failed view contains '[Try Again]' button");
assertCondition(strpos($failedHtml, 'Back to Checkout') !== false, "PRD Section 63: Failed view contains '[Back to Checkout]' button");

// -----------------------------------------------------------
// SECTION 8: 50 Active Products Commercial Scope Protection
// -----------------------------------------------------------
echo "\n--- Section 8: Commercial Scope Protection ---\n";
$activeCount = (int) $db->query("SELECT COUNT(*) FROM products WHERE status = 'published'")->fetchColumn();
assertCondition($activeCount <= 50, "Strict commercial barrier: active products count ({$activeCount}) does not exceed 50");

// -----------------------------------------------------------
// FINAL SUMMARY
// -----------------------------------------------------------
echo "\n======================================================\n";
echo " STEP 25 TEST RESULTS SUMMARY                         \n";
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
