<?php

declare(strict_types=1);

/**
 * Premium Tech E-Commerce Platform
 * Production File Permissions & Security Auditor (bin/check_permissions.php)
 *
 * Checks:
 *   1. Writable directories (storage/, storage/cache/, storage/logs/, public/uploads/)
 *   2. Read-only application files and directories
 *   3. Secret files protection (.env, .git)
 *   4. Directory permissions (755) and file permissions (644) on POSIX systems
 */

if (php_sapi_name() !== 'cli') {
    http_response_code(403);
    echo "Forbidden: CLI access only.\n";
    exit(1);
}

define('ROOT_PATH', dirname(__DIR__));

echo "========================================================\n";
echo " Production Filesystem & Permissions Audit\n";
echo "========================================================\n";

$isWindows = strtoupper(substr(PHP_OS, 0, 3)) === 'WIN';
$issues = [];
$warnings = [];
$passed = 0;

function checkWritable(string $path, string $label, int &$passed, array &$issues): void {
    if (!file_exists($path)) {
        $issues[] = "Missing directory: {$label} ({$path})";
        echo "  [FAIL] {$label}: Directory does not exist!\n";
        return;
    }

    if (is_writable($path)) {
        $passed++;
        echo "  [PASS] {$label}: Writable\n";
    } else {
        $issues[] = "Not writable: {$label} ({$path})";
        echo "  [FAIL] {$label}: NOT writable! Permissions need adjustment.\n";
    }
}

function checkPermissions(string $path, int $expectedMode, string $label, bool $isWindows, int &$passed, array &$warnings): void {
    if (!file_exists($path)) return;

    if ($isWindows) {
        // Windows ACLs don't map 1-to-1 to POSIX octal modes, but check readability/writability
        if (is_readable($path)) {
            $passed++;
            echo "  [PASS] {$label}: Accessible (Windows ACL active)\n";
        }
    } else {
        $perms = fileperms($path) & 0777;
        if ($perms === $expectedMode) {
            $passed++;
            echo "  [PASS] {$label}: Mode " . sprintf('%04o', $perms) . "\n";
        } else {
            $warnings[] = "{$label} mode is " . sprintf('%04o', $perms) . ", recommended is " . sprintf('%04o', $expectedMode);
            echo "  [WARN] {$label}: Mode is " . sprintf('%04o', $perms) . " (Recommended: " . sprintf('%04o', $expectedMode) . ")\n";
        }
    }
}

echo "\n1. Checking Required Writable Directories:\n";
$writableDirs = [
    ROOT_PATH . '/storage' => 'storage/',
    ROOT_PATH . '/storage/logs' => 'storage/logs/',
    ROOT_PATH . '/storage/cache' => 'storage/cache/',
    ROOT_PATH . '/storage/cache/views' => 'storage/cache/views/',
    ROOT_PATH . '/storage/cache/data' => 'storage/cache/data/',
    ROOT_PATH . '/storage/cache/routes' => 'storage/cache/routes/',
    ROOT_PATH . '/storage/cache/rate_limits' => 'storage/cache/rate_limits/',
    ROOT_PATH . '/public/uploads' => 'public/uploads/',
    ROOT_PATH . '/public/uploads/avatars' => 'public/uploads/avatars/',
    ROOT_PATH . '/public/uploads/products' => 'public/uploads/products/',
    ROOT_PATH . '/public/uploads/banners' => 'public/uploads/banners/',
];

foreach ($writableDirs as $dir => $label) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }
    checkWritable($dir, $label, $passed, $issues);
}

echo "\n2. Checking Recommended Permissions (755 dirs, 644 files on POSIX):\n";
$dirsToCheck = [
    ROOT_PATH . '/app' => 'app/ directory',
    ROOT_PATH . '/config' => 'config/ directory',
    ROOT_PATH . '/resources' => 'resources/ directory',
    ROOT_PATH . '/routes' => 'routes/ directory',
    ROOT_PATH . '/public' => 'public/ directory',
];
foreach ($dirsToCheck as $dir => $label) {
    checkPermissions($dir, 0755, $label, $isWindows, $passed, $warnings);
}

$filesToCheck = [
    ROOT_PATH . '/public/index.php' => 'public/index.php',
    ROOT_PATH . '/config/app.php' => 'config/app.php',
    ROOT_PATH . '/config/database.php' => 'config/database.php',
    ROOT_PATH . '/config/session.php' => 'config/session.php',
    ROOT_PATH . '/public/.htaccess' => 'public/.htaccess',
];
foreach ($filesToCheck as $file => $label) {
    checkPermissions($file, 0644, $label, $isWindows, $passed, $warnings);
}

echo "\n3. Checking Web Access Shielding:\n";
$htaccessShields = [
    ROOT_PATH . '/public/.htaccess' => 'Public .htaccess (Dotfile Shield & Routing)',
    ROOT_PATH . '/public/uploads/.htaccess' => 'Uploads .htaccess (Script Execution Blocker)',
    ROOT_PATH . '/storage/.htaccess' => 'Storage .htaccess (All Denied Shield)',
];

foreach ($htaccessShields as $file => $label) {
    if (file_exists($file)) {
        $passed++;
        echo "  [PASS] {$label}: Present\n";
    } else {
        $issues[] = "Missing security configuration: {$label}";
        echo "  [FAIL] {$label}: Missing!\n";
    }
}

echo "\n4. Checking Sensitive Files Exclusion (.gitignore):\n";
$gitignore = ROOT_PATH . '/.gitignore';
if (file_exists($gitignore)) {
    $content = file_get_contents($gitignore);
    if (str_contains($content, '.env') && str_contains($content, 'storage/logs')) {
        $passed++;
        echo "  [PASS] .gitignore correctly shields .env and storage logs\n";
    } else {
        $issues[] = ".gitignore does not shield .env or logs";
        echo "  [FAIL] .gitignore missing critical exclusions!\n";
    }
} else {
    $issues[] = "Missing .gitignore file";
    echo "  [FAIL] Missing .gitignore file!\n";
}

echo "\n========================================================\n";
echo " Audit Summary: {$passed} checks passed\n";
if (!empty($issues)) {
    echo " FAILURES DETECTED (" . count($issues) . "):\n";
    foreach ($issues as $issue) {
        echo "   - {$issue}\n";
    }
    echo "========================================================\n";
    exit(1);
} else {
    echo " RESULT: All critical filesystem requirements PASSED!\n";
    if (!empty($warnings)) {
        echo " Notes (" . count($warnings) . "):\n";
        foreach ($warnings as $warn) {
            echo "   - {$warn}\n";
        }
    }
    echo "========================================================\n";
    exit(0);
}
