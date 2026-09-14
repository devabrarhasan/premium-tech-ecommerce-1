<?php

declare(strict_types=1);

namespace App\Services\SEO;

use App\Core\Database;
use PDO;

/**
 * SEO & Search Engine Management Service
 * Phase 13 — Step 41 (PRD Sections 104, 105, 107)
 * 
 * Capabilities:
 * - Dynamic SEO Titles & Meta Descriptions
 * - URL Slugs & Canonical URLs with tracking query parameter stripping
 * - Open Graph & Twitter Cards
 * - JSON-LD Structured Data (Product, Offer, AggregateRating, BreadcrumbList, Organization, WebSite)
 * - Google Search Console site verification meta tag
 * - Robots indexing directives
 */
class SeoService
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

    public static function setInstance(?self $instance): void
    {
        self::$instance = $instance;
    }

    private function getDb(): PDO
    {
        if ($this->db === null) {
            $this->db = Database::getInstance()->getConnection();
        }
        return $this->db;
    }

    /**
     * Retrieve setting from settings table or fallback.
     */
    public function getSetting(string $key, ?string $default = null, string $group = 'seo'): ?string
    {
        $cacheKey = "{$group}.{$key}";
        if (isset($this->settingsCache[$cacheKey])) {
            return $this->settingsCache[$cacheKey];
        }

        try {
            $stmt = $this->getDb()->prepare("SELECT `value` FROM `settings` WHERE `group` = :group AND `key` = :key LIMIT 1");
            $stmt->execute(['group' => $group, 'key' => $key]);
            $val = $stmt->fetchColumn();

            if ($val !== false && $val !== null) {
                $this->settingsCache[$cacheKey] = (string) $val;
                return (string) $val;
            }
        } catch (\Throwable $e) {
            // DB fallback
        }

        return $default;
    }

    /**
     * Get the absolute base URL for canonical tags and structured data.
     */
    public function getBaseUrl(): string
    {
        $settingUrl = $this->getSetting('canonical_base_url');
        if (!empty($settingUrl)) {
            return rtrim($settingUrl, '/');
        }

        $configUrl = config('app.url');
        if (!empty($configUrl)) {
            return rtrim((string) $configUrl, '/');
        }

        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        return rtrim("{$scheme}://{$host}", '/');
    }

    /**
     * Convert relative path or asset to absolute URL.
     */
    public function buildAbsoluteUrl(?string $path = ''): string
    {
        if (empty($path)) {
            return $this->getBaseUrl();
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return $this->getBaseUrl() . '/' . ltrim($path, '/');
    }

    /**
     * Generate canonical URL for a path or current request.
     * Automatically strips transient/tracking query parameters (utm_*, fbclid, gclid, etc.).
     */
    public function generateCanonicalUrl(?string $path = null, array $allowedQueryParams = ['page']): string
    {
        if ($path !== null) {
            return $this->buildAbsoluteUrl($path);
        }

        $requestUri = $_SERVER['REQUEST_URI'] ?? '/';
        $parts = parse_url($requestUri);
        $cleanPath = $parts['path'] ?? '/';

        $query = [];
        if (!empty($parts['query'])) {
            parse_str($parts['query'], $rawParams);
            foreach ($rawParams as $key => $value) {
                if (in_array(strtolower($key), $allowedQueryParams, true) && !empty($value)) {
                    $query[$key] = $value;
                }
            }
        }

        $canonicalPath = $cleanPath;
        if (!empty($query)) {
            $canonicalPath .= '?' . http_build_query($query);
        }

        return $this->buildAbsoluteUrl($canonicalPath);
    }

    /**
     * Get default site title.
     */
    public function getSiteTitle(): string
    {
        return $this->getSetting('site_title', 'TechStore — Flagship Audio & Premium Tech');
    }

    /**
     * Get store name.
     */
    public function getStoreName(): string
    {
        return $this->getSetting('store_name', config('app.name', 'TechStore'), 'general') ?: 'TechStore';
    }

    /**
     * Format a page title ensuring proper branding and no duplicate suffixes.
     */
    public function formatTitle(?string $pageTitle = null): string
    {
        $siteTitle = $this->getSiteTitle();
        $storeName = $this->getStoreName();

        if (empty($pageTitle)) {
            return $siteTitle;
        }

        $trimmed = trim($pageTitle);
        if ($trimmed === $siteTitle || $trimmed === $storeName) {
            return $siteTitle;
        }

        // If title already contains brand suffix, don't append again
        if (str_contains($trimmed, $storeName) || str_contains($trimmed, 'TechStore')) {
            return $trimmed;
        }

        return "{$trimmed} — {$storeName}";
    }

    /**
     * Clean and truncate meta description to standard length (155-160 characters).
     */
    public function cleanDescription(?string $desc = null, int $maxLength = 160): string
    {
        if (empty($desc)) {
            $desc = $this->getSetting(
                'meta_description',
                'Premium high-performance technology store. Shop flagship laptops, smartphones, acoustics, and accessories with official warranty and rapid delivery.'
            );
        }

        $cleaned = trim(preg_replace('/\s+/', ' ', strip_tags((string) $desc)));

        if (mb_strlen($cleaned, 'UTF-8') <= $maxLength) {
            return $cleaned;
        }

        return mb_substr($cleaned, 0, $maxLength - 3, 'UTF-8') . '...';
    }

    /**
     * Get Google Search Console verification token.
     */
    public function getGoogleVerificationCode(): ?string
    {
        $code = $this->getSetting('google_verification_code');
        return !empty($code) ? trim($code) : null;
    }

    /**
     * Get default OG image URL.
     */
    public function getDefaultOgImage(): string
    {
        $img = $this->getSetting('og_default_image', '/assets/images/og-default.jpg');
        return $this->buildAbsoluteUrl($img);
    }

    /**
     * Generate WebSite Structured Data (JSON-LD).
     */
    public function generateWebSiteSchema(): array
    {
        $baseUrl = $this->getBaseUrl();
        $storeName = $this->getStoreName();

        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => $storeName,
            'url' => $baseUrl,
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => $baseUrl . '/search?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ];
    }

    /**
     * Generate Organization Structured Data (JSON-LD).
     */
    public function generateOrganizationSchema(): array
    {
        $baseUrl = $this->getBaseUrl();
        $storeName = $this->getStoreName();
        $phone = $this->getSetting('store_phone', '+880 1700-000000', 'general');
        $email = $this->getSetting('store_email', 'info@techstore.com', 'general');

        return [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $storeName,
            'url' => $baseUrl,
            'logo' => $this->buildAbsoluteUrl('/assets/images/logo.png'),
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'telephone' => $phone,
                'email' => $email,
                'contactType' => 'customer service',
                'areaServed' => 'BD',
                'availableLanguage' => ['en', 'bn'],
            ],
        ];
    }

    /**
     * Generate BreadcrumbList Structured Data (JSON-LD).
     */
    public function generateBreadcrumbsSchema(array $breadcrumbs): ?array
    {
        if (empty($breadcrumbs)) {
            return null;
        }

        $items = [];
        $position = 1;

        foreach ($breadcrumbs as $crumb) {
            $name = $crumb['name'] ?? $crumb['label'] ?? null;
            if (empty($name)) {
                continue;
            }

            $url = $crumb['url'] ?? null;
            $listItem = [
                '@type' => 'ListItem',
                'position' => $position++,
                'name' => (string) $name,
            ];

            if (!empty($url)) {
                $listItem['item'] = $this->buildAbsoluteUrl($url);
            }

            $items[] = $listItem;
        }

        if (empty($items)) {
            return null;
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $items,
        ];
    }

    /**
     * Generate Product & Offer Schema with strictly conditional AggregateRating (JSON-LD).
     * PRD Section 105: "Only output valid data based on actual product information."
     */
    public function generateProductSchema(object|array $product, array $images = [], ?string $canonicalUrl = null): array
    {
        $p = is_array($product) ? (object) $product : $product;
        $name = (string) ($p->name ?? 'Product');
        $sku = (string) ($p->sku ?? ('SKU-' . ($p->id ?? '0')));
        $description = $this->cleanDescription($p->short_description ?? $p->description ?? $name, 300);

        // Product Canonical URL
        $productUrl = $canonicalUrl ?? $this->buildAbsoluteUrl('/product/' . ($p->slug ?? $p->id));

        // Images array
        $schemaImages = [];
        if (!empty($p->thumbnail)) {
            $schemaImages[] = $this->buildAbsoluteUrl($p->thumbnail);
        }
        foreach ($images as $img) {
            $imgPath = is_array($img) ? ($img['image_path'] ?? null) : ($img->image_path ?? null);
            if ($imgPath && !in_array($this->buildAbsoluteUrl($imgPath), $schemaImages, true)) {
                $schemaImages[] = $this->buildAbsoluteUrl($imgPath);
            }
        }
        if (empty($schemaImages)) {
            $schemaImages[] = $this->getDefaultOgImage();
        }

        // Pricing calculation
        $regularPrice = (float) ($p->price ?? 0);
        $salePrice = !empty($p->sale_price) ? (float) $p->sale_price : null;
        $price = $salePrice !== null && $salePrice > 0 ? $salePrice : $regularPrice;

        // Stock availability
        $stock = (int) ($p->stock ?? 0);
        $availability = ($stock > 0 && ($p->status ?? 'published') === 'published')
            ? 'https://schema.org/InStock'
            : 'https://schema.org/OutOfStock';

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $name,
            'image' => $schemaImages,
            'description' => $description,
            'sku' => $sku,
            'offers' => [
                '@type' => 'Offer',
                'url' => $productUrl,
                'priceCurrency' => 'BDT',
                'price' => number_format($price, 2, '.', ''),
                'priceValidUntil' => date('Y-12-31', strtotime('+1 year')),
                'itemCondition' => 'https://schema.org/NewCondition',
                'availability' => $availability,
                'seller' => [
                    '@type' => 'Organization',
                    'name' => $this->getStoreName(),
                ],
            ],
        ];

        // Brand
        $brandName = $p->brand_name ?? null;
        if (!empty($brandName)) {
            $schema['brand'] = [
                '@type' => 'Brand',
                'name' => (string) $brandName,
            ];
        }

        // AggregateRating: ONLY output if actual ratings and reviews exist (> 0)
        $rating = (float) ($p->rating ?? 0);
        $reviewsCount = (int) ($p->reviews_count ?? 0);

        if ($rating > 0 && $reviewsCount > 0) {
            $schema['aggregateRating'] = [
                '@type' => 'AggregateRating',
                'ratingValue' => number_format($rating, 2, '.', ''),
                'reviewCount' => $reviewsCount,
                'bestRating' => '5',
                'worstRating' => '1',
            ];
        }

        return $schema;
    }

    /**
     * Build standard Open Graph and Twitter Card tags.
     */
    public function buildOpenGraph(array $meta): array
    {
        $siteName = $this->getStoreName();
        $title = $meta['title'] ?? $this->getSiteTitle();
        $description = $this->cleanDescription($meta['description'] ?? null);
        $url = $meta['url'] ?? $this->generateCanonicalUrl();
        $type = $meta['type'] ?? 'website';
        $image = !empty($meta['image']) ? $this->buildAbsoluteUrl($meta['image']) : $this->getDefaultOgImage();

        return [
            // Open Graph
            'og:site_name' => $siteName,
            'og:type' => $type,
            'og:title' => $title,
            'og:description' => $description,
            'og:url' => $url,
            'og:image' => $image,
            // Twitter Cards
            'twitter:card' => 'summary_large_image',
            'twitter:title' => $title,
            'twitter:description' => $description,
            'twitter:image' => $image,
        ];
    }

    /**
     * Render all SEO head tags (Title, Description, Canonical, Robots, Verification, Open Graph, Twitter).
     */
    public function renderHeadTags(array $pageSeo = []): string
    {
        $rawTitle = $pageSeo['title'] ?? $pageSeo['pageTitle'] ?? null;
        $title = $this->formatTitle($rawTitle);
        $description = $this->cleanDescription($pageSeo['description'] ?? $pageSeo['metaDescription'] ?? null);
        $canonical = $pageSeo['canonical'] ?? $this->generateCanonicalUrl($pageSeo['path'] ?? null);
        $robots = $pageSeo['robots'] ?? $this->getSetting('robots_indexing', 'index, follow');

        $ogTags = $this->buildOpenGraph([
            'title' => $title,
            'description' => $description,
            'url' => $canonical,
            'type' => $pageSeo['type'] ?? 'website',
            'image' => $pageSeo['image'] ?? null,
        ]);

        $verificationCode = $this->getGoogleVerificationCode();

        $lines = [];
        $lines[] = '<title>' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '</title>';
        $lines[] = '<meta name="description" content="' . htmlspecialchars($description, ENT_QUOTES, 'UTF-8') . '">';
        $lines[] = '<link rel="canonical" href="' . htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8') . '">';
        $lines[] = '<meta name="robots" content="' . htmlspecialchars($robots, ENT_QUOTES, 'UTF-8') . '">';

        if (!empty($verificationCode)) {
            $lines[] = '<meta name="google-site-verification" content="' . htmlspecialchars($verificationCode, ENT_QUOTES, 'UTF-8') . '">';
        }

        // Open Graph Meta Tags
        foreach (['og:site_name', 'og:type', 'og:title', 'og:description', 'og:url', 'og:image'] as $prop) {
            if (isset($ogTags[$prop])) {
                $lines[] = '<meta property="' . $prop . '" content="' . htmlspecialchars((string) $ogTags[$prop], ENT_QUOTES, 'UTF-8') . '">';
            }
        }

        // Twitter Card Meta Tags
        foreach (['twitter:card', 'twitter:title', 'twitter:description', 'twitter:image'] as $name) {
            if (isset($ogTags[$name])) {
                $lines[] = '<meta name="' . $name . '" content="' . htmlspecialchars((string) $ogTags[$name], ENT_QUOTES, 'UTF-8') . '">';
            }
        }

        return implode("\n    ", $lines);
    }

    /**
     * Render JSON-LD schema blocks into HTML script tag(s).
     */
    public function renderJsonLd(array $schemas): string
    {
        if (empty($schemas)) {
            return '';
        }

        // Normalize if single associative schema was provided
        if (isset($schemas['@context'])) {
            $schemas = [$schemas];
        }

        $output = [];
        foreach ($schemas as $schema) {
            if (empty($schema) || !is_array($schema)) {
                continue;
            }
            $json = json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            if ($json !== false) {
                $output[] = "<script type=\"application/ld+json\">\n{$json}\n</script>";
            }
        }

        return implode("\n    ", $output);
    }
}
