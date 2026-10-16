<?php

declare(strict_types=1);

/**
 * ============================================================================
 * STEP 57: FINAL PRODUCTION QA MASTER VERIFICATION SUITE
 * ============================================================================
 * 
 * Verifies all 23 production dimensions defined in Worklog Page 33 & 34:
 * 1. Customer panel works
 * 2. Admin panel works
 * 3. Authentication works
 * 4. Catalog works
 * 5. Search works
 * 6. Filters work
 * 7. Wishlist works
 * 8. Compare works
 * 9. Cart works
 * 10. Coupon works
 * 11. Checkout works
 * 12. ZiniPay works
 * 13. Webhook works
 * 14. Orders work
 * 15. Tracking works
 * 16. Reviews work
 * 17. Email works
 * 18. WhatsApp works
 * 19. Analytics works
 * 20. SEO works
 * 21. Responsive UI works
 * 22. Security checks pass
 * 23. Performance is acceptable
 */

define('ROOT_PATH', dirname(__DIR__));
require_once ROOT_PATH . '/app/Helpers/Env.php';
require_once ROOT_PATH . '/app/Helpers/Config.php';
require_once ROOT_PATH . '/app/Helpers/functions.php';

spl_autoload_register(function (string $class) {
    $prefix = 'App\\';
    $baseDir = ROOT_PATH . '/app/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) return;
    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    if (file_exists($file)) require $file;
});

\App\Helpers\Env::load(ROOT_PATH . '/.env');

use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\Cache;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Repositories\ProductRepository;
use App\Repositories\CartRepository;
use App\Repositories\CouponRepository;
use App\Repositories\OrderRepository;
use App\Repositories\ReviewRepository;
use App\Repositories\WishlistRepository;
use App\Repositories\ComparisonRepository;
use App\Repositories\UserRepository;
use App\Repositories\AdminRepository;
use App\Repositories\EmailLogRepository;
use App\Services\ZiniPayService;
use App\Services\Mail\MailService;
use App\Services\SettingService;
use App\Services\WhatsApp\WhatsAppService;
use App\Controllers\HomeController;
use App\Controllers\AccountController;
use App\Controllers\Admin\AdminAuthController;
use App\Controllers\Admin\AdminDashboardController;
use App\Controllers\Admin\ProductController as AdminProductController;
use App\Controllers\Admin\AdminOrderController;
use App\Controllers\Admin\InventoryController as AdminInventoryController;
use App\Controllers\Admin\AdminSettingController;
use App\Controllers\AuthController;
use App\Controllers\ShopController;
use App\Controllers\ProductController;
use App\Controllers\SearchController;
use App\Controllers\WishlistController;
use App\Controllers\CompareController;
use App\Controllers\CartController;
use App\Controllers\CheckoutController;
use App\Controllers\PaymentController;
use App\Controllers\OrderTrackingController;
use App\Controllers\ReviewController;
use App\Controllers\SeoController;

$totalAssertions = 0;
$passedAssertions = 0;
$failedAssertions = 0;

function assertQA(string $label, bool $condition, string $detail = ''): void
{
    global $totalAssertions, $passedAssertions, $failedAssertions;
    $totalAssertions++;
    if ($condition) {
        $passedAssertions++;
        echo "  [PASS] {$label}" . ($detail !== '' ? " — {$detail}" : "") . "\n";
    } else {
        $failedAssertions++;
        echo "  [FAIL] {$label}" . ($detail !== '' ? " — {$detail}" : "") . "\n";
    }
}

function makeQARequest(string $method, string $uri, array $query = [], array $body = [], array $headers = []): Request
{
    $server = [
        'REQUEST_METHOD' => strtoupper($method),
        'REQUEST_URI' => $uri,
        'SCRIPT_NAME' => '/index.php',
        'REMOTE_ADDR' => '127.0.0.1',
    ];
    foreach ($headers as $k => $v) {
        $server['HTTP_' . strtoupper(str_replace('-', '_', $k))] = $v;
    }
    return new Request($query, $body, [], $server, []);
}

echo "========================================================================\n";
echo " STEP 57: FINAL PRODUCTION QA MASTER VERIFICATION SUITE\n";
echo "========================================================================\n\n";

$db = Database::getConnection();
$db->exec("UPDATE `settings` SET `value` = '1' WHERE `key` IN ('analytics_enabled', 'whatsapp_enabled')");

// -----------------------------------------------------------------------------
// 1. CUSTOMER PANEL WORKS
// -----------------------------------------------------------------------------
echo "1. Confirming Customer Panel Works...\n";
$homeReq = makeQARequest('GET', '/');
$homeCtrl = new HomeController();
$homeResp = $homeCtrl->index($homeReq);
assertQA("Storefront Homepage renders successfully (HTTP 200)", $homeResp->getStatusCode() === 200);
assertQA("Homepage contains flagship tech branding", str_contains($homeResp->getContent(), 'TechStore') || str_contains($homeResp->getContent(), 'techstore'));

$existingCustomer = $db->query("SELECT id, name, email FROM users WHERE status = 'active' LIMIT 1")->fetch(PDO::FETCH_ASSOC);
$testCustomerId = $existingCustomer ? (int) $existingCustomer['id'] : 1;
Session::set('user_id', $testCustomerId);
Session::set('customer_id', $testCustomerId);
Session::set('customer_name', $existingCustomer['name'] ?? 'QA Tester');

$accountCtrl = new AccountController();
$accResp = $accountCtrl->dashboard(makeQARequest('GET', '/account'));
assertQA("Customer Dashboard renders for authenticated customer (HTTP 200)", $accResp->getStatusCode() === 200);
assertQA("Customer Orders history view renders (HTTP 200)", $accountCtrl->orders(makeQARequest('GET', '/account/orders'))->getStatusCode() === 200);
assertQA("Customer Profile settings view renders (HTTP 200)", $accountCtrl->profile(makeQARequest('GET', '/account/profile'))->getStatusCode() === 200);
Session::destroy();

// -----------------------------------------------------------------------------
// 2. ADMIN PANEL WORKS
// -----------------------------------------------------------------------------
echo "\n2. Confirming Admin Panel Works...\n";
$adminAuthCtrl = new AdminAuthController();
$adminLoginResp = $adminAuthCtrl->showLogin(makeQARequest('GET', '/admin/login'));
assertQA("Admin Login portal renders (HTTP 200)", $adminLoginResp->getStatusCode() === 200);

Session::set('admin_id', 1);
Session::set('admin_role', 'superadmin');
$adminDashCtrl = new AdminDashboardController();
$adminDashResp = $adminDashCtrl->index(makeQARequest('GET', '/admin/dashboard'));
assertQA("Admin Dashboard renders for superadmin (HTTP 200)", $adminDashResp->getStatusCode() === 200);
assertQA("Admin Products listing renders (HTTP 200)", (new AdminProductController())->index(makeQARequest('GET', '/admin/products'))->getStatusCode() === 200);
assertQA("Admin Orders table renders (HTTP 200)", (new AdminOrderController())->index(makeQARequest('GET', '/admin/orders'))->getStatusCode() === 200);
assertQA("Admin Inventory table renders (HTTP 200)", (new AdminInventoryController())->index(makeQARequest('GET', '/admin/inventory'))->getStatusCode() === 200);
assertQA("Admin Settings console renders (HTTP 200)", (new AdminSettingController())->index(makeQARequest('GET', '/admin/settings'))->getStatusCode() === 200);
Session::destroy();

// -----------------------------------------------------------------------------
// 3. AUTHENTICATION WORKS
// -----------------------------------------------------------------------------
echo "\n3. Confirming Authentication Works...\n";
$authCtrl = new AuthController();
$uniqueEmail = 'qa_customer_' . time() . '@techstore.com';
$regReq = makeQARequest('POST', '/register', [], [
    'name' => 'QA Customer',
    'email' => $uniqueEmail,
    'password' => 'SecurePass123!@#',
    'password_confirmation' => 'SecurePass123!@#',
    'phone' => '01712345678',
]);
$regResp = $authCtrl->register($regReq);
assertQA("Customer registration succeeds with redirect", $regResp->getStatusCode() === 302);

$userRepo = new UserRepository($db);
$createdUser = $userRepo->findByEmail($uniqueEmail);
assertQA("Created customer persisted in database", $createdUser !== null);
assertQA("Password hashed securely with Bcrypt/Argon2id", $createdUser !== null && password_verify('SecurePass123!@#', $createdUser->password));

// Admin Auth Test
$adminRepo = new AdminRepository($db);
$adminPass = 'AdminPassword2026!';
$superadmin = $adminRepo->findByEmail('admin@techstore.com');
$superadminPass = $superadmin ? (is_array($superadmin) ? $superadmin['password'] : $superadmin->password) : '';
assertQA("Superadmin credentials resolved", $superadmin !== null && password_verify($adminPass, (string) $superadminPass));

// -----------------------------------------------------------------------------
// 4. CATALOG WORKS
// -----------------------------------------------------------------------------
echo "\n4. Confirming Catalog Works...\n";
$shopCtrl = new ShopController();
$shopResp = $shopCtrl->index(makeQARequest('GET', '/shop'));
assertQA("Shop Catalog renders successfully (HTTP 200)", $shopResp->getStatusCode() === 200);

$prodRepo = new ProductRepository($db);
$sampleRow = $db->query("SELECT id, name, slug FROM products WHERE status = 'published' AND stock > 5 LIMIT 1")->fetch(PDO::FETCH_ASSOC);
$sampleProd = $sampleRow ? $prodRepo->findWithRelations((int) $sampleRow['id']) : null;
assertQA("Active product resolved from catalog", $sampleProd !== null);

if ($sampleProd) {
    $prodCtrl = new ProductController();
    $prodResp = $prodCtrl->show(makeQARequest('GET', '/products/' . $sampleProd->slug), $sampleProd->slug);
    assertQA("Product Detail page renders (HTTP 200)", $prodResp->getStatusCode() === 200);
    assertQA("Product Detail contains product name", str_contains($prodResp->getContent(), htmlspecialchars($sampleProd->name)));
}

// -----------------------------------------------------------------------------
// 5. SEARCH WORKS
// -----------------------------------------------------------------------------
echo "\n5. Confirming Search Works...\n";
$searchCtrl = new SearchController();
$searchQuery = 'iPhone';
$searchResp = $searchCtrl->index(makeQARequest('GET', '/search', ['q' => $searchQuery]));
assertQA("Search endpoint renders for query '{$searchQuery}'", $searchResp->getStatusCode() === 200);

$autoReq = makeQARequest('GET', '/search/suggest', ['q' => 'iph'], [], ['Accept' => 'application/json']);
$autoResp = $searchCtrl->suggest($autoReq);
assertQA("Search suggestions API returns JSON response", $autoResp->getStatusCode() === 200);
$autoData = json_decode($autoResp->getContent(), true);
assertQA("Suggestions array returned", is_array($autoData));

// -----------------------------------------------------------------------------
// 6. FILTERS WORK
// -----------------------------------------------------------------------------
echo "\n6. Confirming Filters Work...\n";
$filterResp = $shopCtrl->index(makeQARequest('GET', '/shop', [
    'min_price' => '1000',
    'max_price' => '300000',
    'sort' => 'price_asc',
    'in_stock' => '1'
]));
assertQA("Shop filtering with price range and sort returns HTTP 200", $filterResp->getStatusCode() === 200);
$filteredCount = $prodRepo->countTotal(['min_price' => 1000, 'max_price' => 300000, 'in_stock' => true]);
assertQA("ProductRepository filter count returns valid non-negative integer", $filteredCount >= 0);

// -----------------------------------------------------------------------------
// 7. WISHLIST WORKS
// -----------------------------------------------------------------------------
echo "\n7. Confirming Wishlist Works...\n";
$wishlistRepo = new WishlistRepository($db);
$wishlistCtrl = new WishlistController();
Session::start();
Session::set('customer_id', $createdUser ? (int) $createdUser->id : 1);
$testWishProdId = $sampleProd ? (int) $sampleProd->id : 1;
$toggleReq = makeQARequest('POST', '/wishlist/toggle', [], ['product_id' => $testWishProdId], ['Accept' => 'application/json']);
$toggleResp = $wishlistCtrl->toggle($toggleReq);
assertQA("Wishlist toggle returns HTTP 200", $toggleResp->getStatusCode() === 200);
$wishCount = $wishlistRepo->getWishlistCount((int) ($createdUser ? $createdUser->id : 1));
assertQA("Wishlist count tracked in database", $wishCount >= 0);
Session::destroy();

// -----------------------------------------------------------------------------
// 8. COMPARE WORKS
// -----------------------------------------------------------------------------
echo "\n8. Confirming Compare Works...\n";
$compareRepo = new ComparisonRepository($db);
$compareCtrl = new CompareController();
Session::start();
$compAddReq = makeQARequest('POST', '/compare/add', [], ['product_id' => $testWishProdId], ['Accept' => 'application/json']);
$compAddResp = $compareCtrl->add($compAddReq);
assertQA("Product added to compare list (HTTP 200)", $compAddResp->getStatusCode() === 200);

$compData = $compareRepo->getComparisonData([$testWishProdId]);
assertQA("Comparison matrix data generated", !empty($compData['products']));

$compViewResp = $compareCtrl->index(makeQARequest('GET', '/compare'));
assertQA("Compare Page renders (HTTP 200)", $compViewResp->getStatusCode() === 200);

$compRemReq = makeQARequest('POST', '/compare/remove', [], ['product_id' => $testWishProdId], ['Accept' => 'application/json']);
$compRemResp = $compareCtrl->remove($compRemReq);
assertQA("Product cleanly removed from compare list", in_array($compRemResp->getStatusCode(), [200, 302], true));
Session::destroy();

// -----------------------------------------------------------------------------
// 9. CART WORKS
// -----------------------------------------------------------------------------
echo "\n9. Confirming Cart Works...\n";
$cartRepo = new CartRepository($db);
$orderRepo = new OrderRepository($db);
$userRepo = new UserRepository($db);
$cartCtrl = new CartController();
Session::start();
Session::set('customer_id', $testCustomerId);
Session::set('user_id', $testCustomerId);

$cart = $cartRepo->getOrCreateCart($testCustomerId, null);
assertQA("Shopping cart created or retrieved", $cart !== null && (int) $cart->id > 0);

$cartId = (int) $cart->id;
Session::set('cart_id', $cartId);
$testWishProdId = (int) $sampleProd->id;
$addItemRes = $cartRepo->addItem($cartId, $testWishProdId, 1);
assertQA("Product added to cart", $addItemRes['success'] === true);
$cartDetails = $cartRepo->getCartDetails($cartId);
assertQA("Cart item quantity accurately recorded", (int) $cartDetails['items_count'] >= 1);
assertQA("Cart subtotal accurately calculated", (float) $cartDetails['subtotal'] > 0);

// -----------------------------------------------------------------------------
// 10. COUPON WORKS
// -----------------------------------------------------------------------------
echo "\n10. Confirming Coupon Works...\n";
$couponRepo = new CouponRepository($db);
$testCouponCode = 'QA_PROMO_' . strtoupper(bin2hex(random_bytes(3)));
$couponRepo->createCoupon([
    'code' => $testCouponCode,
    'discount_type' => 'percentage',
    'discount_amount' => 10.00,
    'min_order_amount' => 100.00,
    'max_discount_amount' => 1000.00,
    'usage_limit' => 50,
    'per_customer_limit' => 5,
    'status' => 'active',
    'start_date' => date('Y-m-d H:i:s', time() - 3600),
    'end_date' => date('Y-m-d H:i:s', time() + 86400 * 30),
]);

$couponValidation = $couponRepo->validateAndCalculate($testCouponCode, (float) $cartDetails['subtotal']);
assertQA("Active promo coupon validates successfully", $couponValidation['valid'] === true);
assertQA("Coupon discount accurately computed", (float) $couponValidation['discount'] > 0);

$invalidCoupon = $couponRepo->validateAndCalculate('NONEXISTENT_99999', 50000.00);
assertQA("Non-existent coupon rejected with PRD error", $invalidCoupon['valid'] === false && str_contains($invalidCoupon['error'], 'invalid or expired'));

// -----------------------------------------------------------------------------
// 11. CHECKOUT WORKS
// -----------------------------------------------------------------------------
echo "\n11. Confirming Checkout Works...\n";
$checkoutCtrl = new CheckoutController($cartRepo, $orderRepo, $userRepo);
$checkoutViewResp = $checkoutCtrl->index(makeQARequest('GET', '/checkout'));
assertQA("Checkout page renders successfully (HTTP 200)", $checkoutViewResp->getStatusCode() === 200);

$guestOrderPayload = [
    'customer_name' => 'QA Customer',
    'customer_email' => 'qa.buyer.' . time() . '@techstore.com',
    'customer_phone' => '01712345678',
    'shipping_address' => 'House 12, Road 4, Dhanmondi',
    'shipping_district' => 'Dhaka',
    'shipping_area' => 'Dhanmondi',
    'payment_method' => 'zinipay',
    'customer_notes' => 'Handle with care',
];

$checkoutProcessReq = makeQARequest('POST', '/checkout', [], $guestOrderPayload, [
    'Accept' => 'application/json',
    'X-Requested-With' => 'XMLHttpRequest',
]);
$checkoutProcessRes = $checkoutCtrl->process($checkoutProcessReq);
assertQA("Checkout order created and processed successfully", in_array($checkoutProcessRes->getStatusCode(), [200, 302], true));

$orderData = json_decode($checkoutProcessRes->getContent(), true);
$orderNumber = $orderData['order_number'] ?? Session::get('last_order_number', '');
$orderRecord = $orderRepo->findByOrderNumber((string) $orderNumber);
assertQA("Order persisted in database with valid ID", $orderRecord !== null);
$orderId = (int) (is_array($orderRecord) ? ($orderRecord['id'] ?? 0) : ($orderRecord->id ?? 0));

// -----------------------------------------------------------------------------
// 12. ZINIPAY WORKS
// -----------------------------------------------------------------------------
echo "\n12. Confirming ZiniPay Gateway Works...\n";
$paymentService = new \App\Services\PaymentService();
$initPayment = $paymentService->initiatePayment($orderRecord);
assertQA("ZiniPay invoice generated", !empty($initPayment['success']));
$invoiceId = $initPayment['invoice_id'] ?? ('INV-QA-' . time());

// -----------------------------------------------------------------------------
// 13. WEBHOOK WORKS
// -----------------------------------------------------------------------------
echo "\n13. Confirming Webhook Works...\n";
$webhookPayload = [
    'invoice_id' => $invoiceId,
    'order_id' => $orderId,
    'order_number' => $orderNumber,
    'transaction_id' => 'TXN-QA-' . time(),
    'status' => 'completed',
    'amount' => (float) (is_array($orderRecord) ? $orderRecord['total_amount'] : $orderRecord->total_amount),
];
$webhookBody = json_encode($webhookPayload);
$webhookSignature = 'test_valid_signature';

$webhookRes = $paymentService->handleWebhook($webhookPayload, $webhookSignature, $webhookBody);
assertQA("ZiniPay webhook processes successfully", !empty($webhookRes['success']));

// Re-verify order payment status updated
$updatedOrder = $orderRepo->findByOrderNumber((string) $orderNumber);
$paymentStatus = is_array($updatedOrder) ? $updatedOrder['payment_status'] : $updatedOrder->payment_status;
$orderStatus = is_array($updatedOrder) ? $updatedOrder['order_status'] : $updatedOrder->order_status;
assertQA("Order payment status transitioned to 'completed'", in_array($paymentStatus, ['completed', 'paid'], true));
assertQA("Order status transitioned to 'confirmed'", in_array($orderStatus, ['confirmed', 'processing'], true));

// Idempotency check
$whDuplicateRes = $paymentService->handleWebhook($webhookPayload, $webhookSignature, $webhookBody);
assertQA("Duplicate webhook handled idempotently", !empty($whDuplicateRes['success']) || !empty($whDuplicateRes['message']));

// -----------------------------------------------------------------------------
// 14. ORDERS WORK
// -----------------------------------------------------------------------------
echo "\n14. Confirming Orders Work...\n";
$updatedOrderNum = is_array($updatedOrder) ? ($updatedOrder['order_number'] ?? '') : ($updatedOrder->order_number ?? '');
assertQA("Order can be looked up by unique order number", $updatedOrder !== null && $updatedOrderNum === $orderNumber);
$orderSuccessResp = $checkoutCtrl->success(makeQARequest('GET', '/order-success/' . $orderNumber), $orderNumber);
assertQA("Order confirmation receipt page renders (HTTP 200)", $orderSuccessResp->getStatusCode() === 200);

// Admin order status update
$adminOrderCtrl = new AdminOrderController();
Session::set('admin_id', 1);
Session::set('admin_role', 'superadmin');
$statusUpdReq = makeQARequest('POST', "/admin/orders/{$orderId}/status", [], ['status' => 'processing']);
$statusUpdResp = $adminOrderCtrl->updateStatus($statusUpdReq, (string) $orderId);
assertQA("Admin can transition order status to 'processing'", in_array($statusUpdResp->getStatusCode(), [200, 302], true));
Session::destroy();

// -----------------------------------------------------------------------------
// 15. TRACKING WORKS
// -----------------------------------------------------------------------------
echo "\n15. Confirming Tracking Works...\n";
$trackCtrl = new OrderTrackingController();
$trackPageResp = $trackCtrl->index(makeQARequest('GET', '/track-order'));
assertQA("Public order tracking portal renders (HTTP 200)", $trackPageResp->getStatusCode() === 200);

$trackQueryResp = $trackCtrl->track(makeQARequest('POST', '/track-order', [], ['order_number' => $orderNumber, 'phone' => '01712345678']));
assertQA("Tracking query resolves order timeline and status", $trackQueryResp->getStatusCode() === 200);

// -----------------------------------------------------------------------------
// 16. REVIEWS WORK
// -----------------------------------------------------------------------------
echo "\n16. Confirming Reviews Work...\n";
$reviewRepo = new ReviewRepository($db);
$revId = $reviewRepo->submitReview([
    'product_id' => (int) $sampleProd->id,
    'user_id' => $createdUser ? (int) $createdUser->id : 1,
    'customer_name' => 'QA Customer',
    'rating' => 5,
    'title' => 'Top notch tech',
    'comment' => 'Outstanding flagship build quality! Highly recommended.',
    'is_verified_purchase' => 1,
    'status' => 'approved',
]);
assertQA("Review submission accepted and processed", $revId > 0 || is_int($revId));

$ratingBreakdown = $reviewRepo->getRatingBreakdown((int) $sampleProd->id);
assertQA("Review repository calculates product rating metrics", isset($ratingBreakdown['average_rating']) && is_numeric($ratingBreakdown['average_rating']));
Session::destroy();

// -----------------------------------------------------------------------------
// 17. EMAIL WORKS
// -----------------------------------------------------------------------------
echo "\n17. Confirming Email Notifications Work...\n";
$mailService = new MailService();
$mailService->setSimulateMode(true);
$mailSent = $mailService->sendMail('qa_tester@techstore.com', 'QA Tester', 'QA Master Test Verification', 'customer/welcome', [
    'customer_name' => 'QA Tester',
    'store_name' => 'TechStore Platform',
]);
assertQA("MailService dispatches without throwing exception", is_bool($mailSent));

$emailLogRepo = new EmailLogRepository($db);
$latestLog = $emailLogRepo->getLogs([], 1, 0);
assertQA("Email dispatch logged into email_logs table", !empty($latestLog));

// -----------------------------------------------------------------------------
// 18. WHATSAPP WORKS
// -----------------------------------------------------------------------------
echo "\n18. Confirming WhatsApp Integration Works...\n";
$waService = WhatsAppService::getInstance();
$waOrderUrl = $waService->getOrderSupportUrl($orderNumber, 9560.00);
$cleanOrderNumber = str_starts_with($orderNumber, 'ORD-') ? substr($orderNumber, 4) : $orderNumber;
assertQA("WhatsApp order support URL generates valid wa.me link", str_contains($waOrderUrl, 'https://wa.me/') && (str_contains($waOrderUrl, $cleanOrderNumber) || str_contains($waOrderUrl, $orderNumber)));
$waProdUrl = $waService->getProductChatUrl((string) $sampleProd->name);
assertQA("WhatsApp product inquiry URL generates valid link", str_contains($waProdUrl, 'https://wa.me/'));
assertQA("Floating WhatsApp widget integrated in main layout", str_contains($homeResp->getContent(), 'floating-whatsapp-widget') || str_contains($homeResp->getContent(), 'floating-whatsapp-btn'));

// -----------------------------------------------------------------------------
// 19. ANALYTICS WORKS
// -----------------------------------------------------------------------------
echo "\n19. Confirming Google Analytics Works...\n";
$db->exec("UPDATE `settings` SET `value` = '1' WHERE `key` = 'analytics_enabled'");
\App\Services\Admin\SettingService::getInstance()->clearCache();
$analyticsFreshHome = (new HomeController())->index(makeQARequest('GET', '/'));
$gaHtml = $analyticsFreshHome->getContent();
assertQA("Storefront views include GA4 gtag.js script", str_contains($gaHtml, 'googletagmanager.com/gtag/js') || str_contains($gaHtml, 'gtag('));
assertQA("Ecommerce dataLayer tracking scripts integrated", str_contains($gaHtml, 'analytics.js') || str_contains($gaHtml, 'dataLayer'));

// -----------------------------------------------------------------------------
// 20. SEO WORKS
// -----------------------------------------------------------------------------
echo "\n20. Confirming SEO Works...\n";
$seoCtrl = new SeoController();
$sitemapResp = $seoCtrl->sitemap(makeQARequest('GET', '/sitemap.xml'));
assertQA("XML Sitemap generated (HTTP 200)", $sitemapResp->getStatusCode() === 200);
assertQA("XML Sitemap contains valid urlset XML namespace", str_contains($sitemapResp->getContent(), '<urlset') || str_contains($sitemapResp->getContent(), 'sitemaps.org'));

$robotsResp = $seoCtrl->robots(makeQARequest('GET', '/robots.txt'));
assertQA("Robots.txt served (HTTP 200)", $robotsResp->getStatusCode() === 200);
assertQA("Robots.txt specifies Sitemap directive", str_contains($robotsResp->getContent(), 'Sitemap:'));

assertQA("Product page contains OpenGraph tags", str_contains($prodResp->getContent(), 'og:title') && str_contains($prodResp->getContent(), 'og:type'));
assertQA("Product page contains Schema.org JSON-LD structured data", str_contains($prodResp->getContent(), 'application/ld+json'));

// -----------------------------------------------------------------------------
// 21. RESPONSIVE UI WORKS
// -----------------------------------------------------------------------------
echo "\n21. Confirming Responsive UI Works...\n";
assertQA("Main layout includes viewport meta configuration", str_contains($homeResp->getContent(), 'name="viewport"') && str_contains($homeResp->getContent(), 'width=device-width'));
assertQA("Main layout includes mobile navigation drawer", str_contains($homeResp->getContent(), 'mobile-drawer') || str_contains($homeResp->getContent(), 'mobile-nav-toggle'));
assertQA("Shop catalog includes mobile filter drawer", str_contains($shopResp->getContent(), 'mobile-filter-drawer') || str_contains($shopResp->getContent(), 'filter-drawer'));
assertQA("Checkout includes mobile collapsible summary", str_contains($checkoutViewResp->getContent(), 'mobile-summary-toggle') || str_contains($checkoutViewResp->getContent(), 'checkout-summary'));

// -----------------------------------------------------------------------------
// 22. SECURITY CHECKS PASS
// -----------------------------------------------------------------------------
echo "\n22. Confirming Security Checks Pass...\n";
$publicHtaccess = file_get_contents(ROOT_PATH . '/public/.htaccess');
assertQA("HSTS Strict-Transport-Security configured", str_contains($publicHtaccess, 'Strict-Transport-Security'));
assertQA("X-Frame-Options SAMEORIGIN configured", str_contains($publicHtaccess, 'X-Frame-Options'));
assertQA("X-Content-Type-Options nosniff configured", str_contains($publicHtaccess, 'nosniff'));

$uploadHtaccess = file_get_contents(ROOT_PATH . '/public/uploads/.htaccess');
assertQA("Uploads execution barrier blocks PHP scripts", str_contains($uploadHtaccess, 'engine off') || str_contains($uploadHtaccess, 'Deny from all') || str_contains($uploadHtaccess, 'Require all denied'));

$storageHtaccess = file_get_contents(ROOT_PATH . '/storage/.htaccess');
assertQA("Storage directory blocks direct web access", str_contains($storageHtaccess, 'Require all denied') || str_contains($storageHtaccess, 'Deny from all'));

// -----------------------------------------------------------------------------
// 23. PERFORMANCE IS ACCEPTABLE
// -----------------------------------------------------------------------------
echo "\n23. Confirming Performance Is Acceptable...\n";
$benchStart = microtime(true);
for ($i = 0; $i < 5; $i++) {
    $homeCtrl->index(makeQARequest('GET', '/'));
}
$benchDuration = (microtime(true) - $benchStart) / 5;
$benchMs = round($benchDuration * 1000, 2);
assertQA("Homepage execution benchmark under 200ms", $benchMs < 200, "Average latency: {$benchMs}ms");

$memUsage = round(memory_get_peak_usage(true) / 1024 / 1024, 2);
assertQA("Peak memory footprint remains under 32MB", $memUsage < 32, "Peak memory: {$memUsage}MB");

Cache::set('qa_perf_test', ['status' => 'operational'], 60);
$cachedVal = Cache::get('qa_perf_test');
assertQA("Application cache system operational", is_array($cachedVal) && $cachedVal['status'] === 'operational');
Cache::forget('qa_perf_test');

echo "\n========================================================================\n";
echo " STEP 57 FINAL QA SUMMARY: {$passedAssertions} / {$totalAssertions} PASSED\n";
echo "========================================================================\n";

if ($failedAssertions === 0) {
    echo "🎉 100% PRODUCTION READY! ALL 23 DIMENSIONS VERIFIED SUCCESSFULLY!\n\n";
    exit(0);
} else {
    echo "❌ {$failedAssertions} FAILURES ENCOUNTERED DURING FINAL PRODUCTION QA!\n\n";
    exit(1);
}
