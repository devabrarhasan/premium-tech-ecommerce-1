<?php
    /**
     * Customer Order Confirmed View (Phase 07 - Step 24 & PRD Section 62)
     * Single Source of Truth: PRD Section 62 (Checkmark, Order Confirmed, Order #TN-XXXXX, Total, Track Order, Continue Shopping)
     * 
     * @var array $order
     * @var array $breadcrumbs
     * @var string $pageTitle
     */
    use App\Core\View;

    $orderNumber = $order['order_number'] ?? '';
    // Display format: Order #TN-10245
    $displayOrderNum = str_replace('ORD-', '', $orderNumber);
    $totalAmount = (float) ($order['total_amount'] ?? 0);
    $subtotal = (float) ($order['subtotal'] ?? 0);
    $shippingCost = (float) ($order['shipping_cost'] ?? 0);
    $discountAmount = (float) ($order['discount_amount'] ?? 0);
    $paymentMethod = $order['payment_method'] ?? 'zinipay';
    $paymentStatus = $order['payment_status'] ?? 'pending';
    $orderStatus = $order['order_status'] ?? 'pending';
    $items = $order['items'] ?? [];
?>

<div class="order-success-page">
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
            
            <!-- Radiant Success Icon -->
            <div class="order-success-icon-wrap">
                <div class="order-success-glow"></div>
                <div class="order-success-circle">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                </div>
            </div>

            <!-- Header Titles -->
            <h1 class="order-success-title">Order Confirmed</h1>
            <p class="order-success-subtitle">Thank you for your purchase. We have received your order and our logistics team is preparing it for dispatch.</p>

            <!-- Order Reference Card (PRD Section 62) -->
            <div class="order-meta-card">
                <div class="order-meta-grid">
                    <div class="order-meta-item">
                        <span class="meta-label">Order Reference</span>
                        <span class="meta-value order-id-highlight" data-order-number="<?= View::e($orderNumber) ?>">Order #<?= View::e($displayOrderNum) ?></span>
                    </div>
                    <div class="order-meta-item">
                        <span class="meta-label">Total Amount</span>
                        <span class="meta-value total-highlight">Total: ৳<?= number_format($totalAmount, 0) ?></span>
                    </div>
                    <div class="order-meta-item">
                        <span class="meta-label">Payment Method</span>
                        <span class="meta-value">
                            <?= $paymentMethod === 'cod' ? 'Cash on Delivery' : 'ZiniPay Escrow Gateway' ?>
                        </span>
                    </div>
                    <div class="order-meta-item">
                        <span class="meta-label">Payment Status</span>
                        <?php if ($paymentStatus === 'completed' || ($payment && $payment->isCompleted())): ?>
                            <span class="status-badge badge-success">Paid</span>
                        <?php elseif ($paymentMethod === 'cod'): ?>
                            <span class="status-badge badge-warning">Cash on Delivery</span>
                        <?php else: ?>
                            <span class="status-badge badge-info"><?= ucfirst($paymentStatus) ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ($payment && ($payment->invoice_id || $payment->transaction_id)): ?>
                    <div class="order-gateway-meta" style="margin-top: 16px; padding-top: 12px; border-top: 1px dashed rgba(255, 255, 255, 0.08); display: flex; flex-wrap: wrap; gap: 16px; font-size: 13px; color: var(--text-muted);">
                        <?php if (!empty($payment->invoice_id)): ?>
                            <span>Invoice ID: <strong style="font-family: monospace; color: #FFF;"><?= View::e($payment->invoice_id) ?></strong></span>
                        <?php endif; ?>
                        <?php if (!empty($payment->transaction_id)): ?>
                            <span>Transaction ID: <strong style="font-family: monospace; color: #60A5FA;"><?= View::e($payment->transaction_id) ?></strong></span>
                        <?php endif; ?>
                        <?php if (!empty($payment->verified_at)): ?>
                            <span>Verified: <span style="color: #34D399;"><?= date('d M Y, h:i A', strtotime($payment->verified_at)) ?></span></span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Delivery & Details Breakdown -->
            <div class="order-details-card">
                <div class="order-details-split">
                    
                    <!-- Left: Delivery Address -->
                    <div class="order-delivery-info">
                        <h3 class="card-mini-title">Delivery Destination</h3>
                        <p class="customer-name-bold"><?= View::e($order['customer_name']) ?></p>
                        <p class="delivery-address-text"><?= View::e($order['shipping_address']) ?></p>
                        <p class="delivery-location-text">
                            <?= !empty($order['shipping_area']) ? View::e($order['shipping_area']) . ', ' : '' ?>
                            <?= View::e($order['shipping_district']) ?>, Bangladesh
                        </p>
                        <p class="delivery-contact-text">
                            <span>📞 <?= View::e($order['customer_phone']) ?></span> &bull; 
                            <span>✉️ <?= View::e($order['customer_email']) ?></span>
                        </p>
                    </div>

                    <!-- Right: Line Items Snapshot -->
                    <div class="order-items-summary">
                        <h3 class="card-mini-title">Purchased Items (<?= count($items) ?>)</h3>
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

                        <!-- Mini Financial Summary -->
                        <div class="order-mini-financials">
                            <div class="mini-fin-row">
                                <span>Subtotal</span>
                                <span>৳<?= number_format($subtotal, 0) ?></span>
                            </div>
                            <?php if ($discountAmount > 0): ?>
                                <div class="mini-fin-row text-success">
                                    <span>Discount (<?= View::e($order['coupon_code'] ?? '') ?>)</span>
                                    <span>-৳<?= number_format($discountAmount, 0) ?></span>
                                </div>
                            <?php endif; ?>
                            <div class="mini-fin-row">
                                <span>Shipping</span>
                                <span><?= $shippingCost > 0 ? '৳' . number_format($shippingCost, 0) : 'Free' ?></span>
                            </div>
                            <div class="mini-fin-row grand-total-row">
                                <strong>Total</strong>
                                <strong>৳<?= number_format($totalAmount, 0) ?></strong>
                            </div>
                        </div>

                    </div>

                </div>
            </div>

            <!-- Primary Actions (PRD Section 62: [Track Order] [Continue Shopping]) -->
            <div class="order-success-actions">
                <a href="/account" class="btn btn-primary btn-lg btn-track-order" id="btn-track-order">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
                    </svg>
                    <span>Track Order</span>
                </a>

                <a href="/shop" class="btn btn-secondary btn-lg btn-continue-shopping" id="btn-continue-shopping">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="19" y1="12" x2="5" y2="12"/>
                        <polyline points="12 19 5 12 12 5"/>
                    </svg>
                    <span>Continue Shopping</span>
                </a>

                <button type="button" onclick="window.print()" class="btn btn-outline btn-lg btn-print-receipt" id="btn-print-receipt">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="6 9 6 2 18 2 18 9"/>
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                        <rect x="6" y="14" width="12" height="8"/>
                    </svg>
                    <span>Print Receipt</span>
                </button>

                <!-- WhatsApp Order Support (PRD Section 102 & Worklog Step 39) -->
                <a 
                    href="<?= View::e(whatsapp()->getOrderSupportUrl($displayOrderNum, $totalAmount)) ?>" 
                    target="_blank" 
                    rel="noopener noreferrer" 
                    class="btn btn-outline btn-lg btn-whatsapp-support" 
                    id="btn-whatsapp-order-support"
                    style="border-color: rgba(37, 211, 102, 0.4); color: #25D366; display: inline-flex; align-items: center; gap: 8px;"
                >
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
                    </svg>
                    <span>WhatsApp Help</span>
                </a>
            </div>

        </div>

    </div>
</div>

<!-- Google Analytics GA4: purchase Event (PRD Section 106 & Step 40) -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (window.TechAnalytics) {
        window.TechAnalytics.purchase({
            transaction_id: <?= json_encode($displayOrderNum) ?>,
            total: <?= (float) $totalAmount ?>,
            shipping: <?= (float) $shippingCost ?>,
            tax: 0.00,
            coupon: <?= json_encode($order['coupon_code'] ?? null) ?>,
            items: <?= json_encode(array_map(function($it) {
                return [
                    'id' => (string) ($it['product_id'] ?? $it['id'] ?? ''),
                    'name' => (string) ($it['product_name'] ?? $it['name'] ?? ''),
                    'price' => (float) ($it['price'] ?? 0),
                    'quantity' => (int) ($it['quantity'] ?? 1),
                    'variant' => (string) ($it['variant_info'] ?? '')
                ];
            }, $items), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>
        });
    }
});
</script>
