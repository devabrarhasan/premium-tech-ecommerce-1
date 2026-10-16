<?php

declare(strict_types=1);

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

\App\Helpers\Env::load(ROOT_PATH . '/.env');

use App\Core\Request;
use App\Core\Session;
use App\Controllers\Admin\AdminEmailLogController;

Session::start();
Session::set('admin_id', 1);
Session::set('admin_name', 'System Administrator');

$controller = new AdminEmailLogController();
$req = Request::capture();

echo "=======================================================\n";
echo " Verifying SMTP & Email Engine Page Configuration\n";
echo "=======================================================\n\n";

// 1. Index Page Render
$res = $controller->index($req);
$content = (string) $res->getContent();

assert($res->getStatusCode() === 200, "Index status code is 200");
echo " [PASS] Index returns HTTP 200 OK (Content Length: " . strlen($content) . " bytes)\n";

$checks = [
    'SMTP &amp; Email Engine Configuration' => 'Page Title: SMTP & Email Engine Configuration',
    'SMTP Server Credentials' => 'Section 1: SMTP Server Credentials Card',
    'Live SMTP Test Dispatcher' => 'Section 1.2: Live SMTP Test Dispatcher Card',
    'Mail Server Configuration' => 'Section 1.3: Mail Server Diagnostic Card',
    'Email Templates Suite (16 Official Templates)' => 'Section 2: Email Templates Suite (16 Templates)',
    '16 / 16 Active &amp; Ready' => '16/16 Active & Ready Badge',
    'Recent Email Dispatch Logs' => 'Section 3: Recent Email Dispatch Logs Table',
    'Save Active State' => 'Button: Save Active State',
    'Send Test Email Now' => 'Button: Send Test Email Now',
];

foreach ($checks as $needle => $label) {
    if (str_contains($content, $needle)) {
        echo " [PASS] {$label}\n";
    } else {
        echo " [FAIL] Missing: {$label}\n";
        exit(1);
    }
}

// 2. Template Preview Render Checks
echo "\n--- Verifying Template Live Previews ---\n";
for ($id = 1; $id <= 16; $id++) {
    $previewReq = new Request(['id' => $id], []);
    $previewRes = $controller->previewTemplate($previewReq);
    assert($previewRes->getStatusCode() === 200, "Preview ID {$id} returns 200");
    $previewHtml = (string) $previewRes->getContent();
    assert(strlen($previewHtml) > 500, "Preview ID {$id} has valid HTML body");
    echo " [PASS] Template #{$id} renders live HTML (Length: " . strlen($previewHtml) . " bytes)\n";
}

echo "\n=======================================================\n";
echo " All SMTP & Email Engine Validations PASSED!\n";
echo "=======================================================\n";
