<?php
/**
 * Admin Orders Listing View (PRD Section 90)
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

$currentStatus = $filters['status'] ?? 'all';
?>

<style>
.admin-orders-page { max-width: 1400px; margin: 0 auto; padding-bottom: 40px; }
.admin-page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px; }
.admin-page-title { font-size: 22px; font-weight: 700; color: #FFF; margin-bottom: 4px; }
.admin-page-subtitle { font-size: 13px; color: var(--admin-muted); }
.admin-alert { padding: 12px 16px; border-radius: 8px; font-size: 13px; margin-bottom: 20px; display: flex; align-items: center; gap: 8px; }
.admin-alert-success { background: rgba(16, 185, 129, 0.12); border: 1px solid rgba(16, 185, 129, 0.3); color: #34D399; }
.admin-alert-danger { background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.3); color: #F87171; }
.admin-kpi-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 24px; }
.admin-kpi-card { background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 20px; display: flex; align-items: center; gap: 16px; }
.kpi-icon-wrap { width: 48px; height: 48px; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.kpi-info { display: flex; flex-direction: column; gap: 4px; }
.kpi-label { font-size: 11px; font-weight: 600; color: var(--admin-muted); text-transform: uppercase; letter-spacing: 0.04em; }
.kpi-value { font-size: 22px; font-weight: 700; color: #FFF; line-height: 1.1; }
.admin-tabs-nav { display: flex; gap: 8px; overflow-x: auto; padding-bottom: 8px; margin-bottom: 20px; -webkit-overflow-scrolling: touch; }
.admin-tab-pill { padding: 7px 13px; background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 20px; color: var(--admin-muted); text-decoration: none; font-size: 12px; font-weight: 500; display: inline-flex; align-items: center; gap: 6px; white-space: nowrap; transition: all 0.15s; }
.admin-tab-pill:hover { background: rgba(255,255,255,0.05); color: #FFF; }
.admin-tab-pill.active { background: var(--admin-accent); border-color: var(--admin-accent); color: #FFF; }
.tab-count { background: rgba(255,255,255,0.15); padding: 1px 6px; border-radius: 9999px; font-size: 10px; font-weight: 600; }
.admin-card { background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; overflow: hidden; margin-bottom: 20px; }
.filter-card { padding: 16px; }
.orders-filter-form { display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end; }
.filter-field { display: flex; flex-direction: column; gap: 6px; }
.search-field { flex: 1; min-width: 220px; }
.filter-field label { font-size: 11px; font-weight: 600; color: var(--admin-muted); text-transform: uppercase; }
.input-with-icon { position: relative; }
.input-with-icon svg { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: var(--admin-muted); }
.input-with-icon input { width: 100%; padding: 8px 12px 8px 32px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 6px; color: #FFF; font-size: 13px; }
.filter-field select, .filter-field input[type="date"] { padding: 8px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 6px; color: #FFF; font-size: 13px; }
.filter-actions { display: flex; gap: 8px; align-items: center; }
.admin-btn { padding: 8px 16px; border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; transition: background 0.15s; border: none; }
.admin-btn-primary { background: var(--admin-accent); color: #FFF; }
.admin-btn-primary:hover { background: var(--admin-accent-hover); }
.admin-btn-secondary { background: #0E1117; border: 1px solid var(--admin-border); color: #FFF; }
.admin-btn-secondary:hover { background: rgba(255,255,255,0.05); }
.btn-sm { padding: 6px 12px; font-size: 12px; border-radius: 5px; }
.table-responsive { overflow-x: auto; }
.admin-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.admin-table th { background: #0E1117; padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; text-transform: uppercase; color: var(--admin-muted); border-bottom: 1px solid var(--admin-border); }
.admin-table td { padding: 14px 16px; border-bottom: 1px solid var(--admin-border); vertical-align: middle; }
.admin-table tr:hover td { background: rgba(255, 255, 255, 0.02); }
.order-id-link { color: #60A5FA; font-weight: 600; text-decoration: none; font-family: monospace; font-size: 13px; }
.order-id-link:hover { text-decoration: underline; }
.customer-cell { display: flex; flex-direction: column; gap: 2px; }
.customer-name { color: #FFF; font-size: 13px; }
.customer-subtext { color: var(--admin-muted); font-size: 11px; }
.items-preview-cell { display: flex; align-items: center; gap: 8px; }
.item-preview-thumb { width: 32px; height: 32px; border-radius: 6px; object-fit: cover; border: 1px solid var(--admin-border); }
.item-preview-thumb-placeholder { width: 32px; height: 32px; border-radius: 6px; background: #0E1117; border: 1px solid var(--admin-border); display: flex; align-items: center; justify-content: center; font-size: 14px; }
.item-count-badge { font-size: 11px; color: var(--admin-muted); }
.order-total-amount { color: #FFF; font-size: 14px; }
.payment-cell { display: flex; flex-direction: column; gap: 4px; }
.method-pill { font-size: 10px; font-weight: 600; padding: 2px 6px; border-radius: 4px; text-transform: uppercase; display: inline-block; width: fit-content; }
.method-zinipay { background: rgba(37, 99, 235, 0.15); color: #60A5FA; }
.method-cod { background: rgba(245, 158, 11, 0.15); color: #FBBF24; }
.payment-status-pill { font-size: 10px; font-weight: 600; padding: 2px 6px; border-radius: 4px; text-transform: capitalize; width: fit-content; }
.status-completed { background: rgba(16, 185, 129, 0.15); color: #34D399; }
.status-pending { background: rgba(245, 158, 11, 0.15); color: #FBBF24; }
.status-failed, .status-cancelled { background: rgba(239, 68, 68, 0.15); color: #F87171; }
.status-refunded { background: rgba(244, 63, 94, 0.15); color: #FB7185; }
.order-status-badge { font-size: 11px; font-weight: 600; padding: 3px 8px; border-radius: 9999px; text-transform: capitalize; display: inline-block; }
.order-status-badge.status-pending { background: rgba(245, 158, 11, 0.15); color: #FBBF24; border: 1px solid rgba(245, 158, 11, 0.3); }
.order-status-badge.status-confirmed { background: rgba(37, 99, 235, 0.15); color: #60A5FA; border: 1px solid rgba(37, 99, 235, 0.3); }
.order-status-badge.status-processing { background: rgba(139, 92, 246, 0.15); color: #A78BFA; border: 1px solid rgba(139, 92, 246, 0.3); }
.order-status-badge.status-packed { background: rgba(14, 165, 233, 0.15); color: #38BDF8; border: 1px solid rgba(14, 165, 233, 0.3); }
.order-status-badge.status-shipped { background: rgba(168, 85, 247, 0.15); color: #C084FC; border: 1px solid rgba(168, 85, 247, 0.3); }
.order-status-badge.status-delivered { background: rgba(16, 185, 129, 0.15); color: #34D399; border: 1px solid rgba(16, 185, 129, 0.3); }
.order-status-badge.status-cancelled, .order-status-badge.status-failed { background: rgba(239, 68, 68, 0.15); color: #F87171; border: 1px solid rgba(239, 68, 68, 0.3); }
.order-status-badge.status-returned, .order-status-badge.status-refunded { background: rgba(244, 63, 94, 0.15); color: #FB7185; border: 1px solid rgba(244, 63, 94, 0.3); }
.order-date { color: var(--admin-muted); font-size: 12px; }
.text-right { text-align: right; }
.text-center { text-align: center; }
.font-semibold { font-weight: 600; }
.table-empty-cell { padding: 48px 20px; text-align: center; color: var(--admin-muted); }
.empty-state-wrap { display: flex; flex-direction: column; align-items: center; gap: 8px; }
.admin-pagination-bar { display: flex; justify-content: space-between; align-items: center; padding: 14px 20px; border-top: 1px solid var(--admin-border); flex-wrap: wrap; gap: 12px; font-size: 13px; }
.pagination-info { color: var(--admin-muted); }
.pagination-links { display: flex; gap: 4px; align-items: center; }
.page-link { padding: 5px 10px; border-radius: 5px; background: #0E1117; border: 1px solid var(--admin-border); color: #FFF; text-decoration: none; font-size: 12px; }
.page-link.active { background: var(--admin-accent); border-color: var(--admin-accent); }
.page-link:hover:not(.active) { background: rgba(255,255,255,0.05); }
.page-ellipsis { color: var(--admin-muted); padding: 0 4px; }
</style>

<div class="admin-orders-page">

    <!-- Header & KPIs -->
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-title">Orders Management</h1>
            <p class="admin-page-subtitle">Track, inspect, and fulfill hardware customer orders across all payment gateways.</p>
        </div>
    </div>

    <!-- Flash Alerts -->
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

    <!-- KPI Summary Cards -->
    <div class="admin-kpi-grid">
        <div class="admin-kpi-card">
            <div class="kpi-icon-wrap" style="background: rgba(37, 99, 235, 0.15); color: #60A5FA;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
            </div>
            <div class="kpi-info">
                <span class="kpi-label">Total Orders</span>
                <span class="kpi-value"><?= number_format($kpis['total_orders'] ?? 0) ?></span>
            </div>
        </div>

        <div class="admin-kpi-card">
            <div class="kpi-icon-wrap" style="background: rgba(245, 158, 11, 0.15); color: #FBBF24;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
            <div class="kpi-info">
                <span class="kpi-label">Pending / Processing</span>
                <span class="kpi-value"><?= number_format($kpis['pending_processing'] ?? 0) ?></span>
            </div>
        </div>

        <div class="admin-kpi-card">
            <div class="kpi-icon-wrap" style="background: rgba(16, 185, 129, 0.15); color: #34D399;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <div class="kpi-info">
                <span class="kpi-label">Delivered Orders</span>
                <span class="kpi-value"><?= number_format($kpis['delivered'] ?? 0) ?></span>
            </div>
        </div>

        <div class="admin-kpi-card">
            <div class="kpi-icon-wrap" style="background: rgba(139, 92, 246, 0.15); color: #A78BFA;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            </div>
            <div class="kpi-info">
                <span class="kpi-label">Gross Revenue</span>
                <span class="kpi-value">৳<?= number_format((float) ($kpis['total_revenue'] ?? 0), 2) ?></span>
            </div>
        </div>
    </div>

    <!-- Status Tabs (PRD Section 90) -->
    <div class="admin-tabs-nav">
        <?php
        $tabs = [
            'all' => ['label' => 'All Orders', 'count' => $statusCounts['all'] ?? 0],
            'pending' => ['label' => 'Pending', 'count' => $statusCounts['pending'] ?? 0],
            'confirmed' => ['label' => 'Confirmed', 'count' => $statusCounts['confirmed'] ?? 0],
            'processing' => ['label' => 'Processing', 'count' => $statusCounts['processing'] ?? 0],
            'packed' => ['label' => 'Packed', 'count' => $statusCounts['packed'] ?? 0],
            'shipped' => ['label' => 'Shipped', 'count' => $statusCounts['shipped'] ?? 0],
            'delivered' => ['label' => 'Delivered', 'count' => $statusCounts['delivered'] ?? 0],
            'cancelled' => ['label' => 'Cancelled', 'count' => $statusCounts['cancelled'] ?? 0],
            'returned' => ['label' => 'Returned', 'count' => $statusCounts['returned'] ?? 0],
            'refunded' => ['label' => 'Refunded', 'count' => $statusCounts['refunded'] ?? 0],
        ];

        // Build query string helper excluding status
        $baseParams = $filters;
        unset($baseParams['status']);
        ?>
        <?php foreach ($tabs as $key => $tab): ?>
            <?php
            $tabParams = array_merge($baseParams, ['status' => $key]);
            $tabUrl = '/admin/orders?' . http_build_query(array_filter($tabParams));
            $isActive = $currentStatus === $key;
            ?>
            <a href="<?= View::e($tabUrl) ?>" class="admin-tab-pill <?= $isActive ? 'active' : '' ?>">
                <span><?= View::e($tab['label']) ?></span>
                <span class="tab-count"><?= (int) $tab['count'] ?></span>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Filter & Search Toolbar (PRD Section 90) -->
    <div class="admin-card filter-card">
        <form action="/admin/orders" method="GET" class="orders-filter-form">
            <input type="hidden" name="status" value="<?= View::e($currentStatus) ?>">

            <div class="filter-field search-field">
                <label for="orderSearch">Search Orders</label>
                <div class="input-with-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text" id="orderSearch" name="search" value="<?= View::e($filters['search'] ?? '') ?>" placeholder="Order #, customer, email, phone...">
                </div>
            </div>

            <div class="filter-field">
                <label for="paymentMethod">Payment Method</label>
                <select id="paymentMethod" name="payment_method">
                    <option value="all" <?= ($filters['payment_method'] ?? 'all') === 'all' ? 'selected' : '' ?>>All Methods</option>
                    <option value="zinipay" <?= ($filters['payment_method'] ?? '') === 'zinipay' ? 'selected' : '' ?>>ZiniPay Escrow</option>
                    <option value="cod" <?= ($filters['payment_method'] ?? '') === 'cod' ? 'selected' : '' ?>>Cash on Delivery</option>
                </select>
            </div>

            <div class="filter-field">
                <label for="paymentStatus">Payment Status</label>
                <select id="paymentStatus" name="payment_status">
                    <option value="all" <?= ($filters['payment_status'] ?? 'all') === 'all' ? 'selected' : '' ?>>All Statuses</option>
                    <option value="pending" <?= ($filters['payment_status'] ?? '') === 'pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="completed" <?= ($filters['payment_status'] ?? '') === 'completed' ? 'selected' : '' ?>>Completed</option>
                    <option value="failed" <?= ($filters['payment_status'] ?? '') === 'failed' ? 'selected' : '' ?>>Failed</option>
                    <option value="refunded" <?= ($filters['payment_status'] ?? '') === 'refunded' ? 'selected' : '' ?>>Refunded</option>
                </select>
            </div>

            <div class="filter-field date-field">
                <label for="dateFrom">From Date</label>
                <input type="date" id="dateFrom" name="date_from" value="<?= View::e($filters['date_from'] ?? '') ?>">
            </div>

            <div class="filter-field date-field">
                <label for="dateTo">To Date</label>
                <input type="date" id="dateTo" name="date_to" value="<?= View::e($filters['date_to'] ?? '') ?>">
            </div>

            <div class="filter-actions">
                <button type="submit" class="admin-btn admin-btn-primary">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
                    <span>Filter</span>
                </button>
                <a href="/admin/orders" class="admin-btn admin-btn-secondary" title="Reset all filters">Reset</a>
            </div>
        </form>
    </div>

    <!-- Orders Table (PRD Section 90) -->
    <div class="admin-card table-card">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($orders)): ?>
                        <tr>
                            <td colspan="8" class="table-empty-cell">
                                <div class="empty-state-wrap">
                                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                                    <p>No orders found matching the selected filter criteria.</p>
                                    <a href="/admin/orders" class="admin-btn admin-btn-secondary btn-sm" style="margin-top: 10px;">Clear Filters</a>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($orders as $o): ?>
                            <?php
                            $oid = (int) $o['id'];
                            $orderStatus = strtolower((string) ($o['order_status'] ?? 'pending'));
                            $paymentStatus = strtolower((string) ($o['payment_status'] ?? 'pending'));
                            $paymentMethod = strtolower((string) ($o['payment_method'] ?? 'zinipay'));
                            $itemCount = (int) ($o['item_count'] ?? 1);
                            $placedAt = !empty($o['placed_at']) ? date('d M Y, h:i A', strtotime($o['placed_at'])) : date('d M Y, h:i A', strtotime($o['created_at']));
                            ?>
                            <tr>
                                <!-- Order ID -->
                                <td>
                                    <a href="/admin/orders/<?= $oid ?>" class="order-id-link">
                                        #<?= View::e($o['order_number'] ?? (string) $oid) ?>
                                    </a>
                                </td>

                                <!-- Customer Info -->
                                <td>
                                    <div class="customer-cell">
                                        <strong class="customer-name"><?= View::e($o['customer_name']) ?></strong>
                                        <span class="customer-subtext"><?= View::e($o['customer_phone']) ?></span>
                                        <span class="customer-subtext customer-email"><?= View::e($o['customer_email']) ?></span>
                                    </div>
                                </td>

                                <!-- Items -->
                                <td>
                                    <div class="items-preview-cell">
                                        <?php if (!empty($o['first_item_thumb'])): ?>
                                            <img src="<?= View::e($o['first_item_thumb']) ?>" alt="Product" class="item-preview-thumb">
                                        <?php else: ?>
                                            <span class="item-preview-thumb-placeholder">📦</span>
                                        <?php endif; ?>
                                        <span class="item-count-badge"><?= $itemCount ?> <?= $itemCount === 1 ? 'item' : 'items' ?></span>
                                    </div>
                                </td>

                                <!-- Total -->
                                <td>
                                    <strong class="order-total-amount">৳<?= number_format((float) $o['total_amount'], 2) ?></strong>
                                </td>

                                <!-- Payment -->
                                <td>
                                    <div class="payment-cell">
                                        <span class="method-pill method-<?= $paymentMethod ?>">
                                            <?= $paymentMethod === 'zinipay' ? 'ZiniPay' : 'COD' ?>
                                        </span>
                                        <span class="payment-status-pill status-<?= $paymentStatus ?>">
                                            <?= ucfirst($paymentStatus) ?>
                                        </span>
                                    </div>
                                </td>

                                <!-- Status Badge -->
                                <td>
                                    <span class="order-status-badge status-<?= $orderStatus ?>">
                                        <?= ucfirst($orderStatus) ?>
                                    </span>
                                </td>

                                <!-- Date -->
                                <td>
                                    <span class="order-date"><?= $placedAt ?></span>
                                </td>

                                <!-- Actions -->
                                <td class="text-right">
                                    <div class="table-actions-group">
                                        <a href="/admin/orders/<?= $oid ?>" class="admin-btn admin-btn-secondary btn-sm" title="View & Manage Order">
                                            <span>Details</span>
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
                                        </a>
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
            <div class="admin-pagination-bar">
                <span class="pagination-info">
                    Showing <strong><?= count($orders) ?></strong> of <strong><?= $total ?></strong> orders (Page <?= $currentPage ?> of <?= $totalPages ?>)
                </span>
                <div class="pagination-links">
                    <?php
                    $navParams = $filters;
                    if ($currentPage > 1):
                        $navParams['page'] = $currentPage - 1;
                    ?>
                        <a href="/admin/orders?<?= http_build_query(array_filter($navParams)) ?>" class="page-link prev-link">Previous</a>
                    <?php endif; ?>

                    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                        <?php if ($p === 1 || $p === $totalPages || abs($p - $currentPage) <= 2): ?>
                            <?php
                            $navParams['page'] = $p;
                            $isCurrent = $p === $currentPage;
                            ?>
                            <a href="/admin/orders?<?= http_build_query(array_filter($navParams)) ?>" class="page-link <?= $isCurrent ? 'active' : '' ?>">
                                <?= $p ?>
                            </a>
                        <?php elseif (abs($p - $currentPage) === 3): ?>
                            <span class="page-ellipsis">...</span>
                        <?php endif; ?>
                    <?php endfor; ?>

                    <?php if ($currentPage < $totalPages): ?>
                        <?php
                        $navParams['page'] = $currentPage + 1;
                        ?>
                        <a href="/admin/orders?<?= http_build_query(array_filter($navParams)) ?>" class="page-link next-link">Next</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

</div>
