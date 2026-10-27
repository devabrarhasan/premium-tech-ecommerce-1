<?php
    /**
     * Customer Shopping Cart View (Phase 07 - Step 22)
     * Ultra-Premium, Minimalist, Professional Real-World E-Commerce UI/UX
     * Theme: Orange (#EA580C)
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
                <div class="cart-title-badge-row">
                    <h1 class="cart-page-title">Shopping Cart</h1>
                    <span class="cart-count-badge" id="cart-header-badge">
                        <span id="cart-header-count"><?= $itemsCount ?></span> <?= $itemsCount === 1 ? 'Item' : 'Items' ?>
                    </span>
                </div>
                <p class="cart-header-subtitle">
                    Review your selected hardware, customize quantities, and proceed through our encrypted checkout.
                </p>
            </div>

            <?php if (!$isEmpty): ?>
                <button 
                    type="button" 
                    class="btn btn-ghost btn-sm btn-clear-cart" 
                    id="btn-clear-cart"
                    onclick="window.Cart ? window.Cart.clear() : null"
                    title="Empty shopping cart"
                >
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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
                                    $slug = $item['product_slug'] ?? (string) $productId;
                                    $thumbnail = $item['product_thumbnail'] ?? '';
                                    $brand = $item['brand_name'] ?? 'Flagship';
                                ?>
                                <tr class="cart-item-row" id="cart-item-row-<?= $itemId ?>" data-item-id="<?= $itemId ?>" data-product-id="<?= $productId ?>">
                                    
                                    <!-- Product Column -->
                                    <td class="cart-td-product">
                                        <div class="cart-product-cell">
                                            <a href="/products/<?= View::e($slug) ?>" class="cart-thumb-wrap" aria-label="View <?= View::e($item['product_name']) ?>">
                                                <?php if (!empty($thumbnail)): ?>
                                                    <img src="<?= View::e($thumbnail) ?>" alt="<?= View::e($item['product_name']) ?>" loading="lazy">
                                                <?php else: ?>
                                                    <div class="cart-thumb-fallback">
                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                            <rect width="20" height="14" x="2" y="3" rx="2"/>
                                                            <line x1="8" x2="16" y1="21" y2="21"/>
                                                            <line x1="12" x2="12" y1="17" y2="21"/>
                                                        </svg>
                                                    </div>
                                                <?php endif; ?>
                                            </a>
                                            <div class="cart-info-wrap">
                                                <span class="cart-brand-tag"><?= View::e($brand) ?></span>
                                                <h3 class="cart-item-title">
                                                    <a href="/products/<?= View::e($slug) ?>">
                                                        <?= View::e($item['product_name']) ?>
                                                    </a>
                                                </h3>
                                                <?php if (!empty($item['variant_name'])): ?>
                                                    <span class="cart-variant-tag"><?= View::e($item['variant_name']) ?></span>
                                                <?php endif; ?>
                                                
                                                <div class="cart-item-stock-status">
                                                    <?php if ($isOut): ?>
                                                        <span class="stock-badge-pill stock-badge-out">
                                                            <span class="stock-dot dot-red"></span> Out of Stock
                                                        </span>
                                                    <?php elseif ($isOver): ?>
                                                        <span class="stock-badge-pill stock-badge-amber">
                                                            <span class="stock-dot dot-amber"></span> Only <?= $stock ?> in stock
                                                        </span>
                                                    <?php elseif ($stock <= 5): ?>
                                                        <span class="stock-badge-pill stock-badge-amber">
                                                            <span class="stock-dot dot-amber"></span> Only <?= $stock ?> units left
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="stock-badge-pill stock-badge-in">
                                                            <span class="stock-dot dot-green"></span> In Stock
                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Price Column -->
                                    <td class="cart-td-price">
                                        <div class="cart-price-wrap">
                                            <span class="cart-effective-price font-mono">৳<?= number_format($unitPrice, 0) ?></span>
                                            <?php if (!empty($item['has_discount']) && !empty($item['regular_price'])): ?>
                                                <span class="cart-strikethrough-price font-mono">৳<?= number_format((float) $item['regular_price'], 0) ?></span>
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
                                                <?= $qty <= 1 ? 'disabled' : '' ?>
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
                                        <span class="cart-line-total font-mono" id="line-total-<?= $itemId ?>">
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
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <line x1="18" y1="6" x2="6" y2="18"/>
                                                <line x1="6" y1="6" x2="18" y2="18"/>
                                            </svg>
                                        </button>
                                    </td>

                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Shopping Assurance Bar (Apple / Flagship Standards) -->
                <div class="cart-shopping-assurance">
                    <div class="assurance-item">
                        <div class="assurance-icon-wrap icon-amber">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#EA580C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>
                            </svg>
                        </div>
                        <div class="assurance-text">
                            <strong>Express Dispatch</strong>
                            <span>Same-day priority delivery in Dhaka metro &amp; 48h nationwide</span>
                        </div>
                    </div>
                    <div class="assurance-item">
                        <div class="assurance-icon-wrap icon-emerald">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                                <path d="m9 12 2 2 4-4"/>
                            </svg>
                        </div>
                        <div class="assurance-text">
                            <strong>ZiniPay Escrow Protected</strong>
                            <span>100% buyer protection with 256-bit SSL encrypted checkout</span>
                        </div>
                    </div>
                    <div class="assurance-item">
                        <div class="assurance-icon-wrap icon-blue">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#2563EB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"/>
                            </svg>
                        </div>
                        <div class="assurance-text">
                            <strong>Official Warranty</strong>
                            <span>100% original hardware with authorized replacement coverage</span>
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
                                    <strong style="color: #059669;">🎉 You unlocked FREE Express Delivery!</strong>
                                <?php else: ?>
                                    Add <strong style="color: #EA580C; font-family: monospace;">৳<?= number_format($amountToFreeShipping, 0) ?></strong> more for <strong>FREE Delivery</strong>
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
                            <span class="summary-row-val font-mono" id="summary-subtotal">৳<?= number_format($subtotal, 0) ?></span>
                        </div>

                        <div class="summary-row">
                            <span class="summary-row-label">Estimated Shipping</span>
                            <span class="summary-row-val" id="summary-shipping">
                                <?php if ($shipping === 0.00 && $subtotal > 0): ?>
                                    <span style="color: #059669; font-weight: 700; background: #ECFDF5; padding: 2px 8px; border-radius: 4px; border: 1px solid #A7F3D0; font-size: 12px;">FREE</span>
                                <?php else: ?>
                                    <span class="font-mono">৳<?= number_format($shipping, 0) ?></span>
                                <?php endif; ?>
                            </span>
                        </div>

                        <div class="summary-row" id="summary-discount-row" style="<?= $discount > 0 ? '' : 'display: none;' ?>">
                            <span class="summary-row-label">
                                Coupon Discount 
                                <span id="summary-coupon-code" class="coupon-code-pill font-mono"><?= View::e($cart['coupon_code'] ?? '') ?></span>
                            </span>
                            <span class="summary-row-val font-mono" id="summary-discount" style="color: #059669; font-weight: 700;">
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
                                        <strong class="coupon-applied-code font-mono" id="coupon-applied-code"><?= View::e($cart['coupon_code'] ?? '') ?></strong>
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
                                    class="coupon-text-input font-mono" 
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
                            <span class="summary-total-val font-mono" id="summary-total">৳<?= number_format($total, 0) ?></span>
                        </div>
                    </div>

                    <?php
                        $minOrderThreshold = (float) (function_exists('setting') ? setting('min_order_amount', 0) : 0);
                        $currencySign = function_exists('setting') ? setting('currency_symbol', '৳') : '৳';
                        $isBelowMinOrder = ($minOrderThreshold > 0 && $subtotal < $minOrderThreshold);
                        $amountNeeded = max(0.00, $minOrderThreshold - $subtotal);
                    ?>

                    <?php if ($isBelowMinOrder): ?>
                        <div class="cart-min-order-warning" id="cart-min-order-warning">
                            <span style="font-size: 16px; line-height: 1;">⚠️</span>
                            <div>
                                <strong>Minimum Order Requirement:</strong><br>
                                Orders must reach at least <strong><?= View::e($currencySign) . number_format($minOrderThreshold, 2) ?></strong> to checkout.
                                Please add <strong><?= View::e($currencySign) . number_format($amountNeeded, 2) ?></strong> more to continue.
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Primary Checkout Call to Action -->
                    <div class="summary-actions">
                        <?php if ($isBelowMinOrder): ?>
                            <button type="button" class="btn btn-primary btn-lg btn-proceed-checkout" id="btn-proceed-checkout" style="opacity: 0.65; cursor: not-allowed;" title="Minimum order amount not reached" onclick="alert('Minimum order requirement is <?= View::e($currencySign) . number_format($minOrderThreshold, 2) ?>. Please add <?= View::e($currencySign) . number_format($amountNeeded, 2) ?> more to continue.');">
                                <span>Proceed to Checkout</span>
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="5" y1="12" x2="19" y2="12"/>
                                    <polyline points="12 5 19 12 12 19"/>
                                </svg>
                            </button>
                        <?php else: ?>
                            <a href="/checkout" class="btn btn-primary btn-lg btn-proceed-checkout" id="btn-proceed-checkout">
                                <span>Proceed to Checkout</span>
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="5" y1="12" x2="19" y2="12"/>
                                    <polyline points="12 5 19 12 12 19"/>
                                </svg>
                            </a>
                        <?php endif; ?>

                        <a href="/shop" class="btn btn-ghost btn-sm btn-continue-shopping">
                            ← Continue Shopping
                        </a>
                    </div>

                    <div class="summary-payment-icons">
                        <span class="payment-badge">ZiniPay Escrow</span>
                        <span class="payment-badge">bKash</span>
                        <span class="payment-badge">Nagad</span>
                        <span class="payment-badge">Visa / MC</span>
                        <span class="payment-badge">Cash on Delivery</span>
                    </div>

                    <div class="summary-ssl-guarantee">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                        <span>256-Bit SSL Encrypted &amp; Verified Checkout</span>
                    </div>

                </div>
            </div>

            <!-- Empty Cart State -->
            <div class="cart-empty-state" id="cart-empty-state" style="<?= $isEmpty ? 'display: flex;' : 'display: none;' ?>">
                <div class="cart-empty-icon-wrap">
                    <svg width="46" height="46" viewBox="0 0 24 24" fill="none" stroke="#EA580C" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="21" r="1"/>
                        <circle cx="20" cy="21" r="1"/>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                    </svg>
                </div>
                <h2 class="cart-empty-title">Your Cart is Empty</h2>
                <p class="cart-empty-subtitle">Save products you love and come back later, or explore our flagship catalog for top-tier workstations, laptops, gaming gear, and tech accessories.</p>
                <div class="cart-empty-actions">
                    <a href="/shop" class="btn btn-primary btn-lg" style="gap: 8px;">
                        <span>Explore Flagship Hardware</span>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"/>
                            <polyline points="12 5 19 12 12 19"/>
                        </svg>
                    </a>
                </div>
            </div>

        </div>

    </div>
</div>

<style>
/* ==========================================================================
   Ultra-Premium Cart UI/UX Styles (Orange Theme #EA580C)
   ========================================================================== */
.cart-page-container {
    padding: 32px 0 88px;
    background: transparent;
}

/* Header Row: 2-line layout matching screenshot */
.cart-header-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 28px;
    padding-bottom: 20px;
    border-bottom: 1px solid #E2E8F0;
}

.cart-title-wrap {
    display: flex !important;
    flex-direction: column !important;
    align-items: flex-start !important;
    gap: 6px !important;
    max-width: 620px;
}

.cart-title-badge-row {
    display: flex !important;
    align-items: center !important;
    gap: 12px !important;
    margin-bottom: 4px;
}

.cart-page-title {
    color: #0F172A !important;
    font-size: 30px !important;
    font-weight: 800 !important;
    letter-spacing: -0.025em !important;
    margin: 0 !important;
    line-height: 1.2 !important;
}

.cart-count-badge {
    background: #FFF7ED !important;
    color: #EA580C !important;
    border: 1px solid #FFEDD5 !important;
    font-weight: 700 !important;
    font-size: 12.5px !important;
    padding: 4px 12px !important;
    border-radius: 9999px !important;
    display: inline-flex !important;
    align-items: center !important;
    letter-spacing: 0.02em !important;
}

.cart-header-subtitle {
    font-size: 14px !important;
    color: #64748B !important;
    margin: 0 !important;
    line-height: 1.5 !important;
    display: block !important;
}

.btn-clear-cart {
    color: #94A3B8 !important;
    background: transparent !important;
    border: 1px solid #E2E8F0 !important;
    border-radius: 8px !important;
    padding: 8px 14px !important;
    font-size: 12.5px !important;
    font-weight: 600 !important;
    transition: all 0.2s ease !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.btn-clear-cart:hover {
    color: #EF4444 !important;
    background: #FEF2F2 !important;
    border-color: #FECACA !important;
}

/* Layout Grid */
.cart-layout-grid {
    display: grid;
    grid-template-columns: 1fr 390px;
    gap: 32px;
    align-items: start;
}

.cart-layout-grid.cart-is-empty {
    grid-template-columns: 1fr;
}

/* Items Card & Table */
.cart-items-wrapper {
    background: #FFFFFF !important;
    border: 1px solid #E2E8F0 !important;
    border-radius: 16px !important;
    overflow: hidden !important;
    box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.04) !important;
}

.cart-table {
    width: 100%;
    border-collapse: collapse;
}

.cart-table-head th {
    background: #F8FAFC !important;
    color: #64748B !important;
    border-bottom: 1px solid #E2E8F0 !important;
    font-size: 12px !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.05em !important;
    padding: 16px 20px !important;
}

.cart-th-product { width: 44%; }
.cart-th-price { width: 16%; }
.cart-th-qty { width: 20%; }
.cart-th-subtotal { width: 14%; }
.cart-th-action { width: 6%; text-align: center; }

.cart-item-row {
    border-bottom: 1px solid #F1F5F9 !important;
    transition: background-color 0.15s ease, opacity 0.3s ease, transform 0.3s ease;
}

.cart-item-row:hover {
    background: #FAFAFA !important;
}

.cart-item-row:last-child {
    border-bottom: none !important;
}

.cart-item-row td {
    padding: 20px !important;
    vertical-align: middle;
}

/* Product Info Cell */
.cart-product-cell {
    display: flex;
    align-items: center;
    gap: 16px;
}

.cart-thumb-wrap {
    width: 76px;
    height: 76px;
    border-radius: 12px;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    flex-shrink: 0;
    transition: transform 0.2s ease, border-color 0.2s ease;
    padding: 6px;
}

.cart-thumb-wrap:hover {
    transform: scale(1.04);
    border-color: #EA580C;
}

.cart-thumb-wrap img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}

.cart-thumb-fallback {
    color: #94A3B8;
}

.cart-info-wrap {
    display: flex;
    flex-direction: column;
    gap: 3px;
    min-width: 0;
}

.cart-brand-tag {
    font-size: 10.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    background: #FFF7ED;
    color: #EA580C;
    border: 1px solid #FFEDD5;
    padding: 2px 7px;
    border-radius: 4px;
    width: fit-content;
}

.cart-item-title {
    font-size: 15px;
    font-weight: 700;
    margin: 0;
    line-height: 1.35;
}

.cart-item-title a {
    color: #0F172A !important;
    text-decoration: none;
    transition: color 0.15s ease;
}

.cart-item-title a:hover {
    color: #EA580C !important;
}

.cart-variant-tag {
    display: inline-block;
    font-size: 11px;
    font-weight: 600;
    background: #F1F5F9;
    color: #475569;
    border: 1px solid #E2E8F0;
    padding: 2px 8px;
    border-radius: 6px;
    width: fit-content;
    margin-top: 2px;
}

.cart-item-stock-status {
    margin-top: 3px;
}

/* Stock Badges */
.stock-badge-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 11.5px;
    font-weight: 600;
    padding: 2px 8px;
    border-radius: 9999px;
}

.stock-badge-in {
    background: #ECFDF5;
    color: #059669;
    border: 1px solid #A7F3D0;
}

.stock-badge-amber {
    background: #FFFBEB;
    color: #D97706;
    border: 1px solid #FDE68A;
}

.stock-badge-out {
    background: #FEF2F2;
    color: #DC2626;
    border: 1px solid #FECACA;
}

.stock-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    display: inline-block;
}

.dot-green {
    background: #10B981;
    box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.25);
}

.dot-amber {
    background: #F59E0B;
}

.dot-red {
    background: #EF4444;
}

/* Pricing */
.cart-price-wrap {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.cart-effective-price {
    font-size: 15px !important;
    font-weight: 700 !important;
    color: #0F172A !important;
}

.cart-strikethrough-price {
    font-size: 12px !important;
    color: #94A3B8 !important;
    text-decoration: line-through !important;
}

/* Quantity Stepper (PRD Section 56) */
.cart-qty-stepper {
    display: inline-flex;
    align-items: center;
    background: #FFFFFF !important;
    border: 1.5px solid #CBD5E1 !important;
    border-radius: 10px !important;
    overflow: hidden !important;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04) !important;
}

.qty-btn {
    width: 32px !important;
    height: 32px !important;
    background: #F8FAFC !important;
    border: none !important;
    color: #334155 !important;
    font-size: 16px !important;
    font-weight: 700 !important;
    cursor: pointer !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    transition: all 0.15s ease !important;
    user-select: none !important;
}

.qty-btn:hover:not(:disabled) {
    background: #FFF7ED !important;
    color: #EA580C !important;
}

.qty-btn:disabled {
    opacity: 0.35 !important;
    cursor: not-allowed !important;
}

.qty-input {
    width: 44px !important;
    height: 32px !important;
    background: #FFFFFF !important;
    border: none !important;
    border-left: 1px solid #E2E8F0 !important;
    border-right: 1px solid #E2E8F0 !important;
    color: #0F172A !important;
    font-size: 14px !important;
    font-weight: 800 !important;
    font-family: monospace !important;
    text-align: center !important;
    outline: none !important;
    -moz-appearance: textfield !important;
}

.qty-input::-webkit-outer-spin-button,
.qty-input::-webkit-inner-spin-button {
    -webkit-appearance: none !important;
    margin: 0 !important;
}

.cart-line-total {
    font-size: 16px !important;
    font-weight: 800 !important;
    color: #0F172A !important;
}

.cart-item-remove-btn {
    width: 32px !important;
    height: 32px !important;
    border-radius: 8px !important;
    background: transparent !important;
    border: 1px solid transparent !important;
    color: #94A3B8 !important;
    cursor: pointer !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    transition: all 0.2s ease !important;
    margin: 0 auto !important;
    padding: 0 !important;
}

.cart-item-remove-btn:hover {
    background: #FEF2F2 !important;
    color: #EF4444 !important;
    border-color: #FECACA !important;
    transform: scale(1.05) !important;
}

/* Shopping Assurance Grid */
.cart-shopping-assurance {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    margin-top: 24px;
    padding: 20px;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.02);
}

.assurance-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
}

.assurance-icon-wrap {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.assurance-icon-wrap.icon-amber {
    background: #FFF7ED;
    border: 1px solid #FFEDD5;
}

.assurance-icon-wrap.icon-emerald {
    background: #ECFDF5;
    border: 1px solid #A7F3D0;
}

.assurance-icon-wrap.icon-blue {
    background: #EFF6FF;
    border: 1px solid #BFDBFE;
}

.assurance-text {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.assurance-text strong {
    font-size: 13px;
    color: #0F172A;
    font-weight: 700;
}

.assurance-text span {
    font-size: 11.5px;
    color: #64748B;
    line-height: 1.4;
}

/* Order Summary Card */
.cart-summary-card {
    background: #FFFFFF !important;
    border: 1px solid #E2E8F0 !important;
    border-radius: 16px !important;
    padding: 28px !important;
    position: sticky !important;
    top: 100px !important;
    box-shadow: 0 8px 30px -4px rgba(15, 23, 42, 0.06) !important;
}

.summary-card-title {
    font-size: 20px !important;
    font-weight: 800 !important;
    color: #0F172A !important;
    letter-spacing: -0.02em !important;
    margin: 0 0 20px !important;
}

/* Free Shipping Tracker */
.free-shipping-tracker {
    background: #FFF7ED !important;
    border: 1px solid #FFEDD5 !important;
    border-radius: 12px !important;
    padding: 14px 16px !important;
    margin-bottom: 22px !important;
}

.tracker-header {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: #334155;
    line-height: 1.4;
}

.tracker-icon {
    font-size: 18px;
}

.tracker-progress-bg {
    height: 7px !important;
    background: #FED7AA !important;
    border-radius: 9999px !important;
    overflow: hidden !important;
    margin-top: 10px !important;
}

.tracker-progress-fill {
    height: 100% !important;
    background: linear-gradient(90deg, #EA580C, #10B981) !important;
    border-radius: 9999px !important;
    transition: width 0.4s cubic-bezier(0.16, 1, 0.3, 1) !important;
}

/* Breakdown Rows */
.summary-breakdown {
    margin-bottom: 22px;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 14px;
    font-size: 14px;
}

.summary-row-label {
    color: #64748B;
    display: flex;
    align-items: center;
    gap: 6px;
}

.summary-row-val {
    font-weight: 700;
    color: #0F172A;
}

.summary-divider {
    height: 1px;
    background: #E2E8F0;
    margin: 18px 0;
}

.coupon-code-pill {
    font-size: 11px !important;
    font-weight: 700 !important;
    color: #059669 !important;
    background: #ECFDF5 !important;
    border: 1px solid #A7F3D0 !important;
    padding: 2px 7px !important;
    border-radius: 4px !important;
}

/* Coupon UI Box */
.cart-coupon-box {
    background: #F8FAFC !important;
    border: 1px solid #E2E8F0 !important;
    border-radius: 12px !important;
    padding: 14px !important;
    margin: 16px 0 !important;
}

.coupon-box-header {
    margin-bottom: 10px;
}

.coupon-box-title {
    font-size: 12.5px;
    font-weight: 700;
    color: #334155;
}

.coupon-active-badge {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #ECFDF5 !important;
    border: 1px solid #A7F3D0 !important;
    border-radius: 8px !important;
    padding: 10px 12px !important;
}

.coupon-badge-info {
    display: flex;
    align-items: center;
    gap: 10px;
}

.coupon-applied-icon {
    width: 22px;
    height: 22px;
    background: #059669;
    color: #FFF;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 800;
    flex-shrink: 0;
}

.coupon-applied-code {
    display: block;
    font-size: 13px;
    font-weight: 800;
    color: #059669;
    letter-spacing: 0.04em;
}

.coupon-applied-desc {
    display: block;
    font-size: 11.5px;
    color: #065F46;
    margin-top: 1px;
}

.coupon-remove-btn {
    background: none;
    border: none;
    color: #94A3B8;
    font-size: 14px;
    cursor: pointer;
    padding: 4px 6px;
    border-radius: 4px;
    transition: all 0.15s ease;
}

.coupon-remove-btn:hover {
    color: #EF4444;
    background: #FEF2F2;
}

.coupon-input-form {
    display: flex;
    gap: 8px;
}

.coupon-text-input {
    flex: 1;
    height: 40px !important;
    background: #FFFFFF !important;
    border: 1.5px solid #CBD5E1 !important;
    border-radius: 8px !important;
    padding: 0 12px !important;
    color: #0F172A !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    letter-spacing: 0.05em !important;
    outline: none !important;
    transition: all 0.2s ease !important;
}

.coupon-text-input:focus {
    border-color: #EA580C !important;
    box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.15) !important;
}

.coupon-text-input::placeholder {
    color: #94A3B8 !important;
    font-family: sans-serif;
    font-weight: 500;
    letter-spacing: normal;
}

.btn-apply-coupon {
    height: 40px !important;
    padding: 0 18px !important;
    background: #EA580C !important;
    border: none !important;
    border-radius: 8px !important;
    color: #FFFFFF !important;
    font-size: 12px !important;
    font-weight: 700 !important;
    letter-spacing: 0.04em !important;
    cursor: pointer !important;
    transition: all 0.18s ease !important;
    white-space: nowrap !important;
}

.btn-apply-coupon:hover:not(:disabled) {
    background: #C2410C !important;
    transform: translateY(-1px);
}

.btn-apply-coupon:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.coupon-feedback-msg {
    margin-top: 10px;
    padding: 8px 12px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 500;
}

.coupon-feedback-msg.success {
    background: #ECFDF5;
    border: 1px solid #A7F3D0;
    color: #059669;
}

.coupon-feedback-msg.error {
    background: #FEF2F2;
    border: 1px solid #FECACA;
    color: #DC2626;
}

/* Total Row */
.summary-total-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 8px;
}

.total-label-wrap {
    display: flex;
    flex-direction: column;
}

.summary-total-label {
    font-size: 16px;
    font-weight: 800;
    color: #0F172A;
}

.summary-tax-hint {
    font-size: 11.5px;
    color: #64748B;
    margin-top: 2px;
}

.summary-total-val {
    font-size: 26px !important;
    font-weight: 900 !important;
    color: #0F172A !important;
    letter-spacing: -0.02em !important;
}

.cart-min-order-warning {
    background: #FFFBEB;
    border: 1px solid #FCD34D;
    color: #92400E;
    padding: 12px 14px;
    border-radius: 8px;
    font-size: 12.5px;
    margin-bottom: 14px;
    line-height: 1.45;
    display: flex;
    align-items: flex-start;
    gap: 8px;
}

.btn-proceed-checkout {
    height: 52px !important;
    font-size: 16px !important;
    font-weight: 700 !important;
    width: 100% !important;
    justify-content: center !important;
    background: #EA580C !important;
    border-color: #EA580C !important;
    color: #FFFFFF !important;
    box-shadow: 0 8px 24px rgba(234, 88, 12, 0.35) !important;
    border-radius: 12px !important;
    transition: all 0.2s ease !important;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 8px;
}

.btn-proceed-checkout:hover {
    background: #C2410C !important;
    border-color: #C2410C !important;
    box-shadow: 0 12px 30px rgba(234, 88, 12, 0.48) !important;
    transform: translateY(-2px);
}

.btn-continue-shopping {
    color: #64748B !important;
    justify-content: center;
    width: 100%;
    margin-top: 12px;
    font-size: 13px !important;
    font-weight: 600 !important;
}

.btn-continue-shopping:hover {
    color: #EA580C !important;
}

.summary-payment-icons {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    justify-content: center;
    margin-top: 20px;
    padding-top: 16px;
    border-top: 1px solid #F1F5F9;
}

.payment-badge {
    font-size: 11px;
    font-weight: 600;
    color: #64748B;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    padding: 3px 8px;
    border-radius: 4px;
}

.summary-ssl-guarantee {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    margin-top: 12px;
    font-size: 11px;
    color: #64748B;
    font-weight: 600;
}

/* Empty State Card */
.cart-empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 80px 24px !important;
    background: #FFFFFF !important;
    border: 1px solid #E2E8F0 !important;
    border-radius: 16px !important;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03) !important;
    grid-column: 1 / -1;
}

.cart-empty-icon-wrap {
    width: 96px !important;
    height: 96px !important;
    border-radius: 50% !important;
    background: #FFF7ED !important;
    border: 1px solid #FFEDD5 !important;
    box-shadow: 0 10px 25px -5px rgba(234, 88, 12, 0.15) !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    margin-bottom: 22px !important;
    transition: transform 0.3s ease;
}

.cart-empty-icon-wrap:hover {
    transform: scale(1.05);
}

.cart-empty-title {
    font-size: 26px !important;
    font-weight: 800 !important;
    color: #0F172A !important;
    margin: 0 0 10px !important;
    letter-spacing: -0.02em !important;
}

.cart-empty-subtitle {
    font-size: 15px !important;
    color: #64748B !important;
    margin: 0 0 28px !important;
    max-width: 500px !important;
    line-height: 1.6 !important;
}

.cart-empty-actions .btn-primary {
    background: #EA580C !important;
    border-color: #EA580C !important;
    box-shadow: 0 6px 20px -2px rgba(234, 88, 12, 0.35) !important;
    border-radius: 10px !important;
    padding: 13px 26px !important;
    font-weight: 700 !important;
}

.cart-empty-actions .btn-primary:hover {
    background: #C2410C !important;
    border-color: #C2410C !important;
    transform: translateY(-2px);
    box-shadow: 0 10px 25px -2px rgba(234, 88, 12, 0.45) !important;
}

/* Responsive Rules */
@media (max-width: 992px) {
    .cart-layout-grid {
        grid-template-columns: 1fr;
        gap: 24px;
    }

    .cart-summary-card {
        position: static !important;
        margin-top: 8px;
    }
}

@media (max-width: 768px) {
    .cart-page-container {
        padding: 20px 0 60px;
    }

    .cart-header-row {
        flex-direction: column;
        align-items: stretch;
        gap: 16px;
        margin-bottom: 20px;
        padding-bottom: 16px;
    }

    .cart-page-title {
        font-size: 24px !important;
    }

    .cart-shopping-assurance {
        grid-template-columns: 1fr;
        gap: 12px;
        padding: 16px;
    }

    /* Transform Table into Responsive Cards */
    .cart-items-wrapper {
        border-radius: 12px !important;
    }

    .cart-table,
    .cart-table-head,
    .cart-table-body {
        display: block !important;
        width: 100% !important;
    }

    .cart-table-head {
        display: none !important;
    }

    .cart-item-row {
        display: grid !important;
        grid-template-columns: 1fr auto !important;
        grid-template-areas: 
            "product product"
            "price price"
            "qty subtotal" !important;
        gap: 12px 16px !important;
        padding: 16px !important;
        position: relative !important;
        border-bottom: 1px solid #F1F5F9 !important;
        box-sizing: border-box !important;
    }

    .cart-item-row:last-child {
        border-bottom: none !important;
    }

    .cart-td-product,
    .cart-td-price,
    .cart-td-qty,
    .cart-td-subtotal,
    .cart-td-action {
        display: block !important;
        padding: 0 !important;
        border: none !important;
    }

    .cart-td-product {
        grid-area: product !important;
        padding-right: 40px !important;
    }

    .cart-product-cell {
        gap: 12px !important;
        align-items: flex-start !important;
    }

    .cart-thumb-wrap {
        width: 68px !important;
        height: 68px !important;
        border-radius: 10px !important;
        flex-shrink: 0 !important;
    }

    .cart-item-title {
        font-size: 14px !important;
        line-height: 1.35 !important;
    }

    .cart-td-price {
        grid-area: price !important;
        display: flex !important;
        align-items: center !important;
    }

    .cart-price-wrap {
        flex-direction: row !important;
        align-items: baseline !important;
        gap: 8px !important;
    }

    .cart-effective-price {
        font-size: 15px !important;
    }

    .cart-td-qty {
        grid-area: qty !important;
        display: flex !important;
        align-items: center !important;
        padding-top: 6px !important;
    }

    .cart-qty-stepper {
        height: 42px !important;
        border-radius: 10px !important;
    }

    .qty-btn {
        width: 38px !important;
        height: 42px !important;
        font-size: 16px !important;
    }

    .qty-input {
        width: 48px !important;
        height: 42px !important;
        font-size: 16px !important; /* Prevents iOS Safari auto-zoom on mobile */
    }

    .cart-td-subtotal {
        grid-area: subtotal !important;
        display: flex !important;
        align-items: center !important;
        justify-content: flex-end !important;
        padding-top: 6px !important;
    }

    .cart-line-total {
        font-size: 17.5px !important;
        font-weight: 800 !important;
        color: #EA580C !important;
    }

    .cart-td-action {
        position: absolute !important;
        top: 12px !important;
        right: 12px !important;
        z-index: 2 !important;
    }

    .cart-item-remove-btn {
        width: 44px !important;
        height: 44px !important;
        min-width: 44px !important;
        min-height: 44px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        background: #F8FAFC !important;
        border: 1px solid #E2E8F0 !important;
        border-radius: 10px !important;
        color: #94A3B8 !important;
        transition: all 0.2s ease !important;
    }

    .cart-item-remove-btn:hover {
        color: #EF4444 !important;
        background: #FEF2F2 !important;
        border-color: #FECACA !important;
    }

    .coupon-text-input {
        font-size: 16px !important; /* Prevents iOS Safari auto-zoom */
        height: 44px !important;
    }

    .btn-apply-coupon {
        height: 44px !important;
        min-height: 44px !important;
        font-size: 13px !important;
        font-weight: 700 !important;
        padding: 0 16px !important;
    }

    .cart-summary-card {
        padding: 22px 18px !important;
        border-radius: 14px !important;
    }

    .summary-card-title {
        font-size: 19px !important;
        margin-bottom: 16px !important;
    }

    .summary-total-val {
        font-size: 22px !important;
    }

    .btn-proceed-checkout {
        height: 52px !important;
        min-height: 48px !important;
        font-size: 15.5px !important;
        border-radius: 10px !important;
    }

    .cart-empty-state {
        padding: 48px 16px !important;
        border-radius: 14px !important;
    }

    .cart-empty-title {
        font-size: 22px !important;
    }

    .cart-empty-subtitle {
        font-size: 13.5px !important;
        margin-bottom: 20px !important;
    }
}

@media (max-width: 480px) {
    .cart-thumb-wrap {
        width: 60px !important;
        height: 60px !important;
    }

    .cart-item-title {
        font-size: 13.5px !important;
    }

    .coupon-input-form {
        flex-direction: row;
        gap: 6px;
    }

    .coupon-text-input {
        font-size: 16px !important;
        padding: 0 10px !important;
    }

    .btn-apply-coupon {
        padding: 0 14px !important;
        font-size: 12px !important;
    }

    .summary-payment-icons {
        gap: 6px !important;
    }
}

@media (max-width: 360px) {
    .cart-item-row {
        padding: 12px 10px !important;
    }

    .cart-thumb-wrap {
        width: 52px !important;
        height: 52px !important;
    }

    .qty-btn {
        width: 34px !important;
    }

    .qty-input {
        width: 40px !important;
    }
}
</style>
