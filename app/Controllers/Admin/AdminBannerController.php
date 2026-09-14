<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Repositories\BannerRepository;

class AdminBannerController extends Controller
{
    private BannerRepository $bannerRepo;

    public function __construct(?BannerRepository $bannerRepo = null)
    {
        $this->bannerRepo = $bannerRepo ?? new BannerRepository();
    }

    /**
     * Display filtered listing of banners with KPI metrics and status tabs (PRD Section 98).
     */
    public function index(Request $request): Response
    {
        $filters = [
            'status' => $request->query('status') ?? 'all',
            'search' => $request->query('search') ?? '',
            'position' => $request->query('position') ?? '',
        ];

        $banners = $this->bannerRepo->getAllWithFilters($filters);
        $stats = $this->bannerRepo->getStats();

        return $this->view('admin/banners/index', [
            'pageTitle' => 'Banner Management - ' . config('app.name', 'TechStore') . ' Admin',
            'banners' => $banners,
            'stats' => $stats,
            'filters' => $filters,
        ], 'layouts/admin');
    }

    /**
     * Show form for creating a new banner.
     */
    public function create(Request $request): Response
    {
        return $this->view('admin/banners/form', [
            'pageTitle' => 'Create Banner - ' . config('app.name', 'TechStore') . ' Admin',
            'banner' => null,
            'isEdit' => false,
        ], 'layouts/admin');
    }

    /**
     * Store a newly created banner.
     */
    public function store(Request $request): Response
    {
        $data = $request->all();

        // Handle desktop image
        $desktopImage = trim((string) ($data['desktop_image'] ?? ''));
        if (!empty($_FILES['desktop_image_file']['name']) && $_FILES['desktop_image_file']['error'] === UPLOAD_ERR_OK) {
            $uploaded = $this->handleImageUpload($_FILES['desktop_image_file'], 'desk');
            if ($uploaded) {
                $desktopImage = $uploaded;
            }
        }

        if (empty($desktopImage)) {
            Session::flash('error', 'Desktop banner image is required (URL or file upload).');
            return $this->redirect('/admin/banners/create');
        }

        // Handle mobile image
        $mobileImage = trim((string) ($data['mobile_image'] ?? ''));
        if (!empty($_FILES['mobile_image_file']['name']) && $_FILES['mobile_image_file']['error'] === UPLOAD_ERR_OK) {
            $uploaded = $this->handleImageUpload($_FILES['mobile_image_file'], 'mob');
            if ($uploaded) {
                $mobileImage = $uploaded;
            }
        }

        $startDate = !empty($data['start_date']) ? (string) $data['start_date'] : null;
        $endDate = !empty($data['end_date']) ? (string) $data['end_date'] : null;

        if ($startDate && $endDate && strtotime($startDate) > strtotime($endDate)) {
            Session::flash('error', 'Start date cannot be after end date.');
            return $this->redirect('/admin/banners/create');
        }

        $id = $this->bannerRepo->createBanner([
            'title' => trim((string) ($data['title'] ?? '')),
            'subtitle' => trim((string) ($data['subtitle'] ?? '')),
            'desktop_image' => $desktopImage,
            'mobile_image' => $mobileImage ?: null,
            'cta_text' => trim((string) ($data['cta_text'] ?? '')),
            'cta_link' => trim((string) ($data['cta_link'] ?? '')),
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => in_array($data['status'] ?? 'active', ['active', 'inactive'], true) ? $data['status'] : 'active',
            'sort_order' => isset($data['sort_order']) ? (int) $data['sort_order'] : 0,
            'position' => trim((string) ($data['position'] ?? 'homepage')) ?: 'homepage',
        ]);

        if ($this->wantsJson($request)) {
            return $this->json([
                'success' => true,
                'message' => 'Banner created successfully.',
                'banner_id' => $id,
            ], 201);
        }

        Session::flash('success', 'Banner created successfully.');
        return $this->redirect('/admin/banners');
    }

    /**
     * Show form for editing an existing banner.
     */
    public function edit(Request $request, string|int $id): Response
    {
        $banner = $this->bannerRepo->findById((int) $id);

        if (!$banner) {
            Session::flash('error', 'Banner not found.');
            return $this->redirect('/admin/banners');
        }

        return $this->view('admin/banners/form', [
            'pageTitle' => 'Edit Banner: ' . ($banner['title'] ?: 'Banner #' . $id) . ' - Admin',
            'banner' => $banner,
            'isEdit' => true,
        ], 'layouts/admin');
    }

    /**
     * Update an existing banner.
     */
    public function update(Request $request, string|int $id): Response
    {
        $bannerId = (int) $id;
        $banner = $this->bannerRepo->findById($bannerId);

        if (!$banner) {
            if ($this->wantsJson($request)) {
                return $this->json(['success' => false, 'error' => 'Banner not found.'], 404);
            }
            Session::flash('error', 'Banner not found.');
            return $this->redirect('/admin/banners');
        }

        $data = $request->all();

        // Handle desktop image
        $desktopImage = trim((string) ($data['desktop_image'] ?? $banner['desktop_image']));
        if (!empty($_FILES['desktop_image_file']['name']) && $_FILES['desktop_image_file']['error'] === UPLOAD_ERR_OK) {
            $uploaded = $this->handleImageUpload($_FILES['desktop_image_file'], 'desk');
            if ($uploaded) {
                $desktopImage = $uploaded;
            }
        }

        if (empty($desktopImage)) {
            Session::flash('error', 'Desktop banner image cannot be empty.');
            return $this->redirect('/admin/banners/' . $bannerId . '/edit');
        }

        // Handle mobile image
        $mobileImage = trim((string) ($data['mobile_image'] ?? ($banner['mobile_image'] ?? '')));
        if (!empty($_FILES['mobile_image_file']['name']) && $_FILES['mobile_image_file']['error'] === UPLOAD_ERR_OK) {
            $uploaded = $this->handleImageUpload($_FILES['mobile_image_file'], 'mob');
            if ($uploaded) {
                $mobileImage = $uploaded;
            }
        }

        $startDate = !empty($data['start_date']) ? (string) $data['start_date'] : null;
        $endDate = !empty($data['end_date']) ? (string) $data['end_date'] : null;

        if ($startDate && $endDate && strtotime($startDate) > strtotime($endDate)) {
            Session::flash('error', 'Start date cannot be after end date.');
            return $this->redirect('/admin/banners/' . $bannerId . '/edit');
        }

        $this->bannerRepo->updateBanner($bannerId, [
            'title' => trim((string) ($data['title'] ?? $banner['title'])),
            'subtitle' => trim((string) ($data['subtitle'] ?? $banner['subtitle'])),
            'desktop_image' => $desktopImage,
            'mobile_image' => $mobileImage ?: null,
            'cta_text' => trim((string) ($data['cta_text'] ?? $banner['cta_text'])),
            'cta_link' => trim((string) ($data['cta_link'] ?? $banner['cta_link'])),
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => in_array($data['status'] ?? 'active', ['active', 'inactive'], true) ? $data['status'] : $banner['status'],
            'sort_order' => isset($data['sort_order']) ? (int) $data['sort_order'] : (int) $banner['sort_order'],
            'position' => trim((string) ($data['position'] ?? ($banner['position'] ?? 'homepage'))) ?: 'homepage',
        ]);

        if ($this->wantsJson($request)) {
            return $this->json([
                'success' => true,
                'message' => 'Banner updated successfully.',
            ]);
        }

        Session::flash('success', 'Banner updated successfully.');
        return $this->redirect('/admin/banners');
    }

    /**
     * Delete a banner.
     */
    public function delete(Request $request, string|int $id): Response
    {
        $bannerId = (int) $id;
        $this->bannerRepo->deleteBanner($bannerId);

        if ($this->wantsJson($request)) {
            return $this->json([
                'success' => true,
                'message' => 'Banner deleted successfully.',
            ]);
        }

        Session::flash('success', 'Banner deleted successfully.');
        return $this->redirect('/admin/banners');
    }

    /**
     * Toggle active / inactive status of a banner.
     */
    public function toggleStatus(Request $request, string|int $id): Response
    {
        $bannerId = (int) $id;
        $this->bannerRepo->toggleStatus($bannerId);

        if ($this->wantsJson($request)) {
            return $this->json([
                'success' => true,
                'message' => 'Banner status toggled.',
            ]);
        }

        Session::flash('success', 'Banner status toggled successfully.');
        return $this->redirect('/admin/banners');
    }

    /**
     * Reorder banners sequence.
     */
    public function reorder(Request $request): Response
    {
        $ids = $request->post('banner_ids') ?? [];

        if (is_array($ids) && !empty($ids)) {
            $this->bannerRepo->updateOrder($ids);
        }

        if ($this->wantsJson($request)) {
            return $this->json([
                'success' => true,
                'message' => 'Banner order updated.',
            ]);
        }

        Session::flash('success', 'Banner order updated successfully.');
        return $this->redirect('/admin/banners');
    }

    /**
     * Upload helper for banner image files.
     */
    private function handleImageUpload(array $file, string $prefix): ?string
    {
        $ext = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];

        if (!in_array($ext, $allowed, true)) {
            return null;
        }

        $uploadDir = ROOT_PATH . '/public/assets/images/banners';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $filename = 'banner_' . $prefix . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $target = $uploadDir . '/' . $filename;

        if (move_uploaded_file($file['tmp_name'], $target)) {
            return '/assets/images/banners/' . $filename;
        }

        return null;
    }

    private function wantsJson(Request $request): bool
    {
        $accept = (string) $request->header('Accept', '');
        return str_contains($accept, 'application/json') || $request->isAjax();
    }
}
