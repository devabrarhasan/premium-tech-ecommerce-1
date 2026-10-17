<?php

declare(strict_types=1);

/**
 * Brand Management & Navbar Search Test Suite
 */

define('ROOT_PATH', dirname(__DIR__));
require_once ROOT_PATH . '/app/Helpers/Env.php';
require_once ROOT_PATH . '/app/Helpers/Config.php';
require_once ROOT_PATH . '/app/Helpers/functions.php';

spl_autoload_register(function (string $class) {
    $prefix = 'App\\';
    $baseDir = ROOT_PATH . '/app/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) return;
    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    if (file_exists($file)) require $file;
});

\App\Helpers\Env::load(ROOT_PATH . '/.env');

echo "======================================================\n";
echo " BRANDS & NAVBAR SEARCH SUITE                         \n";
echo "======================================================\n\n";

$passed = 0;
$total = 0;

function assertCondition(bool $cond, string $msg, &$passed, &$total) {
    $total++;
    if ($cond) {
        $passed++;
        echo "  [PASS] {$msg}\n";
    } else {
        echo "  [FAIL] {$msg}\n";
    }
}

// --------------------------------------------------------------------------
// TEST 1: Navbar Search Option Rounded & Right Aligned
// --------------------------------------------------------------------------
echo "Test 1: Navbar Search Styling Verification\n";
$headerFile = file_get_contents(ROOT_PATH . '/resources/views/partials/header.php');
assertCondition(str_contains($headerFile, 'border-radius: 9999px !important;'), "Search input has border-radius 9999px (pill-rounded)", $passed, $total);
assertCondition(str_contains($headerFile, 'margin-left: auto;'), "Search wrap has margin-left: auto (aligned to right)", $passed, $total);
assertCondition(str_contains($headerFile, 'flex: 0 0 280px;'), "Search wrap width is updated to balanced width (flex: 0 0 280px)", $passed, $total);
assertCondition(str_contains($headerFile, 'ubuyee-search-pill-input'), "Search input uses pill class", $passed, $total);

// --------------------------------------------------------------------------
// TEST 2: Brand Repository CRUD
// --------------------------------------------------------------------------
echo "\nTest 2: Brand Repository CRUD\n";
$brandRepo = new \App\Repositories\BrandRepository();

// Create test brand
$testBrandId = $brandRepo->createBrand([
    'name' => 'Automated Test Brand',
    'logo' => '/uploads/brands/test_logo.png',
    'status' => 'active',
    'sort_order' => 10,
]);
assertCondition($testBrandId > 0, "Brand created with ID {$testBrandId}", $passed, $total);

$created = $brandRepo->find($testBrandId);
assertCondition($created !== null, "Brand fetched from database", $passed, $total);
assertCondition($created->name === 'Automated Test Brand', "Brand name is 'Automated Test Brand'", $passed, $total);
assertCondition(str_contains($created->slug, 'automated-test-brand'), "Brand slug generated properly: '{$created->slug}'", $passed, $total);
assertCondition($created->getUrl() === url('/products?brand=' . $created->slug), "Brand URL is: '{$created->getUrl()}'", $passed, $total);

// Update test brand
$updateSuccess = $brandRepo->updateBrand($testBrandId, [
    'name' => 'Updated Test Brand',
    'status' => 'inactive',
]);
assertCondition($updateSuccess, "Brand updated successfully", $passed, $total);
$updated = $brandRepo->find($testBrandId);
assertCondition($updated->name === 'Updated Test Brand', "Updated brand name confirmed", $passed, $total);
assertCondition($updated->status === 'inactive', "Updated brand status is 'inactive'", $passed, $total);

// Toggle status back to active
$toggleSuccess = $brandRepo->toggleStatus($testBrandId);
assertCondition($toggleSuccess, "Brand status toggled back to active", $passed, $total);
$toggled = $brandRepo->find($testBrandId);
assertCondition($toggled->status === 'active', "Status confirmed active", $passed, $total);

// Test setStatus
$brandRepo->setStatus($testBrandId, 'inactive');
assertCondition($brandRepo->find($testBrandId)->status === 'inactive', "setStatus explicitly sets 'inactive'", $passed, $total);
$brandRepo->setStatus($testBrandId, 'active');
assertCondition($brandRepo->find($testBrandId)->status === 'active', "setStatus explicitly sets 'active'", $passed, $total);

// Test getAllActive
$allActive = $brandRepo->getAllActive();
$activeIds = array_map(fn($b) => (int) $b->id, $allActive);
assertCondition(in_array($testBrandId, $activeIds, true), "Test brand included in getAllActive()", $passed, $total);

// Clean up test brand
$deleteSuccess = $brandRepo->deleteBrand($testBrandId);
assertCondition($deleteSuccess, "Brand deleted successfully from database", $passed, $total);
assertCondition($brandRepo->find($testBrandId) === null, "Confirmed brand no longer exists", $passed, $total);

// --------------------------------------------------------------------------
// TEST 3: Admin Brand Controller
// --------------------------------------------------------------------------
echo "\nTest 3: Admin Brand Controller\n";
$adminCtrl = new \App\Controllers\Admin\AdminBrandController($brandRepo);
$indexResp = $adminCtrl->index(new \App\Core\Request());
assertCondition($indexResp->getStatusCode() === 200, "GET /admin/brands responds with HTTP 200", $passed, $total);
$adminHtml = $indexResp->getContent();
assertCondition(str_contains($adminHtml, 'Brand Management'), "Admin brands view contains 'Brand Management'", $passed, $total);
assertCondition(str_contains($adminHtml, 'Add New Brand'), "Admin brands view contains 'Add New Brand' form", $passed, $total);

assertCondition(!str_contains($adminHtml, 'brand-slug-text'), "Admin brands view does not display URL/slug under brand name", $passed, $total);
assertCondition(str_contains($adminHtml, '<th>Brand Name</th>'), "Admin brands table has clean 'Brand Name' header", $passed, $total);

assertCondition(str_contains($adminHtml, 'id="newBrandLogoUrl"'), "Admin brands view contains 'logo_url' link input for adding brands", $passed, $total);
assertCondition(str_contains($adminHtml, 'id="editBrandLogoUrl"'), "Admin brands view contains 'editBrandLogoUrl' link input in edit modal", $passed, $total);

// Validation test: empty name
$emptyNameReq = new \App\Core\Request([], ['name' => ''], [], ['HTTP_ACCEPT' => 'application/json']);
$emptyResp = $adminCtrl->store($emptyNameReq);
assertCondition($emptyResp->getStatusCode() === 422, "Empty brand name rejected with HTTP 422", $passed, $total);

// Test creating brand with online logo_url
$createWithUrlReq = new \App\Core\Request([], [
    'name' => 'Online Link Brand',
    'logo_url' => 'https://cdn.example.com/brands/intel.png',
    'status' => 'active',
], [], ['HTTP_ACCEPT' => 'application/json']);
$createWithUrlResp = $adminCtrl->store($createWithUrlReq);
assertCondition($createWithUrlResp->getStatusCode() === 200, "Brand created with logo_url returns HTTP 200", $passed, $total);
$createWithUrlData = json_decode($createWithUrlResp->getContent(), true);
$createdBrandId = (int) ($createWithUrlData['brand_id'] ?? 0);
assertCondition($createdBrandId > 0, "Brand ID returned from store with logo_url", $passed, $total);

$createdBrand = $brandRepo->find($createdBrandId);
assertCondition($createdBrand !== null && $createdBrand->logo === 'https://cdn.example.com/brands/intel.png', "Brand logo correctly saved from logo_url link", $passed, $total);

// Test updating brand logo_url
$updateUrlReq = new \App\Core\Request([], [
    'name' => 'Online Link Brand Updated',
    'logo_url' => 'https://cdn.example.com/brands/intel-v2.png',
    'status' => 'active',
], [], ['HTTP_ACCEPT' => 'application/json']);
$updateUrlResp = $adminCtrl->update($updateUrlReq, $createdBrandId);
assertCondition($updateUrlResp->getStatusCode() === 200, "Brand updated with new logo_url returns HTTP 200", $passed, $total);
$updatedBrand = $brandRepo->find($createdBrandId);
assertCondition($updatedBrand !== null && $updatedBrand->logo === 'https://cdn.example.com/brands/intel-v2.png', "Brand logo updated successfully from new logo_url link", $passed, $total);

// Clean up test brand
$brandRepo->deleteBrand($createdBrandId);
assertCondition($brandRepo->find($createdBrandId) === null, "Online link test brand cleaned up", $passed, $total);

// --------------------------------------------------------------------------
// TEST 4: Storefront Homepage Brands Section
// --------------------------------------------------------------------------
echo "\nTest 4: Storefront Homepage Brands Section\n";
$homeCtrl = new \App\Controllers\HomeController();
$homeResp = $homeCtrl->index(new \App\Core\Request());
assertCondition($homeResp->getStatusCode() === 200, "GET / responds with HTTP 200", $passed, $total);

$homeHtml = $homeResp->getContent();
assertCondition(str_contains($homeHtml, 'id="top-brands"'), "Homepage contains #top-brands section", $passed, $total);
assertCondition(str_contains($homeHtml, 'TRUSTED BRANDS'), "Homepage contains 'TRUSTED BRANDS' eyebrow", $passed, $total);
assertCondition(str_contains($homeHtml, 'Shop Top Brands'), "Homepage contains 'Shop Top Brands' heading", $passed, $total);
assertCondition(str_contains($homeHtml, "Get the best from the world's leading tech brands."), "Homepage contains subtitle", $passed, $total);

// Verify placement: #reviews appears BEFORE #top-brands in the HTML
$reviewsPos = strpos($homeHtml, 'id="reviews"');
$topBrandsPos = strpos($homeHtml, 'id="top-brands"');
assertCondition($reviewsPos !== false && $topBrandsPos !== false && $reviewsPos < $topBrandsPos, "#top-brands section is placed AFTER #reviews section", $passed, $total);

// Verify home.php source rules: non-clickable, logo-only, cursor: default
$homeFile = file_get_contents(ROOT_PATH . '/resources/views/customer/home.php');
$topBrandsFilePos = strpos($homeFile, 'id="top-brands"');
$endBrandsFilePos = strpos($homeFile, '</section>', $topBrandsFilePos);
$brandsSectionContent = substr($homeFile, $topBrandsFilePos, $endBrandsFilePos - $topBrandsFilePos + 10);
assertCondition(str_contains($brandsSectionContent, '<div class="brand-showcase-item"'), "Brand items are non-clickable <div> elements (not <a> links)", $passed, $total);
assertCondition(!str_contains($brandsSectionContent, '<a href="<?= htmlspecialchars($b->getUrl()) ?>" class="brand-showcase-item"'), "No clickable <a> links in brand showcase", $passed, $total);
assertCondition(!str_contains($brandsSectionContent, 'brand-showcase-text'), "Brand names text is removed from showcase (logos only)", $passed, $total);
assertCondition(str_contains($brandsSectionContent, '!empty($b->logo)'), "Only brands with uploaded logos are filtered for display", $passed, $total);
// Explicit toggleStatus API test
$appleBrand = $brandRepo->findBySlug('apple');
if ($appleBrand) {
    // Untick explicitly
    $untickReq = new \App\Core\Request([], ['id' => $appleBrand->id, 'status' => 'inactive', 'is_active' => '0'], [], ['HTTP_ACCEPT' => 'application/json']);
    $untickResp = $adminCtrl->toggleStatus($untickReq);
    assertCondition($untickResp->getStatusCode() === 200, "toggleStatus explicit untick returns HTTP 200", $passed, $total);
    assertCondition($brandRepo->find((int)$appleBrand->id)->status === 'inactive', "Apple confirmed inactive in DB after explicit untick", $passed, $total);

    // Tick back explicitly
    $tickReq = new \App\Core\Request([], ['id' => $appleBrand->id, 'status' => 'active', 'is_active' => '1'], [], ['HTTP_ACCEPT' => 'application/json']);
    $tickResp = $adminCtrl->toggleStatus($tickReq);
    assertCondition($tickResp->getStatusCode() === 200, "toggleStatus explicit tick returns HTTP 200", $passed, $total);
    assertCondition($brandRepo->find((int)$appleBrand->id)->status === 'active', "Apple confirmed active in DB after explicit tick", $passed, $total);
}

// Verify Apple brand logo rendering on homepage
if ($appleBrand && !empty($appleBrand->logo)) {
    assertCondition(str_contains($homeHtml, htmlspecialchars(asset($appleBrand->logo))), "Apple brand logo is rendered in homepage showcase", $passed, $total);
}

// --------------------------------------------------------------------------
// TEST 5: Sequential Creation Ordering (Not A-to-Z Alphabetical)
// --------------------------------------------------------------------------
echo "\nTest 5: Sequential Creation Ordering for Categories and Brands\n";

// Test 5.1: Brands Ordering
$activeBrands = $brandRepo->getAllActive();
$brandIds = array_map(fn($b) => (int) $b->id, $activeBrands);
$sortedBrandIds = $brandIds;
sort($sortedBrandIds, SORT_NUMERIC);
assertCondition($brandIds === $sortedBrandIds, "Brands are ordered chronologically by sort_order ASC, id ASC (Apple before Samsung, etc., not alphabetical A-Z)", $passed, $total);

// Test 5.2: Categories Ordering
$catRepo = new \App\Repositories\CategoryRepository();
$featuredCats = $catRepo->getFeatured(12);
$catIds = array_map(fn($c) => (int) $c->id, $featuredCats);
$sortedCatIds = $catIds;
sort($sortedCatIds, SORT_NUMERIC);
assertCondition($catIds === $sortedCatIds, "Categories are ordered chronologically by sort_order ASC, id ASC (TV immediately after AC, Drone last, not alphabetical A-Z)", $passed, $total);


echo "\n======================================================\n";
echo " TEST RESULTS: {$passed} / {$total} PASSED\n";
echo "======================================================\n";

if ($passed === $total) {
    echo " [SUCCESS] All Brand and Navbar Search tests passed!\n";
    exit(0);
} else {
    echo " [FAILURE] Some tests failed.\n";
    exit(1);
}
