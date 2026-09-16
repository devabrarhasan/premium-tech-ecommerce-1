<?php

declare(strict_types=1);

/**
 * Premium Tech E-Commerce Platform
 * Production Unified Backup CLI Tool (bin/backup.php)
 *
 * Usage:
 *   php bin/backup.php                # Runs full backup (Database, Uploads, Logs)
 *   php bin/backup.php --all          # Runs full backup
 *   php bin/backup.php --db           # Database backup only
 *   php bin/backup.php --uploads      # Media uploads backup only
 *   php bin/backup.php --logs         # Log rotation and archival only
 *   php bin/backup.php --keep=10      # Retain last N backups (default: 10)
 *   php bin/backup.php --retention=30 # Retain backups for N days (default: 30)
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

class DatabaseBackupManager
{
    private PDO $db;
    private string $backupDir;

    public function __construct(?string $backupDir = null)
    {
        $this->db = \App\Core\Database::getConnection();
        $this->backupDir = $backupDir ?: ROOT_PATH . '/storage/backups/db';

        if (!is_dir($this->backupDir)) {
            mkdir($this->backupDir, 0775, true);
        }
    }

    /**
     * Generate complete MySQL database dump using native PDO.
     */
    public function backup(?string $destination = null): array
    {
        $timestamp = date('Y-m-d_His');
        $dbName = (string) config('database.connections.mysql.database', 'premium_tech_db');
        $filename = $destination ?: ($this->backupDir . "/db_backup_{$dbName}_{$timestamp}.sql");

        $handle = fopen($filename, 'w');
        if (!$handle) {
            throw new RuntimeException("Cannot open file for writing: {$filename}");
        }

        $version = $this->db->getAttribute(PDO::ATTR_SERVER_VERSION);
        $dateStr = date('Y-m-d H:i:s T');

        // Write SQL Header
        fwrite($handle, "-- ========================================================\n");
        fwrite($handle, "-- Premium Tech Store Database Backup\n");
        fwrite($handle, "-- Database: `{$dbName}`\n");
        fwrite($handle, "-- Server version: {$version}\n");
        fwrite($handle, "-- Generated: {$dateStr}\n");
        fwrite($handle, "-- ========================================================\n\n");
        fwrite($handle, "SET NAMES utf8mb4;\n");
        fwrite($handle, "SET FOREIGN_KEY_CHECKS = 0;\n");
        fwrite($handle, "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n");
        fwrite($handle, "SET time_zone = \"+00:00\";\n\n");

        // Fetch all base tables
        $tablesStmt = $this->db->query("SHOW FULL TABLES WHERE Table_type = 'BASE TABLE'");
        $tables = $tablesStmt->fetchAll(PDO::FETCH_COLUMN);

        $tablesDumped = 0;
        $totalRowsDumped = 0;

        foreach ($tables as $table) {
            $tableEscaped = '`' . str_replace('`', '``', $table) . '`';

            // Get Create Table Statement
            $createStmt = $this->db->query("SHOW CREATE TABLE {$tableEscaped}")->fetch(PDO::FETCH_NUM);
            $createTableSql = $createStmt[1] ?? '';

            fwrite($handle, "-- --------------------------------------------------------\n");
            fwrite($handle, "-- Table structure for table {$tableEscaped}\n");
            fwrite($handle, "-- --------------------------------------------------------\n");
            fwrite($handle, "DROP TABLE IF EXISTS {$tableEscaped};\n");
            fwrite($handle, $createTableSql . ";\n\n");

            // Dump Data
            $countStmt = $this->db->query("SELECT COUNT(*) FROM {$tableEscaped}");
            $rowCount = (int) $countStmt->fetchColumn();

            if ($rowCount > 0) {
                fwrite($handle, "-- Dumping data for table {$tableEscaped} ({$rowCount} rows)\n");

                $batchSize = 500;
                $offset = 0;

                while ($offset < $rowCount) {
                    $dataStmt = $this->db->query("SELECT * FROM {$tableEscaped} LIMIT {$batchSize} OFFSET {$offset}");
                    $rows = $dataStmt->fetchAll(PDO::FETCH_ASSOC);

                    if (!empty($rows)) {
                        $columns = array_keys($rows[0]);
                        $escapedColumns = array_map(fn($c) => '`' . str_replace('`', '``', $c) . '`', $columns);
                        $colList = implode(', ', $escapedColumns);

                        fwrite($handle, "INSERT INTO {$tableEscaped} ({$colList}) VALUES\n");

                        $rowValues = [];
                        foreach ($rows as $row) {
                            $vals = [];
                            foreach ($row as $val) {
                                if ($val === null) {
                                    $vals[] = 'NULL';
                                } elseif (is_numeric($val) && !str_starts_with((string)$val, '0')) {
                                    $vals[] = (string) $val;
                                } else {
                                    $vals[] = $this->db->quote((string) $val);
                                }
                            }
                            $rowValues[] = '(' . implode(', ', $vals) . ')';
                        }

                        fwrite($handle, implode(",\n", $rowValues) . ";\n");
                    }

                    $offset += $batchSize;
                }
                fwrite($handle, "\n");
            }

            $tablesDumped++;
            $totalRowsDumped += $rowCount;
        }

        // Re-enable Foreign Key Checks
        fwrite($handle, "SET FOREIGN_KEY_CHECKS = 1;\n");
        fwrite($handle, "-- Dump completed on " . date('Y-m-d H:i:s T') . "\n");
        fclose($handle);

        $fileSize = filesize($filename) ?: 0;

        // Optionally compress to .gz if zlib is loaded
        $compressedFile = null;
        if (function_exists('gzencode')) {
            $gzFilename = $filename . '.gz';
            $sqlContent = file_get_contents($filename);
            if ($sqlContent !== false) {
                $compressed = gzencode($sqlContent, 9);
                if ($compressed !== false) {
                    file_put_contents($gzFilename, $compressed);
                    $compressedFile = $gzFilename;
                }
            }
        }

        return [
            'file' => $filename,
            'compressed_file' => $compressedFile,
            'tables' => $tablesDumped,
            'rows' => $totalRowsDumped,
            'size_bytes' => $fileSize,
            'size_formatted' => round($fileSize / 1024, 2) . ' KB',
        ];
    }

    /**
     * Prune older database backups based on retention policy.
     */
    public function pruneOldBackups(int $keepCount = 10, int $retentionDays = 30): int
    {
        $files = glob($this->backupDir . '/db_backup_*.sql*');
        if (!$files || count($files) <= $keepCount) {
            return 0;
        }

        // Sort files by modified time descending (newest first)
        usort($files, fn($a, $b) => filemtime($b) <=> filemtime($a));

        $cutoffTime = time() - ($retentionDays * 86400);
        $deleted = 0;

        // Keep at least $keepCount newest files
        $candidates = array_slice($files, $keepCount);
        foreach ($candidates as $file) {
            if (filemtime($file) < $cutoffTime || count($files) - $deleted > $keepCount) {
                @unlink($file);
                $deleted++;
            }
        }

        return $deleted;
    }
}

class UploadsBackupManager
{
    private string $uploadsDir;
    private string $backupDir;

    public function __construct(?string $backupDir = null)
    {
        $this->uploadsDir = ROOT_PATH . '/public/uploads';
        $this->backupDir = $backupDir ?: ROOT_PATH . '/storage/backups/uploads';

        if (!is_dir($this->backupDir)) {
            mkdir($this->backupDir, 0775, true);
        }
    }

    /**
     * Archive public/uploads into a zip or tar archive.
     */
    public function backup(?string $destination = null): array
    {
        $timestamp = date('Y-m-d_His');
        $archiveFile = $destination ?: ($this->backupDir . "/uploads_backup_{$timestamp}.zip");

        $totalFiles = 0;
        $totalBytes = 0;

        // Check if ZipArchive extension is available
        if (class_exists('ZipArchive')) {
            $zip = new ZipArchive();
            if ($zip->open($archiveFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                throw new RuntimeException("Failed to open zip archive for writing: {$archiveFile}");
            }

            $files = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($this->uploadsDir, RecursiveDirectoryIterator::SKIP_DOTS),
                RecursiveIteratorIterator::LEAVES_ONLY
            );

            foreach ($files as $file) {
                if (!$file->isDir()) {
                    $filePath = $file->getRealPath();
                    $relativePath = substr($filePath, strlen($this->uploadsDir) + 1);
                    $zip->addFile($filePath, $relativePath);
                    $totalFiles++;
                    $totalBytes += $file->getSize();
                }
            }

            $zip->close();
        } else {
            // Fallback to tar with gzip compression via system tar
            $tarFile = str_replace('.zip', '.tar.gz', $archiveFile);
            $cmd = sprintf(
                'tar -czf %s -C %s .',
                escapeshellarg($tarFile),
                escapeshellarg($this->uploadsDir)
            );
            exec($cmd, $output, $returnCode);

            if ($returnCode !== 0) {
                // Fallback to PharData
                $phar = new PharData(str_replace('.zip', '.tar', $archiveFile));
                $phar->buildFromDirectory($this->uploadsDir);
                $phar->compress(Phar::GZ);
                unlink(str_replace('.zip', '.tar', $archiveFile));
                $archiveFile = str_replace('.zip', '.tar.gz', $archiveFile);
            } else {
                $archiveFile = $tarFile;
            }

            // Count files
            $files = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($this->uploadsDir, RecursiveDirectoryIterator::SKIP_DOTS)
            );
            foreach ($files as $f) {
                if ($f->isFile()) {
                    $totalFiles++;
                    $totalBytes += $f->getSize();
                }
            }
        }

        $archiveSize = file_exists($archiveFile) ? (filesize($archiveFile) ?: 0) : 0;

        return [
            'file' => $archiveFile,
            'files_count' => $totalFiles,
            'original_size' => round($totalBytes / 1024, 2) . ' KB',
            'archive_size' => round($archiveSize / 1024, 2) . ' KB',
        ];
    }

    /**
     * Prune older upload archives.
     */
    public function pruneOldBackups(int $keepCount = 10): int
    {
        $files = glob($this->backupDir . '/uploads_backup_*.*');
        if (!$files || count($files) <= $keepCount) {
            return 0;
        }

        usort($files, fn($a, $b) => filemtime($b) <=> filemtime($a));
        $deleted = 0;
        $toDelete = array_slice($files, $keepCount);

        foreach ($toDelete as $f) {
            @unlink($f);
            $deleted++;
        }

        return $deleted;
    }
}

class LogBackupManager
{
    private string $logDir;

    public function __construct()
    {
        $this->logDir = ROOT_PATH . '/storage/logs';
    }

    /**
     * Rotate and archive large log files.
     */
    public function archive(): array
    {
        $appLog = $this->logDir . '/app.log';
        $rotated = false;
        $archivedFile = null;

        if (file_exists($appLog)) {
            $size = filesize($appLog) ?: 0;
            // Rotate if greater than 10MB
            if ($size > 10 * 1024 * 1024) {
                $archivedFile = $this->logDir . '/app-' . date('Y-m-d-His') . '.log';
                if (rename($appLog, $archivedFile)) {
                    touch($appLog);
                    if (function_exists('gzencode')) {
                        $compressed = gzencode(file_get_contents($archivedFile), 9);
                        file_put_contents($archivedFile . '.gz', $compressed);
                        unlink($archivedFile);
                        $archivedFile .= '.gz';
                    }
                    $rotated = true;
                }
            }
        }

        return [
            'rotated' => $rotated,
            'archived_file' => $archivedFile,
        ];
    }
}

// -----------------------------------------------------------------------------
// CLI EXECUTION CONTROLLER
// -----------------------------------------------------------------------------

if (isset($_SERVER['SCRIPT_NAME']) && basename($_SERVER['SCRIPT_NAME']) === 'backup.php') {
    echo "========================================================\n";
    echo " Premium Tech Platform - Backup Management CLI\n";
    echo "========================================================\n";

    $options = getopt('', ['db', 'uploads', 'logs', 'all', 'keep:', 'retention:']);

    $runDb = isset($options['db']) || isset($options['all']) || empty($options);
    $runUploads = isset($options['uploads']) || isset($options['all']) || empty($options);
    $runLogs = isset($options['logs']) || isset($options['all']) || empty($options);

    $keepCount = isset($options['keep']) ? (int) $options['keep'] : 10;
    $retentionDays = isset($options['retention']) ? (int) $options['retention'] : 30;

    $exitCode = 0;

    try {
        if ($runDb) {
            echo "\n[1/3] Executing Database Backup...\n";
            $dbManager = new DatabaseBackupManager();
            $res = $dbManager->backup();
            echo "  [SUCCESS] Database backup created:\n";
            echo "    File:     " . basename($res['file']) . "\n";
            echo "    Tables:   {$res['tables']}\n";
            echo "    Rows:     {$res['rows']}\n";
            echo "    Size:     {$res['size_formatted']}\n";
            if (!empty($res['compressed_file'])) {
                echo "    GZIP:     " . basename($res['compressed_file']) . "\n";
            }

            $pruned = $dbManager->pruneOldBackups($keepCount, $retentionDays);
            if ($pruned > 0) {
                echo "    Pruned:   {$pruned} older backup(s) removed\n";
            }
        }

        if ($runUploads) {
            echo "\n[2/3] Executing Media Uploads Backup...\n";
            $uploadsManager = new UploadsBackupManager();
            $res = $uploadsManager->backup();
            echo "  [SUCCESS] Uploads archive created:\n";
            echo "    File:     " . basename($res['file']) . "\n";
            echo "    Files:    {$res['files_count']}\n";
            echo "    Archive:  {$res['archive_size']}\n";

            $pruned = $uploadsManager->pruneOldBackups($keepCount);
            if ($pruned > 0) {
                echo "    Pruned:   {$pruned} older archive(s) removed\n";
            }
        }

        if ($runLogs) {
            echo "\n[3/3] Checking Log Archival & Rotation...\n";
            $logManager = new LogBackupManager();
            $res = $logManager->archive();
            if ($res['rotated']) {
                echo "  [SUCCESS] App log rotated to: " . basename($res['archived_file']) . "\n";
            } else {
                echo "  [OK] Logs within acceptable threshold (< 10 MB)\n";
            }
        }

        echo "\n========================================================\n";
        echo " All backup routines completed successfully.\n";
        echo "========================================================\n";

    } catch (\Throwable $e) {
        echo "\n[ERROR] Backup failed: " . $e->getMessage() . "\n";
        echo $e->getTraceAsString() . "\n";
        $exitCode = 1;
    }

    exit($exitCode);
}
