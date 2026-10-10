<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Product;
use App\Models\RecentlyViewed;
use PDO;

class RecentlyViewedRepository extends BaseRepository
{
    protected string $table = 'recently_viewed';
    protected ?string $modelClass = RecentlyViewed::class;

    /**
     * Record a product view for a logged-in customer.
     * Inserts new view or updates viewed_at timestamp if already viewed.
     */
    public function recordView(int $userId, int $productId): bool
    {
        if ($userId <= 0 || $productId <= 0) {
            return false;
        }

        $db = $this->getConnection();

        // Check if product exists and is published
        $checkStmt = $db->prepare("SELECT id FROM `products` WHERE `id` = :pid AND `status` = 'published' LIMIT 1");
        $checkStmt->execute(['pid' => $productId]);
        if (!$checkStmt->fetchColumn()) {
            return false;
        }

        $sql = "INSERT INTO `{$this->table}` (`user_id`, `product_id`, `viewed_at`)
                VALUES (:uid, :pid, NOW())
                ON DUPLICATE KEY UPDATE `viewed_at` = NOW()";

        $stmt = $db->prepare($sql);
        $success = $stmt->execute([
            'uid' => $userId,
            'pid' => $productId,
        ]);

        if ($success) {
            $this->pruneExcessViews($userId, 20);
        }

        return $success;
    }

    /**
     * Fetch recent products viewed by a customer with joined metadata.
     *
     * @param int $userId Customer ID
     * @param int $limit Maximum products to return (defaults to 8 as per PRD Section 54)
     * @param int|null $excludeProductId Product ID to exclude (e.g. current product page)
     * @return array<\App\Models\Product>
     */
    public function getRecentProductsForUser(int $userId, int $limit = 8, ?int $excludeProductId = null): array
    {
        if ($userId <= 0) {
            return [];
        }

        $limit = max(1, min(20, $limit));
        $params = ['uid' => $userId];

        $excludeSql = "";
        if ($excludeProductId !== null && $excludeProductId > 0) {
            $excludeSql = " AND p.id != :exclude_pid";
            $params['exclude_pid'] = $excludeProductId;
        }

        $sql = "SELECT p.*, 
                       c.name AS category_name, c.slug AS category_slug, 
                       b.name AS brand_name, b.slug AS brand_slug,
                       rv.viewed_at
                FROM `{$this->table}` rv
                JOIN `products` p ON rv.product_id = p.id
                LEFT JOIN `categories` c ON p.category_id = c.id
                LEFT JOIN `brands` b ON p.brand_id = b.id
                WHERE rv.user_id = :uid 
                  AND p.status = 'published'
                  AND rv.viewed_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
                  {$excludeSql}
                ORDER BY rv.viewed_at DESC
                LIMIT {$limit}";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => new Product($row), $rows);
    }

    /**
     * Fetch raw IDs of recently viewed products (last 24 hours).
     */
    public function getRecentProductIdsForUser(int $userId, int $limit = 8): array
    {
        if ($userId <= 0) {
            return [];
        }

        $limit = max(1, min(20, $limit));
        $sql = "SELECT rv.product_id 
                FROM `{$this->table}` rv
                JOIN `products` p ON rv.product_id = p.id
                WHERE rv.user_id = :uid 
                  AND p.status = 'published'
                  AND rv.viewed_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
                ORDER BY rv.viewed_at DESC
                LIMIT {$limit}";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['uid' => $userId]);

        return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
    }

    /**
     * Clear all recently viewed history for a customer.
     */
    public function clearForUser(int $userId): bool
    {
        if ($userId <= 0) {
            return true;
        }

        $stmt = $this->getConnection()->prepare("DELETE FROM `{$this->table}` WHERE `user_id` = :uid");
        return $stmt->execute(['uid' => $userId]);
    }

    /**
     * Remove a single product from customer's viewed history.
     */
    public function removeProductForUser(int $userId, int $productId): bool
    {
        if ($userId <= 0 || $productId <= 0) {
            return false;
        }

        $stmt = $this->getConnection()->prepare("DELETE FROM `{$this->table}` WHERE `user_id` = :uid AND `product_id` = :pid");
        return $stmt->execute([
            'uid' => $userId,
            'pid' => $productId,
        ]);
    }

    /**
     * Sync guest viewed products (from localStorage or request) into customer's database history.
     *
     * @param int $userId Customer ID
     * @param array<int|string> $productIds List of product IDs
     */
    public function syncFromGuest(int $userId, array $productIds): void
    {
        if ($userId <= 0 || empty($productIds)) {
            return;
        }

        // Reverse so earlier items get older timestamps and latest items stay at top
        $reversed = array_reverse(array_unique(array_filter(array_map('intval', $productIds))));
        foreach ($reversed as $pid) {
            if ($pid > 0) {
                $this->recordView($userId, $pid);
            }
        }
    }

    /**
     * Keep user's viewed history trimmed to a maximum count.
     */
    private function pruneExcessViews(int $userId, int $keepLimit = 20): void
    {
        $db = $this->getConnection();
        $countStmt = $db->prepare("SELECT COUNT(*) FROM `{$this->table}` WHERE `user_id` = :uid");
        $countStmt->execute(['uid' => $userId]);
        $total = (int) $countStmt->fetchColumn();

        if ($total > $keepLimit) {
            $excess = $total - $keepLimit;
            $pruneStmt = $db->prepare("
                DELETE FROM `{$this->table}` 
                WHERE `user_id` = :uid 
                ORDER BY `viewed_at` ASC 
                LIMIT {$excess}
            ");
            $pruneStmt->execute(['uid' => $userId]);
        }
    }
}
