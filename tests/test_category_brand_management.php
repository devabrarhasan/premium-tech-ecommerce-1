<?php

declare(strict_types=1);

/**
 * Step 10 Verification: Admin Categories & Brands Management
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
use App\Core\Session;
use App\Models\Brand;
use App\Models\Category;
use App\Repositories\BrandRepository;
use App\Repositories\CategoryRepository;
use App\Services\BrandService;
use App\Services\CategoryService;

echo "======================================================\n";
echo " STEP 10: ADMIN CATEGORIES & BRANDS MANAGEMENT TEST   \n";
echo "======================================================\n\n";

$db = Database::getConnection();

// Clean up any test leftovers
$db->exec("DELETE FROM `categories` WHERE `slug` LIKE 'laptops%' OR `slug` LIKE 'gaming%'");
$db->exec("DELETE FROM `brands` WHERE `slug` LIKE 'testbrand%'");

$catRepo = new CategoryRepository();
$brandRepo = new BrandRepository();
$catService = new CategoryService($catRepo);
$brandService = new BrandService($brandRepo);

function makeAdminRequest(string $method, string $uri, array $post = []): Request {
    return new Request([], $post, [], [
        'REQUEST_METHOD' => $method,
        'REQUEST_URI' => $uri,
        'REMOTE_ADDR' => '127.0.0.1',
    ]);
}

// Ensure admin session for tests
$adminUser = $db->query("SELECT * FROM `admins` WHERE `role` = 'superadmin' LIMIT 1")->fetch();
assert($adminUser !== false, 'Superadmin must exist for audit logs');
$adminId = (int) $adminUser['id'];
Session::set('admin_id', $adminId);
Session::set('admin_name', $adminUser['name']);
Session::set('admin_role', $adminUser['role']);

// ----------------------------------------------------
// Test 1: Flat Main Category Creation
// ----------------------------------------------------
echo "[1/8] Testing Flat Main Category Creation...\n";

// Main Category
$rootResult = $catService->create([
    'name' => 'Laptops & Computers',
    'description' => 'High performance computing devices',
    'sort_order' => 1,
    'status' => 'active',
    'is_featured' => 1,
], $adminId);

assert($rootResult['success'] === true, 'Category creation must succeed');
$rootCat = $rootResult['data'];
assert($rootCat instanceof Category, 'Result must return Category model');
assert($rootCat->slug === 'laptops-computers', 'Root slug must be auto-generated correctly');
assert($rootCat->parent_id === null, 'Category parent_id must always be null in flat architecture');
assert($rootCat->isSubcategory() === false, 'Category isSubcategory() must always return false');
assert($rootCat->isActive() === true, 'Category should be active');
assert($rootCat->isFeatured() === true, 'Category should be featured');

// Second Main Category (flat)
$subResult = $catService->create([
    'name' => 'Gaming Laptops',
    'description' => 'Dedicated GPU gaming rigs',
    'sort_order' => 2,
    'status' => 'active',
], $adminId);

assert($subResult['success'] === true, 'Second category creation must succeed');
$subCat = $subResult['data'];
assert($subCat->parent_id === null, 'All categories must have parent_id = null');
assert($subCat->isSubcategory() === false, 'isSubcategory() must return false');

echo "  ✓ Flat main categories created successfully\n";

// ----------------------------------------------------
// Test 2: Category Slug Uniqueness Guarantee
// ----------------------------------------------------
echo "[2/8] Testing Category Slug Uniqueness Auto-Increment...\n";
$duplicateResult = $catService->create([
    'name' => 'Gaming Laptops', // Exact same name
], $adminId);

assert($duplicateResult['success'] === true, 'Category with duplicate title must succeed with auto-incremented slug');
$dupCat = $duplicateResult['data'];
assert($dupCat->slug === 'gaming-laptops-1', "Duplicate slug should be 'gaming-laptops-1', got '{$dupCat->slug}'");
echo "  ✓ Unique slug generation handled collision correctly ({$dupCat->slug})\n";

// ----------------------------------------------------
// Test 3: Flat Category Update
// ----------------------------------------------------
echo "[3/8] Testing Category Update in Flat System...\n";

// Valid Update
$updateResult = $catService->update((int) $rootCat->id, [
    'name' => 'Laptops & Ultrabooks',
    'description' => 'Updated computing collection',
    'sort_order' => 5,
    'status' => 'active',
], $adminId);
assert($updateResult['success'] === true, 'Valid category update must succeed');
$updatedCat = $updateResult['data'];
assert($updatedCat->name === 'Laptops & Ultrabooks', 'Category name should be updated');
assert($updatedCat->slug === 'laptops-ultrabooks', 'Category slug should be updated');
assert($updatedCat->parent_id === null, 'Category parent_id must remain null');

echo "  ✓ Valid category update confirmed in flat system\n";

// ----------------------------------------------------
// Test 4: Category Status Toggle & Deletion
// ----------------------------------------------------
echo "[4/8] Testing Category Status Toggle & Safe Deletion...\n";

// Toggle status: active -> inactive -> active
$toggle1 = $catService->toggleStatus((int) $dupCat->id, $adminId);
assert($toggle1['success'] === true, 'Toggle status must succeed');
assert($toggle1['data']->status === 'inactive', 'Status should be inactive');

$toggle2 = $catService->toggleStatus((int) $dupCat->id, $adminId);
assert($toggle2['data']->status === 'active', 'Status should toggle back to active');

// Delete duplicate category
$delDup = $catService->delete((int) $dupCat->id, $adminId);
assert($delDup['success'] === true, 'Delete category must succeed');
assert($catRepo->find((int) $dupCat->id) === null, 'Deleted category must no longer exist');

echo "  ✓ Status toggle and category deletion verified\n";

// ----------------------------------------------------
// Test 5: Brand Creation, Auto-Slug & Update
// ----------------------------------------------------
echo "[5/8] Testing Brand Creation, Unique Slugs & Update...\n";

$brandResult = $brandService->create([
    'name' => 'TestBrand Inc',
    'website' => 'https://www.testbrand.com',
    'description' => 'Think Different. Premium consumer electronics.',
    'status' => 'active',
    'is_featured' => 1,
    'sort_order' => 1,
], $adminId);

assert($brandResult['success'] === true, 'Brand creation must succeed');
$brand = $brandResult['data'];
assert($brand instanceof Brand, 'Result must return Brand model');
assert($brand->slug === 'testbrand-inc', "Brand slug must be 'testbrand-inc', got '{$brand->slug}'");
assert($brand->isActive() === true, 'Brand should be active');
assert($brand->isFeatured() === true, 'Brand should be featured');

// Brand Duplicate Collision
$dupBrandResult = $brandService->create([
    'name' => 'TestBrand Inc',
], $adminId);
assert($dupBrandResult['success'] === true, 'Duplicate brand name must succeed with incremented slug');
$dupBrand = $dupBrandResult['data'];
assert($dupBrand->slug === 'testbrand-inc-1', "Brand duplicate slug should be 'testbrand-inc-1', got '{$dupBrand->slug}'");

// Brand Update
$updateBrand = $brandService->update((int) $brand->id, [
    'name' => 'TestBrand',
    'website' => 'https://www.testbrand.com/pro',
    'status' => 'active',
], $adminId);
assert($updateBrand['success'] === true, 'Brand update must succeed');
$brand = $updateBrand['data'];
assert($brand->name === 'TestBrand', 'Brand name should be TestBrand');
assert($brand->slug === 'testbrand', 'Brand slug should be updated to testbrand');

// Brand Status Toggle & Clean Delete
$toggleBrand = $brandService->toggleStatus((int) $dupBrand->id, $adminId);
assert($toggleBrand['data']->status === 'inactive', 'Brand status toggle must work');
$delBrand = $brandService->delete((int) $dupBrand->id, $adminId);
assert($delBrand['success'] === true, 'Brand delete must succeed');

echo "  ✓ Brand CRUD, auto-slug collision handling, and status toggles confirmed\n";

// ----------------------------------------------------
// Test 6: Audit Logging in admin_logs (PRD Section 141)
// ----------------------------------------------------
echo "[6/8] Testing Category and Brand Admin Audit Logging...\n";
$catLogs = $db->query("SELECT * FROM `admin_logs` WHERE `target_type` = 'category' ORDER BY `id` DESC")->fetchAll();
assert(count($catLogs) >= 3, 'Category create, update, delete actions must be logged in admin_logs');

$brandLogs = $db->query("SELECT * FROM `admin_logs` WHERE `target_type` = 'brand' ORDER BY `id` DESC")->fetchAll();
assert(count($brandLogs) >= 3, 'Brand create, update, delete actions must be logged in admin_logs');
echo "  ✓ Audit logs correctly recorded in admin_logs table for both categories and brands\n";

// ----------------------------------------------------
// Test 7: HTTP Route Guards & Access Control
// ----------------------------------------------------
echo "[7/8] Testing HTTP Route Protection via AdminAuthMiddleware...\n";

// Guest request to /admin/categories -> redirect to /admin/login
Session::remove('admin_id');
$guestCatReq = makeAdminRequest('GET', '/admin/categories');
$guestCatRes = $router->dispatch($guestCatReq);
assert($guestCatRes->isRedirect(), 'Guest cannot access /admin/categories');
assert(str_contains($guestCatRes->getHeader('Location') ?? '', '/admin/login'), 'Guest redirected to /admin/login');

// Request to removed /admin/brands -> 404 Not Found
$removedBrandReq = makeAdminRequest('GET', '/admin/brands');
$removedBrandRes = $router->dispatch($removedBrandReq);
assert($removedBrandRes->getStatusCode() === 404, 'GET /admin/brands must return 404 since route was removed');

echo "  ✓ Unauthenticated access safely blocked and removed route returns 404\n";

// ----------------------------------------------------
// Test 8: Admin Console Views & Forms Render (200 OK)
// ----------------------------------------------------
echo "[8/8] Testing Admin Console Views & Templates...\n";

// Restore admin session
Session::set('admin_id', $adminId);
Session::set('admin_name', $adminUser['name']);
Session::set('admin_role', $adminUser['role']);

// GET /admin/categories
$resCatIndex = $router->dispatch(makeAdminRequest('GET', '/admin/categories'));
assert($resCatIndex->getStatusCode() === 200, 'GET /admin/categories must return 200');
assert(str_contains($resCatIndex->getContent(), 'Categories'), 'View must contain Categories header');
assert(str_contains($resCatIndex->getContent(), 'Laptops &amp; Ultrabooks') || str_contains($resCatIndex->getContent(), 'Laptops & Ultrabooks'), 'View must list created category');

// GET /admin/categories/create
$resCatCreate = $router->dispatch(makeAdminRequest('GET', '/admin/categories/create'));
assert($resCatCreate->getStatusCode() === 200, 'GET /admin/categories/create must return 200');
assert(str_contains($resCatCreate->getContent(), 'Add New Category') || str_contains($resCatCreate->getContent(), 'Create New Category'), 'View must contain category form');
assert(str_contains($resCatCreate->getContent(), 'csrf_token'), 'Category form must include CSRF field');

echo "  ✓ Category admin views rendered successfully\n";

// Cleanup test records
$db->exec("DELETE FROM `categories` WHERE `id` IN ({$rootCat->id}, {$subCat->id})");
$db->exec("DELETE FROM `brands` WHERE `id` = {$brand->id}");

echo "\n======================================================\n";
echo "✓ ALL 8 STEP 10 CATEGORY & BRAND TESTS PASSED!\n";
echo "======================================================\n";
