<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Core\Session;
use App\Models\Inventory;
use App\Repositories\InventoryRepository;
use App\Repositories\ProductRepository;
use App\Services\Mail\MailService;
use App\Validators\Validator;

class InventoryService extends BaseService
{
    private InventoryRepository $inventoryRepository;
    private ProductRepository $productRepository;
    private MailService $mailService;

    public function __construct(
        ?InventoryRepository $inventoryRepository = null,
        ?ProductRepository $productRepository = null,
        ?MailService $mailService = null
    ) {
        $this->inventoryRepository = $inventoryRepository ?? new InventoryRepository();
        $this->productRepository = $productRepository ?? new ProductRepository();
        $this->mailService = $mailService ?? new MailService();
    }

    /**
     * Get stock overview KPI statistics.
     */
    public function getStockStats(): array
    {
        return $this->inventoryRepository->getStockStats();
    }

    /**
     * List inventory items with filters and pagination.
     */
    public function listInventory(array $filters = [], int $limit = 20, int $offset = 0): array
    {
        $items = $this->inventoryRepository->getAllWithProducts($filters, $limit, $offset);
        $total = $this->inventoryRepository->countTotal($filters);
        $stats = $this->getStockStats();

        return [
            'items' => $items,
            'total' => $total,
            'stats' => $stats,
        ];
    }

    /**
     * Get a specific inventory item.
     */
    public function getItem(int $productId, ?int $variantId = null): ?Inventory
    {
        return $this->inventoryRepository->findByProductId($productId, $variantId);
    }

    /**
     * Perform stock adjustment (add, subtract, or set exact).
     */
    public function adjustStock(int $productId, array $data, ?int $adminId = null): array
    {
        $product = $this->productRepository->find($productId);
        if (!$product) {
            return $this->error('Product not found.', 404);
        }

        $variantId = !empty($data['variant_id']) && is_numeric($data['variant_id']) ? (int) $data['variant_id'] : null;

        $validator = Validator::make($data, [
            'adjustment_type' => 'required',
            'amount' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return $this->error('Validation failed.', 422, $validator->errors());
        }

        $type = $data['adjustment_type']; // 'add', 'subtract', 'set'
        $amount = (int) $data['amount'];
        $reason = !empty($data['reason']) ? trim((string) $data['reason']) : 'Manual inventory update';

        if ($amount < 0) {
            return $this->error('Adjustment amount must be a positive integer.', 422);
        }

        $inv = $this->inventoryRepository->findByProductId($productId, $variantId);
        $currentStock = $inv ? (int) $inv->quantity : (int) $product->stock;

        $quantityChange = 0;
        $changeType = 'adjustment';

        switch ($type) {
            case 'add':
                $quantityChange = $amount;
                $changeType = 'restock';
                break;
            case 'subtract':
                if ($amount > $currentStock) {
                    return $this->error("Cannot subtract {$amount} units. Current stock is only {$currentStock}.", 422);
                }
                $quantityChange = -$amount;
                $changeType = 'adjustment';
                break;
            case 'set':
                $quantityChange = $amount - $currentStock;
                $changeType = ($quantityChange >= 0) ? 'restock' : 'adjustment';
                break;
            default:
                return $this->error("Invalid adjustment type '{$type}'. Allowed: add, subtract, set.", 422);
        }

        try {
            $result = $this->inventoryRepository->adjustStock(
                $productId,
                $quantityChange,
                $changeType,
                $reason,
                $adminId,
                $variantId
            );

            $this->logAdminAction(
                $adminId,
                'adjust_stock',
                $productId,
                "Stock adjusted by {$quantityChange} units ({$result['previous_stock']} -> {$result['new_stock']}). Reason: {$reason}"
            );

            // Check if stock has reached or dropped below threshold (PRD Section 103)
            $lowThreshold = (int) ($result['item']->low_stock_threshold ?? 5);
            if ($result['new_stock'] <= $lowThreshold) {
                try {
                    $this->mailService->sendAdminLowStock([[
                        'name' => (string) $product->name,
                        'sku' => (string) ($result['item']->sku ?? 'N/A'),
                        'quantity' => (int) $result['new_stock'],
                        'low_stock_threshold' => $lowThreshold,
                    ]]);
                } catch (\Throwable $mailErr) {
                    // Non-blocking
                }
            }

            return $this->success(
                $result,
                "Stock updated successfully to {$result['new_stock']} units."
            );
        } catch (\Throwable $e) {
            return $this->error('Failed to update inventory: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Scan and dispatch consolidated low stock alert for all items currently below threshold.
     */
    public function sendLowStockAlerts(): int
    {
        $lowItems = $this->inventoryRepository->getAllWithProducts(['status' => 'low_stock'], 50, 0);
        if (empty($lowItems)) {
            return 0;
        }

        $payload = array_map(function ($item) {
            $isArr = is_array($item);
            return [
                'name' => $isArr ? ($item['product_name'] ?? 'Product') : ($item->product_name ?? 'Product'),
                'sku' => $isArr ? ($item['sku'] ?? 'N/A') : ($item->sku ?? 'N/A'),
                'quantity' => (int) ($isArr ? ($item['quantity'] ?? 0) : ($item->quantity ?? 0)),
                'low_stock_threshold' => (int) ($isArr ? ($item['low_stock_threshold'] ?? 5) : ($item->low_stock_threshold ?? 5)),
            ];
        }, $lowItems);

        $this->mailService->sendAdminLowStock($payload);
        return count($payload);
    }

    /**
     * Update low stock threshold for a product.
     */
    public function updateThreshold(int $productId, int $newThreshold, ?int $adminId = null, ?int $variantId = null): array
    {
        if ($newThreshold < 1) {
            return $this->error('Low stock threshold must be at least 1.', 422);
        }

        $inv = $this->inventoryRepository->findByProductId($productId, $variantId);
        if (!$inv) {
            return $this->error('Inventory item not found.', 404);
        }

        $this->inventoryRepository->updateThreshold($productId, $newThreshold, $variantId);

        $this->logAdminAction(
            $adminId,
            'update_threshold',
            $productId,
            "Updated low stock alert threshold to {$newThreshold} units"
        );

        $updated = $this->inventoryRepository->findByProductId($productId, $variantId);

        return $this->success($updated, "Low stock threshold updated to {$newThreshold}.");
    }

    /**
     * Get inventory history / audit logs.
     */
    public function listLogs(array $filters = [], int $limit = 20, int $offset = 0): array
    {
        $logs = $this->inventoryRepository->getLogs($filters, $limit, $offset);
        $total = $this->inventoryRepository->countLogs($filters);

        return [
            'logs' => $logs,
            'total' => $total,
        ];
    }

    private function logAdminAction(?int $adminId, string $action, int $targetId, string $description): void
    {
        if ($adminId === null) {
            $adminId = Session::get('admin_id');
        }

        if (!$adminId) {
            return;
        }

        try {
            $db = Database::getConnection();
            $db->prepare("INSERT INTO `admin_logs` (`admin_id`, `action`, `target_type`, `target_id`, `description`, `ip_address`)
                VALUES (:aid, :action, 'inventory', :tid, :desc, :ip)")
                ->execute([
                    'aid' => $adminId,
                    'action' => $action,
                    'tid' => $targetId,
                    'desc' => $description,
                    'ip' => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
                ]);
        } catch (\Throwable $e) {
            // Non-critical logging failure
        }
    }
}
