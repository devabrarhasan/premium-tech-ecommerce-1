<?php

declare(strict_types=1);

/**
 * Test Suite: Phase 09 — Step 31: Reviews & Notifications
 * Verification of PRD Section 72 (Customer Reviews), Section 73 (Notifications),
 * and Worklog Page 19 (Reviews eligibility & notification system).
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
use App\Repositories\AddressRepository;
use App\Repositories\CartRepository;
use App\Repositories\NotificationRepository;
use App\Repositories\OrderRepository;
use App\Repositories\ProductRepository;
use App\Repositories\ReviewRepository;
use App\Repositories\UserRepository;
use App\Repositories\WishlistRepository;
use App\Services\AuthService;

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
echo " STEP 31 VERIFICATION: REVIEWS & NOTIFICATIONS       \n";
echo "======================================================\n\n";

$orderRepo = new OrderRepository($db);
$wishlistRepo = new WishlistRepository($db);
$userRepo = new UserRepository($db);
$cartRepo = new CartRepository($db);
$addressRepo = new AddressRepository($db);
$reviewRepo = new ReviewRepository($db);
$notificationRepo = new NotificationRepository($db);
$authService = new AuthService($userRepo);

// --------------------------------------------------------------------------
// TEST 1: Unauthenticated redirects for Step 31 routes
// --------------------------------------------------------------------------
echo "--- Group 1: Authentication & Route Protection ---\n";
Session::destroy();
Session::start();

$routesToTest = [
    '/account/reviews',
    '/account/notifications',
];

foreach ($routesToTest as $protectedUri) {
    $req = makeTestRequest('GET', $protectedUri);
    $res = $router->dispatch($req);
    assertCondition(
        $res->getStatusCode() === 302 && $res->getHeader('Location') === '/login',
        "Unauthenticated GET {$protectedUri} redirects to /login"
    );
    assertCondition(
        Session::get('intended_url') === $protectedUri,
        "Intended URL {$protectedUri} saved in session"
    );
}

// --------------------------------------------------------------------------
// SETUP TEST DATA: CUSTOMERS, PRODUCTS & DELIVERED ORDER
// --------------------------------------------------------------------------
$testEmailA = 'reviewer_step31_a_' . uniqid() . '@example.com';
$testEmailB = 'reviewer_step31_b_' . uniqid() . '@example.com';
$testPass = 'ValidSecret2026!';

$userA = $userRepo->create([
    'name' => 'Fahim Rahman Customer A',
    'email' => $testEmailA,
    'password' => Hash::make($testPass),
    'phone' => '01711223344',
    'status' => 'active',
]);
$userIdA = (int) ($userA->id ?? $userA['id'] ?? $userA);

$userB = $userRepo->create([
    'name' => 'Sadia Islam Customer B',
    'email' => $testEmailB,
    'password' => Hash::make($testPass),
    'phone' => '01899887766',
    'status' => 'active',
]);
$userIdB = (int) ($userB->id ?? $userB['id'] ?? $userB);

// Fetch two products from catalog
$prods = $db->query("SELECT id, name, slug, sku, price FROM `products` WHERE `status` = 'published' ORDER BY id ASC LIMIT 2")->fetchAll(PDO::FETCH_ASSOC);

if (count($prods) < 2) {
    // If not enough products, create temporary ones
    $db->exec("
        INSERT INTO `products` (`category_id`, `brand_id`, `name`, `slug`, `sku`, `price`, `stock`, `status`, `created_at`)
        VALUES (1, 1, 'Pro Review Product 1', 'pro-review-product-1', 'PRO-REV-01', 50000.00, 10, 'published', NOW()),
               (1, 1, 'Pro Review Product 2', 'pro-review-product-2', 'PRO-REV-02', 30000.00, 10, 'published', NOW())
    ");
    $prods = $db->query("SELECT id, name, slug, sku, price FROM `products` WHERE `status` = 'published' ORDER BY id DESC LIMIT 2")->fetchAll(PDO::FETCH_ASSOC);
}

$prod1 = $prods[0];
$prod2 = $prods[1];
$prod1Id = (int) $prod1['id'];
$prod2Id = (int) $prod2['id'];

// Create a DELIVERED order for Customer A containing Product 1
$ordNumA = 'ORD-REV-' . mt_rand(10000, 99999);
$db->prepare("
    INSERT INTO `orders` (
        `order_number`, `user_id`, `customer_name`, `customer_email`, `customer_phone`,
        `shipping_address`, `shipping_district`, `shipping_area`, `subtotal`, `shipping_cost`,
        `discount_amount`, `total_amount`, `payment_method`, `payment_status`, `order_status`,
        `placed_at`, `created_at`
    ) VALUES (
        :num, :uid, 'Fahim Rahman Customer A', :email, '01711223344',
        'Road 10, House 5', 'Dhaka', 'Dhanmondi', :subtotal, 100.00,
        0.00, :total, 'zinipay', 'completed', 'delivered',
        DATE_SUB(NOW(), INTERVAL 3 DAY), NOW()
    )
")->execute([
    'num' => $ordNumA,
    'uid' => $userIdA,
    'email' => $testEmailA,
    'subtotal' => $prod1['price'],
    'total' => (float) $prod1['price'] + 100.00,
]);
$ordAId = (int) $db->lastInsertId();

$db->prepare("
    INSERT INTO `order_items` (`order_id`, `product_id`, `product_name`, `sku`, `price`, `quantity`, `subtotal`, `created_at`)
    VALUES (:oid, :pid, :name, :sku, :price, 1, :subtotal, NOW())
")->execute([
    'oid' => $ordAId,
    'pid' => $prod1Id,
    'name' => $prod1['name'],
    'sku' => $prod1['sku'],
    'price' => $prod1['price'],
    'subtotal' => $prod1['price'],
]);

// Helper to authenticate as user A
$loginAsUserA = function () use ($userIdA, $testEmailA) {
    Session::destroy();
    Session::start();
    Session::set('user_id', $userIdA);
    Session::set('user_role', 'customer');
    Session::set('user_name', 'Fahim Rahman');
    Session::set('user_email', $testEmailA);
    Session::set('csrf_token', Csrf::token());
};

// Helper to authenticate as user B
$loginAsUserB = function () use ($userIdB, $testEmailB) {
    Session::destroy();
    Session::start();
    Session::set('user_id', $userIdB);
    Session::set('user_role', 'customer');
    Session::set('user_name', 'Sadia Islam');
    Session::set('user_email', $testEmailB);
    Session::set('csrf_token', Csrf::token());
};

// --------------------------------------------------------------------------
// TEST 2: Review Eligibility Verification (PRD Section 72 & Worklog Page 19)
// --------------------------------------------------------------------------
echo "\n--- Group 2: Review Eligibility Rules (Delivered Orders Only) ---\n";

// User A has delivered order with Prod 1: eligible
assertCondition(
    $reviewRepo->isCustomerEligible($userIdA, $prod1Id) === true,
    'Customer A is eligible to review Product 1 (delivered order exists)'
);

// User A has NO delivered order with Prod 2: ineligible
assertCondition(
    $reviewRepo->isCustomerEligible($userIdA, $prod2Id) === false,
    'Customer A is NOT eligible to review Product 2 (no delivered order)'
);

// User B has NO delivered order with Prod 1: ineligible
assertCondition(
    $reviewRepo->isCustomerEligible($userIdB, $prod1Id) === false,
    'Customer B is NOT eligible to review Product 1 (unrelated customer)'
);

// Check eligible pending products for User A
$pendingProdsA = $reviewRepo->getEligiblePendingProducts($userIdA);
$pendingIdsA = array_column($pendingProdsA, 'id');
assertCondition(
    in_array($prod1Id, $pendingIdsA, false),
    'Product 1 appears in Customer A eligible pending reviews list'
);
assertCondition(
    !in_array($prod2Id, $pendingIdsA, false),
    'Product 2 does NOT appear in Customer A eligible pending reviews list'
);

// --------------------------------------------------------------------------
// TEST 3: Ineligible Review Submission Rejection
// --------------------------------------------------------------------------
echo "\n--- Group 3: Ineligible Review Submission Prevention ---\n";
$loginAsUserA();

// Attempt to submit review for ineligible Product 2 from Account
$ineligibleAccountReq = makeTestRequest('POST', '/account/reviews', [
    'csrf_token' => Csrf::token(),
    'product_id' => $prod2Id,
    'rating' => 5,
    'title' => 'Sneaky Review',
    'comment' => 'I never bought this product!',
]);
$ineligibleAccountRes = $router->dispatch($ineligibleAccountReq);
assertCondition(
    $ineligibleAccountRes->getStatusCode() === 302,
    'Ineligible review submission redirects with 302'
);
assertCondition(
    str_contains((string) Session::getFlash('error'), 'Only customers who have purchased'),
    'Ineligible review submission flashes proper eligibility error message'
);

// Verify review was NOT saved in database
$checkIneligibleReview = $db->prepare("SELECT COUNT(*) FROM `reviews` WHERE `product_id` = :pid AND `user_id` = :uid");
$checkIneligibleReview->execute(['pid' => $prod2Id, 'uid' => $userIdA]);
assertCondition(
    (int) $checkIneligibleReview->fetchColumn() === 0,
    'Ineligible review was NOT inserted into database'
);

// Attempt ineligible review submission via ProductController (/product/{slug}/reviews)
$ineligibleProdPageReq = makeTestRequest('POST', '/product/' . $prod2['slug'] . '/reviews', [
    'csrf_token' => Csrf::token(),
    'customer_name' => 'Fahim Rahman',
    'rating' => 4,
    'title' => 'Product page review attempt',
    'comment' => 'Testing product page submission eligibility',
]);
$ineligibleProdPageRes = $router->dispatch($ineligibleProdPageReq);
assertCondition(
    $ineligibleProdPageRes->getStatusCode() === 302,
    'Product page ineligible review submission redirects with 302'
);
assertCondition(
    str_contains((string) Session::getFlash('error'), 'Only customers who have purchased'),
    'Product page review submission flashes eligibility error message'
);

// --------------------------------------------------------------------------
// TEST 4: Eligible Review Submission & Product Rating Recalculation
// --------------------------------------------------------------------------
echo "\n--- Group 4: Eligible Review Submission & Aggregation ---\n";
$loginAsUserA();

// View /account/reviews view renders pending product
$getReviewsReq = makeTestRequest('GET', '/account/reviews');
$getReviewsRes = $router->dispatch($getReviewsReq);
assertCondition($getReviewsRes->getStatusCode() === 200, 'Authenticated GET /account/reviews returns HTTP 200');
assertCondition(
    str_contains($getReviewsRes->getContent(), 'My Reviews & Ratings'),
    'Reviews view renders main heading'
);
assertCondition(
    str_contains($getReviewsRes->getContent(), htmlspecialchars($prod1['name'], ENT_QUOTES, 'UTF-8')),
    'Reviews view renders eligible delivered product awaiting review'
);

// Record initial rating and reviews_count of Product 1
$initialProdStmt = $db->prepare("SELECT rating, reviews_count FROM `products` WHERE `id` = :pid");
$initialProdStmt->execute(['pid' => $prod1Id]);
$initialProd = $initialProdStmt->fetch(PDO::FETCH_ASSOC);

// Submit eligible review for Product 1
$submitReviewReq = makeTestRequest('POST', '/account/reviews', [
    'csrf_token' => Csrf::token(),
    'product_id' => $prod1Id,
    'rating' => 5,
    'title' => 'Exceptional Build Quality',
    'comment' => 'Delivered promptly and outperforms all expectations. Highly recommended!',
]);
$submitReviewRes = $router->dispatch($submitReviewReq);
assertCondition($submitReviewRes->getStatusCode() === 302, 'Eligible review submission redirects with 302');
assertCondition(
    str_contains((string) Session::getFlash('success'), 'verified customer review has been published'),
    'Success flash message set for verified review submission'
);

// Verify review record in database
$revRecordStmt = $db->prepare("
    SELECT * FROM `reviews`
    WHERE `product_id` = :pid AND `user_id` = :uid
    ORDER BY id DESC LIMIT 1
");
$revRecordStmt->execute(['pid' => $prod1Id, 'uid' => $userIdA]);
$revRecord = $revRecordStmt->fetch(PDO::FETCH_ASSOC);

assertCondition(!empty($revRecord), 'Review record exists in database');
assertCondition((int) $revRecord['rating'] === 5, 'Review rating saved as 5');
assertCondition((int) $revRecord['is_verified_purchase'] === 1, 'Review marked as verified purchase (1)');
assertCondition($revRecord['status'] === 'approved', 'Review status set to "approved"');
$reviewIdA = (int) $revRecord['id'];

// Verify notification was generated for Customer A on review submission
$notifReviewStmt = $db->prepare("
    SELECT * FROM `notifications`
    WHERE `user_id` = :uid AND `type` = 'system'
    ORDER BY id DESC LIMIT 1
");
$notifReviewStmt->execute(['uid' => $userIdA]);
$notifReview = $notifReviewStmt->fetch(PDO::FETCH_ASSOC);
assertCondition(!empty($notifReview), 'Customer notification created upon review submission');
assertCondition(str_contains($notifReview['title'], 'Review Published'), 'Notification title confirms published review');

// Verify product rating recalculation
$updatedProdStmt = $db->prepare("SELECT rating, reviews_count FROM `products` WHERE `id` = :pid");
$updatedProdStmt->execute(['pid' => $prod1Id]);
$updatedProd = $updatedProdStmt->fetch(PDO::FETCH_ASSOC);
assertCondition(
    (int) $updatedProd['reviews_count'] >= 1,
    "Product reviews_count updated from {$initialProd['reviews_count']} to {$updatedProd['reviews_count']}"
);
assertCondition(
    (float) $updatedProd['rating'] > 0.0,
    "Product average rating recalculated to {$updatedProd['rating']}"
);

// Product 1 must no longer be in pending awaiting review list
$pendingProdsAfter = $reviewRepo->getEligiblePendingProducts($userIdA);
$pendingIdsAfter = array_column($pendingProdsAfter, 'id');
assertCondition(
    !in_array($prod1Id, $pendingIdsAfter, false),
    'Product 1 removed from eligible pending reviews list after submission'
);

// Review appears in Customer A submitted reviews list
$submittedList = $reviewRepo->getByUserId($userIdA);
assertCondition(count($submittedList) >= 1, 'Customer A has submitted reviews in getByUserId()');
assertCondition(
    (int) $submittedList[0]->id === $reviewIdA || (int) ($submittedList[0]['id'] ?? 0) === $reviewIdA,
    'Submitted review matches newly created review ID'
);

// --------------------------------------------------------------------------
// TEST 5: Duplicate Review Prevention
// --------------------------------------------------------------------------
echo "\n--- Group 5: Duplicate Review Prevention ---\n";
$loginAsUserA();

assertCondition(
    $reviewRepo->hasUserReviewed($userIdA, $prod1Id) === true,
    'hasUserReviewed() returns true for already reviewed product'
);

$duplicateReq = makeTestRequest('POST', '/account/reviews', [
    'csrf_token' => Csrf::token(),
    'product_id' => $prod1Id,
    'rating' => 4,
    'title' => 'Duplicate attempt',
    'comment' => 'Trying to submit a second review for the same product',
]);
$duplicateRes = $router->dispatch($duplicateReq);
assertCondition($duplicateRes->getStatusCode() === 302, 'Duplicate review attempt redirects with 302');
assertCondition(
    str_contains((string) Session::getFlash('info'), 'already submitted a review'),
    'Duplicate review flashes informative notice: "already submitted a review"'
);

// Verify total reviews count by user for product remains 1
$dupCheckStmt = $db->prepare("SELECT COUNT(*) FROM `reviews` WHERE `product_id` = :pid AND `user_id` = :uid");
$dupCheckStmt->execute(['pid' => $prod1Id, 'uid' => $userIdA]);
assertCondition(
    (int) $dupCheckStmt->fetchColumn() === 1,
    'Duplicate review rejected: exactly 1 review exists for Customer A on Product 1'
);

// --------------------------------------------------------------------------
// TEST 6: Review Deletion & Tenant Isolation
// --------------------------------------------------------------------------
echo "\n--- Group 6: Review Deletion & Tenant Isolation ---\n";

// User B attempts to delete User A's review
$loginAsUserB();
$unauthDeleteReq = makeTestRequest('POST', "/account/reviews/{$reviewIdA}/delete", [
    'csrf_token' => Csrf::token(),
]);
$router->dispatch($unauthDeleteReq);
assertCondition(
    str_contains((string) Session::getFlash('error'), 'unauthorized'),
    'Customer B cannot delete Customer A review (tenant boundary protected)'
);

// Verify review still exists in database
$revStillExists = $db->prepare("SELECT COUNT(*) FROM `reviews` WHERE `id` = :id");
$revStillExists->execute(['id' => $reviewIdA]);
assertCondition((int) $revStillExists->fetchColumn() === 1, 'Review still exists after unauthorized deletion attempt');

// User A deletes own review
$loginAsUserA();
$authDeleteReq = makeTestRequest('POST', "/account/reviews/{$reviewIdA}/delete", [
    'csrf_token' => Csrf::token(),
]);
$authDeleteRes = $router->dispatch($authDeleteReq);
assertCondition($authDeleteRes->getStatusCode() === 302, 'Authorized review deletion redirects with 302');
assertCondition(
    str_contains((string) Session::getFlash('success'), 'removed'),
    'Success flash message set for review deletion'
);

// Verify review deleted from DB
$revStillExists->execute(['id' => $reviewIdA]);
assertCondition((int) $revStillExists->fetchColumn() === 0, 'Review successfully removed from database');

// Verify rating recalculation upon deletion
$recalcedProdStmt = $db->prepare("SELECT rating, reviews_count FROM `products` WHERE `id` = :pid");
$recalcedProdStmt->execute(['pid' => $prod1Id]);
$recalcedProd = $recalcedProdStmt->fetch(PDO::FETCH_ASSOC);
assertCondition(
    (int) $recalcedProd['reviews_count'] === 0 || (int) $recalcedProd['reviews_count'] === (int) $initialProd['reviews_count'],
    'Product reviews count recalculated after review deletion'
);

// --------------------------------------------------------------------------
// TEST 7: Customer Notifications Dashboard & Filtering (PRD Section 73)
// --------------------------------------------------------------------------
echo "\n--- Group 7: Customer Notifications (PRD Section 73) ---\n";
$loginAsUserA();

// Clear any existing notifications for clean testing
$db->prepare("DELETE FROM `notifications` WHERE `user_id` = :uid")->execute(['uid' => $userIdA]);

// Create sample notifications across various categories
$n1 = $notificationRepo->createNotification(
    $userIdA,
    'order',
    'Order #ORD-777 Confirmed',
    'Your payment was verified and order #ORD-777 is being packed.',
    '/account/orders'
);
$n2 = $notificationRepo->createNotification(
    $userIdA,
    'payment',
    'Payment Verified',
    'ZiniPay payment of ৳15,400 successfully processed.',
    '/account/orders'
);
$n3 = $notificationRepo->createNotification(
    $userIdA,
    'delivery',
    'Shipment Out for Delivery',
    'Courier rider has picked up your package for same-day delivery.',
    '/account/orders'
);
$n4 = $notificationRepo->createNotification(
    $userIdA,
    'promotion',
    'Special 15% Weekend Discount',
    'Use coupon code WEEKEND15 on selected mechanical keyboards.',
    '/shop'
);
$n5 = $notificationRepo->createNotification(
    $userIdA,
    'system',
    'Security Notice',
    'Your profile details were recently updated.',
    '/account/security'
);

// Check unread notifications count
$unreadCount = $notificationRepo->getUnreadCount($userIdA);
assertCondition($unreadCount === 5, "Unread notifications count accurately computed as {$unreadCount} (expected 5)");

// Test GET /account/notifications returns HTTP 200
$notifIndexReq = makeTestRequest('GET', '/account/notifications');
$notifIndexRes = $router->dispatch($notifIndexReq);
assertCondition($notifIndexRes->getStatusCode() === 200, 'Authenticated GET /account/notifications returns HTTP 200');
assertCondition(
    str_contains($notifIndexRes->getContent(), 'Order #ORD-777 Confirmed'),
    'Notifications view renders notification item title'
);
assertCondition(
    str_contains($notifIndexRes->getContent(), '5 New'),
    'Notifications view renders unread count pill "5 New"'
);

// Test filter tabs
$orderTabReq = makeTestRequest('GET', '/account/notifications?type=order');
$orderTabRes = $router->dispatch($orderTabReq);
assertCondition($orderTabRes->getStatusCode() === 200, 'GET /account/notifications?type=order returns HTTP 200');
assertCondition(
    str_contains($orderTabRes->getContent(), 'Order #ORD-777 Confirmed'),
    'Filtered order notifications view renders order notification'
);

$paymentTabReq = makeTestRequest('GET', '/account/notifications?type=payment');
$paymentTabRes = $router->dispatch($paymentTabReq);
assertCondition($paymentTabRes->getStatusCode() === 200, 'GET /account/notifications?type=payment returns HTTP 200');
assertCondition(
    str_contains($paymentTabRes->getContent(), 'Payment Verified'),
    'Filtered payment notifications view renders payment notification'
);

// --------------------------------------------------------------------------
// TEST 8: Mark Single Notification as Read
// --------------------------------------------------------------------------
echo "\n--- Group 8: Mark Notification as Read ---\n";
$loginAsUserA();

// Mark notification 1 as read via POST /account/notifications/{id}/read
$readReq = makeTestRequest('POST', "/account/notifications/{$n1}/read", [
    'csrf_token' => Csrf::token(),
]);
$readRes = $router->dispatch($readReq);
assertCondition($readRes->getStatusCode() === 302, 'POST mark read redirects with 302');

// Verify in database
$n1Stmt = $db->prepare("SELECT is_read, read_at FROM `notifications` WHERE `id` = :id");
$n1Stmt->execute(['id' => $n1]);
$n1Row = $n1Stmt->fetch(PDO::FETCH_ASSOC);
assertCondition((int) $n1Row['is_read'] === 1, 'Notification 1 is_read flag set to 1');
assertCondition(!empty($n1Row['read_at']), 'Notification 1 read_at timestamp populated');

// Verify unread count decremented to 4
$unreadAfter1 = $notificationRepo->getUnreadCount($userIdA);
assertCondition($unreadAfter1 === 4, "Unread count decremented to {$unreadAfter1} (expected 4)");

// Test AJAX mark as read
$ajaxReadReq = makeTestRequest('POST', "/account/notifications/{$n2}/read", [
    'csrf_token' => Csrf::token(),
], ['X-Requested-With' => 'XMLHttpRequest']);
$ajaxReadRes = $router->dispatch($ajaxReadReq);
assertCondition($ajaxReadRes->getStatusCode() === 200, 'AJAX mark read returns HTTP 200');
$ajaxJson = json_decode($ajaxReadRes->getContent(), true);
assertCondition(
    is_array($ajaxJson) && ($ajaxJson['success'] ?? false) === true && ($ajaxJson['unread_count'] ?? -1) === 3,
    'AJAX mark read returns JSON with success: true and updated unread_count: 3'
);

// --------------------------------------------------------------------------
// TEST 9: Mark All Notifications as Read
// --------------------------------------------------------------------------
echo "\n--- Group 9: Mark All Notifications as Read ---\n";
$loginAsUserA();

$markAllReq = makeTestRequest('POST', '/account/notifications/mark-all-read', [
    'csrf_token' => Csrf::token(),
]);
$markAllRes = $router->dispatch($markAllReq);
assertCondition($markAllRes->getStatusCode() === 302, 'POST mark-all-read redirects with 302');
assertCondition(
    str_contains((string) Session::getFlash('success'), 'All notifications marked as read'),
    'Success flash message set for mark-all-read'
);

// Verify unread count is now 0
$unreadFinal = $notificationRepo->getUnreadCount($userIdA);
assertCondition($unreadFinal === 0, 'All notifications marked read: getUnreadCount() is 0');

// --------------------------------------------------------------------------
// TEST 10: Notification Deletion & Multi-Tenant Protection
// --------------------------------------------------------------------------
echo "\n--- Group 10: Notification Deletion & Tenant Boundaries ---\n";

// Customer B attempts to delete Customer A's notification
$loginAsUserB();
$unauthDelNotifReq = makeTestRequest('POST', "/account/notifications/{$n3}/delete", [
    'csrf_token' => Csrf::token(),
]);
$router->dispatch($unauthDelNotifReq);

// Verify Customer A's notification was NOT deleted
$checkNotifStmt = $db->prepare("SELECT COUNT(*) FROM `notifications` WHERE `id` = :id");
$checkNotifStmt->execute(['id' => $n3]);
assertCondition(
    (int) $checkNotifStmt->fetchColumn() === 1,
    'Customer B cannot delete Customer A notification (tenant isolation enforced)'
);

// Customer A deletes own notification
$loginAsUserA();
$authDelNotifReq = makeTestRequest('POST', "/account/notifications/{$n3}/delete", [
    'csrf_token' => Csrf::token(),
]);
$authDelNotifRes = $router->dispatch($authDelNotifReq);
assertCondition($authDelNotifRes->getStatusCode() === 302, 'Customer A delete notification redirects with 302');
assertCondition(
    str_contains((string) Session::getFlash('success'), 'Notification removed'),
    'Success flash message set for notification deletion'
);

// Verify notification removed from database
$checkNotifStmt->execute(['id' => $n3]);
assertCondition((int) $checkNotifStmt->fetchColumn() === 0, 'Notification successfully deleted from database');

// --------------------------------------------------------------------------
// TEST 11: Commercial Scope Constraint Check (<= 50 products)
// --------------------------------------------------------------------------
echo "\n--- Group 11: Strict Commercial Scope Check ---\n";
$stmt = $db->query("SELECT COUNT(*) as active_cnt FROM `products` WHERE `status` = 'published'");
$activeCount = (int) $stmt->fetch(PDO::FETCH_ASSOC)['active_cnt'];
assertCondition(
    $activeCount <= 50,
    "Strict 50 active products cap verified: currently {$activeCount} published products in database"
);

// --------------------------------------------------------------------------
// CLEANUP TEST DATA
// --------------------------------------------------------------------------
$db->prepare("DELETE FROM `notifications` WHERE `user_id` IN (?, ?)")->execute([$userIdA, $userIdB]);
$db->prepare("DELETE FROM `reviews` WHERE `user_id` IN (?, ?)")->execute([$userIdA, $userIdB]);
$db->prepare("DELETE FROM `order_items` WHERE `order_id` = ?")->execute([$ordAId]);
$db->prepare("DELETE FROM `orders` WHERE `id` = ?")->execute([$ordAId]);
$db->prepare("DELETE FROM `users` WHERE `id` IN (?, ?)")->execute([$userIdA, $userIdB]);

echo "\n======================================================\n";
echo " STEP 31 TEST RESULTS: {$testsPassed} PASSED, {$testsFailed} FAILED\n";
echo "======================================================\n";

if ($testsFailed > 0) {
    exit(1);
}
exit(0);
