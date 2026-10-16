<?php

declare(strict_types=1);

/**
 * Premium Tech E-Commerce Platform
 * Production Scheduled Tasks / Cron Runner (bin/cron.php)
 *
 * Usage:
 *   php bin/cron.php               # Run all scheduled maintenance tasks
 *   php bin/cron.php --task=cache  # Run only cache cleanup
 *   php bin/cron.php --task=coupons
 *   php bin/cron.php --task=carts
 *   php bin/cron.php --task=logs
 */

if (php_sapi_name() !== 'cli') {
    http_response_code(403);
    echo "Forbidden: CLI access only.\n";
    exit(1);
}

define('ROOT_PATH', dirname(__DIR__));

require_once ROOT_PATH . '/app/Helpers/Env.php';
require_once ROOT_PATH . '/app/Helpers/Config.php';
require_once ROOT_PATH . '/app/Helpers/functions.php';

// PSR-4 Autoloader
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

// Load environment configuration
\App\Helpers\Env::load(ROOT_PATH . '/.env');

// Set timezone
date_default_timezone_set(config('app.timezone', 'Asia/Dhaka'));

class CronScheduler
{
    private string $startTime;
    private array $summary = [];

    public function __construct()
    {
        $this->startTime = date('Y-m-d H:i:s');
    }

    public function run(string $targetTask = 'all'): int
    {
        $this->log("Starting Scheduled Tasks Runner at {$this->startTime}");
        $this->log("Environment: " . config('app.env', 'production'));

        $exitCode = 0;

        try {
            if ($targetTask === 'all' || $targetTask === 'coupons') {
                $this->cleanupExpiredCoupons();
            }

            if ($targetTask === 'all' || $targetTask === 'carts') {
                $this->cleanupStaleCarts();
            }

            if ($targetTask === 'all' || $targetTask === 'cache') {
                $this->cleanupExpiredCache();
            }

            if ($targetTask === 'all' || $targetTask === 'logs') {
                $this->rotateApplicationLogs();
            }

            if ($targetTask === 'all' || $targetTask === 'rate_limits') {
                $this->cleanupRateLimits();
            }

            if ($targetTask === 'all' || $targetTask === 'inactivity') {
                $this->processUnverifiedAccountLifecycles();
            }

            if ($targetTask === 'backup') {
                $this->runScheduledBackup();
            }

            $this->log("Scheduled maintenance completed successfully.");
            $this->printSummary();

        } catch (\Throwable $e) {
            $this->log("CRON ERROR: " . $e->getMessage());
            $this->log($e->getTraceAsString());
            $exitCode = 1;
        }

        return $exitCode;
    }

    /**
     * Deactivate coupons whose end_date has passed.
     */
    private function cleanupExpiredCoupons(): void
    {
        $this->log("Checking for expired coupon campaigns...");
        $db = \App\Core\Database::getConnection();

        // Check if coupons table exists
        $stmt = $db->query("SHOW TABLES LIKE 'coupons'");
        if (!$stmt->fetch()) {
            $this->summary['coupons'] = 'Skipped (coupons table does not exist)';
            return;
        }

        $now = date('Y-m-d H:i:s');
        $sql = "UPDATE coupons SET status = 'inactive' WHERE status = 'active' AND end_date IS NOT NULL AND end_date < :now";
        $updateStmt = $db->prepare($sql);
        $updateStmt->execute([':now' => $now]);
        $affected = $updateStmt->rowCount();

        $this->log("Expired coupons deactivated: {$affected}");
        $this->summary['coupons'] = "{$affected} expired coupons deactivated";
    }

    /**
     * Clean abandoned carts older than 30 days.
     */
    private function cleanupStaleCarts(): void
    {
        $this->log("Cleaning stale carts older than 30 days...");
        $db = \App\Core\Database::getConnection();

        $stmt = $db->query("SHOW TABLES LIKE 'carts'");
        if (!$stmt->fetch()) {
            $this->summary['carts'] = 'Skipped (carts table does not exist)';
            return;
        }

        $cutoff = date('Y-m-d H:i:s', strtotime('-30 days'));

        // Remove old carts (foreign key cascades to cart_items automatically)
        $deleteCartsSql = "DELETE FROM carts WHERE updated_at < :cutoff";
        $cartsStmt = $db->prepare($deleteCartsSql);
        $cartsStmt->execute([':cutoff' => $cutoff]);
        $deletedCarts = $cartsStmt->rowCount();

        $this->log("Stale carts purged: {$deletedCarts} carts");
        $this->summary['carts'] = "{$deletedCarts} stale carts purged";
    }

    /**
     * Remove stale and expired application cache files.
     */
    private function cleanupExpiredCache(): void
    {
        $this->log("Pruning expired cache files in storage/cache/...");
        $cacheDir = ROOT_PATH . '/storage/cache';
        if (!is_dir($cacheDir)) {
            $this->summary['cache'] = 'Skipped (cache directory does not exist)';
            return;
        }

        $deletedFiles = 0;
        $now = time();

        $files = glob($cacheDir . '/*.cache');
        if (is_array($files)) {
            foreach ($files as $file) {
                if (is_file($file)) {
                    $content = @file_get_contents($file);
                    if ($content !== false && strlen($content) >= 10) {
                        $expiresAt = (int) substr($content, 0, 10);
                        if ($expiresAt > 0 && $expiresAt < $now) {
                            @unlink($file);
                            $deletedFiles++;
                        }
                    }
                }
            }
        }

        $this->log("Expired cache files purged: {$deletedFiles}");
        $this->summary['cache'] = "{$deletedFiles} expired cache files purged";
    }

    /**
     * Clean rate limit logs older than 1 hour.
     */
    private function cleanupRateLimits(): void
    {
        $rateLimitDir = ROOT_PATH . '/storage/cache/rate_limits';
        if (!is_dir($rateLimitDir)) {
            $this->summary['rate_limits'] = 'Skipped (no rate limit dir)';
            return;
        }

        $deleted = 0;
        $cutoff = time() - 3600; // 1 hour ago
        $files = glob($rateLimitDir . '/*');
        if (is_array($files)) {
            foreach ($files as $file) {
                if (is_file($file) && basename($file) !== '.gitkeep') {
                    if (filemtime($file) < $cutoff) {
                        @unlink($file);
                        $deleted++;
                    }
                }
            }
        }

        $this->summary['rate_limits'] = "{$deleted} stale rate limit tracking entries cleared";
    }

    /**
     * Rotate log file if it exceeds 10MB.
     */
    private function rotateApplicationLogs(): void
    {
        $logFile = ROOT_PATH . '/storage/logs/app.log';
        if (!file_exists($logFile)) {
            $this->summary['logs'] = 'OK (app.log does not exist yet)';
            return;
        }

        $maxBytes = 10 * 1024 * 1024; // 10 MB
        $size = filesize($logFile);

        if ($size !== false && $size > $maxBytes) {
            $archivedName = ROOT_PATH . '/storage/logs/app-' . date('Y-m-d-His') . '.log';
            if (rename($logFile, $archivedName)) {
                touch($logFile);
                $this->log("Log rotated: {$archivedName} (" . round($size / (1024 * 1024), 2) . " MB)");
                $this->summary['logs'] = "Rotated to " . basename($archivedName);
            } else {
                $this->summary['logs'] = "Failed to rename log file";
            }
        } else {
            $sizeKb = round(($size ?: 0) / 1024, 2);
            $this->summary['logs'] = "OK ({$sizeKb} KB, under 10 MB limit)";
        }
    }

    /**
     * Process 3-Day, 7-Day Inactivity Warnings & 14-Day Account Auto-Suspension.
     */
    private function processUnverifiedAccountLifecycles(): void
    {
        $this->log("Processing unverified account inactivity lifecycles...");
        $userRepo = new \App\Repositories\UserRepository();
        $mailService = new \App\Services\Mail\MailService();

        // 1. Day 3 Inactivity Warning (1st Notice)
        $day3Users = $userRepo->getUnverifiedUsersForInactivity(3, 'inactivity_warning_3d_at', 50);
        $day3Count = 0;
        foreach ($day3Users as $u) {
            $sent = $mailService->sendInactivityWarning3d((string) $u['email'], (string) $u['name']);
            if ($sent) {
                $userRepo->recordInactivityWarningSent((int) $u['id'], 'inactivity_warning_3d_at');
                $day3Count++;
            }
        }

        // 2. Day 7 Final Deletion Warning (2nd Notice)
        $day7Users = $userRepo->getUnverifiedUsersForInactivity(7, 'inactivity_warning_7d_at', 50);
        $day7Count = 0;
        foreach ($day7Users as $u) {
            $sent = $mailService->sendInactivityWarning7d((string) $u['email'], (string) $u['name']);
            if ($sent) {
                $userRepo->recordInactivityWarningSent((int) $u['id'], 'inactivity_warning_7d_at');
                $day7Count++;
            }
        }

        // 3. Day 14 Account Removal / Auto-Ban Notice
        $day14Users = $userRepo->getUnverifiedUsersForPurge(14, 50);
        $day14Count = 0;
        foreach ($day14Users as $u) {
            $sent = $mailService->sendAccountPurged((string) $u['email'], (string) $u['name']);
            $banned = $userRepo->banUnverifiedAccount((int) $u['id']);
            if ($banned) {
                $day14Count++;
            }
        }

        $this->log("Inactivity Lifecycle processed: {$day3Count} 3-Day notices, {$day7Count} 7-Day notices, {$day14Count} accounts suspended.");
        $this->summary['inactivity'] = "{$day3Count} Day-3 notices, {$day7Count} Day-7 notices, {$day14Count} Day-14 suspensions";
    }

    /**
     * Run automated database backup.
     */
    private function runScheduledBackup(): void
    {
        $this->log("Running scheduled database backup...");
        require_once ROOT_PATH . '/bin/backup.php';
        $dbManager = new DatabaseBackupManager();
        $res = $dbManager->backup();
        $dbManager->pruneOldBackups(10, 30);
        $this->log("Scheduled backup created: " . basename($res['file']));
        $this->summary['backup'] = "Created " . basename($res['file']) . " ({$res['size_formatted']})";
    }

    private function log(string $msg): void
    {
        $time = date('Y-m-d H:i:s');
        echo "[{$time}] {$msg}\n";

        // Also write to cron.log
        $cronLog = ROOT_PATH . '/storage/logs/cron.log';
        @file_put_contents($cronLog, "[{$time}] {$msg}\n", FILE_APPEND);
    }

    private function printSummary(): void
    {
        echo "\n=== Scheduled Maintenance Summary ===\n";
        foreach ($this->summary as $task => $result) {
            echo sprintf("  %-15s : %s\n", ucfirst($task), $result);
        }
        echo "======================================\n\n";
    }
}

// Parse CLI options
$options = getopt('', ['task:']);
$targetTask = $options['task'] ?? 'all';

$scheduler = new CronScheduler();
$status = $scheduler->run((string) $targetTask);
exit($status);
