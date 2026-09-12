<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use PDO;
use RuntimeException;

class OrderRepository extends BaseRepository
{
    protected string $table = 'orders';
    protected ?string $modelClass = Order::class;

    /**
     * Create an order atomically from an active cart.
     *
     * @param int $cartId
     * @param array $customerData ['name' => string, 'email' => string, 'phone' => string, 'user_id' => ?int]
     * @param array $deliveryData ['address' => string, 'district' => string, 'area' => ?string, 'division' => ?string]
     * @param string $paymentMethod 'zinipay' | 'cod'
     * @param string|null $customerNotes
     * @return array
     * @throws RuntimeException
     */
    public function createOrderFromCart(
        int $cartId,
        array $customerData,
        array $deliveryData,
        string $paymentMethod,
        ?string $customerNotes = null
    ): array {
        $db = $this->getConnection();
        $db->beginTransaction();

        try {
            // 1. Fetch Cart Record
            $cartStmt = $db->prepare("SELECT * FROM `carts` WHERE `id` = :id FOR UPDATE");
            $cartStmt->execute(['id' => $cartId]);
            $cart = $cartStmt->fetch(PDO::FETCH_ASSOC);

            if (!$cart) {
                throw new RuntimeException("Cart session not found.");
            }

            // 2. Fetch Cart Items with Product & Variant Data
            $itemsStmt = $db->prepare(
                "SELECT ci.id, ci.cart_id, ci.product_id, ci.variant_id, ci.quantity, ci.price,
                        p.name AS product_name, p.sku AS product_sku, p.thumbnail AS product_thumbnail,
                        p.stock AS product_stock, p.status AS product_status,
                        pv.name AS variant_name, pv.sku AS variant_sku, pv.stock AS variant_stock
                 FROM `cart_items` ci
                 JOIN `products` p ON ci.product_id = p.id
                 LEFT JOIN `product_variants` pv ON ci.variant_id = pv.id
                 WHERE ci.cart_id = :cart_id
                 ORDER BY ci.id ASC
                 FOR UPDATE"
            );
            $itemsStmt->execute(['cart_id' => $cartId]);
            $cartItems = $itemsStmt->fetchAll(PDO::FETCH_ASSOC);

            if (empty($cartItems)) {
                throw new RuntimeException("Your cart is empty. Please add products before checking out.");
            }

            // 3. Real-time Stock and Status Verification
            $subtotal = 0.00;
            foreach ($cartItems as $item) {
                $qty = (int) $item['quantity'];
                $itemPrice = (float) $item['price'];
                $subtotal += round($itemPrice * $qty, 2);

                if (($item['product_status'] ?? '') !== 'published') {
                    throw new RuntimeException("Product '{$item['product_name']}' is no longer available.");
                }

                $availableStock = $item['variant_id'] !== null
                    ? (int) ($item['variant_stock'] ?? 0)
                    : (int) ($item['product_stock'] ?? 0);

                if ($availableStock <= 0) {
                    throw new RuntimeException("Product '{$item['product_name']}' is currently out of stock.");
                }

                if ($qty > $availableStock) {
                    throw new RuntimeException("Only {$availableStock} units of '{$item['product_name']}' are currently available in stock.");
                }
            }

            // 4. Calculate Shipping
            $district = trim((string) ($deliveryData['district'] ?? ''));
            $shippingCost = $this->calculateShipping($subtotal, $district);

            // 5. Coupon Verification & Calculation
            $couponCode = !empty($cart['coupon_code']) ? trim((string) $cart['coupon_code']) : null;
            $discountAmount = 0.00;
            $couponModel = null;

            if ($couponCode !== null) {
                $couponRepo = new CouponRepository($db);
                $userId = !empty($customerData['user_id']) ? (int) $customerData['user_id'] : null;
                $couponValidation = $couponRepo->validateAndCalculate($couponCode, $subtotal, $userId);

                if ($couponValidation['valid']) {
                    $discountAmount = (float) $couponValidation['discount'];
                    $couponModel = $couponValidation['coupon'];
                } else {
                    // Coupon no longer meets criteria
                    $couponCode = null;
                    $discountAmount = 0.00;
                }
            }

            $taxAmount = 0.00; // Inclusive in BDT tech pricing
            $totalAmount = max(0.00, round($subtotal - $discountAmount + $shippingCost + $taxAmount, 2));

            // 6. Generate Unique Order Number
            $orderNumber = $this->generateUniqueOrderNumber();

            // 7. Initial Status based on Payment Method
            $paymentMethod = in_array(strtolower($paymentMethod), ['zinipay', 'cod'], true)
                ? strtolower($paymentMethod)
                : 'zinipay';

            if ($paymentMethod === 'cod') {
                $paymentStatus = 'pending';
                $orderStatus = 'confirmed'; // Cash on Delivery is confirmed for processing
            } else {
                $paymentStatus = 'pending';
                $orderStatus = 'pending'; // ZiniPay awaits gateway redirect and verification
            }

            $userId = !empty($customerData['user_id']) ? (int) $customerData['user_id'] : null;

            // 8. Insert Order Record
            $insertOrderSql = "INSERT INTO `orders` (
                `order_number`, `user_id`, `customer_name`, `customer_email`, `customer_phone`,
                `shipping_address`, `shipping_area`, `shipping_district`, `shipping_division`,
                `subtotal`, `discount_amount`, `coupon_code`, `shipping_cost`, `tax_amount`, `total_amount`,
                `payment_method`, `payment_status`, `order_status`, `customer_notes`, `placed_at`,
                `created_at`, `updated_at`
            ) VALUES (
                :order_number, :user_id, :customer_name, :customer_email, :customer_phone,
                :shipping_address, :shipping_area, :shipping_district, :shipping_division,
                :subtotal, :discount_amount, :coupon_code, :shipping_cost, :tax_amount, :total_amount,
                :payment_method, :payment_status, :order_status, :customer_notes, NOW(),
                NOW(), NOW()
            )";

            $orderStmt = $db->prepare($insertOrderSql);
            $orderStmt->execute([
                'order_number' => $orderNumber,
                'user_id' => $userId,
                'customer_name' => trim((string) $customerData['name']),
                'customer_email' => strtolower(trim((string) $customerData['email'])),
                'customer_phone' => trim((string) $customerData['phone']),
                'shipping_address' => trim((string) $deliveryData['address']),
                'shipping_area' => !empty($deliveryData['area']) ? trim((string) $deliveryData['area']) : null,
                'shipping_district' => $district,
                'shipping_division' => !empty($deliveryData['division']) ? trim((string) $deliveryData['division']) : null,
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'coupon_code' => $couponCode,
                'shipping_cost' => $shippingCost,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount,
                'payment_method' => $paymentMethod,
                'payment_status' => $paymentStatus,
                'order_status' => $orderStatus,
                'customer_notes' => !empty($customerNotes) ? trim((string) $customerNotes) : null,
            ]);

            $orderId = (int) $db->lastInsertId();

            // 9. Snapshot Order Items
            $itemInsertStmt = $db->prepare(
                "INSERT INTO `order_items` (
                    `order_id`, `product_id`, `variant_id`, `product_name`, `sku`,
                    `price`, `variant_info`, `quantity`, `subtotal`, `thumbnail`, `created_at`
                ) VALUES (
                    :order_id, :product_id, :variant_id, :product_name, :sku,
                    :price, :variant_info, :quantity, :subtotal, :thumbnail, NOW()
                )"
            );

            foreach ($cartItems as $ci) {
                $itemQty = (int) $ci['quantity'];
                $itemPrice = (float) $ci['price'];
                $itemSubtotal = round($itemPrice * $itemQty, 2);
                $sku = !empty($ci['variant_sku']) ? (string) $ci['variant_sku'] : (string) $ci['product_sku'];
                $variantInfo = !empty($ci['variant_name']) ? (string) $ci['variant_name'] : null;

                $itemInsertStmt->execute([
                    'order_id' => $orderId,
                    'product_id' => (int) $ci['product_id'],
                    'variant_id' => !empty($ci['variant_id']) ? (int) $ci['variant_id'] : null,
                    'product_name' => (string) $ci['product_name'],
                    'sku' => $sku,
                    'price' => $itemPrice,
                    'variant_info' => $variantInfo,
                    'quantity' => $itemQty,
                    'subtotal' => $itemSubtotal,
                    'thumbnail' => !empty($ci['product_thumbnail']) ? (string) $ci['product_thumbnail'] : null,
                ]);

                // 10. Stock Deduction for Confirmed Orders (e.g. Cash on Delivery)
                if ($orderStatus === 'confirmed') {
                    $this->deductStock(
                        $db,
                        (int) $ci['product_id'],
                        !empty($ci['variant_id']) ? (int) $ci['variant_id'] : null,
                        $itemQty,
                        $orderId,
                        $orderNumber
                    );
                }
            }

            // 11. Initial Audit History Log
            $historyStmt = $db->prepare(
                "INSERT INTO `order_status_history` (`order_id`, `status`, `notes`, `notified_customer`, `created_at`)
                 VALUES (:order_id, :status, :notes, 0, NOW())"
            );
            $historyStmt->execute([
                'order_id' => $orderId,
                'status' => $orderStatus,
                'notes' => $paymentMethod === 'cod'
                    ? "Order placed via Cash on Delivery. Order confirmed."
                    : "Order placed. Awaiting ZiniPay payment verification.",
            ]);

            // 12. Record Coupon Redemption
            if ($couponCode !== null && $couponModel !== null) {
                $couponUsageStmt = $db->prepare(
                    "INSERT INTO `coupon_usages` (`coupon_id`, `user_id`, `order_id`, `discount_amount`, `used_at`)
                     VALUES (:coupon_id, :user_id, :order_id, :discount_amount, NOW())"
                );
                $couponUsageStmt->execute([
                    'coupon_id' => (int) $couponModel->id,
                    'user_id' => $userId,
                    'order_id' => $orderId,
                    'discount_amount' => $discountAmount,
                ]);

                $incCouponStmt = $db->prepare("UPDATE `coupons` SET `used_count` = `used_count` + 1 WHERE `id` = :id");
                $incCouponStmt->execute(['id' => (int) $couponModel->id]);
            }

            // 13. Clear Cart Items and Reset Cart Coupon
            $clearItemsStmt = $db->prepare("DELETE FROM `cart_items` WHERE `cart_id` = :cart_id");
            $clearItemsStmt->execute(['cart_id' => $cartId]);

            $resetCartStmt = $db->prepare("UPDATE `carts` SET `coupon_code` = NULL, `discount_amount` = 0.00, `updated_at` = NOW() WHERE `id` = :id");
            $resetCartStmt->execute(['id' => $cartId]);

            $db->commit();

            return [
                'success' => true,
                'order_id' => $orderId,
                'order_number' => $orderNumber,
                'order' => $this->findById($orderId),
            ];
        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw new RuntimeException($e->getMessage(), (int) $e->getCode(), $e);
        }
    }

    /**
     * Calculate delivery fee based on order subtotal and destination district.
     */
    public function calculateShipping(float $subtotal, string $district): float
    {
        $freeThreshold = (float) config('shipping.free_threshold', 50000.00);
        if ($subtotal > 0 && $subtotal >= $freeThreshold) {
            return 0.00;
        }

        $insideDhaka = (float) config('shipping.inside_dhaka', 60.00);
        $outsideDhaka = (float) config('shipping.outside_dhaka', 120.00);

        if (strcasecmp(trim($district), 'Dhaka') === 0) {
            return $insideDhaka;
        }

        return $outsideDhaka;
    }

    /**
     * Deduct inventory stock and record audit log.
     */
    public function deductStock(
        PDO $db,
        int $productId,
        ?int $variantId,
        int $quantity,
        int $orderId,
        string $orderNumber
    ): void {
        // Deduct Variant Stock if exists
        if ($variantId !== null) {
            $vStmt = $db->prepare("SELECT `stock` FROM `product_variants` WHERE `id` = :vid FOR UPDATE");
            $vStmt->execute(['vid' => $variantId]);
            $prevVarStock = (int) $vStmt->fetchColumn();
            $newVarStock = max(0, $prevVarStock - $quantity);

            $updVar = $db->prepare("UPDATE `product_variants` SET `stock` = :stock WHERE `id` = :vid");
            $updVar->execute(['stock' => $newVarStock, 'vid' => $variantId]);
        }

        // Deduct Product Stock
        $pStmt = $db->prepare("SELECT `stock` FROM `products` WHERE `id` = :pid FOR UPDATE");
        $pStmt->execute(['pid' => $productId]);
        $prevProdStock = (int) $pStmt->fetchColumn();
        $newProdStock = max(0, $prevProdStock - $quantity);

        $updProd = $db->prepare("UPDATE `products` SET `stock` = :stock WHERE `id` = :pid");
        $updProd->execute(['stock' => $newProdStock, 'pid' => $productId]);

        // Deduct in Inventory table
        $invSql = "SELECT `quantity` FROM `inventory` WHERE `product_id` = :pid";
        $invParams = ['pid' => $productId];
        if ($variantId !== null) {
            $invSql .= " AND `variant_id` = :vid";
            $invParams['vid'] = $variantId;
        } else {
            $invSql .= " AND `variant_id` IS NULL";
        }
        $invStmt = $db->prepare($invSql . " FOR UPDATE");
        $invStmt->execute($invParams);
        $prevInvStock = $invStmt->fetchColumn();

        if ($prevInvStock !== false) {
            $prevStockInt = (int) $prevInvStock;
            $newStockInt = max(0, $prevStockInt - $quantity);
            $invStatus = $newStockInt <= 0 ? 'out_of_stock' : ($newStockInt <= 5 ? 'low_stock' : 'in_stock');

            $updInvSql = "UPDATE `inventory` SET `quantity` = :qty, `status` = :status, `updated_at` = NOW() WHERE `product_id` = :pid";
            $updInvParams = ['qty' => $newStockInt, 'status' => $invStatus, 'pid' => $productId];
            if ($variantId !== null) {
                $updInvSql .= " AND `variant_id` = :vid";
                $updInvParams['vid'] = $variantId;
            } else {
                $updInvSql .= " AND `variant_id` IS NULL";
            }
            $updInv = $db->prepare($updInvSql);
            $updInv->execute($updInvParams);
        } else {
            $prevStockInt = $prevProdStock;
            $newStockInt = $newProdStock;
        }

        // Insert inventory log entry
        $logStmt = $db->prepare(
            "INSERT INTO `inventory_logs` (
                `product_id`, `variant_id`, `order_id`, `change_type`,
                `quantity_change`, `previous_stock`, `current_stock`, `reason`, `created_at`
            ) VALUES (
                :product_id, :variant_id, :order_id, 'sale',
                :quantity_change, :previous_stock, :current_stock, :reason, NOW()
            )"
        );
        $logStmt->execute([
            'product_id' => $productId,
            'variant_id' => $variantId,
            'order_id' => $orderId,
            'quantity_change' => -$quantity,
            'previous_stock' => $prevStockInt,
            'current_stock' => $newStockInt,
            'reason' => "Order #{$orderNumber} placement",
        ]);
    }

    /**
     * Find order by unique order number including order items.
     */
    public function findByOrderNumber(string $orderNumber): ?array
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("SELECT * FROM `orders` WHERE `order_number` = :order_number LIMIT 1");
        $stmt->execute(['order_number' => $orderNumber]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$order) {
            return null;
        }

        $itemsStmt = $db->prepare("SELECT * FROM `order_items` WHERE `order_id` = :order_id ORDER BY `id` ASC");
        $itemsStmt->execute(['order_id' => (int) $order['id']]);
        $order['items'] = $itemsStmt->fetchAll(PDO::FETCH_ASSOC);

        $histStmt = $db->prepare("SELECT * FROM `order_status_history` WHERE `order_id` = :order_id ORDER BY `created_at` ASC");
        $histStmt->execute(['order_id' => (int) $order['id']]);
        $order['history'] = $histStmt->fetchAll(PDO::FETCH_ASSOC);

        return $order;
    }

    /**
     * Find order by ID including order items.
     */
    public function findById(int $id): ?array
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("SELECT * FROM `orders` WHERE `id` = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$order) {
            return null;
        }

        $itemsStmt = $db->prepare("SELECT * FROM `order_items` WHERE `order_id` = :order_id ORDER BY `id` ASC");
        $itemsStmt->execute(['order_id' => $id]);
        $order['items'] = $itemsStmt->fetchAll(PDO::FETCH_ASSOC);

        return $order;
    }

    /**
     * Retrieve orders for a specific customer user ID.
     */
    public function getOrdersByUser(int $userId, int $limit = 20, int $offset = 0): array
    {
        $db = $this->getConnection();
        $stmt = $db->prepare(
            "SELECT * FROM `orders`
             WHERE `user_id` = :user_id
             ORDER BY `placed_at` DESC
             LIMIT {$limit} OFFSET {$offset}"
        );
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Generate a unique order number conforming to PRD specifications (e.g. ORD-TN-10245).
     */
    protected function generateUniqueOrderNumber(): string
    {
        $db = $this->getConnection();
        $checkStmt = $db->prepare("SELECT COUNT(*) FROM `orders` WHERE `order_number` = :num");

        do {
            $randomPart = (string) mt_rand(10000, 99999);
            $orderNumber = "ORD-TN-{$randomPart}";
            $checkStmt->execute(['num' => $orderNumber]);
            $exists = (int) $checkStmt->fetchColumn() > 0;
        } while ($exists);

        return $orderNumber;
    }

    /**
     * Retrieve snapshotted order line items for an order.
     *
     * @param int $orderId
     * @return array<array<string, mixed>>
     */
    public function getOrderItems(int $orderId): array
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("SELECT * FROM `order_items` WHERE `order_id` = :order_id ORDER BY `id` ASC");
        $stmt->execute(['order_id' => $orderId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Mark an order as paid and confirmed.
     *
     * @param int $orderId
     * @param string $transactionId
     * @return bool
     */
    public function markOrderPaid(int $orderId, string $transactionId): bool
    {
        $db = $this->getConnection();

        $stmt = $db->prepare("
            UPDATE `orders` 
            SET `payment_status` = 'completed', `order_status` = 'confirmed', `updated_at` = NOW() 
            WHERE `id` = :id
        ");
        $success = $stmt->execute(['id' => $orderId]);

        if ($success) {
            $historyStmt = $db->prepare("
                INSERT INTO `order_status_history` (`order_id`, `status`, `notes`, `created_at`) 
                VALUES (:order_id, 'confirmed', :notes, NOW())
            ");
            $historyStmt->execute([
                'order_id' => $orderId,
                'notes' => "Payment verified via ZiniPay (Txn: {$transactionId})",
            ]);
        }

        return $success;
    }

    /**
     * Mark an order payment as failed.
     *
     * @param int $orderId
     * @param string $reason
     * @return bool
     */
    public function markOrderPaymentFailed(int $orderId, string $reason): bool
    {
        $db = $this->getConnection();

        $stmt = $db->prepare("
            UPDATE `orders` 
            SET `payment_status` = 'failed', `updated_at` = NOW() 
            WHERE `id` = :id
        ");
        $success = $stmt->execute(['id' => $orderId]);

        if ($success) {
            $historyStmt = $db->prepare("
                INSERT INTO `order_status_history` (`order_id`, `status`, `notes`, `created_at`) 
                VALUES (:order_id, 'pending', :notes, NOW())
            ");
            $historyStmt->execute([
                'order_id' => $orderId,
                'notes' => "Payment failed: {$reason}",
            ]);
        }

        return $success;
    }

    /**
     * Get order count and financial statistics for a specific customer user ID.
     * Conforms to PRD Section 66 (Orders, Pending, Delivered) and Worklog Step 28.
     *
     * @param int $userId
     * @return array{total_orders: int, pending_orders: int, delivered_orders: int, cancelled_orders: int, total_spent: float}
     */
    public function getUserOrderStatistics(int $userId): array
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("
            SELECT 
                COUNT(*) AS total_orders,
                COALESCE(SUM(CASE WHEN `order_status` IN ('pending', 'processing', 'confirmed', 'packed') THEN 1 ELSE 0 END), 0) AS pending_orders,
                COALESCE(SUM(CASE WHEN `order_status` = 'delivered' THEN 1 ELSE 0 END), 0) AS delivered_orders,
                COALESCE(SUM(CASE WHEN `order_status` IN ('cancelled', 'failed') THEN 1 ELSE 0 END), 0) AS cancelled_orders,
                COALESCE(SUM(CASE WHEN `payment_status` = 'completed' THEN `total_amount` ELSE 0 END), 0) AS total_spent
            FROM `orders`
            WHERE `user_id` = :uid
        ");
        $stmt->execute(['uid' => $userId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return [
            'total_orders' => (int) ($row['total_orders'] ?? 0),
            'pending_orders' => (int) ($row['pending_orders'] ?? 0),
            'delivered_orders' => (int) ($row['delivered_orders'] ?? 0),
            'cancelled_orders' => (int) ($row['cancelled_orders'] ?? 0),
            'total_spent' => (float) ($row['total_spent'] ?? 0.00),
        ];
    }

    /**
     * Retrieve recent orders for a customer with item count.
     * Conforms to PRD Section 66 & 67.
     *
     * @param int $userId
     * @param int $limit
     * @return array
     */
    public function getRecentOrdersByUser(int $userId, int $limit = 5): array
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("
            SELECT o.*,
                   (SELECT COUNT(*) FROM `order_items` oi WHERE oi.order_id = o.id) AS item_count
            FROM `orders` o
            WHERE o.user_id = :uid
            ORDER BY o.placed_at DESC, o.id DESC
            LIMIT :limit
        ");
        $stmt->bindValue(':uid', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Retrieve paginated orders for a customer with optional status filtering.
     * Conforms to PRD Section 67 (My Orders) and Worklog Step 29.
     *
     * @param int $userId
     * @param string|null $status
     * @param int $page
     * @param int $perPage
     * @return array{orders: array, total: int, current_page: int, per_page: int, last_page: int, status_counts: array}
     */
    public function getOrdersByUserWithFilter(int $userId, ?string $status = null, int $page = 1, int $perPage = 10): array
    {
        $db = $this->getConnection();
        $page = max(1, $page);
        $perPage = max(1, min(50, $perPage));
        $offset = ($page - 1) * $perPage;

        // Compute counts for all tabs
        $countsStmt = $db->prepare("
            SELECT 
                COUNT(*) AS total_all,
                COALESCE(SUM(CASE WHEN `order_status` IN ('pending', 'confirmed') THEN 1 ELSE 0 END), 0) AS count_pending,
                COALESCE(SUM(CASE WHEN `order_status` IN ('processing', 'packed') THEN 1 ELSE 0 END), 0) AS count_processing,
                COALESCE(SUM(CASE WHEN `order_status` = 'shipped' THEN 1 ELSE 0 END), 0) AS count_shipped,
                COALESCE(SUM(CASE WHEN `order_status` = 'delivered' THEN 1 ELSE 0 END), 0) AS count_delivered,
                COALESCE(SUM(CASE WHEN `order_status` IN ('cancelled', 'failed', 'returned', 'refunded') THEN 1 ELSE 0 END), 0) AS count_cancelled
            FROM `orders`
            WHERE `user_id` = :uid
        ");
        $countsStmt->execute(['uid' => $userId]);
        $countsRow = $countsStmt->fetch(PDO::FETCH_ASSOC) ?: [];

        $statusCounts = [
            'all' => (int) ($countsRow['total_all'] ?? 0),
            'pending' => (int) ($countsRow['count_pending'] ?? 0),
            'processing' => (int) ($countsRow['count_processing'] ?? 0),
            'shipped' => (int) ($countsRow['count_shipped'] ?? 0),
            'delivered' => (int) ($countsRow['count_delivered'] ?? 0),
            'cancelled' => (int) ($countsRow['count_cancelled'] ?? 0),
        ];

        // Build filtered query
        $whereSql = "WHERE o.user_id = :uid";
        $params = ['uid' => $userId];

        if (!empty($status) && $status !== 'all') {
            $status = strtolower(trim($status));
            if ($status === 'pending') {
                $whereSql .= " AND o.order_status IN ('pending', 'confirmed')";
            } elseif ($status === 'processing') {
                $whereSql .= " AND o.order_status IN ('processing', 'packed')";
            } elseif ($status === 'shipped') {
                $whereSql .= " AND o.order_status = 'shipped'";
            } elseif ($status === 'delivered') {
                $whereSql .= " AND o.order_status = 'delivered'";
            } elseif ($status === 'cancelled') {
                $whereSql .= " AND o.order_status IN ('cancelled', 'failed', 'returned', 'refunded')";
            } else {
                $whereSql .= " AND o.order_status = :status";
                $params['status'] = $status;
            }
        }

        // Count total matching filtered query
        $countSql = "SELECT COUNT(*) FROM `orders` o {$whereSql}";
        $countStmt = $db->prepare($countSql);
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        // Select paginated orders with item count and preview items
        $dataSql = "
            SELECT o.*,
                   (SELECT COUNT(*) FROM `order_items` oi WHERE oi.order_id = o.id) AS item_count,
                   (SELECT oi2.product_name FROM `order_items` oi2 WHERE oi2.order_id = o.id ORDER BY oi2.id ASC LIMIT 1) AS first_item_name,
                   (SELECT oi3.thumbnail FROM `order_items` oi3 WHERE oi3.order_id = o.id ORDER BY oi3.id ASC LIMIT 1) AS first_item_thumb
            FROM `orders` o
            {$whereSql}
            ORDER BY o.placed_at DESC, o.id DESC
            LIMIT {$perPage} OFFSET {$offset}
        ";
        $dataStmt = $db->prepare($dataSql);
        $dataStmt->execute($params);
        $orders = $dataStmt->fetchAll(PDO::FETCH_ASSOC);

        $lastPage = max(1, (int) ceil($total / $perPage));

        return [
            'orders' => $orders,
            'total' => $total,
            'current_page' => $page,
            'per_page' => $perPage,
            'last_page' => $lastPage,
            'status_counts' => $statusCounts,
        ];
    }

    /**
     * Find an order for an authenticated customer by order number.
     * Ensures strict tenant isolation (customer can only see their own order).
     *
     * @param int $userId
     * @param string $orderNumber
     * @return array|null
     */
    public function findCustomerOrderByNumber(int $userId, string $orderNumber): ?array
    {
        $db = $this->getConnection();
        $cleaned = trim($orderNumber);
        $cleaned = ltrim($cleaned, '#');

        $stmt = $db->prepare("
            SELECT * FROM `orders`
            WHERE `user_id` = :uid
              AND (`order_number` = :num OR `order_number` = :num_ord OR `order_number` LIKE :num_like)
            LIMIT 1
        ");
        $stmt->execute([
            'uid' => $userId,
            'num' => $cleaned,
            'num_ord' => 'ORD-' . $cleaned,
            'num_like' => '%' . $cleaned,
        ]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$order) {
            return null;
        }

        $orderId = (int) $order['id'];

        // Line items
        $itemsStmt = $db->prepare("SELECT * FROM `order_items` WHERE `order_id` = :oid ORDER BY `id` ASC");
        $itemsStmt->execute(['oid' => $orderId]);
        $order['items'] = $itemsStmt->fetchAll(PDO::FETCH_ASSOC);

        // Status history audit timeline
        $histStmt = $db->prepare("SELECT * FROM `order_status_history` WHERE `order_id` = :oid ORDER BY `created_at` ASC, `id` ASC");
        $histStmt->execute(['oid' => $orderId]);
        $order['history'] = $histStmt->fetchAll(PDO::FETCH_ASSOC);

        // Payment record
        $payStmt = $db->prepare("SELECT * FROM `payments` WHERE `order_id` = :oid ORDER BY `id` DESC LIMIT 1");
        $payStmt->execute(['oid' => $orderId]);
        $order['payment'] = $payStmt->fetch(PDO::FETCH_ASSOC) ?: null;

        return $order;
    }

    /**
     * Public order lookup for guest & registered customer tracking (Worklog Page 18 & PRD Section 69).
     * Searchable by Order ID/Number AND (Customer Phone OR Customer Email).
     *
     * @param string $orderNumber
     * @param string $phoneOrEmail
     * @return array|null
     */
    public function findForTracking(string $orderNumber, string $phoneOrEmail): ?array
    {
        $db = $this->getConnection();
        $cleanedNum = trim(ltrim(trim($orderNumber), '#'));
        $cleanedIdentifier = trim($phoneOrEmail);
        $cleanedDigits = preg_replace('/\D+/', '', $cleanedIdentifier);

        if (empty($cleanedNum) || empty($cleanedIdentifier)) {
            return null;
        }

        $sql = "
            SELECT * FROM `orders`
            WHERE (`order_number` = :num OR `order_number` = :num_ord OR `order_number` LIKE :num_like)
              AND (
                  LOWER(`customer_email`) = :email
                  OR REPLACE(REPLACE(REPLACE(REPLACE(`customer_phone`, ' ', ''), '-', ''), '+', ''), '(', '') LIKE :phone_like
              )
            ORDER BY `id` DESC
            LIMIT 1
        ";

        $stmt = $db->prepare($sql);
        $stmt->execute([
            'num' => $cleanedNum,
            'num_ord' => 'ORD-' . $cleanedNum,
            'num_like' => '%' . $cleanedNum,
            'email' => strtolower($cleanedIdentifier),
            'phone_like' => !empty($cleanedDigits) ? '%' . substr($cleanedDigits, -10) : '%__nomatch__%',
        ]);

        $order = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$order) {
            return null;
        }

        $orderId = (int) $order['id'];

        // Line items
        $itemsStmt = $db->prepare("SELECT * FROM `order_items` WHERE `order_id` = :oid ORDER BY `id` ASC");
        $itemsStmt->execute(['oid' => $orderId]);
        $order['items'] = $itemsStmt->fetchAll(PDO::FETCH_ASSOC);

        // Status history audit timeline
        $histStmt = $db->prepare("SELECT * FROM `order_status_history` WHERE `order_id` = :oid ORDER BY `created_at` ASC, `id` ASC");
        $histStmt->execute(['oid' => $orderId]);
        $order['history'] = $histStmt->fetchAll(PDO::FETCH_ASSOC);

        // Payment record
        $payStmt = $db->prepare("SELECT * FROM `payments` WHERE `order_id` = :oid ORDER BY `id` DESC LIMIT 1");
        $payStmt->execute(['oid' => $orderId]);
        $order['payment'] = $payStmt->fetch(PDO::FETCH_ASSOC) ?: null;

        return $order;
    }

    /**
     * Update an order status and record an audit log in order_status_history.
     *
     * @param int $orderId
     * @param string $status
     * @param string|null $notes
     * @return bool
     */
    public function updateOrderStatus(int $orderId, string $status, ?string $notes = null): bool
    {
        $db = $this->getConnection();

        $stmt = $db->prepare("UPDATE `orders` SET `order_status` = :status, `updated_at` = NOW() WHERE `id` = :id");
        $success = $stmt->execute([
            'status' => $status,
            'id' => $orderId,
        ]);

        if ($success) {
            $histStmt = $db->prepare("
                INSERT INTO `order_status_history` (`order_id`, `status`, `notes`, `created_at`)
                VALUES (:oid, :status, :notes, NOW())
            ");
            $histStmt->execute([
                'oid' => $orderId,
                'status' => $status,
                'notes' => $notes ?? "Order status updated to " . ucfirst($status),
            ]);
        }

        return $success;
    }
}

