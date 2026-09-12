<?php
    /**
     * Customer Dashboard View (PRD Section 64 & 66 & Worklog Step 28)
     * 
     * @var object|array $user
     * @var array $stats ['total_orders' => int, 'pending_orders' => int, 'delivered_orders' => int, 'wishlist_count' => int, 'total_spent' => float]
     * @var array $recentOrders
     * @var int $wishlistCount
     * @var string $activeTab
     * @var array $breadcrumbs
     * @var string $pageTitle
     */
    use App\Core\View;

    $userName = is_array($user) ? ($user['name'] ?? 'Customer') : ($user->name ?? 'Customer');
    $firstName = explode(' ', trim($userName))[0] ?: 'Customer';

    $totalOrders = (int) ($stats['total_orders'] ?? 0);
    $pendingOrders = (int) ($stats['pending_orders'] ?? 0);
    $deliveredOrders = (int) ($stats['delivered_orders'] ?? 0);
    $wlCount = (int) ($stats['wishlist_count'] ?? $wishlistCount ?? 0);
    $totalSpent = (float) ($stats['total_spent'] ?? 0.0);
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

            <!-- Sidebar Partial (PRD Section 65) -->
            <?php require __DIR__ . '/partials/sidebar.php'; ?>

            <!-- Main Dashboard Area (PRD Section 64 & 66) -->
            <main class="account-main-content">
                
                <!-- Welcome Banner Card -->
                <section class="account-welcome-banner">
                    <div class="welcome-banner-text">
                        <span class="welcome-subtitle">Overview & Account Activity</span>
                        <h1 class="welcome-title">Welcome back, <?= View::e($userName) ?></h1>
                        <p class="welcome-desc">Monitor your recent orders, manage shipments, track wishlist items, and update your personal settings.</p>
                    </div>
                    <div class="welcome-banner-cta">
                        <a href="/shop" class="btn btn-primary btn-sm">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="9" cy="21" r="1"/>
                                <circle cx="20" cy="21" r="1"/>
                                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                            </svg>
                            <span>Shop Tech Deals</span>
                        </a>
                    </div>
                </section>

                <!-- 4 Summary Statistics Cards (PRD Section 66 & Worklog Step 28) -->
                <section class="account-stats-grid" aria-label="Order & Account Statistics">
                    
                    <!-- Card 1: Total Orders -->
                    <div class="account-stat-card card-stat-orders" id="stat-total-orders">
                        <div class="stat-card-header">
                            <span class="stat-label">Total Orders</span>
                            <div class="stat-icon-wrap stat-icon-blue">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                                    <line x1="3" y1="6" x2="21" y2="6"/>
                                    <path d="M16 10a4 4 0 0 1-8 0"/>
                                </svg>
                            </div>
                        </div>
                        <div class="stat-card-body">
                            <span class="stat-number"><?= $totalOrders ?></span>
                            <span class="stat-desc">Lifetime orders placed</span>
                        </div>
                        <a href="/account/orders" class="stat-card-footer">
                            <span>View all orders</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
                        </a>
                    </div>

                    <!-- Card 2: Pending Orders -->
                    <div class="account-stat-card card-stat-pending" id="stat-pending-orders">
                        <div class="stat-card-header">
                            <span class="stat-label">Pending</span>
                            <div class="stat-icon-wrap stat-icon-amber">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"/>
                                    <polyline points="12 6 12 12 16 14"/>
                                </svg>
                            </div>
                        </div>
                        <div class="stat-card-body">
                            <span class="stat-number"><?= $pendingOrders ?></span>
                            <span class="stat-desc">Processing & dispatching</span>
                        </div>
                        <div class="stat-card-footer stat-info-sub">
                            <span><?= $pendingOrders > 0 ? 'Awaiting delivery' : 'All clear' ?></span>
                        </div>
                    </div>

                    <!-- Card 3: Delivered Orders -->
                    <div class="account-stat-card card-stat-delivered" id="stat-delivered-orders">
                        <div class="stat-card-header">
                            <span class="stat-label">Delivered</span>
                            <div class="stat-icon-wrap stat-icon-green">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="20 6 9 17 4 12"/>
                                </svg>
                            </div>
                        </div>
                        <div class="stat-card-body">
                            <span class="stat-number"><?= $deliveredOrders ?></span>
                            <span class="stat-desc">Successfully completed</span>
                        </div>
                        <div class="stat-card-footer stat-info-sub">
                            <span>Delivered to destination</span>
                        </div>
                    </div>

                    <!-- Card 4: Wishlist Items -->
                    <div class="account-stat-card card-stat-wishlist" id="stat-wishlist-count">
                        <div class="stat-card-header">
                            <span class="stat-label">Wishlist</span>
                            <div class="stat-icon-wrap stat-icon-rose">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="stat-card-body">
                            <span class="stat-number"><?= $wlCount ?></span>
                            <span class="stat-desc">Saved favorite items</span>
                        </div>
                        <a href="/wishlist" class="stat-card-footer">
                            <span>Manage wishlist</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
                        </a>
                    </div>

                </section>

                <!-- Recent Orders Table Section (PRD Section 66 & 67) -->
                <section class="recent-orders-section">
                    <div class="recent-orders-header">
                        <div class="section-title-wrap">
                            <h2 class="section-title">Recent Orders</h2>
                            <span class="section-desc">Showing your latest purchase history</span>
                        </div>
                        <?php if (!empty($recentOrders)): ?>
                            <a href="/account/orders" class="btn btn-secondary btn-sm">
                                <span>View All Orders</span>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
                            </a>
                        <?php endif; ?>
                    </div>

                    <?php if (empty($recentOrders)): ?>
                        <!-- Empty State -->
                        <div class="account-empty-card">
                            <div class="empty-card-icon">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                                    <line x1="3" y1="6" x2="21" y2="6"/>
                                    <path d="M16 10a4 4 0 0 1-8 0"/>
                                </svg>
                            </div>
                            <h3 class="empty-card-title">No orders placed yet</h3>
                            <p class="empty-card-desc">When you purchase high-performance gadgets, laptops, or accessories, your order tracking and receipts will appear here.</p>
                            <a href="/shop" class="btn btn-primary btn-md">
                                Start Shopping
                            </a>
                        </div>
                    <?php else: ?>
                        <!-- Desktop / Tablet Table View (PRD Section 67) -->
                        <div class="recent-orders-table-wrap">
                            <table class="recent-orders-table" id="table-recent-orders">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Date</th>
                                        <th>Total</th>
                                        <th>Payment</th>
                                        <th>Status</th>
                                        <th style="text-align: right;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentOrders as $ord): ?>
                                        <?php
                                            $ordNum = $ord['order_number'] ?? '';
                                            $displayNum = str_starts_with($ordNum, 'ORD-') ? substr($ordNum, 4) : $ordNum;
                                            $placedDate = !empty($ord['placed_at']) ? date('d M Y', strtotime($ord['placed_at'])) : date('d M Y');
                                            $totAmt = (float) ($ord['total_amount'] ?? 0);
                                            $payMethod = $ord['payment_method'] ?? 'zinipay';
                                            $payStatus = $ord['payment_status'] ?? 'pending';
                                            $ordStatus = $ord['order_status'] ?? 'pending';
                                        ?>
                                        <tr class="order-row">
                                            <td class="col-order-id">
                                                <span class="order-id-pill" data-order-number="<?= View::e($ordNum) ?>">
                                                    Order #<?= View::e($displayNum) ?>
                                                </span>
                                            </td>
                                            <td class="col-date">
                                                <span class="date-text"><?= View::e($placedDate) ?></span>
                                            </td>
                                            <td class="col-total">
                                                <strong class="total-text">৳<?= number_format($totAmt, 0) ?></strong>
                                            </td>
                                            <td class="col-payment">
                                                <div class="payment-cell-wrap">
                                                    <span class="payment-method-name"><?= $payMethod === 'cod' ? 'COD' : 'ZiniPay' ?></span>
                                                    <?php if ($payStatus === 'completed'): ?>
                                                        <span class="status-badge badge-success">Paid</span>
                                                    <?php elseif ($payStatus === 'failed'): ?>
                                                        <span class="status-badge badge-danger">Failed</span>
                                                    <?php else: ?>
                                                        <span class="status-badge badge-warning">Pending</span>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td class="col-status">
                                                <span class="order-status-pill status-<?= View::e($ordStatus) ?>">
                                                    <?= ucfirst(View::e($ordStatus)) ?>
                                                </span>
                                            </td>
                                            <td class="col-action" style="text-align: right;">
                                                <a href="/order-success/<?= urlencode($ordNum) ?>" class="btn-table-action" title="View Order Details">
                                                    <span>View Details</span>
                                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Mobile Cards Layout (PRD Section 67: Mobile cards instead of table) -->
                        <div class="recent-orders-mobile-list">
                            <?php foreach ($recentOrders as $ord): ?>
                                <?php
                                    $ordNum = $ord['order_number'] ?? '';
                                    $displayNum = str_starts_with($ordNum, 'ORD-') ? substr($ordNum, 4) : $ordNum;
                                    $placedDate = !empty($ord['placed_at']) ? date('d M Y', strtotime($ord['placed_at'])) : date('d M Y');
                                    $totAmt = (float) ($ord['total_amount'] ?? 0);
                                    $payMethod = $ord['payment_method'] ?? 'zinipay';
                                    $payStatus = $ord['payment_status'] ?? 'pending';
                                    $ordStatus = $ord['order_status'] ?? 'pending';
                                ?>
                                <div class="order-mobile-card">
                                    <div class="mobile-card-top">
                                        <span class="order-id-pill">Order #<?= View::e($displayNum) ?></span>
                                        <span class="order-status-pill status-<?= View::e($ordStatus) ?>">
                                            <?= ucfirst(View::e($ordStatus)) ?>
                                        </span>
                                    </div>
                                    <div class="mobile-card-row">
                                        <span class="m-label">Placed On</span>
                                        <span class="m-val"><?= View::e($placedDate) ?></span>
                                    </div>
                                    <div class="mobile-card-row">
                                        <span class="m-label">Grand Total</span>
                                        <span class="m-val total-highlight">৳<?= number_format($totAmt, 0) ?></span>
                                    </div>
                                    <div class="mobile-card-row">
                                        <span class="m-label">Payment</span>
                                        <span class="m-val">
                                            <?= $payMethod === 'cod' ? 'COD' : 'ZiniPay' ?> &bull; 
                                            <span class="badge-mini badge-<?= $payStatus === 'completed' ? 'success' : ($payStatus === 'failed' ? 'danger' : 'warning') ?>">
                                                <?= ucfirst($payStatus) ?>
                                            </span>
                                        </span>
                                    </div>
                                    <div class="mobile-card-actions">
                                        <a href="/order-success/<?= urlencode($ordNum) ?>" class="btn btn-secondary btn-sm btn-block">
                                            View Order Receipt
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                </section>

            </main>

        </div>

    </div>
</div>
