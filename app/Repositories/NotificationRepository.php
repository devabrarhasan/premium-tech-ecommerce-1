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
}
