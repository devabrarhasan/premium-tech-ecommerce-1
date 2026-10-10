<?php

declare(strict_types=1);

/**
 * Step 12 Verification: Admin Product Management with Specifications & Variants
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
use App\Models\Product;
use App\Repositories\BrandRepository;
use App\Repositories\CategoryRepository;
use App\Repositories\ProductRepository;
use App\Repositories\SpecificationRepository;
use App\Services\BrandService;
use App\Services\CategoryService;
use App\Services\ProductService;
use App\Services\SpecificationService;

echo "======================================================\n";
echo " STEP 12: ADMIN PRODUCT MANAGEMENT TEST SUITE         \n";
echo "======================================================\n\n";

$db = Database::getConnection();

// Cleanup test leftovers
$db->exec("DELETE FROM `products` WHERE `slug` LIKE 'test-prod-%' OR `name` LIKE 'Test Prod %' OR `sku` LIKE 'TEST-%'");
$db->exec("DELETE FROM `categories` WHERE `slug` LIKE 'test-prod-cat%'");
$db->exec("DELETE FROM `brands` WHERE `slug` LIKE 'test-prod-brand%'");
$db->exec("DELETE FROM `specification_groups` WHERE `name` LIKE 'Test Spec Group%'");

// Setup Admin Session
$adminUser = $db->query("SELECT * FROM `admins` WHERE `role` = 'superadmin' LIMIT 1")->fetch();
assert($adminUser !== false, 'Superadmin must exist');
$adminId = (int) $adminUser['id'];
Session::set('admin_id', $adminId);
Session::set('admin_name', $adminUser['name']);
Session::set('admin_role', $adminUser['role']);

$prodRepo = new ProductRepository();
$catRepo = new CategoryRepository();
$brandRepo = new BrandRepository();
$specRepo = new SpecificationRepository();

$catService = new CategoryService($catRepo);
$brandService = new BrandService($brandRepo);
$specService = new SpecificationService($specRepo, $catRepo);
$prodService = new ProductService($prodRepo, $catRepo, $brandRepo, $specRepo);

// Helper for HTTP requests
function makeTestRequest(string $method, string $uri, array $post = [], array $headers = []): Request {
    $server = [
        'REQUEST_METHOD' => $method,
        'REQUEST_URI' => $uri,
        'REMOTE_ADDR' => '127.0.0.1',
    ];
    foreach ($headers as $k => $v) {
        $server['HTTP_' . strtoupper(str_replace('-', '_', $k))] = $v;
    }
    return new Request([], $post, [], $server);
}

// ----------------------------------------------------
// Setup Fixtures: Category & Brand & Specs
// ----------------------------------------------------
$catRes = $catService->create(['name' => 'Test Prod Category', 'status' => 'active'], $adminId);
assert($catRes['success'] === true);
$categoryId = (int) $catRes['data']->id;

$brandRes = $brandService->create(['name' => 'Test Prod Brand', 'status' => 'active'], $adminId);
assert($brandRes['success'] === true);
$brandId = (int) $brandRes['data']->id;

$grpRes = $specService->createGroup([
    'category_id' => $categoryId,
    'name' => 'Test Spec Group Performance',
], $adminId);
assert($grpRes['success'] === true);
$groupId = (int) $grpRes['data']->id;

$fldRes = $specService->createField([
    'group_id' => $groupId,
    'name' => 'Processor Model',
    'field_type' => 'text',
], $adminId);
assert($fldRes['success'] === true);
$fieldId = (int) $fldRes['data']->id;

// ----------------------------------------------------
// Test 1: Product Model Pricing & Discount Calculations
// ----------------------------------------------------
echo "[1/9] Testing Product Model Pricing & Discount Helpers...\n";

$modelProd = new Product([
    'name' => 'Model Test Phone',
    'price' => 1000.00,
    'sale_price' => 799.00,
    'stock' => 3,
    'low_stock_threshold' => 5,
    'status' => 'published',
]);

assert($modelProd->hasDiscount() === true, 'Product should have discount');
assert($modelProd->effectivePrice() === 799.00, 'Effective price should be sale price');
assert($modelProd->discountPercent() === 20, 'Discount percent should be 20%');
assert($modelProd->isLowStock() === true, 'Stock 3 <= threshold 5 should be low stock');
assert($modelProd->isOutOfStock() === false, 'Stock 3 is not out of stock');
assert($modelProd->isPublished() === true, 'Status published should return true');

echo "  -> Pricing & discount helpers verified successfully.\n";

// ----------------------------------------------------
// Test 2: Product Creation with Auto-SKU & Inventory Sync
// ----------------------------------------------------
echo "[2/9] Testing Product Creation with Auto-SKU & Inventory Logging...\n";

$createPayload = [
    'name' => 'Test Prod Flagship Laptop',
    'category_id' => $categoryId,
    'brand_id' => $brandId,
    'price' => 1999.00,
    'sale_price' => 1799.00,
    'stock' => 15,
    'low_stock_threshold' => 4,
    'status' => 'published',
    'is_featured' => 1,
    'short_description' => 'Flagship laptop test short description',
    'description' => 'Flagship laptop test big detailed description',
    'warranty' => '2 Years AppleCare+',
    'images' => [
        'https://example.com/laptop-1.jpg',
        'https://example.com/laptop-2.jpg',
    ],
    'variants' => [
        [
            'name' => '32GB RAM / 1TB SSD',
            'sku' => 'TEST-VAR-32GB',
            'price' => 2299.00,
            'stock' => 8,
            'status' => 'active',
        ],
        [
            'name' => '64GB RAM / 2TB SSD',
            'sku' => 'TEST-VAR-64GB',
            'price' => 2799.00,
            'stock' => 7,
            'status' => 'active',
        ],
    ],
    'specifications' => [
        $fieldId => 'Apple M3 Max (16-core CPU)',
    ],
];

$res = $prodService->create($createPayload, $adminId);
assert($res['success'] === true, 'Product creation must succeed: ' . ($res['message'] ?? ''));
$createdProduct = $res['data']['product'];
$productId = (int) $createdProduct->id;

assert(!empty($createdProduct->sku), 'SKU should be auto-generated');
assert(str_starts_with($createdProduct->sku, 'TECH-'), 'Auto-SKU should start with TECH-');
assert($createdProduct->slug === 'test-prod-flagship-laptop', 'Slug should be generated correctly');
assert((float) $createdProduct->price === 1999.00, 'Price should be 1999.00');
assert((float) $createdProduct->sale_price === 1799.00, 'Sale price should be 1799.00');

// Verify inventory record created
$invStmt = $db->prepare("SELECT * FROM `inventory` WHERE `product_id` = :pid AND `variant_id` IS NULL");
$invStmt->execute(['pid' => $productId]);
$invRow = $invStmt->fetch(PDO::FETCH_ASSOC);
assert($invRow !== false, 'Inventory record must be created');
assert((int) $invRow['quantity'] === 15, 'Inventory quantity must be 15');
assert($invRow['status'] === 'in_stock', 'Inventory status must be in_stock');

// Verify inventory_logs
$logStmt = $db->prepare("SELECT * FROM `inventory_logs` WHERE `product_id` = :pid");
$logStmt->execute(['pid' => $productId]);
$invLog = $logStmt->fetch(PDO::FETCH_ASSOC);
assert($invLog !== false, 'Inventory log must be recorded');
assert($invLog['change_type'] === 'restock', 'Change type should be restock');
assert((int) $invLog['current_stock'] === 15, 'Current stock in log must be 15');

// Verify admin_logs
$adminLogStmt = $db->prepare("SELECT * FROM `admin_logs` WHERE `target_type` = 'product' AND `target_id` = :pid");
$adminLogStmt->execute(['pid' => $productId]);
$adminLog = $adminLogStmt->fetch(PDO::FETCH_ASSOC);
assert($adminLog !== false, 'Admin audit log must be recorded');

echo "  -> Product created with Auto-SKU '{$createdProduct->sku}', inventory synced, and audit logged.\n";

// ----------------------------------------------------
// Test 3: Gallery Images & Product Variants Synchronization
// ----------------------------------------------------
echo "[3/9] Testing Gallery Images & Product Variants Sync...\n";

$images = $prodRepo->getImages($productId);
assert(count($images) === 2, 'Should have 2 gallery images');
assert($images[0]->image_path === 'https://example.com/laptop-1.jpg');

$variants = $prodRepo->getVariants($productId);
assert(count($variants) === 2, 'Should have 2 variants');
assert($variants[0]->sku === 'TEST-VAR-32GB');
assert((float) $variants[0]->price === 2299.00);

// Verify specifications
$specs = $specRepo->getProductSpecifications($productId);
assert(count($specs) === 1, 'Should have 1 specification');
assert($specs[0]->value === 'Apple M3 Max (16-core CPU)');
assert($specs[0]->field_name === 'Processor Model');

echo "  -> Images, variants, and specifications verified successfully.\n";

// ----------------------------------------------------
// Test 4: Product Update & Stock Adjustment Logging
// ----------------------------------------------------
echo "[4/9] Testing Product Update & Stock Adjustment Logging...\n";

$updatePayload = [
    'name' => 'Test Prod Flagship Laptop M3 Max Ultra',
    'price' => 1899.00,
    'sale_price' => null, // Remove sale price
    'stock' => 3, // Reduced to low stock!
    'low_stock_threshold' => 5,
    'category_id' => $categoryId,
    'brand_id' => $brandId,
];

$updRes = $prodService->update($productId, $updatePayload, $adminId);
assert($updRes['success'] === true, 'Product update must succeed: ' . ($updRes['message'] ?? ''));

// Verify updated product
$updated = $prodRepo->find($productId);
assert((float) $updated->price === 1899.00);
assert($updated->sale_price === null);
assert((int) $updated->stock === 3);

// Verify inventory updated to low_stock status
$invStmt->execute(['pid' => $productId]);
$updInv = $invStmt->fetch(PDO::FETCH_ASSOC);
assert((int) $updInv['quantity'] === 3);
assert($updInv['status'] === 'low_stock', 'Status should be low_stock for qty 3 <= threshold 5');

// Verify inventory log recorded the adjustment
$allLogs = $db->query("SELECT * FROM `inventory_logs` WHERE `product_id` = {$productId} ORDER BY `id` DESC")->fetchAll();
assert(count($allLogs) >= 2, 'Should have at least 2 inventory logs');
$latestLog = $allLogs[0];
assert($latestLog['change_type'] === 'adjustment');
assert((int) $latestLog['quantity_change'] === -12); // 15 down to 3 = -12
assert((int) $latestLog['current_stock'] === 3);

echo "  -> Product updated, stock reduced from 15 to 3, low_stock status verified, adjustment logged.\n";

// ----------------------------------------------------
// Test 5: Validation Rules (Price, Sale Price, SKU Collisions)
// ----------------------------------------------------
echo "[5/9] Testing Validation Rules (Sale Price >= Price, Duplicate SKU)...\n";

// Test sale price >= price rejection
$badPriceRes = $prodService->create([
    'name' => 'Bad Price Product',
    'price' => 100.00,
    'sale_price' => 150.00, // Invalid: sale price must be < regular price
], $adminId);
assert($badPriceRes['success'] === false, 'Sale price >= price must fail');
assert($badPriceRes['code'] === 422);

// Test duplicate SKU rejection
$dupSkuRes = $prodService->create([
    'name' => 'Duplicate SKU Product',
    'sku' => $createdProduct->sku, // already exists
    'price' => 500.00,
], $adminId);
assert($dupSkuRes['success'] === false, 'Duplicate SKU must fail');
assert($dupSkuRes['code'] === 422);

echo "  -> Validation rules verified successfully.\n";

// ----------------------------------------------------
// Test 6: Commercial 50-Product Limit Cap Enforcement
// ----------------------------------------------------
echo "[6/9] Testing Commercial 50-Product Limit Cap Enforcement...\n";

// Check initial limit status
$limitStatus = $prodService->getCommercialLimitStatus();
$initialActive = $limitStatus['active_count'];
echo "  -> Current active products: {$initialActive} / 50\n";

// Insert dummy active products to reach exactly 50 active products
$neededToReach50 = 50 - $initialActive;
$dummyIds = [];

if ($neededToReach50 > 0) {
    echo "  -> Seeding {$neededToReach50} dummy products to reach 50 commercial limit...\n";
    $insStmt = $db->prepare(
        "INSERT INTO `products` (`name`, `slug`, `sku`, `price`, `stock`, `status`)
         VALUES (:name, :slug, :sku, 100.00, 10, 'published')"
    );

    for ($i = 1; $i <= $neededToReach50; $i++) {
        $dummySku = 'TEST-DUMMY-' . strtoupper(bin2hex(random_bytes(4)));
        $dummySlug = 'test-prod-dummy-' . $i . '-' . bin2hex(random_bytes(3));
        $insStmt->execute([
            'name' => "Test Prod Dummy {$i}",
            'slug' => $dummySlug,
            'sku' => $dummySku,
        ]);
        $dummyIds[] = (int) $db->lastInsertId();
    }
}

// Verify active count is now exactly 50
$activeAfterFill = $prodRepo->countActiveProducts();
assert($activeAfterFill >= 50, "Active products count ({$activeAfterFill}) should be >= 50");

// Now try to create a 51st active product
$attempt51 = $prodService->create([
    'name' => 'Test Product 51 Over Limit',
    'price' => 299.00,
    'status' => 'published',
], $adminId);

assert($attempt51['success'] === false, 'Creating 51st product must be blocked');
assert($attempt51['code'] === 422, 'Response code must be 422');
assert(str_contains($attempt51['message'], 'Commercial catalog limit reached'), 'Must mention commercial limit');
echo "  -> 51st active product successfully blocked: '{$attempt51['message']}'\n";

// Try creating an archived product (should be allowed because it doesn't count towards active limit)
$archivedProdRes = $prodService->create([
    'name' => 'Test Product Archived Over Limit',
    'category_id' => $categoryId,
    'price' => 299.00,
    'short_description' => 'Archived test short',
    'description' => 'Archived test detailed description',
    'stock' => 10,
    'status' => 'archived',
    'images' => ['https://example.com/archived.jpg'],
], $adminId);
assert($archivedProdRes['success'] === true, 'Archived product creation must be allowed');
$archivedId = (int) $archivedProdRes['data']['product']->id;
$dummyIds[] = $archivedId;

// Now try to activate the archived product while at 50 limit -> must be blocked
$activateRes = $prodService->toggleStatus($archivedId, 'published', $adminId);
assert($activateRes['success'] === false, 'Activating archived product over limit must be blocked');
assert($activateRes['code'] === 422);

// Clean up dummy products to restore realistic state
if (!empty($dummyIds)) {
    $inList = implode(',', $dummyIds);
    $db->exec("DELETE FROM `inventory` WHERE `product_id` IN ({$inList})");
    $db->exec("DELETE FROM `inventory_logs` WHERE `product_id` IN ({$inList})");
    $db->exec("DELETE FROM `products` WHERE `id` IN ({$inList})");
}

echo "  -> Commercial 50-product cap strictly verified and enforced.\n";

// ----------------------------------------------------
// Test 7: Soft-Archive Product (Freeing Up Commercial Slot)
// ----------------------------------------------------
echo "[7/9] Testing Soft Deletion / Archiving...\n";

$delRes = $prodService->delete($productId, $adminId);
assert($delRes['success'] === true, 'Archiving must succeed');

$archivedProduct = $prodRepo->find($productId);
assert($archivedProduct !== null, 'Product row must still exist for order snapshots');
assert($archivedProduct->status === 'archived', 'Status must be archived');
assert($archivedProduct->isArchived() === true);

echo "  -> Product safely archived; order snapshot data preserved.\n";

// ----------------------------------------------------
// Test 8: HTTP Controller Routes & Admin Views
// ----------------------------------------------------
echo "[8/9] Testing HTTP Controller Endpoints & Views...\n";

$prodController = new \App\Controllers\Admin\ProductController(
    $prodService,
    $catService,
    $brandService,
    $specRepo
);

// 1. GET /admin/products (Catalog Index)
$indexReq = makeTestRequest('GET', '/admin/products');
$indexResp = $prodController->index($indexReq);
assert($indexResp->getStatusCode() === 200, 'Products index page must return 200');
assert(str_contains($indexResp->getContent(), 'Products Catalog'), 'Index view must render title');
assert(str_contains($indexResp->getContent(), 'Commercial Catalog Capacity'), 'Index view must render commercial meter');

// 2. GET /admin/products/create (Form View)
$createReq = makeTestRequest('GET', '/admin/products/create');
$createResp = $prodController->create($createReq);
assert($createResp->getStatusCode() === 200, 'Create form must return 200');
assert(str_contains($createResp->getContent(), 'Add New Tech Product'), 'Form must render create title');

// 3. POST /admin/products (AJAX store)
$storeReq = makeTestRequest('POST', '/admin/products', [
    'name' => 'Test Router Laptop Pro',
    'price' => 1299.00,
    'status' => 'draft',
    'category_id' => $categoryId,
    'short_description' => 'Test router laptop pro short description',
    'description' => 'Test router laptop pro detailed description',
    'stock' => 10,
    'images' => ['https://example.com/laptop-pro.jpg'],
], ['X-Requested-With' => 'XMLHttpRequest']);

$storeResp = $prodController->store($storeReq);
assert($storeResp->getStatusCode() === 201, 'AJAX store should return 201');
$storeJson = json_decode($storeResp->getContent(), true);
assert($storeJson['success'] === true);
$routerProdId = (int) $storeJson['data']['product']['id'];

// 4. GET /admin/products/{id}/edit
$editReq = makeTestRequest('GET', "/admin/products/{$routerProdId}/edit");
$editResp = $prodController->edit($editReq, $routerProdId);
assert($editResp->getStatusCode() === 200, 'Edit form must return 200');
assert(str_contains($editResp->getContent(), 'Test Router Laptop Pro'), 'Edit form must contain product name');

// 5. GET /admin/products/category-specs/{id} (AJAX specs loader)
$specsReq = makeTestRequest('GET', "/admin/products/category-specs/{$categoryId}");
$specsResp = $prodController->categorySpecs($specsReq, $categoryId);
assert($specsResp->getStatusCode() === 200, 'Category specs endpoint must return 200');
$specsJson = json_decode($specsResp->getContent(), true);
assert($specsJson['success'] === true);
assert(count($specsJson['template']) >= 1, 'Template must return groups');

echo "  -> HTTP endpoints and views rendered with 200/201 status.\n";

// ----------------------------------------------------
// Test 9: Cleanup
// ----------------------------------------------------
echo "[9/9] Cleaning up test fixtures...\n";

$db->exec("DELETE FROM `inventory_logs` WHERE `product_id` IN ({$productId}, {$routerProdId})");
$db->exec("DELETE FROM `inventory` WHERE `product_id` IN ({$productId}, {$routerProdId})");
$db->exec("DELETE FROM `product_specifications` WHERE `product_id` IN ({$productId}, {$routerProdId})");
$db->exec("DELETE FROM `product_variants` WHERE `product_id` IN ({$productId}, {$routerProdId})");
$db->exec("DELETE FROM `product_images` WHERE `product_id` IN ({$productId}, {$routerProdId})");
$db->exec("DELETE FROM `products` WHERE `id` IN ({$productId}, {$routerProdId})");
$db->exec("DELETE FROM `specification_fields` WHERE `id` = {$fieldId}");
$db->exec("DELETE FROM `specification_groups` WHERE `id` = {$groupId}");
$db->exec("DELETE FROM `categories` WHERE `id` = {$categoryId}");
$db->exec("DELETE FROM `brands` WHERE `id` = {$brandId}");

echo "  -> Test fixtures cleaned up.\n\n";

echo "======================================================\n";
echo " ALL STEP 12 PRODUCT MANAGEMENT TESTS PASSED!         \n";
echo "======================================================\n";
