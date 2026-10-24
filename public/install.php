<?php

declare(strict_types=1);

/**
 * Premium Tech E-Commerce (Ubuyee)
 * Production Web-Based One-Click Database Installer & Setup Wizard
 *
 * File: public/install.php
 * Direct URL: https://yourdomain.com/install.php or https://yourdomain.com/public/install.php
 */

@ini_set('display_errors', '1');
@error_reporting(E_ALL);
@ini_set('max_execution_time', '600');
@set_time_limit(600);
@ini_set('memory_limit', '512M');

// Robust root directory detection
if (!defined('ROOT_PATH')) {
    if (file_exists(dirname(__DIR__) . '/app')) {
        define('ROOT_PATH', dirname(__DIR__));
    } elseif (file_exists(__DIR__ . '/app')) {
        define('ROOT_PATH', __DIR__);
    } else {
        define('ROOT_PATH', dirname(__DIR__));
    }
}

$lockFile = ROOT_PATH . '/storage/installed.lock';
$envFile  = ROOT_PATH . '/.env';

// Locate SQL dump file with multiple fallbacks
$possibleSqlPaths = [
    ROOT_PATH . '/database/backup_full_premium_tech_db.sql',
    __DIR__ . '/../database/backup_full_premium_tech_db.sql',
    __DIR__ . '/database/backup_full_premium_tech_db.sql',
    ROOT_PATH . '/backup_full_premium_tech_db.sql',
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

// ── Handle Self-Delete Action ──
$deleteError = null;
if (isset($_POST['action']) && $_POST['action'] === 'delete_installer') {
    $selfFile = __FILE__;
    $rootFile = ROOT_PATH . '/install.php';
    if (file_exists($rootFile)) {
        @unlink($rootFile);
    }
    if (@unlink($selfFile)) {
        header('Location: /admin/login?installer_cleaned=1');
        exit;
    } else {
        $deleteError = "Could not automatically delete installer file. Please manually remove 'public/install.php' and 'install.php' via cPanel File Manager or FTP for security.";
    }
}

// ── Handle Lock Removal Action ──
if (isset($_POST['action']) && $_POST['action'] === 'unlock_installer') {
    if (file_exists($lockFile)) {
        @unlink($lockFile);
    }
    header('Location: ' . strtok($_SERVER['REQUEST_URI'] ?? '/install.php', '?'));
    exit;
}

// ── Native Robust .env Loader & Writer ──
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
                putenv("{$k}={$v}");
            }
        }
    }
    return $envData;
}

function updateEnvFile(string $file, array $updates): bool {
    if (!file_exists($file)) {
        return false;
    }
    $content = file_get_contents($file);
    if ($content === false) {
        return false;
    }
    foreach ($updates as $key => $value) {
        // Enclose in quotes if contains spaces or special characters
        $formatted = (preg_match('/[\s#="\'&]/', $value)) ? '"' . addcslashes($value, '"') . '"' : $value;
        if (preg_match("/^{$key}=.*/m", $content)) {
            $content = preg_replace("/^{$key}=.*/m", "{$key}={$formatted}", $content);
        } else {
            $content .= "\n{$key}={$formatted}";
        }
    }
    return @file_put_contents($file, $content) !== false;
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
$dbName = getParam('DB_NAME', 'abrarhasan_ubuyee_db');
$dbUser = getParam('DB_USER', 'root');
$dbPass = getParam('DB_PASSWORD', '');

$isLocked = file_exists($lockFile);
$step = $_GET['step'] ?? ($isLocked ? 'locked' : 'check');

$installError   = null;
$installSuccess = null;
$stats          = [];

// ── Handle Database Upload / Installation Action ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && in_array($_POST['action'], ['install', 'force_install'], true)) {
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

        // 1. Establish PDO MySQL Connection
        $pdo = null;
        $connectionErrors = [];

        // Try direct connection to specified database
        try {
            $dsnWithDb = "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4";
            $pdo = new PDO($dsnWithDb, $dbUser, $dbPass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_TIMEOUT => 10,
            ]);
        } catch (Throwable $e1) {
            $connectionErrors[] = $e1->getMessage();

            // Try connecting without dbname and create it
            try {
                $dsnServerOnly = "mysql:host={$dbHost};port={$dbPort};charset=utf8mb4";
                $pdo = new PDO($dsnServerOnly, $dbUser, $dbPass, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_TIMEOUT => 10,
                ]);

                // Try to create the database if permissions allow
                try {
                    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                } catch (Throwable $dbCreateEx) {
                    // Shared hosting / cPanel might forbid CREATE DATABASE
                }

                $pdo->exec("USE `{$dbName}`");
            } catch (Throwable $e2) {
                throw new RuntimeException("Could not connect to MySQL server or database '{$dbName}'. Please check credentials. Error: " . $e2->getMessage());
            }
        }

        // Update .env file if credentials changed
        if (file_exists($envFile)) {
            @updateEnvFile($envFile, [
                'DB_HOST'     => $dbHost,
                'DB_PORT'     => $dbPort,
                'DB_NAME'     => $dbName,
                'DB_USER'     => $dbUser,
                'DB_PASSWORD' => $dbPass,
            ]);
        }

        // 2. Prepare environment for bulk dump restoration
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
        $pdo->exec("SET UNIQUE_CHECKS = 0;");
        $pdo->exec("SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';");
        $pdo->exec("SET NAMES utf8mb4;");

        // 3. Read and normalize SQL dump content
        $sqlContent = file_get_contents($sqlFile);
        if ($sqlContent === false || strlen($sqlContent) < 100) {
            throw new RuntimeException("SQL dump file is empty or unreadable: {$sqlFile}");
        }

        // Handle UTF-16 encoding / BOM headers if present
        if (substr($sqlContent, 0, 2) === "\xFF\xFE") {
            $sqlContent = mb_convert_encoding(substr($sqlContent, 2), 'UTF-8', 'UTF-16LE');
        } elseif (substr($sqlContent, 0, 2) === "\xFE\xFF") {
            $sqlContent = mb_convert_encoding(substr($sqlContent, 2), 'UTF-8', 'UTF-16BE');
        } elseif (substr($sqlContent, 0, 3) === "\xEF\xBB\xBF") {
            $sqlContent = substr($sqlContent, 3);
        }

        // 4. Tokenize SQL dump into individual executable statements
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
        $tablesFound = [];

        foreach ($statements as $stmt) {
            $lines = explode("\n", $stmt);
            $cleanLines = [];
            foreach ($lines as $line) {
                $trimmed = trim($line);
                // Strip SQL comments but keep MariaDB/MySQL conditionals /*! ... */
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

            if (preg_match('/(?:CREATE TABLE|INSERT INTO|DROP TABLE IF EXISTS)\s+[`]?([a-zA-Z0-9_]+)[`]?/i', $cleanStmt, $m)) {
                $tablesFound[$m[1]] = true;
            }

            try {
                $pdo->exec($cleanStmt);
                $executedQueries++;
            } catch (PDOException $pe) {
                // If query is an innocuous lock/unlock or comment, ignore; otherwise throw
                if (!preg_match('/(LOCK TABLES|UNLOCK TABLES|ALTER TABLE.*ENABLE KEYS|ALTER TABLE.*DISABLE KEYS)/i', $cleanStmt)) {
                    throw new RuntimeException("SQL Execution Error on query #{$executedQueries}: " . $pe->getMessage() . " | Near: " . substr($cleanStmt, 0, 140));
                }
            }
        }

        // Re-enable relational constraints
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");
        $pdo->exec("SET UNIQUE_CHECKS = 1;");

        // 5. Query verified statistics from restored database
        $actualTables = $pdo->query("SHOW TABLES FROM `{$dbName}`")->fetchAll(PDO::FETCH_COLUMN) ?: [];
        $productCount = 0;
        $brandCount = 0;
        $catCount = 0;
        $settingCount = 0;

        try {
            $productCount = (int) $pdo->query("SELECT COUNT(*) FROM `products`")->fetchColumn();
            $brandCount   = (int) $pdo->query("SELECT COUNT(*) FROM `brands`")->fetchColumn();
            $catCount     = (int) $pdo->query("SELECT COUNT(*) FROM `categories`")->fetchColumn();
            $settingCount = (int) $pdo->query("SELECT COUNT(*) FROM `settings`")->fetchColumn();

            // Ensure notifications table and seed records exist
            $pdo->exec("CREATE TABLE IF NOT EXISTS `notifications` (
                `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
                `user_id` int(10) unsigned DEFAULT NULL,
                `type` varchar(50) NOT NULL DEFAULT 'system',
                `title` varchar(150) NOT NULL,
                `message` text NOT NULL,
                `link` varchar(255) DEFAULT NULL,
                `is_read` tinyint(1) NOT NULL DEFAULT 0,
                `read_at` timestamp NULL DEFAULT NULL,
                `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
                PRIMARY KEY (`id`),
                KEY `idx_notifications_user_read` (`user_id`,`is_read`),
                KEY `idx_notifications_type` (`type`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

            $notifCount = (int) $pdo->query("SELECT COUNT(*) FROM `notifications`")->fetchColumn();
            if ($notifCount === 0) {
                $pdo->exec("INSERT INTO `notifications` (`user_id`, `type`, `title`, `message`, `link`, `is_read`, `created_at`) VALUES
                    (NULL, 'order', 'Live Store Orders Active', 'Order fulfillment system and courier dispatch pipelines are active.', '/admin/orders', 0, NOW()),
                    (NULL, 'payment', 'ZiniPay Gateway Operational', 'Automated instant payment reconciliation and IPN webhooks verified.', '/admin/settings?tab=payment', 0, NOW()),
                    (NULL, 'system', 'Nexora Flagship Engine Ready', 'Storefront catalog, dynamic analytics, and notifications center are online.', '/admin/notifications', 0, NOW())");
            }
        } catch (Throwable $countEx) {
            // Non-critical if specific table query is skipped
        }

        // 6. Write installation lock file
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

// System Environment Health Check
$phpVersionOk = version_compare(PHP_VERSION, '8.2.0', '>=');
$extPdo       = extension_loaded('pdo');
$extPdoMysql  = extension_loaded('pdo_mysql');
$extMbstring  = extension_loaded('mbstring');
$extOpenssl   = extension_loaded('openssl');
$extJson      = extension_loaded('json');
$sqlFileOk    = ($sqlFile && file_exists($sqlFile));
$envFileOk    = file_exists($envFile);

$allSystemChecksPass = $phpVersionOk && $extPdo && $extPdoMysql && $extMbstring && $extOpenssl && $extJson && $sqlFileOk;

// Live DB Connection Test for initial status display
$dbConnected = false;
$dbConnectMsg = '';
try {
    $testPdo = new PDO("mysql:host={$dbHost};port={$dbPort};charset=utf8mb4", $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_TIMEOUT => 3,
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
    <title>Ubuyee - Production Database Installer &amp; Setup</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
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
            font-family: 'Plus Jakarta Sans', -apple-system, sans-serif;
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
                radial-gradient(at 0% 0%, rgba(234, 88, 12, 0.15) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(234, 88, 12, 0.08) 0px, transparent 50%);
        }
        .installer-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 20px;
            max-width: 720px;
            width: 100%;
            padding: 36px 40px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.6);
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
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: linear-gradient(135deg, #F97316, #EA580C);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 800;
            font-size: 22px;
            box-shadow: 0 4px 14px rgba(234, 88, 12, 0.35);
        }
        .logo-text {
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: #fff;
        }
        .logo-text span {
            color: var(--primary);
        }
        .subtitle {
            color: var(--text-muted);
            font-size: 14.5px;
            margin-top: 4px;
        }
        .section-box {
            background: rgba(17, 24, 39, 0.65);
            border: 1px solid var(--card-border);
            border-radius: 14px;
            padding: 20px 22px;
            margin-bottom: 20px;
        }
        .section-title {
            font-size: 13px;
            font-weight: 700;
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
            padding: 9px 0;
            border-bottom: 1px solid rgba(31, 41, 55, 0.6);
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
        @media (max-width: 600px) {
            .form-grid { grid-template-columns: 1fr; }
            .installer-card { padding: 24px 20px; }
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
            padding: 10px 14px;
            border-radius: 9px;
            font-size: 13.5px;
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
            border-radius: 9px;
            padding: 14px 16px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 12.5px;
            color: #E5E7EB;
            display: flex;
            flex-direction: column;
            gap: 6px;
            line-height: 1.6;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 14px 24px;
            border-radius: 11px;
            font-size: 15.5px;
            font-weight: 800;
            cursor: pointer;
            transition: all 0.15s ease;
            text-decoration: none;
            border: none;
        }
        .btn-primary {
            background: linear-gradient(135deg, #F97316 0%, #EA580C 100%);
            color: #FFFFFF !important;
            box-shadow: 0 4px 16px rgba(234, 88, 12, 0.35);
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #FB923C 0%, #EA580C 100%);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(234, 88, 12, 0.45);
        }
        .btn-danger {
            background: rgba(239, 68, 68, 0.15);
            color: #F87171;
            border: 1px solid rgba(239, 68, 68, 0.3);
            margin-top: 12px;
            font-size: 13.5px;
            padding: 12px 20px;
        }
        .btn-danger:hover {
            background: rgba(239, 68, 68, 0.25);
            color: #fff;
        }
        .btn-secondary {
            background: #1F2937;
            color: #F3F4F6;
            margin-top: 10px;
            font-size: 14px;
            padding: 12px 20px;
        }
        .btn-secondary:hover {
            background: #374151;
        }
        .alert {
            padding: 14px 18px;
            border-radius: 12px;
            font-size: 13.5px;
            margin-bottom: 20px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            line-height: 1.5;
        }
        .alert-danger {
            background: rgba(239, 68, 68, 0.12);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #FCA5A5;
        }
        .alert-success {
            background: rgba(16, 185, 129, 0.12);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: #6EE7B7;
        }
        .alert-warning {
            background: rgba(245, 158, 11, 0.12);
            border: 1px solid rgba(245, 158, 11, 0.3);
            color: #FCD34D;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }
        @media (max-width: 550px) {
            .stats-grid { grid-template-columns: 1fr 1fr; }
        }
        .stat-card {
            background: #0B0F19;
            border: 1px solid #1F2937;
            border-radius: 12px;
            padding: 14px 12px;
            text-align: center;
        }
        .stat-value {
            font-size: 22px;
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
    </style>
</head>
<body>

<div class="installer-card">
    <div class="header">
        <div class="logo-wrap">
            <div class="logo-icon">U</div>
            <div class="logo-text">Ubuy<span>ee</span></div>
        </div>
        <h2 style="font-size: 20px; font-weight: 800; color: #FFFFFF; margin-bottom: 6px;">Live Database Installer &amp; Uploader</h2>
        <p class="subtitle">আপনার লাইভ ডোমেইনে সম্পূর্ণ ডেটাবেজ এক ক্লিকে ইনস্টল ও আপডেট করুন</p>
    </div>

    <?php if (!empty($installError)): ?>
        <div class="alert alert-danger">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
            <div>
                <strong>ইমপোর্ট ত্রুটি (Import Failed):</strong><br>
                <?= htmlspecialchars($installError) ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if (!empty($deleteError)): ?>
        <div class="alert alert-warning">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            <div><?= htmlspecialchars($deleteError) ?></div>
        </div>
    <?php endif; ?>

    <?php if ($step === 'success'): ?>
        <!-- ── SUCCESS STATE ── -->
        <div class="alert alert-success">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            <div>
                <strong style="font-size: 16px;">অভিনন্দন! ডেটাবেজ সফলভাবে ইনস্টল ও আপলোড হয়েছে!</strong><br>
                সমস্ত টেবিল, প্রোডাক্ট ক্যাটালগ ও অ্যাডমিন কনফিগারেশন রিস্টোর সম্পন্ন হয়েছে।
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value"><?= (int) ($stats['tables'] ?? 46) ?></div>
                <div class="stat-label">Tables Created</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= (int) ($stats['queries'] ?? 0) ?></div>
                <div class="stat-label">Queries Executed</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= (int) ($stats['products'] ?? 0) ?></div>
                <div class="stat-label">Catalog Products</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= (int) ($stats['brands'] ?? 0) ?></div>
                <div class="stat-label">Official Brands</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= (int) ($stats['categories'] ?? 0) ?></div>
                <div class="stat-label">Categories</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= (int) ($stats['settings'] ?? 0) ?></div>
                <div class="stat-label">Config Settings</div>
            </div>
        </div>

        <div class="section-box">
            <div class="section-title">
                <span>অফিসিয়াল অ্যাডমিন লগইন ক্রেডেনশিয়াল</span>
                <span class="badge badge-success">সক্রিয়</span>
            </div>
            <div class="code-box">
                <div><strong>Admin Login URL:</strong> <a href="/admin/login" target="_blank" style="color: #6EE7B7; text-decoration: underline;">/admin/login</a></div>
                <div><strong>Admin Email:</strong> <span style="color: #FCD34D;">admin@techstore.com</span></div>
                <div><strong>Admin Password:</strong> <span style="color: #FCD34D;">AdminPassword2026!</span></div>
                <div><strong>Role:</strong> Super Administrator</div>
            </div>
        </div>

        <div style="display: flex; gap: 12px; margin-bottom: 12px; flex-wrap: wrap;">
            <a href="/admin/login" class="btn btn-primary" style="flex: 1; min-width: 220px;">
                <span>অ্যাডমিন ড্যাশবোর্ডে প্রবেশ করুন &rarr;</span>
            </a>
            <a href="/" class="btn btn-secondary" style="flex: 1; min-width: 220px; margin-top: 0;">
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
            <a href="/admin/login" class="btn btn-primary" style="flex: 1; min-width: 200px;">
                <span>অ্যাডমিন প্যানেলে যান &rarr;</span>
            </a>
            <a href="/" class="btn btn-secondary" style="flex: 1; min-width: 200px; margin-top: 0;">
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
                <span>PHP ভার্সন (&ge; 8.2)</span>
                <span class="badge <?= $phpVersionOk ? 'badge-success' : 'badge-danger' ?>"><?= PHP_VERSION ?></span>
            </div>
            <div class="check-item">
                <span>PDO &amp; MySQL এক্সটেনশন</span>
                <span class="badge <?= ($extPdo && $extPdoMysql) ? 'badge-success' : 'badge-danger' ?>"><?= ($extPdo && $extPdoMysql) ? 'সক্রিয় (Active)' : 'অনুপস্থিত' ?></span>
            </div>
            <div class="check-item">
                <span>প্রয়োজনীয় এক্সটেনশন (mbstring, openssl, json)</span>
                <span class="badge <?= ($extMbstring && $extOpenssl && $extJson) ? 'badge-success' : 'badge-danger' ?>"><?= ($extMbstring && $extOpenssl && $extJson) ? 'সক্রিয় (Active)' : 'অনুপস্থিত' ?></span>
            </div>
            <div class="check-item">
                <span>SQL ব্যাকআপ ডাম্প ফাইল</span>
                <span class="badge <?= $sqlFileOk ? 'badge-success' : 'badge-danger' ?>">
                    <?= $sqlFileOk ? 'পাওয়া গেছে (' . round(filesize($sqlFile) / 1024, 1) . ' KB)' : 'পাওয়া যায়নি' ?>
                </span>
            </div>
        </div>

        <!-- 2. Database Connection Credentials Form (Pre-filled from .env with full editability) -->
        <form method="POST" id="installForm">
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
                        <input type="text" id="db_host" name="db_host" class="form-input" value="<?= htmlspecialchars($dbHost) ?>" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="db_port">Port</label>
                        <input type="text" id="db_port" name="db_port" class="form-input" value="<?= htmlspecialchars($dbPort) ?>" required>
                    </div>

                    <div class="form-group full-width">
                        <label class="form-label" for="db_name">Database Name</label>
                        <input type="text" id="db_name" name="db_name" class="form-input" value="<?= htmlspecialchars($dbName) ?>" required>
                        <small style="font-size: 11px; color: #9CA3AF;">cPanel বা হোস্টিং প্যানেলে তৈরি করা ডেটাবেজের নাম দিন (যেমন: <code>username_dbname</code>)</small>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="db_user">Database Username</label>
                        <input type="text" id="db_user" name="db_user" class="form-input" value="<?= htmlspecialchars($dbUser) ?>" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="db_password">Database Password</label>
                        <input type="password" id="db_password" name="db_password" class="form-input" value="<?= htmlspecialchars($dbPass) ?>" placeholder="Enter DB Password">
                    </div>
                </div>

                <?php if (!$dbConnected && !empty($dbConnectMsg)): ?>
                    <div style="margin-top: 14px; padding: 10px 14px; background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.25); border-radius: 8px; color: #FCA5A5; font-size: 12px; line-height: 1.5;">
                        <strong>কানেকশন নোটিশ:</strong> <?= htmlspecialchars($dbConnectMsg) ?><br>
                        <span style="color: #E5E7EB;">হোস্টিং প্যানেলের সঠিক DB নাম, ইউজার ও পাসওয়ার্ড পূরণ করে নিচের বাটনে ক্লিক করুন।</span>
                    </div>
                <?php endif; ?>
            </div>

            <!-- 3. One-Click Upload & Install Button -->
            <button type="submit" id="btnInstall" class="btn btn-primary" <?= !$sqlFileOk ? 'disabled style="opacity: 0.5; cursor: not-allowed;"' : '' ?> onclick="startInstallation();">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                <span id="btnText">এক ক্লিকে ডেটাবেজ আপলোড করুন (Upload &amp; Install DB)</span>
            </button>
        </form>

        <script>
        function startInstallation() {
            const btn = document.getElementById('btnInstall');
            const txt = document.getElementById('btnText');
            btn.disabled = true;
            btn.style.opacity = '0.75';
            btn.style.cursor = 'wait';
            txt.innerHTML = 'ডেটাবেজ আপলোড হচ্ছে... অনুগ্রহ করে অপেক্ষা করুন (Uploading DB...)';
            document.getElementById('installForm').submit();
        }
        </script>
    <?php endif; ?>

    <div style="text-align: center; margin-top: 24px; font-size: 12px; color: var(--text-muted); border-top: 1px solid #1F2937; padding-top: 16px;">
        Ubuyee Flagship E-Commerce Platform &bull; Production Installer &copy; <?= date('Y') ?>
    </div>
</div>

</body>
</html>
