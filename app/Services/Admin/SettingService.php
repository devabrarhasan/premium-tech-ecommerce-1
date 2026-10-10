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
        'email' => 'Email & SMTP',
        'social' => 'Social & WhatsApp',
        'seo' => 'SEO & Analytics',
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
                'store_name' => config('app.name', 'TechStore'),
                'store_email' => 'info@techstore.com',
                'store_phone' => '+880 1700-000000',
                'store_address' => 'Dhaka, Bangladesh',
                'site_logo' => '/assets/images/logo.png',
                'site_favicon' => '/assets/images/favicon.ico',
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
                'smtp_host' => env('MAIL_HOST', 'smtp.mailtrap.io'),
                'smtp_port' => (string) env('MAIL_PORT', 587),
                'smtp_encryption' => env('MAIL_ENCRYPTION', 'tls'),
                'smtp_username' => env('MAIL_USERNAME', 'demo_user'),
                'smtp_password' => '',
                'email_sender_name' => config('app.name', 'TechStore') . ' Order Team',
                'email_sender_address' => 'orders@techstore.com',
                'order_notification_email' => env('MAIL_ADMIN_ADDRESS', 'admin@techstore.com'),
            ],
            'social' => [
                'facebook_url' => 'https://facebook.com/techstore',
                'instagram_url' => 'https://instagram.com/techstore',
                'whatsapp_number' => '+880 1700-000000',
                'whatsapp_enabled' => '1',
                'whatsapp_support_name' => 'TechStore Concierge',
                'whatsapp_default_message' => 'Hello, I have an inquiry regarding Premium Tech Store',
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
        return $grouped[$group] ?? $allGrouped[$group] ?? [];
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
            if (!empty($files['site_logo_file']['name']) && $files['site_logo_file']['error'] === UPLOAD_ERR_OK) {
                $uploadedLogo = $this->handleFileUpload($files['site_logo_file'], 'logo');
                if ($uploadedLogo) {
                    $values['site_logo'] = $uploadedLogo;
                }
            }
            if (!empty($files['site_favicon_file']['name']) && $files['site_favicon_file']['error'] === UPLOAD_ERR_OK) {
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
            'social' => ['whatsapp_enabled'],
            'seo' => ['analytics_enabled'],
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

        // Commercial limit rule: product_limit cannot exceed 50 in $299 package
        if ($group === 'commerce' && isset($values['product_limit'])) {
            $limitVal = (int) $values['product_limit'];
            if ($limitVal > 50 || $limitVal < 1) {
                $values['product_limit'] = '50';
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

        $this->repository->updateGroup($group, $dataToSave);
        $this->clearCache();

        return [
            'success' => true,
            'message' => self::GROUPS[$group] . ' saved successfully.',
        ];
    }

    /**
     * Safe file upload helper for logos and icons.
     */
    private function handleFileUpload(array $file, string $prefix): ?string
    {
        $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/x-icon', 'image/vnd.microsoft.icon', 'image/svg+xml'];
        if (!in_array($file['type'], $allowed, true)) {
            return null;
        }

        $uploadDir = (defined('ROOT_PATH') ? ROOT_PATH : dirname(__DIR__, 3)) . '/public/uploads/settings';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = $prefix . '_' . uniqid() . '.' . $ext;
        $dest = $uploadDir . '/' . $filename;

        if (move_uploaded_file($file['tmp_name'], $dest)) {
            return '/uploads/settings/' . $filename;
        }

        return null;
    }
}
