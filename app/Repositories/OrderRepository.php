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

                $preventOOS = (function_exists('setting') ? setting('prevent_out_of_stock_orders', '1') : '1') === '1';
                if ($preventOOS) {
                    if ($availableStock <= 0) {
                        throw new RuntimeException("Product '{$item['product_name']}' is currently out of stock.");
                    }

                    if ($qty > $availableStock) {
                        throw new RuntimeException("Only {$availableStock} units of '{$item['product_name']}' are currently available in stock.");
                    }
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

            $taxRate = (float) (function_exists('setting') ? setting('tax_rate', 0.00) : 0.00);
            $taxAmount = $taxRate > 0 ? round(($subtotal - $discountAmount) * ($taxRate / 100), 2) : 0.00;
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
            $estimatedDeliveryDate = $this->calculateEstimatedDeliveryDate($district);

            // 8. Insert Order Record
            $insertOrderSql = "INSERT INTO `orders` (
                `order_number`, `user_id`, `customer_name`, `customer_email`, `customer_phone`,
                `shipping_address`, `shipping_area`, `shipping_district`, `shipping_division`,
                `subtotal`, `discount_amount`, `coupon_code`, `shipping_cost`, `tax_amount`, `total_amount`,
                `payment_method`, `payment_status`, `order_status`, `customer_notes`, `estimated_delivery`, `placed_at`,
                `created_at`, `updated_at`
            ) VALUES (
                :order_number, :user_id, :customer_name, :customer_email, :customer_phone,
                :shipping_address, :shipping_area, :shipping_district, :shipping_division,
                :subtotal, :discount_amount, :coupon_code, :shipping_cost, :tax_amount, :total_amount,
                :payment_method, :payment_status, :order_status, :customer_notes, :estimated_delivery, NOW(),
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
                'estimated_delivery' => $estimatedDeliveryDate,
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

            // Dispatch activity notification to Admin Notifications Center
            try {
                $notifRepo = new NotificationRepository($db);
                $itemNames = array_map(fn($item) => $item['product_name'], $cartItems);
                $firstItem = $itemNames[0] ?? 'Products';
                $productSummary = count($itemNames) > 1 ? ($firstItem . ' +' . (count($itemNames) - 1) . ' items') : $firstItem;
                $customerName = trim((string) $customerData['name']);
                $notifRepo->createNotification(
                    null,
                    'order',
                    'New Order Placed',
                    "Customer {$customerName} ordered {$productSummary} (Order #{$orderNumber}).",
                    "/admin/orders?status=confirmed"
                );

                // Dispatch confirmation notification to Customer if registered
                if (!empty($userId) && (int) $userId > 0) {
                    $notifRepo->createNotification(
                        (int) $userId,
                        'order',
                        "Order #{$orderNumber} Placed Successfully",
                        "Thank you for your order! Your order for {$productSummary} has been placed.",
                        "/account/orders"
                    );
                }
            } catch (\Throwable $e) {
                // Non-blocking
            }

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
        $freeThreshold = (float) (function_exists('setting') ? setting('free_shipping_threshold', config('shipping.free_threshold', 50000.00)) : config('shipping.free_threshold', 50000.00));
        if ($subtotal > 0 && $freeThreshold > 0 && $subtotal >= $freeThreshold) {
            return 0.00;
        }

        $insideDhaka = (float) (function_exists('setting') ? setting('delivery_inside_dhaka', config('shipping.inside_dhaka', 60.00)) : config('shipping.inside_dhaka', 60.00));
        $outsideDhaka = (float) (function_exists('setting') ? setting('delivery_outside_dhaka', config('shipping.outside_dhaka', 120.00)) : config('shipping.outside_dhaka', 120.00));

        if (strcasecmp(trim($district), 'Dhaka') === 0) {
            return $insideDhaka;
        }

        return $outsideDhaka;
    }

    /**
     * Get human-readable estimated delivery lead time based on destination district and admin settings.
     */
    public function getEstimatedDeliveryText(string $district): string
    {
        $isDhaka = (strcasecmp(trim($district), 'Dhaka') === 0);
        return $isDhaka
            ? (string) (function_exists('setting') ? setting('estimated_delivery_inside', '24 - 48 Hours') : '24 - 48 Hours')
            : (string) (function_exists('setting') ? setting('estimated_delivery_outside', '3 - 5 Business Days') : '3 - 5 Business Days');
    }

    /**
     * Calculate estimated delivery calendar date (Y-m-d) based on district lead time settings.
     */
    public function calculateEstimatedDeliveryDate(string $district): string
    {
        $leadTime = $this->getEstimatedDeliveryText($district);
        $isDhaka = (strcasecmp(trim($district), 'Dhaka') === 0);

        $daysToAdd = $isDhaka ? 2 : 4;
        if (preg_match('/(\d+)\s*-\s*(\d+)\s*(?:hour|hr)/i', $leadTime, $m)) {
            $daysToAdd = max(1, (int) ceil((int) $m[2] / 24));
        } elseif (preg_match('/(\d+)\s*(?:hour|hr)/i', $leadTime, $m)) {
            $daysToAdd = max(1, (int) ceil((int) $m[1] / 24));
        } elseif (preg_match('/(\d+)\s*-\s*(\d+)\s*(?:day|business)/i', $leadTime, $m)) {
            $daysToAdd = (int) $m[2];
        } elseif (preg_match('/(\d+)\s*(?:day|business)/i', $leadTime, $m)) {
            $daysToAdd = (int) $m[1];
        }

        return date('Y-m-d', strtotime("+{$daysToAdd} days"));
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

        $updProd = $db->prepare("UPDATE `products` SET `stock` = :stock, `sales_count` = `sales_count` + :qty WHERE `id` = :pid");
        $updProd->execute(['stock' => $newProdStock, 'qty' => $quantity, 'pid' => $productId]);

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
     * Generate a unique order number conforming to standard pattern (e.g. ORD-20261009-10245).
     */
    public function generateUniqueOrderNumber(): string
    {
        $db = $this->getConnection();
        $checkStmt = $db->prepare("SELECT COUNT(*) FROM `orders` WHERE `order_number` = :num");

        $datePrefix = date('Ymd');
        do {
            $randomPart = (string) mt_rand(10000, 99999);
            $orderNumber = "ORD-{$datePrefix}-{$randomPart}";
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
                COALESCE(SUM(CASE WHEN `order_status` IN ('processing', 'confirmed', 'packed') THEN 1 ELSE 0 END), 0) AS processing_orders,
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
            'processing_orders' => (int) ($row['processing_orders'] ?? $row['pending_orders'] ?? 0),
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

        // Compute counts for all 9 tabs
        $countsStmt = $db->prepare("
            SELECT 
                COUNT(*) AS total_all,
                COALESCE(SUM(CASE WHEN `order_status` IN ('confirmed', 'pending') THEN 1 ELSE 0 END), 0) AS count_confirmed,
                COALESCE(SUM(CASE WHEN `order_status` IN ('processing', 'packed') THEN 1 ELSE 0 END), 0) AS count_processing,
                COALESCE(SUM(CASE WHEN `order_status` = 'shipped' THEN 1 ELSE 0 END), 0) AS count_shipped,
                COALESCE(SUM(CASE WHEN `order_status` = 'delivered' THEN 1 ELSE 0 END), 0) AS count_delivered,
                COALESCE(SUM(CASE WHEN `order_status` = 'cancelled' THEN 1 ELSE 0 END), 0) AS count_cancelled,
                COALESCE(SUM(CASE WHEN `order_status` = 'returned' THEN 1 ELSE 0 END), 0) AS count_returned,
                COALESCE(SUM(CASE WHEN `order_status` = 'refunded' THEN 1 ELSE 0 END), 0) AS count_refunded,
                COALESCE(SUM(CASE WHEN `order_status` = 'failed' THEN 1 ELSE 0 END), 0) AS count_failed
            FROM `orders`
            WHERE `user_id` = :uid AND `deleted_at` IS NULL
        ");
        $countsStmt->execute(['uid' => $userId]);
        $countsRow = $countsStmt->fetch(PDO::FETCH_ASSOC) ?: [];

        $statusCounts = [
            'all'        => (int) ($countsRow['total_all'] ?? 0),
            'confirmed'  => (int) ($countsRow['count_confirmed'] ?? 0),
            'processing' => (int) ($countsRow['count_processing'] ?? 0),
            'shipped'    => (int) ($countsRow['count_shipped'] ?? 0),
            'delivered'  => (int) ($countsRow['count_delivered'] ?? 0),
            'cancelled'  => (int) ($countsRow['count_cancelled'] ?? 0),
            'returned'   => (int) ($countsRow['count_returned'] ?? 0),
            'refunded'   => (int) ($countsRow['count_refunded'] ?? 0),
            'failed'     => (int) ($countsRow['count_failed'] ?? 0),
        ];

        // Build filtered query
        $whereSql = "WHERE o.user_id = :uid AND o.deleted_at IS NULL";
        $params = ['uid' => $userId];

        if (!empty($status) && $status !== 'all') {
            $status = strtolower(trim($status));
            if ($status === 'confirmed') {
                $whereSql .= " AND o.order_status IN ('confirmed', 'pending')";
            } elseif ($status === 'processing') {
                $whereSql .= " AND o.order_status IN ('processing', 'packed')";
            } elseif (in_array($status, ['shipped', 'delivered', 'cancelled', 'returned', 'refunded', 'failed'], true)) {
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

        // Hydrate full items array for each order
        if (!empty($orders)) {
            $orderIds = array_column($orders, 'id');
            $placeholders = implode(',', array_fill(0, count($orderIds), '?'));
            $itemsStmt = $db->prepare("
                SELECT `id`, `order_id`, `product_id`, `product_name`, `quantity`, `price`, `thumbnail`, `sku`
                FROM `order_items`
                WHERE `order_id` IN ({$placeholders})
                ORDER BY `id` ASC
            ");
            $itemsStmt->execute($orderIds);
            $itemsByOrder = [];
            while ($itemRow = $itemsStmt->fetch(PDO::FETCH_ASSOC)) {
                $itemsByOrder[(int)$itemRow['order_id']][] = $itemRow;
            }

            foreach ($orders as &$ord) {
                $ord['items'] = $itemsByOrder[(int)$ord['id']] ?? [];
            }
            unset($ord);
        }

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

        // PRD Section 91: Internal Notes are NEVER exposed to customer accounts
        unset($order['internal_notes']);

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

        // PRD Section 91: Internal Notes are NEVER exposed to tracking queries
        unset($order['internal_notes']);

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

    /**
     * Get paginated orders for Admin Order Management (PRD Section 90).
     *
     * @param array $filters
     * @param int $page
     * @param int $perPage
     * @return array
     */
    public function getOrdersForAdmin(array $filters = [], int $page = 1, int $perPage = 15): array
    {
        $db = $this->getConnection();
        $page = max(1, $page);
        $perPage = max(1, min(100, $perPage));
        $offset = ($page - 1) * $perPage;

        // 1. Calculate Global KPIs (Excluding soft-deleted orders)
        $kpiStmt = $db->query("
            SELECT 
                COUNT(*) AS total_orders,
                COALESCE(SUM(CASE WHEN `order_status` = 'pending' THEN 1 ELSE 0 END), 0) AS count_pending,
                COALESCE(SUM(CASE WHEN `order_status` = 'confirmed' THEN 1 ELSE 0 END), 0) AS count_confirmed,
                COALESCE(SUM(CASE WHEN `order_status` = 'processing' THEN 1 ELSE 0 END), 0) AS count_processing,
                COALESCE(SUM(CASE WHEN `order_status` = 'shipped' THEN 1 ELSE 0 END), 0) AS count_shipped,
                COALESCE(SUM(CASE WHEN `order_status` = 'delivered' THEN 1 ELSE 0 END), 0) AS count_delivered,
                COALESCE(SUM(CASE WHEN `order_status` = 'cancelled' THEN 1 ELSE 0 END), 0) AS count_cancelled,
                COALESCE(SUM(CASE WHEN `order_status` = 'returned' THEN 1 ELSE 0 END), 0) AS count_returned,
                COALESCE(SUM(CASE WHEN `order_status` = 'refunded' THEN 1 ELSE 0 END), 0) AS count_refunded,
                COALESCE(SUM(CASE WHEN `order_status` = 'failed' THEN 1 ELSE 0 END), 0) AS count_failed,
                COALESCE(SUM(CASE WHEN `order_status` NOT IN ('cancelled', 'failed') THEN `total_amount` ELSE 0 END), 0) AS total_revenue
            FROM `orders`
            WHERE `deleted_at` IS NULL
        ");
        $kpiRow = $kpiStmt->fetch(PDO::FETCH_ASSOC) ?: [];

        $kpis = [
            'total_orders' => (int) ($kpiRow['total_orders'] ?? 0),
            'confirmed' => (int) ($kpiRow['count_confirmed'] ?? 0),
            'processing' => (int) ($kpiRow['count_processing'] ?? 0),
            'shipped' => (int) ($kpiRow['count_shipped'] ?? 0),
            'delivered' => (int) ($kpiRow['count_delivered'] ?? 0),
            'cancelled' => (int) ($kpiRow['count_cancelled'] ?? 0),
            'returned' => (int) ($kpiRow['count_returned'] ?? 0),
            'refunded' => (int) ($kpiRow['count_refunded'] ?? 0),
            'failed' => (int) ($kpiRow['count_failed'] ?? 0),
            'pending' => (int) ($kpiRow['count_pending'] ?? 0),
            'total_revenue' => (float) ($kpiRow['total_revenue'] ?? 0.0),
        ];

        // 2. Tab Counts directly mapped from KPIs
        $statusCounts = [
            'all'        => $kpis['total_orders'],
            'confirmed'  => $kpis['confirmed'],
            'processing' => $kpis['processing'],
            'shipped'    => $kpis['shipped'],
            'delivered'  => $kpis['delivered'],
            'cancelled'  => $kpis['cancelled'],
            'returned'   => $kpis['returned'],
            'refunded'   => $kpis['refunded'],
            'failed'     => $kpis['failed'],
            'pending'    => $kpis['pending'],
        ];

        // 3. Build Filtered Query (Excluding soft-deleted)
        $whereClauses = ["o.deleted_at IS NULL"];
        $params = [];

        // Search (Order ID, Customer Name, Email, Phone)
        if (!empty($filters['search'])) {
            $searchTerm = trim((string) $filters['search']);
            $searchNum = ltrim($searchTerm, '#');
            $whereClauses[] = "(o.order_number LIKE :q_num OR o.customer_name LIKE :q_name OR o.customer_email LIKE :q_email OR o.customer_phone LIKE :q_phone)";
            $params['q_num'] = '%' . $searchNum . '%';
            $params['q_name'] = '%' . $searchTerm . '%';
            $params['q_email'] = '%' . $searchTerm . '%';
            $params['q_phone'] = '%' . $searchTerm . '%';
        }

        // Status filter
        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $st = strtolower(trim((string) $filters['status']));
            $allowed = ['pending', 'confirmed', 'processing', 'packed', 'shipped', 'delivered', 'cancelled', 'failed', 'returned', 'refunded'];
            if (in_array($st, $allowed, true)) {
                $whereClauses[] = "o.order_status = :filter_status";
                $params['filter_status'] = $st;
            }
        }

        // Payment Method filter
        if (!empty($filters['payment_method']) && $filters['payment_method'] !== 'all') {
            $pm = strtolower(trim((string) $filters['payment_method']));
            if (in_array($pm, ['zinipay', 'cod'], true)) {
                $whereClauses[] = "o.payment_method = :filter_pm";
                $params['filter_pm'] = $pm;
            }
        }

        // Payment Status filter
        if (!empty($filters['payment_status']) && $filters['payment_status'] !== 'all') {
            $ps = strtolower(trim((string) $filters['payment_status']));
            $allowedPs = ['pending', 'processing', 'completed', 'failed', 'cancelled', 'refunded'];
            if (in_array($ps, $allowedPs, true)) {
                $whereClauses[] = "o.payment_status = :filter_ps";
                $params['filter_ps'] = $ps;
            }
        }

        // Date range filters
        if (!empty($filters['date_from'])) {
            $whereClauses[] = "o.placed_at >= :date_from";
            $params['date_from'] = trim((string) $filters['date_from']) . ' 00:00:00';
        }

        if (!empty($filters['date_to'])) {
            $whereClauses[] = "o.placed_at <= :date_to";
            $params['date_to'] = trim((string) $filters['date_to']) . ' 23:59:59';
        }

        $whereSql = "WHERE " . implode(" AND ", $whereClauses);

        // Count filtered total
        $countStmt = $db->prepare("SELECT COUNT(*) FROM `orders` o {$whereSql}");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        // Fetch paginated data with payment details
        $dataSql = "
            SELECT o.*,
                   (SELECT COUNT(*) FROM `order_items` oi WHERE oi.order_id = o.id) AS item_count,
                   (SELECT COALESCE(SUM(oi_qty.quantity), 1) FROM `order_items` oi_qty WHERE oi_qty.order_id = o.id) AS total_quantity,
                   (SELECT oi2.product_name FROM `order_items` oi2 WHERE oi2.order_id = o.id ORDER BY oi2.id ASC LIMIT 1) AS first_item_name,
                   (SELECT oi3.thumbnail FROM `order_items` oi3 WHERE oi3.order_id = o.id ORDER BY oi3.id ASC LIMIT 1) AS first_item_thumb,
                   (SELECT 1 FROM `refund_proofs` rp WHERE rp.order_id = o.id LIMIT 1) AS has_refund_proof,
                   (SELECT p.gateway FROM `payments` p WHERE p.order_id = o.id ORDER BY p.id DESC LIMIT 1) AS payment_gateway
            FROM `orders` o
            {$whereSql}
            ORDER BY o.placed_at DESC, o.id DESC
            LIMIT {$perPage} OFFSET {$offset}
        ";

        $dataStmt = $db->prepare($dataSql);
        $dataStmt->execute($params);
        $orders = $dataStmt->fetchAll(PDO::FETCH_ASSOC);

        // Hydrate all line items for each order
        if (!empty($orders)) {
            $orderIds = array_column($orders, 'id');
            $placeholders = implode(',', array_fill(0, count($orderIds), '?'));
            $itemsStmt = $db->prepare("
                SELECT `id`, `order_id`, `product_id`, `product_name`, `quantity`, `price`, `thumbnail`, `sku`
                FROM `order_items`
                WHERE `order_id` IN ({$placeholders})
                ORDER BY `id` ASC
            ");
            $itemsStmt->execute($orderIds);
            $itemsByOrder = [];
            while ($itemRow = $itemsStmt->fetch(PDO::FETCH_ASSOC)) {
                $itemsByOrder[(int)$itemRow['order_id']][] = $itemRow;
            }

            foreach ($orders as &$ord) {
                $ord['items'] = $itemsByOrder[(int)$ord['id']] ?? [];
            }
            unset($ord);
        }

        $lastPage = max(1, (int) ceil($total / $perPage));

        return [
            'orders' => $orders,
            'total' => $total,
            'current_page' => $page,
            'per_page' => $perPage,
            'last_page' => $lastPage,
            'status_counts' => $statusCounts,
            'kpis' => $kpis,
        ];
    }

    /**
     * Soft-delete an order from admin view (backwards compatibility).
     */
    public function softDeleteOrderAdmin(int $orderId, ?string $adminName = null): bool
    {
        return $this->permanentDeleteOrderAdmin($orderId);
    }

    /**
     * Permanently delete an order and cascade/decrease all related data.
     * Decrements coupon used_count, decrements product sales_count, restores product/variant stock,
     * removes order items, payments, history, return requests, and the order itself completely from DB.
     */
    public function permanentDeleteOrderAdmin(int $orderId): bool
    {
        $db = $this->getConnection();

        // 1. Fetch order details
        $stmt = $db->prepare("SELECT * FROM `orders` WHERE `id` = :id LIMIT 1");
        $stmt->execute(['id' => $orderId]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$order) {
            return false;
        }

        // 2. Fetch order items
        $itemStmt = $db->prepare("SELECT product_id, variant_id, quantity FROM `order_items` WHERE `order_id` = :id");
        $itemStmt->execute(['id' => $orderId]);
        $items = $itemStmt->fetchAll(PDO::FETCH_ASSOC);

        // 3. Decrement coupon used_count if coupon was used
        if (!empty($order['coupon_code'])) {
            try {
                $cpStmt = $db->prepare("UPDATE `coupons` SET `used_count` = GREATEST(0, `used_count` - 1) WHERE `code` = :code");
                $cpStmt->execute(['code' => trim($order['coupon_code'])]);
            } catch (\Throwable $e) {}
        }

        // 4. Update product sales_count and restore stock if order wasn't cancelled/failed/returned
        $shouldRestoreStock = !in_array($order['order_status'] ?? '', ['cancelled', 'failed', 'returned'], true);

        foreach ($items as $item) {
            $pid = (int) ($item['product_id'] ?? 0);
            $vid = (int) ($item['variant_id'] ?? 0);
            $qty = (int) ($item['quantity'] ?? 0);

            if ($pid > 0 && $qty > 0) {
                try {
                    // Decrement sales count on product
                    $sStmt = $db->prepare("UPDATE `products` SET `sales_count` = GREATEST(0, `sales_count` - :qty) WHERE `id` = :pid");
                    $sStmt->execute(['qty' => $qty, 'pid' => $pid]);
                } catch (\Throwable $e) {}

                // Restore stock if applicable
                if ($shouldRestoreStock) {
                    try {
                        $stockStmt = $db->prepare("UPDATE `products` SET `stock` = `stock` + :qty WHERE `id` = :pid");
                        $stockStmt->execute(['qty' => $qty, 'pid' => $pid]);

                        if ($vid > 0) {
                            $vStockStmt = $db->prepare("UPDATE `product_variants` SET `stock` = `stock` + :qty WHERE `id` = :vid");
                            $vStockStmt->execute(['qty' => $qty, 'vid' => $vid]);
                        }
                    } catch (\Throwable $e) {}
                }
            }
        }

        // 5. Clean up any related tables that might have loose constraints or relations
        try {
            $db->prepare("DELETE FROM `coupon_usages` WHERE `order_id` = :id")->execute(['id' => $orderId]);
        } catch (\Throwable $e) {}
        try {
            $db->prepare("DELETE FROM `return_requests` WHERE `order_id` = :id")->execute(['id' => $orderId]);
        } catch (\Throwable $e) {}
        try {
            $db->prepare("DELETE FROM `service_requests` WHERE `order_id` = :id")->execute(['id' => $orderId]);
        } catch (\Throwable $e) {}
        try {
            $db->prepare("DELETE FROM `refund_proofs` WHERE `order_id` = :id")->execute(['id' => $orderId]);
        } catch (\Throwable $e) {}
        try {
            $db->prepare("UPDATE `support_tickets` SET `order_id` = NULL WHERE `order_id` = :id")->execute(['id' => $orderId]);
        } catch (\Throwable $e) {}
        try {
            $db->prepare("DELETE FROM `order_items` WHERE `order_id` = :id")->execute(['id' => $orderId]);
        } catch (\Throwable $e) {}
        try {
            $db->prepare("DELETE FROM `order_status_history` WHERE `order_id` = :id")->execute(['id' => $orderId]);
        } catch (\Throwable $e) {}
        try {
            $db->prepare("DELETE FROM `payments` WHERE `order_id` = :id")->execute(['id' => $orderId]);
        } catch (\Throwable $e) {}
        try {
            $db->prepare("DELETE FROM `shipments` WHERE `order_id` = :id")->execute(['id' => $orderId]);
        } catch (\Throwable $e) {}

        // 6. Delete order permanently
        $delStmt = $db->prepare("DELETE FROM `orders` WHERE `id` = :id");
        return $delStmt->execute(['id' => $orderId]);
    }

    /**
     * Update Courier & Tracking Code for an order.
     */
    public function updateTrackingAdmin(int $orderId, ?string $courierName, ?string $trackingCode, ?string $adminName = null): bool
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("
            UPDATE `orders`
            SET `courier_name` = :courier,
                `tracking_code` = :tracking,
                `updated_at` = NOW()
            WHERE `id` = :id
        ");
        $result = $stmt->execute([
            'courier' => !empty($courierName) ? trim($courierName) : null,
            'tracking' => !empty($trackingCode) ? trim($trackingCode) : null,
            'id' => $orderId,
        ]);
        if ($result) {
            $desc = "Tracking details updated: " . ($courierName ?: 'Courier') . " - " . ($trackingCode ?: 'N/A');
            $this->recordStatusHistory($orderId, 'tracking_updated', $adminName ?? 'Administrator', $desc);
        }
        return $result;
    }

    /**
     * Record an entry in order_status_history.
     */
    public function recordStatusHistory(int $orderId, string $status, ?string $adminName = null, ?string $notes = null, bool $notified = false): bool
    {
        try {
            $db = $this->getConnection();
            $stmt = $db->prepare("
                INSERT INTO `order_status_history` (`order_id`, `status`, `notes`, `notified_customer`, `created_at`)
                VALUES (:oid, :status, :notes, :notified, NOW())
            ");
            $formattedNotes = ($adminName ? "[{$adminName}] " : '') . ($notes ?? "Status updated to " . ucfirst($status));
            return $stmt->execute([
                'oid' => $orderId,
                'status' => $status,
                'notes' => $formattedNotes,
                'notified' => $notified ? 1 : 0,
            ]);
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Find an order for Admin Details View (PRD Section 91).
     *
     * @param int $id
     * @return array|null
     */
    public function findOrderForAdmin(int $id): ?array
    {
        $db = $this->getConnection();

        $stmt = $db->prepare("SELECT * FROM `orders` WHERE `id` = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$order) {
            return null;
        }

        $orderId = (int) $order['id'];

        // 1. Fetch Order Items
        $itemsStmt = $db->prepare("SELECT * FROM `order_items` WHERE `order_id` = :oid ORDER BY `id` ASC");
        $itemsStmt->execute(['oid' => $orderId]);
        $order['items'] = $itemsStmt->fetchAll(PDO::FETCH_ASSOC);

        // 2. Fetch Status History Timeline
        $histStmt = $db->prepare("SELECT * FROM `order_status_history` WHERE `order_id` = :oid ORDER BY `created_at` ASC, `id` ASC");
        $histStmt->execute(['oid' => $orderId]);
        $order['history'] = $histStmt->fetchAll(PDO::FETCH_ASSOC);

        // 3. Fetch Payment Record
        $payStmt = $db->prepare("SELECT * FROM `payments` WHERE `order_id` = :oid ORDER BY `id` DESC LIMIT 1");
        $payStmt->execute(['oid' => $orderId]);
        $order['payment'] = $payStmt->fetch(PDO::FETCH_ASSOC) ?: null;

        // 4. Fetch Associated Registered Customer Details (if applicable)
        $userId = !empty($order['user_id']) ? (int) $order['user_id'] : null;
        if ($userId) {
            $userStmt = $db->prepare("
                SELECT u.id, u.name, u.email, u.phone, u.status, u.created_at,
                       (SELECT COUNT(*) FROM `orders` WHERE `user_id` = u.id) AS total_orders_count,
                       (SELECT COALESCE(SUM(total_amount), 0) FROM `orders` WHERE `user_id` = u.id AND `order_status` != 'cancelled') AS total_spent
                FROM `users` u
                WHERE u.id = :uid
                LIMIT 1
            ");
            $userStmt->execute(['uid' => $userId]);
            $order['customer_profile'] = $userStmt->fetch(PDO::FETCH_ASSOC) ?: null;
        } else {
            $order['customer_profile'] = null;
        }

        return $order;
    }

    /**
     * Update order details, status, payment, and internal notes from admin console.
     *
     * @param int $orderId
     * @param array $data
     * @param string|null $adminName
     * @return bool
     */
    public function updateOrderAdmin(int $orderId, array $data, ?string $adminName = null): bool
    {
        $db = $this->getConnection();

        // 1. Fetch current order state
        $stmt = $db->prepare("SELECT * FROM `orders` WHERE `id` = :id LIMIT 1");
        $stmt->execute(['id' => $orderId]);
        $currentOrder = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$currentOrder) {
            return false;
        }

        $fieldsToUpdate = [];
        $params = ['id' => $orderId];

        $oldStatus = strtolower((string) ($currentOrder['order_status'] ?? 'pending'));
        $newStatus = isset($data['order_status']) ? strtolower(trim((string) $data['order_status'])) : null;
        $statusChanged = false;

        if ($newStatus !== null && $newStatus !== $oldStatus) {
            $allowedStatuses = ['pending', 'confirmed', 'processing', 'packed', 'shipped', 'delivered', 'cancelled', 'failed', 'returned', 'refunded'];
            if (in_array($newStatus, $allowedStatuses, true)) {
                $fieldsToUpdate[] = "`order_status` = :order_status";
                $params['order_status'] = $newStatus;
                $statusChanged = true;

                // When delivered: record delivered_at timestamp, and if COD, mark payment completed
                if ($newStatus === 'delivered') {
                    $fieldsToUpdate[] = "`delivered_at` = NOW()";
                    if (($currentOrder['payment_method'] ?? '') === 'cod' && ($currentOrder['payment_status'] ?? '') !== 'completed') {
                        $fieldsToUpdate[] = "`payment_status` = 'completed'";
                    }
                }

                // When returned: record returned_at timestamp and restore inventory
                if ($newStatus === 'returned') {
                    $fieldsToUpdate[] = "`returned_at` = NOW()";
                    if ($oldStatus !== 'cancelled') {
                        try {
                            $itemsStmt = $db->prepare("SELECT product_id, variant_id, quantity FROM `order_items` WHERE `order_id` = :oid");
                            $itemsStmt->execute(['oid' => $orderId]);
                            $items = $itemsStmt->fetchAll(PDO::FETCH_ASSOC);
                            foreach ($items as $item) {
                                $qty = (int) $item['quantity'];
                                if ($qty > 0) {
                                    if (!empty($item['product_id'])) {
                                        $db->prepare("UPDATE `products` SET `stock` = `stock` + :qty WHERE `id` = :pid")
                                           ->execute(['qty' => $qty, 'pid' => (int) $item['product_id']]);
                                    }
                                    if (!empty($item['variant_id'])) {
                                        $db->prepare("UPDATE `product_variants` SET `stock` = `stock` + :qty WHERE `id` = :vid")
                                           ->execute(['qty' => $qty, 'vid' => (int) $item['variant_id']]);
                                    }
                                }
                            }
                        } catch (\Throwable $e) {
                            // Non-blocking
                        }
                    }
                }

                // When refunded: automatically set order payment_status to refunded, record refunded_at, and sync return_requests & payments
                if ($newStatus === 'refunded') {
                    $fieldsToUpdate[] = "`refunded_at` = NOW()";
                    $fieldsToUpdate[] = "`payment_status` = 'refunded'";
                    try {
                        $retStmt = $db->prepare("UPDATE `return_requests` SET `status` = 'refunded', `updated_at` = NOW() WHERE `order_id` = :oid");
                        $retStmt->execute(['oid' => $orderId]);

                        $payStmt = $db->prepare("UPDATE `payments` SET `status` = 'refunded', `updated_at` = NOW() WHERE `order_id` = :oid");
                        $payStmt->execute(['oid' => $orderId]);
                    } catch (\Throwable $e) {
                        // Continue
                    }
                }
            }
        }

        // Payment status update
        if (!empty($data['payment_status'])) {
            $newPaymentStatus = strtolower(trim((string) $data['payment_status']));
            $allowedPaymentStatuses = ['pending', 'processing', 'completed', 'failed', 'cancelled', 'refunded'];
            if (in_array($newPaymentStatus, $allowedPaymentStatuses, true)) {
                $fieldsToUpdate[] = "`payment_status` = :payment_status";
                $params['payment_status'] = $newPaymentStatus;

                // Sync payments table if record exists
                $payStmt = $db->prepare("
                    UPDATE `payments`
                    SET `status` = :pstatus, `updated_at` = NOW()
                    WHERE `order_id` = :oid
                ");
                $payStmt->execute(['pstatus' => $newPaymentStatus, 'oid' => $orderId]);
            }
        }

        // Internal notes update (PRD Section 91: "Admin notes must never appear to customer.")
        if (isset($data['internal_notes'])) {
            $fieldsToUpdate[] = "`internal_notes` = :internal_notes";
            $params['internal_notes'] = trim((string) $data['internal_notes']);
        }

        // Shipping address updates if corrected by admin
        if (!empty($data['shipping_address'])) {
            $fieldsToUpdate[] = "`shipping_address` = :shipping_address";
            $params['shipping_address'] = trim((string) $data['shipping_address']);
        }
        if (!empty($data['shipping_district'])) {
            $fieldsToUpdate[] = "`shipping_district` = :shipping_district";
            $params['shipping_district'] = trim((string) $data['shipping_district']);
        }
        if (isset($data['shipping_area'])) {
            $fieldsToUpdate[] = "`shipping_area` = :shipping_area";
            $params['shipping_area'] = trim((string) $data['shipping_area']);
        }

        if (empty($fieldsToUpdate)) {
            return true; // Nothing changed
        }

        $fieldsToUpdate[] = "`updated_at` = NOW()";

        $sql = "UPDATE `orders` SET " . implode(", ", $fieldsToUpdate) . " WHERE `id` = :id";
        $upStmt = $db->prepare($sql);
        $executed = $upStmt->execute($params);

        // Record status history and notify customer & admin if status changed
        if ($executed && $statusChanged) {
            $note = !empty($data['status_notes'])
                ? trim((string) $data['status_notes'])
                : "Status changed from " . ucfirst($oldStatus) . " to " . ucfirst($newStatus) . " by " . ($adminName ?? 'Admin');

            $histStmt = $db->prepare("
                INSERT INTO `order_status_history` (`order_id`, `status`, `notes`, `notified_customer`, `created_at`)
                VALUES (:oid, :status, :notes, 1, NOW())
            ");
            $histStmt->execute([
                'oid' => $orderId,
                'status' => $newStatus,
                'notes' => $note,
            ]);

            $orderNum = $currentOrder['order_number'] ?? ('#' . $orderId);
            $customerName = (string) ($currentOrder['customer_name'] ?? 'Customer');

            // Dispatch customer notification if customer is a registered user
            $userId = !empty($currentOrder['user_id']) ? (int) $currentOrder['user_id'] : null;
            if ($userId) {
                $notifRepo = new NotificationRepository($db);
                $notifType = in_array($newStatus, ['shipped', 'delivered'], true) ? 'delivery' : 'order';

                $statusMessages = [
                    'confirmed' => "Your order {$orderNum} has been confirmed.",
                    'processing' => "Your order {$orderNum} is now being processed by our warehouse team.",
                    'packed' => "Hardware items for order {$orderNum} have been packed and inspected.",
                    'shipped' => "Your package for order {$orderNum} has been dispatched with courier.",
                    'delivered' => "Your package for order {$orderNum} has been delivered. Thank you for shopping with us!",
                    'cancelled' => "Your order {$orderNum} has been cancelled.",
                    'returned' => "Return status recorded for order {$orderNum}. You may now appeal for a refund from your tracking page if payment was completed.",
                    'refunded' => "Payment refund has been processed for order {$orderNum}.",
                ];

                $msg = $statusMessages[$newStatus] ?? "Your order {$orderNum} status is now " . ucfirst($newStatus) . ".";

                $notifRepo->createNotification(
                    $userId,
                    $notifType,
                    "Order {$orderNum} " . ucfirst($newStatus),
                    $msg,
                    "/account/orders"
                );
            }

            // Dispatch Admin activity notification to Admin Notifications Center (Order Status tab)
            try {
                $adminNotifRepo = new NotificationRepository($db);
                $adminNotifRepo->createNotification(
                    null,
                    'order_status',
                    "Order #{$orderNum} Status Updated",
                    "Order #{$orderNum} ({$customerName}) status set to " . ucfirst($newStatus) . ".",
                    "/admin/orders?status={$newStatus}"
                );
            } catch (\Throwable $e) {
                // Non-blocking
            }
        }

        return $executed;
    }

    /**
     * Cancel an order from admin console and restore inventory stock.
     *
     * @param int $orderId
     * @param string|null $reason
     * @param string|null $adminName
     * @return bool
     */
    public function cancelOrderAdmin(int $orderId, ?string $reason = null, ?string $adminName = null): bool
    {
        $db = $this->getConnection();

        $stmt = $db->prepare("SELECT * FROM `orders` WHERE `id` = :id LIMIT 1");
        $stmt->execute(['id' => $orderId]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$order) {
            return false;
        }

        if ($order['order_status'] === 'cancelled') {
            return true; // Already cancelled
        }

        $cancelReason = !empty($reason) ? trim($reason) : 'Cancelled by store administration';
        $note = "Order cancelled by " . ($adminName ?? 'Admin') . ". Reason: " . $cancelReason;

        // 1. Update order status
        $upStmt = $db->prepare("
            UPDATE `orders`
            SET `order_status` = 'cancelled', `updated_at` = NOW()
            WHERE `id` = :id
        ");
        $upStmt->execute(['id' => $orderId]);

        // 2. Insert audit status record
        $histStmt = $db->prepare("
            INSERT INTO `order_status_history` (`order_id`, `status`, `notes`, `notified_customer`, `created_at`)
            VALUES (:oid, 'cancelled', :notes, 1, NOW())
        ");
        $histStmt->execute([
            'oid' => $orderId,
            'notes' => $note,
        ]);

        // 3. Restore inventory stock for all line items
        $itemsStmt = $db->prepare("SELECT product_id, variant_id, quantity FROM `order_items` WHERE `order_id` = :oid");
        $itemsStmt->execute(['oid' => $orderId]);
        $items = $itemsStmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($items as $item) {
            $qty = (int) $item['quantity'];
            if ($qty > 0) {
                if (!empty($item['product_id'])) {
                    $pStmt = $db->prepare("UPDATE `products` SET `stock` = `stock` + :qty WHERE `id` = :pid");
                    $pStmt->execute(['qty' => $qty, 'pid' => (int) $item['product_id']]);
                }
                if (!empty($item['variant_id'])) {
                    $vStmt = $db->prepare("UPDATE `product_variants` SET `stock` = `stock` + :qty WHERE `id` = :vid");
                    $vStmt->execute(['qty' => $qty, 'vid' => (int) $item['variant_id']]);
                }
            }
        }

        // 4. Notify customer
        $userId = !empty($order['user_id']) ? (int) $order['user_id'] : null;
        if ($userId) {
            $notifRepo = new NotificationRepository($db);
            $orderNum = $order['order_number'] ?? ('#' . $orderId);
            $notifRepo->createNotification(
                $userId,
                'order',
                "Order {$orderNum} Cancelled",
                "Your order {$orderNum} has been cancelled. Note: {$cancelReason}",
                "/account/orders"
            );
        }

        try {
            $mailService = new \App\Services\Mail\MailService();
            $mailService->sendOrderCancelled($order, $cancelReason);
        } catch (\Throwable $mailErr) {
            // Non-blocking email dispatch
        }

        return true;
    }

    /**
     * Customer Self-Service Order Cancellation with strict verification.
     */
    public function cancelOrderCustomer(int $userId, string $orderNumber, string $reason): array
    {
        $db = $this->getConnection();

        $stmt = $db->prepare("SELECT * FROM `orders` WHERE `user_id` = :uid AND `order_number` = :num LIMIT 1");
        $stmt->execute(['uid' => $userId, 'num' => $orderNumber]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$order) {
            return ['success' => false, 'message' => 'Order not found or unauthorized.'];
        }

        $orderId = (int) $order['id'];
        $currentStatus = strtolower((string) ($order['order_status'] ?? ''));

        // Cancellation eligibility check
        $eligibleStatuses = ['pending', 'confirmed', 'processing'];
        if (!in_array($currentStatus, $eligibleStatuses, true)) {
            if ($currentStatus === 'cancelled') {
                return ['success' => false, 'message' => 'This order has already been cancelled.'];
            }
            if (in_array($currentStatus, ['shipped', 'packed', 'delivered'])) {
                return ['success' => false, 'message' => 'This order has already been processed or dispatched and cannot be cancelled online. Please contact support or request a return upon delivery.'];
            }
            return ['success' => false, 'message' => "Orders with status '{$order['order_status']}' cannot be cancelled."];
        }

        $cancelReason = !empty($reason) ? trim($reason) : 'Customer cancelled through dashboard';
        $note = "Customer Cancellation: " . $cancelReason;

        // 1. Update order status
        $upStmt = $db->prepare("
            UPDATE `orders`
            SET `order_status` = 'cancelled', `updated_at` = NOW()
            WHERE `id` = :id
        ");
        $upStmt->execute(['id' => $orderId]);

        // 2. Insert audit status record
        $histStmt = $db->prepare("
            INSERT INTO `order_status_history` (`order_id`, `status`, `notes`, `notified_customer`, `created_at`)
            VALUES (:oid, 'cancelled', :notes, 1, NOW())
        ");
        $histStmt->execute([
            'oid' => $orderId,
            'notes' => $note,
        ]);

        // 3. Restore inventory stock
        $itemsStmt = $db->prepare("SELECT product_id, variant_id, quantity FROM `order_items` WHERE `order_id` = :oid");
        $itemsStmt->execute(['oid' => $orderId]);
        $items = $itemsStmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($items as $item) {
            $qty = (int) $item['quantity'];
            if ($qty > 0) {
                if (!empty($item['product_id'])) {
                    $pStmt = $db->prepare("UPDATE `products` SET `stock` = `stock` + :qty WHERE `id` = :pid");
                    $pStmt->execute(['qty' => $qty, 'pid' => (int) $item['product_id']]);
                }
                if (!empty($item['variant_id'])) {
                    $vStmt = $db->prepare("UPDATE `product_variants` SET `stock` = `stock` + :qty WHERE `id` = :vid");
                    $vStmt->execute(['qty' => $qty, 'vid' => (int) $item['variant_id']]);
                }
            }
        }

        // 4. Send customer confirmation notification
        $notifRepo = new NotificationRepository($db);
        $notifRepo->createNotification(
            $userId,
            'order',
            "Order #{$orderNumber} Cancelled",
            "Your order #{$orderNumber} has been successfully cancelled. Reason: {$cancelReason}.",
            "/account/orders/{$orderNumber}"
        );

        // 5. Dispatch activity notification to Admin Notifications Center (Order tab)
        try {
            $customerName = (string) ($order['customer_name'] ?? 'Customer');
            $notifRepo->createNotification(
                null,
                'order',
                "Order #{$orderNumber} Cancelled",
                "Customer {$customerName} cancelled Order #{$orderNumber}.",
                "/admin/orders?status=cancelled"
            );
        } catch (\Throwable $e) {
            // Non-blocking
        }

        try {
            $mailService = new \App\Services\Mail\MailService();
            $mailService->sendOrderCancelled($order, $cancelReason);
        } catch (\Throwable $mailErr) {
            // Non-blocking email dispatch
        }

        return ['success' => true, 'message' => "Order #{$orderNumber} has been successfully cancelled."];
    }

    /**
     * Get delivered items eligible for return (delivered orders within 7-day policy window,
     * excluding items already returned/under review).
     */
    public function getReturnableOrderItems(int $userId): array
    {
        $db = $this->getConnection();
        $sql = "SELECT oi.id AS order_item_id,
                       oi.product_id,
                       oi.product_name,
                       oi.sku,
                       oi.price,
                       oi.quantity,
                       oi.thumbnail,
                       o.id AS order_id,
                       o.order_number,
                       o.placed_at,
                       o.delivered_at,
                       p.slug AS product_slug
                FROM `order_items` oi
                JOIN `orders` o ON oi.order_id = o.id
                LEFT JOIN `products` p ON oi.product_id = p.id
                LEFT JOIN `return_requests` rr ON rr.order_item_id = oi.id AND rr.status NOT IN ('rejected')
                WHERE o.user_id = ? 
                  AND o.order_status = 'delivered'
                  AND (
                      (o.delivered_at IS NOT NULL AND o.delivered_at >= DATE_SUB(NOW(), INTERVAL 7 DAY))
                      OR (o.delivered_at IS NULL AND o.updated_at >= DATE_SUB(NOW(), INTERVAL 7 DAY))
                  )
                  AND rr.id IS NULL
                ORDER BY o.placed_at DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Check if an order is eligible for refund.
     * Business rules:
     * 1. If COD: ONLY eligible if it reached 'delivered' status first (payment collected), and is now 'returned'.
     *    If customer rejected COD on arrival (shipped -> returned without delivered), they paid 0, so NO refund.
     * 2. If Online Paid: eligible if order is 'returned' (whether delivered or rejected) OR 'cancelled'.
     */
    public function isEligibleForRefund(array|Order $order): bool
    {
        $arr = is_array($order) ? $order : $order->toArray();
        $status = strtolower((string)($arr['order_status'] ?? ''));
        $payMethod = strtolower((string)($arr['payment_method'] ?? 'zinipay'));
        $payStatus = strtolower((string)($arr['payment_status'] ?? 'pending'));
        $deliveredAt = $arr['delivered_at'] ?? null;

        if (!in_array($status, ['returned', 'cancelled'], true)) {
            return false;
        }

        // Cancelled orders: ONLY eligible if online paid
        if ($status === 'cancelled') {
            return ($payMethod !== 'cod' && in_array($payStatus, ['completed', 'paid', 'refunded'], true));
        }

        // Returned orders:
        if ($status === 'returned') {
            // Online paid: always eligible because customer paid upfront
            if ($payMethod !== 'cod') {
                return true;
            }
            // COD: ONLY if it was previously delivered (meaning payment was collected)
            return !empty($deliveredAt) && in_array($payStatus, ['completed', 'paid', 'refunded'], true);
        }

        return false;
    }

    /**
     * Check if a delivered order is within the 7-day return window.
     */
    public function isWithinReturnWindow(array|Order $order): bool
    {
        $arr = is_array($order) ? $order : $order->toArray();
        if (strtolower((string)($arr['order_status'] ?? '')) !== 'delivered') {
            return false;
        }
        $deliveredAt = $arr['delivered_at'] ?? null;
        if (empty($deliveredAt)) {
            return false;
        }
        return (time() - strtotime((string)$deliveredAt)) <= (7 * 86400);
    }

    /**
     * Save or update refund proof from Admin.
     */
    public function saveRefundProof(int $orderId, string|array $transactionId, float $amount = 0.0, string $refundDate = '', ?string $proofImage = null): bool
    {
        if (is_array($transactionId)) {
            $proofData = $transactionId;
            $transactionId = (string) ($proofData['transaction_id'] ?? '');
            $amount = (float) ($proofData['amount'] ?? $amount);
            $refundDate = (string) ($proofData['refund_date'] ?? $refundDate);
            $proofImage = !empty($proofData['proof_image']) ? (string)$proofData['proof_image'] : $proofImage;
        }

        $db = $this->getConnection();

        // 1. Insert or update refund_proofs table
        $stmt = $db->prepare("
            INSERT INTO `refund_proofs` (`order_id`, `transaction_id`, `amount`, `refund_date`, `proof_image`, `created_at`, `updated_at`)
            VALUES (:oid, :tx, :amt, :rdate, :img, NOW(), NOW())
            ON DUPLICATE KEY UPDATE 
                `transaction_id` = VALUES(`transaction_id`),
                `amount` = VALUES(`amount`),
                `refund_date` = VALUES(`refund_date`),
                `proof_image` = COALESCE(VALUES(`proof_image`), `proof_image`),
                `updated_at` = NOW()
        ");
        $stmt->execute([
            'oid' => $orderId,
            'tx' => $transactionId,
            'amt' => $amount,
            'rdate' => $refundDate,
            'img' => $proofImage,
        ]);

        // 2. Update orders table status to refunded
        $upStmt = $db->prepare("
            UPDATE `orders`
            SET `order_status` = 'refunded',
                `payment_status` = 'refunded',
                `refunded_at` = NOW(),
                `updated_at` = NOW()
            WHERE `id` = :oid
        ");
        $upStmt->execute(['oid' => $orderId]);

        // 3. Record status history
        $this->recordStatusHistory($orderId, 'refunded', 'Admin', "Refund proof submitted. Txn ID: {$transactionId}, Amount: ৳{$amount}", true);

        // 4. Notify customer
        $o = $this->findById($orderId);
        if ($o && !empty($o->user_id)) {
            $notifRepo = new NotificationRepository($db);
            $orderNum = $o->order_number ?? ('#' . $orderId);
            $notifRepo->createNotification(
                (int)$o->user_id,
                'order',
                "Refund Issued for Order {$orderNum}",
                "Your refund of ৳{$amount} has been processed (Txn ID: {$transactionId}). View proof in your dashboard.",
                "/account/returns"
            );
        }

        return true;
    }

    /**
     * Get refund proof for an order.
     */
    public function getRefundProof(int $orderId): ?array
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("SELECT * FROM `refund_proofs` WHERE `order_id` = :oid LIMIT 1");
        $stmt->execute(['oid' => $orderId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Customer requests a return for a delivered order within 7 days.
     */
    public function requestCustomerReturn(int $orderId, int $userId, string $reason): array
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("SELECT * FROM `orders` WHERE `id` = :id AND `user_id` = :uid LIMIT 1");
        $stmt->execute(['id' => $orderId, 'uid' => $userId]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$order) {
            return ['success' => false, 'message' => 'Order not found.'];
        }

        if ($order['order_status'] !== 'delivered') {
            return ['success' => false, 'message' => 'Only delivered orders can be returned.'];
        }

        if (!$this->isWithinReturnWindow($order)) {
            return ['success' => false, 'message' => 'The 7-day return window for this order has expired.'];
        }

        $cleanReason = trim($reason);
        if (empty($cleanReason)) {
            return ['success' => false, 'message' => 'Please provide a valid reason for return.'];
        }

        // Update orders table
        $upStmt = $db->prepare("
            UPDATE `orders`
            SET `return_requested` = 1,
                `return_reason` = :reason,
                `return_requested_at` = NOW(),
                `updated_at` = NOW()
            WHERE `id` = :id
        ");
        $upStmt->execute(['reason' => $cleanReason, 'id' => $orderId]);

        // Create record in return_requests table
        $retRepo = new ReturnRequestRepository($db);
        $retRepo->createReturnRequest([
            'user_id' => $userId,
            'order_id' => $orderId,
            'reason' => 'other',
            'description' => $cleanReason,
            'refund_amount' => (float)($order['total_amount'] ?? 0.0),
        ]);

        // Record status history
        $this->recordStatusHistory($orderId, 'return_requested', 'Customer', "Customer requested return: {$cleanReason}", false);

        // Notify Admin
        $orderNum = $order['order_number'] ?? ('#' . $orderId);
        $customerName = $order['customer_name'] ?? 'Customer';
        (new NotificationRepository($db))->createNotification(
            null,
            'order',
            "Return Requested for Order #{$orderNum}",
            "{$customerName} requested a return for Order #{$orderNum}. Reason: {$cleanReason}",
            "/admin/orders?status=delivered"
        );

        return ['success' => true, 'message' => 'Return request submitted successfully.'];
    }

    /**
     * Customer requests refund for an eligible returned/cancelled order.
     */
    public function requestCustomerRefund(int $orderId, int $userId): array
    {
        $db = $this->getConnection();
        $stmt = $db->prepare("SELECT * FROM `orders` WHERE `id` = :id AND `user_id` = :uid LIMIT 1");
        $stmt->execute(['id' => $orderId, 'uid' => $userId]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$order) {
            return ['success' => false, 'message' => 'Order not found.'];
        }

        if (!$this->isEligibleForRefund($order)) {
            return ['success' => false, 'message' => 'This order is not eligible for refund.'];
        }

        // Update orders table
        $upStmt = $db->prepare("
            UPDATE `orders`
            SET `refund_requested` = 1,
                `refund_requested_at` = NOW(),
                `updated_at` = NOW()
            WHERE `id` = :id
        ");
        $upStmt->execute(['id' => $orderId]);

        // Record history
        $this->recordStatusHistory($orderId, 'refund_requested', 'Customer', "Customer requested payment refund", false);

        // Notify Admin
        $orderNum = $order['order_number'] ?? ('#' . $orderId);
        $customerName = $order['customer_name'] ?? 'Customer';
        (new NotificationRepository($db))->createNotification(
            null,
            'order',
            "Refund Requested for Order #{$orderNum}",
            "{$customerName} requested refund for Order #{$orderNum} (৳{$order['total_amount']}).",
            "/admin/orders?status=" . $order['order_status']
        );

        return ['success' => true, 'message' => 'Refund request submitted successfully.'];
    }

    /**
     * Get all structured data for Customer Returns & Refunds Page (5 Tabs).
     */
    public function getReturnsAndRefundsData(int $userId): array
    {
        $db = $this->getConnection();

        // Helper to hydrate items
        $hydrateOrders = function(array $orders) use ($db) {
            if (empty($orders)) return [];
            $orderIds = array_column($orders, 'id');
            $placeholders = implode(',', array_fill(0, count($orderIds), '?'));
            $stmt = $db->prepare("
                SELECT oi.*, p.slug AS product_slug 
                FROM `order_items` oi 
                LEFT JOIN `products` p ON oi.product_id = p.id
                WHERE oi.order_id IN ({$placeholders}) 
                ORDER BY oi.id ASC
            ");
            $stmt->execute($orderIds);
            $itemsByOrder = [];
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $itemsByOrder[(int)$row['order_id']][] = $row;
            }
            foreach ($orders as &$ord) {
                $ord['items'] = $itemsByOrder[(int)$ord['id']] ?? [];
            }
            unset($ord);
            return $orders;
        };

        // Tab 1: Returnable products
        // Orders delivered within 7 days where return_requested = 0
        $t1Stmt = $db->prepare("
            SELECT * FROM `orders` 
            WHERE `user_id` = :uid 
              AND `deleted_at` IS NULL
              AND `order_status` = 'delivered'
              AND `return_requested` = 0
              AND `delivered_at` IS NOT NULL
              AND `delivered_at` >= DATE_SUB(NOW(), INTERVAL 7 DAY)
            ORDER BY `delivered_at` DESC
        ");
        $t1Stmt->execute(['uid' => $userId]);
        $returnableOrders = $hydrateOrders($t1Stmt->fetchAll(PDO::FETCH_ASSOC));

        // Tab 2: Active return requests
        // return_requested = 1 AND order_status NOT IN ('returned', 'refunded')
        $t2Stmt = $db->prepare("
            SELECT * FROM `orders` 
            WHERE `user_id` = :uid 
              AND `deleted_at` IS NULL
              AND `return_requested` = 1
              AND `order_status` NOT IN ('returned', 'refunded')
            ORDER BY `return_requested_at` DESC, `id` DESC
        ");
        $t2Stmt->execute(['uid' => $userId]);
        $activeReturnOrders = $hydrateOrders($t2Stmt->fetchAll(PDO::FETCH_ASSOC));

        // Tab 3: Refundable products
        // Eligible for refund, but refund_requested = 0
        // Cases:
        // A) returned + online payment
        // B) returned + COD + delivered_at IS NOT NULL
        // C) cancelled + online payment
        $t3Stmt = $db->prepare("
            SELECT * FROM `orders` 
            WHERE `user_id` = :uid 
              AND `deleted_at` IS NULL
              AND `refund_requested` = 0
              AND `order_status` != 'refunded'
              AND (
                  (`order_status` = 'returned' AND (`payment_method` != 'cod' OR (`payment_method` = 'cod' AND `delivered_at` IS NOT NULL)))
                  OR
                  (`order_status` = 'cancelled' AND `payment_method` != 'cod')
              )
            ORDER BY `updated_at` DESC
        ");
        $t3Stmt->execute(['uid' => $userId]);
        $refundableOrders = $hydrateOrders($t3Stmt->fetchAll(PDO::FETCH_ASSOC));

        // Tab 4: Active refund requests
        // refund_requested = 1 AND order_status != 'refunded'
        $t4Stmt = $db->prepare("
            SELECT * FROM `orders` 
            WHERE `user_id` = :uid 
              AND `deleted_at` IS NULL
              AND `refund_requested` = 1
              AND `order_status` != 'refunded'
            ORDER BY `refund_requested_at` DESC, `id` DESC
        ");
        $t4Stmt->execute(['uid' => $userId]);
        $activeRefundOrders = $hydrateOrders($t4Stmt->fetchAll(PDO::FETCH_ASSOC));

        // Tab 5: Refunded products
        // order_status = 'refunded', join with refund_proofs
        $t5Stmt = $db->prepare("
            SELECT o.*, 
                   rp.transaction_id AS proof_transaction_id,
                   rp.amount AS proof_amount,
                   rp.refund_date AS proof_refund_date,
                   rp.proof_image AS proof_image
            FROM `orders` o
            LEFT JOIN `refund_proofs` rp ON rp.order_id = o.id
            WHERE o.user_id = :uid 
              AND o.deleted_at IS NULL
              AND o.order_status = 'refunded'
            ORDER BY o.refunded_at DESC, o.updated_at DESC
        ");
        $t5Stmt->execute(['uid' => $userId]);
        $refundedOrders = $hydrateOrders($t5Stmt->fetchAll(PDO::FETCH_ASSOC));

        return [
            'returnable_items'       => $returnableOrders,
            'active_return_requests' => $activeReturnOrders,
            'refundable_items'       => $refundableOrders,
            'active_refund_requests' => $activeRefundOrders,
            'refunded_items'         => $refundedOrders,
            'returnableItems'        => $returnableOrders,
            'activeReturnRequests'   => $activeReturnOrders,
            'refundableItems'        => $refundableOrders,
            'activeRefundRequests'   => $activeRefundOrders,
            'refundedItems'          => $refundedOrders,
        ];
    }
}



