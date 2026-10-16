<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Repositories\LiveStoreRepository;

class AdminLiveStoreController extends Controller
{
    private LiveStoreRepository $storeRepo;

    public function __construct(?LiveStoreRepository $storeRepo = null)
    {
        $this->storeRepo = $storeRepo ?? new LiveStoreRepository();
    }

    /**
     * Display listing of offline live stores.
     */
    public function index(Request $request): Response
    {
        $filters = [
            'search' => trim((string)$request->query('search', '')),
            'status' => $request->query('status', null),
        ];

        $stores = $this->storeRepo->list($filters);

        return $this->view('admin/live_stores/index', [
            'pageTitle' => 'Live Store Management — ' . config('app.name', 'TechStore') . ' Admin',
            'stores' => $stores,
            'filters' => $filters,
        ], 'layouts/admin');
    }

    /**
     * Show form to add a new offline live store.
     */
    public function create(Request $request): Response
    {
        return $this->view('admin/live_stores/form', [
            'pageTitle' => 'Add Live Store — ' . config('app.name', 'TechStore') . ' Admin',
            'store' => null,
            'mode' => 'create',
        ], 'layouts/admin');
    }

    /**
     * Store a newly created live store in database.
     */
    public function store(Request $request): Response
    {
        $name = trim((string)$request->post('name', ''));
        $address = trim((string)$request->post('address', ''));
        $contact = trim((string)($request->post('contact') ?: $request->post('phone', '')));
        $hours = trim((string)($request->post('hours') ?: $request->post('operating_hours', '')));

        if (empty($name)) {
            if ($request->isAjax() || $request->isJson()) {
                return $this->json(['success' => false, 'message' => 'Store name is required.'], 422);
            }
            Session::flash('error', 'Store name is required.');
            return $this->redirect('/admin/live-stores');
        }

        if (empty($address)) {
            if ($request->isAjax() || $request->isJson()) {
                return $this->json(['success' => false, 'message' => 'Physical address is required.'], 422);
            }
            Session::flash('error', 'Physical address is required.');
            return $this->redirect('/admin/live-stores');
        }

        $data = [
            'name' => $name,
            'branch_name' => $request->post('branch_name', ''),
            'badge' => $request->post('badge', 'Offline Store'),
            'address' => $address,
            'city' => $request->post('city', 'Dhaka'),
            'phone' => $contact,
            'contact' => $contact,
            'email' => $request->post('email', ''),
            'operating_hours' => $hours,
            'hours' => $hours,
            'map_link' => $request->post('map_link', ''),
            'sort_order' => (int)$request->post('sort_order', 0),
            'status' => $request->post('status', 'active'),
        ];

        $storeId = $this->storeRepo->createStore($data);

        if ($request->isAjax() || $request->isJson()) {
            return $this->json([
                'success' => true,
                'message' => 'Store address added successfully.',
                'store_id' => $storeId,
                'store' => array_merge(['id' => $storeId], $data),
            ], 201);
        }

        Session::flash('success', 'Store "' . $name . '" has been added successfully.');
        return $this->redirect('/admin/live-stores');
    }

    /**
     * Show form to edit an existing live store.
     */
    public function edit(Request $request, string|int $id): Response
    {
        $store = $this->storeRepo->find((int)$id);

        if (!$store) {
            Session::flash('error', 'Live store location not found.');
            return $this->redirect('/admin/live-stores');
        }

        return $this->view('admin/live_stores/form', [
            'pageTitle' => 'Edit Live Store — ' . config('app.name', 'TechStore') . ' Admin',
            'store' => is_array($store) ? $store : (array)$store,
            'mode' => 'edit',
        ], 'layouts/admin');
    }

    /**
     * Update an existing live store.
     */
    public function update(Request $request, string|int $id): Response
    {
        $storeId = (int)$id;
        $existing = $this->storeRepo->find($storeId);

        if (!$existing) {
            if ($request->isAjax() || $request->isJson()) {
                return $this->json(['success' => false, 'message' => 'Store location not found.'], 404);
            }
            Session::flash('error', 'Live store location not found.');
            return $this->redirect('/admin/live-stores');
        }

        $name = trim((string)$request->post('name', ''));
        $address = trim((string)$request->post('address', ''));
        $contact = trim((string)($request->post('contact') ?: $request->post('phone', '')));
        $hours = trim((string)($request->post('hours') ?: $request->post('operating_hours', '')));

        if (empty($name)) {
            if ($request->isAjax() || $request->isJson()) {
                return $this->json(['success' => false, 'message' => 'Store name cannot be empty.'], 422);
            }
            Session::flash('error', 'Store name cannot be empty.');
            return $this->redirect('/admin/live-stores');
        }

        if (empty($address)) {
            if ($request->isAjax() || $request->isJson()) {
                return $this->json(['success' => false, 'message' => 'Physical address cannot be empty.'], 422);
            }
            Session::flash('error', 'Physical address cannot be empty.');
            return $this->redirect('/admin/live-stores');
        }

        $data = [
            'name' => $name,
            'branch_name' => $request->post('branch_name', ''),
            'badge' => $request->post('badge', 'Offline Store'),
            'address' => $address,
            'city' => $request->post('city', 'Dhaka'),
            'phone' => $contact,
            'contact' => $contact,
            'email' => $request->post('email', ''),
            'operating_hours' => $hours,
            'hours' => $hours,
            'map_link' => $request->post('map_link', ''),
            'sort_order' => (int)$request->post('sort_order', 0),
            'status' => $request->post('status', 'active'),
        ];

        $updated = $this->storeRepo->updateStore($storeId, $data);

        if ($request->isAjax() || $request->isJson()) {
            return $this->json([
                'success' => $updated,
                'message' => $updated ? 'Store address updated successfully.' : 'Failed to update store.',
                'store' => array_merge(['id' => $storeId], $data),
            ]);
        }

        Session::flash('success', 'Store address details updated successfully.');
        return $this->redirect('/admin/live-stores');
    }

    /**
     * Delete a live store.
     */
    public function delete(Request $request, string|int $id): Response
    {
        $storeId = (int)$id;
        $deleted = $this->storeRepo->deleteStore($storeId);

        if ($request->isAjax() || $request->isJson()) {
            return $this->json([
                'success' => $deleted,
                'message' => $deleted ? 'Store removed successfully.' : 'Could not delete store.',
            ]);
        }

        if ($deleted) {
            Session::flash('success', 'Live store location deleted successfully.');
        } else {
            Session::flash('error', 'Could not delete live store.');
        }

        return $this->redirect('/admin/live-stores');
    }

    /**
     * Toggle active/inactive status.
     */
    public function toggleStatus(Request $request, string|int $id): Response
    {
        $storeId = (int)$id;
        $toggled = $this->storeRepo->toggleStatus($storeId);

        if ($request->isAjax() || $request->isJson()) {
            return $this->json([
                'success' => $toggled,
                'message' => 'Store status updated successfully.',
            ]);
        }

        Session::flash('success', 'Store status toggled successfully.');
        return $this->redirect('/admin/live-stores');
    }
}
