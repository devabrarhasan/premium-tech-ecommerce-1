<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Repositories\BrandRepository;
use App\Repositories\CategoryRepository;
use App\Repositories\SpecificationRepository;
use App\Services\BrandService;
use App\Services\CategoryService;
use App\Services\ProductService;

class ProductController extends Controller
{
    private ProductService $productService;
    private CategoryService $categoryService;
    private BrandService $brandService;
    private SpecificationRepository $specificationRepository;

    public function __construct(
        ?ProductService $productService = null,
        ?CategoryService $categoryService = null,
        ?BrandService $brandService = null,
        ?SpecificationRepository $specificationRepository = null
    ) {
        $this->productService = $productService ?? new ProductService();
        $this->categoryService = $categoryService ?? new CategoryService();
        $this->brandService = $brandService ?? new BrandService();
        $this->specificationRepository = $specificationRepository ?? new SpecificationRepository();
    }

    public function index(Request $request): Response
    {
        $page = max(1, (int) $request->query('page', 1));
        $limit = 15;
        $offset = ($page - 1) * $limit;

        $filters = [
            'search' => $request->query('search', ''),
            'category_id' => $request->query('category_id', null),
            'brand_id' => $request->query('brand_id', null),
            'status' => $request->query('status', null),
            'stock_status' => $request->query('stock_status', null),
            'sort' => $request->query('sort', 'id_desc'),
        ];

        $listData = $this->productService->list($filters, $limit, $offset);
        $categories = $this->categoryService->list(['status' => 'active']);
        $brands = $this->brandService->getBrandsWithProducts();

        $totalPages = max(1, (int) ceil($listData['total'] / $limit));

        return $this->view('admin/products/index', [
            'pageTitle' => 'Products Catalog - ' . config('app.name') . ' Admin',
            'products' => $listData['products'],
            'total' => $listData['total'],
            'limitStatus' => $listData['limit_status'],
            'stats' => $listData['stats'] ?? $this->productService->getCatalogStats(),
            'categories' => $categories,
            'brands' => $brands,
            'filters' => $filters,
            'currentPage' => $page,
            'totalPages' => $totalPages,
        ], 'layouts/admin');
    }

    public function create(Request $request): Response
    {
        $categories = $this->categoryService->list(['status' => 'active']);
        if (empty($categories)) {
            Session::flash('error', '⚠️ No categories available! You must create at least one category before adding any products.');
            return $this->redirect('/admin/categories/create');
        }

        $brands = $this->brandService->list(['status' => 'active']);
        $limitStatus = $this->productService->getCommercialLimitStatus();
        $suggestedSku = $this->productService->generateUniqueSku();

        return $this->view('admin/products/form', [
            'pageTitle' => 'Add New Product - ' . config('app.name') . ' Admin',
            'product' => null,
            'images' => [],
            'variants' => [],
            'specifications' => [],
            'categories' => $categories,
            'brands' => $brands,
            'limitStatus' => $limitStatus,
            'suggestedSku' => $suggestedSku,
            'defaultStockThreshold' => (int) setting('default_stock_threshold', 5),
            'mode' => 'create',
        ], 'layouts/admin');
    }

    public function store(Request $request): Response
    {
        $categories = $this->categoryService->list(['status' => 'active']);
        if (empty($categories)) {
            $msg = 'Cannot add product: No active categories exist in the store. Please create a category first.';
            if ($request->isAjax() || $request->isJson()) {
                return $this->json(['success' => false, 'message' => $msg], 422);
            }
            Session::flash('error', $msg);
            return $this->redirect('/admin/categories/create');
        }

        $adminId = Session::get('admin_id');
        $result = $this->productService->create($request->all(), $_FILES, $adminId);

        if (!$result['success']) {
            if ($request->isAjax() || $request->isJson()) {
                return $this->json($result, $result['code'] ?? 422);
            }

            Session::flash('error', $result['message']);
            Session::set('_old_input', $request->all());
            return $this->redirect('/admin/products/create');
        }

        Session::remove('_old_input');

        // Notify VIP Subscribers of New Exclusive Hardware Drop
        try {
            $db = \App\Core\Database::getInstance()->getConnection();
            $subs = $db->query("SELECT email FROM newsletter_subscribers WHERE status = 'subscribed' LIMIT 25")->fetchAll(\PDO::FETCH_COLUMN);
            if (!empty($subs)) {
                $mailService = new \App\Services\Mail\MailService();
                $prodData = array_merge($request->all(), [
                    'id' => $result['product_id'] ?? null,
                    'title' => $request->post('name') ?: $request->post('title'),
                    'name' => $request->post('name') ?: $request->post('title'),
                    'price' => $request->post('price') ?? $request->post('base_price'),
                ]);
                foreach ($subs as $subEmail) {
                    $mailService->sendVipDropAlert($subEmail, 'VIP Member', $prodData);
                }
            }
        } catch (\Throwable $e) {
            // Non-blocking
        }

        if ($request->isAjax() || $request->isJson()) {
            $result['redirect_url'] = url('/admin/products');
            return $this->json($result, 201);
        }

        Session::flash('success', $result['message'] ?? 'Product created successfully.');
        return $this->redirect('/admin/products');
    }

    public function edit(Request $request, string|int $id): Response
    {
        $data = $this->productService->get((int) $id);
        if (!$data) {
            Session::flash('error', 'Product not found.');
            return $this->redirect('/admin/products');
        }

        $categories = $this->categoryService->list(['status' => 'active']);
        $brands = $this->brandService->list(['status' => 'active']);
        $limitStatus = $this->productService->getCommercialLimitStatus();

        // Load spec template for the product's current category
        $categoryTemplate = [];
        if (!empty($data['product']->category_id)) {
            $categoryTemplate = $this->specificationRepository->getTemplateForCategory((int) $data['product']->category_id);
        }

        return $this->view('admin/products/form', [
            'pageTitle' => 'Edit ' . $data['product']->name . ' - ' . config('app.name') . ' Admin',
            'product' => $data['product'],
            'images' => $data['images'],
            'variants' => $data['variants'] ?? [],
            'specifications' => $data['specifications'],
            'categoryTemplate' => $categoryTemplate,
            'categories' => $categories,
            'brands' => $brands,
            'limitStatus' => $limitStatus,
            'mode' => 'edit',
        ], 'layouts/admin');
    }

    public function update(Request $request, string|int $id): Response
    {
        $adminId = Session::get('admin_id');
        $result = $this->productService->update((int) $id, $request->all(), $_FILES, $adminId);

        if (!$result['success']) {
            if ($request->isAjax() || $request->isJson()) {
                return $this->json($result, $result['code'] ?? 422);
            }

            Session::flash('error', $result['message']);
            Session::set('_old_input', $request->all());
            return $this->redirect("/admin/products/{$id}/edit");
        }

        Session::remove('_old_input');

        if ($request->isAjax() || $request->isJson()) {
            $result['redirect_url'] = url('/admin/products');
            return $this->json($result);
        }

        Session::flash('success', $result['message'] ?? 'Product updated successfully.');
        return $this->redirect('/admin/products');
    }

    public function delete(Request $request, string|int $id): Response
    {
        $adminId = Session::get('admin_id');
        $result = $this->productService->delete((int) $id, $adminId);

        if ($request->isAjax() || $request->isJson()) {
            return $this->json($result, $result['success'] ? 200 : 400);
        }

        if ($result['success']) {
            Session::flash('success', $result['message']);
        } else {
            Session::flash('error', $result['message']);
        }

        return $this->redirect('/admin/products');
    }

    public function toggleStatus(Request $request, string|int $id): Response
    {
        $adminId = Session::get('admin_id');
        $targetStatus = $request->input('status');
        $result = $this->productService->toggleStatus((int) $id, $targetStatus, $adminId);

        if ($request->isAjax() || $request->isJson()) {
            return $this->json($result, $result['success'] ? 200 : 400);
        }

        if ($result['success']) {
            Session::flash('success', $result['message']);
        } else {
            Session::flash('error', $result['message']);
        }

        return $this->redirect('/admin/products');
    }

    public function toggleFeatured(Request $request, string|int $id): Response
    {
        $adminId = Session::get('admin_id');
        $featuredStatus = $request->input('is_featured');
        $statusInt = $featuredStatus !== null ? (int) $featuredStatus : null;
        $result = $this->productService->toggleFeatured((int) $id, $statusInt, $adminId);

        if ($request->isAjax() || $request->isJson()) {
            return $this->json($result, $result['success'] ? 200 : 400);
        }

        if ($result['success']) {
            Session::flash('success', $result['message']);
        } else {
            Session::flash('error', $result['message']);
        }

        return $this->redirect('/admin/products');
    }

    /**
     * Bulk Action on multiple products (Publish, Draft, Archive).
     */
    public function bulkAction(Request $request): Response
    {
        $adminId = Session::get('admin_id');
        $action = $request->input('action');
        $productIds = (array) $request->input('product_ids', []);

        if (empty($productIds)) {
            Session::flash('error', 'No products were selected for bulk action.');
            return $this->redirect('/admin/products');
        }

        $count = 0;
        foreach ($productIds as $id) {
            $id = (int) $id;
            if ($id <= 0) continue;

            if ($action === 'publish') {
                $res = $this->productService->toggleStatus($id, 'published', $adminId);
                if (!empty($res['success'])) $count++;
            } elseif ($action === 'draft') {
                $res = $this->productService->toggleStatus($id, 'draft', $adminId);
                if (!empty($res['success'])) $count++;
            } elseif ($action === 'archive') {
                $res = $this->productService->delete($id, $adminId);
                if (!empty($res['success'])) $count++;
            }
        }

        Session::flash('success', "Bulk action '{$action}' applied successfully to {$count} product(s).");
        return $this->redirect('/admin/products');
    }

    /**
     * AJAX Endpoint: Get specification template for category.
     */
    public function categorySpecs(Request $request, string|int $categoryId): Response
    {
        $catId = is_numeric($categoryId) ? (int) $categoryId : null;
        $template = $this->specificationRepository->getTemplateForCategory($catId);

        return $this->json([
            'success' => true,
            'template' => $template,
        ]);
    }
}
