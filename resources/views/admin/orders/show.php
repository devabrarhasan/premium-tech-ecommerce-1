<?php
/**
 * Admin Order Details View (PRD Section 91 & Worklog Pages 19-20)
 * 
 * @var array $order
 * @var string $pageTitle
 */
use App\Core\View;
use App\Core\Session;

$oid = (int) $order['id'];
$orderNumber = $order['order_number'] ?? (string) $oid;
$orderStatus = strtolower((string) ($order['order_status'] ?? 'pending'));
$paymentStatus = strtolower((string) ($order['payment_status'] ?? 'pending'));
$paymentMethod = strtolower((string) ($order['payment_method'] ?? 'zinipay'));
$items = $order['items'] ?? [];
$history = $order['history'] ?? [];
$payment = $order['payment'] ?? null;
$customerProfile = $order['customer_profile'] ?? null;
$placedAt = !empty($order['placed_at']) ? date('d M Y, h:i A', strtotime($order['placed_at'])) : date('d M Y, h:i A', strtotime($order['created_at']));

$allStatuses = [
    'pending' => 'Pending',
    'confirmed' => 'Confirmed',
    'processing' => 'Processing',
    'packed' => 'Packed',
    'shipped' => 'Shipped',
    'delivered' => 'Delivered',
    'cancelled' => 'Cancelled',
    'failed' => 'Failed',
    'returned' => 'Returned',
    'refunded' => 'Refunded',
];
?>

<style>
.admin-order-details-page { max-width: 1400px; margin: 0 auto; padding-bottom: 40px; }
.admin-details-topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px; }
.breadcrumb-trail { display: flex; align-items: center; gap: 8px; font-size: 13px; color: var(--admin-muted); }
.breadcrumb-trail a { color: var(--admin-muted); text-decoration: none; }
.breadcrumb-trail a:hover { color: #FFF; }
.breadcrumb-trail .sep { color: rgba(255,255,255,0.2); }
.breadcrumb-trail .current { color: #FFF; font-weight: 600; }
.topbar-actions { display: flex; gap: 10px; align-items: center; }
.order-header-card { display: flex; justify-content: space-between; align-items: center; padding: 20px 24px; margin-bottom: 24px; flex-wrap: wrap; gap: 16px; background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; }
.order-title-line { display: flex; align-items: center; gap: 12px; margin-bottom: 6px; flex-wrap: wrap; }
.order-main-number { font-size: 22px; font-weight: 700; color: #FFF; }
.order-meta-subline { font-size: 13px; color: var(--admin-muted); display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.order-meta-subline strong { color: #FFF; }
.order-meta-subline .dot { color: rgba(255,255,255,0.2); }
.quick-status-form { display: flex; align-items: center; gap: 10px; }
.status-label { font-size: 12px; font-weight: 600; color: var(--admin-muted); }
.status-input-wrap { display: flex; gap: 8px; align-items: center; }
.admin-select { padding: 7px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 6px; color: #FFF; font-size: 13px; }
.admin-input { width: 100%; padding: 8px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 6px; color: #FFF; font-size: 13px; }
.admin-textarea { width: 100%; padding: 10px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 6px; color: #FFF; font-size: 13px; font-family: inherit; resize: vertical; }
.admin-btn { padding: 8px 16px; border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; border: none; transition: background 0.15s; }
.admin-btn-primary { background: var(--admin-accent); color: #FFF; }
.admin-btn-primary:hover { background: var(--admin-accent-hover); }
.admin-btn-secondary { background: #0E1117; border: 1px solid var(--admin-border); color: #FFF; }
.admin-btn-secondary:hover { background: rgba(255,255,255,0.05); }
.admin-btn-danger { background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.4); color: #F87171; justify-content: center; }
.admin-btn-danger:hover { background: rgba(239, 68, 68, 0.25); color: #FFF; }
.btn-sm { padding: 6px 12px; font-size: 12px; border-radius: 5px; }
.admin-card { background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; overflow: hidden; margin-bottom: 24px; }
.card-header-bar { padding: 16px 20px; border-bottom: 1px solid var(--admin-border); display: flex; justify-content: space-between; align-items: center; }
.card-section-title { font-size: 15px; font-weight: 700; color: #FFF; display: flex; align-items: center; gap: 8px; margin: 0; }
.admin-details-grid { display: grid; grid-template-columns: 1fr 380px; gap: 24px; }
.line-items-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.line-items-table th { background: #0E1117; padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; text-transform: uppercase; color: var(--admin-muted); border-bottom: 1px solid var(--admin-border); }
.line-items-table td { padding: 14px 16px; border-bottom: 1px solid var(--admin-border); vertical-align: middle; }
.line-item-prod { display: flex; align-items: center; gap: 12px; }
.line-item-thumb { width: 44px; height: 44px; border-radius: 8px; object-fit: cover; border: 1px solid var(--admin-border); flex-shrink: 0; }
.line-item-thumb-placeholder { width: 44px; height: 44px; border-radius: 8px; background: #0E1117; border: 1px solid var(--admin-border); display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0; }
.line-item-name { font-weight: 600; color: #FFF; display: block; margin-bottom: 2px; }
.line-item-variant { font-size: 11px; color: var(--admin-muted); display: block; }
.sku-code { font-family: monospace; font-size: 11px; background: #0E1117; border: 1px solid var(--admin-border); padding: 2px 6px; border-radius: 4px; color: #C9D1D9; }
.financial-summary-wrap { padding: 20px; background: rgba(0,0,0,0.2); display: flex; flex-direction: column; gap: 10px; align-items: flex-end; }
.summary-line { display: flex; justify-content: space-between; width: 300px; font-size: 13px; color: var(--admin-muted); }
.summary-line span:last-child { color: #FFF; font-weight: 500; }
.discount-line span:last-child { color: #34D399; }
.coupon-tag { font-size: 10px; background: rgba(37, 99, 235, 0.2); color: #60A5FA; padding: 1px 5px; border-radius: 3px; font-family: monospace; font-weight: 600; }
.grand-total-line { border-top: 1px solid var(--admin-border); padding-top: 12px; margin-top: 4px; font-size: 15px; color: #FFF; }
.grand-total-val { color: var(--admin-success); font-size: 18px; font-weight: 700; }
.timeline-container { padding: 20px; }
.admin-timeline { list-style: none; padding: 0; margin: 0; position: relative; }
.timeline-step { display: flex; gap: 14px; position: relative; padding-bottom: 22px; }
.timeline-step:last-child { padding-bottom: 0; }
.timeline-step:not(:last-child)::before { content: ''; position: absolute; left: 7px; top: 16px; bottom: 0; width: 2px; background: var(--admin-border); }
.timeline-marker { width: 16px; height: 16px; border-radius: 50%; flex-shrink: 0; z-index: 1; border: 2px solid var(--admin-surface); margin-top: 2px; }
.timeline-content { flex: 1; min-width: 0; }
.timeline-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px; }
.timeline-status-badge { font-size: 11px; font-weight: 600; padding: 2px 7px; border-radius: 9999px; }
.timeline-time { font-size: 11px; color: var(--admin-muted); }
.timeline-notes { font-size: 12px; color: var(--admin-text); line-height: 1.4; margin: 4px 0 0; }
.internal-notes-card { padding: 0; }
.internal-notes-card form { padding: 20px; }
.confidential-badge { font-size: 10px; background: rgba(239, 68, 68, 0.15); color: #F87171; border: 1px solid rgba(239, 68, 68, 0.3); padding: 2px 6px; border-radius: 4px; font-weight: 600; text-transform: uppercase; margin-top: 2px; display: inline-block; }
.alert-box-info { background: rgba(37, 99, 235, 0.1); border: 1px solid rgba(37, 99, 235, 0.25); color: #93C5FD; padding: 10px 14px; border-radius: 6px; display: flex; align-items: center; gap: 8px; }
.form-actions-right { display: flex; justify-content: flex-end; margin-top: 10px; }
.customer-info-list { padding: 16px 20px; display: flex; flex-direction: column; gap: 12px; }
.info-row { display: flex; justify-content: space-between; font-size: 13px; gap: 12px; }
.info-label { color: var(--admin-muted); flex-shrink: 0; }
.info-value { color: #FFF; text-align: right; word-break: break-word; }
.info-link { color: #60A5FA; text-decoration: none; }
.info-link:hover { text-decoration: underline; }
.customer-type-pill { font-size: 10px; font-weight: 600; padding: 2px 7px; border-radius: 9999px; text-transform: uppercase; }
.pill-registered { background: rgba(16, 185, 129, 0.15); color: #34D399; }
.pill-guest { background: rgba(255,255,255,0.1); color: var(--admin-muted); }
.notes-row { flex-direction: column; gap: 6px; }
.customer-notes-bubble { background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; padding: 10px 12px; font-size: 12px; color: #FFF; margin: 0; line-height: 1.4; }
.order-status-badge { font-size: 11px; font-weight: 600; padding: 3px 8px; border-radius: 9999px; text-transform: capitalize; display: inline-block; }
.order-status-badge.status-pending { background: rgba(245, 158, 11, 0.15); color: #FBBF24; border: 1px solid rgba(245, 158, 11, 0.3); }
.order-status-badge.status-confirmed { background: rgba(37, 99, 235, 0.15); color: #60A5FA; border: 1px solid rgba(37, 99, 235, 0.3); }
.order-status-badge.status-processing { background: rgba(139, 92, 246, 0.15); color: #A78BFA; border: 1px solid rgba(139, 92, 246, 0.3); }
.order-status-badge.status-packed { background: rgba(14, 165, 233, 0.15); color: #38BDF8; border: 1px solid rgba(14, 165, 233, 0.3); }
.order-status-badge.status-shipped { background: rgba(168, 85, 247, 0.15); color: #C084FC; border: 1px solid rgba(168, 85, 247, 0.3); }
.order-status-badge.status-delivered { background: rgba(16, 185, 129, 0.15); color: #34D399; border: 1px solid rgba(16, 185, 129, 0.3); }
.order-status-badge.status-cancelled, .order-status-badge.status-failed { background: rgba(239, 68, 68, 0.15); color: #F87171; border: 1px solid rgba(239, 68, 68, 0.3); }
.order-status-badge.status-returned, .order-status-badge.status-refunded { background: rgba(244, 63, 94, 0.15); color: #FB7185; border: 1px solid rgba(244, 63, 94, 0.3); }
.payment-status-pill { font-size: 11px; font-weight: 600; padding: 3px 8px; border-radius: 9999px; text-transform: capitalize; display: inline-block; }
.status-completed { background: rgba(16, 185, 129, 0.15); color: #34D399; }
.status-pending { background: rgba(245, 158, 11, 0.15); color: #FBBF24; }
.status-failed, .status-cancelled { background: rgba(239, 68, 68, 0.15); color: #F87171; }
.status-refunded { background: rgba(244, 63, 94, 0.15); color: #FB7185; }
.method-pill { font-size: 10px; font-weight: 600; padding: 2px 6px; border-radius: 4px; text-transform: uppercase; display: inline-block; }
.method-zinipay { background: rgba(37, 99, 235, 0.15); color: #60A5FA; }
.method-cod { background: rgba(245, 158, 11, 0.15); color: #FBBF24; }
.status-bg-pending { background: #F59E0B; }
.status-bg-confirmed { background: #2563EB; }
.status-bg-processing { background: #8B5CF6; }
.status-bg-packed { background: #0EA5E9; }
.status-bg-shipped { background: #A855F7; }
.status-bg-delivered { background: #10B981; }
.status-bg-cancelled, .status-bg-failed { background: #EF4444; }
.status-bg-returned, .status-bg-refunded { background: #F43F5E; }
.danger-action-card { border-color: rgba(239, 68, 68, 0.3); padding: 20px; }
.danger-action-card .card-header-bar { padding: 0 0 12px; margin-bottom: 8px; }
@media (max-width: 1024px) {
    .admin-details-grid { grid-template-columns: 1fr; }
}
</style>

<div class="admin-order-details-page">

    <!-- Top Navigation & Breadcrumb -->
    <div class="admin-details-topbar">
        <div class="breadcrumb-trail">
            <a href="/admin/dashboard">Dashboard</a>
            <span class="sep">/</span>
            <a href="/admin/orders">Orders</a>
            <span class="sep">/</span>
            <span class="current">#<?= View::e($orderNumber) ?></span>
        </div>
        <div class="topbar-actions">
            <a href="/admin/orders" class="admin-btn admin-btn-secondary btn-sm">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
                <span>Back to Orders</span>
            </a>
            <button type="button" onclick="window.print()" class="admin-btn admin-btn-secondary btn-sm">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                <span>Print Invoice</span>
            </button>
        </div>
    </div>

    <!-- Flash Messages -->
    <?php if ($flashSuccess = Session::getFlash('success')): ?>
        <div class="admin-alert admin-alert-success" role="alert">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            <span><?= View::e($flashSuccess) ?></span>
        </div>
    <?php endif; ?>

    <?php if ($flashError = Session::getFlash('error')): ?>
        <div class="admin-alert admin-alert-danger" role="alert">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <span><?= View::e($flashError) ?></span>
        </div>
    <?php endif; ?>

    <!-- Header Section (PRD Section 91) -->
    <div class="admin-card order-header-card">
        <div class="order-header-left">
            <div class="order-title-line">
                <h1 class="order-main-number">Order #<?= View::e($orderNumber) ?></h1>
                <span class="order-status-badge status-<?= $orderStatus ?>">
                    <?= ucfirst($orderStatus) ?>
                </span>
                <span class="payment-status-pill status-<?= $paymentStatus ?>">
                    <?= ucfirst($paymentStatus) ?> Payment
                </span>
            </div>
            <div class="order-meta-subline">
                <span>Placed on <strong><?= $placedAt ?></strong></span>
                <span class="dot">•</span>
                <span>Payment via <strong><?= $paymentMethod === 'zinipay' ? 'ZiniPay Escrow' : 'Cash on Delivery' ?></strong></span>
            </div>
        </div>

        <!-- Status Management Action (PRD Section 91) -->
        <div class="order-header-right">
            <form action="/admin/orders/<?= $oid ?>/status" method="POST" class="quick-status-form">
                <?= csrf_field() ?>
                <label for="statusSelect" class="status-label">Update Status:</label>
                <div class="status-input-wrap">
                    <select id="statusSelect" name="order_status" class="admin-select">
                        <?php foreach ($allStatuses as $key => $label): ?>
                            <option value="<?= $key ?>" <?= $orderStatus === $key ? 'selected' : '' ?>>
                                <?= $label ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="admin-btn admin-btn-primary btn-sm">Update</button>
                </div>
            </form>
        </div>
    </div>

    <!-- 2-Column Grid Layout -->
    <div class="admin-details-grid">

        <!-- Main Column (Products, Financials, Timeline, Internal Notes) -->
        <div class="details-main-column">

            <!-- 1. Order Items (PRD Section 91) -->
            <div class="admin-card">
                <div class="card-header-bar">
                    <h2 class="card-section-title">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                        Hardware Line Items (<?= count($items) ?>)
                    </h2>
                </div>
                <div class="table-responsive">
                    <table class="admin-table line-items-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>SKU</th>
                                <th class="text-right">Unit Price</th>
                                <th class="text-center">Qty</th>
                                <th class="text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item): ?>
                                <tr>
                                    <td>
                                        <div class="line-item-prod">
                                            <?php if (!empty($item['thumbnail'])): ?>
                                                <img src="<?= View::e($item['thumbnail']) ?>" alt="<?= View::e($item['product_name']) ?>" class="line-item-thumb">
                                            <?php else: ?>
                                                <div class="line-item-thumb-placeholder">📦</div>
                                            <?php endif; ?>
                                            <div class="line-item-info">
                                                <span class="line-item-name"><?= View::e($item['product_name']) ?></span>
                                                <?php if (!empty($item['variant_info'])): ?>
                                                    <span class="line-item-variant"><?= View::e($item['variant_info']) ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td><code class="sku-code"><?= View::e($item['sku'] ?? 'N/A') ?></code></td>
                                    <td class="text-right">৳<?= number_format((float) $item['price'], 2) ?></td>
                                    <td class="text-center"><strong><?= (int) $item['quantity'] ?></strong></td>
                                    <td class="text-right font-semibold">৳<?= number_format((float) $item['subtotal'], 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Financial Summary -->
                <div class="financial-summary-wrap">
                    <div class="summary-line">
                        <span>Items Subtotal:</span>
                        <span>৳<?= number_format((float) ($order['subtotal'] ?? 0), 2) ?></span>
                    </div>
                    <?php if ((float) ($order['discount_amount'] ?? 0) > 0): ?>
                        <div class="summary-line discount-line">
                            <span>
                                Coupon Discount
                                <?php if (!empty($order['coupon_code'])): ?>
                                    <span class="coupon-tag"><?= View::e($order['coupon_code']) ?></span>
                                <?php endif; ?>:
                            </span>
                            <span>-৳<?= number_format((float) $order['discount_amount'], 2) ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="summary-line">
                        <span>Delivery Fee:</span>
                        <span>৳<?= number_format((float) ($order['shipping_cost'] ?? 0), 2) ?></span>
                    </div>
                    <?php if ((float) ($order['tax_amount'] ?? 0) > 0): ?>
                        <div class="summary-line">
                            <span>Tax (Included):</span>
                            <span>৳<?= number_format((float) $order['tax_amount'], 2) ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="summary-line grand-total-line">
                        <strong>Total Amount:</strong>
                        <strong class="grand-total-val">৳<?= number_format((float) ($order['total_amount'] ?? 0), 2) ?></strong>
                    </div>
                </div>
            </div>

            <!-- 2. Order Status Audit Timeline (PRD Section 91) -->
            <div class="admin-card">
                <div class="card-header-bar">
                    <h2 class="card-section-title">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        Fulfillment Audit Timeline
                    </h2>
                </div>
                <div class="timeline-container">
                    <?php if (empty($history)): ?>
                        <p class="text-muted" style="padding: 10px 0;">No status change records found.</p>
                    <?php else: ?>
                        <ul class="admin-timeline">
                            <?php foreach ($history as $h): ?>
                                <?php
                                $hStatus = strtolower((string) ($h['status'] ?? 'pending'));
                                $hTime = !empty($h['created_at']) ? date('d M Y, h:i A', strtotime($h['created_at'])) : 'Recently';
                                ?>
                                <li class="timeline-step">
                                    <div class="timeline-marker status-bg-<?= $hStatus ?>"></div>
                                    <div class="timeline-content">
                                        <div class="timeline-top">
                                            <span class="timeline-status-badge status-<?= $hStatus ?>"><?= ucfirst($hStatus) ?></span>
                                            <span class="timeline-time"><?= $hTime ?></span>
                                        </div>
                                        <?php if (!empty($h['notes'])): ?>
                                            <p class="timeline-notes"><?= View::e($h['notes']) ?></p>
                                        <?php endif; ?>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>

            <!-- 3. Internal Notes (PRD Section 91) -->
            <div class="admin-card internal-notes-card">
                <div class="card-header-bar">
                    <div>
                        <h2 class="card-section-title">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                            Internal Staff Notes
                        </h2>
                        <span class="confidential-badge">Confidential (Admin Only)</span>
                    </div>
                </div>
                <div class="alert-box-info" style="margin-bottom: 15px; font-size: 12px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                    <span>PRD Policy: Internal notes are strictly isolated and never visible to the customer.</span>
                </div>
                <form action="/admin/orders/<?= $oid ?>/notes" method="POST">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <textarea name="internal_notes" rows="4" class="admin-textarea" placeholder="Record courier tracking references, inspection observations, customer verification notes..."><?= View::e($order['internal_notes'] ?? '') ?></textarea>
                    </div>
                    <div class="form-actions-right">
                        <button type="submit" class="admin-btn admin-btn-primary btn-sm">Save Internal Notes</button>
                    </div>
                </form>
            </div>

        </div>

        <!-- Sidebar Column (Customer Info, Delivery, Payment, Actions) -->
        <div class="details-sidebar-column">

            <!-- Customer Card -->
            <div class="admin-card">
                <div class="card-header-bar">
                    <h2 class="card-section-title">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        Customer Information
                    </h2>
                </div>
                <div class="customer-info-list">
                    <div class="info-row">
                        <span class="info-label">Full Name:</span>
                        <strong class="info-value"><?= View::e($order['customer_name']) ?></strong>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Phone:</span>
                        <span class="info-value">
                            <a href="tel:<?= View::e($order['customer_phone']) ?>" class="info-link"><?= View::e($order['customer_phone']) ?></a>
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Email:</span>
                        <span class="info-value">
                            <a href="mailto:<?= View::e($order['customer_email']) ?>" class="info-link"><?= View::e($order['customer_email']) ?></a>
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Account Type:</span>
                        <span class="info-value">
                            <?php if (!empty($order['user_id'])): ?>
                                <span class="customer-type-pill pill-registered">Registered Customer</span>
                            <?php else: ?>
                                <span class="customer-type-pill pill-guest">Guest Checkout</span>
                            <?php endif; ?>
                        </span>
                    </div>
                    <?php if ($customerProfile): ?>
                        <div class="info-row">
                            <span class="info-label">Total Orders:</span>
                            <span class="info-value"><?= (int) ($customerProfile['total_orders_count'] ?? 1) ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Lifetime Spend:</span>
                            <span class="info-value font-semibold">৳<?= number_format((float) ($customerProfile['total_spent'] ?? 0), 2) ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Delivery & Shipping Card -->
            <div class="admin-card">
                <div class="card-header-bar">
                    <h2 class="card-section-title">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                        Shipping &amp; Delivery
                    </h2>
                </div>
                <div class="customer-info-list">
                    <div class="info-row">
                        <span class="info-label">Street Address:</span>
                        <span class="info-value"><?= nl2br(View::e($order['shipping_address'])) ?></span>
                    </div>
                    <?php if (!empty($order['shipping_area'])): ?>
                        <div class="info-row">
                            <span class="info-label">Area / Thana:</span>
                            <span class="info-value"><?= View::e($order['shipping_area']) ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="info-row">
                        <span class="info-label">District:</span>
                        <span class="info-value"><?= View::e($order['shipping_district']) ?></span>
                    </div>
                    <?php if (!empty($order['shipping_division'])): ?>
                        <div class="info-row">
                            <span class="info-label">Division:</span>
                            <span class="info-value"><?= View::e($order['shipping_division']) ?></span>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($order['customer_notes'])): ?>
                        <div class="info-row notes-row">
                            <span class="info-label">Customer Instructions:</span>
                            <p class="customer-notes-bubble"><?= nl2br(View::e($order['customer_notes'])) ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Payment Information Card -->
            <div class="admin-card">
                <div class="card-header-bar">
                    <h2 class="card-section-title">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                        Payment Details
                    </h2>
                </div>
                <div class="customer-info-list">
                    <div class="info-row">
                        <span class="info-label">Method:</span>
                        <span class="info-value">
                            <span class="method-pill method-<?= $paymentMethod ?>">
                                <?= $paymentMethod === 'zinipay' ? 'ZiniPay Escrow' : 'Cash on Delivery' ?>
                            </span>
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Status:</span>
                        <span class="info-value">
                            <span class="payment-status-pill status-<?= $paymentStatus ?>">
                                <?= ucfirst($paymentStatus) ?>
                            </span>
                        </span>
                    </div>
                    <?php if ($payment && !empty($payment['transaction_id'])): ?>
                        <div class="info-row">
                            <span class="info-label">Transaction ID:</span>
                            <code class="sku-code"><?= View::e($payment['transaction_id']) ?></code>
                        </div>
                    <?php endif; ?>
                    <?php if ($payment && !empty($payment['invoice_id'])): ?>
                        <div class="info-row">
                            <span class="info-label">Invoice ID:</span>
                            <code class="sku-code"><?= View::e($payment['invoice_id']) ?></code>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Update Payment Status Form -->
                <form action="/admin/orders/<?= $oid ?>/payment" method="POST" style="margin-top: 15px; padding-top: 15px; border-top: 1px solid var(--admin-border);">
                    <?= csrf_field() ?>
                    <label for="paymentStatusSelect" style="font-size: 11px; color: var(--admin-muted); display: block; margin-bottom: 6px; text-transform: uppercase;">
                        Update Payment Status
                    </label>
                    <div class="status-input-wrap">
                        <select id="paymentStatusSelect" name="payment_status" class="admin-select">
                            <option value="pending" <?= $paymentStatus === 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="processing" <?= $paymentStatus === 'processing' ? 'selected' : '' ?>>Processing</option>
                            <option value="completed" <?= $paymentStatus === 'completed' ? 'selected' : '' ?>>Completed</option>
                            <option value="failed" <?= $paymentStatus === 'failed' ? 'selected' : '' ?>>Failed</option>
                            <option value="cancelled" <?= $paymentStatus === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                            <option value="refunded" <?= $paymentStatus === 'refunded' ? 'selected' : '' ?>>Refunded</option>
                        </select>
                        <button type="submit" class="admin-btn admin-btn-secondary btn-sm">Set</button>
                    </div>
                </form>
            </div>

            <!-- Order Cancellation Card (If not cancelled) -->
            <?php if ($orderStatus !== 'cancelled'): ?>
                <div class="admin-card danger-action-card">
                    <div class="card-header-bar">
                        <h2 class="card-section-title" style="color: var(--admin-danger);">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                            Cancel Order
                        </h2>
                    </div>
                    <p style="font-size: 12px; color: var(--admin-muted); margin-bottom: 12px;">
                        Cancelling will automatically restore product inventory stocks and notify the customer.
                    </p>
                    <form action="/admin/orders/<?= $oid ?>/cancel" method="POST" onsubmit="return confirm('Are you sure you want to cancel this order? Stock will be restored.');">
                        <?= csrf_field() ?>
                        <div class="form-group" style="margin-bottom: 10px;">
                            <input type="text" name="cancel_reason" class="admin-input" placeholder="Cancellation reason..." required>
                        </div>
                        <button type="submit" class="admin-btn admin-btn-danger btn-sm" style="width: 100%;">
                            Cancel Order &amp; Restock
                        </button>
                    </form>
                </div>
            <?php endif; ?>

        </div>

    </div>

</div>
