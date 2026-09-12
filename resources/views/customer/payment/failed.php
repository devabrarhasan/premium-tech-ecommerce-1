<?php
    /**
     * Customer Payment Failed View (PRD Section 63 & Worklog Step 27)
     * "Payment Unsuccessful / Your payment could not be completed. / Your order has not been confirmed. / [Try Again] [Back to Checkout]"
     * 
     * @var array|null $order
     * @var \App\Models\Payment|null $payment
     * @var string $orderNumber
     * @var string $failureReason
     * @var array $breadcrumbs
     * @var string $pageTitle
     */
    use App\Core\View;

    $orderNum = !empty($orderNumber) ? $orderNumber : ($order['order_number'] ?? '');
    $displayOrderNum = str_starts_with($orderNum, 'ORD-') ? substr($orderNum, 4) : $orderNum;
    $totalAmount = $order ? (float) ($order['total_amount'] ?? 0) : ($payment ? (float) $payment->amount : 0);
    $items = $order['items'] ?? [];
    $subtotal = $order ? (float) ($order['subtotal'] ?? 0) : 0;
    $shippingCost = $order ? (float) ($order['shipping_cost'] ?? 0) : 0;
    $discountAmount = $order ? (float) ($order['discount_amount'] ?? 0) : 0;
?>

<div class="order-success-page payment-result-page">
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

        <div class="order-success-container">
            
            <!-- Radiant Danger Icon -->
            <div class="order-success-icon-wrap danger-glow-wrap">
                <div class="order-danger-circle">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="15" y1="9" x2="9" y2="15"/>
                        <line x1="9" y1="9" x2="15" y2="15"/>
                    </svg>
                </div>
            </div>

            <!-- Header Titles matching PRD Section 63 -->
            <h1 class="order-success-title">Payment Unsuccessful</h1>
            <p class="order-success-subtitle">
                Your payment could not be completed. Your order has not been confirmed.
            </p>

            <?php if (!empty($failureReason)): ?>
                <div class="alert alert-danger" style="margin-bottom: 24px; text-align: left; background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.25); border-radius: 8px; padding: 12px 16px; font-size: 13px; color: #FCA5A5;">
                    <strong>Notice:</strong> <?= View::e($failureReason) ?>
                </div>
            <?php endif; ?>

            <!-- Order Reference Card -->
            <?php if (!empty($orderNum)): ?>
                <div class="order-meta-card">
                    <div class="order-meta-grid">
                        <div class="order-meta-item">
                            <span class="meta-label">Order Reference</span>
                            <span class="meta-value order-id-highlight" data-order-number="<?= View::e($orderNum) ?>">Order #<?= View::e($displayOrderNum) ?></span>
                        </div>
                        <?php if ($totalAmount > 0): ?>
                            <div class="order-meta-item">
                                <span class="meta-label">Total Due</span>
                                <span class="meta-value total-highlight">৳<?= number_format($totalAmount, 0) ?></span>
                            </div>
                        <?php endif; ?>
                        <div class="order-meta-item">
                            <span class="meta-label">Payment Status</span>
                            <span class="status-badge badge-danger">Payment Failed / Incomplete</span>
                        </div>
                        <div class="order-meta-item">
                            <span class="meta-label">Payment Method</span>
                            <span class="meta-value">ZiniPay Escrow Gateway</span>
                        </div>
                    </div>

                    <?php if ($payment && !empty($payment->invoice_id)): ?>
                        <div class="order-gateway-meta" style="margin-top: 16px; padding-top: 12px; border-top: 1px dashed rgba(255, 255, 255, 0.08); display: flex; flex-wrap: wrap; gap: 16px; font-size: 13px; color: var(--text-muted);">
                            <span>Invoice Reference: <strong style="font-family: monospace; color: #FFF;"><?= View::e($payment->invoice_id) ?></strong></span>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Order Summary Section (Worklog Step 27) -->
            <?php if (!empty($items)): ?>
                <div class="order-details-card" style="margin-top: 24px; text-align: left;">
                    <div class="order-details-split">
                        
                        <div class="order-delivery-info">
                            <h3 class="card-mini-title">Troubleshooting & Next Steps</h3>
                            <p class="delivery-address-text" style="color: var(--text-secondary); line-height: 1.6;">
                                No money was charged, or any temporary authorization will be automatically reversed by your bank.
                                Your pending order reference is safely preserved so you don't have to rebuild your shopping cart.
                            </p>
                            <div style="margin-top: 16px; padding: 12px; background: rgba(255, 255, 255, 0.03); border-radius: 6px; border: 1px solid rgba(255, 255, 255, 0.06); font-size: 13px; color: var(--text-muted);">
                                💡 <strong>Tip:</strong> Click <em>Try Again</em> below to retry your transaction securely with bKash, Nagad, Rocket, or Visa/Mastercard via ZiniPay.
                            </div>
                        </div>

                        <div class="order-items-summary">
                            <h3 class="card-mini-title">Order Items (<?= count($items) ?>)</h3>
                            <div class="order-summary-items-list">
                                <?php foreach ($items as $item): ?>
                                    <div class="order-summary-item-row">
                                        <div class="summary-item-left">
                                            <span class="summary-item-qty"><?= (int) $item['quantity'] ?>×</span>
                                            <div class="summary-item-text">
                                                <span class="summary-item-name"><?= View::e($item['product_name']) ?></span>
                                                <?php if (!empty($item['variant_info'])): ?>
                                                    <span class="summary-item-variant"><?= View::e($item['variant_info']) ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <span class="summary-item-price">৳<?= number_format((float) $item['subtotal'], 0) ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <div class="order-mini-financials">
                                <div class="mini-fin-row">
                                    <span>Subtotal</span>
                                    <span>৳<?= number_format($subtotal, 0) ?></span>
                                </div>
                                <?php if ($discountAmount > 0): ?>
                                    <div class="mini-fin-row text-success">
                                        <span>Discount</span>
                                        <span>-৳<?= number_format($discountAmount, 0) ?></span>
                                    </div>
                                <?php endif; ?>
                                <div class="mini-fin-row">
                                    <span>Shipping</span>
                                    <span><?= $shippingCost > 0 ? '৳' . number_format($shippingCost, 0) : 'Free' ?></span>
                                </div>
                                <div class="mini-fin-row grand-total-row">
                                    <strong>Total Due</strong>
                                    <strong>৳<?= number_format($totalAmount, 0) ?></strong>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            <?php endif; ?>

            <!-- Action Buttons matching PRD Section 63: [Try Again] [Back to Checkout] -->
            <div class="order-actions-bar" style="margin-top: 32px;">
                <?php if (!empty($orderNum)): ?>
                    <a href="/payment/zinipay/pay/<?= urlencode($orderNum) ?>" class="btn-checkout-primary btn-action-lg btn-try-again" id="btn-try-again">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="23 4 23 10 17 10"/>
                            <path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/>
                        </svg>
                        Try Again
                    </a>
                <?php endif; ?>
                <a href="/checkout" class="btn-checkout-secondary btn-action-lg btn-back-checkout" id="btn-back-checkout">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M19 12H5M12 19l-7-7 7-7"/>
                    </svg>
                    Back to Checkout
                </a>
                <a href="/shop" class="btn-checkout-text btn-continue-shopping" id="btn-continue-shopping">
                    Continue Shopping
                </a>
            </div>

        </div>

    </div>
</div>
