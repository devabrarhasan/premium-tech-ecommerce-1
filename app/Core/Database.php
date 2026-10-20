<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;
use PDOStatement;
use RuntimeException;

class Database
{
    private static ?self $instance = null;
    private ?PDO $pdo = null;

    private function __construct()
    {
        $this->connect();
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public static function getConnection(): PDO
    {
        return self::getInstance()->getPdo();
    }

    public function getPdo(): PDO
    {
        if ($this->pdo === null) {
            $this->connect();
        }
        return $this->pdo;
    }

    /**
     * Connect to MySQL with configured credentials.
     */
    private function connect(): void
    {
        $config = config('database.connections.mysql');

        if (!$config) {
            throw new RuntimeException("MySQL configuration not found in config/database.php");
        }

        $host = $config['host'] ?? '127.0.0.1';
        $port = $config['port'] ?? 3306;
        $database = $config['database'] ?? 'premium_tech_db';
        $username = $config['username'] ?? 'root';
        $password = $config['password'] ?? '';
        $charset = $config['charset'] ?? 'utf8mb4';
        $options = $config['options'] ?? [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        try {
            $dsn = "mysql:host={$host};port={$port};dbname={$database};charset={$charset}";
            $this->pdo = new PDO($dsn, $username, $password, $options);
        } catch (PDOException $e) {
            // If running on local machine (localhost/127.0.0.1) and credentials are for remote production,
            // fall back gracefully to local root so developer can work seamlessly with production .env
            if (($host === 'localhost' || $host === '127.0.0.1') && ($e->getCode() === 1045 || str_contains($e->getMessage(), 'Access denied'))) {
                try {
                    $this->pdo = new PDO($dsn, 'root', '', $options);
                    return;
                } catch (PDOException $eFallback) {
                    if (str_contains($eFallback->getMessage(), 'Unknown database') || $eFallback->getCode() === 1049) {
                        try {
                            $dsnFallback = "mysql:host={$host};port={$port};dbname=premium_tech_db;charset={$charset}";
                            $this->pdo = new PDO($dsnFallback, 'root', '', $options);
                            return;
                        } catch (PDOException $eDouble) {
                            // fall through
                        }
                    }
                }
            }

            // If the database does not exist (error 1049), attempt to automatically create it
            if ($e->getCode() === 1049 || str_contains($e->getMessage(), 'Unknown database')) {
                $this->createDatabaseIfNotExists($host, $port, $username, $password, $database, $charset);
                $dsn = "mysql:host={$host};port={$port};dbname={$database};charset={$charset}";
                $this->pdo = new PDO($dsn, $username, $password, $options);
            } else {
                throw new RuntimeException("Database connection failed: " . $e->getMessage(), (int) $e->getCode(), $e);
            }
        }
    }

    /**
     * Automatically create database if it does not yet exist.
     */
    private function createDatabaseIfNotExists(
        string $host,
        int|string $port,
        string $username,
        string $password,
        string $database,
        string $charset
    ): void {
        try {
            $tempDsn = "mysql:host={$host};port={$port};charset={$charset}";
            $tempPdo = new PDO($tempDsn, $username, $password, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            $tempPdo->exec("CREATE DATABASE IF NOT EXISTS `{$database}` CHARACTER SET {$charset} COLLATE {$charset}_unicode_ci");
        } catch (PDOException $e) {
            throw new RuntimeException("Failed to automatically create database [{$database}]: " . $e->getMessage(), (int) $e->getCode(), $e);
        }
    }

    /**
     * Helper to execute a prepared SQL query.
     */
    public static function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = self::getConnection()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    /**
     * Helper to fetch all rows from a query.
     */
    public static function fetchAll(string $sql, array $params = []): array
    {
        return self::query($sql, $params)->fetchAll();
    }

    /**
     * Helper to fetch single row from a query.
     */
    public static function fetch(string $sql, array $params = []): mixed
    {
        return self::query($sql, $params)->fetch();
    }

    /**
     * Helper to fetch single scalar value.
     */
    public static function fetchColumn(string $sql, array $params = [], int $columnNumber = 0): mixed
    {
        return self::query($sql, $params)->fetchColumn($columnNumber);
    }

    public static function beginTransaction(): bool
    {
        return self::getConnection()->beginTransaction();
    }

    public static function commit(): bool
    {
        return self::getConnection()->commit();
    }

    public static function rollBack(): bool
    {
        return self::getConnection()->rollBack();
    }

    public static function lastInsertId(): string
    {
        return self::getConnection()->lastInsertId();
    }

    /**
     * Reset singleton connection (useful for testing or connection refresh).
     */
    public static function reset(): void
    {
        self::$instance = null;
    }
}
