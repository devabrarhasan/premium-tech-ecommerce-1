<?php

declare(strict_types=1);

/**
 * Test Suite: Phase 11 — Step 37: Banner Management
 * Verification of PRD Section 98 (Banner Management), Worklog Step 37, and Responsive Storefront Display.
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
use App\Models\Banner;
use App\Repositories\BannerRepository;
use App\Repositories\ProductRepository;
use App\Controllers\Admin\AdminBannerController;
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

echo "=== Test Suite: Phase 11 — Step 37: Banner Management ===\n\n";

// =========================================================================
// SECTION 1: Database Schema & Migration Verification
// =========================================================================
echo "--- Section 1: Database Schema & Migration Verification ---\n";

$tableCheck = $db->query("SHOW TABLES LIKE 'banners'")->fetchColumn();
assertCondition(!empty($tableCheck), "Table 'banners' exists in database");

$columns = $db->query("DESCRIBE `banners`")->fetchAll(PDO::FETCH_COLUMN);
$expectedColumns = [
    'id', 'title', 'subtitle', 'desktop_image', 'mobile_image',
    'cta_text', 'cta_link', 'start_date', 'end_date', 'status',
    'position', 'sort_order', 'created_at', 'updated_at'
];
$allColumnsPresent = empty(array_diff($expectedColumns, $columns));
assertCondition($allColumnsPresent, "Table 'banners' contains all required columns (" . implode(', ', $columns) . ")");

// Verify position index exists
$indices = $db->query("SHOW INDEX FROM `banners`")->fetchAll(PDO::FETCH_ASSOC);
$indexNames = array_column($indices, 'Key_name');
assertCondition(in_array('idx_banners_position', $indexNames, true) || in_array('position', $indexNames, true), "Index on 'position' column exists");

// =========================================================================
// SECTION 2: Banner Domain Model & Lifecycle Logic
// =========================================================================
echo "\n--- Section 2: Banner Domain Model & Lifecycle Logic ---\n";

$now = time();
$activeBanner = new Banner([
    'id' => 1,
    'title' => 'Active Right Now',
    'desktop_image' => '/assets/images/banners/desk1.webp',
    'mobile_image' => '/assets/images/banners/mob1.webp',
    'status' => 'active',
    'start_date' => date('Y-m-d H:i:s', $now - 3600),
    'end_date' => date('Y-m-d H:i:s', $now + 3600),
]);
assertCondition($activeBanner->isActive() === true, "Banner::isActive() returns true for status='active'");
assertCondition($activeBanner->isCurrentlyActive() === true, "Banner::isCurrentlyActive() returns true for current date window");
assertCondition($activeBanner->getLifecycleStatus() === 'active', "Banner::getLifecycleStatus() returns 'active'");
assertCondition($activeBanner->hasMobileImage() === true, "Banner::hasMobileImage() detects mobile asset");

$scheduledBanner = new Banner([
    'id' => 2,
    'title' => 'Upcoming Launch',
    'desktop_image' => '/assets/images/banners/desk2.webp',
    'status' => 'active',
    'start_date' => date('Y-m-d H:i:s', $now + 7200),
    'end_date' => date('Y-m-d H:i:s', $now + 86400),
]);
assertCondition($scheduledBanner->isScheduled() === true, "Banner::isScheduled() returns true for future start_date");
assertCondition($scheduledBanner->isCurrentlyActive() === false, "Banner::isCurrentlyActive() returns false for scheduled banner");
assertCondition($scheduledBanner->getLifecycleStatus() === 'scheduled', "Banner::getLifecycleStatus() returns 'scheduled'");
assertCondition($scheduledBanner->hasMobileImage() === false, "Banner::hasMobileImage() returns false when mobile asset is empty");

$expiredBanner = new Banner([
    'id' => 3,
    'title' => 'Old Flash Sale',
    'desktop_image' => '/assets/images/banners/desk3.webp',
    'status' => 'active',
    'start_date' => date('Y-m-d H:i:s', $now - 86400),
    'end_date' => date('Y-m-d H:i:s', $now - 3600),
]);
assertCondition($expiredBanner->isExpired() === true, "Banner::isExpired() returns true for past end_date");
assertCondition($expiredBanner->isCurrentlyActive() === false, "Banner::isCurrentlyActive() returns false for expired banner");
assertCondition($expiredBanner->getLifecycleStatus() === 'expired', "Banner::getLifecycleStatus() returns 'expired'");

$inactiveBanner = new Banner([
    'id' => 4,
    'title' => 'Disabled Banner',
    'desktop_image' => '/assets/images/banners/desk4.webp',
    'status' => 'inactive',
]);
assertCondition($inactiveBanner->isActive() === false, "Banner::isActive() returns false for status='inactive'");
assertCondition($inactiveBanner->getLifecycleStatus() === 'inactive', "Banner::getLifecycleStatus() returns 'inactive'");

// =========================================================================
// SECTION 3: BannerRepository CRUD & Seeders
// =========================================================================
echo "\n--- Section 3: BannerRepository CRUD & Seeders ---\n";

$bannerRepo = new BannerRepository();
$bannerRepo->seedDefaultBannersIfEmpty();

$allBanners = $bannerRepo->getAllWithFilters();
assertCondition(count($allBanners) >= 3, "BannerRepository seeded at least 3 default banners (count=" . count($allBanners) . ")");

// Verify KPI Stats
$stats = $bannerRepo->getStats();
assertCondition(isset($stats['total'], $stats['active'], $stats['scheduled'], $stats['expired'], $stats['inactive']), "getStats() returns all 5 required KPI metric counters");
assertCondition($stats['total'] >= 3, "getStats()['total'] matches repository count");
assertCondition($stats['active'] >= 1, "getStats()['active'] reflects active banners");

// Verify getActiveBanners
$activeStoreBanners = $bannerRepo->getActiveBanners('homepage');
assertCondition(!empty($activeStoreBanners), "getActiveBanners('homepage') returns active banners for storefront");
foreach ($activeStoreBanners as $ab) {
    assertCondition($ab['status'] === 'active', "Banner id={$ab['id']} in getActiveBanners has status='active'");
}

// Test createBanner
$newBannerId = $bannerRepo->createBanner([
    'title' => 'Test Gaming Rig Arena',
    'subtitle' => 'Liquid-cooled custom battlestations',
    'desktop_image' => '/assets/images/banners/test_desk.webp',
    'mobile_image' => '/assets/images/banners/test_mob.webp',
    'cta_text' => 'Deploy Rig',
    'cta_link' => '/products',
    'position' => 'homepage',
    'status' => 'active',
    'sort_order' => 99,
]);
assertCondition($newBannerId > 0, "createBanner() successfully inserts new banner with ID {$newBannerId}");

$fetched = $bannerRepo->findById($newBannerId);
assertCondition(!empty($fetched) && $fetched['title'] === 'Test Gaming Rig Arena', "findById({$newBannerId}) retrieves newly created banner");
assertCondition($fetched['cta_text'] === 'Deploy Rig', "CTA text matches created value");

// Test updateBanner
$updateOk = $bannerRepo->updateBanner($newBannerId, [
    'title' => 'Updated Rig Arena 2026',
    'subtitle' => 'Upgraded subtitle specs',
    'sort_order' => 10,
]);
assertCondition($updateOk === true, "updateBanner({$newBannerId}) successfully executes");
$updated = $bannerRepo->findById($newBannerId);
assertCondition($updated['title'] === 'Updated Rig Arena 2026', "Banner title updated in database");
assertCondition((int) $updated['sort_order'] === 10, "Banner sort_order updated in database");

// Test toggleStatus
$initialStatus = $updated['status'];
$toggleOk = $bannerRepo->toggleStatus($newBannerId);
assertCondition($toggleOk === true, "toggleStatus({$newBannerId}) successfully executes");
$toggled = $bannerRepo->findById($newBannerId);
assertCondition($toggled['status'] !== $initialStatus, "Banner status flipped from {$initialStatus} to {$toggled['status']}");

// Toggle back
$bannerRepo->toggleStatus($newBannerId);
$restored = $bannerRepo->findById($newBannerId);
assertCondition($restored['status'] === $initialStatus, "Banner status successfully restored");

// Test updateOrder
$ids = array_column($allBanners, 'id');
if (count($ids) >= 2) {
    $swappedIds = $ids;
    $temp = $swappedIds[0];
    $swappedIds[0] = $swappedIds[1];
    $swappedIds[1] = $temp;
    $orderOk = $bannerRepo->updateOrder($swappedIds);
    assertCondition($orderOk === true, "updateOrder() successfully updates sequence");
}

// Clean up created test banner
$deleteOk = $bannerRepo->deleteBanner($newBannerId);
assertCondition($deleteOk === true, "deleteBanner({$newBannerId}) successfully removes test banner");
$deletedCheck = $bannerRepo->findById($newBannerId);
assertCondition($deletedCheck === null, "Banner no longer exists after deletion");

// =========================================================================
// SECTION 4: Admin Route Security & CSRF Enforcement
// =========================================================================
echo "\n--- Section 4: Admin Route Security & CSRF Enforcement ---\n";

// Clear session to test guest access
Session::destroy();
Session::start();

// 1. Guest GET /admin/banners -> 302 Redirect to /admin/login
$guestIndexReq = makeTestRequest('GET', '/admin/banners');
$guestIndexRes = $router->dispatch($guestIndexReq);
assertCondition(
    $guestIndexRes->getStatusCode() === 302 && str_contains((string) $guestIndexRes->getHeader('Location'), '/admin/login'),
    "Guest GET /admin/banners redirects to /admin/login (status 302)"
);

// 2. Guest GET /admin/banners/create -> 302 Redirect to /admin/login
$guestCreateReq = makeTestRequest('GET', '/admin/banners/create');
$guestCreateRes = $router->dispatch($guestCreateReq);
assertCondition(
    $guestCreateRes->getStatusCode() === 302 && str_contains((string) $guestCreateRes->getHeader('Location'), '/admin/login'),
    "Guest GET /admin/banners/create redirects to /admin/login (status 302)"
);

// 3. Guest POST /admin/banners -> 302 Redirect to /admin/login
$guestPostReq = makeTestRequest('POST', '/admin/banners', ['title' => 'Malicious Hack']);
$guestPostRes = $router->dispatch($guestPostReq);
assertCondition(
    $guestPostRes->getStatusCode() === 302 && str_contains((string) $guestPostRes->getHeader('Location'), '/admin/login'),
    "Guest POST /admin/banners redirects to /admin/login (status 302)"
);

// Authenticate Admin Session
Session::set('admin_logged_in', true);
Session::set('admin_id', 1);
Session::set('admin_role', 'admin');
Session::set('admin_name', 'System Admin');

// 4. Admin POST without valid CSRF -> 419 Page Expired
$noCsrfReq = makeTestRequest('POST', '/admin/banners', ['title' => 'Missing CSRF']);
$noCsrfRes = $router->dispatch($noCsrfReq);
assertCondition($noCsrfRes->getStatusCode() === 419, "Authenticated admin POST without CSRF token is rejected with 419 Page Expired");

// 5. Admin POST /admin/banners/1/delete without CSRF -> 419
$noCsrfDelReq = makeTestRequest('POST', '/admin/banners/1/delete');
$noCsrfDelRes = $router->dispatch($noCsrfDelReq);
assertCondition($noCsrfDelRes->getStatusCode() === 419, "Authenticated admin POST delete without CSRF token is rejected with 419");

// =========================================================================
// SECTION 5: Authenticated Admin Controller Workflows
// =========================================================================
echo "\n--- Section 5: Authenticated Admin Controller Workflows ---\n";

$csrfToken = Csrf::token();

// 1. GET /admin/banners Dashboard
$adminIndexReq = makeTestRequest('GET', '/admin/banners');
$adminIndexRes = $router->dispatch($adminIndexReq);
assertCondition($adminIndexRes->getStatusCode() === 200, "Authenticated GET /admin/banners returns 200 OK");
$adminIndexHtml = (string) $adminIndexRes->getContent();
assertCondition(str_contains($adminIndexHtml, 'Banner Management'), "Admin index view contains 'Banner Management' header");
assertCondition(str_contains($adminIndexHtml, 'Create Banner'), "Admin index view contains 'Create Banner' button");

// 2. GET /admin/banners/create
$adminCreateReq = makeTestRequest('GET', '/admin/banners/create');
$adminCreateRes = $router->dispatch($adminCreateReq);
assertCondition($adminCreateRes->getStatusCode() === 200, "Authenticated GET /admin/banners/create returns 200 OK");
$adminCreateHtml = (string) $adminCreateRes->getContent();
assertCondition(str_contains($adminCreateHtml, 'Create New Banner'), "Create banner view renders correct form heading");
assertCondition(str_contains($adminCreateHtml, 'desktop_image') && str_contains($adminCreateHtml, 'mobile_image'), "Create form contains desktop and mobile image fields");

// 3. POST /admin/banners Create Action
$createBannerReq = makeTestRequest('POST', '/admin/banners', [
    '_csrf_token' => $csrfToken,
    'title' => 'Enterprise Server Rigs 2026',
    'subtitle' => 'Rackmount multi-core processing architecture',
    'desktop_image' => '/assets/images/banners/server_desk.webp',
    'mobile_image' => '/assets/images/banners/server_mob.webp',
    'cta_text' => 'Reserve Rack',
    'cta_link' => '/products',
    'position' => 'homepage',
    'status' => 'active',
    'sort_order' => '1',
]);
$createBannerRes = $router->dispatch($createBannerReq);
assertCondition($createBannerRes->getStatusCode() === 302, "POST /admin/banners redirects to /admin/banners on success (status 302)");

// Verify in DB
$createdRow = $db->query("SELECT * FROM `banners` WHERE `title` = 'Enterprise Server Rigs 2026'")->fetch(PDO::FETCH_ASSOC);
assertCondition(!empty($createdRow), "Newly submitted banner exists in database");
$testBannerId = (int) $createdRow['id'];

// 4. GET /admin/banners/{id}/edit
$adminEditReq = makeTestRequest('GET', "/admin/banners/{$testBannerId}/edit");
$adminEditRes = $router->dispatch($adminEditReq);
assertCondition($adminEditRes->getStatusCode() === 200, "GET /admin/banners/{$testBannerId}/edit returns 200 OK");
$adminEditHtml = (string) $adminEditRes->getContent();
assertCondition(str_contains($adminEditHtml, 'Enterprise Server Rigs 2026'), "Edit form populates existing banner title");

// 5. POST /admin/banners/{id} Update Action
$updateBannerReq = makeTestRequest('POST', "/admin/banners/{$testBannerId}", [
    '_csrf_token' => $csrfToken,
    'title' => 'Enterprise Server Rigs M4 Ultra',
    'subtitle' => 'Upgraded 128-core workstation nodes',
    'desktop_image' => '/assets/images/banners/server_desk_v2.webp',
    'mobile_image' => '/assets/images/banners/server_mob_v2.webp',
    'cta_text' => 'Deploy Now',
    'cta_link' => '/products/server',
    'position' => 'homepage',
    'status' => 'active',
    'sort_order' => '5',
]);
$updateBannerRes = $router->dispatch($updateBannerReq);
assertCondition($updateBannerRes->getStatusCode() === 302, "POST /admin/banners/{$testBannerId} updates and redirects (status 302)");

$updatedRow = $bannerRepo->findById($testBannerId);
assertCondition($updatedRow['title'] === 'Enterprise Server Rigs M4 Ultra', "Banner title updated via controller");
assertCondition($updatedRow['desktop_image'] === '/assets/images/banners/server_desk_v2.webp', "Desktop image updated via controller");

// 6. POST /admin/banners/{id}/toggle-status
$toggleBannerReq = makeTestRequest('POST', "/admin/banners/{$testBannerId}/toggle-status", [
    '_csrf_token' => $csrfToken,
]);
$toggleBannerRes = $router->dispatch($toggleBannerReq);
assertCondition($toggleBannerRes->getStatusCode() === 302, "POST /admin/banners/{$testBannerId}/toggle-status redirects (status 302)");
$toggledRow = $bannerRepo->findById($testBannerId);
assertCondition($toggledRow['status'] === 'inactive', "Banner status toggled to 'inactive'");

// 7. POST /admin/banners/{id}/delete Action
$delBannerReq = makeTestRequest('POST', "/admin/banners/{$testBannerId}/delete", [
    '_csrf_token' => $csrfToken,
]);
$delBannerRes = $router->dispatch($delBannerReq);
assertCondition($delBannerRes->getStatusCode() === 302, "POST /admin/banners/{$testBannerId}/delete redirects (status 302)");
$postDelRow = $bannerRepo->findById($testBannerId);
assertCondition($postDelRow === null, "Test banner successfully deleted via admin controller");

// =========================================================================
// SECTION 6: Storefront Dynamic Banner Integration & Responsive Markup
// =========================================================================
echo "\n--- Section 6: Storefront Dynamic Banner Integration & Responsive Markup ---\n";

// Clear admin session to simulate pure storefront customer browsing
Session::remove('admin_logged_in');
Session::remove('admin_id');
Session::remove('admin_role');

$homeReq = makeTestRequest('GET', '/');
$homeRes = $router->dispatch($homeReq);
assertCondition($homeRes->getStatusCode() === 200, "Storefront GET / returns 200 OK");
$homeHtml = (string) $homeRes->getContent();

// Check for banner container & picture element
assertCondition(str_contains($homeHtml, 'banner-showcase-section') || str_contains($homeHtml, 'banner-slider-container'), "Storefront contains banner showcase container");
assertCondition(str_contains($homeHtml, '<picture') && str_contains($homeHtml, '<source media="(max-width: 768px)"'), "Storefront renders HTML5 <picture> element with responsive mobile media query (max-width: 768px)");
assertCondition(str_contains($homeHtml, 'bannerSlidesTrack'), "Storefront contains banner slides track with interactive navigation");

// =========================================================================
// SECTION 7: Commercial Constraints & 50 Active Products Cap
// =========================================================================
echo "\n--- Section 7: Commercial Constraints & Active Products Cap ---\n";

$publishedCount = (int) $db->query("SELECT COUNT(*) FROM `products` WHERE `status` = 'published'")->fetchColumn();
assertCondition($publishedCount <= 50, "Active published products count ({$publishedCount}) strictly enforces the <= 50 commercial constraint");

$totalProducts = (int) $db->query("SELECT COUNT(*) FROM `products`")->fetchColumn();
assertCondition($totalProducts > 0, "Product catalog contains seeded inventory ({$totalProducts} total products)");

// =========================================================================
// Summary
// =========================================================================
echo "\n=======================================================\n";
echo "Banner Management Test Suite Completed:\n";
echo "Passed: {$testsPassed}\n";
echo "Failed: {$testsFailed}\n";
echo "=======================================================\n";

if ($testsFailed > 0) {
    exit(1);
}
exit(0);
