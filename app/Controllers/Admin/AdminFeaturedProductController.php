<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Repositories\FeaturedProductHighlightRepository;
use App\Repositories\ProductRepository;
use App\Services\ProductService;

class AdminFeaturedProductController extends Controller
{
    private FeaturedProductHighlightRepository $highlightRepo;
    private ProductRepository $productRepo;
    private ProductService $productService;

    public function __construct(
        ?FeaturedProductHighlightRepository $highlightRepo = null,
        ?ProductRepository $productRepo = null,
        ?ProductService $productService = null
    ) {
        $this->highlightRepo = $highlightRepo ?? new FeaturedProductHighlightRepository();
        $this->productRepo = $productRepo ?? new ProductRepository();
        $this->productService = $productService ?? new ProductService();
    }

    /**
     * Display Featured Products Management Page.
     * Shows full-width cards with Product Name, Image, Sale Price, Regular Price, Real Rating, and Edit modal.
     */
    public function index(Request $request): Response
    {
        $featuredProducts = $this->highlightRepo->getFeaturedProductsWithDetails(false);

        return $this->view('admin/featured_products/index', [
            'pageTitle' => 'Featured Products Management — ' . config('app.name', 'TechStore') . ' Admin',
            'featuredProducts' => $featuredProducts,
            'totalCount' => count($featuredProducts),
        ], 'layouts/admin');
    }

    /**
     * Update the 3 highlight features and tagline for a featured product.
     * Enforces that for each feature, either an uploaded file or link is accepted (not both).
     */
    public function updateHighlights(Request $request, string|int $id): Response
    {
        $productId = (int) $id;
        $product = $this->productRepo->find($productId);
        $isAjax = $request->isAjax() || str_contains((string) $request->header('Accept', ''), 'application/json');

        if (!$product) {
            $msg = 'Product not found.';
            if ($isAjax) return $this->json(['success' => false, 'error' => $msg], 404);
            Session::flash('error', $msg);
            return $this->redirect('/admin/featured-products');
        }

        // Fetch existing highlight data if present
        $existing = $this->highlightRepo->findByProductId($productId);

        $tagline = trim((string) $request->post('tagline', ''));

        // Handle Main Product Featured Showcase Image
        $customImageFile = $_FILES['custom_image_file'] ?? null;
        $customImageLink = trim((string) $request->post('custom_image_link', ''));
        $removeCustomImage = (bool) $request->post('remove_custom_image', false);

        $currentCustomImage = $existing ? ($existing->custom_image ?? null) : null;
        $customImageVal = $currentCustomImage;

        if ($removeCustomImage) {
            $customImageVal = null;
        } elseif ($customImageFile && !empty($customImageFile['name']) && $customImageFile['error'] === UPLOAD_ERR_OK) {
            $uploadedMain = $this->handleImageUpload($customImageFile, "showcase_{$productId}");
            if ($uploadedMain) {
                $customImageVal = $uploadedMain;
            }
        } elseif ($customImageLink !== '') {
            $customImageVal = $this->normalizeImageUrl($customImageLink);
        }

        $data = [
            'tagline' => $tagline !== '' ? $tagline : null,
            'custom_image' => $customImageVal,
        ];

        // Process the 3 features
        for ($i = 1; $i <= 3; $i++) {
            $title = trim((string) $request->post("feature{$i}_title", ''));
            $subtitle = trim((string) $request->post("feature{$i}_subtitle", ''));
            
            $fileInputKey = "feature{$i}_icon_file";
            $linkInputKey = "feature{$i}_icon_link";
            $removeKey = "feature{$i}_remove_icon";

            $file = $_FILES[$fileInputKey] ?? null;
            $link = trim((string) $request->post($linkInputKey, ''));
            $remove = (bool) $request->post($removeKey, false);

            $iconVal = null;
            $existingIconKey = "feature{$i}_icon";
            $currentIcon = $existing ? ($existing->{$existingIconKey} ?? null) : null;

            if ($remove) {
                $iconVal = null;
            } elseif ($file && !empty($file['name']) && $file['error'] === UPLOAD_ERR_OK) {
                // User uploaded an icon file
                $uploaded = $this->handleIconUpload($file, "f{$productId}_{$i}");
                if ($uploaded) {
                    $iconVal = $uploaded;
                } else {
                    $iconVal = $currentIcon;
                }
            } elseif ($link !== '') {
                // User provided a link URL (auto-clears file upload)
                $iconVal = $this->normalizeImageUrl($link);
            } else {
                // Keep existing icon
                $iconVal = $currentIcon;
            }

            $data["feature{$i}_title"] = $title !== '' ? $title : null;
            $data["feature{$i}_subtitle"] = $subtitle !== '' ? $subtitle : null;
            $data["feature{$i}_icon"] = $iconVal;
        }

        $saved = $this->highlightRepo->upsert($productId, $data);

        $msg = "Features and highlights for '{$product->name}' updated successfully!";
        if ($isAjax) {
            return $this->json([
                'success' => $saved,
                'message' => $msg,
                'data' => $data,
            ]);
        }

        Session::flash('success', $msg);
        return $this->redirect('/admin/featured-products');
    }

    /**
     * Toggle featured status from Featured Products page.
     */
    public function toggleFeatured(Request $request, string|int $id): Response
    {
        $adminId = Session::get('admin_id');
        $result = $this->productService->toggleFeatured((int) $id, null, $adminId);

        if ($request->isAjax() || str_contains((string) $request->header('Accept', ''), 'application/json')) {
            return $this->json($result, $result['success'] ? 200 : 400);
        }

        if ($result['success']) {
            Session::flash('success', $result['message']);
        } else {
            Session::flash('error', $result['message']);
        }

        return $this->redirect('/admin/featured-products');
    }

    /**
     * Handle icon upload safely to public/uploads/featured/
     */
    private function handleIconUpload(array $file, string $prefix): ?string
    {
        return $this->handleImageUpload($file, 'icon_' . $prefix);
    }

    /**
     * Handle image upload safely to public/uploads/featured/
     */
    private function handleImageUpload(array $file, string $prefix): ?string
    {
        $allowedTypes = ['image/png', 'image/jpeg', 'image/webp', 'image/svg+xml', 'image/gif'];
        if (empty($file['tmp_name']) || !file_exists($file['tmp_name'])) {
            return null;
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime, $allowedTypes, true)) {
            return null;
        }

        $extMap = [
            'image/png'     => 'png',
            'image/jpeg'    => 'jpg',
            'image/webp'    => 'webp',
            'image/svg+xml' => 'svg',
            'image/gif'     => 'gif',
        ];
        $ext = $extMap[$mime] ?? pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = $prefix . '_' . bin2hex(random_bytes(6)) . '.' . strtolower($ext);

        $uploadDir = ROOT_PATH . '/public/uploads/featured';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $target = $uploadDir . '/' . $filename;
        if (move_uploaded_file($file['tmp_name'], $target)) {
            if (str_starts_with($prefix, 'showcase_')) {
                $this->standardizeShowcaseImage($target, $mime);
            }
            return '/uploads/featured/' . $filename;
        }

        return null;
    }

    /**
     * Standardize showcase image: Auto-trim excess transparent or white padding
     * and scale the product content to a crisp showcase resolution matching catalog images.
     */
    private function standardizeShowcaseImage(string $filePath, string $mime): void
    {
        if (!extension_loaded('gd') || !file_exists($filePath)) {
            return;
        }

        $src = match ($mime) {
            'image/png'  => @imagecreatefrompng($filePath),
            'image/jpeg' => @imagecreatefromjpeg($filePath),
            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($filePath) : null,
            'image/gif'  => @imagecreatefromgif($filePath),
            default      => null,
        };

        if (!$src) {
            return;
        }

        $w = imagesx($src);
        $h = imagesy($src);

        if ($w <= 0 || $h <= 0) {
            imagedestroy($src);
            return;
        }

        // Detect content bounding box (skip transparent or near-white canvas borders)
        $minX = $w; $maxX = 0; $minY = $h; $maxY = 0;
        $step = max(1, (int) floor(min($w, $h) / 200));

        for ($x = 0; $x < $w; $x += $step) {
            for ($y = 0; $y < $h; $y += $step) {
                $rgba = imagecolorat($src, $x, $y);
                $alpha = ($rgba & 0x7F000000) >> 24;
                $r = ($rgba >> 16) & 0xFF;
                $g = ($rgba >> 8) & 0xFF;
                $b = $rgba & 0xFF;

                // Content pixel: has opacity and not purely white background
                if ($alpha < 115 && ($r < 250 || $g < 250 || $b < 250)) {
                    if ($x < $minX) $minX = $x;
                    if ($x > $maxX) $maxX = $x;
                    if ($y < $minY) $minY = $y;
                    if ($y > $maxY) $maxY = $y;
                }
            }
        }

        if ($minX >= $maxX || $minY >= $maxY) {
            imagedestroy($src);
            return;
        }

        $contentW = $maxX - $minX + 1;
        $contentH = $maxY - $minY + 1;
        $contentAreaRatio = ($contentW * $contentH) / ($w * $h);

        // If content already fills >= 80% and has good resolution, keep as is
        if ($contentAreaRatio >= 0.80 && $contentW >= 550 && $contentH >= 350) {
            imagedestroy($src);
            return;
        }

        // Add proportional breathing margin around product (e.g. 4%)
        $padX = (int) max(8, round($contentW * 0.04));
        $padY = (int) max(8, round($contentH * 0.04));

        $croppedW = $contentW + ($padX * 2);
        $croppedH = $contentH + ($padY * 2);

        // Target crisp showcase size (min 700px width)
        $targetW = max(700, $croppedW);
        $scale = $targetW / $croppedW;
        $targetH = (int) round($croppedH * $scale);

        if ($targetH > 650) {
            $targetH = 650;
            $targetW = (int) round($croppedW * (650 / $croppedH));
        }

        $dest = imagecreatetruecolor($targetW, $targetH);
        imagealphablending($dest, false);
        imagesavealpha($dest, true);

        $transColor = imagecolorallocatealpha($dest, 0, 0, 0, 127);
        imagefilledrectangle($dest, 0, 0, $targetW, $targetH, $transColor);

        $destPadX = (int) round($padX * $scale);
        $destPadY = (int) round($padY * $scale);
        $destContentW = (int) round($contentW * $scale);
        $destContentH = (int) round($contentH * $scale);

        imagecopyresampled(
            $dest,
            $src,
            $destPadX,
            $destPadY,
            $minX,
            $minY,
            $destContentW,
            $destContentH,
            $contentW,
            $contentH
        );

        if ($mime === 'image/png') {
            imagepng($dest, $filePath, 6);
        } elseif ($mime === 'image/jpeg') {
            imagejpeg($dest, $filePath, 92);
        } elseif ($mime === 'image/webp' && function_exists('imagewebp')) {
            imagewebp($dest, $filePath, 90);
        } else {
            imagepng($dest, $filePath);
        }

        imagedestroy($src);
        imagedestroy($dest);
    }

    /**
     * Normalize image URLs and CDN links.
     */
    private function normalizeImageUrl(?string $url): ?string
    {
        if ($url === null) return null;
        $url = trim($url);
        if ($url === '') return null;

        // Auto convert Flaticon page URLs to direct image URLs
        if (preg_match('/flaticon\.com\/(?:[a-z-]+\/)?(?:free-icon|premium-icon)\/[a-zA-Z0-9_-]+_(\d+)/i', $url, $matches)) {
            $iconId = $matches[1];
            $folder = (int) floor(((int) $iconId) / 1000);
            return "https://cdn-icons-png.flaticon.com/512/{$folder}/{$iconId}.png";
        }

        return $url;
    }
}
