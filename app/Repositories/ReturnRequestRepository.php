<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\ReturnRequest;
use PDO;

class ReturnRequestRepository extends BaseRepository
{
    protected string $table = 'return_requests';
    protected ?string $modelClass = ReturnRequest::class;

    /**
     * Get return requests for a user with product and order details.
     */
    public function getByUserId(int $userId): array
    {
        $db = $this->getConnection();
        $sql = "SELECT r.*, 
                       o.order_number, 
                       p.name AS product_name, 
                       p.slug AS product_slug, 
                       p.thumbnail AS product_thumbnail,
                       oi.price AS item_price
                FROM `return_requests` r
                JOIN `orders` o ON r.order_id = o.id
                LEFT JOIN `products` p ON r.product_id = p.id
                LEFT JOIN `order_items` oi ON r.order_item_id = oi.id
                WHERE r.user_id = ?
                ORDER BY r.id DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Find return request by ID and User ID (ownership check).
     */
    public function findByIdAndUser(int $id, int $userId): ?array
    {
        $db = $this->getConnection();
        $sql = "SELECT r.*, 
                       o.order_number, 
                       p.name AS product_name, 
                       p.slug AS product_slug, 
                       p.thumbnail AS product_thumbnail,
                       oi.price AS item_price
                FROM `return_requests` r
                JOIN `orders` o ON r.order_id = o.id
                LEFT JOIN `products` p ON r.product_id = p.id
                LEFT JOIN `order_items` oi ON r.order_item_id = oi.id
                WHERE r.id = ? AND r.user_id = ?
                LIMIT 1";
        $stmt = $db->prepare($sql);
        $stmt->execute([$id, $userId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Get the latest return/refund appeal for an order.
     */
    public function getByOrderId(int $orderId): ?array
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("SELECT * FROM `return_requests` WHERE `order_id` = ? ORDER BY id DESC LIMIT 1");
        $stmt->execute([$orderId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Create a new return request or refund appeal.
     */
    public function createReturnRequest(array $data): string
    {
        $db = $this->getConnection();
        $returnNumber = 'RET-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));

        $stmt = $db->prepare("INSERT INTO `return_requests` 
            (`return_number`, `user_id`, `order_id`, `order_item_id`, `product_id`, `reason`, `quantity`, `description`, `image_url`, `status`, `refund_method`, `refund_account_details`, `refund_amount`, `created_at`, `updated_at`)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'requested', ?, ?, ?, NOW(), NOW())");

        $stmt->execute([
            $returnNumber,
            $data['user_id'],
            $data['order_id'],
            $data['order_item_id'] ?? null,
            $data['product_id'] ?? null,
            $data['reason'] ?? 'other',
            $data['quantity'] ?? 1,
            $data['description'] ?? '',
            $data['image_url'] ?? null,
            $data['refund_method'] ?? null,
            $data['refund_account_details'] ?? null,
            $data['refund_amount'] ?? 0.00,
        ]);

        return $returnNumber;
    }

    /**
     * Submit or update a customer refund appeal for a returned order.
     */
    public function submitRefundAppeal(array $data): string
    {
        $db = $this->getConnection();
        $orderId = (int) $data['order_id'];
        $existing = $this->getByOrderId($orderId);

        if ($existing) {
            $stmt = $db->prepare("
                UPDATE `return_requests`
                SET `refund_method` = :method,
                    `refund_account_details` = :details,
                    `reason` = :reason,
                    `description` = :desc,
                    `refund_amount` = :amount,
                    `status` = 'requested',
                    `updated_at` = NOW()
                WHERE `id` = :id
            ");
            $stmt->execute([
                'method' => $data['refund_method'] ?? 'bkash',
                'details' => $data['refund_account_details'] ?? '',
                'reason' => $data['reason'] ?? 'Customer refund appeal',
                'desc' => $data['description'] ?? '',
                'amount' => $data['refund_amount'] ?? 0.00,
                'id' => (int) $existing['id'],
            ]);
            return (string) $existing['return_number'];
        }

        return $this->createReturnRequest($data);
    }

    /**
     * Check if an order item has already been submitted for return.
     */
    public function hasExistingReturn(int $userId, int $orderId, ?int $orderItemId = null): bool
    {
        $db = $this->getConnection();
        if ($orderItemId) {
            $stmt = $db->prepare("SELECT COUNT(*) FROM `return_requests` WHERE `user_id` = ? AND `order_id` = ? AND `order_item_id` = ? AND `status` NOT IN ('rejected')");
            $stmt->execute([$userId, $orderId, $orderItemId]);
        } else {
            $stmt = $db->prepare("SELECT COUNT(*) FROM `return_requests` WHERE `user_id` = ? AND `order_id` = ? AND `status` NOT IN ('rejected')");
            $stmt->execute([$userId, $orderId]);
        }
        return ((int) $stmt->fetchColumn()) > 0;
    }
}
