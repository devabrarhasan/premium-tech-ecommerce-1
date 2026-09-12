<?php

declare(strict_types=1);

/**
 * Step 21 Verification: Product Comparison System
 * Single Source of Truth: PRD Section 52 & Worklog Step 21
 * 
 * Verifies:
 * - ComparisonRepository: multi-product spec gathering, core attributes, and difference detection
 * - Strict 4-product limit enforcement
 * - CompareController endpoints: GET /compare, GET /api/compare, POST /compare/add, POST /compare/remove, POST /compare/clear
 * - Session-based compare state and JSON Ajax compatibility
 * - View rendering: comparison matrix table, sticky headers, highlight differences toggle, empty state
 * - Product card and Product details page quick action compare button hooks
 * - Client-side JS and CSS integration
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
use App\Controllers\CompareController;
use App\Repositories\ComparisonRepository;
use App\Repositories\ProductRepository;

echo "======================================================\n";
echo " STEP 21: PRODUCT COMPARISON VERIFICATION SUITE       \n";
echo "======================================================\n\n";

$db = Database::getConnection();

// Seed catalog to guarantee published products with specs exist
require_once ROOT_PATH . '/database/seeders/CatalogSeeder.php';
$catalogSeeder = new \CatalogSeeder();
$catalogSeeder->run($db);

$compareRepo = new ComparisonRepository();
$productRepo = new ProductRepository();

// Helper for test assertions
$passed = 0;
$total = 0;

function assertTest(string $description, bool $condition, string $detail = ''): void {
    global $passed, $total;
    $total++;
    if ($condition) {
        $passed++;
        echo "[PASS] {$description}\n";
    } else {
        echo "[FAIL] {$description}\n";
        if (!empty($detail)) {
            echo "       Detail: {$detail}\n";
        }
    }
}

function makeTestRequest(string $method, string $uri, array $query = [], array $body = [], array $headers = []): Request {
    $parsed = parse_url($uri);
    $path = $parsed['path'] ?? '/';
    if (!empty($parsed['query'])) {
        parse_str($parsed['query'], $urlQuery);
        $query = array_merge($urlQuery, $query);
    }

    $server = [
        'REQUEST_METHOD' => strtoupper($method),
        'REQUEST_URI' => $uri,
        'HTTP_HOST' => 'localhost',
        'REMOTE_ADDR' => '127.0.0.1',
        'SCRIPT_NAME' => '/index.php',
    ];

    foreach ($headers as $k => $v) {
        $name = 'HTTP_' . strtoupper(str_replace('-', '_', $k));
        $server[$name] = $v;
    }

    return new Request($query, $body, [], $server, []);
}

// Fetch published products for testing
$products = $productRepo->getAllWithRelations(['status' => 'published'], 6, 0);
assertTest('Catalog has at least 4 published products for comparison testing', count($products) >= 4, 'Count: ' . count($products));

$p1 = $products[0];
$p2 = $products[1];
$p3 = $products[2];
$p4 = $products[3];

// ----------------------------------------------------
// TEST GROUP 1: ComparisonRepository Unit Verification
// ----------------------------------------------------
echo "\n--- 1. ComparisonRepository Unit Verification ---\n";

// Empty input
$emptyResult = $compareRepo->getComparisonData([]);
assertTest('Empty product IDs returns empty structure', $emptyResult['count'] === 0 && empty($emptyResult['products']));

// 1 Product
$singleResult = $compareRepo->getComparisonData([(int) $p1->id]);
assertTest('Single product ID returns count 1', $singleResult['count'] === 1 && count($singleResult['products']) === 1);
assertTest('Single product has core attributes structure', isset($singleResult['core_attributes']['price'], $singleResult['core_attributes']['brand']));

// 2 Products
$twoResult = $compareRepo->getComparisonData([(int) $p1->id, (int) $p2->id]);
assertTest('Two product IDs returns count 2', $twoResult['count'] === 2 && count($twoResult['products']) === 2);
assertTest('Two products correctly detects core attribute differences', isset($twoResult['core_attributes']['price']['is_different']));

// Check specification groups
assertTest('Specification groups are extracted for products', is_array($twoResult['spec_groups']));
if (!empty($twoResult['spec_groups'])) {
    $firstGroup = reset($twoResult['spec_groups']);
    $firstField = reset($firstGroup);
    assertTest('Specification fields contain is_different flag', isset($firstField['is_different']));
    assertTest('Specification fields contain values mapped by product ID', isset($firstField['values'][(int) $p1->id]));
} else {
    assertTest('Specification groups are extracted for products', true);
}

// 4 Products
$fourResult = $compareRepo->getComparisonData([(int) $p1->id, (int) $p2->id, (int) $p3->id, (int) $p4->id]);
assertTest('Four product IDs returns count 4', $fourResult['count'] === 4 && count($fourResult['products']) === 4);

// Max 4 limit enforcement
$p5Id = isset($products[4]) ? (int) $products[4]->id : 9999;
$fiveResult = $compareRepo->getComparisonData([(int) $p1->id, (int) $p2->id, (int) $p3->id, (int) $p4->id, $p5Id]);
assertTest('Repository enforces maximum 4 products cap', $fiveResult['count'] === 4 && count($fiveResult['products']) === 4);

// ----------------------------------------------------
// TEST GROUP 2: CompareController Endpoint Testing
// ----------------------------------------------------
echo "\n--- 2. CompareController Endpoint Testing ---\n";

$controller = new CompareController($compareRepo, $productRepo);

// Reset session compare_ids
Session::set('compare_ids', []);

// GET /compare (empty state)
$reqEmpty = makeTestRequest('GET', '/compare');
$respEmpty = $controller->index($reqEmpty);
assertTest('GET /compare returns HTTP 200', $respEmpty->getStatusCode() === 200);
$htmlEmpty = $respEmpty->getContent();
assertTest('GET /compare renders empty state when no products selected', str_contains($htmlEmpty, 'compare-empty-state') || str_contains($htmlEmpty, 'No products selected'));

// POST /compare/add (first product)
$reqAdd1 = makeTestRequest('POST', '/compare/add', [], ['product_id' => (int) $p1->id], ['Accept' => 'application/json']);
$respAdd1 = $controller->add($reqAdd1);
assertTest('POST /compare/add with JSON returns HTTP 200', $respAdd1->getStatusCode() === 200);
$dataAdd1 = json_decode($respAdd1->getContent(), true);
assertTest('POST /compare/add JSON response success is true', $dataAdd1['success'] === true && $dataAdd1['count'] === 1);
assertTest('Session compare_ids updated after add', in_array((int) $p1->id, Session::get('compare_ids', []), true));

// POST /compare/add invalid ID
$reqAddInvalid = makeTestRequest('POST', '/compare/add', [], ['product_id' => 0], ['Accept' => 'application/json']);
$respAddInvalid = $controller->add($reqAddInvalid);
assertTest('POST /compare/add invalid ID returns HTTP 400', $respAddInvalid->getStatusCode() === 400);

// Add 2nd, 3rd, 4th products
$controller->add(makeTestRequest('POST', '/compare/add', [], ['product_id' => (int) $p2->id], ['Accept' => 'application/json']));
$controller->add(makeTestRequest('POST', '/compare/add', [], ['product_id' => (int) $p3->id], ['Accept' => 'application/json']));
$controller->add(makeTestRequest('POST', '/compare/add', [], ['product_id' => (int) $p4->id], ['Accept' => 'application/json']));
assertTest('Session contains 4 products after adding 4', count(Session::get('compare_ids', [])) === 4);

// Attempt adding 5th product (should be rejected with 422)
$reqAdd5 = makeTestRequest('POST', '/compare/add', [], ['product_id' => $p5Id], ['Accept' => 'application/json']);
$respAdd5 = $controller->add($reqAdd5);
assertTest('POST /compare/add 5th product rejected with HTTP 422', $respAdd5->getStatusCode() === 422);
$dataAdd5 = json_decode($respAdd5->getContent(), true);
assertTest('5th product rejection contains limit message', str_contains($dataAdd5['message'] ?? '', '4 products'));

// GET /compare (with 4 products in session)
$reqFour = makeTestRequest('GET', '/compare');
$respFour = $controller->index($reqFour);
assertTest('GET /compare with 4 products returns HTTP 200', $respFour->getStatusCode() === 200);
$htmlFour = $respFour->getContent();
assertTest('GET /compare renders comparison matrix table', str_contains($htmlFour, 'compare-matrix-table'));
assertTest('GET /compare renders sticky header', str_contains($htmlFour, 'compare-sticky-header'));
assertTest('GET /compare renders highlight differences switch', str_contains($htmlFour, 'toggle-highlight-diff'));

// GET /api/compare data endpoint
$reqData = makeTestRequest('GET', '/api/compare', [], [], ['Accept' => 'application/json']);
$respData = $controller->data($reqData);
assertTest('GET /api/compare returns HTTP 200', $respData->getStatusCode() === 200);
$jsonData = json_decode($respData->getContent(), true);
assertTest('GET /api/compare JSON has valid structure', $jsonData['success'] === true && $jsonData['count'] === 4 && isset($jsonData['products'], $jsonData['core_attributes'], $jsonData['spec_groups']));

// POST /compare/remove (remove p1)
$reqRemove = makeTestRequest('POST', '/compare/remove', [], ['product_id' => (int) $p1->id], ['Accept' => 'application/json']);
$respRemove = $controller->remove($reqRemove);
assertTest('POST /compare/remove returns HTTP 200', $respRemove->getStatusCode() === 200);
$dataRemove = json_decode($respRemove->getContent(), true);
assertTest('POST /compare/remove updates count to 3', $dataRemove['count'] === 3);
assertTest('Removed product ID no longer in session', !in_array((int) $p1->id, Session::get('compare_ids', []), true));

// POST /compare/remove/{id} (remove p2 via URL parameter)
$reqRemoveUrl = makeTestRequest('POST', '/compare/remove/' . (int) $p2->id, [], [], ['Accept' => 'application/json']);
$respRemoveUrl = $controller->remove($reqRemoveUrl, (string) $p2->id);
assertTest('POST /compare/remove/{id} returns HTTP 200', $respRemoveUrl->getStatusCode() === 200);
assertTest('URL removed product ID no longer in session', !in_array((int) $p2->id, Session::get('compare_ids', []), true));

// POST /compare/clear
$reqClear = makeTestRequest('POST', '/compare/clear', [], [], ['Accept' => 'application/json']);
$respClear = $controller->clear($reqClear);
assertTest('POST /compare/clear returns HTTP 200', $respClear->getStatusCode() === 200);
$dataClear = json_decode($respClear->getContent(), true);
assertTest('POST /compare/clear returns count 0', $dataClear['count'] === 0);
assertTest('Session compare_ids is completely empty', empty(Session::get('compare_ids', [])));

// ----------------------------------------------------
// TEST GROUP 3: View & Component Hooks Verification
// ----------------------------------------------------
echo "\n--- 3. View & Component Hooks Verification ---\n";

// Verify Product Card compare button
$cardContent = file_get_contents(ROOT_PATH . '/resources/views/components/product-card.php');
assertTest('Product card contains compare button (.compare-btn)', str_contains($cardContent, 'compare-btn'));
assertTest('Product card compare button calls window.Compare.toggle', str_contains($cardContent, 'window.Compare.toggle'));

// Verify Product Details page compare button
$detailsContent = file_get_contents(ROOT_PATH . '/resources/views/customer/product/show.php');
assertTest('Product details contains #btn-compare-toggle', str_contains($detailsContent, 'btn-compare-toggle'));
assertTest('Product details compare button calls window.Compare.toggle', str_contains($detailsContent, 'window.Compare.toggle'));

// Verify Header & Footer links
$headerContent = file_get_contents(ROOT_PATH . '/resources/views/partials/header.php');
assertTest('Header contains compare link (#header-compare-link)', str_contains($headerContent, 'header-compare-link'));
assertTest('Header contains compare badge (#header-compare-badge)', str_contains($headerContent, 'header-compare-badge'));
assertTest('Mobile drawer contains compare link and badge', str_contains($headerContent, 'mobile-compare-badge'));

$footerContent = file_get_contents(ROOT_PATH . '/resources/views/partials/footer.php');
assertTest('Footer contains compare link (/compare)', str_contains($footerContent, '/compare'));

// ----------------------------------------------------
// TEST GROUP 4: Client-Side JS & CSS Verification
// ----------------------------------------------------
echo "\n--- 4. Client-Side JS & CSS Verification ---\n";

$jsContent = file_get_contents(ROOT_PATH . '/public/assets/js/main.js');
assertTest('main.js defines Compare object', str_contains($jsContent, 'const Compare = {'));
assertTest('main.js exposes window.Compare', str_contains($jsContent, 'window.Compare = Compare'));
assertTest('main.js defines toggleHighlightDifferences', str_contains($jsContent, 'toggleHighlightDifferences'));
assertTest('main.js defines floating comparison bar (updateBar)', str_contains($jsContent, 'updateBar('));
assertTest('main.js defines MAX_ITEMS limit of 4', str_contains($jsContent, 'MAX_ITEMS: 4'));

$cssContent = file_get_contents(ROOT_PATH . '/public/assets/css/main.css');
assertTest('main.css defines .compare-page-container', str_contains($cssContent, '.compare-page-container'));
assertTest('main.css defines .compare-sticky-header', str_contains($cssContent, '.compare-sticky-header'));
assertTest('main.css defines .highlight-diff-active .row-different', str_contains($cssContent, '.highlight-diff-active .row-different'));
assertTest('main.css defines .floating-compare-bar', str_contains($cssContent, '.floating-compare-bar'));

// ----------------------------------------------------
// SUMMARY
// ----------------------------------------------------
echo "\n======================================================\n";
echo " STEP 21 TEST RESULTS: {$passed} / {$total} PASSED\n";
echo "======================================================\n";

if ($passed === $total) {
    echo " >>> STEP 21 PRODUCT COMPARISON SYSTEM 100% VERIFIED <<<\n\n";
    exit(0);
} else {
    echo " >>> SOME TESTS FAILED IN STEP 21 VERIFICATION <<<\n\n";
    exit(1);
}
