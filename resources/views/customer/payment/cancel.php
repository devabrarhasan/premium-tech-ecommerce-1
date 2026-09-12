<?php
    /**
     * Customer Payment Cancelled View
     * 
     * @var array|null $order
     * @var string $orderNumber
     * @var string $invoiceId
     * @var array $breadcrumbs
     * @var string $pageTitle
     */
    use App\Core\View;

    $orderNum = !empty($orderNumber) ? $orderNumber : ($order['order_number'] ?? '');
    $displayOrderNum = str_replace('ORD-', '', $orderNum);
    $totalAmount = $order ? (float) ($order['total_amount'] ?? 0) : 0;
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
            
            <!-- Warning / Cancel Icon -->
            <div class="order-success-icon-wrap warning-glow-wrap">
                <div class="order-warning-circle">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                </div>
            </div>

            <!-- Header Titles -->
            <h1 class="order-success-title">Payment Cancelled</h1>
            <p class="order-success-subtitle">
                Your ZiniPay payment session was cancelled. No money was deducted from your account. 
                Your order is saved in pending status so you can complete payment whenever you are ready.
            </p>

            <?php if (!empty($orderNum)): ?>
                <!-- Order Reference Card -->
                <div class="order-meta-card">
                    <div class="order-meta-grid">
                        <div class="order-meta-item">
                            <span class="meta-label">Order Reference</span>
                            <span class="meta-value order-id-highlight" data-order-number="<?= View::e($orderNum) ?>">Order #<?= View::e($displayOrderNum) ?></span>
                        </div>
                        <?php if ($totalAmount > 0): ?>
                            <div class="order-meta-item">
                                <span class="meta-label">Total Amount</span>
                                <span class="meta-value total-highlight">৳<?= number_format($totalAmount, 0) ?></span>
                            </div>
                        <?php endif; ?>
                        <div class="order-meta-item">
                            <span class="meta-label">Current Status</span>
                            <span class="status-badge badge-warning">Payment Pending</span>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Action Buttons -->
            <div class="order-actions-bar">
                <?php if (!empty($orderNum)): ?>
                    <a href="/payment/zinipay/pay/<?= urlencode($orderNum) ?>" class="btn-checkout-primary btn-action-lg btn-retry-payment" id="btn-retry-payment">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="23 4 23 10 17 10"/>
                            <path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/>
                        </svg>
                        Retry Payment with ZiniPay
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
