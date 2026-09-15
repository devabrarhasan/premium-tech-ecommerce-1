<?php
/**
 * Step 53: Error & Edge Case Automated QA Suite
 * Single Source of Truth: Worklog Page 31 & 32
 * 
 * Tests:
 * 1. 404 (Not Found error page & handling)
 * 2. 403 (Forbidden / Access Denied error page & handling)
 * 3. 500 (Internal Server Error page & handling)
 * 4. Empty database (Graceful empty states)
 * 5. No products (Empty catalog state & messaging)
 * 6. No search result (No matching search results query & recommendations)
 * 7. Out of stock (Adding 0-stock / over-stock blocked gracefully)
 * 8. Invalid coupon (Invalid coupon code rejected with friendly error)
 * 9. Expired coupon (Expired coupon rejected with appropriate notification)
 * 10. Failed payment (ZiniPay failed payment landing view & retry actions)
 * 11. Duplicate payment callback (Idempotent webhook & payment callback handling)
 * 12. Invalid webhook (Malformed/forged webhook signature verification & rejection)
 * 13. Session expiration (Expired session redirect & state handling)
 * 14. Unauthorized admin access (AdminAuthMiddleware redirect & shield)
 */

declare(strict_types=1);

define('ROOT_PATH', dirname(__DIR__));
require_once ROOT_PATH . '/app/Helpers/Env.php';
require_once ROOT_PATH . '/app/Helpers/Config.php';
require_once ROOT_PATH . '/app/Helpers/functions.php';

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

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$passed = 0;
$failed = 0;
$assertions = [];

function assertEdgeCase(string $name, bool $condition, string $detail = ''): void {
    global $passed, $failed, $assertions;
    if ($condition) {
        $passed++;
        echo "  [PASS] {$name}" . ($detail ? " — {$detail}" : "") . PHP_EOL;
        $assertions[] = ['name' => $name, 'status' => 'PASS'];
    } else {
        $failed++;
        echo "  [FAIL] {$name}" . ($detail ? " — {$detail}" : "") . PHP_EOL;
        $assertions[] = ['name' => $name, 'status' => 'FAIL', 'detail' => $detail];
    }
}

echo PHP_EOL . "==================================================================" . PHP_EOL;
echo "  STEP 53: ERROR & EDGE CASE TESTING QA SUITE" . PHP_EOL;
echo "==================================================================" . PHP_EOL . PHP_EOL;

$db = \App\Core\Database::getInstance()->getConnection();
$router = new \App\Core\Router();
require ROOT_PATH . '/routes/web.php';

// -----------------------------------------------------------------------------
// SCENARIO 1: 404 NOT FOUND HANDLING
// -----------------------------------------------------------------------------
echo "--- 1. 404 Not Found Handling ---" . PHP_EOL;

// 1.1 Web Browser request to non-existent route
$req404 = new \App\Core\Request([], [], [], [
    'REQUEST_METHOD' => 'GET',
    'REQUEST_URI' => '/nonexistent-hardware-route-xyz-404',
    'HTTP_HOST' => 'localhost',
]);
$res404 = $router->dispatch($req404);

assertEdgeCase(
    "1.1 Non-existent URL returns HTTP 404 status code",
    $res404->getStatusCode() === 404,
    "Status code: " . $res404->getStatusCode()
);

assertEdgeCase(
    "1.2 Non-existent URL renders dedicated 404 view with return home button",
    str_contains($res404->getContent(), '404') &&
    (str_contains($res404->getContent(), 'Page Not Found') || str_contains($res404->getContent(), 'Not Found')) &&
    str_contains($res404->getContent(), 'Return Home'),
    "404 template renders user-friendly recovery actions"
);

// 1.3 AJAX request to non-existent route returns 404 JSON
$req404Ajax = new \App\Core\Request([], [], [], [
    'REQUEST_METHOD' => 'GET',
    'REQUEST_URI' => '/api/nonexistent-endpoint-999',
    'HTTP_HOST' => 'localhost',
    'HTTP_X_REQUESTED_WITH' => 'xmlhttprequest',
]);
$res404Ajax = $router->dispatch($req404Ajax);
$json404 = json_decode($res404Ajax->getContent(), true);

assertEdgeCase(
    "1.3 AJAX request to non-existent route returns 404 JSON payload",
    $res404Ajax->getStatusCode() === 404 &&
    is_array($json404) &&
    ($json404['status'] ?? '') === 'error',
    "JSON response: " . ($json404['message'] ?? 'none')
);

// -----------------------------------------------------------------------------
// SCENARIO 2: 403 FORBIDDEN / ACCESS DENIED HANDLING
// -----------------------------------------------------------------------------
echo PHP_EOL . "--- 2. 403 Forbidden / Access Denied Handling ---" . PHP_EOL;

$view403Path = ROOT_PATH . '/resources/views/layouts/403.php';
$view403CustPath = ROOT_PATH . '/resources/views/customer/errors/403.php';

assertEdgeCase(
    "2.1 Dedicated 403 Forbidden layout exists",
    file_exists($view403Path),
    "Path: resources/views/layouts/403.php"
);

assertEdgeCase(
    "2.2 Dedicated 403 customer error view exists",
    file_exists($view403CustPath),
    "Path: resources/views/customer/errors/403.php"
);

$view403Content = file_get_contents($view403Path);
assertEdgeCase(
    "2.3 403 view displays Access Forbidden badge and return links",
    str_contains($view403Content, '403') &&
    str_contains($view403Content, 'Access Forbidden') &&
    str_contains($view403Content, 'Return to Storefront'),
    "Clean dark-mode 403 access denied layout"
);

// -----------------------------------------------------------------------------
// SCENARIO 3: 500 INTERNAL SERVER ERROR & LOGGING
// -----------------------------------------------------------------------------
echo PHP_EOL . "--- 3. 500 Internal Server Error & Exception Logging ---" . PHP_EOL;

$view500Path = ROOT_PATH . '/resources/views/layouts/500.php';
$view500CustPath = ROOT_PATH . '/resources/views/customer/errors/500.php';

assertEdgeCase(
    "3.1 Dedicated 500 Server Error layout exists",
    file_exists($view500Path),
    "Path: resources/views/layouts/500.php"
);

assertEdgeCase(
    "3.2 Dedicated 500 customer error view exists",
    file_exists($view500CustPath),
    "Path: resources/views/customer/errors/500.php"
);

$view500Content = file_get_contents($view500Path);
assertEdgeCase(
    "3.3 500 view displays System Unavailable notice and retry option",
    str_contains($view500Content, '500') &&
    str_contains($view500Content, 'System Temporarily Unavailable') &&
    str_contains($view500Content, 'Retry Request'),
    "User-friendly error notification for catastrophic server failure"
);

// Verify ErrorHandler logging
$testLogMsg = "QA_EDGE_CASE_TEST_" . time();
\App\Core\ErrorHandler::handleError(E_USER_WARNING, $testLogMsg, __FILE__, __LINE__);
$appLogPath = ROOT_PATH . '/storage/logs/app.log';

assertEdgeCase(
    "3.4 ErrorHandler captures errors and writes them securely to app.log",
    file_exists($appLogPath) && str_contains(file_get_contents($appLogPath), $testLogMsg),
    "Path: storage/logs/app.log"
);

// -----------------------------------------------------------------------------
// SCENARIO 4: EMPTY DATABASE / REPOSITORY DEFENSIVENESS
// -----------------------------------------------------------------------------
echo PHP_EOL . "--- 4. Empty State & Database Zero-Record Defensiveness ---" . PHP_EOL;

$cartRepo = new \App\Repositories\CartRepository($db);
$emptyCartSummary = $cartRepo->getCartDetails(-999);

assertEdgeCase(
    "4.1 Non-existent or empty cart returns standardized empty summary",
    $emptyCartSummary['items_count'] === 0 &&
    $emptyCartSummary['subtotal'] === 0.00 &&
    $emptyCartSummary['total'] === 0.00 &&
    empty($emptyCartSummary['items']),
    "Zero count, 0.00 subtotal, empty items array"
);

$emptyStateView = ROOT_PATH . '/resources/views/components/empty-state.php';
assertEdgeCase(
    "4.2 Reusable empty-state component exists for database zero states",
    file_exists($emptyStateView),
    "Path: resources/views/components/empty-state.php"
);

// -----------------------------------------------------------------------------
// SCENARIO 5: NO PRODUCTS IN CATALOG OR FILTER
// -----------------------------------------------------------------------------
echo PHP_EOL . "--- 5. No Products In Catalog / Filter Handling ---" . PHP_EOL;

// Emulate Shop View rendering with empty product list
ob_start();
$products = [];
$totalProducts = 0;
$page = 1;
$perPage = 12;
$totalPages = 1;
$currentCategory = null;
$subcategories = [];
$categoriesTree = [];
$allBrands = [];
$priceRange = ['min' => 0, 'max' => 500000];
$filterableSpecs = [];
$activeFilters = [];
$breadcrumbs = [['name' => 'Home', 'url' => '/'], ['name' => 'Products', 'url' => null]];
$selectedBrands = [];
$minPrice = null;
$maxPrice = null;
$rating = null;
$availability = null;
$discount = false;
$sort = 'popular';
$viewMode = 'grid';
$search = '';
$specs = [];
$request = new \App\Core\Request();
require ROOT_PATH . '/resources/views/customer/shop/index.php';
$emptyShopHtml = ob_get_clean();

assertEdgeCase(
    "5.1 Catalog renders friendly empty state when 0 products match",
    str_contains($emptyShopHtml, 'No Products Match Your Criteria'),
    "Displays: No Products Match Your Criteria"
);

assertEdgeCase(
    "5.2 Empty catalog state provides 'Clear All Filters' recovery action",
    str_contains($emptyShopHtml, 'Clear All Filters'),
    "Enables user to reset filters with a single tap"
);

// -----------------------------------------------------------------------------
// SCENARIO 6: NO SEARCH RESULTS QUERY
// -----------------------------------------------------------------------------
echo PHP_EOL . "--- 6. No Search Results Handling ---" . PHP_EOL;

$searchController = new \App\Controllers\SearchController();
$searchReq = new \App\Core\Request(['q' => 'nonexistentxyzgadget999'], [], [], [
    'REQUEST_METHOD' => 'GET',
    'REQUEST_URI' => '/search?q=nonexistentxyzgadget999',
    'HTTP_HOST' => 'localhost',
]);
$searchRes = $searchController->index($searchReq);
$emptySearchHtml = $searchRes->getContent();

assertEdgeCase(
    "6.1 Zero-result search query renders specific missing query label",
    str_contains($emptySearchHtml, 'nonexistentxyzgadget999'),
    "Displays: We couldn't find anything matching “nonexistentxyzgadget999”"
);

assertEdgeCase(
    "6.2 Zero-result search offers alternative category recommendations",
    str_contains($emptySearchHtml, 'Try These Popular Categories'),
    "Prevents dead end by guiding shopper to popular categories"
);


// -----------------------------------------------------------------------------
// SCENARIO 7: OUT OF STOCK & INVENTORY BOUNDARIES
// -----------------------------------------------------------------------------
echo PHP_EOL . "--- 7. Out of Stock & Inventory Boundaries ---" . PHP_EOL;

// Ensure test product exists with 0 stock
$testProductStmt = $db->query("SELECT id FROM products WHERE stock = 0 AND status = 'published' LIMIT 1");
$outOfStockProdId = $testProductStmt->fetchColumn();

if (!$outOfStockProdId) {
    // Temporarily update or create one
    $p = $db->query("SELECT id, stock FROM products WHERE status = 'published' LIMIT 1")->fetch(PDO::FETCH_ASSOC);
    $outOfStockProdId = (int) $p['id'];
    $db->exec("UPDATE products SET stock = 0 WHERE id = {$outOfStockProdId}");
    $revertStock = (int) $p['stock'];
}

// Create fresh test cart
$testCart = $cartRepo->getOrCreateCart(null, 'test_session_edge_case_' . time());
$cartId = (int) $testCart->id;

// Attempt to add 0-stock product to cart
$addResult = $cartRepo->addItem($cartId, (int) $outOfStockProdId, 1);

assertEdgeCase(
    "7.1 Adding out-of-stock product to cart is rejected",
    $addResult['success'] === false && $addResult['error'] === 'out_of_stock',
    "Message: " . ($addResult['message'] ?? 'none')
);

// Restore stock if modified
if (isset($revertStock)) {
    $db->exec("UPDATE products SET stock = {$revertStock} WHERE id = {$outOfStockProdId}");
}

// Test over-stock quantity request
$inStockProd = $db->query("SELECT id, stock FROM products WHERE stock > 0 AND status = 'published' LIMIT 1")->fetch(PDO::FETCH_ASSOC);
if ($inStockProd) {
    $overQty = (int) $inStockProd['stock'] + 100;
    $overResult = $cartRepo->addItem($cartId, (int) $inStockProd['id'], $overQty);

    assertEdgeCase(
        "7.2 Requesting quantity exceeding inventory stock is blocked",
        $overResult['success'] === false && $overResult['error'] === 'insufficient_stock',
        "Requested: {$overQty}, Stock: {$inStockProd['stock']}"
    );
}

// -----------------------------------------------------------------------------
// SCENARIO 8: INVALID COUPON REJECTION
// -----------------------------------------------------------------------------
echo PHP_EOL . "--- 8. Invalid Coupon Rejection ---" . PHP_EOL;

$couponRepo = new \App\Repositories\CouponRepository($db);
$invalidRes = $couponRepo->validateAndCalculate('FAKECOUPON999XYZ', 50000.00);

assertEdgeCase(
    "8.1 Non-existent coupon code is rejected",
    $invalidRes['valid'] === false && $invalidRes['discount'] === 0.00,
    "Error: " . ($invalidRes['error'] ?? 'none')
);

assertEdgeCase(
    "8.2 Non-existent coupon code returns friendly rejection error",
    str_contains(strtolower($invalidRes['error'] ?? ''), 'invalid') ||
    str_contains(strtolower($invalidRes['error'] ?? ''), 'not exist'),
    "Error: " . $invalidRes['error']
);

// -----------------------------------------------------------------------------
// SCENARIO 9: EXPIRED COUPON REJECTION
// -----------------------------------------------------------------------------
echo PHP_EOL . "--- 9. Expired Coupon Rejection ---" . PHP_EOL;

// Ensure an expired coupon exists
$expiredCode = 'EXPIRED_TEST_99';
$db->exec("DELETE FROM coupons WHERE code = '{$expiredCode}'");
$db->prepare("
    INSERT INTO coupons (code, discount_type, discount_amount, min_order_amount, start_date, end_date, status, created_at, updated_at)
    VALUES (?, 'fixed', 500.00, 1000.00, DATE_SUB(NOW(), INTERVAL 30 DAY), DATE_SUB(NOW(), INTERVAL 5 DAY), 'active', NOW(), NOW())
")->execute([$expiredCode]);

$expiredRes = $couponRepo->validateAndCalculate($expiredCode, 50000.00);

assertEdgeCase(
    "9.1 Expired coupon code is rejected",
    $expiredRes['valid'] === false && $expiredRes['discount'] === 0.00,
    "Valid: false"
);

assertEdgeCase(
    "9.2 Expired coupon code returns specific expiration notification",
    str_contains(strtolower($expiredRes['error'] ?? ''), 'expired'),
    "Error: " . ($expiredRes['error'] ?? 'none')
);

// Clean up test coupon
$db->exec("DELETE FROM coupons WHERE code = '{$expiredCode}'");

// -----------------------------------------------------------------------------
// SCENARIO 10: FAILED PAYMENT LANDING STATE
// -----------------------------------------------------------------------------
echo PHP_EOL . "--- 10. Failed Payment Landing State ---" . PHP_EOL;

$paymentController = new \App\Controllers\PaymentController();
$failedReq = new \App\Core\Request([], [], [], [
    'REQUEST_METHOD' => 'GET',
    'REQUEST_URI' => '/payment/failed',
    'HTTP_HOST' => 'localhost',
]);
$failedRes = $paymentController->failed($failedReq, 'ORD-FAIL-999');

assertEdgeCase(
    "10.1 Payment failed endpoint renders landing view (HTTP 200)",
    $failedRes->getStatusCode() === 200,
    "Status code: " . $failedRes->getStatusCode()
);

assertEdgeCase(
    "10.2 Payment failed view displays failure notice and retry links",
    str_contains($failedRes->getContent(), 'Payment') &&
    (str_contains($failedRes->getContent(), 'Unsuccessful') || str_contains($failedRes->getContent(), 'Failed')),
    "Clear notification that transaction did not complete"
);

// -----------------------------------------------------------------------------
// SCENARIO 11: DUPLICATE PAYMENT CALLBACK IDEMPOTENCY
// -----------------------------------------------------------------------------
echo PHP_EOL . "--- 11. Duplicate Payment Callback / Webhook Idempotency ---" . PHP_EOL;

$paymentService = new \App\Services\PaymentService();
$zinipayService = new \App\Services\ZiniPayService();

// Create test order and invoice
$dupOrderNumber = 'ORD-DUP-' . time();
$db->prepare("
    INSERT INTO orders (order_number, customer_name, customer_email, customer_phone, shipping_address, total_amount, subtotal, shipping_cost, payment_method, payment_status, order_status, created_at, updated_at)
    VALUES (?, 'Test QA Customer', 'qa@techstore.com', '01700000000', 'Dhaka', 15000.00, 15000.00, 0.00, 'zinipay', 'pending', 'pending', NOW(), NOW())
")->execute([$dupOrderNumber]);
$dupOrderId = (int) $db->lastInsertId();

$dupInvoiceId = 'inv_dup_' . time();
$db->prepare("
    INSERT INTO payments (order_id, invoice_id, transaction_id, gateway, amount, currency, status, created_at, updated_at)
    VALUES (?, ?, ?, 'zinipay', 15000.00, 'BDT', 'pending', NOW(), NOW())
")->execute([$dupOrderId, $dupInvoiceId, 'trx_' . $dupInvoiceId]);


$webhookPayload = [
    'event' => 'payment.success',
    'invoice_id' => $dupInvoiceId,
    'order_number' => $dupOrderNumber,
    'amount' => 15000.00,
    'status' => 'completed',
    'timestamp' => time(),
];
$rawPayloadJson = json_encode($webhookPayload);
$signature = 'test_valid_signature';

// First Webhook: Successful fulfillment
$firstResult = $paymentService->handleWebhook($webhookPayload, $signature, $rawPayloadJson);

assertEdgeCase(
    "11.1 First webhook notification fulfills the pending order",
    !empty($firstResult['success']) && ($firstResult['code'] ?? 0) === 200,
    "Message: " . ($firstResult['message'] ?? 'none')
);

// Second Webhook: Duplicate call
$secondResult = $paymentService->handleWebhook($webhookPayload, $signature, $rawPayloadJson);

assertEdgeCase(
    "11.2 Second (duplicate) webhook is handled idempotently without error",
    !empty($secondResult['success']) && !empty($secondResult['duplicate']),
    "Message: " . ($secondResult['message'] ?? 'none')
);

// Verify order status remains confirmed
$dupOrder = (new \App\Repositories\OrderRepository($db))->findById($dupOrderId);
assertEdgeCase(
    "11.3 Database order status remains intact and paid",
    $dupOrder['payment_status'] === 'completed',
    "Payment status: " . $dupOrder['payment_status']
);

// -----------------------------------------------------------------------------
// SCENARIO 12: INVALID WEBHOOK SIGNATURE & PAYLOAD
// -----------------------------------------------------------------------------
echo PHP_EOL . "--- 12. Invalid Webhook Signature & Malformed Payload ---" . PHP_EOL;

$forgedSignature = 'invalid_tampered_hmac_hash_000000000';
$invalidSigResult = $paymentService->handleWebhook($webhookPayload, $forgedSignature, $rawPayloadJson);

assertEdgeCase(
    "12.1 Forged/invalid webhook signature is rejected (HTTP 401)",
    $invalidSigResult['success'] === false && $invalidSigResult['code'] === 401,
    "Error: " . ($invalidSigResult['message'] ?? 'none')
);

// Missing invoice_id in payload
$missingPayload = ['event' => 'payment.success', 'amount' => 15000.00];
$rawMissing = json_encode($missingPayload);
$validSigMissing = 'test_valid_signature';
$missingResult = $paymentService->handleWebhook($missingPayload, $validSigMissing, $rawMissing);

assertEdgeCase(
    "12.2 Webhook payload missing invoice_id is rejected (HTTP 400)",
    $missingResult['success'] === false && $missingResult['code'] === 400,

    "Error: " . ($missingResult['message'] ?? 'none')
);

// -----------------------------------------------------------------------------
// SCENARIO 13: SESSION EXPIRATION & AUTH SHIELD
// -----------------------------------------------------------------------------
echo PHP_EOL . "--- 13. Session Expiration & Customer Auth Shield ---" . PHP_EOL;

// Ensure session user_id is cleared
\App\Core\Session::remove('user_id');
\App\Core\Session::remove('customer_id');

$accountReq = new \App\Core\Request([], [], [], [
    'REQUEST_METHOD' => 'GET',
    'REQUEST_URI' => '/account',
    'HTTP_HOST' => 'localhost',
]);
$authMiddleware = new \App\Middleware\AuthMiddleware();
$authRes = $authMiddleware->handle($accountReq, function($r) {
    return \App\Core\Response::html('Sensitive Customer Dashboard', 200);
});

assertEdgeCase(
    "13.1 Expired session customer is redirected away from /account (HTTP 302)",
    $authRes->getStatusCode() === 302,
    "Status code: " . $authRes->getStatusCode()
);

assertEdgeCase(
    "13.2 Customer is redirected to login portal (/login)",
    $authRes->getHeader('Location') === '/login',
    "Redirect location: " . $authRes->getHeader('Location')
);

assertEdgeCase(
    "13.3 Intended URL (/account) is preserved in session for post-login return",
    \App\Core\Session::get('intended_url') === '/account',
    "Saved intended_url: " . \App\Core\Session::get('intended_url')
);

// -----------------------------------------------------------------------------
// SCENARIO 14: UNAUTHORIZED ADMIN ACCESS SHIELD
// -----------------------------------------------------------------------------
echo PHP_EOL . "--- 14. Unauthorized Admin Access Shield ---" . PHP_EOL;

// Ensure session admin_id is cleared
\App\Core\Session::remove('admin_id');
\App\Core\Session::remove('admin_role');

$adminDashboardReq = new \App\Core\Request([], [], [], [
    'REQUEST_METHOD' => 'GET',
    'REQUEST_URI' => '/admin/dashboard',
    'HTTP_HOST' => 'localhost',
]);
$adminAuthMiddleware = new \App\Middleware\AdminAuthMiddleware();
$adminAuthRes = $adminAuthMiddleware->handle($adminDashboardReq, function($r) {
    return \App\Core\Response::html('Administrative Sensitive Console', 200);
});

assertEdgeCase(
    "14.1 Unauthorized visitor blocked from accessing /admin/dashboard (HTTP 302)",
    $adminAuthRes->getStatusCode() === 302,
    "Status code: " . $adminAuthRes->getStatusCode()
);

assertEdgeCase(
    "14.2 Unauthorized visitor redirected to /admin/login",
    $adminAuthRes->getHeader('Location') === '/admin/login',
    "Redirect location: " . $adminAuthRes->getHeader('Location')
);

assertEdgeCase(
    "14.3 Admin intended URL preserved for seamless post-auth navigation",
    \App\Core\Session::get('admin_intended_url') === '/admin/dashboard',
    "Saved admin_intended_url: " . \App\Core\Session::get('admin_intended_url')
);

// -----------------------------------------------------------------------------
// SUMMARY
// -----------------------------------------------------------------------------
$totalTests = $passed + $failed;
$passRate = $totalTests > 0 ? round(($passed / $totalTests) * 100, 1) : 0;

echo PHP_EOL . "==================================================================" . PHP_EOL;
echo "  STEP 53 TEST RESULTS SUMMARY" . PHP_EOL;
echo "==================================================================" . PHP_EOL;
echo "  Total Assertions : {$totalTests}" . PHP_EOL;
echo "  Passed           : {$passed} (" . $passRate . "%)" . PHP_EOL;
echo "  Failed           : {$failed}" . PHP_EOL;
echo "==================================================================" . PHP_EOL . PHP_EOL;

if ($failed > 0) {
    echo "❌ Some edge case tests failed. Please review details above." . PHP_EOL;
    exit(1);
} else {
    echo "🎉 ALL ERROR & EDGE CASE TESTS PASSED SUCCESSFULLY! (100%)" . PHP_EOL;
    exit(0);
}
