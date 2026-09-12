<?php
/**
 * Admin Customers Listing View (PRD Section 92 & Worklog Step 33)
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

$currentStatus = $filters['status'] ?? 'all';
$currentSort = $filters['sort'] ?? 'joined_desc';
?>

<style>
.admin-customers-page { max-width: 1400px; margin: 0 auto; padding-bottom: 40px; }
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

.admin-card { background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; overflow: hidden; margin-bottom: 20px; }
.filter-card { padding: 16px; }
.customers-filter-form { display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end; }
.filter-field { display: flex; flex-direction: column; gap: 6px; }
.search-field { flex: 1; min-width: 240px; }
.filter-field label { font-size: 11px; font-weight: 600; color: var(--admin-muted); text-transform: uppercase; }
.input-with-icon { position: relative; }
.input-with-icon svg { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: var(--admin-muted); }
.input-with-icon input { width: 100%; padding: 8px 12px 8px 32px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 6px; color: #FFF; font-size: 13px; }
.filter-field select { padding: 8px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 6px; color: #FFF; font-size: 13px; }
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

.customer-cell { display: flex; align-items: center; gap: 12px; }
.customer-avatar { width: 38px; height: 38px; border-radius: 50%; background: #1E232F; border: 1px solid var(--admin-border); display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 14px; color: #60A5FA; flex-shrink: 0; }
.customer-avatar img { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; }
.customer-name-wrap { display: flex; flex-direction: column; gap: 2px; }
.customer-fullname { color: #FFF; font-weight: 600; font-size: 13px; text-decoration: none; }
.customer-fullname:hover { color: #60A5FA; text-decoration: underline; }
.customer-id-tag { color: var(--admin-muted); font-size: 11px; font-family: monospace; }

.contact-cell { display: flex; flex-direction: column; gap: 3px; }
.contact-email { color: #E2E8F0; font-size: 12px; }
.contact-phone { color: var(--admin-muted); font-size: 12px; }

.orders-badge { display: inline-flex; align-items: center; justify-content: center; padding: 2px 8px; border-radius: 12px; font-size: 11px; font-weight: 600; background: rgba(37, 99, 235, 0.15); color: #60A5FA; border: 1px solid rgba(37, 99, 235, 0.3); }
.spent-amount { color: #10B981; font-weight: 600; font-size: 13px; }

.status-pill { font-size: 11px; font-weight: 600; padding: 3px 9px; border-radius: 9999px; text-transform: capitalize; display: inline-block; }
.status-pill.status-active { background: rgba(16, 185, 129, 0.15); color: #34D399; border: 1px solid rgba(16, 185, 129, 0.3); }
.status-pill.status-inactive { background: rgba(245, 158, 11, 0.15); color: #FBBF24; border: 1px solid rgba(245, 158, 11, 0.3); }
.status-pill.status-banned { background: rgba(239, 68, 68, 0.15); color: #F87171; border: 1px solid rgba(239, 68, 68, 0.3); }

.date-text { color: var(--admin-muted); font-size: 12px; }
.table-empty-cell { padding: 48px 20px; text-align: center; color: var(--admin-muted); }
.empty-state-wrap { display: flex; flex-direction: column; align-items: center; gap: 8px; }

.admin-pagination-bar { display: flex; justify-content: space-between; align-items: center; padding: 14px 20px; border-top: 1px solid var(--admin-border); flex-wrap: wrap; gap: 12px; font-size: 13px; }
.pagination-info { color: var(--admin-muted); }
.pagination-links { display: flex; gap: 4px; align-items: center; }
.page-link { padding: 5px 10px; border-radius: 5px; background: #0E1117; border: 1px solid var(--admin-border); color: #FFF; text-decoration: none; font-size: 12px; }
.page-link.active { background: var(--admin-accent); border-color: var(--admin-accent); }
</style>

<div class="admin-customers-page">
    <!-- Header -->
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-title">Customers Management</h1>
            <p class="admin-page-subtitle">Track registered customer profiles, transaction history, and account activity.</p>
        </div>
    </div>

    <!-- Flash Messages -->
    <?php if ($msg = Session::getFlash('success')): ?>
        <div class="admin-alert admin-alert-success">
            <span>✓</span> <?= View::e($msg) ?>
        </div>
    <?php endif; ?>
    <?php if ($msg = Session::getFlash('error')): ?>
        <div class="admin-alert admin-alert-danger">
            <span>⚠️</span> <?= View::e($msg) ?>
        </div>
    <?php endif; ?>

    <!-- KPI Metric Cards (PRD Section 92) -->
    <div class="admin-kpi-grid">
        <div class="admin-kpi-card">
            <div class="kpi-icon-wrap" style="background: rgba(37, 99, 235, 0.15); color: #60A5FA;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            </div>
            <div class="kpi-info">
                <span class="kpi-label">Total Customers</span>
                <span class="kpi-value"><?= number_format($kpis['total_customers'] ?? 0) ?></span>
            </div>
        </div>

        <div class="admin-kpi-card">
            <div class="kpi-icon-wrap" style="background: rgba(16, 185, 129, 0.15); color: #34D399;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><polyline points="17 11 19 13 23 9"></polyline></svg>
            </div>
            <div class="kpi-info">
                <span class="kpi-label">Active Accounts</span>
                <span class="kpi-value"><?= number_format($kpis['active_customers'] ?? 0) ?></span>
            </div>
        </div>

        <div class="admin-kpi-card">
            <div class="kpi-icon-wrap" style="background: rgba(239, 68, 68, 0.15); color: #F87171;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"></line></svg>
            </div>
            <div class="kpi-info">
                <span class="kpi-label">Suspended / Banned</span>
                <span class="kpi-value"><?= number_format(($kpis['banned_customers'] ?? 0) + ($kpis['inactive_customers'] ?? 0)) ?></span>
            </div>
        </div>

        <div class="admin-kpi-card">
            <div class="kpi-icon-wrap" style="background: rgba(245, 158, 11, 0.15); color: #FBBF24;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
            </div>
            <div class="kpi-info">
                <span class="kpi-label">Customer Lifetime Value</span>
                <span class="kpi-value">৳<?= number_format($kpis['total_revenue'] ?? 0, 2) ?></span>
            </div>
        </div>
    </div>

    <!-- Search & Filters Toolbar -->
    <div class="admin-card filter-card">
        <form method="GET" action="/admin/customers" class="customers-filter-form">
            <!-- Search -->
            <div class="filter-field search-field">
                <label for="searchInput">Search Customer</label>
                <div class="input-with-icon">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    <input type="text" id="searchInput" name="search" value="<?= View::e($filters['search'] ?? '') ?>" placeholder="Customer name, email address, phone...">
                </div>
            </div>

            <!-- Status Filter -->
            <div class="filter-field">
                <label for="statusSelect">Account Status</label>
                <select id="statusSelect" name="status">
                    <option value="all" <?= $currentStatus === 'all' ? 'selected' : '' ?>>All Statuses</option>
                    <option value="active" <?= $currentStatus === 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="inactive" <?= $currentStatus === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                    <option value="banned" <?= $currentStatus === 'banned' ? 'selected' : '' ?>>Banned / Suspended</option>
                </select>
            </div>

            <!-- Sort By -->
            <div class="filter-field">
                <label for="sortSelect">Sort By</label>
                <select id="sortSelect" name="sort">
                    <option value="joined_desc" <?= $currentSort === 'joined_desc' ? 'selected' : '' ?>>Newest Joined</option>
                    <option value="joined_asc" <?= $currentSort === 'joined_asc' ? 'selected' : '' ?>>Oldest Joined</option>
                    <option value="orders_desc" <?= $currentSort === 'orders_desc' ? 'selected' : '' ?>>Highest Orders</option>
                    <option value="spent_desc" <?= $currentSort === 'spent_desc' ? 'selected' : '' ?>>Highest Spent</option>
                    <option value="name_asc" <?= $currentSort === 'name_asc' ? 'selected' : '' ?>>Name (A-Z)</option>
                </select>
            </div>

            <!-- Action Buttons -->
            <div class="filter-actions">
                <button type="submit" class="admin-btn admin-btn-primary">
                    <span>🔍</span> Filter
                </button>
                <?php if (!empty($filters['search']) || ($filters['status'] ?? 'all') !== 'all' || ($filters['sort'] ?? 'joined_desc') !== 'joined_desc'): ?>
                    <a href="/admin/customers" class="admin-btn admin-btn-secondary">Reset</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Customers Data Table (PRD Section 92) -->
    <div class="admin-card">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Contact Information</th>
                        <th>Orders</th>
                        <th>Spent</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($customers)): ?>
                        <tr>
                            <td colspan="7" class="table-empty-cell">
                                <div class="empty-state-wrap">
                                    <span style="font-size: 28px;">👥</span>
                                    <strong style="color: #FFF;">No customers found</strong>
                                    <p style="font-size: 12px; margin: 0;">Try adjusting your search criteria or status filter.</p>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($customers as $c): ?>
                            <?php
                            $initials = '';
                            $words = explode(' ', trim((string) $c['name']));
                            foreach (array_slice($words, 0, 2) as $w) {
                                $initials .= strtoupper(mb_substr($w, 0, 1));
                            }
                            $initials = $initials ?: 'U';
                            $statusClass = match (strtolower((string) $c['status'])) {
                                'active' => 'status-active',
                                'inactive' => 'status-inactive',
                                'banned' => 'status-banned',
                                default => 'status-inactive',
                            };
                            ?>
                            <tr>
                                <!-- Customer Avatar + Name -->
                                <td>
                                    <div class="customer-cell">
                                        <div class="customer-avatar">
                                            <?php if (!empty($c['avatar'])): ?>
                                                <img src="<?= View::e($c['avatar']) ?>" alt="<?= View::e($c['name']) ?>">
                                            <?php else: ?>
                                                <span><?= View::e($initials) ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="customer-name-wrap">
                                            <a href="/admin/customers/<?= (int) $c['id'] ?>" class="customer-fullname">
                                                <?= View::e($c['name']) ?>
                                            </a>
                                            <span class="customer-id-tag">#CUST-<?= str_pad((string) $c['id'], 5, '0', STR_PAD_LEFT) ?></span>
                                        </div>
                                    </div>
                                </td>

                                <!-- Contact Information -->
                                <td>
                                    <div class="contact-cell">
                                        <span class="contact-email"><?= View::e($c['email']) ?></span>
                                        <span class="contact-phone"><?= View::e($c['phone'] ?: 'No phone recorded') ?></span>
                                    </div>
                                </td>

                                <!-- Total Orders -->
                                <td>
                                    <span class="orders-badge">
                                        <?= number_format((int) ($c['total_orders'] ?? 0)) ?> orders
                                    </span>
                                </td>

                                <!-- Total Spent -->
                                <td>
                                    <span class="spent-amount">
                                        ৳<?= number_format((float) ($c['total_spent'] ?? 0), 2) ?>
                                    </span>
                                </td>

                                <!-- Account Status -->
                                <td>
                                    <span class="status-pill <?= $statusClass ?>">
                                        <?= View::e(ucfirst((string) $c['status'])) ?>
                                    </span>
                                </td>

                                <!-- Joined Date -->
                                <td>
                                    <span class="date-text">
                                        <?= date('M d, Y', strtotime((string) $c['created_at'])) ?>
                                    </span>
                                </td>

                                <!-- Actions -->
                                <td style="text-align: right;">
                                    <a href="/admin/customers/<?= (int) $c['id'] ?>" class="admin-btn admin-btn-secondary btn-sm">
                                        <span>View Profile</span> →
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination Bar -->
        <?php if ($totalPages > 1): ?>
            <div class="admin-pagination-bar">
                <div class="pagination-info">
                    Showing <strong><?= count($customers) ?></strong> of <strong><?= number_format($total) ?></strong> customers
                </div>
                <div class="pagination-links">
                    <?php
                    $queryParams = $_GET;
                    if ($currentPage > 1):
                        $queryParams['page'] = $currentPage - 1;
                    ?>
                        <a href="/admin/customers?<?= http_build_query($queryParams) ?>" class="page-link">‹ Prev</a>
                    <?php endif; ?>

                    <?php for ($p = 1; $p <= $totalPages; $p++): 
                        if ($p === 1 || $p === $totalPages || abs($p - $currentPage) <= 2):
                            $queryParams['page'] = $p;
                    ?>
                        <a href="/admin/customers?<?= http_build_query($queryParams) ?>" class="page-link <?= $p === $currentPage ? 'active' : '' ?>">
                            <?= $p ?>
                        </a>
                    <?php elseif ($p === 2 || $p === $totalPages - 1): ?>
                        <span style="color: var(--admin-muted); padding: 0 4px;">…</span>
                    <?php endif; endfor; ?>

                    <?php if ($currentPage < $totalPages): 
                        $queryParams['page'] = $currentPage + 1;
                    ?>
                        <a href="/admin/customers?<?= http_build_query($queryParams) ?>" class="page-link">Next ›</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
