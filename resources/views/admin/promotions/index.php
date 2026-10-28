<?php
/**
 * Admin Promotions & Flash Sales Listing View
 * Minimal, Clean, & Premium Nexora Admin Interface.
 * 
 * @var array $promotions
 * @var array $stats
 * @var array $filters
 * @var string $pageTitle
 */

use App\Core\View;

$currStatus = strtolower($filters['status'] ?? 'all');
$hasActiveFilters = !empty($filters['search']) || $currStatus !== 'all';
?>

<div class="promotions-page">

    <!-- 1. Header Section -->
    <div class="page-header">
        <div>
            <div class="title-row">
                <h1 class="page-title">Promotions &amp; Flash Sales</h1>
                <span class="count-pill">
                    <?= (int) ($stats['total_promotions'] ?? count($promotions)) ?> Total Campaigns
                </span>
            </div>
            <p class="page-subtitle">Schedule marketing campaigns, campaign banners, multi-product discounts, and flash sales.</p>
        </div>

        <div class="header-actions">
            <a href="<?= url('/admin/promotions/create') ?>" class="btn-primary">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                <span>Create Promotion</span>
            </a>
        </div>
    </div>

    <!-- 2. Flash Alerts -->
    <?php if ($flashSuccess = \App\Core\Session::getFlash('success')): ?>
        <div class="alert alert-success">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            <span><?= View::e($flashSuccess) ?></span>
        </div>
    <?php endif; ?>

    <?php if ($flashError = \App\Core\Session::getFlash('error')): ?>
        <div class="alert alert-danger">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <span><?= View::e($flashError) ?></span>
        </div>
    <?php endif; ?>

    <!-- 3. KPI Summary Cards (Dashboard Live Performance UI/UX Pattern) -->
    <div class="stats-grid">
        <!-- Card 1: Active Now (Green Theme) -->
        <div class="kpi-premium-card" style="border-top: 3.5px solid #10B981 !important; border-top-color: #10B981 !important;">
            <div>
                <div class="kpi-card-header">
                    <span class="kpi-card-label">Active Now</span>
                    <div class="kpi-icon-bubble" style="background: #ECFDF5; color: #059669; border-color: #A7F3D0; box-shadow: 0 2px 6px rgba(16, 185, 129, 0.12);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                    </div>
                </div>
                <div class="card-metric-num" style="color: #059669;">
                    <?= number_format((int) ($stats['active_promotions'] ?? 0)) ?>
                </div>
            </div>
            <div class="kpi-card-footer">
                <span>Storefront status:</span>
                <span class="kpi-status-badge" style="color: #059669; background: #ECFDF5; border-color: #A7F3D0;">
                    Live now
                </span>
            </div>
        </div>

        <!-- Card 2: Scheduled (Orangish Theme) -->
        <div class="kpi-premium-card" style="border-top: 3.5px solid #EA580C !important; border-top-color: #EA580C !important;">
            <div>
                <div class="kpi-card-header">
                    <span class="kpi-card-label">Scheduled</span>
                    <div class="kpi-icon-bubble" style="background: #FFF7ED; color: #EA580C; border-color: #FFEDD5; box-shadow: 0 2px 6px rgba(234, 88, 12, 0.12);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                    </div>
                </div>
                <div class="card-metric-num">
                    <?= number_format((int) ($stats['scheduled_promotions'] ?? 0)) ?>
                </div>
            </div>
            <div class="kpi-card-footer">
                <span>Campaign pipeline:</span>
                <span class="kpi-status-badge" style="color: #EA580C; background: #FFF7ED; border-color: #FFEDD5;">
                    Upcoming dates
                </span>
            </div>
        </div>

        <!-- Card 3: Flash Sales (Amber Theme) -->
        <div class="kpi-premium-card" style="border-top: 3.5px solid #F59E0B !important; border-top-color: #F59E0B !important;">
            <div>
                <div class="kpi-card-header">
                    <span class="kpi-card-label" style="color: <?= ($stats['flash_sales_count'] ?? 0) > 0 ? '#D97706' : '#64748B' ?>;">Flash Sales</span>
                    <div class="kpi-icon-bubble" style="background: #FFFBEB; color: #D97706; border-color: #FDE68A; box-shadow: 0 2px 6px rgba(245, 158, 11, 0.12);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                        </svg>
                    </div>
                </div>
                <div class="card-metric-num" style="color: <?= ($stats['flash_sales_count'] ?? 0) > 0 ? '#D97706' : '#0F172A' ?>;">
                    <?= number_format((int) ($stats['flash_sales_count'] ?? 0)) ?>
                </div>
            </div>
            <div class="kpi-card-footer">
                <span>Urgency trigger:</span>
                <span class="kpi-status-badge" style="color: #D97706; background: #FFFBEB; border-color: #FDE68A;">
                    High priority
                </span>
            </div>
        </div>

        <!-- Card 4: Ended / Inactive (Red Theme) -->
        <div class="kpi-premium-card" style="border-top: 3.5px solid #DC2626 !important; border-top-color: #DC2626 !important;">
            <div>
                <div class="kpi-card-header">
                    <span class="kpi-card-label">Ended / Inactive</span>
                    <div class="kpi-icon-bubble" style="background: #FEF2F2; color: #DC2626; border-color: #FECACA; box-shadow: 0 2px 6px rgba(220, 38, 38, 0.12);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="4.93" y1="4.93" x2="19.07" y2="19.07"></line>
                        </svg>
                    </div>
                </div>
                <div class="card-metric-num">
                    <?= number_format((int) (($stats['expired_promotions'] ?? 0) + ($stats['inactive_promotions'] ?? 0))) ?>
                </div>
            </div>
            <div class="kpi-card-footer">
                <span>Archived count:</span>
                <span class="kpi-status-badge" style="color: #DC2626; background: #FEF2F2; border-color: #FECACA;">
                    Paused / Expired
                </span>
            </div>
        </div>
    </div>

    <!-- 4. Clean Filter Row & Status Tabs -->
    <div class="filter-card">
        <form method="GET" action="<?= url('/admin/promotions') ?>" class="filter-form" id="promotions-filter-form" data-no-auto-submit="true">
            <!-- Search -->
            <div class="filter-search-box">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input 
                    type="text" 
                    name="search" 
                    id="promo-search-input"
                    value="<?= View::e($filters['search'] ?? '') ?>" 
                    placeholder="Search campaigns by name or slug..." 
                    autocomplete="off"
                    data-no-auto-submit="true"
                >
                <button type="button" id="search-clear-btn" class="search-clear-btn" title="Clear search" style="<?= !empty($filters['search']) ? 'display:flex;' : 'display:none;' ?>">
                    &times;
                </button>
                <span id="search-live-indicator" class="search-live-indicator" style="display:none;"></span>
            </div>

            <!-- Status Filter Dropdown -->
            <select name="status" id="promo-status-select" class="filter-select select-narrow <?= $currStatus !== 'all' ? 'filter-active' : '' ?>" data-no-auto-submit="true">
                <option value="all" <?= $currStatus === 'all' ? 'selected' : '' ?>>All Statuses</option>
                <option value="active" <?= $currStatus === 'active' ? 'selected' : '' ?>>Active Now (<?= (int) ($stats['active_promotions'] ?? 0) ?>)</option>
                <option value="scheduled" <?= $currStatus === 'scheduled' ? 'selected' : '' ?>>Scheduled (<?= (int) ($stats['scheduled_promotions'] ?? 0) ?>)</option>
                <option value="flash_sales" <?= $currStatus === 'flash_sales' ? 'selected' : '' ?>>⚡ Flash Sales (<?= (int) ($stats['flash_sales_count'] ?? 0) ?>)</option>
                <option value="expired" <?= $currStatus === 'expired' ? 'selected' : '' ?>>Expired (<?= (int) ($stats['expired_promotions'] ?? 0) ?>)</option>
                <option value="inactive" <?= $currStatus === 'inactive' ? 'selected' : '' ?>>Inactive (<?= (int) ($stats['inactive_promotions'] ?? 0) ?>)</option>
            </select>

            <!-- Discount Type Filter -->
            <?php $currType = strtolower($filters['discount_type'] ?? ''); ?>
            <select name="discount_type" id="promo-type-select" class="filter-select select-narrow <?= !empty($currType) ? 'filter-active' : '' ?>" data-no-auto-submit="true">
                <option value="">All Discount Types</option>
                <option value="percentage" <?= $currType === 'percentage' ? 'selected' : '' ?>>Percentage (%)</option>
                <option value="fixed" <?= $currType === 'fixed' ? 'selected' : '' ?>>Fixed Amount ($)</option>
            </select>

            <!-- Sort Dropdown -->
            <?php $currSort = strtolower($filters['sort'] ?? 'newest'); ?>
            <select name="sort" id="promo-sort-select" class="filter-select select-narrow <?= ($currSort !== 'newest') ? 'filter-active' : '' ?>" data-no-auto-submit="true">
                <option value="newest" <?= $currSort === 'newest' ? 'selected' : '' ?>>Recently Created</option>
                <option value="ending_soon" <?= $currSort === 'ending_soon' ? 'selected' : '' ?>>Ending Soonest</option>
                <option value="starting_soon" <?= $currSort === 'starting_soon' ? 'selected' : '' ?>>Starting Soonest</option>
                <option value="discount_high" <?= $currSort === 'discount_high' ? 'selected' : '' ?>>Highest Discount</option>
                <option value="name_asc" <?= $currSort === 'name_asc' ? 'selected' : '' ?>>Campaign Name (A-Z)</option>
                <option value="oldest" <?= $currSort === 'oldest' ? 'selected' : '' ?>>Oldest Created</option>
            </select>

            <a href="<?= url('/admin/promotions') ?>" id="btn-reset-filters" class="btn-reset" style="<?= $hasActiveFilters ? 'display:inline-flex;' : 'display:none;' ?>">
                Reset
            </a>
        </form>
    </div>

    <!-- 5. Minimal Promotions Table Card -->
    <div class="table-card" id="promotions-table-container">
        <!-- Touch scroll hint for mobile -->
        <div class="mobile-table-scroll-hint">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6"></polyline>
            </svg>
            <span>Swipe horizontally to view full promotion details</span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="9 18 15 12 9 6"></polyline>
            </svg>
        </div>

        <div class="table-wrap">
            <table class="promo-table">
                <thead>
                    <tr>
                        <th style="padding-left: 20px;">Campaign Details</th>
                        <th>Discount Rate</th>
                        <th style="text-align: center;">Assigned Products</th>
                        <th>Active Schedule</th>
                        <th style="text-align: center;">Status</th>
                        <th style="padding-right: 20px; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($promotions)): ?>
                        <tr>
                            <td colspan="6" class="empty-state-cell">
                                <div class="empty-box">
                                    <div class="empty-icon-wrap">
                                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                                        </svg>
                                    </div>
                                    <div class="empty-title">No Promotion Campaigns Found</div>
                                    <div class="empty-subtitle">Launch a seasonal marketing event, category clearance, or high-urgency flash sale.</div>
                                    <?php if ($hasActiveFilters): ?>
                                        <button type="button" class="btn-clear-empty" id="btn-clear-filters-empty">Clear Active Filters</button>
                                    <?php else: ?>
                                        <a href="<?= url('/admin/promotions/create') ?>" class="btn-create" style="margin-top: 10px; display: inline-flex;">+ Create Promotion</a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($promotions as $p): ?>
                            <?php
                                $lifecycle = $p['lifecycle_status'] ?? 'inactive';
                                $badgeClass = match ($lifecycle) {
                                    'active' => 'pill-active',
                                    'scheduled' => 'pill-scheduled',
                                    'expired' => 'pill-expired',
                                    default => 'pill-inactive',
                                };
                                $badgeLabel = match ($lifecycle) {
                                    'active' => 'Active Now',
                                    'scheduled' => 'Scheduled',
                                    'expired' => 'Expired',
                                    default => 'Paused',
                                };
                                $isFlash = !empty($p['is_flash_sale']);
                            ?>
                            <tr class="table-row">
                                <!-- Campaign Details -->
                                <td style="padding-left: 20px;">
                                    <div class="campaign-col">
                                        <div class="campaign-icon-box">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                                            </svg>
                                        </div>
                                        <div class="campaign-details">
                                            <div class="campaign-title-row">
                                                <a href="<?= url('/admin/promotions/' . (int) $p['id'] . '/edit') ?>" class="campaign-name" data-tooltip="Edit campaign details">
                                                    <?= View::e($p['name']) ?>
                                                </a>
                                                <?php if ($isFlash): ?>
                                                    <span class="flash-pill">
                                                        <svg width="11" height="11" viewBox="0 0 24 24" fill="currentColor">
                                                            <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                                                        </svg>
                                                        <span>Flash Sale</span>
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="campaign-slug">
                                                <span>slug:</span> <code><?= View::e($p['slug']) ?></code>
                                            </div>
                                            <?php if (!empty($p['description'])): ?>
                                                <div class="campaign-desc">
                                                    <?= View::e($p['description']) ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>

                                <!-- Discount Rate -->
                                <td>
                                    <div class="discount-badge">
                                        <?= View::e($p['display_discount']) ?>
                                    </div>
                                    <div class="discount-type-sub">
                                        <?= ucfirst(View::e($p['discount_type'])) ?> discount
                                    </div>
                                </td>

                                <!-- Assigned Products -->
                                <td style="text-align: center;">
                                    <span class="product-count-pill">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                                            <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                                            <line x1="12" y1="22.08" x2="12" y2="12"></line>
                                        </svg>
                                        <span><?= (int) $p['products_count'] ?> items</span>
                                    </span>
                                </td>

                                <!-- Schedule Dates -->
                                <td>
                                    <div class="schedule-col">
                                        <div class="schedule-start">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#64748B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                            </svg>
                                            <span><?= date('M j, Y h:i A', strtotime($p['start_date'])) ?></span>
                                        </div>
                                        <div class="schedule-end">
                                            <span>to <?= date('M j, Y h:i A', strtotime($p['end_date'])) ?></span>
                                        </div>
                                    </div>
                                </td>

                                <!-- Status Badge -->
                                <td style="text-align: center;">
                                    <span class="status-pill <?= $badgeClass ?>">
                                        <span class="status-dot"></span>
                                        <span><?= $badgeLabel ?></span>
                                    </span>
                                </td>

                                <!-- Actions (1. Pause/Resume, 2. Edit, 3. Delete) -->
                                <td style="padding-right: 20px; text-align: right;">
                                    <div class="actions-group">
                                        <!-- 1. Pause / Resume (Toggle Status) -->
                                        <form action="<?= url('/admin/promotions/' . (int) $p['id'] . '/toggle-status') ?>" method="POST" style="margin: 0; display: inline-block;">
                                            <?= csrf_field() ?>
                                            <button 
                                                type="submit" 
                                                class="btn-act btn-act-toggle <?= $p['status'] === 'active' ? 'is-published' : 'is-draft' ?>" 
                                                data-tooltip="<?= $p['status'] === 'active' ? 'Pause Promotion' : 'Resume Promotion' ?>"
                                                aria-label="<?= $p['status'] === 'active' ? 'Pause Promotion' : 'Resume Promotion' ?>"
                                            >
                                                <?php if ($p['status'] === 'active'): ?>
                                                    <!-- Pause Icon -->
                                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor">
                                                        <rect x="6" y="4" width="4" height="16" rx="1.5"></rect>
                                                        <rect x="14" y="4" width="4" height="16" rx="1.5"></rect>
                                                    </svg>
                                                <?php else: ?>
                                                    <!-- Play / Resume Icon -->
                                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor">
                                                        <polygon points="6 4 19 12 6 20"></polygon>
                                                    </svg>
                                                <?php endif; ?>
                                            </button>
                                        </form>

                                        <!-- 2. Edit -->
                                        <a href="<?= url('/admin/promotions/' . (int) $p['id'] . '/edit') ?>" class="btn-act btn-act-edit" data-tooltip="Edit Promotion" aria-label="Edit Promotion">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                            </svg>
                                        </a>

                                        <form action="<?= url('/admin/promotions/' . (int) $p['id'] . '/delete') ?>" method="POST" style="margin: 0; display: inline-block;" data-confirm="Are you sure you want to permanently delete promotion '<?= View::e(addslashes($p['name'])) ?>'? This cannot be undone." data-confirm-title="Delete Promotion">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn-act btn-act-del" data-tooltip="Delete Promotion" aria-label="Delete Promotion">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <polyline points="3 6 5 6 21 6"></polyline>
                                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                    <line x1="10" y1="11" x2="10" y2="17"></line>
                                                    <line x1="14" y1="11" x2="14" y2="17"></line>
                                                </svg>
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
    </div>
</div>

<style>
/* Modern Nexora Admin Promotions Styles */
.promotions-page {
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
.btn-primary {
    background: #F97316;
    background: linear-gradient(135deg, #F97316 0%, #EA580C 100%);
    color: #FFFFFF;
    padding: 8px 16px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.15s ease;
    border: none;
    box-shadow: 0 4px 12px rgba(249, 115, 22, 0.28);
}
.btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(249, 115, 22, 0.38);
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

/* Premium Filter Dropdowns (Matching Products, Categories, Orders, Inventory & Coupons) */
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
.filter-select:has(option:checked:not([value=""]):not([value="all"]):not([value="newest"])) {
    border-color: #FDBA74 !important;
    background-color: #FFF7ED !important;
    color: #C2410C !important;
    font-weight: 700 !important;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%23EA580C' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E") !important;
    box-shadow: 0 1px 3px rgba(234, 88, 12, 0.12) !important;
}
.filter-select.filter-active:hover,
.filter-select:has(option:checked:not([value=""]):not([value="all"]):not([value="newest"])):hover {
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
.promo-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
    font-size: 13px;
}
.promo-table thead tr {
    background: #F8FAFC;
    border-bottom: 1px solid #E2E8F0;
}
.promo-table th {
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
.promo-table td {
    padding: 14px 16px;
    vertical-align: middle;
}

/* Campaign Col */
.campaign-col {
    display: flex;
    align-items: center;
    gap: 14px;
}
.campaign-icon-box {
    width: 38px;
    height: 38px;
    border-radius: 9px;
    background: #FFF7ED;
    color: #EA580C;
    border: 1px solid #FFEDD5;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.campaign-details {
    min-width: 0;
}
.campaign-title-row {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
.campaign-name {
    font-weight: 700;
    color: #0F172A;
    font-size: 13.5px;
    text-decoration: none;
    transition: color 0.15s;
}
.campaign-name:hover {
    color: #EA580C;
}
.flash-pill {
    background: #FFFBEB;
    color: #D97706;
    border: 1px solid #FDE68A;
    font-size: 10px;
    font-weight: 700;
    padding: 1px 7px;
    border-radius: 4px;
    text-transform: uppercase;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    letter-spacing: 0.02em;
}
.campaign-slug {
    font-size: 11px;
    color: #64748B;
    margin-top: 2px;
}
.campaign-slug code {
    background: #F1F5F9;
    padding: 1px 4px;
    border-radius: 4px;
    font-family: monospace;
    font-size: 11px;
    color: #475569;
}
.campaign-desc {
    font-size: 11.5px;
    color: #64748B;
    margin-top: 3px;
    max-width: 260px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Discount Badge */
.discount-badge {
    display: inline-flex;
    align-items: center;
    background: #FFF7ED;
    color: #EA580C;
    border: 1px solid #FFEDD5;
    padding: 3px 8px;
    border-radius: 6px;
    font-weight: 700;
    font-size: 12.5px;
}
.discount-type-sub {
    font-size: 11px;
    color: #64748B;
    margin-top: 3px;
}

/* Product Count Pill */
.product-count-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 12px;
    color: #334155;
    font-weight: 600;
}

/* Schedule */
.schedule-col {
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.schedule-start {
    font-size: 12px;
    color: #0F172A;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 6px;
}
.schedule-end {
    font-size: 11.5px;
    color: #64748B;
    padding-left: 18px;
}

/* Status Pill */
.status-wrap {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 4px;
}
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

.pill-scheduled {
    background: #FFF7ED;
    color: #EA580C;
    border: 1px solid #FFEDD5;
}
.pill-scheduled .status-dot { background: #EA580C; }

.pill-expired {
    background: #F1F5F9;
    color: #64748B;
    border: 1px solid #E2E8F0;
}
.pill-expired .status-dot { background: #94A3B8; }

.pill-inactive {
    background: #FEF2F2;
    color: #991B1B;
    border: 1px solid #FECACA;
}
.pill-inactive .status-dot { background: #DC2626; }

/* Actions Group */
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

/* Status Toggle Button (Unpublish to Draft / Pause-Resume Style) */
.btn-act-toggle.is-published {
    color: #059669;
    border-color: #D1FAE5;
    background: #F0FDF4;
}
.btn-act-toggle.is-published:hover {
    background: #FEF3C7;
    border-color: #FDE68A;
    color: #D97706;
}
.btn-act-toggle.is-draft {
    color: #64748B;
    background: #F8FAFC;
    border-color: #E2E8F0;
}
.btn-act-toggle.is-draft:hover {
    background: #FFF7ED;
    border-color: #FFEDD5;
    color: #EA580C;
}

/* Edit Button */
.btn-act-edit {
    color: #EA580C;
    border-color: #FFEDD5;
    background: #FFF7ED;
}
.btn-act-edit:hover {
    background: #EA580C;
    border-color: #EA580C;
    color: #FFFFFF;
}

/* Delete Button */
.btn-act-del {
    color: #EF4444;
    border-color: #FEE2E2;
    background: #FEF2F2;
}
.btn-act-del:hover {
    background: #EF4444;
    border-color: #EF4444;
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
.btn-create {
    background: #F97316;
    background: linear-gradient(135deg, #F97316 0%, #EA580C 100%);
    color: #FFFFFF;
    padding: 7px 14px;
    border-radius: 6px;
    font-size: 12.5px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.15s ease;
    box-shadow: 0 4px 12px rgba(249, 115, 22, 0.28);
}
.btn-create:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(249, 115, 22, 0.38);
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
    .promotions-page {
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

/* Standard Mobile & Tablet (<= 768px) - Full Isolation Matching Dashboard, Products, Orders, Inventory & Coupons */
@media (max-width: 768px) {
    .promotions-page {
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
    .header-actions .btn-primary {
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
    .promo-table {
        min-width: 820px !important;
    }
    .promo-table th {
        padding: 10px 10px;
        font-size: 10.5px;
    }
    .promo-table td {
        padding: 10px 10px;
        font-size: 12.5px;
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
    .promo-table {
        min-width: 800px !important;
    }
}

/* Ultra Small Devices (<= 340px) */
@media (max-width: 340px) {
    .page-header {
        gap: 10px;
    }
    .btn-primary {
        font-size: 12.5px;
    }
}
</style>

<script>
// Live AJAX Filtering and Search (Matching Products & Inventory Catalog Engine)
(function() {
    var form = document.getElementById('promotions-filter-form');
    var input = document.getElementById('promo-search-input');
    var statusSelect = document.getElementById('promo-status-select');
    var clearBtn = document.getElementById('search-clear-btn');
    var resetBtn = document.getElementById('btn-reset-filters');
    var liveIndicator = document.getElementById('search-live-indicator');
    var tableContainer = document.getElementById('promotions-table-container');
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
            var newTable = doc.getElementById('promotions-table-container') || doc.querySelector('.table-card');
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
            var isDefault = (sel.id === 'promo-status-select' && val === 'all') ||
                            (sel.id === 'promo-sort-select' && (val === 'newest' || val === '')) ||
                            (sel.id === 'promo-type-select' && val === '');
            if (val && !isDefault) {
                sel.classList.add('filter-active');
            } else {
                sel.classList.remove('filter-active');
            }
        });
    }

    // Dropdown filters (Status, Discount Type, Sort)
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

    // Intercept clicks inside table (pagination links & empty state reset button)
    if (tableContainer) {
        tableContainer.addEventListener('click', function(e) {
            var clearEmptyBtn = e.target.closest('#btn-clear-filters-empty');
            var pgLink = e.target.closest('a.pg-link, a.pg-num, .pagination a');
            if (clearEmptyBtn) {
                e.preventDefault();
                e.stopPropagation();
                form.reset();
                if (input) input.value = '';
                selects.forEach(function(s) { s.selectedIndex = 0; });
                syncFilterActiveClasses();
                updateClearButton();
                updateResetButtonVisibility();
                performLiveFilter(window.location.pathname);
            } else if (pgLink && pgLink.href) {
                e.preventDefault();
                e.stopPropagation();
                performLiveFilter(pgLink.href);
            }
        });
    }

    syncFilterActiveClasses();
})();
</script>
