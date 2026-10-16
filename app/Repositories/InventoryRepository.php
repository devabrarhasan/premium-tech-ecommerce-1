<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Inventory;
use App\Models\InventoryLog;
use PDO;

class InventoryRepository extends BaseRepository
{
    protected string $table = 'inventory';
    protected ?string $modelClass = Inventory::class;

    /**
     * Get inventory items joined with products and categories.
     */
    public function getAllWithProducts(array $filters = [], int $limit = 20, int $offset = 0): array
    {
        $sql = "SELECT i.*, 
                       p.name AS product_name, 
                       p.slug AS product_slug, 
                       p.thumbnail AS product_thumbnail, 
                       p.price AS product_price,
                       p.status AS product_status,
                       c.name AS category_name,
                       pv.name AS variant_name
                FROM `{$this->table}` i
                JOIN `products` p ON i.product_id = p.id
                LEFT JOIN `categories` c ON p.category_id = c.id
                LEFT JOIN `product_variants` pv ON i.variant_id = pv.id
                WHERE p.status != 'archived'";
        $params = [];

        if (!empty($filters['search'])) {
            $sql .= " AND (p.name LIKE :search_name OR i.sku LIKE :search_sku)";
            $term = '%' . $filters['search'] . '%';
            $params['search_name'] = $term;
            $params['search_sku'] = $term;
        }

        if (!empty($filters['status'])) {
            $sql .= " AND i.status = :status";
            $params['status'] = $filters['status'];
        }

        if (!empty($filters['category_id']) && is_numeric($filters['category_id'])) {
            $sql .= " AND p.category_id = :category_id";
            $params['category_id'] = (int) $filters['category_id'];
        }

        $sort = $filters['sort'] ?? 'priority';
        $sql .= match ($sort) {
            'stock_asc' => " ORDER BY i.quantity ASC",
            'stock_desc' => " ORDER BY i.quantity DESC",
            'name_asc' => " ORDER BY p.name ASC",
            'sku_asc' => " ORDER BY i.sku ASC",
            'updated_desc' => " ORDER BY i.updated_at DESC",
            // Priority: Out of stock first, then low stock, then in stock
            default => " ORDER BY CASE i.status 
                                     WHEN 'out_of_stock' THEN 1 
                                     WHEN 'low_stock' THEN 2 
                                     ELSE 3 
                                   END ASC, i.quantity ASC",
        };

        $sql .= " LIMIT {$limit} OFFSET {$offset}";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => new Inventory($row), $rows);
    }

    /**
     * Count total inventory records matching filters.
     */
    public function countTotal(array $filters = []): int
    {
        $sql = "SELECT COUNT(*)
                FROM `{$this->table}` i
                JOIN `products` p ON i.product_id = p.id
                WHERE p.status != 'archived'";
        $params = [];

        if (!empty($filters['search'])) {
            $sql .= " AND (p.name LIKE :search_name OR i.sku LIKE :search_sku)";
            $term = '%' . $filters['search'] . '%';
            $params['search_name'] = $term;
            $params['search_sku'] = $term;
        }

        if (!empty($filters['status'])) {
            $sql .= " AND i.status = :status";
            $params['status'] = $filters['status'];
        }

        if (!empty($filters['category_id']) && is_numeric($filters['category_id'])) {
            $sql .= " AND p.category_id = :category_id";
            $params['category_id'] = (int) $filters['category_id'];
        }

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Aggregate summary metrics for the Inventory Dashboard.
     */
    public function getStockStats(): array
    {
        $sql = "SELECT 
                    COUNT(*) AS total_items,
                    COALESCE(SUM(CASE WHEN i.status = 'in_stock' THEN 1 ELSE 0 END), 0) AS in_stock_count,
                    COALESCE(SUM(CASE WHEN i.status = 'low_stock' THEN 1 ELSE 0 END), 0) AS low_stock_count,
                    COALESCE(SUM(CASE WHEN i.status = 'out_of_stock' THEN 1 ELSE 0 END), 0) AS out_of_stock_count,
                    COALESCE(SUM(i.quantity), 0) AS total_units
                FROM `{$this->table}` i
                JOIN `products` p ON i.product_id = p.id
                WHERE p.status != 'archived'";

        $stmt = $this->getConnection()->query($sql);
        $stats = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

        return [
            'total_items' => (int) ($stats['total_items'] ?? 0),
            'in_stock_count' => (int) ($stats['in_stock_count'] ?? 0),
            'low_stock_count' => (int) ($stats['low_stock_count'] ?? 0),
            'out_of_stock_count' => (int) ($stats['out_of_stock_count'] ?? 0),
            'total_units' => (int) ($stats['total_units'] ?? 0),
        ];
    }

    /**
     * Find inventory record for a product (and optional variant).
     */
    public function findByProductId(int $productId, ?int $variantId = null): ?Inventory
    {
        $sql = "SELECT i.*, 
                       p.name AS product_name, 
                       p.slug AS product_slug, 
                       p.thumbnail AS product_thumbnail, 
                       p.price AS product_price,
                       c.name AS category_name,
                       pv.name AS variant_name
                FROM `{$this->table}` i
                JOIN `products` p ON i.product_id = p.id
                LEFT JOIN `categories` c ON p.category_id = c.id
                LEFT JOIN `product_variants` pv ON i.variant_id = pv.id
                WHERE i.product_id = :pid";
        $params = ['pid' => $productId];

        if ($variantId !== null) {
            $sql .= " AND i.variant_id = :vid";
            $params['vid'] = $variantId;
        } else {
            $sql .= " AND i.variant_id IS NULL";
        }

        $sql .= " LIMIT 1";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            // Lazy initialization: product may not have an inventory row yet
            $this->ensureInventoryExists($productId, $variantId);
            $stmt->execute($params);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$row) {
                return null;
            }
        }

        return new Inventory($row);
    }

    /**
     * Ensure an inventory row exists for a product.
     */
    public function ensureInventoryExists(int $productId, ?int $variantId = null): void
    {
        $pStmt = $this->getConnection()->prepare("SELECT * FROM `products` WHERE id = :pid LIMIT 1");
        $pStmt->execute(['pid' => $productId]);
        $prod = $pStmt->fetch(PDO::FETCH_ASSOC);

        if (!$prod) {
            return;
        }

        $sku = (string) $prod['sku'];
        $defaultThreshold = function_exists('setting') ? (int) setting('default_stock_threshold', 5) : 5;
        $threshold = (int) ($prod['low_stock_threshold'] ?? ($defaultThreshold > 0 ? $defaultThreshold : 5));

        if ($variantId !== null) {
            $vStmt = $this->getConnection()->prepare("SELECT * FROM `product_variants` WHERE id = :vid LIMIT 1");
            $vStmt->execute(['vid' => $variantId]);
            $variant = $vStmt->fetch(PDO::FETCH_ASSOC);
            if ($variant) {
                $sku = (string) $variant['sku'];
                $qty = (int) $variant['stock'];
            }
        }

        $status = 'in_stock';
        if ($qty <= 0) {
            $status = 'out_of_stock';
        } elseif ($qty <= $threshold) {
            $status = 'low_stock';
        }

        $ins = $this->getConnection()->prepare(
            "INSERT INTO `{$this->table}` (`product_id`, `variant_id`, `sku`, `quantity`, `low_stock_threshold`, `status`)
             VALUES (:pid, :vid, :sku, :qty, :threshold, :status)
             ON DUPLICATE KEY UPDATE `quantity` = :qty2, `status` = :status2"
        );
        $ins->execute([
            'pid' => $productId,
            'vid' => $variantId,
            'sku' => $sku,
            'qty' => $qty,
            'threshold' => $threshold,
            'status' => $status,
            'qty2' => $qty,
            'status2' => $status,
        ]);
    }

    /**
     * Atomically adjust stock, synchronize product/variant stock, and write audit log.
     */
    public function adjustStock(
        int $productId,
        int $quantityChange,
        string $changeType,
        string $reason,
        ?int $adminId = null,
        ?int $variantId = null
    ): array {
        $db = $this->getConnection();
        $db->beginTransaction();

        try {
            $inv = $this->findByProductId($productId, $variantId);
            if (!$inv) {
                throw new \RuntimeException("Inventory item for product #{$productId} not found.");
            }

            $prevQuantity = (int) $inv->quantity;
            $newQuantity = $prevQuantity + $quantityChange;

            if ($newQuantity < 0) {
                $newQuantity = 0;
            }

            $defaultThreshold = function_exists('setting') ? (int) setting('default_stock_threshold', 5) : 5;
            $threshold = (int) ($inv->low_stock_threshold ?? ($defaultThreshold > 0 ? $defaultThreshold : 5));
            $newStatus = 'in_stock';
            if ($newQuantity <= 0) {
                $newStatus = 'out_of_stock';
            } elseif ($newQuantity <= $threshold) {
                $newStatus = 'low_stock';
            }

            // 1. Update Inventory Table
            $updInv = $db->prepare(
                "UPDATE `{$this->table}` 
                 SET `quantity` = :qty, `status` = :status, `updated_at` = NOW() 
                 WHERE `id` = :id"
            );
            $updInv->execute([
                'qty' => $newQuantity,
                'status' => $newStatus,
                'id' => $inv->id,
            ]);

            // 2. Synchronize products.stock (and variant stock)
            if ($variantId === null) {
                $updProd = $db->prepare("UPDATE `products` SET `stock` = :qty WHERE `id` = :pid");
                $updProd->execute(['qty' => $newQuantity, 'pid' => $productId]);
            } else {
                $updVar = $db->prepare("UPDATE `product_variants` SET `stock` = :qty WHERE `id` = :vid");
                $updVar->execute(['qty' => $newQuantity, 'vid' => $variantId]);

                // Also recalculate product total stock as sum of variants
                $sumStmt = $db->prepare("SELECT SUM(stock) FROM `product_variants` WHERE `product_id` = :pid");
                $sumStmt->execute(['pid' => $productId]);
                $totalVarStock = (int) $sumStmt->fetchColumn();

                $updProd = $db->prepare("UPDATE `products` SET `stock` = :qty WHERE `id` = :pid");
                $updProd->execute(['qty' => $totalVarStock, 'pid' => $productId]);
            }

            // 3. Record in inventory_logs
            $logStmt = $db->prepare(
                "INSERT INTO `inventory_logs` (`product_id`, `variant_id`, `admin_id`, `change_type`, `quantity_change`, `previous_stock`, `current_stock`, `reason`)
                 VALUES (:pid, :vid, :aid, :ctype, :diff, :prev, :curr, :reason)"
            );
            $logStmt->execute([
                'pid' => $productId,
                'vid' => $variantId,
                'aid' => $adminId,
                'ctype' => $changeType,
                'diff' => $quantityChange,
                'prev' => $prevQuantity,
                'curr' => $newQuantity,
                'reason' => $reason,
            ]);

            $db->commit();

            return [
                'previous_stock' => $prevQuantity,
                'new_stock' => $newQuantity,
                'quantity_change' => $quantityChange,
                'status' => $newStatus,
            ];
        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Set stock to an exact absolute quantity.
     */
    public function setAbsoluteStock(
        int $productId,
        int $newQuantity,
        string $reason,
        ?int $adminId = null,
        ?int $variantId = null
    ): array {
        $inv = $this->findByProductId($productId, $variantId);
        $current = $inv ? (int) $inv->quantity : 0;
        $diff = $newQuantity - $current;
        $changeType = ($diff >= 0) ? 'restock' : 'adjustment';

        return $this->adjustStock($productId, $diff, $changeType, $reason, $adminId, $variantId);
    }

    /**
     * Update low stock threshold and re-evaluate status.
     */
    public function updateThreshold(int $productId, int $newThreshold, ?int $variantId = null): bool
    {
        $inv = $this->findByProductId($productId, $variantId);
        if (!$inv) {
            return false;
        }

        $qty = (int) $inv->quantity;
        $status = 'in_stock';
        if ($qty <= 0) {
            $status = 'out_of_stock';
        } elseif ($qty <= $newThreshold) {
            $status = 'low_stock';
        }

        $upd = $this->getConnection()->prepare(
            "UPDATE `{$this->table}` 
             SET `low_stock_threshold` = :threshold, `status` = :status 
             WHERE `product_id` = :pid AND (variant_id " . ($variantId === null ? "IS NULL" : "= :vid") . ")"
        );
        $params = [
            'threshold' => $newThreshold,
            'status' => $status,
            'pid' => $productId,
        ];
        if ($variantId !== null) {
            $params['vid'] = $variantId;
        }

        $result = $upd->execute($params);

        // Sync with products table threshold
        if ($variantId === null) {
            $this->getConnection()->prepare(
                "UPDATE `products` SET `low_stock_threshold` = :threshold WHERE id = :pid"
            )->execute(['threshold' => $newThreshold, 'pid' => $productId]);
        }

        return $result;
    }

    /**
     * Get stock audit trail / history logs.
     */
    public function getLogs(array $filters = [], int $limit = 20, int $offset = 0): array
    {
        $sql = "SELECT l.*, 
                       p.name AS product_name, 
                       p.sku AS sku,
                       pv.name AS variant_name,
                       a.name AS admin_name
                FROM `inventory_logs` l
                JOIN `products` p ON l.product_id = p.id
                LEFT JOIN `admins` a ON l.admin_id = a.id
                LEFT JOIN `product_variants` pv ON l.variant_id = pv.id
                WHERE 1=1";
        $params = [];

        if (!empty($filters['product_id']) && is_numeric($filters['product_id'])) {
            $sql .= " AND l.product_id = :pid";
            $params['pid'] = (int) $filters['product_id'];
        }

        if (!empty($filters['change_type'])) {
            $sql .= " AND l.change_type = :ctype";
            $params['ctype'] = $filters['change_type'];
        }

        if (!empty($filters['search'])) {
            $sql .= " AND (p.name LIKE :search_pname OR p.sku LIKE :search_psku OR l.reason LIKE :search_reason)";
            $term = '%' . $filters['search'] . '%';
            $params['search_pname'] = $term;
            $params['search_psku'] = $term;
            $params['search_reason'] = $term;
        }

        $sql .= " ORDER BY l.created_at DESC, l.id DESC LIMIT {$limit} OFFSET {$offset}";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => new InventoryLog($row), $rows);
    }

    /**
     * Count total audit logs matching filters.
     */
    public function countLogs(array $filters = []): int
    {
        $sql = "SELECT COUNT(*)
                FROM `inventory_logs` l
                JOIN `products` p ON l.product_id = p.id
                WHERE 1=1";
        $params = [];

        if (!empty($filters['product_id']) && is_numeric($filters['product_id'])) {
            $sql .= " AND l.product_id = :pid";
            $params['pid'] = (int) $filters['product_id'];
        }

        if (!empty($filters['change_type'])) {
            $sql .= " AND l.change_type = :ctype";
            $params['ctype'] = $filters['change_type'];
        }

        if (!empty($filters['search'])) {
            $sql .= " AND (p.name LIKE :search_pname OR p.sku LIKE :search_psku OR l.reason LIKE :search_reason)";
            $term = '%' . $filters['search'] . '%';
            $params['search_pname'] = $term;
            $params['search_psku'] = $term;
            $params['search_reason'] = $term;
        }

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }
}
