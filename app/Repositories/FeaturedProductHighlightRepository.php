<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\FeaturedProductHighlight;
use PDO;

class FeaturedProductHighlightRepository extends BaseRepository
{
    protected string $table = 'featured_product_highlights';
    protected ?string $modelClass = FeaturedProductHighlight::class;

    /**
     * Find highlight record by product ID.
     */
    public function findByProductId(int $productId): ?FeaturedProductHighlight
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("SELECT * FROM `{$this->table}` WHERE product_id = :product_id LIMIT 1");
        $stmt->bindValue(':product_id', $productId, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? new FeaturedProductHighlight($row) : null;
    }

    /**
     * Upsert highlights for a product.
     */
    public function upsert(int $productId, array $data): bool
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("INSERT INTO `{$this->table}` (
            product_id, tagline, custom_image,
            feature1_title, feature1_subtitle, feature1_icon,
            feature2_title, feature2_subtitle, feature2_icon,
            feature3_title, feature3_subtitle, feature3_icon
        ) VALUES (
            :product_id, :tagline, :custom_image,
            :f1_title, :f1_subtitle, :f1_icon,
            :f2_title, :f2_subtitle, :f2_icon,
            :f3_title, :f3_subtitle, :f3_icon
        ) ON DUPLICATE KEY UPDATE
            tagline = VALUES(tagline),
            custom_image = VALUES(custom_image),
            feature1_title = VALUES(feature1_title),
            feature1_subtitle = VALUES(feature1_subtitle),
            feature1_icon = VALUES(feature1_icon),
            feature2_title = VALUES(feature2_title),
            feature2_subtitle = VALUES(feature2_subtitle),
            feature2_icon = VALUES(feature2_icon),
            feature3_title = VALUES(feature3_title),
            feature3_subtitle = VALUES(feature3_subtitle),
            feature3_icon = VALUES(feature3_icon),
            updated_at = CURRENT_TIMESTAMP");

        return $stmt->execute([
            ':product_id'   => $productId,
            ':tagline'       => $data['tagline'] ?? null,
            ':custom_image'  => $data['custom_image'] ?? null,
            ':f1_title'      => $data['feature1_title'] ?? null,
            ':f1_subtitle'   => $data['feature1_subtitle'] ?? null,
            ':f1_icon'       => $data['feature1_icon'] ?? null,
            ':f2_title'      => $data['feature2_title'] ?? null,
            ':f2_subtitle'   => $data['feature2_subtitle'] ?? null,
            ':f2_icon'       => $data['feature2_icon'] ?? null,
            ':f3_title'      => $data['feature3_title'] ?? null,
            ':f3_subtitle'   => $data['feature3_subtitle'] ?? null,
            ':f3_icon'       => $data['feature3_icon'] ?? null,
        ]);
    }

    /**
     * Get all featured products with their highlights and verified approved reviews.
     * Used both by the Admin Featured Products list and the Storefront showcase.
     *
     * @param bool $publishedOnly If true, only returns status = 'published'
     * @return array
     */
    public function getFeaturedProductsWithDetails(bool $publishedOnly = false): array
    {
        $db = $this->getConnection();
        $statusClause = $publishedOnly ? "AND p.status = 'published'" : "AND p.status != 'archived'";

        $sql = "SELECT p.id, p.name, p.slug, p.price, p.sale_price, p.thumbnail, p.status, p.is_featured,
                       p.short_description,
                       c.name AS category_name, c.slug AS category_slug, 
                       b.name AS brand_name, b.slug AS brand_slug,
                       fph.id AS highlight_id, fph.tagline, fph.custom_image,
                       fph.feature1_title, fph.feature1_subtitle, fph.feature1_icon,
                       fph.feature2_title, fph.feature2_subtitle, fph.feature2_icon,
                       fph.feature3_title, fph.feature3_subtitle, fph.feature3_icon,
                       COALESCE(rev.approved_count, 0) AS real_review_count,
                       COALESCE(rev.avg_rating, 0.0) AS real_rating
                FROM `products` p
                LEFT JOIN `categories` c ON p.category_id = c.id
                LEFT JOIN `brands` b ON p.brand_id = b.id
                LEFT JOIN `{$this->table}` fph ON p.id = fph.product_id
                LEFT JOIN (
                    SELECT product_id, COUNT(*) AS approved_count, ROUND(AVG(rating), 1) AS avg_rating
                    FROM `reviews`
                    WHERE `status` = 'approved'
                    GROUP BY product_id
                ) rev ON p.id = rev.product_id
                WHERE p.is_featured = 1 {$statusClause}
                ORDER BY p.updated_at DESC, p.id DESC
                LIMIT 3";

        $stmt = $db->query($sql);
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

        foreach ($products as &$prod) {
            $prod['gallery_images'] = $this->getProductImages((int) $prod['id']);
        }
        unset($prod);

        return $products;
    }

    /**
     * Fetch gallery images for featured products (if any).
     */
    public function getProductImages(int $productId): array
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("SELECT image_path AS image_url, sort_order FROM `product_images` WHERE product_id = :pid ORDER BY sort_order ASC, id ASC");
        $stmt->bindValue(':pid', $productId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    /**
     * Get featured products wrapped in Product models.
     *
     * @param bool $publishedOnly
     * @return \App\Models\Product[]
     */
    public function getFeaturedProductsAsModels(bool $publishedOnly = true): array
    {
        $raw = $this->getFeaturedProductsWithDetails($publishedOnly);
        return array_map(fn($row) => new \App\Models\Product($row), $raw);
    }
}
