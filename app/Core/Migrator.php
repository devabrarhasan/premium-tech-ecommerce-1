<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use RuntimeException;

class Migrator
{
    private PDO $db;
    private string $migrationsPath;

    public function __construct(?PDO $db = null, ?string $migrationsPath = null)
    {
        $this->db = $db ?? Database::getConnection();
        $this->migrationsPath = $migrationsPath ?? ROOT_PATH . '/database/migrations';
        $this->ensureMigrationTableExists();
    }

    private function ensureMigrationTableExists(): void
    {
        $sql = "CREATE TABLE IF NOT EXISTS `migrations` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `migration` VARCHAR(255) NOT NULL UNIQUE,
            `batch` INT UNSIGNED NOT NULL,
            `executed_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

        $this->db->exec($sql);
    }

    /**
     * Run all outstanding migrations.
     *
     * @return array<string> List of executed migration names
     */
    public function migrate(): array
    {
        $executed = $this->getExecutedMigrations();
        $files = $this->getMigrationFiles();

        $pending = array_diff($files, $executed);
        sort($pending);

        if (empty($pending)) {
            return [];
        }

        $nextBatch = $this->getNextBatchNumber();
        $ran = [];

        foreach ($pending as $file) {
            $filePath = $this->migrationsPath . '/' . $file;
            $migration = require $filePath;

            // Support either returning an object or class instantiation
            if (!is_object($migration)) {
                $className = $this->resolveClassName($file);
                if (class_exists($className)) {
                    $migration = new $className();
                } else {
                    throw new RuntimeException("Migration class [{$className}] not found in {$file}");
                }
            }

            if (!$migration instanceof Migration) {
                throw new RuntimeException("Migration in [{$file}] must extend App\\Core\\Migration");
            }

            $migration->up($this->db);

            $stmt = $this->db->prepare("INSERT INTO `migrations` (`migration`, `batch`) VALUES (:migration, :batch)");
            $stmt->execute([
                'migration' => $file,
                'batch' => $nextBatch,
            ]);

            $ran[] = $file;
        }

        return $ran;
    }

    /**
     * Rollback the last migration batch.
     *
     * @return array<string> List of rolled back migration names
     */
    public function rollback(): array
    {
        $lastBatch = $this->getLastBatchNumber();
        if ($lastBatch === 0) {
            return [];
        }

        $stmt = $this->db->prepare("SELECT `migration` FROM `migrations` WHERE `batch` = :batch ORDER BY `id` DESC");
        $stmt->execute(['batch' => $lastBatch]);
        $migrations = $stmt->fetchAll(PDO::FETCH_COLUMN);

        $rolledBack = [];
        foreach ($migrations as $file) {
            $filePath = $this->migrationsPath . '/' . $file;
            if (file_exists($filePath)) {
                $migration = require $filePath;
                if (!is_object($migration)) {
                    $className = $this->resolveClassName($file);
                    if (class_exists($className)) {
                        $migration = new $className();
                    }
                }
                if ($migration instanceof Migration) {
                    $migration->down($this->db);
                }
            }

            $deleteStmt = $this->db->prepare("DELETE FROM `migrations` WHERE `migration` = :migration");
            $deleteStmt->execute(['migration' => $file]);

            $rolledBack[] = $file;
        }

        return $rolledBack;
    }

    /**
     * Get migration status overview.
     */
    public function status(): array
    {
        $files = $this->getMigrationFiles();
        sort($files);

        $stmt = $this->db->query("SELECT `migration`, `batch`, `executed_at` FROM `migrations`");
        $executedMap = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $executedMap[$row['migration']] = $row;
        }

        $status = [];
        foreach ($files as $file) {
            $isRan = isset($executedMap[$file]);
            $status[] = [
                'migration' => $file,
                'ran' => $isRan,
                'batch' => $isRan ? (int) $executedMap[$file]['batch'] : null,
                'executed_at' => $isRan ? $executedMap[$file]['executed_at'] : null,
            ];
        }

        return $status;
    }

    private function getExecutedMigrations(): array
    {
        $stmt = $this->db->query("SELECT `migration` FROM `migrations`");
        return $stmt->fetchAll(PDO::FETCH_COLUMN) ?: [];
    }

    private function getMigrationFiles(): array
    {
        if (!is_dir($this->migrationsPath)) {
            return [];
        }

        $files = scandir($this->migrationsPath);
        if ($files === false) {
            return [];
        }

        return array_values(array_filter($files, function ($file) {
            return str_ends_with($file, '.php');
        }));
    }

    private function getNextBatchNumber(): int
    {
        return $this->getLastBatchNumber() + 1;
    }

    private function getLastBatchNumber(): int
    {
        $stmt = $this->db->query("SELECT MAX(`batch`) FROM `migrations`");
        return (int) $stmt->fetchColumn() ?: 0;
    }

    private function resolveClassName(string $fileName): string
    {
        // Strip .php extension and leading timestamp prefix (e.g. 2026_09_11_000001_create_users_table.php)
        $clean = preg_replace('/\.php$/', '', $fileName);
        $clean = preg_replace('/^[0-9_]+/', '', $clean);

        // Convert snake_case to PascalCase
        return str_replace(' ', '', ucwords(str_replace('_', ' ', $clean)));
    }
}
