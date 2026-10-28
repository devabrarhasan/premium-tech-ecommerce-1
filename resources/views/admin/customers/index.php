<?php
/**
 * Admin Customers Listing View
 * Minimal, Clean, & Premium Nexora Admin Interface.
 * 
 * @var array $customers
 * @var int $total
 * @var int $currentPage
 * @var int $totalPages
 * @var int $perPage
 * @var array $kpis
 * @var array $filters
 * @var string $pageTitle
 */

use App\Core\View;
use App\Core\Session;

$currentStatus = strtolower($filters['status'] ?? 'all');
$currentSort = strtolower($filters['sort'] ?? 'joined_desc');
$searchTerm = trim($filters['search'] ?? '');
$hasActiveFilters = !empty($searchTerm) || $currentStatus !== 'all' || $currentSort !== 'joined_desc';
?>

<div class="customers-page">

    <!-- 1. Header Section -->
    <div class="page-header">
        <div>
            <div class="title-row">
                <h1 class="page-title">Customers Management</h1>
                <span class="count-pill">
                    <?= number_format((int) ($kpis['total_customers'] ?? $total)) ?> Total Registered
                </span>
            </div>
            <p class="page-subtitle">Track registered customer profiles, transaction history, lifetime spend, and account statuses.</p>
        </div>

        <div class="header-actions">
            <a href="<?= url('/admin/customers') ?>" class="btn-refresh" data-tooltip="Refresh customer directory">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="23 4 23 10 17 10"></polyline>
                    <polyline points="1 20 1 14 7 14"></polyline>
                    <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
                </svg>
                <span>Refresh</span>
            </a>
        </div>
    </div>

    <!-- 2. Flash Alerts -->
    <?php if ($flashSuccess = Session::getFlash('success')): ?>
        <div class="alert alert-success">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            <span><?= View::e($flashSuccess) ?></span>
        </div>
    <?php endif; ?>

    <?php if ($flashError = Session::getFlash('error')): ?>
        <div class="alert alert-danger">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <span><?= View::e($flashError) ?></span>
        </div>
    <?php endif; ?>

    <!-- 3. Minimal KPI Cards -->
    <div class="stats-grid">
        <!-- Card 1: Total Customers (Orangish Theme) -->
        <div class="kpi-premium-card" style="border-top: 3.5px solid #EA580C !important; border-top-color: #EA580C !important;">
            <div>
                <div class="kpi-card-header">
                    <span class="kpi-card-label">Total Customers</span>
                    <div class="kpi-icon-bubble" style="background: #FFF7ED; color: #EA580C; border-color: #FFEDD5; box-shadow: 0 2px 6px rgba(234, 88, 12, 0.12);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </div>
                </div>
                <div class="card-metric-num">
                    <?= number_format((int) ($kpis['total_customers'] ?? 0)) ?>
                </div>
            </div>
            <div class="kpi-card-footer">
                <span>Account registry:</span>
                <span class="kpi-status-badge" style="color: #EA580C; background: #FFF7ED; border-color: #FFEDD5;">
                    Registered profiles
                </span>
            </div>
        </div>

        <!-- Card 2: Active Accounts (Emerald Theme) -->
        <div class="kpi-premium-card" style="border-top: 3.5px solid #10B981 !important; border-top-color: #10B981 !important;">
            <div>
                <div class="kpi-card-header">
                    <span class="kpi-card-label">Active Accounts</span>
                    <div class="kpi-icon-bubble" style="background: #ECFDF5; color: #059669; border-color: #A7F3D0; box-shadow: 0 2px 6px rgba(16, 185, 129, 0.12);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                    </div>
                </div>
                <div class="card-metric-num" style="color: #059669;">
                    <?= number_format((int) ($kpis['active_customers'] ?? 0)) ?>
                </div>
            </div>
            <div class="kpi-card-footer">
                <span>Buying status:</span>
                <span class="kpi-status-badge" style="color: #059669; background: #ECFDF5; border-color: #A7F3D0;">
                    Verified &amp; active
                </span>
            </div>
        </div>

        <!-- Card 3: Suspended / Inactive (Red Theme) -->
        <div class="kpi-premium-card" style="border-top: 3.5px solid #DC2626 !important; border-top-color: #DC2626 !important;">
            <div>
                <div class="kpi-card-header">
                    <span class="kpi-card-label">Suspended / Inactive</span>
                    <div class="kpi-icon-bubble" style="background: #FEF2F2; color: #DC2626; border-color: #FECACA; box-shadow: 0 2px 6px rgba(220, 38, 38, 0.12);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="4.93" y1="4.93" x2="19.07" y2="19.07"></line>
                        </svg>
                    </div>
                </div>
                <div class="card-metric-num" style="color: <?= (($kpis['banned_customers'] ?? 0) + ($kpis['inactive_customers'] ?? 0)) > 0 ? '#DC2626' : '#0F172A' ?>;">
                    <?= number_format((int) (($kpis['banned_customers'] ?? 0) + ($kpis['inactive_customers'] ?? 0))) ?>
                </div>
            </div>
            <div class="kpi-card-footer">
                <span>Access control:</span>
                <span class="kpi-status-badge" style="color: #DC2626; background: #FEF2F2; border-color: #FECACA;">
                    Restricted access
                </span>
            </div>
        </div>

        <!-- Card 4: Customer Lifetime Value (Amber Theme) -->
        <div class="kpi-premium-card" style="border-top: 3.5px solid #F59E0B !important; border-top-color: #F59E0B !important;">
            <div>
                <div class="kpi-card-header">
                    <span class="kpi-card-label">Customer Lifetime Value</span>
                    <div class="kpi-icon-bubble" style="background: #FFFBEB; color: #D97706; border-color: #FDE68A; box-shadow: 0 2px 6px rgba(245, 158, 11, 0.12);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="1" x2="12" y2="23"></line>
                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                        </svg>
                    </div>
                </div>
                <div class="card-metric-num" style="color: #D97706;">
                    $<?= number_format((float) ($kpis['total_revenue'] ?? 0), 2) ?>
                </div>
            </div>
            <div class="kpi-card-footer">
                <span>Revenue volume:</span>
                <span class="kpi-status-badge" style="color: #D97706; background: #FFFBEB; border-color: #FDE68A;">
                    Cumulative spend
                </span>
            </div>
        </div>
    </div>

    <!-- 4. Clean Filter Row -->
    <div class="filter-card">
        <form method="GET" action="<?= url('/admin/customers') ?>" class="filter-form" id="customers-filter-form" data-no-auto-submit="true">
            <!-- Search -->
            <div class="filter-search-box">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input 
                    type="text" 
                    name="search" 
                    id="customer-search-input"
                    value="<?= View::e($searchTerm) ?>" 
                    placeholder="Search by customer name, email, or phone..." 
                    autocomplete="off"
                    data-no-auto-submit="true"
                >
                <button type="button" id="search-clear-btn" class="search-clear-btn" title="Clear search" style="<?= !empty($searchTerm) ? 'display:flex;' : 'display:none;' ?>">
                    &times;
                </button>
                <span id="search-live-indicator" class="search-live-indicator" style="display:none;"></span>
            </div>

            <!-- Status Dropdown -->
            <select name="status" id="customer-status-select" class="filter-select select-narrow <?= $currentStatus !== 'all' ? 'filter-active' : '' ?>" data-no-auto-submit="true">
                <option value="all" <?= $currentStatus === 'all' ? 'selected' : '' ?>>All Statuses</option>
                <option value="active" <?= $currentStatus === 'active' ? 'selected' : '' ?>>Active Customers</option>
                <option value="inactive" <?= $currentStatus === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                <option value="banned" <?= $currentStatus === 'banned' ? 'selected' : '' ?>>Suspended / Banned</option>
            </select>

            <!-- Sort Dropdown -->
            <select name="sort" id="customer-sort-select" class="filter-select select-narrow <?= $currentSort !== 'joined_desc' ? 'filter-active' : '' ?>" data-no-auto-submit="true">
                <option value="joined_desc" <?= $currentSort === 'joined_desc' ? 'selected' : '' ?>>Newest Joined</option>
                <option value="joined_asc" <?= $currentSort === 'joined_asc' ? 'selected' : '' ?>>Oldest Joined</option>
                <option value="orders_desc" <?= $currentSort === 'orders_desc' ? 'selected' : '' ?>>Highest Orders</option>
                <option value="spent_desc" <?= $currentSort === 'spent_desc' ? 'selected' : '' ?>>Highest Spent</option>
                <option value="name_asc" <?= $currentSort === 'name_asc' ? 'selected' : '' ?>>Name (A-Z)</option>
            </select>

            <a href="<?= url('/admin/customers') ?>" id="btn-reset-filters" class="btn-reset" style="<?= $hasActiveFilters ? 'display:inline-flex;' : 'display:none;' ?>">
                Reset
            </a>
        </form>
    </div>

    <!-- 5. Minimal Customers Table Card -->
    <div class="table-card" id="customers-table-container">
        <!-- Touch scroll hint for mobile -->
        <div class="mobile-table-scroll-hint">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6"></polyline>
            </svg>
            <span>Swipe horizontally to view full customer details</span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="9 18 15 12 9 6"></polyline>
            </svg>
        </div>

        <div class="table-wrap">
            <table class="cust-table">
                <thead>
                    <tr>
                        <th style="padding-left: 20px;">Customer</th>
                        <th style="text-align: center;">Account</th>
                        <th style="text-align: center;">VIP</th>
                        <th style="text-align: center;">Status</th>
                        <th style="text-align: center;">Total Orders</th>
                        <th style="text-align: right;">Lifetime Spend</th>
                        <th>Joined Date</th>
                        <th style="padding-right: 20px; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($customers)): ?>
                        <tr>
                            <td colspan="8" class="empty-state-cell">
                                <div class="empty-box">
                                    <div class="empty-icon-wrap">
                                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                             <circle cx="12" cy="7" r="4"></circle>
                                        </svg>
                                    </div>
                                    <div class="empty-title">No Customers Found</div>
                                    <div class="empty-subtitle">No registered customer accounts match your current search query or status filter.</div>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($customers as $c): ?>
                            <?php
                                $status = strtolower($c['status'] ?? 'inactive');
                                $badgeClass = match ($status) {
                                    'active' => 'pill-active',
                                    'banned' => 'pill-banned',
                                    default => 'pill-inactive',
                                };
                                $statusLabel = match ($status) {
                                    'active' => 'Active',
                                    'banned' => 'Suspended',
                                    default => 'Inactive',
                                };

                                // Initials for Avatar
                                $words = explode(' ', trim((string) $c['name']));
                                $initials = '';
                                foreach (array_slice($words, 0, 2) as $w) {
                                    $initials .= strtoupper(mb_substr($w, 0, 1));
                                }
                                $initials = $initials ?: 'C';
                            ?>
                            <tr class="table-row">
                                <!-- Customer Info -->
                                <td style="padding-left: 20px;">
                                    <div class="customer-col">
                                        <div class="customer-avatar">
                                            <?php if (!empty($c['avatar'])): ?>
                                                <img src="<?= View::e($c['avatar']) ?>" alt="" class="avatar-img" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                <span class="avatar-text" style="display: none;"><?= $initials ?></span>
                                            <?php else: ?>
                                                <span class="avatar-text"><?= $initials ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="customer-info">
                                            <div class="customer-name-row">
                                                <a href="<?= url('/admin/customers/' . (int) $c['id']) ?>" class="customer-name" data-tooltip="View customer profile">
                                                    <?= View::e($c['name']) ?>
                                                </a>
                                                <?php if (!empty($c['email_verified_at'])): ?>
                                                    <span class="verified-icon" data-tooltip="Email Verified">
                                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                            <polyline points="20 6 9 17 4 12"></polyline>
                                                        </svg>
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="customer-email">
                                                <span><?= View::e($c['email']) ?></span>
                                                <?php if (!empty($c['phone'])): ?>
                                                    <span class="sep">&bull;</span>
                                                    <span><?= View::e($c['phone']) ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Account Verification Column -->
                                <td style="text-align: center;">
                                    <?php if (!empty($c['email_verified_at'])): ?>
                                        <span class="pill-verified" title="Verified: <?= date('M j, Y', strtotime($c['email_verified_at'])) ?>">
                                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="20 6 9 17 4 12"></polyline>
                                            </svg>
                                            <span>Verified</span>
                                        </span>
                                    <?php else: ?>
                                        <span class="pill-unverified" title="Email pending verification">
                                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <circle cx="12" cy="12" r="10"></circle>
                                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                            </svg>
                                            <span>Not Verified</span>
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <!-- VIP Subscriber Column -->
                                <td style="text-align: center;">
                                    <?php if (!empty($c['is_vip'])): ?>
                                        <span class="pill-vip-yes" title="Subscribed to VIP Newsletter">
                                            <svg width="10" height="10" viewBox="0 0 24 24" fill="currentColor">
                                                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                                            </svg>
                                            <span>Yes</span>
                                        </span>
                                    <?php else: ?>
                                        <span class="pill-vip-no" title="Not subscribed to VIP Newsletter">
                                            <span>No</span>
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <!-- Status Badge -->
                                <td style="text-align: center;">
                                    <span class="status-pill <?= $badgeClass ?>">
                                        <span class="status-dot"></span>
                                        <span><?= $statusLabel ?></span>
                                    </span>
                                </td>

                                <!-- Total Orders -->
                                <td style="text-align: center;">
                                    <span class="order-count-pill">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                                            <line x1="3" y1="6" x2="21" y2="6"></line>
                                            <path d="M16 10a4 4 0 0 1-8 0"></path>
                                        </svg>
                                        <span><?= (int) ($c['total_orders'] ?? 0) ?> orders</span>
                                    </span>
                                </td>

                                <!-- Lifetime Spend -->
                                <td style="text-align: right;">
                                    <div class="spend-value">
                                        $<?= number_format((float) ($c['total_spent'] ?? 0), 2) ?>
                                    </div>
                                </td>

                                <!-- Joined Date -->
                                <td>
                                    <div class="date-col">
                                        <span class="date-main"><?= date('M j, Y', strtotime($c['created_at'])) ?></span>
                                        <span class="date-sub"><?= date('h:i A', strtotime($c['created_at'])) ?></span>
                                    </div>
                                </td>

                                <!-- Actions (Products Style Icon) -->
                                <td style="padding-right: 20px; text-align: right;">
                                    <div class="actions-group" style="justify-content: flex-end;">
                                        <a href="<?= url('/admin/customers/' . (int) $c['id']) ?>" class="btn-act btn-act-view" data-tooltip="View Customer Profile" aria-label="View Customer Profile">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- 6. Pagination Footer -->
        <?php if (!empty($customers) && ($totalPages ?? 1) > 1): ?>
            <div class="pagination-footer">
                <div class="pagination-text">
                    Showing <strong><?= count($customers) ?></strong> of <strong><?= number_format((int) $total) ?></strong> registered customers
                </div>
                <div class="pagination-links">
                    <?php 
                        $queryArgs = $filters;
                        unset($queryArgs['page']);
                        $queryString = http_build_query(array_filter($queryArgs));
                        $basePageUrl = url('/admin/customers') . '?' . ($queryString ? $queryString . '&' : '');
                    ?>
                    <?php if ($currentPage > 1): ?>
                        <a href="<?= $basePageUrl ?>page=<?= $currentPage - 1 ?>" class="pg-link" data-ajax-page="true">&laquo; Prev</a>
                    <?php endif; ?>

                    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                        <?php if ($p == 1 || $p == $totalPages || abs($p - $currentPage) <= 2): ?>
                            <a href="<?= $basePageUrl ?>page=<?= $p ?>" class="pg-num <?= $p == $currentPage ? 'pg-active' : '' ?>" data-ajax-page="true">
                                <?= $p ?>
                            </a>
                        <?php elseif (abs($p - $currentPage) == 3): ?>
                            <span class="pg-dots">...</span>
                        <?php endif; ?>
                    <?php endfor; ?>

                    <?php if ($currentPage < $totalPages): ?>
                        <a href="<?= $basePageUrl ?>page=<?= $currentPage + 1 ?>" class="pg-link" data-ajax-page="true">Next &raquo;</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
/* Modern Nexora Admin Customers Styles */
.customers-page {
    max-width: 1400px;
    margin: 0 auto;
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    color: #0F172A;
}

/* Header */
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 22px;
    gap: 16px;
    flex-wrap: wrap;
}
.title-row {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 4px;
}
.page-title {
    font-size: 22px;
    font-weight: 800;
    color: #0F172A;
    letter-spacing: -0.02em;
    margin: 0;
}
.count-pill {
    background: #FFF7ED;
    color: #EA580C;
    border: 1px solid #FFEDD5;
    font-size: 11.5px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 9999px;
    letter-spacing: 0.02em;
}
.page-subtitle {
    font-size: 13px;
    color: #64748B;
    margin: 0;
}
.header-actions {
    display: flex;
    gap: 10px;
}
.btn-refresh {
    background: #FFFFFF;
    color: #334155;
    padding: 8px 14px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    border: 1px solid #E2E8F0;
    transition: all 0.15s;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03);
}
.btn-refresh:hover {
    background: #F8FAFC;
    border-color: #CBD5E1;
    color: #0F172A;
}

/* Alerts */
.alert {
    padding: 12px 16px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 500;
    margin-bottom: 18px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.alert-success {
    background: #ECFDF5;
    border: 1px solid #A7F3D0;
    color: #065F46;
}
.alert-danger {
    background: #FEF2F2;
    border: 1px solid #FECACA;
    color: #991B1B;
}

/* KPI Premium Cards (Dashboard Live Performance UI/UX Pattern) */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 16px;
    margin-bottom: 22px;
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

/* Filters Card */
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
    gap: 12px;
    flex-wrap: wrap;
}
.filter-search-box {
    flex: 2;
    min-width: 240px;
    position: relative;
    display: flex;
    align-items: center;
}
.filter-search-box svg {
    position: absolute;
    left: 10px;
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
    font-size: 13px;
    cursor: pointer;
    line-height: 1;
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
    animation: spin 0.6s linear infinite;
}
@keyframes spin {
    to { transform: rotate(360deg); }
}

/* Premium Filter Dropdowns (Matching Products, Categories, Orders, Inventory, Coupons & Promotions) */
.filter-select {
    flex: 1;
    min-width: 140px;
    height: 40px;
    padding: 0 34px 0 13px;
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
.filter-select:has(option:checked:not([value=""]):not([value="all"]):not([value="joined_desc"])) {
    border-color: #FDBA74 !important;
    background-color: #FFF7ED !important;
    color: #C2410C !important;
    font-weight: 700 !important;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%23EA580C' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E") !important;
    box-shadow: 0 1px 3px rgba(234, 88, 12, 0.12) !important;
}
.filter-select.filter-active:hover,
.filter-select:has(option:checked:not([value=""]):not([value="all"]):not([value="joined_desc"])):hover {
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
    min-width: 140px;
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

/* Table Card */
.table-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    transition: opacity 0.15s ease;
}
.table-wrap {
    overflow-x: auto;
}
.cust-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
    font-size: 13px;
}
.cust-table thead tr {
    background: #F8FAFC;
    border-bottom: 1px solid #E2E8F0;
}
.cust-table th {
    padding: 12px 16px;
    font-size: 11.5px;
    font-weight: 700;
    color: #64748B;
    text-transform: uppercase;
    letter-spacing: 0.04em;
}
.table-row {
    border-bottom: 1px solid #F1F5F9;
    transition: background 0.15s;
}
.table-row:hover {
    background: #F8FAFC;
}
.cust-table td {
    padding: 14px 16px;
    vertical-align: middle;
}

/* Customer Column */
.customer-col {
    display: flex;
    align-items: center;
    gap: 12px;
}
.customer-avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: #FFF7ED;
    border: 1px solid #FFEDD5;
    color: #EA580C;
    font-weight: 700;
    font-size: 13px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    overflow: hidden;
}
.avatar-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.avatar-text {
    line-height: 1;
}
.customer-info {
    min-width: 0;
}
.customer-name-row {
    display: flex;
    align-items: center;
    gap: 6px;
}
.customer-name {
    font-weight: 700;
    color: #0F172A;
    font-size: 13.5px;
    text-decoration: none;
    transition: color 0.15s;
}
.customer-name:hover {
    color: #EA580C;
}
.verified-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
.customer-email {
    font-size: 12px;
    color: #64748B;
    margin-top: 2px;
}
.customer-email .sep {
    margin: 0 4px;
    color: #CBD5E1;
}

/* Status Pill */
.status-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 3px 9px;
    border-radius: 9999px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.02em;
}
.status-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
}
.pill-active {
    background: #ECFDF5;
    color: #065F46;
    border: 1px solid #A7F3D0;
}
.pill-active .status-dot { background: #059669; }

.pill-inactive {
    background: #FFFBEB;
    color: #92400E;
    border: 1px solid #FDE68A;
}
.pill-inactive .status-dot { background: #D97706; }

.pill-banned {
    background: #FEF2F2;
    color: #991B1B;
    border: 1px solid #FECACA;
}
.pill-banned .status-dot { background: #DC2626; }

/* Account Verification Pill */
.pill-verified {
    background: #ECFDF5;
    color: #065F46;
    border: 1px solid #A7F3D0;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 3px 9px;
    border-radius: 9999px;
    font-size: 11px;
    font-weight: 700;
}
.pill-verified svg { color: #059669; }

.pill-unverified {
    background: #FFFBEB;
    color: #92400E;
    border: 1px solid #FDE68A;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 3px 9px;
    border-radius: 9999px;
    font-size: 11px;
    font-weight: 700;
}
.pill-unverified svg { color: #D97706; }

/* VIP Subscribers Pill */
.pill-vip-yes {
    background: linear-gradient(135deg, #FAF5FF 0%, #F3E8FF 100%);
    color: #7E22CE;
    border: 1px solid #D8B4FE;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 9px;
    border-radius: 9999px;
    font-size: 11px;
    font-weight: 700;
    box-shadow: 0 1px 2px rgba(126, 34, 206, 0.08);
}
.pill-vip-yes svg { color: #9333EA; }

.pill-vip-no {
    background: #F8FAFC;
    color: #94A3B8;
    border: 1px solid #E2E8F0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 3px 9px;
    border-radius: 9999px;
    font-size: 11px;
    font-weight: 600;
}

/* Orders Pill */
.order-count-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    padding: 3px 8px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    color: #334155;
}

/* Spend Value */
.spend-value {
    font-weight: 700;
    color: #0F172A;
    font-size: 13.5px;
}

/* Date Col */
.date-col {
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.date-main {
    font-size: 12.5px;
    color: #0F172A;
    font-weight: 600;
}
.date-sub {
    font-size: 11px;
    color: #64748B;
}

/* Actions Group (Products Page Style) */
.actions-group {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.btn-act {
    width: 32px;
    height: 32px;
    padding: 0;
    border-radius: 7px;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    color: #475569;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    transition: all 0.15s cubic-bezier(0.16, 1, 0.3, 1);
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
}
.btn-act svg {
    flex-shrink: 0;
    transition: transform 0.15s ease;
}
.btn-act:hover {
    transform: translateY(-1px);
    box-shadow: 0 3px 8px rgba(15, 23, 42, 0.08);
}
.btn-act:hover svg {
    transform: scale(1.08);
}
.btn-act-view {
    color: #EA580C;
    border-color: #FFEDD5;
    background: #FFF7ED;
}
.btn-act-view:hover {
    background: #EA580C;
    border-color: #EA580C;
    color: #FFFFFF;
}

/* Empty State */
.empty-state-cell {
    padding: 56px 20px;
    text-align: center;
}
.empty-box {
    display: flex;
    flex-direction: column;
    align-items: center;
    max-width: 400px;
    margin: 0 auto;
}
.empty-icon-wrap {
    width: 56px;
    height: 56px;
    border-radius: 12px;
    background: #F1F5F9;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 14px;
}
.empty-title {
    font-size: 16px;
    font-weight: 700;
    color: #0F172A;
    margin-bottom: 4px;
}
.empty-subtitle {
    font-size: 13px;
    color: #64748B;
    line-height: 1.4;
    margin-bottom: 16px;
}
.btn-clear-empty {
    background: #F1F5F9;
    border: 1px solid #E2E8F0;
    color: #334155;
    padding: 7px 14px;
    border-radius: 6px;
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.15s;
}
.btn-clear-empty:hover {
    background: #E2E8F0;
}

/* Pagination Footer */
.pagination-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px 20px;
    border-top: 1px solid #E2E8F0;
    background: #F8FAFC;
    flex-wrap: wrap;
    gap: 12px;
    font-size: 13px;
}
.pagination-text {
    color: #64748B;
    font-size: 12.5px;
}
.pagination-text strong {
    color: #0F172A;
}
.pagination-links {
    display: flex;
    align-items: center;
    gap: 4px;
}
.pg-link, .pg-num {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 32px;
    height: 32px;
    padding: 0 8px;
    border-radius: 6px;
    font-size: 12.5px;
    font-weight: 600;
    text-decoration: none;
    color: #334155;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    transition: all 0.15s;
}
.pg-link:hover, .pg-num:hover {
    background: #F1F5F9;
    border-color: #CBD5E1;
    color: #0F172A;
}
.pg-active {
    background: #EA580C !important;
    border-color: #EA580C !important;
    color: #FFFFFF !important;
    box-shadow: 0 1px 2px rgba(234, 88, 12, 0.25);
}
.pg-dots {
    color: #94A3B8;
    padding: 0 4px;
}

/* ==========================================================================
   Mobile Table Scroll Hint & Full Responsive Engine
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
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
    }
}

/* Tablet Portrait & Large Mobile (<= 991px) */
@media (max-width: 991px) {
    .customers-page {
        padding: 4px 0 32px;
    }
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }
    .kpi-premium-card {
        padding: 22px 24px;
    }
    .card-metric-num {
        font-size: 27px;
    }
}

/* Standard Mobile & Tablet (<= 768px) - Full Isolation Matching Dashboard, Products, Orders, Inventory, Coupons & Promotions */
@media (max-width: 768px) {
    .customers-page {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        overflow-x: hidden !important;
        box-sizing: border-box !important;
        padding: 2px 0 28px !important;
    }
    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 16px;
    }
    .title-row {
        flex-wrap: wrap;
        gap: 8px;
    }
    .page-title {
        font-size: 20px !important;
    }
    .page-subtitle {
        font-size: 12.5px !important;
        line-height: 1.45;
    }
    .header-actions {
        width: 100%;
    }
    .header-actions .btn-refresh {
        width: 100%;
        justify-content: center;
        height: 40px;
        font-size: 13px;
    }

    /* KPI Cards on Mobile - Single Column Layout with identical height to Dashboard & Orders cards */
    .stats-grid {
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
    .table-card {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        overflow: hidden !important;
        box-sizing: border-box !important;
        border-radius: 10px;
    }
    .table-wrap {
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
    .cust-table {
        min-width: 860px !important;
    }
    .cust-table th {
        padding: 10px 10px;
        font-size: 10.5px;
    }
    .cust-table td {
        padding: 10px 10px;
        font-size: 12.5px;
    }

    /* Pagination */
    .pagination-footer {
        flex-direction: column;
        align-items: center;
        gap: 10px;
        padding: 12px;
        text-align: center;
    }
    .pagination-links {
        flex-wrap: wrap;
        justify-content: center;
    }
    .pg-link, .pg-num {
        padding: 6px 12px;
        min-height: 38px;
        min-width: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12.5px;
        border-radius: 6px;
    }
}

/* Compact Mobile (<= 480px) */
@media (max-width: 480px) {
    .page-title {
        font-size: 18px !important;
    }
    .stats-grid {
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
    .filter-select {
        font-size: 16px !important;
    }
    .filter-form {
        grid-template-columns: 1fr;
        gap: 8px;
    }
    .cust-table {
        min-width: 820px !important;
    }
}

/* Ultra Small Devices (<= 340px) */
@media (max-width: 340px) {
    .page-header {
        gap: 10px;
    }
    .btn-refresh {
        font-size: 12.5px;
    }
}
</style>

<script>
// Live AJAX Filtering and Search (Matching Products, Inventory & Promotions Catalog Engine)
(function() {
    var form = document.getElementById('customers-filter-form');
    var input = document.getElementById('customer-search-input');
    var clearBtn = document.getElementById('search-clear-btn');
    var resetBtn = document.getElementById('btn-reset-filters');
    var liveIndicator = document.getElementById('search-live-indicator');
    var tableContainer = document.getElementById('customers-table-container');
    var countPill = document.querySelector('.count-pill');
    var statsGrid = document.querySelector('.stats-grid');

    if (!form || !tableContainer) return;

    var searchTimer = null;
    var abortCtrl = null;

    function updateClearButton() {
        if (!clearBtn || !input) return;
        clearBtn.style.display = input.value.trim().length > 0 ? 'flex' : 'none';
    }

    function performLiveFilter(targetUrl) {
        if (!targetUrl) {
            var params = new URLSearchParams(new FormData(form));
            var cleanParams = new URLSearchParams();
            for (var pair of params.entries()) {
                if (pair[0] === 'status' && pair[1] === 'all') continue;
                if (pair[0] === 'sort' && pair[1] === 'joined_desc') continue;
                if (pair[1] !== null && pair[1].trim() !== '') {
                    cleanParams.append(pair[0], pair[1].trim());
                }
            }
            targetUrl = window.location.pathname + (cleanParams.toString() ? '?' + cleanParams.toString() : '');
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
        .then(function(res) {
            if (!res.ok) throw new Error('Network error: ' + res.status);
            return res.text();
        })
        .then(function(html) {
            var parser = new DOMParser();
            var doc = parser.parseFromString(html, 'text/html');

            // 1. Update Table Container
            var newTable = doc.getElementById('customers-table-container') || doc.querySelector('.table-card');
            if (newTable && tableContainer) {
                tableContainer.innerHTML = newTable.innerHTML;
            }

            // 2. Update Count Pill
            var newCount = doc.querySelector('.count-pill');
            if (newCount && countPill) {
                countPill.innerHTML = newCount.innerHTML;
            }

            // 3. Update Stats Grid
            var newStats = doc.querySelector('.stats-grid');
            if (newStats && statsGrid) {
                statsGrid.innerHTML = newStats.innerHTML;
            }

            // 4. Update Reset button visibility
            updateResetButtonVisibility();

            // 5. Update browser URL history seamlessly without reload
            window.history.replaceState({}, '', targetUrl);
        })
        .catch(function(err) {
            if (err.name !== 'AbortError') {
                console.error('Filter error:', err);
            }
        })
        .finally(function() {
            if (liveIndicator) liveIndicator.style.display = 'none';
            if (tableContainer) tableContainer.style.opacity = '1';
        });
    }

    function updateResetButtonVisibility() {
        if (!resetBtn || !form) return;
        var hasFilters = false;
        var formData = new FormData(form);
        for (var pair of formData.entries()) {
            if (pair[0] === 'status' && pair[1] === 'all') continue;
            if (pair[0] === 'sort' && pair[1] === 'joined_desc') continue;
            if (pair[1] && pair[1].trim()) { hasFilters = true; break; }
        }
        resetBtn.style.display = hasFilters ? 'inline-block' : 'none';
    }

    // Input listener with debounce (typing never reloads the page, cursor never lost)
    if (input) {
        input.addEventListener('input', function() {
            updateClearButton();
            updateResetButtonVisibility();
            if (searchTimer) clearTimeout(searchTimer);
            searchTimer = setTimeout(function() {
                performLiveFilter();
            }, 260);
        });

        input.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                e.stopPropagation();
                if (searchTimer) clearTimeout(searchTimer);
                performLiveFilter();
            }
        });
    }

    function syncFilterActiveClasses() {
        selects.forEach(function(sel) {
            var val = sel.value ? sel.value.trim() : '';
            var isDefault = (sel.id === 'customer-status-select' && val === 'all') ||
                            (sel.id === 'customer-sort-select' && (val === 'joined_desc' || val === ''));
            if (val && !isDefault) {
                sel.classList.add('filter-active');
            } else {
                sel.classList.remove('filter-active');
            }
        });
    }

    // Dropdown filters (Status, Sort)
    var selects = form.querySelectorAll('select');
    selects.forEach(function(sel) {
        sel.addEventListener('change', function(e) {
            if (e) {
                e.preventDefault();
                e.stopPropagation();
            }
            syncFilterActiveClasses();
            updateResetButtonVisibility();
            performLiveFilter();
        });
    });

    // Form submit prevention
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        e.stopPropagation();
        if (searchTimer) clearTimeout(searchTimer);
        performLiveFilter();
    });

    if (clearBtn) {
        clearBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            if (input) {
                input.value = '';
                input.focus();
                updateClearButton();
                updateResetButtonVisibility();
                performLiveFilter();
            }
        });
    }

    if (resetBtn) {
        resetBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            form.reset();
            if (input) input.value = '';
            selects.forEach(function(s) { s.selectedIndex = 0; });
            syncFilterActiveClasses();
            updateClearButton();
            updateResetButtonVisibility();
            performLiveFilter(window.location.pathname);
        });
    }

    // Intercept clicks inside table (pagination links)
    if (tableContainer) {
        tableContainer.addEventListener('click', function(e) {
            var link = e.target.closest('a.pg-link, a.pg-num, .pagination a');
            if (link && link.href) {
                e.preventDefault();
                e.stopPropagation();
                performLiveFilter(link.href);
            }
        });
    }

    syncFilterActiveClasses();
})();
</script>
