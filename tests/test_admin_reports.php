<?php

declare(strict_types=1);

/**
 * Test Suite: Admin Analytics & Reports (Step 43)
 * Phase 14 — Admin Analytics (PRD Sections 76, 100, 151 & Worklog Step 43)
 * 
 * Verifies:
 * 1. Security & Authentication: /admin/analytics, /admin/reports, /admin/reports/export require admin session
 * 2. Revenue Report calculation and accuracy against direct SQL
 * 3. Sales Report line items, units sold, and totals
 * 4. Orders Report status & payment filtering
 * 5. Product Report performance & sales ranking
 * 6. Customer Report LTV & AOV calculations
 * 7. Inventory Report stock condition & valuation
 * 8. Analytics Overview metrics: AOV, ZiniPay vs COD distribution, and Top Categories
 * 9. RFC-4180 CSV Export generation with UTF-8 BOM (\xEF\xBB\xBF) and valid CSV content
 * 10. Controller view dispatching and HTML rendering
 * 11. Admin layout navigation active highlighting for /admin/analytics and /admin/reports
 */

require_once __DIR__ . '/../app/Helpers/Env.php';
require_once __DIR__ . '/../app/Helpers/Config.php';
require_once __DIR__ . '/../app/Helpers/functions.php';

if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__DIR__));
}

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

use App\Controllers\Admin\AdminReportController;
use App\Core\Database;
use App\Core\Request;
use App\Core\Router;
use App\Core\Session;
use App\Services\Admin\ReportService;

echo "======================================================\n";
echo " RUNNING TEST SUITE: ADMIN ANALYTICS & REPORTS (STEP 43)\n";
echo "======================================================\n\n";

$testsPassed = 0;
$totalTests = 0;

function it(string $description, callable $test): void
{
    global $testsPassed, $totalTests;
    $totalTests++;
    try {
        $test();
        echo "  [PASS] {$description}\n";
        $testsPassed++;
    } catch (\Throwable $e) {
        echo "  [FAIL] {$description}\n";
        echo "         Error: {$e->getMessage()}\n";
        echo "         File: {$e->getFile()}:{$e->getLine()}\n";
    }
}

// Helper to authenticate admin
function loginAsAdmin(): void
{
    Session::start();
    $db = Database::getConnection();
    $admin = $db->query("SELECT * FROM `admins` WHERE `status` = 'active' LIMIT 1")->fetch(PDO::FETCH_ASSOC);
    if (!$admin) {
        $db->exec("INSERT INTO `admins` (`name`, `email`, `password`, `role`, `status`) VALUES ('Test Admin', 'admin@techstore.com', 'hashed', 'superadmin', 'active')");
        $admin = $db->query("SELECT * FROM `admins` WHERE `email` = 'admin@techstore.com' LIMIT 1")->fetch(PDO::FETCH_ASSOC);
    }
    Session::set('admin_id', (int) $admin['id']);
    Session::set('admin_role', $admin['role'] ?? 'superadmin');
}

// 1. Security & Authentication
it('enforces admin authentication on /admin/analytics, /admin/reports, and /admin/reports/export', function () {
    $router = new Router();
    require ROOT_PATH . '/routes/web.php';

    Session::destroy();

    $routesToTest = ['/admin/analytics', '/admin/reports', '/admin/reports/export'];
    foreach ($routesToTest as $uri) {
        $req = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => $uri]);
        $res = $router->dispatch($req);
        if (!$res->isRedirect() || !str_contains((string) $res->getHeader('Location'), '/admin/login')) {
            throw new Exception("Route {$uri} must redirect unauthenticated users to /admin/login.");
        }
    }
});

// 2. Revenue Report Accuracy
it('calculates Revenue Report metrics accurately against direct SQL database queries', function () {
    loginAsAdmin();
    $db = Database::getConnection();
    $service = new ReportService($db);

    $report = $service->getRevenueReport(['start_date' => '2020-01-01', 'end_date' => date('Y-m-d')]);

    $expectedOrders = (int) $db->query("SELECT COUNT(*) FROM `orders` WHERE `order_status` != 'cancelled'")->fetchColumn();
    $expectedGross = (float) $db->query("SELECT COALESCE(SUM(`subtotal`), 0) FROM `orders` WHERE `order_status` != 'cancelled'")->fetchColumn();
    $expectedNet = (float) $db->query("SELECT COALESCE(SUM(`total_amount`), 0) FROM `orders` WHERE `order_status` != 'cancelled'")->fetchColumn();

    if ($report['totals']['total_orders'] !== $expectedOrders) {
        throw new Exception("Revenue orders mismatch: service={$report['totals']['total_orders']}, db={$expectedOrders}");
    }
    if (abs($report['totals']['gross_subtotal'] - $expectedGross) > 0.05) {
        throw new Exception("Gross subtotal mismatch: service={$report['totals']['gross_subtotal']}, db={$expectedGross}");
    }
    if (abs($report['totals']['net_revenue'] - $expectedNet) > 0.05) {
        throw new Exception("Net revenue mismatch: service={$report['totals']['net_revenue']}, db={$expectedNet}");
    }
});

// 3. Sales Report Accuracy
it('calculates Sales Report items count, units sold, and totals accurately', function () {
    loginAsAdmin();
    $db = Database::getConnection();
    $service = new ReportService($db);

    $report = $service->getSalesReport(['start_date' => '2020-01-01', 'end_date' => date('Y-m-d')]);

    $expectedUnits = (int) $db->query("SELECT COALESCE(SUM(oi.quantity), 0) FROM `order_items` oi JOIN `orders` o ON oi.order_id = o.id WHERE o.order_status != 'cancelled'")->fetchColumn();
    $expectedSales = (float) $db->query("SELECT COALESCE(SUM(oi.subtotal), 0) FROM `order_items` oi JOIN `orders` o ON oi.order_id = o.id WHERE o.order_status != 'cancelled'")->fetchColumn();

    if ($report['totals']['units_sold'] !== $expectedUnits) {
        throw new Exception("Sales units sold mismatch: service={$report['totals']['units_sold']}, db={$expectedUnits}");
    }
    if (abs($report['totals']['total_sales'] - $expectedSales) > 0.05) {
        throw new Exception("Sales volume mismatch: service={$report['totals']['total_sales']}, db={$expectedSales}");
    }
});

// 4. Orders Report
it('retrieves Orders Report with optional status and payment method filters', function () {
    loginAsAdmin();
    $db = Database::getConnection();
    $service = new ReportService($db);

    // Unfiltered
    $allOrders = $service->getOrderReport(['start_date' => '2020-01-01', 'end_date' => date('Y-m-d')]);
    $dbCount = (int) $db->query("SELECT COUNT(*) FROM `orders`")->fetchColumn();
    if ($allOrders['totals']['total_orders'] !== $dbCount) {
        throw new Exception("Order count mismatch: service={$allOrders['totals']['total_orders']}, db={$dbCount}");
    }

    // Filtered by payment method: zinipay
    $ziniOrders = $service->getOrderReport(['start_date' => '2020-01-01', 'end_date' => date('Y-m-d'), 'payment_method' => 'zinipay']);
    $dbZiniCount = (int) $db->query("SELECT COUNT(*) FROM `orders` WHERE `payment_method` = 'zinipay'")->fetchColumn();
    if ($ziniOrders['totals']['total_orders'] !== $dbZiniCount) {
        throw new Exception("ZiniPay order count mismatch: service={$ziniOrders['totals']['total_orders']}, db={$dbZiniCount}");
    }
});

// 5. Product Report
it('retrieves Product Performance Report respecting product catalogs and rankings', function () {
    loginAsAdmin();
    $db = Database::getConnection();
    $service = new ReportService($db);

    $prodReport = $service->getProductReport();

    $expectedProducts = (int) $db->query("SELECT COUNT(*) FROM `products` WHERE `status` != 'archived'")->fetchColumn();
    if ($prodReport['totals']['total_products'] !== $expectedProducts) {
        throw new Exception("Product count mismatch: service={$prodReport['totals']['total_products']}, db={$expectedProducts}");
    }

    if (!empty($prodReport['rows'])) {
        $first = $prodReport['rows'][0];
        if (!isset($first['name'], $first['sales_count'], $first['revenue'])) {
            throw new Exception("Product report row missing required fields.");
        }
    }
});

// 6. Customer Report
it('calculates Customer Acquisition and Lifetime Value (LTV) accurately', function () {
    loginAsAdmin();
    $db = Database::getConnection();
    $service = new ReportService($db);

    $custReport = $service->getCustomerReport();

    $expectedCustomers = (int) $db->query("SELECT COUNT(*) FROM `users` WHERE `status` != 'deleted'")->fetchColumn();
    if ($custReport['totals']['total_customers'] !== $expectedCustomers) {
        throw new Exception("Customer count mismatch: service={$custReport['totals']['total_customers']}, db={$expectedCustomers}");
    }

    if ($custReport['totals']['total_customers'] > 0 && !empty($custReport['rows'])) {
        $first = $custReport['rows'][0];
        if (!isset($first['email'], $first['total_spent'], $first['aov'])) {
            throw new Exception("Customer row missing LTV or AOV fields.");
        }
    }
});

// 7. Inventory Report
it('calculates Inventory Valuation, units, and low/out-of-stock counts', function () {
    loginAsAdmin();
    $db = Database::getConnection();
    $service = new ReportService($db);

    $invReport = $service->getInventoryReport();

    $expectedUnits = (int) $db->query("SELECT COALESCE(SUM(stock), 0) FROM `products` WHERE `status` != 'archived'")->fetchColumn();
    if ($invReport['totals']['total_units'] !== $expectedUnits) {
        throw new Exception("Inventory units mismatch: service={$invReport['totals']['total_units']}, db={$expectedUnits}");
    }

    $expectedValuation = (float) $db->query("SELECT COALESCE(SUM(stock * COALESCE(sale_price, price)), 0) FROM `products` WHERE `status` != 'archived'")->fetchColumn();
    if (abs($invReport['totals']['total_valuation'] - $expectedValuation) > 0.05) {
        throw new Exception("Inventory valuation mismatch: service={$invReport['totals']['total_valuation']}, db={$expectedValuation}");
    }
});

// 8. Analytics Overview
it('generates Analytics Overview with AOV, payment channels, and category rankings', function () {
    loginAsAdmin();
    $db = Database::getConnection();
    $service = new ReportService($db);

    $overview = $service->getAnalyticsOverview();

    if (!isset($overview['total_revenue'], $overview['total_orders'], $overview['avg_order_value'], $overview['payment_distribution'], $overview['top_categories'])) {
        throw new Exception("Overview missing key metric keys.");
    }

    $dist = $overview['payment_distribution'];
    if (!isset($dist['zinipay'], $dist['cod'])) {
        throw new Exception("Payment distribution missing zinipay or cod.");
    }

    // Sum of percentages must equal 100% (or 0% if no paid orders)
    $sumPercent = $dist['zinipay']['percentage'] + $dist['cod']['percentage'];
    if ($overview['total_orders'] > 0 && ($sumPercent < 99 || $sumPercent > 101)) {
        throw new Exception("Payment distribution percentages do not sum to 100% (got {$sumPercent}%).");
    }
});

// 9. RFC-4180 CSV Export Generation & UTF-8 BOM
it('generates Excel-compatible CSV exports with UTF-8 BOM for all 6 report types', function () {
    loginAsAdmin();
    $db = Database::getConnection();
    $service = new ReportService($db);

    $reportTypes = ['revenue', 'sales', 'orders', 'products', 'customers', 'inventory'];

    foreach ($reportTypes as $type) {
        $export = $service->exportCsv($type, []);

        if (empty($export['filename']) || !str_ends_with($export['filename'], '.csv')) {
            throw new Exception("Export filename for {$type} must be a .csv file.");
        }

        $content = $export['content'];
        // Check for UTF-8 BOM prefix (\xEF\xBB\xBF)
        $bom = substr($content, 0, 3);
        if ($bom !== "\xEF\xBB\xBF") {
            throw new Exception("Export for {$type} does NOT start with UTF-8 BOM (0xEF, 0xBB, 0xBF).");
        }

        // Verify content contains at least header and total line
        if (!str_contains($content, 'TOTAL') && !str_contains($content, 'Period') && !str_contains($content, 'Product')) {
            throw new Exception("Export for {$type} does not contain valid CSV data.");
        }
    }
});

// 10. Controller View Dispatching
it('dispatches AdminReportController views with 200 OK HTTP responses', function () {
    loginAsAdmin();
    $controller = new AdminReportController();

    // A. Analytics View
    $reqAnalytics = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/admin/analytics']);
    $resAnalytics = $controller->analytics($reqAnalytics);
    if ($resAnalytics->getStatusCode() !== 200) {
        throw new Exception("Analytics response status code is {$resAnalytics->getStatusCode()}, expected 200.");
    }
    $bodyAnalytics = $resAnalytics->getContent();
    if (!str_contains($bodyAnalytics, 'Store Analytics &amp; Insights') && !str_contains($bodyAnalytics, 'Store Analytics & Insights')) {
        throw new Exception("Analytics body missing page heading.");
    }
    if (!str_contains($bodyAnalytics, 'Avg. Order Value (AOV)')) {
        throw new Exception("Analytics body missing AOV card.");
    }

    // B. Tabbed Reports View (all 6 tabs)
    $tabs = ['revenue', 'sales', 'orders', 'products', 'customers', 'inventory'];
    foreach ($tabs as $tab) {
        $reqTab = new Request(['type' => $tab], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/admin/reports?type=' . $tab]);
        $resTab = $controller->index($reqTab);
        if ($resTab->getStatusCode() !== 200) {
            throw new Exception("Reports tab '{$tab}' returned status {$resTab->getStatusCode()}, expected 200.");
        }
        $bodyTab = $resTab->getContent();
        if (!str_contains($bodyTab, 'Reporting &amp; Export Center') && !str_contains($bodyTab, 'Reporting & Export Center')) {
            throw new Exception("Reports tab '{$tab}' missing main title.");
        }
        if (!str_contains($bodyTab, 'Export to CSV')) {
            throw new Exception("Reports tab '{$tab}' missing Export to CSV button.");
        }
    }
});

// 11. Admin Navigation Active Highlighting
it('properly highlights Analytics and Reports items in admin layout sidebar', function () {
    loginAsAdmin();
    $db = Database::getConnection();

    // Check layouts/admin.php content directly
    $adminLayout = file_get_contents(ROOT_PATH . '/resources/views/layouts/admin.php');
    if (!str_contains($adminLayout, "str_starts_with(\$currentUri, '/admin/analytics') ? 'active' : ''")) {
        throw new Exception("Layout admin.php does not highlight /admin/analytics.");
    }
    if (!str_contains($adminLayout, "str_starts_with(\$currentUri, '/admin/reports') ? 'active' : ''")) {
        throw new Exception("Layout admin.php does not highlight /admin/reports.");
    }
});

echo "\n======================================================\n";
echo " TEST RESULTS: {$testsPassed} / {$totalTests} PASSED\n";
echo "======================================================\n\n";

if ($testsPassed !== $totalTests) {
    exit(1);
}
exit(0);
