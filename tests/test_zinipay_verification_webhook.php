<?php

declare(strict_types=1);

/**
 * Step 26 Verification: ZiniPay Payment Verification & Webhook (Phase 08)
 * Single Source of Truth: PRD Sections 60, 61, 63, 115, 116, 146 & Worklog Page 16–17 (Step 26)
 * 
 * Verifies:
 * - Webhook Endpoint: POST /api/payment/zinipay/webhook
 * - Cryptographic HMAC-SHA256 Signature Validation (x-zinipay-signature)
 * - Payment Verification: POST /v1/payment/verify backend integration
 * - Amount Verification: Strict match between gateway invoice amount and order total amount
 * - Order Reference Verification: Matching invoice order_id with local order_number
 * - Duplicate Transaction / Webhook Protection (Idempotency Barrier):
 *     - Duplicate webhook does NOT double-deduct stock
 *     - Duplicate transaction_id does NOT double-fulfill
 * - Order Fulfillment Flow:
 *     - Payment status transitions: pending -> completed
 *     - Order status transitions: pending -> confirmed, payment_status -> paid
 *     - Stock reduction for all line items (variants + main products + inventory table)
 *     - Audit trail logging (inventory_logs & order_status_history)
 * - Failed & Cancelled Payment Handling (status -> failed, zero stock deduction)
 * - User Browser Callback Verification:
 *     - GET /payment/zinipay/callback auto-verifies invoice and redirects to /order-success/{orderNumber}
 * - Commercial Scope Barrier: Max 50 active products respected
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

use App\Controllers\PaymentController;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Models\Payment;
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
        $serverVars['CONTENT_TYPE'] = 'application/json';
    }

    return new Request($get, $post, [], $serverVars, []);
}

echo "======================================================\n";
echo " STEP 26 VERIFICATION: PAYMENT VERIFICATION & WEBHOOK \n";
echo "======================================================\n\n";

$paymentRepo = new PaymentRepository($db);
$orderRepo = new OrderRepository($db);
$ziniService = new ZiniPayService();
$paymentService = new PaymentService($paymentRepo, $ziniService, $orderRepo);
$paymentCtrl = new PaymentController($paymentService, $paymentRepo, $orderRepo);

$webhookSecret = (string) config('zinipay.webhook_secret', 'test_webhook_secret_placeholder');

// -----------------------------------------------------------
// SECTION 1: Webhook HMAC Signature Validation (PRD Section 61)
// -----------------------------------------------------------
echo "--- Section 1: Webhook Signature Validation ---\n";

$samplePayload = json_encode([
    'event' => 'payment.completed',
    'invoice_id' => 'INV-SIG-TEST',
    'status' => 'completed',
]);

$validHmac = hash_hmac('sha256', $samplePayload, $webhookSecret);
$tamperedHmac = 'invalid_tampered_signature_hex_1234567890';

assertCondition(
    $ziniService->validateWebhookSignature($samplePayload, $validHmac) === true,
    "Valid HMAC-SHA256 signature passes validation"
);

assertCondition(
    $ziniService->validateWebhookSignature($samplePayload, $tamperedHmac) === false,
    "Tampered HMAC signature is strictly rejected"
);

assertCondition(
    $ziniService->validateWebhookSignature($samplePayload, '') === false,
    "Empty signature is rejected"
);

// Webhook Controller HTTP 401 on Invalid Signature
$reqBadSig = makeTestRequest('POST', '/api/payment/zinipay/webhook', [
    'invoice_id' => 'INV-UNKNOWN',
    'status' => 'completed',
], [
    'x-zinipay-signature' => 'forged_signature_token',
]);
$respBadSig = $paymentCtrl->webhook($reqBadSig);
assertCondition(
    $respBadSig->getStatusCode() === 401,
    "Webhook endpoint returns HTTP 401 Unauthorized on forged signature"
);

// -----------------------------------------------------------
// SECTION 2: Successful Webhook Payment Flow & Stock Deduction
// -----------------------------------------------------------
echo "\n--- Section 2: Successful Webhook Flow & Stock Deduction ---\n";

// 2.1 Prepare a test product with known stock
$initStock = 20;
$db->prepare("
    INSERT INTO `products` (
        `name`, `slug`, `sku`, `price`, `stock`, `status`, `created_at`
    ) VALUES (
        'ZiniPay Webhook RTX 5080', :slug, :sku, 125000.00, :stock, 'published', NOW()
    )
")->execute([
    'slug' => 'zinipay-rtx-5080-' . uniqid(),
    'sku' => 'GPU-5080-' . uniqid(),
    'stock' => $initStock,
]);
$webhookProductId = (int) $db->lastInsertId();

// 2.2 Create an order with line items in pending state
$webhookOrderNum = 'ORD-TN-WH' . rand(10000, 99999);
$db->prepare("
    INSERT INTO `orders` (
        `order_number`, `customer_name`, `customer_email`, `customer_phone`,
        `shipping_address`, `shipping_district`, `subtotal`, `shipping_cost`, `total_amount`,
        `payment_method`, `payment_status`, `order_status`, `placed_at`, `created_at`
    ) VALUES (
        :num, 'Fahim Morshed', 'fahim@example.com', '01811223344',
        'Road 12, Uttara Sector 4', 'Dhaka', 250000.00, 0.00, 250000.00,
        'zinipay', 'pending', 'pending', NOW(), NOW()
    )
")->execute(['num' => $webhookOrderNum]);
$webhookOrderId = (int) $db->lastInsertId();

// Attach 2 items to this order (2 x 125,000 = 250,000)
$orderedQty = 2;
$db->prepare("
    INSERT INTO `order_items` (
        `order_id`, `product_id`, `product_name`, `sku`, `price`, `quantity`, `subtotal`, `created_at`
    ) VALUES (
        :order_id, :product_id, 'ZiniPay Webhook RTX 5080', 'GPU-5080-TEST', 125000.00, :qty, 250000.00, NOW()
    )
")->execute([
    'order_id' => $webhookOrderId,
    'product_id' => $webhookProductId,
    'qty' => $orderedQty,
]);

// Create pending payment record
$webhookInvoiceId = 'INV-SBX-WH-' . uniqid();
$paymentRepo->createPaymentRecord(
    $webhookOrderId,
    $webhookInvoiceId,
    250000.00,
    'https://gateway.zinipay.com/pay/' . $webhookInvoiceId,
    ['order_number' => $webhookOrderNum],
    'zinipay',
    'BDT'
);

$webhookTxnId = 'TXN-WH-' . uniqid();
$webhookPayload = [
    'invoice_id' => $webhookInvoiceId,
    'transaction_id' => $webhookTxnId,
    'status' => 'completed',
    'amount' => 250000.00,
    'order_id' => $webhookOrderNum,
];
$rawWebhookJson = json_encode($webhookPayload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
$webhookSig = hash_hmac('sha256', $rawWebhookJson, $webhookSecret);

// Dispatch Webhook Request
$reqWebhook = makeTestRequest('POST', '/api/payment/zinipay/webhook', $webhookPayload, [
    'x-zinipay-signature' => $webhookSig,
]);
$respWebhook = $paymentCtrl->webhook($reqWebhook);

assertCondition($respWebhook->getStatusCode() === 200, "Successful webhook returns HTTP 200 OK");
$webhookResData = json_decode($respWebhook->getContent(), true);
assertCondition(!empty($webhookResData['success']), "Webhook response contains success: true");

// 2.3 Verify Database State Transitions
$updatedOrder = $orderRepo->findById($webhookOrderId);
assertCondition(in_array($updatedOrder['payment_status'], ['completed', 'paid'], true), "Order payment_status transitioned to 'completed'");
assertCondition($updatedOrder['order_status'] === 'confirmed', "Order order_status transitioned to 'confirmed'");

$updatedPayment = $paymentRepo->findByInvoiceId($webhookInvoiceId);
assertCondition($updatedPayment->status === 'completed', "Payment record status transitioned to 'completed'");
assertCondition($updatedPayment->transaction_id === $webhookTxnId, "Payment record stores transaction_id accurately");
assertCondition($updatedPayment->verified_at !== null, "Payment verified_at timestamp set");

// 2.4 Verify Stock Deduction Barrier
$remStock = (int) $db->query("SELECT stock FROM products WHERE id = {$webhookProductId}")->fetchColumn();
$expectedRemStock = $initStock - $orderedQty;
assertCondition($remStock === $expectedRemStock, "Stock accurately reduced from {$initStock} to {$remStock} (-{$orderedQty})");

// 2.5 Verify Inventory Audit Logs
$invLog = $db->query("SELECT * FROM inventory_logs WHERE order_id = {$webhookOrderId} AND product_id = {$webhookProductId}")->fetch(PDO::FETCH_ASSOC);
assertCondition($invLog !== false, "Inventory audit log entry recorded");
assertCondition((int) $invLog['quantity_change'] === -$orderedQty, "Inventory log reflects -{$orderedQty} quantity change");
assertCondition($invLog['change_type'] === 'sale', "Inventory log change_type is 'sale'");

// 2.6 Verify Order Status History Log
$historyLogs = $db->query("SELECT * FROM order_status_history WHERE order_id = {$webhookOrderId} ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
assertCondition(!empty($historyLogs), "Order status history entry created");
assertCondition($historyLogs[0]['status'] === 'confirmed', "History log marks status 'confirmed'");

// -----------------------------------------------------------
// SECTION 3: Duplicate Webhook Protection (Idempotency Barrier)
// -----------------------------------------------------------
echo "\n--- Section 3: Duplicate Webhook Protection (Idempotency) ---\n";

// Re-send the exact same webhook payload
$respDuplicate = $paymentCtrl->webhook($reqWebhook);

assertCondition($respDuplicate->getStatusCode() === 200, "Duplicate webhook returns HTTP 200 OK");
$dupData = json_decode($respDuplicate->getContent(), true);
assertCondition(!empty($dupData['duplicate']), "Duplicate webhook detected and acknowledged (duplicate: true)");

// Verify Stock was NOT deducted a second time
$stockAfterDuplicate = (int) $db->query("SELECT stock FROM products WHERE id = {$webhookProductId}")->fetchColumn();
assertCondition($stockAfterDuplicate === $expectedRemStock, "Idempotency barrier: stock was NOT deducted again (remains {$stockAfterDuplicate})");

// Verify No Duplicate Inventory Logs Created
$invLogCount = (int) $db->query("SELECT COUNT(*) FROM inventory_logs WHERE order_id = {$webhookOrderId}")->fetchColumn();
assertCondition($invLogCount === 1, "Idempotency barrier: exactly 1 inventory log exists, no duplicates created");

// -----------------------------------------------------------
// SECTION 4: Amount Mismatch Protection (PRD Section 61 & 146)
// -----------------------------------------------------------
echo "\n--- Section 4: Amount Mismatch Protection ---\n";

// Order requires 50,000, but gateway invoice is tagged _MISMATCH_
$mismatchOrderNum = 'ORD-TN-MIS' . rand(10000, 99999);
$db->prepare("
    INSERT INTO `orders` (
        `order_number`, `customer_name`, `customer_email`, `customer_phone`,
        `shipping_address`, `shipping_district`, `subtotal`, `shipping_cost`, `total_amount`,
        `payment_method`, `payment_status`, `order_status`, `placed_at`, `created_at`
    ) VALUES (
        :num, 'Mismatch User', 'mismatch@example.com', '01700112233',
        'Dhanmondi 27', 'Dhaka', 50000.00, 0.00, 50000.00,
        'zinipay', 'pending', 'pending', NOW(), NOW()
    )
")->execute(['num' => $mismatchOrderNum]);
$mismatchOrderId = (int) $db->lastInsertId();

$mismatchInvoiceId = 'INV-SBX-MIS-' . uniqid() . '_MISMATCH_';
$paymentRepo->createPaymentRecord($mismatchOrderId, $mismatchInvoiceId, 50000.00, 'https://gateway.zinipay.com/pay/' . $mismatchInvoiceId);

$mismatchPayload = [
    'invoice_id' => $mismatchInvoiceId,
    'transaction_id' => 'TXN-MIS-' . uniqid(),
    'status' => 'completed',
    'amount' => 50000.00,
];
$mismatchJson = json_encode($mismatchPayload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
$mismatchSig = hash_hmac('sha256', $mismatchJson, $webhookSecret);

$reqMismatch = makeTestRequest('POST', '/api/payment/zinipay/webhook', $mismatchPayload, [
    'x-zinipay-signature' => $mismatchSig,
]);
$respMismatch = $paymentCtrl->webhook($reqMismatch);

assertCondition($respMismatch->getStatusCode() === 400, "Amount mismatch returns HTTP 400 Bad Request");
$mismatchOrderDb = $orderRepo->findById($mismatchOrderId);
assertCondition(!in_array($mismatchOrderDb['payment_status'], ['completed', 'paid'], true), "Order with amount mismatch is NOT marked paid");
$mismatchPaymentDb = $paymentRepo->findByInvoiceId($mismatchInvoiceId);
assertCondition($mismatchPaymentDb->status === 'failed', "Payment with amount mismatch marked 'failed'");

// -----------------------------------------------------------
// SECTION 5: Failed Payment Webhook Handling
// -----------------------------------------------------------
echo "\n--- Section 5: Failed Payment Handling ---\n";

$failedOrderNum = 'ORD-TN-FAIL' . rand(10000, 99999);
$db->prepare("
    INSERT INTO `orders` (
        `order_number`, `customer_name`, `customer_email`, `customer_phone`,
        `shipping_address`, `shipping_district`, `subtotal`, `shipping_cost`, `total_amount`,
        `payment_method`, `payment_status`, `order_status`, `placed_at`, `created_at`
    ) VALUES (
        :num, 'Failed User', 'fail@example.com', '01700998877',
        'Gulshan 2', 'Dhaka', 35000.00, 60.00, 35060.00,
        'zinipay', 'pending', 'pending', NOW(), NOW()
    )
")->execute(['num' => $failedOrderNum]);
$failedOrderId = (int) $db->lastInsertId();

$failedInvoiceId = 'INV-SBX-FAIL-' . uniqid();
$paymentRepo->createPaymentRecord($failedOrderId, $failedInvoiceId, 35060.00, 'https://gateway.zinipay.com/pay/' . $failedInvoiceId);

$failedPayload = [
    'invoice_id' => $failedInvoiceId,
    'status' => 'failed',
];
$failedJson = json_encode($failedPayload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
$failedSig = hash_hmac('sha256', $failedJson, $webhookSecret);

$reqFail = makeTestRequest('POST', '/api/payment/zinipay/webhook', $failedPayload, [
    'x-zinipay-signature' => $failedSig,
]);
$respFail = $paymentCtrl->webhook($reqFail);

assertCondition($respFail->getStatusCode() === 200, "Failed webhook handled with HTTP 200");
$failedOrderDb = $orderRepo->findById($failedOrderId);
assertCondition($failedOrderDb['payment_status'] === 'failed', "Order payment status transitioned to 'failed'");
$failedPaymentDb = $paymentRepo->findByInvoiceId($failedInvoiceId);
assertCondition($failedPaymentDb->status === 'failed', "Payment record status transitioned to 'failed'");

// -----------------------------------------------------------
// SECTION 6: Customer Browser Callback Auto-Verification & Redirect
// -----------------------------------------------------------
echo "\n--- Section 6: Customer Callback Auto-Verification ---\n";

// Order awaiting customer return from gateway
$cbOrderNum = 'ORD-TN-CB' . rand(10000, 99999);
$db->prepare("
    INSERT INTO `orders` (
        `order_number`, `customer_name`, `customer_email`, `customer_phone`,
        `shipping_address`, `shipping_district`, `subtotal`, `shipping_cost`, `total_amount`,
        `payment_method`, `payment_status`, `order_status`, `placed_at`, `created_at`
    ) VALUES (
        :num, 'Callback User', 'cb@example.com', '01711335577',
        'Mirpur DOHS', 'Dhaka', 95000.00, 0.00, 95000.00,
        'zinipay', 'pending', 'pending', NOW(), NOW()
    )
")->execute(['num' => $cbOrderNum]);
$cbOrderId = (int) $db->lastInsertId();

// Attach item with initial stock
$db->prepare("
    INSERT INTO `order_items` (
        `order_id`, `product_id`, `product_name`, `sku`, `price`, `quantity`, `subtotal`, `created_at`
    ) VALUES (
        :order_id, :product_id, 'Callback Item', 'CB-ITEM', 95000.00, 1, 95000.00, NOW()
    )
")->execute([
    'order_id' => $cbOrderId,
    'product_id' => $webhookProductId,
]);
$stockBeforeCb = (int) $db->query("SELECT stock FROM products WHERE id = {$webhookProductId}")->fetchColumn();

$cbInvoiceId = 'INV-SBX-CB-' . uniqid();
$paymentRepo->createPaymentRecord($cbOrderId, $cbInvoiceId, 95000.00, 'https://gateway.zinipay.com/pay/' . $cbInvoiceId);

// Customer lands on callback URL
$reqCb = makeTestRequest('GET', '/payment/zinipay/callback', [
    'invoice_id' => $cbInvoiceId,
    'order_id' => $cbOrderNum,
]);
$respCb = $paymentCtrl->callback($reqCb);

assertCondition($respCb->getStatusCode() === 302, "Customer callback triggers verification and returns 302 Redirect");
$cbLoc = $respCb->getHeader('Location');
assertCondition(
    $cbLoc !== null && strpos($cbLoc, '/order-success/' . $cbOrderNum) !== false,
    "Customer redirected to /order-success/{$cbOrderNum}: {$cbLoc}"
);

// Verify order is now paid and confirmed
$cbOrderDb = $orderRepo->findById($cbOrderId);
assertCondition(in_array($cbOrderDb['payment_status'], ['completed', 'paid'], true), "Callback verification marked order 'completed'");
assertCondition($cbOrderDb['order_status'] === 'confirmed', "Callback verification confirmed order");

// Verify stock was reduced by 1
$stockAfterCb = (int) $db->query("SELECT stock FROM products WHERE id = {$webhookProductId}")->fetchColumn();
assertCondition($stockAfterCb === $stockBeforeCb - 1, "Stock deducted from {$stockBeforeCb} to {$stockAfterCb}");

// -----------------------------------------------------------
// SECTION 7: Pending Payment Callback State
// -----------------------------------------------------------
echo "\n--- Section 7: Pending Payment Callback State ---\n";

$pendingOrderNum = 'ORD-TN-PND' . rand(10000, 99999);
$db->prepare("
    INSERT INTO `orders` (
        `order_number`, `customer_name`, `customer_email`, `customer_phone`,
        `shipping_address`, `shipping_district`, `subtotal`, `shipping_cost`, `total_amount`,
        `payment_method`, `payment_status`, `order_status`, `placed_at`, `created_at`
    ) VALUES (
        :num, 'Pending User', 'pending@example.com', '01711009988',
        'Mohakhali DOHS', 'Dhaka', 15000.00, 60.00, 15060.00,
        'zinipay', 'pending', 'pending', NOW(), NOW()
    )
")->execute(['num' => $pendingOrderNum]);
$pendingOrderId = (int) $db->lastInsertId();

$pendingInvoiceId = 'INV-SBX-PND-' . uniqid() . '_PENDING_';
$paymentRepo->createPaymentRecord($pendingOrderId, $pendingInvoiceId, 15060.00, 'https://gateway.zinipay.com/pay/' . $pendingInvoiceId);

$reqPnd = makeTestRequest('GET', '/payment/zinipay/callback', [
    'invoice_id' => $pendingInvoiceId,
    'order_id' => $pendingOrderNum,
]);
$respPnd = $paymentCtrl->callback($reqPnd);

assertCondition($respPnd->getStatusCode() === 200, "Pending callback returns HTTP 200 view");
$pndHtml = $respPnd->getContent();
assertCondition(strpos($pndHtml, 'Verifying Payment') !== false, "Pending callback view displays 'Verifying Payment'");
assertCondition(strpos($pndHtml, 'Awaiting Confirmation') !== false, "Pending callback view displays status badge");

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
echo " STEP 26 TEST RESULTS SUMMARY                         \n";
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
