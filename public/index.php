<?php

declare(strict_types=1);

/**
 * Premium Tech E-Commerce Platform
 * Master Entry Point (public/index.php)
 */

define('APP_START', microtime(true));
define('ROOT_PATH', dirname(__DIR__));

// Register PSR-4 Autoloader with fast file resolution
spl_autoload_register(function (string $class) {
    $prefix = 'App\\';
    $baseDir = ROOT_PATH . '/app/';

    $len = 4; // strlen('App\\')
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (is_file($file)) {
        require $file;
    }
});

// Load helpers
require_once ROOT_PATH . '/app/Helpers/Env.php';
require_once ROOT_PATH . '/app/Helpers/Config.php';
require_once ROOT_PATH . '/app/Helpers/functions.php';

// Load environment configuration
\App\Helpers\Env::load(ROOT_PATH . '/.env');

// Configure PHP environment
$debug = (bool) config('app.debug', false);
if ($debug) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
    ini_set('display_startup_errors', '0');
    ini_set('log_errors', '1');
    ini_set('error_log', ROOT_PATH . '/storage/logs/app.log');
}

date_default_timezone_set(config('app.timezone', 'Asia/Dhaka'));

// High-speed compression buffer fallback for hosting environments without Apache mod_deflate
if (!ob_get_level()) {
    if (extension_loaded('zlib') && !ini_get('zlib.output_compression') && !headers_sent()) {
        @ob_start('ob_gzhandler');
    } else {
        @ob_start();
    }
}

// Launch Application
$app = new \App\Core\App();
$app->run();
