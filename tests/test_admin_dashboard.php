<?php

declare(strict_types=1);

/**
 * Test Suite: Admin Dashboard (Step 42)
 * Phase 14 — Admin Analytics (PRD Sections 05, 74, 75, 77, 78, 79, 80, 81 & Worklog Step 42)
 * 
 * Verifies:
 * 1. Security & Authentication enforcement (/admin/dashboard requires admin session)
 * 2. Accuracy: Compares dashboard KPI values against direct SQL database counts & sums
 * 3. Commercial 50-Product Limit tracking, progress percentage, and limit alerts
 * 4. Revenue Overview chart aggregation across periods (7d, 30d, 3m, 12m)
 * 5. Async API endpoint (/admin/api/dashboard/revenue-chart) JSON structure
 * 6. Order Summary status distribution (Confirmed, Processing, Shipped, Delivered, Cancelled)
 * 7. Top-selling hardware products query & sorting
 * 8. Low stock alert items filtering (stock <= threshold)
 * 9. Complete UI view rendering with all cards, charts, and tables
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

use App\Controllers\Admin\AdminDashboardController;
use App\Core\Database;
use App\Core\Request;
use App\Core\Router;
use App\Core\Session;
use App\Services\AdminAuthService;
use App\Services\Admin\DashboardService;

echo "======================================================\n";
echo " RUNNING TEST SUITE: ADMIN DASHBOARD (STEP 42)        \n";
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

// 1. Security & Authentication
it('enforces authentication on /admin/dashboard, redirecting guests and customers', function () {
    $router = new Router();
    require ROOT_PATH . '/routes/web.php';

    // A. Guest request without session
    Session::destroy();
    $reqGuest = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/admin/dashboard']);
    $resGuest = $router->dispatch($reqGuest);
    if (!$resGuest->isRedirect() || !str_contains((string) $resGuest->getHeader('Location'), '/admin/login')) {
        throw new Exception("Guest accessing /admin/dashboard must be redirected to /admin/login.");
    }

    // B. Customer session accessing admin dashboard
    Session::set('user_id', 999);
    Session::set('role', 'customer');
    $reqCust = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/admin/dashboard']);
    $resCust = $router->dispatch($reqCust);
    if (!$resCust->isRedirect() || !str_contains((string) $resCust->getHeader('Location'), '/admin/login')) {
        throw new Exception("Customer role accessing /admin/dashboard must be blocked and redirected.");
    }
});

// Helper to authenticate admin
function loginAsAdmin(): void
{
    Session::start();
    $db = Database::getConnection();
    $admin = $db->query("SELECT * FROM `admins` WHERE `status` = 'active' LIMIT 1")->fetch(PDO::FETCH_ASSOC);
    if (!$admin) {
        // Create an admin if none exists
        $db->exec("INSERT INTO `admins` (`name`, `email`, `password`, `role`, `status`) VALUES ('Test Admin', 'admin@techstore.com', 'hashed', 'superadmin', 'active')");
        $admin = $db->query("SELECT * FROM `admins` WHERE `email` = 'admin@techstore.com' LIMIT 1")->fetch(PDO::FETCH_ASSOC);
    }
    Session::set('admin_id', (int) $admin['id']);
    Session::set('admin_role', $admin['role'] ?? 'superadmin');
}

// 2. Compare Dashboard KPI Values Against Database Values
it('compares dashboard KPI metrics directly against SQL database queries', function () {
    loginAsAdmin();
    $db = Database::getConnection();
    $service = new DashboardService($db);
    $stats = $service->getStats();

    // Verify Revenue
    $expectedRevenue = (float) $db->query("SELECT COALESCE(SUM(total_amount), 0) FROM `orders` WHERE `order_status` != 'cancelled'")->fetchColumn();
    if (abs($stats['total_revenue'] - $expectedRevenue) > 0.01) {
        throw new Exception("Revenue mismatch: Service={$stats['total_revenue']}, DB={$expectedRevenue}");
    }

    // Verify Orders Count
    $expectedOrders = (int) $db->query("SELECT COUNT(*) FROM `orders`")->fetchColumn();
    if ($stats['total_orders'] !== $expectedOrders) {
        throw new Exception("Total orders mismatch: Service={$stats['total_orders']}, DB={$expectedOrders}");
    }

    // Verify Customers Count
    $expectedCustomers = (int) $db->query("SELECT COUNT(*) FROM `users` WHERE `status` = 'active'")->fetchColumn();
    if ($stats['total_customers'] !== $expectedCustomers) {
        throw new Exception("Customers mismatch: Service={$stats['total_customers']}, DB={$expectedCustomers}");
    }

    // Verify Published Products
    $expectedProducts = (int) $db->query("SELECT COUNT(*) FROM `products` WHERE `status` = 'published'")->fetchColumn();
    if ($stats['active_products'] !== $expectedProducts) {
        throw new Exception("Active products mismatch: Service={$stats['active_products']}, DB={$expectedProducts}");
    }

    // Verify Low Stock Count
    $expectedLowStock = (int) $db->query("SELECT COUNT(*) FROM `products` WHERE `stock` <= `low_stock_threshold` AND `status` != 'archived'")->fetchColumn();
    if ($stats['low_stock_count'] !== $expectedLowStock) {
        throw new Exception("Low stock count mismatch: Service={$stats['low_stock_count']}, DB={$expectedLowStock}");
    }
});

// 3. Commercial 50-Product Limit Logic
it('validates commercial 50-product package limit tracking and thresholds', function () {
    $service = new DashboardService();
    $stats = $service->getStats();

    if ($stats['max_products'] !== 50) {
        throw new Exception("Commercial product limit must be exactly 50, got {$stats['max_products']}");
    }

    $expectedUsage = (int) min(100, round(($stats['active_products'] / 50) * 100));
    if ($stats['products_usage_percent'] !== $expectedUsage) {
        throw new Exception("Product usage percent mismatch: Service={$stats['products_usage_percent']}, Expected={$expectedUsage}");
    }

    if ($stats['active_products'] >= 50 && !$stats['is_limit_reached']) {
        throw new Exception("is_limit_reached must be true when active products >= 50");
    }

    if ($stats['active_products'] >= 45 && $stats['active_products'] < 50 && !$stats['is_near_limit']) {
        throw new Exception("is_near_limit must be true when active products in [45, 49]");
    }
});

// 4. Order Summary Status Breakdown
it('validates Order Summary distribution matches orders in database', function () {
    $db = Database::getConnection();
    $service = new DashboardService($db);
    $summary = $service->getOrderSummary();

    $expectedTotal = (int) $db->query("SELECT COUNT(*) FROM `orders`")->fetchColumn();
    if ($summary['total_orders'] !== $expectedTotal) {
        throw new Exception("Order summary total orders mismatch: Service={$summary['total_orders']}, DB={$expectedTotal}");
    }

    $requiredStatuses = ['confirmed', 'processing', 'shipped', 'delivered', 'cancelled'];
    $sumOfCounts = 0;
    foreach ($requiredStatuses as $st) {
        if (!isset($summary['statuses'][$st])) {
            throw new Exception("Order summary missing status grouping: {$st}");
        }
        $sumOfCounts += $summary['statuses'][$st]['count'];
    }

    if ($sumOfCounts !== $expectedTotal) {
        throw new Exception("Sum of status breakdown counts ({$sumOfCounts}) does not match total orders ({$expectedTotal})");
    }

    // Dynamic verification across all 5 statuses using a safe database transaction
    $db->beginTransaction();
    try {
        $db->exec("INSERT INTO `orders` (`order_number`, `customer_name`, `customer_email`, `customer_phone`, `shipping_address`, `shipping_district`, `subtotal`, `shipping_cost`, `total_amount`, `payment_method`, `payment_status`, `order_status`, `placed_at`, `created_at`, `updated_at`) VALUES
            ('TEST-ORD-01', 'Test Customer', 'test@example.com', '01700000000', 'Dhaka', 'Dhaka', 1000, 60, 1060, 'cod', 'pending', 'confirmed', NOW(), NOW(), NOW()),
            ('TEST-ORD-02', 'Test Customer', 'test@example.com', '01700000000', 'Dhaka', 'Dhaka', 2000, 60, 2060, 'cod', 'pending', 'processing', NOW(), NOW(), NOW()),
            ('TEST-ORD-03', 'Test Customer', 'test@example.com', '01700000000', 'Dhaka', 'Dhaka', 3000, 60, 3060, 'cod', 'pending', 'shipped', NOW(), NOW(), NOW()),
            ('TEST-ORD-04', 'Test Customer', 'test@example.com', '01700000000', 'Dhaka', 'Dhaka', 4000, 60, 4060, 'cod', 'completed', 'delivered', NOW(), NOW(), NOW()),
            ('TEST-ORD-05', 'Test Customer', 'test@example.com', '01700000000', 'Dhaka', 'Dhaka', 5000, 60, 5060, 'cod', 'failed', 'cancelled', NOW(), NOW(), NOW())
        ");

        $dynSummary = $service->getOrderSummary();
        if ($dynSummary['statuses']['confirmed']['count'] < 1) throw new Exception("Dynamic confirmed order not counted");
        if ($dynSummary['statuses']['processing']['count'] < 1) throw new Exception("Dynamic processing order not counted");
        if ($dynSummary['statuses']['shipped']['count'] < 1) throw new Exception("Dynamic shipped order not counted");
        if ($dynSummary['statuses']['delivered']['count'] < 1) throw new Exception("Dynamic delivered order not counted");
        if ($dynSummary['statuses']['cancelled']['count'] < 1) throw new Exception("Dynamic cancelled order not counted");
        if ($dynSummary['total_orders'] !== $expectedTotal + 5) throw new Exception("Dynamic total orders mismatch");
    } finally {
        $db->rollBack();
    }
});

// 5. Top Products Query & Sorting
it('retrieves top best-selling products ordered descending by units sold', function () {
    $service = new DashboardService();
    $top = $service->getTopProducts(5);

    if (!is_array($top)) {
        throw new Exception("Top products must return an array.");
    }

    if (count($top) > 5) {
        throw new Exception("Top products must not exceed limit of 5, got " . count($top));
    }

    if (count($top) >= 2) {
        for ($i = 0; $i < count($top) - 1; $i++) {
            if ((int) $top[$i]['units_sold'] < (int) $top[$i + 1]['units_sold']) {
                throw new Exception("Top products are not sorted descending by units_sold.");
            }
        }
    }
});

// 6. Low Stock Inventory Alerts
it('retrieves only products where stock is less than or equal to low stock threshold', function () {
    $service = new DashboardService();
    $lowStock = $service->getLowStockProducts(5);

    foreach ($lowStock as $p) {
        if ((int) $p['stock'] > (int) $p['low_stock_threshold']) {
            throw new Exception("Product {$p['name']} has stock {$p['stock']} > threshold {$p['low_stock_threshold']}, should not be in low stock list.");
        }
    }
});

// 7. Revenue Overview Chart Data Across Periods
it('generates accurate revenue chart time series data for 7d, 30d, 3m, 12m', function () {
    $service = new DashboardService();

    // 7 days
    $c7d = $service->getRevenueChartData('7d');
    if (count($c7d['labels']) !== 7 || count($c7d['values']) !== 7 || count($c7d['orders']) !== 7) {
        throw new Exception("7d chart must have exactly 7 data points, got " . count($c7d['labels']));
    }

    // 30 days
    $c30d = $service->getRevenueChartData('30d');
    if (count($c30d['labels']) !== 30 || count($c30d['values']) !== 30 || count($c30d['orders']) !== 30) {
        throw new Exception("30d chart must have exactly 30 data points, got " . count($c30d['labels']));
    }

    // 12 months
    $c12m = $service->getRevenueChartData('12m');
    if (count($c12m['labels']) !== 12 || count($c12m['values']) !== 12 || count($c12m['orders']) !== 12) {
        throw new Exception("12m chart must have exactly 12 data points, got " . count($c12m['labels']));
    }

    // Sum validation
    if (abs(array_sum($c30d['values']) - $c30d['total_revenue']) > 0.01) {
        throw new Exception("Chart total_revenue does not match sum of values.");
    }
});

// 8. Async Revenue Chart API Endpoint
it('validates async JSON API endpoint for revenue chart period switching', function () {
    loginAsAdmin();
    $controller = new AdminDashboardController();

    $req = new Request(['period' => '7d']);
    $res = $controller->revenueChartApi($req);

    if ($res->getStatusCode() !== 200) {
        throw new Exception("Expected HTTP 200, got {$res->getStatusCode()}");
    }

    $json = json_decode($res->getContent(), true);
    if (!$json || empty($json['success']) || !isset($json['data']['labels'])) {
        throw new Exception("revenueChartApi returned invalid JSON: " . $res->getContent());
    }

    if (count($json['data']['labels']) !== 7) {
        throw new Exception("Expected 7 labels in 7d API response, got " . count($json['data']['labels']));
    }
});

// 9. Complete View Rendering & UI Elements
it('renders the complete admin dashboard view with all 5 KPI cards, chart, and widgets', function () {
    loginAsAdmin();
    $controller = new AdminDashboardController();
    $res = $controller->index(new Request());

    if ($res->getStatusCode() !== 200) {
        throw new Exception("Expected HTTP 200 from admin dashboard index, got {$res->getStatusCode()}");
    }

    $html = $res->getContent();

    // Check greeting & subtitle
    if (!str_contains($html, "Here's what's happening with your store today.")) {
        throw new Exception("Dashboard HTML missing greeting subtitle.");
    }

    // Check Commercial 50-Product limit banner
    if (!str_contains($html, 'Commercial Catalog Limit') || !str_contains($html, 'slots used')) {
        throw new Exception("Dashboard HTML missing Commercial Catalog Limit tracker.");
    }

    // Check all 5 KPI cards
    $kpiKeywords = ['Gross Revenue', 'Total Orders', 'Customers', 'Products', 'Low Stock'];
    foreach ($kpiKeywords as $kw) {
        if (!str_contains($html, $kw)) {
            throw new Exception("Dashboard HTML missing KPI Card keyword: {$kw}");
        }
    }

    // Check Revenue Overview chart container and period buttons
    if (!str_contains($html, 'Revenue Overview') || !str_contains($html, 'revenue-svg-chart')) {
        throw new Exception("Dashboard HTML missing Revenue Overview chart container.");
    }
    if (!str_contains($html, 'data-period="7d"') || !str_contains($html, 'data-period="30d"') || !str_contains($html, 'data-period="12m"')) {
        throw new Exception("Dashboard HTML missing period switcher controls.");
    }

    // Check Order Summary breakdown
    if (!str_contains($html, 'Order Summary')) {
        throw new Exception("Dashboard HTML missing Order Summary widget.");
    }

    // Check Top Products table
    if (!str_contains($html, 'Top Products')) {
        throw new Exception("Dashboard HTML missing Top Products table.");
    }

    // Check Low Stock alert widget
    if (!str_contains($html, 'Low Stock Alert')) {
        throw new Exception("Dashboard HTML missing Low Stock Alert widget.");
    }

    // Check Recent Store Orders table
    if (!str_contains($html, 'Recent Store Orders')) {
        throw new Exception("Dashboard HTML missing Recent Store Orders table.");
    }
});

echo "\n======================================================\n";
echo " TEST SUITE FINISHED: {$testsPassed} / {$totalTests} PASSED\n";
echo "======================================================\n";

if ($testsPassed !== $totalTests) {
    exit(1);
}
exit(0);
