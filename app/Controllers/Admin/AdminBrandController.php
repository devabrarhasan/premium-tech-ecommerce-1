<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Repositories\BrandRepository;

class AdminBrandController extends Controller
{
    private BrandRepository $brandRepo;

    public function __construct(?BrandRepository $brandRepo = null)
    {
        $this->brandRepo = $brandRepo ?? new BrandRepository();
    }

    /**
     * Display all brands and the brand creation workspace.
     */
    public function index(Request $request): Response
    {
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status', null);

        $filters = [];
        if (!empty($search)) {
            $filters['search'] = $search;
        }
        if (!empty($status) && in_array($status, ['active', 'inactive'], true)) {
            $filters['status'] = $status;
        }

        $brands = $this->brandRepo->getAllWithProductCounts($filters);
        $allActive = $this->brandRepo->getAllActive();
        $totalActiveCount = count($allActive);

        return $this->view('admin/brands/index', [
            'pageTitle' => 'Brand Management — ' . config('app.name', 'TechStore') . ' Admin',
            'brands' => $brands,
            'filters' => ['search' => $search, 'status' => $status],
            'totalActive' => $totalActiveCount,
            'csrfToken' => csrf_token(),
        ], 'layouts/admin');
    }

    /**
     * Store a newly created brand with logo/icon upload.
     */
    public function store(Request $request): Response
    {
        $name = trim((string) $request->post('name', ''));
        $status = ($request->post('status') === 'active' || $request->post('status') === '1' || $request->post('status') === 'on') ? 'active' : 'inactive';
        $isFeatured = $request->post('is_featured') ? 1 : 0;
        $isAjax = $this->wantsJson($request);

        if (empty($name) || strlen($name) < 2) {
            $msg = 'Brand name is required and must be at least 2 characters.';
            if ($isAjax) return $this->json(['success' => false, 'error' => $msg], 422);
            Session::flash('error', $msg);
            return $this->redirect('/admin/brands');
        }

        // Handle logo: uploaded file OR online image link (URL)
        $logoPath = null;
        $logoUrl = trim((string) $request->post('logo_url', ''));
        if (!empty($logoUrl)) {
            $logoPath = $this->normalizeImageUrl($logoUrl);
        }

        $file = $_FILES['logo'] ?? null;
        if ($file && !empty($file['name']) && $file['error'] === UPLOAD_ERR_OK) {
            $uploaded = $this->handleLogoUpload($file);
            if ($uploaded) {
                $logoPath = $uploaded;
            } else {
                $msg = 'Uploaded logo must be a valid image format (PNG, SVG, JPG, WebP, GIF).';
                if ($isAjax) return $this->json(['success' => false, 'error' => $msg], 422);
                Session::flash('error', $msg);
                return $this->redirect('/admin/brands');
            }
        }

        $brandId = $this->brandRepo->createBrand([
            'name' => $name,
            'logo' => $logoPath,
            'status' => $status,
            'is_featured' => $isFeatured,
            'sort_order' => (int) ($request->post('sort_order') ?? 0),
        ]);

        $msg = "Brand '{$name}' created successfully!";
        if ($isAjax) {
            return $this->json([
                'success' => true,
                'message' => $msg,
                'brand_id' => $brandId,
            ]);
        }

        Session::flash('success', $msg);
        return $this->redirect('/admin/brands');
    }

    /**
     * Update an existing brand.
     */
    public function update(Request $request, string|int $id): Response
    {
        $brandId = (int) $id;
        $brand = $this->brandRepo->find($brandId);
        $isAjax = $this->wantsJson($request);

        if (!$brand) {
            $msg = 'Brand not found.';
            if ($isAjax) return $this->json(['success' => false, 'error' => $msg], 404);
            Session::flash('error', $msg);
            return $this->redirect('/admin/brands');
        }

        $name = trim((string) $request->post('name', ''));
        if (empty($name) || strlen($name) < 2) {
            $msg = 'Brand name must be at least 2 characters.';
            if ($isAjax) return $this->json(['success' => false, 'error' => $msg], 422);
            Session::flash('error', $msg);
            return $this->redirect('/admin/brands');
        }

        $payload = [
            'name' => $name,
            'status' => ($request->post('status') === 'active' || $request->post('status') === '1' || $request->post('status') === 'on') ? 'active' : 'inactive',
            'is_featured' => $request->post('is_featured') ? 1 : 0,
            'sort_order' => (int) ($request->post('sort_order') ?? 0),
        ];

        // Handle new logo upload OR online image link (URL) if provided
        $file = $_FILES['logo'] ?? null;
        $logoUrl = $request->post('logo_url') !== null ? trim((string) $request->post('logo_url')) : null;

        if ($file && !empty($file['name']) && $file['error'] === UPLOAD_ERR_OK) {
            $uploaded = $this->handleLogoUpload($file);
            if ($uploaded) {
                $payload['logo'] = $uploaded;
            } else {
                $msg = 'Uploaded logo must be a valid image format (PNG, SVG, JPG, WebP, GIF).';
                if ($isAjax) return $this->json(['success' => false, 'error' => $msg], 422);
                Session::flash('error', $msg);
                return $this->redirect('/admin/brands');
            }
        } elseif ($logoUrl !== null && $logoUrl !== '') {
            $payload['logo'] = $this->normalizeImageUrl($logoUrl);
        } elseif ($request->post('remove_logo')) {
            $payload['logo'] = null;
        }

        $this->brandRepo->updateBrand($brandId, $payload);

        $msg = "Brand '{$name}' updated successfully!";
        if ($isAjax) {
            return $this->json(['success' => true, 'message' => $msg]);
        }

        Session::flash('success', $msg);
        return $this->redirect('/admin/brands');
    }

    /**
     * Delete a brand.
     */
    public function delete(Request $request, string|int $id): Response
    {
        $brandId = (int) $id;
        $brand = $this->brandRepo->find($brandId);
        $isAjax = $this->wantsJson($request);

        if (!$brand) {
            $msg = 'Brand not found.';
            if ($isAjax) return $this->json(['success' => false, 'error' => $msg], 404);
            Session::flash('error', $msg);
            return $this->redirect('/admin/brands');
        }

        $name = $brand->name;
        $this->brandRepo->deleteBrand($brandId);

        $msg = "Brand '{$name}' deleted successfully.";
        if ($isAjax) {
            return $this->json(['success' => true, 'message' => $msg]);
        }

        Session::flash('success', $msg);
        return $this->redirect('/admin/brands');
    }

    /**
     * AJAX Live Toggle Brand Status.
     */
    public function toggleStatus(Request $request, string|int $id = null): Response
    {
        $brandId = (int) ($id ?? $request->post('id') ?? $request->input('id') ?? 0);
        $brand = $this->brandRepo->find($brandId);

        if (!$brand) {
            return $this->json(['success' => false, 'error' => 'Brand not found.'], 404);
        }

        // Support explicit status assignment or toggle
        if ($request->post('status') !== null) {
            $newStatus = $request->post('status') === 'active' ? 'active' : 'inactive';
            $this->brandRepo->setStatus($brandId, $newStatus);
        } elseif ($request->post('is_active') !== null) {
            $val = $request->post('is_active');
            $newStatus = ($val === '1' || $val === 1 || $val === 'true' || $val === true) ? 'active' : 'inactive';
            $this->brandRepo->setStatus($brandId, $newStatus);
        } else {
            $this->brandRepo->toggleStatus($brandId);
        }

        $updated = $this->brandRepo->find($brandId);
        $isActive = ($updated->status === 'active');

        return $this->json([
            'success' => true,
            'is_active' => $isActive,
            'status' => $updated->status,
            'message' => "Brand status updated to {$updated->status}.",
        ]);
    }

    /**
     * Helper to process brand logo uploads into /public/uploads/brands/.
     */
    private function handleLogoUpload(array $file): ?string
    {
        $ext = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
        $allowed = ['png', 'svg', 'jpg', 'jpeg', 'webp', 'gif'];

        if (!in_array($ext, $allowed, true)) {
            return null;
        }

        $uploadDir = ROOT_PATH . '/public/uploads/brands';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $filename = 'brand_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $target = $uploadDir . '/' . $filename;

        if (move_uploaded_file($file['tmp_name'], $target)) {
            $this->autoTrimTransparentImage($target, $ext);
            return '/uploads/brands/' . $filename;
        }

        return null;
    }

    /**
     * Automatically trims excessive transparent margins from uploaded PNG/WebP icons.
     */
    private function autoTrimTransparentImage(string $filepath, string $ext): void
    {
        if (!function_exists('imagecropauto') || !in_array($ext, ['png', 'webp'], true)) {
            return;
        }

        try {
            $im = $ext === 'png' ? @imagecreatefrompng($filepath) : @imagecreatefromwebp($filepath);
            if (!$im) return;

            imagealphablending($im, false);
            imagesavealpha($im, true);

            $cropped = imagecropauto($im, IMG_CROP_TRANSPARENT);
            if ($cropped !== false) {
                $cw = imagesx($cropped);
                $ch = imagesy($cropped);
                $padX = max(8, (int) ($cw * 0.05));
                $padY = max(8, (int) ($ch * 0.05));

                $padded = imagecreatetruecolor($cw + $padX * 2, $ch + $padY * 2);
                imagealphablending($padded, false);
                imagesavealpha($padded, true);
                $trans = imagecolorallocatealpha($padded, 0, 0, 0, 127);
                imagefill($padded, 0, 0, $trans);

                imagecopy($padded, $cropped, $padX, $padY, 0, 0, $cw, $ch);

                if ($ext === 'png') {
                    imagepng($padded, $filepath, 6);
                } else {
                    imagewebp($padded, $filepath, 95);
                }
                imagedestroy($padded);
                imagedestroy($cropped);
            }
            imagedestroy($im);
        } catch (\Throwable $e) {
            // Keep original file safely if processing fails
        }
    }

    /**
     * Clean and normalize brand logo image URL.
     * Automatically converts Flaticon webpage URLs to direct CDN image URLs.
     */
    private function normalizeImageUrl(?string $url): ?string
    {
        if ($url === null) {
            return null;
        }

        $url = trim($url);
        if ($url === '') {
            return null;
        }

        // Flaticon webpage URL auto-converter
        if (preg_match('/flaticon\.com\/(?:[a-z-]+\/)?(?:free-icon|premium-icon)\/[a-zA-Z0-9_-]+_(\d+)/i', $url, $matches)) {
            $iconId = $matches[1];
            $folder = (int) floor(((int) $iconId) / 1000);
            return "https://cdn-icons-png.flaticon.com/512/{$folder}/{$iconId}.png";
        }

        return $url;
    }

    private function wantsJson(Request $request): bool
    {
        $accept = (string) $request->header('Accept', '');
        return str_contains($accept, 'application/json') || $request->isAjax();
    }
}
