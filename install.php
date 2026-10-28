<?php

declare(strict_types=1);

/**
 * Premium Tech E-Commerce (Ubuyee)
 * Production One-Click Database Installer & Setup Wizard
 *
 * File: install.php (Root Master Installer)
 * Works across Localhost, cPanel, VPS, Apache, Nginx, and shared hosting.
 */

@ini_set('display_errors', '1');
@error_reporting(E_ALL);
@ini_set('max_execution_time', '900');
@set_time_limit(900);
@ini_set('memory_limit', '512M');

// ── 1. Robust Root Directory Detection ──
if (!defined('ROOT_PATH')) {
    if (file_exists(__DIR__ . '/app')) {
        define('ROOT_PATH', __DIR__);
    } elseif (file_exists(dirname(__DIR__) . '/app')) {
        define('ROOT_PATH', dirname(__DIR__));
    } else {
        define('ROOT_PATH', __DIR__);
    }
}

$lockFile = ROOT_PATH . '/storage/installed.lock';
$envFile  = ROOT_PATH . '/.env';
$envExample = ROOT_PATH . '/.env.example';

// ── 2. Dynamic Base URL & Path Detection ──
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443)
    || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
    || (!empty($_SERVER['HTTP_X_FORWARDED_SSL']) && $_SERVER['HTTP_X_FORWARDED_SSL'] === 'on');

$protocol = $isHttps ? 'https://' : 'http://';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptUri = $_SERVER['SCRIPT_NAME'] ?? ($_SERVER['PHP_SELF'] ?? '/install.php');
$baseDir = rtrim(str_replace(['/install.php', '/public/install.php'], '', $scriptUri), '/');
$appBaseUrl = $protocol . $host . $baseDir;

// ── 3. Locate SQL Dump File with Fallbacks ──
$possibleSqlPaths = [
    ROOT_PATH . '/database/backup_full_premium_tech_db.sql',
    ROOT_PATH . '/backup_full_premium_tech_db.sql',
    __DIR__ . '/database/backup_full_premium_tech_db.sql',
    dirname(__DIR__) . '/database/backup_full_premium_tech_db.sql',
];
$sqlFile = null;
foreach ($possibleSqlPaths as $path) {
    if (file_exists($path) && filesize($path) > 1000) {
        $sqlFile = $path;
        break;
    }
}
if (!$sqlFile) {
    $sqlFile = ROOT_PATH . '/database/backup_full_premium_tech_db.sql';
}

// ── 4. Handle Self-Delete Action ──
$deleteError = null;
if (isset($_POST['action']) && $_POST['action'] === 'delete_installer') {
    $rootInstaller = ROOT_PATH . '/install.php';
    $publicInstaller = ROOT_PATH . '/public/install.php';
    $deletedCount = 0;

    if (file_exists($rootInstaller)) {
        if (@unlink($rootInstaller)) {
            $deletedCount++;
        }
    }
    if (file_exists($publicInstaller)) {
        if (@unlink($publicInstaller)) {
            $deletedCount++;
        }
    }

    if ($deletedCount > 0 || (!file_exists($rootInstaller) && !file_exists($publicInstaller))) {
        header('Location: ' . $appBaseUrl . '/admin/login?installer_cleaned=1');
        exit;
    } else {
        $deleteError = "Could not automatically delete installer files. Please manually remove 'install.php' and 'public/install.php' via cPanel File Manager or FTP.";
    }
}

// ── 5. Handle Lock Removal Action (Unlock) ──
if (isset($_POST['action']) && $_POST['action'] === 'unlock_installer') {
    if (file_exists($lockFile)) {
        @unlink($lockFile);
    }
    header('Location: ' . strtok($_SERVER['REQUEST_URI'] ?? $scriptUri, '?'));
    exit;
}

// ── 6. Robust .env Loader & Writer ──
function loadEnvVariables(string $file): array {
    $envData = [];
    if (!file_exists($file)) {
        return $envData;
    }
    $lines = @file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }
        if (strpos($line, '=') !== false) {
            [$k, $v] = explode('=', $line, 2);
            $k = trim($k);
            $v = trim($v, " \t\n\r\0\x0B\"'");
            $envData[$k] = $v;
            if (!isset($_ENV[$k])) {
                $_ENV[$k] = $v;
                @putenv("{$k}={$v}");
            }
        }
    }
    return $envData;
}

function updateEnvFile(string $file, array $updates): bool {
    if (!file_exists($file)) {
        $exampleFile = dirname($file) . '/.env.example';
        if (file_exists($exampleFile)) {
            @copy($exampleFile, $file);
        } else {
            @file_put_contents($file, "");
        }
    }
    $content = @file_get_contents($file) ?: '';
    foreach ($updates as $key => $value) {
        $formatted = (preg_match('/[\s#="\'&]/', (string)$value)) ? '"' . addcslashes((string)$value, '"') . '"' : (string)$value;
        if (preg_match("/^{$key}=.*/m", $content)) {
            $content = preg_replace("/^{$key}=.*/m", "{$key}={$formatted}", $content);
        } else {
            $content .= "\n{$key}={$formatted}";
        }
    }
    return @file_put_contents($file, $content) !== false;
}

// Ensure .env exists if .env.example is present
if (!file_exists($envFile) && file_exists($envExample)) {
    @copy($envExample, $envFile);
}

$envVars = loadEnvVariables($envFile);

function getParam(string $key, string $default = ''): string {
    global $envVars;
    if (isset($_POST[$key]) && trim((string)$_POST[$key]) !== '') {
        return trim((string)$_POST[$key]);
    }
    if (isset($envVars[$key]) && trim((string)$envVars[$key]) !== '') {
        return trim((string)$envVars[$key]);
    }
    $sysVal = $_ENV[$key] ?? getenv($key);
    if ($sysVal !== false && $sysVal !== null && trim((string)$sysVal) !== '') {
        return trim((string)$sysVal);
    }
    return $default;
}

// Extract database configuration
$dbHost = getParam('DB_HOST', 'localhost');
$dbPort = getParam('DB_PORT', '3306');
$dbName = getParam('DB_NAME', getParam('DB_DATABASE', 'abrarhasan_ubuyee_db'));
$dbUser = getParam('DB_USER', getParam('DB_USERNAME', 'root'));
$dbPass = getParam('DB_PASSWORD', '');

$isLocked = file_exists($lockFile);
$step = $_GET['step'] ?? ($isLocked ? 'locked' : 'check');

$installError   = null;
$installSuccess = null;
$stats          = [];

// ── 7. Handle Database Installation & Setup Action ──
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && isset($_POST['action']) && in_array($_POST['action'], ['install', 'force_install'], true)) {
    try {
        if (!file_exists($sqlFile)) {
            throw new RuntimeException("SQL database backup file not found. Expected at: " . htmlspecialchars($sqlFile));
        }

        // Gather submitted DB credentials
        $dbHost = trim((string)($_POST['db_host'] ?? $dbHost));
        $dbPort = trim((string)($_POST['db_port'] ?? $dbPort));
        $dbName = trim((string)($_POST['db_name'] ?? $dbName));
        $dbUser = trim((string)($_POST['db_user'] ?? $dbUser));
        $dbPass = (string)($_POST['db_password'] ?? $dbPass);

        if (empty($dbName)) {
            throw new RuntimeException("Database name cannot be blank. Please enter your database name.");
        }

        // 1. Establish PDO Connection
        $pdo = null;
        try {
            $dsnWithDb = "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4";
            $pdo = new PDO($dsnWithDb, $dbUser, $dbPass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_TIMEOUT => 15,
            ]);
        } catch (Throwable $e1) {
            // Try connecting to server without database and auto-create it
            try {
                $dsnServerOnly = "mysql:host={$dbHost};port={$dbPort};charset=utf8mb4";
                $pdo = new PDO($dsnServerOnly, $dbUser, $dbPass, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_TIMEOUT => 15,
                ]);

                try {
                    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                } catch (Throwable $dbCreateEx) {
                    // Shared hosting may restrict CREATE DATABASE
                }
                $pdo->exec("USE `{$dbName}`");
            } catch (Throwable $e2) {
                throw new RuntimeException("Could not connect to MySQL server with the provided credentials. Error: " . $e2->getMessage());
            }
        }

        // 2. Update .env Configuration
        $appKey = getParam('APP_KEY', '');
        if (empty($appKey)) {
            try {
                $appKey = 'base64:' . base64_encode(random_bytes(32));
            } catch (Throwable $rk) {
                $appKey = 'base64:' . base64_encode(md5(uniqid('ubuyee', true)));
            }
        }

        @updateEnvFile($envFile, [
            'APP_ENV'      => 'production',
            'APP_DEBUG'    => 'false',
            'APP_URL'      => $appBaseUrl,
            'APP_KEY'      => $appKey,
            'DB_HOST'      => $dbHost,
            'DB_PORT'      => $dbPort,
            'DB_NAME'      => $dbName,
            'DB_DATABASE'  => $dbName,
            'DB_USER'      => $dbUser,
            'DB_USERNAME'  => $dbUser,
            'DB_PASSWORD'  => $dbPass,
        ]);

        // 3. Prepare Environment for Restoration
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
        $pdo->exec("SET UNIQUE_CHECKS = 0;");
        $pdo->exec("SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';");
        $pdo->exec("SET NAMES utf8mb4;");

        // 4. Read & Tokenize SQL Dump
        $sqlContent = file_get_contents($sqlFile);
        if ($sqlContent === false || strlen($sqlContent) < 100) {
            throw new RuntimeException("SQL dump file is empty or unreadable: {$sqlFile}");
        }

        // Handle UTF-16 encoding or BOM markers
        if (substr($sqlContent, 0, 2) === "\xFF\xFE") {
            $sqlContent = mb_convert_encoding(substr($sqlContent, 2), 'UTF-8', 'UTF-16LE');
        } elseif (substr($sqlContent, 0, 2) === "\xFE\xFF") {
            $sqlContent = mb_convert_encoding(substr($sqlContent, 2), 'UTF-8', 'UTF-16BE');
        } elseif (substr($sqlContent, 0, 3) === "\xEF\xBB\xBF") {
            $sqlContent = substr($sqlContent, 3);
        }

        $statements = [];
        $current = '';
        $inString = false;
        $stringChar = '';
        $escaped = false;
        $len = strlen($sqlContent);

        for ($i = 0; $i < $len; $i++) {
            $char = $sqlContent[$i];

            if ($inString) {
                $current .= $char;
                if ($escaped) {
                    $escaped = false;
                } elseif ($char === '\\') {
                    $escaped = true;
                } elseif ($char === $stringChar) {
                    $inString = false;
                }
            } else {
                if ($char === "'" || $char === '"' || $char === '`') {
                    $inString = true;
                    $stringChar = $char;
                    $current .= $char;
                } elseif ($char === ';') {
                    $statements[] = $current;
                    $current = '';
                } else {
                    $current .= $char;
                }
            }
        }
        if (trim($current) !== '') {
            $statements[] = $current;
        }

        $executedQueries = 0;
        foreach ($statements as $stmt) {
            $lines = explode("\n", $stmt);
            $cleanLines = [];
            foreach ($lines as $line) {
                $trimmed = trim($line);
                if (str_starts_with($trimmed, '--') || str_starts_with($trimmed, '#')) {
                    continue;
                }
                if (str_starts_with($trimmed, '/*') && !str_starts_with($trimmed, '/*!')) {
                    continue;
                }
                $cleanLines[] = $line;
            }

            $cleanStmt = trim(implode("\n", $cleanLines));
            if (empty($cleanStmt)) {
                continue;
            }

            try {
                $pdo->exec($cleanStmt);
                $executedQueries++;
            } catch (PDOException $pe) {
                // Ignore benign statements (e.g. locks or key toggles)
                if (!preg_match('/(LOCK TABLES|UNLOCK TABLES|ALTER TABLE.*ENABLE KEYS|ALTER TABLE.*DISABLE KEYS)/i', $cleanStmt)) {
                    throw new RuntimeException("SQL Execution Error on query #{$executedQueries}: " . $pe->getMessage() . " | Statement preview: " . substr($cleanStmt, 0, 120));
                }
            }
        }

        // Re-enable relational constraints
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");
        $pdo->exec("SET UNIQUE_CHECKS = 1;");

        // 5. Query Statistics & Ensure Verified Admin Accounts
        $actualTables = $pdo->query("SHOW TABLES FROM `{$dbName}`")->fetchAll(PDO::FETCH_COLUMN) ?: [];
        $productCount = 0;
        $brandCount = 0;
        $catCount = 0;
        $settingCount = 0;

        try {
            if (in_array('products', $actualTables, true)) {
                $productCount = (int) $pdo->query("SELECT COUNT(*) FROM `products`")->fetchColumn();
            }
            if (in_array('brands', $actualTables, true)) {
                $brandCount = (int) $pdo->query("SELECT COUNT(*) FROM `brands`")->fetchColumn();
            }
            if (in_array('categories', $actualTables, true)) {
                $catCount = (int) $pdo->query("SELECT COUNT(*) FROM `categories`")->fetchColumn();
            }
            if (in_array('settings', $actualTables, true)) {
                $settingCount = (int) $pdo->query("SELECT COUNT(*) FROM `settings`")->fetchColumn();
            }

            // Ensure Super Administrator credentials exist in admins table
            $adminPassHash = password_hash('AdminPassword2026!', PASSWORD_BCRYPT);
            if (in_array('admins', $actualTables, true)) {
                $adminStmt = $pdo->prepare("
                    INSERT INTO `admins` (`name`, `email`, `password`, `role`, `status`)
                    VALUES ('System Administrator', 'admin@techstore.com', :password, 'superadmin', 'active')
                    ON DUPLICATE KEY UPDATE 
                        `name` = VALUES(`name`),
                        `password` = VALUES(`password`),
                        `role` = 'superadmin',
                        `status` = 'active'
                ");
                $adminStmt->execute(['password' => $adminPassHash]);
            }

            // Ensure notifications table exists
            if (in_array('notifications', $actualTables, true)) {
                $notifCount = (int) $pdo->query("SELECT COUNT(*) FROM `notifications`")->fetchColumn();
                if ($notifCount === 0) {
                    $pdo->exec("INSERT INTO `notifications` (`user_id`, `type`, `title`, `message`, `link`, `is_read`, `created_at`) VALUES
                        (NULL, 'system', 'Nexora Flagship Engine Ready', 'Storefront catalog, dynamic analytics, and notifications center are online.', '/admin/notifications', 0, NOW()),
                        (NULL, 'payment', 'ZiniPay Gateway Operational', 'Automated instant payment reconciliation and IPN webhooks verified.', '/admin/settings?tab=payment', 0, NOW()),
                        (NULL, 'order', 'Live Store Orders Active', 'Order fulfillment system and courier dispatch pipelines are active.', '/admin/orders', 0, NOW())");
                }
            }

            // Clean cache directories if any
            $cacheDirs = [ROOT_PATH . '/storage/views', ROOT_PATH . '/storage/cache'];
            foreach ($cacheDirs as $cDir) {
                if (is_dir($cDir)) {
                    $files = glob($cDir . '/*');
                    foreach ($files as $f) {
                        if (is_file($f)) {
                            @unlink($f);
                        }
                    }
                }
            }

        } catch (Throwable $ex) {
            // Non-critical post-import routine
        }

        // 6. Write Installation Lock File
        $storageDir = ROOT_PATH . '/storage';
        if (!is_dir($storageDir)) {
            @mkdir($storageDir, 0755, true);
        }
        @file_put_contents($lockFile, "Installed successfully on " . date('Y-m-d H:i:s') . "\nHost: {$dbHost}\nDatabase: {$dbName}\nTables: " . count($actualTables));

        $stats = [
            'tables'     => count($actualTables),
            'queries'    => $executedQueries,
            'products'   => $productCount,
            'brands'     => $brandCount,
            'categories' => $catCount,
            'settings'   => $settingCount,
            'db_name'    => $dbName,
        ];

        $step = 'success';
        $installSuccess = true;

    } catch (Throwable $e) {
        $installError = $e->getMessage();
    }
}

// ── 8. System Environment Health Checks ──
$phpVersionOk = version_compare(PHP_VERSION, '8.1.0', '>=');
$extPdo       = extension_loaded('pdo');
$extPdoMysql  = extension_loaded('pdo_mysql');
$extMbstring  = extension_loaded('mbstring');
$extOpenssl   = extension_loaded('openssl');
$extJson      = extension_loaded('json');
$extCurl      = extension_loaded('curl');
$sqlFileOk    = ($sqlFile && file_exists($sqlFile));
$storageWritable = is_writable(ROOT_PATH . '/storage') || (!file_exists(ROOT_PATH . '/storage') && is_writable(ROOT_PATH));

$allSystemChecksPass = $phpVersionOk && $extPdo && $extPdoMysql && $extMbstring && $extOpenssl && $extJson && $sqlFileOk;

// Live Connection Test for initial status display
$dbConnected = false;
$dbConnectMsg = '';
try {
    $testPdo = new PDO("mysql:host={$dbHost};port={$dbPort};charset=utf8mb4", $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_TIMEOUT => 4,
    ]);
    $dbConnected = true;
} catch (Throwable $e) {
    $dbConnectMsg = $e->getMessage();
}

?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubuyee - Production Database Installer &amp; Setup Wizard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #EA580C;
            --primary-hover: #C2410C;
            --primary-light: #FFF7ED;
            --dark-bg: #0B0F19;
            --card-bg: #111827;
            --card-border: #1F2937;
            --text-main: #F3F4F6;
            --text-muted: #9CA3AF;
            --success: #10B981;
            --danger: #EF4444;
            --warning: #F59E0B;
        }
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        body {
            background-color: var(--dark-bg);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 16px;
            background-image: 
                radial-gradient(at 0% 0%, rgba(234, 88, 12, 0.16) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(234, 88, 12, 0.08) 0px, transparent 50%);
        }
        .installer-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 24px;
            max-width: 760px;
            width: 100%;
            padding: 38px 44px;
            box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.7);
            position: relative;
            overflow: hidden;
        }
        .installer-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #EA580C, #F97316, #FB923C, #EA580C);
        }
        .header {
            text-align: center;
            margin-bottom: 28px;
        }
        .logo-wrap {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }
        .logo-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, #F97316 0%, #EA580C 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            font-size: 22px;
            color: #FFFFFF;
            box-shadow: 0 8px 20px rgba(234, 88, 12, 0.4);
        }
        .logo-text {
            font-size: 28px;
            font-weight: 900;
            letter-spacing: -0.03em;
            color: #FFFFFF;
        }
        .logo-text span {
            color: var(--primary);
        }
        .subtitle {
            color: var(--text-muted);
            font-size: 14.5px;
            margin-top: 4px;
            line-height: 1.5;
        }
        .section-box {
            background: rgba(17, 24, 39, 0.7);
            border: 1px solid var(--card-border);
            border-radius: 16px;
            padding: 22px 24px;
            margin-bottom: 20px;
        }
        .section-title {
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-muted);
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .check-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid rgba(31, 41, 55, 0.7);
            font-size: 13.5px;
        }
        .check-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 9999px;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.02em;
        }
        .badge-success {
            background: rgba(16, 185, 129, 0.15);
            color: #34D399;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }
        .badge-danger {
            background: rgba(239, 68, 68, 0.15);
            color: #F87171;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }
        .badge-warning {
            background: rgba(245, 158, 11, 0.15);
            color: #FBBF24;
            border: 1px solid rgba(245, 158, 11, 0.3);
        }
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }
        @media (max-width: 640px) {
            body { padding: 16px 12px; }
            .form-grid { grid-template-columns: 1fr; }
            .installer-card { padding: 24px 16px; border-radius: 18px; }
            .logo-text { font-size: 22px; }
            .logo-icon { width: 38px; height: 38px; font-size: 19px; border-radius: 10px; }
            .form-input { font-size: 16px !important; }
            .section-box { padding: 18px 14px; }
            .check-item { gap: 8px; flex-wrap: wrap; }
            .check-item span:first-child { flex: 1; min-width: 140px; }
            .code-box { font-size: 12.5px; }
            .btn { font-size: 14.5px; padding: 12px 18px; }
        }
        @media (max-width: 480px) {
            body { padding: 12px 6px; }
            .installer-card { padding: 20px 12px; border-radius: 16px; }
            .header h2 { font-size: 18px !important; }
            .subtitle { font-size: 13px; }
            .stats-grid { grid-template-columns: 1fr !important; }
            .btn { font-size: 14px; padding: 12px 14px; }
            .code-box { font-size: 12px; padding: 12px 14px; }
        }
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .form-group.full-width {
            grid-column: 1 / -1;
        }
        .form-label {
            font-size: 12px;
            font-weight: 700;
            color: #D1D5DB;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .form-input {
            background: #0B0F19;
            border: 1px solid #374151;
            color: #F3F4F6;
            padding: 11px 14px;
            border-radius: 10px;
            font-size: 14px;
            font-family: inherit;
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .form-input:focus {
            border-color: #EA580C;
            box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.25);
        }
        .code-box {
            background: #0B0F19;
            border: 1px solid #1F2937;
            border-radius: 12px;
            padding: 16px 18px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 13px;
            color: #E5E7EB;
            display: flex;
            flex-direction: column;
            gap: 8px;
            line-height: 1.6;
            word-break: break-all;
            overflow-wrap: anywhere;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 14px 24px;
            border-radius: 12px;
            font-size: 15.5px;
            font-weight: 800;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            border: none;
        }
        .btn-primary {
            background: linear-gradient(135deg, #F97316 0%, #EA580C 100%);
            color: #FFFFFF !important;
            box-shadow: 0 4px 18px rgba(234, 88, 12, 0.4);
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #FB923C 0%, #EA580C 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(234, 88, 12, 0.5);
        }
        .btn-danger {
            background: rgba(239, 68, 68, 0.15);
            color: #F87171;
            border: 1px solid rgba(239, 68, 68, 0.3);
            margin-top: 14px;
            font-size: 13.5px;
            padding: 12px 20px;
        }
        .btn-danger:hover {
            background: rgba(239, 68, 68, 0.28);
            color: #fff;
        }
        .btn-secondary {
            background: #1F2937;
            color: #F3F4F6;
            margin-top: 10px;
            font-size: 14px;
            padding: 12px 20px;
            border: 1px solid #374151;
        }
        .btn-secondary:hover {
            background: #374151;
            color: #FFFFFF;
        }
        .alert {
            padding: 15px 18px;
            border-radius: 14px;
            font-size: 13.5px;
            margin-bottom: 22px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            line-height: 1.5;
        }
        .alert-danger {
            background: rgba(239, 68, 68, 0.12);
            border: 1px solid rgba(239, 68, 68, 0.35);
            color: #FCA5A5;
        }
        .alert-success {
            background: rgba(16, 185, 129, 0.12);
            border: 1px solid rgba(16, 185, 129, 0.35);
            color: #6EE7B7;
        }
        .alert-warning {
            background: rgba(245, 158, 11, 0.12);
            border: 1px solid rgba(245, 158, 11, 0.35);
            color: #FCD34D;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 22px;
        }
        @media (max-width: 550px) {
            .stats-grid { grid-template-columns: 1fr 1fr; }
        }
        .stat-card {
            background: #0B0F19;
            border: 1px solid #1F2937;
            border-radius: 14px;
            padding: 15px 12px;
            text-align: center;
        }
        .stat-value {
            font-size: 24px;
            font-weight: 800;
            color: var(--primary);
        }
        .stat-label {
            font-size: 11px;
            color: var(--text-muted);
            margin-top: 4px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .pulse-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
        }
        .pulse-green {
            background: #10B981;
            box-shadow: 0 0 8px #10B981;
        }
        .pulse-red {
            background: #EF4444;
            box-shadow: 0 0 8px #EF4444;
        }
        .loader-spinner {
            display: none;
            width: 18px;
            height: 18px;
            border: 2.5px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 0.8s linear infinite;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>

<div class="installer-card">
    <div class="header">
        <div class="logo-wrap">
            <div class="logo-icon">U</div>
            <div class="logo-text">Ubuy<span>ee</span></div>
        </div>
        <h2 style="font-size: 22px; font-weight: 800; color: #FFFFFF; margin-bottom: 6px;">Live Database Installer &amp; Setup Wizard</h2>
        <p class="subtitle">আপনার লাইভ ডোমেইনে সম্পূর্ণ ডেটাবেজ এক ক্লিকে ইনস্টল ও আপডেট করুন</p>
    </div>

    <?php if (!empty($installError)): ?>
        <div class="alert alert-danger">
            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
            <div>
                <strong>ইমপোর্ট ত্রুটি (Import Failed):</strong><br>
                <?= htmlspecialchars($installError) ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if (!empty($deleteError)): ?>
        <div class="alert alert-danger">
            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
            <div>
                <strong>ফাইল মুছতে ব্যর্থ (Deletion Failed):</strong><br>
                <?= htmlspecialchars($deleteError) ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($step === 'success' && !empty($installSuccess)): ?>
        <!-- ── SUCCESS STATE ── -->
        <div class="alert alert-success">
            <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            <div>
                <strong style="font-size: 15px;">অভিনন্দন! ডেটাবেজ সফলভাবে ইনস্টল হয়েছে (Installation Complete)</strong><br>
                সম্পূর্ণ ডেটাবেজ স্কিমা, ক্যাটাগরি, প্রোডাক্টস, নোটিফিকেশন এবং সিস্টেম সেটিংস সক্রিয় করা হয়েছে।
            </div>
        </div>

        <!-- Restoration Summary KPI Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value"><?= (int)($stats['tables'] ?? 0) ?></div>
                <div class="stat-label">রিস্টোরকৃত টেবিল</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= (int)($stats['products'] ?? 0) ?></div>
                <div class="stat-label">ক্যাটালগ প্রোডাক্টস</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= (int)($stats['categories'] ?? 0) ?></div>
                <div class="stat-label">ক্যাটাগরি সমূহ</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= (int)($stats['brands'] ?? 0) ?></div>
                <div class="stat-label">অফিসিয়াল ব্র্যান্ড</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= (int)($stats['queries'] ?? 0) ?></div>
                <div class="stat-label">এক্সিকিউটেড কোয়েরি</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" style="font-size: 16px; font-weight: 700; color: #10B981; line-height: 29px;"><?= htmlspecialchars((string)($stats['db_name'] ?? 'Ready')) ?></div>
                <div class="stat-label">ডেটাবেজ স্ট্যাটাস</div>
            </div>
        </div>

        <!-- Super Administrator Credentials Box -->
        <div class="section-box" style="border-color: rgba(16, 185, 129, 0.4);">
            <div class="section-title" style="color: #6EE7B7;">
                <span>অফিসিয়াল অ্যাডমিন লগইন ক্রেডেনশিয়াল</span>
                <span class="badge badge-success">সক্রিয় (Active)</span>
            </div>
            <div class="code-box">
                <div><strong>Admin Login URL:</strong> <a href="<?= htmlspecialchars($appBaseUrl) ?>/admin/login" target="_blank" style="color: #6EE7B7; text-decoration: underline;"><?= htmlspecialchars($appBaseUrl) ?>/admin/login</a></div>
                <div><strong>Admin Email:</strong> <span style="color: #FCD34D;">admin@techstore.com</span></div>
                <div><strong>Admin Password:</strong> <span style="color: #FCD34D;">AdminPassword2026!</span></div>
                <div><strong>Role:</strong> Super Administrator</div>
            </div>
        </div>

        <div style="display: flex; gap: 12px; margin-bottom: 12px; flex-wrap: wrap;">
            <a href="<?= htmlspecialchars($appBaseUrl) ?>/admin/login" class="btn btn-primary" style="flex: 1; min-width: 220px;">
                <span>অ্যাডমিন ড্যাশবোর্ডে প্রবেশ করুন &rarr;</span>
            </a>
            <a href="<?= htmlspecialchars($appBaseUrl) ?>/" class="btn btn-secondary" style="flex: 1; min-width: 220px; margin-top: 0;">
                <span>ওয়েবসাইটের হোমপেজে যান &rarr;</span>
            </a>
        </div>

        <!-- Self-delete button for security -->
        <form method="POST" style="margin-top: 16px;">
            <input type="hidden" name="action" value="delete_installer">
            <button type="submit" class="btn btn-danger" onclick="return confirm('নিশ্চিত তো? ওয়েবসাইটের সুরক্ষার জন্য install.php ফাইলটি মুছে ফেলা হবে।');">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                <span>নিরাপত্তার স্বার্থে install.php ডিলিট করুন (Recommended)</span>
            </button>
        </form>

    <?php elseif ($step === 'locked'): ?>
        <!-- ── LOCKED STATE (ALREADY INSTALLED) ── -->
        <div class="alert alert-warning">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
            <div>
                <strong>ইনস্টলেশন ইতিমধ্যেই সম্পন্ন হয়েছে (Site Locked)</strong><br>
                সাইটের নিরাপত্তার স্বার্থে ইনস্টলারটি লক করা আছে (<code>storage/installed.lock</code> বিদ্যমান)। আপনি যদি লাইভ সার্ভারে ডেটাবেজ পুনরায় আপলোড করতে চান, নিচের বাটনে চাপ দিন।
            </div>
        </div>

        <div style="display: flex; gap: 12px; margin-bottom: 20px; flex-wrap: wrap;">
            <a href="<?= htmlspecialchars($appBaseUrl) ?>/admin/login" class="btn btn-primary" style="flex: 1; min-width: 200px;">
                <span>অ্যাডমিন প্যানেলে যান &rarr;</span>
            </a>
            <a href="<?= htmlspecialchars($appBaseUrl) ?>/" class="btn btn-secondary" style="flex: 1; min-width: 200px; margin-top: 0;">
                <span>হোমপেজে যান &rarr;</span>
            </a>
        </div>

        <form method="POST">
            <input type="hidden" name="action" value="unlock_installer">
            <button type="submit" class="btn btn-secondary" style="background: rgba(245, 158, 11, 0.15); border: 1px solid rgba(245, 158, 11, 0.3); color: #FCD34D;">
                <span>🔓 ইনস্টলার আনলক করুন (Unlock to Re-install)</span>
            </button>
        </form>

    <?php else: ?>
        <!-- ── NORMAL INSTALL / CHECK STATE ── -->

        <!-- 1. Server Environment Health Checklist -->
        <div class="section-box">
            <div class="section-title">
                <span>১. সার্ভার এনভায়রনমেন্ট চেক</span>
                <span><?= $allSystemChecksPass ? '<span class="badge badge-success"><span class="pulse-dot pulse-green"></span> প্রস্তুত</span>' : '<span class="badge badge-danger"><span class="pulse-dot pulse-red"></span> সমস্যা পাওয়া গেছে</span>' ?></span>
            </div>
            <div class="check-item">
                <span>PHP ভার্সন (&ge; 8.1)</span>
                <span class="badge <?= $phpVersionOk ? 'badge-success' : 'badge-danger' ?>"><?= PHP_VERSION ?></span>
            </div>
            <div class="check-item">
                <span>PDO &amp; MySQL এক্সটেনশন</span>
                <span class="badge <?= ($extPdo && $extPdoMysql) ? 'badge-success' : 'badge-danger' ?>"><?= ($extPdo && $extPdoMysql) ? 'সক্রিয় (Active)' : 'অনুপস্থিত' ?></span>
            </div>
            <div class="check-item">
                <span>প্রয়োজনীয় এক্সটেনশন (mbstring, openssl, json, curl)</span>
                <span class="badge <?= ($extMbstring && $extOpenssl && $extJson && $extCurl) ? 'badge-success' : 'badge-danger' ?>"><?= ($extMbstring && $extOpenssl && $extJson && $extCurl) ? 'সক্রিয় (Active)' : 'অনুপস্থিত' ?></span>
            </div>
            <div class="check-item">
                <span>স্টোরেজ ডিরেক্টরি পারমিশন (storage/)</span>
                <span class="badge <?= $storageWritable ? 'badge-success' : 'badge-danger' ?>"><?= $storageWritable ? 'রাইটেবল (Writable)' : 'নট রাইটেবল' ?></span>
            </div>
            <div class="check-item">
                <span>SQL ব্যাকআপ ডাম্প ফাইল</span>
                <span class="badge <?= $sqlFileOk ? 'badge-success' : 'badge-danger' ?>">
                    <?= $sqlFileOk ? 'পাওয়া গেছে (' . round(filesize($sqlFile) / 1024, 1) . ' KB)' : 'পাওয়া যায়নি' ?>
                </span>
            </div>
            <div class="check-item">
                <span>ডিটেক্টেড অ্যাপ URL (Base URL)</span>
                <span class="badge badge-success" style="font-family: monospace; font-size: 11px;"><?= htmlspecialchars($appBaseUrl) ?></span>
            </div>
        </div>

        <!-- 2. Database Connection Credentials Form -->
        <form method="POST" id="installForm" onsubmit="handleFormSubmit(this)">
            <input type="hidden" name="action" value="install">

            <div class="section-box">
                <div class="section-title">
                    <span>২. ডেটাবেজ কনফিগারেশন</span>
                    <span>
                        <?= $dbConnected 
                            ? '<span class="badge badge-success"><span class="pulse-dot pulse-green"></span> সার্ভার কানেক্টেড</span>' 
                            : '<span class="badge badge-danger"><span class="pulse-dot pulse-red"></span> ডিসকানেক্টেড</span>' 
                        ?>
                    </span>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label" for="db_host">Database Host</label>
                        <input type="text" name="db_host" id="db_host" class="form-input" value="<?= htmlspecialchars($dbHost) ?>" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="db_port">Port</label>
                        <input type="text" name="db_port" id="db_port" class="form-input" value="<?= htmlspecialchars($dbPort) ?>" required>
                    </div>

                    <div class="form-group full-width">
                        <label class="form-label" for="db_name">Database Name</label>
                        <input type="text" name="db_name" id="db_name" class="form-input" value="<?= htmlspecialchars($dbName) ?>" required placeholder="e.g. abrarhasan_ubuyee_db">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="db_user">Database Username</label>
                        <input type="text" name="db_user" id="db_user" class="form-input" value="<?= htmlspecialchars($dbUser) ?>" required placeholder="e.g. root">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="db_password">Database Password</label>
                        <input type="password" name="db_password" id="db_password" class="form-input" value="<?= htmlspecialchars($dbPass) ?>" placeholder="(Empty if no password)">
                    </div>
                </div>

                <?php if (!$dbConnected && !empty($dbConnectMsg)): ?>
                    <div style="margin-top: 14px; font-size: 12.5px; color: #FCA5A5; line-height: 1.4;">
                        <strong>কানেকশন সতর্কবার্তা:</strong> <?= htmlspecialchars($dbConnectMsg) ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- 3. One-Click Installation Action Button -->
            <button type="submit" id="submitBtn" class="btn btn-primary" <?= (!$allSystemChecksPass) ? 'disabled style="opacity: 0.6; cursor: not-allowed;"' : '' ?>>
                <span class="loader-spinner" id="btnSpinner"></span>
                <span id="btnText">🚀 ডেটাবেজ ইনস্টল ও ইমপোর্ট করুন (One-Click Install)</span>
            </button>
        </form>

    <?php endif; ?>

    <div style="text-align: center; margin-top: 24px; font-size: 12px; color: #6B7280;">
        Ubuyee Flagship Tech Store &bull; Production Engine 2026 &bull; Secure Installer
    </div>
</div>

<script>
function handleFormSubmit(form) {
    var btn = document.getElementById('submitBtn');
    var spinner = document.getElementById('btnSpinner');
    var text = document.getElementById('btnText');
    if (btn && spinner && text) {
        btn.disabled = true;
        btn.style.opacity = '0.8';
        btn.style.cursor = 'wait';
        spinner.style.display = 'inline-block';
        text.innerText = 'ডেটাবেজ ইমপোর্ট হচ্ছে, অনুগ্রহ করে অপেক্ষা করুন...';
    }
}
</script>

</body>
</html>
