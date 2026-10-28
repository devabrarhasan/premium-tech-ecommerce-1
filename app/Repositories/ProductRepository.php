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
    /**
     * Build common WHERE clause and parameters for product queries.
     */
    private function buildFilterConditions(array $filters): array
    {
        $sql = "";
        $params = [];

        if (!empty($filters['search'])) {
            $sql .= " AND (
                p.name LIKE :search_name 
                OR p.sku LIKE :search_sku 
                OR p.slug LIKE :search_slug 
                OR p.short_description LIKE :search_desc
                OR b.name LIKE :search_brand
                OR c.name LIKE :search_cat
                OR EXISTS (
                    SELECT 1 FROM product_specifications ps 
                    WHERE ps.product_id = p.id AND ps.value LIKE :search_spec
                )
            )";
            $searchTerm = '%' . trim((string) $filters['search']) . '%';
            $params['search_name'] = $searchTerm;
            $params['search_sku'] = $searchTerm;
            $params['search_slug'] = $searchTerm;
            $params['search_desc'] = $searchTerm;
            $params['search_brand'] = $searchTerm;
            $params['search_cat'] = $searchTerm;
            $params['search_spec'] = $searchTerm;
        }

        // Category Filter (by ID, slug, or array)
        if (!empty($filters['category_id']) && is_numeric($filters['category_id'])) {
            $sql .= " AND p.category_id = :category_id";
            $params['category_id'] = (int) $filters['category_id'];
        } elseif (!empty($filters['category_slug'])) {
            $sql .= " AND p.category_id IN (SELECT c.id FROM categories c WHERE c.slug = :cat_slug)";
            $params['cat_slug'] = (string) $filters['category_slug'];
        } elseif (!empty($filters['categories']) && is_array($filters['categories'])) {
            $inCats = [];
            foreach ($filters['categories'] as $idx => $cSlug) {
                $k = 'cat_in_' . $idx;
                $inCats[] = ":" . $k;
                $params[$k] = $cSlug;
            }
            $inStr = implode(',', $inCats);
            $sql .= " AND p.category_id IN (SELECT c.id FROM categories c WHERE c.slug IN ({$inStr}))";
        }

        // Brand Filter (by ID, slug, or array)
        if (!empty($filters['brand_id']) && is_numeric($filters['brand_id'])) {
            $sql .= " AND p.brand_id = :brand_id";
            $params['brand_id'] = (int) $filters['brand_id'];
        } elseif (!empty($filters['brand_slug'])) {
            $sql .= " AND b.slug = :brand_slug";
            $params['brand_slug'] = (string) $filters['brand_slug'];
        } elseif (!empty($filters['brands']) && is_array($filters['brands'])) {
            $inBrands = [];
            foreach ($filters['brands'] as $idx => $bSlug) {
                $k = 'brand_in_' . $idx;
                $inBrands[] = ":" . $k;
                $params[$k] = $bSlug;
            }
            $sql .= " AND b.slug IN (" . implode(',', $inBrands) . ")";
        }

        // Price Bounds
        if (isset($filters['min_price']) && is_numeric($filters['min_price'])) {
            $sql .= " AND COALESCE(p.sale_price, p.price) >= :min_price";
            $params['min_price'] = (float) $filters['min_price'];
        }
        if (isset($filters['max_price']) && is_numeric($filters['max_price'])) {
            $sql .= " AND COALESCE(p.sale_price, p.price) <= :max_price";
            $params['max_price'] = (float) $filters['max_price'];
        }

        // Rating Filter
        if (isset($filters['rating']) && is_numeric($filters['rating'])) {
            $sql .= " AND p.rating >= :min_rating";
            $params['min_rating'] = (float) $filters['rating'];
        }

        // Availability / Stock Filter
        if (!empty($filters['availability'])) {
            if ($filters['availability'] === 'in_stock') {
                $sql .= " AND p.stock > 0";
            } elseif ($filters['availability'] === 'out_of_stock') {
                $sql .= " AND p.stock <= 0";
            }
        } elseif (!empty($filters['stock_status'])) {
            if ($filters['stock_status'] === 'in_stock') {
                $sql .= " AND p.stock > 0";
            } elseif ($filters['stock_status'] === 'low_stock') {
                $sql .= " AND p.stock > 0 AND p.stock <= p.low_stock_threshold";
            } elseif ($filters['stock_status'] === 'out_of_stock') {
                $sql .= " AND p.stock <= 0";
            }
        }

        // Discount / On Sale Filter
        if (!empty($filters['discount']) || !empty($filters['on_sale'])) {
            $sql .= " AND (p.sale_price IS NOT NULL AND p.sale_price > 0 AND p.sale_price < p.price)";
        }

        // Specifications Filter
        if (!empty($filters['specs']) && is_array($filters['specs'])) {
            $specIdx = 0;
            foreach ($filters['specs'] as $specField => $specVal) {
                if ($specVal !== '' && $specVal !== null) {
                    $fnKey = 'sp_field_' . $specIdx;
                    $valKey = 'sp_val_' . $specIdx;
                    if (is_numeric($specField)) {
                        $sql .= " AND EXISTS (SELECT 1 FROM product_specifications ps WHERE ps.product_id = p.id AND ps.field_id = :{$fnKey} AND ps.value = :{$valKey})";
                        $params[$fnKey] = (int) $specField;
                    } else {
                        $sql .= " AND EXISTS (SELECT 1 FROM product_specifications ps JOIN specification_fields sf ON ps.field_id = sf.id WHERE ps.product_id = p.id AND sf.name = :{$fnKey} AND ps.value = :{$valKey})";
                        $params[$fnKey] = $specField;
                    }
                    $params[$valKey] = $specVal;
                    $specIdx++;
                }
            }
        }

        // Status Filter
        if (!empty($filters['status'])) {
            $sql .= " AND p.status = :status";
            $params['status'] = $filters['status'];
        } elseif (!empty($filters['published_only'])) {
            $sql .= " AND p.status = 'published'";
        } else {
            // Default exclude archived
            $sql .= " AND p.status != 'archived'";
        }

        return [$sql, $params];
    }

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

        [$whereSql, $params] = $this->buildFilterConditions($filters);
        $sql .= $whereSql;

        $sort = $filters['sort'] ?? 'id_desc';
        $sql .= match ($sort) {
            'featured' => " ORDER BY p.is_featured DESC, p.id DESC",
            'newest' => " ORDER BY p.id DESC",
            'price_asc' => " ORDER BY COALESCE(p.sale_price, p.price) ASC, p.id DESC",
            'price_desc' => " ORDER BY COALESCE(p.sale_price, p.price) DESC, p.id DESC",
            'name_asc' => " ORDER BY p.name ASC",
            'stock_asc' => " ORDER BY p.stock ASC",
            'rating_desc', 'best_rated' => " ORDER BY p.rating DESC, p.reviews_count DESC, p.id DESC",
            'popular', 'most_popular' => " ORDER BY p.sales_count DESC, p.views_count DESC, p.id DESC",
            'discount_desc', 'biggest_discount' => " ORDER BY IF(p.sale_price IS NOT NULL AND p.sale_price < p.price, (p.price - p.sale_price) / p.price, 0) DESC, p.id DESC",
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
        $sql = "SELECT COUNT(*) FROM `{$this->table}` p 
                LEFT JOIN `categories` c ON p.category_id = c.id
                LEFT JOIN `brands` b ON p.brand_id = b.id
                WHERE 1=1";

        [$whereSql, $params] = $this->buildFilterConditions($filters);
        $sql .= $whereSql;

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Get min and max price bounds across published products (optionally restricted to a category).
     */
    public function getPriceRange(?int $categoryId = null, ?string $categorySlug = null): array
    {
        $sql = "SELECT MIN(COALESCE(p.sale_price, p.price)) AS min_price, MAX(COALESCE(p.sale_price, p.price)) AS max_price
                FROM `{$this->table}` p
                WHERE p.status = 'published'";
        $params = [];

        if ($categoryId !== null) {
            $sql .= " AND p.category_id = :cid";
            $params['cid'] = $categoryId;
        } elseif ($categorySlug !== null) {
            $sql .= " AND p.category_id IN (SELECT c.id FROM categories c WHERE c.slug = :cslug)";
            $params['cslug'] = $categorySlug;
        }

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return [
            'min' => (float) ($row['min_price'] ?? 0),
            'max' => (float) ($row['max_price'] ?? 500000),
        ];
    }

    /**
     * Get dynamic filterable specifications for active products.
     */
    public function getFilterableSpecs(?int $categoryId = null, ?string $categorySlug = null): array
    {
        $sql = "SELECT sf.id, sf.name, sf.unit, ps.value, COUNT(DISTINCT ps.product_id) AS product_count
                FROM `specification_fields` sf
                JOIN `specification_groups` sg ON sf.group_id = sg.id
                JOIN `product_specifications` ps ON sf.id = ps.field_id
                JOIN `products` p ON ps.product_id = p.id
                WHERE sf.is_filterable = 1 AND p.status = 'published'";
        $params = [];

        if ($categoryId !== null) {
            $sql .= " AND (sg.category_id = :cid OR sg.category_id IS NULL)";
            $params['cid'] = $categoryId;
        } elseif ($categorySlug !== null) {
            $sql .= " AND (sg.category_id IN (SELECT id FROM categories WHERE slug = :cslug) OR sg.category_id IS NULL)";
            $params['cslug'] = $categorySlug;
        }

        $sql .= " GROUP BY sf.id, sf.name, sf.unit, ps.value
                  ORDER BY sf.sort_order ASC, sf.name ASC, ps.value ASC";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $specs = [];
        foreach ($rows as $r) {
            $fieldId = (int) $r['id'];
            if (!isset($specs[$fieldId])) {
                $specs[$fieldId] = [
                    'id' => $fieldId,
                    'name' => $r['name'],
                    'unit' => $r['unit'],
                    'values' => [],
                ];
            }
            $specs[$fieldId]['values'][] = [
                'value' => $r['value'],
                'count' => (int) $r['product_count'],
            ];
        }

        return array_values($specs);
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
            "INSERT INTO `product_images` (`product_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`)
             VALUES (:pid, :path, :alt, :sort, :is_primary)"
        );

        $sort = 0;
        foreach ($images as $img) {
            $isPrimary = ($sort === 0 ? 1 : 0);
            if (is_string($img) && trim($img) !== '') {
                $insertStmt->execute([
                    'pid' => $productId,
                    'path' => trim($img),
                    'alt' => null,
                    'sort' => $sort++,
                    'is_primary' => $isPrimary,
                ]);
            } elseif (is_array($img) && !empty($img['image_path'])) {
                $insertStmt->execute([
                    'pid' => $productId,
                    'path' => trim((string) $img['image_path']),
                    'alt' => $img['alt_text'] ?? null,
                    'sort' => isset($img['sort_order']) ? (int) $img['sort_order'] : $sort++,
                    'is_primary' => $isPrimary,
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
        // Fetch parent product info
        $prodStmt = $this->getConnection()->prepare("SELECT stock, is_mobile FROM `products` WHERE `id` = :pid");
        $prodStmt->execute(['pid' => $productId]);
        $prodInfo = $prodStmt->fetch(PDO::FETCH_ASSOC);
        $parentStock = $prodInfo ? (int) ($prodInfo['stock'] ?? 0) : 0;
        $isMobile = $prodInfo ? (int) ($prodInfo['is_mobile'] ?? 0) : 0;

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
            $varName = trim((string) ($var['name'] ?? ''));
            if ($varName === '') {
                $parts = array_filter([$var['ram'] ?? '', $var['storage'] ?? '', $var['color'] ?? '']);
                $varName = implode(' / ', $parts);
            }
            if ($varName === '' || !isset($var['price'])) {
                continue;
            }

            $varSku = !empty($var['sku']) ? trim((string) $var['sku']) : 'VAR-' . $productId . '-' . strtoupper(bin2hex(random_bytes(3)));
            $varStatus = (!empty($var['status']) && in_array($var['status'], ['active', 'inactive'], true)) ? $var['status'] : 'active';
            $varStock = (isset($var['stock']) && $var['stock'] !== '' && (int) $var['stock'] > 0) ? (int) $var['stock'] : $parentStock;

            if (!empty($var['id']) && in_array((int) $var['id'], $existingIds, true)) {
                $varId = (int) $var['id'];
                $updateStmt->execute([
                    'id' => $varId,
                    'name' => $varName,
                    'sku' => $varSku,
                    'price' => (float) $var['price'],
                    'sale_price' => !empty($var['sale_price']) ? (float) $var['sale_price'] : null,
                    'stock' => $varStock,
                    'status' => $varStatus,
                ]);
                $keptIds[] = $varId;
            } else {
                $insertStmt->execute([
                    'pid' => $productId,
                    'name' => $varName,
                    'sku' => $varSku,
                    'price' => (float) $var['price'],
                    'sale_price' => !empty($var['sale_price']) ? (float) $var['sale_price'] : null,
                    'stock' => $varStock,
                    'status' => $varStatus,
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

        // If product is mobile, sync main product price & sale_price from 1st variant per requirement
        if ($isMobile === 1 && !empty($variants)) {
            foreach ($variants as $firstV) {
                if (!is_array($firstV) || !isset($firstV['price']) || !is_numeric($firstV['price'])) continue;
                $fPrice = (float) $firstV['price'];
                $fSale = (isset($firstV['sale_price']) && is_numeric($firstV['sale_price']) && $firstV['sale_price'] !== '') ? (float) $firstV['sale_price'] : null;
                $syncProd = $this->getConnection()->prepare("UPDATE `products` SET `price` = :p, `sale_price` = :sp WHERE `id` = :pid");
                $syncProd->execute([
                    'p' => $fPrice,
                    'sp' => $fSale,
                    'pid' => $productId
                ]);
                break;
            }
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
     * Completely and permanently delete a product from the database,
     * cleaning up all related records across all tables.
     */
    public function permanentDelete(int $id): bool
    {
        $db = $this->getConnection();

        // 1. Delete or nullify foreign relations to ensure 100% clean deletion
        try {
            // Nullify order_items product reference (snapshots retain name, sku, price, etc.)
            $db->prepare("UPDATE `order_items` SET `product_id` = NULL WHERE `product_id` = :id")->execute(['id' => $id]);
            $db->prepare("UPDATE `return_requests` SET `product_id` = NULL WHERE `product_id` = :id")->execute(['id' => $id]);
            $db->prepare("UPDATE `service_requests` SET `product_id` = NULL WHERE `product_id` = :id")->execute(['id' => $id]);

            // Delete dependent child rows
            $db->prepare("DELETE FROM `featured_product_highlights` WHERE `product_id` = :id")->execute(['id' => $id]);
            $db->prepare("DELETE FROM `product_images` WHERE `product_id` = :id")->execute(['id' => $id]);
            $db->prepare("DELETE FROM `product_variants` WHERE `product_id` = :id")->execute(['id' => $id]);
            $db->prepare("DELETE FROM `product_specifications` WHERE `product_id` = :id")->execute(['id' => $id]);
            $db->prepare("DELETE FROM `inventory_logs` WHERE `product_id` = :id")->execute(['id' => $id]);
            $db->prepare("DELETE FROM `inventory` WHERE `product_id` = :id")->execute(['id' => $id]);
            $db->prepare("DELETE FROM `cart_items` WHERE `product_id` = :id")->execute(['id' => $id]);
            $db->prepare("DELETE FROM `wishlist_items` WHERE `product_id` = :id")->execute(['id' => $id]);
            $db->prepare("DELETE FROM `recently_viewed` WHERE `product_id` = :id")->execute(['id' => $id]);
            $db->prepare("DELETE FROM `reviews` WHERE `product_id` = :id")->execute(['id' => $id]);
            $db->prepare("DELETE FROM `product_questions` WHERE `product_id` = :id")->execute(['id' => $id]);
            $db->prepare("DELETE FROM `promotion_products` WHERE `product_id` = :id")->execute(['id' => $id]);
        } catch (\Throwable $e) {}

        // 2. Delete main row from products table
        $stmt = $db->prepare("DELETE FROM `{$this->table}` WHERE `id` = :id");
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
     * Get top most sold products dynamically from DB for featured section displays.
     * Orders strictly by sales_count DESC, views_count DESC, id DESC.
     */
    public function getMostSold(int $limit = 6): array
    {
        $stmt = $this->getConnection()->prepare(
            "SELECT p.*, c.name AS category_name, c.slug AS category_slug, b.name AS brand_name, b.slug AS brand_slug
             FROM `{$this->table}` p
             LEFT JOIN `categories` c ON p.category_id = c.id
             LEFT JOIN `brands` b ON p.brand_id = b.id
             WHERE p.status = 'published'
             ORDER BY p.sales_count DESC, p.views_count DESC, p.id DESC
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

    /**
     * Search live suggestions across products, brands, categories, and specs.
     */
    public function searchLiveSuggestions(string $query, int $limit = 6): array
    {
        $clean = trim($query);
        if ($clean === '') {
            return [];
        }

        $term = '%' . $clean . '%';
        $exactTerm = $clean . '%';

        $sql = "SELECT p.id, p.name, p.slug, p.sku, p.price, p.sale_price, p.thumbnail, p.stock,
                       c.name AS category_name, c.slug AS category_slug,
                       b.name AS brand_name, b.slug AS brand_slug,
                       (CASE 
                           WHEN p.name LIKE :exact_name THEN 100
                           WHEN p.sku LIKE :exact_sku THEN 90
                           WHEN b.name LIKE :exact_brand THEN 80
                           WHEN p.name LIKE :term_name THEN 70
                           WHEN b.name LIKE :term_brand THEN 60
                           WHEN c.name LIKE :term_cat THEN 50
                           ELSE 30
                        END) AS relevance_score
                FROM `{$this->table}` p
                LEFT JOIN `categories` c ON p.category_id = c.id
                LEFT JOIN `brands` b ON p.brand_id = b.id
                WHERE p.status = 'published' AND (
                    p.name LIKE :q_name 
                    OR p.sku LIKE :q_sku 
                    OR p.slug LIKE :q_slug 
                    OR p.short_description LIKE :q_desc 
                    OR b.name LIKE :q_brand 
                    OR c.name LIKE :q_cat
                    OR EXISTS (
                        SELECT 1 FROM product_specifications ps 
                        WHERE ps.product_id = p.id AND ps.value LIKE :q_spec
                    )
                )
                ORDER BY relevance_score DESC, p.sales_count DESC, p.id DESC
                LIMIT :limit";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->bindValue(':exact_name', $exactTerm);
        $stmt->bindValue(':exact_sku', $exactTerm);
        $stmt->bindValue(':exact_brand', $exactTerm);
        $stmt->bindValue(':term_name', $term);
        $stmt->bindValue(':term_brand', $term);
        $stmt->bindValue(':term_cat', $term);
        $stmt->bindValue(':q_name', $term);
        $stmt->bindValue(':q_sku', $term);
        $stmt->bindValue(':q_slug', $term);
        $stmt->bindValue(':q_desc', $term);
        $stmt->bindValue(':q_brand', $term);
        $stmt->bindValue(':q_cat', $term);
        $stmt->bindValue(':q_spec', $term);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Find product with full details: categories, parent category, brand, images, variants, specs, reviews, inventory.
     */
    public function findWithFullDetailsBySlug(string $slug): ?array
    {
        $sql = "SELECT p.*, 
                       c.name AS category_name, c.slug AS category_slug, c.parent_id AS category_parent_id,
                       b.name AS brand_name, b.slug AS brand_slug
                FROM `{$this->table}` p
                LEFT JOIN `categories` c ON p.category_id = c.id
                LEFT JOIN `brands` b ON p.brand_id = b.id
                WHERE (p.slug = :slug OR p.id = :slug_id) AND p.status = 'published'
                LIMIT 1";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute([
            'slug' => $slug,
            'slug_id' => is_numeric($slug) ? (int) $slug : 0,
        ]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        $product = new Product($row);
        $productId = (int) $product->id;

        // Fetch parent category if category has parent
        $parentCategory = null;
        if (!empty($row['category_parent_id'])) {
            $pStmt = $this->getConnection()->prepare("SELECT id, name, slug FROM `categories` WHERE id = :pid LIMIT 1");
            $pStmt->execute(['pid' => (int) $row['category_parent_id']]);
            $parentCategory = $pStmt->fetch(PDO::FETCH_ASSOC) ?: null;
        }

        // Fetch gallery images
        $images = $this->getImages($productId);
        if (empty($images) && !empty($product->thumbnail)) {
            $images = [
                new ProductImage([
                    'id' => 0,
                    'product_id' => $productId,
                    'image_path' => $product->thumbnail,
                    'alt_text' => $product->name,
                    'sort_order' => 0,
                ])
            ];
        }

        // Fetch variants
        $variants = $this->getVariants($productId);

        // Fetch specifications grouped
        $specStmt = $this->getConnection()->prepare(
            "SELECT ps.*, f.name AS field_name, f.field_type, f.unit, g.name AS group_name, g.id AS group_id
             FROM `product_specifications` ps
             JOIN `specification_fields` f ON ps.field_id = f.id
             JOIN `specification_groups` g ON f.group_id = g.id
             WHERE ps.product_id = :pid
             ORDER BY g.sort_order ASC, g.id ASC, f.sort_order ASC, f.id ASC"
        );
        $specStmt->execute(['pid' => $productId]);
        $specRows = $specStmt->fetchAll(PDO::FETCH_ASSOC);

        $specGroups = [];
        foreach ($specRows as $sRow) {
            $gName = $sRow['group_name'] ?: 'Technical Specifications';
            if (!isset($specGroups[$gName])) {
                $specGroups[$gName] = [];
            }
            $specGroups[$gName][] = [
                'field_name' => $sRow['field_name'],
                'value' => $sRow['value'],
                'unit' => $sRow['unit'] ?? '',
                'field_type' => $sRow['field_type'] ?? 'text',
            ];
        }

        // Fetch reviews & rating breakdown
        $reviewRepo = new ReviewRepository();
        $reviews = $reviewRepo->getReviewsForProduct($productId, 50);
        $ratingBreakdown = $reviewRepo->getRatingBreakdown($productId);

        // Fetch inventory info
        $invStmt = $this->getConnection()->prepare("SELECT * FROM `inventory` WHERE product_id = :pid AND variant_id IS NULL LIMIT 1");
        $invStmt->execute(['pid' => $productId]);
        $inventory = $invStmt->fetch(PDO::FETCH_ASSOC) ?: null;

        return [
            'product' => $product,
            'parent_category' => $parentCategory,
            'images' => $images,
            'variants' => $variants,
            'spec_groups' => $specGroups,
            'reviews' => $reviews,
            'rating_breakdown' => $ratingBreakdown,
            'inventory' => $inventory,
        ];
    }

    /**
     * Get published products by category ID.
     */
    public function getByCategory(int $categoryId, int $limit = 8, int $offset = 0): array
    {
        $sql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug, b.name AS brand_name, b.slug AS brand_slug
                FROM `{$this->table}` p
                LEFT JOIN `categories` c ON p.category_id = c.id
                LEFT JOIN `brands` b ON p.brand_id = b.id
                WHERE p.status = 'published' AND p.category_id = :cid
                ORDER BY p.is_featured DESC, p.sales_count DESC, p.id DESC
                LIMIT :limit OFFSET :offset";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->bindValue(':cid', $categoryId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($r) => new Product($r), $rows);
    }

    /**
     * Get related products matching category or brand.
     */
    public function getRelatedProducts(int $productId, ?int $categoryId, ?int $brandId, int $limit = 4): array
    {
        $sql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug, b.name AS brand_name, b.slug AS brand_slug
                FROM `{$this->table}` p
                LEFT JOIN `categories` c ON p.category_id = c.id
                LEFT JOIN `brands` b ON p.brand_id = b.id
                WHERE p.status = 'published' AND p.id != :pid";

        $params = ['pid' => $productId];

        if ($categoryId && $brandId) {
            $sql .= " AND (p.category_id = :cid OR p.brand_id = :bid)";
            $params['cid'] = $categoryId;
            $params['bid'] = $brandId;
        } elseif ($categoryId) {
            $sql .= " AND p.category_id = :cid";
            $params['cid'] = $categoryId;
        } elseif ($brandId) {
            $sql .= " AND p.brand_id = :bid";
            $params['bid'] = $brandId;
        }

        $sql .= " ORDER BY (p.category_id = :cid_match) DESC, p.is_featured DESC, p.sales_count DESC, p.id DESC LIMIT :limit";

        $stmt = $this->getConnection()->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue(':' . $k, $v);
        }
        $stmt->bindValue(':cid_match', $categoryId ?: 0, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Fallback: If less than limit, grab other published products
        if (count($rows) < $limit) {
            $excludeIds = array_merge([$productId], array_column($rows, 'id'));
            $inClause = implode(',', array_map('intval', $excludeIds));
            $needed = $limit - count($rows);

            $fallbackStmt = $this->getConnection()->prepare(
                "SELECT p.*, c.name AS category_name, c.slug AS category_slug, b.name AS brand_name, b.slug AS brand_slug
                 FROM `{$this->table}` p
                 LEFT JOIN `categories` c ON p.category_id = c.id
                 LEFT JOIN `brands` b ON p.brand_id = b.id
                 WHERE p.status = 'published' AND p.id NOT IN ({$inClause})
                 ORDER BY p.sales_count DESC, p.id DESC
                 LIMIT :needed"
            );
            $fallbackStmt->bindValue(':needed', $needed, PDO::PARAM_INT);
            $fallbackStmt->execute();
            $fallbackRows = $fallbackStmt->fetchAll(PDO::FETCH_ASSOC);
            $rows = array_merge($rows, $fallbackRows);
        }

        return array_map(fn($r) => new Product($r), $rows);
    }

    /**
     * Get recommended products for recommendations carousel.
     */
    public function getRecommended(int $limit = 4, array $excludeIds = []): array
    {
        $sql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug, b.name AS brand_name, b.slug AS brand_slug
                FROM `{$this->table}` p
                LEFT JOIN `categories` c ON p.category_id = c.id
                LEFT JOIN `brands` b ON p.brand_id = b.id
                WHERE p.status = 'published'";

        if (!empty($excludeIds)) {
            $inClause = implode(',', array_map('intval', $excludeIds));
            $sql .= " AND p.id NOT IN ({$inClause})";
        }

        $sql .= " ORDER BY p.is_bestseller DESC, p.rating DESC, p.sales_count DESC, p.id DESC LIMIT :limit";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($r) => new Product($r), $rows);
    }

    /**
     * Get published products matching specific category IDs (excluding wishlisted/cart IDs).
     */
    public function getProductsByCategories(array $categoryIds, int $limit = 4, array $excludeIds = []): array
    {
        $categoryIds = array_unique(array_filter(array_map('intval', $categoryIds)));
        if (empty($categoryIds)) {
            return [];
        }

        $catClause = implode(',', $categoryIds);
        $sql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug, b.name AS brand_name, b.slug AS brand_slug
                FROM `{$this->table}` p
                LEFT JOIN `categories` c ON p.category_id = c.id
                LEFT JOIN `brands` b ON p.brand_id = b.id
                WHERE p.status = 'published' AND p.category_id IN ({$catClause})";

        if (!empty($excludeIds)) {
            $inClause = implode(',', array_unique(array_filter(array_map('intval', $excludeIds))));
            if (!empty($inClause)) {
                $sql .= " AND p.id NOT IN ({$inClause})";
            }
        }

        $sql .= " ORDER BY p.is_featured DESC, p.rating DESC, p.sales_count DESC, p.id DESC LIMIT :limit";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        return array_map(fn($r) => new Product($r), $rows);
    }

    /**
     * Atomically increment product views count without locking the entire row.
     */
    public function incrementViews(int $id): void
    {
        try {
            $stmt = $this->getConnection()->prepare("UPDATE `{$this->table}` SET `views_count` = `views_count` + 1 WHERE `id` = :id");
            $stmt->execute([':id' => $id]);
        } catch (\Throwable $e) {
            // Non-blocking passive metric update
        }
    }
}


