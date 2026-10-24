<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Promotion;
use PDO;

class PromotionRepository extends BaseRepository
{
    protected string $table = 'promotions';
    protected ?string $modelClass = Promotion::class;

    /**
     * Get promotions with filtering and aggregated KPI statistics.
     *
     * @param array{search?: string, status?: string} $filters
     * @return array{promotions: array, stats: array<string, int>}
     */
    public function getAllWithStats(array $filters = []): array
    {
        $db = $this->getConnection();

        // 1. Calculate KPI Statistics
        $statsSql = "
            SELECT
                COUNT(*) AS total_promotions,
                SUM(CASE WHEN `status` = 'active' AND NOW() BETWEEN `start_date` AND `end_date` THEN 1 ELSE 0 END) AS active_promotions,
                SUM(CASE WHEN `status` = 'active' AND `start_date` > NOW() THEN 1 ELSE 0 END) AS scheduled_promotions,
                SUM(CASE WHEN `status` = 'active' AND `end_date` < NOW() THEN 1 ELSE 0 END) AS expired_promotions,
                SUM(CASE WHEN `status` = 'inactive' THEN 1 ELSE 0 END) AS inactive_promotions,
                SUM(CASE WHEN `is_flash_sale` = 1 THEN 1 ELSE 0 END) AS flash_sales_count
            FROM `promotions`
        ";
        $statsStmt = $db->query($statsSql);
        $rawStats = $statsStmt->fetch(PDO::FETCH_ASSOC) ?: [];

        $stats = [
            'total_promotions' => (int) ($rawStats['total_promotions'] ?? 0),
            'active_promotions' => (int) ($rawStats['active_promotions'] ?? 0),
            'scheduled_promotions' => (int) ($rawStats['scheduled_promotions'] ?? 0),
            'expired_promotions' => (int) ($rawStats['expired_promotions'] ?? 0),
            'inactive_promotions' => (int) ($rawStats['inactive_promotions'] ?? 0),
            'flash_sales_count' => (int) ($rawStats['flash_sales_count'] ?? 0),
        ];

        // 2. Fetch promotions with assigned products count
        $sql = "
            SELECT 
                p.*,
                COUNT(pp.product_id) AS products_count
            FROM `promotions` p
            LEFT JOIN `promotion_products` pp ON p.id = pp.promotion_id
            WHERE 1=1
        ";
        $params = [];

        // Search filter (name or slug)
        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') {
            $sql .= " AND (p.name LIKE ? OR p.slug LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        // Status tab filter
        $status = strtolower(trim((string) ($filters['status'] ?? 'all')));
        if ($status === 'active') {
            $sql .= " AND p.status = 'active' AND NOW() BETWEEN p.start_date AND p.end_date";
        } elseif ($status === 'scheduled') {
            $sql .= " AND p.status = 'active' AND p.start_date > NOW()";
        } elseif ($status === 'expired') {
            $sql .= " AND p.status = 'active' AND p.end_date < NOW()";
        } elseif ($status === 'inactive') {
            $sql .= " AND p.status = 'inactive'";
        } elseif ($status === 'flash_sale' || $status === 'flash_sales') {
            $sql .= " AND p.is_flash_sale = 1";
        }

        // Discount Type filter (percentage or fixed)
        $discountType = strtolower(trim((string) ($filters['discount_type'] ?? '')));
        if ($discountType === 'percentage' || $discountType === 'fixed') {
            $sql .= " AND p.discount_type = ?";
            $params[] = $discountType;
        }

        // Sorting
        $sort = strtolower(trim((string) ($filters['sort'] ?? 'newest')));
        $orderBy = match ($sort) {
            'oldest' => 'p.created_at ASC',
            'ending_soon' => 'p.end_date ASC',
            'starting_soon' => 'p.start_date ASC',
            'discount_high' => 'p.discount_value DESC',
            'name_asc' => 'p.name ASC',
            default => 'p.created_at DESC',
        };

        $sql .= " GROUP BY p.id ORDER BY {$orderBy}";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

        $now = time();
        $promotions = [];
        foreach ($rows as $row) {
            $promoModel = new Promotion($row);
            $startTs = strtotime((string) $row['start_date']);
            $endTs = strtotime((string) $row['end_date']);

            $isCurrentlyActive = ($row['status'] === 'active') && ($now >= $startTs && $now <= $endTs);
            $isScheduled = ($row['status'] === 'active') && ($startTs > $now);
            $isExpired = ($row['status'] === 'active') && ($endTs < $now);

            $lifecycle = 'inactive';
            if ($row['status'] === 'active') {
                if ($isExpired) {
                    $lifecycle = 'expired';
                } elseif ($isScheduled) {
                    $lifecycle = 'scheduled';
                } else {
                    $lifecycle = 'active';
                }
            }

            $promotions[] = [
                'id' => (int) $row['id'],
                'name' => (string) $row['name'],
                'slug' => (string) $row['slug'],
                'description' => $row['description'],
                'banner_image' => $row['banner_image'],
                'discount_type' => (string) $row['discount_type'],
                'discount_value' => (float) $row['discount_value'],
                'display_discount' => $promoModel->getFormattedDiscount(),
                'start_date' => $row['start_date'],
                'end_date' => $row['end_date'],
                'is_flash_sale' => (bool) $row['is_flash_sale'],
                'status' => (string) $row['status'],
                'products_count' => (int) $row['products_count'],
                'lifecycle_status' => $lifecycle,
                'is_currently_active' => $isCurrentlyActive,
                'is_scheduled' => $isScheduled,
                'is_expired' => $isExpired,
                'created_at' => $row['created_at'],
                'updated_at' => $row['updated_at'],
            ];
        }

        return [
            'promotions' => $promotions,
            'stats' => $stats,
        ];
    }

    /**
     * Find promotion by ID with assigned products.
     */
    public function findById(int $id): ?array
    {
        $db = $this->getConnection();

        $stmt = $db->prepare("SELECT * FROM `promotions` WHERE `id` = ? LIMIT 1");
        $stmt->execute([$id]);
        $promo = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$promo) {
            return null;
        }

        // Fetch assigned product IDs and details
        $prodStmt = $db->prepare("
            SELECT 
                p.id, p.name, p.slug, p.sku, p.price, p.sale_price, p.stock, p.thumbnail,
                pp.custom_discount
            FROM `promotion_products` pp
            JOIN `products` p ON pp.product_id = p.id
            WHERE pp.promotion_id = ?
            ORDER BY p.name ASC
        ");
        $prodStmt->execute([$id]);
        $products = $prodStmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

        $productIds = array_map(fn($p) => (int) $p['id'], $products);

        $promoModel = new Promotion($promo);

        return array_merge($promo, [
            'id' => (int) $promo['id'],
            'discount_value' => (float) $promo['discount_value'],
            'is_flash_sale' => (bool) $promo['is_flash_sale'],
            'display_discount' => $promoModel->getFormattedDiscount(),
            'product_ids' => $productIds,
            'products' => $products,
        ]);
    }

    /**
     * Find promotion by slug.
     */
    public function findBySlug(string $slug): ?array
    {
        $db = $this->getConnection();

        $stmt = $db->prepare("SELECT * FROM `promotions` WHERE `slug` = ? LIMIT 1");
        $stmt->execute([$slug]);
        $promo = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$promo) {
            return null;
        }

        return $this->findById((int) $promo['id']);
    }

    /**
     * Create a new promotion campaign with assigned products.
     *
     * @param array $data
     * @param int[] $productIds
     */
    public function createPromotion(array $data, array $productIds = []): int
    {
        $db = $this->getConnection();

        $name = trim((string) ($data['name'] ?? ''));
        $slug = trim((string) ($data['slug'] ?? ''));
        if ($slug === '') {
            $slug = preg_replace('/[^a-z0-9]+/i', '-', strtolower($name));
            $slug = trim($slug, '-');
        }
        $description = !empty($data['description']) ? trim((string) $data['description']) : null;
        $bannerImage = !empty($data['banner_image']) ? trim((string) $data['banner_image']) : null;
        $discountType = ($data['discount_type'] ?? 'percentage') === 'fixed' ? 'fixed' : 'percentage';
        $discountValue = max(0.00, (float) ($data['discount_value'] ?? 0.00));
        $startDate = !empty($data['start_date']) ? date('Y-m-d H:i:s', strtotime((string) $data['start_date'])) : date('Y-m-d H:i:s');
        $endDate = !empty($data['end_date']) ? date('Y-m-d H:i:s', strtotime((string) $data['end_date'])) : date('Y-m-d H:i:s', strtotime('+7 days'));
        $alertBeforeEndAt = !empty($data['alert_before_end_at']) ? date('Y-m-d H:i:s', strtotime((string) $data['alert_before_end_at'])) : null;
        $isFlashSale = !empty($data['is_flash_sale']) ? 1 : 0;
        $status = ($data['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active';

        $db->beginTransaction();
        try {
            $stmt = $db->prepare("
                INSERT INTO `promotions` (
                    `name`, `slug`, `description`, `banner_image`,
                    `discount_type`, `discount_value`, `start_date`, `end_date`,
                    `alert_before_end_at`, `is_flash_sale`, `status`, `created_at`, `updated_at`
                ) VALUES (
                    ?, ?, ?, ?,
                    ?, ?, ?, ?,
                    ?, ?, ?, NOW(), NOW()
                )
            ");
            $stmt->execute([
                $name,
                $slug,
                $description,
                $bannerImage,
                $discountType,
                $discountValue,
                $startDate,
                $endDate,
                $alertBeforeEndAt,
                $isFlashSale,
                $status,
            ]);

            $promotionId = (int) $db->lastInsertId();

            // Link products
            if (!empty($productIds)) {
                $insertProd = $db->prepare("
                    INSERT INTO `promotion_products` (`promotion_id`, `product_id`, `created_at`)
                    VALUES (?, ?, NOW())
                ");
                foreach (array_unique($productIds) as $pid) {
                    $insertProd->execute([$promotionId, (int) $pid]);
                }
            }

            $db->commit();
            return $promotionId;
        } catch (\Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    /**
     * Update an existing promotion campaign and sync product assignments.
     *
     * @param int $id
     * @param array $data
     * @param int[] $productIds
     */
    public function updatePromotion(int $id, array $data, array $productIds = []): bool
    {
        $db = $this->getConnection();

        $name = trim((string) ($data['name'] ?? ''));
        $slug = trim((string) ($data['slug'] ?? ''));
        if ($slug === '') {
            $slug = preg_replace('/[^a-z0-9]+/i', '-', strtolower($name));
            $slug = trim($slug, '-');
        }
        $description = !empty($data['description']) ? trim((string) $data['description']) : null;
        $bannerImage = !empty($data['banner_image']) ? trim((string) $data['banner_image']) : null;
        $discountType = ($data['discount_type'] ?? 'percentage') === 'fixed' ? 'fixed' : 'percentage';
        $discountValue = max(0.00, (float) ($data['discount_value'] ?? 0.00));
        $startDate = !empty($data['start_date']) ? date('Y-m-d H:i:s', strtotime((string) $data['start_date'])) : date('Y-m-d H:i:s');
        $endDate = !empty($data['end_date']) ? date('Y-m-d H:i:s', strtotime((string) $data['end_date'])) : date('Y-m-d H:i:s', strtotime('+7 days'));
        $alertBeforeEndAt = !empty($data['alert_before_end_at']) ? date('Y-m-d H:i:s', strtotime((string) $data['alert_before_end_at'])) : null;
        $isFlashSale = !empty($data['is_flash_sale']) ? 1 : 0;
        $status = ($data['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active';

        $db->beginTransaction();
        try {
            $stmt = $db->prepare("
                UPDATE `promotions` SET
                    `name` = ?,
                    `slug` = ?,
                    `description` = ?,
                    `banner_image` = ?,
                    `discount_type` = ?,
                    `discount_value` = ?,
                    `start_date` = ?,
                    `end_date` = ?,
                    `alert_before_end_at` = ?,
                    `is_flash_sale` = ?,
                    `status` = ?,
                    `updated_at` = NOW()
                WHERE `id` = ?
            ");
            $stmt->execute([
                $name,
                $slug,
                $description,
                $bannerImage,
                $discountType,
                $discountValue,
                $startDate,
                $endDate,
                $alertBeforeEndAt,
                $isFlashSale,
                $status,
                $id,
            ]);

            // Sync assigned products: remove old, add new
            $deleteStmt = $db->prepare("DELETE FROM `promotion_products` WHERE `promotion_id` = ?");
            $deleteStmt->execute([$id]);

            if (!empty($productIds)) {
                $insertProd = $db->prepare("
                    INSERT INTO `promotion_products` (`promotion_id`, `product_id`, `created_at`)
                    VALUES (?, ?, NOW())
                ");
                foreach (array_unique($productIds) as $pid) {
                    $insertProd->execute([$id, (int) $pid]);
                }
            }

            $db->commit();
            return true;
        } catch (\Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    /**
     * Delete promotion campaign by ID, unlink banner image file, and cascade delete product links.
     */
    public function deletePromotion(int $id): bool
    {
        $db = $this->getConnection();

        // 1. Fetch promotion to check for uploaded banner image
        $stmt = $db->prepare("SELECT `banner_image` FROM `promotions` WHERE `id` = ? LIMIT 1");
        $stmt->execute([$id]);
        $img = $stmt->fetchColumn();
        if ($img) {
            $imgStr = (string) $img;
            if (!str_starts_with($imgStr, 'http://') && !str_starts_with($imgStr, 'https://')) {
                $imgPath = ROOT_PATH . '/public/' . ltrim($imgStr, '/');
                if (file_exists($imgPath) && is_file($imgPath)) {
                    @unlink($imgPath);
                }
            }
        }

        // 2. Remove promotion products linkages
        try {
            $db->prepare("DELETE FROM `promotion_products` WHERE `promotion_id` = ?")->execute([$id]);
        } catch (\Throwable $e) {}

        // 3. Delete the promotion row
        $delStmt = $db->prepare("DELETE FROM `promotions` WHERE `id` = ?");
        return $delStmt->execute([$id]);
    }

    /**
     * Toggle promotion status between active and inactive.
     */
    public function toggleStatus(int $id): bool
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("
            UPDATE `promotions`
            SET `status` = CASE WHEN `status` = 'active' THEN 'inactive' ELSE 'active' END,
                `updated_at` = NOW()
            WHERE `id` = ?
        ");
        return $stmt->execute([$id]);
    }

    /**
     * Get all active promotions running right now.
     */
    public function getActivePromotions(): array
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("
            SELECT * FROM `promotions`
            WHERE `status` = 'active'
              AND NOW() BETWEEN `start_date` AND `end_date`
            ORDER BY `is_flash_sale` DESC, `created_at` DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    /**
     * Check if a product has an active promotion campaign running.
     */
    public function getActivePromotionForProduct(int $productId): ?array
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("
            SELECT p.*, pp.custom_discount
            FROM `promotions` p
            JOIN `promotion_products` pp ON p.id = pp.promotion_id
            WHERE pp.product_id = ?
              AND p.status = 'active'
              AND NOW() BETWEEN p.start_date AND p.end_date
            ORDER BY p.is_flash_sale DESC, p.discount_value DESC
            LIMIT 1
        ");
        $stmt->execute([$productId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    /**
     * Get all active products for promotion selection form.
     */
    public function getAllActiveProductsForSelection(): array
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("
            SELECT 
                p.id, p.name, p.slug, p.sku, p.price, p.sale_price, p.stock, p.thumbnail,
                c.name AS category_name
            FROM `products` p
            LEFT JOIN `categories` c ON p.category_id = c.id
            WHERE p.status = 'published'
            ORDER BY p.name ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    /**
     * Calculate promotional discounted price given regular price and promotion record.
     */
    public function calculatePromotionalPrice(float $regularPrice, array $promo): float
    {
        $discountType = $promo['discount_type'] ?? 'percentage';
        $discountValue = (float) ($promo['custom_discount'] ?? ($promo['discount_value'] ?? 0));

        if ($discountType === 'percentage') {
            $effective = $regularPrice * (1 - ($discountValue / 100));
        } else {
            $effective = $regularPrice - $discountValue;
        }

        return max(0.00, round($effective, 2));
    }

    /**
     * Get all active promotions with their enrolled products for storefront.
     */
    public function getActivePromotionsWithProducts(int $limit = 10): array
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("
            SELECT * FROM `promotions`
            WHERE `status` = 'active'
              AND NOW() BETWEEN `start_date` AND `end_date`
            ORDER BY `is_flash_sale` DESC, `created_at` DESC
            LIMIT ?
        ");
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        $promotions = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

        foreach ($promotions as &$promo) {
            $promoId = (int) $promo['id'];
            $now = time();
            $endTime = strtotime($promo['end_date']);
            $promo['seconds_remaining'] = max(0, $endTime - $now);

            $prodStmt = $db->prepare("
                SELECT 
                    p.id, p.name, p.slug, p.sku, p.price, p.sale_price, p.stock, p.thumbnail,
                    p.rating, p.reviews_count, p.is_featured, p.is_bestseller,
                    c.name AS category_name, c.slug AS category_slug,
                    b.name AS brand_name,
                    pp.custom_discount
                FROM `promotion_products` pp
                JOIN `products` p ON pp.product_id = p.id
                LEFT JOIN `categories` c ON p.category_id = c.id
                LEFT JOIN `brands` b ON p.brand_id = b.id
                WHERE pp.promotion_id = ?
                  AND p.status = 'published'
                ORDER BY p.sales_count DESC, p.id DESC
            ");
            $prodStmt->execute([$promoId]);
            $rawProducts = $prodStmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

            $products = [];
            foreach ($rawProducts as $prod) {
                $regularPrice = (float) $prod['price'];
                $promoPrice = $this->calculatePromotionalPrice($regularPrice, array_merge($promo, [
                    'custom_discount' => $prod['custom_discount']
                ]));
                $savings = max(0.00, round($regularPrice - $promoPrice, 2));
                $discountPct = $regularPrice > 0 ? (int) round(($savings / $regularPrice) * 100) : 0;

                $prod['promo_price'] = $promoPrice;
                $prod['savings'] = $savings;
                $prod['discount_pct'] = $discountPct;
                $prod['promotion_name'] = $promo['name'];
                $prod['is_flash_sale'] = (bool) $promo['is_flash_sale'];
                $products[] = $prod;
            }
            $promo['products'] = $products;
        }
        unset($promo);

        return $promotions;
    }

    /**
     * Get a single active promotion with its enrolled products by unique slug.
     */
    public function getActivePromotionBySlug(string $slug): ?array
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("
            SELECT * FROM `promotions`
            WHERE `slug` = ?
              AND `status` = 'active'
              AND NOW() BETWEEN `start_date` AND `end_date`
            LIMIT 1
        ");
        $stmt->execute([$slug]);
        $promo = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$promo) {
            return null;
        }

        $promoId = (int) $promo['id'];
        $now = time();
        $endTime = strtotime($promo['end_date']);
        $promo['seconds_remaining'] = max(0, $endTime - $now);

        $prodStmt = $db->prepare("
            SELECT 
                p.id, p.name, p.slug, p.sku, p.price, p.sale_price, p.stock, p.thumbnail,
                p.rating, p.reviews_count, p.is_featured, p.is_bestseller,
                c.name AS category_name, c.slug AS category_slug,
                b.name AS brand_name,
                pp.custom_discount
            FROM `promotion_products` pp
            JOIN `products` p ON pp.product_id = p.id
            LEFT JOIN `categories` c ON p.category_id = c.id
            LEFT JOIN `brands` b ON p.brand_id = b.id
            WHERE pp.promotion_id = ?
              AND p.status = 'published'
            ORDER BY p.sales_count DESC, p.id DESC
        ");
        $prodStmt->execute([$promoId]);
        $rawProducts = $prodStmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

        $products = [];
        foreach ($rawProducts as $prod) {
            $regularPrice = (float) $prod['price'];
            $promoPrice = $this->calculatePromotionalPrice($regularPrice, array_merge($promo, [
                'custom_discount' => $prod['custom_discount']
            ]));
            $savings = max(0.00, round($regularPrice - $promoPrice, 2));
            $discountPct = $regularPrice > 0 ? (int) round(($savings / $regularPrice) * 100) : 0;

            $prod['promo_price'] = $promoPrice;
            $prod['savings'] = $savings;
            $prod['discount_pct'] = $discountPct;
            $prod['promotion_name'] = $promo['name'];
            $prod['is_flash_sale'] = (bool) $promo['is_flash_sale'];
            $products[] = $prod;
        }
        $promo['products'] = $products;

        return $promo;
    }

    /**
     * Batch lookup: Get active promotions map for an array of product IDs.
     *
     * @param int[] $productIds
     * @return array<int, array> Map of productId => promotionDetails
     */
    public function getActivePromotionMapForProducts(array $productIds): array
    {
        if (empty($productIds)) {
            return [];
        }

        $db = $this->getConnection();
        $placeholders = implode(',', array_fill(0, count($productIds), '?'));
        $stmt = $db->prepare("
            SELECT 
                p.id AS promotion_id, p.name AS promotion_name, p.slug AS promotion_slug,
                p.discount_type, p.discount_value, p.is_flash_sale, p.end_date,
                pp.product_id, pp.custom_discount
            FROM `promotions` p
            JOIN `promotion_products` pp ON p.id = pp.promotion_id
            WHERE pp.product_id IN ({$placeholders})
              AND p.status = 'active'
              AND NOW() BETWEEN p.start_date AND p.end_date
            ORDER BY p.is_flash_sale DESC, p.discount_value DESC
        ");
        $stmt->execute(array_values($productIds));
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

        $map = [];
        foreach ($rows as $row) {
            $pid = (int) $row['product_id'];
            if (!isset($map[$pid])) {
                $map[$pid] = $row;
            }
        }

        return $map;
    }

    /**
     * Get upcoming / scheduled promotions for storefront awareness.
     */
    public function getUpcomingPromotions(int $limit = 4): array
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("
            SELECT * FROM `promotions`
            WHERE `status` = 'active'
              AND `start_date` > NOW()
            ORDER BY `start_date` ASC
            LIMIT ?
        ");
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    /**
     * Retrieve all currently active flash sales, promotional campaigns, and coupons for the storefront marquee announcement ticker.
     *
     * @return array<int, array{type: string, badge: string, title: string, discount_text: string, code: ?string, link: string, end_date: ?string}>
     */
    public function getActiveOffersForTicker(): array
    {
        $db = $this->getConnection();
        $offers = [];

        try {
            // 1. Fetch active promotions & flash sales
            $promoStmt = $db->query("
                SELECT `id`, `name`, `slug`, `discount_type`, `discount_value`, `is_flash_sale`, `end_date`
                FROM `promotions`
                WHERE `status` = 'active'
                  AND NOW() BETWEEN `start_date` AND `end_date`
                ORDER BY `is_flash_sale` DESC, `id` DESC
                LIMIT 10
            ");
            $promos = $promoStmt ? ($promoStmt->fetchAll(PDO::FETCH_ASSOC) ?: []) : [];
            foreach ($promos as $p) {
                $isFlash = !empty($p['is_flash_sale']);
                $val = (float) $p['discount_value'];
                $discText = $p['discount_type'] === 'percentage' 
                    ? (int) $val . '% OFF' 
                    : '৳' . number_format($val) . ' OFF';
                $offers[] = [
                    'type' => $isFlash ? 'flash_sale' : 'promotion',
                    'badge' => $isFlash ? '⚡ FLASH SALE' : '🔥 SPECIAL PROMO',
                    'title' => (string) $p['name'],
                    'discount_text' => $discText,
                    'code' => null,
                    'link' => '/deals',
                    'end_date' => $p['end_date'],
                ];
            }

            // 2. Fetch active usable coupons
            $couponStmt = $db->query("
                SELECT `id`, `code`, `discount_type`, `discount_amount`, `min_order_amount`, `end_date`
                FROM `coupons`
                WHERE `status` = 'active'
                  AND (`start_date` IS NULL OR `start_date` <= NOW())
                  AND (`end_date` IS NULL OR `end_date` >= NOW())
                  AND (`usage_limit` IS NULL OR `used_count` < `usage_limit`)
                ORDER BY `id` DESC
                LIMIT 10
            ");
            $coupons = $couponStmt ? ($couponStmt->fetchAll(PDO::FETCH_ASSOC) ?: []) : [];
            foreach ($coupons as $c) {
                $cVal = (float) $c['discount_amount'];
                $cDiscText = $c['discount_type'] === 'percentage' 
                    ? (int) $cVal . '% OFF' 
                    : '৳' . number_format($cVal) . ' OFF';
                $minOrder = (float) ($c['min_order_amount'] ?? 0);
                $subText = $minOrder > 0 ? " on orders over ৳" . number_format($minOrder) : "";
                $offers[] = [
                    'type' => 'coupon',
                    'badge' => '🏷️ VOUCHER CODE',
                    'title' => 'Coupon ' . strtoupper((string) $c['code']),
                    'discount_text' => $cDiscText . $subText,
                    'code' => strtoupper((string) $c['code']),
                    'link' => '/shop',
                    'end_date' => $c['end_date'],
                ];
            }
        } catch (\Throwable $e) {
            $offers = [];
        }

        return $offers;
    }
}
