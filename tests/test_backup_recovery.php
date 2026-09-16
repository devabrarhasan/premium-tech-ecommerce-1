<?php

declare(strict_types=1);

/**
 * Premium Tech E-Commerce Platform
 * Automated Verification Suite: Step 55 - Backup & Recovery (Phase 21)
 *
 * Verifies:
 *   1. Backup Directory Structure & Git Exclusions
 *   2. Database Backup Generation & SQL Dump Syntax
 *   3. Uploads Media Archive Generation
 *   4. Full Live Test Backup, State Mutation & Restore Verification
 *   5. Log Rotation & Archival Management
 *   6. Retention Policy & File Pruning
 *   7. Cron Task Integration (--task=backup)
 *   8. Disaster Recovery Documentation Completeness
 */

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

\App\Helpers\Env::load(ROOT_PATH . '/.env');

require_once ROOT_PATH . '/bin/backup.php';
require_once ROOT_PATH . '/bin/restore.php';

class BackupRecoveryTester
{
    private int $passed = 0;
    private int $failed = 0;
    private array $failures = [];

    public function assert(string $description, bool $condition, string $details = ''): void
    {
        if ($condition) {
            $this->passed++;
            echo "  [PASS] {$description}\n";
        } else {
            $this->failed++;
            $msg = $details ? "{$description} - {$details}" : $description;
            $this->failures[] = $msg;
            echo "  [FAIL] {$description}" . ($details ? " ({$details})" : "") . "\n";
        }
    }

    public function run(): void
    {
        echo "========================================================================\n";
        echo " STEP 55: BACKUP & RECOVERY VERIFICATION SUITE\n";
        echo "========================================================================\n\n";

        $this->test1DirectoryStructureAndGit();
        $this->test2DatabaseBackupCreation();
        $this->test3UploadsArchiveCreation();
        $this->test4LiveBackupAndRestoreWorkflow();
        $this->test5LogManagementAndRotation();
        $this->test6RetentionPolicy();
        $this->test7CronBackupIntegration();
        $this->test8DocumentationCompleteness();

        $this->summary();
    }

    private function test1DirectoryStructureAndGit(): void
    {
        echo "1. Testing Backup Directory Structure & Git Protection:\n";

        $dbDir = ROOT_PATH . '/storage/backups/db';
        $uploadsDir = ROOT_PATH . '/storage/backups/uploads';

        $this->assert("storage/backups/db exists and is writable", is_dir($dbDir) && is_writable($dbDir));
        $this->assert("storage/backups/uploads exists and is writable", is_dir($uploadsDir) && is_writable($uploadsDir));
        $this->assert("storage/backups/db/.gitkeep exists", file_exists($dbDir . '/.gitkeep'));
        $this->assert("storage/backups/uploads/.gitkeep exists", file_exists($uploadsDir . '/.gitkeep'));

        $gitignore = file_get_contents(ROOT_PATH . '/.gitignore');
        $this->assert(".gitignore excludes storage/backups/**/*.sql", str_contains($gitignore, 'storage/backups/**/*.sql'));
        $this->assert(".gitignore excludes storage/backups/**/*.tar.gz", str_contains($gitignore, 'storage/backups/**/*.tar.gz'));
        $this->assert(".gitignore excludes storage/backups/**/*.zip", str_contains($gitignore, 'storage/backups/**/*.zip'));
        echo "\n";
    }

    private function test2DatabaseBackupCreation(): void
    {
        echo "2. Testing Database Backup Creation & SQL Dump Syntax:\n";

        $dbManager = new DatabaseBackupManager();
        $res = $dbManager->backup();

        $this->assert("Database dump file was created", file_exists($res['file']));
        $this->assert("Tables dumped > 20", $res['tables'] > 20, "Tables: {$res['tables']}");
        $this->assert("Rows dumped > 100", $res['rows'] > 100, "Rows: {$res['rows']}");
        $this->assert("Dump file size > 10 KB", $res['size_bytes'] > 10240, "Size: {$res['size_formatted']}");

        $sqlContent = file_get_contents($res['file']);
        $this->assert("SQL dump sets FOREIGN_KEY_CHECKS = 0", str_contains($sqlContent, 'SET FOREIGN_KEY_CHECKS = 0'));
        $this->assert("SQL dump sets NAMES utf8mb4", str_contains($sqlContent, 'SET NAMES utf8mb4'));
        $this->assert("SQL dump contains DROP TABLE IF EXISTS", str_contains($sqlContent, 'DROP TABLE IF EXISTS'));
        $this->assert("SQL dump contains CREATE TABLE", str_contains($sqlContent, 'CREATE TABLE'));
        $this->assert("SQL dump contains INSERT INTO", str_contains($sqlContent, 'INSERT INTO'));
        $this->assert("SQL dump sets FOREIGN_KEY_CHECKS = 1 at end", str_contains($sqlContent, 'SET FOREIGN_KEY_CHECKS = 1'));

        if (!empty($res['compressed_file'])) {
            $this->assert("Compressed .sql.gz file was created", file_exists($res['compressed_file']));
        }
        echo "\n";
    }

    private function test3UploadsArchiveCreation(): void
    {
        echo "3. Testing Media Uploads Archive Creation:\n";

        $uploadsManager = new UploadsBackupManager();
        $res = $uploadsManager->backup();

        $this->assert("Uploads archive file was created", file_exists($res['file']));
        $this->assert("Archive file count >= 1", $res['files_count'] >= 1, "Count: {$res['files_count']}");
        $this->assert("Archive file is not empty", filesize($res['file']) > 0);
        echo "\n";
    }

    private function test4LiveBackupAndRestoreWorkflow(): void
    {
        echo "4. Testing Live Backup, Canary Mutation, and Disaster Recovery Restore:\n";

        $db = \App\Core\Database::getConnection();

        // 1. Take clean baseline snapshot
        $dbManager = new DatabaseBackupManager();
        $baselineBackup = $dbManager->backup();
        $this->assert("Baseline snapshot created for restore test", file_exists($baselineBackup['file']));

        // 2. Insert canary mutation
        $canaryKey = 'canary_test_key_' . time();
        $canaryValue = 'canary_test_value_' . uniqid();
        $insertStmt = $db->prepare("INSERT INTO settings (`key`, `value`, `group`) VALUES (:k, :v, 'system')");
        $insertStmt->execute([':k' => $canaryKey, ':v' => $canaryValue]);

        // Verify canary row exists
        $checkStmt = $db->prepare("SELECT `value` FROM settings WHERE `key` = :k");
        $checkStmt->execute([':k' => $canaryKey]);
        $found = $checkStmt->fetchColumn();
        $this->assert("Canary test record successfully inserted into database", $found === $canaryValue);

        // 3. Execute restore from the baseline backup taken before the canary
        $restoreManager = new DatabaseRestoreManager();
        $restoreResult = $restoreManager->restore($baselineBackup['file']);

        $this->assert("Restore operation completed with statements executed", $restoreResult['statements'] > 0);
        $this->assert("Restore operation restored base tables", $restoreResult['tables_count'] > 20);

        // 4. Verify canary row is GONE (verifying true rollback to backup state)
        $verifyStmt = $db->prepare("SELECT COUNT(*) FROM settings WHERE `key` = :k");
        $verifyStmt->execute([':k' => $canaryKey]);
        $canaryCountAfterRestore = (int) $verifyStmt->fetchColumn();
        $this->assert("Canary mutation was cleanly rolled back after restore", $canaryCountAfterRestore === 0);

        // 5. Verify core database tables are healthy
        $settingsCount = (int) $db->query("SELECT COUNT(*) FROM settings")->fetchColumn();
        $productsCount = (int) $db->query("SELECT COUNT(*) FROM products")->fetchColumn();
        $usersCount = (int) $db->query("SELECT COUNT(*) FROM users")->fetchColumn();

        $this->assert("Settings table intact after restore ({$settingsCount} rows)", $settingsCount > 0);
        $this->assert("Products table intact after restore ({$productsCount} rows)", $productsCount > 0);
        $this->assert("Users table intact after restore ({$usersCount} rows)", $usersCount > 0);

        // 6. Test uploads restore
        $uploadsManager = new UploadsBackupManager();
        $uploadsArchive = $uploadsManager->backup();
        $uploadsRestore = new UploadsRestoreManager();
        $uploadsResult = $uploadsRestore->restore($uploadsArchive['file']);
        $this->assert("Uploads restore successfully extracted archive files", $uploadsResult['files_count'] >= 1);
        echo "\n";
    }

    private function test5LogManagementAndRotation(): void
    {
        echo "5. Testing Log Management & Rotation:\n";

        $logManager = new LogBackupManager();
        $res = $logManager->archive();

        $this->assert("Log manager archive method executes without error", is_array($res));
        $this->assert("Log manager reports rotation state boolean", is_bool($res['rotated']));

        $appLog = ROOT_PATH . '/storage/logs/app.log';
        $this->assert("storage/logs/app.log exists or is ready", file_exists($appLog) || is_dir(dirname($appLog)));
        echo "\n";
    }

    private function test6RetentionPolicy(): void
    {
        echo "6. Testing Retention Policy & Backup Pruning:\n";

        $dbManager = new DatabaseBackupManager();
        $prunedDb = $dbManager->pruneOldBackups(10, 30);
        $this->assert("Database retention pruning returns integer count", is_int($prunedDb) && $prunedDb >= 0);

        $uploadsManager = new UploadsBackupManager();
        $prunedUploads = $uploadsManager->pruneOldBackups(10);
        $this->assert("Uploads retention pruning returns integer count", is_int($prunedUploads) && $prunedUploads >= 0);
        echo "\n";
    }

    private function test7CronBackupIntegration(): void
    {
        echo "7. Testing Scheduled Backup Cron Integration:\n";

        $output = shell_exec('php bin/cron.php --task=backup');
        $this->assert("bin/cron.php --task=backup executes successfully", str_contains((string) $output, 'Scheduled maintenance completed successfully.'));
        $this->assert("Cron summary includes backup report", str_contains((string) $output, 'Backup'));
        echo "\n";
    }

    private function test8DocumentationCompleteness(): void
    {
        echo "8. Testing Disaster Recovery Documentation:\n";

        $docPath = ROOT_PATH . '/docs/backup-and-recovery.md';
        $this->assert("File docs/backup-and-recovery.md exists", file_exists($docPath));

        $doc = file_get_contents($docPath);
        $this->assert("Documentation defines RPO objective", str_contains($doc, 'Recovery Point Objective'));
        $this->assert("Documentation defines RTO objective", str_contains($doc, 'Recovery Time Objective'));
        $this->assert("Documentation covers bin/backup.php usage", str_contains($doc, 'bin/backup.php'));
        $this->assert("Documentation covers bin/restore.php usage", str_contains($doc, 'bin/restore.php'));
        $this->assert("Documentation covers Cloud Replication (S3 / GCS)", str_contains($doc, 'AWS S3') || str_contains($doc, 'Google Cloud Storage'));
        $this->assert("Documentation covers Bare-Metal Server Recovery", str_contains($doc, 'Bare-Metal Server Recovery'));
        echo "\n";
    }

    private function summary(): void
    {
        echo "========================================================================\n";
        echo " SUMMARY: {$this->passed} Passed, {$this->failed} Failed\n";
        echo "========================================================================\n";

        if ($this->failed > 0) {
            echo "\nFAILURES DETECTED:\n";
            foreach ($this->failures as $f) {
                echo "  - {$f}\n";
            }
            exit(1);
        } else {
            echo "ALL STEP 55 BACKUP & RECOVERY TESTS PASSED! (100%)\n\n";
            exit(0);
        }
    }
}

$tester = new BackupRecoveryTester();
$tester->run();
