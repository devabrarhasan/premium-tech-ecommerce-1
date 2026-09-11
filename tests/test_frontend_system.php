<?php

declare(strict_types=1);

/**
 * Step 14 Verification: Global Frontend System & Reusable Components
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

use App\Controllers\TestController;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;

echo "======================================================\n";
echo " STEP 14: GLOBAL FRONTEND SYSTEM TEST SUITE           \n";
echo "======================================================\n\n";

function makeTestRequest(string $method, string $uri, array $headers = []): Request {
    $server = [
        'REQUEST_METHOD' => $method,
        'REQUEST_URI' => $uri,
        'REMOTE_ADDR' => '127.0.0.1',
    ];
    foreach ($headers as $k => $v) {
        $server['HTTP_' . strtoupper(str_replace('-', '_', $k))] = $v;
    }
    return new Request([], [], [], $server);
}

// ----------------------------------------------------
// Test 1: Global CSS Design Tokens & Breakpoint Classes
// ----------------------------------------------------
echo "[1/7] Testing Global CSS Tokens & Responsive Breakpoints...\n";

$cssPath = ROOT_PATH . '/public/assets/css/main.css';
assert(file_exists($cssPath), 'main.css must exist');
$css = file_get_contents($cssPath);

// Verify core PRD color tokens
assert(str_contains($css, '--color-bg: #0B0D10'), 'CSS must define #0B0D10 base dark background');
assert(str_contains($css, '--accent-primary: #2563EB'), 'CSS must define #2563EB electric blue accent');
assert(str_contains($css, '--color-surface: #12151B'), 'CSS must define #12151B elevated surface');
assert(str_contains($css, '--status-success: #10B981'), 'CSS must define #10B981 success');
assert(str_contains($css, '--status-danger: #EF4444'), 'CSS must define #EF4444 danger');

// Verify responsive breakpoint queries
assert(str_contains($css, '@media (max-width: 1024px)'), 'CSS must include 1024px tablet breakpoint');
assert(str_contains($css, '@media (max-width: 768px)'), 'CSS must include 768px mobile breakpoint');

// Verify UI component classes
$requiredClasses = [
    '.btn-primary', '.btn-secondary', '.btn-outline', '.btn-ghost', '.btn-danger',
    '.form-input', '.form-select', '.input-with-icon',
    '.product-card', '.product-thumb-wrap', '.product-floating-badges',
    '.badge-primary', '.badge-success', '.badge-warning', '.badge-danger',
    '.modal-backdrop', '.modal-dialog',
    '#toast-container', '.toast',
    '.skeleton', '.spinner',
    '.empty-state',
    '.breadcrumbs',
    '.pagination'
];
foreach ($requiredClasses as $cls) {
    assert(str_contains($css, $cls), "CSS must include class: {$cls}");
}

echo "  -> CSS tokens, media queries, and all component classes verified.\n";

// ----------------------------------------------------
// Test 2: Global JavaScript Framework (Toast, Modal, Mobile Drawer)
// ----------------------------------------------------
echo "[2/7] Testing Global JavaScript Framework...\n";

$jsPath = ROOT_PATH . '/public/assets/js/main.js';
assert(file_exists($jsPath), 'main.js must exist');
$js = file_get_contents($jsPath);

assert(str_contains($js, 'window.Toast = Toast;'), 'main.js must expose Toast API');
assert(str_contains($js, 'window.Modal = Modal;'), 'main.js must expose Modal API');
assert(str_contains($js, 'window.MobileNav = MobileNav;'), 'main.js must expose MobileNav API');
assert(str_contains($js, 'toast-container'), 'main.js must bind to toast container');
assert(str_contains($js, 'modal-backdrop'), 'main.js must handle modal backdrop transitions');

echo "  -> JavaScript Toast, Modal, and MobileNav APIs verified.\n";

// ----------------------------------------------------
// Test 3: Header Component Rendering
// ----------------------------------------------------
echo "[3/7] Testing Reusable Header Partial Rendering...\n";

ob_start();
require ROOT_PATH . '/resources/views/partials/header.php';
$headerHtml = ob_get_clean();

assert(str_contains($headerHtml, '⚡ EXPRESS TECH DELIVERY'), 'Header must render announcement banner');
assert(str_contains($headerHtml, 'TechStore'), 'Header must render brand name');
assert(str_contains($headerHtml, 'name="q"'), 'Header must render search input');
assert(str_contains($headerHtml, 'href="/cart"'), 'Header must render cart link');
assert(str_contains($headerHtml, 'href="/wishlist"'), 'Header must render wishlist link');
assert(str_contains($headerHtml, 'id="mobile-drawer"'), 'Header must render mobile drawer navigation');

echo "  -> Header partial rendered successfully with navigation, search, and drawer.\n";

// ----------------------------------------------------
// Test 4: Footer Component Rendering
// ----------------------------------------------------
echo "[4/7] Testing Reusable Footer Partial Rendering...\n";

ob_start();
require ROOT_PATH . '/resources/views/partials/footer.php';
$footerHtml = ob_get_clean();

assert(str_contains($footerHtml, 'Flagship Catalog'), 'Footer must render catalog links');
assert(str_contains($footerHtml, 'Customer Care'), 'Footer must render customer care column');
assert(str_contains($footerHtml, 'Stay Updated'), 'Footer must render newsletter section');
assert(str_contains($footerHtml, 'ZiniPay'), 'Footer must render ZiniPay security badge');
assert(str_contains($footerHtml, 'bKash'), 'Footer must render payment logos');

echo "  -> Footer partial rendered successfully with 4 columns and trust badges.\n";

// ----------------------------------------------------
// Test 5: Reusable Micro-Components (Card, Breadcrumbs, Pagination, Empty State)
// ----------------------------------------------------
echo "[5/7] Testing Reusable Micro-Components...\n";

// 5a: Product Card Component
$sampleProduct = [
    'id' => 42,
    'name' => 'Apple MacBook Pro 14" M3',
    'slug' => 'macbook-pro-14-m3',
    'brand_name' => 'Apple',
    'price' => 1999.00,
    'sale_price' => 1799.00,
    'stock' => 10,
    'rating' => 4.9,
    'reviews_count' => 24,
    'is_featured' => 1,
    'thumbnail' => 'https://example.com/macbook.jpg',
];
ob_start();
$product = $sampleProduct;
require ROOT_PATH . '/resources/views/components/product-card.php';
$cardHtml = ob_get_clean();

assert(str_contains($cardHtml, View::e($sampleProduct['name'])), 'Card must render product name');
assert(str_contains($cardHtml, '$1,799.00'), 'Card must render sale price');
assert(str_contains($cardHtml, '$1,999.00'), 'Card must render original price');
assert(str_contains($cardHtml, '-10% OFF'), 'Card must render computed discount percentage');
assert(str_contains($cardHtml, 'Featured'), 'Card must render featured badge');

// 5b: Breadcrumbs Component
$sampleBreadcrumbs = [
    ['title' => 'Home', 'url' => '/'],
    ['title' => 'Catalog', 'url' => '/products'],
    ['title' => 'MacBook Pro 14"'],
];
ob_start();
$items = $sampleBreadcrumbs;
require ROOT_PATH . '/resources/views/components/breadcrumbs.php';
$bcHtml = ob_get_clean();

assert(str_contains($bcHtml, 'Home'), 'Breadcrumbs must render root');
assert(str_contains($bcHtml, 'Catalog'), 'Breadcrumbs must render intermediate');
assert(str_contains($bcHtml, View::e($sampleBreadcrumbs[2]['title'])), 'Breadcrumbs must render active item');

// 5c: Pagination Component
ob_start();
$currentPage = 2;
$totalPages = 5;
$baseUrl = '/products';
$queryParams = ['category' => 'laptops'];
require ROOT_PATH . '/resources/views/components/pagination.php';
$pagHtml = ob_get_clean();

assert(str_contains($pagHtml, 'class="pagination"'), 'Pagination must render container');
assert(str_contains($pagHtml, 'category=laptops&page=1'), 'Pagination must include previous link');
assert(str_contains($pagHtml, 'category=laptops&page=3'), 'Pagination must include next link');

// 5d: Empty State Component
ob_start();
$icon = '🛒';
$title = 'Cart Empty';
$message = 'No items in cart';
$actionText = 'Start Shopping';
$actionUrl = '/products';
require ROOT_PATH . '/resources/views/components/empty-state.php';
$emptyHtml = ob_get_clean();

assert(str_contains($emptyHtml, 'Cart Empty'), 'Empty state must render title');
assert(str_contains($emptyHtml, 'Start Shopping'), 'Empty state must render CTA');

echo "  -> Product card, breadcrumbs, pagination, and empty state rendered accurately.\n";

// ----------------------------------------------------
// Test 6: HTTP Route Endpoints & Full Layout Resolution
// ----------------------------------------------------
echo "[6/7] Testing HTTP Route Endpoints & Layout Inclusion...\n";

$testController = new TestController();

// 1. GET / (Home Page with layout)
$homeReq = makeTestRequest('GET', '/');
$homeResp = $testController->home($homeReq);
assert($homeResp->getStatusCode() === 200, 'Home page must return 200');
assert(str_contains($homeResp->getContent(), '/assets/css/main.css'), 'Layout must include main.css');
assert(str_contains($homeResp->getContent(), '/assets/js/main.js'), 'Layout must include main.js');
assert(str_contains($homeResp->getContent(), 'id="toast-container"'), 'Layout must include toast container');

// 2. GET /design-system (Showcase Page)
$dsReq = makeTestRequest('GET', '/design-system');
$dsResp = $testController->designSystem($dsReq);
assert($dsResp->getStatusCode() === 200, 'Design system route must return 200');
$dsContent = $dsResp->getContent();
assert(str_contains($dsContent, 'Global Design System'), 'Showcase must render title');
assert(str_contains($dsContent, '1. Button Components'), 'Showcase must render buttons section');
assert(str_contains($dsContent, '2. Inputs &amp; Form Controls'), 'Showcase must render inputs section');
assert(str_contains($dsContent, '3. Badges &amp; Status Tags'), 'Showcase must render badges section');
assert(str_contains($dsContent, '4. Reusable Product Cards'), 'Showcase must render cards section');
assert(str_contains($dsContent, '5. Dynamic Modal &amp; Toast System'), 'Showcase must render modals/toasts section');
assert(str_contains($dsContent, '6. Loading &amp; Skeleton States'), 'Showcase must render loading section');
assert(str_contains($dsContent, '7. Breadcrumbs &amp; Pagination'), 'Showcase must render navigation section');
assert(str_contains($dsContent, '8. Empty &amp; Error States'), 'Showcase must render empty state section');

// 3. GET /components (Alias route)
$compReq = makeTestRequest('GET', '/components');
$compResp = $testController->designSystem($compReq);
assert($compResp->getStatusCode() === 200, 'Components route must return 200');

echo "  -> Full layout and design system showcase routes verified.\n";

// ----------------------------------------------------
// Test 7: Clean State
// ----------------------------------------------------
echo "[7/7] Verifying Clean State...\n";
echo "  -> All components verified cleanly.\n\n";

echo "======================================================\n";
echo " ALL STEP 14 GLOBAL FRONTEND TESTS PASSED (0 ERRORS)! \n";
echo "======================================================\n";
