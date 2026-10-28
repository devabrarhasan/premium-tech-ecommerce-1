<?php
/**
 * Admin Inventory Management View
 * Minimal, Clean, & Premium Interface.
 * 
 * @var array $items
 * @var int $total
 * @var array $stats
 * @var array $categories
 * @var array $filters
 * @var int $currentPage
 * @var int $totalPages
 * @var string $pageTitle
 */

use App\Core\View;
use App\Core\Session;

$hasActiveFilters = !empty($filters['search']) 
    || !empty($filters['status']) 
    || !empty($filters['category_id']) 
    || ($filters['sort'] ?? 'priority') !== 'priority';
?>

<div class="inventory-page">

    <!-- 1. Header Section -->
    <div class="inventory-header">
        <div>
            <div class="title-row">
                <h1 class="page-title">Inventory Management</h1>
                <span class="count-pill">
                    <?= number_format((int) ($stats['total_units'] ?? 0)) ?> Units On Hand
                </span>
            </div>
            <p class="page-subtitle">Real-time warehouse stock tracking, threshold alert rules, and physical adjustments.</p>
        </div>

        <div class="header-buttons">
            <a href="<?= url('/admin/inventory/logs') ?>" class="btn-secondary" data-tooltip="View stock audit trail and history logs">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                    <line x1="16" y1="13" x2="8" y2="13"></line>
                    <line x1="16" y1="17" x2="8" y2="17"></line>
                    <polyline points="10 9 9 9 8 9"></polyline>
                </svg>
                <span>Audit Trail</span>
            </a>

            <a href="<?= url('/admin/products') ?>" class="btn-secondary" data-tooltip="Manage catalog products">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                    <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                    <line x1="12" y1="22.08" x2="12" y2="12"></line>
                </svg>
                <span>Products Catalog</span>
            </a>
        </div>
    </div>

    <!-- 2. Flash Alerts -->
    <?php if ($flashSuccess = Session::getFlash('success')): ?>
        <div class="alert alert-success">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
            <span><?= View::e($flashSuccess) ?></span>
        </div>
    <?php endif; ?>

    <?php if ($flashError = Session::getFlash('error')): ?>
        <div class="alert alert-error">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
            <span><?= View::e($flashError) ?></span>
        </div>
    <?php endif; ?>

    <!-- 3. KPI Summary Cards (Dashboard Live Performance UI/UX Pattern) -->
    <div class="stats-grid">
        <!-- Card 1: Tracked Items (Orangish Theme) -->
        <div class="kpi-premium-card" style="border-top-color: #EA580C;">
            <div>
                <div class="kpi-card-header">
                    <span class="kpi-card-label">Tracked Items</span>
                    <div class="kpi-icon-bubble" style="background: #FFF7ED; color: #EA580C; border-color: #FFEDD5; box-shadow: 0 2px 6px rgba(234, 88, 12, 0.12);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                            <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                            <line x1="12" y1="22.08" x2="12" y2="12"></line>
                        </svg>
                    </div>
                </div>
                <div class="card-metric-num">
                    <?= number_format((int) ($stats['total_items'] ?? 0)) ?>
                </div>
            </div>
            <div class="kpi-card-footer">
                <span>Total warehouse stock:</span>
                <span class="kpi-status-badge" style="color: #EA580C; background: #FFF7ED; border-color: #FFEDD5;">
                    <?= number_format((int) ($stats['total_units'] ?? 0)) ?> units
                </span>
            </div>
        </div>

        <!-- Card 2: In Stock (Green Theme) -->
        <div class="kpi-premium-card" style="border-top-color: #10B981;">
            <div>
                <div class="kpi-card-header">
                    <span class="kpi-card-label">In Stock</span>
                    <div class="kpi-icon-bubble" style="background: #ECFDF5; color: #059669; border-color: #A7F3D0; box-shadow: 0 2px 6px rgba(16, 185, 129, 0.12);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                    </div>
                </div>
                <div class="card-metric-num" style="color: #059669;">
                    <?= number_format((int) ($stats['in_stock_count'] ?? 0)) ?>
                </div>
            </div>
            <div class="kpi-card-footer">
                <span>Inventory condition:</span>
                <span class="kpi-status-badge" style="color: #059669; background: #ECFDF5; border-color: #A7F3D0;">
                    Healthy
                </span>
            </div>
        </div>

        <!-- Card 3: Low Stock Alert (Amber Theme) -->
        <div class="kpi-premium-card" style="border-top: 3.5px solid #F59E0B !important; border-top-color: #F59E0B !important; <?= ($stats['low_stock_count'] ?? 0) > 0 ? 'border-color: #FDE68A;' : '' ?>">
            <div>
                <div class="kpi-card-header">
                    <span class="kpi-card-label" style="color: <?= ($stats['low_stock_count'] ?? 0) > 0 ? '#D97706' : '#64748B' ?>;">Low Stock Alert</span>
                    <div class="kpi-icon-bubble" style="background: #FFFBEB; color: #D97706; border-color: #FDE68A; box-shadow: 0 2px 6px rgba(245, 158, 11, 0.12);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path>
                            <line x1="12" y1="9" x2="12" y2="13"></line>
                            <line x1="12" y1="17" x2="12.01" y2="17"></line>
                        </svg>
                    </div>
                </div>
                <div class="card-metric-num" style="color: <?= ($stats['low_stock_count'] ?? 0) > 0 ? '#D97706' : '#0F172A' ?>;">
                    <?= number_format((int) ($stats['low_stock_count'] ?? 0)) ?>
                </div>
            </div>
            <div class="kpi-card-footer">
                <span>Threshold rule:</span>
                <?php if (($stats['low_stock_count'] ?? 0) > 0): ?>
                    <span class="kpi-status-badge" style="color: #D97706; background: #FFFBEB; border-color: #FDE68A;">
                        Restock soon
                    </span>
                <?php else: ?>
                    <span class="kpi-status-badge" style="color: #D97706; background: #FFFBEB; border-color: #FDE68A;">
                        Optimal
                    </span>
                <?php endif; ?>
            </div>
        </div>

        <!-- Card 4: Out of Stock (Red Theme) -->
        <div class="kpi-premium-card" style="border-top: 3.5px solid #DC2626 !important; border-top-color: #DC2626 !important; <?= ($stats['out_of_stock_count'] ?? 0) > 0 ? 'border-color: #FECACA;' : '' ?>">
            <div>
                <div class="kpi-card-header">
                    <span class="kpi-card-label" style="color: <?= ($stats['out_of_stock_count'] ?? 0) > 0 ? '#DC2626' : '#64748B' ?>;">Out of Stock</span>
                    <div class="kpi-icon-bubble" style="background: #FEF2F2; color: #DC2626; border-color: #FECACA; box-shadow: 0 2px 6px rgba(220, 38, 38, 0.12);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="15" y1="9" x2="9" y2="15"></line>
                            <line x1="9" y1="9" x2="15" y2="15"></line>
                        </svg>
                    </div>
                </div>
                <div class="card-metric-num" style="color: <?= ($stats['out_of_stock_count'] ?? 0) > 0 ? '#DC2626' : '#0F172A' ?>;">
                    <?= number_format((int) ($stats['out_of_stock_count'] ?? 0)) ?>
                </div>
            </div>
            <div class="kpi-card-footer">
                <span>Immediate status:</span>
                <?php if (($stats['out_of_stock_count'] ?? 0) > 0): ?>
                    <span class="kpi-status-badge" style="color: #DC2626; background: #FEF2F2; border-color: #FECACA;">
                        Restock required
                    </span>
                <?php else: ?>
                    <span class="kpi-status-badge" style="color: #DC2626; background: #FEF2F2; border-color: #FECACA;">
                        Zero out
                    </span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- 4. Clean & Minimal Filter Row -->
    <div class="filter-card">
        <form method="GET" action="<?= url('/admin/inventory') ?>" class="filter-form" id="inventory-filter-form" data-no-auto-submit="true">
            <!-- Search -->
            <div class="filter-search-box">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input 
                    type="text" 
                    name="search" 
                    id="inv-search-input"
                    value="<?= View::e($filters['search'] ?? '') ?>" 
                    placeholder="Search by product name or SKU..." 
                    autocomplete="off"
                    data-no-auto-submit="true"
                >
                <button type="button" id="search-clear-btn" class="search-clear-btn" title="Clear search" style="<?= !empty($filters['search']) ? 'display:flex;' : 'display:none;' ?>">
                    &times;
                </button>
                <span id="search-live-indicator" class="search-live-indicator" style="display:none;"></span>
            </div>

            <!-- Status Filter -->
            <select name="status" id="inv-status-select" class="filter-select select-narrow <?= !empty($filters['status']) ? 'filter-active' : '' ?>" data-no-auto-submit="true">
                <option value="">All Statuses</option>
                <option value="in_stock" <?= ($filters['status'] ?? '') === 'in_stock' ? 'selected' : '' ?>>In Stock</option>
                <option value="low_stock" <?= ($filters['status'] ?? '') === 'low_stock' ? 'selected' : '' ?>>Low Stock</option>
                <option value="out_of_stock" <?= ($filters['status'] ?? '') === 'out_of_stock' ? 'selected' : '' ?>>Out of Stock</option>
            </select>

            <!-- Category Filter -->
            <select name="category_id" id="inv-category-select" class="filter-select <?= !empty($filters['category_id']) ? 'filter-active' : '' ?>" data-no-auto-submit="true">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat->id ?>" <?= ($filters['category_id'] ?? '') == $cat->id ? 'selected' : '' ?>>
                        <?= View::e($cat->name) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <!-- Sort Filter -->
            <select name="sort" id="inv-sort-select" class="filter-select select-narrow <?= (!empty($filters['sort']) && $filters['sort'] !== 'priority') ? 'filter-active' : '' ?>" data-no-auto-submit="true">
                <option value="priority" <?= ($filters['sort'] ?? '') === 'priority' ? 'selected' : '' ?>>Urgency (Low first)</option>
                <option value="stock_asc" <?= ($filters['sort'] ?? '') === 'stock_asc' ? 'selected' : '' ?>>Stock: Low to High</option>
                <option value="stock_desc" <?= ($filters['sort'] ?? '') === 'stock_desc' ? 'selected' : '' ?>>Stock: High to Low</option>
                <option value="name_asc" <?= ($filters['sort'] ?? '') === 'name_asc' ? 'selected' : '' ?>>Product Name (A-Z)</option>
                <option value="updated_desc" <?= ($filters['sort'] ?? '') === 'updated_desc' ? 'selected' : '' ?>>Recently Updated</option>
            </select>

            <a href="<?= url('/admin/inventory') ?>" id="btn-reset-filters" class="btn-reset" style="<?= $hasActiveFilters ? 'display:inline-flex;' : 'display:none;' ?>">
                Reset
            </a>
        </form>
    </div>

    <!-- 5. Inventory Data Table Card -->
    <div class="table-card" id="inventory-table-container">
        <!-- Touch scroll hint for mobile -->
        <div class="mobile-table-scroll-hint">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6"></polyline>
            </svg>
            <span>স্ক্রোল করে ইনভেন্টরি স্টক বিবরণ দেখুন &bull; Swipe horizontally to view full stock info</span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="9 18 15 12 9 6"></polyline>
            </svg>
        </div>

        <div class="table-wrap">
            <table class="inventory-table">
                <thead>
                    <tr>
                        <th style="padding-left: 20px;">Product &amp; SKU</th>
                        <th>Category</th>
                        <th style="text-align: center;">Current Stock</th>
                        <th style="text-align: center;">Alert Threshold</th>
                        <th style="text-align: center;">Status</th>
                        <th style="padding-right: 20px; text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($items)): ?>
                        <tr>
                            <td colspan="6" class="empty-state-cell">
                                <div class="empty-box">
                                    <div class="empty-icon-wrap">
                                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                                            <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                                            <line x1="12" y1="22.08" x2="12" y2="12"></line>
                                        </svg>
                                    </div>
                                    <div class="empty-title">No Inventory Items Found</div>
                                    <div class="empty-subtitle">Try adjusting your search criteria or add new items to your catalog.</div>
                                    <?php if ($hasActiveFilters): ?>
                                        <button type="button" class="btn-clear-empty" id="btn-clear-filters-empty">Clear Active Filters</button>
                                    <?php else: ?>
                                        <a href="<?= url('/admin/products/create') ?>" class="btn-create" style="margin-top: 10px; display: inline-flex;">+ Add Product</a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($items as $item): ?>
                            <?php
                                $qty = (int) $item->quantity;
                                $threshold = (int) ($item->low_stock_threshold ?? 5);
                                $isOut = $qty <= 0;
                                $isLow = !$isOut && $qty <= $threshold;
                                
                                $statusClass = match ($item->status) {
                                    'out_of_stock' => 'pill-out',
                                    'low_stock' => 'pill-low',
                                    default => 'pill-ok',
                                };
                                $statusLabel = match ($item->status) {
                                    'out_of_stock' => 'Out of Stock',
                                    'low_stock' => 'Low Stock',
                                    default => 'In Stock',
                                };
                            ?>
                            <tr class="table-row">
                                <!-- Product & Thumbnail -->
                                <td style="padding-left: 20px;">
                                    <div class="product-col">
                                        <div class="thumb-container">
                                            <?php if (!empty($item->product_thumbnail)): ?>
                                                <img src="<?= View::e($item->product_thumbnail) ?>" alt="" class="thumb-img" onerror="this.src='/assets/images/placeholder.svg';">
                                            <?php else: ?>
                                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                                                </svg>
                                            <?php endif; ?>
                                        </div>
                                        <div class="product-details">
                                            <div class="product-title-row">
                                                <a href="<?= url('/admin/products/' . $item->product_id . '/edit') ?>" class="product-name" data-tooltip="Edit product in catalog">
                                                    <?= View::e($item->product_name ?? 'Product #' . $item->product_id) ?>
                                                </a>
                                                <?php if (!empty($item->variant_name)): ?>
                                                    <span class="variant-pill">
                                                        <?= View::e($item->variant_name) ?>
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="product-sku">
                                                <span>SKU:</span> <code><?= View::e($item->sku) ?></code>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Category -->
                                <td>
                                    <span class="cat-label"><?= View::e($item->category_name ?? '—') ?></span>
                                </td>

                                <!-- Current Stock Units -->
                                <td style="text-align: center;">
                                    <div class="stock-cell">
                                        <span class="stock-qty <?= $isOut ? 'qty-out' : ($isLow ? 'qty-low' : 'qty-ok') ?>">
                                            <?= $qty ?>
                                        </span>
                                        <span class="stock-unit">units</span>
                                    </div>
                                </td>

                                <!-- Alert Threshold -->
                                <td style="text-align: center;">
                                    <button 
                                        type="button" 
                                        class="btn-threshold-pill"
                                        onclick="openThresholdModal(<?= (int) $item->product_id ?>, '<?= View::e(addslashes($item->product_name ?? '')) ?>', <?= $threshold ?>, <?= $item->variant_id ? (int)$item->variant_id : 'null' ?>)"
                                        data-tooltip="Edit alert threshold"
                                    >
                                        <span>&le; <?= $threshold ?> units</span>
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                        </svg>
                                    </button>
                                </td>

                                <!-- Status Pill -->
                                <td style="text-align: center;">
                                    <span class="status-pill <?= $statusClass ?>">
                                        <span class="status-dot"></span>
                                        <span><?= $statusLabel ?></span>
                                    </span>
                                </td>

                                <!-- Action -->
                                <td style="padding-right: 20px; text-align: right;">
                                    <button 
                                        type="button"
                                        class="btn-adjust"
                                        onclick="openAdjustModal(<?= (int) $item->product_id ?>, '<?= View::e(addslashes($item->product_name ?? '')) ?>', '<?= View::e(addslashes($item->sku)) ?>', <?= $qty ?>, <?= $item->variant_id ? (int)$item->variant_id : 'null' ?>)"
                                        data-tooltip="Adjust Stock"
                                    >
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="4" y1="21" x2="4" y2="14"></line>
                                            <line x1="4" y1="10" x2="4" y2="3"></line>
                                            <line x1="12" y1="21" x2="12" y2="12"></line>
                                            <line x1="12" y1="8" x2="12" y2="3"></line>
                                            <line x1="20" y1="21" x2="20" y2="16"></line>
                                            <line x1="20" y1="12" x2="20" y2="3"></line>
                                            <line x1="1" y1="14" x2="7" y2="14"></line>
                                            <line x1="9" y1="8" x2="15" y2="8"></line>
                                            <line x1="17" y1="16" x2="23" y2="16"></line>
                                        </svg>
                                        <span>Adjust Stock</span>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- 6. Clean Pagination -->
        <?php if (!empty($items) && ($totalPages ?? 1) > 1): ?>
            <div class="pagination-footer">
                <div class="pagination-text">
                    Page <?= (int) $currentPage ?> of <?= (int) $totalPages ?> (<?= (int) $total ?> items)
                </div>
                <div class="pagination-links">
                    <?php 
                        $queryArgs = $filters;
                        unset($queryArgs['page']);
                        $queryString = http_build_query(array_filter($queryArgs));
                        $basePageUrl = url('/admin/inventory') . '?' . ($queryString ? $queryString . '&' : '');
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

<!-- Stock Adjustment Modal -->
<div id="adjust-modal" class="modal-backdrop" style="display: none;">
    <div class="modal-dialog">
        <!-- Header -->
        <div class="modal-header">
            <div>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <h3 class="modal-title">Adjust Warehouse Stock</h3>
                    <span id="adjust-modal-dirty-badge" style="display: none; padding: 2px 8px; border-radius: 9999px; background: #FFFBEB; color: #D97706; font-size: 11px; font-weight: 700; border: 1px solid #FDE68A; align-items: center; gap: 4px;">
                        <span style="display: inline-block; width: 5px; height: 5px; border-radius: 50%; background: #F59E0B;"></span>
                        Unsaved Changes
                    </span>
                </div>
                <div id="modal-sku" class="modal-sku-tag"></div>
            </div>
            <button type="button" class="btn-modal-close" onclick="requestCloseAdjustModal()" aria-label="Close modal">&times;</button>
        </div>

        <!-- Form -->
        <form id="adjust-form" method="POST" action="">
            <?= csrf_field() ?>
            <input type="hidden" id="modal-variant-id" name="variant_id" value="">

            <div class="modal-body">
                <!-- Product Overview Strip -->
                <div class="modal-product-strip">
                    <div>
                        <div class="strip-label">Target Item</div>
                        <div id="modal-prod-name" class="strip-value"></div>
                    </div>
                    <div style="text-align: right;">
                        <div class="strip-label">Current Stock</div>
                        <div class="strip-count"><span id="modal-curr-stock">0</span> <span style="font-size: 11px; font-weight: normal; color: #64748B;">units</span></div>
                    </div>
                </div>

                <!-- Operation Type Segmented Cards -->
                <div class="modal-field">
                    <label class="modal-label">Adjustment Operation</label>
                    <div class="op-grid">
                        <label class="op-card">
                            <input type="radio" name="adjustment_type" value="add" checked onchange="updatePreview()">
                            <div class="op-content op-add">
                                <span class="op-title">+ Add Stock</span>
                                <span class="op-desc">Inbound / Restock</span>
                            </div>
                        </label>

                        <label class="op-card">
                            <input type="radio" name="adjustment_type" value="subtract" onchange="updatePreview()">
                            <div class="op-content op-sub">
                                <span class="op-title">- Remove</span>
                                <span class="op-desc">Damage / Loss</span>
                            </div>
                        </label>

                        <label class="op-card">
                            <input type="radio" name="adjustment_type" value="set" onchange="updatePreview()">
                            <div class="op-content op-set">
                                <span class="op-title">= Set Exact</span>
                                <span class="op-desc">Physical Recount</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Quantity Amount -->
                <div class="modal-field">
                    <label class="modal-label" for="modal-amount">Quantity / Units <span style="color: #EF4444;">*</span></label>
                    <input 
                        type="number" 
                        min="0" 
                        id="modal-amount" 
                        name="amount" 
                        value="10" 
                        required 
                        oninput="updatePreview()"
                        class="modal-input modal-input-lg"
                    >
                </div>

                <!-- Adjustment Reason -->
                <div class="modal-field">
                    <label class="modal-label" for="modal-reason">Adjustment Reason <span style="color: #EF4444;">*</span></label>
                    <select 
                        id="reason-presets" 
                        class="modal-select"
                        onchange="if(this.value !== 'other') document.getElementById('modal-reason').value = this.value;"
                    >
                        <option value="Supplier Shipment / Restock">Supplier Shipment / Restock</option>
                        <option value="Physical Warehouse Inventory Audit">Physical Warehouse Inventory Audit</option>
                        <option value="Damaged / Defective Stock Written Off">Damaged / Defective Stock Written Off</option>
                        <option value="Customer Return Stocked In">Customer Return Stocked In</option>
                        <option value="Display / Demonstration Unit Allocated">Display / Demonstration Unit Allocated</option>
                        <option value="other">Custom Reason...</option>
                    </select>
                    <input 
                        type="text" 
                        id="modal-reason" 
                        name="reason" 
                        value="Supplier Shipment / Restock" 
                        placeholder="Enter adjustment note or purchase order reference..." 
                        required 
                        class="modal-input"
                        style="margin-top: 8px;"
                    >
                </div>

                <!-- Live Projected Stock Preview -->
                <div class="preview-strip">
                    <span class="preview-label">Projected Stock Level:</span>
                    <span id="modal-projected" class="preview-value">0 &rarr; 10 units</span>
                </div>
            </div>

            <!-- Footer Actions -->
            <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="requestCloseAdjustModal()">Cancel</button>
                <button type="submit" class="btn-modal-submit">Confirm &amp; Log Adjustment</button>
            </div>
        </form>
    </div>
</div>

<!-- Threshold Edit Modal -->
<div id="threshold-modal" class="modal-backdrop" style="display: none;">
    <div class="modal-dialog modal-dialog-sm">
        <div class="modal-header">
            <div>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <h3 class="modal-title">Low Stock Threshold</h3>
                    <span id="thresh-modal-dirty-badge" style="display: none; padding: 2px 8px; border-radius: 9999px; background: #FFFBEB; color: #D97706; font-size: 11px; font-weight: 700; border: 1px solid #FDE68A; align-items: center; gap: 4px;">
                        <span style="display: inline-block; width: 5px; height: 5px; border-radius: 50%; background: #F59E0B;"></span>
                        Unsaved Changes
                    </span>
                </div>
                <div id="thresh-prod-name" class="modal-sku-tag"></div>
            </div>
            <button type="button" class="btn-modal-close" onclick="requestCloseThresholdModal()" aria-label="Close modal">&times;</button>
        </div>

        <form id="threshold-form" method="POST" action="">
            <?= csrf_field() ?>
            <input type="hidden" id="thresh-variant-id" name="variant_id" value="">

            <div class="modal-body">
                <div class="modal-field">
                    <label class="modal-label" for="thresh-input">Alert Trigger Units <span style="color: #EF4444;">*</span></label>
                    <input 
                        type="number" 
                        min="1" 
                        id="thresh-input" 
                        name="threshold" 
                        required 
                        class="modal-input modal-input-lg"
                    >
                    <span class="modal-hint">
                        When available warehouse stock drops to or below this number, the item triggers a Low Stock alert badge.
                    </span>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="requestCloseThresholdModal()">Cancel</button>
                <button type="submit" class="btn-modal-submit">Save Threshold</button>
            </div>
        </form>
    </div>
</div>

<!-- CSS (Minimal, Clean, Professional) -->
<style>
.inventory-page {
    max-width: 1380px;
    margin: 0 auto;
    padding: 4px 0 32px;
    font-family: inherit;
    color: #0F172A;
}

/* Header */
.inventory-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 22px;
    flex-wrap: wrap;
    gap: 16px;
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
.header-buttons {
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

/* Alerts */
.alert {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 11px 16px;
    border-radius: 8px;
    font-size: 13px;
    margin-bottom: 18px;
}
.alert-success {
    background: #ECFDF5;
    border: 1px solid #A7F3D0;
    color: #065F46;
}
.alert-error {
    background: #FEF2F2;
    border: 1px solid #FECACA;
    color: #991B1B;
}

/* KPI Summary Cards (Matching Dashboard Live Performance Cards Design & UI) */
.stats-grid {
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

/* Premium Filter Dropdowns (Matching Products, Categories & Orders) */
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
.filter-select:has(option:checked:not([value=""]):not([value="priority"])) {
    border-color: #FDBA74 !important;
    background-color: #FFF7ED !important;
    color: #C2410C !important;
    font-weight: 700 !important;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%23EA580C' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E") !important;
    box-shadow: 0 1px 3px rgba(234, 88, 12, 0.12) !important;
}
.filter-select.filter-active:hover,
.filter-select:has(option:checked:not([value=""]):not([value="priority"])):hover {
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
.inventory-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
    text-align: left;
}
.inventory-table thead {
    background: #F8FAFC;
    border-bottom: 1px solid #E2E8F0;
}
.inventory-table th {
    padding: 12px 14px;
    font-size: 11px;
    font-weight: 700;
    color: #64748B;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    white-space: nowrap;
}
.inventory-table tbody tr {
    border-bottom: 1px solid #F1F5F9;
    transition: background 0.12s ease;
}
.inventory-table tbody tr:hover {
    background: #F8FAFC;
}
.inventory-table tbody tr:last-child {
    border-bottom: none;
}
.inventory-table td {
    padding: 12px 14px;
    vertical-align: middle;
}

/* Product Column */
.product-col {
    display: flex;
    align-items: center;
    gap: 12px;
}
.thumb-container {
    width: 42px;
    height: 42px;
    border-radius: 8px;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.thumb-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.product-details {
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
    font-size: 13.5px;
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
.cat-label {
    color: #64748B;
    font-size: 12.5px;
}

/* Stock Cell */
.stock-cell {
    display: flex;
    align-items: baseline;
    justify-content: center;
    gap: 3px;
}
.stock-qty {
    font-size: 16px;
    font-weight: 800;
    font-family: inherit;
}
.stock-unit {
    font-size: 11px;
    color: #64748B;
}
.qty-ok { color: #0F172A; }
.qty-low { color: #D97706; }
.qty-out { color: #DC2626; }

/* Threshold Button Pill */
.btn-threshold-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    color: #334155;
    padding: 4px 9px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.15s ease;
}
.btn-threshold-pill:hover {
    background: #FFF7ED;
    border-color: #FFEDD5;
    color: #EA580C;
}

/* Status Pill */
.status-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 11px;
    font-weight: 600;
    padding: 2.5px 9px;
    border-radius: 9999px;
    white-space: nowrap;
}
.status-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
}
.pill-ok {
    background: #ECFDF5;
    color: #059669;
    border: 1px solid #A7F3D0;
}
.pill-ok .status-dot { background: #10B981; }

.pill-low {
    background: #FFFBEB;
    color: #D97706;
    border: 1px solid #FDE68A;
}
.pill-low .status-dot { background: #F59E0B; }

.pill-out {
    background: #FEF2F2;
    color: #DC2626;
    border: 1px solid #FECACA;
}
.pill-out .status-dot { background: #EF4444; }

/* Action Button */
.btn-adjust {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: linear-gradient(135deg, #F97316 0%, #EA580C 100%);
    color: #FFFFFF;
    border: none;
    padding: 6.5px 13px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    box-shadow: 0 2px 6px rgba(249, 115, 22, 0.25);
    transition: all 0.15s ease;
}
.btn-adjust:hover {
    background: linear-gradient(135deg, #EA580C 0%, #C2410C 100%);
    box-shadow: 0 4px 12px rgba(249, 115, 22, 0.35);
    transform: translateY(-1px);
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

/* Modal Dialogs */
.modal-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.45);
    backdrop-filter: blur(4px);
    z-index: 9999;
    align-items: center;
    justify-content: center;
    padding: 20px;
}
.modal-dialog {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    width: 100%;
    max-width: 480px;
    overflow: hidden;
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
    animation: modalPop 0.2s cubic-bezier(0.16, 1, 0.3, 1);
}
.modal-dialog-sm {
    max-width: 400px;
}
@keyframes modalPop {
    from { opacity: 0; transform: scale(0.96) translateY(4px); }
    to { opacity: 1; transform: scale(1) translateY(0); }
}
.modal-header {
    padding: 16px 20px;
    border-bottom: 1px solid #E2E8F0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #F8FAFC;
}
.modal-title {
    font-size: 15px;
    font-weight: 700;
    color: #0F172A;
    margin: 0;
}
.modal-sku-tag {
    font-size: 11px;
    color: #64748B;
    font-family: monospace;
    margin-top: 2px;
}
.btn-modal-close {
    background: none;
    border: none;
    color: #94A3B8;
    font-size: 20px;
    line-height: 1;
    cursor: pointer;
    padding: 2px;
    transition: color 0.15s;
}
.btn-modal-close:hover {
    color: #0F172A;
}
.modal-body {
    padding: 20px;
}
.modal-product-strip {
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 8px;
    padding: 10px 14px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
}
.strip-label {
    font-size: 10.5px;
    color: #64748B;
    text-transform: uppercase;
    font-weight: 600;
    letter-spacing: 0.03em;
}
.strip-value {
    font-size: 13px;
    font-weight: 700;
    color: #0F172A;
    margin-top: 1px;
}
.strip-count {
    font-size: 16px;
    font-weight: 800;
    color: #EA580C;
}
.modal-field {
    margin-bottom: 16px;
}
.modal-label {
    display: block;
    font-size: 12px;
    font-weight: 600;
    color: #334155;
    margin-bottom: 6px;
}
.modal-hint {
    font-size: 11.5px;
    color: #64748B;
    margin-top: 5px;
    display: block;
    line-height: 1.4;
}
.modal-input {
    width: 100%;
    padding: 8px 12px;
    border: 1px solid #E2E8F0;
    border-radius: 6px;
    font-size: 13px;
    color: #0F172A;
    background: #FFFFFF;
    outline: none;
    transition: border-color 0.15s;
    box-sizing: border-box;
}
.modal-input:focus {
    border-color: #F97316;
}
.modal-input-lg {
    font-size: 16px;
    font-weight: 700;
    padding: 9px 12px;
}
.modal-select {
    width: 100%;
    padding: 8px 12px;
    border: 1px solid #E2E8F0;
    border-radius: 6px;
    font-size: 13px;
    color: #0F172A;
    background: #FFFFFF;
    outline: none;
    cursor: pointer;
    box-sizing: border-box;
}
.modal-select:focus {
    border-color: #F97316;
}

/* Operation Grid */
.op-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 8px;
}
.op-card {
    position: relative;
    cursor: pointer;
    margin: 0;
}
.op-card input[type="radio"] {
    position: absolute;
    opacity: 0;
    width: 0;
    height: 0;
}
.op-content {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    padding: 10px 8px;
    border: 1px solid #E2E8F0;
    border-radius: 8px;
    background: #F8FAFC;
    transition: all 0.15s ease;
}
.op-title {
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 2px;
}
.op-desc {
    font-size: 10px;
    color: #64748B;
}
.op-card input[type="radio"]:checked + .op-add {
    background: #ECFDF5;
    border-color: #10B981;
    color: #065F46;
}
.op-card input[type="radio"]:checked + .op-add .op-desc { color: #059669; }

.op-card input[type="radio"]:checked + .op-sub {
    background: #FEF2F2;
    border-color: #EF4444;
    color: #991B1B;
}
.op-card input[type="radio"]:checked + .op-sub .op-desc { color: #DC2626; }

.op-card input[type="radio"]:checked + .op-set {
    background: #FFF7ED;
    border-color: #F97316;
    color: #9A3412;
}
.op-card input[type="radio"]:checked + .op-set .op-desc { color: #EA580C; }

/* Preview Strip */
.preview-strip {
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 8px;
    padding: 10px 14px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.preview-label {
    font-size: 12px;
    color: #64748B;
    font-weight: 500;
}
.preview-value {
    font-size: 13.5px;
    font-weight: 700;
}

/* Modal Footer */
.modal-footer {
    padding: 14px 20px;
    border-top: 1px solid #E2E8F0;
    background: #F8FAFC;
    display: flex;
    justify-content: flex-end;
    gap: 8px;
}
.btn-modal-cancel {
    padding: 8px 14px;
    background: #FFFFFF;
    border: 1px solid #CBD5E1;
    border-radius: 6px;
    font-size: 12.5px;
    font-weight: 600;
    color: #475569;
    cursor: pointer;
    transition: all 0.15s ease;
}
.btn-modal-cancel:hover {
    background: #F1F5F9;
    color: #0F172A;
}
.btn-modal-submit {
    padding: 8px 16px;
    background: linear-gradient(135deg, #F97316 0%, #EA580C 100%);
    border: none;
    border-radius: 6px;
    font-size: 12.5px;
    font-weight: 600;
    color: #FFFFFF;
    cursor: pointer;
    box-shadow: 0 2px 6px rgba(249, 115, 22, 0.25);
    transition: all 0.15s ease;
}
.btn-modal-submit:hover {
    background: linear-gradient(135deg, #EA580C 0%, #C2410C 100%);
    box-shadow: 0 4px 12px rgba(249, 115, 22, 0.35);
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
    .inventory-page {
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

/* Standard Mobile & Tablet (<= 768px) - Full Isolation Matching Products & Orders */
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
    .inventory-table {
        min-width: 780px !important;
    }
    .inventory-table th {
        padding: 10px 10px;
        font-size: 10.5px;
    }
    .inventory-table td {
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

    /* Stock Adjustment Modal & Threshold Modal Responsive */
    .modal-backdrop {
        padding: 12px !important;
    }
    .modal-dialog {
        width: 100% !important;
        max-width: 100% !important;
        max-height: 94vh !important;
        display: flex !important;
        flex-direction: column !important;
        border-radius: 14px !important;
        margin: auto !important;
    }
    .modal-dialog-sm {
        max-width: 100% !important;
    }
    .modal-dialog form {
        display: flex !important;
        flex-direction: column !important;
        max-height: calc(94vh - 60px) !important;
        overflow: hidden !important;
    }
    .modal-body {
        overflow-y: auto !important;
        -webkit-overflow-scrolling: touch !important;
        padding: 16px 14px !important;
    }
    .modal-header {
        padding: 14px 16px !important;
    }
    .modal-title {
        font-size: 15px !important;
    }
    .modal-product-strip {
        padding: 10px 12px !important;
        margin-bottom: 12px !important;
    }
    .op-grid {
        grid-template-columns: repeat(3, 1fr) !important;
        gap: 6px !important;
    }
    .op-content {
        padding: 8px 4px !important;
    }
    .op-title {
        font-size: 11px !important;
    }
    .op-desc {
        font-size: 9px !important;
    }
    .modal-footer {
        padding: 12px 14px !important;
        flex-wrap: wrap !important;
        gap: 8px !important;
    }
    .btn-modal-cancel, .btn-modal-submit {
        flex: 1 1 calc(50% - 6px) !important;
        height: 42px !important;
        justify-content: center !important;
        font-size: 13px !important;
        min-width: 110px !important;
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
    .filter-select,
    .modal-input,
    .modal-select {
        font-size: 16px !important;
    }
    .filter-form {
        grid-template-columns: 1fr;
        gap: 8px;
    }
    .inventory-table {
        min-width: 760px !important;
    }

    /* Op grid 1-column on ultra-narrow for readability */
    .op-grid {
        grid-template-columns: 1fr !important;
        gap: 6px !important;
    }
    .op-content {
        flex-direction: row !important;
        justify-content: space-between !important;
        padding: 10px 14px !important;
        text-align: left !important;
    }
    .op-desc {
        font-size: 11px !important;
    }
    .btn-modal-cancel, .btn-modal-submit {
        flex: 1 1 100% !important;
    }
}

/* Ultra Small / Foldable (<= 340px) */
@media (max-width: 340px) {
    .stats-grid {
        grid-template-columns: 1fr !important;
    }
}
</style>

<script>
let currentStockForModal = 0;

// --- Unsaved Changes Dirty State Tracking for Inventory Modals ---
var isAdjustFormSubmitting = false;
var initialAdjustSnapshot = null;
var isThresholdFormSubmitting = false;
var initialThresholdSnapshot = null;

function serializeAdjustState() {
    var op = document.querySelector('input[name="adjustment_type"]:checked');
    var amt = document.getElementById('modal-amount');
    var reason = document.getElementById('modal-reason');
    return JSON.stringify({
        type: op ? op.value : 'add',
        amount: amt ? amt.value.trim() : '',
        reason: reason ? reason.value.trim() : ''
    });
}

function isAdjustDirty() {
    var modal = document.getElementById('adjust-modal');
    if (!modal || modal.style.display === 'none' || modal.style.display === '') return false;
    if (isAdjustFormSubmitting) return false;
    if (!initialAdjustSnapshot) return false;
    return serializeAdjustState() !== initialAdjustSnapshot;
}

function updateAdjustDirtyBadge() {
    var badge = document.getElementById('adjust-modal-dirty-badge');
    if (!badge) return;
    badge.style.display = isAdjustDirty() ? 'inline-flex' : 'none';
}

function serializeThresholdState() {
    var input = document.getElementById('thresh-input');
    return input ? input.value.trim() : '';
}

function isThresholdDirty() {
    var modal = document.getElementById('threshold-modal');
    if (!modal || modal.style.display === 'none' || modal.style.display === '') return false;
    if (isThresholdFormSubmitting) return false;
    if (initialThresholdSnapshot === null) return false;
    return serializeThresholdState() !== initialThresholdSnapshot;
}

function updateThresholdDirtyBadge() {
    var badge = document.getElementById('thresh-modal-dirty-badge');
    if (!badge) return;
    badge.style.display = isThresholdDirty() ? 'inline-flex' : 'none';
}

function openAdjustModal(productId, prodName, sku, currentStock, variantId) {
    currentStockForModal = currentStock;
    document.getElementById('modal-prod-name').innerText = prodName;
    document.getElementById('modal-sku').innerText = 'SKU: ' + sku;
    document.getElementById('modal-curr-stock').innerText = currentStock;
    document.getElementById('modal-variant-id').value = variantId || '';
    document.getElementById('modal-amount').value = 10;
    document.getElementById('modal-reason').value = 'Supplier Shipment / Restock';
    var presets = document.getElementById('reason-presets');
    if (presets) presets.value = 'Supplier Shipment / Restock';
    document.getElementById('adjust-form').action = '<?= url('/admin/inventory') ?>/' + productId + '/adjust';
    
    // Default radio back to 'add'
    const addRadio = document.querySelector('input[name="adjustment_type"][value="add"]');
    if (addRadio) addRadio.checked = true;

    updatePreview();
    isAdjustFormSubmitting = false;
    const modal = document.getElementById('adjust-modal');
    modal.style.display = 'flex';

    setTimeout(function() {
        initialAdjustSnapshot = serializeAdjustState();
        updateAdjustDirtyBadge();
    }, 60);
}

function forceCloseAdjustModal() {
    document.getElementById('adjust-modal').style.display = 'none';
    initialAdjustSnapshot = null;
    isAdjustFormSubmitting = false;
    updateAdjustDirtyBadge();
}

function requestCloseAdjustModal() {
    var modal = document.getElementById('adjust-modal');
    if (!modal || modal.style.display === 'none' || modal.style.display === '') return;

    if (!isAdjustDirty()) {
        forceCloseAdjustModal();
        return;
    }

    if (window.AdminConfirm) {
        window.AdminConfirm({
            title: 'Discard Stock Adjustment?',
            message: 'You have entered stock adjustment values that have not been logged. If you close now, your changes will be discarded.',
            confirmText: 'Yes, Discard Changes',
            cancelText: 'Keep Editing',
            type: 'warning'
        }).then(function(confirmed) {
            if (confirmed) forceCloseAdjustModal();
        });
    } else {
        if (confirm('Discard stock adjustment changes?')) {
            forceCloseAdjustModal();
        }
    }
}

function closeAdjustModal() {
    requestCloseAdjustModal();
}

function updatePreview() {
    const amount = parseInt(document.getElementById('modal-amount').value) || 0;
    const op = document.querySelector('input[name="adjustment_type"]:checked')?.value || 'add';
    const projEl = document.getElementById('modal-projected');

    let newStock = currentStockForModal;
    let color = '#059669';

    if (op === 'add') {
        newStock = currentStockForModal + amount;
        color = '#059669';
    } else if (op === 'subtract') {
        newStock = Math.max(0, currentStockForModal - amount);
        color = newStock <= 0 ? '#DC2626' : '#D97706';
    } else if (op === 'set') {
        newStock = amount;
        color = '#EA580C';
    }

    projEl.style.color = color;
    projEl.innerText = currentStockForModal + ' → ' + newStock + ' units';
    updateAdjustDirtyBadge();
}

function openThresholdModal(productId, prodName, threshold, variantId) {
    document.getElementById('thresh-prod-name').innerText = prodName;
    document.getElementById('thresh-input').value = threshold;
    document.getElementById('thresh-variant-id').value = variantId || '';
    document.getElementById('threshold-form').action = '<?= url('/admin/inventory') ?>/' + productId + '/threshold';
    isThresholdFormSubmitting = false;
    const modal = document.getElementById('threshold-modal');
    modal.style.display = 'flex';

    setTimeout(function() {
        initialThresholdSnapshot = serializeThresholdState();
        updateThresholdDirtyBadge();
    }, 60);
}

function forceCloseThresholdModal() {
    document.getElementById('threshold-modal').style.display = 'none';
    initialThresholdSnapshot = null;
    isThresholdFormSubmitting = false;
    updateThresholdDirtyBadge();
}

function requestCloseThresholdModal() {
    var modal = document.getElementById('threshold-modal');
    if (!modal || modal.style.display === 'none' || modal.style.display === '') return;

    if (!isThresholdDirty()) {
        forceCloseThresholdModal();
        return;
    }

    if (window.AdminConfirm) {
        window.AdminConfirm({
            title: 'Discard Threshold Changes?',
            message: 'You have entered a new threshold value without saving. If you close now, your changes will be discarded.',
            confirmText: 'Yes, Discard Changes',
            cancelText: 'Keep Editing',
            type: 'warning'
        }).then(function(confirmed) {
            if (confirmed) forceCloseThresholdModal();
        });
    } else {
        if (confirm('Discard threshold changes?')) {
            forceCloseThresholdModal();
        }
    }
}

function closeThresholdModal() {
    requestCloseThresholdModal();
}

// Modal event listeners and dirty monitoring
document.addEventListener('DOMContentLoaded', function() {
    var adjForm = document.getElementById('adjust-form');
    if (adjForm) {
        adjForm.addEventListener('input', updateAdjustDirtyBadge);
        adjForm.addEventListener('change', updateAdjustDirtyBadge);
        adjForm.addEventListener('submit', function() {
            isAdjustFormSubmitting = true;
            updateAdjustDirtyBadge();
        });
    }

    var thrForm = document.getElementById('threshold-form');
    if (thrForm) {
        thrForm.addEventListener('input', updateThresholdDirtyBadge);
        thrForm.addEventListener('change', updateThresholdDirtyBadge);
        thrForm.addEventListener('submit', function() {
            isThresholdFormSubmitting = true;
            updateThresholdDirtyBadge();
        });
    }

    var adjModal = document.getElementById('adjust-modal');
    if (adjModal) {
        adjModal.addEventListener('click', function(e) {
            if (e.target === adjModal) requestCloseAdjustModal();
        });
    }

    var thrModal = document.getElementById('threshold-modal');
    if (thrModal) {
        thrModal.addEventListener('click', function(e) {
            if (e.target === thrModal) requestCloseThresholdModal();
        });
    }
});

// Close modals on escape key with confirmation if dirty
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        var adj = document.getElementById('adjust-modal');
        if (adj && adj.style.display !== 'none' && adj.style.display !== '') {
            requestCloseAdjustModal();
        }
        var thr = document.getElementById('threshold-modal');
        if (thr && thr.style.display !== 'none' && thr.style.display !== '') {
            requestCloseThresholdModal();
        }
    }
});

// Tab close / reload protection
window.addEventListener('beforeunload', function(e) {
    if ((isAdjustDirty() || isThresholdDirty()) && !isAdjustFormSubmitting && !isThresholdFormSubmitting) {
        e.preventDefault();
        e.returnValue = '';
        return '';
    }
});

// Page link click protection
document.addEventListener('click', function(e) {
    if ((!isAdjustDirty() && !isThresholdDirty()) || isAdjustFormSubmitting || isThresholdFormSubmitting) return;

    var link = e.target.closest('a');
    if (!link) return;

    var href = link.getAttribute('href');
    if (!href || href.startsWith('#') || href.startsWith('javascript:')) return;
    if (link.getAttribute('target') === '_blank') return;

    var targetUrl = link.href;
    if (!targetUrl || targetUrl === window.location.href) return;

    e.preventDefault();
    e.stopPropagation();

    var title = isAdjustDirty() ? 'Discard Stock Adjustment?' : 'Discard Threshold Changes?';
    var message = isAdjustDirty()
        ? 'You have unsaved stock adjustment data. If you leave this page, your adjustment will not be applied.'
        : 'You have modified the alert threshold without saving. If you leave now, your changes will be lost.';

    if (window.AdminConfirm) {
        window.AdminConfirm({
            title: title,
            message: message,
            confirmText: 'Leave Page',
            cancelText: 'Stay Here',
            type: 'warning'
        }).then(function(confirmed) {
            if (confirmed) {
                isAdjustFormSubmitting = true;
                isThresholdFormSubmitting = true;
                window.location.href = targetUrl;
            }
        });
    } else {
        if (confirm(message)) {
            isAdjustFormSubmitting = true;
            isThresholdFormSubmitting = true;
            window.location.href = targetUrl;
        }
    }
}, true);

// Live AJAX Filtering and Search (Matching Products Catalog Engine)
(function() {
    var form = document.getElementById('inventory-filter-form');
    var input = document.getElementById('inv-search-input');
    var clearBtn = document.getElementById('search-clear-btn');
    var resetBtn = document.getElementById('btn-reset-filters');
    var liveIndicator = document.getElementById('search-live-indicator');
    var tableContainer = document.getElementById('inventory-table-container');
    var countPill = document.querySelector('.count-pill');
    var statsGrid = document.querySelector('.top-cards-grid') || document.querySelector('.stats-grid');

    if (!form || !tableContainer) return;

    var searchTimer = null;
    var abortCtrl = null;

    function updateClearButton() {
        if (!clearBtn || !input) return;
        clearBtn.style.display = input.value.trim().length > 0 ? 'flex' : 'none';
    }

    function updateResetButtonVisibility() {
        if (!resetBtn || !form) return;
        var hasFilters = false;
        var formData = new FormData(form);
        for (var val of formData.values()) {
            if (val && val.trim()) { hasFilters = true; break; }
        }
        resetBtn.style.display = hasFilters ? 'inline-block' : 'none';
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
            var newTable = doc.getElementById('inventory-table-container') || doc.querySelector('.table-card');
            if (newTable && tableContainer) {
                tableContainer.innerHTML = newTable.innerHTML;
            }

            // 2. Update Units Count Pill
            var newCount = doc.querySelector('.count-pill');
            if (newCount && countPill) {
                countPill.innerHTML = newCount.innerHTML;
            }

            // 3. Update Stats Grid
            var newStats = doc.querySelector('.top-cards-grid') || doc.querySelector('.stats-grid');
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

    // Dropdown filters (Status, Category, Sort)
    var selects = form.querySelectorAll('select');
    selects.forEach(function(sel) {
        sel.addEventListener('change', function(e) {
            if (e) {
                e.preventDefault();
                e.stopPropagation();
            }
            if (sel.name === 'sort') {
                sel.classList.toggle('filter-active', Boolean(sel.value && sel.value !== 'priority'));
            } else {
                sel.classList.toggle('filter-active', Boolean(sel.value));
            }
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

    // Clear search button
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

    // Reset all filters button
    if (resetBtn) {
        resetBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            form.reset();
            if (input) input.value = '';
            selects.forEach(function(s) {
                s.selectedIndex = 0;
                s.classList.remove('filter-active');
            });
            updateClearButton();
            updateResetButtonVisibility();
            performLiveFilter(window.location.pathname);
        });
    }

    // Intercept clicks inside table (pagination links & empty state clear filter button)
    if (tableContainer) {
        tableContainer.addEventListener('click', function(e) {
            var link = e.target.closest('a.pg-link, a.pg-num, #btn-clear-filters-empty');
            if (link) {
                e.preventDefault();
                e.stopPropagation();
                if (link.id === 'btn-clear-filters-empty') {
                    form.reset();
                    if (input) input.value = '';
                    selects.forEach(function(s) {
                        s.selectedIndex = 0;
                        s.classList.remove('filter-active');
                    });
                    updateClearButton();
                    updateResetButtonVisibility();
                    performLiveFilter(window.location.pathname);
                } else if (link.href) {
                    performLiveFilter(link.href);
                }
            }
        });
    }
})();
</script>
