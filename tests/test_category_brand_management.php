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
$db->exec("DELETE FROM `brands` WHERE `slug` LIKE 'apple%'");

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
// Test 1: Category Creation & Hierarchy (Parent & Subcategory)
// ----------------------------------------------------
echo "[1/8] Testing Category Creation & Hierarchy...\n";

// Root Category
$rootResult = $catService->create([
    'name' => 'Laptops & Computers',
    'description' => 'High performance computing devices',
    'sort_order' => 1,
    'status' => 'active',
    'is_featured' => 1,
], $adminId);

assert($rootResult['success'] === true, 'Root category creation must succeed');
$rootCat = $rootResult['data'];
assert($rootCat instanceof Category, 'Result must return Category model');
assert($rootCat->slug === 'laptops-computers', 'Root slug must be auto-generated correctly');
assert($rootCat->isSubcategory() === false, 'Root category should not be subcategory');
assert($rootCat->isActive() === true, 'Root category should be active');
assert($rootCat->isFeatured() === true, 'Root category should be featured');

// Subcategory with Parent ID
$subResult = $catService->create([
    'parent_id' => $rootCat->id,
    'name' => 'Gaming Laptops',
    'description' => 'Dedicated GPU gaming rigs',
    'sort_order' => 2,
    'status' => 'active',
], $adminId);

assert($subResult['success'] === true, 'Subcategory creation must succeed');
$subCat = $subResult['data'];
assert((int) $subCat->parent_id === (int) $rootCat->id, 'Subcategory parent_id must link to root');
assert($subCat->isSubcategory() === true, 'Subcategory isSubcategory() must return true');

echo "  ✓ Root and subcategory hierarchy created successfully\n";

// ----------------------------------------------------
// Test 2: Category Slug Uniqueness Guarantee
// ----------------------------------------------------
echo "[2/8] Testing Category Slug Uniqueness Auto-Increment...\n";
$duplicateResult = $catService->create([
    'name' => 'Gaming Laptops', // Exact same name
    'parent_id' => $rootCat->id,
], $adminId);

assert($duplicateResult['success'] === true, 'Category with duplicate title must succeed with auto-incremented slug');
$dupCat = $duplicateResult['data'];
assert($dupCat->slug === 'gaming-laptops-1', "Duplicate slug should be 'gaming-laptops-1', got '{$dupCat->slug}'");
echo "  ✓ Unique slug generation handled collision correctly ({$dupCat->slug})\n";

// ----------------------------------------------------
// Test 3: Cyclical Hierarchy Prevention & Category Update
// ----------------------------------------------------
echo "[3/8] Testing Category Update & Cyclical Dependency Block...\n";

// Attempt to set category as its own parent
$cycleResult = $catService->update((int) $rootCat->id, [
    'name' => 'Laptops & Computers',
    'parent_id' => $rootCat->id,
], $adminId);
assert($cycleResult['success'] === false, 'Category cannot set itself as its own parent');
assert($cycleResult['code'] === 422, 'Cycle error must return 422');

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

echo "  ✓ Self-parenting cyclics blocked and valid update confirmed\n";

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
    'name' => 'Apple Inc',
    'website' => 'https://www.apple.com',
    'description' => 'Think Different. Premium consumer electronics.',
    'status' => 'active',
    'is_featured' => 1,
    'sort_order' => 1,
], $adminId);

assert($brandResult['success'] === true, 'Brand creation must succeed');
$brand = $brandResult['data'];
assert($brand instanceof Brand, 'Result must return Brand model');
assert($brand->slug === 'apple-inc', "Brand slug must be 'apple-inc', got '{$brand->slug}'");
assert($brand->isActive() === true, 'Brand should be active');
assert($brand->isFeatured() === true, 'Brand should be featured');

// Brand Duplicate Collision
$dupBrandResult = $brandService->create([
    'name' => 'Apple Inc',
], $adminId);
assert($dupBrandResult['success'] === true, 'Duplicate brand name must succeed with incremented slug');
$dupBrand = $dupBrandResult['data'];
assert($dupBrand->slug === 'apple-inc-1', "Brand duplicate slug should be 'apple-inc-1', got '{$dupBrand->slug}'");

// Brand Update
$updateBrand = $brandService->update((int) $brand->id, [
    'name' => 'Apple',
    'website' => 'https://www.apple.com/mac',
    'status' => 'active',
], $adminId);
assert($updateBrand['success'] === true, 'Brand update must succeed');
$brand = $updateBrand['data'];
assert($brand->name === 'Apple', 'Brand name should be Apple');
assert($brand->slug === 'apple', 'Brand slug should be updated to apple');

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

// Guest request to /admin/brands -> redirect to /admin/login
$guestBrandReq = makeAdminRequest('GET', '/admin/brands');
$guestBrandRes = $router->dispatch($guestBrandReq);
assert($guestBrandRes->isRedirect(), 'Guest cannot access /admin/brands');
assert(str_contains($guestBrandRes->getHeader('Location') ?? '', '/admin/login'), 'Guest redirected to /admin/login');

echo "  ✓ Unauthenticated access safely blocked with 302 redirects\n";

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
assert(str_contains($resCatCreate->getContent(), 'Create New Category'), 'View must contain category form');
assert(str_contains($resCatCreate->getContent(), 'csrf_token'), 'Category form must include CSRF field');

// GET /admin/brands
$resBrandIndex = $router->dispatch(makeAdminRequest('GET', '/admin/brands'));
assert($resBrandIndex->getStatusCode() === 200, 'GET /admin/brands must return 200');
assert(str_contains($resBrandIndex->getContent(), 'Brands'), 'View must contain Brands header');
assert(str_contains($resBrandIndex->getContent(), 'Apple'), 'View must list created brand');

// GET /admin/brands/create
$resBrandCreate = $router->dispatch(makeAdminRequest('GET', '/admin/brands/create'));
assert($resBrandCreate->getStatusCode() === 200, 'GET /admin/brands/create must return 200');
assert(str_contains($resBrandCreate->getContent(), 'Create New Brand'), 'View must contain brand form');

echo "  ✓ All category and brand admin views rendered successfully\n";

// Cleanup test records
$db->exec("DELETE FROM `categories` WHERE `id` IN ({$rootCat->id}, {$subCat->id})");
$db->exec("DELETE FROM `brands` WHERE `id` = {$brand->id}");

// Restore seeded catalog so subsequent test suites have full catalog data
require_once ROOT_PATH . '/database/seeders/CatalogSeeder.php';
$catalogSeeder = new \CatalogSeeder();
$catalogSeeder->run($db);

echo "\n======================================================\n";
echo "✓ ALL 8 STEP 10 CATEGORY & BRAND TESTS PASSED!\n";
echo "======================================================\n";
