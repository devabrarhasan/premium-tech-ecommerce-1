<?php

declare(strict_types=1);

namespace App\Services\WhatsApp;

use App\Core\Database;
use PDO;

/**
 * WhatsApp Integration Service (Phase 12 — Step 39 & PRD Section 102 & 137).
 * 
 * Compliant with $299 scope: native, zero-cost deep-linking contact/support integration
 * with prefilled product and order contexts.
 */
class WhatsAppService
{
    private static ?self $instance = null;
    private ?PDO $db;
    private array $settingsCache = [];

    public function __construct(?PDO $db = null)
    {
        $this->db = $db;
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function getDb(): PDO
    {
        if ($this->db === null) {
            $this->db = Database::getInstance()->getConnection();
        }
        return $this->db;
    }

    /**
     * Retrieve a setting by key with fallback.
     */
    public function getSetting(string $key, ?string $default = null): ?string
    {
        if (function_exists('setting')) {
            $val = setting($key, null);
            if ($val !== null && $val !== '') {
                return (string) $val;
            }
        }

        if (isset($this->settingsCache[$key])) {
            return $this->settingsCache[$key];
        }

        try {
            $stmt = $this->getDb()->prepare("SELECT `value` FROM `settings` WHERE `key` = :key LIMIT 1");
            $stmt->execute(['key' => $key]);
            $val = $stmt->fetchColumn();

            if ($val !== false && $val !== null) {
                $this->settingsCache[$key] = (string) $val;
                return (string) $val;
            }
        } catch (\Throwable $e) {
            // Graceful fallback during tests or missing tables
        }

        return $default;
    }

    /**
     * Clear cached settings.
     */
    public function clearCache(): void
    {
        $this->settingsCache = [];
    }

    /**
     * Check if WhatsApp feature is enabled.
     */
    public function isEnabled(): bool
    {
        $val = $this->getSetting('whatsapp_enabled', '1');
        return $val === '1' || strtolower((string) $val) === 'true';
    }

    /**
     * Get the raw configured phone number.
     */
    public function getPhoneNumber(): string
    {
        $number = $this->getSetting('whatsapp_number');
        if (!empty($number)) {
            return $number;
        }

        $envNum = env('WHATSAPP_NUMBER');
        if (!empty($envNum)) {
            return (string) $envNum;
        }

        $storePhone = $this->getSetting('store_phone');
        if (!empty($storePhone)) {
            return $storePhone;
        }

        return '+880 1700-000000';
    }

    /**
     * Get support agent / concierge display name.
     */
    public function getSupportName(): string
    {
        return $this->getSetting('whatsapp_support_name', 'TechStore Concierge');
    }

    /**
     * Sanitize phone number for wa.me URL format (digits only with country code, no '+', spaces, or symbols).
     */
    public function getSanitizedNumber(?string $phone = null): string
    {
        $raw = $phone ?? $this->getPhoneNumber();
        $digits = preg_replace('/[^0-9]/', '', $raw);

        // Normalize domestic Bangladesh numbers (01XXXXXXXXX -> 8801XXXXXXXXX)
        if (str_starts_with($digits, '01') && strlen($digits) === 11) {
            $digits = '88' . $digits;
        }

        return $digits;
    }

    /**
     * Format phone number for human readable display.
     */
    public function getFormattedNumber(?string $phone = null): string
    {
        $sanitized = $this->getSanitizedNumber($phone);
        
        // Format BD numbers nicely if matching standard 8801XXXXXXXXX
        if (str_starts_with($sanitized, '8801') && strlen($sanitized) === 13) {
            return '+880 ' . substr($sanitized, 3, 4) . '-' . substr($sanitized, 7);
        }

        $raw = $phone ?? $this->getPhoneNumber();
        return !empty($raw) ? $raw : ('+' . $sanitized);
    }

    /**
     * Build standard WhatsApp deep-link URL (wa.me).
     */
    public function buildUrl(string $message, ?string $phone = null): string
    {
        $sanitized = $this->getSanitizedNumber($phone);
        $encodedMessage = rawurlencode(trim($message));

        if (!empty($encodedMessage)) {
            return "https://wa.me/{$sanitized}?text={$encodedMessage}";
        }

        return "https://wa.me/{$sanitized}";
    }

    /**
     * Generate Product Chat URL with prefilled product name (PRD Section 102 & Worklog Page 23).
     * Format: "Hello, I'm interested in [Product Name]."
     */
    public function getProductChatUrl(string $productName, ?string $productUrl = null, ?string $sku = null): string
    {
        $cleanName = trim($productName);
        $message = "Hello, I'm interested in {$cleanName}.";

        if (!empty($sku)) {
            $message = "Hello, I'm interested in {$cleanName} (SKU: {$sku}).";
        }

        if (!empty($productUrl)) {
            $message .= " Link: {$productUrl}";
        }

        return $this->buildUrl($message);
    }

    /**
     * Generate Order Support URL with prefilled order number (PRD Section 102 & Worklog Page 23).
     * Format: "Hello, I need help with Order #[Order Number]."
     */
    public function getOrderSupportUrl(string $orderNumber, ?float $totalAmount = null): string
    {
        $cleanNumber = trim($orderNumber);
        if (str_starts_with($cleanNumber, 'ORD-')) {
            $cleanNumber = substr($cleanNumber, 4);
        }

        $message = "Hello, I need help with Order #{$cleanNumber}.";

        if ($totalAmount !== null && $totalAmount > 0) {
            $message .= " (Amount: ৳" . number_format($totalAmount, 0) . ")";
        }

        return $this->buildUrl($message);
    }

    /**
     * Generate General Support URL with prefilled greeting.
     */
    public function getGeneralSupportUrl(?string $customMessage = null): string
    {
        $message = $customMessage ?? $this->getSetting(
            'whatsapp_default_message',
            'Hello, I have an inquiry regarding Premium Tech Store.'
        );

        return $this->buildUrl($message);
    }
}
