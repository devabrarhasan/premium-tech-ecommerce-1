<?php

declare(strict_types=1);

namespace App\Core\Security;

use App\Core\Database;
use App\Core\Session;

class AdminAuditLogger
{
    private const ADMIN_INACTIVITY_TIMEOUT = 1800; // 30 minutes

    /**
     * Verify if the incoming client IP is permitted to access the admin console.
     */
    public static function isIpAllowed(string $ip): bool
    {
        $allowed = env('ADMIN_ALLOWED_IPS');
        if (!$allowed || trim((string) $allowed) === '') {
            return true; // No IP restriction active
        }

        $list = array_map('trim', explode(',', (string) $allowed));
        if (in_array('*', $list, true) || in_array($ip, $list, true)) {
            return true;
        }

        // Support CIDR subnet checks (e.g. 192.168.1.0/24)
        foreach ($list as $entry) {
            if (str_contains($entry, '/')) {
                [$subnet, $bits] = explode('/', $entry);
                $ipLong = ip2long($ip);
                $subnetLong = ip2long($subnet);
                if ($ipLong !== false && $subnetLong !== false) {
                    $mask = -1 << (32 - (int) $bits);
                    if (($ipLong & $mask) === ($subnetLong & $mask)) {
                        return true;
                    }
                }
            }
        }

        return false;
    }

    /**
     * Check and enforce admin session inactivity timeout.
     * Returns false if session expired, true if still active.
     */
    public static function checkInactivityTimeout(): bool
    {
        $adminId = Session::get('admin_id');
        if (!$adminId) {
            return true;
        }

        $lastActivity = Session::get('_admin_last_activity');
        $now = time();

        if ($lastActivity && ($now - (int) $lastActivity) > self::ADMIN_INACTIVITY_TIMEOUT) {
            // Inactivity timeout reached: destroy admin session
            Session::remove('admin_id');
            Session::remove('admin_name');
            Session::remove('admin_email');
            Session::remove('admin_role');
            Session::remove('_admin_last_activity');
            Session::regenerate(true);
            return false;
        }

        Session::set('_admin_last_activity', $now);
        return true;
    }

    /**
     * Log an administrative security action for auditing.
     *
     * @param int|null $adminId
     * @param string $action e.g. 'update_setting', 'order_status_change', 'inventory_adjustment'
     * @param string $targetType e.g. 'order', 'setting', 'product'
     * @param string|int|null $targetId
     * @param string $description
     * @param string $ip
     */
    public static function log(
        ?int $adminId,
        string $action,
        string $targetType,
        string|int|null $targetId = null,
        string $description = '',
        string $ip = '127.0.0.1'
    ): void {
        $effectiveAdminId = $adminId ?? Session::get('admin_id');

        // 1. Log to database if table exists
        try {
            $db = Database::getConnection();
            $stmt = $db->prepare(
                "INSERT INTO `admin_logs` (`admin_id`, `action`, `target_type`, `target_id`, `description`, `ip_address`, `created_at`)
                 VALUES (:aid, :action, :type, :tid, :desc, :ip, NOW())"
            );
            $stmt->execute([
                'aid' => $effectiveAdminId,
                'action' => $action,
                'type' => $targetType,
                'tid' => $targetId !== null ? (string) $targetId : null,
                'desc' => $description,
                'ip' => $ip,
            ]);
        } catch (\Throwable $e) {
            // 2. Fallback to audit log file
            $logDir = ROOT_PATH . '/storage/logs';
            if (!is_dir($logDir)) {
                @mkdir($logDir, 0755, true);
            }

            $entry = sprintf(
                "[%s] [IP: %s] [Admin: %s] [%s] %s (Target: %s #%s)\n",
                date('Y-m-d H:i:s'),
                $ip,
                $effectiveAdminId ?? 'system',
                strtoupper($action),
                $description,
                $targetType,
                (string) ($targetId ?? 'N/A')
            );
            @file_put_contents($logDir . '/admin_audit.log', $entry, FILE_APPEND);
        }
    }
}
