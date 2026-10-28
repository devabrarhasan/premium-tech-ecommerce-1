<?php
/**
 * Admin Orders Management View
 * Completely Revamped: 9 Status Cards, 9 Filter Tabs, Tab-Specific Columns,
 * Status Dropdowns, Live Modals (Invoice, Tracking, Delete), and AJAX Lifecycles.
 *
 * @var array $orders
 * @var int $total
 * @var int $currentPage
 * @var int $totalPages
 * @var int $perPage
 * @var array $statusCounts
 * @var array $kpis
 * @var array $filters
 * @var string $pageTitle
 */
use App\Core\View;
use App\Core\Session;

$currentStatus = strtolower(trim((string) ($filters['status'] ?? 'all')));
if (!in_array($currentStatus, ['all', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled', 'returned', 'refunded', 'failed'], true)) {
    $currentStatus = 'all';
}

// 9 Top Cards definition (Dashboard Live Performance UI/UX Pattern)
$cards = [
    'total' => [
        'key' => 'all',
        'label' => 'Total Orders',
        'count' => (int) ($kpis['total_orders'] ?? 0),
        'sub' => 'All lifetime orders',
        'accent' => '#EA580C',
        'icon_bg' => '#FFF7ED',
        'icon_color' => '#EA580C',
        'icon_border' => '#FFEDD5',
        'badge' => 'Lifetime',
        'icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>',
    ],
    'confirmed' => [
        'key' => 'confirmed',
        'label' => 'Confirmed Orders',
        'count' => (int) ($kpis['confirmed'] ?? 0),
        'sub' => 'Awaiting processing',
        'accent' => '#059669',
        'icon_bg' => '#ECFDF5',
        'icon_color' => '#059669',
        'icon_border' => '#A7F3D0',
        'badge' => 'Action required',
        'icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>',
    ],
    'processing' => [
        'key' => 'processing',
        'label' => 'Processing Orders',
        'count' => (int) ($kpis['processing'] ?? 0),
        'sub' => 'Packaging & dispatch',
        'accent' => '#9333EA',
        'icon_bg' => '#F3E8FF',
        'icon_color' => '#9333EA',
        'icon_border' => '#E9D5FF',
        'badge' => 'Warehouse',
        'icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
    ],
    'shipped' => [
        'key' => 'shipped',
        'label' => 'Shipped Orders',
        'count' => (int) ($kpis['shipped'] ?? 0),
        'sub' => 'In courier transit',
        'accent' => '#0284C7',
        'icon_bg' => '#F0F9FF',
        'icon_color' => '#0284C7',
        'icon_border' => '#BAE6FD',
        'badge' => 'In transit',
        'icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>',
    ],
    'delivered' => [
        'key' => 'delivered',
        'label' => 'Delivered Orders',
        'count' => (int) ($kpis['delivered'] ?? 0),
        'sub' => 'Successfully fulfilled',
        'accent' => '#047857',
        'icon_bg' => '#ECFDF5',
        'icon_color' => '#047857',
        'icon_border' => '#A7F3D0',
        'badge' => 'Fulfilled',
        'icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>',
    ],
    'cancelled' => [
        'key' => 'cancelled',
        'label' => 'Cancelled Orders',
        'count' => (int) ($kpis['cancelled'] ?? 0),
        'sub' => 'Voided & restocked',
        'accent' => '#E11D48',
        'icon_bg' => '#FFF1F2',
        'icon_color' => '#E11D48',
        'icon_border' => '#FECDD3',
        'badge' => 'Voided',
        'icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>',
    ],
    'returned' => [
        'key' => 'returned',
        'label' => 'Returned Orders',
        'count' => (int) ($kpis['returned'] ?? 0),
        'sub' => 'Sent back by courier',
        'accent' => '#D97706',
        'icon_bg' => '#FFFBEB',
        'icon_color' => '#D97706',
        'icon_border' => '#FDE68A',
        'badge' => 'Returned',
        'icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>',
    ],
    'refunded' => [
        'key' => 'refunded',
        'label' => 'Refunded Orders',
        'count' => (int) ($kpis['refunded'] ?? 0),
        'sub' => 'Settled payment refunds',
        'accent' => '#7C3AED',
        'icon_bg' => '#F5F3FF',
        'icon_color' => '#7C3AED',
        'icon_border' => '#DDD6FE',
        'badge' => 'Settled',
        'icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>',
    ],
    'failed' => [
        'key' => 'failed',
        'label' => 'Failed Orders',
        'count' => (int) ($kpis['failed'] ?? 0),
        'sub' => 'Payment/system failures',
        'accent' => '#DC2626',
        'icon_bg' => '#FEF2F2',
        'icon_color' => '#DC2626',
        'icon_border' => '#FECACA',
        'badge' => 'Failed',
        'icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>',
    ],
];

// 9 Tabs definition
$tabs = [
    'all'        => ['label' => 'All Orders', 'count' => (int) ($statusCounts['all'] ?? 0)],
    'confirmed'  => ['label' => 'Confirmed',  'count' => (int) ($statusCounts['confirmed'] ?? 0)],
    'processing' => ['label' => 'Processing', 'count' => (int) ($statusCounts['processing'] ?? 0)],
    'shipped'    => ['label' => 'Shipped',    'count' => (int) ($statusCounts['shipped'] ?? 0)],
    'delivered'  => ['label' => 'Delivered',  'count' => (int) ($statusCounts['delivered'] ?? 0)],
    'cancelled'  => ['label' => 'Cancelled',  'count' => (int) ($statusCounts['cancelled'] ?? 0)],
    'returned'   => ['label' => 'Returned',   'count' => (int) ($statusCounts['returned'] ?? 0)],
    'refunded'   => ['label' => 'Refunded',   'count' => (int) ($statusCounts['refunded'] ?? 0)],
    'failed'     => ['label' => 'Failed',     'count' => (int) ($statusCounts['failed'] ?? 0)],
];
?>

<div class="orders-revamp-page">

    <!-- 1. Header Section -->
    <div class="page-header-row">
        <div>
            <div class="title-with-pill">
                <h1 class="main-page-title">Orders Management</h1>
                <span class="count-bubble" id="header-total-bubble"><?= number_format((int)($kpis['total_orders'] ?? 0)) ?> Total</span>
            </div>
            <p class="main-page-desc">Track real-time orders, manage courier tracking, update status lifecycles, and issue tax invoices.</p>
        </div>
    </div>

    <!-- 2. Flash Alerts -->
    <?php if ($flashSuccess = Session::getFlash('success')): ?>
        <div class="alert-box alert-box-success" id="flash-alert-success">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            <span><?= View::e($flashSuccess) ?></span>
        </div>
    <?php endif; ?>

    <?php if ($flashError = Session::getFlash('error')): ?>
        <div class="alert-box alert-box-danger" id="flash-alert-danger">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <span><?= View::e($flashError) ?></span>
        </div>
    <?php endif; ?>

    <!-- 3. TOP 9 STATUS CARDS (Dashboard Live Performance UI/UX Pattern) -->
    <div class="top-cards-grid">
        <?php foreach ($cards as $cKey => $c): ?>
            <div class="kpi-premium-card card-kpi-<?= $cKey ?>" style="border-top-color: <?= $c['accent'] ?>;">
                <div>
                    <div class="kpi-card-header">
                        <span class="kpi-card-label"><?= View::e($c['label']) ?></span>
                        <div class="kpi-icon-bubble" style="background: <?= $c['icon_bg'] ?>; color: <?= $c['icon_color'] ?>; border-color: <?= $c['icon_border'] ?>; box-shadow: 0 2px 6px <?= $c['icon_bg'] ?>;">
                            <?= $c['icon'] ?>
                        </div>
                    </div>
                    <div class="card-metric-num" data-kpi-key="<?= $c['key'] ?>">
                        <?= number_format($c['count']) ?>
                    </div>
                </div>
                <div class="kpi-card-footer">
                    <span><?= View::e($c['sub']) ?></span>
                    <span class="kpi-status-badge" style="color: <?= $c['icon_color'] ?>; background: <?= $c['icon_bg'] ?>; border-color: <?= $c['icon_border'] ?>;">
                        <?= View::e($c['badge']) ?>
                    </span>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- 4. 9 STATUS TABS -->
    <div class="tabs-scroll-wrapper">
        <div class="nav-tabs-bar">
            <?php
            $baseParams = $filters;
            unset($baseParams['status'], $baseParams['page']);
            foreach ($tabs as $tKey => $t):
                $tParams = array_merge($baseParams, ($tKey === 'all' ? [] : ['status' => $tKey]));
                $tabQuery = !empty($tParams) ? '?' . http_build_query(array_filter($tParams)) : '';
                $tabUrl = url('/admin/orders') . $tabQuery;
                $isTabActive = ($currentStatus === $tKey);
            ?>
                <a href="<?= View::e($tabUrl) ?>" class="status-tab-btn <?= $isTabActive ? 'tab-btn-active' : '' ?>" data-tab="<?= $tKey ?>">
                    <span class="tab-btn-label"><?= View::e($t['label']) ?></span>
                    <span class="tab-btn-badge" id="tab-badge-<?= $tKey ?>"><?= (int) $t['count'] ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- 5. Filters Toolbar -->
    <div class="filter-card">
        <form action="<?= url('/admin/orders') ?>" method="GET" class="filter-form" id="admin-orders-filter-form" data-no-auto-submit="true">
            <input type="hidden" name="status" value="<?= View::e($currentStatus) ?>">

            <!-- Search -->
            <div class="filter-search-box">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input
                    type="text"
                    name="search"
                    id="order-search-input"
                    value="<?= View::e($filters['search'] ?? '') ?>"
                    placeholder="Search by order #, customer, phone, address..."
                    autocomplete="off"
                    data-no-auto-submit="true"
                >
                <button type="button" id="search-clear-btn" class="search-clear-btn" title="Clear search" style="<?= !empty($filters['search']) ? 'display:flex;' : 'display:none;' ?>">
                    &times;
                </button>
                <span id="search-live-indicator" class="search-live-indicator" style="display:none;"></span>
            </div>

            <!-- Payment Method -->
            <select name="payment_method" class="filter-select <?= (!empty($filters['payment_method']) && $filters['payment_method'] !== 'all') ? 'filter-active' : '' ?>" data-no-auto-submit="true">
                <option value="all" <?= ($filters['payment_method'] ?? 'all') === 'all' ? 'selected' : '' ?>>All Methods</option>
                <option value="zinipay" <?= ($filters['payment_method'] ?? '') === 'zinipay' ? 'selected' : '' ?>>Online Payment</option>
                <option value="cod" <?= ($filters['payment_method'] ?? '') === 'cod' ? 'selected' : '' ?>>Cash on Delivery</option>
            </select>

            <!-- Payment Status -->
            <select name="payment_status" class="filter-select select-narrow <?= (!empty($filters['payment_status']) && $filters['payment_status'] !== 'all') ? 'filter-active' : '' ?>" data-no-auto-submit="true">
                <option value="all" <?= ($filters['payment_status'] ?? 'all') === 'all' ? 'selected' : '' ?>>All Pay Status</option>
                <option value="completed" <?= ($filters['payment_status'] ?? '') === 'completed' ? 'selected' : '' ?>>Paid / Completed</option>
                <option value="pending" <?= ($filters['payment_status'] ?? '') === 'pending' ? 'selected' : '' ?>>Unpaid / Pending</option>
                <option value="failed" <?= ($filters['payment_status'] ?? '') === 'failed' ? 'selected' : '' ?>>Failed</option>
                <option value="refunded" <?= ($filters['payment_status'] ?? '') === 'refunded' ? 'selected' : '' ?>>Refunded</option>
            </select>

            <!-- Date range -->
            <div class="filter-date-group">
                <input type="date" name="date_from" value="<?= View::e($filters['date_from'] ?? '') ?>" class="filter-date <?= !empty($filters['date_from']) ? 'filter-active' : '' ?>" title="Start Date" data-no-auto-submit="true">
                <span class="date-sep">&ndash;</span>
                <input type="date" name="date_to" value="<?= View::e($filters['date_to'] ?? '') ?>" class="filter-date <?= !empty($filters['date_to']) ? 'filter-active' : '' ?>" title="End Date" data-no-auto-submit="true">
            </div>

            <?php
            $hasFilterApplied = !empty($filters['search'])
                || (!empty($filters['payment_method']) && $filters['payment_method'] !== 'all')
                || (!empty($filters['payment_status']) && $filters['payment_status'] !== 'all')
                || !empty($filters['date_from'])
                || !empty($filters['date_to']);
            ?>
            <a href="<?= url('/admin/orders') . ($currentStatus !== 'all' ? '?status=' . urlencode($currentStatus) : '') ?>" class="btn-reset" id="btn-reset-filters" style="<?= $hasFilterApplied ? '' : 'display:none;' ?>">
                Reset
            </a>
        </form>
    </div>

    <!-- 6. Orders Table (Tab-Specific Headers & Columns) -->
    <div class="table-container-card" id="orders-table-container">
        <!-- Touch scroll hint for mobile -->
        <div class="mobile-table-scroll-hint">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6"></polyline>
            </svg>
            <span>স্ক্রোল করে পুরো অর্ডারের তথ্য দেখুন &bull; Swipe horizontally to view full order info</span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="9 18 15 12 9 6"></polyline>
            </svg>
        </div>

        <div class="table-responsive-box">
            <table class="orders-master-table" id="orders-data-table">
                <thead>
                    <tr>
                        <!-- 1. Order -->
                        <th style="min-width: 170px;">Order</th>

                        <!-- 2. Tracking ID (shown in all, shipped, delivered, returned, refunded) -->
                        <?php if (in_array($currentStatus, ['all', 'shipped', 'delivered', 'returned', 'refunded'], true)): ?>
                            <th style="min-width: 150px;">Tracking ID</th>
                        <?php endif; ?>

                        <!-- 3. Customer -->
                        <th style="min-width: 160px;">Customer</th>

                        <!-- 4. Address -->
                        <th style="min-width: 180px;">Address</th>

                        <!-- 5. Products -->
                        <th style="min-width: 200px;">Products</th>

                        <!-- 6. Total (Count & Qty) -->
                        <th style="min-width: 100px; text-align: center;">Total</th>

                        <!-- 7. Price -->
                        <th style="min-width: 110px; text-align: right;">Price</th>

                        <!-- 8. Payment -->
                        <th style="min-width: 140px;">Payment</th>

                        <!-- Failure Reason (Only in failed tab) -->
                        <?php if ($currentStatus === 'failed'): ?>
                            <th style="min-width: 160px;">Failure Reason</th>
                        <?php endif; ?>

                        <!-- 9. Date -->
                        <th style="min-width: 130px;">Date</th>

                        <!-- 10. Status -->
                        <th style="min-width: 140px; text-align: center;">Status</th>

                        <!-- 11. Actions -->
                        <th style="min-width: 130px; text-align: right; padding-right: 20px;">Actions</th>
                    </tr>
                </thead>
                <tbody id="orders-table-tbody">
                    <?php if (empty($orders)): ?>
                        <tr id="empty-table-row">
                            <td colspan="12" class="empty-state-cell">
                                <div class="empty-layout">
                                    <div class="empty-icon-circle">
                                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="1.8"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                                    </div>
                                    <h4 class="empty-heading">No Orders in <?= ucfirst($currentStatus) ?></h4>
                                    <p class="empty-subtext">There are currently no orders registered under the selected status tab or filters.</p>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($orders as $o): 
                            $oid          = (int) $o['id'];
                            $orderNum     = (string) ($o['order_number'] ?? ('ORD-' . $oid));
                            $orderSt      = strtolower((string) ($o['order_status'] ?? 'confirmed'));
                            $paySt        = strtolower((string) ($o['payment_status'] ?? 'pending'));
                            $payMeth      = strtolower((string) ($o['payment_method'] ?? 'zinipay'));
                            $payGateway   = !empty($o['payment_gateway']) ? ucfirst($o['payment_gateway']) : ($payMeth === 'zinipay' ? 'Online' : 'COD');
                            $items        = $o['items'] ?? [];
                            $itemCount    = (int) ($o['item_count'] ?? count($items));
                            $totalQty     = (int) ($o['total_quantity'] ?? $itemCount);
                            $courierName  = $o['courier_name'] ?? '';
                            $trackingCode = $o['tracking_code'] ?? '';
                            $failureReason= $o['failure_reason'] ?? 'Payment Gateway Timeout';
                            $placedAtDate = !empty($o['placed_at']) ? date('d M Y, h:i A', strtotime($o['placed_at'])) : date('d M Y, h:i A', strtotime($o['created_at']));
                            
                            // Address string formatting
                            $addrParts = array_filter([
                                $o['shipping_address'] ?? '',
                                $o['shipping_area'] ?? '',
                                $o['shipping_district'] ?? 'Dhaka',
                            ]);
                            $fullAddress = implode(', ', $addrParts);
                        ?>
                            <tr class="order-table-row" id="order-row-<?= $oid ?>" data-order-id="<?= $oid ?>" data-status="<?= $orderSt ?>">
                                
                                <!-- 1. Order ID -->
                                <td>
                                    <div class="order-id-cell">
                                        <a href="<?= url('/admin/orders/' . $oid) ?>" class="order-number-link" title="View Full Details">
                                            #<?= View::e($orderNum) ?>
                                        </a>
                                        <span class="order-num-hint">System Verified</span>
                                    </div>
                                </td>

                                <!-- 2. Tracking ID (if column active) -->
                                <?php if (in_array($currentStatus, ['all', 'shipped', 'delivered', 'returned', 'refunded'], true)): ?>
                                    <td class="tracking-cell" id="tracking-cell-<?= $oid ?>">
                                        <?php if (!empty($courierName) || !empty($trackingCode)): ?>
                                            <div class="tracking-badge-pill" title="Courier Tracking">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                                                <span>
                                                    <?= !empty($courierName) ? ('<strong>' . View::e($courierName) . ':</strong> ') : '' ?>
                                                    <?= View::e($trackingCode ?: '') ?>
                                                </span>
                                            </div>
                                        <?php else: ?>
                                            <span class="hyphen-empty">-</span>
                                        <?php endif; ?>
                                    </td>
                                <?php endif; ?>

                                <!-- 3. Customer -->
                                <td>
                                    <div class="customer-info-box">
                                        <span class="customer-full-name"><?= View::e($o['customer_name'] ?: 'Guest Customer') ?></span>
                                        <?php if (!empty($o['customer_phone'])): ?>
                                            <span class="customer-sub-meta">📞 <?= View::e($o['customer_phone']) ?></span>
                                        <?php endif; ?>
                                        <?php if (!empty($o['customer_email'])): ?>
                                            <span class="customer-sub-meta">✉️ <?= View::e($o['customer_email']) ?></span>
                                        <?php endif; ?>
                                    </div>
                                </td>

                                <!-- 4. Address -->
                                <td>
                                    <div class="address-info-box" title="<?= View::e($fullAddress) ?>">
                                        <span class="address-line-text"><?= View::e($fullAddress ?: 'No shipping address provided') ?></span>
                                    </div>
                                </td>

                                <!-- 5. Products -->
                                <td>
                                    <div class="products-names-box">
                                        <?php if (!empty($items)): ?>
                                            <?php foreach (array_slice($items, 0, 3) as $it): ?>
                                                <div class="product-item-line">
                                                    <span class="item-bullet">&bull;</span>
                                                    <span class="item-name-text"><?= View::e($it['product_name']) ?></span>
                                                    <span class="item-qty-tag">x<?= (int) $it['quantity'] ?></span>
                                                </div>
                                            <?php endforeach; ?>
                                            <?php if (count($items) > 3): ?>
                                                <span class="more-items-tag">+<?= count($items) - 3 ?> more product(s)</span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <div class="product-item-line">
                                                <span class="item-bullet">&bull;</span>
                                                <span class="item-name-text"><?= View::e($o['first_item_name'] ?? 'Hardware Item') ?></span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </td>

                                <!-- 6. Total (Count & Qty) -->
                                <td style="text-align: center;">
                                    <div class="total-count-pill" title="Product count and quantities">
                                        <strong><?= $itemCount ?></strong> <?= $itemCount === 1 ? 'item' : 'items' ?>
                                        <span class="qty-subtext">(Qty: <?= $totalQty ?>)</span>
                                    </div>
                                </td>

                                <!-- 7. Price -->
                                <td style="text-align: right;">
                                    <div class="order-price-val">৳<?= number_format((float) $o['total_amount'], 2) ?></div>
                                </td>

                                <!-- 8. Payment -->
                                <td>
                                    <div class="payment-badges-wrap">
                                        <?php if ($paySt === 'refunded'): ?>
                                            <span class="pay-chip pay-chip-refunded">
                                                <span class="chip-dot"></span> Refunded
                                            </span>
                                        <?php elseif ($paySt === 'failed'): ?>
                                            <span class="pay-chip pay-chip-failed">
                                                <span class="chip-dot"></span> Failed &bull; Unpaid
                                            </span>
                                        <?php elseif ($payMeth === 'cod'): ?>
                                            <span class="pay-chip <?= $paySt === 'completed' ? 'pay-chip-paid' : 'pay-chip-cod-unpaid' ?>">
                                                <span class="chip-dot"></span> COD &bull; <?= $paySt === 'completed' ? 'Paid' : 'Unpaid' ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="pay-chip <?= $paySt === 'completed' ? 'pay-chip-paid' : 'pay-chip-unpaid' ?>">
                                                <span class="chip-dot"></span> <?= View::e($payGateway) ?> &bull; <?= $paySt === 'completed' ? 'Paid' : 'Unpaid' ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </td>

                                <!-- Failure Reason (Only in failed tab) -->
                                <?php if ($currentStatus === 'failed'): ?>
                                    <td>
                                        <div class="failure-reason-pill">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                            <span><?= View::e($failureReason) ?></span>
                                        </div>
                                    </td>
                                <?php endif; ?>

                                <!-- 9. Date -->
                                <td>
                                    <span class="order-date-text"><?= $placedAtDate ?></span>
                                </td>

                                <!-- 10. Status (Dropdown in transition tabs, Badge in terminal tabs) -->
                                <td style="text-align: center;">
                                    <?php if ($currentStatus === 'confirmed'): ?>
                                        <select class="status-lifecycle-dropdown status-confirmed-select" data-order-id="<?= $oid ?>" data-current="confirmed">
                                            <option value="confirmed" selected>Confirmed</option>
                                            <option value="processing">&rarr; Processing</option>
                                        </select>
                                    <?php elseif ($currentStatus === 'processing'): ?>
                                        <select class="status-lifecycle-dropdown status-processing-select" data-order-id="<?= $oid ?>" data-current="processing">
                                            <option value="processing" selected>Processing</option>
                                            <option value="shipped">&rarr; Shipped</option>
                                        </select>
                                    <?php elseif ($currentStatus === 'shipped'): ?>
                                        <select class="status-lifecycle-dropdown status-shipped-select" data-order-id="<?= $oid ?>" data-current="shipped">
                                            <option value="shipped" selected>Shipped</option>
                                            <option value="delivered">&rarr; Delivered</option>
                                            <option value="returned">&rarr; Returned</option>
                                        </select>
                                    <?php elseif ($currentStatus === 'delivered'): ?>
                                        <select class="status-lifecycle-dropdown status-delivered-select" data-order-id="<?= $oid ?>" data-current="delivered">
                                            <option value="delivered" selected>Delivered</option>
                                            <option value="returned">&rarr; Returned</option>
                                        </select>
                                    <?php elseif ($currentStatus === 'returned'): ?>
                                        <select class="status-lifecycle-dropdown status-returned-select" data-order-id="<?= $oid ?>" data-current="returned">
                                            <option value="returned" selected>Returned</option>
                                            <option value="refunded">&rarr; Refunded</option>
                                        </select>
                                    <?php elseif ($currentStatus === 'refunded'): ?>
                                        <span class="status-static-badge badge-refunded">Refunded</span>
                                    <?php elseif ($currentStatus === 'cancelled'): ?>
                                        <select class="status-lifecycle-dropdown status-cancelled-select" data-order-id="<?= $oid ?>" data-current="cancelled">
                                            <option value="cancelled" selected>Cancelled</option>
                                            <option value="refunded">&rarr; Refunded</option>
                                        </select>
                                    <?php elseif ($currentStatus === 'failed'): ?>
                                        <span class="status-static-badge badge-failed">Failed</span>
                                    <?php else: ?>
                                        <!-- All Tab: Show Status Badge with quick updater -->
                                        <span class="status-static-badge badge-<?= $orderSt ?>">
                                            <?= ucfirst($orderSt) ?>
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <!-- 11. Actions -->
                                <td style="text-align: right; padding-right: 20px;">
                                    <div class="actions-icon-group">
                                        <!-- Action 1: Eye Icon (Invoice Quick View Modal) -->
                                        <button
                                            type="button"
                                            class="action-icon-btn btn-open-invoice"
                                            data-order-id="<?= $oid ?>"
                                            title="View Official Invoice"
                                        >
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                        </button>

                                        <!-- Action 2: Print Icon (Print / Download Invoice) -->
                                        <a
                                            href="<?= url('/admin/orders/' . $oid . '/invoice?print=1') ?>"
                                            target="_blank"
                                            class="action-icon-btn btn-print-invoice"
                                            title="Print / Download Invoice"
                                        >
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                                        </a>

                                        <!-- Action 3 (Shipped tab only): Tracking Courier Icon -->
                                        <?php if ($currentStatus === 'shipped' || $currentStatus === 'all'): ?>
                                            <button
                                                type="button"
                                                class="action-icon-btn btn-edit-tracking"
                                                data-order-id="<?= $oid ?>"
                                                data-order-number="<?= View::e($orderNum) ?>"
                                                data-courier="<?= View::e($courierName) ?>"
                                                data-tracking="<?= View::e($trackingCode) ?>"
                                                title="Assign Courier & Tracking ID"
                                            >
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                                            </button>
                                        <?php endif; ?>

                                        <!-- Delivered tab Extra Icon: Reason to Return Modal (Only when customer submitted return reason) -->
                                        <?php if ($currentStatus === 'delivered' && !empty($o['return_requested'])): ?>
                                            <button
                                                type="button"
                                                class="action-icon-btn btn-view-return-reason"
                                                data-order-id="<?= $oid ?>"
                                                data-order-number="<?= View::e($orderNum) ?>"
                                                title="View Customer Reason to Return"
                                                style="color: #D97706; background: #FEF3C7; border-color: #FDE68A;"
                                            >
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
                                            </button>
                                        <?php endif; ?>

                                        <!-- Refunded tab Action 3: Submit Proof / View Proof Modal -->
                                        <?php if ($currentStatus === 'refunded'): ?>
                                            <?php $hasProof = !empty($o['has_refund_proof']); ?>
                                            <button
                                                type="button"
                                                class="action-icon-btn btn-refund-proof <?= $hasProof ? 'has-proof' : '' ?>"
                                                data-order-id="<?= $oid ?>"
                                                data-order-number="<?= View::e($orderNum) ?>"
                                                data-amount="<?= View::e((string) $o['total_amount']) ?>"
                                                title="<?= $hasProof ? 'Edit Proof' : 'Submit Refund Proof' ?>"
                                                style="<?= $hasProof ? 'color: #2563EB; background: #EFF6FF; border-color: #BFDBFE;' : 'color: #059669; background: #ECFDF5; border-color: #A7F3D0;' ?>"
                                            >
                                                <?php if ($hasProof): ?>
                                                    <!-- Edit Proof Icon (Pencil on Document) -->
                                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                                    </svg>
                                                <?php else: ?>
                                                    <!-- Submit / Add Proof Icon (Receipt with Check) -->
                                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                                        <line x1="16" y1="2" x2="16" y2="6"/>
                                                        <line x1="8" y1="2" x2="8" y2="6"/>
                                                        <line x1="3" y1="10" x2="21" y2="10"/>
                                                        <path d="M9 16l2 2 4-4"/>
                                                    </svg>
                                                <?php endif; ?>
                                            </button>
                                        <?php endif; ?>

                                        <!-- Customer Refund Request Indicator Icon (Returned: COD Paid or Online Paid; Cancelled: Online Paid) -->
                                        <?php
                                        $oPayMethod = strtolower($o['payment_method'] ?? '');
                                        $oPayStatus = strtolower($o['payment_status'] ?? '');
                                        $isCodMethod = ($oPayMethod === 'cod');
                                        $isOnlineMethod = !$isCodMethod;
                                        $isPaidStatus = in_array($oPayStatus, ['paid', 'completed'], true);

                                        // COD Paid: marked paid OR has delivered_at date
                                        $isCodPaid = $isCodMethod && ($isPaidStatus || !empty($o['delivered_at']));
                                        // Online Paid: marked paid OR has paid_at date
                                        $isOnlinePaid = $isOnlineMethod && ($isPaidStatus || !empty($o['paid_at']));

                                        $showRefundBadge = false;
                                        if (!empty($o['refund_requested'])) {
                                            $itemStatus = strtolower($o['order_status'] ?? '');
                                            if ($currentStatus === 'returned' || ($currentStatus === 'all' && $itemStatus === 'returned')) {
                                                if ($isCodPaid || $isOnlinePaid) {
                                                    $showRefundBadge = true;
                                                }
                                            } elseif ($currentStatus === 'cancelled' || ($currentStatus === 'all' && $itemStatus === 'cancelled')) {
                                                if ($isOnlinePaid) {
                                                    $showRefundBadge = true;
                                                }
                                            }
                                        }
                                        ?>
                                        <?php if ($showRefundBadge): ?>
                                            <span class="action-icon-btn" title="Customer Applied for Refund from Portal (Reason: <?= View::e($o['refund_reason'] ?? 'Not specified') ?>)" style="color: #2563EB; background: #EFF6FF; border-color: #BFDBFE; cursor: default;">
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                            </span>
                                        <?php endif; ?>
                                        <!-- Action: Delete Order Button with Universal Confirmation Modal -->
                                        <form action="<?= url('/admin/orders/' . $oid . '/delete') ?>" method="POST" style="display:inline;" data-confirm="Are you sure you want to permanently delete order #<?= View::e($orderNum) ?>? All order items, payment records, and history will be completely erased from the database." data-confirm-title="Permanently Delete Order" data-confirm-btn="Yes, Delete Order">
                                            <?= csrf_field() ?>
                                            <button
                                                type="submit"
                                                class="action-icon-btn btn-delete-order"
                                                title="Permanently Delete Order"
                                                style="color: #DC2626; background: #FEF2F2; border-color: #FECACA;"
                                            >
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>

                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <div class="orders-pagination-bar">
                <div class="pg-info-text">
                    Showing <strong><?= count($orders) ?></strong> of <strong><?= $total ?></strong> orders
                    &middot; Page <?= $currentPage ?> of <?= $totalPages ?>
                </div>
                <div class="pg-controls-box">
                    <?php
                    $navParams = $filters;
                    unset($navParams['page']);
                    $qBase = http_build_query(array_filter($navParams));
                    $baseUrl = url('/admin/orders') . '?' . ($qBase ? $qBase . '&' : '');
                    ?>
                    <?php if ($currentPage > 1): ?>
                        <a href="<?= $baseUrl ?>page=<?= $currentPage - 1 ?>" class="pg-btn">&laquo; Prev</a>
                    <?php endif; ?>
                    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                        <?php if ($p === 1 || $p === $totalPages || abs($p - $currentPage) <= 2): ?>
                            <a href="<?= $baseUrl ?>page=<?= $p ?>" class="pg-btn <?= $p === $currentPage ? 'pg-btn-active' : '' ?>"><?= $p ?></a>
                        <?php elseif (abs($p - $currentPage) === 3): ?>
                            <span class="pg-dots">&hellip;</span>
                        <?php endif; ?>
                    <?php endfor; ?>
                    <?php if ($currentPage < $totalPages): ?>
                        <a href="<?= $baseUrl ?>page=<?= $currentPage + 1 ?>" class="pg-btn">Next &raquo;</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

</div>

<!-- ========================================== -->
<!-- MODAL 1: INVOICE QUICK PREVIEW MODAL      -->
<!-- ========================================== -->
<div id="invoice-modal-overlay" class="modal-backdrop-layer" style="display: none;">
    <div class="modal-dialog-box invoice-modal-dialog">
        <div class="modal-dialog-head">
            <div class="modal-head-title-wrap">
                <div class="modal-icon-badge">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                </div>
                <div>
                    <h3 class="modal-title" id="inv-modal-order-number">Order Invoice</h3>
                    <p class="modal-subtitle">Official verified tax invoice preview</p>
                </div>
            </div>
            <button type="button" class="btn-close-modal" id="btn-close-inv-modal">&times;</button>
        </div>

        <div class="modal-dialog-body" id="invoice-modal-content-area">
            <div class="modal-loading-state">
                <div class="spinner-circle"></div>
                <p>Loading invoice data...</p>
            </div>
        </div>

        <div class="modal-dialog-footer">
            <button type="button" class="btn-modal-secondary" id="btn-dismiss-inv-modal">Close</button>
            <a href="#" target="_blank" class="btn-modal-primary" id="btn-print-from-modal">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                Print / Download Invoice
            </a>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- MODAL 2: COURIER & TRACKING ENTRY MODAL    -->
<!-- ========================================== -->
<div id="tracking-modal-overlay" class="modal-backdrop-layer" style="display: none;" data-no-auto-submit="true">
    <div class="modal-dialog-box tracking-modal-dialog">
        <div class="modal-dialog-head">
            <div class="modal-head-title-wrap">
                <div class="modal-icon-badge icon-badge-info">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                </div>
                <div>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <h3 class="modal-title">Courier Tracking Information</h3>
                        <span id="tracking-dirty-badge" style="display: none; padding: 2px 8px; border-radius: 9999px; background: #FFFBEB; color: #D97706; font-size: 11px; font-weight: 700; border: 1px solid #FDE68A; align-items: center; gap: 4px;">
                            <span style="display: inline-block; width: 5px; height: 5px; border-radius: 50%; background: #F59E0B;"></span>
                            Unsaved Changes
                        </span>
                    </div>
                    <p class="modal-subtitle" id="tracking-modal-order-tag">Update tracking for Order</p>
                </div>
            </div>
            <button type="button" class="btn-close-modal" id="btn-close-tracking-modal">&times;</button>
        </div>

        <form id="tracking-form-element" method="POST" action="javascript:void(0);" data-no-auto-submit="true">
            <input type="hidden" id="track-order-id-input" value="">
            <div class="modal-dialog-body">
                <div class="form-group-field">
                    <label class="form-label" for="track-courier-input">Courier Company Name</label>
                    <input
                        type="text"
                        id="track-courier-input"
                        class="form-text-input"
                        placeholder="e.g. Steadfast Courier, Pathao, RedX, Sundarban"
                        required
                        data-no-auto-submit="true"
                    >
                    <div class="quick-courier-chips">
                        <span class="chip-preset" data-preset="Steadfast Courier">Steadfast</span>
                        <span class="chip-preset" data-preset="Pathao Courier">Pathao</span>
                        <span class="chip-preset" data-preset="RedX Logistics">RedX</span>
                        <span class="chip-preset" data-preset="Sundarban Courier">Sundarban</span>
                        <span class="chip-preset" data-preset="Paperfly">Paperfly</span>
                        <span class="chip-preset" data-preset="DHL Express">DHL</span>
                    </div>
                </div>

                <div class="form-group-field">
                    <label class="form-label" for="track-code-input">Tracking Code / Parcel ID</label>
                    <input
                        type="text"
                        id="track-code-input"
                        class="form-text-input"
                        placeholder="e.g. ST-892415, TRK-0924019"
                        required
                        data-no-auto-submit="true"
                    >
                    <span class="form-help-hint">If left completely blank, the field will display as hyphen (-)</span>
                </div>
            </div>

            <div class="modal-dialog-footer">
                <button type="button" class="btn-modal-secondary" id="btn-dismiss-tracking-modal">Cancel</button>
                <button type="submit" class="btn-modal-primary" id="btn-save-tracking">Save Tracking Details</button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================== -->
<!-- MODAL 3: SUBMIT / EDIT REFUND PROOF MODAL -->
<!-- ========================================== -->
<div id="refund-proof-modal-overlay" class="modal-backdrop-layer" style="display: none;" data-no-auto-submit="true">
    <div class="modal-dialog-box" style="max-width: 540px;">
        <div class="modal-dialog-head">
            <div class="modal-head-title-wrap">
                <div class="modal-icon-badge" style="background: #ECFDF5; color: #059669;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/><path d="M9 16l2 2 4-4"/></svg>
                </div>
                <div>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <h3 class="modal-title" id="rf-modal-title">Refund Proof Record</h3>
                        <span id="rf-dirty-badge" style="display: none; padding: 2px 8px; border-radius: 9999px; background: #FFFBEB; color: #D97706; font-size: 11px; font-weight: 700; border: 1px solid #FDE68A; align-items: center; gap: 4px;">
                            <span style="display: inline-block; width: 5px; height: 5px; border-radius: 50%; background: #F59E0B;"></span>
                            Unsaved Changes
                        </span>
                    </div>
                    <p class="modal-subtitle" id="rf-modal-order-tag">Order #000000</p>
                </div>
            </div>
            <button type="button" class="btn-close-modal" id="btn-close-rf-modal">&times;</button>
        </div>

        <form id="refund-proof-form-element" method="POST" action="javascript:void(0);" enctype="multipart/form-data" data-no-auto-submit="true">
            <div class="modal-dialog-body">
                <!-- 1. Order ID (Required) -->
                <div class="form-group-field">
                    <label class="form-label" for="rf-order-id-input">Order ID <span style="color: #DC2626;">*</span></label>
                    <input
                        type="number"
                        id="rf-order-id-input"
                        name="order_id"
                        class="form-text-input"
                        placeholder="Internal Order Database ID"
                        required
                        readonly
                        style="background: #F8FAFC; color: #64748B;"
                        data-no-auto-submit="true"
                    >
                </div>

                <!-- 2. Transaction ID (Required) -->
                <div class="form-group-field">
                    <label class="form-label" for="rf-transaction-id-input">Bank / Gateway Transaction ID <span style="color: #DC2626;">*</span></label>
                    <input
                        type="text"
                        id="rf-transaction-id-input"
                        name="transaction_id"
                        class="form-text-input"
                        placeholder="e.g. TXN-928174921, BKASH-89X721"
                        required
                        data-no-auto-submit="true"
                    >
                    <span class="form-help-hint">Unique gateway, MFS, or bank transfer reference ID.</span>
                </div>

                <!-- 3. Amount (Required) -->
                <div class="form-group-field">
                    <label class="form-label" for="rf-amount-input">Refunded Amount (৳ BDT) <span style="color: #DC2626;">*</span></label>
                    <input
                        type="number"
                        step="0.01"
                        id="rf-amount-input"
                        name="amount"
                        class="form-text-input"
                        placeholder="0.00"
                        required
                        data-no-auto-submit="true"
                    >
                </div>

                <!-- 4. Date (Required) -->
                <div class="form-group-field">
                    <label class="form-label" for="rf-date-input">Refund Date <span style="color: #DC2626;">*</span></label>
                    <input
                        type="date"
                        id="rf-date-input"
                        name="refund_date"
                        class="form-text-input"
                        required
                        data-no-auto-submit="true"
                    >
                </div>

                <!-- 5. Upload Proof Screenshot (Optional) -->
                <div class="form-group-field">
                    <label class="form-label" for="rf-proof-image-input">Payment Voucher / Receipt Screenshot (Optional)</label>
                    <input
                        type="file"
                        id="rf-proof-image-input"
                        name="proof_image"
                        class="form-text-input"
                        accept="image/jpeg,image/png,image/webp,application/pdf"
                        data-no-auto-submit="true"
                    >
                    <span class="form-help-hint">Accepted formats: JPG, PNG, WEBP, PDF (Max 5MB).</span>
                    <div id="rf-current-proof-preview" style="margin-top: 10px; display: none;"></div>
                </div>
            </div>

            <div class="modal-dialog-footer">
                <button type="button" class="btn-modal-secondary" id="btn-dismiss-rf-modal">Cancel</button>
                <button type="submit" class="btn-modal-primary" id="btn-save-rf-proof" style="background: #059669; border-color: #059669;">
                    <span>Save Refund Proof</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================== -->
<!-- MODAL 4: CUSTOMER REASON TO RETURN MODAL   -->
<!-- ========================================== -->
<div id="return-reason-modal-overlay" class="modal-backdrop-layer" style="display: none;">
    <div class="modal-dialog-box" style="max-width: 500px;">
        <div class="modal-dialog-head">
            <div class="modal-head-title-wrap">
                <div class="modal-icon-badge" style="background: #FEF3C7; color: #D97706;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
                </div>
                <div>
                    <h3 class="modal-title">Reason to Return</h3>
                    <p class="modal-subtitle" id="return-reason-modal-order-tag">Order #000000</p>
                </div>
            </div>
            <button type="button" class="btn-close-modal" id="btn-close-return-reason-modal">&times;</button>
        </div>

        <div class="modal-dialog-body">
            <div style="background: #FFFBEB; border: 1px solid #FDE68A; border-radius: 8px; padding: 14px; margin-bottom: 16px;">
                <div style="font-size: 11px; font-weight: 700; color: #92400E; text-transform: uppercase; margin-bottom: 4px;">Customer Return Statement</div>
                <div id="return-reason-modal-text" style="font-size: 14px; color: #78350F; line-height: 1.6; font-weight: 500;">
                    Loading reason...
                </div>
            </div>

            <div style="font-size: 12.5px; color: #64748B; line-height: 1.8;">
                <div><strong>Customer:</strong> <span id="return-reason-modal-customer">Customer</span></div>
                <div><strong>Delivered On:</strong> <span id="return-reason-modal-delivered-at">-</span></div>
                <div><strong>Requested On:</strong> <span id="return-reason-modal-requested-at">-</span></div>
            </div>
        </div>

        <div class="modal-dialog-footer">
            <button type="button" class="btn-modal-secondary" id="btn-dismiss-return-reason-modal">Close</button>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- FLOATING TOAST NOTIFICATION               -->
<!-- ========================================== -->
<div id="admin-toast-container" class="toast-stack-container"></div>

<!-- ========================================== -->
<!-- STYLING SYSTEM (Ultra-Modern, Clean & Fast) -->
<!-- ========================================== -->
<style>
.orders-revamp-page {
    max-width: 1440px;
    margin: 0 auto;
    padding: 8px 0 40px;
    font-family: inherit;
    color: #0F172A;
}

/* Page Header */
.page-header-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 22px;
}
.title-with-pill {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 4px;
}
.main-page-title {
    font-size: 24px;
    font-weight: 800;
    color: #0F172A;
    letter-spacing: -0.025em;
    margin: 0;
}
.count-bubble {
    background: #FFF7ED;
    color: #EA580C;
    border: 1px solid #FFEDD5;
    font-size: 12px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 9999px;
}
.main-page-desc {
    font-size: 13px;
    color: #64748B;
    margin: 0;
}

/* Flash alerts */
.alert-box {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 18px;
    border-radius: 8px;
    font-size: 13.5px;
    margin-bottom: 20px;
}
.alert-box-success { background: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; }
.alert-box-danger  { background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; }

/* 9 Top Status Cards Grid (Matching Dashboard Live Performance Cards Design & UI) */
.top-cards-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
    gap: 18px;
    margin-bottom: 24px;
}
.kpi-premium-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-top: 3.5px solid #EA580C;
    border-radius: 16px;
    padding: 22px 24px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    position: relative;
    user-select: none;
}
.kpi-premium-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 28px -5px rgba(15, 23, 42, 0.12);
}
.kpi-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 14px;
}
.kpi-card-label {
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #64748B;
}
.kpi-icon-bubble {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    border: 1px solid transparent;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.card-metric-num {
    font-size: 27px;
    font-weight: 800;
    color: #0F172A;
    letter-spacing: -0.03em;
    margin-bottom: 6px;
    line-height: 1.2;
}
.kpi-card-footer {
    font-size: 12px;
    color: #64748B;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 14px;
    border-top: 1px solid #F1F5F9;
    padding-top: 12px;
}
.kpi-status-badge {
    font-size: 11.5px;
    font-weight: 700;
    border: 1px solid;
    padding: 2px 7px;
    border-radius: 5px;
    white-space: nowrap;
}

/* 9 Tabs Scroll Bar */
.tabs-scroll-wrapper {
    margin-bottom: 18px;
    border-bottom: 1px solid #E2E8F0;
    overflow-x: auto;
    scrollbar-width: thin;
}
.nav-tabs-bar {
    display: flex;
    gap: 6px;
    padding-bottom: 8px;
    min-width: max-content;
}
.status-tab-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 14px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    color: #64748B;
    text-decoration: none;
    background: transparent;
    transition: all 0.15s ease;
    border: 1px solid transparent;
}
.status-tab-btn:hover {
    color: #0F172A;
    background: #F1F5F9;
}
.tab-btn-active {
    color: #EA580C !important;
    background: #FFF7ED !important;
    border-color: #FFEDD5 !important;
    font-weight: 700 !important;
}
.tab-btn-badge {
    background: #E2E8F0;
    color: #475569;
    font-size: 11px;
    font-weight: 700;
    padding: 1px 7px;
    border-radius: 9999px;
    transition: all 0.15s;
}
.tab-btn-active .tab-btn-badge {
    background: #EA580C;
    color: #FFFFFF;
}

/* Filter Card & Controls */
.filter-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    padding: 12px 16px;
    margin-bottom: 18px;
}
.filter-form {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}
.filter-search-box {
    flex: 2;
    min-width: 220px;
    position: relative;
    display: flex;
    align-items: center;
}
.filter-search-box svg {
    position: absolute;
    left: 10px;
    pointer-events: none;
}
.filter-search-box input {
    width: 100%;
    height: 40px;
    padding: 0 36px 0 34px;
    border: 1.5px solid #CBD5E1;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 500;
    color: #1E293B;
    background: #FFFFFF;
    outline: none;
    transition: all 0.18s cubic-bezier(0.16, 1, 0.3, 1);
    box-sizing: border-box;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
}
.filter-search-box input:hover {
    border-color: #94A3B8;
}
.filter-search-box input:focus {
    border-color: #F97316;
    box-shadow: 0 0 0 3.5px rgba(249, 115, 22, 0.16);
}
.search-clear-btn {
    position: absolute;
    right: 9px;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: #E2E8F0;
    color: #64748B;
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    line-height: 1;
    cursor: pointer;
    transition: all 0.12s ease;
    padding: 0;
}
.search-clear-btn:hover {
    background: #CBD5E1;
    color: #0F172A;
}
.search-live-indicator {
    position: absolute;
    right: 32px;
    width: 12px;
    height: 12px;
    border: 2px solid #FFEDD5;
    border-top-color: #EA580C;
    border-radius: 50%;
    animation: liveSearchSpin 0.6s linear infinite;
    pointer-events: none;
}
@keyframes liveSearchSpin {
    to { transform: rotate(360deg); }
}

/* Premium Filter Dropdowns (Matching Products & Categories) */
.filter-select {
    flex: 1;
    min-width: 135px;
    height: 40px;
    padding: 0 32px 0 13px;
    border: 1.5px solid #CBD5E1;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 550;
    color: #1E293B;
    background-color: #FFFFFF;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%2364748B' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 11px center;
    background-size: 13px 13px;
    outline: none;
    cursor: pointer;
    appearance: none;
    -webkit-appearance: none;
    transition: all 0.18s cubic-bezier(0.16, 1, 0.3, 1);
    box-sizing: border-box;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
}
.filter-select:hover {
    border-color: #94A3B8;
    background-color: #F8FAFC;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%230F172A' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    box-shadow: 0 2px 5px rgba(15, 23, 42, 0.05);
}
.filter-select:focus {
    border-color: #F97316;
    background-color: #FFFFFF;
    box-shadow: 0 0 0 3.5px rgba(249, 115, 22, 0.16);
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%23EA580C' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
}

/* Active Highlight when filter is selected */
.filter-select.filter-active,
.filter-select:has(option:checked:not([value=""]):not([value="all"])) {
    border-color: #FDBA74 !important;
    background-color: #FFF7ED !important;
    color: #C2410C !important;
    font-weight: 700 !important;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%23EA580C' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E") !important;
    box-shadow: 0 1px 3px rgba(234, 88, 12, 0.12) !important;
}
.filter-select.filter-active:hover,
.filter-select:has(option:checked:not([value=""]):not([value="all"])):hover {
    border-color: #FB923C !important;
    background-color: #FFEDD5 !important;
    box-shadow: 0 2px 6px rgba(234, 88, 12, 0.18) !important;
}
.filter-select option {
    font-weight: 500;
    color: #0F172A;
    background-color: #FFFFFF;
    padding: 8px 12px;
}
.filter-select option:checked {
    font-weight: 700;
    color: #EA580C;
    background-color: #FFF7ED;
}
.select-narrow {
    min-width: 130px;
}

.filter-date-group {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.filter-date {
    height: 40px;
    padding: 0 11px;
    border: 1.5px solid #CBD5E1;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 550;
    color: #1E293B;
    background: #FFFFFF;
    outline: none;
    cursor: pointer;
    transition: all 0.18s cubic-bezier(0.16, 1, 0.3, 1);
    box-sizing: border-box;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
}
.filter-date:hover {
    border-color: #94A3B8;
    background-color: #F8FAFC;
    box-shadow: 0 2px 5px rgba(15, 23, 42, 0.05);
}
.filter-date:focus {
    border-color: #F97316;
    background-color: #FFFFFF;
    box-shadow: 0 0 0 3.5px rgba(249, 115, 22, 0.16);
}
.filter-date.filter-active {
    border-color: #FDBA74 !important;
    background-color: #FFF7ED !important;
    color: #C2410C !important;
    font-weight: 700 !important;
    box-shadow: 0 1px 3px rgba(234, 88, 12, 0.12) !important;
}
.filter-date.filter-active:hover {
    border-color: #FB923C !important;
    background-color: #FFEDD5 !important;
    box-shadow: 0 2px 6px rgba(234, 88, 12, 0.18) !important;
}
.date-sep {
    color: #94A3B8;
    font-size: 12px;
}
.btn-filter {
    padding: 7.5px 16px;
    background: #FFFFFF;
    border: 1.5px solid #CBD5E1;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 600;
    color: #334155;
    cursor: pointer;
    transition: all 0.15s;
}
.btn-filter:hover {
    background: #F8FAFC;
    color: #0F172A;
    border-color: #94A3B8;
}
.btn-reset {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 40px;
    padding: 0 16px;
    background: #FFFFFF;
    color: #334155;
    border: 1.5px solid #CBD5E1;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    transition: all 0.15s ease;
    white-space: nowrap;
    box-sizing: border-box;
}
.btn-reset:hover {
    background: #F8FAFC;
    color: #0F172A;
    border-color: #94A3B8;
}

/* Table Container */
.table-container-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
    overflow: hidden;
    transition: opacity 0.15s ease;
}
.table-responsive-box {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}
.orders-master-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
    text-align: left;
}
.orders-master-table thead th {
    background: #F8FAFC;
    color: #475569;
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    padding: 12px 14px;
    border-bottom: 1px solid #E2E8F0;
    white-space: nowrap;
}
.orders-master-table tbody tr {
    border-bottom: 1px solid #F1F5F9;
    transition: background 0.12s ease;
}
.orders-master-table tbody tr:hover {
    background: #F8FAFC;
}
.orders-master-table td {
    padding: 14px;
    vertical-align: middle;
}

/* Order ID Cell */
.order-id-cell {
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.order-number-link {
    font-family: monospace;
    font-size: 13.5px;
    font-weight: 700;
    color: #2563EB;
    text-decoration: none;
}
.order-number-link:hover { text-decoration: underline; }
.order-num-hint {
    font-size: 10.5px;
    color: #94A3B8;
}

/* Tracking Cell */
.tracking-badge-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #F0F9FF;
    border: 1px solid #BAE6FD;
    color: #0369A1;
    font-size: 11.5px;
    padding: 3px 8px;
    border-radius: 6px;
    white-space: nowrap;
    max-width: 180px;
    overflow: hidden;
    text-overflow: ellipsis;
}
.hyphen-empty {
    color: #94A3B8;
    font-size: 16px;
    font-weight: 700;
    padding-left: 6px;
}

/* Customer Column */
.customer-info-box {
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.customer-full-name {
    font-size: 13px;
    font-weight: 700;
    color: #0F172A;
}
.customer-sub-meta {
    font-size: 11px;
    color: #64748B;
    white-space: nowrap;
}

/* Address Column */
.address-info-box {
    max-width: 220px;
}
.address-line-text {
    font-size: 12px;
    color: #475569;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    line-height: 1.4;
}

/* Products Column */
.products-names-box {
    display: flex;
    flex-direction: column;
    gap: 3px;
    max-width: 240px;
}
.product-item-line {
    display: flex;
    align-items: center;
    gap: 4px;
    font-size: 12px;
    color: #1E293B;
}
.item-bullet { color: #94A3B8; font-size: 11px; }
.item-name-text {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    font-weight: 500;
}
.item-qty-tag {
    font-size: 11px;
    color: #64748B;
    font-weight: 700;
    flex-shrink: 0;
}
.more-items-tag {
    font-size: 11px;
    color: #2563EB;
    font-weight: 600;
    margin-left: 8px;
}

/* Total Column */
.total-count-pill {
    display: inline-flex;
    flex-direction: column;
    align-items: center;
    font-size: 12px;
    color: #334155;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    padding: 3px 8px;
    border-radius: 6px;
}
.qty-subtext { font-size: 10px; color: #64748B; }

/* Price Column */
.order-price-val {
    font-family: monospace;
    font-size: 14px;
    font-weight: 800;
    color: #0F172A;
}

/* Payment Chips */
.payment-badges-wrap { display: flex; flex-direction: column; gap: 4px; }
.pay-chip {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 8px;
    border-radius: 5px;
    width: fit-content;
    white-space: nowrap;
}
.chip-dot { width: 6px; height: 6px; border-radius: 50%; }

.pay-chip-paid { background: #ECFDF5; color: #059669; border: 1px solid #A7F3D0; }
.pay-chip-paid .chip-dot { background: #059669; }

.pay-chip-cod-unpaid { background: #FFFBEB; color: #D97706; border: 1px solid #FDE68A; }
.pay-chip-cod-unpaid .chip-dot { background: #D97706; }

.pay-chip-unpaid { background: #FEF3C7; color: #B45309; border: 1px solid #FDE68A; }
.pay-chip-unpaid .chip-dot { background: #B45309; }

.pay-chip-failed { background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; }
.pay-chip-failed .chip-dot { background: #DC2626; }

.pay-chip-refunded { background: #F5F3FF; color: #7C3AED; border: 1px solid #DDD6FE; }
.pay-chip-refunded .chip-dot { background: #7C3AED; }

/* Failure reason pill */
.failure-reason-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: #FEF2F2;
    border: 1px solid #FECACA;
    color: #DC2626;
    font-size: 11px;
    font-weight: 600;
    padding: 3px 8px;
    border-radius: 5px;
}

/* Date */
.order-date-text {
    font-size: 12px;
    color: #64748B;
    white-space: nowrap;
}

/* Lifecycle Dropdowns & Status Badges */
.status-lifecycle-dropdown {
    font-size: 12px;
    font-weight: 700;
    padding: 5px 8px;
    border-radius: 6px;
    outline: none;
    cursor: pointer;
    transition: all 0.15s ease;
}
.status-confirmed-select { background: #EFF6FF; border: 1px solid #BFDBFE; color: #1D4ED8; }
.status-processing-select { background: #F3E8FF; border: 1px solid #E9D5FF; color: #7E22CE; }
.status-shipped-select { background: #F0F9FF; border: 1px solid #BAE6FD; color: #0284C7; }
.status-delivered-select { background: #ECFDF5; border: 1px solid #A7F3D0; color: #047857; }
.status-returned-select { background: #FFF7ED; border: 1px solid #FED7AA; color: #C2410C; }

.status-static-badge {
    display: inline-flex;
    align-items: center;
    font-size: 11.5px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 9999px;
    white-space: nowrap;
}
.badge-confirmed  { background: #EFF6FF; color: #2563EB; border: 1px solid #BFDBFE; }
.badge-processing { background: #F3E8FF; color: #9333EA; border: 1px solid #E9D5FF; }
.badge-shipped    { background: #F0F9FF; color: #0284C7; border: 1px solid #BAE6FD; }
.badge-delivered  { background: #ECFDF5; color: #059669; border: 1px solid #A7F3D0; }
.badge-cancelled  { background: #FFF1F2; color: #E11D48; border: 1px solid #FECDD3; }
.badge-returned   { background: #FFF7ED; color: #EA580C; border: 1px solid #FFEDD5; }
.badge-refunded   { background: #F5F3FF; color: #7C3AED; border: 1px solid #DDD6FE; }
.badge-failed     { background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; }
.badge-pending    { background: #FFFBEB; color: #D97706; border: 1px solid #FDE68A; }

/* Actions Group */
.actions-icon-group {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    justify-content: flex-end;
}
.action-icon-btn {
    width: 30px;
    height: 30px;
    border-radius: 6px;
    background: #FFFFFF;
    border: 1px solid #CBD5E1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #475569;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.15s ease;
}
.action-icon-btn:hover {
    background: #F1F5F9;
    color: #0F172A;
    border-color: #94A3B8;
}
.btn-open-invoice:hover { background: #EFF6FF; color: #2563EB; border-color: #BFDBFE; }
.btn-print-invoice:hover { background: #ECFDF5; color: #059669; border-color: #A7F3D0; }
.btn-edit-tracking:hover { background: #F0F9FF; color: #0284C7; border-color: #BAE6FD; }
.btn-delete-row:hover { background: #FEF2F2; color: #DC2626; border-color: #FECACA; }

/* Empty Table State */
.empty-state-cell {
    padding: 60px 20px;
    text-align: center;
}
.empty-layout {
    display: flex;
    flex-direction: column;
    align-items: center;
    max-width: 360px;
    margin: 0 auto;
}
.empty-icon-circle {
    width: 58px;
    height: 58px;
    border-radius: 50%;
    background: #F1F5F9;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 14px;
}
.empty-heading {
    font-size: 16px;
    font-weight: 700;
    color: #0F172A;
    margin-bottom: 6px;
}
.empty-subtext {
    font-size: 13px;
    color: #64748B;
    line-height: 1.5;
    margin-bottom: 16px;
}
.btn-clear-table-filters {
    background: #FFFFFF;
    border: 1px solid #CBD5E1;
    color: #334155;
    padding: 6px 14px;
    border-radius: 6px;
    font-size: 12.5px;
    font-weight: 600;
    text-decoration: none;
    transition: background 0.15s;
}
.btn-clear-table-filters:hover { background: #F8FAFC; color: #0F172A; }

/* Pagination footer */
.orders-pagination-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px 20px;
    border-top: 1px solid #E2E8F0;
    flex-wrap: wrap;
    gap: 12px;
}
.pg-info-text { font-size: 12.5px; color: #64748B; }
.pg-info-text strong { color: #0F172A; }
.pg-controls-box { display: flex; align-items: center; gap: 5px; }
.pg-btn {
    padding: 5px 11px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    color: #475569;
    border: 1px solid #E2E8F0;
    background: #FFFFFF;
    transition: all 0.12s;
}
.pg-btn:hover { background: #F8FAFC; color: #0F172A; border-color: #CBD5E1; }
.pg-btn-active { background: #2563EB !important; border-color: #2563EB !important; color: #FFFFFF !important; }
.pg-dots { padding: 0 4px; color: #94A3B8; font-size: 12px; }

/* ========================================== */
/* MODALS BASE STYLES                         */
/* ========================================== */
.modal-backdrop-layer {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(15, 23, 42, 0.55);
    backdrop-filter: blur(4px);
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    animation: fadeInModal 0.15s ease-out;
}
@keyframes fadeInModal {
    from { opacity: 0; }
    to { opacity: 1; }
}

.modal-dialog-box {
    background: #FFFFFF;
    border-radius: 14px;
    box-shadow: 0 20px 40px -10px rgba(15, 23, 42, 0.2);
    width: 100%;
    max-height: 90vh;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    animation: slideUpModal 0.2s cubic-bezier(0.16, 1, 0.3, 1);
}
@keyframes slideUpModal {
    from { transform: translateY(16px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

.invoice-modal-dialog { max-width: 760px; }
.tracking-modal-dialog { max-width: 480px; }
.delete-modal-dialog { max-width: 440px; }

.modal-dialog-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 18px 24px;
    border-bottom: 1px solid #E2E8F0;
}
.modal-head-title-wrap {
    display: flex;
    align-items: center;
    gap: 12px;
}
.modal-icon-badge {
    width: 36px;
    height: 36px;
    border-radius: 9px;
    background: #EFF6FF;
    color: #2563EB;
    display: flex;
    align-items: center;
    justify-content: center;
}
.icon-badge-info { background: #F0F9FF; color: #0284C7; }
.icon-badge-danger { background: #FEF2F2; color: #DC2626; }

.modal-title {
    font-size: 16px;
    font-weight: 800;
    color: #0F172A;
    margin: 0;
}
.modal-subtitle {
    font-size: 12px;
    color: #64748B;
    margin: 0;
}
.btn-close-modal {
    background: transparent;
    border: none;
    font-size: 24px;
    line-height: 1;
    color: #94A3B8;
    cursor: pointer;
    transition: color 0.15s;
}
.btn-close-modal:hover { color: #0F172A; }

.modal-dialog-body {
    padding: 22px 24px;
    overflow-y: auto;
}
.modal-dialog-footer {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 10px;
    padding: 16px 24px;
    border-top: 1px solid #E2E8F0;
    background: #F8FAFC;
}

.btn-modal-secondary {
    background: #FFFFFF;
    border: 1px solid #CBD5E1;
    color: #334155;
    padding: 8px 16px;
    border-radius: 7px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.15s;
}
.btn-modal-secondary:hover { background: #F1F5F9; color: #0F172A; }

.btn-modal-primary {
    background: #2563EB;
    border: 1px solid #2563EB;
    color: #FFFFFF;
    padding: 8px 18px;
    border-radius: 7px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: background 0.15s;
}
.btn-modal-primary:hover { background: #1D4ED8; }

.btn-modal-danger {
    background: #DC2626;
    border: 1px solid #DC2626;
    color: #FFFFFF;
    padding: 8px 18px;
    border-radius: 7px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.15s;
}
.btn-modal-danger:hover { background: #B91C1C; }

/* Form inputs in tracking modal */
.form-group-field {
    margin-bottom: 16px;
}
.form-label {
    display: block;
    font-size: 12.5px;
    font-weight: 700;
    color: #334155;
    margin-bottom: 6px;
}
.form-text-input {
    width: 100%;
    padding: 8px 12px;
    border: 1px solid #CBD5E1;
    border-radius: 7px;
    font-size: 13px;
    color: #0F172A;
    outline: none;
    transition: border 0.15s;
}
.form-text-input:focus { border-color: #2563EB; }
.form-help-hint {
    display: block;
    font-size: 11px;
    color: #64748B;
    margin-top: 4px;
}
.quick-courier-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
    margin-top: 8px;
}
.chip-preset {
    background: #F1F5F9;
    border: 1px solid #E2E8F0;
    color: #475569;
    font-size: 11px;
    font-weight: 600;
    padding: 3px 8px;
    border-radius: 9999px;
    cursor: pointer;
    transition: all 0.12s;
}
.chip-preset:hover {
    background: #EFF6FF;
    border-color: #BFDBFE;
    color: #2563EB;
}

/* Delete disclaimer box */
.delete-disclaimer-box {
    background: #EFF6FF;
    border: 1px solid #BFDBFE;
    border-radius: 8px;
    padding: 12px 14px;
    font-size: 12px;
    color: #1E3A8A;
    display: flex;
    gap: 8px;
    align-items: flex-start;
    margin-top: 14px;
    line-height: 1.5;
}

/* Loading state */
.modal-loading-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 40px 0;
    gap: 12px;
    color: #64748B;
    font-size: 13px;
}
.spinner-circle {
    width: 28px;
    height: 28px;
    border: 3px solid #E2E8F0;
    border-top-color: #2563EB;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
}
@keyframes spin {
    to { transform: rotate(360deg); }
}

/* Toast Container */
.toast-stack-container {
    position: fixed;
    bottom: 24px;
    right: 24px;
    z-index: 10000;
    display: flex;
    flex-direction: column;
    gap: 8px;
    pointer-events: none;
}
.toast-item {
    pointer-events: auto;
    background: #0F172A;
    color: #FFFFFF;
    border-radius: 8px;
    padding: 10px 16px;
    font-size: 13px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.3);
    animation: toastIn 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    transition: opacity 0.2s, transform 0.2s;
}
.toast-item-success { border-left: 4px solid #10B981; }
.toast-item-error   { border-left: 4px solid #EF4444; }
@keyframes toastIn {
    from { transform: translateY(12px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

/* Row exit animation on delete / status transition */
.row-fade-out {
    opacity: 0;
    transform: translateX(20px);
    transition: all 0.25s ease-out;
}

/* ==========================================================================
   Mobile Table Scroll Hint & Responsive Engine (Matching Admin Products Page)
   ========================================================================== */
.mobile-table-scroll-hint {
    display: none;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 8px 12px;
    background: #FFF7ED;
    border-bottom: 1px solid #FFEDD5;
    color: #EA580C;
    font-size: 11.5px;
    font-weight: 700;
}

/* Tablet Landscape & Laptops (<= 1200px) */
@media (max-width: 1200px) {
    .top-cards-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
    }
}

/* Tablet Portrait & Large Mobile (<= 991px) */
@media (max-width: 991px) {
    .orders-revamp-page {
        padding: 4px 0 32px;
    }
    .top-cards-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
    }
    .kpi-premium-card {
        padding: 22px 24px;
    }
    .card-metric-num {
        font-size: 27px;
    }
}

/* Standard Mobile & Tablet (<= 768px) - Full Isolation Matching Products Page */
@media (max-width: 768px) {
    .orders-revamp-page {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        overflow-x: hidden !important;
        box-sizing: border-box !important;
        padding: 2px 0 28px !important;
    }
    .page-header-row {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
        margin-bottom: 16px;
    }
    .title-with-pill {
        flex-wrap: wrap;
        gap: 8px;
    }
    .main-page-title {
        font-size: 20px !important;
    }
    .main-page-desc {
        font-size: 12.5px !important;
        line-height: 1.45;
    }

    /* KPI Cards on Mobile - Single Column Layout with identical height to Dashboard cards */
    .top-cards-grid {
        grid-template-columns: 1fr !important;
        gap: 14px;
        margin-bottom: 18px;
    }
    .kpi-premium-card {
        padding: 22px 24px !important;
        border-radius: 16px !important;
    }
    .kpi-card-header {
        margin-bottom: 14px !important;
    }
    .kpi-card-label {
        font-size: 11.5px !important;
        font-weight: 700 !important;
    }
    .kpi-icon-bubble {
        width: 44px !important;
        height: 44px !important;
        border-radius: 12px !important;
    }
    .kpi-icon-bubble svg {
        width: 20px !important;
        height: 20px !important;
    }
    .card-metric-num {
        font-size: 27px !important;
        font-weight: 800 !important;
        margin-bottom: 6px !important;
        line-height: 1.2 !important;
    }
    .kpi-card-footer {
        margin-top: 14px !important;
        padding-top: 12px !important;
        font-size: 12px !important;
    }
    .kpi-status-badge {
        font-size: 11.5px !important;
        font-weight: 700 !important;
        padding: 2px 7px !important;
        border-radius: 5px !important;
    }

    /* Tabs Bar on Mobile */
    .tabs-scroll-wrapper {
        margin-bottom: 14px;
        -webkit-overflow-scrolling: touch;
        overscroll-behavior-x: contain;
    }
    .status-tab-btn {
        padding: 7px 11px;
        font-size: 12px;
        border-radius: 7px;
    }
    .tab-btn-badge {
        font-size: 10px;
        padding: 1px 6px;
    }

    /* Filter Card on Mobile */
    .filter-card {
        padding: 12px 12px;
        border-radius: 10px;
        margin-bottom: 14px;
    }
    .filter-form {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        width: 100%;
    }
    .filter-search-box {
        grid-column: 1 / -1;
        width: 100%;
        min-width: 0;
    }
    .filter-search-box input {
        height: 42px;
        font-size: 14px;
        padding-left: 34px;
        border-radius: 8px;
    }
    .filter-select {
        width: 100%;
        min-width: 0;
        height: 42px;
        font-size: 13px;
        border-radius: 8px;
        box-sizing: border-box;
    }
    .select-narrow {
        min-width: 0;
    }
    .filter-date-group {
        grid-column: 1 / -1;
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        align-items: center;
        gap: 6px;
        width: 100%;
    }
    .filter-date {
        width: 100%;
        height: 42px;
        font-size: 13px;
        box-sizing: border-box;
        border-radius: 8px;
    }
    .btn-reset {
        grid-column: 1 / -1;
        width: 100%;
        height: 40px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        justify-content: center;
    }

    /* Table Container & Isolated Touch Horizontal Scrolling */
    .table-container-card {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        overflow: hidden !important;
        box-sizing: border-box !important;
        border-radius: 10px;
    }
    .table-responsive-box {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        overflow-x: auto !important;
        overflow-y: hidden !important;
        -webkit-overflow-scrolling: touch !important;
        touch-action: pan-x pan-y !important;
        overscroll-behavior-x: contain !important;
        display: block !important;
    }
    .mobile-table-scroll-hint {
        display: flex;
    }
    .orders-master-table {
        min-width: 820px;
    }
    .orders-master-table thead th {
        padding: 10px 10px;
        font-size: 10.5px;
    }
    .orders-master-table td {
        padding: 10px 10px;
        font-size: 12px;
    }
    .actions-icon-group {
        gap: 5px;
    }
    .action-icon-btn {
        width: 32px;
        height: 32px;
        border-radius: 7px;
    }
    .action-icon-btn svg {
        width: 14px;
        height: 14px;
    }

    /* Pagination */
    .orders-pagination-bar {
        flex-direction: column;
        align-items: center;
        gap: 10px;
        padding: 12px;
        text-align: center;
    }
    .pg-controls-box {
        flex-wrap: wrap;
        justify-content: center;
    }
    .pg-btn {
        padding: 6px 12px;
        min-height: 38px;
        min-width: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12.5px;
        border-radius: 6px;
    }

    /* Modals Responsive */
    .modal-backdrop-layer {
        padding: 12px;
    }
    .modal-dialog-box {
        max-height: 94vh;
        border-radius: 12px;
    }
    .modal-dialog-head {
        padding: 14px 16px;
    }
    .modal-dialog-body {
        padding: 16px 14px;
    }
    .modal-dialog-footer {
        padding: 12px 16px;
        flex-wrap: wrap;
        gap: 8px;
    }
    .btn-modal-primary,
    .btn-modal-secondary,
    .btn-modal-danger {
        flex: 1;
        min-width: 110px;
        justify-content: center;
        height: 42px;
        font-size: 13.5px;
    }
}

/* Compact Mobile (<= 480px) */
@media (max-width: 480px) {
    .page-title, .main-page-title {
        font-size: 18px !important;
    }
    .top-cards-grid {
        grid-template-columns: 1fr !important;
        gap: 12px;
    }
    .kpi-premium-card {
        padding: 22px 24px !important;
        border-radius: 16px !important;
    }
    .card-metric-num {
        font-size: 27px !important;
    }
    .kpi-card-footer {
        font-size: 12px !important;
    }
    .kpi-status-badge {
        font-size: 11.5px !important;
        padding: 2px 7px !important;
    }
    /* iOS input auto-zoom prevention */
    .filter-search-box input,
    .filter-select,
    .filter-date,
    .form-text-input,
    .status-lifecycle-dropdown {
        font-size: 16px !important;
    }
    .filter-form {
        grid-template-columns: 1fr;
        gap: 8px;
    }
    .orders-master-table {
        min-width: 800px;
    }
}

/* Ultra Small / Foldable (<= 340px) */
@media (max-width: 340px) {
    .top-cards-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<!-- ========================================== -->
<!-- JAVASCRIPT LOGIC                           -->
<!-- ========================================== -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const baseUrl = window.TechStoreBaseUrl || '';
    let activeDeleteOrderId = null;

    // Toast Dispatcher
    function showToast(message, type = 'success') {
        const container = document.getElementById('admin-toast-container');
        if (!container) return;

        const toast = document.createElement('div');
        toast.className = `toast-item toast-item-${type}`;
        
        const iconSvg = type === 'success'
            ? `<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>`
            : `<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#EF4444" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>`;

        toast.innerHTML = `${iconSvg} <span>${message}</span>`;
        container.appendChild(toast);

        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(8px)';
            setTimeout(() => toast.remove(), 250);
        }, 3200);
    }

    // Modal Helpers
    function openModal(id) {
        const m = document.getElementById(id);
        if (m) m.style.display = 'flex';
    }
    function closeModal(id) {
        const m = document.getElementById(id);
        if (m) m.style.display = 'none';
    }

    // --- Unsaved Changes Dirty State Tracking for Orders Modals ---
    let isTrackingFormSubmitting = false;
    let initialTrackingSnapshot = null;
    let isRefundFormSubmitting = false;
    let initialRefundSnapshot = null;

    function serializeTrackingState() {
        return JSON.stringify({
            courier: (document.getElementById('track-courier-input')?.value || '').trim(),
            tracking: (document.getElementById('track-code-input')?.value || '').trim()
        });
    }

    function isTrackingDirty() {
        const modal = document.getElementById('tracking-modal-overlay');
        if (!modal || modal.style.display === 'none' || modal.style.display === '') return false;
        if (isTrackingFormSubmitting) return false;
        if (initialTrackingSnapshot === null) return false;
        return serializeTrackingState() !== initialTrackingSnapshot;
    }

    function updateTrackingDirtyBadge() {
        const badge = document.getElementById('tracking-dirty-badge');
        if (!badge) return;
        badge.style.display = isTrackingDirty() ? 'inline-flex' : 'none';
    }

    function forceCloseTrackingModal() {
        closeModal('tracking-modal-overlay');
        initialTrackingSnapshot = null;
        isTrackingFormSubmitting = false;
        updateTrackingDirtyBadge();
    }

    function requestCloseTrackingModal() {
        const modal = document.getElementById('tracking-modal-overlay');
        if (!modal || modal.style.display === 'none' || modal.style.display === '') return;

        if (!isTrackingDirty()) {
            forceCloseTrackingModal();
            return;
        }

        if (window.AdminConfirm) {
            window.AdminConfirm({
                title: 'Discard Tracking Changes?',
                message: 'You have entered courier tracking information that has not been saved. If you close now, your edits will be discarded.',
                confirmText: 'Yes, Discard Changes',
                cancelText: 'Keep Editing',
                type: 'warning'
            }).then(function(confirmed) {
                if (confirmed) forceCloseTrackingModal();
            });
        } else {
            if (confirm('Discard tracking changes?')) forceCloseTrackingModal();
        }
    }

    function serializeRefundState() {
        const fileInput = document.getElementById('rf-proof-image-input');
        return JSON.stringify({
            txnId: (document.getElementById('rf-transaction-id-input')?.value || '').trim(),
            amount: (document.getElementById('rf-amount-input')?.value || '').trim(),
            date: (document.getElementById('rf-date-input')?.value || '').trim(),
            hasFile: fileInput && fileInput.files && fileInput.files.length > 0 ? fileInput.files[0].name : ''
        });
    }

    function isRefundDirty() {
        const modal = document.getElementById('refund-proof-modal-overlay');
        if (!modal || modal.style.display === 'none' || modal.style.display === '') return false;
        if (isRefundFormSubmitting) return false;
        if (initialRefundSnapshot === null) return false;
        return serializeRefundState() !== initialRefundSnapshot;
    }

    function updateRefundDirtyBadge() {
        const badge = document.getElementById('rf-dirty-badge');
        if (!badge) return;
        badge.style.display = isRefundDirty() ? 'inline-flex' : 'none';
    }

    function forceCloseRefundModal() {
        closeModal('refund-proof-modal-overlay');
        initialRefundSnapshot = null;
        isRefundFormSubmitting = false;
        updateRefundDirtyBadge();
    }

    function requestCloseRefundModal() {
        const modal = document.getElementById('refund-proof-modal-overlay');
        if (!modal || modal.style.display === 'none' || modal.style.display === '') return;

        if (!isRefundDirty()) {
            forceCloseRefundModal();
            return;
        }

        if (window.AdminConfirm) {
            window.AdminConfirm({
                title: 'Discard Refund Proof Changes?',
                message: 'You have entered refund proof details that have not been saved. If you close now, your edits will be lost.',
                confirmText: 'Yes, Discard Changes',
                cancelText: 'Keep Editing',
                type: 'warning'
            }).then(function(confirmed) {
                if (confirmed) forceCloseRefundModal();
            });
        } else {
            if (confirm('Discard refund proof changes?')) forceCloseRefundModal();
        }
    }

    // Close on backdrop click with dirty protection
    document.querySelectorAll('.modal-backdrop-layer').forEach(layer => {
        layer.addEventListener('click', function (e) {
            if (e.target === layer) {
                if (layer.id === 'tracking-modal-overlay') {
                    requestCloseTrackingModal();
                } else if (layer.id === 'refund-proof-modal-overlay') {
                    requestCloseRefundModal();
                } else {
                    layer.style.display = 'none';
                }
            }
        });
    });

    // Close buttons wired to confirmation
    document.getElementById('btn-close-inv-modal')?.addEventListener('click', () => closeModal('invoice-modal-overlay'));
    document.getElementById('btn-dismiss-inv-modal')?.addEventListener('click', () => closeModal('invoice-modal-overlay'));
    document.getElementById('btn-close-tracking-modal')?.addEventListener('click', requestCloseTrackingModal);
    document.getElementById('btn-dismiss-tracking-modal')?.addEventListener('click', requestCloseTrackingModal);
    document.getElementById('btn-close-rf-modal')?.addEventListener('click', requestCloseRefundModal);
    document.getElementById('btn-dismiss-rf-modal')?.addEventListener('click', requestCloseRefundModal);

    // Monitor input changes
    const trackFormEl = document.getElementById('tracking-form-element');
    if (trackFormEl) {
        trackFormEl.addEventListener('input', updateTrackingDirtyBadge);
        trackFormEl.addEventListener('change', updateTrackingDirtyBadge);
    }
    const rfFormEl = document.getElementById('refund-proof-form-element');
    if (rfFormEl) {
        rfFormEl.addEventListener('input', updateRefundDirtyBadge);
        rfFormEl.addEventListener('change', updateRefundDirtyBadge);
    }

    // Quick courier chip presets
    document.querySelectorAll('.quick-courier-chips .chip-preset').forEach(chip => {
        chip.addEventListener('click', function() {
            const preset = this.dataset.preset;
            const input = document.getElementById('track-courier-input');
            if (input && preset) {
                input.value = preset;
                updateTrackingDirtyBadge();
            }
        });
    });

    // Tracking Form Submit
    trackFormEl?.addEventListener('submit', async function(e) {
        e.preventDefault();
        const saveBtn = document.getElementById('btn-save-tracking');
        const orderId = document.getElementById('track-order-id-input')?.value;
        const courier = (document.getElementById('track-courier-input')?.value || '').trim();
        const tracking = (document.getElementById('track-code-input')?.value || '').trim();
        if (!orderId) return;

        try {
            saveBtn.disabled = true;
            saveBtn.textContent = 'Saving...';
            const response = await fetch(`${baseUrl}/admin/orders/${orderId}/tracking`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: new URLSearchParams({
                    '_csrf_token': csrfToken,
                    'order_id': orderId,
                    'courier_name': courier,
                    'tracking_code': tracking
                })
            });
            const data = await response.json();
            if (data.success) {
                showToast(data.message || 'Tracking updated successfully!', 'success');
                isTrackingFormSubmitting = true;
                forceCloseTrackingModal();
                // Update tracking info in row
                const trackingCell = document.querySelector(`#order-row-${orderId} .col-tracking`) || document.querySelector(`#order-row-${orderId} [data-col="tracking"]`);
                if (trackingCell) {
                    trackingCell.textContent = data.display_tracking || '-';
                }
                const editBtn = document.querySelector(`.btn-edit-tracking[data-order-id="${orderId}"]`);
                if (editBtn) {
                    editBtn.dataset.courier = courier;
                    editBtn.dataset.tracking = tracking;
                }
            } else {
                showToast(data.message || 'Failed to update tracking.', 'error');
            }
        } catch(err) {
            console.error(err);
            showToast('Network error while saving tracking.', 'error');
        } finally {
            saveBtn.disabled = false;
            saveBtn.textContent = 'Save Tracking Details';
        }
    });

    // Keydown escape key handler
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const trModal = document.getElementById('tracking-modal-overlay');
            if (trModal && trModal.style.display !== 'none' && trModal.style.display !== '') {
                requestCloseTrackingModal();
            }
            const rfModal = document.getElementById('refund-proof-modal-overlay');
            if (rfModal && rfModal.style.display !== 'none' && rfModal.style.display !== '') {
                requestCloseRefundModal();
            }
            const invModal = document.getElementById('invoice-modal-overlay');
            if (invModal && invModal.style.display !== 'none' && invModal.style.display !== '') {
                closeModal('invoice-modal-overlay');
            }
            const retModal = document.getElementById('return-reason-modal-overlay');
            if (retModal && retModal.style.display !== 'none' && retModal.style.display !== '') {
                closeModal('return-reason-modal-overlay');
            }
        }
    });

    // Tab close / reload protection
    window.addEventListener('beforeunload', function(e) {
        if ((isTrackingDirty() || isRefundDirty()) && !isTrackingFormSubmitting && !isRefundFormSubmitting) {
            e.preventDefault();
            e.returnValue = '';
            return '';
        }
    });

    // Link click interceptor
    document.addEventListener('click', function(e) {
        if ((!isTrackingDirty() && !isRefundDirty()) || isTrackingFormSubmitting || isRefundFormSubmitting) return;

        const link = e.target.closest('a');
        if (!link) return;

        const href = link.getAttribute('href');
        if (!href || href.startsWith('#') || href.startsWith('javascript:')) return;
        if (link.getAttribute('target') === '_blank') return;

        const targetUrl = link.href;
        if (!targetUrl || targetUrl === window.location.href) return;

        e.preventDefault();
        e.stopPropagation();

        const title = isTrackingDirty() ? 'Discard Tracking Changes?' : 'Discard Refund Proof Changes?';
        const message = isTrackingDirty()
            ? 'You have unsaved tracking information. If you leave this page, your edits will be discarded.'
            : 'You have entered refund proof details without saving. If you leave now, your changes will be lost.';

        if (window.AdminConfirm) {
            window.AdminConfirm({
                title: title,
                message: message,
                confirmText: 'Leave Page',
                cancelText: 'Stay Here',
                type: 'warning'
            }).then(function(confirmed) {
                if (confirmed) {
                    isTrackingFormSubmitting = true;
                    isRefundFormSubmitting = true;
                    window.location.href = targetUrl;
                }
            });
        } else {
            if (confirm(message)) {
                isTrackingFormSubmitting = true;
                isRefundFormSubmitting = true;
                window.location.href = targetUrl;
            }
        }
    }, true);

    // ==============================================
    // TABLE ACTIONS BINDER (Called on load & post-AJAX)
    // ==============================================
    function bindTableActions() {
        // 1. STATUS LIFECYCLE DROPDOWN TRANSITIONS (AJAX)
        document.querySelectorAll('.status-lifecycle-dropdown').forEach(select => {
        select.addEventListener('change', async function () {
            const orderId = this.dataset.orderId;
            const currentStatus = this.dataset.current;
            const targetStatus = this.value;

            if (targetStatus === currentStatus) return;

            const confirmMsg = `Are you sure you want to transition order #${orderId} from ${currentStatus.toUpperCase()} to ${targetStatus.toUpperCase()}?`;
            const ok = await window.AdminConfirm({
                title: 'Update Order Status',
                message: confirmMsg,
                confirmText: 'Yes, Update',
                type: 'warning'
            });
            if (!ok) {
                this.value = currentStatus;
                return;
            }

            try {
                this.disabled = true;
                const response = await fetch(`${baseUrl}/admin/orders/${orderId}/status`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: new URLSearchParams({
                        '_csrf_token': csrfToken,
                        'order_id': orderId,
                        'order_status': targetStatus,
                        'status_notes': `Status transitioned to ${targetStatus} from admin orders dashboard`
                    })
                });

                const data = await response.json();

                if (data.success) {
                    showToast(`Order status updated to ${targetStatus.toUpperCase()}`, 'success');

                    // Smoothly remove row from current tab view if it's filtered
                    const currentTabFilter = '<?= $currentStatus ?>';
                    const row = document.getElementById(`order-row-${orderId}`);
                    if (row && currentTabFilter !== 'all') {
                        row.classList.add('row-fade-out');
                        setTimeout(() => {
                            row.remove();
                            // Update tab counts
                            const curTabBadge = document.getElementById(`tab-badge-${currentTabFilter}`);
                            if (curTabBadge) {
                                const currentCount = parseInt(curTabBadge.textContent) || 0;
                                curTabBadge.textContent = Math.max(0, currentCount - 1);
                            }
                            const tgtTabBadge = document.getElementById(`tab-badge-${targetStatus}`);
                            if (tgtTabBadge) {
                                const tgtCount = parseInt(tgtTabBadge.textContent) || 0;
                                tgtTabBadge.textContent = tgtCount + 1;
                            }
                        }, 250);
                    }
                } else {
                    showToast(data.message || 'Failed to update order status.', 'error');
                    this.value = currentStatus;
                }
            } catch (err) {
                console.error(err);
                showToast('Network error while updating status.', 'error');
                this.value = currentStatus;
            } finally {
                this.disabled = false;
            }
        });
    });

    // ==============================================
    // 2. EYE ICON: QUICK INVOICE PREVIEW MODAL
    // ==============================================
    document.querySelectorAll('.btn-open-invoice').forEach(btn => {
        btn.addEventListener('click', async function () {
            const orderId = this.dataset.orderId;
            const contentArea = document.getElementById('invoice-modal-content-area');
            const titleEl = document.getElementById('inv-modal-order-number');
            const printBtn = document.getElementById('btn-print-from-modal');

            if (printBtn) {
                printBtn.href = `${baseUrl}/admin/orders/${orderId}/invoice?print=1`;
            }

            contentArea.innerHTML = `
                <div class="modal-loading-state">
                    <div class="spinner-circle"></div>
                    <p>Loading invoice details...</p>
                </div>
            `;
            openModal('invoice-modal-overlay');

            try {
                const response = await fetch(`${baseUrl}/admin/orders/${orderId}/invoice-data`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();

                if (data.success && data.order) {
                    const ord = data.order;
                    titleEl.textContent = `Invoice #${ord.order_number || ord.id}`;

                    let itemsRowsHtml = '';
                    if (ord.items && ord.items.length > 0) {
                        ord.items.forEach((it, idx) => {
                            const lineTotal = (parseFloat(it.price) * parseInt(it.quantity)).toFixed(2);
                            itemsRowsHtml += `
                                <tr style="border-bottom: 1px solid #F1F5F9; font-size: 13px;">
                                    <td style="padding: 10px 8px; color: #94A3B8; text-align: center;">${idx + 1}</td>
                                    <td style="padding: 10px 8px;">
                                        <strong>${escapeHtml(it.product_name)}</strong>
                                        ${it.sku ? `<div style="font-size: 11px; color: #64748B; font-family: monospace;">SKU: ${escapeHtml(it.sku)}</div>` : ''}
                                    </td>
                                    <td style="padding: 10px 8px; text-align: center;">${it.quantity}</td>
                                    <td style="padding: 10px 8px; text-align: right; font-family: monospace;">৳${parseFloat(it.price).toFixed(2)}</td>
                                    <td style="padding: 10px 8px; text-align: right; font-weight: 700; font-family: monospace;">৳${lineTotal}</td>
                                </tr>
                            `;
                        });
                    } else {
                        itemsRowsHtml = `<tr><td colspan="5" style="text-align: center; color: #94A3B8; padding: 16px;">No items recorded.</td></tr>`;
                    }

                    const subtotal = parseFloat(ord.subtotal || 0).toFixed(2);
                    const discount = parseFloat(ord.discount_amount || 0).toFixed(2);
                    const shipping = parseFloat(ord.shipping_cost || 0).toFixed(2);
                    const total = parseFloat(ord.total_amount || 0).toFixed(2);

                    contentArea.innerHTML = `
                        <div style="font-size: 13px; color: #1E293B;">
                            <!-- Header Grid -->
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 16px; margin-bottom: 20px;">
                                <div>
                                    <span style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Customer & Delivery</span>
                                    <div style="font-weight: 700; font-size: 14px; margin-top: 4px;">${escapeHtml(ord.customer_name || 'Customer')}</div>
                                    <div style="font-size: 12px; color: #475569; margin-top: 2px;">
                                        📞 ${escapeHtml(ord.customer_phone || 'N/A')}<br>
                                        📍 ${escapeHtml(ord.shipping_address || '')}, ${escapeHtml(ord.shipping_district || 'Dhaka')}
                                    </div>
                                </div>
                                <div>
                                    <span style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Order & Logistics</span>
                                    <div style="font-size: 12px; color: #475569; margin-top: 4px; line-height: 1.6;">
                                        <strong>Date:</strong> ${escapeHtml(ord.placed_at || ord.created_at || '')}<br>
                                        <strong>Payment:</strong> <span style="text-transform: uppercase; font-weight: 700;">${escapeHtml(ord.payment_method || 'Online')} (${escapeHtml(ord.payment_status || 'Pending')})</span><br>
                                        <strong>Courier:</strong> ${escapeHtml(ord.courier_name || '-')} ${ord.tracking_code ? `(${escapeHtml(ord.tracking_code)})` : ''}
                                    </div>
                                </div>
                            </div>

                            <!-- Items Table -->
                            <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
                                <thead>
                                    <tr style="border-bottom: 2px solid #E2E8F0; text-align: left; font-size: 11.5px; text-transform: uppercase; color: #64748B;">
                                        <th style="padding: 8px; text-align: center; width: 36px;">#</th>
                                        <th style="padding: 8px;">Product</th>
                                        <th style="padding: 8px; text-align: center; width: 60px;">Qty</th>
                                        <th style="padding: 8px; text-align: right; width: 100px;">Price</th>
                                        <th style="padding: 8px; text-align: right; width: 110px;">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${itemsRowsHtml}
                                </tbody>
                            </table>

                            <!-- Summary -->
                            <div style="display: flex; justify-content: flex-end;">
                                <table style="width: 260px; font-size: 13px; line-height: 1.8;">
                                    <tr>
                                        <td style="color: #64748B;">Subtotal:</td>
                                        <td style="text-align: right; font-family: monospace;">৳${subtotal}</td>
                                    </tr>
                                    ${parseFloat(discount) > 0 ? `
                                        <tr>
                                            <td style="color: #059669;">Discount:</td>
                                            <td style="text-align: right; color: #059669; font-family: monospace;">-৳${discount}</td>
                                        </tr>
                                    ` : ''}
                                    <tr>
                                        <td style="color: #64748B;">Delivery Fee:</td>
                                        <td style="text-align: right; font-family: monospace;">৳${shipping}</td>
                                    </tr>
                                    <tr style="border-top: 2px solid #E2E8F0; font-weight: 800; font-size: 15px;">
                                        <td style="padding-top: 6px;">Grand Total:</td>
                                        <td style="padding-top: 6px; text-align: right; color: #2563EB; font-family: monospace;">৳${total}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    `;
                } else {
                    contentArea.innerHTML = `<p style="color: #DC2626; text-align: center; padding: 20px;">Failed to load order invoice details.</p>`;
                }
            } catch (err) {
                console.error(err);
                contentArea.innerHTML = `<p style="color: #DC2626; text-align: center; padding: 20px;">Network error loading invoice data.</p>`;
            }
        });
    });

    // ==============================================
    // 3. EDIT COURIER TRACKING MODAL
    // ==============================================
    document.querySelectorAll('.btn-edit-tracking').forEach(btn => {
        btn.addEventListener('click', function () {
            const orderId = this.dataset.orderId;
            const orderNum = this.dataset.orderNumber;
            const courier = this.dataset.courier || '';
            const tracking = this.dataset.tracking || '';

            document.getElementById('track-order-id-input').value = orderId;
            document.getElementById('track-courier-input').value = courier;
            document.getElementById('track-code-input').value = tracking;
            document.getElementById('tracking-modal-order-tag').textContent = `Order #${orderNum}`;

            isTrackingFormSubmitting = false;
            openModal('tracking-modal-overlay');
            setTimeout(function() {
                initialTrackingSnapshot = serializeTrackingState();
                updateTrackingDirtyBadge();
            }, 60);
        });
    });

    // 4. Refund Proof Modal Buttons
    document.querySelectorAll('.btn-refund-proof').forEach(btn => {
        btn.addEventListener('click', async function () {
            const orderId = this.dataset.orderId;
            const orderNum = this.dataset.orderNumber;
            const amount = this.dataset.amount;
            const hasProof = this.classList.contains('has-proof');

            document.getElementById('rf-order-id-input').value = orderId;
            document.getElementById('rf-modal-order-tag').textContent = `Order #${orderNum}`;
            document.getElementById('rf-amount-input').value = parseFloat(amount || 0).toFixed(2);
            document.getElementById('rf-date-input').value = new Date().toISOString().split('T')[0];
            document.getElementById('rf-transaction-id-input').value = '';
            document.getElementById('rf-proof-image-input').value = '';
            const previewBox = document.getElementById('rf-current-proof-preview');
            previewBox.style.display = 'none';
            previewBox.innerHTML = '';
            
            document.getElementById('rf-modal-title').textContent = hasProof ? 'Edit Refund Proof Record' : 'Refund Proof Record';
            document.getElementById('btn-save-rf-proof').querySelector('span').textContent = hasProof ? 'Update Refund Proof' : 'Save Refund Proof';

            isRefundFormSubmitting = false;
            openModal('refund-proof-modal-overlay');
            initialRefundSnapshot = serializeRefundState();
            updateRefundDirtyBadge();

            try {
                const res = await fetch(`${baseUrl}/admin/orders/${orderId}/refund-proof`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                });
                const data = await res.json();
                if (data.success && data.proof) {
                    const p = data.proof;
                    if (p.transaction_id) document.getElementById('rf-transaction-id-input').value = p.transaction_id;
                    if (p.amount) document.getElementById('rf-amount-input').value = parseFloat(p.amount).toFixed(2);
                    if (p.refund_date) document.getElementById('rf-date-input').value = p.refund_date;
                    if (p.proof_image) {
                        previewBox.style.display = 'block';
                        previewBox.innerHTML = `<a href="${p.proof_image}" target="_blank" style="display: inline-flex; align-items: center; gap: 6px; font-size: 12px; color: #2563EB; font-weight: 600; text-decoration: underline;">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                            View Uploaded Voucher / Screenshot
                        </a>`;
                    }
                    document.getElementById('rf-modal-title').textContent = 'Edit Refund Proof Record';
                    document.getElementById('btn-save-rf-proof').querySelector('span').textContent = 'Update Refund Proof';

                    // Update button icon & hover title
                    btn.classList.add('has-proof');
                    btn.setAttribute('title', 'Edit Proof');
                    btn.style.color = '#2563EB';
                    btn.style.background = '#EFF6FF';
                    btn.style.borderColor = '#BFDBFE';
                    btn.innerHTML = `
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                        </svg>
                    `;
                }
            } catch (e) {
                console.error('Failed to load existing refund proof:', e);
            } finally {
                initialRefundSnapshot = serializeRefundState();
                updateRefundDirtyBadge();
            }
        });
    });

    // 5. Customer Return Reason Modal Buttons
    document.querySelectorAll('.btn-view-return-reason').forEach(btn => {
        btn.addEventListener('click', async function () {
            const orderId = this.dataset.orderId;
            const orderNum = this.dataset.orderNumber;
            document.getElementById('return-reason-modal-order-tag').textContent = `Order #${orderNum}`;
            document.getElementById('return-reason-modal-text').textContent = 'Loading return reason...';
            document.getElementById('return-reason-modal-customer').textContent = 'Loading...';
            document.getElementById('return-reason-modal-delivered-at').textContent = '-';
            document.getElementById('return-reason-modal-requested-at').textContent = '-';

            openModal('return-reason-modal-overlay');

            try {
                const res = await fetch(`${baseUrl}/admin/orders/${orderId}/return-reason`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                });
                const data = await res.json();
                if (data.success && data.order) {
                    const ord = data.order;
                    document.getElementById('return-reason-modal-text').textContent = ord.return_reason || 'No return description entered.';
                    document.getElementById('return-reason-modal-customer').textContent = ord.customer_name || 'Customer';
                    document.getElementById('return-reason-modal-delivered-at').textContent = ord.delivered_at || 'Delivered';
                    document.getElementById('return-reason-modal-requested-at').textContent = ord.return_requested_at || 'Recently';
                }
            } catch (e) {
                document.getElementById('return-reason-modal-text').textContent = 'Failed to load return reason.';
            }
        });
    });

    // 6. Pagination AJAX links
    document.querySelectorAll('#orders-table-container .orders-pagination-bar a').forEach(a => {
        a.onclick = function (e) {
            e.preventDefault();
            performLiveFilter(this.href);
        };
    });
}

    // Modal Dismiss Handlers
    document.getElementById('btn-close-rf-modal')?.addEventListener('click', () => closeModal('refund-proof-modal-overlay'));
    document.getElementById('btn-dismiss-rf-modal')?.addEventListener('click', () => closeModal('refund-proof-modal-overlay'));
    document.getElementById('btn-close-return-reason-modal')?.addEventListener('click', () => closeModal('return-reason-modal-overlay'));
    document.getElementById('btn-dismiss-return-reason-modal')?.addEventListener('click', () => closeModal('return-reason-modal-overlay'));

    // Submit Refund Proof Form Handler
    document.getElementById('refund-proof-form-element')?.addEventListener('submit', async function (e) {
        e.preventDefault();
        const saveBtn = document.getElementById('btn-save-rf-proof');
        const formData = new FormData(this);
        formData.append('_csrf_token', csrfToken);
        const orderId = document.getElementById('rf-order-id-input')?.value;

        try {
            saveBtn.disabled = true;
            saveBtn.querySelector('span').textContent = 'Saving Proof...';

            const response = await fetch(`${baseUrl}/admin/orders/refund-proof`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: formData
            });

            const data = await response.json();
            if (data.success) {
                showToast(data.message || 'Refund proof saved successfully!', 'success');
                isRefundFormSubmitting = true;
                forceCloseRefundModal();

                // Update button on row: change icon to edit document and hover text to Edit Proof
                if (orderId) {
                    const proofBtn = document.querySelector(`.btn-refund-proof[data-order-id="${orderId}"]`);
                    if (proofBtn) {
                        proofBtn.classList.add('has-proof');
                        proofBtn.setAttribute('title', 'Edit Proof');
                        proofBtn.style.color = '#2563EB';
                        proofBtn.style.background = '#EFF6FF';
                        proofBtn.style.borderColor = '#BFDBFE';
                        proofBtn.innerHTML = `
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                            </svg>
                        `;
                    }
                }
            } else {
                showToast(data.message || 'Failed to save refund proof.', 'error');
            }
        } catch (err) {
            console.error(err);
            showToast('Network error while saving refund proof.', 'error');
        } finally {
            saveBtn.disabled = false;
            saveBtn.querySelector('span').textContent = 'Save Refund Proof';
        }
    });

    // ==============================================
    // 5. LIVE AJAX FILTERING ENGINE (ZERO RELOAD / NEVER UNFOCUS)
    // ==============================================
    const filterForm = document.getElementById('admin-orders-filter-form');
    const searchInput = document.getElementById('order-search-input');
    const clearBtn = document.getElementById('search-clear-btn');
    const liveIndicator = document.getElementById('search-live-indicator');
    const tableContainer = document.getElementById('orders-table-container');
    const resetBtn = document.getElementById('btn-reset-filters') || document.querySelector('.btn-reset');

    let searchTimer = null;
    let abortCtrl = null;

    function updateClearButton() {
        if (clearBtn && searchInput) {
            clearBtn.style.display = searchInput.value.trim().length > 0 ? 'flex' : 'none';
        }
    }

    function updateResetButtonVisibility() {
        const activeResetBtn = document.getElementById('btn-reset-filters') || resetBtn;
        if (!activeResetBtn || !filterForm) return;

        let hasFilters = false;
        const checkData = new FormData(filterForm);
        for (const [k, v] of checkData.entries()) {
            if (k === 'status') continue;
            const sv = String(v).trim();
            if (sv !== '' && sv !== 'all') {
                hasFilters = true;
                break;
            }
        }
        activeResetBtn.style.display = hasFilters ? 'inline-block' : 'none';
    }

    function performLiveFilter(targetUrl) {
        if (!filterForm || !tableContainer) return;

        if (!targetUrl) {
            const formData = new FormData(filterForm);
            const params = new URLSearchParams();
            for (const [key, val] of formData.entries()) {
                const sVal = String(val).trim();
                if (sVal !== '' && sVal !== 'all') {
                    params.append(key, sVal);
                }
            }
            const baseUrl = filterForm.getAttribute('action') || window.location.pathname;
            targetUrl = baseUrl + (params.toString() ? '?' + params.toString() : '');
        }

        if (abortCtrl) {
            abortCtrl.abort();
        }
        abortCtrl = new AbortController();

        if (liveIndicator) liveIndicator.style.display = 'inline-block';
        if (tableContainer) tableContainer.style.opacity = '0.55';

        fetch(targetUrl, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            signal: abortCtrl.signal
        })
        .then(res => {
            if (!res.ok) throw new Error('Network error: ' + res.status);
            return res.text();
        })
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');

            // 1. Update Table Container
            const newTable = doc.getElementById('orders-table-container');
            if (newTable && tableContainer) {
                tableContainer.innerHTML = newTable.innerHTML;
            }

            // 2. Update Header Total Bubble
            const newTotalBubble = doc.getElementById('header-total-bubble');
            const curTotalBubble = document.getElementById('header-total-bubble');
            if (newTotalBubble && curTotalBubble) {
                curTotalBubble.innerHTML = newTotalBubble.innerHTML;
            }

            // 3. Update top KPI cards
            const newKpis = doc.querySelector('.top-cards-grid');
            const curKpis = document.querySelector('.top-cards-grid');
            if (newKpis && curKpis) {
                curKpis.innerHTML = newKpis.innerHTML;
            }

            // 4. Update tab badges & active states
            doc.querySelectorAll('.status-tab-btn').forEach(newTab => {
                const tabKey = newTab.dataset.tab;
                const curTab = document.querySelector(`.status-tab-btn[data-tab="${tabKey}"]`);
                if (curTab) {
                    if (newTab.classList.contains('tab-btn-active')) {
                        curTab.classList.add('tab-btn-active');
                    } else {
                        curTab.classList.remove('tab-btn-active');
                    }
                    const newBadge = newTab.querySelector('.tab-btn-badge');
                    const curBadge = curTab.querySelector('.tab-btn-badge');
                    if (newBadge && curBadge) {
                        curBadge.textContent = newBadge.textContent;
                    }
                }
            });

            // 5. Update hidden status in filterForm
            const newStatusInput = doc.querySelector('#admin-orders-filter-form input[name="status"]');
            const curStatusInput = filterForm.querySelector('input[name="status"]');
            if (newStatusInput && curStatusInput) {
                curStatusInput.value = newStatusInput.value;
            }

            // 6. Update Reset Button href and visibility
            const newReset = doc.getElementById('btn-reset-filters');
            const curReset = document.getElementById('btn-reset-filters');
            if (newReset && curReset) {
                curReset.setAttribute('href', newReset.getAttribute('href'));
            }
            updateResetButtonVisibility();

            // 7. Update browser URL history seamlessly without reload
            window.history.replaceState({}, '', targetUrl);

            // 8. Re-bind action handlers for newly rendered table rows
            bindTableActions();
        })
        .catch(err => {
            if (err.name !== 'AbortError') {
                console.error('Orders filter error:', err);
            }
        })
        .finally(() => {
            if (liveIndicator) liveIndicator.style.display = 'none';
            if (tableContainer) tableContainer.style.opacity = '1';
        });
    }

    // Status Tabs click interceptor (live AJAX tab switching without page reload)
    document.querySelector('.nav-tabs-bar')?.addEventListener('click', function(e) {
        const tabBtn = e.target.closest('.status-tab-btn');
        if (!tabBtn) return;
        e.preventDefault();
        e.stopPropagation();

        const tabKey = tabBtn.dataset.tab;
        if (!tabKey) return;

        // Update active class on tab buttons immediately
        document.querySelectorAll('.status-tab-btn').forEach(btn => {
            btn.classList.toggle('tab-btn-active', btn === tabBtn);
        });

        // Update hidden status field in filter form
        const statusInput = filterForm.querySelector('input[name="status"]');
        if (statusInput) {
            statusInput.value = tabKey;
        }

        // Run live filter using the tab's href
        const tabUrl = tabBtn.getAttribute('href');
        performLiveFilter(tabUrl);
    });

    // Table pagination click interceptor (live AJAX pagination without page reload)
    tableContainer?.addEventListener('click', function(e) {
        const link = e.target.closest('a.pg-link, a.pg-num, .pagination a');
        if (link && link.href) {
            e.preventDefault();
            e.stopPropagation();
            performLiveFilter(link.href);
        }
    });

    // Input listener: typing live filters instantly while maintaining full focus
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            updateClearButton();
            updateResetButtonVisibility();
            if (searchTimer) clearTimeout(searchTimer);
            searchTimer = setTimeout(() => {
                performLiveFilter();
            }, 250);
        });

        searchInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                e.stopPropagation();
                if (searchTimer) clearTimeout(searchTimer);
                performLiveFilter();
            }
        });
    }

    if (clearBtn) {
        clearBtn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            if (searchInput) {
                searchInput.value = '';
                searchInput.focus();
            }
            updateClearButton();
            updateResetButtonVisibility();
            if (searchTimer) clearTimeout(searchTimer);
            performLiveFilter();
        });
    }

    // Dropdown & date filters (Payment Method, Payment Status, Dates) -> Auto filter immediately
    filterForm?.querySelectorAll('select, input[type="date"]').forEach(elem => {
        elem.addEventListener('change', function (e) {
            if (e) {
                e.preventDefault();
                e.stopPropagation();
            }
            if (elem.tagName === 'SELECT') {
                elem.classList.toggle('filter-active', Boolean(elem.value && elem.value !== 'all'));
            } else if (elem.type === 'date') {
                elem.classList.toggle('filter-active', Boolean(elem.value));
            }
            updateResetButtonVisibility();
            performLiveFilter();
        });
    });

    // Reset button click interceptor
    const activeResetBtn = document.getElementById('btn-reset-filters') || resetBtn;
    if (activeResetBtn) {
        activeResetBtn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            filterForm.reset();
            if (searchInput) searchInput.value = '';
            filterForm.querySelectorAll('select').forEach(s => {
                s.selectedIndex = 0;
                s.classList.remove('filter-active');
            });
            filterForm.querySelectorAll('input[type="date"]').forEach(d => {
                d.value = '';
                d.classList.remove('filter-active');
            });
            updateClearButton();
            updateResetButtonVisibility();
            performLiveFilter(this.getAttribute('href') || window.location.pathname);
        });
    }

    // Form submit prevention (triggers live filter instead)
    filterForm?.addEventListener('submit', function (e) {
        e.preventDefault();
        e.stopPropagation();
        if (searchTimer) clearTimeout(searchTimer);
        performLiveFilter();
    });

    // Initial binding
    bindTableActions();
    updateClearButton();

    // Helper: Escape HTML strings
    function escapeHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }
});
</script>
