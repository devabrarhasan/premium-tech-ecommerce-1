<?php
    /**
     * Customer Single-Page Checkout View (Phase 07 - Step 24)
     * Single Source of Truth: PRD Section 58 & 59 (Customer, Delivery, Payment, Order Summary, Mobile Collapsible, Server Validation)
     * 
     * @var array $cart
     * @var array $districts
     * @var array $prefill
     * @var string $selectedDistrict
     * @var array $errors
     * @var array $breadcrumbs
     * @var string $pageTitle
     */
    use App\Core\View;

    $items = $cart['items'] ?? [];
    $itemsCount = (int) ($cart['items_count'] ?? 0);
    $subtotal = (float) ($cart['subtotal'] ?? 0.00);
    $shipping = (float) ($cart['shipping'] ?? 0.00);
    $discount = (float) ($cart['discount_amount'] ?? $cart['discount'] ?? 0.00);
    $couponCode = $cart['coupon_code'] ?? null;
    $total = (float) ($cart['total'] ?? 0.00);
    $isFreeShipping = !empty($cart['is_free_shipping']);
?>

<div class="checkout-page-container">
    <div class="container">
        
        <!-- Breadcrumbs -->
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

        <!-- Checkout Header -->
        <div class="checkout-header-row">
            <div>
                <h1 class="checkout-page-title">Checkout</h1>
                <p class="checkout-page-subtitle">Complete your purchase with encrypted bank-grade security and fast delivery across Bangladesh.</p>
            </div>
            <div class="checkout-security-badge">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
                <span>256-Bit SSL Encrypted</span>
            </div>
        </div>

        <!-- Mobile Collapsible Order Summary Trigger -->
        <div class="checkout-mobile-summary-bar" id="mobile-summary-toggle">
            <div class="mobile-summary-left">
                <span class="mobile-summary-icon">🛒</span>
                <span class="mobile-summary-title">Order Summary (<span id="mobile-summary-count"><?= $itemsCount ?></span> items)</span>
                <svg class="mobile-summary-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="6 9 12 15 18 9"/>
                </svg>
            </div>
            <span class="mobile-summary-total" id="mobile-summary-total">৳<?= number_format($total, 0) ?></span>
        </div>

        <!-- Main Checkout Grid (Left: Form Sections 01-03, Right: Order Summary) -->
        <div class="checkout-layout-grid">
            
            <!-- Left Column: Single Page Checkout Form -->
            <div class="checkout-form-col">
                <form action="/checkout" method="POST" id="checkout-form" class="checkout-form" novalidate>
                    <?= csrf_field() ?>

                    <!-- SECTION 01: Customer Information -->
                    <div class="checkout-section-card" id="checkout-sec-customer">
                        <div class="checkout-section-header">
                            <div class="checkout-step-badge">01</div>
                            <div>
                                <h2 class="checkout-section-title">Customer Information</h2>
                                <p class="checkout-section-desc">We will send order status alerts, receipt, and tracking details to this email and phone.</p>
                            </div>
                        </div>

                        <div class="checkout-fields-grid">
                            <div class="checkout-form-group col-span-2 <?= !empty($errors['customer_name']) ? 'has-error' : '' ?>">
                                <label for="customer_name" class="checkout-label">
                                    Full Name <span class="required-star">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    id="customer_name" 
                                    name="customer_name" 
                                    class="checkout-input" 
                                    value="<?= View::e($prefill['name'] ?? '') ?>" 
                                    placeholder="e.g. Tanvir Hossain" 
                                    required
                                    minlength="2"
                                    maxlength="100"
                                    autocomplete="name"
                                >
                                <?php if (!empty($errors['customer_name'])): ?>
                                    <div class="checkout-error-text"><?= View::e($errors['customer_name']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="checkout-form-group <?= !empty($errors['customer_email']) ? 'has-error' : '' ?>">
                                <label for="customer_email" class="checkout-label">
                                    Email Address <span class="required-star">*</span>
                                </label>
                                <input 
                                    type="email" 
                                    id="customer_email" 
                                    name="customer_email" 
                                    class="checkout-input" 
                                    value="<?= View::e($prefill['email'] ?? '') ?>" 
                                    placeholder="tanvir@example.com" 
                                    required
                                    autocomplete="email"
                                >
                                <?php if (!empty($errors['customer_email'])): ?>
                                    <div class="checkout-error-text"><?= View::e($errors['customer_email']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="checkout-form-group <?= !empty($errors['customer_phone']) ? 'has-error' : '' ?>">
                                <label for="customer_phone" class="checkout-label">
                                    Phone Number <span class="required-star">*</span>
                                </label>
                                <div class="input-with-prefix">
                                    <span class="input-prefix">🇧🇩 +88</span>
                                    <input 
                                        type="tel" 
                                        id="customer_phone" 
                                        name="customer_phone" 
                                        class="checkout-input input-has-prefix" 
                                        value="<?= View::e($prefill['phone'] ?? '') ?>" 
                                        placeholder="01712345678" 
                                        required
                                        maxlength="15"
                                        autocomplete="tel"
                                    >
                                </div>
                                <?php if (!empty($errors['customer_phone'])): ?>
                                    <div class="checkout-error-text"><?= View::e($errors['customer_phone']) ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 02: Delivery Information -->
                    <div class="checkout-section-card" id="checkout-sec-delivery">
                        <div class="checkout-section-header">
                            <div class="checkout-step-badge">02</div>
                            <div>
                                <h2 class="checkout-section-title">Delivery Information</h2>
                                <p class="checkout-section-desc">Fast and careful nationwide express delivery. Rates update automatically by district.</p>
                            </div>
                        </div>

                        <div class="checkout-fields-grid">
                            <div class="checkout-form-group col-span-2 <?= !empty($errors['shipping_address']) ? 'has-error' : '' ?>">
                                <label for="shipping_address" class="checkout-label">
                                    Street Address / House &amp; Road <span class="required-star">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    id="shipping_address" 
                                    name="shipping_address" 
                                    class="checkout-input" 
                                    value="<?= View::e($prefill['address'] ?? '') ?>" 
                                    placeholder="House #12, Road #4, Block #B, Banani" 
                                    required
                                    minlength="5"
                                    autocomplete="street-address"
                                >
                                <?php if (!empty($errors['shipping_address'])): ?>
                                    <div class="checkout-error-text"><?= View::e($errors['shipping_address']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="checkout-form-group <?= !empty($errors['shipping_district']) ? 'has-error' : '' ?>">
                                <label for="shipping_district" class="checkout-label">
                                    District <span class="required-star">*</span>
                                </label>
                                <div class="select-wrapper">
                                    <select 
                                        id="shipping_district" 
                                        name="shipping_district" 
                                        class="checkout-select" 
                                        required
                                        onchange="if(window.Checkout) { window.Checkout.onDistrictChange(this.value); }"
                                    >
                                        <?php foreach ($districts as $district): ?>
                                            <option value="<?= View::e($district) ?>" <?= strcasecmp($selectedDistrict, $district) === 0 ? 'selected' : '' ?>>
                                                <?= View::e($district) ?> <?= strcasecmp($district, 'Dhaka') === 0 ? '(Inside Dhaka — ৳60)' : '(Outside Dhaka — ৳120)' ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <svg class="select-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="6 9 12 15 18 9"/>
                                    </svg>
                                </div>
                                <?php if (!empty($errors['shipping_district'])): ?>
                                    <div class="checkout-error-text"><?= View::e($errors['shipping_district']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="checkout-form-group <?= !empty($errors['shipping_area']) ? 'has-error' : '' ?>">
                                <label for="shipping_area" class="checkout-label">
                                    Area / Thana <span class="text-muted">(Optional)</span>
                                </label>
                                <input 
                                    type="text" 
                                    id="shipping_area" 
                                    name="shipping_area" 
                                    class="checkout-input" 
                                    value="<?= View::e($prefill['area'] ?? '') ?>" 
                                    placeholder="e.g. Banani / Dhanmondi / Agrabad"
                                >
                            </div>

                            <div class="checkout-form-group col-span-2">
                                <label for="customer_notes" class="checkout-label">
                                    Order Instructions / Notes <span class="text-muted">(Optional)</span>
                                </label>
                                <textarea 
                                    id="customer_notes" 
                                    name="customer_notes" 
                                    class="checkout-textarea" 
                                    rows="2" 
                                    placeholder="Special delivery instructions, gate code, or preferred delivery timing..."
                                ><?= View::e($prefill['customer_notes'] ?? '') ?></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 03: Payment Method -->
                    <div class="checkout-section-card" id="checkout-sec-payment">
                        <div class="checkout-section-header">
                            <div class="checkout-step-badge">03</div>
                            <div>
                                <h2 class="checkout-section-title">Payment Method</h2>
                                <p class="checkout-section-desc">Select your preferred payment gateway. Transactions are protected by escrow.</p>
                            </div>
                        </div>

                        <div class="payment-options-grid">
                            
                            <!-- Option 1: ZiniPay Escrow Gateway -->
                            <label class="payment-method-card active" id="pay-card-zinipay">
                                <div class="payment-card-head">
                                    <input 
                                        type="radio" 
                                        name="payment_method" 
                                        value="zinipay" 
                                        checked 
                                        class="payment-radio"
                                        onchange="if(window.Checkout) { window.Checkout.onPaymentMethodChange('zinipay'); }"
                                    >
                                    <div class="payment-title-wrap">
                                        <div class="payment-name-row">
                                            <span class="payment-title">ZiniPay Escrow Gateway</span>
                                            <span class="badge-recommended">Recommended</span>
                                        </div>
                                        <p class="payment-desc">Instant online payment via bKash, Nagad, Rocket, Upay, Visa, or Mastercard with 100% Buyer Protection.</p>
                                    </div>
                                </div>
                                <div class="payment-gateways-strip">
                                    <span class="gateway-tag">bKash</span>
                                    <span class="gateway-tag">Nagad</span>
                                    <span class="gateway-tag">Rocket</span>
                                    <span class="gateway-tag">Visa</span>
                                    <span class="gateway-tag">Mastercard</span>
                                </div>
                            </label>

                            <?php
                            $isCodActive = isset($codEnabled) ? (bool)$codEnabled : ((function_exists('setting') ? setting('cod_enabled', '1') : '1') === '1');
                            ?>
                            <?php if ($isCodActive): ?>
                            <!-- Option 2: Cash on Delivery -->
                            <label class="payment-method-card" id="pay-card-cod">
                                <div class="payment-card-head">
                                    <input 
                                        type="radio" 
                                        name="payment_method" 
                                        value="cod" 
                                        class="payment-radio"
                                        onchange="if(window.Checkout) { window.Checkout.onPaymentMethodChange('cod'); }"
                                    >
                                    <div class="payment-title-wrap">
                                        <div class="payment-name-row">
                                            <span class="payment-title">Cash on Delivery (COD)</span>
                                            <span class="badge-neutral">Pay on Delivery</span>
                                        </div>
                                        <p class="payment-desc">Inspect your parcel and pay cash or digital wallet directly to the courier agent at your doorstep.</p>
                                    </div>
                                </div>
                            </label>
                            <?php endif; ?>

                        </div>

                        <?php if (!empty($errors['payment_method'])): ?>
                            <div class="checkout-error-text" style="margin-top: 10px;"><?= View::e($errors['payment_method']) ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Place Order Action (Desktop & Mobile) -->
                    <div class="checkout-submit-card">
                        <button type="submit" class="btn btn-primary btn-lg btn-place-order" id="btn-submit-order">
                            <span class="btn-spinner" id="btn-order-spinner" style="display: none;"></span>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                            <span id="btn-order-label">Place Order &bull; ৳<?= number_format($total, 0) ?></span>
                        </button>
                        <p class="checkout-terms-text">
                            By placing this order, you agree to our <a href="#" target="_blank">Terms of Service</a>, <a href="#" target="_blank">Warranty Policy</a>, and <a href="#" target="_blank">Return Guidelines</a>.
                        </p>
                    </div>

                </form>
            </div>

            <!-- Right Column: Sticky Order Summary -->
            <div class="checkout-summary-col">
                <div class="checkout-summary-card" id="checkout-summary-card">
                    
                    <div class="summary-header">
                        <h3 class="summary-title">Order Summary</h3>
                        <span class="summary-badge"><span id="summary-items-count"><?= $itemsCount ?></span> items</span>
                    </div>

                    <!-- Cart Item Snapshots List -->
                    <div class="checkout-items-list" id="checkout-items-list">
                        <?php foreach ($items as $item): ?>
                            <?php
                                $itemPrice = (float) $item['unit_price'];
                                $itemSubtotal = (float) $item['line_total'];
                                $qty = (int) $item['quantity'];
                                $thumb = $item['product_thumbnail'] ?: '/assets/images/product-placeholder.png';
                            ?>
                            <div class="checkout-item-row" id="checkout-item-<?= (int) $item['id'] ?>">
                                <div class="checkout-item-thumb-wrap">
                                    <img src="<?= View::e($thumb) ?>" alt="<?= View::e($item['product_name']) ?>" class="checkout-item-thumb" loading="lazy">
                                    <span class="checkout-item-qty-badge"><?= $qty ?></span>
                                </div>
                                <div class="checkout-item-details">
                                    <h4 class="checkout-item-name"><?= View::e($item['product_name']) ?></h4>
                                    <?php if (!empty($item['variant_name'])): ?>
                                        <span class="checkout-item-variant"><?= View::e($item['variant_name']) ?></span>
                                    <?php endif; ?>
                                    <span class="checkout-item-unit-price">৳<?= number_format($itemPrice, 0) ?> × <?= $qty ?></span>
                                </div>
                                <div class="checkout-item-total">
                                    <span>৳<?= number_format($itemSubtotal, 0) ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="summary-divider"></div>

                    <!-- Coupon Code Input Widget -->
                    <div class="checkout-coupon-widget">
                        <label class="coupon-label">Have a coupon promo code?</label>
                        
                        <!-- Applied Coupon State -->
                        <div class="coupon-applied-box" id="checkout-coupon-applied-box" style="<?= !empty($couponCode) ? 'display: flex;' : 'display: none;' ?>">
                            <div class="coupon-applied-info">
                                <span class="coupon-applied-badge">✓ APPLIED</span>
                                <strong class="coupon-applied-code" id="checkout-applied-code-text"><?= View::e($couponCode ?? '') ?></strong>
                            </div>
                            <button 
                                type="button" 
                                class="coupon-remove-btn" 
                                id="btn-checkout-remove-coupon" 
                                title="Remove coupon"
                                onclick="if(window.Checkout) { window.Checkout.removeCoupon(); }"
                            >
                                ✕
                            </button>
                        </div>

                        <!-- Coupon Form -->
                        <form id="checkout-coupon-form" class="coupon-input-form" style="<?= empty($couponCode) ? 'display: flex;' : 'display: none;' ?>" onsubmit="if(window.Checkout) { window.Checkout.applyCoupon(document.getElementById('checkout-coupon-code').value); } return false;">
                            <input 
                                type="text" 
                                id="checkout-coupon-code" 
                                class="coupon-text-input" 
                                placeholder="ENTER PROMO CODE" 
                                maxlength="50" 
                                autocomplete="off"
                                oninput="this.value = this.value.toUpperCase().replace(/[^A-Z0-9_-]/g, '')"
                            >
                            <button type="submit" class="btn-apply-coupon" id="btn-checkout-apply-coupon">
                                <span>APPLY</span>
                            </button>
                        </form>
                        <div class="coupon-feedback-msg" id="checkout-coupon-feedback" style="display: none;"></div>
                    </div>

                    <div class="summary-divider"></div>

                    <!-- Financial Totals -->
                    <div class="summary-financials">
                        <div class="summary-row">
                            <span class="summary-label">Subtotal</span>
                            <span class="summary-val" id="summary-subtotal">৳<?= number_format($subtotal, 0) ?></span>
                        </div>

                        <div class="summary-row" id="summary-discount-row" style="<?= $discount > 0 ? 'display: flex;' : 'display: none;' ?>">
                            <span class="summary-label">Coupon Discount</span>
                            <span class="summary-val summary-discount-val" id="summary-discount">-৳<?= number_format($discount, 0) ?></span>
                        </div>

                        <div class="summary-row">
                            <div class="shipping-label-wrap">
                                <span class="summary-label">Estimated Shipping</span>
                                <span class="shipping-hint" id="summary-shipping-hint">
                                    <?= strcasecmp($selectedDistrict, 'Dhaka') === 0 ? 'Inside Dhaka Express' : 'Nationwide Courier' ?>
                                </span>
                            </div>
                            <span class="summary-val <?= $shipping === 0.0 ? 'free-shipping-text' : '' ?>" id="summary-shipping">
                                <?= $shipping > 0 ? '৳' . number_format($shipping, 0) : 'Free' ?>
                            </span>
                        </div>

                        <div class="summary-divider"></div>

                        <div class="summary-total-row">
                            <div class="total-label-wrap">
                                <span class="summary-total-label">Grand Total</span>
                                <span class="summary-tax-hint">Inclusive of all applicable VAT &amp; taxes</span>
                            </div>
                            <span class="summary-total-val" id="summary-grand-total">৳<?= number_format($total, 0) ?></span>
                        </div>
                    </div>

                    <!-- Trust Seals -->
                    <div class="summary-trust-seals">
                        <div class="trust-seal-item">
                            <span class="trust-icon">🛡️</span>
                            <div class="trust-text">
                                <strong>Official Warranty</strong>
                                <span>100% Genuine Tech Products</span>
                            </div>
                        </div>
                        <div class="trust-seal-item">
                            <span class="trust-icon">⚡</span>
                            <div class="trust-text">
                                <strong>Express Delivery</strong>
                                <span id="checkout-estimated-delivery"><?= \App\Core\View::e(($estimatedDelivery ?? (strcasecmp($selectedDistrict, 'Dhaka') === 0 ? setting('estimated_delivery_inside', '24 - 48 Hours') : setting('estimated_delivery_outside', '3 - 5 Business Days'))) . (strcasecmp($selectedDistrict, 'Dhaka') === 0 ? ' (Inside Dhaka)' : ' (Nationwide)')) ?></span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>

    </div>
</div>

<!-- Google Analytics GA4: begin_checkout and add_payment_info Events (PRD Section 106 & Step 40) -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    var checkoutCartData = {
        total: <?= (float) $total ?>,
        coupon: <?= json_encode($couponCode) ?>,
        items: <?= json_encode(array_map(function($it) {
            return [
                'id' => (string) ($it['product_id'] ?? $it['id'] ?? ''),
                'name' => (string) ($it['product_name'] ?? $it['name'] ?? ''),
                'price' => (float) ($it['price'] ?? 0),
                'quantity' => (int) ($it['quantity'] ?? 1),
                'variant' => (string) ($it['variant_info'] ?? $it['variant'] ?? '')
            ];
        }, $items), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>
    };

    // 1. Fire begin_checkout event
    if (window.TechAnalytics) {
        window.TechAnalytics.beginCheckout(checkoutCartData);
    }

    // 2. Fire add_payment_info on payment method radio changes
    document.querySelectorAll('input[name="payment_method"]').forEach(function(radio) {
        radio.addEventListener('change', function() {
            if (radio.checked && window.TechAnalytics) {
                window.TechAnalytics.addPaymentInfo(radio.value, checkoutCartData);
            }
        });
    });

    // Fire initial add_payment_info with selected default payment method
    var checkedRadio = document.querySelector('input[name="payment_method"]:checked');
    if (checkedRadio && window.TechAnalytics) {
        window.TechAnalytics.addPaymentInfo(checkedRadio.value, checkoutCartData);
    }
});
</script>
