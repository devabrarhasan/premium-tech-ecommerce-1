<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Repositories\CouponRepository;

class CouponController extends Controller
{
    private CouponRepository $couponRepo;

    public function __construct(?CouponRepository $couponRepo = null)
    {
        $this->couponRepo = $couponRepo ?? new CouponRepository();
    }

    /**
     * Display coupon listings with filter and stats (PRD Section 94).
     */
    public function index(Request $request): Response
    {
        $filters = [
            'search' => $request->query('search', ''),
            'status' => $request->query('status', ''),
        ];

        $coupons = $this->couponRepo->getAllWithStats($filters);

        return $this->view('admin/coupons/index', [
            'pageTitle' => 'Coupon Management - ' . config('app.name', 'TechStore') . ' Admin',
            'coupons' => $coupons,
            'filters' => $filters,
        ], 'layouts/admin');
    }

    /**
     * Show coupon creation form.
     */
    public function create(Request $request): Response
    {
        return $this->view('admin/coupons/form', [
            'pageTitle' => 'Create New Coupon - ' . config('app.name', 'TechStore') . ' Admin',
            'coupon' => null,
            'mode' => 'create',
        ], 'layouts/admin');
    }

    /**
     * Store newly created coupon.
     */
    public function store(Request $request): Response
    {
        $data = $request->all();
        $code = strtoupper(trim((string) ($data['code'] ?? '')));

        if ($code === '') {
            return $this->handleError($request, 'Coupon code is required.', '/admin/coupons/create');
        }

        // Check if code already exists
        $existing = $this->couponRepo->findByCode($code);
        if ($existing) {
            return $this->handleError($request, "A coupon with the code '{$code}' already exists.", '/admin/coupons/create');
        }

        $discountType = ($data['discount_type'] ?? 'percentage') === 'fixed' ? 'fixed' : 'percentage';
        $discountAmount = (float) ($data['discount_amount'] ?? 0.00);

        if ($discountAmount <= 0.00) {
            return $this->handleError($request, 'Discount value must be greater than zero.', '/admin/coupons/create');
        }

        if ($discountType === 'percentage' && $discountAmount > 100.00) {
            return $this->handleError($request, 'Percentage discount cannot exceed 100%.', '/admin/coupons/create');
        }

        $couponId = $this->couponRepo->createCoupon($data);

        if ($this->wantsJson($request)) {
            return $this->json([
                'success' => true,
                'message' => "Coupon '{$code}' created successfully.",
                'coupon_id' => $couponId,
            ], 201);
        }

        Session::flash('success', "Coupon '{$code}' created successfully.");
        return $this->redirect('/admin/coupons');
    }

    /**
     * Show coupon edit form.
     */
    public function edit(Request $request, string|int $id): Response
    {
        $coupon = $this->couponRepo->find((int) $id);

        if (!$coupon) {
            Session::flash('error', 'Coupon not found.');
            return $this->redirect('/admin/coupons');
        }

        return $this->view('admin/coupons/form', [
            'pageTitle' => 'Edit Coupon - ' . config('app.name', 'TechStore') . ' Admin',
            'coupon' => $coupon,
            'mode' => 'edit',
        ], 'layouts/admin');
    }

    /**
     * Update existing coupon.
     */
    public function update(Request $request, string|int $id): Response
    {
        $couponId = (int) $id;
        $coupon = $this->couponRepo->find($couponId);

        if (!$coupon) {
            return $this->handleError($request, 'Coupon not found.', '/admin/coupons');
        }

        $data = $request->all();
        $code = strtoupper(trim((string) ($data['code'] ?? '')));

        if ($code === '') {
            return $this->handleError($request, 'Coupon code is required.', "/admin/coupons/{$couponId}/edit");
        }

        // Check if code belongs to another coupon
        $existing = $this->couponRepo->findByCode($code);
        if ($existing && (int) $existing->id !== $couponId) {
            return $this->handleError($request, "A coupon with the code '{$code}' already exists.", "/admin/coupons/{$couponId}/edit");
        }

        $discountType = ($data['discount_type'] ?? 'percentage') === 'fixed' ? 'fixed' : 'percentage';
        $discountAmount = (float) ($data['discount_amount'] ?? 0.00);

        if ($discountAmount <= 0.00) {
            return $this->handleError($request, 'Discount value must be greater than zero.', "/admin/coupons/{$couponId}/edit");
        }

        if ($discountType === 'percentage' && $discountAmount > 100.00) {
            return $this->handleError($request, 'Percentage discount cannot exceed 100%.', "/admin/coupons/{$couponId}/edit");
        }

        $this->couponRepo->updateCoupon($couponId, $data);

        if ($this->wantsJson($request)) {
            return $this->json([
                'success' => true,
                'message' => "Coupon '{$code}' updated successfully.",
            ]);
        }

        Session::flash('success', "Coupon '{$code}' updated successfully.");
        return $this->redirect('/admin/coupons');
    }

    /**
     * Delete coupon.
     */
    public function delete(Request $request, string|int $id): Response
    {
        $couponId = (int) $id;
        $deleted = $this->couponRepo->deleteCoupon($couponId);

        if ($this->wantsJson($request)) {
            return $this->json([
                'success' => $deleted,
                'message' => $deleted ? 'Coupon permanently deleted successfully.' : 'Failed to delete coupon.',
            ]);
        }

        if ($deleted) {
            Session::flash('success', 'Coupon permanently deleted successfully.');
        } else {
            Session::flash('error', 'Failed to delete coupon.');
        }

        return $this->redirect('/admin/coupons');
    }

    /**
     * Toggle coupon status (active / inactive).
     */
    public function toggleStatus(Request $request, string|int $id): Response
    {
        $couponId = (int) $id;
        $existing = $this->couponRepo->find($couponId);

        if (!$existing) {
            return $this->handleError($request, 'Coupon not found.', '/admin/coupons');
        }

        if (!empty($existing->end_date) && strtotime((string) $existing->end_date) < time()) {
            return $this->handleError($request, 'Cannot disable or enable an expired coupon. Please update its expiration date first.', '/admin/coupons');
        }

        $this->couponRepo->toggleStatus($couponId);
        $coupon = $this->couponRepo->find($couponId);

        $newStatus = $coupon ? $coupon->status : 'unknown';

        if ($this->wantsJson($request)) {
            return $this->json([
                'success' => true,
                'message' => "Coupon status updated to {$newStatus}.",
                'status' => $newStatus,
            ]);
        }

        Session::flash('success', "Coupon status updated to {$newStatus}.");
        return $this->redirect('/admin/coupons');
    }

    /**
     * Helper for standardized error responses.
     */
    private function handleError(Request $request, string $message, string $redirectUrl): Response
    {
        if ($this->wantsJson($request)) {
            return $this->json([
                'success' => false,
                'message' => $message,
            ], 422);
        }

        Session::flash('error', $message);
        return $this->redirect($redirectUrl);
    }

    /**
     * Detect if request expects a JSON response.
     */
    private function wantsJson(Request $request): bool
    {
        return $request->isAjax() || $request->isJson() || str_contains($request->header('Accept', ''), 'application/json');
    }
}
