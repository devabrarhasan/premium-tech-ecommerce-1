<?php

declare(strict_types=1);

/**
 * Step 23 Verification: Coupon System
 * Single Source of Truth: PRD Sections 57 & 94 & Worklog Step 23
 * 
 * Verifies:
 * - Domain Models (Coupon, CouponUsage)
 * - Calculation engine: Percentage, Fixed, Max Discount Capping, Subtotal Ceiling
 * - Validation barriers: Active status, Date bounds (Start/End), Total usage limit, Per-customer limit, Min order amount
 * - Case-insensitive & whitespace trimmed coupon code lookup
 * - Cart integration: CartRepository::applyCoupon(), CartRepository::removeCoupon()
 * - Auto-revalidation on cart mutation (subtotal threshold drop protection)
 * - CartController HTTP endpoints (POST /cart/coupon/apply, POST /api/cart/coupon/apply, POST /cart/coupon/remove, POST /api/cart/coupon/remove)
 * - Admin Coupon Management CRUD (GET /admin/coupons, GET /admin/coupons/create, POST /admin/coupons, POST /admin/coupons/{id}, POST /admin/coupons/{id}/toggle-status, POST /admin/coupons/{id}/delete)
 * - Storefront & Admin Views rendering (PRD Section 57 UI, Admin table, Create/Edit forms)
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
use App\Controllers\CartController;
use App\Controllers\Admin\CouponController as AdminCouponController;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Repositories\CartRepository;
use App\Repositories\CouponRepository;

echo "======================================================\n";
echo " STEP 23: COUPON SYSTEM VERIFICATION SUITE            \n";
echo "======================================================\n\n";

$db = Database::getConnection();
$couponRepo = new CouponRepository($db);
$cartRepo = new CartRepository($db);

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

    return new Request($query, $body, [], $server, []);
}

// ----------------------------------------------------
// Section 1: Domain Models & Helper Methods
// ----------------------------------------------------
echo "--- 1. Testing Domain Models (Coupon, CouponUsage) ---\n";

$percentCoupon = new Coupon([
    'id' => 101,
    'code' => 'TECH15',
    'discount_type' => 'percentage',
    'discount_amount' => 15.00,
    'min_order_amount' => 1000.00,
    'max_discount_amount' => 3000.00,
    'usage_limit' => 100,
    'per_customer_limit' => 1,
    'used_count' => 5,
    'status' => 'active',
]);

assertTest($percentCoupon->isPercentage() === true, "Coupon identifies as percentage discount");
assertTest($percentCoupon->isFixed() === false, "Coupon correctly identifies it is not fixed");
assertTest($percentCoupon->isActive() === true, "Coupon correctly identifies active status");
assertTest($percentCoupon->hasExpired() === false, "Coupon with no end date has not expired");
assertTest($percentCoupon->isExhausted() === false, "Coupon with 5/100 used is not exhausted");
assertTest($percentCoupon->formatDiscount() === '15% OFF', "Coupon formats discount as '15% OFF'");

$fixedCoupon = new Coupon([
    'id' => 102,
    'code' => 'SAVE500',
    'discount_type' => 'fixed',
    'discount_amount' => 500.00,
    'min_order_amount' => 2000.00,
    'max_discount_amount' => null,
    'usage_limit' => 10,
    'per_customer_limit' => 2,
    'used_count' => 10,
    'status' => 'active',
]);

assertTest($fixedCoupon->isFixed() === true, "Fixed coupon identifies as fixed type");
assertTest($fixedCoupon->isExhausted() === true, "Coupon with 10/10 used is identified as exhausted");
assertTest($fixedCoupon->formatDiscount() === '৳500 OFF', "Coupon formats discount as '৳500 OFF'");

$expiredCoupon = new Coupon([
    'id' => 103,
    'code' => 'OLDCODE',
    'discount_type' => 'fixed',
    'discount_amount' => 200.00,
    'end_date' => date('Y-m-d H:i:s', time() - 86400),
    'status' => 'active',
]);
assertTest($expiredCoupon->hasExpired() === true, "Coupon with past end date identifies as expired");

$usageModel = new CouponUsage([
    'id' => 1,
    'coupon_id' => 101,
    'user_id' => 5,
    'order_id' => 1001,
    'discount_amount' => 1500.00,
]);
assertTest($usageModel->coupon_id == 101 && $usageModel->discount_amount == 1500.00, "CouponUsage model hydrates attributes accurately");

// ----------------------------------------------------
// Section 2: Pure Calculation Engine
// ----------------------------------------------------
echo "\n--- 2. Testing Discount Calculation Engine ---\n";

// Percentage: 15% on ৳10,000 = ৳1,500
$calc1 = $percentCoupon->calculateDiscount(10000.00);
assertTest(abs($calc1 - 1500.00) < 0.01, "Percentage calculation: 15% of ৳10,000 = ৳1,500");

// Percentage with cap: 15% on ৳40,000 = ৳6,000, capped at max_discount_amount (৳3,000)
$calc2 = $percentCoupon->calculateDiscount(40000.00);
assertTest(abs($calc2 - 3000.00) < 0.01, "Percentage calculation: capped at max ৳3,000 when calculated discount is ৳6,000");

// Fixed: ৳500 on ৳5,000 = ৳500
$calc3 = $fixedCoupon->calculateDiscount(5000.00);
assertTest(abs($calc3 - 500.00) < 0.01, "Fixed calculation: ৳500 on ৳5,000 subtotal gives ৳500 discount");

// Fixed subtotal ceiling: ৳500 on ৳300 = ৳300 max
$calc4 = $fixedCoupon->calculateDiscount(300.00);
assertTest(abs($calc4 - 300.00) < 0.01, "Fixed calculation: discount capped at subtotal (৳300) when subtotal < voucher amount");

// Zero subtotal
assertTest($percentCoupon->calculateDiscount(0.00) === 0.00, "Zero subtotal yields 0.00 discount");

// ----------------------------------------------------
// Section 3: CouponRepository Validation Engine
// ----------------------------------------------------
echo "\n--- 3. Testing Repository Validation Barriers ---\n";

// Clean any preexisting test coupons
$db->exec("DELETE FROM `coupons` WHERE `code` LIKE 'TEST_%'");

// Create test fixtures in database
$validPercentId = $couponRepo->createCoupon([
    'code' => 'TEST_PCT10',
    'discount_type' => 'percentage',
    'discount_amount' => 10.00,
    'min_order_amount' => 5000.00,
    'max_discount_amount' => 1500.00,
    'usage_limit' => 50,
    'per_customer_limit' => 2,
    'status' => 'active',
]);

$validFixedId = $couponRepo->createCoupon([
    'code' => 'TEST_FIXED500',
    'discount_type' => 'fixed',
    'discount_amount' => 500.00,
    'min_order_amount' => 3000.00,
    'usage_limit' => 100,
    'per_customer_limit' => 1,
    'status' => 'active',
]);

$inactiveId = $couponRepo->createCoupon([
    'code' => 'TEST_INACTIVE',
    'discount_type' => 'fixed',
    'discount_amount' => 200.00,
    'status' => 'inactive',
]);

$expiredId = $couponRepo->createCoupon([
    'code' => 'TEST_EXPIRED',
    'discount_type' => 'fixed',
    'discount_amount' => 300.00,
    'end_date' => date('Y-m-d H:i:s', time() - 3600),
    'status' => 'active',
]);

$futureId = $couponRepo->createCoupon([
    'code' => 'TEST_FUTURE',
    'discount_type' => 'percentage',
    'discount_amount' => 20.00,
    'start_date' => date('Y-m-d H:i:s', time() + 86400),
    'status' => 'active',
]);

$exhaustedId = $couponRepo->createCoupon([
    'code' => 'TEST_EXHAUSTED',
    'discount_type' => 'fixed',
    'discount_amount' => 400.00,
    'usage_limit' => 1,
    'status' => 'active',
]);
// Manually set used_count to 1
$db->exec("UPDATE `coupons` SET `used_count` = 1 WHERE `id` = {$exhaustedId}");

// 3.1 Case-insensitive and trimmed lookup
$lookup = $couponRepo->findByCode('  test_pct10  ');
assertTest($lookup !== null && $lookup->code === 'TEST_PCT10', "Repository findByCode handles lowercase and surrounding whitespace");

// 3.2 Valid percentage coupon application
$val1 = $couponRepo->validateAndCalculate('TEST_PCT10', 10000.00, 1);
assertTest($val1['valid'] === true && abs($val1['discount'] - 1000.00) < 0.01, "Valid percentage coupon applied (10% of ৳10,000 = ৳1,000)");

// 3.3 Valid fixed coupon application
$val2 = $couponRepo->validateAndCalculate('TEST_FIXED500', 4000.00, 1);
assertTest($val2['valid'] === true && abs($val2['discount'] - 500.00) < 0.01, "Valid fixed coupon applied (৳500 discount on ৳4,000)");

// 3.4 Minimum order requirement failure
$valMin = $couponRepo->validateAndCalculate('TEST_PCT10', 3000.00, 1); // requires ৳5,000
assertTest($valMin['valid'] === false && str_contains($valMin['error'], 'Minimum order amount of ৳5,000'), "Rejects when subtotal is below min_order_amount");

// 3.5 Inactive coupon rejection
$valInactive = $couponRepo->validateAndCalculate('TEST_INACTIVE', 10000.00, 1);
assertTest($valInactive['valid'] === false && str_contains($valInactive['error'], 'inactive'), "Rejects coupon with status 'inactive'");

// 3.6 Expired coupon rejection (PRD Section 57: 'This coupon is invalid or expired.')
$valExpired = $couponRepo->validateAndCalculate('TEST_EXPIRED', 10000.00, 1);
assertTest($valExpired['valid'] === false && str_contains($valExpired['error'], 'invalid or expired'), "Rejects expired coupon with PRD-compliant error");

// 3.7 Future scheduled coupon rejection
$valFuture = $couponRepo->validateAndCalculate('TEST_FUTURE', 10000.00, 1);
assertTest($valFuture['valid'] === false && str_contains($valFuture['error'], 'not started'), "Rejects future scheduled coupon campaign");

// 3.8 Exhausted total usage limit rejection
$valExhausted = $couponRepo->validateAndCalculate('TEST_EXHAUSTED', 10000.00, 1);
assertTest($valExhausted['valid'] === false && str_contains($valExhausted['error'], 'maximum usage limit'), "Rejects when coupon used_count reaches usage_limit");

// 3.9 Per-customer usage limit rejection
// TEST_FIXED500 has per_customer_limit = 1
$userStmt = $db->query("SELECT id FROM `users` LIMIT 1");
$existingUser = $userStmt->fetch(PDO::FETCH_ASSOC);
if ($existingUser) {
    $testUserId = (int) $existingUser['id'];
} else {
    $db->exec("
        INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `status`, `created_at`, `updated_at`)
        VALUES (9999, 'Test Coupon User', 'coupon_tester@techstore.com', 'hashed_pw', 'customer', 'active', NOW(), NOW())
        ON DUPLICATE KEY UPDATE `status` = 'active'
    ");
    $testUserId = 9999;
}

$db->exec("
    INSERT INTO `orders` (
        `id`, `order_number`, `user_id`, `customer_name`, `customer_email`, `customer_phone`,
        `shipping_address`, `shipping_district`, `subtotal`, `discount_amount`, `shipping_cost`,
        `total_amount`, `payment_method`, `payment_status`, `order_status`, `created_at`, `updated_at`
    ) VALUES (
        99999, 'ORD-TEST-99999', {$testUserId}, 'Test User', 'tester@techstore.com', '01700000000',
        '123 Test Street', 'Dhaka', 4000.00, 500.00, 0.00,
        3500.00, 'zinipay', 'completed', 'processing', NOW(), NOW()
    ) ON DUPLICATE KEY UPDATE `id` = 99999
");
$couponRepo->recordUsage($validFixedId, $testUserId, 99999, 500.00);

$valPerUser = $couponRepo->validateAndCalculate('TEST_FIXED500', 4000.00, $testUserId);
assertTest($valPerUser['valid'] === false && str_contains($valPerUser['error'], 'maximum allowed number of times'), "Rejects when customer hits per_customer_limit");

// Non-existent coupon code
$valMissing = $couponRepo->validateAndCalculate('NON_EXISTENT_CODE_123', 5000.00);
assertTest($valMissing['valid'] === false && str_contains($valMissing['error'], 'invalid or expired'), "Rejects non-existent coupon with PRD Section 57 message");

// ----------------------------------------------------
// Section 4: Cart Integration & Auto-Revalidation
// ----------------------------------------------------
echo "\n--- 4. Testing Cart Coupon Integration & Revalidation ---\n";

// Get or create a fresh test product
$prodStmt = $db->query("SELECT id, price FROM `products` WHERE `stock` >= 10 LIMIT 1");
$prod = $prodStmt->fetch(PDO::FETCH_ASSOC);
$testProductId = (int) $prod['id'];
$testProductPrice = (float) $prod['price'];

// Create an isolated test cart
$testSessionId = 'test_coupon_sess_' . uniqid();
$cart = $cartRepo->getOrCreateCart(null, $testSessionId);
$cartId = (int) $cart->id;

// 4.1 Apply coupon to empty cart should fail
$applyEmpty = $cartRepo->applyCoupon($cartId, 'TEST_PCT10');
assertTest($applyEmpty['success'] === false && str_contains($applyEmpty['message'], 'cart is empty'), "Cannot apply coupon to an empty cart");

// Add item to cart with sufficient subtotal for TEST_PCT10 (min ৳5,000)
// Calculate quantity needed to exceed ৳5,000
$neededQty = max(1, (int) ceil(5500.00 / $testProductPrice));
$cartRepo->addItem($cartId, $testProductId, $neededQty);

$cartBefore = $cartRepo->getCartDetails($cartId);
$subtotalBefore = $cartBefore['subtotal'];
assertTest($subtotalBefore >= 5000.00, "Cart has subtotal ৳{$subtotalBefore} (exceeds min order ৳5,000)");

// 4.2 Apply valid coupon to cart
$applySuccess = $cartRepo->applyCoupon($cartId, 'TEST_PCT10');
assertTest($applySuccess['success'] === true, "Successfully applied TEST_PCT10 to cart");
assertTest(str_contains($applySuccess['message'], 'Coupon applied — You saved'), "Success message matches PRD Section 57 specification");

$cartAfter = $cartRepo->getCartDetails($cartId);
$expectedDiscount = round($subtotalBefore * 0.10, 2);
if ($expectedDiscount > 1500.00) $expectedDiscount = 1500.00; // max discount cap
assertTest(abs($cartAfter['discount'] - $expectedDiscount) < 0.01, "Cart discount matches calculated percentage/cap (৳{$cartAfter['discount']})");
assertTest($cartAfter['coupon_code'] === 'TEST_PCT10', "Cart details reflect active coupon_code 'TEST_PCT10'");

// 4.3 Auto-revalidation protection when cart subtotal drops below minimum order requirement
// We remove the item or adjust quantity down to 0/1 where subtotal < 5000
$cartRepo->clearCart($cartId);
// Add a single cheap quantity below ৳5,000 if price < 5,000 or temporary cheap item
$db->exec("UPDATE `carts` SET `coupon_code` = 'TEST_PCT10', `discount_amount` = 1000.00 WHERE `id` = {$cartId}");
// Fetch cart details with 0 subtotal
$revalCart = $cartRepo->getCartDetails($cartId);
assertTest($revalCart['discount'] === 0.00 && $revalCart['coupon_code'] === null, "Auto-revalidation clears coupon discount when cart subtotal falls to 0");

// 4.4 Remove coupon method
$cartRepo->addItem($cartId, $testProductId, $neededQty);
$cartRepo->applyCoupon($cartId, 'TEST_PCT10');
$removeResult = $cartRepo->removeCoupon($cartId);
assertTest($removeResult['success'] === true, "removeCoupon returns success");
$cartNoCoupon = $cartRepo->getCartDetails($cartId);
assertTest($cartNoCoupon['coupon_code'] === null && $cartNoCoupon['discount'] === 0.00, "Cart successfully cleared active coupon");

// ----------------------------------------------------
// Section 5: CartController HTTP Endpoints
// ----------------------------------------------------
echo "\n--- 5. Testing CartController Endpoints ---\n";

$cartController = new CartController($cartRepo);

// Ensure cart has active session and items
Session::set('user_id', $testUserId);
$controllerCart = $cartRepo->getOrCreateCart($testUserId, null);
$cartRepo->addItem((int) $controllerCart->id, $testProductId, $neededQty);

// 5.1 POST /api/cart/coupon/apply with valid code
$applyReq = makeTestRequest('POST', '/api/cart/coupon/apply', [], ['code' => 'TEST_PCT10', 'coupon_code' => 'TEST_PCT10'], ['Accept' => 'application/json', 'X-Requested-With' => 'XMLHttpRequest']);
$applyResp = $cartController->applyCoupon($applyReq);
assertTest($applyResp->getStatusCode() === 200, "POST /api/cart/coupon/apply returns 200 OK");
$applyData = json_decode($applyResp->getContent(), true);
assertTest($applyData['success'] === true && !empty($applyData['coupon_code']), "Response contains success: true and coupon code");

// 5.2 POST /api/cart/coupon/apply with invalid code
$invalidReq = makeTestRequest('POST', '/api/cart/coupon/apply', [], ['code' => 'INVALID_CODE_999'], ['Accept' => 'application/json', 'X-Requested-With' => 'XMLHttpRequest']);
$invalidResp = $cartController->applyCoupon($invalidReq);
assertTest($invalidResp->getStatusCode() === 422, "POST /api/cart/coupon/apply with invalid code returns 422 Unprocessable Entity");
$invalidData = json_decode($invalidResp->getContent(), true);
assertTest($invalidData['success'] === false && str_contains($invalidData['message'], 'invalid or expired'), "Error message adheres to PRD Section 57");

// 5.3 POST /api/cart/coupon/remove
$removeReq = makeTestRequest('POST', '/api/cart/coupon/remove', [], [], ['Accept' => 'application/json', 'X-Requested-With' => 'XMLHttpRequest']);
$removeResp = $cartController->removeCoupon($removeReq);
assertTest($removeResp->getStatusCode() === 200, "POST /api/cart/coupon/remove returns 200 OK");
$removeData = json_decode($removeResp->getContent(), true);
assertTest($removeData['success'] === true, "Coupon removal response contains success: true");

// ----------------------------------------------------
// Section 6: Admin Coupon Management CRUD
// ----------------------------------------------------
echo "\n--- 6. Testing Admin Coupon Management Console ---\n";

$adminController = new AdminCouponController($couponRepo);

// 6.1 Admin List Page (GET /admin/coupons)
$adminListReq = makeTestRequest('GET', '/admin/coupons');
$adminListResp = $adminController->index($adminListReq);
assertTest($adminListResp->getStatusCode() === 200, "GET /admin/coupons returns 200 OK");
$adminListContent = $adminListResp->getContent();
assertTest(str_contains($adminListContent, 'Coupons &amp; Discounts') || str_contains($adminListContent, 'Coupons'), "Admin view renders Coupons heading");
assertTest(str_contains($adminListContent, 'TEST_PCT10'), "Admin list displays created test coupon");

// 6.2 Admin Create Page (GET /admin/coupons/create)
$adminCreateReq = makeTestRequest('GET', '/admin/coupons/create');
$adminCreateResp = $adminController->create($adminCreateReq);
assertTest($adminCreateResp->getStatusCode() === 200, "GET /admin/coupons/create returns 200 OK");
assertTest(str_contains($adminCreateResp->getContent(), 'Create New Coupon'), "Create coupon view renders successfully");

// 6.3 Admin Store Action (POST /admin/coupons)
$uniqueAdminCode = 'ADMIN_' . strtoupper(substr(uniqid(), 0, 6));
$adminStoreReq = makeTestRequest(
    'POST',
    '/admin/coupons',
    [],
    [
        'code' => $uniqueAdminCode,
        'discount_type' => 'percentage',
        'discount_amount' => '25.00',
        'min_order_amount' => '1000.00',
        'max_discount_amount' => '5000.00',
        'usage_limit' => '200',
        'per_customer_limit' => '1',
        'status' => 'active',
    ],
    ['Accept' => 'application/json']
);
$adminStoreResp = $adminController->store($adminStoreReq);
assertTest($adminStoreResp->getStatusCode() === 201, "POST /admin/coupons creates coupon and returns 201 Created");
$createdAdminCoupon = $couponRepo->findByCode($uniqueAdminCode);
assertTest($createdAdminCoupon !== null && (float) $createdAdminCoupon->discount_amount === 25.00, "Admin created coupon accurately persisted to database");

// 6.4 Duplicate Coupon Code Rejection
$dupStoreReq = makeTestRequest(
    'POST',
    '/admin/coupons',
    [],
    [
        'code' => $uniqueAdminCode,
        'discount_type' => 'fixed',
        'discount_amount' => '100.00',
    ],
    ['Accept' => 'application/json']
);
$dupStoreResp = $adminController->store($dupStoreReq);
assertTest($dupStoreResp->getStatusCode() === 422, "Duplicate coupon code rejected with 422 Unprocessable Entity");

// 6.5 Admin Edit Page (GET /admin/coupons/{id}/edit)
$adminEditReq = makeTestRequest('GET', "/admin/coupons/{$createdAdminCoupon->id}/edit");
$adminEditResp = $adminController->edit($adminEditReq, $createdAdminCoupon->id);
assertTest($adminEditResp->getStatusCode() === 200, "GET /admin/coupons/{id}/edit returns 200 OK");
assertTest(str_contains($adminEditResp->getContent(), "Edit Coupon: {$uniqueAdminCode}"), "Edit view pre-populates target coupon");

// 6.6 Admin Update Action (POST /admin/coupons/{id})
$adminUpdateReq = makeTestRequest(
    'POST',
    "/admin/coupons/{$createdAdminCoupon->id}",
    [],
    [
        'code' => $uniqueAdminCode,
        'discount_type' => 'percentage',
        'discount_amount' => '30.00', // updated from 25 to 30
        'min_order_amount' => '2000.00',
        'max_discount_amount' => '6000.00',
        'usage_limit' => '250',
        'per_customer_limit' => '2',
        'status' => 'active',
    ],
    ['Accept' => 'application/json']
);
$adminUpdateResp = $adminController->update($adminUpdateReq, $createdAdminCoupon->id);
assertTest($adminUpdateResp->getStatusCode() === 200, "POST /admin/coupons/{id} updates coupon and returns 200");
$refreshedCoupon = $couponRepo->find((int) $createdAdminCoupon->id);
assertTest((float) $refreshedCoupon->discount_amount === 30.00 && (float) $refreshedCoupon->min_order_amount === 2000.00, "Database reflects updated coupon parameters");

// 6.7 Admin Status Toggle (POST /admin/coupons/{id}/toggle-status)
$toggleReq = makeTestRequest(
    'POST',
    "/admin/coupons/{$createdAdminCoupon->id}/toggle-status",
    [],
    [],
    ['Accept' => 'application/json']
);
$toggleResp = $adminController->toggleStatus($toggleReq, $createdAdminCoupon->id);
assertTest($toggleResp->getStatusCode() === 200, "POST /admin/coupons/{id}/toggle-status returns 200 OK");
$toggledCoupon = $couponRepo->find((int) $createdAdminCoupon->id);
assertTest($toggledCoupon->status === 'inactive', "Coupon status toggled to 'inactive'");

// 6.8 Admin Delete Action (POST /admin/coupons/{id}/delete)
$deleteReq = makeTestRequest(
    'POST',
    "/admin/coupons/{$createdAdminCoupon->id}/delete",
    [],
    [],
    ['Accept' => 'application/json']
);
$deleteResp = $adminController->delete($deleteReq, $createdAdminCoupon->id);
assertTest($deleteResp->getStatusCode() === 200, "POST /admin/coupons/{id}/delete returns 200 OK");
assertTest($couponRepo->find((int) $createdAdminCoupon->id) === null, "Coupon successfully removed from database");

// ----------------------------------------------------
// Section 7: Storefront UI Verification
// ----------------------------------------------------
echo "\n--- 7. Testing Storefront Cart UI Elements (PRD Section 57) ---\n";

$cartIndexReq = makeTestRequest('GET', '/cart');
$cartIndexResp = $cartController->index($cartIndexReq);
$cartHtml = $cartIndexResp->getContent();

assertTest(str_contains($cartHtml, 'Have a coupon?'), "Cart HTML contains 'Have a coupon?' heading");
assertTest(str_contains($cartHtml, 'ENTER CODE'), "Cart HTML contains 'ENTER CODE' placeholder");
assertTest(str_contains($cartHtml, 'APPLY'), "Cart HTML contains 'APPLY' button");
assertTest(str_contains($cartHtml, 'summary-discount-row'), "Cart HTML contains discount breakdown row");
assertTest(str_contains($cartHtml, 'coupon-active-badge'), "Cart HTML contains active coupon badge element");

// Cleanup test fixtures
$db->exec("DELETE FROM `coupon_usages` WHERE `coupon_id` IN ({$validFixedId}, {$validPercentId})");
$db->exec("DELETE FROM `orders` WHERE `id` = 99999");
$db->exec("DELETE FROM `coupons` WHERE `code` LIKE 'TEST_%' OR `code` LIKE 'ADMIN_%'");
$cartRepo->clearCart($cartId);

echo "\n======================================================\n";
echo " STEP 23 VERIFICATION SUMMARY: {$testsPassed} / {$totalTests} PASSED\n";
echo "======================================================\n";

if ($testsPassed === $totalTests) {
    echo ">>> ALL STEP 23 COUPON SYSTEM TESTS PASSED SUCCESSFULLY! <<<\n";
    exit(0);
} else {
    echo ">>> SOME STEP 23 TESTS FAILED! <<<\n";
    exit(1);
}
