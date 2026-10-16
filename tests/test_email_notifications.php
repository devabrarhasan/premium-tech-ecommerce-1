<?php

declare(strict_types=1);

/**
 * Test Suite: Phase 12 — Step 38: Email Notifications
 * Verification of PRD Section 103 (Email System), Worklog Page 23 (Step 38), and Non-Blocking Failure Handling.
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
date_default_timezone_set(config('app.timezone', 'Asia/Dhaka'));
\App\Core\Session::start();

$router = \App\Core\Router::getInstance();
require ROOT_PATH . '/routes/web.php';

use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Security\Csrf;
use App\Core\Session;
use App\Models\EmailLog;
use App\Models\Order;
use App\Repositories\EmailLogRepository;
use App\Repositories\OrderRepository;
use App\Repositories\ProductRepository;
use App\Repositories\UserRepository;
use App\Services\Mail\MailerInterface;
use App\Services\Mail\MailService;
use App\Services\Mail\SmtpMailer;
use App\Services\AuthService;
use App\Services\InventoryService;
use App\Services\PaymentService;
use App\Controllers\Admin\AdminEmailLogController;
use App\Controllers\Admin\AdminOrderController;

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

    $get = ($method === 'GET') ? array_merge($urlQuery, $params) : $urlQuery;
    $post = in_array($method, ['POST', 'PUT', 'PATCH', 'DELETE'], true) ? $params : [];

    $serverVars = [
        'REQUEST_METHOD' => strtoupper($method),
        'REQUEST_URI' => $uri,
        'HTTP_HOST' => 'localhost',
        'REMOTE_ADDR' => '127.0.0.1',
    ];

    foreach ($headers as $k => $v) {
        $serverVars['HTTP_' . strtoupper(str_replace('-', '_', $k))] = $v;
    }

    return new Request($get, $post, [], $serverVars, []);
}

echo "=== Test Suite: Phase 12 — Step 38: Email Notifications ===\n\n";

// =========================================================================
// SECTION 1: Database Schema & Migration 000007 Verification
// =========================================================================
echo "--- Section 1: Database Schema & Migration 000007 Verification ---\n";

$tableCheck = $db->query("SHOW TABLES LIKE 'email_logs'")->fetchColumn();
assertCondition(!empty($tableCheck), "Table 'email_logs' exists in database");

$columns = $db->query("DESCRIBE `email_logs`")->fetchAll(PDO::FETCH_COLUMN);
$expectedColumns = [
    'id', 'recipient_email', 'recipient_name', 'subject', 'template',
    'payload', 'status', 'error_message', 'sent_at', 'created_at'
];
$allColumnsPresent = empty(array_diff($expectedColumns, $columns));
assertCondition($allColumnsPresent, "Table 'email_logs' contains all required columns (" . implode(', ', $columns) . ")");

$indices = $db->query("SHOW INDEX FROM `email_logs`")->fetchAll(PDO::FETCH_ASSOC);
$indexNames = array_column($indices, 'Key_name');
assertCondition(in_array('idx_email_logs_recipient', $indexNames, true), "Index on 'recipient_email' exists");
assertCondition(in_array('idx_email_logs_template', $indexNames, true), "Index on 'template' exists");
assertCondition(in_array('idx_email_logs_status', $indexNames, true), "Index on 'status' exists");

// =========================================================================
// SECTION 2: Domain Model & Repository Operations
// =========================================================================
echo "\n--- Section 2: Domain Model & Repository Operations ---\n";

$emailLogRepo = new EmailLogRepository();

// Test Model instantiation
$testModel = new EmailLog([
    'id' => 999,
    'recipient_email' => 'customer@test.com',
    'recipient_name' => 'John Doe',
    'subject' => 'Test Notification',
    'template' => 'customer/welcome',
    'payload' => json_encode(['name' => 'John Doe']),
    'status' => 'sent',
    'sent_at' => date('Y-m-d H:i:s'),
    'created_at' => date('Y-m-d H:i:s'),
]);
assertCondition($testModel->isSent() === true, "EmailLog::isSent() returns true for status='sent'");
assertCondition($testModel->isFailed() === false, "EmailLog::isFailed() returns false for status='sent'");
assertCondition($testModel->getPayloadArray()['name'] === 'John Doe', "EmailLog::getPayloadArray() decodes payload JSON");
assertCondition(!empty($testModel->getFormattedSentAt()), "EmailLog::getFormattedSentAt() returns human readable date");

// Test Repository log creation
$loggedId = $emailLogRepo->logEmail(
    'test_audit@example.com',
    'Audit Tester',
    'Audit Subject Verification',
    'customer/welcome',
    ['plan' => 'enterprise'],
    'sent'
);
assertCondition($loggedId > 0, "EmailLogRepository::logEmail() successfully records log entry #{$loggedId}");

$fetchedLog = $emailLogRepo->findById($loggedId);
assertCondition($fetchedLog !== null, "findById({$loggedId}) retrieves created log");
assertCondition($fetchedLog->recipient_email === 'test_audit@example.com', "Recipient email matches logged value");
assertCondition($fetchedLog->isSent() === true, "Logged status is 'sent'");

// Test getStats
$stats = $emailLogRepo->getStats();
assertCondition(isset($stats['total'], $stats['sent'], $stats['failed'], $stats['simulated']), "getStats() returns total, sent, failed, simulated counts");
assertCondition($stats['total'] >= 1, "getStats()['total'] >= 1");
assertCondition($stats['sent'] >= 1, "getStats()['sent'] >= 1");

// Test countTotal and getLogs
$count = $emailLogRepo->countTotal(['template' => 'customer/welcome']);
assertCondition($count >= 1, "countTotal() filters accurately by template");

$logs = $emailLogRepo->getLogs(['search' => 'test_audit@example.com']);
assertCondition(count($logs) >= 1, "getLogs() filters accurately by search query");

// Cleanup test log
$deleted = $emailLogRepo->deleteLog($loggedId);
assertCondition($deleted === true, "deleteLog({$loggedId}) cleanly removes audit record");

// =========================================================================
// SECTION 3: Template Rendering for all 11 Email Types (PRD Section 103)
// =========================================================================
echo "\n--- Section 3: Template Rendering for all 11 Email Types ---\n";

$mailService = new MailService();

$dummyOrder = [
    'id' => 101,
    'order_number' => 'TN-998877',
    'customer_name' => 'Tahmid Rahman',
    'customer_email' => 'tahmid@techstore.test',
    'customer_phone' => '01711000111',
    'shipping_address' => 'House 42, Road 11, Banani',
    'shipping_district' => 'Dhaka',
    'payment_method' => 'zinipay',
    'payment_status' => 'paid',
    'subtotal' => 125000.00,
    'shipping_fee' => 0.00,
    'discount_amount' => 5000.00,
    'total_amount' => 120000.00,
];

$dummyItems = [
    [
        'product_name' => 'Apple MacBook Pro 16" M3 Max',
        'variant_name' => '36GB RAM / 1TB SSD',
        'quantity' => 1,
        'price' => 125000.00,
    ],
];

// 1. Customer Welcome
$welcomeHtml = $mailService->renderTemplate('customer/welcome', [
    'name' => 'Tahmid Rahman',
    'email' => 'tahmid@techstore.test',
]);
assertCondition(str_contains($welcomeHtml, 'Welcome to') && str_contains($welcomeHtml, 'Tahmid Rahman'), "Template [customer/welcome] renders customer greeting");
assertCondition(str_contains($welcomeHtml, 'Official Brand Warranty'), "Template [customer/welcome] renders trust badges");

// 2. Customer Email Verification
$verifyHtml = $mailService->renderTemplate('customer/verify_email', [
    'name' => 'Tahmid Rahman',
    'verificationUrl' => 'http://localhost/verify?token=test_tok',
]);
assertCondition(str_contains($verifyHtml, 'Verify Your Email Address') && str_contains($verifyHtml, 'test_tok'), "Template [customer/verify_email] renders verification CTA");

// 3. Customer Order Placed
$orderPlacedHtml = $mailService->renderTemplate('customer/order_placed', [
    'order' => $dummyOrder,
    'orderItems' => $dummyItems,
    'orderNumber' => 'TN-998877',
]);
assertCondition(str_contains($orderPlacedHtml, 'TN-998877') && str_contains($orderPlacedHtml, 'MacBook Pro 16'), "Template [customer/order_placed] renders order number and itemized hardware");
assertCondition(str_contains($orderPlacedHtml, '120,000.00'), "Template [customer/order_placed] renders grand total in ৳");

// 4. Customer Payment Received
$paymentRecHtml = $mailService->renderTemplate('customer/payment_received', [
    'order' => $dummyOrder,
    'orderNumber' => 'TN-998877',
    'amount' => 120000.00,
    'transactionId' => 'ZINI-TXN-ABC123XYZ',
]);
assertCondition(str_contains($paymentRecHtml, 'ZINI-TXN-ABC123XYZ') && str_contains($paymentRecHtml, '120,000.00'), "Template [customer/payment_received] renders escrow transaction ID and receipt");

// 5. Customer Order Processing
$processingHtml = $mailService->renderTemplate('customer/order_processing', [
    'order' => $dummyOrder,
    'orderNumber' => 'TN-998877',
]);
assertCondition(str_contains($processingHtml, 'Processing') && str_contains($processingHtml, 'TN-998877'), "Template [customer/order_processing] renders fulfillment stage update");

// 6. Customer Order Shipped
$shippedHtml = $mailService->renderTemplate('customer/order_shipped', [
    'order' => $dummyOrder,
    'orderNumber' => 'TN-998877',
    'trackingNumber' => 'DHAKA-EXP-777',
    'carrier' => 'Steadfast Direct',
]);
assertCondition(str_contains($shippedHtml, 'DHAKA-EXP-777') && str_contains($shippedHtml, 'Steadfast Direct'), "Template [customer/order_shipped] renders carrier and tracking consignment");

// 7. Customer Order Delivered
$deliveredHtml = $mailService->renderTemplate('customer/order_delivered', [
    'order' => $dummyOrder,
    'orderNumber' => 'TN-998877',
]);
assertCondition(str_contains($deliveredHtml, 'Delivery Completed') && str_contains($deliveredHtml, '30-Day Hardware Replacement'), "Template [customer/order_delivered] renders warranty guarantee and review invitation");

// 7.1 Customer Order Cancelled
$cancelledHtml = $mailService->renderTemplate('customer/order_cancelled', [
    'order' => $dummyOrder,
    'orderNumber' => 'TN-998877',
    'reason' => 'Customer requested cancellation via portal',
]);
assertCondition(str_contains($cancelledHtml, 'Cancellation Notice') && str_contains($cancelledHtml, 'TN-998877'), "Template [customer/order_cancelled] renders order cancellation notice");

// 8. Customer Password Reset
$resetHtml = $mailService->renderTemplate('customer/password_reset', [
    'name' => 'Tahmid Rahman',
    'resetUrl' => 'http://localhost/reset-password?token=secret123',
]);
assertCondition(str_contains($resetHtml, 'Reset Your Account Password') && str_contains($resetHtml, 'secret123'), "Template [customer/password_reset] renders password reset action");

// 9. Admin New Order
$adminOrderHtml = $mailService->renderTemplate('admin/new_order', [
    'order' => $dummyOrder,
    'orderItems' => $dummyItems,
    'orderNumber' => 'TN-998877',
]);
assertCondition(str_contains($adminOrderHtml, 'New Customer Order') && str_contains($adminOrderHtml, 'TN-998877'), "Template [admin/new_order] renders admin order alert");

// 10. Admin Payment Received
$adminPayHtml = $mailService->renderTemplate('admin/payment_received', [
    'order' => $dummyOrder,
    'orderNumber' => 'TN-998877',
    'amount' => 120000.00,
    'transactionId' => 'ZINI-TXN-ABC123XYZ',
]);
assertCondition(str_contains($adminPayHtml, 'Online Payment Verified') && str_contains($adminPayHtml, 'ZiniPay'), "Template [admin/payment_received] renders admin escrow payment alert");

// 11. Admin Low Stock
$lowStockList = [
    [
        'name' => 'ASUS ROG Swift OLED PG32UCDM',
        'sku' => 'ROG-PG32UCDM',
        'quantity' => 1,
        'low_stock_threshold' => 3,
    ],
];
$lowStockHtml = $mailService->renderTemplate('admin/low_stock', [
    'products' => $lowStockList,
    'count' => 1,
]);
assertCondition(str_contains($lowStockHtml, 'Low Stock Notice') && str_contains($lowStockHtml, 'ROG-PG32UCDM'), "Template [admin/low_stock] renders affected hardware SKU and stock levels");

// =========================================================================
// SECTION 4: Mailer Transport & Resilient Non-Blocking Failure Handling
// =========================================================================
echo "\n--- Section 4: Mailer Transport & Resilient Non-Blocking Failure Handling ---\n";

// 1. Invalid Recipient Handling
$invalidResult = $mailService->sendMail('invalid-email-address', 'Tester', 'Subject', 'customer/welcome', ['name' => 'Tester']);
assertCondition($invalidResult === false, "sendMail() returns false for invalid recipient email without throwing exception");

$latestFailedLog = $emailLogRepo->getLogs(['status' => 'failed'], 1);
assertCondition(!empty($latestFailedLog) && str_contains($latestFailedLog[0]->error_message, 'Invalid recipient'), "Invalid recipient failure is logged into email_logs table");

// 2. Simulated Transport Dispatch
$mailService->setSimulateMode(true);
$simResult = $mailService->sendWelcome('simulate_user@techstore.test', 'Simulate User');
assertCondition($simResult === true, "sendWelcome() in simulation mode returns true");

$simLog = $emailLogRepo->getLogs(['search' => 'simulate_user@techstore.test'], 1);
assertCondition(!empty($simLog) && $simLog[0]->isSimulated() === true, "Simulated email is recorded in email_logs with status='simulated'");

// 3. Simulated Transport Socket Failure Handling
$failingMailer = new class implements MailerInterface {
    public function send(string $to, string $subject, string $htmlBody, array $options = []): bool {
        return false;
    }
    public function getLastError(): ?string {
        return "Connection timed out to smtp.provider.com:587";
    }
};

$failingService = new MailService($failingMailer, $emailLogRepo);
$failingResult = $failingService->sendWelcome('fail_user@techstore.test', 'Fail User');
assertCondition($failingResult === false, "Failing mailer returns false gracefully without breaking application runtime");

$failLog = $emailLogRepo->getLogs(['search' => 'fail_user@techstore.test'], 1);
assertCondition(!empty($failLog) && $failLog[0]->isFailed() === true, "Transport error is recorded in email_logs with status='failed'");
assertCondition(str_contains((string) $failLog[0]->error_message, 'Connection timed out'), "Error message contains transport diagnostic details");

// =========================================================================
// SECTION 5: Real Workflow Event Triggers & Integration Verification
// =========================================================================
echo "\n--- Section 5: Real Workflow Event Triggers & Integration Verification ---\n";

$testEmail = 'workflow_tester_' . time() . '@techstore.test';

// 1. Registration Triggers Welcome Email
$authService = new AuthService(null, $mailService);
$regResult = $authService->register([
    'name' => 'Workflow Tester',
    'email' => $testEmail,
    'password' => 'SecurePass2026!',
    'password_confirmation' => 'SecurePass2026!',
    'phone' => '01700112233',
]);
assertCondition($regResult['success'] === true, "Customer registration succeeds");

$welcomeLog = $emailLogRepo->getLogs(['search' => $testEmail, 'template' => 'customer/welcome'], 1);
assertCondition(!empty($welcomeLog), "Registration automatically dispatches customer welcome email and records audit log");

// 2. Forgot Password Triggers Password Reset Email
$forgotResult = $authService->forgotPassword($testEmail);
assertCondition($forgotResult['success'] === true, "Forgot password request succeeds");

$resetLog = $emailLogRepo->getLogs(['search' => $testEmail, 'template' => 'customer/password_reset'], 1);
assertCondition(!empty($resetLog), "Forgot password automatically dispatches password reset email and records audit log");

// 3. Payment Fulfillment Triggers Payment Received Emails
$paymentService = new PaymentService();
$userRepo = new UserRepository();
$orderRepo = new OrderRepository();

// Create dummy order in DB for payment notification test
$dummyUserId = (int) $db->query("SELECT id FROM users WHERE email = '{$testEmail}' LIMIT 1")->fetchColumn();
$orderNumber = 'TN-' . strtoupper(substr(md5((string) time()), 0, 8));

$db->prepare("INSERT INTO `orders` 
    (`order_number`, `user_id`, `customer_name`, `customer_email`, `customer_phone`, `shipping_address`, `shipping_district`, `subtotal`, `shipping_cost`, `total_amount`, `payment_method`, `payment_status`, `order_status`, `created_at`) 
    VALUES (:num, :uid, 'Workflow Tester', :email, '01700112233', 'Banani Dhaka', 'Dhaka', 50000.00, 0.00, 50000.00, 'zinipay', 'pending', 'pending', NOW())")
    ->execute(['num' => $orderNumber, 'uid' => $dummyUserId, 'email' => $testEmail]);
$testOrderId = (int) $db->lastInsertId();

$dummyPayment = new \App\Models\Payment([
    'id' => 9999,
    'order_id' => $testOrderId,
    'amount' => 50000.00,
    'status' => 'pending',
]);

$paymentService->fulfillPayment($dummyPayment, ['id' => $testOrderId, 'order_number' => $orderNumber, 'customer_name' => 'Workflow Tester', 'customer_email' => $testEmail, 'total_amount' => 50000.00], 'TXN-TEST-123');

$custPayLog = $emailLogRepo->getLogs(['search' => $testEmail, 'template' => 'customer/payment_received'], 1);
assertCondition(!empty($custPayLog), "Payment fulfillment automatically dispatches customer payment receipt email");

$adminPayLog = $emailLogRepo->getLogs(['template' => 'admin/payment_received'], 1);
assertCondition(!empty($adminPayLog), "Payment fulfillment automatically dispatches admin payment received alert");

// 4. Admin Order Status Update Triggers Status Emails
$adminOrderController = new AdminOrderController(null, $mailService);

// Processing Status Update
$updateReq = makeTestRequest('POST', "/admin/orders/{$testOrderId}/status", [
    '_csrf_token' => Csrf::token(),
    'order_status' => 'processing',
    'status_notes' => 'Assembly and quality check in progress',
]);
$updateRes = $adminOrderController->updateStatus($updateReq, $testOrderId);
$procLog = $emailLogRepo->getLogs(['search' => $testEmail, 'template' => 'customer/order_processing'], 1);
assertCondition(!empty($procLog), "Order status update to 'processing' automatically dispatches customer order_processing email");

// Shipped Status Update
$shippedReq = makeTestRequest('POST', "/admin/orders/{$testOrderId}/status", [
    '_csrf_token' => Csrf::token(),
    'order_status' => 'shipped',
    'status_notes' => 'Handed over to Steadfast Express (Consignment: ST-10029)',
]);
$adminOrderController->updateStatus($shippedReq, $testOrderId);
$shipLog = $emailLogRepo->getLogs(['search' => $testEmail, 'template' => 'customer/order_shipped'], 1);
assertCondition(!empty($shipLog), "Order status update to 'shipped' automatically dispatches customer order_shipped email");

// Delivered Status Update
$delivReq = makeTestRequest('POST', "/admin/orders/{$testOrderId}/status", [
    '_csrf_token' => Csrf::token(),
    'order_status' => 'delivered',
    'status_notes' => 'Customer confirmed delivery receipt',
]);
$adminOrderController->updateStatus($delivReq, $testOrderId);
$delivLog = $emailLogRepo->getLogs(['search' => $testEmail, 'template' => 'customer/order_delivered'], 1);
assertCondition(!empty($delivLog), "Order status update to 'delivered' automatically dispatches customer order_delivered email");

// 5. Low Stock Alert Dispatch
$inventoryService = new InventoryService(null, null, $mailService);
$dispatchedLowStock = $inventoryService->sendLowStockAlerts();
assertCondition($dispatchedLowStock >= 0, "InventoryService::sendLowStockAlerts() runs without error");

// =========================================================================
// SECTION 6: Admin Controller & Route Security
// =========================================================================
echo "\n--- Section 6: Admin Controller & Route Security ---\n";

// Clear session to test guest access
Session::destroy();
Session::start();

// 1. Guest GET /admin/email-logs -> 302 Redirect to /admin/login
$guestReq = makeTestRequest('GET', '/admin/email-logs');
$guestRes = $router->dispatch($guestReq);
assertCondition(
    $guestRes->getStatusCode() === 302 && str_contains((string) $guestRes->getHeader('Location'), '/admin/login'),
    "Guest access to GET /admin/email-logs redirects to /admin/login (status 302)"
);

// Authenticate Admin Session
Session::set('admin_logged_in', true);
Session::set('admin_id', 1);
Session::set('admin_role', 'admin');
Session::set('admin_name', 'System Admin');

// 2. Authenticated Admin GET /admin/email-logs
$adminReq = makeTestRequest('GET', '/admin/email-logs');
$adminRes = $router->dispatch($adminReq);
assertCondition($adminRes->getStatusCode() === 200, "Authenticated GET /admin/email-logs returns 200 OK");
$adminHtml = (string) $adminRes->getContent();
assertCondition(str_contains($adminHtml, 'Email Notifications &amp; Logs') || str_contains($adminHtml, 'Email Notifications & Logs'), "Admin index view contains 'Email Notifications & Logs' title");
assertCondition(str_contains($adminHtml, 'Total Dispatched'), "Admin index view contains KPI metric cards");

// 3. POST /admin/email-logs/test without CSRF -> 419 Page Expired
$noCsrfReq = makeTestRequest('POST', '/admin/email-logs/test', [
    'test_type' => 'welcome',
    'recipient_email' => 'test@example.com',
]);
$noCsrfRes = $router->dispatch($noCsrfReq);
assertCondition($noCsrfRes->getStatusCode() === 419, "POST /admin/email-logs/test without CSRF is rejected with 419 Page Expired");

// 4. POST /admin/email-logs/test with valid CSRF
$testSendReq = makeTestRequest('POST', '/admin/email-logs/test', [
    '_csrf_token' => Csrf::token(),
    'test_type' => 'welcome',
    'recipient_email' => 'admin_test_dispatch@techstore.test',
]);
$testSendRes = $router->dispatch($testSendReq);
assertCondition($testSendRes->getStatusCode() === 302, "POST /admin/email-logs/test executes and redirects (status 302)");

$testDispatchLog = $emailLogRepo->getLogs(['search' => 'admin_test_dispatch@techstore.test'], 1);
assertCondition(!empty($testDispatchLog), "Live test dispatch from admin console is recorded in audit logs");

// =========================================================================
// SECTION 7: Commercial Constraints & 50 Active Products Cap
// =========================================================================
echo "\n--- Section 7: Commercial Constraints & Active Products Cap ---\n";

$publishedCount = (int) $db->query("SELECT COUNT(*) FROM `products` WHERE `status` = 'published'")->fetchColumn();
assertCondition($publishedCount <= 50, "Active published products count ({$publishedCount}) strictly enforces the <= 50 commercial constraint");

$totalProducts = (int) $db->query("SELECT COUNT(*) FROM `products`")->fetchColumn();
assertCondition($totalProducts > 0, "Product catalog contains seeded inventory ({$totalProducts} total products)");

// =========================================================================
// Summary
// =========================================================================
echo "\n=======================================================\n";
echo "Email Notifications Test Suite Completed:\n";
echo "Passed: {$testsPassed}\n";
echo "Failed: {$testsFailed}\n";
echo "=======================================================\n";

if ($testsFailed > 0) {
    exit(1);
}
exit(0);
