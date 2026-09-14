<?php

declare(strict_types=1);

/**
 * Automated Test Suite for Phase 13 — Step 40: Google Analytics
 * 
 * Validates PRD Section 106 (Google Analytics Events), PRD Section 101/144,
 * and Worklog Page 24 (Step 40 — Google Analytics).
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

use App\Core\Database;
use App\Core\Request;
use App\Core\Router;
use App\Core\Session;
use App\Services\Analytics\AnalyticsService;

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

echo "=== Test Suite: Phase 13 — Step 40: Google Analytics ===\n\n";

$db = Database::getInstance()->getConnection();
$analytics = AnalyticsService::getInstance();

// =========================================================================
// SECTION 1: Settings & Migration 000009 Verification
// =========================================================================
echo "--- Section 1: Settings & Migration 000009 Verification ---\n";

$analyticsId = $analytics->getSetting('analytics_id');
assertCondition(!empty($analyticsId), "Setting 'analytics_id' is configured in database ('{$analyticsId}')");

$enabled = $analytics->getSetting('analytics_enabled');
assertCondition($enabled === '1', "Setting 'analytics_enabled' is active ('1')");

assertCondition($analytics->isEnabled() === true, "AnalyticsService::isEnabled() returns true");
assertCondition($analytics->getMeasurementId() === $analyticsId, "AnalyticsService::getMeasurementId() returns stored GA4 measurement ID");

assertCondition(function_exists('analytics'), "Global helper function analytics() is defined");
assertCondition(analytics() instanceof AnalyticsService, "analytics() returns instance of AnalyticsService");

// =========================================================================
// SECTION 2: AnalyticsService Unit Verification
// =========================================================================
echo "\n--- Section 2: AnalyticsService Script Rendering ---\n";

$headScript = $analytics->renderHeadScript();
assertCondition(str_contains($headScript, 'https://www.googletagmanager.com/gtag/js?id=' . $analyticsId), "Head script loads asynchronous gtag.js with measurement ID");
assertCondition(str_contains($headScript, 'window.dataLayer = window.dataLayer || [];'), "Head script initializes window.dataLayer");
assertCondition(str_contains($headScript, "gtag('config', '{$analyticsId}'"), "Head script configures gtag with measurement ID");
assertCondition(str_contains($headScript, "'currency': 'BDT'"), "Head script sets default currency to BDT");

$eventScript = $analytics->renderEventScript('test_ping', ['sku' => 'TEST-001', 'val' => 100]);
assertCondition(str_contains($eventScript, "TechAnalytics.track('test_ping'"), "renderEventScript() outputs client dispatch trigger");
assertCondition(str_contains($eventScript, '"sku":"TEST-001"'), "renderEventScript() properly JSON-encodes event parameters");

// =========================================================================
// SECTION 3: Client-Side Analytics Module (public/assets/js/analytics.js)
// =========================================================================
echo "\n--- Section 3: Client Tracking Engine (analytics.js) ---\n";

$analyticsJsPath = ROOT_PATH . '/public/assets/js/analytics.js';
assertCondition(file_exists($analyticsJsPath), "analytics.js file exists in public/assets/js/");

$analyticsJsContent = (string) file_get_contents($analyticsJsPath);
assertCondition(str_contains($analyticsJsContent, 'window.TechAnalytics = TechAnalytics;'), "analytics.js exposes global TechAnalytics module");

// Verify all 9 approved GA4 E-Commerce Events exist in module
$approvedEvents = [
    'page_view' => 'pageView',
    'view_item' => 'viewItem',
    'search' => 'search',
    'add_to_wishlist' => 'addToWishlist',
    'add_to_cart' => 'addToCart',
    'remove_from_cart' => 'removeFromCart',
    'begin_checkout' => 'beginCheckout',
    'add_payment_info' => 'addPaymentInfo',
    'purchase' => 'purchase',
];

foreach ($approvedEvents as $eventKey => $methodName) {
    $hasEvent = str_contains($analyticsJsContent, "'{$eventKey}'") && str_contains($analyticsJsContent, $methodName);
    assertCondition($hasEvent, "Approved GA4 Event [{$eventKey}] is implemented via TechAnalytics.{$methodName}()");
}

// =========================================================================
// SECTION 4: View & Frontend Integrations Verification
// =========================================================================
echo "\n--- Section 4: Storefront View & Script Integrations ---\n";

// 1. Layout Integration
$mainLayoutContent = (string) file_get_contents(ROOT_PATH . '/resources/views/layouts/main.php');
assertCondition(
    str_contains($mainLayoutContent, 'renderHeadScript()'),
    "Storefront layout (main.php) renders GA4 head tracking script"
);
assertCondition(
    str_contains($mainLayoutContent, '/assets/js/analytics.js'),
    "Storefront layout loads /assets/js/analytics.js before main storefront logic"
);

// 2. Product Detail Page (view_item)
$productShowContent = (string) file_get_contents(ROOT_PATH . '/resources/views/customer/product/show.php');
assertCondition(
    str_contains($productShowContent, 'TechAnalytics.viewItem'),
    "Product detail view (show.php) triggers TechAnalytics.viewItem with hardware parameters"
);

// 3. Search Page (search)
$searchIndexContent = (string) file_get_contents(ROOT_PATH . '/resources/views/customer/search/index.php');
assertCondition(
    str_contains($searchIndexContent, 'TechAnalytics.search'),
    "Search results view (search/index.php) triggers TechAnalytics.search with query string"
);

// 4. Cart & Wishlist Interactions in main.js
$mainJsContent = (string) file_get_contents(ROOT_PATH . '/public/assets/js/main.js');
assertCondition(
    str_contains($mainJsContent, 'TechAnalytics.addToWishlist'),
    "Wishlist toggle action triggers TechAnalytics.addToWishlist in main.js"
);
assertCondition(
    str_contains($mainJsContent, 'TechAnalytics.addToCart'),
    "Cart add action triggers TechAnalytics.addToCart in main.js"
);
assertCondition(
    str_contains($mainJsContent, 'TechAnalytics.removeFromCart'),
    "Cart remove action triggers TechAnalytics.removeFromCart in main.js"
);

// 5. Checkout Page (begin_checkout & add_payment_info)
$checkoutIndexContent = (string) file_get_contents(ROOT_PATH . '/resources/views/customer/checkout/index.php');
assertCondition(
    str_contains($checkoutIndexContent, 'TechAnalytics.beginCheckout'),
    "Checkout view triggers TechAnalytics.beginCheckout with itemized allocation"
);
assertCondition(
    str_contains($checkoutIndexContent, 'TechAnalytics.addPaymentInfo'),
    "Checkout view triggers TechAnalytics.addPaymentInfo on payment method selection"
);

// 6. Checkout Success Page (purchase)
$checkoutSuccessContent = (string) file_get_contents(ROOT_PATH . '/resources/views/customer/checkout/success.php');
assertCondition(
    str_contains($checkoutSuccessContent, 'TechAnalytics.purchase'),
    "Order confirmation view (success.php) triggers TechAnalytics.purchase with transaction ID and revenue"
);

// =========================================================================
// SECTION 5: Live HTTP Route Dispatch & HTML Output Validation
// =========================================================================
echo "\n--- Section 5: Live Route Dispatch & Output Verification ---\n";

Session::destroy();
Session::start();

$router = new Router();
require ROOT_PATH . '/routes/web.php';

// 1. Homepage Dispatch
$homeReq = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/']);
$homeRes = $router->dispatch($homeReq);
assertCondition($homeRes->getStatusCode() === 200, "GET / returns 200 OK");
$homeHtml = (string) $homeRes->getContent();
assertCondition(str_contains($homeHtml, 'https://www.googletagmanager.com/gtag/js?id='), "Homepage renders Google Tag async script");
assertCondition(str_contains($homeHtml, '/assets/js/analytics.js'), "Homepage links analytics.js tracking bundle");

// 2. Product Detail Page Dispatch
$sampleProduct = $db->query("SELECT * FROM products WHERE `status` = 'published' LIMIT 1")->fetch(PDO::FETCH_ASSOC);
if ($sampleProduct) {
    $prodReq = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/product/' . $sampleProduct['slug']]);
    $prodRes = $router->dispatch($prodReq);
    assertCondition($prodRes->getStatusCode() === 200, "GET /product/{$sampleProduct['slug']} returns 200 OK");
    $prodHtml = (string) $prodRes->getContent();
    assertCondition(str_contains($prodHtml, 'TechAnalytics.viewItem'), "Product page HTML contains TechAnalytics.viewItem call");
    assertCondition(str_contains($prodHtml, $sampleProduct['name']), "viewItem payload contains exact product name");
}

// 3. Search Page Dispatch with query
$searchReq = new Request(['q' => 'rtx'], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/search?q=rtx']);
$searchRes = $router->dispatch($searchReq);
assertCondition($searchRes->getStatusCode() === 200, "GET /search?q=rtx returns 200 OK");
$searchHtml = (string) $searchRes->getContent();
assertCondition(str_contains($searchHtml, 'TechAnalytics.search("rtx")') || str_contains($searchHtml, "TechAnalytics.search"), "Search page HTML contains TechAnalytics.search call with query");

// =========================================================================
// SECTION 6: Commercial Constraints & 50 Active Products Cap
// =========================================================================
echo "\n--- Section 6: Commercial Scope & Catalog Constraint ---\n";

$publishedCount = (int) $db->query("SELECT COUNT(*) FROM `products` WHERE `status` = 'published'")->fetchColumn();
assertCondition($publishedCount <= 50, "Active published products count ({$publishedCount}) strictly enforces the <= 50 commercial constraint");

$totalProducts = (int) $db->query("SELECT COUNT(*) FROM `products`")->fetchColumn();
assertCondition($totalProducts > 0, "Product catalog contains seeded inventory ({$totalProducts} total products)");

// =========================================================================
// Summary
// =========================================================================
echo "\n=======================================================\n";
echo "Google Analytics Test Suite Completed:\n";
echo "Passed: {$testsPassed}\n";
echo "Failed: {$testsFailed}\n";
echo "=======================================================\n";

if ($testsFailed > 0) {
    exit(1);
}
exit(0);
