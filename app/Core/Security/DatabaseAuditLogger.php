<?php

declare(strict_types=1);

namespace App\Core\Security;

use App\Core\Session;

/**
 * DatabaseAuditLogger
 *
 * Implements dedicated Database Audit Logging for DDL, DML modifications,
 * privilege changes, and suspicious query attempts.
 */
class DatabaseAuditLogger
{
    private static ?string $logPath = null;

    private static function getLogPath(): string
    {
        if (self::$logPath === null) {
            $dir = ROOT_PATH . '/storage/logs';
            if (!is_dir($dir)) {
                @mkdir($dir, 0775, true);
            }
            self::$logPath = $dir . '/database_audit.log';
        }
        return self::$logPath;
    }

    /**
     * Log a database audit event.
     *
     * @param string $action Category (e.g. 'DDL', 'MUTATION', 'ACCESS_DENIED', 'SLOW_QUERY')
     * @param string $sql The SQL query (or fingerprint)
     * @param array<string, mixed> $context Additional metadata
     */
    public static function log(string $action, string $sql, array $context = []): void
    {
        $logFile = self::getLogPath();

        $userId = Session::get('user_id');
        $adminId = Session::get('admin_id');
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $method = $_SERVER['REQUEST_METHOD'] ?? 'CLI';
        $uri = $_SERVER['REQUEST_URI'] ?? 'cli';

        // Redact any inline passwords or sensitive tokens from SQL before logging
        $safeSql = preg_replace("/(password|secret|token|api_key)\s*=\s*'[^']*'/i", "$1='[REDACTED]'", $sql);

        $entry = [
            'timestamp' => date('Y-m-d H:i:s T'),
            'action' => strtoupper($action),
            'user_id' => $userId,
            'admin_id' => $adminId,
            'client_ip' => $ip,
            'http_method' => $method,
            'request_uri' => $uri,
            'query' => trim($safeSql ?? $sql),
            'context' => $context,
        ];

        $logLine = json_encode($entry, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "\n";
        @file_put_contents($logFile, $logLine, FILE_APPEND | LOCK_EX);
    }

    /**
     * Helper to determine if a SQL statement qualifies as an auditable DDL/Admin operation.
     */
    public static function shouldAudit(string $sql): bool
    {
        $normalized = strtoupper(trim($sql));
        $ddlKeywords = [
            'CREATE TABLE', 'DROP TABLE', 'ALTER TABLE', 'TRUNCATE TABLE',
            'RENAME TABLE', 'CREATE DATABASE', 'DROP DATABASE',
            'GRANT ', 'REVOKE ', 'FLUSH PRIVILEGES',
            'CREATE USER', 'DROP USER', 'ALTER USER',
        ];

        foreach ($ddlKeywords as $kw) {
            if (str_contains($normalized, $kw)) {
                return true;
            }
        }

        return false;
    }
}
