<?php
    /**
     * Customer Orders Listing View (Specification Section 8)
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

            <!-- Sidebar Partial -->
            <?php require __DIR__ . '/partials/sidebar.php'; ?>

            <!-- Main Orders Content (Section 8) -->
            <main class="account-main-content">
                
                <!-- Page Title & Top Action Bar -->
                <div class="account-section-header">
                    <div class="section-title-wrap">
                        <h1 class="page-main-heading">My Orders</h1>
                        <p class="section-subtitle">Manage your purchases, track live shipping status, and request cancellation or returns.</p>
                    </div>
                    <div class="header-extra-action">
                        <a href="<?= url('/account/track-order') ?>" class="btn btn-secondary btn-sm" title="Track with visual timeline">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/>
                                <polyline points="12 6 12 12 16 14"/>
                            </svg>
                            <span>Live Tracking</span>
                        </a>
                    </div>
                </div>

                <!-- Status Filter Tabs (Section 8) -->
                <div class="orders-filter-bar" aria-label="Filter Orders by Status">
                    <div class="order-filter-tabs">
                        <?php foreach ($tabs as $key => $label): ?>
                            <?php 
                                $isActive = ($filter === $key);
                                $count = (int) ($statusCounts[$key] ?? 0);
                            ?>
                            <a href="<?= url('/account/orders' . ($key !== 'all' ? '?status=' . $key : '')) ?>" 
                               class="order-filter-pill <?= $isActive ? 'active' : '' ?>"
                               data-status="<?= View::e($key) ?>">
                                <span><?= View::e($label) ?></span>
                                <span class="pill-count"><?= $count ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <?php if (empty($orders)): ?>
                    <!-- Meaningful Empty State (Section 25) -->
                    <div class="account-empty-card">
                        <div class="empty-card-icon">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                                <line x1="3" y1="6" x2="21" y2="6"/>
                                <path d="M16 10a4 4 0 0 1-8 0"/>
                            </svg>
                        </div>
                        <h3 class="empty-card-title">
                            <?= $filter === 'all' ? "You haven't placed any orders yet" : "No {$tabs[$filter]} orders found" ?>
                        </h3>
                        <p class="empty-card-desc">
                            <?= $filter === 'all' 
                                ? 'Find the best gear, components, and electronics in our store.' 
                                : "You currently have no orders matching the '{$tabs[$filter]}' filter criteria." ?>
                        </p>
                        <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
                            <?php if ($filter !== 'all'): ?>
                                <a href="<?= url('/account/orders') ?>" class="btn btn-secondary">View All Orders</a>
                            <?php endif; ?>
                            <a href="<?= url('/products') ?>" class="btn btn-primary">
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

                    <!-- Desktop Orders Table (Section 8) -->
                    <div class="account-card hide-mobile" style="padding: 0; overflow: hidden; margin-bottom: 24px;">
                        <div class="account-table-responsive">
                            <table class="account-table" aria-label="Customer Orders Table">
                                <thead>
                                    <tr>
                                        <th scope="col">Order ID</th>
                                        <th scope="col">Date Placed</th>
                                        <th scope="col">Items</th>
                                        <th scope="col">Total Amount</th>
                                        <th scope="col">Payment</th>
                                        <th scope="col">Order Status</th>
                                        <th scope="col" style="text-align: right;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orders as $order): ?>
                                        <?php
                                            $orderNum = $order['order_number'] ?? ('#' . $order['id']);
                                            $status = strtolower((string) ($order['order_status'] ?? 'pending'));
                                            $payStatus = strtolower((string) ($order['payment_status'] ?? 'pending'));
                                            $date = !empty($order['placed_at']) ? date('d M Y, h:i A', strtotime((string)$order['placed_at'])) : date('d M Y');
                                            $total = number_format((float) ($order['total_amount'] ?? 0), 0);
                                            $itemCount = (int) ($order['item_count'] ?? 1);
                                            $isCancellable = in_array($status, ['pending', 'confirmed', 'processing'], true);
                                        ?>
                                        <tr class="order-table-row" id="order-row-<?= View::e($orderNum) ?>">
                                            <td>
                                                <a href="<?= url('/account/orders/' . $orderNum) ?>" class="order-id-link font-mono" title="View details for #<?= View::e($orderNum) ?>">
                                                    #<?= View::e($orderNum) ?>
                                                </a>
                                            </td>
                                            <td>
                                                <span class="order-date-text"><?= $date ?></span>
                                            </td>
                                            <td>
                                                <span class="order-items-badge">
                                                    <?= $itemCount ?> <?= $itemCount === 1 ? 'Product' : 'Products' ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="order-amount-text font-mono font-bold">৳<?= $total ?></span>
                                            </td>
                                            <td>
                                                <span class="account-badge badge-payment-<?= $payStatus ?>">
                                                    <?= ucfirst($payStatus) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="account-badge badge-<?= $status ?>">
                                                    <?= ucfirst($status) ?>
                                                </span>
                                            </td>
                                            <td style="text-align: right;">
                                                <div class="order-row-actions">
                                                    <a href="<?= url('/account/track-order?order=' . $orderNum) ?>" class="btn btn-ghost btn-xs" title="Track Shipment">
                                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                                        <span>Track</span>
                                                    </a>
                                                    <a href="<?= url('/account/orders/' . $orderNum) ?>" class="btn btn-secondary btn-xs" title="View Order Details">
                                                        <span>Details</span>
                                                    </a>
                                                    <?php if ($isCancellable): ?>
                                                        <button type="button" class="btn btn-danger-outline btn-xs" onclick="openCancelOrderModal('<?= View::e($orderNum) ?>')" title="Cancel Order">
                                                            <span>Cancel</span>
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

                    <!-- Mobile Order Cards List (Section 23) -->
                    <div class="account-mobile-cards show-mobile">
                        <?php foreach ($orders as $order): ?>
                            <?php
                                $orderNum = $order['order_number'] ?? ('#' . $order['id']);
                                $status = strtolower((string) ($order['order_status'] ?? 'pending'));
                                $payStatus = strtolower((string) ($order['payment_status'] ?? 'pending'));
                                $date = !empty($order['placed_at']) ? date('d M Y', strtotime((string)$order['placed_at'])) : date('d M Y');
                                $total = number_format((float) ($order['total_amount'] ?? 0), 0);
                                $itemCount = (int) ($order['item_count'] ?? 1);
                                $isCancellable = in_array($status, ['pending', 'confirmed', 'processing'], true);
                            ?>
                            <div class="account-order-card">
                                <div class="order-card-header">
                                    <span class="order-card-id font-mono font-bold">#<?= View::e($orderNum) ?></span>
                                    <span class="account-badge badge-<?= $status ?>"><?= ucfirst($status) ?></span>
                                </div>
                                <div class="order-card-meta">
                                    <span class="meta-date"><?= $date ?></span>
                                    <span class="meta-dot">•</span>
                                    <span class="meta-items"><?= $itemCount ?> <?= $itemCount === 1 ? 'item' : 'items' ?></span>
                                    <span class="meta-dot">•</span>
                                    <span class="meta-pay badge-payment-<?= $payStatus ?>"><?= ucfirst($payStatus) ?></span>
                                </div>
                                <div class="order-card-footer">
                                    <div class="order-card-total font-mono">৳<?= $total ?></div>
                                    <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                                        <a href="<?= url('/account/track-order?order=' . $orderNum) ?>" class="btn btn-ghost btn-sm">Track</a>
                                        <a href="<?= url('/account/orders/' . $orderNum) ?>" class="btn btn-secondary btn-sm">Details</a>
                                        <?php if ($isCancellable): ?>
                                            <button type="button" class="btn btn-danger-outline btn-sm" onclick="openCancelOrderModal('<?= View::e($orderNum) ?>')">Cancel</button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Pagination Controls -->
                    <?php if ($lastPage > 1): ?>
                        <div class="account-pagination">
                            <span class="pagination-info">
                                Showing <?= count($orders) ?> of <?= $total ?> orders
                            </span>
                            <div class="pagination-controls">
                                <?php if ($currentPage > 1): ?>
                                    <a href="<?= url('/account/orders?page=' . ($currentPage - 1) . ($filter !== 'all' ? '&status=' . $filter : '')) ?>" class="btn btn-ghost btn-sm">
                                        ← Previous
                                    </a>
                                <?php endif; ?>

                                <?php for ($p = 1; $p <= $lastPage; $p++): ?>
                                    <?php if ($p === 1 || $p === $lastPage || abs($p - $currentPage) <= 2): ?>
                                        <a href="<?= url('/account/orders?page=' . $p . ($filter !== 'all' ? '&status=' . $filter : '')) ?>" 
                                           class="pagination-page-btn <?= $p === $currentPage ? 'active' : '' ?>">
                                            <?= $p ?>
                                        </a>
                                    <?php elseif (abs($p - $currentPage) === 3): ?>
                                        <span class="pagination-ellipsis">…</span>
                                    <?php endif; ?>
                                <?php endfor; ?>

                                <?php if ($currentPage < $lastPage): ?>
                                    <a href="<?= url('/account/orders?page=' . ($currentPage + 1) . ($filter !== 'all' ? '&status=' . $filter : '')) ?>" class="btn btn-ghost btn-sm">
                                        Next →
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

<!-- Cancel Order Confirmation Modal (Specification Section 8) -->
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
            <button type="button" class="modal-close-btn" onclick="TechModal.close('cancel-order-modal')" aria-label="Close modal">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <form method="POST" id="cancel-order-form" action="">
            <?= csrf_field() ?>
            <input type="hidden" name="order_number" id="cancel-modal-order-input" value="" />

            <div class="account-modal-body">
                <p style="font-size: 14px; color: var(--text-secondary); margin-bottom: 16px;">
                    Are you sure you want to cancel this order? Once cancelled, your items will be released back to store inventory.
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
                <button type="button" class="btn btn-secondary" onclick="TechModal.close('cancel-order-modal')">
                    Keep Order
                </button>
                <button type="submit" class="btn btn-danger">
                    Cancel Order
                </button>
            </div>
        </form>
    </div>
</div>
