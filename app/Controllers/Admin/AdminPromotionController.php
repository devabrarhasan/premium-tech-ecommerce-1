<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Repositories\PromotionRepository;

class AdminPromotionController extends Controller
{
    private PromotionRepository $promotionRepo;

    public function __construct(?PromotionRepository $promotionRepo = null)
    {
        $this->promotionRepo = $promotionRepo ?? new PromotionRepository();
    }

    /**
     * Display promotion campaigns listing with filter and KPI stats (PRD Section 95 & 96).
     */
    public function index(Request $request): Response
    {
        $filters = [
            'search' => trim((string) $request->query('search', '')),
            'status' => trim((string) $request->query('status', 'all')),
            'discount_type' => trim((string) $request->query('discount_type', '')),
            'sort' => trim((string) $request->query('sort', 'newest')),
        ];

        $data = $this->promotionRepo->getAllWithStats($filters);

        return $this->view('admin/promotions/index', [
            'pageTitle' => 'Promotions & Flash Sales - ' . config('app.name', 'TechStore') . ' Admin',
            'promotions' => $data['promotions'],
            'stats' => $data['stats'],
            'filters' => $filters,
        ], 'layouts/admin');
    }

    /**
     * Show promotion creation form.
     */
    public function create(Request $request): Response
    {
        $products = $this->promotionRepo->getAllActiveProductsForSelection();

        return $this->view('admin/promotions/form', [
            'pageTitle' => 'Create Promotion Campaign - ' . config('app.name', 'TechStore') . ' Admin',
            'promotion' => null,
            'products' => $products,
            'selectedProductIds' => [],
            'mode' => 'create',
        ], 'layouts/admin');
    }

    /**
     * Store newly created promotion campaign.
     */
    public function store(Request $request): Response
    {
        $data = $request->post() ?? [];
        $name = trim((string) ($data['name'] ?? ''));

        if ($name === '') {
            return $this->handleError($request, 'Campaign name is required.', '/admin/promotions/create');
        }

        // Generate or clean slug
        $slug = trim((string) ($data['slug'] ?? ''));
        if ($slug === '') {
            $slug = preg_replace('/[^a-z0-9]+/i', '-', strtolower($name));
            $slug = trim((string) $slug, '-');
        } else {
            $slug = preg_replace('/[^a-z0-9]+/i', '-', strtolower($slug));
            $slug = trim((string) $slug, '-');
        }

        if ($slug === '') {
            return $this->handleError($request, 'A valid slug is required.', '/admin/promotions/create');
        }

        // Check unique slug
        $existing = $this->promotionRepo->findBySlug($slug);
        if ($existing) {
            return $this->handleError($request, "A promotion with the slug '{$slug}' already exists.", '/admin/promotions/create');
        }

        // Validate discount
        $discountType = ($data['discount_type'] ?? 'percentage') === 'fixed' ? 'fixed' : 'percentage';
        $discountValue = (float) ($data['discount_value'] ?? 0.00);

        if ($discountValue < 0.00) {
            return $this->handleError($request, 'Discount value cannot be negative.', '/admin/promotions/create');
        }

        if ($discountType === 'percentage' && $discountValue > 100.00) {
            return $this->handleError($request, 'Percentage discount cannot exceed 100%.', '/admin/promotions/create');
        }

        // Validate dates
        $startDate = !empty($data['start_date']) ? (string) $data['start_date'] : date('Y-m-d H:i');
        $endDate = !empty($data['end_date']) ? (string) $data['end_date'] : date('Y-m-d H:i', strtotime('+7 days'));

        if (strtotime($endDate) <= strtotime($startDate)) {
            return $this->handleError($request, 'End date must be chronologically after the start date.', '/admin/promotions/create');
        }

        // Validate ending alert date & time (Requirement 2)
        $alertBeforeEndAt = !empty($data['alert_before_end_at']) ? trim((string) $data['alert_before_end_at']) : '';
        if ($alertBeforeEndAt === '') {
            $endTs = strtotime($endDate);
            $startTs = strtotime($startDate);
            if ($endTs - $startTs > 86400) {
                $alertBeforeEndAt = date('Y-m-d H:i:s', $endTs - 86400);
            } else {
                $alertBeforeEndAt = date('Y-m-d H:i:s', max($startTs, $endTs - 3600));
            }
        } elseif (strtotime($alertBeforeEndAt) >= strtotime($endDate)) {
            return $this->handleError($request, 'Ending alert date & time must be strictly before the promotion end date & time.', '/admin/promotions/create');
        }

        // Optional banner image reference if provided via API
        $bannerUrl = !empty($data['banner_image']) ? trim((string) $data['banner_image']) : null;

        // Selected product IDs
        $productIds = [];
        if (!empty($data['product_ids']) && is_array($data['product_ids'])) {
            $productIds = array_map('intval', $data['product_ids']);
        }

        $payload = [
            'name' => $name,
            'slug' => $slug,
            'description' => $data['description'] ?? '',
            'banner_image' => $bannerUrl,
            'discount_type' => $discountType,
            'discount_value' => $discountValue,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'alert_before_end_at' => $alertBeforeEndAt,
            'is_flash_sale' => !empty($data['is_flash_sale']) ? 1 : 0,
            'status' => ($data['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active',
        ];

        $promotionId = $this->promotionRepo->createPromotion($payload, $productIds);

        // Dispatch Admin Notification for Promotion Added
        try {
            $notifRepo = new \App\Repositories\NotificationRepository();
            $notifRepo->createNotification(
                null,
                'promotions',
                'Promotion Added',
                "Promotion campaign '{$name}' has been added (Valid: " . date('d M Y, h:i A', strtotime($startDate)) . " to " . date('d M Y, h:i A', strtotime($endDate)) . "). Alert set for: " . date('d M Y, h:i A', strtotime($alertBeforeEndAt)) . ".",
                "/admin/promotions"
            );
        } catch (\Throwable $ne) {
            // Non-blocking
        }

        if ($this->wantsJson($request)) {
            return $this->json([
                'success' => true,
                'message' => "Promotion '{$name}' created successfully.",
                'promotion_id' => $promotionId,
            ], 201);
        }

        Session::flash('success', "Promotion '{$name}' created successfully.");
        return $this->redirect('/admin/promotions');
    }

    /**
     * Show promotion edit form.
     */
    public function edit(Request $request, string|int $id): Response
    {
        $promoId = (int) $id;
        $promotion = $this->promotionRepo->findById($promoId);

        if (!$promotion) {
            Session::flash('error', 'Promotion campaign not found.');
            return $this->redirect('/admin/promotions');
        }

        $products = $this->promotionRepo->getAllActiveProductsForSelection();

        return $this->view('admin/promotions/form', [
            'pageTitle' => 'Edit Promotion - ' . config('app.name', 'TechStore') . ' Admin',
            'promotion' => $promotion,
            'products' => $products,
            'selectedProductIds' => $promotion['product_ids'] ?? [],
            'mode' => 'edit',
        ], 'layouts/admin');
    }

    /**
     * Update existing promotion campaign.
     */
    public function update(Request $request, string|int $id): Response
    {
        $promoId = (int) $id;
        $promotion = $this->promotionRepo->findById($promoId);

        if (!$promotion) {
            return $this->handleError($request, 'Promotion campaign not found.', '/admin/promotions');
        }

        $data = $request->post() ?? [];
        $name = trim((string) ($data['name'] ?? ''));

        if ($name === '') {
            return $this->handleError($request, 'Campaign name is required.', "/admin/promotions/{$promoId}/edit");
        }

        $slug = trim((string) ($data['slug'] ?? ''));
        if ($slug === '') {
            $slug = preg_replace('/[^a-z0-9]+/i', '-', strtolower($name));
            $slug = trim((string) $slug, '-');
        } else {
            $slug = preg_replace('/[^a-z0-9]+/i', '-', strtolower($slug));
            $slug = trim((string) $slug, '-');
        }

        if ($slug === '') {
            return $this->handleError($request, 'A valid slug is required.', "/admin/promotions/{$promoId}/edit");
        }

        // Check if slug belongs to another promotion
        $existing = $this->promotionRepo->findBySlug($slug);
        if ($existing && (int) $existing['id'] !== $promoId) {
            return $this->handleError($request, "A promotion with the slug '{$slug}' already exists.", "/admin/promotions/{$promoId}/edit");
        }

        $discountType = ($data['discount_type'] ?? 'percentage') === 'fixed' ? 'fixed' : 'percentage';
        $discountValue = (float) ($data['discount_value'] ?? 0.00);

        if ($discountValue < 0.00) {
            return $this->handleError($request, 'Discount value cannot be negative.', "/admin/promotions/{$promoId}/edit");
        }

        if ($discountType === 'percentage' && $discountValue > 100.00) {
            return $this->handleError($request, 'Percentage discount cannot exceed 100%.', "/admin/promotions/{$promoId}/edit");
        }

        $startDate = !empty($data['start_date']) ? (string) $data['start_date'] : $promotion['start_date'];
        $endDate = !empty($data['end_date']) ? (string) $data['end_date'] : $promotion['end_date'];

        if (strtotime($endDate) <= strtotime($startDate)) {
            return $this->handleError($request, 'End date must be chronologically after the start date.', "/admin/promotions/{$promoId}/edit");
        }

        // Validate ending alert date & time (Requirement 2)
        $alertBeforeEndAt = !empty($data['alert_before_end_at']) ? trim((string) $data['alert_before_end_at']) : (!empty($promotion['alert_before_end_at']) ? $promotion['alert_before_end_at'] : '');
        if ($alertBeforeEndAt === '') {
            $endTs = strtotime($endDate);
            $startTs = strtotime($startDate);
            if ($endTs - $startTs > 86400) {
                $alertBeforeEndAt = date('Y-m-d H:i:s', $endTs - 86400);
            } else {
                $alertBeforeEndAt = date('Y-m-d H:i:s', max($startTs, $endTs - 3600));
            }
        } elseif (strtotime($alertBeforeEndAt) >= strtotime($endDate)) {
            return $this->handleError($request, 'Ending alert date & time must be strictly before the promotion end date & time.', "/admin/promotions/{$promoId}/edit");
        }

        // Retain existing banner or update if explicitly provided via API
        $bannerUrl = !empty($data['banner_image']) ? trim((string) $data['banner_image']) : ($promotion['banner_image'] ?? null);

        // Selected products
        $productIds = [];
        if (isset($data['product_ids']) && is_array($data['product_ids'])) {
            $productIds = array_map('intval', $data['product_ids']);
        }

        $payload = [
            'name' => $name,
            'slug' => $slug,
            'description' => $data['description'] ?? '',
            'banner_image' => $bannerUrl,
            'discount_type' => $discountType,
            'discount_value' => $discountValue,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'alert_before_end_at' => $alertBeforeEndAt,
            'is_flash_sale' => !empty($data['is_flash_sale']) ? 1 : 0,
            'status' => ($data['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active',
        ];

        $this->promotionRepo->updatePromotion($promoId, $payload, $productIds);

        if ($this->wantsJson($request)) {
            return $this->json([
                'success' => true,
                'message' => "Promotion '{$name}' updated successfully.",
            ]);
        }

        Session::flash('success', "Promotion '{$name}' updated successfully.");
        return $this->redirect('/admin/promotions');
    }

    /**
     * Delete promotion.
     */
    public function delete(Request $request, string|int $id): Response
    {
        $promoId = (int) $id;
        $this->promotionRepo->deletePromotion($promoId);

        if ($this->wantsJson($request)) {
            return $this->json([
                'success' => true,
                'message' => 'Promotion campaign deleted successfully.',
            ]);
        }

        Session::flash('success', 'Promotion campaign deleted successfully.');
        return $this->redirect('/admin/promotions');
    }

    /**
     * Toggle promotion status (active / inactive).
     */
    public function toggleStatus(Request $request, string|int $id): Response
    {
        $promoId = (int) $id;
        $this->promotionRepo->toggleStatus($promoId);

        if ($this->wantsJson($request)) {
            return $this->json([
                'success' => true,
                'message' => 'Promotion status updated.',
            ]);
        }

        Session::flash('success', 'Promotion status updated.');
        return $this->redirect('/admin/promotions');
    }

    /**
     * Upload helper for banner image.
     */
    private function handleBannerUpload(array $file): ?string
    {
        $ext = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

        if (!in_array($ext, $allowed, true)) {
            return null;
        }

        $uploadDir = ROOT_PATH . '/public/assets/images/promotions';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $filename = 'promo_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $target = $uploadDir . '/' . $filename;

        if (move_uploaded_file($file['tmp_name'], $target)) {
            return '/assets/images/promotions/' . $filename;
        }

        return null;
    }

    /**
     * Standard error handler.
     */
    private function handleError(Request $request, string $message, string $redirectUrl): Response
    {
        if ($this->wantsJson($request)) {
            return $this->json([
                'success' => false,
                'error' => $message,
            ], 422);
        }

        Session::flash('error', $message);
        return $this->redirect($redirectUrl);
    }

    /**
     * Determine if JSON is requested.
     */
    private function wantsJson(Request $request): bool
    {
        $accept = (string) $request->header('Accept', '');
        return str_contains($accept, 'application/json') || $request->isAjax();
    }
}
