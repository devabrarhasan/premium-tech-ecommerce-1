<?php

declare(strict_types=1);

/**
 * Test Suite: Phase 11 — Step 36: Homepage CMS Management
 * Verification of PRD Section 97 (Homepage CMS), Worklog Step 36, and Storefront Dynamic Content.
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

\App\Helpers\Env::load(ROOT_PATH . '/.env');
date_default_timezone_set(config('app.timezone', 'Asia/Dhaka'));
\App\Core\Session::start();

$router = \App\Core\Router::getInstance();
require ROOT_PATH . '/routes/web.php';

use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Security\Csrf;
use App\Core\Session;
use App\Models\HomepageSection;
use App\Repositories\HomepageSectionRepository;
use App\Repositories\ProductRepository;
use App\Repositories\CategoryRepository;
use App\Controllers\Admin\AdminHomepageController;
use App\Controllers\HomeController;

$db = Database::getConnection();

$testsPassed = 0;
$testsFailed = 0;

function assertCondition(bool $condition, string $description): void
{
    global $testsPassed, $testsFailed;
    if ($condition) {
        echo "  [PASS] {$description}\n";
        $testsPassed++;
    } else {
        echo "  [FAIL] {$description}\n";
        $testsFailed++;
    }
}

function makeTestRequest(string $method, string $uri, array $params = [], array $headers = []): Request
{
    $parsed = parse_url($uri);
    $path = $parsed['path'] ?? '/';
    $urlQuery = [];
    if (!empty($parsed['query'])) {
        parse_str($parsed['query'], $urlQuery);
    }

    $get = ($method === 'GET') ? array_merge($urlQuery, $params) : $urlQuery;
    $post = in_array($method, ['POST', 'PUT', 'PATCH', 'DELETE'], true) ? $params : [];

    $serverVars = [
        'REQUEST_METHOD' => strtoupper($method),
        'REQUEST_URI' => $uri,
        'HTTP_HOST' => 'localhost',
        'REMOTE_ADDR' => '127.0.0.1',
    ];

    foreach ($headers as $k => $v) {
        $serverVars['HTTP_' . strtoupper(str_replace('-', '_', $k))] = $v;
    }

    return new Request($get, $post, [], $serverVars, []);
}

echo "=== Test Suite: Phase 11 — Step 36: Homepage CMS Management ===\n\n";

// =========================================================================
// SECTION 1: Database Schema & Default CMS Seeders
// =========================================================================
echo "--- Section 1: Database Schema & Default Seeders ---\n";

$tableCheck = $db->query("SHOW TABLES LIKE 'homepage_sections'")->fetchColumn();
assertCondition(!empty($tableCheck), "Table 'homepage_sections' exists in database");

$columns = $db->query("DESCRIBE `homepage_sections`")->fetchAll(PDO::FETCH_COLUMN);
$expectedColumns = ['id', 'section_key', 'title', 'subtitle', 'content', 'is_active', 'sort_order', 'updated_at'];
$allColumnsPresent = empty(array_diff($expectedColumns, $columns));
assertCondition($allColumnsPresent, "Table 'homepage_sections' contains all expected columns");

$repo = new HomepageSectionRepository();
$repo->seedDefaultSectionsIfEmpty();

$allSections = $repo->getAllSections();
assertCondition(count($allSections) >= 8, "Repository returns at least 8 default homepage sections (count=" . count($allSections) . ")");

$expectedKeys = ['hero', 'categories', 'featured', 'promotion', 'bestsellers', 'reviews', 'why_us', 'newsletter'];
$actualKeys = array_column($allSections, 'section_key');
$allKeysPresent = empty(array_diff($expectedKeys, $actualKeys));
assertCondition($allKeysPresent, "All 8 default section keys exist in seed data (" . implode(', ', $actualKeys) . ")");

// =========================================================================
// SECTION 2: Repository & Domain Model Functionality
// =========================================================================
echo "\n--- Section 2: Repository & Domain Model Functionality ---\n";

$heroSection = $repo->findByKey('hero');
assertCondition(!empty($heroSection) && $heroSection['section_key'] === 'hero', "findByKey('hero') retrieves valid hero section data");
assertCondition(isset($heroSection['content_data']) && is_array($heroSection['content_data']), "Hero section has decoded content_data array");

$heroModel = new HomepageSection($heroSection);
assertCondition($heroModel->isActive() === true, "HomepageSection::isActive() correctly detects active state");
assertCondition(!empty($heroModel->get('badge_text')), "HomepageSection::get('badge_text') retrieves nested config property");

// Test Update Section
$updateSuccess = $repo->updateSection('hero', [
    'title' => 'Extreme Performance &bull; Precision Testing',
    'subtitle' => 'Automated test suite verification subtitle',
    'content' => [
        'badge_text' => 'QA Verified Build 2026',
        'cta_primary_text' => 'Test Hardware Now',
    ],
]);
assertCondition($updateSuccess === true, "updateSection('hero') successfully updates title, subtitle, and content");

$updatedHero = $repo->findByKey('hero');
assertCondition($updatedHero['title'] === 'Extreme Performance &bull; Precision Testing', "Hero title updated in database");
assertCondition($updatedHero['content_data']['badge_text'] === 'QA Verified Build 2026', "Hero badge_text updated in database");
assertCondition($updatedHero['content_data']['cta_primary_text'] === 'Test Hardware Now', "Hero cta_primary_text updated in database");

// Test Toggle Visibility
$originalStatus = (bool) $updatedHero['is_active'];
$toggleSuccess = $repo->toggleSection('hero');
assertCondition($toggleSuccess === true, "toggleSection('hero') executed successfully");

$toggledHero = $repo->findByKey('hero');
assertCondition((bool) $toggledHero['is_active'] === !$originalStatus, "Hero section visibility flipped from " . ($originalStatus ? '1->0' : '0->1'));

// Toggle back to active
$repo->toggleSection('hero');
$restoredHero = $repo->findByKey('hero');
assertCondition((bool) $restoredHero['is_active'] === true, "Hero section visibility restored to active");

// Test Reorder
$reorderKeys = ['categories', 'hero', 'featured', 'promotion', 'bestsellers', 'reviews', 'why_us', 'newsletter'];
$orderUpdated = $repo->updateOrder($reorderKeys);
assertCondition($orderUpdated === true, "updateOrder() successfully updates sequence");

$reorderedCategories = $repo->findByKey('categories');
$reorderedHero = $repo->findByKey('hero');
assertCondition((int) $reorderedCategories['sort_order'] === 1, "Categories section moved to sort_order #1");
assertCondition((int) $reorderedHero['sort_order'] === 2, "Hero section moved to sort_order #2");

// Restore standard order
$standardKeys = ['hero', 'categories', 'featured', 'promotion', 'bestsellers', 'why_us', 'reviews', 'newsletter'];
$repo->updateOrder($standardKeys);
$standardHero = $repo->findByKey('hero');
assertCondition((int) $standardHero['sort_order'] === 1, "Hero section restored to sort_order #1");

// =========================================================================
// SECTION 3: Admin Route Security & CSRF Protection
// =========================================================================
echo "\n--- Section 3: Admin Route Security & CSRF Protection ---\n";

// Clear session to test guest access
Session::destroy();
Session::start();

// 1. Guest GET /admin/homepage -> 302 Redirect to login
$guestReq = makeTestRequest('GET', '/admin/homepage');
$guestRes = $router->dispatch($guestReq);
assertCondition(
    $guestRes->getStatusCode() === 302 && str_contains((string) $guestRes->getHeader('Location'), '/admin/login'),
    "Guest access to GET /admin/homepage redirects to /admin/login (status 302)"
);

// 2. Guest GET /admin/homepage/hero/edit -> 302
$guestEditReq = makeTestRequest('GET', '/admin/homepage/hero/edit');
$guestEditRes = $router->dispatch($guestEditReq);
assertCondition(
    $guestEditRes->getStatusCode() === 302 && str_contains((string) $guestEditRes->getHeader('Location'), '/admin/login'),
    "Guest access to GET /admin/homepage/hero/edit redirects to /admin/login (status 302)"
);

// 3. Guest POST /admin/homepage/hero without admin session -> 302
$guestPostReq = makeTestRequest('POST', '/admin/homepage/hero', ['title' => 'Malicious Hack']);
$guestPostRes = $router->dispatch($guestPostReq);
assertCondition(
    $guestPostRes->getStatusCode() === 302 && str_contains((string) $guestPostRes->getHeader('Location'), '/admin/login'),
    "Guest POST without admin session redirects to /admin/login"
);

// Authenticate Admin Session
Session::set('admin_logged_in', true);
Session::set('admin_id', 1);
Session::set('admin_role', 'admin');
Session::set('admin_name', 'System Admin');

// 4. Admin POST without valid CSRF -> 419 Page Expired
$noCsrfReq = makeTestRequest('POST', '/admin/homepage/hero', ['title' => 'Missing CSRF']);
$noCsrfRes = $router->dispatch($noCsrfReq);
assertCondition($noCsrfRes->getStatusCode() === 419, "Authenticated admin POST without CSRF token is rejected with 419 Page Expired");

// =========================================================================
// SECTION 4: Authenticated Admin Controller Workflows
// =========================================================================
echo "\n--- Section 4: Authenticated Admin Controller Workflows ---\n";

// Generate valid CSRF token
$csrfToken = Csrf::token();

// 1. GET /admin/homepage Dashboard
$indexReq = makeTestRequest('GET', '/admin/homepage');
$indexRes = $router->dispatch($indexReq);
assertCondition($indexRes->getStatusCode() === 200, "Authenticated GET /admin/homepage returns 200 OK");
$indexHtml = (string) $indexRes->getContent();
assertCondition(str_contains($indexHtml, 'Homepage CMS'), "Admin index view contains 'Homepage CMS' title");
assertCondition(str_contains($indexHtml, 'hero') && str_contains($indexHtml, 'categories') && str_contains($indexHtml, 'promotion'), "Admin index lists all section keys");

// 2. GET /admin/homepage/hero/edit
$editHeroReq = makeTestRequest('GET', '/admin/homepage/hero/edit');
$editHeroRes = $router->dispatch($editHeroReq);
assertCondition($editHeroRes->getStatusCode() === 200, "Authenticated GET /admin/homepage/hero/edit returns 200 OK");
$editHeroHtml = (string) $editHeroRes->getContent();
assertCondition(str_contains($editHeroHtml, 'Hero Banner'), "Edit hero view renders section header");
assertCondition(str_contains($editHeroHtml, 'flagship_product_id'), "Edit hero view contains flagship product selector");

// 3. GET /admin/homepage/categories/edit
$editCatReq = makeTestRequest('GET', '/admin/homepage/categories/edit');
$editCatRes = $router->dispatch($editCatReq);
assertCondition($editCatRes->getStatusCode() === 200, "Authenticated GET /admin/homepage/categories/edit returns 200 OK");
$editCatHtml = (string) $editCatRes->getContent();
assertCondition(str_contains($editCatHtml, 'selected_category_ids'), "Edit categories view contains category selection inputs");

// 4. GET /admin/homepage/featured/edit
$editFeaturedReq = makeTestRequest('GET', '/admin/homepage/featured/edit');
$editFeaturedRes = $router->dispatch($editFeaturedReq);
assertCondition($editFeaturedRes->getStatusCode() === 200, "Authenticated GET /admin/homepage/featured/edit returns 200 OK");
$editFeaturedHtml = (string) $editFeaturedRes->getContent();
assertCondition(str_contains($editFeaturedHtml, 'selected_product_ids'), "Edit featured view contains product selection checkboxes");

// 5. POST /admin/homepage/promotion Update
$updatePromoReq = makeTestRequest('POST', '/admin/homepage/promotion', [
    '_csrf_token' => $csrfToken,
    'title' => 'Elite Workstations & Studio Audio Clearance',
    'subtitle' => 'Save up to 30% on multi-threaded audio & workstation rigs.',
    'badge_text' => '⚡ VIP Mega Deal',
    'cta_text' => 'Claim Mega Deal →',
    'cta_link' => '/deals',
    'discount_highlight' => 'SAVE30',
    'is_active' => '1',
    'sort_order' => '4',
]);
$updatePromoRes = $router->dispatch($updatePromoReq);
assertCondition($updatePromoRes->getStatusCode() === 302, "POST /admin/homepage/promotion redirects to /admin/homepage on success (status 302)");

$updatedPromo = $repo->findByKey('promotion');
assertCondition($updatedPromo['title'] === 'Elite Workstations & Studio Audio Clearance', "Promotional section title successfully updated");
assertCondition($updatedPromo['content_data']['badge_text'] === '⚡ VIP Mega Deal', "Promotional badge text successfully updated");
assertCondition($updatedPromo['content_data']['discount_highlight'] === 'SAVE30', "Promotional coupon code successfully updated");

// 6. POST /admin/homepage/promotion/toggle
$togglePromoReq = makeTestRequest('POST', '/admin/homepage/promotion/toggle', [
    '_csrf_token' => $csrfToken,
]);
$togglePromoRes = $router->dispatch($togglePromoReq);
assertCondition($togglePromoRes->getStatusCode() === 302, "POST /admin/homepage/promotion/toggle executes and redirects (status 302)");
$toggledPromo = $repo->findByKey('promotion');
assertCondition((bool) $toggledPromo['is_active'] === false, "Promotion section visibility toggled to false (0)");

// Toggle back to active
$toggleBackReq = makeTestRequest('POST', '/admin/homepage/promotion/toggle', [
    '_csrf_token' => $csrfToken,
]);
$router->dispatch($toggleBackReq);
$restoredPromo = $repo->findByKey('promotion');
assertCondition((bool) $restoredPromo['is_active'] === true, "Promotion section visibility restored to true (1)");

// =========================================================================
// SECTION 5: Storefront Dynamic Reflection & Template Visibility
// =========================================================================
echo "\n--- Section 5: Storefront Dynamic Reflection & Template Visibility ---\n";

// Clear admin session to simulate pure storefront customer browsing
Session::remove('admin_logged_in');
Session::remove('admin_id');
Session::remove('admin_role');

// 1. Initial Storefront Render
$homeReq = makeTestRequest('GET', '/');
$homeRes = $router->dispatch($homeReq);
assertCondition($homeRes->getStatusCode() === 200, "Storefront GET / returns 200 OK");
$homeHtml = (string) $homeRes->getContent();

// Verify updated promo text is rendered live
assertCondition(str_contains($homeHtml, 'Elite Workstations') && str_contains($homeHtml, 'Studio Audio Clearance'), "Storefront dynamically displays updated CMS promotional title");
assertCondition(str_contains($homeHtml, 'VIP Mega Deal'), "Storefront dynamically displays updated CMS badge tagline");

// 2. Hide Hero Section via Repository & Verify Storefront Omission
$repo->toggleSection('hero'); // Hero is now inactive (0)
$hiddenHeroReq = makeTestRequest('GET', '/');
$hiddenHeroRes = $router->dispatch($hiddenHeroReq);
$hiddenHeroHtml = (string) $hiddenHeroRes->getContent();
assertCondition(!str_contains($hiddenHeroHtml, 'id="hero"'), "Storefront cleanly omits section id='hero' when section is hidden in CMS");

// 3. Restore Hero Section & Verify Reappearance
$repo->toggleSection('hero'); // Hero is active again (1)
$restoredHeroReq = makeTestRequest('GET', '/');
$restoredHeroRes = $router->dispatch($restoredHeroReq);
$restoredHeroHtml = (string) $restoredHeroRes->getContent();
assertCondition(str_contains($restoredHeroHtml, 'id="hero"'), "Storefront cleanly restores section id='hero' when section is active in CMS");

// 4. Hide Promotion Section & Verify Omission
$repo->toggleSection('promotion'); // Promotion is now inactive (0)
$hiddenPromoReq = makeTestRequest('GET', '/');
$hiddenPromoRes = $router->dispatch($hiddenPromoReq);
$hiddenPromoHtml = (string) $hiddenPromoRes->getContent();
assertCondition(!str_contains($hiddenPromoHtml, 'id="promotion"'), "Storefront cleanly omits section id='promotion' when section is hidden in CMS");

// Restore Promotion Section
$repo->toggleSection('promotion');
$restoredPromoCheck = makeTestRequest('GET', '/');
$restoredPromoHtml = (string) ($router->dispatch($restoredPromoCheck))->getContent();
assertCondition(str_contains($restoredPromoHtml, 'id="promotion"'), "Storefront cleanly restores section id='promotion' when active");

// =========================================================================
// SECTION 6: Commercial Constraints & 50 Active Products Cap
// =========================================================================
echo "\n--- Section 6: Commercial Constraints & Active Products Cap ---\n";

$prodRepo = new ProductRepository();
$publishedCount = (int) $db->query("SELECT COUNT(*) FROM `products` WHERE `status` = 'published'")->fetchColumn();
assertCondition($publishedCount <= 50, "Active published products count ({$publishedCount}) strictly enforces the <= 50 commercial constraint");

$totalProducts = (int) $db->query("SELECT COUNT(*) FROM `products`")->fetchColumn();
assertCondition($totalProducts > 0, "Product catalog contains seeded inventory ({$totalProducts} total products)");

// =========================================================================
// Summary
// =========================================================================
echo "\n=======================================================\n";
echo "Homepage CMS Test Suite Completed:\n";
echo "Passed: {$testsPassed}\n";
echo "Failed: {$testsFailed}\n";
echo "=======================================================\n";

if ($testsFailed > 0) {
    exit(1);
}
exit(0);
