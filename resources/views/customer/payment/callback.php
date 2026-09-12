<?php
    /**
     * Customer Payment Callback / Verification View
     * 
     * @var array|null $order
     * @var \App\Models\Payment|null $payment
     * @var string $orderNumber
     * @var string $invoiceId
     * @var string $gatewayStatus
     * @var array $breadcrumbs
     * @var string $pageTitle
     */
    use App\Core\View;

    $orderNum = !empty($orderNumber) ? $orderNumber : ($order['order_number'] ?? '');
    $displayOrderNum = str_replace('ORD-', '', $orderNum);
    $totalAmount = $order ? (float) ($order['total_amount'] ?? 0) : ($payment ? (float) $payment->amount : 0);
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
            
            <!-- Animated Spinner / Verification Icon -->
            <div class="order-success-icon-wrap info-glow-wrap">
                <div class="order-info-circle">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="spin-icon">
                        <circle cx="12" cy="12" r="10" stroke-opacity="0.25"/>
                        <path d="M12 2a10 10 0 0 1 10 10" stroke-linecap="round"/>
                    </svg>
                </div>
            </div>

            <!-- Header Titles -->
            <h1 class="order-success-title">Verifying Payment</h1>
            <p class="order-success-subtitle">
                We are communicating with ZiniPay to confirm your transaction details. 
                As soon as the payment callback completes, your order will be confirmed and scheduled for dispatch.
            </p>

            <!-- Order Reference Card -->
            <div class="order-meta-card">
                <div class="order-meta-grid">
                    <?php if (!empty($orderNum)): ?>
                        <div class="order-meta-item">
                            <span class="meta-label">Order Reference</span>
                            <span class="meta-value order-id-highlight">Order #<?= View::e($displayOrderNum) ?></span>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($invoiceId)): ?>
                        <div class="order-meta-item">
                            <span class="meta-label">Invoice ID</span>
                            <span class="meta-value" style="font-family: monospace; font-size: 0.9rem;"><?= View::e($invoiceId) ?></span>
                        </div>
                    <?php endif; ?>
                    <?php if ($totalAmount > 0): ?>
                        <div class="order-meta-item">
                            <span class="meta-label">Total Amount</span>
                            <span class="meta-value total-highlight">৳<?= number_format($totalAmount, 0) ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="order-meta-item">
                        <span class="meta-label">Gateway Status</span>
                        <span class="status-badge badge-info">Awaiting Confirmation</span>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="order-actions-bar">
                <?php if (!empty($orderNum)): ?>
                    <a href="/order-success/<?= urlencode($orderNum) ?>" class="btn-checkout-primary btn-action-lg">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                            <polyline points="22 4 12 14.01 9 11.01"/>
                        </svg>
                        Check Order Status
                    </a>
                <?php endif; ?>
                <a href="/shop" class="btn-checkout-secondary btn-action-lg">
                    Continue Shopping
                </a>
            </div>

        </div>

    </div>
</div>
