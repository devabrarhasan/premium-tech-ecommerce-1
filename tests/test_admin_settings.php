<?php

declare(strict_types=1);

/**
 * Test Suite: Admin Settings System (Step 44)
 * Phase 15 — Admin Settings (PRD Section 101, 151 & Worklog Step 44)
 * 
 * Verifies:
 * 1. Security & Authentication: /admin/settings requires authenticated admin session
 * 2. SettingRepository: single key get/set, group query, bulk update within transaction
 * 3. SettingService: 7 core groups (General, Commerce, Payment, Shipping, Email, Social, SEO)
 * 4. Global setting() helper functionality and default fallbacks
 * 5. Functional Integration: Shipping rate changes immediately affect OrderRepository::calculateShipping
 * 6. Functional Integration: WhatsApp number/concierge settings immediately affect WhatsAppService
 * 7. Functional Integration: SEO settings immediately affect SeoService site title and meta
 * 8. Commercial Policy: product_limit is strictly enforced (cannot exceed 50 products cap)
 * 9. AdminSettingController: GET returns 200 OK across all 7 tabs; POST updates group settings
 * 10. Admin layout navigation active highlighting for /admin/settings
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

use App\Controllers\Admin\AdminSettingController;
use App\Core\Database;
use App\Core\Request;
use App\Core\Router;
use App\Core\Session;
use App\Repositories\OrderRepository;
use App\Repositories\SettingRepository;
use App\Services\Admin\SettingService;
use App\Services\SEO\SeoService;
use App\Services\WhatsApp\WhatsAppService;

echo "======================================================\n";
echo " RUNNING TEST SUITE: ADMIN SETTINGS SYSTEM (STEP 44)  \n";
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

// Helper to authenticate admin
function loginAsAdmin(): void
{
    Session::start();
    $db = Database::getConnection();
    $admin = $db->query("SELECT * FROM `admins` WHERE `status` = 'active' LIMIT 1")->fetch(PDO::FETCH_ASSOC);
    if (!$admin) {
        $db->exec("INSERT INTO `admins` (`name`, `email`, `password`, `role`, `status`) VALUES ('Test Admin', 'admin@techstore.com', 'hashed', 'superadmin', 'active')");
        $admin = $db->query("SELECT * FROM `admins` WHERE `email` = 'admin@techstore.com' LIMIT 1")->fetch(PDO::FETCH_ASSOC);
    }
    Session::set('admin_id', (int) $admin['id']);
    Session::set('admin_role', $admin['role'] ?? 'superadmin');
}

// 1. Security & Authentication
it('enforces admin authentication on /admin/settings GET and POST endpoints', function () {
    $router = new Router();
    require ROOT_PATH . '/routes/web.php';

    Session::destroy();

    // GET guest request
    $reqGet = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/admin/settings']);
    $resGet = $router->dispatch($reqGet);
    if (!$resGet->isRedirect() || !str_contains((string) $resGet->getHeader('Location'), '/admin/login')) {
        throw new Exception("GET /admin/settings must redirect unauthenticated users to /admin/login.");
    }

    // POST guest request
    $reqPost = new Request([], ['group' => 'general'], [], ['REQUEST_METHOD' => 'POST', 'REQUEST_URI' => '/admin/settings']);
    $resPost = $router->dispatch($reqPost);
    if (!$resPost->isRedirect() || !str_contains((string) $resPost->getHeader('Location'), '/admin/login')) {
        throw new Exception("POST /admin/settings must redirect unauthenticated users to /admin/login.");
    }
});

// 2. SettingRepository CRUD
it('manages single key upsert, group retrieval, and bulk updates via SettingRepository', function () {
    loginAsAdmin();
    $repo = new SettingRepository();

    // Test upsert single key
    $repo->set('test_key_sample', 'test_sample_val_123', 'general');
    $val = $repo->get('test_key_sample');
    if ($val !== 'test_sample_val_123') {
        throw new Exception("Expected 'test_sample_val_123', got '{$val}'.");
    }

    // Test bulk update group
    $repo->updateGroup('general', [
        'test_bulk_1' => 'val_1',
        'test_bulk_2' => 'val_2',
    ]);
    if ($repo->get('test_bulk_1') !== 'val_1' || $repo->get('test_bulk_2') !== 'val_2') {
        throw new Exception("Bulk update failed to store values.");
    }

    // Clean up test keys
    Database::getConnection()->exec("DELETE FROM `settings` WHERE `key` IN ('test_key_sample', 'test_bulk_1', 'test_bulk_2')");
});

// 3. SettingService Domain Groups & Defaults
it('provides all 7 domain groups with complete fallback defaults in SettingService', function () {
    loginAsAdmin();
    $service = SettingService::getInstance();
    $grouped = $service->getAllGrouped();

    $expectedGroups = ['general', 'commerce', 'payment', 'shipping', 'email', 'social', 'seo'];
    foreach ($expectedGroups as $grp) {
        if (!isset($grouped[$grp])) {
            throw new Exception("SettingService missing group '{$grp}'.");
        }
        if (empty($grouped[$grp])) {
            throw new Exception("Group '{$grp}' contains no settings.");
        }
    }

    // Check key fields
    if (!isset($grouped['general']['store_name'], $grouped['commerce']['currency_code'], $grouped['shipping']['delivery_inside_dhaka'])) {
        throw new Exception("Grouped settings missing expected standard keys.");
    }
});

// 4. Global setting() Helper
it('correctly retrieves settings with defaults using global setting() helper', function () {
    loginAsAdmin();

    $storeName = setting('store_name');
    if (empty($storeName)) {
        throw new Exception("setting('store_name') returned empty.");
    }

    $fallback = setting('non_existing_system_key_xyz', 'my_default_val');
    if ($fallback !== 'my_default_val') {
        throw new Exception("Default fallback failed, got '{$fallback}'.");
    }

    $instance = setting();
    if (!($instance instanceof SettingService)) {
        throw new Exception("setting() without args must return SettingService instance.");
    }
});

// 5. Functional Integration: Shipping Rate Setting
it('dynamically reflects updated shipping settings in OrderRepository::calculateShipping', function () {
    loginAsAdmin();
    $service = SettingService::getInstance();
    $orderRepo = new OrderRepository();

    // Original rates
    $origInside = setting('delivery_inside_dhaka', '60');
    $origOutside = setting('delivery_outside_dhaka', '120');
    $origFree = setting('free_shipping_threshold', '50000');

    // Update shipping rates to custom values
    $service->saveGroup('shipping', [
        'delivery_inside_dhaka' => '75.00',
        'delivery_outside_dhaka' => '150.00',
        'free_shipping_threshold' => '25000.00',
    ]);

    // Test Inside Dhaka
    $feeInside = $orderRepo->calculateShipping(1000.00, 'Dhaka');
    if (abs($feeInside - 75.00) > 0.01) {
        throw new Exception("Inside Dhaka fee expected 75.00, got {$feeInside}.");
    }

    // Test Outside Dhaka
    $feeOutside = $orderRepo->calculateShipping(1000.00, 'Chittagong');
    if (abs($feeOutside - 150.00) > 0.01) {
        throw new Exception("Outside Dhaka fee expected 150.00, got {$feeOutside}.");
    }

    // Test Free Shipping Threshold
    $feeFree = $orderRepo->calculateShipping(26000.00, 'Rajshahi');
    if ($feeFree !== 0.00) {
        throw new Exception("Free shipping threshold expected 0.00, got {$feeFree}.");
    }

    // Restore original
    $service->saveGroup('shipping', [
        'delivery_inside_dhaka' => (string) $origInside,
        'delivery_outside_dhaka' => (string) $origOutside,
        'free_shipping_threshold' => (string) $origFree,
    ]);
});

// 6. Functional Integration: WhatsApp Settings
it('dynamically reflects updated WhatsApp settings in WhatsAppService', function () {
    loginAsAdmin();
    $service = SettingService::getInstance();
    $waService = new WhatsAppService();

    $origNumber = setting('whatsapp_number', '+880 1700-000000');

    // Update WhatsApp number
    $service->saveGroup('social', [
        'whatsapp_number' => '+880 1999-888777',
        'whatsapp_enabled' => '1',
    ]);

    $currentNumber = $waService->getSetting('whatsapp_number');
    if ($currentNumber !== '+880 1999-888777') {
        throw new Exception("WhatsAppService failed to reflect updated number, got '{$currentNumber}'.");
    }

    // Restore
    $service->saveGroup('social', [
        'whatsapp_number' => (string) $origNumber,
        'whatsapp_enabled' => '1',
    ]);
});

// 7. Functional Integration: SEO Settings
it('dynamically reflects updated SEO settings in SeoService', function () {
    loginAsAdmin();
    $service = SettingService::getInstance();
    $seoService = new SeoService();

    $origTitle = setting('site_title', 'TechStore');

    // Update Site Title
    $service->saveGroup('seo', [
        'site_title' => 'Flagship Gadgets BD',
        'meta_description' => 'Test Meta Description for Flagship Store',
    ]);

    $currentTitle = $seoService->getSiteTitle();
    if (!str_contains($currentTitle, 'Flagship Gadgets BD')) {
        throw new Exception("SeoService failed to reflect updated site title, got '{$currentTitle}'.");
    }

    // Restore
    $service->saveGroup('seo', [
        'site_title' => (string) $origTitle,
        'meta_description' => 'Premium high-performance technology store delivering genuine gadgets.',
    ]);
});

// 8. Commercial Policy: Product Limit Cap
it('strictly enforces the commercial product limit of 50 in Commerce settings ($299 Package rule)', function () {
    loginAsAdmin();
    $service = SettingService::getInstance();

    // Attempt to set product_limit to 100
    $service->saveGroup('commerce', [
        'currency_code' => 'BDT',
        'currency_symbol' => '৳',
        'product_limit' => '100', // Invalid, must be capped at 50
    ]);

    $savedLimit = (int) setting('product_limit');
    if ($savedLimit !== 50) {
        throw new Exception("Commercial limit was allowed to exceed 50 (got {$savedLimit}).");
    }
});

// 9. Controller & View Dispatching
it('dispatches AdminSettingController views with 200 OK across all 7 tabs', function () {
    loginAsAdmin();
    $controller = new AdminSettingController();

    $tabs = ['general', 'commerce', 'payment', 'shipping', 'email', 'social', 'seo'];
    foreach ($tabs as $tab) {
        $req = new Request(['tab' => $tab], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/admin/settings?tab=' . $tab]);
        $res = $controller->index($req);

        if ($res->getStatusCode() !== 200) {
            throw new Exception("Tab '{$tab}' returned status {$res->getStatusCode()}, expected 200.");
        }

        $content = $res->getContent();
        if (!str_contains($content, 'System Settings')) {
            throw new Exception("Tab '{$tab}' view missing 'System Settings' header.");
        }
        if (!str_contains($content, 'name="group" value="' . $tab . '"')) {
            throw new Exception("Tab '{$tab}' view missing active group hidden input.");
        }
    }

    // Test POST update
    $postReq = new Request([], [
        'group' => 'general',
        'store_name' => 'TechStore Pro',
        'store_email' => 'support@techstore.com',
    ], [], ['REQUEST_METHOD' => 'POST', 'REQUEST_URI' => '/admin/settings']);

    $postRes = $controller->update($postReq);
    if (!$postRes->isRedirect()) {
        throw new Exception("POST update must redirect back to settings.");
    }
    if (setting('store_name') !== 'TechStore Pro') {
        throw new Exception("POST update failed to store updated store_name.");
    }

    // Revert store_name
    SettingService::getInstance()->saveGroup('general', ['store_name' => 'TechStore', 'store_email' => 'info@techstore.com']);
});

// 10. Admin Navigation Active Highlighting
it('properly highlights Settings item in admin layout sidebar', function () {
    loginAsAdmin();

    $adminLayout = file_get_contents(ROOT_PATH . '/resources/views/layouts/admin.php');
    if (!str_contains($adminLayout, "str_starts_with(\$currentUri, '/admin/settings') ? 'active' : ''")) {
        throw new Exception("Layout admin.php does not highlight /admin/settings.");
    }
});

echo "\n======================================================\n";
echo " TEST RESULTS: {$testsPassed} / {$totalTests} PASSED\n";
echo "======================================================\n\n";

if ($testsPassed !== $totalTests) {
    exit(1);
}
exit(0);
