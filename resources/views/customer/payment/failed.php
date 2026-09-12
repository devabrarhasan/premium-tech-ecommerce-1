<?php
    /**
     * Customer Payment Failed View (PRD Section 63)
     * "Payment Unsuccessful / Your payment could not be completed. / Your order has not been confirmed. / [Try Again] [Back to Checkout]"
     * 
     * @var array|null $order
     * @var string $orderNumber
     * @var array $breadcrumbs
     * @var string $pageTitle
     */
    use App\Core\View;

    $orderNum = !empty($orderNumber) ? $orderNumber : ($order['order_number'] ?? '');
    $displayOrderNum = str_replace('ORD-', '', $orderNum);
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

            <?php if (!empty($orderNum)): ?>
                <div class="order-meta-card">
                    <div class="order-meta-grid">
                        <div class="order-meta-item">
                            <span class="meta-label">Order Reference</span>
                            <span class="meta-value order-id-highlight">Order #<?= View::e($displayOrderNum) ?></span>
                        </div>
                        <div class="order-meta-item">
                            <span class="meta-label">Payment Status</span>
                            <span class="status-badge badge-danger">Payment Failed / Incomplete</span>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Action Buttons matching PRD Section 63 -->
            <div class="order-actions-bar">
                <?php if (!empty($orderNum)): ?>
                    <a href="/payment/zinipay/pay/<?= urlencode($orderNum) ?>" class="btn-checkout-primary btn-action-lg">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="23 4 23 10 17 10"/>
                            <path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/>
                        </svg>
                        Try Again
                    </a>
                <?php endif; ?>
                <a href="/checkout" class="btn-checkout-secondary btn-action-lg">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M19 12H5M12 19l-7-7 7-7"/>
                    </svg>
                    Back to Checkout
                </a>
                <a href="/shop" class="btn-checkout-text">
                    Continue Shopping
                </a>
            </div>

        </div>

    </div>
</div>
