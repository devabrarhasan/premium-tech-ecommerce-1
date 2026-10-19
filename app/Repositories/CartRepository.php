<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Repositories\CouponRepository;
use PDO;

class CartRepository extends BaseRepository
{
    protected string $table = 'carts';
    protected ?string $modelClass = Cart::class;

    /**
     * Standard shipping cost in BDT.
     */
    public const STANDARD_SHIPPING_FEE = 120.00;

    /**
     * Threshold for free shipping in BDT.
     */
    public const FREE_SHIPPING_THRESHOLD = 50000.00;

    /**
     * Retrieve or instantiate the active Cart for a user or session.
     */
    public function getOrCreateCart(?int $userId, ?string $sessionId): Cart
    {
        $db = $this->getConnection();

        // 1. If user is logged in, find customer cart
        if ($userId !== null && $userId > 0) {
            $stmt = $db->prepare("SELECT * FROM `carts` WHERE `user_id` = ? ORDER BY `id` DESC LIMIT 1");
            $stmt->execute([$userId]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($row) {
                $userCart = new Cart($row);
                // If there is an active guest session, merge its contents into user cart
                if ($sessionId !== null && $sessionId !== '') {
                    $this->mergeGuestCart($userId, $sessionId, (int) $userCart->id);
                }
                return $userCart;
            }

            // User has no cart yet, but might have a guest cart from current session
            if ($sessionId !== null && $sessionId !== '') {
                $stmt = $db->prepare("SELECT * FROM `carts` WHERE `session_id` = ? AND `user_id` IS NULL ORDER BY `id` DESC LIMIT 1");
                $stmt->execute([$sessionId]);
                $guestRow = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($guestRow) {
                    // Claim guest cart for this user
                    $updateStmt = $db->prepare("UPDATE `carts` SET `user_id` = ? WHERE `id` = ?");
                    $updateStmt->execute([$userId, $guestRow['id']]);
                    $guestRow['user_id'] = $userId;
                    return new Cart($guestRow);
                }
            }

            // Create new cart for user
            $insertStmt = $db->prepare("INSERT INTO `carts` (`user_id`, `session_id`, `created_at`, `updated_at`) VALUES (?, ?, NOW(), NOW())");
            $insertStmt->execute([$userId, $sessionId]);
            $newId = (int) $db->lastInsertId();

            return new Cart([
                'id' => $newId,
                'user_id' => $userId,
                'session_id' => $sessionId,
                'coupon_code' => null,
                'discount_amount' => 0.00,
            ]);
        }

        // 2. Guest cart via session_id
        if ($sessionId !== null && $sessionId !== '') {
            $stmt = $db->prepare("SELECT * FROM `carts` WHERE `session_id` = ? AND `user_id` IS NULL ORDER BY `id` DESC LIMIT 1");
            $stmt->execute([$sessionId]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($row) {
                return new Cart($row);
            }

            // Create new guest cart
            $insertStmt = $db->prepare("INSERT INTO `carts` (`user_id`, `session_id`, `created_at`, `updated_at`) VALUES (NULL, ?, NOW(), NOW())");
            $insertStmt->execute([$sessionId]);
            $newId = (int) $db->lastInsertId();

            return new Cart([
                'id' => $newId,
                'user_id' => null,
                'session_id' => $sessionId,
                'coupon_code' => null,
                'discount_amount' => 0.00,
            ]);
        }

        // Fallback dummy cart
        return new Cart([
            'id' => 0,
            'user_id' => null,
            'session_id' => null,
            'coupon_code' => null,
            'discount_amount' => 0.00,
        ]);
    }

    /**
     * Retrieve complete cart details, financial calculations, and enriched item information.
     */
    public function getCartDetails(int $cartId): array
    {
        if ($cartId <= 0) {
            return $this->emptyCartSummary();
        }

        $db = $this->getConnection();

        // 1. Fetch cart record
        $cartStmt = $db->prepare("SELECT * FROM `carts` WHERE `id` = ?");
        $cartStmt->execute([$cartId]);
        $cart = $cartStmt->fetch(PDO::FETCH_ASSOC);

        if (!$cart) {
            return $this->emptyCartSummary();
        }

        // 2. Fetch all cart items joined with products, variants, brands, and categories
        $sql = "
            SELECT ci.id AS item_id, ci.cart_id, ci.product_id, ci.variant_id, ci.quantity, ci.price AS locked_price,
                   p.name AS product_name, p.slug AS product_slug, p.sku AS product_sku,
                   p.price AS regular_price, p.sale_price, p.stock AS product_stock,
                   p.thumbnail AS product_thumbnail, p.status AS product_status,
                   c.name AS category_name, c.slug AS category_slug,
                   b.name AS brand_name, b.slug AS brand_slug,
                   pv.name AS variant_name, pv.sku AS variant_sku, pv.stock AS variant_stock,
                   pv.price AS variant_price
            FROM `cart_items` ci
            JOIN `products` p ON ci.product_id = p.id
            LEFT JOIN `categories` c ON p.category_id = c.id
            LEFT JOIN `brands` b ON p.brand_id = b.id
            LEFT JOIN `product_variants` pv ON ci.variant_id = pv.id
            WHERE ci.cart_id = ?
            ORDER BY ci.id ASC
        ";

        $stmt = $db->prepare($sql);
        $stmt->execute([$cartId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $items = [];
        $subtotal = 0.00;
        $itemsCount = 0;
        $hasStockIssues = false;

        foreach ($rows as $r) {
            // Determine effective unit price
            $regPrice = (float) $r['regular_price'];
            $salePrice = !empty($r['sale_price']) ? (float) $r['sale_price'] : null;
            $hasDiscount = $salePrice !== null && $salePrice > 0 && $salePrice < $regPrice;
            $unitPrice = $hasDiscount ? $salePrice : $regPrice;

            // Check active promotional campaign for product
            $promo = (new \App\Repositories\PromotionRepository())->getActivePromotionForProduct((int) $r['product_id']);
            $promoName = null;
            if ($promo) {
                $promoPrice = (new \App\Repositories\PromotionRepository())->calculatePromotionalPrice($regPrice, $promo);
                if ($promoPrice < $unitPrice) {
                    $unitPrice = $promoPrice;
                    $hasDiscount = true;
                    $salePrice = $promoPrice;
                    $promoName = $promo['name'];
                }
            }

            // If variant price is defined, calculate promotional price from it
            if (!empty($r['variant_price']) && (float) $r['variant_price'] > 0) {
                $varPrice = (float) $r['variant_price'];
                $unitPrice = $varPrice;
                if ($promo) {
                    $varPromoPrice = (new \App\Repositories\PromotionRepository())->calculatePromotionalPrice($varPrice, $promo);
                    if ($varPromoPrice < $unitPrice) {
                        $unitPrice = $varPromoPrice;
                        $hasDiscount = true;
                        $salePrice = $varPromoPrice;
                        $promoName = $promo['name'];
                    }
                }
            }

            // Available stock check
            $availableStock = $r['variant_id'] !== null && isset($r['variant_stock'])
                ? (int) $r['variant_stock']
                : (int) ($r['product_stock'] ?? 0);

            $qty = (int) $r['quantity'];
            $isOutOfStock = $availableStock <= 0;
            $isOverStock = $qty > $availableStock;

            if ($isOutOfStock || $isOverStock) {
                $hasStockIssues = true;
            }

            $lineTotal = round($unitPrice * $qty, 2);
            $subtotal += $lineTotal;
            $itemsCount += $qty;

            $items[] = [
                'id' => (int) $r['item_id'],
                'cart_id' => (int) $r['cart_id'],
                'product_id' => (int) $r['product_id'],
                'variant_id' => $r['variant_id'] ? (int) $r['variant_id'] : null,
                'quantity' => $qty,
                'unit_price' => $unitPrice,
                'regular_price' => $regPrice,
                'sale_price' => $salePrice,
                'has_discount' => $hasDiscount,
                'promotion_name' => $promoName,
                'line_total' => $lineTotal,
                'product_name' => $r['product_name'],
                'product_slug' => $r['product_slug'],
                'product_sku' => $r['product_sku'],
                'product_thumbnail' => $r['product_thumbnail'],
                'product_status' => $r['product_status'],
                'category_name' => $r['category_name'],
                'brand_name' => $r['brand_name'] ?? 'Flagship',
                'variant_name' => $r['variant_name'],
                'available_stock' => $availableStock,
                'is_out_of_stock' => $isOutOfStock,
                'is_over_stock' => $isOverStock,
            ];
        }

        // Financial Calculations
        $freeShippingThreshold = (float) (function_exists('setting') ? setting('free_shipping_threshold', config('shipping.free_threshold', self::FREE_SHIPPING_THRESHOLD)) : config('shipping.free_threshold', self::FREE_SHIPPING_THRESHOLD));
        $standardShippingFee = (float) (function_exists('setting') ? setting('delivery_outside_dhaka', config('shipping.outside_dhaka', self::STANDARD_SHIPPING_FEE)) : config('shipping.outside_dhaka', self::STANDARD_SHIPPING_FEE));

        $isFreeShipping = ($freeShippingThreshold > 0 && $subtotal >= $freeShippingThreshold);
        $shipping = ($subtotal > 0 && !$isFreeShipping)
            ? $standardShippingFee
            : 0.00;

        // Auto-revalidate coupon against current subtotal
        $couponCode = !empty($cart['coupon_code']) ? trim((string) $cart['coupon_code']) : null;
        $discount = (float) ($cart['discount_amount'] ?? 0.00);

        if ($couponCode !== null) {
            $couponRepo = new CouponRepository($db);
            $validation = $couponRepo->validateAndCalculate($couponCode, $subtotal, !empty($cart['user_id']) ? (int) $cart['user_id'] : null);

            if ($validation['valid']) {
                $discount = $validation['discount'];
                if (abs($discount - (float) ($cart['discount_amount'] ?? 0.00)) > 0.001) {
                    $upd = $db->prepare("UPDATE `carts` SET `discount_amount` = ?, `updated_at` = NOW() WHERE `id` = ?");
                    $upd->execute([$discount, $cartId]);
                }
            } else {
                // Invalidated due to subtotal change or expiry
                $discount = 0.00;
                $couponCode = null;
                $upd = $db->prepare("UPDATE `carts` SET `coupon_code` = NULL, `discount_amount` = 0.00, `updated_at` = NOW() WHERE `id` = ?");
                $upd->execute([$cartId]);
            }
        } else {
            $discount = 0.00;
        }

        $total = max(0.00, round($subtotal - $discount + $shipping, 2));

        $amountToFreeShipping = ($freeShippingThreshold > 0)
            ? max(0.00, round($freeShippingThreshold - $subtotal, 2))
            : 0.00;
        $freeShippingPct = ($freeShippingThreshold > 0)
            ? min(100, (int) round(($subtotal / $freeShippingThreshold) * 100))
            : ($subtotal > 0 ? 100 : 0);

        return [
            'cart_id' => $cartId,
            'items' => $items,
            'items_count' => $itemsCount,
            'distinct_items_count' => count($items),
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'discount' => $discount,
            'coupon_code' => $couponCode,
            'total' => $total,
            'has_stock_issues' => $hasStockIssues,
            'is_empty' => count($items) === 0,
            'free_shipping_threshold' => $freeShippingThreshold,
            'amount_to_free_shipping' => $amountToFreeShipping,
            'free_shipping_pct' => $freeShippingPct,
            'is_free_shipping' => $isFreeShipping,
        ];
    }

    /**
     * Add product to cart with strict stock validation.
     */
    public function addItem(int $cartId, int $productId, int $quantity = 1, ?int $variantId = null): array
    {
        if ($cartId <= 0 || $productId <= 0 || $quantity <= 0) {
            return [
                'success' => false,
                'error' => 'invalid_input',
                'message' => 'Invalid product or quantity specified.',
            ];
        }

        $db = $this->getConnection();

        // 1. Check product status and availability
        $pStmt = $db->prepare("SELECT * FROM `products` WHERE `id` = ? LIMIT 1");
        $pStmt->execute([$productId]);
        $product = $pStmt->fetch(PDO::FETCH_ASSOC);

        if (!$product || $product['status'] !== 'published') {
            return [
                'success' => false,
                'error' => 'product_not_found',
                'message' => 'Product is currently unavailable.',
            ];
        }

        // Available inventory check
        $availableStock = (int) ($product['stock'] ?? 0);

        // If mobile product and no variant provided, select 1st variant by default per requirement
        if (($variantId === null || $variantId <= 0) && !empty($product['is_mobile'])) {
            $firstVarStmt = $db->prepare("SELECT id FROM `product_variants` WHERE `product_id` = ? ORDER BY id ASC LIMIT 1");
            $firstVarStmt->execute([$productId]);
            $firstVarId = $firstVarStmt->fetchColumn();
            if ($firstVarId) {
                $variantId = (int) $firstVarId;
            }
        }

        if ($variantId !== null && $variantId > 0) {
            $vStmt = $db->prepare("SELECT * FROM `product_variants` WHERE `id` = ? AND `product_id` = ? LIMIT 1");
            $vStmt->execute([$variantId, $productId]);
            $variant = $vStmt->fetch(PDO::FETCH_ASSOC);
            if ($variant) {
                $varStock = (int) ($variant['stock'] ?? 0);
                $availableStock = $varStock > 0 ? $varStock : (int) ($product['stock'] ?? 0);
            }
        }

        if ($availableStock <= 0) {
            return [
                'success' => false,
                'error' => 'out_of_stock',
                'message' => 'This flagship device is currently out of stock.',
                'available_stock' => 0,
            ];
        }

        // 2. Determine effective unit price
        $regPrice = (float) $product['price'];
        $salePrice = !empty($product['sale_price']) ? (float) $product['sale_price'] : null;
        $unitPrice = ($salePrice !== null && $salePrice > 0 && $salePrice < $regPrice) ? $salePrice : $regPrice;

        // Active promotion discount check
        $promo = (new \App\Repositories\PromotionRepository())->getActivePromotionForProduct($productId);
        if ($promo) {
            $promoPrice = (new \App\Repositories\PromotionRepository())->calculatePromotionalPrice($regPrice, $promo);
            if ($promoPrice < $unitPrice) {
                $unitPrice = $promoPrice;
            }
        }

        if (isset($variant) && !empty($variant['price']) && (float) $variant['price'] > 0) {
            $vReg = (float) $variant['price'];
            $vSale = (!empty($variant['sale_price']) && (float) $variant['sale_price'] > 0 && (float) $variant['sale_price'] < $vReg) ? (float) $variant['sale_price'] : null;
            $unitPrice = $vSale !== null ? $vSale : $vReg;
            if ($promo) {
                $varPromoPrice = (new \App\Repositories\PromotionRepository())->calculatePromotionalPrice($unitPrice, $promo);
                if ($varPromoPrice < $unitPrice) {
                    $unitPrice = $varPromoPrice;
                }
            }
        }

        // 3. Check if this product/variant is already in the cart
        $existingSql = "SELECT * FROM `cart_items` WHERE `cart_id` = ? AND `product_id` = ? AND " .
            ($variantId ? "`variant_id` = ?" : "`variant_id` IS NULL");
        $existingParams = $variantId ? [$cartId, $productId, $variantId] : [$cartId, $productId];

        $eStmt = $db->prepare($existingSql);
        $eStmt->execute($existingParams);
        $existingItem = $eStmt->fetch(PDO::FETCH_ASSOC);

        if ($existingItem) {
            $newQuantity = (int) $existingItem['quantity'] + $quantity;

            if ($newQuantity > $availableStock) {
                return [
                    'success' => false,
                    'error' => 'insufficient_stock',
                    'message' => "Only {$availableStock} units available in stock. You already have {$existingItem['quantity']} in your cart.",
                    'available_stock' => $availableStock,
                    'current_quantity' => (int) $existingItem['quantity'],
                ];
            }

            $upStmt = $db->prepare("UPDATE `cart_items` SET `quantity` = ?, `price` = ?, `updated_at` = NOW() WHERE `id` = ?");
            $upStmt->execute([$newQuantity, $unitPrice, $existingItem['id']]);
            $itemId = (int) $existingItem['id'];
        } else {
            if ($quantity > $availableStock) {
                return [
                    'success' => false,
                    'error' => 'insufficient_stock',
                    'message' => "Only {$availableStock} units available in stock.",
                    'available_stock' => $availableStock,
                ];
            }

            $inStmt = $db->prepare("
                INSERT INTO `cart_items` (`cart_id`, `product_id`, `variant_id`, `quantity`, `price`, `created_at`, `updated_at`)
                VALUES (?, ?, ?, ?, ?, NOW(), NOW())
            ");
            $inStmt->execute([$cartId, $productId, $variantId, $quantity, $unitPrice]);
            $itemId = (int) $db->lastInsertId();
        }

        $summary = $this->getCartDetails($cartId);

        return [
            'success' => true,
            'message' => "Added {$product['name']} to your cart.",
            'item_id' => $itemId,
            'product_name' => $product['name'],
            'cart_summary' => $summary,
            'items_count' => $summary['items_count'],
        ];
    }

    /**
     * Update item quantity with stock validation.
     */
    public function updateQuantity(int $cartId, int $cartItemId, int $newQuantity): array
    {
        if ($cartId <= 0 || $cartItemId <= 0) {
            return [
                'success' => false,
                'error' => 'invalid_input',
                'message' => 'Invalid cart item identifier.',
            ];
        }

        $db = $this->getConnection();

        // If quantity is 0 or less, remove item from cart
        if ($newQuantity <= 0) {
            $delStmt = $db->prepare("DELETE FROM `cart_items` WHERE `id` = ? AND `cart_id` = ?");
            $delStmt->execute([$cartItemId, $cartId]);
            $summary = $this->getCartDetails($cartId);

            return [
                'success' => true,
                'removed' => true,
                'item_id' => $cartItemId,
                'quantity' => 0,
                'line_total' => 0.00,
                'message' => 'Item removed from your cart.',
                'cart_summary' => $summary,
                'items_count' => $summary['items_count'],
            ];
        }

        // Fetch item and product for stock validation
        $sql = "
            SELECT ci.*, p.name AS product_name, p.stock AS product_stock, p.price AS product_price,
                   p.sale_price, pv.stock AS variant_stock, pv.price AS variant_price
            FROM `cart_items` ci
            JOIN `products` p ON ci.product_id = p.id
            LEFT JOIN `product_variants` pv ON ci.variant_id = pv.id
            WHERE ci.id = ? AND ci.cart_id = ?
            LIMIT 1
        ";
        $stmt = $db->prepare($sql);
        $stmt->execute([$cartItemId, $cartId]);
        $item = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$item) {
            return [
                'success' => false,
                'error' => 'not_found',
                'message' => 'Cart item not found.',
            ];
        }

        // Stock boundary check
        $availableStock = $item['variant_id'] !== null && isset($item['variant_stock'])
            ? (int) $item['variant_stock']
            : (int) ($item['product_stock'] ?? 0);

        if ($newQuantity > $availableStock) {
            return [
                'success' => false,
                'error' => 'insufficient_stock',
                'message' => "Only {$availableStock} units available in stock.",
                'available_stock' => $availableStock,
                'current_quantity' => (int) $item['quantity'],
            ];
        }

        // Effective price
        $regPrice = (float) $item['product_price'];
        $salePrice = !empty($item['sale_price']) ? (float) $item['sale_price'] : null;
        $unitPrice = ($salePrice !== null && $salePrice > 0 && $salePrice < $regPrice) ? $salePrice : $regPrice;
        if (!empty($item['variant_price']) && (float) $item['variant_price'] > 0) {
            $unitPrice = (float) $item['variant_price'];
        }

        $lineTotal = round($unitPrice * $newQuantity, 2);

        // Update row
        $upStmt = $db->prepare("UPDATE `cart_items` SET `quantity` = ?, `price` = ?, `updated_at` = NOW() WHERE `id` = ?");
        $upStmt->execute([$newQuantity, $unitPrice, $cartItemId]);

        $summary = $this->getCartDetails($cartId);

        return [
            'success' => true,
            'removed' => false,
            'item_id' => $cartItemId,
            'quantity' => $newQuantity,
            'unit_price' => $unitPrice,
            'line_total' => $lineTotal,
            'formatted_line_total' => '৳' . number_format($lineTotal, 0),
            'message' => 'Quantity updated.',
            'cart_summary' => $summary,
            'items_count' => $summary['items_count'],
        ];
    }

    /**
     * Remove an item from the cart.
     */
    public function removeItem(int $cartId, int $cartItemId): bool
    {
        if ($cartId <= 0 || $cartItemId <= 0) {
            return false;
        }

        $db = $this->getConnection();
        $stmt = $db->prepare("DELETE FROM `cart_items` WHERE `id` = ? AND `cart_id` = ?");
        return $stmt->execute([$cartItemId, $cartId]);
    }

    /**
     * Remove an item by product_id from the cart.
     */
    public function removeByProduct(int $cartId, int $productId): bool
    {
        if ($cartId <= 0 || $productId <= 0) {
            return false;
        }

        $db = $this->getConnection();
        $stmt = $db->prepare("DELETE FROM `cart_items` WHERE `product_id` = ? AND `cart_id` = ?");
        return $stmt->execute([$productId, $cartId]);
    }

    /**
     * Clear all items in the cart.
     */
    public function clearCart(int $cartId): bool
    {
        if ($cartId <= 0) {
            return false;
        }

        $db = $this->getConnection();
        $stmt = $db->prepare("DELETE FROM `cart_items` WHERE `cart_id` = ?");
        $stmt->execute([$cartId]);

        // Reset coupon on cart
        $cStmt = $db->prepare("UPDATE `carts` SET `coupon_code` = NULL, `discount_amount` = 0.00, `updated_at` = NOW() WHERE `id` = ?");
        $cStmt->execute([$cartId]);

        return true;
    }

    /**
     * Merge guest cart items into customer cart upon login.
     */
    public function mergeGuestCart(int $userId, string $sessionId, ?int $userCartId = null): void
    {
        if ($userId <= 0 || $sessionId === '') {
            return;
        }

        $db = $this->getConnection();

        // 1. Locate guest cart
        $gStmt = $db->prepare("SELECT * FROM `carts` WHERE `session_id` = ? AND `user_id` IS NULL LIMIT 1");
        $gStmt->execute([$sessionId]);
        $guestCart = $gStmt->fetch(PDO::FETCH_ASSOC);

        if (!$guestCart) {
            return;
        }

        $guestCartId = (int) $guestCart['id'];

        // 2. Locate or verify user cart
        $targetCartId = $userCartId;
        if ($targetCartId === null || $targetCartId <= 0) {
            $uStmt = $db->prepare("SELECT `id` FROM `carts` WHERE `user_id` = ? LIMIT 1");
            $uStmt->execute([$userId]);
            $targetCartId = (int) $uStmt->fetchColumn();

            if ($targetCartId <= 0) {
                // Simply assign the guest cart to this user
                $reassignStmt = $db->prepare("UPDATE `carts` SET `user_id` = ? WHERE `id` = ?");
                $reassignStmt->execute([$userId, $guestCartId]);
                return;
            }
        }

        if ($targetCartId === $guestCartId) {
            return;
        }

        // 3. Retrieve guest items
        $iStmt = $db->prepare("SELECT * FROM `cart_items` WHERE `cart_id` = ?");
        $iStmt->execute([$guestCartId]);
        $guestItems = $iStmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($guestItems as $item) {
            $pid = (int) $item['product_id'];
            $vid = $item['variant_id'] ? (int) $item['variant_id'] : null;
            $qty = (int) $item['quantity'];

            // Add into user cart via addItem to ensure stock checking
            $this->addItem($targetCartId, $pid, $qty, $vid);
        }

        // 4. Delete old guest cart
        $delCartStmt = $db->prepare("DELETE FROM `carts` WHERE `id` = ?");
        $delCartStmt->execute([$guestCartId]);
    }

    /**
     * Get total quantity of items in the cart.
     */
    public function getCartCount(?int $userId, ?string $sessionId): int
    {
        $db = $this->getConnection();

        if ($userId !== null && $userId > 0) {
            $stmt = $db->prepare("
                SELECT COALESCE(SUM(ci.quantity), 0)
                FROM `cart_items` ci
                JOIN `carts` c ON ci.cart_id = c.id
                WHERE c.user_id = ?
            ");
            $stmt->execute([$userId]);
            return (int) $stmt->fetchColumn();
        }

        if ($sessionId !== null && $sessionId !== '') {
            $stmt = $db->prepare("
                SELECT COALESCE(SUM(ci.quantity), 0)
                FROM `cart_items` ci
                JOIN `carts` c ON ci.cart_id = c.id
                WHERE c.session_id = ? AND c.user_id IS NULL
            ");
            $stmt->execute([$sessionId]);
            return (int) $stmt->fetchColumn();
        }

        return 0;
    }

    /**
     * Apply a coupon code to the cart.
     *
     * @return array{success: bool, message: string, coupon_code?: string, discount?: float, cart?: array}
     */
    public function applyCoupon(int $cartId, string $code, ?int $userId = null): array
    {
        if ($cartId <= 0) {
            return [
                'success' => false,
                'message' => 'Invalid cart reference.',
            ];
        }

        $code = strtoupper(trim($code));
        if ($code === '') {
            return [
                'success' => false,
                'message' => 'Please enter a coupon code.',
            ];
        }

        $db = $this->getConnection();

        // Check cart exists
        $stmt = $db->prepare("SELECT * FROM `carts` WHERE `id` = ?");
        $stmt->execute([$cartId]);
        $cart = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$cart) {
            return [
                'success' => false,
                'message' => 'Cart not found.',
            ];
        }

        $effectiveUserId = $userId ?? (!empty($cart['user_id']) ? (int) $cart['user_id'] : null);

        // Get current cart details without coupon to evaluate against original subtotal
        $cartDetails = $this->getCartDetails($cartId);

        if (empty($cartDetails['items']) || $cartDetails['subtotal'] <= 0.00) {
            return [
                'success' => false,
                'message' => 'Your cart is empty. Add products before applying a coupon.',
            ];
        }

        $couponRepo = new CouponRepository($db);
        $validation = $couponRepo->validateAndCalculate($code, (float) $cartDetails['subtotal'], $effectiveUserId);

        if (!$validation['valid']) {
            return [
                'success' => false,
                'message' => $validation['error'] ?? 'This coupon is invalid or expired.',
            ];
        }

        $matchedCode = $validation['coupon']->code;
        $discount = $validation['discount'];

        $upd = $db->prepare("UPDATE `carts` SET `coupon_code` = ?, `discount_amount` = ?, `updated_at` = NOW() WHERE `id` = ?");
        $upd->execute([$matchedCode, $discount, $cartId]);

        $freshCart = $this->getCartDetails($cartId);

        return [
            'success' => true,
            'message' => $validation['message'] ?? ('Coupon applied — You saved ৳' . number_format($discount, 0) . '.'),
            'coupon_code' => $matchedCode,
            'discount' => $discount,
            'cart' => $freshCart,
        ];
    }

    /**
     * Remove the active coupon from the cart.
     *
     * @return array{success: bool, message: string, cart: array}
     */
    public function removeCoupon(int $cartId): array
    {
        if ($cartId <= 0) {
            return [
                'success' => false,
                'message' => 'Invalid cart reference.',
                'cart' => $this->emptyCartSummary(),
            ];
        }

        $db = $this->getConnection();
        $upd = $db->prepare("UPDATE `carts` SET `coupon_code` = NULL, `discount_amount` = 0.00, `updated_at` = NOW() WHERE `id` = ?");
        $upd->execute([$cartId]);

        $freshCart = $this->getCartDetails($cartId);

        return [
            'success' => true,
            'message' => 'Coupon removed successfully.',
            'cart' => $freshCart,
        ];
    }

    /**
     * Empty cart structure helper.
     */
    private function emptyCartSummary(): array
    {
        $freeShippingThreshold = (float) (function_exists('setting') ? setting('free_shipping_threshold', config('shipping.free_threshold', self::FREE_SHIPPING_THRESHOLD)) : config('shipping.free_threshold', self::FREE_SHIPPING_THRESHOLD));

        return [
            'cart_id' => 0,
            'items' => [],
            'items_count' => 0,
            'distinct_items_count' => 0,
            'subtotal' => 0.00,
            'shipping' => 0.00,
            'discount' => 0.00,
            'coupon_code' => null,
            'total' => 0.00,
            'has_stock_issues' => false,
            'is_empty' => true,
            'free_shipping_threshold' => $freeShippingThreshold,
            'amount_to_free_shipping' => $freeShippingThreshold,
            'free_shipping_pct' => 0,
            'is_free_shipping' => false,
        ];
    }
}
