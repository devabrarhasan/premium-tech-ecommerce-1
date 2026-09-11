<?php

declare(strict_types=1);

/**
 * Step 15 Verification: Premium Storefront Homepage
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

use App\Controllers\HomeController;
use App\Core\Request;
use App\Core\Response;

echo "======================================================\n";
echo " STEP 15: PREMIUM STOREFRONT HOMEPAGE TEST SUITE      \n";
echo "======================================================\n\n";

function makeTestRequest(string $method, string $uri, array $body = [], array $headers = []): Request {
    $server = [
        'REQUEST_METHOD' => $method,
        'REQUEST_URI' => $uri,
        'REMOTE_ADDR' => '127.0.0.1',
    ];
    foreach ($headers as $k => $v) {
        $server['HTTP_' . strtoupper(str_replace('-', '_', $k))] = $v;
    }
    return new Request([], $body, [], $server);
}

$passed = 0;
$total = 0;

function assertCondition(bool $condition, string $testName): void {
    global $passed, $total;
    $total++;
    if ($condition) {
        echo "  [PASS] {$testName}\n";
        $passed++;
    } else {
        echo "  [FAIL] {$testName}\n";
    }
}

// ----------------------------------------------------
// Test 1: Storefront Home Route Dispatch & HTTP 200
// ----------------------------------------------------
echo "Test 1: Storefront Home Route Dispatch & HTTP 200\n";
$homeRequest = makeTestRequest('GET', '/');
$homeResponse = $router->dispatch($homeRequest);

assertCondition($homeResponse instanceof Response, "Router dispatches GET / returning Response instance");
assertCondition($homeResponse->getStatusCode() === 200, "GET / responds with HTTP 200 OK");
$html = $homeResponse->getContent();
assertCondition(!empty($html), "Homepage HTML content is non-empty");

// ----------------------------------------------------
// Test 2: Core Header & Announcement Bar Rendering
// ----------------------------------------------------
echo "\nTest 2: Header & Announcement Bar\n";
assertCondition(str_contains($html, 'EXPRESS TECH DELIVERY'), "Announcement bar renders with delivery highlight");
assertCondition(str_contains($html, 'TechStore') || str_contains($html, config('app.name', 'TechStore')), "Storefront brand title is rendered in header");
assertCondition(str_contains($html, 'Search MacBook, RTX 4090, iPhone...'), "Search input exists in header with placeholder");
assertCondition(str_contains($html, 'href="/cart"'), "Cart navigation link is present");
assertCondition(str_contains($html, 'href="/wishlist"'), "Wishlist navigation link is present");

// ----------------------------------------------------
// Test 3: Hero Section & Flagship Device Showcase
// ----------------------------------------------------
echo "\nTest 3: Hero Section & Flagship Showcase\n";
assertCondition(str_contains($html, 'id="hero"'), "Hero section with id='hero' exists");
assertCondition(str_contains($html, 'Extreme Performance.') && str_contains($html, 'Precision Engineered.'), "Hero headline is prominently displayed");
assertCondition(str_contains($html, 'Shop Flagship Rig'), "Hero primary CTA button exists");
assertCondition(str_contains($html, 'Explore Best Sellers'), "Hero secondary CTA button exists");
assertCondition(str_contains($html, 'Official Brand Warranty') && str_contains($html, 'Same-Day Dhaka Delivery'), "Hero micro-trust bar renders guarantee points");
assertCondition(str_contains($html, 'hero-specs-grid') || str_contains($html, 'hero-spec-pill'), "Hero showcases interactive device specifications grid");

// ----------------------------------------------------
// Test 4: Technology Categories Grid
// ----------------------------------------------------
echo "\nTest 4: Technology Categories Grid\n";
assertCondition(str_contains($html, 'id="categories"'), "Categories section with id='categories' exists");
assertCondition(str_contains($html, 'Engineered Across Every Workflow'), "Categories heading is present");
assertCondition(str_contains($html, 'Laptops &amp; MacBooks') || str_contains($html, 'Laptops & MacBooks'), "Laptops category is rendered");
assertCondition(str_contains($html, 'Smartphones &amp; Tablets') || str_contains($html, 'Smartphones & Tablets'), "Smartphones category is rendered");
assertCondition(str_contains($html, 'Studio Acoustics'), "Studio Acoustics category is rendered");
assertCondition(str_contains($html, 'Displays &amp; Monitors') || str_contains($html, 'Displays & Monitors'), "Displays category is rendered");
assertCondition(str_contains($html, 'category-card'), "Category cards use .category-card class");

// ----------------------------------------------------
// Test 5: Featured Products & Reusable Product Cards
// ----------------------------------------------------
echo "\nTest 5: Featured Products & Reusable Product Cards\n";
assertCondition(str_contains($html, 'id="featured"'), "Featured products section with id='featured' exists");
assertCondition(str_contains($html, 'Hand-Picked High-Performance Tech'), "Featured products section header is present");
assertCondition(str_contains($html, 'product-card'), "Featured section utilizes reusable .product-card micro-components");
assertCondition(str_contains($html, 'MacBook Pro') || str_contains($html, 'Zephyrus') || str_contains($html, 'WH-1000XM5'), "Flagship products are rendered within the grid");
assertCondition(str_contains($html, 'product-floating-actions'), "Product cards include interactive floating quick action buttons");

// ----------------------------------------------------
// Test 6: High-Contrast Promotional Banner
// ----------------------------------------------------
echo "\nTest 6: High-Contrast Promotional Banner\n";
assertCondition(str_contains($html, 'id="promotion"'), "Promotional banner section with id='promotion' exists");
assertCondition(str_contains($html, 'promo-banner'), "Promotional banner uses .promo-banner glassmorphism class");
assertCondition(str_contains($html, 'TECHPRO20'), "Exclusive coupon code TECHPRO20 is displayed");
assertCondition(str_contains($html, 'Claim Exclusive Deal'), "Promo banner includes clear action button");

// ----------------------------------------------------
// Test 7: Best Sellers Section
// ----------------------------------------------------
echo "\nTest 7: Best Sellers Section\n";
assertCondition(str_contains($html, 'id="bestsellers"'), "Best sellers section with id='bestsellers' exists");
assertCondition(str_contains($html, 'Best Sellers in Bangladesh'), "Best sellers section title is present");
assertCondition(substr_count($html, 'class="product-card"') >= 2, "Multiple product cards rendered across homepage grids");

// ----------------------------------------------------
// Test 8: Why Choose Us / Value Proposition
// ----------------------------------------------------
echo "\nTest 8: Why Choose Us Value Proposition\n";
assertCondition(str_contains($html, 'id="why-us"'), "Why choose us section with id='why-us' exists");
assertCondition(str_contains($html, '100% Official Warranty'), "Value 1: Official warranty card is present");
assertCondition(str_contains($html, 'Rapid Same-Day Delivery'), "Value 2: Rapid delivery card is present");
assertCondition(str_contains($html, 'ZiniPay Escrow Checkout'), "Value 3: ZiniPay escrow checkout card is present");
assertCondition(str_contains($html, 'Dedicated Tech Support'), "Value 4: Dedicated support card is present");

// ----------------------------------------------------
// Test 9: Trust Section & Social Proof Metrics
// ----------------------------------------------------
echo "\nTest 9: Trust Metrics & Authorized Brand Partners\n";
assertCondition(str_contains($html, 'id="trust"'), "Trust section with id='trust' exists");
assertCondition(str_contains($html, '15,000+'), "Stat metric: 15,000+ orders fulfilled is present");
assertCondition(str_contains($html, '4.95 / 5'), "Stat metric: 4.95 rating is present");
assertCondition(str_contains($html, '30 Days'), "Stat metric: 30-day guarantee is present");
assertCondition(str_contains($html, 'brand-ticker'), "Brand ticker container is present");
assertCondition(str_contains($html, 'APPLE') && str_contains($html, 'ASUS ROG') && str_contains($html, 'SONY AUDIO'), "Official brand partners are listed");

// ----------------------------------------------------
// Test 10: Verified Customer Reviews Section
// ----------------------------------------------------
echo "\nTest 10: Verified Customer Reviews Section\n";
assertCondition(str_contains($html, 'id="reviews"'), "Reviews section with id='reviews' exists");
assertCondition(str_contains($html, 'What Flagship Owners Say'), "Reviews section headline is present");
assertCondition(str_contains($html, 'review-card'), "Customer review cards use .review-card class");
assertCondition(str_contains($html, 'Verified Buyer'), "Reviews feature verified purchase badges");
assertCondition(str_contains($html, '★★★★★'), "5-star rating display is rendered for reviews");

// ----------------------------------------------------
// Test 11: Newsletter Subscription Component & API
// ----------------------------------------------------
echo "\nTest 11: Newsletter Subscription Component & API\n";
assertCondition(str_contains($html, 'id="newsletter"'), "Newsletter section with id='newsletter' exists");
assertCondition(str_contains($html, 'action="/newsletter/subscribe"'), "Newsletter form targets /newsletter/subscribe");
assertCondition(str_contains($html, 'Get ৳5,000 Coupon'), "Newsletter submit button has incentive text");

// Test Newsletter AJAX valid subscription
$subEmail = 'testuser_' . bin2hex(random_bytes(4)) . '@example.com';
$subRequest = makeTestRequest('POST', '/newsletter/subscribe', ['email' => $subEmail], [
    'Accept' => 'application/json',
    'X-Requested-With' => 'XMLHttpRequest',
]);
$controller = new HomeController();
$subResponse = $controller->subscribeNewsletter($subRequest);

assertCondition($subResponse->getStatusCode() === 200, "Valid newsletter subscription returns HTTP 200");
$subData = json_decode($subResponse->getContent(), true);
assertCondition(isset($subData['success']) && $subData['success'] === true, "Newsletter API returns success = true for valid email");
assertCondition(str_contains($subData['message'], 'Welcome'), "Newsletter API returns friendly welcome message");

// Test Newsletter invalid email validation
$invalidSubRequest = makeTestRequest('POST', '/newsletter/subscribe', ['email' => 'invalid-email-string'], [
    'Accept' => 'application/json',
]);
$invalidResponse = $controller->subscribeNewsletter($invalidSubRequest);
assertCondition($invalidResponse->getStatusCode() === 422, "Invalid email returns HTTP 422 Unprocessable Entity");

// ----------------------------------------------------
// Test 12: CSS & Visual Assets Verification
// ----------------------------------------------------
echo "\nTest 12: CSS Stylesheet & Responsive Breakpoints\n";
$css = file_get_contents(ROOT_PATH . '/public/assets/css/main.css');
assertCondition(str_contains($css, '.hero-section'), "CSS contains .hero-section styles");
assertCondition(str_contains($css, '.category-grid'), "CSS contains .category-grid styles");
assertCondition(str_contains($css, '.promo-banner'), "CSS contains .promo-banner styles");
assertCondition(str_contains($css, '.values-grid'), "CSS contains .values-grid styles");
assertCondition(str_contains($css, '.stats-grid'), "CSS contains .stats-grid styles");
assertCondition(str_contains($css, '.reviews-grid'), "CSS contains .reviews-grid styles");
assertCondition(str_contains($css, '@media (max-width: 1024px)'), "CSS contains tablet responsive breakpoints");
assertCondition(str_contains($css, '@media (max-width: 768px)'), "CSS contains mobile responsive breakpoints");

// ----------------------------------------------------
// Summary
// ----------------------------------------------------
echo "\n======================================================\n";
echo " STEP 15 TEST RESULTS: {$passed} / {$total} PASSED\n";
echo "======================================================\n";

if ($passed === $total) {
    echo " [SUCCESS] Phase 05 — Step 15 (Homepage) fully verified!\n\n";
    exit(0);
} else {
    echo " [FAILURE] Some tests failed. Please review output above.\n\n";
    exit(1);
}
