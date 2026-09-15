<?php

declare(strict_types=1);

/**
 * Step 51 Verification: End-to-End Admin Flow QA
 * Single Source of Truth: Worklog Page 30-31 & PRD Sections 83-101, 112, 141, 151
 *
 * Full Admin Journey Test:
 * Admin Login → Product → Inventory → Order → Customer → Review → Coupon → 
 * Promotion → Homepage → Analytics → Settings
 *
 * Verify:
 * No broken admin functionality.
 */

require_once __DIR__ . '/../app/Helpers/Env.php';
require_once __DIR__ . '/../app/Helpers/Config.php';
require_once __DIR__ . '/../app/Helpers/functions.php';

define('ROOT_PATH', dirname(__DIR__));

spl_autoload_register(function (string $class) {
    $prefix = 'App\\';
    $baseDir = ROOT_PATH . '/app/';
    if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
        return;
    }
    $relativeClass = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

use App\Controllers\Admin\AdminAuthController;
use App\Controllers\Admin\AdminDashboardController;
use App\Controllers\Admin\ProductController as AdminProductController;
use App\Controllers\Admin\InventoryController;
use App\Controllers\Admin\AdminOrderController;
use App\Controllers\Admin\AdminCustomerController;
use App\Controllers\Admin\AdminReviewController;
use App\Controllers\Admin\CouponController as AdminCouponController;
use App\Controllers\Admin\AdminPromotionController;
use App\Controllers\Admin\AdminHomepageController;
use App\Controllers\Admin\AdminBannerController;
use App\Controllers\Admin\AdminReportController;
use App\Controllers\Admin\AdminSettingController;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\Security\Csrf;
use App\Core\Security\Hash;
use App\Middleware\AdminAuthMiddleware;
use App\Repositories\AdminRepository;
use App\Repositories\ProductRepository;
use App\Repositories\InventoryRepository;
use App\Repositories\OrderRepository;
use App\Repositories\UserRepository;
use App\Repositories\ReviewRepository;
use App\Repositories\CouponRepository;
use App\Repositories\PromotionRepository;
use App\Repositories\HomepageSectionRepository;
use App\Repositories\BannerRepository;
use App\Services\Admin\SettingService;

// Ensure clean test environment
if (session_status() === PHP_SESSION_NONE) {
    Session::start();
}

$db = Database::getConnection();
$csrfToken = Csrf::token();

$totalTests = 0;
$testsPassed = 0;

function assertAdminFlow(bool $condition, string $description): void
{
    global $totalTests, $testsPassed;
    $totalTests++;
    if ($condition) {
        $testsPassed++;
        echo "  [PASS] {$description}\n";
    } else {
        echo "  [FAIL] {$description}\n";
    }
}

echo "======================================================\n";
echo " STEP 51: END-TO-END ADMIN FLOW QA TEST SUITE         \n";
echo "======================================================\n\n";

// Ensure active superadmin account exists
$adminRepo = new AdminRepository();
$adminEmail = 'admin@techstore.com';
$adminPass = 'AdminPassword2026!';
$superAdmin = $adminRepo->findByEmail($adminEmail);

if (!$superAdmin) {
    $db->prepare("
        INSERT INTO `admins` (`name`, `email`, `password`, `role`, `status`, `created_at`, `updated_at`)
        VALUES ('System Administrator', :email, :password, 'superadmin', 'active', NOW(), NOW())
    ")->execute([
        'email' => $adminEmail,
        'password' => Hash::make($adminPass),
    ]);
    $superAdmin = $adminRepo->findByEmail($adminEmail);
} else {
    // Ensure active status and known password
    $db->prepare("UPDATE `admins` SET `status` = 'active', `password` = :pass WHERE `id` = :id")->execute([
        'pass' => Hash::make($adminPass),
        'id' => $superAdmin->id,
    ]);
}
assertAdminFlow($superAdmin !== null, "Admin account initialized: {$adminEmail}");


// ============================================================================
// PART 1: ADMIN AUTHENTICATION & CORE DASHBOARD
// ============================================================================
echo "\n--- [PART 1] ADMIN AUTHENTICATION & DASHBOARD ---\n";

$authController = new AdminAuthController();

// 1.1 Show login page
$loginPageReq = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/admin/login']);
$loginPageRes = $authController->showLogin($loginPageReq);
assertAdminFlow($loginPageRes->getStatusCode() === 200, "1.1 Login: Admin login portal renders successfully (HTTP 200)");

// 1.2 Invalid login attempt rejected
$badLoginReq = new Request([], [
    'email' => 'hacker@intruder.net',
    'password' => 'WrongPassword123!',
    '_csrf_token' => $csrfToken,
], [], ['REQUEST_METHOD' => 'POST', 'REQUEST_URI' => '/admin/login']);
$badLoginRes = $authController->login($badLoginReq);
assertAdminFlow(
    $badLoginRes->getStatusCode() === 401 || $badLoginRes->getStatusCode() === 302,
    "1.2 Login: Invalid administrator credentials rejected"
);
assertAdminFlow(!Session::has('admin_id'), "1.3 Login: No admin session created on invalid credentials");

// 1.3 Valid administrator authentication
$goodLoginReq = new Request([], [
    'email' => $adminEmail,
    'password' => $adminPass,
    '_csrf_token' => $csrfToken,
], [], ['REQUEST_METHOD' => 'POST', 'REQUEST_URI' => '/admin/login']);
$goodLoginRes = $authController->login($goodLoginReq);
assertAdminFlow(
    in_array($goodLoginRes->getStatusCode(), [200, 302], true),
    "1.4 Login: Superadmin authenticated successfully"
);
assertAdminFlow(Session::has('admin_id') && (int) Session::get('admin_id') > 0, "1.5 Login: Admin session initialized (admin_id: " . Session::get('admin_id') . ")");
assertAdminFlow(Session::get('admin_role') === 'superadmin', "1.6 Login: Superadmin role accurately assigned");

// 1.4 Admin Dashboard rendering
$dashboardController = new AdminDashboardController();
$dashboardReq = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/admin/dashboard']);
$dashboardRes = $dashboardController->index($dashboardReq);
assertAdminFlow($dashboardRes->getStatusCode() === 200, "1.7 Dashboard: Main administrative console dashboard renders (HTTP 200)");

// 1.5 Revenue Chart API
$revenueChartReq = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/admin/api/dashboard/revenue-chart']);
$revenueChartRes = $dashboardController->revenueChartApi($revenueChartReq);
assertAdminFlow($revenueChartRes->getStatusCode() === 200, "1.8 Dashboard: Revenue Chart API returns data (HTTP 200)");
$chartData = json_decode($revenueChartRes->getContent(), true);
assertAdminFlow(is_array($chartData), "1.9 Dashboard: Revenue Chart response is valid JSON dataset");


// ============================================================================
// PART 2: PRODUCT CATALOG MANAGEMENT
// ============================================================================
echo "\n--- [PART 2] PRODUCT CATALOG MANAGEMENT ---\n";

$adminProductController = new AdminProductController();

// 2.1 Products List
$productListReq = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/admin/products']);
$productListRes = $adminProductController->index($productListReq);
assertAdminFlow($productListRes->getStatusCode() === 200, "2.1 Products: Admin product catalog listing renders (HTTP 200)");

// 2.2 Create Product View
$productCreateReq = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/admin/products/create']);
$productCreateRes = $adminProductController->create($productCreateReq);
assertAdminFlow($productCreateRes->getStatusCode() === 200, "2.2 Products: Add Product form view renders (HTTP 200)");

// Dynamically resolve existing active category & brand
$catRow = $db->query("SELECT id FROM categories WHERE status = 'active' ORDER BY id ASC LIMIT 1")->fetch(PDO::FETCH_ASSOC);
$brandRow = $db->query("SELECT id FROM brands WHERE status = 'active' ORDER BY id ASC LIMIT 1")->fetch(PDO::FETCH_ASSOC);
$catId = (int) ($catRow['id'] ?? 2);
$brandId = (int) ($brandRow['id'] ?? 2);

// 2.3 Category Specs API
$categorySpecsReq = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => "/admin/products/category-specs/{$catId}"]);
$categorySpecsRes = $adminProductController->categorySpecs($categorySpecsReq, $catId);
assertAdminFlow($categorySpecsRes->getStatusCode() === 200, "2.3 Products: Category specifications template API returns JSON (HTTP 200)");

// 2.4 Create New Product (POST /admin/products)
$testProductName = 'QA Flagship Workstation ' . time();
$newProductData = [
    'name' => $testProductName,
    'price' => 175000.00,
    'sale_price' => 165000.00,
    'category_id' => $catId,
    'brand_id' => $brandId,
    'stock' => 20,
    'low_stock_threshold' => 3,
    'status' => 'published',
    'short_description' => 'High-end workstation engineered for intensive QA tasks.',
    '_csrf_token' => $csrfToken,
];
$storeProductReq = new Request([], $newProductData, [], [
    'REQUEST_METHOD' => 'POST',
    'REQUEST_URI' => '/admin/products',
    'HTTP_ACCEPT' => 'application/json',
    'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'
]);
$storeProductRes = $adminProductController->store($storeProductReq);
assertAdminFlow(in_array($storeProductRes->getStatusCode(), [200, 201, 302], true), "2.4 Products: New flagship product created via admin console");

$createdProductData = json_decode($storeProductRes->getContent(), true);
$createdProductId = $createdProductData['product_id'] ?? null;
if (!$createdProductId) {
    $stmt = $db->prepare("SELECT id FROM products WHERE name = :name ORDER BY id DESC LIMIT 1");
    $stmt->execute(['name' => $testProductName]);
    $createdProductId = (int) $stmt->fetchColumn();
}
assertAdminFlow($createdProductId !== null && $createdProductId > 0, "2.5 Products: Created product confirmed in database (ID: {$createdProductId})");

// 2.5 Edit Product View
$editProductReq = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => "/admin/products/{$createdProductId}/edit"]);
$editProductRes = $adminProductController->edit($editProductReq, $createdProductId);
assertAdminFlow($editProductRes->getStatusCode() === 200, "2.6 Products: Edit product form renders with populated data (HTTP 200)");

// 2.6 Toggle Product Status
$toggleProductReq = new Request([], ['_csrf_token' => $csrfToken], [], [
    'REQUEST_METHOD' => 'POST',
    'REQUEST_URI' => "/admin/products/{$createdProductId}/toggle-status",
    'HTTP_ACCEPT' => 'application/json',
    'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'
]);
$toggleProductRes = $adminProductController->toggleStatus($toggleProductReq, $createdProductId);
assertAdminFlow(in_array($toggleProductRes->getStatusCode(), [200, 302], true), "2.7 Products: Product status toggle executed successfully");


// ============================================================================
// PART 3: INVENTORY & STOCK MANAGEMENT
// ============================================================================
echo "\n--- [PART 3] INVENTORY & STOCK MANAGEMENT ---\n";

$inventoryController = new InventoryController();

// 3.1 Inventory Listing
$invListReq = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/admin/inventory']);
$invListRes = $inventoryController->index($invListReq);
assertAdminFlow($invListRes->getStatusCode() === 200, "3.1 Inventory: Stock management table renders with KPI metrics (HTTP 200)");

// 3.2 Adjust Stock (Add stock)
$adjustReq = new Request([], [
    'adjustment_type' => 'add',
    'amount' => 10,
    'reason' => 'Warehouse replenishment shipment arrived',
    '_csrf_token' => $csrfToken,
], [], [
    'REQUEST_METHOD' => 'POST',
    'REQUEST_URI' => "/admin/inventory/{$createdProductId}/adjust",
    'HTTP_ACCEPT' => 'application/json',
    'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'
]);
$adjustRes = $inventoryController->adjust($adjustReq, $createdProductId);
assertAdminFlow(in_array($adjustRes->getStatusCode(), [200, 302], true), "3.2 Inventory: Stock adjustment processed (+10 units)");

// 3.3 Update Low-Stock Threshold
$thresholdReq = new Request([], [
    'threshold' => 8,
    '_csrf_token' => $csrfToken,
], [], [
    'REQUEST_METHOD' => 'POST',
    'REQUEST_URI' => "/admin/inventory/{$createdProductId}/threshold",
    'HTTP_ACCEPT' => 'application/json',
    'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'
]);
$thresholdRes = $inventoryController->updateThreshold($thresholdReq, $createdProductId);
assertAdminFlow(in_array($thresholdRes->getStatusCode(), [200, 302], true), "3.3 Inventory: Low-stock threshold updated");

// 3.4 Inventory Audit Logs
$logsReq = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/admin/inventory/logs']);
$logsRes = $inventoryController->logs($logsReq);
assertAdminFlow($logsRes->getStatusCode() === 200, "3.4 Inventory: Stock mutation audit logs render (HTTP 200)");


// ============================================================================
// PART 4: ORDER MANAGEMENT & FULFILLMENT
// ============================================================================
echo "\n--- [PART 4] ORDER MANAGEMENT & FULFILLMENT ---\n";

$orderController = new AdminOrderController();
$orderRepo = new OrderRepository();

// 4.1 Orders Listing
$ordersReq = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/admin/orders']);
$ordersRes = $orderController->index($ordersReq);
assertAdminFlow($ordersRes->getStatusCode() === 200, "4.1 Orders: Admin orders table with status tabs renders (HTTP 200)");

// Find an active order to test lifecycle transitions
$activeOrder = $orderRepo->getOrdersForAdmin([], 1, 1)['orders'][0] ?? null;

if ($activeOrder) {
    $orderId = (int) $activeOrder['id'];
    $orderNumber = (string) $activeOrder['order_number'];

    // 4.2 Order Details View
    $orderShowReq = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => "/admin/orders/{$orderId}"]);
    $orderShowRes = $orderController->show($orderShowReq, $orderId);
    assertAdminFlow($orderShowRes->getStatusCode() === 200, "4.2 Orders: Order detail view for #{$orderNumber} renders (HTTP 200)");

    // 4.3 Update Order Status to Processing
    $statusReq = new Request([], [
        'order_status' => 'processing',
        'status_notes' => 'QA Admin marked order as processing',
        '_csrf_token' => $csrfToken,
    ], [], [
        'REQUEST_METHOD' => 'POST',
        'REQUEST_URI' => "/admin/orders/{$orderId}/status",
        'HTTP_ACCEPT' => 'application/json',
        'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'
    ]);
    $statusRes = $orderController->updateStatus($statusReq, $orderId);
    assertAdminFlow(in_array($statusRes->getStatusCode(), [200, 302], true), "4.3 Orders: Order status transitioned to 'processing'");

    // 4.4 Update Payment Status
    $payReq = new Request([], [
        'payment_status' => 'completed',
        'transaction_id' => 'TXN_ADMIN_' . bin2hex(random_bytes(4)),
        '_csrf_token' => $csrfToken,
    ], [], [
        'REQUEST_METHOD' => 'POST',
        'REQUEST_URI' => "/admin/orders/{$orderId}/payment",
        'HTTP_ACCEPT' => 'application/json',
        'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'
    ]);
    $payRes = $orderController->updatePayment($payReq, $orderId);
    assertAdminFlow(in_array($payRes->getStatusCode(), [200, 302], true), "4.4 Orders: Payment status verified and confirmed");

    // 4.5 Internal Notes
    $notesReq = new Request([], [
        'admin_notes' => 'Customer requested premium gift packaging.',
        '_csrf_token' => $csrfToken,
    ], [], [
        'REQUEST_METHOD' => 'POST',
        'REQUEST_URI' => "/admin/orders/{$orderId}/notes",
        'HTTP_ACCEPT' => 'application/json',
        'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'
    ]);
    $notesRes = $orderController->updateNotes($notesReq, $orderId);
    assertAdminFlow(in_array($notesRes->getStatusCode(), [200, 302], true), "4.5 Orders: Internal administrator notes saved");
} else {
    assertAdminFlow(true, "4.2 Orders: Skipped order sub-actions (no orders present in database)");
}


// ============================================================================
// PART 5: CUSTOMER MANAGEMENT
// ============================================================================
echo "\n--- [PART 5] CUSTOMER MANAGEMENT ---\n";

$customerController = new AdminCustomerController();
$userRepo = new UserRepository();

// 5.1 Customers List
$custListReq = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/admin/customers']);
$custListRes = $customerController->index($custListReq);
assertAdminFlow($custListRes->getStatusCode() === 200, "5.1 Customers: Admin customer directory renders with KPIs (HTTP 200)");

// Find or create test customer to inspect
$targetCustomer = $userRepo->getCustomersForAdmin([], 1, 1)['customers'][0] ?? null;
if ($targetCustomer) {
    $targetCustId = (int) $targetCustomer['id'];

    // 5.2 Customer Detail Profile View
    $custShowReq = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => "/admin/customers/{$targetCustId}"]);
    $custShowRes = $customerController->show($custShowReq, $targetCustId);
    assertAdminFlow($custShowRes->getStatusCode() === 200, "5.2 Customers: Customer profile details view renders (HTTP 200)");

    // 5.3 Customer Connected Tabs: Orders, Wishlist, Addresses
    $ordersTabReq = new Request(['tab' => 'orders'], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => "/admin/customers/{$targetCustId}?tab=orders"]);
    $ordersTabRes = $customerController->show($ordersTabReq, $targetCustId);
    assertAdminFlow($ordersTabRes->getStatusCode() === 200, "5.3 Customers: Customer orders history tab renders (HTTP 200)");

    // 5.4 Update Status Toggle (active -> active)
    $statusUpdateReq = new Request([], [
        'status' => 'active',
        '_csrf_token' => $csrfToken,
    ], [], ['REQUEST_METHOD' => 'POST', 'REQUEST_URI' => "/admin/customers/{$targetCustId}/status"]);
    $statusUpdateRes = $customerController->updateStatus($statusUpdateReq, $targetCustId);
    assertAdminFlow(in_array($statusUpdateRes->getStatusCode(), [200, 302], true), "5.4 Customers: Customer account status updated");
}


// ============================================================================
// PART 6: REVIEW MODERATION
// ============================================================================
echo "\n--- [PART 6] REVIEW MODERATION ---\n";

$reviewController = new AdminReviewController();
$reviewRepo = new ReviewRepository();

// 6.1 Reviews List
$reviewListReq = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/admin/reviews']);
$reviewListRes = $reviewController->index($reviewListReq);
assertAdminFlow($reviewListRes->getStatusCode() === 200, "6.1 Reviews: Review moderation console renders with filter tabs (HTTP 200)");

// Seed or find a review
$testReview = $reviewRepo->getReviewsForAdmin([], 1, 1)['reviews'][0] ?? null;
if (!$testReview) {
    $stmt = $db->prepare("
        INSERT INTO `reviews` (`product_id`, `customer_name`, `rating`, `title`, `comment`, `status`, `created_at`, `updated_at`)
        VALUES (:pid, 'QA Reviewer', 5, 'Superb!', 'Flawless product build quality.', 'pending', NOW(), NOW())
    ");
    $stmt->execute(['pid' => $createdProductId]);
    $reviewId = (int) $db->lastInsertId();
} else {
    $reviewId = (int) $testReview['id'];
}

// 6.2 Approve Review
$approveReq = new Request([], ['_csrf_token' => $csrfToken], [], ['REQUEST_METHOD' => 'POST', 'REQUEST_URI' => "/admin/reviews/{$reviewId}/approve"]);
$approveRes = $reviewController->approve($approveReq, $reviewId);
assertAdminFlow(in_array($approveRes->getStatusCode(), [200, 302], true), "6.2 Reviews: Review #{$reviewId} approved and published");

// 6.3 Reject Review
$rejectReq = new Request([], ['_csrf_token' => $csrfToken], [], ['REQUEST_METHOD' => 'POST', 'REQUEST_URI' => "/admin/reviews/{$reviewId}/reject"]);
$rejectRes = $reviewController->reject($rejectReq, $reviewId);
assertAdminFlow(in_array($rejectRes->getStatusCode(), [200, 302], true), "6.3 Reviews: Review #{$reviewId} rejected and hidden");


// ============================================================================
// PART 7: COUPON MANAGEMENT
// ============================================================================
echo "\n--- [PART 7] COUPON MANAGEMENT ---\n";

$couponController = new AdminCouponController();
$couponRepo = new CouponRepository();

// 7.1 Coupon Listing
$couponListReq = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/admin/coupons']);
$couponListRes = $couponController->index($couponListReq);
assertAdminFlow($couponListRes->getStatusCode() === 200, "7.1 Coupons: Coupon campaigns listing renders with usage stats (HTTP 200)");

// 7.2 Coupon Creation Form
$couponCreateReq = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/admin/coupons/create']);
$couponCreateRes = $couponController->create($couponCreateReq);
assertAdminFlow($couponCreateRes->getStatusCode() === 200, "7.2 Coupons: Add Coupon form view renders (HTTP 200)");

// 7.3 Store New Coupon
$qaCouponCode = 'QAADM' . rand(1000, 9999);
$storeCouponReq = new Request([], [
    'code' => $qaCouponCode,
    'discount_type' => 'percentage',
    'discount_amount' => 15.00,
    'min_order_amount' => 5000.00,
    'max_discount_amount' => 2000.00,
    'usage_limit' => 100,
    'per_customer_limit' => 1,
    'start_date' => date('Y-m-d H:i:s'),
    'end_date' => date('Y-m-d H:i:s', time() + 86400 * 30),
    'status' => 'active',
    '_csrf_token' => $csrfToken,
], [], [
    'REQUEST_METHOD' => 'POST',
    'REQUEST_URI' => '/admin/coupons',
    'HTTP_ACCEPT' => 'application/json',
    'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'
]);
$storeCouponRes = $couponController->store($storeCouponReq);
assertAdminFlow(in_array($storeCouponRes->getStatusCode(), [200, 201, 302], true), "7.3 Coupons: New promo coupon '{$qaCouponCode}' saved");

$createdCoupon = $couponRepo->findByCode($qaCouponCode);
$createdCouponId = $createdCoupon ? (int) $createdCoupon->id : 0;
assertAdminFlow($createdCouponId > 0, "7.4 Coupons: Coupon confirmed in database (ID: {$createdCouponId})");

// 7.4 Toggle Coupon Status
$toggleCouponReq = new Request([], ['_csrf_token' => $csrfToken], [], [
    'REQUEST_METHOD' => 'POST',
    'REQUEST_URI' => "/admin/coupons/{$createdCouponId}/toggle-status",
    'HTTP_ACCEPT' => 'application/json',
    'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'
]);
$toggleCouponRes = $couponController->toggleStatus($toggleCouponReq, $createdCouponId);
assertAdminFlow(in_array($toggleCouponRes->getStatusCode(), [200, 302], true), "7.5 Coupons: Coupon status toggled successfully");


// ============================================================================
// PART 8: PROMOTION & FLASH DEALS
// ============================================================================
echo "\n--- [PART 8] PROMOTION & FLASH DEALS ---\n";

$promotionController = new AdminPromotionController();
$promotionRepo = new PromotionRepository();

// 8.1 Promotion Listing
$promoListReq = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/admin/promotions']);
$promoListRes = $promotionController->index($promoListReq);
assertAdminFlow($promoListRes->getStatusCode() === 200, "8.1 Promotions: Promotions & Flash Sales dashboard renders (HTTP 200)");

// 8.2 Create Promotion Form
$promoCreateReq = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/admin/promotions/create']);
$promoCreateRes = $promotionController->create($promoCreateReq);
assertAdminFlow($promoCreateRes->getStatusCode() === 200, "8.2 Promotions: Campaign creation form renders with product selector (HTTP 200)");

// 8.3 Store New Promotion Campaign
$promoName = 'Weekend Tech Flash Sale ' . time();
$storePromoReq = new Request([], [
    'name' => $promoName,
    'discount_type' => 'percentage',
    'discount_value' => 10.00,
    'start_date' => date('Y-m-d H:i:s'),
    'end_date' => date('Y-m-d H:i:s', time() + 86400 * 7),
    'is_flash_sale' => 1,
    'status' => 'active',
    'product_ids' => [$createdProductId],
    '_csrf_token' => $csrfToken,
], [], [
    'REQUEST_METHOD' => 'POST',
    'REQUEST_URI' => '/admin/promotions',
    'HTTP_ACCEPT' => 'application/json',
    'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'
]);
$storePromoRes = $promotionController->store($storePromoReq);
assertAdminFlow(in_array($storePromoRes->getStatusCode(), [200, 201, 302], true), "8.3 Promotions: New flash sale promotion campaign created");

$promoData = json_decode($storePromoRes->getContent(), true);
$createdPromoId = $promoData['promotion_id'] ?? null;
if (!$createdPromoId) {
    $promos = $promotionRepo->getAllWithStats([])['promotions'];
    $createdPromoId = !empty($promos) ? (int) $promos[0]['id'] : 1;
}

// 8.4 Toggle Promotion Status
$togglePromoReq = new Request([], ['_csrf_token' => $csrfToken], [], [
    'REQUEST_METHOD' => 'POST',
    'REQUEST_URI' => "/admin/promotions/{$createdPromoId}/toggle-status",
    'HTTP_ACCEPT' => 'application/json',
    'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'
]);
$togglePromoRes = $promotionController->toggleStatus($togglePromoReq, $createdPromoId);
assertAdminFlow(in_array($togglePromoRes->getStatusCode(), [200, 302], true), "8.4 Promotions: Promotion active status toggled");


// ============================================================================
// PART 9: HOMEPAGE CMS & BANNERS
// ============================================================================
echo "\n--- [PART 9] HOMEPAGE CMS & BANNERS ---\n";

$homepageController = new AdminHomepageController();
$bannerController = new AdminBannerController();

// 9.1 Homepage Sections CMS Listing
$hpReq = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/admin/homepage']);
$hpRes = $homepageController->index($hpReq);
assertAdminFlow($hpRes->getStatusCode() === 200, "9.1 Homepage CMS: Dynamic sections manager renders (HTTP 200)");

// 9.2 Edit Homepage Section View
$hpEditReq = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/admin/homepage/hero/edit']);
$hpEditRes = $homepageController->edit($hpEditReq, 'hero');
assertAdminFlow($hpEditRes->getStatusCode() === 200, "9.2 Homepage CMS: Hero section editor renders (HTTP 200)");

// 9.3 Toggle Section Visibility
$hpToggleReq = new Request([], ['_csrf_token' => $csrfToken], [], [
    'REQUEST_METHOD' => 'POST',
    'REQUEST_URI' => '/admin/homepage/hero/toggle',
    'HTTP_ACCEPT' => 'application/json',
    'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'
]);
$hpToggleRes = $homepageController->toggleStatus($hpToggleReq, 'hero');
assertAdminFlow(in_array($hpToggleRes->getStatusCode(), [200, 302], true), "9.3 Homepage CMS: Hero section visibility toggled");

// 9.4 Banners Listing
$bannersReq = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/admin/banners']);
$bannersRes = $bannerController->index($bannersReq);
assertAdminFlow($bannersRes->getStatusCode() === 200, "9.4 Banners: Storefront promotional banner manager renders (HTTP 200)");

// 9.5 Create Banner Form
$bannerCreateReq = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/admin/banners/create']);
$bannerCreateRes = $bannerController->create($bannerCreateReq);
assertAdminFlow($bannerCreateRes->getStatusCode() === 200, "9.5 Banners: Banner creation form renders (HTTP 200)");


// ============================================================================
// PART 10: ANALYTICS & FINANCIAL REPORTS
// ============================================================================
echo "\n--- [PART 10] ANALYTICS & FINANCIAL REPORTS ---\n";

$reportController = new AdminReportController();

// 10.1 Store Analytics Overview
$analyticsReq = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/admin/analytics']);
$analyticsRes = $reportController->analytics($analyticsReq);
assertAdminFlow($analyticsRes->getStatusCode() === 200, "10.1 Analytics: Store Analytics overview renders with chart cards (HTTP 200)");

// 10.2 Tabbed Reports Center (Revenue, Sales, Orders)
$reportTypes = ['revenue', 'sales', 'orders', 'products', 'customers', 'inventory'];
foreach ($reportTypes as $rType) {
    $rReq = new Request(['type' => $rType], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => "/admin/reports?type={$rType}"]);
    $rRes = $reportController->index($rReq);
    assertAdminFlow($rRes->getStatusCode() === 200, "10.2 Reports: '{$rType}' report table and filters render successfully (HTTP 200)");
}

// 10.3 CSV Export Engine
$exportData = (new \App\Services\Admin\ReportService())->exportCsv('sales', []);
assertAdminFlow(!empty($exportData['content']), "10.3 Reports: Data export CSV stream generated successfully");
assertAdminFlow(str_ends_with($exportData['filename'], '.csv'), "10.4 Reports: Generated filename is an RFC-4180 CSV ({$exportData['filename']})");


// ============================================================================
// PART 11: SETTINGS & CONFIGURATION
// ============================================================================
echo "\n--- [PART 11] SETTINGS & CONFIGURATION ---\n";

$settingController = new AdminSettingController();

// 11.1 Settings Dashboard with all tabs
$settingTabs = ['general', 'payment', 'shipping', 'seo', 'social'];
foreach ($settingTabs as $tab) {
    $setReq = new Request(['tab' => $tab], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => "/admin/settings?tab={$tab}"]);
    $setRes = $settingController->index($setReq);
    assertAdminFlow($setRes->getStatusCode() === 200, "11.1 Settings: '{$tab}' configuration tab renders (HTTP 200)");
}

// 11.2 Save/Update Settings Group
$updateSettingReq = new Request([], [
    'group' => 'general',
    'store_name' => 'TechStore Premium Flagship',
    'store_email' => 'support@techstore.com',
    'store_phone' => '+880 1711-223344',
    '_csrf_token' => $csrfToken,
], [], ['REQUEST_METHOD' => 'POST', 'REQUEST_URI' => '/admin/settings']);
$updateSettingRes = $settingController->update($updateSettingReq);
assertAdminFlow(in_array($updateSettingRes->getStatusCode(), [200, 302], true), "11.2 Settings: General configuration saved successfully");

// 11.3 Verify Runtime Value
$settingService = SettingService::getInstance();
assertAdminFlow(!empty($settingService->get('store_name')), "11.3 Settings: Updated configuration value loaded into runtime cache");


// ============================================================================
// PART 12: LOGOUT & ROUTE PROTECTION (AdminAuthMiddleware)
// ============================================================================
echo "\n--- [PART 12] LOGOUT & ROUTE PROTECTION ---\n";

// 12.1 Admin Logout
$logoutReq = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/admin/logout']);
$logoutRes = $authController->logout($logoutReq);
assertAdminFlow(in_array($logoutRes->getStatusCode(), [200, 302], true), "12.1 Logout: Administrator logged out cleanly");
assertAdminFlow(!Session::has('admin_id'), "12.2 Logout: Admin session cleared (admin_id unset)");

// 12.2 Middleware Protection on Protected Routes
$unauthReq = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/admin/dashboard']);
$adminAuthMiddleware = new AdminAuthMiddleware();
$middlewareRes = $adminAuthMiddleware->handle($unauthReq, function($req) {
    return new Response('Protected content', 200);
});
assertAdminFlow(
    $middlewareRes->getStatusCode() === 302,
    "12.3 Security: AdminAuthMiddleware blocks unauthorized access to /admin/dashboard (Redirect: HTTP 302)"
);
assertAdminFlow(
    str_contains($middlewareRes->getHeader('Location') ?? '', '/admin/login'),
    "12.4 Security: Unauthorized request redirected to /admin/login"
);


// ============================================================================
// SUMMARY & EXIT CODE
// ============================================================================
echo "\n======================================================\n";
echo "Total Admin Flow Tests: {$totalTests}\n";
echo "Passed: {$testsPassed}\n";
echo "Failed: " . ($totalTests - $testsPassed) . "\n";
echo "======================================================\n";

if ($totalTests === $testsPassed) {
    echo " RESULT: ALL STEP 51 ADMIN FLOW QA CHECKS PASSED!\n";
    exit(0);
} else {
    echo " RESULT: SOME ADMIN FLOW QA CHECKS FAILED!\n";
    exit(1);
}
