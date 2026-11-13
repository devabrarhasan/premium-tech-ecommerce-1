<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use App\Models\Notification;
use PDO;

class NotificationRepository extends BaseRepository
{
    protected string $table = 'notifications';
    protected ?string $modelClass = Notification::class;

    public function __construct(?PDO $db = null)
    {
        parent::__construct($db ?? Database::getConnection());
    }

    /**
     * Ensure notifications table and schema exist in the database.
     */
    public function ensureTableExists(): void
    {
        try {
            $db = $this->getConnection();
            $db->exec("
                CREATE TABLE IF NOT EXISTS `{$this->table}` (
                    `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
                    `user_id` int(10) unsigned DEFAULT NULL,
                    `type` varchar(50) NOT NULL DEFAULT 'system',
                    `title` varchar(150) NOT NULL,
                    `message` text NOT NULL,
                    `link` varchar(255) DEFAULT NULL,
                    `is_read` tinyint(1) NOT NULL DEFAULT 0,
                    `read_at` timestamp NULL DEFAULT NULL,
                    `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
                    PRIMARY KEY (`id`),
                    KEY `idx_notif_user_id` (`user_id`),
                    KEY `idx_notif_type` (`type`),
                    KEY `idx_notif_is_read` (`is_read`),
                    KEY `idx_notif_created_at` (`created_at`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
            ");
        } catch (\Throwable $e) {}
    }

    /**
     * Format a MySQL timestamp into a friendly human-readable elapsed time string.
     */
    public static function formatTimeAgo(?string $datetime): string
    {
        if (empty($datetime)) {
            return 'Just now';
        }
        $timestamp = strtotime($datetime);
        if (!$timestamp) {
            return 'Just now';
        }
        $diff = time() - $timestamp;
        if ($diff < 45) {
            return 'Just now';
        } elseif ($diff < 3600) {
            $mins = max(1, (int) floor($diff / 60));
            return $mins . ' min' . ($mins > 1 ? 's' : '') . ' ago';
        } elseif ($diff < 86400) {
            $hours = (int) floor($diff / 3600);
            return $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ago';
        } elseif ($diff < 604800) {
            $days = (int) floor($diff / 86400);
            return $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
        }
        return date('d M, h:i A', $timestamp);
    }

    /**
     * Get recent notifications for Admin topbar dropdown (default 3).
     *
     * @param int $limit
     * @return array
     */
    public function getRecentForAdmin(int $limit = 3): array
    {
        $this->ensureTableExists();
        $this->syncSystemAlerts();
        $db = $this->getConnection();

        // Query active notifications matching "all" tab of /admin/notifications
        $stmt = $db->prepare("
            SELECT n.*, u.name AS user_name, u.email AS user_email
            FROM `{$this->table}` n
            LEFT JOIN `users` u ON n.user_id = u.id
            WHERE n.is_read = 0
            ORDER BY n.id DESC
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Fallback to latest notifications overall if none are unread
        if (empty($rows)) {
            $stmtFallback = $db->prepare("
                SELECT n.*, u.name AS user_name, u.email AS user_email
                FROM `{$this->table}` n
                LEFT JOIN `users` u ON n.user_id = u.id
                ORDER BY n.id DESC
                LIMIT :limit
            ");
            $stmtFallback->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmtFallback->execute();
            $rows = $stmtFallback->fetchAll(PDO::FETCH_ASSOC);
        }

        foreach ($rows as &$r) {
            $r['time_ago'] = self::formatTimeAgo($r['created_at'] ?? null);
            $r['is_read'] = (int) ($r['is_read'] ?? 0);
            $r['link'] = !empty($r['link']) ? $r['link'] : '/admin/notifications';
        }
        unset($r);

        return $rows;
    }

    /**
     * Get recent notifications for Customer / User topbar dropdown (default 3).
     *
     * @param int|null $userId
     * @param int $limit
     * @return array
     */
    public function getRecentForUser(?int $userId, int $limit = 3): array
    {
        $this->ensureTableExists();
        $db = $this->getConnection();

        if (!$userId || $userId <= 0) {
            return [];
        }

        // Strictly query notifications belonging to this specific user (excluding admin panel URLs)
        // 1. Prioritize unread notifications
        $stmt = $db->prepare("
            SELECT * FROM `{$this->table}`
            WHERE `user_id` = :uid AND `is_read` = 0 AND (`link` IS NULL OR `link` NOT LIKE '/admin/%')
            ORDER BY `id` DESC
            LIMIT :limit
        ");
        $stmt->bindValue(':uid', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // 2. If fewer than $limit unread, fill with the user's latest overall notifications
        if (count($rows) < $limit) {
            $stmtFallback = $db->prepare("
                SELECT * FROM `{$this->table}`
                WHERE `user_id` = :uid AND (`link` IS NULL OR `link` NOT LIKE '/admin/%')
                ORDER BY `id` DESC
                LIMIT :limit
            ");
            $stmtFallback->bindValue(':uid', $userId, PDO::PARAM_INT);
            $stmtFallback->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmtFallback->execute();
            $rows = $stmtFallback->fetchAll(PDO::FETCH_ASSOC);
        }

        foreach ($rows as &$r) {
            $r['time_ago'] = self::formatTimeAgo($r['created_at'] ?? null);
            $r['is_read'] = (int) ($r['is_read'] ?? 0);
            $r['link'] = !empty($r['link']) ? $r['link'] : '/account/notifications';
        }
        unset($r);

        return $rows;
    }

    /**
     * Get unread count for Admin topbar badge.
     *
     * @return int
     */
    public function getUnreadCountAdmin(): int
    {
        $this->ensureTableExists();
        $db = $this->getConnection();
        $stmt = $db->query("SELECT COUNT(*) FROM `{$this->table}` WHERE `is_read` = 0");
        return (int) ($stmt ? $stmt->fetchColumn() : 0);
    }

    /**
     * Get customer notifications, ordered newest first, with optional type filter.
     *
     * @param int $userId
     * @param int $limit
     * @param string|null $type
     * @return array<Notification>
     */
    public function getByUserId(int $userId, int $limit = 50, ?string $type = null): array
    {
        $db = $this->getConnection();
        $params = ['uid' => $userId];

        $typeClause = '';
        if ($type !== null && in_array($type, ['order', 'payment', 'delivery', 'promotion', 'stock', 'system'], true)) {
            $typeClause = 'AND `type` = :type';
            $params['type'] = $type;
        }

        $sql = "SELECT * FROM `{$this->table}`
                WHERE `user_id` = :uid {$typeClause}
                ORDER BY `id` DESC
                LIMIT :limit";

        $stmt = $db->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue(':' . $key, $val);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return array_map(fn($row) => new Notification($row), $rows);
    }

    /**
     * Get unread notifications count for badge display.
     *
     * @param int $userId
     * @return int
     */
    public function getUnreadCount(int $userId): int
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("
            SELECT COUNT(*) FROM `{$this->table}`
            WHERE `user_id` = :uid AND `is_read` = 0
        ");
        $stmt->execute(['uid' => $userId]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Mark a specific notification as read.
     *
     * @param int $id
     * @param int $userId
     * @return bool
     */
    public function markAsRead(int $id, int $userId): bool
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("
            UPDATE `{$this->table}`
            SET `is_read` = 1, `read_at` = NOW()
            WHERE `id` = :id AND `user_id` = :uid
        ");
        return $stmt->execute(['id' => $id, 'uid' => $userId]);
    }

    /**
     * Mark all unread notifications for a customer as read.
     *
     * @param int $userId
     * @return bool
     */
    public function markAllAsRead(int $userId): bool
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("
            UPDATE `{$this->table}`
            SET `is_read` = 1, `read_at` = NOW()
            WHERE `user_id` = :uid AND `is_read` = 0
        ");
        return $stmt->execute(['uid' => $userId]);
    }

    /**
     * Delete a notification enforcing tenant isolation.
     *
     * @param int $id
     * @param int $userId
     * @return bool
     */
    public function deleteForUser(int $id, int $userId): bool
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("
            DELETE FROM `{$this->table}`
            WHERE `id` = :id AND `user_id` = :uid
        ");
        return $stmt->execute(['id' => $id, 'uid' => $userId]);
    }

    /**
     * Get notifications for a customer based on requested tab.
     *
     * @param int $userId
     * @param string $tab ('all', 'marked', 'order', 'payment', 'review', 'promotions', 'system')
     * @param int $page
     * @param int $perPage
     * @return array
     */
    public function getNotificationsForCustomer(int $userId, string $tab = 'all', int $page = 1, int $perPage = 20): array
    {
        $db = $this->getConnection();
        $offset = max(0, ($page - 1) * $perPage);

        $whereClauses = ["n.user_id = :uid"];
        $params = ['uid' => $userId];

        switch ($tab) {
            case 'marked':
                $whereClauses[] = "n.is_read = 1";
                break;
            case 'order':
                $whereClauses[] = "n.type IN ('order', 'order_status', 'delivery')";
                $whereClauses[] = "n.is_read = 0";
                break;
            case 'payment':
                $whereClauses[] = "n.type = 'payment'";
                $whereClauses[] = "n.is_read = 0";
                break;
            case 'review':
                $whereClauses[] = "n.type = 'review'";
                $whereClauses[] = "n.is_read = 0";
                break;
            case 'promotions':
                $whereClauses[] = "n.type IN ('promotions', 'promotion')";
                $whereClauses[] = "n.is_read = 0";
                break;
            case 'system':
                $whereClauses[] = "n.type NOT IN ('order', 'order_status', 'delivery', 'payment', 'review', 'promotions', 'promotion')";
                $whereClauses[] = "n.is_read = 0";
                break;
            case 'all':
            default:
                // Show all active / unread notifications for this customer
                $whereClauses[] = "n.is_read = 0";
                break;
        }

        $whereSql = implode(' AND ', $whereClauses);

        // Count total for this tab
        $countSql = "SELECT COUNT(*) FROM `{$this->table}` n WHERE {$whereSql}";
        $countStmt = $db->prepare($countSql);
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        // Fetch data
        $dataSql = "
            SELECT n.*
            FROM `{$this->table}` n
            WHERE {$whereSql}
            ORDER BY n.id DESC
            LIMIT {$perPage} OFFSET {$offset}
        ";
        $dataStmt = $db->prepare($dataSql);
        $dataStmt->execute($params);
        $notifications = $dataStmt->fetchAll(PDO::FETCH_ASSOC);

        $lastPage = max(1, (int) ceil($total / $perPage));

        return [
            'notifications' => $notifications,
            'total' => $total,
            'current_page' => $page,
            'per_page' => $perPage,
            'last_page' => $lastPage,
        ];
    }

    /**
     * Get aggregate statistics and tab badge counts for Customer Notifications Center.
     *
     * @param int $userId
     * @return array
     */
    public function getStatsForCustomer(int $userId): array
    {
        $db = $this->getConnection();

        // 4 KPI Cards
        $sql = "
            SELECT 
                COUNT(*) AS total_count,
                COALESCE(SUM(CASE WHEN is_read = 1 THEN 1 ELSE 0 END), 0) AS marked_count,
                COALESCE(SUM(CASE WHEN type IN ('order', 'order_status', 'delivery') THEN 1 ELSE 0 END), 0) AS order_alerts,
                COALESCE(SUM(CASE WHEN type = 'payment' THEN 1 ELSE 0 END), 0) AS payment_alerts
            FROM `{$this->table}`
            WHERE `user_id` = :uid
        ";
        $stmt = $db->prepare($sql);
        $stmt->execute(['uid' => $userId]);
        $row = $stmt ? $stmt->fetch(PDO::FETCH_ASSOC) : [];

        // Tab badge counts (active/unmarked items per category, and total marked)
        $tabSql = "
            SELECT
                COALESCE(SUM(CASE WHEN is_read = 0 THEN 1 ELSE 0 END), 0) AS count_all,
                COALESCE(SUM(CASE WHEN is_read = 1 THEN 1 ELSE 0 END), 0) AS count_marked,
                COALESCE(SUM(CASE WHEN type IN ('order', 'order_status', 'delivery') AND is_read = 0 THEN 1 ELSE 0 END), 0) AS count_order,
                COALESCE(SUM(CASE WHEN type = 'payment' AND is_read = 0 THEN 1 ELSE 0 END), 0) AS count_payment,
                COALESCE(SUM(CASE WHEN type = 'review' AND is_read = 0 THEN 1 ELSE 0 END), 0) AS count_review,
                COALESCE(SUM(CASE WHEN type IN ('promotions', 'promotion') AND is_read = 0 THEN 1 ELSE 0 END), 0) AS count_promotions,
                COALESCE(SUM(CASE WHEN type NOT IN ('order', 'order_status', 'delivery', 'payment', 'review', 'promotions', 'promotion') AND is_read = 0 THEN 1 ELSE 0 END), 0) AS count_system
            FROM `{$this->table}`
            WHERE `user_id` = :uid
        ";
        $tabStmt = $db->prepare($tabSql);
        $tabStmt->execute(['uid' => $userId]);
        $tabRow = $tabStmt ? $tabStmt->fetch(PDO::FETCH_ASSOC) : [];

        return [
            'total' => (int) ($row['total_count'] ?? 0),
            'marked' => (int) ($row['marked_count'] ?? 0),
            'order_alerts' => (int) ($row['order_alerts'] ?? 0),
            'payment_alerts' => (int) ($row['payment_alerts'] ?? 0),
            'counts' => [
                'all' => (int) ($tabRow['count_all'] ?? 0),
                'marked' => (int) ($tabRow['count_marked'] ?? 0),
                'order' => (int) ($tabRow['count_order'] ?? 0),
                'payment' => (int) ($tabRow['count_payment'] ?? 0),
                'review' => (int) ($tabRow['count_review'] ?? 0),
                'promotions' => (int) ($tabRow['count_promotions'] ?? 0),
                'system' => (int) ($tabRow['count_system'] ?? 0),
            ]
        ];
    }

    /**
     * Mark all notifications of a specific tab as read for a customer.
     *
     * @param int $userId
     * @param string $tab
     * @return bool
     */
    public function markTabAsReadForUser(int $userId, string $tab): bool
    {
        $db = $this->getConnection();
        $where = "`user_id` = :uid AND `is_read` = 0";

        switch ($tab) {
            case 'order':
                $where .= " AND `type` IN ('order', 'order_status', 'delivery')";
                break;
            case 'payment':
                $where .= " AND `type` = 'payment'";
                break;
            case 'review':
                $where .= " AND `type` = 'review'";
                break;
            case 'promotions':
                $where .= " AND `type` IN ('promotions', 'promotion')";
                break;
            case 'system':
                $where .= " AND `type` NOT IN ('order', 'order_status', 'delivery', 'payment', 'review', 'promotions', 'promotion')";
                break;
            case 'all':
            default:
                // marks all unread for user
                break;
        }

        $stmt = $db->prepare("UPDATE `{$this->table}` SET `is_read` = 1, `read_at` = NOW() WHERE {$where}");
        return $stmt->execute(['uid' => $userId]);
    }

    /**
     * Create a notification record for events.
     *
     * @param int $userId
     * @param string $type ('order', 'payment', 'delivery', 'promotion', 'stock', 'system')
     * @param string $title
     * @param string $message
     * @param string|null $link
     * @return int
     */
    public function createNotification(
        int|null $userId,
        string $type,
        string $title,
        string $message,
        ?string $link = null
    ): int {
        $db = $this->getConnection();
        $typeClean = strtolower(trim($type));
        $uid = ($userId !== null && $userId > 0) ? $userId : null;

        $stmt = $db->prepare("
            INSERT INTO `{$this->table}` (
                `user_id`, `type`, `title`, `message`, `link`, `is_read`, `created_at`
            ) VALUES (
                :uid, :type, :title, :message, :link, 0, NOW()
            )
        ");

        $stmt->execute([
            'uid' => $uid,
            'type' => $typeClean,
            'title' => trim($title),
            'message' => trim($message),
            'link' => !empty($link) ? trim($link) : null,
        ]);

        return (int) $db->lastInsertId();
    }

    /**
     * Get notifications for admin based on requested tab.
     *
     * @param string $tab ('all', 'marked', 'account', 'order', 'order_status', 'payment', 'review', 'stock', 'promotions')
     * @param int $page
     * @param int $perPage
     * @return array
     */
    public function getNotificationsForAdmin(string $tab = 'all', int $page = 1, int $perPage = 30): array
    {
        $this->syncSystemAlerts();
        $db = $this->getConnection();
        $offset = max(0, ($page - 1) * $perPage);

        $whereClauses = ["1=1"];
        $params = [];

        switch ($tab) {
            case 'marked':
                $whereClauses[] = "n.is_read = 1";
                break;
            case 'account':
                $whereClauses[] = "n.type IN ('account', 'customer')";
                $whereClauses[] = "n.is_read = 0";
                break;
            case 'order':
                $whereClauses[] = "n.type = 'order'";
                $whereClauses[] = "n.is_read = 0";
                break;
            case 'order_status':
                $whereClauses[] = "n.type = 'order_status'";
                $whereClauses[] = "n.is_read = 0";
                break;
            case 'payment':
                $whereClauses[] = "n.type = 'payment'";
                $whereClauses[] = "n.is_read = 0";
                break;
            case 'review':
                $whereClauses[] = "n.type = 'review'";
                $whereClauses[] = "n.is_read = 0";
                break;
            case 'stock':
                $whereClauses[] = "n.type = 'stock'";
                $whereClauses[] = "n.is_read = 0";
                break;
            case 'promotions':
                $whereClauses[] = "n.type IN ('promotions', 'promotion')";
                $whereClauses[] = "n.is_read = 0";
                break;
            case 'question':
                $whereClauses[] = "n.type = 'question'";
                $whereClauses[] = "n.is_read = 0";
                break;
            case 'all':
            default:
                // Show all active / unread notifications
                $whereClauses[] = "n.is_read = 0";
                break;
        }

        $whereSql = implode(' AND ', $whereClauses);

        // Count total for this tab
        $countSql = "SELECT COUNT(*) FROM `{$this->table}` n LEFT JOIN `users` u ON n.user_id = u.id WHERE {$whereSql}";
        $countStmt = $db->prepare($countSql);
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        // Fetch data
        $dataSql = "
            SELECT n.*,
                   u.name AS user_name,
                   u.email AS user_email
            FROM `{$this->table}` n
            LEFT JOIN `users` u ON n.user_id = u.id
            WHERE {$whereSql}
            ORDER BY n.id DESC
            LIMIT {$perPage} OFFSET {$offset}
        ";
        $dataStmt = $db->prepare($dataSql);
        $dataStmt->execute($params);
        $notifications = $dataStmt->fetchAll(PDO::FETCH_ASSOC);

        $lastPage = max(1, (int) ceil($total / $perPage));

        return [
            'notifications' => $notifications,
            'total' => $total,
            'current_page' => $page,
            'per_page' => $perPage,
            'last_page' => $lastPage,
        ];
    }

    /**
     * Get aggregate statistics and tab badge counts for Admin Notifications Dashboard.
     *
     * @return array
     */
    public function getStatsForAdmin(): array
    {
        $this->syncSystemAlerts();
        $db = $this->getConnection();

        // 4 KPI Cards
        $sql = "
            SELECT 
                COUNT(*) AS total_count,
                COALESCE(SUM(CASE WHEN is_read = 1 THEN 1 ELSE 0 END), 0) AS marked_count,
                COALESCE(SUM(CASE WHEN type IN ('order', 'order_status') THEN 1 ELSE 0 END), 0) AS order_alerts,
                COALESCE(SUM(CASE WHEN type = 'payment' THEN 1 ELSE 0 END), 0) AS payment_alerts
            FROM `{$this->table}`
        ";
        $stmt = $db->query($sql);
        $row = $stmt ? $stmt->fetch(PDO::FETCH_ASSOC) : [];

        // Tab badge counts (active/unmarked items per category, and total marked)
        $tabSql = "
            SELECT
                COALESCE(SUM(CASE WHEN is_read = 0 THEN 1 ELSE 0 END), 0) AS count_all,
                COALESCE(SUM(CASE WHEN is_read = 1 THEN 1 ELSE 0 END), 0) AS count_marked,
                COALESCE(SUM(CASE WHEN type IN ('account', 'customer') AND is_read = 0 THEN 1 ELSE 0 END), 0) AS count_account,
                COALESCE(SUM(CASE WHEN type = 'order' AND is_read = 0 THEN 1 ELSE 0 END), 0) AS count_order,
                COALESCE(SUM(CASE WHEN type = 'order_status' AND is_read = 0 THEN 1 ELSE 0 END), 0) AS count_order_status,
                COALESCE(SUM(CASE WHEN type = 'payment' AND is_read = 0 THEN 1 ELSE 0 END), 0) AS count_payment,
                COALESCE(SUM(CASE WHEN type = 'review' AND is_read = 0 THEN 1 ELSE 0 END), 0) AS count_review,
                COALESCE(SUM(CASE WHEN type = 'stock' AND is_read = 0 THEN 1 ELSE 0 END), 0) AS count_stock,
                COALESCE(SUM(CASE WHEN type IN ('promotions', 'promotion') AND is_read = 0 THEN 1 ELSE 0 END), 0) AS count_promotions,
                COALESCE(SUM(CASE WHEN type = 'question' AND is_read = 0 THEN 1 ELSE 0 END), 0) AS count_question
            FROM `{$this->table}`
        ";
        $tabStmt = $db->query($tabSql);
        $tabRow = $tabStmt ? $tabStmt->fetch(PDO::FETCH_ASSOC) : [];

        return [
            'total' => (int) ($row['total_count'] ?? 0),
            'marked' => (int) ($row['marked_count'] ?? 0),
            'order_alerts' => (int) ($row['order_alerts'] ?? 0),
            'payment_alerts' => (int) ($row['payment_alerts'] ?? 0),
            'counts' => [
                'all' => (int) ($tabRow['count_all'] ?? 0),
                'marked' => (int) ($tabRow['count_marked'] ?? 0),
                'account' => (int) ($tabRow['count_account'] ?? 0),
                'order' => (int) ($tabRow['count_order'] ?? 0),
                'order_status' => (int) ($tabRow['count_order_status'] ?? 0),
                'payment' => (int) ($tabRow['count_payment'] ?? 0),
                'review' => (int) ($tabRow['count_review'] ?? 0),
                'stock' => (int) ($tabRow['count_stock'] ?? 0),
                'promotions' => (int) ($tabRow['count_promotions'] ?? 0),
                'question' => (int) ($tabRow['count_question'] ?? 0),
            ]
        ];
    }

    /**
     * Mark a notification as read (moves to Marked tab).
     *
     * @param int $id
     * @return bool
     */
    public function markAsReadAdmin(int $id): bool
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("UPDATE `{$this->table}` SET `is_read` = 1, `read_at` = NOW() WHERE `id` = :id");
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Mark all notifications across all tabs as read.
     *
     * @return bool
     */
    public function markAllAsReadAdmin(): bool
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("UPDATE `{$this->table}` SET `is_read` = 1, `read_at` = NOW() WHERE `is_read` = 0");
        return $stmt->execute();
    }

    /**
     * Mark all notifications of a specific tab as read.
     *
     * @param string $tab
     * @return bool
     */
    public function markTabAsReadAdmin(string $tab): bool
    {
        $db = $this->getConnection();
        $where = "is_read = 0";

        switch ($tab) {
            case 'account':
                $where .= " AND type IN ('account', 'customer')";
                break;
            case 'order':
                $where .= " AND type = 'order'";
                break;
            case 'order_status':
                $where .= " AND type = 'order_status'";
                break;
            case 'payment':
                $where .= " AND type = 'payment'";
                break;
            case 'review':
                $where .= " AND type = 'review'";
                break;
            case 'stock':
                $where .= " AND type = 'stock'";
                break;
            case 'promotions':
                $where .= " AND type IN ('promotions', 'promotion')";
                break;
            case 'question':
                $where .= " AND type = 'question'";
                break;
            case 'all':
            default:
                // marks all
                break;
        }

        $stmt = $db->prepare("UPDATE `{$this->table}` SET `is_read` = 1, `read_at` = NOW() WHERE {$where}");
        return $stmt->execute();
    }

    /**
     * Delete a notification permanently from database.
     *
     * @param int $id
     * @return bool
     */
    public function deleteAdmin(int $id): bool
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("DELETE FROM `{$this->table}` WHERE `id` = :id");
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Delete all notifications permanently from the database.
     *
     * @return bool
     */
    public function deleteAllAdmin(): bool
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("DELETE FROM `{$this->table}`");
        return $stmt->execute();
    }

    /**
     * Delete all notifications belonging to a specific tab.
     *
     * @param string $tab
     * @return bool
     */
    public function deleteTabAdmin(string $tab): bool
    {
        $db = $this->getConnection();
        $where = "1=1";

        switch ($tab) {
            case 'marked':
                $where = "is_read = 1";
                break;
            case 'account':
                $where = "type IN ('account', 'customer') AND is_read = 0";
                break;
            case 'order':
                $where = "type = 'order' AND is_read = 0";
                break;
            case 'order_status':
                $where = "type = 'order_status' AND is_read = 0";
                break;
            case 'payment':
                $where = "type = 'payment' AND is_read = 0";
                break;
            case 'review':
                $where = "type = 'review' AND is_read = 0";
                break;
            case 'stock':
                $where = "type = 'stock' AND is_read = 0";
                break;
            case 'promotions':
                $where = "type IN ('promotions', 'promotion') AND is_read = 0";
                break;
            case 'question':
                $where = "type = 'question' AND is_read = 0";
                break;
            case 'all':
            default:
                $where = "is_read = 0";
                break;
        }

        $stmt = $db->prepare("DELETE FROM `{$this->table}` WHERE {$where}");
        return $stmt->execute();
    }

    /**
     * Synchronize dynamic stock alerts and promotion ending alerts.
     */
    public function syncSystemAlerts(): void
    {
        $db = $this->getConnection();

        // 1. Sync Low Stock Alerts
        try {
            $stockSql = "
                SELECT p.id, p.name, p.sku, p.stock, p.low_stock_threshold
                FROM `products` p
                WHERE p.status != 'archived'
                  AND p.stock <= p.low_stock_threshold
                  AND NOT EXISTS (
                      SELECT 1 FROM `{$this->table}` n
                      WHERE n.type = 'stock'
                        AND n.title LIKE CONCAT('%', p.name, '%')
                        AND n.is_read = 0
                  )
                LIMIT 10
            ";
            $stockStmt = $db->query($stockSql);
            $lowStockProducts = $stockStmt ? $stockStmt->fetchAll(PDO::FETCH_ASSOC) : [];

            foreach ($lowStockProducts as $prod) {
                $pName = (string) $prod['name'];
                $pSku = (string) ($prod['sku'] ?? 'N/A');
                $pStock = (int) $prod['stock'];
                $pThreshold = (int) $prod['low_stock_threshold'];

                $insStmt = $db->prepare("
                    INSERT INTO `{$this->table}` (`user_id`, `type`, `title`, `message`, `link`, `is_read`, `created_at`)
                    VALUES (NULL, 'stock', :title, :msg, '/admin/inventory', 0, NOW())
                ");
                $insStmt->execute([
                    'title' => "Low Stock Alert: {$pName}",
                    'msg' => "Product '{$pName}' (SKU: {$pSku}) has fallen to {$pStock} unit(s), which is at or below the alert threshold of {$pThreshold}.",
                ]);
            }
        } catch (\Throwable $e) {
            // Silently continue
        }

        // 2. Sync Promotion Ending Alerts
        try {
            $promoSql = "
                SELECT pr.id, pr.name, pr.end_date, pr.alert_before_end_at
                FROM `promotions` pr
                WHERE pr.status = 'active'
                  AND pr.alert_before_end_at IS NOT NULL
                  AND NOW() >= pr.alert_before_end_at
                  AND pr.alert_sent_at IS NULL
                LIMIT 10
            ";
            $promoStmt = $db->query($promoSql);
            $endingPromos = $promoStmt ? $promoStmt->fetchAll(PDO::FETCH_ASSOC) : [];

            foreach ($endingPromos as $promo) {
                $prId = (int) $promo['id'];
                $prName = (string) $promo['name'];
                $endDate = date('d M Y, h:i A', strtotime((string) $promo['end_date']));

                $insStmt = $db->prepare("
                    INSERT INTO `{$this->table}` (`user_id`, `type`, `title`, `message`, `link`, `is_read`, `created_at`)
                    VALUES (NULL, 'promotions', :title, :msg, '/admin/promotions', 0, NOW())
                ");
                $insStmt->execute([
                    'title' => "Promotion Ending Soon Alert",
                    'msg' => "Promotion campaign '{$prName}' is ending soon on {$endDate}. Please review active discounts and featured items.",
                ]);

                $upPromo = $db->prepare("UPDATE `promotions` SET `alert_sent_at` = NOW() WHERE `id` = :id");
                $upPromo->execute(['id' => $prId]);
            }
        } catch (\Throwable $e) {
            // Silently continue
        }
    }

    /**
     * Broadcast a notification to all customers or a specific customer.
     *
     * @param string $type
     * @param string $title
     * @param string $message
     * @param string|null $link
     * @param int|null $userId
     * @return int Count of dispatched notifications
     */
    public function broadcastNotification(
        string $type,
        string $title,
        string $message,
        ?string $link = null,
        ?int $userId = null
    ): int {
        $db = $this->getConnection();
        $validType = strtolower(trim($type));

        if ($userId !== null && $userId > 0) {
            $this->createNotification($userId, $validType, $title, $message, $link);
            return 1;
        }

        // Broadcast to all users
        $userStmt = $db->query("SELECT id FROM `users`");
        $userIds = $userStmt ? $userStmt->fetchAll(PDO::FETCH_COLUMN) : [];

        if (empty($userIds)) {
            // Store as system broadcast with user_id = null
            $stmt = $db->prepare("INSERT INTO `{$this->table}` (`user_id`, `type`, `title`, `message`, `link`, `is_read`, `created_at`) VALUES (NULL, :t, :tit, :m, :l, 0, NOW())");
            $stmt->execute(['t' => $validType, 'tit' => trim($title), 'm' => trim($message), 'l' => $link]);
            return 1;
        }

        $count = 0;
        foreach ($userIds as $uid) {
            $this->createNotification((int) $uid, $validType, $title, $message, $link);
            $count++;
        }
        return $count;
    }
}
