<?php
    /**
     * Customer Shopping Cart View (Phase 07 - Step 22)
     * Single Source of Truth: PRD Section 55 & 56 (Desktop Table, Mobile Cards, Subtotal, Shipping, Discount, Total, Stock Validation, AJAX Updates)
     * 
     * @var array $cart
     * @var array<\App\Models\Product> $recommended
     * @var array $breadcrumbs
     * @var string $pageTitle
     */
    use App\Core\View;

    $items = $cart['items'] ?? [];
    $isEmpty = empty($items);
    $itemsCount = (int) ($cart['items_count'] ?? 0);
    $subtotal = (float) ($cart['subtotal'] ?? 0.00);
    $shipping = (float) ($cart['shipping'] ?? 0.00);
    $discount = (float) ($cart['discount_amount'] ?? $cart['discount'] ?? 0.00);
    $total = (float) ($cart['total'] ?? 0.00);
    $isFreeShipping = !empty($cart['is_free_shipping']);
    $amountToFreeShipping = (float) ($cart['amount_to_free_shipping'] ?? 0.00);
    $freeShippingPct = (int) ($cart['free_shipping_pct'] ?? 0);
?>

<div class="cart-page-container">
    <div class="container">
        
        <!-- Breadcrumb Navigation -->
        <nav class="breadcrumb-nav" aria-label="Breadcrumb">
            <ol class="breadcrumb-list">
                <?php foreach ($breadcrumbs as $crumb): ?>
                    <li class="breadcrumb-item <?= $crumb['url'] === null ? 'active' : '' ?>">
                        <?php if ($crumb['url'] !== null): ?>
                            <a href="<?= View::e($crumb['url']) ?>"><?= View::e($crumb['name']) ?></a>
                        <?php else: ?>
                            <span><?= View::e($crumb['name']) ?></span>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ol>
        </nav>

        <!-- Header Row -->
        <div class="cart-header-row">
            <div class="cart-title-wrap">
                <h1 class="cart-page-title">Your Cart</h1>
                <span class="cart-count-badge" id="cart-header-badge">
                    <span id="cart-header-count"><?= $itemsCount ?></span> <?= $itemsCount === 1 ? 'Item' : 'Items' ?>
                </span>
            </div>

            <?php if (!$isEmpty): ?>
                <button 
                    type="button" 
                    class="btn btn-ghost btn-sm btn-clear-cart" 
                    id="btn-clear-cart"
                    onclick="window.Cart ? window.Cart.clear() : null"
                    style="color: var(--status-danger); gap: 6px;"
                >
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="3 6 5 6 21 6"/>
                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                    </svg>
                    <span>Clear Cart</span>
                </button>
            <?php endif; ?>
        </div>

        <!-- Main Cart Layout Grid (Items on Left, Order Summary on Right) -->
        <div class="cart-layout-grid <?= $isEmpty ? 'cart-is-empty' : '' ?>" id="cart-layout-grid">
            
            <!-- Left: Cart Items List / Table -->
            <div class="cart-main-col" id="cart-main-col" style="<?= $isEmpty ? 'display: none;' : '' ?>">
                
                <div class="cart-items-wrapper">
                    <table class="cart-table" id="cart-table">
                        <thead>
                            <tr class="cart-table-head">
                                <th class="cart-th-product">Product</th>
                                <th class="cart-th-price">Price</th>
                                <th class="cart-th-qty">Quantity</th>
                                <th class="cart-th-subtotal">Subtotal</th>
                                <th class="cart-th-action"><span class="sr-only">Remove</span></th>
                            </tr>
                        </thead>
                        <tbody id="cart-items-tbody">
                            <?php foreach ($items as $item): ?>
                                <?php
                                    $itemId = (int) $item['id'];
                                    $productId = (int) $item['product_id'];
                                    $unitPrice = (float) $item['unit_price'];
                                    $lineTotal = (float) $item['line_total'];
                                    $qty = (int) $item['quantity'];
                                    $stock = (int) ($item['available_stock'] ?? 0);
                                    $isOut = !empty($item['is_out_of_stock']);
                                    $isOver = !empty($item['is_over_stock']);
                                ?>
                                <tr class="cart-item-row" id="cart-item-row-<?= $itemId ?>" data-item-id="<?= $itemId ?>" data-product-id="<?= $productId ?>">
                                    
                                    <!-- Product Column -->
                                    <td class="cart-td-product">
                                        <div class="cart-product-cell">
                                            <a href="/products/<?= View::e($item['product_slug'] ?? $productId) ?>" class="cart-thumb-wrap">
                                                <?php if (!empty($item['product_thumbnail'])): ?>
                                                    <img src="<?= View::e($item['product_thumbnail']) ?>" alt="<?= View::e($item['product_name']) ?>" loading="lazy">
                                                <?php else: ?>
                                                    <div class="cart-thumb-fallback">💻</div>
                                                <?php endif; ?>
                                            </a>
                                            <div class="cart-info-wrap">
                                                <span class="cart-brand-tag"><?= View::e($item['brand_name'] ?? 'Flagship') ?></span>
                                                <h3 class="cart-item-title">
                                                    <a href="/products/<?= View::e($item['product_slug'] ?? $productId) ?>">
                                                        <?= View::e($item['product_name']) ?>
                                                    </a>
                                                </h3>
                                                <?php if (!empty($item['variant_name'])): ?>
                                                    <span class="cart-variant-tag"><?= View::e($item['variant_name']) ?></span>
                                                <?php endif; ?>
                                                
                                                <div class="cart-item-stock-status">
                                                    <?php if ($isOut): ?>
                                                        <span class="stock-badge out-of-stock"><span class="stock-dot dot-red"></span> Out of Stock</span>
                                                    <?php elseif ($isOver): ?>
                                                        <span class="stock-badge low-stock" style="color: #F59E0B;"><span class="stock-dot dot-amber"></span> Only <?= $stock ?> in stock</span>
                                                    <?php elseif ($stock <= 5): ?>
                                                        <span class="stock-badge low-stock"><span class="stock-dot dot-amber"></span> Only <?= $stock ?> units left</span>
                                                    <?php else: ?>
                                                        <span class="stock-badge in-stock"><span class="stock-dot dot-green"></span> In Stock</span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Price Column -->
                                    <td class="cart-td-price">
                                        <div class="cart-price-wrap">
                                            <span class="cart-effective-price">৳<?= number_format($unitPrice, 0) ?></span>
                                            <?php if (!empty($item['has_discount'])): ?>
                                                <span class="cart-strikethrough-price">৳<?= number_format((float) $item['regular_price'], 0) ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </td>

                                    <!-- Quantity Stepper Column (PRD Section 56) -->
                                    <td class="cart-td-qty">
                                        <div class="cart-qty-stepper" id="stepper-item-<?= $itemId ?>">
                                            <button 
                                                type="button" 
                                                class="qty-btn qty-btn-minus" 
                                                aria-label="Decrease Quantity"
                                                onclick="window.Cart ? window.Cart.stepQuantity(<?= $itemId ?>, -1) : null"
                                            >
                                                −
                                            </button>
                                            <input 
                                                type="number" 
                                                class="qty-input" 
                                                id="qty-input-<?= $itemId ?>" 
                                                value="<?= $qty ?>" 
                                                min="1" 
                                                max="<?= max(1, $stock) ?>" 
                                                data-item-id="<?= $itemId ?>"
                                                data-stock="<?= $stock ?>"
                                                onchange="window.Cart ? window.Cart.updateQuantity(<?= $itemId ?>, parseInt(this.value, 10), this) : null"
                                                aria-label="Product quantity"
                                            >
                                            <button 
                                                type="button" 
                                                class="qty-btn qty-btn-plus" 
                                                aria-label="Increase Quantity"
                                                onclick="window.Cart ? window.Cart.stepQuantity(<?= $itemId ?>, 1) : null"
                                                <?= $qty >= $stock ? 'disabled' : '' ?>
                                            >
                                                +
                                            </button>
                                        </div>
                                        <span class="stock-limit-hint" id="stock-hint-<?= $itemId ?>" style="display: none; font-size: 11px; color: #EF4444; margin-top: 4px;"></span>
                                    </td>

                                    <!-- Subtotal Column -->
                                    <td class="cart-td-subtotal">
                                        <span class="cart-line-total" id="line-total-<?= $itemId ?>">
                                            ৳<?= number_format($lineTotal, 0) ?>
                                        </span>
                                    </td>

                                    <!-- Remove Action Column -->
                                    <td class="cart-td-action">
                                        <button 
                                            type="button" 
                                            class="cart-item-remove-btn" 
                                            title="Remove item" 
                                            aria-label="Remove <?= View::e($item['product_name']) ?> from cart"
                                            onclick="window.Cart ? window.Cart.remove(<?= $itemId ?>) : null"
                                        >
                                            ✕
                                        </button>
                                    </td>

                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="cart-shopping-assurance">
                    <div class="assurance-item">
                        <span class="assurance-icon">⚡</span>
                        <div class="assurance-text">
                            <strong>Express Dispatch</strong>
                            <span>Same-day priority delivery in Dhaka metro</span>
                        </div>
                    </div>
                    <div class="assurance-item">
                        <span class="assurance-icon">🛡️</span>
                        <div class="assurance-text">
                            <strong>ZiniPay Escrow</strong>
                            <span>100% buyer protection with 256-bit SSL</span>
                        </div>
                    </div>
                    <div class="assurance-item">
                        <span class="assurance-icon">🔄</span>
                        <div class="assurance-text">
                            <strong>Official Warranty</strong>
                            <span>Original authorized manufacturer replacement</span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right: Order Summary Card (PRD Section 55) -->
            <div class="cart-summary-col" id="cart-summary-col" style="<?= $isEmpty ? 'display: none;' : '' ?>">
                <div class="cart-summary-card">
                    <h2 class="summary-card-title">Order Summary</h2>

                    <!-- Free Shipping Progress Tracker -->
                    <div class="free-shipping-tracker" id="free-shipping-tracker">
                        <div class="tracker-header">
                            <span class="tracker-icon">🚚</span>
                            <span class="tracker-message" id="free-shipping-message">
                                <?php if ($isFreeShipping): ?>
                                    <strong style="color: #34D399;">You unlocked FREE Express Delivery!</strong>
                                <?php else: ?>
                                    Add <strong style="color: #60A5FA;">৳<?= number_format($amountToFreeShipping, 0) ?></strong> more for <strong>FREE Delivery</strong>
                                <?php endif; ?>
                            </span>
                        </div>
                        <div class="tracker-progress-bg">
                            <div class="tracker-progress-fill" id="free-shipping-fill" style="width: <?= $freeShippingPct ?>%;"></div>
                        </div>
                    </div>

                    <!-- Breakdown Rows -->
                    <div class="summary-breakdown">
                        <div class="summary-row">
                            <span class="summary-row-label">Subtotal</span>
                            <span class="summary-row-val" id="summary-subtotal">৳<?= number_format($subtotal, 0) ?></span>
                        </div>

                        <div class="summary-row">
                            <span class="summary-row-label">Estimated Shipping</span>
                            <span class="summary-row-val" id="summary-shipping">
                                <?php if ($shipping === 0.00 && $subtotal > 0): ?>
                                    <span style="color: #34D399; font-weight: 700;">FREE</span>
                                <?php else: ?>
                                    ৳<?= number_format($shipping, 0) ?>
                                <?php endif; ?>
                            </span>
                        </div>

                        <div class="summary-row" id="summary-discount-row" style="<?= $discount > 0 ? '' : 'display: none;' ?>">
                            <span class="summary-row-label">
                                Coupon Discount 
                                <span id="summary-coupon-code" class="coupon-code-pill"><?= \App\Core\View::e($cart['coupon_code'] ?? '') ?></span>
                            </span>
                            <span class="summary-row-val" id="summary-discount" style="color: #34D399; font-weight: 700;">
                                -৳<?= number_format($discount, 0) ?>
                            </span>
                        </div>

                        <!-- Coupon Application Box (PRD Section 57) -->
                        <div class="cart-coupon-box" id="cart-coupon-box">
                            <div class="coupon-box-header">
                                <span class="coupon-box-title">🎟️ Have a coupon?</span>
                            </div>

                            <!-- Active Coupon State -->
                            <div class="coupon-active-badge" id="coupon-active-badge" style="<?= !empty($cart['coupon_code']) ? 'display: flex;' : 'display: none;' ?>">
                                <div class="coupon-badge-info">
                                    <span class="coupon-applied-icon">✓</span>
                                    <div>
                                        <strong class="coupon-applied-code" id="coupon-applied-code"><?= \App\Core\View::e($cart['coupon_code'] ?? '') ?></strong>
                                        <span class="coupon-applied-desc" id="coupon-applied-desc">
                                            Coupon applied — You saved ৳<?= number_format($discount, 0) ?>
                                        </span>
                                    </div>
                                </div>
                                <button 
                                    type="button" 
                                    class="coupon-remove-btn" 
                                    id="btn-remove-coupon"
                                    title="Remove Coupon"
                                    onclick="window.Cart ? window.Cart.removeCoupon() : null"
                                >
                                    ✕
                                </button>
                            </div>

                            <!-- Coupon Input Form -->
                            <form id="form-coupon-apply" class="coupon-input-form" style="<?= empty($cart['coupon_code']) ? 'display: flex;' : 'display: none;' ?>" onsubmit="if(window.Cart) { window.Cart.applyCoupon(document.getElementById('coupon-input-code').value); } return false;">
                                <input 
                                    type="text" 
                                    id="coupon-input-code" 
                                    class="coupon-text-input" 
                                    placeholder="ENTER CODE" 
                                    maxlength="50"
                                    autocomplete="off"
                                    oninput="this.value = this.value.toUpperCase().replace(/[^A-Z0-9_-]/g, '')"
                                >
                                <button type="submit" class="btn-apply-coupon" id="btn-apply-coupon">
                                    <span>APPLY</span>
                                </button>
                            </form>

                            <!-- Dynamic Feedback Message -->
                            <div class="coupon-feedback-msg" id="coupon-feedback-msg" style="display: none;"></div>
                        </div>

                        <div class="summary-divider"></div>

                        <div class="summary-total-row">
                            <div class="total-label-wrap">
                                <span class="summary-total-label">Estimated Total</span>
                                <span class="summary-tax-hint">Inclusive of all applicable VAT &amp; taxes</span>
                            </div>
                            <span class="summary-total-val" id="summary-total">৳<?= number_format($total, 0) ?></span>
                        </div>
                    </div>

                    <?php
                        $minOrderThreshold = (float) (function_exists('setting') ? setting('min_order_amount', 0) : 0);
                        $currencySign = function_exists('setting') ? setting('currency_symbol', '৳') : '৳';
                        $isBelowMinOrder = ($minOrderThreshold > 0 && $subtotal < $minOrderThreshold);
                        $amountNeeded = max(0.00, $minOrderThreshold - $subtotal);
                    ?>

                    <?php if ($isBelowMinOrder): ?>
                        <div class="cart-min-order-warning" id="cart-min-order-warning" style="background:#FFFBEB;border:1px solid #FCD34D;color:#92400E;padding:12px 14px;border-radius:8px;font-size:12.5px;margin-bottom:14px;line-height:1.45;display:flex;align-items:flex-start;gap:8px;">
                            <span style="font-size:16px;line-height:1;">⚠️</span>
                            <div>
                                <strong>Minimum Order Requirement:</strong><br>
                                Orders must reach at least <strong><?= \App\Core\View::e($currencySign) . number_format($minOrderThreshold, 2) ?></strong> to checkout.
                                Please add <strong><?= \App\Core\View::e($currencySign) . number_format($amountNeeded, 2) ?></strong> more to your cart.
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Primary Checkout Call to Action -->
                    <div class="summary-actions">
                        <?php if ($isBelowMinOrder): ?>
                            <button type="button" class="btn btn-primary btn-lg btn-proceed-checkout" id="btn-proceed-checkout" style="opacity:0.65;cursor:not-allowed;" title="Minimum order amount not reached" onclick="alert('Minimum order requirement is <?= \App\Core\View::e($currencySign) . number_format($minOrderThreshold, 2) ?>. Please add <?= \App\Core\View::e($currencySign) . number_format($amountNeeded, 2) ?> more to continue.');">
                                <span>Proceed to Checkout</span>
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <line x1="5" y1="12" x2="19" y2="12"/>
                                    <polyline points="12 5 19 12 12 19"/>
                                </svg>
                            </button>
                        <?php else: ?>
                            <a href="/checkout" class="btn btn-primary btn-lg btn-proceed-checkout" id="btn-proceed-checkout">
                                <span>Proceed to Checkout</span>
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <line x1="5" y1="12" x2="19" y2="12"/>
                                    <polyline points="12 5 19 12 12 19"/>
                                </svg>
                            </a>
                        <?php endif; ?>

                        <a href="/shop" class="btn btn-ghost btn-sm btn-continue-shopping" style="color: var(--text-muted); justify-content: center; width: 100%; margin-top: 12px;">
                            ← Continue Shopping
                        </a>
                    </div>

                    <div class="summary-payment-icons">
                        <span class="payment-badge">ZiniPay Escrow</span>
                        <span class="payment-badge">bKash</span>
                        <span class="payment-badge">Nagad</span>
                        <span class="payment-badge">Visa / MC</span>
                    </div>

                </div>
            </div>

            <!-- Empty Cart State -->
            <div class="cart-empty-state" id="cart-empty-state" style="<?= $isEmpty ? 'display: flex;' : 'display: none;' ?>">
                <div class="cart-empty-icon-wrap">
                    <div class="cart-empty-icon-glow"></div>
                    <span style="font-size: 44px;">🛒</span>
                </div>
                <h2 class="cart-empty-title">Your Cart is Empty</h2>
                <p class="cart-empty-subtitle">Save products you love and come back later, or explore our flagship catalog for top-tier workstations, laptops, and audio gear.</p>
                <div class="cart-empty-actions">
                    <a href="/shop" class="btn btn-primary btn-lg" style="gap: 8px;">
                        <span>Explore Flagship Hardware</span>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="5" y1="12" x2="19" y2="12"/>
                            <polyline points="12 5 19 12 12 19"/>
                        </svg>
                    </a>
                </div>
            </div>

        </div>

    </div>
</div>
