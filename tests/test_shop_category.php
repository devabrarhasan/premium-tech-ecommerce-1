<?php

declare(strict_types=1);

/**
 * Step 16 Verification: Shop & Category System (PLP, Multi-faceted Filtering & Sorting)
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

use App\Core\Request;
use App\Core\Response;

echo "======================================================\n";
echo " STEP 16: SHOP & CATEGORY SYSTEM TEST SUITE           \n";
echo "======================================================\n\n";

// Ensure catalog is seeded with subcategories & specs
$db = \App\Core\Database::getConnection();
require_once ROOT_PATH . '/database/seeders/CatalogSeeder.php';
$catalogSeeder = new \CatalogSeeder();
$catalogSeeder->run($db);

function makeTestRequest(string $method, string $uri, array $query = [], array $body = []): Request {
    // Parse query params from URI if any
    $parsed = parse_url($uri);
    $path = $parsed['path'] ?? '/';
    if (!empty($parsed['query'])) {
        parse_str($parsed['query'], $urlQuery);
        $query = array_merge($urlQuery, $query);
    }

    $server = [
        'REQUEST_METHOD' => $method,
        'REQUEST_URI' => $uri,
        'REMOTE_ADDR' => '127.0.0.1',
    ];
    return new Request($query, $body, [], $server);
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
// Test 1: Shop & Catalog HTTP Routes Resolution
// ----------------------------------------------------
echo "Test 1: Shop & Catalog HTTP Routes Resolution\n";

// 1. GET /products
$prodReq = makeTestRequest('GET', '/products');
$prodRes = $router->dispatch($prodReq);
assertCondition($prodRes instanceof Response && $prodRes->getStatusCode() === 200, "GET /products returns HTTP 200 OK");
$prodHtml = $prodRes->getContent();
assertCondition(str_contains($prodHtml, 'Flagship Hardware Catalog') || str_contains($prodHtml, 'Shop All Flagship Tech'), "Main shop catalog title is rendered");

// 2. GET /shop alias
$shopReq = makeTestRequest('GET', '/shop');
$shopRes = $router->dispatch($shopReq);
assertCondition($shopRes instanceof Response && $shopRes->getStatusCode() === 200, "GET /shop alias returns HTTP 200 OK");

// 3. GET /deals
$dealsReq = makeTestRequest('GET', '/deals');
$dealsRes = $router->dispatch($dealsReq);
assertCondition($dealsRes instanceof Response && $dealsRes->getStatusCode() === 200, "GET /deals returns HTTP 200 OK");

// ----------------------------------------------------
// Test 2: Category & Flat Architecture Resolution
// ----------------------------------------------------
echo "\nTest 2: Category & Flat Architecture Resolution\n";

// Ensure a test category exists for testing
$testCatRepo = new \App\Repositories\CategoryRepository();
$existingTestCat = $testCatRepo->findBySlug('laptops-macbooks');
if (!$existingTestCat) {
    $testCatRepo->create([
        'name' => 'Laptops & MacBooks',
        'slug' => 'laptops-macbooks',
        'status' => 'active',
        'parent_id' => null,
    ]);
}

// 1. Category page
$catReq = makeTestRequest('GET', '/category/laptops-macbooks');
$catRes = $router->dispatch($catReq);
assertCondition($catRes->getStatusCode() === 200, "GET /category/laptops-macbooks returns HTTP 200 OK");
$catHtml = $catRes->getContent();
assertCondition(str_contains($catHtml, 'Laptops &amp; MacBooks') || str_contains($catHtml, 'Laptops & MacBooks'), "Category banner displays category title");

// 2. Legacy subcategory URL redirects to flat main category (301)
$subReq = makeTestRequest('GET', '/category/laptops-macbooks/pro-workstations');
$subRes = $router->dispatch($subReq);
assertCondition($subRes->getStatusCode() === 301, "GET /category/{parent}/{sub} returns HTTP 301 Redirect to flat category");

// 3. Non-existent category
$missingCatReq = makeTestRequest('GET', '/category/non-existent-hardware-slug-12345');
$missingCatRes = $router->dispatch($missingCatReq);
assertCondition(str_contains($missingCatRes->getContent(), '404') || str_contains($missingCatRes->getContent(), 'Not Found'), "Non-existent category returns clean 404 message");

// ----------------------------------------------------
// Test 3: Shop Layout, Sidebar Filters & Toolbar
// ----------------------------------------------------
echo "\nTest 3: Shop Layout, Sidebar Filters & Toolbar\n";
assertCondition(str_contains($prodHtml, 'class="shop-layout"'), "Shop uses .shop-layout responsive 2-column grid");
assertCondition(str_contains($prodHtml, 'class="shop-sidebar"'), "Sidebar filters are wrapped in .shop-sidebar");
assertCondition(str_contains($prodHtml, 'class="shop-toolbar"'), "Toolbar is rendered with .shop-toolbar");
assertCondition(str_contains($prodHtml, 'products found'), "Toolbar shows dynamic products found counter");
assertCondition(str_contains($prodHtml, 'id="sort-dropdown"'), "Sort dropdown exists with id='sort-dropdown'");
assertCondition(str_contains($prodHtml, 'class="view-toggle"'), "Grid / List view toggle exists in toolbar");

// ----------------------------------------------------
// Test 4: Category Filtering (Query Parameter & Dynamic Hierarchy)
// ----------------------------------------------------
echo "\nTest 4: Category Filtering\n";
$filterCatReq = makeTestRequest('GET', '/products?category=studio-acoustics');
$filterCatRes = $router->dispatch($filterCatReq);
$filterCatHtml = $filterCatRes->getContent();
assertCondition($filterCatRes->getStatusCode() === 200, "GET /products?category=studio-acoustics returns HTTP 200 OK");
assertCondition(str_contains($filterCatHtml, 'Sony WH-1000XM5'), "Studio Acoustics returns Sony WH-1000XM5 product");
assertCondition(!str_contains($filterCatHtml, 'Keychron Q1 Pro'), "Non-acoustics products like Keychron are filtered out");

// ----------------------------------------------------
// Test 5: Brand Filtering (Single & Multiple Brands)
// ----------------------------------------------------
echo "\nTest 5: Brand Filtering (Single & Multi-Select)\n";

// Single brand
$appleReq = makeTestRequest('GET', '/products?brand=apple');
$appleRes = $router->dispatch($appleReq);
$appleHtml = $appleRes->getContent();
assertCondition(str_contains($appleHtml, 'MacBook Pro') && str_contains($appleHtml, 'iPhone 16 Pro Max'), "Brand 'apple' returns Apple products");
assertCondition(!str_contains($appleHtml, 'Sony WH-1000XM5') && !str_contains($appleHtml, 'ROG Zephyrus'), "Brand 'apple' excludes Sony and ASUS products");

// Multiple brands array
$multiBrandReq = makeTestRequest('GET', '/products?brands[]=apple&brands[]=sony');
$multiBrandRes = $router->dispatch($multiBrandReq);
$multiBrandHtml = $multiBrandRes->getContent();
assertCondition(str_contains($multiBrandHtml, 'MacBook Pro') && str_contains($multiBrandHtml, 'Sony WH-1000XM5'), "Multi-brand array (Apple + Sony) returns both brands");
assertCondition(!str_contains($multiBrandHtml, 'Keychron Q1 Pro'), "Multi-brand excludes unselected brands like Keychron");

// ----------------------------------------------------
// Test 6: Price Range Filtering (Min & Max Price)
// ----------------------------------------------------
echo "\nTest 6: Price Range Filtering\n";
// Under 30,000 (Should include Keychron 24500, Razer 17500, Anker 16500)
$budgetReq = makeTestRequest('GET', '/products?max_price=30000');
$budgetRes = $router->dispatch($budgetReq);
$budgetHtml = $budgetRes->getContent();
assertCondition(str_contains($budgetHtml, 'Keychron Q1 Pro') || str_contains($budgetHtml, 'Razer Viper') || str_contains($budgetHtml, 'Anker Prime'), "Budget filter under 30k includes budget hardware");
assertCondition(!str_contains($budgetHtml, 'MacBook Pro') && !str_contains($budgetHtml, 'ROG Zephyrus'), "Budget filter excludes 300k+ flagships");

// Premium High-end: above 300,000 (Should include MacBook Pro 429k, ROG Zephyrus 369k)
$premReq = makeTestRequest('GET', '/products?min_price=300000');
$premRes = $router->dispatch($premReq);
$premHtml = $premRes->getContent();
assertCondition(str_contains($premHtml, 'MacBook Pro') && str_contains($premHtml, 'ROG Zephyrus'), "High-end filter above 300k returns extreme workstations");
assertCondition(!str_contains($premHtml, 'Anker Prime') && !str_contains($premHtml, 'Keychron Q1 Pro'), "High-end filter excludes budget accessories");

// ----------------------------------------------------
// Test 7: Customer Rating Filtering
// ----------------------------------------------------
echo "\nTest 7: Customer Rating Filtering\n";
$ratingReq = makeTestRequest('GET', '/products?rating=4.95');
$ratingRes = $router->dispatch($ratingReq);
$ratingHtml = $ratingRes->getContent();
assertCondition($ratingRes->getStatusCode() === 200, "Rating filter responds HTTP 200 OK");
assertCondition(str_contains($ratingHtml, 'MacBook Pro') || str_contains($ratingHtml, 'Sony WH-1000XM5'), "Rating 4.95+ returns top-rated items");

// ----------------------------------------------------
// Test 8: Availability & Discount Offers Filtering
// ----------------------------------------------------
echo "\nTest 8: Availability & Discount Filters\n";

// In Stock only
$stockReq = makeTestRequest('GET', '/products?availability=in_stock');
$stockRes = $router->dispatch($stockReq);
assertCondition($stockRes->getStatusCode() === 200, "Availability filter responds HTTP 200 OK");

// On Sale only
$saleReq = makeTestRequest('GET', '/products?discount=1');
$saleRes = $router->dispatch($saleReq);
$saleHtml = $saleRes->getContent();
assertCondition(str_contains($saleHtml, 'MacBook Pro') || str_contains($saleHtml, 'Sony WH-1000XM5'), "On-sale discount filter returns discounted products");
assertCondition(!str_contains($saleHtml, 'Samsung Odyssey OLED G9'), "Full-price items (without discount) excluded from sale filter");

// ----------------------------------------------------
// Test 9: Dynamic Technical Specifications Filtering
// ----------------------------------------------------
echo "\nTest 9: Technical Specifications Filtering\n";
$specReq = makeTestRequest('GET', '/products?specs[Processor]=Apple+M3+Max+16-Core');
$specRes = $router->dispatch($specReq);
$specHtml = $specRes->getContent();
assertCondition($specRes->getStatusCode() === 200, "Specification filter responds HTTP 200 OK");
assertCondition(str_contains($specHtml, 'MacBook Pro'), "Processor spec 'Apple M3 Max' returns MacBook Pro");
assertCondition(!str_contains($specHtml, 'ROG Zephyrus'), "Processor spec 'Apple M3 Max' excludes Intel-based ROG Zephyrus");

// ----------------------------------------------------
// Test 10: Sorting Combinations
// ----------------------------------------------------
echo "\nTest 10: Product Sorting Modes\n";

// Price: Low to High
$sortAscReq = makeTestRequest('GET', '/products?sort=price_asc');
$sortAscRes = $router->dispatch($sortAscReq);
$sortAscHtml = $sortAscRes->getContent();
$ankerPos = strpos($sortAscHtml, 'Anker Prime');
$macbookPos = strpos($sortAscHtml, 'MacBook Pro');
assertCondition($ankerPos !== false && $macbookPos !== false && $ankerPos < $macbookPos, "Price: Low to High places 14k Anker before 429k MacBook");

// Price: High to Low
$sortDescReq = makeTestRequest('GET', '/products?sort=price_desc');
$sortDescRes = $router->dispatch($sortDescReq);
$sortDescHtml = $sortDescRes->getContent();
$ankerPosDesc = strpos($sortDescHtml, 'Anker Prime');
$macbookPosDesc = strpos($sortDescHtml, 'MacBook Pro');
assertCondition($ankerPosDesc !== false && $macbookPosDesc !== false && $macbookPosDesc < $ankerPosDesc, "Price: High to Low places 429k MacBook before 14k Anker");

// Best Rated
$sortRateReq = makeTestRequest('GET', '/products?sort=rating_desc');
$sortRateRes = $router->dispatch($sortRateReq);
assertCondition($sortRateRes->getStatusCode() === 200, "Best Rated sort returns HTTP 200 OK");

// Newest Arrivals
$sortNewReq = makeTestRequest('GET', '/products?sort=newest');
$sortNewRes = $router->dispatch($sortNewReq);
assertCondition($sortNewRes->getStatusCode() === 200, "Newest sort returns HTTP 200 OK");

// ----------------------------------------------------
// Test 11: Active Filter Chips & Clear All Link
// ----------------------------------------------------
echo "\nTest 11: Active Filter Chips & Clear All Action\n";
$chipsReq = makeTestRequest('GET', '/products?brand=apple&min_price=100000');
$chipsRes = $router->dispatch($chipsReq);
$chipsHtml = $chipsRes->getContent();
assertCondition(str_contains($chipsHtml, 'class="active-filters-bar"'), "Active filters bar is displayed when filters are applied");
assertCondition(str_contains($chipsHtml, 'Brand: Apple'), "Active filter chip for Brand: Apple is rendered");
assertCondition(str_contains($chipsHtml, 'Price: Above ৳100,000') || str_contains($chipsHtml, '100,000'), "Active filter chip for Price is rendered");
assertCondition(str_contains($chipsHtml, 'class="filter-chip-remove"'), "Filter chips contain individual remove '×' buttons");
assertCondition(str_contains($chipsHtml, 'Clear All'), "Clear All link is displayed to reset all active filters");

// ----------------------------------------------------
// Test 12: Empty State on Zero Matches
// ----------------------------------------------------
echo "\nTest 12: Empty State on Zero Filter Matches\n";
$emptyReq = makeTestRequest('GET', '/products?min_price=9999999');
$emptyRes = $router->dispatch($emptyReq);
$emptyHtml = $emptyRes->getContent();
assertCondition(str_contains($emptyHtml, 'No Products Match Your Criteria') || str_contains($emptyHtml, 'No Products Found'), "Helpful empty state rendered when zero products match");
assertCondition(str_contains($emptyHtml, 'Clear All Filters'), "Empty state provides direct reset button");

// ----------------------------------------------------
// Test 13: Mobile Filter Drawer Component
// ----------------------------------------------------
echo "\nTest 13: Mobile Filter Drawer Component\n";
assertCondition(str_contains($prodHtml, 'id="mobile-filter-drawer"'), "Mobile filter drawer with id='mobile-filter-drawer' is rendered");
assertCondition(str_contains($prodHtml, 'class="mobile-filter-backdrop"'), "Mobile filter drawer includes backdrop overlay");
assertCondition(str_contains($prodHtml, 'Apply Filters'), "Mobile filter drawer includes Apply Filters action button");

// ----------------------------------------------------
// Summary
// ----------------------------------------------------
echo "\n======================================================\n";
echo " STEP 16 TEST RESULTS: {$passed} / {$total} PASSED\n";
echo "======================================================\n";

if ($passed === $total) {
    echo " [SUCCESS] Phase 05 — Step 16 (Shop & Category Pages) fully verified!\n\n";
    exit(0);
} else {
    echo " [FAILURE] Some tests failed. Please review output above.\n\n";
    exit(1);
}
