<?php

declare(strict_types=1);

/**
 * Step 11 Verification: Dynamic Specification Management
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
use App\Models\SpecificationField;
use App\Models\SpecificationGroup;
use App\Repositories\CategoryRepository;
use App\Repositories\SpecificationRepository;
use App\Services\CategoryService;
use App\Services\SpecificationService;

echo "======================================================\n";
echo " STEP 11: DYNAMIC PRODUCT SPECIFICATIONS TEST         \n";
echo "======================================================\n\n";

$db = Database::getConnection();

// Cleanup test leftovers
$db->exec("DELETE FROM `specification_groups` WHERE `name` LIKE 'Test %' OR `name` = 'Processor & Platform'");
$db->exec("DELETE FROM `products` WHERE `slug` LIKE 'test-spec-product%'");
$db->exec("DELETE FROM `categories` WHERE `slug` LIKE 'test-laptops%'");

$catService = new CategoryService();
$specService = new SpecificationService();

function makeAdminRequest(string $method, string $uri, array $post = []): Request {
    return new Request([], $post, [], [
        'REQUEST_METHOD' => $method,
        'REQUEST_URI' => $uri,
        'REMOTE_ADDR' => '127.0.0.1',
    ]);
}

// Ensure superadmin session
$adminUser = $db->query("SELECT * FROM `admins` WHERE `role` = 'superadmin' LIMIT 1")->fetch();
assert($adminUser !== false, 'Superadmin must exist');
$adminId = (int) $adminUser['id'];
Session::set('admin_id', $adminId);
Session::set('admin_name', $adminUser['name']);
Session::set('admin_role', $adminUser['role']);

// ----------------------------------------------------
// Setup: Test Category
// ----------------------------------------------------
$catRes = $catService->create([
    'name' => 'Test Laptops',
    'status' => 'active',
], $adminId);
assert($catRes['success'] === true, 'Test category creation must succeed');
$category = $catRes['data'];
$catId = (int) $category->id;

// ----------------------------------------------------
// Test 1: Create Specification Group (Category-Specific & Global)
// ----------------------------------------------------
echo "[1/8] Testing Specification Group Creation...\n";

// Category Specific Group
$groupRes = $specService->createGroup([
    'category_id' => $catId,
    'name' => 'Processor & Platform',
    'sort_order' => 1,
], $adminId);

assert($groupRes['success'] === true, 'Group creation must succeed');
$group = $groupRes['data'];
assert($group instanceof SpecificationGroup, 'Result must be SpecificationGroup');
assert($group->name === 'Processor & Platform', 'Group name must match');
assert((int)$group->category_id === $catId, 'Category ID must match');
assert($group->isGlobal() === false, 'Category-specific group is not global');

// Global Group
$globalGroupRes = $specService->createGroup([
    'name' => 'Test General Attributes',
    'sort_order' => 90,
], $adminId);
assert($globalGroupRes['success'] === true, 'Global group creation must succeed');
$globalGroup = $globalGroupRes['data'];
assert($globalGroup->isGlobal() === true, 'Global group isGlobal() must be true');

echo "  ✓ Category-specific and global specification groups created successfully\n";

// ----------------------------------------------------
// Test 2: Create Specification Fields with Diverse Data Types
// ----------------------------------------------------
echo "[2/8] Testing Specification Fields & Data Types (text, number, select, boolean)...\n";

$groupId = (int) $group->id;

// 1. Text Field
$f1 = $specService->createField([
    'group_id' => $groupId,
    'name' => 'Processor Model',
    'field_type' => 'text',
    'sort_order' => 1,
], $adminId);
assert($f1['success'] === true);
$fieldModel = $f1['data'];

// 2. Number Field with Unit
$f2 = $specService->createField([
    'group_id' => $groupId,
    'name' => 'Core Count',
    'field_type' => 'number',
    'unit' => 'Cores',
    'sort_order' => 2,
], $adminId);
assert($f2['success'] === true);
$fieldCores = $f2['data'];

// 3. Select Field with Options list
$f3 = $specService->createField([
    'group_id' => $groupId,
    'name' => 'RAM Type',
    'field_type' => 'select',
    'options' => 'DDR4, DDR5, LPDDR5',
    'unit' => null,
    'sort_order' => 3,
], $adminId);
assert($f3['success'] === true);
$fieldRam = $f3['data'];

// 4. Boolean Field
$f4 = $specService->createField([
    'group_id' => $groupId,
    'name' => 'Has Thunderbolt',
    'field_type' => 'boolean',
    'sort_order' => 4,
], $adminId);
assert($f4['success'] === true);
$fieldThunderbolt = $f4['data'];

echo "  ✓ Fields for text, number, select, and boolean data types created\n";

// ----------------------------------------------------
// Test 3: Select Field Options Parsing
// ----------------------------------------------------
echo "[3/8] Testing Select Options Parsing Helper...\n";
$options = $fieldRam->getOptionsList();
assert(is_array($options), 'Options must return array');
assert(count($options) === 3, 'Options should have 3 items');
assert($options[0] === 'DDR4' && $options[1] === 'DDR5' && $options[2] === 'LPDDR5', 'Options content mismatch');
echo "  ✓ Select options correctly parsed: [" . implode(', ', $options) . "]\n";

// ----------------------------------------------------
// Test 4: Dynamic Category Template Mapping
// ----------------------------------------------------
echo "[4/8] Testing Dynamic Template Fetch for Category...\n";
$template = $specService->getTemplateForCategory($catId);
assert(is_array($template), 'Template must return array');
assert(count($template) >= 2, 'Template must include both category-specific and global groups');

$foundLaptopGroup = false;
foreach ($template as $grp) {
    if ($grp['name'] === 'Processor & Platform') {
        $foundLaptopGroup = true;
        assert(count($grp['fields']) === 4, 'Processor group must contain 4 fields');
    }
}
assert($foundLaptopGroup, 'Category template must contain the assigned Processor group');
echo "  ✓ Category specification template correctly dynamically aggregated with fields\n";

// ----------------------------------------------------
// Test 5: Assign Specifications to a Product
// ----------------------------------------------------
echo "[5/8] Testing Product Specification Assignment & Values...\n";

// Create dummy test product
$sku = 'SPEC-PROD-' . uniqid();
$stmt = $db->prepare("INSERT INTO `products` (`category_id`, `name`, `slug`, `sku`, `price`, `stock`, `status`) 
                      VALUES (:cat, 'MacBook Pro 16 M3', :slug, :sku, 2499.00, 10, 'published')");
$stmt->execute([
    'cat' => $catId,
    'slug' => 'test-spec-product-' . uniqid(),
    'sku' => $sku,
]);
$productId = (int) $db->lastInsertId();

// Assign 4 specification values
$assignedRes = $specService->assignProductSpecifications($productId, [
    $fieldModel->id => 'Apple M3 Max',
    $fieldCores->id => '16',
    $fieldRam->id => 'LPDDR5',
    $fieldThunderbolt->id => '1',
], $adminId);

assert($assignedRes['success'] === true, 'Assigning product specs must succeed');
assert($assignedRes['data']['assigned_count'] === 4, 'Should assign 4 specs');

// Retrieve product specifications
$productSpecs = $specService->getProductSpecifications($productId);
assert(count($productSpecs) === 4, 'Product must have 4 specifications stored');

$specMap = [];
foreach ($productSpecs as $ps) {
    $specMap[$ps->field_name] = $ps->value;
}
assert($specMap['Processor Model'] === 'Apple M3 Max', 'Processor Model value mismatch');
assert($specMap['Core Count'] === '16', 'Core Count value mismatch');
assert($specMap['RAM Type'] === 'LPDDR5', 'RAM Type value mismatch');
assert($specMap['Has Thunderbolt'] === '1', 'Thunderbolt value mismatch');

echo "  ✓ Product technical specifications mapped, persisted, and retrieved successfully\n";

// ----------------------------------------------------
// Test 6: Field Update, Delete & Group Cascade
// ----------------------------------------------------
echo "[6/8] Testing Field Update, Delete & Cascade Integrity...\n";

// Update field
$updateFieldRes = $specService->updateField((int) $fieldModel->id, [
    'name' => 'CPU / Processor Model',
    'field_type' => 'text',
    'unit' => null,
], $adminId);
assert($updateFieldRes['success'] === true, 'Field update must succeed');
assert($updateFieldRes['data']->name === 'CPU / Processor Model', 'Field name should be updated');

// Delete a single field
$delFieldRes = $specService->deleteField((int) $fieldThunderbolt->id, $adminId);
assert($delFieldRes['success'] === true, 'Field deletion must succeed');
assert($specService->getField((int) $fieldThunderbolt->id) === null, 'Field must be removed');

// Delete global group
$delGrpRes = $specService->deleteGroup((int) $globalGroup->id, $adminId);
assert($delGrpRes['success'] === true, 'Group deletion must succeed');
assert($specService->getGroup((int) $globalGroup->id) === null, 'Group must be removed');

echo "  ✓ Field update, deletion, and group deletion verified\n";

// ----------------------------------------------------
// Test 7: Audit Logging in admin_logs (PRD Section 141)
// ----------------------------------------------------
echo "[7/8] Testing Admin Audit Logging in admin_logs...\n";
$specLogs = $db->query("SELECT * FROM `admin_logs` WHERE `target_type` = 'specification' ORDER BY `id` DESC")->fetchAll();
assert(count($specLogs) >= 4, 'Specification create, update, delete, and assign actions must be logged');
echo "  ✓ Specification events recorded in admin_logs (Found " . count($specLogs) . " log entries)\n";

// ----------------------------------------------------
// Test 8: HTTP Routes, Access Protection & Dynamic Category Endpoint
// ----------------------------------------------------
echo "[8/8] Testing HTTP Route Guards & Category JSON Endpoint...\n";

// Guest request to /admin/specifications -> redirect to /admin/login
Session::remove('admin_id');
$guestReq = makeAdminRequest('GET', '/admin/specifications');
$guestRes = $router->dispatch($guestReq);
assert($guestRes->isRedirect(), 'Guest cannot access specifications');
assert(str_contains($guestRes->getHeader('Location') ?? '', '/admin/login'), 'Guest must be redirected to /admin/login');

// Restore admin session
Session::set('admin_id', $adminId);
Session::set('admin_name', $adminUser['name']);
Session::set('admin_role', $adminUser['role']);

// GET /admin/specifications (200 OK)
$resIndex = $router->dispatch(makeAdminRequest('GET', '/admin/specifications'));
assert($resIndex->getStatusCode() === 200, 'GET /admin/specifications must return 200');
assert(str_contains($resIndex->getContent(), 'Dynamic Specifications'), 'View must contain Dynamic Specifications title');
assert(str_contains($resIndex->getContent(), 'Processor &amp; Platform') || str_contains($resIndex->getContent(), 'Processor & Platform'), 'View must list created group');

// GET /admin/specifications/groups/create (200 OK)
$resCreateGrp = $router->dispatch(makeAdminRequest('GET', '/admin/specifications/groups/create'));
assert($resCreateGrp->getStatusCode() === 200, 'GET group create must return 200');
assert(str_contains($resCreateGrp->getContent(), 'Create Specification Group'), 'View must render group form');

// GET /admin/specifications/category/{catId} (200 OK JSON)
$resCatApi = $router->dispatch(makeAdminRequest('GET', "/admin/specifications/category/{$catId}"));
assert($resCatApi->getStatusCode() === 200, 'GET category specs endpoint must return 200');
$jsonData = json_decode($resCatApi->getContent(), true);
assert(is_array($jsonData) && isset($jsonData['groups']), 'Endpoint must return JSON with groups');

echo "  ✓ All specification console views and dynamic JSON API endpoints rendered successfully\n";

// Cleanup test fixtures
$db->exec("DELETE FROM `products` WHERE `id` = {$productId}");
$db->exec("DELETE FROM `specification_groups` WHERE `id` = {$groupId}");
$db->exec("DELETE FROM `categories` WHERE `id` = {$catId}");

echo "\n======================================================\n";
echo "✓ ALL 8 STEP 11 DYNAMIC SPECIFICATION TESTS PASSED!\n";
echo "======================================================\n";
