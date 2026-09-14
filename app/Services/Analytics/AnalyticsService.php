<?php

declare(strict_types=1);

namespace App\Services\Analytics;

use App\Core\Database;
use PDO;

/**
 * Google Analytics Service (Phase 13 — Step 40 & PRD Section 106 & 144).
 * 
 * Manages GA4 Measurement ID configuration and script injection for the 9 approved e-commerce events:
 * 1. page_view
 * 2. view_item
 * 3. search
 * 4. add_to_wishlist
 * 5. add_to_cart
 * 6. remove_from_cart
 * 7. begin_checkout
 * 8. add_payment_info
 * 9. purchase
 */
class AnalyticsService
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
     * Retrieve a setting by key.
     */
    public function getSetting(string $key, ?string $default = null): ?string
    {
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
            // Graceful fallback during tests or bootstrapping
        }

        return $default;
    }

    /**
     * Check if Google Analytics tracking is enabled.
     */
    public function isEnabled(): bool
    {
        $val = $this->getSetting('analytics_enabled', '1');
        return ($val === '1' || strtolower((string) $val) === 'true') && !empty($this->getMeasurementId());
    }

    /**
     * Get the active GA4 Measurement ID (e.g. G-PREMIUMTECH).
     */
    public function getMeasurementId(): string
    {
        $id = $this->getSetting('analytics_id');
        if (!empty($id)) {
            return trim($id);
        }

        $envId = env('GOOGLE_ANALYTICS_ID');
        if (!empty($envId)) {
            return trim((string) $envId);
        }

        return 'G-PREMIUMTECH';
    }

    /**
     * Render the official asynchronous Google Tag snippet (<head>).
     */
    public function renderHeadScript(): string
    {
        if (!$this->isEnabled()) {
            return "<!-- Google Analytics disabled -->";
        }

        $id = htmlspecialchars($this->getMeasurementId(), ENT_QUOTES, 'UTF-8');

        return <<<HTML
<!-- Google Analytics (GA4 - PRD Section 106 & Worklog Step 40) -->
<script async src="https://www.googletagmanager.com/gtag/js?id={$id}"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', '{$id}', {
    'send_page_view': true,
    'currency': 'BDT'
  });
</script>
HTML;
    }

    /**
     * Render a safe inline event snippet for server-rendered event triggers.
     */
    public function renderEventScript(string $eventName, array $params = []): string
    {
        $cleanEvent = htmlspecialchars($eventName, ENT_QUOTES, 'UTF-8');
        $jsonParams = json_encode($params, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        return <<<HTML
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (window.TechAnalytics) {
        window.TechAnalytics.track('{$cleanEvent}', {$jsonParams});
    } else if (typeof gtag === 'function') {
        gtag('event', '{$cleanEvent}', {$jsonParams});
    }
});
</script>
HTML;
    }
}
