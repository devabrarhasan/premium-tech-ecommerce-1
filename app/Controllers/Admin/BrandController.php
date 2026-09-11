<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Services\BrandService;

class BrandController extends Controller
{
    private BrandService $brandService;

    public function __construct(?BrandService $brandService = null)
    {
        $this->brandService = $brandService ?? new BrandService();
    }

    public function index(Request $request): Response
    {
        $filters = [
            'search' => $request->query('search', ''),
            'status' => $request->query('status', null),
        ];

        $brands = $this->brandService->list($filters);

        return $this->view('admin/brands/index', [
            'pageTitle' => 'Brands Management - ' . config('app.name') . ' Admin',
            'brands' => $brands,
            'filters' => $filters,
        ], 'layouts/admin');
    }

    public function create(Request $request): Response
    {
        return $this->view('admin/brands/form', [
            'pageTitle' => 'Add New Brand - ' . config('app.name') . ' Admin',
            'brand' => null,
            'mode' => 'create',
        ], 'layouts/admin');
    }

    public function store(Request $request): Response
    {
        $result = $this->brandService->create($request->all());

        if (!$result['success']) {
            if ($request->isAjax() || $request->isJson()) {
                return $this->json($result, $result['code'] ?? 400);
            }

            Session::flash('error', $result['message']);
            return $this->redirect('/admin/brands/create');
        }

        if ($request->isAjax() || $request->isJson()) {
            return $this->json($result, 201);
        }

        Session::flash('success', 'Brand created successfully.');
        return $this->redirect('/admin/brands');
    }

    public function edit(Request $request, string|int $id): Response
    {
        $brand = $this->brandService->get((int) $id);
        if (!$brand) {
            Session::flash('error', 'Brand not found.');
            return $this->redirect('/admin/brands');
        }

        return $this->view('admin/brands/form', [
            'pageTitle' => 'Edit Brand - ' . config('app.name') . ' Admin',
            'brand' => $brand,
            'mode' => 'edit',
        ], 'layouts/admin');
    }

    public function update(Request $request, string|int $id): Response
    {
        $result = $this->brandService->update((int) $id, $request->all());

        if (!$result['success']) {
            if ($request->isAjax() || $request->isJson()) {
                return $this->json($result, $result['code'] ?? 400);
            }

            Session::flash('error', $result['message']);
            return $this->redirect("/admin/brands/{$id}/edit");
        }

        if ($request->isAjax() || $request->isJson()) {
            return $this->json($result);
        }

        Session::flash('success', 'Brand updated successfully.');
        return $this->redirect('/admin/brands');
    }

    public function delete(Request $request, string|int $id): Response
    {
        $result = $this->brandService->delete((int) $id);

        if ($request->isAjax() || $request->isJson()) {
            return $this->json($result, $result['success'] ? 200 : 400);
        }

        if ($result['success']) {
            Session::flash('success', $result['message']);
        } else {
            Session::flash('error', $result['message']);
        }

        return $this->redirect('/admin/brands');
    }

    public function toggleStatus(Request $request, string|int $id): Response
    {
        $result = $this->brandService->toggleStatus((int) $id);

        if ($request->isAjax() || $request->isJson()) {
            return $this->json($result, $result['success'] ? 200 : 400);
        }

        if ($result['success']) {
            Session::flash('success', $result['message']);
        } else {
            Session::flash('error', $result['message']);
        }

        return $this->redirect('/admin/brands');
    }
}
