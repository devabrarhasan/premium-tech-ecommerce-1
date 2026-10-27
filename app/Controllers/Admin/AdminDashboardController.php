<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Services\AdminAuthService;
use App\Services\Admin\DashboardService;

/**
 * Admin Dashboard Controller
 * Phase 14 — Step 42 (PRD Sections 05, 77, 78, 79, 80, 81 & Worklog Step 42)
 */
class AdminDashboardController extends Controller
{
    private AdminAuthService $adminAuthService;
    private DashboardService $dashboardService;

    public function __construct(
        ?AdminAuthService $adminAuthService = null,
        ?DashboardService $dashboardService = null
    ) {
        $this->adminAuthService = $adminAuthService ?? new AdminAuthService();
        $this->dashboardService = $dashboardService ?? new DashboardService();
    }

    /**
     * Display the primary Admin Console Dashboard.
     */
    public function index(Request $request): Response
    {
        $admin = $this->adminAuthService->admin();

        // Greeting based on Asia/Dhaka local time
        $hour = (int) (new \DateTime('now', new \DateTimeZone('Asia/Dhaka')))->format('G');
        if ($hour < 12) {
            $greeting = 'Good morning';
        } elseif ($hour < 17) {
            $greeting = 'Good afternoon';
        } else {
            $greeting = 'Good evening';
        }

        $stats = $this->dashboardService->getStats();
        $revenueChart = $this->dashboardService->getRevenueChartData('30d');
        $orderSummary = $this->dashboardService->getOrderSummary();
        $topProducts = $this->dashboardService->getTopProducts(5);
        $lowStockProducts = $this->dashboardService->getLowStockProducts(5);
        $recentOrders = $this->dashboardService->getRecentOrders(5);
        $recentLogs = $this->dashboardService->getRecentAuditLogs(5);

        return $this->view('admin/dashboard', [
            'pageTitle' => 'Dashboard — ' . config('app.name', 'TechStore') . ' Admin',
            'admin' => $admin,
            'greeting' => $greeting,
            'stats' => $stats,
            'revenueChart' => $revenueChart,
            'orderSummary' => $orderSummary,
            'topProducts' => $topProducts,
            'lowStockProducts' => $lowStockProducts,
            'recentOrders' => $recentOrders,
            'recentLogs' => $recentLogs,
        ], 'layouts/admin');
    }

    /**
     * Async API endpoint for Revenue Overview Chart period switching (PRD Section 78).
     * GET /admin/api/dashboard/revenue-chart?period=7d|30d|3m|12m
     */
    public function revenueChartApi(Request $request): Response
    {
        $period = (string) $request->query('period', '30d');
        $chartData = $this->dashboardService->getRevenueChartData($period);

        return $this->json([
            'success' => true,
            'data' => $chartData,
        ]);
    }

    /**
     * Async API endpoint for real-time live KPI card updates from DB.
     * GET /admin/api/dashboard/stats
     */
    public function statsApi(Request $request): Response
    {
        $stats = $this->dashboardService->getStats();

        // Format helper fields for convenient real-time display
        $stats['formatted_total_revenue'] = number_format((float) ($stats['total_revenue'] ?? 0), 2);
        $stats['formatted_this_month_revenue'] = number_format((float) ($stats['this_month_revenue'] ?? 0), 0);
        $stats['formatted_total_orders'] = number_format((int) ($stats['total_orders'] ?? 0));
        $stats['formatted_total_customers'] = number_format((int) ($stats['total_customers'] ?? 0));
        $stats['remaining_slots'] = max(0, ((int) ($stats['max_products'] ?? 50)) - ((int) ($stats['active_products'] ?? 0)));

        $topProducts = $this->dashboardService->getTopProducts(5);
        foreach ($topProducts as &$tp) {
            $effectivePrice = !empty($tp['sale_price']) ? (float)$tp['sale_price'] : (float)$tp['price'];
            $tp['formatted_price'] = number_format($effectivePrice, 0);
            $tp['formatted_revenue'] = number_format((float)($tp['revenue'] ?? 0), 0);
            $tp['units_sold'] = (int)($tp['units_sold'] ?? 0);
            $tp['stock'] = (int)($tp['stock'] ?? 0);
        }
        unset($tp);
        $stats['top_products'] = $topProducts;

        $recentOrders = $this->dashboardService->getRecentOrders(5);
        foreach ($recentOrders as &$ro) {
            $ro['formatted_total'] = number_format((float)$ro['total_amount'], 2);
            $ro['formatted_date'] = date('d M, h:i A', strtotime($ro['created_at']));
            $ro['customer_name'] = (string)($ro['customer_name'] ?? 'Guest');
            $ro['order_status'] = strtolower((string)$ro['order_status']);
            $ro['payment_status'] = strtolower((string)$ro['payment_status']);
        }
        unset($ro);
        $stats['recent_orders'] = $recentOrders;

        $stats['order_summary'] = $this->dashboardService->getOrderSummary();

        return $this->json([
            'success' => true,
            'data' => $stats,
            'timestamp' => (new \DateTime('now', new \DateTimeZone('Asia/Dhaka')))->format('h:i:s A'),
        ]);
    }
}
