<?php
    /**
     * Customer Orders Listing View (PRD Section 67: My Orders & Worklog Step 29)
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
    $filter = strtolower(trim($currentStatus ?? 'all'));
    $tabs = [
        'all' => 'All Orders',
        'pending' => 'Pending',
        'processing' => 'Processing',
        'shipped' => 'Shipped',
        'delivered' => 'Delivered',
        'cancelled' => 'Cancelled',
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

            <!-- Sidebar Partial (PRD Section 65) -->
            <?php require __DIR__ . '/partials/sidebar.php'; ?>

            <!-- Main Orders Content (PRD Section 67) -->
            <main class="account-main-content">
                
                <!-- Page Title & Top Action Bar -->
                <div class="account-section-header">
                    <div class="section-title-wrap">
                        <h1 class="page-main-heading">My Orders</h1>
                        <p class="section-subtitle">View your purchase history, check real-time shipment status, and download invoices.</p>
                    </div>
                    <div class="header-extra-action">
                        <a href="/track-order" class="btn btn-secondary btn-sm" title="Track with Order ID & Phone">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/>
                                <polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/>
                            </svg>
                            <span>Quick Track</span>
                        </a>
                    </div>
                </div>

                <!-- Status Filter Tabs (PRD Section 67) -->
                <div class="orders-filter-bar" aria-label="Filter Orders by Status">
                    <div class="order-filter-tabs">
                        <?php foreach ($tabs as $key => $label): ?>
                            <?php 
                                $isActive = ($filter === $key);
                                $count = (int) ($statusCounts[$key] ?? 0);
                            ?>
                            <a href="/account/orders<?= $key !== 'all' ? '?status=' . $key : '' ?>" 
                               class="order-filter-pill <?= $isActive ? 'active' : '' ?>"
                               data-status="<?= View::e($key) ?>">
                                <span><?= View::e($label) ?></span>
                                <span class="pill-count"><?= $count ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <?php if (empty($orders)): ?>
                    <!-- Empty State (PRD Section 67) -->
                    <div class="account-empty-card">
                        <div class="empty-card-icon">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                                <line x1="3" y1="6" x2="21" y2="6"/>
                                <path d="M16 10a4 4 0 0 1-8 0"/>
                            </svg>
                        </div>
                        <h3 class="empty-card-title">
                            <?= $filter === 'all' ? 'No orders placed yet' : 'No ' . ucfirst($filter) . ' orders found' ?>
                        </h3>
                        <p class="empty-card-desc">
                            <?= $filter === 'all' 
                                ? 'Browse our high-performance devices, flagships, and accessories to find your next upgrade.' 
                                : 'You currently do not have any orders with status "' . ucfirst($filter) . '".' ?>
                        </p>
                        <div class="empty-card-actions">
                            <a href="/shop" class="btn btn-primary btn-md">Start Shopping</a>
                            <?php if ($filter !== 'all'): ?>
                                <a href="/account/orders" class="btn btn-secondary btn-md">View All Orders</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php else: ?>

                    <!-- Desktop / Tablet Table View (PRD Section 67) -->
                    <div class="recent-orders-table-wrap">
                        <table class="recent-orders-table" id="table-my-orders">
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
                                <?php foreach ($orders as $ord): ?>
                                    <?php
                                        $ordNum = $ord['order_number'] ?? '';
                                        $displayNum = str_starts_with($ordNum, 'ORD-') ? substr($ordNum, 4) : $ordNum;
                                        $placedDate = !empty($ord['placed_at']) ? date('d M Y', strtotime($ord['placed_at'])) : date('d M Y');
                                        $totAmt = (float) ($ord['total_amount'] ?? 0);
                                        $payMethod = $ord['payment_method'] ?? 'zinipay';
                                        $payStatus = $ord['payment_status'] ?? 'pending';
                                        $ordStatus = $ord['order_status'] ?? 'pending';
                                        $itemCount = (int) ($ord['item_count'] ?? 1);
                                    ?>
                                    <tr class="order-row">
                                        <td class="col-order-id">
                                            <a href="/account/orders/<?= urlencode($ordNum) ?>" class="order-id-link">
                                                <span class="order-id-pill" data-order-number="<?= View::e($ordNum) ?>">
                                                    Order #<?= View::e($displayNum) ?>
                                                </span>
                                            </a>
                                            <span class="item-count-subtext"><?= $itemCount ?> <?= $itemCount === 1 ? 'item' : 'items' ?></span>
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
                                            <a href="/account/orders/<?= urlencode($ordNum) ?>" class="btn-table-action" title="View Order Details & Timeline">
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
                    <div class="recent-orders-mobile-list" aria-label="Orders Mobile View">
                        <?php foreach ($orders as $ord): ?>
                            <?php
                                $ordNum = $ord['order_number'] ?? '';
                                $displayNum = str_starts_with($ordNum, 'ORD-') ? substr($ordNum, 4) : $ordNum;
                                $placedDate = !empty($ord['placed_at']) ? date('d M Y', strtotime($ord['placed_at'])) : date('d M Y');
                                $totAmt = (float) ($ord['total_amount'] ?? 0);
                                $payMethod = $ord['payment_method'] ?? 'zinipay';
                                $payStatus = $ord['payment_status'] ?? 'pending';
                                $ordStatus = $ord['order_status'] ?? 'pending';
                                $itemCount = (int) ($ord['item_count'] ?? 1);
                            ?>
                            <div class="order-mobile-card">
                                <div class="mobile-card-top">
                                    <div>
                                        <span class="order-id-pill">Order #<?= View::e($displayNum) ?></span>
                                        <span class="m-subtext"><?= $itemCount ?> <?= $itemCount === 1 ? 'item' : 'items' ?></span>
                                    </div>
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
                                    <a href="/account/orders/<?= urlencode($ordNum) ?>" class="btn btn-primary btn-sm btn-block">
                                        View Details & Tracking
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Pagination Controls -->
                    <?php if ($lastPage > 1): ?>
                        <nav class="pagination-wrap" aria-label="Orders Pagination">
                            <ul class="pagination-list">
                                <?php if ($currentPage > 1): ?>
                                    <li class="page-item">
                                        <a href="/account/orders?<?= http_build_query(array_merge($_GET, ['page' => $currentPage - 1])) ?>" class="page-link">&laquo; Prev</a>
                                    </li>
                                <?php endif; ?>

                                <?php for ($p = 1; $p <= $lastPage; $p++): ?>
                                    <li class="page-item <?= $p === $currentPage ? 'active' : '' ?>">
                                        <a href="/account/orders?<?= http_build_query(array_merge($_GET, ['page' => $p])) ?>" class="page-link"><?= $p ?></a>
                                    </li>
                                <?php endfor; ?>

                                <?php if ($currentPage < $lastPage): ?>
                                    <li class="page-item">
                                        <a href="/account/orders?<?= http_build_query(array_merge($_GET, ['page' => $currentPage + 1])) ?>" class="page-link">Next &raquo;</a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                    <?php endif; ?>

                <?php endif; ?>

            </main>

        </div>

    </div>
</div>
