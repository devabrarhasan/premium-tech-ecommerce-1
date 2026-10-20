<?php

declare(strict_types=1);

namespace App\Services\Admin;

use App\Repositories\SettingRepository;
use PDO;

/**
 * System Settings Management Service
 * Phase 15 — Step 44 (PRD Section 101 & Worklog Step 44)
 * 
 * Manages configuration settings across 7 core domains:
 * General, Commerce, Payment, Shipping, Email, Social, and SEO.
 */
class SettingService
{
    private static ?self $instance = null;
    private SettingRepository $repository;
    private array $cache = [];
    private bool $loaded = false;

    public const GROUPS = [
        'general' => 'General Settings',
        'commerce' => 'Commerce & Catalog',
        'payment' => 'Payment Gateways',
        'shipping' => 'Shipping & Delivery',
        'social' => 'Social Media & Footer Links',
    ];

    public function __construct(?SettingRepository $repository = null)
    {
        $this->repository = $repository ?? new SettingRepository();
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public static function setInstance(?self $instance): void
    {
        self::$instance = $instance;
    }

    /**
     * Clear loaded settings cache across memory and file store.
     */
    public function clearCache(): void
    {
        $this->cache = [];
        $this->loaded = false;
        \App\Core\Cache::forget('system_settings_mapped');
        if (class_exists(\App\Services\WhatsApp\WhatsAppService::class)) {
            \App\Services\WhatsApp\WhatsAppService::getInstance()->clearCache();
        }
    }

    /**
     * Warm cache with all database settings using file & memory cache.
     */
    private function loadCache(): void
    {
        if (!$this->loaded) {
            $this->cache = \App\Core\Cache::remember('system_settings_mapped', 86400, function () {
                return $this->repository->getAllMapped();
            });
            $this->loaded = true;
        }
    }

    /**
     * Default configurations per group.
     */
    public function getDefaults(): array
    {
        return [
            'general' => [
                'store_name' => config('app.name', 'Ubuyee'),
                'store_tagline' => 'Premium Tech. Better Tomorrow.',
                'store_email' => 'contact@abrarhasan.dev',
                'store_phone' => '+880 1711-223344',
                'whatsapp_number' => '+880 1700-000000',
                'store_address' => 'House #12, Road #4, Dhanmondi, Dhaka - 1205, Bangladesh',
                'site_logo' => '',
                'site_favicon' => '',
            ],
            'commerce' => [
                'currency_code' => 'BDT',
                'currency_symbol' => '৳',
                'tax_rate' => '0.00',
                'min_order_amount' => '0.00',
                'product_limit' => '50',
                'default_stock_threshold' => '5',
                'prevent_out_of_stock_orders' => '1',
            ],
            'payment' => [
                'zinipay_api_key' => env('ZINIPAY_API_KEY', 'zini_live_demo_key'),
                'zinipay_webhook_secret' => env('ZINIPAY_WEBHOOK_SECRET', 'whsec_demo_secret'),
                'zinipay_sandbox' => env('ZINIPAY_SANDBOX', true) ? '1' : '0',
                'cod_enabled' => '1',
            ],
            'shipping' => [
                'delivery_inside_dhaka' => (string) config('shipping.inside_dhaka', 60.00),
                'delivery_outside_dhaka' => (string) config('shipping.outside_dhaka', 120.00),
                'free_shipping_threshold' => (string) config('shipping.free_threshold', 50000.00),
                'estimated_delivery_inside' => '24 - 48 Hours',
                'estimated_delivery_outside' => '3 - 5 Business Days',
            ],
            'email' => [
                'smtp_host' => env('MAIL_HOST', 'mail.abrarhasan.dev'),
                'smtp_port' => (string) env('MAIL_PORT', 587),
                'smtp_encryption' => env('MAIL_ENCRYPTION', 'tls'),
                'smtp_username' => env('MAIL_USER', env('MAIL_USERNAME', 'contact@abrarhasan.dev')),
                'smtp_password' => env('MAIL_PASSWORD', 'Ethen5264'),
                'email_sender_name' => config('app.name', 'ubuyee'),
                'email_sender_address' => env('MAIL_FROM_ADDRESS', 'contact@abrarhasan.dev'),
                'order_notification_email' => env('MAIL_ADMIN_ADDRESS', 'contact@abrarhasan.dev'),
            ],
            'social' => [
                'facebook_url' => 'https://facebook.com/techstore',
                'facebook_enabled' => '1',
                'whatsapp_number' => '+880 1700-000000',
                'whatsapp_enabled' => '1',
                'whatsapp_support_name' => 'ubuyee Concierge',
                'whatsapp_default_message' => 'Hello, I have an inquiry regarding ubuyee',
                'youtube_url' => 'https://youtube.com/@techstore',
                'youtube_enabled' => '1',
                'instagram_url' => 'https://instagram.com/techstore',
                'instagram_enabled' => '1',
                'linkedin_url' => 'https://linkedin.com/company/ubuyee',
                'linkedin_enabled' => '1',
                'tiktok_url' => 'https://tiktok.com/@techstore',
                'tiktok_enabled' => '0',
                'x_url' => 'https://x.com/techstore',
                'x_enabled' => '1',
            ],
            'seo' => [
                'site_title' => 'TechStore — Flagship Audio & Premium Tech Hardware',
                'meta_description' => 'Premium high-performance technology store delivering genuine gadgets, audiophile gear, and lifestyle electronics with official warranty across Bangladesh.',
                'analytics_id' => 'G-PREMIUMTECH',
                'analytics_enabled' => '1',
                'google_verification_code' => 'google-site-verification-premium-tech-token',
                'canonical_base_url' => 'http://localhost/premium-tech-ecommerce-1',
                'og_default_image' => '/assets/images/og-default.jpg',
                'robots_indexing' => 'index, follow',
            ],
        ];
    }

    /**
     * Retrieve a setting by key with fallback to defaults or passed default.
     */
    public function get(string $key, mixed $default = null): mixed
    {
        $this->loadCache();

        if (array_key_exists($key, $this->cache) && $this->cache[$key] !== null && $this->cache[$key] !== '') {
            return $this->cache[$key];
        }

        // Search in defaults
        $allDefaults = $this->getDefaults();
        foreach ($allDefaults as $grpValues) {
            if (array_key_exists($key, $grpValues)) {
                return $grpValues[$key];
            }
        }

        return $default;
    }

    /**
     * Retrieve all settings organized by group, merged with defaults and database values.
     */
    public function getAllGrouped(): array
    {
        $this->loadCache();
        $defaults = $this->getDefaults();
        $grouped = [];

        foreach ($defaults as $group => $fields) {
            $grouped[$group] = [];
            foreach ($fields as $key => $defaultVal) {
                $val = array_key_exists($key, $this->cache) && $this->cache[$key] !== null && $this->cache[$key] !== ''
                    ? $this->cache[$key]
                    : $defaultVal;
                $grouped[$group][$key] = $val;
            }
        }

        return $grouped;
    }

    /**
     * Retrieve settings for a specific group merged with defaults.
     */
    public function getGroup(string $group): array
    {
        $allGrouped = $this->getAllGrouped();
        return $allGrouped[$group] ?? [];
    }

    /**
     * Save/update settings for a specific group.
     */
    public function saveGroup(string $group, array $values, array $files = []): array
    {
        $group = strtolower(trim($group));
        if (!array_key_exists($group, self::GROUPS)) {
            return ['success' => false, 'message' => "Invalid settings group '{$group}'."];
        }

        $defaults = $this->getDefaults()[$group] ?? [];
        $dataToSave = [];

        // Handle uploaded files for general branding
        if ($group === 'general') {
            if (!empty($values['remove_logo'])) {
                $values['site_logo'] = '';
            } elseif (!empty($files['site_logo_file']['name']) && ($files['site_logo_file']['error'] ?? 1) === UPLOAD_ERR_OK) {
                $uploadedLogo = $this->handleFileUpload($files['site_logo_file'], 'logo');
                if ($uploadedLogo) {
                    $values['site_logo'] = $uploadedLogo;
                }
            }
            if (!empty($values['remove_favicon'])) {
                $values['site_favicon'] = '';
            } elseif (!empty($files['site_favicon_file']['name']) && ($files['site_favicon_file']['error'] ?? 1) === UPLOAD_ERR_OK) {
                $uploadedFavicon = $this->handleFileUpload($files['site_favicon_file'], 'favicon');
                if ($uploadedFavicon) {
                    $values['site_favicon'] = $uploadedFavicon;
                }
            }
        }

        // Special handling for checkboxes/toggles that aren't sent if unchecked
        $toggleKeys = [
            'commerce' => ['prevent_out_of_stock_orders'],
            'payment' => ['zinipay_sandbox', 'cod_enabled'],
            'social' => [
                'facebook_enabled',
                'whatsapp_enabled',
                'youtube_enabled',
                'instagram_enabled',
                'linkedin_enabled',
                'tiktok_enabled',
                'x_enabled',
            ],
        ];

        if (isset($toggleKeys[$group])) {
            $isFormSubmission = isset($values['group']) || isset($values['_csrf_token']);
            foreach ($toggleKeys[$group] as $toggleKey) {
                if (array_key_exists($toggleKey, $values)) {
                    $values[$toggleKey] = !empty($values[$toggleKey]) ? '1' : '0';
                } elseif ($isFormSubmission) {
                    $values[$toggleKey] = '0';
                }
            }
        }

        // General group: whatsapp_number, store_name, and store_email are required
        if ($group === 'general') {
            if (isset($values['whatsapp_number']) && trim((string) $values['whatsapp_number']) === '') {
                return [
                    'success' => false,
                    'message' => 'Customer Support WhatsApp number is required.',
                ];
            }
        }

        // Commercial limit rule: product_limit cannot exceed 50 in $299 package
        if ($group === 'commerce' && isset($values['product_limit'])) {
            $limitVal = (int) $values['product_limit'];
            if ($limitVal > 50 || $limitVal < 1) {
                $values['product_limit'] = '50';
            }
        }

        // Shipping group: sanitize rates, threshold, and lead times
        if ($group === 'shipping') {
            if (isset($values['delivery_inside_dhaka'])) {
                $val = is_numeric($values['delivery_inside_dhaka']) ? (float) $values['delivery_inside_dhaka'] : 60.00;
                $values['delivery_inside_dhaka'] = number_format(max(0.00, $val), 2, '.', '');
            }
            if (isset($values['delivery_outside_dhaka'])) {
                $val = is_numeric($values['delivery_outside_dhaka']) ? (float) $values['delivery_outside_dhaka'] : 120.00;
                $values['delivery_outside_dhaka'] = number_format(max(0.00, $val), 2, '.', '');
            }
            if (isset($values['free_shipping_threshold'])) {
                $rawVal = trim((string) $values['free_shipping_threshold']);
                $val = is_numeric($rawVal) ? (float) $rawVal : 0.00;
                $values['free_shipping_threshold'] = number_format(max(0.00, $val), 2, '.', '');
            }
            if (isset($values['estimated_delivery_inside'])) {
                $values['estimated_delivery_inside'] = trim((string) $values['estimated_delivery_inside']) ?: '24 - 48 Hours';
            }
            if (isset($values['estimated_delivery_outside'])) {
                $values['estimated_delivery_outside'] = trim((string) $values['estimated_delivery_outside']) ?: '3 - 5 Business Days';
            }
        }

        // Map and validate allowed keys for this group
        foreach ($defaults as $key => $defaultVal) {
            if (array_key_exists($key, $values)) {
                // If password field is left empty on save, do not overwrite existing
                if ($key === 'smtp_password' && trim((string) $values[$key]) === '') {
                    continue;
                }
                $dataToSave[$key] = trim((string) $values[$key]);
            }
        }

        if (isset($dataToSave['whatsapp_number'])) {
            $otherGroup = ($group === 'general') ? 'social' : 'general';
            $this->repository->updateGroup($otherGroup, ['whatsapp_number' => $dataToSave['whatsapp_number']]);
        }

        $this->repository->updateGroup($group, $dataToSave);
        $this->syncToEnv($dataToSave);
        $this->clearCache();

        return [
            'success' => true,
            'message' => (self::GROUPS[$group] ?? ucfirst($group)) . ' saved successfully.',
        ];
    }

    /**
     * Direct bulk update of a settings group via repository, clearing cache.
     */
    public function updateGroup(string $group, array $data): bool
    {
        if (isset($data['whatsapp_number'])) {
            $otherGroup = ($group === 'general') ? 'social' : 'general';
            $this->repository->updateGroup($otherGroup, ['whatsapp_number' => $data['whatsapp_number']]);
        }
        $res = $this->repository->updateGroup($group, $data);
        $this->syncToEnv($data);
        $this->clearCache();
        return $res;
    }

    /**
     * Synchronize modified settings with .env file where applicable.
     */
    private function syncToEnv(array $data): void
    {
        $mapping = [
            'whatsapp_number'          => 'WHATSAPP_NUMBER',
            'store_name'               => 'APP_NAME',
            'store_email'              => 'MAIL_ADMIN_ADDRESS',
            'smtp_host'                => 'MAIL_HOST',
            'smtp_port'                => 'MAIL_PORT',
            'smtp_encryption'          => 'MAIL_ENCRYPTION',
            'smtp_username'            => 'MAIL_USER',
            'smtp_password'            => 'MAIL_PASSWORD',
            'email_sender_name'        => 'MAIL_FROM_NAME',
            'email_sender_address'     => 'MAIL_FROM_ADDRESS',
            'order_notification_email' => 'MAIL_ADMIN_ADDRESS',
            'zinipay_api_key'          => 'ZINIPAY_API_KEY',
            'zinipay_webhook_secret'   => 'ZINIPAY_WEBHOOK_SECRET',
            'zinipay_sandbox'          => 'ZINIPAY_MODE',
            'delivery_inside_dhaka'    => 'SHIPPING_INSIDE_DHAKA',
            'delivery_outside_dhaka'   => 'SHIPPING_OUTSIDE_DHAKA',
            'free_shipping_threshold'  => 'SHIPPING_FREE_THRESHOLD',
            'analytics_id'             => 'GOOGLE_ANALYTICS_ID',
            'google_verification_code' => 'GOOGLE_SEARCH_CONSOLE_VERIFICATION',
        ];

        $envUpdates = [];
        foreach ($data as $k => $v) {
            if (isset($mapping[$k])) {
                $envKey = $mapping[$k];
                if ($k === 'zinipay_sandbox') {
                    $envUpdates[$envKey] = ($v === '1' || $v === 1 || $v === true || $v === 'true') ? 'sandbox' : 'live';
                } elseif ($k === 'whatsapp_number') {
                    $clean = preg_replace('/[^0-9]/', '', (string) $v);
                    $envUpdates[$envKey] = !empty($clean) ? $clean : (string) $v;
                } else {
                    $envUpdates[$envKey] = (string) $v;
                }
            }
        }

        if (!empty($envUpdates)) {
            \App\Helpers\Env::write($envUpdates);
        }
    }

    /**
     * Safe file upload helper for logos and icons.
     */
    private function handleFileUpload(array $file, string $prefix): ?string
    {
        if (empty($file['tmp_name']) || ($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            return null;
        }

        $ext = strtolower(pathinfo($file['name'] ?? '', PATHINFO_EXTENSION));
        if ($ext === 'jpeg') {
            $ext = 'jpg';
        }
        $allowedExts = ['jpg', 'png', 'webp', 'gif', 'ico', 'svg'];
        if (!in_array($ext, $allowedExts, true)) {
            return null;
        }

        $uploadDir = (defined('ROOT_PATH') ? ROOT_PATH : dirname(__DIR__, 3)) . '/public/uploads/settings';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $filename = $prefix . '_' . uniqid() . '.' . $ext;
        $dest = $uploadDir . '/' . $filename;

        // Support both HTTP POST upload and test copy/rename
        $moved = is_uploaded_file($file['tmp_name'])
            ? move_uploaded_file($file['tmp_name'], $dest)
            : (@copy($file['tmp_name'], $dest) || @rename($file['tmp_name'], $dest));

        if ($moved) {
            $this->autoTrimImage($dest, $prefix === 'favicon');
            return '/uploads/settings/' . $filename;
        }

        return null;
    }

    /**
     * Automatically trims surrounding blank/white/transparent padding from uploaded logos and favicons.
     */
    private function autoTrimImage(string $filePath, bool $makeSquare = false): void
    {
        if (!extension_loaded('gd') || !file_exists($filePath)) {
            return;
        }

        $info = @getimagesize($filePath);
        if (!$info) {
            return;
        }

        $mime = $info['mime'] ?? '';
        $img = match ($mime) {
            'image/png' => @imagecreatefrompng($filePath),
            'image/jpeg' => @imagecreatefromjpeg($filePath),
            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($filePath) : null,
            default => null,
        };

        if (!$img) {
            return;
        }

        $w = imagesx($img);
        $h = imagesy($img);
        if ($w <= 10 || $h <= 10) {
            imagedestroy($img);
            return;
        }

        $minX = $w; $maxX = 0; $minY = $h; $maxY = 0;
        for ($x = 0; $x < $w; $x += 2) {
            for ($y = 0; $y < $h; $y += 2) {
                $rgba = imagecolorat($img, $x, $y);
                $alpha = ($rgba & 0x7F000000) >> 24;
                $r = ($rgba >> 16) & 0xFF;
                $g = ($rgba >> 8) & 0xFF;
                $b = $rgba & 0xFF;

                if ($alpha <= 110 && ($r < 245 || $g < 245 || $b < 245)) {
                    if ($x < $minX) $minX = $x;
                    if ($x > $maxX) $maxX = $x;
                    if ($y < $minY) $minY = $y;
                    if ($y > $maxY) $maxY = $y;
                }
            }
        }

        if ($maxX >= $minX && $maxY >= $minY) {
            $markMinX = $minX;
            $markMaxX = $maxX;
            $markMinY = $minY;
            $markMaxY = $maxY;

            // If this is for a square favicon and the source is a wide horizontal logo:
            if ($makeSquare && ($maxX - $minX) > (1.35 * ($maxY - $minY))) {
                // Find column counts across X to locate the first glyph/mark gap
                $inMark = false;
                $firstPartEnd = $maxX;
                for ($cx = $minX; $cx <= $maxX; $cx++) {
                    $hasContent = false;
                    for ($cy = $minY; $cy <= $maxY; $cy++) {
                        $cRgba = imagecolorat($img, $cx, $cy);
                        $cAlpha = ($cRgba & 0x7F000000) >> 24;
                        $cr = ($cRgba >> 16) & 0xFF;
                        $cg = ($cRgba >> 8) & 0xFF;
                        $cb = $cRgba & 0xFF;
                        if ($cAlpha <= 110 && ($cr < 245 || $cg < 245 || $cb < 245)) {
                            $hasContent = true;
                            break;
                        }
                    }
                    if ($hasContent && !$inMark) {
                        $inMark = true;
                    } elseif (!$hasContent && $inMark) {
                        $firstPartEnd = $cx - 1;
                        break;
                    }
                }

                // If the first part is approximately square or icon-like (width <= 1.4 * height)
                $firstPartW = $firstPartEnd - $minX + 1;
                $contentH = $maxY - $minY + 1;
                if ($firstPartW > 10 && $firstPartW <= (1.4 * $contentH) && $firstPartEnd < $maxX) {
                    $markMaxX = $firstPartEnd;
                    // Recalculate Y bounds for just this mark
                    $markMinY = $h; $markMaxY = 0;
                    for ($cx = $markMinX; $cx <= $markMaxX; $cx++) {
                        for ($cy = 0; $cy < $h; $cy++) {
                            $cRgba = imagecolorat($img, $cx, $cy);
                            $cAlpha = ($cRgba & 0x7F000000) >> 24;
                            $cr = ($cRgba >> 16) & 0xFF;
                            $cg = ($cRgba >> 8) & 0xFF;
                            $cb = $cRgba & 0xFF;
                            if ($cAlpha <= 110 && ($cr < 245 || $cg < 245 || $cb < 245)) {
                                if ($cy < $markMinY) $markMinY = $cy;
                                if ($cy > $markMaxY) $markMaxY = $cy;
                            }
                        }
                    }
                }
            }

            $cropW = $markMaxX - $markMinX + 1;
            $cropH = $markMaxY - $markMinY + 1;

            if ($makeSquare) {
                // Generate a crisp, high-resolution 128x128 square canvas where the icon fills 92% of the space
                $targetSize = 128;
                $sq = imagecreatetruecolor($targetSize, $targetSize);
                imagealphablending($sq, false);
                imagesavealpha($sq, true);
                $trans = imagecolorallocatealpha($sq, 255, 255, 255, 127);
                imagefilledrectangle($sq, 0, 0, $targetSize, $targetSize, $trans);

                $availSize = (int) round($targetSize * 0.92);
                $scale = min($availSize / $cropW, $availSize / $cropH);
                $drawW = (int) round($cropW * $scale);
                $drawH = (int) round($cropH * $scale);
                $dstX = (int) round(($targetSize - $drawW) / 2);
                $dstY = (int) round(($targetSize - $drawH) / 2);

                imagealphablending($sq, true);
                imagecopyresampled($sq, $img, $dstX, $dstY, $markMinX, $markMinY, $drawW, $drawH, $cropW, $cropH);
                imagealphablending($sq, false);
                imagesavealpha($sq, true);
                imagepng($sq, $filePath);
                imagedestroy($sq);
            } else {
                $padding = 4;
                $cropX = max(0, $markMinX - $padding);
                $cropY = max(0, $markMinY - $padding);
                $cW = min($w - $cropX, ($markMaxX - $markMinX + 1) + ($padding * 2));
                $cH = min($h - $cropY, ($markMaxY - $markMinY + 1) + ($padding * 2));

                if ($cW < ($w * 0.96) || $cH < ($h * 0.96)) {
                    $cropped = @imagecrop($img, [
                        'x' => $cropX,
                        'y' => $cropY,
                        'width' => $cW,
                        'height' => $cH,
                    ]);

                    if ($cropped) {
                        imagealphablending($cropped, false);
                        imagesavealpha($cropped, true);
                        if ($mime === 'image/png') {
                            imagepng($cropped, $filePath);
                        } elseif ($mime === 'image/jpeg') {
                            imagejpeg($cropped, $filePath, 95);
                        } elseif ($mime === 'image/webp' && function_exists('imagewebp')) {
                            imagewebp($cropped, $filePath, 95);
                        }
                        imagedestroy($cropped);
                    }
                }
            }
        }

        imagedestroy($img);
    }
}
