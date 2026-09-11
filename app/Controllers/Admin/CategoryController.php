<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Services\CategoryService;

class CategoryController extends Controller
{
    private CategoryService $categoryService;

    public function __construct(?CategoryService $categoryService = null)
    {
        $this->categoryService = $categoryService ?? new CategoryService();
    }

    public function index(Request $request): Response
    {
        $filters = [
            'search' => $request->query('search', ''),
            'parent_id' => $request->query('parent_id', null),
            'status' => $request->query('status', null),
        ];

        $categories = $this->categoryService->list($filters);
        $parents = $this->categoryService->getParents();

        return $this->view('admin/categories/index', [
            'pageTitle' => 'Categories & Subcategories - ' . config('app.name') . ' Admin',
            'categories' => $categories,
            'parents' => $parents,
            'filters' => $filters,
        ], 'layouts/admin');
    }

    public function create(Request $request): Response
    {
        $parents = $this->categoryService->getParents();

        return $this->view('admin/categories/form', [
            'pageTitle' => 'Add New Category - ' . config('app.name') . ' Admin',
            'category' => null,
            'parents' => $parents,
            'mode' => 'create',
        ], 'layouts/admin');
    }

    public function store(Request $request): Response
    {
        $result = $this->categoryService->create($request->all());

        if (!$result['success']) {
            if ($request->isAjax() || $request->isJson()) {
                return $this->json($result, $result['code'] ?? 400);
            }

            Session::flash('error', $result['message']);
            return $this->redirect('/admin/categories/create');
        }

        if ($request->isAjax() || $request->isJson()) {
            return $this->json($result, 201);
        }

        Session::flash('success', 'Category created successfully.');
        return $this->redirect('/admin/categories');
    }

    public function edit(Request $request, string|int $id): Response
    {
        $category = $this->categoryService->get((int) $id);
        if (!$category) {
            Session::flash('error', 'Category not found.');
            return $this->redirect('/admin/categories');
        }

        $parents = $this->categoryService->getParents((int) $id);

        return $this->view('admin/categories/form', [
            'pageTitle' => 'Edit Category - ' . config('app.name') . ' Admin',
            'category' => $category,
            'parents' => $parents,
            'mode' => 'edit',
        ], 'layouts/admin');
    }

    public function update(Request $request, string|int $id): Response
    {
        $result = $this->categoryService->update((int) $id, $request->all());

        if (!$result['success']) {
            if ($request->isAjax() || $request->isJson()) {
                return $this->json($result, $result['code'] ?? 400);
            }

            Session::flash('error', $result['message']);
            return $this->redirect("/admin/categories/{$id}/edit");
        }

        if ($request->isAjax() || $request->isJson()) {
            return $this->json($result);
        }

        Session::flash('success', 'Category updated successfully.');
        return $this->redirect('/admin/categories');
    }

    public function delete(Request $request, string|int $id): Response
    {
        $result = $this->categoryService->delete((int) $id);

        if ($request->isAjax() || $request->isJson()) {
            return $this->json($result, $result['success'] ? 200 : 400);
        }

        if ($result['success']) {
            Session::flash('success', $result['message']);
        } else {
            Session::flash('error', $result['message']);
        }

        return $this->redirect('/admin/categories');
    }

    public function toggleStatus(Request $request, string|int $id): Response
    {
        $result = $this->categoryService->toggleStatus((int) $id);

        if ($request->isAjax() || $request->isJson()) {
            return $this->json($result, $result['success'] ? 200 : 400);
        }

        if ($result['success']) {
            Session::flash('success', $result['message']);
        } else {
            Session::flash('error', $result['message']);
        }

        return $this->redirect('/admin/categories');
    }
}
