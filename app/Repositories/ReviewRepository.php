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
        $sql = "UPDATE `products` p
                JOIN (
                    SELECT product_id, COUNT(*) as cnt, ROUND(AVG(rating), 2) as avg_rating
                    FROM `{$this->table}`
                    WHERE product_id = :pid1 AND status = 'approved'
                    GROUP BY product_id
                ) r ON p.id = r.product_id
                SET p.rating = r.avg_rating, p.reviews_count = r.cnt
                WHERE p.id = :pid2";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute([
            'pid1' => $productId,
            'pid2' => $productId,
        ]);
    }
}
