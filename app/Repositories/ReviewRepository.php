<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Review;
use PDO;

class ReviewRepository extends BaseRepository
{
    protected string $table = 'reviews';
    protected ?string $modelClass = Review::class;

    /**
     * Get approved reviews for homepage social proof.
     */
    public function getApprovedReviews(int $limit = 6): array
    {
        $sql = "SELECT r.*, p.name AS product_name, p.slug AS product_slug, p.thumbnail AS product_thumbnail
                FROM `{$this->table}` r
                JOIN `products` p ON r.product_id = p.id
                WHERE r.status = 'approved'
                ORDER BY r.rating DESC, r.id DESC
                LIMIT :limit";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => new Review($row), $rows);
    }
    /**
     * Get approved reviews for a specific product.
     */
    public function getReviewsForProduct(int $productId, int $limit = 50, int $offset = 0): array
    {
        $sql = "SELECT r.*
                FROM `{$this->table}` r
                WHERE r.product_id = :pid AND r.status = 'approved'
                ORDER BY r.id DESC
                LIMIT :limit OFFSET :offset";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->bindValue(':pid', $productId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => new Review($row), $rows);
    }

    /**
     * Calculate comprehensive rating breakdown (5-star down to 1-star, average, total, recommendation %).
     */
    public function getRatingBreakdown(int $productId): array
    {
        $sql = "SELECT 
                    COUNT(*) AS total_reviews,
                    COALESCE(AVG(rating), 0) AS average_rating,
                    SUM(CASE WHEN rating = 5 THEN 1 ELSE 0 END) AS star_5,
                    SUM(CASE WHEN rating = 4 THEN 1 ELSE 0 END) AS star_4,
                    SUM(CASE WHEN rating = 3 THEN 1 ELSE 0 END) AS star_3,
                    SUM(CASE WHEN rating = 2 THEN 1 ELSE 0 END) AS star_2,
                    SUM(CASE WHEN rating = 1 THEN 1 ELSE 0 END) AS star_1
                FROM `{$this->table}`
                WHERE product_id = :pid AND status = 'approved'";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['pid' => $productId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

        $total = (int) ($row['total_reviews'] ?? 0);
        $avg = round((float) ($row['average_rating'] ?? 0), 1);

        $stars = [
            5 => (int) ($row['star_5'] ?? 0),
            4 => (int) ($row['star_4'] ?? 0),
            3 => (int) ($row['star_3'] ?? 0),
            2 => (int) ($row['star_2'] ?? 0),
            1 => (int) ($row['star_1'] ?? 0),
        ];

        $breakdown = [];
        $recommendCount = $stars[5] + $stars[4];
        $recommendPct = $total > 0 ? (int) round(($recommendCount / $total) * 100) : 100;

        foreach ($stars as $star => $count) {
            $pct = $total > 0 ? (int) round(($count / $total) * 100) : 0;
            $breakdown[$star] = [
                'count' => $count,
                'percentage' => $pct,
            ];
        }

        return [
            'total_reviews' => $total,
            'average_rating' => $avg,
            'recommend_percent' => $recommendPct,
            'breakdown' => $breakdown,
        ];
    }

    /**
     * Submit a customer review and update product aggregated metrics.
     */
    public function submitReview(array $data): int
    {
        $sql = "INSERT INTO `{$this->table}` 
                (`product_id`, `user_id`, `customer_name`, `rating`, `title`, `comment`, `is_verified_purchase`, `status`)
                VALUES (:pid, :uid, :name, :rating, :title, :comment, :verified, :status)";

        $status = $data['status'] ?? 'approved'; // Auto-approve for demo / verified workflows

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute([
            'pid' => (int) $data['product_id'],
            'uid' => !empty($data['user_id']) ? (int) $data['user_id'] : null,
            'name' => trim((string) $data['customer_name']),
            'rating' => max(1, min(5, (int) $data['rating'])),
            'title' => !empty($data['title']) ? trim((string) $data['title']) : null,
            'comment' => trim((string) $data['comment']),
            'verified' => !empty($data['is_verified_purchase']) ? 1 : 0,
            'status' => $status,
        ]);

        $reviewId = (int) $this->getConnection()->lastInsertId();

        if ($status === 'approved') {
            $this->recalculateProductRating((int) $data['product_id']);
        }

        return $reviewId;
    }

    /**
     * Recalculate average rating and reviews_count on the products table.
     */
    public function recalculateProductRating(int $productId): void
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("
            SELECT COUNT(*) as cnt, COALESCE(ROUND(AVG(rating), 2), 0.00) as avg_rating
            FROM `{$this->table}`
            WHERE product_id = :pid AND status = 'approved'
        ");
        $stmt->execute(['pid' => $productId]);
        $res = $stmt->fetch(PDO::FETCH_ASSOC);

        $cnt = (int) ($res['cnt'] ?? 0);
        $avg = (float) ($res['avg_rating'] ?? 0);

        $upStmt = $db->prepare("
            UPDATE `products`
            SET rating = :avg, reviews_count = :cnt
            WHERE id = :pid
        ");
        $upStmt->execute(['avg' => $avg, 'cnt' => $cnt, 'pid' => $productId]);
    }

    /**
     * Check if a customer is eligible to review a product.
     * PRD Section 72 & Worklog Page 19: Only customers who have purchased
     * the delivered product can submit a review.
     *
     * @param int $userId
     * @param int $productId
     * @return bool
     */
    public function isCustomerEligible(int $userId, int $productId): bool
    {
        if ($userId <= 0 || $productId <= 0) {
            return false;
        }

        $db = $this->getConnection();
        $stmt = $db->prepare("
            SELECT COUNT(*) FROM `orders` o
            JOIN `order_items` oi ON o.id = oi.order_id
            WHERE o.user_id = :uid
              AND oi.product_id = :pid
              AND o.order_status = 'delivered'
        ");
        $stmt->execute(['uid' => $userId, 'pid' => $productId]);
        return ((int) $stmt->fetchColumn()) > 0;
    }

    /**
     * Check if a user has already reviewed a product.
     *
     * @param int $userId
     * @param int $productId
     * @return bool
     */
    public function hasUserReviewed(int $userId, int $productId): bool
    {
        if ($userId <= 0 || $productId <= 0) {
            return false;
        }

        $db = $this->getConnection();
        $stmt = $db->prepare("
            SELECT COUNT(*) FROM `{$this->table}`
            WHERE `user_id` = :uid AND `product_id` = :pid
        ");
        $stmt->execute(['uid' => $userId, 'pid' => $productId]);
        return ((int) $stmt->fetchColumn()) > 0;
    }

    /**
     * Get all reviews submitted by a specific customer.
     *
     * @param int $userId
     * @return array<Review>
     */
    public function getByUserId(int $userId): array
    {
        $sql = "SELECT r.*, p.name AS product_name, p.slug AS product_slug, p.thumbnail AS product_thumbnail
                FROM `{$this->table}` r
                JOIN `products` p ON r.product_id = p.id
                WHERE r.user_id = :uid
                ORDER BY r.id DESC";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['uid' => $userId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => new Review($row), $rows);
    }

    /**
     * Get products from delivered orders that the customer has not yet reviewed.
     *
     * @param int $userId
     * @return array<array<string, mixed>>
     */
    public function getEligiblePendingProducts(int $userId): array
    {
        if ($userId <= 0) {
            return [];
        }

        $sql = "SELECT DISTINCT p.id, p.name, p.slug, p.thumbnail, p.price, o.order_number, o.created_at as ordered_at
                FROM `orders` o
                JOIN `order_items` oi ON o.id = oi.order_id
                JOIN `products` p ON oi.product_id = p.id
                WHERE o.user_id = :uid
                  AND o.order_status = 'delivered'
                  AND p.id NOT IN (
                      SELECT product_id FROM `{$this->table}` WHERE user_id = :uid2
                  )
                ORDER BY o.id DESC";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['uid' => $userId, 'uid2' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Delete a review for a user and recalculate rating.
     *
     * @param int $id
     * @param int $userId
     * @return bool
     */
    public function deleteForUser(int $id, int $userId): bool
    {
        $db = $this->getConnection();

        $stmt = $db->prepare("SELECT product_id, status FROM `{$this->table}` WHERE `id` = :id AND `user_id` = :uid LIMIT 1");
        $stmt->execute(['id' => $id, 'uid' => $userId]);
        $review = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$review) {
            return false;
        }

        $delStmt = $db->prepare("DELETE FROM `{$this->table}` WHERE `id` = :id AND `user_id` = :uid");
        $deleted = $delStmt->execute(['id' => $id, 'uid' => $userId]);

        if ($deleted && $review['status'] === 'approved') {
            $this->recalculateProductRating((int) $review['product_id']);
        }

        return $deleted;
    }

    /**
     * Update review moderation status.
     *
     * @param int $id
     * @param string $status ('approved', 'pending', 'rejected')
     * @return bool
     */
    public function updateStatus(int $id, string $status): bool
    {
        $db = $this->getConnection();
        $allowed = ['pending', 'approved', 'rejected'];
        if (!in_array($status, $allowed, true)) {
            return false;
        }

        $stmt = $db->prepare("SELECT product_id FROM `{$this->table}` WHERE `id` = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $productId = $stmt->fetchColumn();

        if ($productId === false) {
            return false;
        }

        $upStmt = $db->prepare("UPDATE `{$this->table}` SET `status` = :status, `updated_at` = NOW() WHERE `id` = :id");
        $success = $upStmt->execute(['status' => $status, 'id' => $id]);

        if ($success) {
            $this->recalculateProductRating((int) $productId);
        }

        return $success;
    }
}
