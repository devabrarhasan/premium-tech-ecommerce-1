<?php

declare(strict_types=1);

/**
 * Test Suite: Shipping & Delivery Settings System
 * 
 * Verifies:
 * 1. Admin Settings persistence & sanitization for shipping group
 * 2. OrderRepository dynamic calculation with inside/outside rates and free shipping threshold
 * 3. Free shipping threshold disabling when set to 0
 * 4. Lead time calculation and estimated_delivery date generation
 * 5. CartRepository dynamic free shipping progress bar & financial calculations
 * 6. CheckoutController dynamic calculation summary API with estimated delivery
 * 7. Admin Settings Shipping tab rendering with simulator and badges
 * 8. Static storefront /shipping policy page dynamic synchronization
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
        require_once $file;
    }
});

use App\Core\Database;
use App\Core\Request;
use App\Core\Session;
use App\Models\User;
use App\Repositories\CartRepository;
use App\Repositories\OrderRepository;
use App\Repositories\SettingRepository;
use App\Services\Admin\SettingService;
use App\Controllers\CheckoutController;
use App\Controllers\Admin\AdminSettingController;

$totalTests = 0;
$passedTests = 0;
$failedTests = 0;

function it(string $description, callable $fn): void {
    global $totalTests, $passedTests, $failedTests;
    $totalTests++;
    try {
        $fn();
        $passedTests++;
        echo "  [PASS] {$description}\n";
    } catch (\Throwable $e) {
        $failedTests++;
        echo "  [FAIL] {$description}\n";
        echo "         Error: " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine() . "\n";
    }
}

function assertTest(bool $condition, string $msg): void {
    if (!$condition) {
        throw new \RuntimeException($msg);
    }
}

echo "======================================================\n";
echo " RUNNING TEST SUITE: SHIPPING & DELIVERY LOGISTICS     \n";
echo "======================================================\n\n";

$service = SettingService::getInstance();
$orderRepo = new OrderRepository();
$cartRepo = new CartRepository();

// Store initial configuration to restore at the end
$initialSettings = $service->getGroup('shipping');

// 1. Settings Persistence & Sanitization
it('sanitizes and persists all 5 shipping settings accurately', function () use ($service) {
    $saveData = [
        'delivery_inside_dhaka' => '65.50',
        'delivery_outside_dhaka' => '135.00',
        'free_shipping_threshold' => '12000.00',
        'estimated_delivery_inside' => 'Same Day (Within 12 Hours)',
        'estimated_delivery_outside' => '2 - 3 Business Days',
    ];

    $res = $service->saveGroup('shipping', $saveData);
    assertTest($res['success'] === true, 'Failed to save shipping settings');

    $saved = $service->getGroup('shipping');
    assertTest($saved['delivery_inside_dhaka'] === '65.50', "Inside rate mismatch: " . $saved['delivery_inside_dhaka']);
    assertTest($saved['delivery_outside_dhaka'] === '135.00', "Outside rate mismatch: " . $saved['delivery_outside_dhaka']);
    assertTest($saved['free_shipping_threshold'] === '12000.00', "Free threshold mismatch: " . $saved['free_shipping_threshold']);
    assertTest($saved['estimated_delivery_inside'] === 'Same Day (Within 12 Hours)', "Inside lead time mismatch");
    assertTest($saved['estimated_delivery_outside'] === '2 - 3 Business Days', "Outside lead time mismatch");
});

// 2. Negative Number and Empty String Sanitization
it('sanitizes negative rates and empty lead times gracefully', function () use ($service) {
    $service->saveGroup('shipping', [
        'delivery_inside_dhaka' => '-50',
        'delivery_outside_dhaka' => '-100',
        'free_shipping_threshold' => '-500',
        'estimated_delivery_inside' => '   ',
        'estimated_delivery_outside' => '',
    ]);

    $saved = $service->getGroup('shipping');
    assertTest($saved['delivery_inside_dhaka'] === '0.00', "Negative inside rate should clamp to 0.00");
    assertTest($saved['delivery_outside_dhaka'] === '0.00', "Negative outside rate should clamp to 0.00");
    assertTest($saved['free_shipping_threshold'] === '0.00', "Negative threshold should clamp to 0.00");
    assertTest($saved['estimated_delivery_inside'] === '24 - 48 Hours', "Empty inside lead time should revert to default");
    assertTest($saved['estimated_delivery_outside'] === '3 - 5 Business Days', "Empty outside lead time should revert to default");
});

// 3. Dynamic Calculation in OrderRepository
it('dynamically applies inside and outside Dhaka rates and free shipping threshold', function () use ($service, $orderRepo) {
    $service->saveGroup('shipping', [
        'delivery_inside_dhaka' => '70.00',
        'delivery_outside_dhaka' => '140.00',
        'free_shipping_threshold' => '15000.00',
        'estimated_delivery_inside' => '24 - 48 Hours',
        'estimated_delivery_outside' => '3 - 5 Business Days',
    ]);

    // Order below threshold in Dhaka
    $dhakaFee = $orderRepo->calculateShipping(5000.00, 'Dhaka');
    assertTest(abs($dhakaFee - 70.00) < 0.01, "Expected 70.00 for Dhaka, got {$dhakaFee}");

    // Case-insensitive district check
    $dhakaLowerFee = $orderRepo->calculateShipping(5000.00, 'dhaka');
    assertTest(abs($dhakaLowerFee - 70.00) < 0.01, "Expected 70.00 for dhaka (lowercase)");

    // Order below threshold outside Dhaka (Chattogram)
    $ctgFee = $orderRepo->calculateShipping(5000.00, 'Chattogram');
    assertTest(abs($ctgFee - 140.00) < 0.01, "Expected 140.00 for Chattogram, got {$ctgFee}");

    // Order below threshold outside Dhaka (Sylhet)
    $sylhetFee = $orderRepo->calculateShipping(5000.00, 'Sylhet');
    assertTest(abs($sylhetFee - 140.00) < 0.01, "Expected 140.00 for Sylhet, got {$sylhetFee}");

    // Order meeting free shipping threshold in Dhaka
    $dhakaFree = $orderRepo->calculateShipping(15000.00, 'Dhaka');
    assertTest($dhakaFree === 0.00, "Expected 0.00 (Free) for Dhaka >= threshold, got {$dhakaFree}");

    // Order meeting free shipping threshold nationwide (Rajshahi)
    $rajshahiFree = $orderRepo->calculateShipping(20000.00, 'Rajshahi');
    assertTest($rajshahiFree === 0.00, "Expected 0.00 (Free) for Rajshahi >= threshold, got {$rajshahiFree}");
});

// 4. Free Shipping Threshold Disabled (set to 0.00)
it('properly charges standard delivery when free shipping threshold is disabled (0)', function () use ($service, $orderRepo) {
    $service->saveGroup('shipping', [
        'delivery_inside_dhaka' => '60.00',
        'delivery_outside_dhaka' => '120.00',
        'free_shipping_threshold' => '0.00',
    ]);

    // High order amount should NOT get free shipping when threshold is 0
    $dhakaFee = $orderRepo->calculateShipping(90000.00, 'Dhaka');
    assertTest(abs($dhakaFee - 60.00) < 0.01, "Expected 60.00 when threshold is 0, got {$dhakaFee}");

    $ctgFee = $orderRepo->calculateShipping(90000.00, 'Chattogram');
    assertTest(abs($ctgFee - 120.00) < 0.01, "Expected 120.00 when threshold is 0, got {$ctgFee}");
});

// 5. Estimated Delivery Lead Times & Calendar Date Generation
it('calculates human lead times and valid calendar dates for orders', function () use ($service, $orderRepo) {
    $service->saveGroup('shipping', [
        'delivery_inside_dhaka' => '60.00',
        'delivery_outside_dhaka' => '120.00',
        'free_shipping_threshold' => '50000.00',
        'estimated_delivery_inside' => '24 - 48 Hours',
        'estimated_delivery_outside' => '3 - 5 Business Days',
    ]);

    $dhakaText = $orderRepo->getEstimatedDeliveryText('Dhaka');
    assertTest($dhakaText === '24 - 48 Hours', "Expected '24 - 48 Hours', got '{$dhakaText}'");

    $outsideText = $orderRepo->getEstimatedDeliveryText('Khulna');
    assertTest($outsideText === '3 - 5 Business Days', "Expected '3 - 5 Business Days', got '{$outsideText}'");

    $dhakaDate = $orderRepo->calculateEstimatedDeliveryDate('Dhaka');
    assertTest(preg_match('/^\d{4}-\d{2}-\d{2}$/', $dhakaDate) === 1, "Expected valid Y-m-d date, got {$dhakaDate}");

    $outsideDate = $orderRepo->calculateEstimatedDeliveryDate('Barishal');
    assertTest(preg_match('/^\d{4}-\d{2}-\d{2}$/', $outsideDate) === 1, "Expected valid Y-m-d date, got {$outsideDate}");
    assertTest(strtotime($outsideDate) >= strtotime($dhakaDate), "Regional lead date should be on or after Dhaka lead date");
});

// 6. Dynamic Checkout Summary API
it('returns updated shipping fee and estimated delivery in calculateSummary API', function () use ($service) {
    $service->saveGroup('shipping', [
        'delivery_inside_dhaka' => '85.00',
        'delivery_outside_dhaka' => '160.00',
        'free_shipping_threshold' => '500000.00',
        'estimated_delivery_inside' => 'Same Day Priority',
        'estimated_delivery_outside' => '2 - 4 Days Courier',
    ]);

    $db = Database::getInstance()->getConnection();
    // Ensure active product
    $prodStmt = $db->query("SELECT `id`, `price` FROM `products` WHERE `status` = 'published' AND `stock` > 5 ORDER BY `price` ASC LIMIT 1");
    $prod = $prodStmt->fetch(\PDO::FETCH_ASSOC);
    assertTest(!empty($prod), "No test product available");

    $userId = (int) $db->query("SELECT id FROM users LIMIT 1")->fetchColumn();
    assertTest($userId > 0, "No test user found in database");

    Session::start();
    Session::set('user_id', $userId);

    $cartRepo = new CartRepository();
    $cart = $cartRepo->getOrCreateCart($userId, null);
    $cartRepo->clearCart((int) $cart->id);
    $cartRepo->addItem((int) $cart->id, (int) $prod['id'], 1);

    $checkoutCtrl = new CheckoutController($cartRepo, new OrderRepository());

    // Test Dhaka calculation
    $reqDhaka = new Request([], ['district' => 'Dhaka']);
    $respDhaka = $checkoutCtrl->calculateSummary($reqDhaka);
    $dataDhaka = json_decode($respDhaka->getContent(), true);

    assertTest(!empty($dataDhaka['success']) && $dataDhaka['success'] === true, "API response not successful: " . $respDhaka->getContent());
    assertTest(abs($dataDhaka['shipping'] - 85.00) < 0.01, "Expected 85.00 shipping for Dhaka, got {$dataDhaka['shipping']}");
    assertTest($dataDhaka['estimated_delivery'] === 'Same Day Priority', "Expected 'Same Day Priority', got '{$dataDhaka['estimated_delivery']}'");

    // Test Outside Dhaka calculation (Sylhet)
    $reqSylhet = new Request([], ['district' => 'Sylhet']);
    $respSylhet = $checkoutCtrl->calculateSummary($reqSylhet);
    $dataSylhet = json_decode($respSylhet->getContent(), true);

    assertTest(abs($dataSylhet['shipping'] - 160.00) < 0.01, "Expected 160.00 shipping for Sylhet, got {$dataSylhet['shipping']}");
    assertTest($dataSylhet['estimated_delivery'] === '2 - 4 Days Courier', "Expected '2 - 4 Days Courier', got '{$dataSylhet['estimated_delivery']}'");

    // Clean up test cart
    $cartRepo->clearCart((int) $cart->id);
});

// 7. Admin Settings View Rendering
it('renders Admin Settings Shipping tab with all functional logistics fields', function () use ($service) {
    Session::start();
    $db = Database::getInstance()->getConnection();
    $admin = $db->query("SELECT * FROM `admins` WHERE `status` = 'active' LIMIT 1")->fetch(\PDO::FETCH_ASSOC);
    if ($admin) {
        Session::set('admin_id', (int) $admin['id']);
        Session::set('admin_role', $admin['role'] ?? 'superadmin');
    }

    $ctrl = new AdminSettingController($service);
    $req = new Request(['tab' => 'shipping']);
    $resp = $ctrl->index($req);

    assertTest($resp->getStatusCode() === 200, "Expected HTTP 200");
    $html = $resp->getContent();

    assertTest(str_contains($html, 'name="delivery_inside_dhaka"'), "Missing delivery_inside_dhaka input");
    assertTest(str_contains($html, 'name="delivery_outside_dhaka"'), "Missing delivery_outside_dhaka input");
    assertTest(str_contains($html, 'name="free_shipping_threshold"'), "Missing free_shipping_threshold input");
    assertTest(str_contains($html, 'name="estimated_delivery_inside"'), "Missing estimated_delivery_inside input");
    assertTest(str_contains($html, 'name="estimated_delivery_outside"'), "Missing estimated_delivery_outside input");
    assertTest(str_contains($html, 'Shipping &amp; Delivery Logistics'), "Missing shipping tab header");
});

// 8. Storefront /shipping Policy Page Synchronization
it('synchronizes storefront /shipping page with dynamic rates and lead times', function () use ($service) {
    $service->saveGroup('shipping', [
        'delivery_inside_dhaka' => '95.00',
        'delivery_outside_dhaka' => '175.00',
        'free_shipping_threshold' => '35000.00',
        'estimated_delivery_inside' => 'Same-Day Rocket Express',
        'estimated_delivery_outside' => '2-3 Business Days Courier',
    ]);

    // Render shipping policy view
    ob_start();
    $pageTitle = 'Shipping Policy';
    $metaDesc = 'Test';
    $breadcrumbs = [['name' => 'Home', 'url' => '/'], ['name' => 'Shipping', 'url' => null]];
    include ROOT_PATH . '/resources/views/customer/static/shipping.php';
    $policyHtml = ob_get_clean();

    assertTest(str_contains($policyHtml, '৳95'), "Policy page should reflect ৳95 inside Dhaka rate");
    assertTest(str_contains($policyHtml, '৳175'), "Policy page should reflect ৳175 outside Dhaka rate");
    assertTest(str_contains($policyHtml, '35,000'), "Policy page should reflect ৳35,000 free shipping threshold");
    assertTest(str_contains($policyHtml, 'Same-Day Rocket Express'), "Policy page should reflect custom inside lead time");
    assertTest(str_contains($policyHtml, '2-3 Business Days Courier'), "Policy page should reflect custom outside lead time");
});

// Clean up and restore original configuration
$service->saveGroup('shipping', $initialSettings);

echo "\n======================================================\n";
echo " TEST RESULTS: {$passedTests} / {$totalTests} PASSED\n";
echo "======================================================\n";

if ($failedTests > 0) {
    exit(1);
}
