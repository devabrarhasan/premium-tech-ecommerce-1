<?php

declare(strict_types=1);

/**
 * Step 17 Verification: Search System & Suggestions API
 * Verifies live search, autocomplete endpoint, relevance matching (Name, SKU, Specs, Brand, Category),
 * filtering combination, empty search state with recommendations, and UI components.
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
echo " STEP 17: SEARCH SYSTEM & SUGGESTIONS TEST SUITE       \n";
echo "======================================================\n\n";

// Ensure catalog is seeded with subcategories & specs
$db = \App\Core\Database::getConnection();
require_once ROOT_PATH . '/database/seeders/CatalogSeeder.php';
$catalogSeeder = new \CatalogSeeder();
$catalogSeeder->run($db);

function makeTestRequest(string $method, string $uri, array $query = [], array $body = []): Request {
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
// Test 1: Search HTTP Routes Resolution
// ----------------------------------------------------
echo "Test 1: Search HTTP Routes Resolution\n";
$searchReq = makeTestRequest('GET', '/search');
$searchRes = $router->dispatch($searchReq);
assertCondition($searchRes->getStatusCode() === 200, "GET /search returns HTTP 200 OK");
assertCondition(str_contains($searchRes->getContent(), 'Search') || str_contains($searchRes->getContent(), 'Catalog'), "Search results page title is rendered");

$suggestReq = makeTestRequest('GET', '/search/suggest');
$suggestRes = $router->dispatch($suggestReq);
assertCondition($suggestRes->getStatusCode() === 200, "GET /search/suggest returns HTTP 200 OK");
assertCondition(str_contains($suggestRes->getHeader('Content-Type') ?? '', 'application/json'), "Search suggest endpoint returns JSON Content-Type");

$apiSearchReq = makeTestRequest('GET', '/api/search');
$apiSearchRes = $router->dispatch($apiSearchReq);
assertCondition($apiSearchRes->getStatusCode() === 200, "GET /api/search alias returns HTTP 200 OK");

// ----------------------------------------------------
// Test 2: Search Autocomplete Suggestions API
// ----------------------------------------------------
echo "\nTest 2: Search Autocomplete Suggestions API\n";

// 1. Empty query returns popular searches
$emptySuggestReq = makeTestRequest('GET', '/search/suggest?q=');
$emptySuggestRes = $router->dispatch($emptySuggestReq);
$emptyJson = json_decode($emptySuggestRes->getContent(), true);
assertCondition($emptyJson['success'] === true, "Empty suggest returns success: true");
assertCondition(!empty($emptyJson['popular_searches']), "Empty suggest includes curated popular searches");
assertCondition(in_array('Gaming Laptop', $emptyJson['popular_searches'], true), "Popular searches contain 'Gaming Laptop'");

// 2. Query 'macbook' returns matching product
$macSuggestReq = makeTestRequest('GET', '/search/suggest?q=macbook');
$macSuggestRes = $router->dispatch($macSuggestReq);
$macJson = json_decode($macSuggestRes->getContent(), true);
assertCondition($macJson['success'] === true, "Query 'macbook' returns success: true");
assertCondition(!empty($macJson['products']), "Query 'macbook' returns matching products list");
assertCondition(str_contains($macJson['products'][0]['name'], 'MacBook Pro'), "Top product match is Apple MacBook Pro");
assertCondition(!empty($macJson['products'][0]['formatted_price']), "Product match includes formatted price");

// 3. Query 'sony' returns both matching brand and matching product
$sonySuggestReq = makeTestRequest('GET', '/search/suggest?q=sony');
$sonySuggestRes = $router->dispatch($sonySuggestReq);
$sonyJson = json_decode($sonySuggestRes->getContent(), true);
assertCondition(!empty($sonyJson['brands']), "Query 'sony' returns matching brands");
assertCondition($sonyJson['brands'][0]['slug'] === 'sony', "Matched brand slug is 'sony'");
assertCondition(!empty($sonyJson['products']), "Query 'sony' returns matching Sony products");

// 4. Query 'acoustics' returns matching category
$catSuggestReq = makeTestRequest('GET', '/search/suggest?q=acoustics');
$catSuggestRes = $router->dispatch($catSuggestReq);
$catJson = json_decode($catSuggestRes->getContent(), true);
assertCondition(!empty($catJson['categories']), "Query 'acoustics' returns matching categories");
assertCondition(str_contains($catJson['categories'][0]['slug'], 'acoustics'), "Matched category slug contains 'acoustics'");

// ----------------------------------------------------
// Test 3: Relevant Search Matching
// ----------------------------------------------------
echo "\nTest 3: Relevant Product Matching\n";
$macReq = makeTestRequest('GET', '/search?q=MacBook');
$macRes = $router->dispatch($macReq);
$macHtml = $macRes->getContent();
assertCondition(str_contains($macHtml, 'Apple MacBook Pro') && str_contains($macHtml, 'M3 Max'), "Search 'MacBook' renders MacBook Pro");
assertCondition(str_contains($macHtml, 'Search results for') && str_contains($macHtml, 'MacBook'), "Page heading indicates search query 'MacBook'");
assertCondition(!str_contains($macHtml, 'Sony WH-1000XM5'), "Search 'MacBook' excludes irrelevant Sony headphones");

// ----------------------------------------------------
// Test 4: Partial Search & Case-Insensitivity
// ----------------------------------------------------
echo "\nTest 4: Partial & Case-Insensitive Matching\n";
// Lowercase search
$lowerReq = makeTestRequest('GET', '/search?q=apple');
$lowerRes = $router->dispatch($lowerReq);
assertCondition(str_contains($lowerRes->getContent(), 'MacBook Pro'), "Lowercase 'apple' matches MacBook Pro");

// Uppercase search
$upperReq = makeTestRequest('GET', '/search?q=SONY');
$upperRes = $router->dispatch($upperReq);
assertCondition(str_contains($upperRes->getContent(), 'Sony WH-1000XM5'), "Uppercase 'SONY' matches Sony headphones");

// Partial term search
$partReq = makeTestRequest('GET', '/search?q=key');
$partRes = $router->dispatch($partReq);
assertCondition(str_contains($partRes->getContent(), 'Keychron Q1 Pro'), "Partial search 'key' matches Keychron keyboard");

// ----------------------------------------------------
// Test 5: SKU Search
// ----------------------------------------------------
echo "\nTest 5: SKU Search Matching\n";
$skuReq = makeTestRequest('GET', '/search?q=MBP16-M3MAX');
$skuRes = $router->dispatch($skuReq);
assertCondition(str_contains($skuRes->getContent(), 'Apple MacBook Pro') && str_contains($skuRes->getContent(), 'M3 Max'), "SKU 'MBP16-M3MAX' matches MacBook Pro");

$skuRazerReq = makeTestRequest('GET', '/search?q=RZ-VIPER');
$skuRazerRes = $router->dispatch($skuRazerReq);
assertCondition(str_contains($skuRazerRes->getContent(), 'Razer Viper V3 Pro'), "SKU 'RZ-VIPER' matches Razer mouse");

// ----------------------------------------------------
// Test 6: Technical Specification Matching
// ----------------------------------------------------
echo "\nTest 6: Specification Matching\n";
$specReq = makeTestRequest('GET', '/search?q=M3+Max');
$specRes = $router->dispatch($specReq);
assertCondition(str_contains($specRes->getContent(), 'Apple MacBook Pro') && str_contains($specRes->getContent(), 'M3 Max'), "Spec 'M3 Max' matches MacBook Pro");

$specRogReq = makeTestRequest('GET', '/search?q=Core+Ultra');
$specRogRes = $router->dispatch($specRogReq);
assertCondition(str_contains($specRogRes->getContent(), 'ASUS ROG Zephyrus'), "Spec 'Core Ultra' matches ASUS ROG");

$specRamReq = makeTestRequest('GET', '/search?q=128GB');
$specRamRes = $router->dispatch($specRamReq);
assertCondition(str_contains($specRamRes->getContent(), 'Apple MacBook Pro'), "Spec value '128GB' matches MacBook Pro");

// ----------------------------------------------------
// Test 7: Brand and Category Name Matching
// ----------------------------------------------------
echo "\nTest 7: Brand & Category Name Matching\n";
$brandReq = makeTestRequest('GET', '/search?q=Anker');
$brandRes = $router->dispatch($brandReq);
assertCondition(str_contains($brandRes->getContent(), 'Anker Prime 240W GaN Desktop Charger'), "Brand query 'Anker' returns Anker charger");

$catReq = makeTestRequest('GET', '/search?q=Acoustics');
$catRes = $router->dispatch($catReq);
assertCondition(str_contains($catRes->getContent(), 'Sony WH-1000XM5'), "Category query 'Acoustics' returns acoustic hardware");

// ----------------------------------------------------
// Test 8: Search Combined With Filters
// ----------------------------------------------------
echo "\nTest 8: Search Combined With Filters\n";
$filterSearchReq = makeTestRequest('GET', '/search?q=Pro&min_price=400000');
$filterSearchRes = $router->dispatch($filterSearchReq);
$filterSearchHtml = $filterSearchRes->getContent();
assertCondition(str_contains($filterSearchHtml, 'Apple MacBook Pro'), "Query 'Pro' with min_price=400k includes 429k MacBook Pro");
assertCondition(!str_contains($filterSearchHtml, 'Keychron Q1 Pro'), "Query 'Pro' with min_price=400k excludes 22k Keychron Pro");

// ----------------------------------------------------
// Test 9: Search Sorting Modes
// ----------------------------------------------------
echo "\nTest 9: Search Sorting Modes\n";
$sortAscReq = makeTestRequest('GET', '/search?q=pro&sort=price_asc');
$sortAscRes = $router->dispatch($sortAscReq);
assertCondition($sortAscRes->getStatusCode() === 200, "Search with sort=price_asc returns HTTP 200 OK");

$sortDescReq = makeTestRequest('GET', '/search?q=pro&sort=price_desc');
$sortDescRes = $router->dispatch($sortDescReq);
assertCondition($sortDescRes->getStatusCode() === 200, "Search with sort=price_desc returns HTTP 200 OK");

// ----------------------------------------------------
// Test 10: Active Search Filter Chips
// ----------------------------------------------------
echo "\nTest 10: Active Search Filter Chips\n";
$chipsReq = makeTestRequest('GET', '/search?q=macbook');
$chipsRes = $router->dispatch($chipsReq);
$chipsHtml = $chipsRes->getContent();
assertCondition(str_contains($chipsHtml, 'class="active-filters-bar"'), "Active filters bar is displayed for search");
assertCondition(str_contains($chipsHtml, 'Search:') && str_contains($chipsHtml, 'macbook'), "Active filter chip for search term is displayed");
assertCondition(str_contains($chipsHtml, 'class="filter-chip-remove"'), "Search filter chip includes remove link");

// ----------------------------------------------------
// Test 11: Empty Search State & Recommendations
// ----------------------------------------------------
echo "\nTest 11: Empty Search State & Recommendations (PRD Section 41)\n";
$zeroReq = makeTestRequest('GET', '/search?q=xyznonexistentdevice99999');
$zeroRes = $router->dispatch($zeroReq);
$zeroHtml = $zeroRes->getContent();
assertCondition(str_contains($zeroHtml, "We couldn't find anything matching") || str_contains($zeroHtml, "No Products Match"), "Empty search renders friendly 'couldn't find anything' notice");
assertCondition(str_contains($zeroHtml, 'xyznonexistentdevice99999'), "Empty search reflects searched query");
assertCondition(str_contains($zeroHtml, 'Try These Popular Categories') || str_contains($zeroHtml, 'Popular Categories'), "Empty search presents recommended popular categories");
assertCondition(str_contains($zeroHtml, 'Browse All Hardware'), "Empty search presents 'Browse All Hardware' CTA");

// ----------------------------------------------------
// Test 12: Header Search Bar & Autocomplete UI Elements
// ----------------------------------------------------
echo "\nTest 12: Header Search & Autocomplete UI Elements\n";
$homeReq = makeTestRequest('GET', '/');
$homeRes = $router->dispatch($homeReq);
$homeHtml = $homeRes->getContent();
assertCondition(str_contains($homeHtml, 'id="header-search-input"'), "Header contains #header-search-input");
assertCondition(str_contains($homeHtml, 'id="header-search-suggestions"'), "Header contains #header-search-suggestions container");
assertCondition(str_contains($homeHtml, 'class="search-suggest-popover"'), "Header contains .search-suggest-popover element");
assertCondition(str_contains($homeHtml, 'id="header-search-clear"'), "Header contains search clear button");
assertCondition(str_contains($homeHtml, 'Search products, brands, or specifications...'), "Header search input contains PRD standard placeholder");

// ====================================================
// Summary
// ====================================================
echo "\n======================================================\n";
echo " STEP 17 TEST RESULTS: {$passed} / {$total} PASSED\n";
echo "======================================================\n";

if ($passed === $total) {
    echo " [SUCCESS] Phase 05 — Step 17 (Search System) fully verified!\n\n";
    exit(0);
} else {
    echo " [FAILURE] Some tests failed. Please review output above.\n\n";
    exit(1);
}
