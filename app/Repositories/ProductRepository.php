<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use PDO;

class ProductRepository extends BaseRepository
{
    protected string $table = 'products';
    protected ?string $modelClass = Product::class;

    /**
     * Get products with joined category and brand information.
     */
    public function getAllWithRelations(array $filters = [], int $limit = 50, int $offset = 0): array
    {
        $sql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug, b.name AS brand_name, b.slug AS brand_slug
                FROM `{$this->table}` p
                LEFT JOIN `categories` c ON p.category_id = c.id
                LEFT JOIN `brands` b ON p.brand_id = b.id
                WHERE 1=1";
        $params = [];

        if (!empty($filters['search'])) {
            $sql .= " AND (p.name LIKE :search OR p.sku LIKE :search OR p.slug LIKE :search)";
            $params['search'] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['category_id']) && is_numeric($filters['category_id'])) {
            $sql .= " AND p.category_id = :category_id";
            $params['category_id'] = (int) $filters['category_id'];
        }

        if (!empty($filters['brand_id']) && is_numeric($filters['brand_id'])) {
            $sql .= " AND p.brand_id = :brand_id";
            $params['brand_id'] = (int) $filters['brand_id'];
        }

        if (!empty($filters['status'])) {
            $sql .= " AND p.status = :status";
            $params['status'] = $filters['status'];
        } else {
            // By default, exclude archived unless explicitly requested
            $sql .= " AND p.status != 'archived'";
        }

        if (!empty($filters['stock_status'])) {
            if ($filters['stock_status'] === 'in_stock') {
                $sql .= " AND p.stock > 0";
            } elseif ($filters['stock_status'] === 'low_stock') {
                $sql .= " AND p.stock > 0 AND p.stock <= p.low_stock_threshold";
            } elseif ($filters['stock_status'] === 'out_of_stock') {
                $sql .= " AND p.stock <= 0";
            }
        }

        $sort = $filters['sort'] ?? 'id_desc';
        $sql .= match ($sort) {
            'price_asc' => " ORDER BY p.price ASC",
            'price_desc' => " ORDER BY p.price DESC",
            'name_asc' => " ORDER BY p.name ASC",
            'stock_asc' => " ORDER BY p.stock ASC",
            default => " ORDER BY p.id DESC",
        };

        $sql .= " LIMIT {$limit} OFFSET {$offset}";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => new Product($row), $rows);
    }

    /**
     * Count active (non-archived) products for commercial limit checking.
     */
    public function countActiveProducts(): int
    {
        $stmt = $this->getConnection()->query(
            "SELECT COUNT(*) FROM `{$this->table}` WHERE `status` != 'archived'"
        );
        return (int) $stmt->fetchColumn();
    }

    /**
     * Count published products.
     */
    public function countPublishedProducts(): int
    {
        $stmt = $this->getConnection()->query(
            "SELECT COUNT(*) FROM `{$this->table}` WHERE `status` = 'published'"
        );
        return (int) $stmt->fetchColumn();
    }

    /**
     * Count total products matching filters.
     */
    public function countTotal(array $filters = []): int
    {
        $sql = "SELECT COUNT(*) FROM `{$this->table}` p WHERE 1=1";
        $params = [];

        if (!empty($filters['search'])) {
            $sql .= " AND (p.name LIKE :search OR p.sku LIKE :search OR p.slug LIKE :search)";
            $params['search'] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['category_id']) && is_numeric($filters['category_id'])) {
            $sql .= " AND p.category_id = :category_id";
            $params['category_id'] = (int) $filters['category_id'];
        }

        if (!empty($filters['brand_id']) && is_numeric($filters['brand_id'])) {
            $sql .= " AND p.brand_id = :brand_id";
            $params['brand_id'] = (int) $filters['brand_id'];
        }

        if (!empty($filters['status'])) {
            $sql .= " AND p.status = :status";
            $params['status'] = $filters['status'];
        } else {
            $sql .= " AND p.status != 'archived'";
        }

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Find product by ID with joined category and brand.
     */
    public function findWithRelations(int $id): ?Product
    {
        $stmt = $this->getConnection()->prepare(
            "SELECT p.*, c.name AS category_name, c.slug AS category_slug, b.name AS brand_name, b.slug AS brand_slug
             FROM `{$this->table}` p
             LEFT JOIN `categories` c ON p.category_id = c.id
             LEFT JOIN `brands` b ON p.brand_id = b.id
             WHERE p.id = :id LIMIT 1"
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? new Product($row) : null;
    }

    /**
     * Find product by SKU.
     */
    public function findBySku(string $sku): ?Product
    {
        return $this->findBy('sku', $sku);
    }

    /**
     * Find product by Slug.
     */
    public function findBySlug(string $slug): ?Product
    {
        return $this->findBy('slug', $slug);
    }

    /**
     * Check if product SKU exists.
     */
    public function skuExists(string $sku, ?int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(*) FROM `{$this->table}` WHERE `sku` = :sku";
        $params = ['sku' => $sku];

        if ($excludeId !== null) {
            $sql .= " AND `id` != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Check if product Slug exists.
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

    // ----------------------------------------------------
    // Product Images (Gallery)
    // ----------------------------------------------------

    public function getImages(int $productId): array
    {
        $stmt = $this->getConnection()->prepare(
            "SELECT * FROM `product_images` WHERE `product_id` = :pid ORDER BY `sort_order` ASC, `id` ASC"
        );
        $stmt->execute(['pid' => $productId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => new ProductImage($row), $rows);
    }

    public function syncImages(int $productId, array $images): void
    {
        // Delete current images
        $delStmt = $this->getConnection()->prepare("DELETE FROM `product_images` WHERE `product_id` = :pid");
        $delStmt->execute(['pid' => $productId]);

        if (empty($images)) {
            return;
        }

        $insertStmt = $this->getConnection()->prepare(
            "INSERT INTO `product_images` (`product_id`, `image_path`, `alt_text`, `sort_order`)
             VALUES (:pid, :path, :alt, :sort)"
        );

        $sort = 0;
        foreach ($images as $img) {
            if (is_string($img) && trim($img) !== '') {
                $insertStmt->execute([
                    'pid' => $productId,
                    'path' => trim($img),
                    'alt' => null,
                    'sort' => $sort++,
                ]);
            } elseif (is_array($img) && !empty($img['image_path'])) {
                $insertStmt->execute([
                    'pid' => $productId,
                    'path' => trim((string) $img['image_path']),
                    'alt' => $img['alt_text'] ?? null,
                    'sort' => isset($img['sort_order']) ? (int) $img['sort_order'] : $sort++,
                ]);
            }
        }
    }

    // ----------------------------------------------------
    // Product Variants
    // ----------------------------------------------------

    public function getVariants(int $productId): array
    {
        $stmt = $this->getConnection()->prepare(
            "SELECT * FROM `product_variants` WHERE `product_id` = :pid ORDER BY `id` ASC"
        );
        $stmt->execute(['pid' => $productId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => new ProductVariant($row), $rows);
    }

    public function syncVariants(int $productId, array $variants): void
    {
        // Fetch existing variant IDs
        $existingStmt = $this->getConnection()->prepare("SELECT id FROM `product_variants` WHERE `product_id` = :pid");
        $existingStmt->execute(['pid' => $productId]);
        $existingIds = $existingStmt->fetchAll(PDO::FETCH_COLUMN);

        $keptIds = [];

        $insertStmt = $this->getConnection()->prepare(
            "INSERT INTO `product_variants` (`product_id`, `name`, `sku`, `price`, `sale_price`, `stock`, `status`)
             VALUES (:pid, :name, :sku, :price, :sale_price, :stock, :status)"
        );

        $updateStmt = $this->getConnection()->prepare(
            "UPDATE `product_variants` 
             SET `name` = :name, `sku` = :sku, `price` = :price, `sale_price` = :sale_price, `stock` = :stock, `status` = :status
             WHERE `id` = :id"
        );

        foreach ($variants as $var) {
            if (empty($var['name']) || !isset($var['price'])) {
                continue;
            }

            $varSku = !empty($var['sku']) ? trim((string) $var['sku']) : 'VAR-' . $productId . '-' . strtoupper(bin2hex(random_bytes(3)));

            if (!empty($var['id']) && in_array((int) $var['id'], $existingIds, true)) {
                $varId = (int) $var['id'];
                $updateStmt->execute([
                    'id' => $varId,
                    'name' => trim((string) $var['name']),
                    'sku' => $varSku,
                    'price' => (float) $var['price'],
                    'sale_price' => !empty($var['sale_price']) ? (float) $var['sale_price'] : null,
                    'stock' => isset($var['stock']) ? (int) $var['stock'] : 0,
                    'status' => in_array($var['status'] ?? 'active', ['active', 'inactive'], true) ? $var['status'] : 'active',
                ]);
                $keptIds[] = $varId;
            } else {
                $insertStmt->execute([
                    'pid' => $productId,
                    'name' => trim((string) $var['name']),
                    'sku' => $varSku,
                    'price' => (float) $var['price'],
                    'sale_price' => !empty($var['sale_price']) ? (float) $var['sale_price'] : null,
                    'stock' => isset($var['stock']) ? (int) $var['stock'] : 0,
                    'status' => in_array($var['status'] ?? 'active', ['active', 'inactive'], true) ? $var['status'] : 'active',
                ]);
                $keptIds[] = (int) $this->getConnection()->lastInsertId();
            }
        }

        // Delete removed variants
        $toDelete = array_diff($existingIds, $keptIds);
        if (!empty($toDelete)) {
            $inClause = implode(',', array_map('intval', $toDelete));
            $this->getConnection()->exec("DELETE FROM `product_variants` WHERE `id` IN ({$inClause})");
        }
    }

    // ----------------------------------------------------
    // Inventory Synchronization
    // ----------------------------------------------------

    public function syncInventory(int $productId, int $newStock, int $threshold, string $reason = 'Stock update', ?int $adminId = null, ?string $sku = null): void
    {
        if ($sku === null) {
            $skuStmt = $this->getConnection()->prepare("SELECT sku FROM `{$this->table}` WHERE id = :pid");
            $skuStmt->execute(['pid' => $productId]);
            $sku = (string) ($skuStmt->fetchColumn() ?: 'TECH-' . $productId);
        }

        $status = 'in_stock';
        if ($newStock <= 0) {
            $status = 'out_of_stock';
        } elseif ($newStock <= $threshold) {
            $status = 'low_stock';
        }

        $stmt = $this->getConnection()->prepare(
            "SELECT quantity FROM `inventory` WHERE `product_id` = :pid AND `variant_id` IS NULL LIMIT 1"
        );
        $stmt->execute(['pid' => $productId]);
        $current = $stmt->fetchColumn();

        if ($current === false) {
            // Initial insert
            $ins = $this->getConnection()->prepare(
                "INSERT INTO `inventory` (`product_id`, `variant_id`, `sku`, `quantity`, `low_stock_threshold`, `status`)
                 VALUES (:pid, NULL, :sku, :qty, :threshold, :status)"
            );
            $ins->execute([
                'pid' => $productId,
                'sku' => $sku,
                'qty' => $newStock,
                'threshold' => $threshold,
                'status' => $status,
            ]);
            $prevQty = 0;
        } else {
            $prevQty = (int) $current;
            $upd = $this->getConnection()->prepare(
                "UPDATE `inventory` 
                 SET `quantity` = :qty, `low_stock_threshold` = :threshold, `status` = :status, `sku` = :sku 
                 WHERE `product_id` = :pid AND `variant_id` IS NULL"
            );
            $upd->execute([
                'qty' => $newStock,
                'threshold' => $threshold,
                'status' => $status,
                'sku' => $sku,
                'pid' => $productId,
            ]);
        }

        // Log to inventory_logs if stock changed
        if ($prevQty !== $newStock) {
            $changeType = ($newStock > $prevQty) ? 'restock' : 'adjustment';
            $log = $this->getConnection()->prepare(
                "INSERT INTO `inventory_logs` (`product_id`, `variant_id`, `admin_id`, `change_type`, `quantity_change`, `previous_stock`, `current_stock`, `reason`)
                 VALUES (:pid, NULL, :aid, :ctype, :diff, :prev, :curr, :reason)"
            );
            $log->execute([
                'pid' => $productId,
                'aid' => $adminId,
                'ctype' => $changeType,
                'diff' => $newStock - $prevQty,
                'prev' => $prevQty,
                'curr' => $newStock,
                'reason' => $reason,
            ]);
        }
    }

    /**
     * Soft-archive a product to prevent breaking order history snapshots.
     */
    public function archive(int $id): bool
    {
        $stmt = $this->getConnection()->prepare(
            "UPDATE `{$this->table}` SET `status` = 'archived' WHERE `id` = :id"
        );
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Get featured products for storefront displays.
     */
    public function getFeatured(int $limit = 8): array
    {
        $stmt = $this->getConnection()->prepare(
            "SELECT p.*, c.name AS category_name, c.slug AS category_slug, b.name AS brand_name, b.slug AS brand_slug
             FROM `{$this->table}` p
             LEFT JOIN `categories` c ON p.category_id = c.id
             LEFT JOIN `brands` b ON p.brand_id = b.id
             WHERE p.status = 'published' AND p.is_featured = 1
             ORDER BY p.id DESC
             LIMIT :limit"
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => new Product($row), $rows);
    }

    /**
     * Get best selling products for storefront displays.
     */
    public function getBestSellers(int $limit = 8): array
    {
        $stmt = $this->getConnection()->prepare(
            "SELECT p.*, c.name AS category_name, c.slug AS category_slug, b.name AS brand_name, b.slug AS brand_slug
             FROM `{$this->table}` p
             LEFT JOIN `categories` c ON p.category_id = c.id
             LEFT JOIN `brands` b ON p.brand_id = b.id
             WHERE p.status = 'published' AND (p.is_bestseller = 1 OR p.sales_count > 0)
             ORDER BY p.sales_count DESC, p.rating DESC, p.id DESC
             LIMIT :limit"
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => new Product($row), $rows);
    }

    /**
     * Get latest published products for storefront.
     */
    public function getLatest(int $limit = 8): array
    {
        $stmt = $this->getConnection()->prepare(
            "SELECT p.*, c.name AS category_name, c.slug AS category_slug, b.name AS brand_name, b.slug AS brand_slug
             FROM `{$this->table}` p
             LEFT JOIN `categories` c ON p.category_id = c.id
             LEFT JOIN `brands` b ON p.brand_id = b.id
             WHERE p.status = 'published'
             ORDER BY p.id DESC
             LIMIT :limit"
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => new Product($row), $rows);
    }
}
