<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\SupportTicket;
use PDO;

class SupportTicketRepository extends BaseRepository
{
    protected string $table = 'support_tickets';
    protected ?string $modelClass = SupportTicket::class;

    /**
     * Get tickets by User ID.
     */
    public function getByUserId(int $userId): array
    {
        $db = $this->getConnection();
        $sql = "SELECT t.*, 
                       o.order_number,
                       (SELECT COUNT(*) FROM `support_messages` m WHERE m.ticket_id = t.id) AS message_count,
                       (SELECT m.created_at FROM `support_messages` m WHERE m.ticket_id = t.id ORDER BY m.id DESC LIMIT 1) AS last_activity
                FROM `support_tickets` t
                LEFT JOIN `orders` o ON t.order_id = o.id
                WHERE t.user_id = ?
                ORDER BY t.id DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Find single ticket with ownership verification.
     */
    public function findByIdAndUser(int $id, int $userId): ?array
    {
        $db = $this->getConnection();
        $sql = "SELECT t.*, o.order_number
                FROM `support_tickets` t
                LEFT JOIN `orders` o ON t.order_id = o.id
                WHERE t.id = ? AND t.user_id = ?
                LIMIT 1";
        $stmt = $db->prepare($sql);
        $stmt->execute([$id, $userId]);
        $ticket = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$ticket) {
            return null;
        }

        // Fetch messages
        $msgStmt = $db->prepare("SELECT m.*, u.name AS user_name, u.avatar AS user_avatar
                                 FROM `support_messages` m
                                 LEFT JOIN `users` u ON m.user_id = u.id
                                 WHERE m.ticket_id = ?
                                 ORDER BY m.id ASC");
        $msgStmt->execute([$id]);
        $ticket['messages'] = $msgStmt->fetchAll(PDO::FETCH_ASSOC);

        return $ticket;
    }

    /**
     * Create a ticket with its initial message.
     */
    public function createTicket(array $data): int
    {
        $db = $this->getConnection();
        $ticketNumber = 'TKT-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));

        $stmt = $db->prepare("INSERT INTO `support_tickets` 
            (`ticket_number`, `user_id`, `order_id`, `subject`, `category`, `priority`, `status`)
            VALUES (?, ?, ?, ?, ?, ?, 'open')");

        $stmt->execute([
            $ticketNumber,
            $data['user_id'],
            $data['order_id'] ?? null,
            $data['subject'],
            $data['category'] ?? 'other',
            $data['priority'] ?? 'medium',
        ]);

        $ticketId = (int) $db->lastInsertId();

        // Insert initial message
        if (!empty($data['description'])) {
            $msgStmt = $db->prepare("INSERT INTO `support_messages` 
                (`ticket_id`, `user_id`, `is_admin`, `message`, `attachment_url`)
                VALUES (?, ?, 0, ?, ?)");
            $msgStmt->execute([
                $ticketId,
                $data['user_id'],
                $data['description'],
                $data['attachment_url'] ?? null,
            ]);
        }

        return $ticketId;
    }

    /**
     * Add reply message to ticket.
     */
    public function addReply(int $ticketId, int $userId, string $message, ?string $attachmentUrl = null, bool $isAdmin = false): bool
    {
        $db = $this->getConnection();

        $stmt = $db->prepare("INSERT INTO `support_messages` 
            (`ticket_id`, `user_id`, `is_admin`, `message`, `attachment_url`)
            VALUES (?, ?, ?, ?, ?)");
        $res = $stmt->execute([
            $ticketId,
            $userId,
            $isAdmin ? 1 : 0,
            $message,
            $attachmentUrl,
        ]);

        if ($res) {
            // Update ticket status
            $newStatus = $isAdmin ? 'waiting_for_customer' : 'in_progress';
            $upStmt = $db->prepare("UPDATE `support_tickets` SET `status` = ?, `updated_at` = CURRENT_TIMESTAMP WHERE `id` = ?");
            $upStmt->execute([$newStatus, $ticketId]);
        }

        return $res;
    }
}
