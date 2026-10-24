<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Category;
use PDO;

class CategoryRepository extends BaseRepository
{
    protected string $table = 'categories';
    protected ?string $modelClass = Category::class;

    /**
     * Get all categories with product counts.
     */
    public function getAllWithParents(array $filters = []): array
    {
        $sql = "SELECT c.*,
                (SELECT COUNT(*) FROM `products` pr WHERE pr.category_id = c.id AND pr.status != 'archived') AS product_count,
                0 AS subcategory_count
                FROM `{$this->table}` c
                WHERE 1=1";
        $params = [];

        if (!empty($filters['search'])) {
            $sql .= " AND (c.name LIKE :search_name OR c.slug LIKE :search_slug OR c.description LIKE :search_desc)";
            $term = '%' . $filters['search'] . '%';
            $params['search_name'] = $term;
            $params['search_slug'] = $term;
            $params['search_desc'] = $term;
        }

        if (!empty($filters['status']) && in_array($filters['status'], ['active', 'inactive'], true)) {
            $sql .= " AND c.status = :status";
            $params['status'] = $filters['status'];
        }

        if (isset($filters['is_featured']) && $filters['is_featured'] !== null && $filters['is_featured'] !== '') {
            $sql .= " AND c.is_featured = :is_featured";
            $params['is_featured'] = (int) $filters['is_featured'];
        }

        $sql .= " ORDER BY c.sort_order ASC, c.id ASC";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => new Category($row), $rows);
    }

    /**
     * Get list of categories (all are main categories).
     */
    public function getParents(?int $excludeId = null): array
    {
        $sql = "SELECT * FROM `{$this->table}` WHERE 1=1";
        $params = [];

        if ($excludeId !== null) {
            $sql .= " AND `id` != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }

        $sql .= " ORDER BY `sort_order` ASC, `id` ASC";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => new Category($row), $rows);
    }

    /**
     * Get child categories (empty in flat category system).
     */
    public function getChildren(int $parentId): array
    {
        return [];
    }

    /**
     * Find category by slug.
     */
    public function findBySlug(string $slug): ?Category
    {
        return $this->findBy('slug', $slug);
    }

    /**
     * Check if slug exists, excluding specific ID.
     */
    public function slugExists(string $slug, ?int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(*) FROM `{$this->table}` WHERE `slug` = :slug";
        $params = ['slug' => $slug];

        if ($excludeId !== null) {
            $sql .= " AND `id` != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Toggle status between active and inactive.
     */
    public function toggleStatus(int $id): bool
    {
        $stmt = $this->getConnection()->prepare(
            "UPDATE `{$this->table}` SET `status` = IF(`status` = 'active', 'inactive', 'active') WHERE `id` = :id"
        );
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Count products assigned to this category.
     */
    public function countProducts(int $categoryId): int
    {
        $stmt = $this->getConnection()->prepare(
            "SELECT COUNT(*) FROM `products` WHERE `category_id` = :id AND `status` != 'archived'"
        );
        $stmt->execute(['id' => $categoryId]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Count subcategories assigned to this category.
     */
    public function countChildren(int $categoryId): int
    {
        return 0;
    }

    /**
     * Get featured categories with active product count for storefront display.
     */
    public function getFeatured(int $limit = 12): array
    {
        // Strictly fetch categories explicitly enabled by admin (is_featured = 1)
        $sql = "SELECT c.*,
                (SELECT COUNT(*) FROM `products` pr WHERE pr.category_id = c.id AND pr.status = 'published') AS product_count
                FROM `{$this->table}` c
                WHERE c.status = 'active' AND c.is_featured = 1
                ORDER BY c.sort_order ASC, c.id ASC
                LIMIT :limit";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => new Category($row), $rows);
    }

    /**
     * Get category list with active product counts (flat tree).
     */
    public function getTree(): array
    {
        $categories = $this->getParents();
        foreach ($categories as $cat) {
            $cat->children = [];
            $cat->product_count = $this->countProducts((int) $cat->id);
        }
        return $categories;
    }

    /**
     * Find category by slug.
     */
    public function findWithParentBySlug(string $slug): ?Category
    {
        $sql = "SELECT c.*,
                (SELECT COUNT(*) FROM `products` pr WHERE pr.category_id = c.id AND pr.status = 'published') AS product_count
                FROM `{$this->table}` c
                WHERE c.slug = :slug LIMIT 1";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? new Category($row) : null;
    }

    /**
     * Search active categories by keyword for suggestions.
     */
    public function searchMatching(string $query, int $limit = 4): array
    {
        $clean = trim($query);
        if ($clean === '') {
            return [];
        }

        $stmt = $this->getConnection()->prepare(
            "SELECT c.id, c.name, c.slug, c.image,
                    (SELECT COUNT(*) FROM `products` p WHERE p.category_id = c.id AND p.status = 'published') AS product_count
             FROM `{$this->table}` c
             WHERE c.status = 'active' AND (c.name LIKE :search_name OR c.slug LIKE :search_slug)
             ORDER BY product_count DESC, c.sort_order ASC
             LIMIT :limit"
        );
        $term = '%' . $clean . '%';
        $stmt->bindValue(':search_name', $term);
        $stmt->bindValue(':search_slug', $term);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Permanently delete category, unlink image file, and safely clean up related references.
     */
    public function permanentDelete(int $id): bool
    {
        $db = $this->getConnection();

        // 1. Fetch category
        $stmt = $db->prepare("SELECT * FROM `{$this->table}` WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $category = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$category) {
            return false;
        }

        // 2. Unlink category image and banner from disk if exists
        foreach (['image', 'banner'] as $imgKey) {
            if (!empty($category[$imgKey])) {
                $img = (string) $category[$imgKey];
                if (!str_starts_with($img, 'http://') && !str_starts_with($img, 'https://')) {
                    $imgPath = ROOT_PATH . '/public/' . ltrim($img, '/');
                    if (file_exists($imgPath) && is_file($imgPath)) {
                        @unlink($imgPath);
                    }
                }
            }
        }

        // 3. Set category_id = NULL on attached products
        try {
            $db->prepare("UPDATE `products` SET `category_id` = NULL WHERE `category_id` = :id")->execute(['id' => $id]);
        } catch (\Throwable $e) {}

        // 4. Set parent_id = NULL on child categories
        try {
            $db->prepare("UPDATE `categories` SET `parent_id` = NULL WHERE `parent_id` = :id")->execute(['id' => $id]);
        } catch (\Throwable $e) {}

        // 5. Delete top_categories card references
        try {
            $db->prepare("DELETE FROM `top_categories` WHERE `category_id` = :id")->execute(['id' => $id]);
        } catch (\Throwable $e) {}

        // 6. Delete specification groups and child fields
        try {
            $db->prepare("DELETE FROM `specification_groups` WHERE `category_id` = :id")->execute(['id' => $id]);
        } catch (\Throwable $e) {}

        // 7. Permanently delete category row
        $delStmt = $db->prepare("DELETE FROM `{$this->table}` WHERE id = :id");
        return $delStmt->execute(['id' => $id]);
    }
}

