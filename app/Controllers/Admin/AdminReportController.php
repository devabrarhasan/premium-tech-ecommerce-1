<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\CategoryRepository;
use App\Services\Admin\ReportService;

/**
 * Admin Reports & Analytics Controller
 * Phase 14 — Step 43 (PRD Sections 76, 100, 151 & Worklog Step 43)
 */
class AdminReportController extends Controller
{
    private ReportService $reportService;
    private CategoryRepository $categoryRepository;

    public function __construct(
        ?ReportService $reportService = null,
        ?CategoryRepository $categoryRepository = null
    ) {
        $this->reportService = $reportService ?? new ReportService();
        $this->categoryRepository = $categoryRepository ?? new CategoryRepository();
    }

    /**
     * Display the Store Analytics Overview.
     * Route: GET /admin/analytics
     */
    public function analytics(Request $request): Response
    {
        $filters = [
            'period' => $request->query('period', 'all'),
            'start_date' => $request->query('start_date', ''),
            'end_date' => $request->query('end_date', ''),
        ];
        $overview = $this->reportService->getAnalyticsOverview($filters);

        return $this->view('admin/analytics/index', [
            'pageTitle' => 'Store Analytics — ' . config('app.name', 'ubuyee') . ' Admin',
            'overview' => $overview,
            'filters' => $filters,
        ]);
    }

    /**
     * Display the Tabbed Reports Center.
     * Route: GET /admin/reports
     */
    public function index(Request $request): Response
    {
        $type = $request->query('type', 'revenue');
        $validTypes = ['revenue', 'sales', 'orders', 'products', 'customers', 'inventory'];
        if (!in_array($type, $validTypes, true)) {
            $type = 'revenue';
        }

        $filters = [
            'start_date' => $request->query('start_date', ''),
            'end_date' => $request->query('end_date', ''),
            'group_by' => $request->query('group_by', 'daily'),
            'order_status' => $request->query('order_status', ''),
            'payment_method' => $request->query('payment_method', ''),
            'category_id' => $request->query('category_id') ? (int) $request->query('category_id') : null,
            'stock_status' => $request->query('stock_status', ''),
        ];

        // Fetch report data according to active type
        $reportData = match ($type) {
            'sales' => $this->reportService->getSalesReport($filters),
            'orders' => $this->reportService->getOrderReport($filters),
            'products' => $this->reportService->getProductReport($filters),
            'customers' => $this->reportService->getCustomerReport($filters),
            'inventory' => $this->reportService->getInventoryReport($filters),
            default => $this->reportService->getRevenueReport($filters),
        };

        // Available categories for product/inventory filters
        $categories = $this->categoryRepository->getAllWithParents(['status' => 'active']);

        $reportTitles = [
            'revenue' => 'Revenue & Financial Report',
            'sales' => 'Item-level Sales Report',
            'orders' => 'Orders & Fulfillment Report',
            'products' => 'Product Performance Report',
            'customers' => 'Customer Acquisition & LTV Report',
            'inventory' => 'Inventory & Valuation Report',
        ];

        return $this->view('admin/reports/index', [
            'pageTitle' => ($reportTitles[$type] ?? 'Reports') . ' — ' . config('app.name', 'ubuyee') . ' Admin',
            'activeType' => $type,
            'reportData' => $reportData,
            'filters' => $filters,
            'categories' => $categories,
        ]);
    }

    /**
     * Export the requested report as an RFC-4180 CSV attachment with UTF-8 BOM.
     * Route: GET /admin/reports/export
     */
    public function export(Request $request): void
    {
        $type = $request->query('type', 'revenue');
        $validTypes = ['revenue', 'sales', 'orders', 'products', 'customers', 'inventory'];
        if (!in_array($type, $validTypes, true)) {
            $type = 'revenue';
        }

        $filters = [
            'start_date' => $request->query('start_date', ''),
            'end_date' => $request->query('end_date', ''),
            'group_by' => $request->query('group_by', 'daily'),
            'order_status' => $request->query('order_status', ''),
            'payment_method' => $request->query('payment_method', ''),
            'category_id' => $request->query('category_id') ? (int) $request->query('category_id') : null,
            'stock_status' => $request->query('stock_status', ''),
        ];

        $export = $this->reportService->exportCsv($type, $filters);

        if (!headers_sent()) {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . $export['filename'] . '"');
            header('Pragma: no-cache');
            header('Expires: 0');
            header('Content-Length: ' . strlen($export['content']));
        }

        echo $export['content'];
        exit;
    }
}
