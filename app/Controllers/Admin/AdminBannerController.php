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

        // Homepage Hero Banner Slider (Maximum 3 Banners)
        $heroSlides = $this->bannerRepo->getBannersByPosition('homepage_hero', 3);
        if (empty($heroSlides)) {
            $all = $this->bannerRepo->getAllWithFilters(['status' => 'all']);
            foreach ($all as $b) {
                if (($b['position'] ?? '') === 'homepage' || ($b['position'] ?? '') === 'homepage_hero') {
                    $heroSlides[] = $b;
                    if (count($heroSlides) >= 3) {
                        break;
                    }
                }
            }
        }

        $mobileSlideCount = count(array_filter($heroSlides, fn($s) => !empty($s['mobile_image'])));

        return $this->view('admin/banners/index', [
            'pageTitle' => 'Hero BG Image Management - ' . config('app.name', 'TechStore') . ' Admin',
            'banners' => $banners,
            'stats' => $stats,
            'filters' => $filters,
            'heroSlides' => $heroSlides,
            'slideCount' => count($heroSlides),
            'mobileSlideCount' => $mobileSlideCount,
            'maxBanners' => 3,
        ], 'layouts/admin');
    }

    /**
     * Show form for creating a new banner / hero bg image.
     */
    public function create(Request $request): Response
    {
        $existingBanners = $this->bannerRepo->getBannersByPosition('homepage_hero', 10);
        if (count($existingBanners) >= 3) {
            Session::flash('error', 'Maximum 3 background images allowed for the hero section. Please edit or delete an existing image.');
            return $this->redirect('/admin/banners');
        }

        $defaultData = [
            'sort_order' => count($existingBanners) + 1,
            'position' => 'homepage_hero',
            'status' => 'active',
        ];

        return $this->view('admin/banners/form', [
            'pageTitle' => 'Upload Hero BG Image - ' . config('app.name', 'TechStore') . ' Admin',
            'banner' => $defaultData,
            'isEdit' => false,
            'targetSlot' => 1,
            'slideOrder' => count($existingBanners) + 1,
        ], 'layouts/admin');
    }

    /**
     * Store a newly created banner.
     */
    public function store(Request $request): Response
    {
        $existingBanners = $this->bannerRepo->getBannersByPosition('homepage_hero', 10);
        if (count($existingBanners) >= 3) {
            $limitMsg = 'Maximum 3 background images allowed for the hero section. You cannot add more than 3 background images.';
            if ($this->wantsJson($request)) {
                return $this->json(['success' => false, 'error' => $limitMsg], 422);
            }
            Session::flash('error', $limitMsg);
            return $this->redirect('/admin/banners');
        }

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
            Session::flash('error', 'Desktop background image is required (URL or file upload).');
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

        $sortOrder = isset($data['sort_order']) ? (int) $data['sort_order'] : (count($existingBanners) + 1);
        $position = 'homepage_hero';

        $id = $this->bannerRepo->createBanner([
            'title' => trim((string) ($data['title'] ?? '')) ?: ('Hero Slide #' . (count($existingBanners) + 1)),
            'subtitle' => trim((string) ($data['subtitle'] ?? '')),
            'desktop_image' => $desktopImage,
            'mobile_image' => $mobileImage ?: null,
            'cta_text' => trim((string) ($data['cta_text'] ?? 'Shop Products')) ?: 'Shop Products',
            'cta_link' => trim((string) ($data['cta_link'] ?? '/products')) ?: '/products',
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => in_array($data['status'] ?? 'active', ['active', 'inactive'], true) ? $data['status'] : 'active',
            'sort_order' => $sortOrder,
            'position' => $position,
        ]);

        if ($this->wantsJson($request)) {
            return $this->json([
                'success' => true,
                'message' => 'Hero background image created successfully.',
                'banner_id' => $id,
            ], 201);
        }

        Session::flash('success', 'Hero background image created successfully.');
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
            'pageTitle' => 'Edit Hero BG Image: ' . ($banner['title'] ?: 'Image #' . $id) . ' - Admin',
            'banner' => $banner,
            'isEdit' => true,
            'targetSlot' => 1,
            'slideOrder' => (int) ($banner['sort_order'] ?? 1),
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

        $sortOrder = isset($data['sort_order']) ? (int) $data['sort_order'] : (int) $banner['sort_order'];
        $position = trim((string) ($data['position'] ?? ($banner['position'] ?? 'homepage'))) ?: 'homepage';

        $this->bannerRepo->updateBanner($bannerId, [
            'title' => trim((string) ($data['title'] ?? $banner['title'])),
            'subtitle' => trim((string) ($data['subtitle'] ?? $banner['subtitle'])),
            'desktop_image' => $desktopImage,
            'mobile_image' => $mobileImage ?: null,
            'cta_text' => trim((string) ($data['cta_text'] ?? $banner['cta_text'])),
            'cta_link' => trim((string) ($data['cta_link'] ?? $banner['cta_link'])),
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => in_array($data['status'] ?? 'active', ['active', 'inactive'], true) ? $data['status'] : 'active',
            'sort_order' => $sortOrder,
            'position' => $position,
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
        $banner = $this->bannerRepo->findById($bannerId);
        $this->bannerRepo->deleteBanner($bannerId);

        // If deleting a hero slide, resequence remaining hero slides
        if ($banner && ($banner['position'] ?? '') === 'homepage_hero') {
            $remaining = $this->bannerRepo->getBannersByPosition('homepage_hero', 10);
            $ids = array_column($remaining, 'id');
            if (!empty($ids)) {
                $this->bannerRepo->updateOrder($ids);
            }
        }

        if ($this->wantsJson($request)) {
            return $this->json([
                'success' => true,
                'message' => 'Hero background image deleted successfully.',
            ]);
        }

        Session::flash('success', 'Hero background image deleted successfully.');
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
     * Dedicated action to Add or Update Homepage Hero Banner Slides (Max 3 slides).
     * Supports both Desktop and Mobile Hero Background Image targets.
     */
    public function saveSlot(Request $request): Response
    {
        $bannerId = (int) ($request->post('banner_id') ?? 0);
        $title = trim((string) ($request->post('title') ?? ''));
        $subtitle = trim((string) ($request->post('subtitle') ?? ''));
        $ctaText = trim((string) ($request->post('cta_text') ?? 'Shop Products')) ?: 'Shop Products';
        $ctaLink = trim((string) ($request->post('cta_link') ?? '/products')) ?: '/products';
        $status = 'active';
        $targetDevice = strtolower(trim((string) ($request->post('target_device') ?? 'desktop')));

        // Retrieve existing banner if editing
        $existingBanner = null;
        if ($bannerId > 0) {
            $existingBanner = $this->bannerRepo->findById($bannerId);
        }

        $heroSlides = $this->bannerRepo->getBannersByPosition('homepage_hero', 10);
        $currentCount = count($heroSlides);

        // =========================================================
        // CASE A: Dedicated Mobile Hero BG Image Upload / Update
        // =========================================================
        if ($targetDevice === 'mobile') {
            $mobileImage = trim((string) ($request->post('mobile_image') ?? ''));
            if (!empty($_FILES['mobile_image_file']['name']) && $_FILES['mobile_image_file']['error'] === UPLOAD_ERR_OK) {
                $uploaded = $this->handleImageUpload($_FILES['mobile_image_file'], 'mob_slide');
                if ($uploaded) {
                    $mobileImage = $uploaded;
                }
            }

            if (empty($mobileImage) && $existingBanner && !empty($existingBanner['mobile_image'])) {
                $mobileImage = $existingBanner['mobile_image'];
            }

            if (empty($mobileImage)) {
                $err = 'Mobile hero background image file or URL is required.';
                if ($this->wantsJson($request)) {
                    return $this->json(['success' => false, 'error' => $err], 422);
                }
                Session::flash('error', $err);
                return $this->redirect('/admin/banners');
            }

            if ($bannerId > 0 && $existingBanner) {
                // Update mobile image on existing slot
                $this->bannerRepo->updateBanner($bannerId, [
                    'mobile_image' => $mobileImage,
                    'title' => $title ?: ($existingBanner['title'] ?? 'Homepage Hero Slide'),
                ]);
                $actionMsg = "Mobile hero background image for Slot #{$existingBanner['sort_order']} updated successfully!";
            } else {
                // Adding a new slot via mobile upload (max 3 check)
                if ($currentCount >= 3) {
                    $limitMsg = "Maximum 3 background images allowed for the hero section.";
                    if ($this->wantsJson($request)) {
                        return $this->json(['success' => false, 'error' => $limitMsg], 422);
                    }
                    Session::flash('error', $limitMsg);
                    return $this->redirect('/admin/banners');
                }

                $newId = $this->bannerRepo->createBanner([
                    'title' => $title ?: ('Hero BG Image #' . ($currentCount + 1)),
                    'subtitle' => $subtitle,
                    'desktop_image' => $mobileImage, // fallback for desktop
                    'mobile_image' => $mobileImage,
                    'cta_text' => $ctaText,
                    'cta_link' => $ctaLink,
                    'status' => $status,
                    'sort_order' => $currentCount + 1,
                    'position' => 'homepage_hero',
                ]);
                $actionMsg = "New mobile hero background image #" . ($currentCount + 1) . " added successfully!";
            }

            if ($this->wantsJson($request)) {
                return $this->json([
                    'success' => true,
                    'message' => $actionMsg,
                ]);
            }

            Session::flash('success', $actionMsg);
            return $this->redirect('/admin/banners');
        }

        // =========================================================
        // CASE B: Desktop (or Unified) Hero BG Image Upload / Update
        // =========================================================
        $desktopImage = trim((string) ($request->post('desktop_image') ?? ''));
        $hasNewDesktop = false;
        if (!empty($_FILES['desktop_image_file']['name']) && $_FILES['desktop_image_file']['error'] === UPLOAD_ERR_OK) {
            $uploaded = $this->handleImageUpload($_FILES['desktop_image_file'], 'hero_slide');
            if ($uploaded) {
                $desktopImage = $uploaded;
                $hasNewDesktop = true;
            }
        } elseif (!empty($desktopImage) && (!$existingBanner || $desktopImage !== ($existingBanner['desktop_image'] ?? ''))) {
            $hasNewDesktop = true;
        }

        if (empty($desktopImage)) {
            if ($existingBanner && !empty($existingBanner['desktop_image'])) {
                $desktopImage = $existingBanner['desktop_image'];
            } else {
                $desktopImage = 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=1600&q=80';
            }
        }

        // Mobile image handling for desktop modal
        $mobileImage = trim((string) ($request->post('mobile_image') ?? ''));
        if (!empty($_FILES['mobile_image_file']['name']) && $_FILES['mobile_image_file']['error'] === UPLOAD_ERR_OK) {
            $uploaded = $this->handleImageUpload($_FILES['mobile_image_file'], 'mob_slide');
            if ($uploaded) {
                $mobileImage = $uploaded;
            }
        }
        if (empty($mobileImage)) {
            if ($existingBanner && !empty($existingBanner['mobile_image'])) {
                $mobileImage = $existingBanner['mobile_image'];
            } elseif ($hasNewDesktop) {
                $mobileImage = $desktopImage;
            } else {
                $mobileImage = $desktopImage;
            }
        }

        if ($bannerId > 0 && $existingBanner) {
            // Update existing slide
            $this->bannerRepo->updateBanner($bannerId, [
                'title' => $title ?: ($existingBanner['title'] ?? 'Homepage Hero Slide'),
                'subtitle' => $subtitle,
                'desktop_image' => $desktopImage,
                'mobile_image' => $mobileImage ?: null,
                'cta_text' => $ctaText,
                'cta_link' => $ctaLink,
                'status' => $status,
                'position' => 'homepage_hero',
            ]);
            $actionMsg = "Hero background image updated successfully!";
        } else {
            // Adding a new slide (strictly check max 3 limit)
            if ($currentCount >= 3) {
                $limitMsg = "Maximum 3 background images allowed for the hero section.";
                if ($this->wantsJson($request)) {
                    return $this->json(['success' => false, 'error' => $limitMsg], 422);
                }
                Session::flash('error', $limitMsg);
                return $this->redirect('/admin/banners');
            }

            $newId = $this->bannerRepo->createBanner([
                'title' => $title ?: ('Hero BG Image #' . ($currentCount + 1)),
                'subtitle' => $subtitle,
                'desktop_image' => $desktopImage,
                'mobile_image' => $mobileImage ?: null,
                'cta_text' => $ctaText,
                'cta_link' => $ctaLink,
                'status' => $status,
                'sort_order' => $currentCount + 1,
                'position' => 'homepage_hero',
            ]);
            $actionMsg = "New hero background image #" . ($currentCount + 1) . " added successfully!";
        }

        if ($this->wantsJson($request)) {
            return $this->json([
                'success' => true,
                'message' => $actionMsg,
            ]);
        }

        Session::flash('success', $actionMsg);
        return $this->redirect('/admin/banners');
    }

    /**
     * Remove the mobile background image for a hero slide (reverts to desktop image fallback).
     */
    public function deleteMobile(Request $request, string|int $id): Response
    {
        $bannerId = (int) $id;
        $banner = $this->bannerRepo->findById($bannerId);

        if (!$banner) {
            if ($this->wantsJson($request)) {
                return $this->json(['success' => false, 'error' => 'Banner not found.'], 404);
            }
            Session::flash('error', 'Hero background image not found.');
            return $this->redirect('/admin/banners');
        }

        $this->bannerRepo->updateBanner($bannerId, [
            'mobile_image' => null,
        ]);

        $msg = 'Mobile hero background image removed. Storefront will now use desktop background as fallback on mobile.';

        if ($this->wantsJson($request)) {
            return $this->json([
                'success' => true,
                'message' => $msg,
            ]);
        }

        Session::flash('success', $msg);
        return $this->redirect('/admin/banners');
    }

    /**
     * Reorder banners sequence.
     */
    public function reorder(Request $request): Response
    {
        $ids = $request->post('banner_ids') ?? $request->post('order') ?? [];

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
