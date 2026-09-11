<?php

declare(strict_types=1);

/**
 * Premium Tech E-Commerce Platform
 * Master Entry Point (public/index.php)
 */

define('APP_START', microtime(true));
define('ROOT_PATH', dirname(__DIR__));

// Register PSR-4 Autoloader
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
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

date_default_timezone_set(config('app.timezone', 'Asia/Dhaka'));

// If a router/app runner exists (in Step 02), it will be invoked here.
// For Step 01 baseline verification:
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars((string) config('app.name', 'TechStore'), ENT_QUOTES, 'UTF-8') ?> - Platform Initialized</title>
    <style>
        :root {
            --bg-color: #0B0D10;
            --surface-color: #111318;
            --border-color: #1F242D;
            --text-primary: #F6F7F9;
            --text-secondary: #8B919C;
            --accent: #2563EB;
            --accent-glow: rgba(37, 99, 235, 0.15);
            --success: #10B981;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Inter", sans-serif;
            background-color: var(--bg-color);
            color: var(--text-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 24px;
        }
        .card {
            background: var(--surface-color);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 40px;
            max-width: 580px;
            width: 100%;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
        }
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--accent-glow);
            color: #60A5FA;
            padding: 4px 12px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 20px;
            border: 1px solid rgba(59, 130, 246, 0.3);
        }
        .badge-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--success);
        }
        h1 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 12px;
            letter-spacing: -0.02em;
        }
        p {
            color: var(--text-secondary);
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 24px;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            padding: 16px;
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            font-size: 13px;
        }
        .info-item span {
            color: var(--text-secondary);
            display: block;
            margin-bottom: 2px;
        }
        .info-item strong {
            color: var(--text-primary);
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="badge">
            <span class="badge-dot"></span>
            Phase 01 &bull; Step 01 Ready
        </div>
        <h1><?= htmlspecialchars((string) config('app.name'), ENT_QUOTES, 'UTF-8') ?></h1>
        <p>Premium Tech E-Commerce foundation initialized successfully. Raw OOP PHP architecture with strict separation of concerns, PSR-4 autoloading, and secure configuration management.</p>
        
        <div class="info-grid">
            <div class="info-item">
                <span>Environment</span>
                <strong><?= htmlspecialchars((string) config('app.env'), ENT_QUOTES, 'UTF-8') ?></strong>
            </div>
            <div class="info-item">
                <span>PHP Version</span>
                <strong>PHP <?= PHP_VERSION ?></strong>
            </div>
            <div class="info-item">
                <span>Currency</span>
                <strong><?= htmlspecialchars((string) config('app.currency.symbol'), ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars((string) config('app.currency.code'), ENT_QUOTES, 'UTF-8') ?>)</strong>
            </div>
            <div class="info-item">
                <span>Commercial Limit</span>
                <strong><?= (int) config('app.product_limit') ?> Active Products</strong>
            </div>
        </div>
    </div>
</body>
</html>
