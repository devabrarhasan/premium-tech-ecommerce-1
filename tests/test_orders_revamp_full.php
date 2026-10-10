<?php

declare(strict_types=1);

/**
 * Comprehensive Verification Test for Admin Orders Revamp & Deals Removal.
 */

define('ROOT_PATH', dirname(__DIR__));
spl_autoload_register(function (string $class) {
    $prefix = 'App\\';
    $baseDir = ROOT_PATH . '/app/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) return;
    $file = $baseDir . str_replace('\\', '/', substr($class, $len)) . '.php';
    if (file_exists($file)) require $file;
});

require_once ROOT_PATH . '/app/Helpers/Env.php';
require_once ROOT_PATH . '/app/Helpers/Config.php';
require_once ROOT_PATH . '/app/Helpers/functions.php';

\App\Helpers\Env::load(ROOT_PATH . '/.env');

use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Controllers\Admin\AdminOrderController;
use App\Repositories\OrderRepository;

Session::start();
Session::set('admin_id', 1);
Session::set('admin_name', 'Super Admin');

$passed = 0;
$failed = 0;

function assertTest(string $desc, bool $condition): void {
    global $passed, $failed;
    if ($condition) {
        echo "  [PASS] {$desc}\n";
        $passed++;
    } else {
        echo "  [FAIL] {$desc}\n";
        $failed++;
    }
}

echo "\n======================================================\n";
echo "   ADMIN ORDERS REVAMP & DEALS REMOVAL TEST SUITE     \n";
echo "======================================================\n\n";

$db = Database::getInstance()->getConnection();
$orderRepo = new OrderRepository();
$controller = new AdminOrderController($orderRepo);

// ----------------------------------------------------
// 1. Deals & Flash Sales Removal Verification
// ----------------------------------------------------
echo "1. Verifying Deals & Flash Sales Removal...\n";
$headerContent = file_get_contents(ROOT_PATH . '/resources/views/partials/header.php');
assertTest("Desktop & Mobile navigation contains no 'Deals & Flash Sales'", !str_contains($headerContent, 'Deals & Flash Sales') && !str_contains($headerContent, 'href="/deals"'));

$footerContent = file_get_contents(ROOT_PATH . '/resources/views/partials/footer.php');
assertTest("Footer navigation contains no '/deals' links", !str_contains($footerContent, 'href="/deals"'));

$homeContent = file_get_contents(ROOT_PATH . '/resources/views/customer/home.php');
assertTest("Homepage side banner links to /products instead of /deals", !str_contains($homeContent, 'href="/deals"'));

$sitemapContent = file_get_contents(ROOT_PATH . '/app/Controllers/SeoController.php');
assertTest("SeoController sitemap omits /deals", !str_contains($sitemapContent, "'/deals'"));

// ----------------------------------------------------
// 2. Order Number Generator Pattern & Uniqueness
// ----------------------------------------------------
echo "\n2. Verifying Order Number Pattern & Uniqueness...\n";
$genNum1 = $orderRepo->generateUniqueOrderNumber();
$genNum2 = $orderRepo->generateUniqueOrderNumber();
$todayDate = date('Ymd');
$expectedPrefix = "ORD-{$todayDate}-";

assertTest("Order number starts with ORD-YYYYMMDD- ({$genNum1})", str_starts_with($genNum1, $expectedPrefix));
assertTest("Order number format matches pattern ORD-\\d{8}-\\d{5}", (bool) preg_match('/^ORD-\d{8}-\d{5}$/', $genNum1));
assertTest("Sequential generated numbers are unique ({$genNum1} !== {$genNum2})", $genNum1 !== $genNum2);

// ----------------------------------------------------
// 3. Seed Test Orders for all 9 Statuses
// ----------------------------------------------------
echo "\n3. Seeding Test Orders for Lifecycle Verification...\n";
$statuses = ['confirmed', 'processing', 'shipped', 'delivered', 'cancelled', 'returned', 'refunded', 'failed'];
$createdOrderIds = [];

// Clean previous test orders if any
$db->exec("DELETE FROM `orders` WHERE `customer_email` LIKE '%test_revamp%@techstore.test'");

foreach ($statuses as $st) {
    $orderNum = $orderRepo->generateUniqueOrderNumber();
    $payMethod = ($st === 'confirmed') ? 'cod' : 'zinipay';
    $payStatus = ($st === 'refunded') ? 'refunded' : (($st === 'failed') ? 'failed' : 'completed');
    $courier = ($st === 'shipped' || $st === 'delivered') ? 'Steadfast Courier' : null;
    $tracking = ($st === 'shipped' || $st === 'delivered') ? 'ST-' . mt_rand(100000, 999999) : null;
    $reason = ($st === 'failed') ? 'Payment Gateway Timeout (Insufficient Funds)' : null;

    $stmt = $db->prepare("
        INSERT INTO `orders` (
            `order_number`, `customer_name`, `customer_email`, `customer_phone`,
            `shipping_address`, `shipping_district`, `subtotal`, `discount_amount`,
            `shipping_cost`, `tax_amount`, `total_amount`, `payment_method`,
            `payment_status`, `order_status`, `courier_name`, `tracking_code`,
            `failure_reason`, `placed_at`, `created_at`, `updated_at`
        ) VALUES (
            :num, :name, :email, :phone,
            :addr, 'Dhaka', 75000.00, 0.00,
            60.00, 0.00, 75060.00, :pm,
            :ps, :os, :courier, :trk,
            :reason, NOW(), NOW(), NOW()
        )
    ");

    $email = "test_revamp_{$st}@techstore.test";
    $stmt->execute([
        'num' => $orderNum,
        'name' => 'Customer ' . ucfirst($st),
        'email' => $email,
        'phone' => '01711' . mt_rand(100000, 999999),
        'addr' => 'Road 4, House 12, Dhanmondi',
        'pm' => $payMethod,
        'ps' => $payStatus,
        'os' => $st,
        'courier' => $courier,
        'trk' => $tracking,
        'reason' => $reason,
    ]);

    $insertedId = (int) $db->lastInsertId();
    $createdOrderIds[$st] = $insertedId;

    // Attach sample order items
    $itemStmt = $db->prepare("
        INSERT INTO `order_items` (`order_id`, `product_id`, `product_name`, `quantity`, `price`, `sku`)
        VALUES (:oid, 1, 'MacBook Pro 16 M3 Max', 1, 75000.00, 'MBP16-M3MAX')
    ");
    $itemStmt->execute(['oid' => $insertedId]);
}

assertTest("Created 8 test orders spanning all lifecycle statuses", count($createdOrderIds) === 8);

// ----------------------------------------------------
// 4. Admin Order Listing & 9 KPI Counts
// ----------------------------------------------------
echo "\n4. Testing Admin Orders Index & 9 KPI Cards...\n";
$reqAll = new Request(['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/admin/orders'], [], [], [], []);
$resAll = $controller->index($reqAll);

assertTest("GET /admin/orders returns HTTP 200", $resAll->getStatusCode() === 200);

$ordersData = $orderRepo->getOrdersForAdmin();
$kpis = $ordersData['kpis'];

assertTest("KPI 'total_orders' is >= 8", $kpis['total_orders'] >= 8);
assertTest("KPI 'confirmed' count >= 1", $kpis['confirmed'] >= 1);
assertTest("KPI 'processing' count >= 1", $kpis['processing'] >= 1);
assertTest("KPI 'shipped' count >= 1", $kpis['shipped'] >= 1);
assertTest("KPI 'delivered' count >= 1", $kpis['delivered'] >= 1);
assertTest("KPI 'cancelled' count >= 1", $kpis['cancelled'] >= 1);
assertTest("KPI 'returned' count >= 1", $kpis['returned'] >= 1);
assertTest("KPI 'refunded' count >= 1", $kpis['refunded'] >= 1);
assertTest("KPI 'failed' count >= 1", $kpis['failed'] >= 1);

// ----------------------------------------------------
// 5. Tab Filter Views
// ----------------------------------------------------
echo "\n5. Testing Tab Filter Views...\n";
$reqConfirmed = new Request(['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/admin/orders?status=confirmed'], ['status' => 'confirmed'], [], [], []);
$resConfirmed = $controller->index($reqConfirmed);
assertTest("GET /admin/orders?status=confirmed returns HTTP 200", $resConfirmed->getStatusCode() === 200);

$reqShipped = new Request(['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/admin/orders?status=shipped'], ['status' => 'shipped'], [], [], []);
$resShipped = $controller->index($reqShipped);
assertTest("GET /admin/orders?status=shipped returns HTTP 200", $resShipped->getStatusCode() === 200);

$reqFailed = new Request(['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/admin/orders?status=failed'], ['status' => 'failed'], [], [], []);
$resFailed = $controller->index($reqFailed);
assertTest("GET /admin/orders?status=failed returns HTTP 200", $resFailed->getStatusCode() === 200);

// ----------------------------------------------------
// 6. Courier Tracking Update (AJAX Endpoint)
// ----------------------------------------------------
echo "\n6. Testing Courier Tracking Update Endpoint...\n";
$shippedOrderId = $createdOrderIds['shipped'];
$trkReq = new Request(
    [],
    [
        'order_id' => $shippedOrderId,
        'courier_name' => 'Pathao Logistics',
        'tracking_code' => 'PTH-7890123',
    ],
    [],
    [
        'REQUEST_METHOD' => 'POST',
        'REQUEST_URI' => "/admin/orders/{$shippedOrderId}/tracking",
        'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest',
        'CONTENT_TYPE' => 'application/x-www-form-urlencoded',
    ]
);

$trkRes = $controller->updateTracking($trkReq, $shippedOrderId);
assertTest("POST /admin/orders/{id}/tracking returns HTTP 200 JSON", $trkRes->getStatusCode() === 200);
$trkData = json_decode($trkRes->getContent(), true);
assertTest("Tracking update returned success = true", !empty($trkData['success']));
assertTest("Tracking response has formatted display tracking", ($trkData['display_tracking'] ?? '') === 'Pathao Logistics: PTH-7890123');

// Verify DB persistence
$refetched = $orderRepo->findOrderForAdmin($shippedOrderId);
assertTest("Database persisted courier_name = 'Pathao Logistics'", ($refetched['courier_name'] ?? '') === 'Pathao Logistics');
assertTest("Database persisted tracking_code = 'PTH-7890123'", ($refetched['tracking_code'] ?? '') === 'PTH-7890123');

// ----------------------------------------------------
// 7. Status Transition Endpoint (AJAX Endpoint)
// ----------------------------------------------------
echo "\n7. Testing Status Transition (Confirmed -> Processing)...\n";
$confOrderId = $createdOrderIds['confirmed'];
$stReq = new Request(
    [],
    [
        'order_id' => $confOrderId,
        'order_status' => 'processing',
    ],
    [],
    [
        'REQUEST_METHOD' => 'POST',
        'REQUEST_URI' => "/admin/orders/{$confOrderId}/status",
        'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest',
        'CONTENT_TYPE' => 'application/x-www-form-urlencoded',
    ]
);

$stRes = $controller->updateStatus($stReq, $confOrderId);
assertTest("POST /admin/orders/{id}/status returns HTTP 200 JSON", $stRes->getStatusCode() === 200);
$stData = json_decode($stRes->getContent(), true);
assertTest("Status transition returned new_status = 'processing'", ($stData['new_status'] ?? '') === 'processing');

$refetchedConf = $orderRepo->findOrderForAdmin($confOrderId);
assertTest("Database persisted new order_status = 'processing'", ($refetchedConf['order_status'] ?? '') === 'processing');

// ----------------------------------------------------
// 8. Invoice Data & Printable Invoice Endpoints
// ----------------------------------------------------
echo "\n8. Testing Invoice Data (Modal) and Printable Invoice...\n";
$invDataReq = new Request(
    [],
    [],
    [],
    [
        'REQUEST_METHOD' => 'GET',
        'REQUEST_URI' => "/admin/orders/{$shippedOrderId}/invoice-data",
        'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest',
    ]
);
$invDataRes = $controller->invoiceData($invDataReq, $shippedOrderId);
assertTest("GET /admin/orders/{id}/invoice-data returns HTTP 200 JSON", $invDataRes->getStatusCode() === 200);
$invJson = json_decode($invDataRes->getContent(), true);
assertTest("Invoice JSON contains order items", !empty($invJson['order']['items']));

$printReq = new Request(
    ['print' => '1'],
    [],
    [],
    [
        'REQUEST_METHOD' => 'GET',
        'REQUEST_URI' => "/admin/orders/{$shippedOrderId}/invoice?print=1",
    ]
);
$printRes = $controller->printInvoice($printReq, $shippedOrderId);
assertTest("GET /admin/orders/{id}/invoice returns HTTP 200 HTML", $printRes->getStatusCode() === 200);
assertTest("Printable invoice contains 'TAX INVOICE'", str_contains($printRes->getContent(), 'TAX INVOICE'));

// ----------------------------------------------------
// 9. Soft-Delete Endpoint (Frontend Removal Only)
// ----------------------------------------------------
echo "\n9. Testing Soft-Delete (Frontend Removal & DB Preservation)...\n";
$delOrderId = $createdOrderIds['cancelled'];

$delReq = new Request(
    [],
    ['order_id' => $delOrderId],
    [],
    [
        'REQUEST_METHOD' => 'POST',
        'REQUEST_URI' => "/admin/orders/{$delOrderId}/delete",
        'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest',
        'CONTENT_TYPE' => 'application/x-www-form-urlencoded',
    ]
);

$delRes = $controller->delete($delReq, $delOrderId);
assertTest("POST /admin/orders/{id}/delete returns HTTP 200 JSON", $delRes->getStatusCode() === 200);
$delJson = json_decode($delRes->getContent(), true);
assertTest("Delete response contains success = true", !empty($delJson['success']));

// Verify that DB record is PRESERVED, but has deleted_at set!
$checkRawStmt = $db->prepare("SELECT id, order_number, deleted_at FROM `orders` WHERE id = :id");
$checkRawStmt->execute(['id' => $delOrderId]);
$rawRow = $checkRawStmt->fetch(PDO::FETCH_ASSOC);

assertTest("Database record STILL EXISTS (not hard-deleted)", !empty($rawRow));
assertTest("Database record has deleted_at TIMESTAMP set", !empty($rawRow['deleted_at']));

// Verify that getOrdersForAdmin excludes soft-deleted order
$filteredAfterDelete = $orderRepo->getOrdersForAdmin(['search' => $rawRow['order_number']]);
assertTest("getOrdersForAdmin() hides soft-deleted order from view", empty($filteredAfterDelete['orders']));

// Clean up test data
$db->exec("DELETE FROM `orders` WHERE `customer_email` LIKE '%test_revamp%@techstore.test'");

echo "\n======================================================\n";
echo "   TEST SUMMARY: {$passed} PASSED, {$failed} FAILED\n";
echo "======================================================\n\n";

if ($failed > 0) {
    exit(1);
}
