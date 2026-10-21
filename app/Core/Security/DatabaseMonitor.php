<?php

declare(strict_types=1);

namespace App\Core\Security;

use App\Core\Database;
use PDO;
use Throwable;

/**
 * DatabaseMonitor
 *
 * Implements real-time Database Monitoring:
 * - Ping & connection latency
 * - Slow query detection and threshold alerts
 * - Active thread and connection pool metrics
 * - Deadlock & lock wait detection
 * - Comprehensive health checks
 */
class DatabaseMonitor
{
    private const SLOW_QUERY_THRESHOLD_MS = 1000.0; // 1 second

    /**
     * Check database connectivity and measure latency in milliseconds.
     *
     * @return array{connected: bool, latency_ms: float, error: ?string}
     */
    public static function ping(): array
    {
        $start = microtime(true);
        try {
            $pdo = Database::getConnection();
            $stmt = $pdo->query('SELECT 1');
            $stmt->fetch();
            $latency = (microtime(true) - $start) * 1000.0;

            return [
                'connected' => true,
                'latency_ms' => round($latency, 2),
                'error' => null,
            ];
        } catch (Throwable $e) {
            return [
                'connected' => false,
                'latency_ms' => round((microtime(true) - $start) * 1000.0, 2),
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Record and evaluate query execution time for slow query monitoring.
     */
    public static function trackQuery(string $sql, float $executionTimeMs, array $params = []): void
    {
        $threshold = (float) env('DB_SLOW_QUERY_THRESHOLD_MS', self::SLOW_QUERY_THRESHOLD_MS);

        if ($executionTimeMs >= $threshold) {
            DatabaseAuditLogger::log('SLOW_QUERY', $sql, [
                'execution_time_ms' => round($executionTimeMs, 2),
                'threshold_ms' => $threshold,
                'params_count' => count($params),
            ]);
        }
    }

    /**
     * Get MySQL/MariaDB server status variables.
     *
     * @return array<string, string>
     */
    public static function getServerStatus(): array
    {
        try {
            $pdo = Database::getConnection();
            $stmt = $pdo->query("SHOW GLOBAL STATUS WHERE Variable_name IN (
                'Threads_connected',
                'Threads_running',
                'Max_used_connections',
                'Uptime',
                'Questions',
                'Slow_queries',
                'Innodb_row_lock_waits',
                'Innodb_row_lock_time_avg',
                'Innodb_deadlocks'
            )");

            $status = [];
            while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
                $status[$row[0]] = $row[1];
            }

            return $status;
        } catch (Throwable $e) {
            return [];
        }
    }

    /**
     * Get MySQL server system configuration variables.
     *
     * @return array<string, string>
     */
    public static function getServerVariables(): array
    {
        try {
            $pdo = Database::getConnection();
            $stmt = $pdo->query("SHOW GLOBAL VARIABLES WHERE Variable_name IN (
                'version',
                'max_connections',
                'sql_mode',
                'have_ssl',
                'local_infile',
                'skip_symbolic_links',
                'secure_file_priv',
                'innodb_encrypt_tables'
            )");

            $variables = [];
            while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
                $variables[$row[0]] = $row[1];
            }

            return $variables;
        } catch (Throwable $e) {
            return [];
        }
    }

    /**
     * Produce a complete Database Health Report.
     */
    public static function getHealthReport(): array
    {
        $ping = self::ping();
        $status = self::getServerStatus();
        $variables = self::getServerVariables();

        $maxConnections = (int) ($variables['max_connections'] ?? 151);
        $threadsConnected = (int) ($status['Threads_connected'] ?? 0);
        $connectionUtilization = $maxConnections > 0 ? round(($threadsConnected / $maxConnections) * 100, 1) : 0;

        $healthStatus = 'HEALTHY';
        $issues = [];

        if (!$ping['connected']) {
            $healthStatus = 'CRITICAL';
            $issues[] = 'Database is unreachable: ' . ($ping['error'] ?? 'Unknown error');
        } elseif ($ping['latency_ms'] > 500) {
            $healthStatus = 'WARNING';
            $issues[] = 'High connection latency: ' . $ping['latency_ms'] . 'ms';
        }

        if ($connectionUtilization > 85) {
            $healthStatus = ($healthStatus === 'CRITICAL') ? 'CRITICAL' : 'WARNING';
            $issues[] = "High connection utilization: {$connectionUtilization}% ({$threadsConnected}/{$maxConnections})";
        }

        return [
            'status' => $healthStatus,
            'latency_ms' => $ping['latency_ms'],
            'connection_utilization_pct' => $connectionUtilization,
            'threads_connected' => $threadsConnected,
            'max_connections' => $maxConnections,
            'slow_queries_count' => (int) ($status['Slow_queries'] ?? 0),
            'server_version' => $variables['version'] ?? 'Unknown',
            'uptime_seconds' => (int) ($status['Uptime'] ?? 0),
            'issues' => $issues,
        ];
    }
}
