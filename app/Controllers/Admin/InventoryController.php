<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Services\CategoryService;
use App\Services\InventoryService;

class InventoryController extends Controller
{
    private InventoryService $inventoryService;
    private CategoryService $categoryService;

    public function __construct(
        ?InventoryService $inventoryService = null,
        ?CategoryService $categoryService = null
    ) {
        $this->inventoryService = $inventoryService ?? new InventoryService();
        $this->categoryService = $categoryService ?? new CategoryService();
    }

    public function index(Request $request): Response
    {
        $page = max(1, (int) $request->query('page', 1));
        $limit = 20;
        $offset = ($page - 1) * $limit;

        $filters = [
            'search' => $request->query('search', ''),
            'status' => $request->query('status', null),
            'category_id' => $request->query('category_id', null),
            'sort' => $request->query('sort', 'priority'),
        ];

        $data = $this->inventoryService->listInventory($filters, $limit, $offset);
        $categories = $this->categoryService->list(['status' => 'active']);
        $totalPages = max(1, (int) ceil($data['total'] / $limit));

        return $this->view('admin/inventory/index', [
            'pageTitle' => 'Inventory & Stock Management - ' . config('app.name') . ' Admin',
            'items' => $data['items'],
            'total' => $data['total'],
            'stats' => $data['stats'],
            'categories' => $categories,
            'filters' => $filters,
            'currentPage' => $page,
            'totalPages' => $totalPages,
        ], 'layouts/admin');
    }

    public function adjust(Request $request, string|int $id): Response
    {
        $adminId = Session::get('admin_id');
        $result = $this->inventoryService->adjustStock((int) $id, $request->all(), $adminId);

        if (!$result['success']) {
            if ($request->isAjax() || $request->isJson()) {
                return $this->json($result, $result['code'] ?? 422);
            }

            Session::flash('error', $result['message']);
            return $this->redirect('/admin/inventory');
        }

        if ($request->isAjax() || $request->isJson()) {
            return $this->json($result);
        }

        Session::flash('success', $result['message']);
        return $this->redirect('/admin/inventory');
    }

    public function updateThreshold(Request $request, string|int $id): Response
    {
        $adminId = Session::get('admin_id');
        $threshold = (int) $request->input('threshold', 5);
        $variantId = $request->input('variant_id') ? (int) $request->input('variant_id') : null;

        $result = $this->inventoryService->updateThreshold((int) $id, $threshold, $adminId, $variantId);

        if (!$result['success']) {
            if ($request->isAjax() || $request->isJson()) {
                return $this->json($result, $result['code'] ?? 422);
            }

            Session::flash('error', $result['message']);
            return $this->redirect('/admin/inventory');
        }

        if ($request->isAjax() || $request->isJson()) {
            return $this->json($result);
        }

        Session::flash('success', $result['message']);
        return $this->redirect('/admin/inventory');
    }

    public function logs(Request $request): Response
    {
        $page = max(1, (int) $request->query('page', 1));
        $limit = 25;
        $offset = ($page - 1) * $limit;

        $filters = [
            'search' => $request->query('search', ''),
            'change_type' => $request->query('change_type', null),
            'product_id' => $request->query('product_id', null),
        ];

        $data = $this->inventoryService->listLogs($filters, $limit, $offset);
        $totalPages = max(1, (int) ceil($data['total'] / $limit));

        return $this->view('admin/inventory/logs', [
            'pageTitle' => 'Inventory Audit Logs - ' . config('app.name') . ' Admin',
            'logs' => $data['logs'],
            'total' => $data['total'],
            'filters' => $filters,
            'currentPage' => $page,
            'totalPages' => $totalPages,
        ], 'layouts/admin');
    }
}
