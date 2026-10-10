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

        // 1st Banner: Homepage Big Banner (Slider - Maximum 5 Slides)
        $heroSlides = $this->bannerRepo->getBannersByPosition('homepage_hero', 5);
        if (empty($heroSlides)) {
            $all = $this->bannerRepo->getAllWithFilters(['status' => 'all']);
            foreach ($all as $b) {
                if (($b['position'] ?? '') === 'homepage' && (int) ($b['sort_order'] ?? 0) === 1) {
                    $heroSlides[] = $b;
                    break;
                }
            }
        }

        // 2nd Banner: Top Right Banner (Single Banner)
        $secondBanners = $this->bannerRepo->getBannersByPosition('homepage_top_right_1', 1);
        $secondBanner = $secondBanners[0] ?? null;
        if (!$secondBanner) {
            $all = $this->bannerRepo->getAllWithFilters(['status' => 'all']);
            foreach ($all as $b) {
                if (($b['position'] ?? '') === 'homepage' && (int) ($b['sort_order'] ?? 0) === 2) {
                    $secondBanner = $b;
                    break;
                }
            }
        }

        // 3rd Banner: 2nd Top Right Banner (Single Banner)
        $thirdBanners = $this->bannerRepo->getBannersByPosition('homepage_top_right_2', 1);
        $thirdBanner = $thirdBanners[0] ?? null;
        if (!$thirdBanner) {
            $all = $this->bannerRepo->getAllWithFilters(['status' => 'all']);
            foreach ($all as $b) {
                if (($b['position'] ?? '') === 'homepage' && (int) ($b['sort_order'] ?? 0) === 3) {
                    $thirdBanner = $b;
                    break;
                }
            }
        }

        return $this->view('admin/banners/index', [
            'pageTitle' => 'Banner Management - ' . config('app.name', 'TechStore') . ' Admin',
            'banners' => $banners,
            'stats' => $stats,
            'filters' => $filters,
            'heroSlides' => $heroSlides,
            'secondBanner' => $secondBanner,
            'thirdBanner' => $thirdBanner,
            'topBanners' => [
                'first' => $heroSlides[0] ?? null,
                'second' => $secondBanner,
                'third' => $thirdBanner,
            ],
        ], 'layouts/admin');
    }

    /**
     * Show form for creating a new banner.
     */
    public function create(Request $request): Response
    {
        $targetSlot = (int) ($request->query('slot') ?? 0);
        $defaultData = null;
        if ($targetSlot >= 1 && $targetSlot <= 3) {
            $defaultData = [
                'sort_order' => $targetSlot,
                'position' => $targetSlot === 1 ? 'homepage_hero' : ($targetSlot === 2 ? 'homepage_top_right_1' : 'homepage_top_right_2'),
                'status' => 'active',
            ];
        }

        return $this->view('admin/banners/form', [
            'pageTitle' => 'Create Banner - ' . config('app.name', 'TechStore') . ' Admin',
            'banner' => $defaultData,
            'isEdit' => false,
            'targetSlot' => $targetSlot,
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

        $sortOrder = isset($data['sort_order']) ? (int) $data['sort_order'] : 0;
        $position = trim((string) ($data['position'] ?? 'homepage')) ?: 'homepage';

        if (!empty($data['homepage_slot'])) {
            $slot = (int) $data['homepage_slot'];
            if ($slot === 1) {
                $position = 'homepage_hero';
            } elseif ($slot === 2) {
                $position = 'homepage_top_right_1';
            } elseif ($slot === 3) {
                $position = 'homepage_top_right_2';
            }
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
            'sort_order' => $sortOrder,
            'position' => $position,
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

        $targetSlot = 0;
        if (($banner['position'] ?? '') === 'homepage_hero') {
            $targetSlot = 1;
        } elseif (($banner['position'] ?? '') === 'homepage_top_right_1') {
            $targetSlot = 2;
        } elseif (($banner['position'] ?? '') === 'homepage_top_right_2') {
            $targetSlot = 3;
        } elseif (($banner['position'] ?? '') === 'homepage') {
            $targetSlot = in_array((int) ($banner['sort_order'] ?? 0), [1, 2, 3], true) ? (int) $banner['sort_order'] : 0;
        }

        return $this->view('admin/banners/form', [
            'pageTitle' => 'Edit Banner: ' . ($banner['title'] ?: 'Banner #' . $id) . ' - Admin',
            'banner' => $banner,
            'isEdit' => true,
            'targetSlot' => $targetSlot,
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
     * Dedicated action to Add or Update Homepage Banners:
     * - Slot 1: 1st Banner — Homepage Big Banner (Slider: up to 5 slides)
     * - Slot 2: 2nd Banner — Top Right Banner (Single banner)
     * - Slot 3: 3rd Banner — 2nd Top Right Banner (Single banner)
     */
    public function saveSlot(Request $request): Response
    {
        $slot = (int) ($request->post('slot') ?? $request->input('slot', 1));
        if ($slot < 1 || $slot > 3) {
            $slot = 1;
        }

        $bannerId = (int) ($request->post('banner_id') ?? 0);
        $title = trim((string) ($request->post('title') ?? ''));
        $subtitle = trim((string) ($request->post('subtitle') ?? ''));
        $ctaText = trim((string) ($request->post('cta_text') ?? ''));
        $ctaLink = trim((string) ($request->post('cta_link') ?? ''));
        $status = 'active'; // Banner change / upload is always active automatically

        // Retrieve existing banner if editing
        $existingBanner = null;
        if ($bannerId > 0) {
            $existingBanner = $this->bannerRepo->findById($bannerId);
        }

        // Handle desktop image
        $desktopImage = trim((string) ($request->post('desktop_image') ?? ''));
        $hasNewDesktop = false;
        if (!empty($_FILES['desktop_image_file']['name']) && $_FILES['desktop_image_file']['error'] === UPLOAD_ERR_OK) {
            $uploaded = $this->handleImageUpload($_FILES['desktop_image_file'], 'desk_slot' . $slot);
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
                $fallbacks = [
                    1 => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=1600&q=80',
                    2 => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=1200&q=80',
                    3 => 'https://images.unsplash.com/photo-1550745165-9bc0b252726f?auto=format&fit=crop&w=1200&q=80',
                ];
                $desktopImage = $fallbacks[$slot];
            }
        }

        // Handle mobile image
        $mobileImage = trim((string) ($request->post('mobile_image') ?? ''));
        if (!empty($_FILES['mobile_image_file']['name']) && $_FILES['mobile_image_file']['error'] === UPLOAD_ERR_OK) {
            $uploaded = $this->handleImageUpload($_FILES['mobile_image_file'], 'mob_slot' . $slot);
            if ($uploaded) {
                $mobileImage = $uploaded;
            }
        }
        if (empty($mobileImage)) {
            if ($hasNewDesktop) {
                // When desktop image changes, synchronize mobile image so old image is not retained
                $mobileImage = $desktopImage;
            } elseif ($existingBanner && !empty($existingBanner['mobile_image'])) {
                $mobileImage = $existingBanner['mobile_image'];
            } else {
                $mobileImage = $desktopImage;
            }
        }

        if (empty($title)) {
            $defaultTitles = [
                1 => 'Flagship Silicon Workstations',
                2 => 'Audiophile Fidelity & ANC',
                3 => 'ZiniPay Escrow 24-Hour Flash Allocation',
            ];
            $title = $defaultTitles[$slot];
        }

        // Processing Slot 1 (Homepage Big Banner Slider - Max 5 slides)
        if ($slot === 1) {
            $heroSlides = $this->bannerRepo->getBannersByPosition('homepage_hero', 10);
            $currentCount = count($heroSlides);

            // 1st banner clicks always go to store / products page (/products)
            $ctaLink = '/products';
            $ctaText = 'Shop Products';

            if ($bannerId > 0 && $existingBanner) {
                // Update existing slide
                $this->bannerRepo->updateBanner($bannerId, [
                    'title' => $title ?: ($existingBanner['title'] ?? 'Flagship Workstation Banner'),
                    'subtitle' => $subtitle,
                    'desktop_image' => $desktopImage,
                    'mobile_image' => $mobileImage ?: null,
                    'cta_text' => $ctaText,
                    'cta_link' => $ctaLink,
                    'status' => $status,
                    'position' => 'homepage_hero',
                ]);
                $actionMsg = "১ম বড় ব্যানারের স্লাইডার সফলভাবে আপডেট করা হয়েছে!";
            } else {
                // Adding a new slide (strictly check max 5 limit)
                if ($currentCount >= 5) {
                    $limitMsg = "১ম বড় ব্যানারে সর্বোচ্চ ৫টি স্লাইড যুক্ত করা যাবে (Maximum 5 slides allowed for the 1st Big Banner).";
                    if ($this->wantsJson($request)) {
                        return $this->json(['success' => false, 'error' => $limitMsg], 422);
                    }
                    Session::flash('error', $limitMsg);
                    return $this->redirect('/admin/banners');
                }

                $newId = $this->bannerRepo->createBanner([
                    'title' => $title ?: ('Flagship Hero Slide #' . ($currentCount + 1)),
                    'subtitle' => $subtitle,
                    'desktop_image' => $desktopImage,
                    'mobile_image' => $mobileImage ?: null,
                    'cta_text' => $ctaText,
                    'cta_link' => $ctaLink,
                    'status' => $status,
                    'sort_order' => $currentCount + 1,
                    'position' => 'homepage_hero',
                ]);
                $actionMsg = "১ম বড় ব্যানারে নতুন স্লাইডার #" . ($currentCount + 1) . " সফলভাবে যুক্ত করা হয়েছে!";
            }
        } elseif ($slot === 2) {
            // Processing Slot 2 (Top Right Banner - exactly 1 banner)
            $ctaLink = !empty($ctaLink) ? $ctaLink : '/products';
            $ctaText = 'Explore Products';

            $existing = $bannerId > 0 ? $existingBanner : null;
            if (!$existing) {
                $found = $this->bannerRepo->getBannersByPosition('homepage_top_right_1', 1);
                $existing = $found[0] ?? null;
            }

            if ($existing) {
                $this->bannerRepo->updateBanner((int) $existing['id'], [
                    'title' => $title ?: ($existing['title'] ?? 'Top Right Banner'),
                    'subtitle' => $subtitle,
                    'desktop_image' => $desktopImage,
                    'mobile_image' => $mobileImage ?: null,
                    'cta_text' => $ctaText,
                    'cta_link' => $ctaLink,
                    'status' => $status,
                    'sort_order' => 1,
                    'position' => 'homepage_top_right_1',
                ]);
            } else {
                $this->bannerRepo->createBanner([
                    'title' => $title ?: 'Top Right Banner',
                    'subtitle' => $subtitle,
                    'desktop_image' => $desktopImage,
                    'mobile_image' => $mobileImage ?: null,
                    'cta_text' => $ctaText,
                    'cta_link' => $ctaLink,
                    'status' => $status,
                    'sort_order' => 1,
                    'position' => 'homepage_top_right_1',
                ]);
            }
            $actionMsg = "২য় ব্যানার (Top Right Banner) সফলভাবে আপডেট করা হয়েছে!";
        } elseif ($slot === 3) {
            // 3rd banner clicks always go to support / contact page (/contact)
            $ctaLink = '/contact';
            $ctaText = 'Contact Support';

            $existing = $bannerId > 0 ? $existingBanner : null;
            if (!$existing) {
                $found = $this->bannerRepo->getBannersByPosition('homepage_top_right_2', 1);
                $existing = $found[0] ?? null;
            }

            if ($existing) {
                $this->bannerRepo->updateBanner((int) $existing['id'], [
                    'title' => $title ?: ($existing['title'] ?? 'Support & Contact Banner'),
                    'subtitle' => $subtitle,
                    'desktop_image' => $desktopImage,
                    'mobile_image' => $mobileImage ?: null,
                    'cta_text' => $ctaText,
                    'cta_link' => $ctaLink,
                    'status' => $status,
                    'sort_order' => 1,
                    'position' => 'homepage_top_right_2',
                ]);
            } else {
                $this->bannerRepo->createBanner([
                    'title' => $title ?: 'Support & Contact Banner',
                    'subtitle' => $subtitle,
                    'desktop_image' => $desktopImage,
                    'mobile_image' => $mobileImage ?: null,
                    'cta_text' => $ctaText,
                    'cta_link' => $ctaLink,
                    'status' => $status,
                    'sort_order' => 1,
                    'position' => 'homepage_top_right_2',
                ]);
            }
            $actionMsg = "৩য় ব্যানার (2nd Top Right Banner) সফলভাবে আপডেট করা হয়েছে!";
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
