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
     * Get all categories with parent names and product counts.
     */
    public function getAllWithParents(array $filters = []): array
    {
        $sql = "SELECT c.*, p.name AS parent_name,
                (SELECT COUNT(*) FROM `products` pr WHERE pr.category_id = c.id AND pr.status != 'archived') AS product_count,
                (SELECT COUNT(*) FROM `categories` sub WHERE sub.parent_id = c.id) AS subcategory_count
                FROM `{$this->table}` c
                LEFT JOIN `{$this->table}` p ON c.parent_id = p.id
                WHERE 1=1";
        $params = [];

        if (!empty($filters['search'])) {
            $sql .= " AND (c.name LIKE :search OR c.slug LIKE :search OR c.description LIKE :search)";
            $params['search'] = '%' . $filters['search'] . '%';
        }

        if (isset($filters['parent_id'])) {
            if ($filters['parent_id'] === 'root' || $filters['parent_id'] === null) {
                $sql .= " AND c.parent_id IS NULL";
            } elseif (is_numeric($filters['parent_id'])) {
                $sql .= " AND c.parent_id = :parent_id";
                $params['parent_id'] = (int) $filters['parent_id'];
            }
        }

        if (!empty($filters['status']) && in_array($filters['status'], ['active', 'inactive'], true)) {
            $sql .= " AND c.status = :status";
            $params['status'] = $filters['status'];
        }

        $sql .= " ORDER BY c.sort_order ASC, c.name ASC";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => new Category($row), $rows);
    }

    /**
     * Get list of root/parent categories (where parent_id is NULL).
     */
    public function getParents(?int $excludeId = null): array
    {
        $sql = "SELECT * FROM `{$this->table}` WHERE `parent_id` IS NULL";
        $params = [];

        if ($excludeId !== null) {
            $sql .= " AND `id` != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }

        $sql .= " ORDER BY `sort_order` ASC, `name` ASC";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => new Category($row), $rows);
    }

    /**
     * Get child categories for a given parent category ID.
     */
    public function getChildren(int $parentId): array
    {
        $stmt = $this->getConnection()->prepare(
            "SELECT * FROM `{$this->table}` WHERE `parent_id` = :parent_id ORDER BY `sort_order` ASC, `name` ASC"
        );
        $stmt->execute(['parent_id' => $parentId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => new Category($row), $rows);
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
        $stmt = $this->getConnection()->prepare(
            "SELECT COUNT(*) FROM `{$this->table}` WHERE `parent_id` = :id"
        );
        $stmt->execute(['id' => $categoryId]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Get featured categories with active product count for storefront display.
     */
    public function getFeatured(int $limit = 6): array
    {
        $sql = "SELECT c.*,
                (SELECT COUNT(*) FROM `products` pr WHERE pr.category_id = c.id AND pr.status = 'published') AS product_count
                FROM `{$this->table}` c
                WHERE c.status = 'active' AND (c.is_featured = 1 OR c.parent_id IS NULL)
                ORDER BY c.sort_order ASC, c.name ASC
                LIMIT :limit";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => new Category($row), $rows);
    }

    /**
     * Get nested category tree (parents with children and active product counts).
     */
    public function getTree(): array
    {
        $parents = $this->getParents();
        foreach ($parents as $parent) {
            $parent->children = $this->getChildren((int) $parent->id);
            $parent->product_count = $this->countProducts((int) $parent->id);
            foreach ($parent->children as $child) {
                $child->product_count = $this->countProducts((int) $child->id);
            }
        }
        return $parents;
    }

    /**
     * Find category by slug with joined parent info.
     */
    public function findWithParentBySlug(string $slug): ?Category
    {
        $sql = "SELECT c.*, p.name AS parent_name, p.slug AS parent_slug,
                (SELECT COUNT(*) FROM `products` pr WHERE pr.category_id = c.id AND pr.status = 'published') AS product_count
                FROM `{$this->table}` c
                LEFT JOIN `{$this->table}` p ON c.parent_id = p.id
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
                    (SELECT COUNT(*) FROM `products` p WHERE (p.category_id = c.id OR p.category_id IN (SELECT id FROM `categories` WHERE parent_id = c.id)) AND p.status = 'published') AS product_count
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
}
