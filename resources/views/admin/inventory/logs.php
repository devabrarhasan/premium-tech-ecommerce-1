<?php
/**
 * Admin Inventory Audit Logs View
 * Minimal, Clean, & Premium Interface.
 * 
 * @var array $logs
 * @var int $total
 * @var array $filters
 * @var int $currentPage
 * @var int $totalPages
 * @var string $pageTitle
 */

use App\Core\View;

$hasActiveFilters = !empty($filters['search']) || !empty($filters['change_type']);
?>

<div class="inventory-logs-page">

    <!-- 1. Header Section -->
    <div class="logs-header">
        <div class="header-left">
            <a href="<?= url('/admin/inventory') ?>" class="btn-back" data-tooltip="Back to Inventory Overview">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
            </a>
            <div>
                <div class="title-row">
                    <h1 class="page-title">Inventory Audit Trail</h1>
                    <span class="count-pill">
                        <?= number_format((int) ($total ?? count($logs))) ?> Logged Events
                    </span>
                </div>
                <p class="page-subtitle">Immutable chronological trail of inbound shipments, sales deductions, physical corrections, and write-offs.</p>
            </div>
        </div>

        <div class="header-actions">
            <a href="<?= url('/admin/inventory') ?>" class="btn-secondary" data-tooltip="Go to Inventory Management">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                    <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                    <line x1="12" y1="22.08" x2="12" y2="12"></line>
                </svg>
                <span>Inventory Overview</span>
            </a>
        </div>
    </div>

    <!-- 2. Clean & Minimal Filter Row -->
    <div class="filter-card">
        <form method="GET" action="<?= url('/admin/inventory/logs') ?>" class="filter-form" id="logs-filter-form" data-no-auto-submit="true">
            <div class="filter-search-box">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input 
                    type="text" 
                    name="search" 
                    id="log-search-input"
                    value="<?= View::e($filters['search'] ?? '') ?>" 
                    placeholder="Search by product name, SKU, or adjustment reason..." 
                    autocomplete="off"
                    data-no-auto-submit="true"
                >
                <button type="button" id="search-clear-btn" class="search-clear-btn" title="Clear search" style="<?= !empty($filters['search']) ? 'display:flex;' : 'display:none;' ?>">
                    &times;
                </button>
                <span id="search-live-indicator" class="search-live-indicator" style="display:none;"></span>
            </div>

            <select name="change_type" id="log-type-select" class="filter-select select-narrow <?= !empty($filters['change_type']) ? 'filter-active' : '' ?>">
                <option value="">All Change Types</option>
                <option value="restock" <?= ($filters['change_type'] ?? '') === 'restock' ? 'selected' : '' ?>>Restock (Inbound)</option>
                <option value="adjustment" <?= ($filters['change_type'] ?? '') === 'adjustment' ? 'selected' : '' ?>>Adjustment (Manual)</option>
                <option value="sale" <?= ($filters['change_type'] ?? '') === 'sale' ? 'selected' : '' ?>>Customer Order (Sale)</option>
                <option value="return" <?= ($filters['change_type'] ?? '') === 'return' ? 'selected' : '' ?>>Customer Return</option>
                <option value="refund" <?= ($filters['change_type'] ?? '') === 'refund' ? 'selected' : '' ?>>Refund Restock</option>
            </select>

            <a href="<?= url('/admin/inventory/logs') ?>" id="btn-reset-filters" class="btn-reset" style="<?= $hasActiveFilters ? 'display:inline-flex;' : 'display:none;' ?>">
                Reset
            </a>
        </form>
    </div>

    <!-- 3. Logs Data Table Card -->
    <div class="table-card" id="logs-table-container">
        <!-- Touch scroll hint for mobile -->
        <div class="mobile-table-scroll-hint">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6"></polyline>
            </svg>
            <span>স্ক্রোল করে পুরো অডিট ট্রেইল দেখুন &bull; Swipe horizontally to view full audit logs</span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="9 18 15 12 9 6"></polyline>
            </svg>
        </div>

        <div class="table-wrap">
            <table class="logs-table">
                <thead>
                    <tr>
                        <th style="padding-left: 20px;">Timestamp</th>
                        <th>Product &amp; SKU</th>
                        <th style="text-align: center;">Event Type</th>
                        <th style="text-align: center;">Quantity Shift</th>
                        <th style="text-align: center;">Stock Transition</th>
                        <th style="padding-right: 20px;">Reason &amp; Operator</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($logs)): ?>
                        <tr>
                            <td colspan="6" class="empty-state-cell">
                                <div class="empty-box">
                                    <div class="empty-icon-wrap">
                                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                            <polyline points="14 2 14 8 20 8"></polyline>
                                            <line x1="16" y1="13" x2="8" y2="13"></line>
                                            <line x1="16" y1="17" x2="8" y2="17"></line>
                                        </svg>
                                    </div>
                                    <div class="empty-title">No Audit Records Found</div>
                                    <div class="empty-subtitle">All warehouse stock changes, sales, and shipments are recorded here automatically.</div>
                                    <?php if ($hasActiveFilters): ?>
                                        <button type="button" class="btn-clear-empty" id="btn-clear-filters-empty">Clear Active Filters</button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($logs as $log): ?>
                            <?php
                                $diff = (int) $log->quantity_change;
                                $diffStr = $diff > 0 ? "+{$diff}" : (string) $diff;
                                $diffClass = $diff > 0 ? 'shift-plus' : ($diff < 0 ? 'shift-minus' : 'shift-zero');

                                $badgeClass = match ($log->change_type) {
                                    'restock' => 'badge-restock',
                                    'sale' => 'badge-sale',
                                    'return' => 'badge-return',
                                    'refund' => 'badge-refund',
                                    default => 'badge-adjust',
                                };
                                $typeLabel = match ($log->change_type) {
                                    'restock' => 'Restock',
                                    'sale' => 'Customer Sale',
                                    'return' => 'Return',
                                    'refund' => 'Refund',
                                    default => ucfirst($log->change_type),
                                };

                                $timestamp = strtotime($log->created_at);
                                $dateStr = date('M j, Y', $timestamp);
                                $timeStr = date('h:i A', $timestamp);
                            ?>
                            <tr class="table-row">
                                <!-- Timestamp -->
                                <td style="padding-left: 20px;">
                                    <div class="time-col">
                                        <span class="time-date"><?= $dateStr ?></span>
                                        <span class="time-hour"><?= $timeStr ?></span>
                                    </div>
                                </td>

                                <!-- Product & SKU -->
                                <td>
                                    <div class="product-info-col">
                                        <div class="product-title-row">
                                            <a href="<?= url('/admin/products/' . (int) $log->product_id . '/edit') ?>" class="product-name" data-tooltip="View product in catalog">
                                                <?= View::e($log->product_name ?? 'Product #' . $log->product_id) ?>
                                            </a>
                                            <?php if (!empty($log->variant_name)): ?>
                                                <span class="variant-pill"><?= View::e($log->variant_name) ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="product-sku">
                                            <span>SKU:</span> <code><?= View::e($log->sku ?? '—') ?></code>
                                        </div>
                                    </div>
                                </td>

                                <!-- Event Type Badge -->
                                <td style="text-align: center;">
                                    <span class="type-badge <?= $badgeClass ?>">
                                        <?= $typeLabel ?>
                                    </span>
                                </td>

                                <!-- Quantity Shift -->
                                <td style="text-align: center;">
                                    <span class="shift-value <?= $diffClass ?>">
                                        <?= $diffStr ?>
                                    </span>
                                </td>

                                <!-- Transition -->
                                <td style="text-align: center;">
                                    <div class="transition-cell">
                                        <span class="prev-stock"><?= (int) $log->previous_stock ?></span>
                                        <span class="arrow">&rarr;</span>
                                        <span class="curr-stock"><?= (int) $log->current_stock ?></span>
                                        <span class="unit-tag">units</span>
                                    </div>
                                </td>

                                <!-- Reason & Operator -->
                                <td style="padding-right: 20px;">
                                    <div class="reason-col">
                                        <div class="reason-text"><?= View::e($log->reason) ?></div>
                                        <div class="operator-tag">
                                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                                <circle cx="12" cy="7" r="4"></circle>
                                            </svg>
                                            <span><?= View::e($log->admin_name ?? 'Automated System') ?></span>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- 4. Clean Pagination -->
        <?php if (!empty($logs) && ($totalPages ?? 1) > 1): ?>
            <div class="pagination-footer">
                <div class="pagination-text">
                    Page <?= (int) $currentPage ?> of <?= (int) $totalPages ?> (<?= (int) $total ?> logged events)
                </div>
                <div class="pagination-links">
                    <?php 
                        $queryArgs = $filters;
                        unset($queryArgs['page']);
                        $queryString = http_build_query(array_filter($queryArgs));
                        $basePageUrl = url('/admin/inventory/logs') . '?' . ($queryString ? $queryString . '&' : '');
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

<!-- CSS (Minimal, Clean, Professional) -->
<style>
.inventory-logs-page {
    max-width: 1380px;
    margin: 0 auto;
    padding: 4px 0 32px;
    font-family: inherit;
    color: #0F172A;
}

/* Header */
.logs-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 22px;
    flex-wrap: wrap;
    gap: 16px;
}
.header-left {
    display: flex;
    align-items: center;
    gap: 12px;
}
.btn-back {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 8px;
    color: #475569;
    text-decoration: none;
    transition: all 0.15s ease;
}
.btn-back:hover {
    background: #F8FAFC;
    color: #0F172A;
    border-color: #CBD5E1;
}
.title-row {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 3px;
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
    padding: 2px 9px;
    border-radius: 9999px;
}
.page-subtitle {
    font-size: 13px;
    color: #64748B;
    margin: 0;
}
.header-actions {
    display: flex;
    align-items: center;
    gap: 10px;
}
.btn-secondary {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 14px;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    color: #475569;
    text-decoration: none;
    transition: all 0.15s ease;
}
.btn-secondary:hover {
    background: #F8FAFC;
    color: #0F172A;
    border-color: #CBD5E1;
}

/* Filter Card */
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
    min-width: 260px;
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
    animation: liveSpin 0.6s linear infinite;
}
@keyframes liveSpin {
    to { transform: rotate(360deg); }
}

/* Premium Filter Dropdowns */
.filter-select {
    flex: 1;
    min-width: 155px;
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
.filter-select.filter-active,
.filter-select:has(option:checked:not([value=""])) {
    border-color: #FDBA74 !important;
    background-color: #FFF7ED !important;
    color: #C2410C !important;
    font-weight: 700 !important;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%23EA580C' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E") !important;
    box-shadow: 0 1px 3px rgba(234, 88, 12, 0.12) !important;
}
.filter-select.filter-active:hover,
.filter-select:has(option:checked:not([value=""])):hover {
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

/* Data Table */
.table-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    overflow: hidden;
    transition: opacity 0.15s ease;
}
.table-wrap {
    overflow-x: auto;
    width: 100%;
}
.logs-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
    text-align: left;
}
.logs-table thead {
    background: #F8FAFC;
    border-bottom: 1px solid #E2E8F0;
}
.logs-table th {
    padding: 12px 14px;
    font-size: 11px;
    font-weight: 700;
    color: #64748B;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    white-space: nowrap;
}
.logs-table tbody tr {
    border-bottom: 1px solid #F1F5F9;
    transition: background 0.12s ease;
}
.logs-table tbody tr:hover {
    background: #F8FAFC;
}
.logs-table tbody tr:last-child {
    border-bottom: none;
}
.logs-table td {
    padding: 12px 14px;
    vertical-align: middle;
}

/* Timestamp Column */
.time-col {
    display: flex;
    flex-direction: column;
    gap: 1px;
}
.time-date {
    font-size: 12.5px;
    font-weight: 600;
    color: #0F172A;
}
.time-hour {
    font-size: 11px;
    color: #64748B;
}

/* Product Info Column */
.product-info-col {
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.product-title-row {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
}
.product-name {
    font-weight: 600;
    color: #0F172A;
    font-size: 13px;
    text-decoration: none;
    line-height: 1.3;
    transition: color 0.15s;
}
.product-name:hover {
    color: #EA580C;
}
.variant-pill {
    background: #FFF7ED;
    color: #EA580C;
    border: 1px solid #FFEDD5;
    font-size: 10px;
    font-weight: 600;
    padding: 1px 6px;
    border-radius: 4px;
}
.product-sku {
    font-size: 11px;
    color: #64748B;
}
.product-sku code {
    font-family: monospace;
    color: #475569;
}

/* Type Badges */
.type-badge {
    display: inline-flex;
    align-items: center;
    font-size: 11px;
    font-weight: 600;
    padding: 2.5px 8px;
    border-radius: 9999px;
    white-space: nowrap;
}
.badge-restock { background: #ECFDF5; color: #059669; border: 1px solid #A7F3D0; }
.badge-sale    { background: #F3E8FF; color: #7E22CE; border: 1px solid #DDD6FE; }
.badge-return  { background: #FFFBEB; color: #D97706; border: 1px solid #FDE68A; }
.badge-refund  { background: #ECFEFF; color: #0891B2; border: 1px solid #A5F3FC; }
.badge-adjust  { background: #FFF7ED; color: #EA580C; border: 1px solid #FFEDD5; }

/* Shift Column */
.shift-value {
    font-size: 13.5px;
    font-weight: 800;
    font-family: monospace;
}
.shift-plus  { color: #059669; }
.shift-minus { color: #DC2626; }
.shift-zero  { color: #64748B; }

/* Transition Column */
.transition-cell {
    display: flex;
    align-items: baseline;
    justify-content: center;
    gap: 4px;
    font-family: monospace;
    font-size: 12.5px;
}
.prev-stock { color: #64748B; }
.arrow { color: #94A3B8; font-family: sans-serif; font-size: 11px; }
.curr-stock { color: #0F172A; font-weight: 700; }
.unit-tag { font-size: 10.5px; color: #94A3B8; font-family: sans-serif; }

/* Reason Column */
.reason-col {
    display: flex;
    flex-direction: column;
    gap: 3px;
}
.reason-text {
    font-size: 12.5px;
    color: #1E293B;
    line-height: 1.35;
}
.operator-tag {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 11px;
    color: #64748B;
}

/* Empty State */
.empty-state-cell {
    padding: 48px 20px;
    text-align: center;
}
.empty-box {
    display: flex;
    flex-direction: column;
    align-items: center;
    max-width: 320px;
    margin: 0 auto;
}
.empty-icon-wrap {
    width: 54px;
    height: 54px;
    border-radius: 12px;
    background: #F1F5F9;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 12px;
}
.empty-title {
    font-size: 15px;
    font-weight: 700;
    color: #0F172A;
    margin-bottom: 4px;
}
.empty-subtitle {
    font-size: 12.5px;
    color: #64748B;
    margin-bottom: 12px;
    line-height: 1.4;
}
.btn-clear-empty {
    background: #FFFFFF;
    border: 1px solid #CBD5E1;
    color: #334155;
    padding: 6px 14px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
}
.btn-clear-empty:hover {
    background: #F8FAFC;
    color: #0F172A;
}

/* Pagination */
.pagination-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 18px;
    border-top: 1px solid #E2E8F0;
    background: #FFFFFF;
    flex-wrap: wrap;
    gap: 12px;
}
.pagination-text {
    font-size: 12.5px;
    color: #64748B;
}
.pagination-links {
    display: flex;
    align-items: center;
    gap: 4px;
}
.pg-link, .pg-num {
    padding: 5px 10px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    color: #475569;
    border: 1px solid #E2E8F0;
    background: #FFFFFF;
    transition: all 0.12s ease;
}
.pg-link:hover, .pg-num:hover {
    background: #F8FAFC;
    color: #0F172A;
    border-color: #CBD5E1;
}
.pg-active {
    background: #F97316 !important;
    border-color: #F97316 !important;
    color: #FFFFFF !important;
}
.pg-dots {
    padding: 0 4px;
    color: #94A3B8;
    font-size: 12px;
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

/* Standard Mobile & Tablet (<= 768px) */
@media (max-width: 768px) {
    .inventory-page {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        overflow-x: hidden !important;
        box-sizing: border-box !important;
        padding: 2px 0 28px !important;
    }
    .inventory-header {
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
    .header-buttons {
        width: 100%;
        display: flex;
        gap: 8px;
    }
    .header-buttons .btn-secondary {
        flex: 1;
        justify-content: center;
        height: 38px;
        font-size: 12.5px;
        padding: 6px 10px;
    }

    /* Filter Card on Mobile */
    .filter-card {
        padding: 12px 12px;
        border-radius: 10px;
        margin-bottom: 14px;
    }
    .filter-form {
        display: grid;
        grid-template-columns: 1fr;
        gap: 8px;
        width: 100%;
    }
    .filter-search-box {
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
    .btn-reset {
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
    .logs-table {
        min-width: 780px !important;
    }
    .logs-table th {
        padding: 10px 10px;
        font-size: 10.5px;
    }
    .logs-table td {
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
    /* iOS input auto-zoom prevention */
    .filter-search-box input,
    .filter-select {
        font-size: 16px !important;
    }
    .logs-table {
        min-width: 760px !important;
    }
}
</style>

<script>
// Live AJAX Filtering and Search (Matching Products Catalog Engine)
(function() {
    var form = document.getElementById('logs-filter-form');
    var input = document.getElementById('log-search-input');
    var typeSelect = document.getElementById('log-type-select');
    var clearBtn = document.getElementById('search-clear-btn');
    var resetBtn = document.getElementById('btn-reset-filters');
    var liveIndicator = document.getElementById('search-live-indicator');
    var tableContainer = document.getElementById('logs-table-container');
    var countPill = document.querySelector('.count-pill');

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
            var newTable = doc.getElementById('logs-table-container') || doc.querySelector('.table-card');
            if (newTable && tableContainer) {
                tableContainer.innerHTML = newTable.innerHTML;
            }

            // 2. Update Logged Events Count Pill
            var newCount = doc.querySelector('.count-pill');
            if (newCount && countPill) {
                countPill.innerHTML = newCount.innerHTML;
            }

            // 3. Update Reset button visibility
            var hasFilters = false;
            var formData = new FormData(form);
            for (var val of formData.values()) {
                if (val && val.trim()) { hasFilters = true; break; }
            }
            if (resetBtn) {
                resetBtn.style.display = hasFilters ? 'inline-block' : 'none';
            }

            // 4. Update browser URL history seamlessly without reload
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

    // Input listener with debounce (typing never reloads the page, cursor never lost)
    if (input) {
        input.addEventListener('input', function() {
            updateClearButton();
            if (searchTimer) clearTimeout(searchTimer);
            searchTimer = setTimeout(function() {
                performLiveFilter();
            }, 280);
        });

        input.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                if (searchTimer) clearTimeout(searchTimer);
                performLiveFilter();
            }
        });
    }

    if (typeSelect) {
        typeSelect.addEventListener('change', function() {
            typeSelect.classList.toggle('filter-active', Boolean(typeSelect.value));
            performLiveFilter();
        });
    }

    if (clearBtn) {
        clearBtn.addEventListener('click', function() {
            if (input) {
                input.value = '';
                input.focus();
                updateClearButton();
                performLiveFilter();
            }
        });
    }

    if (resetBtn) {
        resetBtn.addEventListener('click', function(e) {
            e.preventDefault();
            form.reset();
            if (input) input.value = '';
            if (typeSelect) {
                typeSelect.selectedIndex = 0;
                typeSelect.classList.remove('filter-active');
            }
            updateClearButton();
            performLiveFilter(window.location.pathname);
        });
    }

    // Intercept pagination clicks and empty state reset button
    if (tableContainer) {
        tableContainer.addEventListener('click', function(e) {
            var link = e.target.closest('a.pg-link, a.pg-num, #btn-clear-filters-empty');
            if (link) {
                e.preventDefault();
                if (link.id === 'btn-clear-filters-empty') {
                    form.reset();
                    if (input) input.value = '';
                    if (typeSelect) typeSelect.selectedIndex = 0;
                    updateClearButton();
                    performLiveFilter(window.location.pathname);
                } else if (link.href) {
                    performLiveFilter(link.href);
                }
            }
        });
    }
})();
</script>
