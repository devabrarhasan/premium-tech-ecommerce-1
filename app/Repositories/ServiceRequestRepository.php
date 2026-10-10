<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\ServiceRequest;
use PDO;

class ServiceRequestRepository extends BaseRepository
{
    protected string $table = 'service_requests';
    protected ?string $modelClass = ServiceRequest::class;

    /**
     * Get all service requests for a user with product and order details.
     */
    public function getByUserId(int $userId): array
    {
        $db = $this->getConnection();
        $sql = "SELECT sr.*, 
                       o.order_number, 
                       p.name AS product_name, 
                       p.slug AS product_slug, 
                       p.thumbnail AS product_thumbnail,
                       p.warranty AS product_warranty
                FROM `service_requests` sr
                JOIN `orders` o ON sr.order_id = o.id
                JOIN `products` p ON sr.product_id = p.id
                WHERE sr.user_id = ?
                ORDER BY sr.id DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Create a service request.
     */
    public function createServiceRequest(array $data): string
    {
        $db = $this->getConnection();
        $requestNumber = 'SR-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));

        $stmt = $db->prepare("INSERT INTO `service_requests` 
            (`request_number`, `user_id`, `order_id`, `product_id`, `issue_type`, `description`, `attachment_url`, `contact_phone`, `status`)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'submitted')");

        $stmt->execute([
            $requestNumber,
            $data['user_id'],
            $data['order_id'],
            $data['product_id'],
            $data['issue_type'] ?? 'hardware_defect',
            $data['description'],
            $data['attachment_url'] ?? null,
            $data['contact_phone'],
        ]);

        return $requestNumber;
    }

    /**
     * Retrieve all delivered products with warranty details for a customer.
     */
    public function getWarrantyProductsForUser(int $userId): array
    {
        $db = $this->getConnection();
        $sql = "SELECT oi.id AS order_item_id,
                       oi.product_id,
                       oi.product_name,
                       oi.sku,
                       oi.price,
                       oi.quantity,
                       oi.thumbnail,
                       o.id AS order_id,
                       o.order_number,
                       o.placed_at,
                       o.created_at AS order_created_at,
                       p.slug AS product_slug,
                       p.warranty AS product_warranty
                FROM `order_items` oi
                JOIN `orders` o ON oi.order_id = o.id
                LEFT JOIN `products` p ON oi.product_id = p.id
                WHERE o.user_id = ? AND o.order_status = 'delivered'
                ORDER BY o.placed_at DESC";

        $stmt = $db->prepare($sql);
        $stmt->execute([$userId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $results = [];
        $now = time();

        foreach ($rows as $row) {
            $purchaseDate = $row['placed_at'] ?? $row['order_created_at'] ?? date('Y-m-d H:i:s');
            $purchaseTimestamp = strtotime($purchaseDate);

            // Parse warranty duration, default to 1 year if not specified or specified as text
            $warrantyText = !empty($row['product_warranty']) ? trim($row['product_warranty']) : '1 Year Brand Warranty';
            $durationYears = 1;
            if (preg_match('/(\d+)\s*(?:year|yr)/i', $warrantyText, $m)) {
                $durationYears = (int) $m[1];
            } elseif (preg_match('/(\d+)\s*(?:month|mo)/i', $warrantyText, $m)) {
                $durationYears = ((int) $m[1]) / 12;
            }

            $expiryTimestamp = strtotime("+{$durationYears} years", $purchaseTimestamp);
            $isExpired = $now > $expiryTimestamp;

            $results[] = [
                'order_item_id' => (int) $row['order_item_id'],
                'product_id' => (int) $row['product_id'],
                'product_name' => $row['product_name'],
                'product_slug' => $row['product_slug'] ?? '',
                'thumbnail' => $row['thumbnail'] ?? '',
                'order_id' => (int) $row['order_id'],
                'order_number' => $row['order_number'],
                'purchase_date' => date('d M Y', $purchaseTimestamp),
                'warranty_duration' => $warrantyText,
                'warranty_ends' => date('d M Y', $expiryTimestamp),
                'is_expired' => $isExpired,
                'status_label' => $isExpired ? 'Expired' : 'Active',
            ];
        }

        return $results;
    }
}
