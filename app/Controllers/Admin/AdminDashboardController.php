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
}
