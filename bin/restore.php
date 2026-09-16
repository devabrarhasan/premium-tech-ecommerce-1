<?php

declare(strict_types=1);

/**
 * Premium Tech E-Commerce Platform
 * Production Unified Restore CLI Tool (bin/restore.php)
 *
 * Usage:
 *   php bin/restore.php --latest-db --force
 *   php bin/restore.php --db=storage/backups/db/db_backup_xxxx.sql --force
 *   php bin/restore.php --latest-uploads --force
 *   php bin/restore.php --uploads=storage/backups/uploads/uploads_backup_xxxx.tar.gz --force
 */

if (php_sapi_name() !== 'cli') {
    http_response_code(403);
    echo "Forbidden: CLI access only.\n";
    exit(1);
}

if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__DIR__));
}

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
date_default_timezone_set(config('app.timezone', 'Asia/Dhaka'));

class DatabaseRestoreManager
{
    private PDO $db;
    private string $backupDir;

    public function __construct(?string $backupDir = null)
    {
        $this->db = \App\Core\Database::getConnection();
        $this->backupDir = $backupDir ?: ROOT_PATH . '/storage/backups/db';
    }

    public function getLatestBackupFile(): ?string
    {
        $files = glob($this->backupDir . '/db_backup_*.sql*');
        if (!$files) {
            return null;
        }

        usort($files, fn($a, $b) => filemtime($b) <=> filemtime($a));
        return $files[0];
    }

    /**
     * Restore database from SQL dump file.
     */
    public function restore(string $filePath): array
    {
        if (!file_exists($filePath)) {
            throw new InvalidArgumentException("Backup file not found: {$filePath}");
        }

        $isGz = str_ends_with($filePath, '.gz');
        if ($isGz) {
            if (!function_exists('gzdecode')) {
                throw new RuntimeException("zlib extension required to restore compressed .gz backup");
            }
            $gzData = file_get_contents($filePath);
            if ($gzData === false) {
                throw new RuntimeException("Failed to read compressed backup: {$filePath}");
            }
            $sql = gzdecode($gzData);
            if ($sql === false) {
                throw new RuntimeException("Failed to decompress gzip backup: {$filePath}");
            }
        } else {
            $sql = file_get_contents($filePath);
            if ($sql === false) {
                throw new RuntimeException("Failed to read backup file: {$filePath}");
            }
        }

        // Basic validation
        if (!str_contains($sql, 'CREATE TABLE') && !str_contains($sql, 'INSERT INTO')) {
            throw new RuntimeException("File does not appear to be a valid SQL dump: {$filePath}");
        }

        // Disable Foreign Keys and execute
        $this->db->exec("SET FOREIGN_KEY_CHECKS = 0;");
        $this->db->exec("SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';");

        // Split SQL statements carefully
        $statements = $this->splitSqlStatements($sql);
        $executedCount = 0;
        $tablesRestored = [];

        foreach ($statements as $stmt) {
            // Strip comment lines
            $cleanLines = [];
            foreach (explode("\n", $stmt) as $line) {
                $lineTrimmed = trim($line);
                if (!str_starts_with($lineTrimmed, '--') && !str_starts_with($lineTrimmed, '/*')) {
                    $cleanLines[] = $line;
                }
            }
            $trimmed = trim(implode("\n", $cleanLines));

            if (empty($trimmed)) {
                continue;
            }

            // Track tables created or inserted into
            if (preg_match('/(?:CREATE TABLE|INSERT INTO|DROP TABLE IF EXISTS)\s+[`]?([a-zA-Z0-9_]+)[`]?/i', $trimmed, $m)) {
                $tablesRestored[$m[1]] = true;
            }

            $this->db->exec($trimmed);
            $executedCount++;
        }

        $this->db->exec("SET FOREIGN_KEY_CHECKS = 1;");

        return [
            'file' => $filePath,
            'statements' => $executedCount,
            'tables' => array_keys($tablesRestored),
            'tables_count' => count($tablesRestored),
        ];
    }

    /**
     * Split SQL dump content into discrete executable statements.
     */
    private function splitSqlStatements(string $sql): array
    {
        $statements = [];
        $current = '';
        $inString = false;
        $stringChar = '';
        $escaped = false;
        $len = strlen($sql);

        for ($i = 0; $i < $len; $i++) {
            $char = $sql[$i];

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

        return $statements;
    }
}

class UploadsRestoreManager
{
    private string $uploadsDir;
    private string $backupDir;

    public function __construct(?string $backupDir = null)
    {
        $this->uploadsDir = ROOT_PATH . '/public/uploads';
        $this->backupDir = $backupDir ?: ROOT_PATH . '/storage/backups/uploads';
    }

    public function getLatestArchiveFile(): ?string
    {
        $files = glob($this->backupDir . '/uploads_backup_*.*');
        if (!$files) {
            return null;
        }

        usort($files, fn($a, $b) => filemtime($b) <=> filemtime($a));
        return $files[0];
    }

    /**
     * Restore public/uploads from an archive file.
     */
    public function restore(string $archiveFile): array
    {
        if (!file_exists($archiveFile)) {
            throw new InvalidArgumentException("Uploads archive not found: {$archiveFile}");
        }

        if (!is_dir($this->uploadsDir)) {
            mkdir($this->uploadsDir, 0775, true);
        }

        $restoredFiles = 0;

        if (str_ends_with($archiveFile, '.zip') && class_exists('ZipArchive')) {
            $zip = new ZipArchive();
            if ($zip->open($archiveFile) !== true) {
                throw new RuntimeException("Failed to open zip archive: {$archiveFile}");
            }
            $restoredFiles = $zip->numFiles;
            $zip->extractTo($this->uploadsDir);
            $zip->close();
        } elseif (str_ends_with($archiveFile, '.tar.gz') || str_ends_with($archiveFile, '.tar')) {
            // Extract using system tar
            $cmd = sprintf(
                'tar -xzf %s -C %s',
                escapeshellarg($archiveFile),
                escapeshellarg($this->uploadsDir)
            );
            exec($cmd, $output, $returnCode);

            if ($returnCode !== 0) {
                // Fallback to PharData
                $phar = new PharData($archiveFile);
                $phar->extractTo($this->uploadsDir, null, true);
            }

            // Count restored files
            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($this->uploadsDir, RecursiveDirectoryIterator::SKIP_DOTS)
            );
            foreach ($iterator as $item) {
                if ($item->isFile()) $restoredFiles++;
            }
        } else {
            throw new RuntimeException("Unsupported archive format: {$archiveFile}");
        }

        return [
            'file' => $archiveFile,
            'files_count' => $restoredFiles,
            'target_dir' => $this->uploadsDir,
        ];
    }
}

// -----------------------------------------------------------------------------
// CLI EXECUTION CONTROLLER
// -----------------------------------------------------------------------------

if (isset($_SERVER['SCRIPT_NAME']) && basename($_SERVER['SCRIPT_NAME']) === 'restore.php') {
    echo "========================================================\n";
    echo " Premium Tech Platform - Disaster Recovery & Restore CLI\n";
    echo "========================================================\n";

    $options = getopt('', ['db:', 'latest-db', 'uploads:', 'latest-uploads', 'force']);

    $force = isset($options['force']);
    $doDb = isset($options['db']) || isset($options['latest-db']);
    $doUploads = isset($options['uploads']) || isset($options['latest-uploads']);

    if (!$doDb && !$doUploads) {
        echo "Usage:\n";
        echo "  php bin/restore.php --latest-db [--force]\n";
        echo "  php bin/restore.php --db=<file.sql> [--force]\n";
        echo "  php bin/restore.php --latest-uploads [--force]\n";
        echo "  php bin/restore.php --uploads=<archive.tar.gz> [--force]\n\n";
        exit(0);
    }

    if (!$force) {
        echo "\nWARNING: Restoration will overwrite existing database tables and files.\n";
        echo "Are you sure you want to proceed? [type 'yes' to continue]: ";
        $handle = fopen("php://stdin", "r");
        $line = trim((string) fgets($handle));
        if (strtolower($line) !== 'yes') {
            echo "Restoration aborted by user.\n";
            exit(0);
        }
    }

    $exitCode = 0;

    try {
        if ($doDb) {
            echo "\n[1] Restoring Database...\n";
            $dbManager = new DatabaseRestoreManager();

            $targetFile = $options['db'] ?? $dbManager->getLatestBackupFile();
            if (!$targetFile) {
                throw new RuntimeException("No database backup file found to restore.");
            }

            echo "  Source dump: " . basename($targetFile) . "\n";
            $result = $dbManager->restore($targetFile);
            echo "  [SUCCESS] Database restored successfully:\n";
            echo "    Statements Executed: {$result['statements']}\n";
            echo "    Tables Restored:     {$result['tables_count']}\n";
        }

        if ($doUploads) {
            echo "\n[2] Restoring Media Uploads...\n";
            $uploadsManager = new UploadsRestoreManager();

            $targetArchive = $options['uploads'] ?? $uploadsManager->getLatestArchiveFile();
            if (!$targetArchive) {
                throw new RuntimeException("No uploads archive found to restore.");
            }

            echo "  Source archive: " . basename($targetArchive) . "\n";
            $result = $uploadsManager->restore($targetArchive);
            echo "  [SUCCESS] Uploads restored successfully:\n";
            echo "    Files Extracted:     {$result['files_count']}\n";
            echo "    Target Directory:    {$result['target_dir']}\n";
        }

        echo "\n========================================================\n";
        echo " Restoration completed successfully.\n";
        echo "========================================================\n";

    } catch (\Throwable $e) {
        echo "\n[ERROR] Restoration failed: " . $e->getMessage() . "\n";
        echo $e->getTraceAsString() . "\n";
        $exitCode = 1;
    }

    exit($exitCode);
}
