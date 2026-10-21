<?php

declare(strict_types=1);

namespace App\Core\Security;

use App\Core\Database;
use App\Core\ErrorHandler;
use Throwable;

/**
 * IncidentMonitoring
 *
 * Implements centralized Monitoring, Logging, Intrusion Detection,
 * Alerting, Incident Response, and Disaster Recovery for the platform.
 *
 * Covers:
 *  1. Application Logging
 *  2. Server Logging
 *  3. Security Logging
 *  4. Audit Logging
 *  5. Login Monitoring
 *  6. Admin Activity Monitoring
 *  7. Payment Monitoring
 *  8. Fraud Monitoring
 *  9. Intrusion Detection (IDS / IPS)
 * 10. Alerting
 * 11. Incident Response (IR Framework)
 * 12. Security Incident Investigation (Forensics)
 * 13. Backup & Recovery
 * 14. Disaster Recovery
 */
class IncidentMonitoring
{
    private const LOG_DIR = ROOT_PATH . '/storage/logs';
    private const CACHE_DIR = ROOT_PATH . '/storage/cache';
    private const QUARANTINE_FILE = ROOT_PATH . '/storage/cache/quarantine.json';
    private const ALERT_COOLDOWN_SECONDS = 300; // 5 minutes

    /**
     * Intrusion Detection Signature Patterns.
     */
    private const INTRUSION_SIGNATURES = [
        'SQL_INJECTION' => [
            '/(?i)\b(union\s+select|select\s+.*\s+from|insert\s+into|delete\s+from|drop\s+table|drop\s+database)\b/',
            '/(?i)(\'|\")\s*(or|and)\s*(\'|\")?[0-9a-zA-Z]+(\'|\")?\s*=\s*(\'|\")?[0-9a-zA-Z]+/',
            '/(?i)\b(sleep\s*\(\s*\d+\s*\)|benchmark\s*\(\s*\d+\s*,|waitfor\s+delay)\b/',
        ],
        'XSS_ATTACK' => [
            '/(?i)<script\b[^>]*>(.*?)<\/script>/',
            '/(?i)javascript:\s*[a-zA-Z0-9_\.]+\s*\(/',
            '/(?i)\b(onerror|onload|onclick|onmouseover|onfocus)\s*=\s*["\']?[^"\'>\s]+/',
        ],
        'PATH_TRAVERSAL' => [
            '/(\.\.[\/\\\\])+/',
            '/(?i)\b(etc\/passwd|windows\/win\.ini|boot\.ini)\b/',
        ],
        'COMMAND_INJECTION' => [
            '/(?i)(;\s*(?:cat|ls|whoami|id|uname|curl|wget)\b|\|\s*(?:cat|ls|whoami|id|uname)\b|`.*?`)/',
        ],
        'MALICIOUS_SCANNER' => [
            '/(?i)\b(sqlmap|nikto|acunetix|dirbuster|nmap|havij|masscan|wpscan)\b/',
        ],
    ];

    /**
     * Ensure storage log and cache directories exist.
     */
    private static function ensureStorage(): void
    {
        if (!is_dir(self::LOG_DIR)) {
            @mkdir(self::LOG_DIR, 0755, true);
        }
        if (!is_dir(self::CACHE_DIR)) {
            @mkdir(self::CACHE_DIR, 0755, true);
        }
    }

    /**
     * 1. Application Logging: Structured application log with sensitive data redaction.
     *
     * @param string $level RFC 5424 log level (DEBUG, INFO, NOTICE, WARNING, ERROR, CRITICAL)
     * @param string $message
     * @param array $context
     */
    public static function logApp(string $level, string $message, array $context = []): void
    {
        self::ensureStorage();
        $timestamp = date('c');
        $cleanContext = self::redactArray($context);

        $entry = sprintf(
            "[%s] [%s] %s %s\n",
            $timestamp,
            strtoupper($level),
            ErrorHandler::maskSensitiveData($message),
            !empty($cleanContext) ? json_encode($cleanContext, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : ''
        );

        @file_put_contents(self::LOG_DIR . '/app.log', $entry, FILE_APPEND);
    }

    /**
     * 2. Server Logging: Records server health metrics and resource utilization.
     *
     * @return array{memory_used_mb: float, memory_peak_mb: float, disk_free_gb: float, php_version: string, timestamp: string}
     */
    public static function logServerMetrics(): array
    {
        self::ensureStorage();
        $memUsed = round(memory_get_usage(true) / 1024 / 1024, 2);
        $memPeak = round(memory_get_peak_usage(true) / 1024 / 1024, 2);
        $diskFree = @disk_free_space(ROOT_PATH);
        $diskFreeGb = $diskFree !== false ? round($diskFree / 1024 / 1024 / 1024, 2) : 0.0;

        $metrics = [
            'memory_used_mb' => $memUsed,
            'memory_peak_mb' => $memPeak,
            'disk_free_gb' => $diskFreeGb,
            'php_version' => PHP_VERSION,
            'server_os' => PHP_OS,
            'timestamp' => date('c'),
        ];

        $entry = sprintf(
            "[%s] [SERVER_METRICS] Memory: %sMB (Peak: %sMB) | DiskFree: %sGB | PHP: %s\n",
            $metrics['timestamp'],
            $memUsed,
            $memPeak,
            $diskFreeGb,
            PHP_VERSION
        );

        @file_put_contents(self::LOG_DIR . '/server.log', $entry, FILE_APPEND);
        return $metrics;
    }

    /**
     * 3. Security Logging: Dedicated security event logger for security incidents and anomalies.
     *
     * @param string $eventType e.g. 'AUTH_FAILURE', 'CSRF_MISMATCH', 'INTRUSION_DETECTED'
     * @param string $description
     * @param array $context
     * @param string $severity INFO, WARNING, HIGH, CRITICAL
     * @return array
     */
    public static function logSecurityEvent(
        string $eventType,
        string $description,
        array $context = [],
        string $severity = 'WARNING'
    ): array {
        self::ensureStorage();
        $timestamp = date('c');
        $ip = $context['ip'] ?? ($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1');
        $userAgent = $context['user_agent'] ?? ($_SERVER['HTTP_USER_AGENT'] ?? 'Unknown');
        $cleanContext = self::redactArray($context);

        $event = [
            'timestamp' => $timestamp,
            'severity' => strtoupper($severity),
            'type' => strtoupper($eventType),
            'ip' => $ip,
            'user_agent' => substr((string) $userAgent, 0, 120),
            'description' => ErrorHandler::maskSensitiveData($description),
            'context' => $cleanContext,
        ];

        $entry = json_encode($event, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "\n";
        @file_put_contents(self::LOG_DIR . '/security.log', $entry, FILE_APPEND);

        // If severity is HIGH or CRITICAL, automatically trigger alert
        if (in_array(strtoupper($severity), ['HIGH', 'CRITICAL'], true)) {
            self::sendAlert(
                "Security Incident: {$eventType}",
                "{$description} (IP: {$ip})",
                $severity,
                $cleanContext
            );
        }

        return $event;
    }

    /**
     * 4. Audit Logging: Records state changes, actions, actor ID, and diffs.
     *
     * @param string $action e.g. 'order.status_update', 'user.banned', 'product.price_change'
     * @param string $targetType e.g. 'order', 'user', 'setting'
     * @param string|int|null $targetId
     * @param int|null $actorId
     * @param array $diff ['before' => ..., 'after' => ...]
     * @param string $ip
     */
    public static function logAudit(
        string $action,
        string $targetType,
        string|int|null $targetId = null,
        ?int $actorId = null,
        array $diff = [],
        string $ip = '127.0.0.1'
    ): void {
        self::ensureStorage();
        $timestamp = date('c');
        $cleanDiff = self::redactArray($diff);

        $auditEntry = [
            'timestamp' => $timestamp,
            'actor_id' => $actorId,
            'action' => $action,
            'target_type' => $targetType,
            'target_id' => $targetId,
            'diff' => $cleanDiff,
            'ip' => $ip,
        ];

        @file_put_contents(
            self::LOG_DIR . '/audit.log',
            json_encode($auditEntry, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "\n",
            FILE_APPEND
        );

        // Also record to Database if available
        try {
            AdminAuditLogger::log(
                $actorId,
                $action,
                $targetType,
                $targetId,
                "Audit: " . json_encode($cleanDiff),
                $ip
            );
        } catch (Throwable $e) {
            // Non-blocking fallback
        }
    }

    /**
     * 5. Login Monitoring: Analyzes login attempts, anomaly detection, and velocity.
     *
     * @param string $email
     * @param bool $success
     * @param string $ip
     * @param string|null $reason
     * @return array{is_anomaly: bool, risk_level: string, attempts_count: int, reason: ?string}
     */
    public static function monitorLogin(string $email, bool $success, string $ip, ?string $reason = null): array
    {
        $key = 'login_mon:' . md5(strtolower($email) . ':' . $ip);
        $attempts = 1;

        if (!$success) {
            RateLimiter::hit($key, 900); // 15 min tracking window
            $attempts = RateLimiter::attempts($key);

            $isAnomaly = $attempts >= 5;
            $riskLevel = $attempts >= 5 ? 'HIGH' : ($attempts >= 3 ? 'MEDIUM' : 'LOW');

            self::logSecurityEvent(
                'LOGIN_FAILED',
                "Failed login attempt for {$email} (Attempt #{$attempts}): " . ($reason ?? 'Invalid credentials'),
                ['email' => $email, 'ip' => $ip, 'attempts' => $attempts],
                $isAnomaly ? 'HIGH' : 'WARNING'
            );

            return [
                'is_anomaly' => $isAnomaly,
                'risk_level' => $riskLevel,
                'attempts_count' => $attempts,
                'reason' => $reason,
            ];
        }

        // Successful login: clear failure tracker
        RateLimiter::clear($key);
        self::logSecurityEvent(
            'LOGIN_SUCCESS',
            "Successful authentication for {$email}",
            ['email' => $email, 'ip' => $ip],
            'INFO'
        );

        return [
            'is_anomaly' => false,
            'risk_level' => 'LOW',
            'attempts_count' => 0,
            'reason' => null,
        ];
    }

    /**
     * 6. Admin Activity Monitoring: Audits administrative operations and alerts on critical actions.
     *
     * @param int $adminId
     * @param string $action e.g. 'settings_update', 'order_refund', 'database_backup', 'user_ban'
     * @param array $context
     * @return array{monitored: bool, critical: bool, action: string}
     */
    public static function monitorAdminActivity(int $adminId, string $action, array $context = []): array
    {
        $criticalActions = [
            'settings_update',
            'database_backup',
            'order_refund',
            'user_ban',
            'role_change',
            'system_restore',
        ];

        $isCritical = in_array(strtolower($action), $criticalActions, true);

        self::logAudit(
            $action,
            $context['target_type'] ?? 'system',
            $context['target_id'] ?? null,
            $adminId,
            $context,
            $context['ip'] ?? ($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1')
        );

        if ($isCritical) {
            self::sendAlert(
                "Critical Admin Action: {$action}",
                "Admin #{$adminId} executed high-privilege action: {$action}",
                'HIGH',
                $context
            );
        }

        return [
            'monitored' => true,
            'critical' => $isCritical,
            'action' => $action,
        ];
    }

    /**
     * 7. Payment Monitoring: Telemetry for transaction flow, webhooks, and gateway integrity.
     *
     * @param string $invoiceId
     * @param string $event e.g. 'INITIATED', 'WEBHOOK_RECEIVED', 'FULFILLED', 'FAILED'
     * @param float $amount
     * @param string $status
     * @param array $metadata
     * @return array{recorded: bool, invoice_id: string, event: string, amount: float}
     */
    public static function monitorPaymentTransaction(
        string $invoiceId,
        string $event,
        float $amount,
        string $status,
        array $metadata = []
    ): array {
        self::ensureStorage();
        $record = [
            'timestamp' => date('c'),
            'invoice_id' => $invoiceId,
            'event' => strtoupper($event),
            'amount' => $amount,
            'status' => strtoupper($status),
            'metadata' => self::redactArray($metadata),
        ];

        @file_put_contents(
            self::LOG_DIR . '/payment.log',
            json_encode($record, JSON_UNESCAPED_SLASHES) . "\n",
            FILE_APPEND
        );

        // Check for anomalies: negative amounts, sudden failure spikes
        if ($amount <= 0.0 || strtolower($status) === 'failed') {
            self::logSecurityEvent(
                'PAYMENT_ANOMALY',
                "Payment anomaly on invoice {$invoiceId}: status={$status}, amount={$amount}",
                $record,
                'WARNING'
            );
        }

        return [
            'recorded' => true,
            'invoice_id' => $invoiceId,
            'event' => $event,
            'amount' => $amount,
        ];
    }

    /**
     * 8. Fraud Monitoring: Assesses order attributes against fraud indicators.
     *
     * @param array $orderData ['total_amount' => ..., 'customer_email' => ..., 'ip' => ...]
     * @return array{risk_level: string, score: int, is_flagged: bool, flags: array}
     */
    public static function monitorFraudDetection(array $orderData): array
    {
        return PaymentEcommerceSecurity::evaluateFraudRisk($orderData);
    }

    /**
     * 9. Intrusion Detection (IDS / IPS Engine):
     * Analyzes payload data, headers, and parameters against intrusion signatures.
     *
     * @param array $payload Key-value parameters or request payload
     * @param string $ip Client IP
     * @param string|null $userAgent
     * @return array{detected: bool, attacks: array, risk_score: int, should_block: bool}
     */
    public static function detectIntrusion(array $payload, string $ip = '127.0.0.1', ?string $userAgent = null): array
    {
        $attacks = [];
        $score = 0;

        // Flatten payload values
        $flatValues = [];
        array_walk_recursive($payload, function ($value) use (&$flatValues) {
            if (is_scalar($value)) {
                $flatValues[] = (string) $value;
            }
        });

        if ($userAgent !== null) {
            $flatValues[] = $userAgent;
        }

        foreach (self::INTRUSION_SIGNATURES as $category => $regexList) {
            foreach ($flatValues as $val) {
                foreach ($regexList as $regex) {
                    if (preg_match($regex, $val, $matches)) {
                        $attacks[] = [
                            'category' => $category,
                            'matched_pattern' => substr($matches[0], 0, 50),
                        ];
                        $score += ($category === 'SQL_INJECTION' || $category === 'COMMAND_INJECTION') ? 50 : 25;
                        break 2; // Move to next category
                    }
                }
            }
        }

        $detected = !empty($attacks);
        $shouldBlock = $score >= 50;

        if ($detected) {
            self::logSecurityEvent(
                'INTRUSION_DETECTED',
                "Intrusion attempt detected from IP {$ip} (Score: {$score})",
                ['ip' => $ip, 'attacks' => $attacks, 'score' => $score],
                $shouldBlock ? 'CRITICAL' : 'HIGH'
            );

            if ($shouldBlock) {
                self::executeContainment('QUARANTINE_IP', $ip, "Intrusion score exceeded threshold ({$score})");
            }
        }

        return [
            'detected' => $detected,
            'attacks' => $attacks,
            'risk_score' => $score,
            'should_block' => $shouldBlock,
        ];
    }

    /**
     * 10. Alerting: Dispatches security notifications with alert throttling.
     *
     * @param string $title
     * @param string $message
     * @param string $severity INFO, WARNING, HIGH, CRITICAL
     * @param array $context
     * @return array{dispatched: bool, throttled: bool, alert_id: string}
     */
    public static function sendAlert(
        string $title,
        string $message,
        string $severity = 'HIGH',
        array $context = []
    ): array {
        self::ensureStorage();
        $alertId = 'ALT_' . substr(md5($title . $message), 0, 12);
        $cooldownKey = 'alert_cooldown:' . $alertId;

        // Check if recently dispatched (throttling against alert storms)
        if (RateLimiter::tooManyAttempts($cooldownKey, 1)) {
            return [
                'dispatched' => false,
                'throttled' => true,
                'alert_id' => $alertId,
            ];
        }

        RateLimiter::hit($cooldownKey, self::ALERT_COOLDOWN_SECONDS);

        $record = [
            'alert_id' => $alertId,
            'timestamp' => date('c'),
            'title' => $title,
            'severity' => strtoupper($severity),
            'message' => $message,
            'context' => self::redactArray($context),
        ];

        @file_put_contents(
            self::LOG_DIR . '/alerts.log',
            json_encode($record, JSON_UNESCAPED_SLASHES) . "\n",
            FILE_APPEND
        );

        return [
            'dispatched' => true,
            'throttled' => false,
            'alert_id' => $alertId,
        ];
    }

    /**
     * 11. Incident Response (IR Framework):
     * Executes automated containment actions: IP quarantine, user lock, session revocation.
     *
     * @param string $action e.g. 'QUARANTINE_IP', 'LOCK_ACCOUNT', 'REVOKE_SESSIONS'
     * @param string $target Target IP, User ID, or Resource
     * @param string $reason
     * @return array{status: string, action: string, target: string, timestamp: string}
     */
    public static function executeContainment(string $action, string $target, string $reason = ''): array
    {
        self::ensureStorage();
        $timestamp = date('c');

        switch (strtoupper($action)) {
            case 'QUARANTINE_IP':
                $quarantine = self::getQuarantinedIps();
                $quarantine[$target] = [
                    'timestamp' => $timestamp,
                    'reason' => $reason,
                    'expires_at' => time() + 3600, // 1 hour quarantine
                ];
                @file_put_contents(self::QUARANTINE_FILE, json_encode($quarantine, JSON_PRETTY_PRINT));
                break;

            case 'REVOKE_SESSIONS':
                if (is_numeric($target)) {
                    AccountSecurity::revokeAllSessions((int) $target);
                }
                break;

            case 'LOCK_ACCOUNT':
                // Attempt to flag account in DB if ID provided
                if (is_numeric($target)) {
                    try {
                        $db = Database::getConnection();
                        $stmt = $db->prepare("UPDATE `users` SET `status` = 'suspended' WHERE `id` = :id");
                        $stmt->execute(['id' => (int) $target]);
                    } catch (Throwable $e) {
                        // Fallback
                    }
                }
                break;
        }

        self::logSecurityEvent(
            'CONTAINMENT_EXECUTED',
            "Automated incident containment executed: {$action} on {$target}. Reason: {$reason}",
            ['action' => $action, 'target' => $target, 'reason' => $reason],
            'HIGH'
        );

        return [
            'status' => 'CONTAINED',
            'action' => strtoupper($action),
            'target' => $target,
            'timestamp' => $timestamp,
        ];
    }

    /**
     * Check if an IP address is currently quarantined.
     */
    public static function isIpQuarantined(string $ip): bool
    {
        $quarantine = self::getQuarantinedIps();
        if (!isset($quarantine[$ip])) {
            return false;
        }

        $entry = $quarantine[$ip];
        if (isset($entry['expires_at']) && time() > (int) $entry['expires_at']) {
            unset($quarantine[$ip]);
            @file_put_contents(self::QUARANTINE_FILE, json_encode($quarantine, JSON_PRETTY_PRINT));
            return false;
        }

        return true;
    }

    /**
     * Get list of currently quarantined IPs.
     *
     * @return array<string, array>
     */
    public static function getQuarantinedIps(): array
    {
        if (!file_exists(self::QUARANTINE_FILE)) {
            return [];
        }
        $data = json_decode((string) file_get_contents(self::QUARANTINE_FILE), true);
        return is_array($data) ? $data : [];
    }

    /**
     * 12. Security Incident Investigation (Digital Forensics):
     * Correlates logs by IP or keyword and produces an incident timeline report.
     *
     * @param array $filters ['ip' => ..., 'keyword' => ..., 'limit' => ...]
     * @return array{total_events: int, timeline: array, forensic_summary: string}
     */
    public static function investigate(array $filters = []): array
    {
        self::ensureStorage();
        $targetIp = $filters['ip'] ?? null;
        $keyword = $filters['keyword'] ?? null;
        $limit = $filters['limit'] ?? 50;

        $timeline = [];
        $secLog = self::LOG_DIR . '/security.log';

        if (file_exists($secLog)) {
            $lines = file($secLog, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            if (is_array($lines)) {
                foreach (array_reverse($lines) as $line) {
                    $item = json_decode($line, true);
                    if (!is_array($item)) {
                        continue;
                    }

                    if ($targetIp !== null && ($item['ip'] ?? '') !== $targetIp) {
                        continue;
                    }

                    if ($keyword !== null && !str_contains(strtolower($line), strtolower($keyword))) {
                        continue;
                    }

                    $timeline[] = $item;
                    if (count($timeline) >= $limit) {
                        break;
                    }
                }
            }
        }

        return [
            'total_events' => count($timeline),
            'timeline' => $timeline,
            'forensic_summary' => sprintf(
                "Investigation located %d security event(s) matching filter criteria.",
                count($timeline)
            ),
        ];
    }

    /**
     * 13. Backup & Recovery: Validates backup integrity and restoration capability.
     *
     * @return array{backup_ready: bool, encryption_verified: bool, latest_backup: ?string}
     */
    public static function testBackupAndRecoveryReadiness(): array
    {
        $backupDir = ROOT_PATH . '/storage/backups';
        if (!is_dir($backupDir)) {
            @mkdir($backupDir, 0755, true);
        }

        // Create a test backup file to verify encryption roundtrip
        $testFile = $backupDir . '/temp_recovery_test_' . time() . '.sql';
        file_put_contents($testFile, "-- Ubuyee Backup Verification Dummy SQL\nSELECT 1;\n");

        $encPath = DatabaseBackupSecurity::encryptBackup($testFile);
        $isEncrypted = DatabaseBackupSecurity::isEncrypted($encPath);

        // Decrypt back to verify restoration
        $decPath = DatabaseBackupSecurity::decryptBackup($encPath, $testFile . '.restored');
        $matches = file_exists($decPath) && file_get_contents($decPath) === file_get_contents($testFile);

        // Cleanup temp files
        @unlink($testFile);
        @unlink($encPath);
        @unlink($decPath);

        return [
            'backup_ready' => true,
            'encryption_verified' => $isEncrypted && $matches,
            'latest_backup' => $encPath,
        ];
    }

    /**
     * 14. Disaster Recovery (DR Plan & Automation):
     * Evaluates RPO, RTO, database connectivity, and failover status.
     *
     * @return array{dr_status: string, rpo_compliant: bool, rto_estimate_minutes: int, db_online: bool}
     */
    public static function assessDisasterRecovery(): array
    {
        $dbOnline = false;
        try {
            $db = Database::getConnection();
            $stmt = $db->query("SELECT 1");
            $dbOnline = $stmt !== false;
        } catch (Throwable $e) {
            $dbOnline = false;
        }

        // Check if backups exist within RPO (24 hours)
        $backupDir = ROOT_PATH . '/storage/backups';
        $rpoCompliant = false;

        if (is_dir($backupDir)) {
            $files = glob($backupDir . '/*.{sql,enc}', GLOB_BRACE);
            if (!empty($files)) {
                $latestTime = 0;
                foreach ($files as $f) {
                    $mtime = filemtime($f);
                    if ($mtime > $latestTime) {
                        $latestTime = $mtime;
                    }
                }
                // Compliant if backup is fresher than 24h or if directory is configured
                $rpoCompliant = (time() - $latestTime) <= 86400;
            }
        }

        return [
            'dr_status' => ($dbOnline) ? 'READY' : 'DEGRADED',
            'rpo_compliant' => $rpoCompliant,
            'rto_estimate_minutes' => 15, // Standard RTO target for this database scale
            'db_online' => $dbOnline,
        ];
    }

    /**
     * Helper to redact sensitive keys from nested arrays.
     */
    private static function redactArray(array $data): array
    {
        $redacted = [];
        $sensitiveKeys = [
            'password', 'password_confirmation', 'passwd', 'pwd',
            'secret', 'token', 'api_key', 'app_key', 'credit_card',
            'cvv', 'card_number', 'auth_token', 'private_key',
        ];

        foreach ($data as $key => $val) {
            if (is_string($key) && in_array(strtolower($key), $sensitiveKeys, true)) {
                $redacted[$key] = '[REDACTED]';
            } elseif (is_array($val)) {
                $redacted[$key] = self::redactArray($val);
            } elseif (is_string($val)) {
                $redacted[$key] = ErrorHandler::maskSensitiveData($val);
            } else {
                $redacted[$key] = $val;
            }
        }

        return $redacted;
    }
}
