<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Repositories\UserRepository;

class AdminCustomerController extends Controller
{
    private UserRepository $userRepo;

    public function __construct(?UserRepository $userRepo = null)
    {
        $this->userRepo = $userRepo ?? new UserRepository();
    }

    /**
     * Admin Customers Listing with Search, Status Filtering, Sorting, and KPIs.
     * Conforms to PRD Section 92 (Customer Admin Table) and Worklog Step 33.
     */
    public function index(Request $request): Response
    {
        $page = max(1, (int) $request->query('page', 1));
        $perPage = 15;

        $filters = [
            'search' => trim((string) $request->query('search', '')),
            'status' => trim((string) $request->query('status', 'all')),
            'sort' => trim((string) $request->query('sort', 'joined_desc')),
        ];

        $data = $this->userRepo->getCustomersForAdmin($filters, $page, $perPage);

        return $this->view('admin/customers/index', [
            'pageTitle' => 'Customers Management — ' . config('app.name', 'TechStore') . ' Admin',
            'customers' => $data['customers'],
            'total' => $data['total'],
            'currentPage' => $data['current_page'],
            'totalPages' => $data['last_page'],
            'perPage' => $data['per_page'],
            'kpis' => $data['kpis'],
            'filters' => $filters,
        ], 'layouts/admin');
    }

    /**
     * Admin Customer Profile Details with Connected Data Tabs (PRD Section 92 & Worklog Step 33).
     * Connected Tabs: Profile, Orders, Reviews, Wishlist, Addresses.
     */
    public function show(Request $request, int|string|null $id = null): Response
    {
        $customerId = (int) ($id !== null ? $id : ($request->param('id') ?? $request->query('id', 0)));
        $customer = $this->userRepo->findCustomerForAdmin($customerId);

        if (!$customer) {
            Session::flash('error', "Customer #{$customerId} could not be found.");
            return $this->redirect('/admin/customers');
        }

        $activeTab = strtolower(trim((string) $request->query('tab', 'profile')));
        $validTabs = ['profile', 'orders', 'reviews', 'wishlist', 'addresses'];
        if (!in_array($activeTab, $validTabs, true)) {
            $activeTab = 'profile';
        }

        // Retrieve connected customer datasets
        $orders = $this->userRepo->getCustomerOrdersForAdmin($customerId);
        $reviews = $this->userRepo->getCustomerReviewsForAdmin($customerId);
        $wishlist = $this->userRepo->getCustomerWishlistForAdmin($customerId);
        $addresses = $this->userRepo->getCustomerAddressesForAdmin($customerId);

        return $this->view('admin/customers/show', [
            'pageTitle' => "Customer: {$customer['name']} — " . config('app.name', 'TechStore') . ' Admin',
            'customer' => $customer,
            'activeTab' => $activeTab,
            'orders' => $orders,
            'reviews' => $reviews,
            'wishlist' => $wishlist,
            'addresses' => $addresses,
        ], 'layouts/admin');
    }

    /**
     * Update customer account status (active, inactive, banned).
     */
    public function updateStatus(Request $request, int|string|null $id = null): Response
    {
        $customerId = (int) ($id !== null ? $id : ($request->param('id') ?? $request->query('id', 0)));
        $customer = $this->userRepo->findCustomerForAdmin($customerId);

        if (!$customer) {
            Session::flash('error', "Customer #{$customerId} could not be found.");
            return $this->redirect('/admin/customers');
        }

        $newStatus = strtolower(trim((string) $request->input('status', '')));
        $allowed = ['active', 'inactive', 'banned'];

        if (!in_array($newStatus, $allowed, true)) {
            Session::flash('error', "Invalid account status '{$newStatus}'. Allowed: active, inactive, banned.");
            return $this->redirect("/admin/customers/{$customerId}");
        }

        $success = $this->userRepo->updateCustomerStatus($customerId, $newStatus);

        if ($success) {
            Session::flash('success', "Customer #{$customerId} ({$customer['name']}) status updated to '{$newStatus}'.");
        } else {
            Session::flash('error', "Failed to update status for customer #{$customerId}.");
        }

        return $this->redirect("/admin/customers/{$customerId}");
    }
}
