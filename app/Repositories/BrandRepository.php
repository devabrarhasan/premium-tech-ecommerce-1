<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Brand;
use PDO;

class BrandRepository extends BaseRepository
{
    protected string $table = 'brands';
    protected ?string $modelClass = Brand::class;

    /**
     * Get all brands with associated active product counts.
     */
    public function getAllWithProductCounts(array $filters = []): array
    {
        $sql = "SELECT b.*,
                (SELECT COUNT(*) FROM `products` pr WHERE pr.brand_id = b.id AND pr.status != 'archived') AS product_count
                FROM `{$this->table}` b
                WHERE 1=1";
        $params = [];

        if (!empty($filters['search'])) {
            $sql .= " AND (b.name LIKE :search_name OR b.slug LIKE :search_slug OR b.description LIKE :search_desc)";
            $term = '%' . $filters['search'] . '%';
            $params['search_name'] = $term;
            $params['search_slug'] = $term;
            $params['search_desc'] = $term;
        }

        if (!empty($filters['status']) && in_array($filters['status'], ['active', 'inactive'], true)) {
            $sql .= " AND b.status = :status";
            $params['status'] = $filters['status'];
        }

        $sql .= " ORDER BY b.sort_order ASC, b.id ASC";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => new Brand($row), $rows);
    }

    /**
     * Find brand by unique slug.
     */
    public function findBySlug(string $slug): ?Brand
    {
        return $this->findBy('slug', $slug);
    }

    /**
     * Check if brand slug exists, excluding specific ID.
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
     * Explicitly set brand status to active or inactive.
     */
    public function setStatus(int $id, string $status): bool
    {
        $cleanStatus = $status === 'active' ? 'active' : 'inactive';
        $stmt = $this->getConnection()->prepare(
            "UPDATE `{$this->table}` SET `status` = :status WHERE `id` = :id"
        );
        return $stmt->execute([
            'id' => $id,
            'status' => $cleanStatus,
        ]);
    }

    /**
     * Count products assigned to this brand.
     */
    public function countProducts(int $brandId): int
    {
        $stmt = $this->getConnection()->prepare(
            "SELECT COUNT(*) FROM `products` WHERE `brand_id` = :id AND `status` != 'archived'"
        );
        $stmt->execute(['id' => $brandId]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Get featured active brands for storefront display.
     */
    public function getFeatured(int $limit = 8): array
    {
        $stmt = $this->getConnection()->prepare(
            "SELECT b.*,
             (SELECT COUNT(*) FROM `products` pr WHERE pr.brand_id = b.id AND pr.status = 'published') AS product_count
             FROM `{$this->table}` b
             WHERE b.status = 'active'
             ORDER BY b.is_featured DESC, b.sort_order ASC, b.id ASC
             LIMIT :limit"
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => new Brand($row), $rows);
    }

    /**
     * Search active brands by keyword for suggestions.
     */
    public function searchMatching(string $query, int $limit = 4): array
    {
        $clean = trim($query);
        if ($clean === '') {
            return [];
        }

        $stmt = $this->getConnection()->prepare(
            "SELECT b.id, b.name, b.slug, b.logo,
                    (SELECT COUNT(*) FROM `products` p WHERE p.brand_id = b.id AND p.status = 'published') AS product_count
             FROM `{$this->table}` b
             WHERE b.status = 'active' AND (b.name LIKE :search_name OR b.slug LIKE :search_slug)
             ORDER BY product_count DESC, b.sort_order ASC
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
     * Find a brand by name (case-insensitive).
     */
    public function findByName(string $name): ?Brand
    {
        $stmt = $this->getConnection()->prepare(
            "SELECT * FROM `{$this->table}` WHERE LOWER(`name`) = LOWER(:name) LIMIT 1"
        );
        $stmt->execute(['name' => trim($name)]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? new Brand($row) : null;
    }

    /**
     * Find existing brand or create a new one by name.
     */
    public function findOrCreateByName(string $name): ?Brand
    {
        $cleanName = trim($name);
        if ($cleanName === '') {
            return null;
        }

        $existing = $this->findByName($cleanName);
        if ($existing) {
            return $existing;
        }

        // Generate clean unique slug
        $baseSlug = strtolower((string) preg_replace('/[^a-z0-9]+/i', '-', $cleanName));
        $baseSlug = trim($baseSlug, '-') ?: 'brand';
        $slug = $baseSlug;
        $counter = 1;
        while ($this->slugExists($slug)) {
            $slug = $baseSlug . '-' . (++$counter);
        }

        $id = $this->create([
            'name' => $cleanName,
            'slug' => $slug,
            'status' => 'active',
            'is_featured' => 0,
            'sort_order' => 99,
        ]);

        return $this->find((int) $id);
    }

    /**
     * Get distinct brands that are currently assigned to at least one product in the catalog.
     * Guaranteed no duplicates and sorted alphabetically by name.
     */
    public function getBrandsWithProducts(): array
    {
        $sql = "SELECT DISTINCT b.id, b.name, b.slug
                FROM `{$this->table}` b
                INNER JOIN `products` p ON p.brand_id = b.id
                ORDER BY b.name ASC";

        $stmt = $this->getConnection()->query($sql);
        $rows = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];

        return array_map(fn($row) => new Brand($row), $rows);
    }

    /**
     * Retrieve all active brands for the storefront showcase.
     *
     * @return Brand[]
     */
    public function getAllActive(): array
    {
        $sql = "SELECT b.*,
                (SELECT COUNT(*) FROM `products` pr WHERE pr.brand_id = b.id AND pr.status != 'archived') AS product_count
                FROM `{$this->table}` b
                WHERE b.status = 'active'
                ORDER BY b.sort_order ASC, b.id ASC";

        $stmt = $this->getConnection()->query($sql);
        $rows = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];

        return array_map(fn($row) => new Brand($row), $rows);
    }

    /**
     * Generate a unique slug for a brand.
     */
    public function generateUniqueSlug(string $name, ?int $excludeId = null): string
    {
        $baseSlug = strtolower(trim((string) preg_replace('/[^a-z0-9]+/i', '-', $name), '-'));
        if ($baseSlug === '') {
            $baseSlug = 'brand';
        }

        $slug = $baseSlug;
        $counter = 1;

        while ($this->slugExists($slug, $excludeId)) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    /**
     * Create a new brand with auto-generated unique slug.
     */
    public function createBrand(array $data): int
    {
        $name = trim((string) ($data['name'] ?? ''));
        $rawSlug = !empty($data['slug']) ? trim((string) $data['slug']) : $name;
        $slug = $this->generateUniqueSlug($rawSlug);

        $payload = [
            'name' => $name,
            'slug' => $slug,
            'logo' => !empty($data['logo']) ? trim((string) $data['logo']) : null,
            'description' => !empty($data['description']) ? trim((string) $data['description']) : null,
            'website' => !empty($data['website']) ? trim((string) $data['website']) : null,
            'is_featured' => !empty($data['is_featured']) ? 1 : 0,
            'status' => ($data['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active',
            'sort_order' => isset($data['sort_order']) && is_numeric($data['sort_order']) ? (int) $data['sort_order'] : 0,
        ];

        return (int) $this->create($payload);
    }

    /**
     * Update an existing brand.
     */
    public function updateBrand(int $id, array $data): bool
    {
        $name = trim((string) ($data['name'] ?? ''));
        $payload = [
            'name' => $name,
            'description' => !empty($data['description']) ? trim((string) $data['description']) : null,
            'website' => !empty($data['website']) ? trim((string) $data['website']) : null,
            'is_featured' => !empty($data['is_featured']) ? 1 : 0,
            'status' => ($data['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active',
            'sort_order' => isset($data['sort_order']) && is_numeric($data['sort_order']) ? (int) $data['sort_order'] : 0,
        ];

        if (!empty($data['slug'])) {
            $payload['slug'] = $this->generateUniqueSlug(trim((string) $data['slug']), $id);
        }

        if (array_key_exists('logo', $data)) {
            $payload['logo'] = !empty($data['logo']) ? trim((string) $data['logo']) : null;
        }

        return $this->update($id, $payload);
    }

    /**
     * Delete a brand, unlink its logo file from disk, and safely unassign products linked to it.
     */
    public function deleteBrand(int $id): bool
    {
        $db = $this->getConnection();

        // 1. Fetch brand
        $stmt = $db->prepare("SELECT * FROM `{$this->table}` WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $brand = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$brand) {
            return false;
        }

        // 2. Unlink logo file from disk if exists
        if (!empty($brand['logo'])) {
            $logo = (string) $brand['logo'];
            if (!str_starts_with($logo, 'http://') && !str_starts_with($logo, 'https://')) {
                $logoPath = ROOT_PATH . '/public/' . ltrim($logo, '/');
                if (file_exists($logoPath) && is_file($logoPath)) {
                    @unlink($logoPath);
                }
            }
        }

        // 3. Nullify brand_id on linked products
        try {
            $db->prepare("UPDATE `products` SET `brand_id` = NULL WHERE `brand_id` = :id")->execute([':id' => $id]);
        } catch (\Throwable $e) {}

        // 4. Delete the brand row
        return $this->delete($id);
    }
}


