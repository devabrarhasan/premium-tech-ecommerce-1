<?php

declare(strict_types=1);

/**
 * Premium Tech E-Commerce (Ubuyee)
 * Web-Based One-Click Database Installer & Setup Wizard
 *
 * File: public/install.php
 */

@ini_set('display_errors', '1');
@error_reporting(E_ALL);
@set_time_limit(300);
@ini_set('memory_limit', '256M');

define('ROOT_PATH', dirname(__DIR__));
$lockFile = ROOT_PATH . '/storage/installed.lock';
$envFile  = ROOT_PATH . '/.env';
$sqlFile  = ROOT_PATH . '/database/backup_full_premium_tech_db.sql';

// Handle self-delete request for maximum security
if (isset($_POST['action']) && $_POST['action'] === 'delete_installer') {
    $selfFile = __FILE__;
    $rootFile = ROOT_PATH . '/install.php';
    if (file_exists($rootFile)) {
        @unlink($rootFile);
    }
    if (@unlink($selfFile)) {
        header('Location: /?installed=success');
        exit;
    } else {
        $deleteError = "Could not automatically delete install.php. Please delete it manually from public/install.php for security.";
    }
}

// Robust native .env loader with fallback
if (file_exists($envFile)) {
    $envLines = @file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
    foreach ($envLines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }
        if (strpos($line, '=') !== false) {
            [$name, $value] = explode('=', $line, 2);
            $name = trim($name);
            $value = trim($value, " \t\n\r\0\x0B\"'");
            if (!isset($_ENV[$name])) {
                $_ENV[$name] = $value;
                putenv("{$name}={$value}");
            }
        }
    }
}

// Helper to get environment variable with fallback
function getEnvVal(string $key, string $default = ''): string {
    $val = $_ENV[$key] ?? getenv($key);
    if ($val === false || $val === null || $val === '') {
        return $default;
    }
    return trim((string) $val);
}

// Read database config from .env or POST
$dbHost = getEnvVal('DB_HOST', 'localhost');
$dbPort = getEnvVal('DB_PORT', '3306');
$dbName = getEnvVal('DB_NAME', 'premium_tech_db');
$dbUser = getEnvVal('DB_USER', 'root');
$dbPass = getEnvVal('DB_PASSWORD', '');

$isLocked = file_exists($lockFile);
$step = $_GET['step'] ?? ($isLocked ? 'locked' : 'check');

$installError = null;
$installSuccess = null;
$stats = [];

// Handle Database Import Action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'install') {
    try {
        if (!file_exists($sqlFile)) {
            throw new RuntimeException("SQL dump file not found at: {$sqlFile}");
        }

        // 1. Test PDO connection
        $dsn = "mysql:host={$dbHost};port={$dbPort};charset=utf8mb4";
        $pdo = new PDO($dsn, $dbUser, $dbPass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        // 2. Ensure database exists (safe fallback for shared hosting / cPanel where user lacks global CREATE privilege)
        try {
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        } catch (Throwable $dbCreateEx) {
            // Expected on cPanel/shared hosting if DB was pre-created via cPanel UI
        }
        $pdo->exec("USE `{$dbName}`");

        // 3. Disable foreign keys & strict checks for safe dump restoration
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
        $pdo->exec("SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';");

        // 4. Read SQL file and normalize encoding
        $sqlContent = file_get_contents($sqlFile);
        if ($sqlContent === false || strlen($sqlContent) < 100) {
            throw new RuntimeException("Failed to read SQL backup file or file is empty.");
        }

        // Auto-detect and handle UTF-16LE, UTF-16BE, null bytes, or UTF-8 BOM
        if (substr($sqlContent, 0, 2) === "\xFF\xFE") {
            $sqlContent = mb_convert_encoding(substr($sqlContent, 2), 'UTF-8', 'UTF-16LE');
        } elseif (substr($sqlContent, 0, 2) === "\xFE\xFF") {
            $sqlContent = mb_convert_encoding(substr($sqlContent, 2), 'UTF-8', 'UTF-16BE');
        } elseif (substr($sqlContent, 0, 3) === "\xEF\xBB\xBF") {
            $sqlContent = substr($sqlContent, 3);
        } elseif (strpos(substr($sqlContent, 0, 50), "\x00") !== false) {
            $sqlContent = mb_convert_encoding($sqlContent, 'UTF-8', 'UTF-16');
        }

        // 5. Parse and execute statements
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
                if ($char === "'" || $char === '"') {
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

        $executedCount = 0;
        $tablesMap = [];

        foreach ($statements as $stmt) {
            $cleanLines = [];
            foreach (explode("\n", $stmt) as $line) {
                $lineTrimmed = trim($line);
                // Strip standard comments (-- and # and multi-line comments), but keep MariaDB conditional comments /*! ... */
                if (!str_starts_with($lineTrimmed, '--') && !str_starts_with($lineTrimmed, '#') && !(str_starts_with($lineTrimmed, '/*') && !str_starts_with($lineTrimmed, '/*!'))) {
                    $cleanLines[] = $line;
                }
            }
            $cleanStmt = trim(implode("\n", $cleanLines));
            if (empty($cleanStmt)) {
                continue;
            }

            if (preg_match('/(?:CREATE TABLE|INSERT INTO|DROP TABLE IF EXISTS)\s+[`]?([a-zA-Z0-9_]+)[`]?/i', $cleanStmt, $m)) {
                $tablesMap[$m[1]] = true;
            }

            try {
                $pdo->exec($cleanStmt);
                $executedCount++;
            } catch (PDOException $pe) {
                throw new RuntimeException("SQL Execution Error on statement #{$executedCount}: " . $pe->getMessage() . " | Query snippet: " . substr($cleanStmt, 0, 150));
            }
        }

        // Re-enable foreign keys
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");

        // 6. Gather imported statistics
        $actualTables = $pdo->query("SHOW TABLES FROM `{$dbName}`")->fetchAll(PDO::FETCH_COLUMN);
        $productCount = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
        $brandCount   = $pdo->query("SELECT COUNT(*) FROM brands")->fetchColumn();
        $catCount     = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();

        // 7. Write lock file
        @file_put_contents($lockFile, "Installed successfully on " . date('Y-m-d H:i:s') . "\nDatabase: {$dbName}\nTables: " . count($actualTables));

        $stats = [
            'tables'    => count($actualTables),
            'queries'   => $executedCount,
            'products'  => $productCount,
            'brands'    => $brandCount,
            'categories'=> $catCount,
        ];

        $step = 'success';
        $installSuccess = true;

    } catch (Throwable $e) {
        $installError = $e->getMessage();
    }
}

// System Environment Checks
$phpVersionOk = version_compare(PHP_VERSION, '8.2.0', '>=');
$extPdo       = extension_loaded('pdo');
$extPdoMysql  = extension_loaded('pdo_mysql');
$extMbstring  = extension_loaded('mbstring');
$extOpenssl   = extension_loaded('openssl');
$extJson      = extension_loaded('json');
$extGd        = extension_loaded('gd');
$sqlFileOk    = file_exists($sqlFile);
$envFileOk    = file_exists($envFile);

$allSystemChecksPass = $phpVersionOk && $extPdo && $extPdoMysql && $extMbstring && $extOpenssl && $extJson && $sqlFileOk && $envFileOk;

// Test DB Connection for display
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
    <title>Ubuyee - 1-Click Database Setup & Installer</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #F97316;
            --primary-hover: #EA580C;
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
            padding: 24px 16px;
            background-image: 
                radial-gradient(at 0% 0%, rgba(249, 115, 22, 0.12) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(249, 115, 22, 0.08) 0px, transparent 50%);
        }
        .installer-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 20px;
            max-width: 680px;
            width: 100%;
            padding: 40px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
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
            background: linear-gradient(90deg, #F97316, #FB923C, #F97316);
        }
        .header {
            text-align: center;
            margin-bottom: 32px;
        }
        .logo-wrap {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
        }
        .logo-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, #F97316, #EA580C);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 800;
            font-size: 22px;
            box-shadow: 0 4px 14px rgba(249, 115, 22, 0.4);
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
            font-size: 15px;
            margin-top: 4px;
        }
        .section-box {
            background: rgba(17, 24, 39, 0.6);
            border: 1px solid var(--card-border);
            border-radius: 14px;
            padding: 20px;
            margin-bottom: 24px;
        }
        .section-title {
            font-size: 14px;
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
            border-bottom: 1px solid rgba(31, 41, 55, 0.5);
            font-size: 14px;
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
            font-size: 12px;
            font-weight: 600;
        }
        .badge-success {
            background: rgba(16, 185, 129, 0.15);
            color: #34D399;
            border: 1px solid rgba(16, 185, 129, 0.25);
        }
        .badge-danger {
            background: rgba(239, 68, 68, 0.15);
            color: #F87171;
            border: 1px solid rgba(239, 68, 68, 0.25);
        }
        .badge-warning {
            background: rgba(245, 158, 11, 0.15);
            color: #FBBF24;
            border: 1px solid rgba(245, 158, 11, 0.25);
        }
        .code-box {
            background: #0B0F19;
            border: 1px solid #1F2937;
            border-radius: 8px;
            padding: 12px 14px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 13px;
            color: #E5E7EB;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 15px 24px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            border: none;
        }
        .btn-primary {
            background: linear-gradient(135deg, #F97316, #EA580C);
            color: #fff;
            box-shadow: 0 4px 16px rgba(249, 115, 22, 0.35);
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #FB923C, #F97316);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(249, 115, 22, 0.45);
        }
        .btn-danger {
            background: rgba(239, 68, 68, 0.15);
            color: #F87171;
            border: 1px solid rgba(239, 68, 68, 0.3);
            margin-top: 12px;
            font-size: 14px;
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
        }
        .btn-secondary:hover {
            background: #374151;
        }
        .alert {
            padding: 14px 18px;
            border-radius: 12px;
            font-size: 14px;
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
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }
        .stat-card {
            background: #0B0F19;
            border: 1px solid #1F2937;
            border-radius: 12px;
            padding: 14px;
            text-align: center;
        }
        .stat-value {
            font-size: 24px;
            font-weight: 800;
            color: var(--primary);
        }
        .stat-label {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 2px;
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
        <h2 style="font-size: 20px; font-weight: 700; margin-bottom: 6px;">1-Click Database Setup & Importer</h2>
        <p class="subtitle">আপনার ডোমেইন ও লাইভ সার্ভারে ডেটাবেজ ইমপোর্ট সম্পন্ন করুন</p>
    </div>

    <?php if (!empty($installError)): ?>
        <div class="alert alert-danger">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
            <div>
                <strong>ইমপোর্ট ব্যর্থ হয়েছে:</strong><br>
                <?= htmlspecialchars($installError) ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($step === 'success'): ?>
        <!-- SUCCESS STATE -->
        <div class="alert alert-success">
            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            <div>
                <strong style="font-size: 16px;">অভিনন্দন! ডেটাবেজ সফলভাবে ইমপোর্ট হয়েছে!</strong><br>
                আপনার ওয়েবসাইটটি এখন ব্যবহারের জন্য সম্পূর্ণ প্রস্তুত।
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value"><?= (int) ($stats['tables'] ?? 46) ?></div>
                <div class="stat-label">টেবিল তৈরি হয়েছে</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= (int) ($stats['products'] ?? 2) ?></div>
                <div class="stat-label">লাইভ প্রোডাক্ট ক্যাটালগ</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= (int) ($stats['brands'] ?? 8) ?></div>
                <div class="stat-label">অফিসিয়াল ব্র্যান্ডস</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= (int) ($stats['categories'] ?? 13) ?></div>
                <div class="stat-label">ক্যাটাগরি প্রস্তুত</div>
            </div>
        </div>

        <div class="section-box">
            <div class="section-title">ডিফল্ট অ্যাডমিন ক্রেডেনশিয়াল</div>
            <div class="code-box">
                <div><strong>Admin URL:</strong> <span style="color: #6EE7B7;">/admin/login</span></div>
                <div><strong>Email:</strong> <span style="color: #FCD34D;">admin@techstore.com</span></div>
                <div><strong>Password:</strong> <span style="color: #FCD34D;">password</span> (লগইন করে পরিবর্তন করুন)</div>
            </div>
        </div>

        <a href="/" class="btn btn-primary" style="margin-bottom: 10px;">
            <span>ওয়েবসাইটের হোমপেজে যান &rarr;</span>
        </a>

        <a href="/admin/login" class="btn btn-secondary">
            <span>অ্যাডমিন ড্যাশবোর্ডে লগইন করুন &rarr;</span>
        </a>

        <!-- Self-delete button for maximum production security -->
        <form method="POST" style="margin-top: 20px;">
            <input type="hidden" name="action" value="delete_installer">
            <button type="submit" class="btn btn-danger" onclick="return confirm('নিশ্চিত তো? সিকিউরিটির জন্য install.php ফাইলটি মুছে ফেলা হবে।');">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                <span>নিরাপত্তার স্বার্থে install.php ডিলিট করুন (Recommended)</span>
            </button>
        </form>

    <?php elseif ($step === 'locked'): ?>
        <!-- LOCKED STATE -->
        <div class="alert alert-warning">
            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
            <div>
                <strong>ইনস্টলেশন ইতিমধ্যেই সম্পন্ন হয়েছে!</strong><br>
                সাইটের সুরক্ষার জন্য ইনস্টলারটি লক করা আছে। আবার ইনস্টল করতে চাইলে <code>storage/installed.lock</code> ফাইলটি মুছে দিন অথবা নিচের বাটনে চাপুন।
            </div>
        </div>

        <div style="display: flex; gap: 12px; margin-bottom: 16px;">
            <a href="/" class="btn btn-primary" style="flex: 1;">হোমপেজে যান</a>
            <a href="/admin/login" class="btn btn-secondary" style="flex: 1;">অ্যাডমিন প্যানেল</a>
        </div>

        <form method="POST">
            <input type="hidden" name="action" value="install">
            <button type="submit" class="btn btn-danger" onclick="return confirm('সতর্কবার্তা: এটি আপনার বর্তমান ডেটাবেজের সমস্ত টেবিল ওভাররাইট করে ফ্রেশ ডেটা রিস্টোর করবে। আপনি কি নিশ্চিত?');">
                পুনরায় সম্পূর্ণ ডেটাবেজ রিস্টোর/ইমপোর্ট করুন
            </button>
        </form>

    <?php else: ?>
        <!-- NORMAL INSTALL / CHECK STATE -->
        <div class="section-box">
            <div class="section-title">
                <span>১. সার্ভার এনভায়রনমেন্ট চেক</span>
                <span><?= $allSystemChecksPass ? '<span class="badge badge-success">সব ঠিক আছে</span>' : '<span class="badge badge-danger">সমস্যা পাওয়া গেছে</span>' ?></span>
            </div>
            <div class="check-item">
                <span>PHP ভার্সন (৮.২ বা তার উপরে)</span>
                <span class="badge <?= $phpVersionOk ? 'badge-success' : 'badge-danger' ?>"><?= PHP_VERSION ?></span>
            </div>
            <div class="check-item">
                <span>PDO & MySQL এক্সটেনশন</span>
                <span class="badge <?= ($extPdo && $extPdoMysql) ? 'badge-success' : 'badge-danger' ?>"><?= ($extPdo && $extPdoMysql) ? 'সক্রিয়' : 'অনুপস্থিত' ?></span>
            </div>
            <div class="check-item">
                <span>প্রয়োজনীয় মডিউল (mbstring, openssl, json)</span>
                <span class="badge <?= ($extMbstring && $extOpenssl && $extJson) ? 'badge-success' : 'badge-danger' ?>"><?= ($extMbstring && $extOpenssl && $extJson) ? 'সক্রিয়' : 'অনুপস্থিত' ?></span>
            </div>
            <div class="check-item">
                <span>কনফিগারেশন ফাইল (.env)</span>
                <span class="badge <?= $envFileOk ? 'badge-success' : 'badge-danger' ?>"><?= $envFileOk ? 'পাওয়া গেছে' : 'অনুপস্থিত (.env তৈরি করুন)' ?></span>
            </div>
            <div class="check-item">
                <span>SQL ব্যাকআপ ডাম্প ফাইল</span>
                <span class="badge <?= $sqlFileOk ? 'badge-success' : 'badge-danger' ?>">
                    <?= $sqlFileOk ? 'পাওয়া গেছে (' . round(filesize($sqlFile) / 1024, 1) . ' KB)' : 'পাওয়া যায়নি' ?>
                </span>
            </div>
        </div>

        <div class="section-box">
            <div class="section-title">
                <span>২. ডেটাবেজ কানেকশন স্টেটাস</span>
                <span><?= $dbConnected ? '<span class="badge badge-success">কানেক্টেড</span>' : '<span class="badge badge-danger">ব্যর্থ</span>' ?></span>
            </div>
            <div class="code-box">
                <div><strong>Host:</strong> <?= htmlspecialchars($dbHost) ?>:<?= htmlspecialchars($dbPort) ?></div>
                <div><strong>Database:</strong> <?= htmlspecialchars($dbName) ?></div>
                <div><strong>User:</strong> <?= htmlspecialchars($dbUser) ?></div>
            </div>
            <?php if (!$dbConnected): ?>
                <div style="margin-top: 10px; color: #FCA5A5; font-size: 13px;">
                    <strong>কানেকশন এরর:</strong> <?= htmlspecialchars($dbConnectMsg) ?><br>
                    <small>দয়া করে আপনার সার্ভারের <code>.env</code> ফাইলে সঠিক DB_NAME, DB_USER ও DB_PASSWORD সেট করুন।</small>
                </div>
            <?php endif; ?>
        </div>

        <form method="POST">
            <input type="hidden" name="action" value="install">
            <button type="submit" class="btn btn-primary" <?= (!$sqlFileOk || !$dbConnected) ? 'disabled style="opacity: 0.5; cursor: not-allowed;"' : '' ?> onclick="this.innerHTML='ইমপোর্ট হচ্ছে, দয়া করে অপেক্ষা করুন...'; this.style.opacity='0.7';">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                <span>এক ক্লিকে ডেটাবেজ ইমপোর্ট করুন (Start 1-Click Install)</span>
            </button>
        </form>
    <?php endif; ?>

    <div style="text-align: center; margin-top: 24px; font-size: 13px; color: var(--text-muted);">
        Ubuyee Flagship E-Commerce Platform &copy; <?= date('Y') ?>
    </div>
</div>

</body>
</html>
