<?php
    /**
     * Customer Track Order Page (Specification Section 10)
     * 
     * @var object|array $user
     * @var array $orders
     * @var array|null $selectedOrder
     * @var array|null $timeline
     * @var int $wishlistCount
     * @var string $activeTab
     * @var array $breadcrumbs
     * @var string $pageTitle
     */
    use App\Core\View;

    $userName = is_array($user) ? ($user['name'] ?? 'Customer') : ($user->name ?? 'Customer');
    $order = $selectedOrder;
    $ordNum = $order['order_number'] ?? '';
    $currentStatus = strtolower((string) ($order['order_status'] ?? 'pending'));
    $placedDate = !empty($order['placed_at']) ? date('d M Y, h:i A', strtotime($order['placed_at'])) : date('d M Y');
    $courierName = !empty($order['courier_name']) ? $order['courier_name'] : 'Steadfast Courier';
    $trackingCode = !empty($order['tracking_code']) ? $order['tracking_code'] : ('TS-' . strtoupper(substr(md5($ordNum), 0, 8)));
    $estDelivery = !empty($order['estimated_delivery']) 
        ? date('d M Y', strtotime($order['estimated_delivery'])) 
        : date('d M Y', strtotime('+3 days', strtotime($order['placed_at'] ?? 'now')));

    $stages = $timeline['stages'] ?? [];
    $isCancelled = $timeline['is_cancelled'] ?? false;
?>

<div class="account-page-container">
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

        <div class="account-layout-grid">

            <!-- Sidebar Partial -->
            <?php require __DIR__ . '/partials/sidebar.php'; ?>

            <!-- Main Tracking Content (Section 10) -->
            <main class="account-main-content">

                <!-- Header & Order Selector -->
                <div class="account-section-header">
                    <div class="section-title-wrap">
                        <h1 class="page-main-heading">Track Order Shipment</h1>
                        <p class="section-subtitle">Real-time status tracking, milestone progression, and courier dispatch updates.</p>
                    </div>

                    <?php if (!empty($orders)): ?>
                        <div class="header-extra-action">
                            <form method="GET" action="<?= url('/account/track-order') ?>" class="track-order-switcher-form">
                                <label for="order-switcher-select" class="sr-only">Select Order</label>
                                <select name="order" id="order-switcher-select" class="form-select select-sm" onchange="this.form.submit()">
                                    <?php foreach ($orders as $o): ?>
                                        <option value="<?= View::e($o['order_number']) ?>" <?= $o['order_number'] === $ordNum ? 'selected' : '' ?>>
                                            Order #<?= View::e($o['order_number']) ?> (<?= ucfirst($o['order_status'] ?? 'pending') ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if (!$order): ?>
                    <!-- Empty State -->
                    <div class="account-empty-card">
                        <div class="empty-card-icon">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <circle cx="12" cy="12" r="10"/>
                                <polyline points="12 6 12 12 16 14"/>
                            </svg>
                        </div>
                        <h3 class="empty-card-title">No orders to track</h3>
                        <p class="empty-card-desc">You haven't placed any orders yet. Once you place an order, you can track its journey here in real time.</p>
                        <a href="<?= url('/products') ?>" class="btn btn-primary">Start Shopping</a>
                    </div>
                <?php else: ?>

                    <!-- Order Tracking Overview Hero Card -->
                    <div class="tracking-hero-card">
                        <div class="tracking-hero-info">
                            <div class="hero-order-badge">
                                <span class="badge-num font-mono">Order #<?= View::e($ordNum) ?></span>
                                <span class="account-badge badge-<?= $currentStatus ?>">
                                    <?= ucfirst($currentStatus) ?>
                                </span>
                            </div>
                            <h2 class="hero-status-title">
                                <?php if ($isCancelled): ?>
                                    This order has been cancelled
                                <?php elseif ($currentStatus === 'delivered'): ?>
                                    Package Delivered Successfully 🎉
                                <?php elseif ($currentStatus === 'shipped'): ?>
                                    Package is on the way with courier
                                <?php elseif ($currentStatus === 'processing' || $currentStatus === 'packed'): ?>
                                    Items are being prepared for dispatch
                                <?php else: ?>
                                    Order confirmed &amp; awaiting warehouse processing
                                <?php endif; ?>
                            </h2>
                            <p class="hero-status-meta">
                                <span>Placed on: <strong><?= $placedDate ?></strong></span>
                                <span class="meta-separator">•</span>
                                <span>Estimated Delivery: <strong><?= $estDelivery ?></strong></span>
                            </p>
                        </div>

                        <!-- Courier Integration Card (Section 10) -->
                        <div class="tracking-courier-box">
                            <div class="courier-partner-header">
                                <div class="courier-icon">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 17h4V5H2v12h3"/><path d="M20 17h2v-3.34a4 4 0 0 0-1.17-2.83L19 9h-5v8h2"/><circle cx="7.5" cy="17.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/></svg>
                                </div>
                                <div>
                                    <span class="courier-partner-name"><?= View::e($courierName) ?></span>
                                    <span class="courier-tracking-label">Tracking ID:</span>
                                </div>
                            </div>
                            <div class="courier-tracking-code font-mono font-bold">
                                <?= View::e($trackingCode) ?>
                            </div>
                            <a href="https://steadfast.com.bd/t/<?= urlencode($trackingCode) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm btn-block" style="margin-top: 10px;">
                                <span>Track Shipment</span>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                            </a>
                        </div>
                    </div>

                    <!-- Visual Timeline Section (Section 10) -->
                    <section class="account-card" style="margin-top: 24px;">
                        <h3 class="account-card-title" style="margin-bottom: 24px;">Shipment Progress Timeline</h3>

                        <?php if ($isCancelled): ?>
                            <div class="tracking-cancelled-alert">
                                <div class="cancelled-icon">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                                </div>
                                <div>
                                    <h4 style="margin: 0 0 4px; font-weight: 700; color: var(--status-danger);">Order Cancelled</h4>
                                    <p style="margin: 0; font-size: 14px; color: var(--text-secondary);">This order has been cancelled and will not progress to subsequent shipping stages.</p>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="tracking-timeline-wrap">
                                <?php foreach ($stages as $index => $stage): ?>
                                    <div class="timeline-step step-<?= $stage['state'] ?>">
                                        <div class="step-indicator">
                                            <?php if ($stage['is_complete']): ?>
                                                <div class="step-marker marker-completed">
                                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                                </div>
                                            <?php elseif ($stage['is_current']): ?>
                                                <div class="step-marker marker-active">
                                                    <span class="active-pulse"></span>
                                                    <span class="active-dot"></span>
                                                </div>
                                            <?php else: ?>
                                                <div class="step-marker marker-upcoming">
                                                    <span><?= $index + 1 ?></span>
                                                </div>
                                            <?php endif; ?>
                                            <?php if ($index < count($stages) - 1): ?>
                                                <div class="step-connector <?= $stage['is_complete'] ? 'connector-completed' : '' ?>"></div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="step-content">
                                            <div class="step-title-wrap">
                                                <h4 class="step-title"><?= View::e($stage['label']) ?></h4>
                                                <?php if (!empty($stage['timestamp'])): ?>
                                                    <span class="step-time"><?= View::e($stage['timestamp']) ?></span>
                                                <?php endif; ?>
                                            </div>
                                            <p class="step-desc"><?= View::e($stage['description'] ?? '') ?></p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </section>

                    <!-- Delivery Destination & Order Items Grid -->
                    <div class="tracking-grid-details" style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-top: 24px;">
                        
                        <!-- Shipping Destination Card (Section 9) -->
                        <div class="account-card">
                            <h3 class="account-card-title" style="margin-bottom: 16px;">Delivery Destination</h3>
                            <div class="destination-info-box">
                                <div class="dest-person-name" style="font-weight: 700; color: var(--text-primary); margin-bottom: 4px;">
                                    <?= View::e($order['customer_name'] ?? $userName) ?>
                                </div>
                                <div class="dest-phone" style="font-size: 13px; color: var(--text-secondary); margin-bottom: 8px;">
                                    📞 <?= View::e($order['customer_phone'] ?? '') ?>
                                </div>
                                <div class="dest-address" style="font-size: 14px; color: var(--text-primary); line-height: 1.6;">
                                    <?= nl2br(View::e($order['shipping_address'] ?? '')) ?><br />
                                    <?= View::e($order['shipping_area'] ? $order['shipping_area'] . ', ' : '') ?><?= View::e($order['shipping_district'] ?? 'Dhaka') ?>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Order Details Link Card -->
                        <div class="account-card">
                            <h3 class="account-card-title" style="margin-bottom: 16px;">Order Summary</h3>
                            <div class="summary-info-box">
                                <div class="info-row" style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                                    <span style="color: var(--text-secondary);">Subtotal:</span>
                                    <span class="font-mono">৳<?= number_format((float)($order['subtotal'] ?? 0), 0) ?></span>
                                </div>
                                <div class="info-row" style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                                    <span style="color: var(--text-secondary);">Shipping:</span>
                                    <span class="font-mono">৳<?= number_format((float)($order['shipping_cost'] ?? 0), 0) ?></span>
                                </div>
                                <div class="info-row" style="display: flex; justify-content: space-between; font-weight: 700; border-top: 1px solid var(--color-border); padding-top: 10px; margin-top: 10px;">
                                    <span>Total:</span>
                                    <span class="font-mono font-bold" style="color: var(--accent-primary);">৳<?= number_format((float)($order['total_amount'] ?? 0), 0) ?></span>
                                </div>
                                <div style="margin-top: 16px;">
                                    <a href="<?= url('/account/orders/' . $ordNum) ?>" class="btn btn-secondary btn-sm btn-block">
                                        View Full Order Details →
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>

                <?php endif; ?>

            </main>

        </div>
    </div>
</div>
