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
use App\Controllers\Admin\AdminReportController;

echo "=======================================================\n";
echo " Verifying Admin Store Analytics Page Rendering\n";
echo "=======================================================\n\n";

$controller = new AdminReportController();
$req = new Request([], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/admin/analytics']);
$res = $controller->analytics($req);

$status = $res->getStatusCode();
$body = (string) $res->getContent();

function assertCheck($cond, $msg) {
    if ($cond) {
        echo " [PASS] $msg\n";
    } else {
        echo " [FAIL] $msg\n";
        exit(1);
    }
}

assertCheck($status === 200, "Analytics returns HTTP 200 OK (Content Length: " . strlen($body) . " bytes)");
assertCheck(strpos($body, 'Store Analytics &amp; Insights') !== false, "Header Title: Store Analytics &amp; Insights");
assertCheck(strpos($body, 'Live Production Telemetry') !== false, "Badge: Live Production Telemetry");
assertCheck(strpos($body, 'Export Revenue CSV') !== false, "Action: Export Revenue CSV button");
assertCheck(strpos($body, 'Dashboard') !== false, "Action: Dashboard button");
assertCheck(strpos($body, 'Timeframe:') !== false, "Filter: Timeframe bar");
assertCheck(strpos($body, 'Live Store Performance') !== false, "Sync Bar: Live Store Performance");
assertCheck(strpos($body, 'Live DB Sync') !== false, "Sync Badge: Live DB Sync");
assertCheck(strpos($body, 'Total Net Revenue') !== false, "KPI 1: Total Net Revenue");
assertCheck(strpos($body, 'Total Orders') !== false, "KPI 2: Total Orders");
assertCheck(strpos($body, 'Avg. Order Value (AOV)') !== false, "KPI 3: Avg. Order Value (AOV)");
assertCheck(strpos($body, 'Units Dispatched') !== false, "KPI 4: Units Dispatched");
assertCheck(strpos($body, 'Revenue &amp; Orders Trend') !== false, "Section: Revenue &amp; Orders Trend");
assertCheck(strpos($body, 'revenueTrendCanvas') !== false, "Chart Canvas: #revenueTrendCanvas");
assertCheck(strpos($body, 'Revenue by Payment Method') !== false, "Section: Revenue by Payment Method");
assertCheck(strpos($body, 'Orders by Delivery Zone') !== false, "Section: Orders by Delivery Zone");
assertCheck(strpos($body, 'Top Performer Category Leaderboard') !== false, "Section: Top Performer Category Leaderboard");
assertCheck(strpos($body, 'analyticsTableContainer') !== false, "Table Container: #analyticsTableContainer");
assertCheck(strpos($body, 'attachDragScroll') !== false, "JS: Touch & drag scroll enabled");

echo "\n=======================================================\n";
echo " All Analytics Page Validations PASSED!\n";
echo "=======================================================\n";
