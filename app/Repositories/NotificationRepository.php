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
        int $userId,
        string $type,
        string $title,
        string $message,
        ?string $link = null
    ): int {
        $db = $this->getConnection();
        $allowedTypes = ['order', 'payment', 'delivery', 'promotion', 'stock', 'system'];
        $validType = in_array($type, $allowedTypes, true) ? $type : 'system';

        $stmt = $db->prepare("
            INSERT INTO `{$this->table}` (
                `user_id`, `type`, `title`, `message`, `link`, `is_read`, `created_at`
            ) VALUES (
                :uid, :type, :title, :message, :link, 0, NOW()
            )
        ");

        $stmt->execute([
            'uid' => $userId,
            'type' => $validType,
            'title' => trim($title),
            'message' => trim($message),
            'link' => !empty($link) ? trim($link) : null,
        ]);

        return (int) $db->lastInsertId();
    }

    /**
     * Get paginated notifications list for admin with customer details and filters.
     *
     * @param array $filters
     * @param int $page
     * @param int $perPage
     * @return array
     */
    public function getNotificationsForAdmin(array $filters = [], int $page = 1, int $perPage = 15): array
    {
        $db = $this->getConnection();
        $offset = max(0, ($page - 1) * $perPage);

        $whereClauses = ["1=1"];
        $params = [];

        // Type filter
        if (!empty($filters['type']) && $filters['type'] !== 'all') {
            $type = strtolower(trim((string) $filters['type']));
            if (in_array($type, ['order', 'payment', 'delivery', 'promotion', 'stock', 'system'], true)) {
                $whereClauses[] = "n.type = :type";
                $params['type'] = $type;
            }
        }

        // Status filter (all, unread, read)
        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            if ($filters['status'] === 'unread') {
                $whereClauses[] = "n.is_read = 0";
            } elseif ($filters['status'] === 'read') {
                $whereClauses[] = "n.is_read = 1";
            }
        }

        // Search query
        if (!empty($filters['search'])) {
            $q = trim((string) $filters['search']);
            $whereClauses[] = "(n.title LIKE :q_title OR n.message LIKE :q_msg OR u.name LIKE :q_name OR u.email LIKE :q_email)";
            $params['q_title'] = '%' . $q . '%';
            $params['q_msg'] = '%' . $q . '%';
            $params['q_name'] = '%' . $q . '%';
            $params['q_email'] = '%' . $q . '%';
        }

        $whereSql = implode(' AND ', $whereClauses);

        // Count total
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
     * Get aggregate statistics for Admin Notifications Dashboard.
     *
     * @return array
     */
    public function getStatsForAdmin(): array
    {
        $db = $this->getConnection();
        $sql = "
            SELECT 
                COUNT(*) AS total_count,
                COALESCE(SUM(CASE WHEN is_read = 0 THEN 1 ELSE 0 END), 0) AS unread_count,
                COALESCE(SUM(CASE WHEN type IN ('order', 'payment', 'delivery') THEN 1 ELSE 0 END), 0) AS order_alerts,
                COALESCE(SUM(CASE WHEN type IN ('system', 'stock', 'promotion') THEN 1 ELSE 0 END), 0) AS system_alerts,
                COALESCE(SUM(CASE WHEN DATE(created_at) = CURDATE() THEN 1 ELSE 0 END), 0) AS today_count
            FROM `{$this->table}`
        ";
        $stmt = $db->query($sql);
        $row = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

        return [
            'total' => (int) ($row['total_count'] ?? 0),
            'unread' => (int) ($row['unread_count'] ?? 0),
            'order_alerts' => (int) ($row['order_alerts'] ?? 0),
            'system_alerts' => (int) ($row['system_alerts'] ?? 0),
            'today' => (int) ($row['today_count'] ?? 0),
        ];
    }

    /**
     * Mark a notification as read by admin.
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
     * Mark all notifications as read by admin.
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
     * Delete a notification by admin.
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
        $allowed = ['order', 'payment', 'delivery', 'promotion', 'stock', 'system'];
        $validType = in_array($type, $allowed, true) ? $type : 'system';

        if ($userId !== null && $userId > 0) {
            $this->createNotification($userId, $validType, $title, $message, $link);
            return 1;
        }

        // Broadcast to all users
        $userStmt = $db->query("SELECT id FROM `users`");
        $userIds = $userStmt->fetchAll(PDO::FETCH_COLUMN);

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
