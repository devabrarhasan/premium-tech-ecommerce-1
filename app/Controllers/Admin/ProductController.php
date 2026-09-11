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
        $brands = $this->brandService->list(['status' => 'active']);

        $totalPages = max(1, (int) ceil($listData['total'] / $limit));

        return $this->view('admin/products/index', [
            'pageTitle' => 'Products Catalog - ' . config('app.name') . ' Admin',
            'products' => $listData['products'],
            'total' => $listData['total'],
            'limitStatus' => $listData['limit_status'],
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
            'mode' => 'create',
        ], 'layouts/admin');
    }

    public function store(Request $request): Response
    {
        $adminId = Session::get('admin_id');
        $result = $this->productService->create($request->all(), $adminId);

        if (!$result['success']) {
            if ($request->isAjax() || $request->isJson()) {
                return $this->json($result, $result['code'] ?? 422);
            }

            Session::flash('error', $result['message']);
            return $this->redirect('/admin/products/create');
        }

        if ($request->isAjax() || $request->isJson()) {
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
            'variants' => $data['variants'],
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
        $result = $this->productService->update((int) $id, $request->all(), $adminId);

        if (!$result['success']) {
            if ($request->isAjax() || $request->isJson()) {
                return $this->json($result, $result['code'] ?? 422);
            }

            Session::flash('error', $result['message']);
            return $this->redirect("/admin/products/{$id}/edit");
        }

        if ($request->isAjax() || $request->isJson()) {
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
