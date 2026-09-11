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
}
