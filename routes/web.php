<?php

declare(strict_types=1);

/**
 * Web Routes Definition
 * 
 * @var \App\Core\Router $router
 */

use App\Controllers\AccountController;
use App\Controllers\OrderTrackingController;
use App\Controllers\Admin\AdminAuthController;
use App\Controllers\Admin\AdminDashboardController;
use App\Controllers\Admin\CategoryController;
use App\Controllers\Admin\AdminBrandController;
use App\Controllers\Admin\CouponController as AdminCouponController;
use App\Controllers\Admin\InventoryController;
use App\Controllers\Admin\AdminOrderController;
use App\Controllers\Admin\AdminCustomerController;
use App\Controllers\Admin\AdminBannerController;
use App\Controllers\Admin\AdminTopCategoryController;
use App\Controllers\Admin\AdminLiveStoreController;
use App\Controllers\Admin\AdminEmailLogController;
use App\Controllers\Admin\AdminNotificationController;
use App\Controllers\Admin\AdminQuestionController;
use App\Controllers\Admin\AdminReviewController;
use App\Controllers\Admin\AdminPromotionController;
use App\Controllers\Admin\AdminReportController;
use App\Controllers\Admin\AdminSettingController;
use App\Controllers\Admin\ProductController as AdminProductController;
use App\Controllers\Admin\AdminFeaturedProductController;
use App\Controllers\AuthController;
use App\Controllers\SocialAuthController;
use App\Controllers\HomeController;
use App\Controllers\ProductController;
use App\Controllers\SearchController;
use App\Controllers\SeoController;
use App\Controllers\ShopController;
use App\Controllers\TestController;
use App\Controllers\CartController;
use App\Controllers\CheckoutController;
use App\Controllers\CompareController;
use App\Controllers\PaymentController;
use App\Controllers\RecentlyViewedController;
use App\Controllers\StaticPageController;
use App\Controllers\WishlistController;
use App\Middleware\AdminAuthMiddleware;
use App\Middleware\AuthMiddleware;
use App\Middleware\CsrfMiddleware;
use App\Middleware\ExampleMiddleware;
use App\Middleware\RateLimitMiddleware;

// SEO System Endpoints (Phase 13 - Step 41)
$router->get('/sitemap.xml', [SeoController::class, 'sitemap']);
$router->get('/robots.txt', [SeoController::class, 'robots']);

// Brand Logo Endpoint for High-Deliverability Emails & Web Clients
$router->get('/brand-logo.png', function () {
    if (function_exists('opcache_reset')) {
        @opcache_reset();
    }
    $root = defined('ROOT_PATH') ? ROOT_PATH : dirname(__DIR__);
    $logoRel = function_exists('setting') ? (string) setting('site_logo') : '';
    $logoPath = null;
    if (!empty($logoRel)) {
        $clean = ltrim($logoRel, '/');
        $cand = $root . '/public/' . $clean;
        if (file_exists($cand) && is_readable($cand)) {
            $logoPath = $cand;
        }
    }
    if (!$logoPath || !file_exists($logoPath)) {
        $cand = $root . '/public/uploads/settings/logo_6acd132a1012d.png';
        if (file_exists($cand) && is_readable($cand)) {
            $logoPath = $cand;
        }
    }
    if ($logoPath && file_exists($logoPath)) {
        $ext = strtolower(pathinfo($logoPath, PATHINFO_EXTENSION));
        $mime = match ($ext) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            'gif' => 'image/gif',
            'svg' => 'image/svg+xml',
            default => 'image/png',
        };
        if (function_exists('header_remove')) {
            header_remove('Alt-Svc');
            header_remove('X-Frame-Options');
        }
        header('Content-Type: ' . $mime);
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, HEAD, OPTIONS');
        header('Cache-Control: public, max-age=86400, must-revalidate');
        header('Content-Length: ' . (string) filesize($logoPath));
        readfile($logoPath);
        exit;
    }
    http_response_code(404);
    echo "Logo not found";
    exit;
});

// Static PRD Pages (Step 46 — PRD Route Map §150)
$router->get('/about', [StaticPageController::class, 'about']);
$router->get('/contact', [StaticPageController::class, 'contact']);
$router->get('/support', [StaticPageController::class, 'contact']);
$router->post('/contact', [StaticPageController::class, 'submitContact'], [
    RateLimitMiddleware::class,
    CsrfMiddleware::class,
]);
$router->post('/support', [StaticPageController::class, 'submitContact'], [
    RateLimitMiddleware::class,
    CsrfMiddleware::class,
]);
$router->get('/privacy', [StaticPageController::class, 'privacy']);
$router->get('/terms', [StaticPageController::class, 'terms']);
$router->get('/shipping', [StaticPageController::class, 'shipping']);
$router->get('/returns', [StaticPageController::class, 'returns']);
$router->get('/warranty', [StaticPageController::class, 'warranty']);

// Storefront Home (Phase 05 - Step 15)
$router->get('/', [HomeController::class, 'index']);
$router->post('/newsletter', [HomeController::class, 'subscribeNewsletter'], [
    RateLimitMiddleware::class,
    CsrfMiddleware::class,
]);
$router->post('/newsletter/subscribe', [HomeController::class, 'subscribeNewsletter'], [
    RateLimitMiddleware::class,
    CsrfMiddleware::class,
]);

// Storefront Shop & Category Routes (Phase 05 - Step 16)
$router->get('/products', [ShopController::class, 'index']);
$router->get('/shop', [ShopController::class, 'index']);
$router->get('/category/{slug}', [ShopController::class, 'category']);
$router->get('/category/{parentSlug}/{subSlug}', [ShopController::class, 'subcategory']);
$router->get('/deals', [ShopController::class, 'index']);
$router->get('/categories', [ShopController::class, 'index']);
$router->get('/faq', [StaticPageController::class, 'contact']);
$router->get('/promotions', function() {
    return (new \App\Core\Response())->redirect('/products', 301);
});
$router->get('/promotions/{slug}', function() {
    return (new \App\Core\Response())->redirect('/products', 301);
});

// Storefront Search System (Phase 05 - Step 17)
$router->get('/search', [SearchController::class, 'index']);
$router->get('/search/suggest', [SearchController::class, 'suggest']);
$router->get('/api/search', [SearchController::class, 'suggest']);

// Storefront Product Details (Phase 05 - Step 18)
$router->get('/product/{slug}', [ProductController::class, 'show']);
$router->get('/products/{slug}', [ProductController::class, 'show']);
$router->post('/product/{slug}/reviews', [ProductController::class, 'submitReview'], [
    RateLimitMiddleware::class,
    CsrfMiddleware::class,
]);
$router->post('/product/{slug}/questions', [ProductController::class, 'askQuestion'], [
    RateLimitMiddleware::class,
    CsrfMiddleware::class,
]);
$router->post('/products/{slug}/questions', [ProductController::class, 'askQuestion'], [
    RateLimitMiddleware::class,
    CsrfMiddleware::class,
]);

// Customer Wishlist System (Phase 06 - Step 19)
$router->get('/wishlist', [WishlistController::class, 'index']);
$router->post('/wishlist/toggle', [WishlistController::class, 'toggle']);
$router->post('/wishlist/add', [WishlistController::class, 'add']);
$router->post('/wishlist/remove', [WishlistController::class, 'remove']);
$router->post('/wishlist/remove/{id}', [WishlistController::class, 'remove']);
$router->post('/wishlist/clear', [WishlistController::class, 'clear']);
$router->get('/wishlist/count', [WishlistController::class, 'count']);
$router->get('/api/wishlist', [WishlistController::class, 'items']);

// Recently Viewed Products System (Phase 06 - Step 20)
$router->get('/recently-viewed', [RecentlyViewedController::class, 'index']);
$router->get('/api/recently-viewed', [RecentlyViewedController::class, 'items']);
$router->post('/api/recently-viewed/record', [RecentlyViewedController::class, 'record']);
$router->post('/api/recently-viewed/sync', [RecentlyViewedController::class, 'sync']);
$router->post('/recently-viewed/clear', [RecentlyViewedController::class, 'clear']);
$router->post('/api/recently-viewed/clear', [RecentlyViewedController::class, 'clear']);
$router->post('/recently-viewed/remove/{id}', [RecentlyViewedController::class, 'remove']);

// Product Comparison System (Phase 06 - Step 21)
$router->get('/compare', [CompareController::class, 'index']);
$router->get('/api/compare', [CompareController::class, 'data']);
$router->post('/compare/add', [CompareController::class, 'add']);
$router->post('/compare/remove', [CompareController::class, 'remove']);
$router->post('/compare/remove/{id}', [CompareController::class, 'remove']);
$router->post('/compare/clear', [CompareController::class, 'clear']);
$router->post('/api/compare/clear', [CompareController::class, 'clear']);

// Shopping Cart System (Phase 07 - Step 22)
$router->get('/cart', [CartController::class, 'index']);
$router->get('/api/cart', [CartController::class, 'data']);
$router->post('/cart/add', [CartController::class, 'add']);
$router->post('/api/cart/add', [CartController::class, 'add']);
$router->post('/cart/update', [CartController::class, 'update']);
$router->post('/cart/update/{id}', [CartController::class, 'update']);
$router->post('/api/cart/update', [CartController::class, 'update']);
$router->post('/cart/remove', [CartController::class, 'remove']);
$router->post('/cart/remove/{id}', [CartController::class, 'remove']);
$router->post('/api/cart/remove', [CartController::class, 'remove']);
$router->post('/cart/clear', [CartController::class, 'clear']);
$router->post('/api/cart/clear', [CartController::class, 'clear']);

// Coupon System (Phase 07 - Step 23)
$router->post('/cart/coupon/apply', [CartController::class, 'applyCoupon']);
$router->post('/api/cart/coupon/apply', [CartController::class, 'applyCoupon']);
$router->post('/cart/coupon/remove', [CartController::class, 'removeCoupon']);
$router->post('/api/cart/coupon/remove', [CartController::class, 'removeCoupon']);

// Checkout & Order Placement (Phase 07 - Step 24)
$router->get('/checkout', [CheckoutController::class, 'index']);
$router->post('/checkout', [CheckoutController::class, 'process'], [
    RateLimitMiddleware::class,
    CsrfMiddleware::class,
]);
$router->post('/api/checkout', [CheckoutController::class, 'process']);
$router->post('/api/checkout/calculate', [CheckoutController::class, 'calculateSummary']);
$router->get('/order-success/{orderNumber}', [CheckoutController::class, 'success']);
$router->get('/order-success', [CheckoutController::class, 'success']);

// ZiniPay Payment Gateway & Result Routes (Phase 08 - Steps 25, 26, 27 & PRD Sections 60, 61, 62, 63)
$router->get('/payment/zinipay/pay/{orderNumber}', [PaymentController::class, 'pay']);
$router->get('/payment/zinipay/pay', [PaymentController::class, 'pay']);
$router->get('/payment/zinipay/callback', [PaymentController::class, 'callback']);
$router->get('/payment/zinipay/cancel/{orderNumber}', [PaymentController::class, 'cancel']);
$router->get('/payment/zinipay/cancel', [PaymentController::class, 'cancel']);
$router->get('/payment/failed/{orderNumber}', [PaymentController::class, 'failed']);
$router->get('/payment/failed', [PaymentController::class, 'failed']);
$router->get('/order-failed/{orderNumber}', [PaymentController::class, 'failed']);
$router->get('/order-failed', [PaymentController::class, 'failed']);
$router->post('/api/payment/zinipay/webhook', [PaymentController::class, 'webhook']);
$router->post('/webhook/zinipay', [PaymentController::class, 'webhook']);

// Core MVC Pipeline Verification Route
$router->get('/test-mvc', [TestController::class, 'testMvc'], [
    ExampleMiddleware::class,
]);

// Global Frontend Design System Showcase (Step 14)
$router->get('/design-system', [TestController::class, 'designSystem']);
$router->get('/components', [TestController::class, 'designSystem']);

// ----------------------------------------------------
// Customer Authentication Routes (PRD Section 112 & 150)
// ----------------------------------------------------
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login'], [
    RateLimitMiddleware::class,
    CsrfMiddleware::class,
]);

$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register'], [
    RateLimitMiddleware::class,
    CsrfMiddleware::class,
]);

$router->any('/logout', [AuthController::class, 'logout']);

// Social Authentication Routes (Google & Facebook OAuth 2.0)
$router->get('/auth/google', [SocialAuthController::class, 'redirectToGoogle']);
$router->get('/auth/google/callback', [SocialAuthController::class, 'handleGoogleCallback']);
$router->get('/auth/facebook', [SocialAuthController::class, 'redirectToFacebook']);
$router->get('/auth/facebook/callback', [SocialAuthController::class, 'handleFacebookCallback']);
$router->get('/auth/sandbox', [SocialAuthController::class, 'sandboxAuth']);
$router->post('/auth/sandbox/simulate', [SocialAuthController::class, 'simulateSandbox'], [
    CsrfMiddleware::class,
]);

$router->get('/forgot-password', [AuthController::class, 'showForgotPassword']);
$router->post('/forgot-password', [AuthController::class, 'forgotPassword'], [
    RateLimitMiddleware::class,
    CsrfMiddleware::class,
]);

$router->get('/reset-password', [AuthController::class, 'showResetPassword']);
$router->post('/reset-password', [AuthController::class, 'resetPassword'], [
    RateLimitMiddleware::class,
    CsrfMiddleware::class,
]);
// Public Order Tracking (PRD Section 69 & Worklog Page 18)
$router->get('/track-order', [OrderTrackingController::class, 'index']);
$router->get('/tracking', [OrderTrackingController::class, 'index']);
$router->post('/track-order', [OrderTrackingController::class, 'track'], [
    CsrfMiddleware::class,
]);
$router->get('/order/track', [OrderTrackingController::class, 'index']);

// Protected Customer Account Routes (PRD Section 64, 65, 66, 67, 68, 69 & Phase 09)
$router->get('/account', [AccountController::class, 'dashboard'], [
    AuthMiddleware::class,
]);
$router->get('/account/dashboard', [AccountController::class, 'dashboard'], [
    AuthMiddleware::class,
]);

// Customer 6-Digit Email Verification Routes (Production Flow)
$router->post('/account/verify/send-code', [AccountController::class, 'sendVerificationCode'], [
    AuthMiddleware::class,
    CsrfMiddleware::class,
]);
$router->post('/account/verify/confirm-code', [AccountController::class, 'confirmVerificationCode'], [
    AuthMiddleware::class,
    CsrfMiddleware::class,
]);
$router->get('/account/orders', [AccountController::class, 'orders'], [
    AuthMiddleware::class,
]);
$router->get('/account/orders/{orderNumber}', [AccountController::class, 'orderDetails'], [
    AuthMiddleware::class,
]);
$router->post('/account/orders/{orderNumber}/reorder', [AccountController::class, 'reorder'], [
    AuthMiddleware::class,
    CsrfMiddleware::class,
]);
$router->post('/account/orders/reorder', [AccountController::class, 'reorder'], [
    AuthMiddleware::class,
    CsrfMiddleware::class,
]);

// Customer Profile Management (PRD Section 70 - Step 30)
$router->get('/account/profile', [AccountController::class, 'profile'], [
    AuthMiddleware::class,
]);
$router->post('/account/profile', [AccountController::class, 'updateProfile'], [
    AuthMiddleware::class,
    CsrfMiddleware::class,
]);

// Customer Address Management (PRD Section 71 - Step 30)
$router->get('/account/addresses', [AccountController::class, 'addresses'], [
    AuthMiddleware::class,
]);
$router->post('/account/addresses', [AccountController::class, 'storeAddress'], [
    AuthMiddleware::class,
    CsrfMiddleware::class,
]);
$router->get('/account/addresses/{id}/edit', [AccountController::class, 'editAddress'], [
    AuthMiddleware::class,
]);
$router->post('/account/addresses/{id}', [AccountController::class, 'updateAddress'], [
    AuthMiddleware::class,
    CsrfMiddleware::class,
]);
$router->post('/account/addresses/{id}/delete', [AccountController::class, 'deleteAddress'], [
    AuthMiddleware::class,
    CsrfMiddleware::class,
]);
$router->post('/account/addresses/{id}/set-default', [AccountController::class, 'setDefaultAddress'], [
    AuthMiddleware::class,
    CsrfMiddleware::class,
]);

// Customer Security & Password (Worklog Page 18 - Step 30)
$router->get('/account/security', [AccountController::class, 'security'], [
    AuthMiddleware::class,
]);
$router->post('/account/security/password', [AccountController::class, 'changePassword'], [
    AuthMiddleware::class,
    CsrfMiddleware::class,
]);

// Customer Product Reviews (PRD Section 72 - Step 31)
$router->get('/account/reviews', [AccountController::class, 'reviews'], [
    AuthMiddleware::class,
]);
$router->post('/account/reviews', [AccountController::class, 'storeReview'], [
    AuthMiddleware::class,
    CsrfMiddleware::class,
]);
$router->post('/account/reviews/{id}/delete', [AccountController::class, 'deleteReview'], [
    AuthMiddleware::class,
    CsrfMiddleware::class,
]);

// Customer Notifications (PRD Section 73 - Step 31)
$router->get('/account/notifications/recent', [AccountController::class, 'recentNotifications']);
$router->get('/account/notifications', [AccountController::class, 'notifications'], [
    AuthMiddleware::class,
]);
$router->post('/account/notifications/mark-all-read', [AccountController::class, 'markAllNotificationsRead'], [
    AuthMiddleware::class,
    CsrfMiddleware::class,
]);
$router->post('/account/notifications/mark-tab-read', [AccountController::class, 'markTabNotificationsRead'], [
    AuthMiddleware::class,
    CsrfMiddleware::class,
]);
$router->post('/account/notifications/{id}/read', [AccountController::class, 'markNotificationRead'], [
    AuthMiddleware::class,
    CsrfMiddleware::class,
]);
$router->post('/account/notifications/{id}/delete', [AccountController::class, 'deleteNotification'], [
    AuthMiddleware::class,
    CsrfMiddleware::class,
]);

// Customer Account Recently Viewed (Step 46 — PRD Route Map §150 & Section 64)
$router->get('/account/recently-viewed', [AccountController::class, 'recentlyViewed'], [AuthMiddleware::class]);
$router->post('/account/recently-viewed/clear', [AccountController::class, 'clearRecentlyViewed'], [
    AuthMiddleware::class,
    CsrfMiddleware::class,
]);
$router->post('/account/recently-viewed/remove/{id}', [AccountController::class, 'removeRecentlyViewed'], [
    AuthMiddleware::class,
    CsrfMiddleware::class,
]);

// Customer Account Wishlist (PRD Section 64 & 65)
$router->get('/account/wishlist', [AccountController::class, 'wishlist'], [AuthMiddleware::class]);

// Customer Order Actions: Cancel Order & Printable Invoice
$router->post('/account/orders/{orderNumber}/cancel', [AccountController::class, 'cancelOrder'], [
    AuthMiddleware::class,
    CsrfMiddleware::class,
]);
$router->post('/account/orders/cancel', [AccountController::class, 'cancelOrder'], [
    AuthMiddleware::class,
    CsrfMiddleware::class,
]);
$router->post('/account/orders/{orderNumber}/appeal-refund', [AccountController::class, 'appealRefund'], [
    AuthMiddleware::class,
    CsrfMiddleware::class,
]);
$router->post('/account/orders/appeal-refund', [AccountController::class, 'appealRefund'], [
    AuthMiddleware::class,
    CsrfMiddleware::class,
]);
$router->get('/account/orders/{orderNumber}/invoice', [AccountController::class, 'invoice'], [
    AuthMiddleware::class,
]);
$router->get('/account/orders/{orderNumber}/invoice-data', [AccountController::class, 'invoiceData'], [
    AuthMiddleware::class,
]);

// Customer Dashboard Order Tracking
$router->get('/account/track-order', [AccountController::class, 'trackOrder'], [
    AuthMiddleware::class,
]);

// Customer Coupons & Offers (PRD Section 14)
$router->get('/account/coupons', [AccountController::class, 'coupons'], [
    AuthMiddleware::class,
]);

// Customer Returns & Refunds (PRD Section 15 & Revamped 5-Tabs Workflow)
$router->get('/account/returns', [AccountController::class, 'returns'], [
    AuthMiddleware::class,
]);
$router->post('/account/returns/request', [AccountController::class, 'requestReturn'], [
    AuthMiddleware::class,
    CsrfMiddleware::class,
]);
$router->post('/account/returns/request-refund', [AccountController::class, 'requestRefund'], [
    AuthMiddleware::class,
    CsrfMiddleware::class,
]);
$router->get('/account/returns/{id}/proof', [AccountController::class, 'getCustomerRefundProof'], [
    AuthMiddleware::class,
]);
$router->post('/account/returns', [AccountController::class, 'storeReturn'], [
    AuthMiddleware::class,
    CsrfMiddleware::class,
]);
$router->get('/account/returns/{id}', [AccountController::class, 'returnDetails'], [
    AuthMiddleware::class,
]);

// Customer Warranty & Service (Removed per user directive - redirecting to /account)
$router->get('/account/warranty', function () {
    header('Location: ' . url('/account'), true, 301);
    exit;
});
$router->post('/account/warranty/service-request', function () {
    header('Location: ' . url('/account'), true, 301);
    exit;
});

// Customer Support Center (PRD Section 19)
$router->get('/account/support', [AccountController::class, 'support'], [
    AuthMiddleware::class,
]);
$router->post('/account/support/ticket', [AccountController::class, 'createTicket'], [
    AuthMiddleware::class,
    CsrfMiddleware::class,
]);
$router->get('/account/support/ticket/{id}', [AccountController::class, 'ticketDetails'], [
    AuthMiddleware::class,
]);
$router->post('/account/support/ticket/{id}/reply', [AccountController::class, 'replyTicket'], [
    AuthMiddleware::class,
    CsrfMiddleware::class,
]);

// Customer Unified Account Settings (PRD Section 20)
$router->get('/account/settings', [AccountController::class, 'settings'], [
    AuthMiddleware::class,
]);
$router->post('/account/settings/profile', [AccountController::class, 'updateProfile'], [
    AuthMiddleware::class,
    CsrfMiddleware::class,
]);
$router->post('/account/settings/password', [AccountController::class, 'changePassword'], [
    AuthMiddleware::class,
    CsrfMiddleware::class,
]);
$router->post('/account/settings/delete-account', [AccountController::class, 'deleteAccount'], [
    AuthMiddleware::class,
    CsrfMiddleware::class,
]);

// ----------------------------------------------------
// Admin Authentication & Console Routes (PRD Section 112 & 141)
// ----------------------------------------------------
$router->get('/admin', [AdminAuthController::class, 'index']);
$router->get('/admin/login', [AdminAuthController::class, 'showLogin']);
$router->post('/admin/login', [AdminAuthController::class, 'login'], [
    RateLimitMiddleware::class,
    CsrfMiddleware::class,
]);
$router->any('/admin/logout', [AdminAuthController::class, 'logout']);

// Protected Admin Console Routes (Phase 14 — Step 42)
$router->get('/admin/dashboard', [AdminDashboardController::class, 'index'], [
    AdminAuthMiddleware::class,
]);
$router->get('/admin/api/dashboard/revenue-chart', [AdminDashboardController::class, 'revenueChartApi'], [
    AdminAuthMiddleware::class,
]);
$router->get('/admin/api/dashboard/stats', [AdminDashboardController::class, 'statsApi'], [
    AdminAuthMiddleware::class,
]);

// ----------------------------------------------------
// Admin Categories Management (PRD Section 85)
// ----------------------------------------------------
$router->get('/admin/categories', [CategoryController::class, 'index'], [AdminAuthMiddleware::class]);
$router->get('/admin/categories/create', [CategoryController::class, 'create'], [AdminAuthMiddleware::class]);
$router->post('/admin/categories', [CategoryController::class, 'store'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/admin/categories/{id}/edit', [CategoryController::class, 'edit'], [AdminAuthMiddleware::class]);
$router->post('/admin/categories/{id}', [CategoryController::class, 'update'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/categories/{id}/delete', [CategoryController::class, 'delete'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/categories/{id}/toggle-status', [CategoryController::class, 'toggleStatus'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);

// ----------------------------------------------------
// Admin Brand Management (Storefront Brands Showcase)
// ----------------------------------------------------
$router->get('/admin/brands', [AdminBrandController::class, 'index'], [AdminAuthMiddleware::class]);
$router->post('/admin/brands', [AdminBrandController::class, 'store'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/brands/{id}', [AdminBrandController::class, 'update'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/brands/{id}/delete', [AdminBrandController::class, 'delete'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/brands/{id}/toggle-status', [AdminBrandController::class, 'toggleStatus'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/brands/toggle-status', [AdminBrandController::class, 'toggleStatus'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);

// ----------------------------------------------------
// Admin Product Management (PRD Section 83 & 84)
// ----------------------------------------------------
$router->get('/admin/products', [AdminProductController::class, 'index'], [AdminAuthMiddleware::class]);
$router->get('/admin/products/create', [AdminProductController::class, 'create'], [AdminAuthMiddleware::class]);
$router->post('/admin/products', [AdminProductController::class, 'store'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/admin/products/{id}/edit', [AdminProductController::class, 'edit'], [AdminAuthMiddleware::class]);
$router->post('/admin/products/{id}', [AdminProductController::class, 'update'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/products/{id}/delete', [AdminProductController::class, 'delete'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/products/{id}/toggle-status', [AdminProductController::class, 'toggleStatus'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/products/{id}/toggle-featured', [AdminProductController::class, 'toggleFeatured'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/admin/products/category-specs/{categoryId}', [AdminProductController::class, 'categorySpecs'], [AdminAuthMiddleware::class]);
$router->post('/admin/products/bulk-action', [AdminProductController::class, 'bulkAction'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);

// ----------------------------------------------------
// Admin Featured Products Management (Showcase)
// ----------------------------------------------------
$router->get('/admin/featured-products', [AdminFeaturedProductController::class, 'index'], [AdminAuthMiddleware::class]);
$router->post('/admin/featured-products/{id}/highlights', [AdminFeaturedProductController::class, 'updateHighlights'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/featured-products/{id}/toggle', [AdminFeaturedProductController::class, 'toggleFeatured'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);

// ----------------------------------------------------
// Admin Inventory Management (PRD Section 88 & 89)
// ----------------------------------------------------
$router->get('/admin/inventory', [InventoryController::class, 'index'], [AdminAuthMiddleware::class]);
$router->post('/admin/inventory/{id}/adjust', [InventoryController::class, 'adjust'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/inventory/{id}/threshold', [InventoryController::class, 'updateThreshold'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/admin/inventory/logs', [InventoryController::class, 'logs'], [AdminAuthMiddleware::class]);

// ----------------------------------------------------
// Admin Coupon Management (PRD Section 94)
// ----------------------------------------------------
$router->get('/admin/coupons', [AdminCouponController::class, 'index'], [AdminAuthMiddleware::class]);
$router->get('/admin/coupons/create', [AdminCouponController::class, 'create'], [AdminAuthMiddleware::class]);
$router->post('/admin/coupons', [AdminCouponController::class, 'store'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/admin/coupons/{id}/edit', [AdminCouponController::class, 'edit'], [AdminAuthMiddleware::class]);
$router->post('/admin/coupons/{id}', [AdminCouponController::class, 'update'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/coupons/{id}/delete', [AdminCouponController::class, 'delete'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/coupons/{id}/toggle-status', [AdminCouponController::class, 'toggleStatus'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);

// ----------------------------------------------------
// Admin Orders Management (PRD Section 90 & 91)
// ----------------------------------------------------
$router->get('/admin/orders', [AdminOrderController::class, 'index'], [AdminAuthMiddleware::class]);
$router->get('/admin/orders/{id}', [AdminOrderController::class, 'show'], [AdminAuthMiddleware::class]);
$router->get('/admin/orders/{id}/invoice-data', [AdminOrderController::class, 'invoiceData'], [AdminAuthMiddleware::class]);
$router->get('/admin/orders/{id}/invoice', [AdminOrderController::class, 'printInvoice'], [AdminAuthMiddleware::class]);
$router->post('/admin/orders/{id}/status', [AdminOrderController::class, 'updateStatus'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/orders/{id}/tracking', [AdminOrderController::class, 'updateTracking'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/orders/{id}/delete', [AdminOrderController::class, 'delete'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/orders/{id}/payment', [AdminOrderController::class, 'updatePayment'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/orders/{id}/notes', [AdminOrderController::class, 'updateNotes'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/orders/{id}/cancel', [AdminOrderController::class, 'cancel'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/orders/refund-proof', [AdminOrderController::class, 'saveRefundProof'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/orders/{id}/refund-proof', [AdminOrderController::class, 'saveRefundProof'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/admin/orders/{id}/refund-proof', [AdminOrderController::class, 'getRefundProof'], [AdminAuthMiddleware::class]);
$router->get('/admin/orders/{id}/return-reason', [AdminOrderController::class, 'getReturnReason'], [AdminAuthMiddleware::class]);

// ----------------------------------------------------
// Admin Customers Management (PRD Section 92)
// ----------------------------------------------------
$router->get('/admin/customers', [AdminCustomerController::class, 'index'], [AdminAuthMiddleware::class]);
$router->get('/admin/customers/{id}', [AdminCustomerController::class, 'show'], [AdminAuthMiddleware::class]);
$router->post('/admin/customers/{id}/status', [AdminCustomerController::class, 'updateStatus'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);

// ----------------------------------------------------
// Admin Reviews Moderation (PRD Section 93)
// ----------------------------------------------------
$router->get('/admin/reviews', [AdminReviewController::class, 'index'], [AdminAuthMiddleware::class]);
$router->post('/admin/reviews/bulk', [AdminReviewController::class, 'bulk'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/reviews/{id}/status', [AdminReviewController::class, 'updateStatus'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/reviews/{id}/approve', [AdminReviewController::class, 'approve'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/reviews/{id}/reject', [AdminReviewController::class, 'reject'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/reviews/{id}/delete', [AdminReviewController::class, 'delete'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);

// ----------------------------------------------------
// Admin Promotion Management (PRD Section 95 & 96)
// ----------------------------------------------------
$router->get('/admin/promotions', [AdminPromotionController::class, 'index'], [AdminAuthMiddleware::class]);
$router->get('/admin/promotions/create', [AdminPromotionController::class, 'create'], [AdminAuthMiddleware::class]);
$router->post('/admin/promotions', [AdminPromotionController::class, 'store'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/admin/promotions/{id}/edit', [AdminPromotionController::class, 'edit'], [AdminAuthMiddleware::class]);
$router->post('/admin/promotions/{id}', [AdminPromotionController::class, 'update'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/promotions/{id}/delete', [AdminPromotionController::class, 'delete'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/promotions/{id}/toggle-status', [AdminPromotionController::class, 'toggleStatus'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);


// ----------------------------------------------------
// Admin Banner Management (Step 37 - PRD Section 98)
// ----------------------------------------------------
$router->get('/admin/banners', [AdminBannerController::class, 'index'], [AdminAuthMiddleware::class]);
$router->get('/admin/banners/create', [AdminBannerController::class, 'create'], [AdminAuthMiddleware::class]);
$router->post('/admin/banners', [AdminBannerController::class, 'store'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/banners/save-slot', [AdminBannerController::class, 'saveSlot'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/banners/reorder', [AdminBannerController::class, 'reorder'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/admin/banners/{id}/edit', [AdminBannerController::class, 'edit'], [AdminAuthMiddleware::class]);
$router->post('/admin/banners/{id}', [AdminBannerController::class, 'update'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/banners/{id}/delete', [AdminBannerController::class, 'delete'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/banners/{id}/toggle-status', [AdminBannerController::class, 'toggleStatus'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);

// ----------------------------------------------------
// Admin Top Categories Management (Homepage Bestselling Categories)
// ----------------------------------------------------
$router->get('/admin/top-categories', [AdminTopCategoryController::class, 'index'], [AdminAuthMiddleware::class]);
$router->post('/admin/top-categories/save', [AdminTopCategoryController::class, 'save'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/top-categories/save-slot', [AdminTopCategoryController::class, 'saveSlot'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/top-categories/toggle-status', [AdminTopCategoryController::class, 'toggleStatus'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/admin/top-categories/live-slots', [AdminTopCategoryController::class, 'getLiveSlots'], [AdminAuthMiddleware::class]);

// ----------------------------------------------------
// Admin Live Store Locations Management
// ----------------------------------------------------
$router->get('/admin/live-stores', [AdminLiveStoreController::class, 'index'], [AdminAuthMiddleware::class]);
$router->get('/admin/live-stores/create', [AdminLiveStoreController::class, 'create'], [AdminAuthMiddleware::class]);
$router->post('/admin/live-stores', [AdminLiveStoreController::class, 'store'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/admin/live-stores/{id}/edit', [AdminLiveStoreController::class, 'edit'], [AdminAuthMiddleware::class]);
$router->post('/admin/live-stores/{id}', [AdminLiveStoreController::class, 'update'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/live-stores/{id}/delete', [AdminLiveStoreController::class, 'delete'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/live-stores/{id}/toggle-status', [AdminLiveStoreController::class, 'toggleStatus'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);

// ----------------------------------------------------
// Admin Notifications Management (Dedicated Center)
// ----------------------------------------------------
$router->get('/admin/notifications/recent', [AdminNotificationController::class, 'recent'], [AdminAuthMiddleware::class]);
$router->get('/admin/notifications', [AdminNotificationController::class, 'index'], [AdminAuthMiddleware::class]);
$router->post('/admin/notifications/mark-all-read', [AdminNotificationController::class, 'markAllAsRead'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/notifications/mark-tab-read', [AdminNotificationController::class, 'markTabAsRead'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/notifications/send', [AdminNotificationController::class, 'send'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/notifications/{id}/read', [AdminNotificationController::class, 'markAsRead'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/notifications/read', [AdminNotificationController::class, 'markAsRead'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/notifications/delete-all', [AdminNotificationController::class, 'deleteAll'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/notifications/delete-tab', [AdminNotificationController::class, 'deleteTab'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/notifications/{id}/delete', [AdminNotificationController::class, 'delete'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/notifications/delete', [AdminNotificationController::class, 'delete'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);

// ----------------------------------------------------
// Admin Asked Questions Moderation
// ----------------------------------------------------
$router->get('/admin/questions', [AdminQuestionController::class, 'index'], [AdminAuthMiddleware::class]);
$router->post('/admin/questions/{id}/answer', [AdminQuestionController::class, 'answer'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/questions/{id}/delete', [AdminQuestionController::class, 'delete'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);

// ----------------------------------------------------
// Admin SMTP & Email Engine (Step 38 - PRD Section 103)
// ----------------------------------------------------
$router->get('/admin/email-logs', [AdminEmailLogController::class, 'index'], [AdminAuthMiddleware::class]);
$router->get('/admin/email-engine', [AdminEmailLogController::class, 'index'], [AdminAuthMiddleware::class]);
$router->post('/admin/email-logs/test', [AdminEmailLogController::class, 'sendTest'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/email-engine/test', [AdminEmailLogController::class, 'sendTest'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/email-engine/smtp', [AdminEmailLogController::class, 'saveSmtp'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/admin/email-engine/preview', [AdminEmailLogController::class, 'previewTemplate'], [AdminAuthMiddleware::class]);

// ----------------------------------------------------
// Admin Analytics & Reports (Phase 14 — Step 43 & PRD Section 76, 100, 151)
// ----------------------------------------------------
$router->get('/admin/analytics', [AdminReportController::class, 'analytics'], [AdminAuthMiddleware::class]);
$router->get('/admin/reports', [AdminReportController::class, 'index'], [AdminAuthMiddleware::class]);
$router->get('/admin/reports/export', [AdminReportController::class, 'export'], [AdminAuthMiddleware::class]);

// ----------------------------------------------------
// Admin Settings System (Phase 15 — Step 44 & PRD Section 101, 151)
// ----------------------------------------------------
$router->get('/admin/settings', [AdminSettingController::class, 'index'], [AdminAuthMiddleware::class]);
$router->post('/admin/settings', [AdminSettingController::class, 'update'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/settings/toggle-social', [AdminSettingController::class, 'toggleSocial'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/admin/settings/preview-email-template', [AdminSettingController::class, 'previewEmailTemplate'], [AdminAuthMiddleware::class]);
$router->post('/admin/settings/test-email', [AdminSettingController::class, 'testEmail'], [AdminAuthMiddleware::class, CsrfMiddleware::class]);


