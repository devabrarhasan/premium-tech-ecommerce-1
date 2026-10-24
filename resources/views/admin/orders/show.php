<?php
/**
 * Admin Order Details View
 * Minimal, Clean & Premium Nexora Admin Interface.
 *
 * @var array $order
 * @var string $pageTitle
 */
use App\Core\View;
use App\Core\Session;

$oid           = (int) $order['id'];
$orderNumber   = $order['order_number'] ?? (string) $oid;
$orderStatus   = strtolower((string) ($order['order_status'] ?? 'pending'));
$paymentStatus = strtolower((string) ($order['payment_status'] ?? 'pending'));
$paymentMethod = strtolower((string) ($order['payment_method'] ?? 'zinipay'));
$items         = $order['items'] ?? [];
$history       = $order['history'] ?? [];
$payment       = $order['payment'] ?? null;
$customerProfile = $order['customer_profile'] ?? null;
$placedAt      = !empty($order['placed_at'])
    ? date('d M Y, h:i A', strtotime($order['placed_at']))
    : date('d M Y, h:i A', strtotime($order['created_at']));

$allStatuses = [
    'pending'    => 'Pending',
    'confirmed'  => 'Confirmed',
    'processing' => 'Processing',
    'packed'     => 'Packed',
    'shipped'    => 'Shipped',
    'delivered'  => 'Delivered',
    'cancelled'  => 'Cancelled',
    'failed'     => 'Failed',
    'returned'   => 'Returned',
    'refunded'   => 'Refunded',
];

// Badge CSS class helper
$statusBadgeMap = [
    'pending'    => 'badge-pending',
    'confirmed'  => 'badge-confirmed',
    'processing' => 'badge-processing',
    'packed'     => 'badge-packed',
    'shipped'    => 'badge-shipped',
    'delivered'  => 'badge-delivered',
    'cancelled'  => 'badge-danger',
    'failed'     => 'badge-danger',
    'returned'   => 'badge-refund',
    'refunded'   => 'badge-refund',
];
$orderBadgeCls = $statusBadgeMap[$orderStatus] ?? 'badge-neutral';

// Timeline marker color
$timelineColorMap = [
    'pending'    => '#D97706',
    'confirmed'  => '#2563EB',
    'processing' => '#9333EA',
    'packed'     => '#0284C7',
    'shipped'    => '#7E22CE',
    'delivered'  => '#059669',
    'cancelled'  => '#DC2626',
    'failed'     => '#DC2626',
    'returned'   => '#BE123C',
    'refunded'   => '#BE123C',
];

// Payment status badge
$payBadgeMap = [
    'completed'  => 'pay-completed',
    'pending'    => 'pay-pending',
    'failed'     => 'pay-failed',
    'cancelled'  => 'pay-failed',
    'refunded'   => 'pay-refunded',
];
$payBadgeCls = $payBadgeMap[$paymentStatus] ?? 'pay-neutral';
?>

<div class="order-details-page">

    <!-- Top Navigation Bar -->
    <div class="details-topbar">
        <div class="breadcrumb">
            <a href="<?= url('/admin/dashboard') ?>" class="bc-link">Dashboard</a>
            <span class="bc-sep">/</span>
            <a href="<?= url('/admin/orders') ?>" class="bc-link">Orders</a>
            <span class="bc-sep">/</span>
            <span class="bc-current">#<?= View::e($orderNumber) ?></span>
        </div>
        <div class="topbar-actions" style="display: flex; align-items: center; gap: 10px;">
            <div id="top-dirty-status-badge" style="display: none; align-items: center; gap: 6px; padding: 4px 10px; background: #FFFBEB; border: 1px solid #FCD34D; border-radius: 9999px; font-size: 11.5px; font-weight: 600; color: #B45309;">
                <span style="display: inline-block; width: 7px; height: 7px; border-radius: 50%; background: #F59E0B; animation: pulse 1.5s infinite;"></span>
                <span>Unsaved Changes</span>
            </div>
            <a href="<?= url('/admin/orders') ?>" class="btn-back-orders" id="btn-back-orders-nav">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                Back to Orders
            </a>
            <button type="button" onclick="window.print()" class="btn-print-order" data-tooltip="Print Invoice">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                Print Invoice
            </button>
        </div>
    </div>

    <!-- Flash Messages -->
    <?php if ($flashSuccess = Session::getFlash('success')): ?>
        <div class="od-alert alert-success">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            <span><?= View::e($flashSuccess) ?></span>
        </div>
    <?php endif; ?>
    <?php if ($flashError = Session::getFlash('error')): ?>
        <div class="od-alert alert-danger">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <span><?= View::e($flashError) ?></span>
        </div>
    <?php endif; ?>

    <!-- Order Summary Banner -->
    <div class="order-banner">
        <div class="order-banner-left">
            <div class="order-banner-title-row">
                <h1 class="order-banner-number">Order #<?= View::e($orderNumber) ?></h1>
                <span class="order-status-badge <?= $orderBadgeCls ?>"><?= ucfirst($orderStatus) ?></span>
                <span class="pay-status-pill <?= $payBadgeCls ?>"><?= ucfirst($paymentStatus) ?> Payment</span>
            </div>
            <div class="order-banner-meta">
                <span>Placed on <strong><?= $placedAt ?></strong></span>
                <span class="meta-dot">·</span>
                <span>Payment via <strong><?= $paymentMethod === 'zinipay' ? 'ZiniPay Escrow' : 'Cash on Delivery' ?></strong></span>
                <span class="meta-dot">·</span>
                <span><?= count($items) ?> item<?= count($items) !== 1 ? 's' : '' ?></span>
            </div>
        </div>
        <!-- Status Update Form -->
        <form action="<?= url('/admin/orders/' . $oid . '/status') ?>" method="POST" class="status-update-form">
            <?= csrf_field() ?>
            <label class="status-update-label">Update Status</label>
            <div class="status-update-row">
                <select name="order_status" class="status-select" id="statusSelect">
                    <?php foreach ($allStatuses as $key => $label): ?>
                        <option value="<?= $key ?>" <?= $orderStatus === $key ? 'selected' : '' ?>>
                            <?= $label ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn-update-status">Update</button>
            </div>
        </form>
    </div>

    <!-- 2-Column Layout -->
    <div class="od-grid">

        <!-- Left / Main Column -->
        <div class="od-main">

            <!-- 1. Line Items Card -->
            <div class="od-card">
                <div class="od-card-header">
                    <div class="od-card-title-row">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                        <h2 class="od-card-title">Hardware Line Items (<?= count($items) ?>)</h2>
                    </div>
                </div>
                <div class="od-table-wrap">
                    <table class="od-table">
                        <thead>
                            <tr>
                                <th style="padding-left: 20px;">Product</th>
                                <th>SKU</th>
                                <th style="text-align: right;">Unit Price</th>
                                <th style="text-align: center;">Qty</th>
                                <th style="text-align: right; padding-right: 20px;">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item): ?>
                                <tr>
                                    <td style="padding-left: 20px;">
                                        <div class="li-product-col">
                                            <?php if (!empty($item['thumbnail'])): ?>
                                                <img src="<?= View::e($item['thumbnail']) ?>" alt="<?= View::e($item['product_name']) ?>" class="li-thumb" onerror="this.src='/assets/images/placeholder.svg';">
                                            <?php else: ?>
                                                <div class="li-thumb-placeholder">
                                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/></svg>
                                                </div>
                                            <?php endif; ?>
                                            <div class="li-product-info">
                                                <span class="li-product-name"><?= View::e($item['product_name']) ?></span>
                                                <?php if (!empty($item['variant_info'])): ?>
                                                    <span class="li-variant"><?= View::e($item['variant_info']) ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td><code class="od-code"><?= View::e($item['sku'] ?? 'N/A') ?></code></td>
                                    <td style="text-align: right; color: #475569; font-size: 13px;">৳<?= number_format((float) $item['price'], 2) ?></td>
                                    <td style="text-align: center;"><strong class="li-qty"><?= (int) $item['quantity'] ?></strong></td>
                                    <td style="text-align: right; padding-right: 20px; font-weight: 700; color: #0F172A;">৳<?= number_format((float) $item['subtotal'], 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Financial Summary -->
                <div class="od-financial-summary">
                    <div class="summary-row">
                        <span class="summary-label">Items Subtotal</span>
                        <span class="summary-val">৳<?= number_format((float) ($order['subtotal'] ?? 0), 2) ?></span>
                    </div>
                    <?php if ((float) ($order['discount_amount'] ?? 0) > 0): ?>
                        <div class="summary-row">
                            <span class="summary-label">
                                Coupon Discount
                                <?php if (!empty($order['coupon_code'])): ?>
                                    <span class="coupon-code-tag"><?= View::e($order['coupon_code']) ?></span>
                                <?php endif; ?>
                            </span>
                            <span class="summary-val discount-val">−৳<?= number_format((float) $order['discount_amount'], 2) ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="summary-row">
                        <span class="summary-label">Delivery Fee</span>
                        <span class="summary-val">৳<?= number_format((float) ($order['shipping_cost'] ?? 0), 2) ?></span>
                    </div>
                    <?php if ((float) ($order['tax_amount'] ?? 0) > 0): ?>
                        <div class="summary-row">
                            <span class="summary-label">Tax (Included)</span>
                            <span class="summary-val">৳<?= number_format((float) $order['tax_amount'], 2) ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="summary-row summary-grand-total">
                        <span>Grand Total</span>
                        <span class="grand-total-amount">৳<?= number_format((float) ($order['total_amount'] ?? 0), 2) ?></span>
                    </div>
                </div>
            </div>

            <!-- 2. Audit Timeline -->
            <div class="od-card">
                <div class="od-card-header">
                    <div class="od-card-title-row">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        <h2 class="od-card-title">Fulfillment Audit Timeline</h2>
                    </div>
                </div>
                <div class="od-timeline-wrap">
                    <?php if (empty($history)): ?>
                        <p class="od-empty-text">No status change records yet.</p>
                    <?php else: ?>
                        <ul class="od-timeline">
                            <?php foreach ($history as $h): ?>
                                <?php
                                $hStatus = strtolower((string) ($h['status'] ?? 'pending'));
                                $hColor  = $timelineColorMap[$hStatus] ?? '#64748B';
                                $hTime   = !empty($h['created_at']) ? date('d M Y, h:i A', strtotime($h['created_at'])) : 'Recently';
                                $hBadge  = $statusBadgeMap[$hStatus] ?? 'badge-neutral';
                                ?>
                                <li class="tl-step">
                                    <div class="tl-marker" style="background: <?= $hColor ?>;"></div>
                                    <div class="tl-body">
                                        <div class="tl-top">
                                            <span class="order-status-badge <?= $hBadge ?>"><?= ucfirst($hStatus) ?></span>
                                            <span class="tl-time"><?= $hTime ?></span>
                                        </div>
                                        <?php if (!empty($h['notes'])): ?>
                                            <p class="tl-notes"><?= View::e($h['notes']) ?></p>
                                        <?php endif; ?>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>

            <!-- 3. Internal Notes -->
            <div class="od-card">
                <div class="od-card-header">
                    <div class="od-card-title-row" style="display: flex; align-items: center; justify-content: space-between; width: 100%;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                            <h2 class="od-card-title">Internal Staff Notes</h2>
                            <span class="confidential-tag">Confidential</span>
                        </div>
                        <div id="notes-dirty-status-badge" style="display: none; align-items: center; gap: 5px; padding: 2px 8px; background: #FFFBEB; border: 1px solid #FCD34D; border-radius: 9999px; font-size: 11px; font-weight: 600; color: #B45309;">
                            <span style="display: inline-block; width: 6px; height: 6px; border-radius: 50%; background: #F59E0B;"></span>
                            <span>Unsaved Notes</span>
                        </div>
                    </div>
                </div>
                <div class="od-card-body">
                    <div class="notes-info-box">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                        <span>Internal notes are never visible to the customer. Admin-only.</span>
                    </div>
                    <form id="order-notes-form" action="<?= url('/admin/orders/' . $oid . '/notes') ?>" method="POST">
                        <?= csrf_field() ?>
                        <textarea
                            id="order_internal_notes"
                            name="internal_notes"
                            rows="4"
                            class="od-textarea"
                            placeholder="Record courier tracking references, inspection observations, customer verification notes..."
                        ><?= View::e($order['internal_notes'] ?? '') ?></textarea>
                        <div class="form-actions-right">
                            <button type="submit" class="btn-save-notes">Save Notes</button>
                        </div>
                    </form>
                </div>
            </div>

        </div><!-- /od-main -->

        <!-- Right / Sidebar Column -->
        <div class="od-sidebar">

            <!-- Customer Info -->
            <div class="od-card">
                <div class="od-card-header">
                    <div class="od-card-title-row">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <h2 class="od-card-title">Customer Information</h2>
                    </div>
                </div>
                <div class="od-info-list">
                    <div class="od-info-row">
                        <span class="od-info-label">Name</span>
                        <strong class="od-info-val"><?= View::e($order['customer_name']) ?></strong>
                    </div>
                    <div class="od-info-row">
                        <span class="od-info-label">Phone</span>
                        <a href="tel:<?= View::e($order['customer_phone']) ?>" class="od-info-link"><?= View::e($order['customer_phone']) ?></a>
                    </div>
                    <div class="od-info-row">
                        <span class="od-info-label">Email</span>
                        <a href="mailto:<?= View::e($order['customer_email']) ?>" class="od-info-link od-email"><?= View::e($order['customer_email']) ?></a>
                    </div>
                    <div class="od-info-row">
                        <span class="od-info-label">Type</span>
                        <span class="od-info-val">
                            <?php if (!empty($order['user_id'])): ?>
                                <span class="customer-type-pill pill-registered">Registered</span>
                            <?php else: ?>
                                <span class="customer-type-pill pill-guest">Guest</span>
                            <?php endif; ?>
                        </span>
                    </div>
                    <?php if ($customerProfile): ?>
                        <div class="od-info-row">
                            <span class="od-info-label">Total Orders</span>
                            <span class="od-info-val"><?= (int) ($customerProfile['total_orders_count'] ?? 1) ?></span>
                        </div>
                        <div class="od-info-row">
                            <span class="od-info-label">Lifetime Spend</span>
                            <strong class="od-info-val">৳<?= number_format((float) ($customerProfile['total_spent'] ?? 0), 2) ?></strong>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Shipping & Delivery -->
            <div class="od-card">
                <div class="od-card-header">
                    <div class="od-card-title-row">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                        <h2 class="od-card-title">Shipping</h2>
                    </div>
                </div>
                <div class="od-info-list">
                    <div class="od-info-row">
                        <span class="od-info-label">Address</span>
                        <span class="od-info-val"><?= nl2br(View::e($order['shipping_address'])) ?></span>
                    </div>
                    <?php if (!empty($order['shipping_area'])): ?>
                        <div class="od-info-row">
                            <span class="od-info-label">Area</span>
                            <span class="od-info-val"><?= View::e($order['shipping_area']) ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="od-info-row">
                        <span class="od-info-label">District</span>
                        <span class="od-info-val"><?= View::e($order['shipping_district']) ?></span>
                    </div>
                    <?php if (!empty($order['shipping_division'])): ?>
                        <div class="od-info-row">
                            <span class="od-info-label">Division</span>
                            <span class="od-info-val"><?= View::e($order['shipping_division']) ?></span>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($order['customer_notes'])): ?>
                        <div class="od-info-row od-notes-row">
                            <span class="od-info-label">Customer Note</span>
                            <p class="customer-notes-bubble"><?= nl2br(View::e($order['customer_notes'])) ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Payment Details -->
            <div class="od-card">
                <div class="od-card-header">
                    <div class="od-card-title-row">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                        <h2 class="od-card-title">Payment</h2>
                    </div>
                </div>
                <div class="od-info-list">
                    <div class="od-info-row">
                        <span class="od-info-label">Method</span>
                        <span class="method-pill method-<?= $paymentMethod ?>">
                            <?= $paymentMethod === 'zinipay' ? 'ZiniPay Escrow' : 'Cash on Delivery' ?>
                        </span>
                    </div>
                    <div class="od-info-row">
                        <span class="od-info-label">Status</span>
                        <span class="pay-status-pill <?= $payBadgeCls ?>"><?= ucfirst($paymentStatus) ?></span>
                    </div>
                    <?php if ($payment && !empty($payment['transaction_id'])): ?>
                        <div class="od-info-row">
                            <span class="od-info-label">Txn ID</span>
                            <code class="od-code"><?= View::e($payment['transaction_id']) ?></code>
                        </div>
                    <?php endif; ?>
                    <?php if ($payment && !empty($payment['invoice_id'])): ?>
                        <div class="od-info-row">
                            <span class="od-info-label">Invoice ID</span>
                            <code class="od-code"><?= View::e($payment['invoice_id']) ?></code>
                        </div>
                    <?php endif; ?>
                </div>
                <!-- Update Payment Status -->
                <form action="<?= url('/admin/orders/' . $oid . '/payment') ?>" method="POST" class="od-card-form">
                    <?= csrf_field() ?>
                    <label class="od-form-label">Update Payment Status</label>
                    <div class="od-form-row">
                        <select name="payment_status" class="od-select" id="paymentStatusSelect">
                            <?php foreach (['pending','processing','completed','failed','cancelled','refunded'] as $ps): ?>
                                <option value="<?= $ps ?>" <?= $paymentStatus === $ps ? 'selected' : '' ?>><?= ucfirst($ps) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn-set-payment">Set</button>
                    </div>
                </form>
            </div>

            <!-- Cancel Order -->
            <?php if ($orderStatus !== 'cancelled'): ?>
                <div class="od-card od-danger-card">
                    <div class="od-card-header">
                        <div class="od-card-title-row">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                            <h2 class="od-card-title od-danger-title">Cancel Order</h2>
                        </div>
                    </div>
                    <div class="od-card-body">
                        <p class="od-danger-desc">Cancelling will restore product inventory and notify the customer automatically.</p>
                        <form action="<?= url('/admin/orders/' . $oid . '/cancel') ?>" method="POST" data-confirm="Are you sure you want to cancel this order? Stock will be restored and the customer will be notified." data-confirm-title="Cancel Order" data-confirm-btn="Yes, Cancel Order">
                            <?= csrf_field() ?>
                            <input type="text" name="cancel_reason" class="od-input" placeholder="Cancellation reason..." required>
                            <button type="submit" class="btn-cancel-order">Cancel Order & Restock</button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Permanently Delete Order Card -->
            <div class="od-card od-danger-card" style="border-color: #FECACA; background: #FFF5F5;">
                <div class="od-card-header">
                    <div class="od-card-title-row">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                        <h2 class="od-card-title od-danger-title" style="color: #DC2626;">Permanently Delete Order</h2>
                    </div>
                </div>
                <div class="od-card-body">
                    <p class="od-danger-desc" style="color: #991B1B;">Permanently erase this order, all order items, payments, and tracking history from the system and database.</p>
                    <form action="<?= url('/admin/orders/' . $oid . '/delete') ?>" method="POST" data-confirm="Are you sure you want to permanently delete order #<?= View::e($orderNumber) ?>? This cannot be undone and will completely erase it from the database." data-confirm-title="Permanently Delete Order" data-confirm-btn="Yes, Delete Order">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn-cancel-order" style="background: #DC2626; border-color: #B91C1C; color: #FFF;">Permanently Delete Order</button>
                    </form>
                </div>
            </div>

        </div><!-- /od-sidebar -->

    </div><!-- /od-grid -->

</div>

<style>
/* ===========================
   Order Details – Nexora Theme
   =========================== */
.order-details-page {
    max-width: 1400px;
    margin: 0 auto;
    padding: 4px 0 36px;
    font-family: inherit;
    color: #0F172A;
}

/* Top Navigation */
.details-topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 18px;
    flex-wrap: wrap;
    gap: 12px;
}
.breadcrumb { display: flex; align-items: center; gap: 7px; font-size: 13px; color: #64748B; }
.bc-link { color: #64748B; text-decoration: none; transition: color 0.15s; }
.bc-link:hover { color: #2563EB; }
.bc-sep { color: #CBD5E1; }
.bc-current { color: #0F172A; font-weight: 600; }
.topbar-actions { display: flex; gap: 8px; }
.btn-back-orders,
.btn-print-order {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 13px;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 6px;
    font-size: 12.5px;
    font-weight: 600;
    color: #334155;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.15s;
}
.btn-back-orders:hover,
.btn-print-order:hover { background: #F8FAFC; border-color: #CBD5E1; color: #0F172A; }

/* Alerts */
.od-alert {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 11px 16px;
    border-radius: 8px;
    font-size: 13px;
    margin-bottom: 18px;
}
.od-alert.alert-success { background: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; }
.od-alert.alert-danger  { background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; }

/* Order Banner */
.order-banner {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 20px 24px;
    margin-bottom: 20px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.02);
}
.order-banner-title-row {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 6px;
}
.order-banner-number {
    font-size: 20px;
    font-weight: 800;
    color: #0F172A;
    margin: 0;
    letter-spacing: -0.02em;
}
.order-banner-meta {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: #64748B;
    flex-wrap: wrap;
}
.order-banner-meta strong { color: #0F172A; }
.meta-dot { color: #CBD5E1; }

/* Status Update Form (in banner) */
.status-update-form {}
.status-update-label {
    display: block;
    font-size: 11px;
    font-weight: 600;
    color: #64748B;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 6px;
}
.status-update-row { display: flex; gap: 8px; align-items: center; }
.status-select {
    padding: 7px 12px;
    border: 1px solid #E2E8F0;
    border-radius: 6px;
    font-size: 13px;
    color: #0F172A;
    background: #FFFFFF;
    outline: none;
    cursor: pointer;
    transition: border-color 0.15s;
    min-width: 160px;
}
.status-select:focus { border-color: #2563EB; }
.btn-update-status {
    padding: 7px 16px;
    background: #2563EB;
    color: #FFFFFF;
    border: none;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.15s;
}
.btn-update-status:hover { background: #1D4ED8; }

/* Status Badges */
.order-status-badge {
    display: inline-flex;
    align-items: center;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 9px;
    border-radius: 9999px;
    white-space: nowrap;
}
.badge-pending    { background: #FFFBEB; color: #D97706; border: 1px solid #FDE68A; }
.badge-confirmed  { background: #EFF6FF; color: #2563EB; border: 1px solid #BFDBFE; }
.badge-processing { background: #F3E8FF; color: #9333EA; border: 1px solid #E9D5FF; }
.badge-packed     { background: #F0F9FF; color: #0284C7; border: 1px solid #BAE6FD; }
.badge-shipped    { background: #FDF4FF; color: #7E22CE; border: 1px solid #DDD6FE; }
.badge-delivered  { background: #ECFDF5; color: #059669; border: 1px solid #A7F3D0; }
.badge-danger     { background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; }
.badge-refund     { background: #FFF1F2; color: #BE123C; border: 1px solid #FECDD3; }
.badge-neutral    { background: #F1F5F9; color: #64748B; border: 1px solid #E2E8F0; }

/* Payment badges */
.pay-status-pill {
    display: inline-flex;
    align-items: center;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 9px;
    border-radius: 9999px;
    white-space: nowrap;
}
.pay-completed { background: #ECFDF5; color: #059669; border: 1px solid #A7F3D0; }
.pay-pending   { background: #FFFBEB; color: #D97706; border: 1px solid #FDE68A; }
.pay-failed    { background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; }
.pay-refunded  { background: #FDF4FF; color: #9333EA; border: 1px solid #E9D5FF; }
.pay-neutral   { background: #F1F5F9; color: #64748B; border: 1px solid #E2E8F0; }

/* Method pill */
.method-pill {
    display: inline-block;
    font-size: 10px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 4px;
    text-transform: uppercase;
    letter-spacing: 0.02em;
}
.method-zinipay { background: #EFF6FF; color: #2563EB; border: 1px solid #DBEAFE; }
.method-cod     { background: #FFFBEB; color: #D97706; border: 1px solid #FDE68A; }

/* Two-column grid layout */
.od-grid {
    display: grid;
    grid-template-columns: 1fr 360px;
    gap: 20px;
    align-items: start;
}
@media (max-width: 1024px) {
    .od-grid { grid-template-columns: 1fr; }
}

/* Cards */
.od-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 18px;
}
.od-card:last-child { margin-bottom: 0; }
.od-card-header {
    padding: 14px 20px;
    border-bottom: 1px solid #F1F5F9;
    background: #FAFBFC;
}
.od-card-title-row {
    display: flex;
    align-items: center;
    gap: 8px;
}
.od-card-title {
    font-size: 14px;
    font-weight: 700;
    color: #0F172A;
    margin: 0;
}
.od-card-body { padding: 18px 20px; }

/* Confidential Tag */
.confidential-tag {
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    padding: 2px 6px;
    border-radius: 4px;
    background: #FEF2F2;
    color: #DC2626;
    border: 1px solid #FECACA;
    margin-left: 4px;
}

/* Line Items Table */
.od-table-wrap { overflow-x: auto; width: 100%; }
.od-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
    text-align: left;
}
.od-table thead {
    background: #F8FAFC;
    border-bottom: 1px solid #E2E8F0;
}
.od-table th {
    padding: 10px 14px;
    font-size: 11px;
    font-weight: 700;
    color: #64748B;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    white-space: nowrap;
}
.od-table tbody tr { border-bottom: 1px solid #F1F5F9; }
.od-table tbody tr:last-child { border-bottom: none; }
.od-table td { padding: 12px 14px; vertical-align: middle; }

.li-product-col { display: flex; align-items: center; gap: 12px; }
.li-thumb {
    width: 44px; height: 44px; border-radius: 8px;
    object-fit: cover; border: 1px solid #E2E8F0; flex-shrink: 0;
}
.li-thumb-placeholder {
    width: 44px; height: 44px; border-radius: 8px;
    background: #F1F5F9; border: 1px solid #E2E8F0;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.li-product-info { display: flex; flex-direction: column; gap: 2px; }
.li-product-name { font-weight: 700; color: #0F172A; font-size: 13px; }
.li-variant { font-size: 11px; color: #64748B; }
.li-qty { font-size: 14px; font-weight: 700; color: #0F172A; }
.od-code {
    font-family: monospace;
    font-size: 11px;
    background: #F1F5F9;
    border: 1px solid #E2E8F0;
    padding: 2px 6px;
    border-radius: 4px;
    color: #475569;
}

/* Financial Summary */
.od-financial-summary {
    background: #F8FAFC;
    border-top: 1px solid #E2E8F0;
    padding: 16px 20px;
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 8px;
}
.summary-row {
    display: flex;
    justify-content: space-between;
    width: 280px;
    max-width: 100%;
    font-size: 13px;
}
.summary-label { color: #64748B; display: flex; align-items: center; gap: 6px; }
.summary-val { color: #0F172A; font-weight: 500; }
.discount-val { color: #059669; font-weight: 700; }
.coupon-code-tag {
    font-family: monospace;
    font-size: 10px;
    font-weight: 700;
    background: #EFF6FF;
    color: #2563EB;
    border: 1px solid #BFDBFE;
    padding: 1px 5px;
    border-radius: 3px;
}
.summary-grand-total {
    border-top: 1px solid #E2E8F0;
    padding-top: 10px;
    margin-top: 4px;
    font-size: 15px;
    font-weight: 700;
    color: #0F172A;
}
.grand-total-amount { color: #059669; font-size: 17px; font-weight: 800; }

/* Timeline */
.od-timeline-wrap { padding: 18px 20px; }
.od-empty-text { font-size: 13px; color: #64748B; }
.od-timeline { list-style: none; padding: 0; margin: 0; position: relative; }
.tl-step {
    display: flex;
    gap: 14px;
    position: relative;
    padding-bottom: 20px;
}
.tl-step:last-child { padding-bottom: 0; }
.tl-step:not(:last-child)::before {
    content: '';
    position: absolute;
    left: 7px;
    top: 16px;
    bottom: 0;
    width: 2px;
    background: #E2E8F0;
}
.tl-marker {
    width: 16px; height: 16px;
    border-radius: 50%;
    flex-shrink: 0;
    z-index: 1;
    border: 2px solid #FFFFFF;
    margin-top: 2px;
    box-shadow: 0 0 0 2px #E2E8F0;
}
.tl-body { flex: 1; min-width: 0; }
.tl-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 4px;
    gap: 8px;
}
.tl-time { font-size: 11px; color: #64748B; white-space: nowrap; }
.tl-notes { font-size: 12px; color: #64748B; margin: 4px 0 0; line-height: 1.4; }

/* Notes Form */
.notes-info-box {
    display: flex;
    align-items: center;
    gap: 7px;
    background: #EFF6FF;
    border: 1px solid #BFDBFE;
    border-radius: 6px;
    padding: 8px 12px;
    font-size: 12px;
    color: #1D4ED8;
    margin-bottom: 14px;
}
.od-textarea {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #E2E8F0;
    border-radius: 6px;
    font-size: 13px;
    color: #0F172A;
    background: #FFFFFF;
    font-family: inherit;
    resize: vertical;
    outline: none;
    transition: border-color 0.15s;
    box-sizing: border-box;
}
.od-textarea:focus { border-color: #2563EB; }
.form-actions-right { display: flex; justify-content: flex-end; margin-top: 10px; }
.btn-save-notes {
    padding: 7px 16px;
    background: #2563EB;
    color: #FFFFFF;
    border: none;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.15s;
}
.btn-save-notes:hover { background: #1D4ED8; }

/* Sidebar Info Lists */
.od-info-list {
    padding: 4px 20px 16px;
    display: flex;
    flex-direction: column;
    gap: 10px;
}
.od-info-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 13px;
    gap: 12px;
}
.od-notes-row { flex-direction: column; align-items: flex-start; gap: 6px; }
.od-info-label { color: #64748B; font-size: 12px; font-weight: 500; flex-shrink: 0; }
.od-info-val { color: #0F172A; text-align: right; word-break: break-word; font-size: 13px; }
.od-info-link { color: #2563EB; text-decoration: none; font-size: 13px; text-align: right; word-break: break-all; }
.od-info-link:hover { text-decoration: underline; }
.od-email { font-size: 12px; }

/* Customer type pills */
.customer-type-pill {
    display: inline-block;
    font-size: 10px;
    font-weight: 700;
    padding: 2px 7px;
    border-radius: 9999px;
    text-transform: uppercase;
}
.pill-registered { background: #ECFDF5; color: #059669; border: 1px solid #A7F3D0; }
.pill-guest      { background: #F1F5F9; color: #64748B; border: 1px solid #E2E8F0; }

/* Customer notes bubble */
.customer-notes-bubble {
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 6px;
    padding: 8px 12px;
    font-size: 12.5px;
    color: #334155;
    margin: 0;
    line-height: 1.5;
    width: 100%;
    box-sizing: border-box;
}

/* Payment form within card */
.od-card-form {
    padding: 14px 20px 16px;
    border-top: 1px solid #F1F5F9;
}
.od-form-label {
    display: block;
    font-size: 11px;
    font-weight: 600;
    color: #64748B;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 8px;
}
.od-form-row { display: flex; gap: 8px; }
.od-select {
    flex: 1;
    padding: 7px 10px;
    border: 1px solid #E2E8F0;
    border-radius: 6px;
    font-size: 13px;
    color: #0F172A;
    background: #FFFFFF;
    outline: none;
    cursor: pointer;
}
.od-select:focus { border-color: #2563EB; }
.btn-set-payment {
    padding: 7px 14px;
    background: #F1F5F9;
    color: #334155;
    border: 1px solid #E2E8F0;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.15s;
}
.btn-set-payment:hover { background: #E2E8F0; color: #0F172A; }

/* Danger Cancel Card */
.od-danger-card { border-color: #FECACA; }
.od-danger-title { color: #DC2626; }
.od-danger-desc {
    font-size: 12.5px;
    color: #64748B;
    line-height: 1.4;
    margin: 0 0 12px;
}
.od-input {
    width: 100%;
    padding: 8px 12px;
    border: 1px solid #E2E8F0;
    border-radius: 6px;
    font-size: 13px;
    color: #0F172A;
    background: #FFFFFF;
    outline: none;
    margin-bottom: 10px;
    box-sizing: border-box;
    transition: border-color 0.15s;
}
.od-input:focus { border-color: #DC2626; }
.btn-cancel-order {
    width: 100%;
    padding: 8px 16px;
    background: #FEF2F2;
    color: #DC2626;
    border: 1px solid #FECACA;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.15s;
}
.btn-cancel-order:hover { background: #FEE2E2; border-color: #FCA5A5; }

/* Print styles */
@media print {
    .details-topbar,
    .status-update-form,
    .od-card-form,
    .od-danger-card,
    .btn-save-notes,
    .od-textarea { display: none !important; }
    .od-card { box-shadow: none; border: 1px solid #ccc; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let initialOrderSnapshot = '';
    let isOrderShowSubmitting = false;

    const notesTextarea = document.getElementById('order_internal_notes');
    const statusSelect = document.getElementById('statusSelect');
    const paymentStatusSelect = document.getElementById('paymentStatusSelect');
    const cancelReasonInput = document.querySelector('input[name="cancel_reason"]');
    const topDirtyBadge = document.getElementById('top-dirty-status-badge');
    const notesDirtyBadge = document.getElementById('notes-dirty-status-badge');
    const backBtn = document.getElementById('btn-back-orders-nav');

    function serializeOrderState() {
        return JSON.stringify({
            notes: (notesTextarea ? notesTextarea.value : '').trim(),
            status: statusSelect ? statusSelect.value : '',
            paymentStatus: paymentStatusSelect ? paymentStatusSelect.value : '',
            cancelReason: (cancelReasonInput ? cancelReasonInput.value : '').trim()
        });
    }

    function isOrderDirty() {
        if (!initialOrderSnapshot) return false;
        return serializeOrderState() !== initialOrderSnapshot;
    }

    function isNotesDirty() {
        if (!initialOrderSnapshot) return false;
        try {
            const initial = JSON.parse(initialOrderSnapshot);
            const currentNotes = (notesTextarea ? notesTextarea.value : '').trim();
            return currentNotes !== (initial.notes || '');
        } catch(e) {
            return false;
        }
    }

    function updateOrderDirtyBadge() {
        const dirty = isOrderDirty();
        if (topDirtyBadge) {
            topDirtyBadge.style.display = dirty ? 'inline-flex' : 'none';
        }
        if (notesDirtyBadge) {
            notesDirtyBadge.style.display = isNotesDirty() ? 'inline-flex' : 'none';
        }
    }

    // Take initial snapshot
    initialOrderSnapshot = serializeOrderState();
    updateOrderDirtyBadge();

    // Event listeners for inputs
    if (notesTextarea) {
        notesTextarea.addEventListener('input', updateOrderDirtyBadge);
        notesTextarea.addEventListener('change', updateOrderDirtyBadge);
    }
    if (statusSelect) {
        statusSelect.addEventListener('change', updateOrderDirtyBadge);
    }
    if (paymentStatusSelect) {
        paymentStatusSelect.addEventListener('change', updateOrderDirtyBadge);
    }
    if (cancelReasonInput) {
        cancelReasonInput.addEventListener('input', updateOrderDirtyBadge);
        cancelReasonInput.addEventListener('change', updateOrderDirtyBadge);
    }

    // Form submissions bypass dirty check
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function () {
            isOrderShowSubmitting = true;
        });
    });

    // Unified leave handler
    function handleOrderShowLeave(targetUrl) {
        if (!isOrderDirty() || isOrderShowSubmitting) {
            window.location.href = targetUrl;
            return;
        }

        const msg = isNotesDirty()
            ? 'You have typed internal notes without saving. If you leave now, your notes will be lost.'
            : 'You have modified order status/payment details without saving. If you leave now, your changes will be discarded.';

        if (window.AdminConfirm) {
            window.AdminConfirm({
                title: 'Discard Unsaved Changes?',
                message: msg,
                confirmText: 'Discard Changes',
                cancelText: 'Keep Editing',
                type: 'warning'
            }).then(function (confirmed) {
                if (confirmed) {
                    isOrderShowSubmitting = true;
                    window.location.href = targetUrl;
                }
            });
        } else {
            if (confirm(msg)) {
                isOrderShowSubmitting = true;
                window.location.href = targetUrl;
            }
        }
    }

    // Back to orders button
    if (backBtn) {
        backBtn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            handleOrderShowLeave(this.getAttribute('href') || '<?= url('/admin/orders') ?>');
        });
    }

    // Breadcrumb links
    document.querySelectorAll('.details-topbar .bc-link').forEach(link => {
        link.addEventListener('click', function (e) {
            if (isOrderDirty() && !isOrderShowSubmitting) {
                e.preventDefault();
                e.stopPropagation();
                handleOrderShowLeave(this.getAttribute('href'));
            }
        });
    });

    // Intercept general departing links
    document.addEventListener('click', function (e) {
        if (!isOrderDirty() || isOrderShowSubmitting) return;

        const link = e.target.closest('a');
        if (!link) return;

        const href = link.getAttribute('href');
        if (!href || href.startsWith('#') || href.startsWith('javascript:')) return;
        if (link.getAttribute('target') === '_blank') return;

        const targetUrl = link.href;
        if (!targetUrl || targetUrl === window.location.href) return;

        e.preventDefault();
        e.stopPropagation();
        handleOrderShowLeave(targetUrl);
    }, true);

    // Browser tab close / reload protection
    window.addEventListener('beforeunload', function (e) {
        if (isOrderDirty() && !isOrderShowSubmitting) {
            e.preventDefault();
            e.returnValue = '';
            return '';
        }
    });

    // History popstate guard
    try {
        window.history.pushState({ page: 'admin_order_show' }, '', window.location.href);
    } catch (e) {}

    window.addEventListener('popstate', function () {
        if (isOrderDirty() && !isOrderShowSubmitting) {
            try {
                window.history.pushState({ page: 'admin_order_show' }, '', window.location.href);
            } catch (e) {}

            const msg = isNotesDirty()
                ? 'You have typed internal notes without saving. If you leave now, your notes will be lost.'
                : 'You have modified order status/payment details without saving. If you leave now, your changes will be discarded.';

            if (window.AdminConfirm) {
                window.AdminConfirm({
                    title: 'Discard Unsaved Changes?',
                    message: msg,
                    confirmText: 'Discard Changes',
                    cancelText: 'Keep Editing',
                    type: 'warning'
                }).then(function (confirmed) {
                    if (confirmed) {
                        isOrderShowSubmitting = true;
                        window.history.back();
                    }
                });
            } else {
                if (confirm(msg)) {
                    isOrderShowSubmitting = true;
                    window.history.back();
                }
            }
        }
    });
});
</script>
