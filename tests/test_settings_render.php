<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$_SESSION['admin_id'] = 1;
$_SESSION['admin_role'] = 'superadmin';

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

use App\Core\Request;
use App\Controllers\Admin\AdminSettingController;

echo "=======================================================\n";
echo " Verifying Admin Settings Page Rendering (All Tabs)\n";
echo "=======================================================\n\n";

$controller = new AdminSettingController();
$tabs = ['general', 'commerce', 'payment', 'shipping', 'social'];

function assertCheck($cond, $msg) {
    if ($cond) {
        echo " [PASS] $msg\n";
    } else {
        echo " [FAIL] $msg\n";
        exit(1);
    }
}

foreach ($tabs as $tab) {
    $req = new Request(['tab' => $tab], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/admin/settings?tab=' . $tab]);
    $res = $controller->index($req);

    $status = $res->getStatusCode();
    $body = (string) $res->getContent();

    assertCheck($status === 200, "Tab '{$tab}' returns HTTP 200 OK (Length: " . strlen($body) . " bytes)");
    assertCheck(strpos($body, 'System Settings') !== false, "Tab '{$tab}' has Title 'System Settings'");
    assertCheck(strpos($body, 'settingsTabNav') !== false, "Tab '{$tab}' has '#settingsTabNav'");
    assertCheck(strpos($body, 'Save ') !== false, "Tab '{$tab}' has Save button");
}

// Check specific elements in individual tabs
// General
$reqGeneral = new Request(['tab' => 'general'], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/admin/settings?tab=general']);
$bodyGeneral = (string) $controller->index($reqGeneral)->getContent();
assertCheck(strpos($bodyGeneral, 'Store Identity &amp; Branding') !== false, "General: Store Identity & Branding header");
assertCheck(strpos($bodyGeneral, 'store_name') !== false, "General: store_name field");

// Commerce
$reqCommerce = new Request(['tab' => 'commerce'], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/admin/settings?tab=commerce']);
$bodyCommerce = (string) $controller->index($reqCommerce)->getContent();
assertCheck(strpos($bodyCommerce, 'Commerce &amp; Catalog Policies') !== false, "Commerce: Policies header");

// Payment
$reqPayment = new Request(['tab' => 'payment'], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/admin/settings?tab=payment']);
$bodyPayment = (string) $controller->index($reqPayment)->getContent();
assertCheck(strpos($bodyPayment, 'ZiniPay Merchant Credentials') !== false, "Payment: Credentials header");
assertCheck(strpos($bodyPayment, 'copyWebhookUrl') !== false, "Payment: Copy webhook JS");

// Shipping
$reqShipping = new Request(['tab' => 'shipping'], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/admin/settings?tab=shipping']);
$bodyShipping = (string) $controller->index($reqShipping)->getContent();
assertCheck(strpos($bodyShipping, 'Shipping &amp; Delivery Logistics') !== false, "Shipping: Logistics header");

// Social
$reqSocial = new Request(['tab' => 'social'], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/admin/settings?tab=social']);
$bodySocial = (string) $controller->index($reqSocial)->getContent();
assertCheck(strpos($bodySocial, 'Social Media &amp; Footer Links') !== false, "Social: Links header");
assertCheck(strpos($bodySocial, 'admin-social-2col-grid') !== false, "Social: 2-column grid");

echo "\n=======================================================\n";
echo " All Settings Page Validations PASSED!\n";
echo "=======================================================\n";

