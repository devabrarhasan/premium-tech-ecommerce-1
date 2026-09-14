<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Repositories\CategoryRepository;
use App\Repositories\HomepageSectionRepository;
use App\Repositories\ProductRepository;
use App\Repositories\ReviewRepository;

class AdminHomepageController extends Controller
{
    private HomepageSectionRepository $sectionRepo;
    private ProductRepository $productRepo;
    private CategoryRepository $categoryRepo;
    private ReviewRepository $reviewRepo;

    public function __construct(
        ?HomepageSectionRepository $sectionRepo = null,
        ?ProductRepository $productRepo = null,
        ?CategoryRepository $categoryRepo = null,
        ?ReviewRepository $reviewRepo = null
    ) {
        $this->sectionRepo = $sectionRepo ?? new HomepageSectionRepository();
        $this->productRepo = $productRepo ?? new ProductRepository();
        $this->categoryRepo = $categoryRepo ?? new CategoryRepository();
        $this->reviewRepo = $reviewRepo ?? new ReviewRepository();
    }

    /**
     * Homepage CMS dashboard listing all sections (PRD Section 97, Worklog Step 36).
     */
    public function index(Request $request): Response
    {
        $sections = $this->sectionRepo->getAllSections();

        return $this->view('admin/homepage/index', [
            'pageTitle' => 'Homepage CMS - ' . config('app.name', 'TechStore') . ' Admin',
            'sections' => $sections,
        ], 'layouts/admin');
    }

    /**
     * Edit a specific homepage section.
     */
    public function edit(Request $request, string $sectionKey): Response
    {
        $section = $this->sectionRepo->findByKey($sectionKey);

        if (!$section) {
            Session::flash('error', "Homepage section '{$sectionKey}' not found.");
            return $this->redirect('/admin/homepage');
        }

        $context = [
            'pageTitle' => 'Edit ' . ucfirst(str_replace('_', ' ', $sectionKey)) . ' Section - Homepage CMS',
            'section' => $section,
            'products' => [],
            'categories' => [],
            'reviews' => [],
        ];

        // Load contextual datasets based on section
        if ($sectionKey === 'hero' || $sectionKey === 'featured' || $sectionKey === 'bestsellers') {
            $context['products'] = $this->productRepo->getAllWithRelations(['status' => 'published'], 100);
        }

        if ($sectionKey === 'categories') {
            $context['categories'] = $this->categoryRepo->all();
        }

        if ($sectionKey === 'reviews') {
            $context['reviews'] = $this->reviewRepo->getApprovedReviews(50);
        }

        return $this->view('admin/homepage/edit', $context, 'layouts/admin');
    }

    /**
     * Update a specific homepage section.
     */
    public function update(Request $request, string $sectionKey): Response
    {
        $section = $this->sectionRepo->findByKey($sectionKey);

        if (!$section) {
            if ($this->wantsJson($request)) {
                return $this->json(['success' => false, 'error' => 'Section not found.'], 404);
            }
            Session::flash('error', "Homepage section '{$sectionKey}' not found.");
            return $this->redirect('/admin/homepage');
        }

        $data = $request->all();
        $title = trim((string) ($data['title'] ?? $section['title']));
        $subtitle = trim((string) ($data['subtitle'] ?? $section['subtitle']));
        $isActive = isset($data['is_active']) ? (int) $data['is_active'] : 1;
        $sortOrder = isset($data['sort_order']) ? (int) $data['sort_order'] : (int) $section['sort_order'];

        $existingContent = $section['content_data'] ?? [];
        $newContent = $existingContent;

        // Common badge text
        if (isset($data['badge_text'])) {
            $newContent['badge_text'] = trim((string) $data['badge_text']);
        }

        // Section-specific configuration fields
        if ($sectionKey === 'hero') {
            $newContent['cta_primary_text'] = trim((string) ($data['cta_primary_text'] ?? 'Shop Flagship Rig'));
            $newContent['cta_primary_link'] = trim((string) ($data['cta_primary_link'] ?? '#featured'));
            $newContent['cta_secondary_text'] = trim((string) ($data['cta_secondary_text'] ?? 'Explore Best Sellers'));
            $newContent['cta_secondary_link'] = trim((string) ($data['cta_secondary_link'] ?? '#bestsellers'));
            $newContent['flagship_product_id'] = !empty($data['flagship_product_id']) ? (int) $data['flagship_product_id'] : null;

            if (isset($data['hero_image'])) {
                $newContent['hero_image'] = trim((string) $data['hero_image']);
            }
            if (!empty($_FILES['hero_image_file']['name']) && $_FILES['hero_image_file']['error'] === UPLOAD_ERR_OK) {
                $uploaded = $this->handleImageUpload($_FILES['hero_image_file'], 'hero');
                if ($uploaded) {
                    $newContent['hero_image'] = $uploaded;
                }
            }
        } elseif ($sectionKey === 'featured') {
            $productIds = [];
            if (!empty($data['selected_product_ids']) && is_array($data['selected_product_ids'])) {
                $productIds = array_map('intval', $data['selected_product_ids']);
            }
            $newContent['selected_product_ids'] = $productIds;
            $newContent['max_display'] = !empty($data['max_display']) ? (int) $data['max_display'] : 8;
        } elseif ($sectionKey === 'categories') {
            $catIds = [];
            if (!empty($data['selected_category_ids']) && is_array($data['selected_category_ids'])) {
                $catIds = array_map('intval', $data['selected_category_ids']);
            }
            $newContent['selected_category_ids'] = $catIds;
            $newContent['max_display'] = !empty($data['max_display']) ? (int) $data['max_display'] : 6;
        } elseif ($sectionKey === 'promotion') {
            $newContent['cta_text'] = trim((string) ($data['cta_text'] ?? 'Claim Bundle Deal'));
            $newContent['cta_link'] = trim((string) ($data['cta_link'] ?? '/deals'));
            $newContent['discount_highlight'] = trim((string) ($data['discount_highlight'] ?? '25% OFF'));

            if (isset($data['banner_image'])) {
                $newContent['banner_image'] = trim((string) $data['banner_image']);
            }
            if (!empty($_FILES['banner_file']['name']) && $_FILES['banner_file']['error'] === UPLOAD_ERR_OK) {
                $uploaded = $this->handleImageUpload($_FILES['banner_file'], 'promo');
                if ($uploaded) {
                    $newContent['banner_image'] = $uploaded;
                }
            }
        } elseif ($sectionKey === 'reviews') {
            $reviewIds = [];
            if (!empty($data['selected_review_ids']) && is_array($data['selected_review_ids'])) {
                $reviewIds = array_map('intval', $data['selected_review_ids']);
            }
            $newContent['selected_review_ids'] = $reviewIds;
            $newContent['max_display'] = !empty($data['max_display']) ? (int) $data['max_display'] : 4;
        }

        $payload = [
            'title' => $title,
            'subtitle' => $subtitle,
            'content' => $newContent,
            'is_active' => $isActive,
            'sort_order' => $sortOrder,
        ];

        $this->sectionRepo->updateSection($sectionKey, $payload);

        if ($this->wantsJson($request)) {
            return $this->json([
                'success' => true,
                'message' => "Section '{$sectionKey}' updated successfully.",
            ]);
        }

        Session::flash('success', "Homepage section '" . ucfirst(str_replace('_', ' ', $sectionKey)) . "' updated successfully.");
        return $this->redirect('/admin/homepage');
    }

    /**
     * Toggle visibility of a homepage section.
     */
    public function toggleStatus(Request $request, string $sectionKey): Response
    {
        $this->sectionRepo->toggleSection($sectionKey);

        if ($this->wantsJson($request)) {
            return $this->json([
                'success' => true,
                'message' => "Visibility toggled for section '{$sectionKey}'.",
            ]);
        }

        Session::flash('success', "Visibility updated for section '" . ucfirst(str_replace('_', ' ', $sectionKey)) . "'.");
        return $this->redirect('/admin/homepage');
    }

    /**
     * Reorder sections.
     */
    public function reorder(Request $request): Response
    {
        $keys = $request->post('section_keys') ?? [];
        if (is_array($keys) && !empty($keys)) {
            $this->sectionRepo->updateOrder($keys);
        }

        if ($this->wantsJson($request)) {
            return $this->json([
                'success' => true,
                'message' => 'Homepage section order updated.',
            ]);
        }

        Session::flash('success', 'Homepage section order updated successfully.');
        return $this->redirect('/admin/homepage');
    }

    /**
     * Helper for image uploads.
     */
    private function handleImageUpload(array $file, string $prefix): ?string
    {
        $ext = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

        if (!in_array($ext, $allowed, true)) {
            return null;
        }

        $uploadDir = ROOT_PATH . '/public/assets/images/cms';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $filename = $prefix . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $target = $uploadDir . '/' . $filename;

        if (move_uploaded_file($file['tmp_name'], $target)) {
            return '/assets/images/cms/' . $filename;
        }

        return null;
    }

    private function wantsJson(Request $request): bool
    {
        $accept = (string) $request->header('Accept', '');
        return str_contains($accept, 'application/json') || $request->isAjax();
    }
}
