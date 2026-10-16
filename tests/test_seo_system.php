<?php

declare(strict_types=1);

/**
 * Test Suite: SEO System
 * Phase 13 — Step 41 (PRD Sections 104, 105, 107 & Worklog Step 41)
 * 
 * Verifies:
 * 1. SeoService instantiation & seo() helper function
 * 2. Canonical URL engine & tracking parameter stripping
 * 3. Dynamic SEO title, description, and robots tag formatting
 * 4. Google Search Console site verification tag
 * 5. Open Graph & Twitter Card tag generation
 * 6. Structured Data (JSON-LD) generation:
 *    - WebSite schema with SearchAction
 *    - Organization schema with contactPoint
 *    - BreadcrumbList schema
 *    - Product schema with Offer
 *    - AggregateRating schema conditionally rendered strictly on valid ratings (> 0)
 * 7. Dynamic XML Sitemap (/sitemap.xml) validation, priority, frequency, and <= 50 cap
 * 8. Robots file (/robots.txt) directives & Sitemap reference
 * 9. Integration with storefront layouts & product details
 */

require_once __DIR__ . '/../app/Helpers/Env.php';
require_once __DIR__ . '/../app/Helpers/Config.php';
require_once __DIR__ . '/../app/Helpers/functions.php';

if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__DIR__));
}

spl_autoload_register(function (string $class) {
    $prefix = 'App\\';
    $baseDir = ROOT_PATH . '/app/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

use App\Controllers\HomeController;
use App\Controllers\ProductController;
use App\Controllers\SeoController;
use App\Core\Request;
use App\Repositories\CategoryRepository;
use App\Repositories\ProductRepository;
use App\Services\SEO\SeoService;

echo "======================================================\n";
echo " RUNNING TEST SUITE: SEO SYSTEM (STEP 41)             \n";
echo "======================================================\n\n";

$testsPassed = 0;
$totalTests = 0;

function it(string $description, callable $test): void
{
    global $testsPassed, $totalTests;
    $totalTests++;
    try {
        $test();
        echo "  [PASS] {$description}\n";
        $testsPassed++;
    } catch (\Throwable $e) {
        echo "  [FAIL] {$description}\n";
        echo "         Error: {$e->getMessage()}\n";
        echo "         File: {$e->getFile()}:{$e->getLine()}\n";
    }
}

// 1. Service & Helper
it('provides a functional SeoService singleton and seo() helper', function () {
    if (!function_exists('seo')) {
        throw new Exception('seo() global helper function is not defined.');
    }
    $service = seo();
    if (!$service instanceof SeoService) {
        throw new Exception('seo() must return an instance of App\Services\SEO\SeoService.');
    }
    if (SeoService::getInstance() !== $service) {
        throw new Exception('SeoService singleton instance mismatch.');
    }
});

// 2. Canonical URL & Base URL
it('resolves absolute canonical URLs and strips tracking query parameters', function () {
    $service = seo();
    $baseUrl = $service->getBaseUrl();
    if (empty($baseUrl) || !str_starts_with($baseUrl, 'http')) {
        throw new Exception("Invalid base URL resolved: {$baseUrl}");
    }

    // Direct path
    $canonicalDirect = $service->generateCanonicalUrl('/products');
    if ($canonicalDirect !== "{$baseUrl}/products") {
        throw new Exception("Expected {$baseUrl}/products, got {$canonicalDirect}");
    }

    // Server URI with tracking parameters
    $_SERVER['REQUEST_URI'] = '/products?utm_source=facebook&utm_medium=cpc&fbclid=123456&gclid=987654&page=2';
    $cleanCanonical = $service->generateCanonicalUrl();
    if (!str_contains($cleanCanonical, 'page=2')) {
        throw new Exception("Expected canonical to retain allowed page=2 param: {$cleanCanonical}");
    }
    if (str_contains($cleanCanonical, 'utm_source') || str_contains($cleanCanonical, 'fbclid') || str_contains($cleanCanonical, 'gclid')) {
        throw new Exception("Canonical URL failed to strip tracking query parameters: {$cleanCanonical}");
    }
    unset($_SERVER['REQUEST_URI']);
});

// 3. SEO Title & Description Formatting
it('formats SEO titles and cleans meta descriptions without duplicate suffixes', function () {
    $service = seo();
    
    // Default site title
    $defaultTitle = $service->formatTitle(null);
    if (empty($defaultTitle) || (!str_contains($defaultTitle, 'TechStore') && !str_contains($defaultTitle, 'Nexora') && !str_contains(strtolower($defaultTitle), 'ubuyee'))) {
        throw new Exception("Expected default title to contain store name: {$defaultTitle}");
    }

    // Page title formatting
    $pageTitle = $service->formatTitle('Audio Flagships');
    if (!str_starts_with($pageTitle, 'Audio Flagships — ')) {
        throw new Exception("Unexpected formatted page title: {$pageTitle}");
    }

    // Title already containing brand suffix
    $existingBrandedTitle = $service->formatTitle('Laptops - ' . $service->getStoreName());
    if ($existingBrandedTitle !== 'Laptops - ' . $service->getStoreName()) {
        throw new Exception("Branded title duplicated: {$existingBrandedTitle}");
    }

    // Clean description truncates HTML and limits to 160 characters
    $rawDesc = '<p>This is <strong>extreme</strong> tech hardware engineered for audio professionals and gamers. ' . str_repeat('Extra long description text for testing. ', 10) . '</p>';
    $cleaned = $service->cleanDescription($rawDesc, 160);
    if (str_contains($cleaned, '<p>') || str_contains($cleaned, '<strong>')) {
        throw new Exception("HTML tags not stripped from description: {$cleaned}");
    }
    if (mb_strlen($cleaned, 'UTF-8') > 160) {
        throw new Exception("Description length exceeds 160 characters: " . mb_strlen($cleaned, 'UTF-8'));
    }
    if (!str_ends_with($cleaned, '...')) {
        throw new Exception("Truncated description missing ellipsis: {$cleaned}");
    }
});

// 4. Google Verification Code
it('retrieves Google Search Console verification token', function () {
    $service = seo();
    $token = $service->getGoogleVerificationCode();
    if (empty($token)) {
        throw new Exception('Google Search Console verification token is empty.');
    }
    if (!str_contains($token, 'google-site-verification')) {
        throw new Exception("Unexpected verification token format: {$token}");
    }
});

// 5. Open Graph & Twitter Cards
it('builds comprehensive Open Graph and Twitter Card tags', function () {
    $service = seo();
    $og = $service->buildOpenGraph([
        'title' => 'Sony WH-1000XM5 Headphones',
        'description' => 'Flagship noise cancelling headphones.',
        'url' => 'http://localhost/product/sony-wh-1000xm5',
        'type' => 'product',
        'image' => '/uploads/products/sony.jpg',
    ]);

    $requiredKeys = [
        'og:site_name', 'og:type', 'og:title', 'og:description', 'og:url', 'og:image',
        'twitter:card', 'twitter:title', 'twitter:description', 'twitter:image'
    ];
    foreach ($requiredKeys as $k) {
        if (!isset($og[$k]) || empty($og[$k])) {
            throw new Exception("Missing Open Graph / Twitter key: {$k}");
        }
    }
    if ($og['og:type'] !== 'product') {
        throw new Exception("Expected og:type to be 'product', got {$og['og:type']}");
    }
    if ($og['twitter:card'] !== 'summary_large_image') {
        throw new Exception("Expected twitter:card to be 'summary_large_image', got {$og['twitter:card']}");
    }
});

// 6. Structured Data: WebSite & Organization
it('generates valid WebSite and Organization JSON-LD schemas', function () {
    $service = seo();

    // WebSite schema
    $webSite = $service->generateWebSiteSchema();
    if ($webSite['@type'] !== 'WebSite') {
        throw new Exception("Expected @type WebSite, got {$webSite['@type']}");
    }
    if (!isset($webSite['potentialAction']['@type']) || $webSite['potentialAction']['@type'] !== 'SearchAction') {
        throw new Exception('WebSite schema missing SearchAction potentialAction.');
    }

    // Organization schema
    $org = $service->generateOrganizationSchema();
    if ($org['@type'] !== 'Organization') {
        throw new Exception("Expected @type Organization, got {$org['@type']}");
    }
    if (!isset($org['contactPoint']['telephone'])) {
        throw new Exception('Organization schema missing contactPoint telephone.');
    }
});

// 7. Structured Data: BreadcrumbList
it('generates valid BreadcrumbList JSON-LD schema', function () {
    $service = seo();
    $breadcrumbs = [
        ['name' => 'Home', 'url' => '/'],
        ['name' => 'Acoustics', 'url' => '/category/acoustics'],
        ['name' => 'Sony WH-1000XM5', 'url' => null],
    ];

    $schema = $service->generateBreadcrumbsSchema($breadcrumbs);
    if (!$schema || $schema['@type'] !== 'BreadcrumbList') {
        throw new Exception("Expected BreadcrumbList schema, got null or invalid type.");
    }
    $items = $schema['itemListElement'];
    if (count($items) !== 3) {
        throw new Exception("Expected 3 breadcrumb items, got " . count($items));
    }
    if ($items[0]['position'] !== 1 || $items[0]['name'] !== 'Home') {
        throw new Exception("First breadcrumb position/name mismatch.");
    }
    if (!isset($items[0]['item']) || !str_contains($items[0]['item'], 'http')) {
        throw new Exception("First breadcrumb missing absolute item URL.");
    }
    if (isset($items[2]['item'])) {
        throw new Exception("Current page breadcrumb should not have an item link if url was null.");
    }
});

// 8. Structured Data: Product, Offer, and Conditional AggregateRating
it('generates Product and Offer schema and conditionally omits or includes AggregateRating', function () {
    $service = seo();

    // Test product without reviews (reviews_count = 0, rating = 0)
    $prodNoReviews = (object) [
        'id' => 101,
        'name' => 'Pro Audio DAC Amp',
        'slug' => 'pro-audio-dac-amp',
        'sku' => 'DAC-101',
        'price' => '25000.00',
        'sale_price' => '22500.00',
        'stock' => 10,
        'status' => 'published',
        'brand_name' => 'FiiO',
        'rating' => '0.00',
        'reviews_count' => 0,
        'thumbnail' => '/uploads/products/dac.jpg',
    ];

    $schema1 = $service->generateProductSchema($prodNoReviews);
    if ($schema1['@type'] !== 'Product') {
        throw new Exception("Expected @type Product.");
    }
    if ($schema1['offers']['price'] !== '22500.00') {
        throw new Exception("Expected sale price 22500.00, got {$schema1['offers']['price']}");
    }
    if ($schema1['offers']['priceCurrency'] !== 'BDT') {
        throw new Exception("Expected BDT currency, got {$schema1['offers']['priceCurrency']}");
    }
    if ($schema1['offers']['availability'] !== 'https://schema.org/InStock') {
        throw new Exception("Expected InStock availability.");
    }
    // Per PRD Section 105: "Only output valid data based on actual product information."
    if (isset($schema1['aggregateRating'])) {
        throw new Exception('AggregateRating MUST be omitted when product has 0 reviews or 0 rating.');
    }

    // Test product with valid reviews (rating = 4.85, reviews_count = 14)
    $prodWithReviews = (object) [
        'id' => 102,
        'name' => 'Flagship Studio Monitor',
        'slug' => 'flagship-studio-monitor',
        'sku' => 'MON-102',
        'price' => '85000.00',
        'stock' => 5,
        'status' => 'published',
        'brand_name' => 'Genelec',
        'rating' => '4.85',
        'reviews_count' => 14,
    ];

    $schema2 = $service->generateProductSchema($prodWithReviews);
    if (!isset($schema2['aggregateRating'])) {
        throw new Exception('AggregateRating MUST be present when product has valid ratings and reviews (> 0).');
    }
    if ($schema2['aggregateRating']['ratingValue'] !== '4.85') {
        throw new Exception("Expected ratingValue 4.85, got {$schema2['aggregateRating']['ratingValue']}");
    }
    if ($schema2['aggregateRating']['reviewCount'] !== 14) {
        throw new Exception("Expected reviewCount 14, got {$schema2['aggregateRating']['reviewCount']}");
    }
});

// 9. XML Sitemap Endpoint (/sitemap.xml)
it('generates valid XML sitemap conforming to sitemaps.org 0.9 and <= 50 products', function () {
    $controller = new SeoController();
    $request = new Request();
    $response = $controller->sitemap($request);

    if ($response->getStatusCode() !== 200) {
        throw new Exception("Expected HTTP 200, got {$response->getStatusCode()}");
    }
    $contentType = $response->getHeader('Content-Type');
    if (!str_contains((string) $contentType, 'application/xml')) {
        throw new Exception("Expected application/xml Content-Type, got {$contentType}");
    }

    $xmlContent = $response->getContent();
    if (!str_starts_with(trim($xmlContent), '<?xml')) {
        throw new Exception("Sitemap missing XML declaration.");
    }

    $xml = @simplexml_load_string($xmlContent);
    if ($xml === false) {
        throw new Exception("Sitemap XML syntax is invalid and failed to parse.");
    }

    if ($xml->getName() !== 'urlset') {
        throw new Exception("Root element must be <urlset>, got <{$xml->getName()}>");
    }

    $urls = [];
    $productUrls = 0;
    foreach ($xml->url as $u) {
        $loc = (string) $u->loc;
        $urls[] = $loc;
        if (str_contains($loc, '/product/')) {
            $productUrls++;
        }
        if (empty($u->changefreq) || empty($u->priority)) {
            throw new Exception("URL entry missing changefreq or priority: {$loc}");
        }
    }

    // Verify static routes
    $baseUrl = seo()->getBaseUrl();
    if (!in_array("{$baseUrl}/", $urls, true)) {
        throw new Exception("Sitemap missing root homepage URL.");
    }
    if (!in_array("{$baseUrl}/products", $urls, true)) {
        throw new Exception("Sitemap missing /products URL.");
    }
    if (!in_array("{$baseUrl}/deals", $urls, true)) {
        throw new Exception("Sitemap missing /deals URL.");
    }

    // Verify product limit <= 50
    if ($productUrls > 50) {
        throw new Exception("Sitemap exceeds the 50 commercial product cap: {$productUrls} products found.");
    }
});

// 10. Robots Endpoint (/robots.txt)
it('generates valid robots.txt directives and references dynamic sitemap', function () {
    $controller = new SeoController();
    $request = new Request();
    $response = $controller->robots($request);

    if ($response->getStatusCode() !== 200) {
        throw new Exception("Expected HTTP 200, got {$response->getStatusCode()}");
    }
    $contentType = $response->getHeader('Content-Type');
    if (!str_contains((string) $contentType, 'text/plain')) {
        throw new Exception("Expected text/plain Content-Type, got {$contentType}");
    }

    $content = $response->getContent();
    if (!str_contains($content, 'User-agent: *')) {
        throw new Exception("robots.txt missing User-agent: *");
    }
    if (!str_contains($content, 'Disallow: /admin/')) {
        throw new Exception("robots.txt missing Disallow: /admin/");
    }
    if (!str_contains($content, 'Disallow: /checkout')) {
        throw new Exception("robots.txt missing Disallow: /checkout");
    }
    if (!str_contains($content, 'Disallow: /account/')) {
        throw new Exception("robots.txt missing Disallow: /account/");
    }
    $baseUrl = seo()->getBaseUrl();
    if (!str_contains($content, "Sitemap: {$baseUrl}/sitemap.xml")) {
        throw new Exception("robots.txt missing dynamic Sitemap reference.");
    }
});

// 11. End-to-End Storefront View Integration
it('renders canonical tag, Open Graph metadata, and JSON-LD script blocks in page layout', function () {
    $homeController = new HomeController();
    $homeResponse = $homeController->index(new Request());
    $html = $homeResponse->getContent();

    // Verify canonical
    if (!str_contains($html, '<link rel="canonical" href=')) {
        throw new Exception("Storefront layout missing <link rel=\"canonical\"> tag.");
    }
    // Verify Google verification
    if (!str_contains($html, '<meta name="google-site-verification"')) {
        throw new Exception("Storefront layout missing <meta name=\"google-site-verification\"> tag.");
    }
    // Verify Open Graph
    if (!str_contains($html, '<meta property="og:title"')) {
        throw new Exception("Storefront layout missing Open Graph title tag.");
    }
    if (!str_contains($html, '<meta property="og:url"')) {
        throw new Exception("Storefront layout missing Open Graph url tag.");
    }
    // Verify Twitter Card
    if (!str_contains($html, '<meta name="twitter:card" content="summary_large_image">')) {
        throw new Exception("Storefront layout missing Twitter card tag.");
    }
    // Verify JSON-LD
    if (!str_contains($html, '<script type="application/ld+json">')) {
        throw new Exception("Storefront layout missing JSON-LD structured data script block.");
    }
    if (!str_contains($html, '"@type": "WebSite"') || !str_contains($html, '"@type": "Organization"')) {
        throw new Exception("Storefront layout missing WebSite or Organization JSON-LD payload.");
    }
});

echo "\n======================================================\n";
echo " TEST SUITE FINISHED: {$testsPassed} / {$totalTests} PASSED\n";
echo "======================================================\n";

if ($testsPassed !== $totalTests) {
    exit(1);
}
exit(0);
