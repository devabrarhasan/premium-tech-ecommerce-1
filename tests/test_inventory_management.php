<?php

declare(strict_types=1);

/**
 * Step 13 Verification: Admin Inventory Management with Low Stock Alerts & Adjustment Logs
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
use App\Models\Inventory;
use App\Models\InventoryLog;
use App\Repositories\InventoryRepository;
use App\Repositories\ProductRepository;
use App\Services\InventoryService;
use App\Services\ProductService;

echo "======================================================\n";
echo " STEP 13: ADMIN INVENTORY MANAGEMENT TEST SUITE       \n";
echo "======================================================\n\n";

$db = Database::getConnection();

// Cleanup test leftovers
$db->exec("DELETE FROM `products` WHERE `slug` LIKE 'test-inv-%' OR `sku` LIKE 'INV-%'");

// Setup Admin Session
$adminUser = $db->query("SELECT * FROM `admins` WHERE `role` = 'superadmin' LIMIT 1")->fetch();
assert($adminUser !== false, 'Superadmin must exist');
$adminId = (int) $adminUser['id'];
Session::set('admin_id', $adminId);
Session::set('admin_name', $adminUser['name']);
Session::set('admin_role', $adminUser['role']);

$prodRepo = new ProductRepository();
$invRepo = new InventoryRepository();
$invService = new InventoryService($invRepo, $prodRepo);
$prodService = new ProductService($prodRepo);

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
// Setup Fixtures: Create 3 Test Products (In Stock, Low Stock, Out of Stock)
// ----------------------------------------------------
// Product 1: In Stock (25 units, threshold 5)
$p1Res = $prodService->create([
    'name' => 'Test Inv Phone Pro',
    'sku' => 'INV-PHONE-01',
    'price' => 999.00,
    'stock' => 25,
    'low_stock_threshold' => 5,
    'status' => 'published',
], $adminId);
assert($p1Res['success'] === true);
$p1 = $p1Res['data']['product'];
$p1Id = (int) $p1->id;

// Product 2: Low Stock (4 units, threshold 5)
$p2Res = $prodService->create([
    'name' => 'Test Inv Tablet Air',
    'sku' => 'INV-TAB-02',
    'price' => 599.00,
    'stock' => 4,
    'low_stock_threshold' => 5,
    'status' => 'published',
], $adminId);
assert($p2Res['success'] === true);
$p2 = $p2Res['data']['product'];
$p2Id = (int) $p2->id;

// Product 3: Out of Stock (0 units, threshold 5)
$p3Res = $prodService->create([
    'name' => 'Test Inv Watch Ultra',
    'sku' => 'INV-WATCH-03',
    'price' => 399.00,
    'stock' => 0,
    'low_stock_threshold' => 5,
    'status' => 'out_of_stock',
], $adminId);
assert($p3Res['success'] === true);
$p3 = $p3Res['data']['product'];
$p3Id = (int) $p3->id;

// ----------------------------------------------------
// Test 1: Inventory Model Status Helpers
// ----------------------------------------------------
echo "[1/8] Testing Inventory Model Status Helpers...\n";

$invIn = new Inventory(['quantity' => 20, 'low_stock_threshold' => 5, 'status' => 'in_stock']);
assert($invIn->isInStock() === true);
assert($invIn->isLowStock() === false);
assert($invIn->isOutOfStock() === false);

$invLow = new Inventory(['quantity' => 4, 'low_stock_threshold' => 5, 'status' => 'low_stock']);
assert($invLow->isInStock() === false);
assert($invLow->isLowStock() === true);
assert($invLow->isOutOfStock() === false);

$invOut = new Inventory(['quantity' => 0, 'low_stock_threshold' => 5, 'status' => 'out_of_stock']);
assert($invOut->isInStock() === false);
assert($invOut->isLowStock() === false);
assert($invOut->isOutOfStock() === true);

$logModel = new InventoryLog(['quantity_change' => 10]);
assert($logModel->isAddition() === true);
assert($logModel->formattedChange() === '+10');

$logModelNeg = new InventoryLog(['quantity_change' => -5]);
assert($logModelNeg->isAddition() === false);
assert($logModelNeg->formattedChange() === '-5');

echo "  -> Inventory & log model helpers verified successfully.\n";

// ----------------------------------------------------
// Test 2: Inventory Overview KPI Statistics
// ----------------------------------------------------
echo "[2/8] Testing Inventory KPI Overview Statistics...\n";

$stats = $invService->getStockStats();
assert($stats['total_items'] >= 3, 'Total items should count at least 3 test products');
assert($stats['in_stock_count'] >= 1, 'In stock count should be >= 1');
assert($stats['low_stock_count'] >= 1, 'Low stock count should be >= 1');
assert($stats['out_of_stock_count'] >= 1, 'Out of stock count should be >= 1');
assert($stats['total_units'] >= 29, 'Total units should sum quantities (25+4+0=29)');

echo "  -> KPI statistics aggregated accurately: In-Stock: {$stats['in_stock_count']}, Low-Stock: {$stats['low_stock_count']}, Out-of-Stock: {$stats['out_of_stock_count']}, Total Units: {$stats['total_units']}.\n";

// ----------------------------------------------------
// Test 3: Inbound Restock (+ Addition) & Audit Log
// ----------------------------------------------------
echo "[3/8] Testing Inbound Restock (+ Addition) & Log Recording...\n";

$restockData = [
    'adjustment_type' => 'add',
    'amount' => 15,
    'reason' => 'Supplier Shipment #PO-8823',
];

$adjRes = $invService->adjustStock($p2Id, $restockData, $adminId);
assert($adjRes['success'] === true, 'Restock adjustment must succeed: ' . ($adjRes['message'] ?? ''));
assert($adjRes['data']['previous_stock'] === 4, 'Previous stock should be 4');
assert($adjRes['data']['new_stock'] === 19, 'New stock should be 4 + 15 = 19');
assert($adjRes['data']['status'] === 'in_stock', 'Status should transition from low_stock to in_stock');

// Verify inventory record in DB
$invP2 = $invRepo->findByProductId($p2Id);
assert((int) $invP2->quantity === 19);
assert($invP2->status === 'in_stock');

// Verify products.stock synchronized
$prodP2 = $prodRepo->find($p2Id);
assert((int) $prodP2->stock === 19);

// Verify inventory_logs table entry
$p2Logs = $db->query("SELECT * FROM `inventory_logs` WHERE `product_id` = {$p2Id} ORDER BY `id` DESC LIMIT 1")->fetch();
assert($p2Logs !== false);
assert($p2Logs['change_type'] === 'restock');
assert((int) $p2Logs['quantity_change'] === 15);
assert((int) $p2Logs['previous_stock'] === 4);
assert((int) $p2Logs['current_stock'] === 19);
assert($p2Logs['reason'] === 'Supplier Shipment #PO-8823');

// Verify admin_logs entry
$adminLog = $db->query("SELECT * FROM `admin_logs` WHERE `target_type` = 'inventory' AND `target_id` = {$p2Id} ORDER BY `id` DESC LIMIT 1")->fetch();
assert($adminLog !== false);
assert($adminLog['action'] === 'adjust_stock');

echo "  -> Restocked Product #{$p2Id} (4 -> 19 units), inventory & products synchronized, log recorded.\n";

// ----------------------------------------------------
// Test 4: Stock Deduction & Low Stock Transition
// ----------------------------------------------------
echo "[4/8] Testing Outbound Stock Deduction & Threshold Transition...\n";

$deductData = [
    'adjustment_type' => 'subtract',
    'amount' => 16, // 19 down to 3 (<= threshold 5, so low_stock!)
    'reason' => 'Damaged Goods Quarantine',
];

$deductRes = $invService->adjustStock($p2Id, $deductData, $adminId);
assert($deductRes['success'] === true);
assert($deductRes['data']['previous_stock'] === 19);
assert($deductRes['data']['new_stock'] === 3);
assert($deductRes['data']['status'] === 'low_stock', 'Status should be low_stock for 3 units <= threshold 5');

$invP2AfterDeduct = $invRepo->findByProductId($p2Id);
assert((int) $invP2AfterDeduct->quantity === 3);
assert($invP2AfterDeduct->status === 'low_stock');

echo "  -> Stock deducted (19 -> 3 units), accurately triggered low_stock alert status.\n";

// ----------------------------------------------------
// Test 5: Out of Stock Transition & Excessive Deduction Block
// ----------------------------------------------------
echo "[5/8] Testing Out of Stock Transition & Negative Deduction Block...\n";

// Attempt deduction exceeding current stock (3 units)
$overDeduct = [
    'adjustment_type' => 'subtract',
    'amount' => 10, // exceeds 3
    'reason' => 'Excessive Deduction Test',
];
$overRes = $invService->adjustStock($p2Id, $overDeduct, $adminId);
assert($overRes['success'] === false, 'Deduction exceeding stock must be rejected');
assert($overRes['code'] === 422);

// Deduct exactly 3 to reach 0
$drainData = [
    'adjustment_type' => 'subtract',
    'amount' => 3,
    'reason' => 'Batch Clearance Sale',
];
$drainRes = $invService->adjustStock($p2Id, $drainData, $adminId);
assert($drainRes['success'] === true);
assert($drainRes['data']['new_stock'] === 0);
assert($drainRes['data']['status'] === 'out_of_stock');

$invP2Zero = $invRepo->findByProductId($p2Id);
assert((int) $invP2Zero->quantity === 0);
assert($invP2Zero->status === 'out_of_stock');

echo "  -> Excessive deduction blocked; zero stock cleanly transitioned to out_of_stock.\n";

// ----------------------------------------------------
// Test 6: Absolute Stock Reconcile (= Set Exact Quantity)
// ----------------------------------------------------
echo "[6/8] Testing Absolute Stock Reconcile (= Set Exact)...\n";

$setData = [
    'adjustment_type' => 'set',
    'amount' => 50,
    'reason' => 'Physical Warehouse Full Recount',
];

$setRes = $invService->adjustStock($p3Id, $setData, $adminId);
assert($setRes['success'] === true);
assert($setRes['data']['previous_stock'] === 0);
assert($setRes['data']['new_stock'] === 50);
assert($setRes['data']['status'] === 'in_stock');

$invP3 = $invRepo->findByProductId($p3Id);
assert((int) $invP3->quantity === 50);
assert($invP3->status === 'in_stock');

echo "  -> Absolute stock set from 0 to 50 units successfully.\n";

// ----------------------------------------------------
// Test 7: Low Stock Alert Threshold Customization
// ----------------------------------------------------
echo "[7/8] Testing Alert Threshold Update & Live Re-evaluation...\n";

// Product 1 has stock = 25. Update its threshold to 30!
// Since stock (25) <= new threshold (30), status should re-evaluate to 'low_stock'!
$threshRes = $invService->updateThreshold($p1Id, 30, $adminId);
assert($threshRes['success'] === true);

$invP1Thresh = $invRepo->findByProductId($p1Id);
assert((int) $invP1Thresh->low_stock_threshold === 30);
assert($invP1Thresh->status === 'low_stock', 'Status should re-evaluate to low_stock');

// Now lower threshold back to 10. Since stock (25) > 10, status should return to 'in_stock'!
$threshRes2 = $invService->updateThreshold($p1Id, 10, $adminId);
assert($threshRes2['success'] === true);

$invP1Restored = $invRepo->findByProductId($p1Id);
assert((int) $invP1Restored->low_stock_threshold === 10);
assert($invP1Restored->status === 'in_stock', 'Status should return to in_stock');

echo "  -> Threshold updated and dynamically triggered status re-evaluation.\n";

// ----------------------------------------------------
// Test 8: HTTP Controller Endpoints & Views
// ----------------------------------------------------
echo "[8/8] Testing HTTP Controller Endpoints & Views...\n";

$invController = new \App\Controllers\Admin\InventoryController($invService);

// 1. GET /admin/inventory
$indexReq = makeTestRequest('GET', '/admin/inventory');
$indexResp = $invController->index($indexReq);
assert($indexResp->getStatusCode() === 200);
assert(str_contains($indexResp->getContent(), 'Inventory Management'));
assert(str_contains($indexResp->getContent(), 'Tracked Items'));
assert(str_contains($indexResp->getContent(), 'Low Stock Alert'));

// 2. POST /admin/inventory/{id}/adjust (AJAX)
$adjustReq = makeTestRequest('POST', "/admin/inventory/{$p1Id}/adjust", [
    'adjustment_type' => 'add',
    'amount' => 5,
    'reason' => 'HTTP Endpoint Restock Test',
], ['X-Requested-With' => 'XMLHttpRequest']);

$adjustResp = $invController->adjust($adjustReq, $p1Id);
assert($adjustResp->getStatusCode() === 200);
$adjJson = json_decode($adjustResp->getContent(), true);
assert($adjJson['success'] === true);
assert($adjJson['data']['new_stock'] === 30);

// 3. POST /admin/inventory/{id}/threshold (AJAX)
$threshReq = makeTestRequest('POST', "/admin/inventory/{$p1Id}/threshold", [
    'threshold' => 8,
], ['X-Requested-With' => 'XMLHttpRequest']);

$threshResp = $invController->updateThreshold($threshReq, $p1Id);
assert($threshResp->getStatusCode() === 200);
$tJson = json_decode($threshResp->getContent(), true);
assert($tJson['success'] === true);

// 4. GET /admin/inventory/logs
$logsReq = makeTestRequest('GET', '/admin/inventory/logs');
$logsResp = $invController->logs($logsReq);
assert($logsResp->getStatusCode() === 200);
assert(str_contains($logsResp->getContent(), 'Inventory Audit Trail'));
assert(str_contains($logsResp->getContent(), 'Supplier Shipment #PO-8823'));

// Cleanup test records
$db->exec("DELETE FROM `inventory_logs` WHERE `product_id` IN ({$p1Id}, {$p2Id}, {$p3Id})");
$db->exec("DELETE FROM `inventory` WHERE `product_id` IN ({$p1Id}, {$p2Id}, {$p3Id})");
$db->exec("DELETE FROM `products` WHERE `id` IN ({$p1Id}, {$p2Id}, {$p3Id})");

echo "  -> All HTTP endpoints, modals, and views rendered with 200 status.\n\n";

echo "======================================================\n";
echo " ALL STEP 13 INVENTORY TESTS PASSED WITH 0 ERRORS!    \n";
echo "======================================================\n";
