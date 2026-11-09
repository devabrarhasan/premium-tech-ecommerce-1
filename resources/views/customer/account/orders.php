<?php
    /**
     * Customer Orders Listing View (User Panel)
     * Exact 9 Tabs matching Admin Panel:
     * Confirmed, Processing, Shipped, Delivered, Cancelled, Returned, Refunded, Failed, and All Orders.
     * Tab-specific columns, precise action icons, invoice modal with print, refund proof modal, and cancel modal.
     * 
     * @var object|array $user
     * @var array $orders
     * @var int $total
     * @var int $currentPage
     * @var int $lastPage
     * @var int $perPage
     * @var array $statusCounts
     * @var string $currentStatus
     * @var int $wishlistCount
     * @var string $activeTab
     * @var array $breadcrumbs
     * @var string $pageTitle
     */
    use App\Core\View;

    $userName = is_array($user) ? ($user['name'] ?? 'Customer') : ($user->name ?? 'Customer');
    $filter = strtolower(trim((string) ($currentStatus ?? 'all')));
    if (!in_array($filter, ['all', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled', 'returned', 'refunded', 'failed'], true)) {
        $filter = 'all';
    }

    $tabs = [
        'all' => 'All Orders',
        'confirmed' => 'Confirmed',
        'processing' => 'Processing',
        'shipped' => 'Shipped',
        'delivered' => 'Delivered',
        'cancelled' => 'Cancelled',
        'returned' => 'Returned',
        'refunded' => 'Refunded',
        'failed' => 'Failed',
    ];
?>

<div class="account-page-container">
    <div class="container">

        <!-- Breadcrumb Navigation -->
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

            <!-- Main Orders Content -->
            <main class="account-main-content">
                
                <!-- Page Title & Top Action Bar -->
                <div class="account-section-header">
                    <div class="section-title-wrap">
                        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 4px;">
                            <h1 class="page-main-heading">My Orders</h1>
                            <span class="user-orders-total-badge"><?= (int) ($statusCounts['all'] ?? $total) ?> Total</span>
                        </div>
                        <p class="section-subtitle">Manage your purchases, track live shipping status, view invoices, and request returns or refunds.</p>
                    </div>
                    <div class="header-extra-action">
                        <a href="<?= url('/account/track-order') ?>" class="btn btn-secondary btn-sm" title="Track with visual timeline">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/>
                                <polyline points="12 6 12 12 16 14"/>
                            </svg>
                            <span>Live Tracking</span>
                        </a>
                    </div>
                </div>

                <!-- 9 Status Filter Tabs (Coupons Structure) -->
                <div class="coupon-tabs-container orders-filter-bar" aria-label="Filter Orders by Status">
                    <div class="coupon-filter-nav order-filter-tabs">
                        <?php foreach ($tabs as $key => $label): ?>
                            <?php 
                                $isActive = ($filter === $key);
                                $count = (int) ($statusCounts[$key] ?? 0);
                            ?>
                            <a href="<?= url('/account/orders' . ($key !== 'all' ? '?status=' . $key : '')) ?>" 
                               class="coupon-tab-btn order-filter-pill <?= $isActive ? 'active' : '' ?>"
                               data-status="<?= View::e($key) ?>">
                                <div class="tab-btn-content">
                                    <?php if ($key === 'all'): ?>
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                                    <?php elseif ($key === 'pending'): ?>
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                    <?php elseif ($key === 'processing'): ?>
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                                    <?php elseif ($key === 'shipped'): ?>
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                                    <?php elseif ($key === 'delivered'): ?>
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                    <?php elseif ($key === 'cancelled'): ?>
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                                    <?php elseif ($key === 'returned'): ?>
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>
                                    <?php elseif ($key === 'refunded'): ?>
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                                    <?php elseif ($key === 'failed'): ?>
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="7.86 2 16.14 2 22 7.86 22 16.14 16.14 22 7.86 22 2 16.14 2 7.86 7.86 2"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                    <?php endif; ?>
                                    <span><?= View::e($label) ?></span>
                                    <span class="tab-count-badge pill-count"><?= $count ?></span>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <?php if ($flashSuccess = \App\Core\Session::getFlash('success')): ?>
                    <div class="account-alert alert-success" role="alert" style="margin-bottom: 20px;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                            <polyline points="22 4 12 14.01 9 11.01"/>
                        </svg>
                        <span><?= View::e($flashSuccess) ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($flashError = \App\Core\Session::getFlash('error')): ?>
                    <div class="account-alert alert-danger" role="alert" style="margin-bottom: 20px;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        <span><?= View::e($flashError) ?></span>
                    </div>
                <?php endif; ?>

                <?php if (empty($orders)): ?>
                    <!-- Meaningful Empty State -->
                    <div class="account-empty-card">
                        <div class="empty-card-icon">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                                <line x1="3" y1="6" x2="21" y2="6"/>
                                <path d="M16 10a4 4 0 0 1-8 0"/>
                            </svg>
                        </div>
                        <h3 class="empty-card-title">
                            <?= $filter === 'all' ? "You haven't placed any orders yet" : "No " . htmlspecialchars($tabs[$filter] ?? 'orders') . " orders found" ?>
                        </h3>
                        <p class="empty-card-desc">
                            <?= $filter === 'all' 
                                ? 'Discover the best gaming rigs, laptops, gadgets, and components in our store.' 
                                : "You currently have no orders in the '" . htmlspecialchars($tabs[$filter] ?? '') . "' category." ?>
                        </p>
                        <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
                            <?php if ($filter !== 'all'): ?>
                                <a href="<?= url('/account/orders') ?>" class="btn btn-secondary">View All Orders</a>
                            <?php endif; ?>
                            <a href="<?= url('/shop') ?>" class="btn btn-primary">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="9" cy="21" r="1"/>
                                    <circle cx="20" cy="21" r="1"/>
                                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                                </svg>
                                <span>Start Shopping</span>
                            </a>
                        </div>
                    </div>
                <?php else: ?>

                    <!-- Desktop Orders Table -->
                    <div class="account-card" style="padding: 0; overflow: hidden; margin-bottom: 24px; border: 1px solid #E2E8F0; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                        <div class="account-table-responsive">
                            <table class="account-table customer-orders-table" aria-label="Customer Orders Table">
                                <thead>
                                    <tr>
                                        <th scope="col">Order ID</th>
                                        <?php if ($filter === 'delivered'): ?>
                                            <th scope="col">Placed & Delivered Date</th>
                                        <?php elseif ($filter === 'returned'): ?>
                                            <th scope="col">Placed & Returned Date</th>
                                        <?php elseif ($filter === 'refunded'): ?>
                                            <th scope="col">Placed & Refunded Date</th>
                                        <?php else: ?>
                                            <th scope="col">Date Placed</th>
                                        <?php endif; ?>
                                        <th scope="col">Product(s)</th>
                                        <th scope="col" style="text-align: right;">Total Amount</th>
                                        <th scope="col">Payment</th>
                                        <th scope="col" style="text-align: center;">Order Status</th>
                                        <?php if ($filter === 'failed'): ?>
                                            <th scope="col">Failure Reason</th>
                                        <?php endif; ?>
                                        <th scope="col" style="text-align: right; padding-right: 18px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orders as $order): ?>
                                        <?php
                                            $oid = (int) $order['id'];
                                            $orderNum = $order['order_number'] ?? ('#' . $oid);
                                            $status = strtolower((string) ($order['order_status'] ?? 'pending'));
                                            $payMethod = strtolower((string) ($order['payment_method'] ?? 'zinipay'));
                                            $payStatus = strtolower((string) ($order['payment_status'] ?? 'pending'));
                                            
                                            // Format Payment Label
                                            $isOnlinePaid = ($payMethod !== 'cod' && in_array($payStatus, ['completed', 'paid'], true));
                                            $isCodUnpaid = ($payMethod === 'cod' && !in_array($payStatus, ['completed', 'paid'], true));
                                            $isCodPaid = ($payMethod === 'cod' && in_array($payStatus, ['completed', 'paid'], true));

                                            // Date Formats
                                            $placedDate = !empty($order['placed_at']) ? date('d M Y, h:i A', strtotime((string)$order['placed_at'])) : date('d M Y');
                                            $deliveredDate = !empty($order['delivered_at']) ? date('d M Y, h:i A', strtotime((string)$order['delivered_at'])) : null;
                                            $returnedDate = !empty($order['returned_at']) ? date('d M Y, h:i A', strtotime((string)$order['returned_at'])) : null;
                                            $refundedDate = !empty($order['refunded_at']) ? date('d M Y, h:i A', strtotime((string)$order['refunded_at'])) : null;

                                            // 7-day return window calculation for delivered orders
                                            $deliveredTs = !empty($order['delivered_at']) ? strtotime($order['delivered_at']) : strtotime($order['updated_at'] ?? 'now');
                                            $isWithin7Days = ($status === 'delivered') && ((time() - $deliveredTs) <= (7 * 86400));

                                            // Cancellation eligibility
                                            $isCancellable = in_array($status, ['pending', 'confirmed', 'processing'], true);

                                            // Products formatting
                                            $items = $order['items'] ?? [];
                                            $totalAmount = number_format((float) ($order['total_amount'] ?? 0), 2);
                                        ?>
                                        <tr class="order-table-row" id="order-row-<?= View::e($orderNum) ?>">
                                            <!-- 1. Order ID -->
                                            <td>
                                                <div class="user-order-id-cell">
                                                    <a href="<?= url('/account/orders/' . $orderNum) ?>" class="user-order-number-link font-mono font-bold" title="View Order Details">
                                                        #<?= View::e($orderNum) ?>
                                                    </a>
                                                    <?php if (!empty($order['refund_requested'])): ?>
                                                        <span class="user-refund-req-pill" title="You requested refund for this order">Refund Requested</span>
                                                    <?php endif; ?>
                                                </div>
                                            </td>

                                            <!-- 2. Date Column (Context-aware) -->
                                            <td>
                                                <?php if ($filter === 'delivered' || ($filter === 'all' && $status === 'delivered' && $deliveredDate)): ?>
                                                    <div class="dual-date-box">
                                                        <span class="date-main"><strong>Delivered:</strong> <?= $deliveredDate ?></span>
                                                        <span class="date-sub">Placed: <?= $placedDate ?></span>
                                                    </div>
                                                <?php elseif ($filter === 'returned' || ($filter === 'all' && $status === 'returned' && $returnedDate)): ?>
                                                    <div class="dual-date-box">
                                                        <span class="date-main" style="color: #D97706;"><strong>Returned:</strong> <?= $returnedDate ?></span>
                                                        <span class="date-sub">Placed: <?= $placedDate ?></span>
                                                    </div>
                                                <?php elseif ($filter === 'refunded' || ($filter === 'all' && $status === 'refunded' && $refundedDate)): ?>
                                                    <div class="dual-date-box">
                                                        <span class="date-main" style="color: #059669;"><strong>Refunded:</strong> <?= $refundedDate ?></span>
                                                        <span class="date-sub">Placed: <?= $placedDate ?></span>
                                                    </div>
                                                <?php else: ?>
                                                    <span class="order-date-text"><?= $placedDate ?></span>
                                                <?php endif; ?>
                                            </td>

                                            <!-- 3. Product(s) -->
                                            <td>
                                                <div class="user-order-products-wrap">
                                                    <?php if (!empty($items)): ?>
                                                        <?php foreach (array_slice($items, 0, 2) as $it): ?>
                                                            <div class="user-product-item-line">
                                                                <span class="p-bullet">&bull;</span>
                                                                <span class="p-name" title="<?= View::e($it['product_name']) ?>"><?= View::e($it['product_name']) ?></span>
                                                                <span class="p-qty">x<?= (int) ($it['quantity'] ?? 1) ?></span>
                                                            </div>
                                                        <?php endforeach; ?>
                                                        <?php if (count($items) > 2): ?>
                                                            <span class="p-more-tag">+<?= count($items) - 2 ?> more</span>
                                                        <?php endif; ?>
                                                    <?php else: ?>
                                                        <span class="p-name"><?= View::e($order['first_item_name'] ?? 'Hardware Item') ?></span>
                                                    <?php endif; ?>
                                                </div>
                                            </td>

                                            <!-- 4. Total Amount -->
                                            <td style="text-align: right;">
                                                <span class="order-total-price font-mono font-bold">৳<?= $totalAmount ?></span>
                                            </td>

                                            <!-- 5. Payment -->
                                            <td>
                                                <?php if ($isOnlinePaid): ?>
                                                    <span class="customer-pay-chip pay-chip-online-paid">
                                                        <span class="chip-dot"></span> Online Paid
                                                    </span>
                                                <?php elseif ($isCodPaid): ?>
                                                    <span class="customer-pay-chip pay-chip-cod-paid">
                                                        <span class="chip-dot"></span> COD Paid
                                                    </span>
                                                <?php elseif ($isCodUnpaid): ?>
                                                    <span class="customer-pay-chip pay-chip-cod-unpaid">
                                                        <span class="chip-dot"></span> COD Unpaid
                                                    </span>
                                                <?php else: ?>
                                                    <span class="customer-pay-chip pay-chip-other">
                                                        <span class="chip-dot"></span> <?= ucfirst($payMethod) ?> &bull; <?= ucfirst($payStatus) ?>
                                                    </span>
                                                <?php endif; ?>
                                            </td>

                                            <!-- 6. Order Status -->
                                            <td style="text-align: center;">
                                                <span class="user-order-status-badge badge-st-<?= $status ?>">
                                                    <?= ucfirst($status) ?>
                                                </span>
                                            </td>

                                            <!-- Failure Reason (Failed tab only) -->
                                            <?php if ($filter === 'failed'): ?>
                                                <td>
                                                    <span class="user-failure-pill" title="System / Payment Gateway Notification">
                                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                                        <span><?= View::e($order['failure_reason'] ?? 'Payment timeout or gateway network disconnect') ?></span>
                                                    </span>
                                                </td>
                                            <?php endif; ?>

                                            <!-- 7. Actions (Tab Specific Requirements) -->
                                            <td style="text-align: right; padding-right: 18px;">
                                                <div class="user-actions-icon-group">
                                                    
                                                    <!-- Icon 1: Live Tracking Link (Available on all tabs) -->
                                                    <a href="<?= url('/account/track-order?order=' . $orderNum) ?>" 
                                                       class="user-action-btn btn-track" 
                                                       title="Live Tracking Order">
                                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                            <circle cx="12" cy="12" r="10"/>
                                                            <polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/>
                                                        </svg>
                                                    </a>

                                                    <!-- Icon 2: Invoice Modal Preview (Confirmed, Processing, Shipped, Delivered, Returned, All) -->
                                                    <?php if (in_array($status, ['confirmed', 'processing', 'shipped', 'delivered', 'returned', 'pending'], true) || ($filter === 'all' && $status !== 'refunded')): ?>
                                                        <button type="button" 
                                                                class="user-action-btn btn-customer-invoice" 
                                                                data-order-number="<?= View::e($orderNum) ?>" 
                                                                title="View Invoice">
                                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                                                <circle cx="12" cy="12" r="3"/>
                                                            </svg>
                                                        </button>
                                                    <?php endif; ?>

                                                    <!-- Icon 3: Cancel Order (Confirmed, Processing) -->
                                                    <?php if ($isCancellable): ?>
                                                        <button type="button" 
                                                                class="user-action-btn btn-cancel-order" 
                                                                onclick="openCancelOrderModal('<?= View::e($orderNum) ?>')" 
                                                                title="Cancel Order">
                                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="2">
                                                                <circle cx="12" cy="12" r="10"/>
                                                                <line x1="15" y1="9" x2="9" y2="15"/>
                                                                <line x1="9" y1="9" x2="15" y2="15"/>
                                                            </svg>
                                                        </button>
                                                    <?php endif; ?>

                                                    <!-- Icon for Delivered: Returns & Refunds (Only within 7 days of delivered date/time!) -->
                                                    <?php if ($status === 'delivered' && $isWithin7Days): ?>
                                                        <a href="<?= url('/account/returns?tab=returnable&order=' . $orderNum) ?>" 
                                                           class="user-action-btn btn-return-refund" 
                                                           title="Return or Refund Product (Within 7-day window)">
                                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#D97706" stroke-width="2">
                                                                <polyline points="1 4 1 10 7 10"/>
                                                                <path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/>
                                                            </svg>
                                                        </a>
                                                    <?php endif; ?>

                                                    <!-- Icon for Cancelled: If online paid, allow Returns & Refunds -->
                                                    <?php if ($status === 'cancelled' && $isOnlinePaid): ?>
                                                        <a href="<?= url('/account/returns?tab=refundable&order=' . $orderNum) ?>" 
                                                           class="user-action-btn btn-return-refund" 
                                                           title="Go to Returns & Refunds for Online Paid Refund">
                                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#EA580C" stroke-width="2">
                                                                <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                                                            </svg>
                                                        </a>
                                                    <?php endif; ?>

                                                    <!-- Icon for Returned: Go to Returns & Refunds -->
                                                    <?php if ($status === 'returned'): ?>
                                                        <a href="<?= url('/account/returns?tab=refundable&order=' . $orderNum) ?>" 
                                                           class="user-action-btn btn-return-refund" 
                                                           title="View Return / Refund Status">
                                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#D97706" stroke-width="2">
                                                                <polyline points="1 4 1 10 7 10"/>
                                                                <path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/>
                                                            </svg>
                                                        </a>
                                                    <?php endif; ?>

                                                    <!-- Icon for Refunded: See Proof Modal -->
                                                    <?php if ($status === 'refunded'): ?>
                                                        <button type="button" 
                                                                class="user-action-btn btn-see-refund-proof" 
                                                                data-order-id="<?= $oid ?>" 
                                                                data-order-number="<?= View::e($orderNum) ?>" 
                                                                title="See Admin Refund Proof">
                                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2">
                                                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                                                                <polyline points="9 12 11 14 15 10"/>
                                                            </svg>
                                                        </button>
                                                    <?php endif; ?>

                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Pagination Controls -->
                    <?php if ($lastPage > 1): ?>
                        <div class="account-pagination" style="margin-top: 18px;">
                            <span class="pagination-info">
                                Showing <?= count($orders) ?> of <?= $total ?> orders &middot; Page <?= $currentPage ?> of <?= $lastPage ?>
                            </span>
                            <div class="pagination-controls">
                                <?php if ($currentPage > 1): ?>
                                    <a href="<?= url('/account/orders?page=' . ($currentPage - 1) . ($filter !== 'all' ? '&status=' . $filter : '')) ?>" class="btn btn-ghost btn-sm">
                                        &laquo; Previous
                                    </a>
                                <?php endif; ?>

                                <?php for ($p = 1; $p <= $lastPage; $p++): ?>
                                    <?php if ($p === 1 || $p === $lastPage || abs($p - $currentPage) <= 2): ?>
                                        <a href="<?= url('/account/orders?page=' . $p . ($filter !== 'all' ? '&status=' . $filter : '')) ?>" 
                                           class="pagination-page-btn <?= $p === $currentPage ? 'active' : '' ?>">
                                            <?= $p ?>
                                        </a>
                                    <?php elseif (abs($p - $currentPage) === 3): ?>
                                        <span class="pagination-ellipsis">&hellip;</span>
                                    <?php endif; ?>
                                <?php endfor; ?>

                                <?php if ($currentPage < $lastPage): ?>
                                    <a href="<?= url('/account/orders?page=' . ($currentPage + 1) . ($filter !== 'all' ? '&status=' . $filter : '')) ?>" class="btn btn-ghost btn-sm">
                                        Next &raquo;
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                <?php endif; ?>

            </main>

        </div>
    </div>
</div>

<!-- ============================================== -->
<!-- MODAL 1: CUSTOMER QUICK INVOICE MODAL         -->
<!-- ============================================== -->
<div id="customer-invoice-modal" class="account-modal-overlay" style="display: none;">
    <div class="account-modal-dialog" style="max-width: 680px; width: 95%;">
        <div class="account-modal-header">
            <div class="modal-header-icon" style="background: #FFF7ED; color: #EA580C;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="16" y1="13" x2="8" y2="13"/>
                    <line x1="16" y1="17" x2="8" y2="17"/>
                </svg>
            </div>
            <div>
                <h3 class="modal-title" id="cust-inv-order-title">Official Order Invoice</h3>
                <p class="modal-subtitle">Official verified customer receipt</p>
            </div>
            <button type="button" class="modal-close-btn" onclick="closeCustomerModal('customer-invoice-modal')" aria-label="Close modal">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <div class="account-modal-body" id="cust-invoice-content" style="max-height: 70vh; overflow-y: auto;">
            <div style="text-align: center; padding: 40px; color: #64748B;">
                <div class="cust-spinner" style="margin: 0 auto 12px;"></div>
                Loading official invoice...
            </div>
        </div>

        <div class="account-modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeCustomerModal('customer-invoice-modal')">Close</button>
            <a href="#" id="cust-inv-print-btn" target="_blank" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 8px;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="6 9 6 2 18 2 18 9"/>
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                    <rect x="6" y="14" width="12" height="8"/>
                </svg>
                <span>Print Invoice</span>
            </a>
        </div>
    </div>
</div>

<!-- ============================================== -->
<!-- MODAL 2: CUSTOMER SEE REFUND PROOF MODAL      -->
<!-- ============================================== -->
<div id="customer-refund-proof-modal" class="account-modal-overlay" style="display: none;">
    <div class="account-modal-dialog" style="max-width: 520px; width: 95%;">
        <div class="account-modal-header">
            <div class="modal-header-icon" style="background: #ECFDF5; color: #059669;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    <polyline points="9 12 11 14 15 10"/>
                </svg>
            </div>
            <div>
                <h3 class="modal-title">Admin Refund Proof</h3>
                <p class="modal-subtitle" id="cust-rf-order-tag">Order #000000</p>
            </div>
            <button type="button" class="modal-close-btn" onclick="closeCustomerModal('customer-refund-proof-modal')" aria-label="Close modal">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <div class="account-modal-body" id="cust-rf-content">
            <div style="text-align: center; padding: 40px; color: #64748B;">
                <div class="cust-spinner" style="margin: 0 auto 12px;"></div>
                Loading refund verification...
            </div>
        </div>

        <div class="account-modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeCustomerModal('customer-refund-proof-modal')">Close</button>
        </div>
    </div>
</div>

<!-- ============================================== -->
<!-- MODAL 3: CANCEL ORDER CONFIRMATION MODAL      -->
<!-- ============================================== -->
<div class="account-modal-overlay" id="cancel-order-modal" style="display: none;">
    <div class="account-modal-dialog">
        <div class="account-modal-header">
            <div class="modal-header-icon modal-icon-danger">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
            </div>
            <div>
                <h3 class="modal-title">Cancel this order?</h3>
                <p class="modal-subtitle">Order <span id="cancel-modal-ordernum" class="font-mono font-bold"></span></p>
            </div>
            <button type="button" class="modal-close-btn" onclick="closeCustomerModal('cancel-order-modal')" aria-label="Close modal">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <form method="POST" id="cancel-order-form" action="<?= url('/account/orders/cancel') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="order_number" id="cancel-modal-order-input" value="" />

            <div class="account-modal-body">
                <p style="font-size: 14px; color: var(--text-secondary); margin-bottom: 16px;">
                    Are you sure you want to cancel this order? It will be marked cancelled immediately and moved to your Cancelled Orders tab.
                </p>

                <div class="form-group" style="margin-bottom: 0;">
                    <label for="cancel-reason-select" class="form-label">Reason for cancellation *</label>
                    <select name="reason" id="cancel-reason-select" class="form-select" required>
                        <option value="Changed my mind">Changed my mind</option>
                        <option value="Ordered by mistake">Ordered by mistake</option>
                        <option value="Found a better price elsewhere">Found a better price elsewhere</option>
                        <option value="Delivery time is too long">Delivery time is too long</option>
                        <option value="Need to change shipping address or items">Need to change shipping address or items</option>
                        <option value="Payment issue">Payment issue</option>
                        <option value="Other reason">Other reason</option>
                    </select>
                </div>
            </div>

            <div class="account-modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeCustomerModal('cancel-order-modal')">
                    Keep Order
                </button>
                <button type="submit" class="btn btn-danger">
                    Cancel Order
                </button>
            </div>
        </form>
    </div>
</div>

<style>
/* 9 Workflow Tabs Bar Styling (Coupons Unified) */
.orders-filter-bar,
.coupon-tabs-container {
    margin-bottom: 24px;
    border-bottom: 1px solid #E2E8F0;
    padding-bottom: 12px;
    background: transparent;
    border-radius: 0;
    padding-left: 0;
    padding-right: 0;
    padding-top: 0;
    box-shadow: none;
}
.order-filter-tabs,
.coupon-filter-nav {
    display: flex;
    align-items: center;
    gap: 10px;
    overflow-x: auto;
    flex-wrap: nowrap;
    padding: 2px 2px 8px 2px;
    scrollbar-width: thin;
    scrollbar-color: #FED7AA #F8FAFC;
    -webkit-overflow-scrolling: touch;
}
.order-filter-tabs::-webkit-scrollbar,
.coupon-filter-nav::-webkit-scrollbar {
    height: 6px;
}
.order-filter-tabs::-webkit-scrollbar-track,
.coupon-filter-nav::-webkit-scrollbar-track {
    background: #F8FAFC;
    border-radius: 9999px;
}
.order-filter-tabs::-webkit-scrollbar-thumb,
.coupon-filter-nav::-webkit-scrollbar-thumb {
    background: #FED7AA;
    border-radius: 9999px;
    transition: background 0.2s ease;
}
.order-filter-tabs::-webkit-scrollbar-thumb:hover,
.coupon-filter-nav::-webkit-scrollbar-thumb:hover {
    background: #EA580C;
}
.order-filter-pill,
.coupon-tab-btn {
    background: #F8FAFC !important;
    border: 1px solid #E2E8F0 !important;
    border-radius: 10px !important;
    padding: 9px 18px !important;
    font-size: 13.5px !important;
    font-weight: 600 !important;
    color: #475569 !important;
    cursor: pointer !important;
    transition: all 0.2s ease !important;
    display: inline-flex !important;
    align-items: center !important;
    white-space: nowrap !important;
    text-decoration: none !important;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04) !important;
}
.order-filter-pill:hover,
.coupon-tab-btn:hover {
    color: #EA580C !important;
    background: #FFF7ED !important;
    border-color: #FED7AA !important;
    transform: translateY(-1px) !important;
}
.order-filter-pill.active,
.coupon-tab-btn.active {
    background: linear-gradient(135deg, #F97316 0%, #EA580C 100%) !important;
    color: #FFFFFF !important;
    box-shadow: 0 4px 14px rgba(249, 115, 22, 0.35) !important;
    border-color: #EA580C !important;
    transform: translateY(-1px) !important;
}
.tab-btn-content {
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.tab-count-badge,
.pill-count {
    font-size: 11px !important;
    padding: 1px 7px !important;
    border-radius: 9999px !important;
    font-weight: 700 !important;
    line-height: 1.2 !important;
    background: #E2E8F0 !important;
    color: #475569 !important;
    transition: all 0.2s ease !important;
}
.order-filter-pill:hover .pill-count,
.order-filter-pill:hover .tab-count-badge {
    background: #FED7AA !important;
    color: #C2410C !important;
}
.order-filter-pill.active .pill-count,
.order-filter-pill.active .tab-count-badge {
    background: rgba(255, 255, 255, 0.25) !important;
    color: #FFFFFF !important;
}

/* Modern User Orders Styling */
.user-orders-total-badge {
    background: #FFF7ED;
    color: #EA580C;
    border: 1px solid #FED7AA;
    font-size: 12px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 9999px;
}
.customer-orders-table th {
    font-size: 12px;
    font-weight: 700;
    color: #64748B;
    text-transform: uppercase;
    letter-spacing: 0.03em;
    padding: 14px 16px;
    background: #F8FAFC;
    border-bottom: 2px solid #E2E8F0;
}
.customer-orders-table td {
    padding: 14px 16px;
    vertical-align: middle;
    border-bottom: 1px solid #F1F5F9;
    font-size: 13.5px;
}
.user-order-id-cell {
    display: flex;
    flex-direction: column;
    gap: 4px;
}
.user-order-number-link {
    color: #EA580C;
    text-decoration: none;
    font-weight: 700;
}
.user-order-number-link:hover {
    text-decoration: underline;
}
.user-refund-req-pill {
    display: inline-block;
    background: #FEF3C7;
    color: #B45309;
    border: 1px solid #FDE68A;
    font-size: 10px;
    font-weight: 700;
    padding: 2px 6px;
    border-radius: 4px;
    width: fit-content;
}
.dual-date-box {
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.date-main {
    font-size: 13px;
    font-weight: 600;
    color: #1E293B;
}
.date-sub {
    font-size: 11px;
    color: #64748B;
}
.user-order-products-wrap {
    display: flex;
    flex-direction: column;
    gap: 3px;
}
.user-product-item-line {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    color: #1E293B;
}
.p-bullet {
    color: #94A3B8;
}
.p-name {
    font-weight: 500;
    max-width: 200px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.p-qty {
    font-size: 11px;
    color: #64748B;
    background: #F1F5F9;
    padding: 1px 5px;
    border-radius: 4px;
}
.p-more-tag {
    font-size: 11px;
    color: #EA580C;
    font-weight: 600;
}
.customer-pay-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 11.5px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 9999px;
    white-space: nowrap;
}
.pay-chip-online-paid {
    background: #ECFDF5;
    color: #065F46;
    border: 1px solid #A7F3D0;
}
.pay-chip-online-paid .chip-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #10B981;
}
.pay-chip-cod-paid {
    background: #F0FDF4;
    color: #15803D;
    border: 1px solid #BBF7D0;
}
.pay-chip-cod-paid .chip-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #22C55E;
}
.pay-chip-cod-unpaid {
    background: #FEF2F2;
    color: #991B1B;
    border: 1px solid #FECACA;
}
.pay-chip-cod-unpaid .chip-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #EF4444;
}
.pay-chip-other {
    background: #F8FAFC;
    color: #475569;
    border: 1px solid #E2E8F0;
}
.pay-chip-other .chip-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #94A3B8;
}
.user-order-status-badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 700;
    text-transform: capitalize;
}
.badge-st-confirmed { background: #FFF7ED; color: #C2410C; border: 1px solid #FED7AA; }
.badge-st-processing { background: #FEF3C7; color: #B45309; border: 1px solid #FDE68A; }
.badge-st-shipped { background: #EDE9FE; color: #6D28D9; border: 1px solid #DDD6FE; }
.badge-st-delivered { background: #ECFDF5; color: #047857; border: 1px solid #A7F3D0; }
.badge-st-cancelled { background: #F1F5F9; color: #475569; border: 1px solid #CBD5E1; }
.badge-st-returned { background: #FFFBEB; color: #B45309; border: 1px solid #FDE68A; }
.badge-st-refunded { background: #F0FDF4; color: #15803D; border: 1px solid #86EFAC; }
.badge-st-failed { background: #FEF2F2; color: #B91C1C; border: 1px solid #FECACA; }
.badge-st-pending { background: #F8FAFC; color: #475569; border: 1px solid #E2E8F0; }

.user-actions-icon-group {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.user-action-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 8px;
    border: 1px solid #E2E8F0;
    background: #FFFFFF;
    color: #475569;
    cursor: pointer;
    transition: all 0.15s ease;
    text-decoration: none;
}
.user-action-btn:hover {
    background: #F8FAFC;
    border-color: #CBD5E1;
    color: #0F172A;
    transform: translateY(-1px);
}
.user-action-btn.btn-track:hover {
    background: #FFF7ED;
    border-color: #FED7AA;
    color: #EA580C;
}
.user-action-btn.btn-cancel-order:hover {
    background: #FEF2F2;
    border-color: #FECACA;
    color: #DC2626;
}
.user-action-btn.btn-return-refund {
    background: #FFFBEB;
    border-color: #FDE68A;
    color: #B45309;
}
.user-action-btn.btn-return-refund:hover {
    background: #FEF3C7;
    border-color: #FCD34D;
    color: #92400E;
}
.user-action-btn.btn-see-refund-proof {
    background: #ECFDF5;
    border-color: #A7F3D0;
    color: #059669;
}
.user-action-btn.btn-see-refund-proof:hover {
    background: #D1FAE5;
    border-color: #6EE7B7;
    color: #047857;
}

.user-failure-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #FEF2F2;
    border: 1px solid #FECACA;
    color: #991B1B;
    font-size: 11.5px;
    padding: 3px 8px;
    border-radius: 6px;
    max-width: 220px;
}
.cust-spinner {
    width: 28px;
    height: 28px;
    border: 3px solid #E2E8F0;
    border-top-color: #EA580C;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
}

/* Pagination Styling */
.account-pagination {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
}
.pagination-info {
    font-size: 13px;
    color: #64748B;
}
.pagination-controls {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.pagination-page-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 34px;
    height: 34px;
    padding: 0 10px;
    border-radius: 8px;
    border: 1px solid #E2E8F0;
    background: #FFFFFF;
    color: #475569;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.15s ease;
}
.pagination-page-btn:hover {
    background: #FFF7ED;
    border-color: #FED7AA;
    color: #EA580C;
}
.pagination-page-btn.active {
    background: linear-gradient(135deg, #F97316 0%, #EA580C 100%) !important;
    border-color: #EA580C !important;
    color: #FFFFFF !important;
    box-shadow: 0 3px 10px rgba(249, 115, 22, 0.3) !important;
}

</style>

<script>
function openCustomerModal(id) {
    const el = document.getElementById(id);
    if (el) {
        el.style.display = 'flex';
        el.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}
function closeCustomerModal(id) {
    const el = document.getElementById(id);
    if (el) {
        el.style.display = 'none';
        el.classList.remove('active');
        document.body.style.overflow = '';
    }
}
function openCancelOrderModal(orderNumber) {
    document.getElementById('cancel-modal-ordernum').textContent = '#' + orderNumber;
    document.getElementById('cancel-modal-order-input').value = orderNumber;
    openCustomerModal('cancel-order-modal');
}

document.addEventListener('DOMContentLoaded', function () {
    // Horizontal wheel scroll & auto-scroll active tab into view
    const orderTabsBar = document.querySelector('.order-filter-tabs, .coupon-filter-nav');
    if (orderTabsBar) {
        orderTabsBar.addEventListener('wheel', function(e) {
            if (e.deltaY !== 0) {
                e.preventDefault();
                orderTabsBar.scrollLeft += e.deltaY;
            }
        }, { passive: false });
        const activeTab = orderTabsBar.querySelector('.order-filter-pill.active, .coupon-tab-btn.active');
        if (activeTab) {
            setTimeout(function() {
                activeTab.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
            }, 100);
        }
    }
    // Backdrop click dismiss
    document.querySelectorAll('.account-modal-overlay').forEach(layer => {
        layer.addEventListener('click', function (e) {
            if (e.target === layer) {
                closeCustomerModal(layer.id);
            }
        });
    });

    // ESC key dismiss
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.account-modal-overlay.active, .account-modal-overlay[style*="display: flex"]').forEach(layer => {
                closeCustomerModal(layer.id);
            });
        }
    });

    // Customer Invoice Modal
    document.querySelectorAll('.btn-customer-invoice').forEach(btn => {
        btn.addEventListener('click', async function () {
            const orderNum = this.dataset.orderNumber;
            const content = document.getElementById('cust-invoice-content');
            const printBtn = document.getElementById('cust-inv-print-btn');
            document.getElementById('cust-inv-order-title').textContent = `Invoice #${orderNum}`;
            printBtn.href = `<?= url('/account/orders/') ?>/${orderNum}/invoice?print=1`;

            content.innerHTML = `
                <div style="text-align: center; padding: 40px; color: #64748B;">
                    <div class="cust-spinner" style="margin: 0 auto 12px;"></div>
                    Loading official invoice...
                </div>
            `;
            openCustomerModal('customer-invoice-modal');

            try {
                const res = await fetch(`<?= url('/account/orders/') ?>/${orderNum}/invoice-data`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                });
                const data = await res.json();
                if (data.success && data.order) {
                    const ord = data.order;
                    let itemsHtml = '';
                    (ord.items || []).forEach((it, idx) => {
                        const lineTot = (parseFloat(it.price || 0) * parseInt(it.quantity || 1)).toFixed(2);
                        itemsHtml += `
                            <tr style="border-bottom: 1px solid #F1F5F9; font-size: 13px;">
                                <td style="padding: 10px 8px; color: #94A3B8; text-align: center;">${idx + 1}</td>
                                <td style="padding: 10px 8px;"><strong>${escapeHtml(it.product_name)}</strong></td>
                                <td style="padding: 10px 8px; text-align: center;">${it.quantity}</td>
                                <td style="padding: 10px 8px; text-align: right; font-family: monospace;">৳${parseFloat(it.price || 0).toFixed(2)}</td>
                                <td style="padding: 10px 8px; text-align: right; font-weight: 700; font-family: monospace;">৳${lineTot}</td>
                            </tr>
                        `;
                    });

                    content.innerHTML = `
                        <div style="font-size: 13px; color: #1E293B;">
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 14px; margin-bottom: 18px;">
                                <div>
                                    <span style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Delivery Recipient</span>
                                    <div style="font-weight: 700; margin-top: 4px;">${escapeHtml(ord.customer_name || 'Customer')}</div>
                                    <div style="font-size: 12px; color: #475569; margin-top: 2px;">
                                        📞 ${escapeHtml(ord.customer_phone || '')}<br>
                                        📍 ${escapeHtml(ord.shipping_address || '')}, ${escapeHtml(ord.shipping_district || '')}
                                    </div>
                                </div>
                                <div>
                                    <span style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Payment & Logistics</span>
                                    <div style="font-size: 12px; color: #475569; margin-top: 4px; line-height: 1.6;">
                                        <strong>Date:</strong> ${escapeHtml(ord.placed_at || ord.created_at || '')}<br>
                                        <strong>Payment:</strong> <span style="text-transform: uppercase; font-weight: 700;">${escapeHtml(ord.payment_method || 'Online')} (${escapeHtml(ord.payment_status || '')})</span><br>
                                        <strong>Courier:</strong> ${escapeHtml(ord.courier_name || 'Steadfast')} ${ord.tracking_code ? `(${escapeHtml(ord.tracking_code)})` : ''}
                                    </div>
                                </div>
                            </div>

                            <table style="width: 100%; border-collapse: collapse; margin-bottom: 16px;">
                                <thead>
                                    <tr style="border-bottom: 2px solid #E2E8F0; text-align: left; font-size: 11.5px; text-transform: uppercase; color: #64748B;">
                                        <th style="padding: 8px; text-align: center; width: 32px;">#</th>
                                        <th style="padding: 8px;">Product</th>
                                        <th style="padding: 8px; text-align: center; width: 50px;">Qty</th>
                                        <th style="padding: 8px; text-align: right; width: 90px;">Price</th>
                                        <th style="padding: 8px; text-align: right; width: 100px;">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${itemsHtml || '<tr><td colspan="5" style="text-align: center; color: #94A3B8; padding: 12px;">No items.</td></tr>'}
                                </tbody>
                            </table>

                            <div style="display: flex; justify-content: flex-end;">
                                <table style="width: 240px; font-size: 13px; line-height: 1.8;">
                                    <tr><td style="color: #64748B;">Subtotal:</td><td style="text-align: right; font-family: monospace;">৳${parseFloat(ord.subtotal || 0).toFixed(2)}</td></tr>
                                    ${parseFloat(ord.discount_amount || 0) > 0 ? `<tr><td style="color: #059669;">Discount:</td><td style="text-align: right; color: #059669; font-family: monospace;">-৳${parseFloat(ord.discount_amount).toFixed(2)}</td></tr>` : ''}
                                    <tr><td style="color: #64748B;">Delivery:</td><td style="text-align: right; font-family: monospace;">৳${parseFloat(ord.shipping_cost || 0).toFixed(2)}</td></tr>
                                    <tr style="border-top: 2px solid #E2E8F0; font-weight: 800; font-size: 15px;">
                                        <td style="padding-top: 6px;">Total:</td>
                                        <td style="padding-top: 6px; text-align: right; color: #EA580C; font-family: monospace;">৳${parseFloat(ord.total_amount || 0).toFixed(2)}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    `;
                } else {
                    content.innerHTML = `<p style="color: #DC2626; text-align: center; padding: 20px;">Could not load invoice details.</p>`;
                }
            } catch (err) {
                content.innerHTML = `<p style="color: #DC2626; text-align: center; padding: 20px;">Network error loading invoice.</p>`;
            }
        });
    });

    // Customer See Refund Proof Modal
    document.querySelectorAll('.btn-see-refund-proof').forEach(btn => {
        btn.addEventListener('click', async function () {
            const orderId = this.dataset.orderId;
            const orderNum = this.dataset.orderNumber;
            const rfContent = document.getElementById('cust-rf-content');
            document.getElementById('cust-rf-order-tag').textContent = `Order #${orderNum}`;

            rfContent.innerHTML = `
                <div style="text-align: center; padding: 40px; color: #64748B;">
                    <div class="cust-spinner" style="margin: 0 auto 12px;"></div>
                    Loading verified refund proof...
                </div>
            `;
            openCustomerModal('customer-refund-proof-modal');

            try {
                const res = await fetch(`<?= url('/account/returns/') ?>/${orderId}/proof`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                });
                const data = await res.json();
                if (data.success && data.proof) {
                    const p = data.proof;
                    const ord = data.order;
                    rfContent.innerHTML = `
                        <div style="background: #ECFDF5; border: 1px solid #A7F3D0; border-radius: 8px; padding: 16px; margin-bottom: 16px;">
                            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px; color: #065F46; font-weight: 700; font-size: 14px;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                <span>Official Refund Verified & Settled</span>
                            </div>
                            <div style="font-size: 13px; color: #047857; line-height: 1.7;">
                                <strong>Order ID:</strong> #${escapeHtml(ord.order_number || orderId)}<br>
                                <strong>Transaction ID:</strong> <span style="font-family: monospace; font-weight: 700;">${escapeHtml(p.transaction_id || 'N/A')}</span><br>
                                <strong>Amount Settled:</strong> <span style="font-weight: 800; color: #065F46;">৳${parseFloat(p.amount || 0).toFixed(2)}</span><br>
                                <strong>Refund Date:</strong> ${escapeHtml(p.refund_date || ord.refunded_at || 'Recently')}
                            </div>
                        </div>

                        ${p.proof_image ? `
                            <div style="border: 1px solid #E2E8F0; border-radius: 8px; padding: 12px; text-align: center; background: #F8FAFC;">
                                <span style="font-size: 11.5px; font-weight: 700; color: #64748B; text-transform: uppercase; display: block; margin-bottom: 8px;">Proof Attachment / Bank Voucher</span>
                                <img src="${escapeHtml(p.proof_image)}" alt="Refund Voucher" style="max-width: 100%; max-height: 240px; border-radius: 6px; border: 1px solid #CBD5E1; margin-bottom: 8px;" />
                                <div>
                                    <a href="${escapeHtml(p.proof_image)}" target="_blank" download class="btn btn-secondary btn-sm" style="font-size: 12px;">Download Document</a>
                                </div>
                            </div>
                        ` : `
                            <p style="font-size: 12.5px; color: #64748B; font-style: italic; text-align: center;">Direct bank / electronic transaction verified by store administration.</p>
                        `}
                    `;
                } else {
                    rfContent.innerHTML = `<p style="color: #D97706; text-align: center; padding: 20px;">Refund has been registered and verified by accounts. Official document reference will be accessible shortly.</p>`;
                }
            } catch (e) {
                rfContent.innerHTML = `<p style="color: #DC2626; text-align: center; padding: 20px;">Could not load refund proof details.</p>`;
            }
        });
    });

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
