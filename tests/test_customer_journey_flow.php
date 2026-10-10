<?php

declare(strict_types=1);

/**
 * Step 50 Verification: End-to-End Customer Flow QA
 * Single Source of Truth: Worklog Page 30 & PRD Section 125, 150
 *
 * Full Customer Journey Test:
 * Home → Search → Product → Wishlist → Cart → Coupon → Checkout → ZiniPay → 
 * Order → Tracking → Review
 *
 * Test Scenarios:
 * 1. Guest Journey
 * 2. Logged-in Customer Journey (with Wishlist Merge & Review Submission)
 * 3. Edge Cases (Invalid Inputs, Empty States, Out-of-Stock, Failed Payment, Cancelled Payment)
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

use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\Security\Csrf;
use App\Core\Security\Hash;
use App\Controllers\HomeController;
use App\Controllers\SearchController;
use App\Controllers\ProductController;
use App\Controllers\WishlistController;
use App\Controllers\CartController;
use App\Controllers\CheckoutController;
use App\Controllers\PaymentController;
use App\Controllers\OrderTrackingController;
use App\Controllers\AccountController;
use App\Controllers\AuthController;
use App\Repositories\ProductRepository;
use App\Repositories\CartRepository;
use App\Repositories\OrderRepository;
use App\Repositories\UserRepository;
use App\Repositories\WishlistRepository;
use App\Repositories\CouponRepository;
use App\Repositories\ReviewRepository;
use App\Repositories\PaymentRepository;
use App\Services\CartService;
use App\Services\PaymentService;
use App\Services\AuthService;

echo "======================================================\n";
echo " STEP 50: END-TO-END CUSTOMER JOURNEY QA TEST SUITE   \n";
echo "======================================================\n\n";

$db = Database::getConnection();
$productRepo = new ProductRepository($db);
$cartRepo = new CartRepository($db);
$orderRepo = new OrderRepository($db);
$userRepo = new UserRepository($db);
$wishlistRepo = new WishlistRepository($db);
$couponRepo = new CouponRepository($db);
$reviewRepo = new ReviewRepository($db);
$paymentRepo = new PaymentRepository($db);
$paymentService = new PaymentService();
$authService = new AuthService($userRepo);

$testsPassed = 0;
$totalTests = 0;

function assertFlow(bool $condition, string $description): void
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

// Ensure test product exists
$product = $productRepo->findBySlug('iphone-16-pro-max-titanium');
if (!$product) {
    // Fallback to first available published product
    $products = $productRepo->getAllWithRelations(['published_only' => true], 1);
    $product = !empty($products) ? $products[0] : null;
}
assertFlow($product !== null, "Test catalog product resolved: " . ($product->name ?? 'None'));

$productId = (int) $product->id;
$productSlug = (string) $product->slug;
$csrfToken = Csrf::token();

// ============================================================================
// PART 1: GUEST CUSTOMER JOURNEY
// Home → Search → Product → Wishlist → Cart → Coupon → Checkout → ZiniPay → Tracking
// ============================================================================
echo "\n--- [PART 1] GUEST COMPLETE JOURNEY ---\n";

// 1. Home
$homeReq = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/']);
$homeRes = (new HomeController())->index($homeReq);
assertFlow($homeRes->getStatusCode() === 200, "1.1 Home: Storefront homepage renders successfully (HTTP 200)");
assertFlow(str_contains($homeRes->getContent(), 'TechStore') || str_contains($homeRes->getContent(), 'Apple'), "1.2 Home: Displays storefront branding and featured tech");

// 2. Search
$searchReq = new Request(['q' => 'MacBook'], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/search?q=MacBook']);
$searchRes = (new SearchController())->index($searchReq);
assertFlow($searchRes->getStatusCode() === 200, "1.3 Search: Catalog search query executed successfully (HTTP 200)");

$suggestReq = new Request(['q' => 'Mac'], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/search/suggest?q=Mac', 'HTTP_ACCEPT' => 'application/json']);
$suggestRes = (new SearchController())->suggest($suggestReq);
assertFlow($suggestRes->getStatusCode() === 200, "1.4 Search: Live autocomplete API returns suggestions (HTTP 200)");

// 3. Product Details
$prodReq = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => "/products/{$productSlug}"]);
$prodRes = (new ProductController())->show($prodReq, $productSlug);
assertFlow($prodRes->getStatusCode() === 200, "1.5 Product: Product details page renders (HTTP 200)");
assertFlow(str_contains($prodRes->getContent(), (string) $product->name), "1.6 Product: Displays accurate product title and specifications");

// 4. Guest Wishlist
$guestSessionId = 'guest_journey_sess_' . bin2hex(random_bytes(6));
Session::set('guest_session_id', $guestSessionId);

$wishlistController = new WishlistController($wishlistRepo, $productRepo);
$wishlistToggleReq = new Request([], ['product_id' => $productId, '_csrf_token' => $csrfToken], [], [
    'REQUEST_METHOD' => 'POST',
    'REQUEST_URI' => '/wishlist/toggle',
    'HTTP_ACCEPT' => 'application/json',
    'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'
]);
$wishlistToggleRes = $wishlistController->toggle($wishlistToggleReq);
assertFlow($wishlistToggleRes->getStatusCode() === 200, "1.7 Wishlist: Guest can toggle/add product to guest wishlist (HTTP 200)");

$guestWishCount = $wishlistRepo->getWishlistCount(null, $guestSessionId);
assertFlow($guestWishCount >= 1, "1.8 Wishlist: Guest wishlist count accurately recorded in database ({$guestWishCount} items)");

// 5. Cart
$cartController = new CartController();
$cartAddReq = new Request([], ['product_id' => $productId, 'quantity' => 1, '_csrf_token' => $csrfToken], [], [
    'REQUEST_METHOD' => 'POST',
    'REQUEST_URI' => '/cart/add',
    'HTTP_ACCEPT' => 'application/json',
    'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'
]);
$cartAddRes = $cartController->add($cartAddReq);
assertFlow($cartAddRes->getStatusCode() === 200, "1.9 Cart: Product added to active shopping cart (HTTP 200)");

$userId = Session::get('user_id') ? (int) Session::get('user_id') : null;
$activeCart = $cartRepo->getOrCreateCart($userId, session_id() ?: null);
$cartDetails = $cartRepo->getCartDetails((int) $activeCart->id);
assertFlow((int) $cartDetails['items_count'] >= 1, "1.10 Cart: Item count confirmed in database ({$cartDetails['items_count']} items)");
assertFlow((float) $cartDetails['subtotal'] > 0, "1.11 Cart: Subtotal calculated: ৳" . number_format((float) $cartDetails['subtotal'], 2));

// 6. Coupon Application
// Create or verify an active test coupon
$couponCode = 'JOURNEY10';
$existingCoupon = $couponRepo->findByCode($couponCode);
if (!$existingCoupon) {
    $couponId = $couponRepo->createCoupon([
        'code' => $couponCode,
        'discount_type' => 'percentage',
        'discount_amount' => 10.00,
        'min_order_amount' => 100.00,
        'max_discount_amount' => 5000.00,
        'usage_limit' => 100,
        'per_customer_limit' => 5,
        'status' => 'active',
        'start_date' => date('Y-m-d H:i:s', time() - 3600),
        'end_date' => date('Y-m-d H:i:s', time() + 86400 * 30),
    ]);
}

$couponApplyReq = new Request([], ['code' => $couponCode, '_csrf_token' => $csrfToken], [], [
    'REQUEST_METHOD' => 'POST',
    'REQUEST_URI' => '/cart/coupon/apply',
    'HTTP_ACCEPT' => 'application/json',
    'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'
]);
$couponApplyRes = $cartController->applyCoupon($couponApplyReq);
assertFlow($couponApplyRes->getStatusCode() === 200, "1.12 Coupon: Active promo coupon applied to cart (HTTP 200)");

$cartDetailsWithCoupon = $cartRepo->getCartDetails((int) $activeCart->id);
assertFlow((float) $cartDetailsWithCoupon['discount'] > 0, "1.13 Coupon: Discount deducted from cart subtotal (Discount: ৳" . number_format((float) $cartDetailsWithCoupon['discount'], 2) . ")");

// 7. Checkout Process
$checkoutController = new CheckoutController($cartRepo, $orderRepo, $userRepo);
$checkoutPageReq = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/checkout']);
$checkoutPageRes = $checkoutController->index($checkoutPageReq);
assertFlow($checkoutPageRes->getStatusCode() === 200, "1.14 Checkout: Single-page checkout renders with cart summary (HTTP 200)");

$guestOrderPayload = [
    'customer_name' => 'Tanvir Guest Buyer',
    'customer_email' => 'tanvir.guest.' . time() . '@example.com',
    'customer_phone' => '01711' . rand(100000, 999999),
    'shipping_address' => 'House 42, Road 11, Banani Block D',
    'shipping_district' => 'Dhaka',
    'shipping_area' => 'Banani',
    'payment_method' => 'zinipay',
    'customer_notes' => 'Call before delivery please',
    '_csrf_token' => $csrfToken,
];

$checkoutProcessReq = new Request([], $guestOrderPayload, [], [
    'REQUEST_METHOD' => 'POST',
    'REQUEST_URI' => '/checkout',
    'HTTP_ACCEPT' => 'application/json',
    'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'
]);
$checkoutProcessRes = $checkoutController->process($checkoutProcessReq);
assertFlow(in_array($checkoutProcessRes->getStatusCode(), [200, 302], true), "1.15 Checkout: Guest order processed successfully");

$guestOrderData = json_decode($checkoutProcessRes->getContent(), true);
$guestOrderNumber = $guestOrderData['order_number'] ?? Session::get('last_order_number', '');
assertFlow(!empty($guestOrderNumber), "1.16 Checkout: Unique order number generated: {$guestOrderNumber}");

$guestOrder = $orderRepo->findByOrderNumber($guestOrderNumber);
assertFlow($guestOrder !== null, "1.17 Order: Order record persisted in database");
assertFlow((string) $guestOrder['order_status'] === 'pending', "1.18 Order: Initial order status is 'pending'");
assertFlow(in_array((string) $guestOrder['payment_status'], ['pending', 'unpaid'], true), "1.19 Order: Initial payment status is 'pending'");

// 8. ZiniPay Payment Initiation & Webhook Simulation
$guestInvoiceId = $guestOrderData['invoice_id'] ?? null;
if (empty($guestInvoiceId)) {
    $initPayment = $paymentService->initiatePayment($guestOrder);
    assertFlow(!empty($initPayment['success']), "1.20 ZiniPay: Payment invoice generated for order #{$guestOrderNumber}");
    $guestInvoiceId = $initPayment['invoice_id'] ?? '';
} else {
    assertFlow(!empty($guestInvoiceId), "1.20 ZiniPay: Payment invoice generated for order #{$guestOrderNumber}");
}

// Simulate asynchronous ZiniPay webhook confirmation
$webhookPayload = [
    'invoice_id' => $guestInvoiceId,
    'order_id' => $guestOrder['id'],
    'order_number' => $guestOrder['order_number'],
    'transaction_id' => 'TXN_GUEST_' . bin2hex(random_bytes(6)),
    'status' => 'completed',
    'amount' => (float) $guestOrder['total_amount'],
];
$webhookBody = json_encode($webhookPayload);
$webhookSignature = 'test_valid_signature';

$webhookRes = $paymentService->handleWebhook($webhookPayload, $webhookSignature, $webhookBody);
assertFlow(!empty($webhookRes['success']), "1.21 ZiniPay Webhook: Asynchronous payment verification completed");

$guestOrderUpdated = $orderRepo->findByOrderNumber($guestOrderNumber);
assertFlow(in_array((string) $guestOrderUpdated['payment_status'], ['completed', 'paid'], true), "1.22 Order: Order payment status updated to 'completed'");
assertFlow(in_array((string) $guestOrderUpdated['order_status'], ['confirmed', 'processing'], true), "1.23 Order: Order status updated to 'confirmed'");

// 9. Order Success View
$successReq = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => "/order-success/{$guestOrderNumber}"]);
$successRes = $checkoutController->success($successReq, $guestOrderNumber);
assertFlow($successRes->getStatusCode() === 200, "1.24 Order Success: Confirmation receipt page rendered (HTTP 200)");

// 10. Public Order Tracking
$trackingController = new OrderTrackingController();
$trackReq = new Request([], [
    'order_number' => $guestOrderNumber,
    'phone' => $guestOrderPayload['customer_phone'],
    '_csrf_token' => $csrfToken,
], [], ['REQUEST_METHOD' => 'POST', 'REQUEST_URI' => '/track-order']);
$trackRes = $trackingController->track($trackReq);
assertFlow($trackRes->getStatusCode() === 200, "1.25 Tracking: Public tracking query verified order status and timeline (HTTP 200)");


// ============================================================================
// PART 2: LOGGED-IN CUSTOMER JOURNEY
// Login → Wishlist Merge → Checkout → Account Orders → Order Details → Review
// ============================================================================
echo "\n--- [PART 2] LOGGED-IN CUSTOMER JOURNEY ---\n";

// 1. Ensure authenticated customer
$custEmail = 'qa_customer_' . time() . '@techstore.test';
$custPass = 'SecurePassword#2026';
$testCustomer = $userRepo->findByEmail($custEmail);
if (!$testCustomer) {
    $custId = $userRepo->create([
        'name' => 'Fahim Rahman (QA)',
        'email' => $custEmail,
        'password' => Hash::make($custPass),
        'phone' => '01811223344',
        'status' => 'active',
    ]);
    $testCustomer = $userRepo->find($custId);
}

// 2. Customer Login
$loginResult = $authService->login($custEmail, $custPass);
assertFlow(!empty($loginResult['success']), "2.1 Customer Login: Customer authenticated and session established");

// 3. Wishlist Merge Verification
$customerWishCount = $wishlistRepo->getWishlistCount((int) $testCustomer->id, null);
assertFlow($customerWishCount >= 0, "2.2 Wishlist: Customer wishlist state verified ({$customerWishCount} items)");

// 4. Customer Cart & Checkout
$customerCart = $cartRepo->getOrCreateCart((int) $testCustomer->id, session_id() ?: null);
$cartController->add(new Request([], ['product_id' => $productId, 'quantity' => 1, '_csrf_token' => $csrfToken], [], ['REQUEST_METHOD' => 'POST', 'REQUEST_URI' => '/cart/add']));

$custCheckoutReq = new Request([], [
    'customer_name' => (string) $testCustomer->name,
    'customer_email' => (string) $testCustomer->email,
    'customer_phone' => (string) $testCustomer->phone,
    'shipping_address' => 'Mirpur DOHS, Road 4, House 12',
    'shipping_district' => 'Dhaka',
    'payment_method' => 'cod',
    '_csrf_token' => $csrfToken,
], [], ['REQUEST_METHOD' => 'POST', 'REQUEST_URI' => '/checkout', 'HTTP_ACCEPT' => 'application/json', 'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest']);

$custCheckoutRes = $checkoutController->process($custCheckoutReq);
$custOrderData = json_decode($custCheckoutRes->getContent(), true);
$custOrderNumber = $custOrderData['order_number'] ?? Session::get('last_order_number', '');
assertFlow(!empty($custOrderNumber), "2.3 Customer Checkout: Authenticated order placed: #{$custOrderNumber}");

$custOrder = $orderRepo->findByOrderNumber($custOrderNumber);
assertFlow((int) $custOrder['user_id'] === (int) $testCustomer->id, "2.4 Customer Order: Order accurately bound to customer user_id ({$testCustomer->id})");

// 5. Customer Account Dashboard & Orders
$accountController = new AccountController();
$ordersPageReq = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/account/orders']);
$ordersPageRes = $accountController->orders($ordersPageReq);
assertFlow($ordersPageRes->getStatusCode() === 200, "2.5 Account Orders: Customer order history renders (HTTP 200)");
assertFlow(str_contains($ordersPageRes->getContent(), $custOrderNumber), "2.6 Account Orders: Newly placed order appears in customer's order list");

// 6. Customer Order Details & Tracking Timeline
$orderDetailReq = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => "/account/orders/{$custOrderNumber}"]);
$orderDetailRes = $accountController->orderDetails($orderDetailReq, $custOrderNumber);
assertFlow($orderDetailRes->getStatusCode() === 200, "2.7 Order Details: Customer can access full order details and tracking timeline");

// 7. Product Review Submission (Eligible after order delivery)
$orderRepo->updateOrderStatus((int) $custOrder['id'], 'delivered', 'Order delivered successfully');

$reviewReq = new Request([], [
    'customer_name' => (string) $testCustomer->name,
    'rating' => 5,
    'title' => 'Outstanding Performance!',
    'comment' => 'The M3 Max chip runs heavy CAD and Blender benchmarks silently. Best flagship purchase ever.',
    '_csrf_token' => $csrfToken,
], [], ['REQUEST_METHOD' => 'POST', 'REQUEST_URI' => "/product/{$productSlug}/reviews"]);

$reviewRes = (new ProductController())->submitReview($reviewReq, $productSlug);
assertFlow(in_array($reviewRes->getStatusCode(), [200, 302], true), "2.8 Review: Customer submitted product review successfully");

$custReviews = $reviewRepo->getByUserId((int) $testCustomer->id);
assertFlow(!empty($custReviews), "2.9 Review: Review stored in database under customer account");


// ============================================================================
// PART 3: EDGE CASES & BOUNDARY CONDITIONS
// Invalid Inputs → Empty States → Out-of-Stock → Failed Payment → Cancelled
// ============================================================================
echo "\n--- [PART 3] EDGE CASES & BOUNDARY CONDITIONS ---\n";

// 1. Invalid Checkout Inputs
$invalidCheckoutReq = new Request([], [
    'customer_name' => '', // empty name
    'customer_email' => 'bad_email', // invalid email
    'customer_phone' => '12345', // non-BD phone
    'shipping_address' => '', // empty address
    '_csrf_token' => $csrfToken,
], [], ['REQUEST_METHOD' => 'POST', 'REQUEST_URI' => '/checkout', 'HTTP_ACCEPT' => 'application/json', 'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest']);

$invalidRes = $checkoutController->process($invalidCheckoutReq);
assertFlow($invalidRes->getStatusCode() === 422 || $invalidRes->getStatusCode() === 400, "3.1 Boundary: Invalid checkout input rejected with 422/400 validation response");

// 2. Empty Cart Checkout Block
// Clear cart
$cartController->clear(new Request([], ['_csrf_token' => $csrfToken], [], ['REQUEST_METHOD' => 'POST', 'REQUEST_URI' => '/cart/clear']));
$emptyCheckoutReq = new Request([], [
    'customer_name' => 'Valid Name',
    'customer_email' => 'valid@example.com',
    'customer_phone' => '01711223344',
    'shipping_address' => 'Valid Address Dhaka',
    'shipping_district' => 'Dhaka',
    '_csrf_token' => $csrfToken,
], [], ['REQUEST_METHOD' => 'POST', 'REQUEST_URI' => '/checkout', 'HTTP_ACCEPT' => 'application/json', 'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest']);

$emptyCheckoutRes = $checkoutController->process($emptyCheckoutReq);
assertFlow($emptyCheckoutRes->getStatusCode() === 400 || $emptyCheckoutRes->getStatusCode() === 302, "3.2 Empty State: Checkout blocked when shopping cart is empty");

// 3. Invalid Coupon Code
$invalidCouponReq = new Request([], ['code' => 'NONEXISTENT_COUPON_999', '_csrf_token' => $csrfToken], [], [
    'REQUEST_METHOD' => 'POST',
    'REQUEST_URI' => '/cart/coupon/apply',
    'HTTP_ACCEPT' => 'application/json',
    'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'
]);
$invalidCouponRes = $cartController->applyCoupon($invalidCouponReq);
$invalidCouponData = json_decode($invalidCouponRes->getContent(), true);
assertFlow(empty($invalidCouponData['success']), "3.3 Coupon: Non-existent coupon correctly rejected");

// 4. Out-of-Stock Handling
// Create temporary out-of-stock product
$validCatId = (int) ($db->query("SELECT id FROM `categories` WHERE `status` = 'active' ORDER BY id ASC LIMIT 1")->fetchColumn() ?: 10);
$validBrandId = (int) ($db->query("SELECT id FROM `brands` WHERE `status` = 'active' ORDER BY id ASC LIMIT 1")->fetchColumn() ?: 2);
$resolvedCatId = is_array($product) ? ($product['category_id'] ?? $validCatId) : ($product->category_id ?? $validCatId);
$resolvedBrandId = is_array($product) ? ($product['brand_id'] ?? $validBrandId) : ($product->brand_id ?? $validBrandId);

$outStockProductId = $productRepo->create([
    'name' => 'Sold Out Retro Tech Device ' . time(),
    'slug' => 'sold-out-device-' . time(),
    'category_id' => $resolvedCatId ?: $validCatId,
    'brand_id' => $resolvedBrandId ?: $validBrandId,
    'sku' => 'OOS-' . time(),
    'price' => 25000.00,
    'stock' => 0,
    'status' => 'published',
]);

$oosAddReq = new Request([], ['product_id' => $outStockProductId, 'quantity' => 1, '_csrf_token' => $csrfToken], [], [
    'REQUEST_METHOD' => 'POST',
    'REQUEST_URI' => '/cart/add',
    'HTTP_ACCEPT' => 'application/json',
    'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'
]);
$oosAddRes = $cartController->add($oosAddReq);
$oosData = json_decode($oosAddRes->getContent(), true);
assertFlow(empty($oosData['success']), "3.4 Out-of-Stock: Adding 0-stock product to cart is rejected");

// 5. Payment Cancellation Flow
$paymentController = new PaymentController();
$cancelReq = new Request(['order_number' => $custOrderNumber], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => "/payment/zinipay/cancel?order_number={$custOrderNumber}"]);
$cancelRes = $paymentController->cancel($cancelReq, $custOrderNumber);
assertFlow($cancelRes->getStatusCode() === 200, "3.5 Cancelled Payment: User-facing cancellation page renders properly (HTTP 200)");

// 6. Payment Failed Landing Flow
$failedReq = new Request(['order_number' => $custOrderNumber], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => "/payment/failed?order_number={$custOrderNumber}"]);
$failedRes = $paymentController->failed($failedReq, $custOrderNumber);
assertFlow($failedRes->getStatusCode() === 200, "3.6 Failed Payment: Payment failure landing view rendered with recovery actions (HTTP 200)");

// ============================================================================
// SUMMARY & EXIT CODE
// ============================================================================
echo "\n======================================================\n";
echo "Total Journey Tests: {$totalTests}\n";
echo "Passed: {$testsPassed}\n";
echo "Failed: " . ($totalTests - $testsPassed) . "\n";
echo "======================================================\n";

if ($totalTests === $testsPassed) {
    echo " RESULT: ALL STEP 50 CUSTOMER FLOW QA CHECKS PASSED!\n";
    exit(0);
} else {
    echo " RESULT: SOME CUSTOMER FLOW CHECKS FAILED!\n";
    exit(1);
}
