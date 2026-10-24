<?php
/**
 * Admin Coupons & Discounts Listing View
 * Minimal, Clean & Premium Nexora Admin Interface.
 *
 * @var array $coupons
 * @var array $filters
 * @var string $pageTitle
 */
use App\Core\View;
use App\Core\Session;
?>

<div class="coupons-page">

    <!-- Header -->
    <div class="page-header">
        <div>
            <div class="title-row">
                <h1 class="page-title">Coupons & Discounts</h1>
                <span class="count-pill"><?= count($coupons) ?> total</span>
            </div>
            <p class="page-subtitle">Manage promotional voucher codes, percentage discounts, minimum cart requirements, and usage quotas.</p>
        </div>
        <a href="<?= url('/admin/coupons/create') ?>" class="btn-primary">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Create Coupon
        </a>
    </div>

    <!-- Flash Alerts -->
    <?php if ($flashSuccess = Session::getFlash('success')): ?>
        <div class="alert alert-success">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            <span><?= View::e($flashSuccess) ?></span>
        </div>
    <?php endif; ?>
    <?php if ($flashError = Session::getFlash('error')): ?>
        <div class="alert alert-danger">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <span><?= View::e($flashError) ?></span>
        </div>
    <?php endif; ?>

    <!-- Filter Bar -->
    <div class="filter-card">
        <form method="GET" action="<?= url('/admin/coupons') ?>" class="filter-form" id="coupons-filter-form" data-no-auto-submit="true">
            <div class="filter-search-box">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input
                    type="text"
                    name="search"
                    id="coupon-search-input"
                    value="<?= View::e($filters['search'] ?? '') ?>"
                    placeholder="Search coupon code (e.g. TECH10, FLAGSHIP500)..."
                    autocomplete="off"
                    data-no-auto-submit="true"
                >
                <button type="button" id="search-clear-btn" class="search-clear-btn" title="Clear search" style="<?= !empty($filters['search']) ? 'display:flex;' : 'display:none;' ?>">
                    &times;
                </button>
                <span id="search-live-indicator" class="search-live-indicator" style="display:none;"></span>
            </div>
            <select name="status" id="coupon-status-select" class="filter-select" data-no-auto-submit="true">
                <option value="">All Statuses</option>
                <option value="active"   <?= ($filters['status'] ?? '') === 'active'   ? 'selected' : '' ?>>Active</option>
                <option value="inactive" <?= ($filters['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                <option value="expired"  <?= ($filters['status'] ?? '') === 'expired'  ? 'selected' : '' ?>>Expired</option>
            </select>
            <?php $hasFilterActive = !empty($filters['search']) || !empty($filters['status']); ?>
            <a href="<?= url('/admin/coupons') ?>" class="btn-reset" id="btn-reset-filters" style="<?= $hasFilterActive ? '' : 'display:none;' ?>">Reset</a>
        </form>
    </div>

    <!-- Coupons Table -->
    <div class="table-card" id="coupons-table-container">
        <div class="table-wrap">
            <table class="coupons-table">
                <thead>
                    <tr>
                        <th style="padding-left: 20px;">Code</th>
                        <th>Discount</th>
                        <th>Min Order</th>
                        <th>Max Cap</th>
                        <th>Usage / Limit</th>
                        <th>Per Customer</th>
                        <th>Validity</th>
                        <th style="text-align: center;">Status</th>
                        <th style="text-align: right; padding-right: 20px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($coupons)): ?>
                        <tr>
                            <td colspan="9" class="empty-cell">
                                <div class="empty-box">
                                    <div class="empty-icon-wrap">
                                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                                    </div>
                                    <div class="empty-title">No Coupons Found</div>
                                    <div class="empty-subtitle">Create your first promo code or adjust your search filters.</div>
                                    <a href="<?= url('/admin/coupons/create') ?>" class="btn-primary" style="margin-top: 4px;">+ Create Coupon</a>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($coupons as $c): ?>
                            <?php
                            $isExpired   = !empty($c['is_expired']);
                            $notStarted  = !empty($c['not_started']);
                            $isExhausted = !empty($c['is_exhausted']);
                            $isActive    = $c['status'] === 'active' && !$isExpired && !$notStarted && !$isExhausted;
                            ?>
                            <tr class="table-row">
                                <!-- Code -->
                                <td style="padding-left: 20px;">
                                    <code class="coupon-code"><?= View::e($c['code']) ?></code>
                                </td>

                                <!-- Discount -->
                                <td>
                                    <span class="discount-value"><?= View::e($c['display_discount']) ?></span>
                                    <div class="discount-type"><?= ucfirst(View::e($c['discount_type'])) ?> discount</div>
                                </td>

                                <!-- Min Order -->
                                <td>
                                    <?php if ($c['min_order_amount'] > 0): ?>
                                        <span class="data-val">৳<?= number_format($c['min_order_amount'], 0) ?></span>
                                    <?php else: ?>
                                        <span class="data-muted">None</span>
                                    <?php endif; ?>
                                </td>

                                <!-- Max Cap -->
                                <td>
                                    <?php if (!empty($c['max_discount_amount'])): ?>
                                        <span class="data-val">৳<?= number_format($c['max_discount_amount'], 0) ?></span>
                                    <?php else: ?>
                                        <span class="data-muted">No Cap</span>
                                    <?php endif; ?>
                                </td>

                                <!-- Usage / Limit -->
                                <td>
                                    <div class="usage-col">
                                        <span class="usage-used"><?= (int) $c['used_count'] ?></span>
                                        <span class="usage-sep">/</span>
                                        <span class="usage-limit"><?= $c['usage_limit'] !== null ? $c['usage_limit'] : '∞' ?></span>
                                    </div>
                                    <?php if ($isExhausted): ?>
                                        <span class="micro-tag tag-exhausted">MAX REACHED</span>
                                    <?php endif; ?>
                                </td>

                                <!-- Per Customer -->
                                <td>
                                    <span class="data-val"><?= (int) $c['per_customer_limit'] ?> <?= (int) $c['per_customer_limit'] === 1 ? 'use' : 'uses' ?></span>
                                </td>

                                <!-- Validity -->
                                <td>
                                    <?php if (empty($c['start_date']) && empty($c['end_date'])): ?>
                                        <span class="validity-perpetual">Perpetual</span>
                                    <?php else: ?>
                                        <div class="validity-range">
                                            <?= !empty($c['start_date']) ? date('M j, Y', strtotime($c['start_date'])) : 'Any' ?>
                                            <span class="validity-to">→</span>
                                            <?= !empty($c['end_date']) ? date('M j, Y', strtotime($c['end_date'])) : 'Ongoing' ?>
                                        </div>
                                        <?php if ($isExpired): ?>
                                            <span class="micro-tag tag-expired">EXPIRED</span>
                                        <?php elseif ($notStarted): ?>
                                            <span class="micro-tag tag-scheduled">SCHEDULED</span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </td>

                                <!-- Status -->
                                <td style="text-align: center;">
                                    <?php if ($isExpired): ?>
                                        <span class="status-pill pill-expired">
                                            <span class="status-dot"></span>Expired
                                        </span>
                                    <?php elseif ($c['status'] === 'inactive'): ?>
                                        <span class="status-pill pill-inactive">
                                            <span class="status-dot"></span>Inactive
                                        </span>
                                    <?php elseif ($isExhausted): ?>
                                        <span class="status-pill pill-exhausted">
                                            <span class="status-dot"></span>Exhausted
                                        </span>
                                    <?php elseif ($notStarted): ?>
                                        <span class="status-pill pill-scheduled">
                                            <span class="status-dot"></span>Scheduled
                                        </span>
                                    <?php else: ?>
                                        <span class="status-pill pill-active">
                                            <span class="status-dot"></span>Active
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <!-- Actions -->
                                <td style="padding-right: 20px; text-align: right;">
                                    <div class="actions-group">
                                        <?php if (!$isExpired): ?>
                                            <!-- 1. Pause / Resume (Toggle Status) -->
                                            <form method="POST" action="<?= url('/admin/coupons/' . $c['id'] . '/toggle-status') ?>" style="margin: 0; display: inline-block;">
                                                <?= csrf_field() ?>
                                                <button 
                                                    type="submit" 
                                                    class="btn-act btn-act-toggle <?= $c['status'] === 'active' ? 'is-published' : 'is-draft' ?>" 
                                                    data-tooltip="<?= $c['status'] === 'active' ? 'Pause Coupon' : 'Resume Coupon' ?>"
                                                    aria-label="<?= $c['status'] === 'active' ? 'Pause Coupon' : 'Resume Coupon' ?>"
                                                >
                                                    <?php if ($c['status'] === 'active'): ?>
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
                                        <?php endif; ?>

                                        <!-- 2. Edit -->
                                        <a href="<?= url('/admin/coupons/' . $c['id'] . '/edit') ?>" class="btn-act btn-act-edit" data-tooltip="Edit Coupon" aria-label="Edit Coupon">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                            </svg>
                                        </a>

                                        <!-- 3. Delete -->
                                        <form method="POST" action="<?= url('/admin/coupons/' . $c['id'] . '/delete') ?>" style="margin: 0; display: inline-block;"
                                              data-confirm="Are you sure you want to permanently delete coupon '<?= View::e(addslashes($c['code'])) ?>'? This action cannot be undone."
                                              data-confirm-title="Delete Coupon">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn-act btn-act-del" data-tooltip="Delete Coupon" aria-label="Delete Coupon">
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
.coupons-page {
    max-width: 1400px;
    margin: 0 auto;
    padding: 4px 0 32px;
    font-family: inherit;
    color: #0F172A;
}

/* Header */
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 22px;
    flex-wrap: wrap;
    gap: 16px;
}
.title-row { display: flex; align-items: center; gap: 10px; margin-bottom: 3px; }
.page-title { font-size: 22px; font-weight: 800; color: #0F172A; letter-spacing: -0.02em; margin: 0; }
.count-pill {
    background: #FFF7ED; color: #EA580C;
    border: 1px solid #FFEDD5;
    font-size: 11.5px; font-weight: 700;
    padding: 2px 9px; border-radius: 9999px;
}
.page-subtitle { font-size: 13px; color: #64748B; margin: 0; }
.btn-primary {
    display: inline-flex; align-items: center; gap: 7px;
    background: #EA580C; background: linear-gradient(135deg, #F97316 0%, #EA580C 100%);
    color: #FFFFFF;
    padding: 8px 16px; border-radius: 8px;
    font-size: 13px; font-weight: 600; text-decoration: none;
    transition: all 0.15s ease;
    border: none; cursor: pointer;
    box-shadow: 0 2px 6px rgba(234, 88, 12, 0.25);
}
.btn-primary:hover {
    background: #C2410C;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(234, 88, 12, 0.35);
}

/* Alerts */
.alert { display: flex; align-items: center; gap: 10px; padding: 11px 16px; border-radius: 8px; font-size: 13px; margin-bottom: 18px; }
.alert-success { background: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; }
.alert-danger  { background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; }

/* Filter */
.filter-card { background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 10px; padding: 12px 16px; margin-bottom: 18px; }
.filter-form { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
.filter-search-box {
    flex: 2; min-width: 240px;
    position: relative; display: flex; align-items: center;
}
.filter-search-box svg { position: absolute; left: 10px; }
.filter-search-box input {
    width: 100%;
    padding: 7.5px 36px 7.5px 32px;
    border: 1px solid #E2E8F0; border-radius: 6px;
    font-size: 13px; color: #0F172A; background: #FFFFFF;
    outline: none; transition: border-color 0.15s;
}
.filter-search-box input:focus {
    border-color: #EA580C;
    box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.08);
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
    animation: liveSearchSpin 0.6s linear infinite;
    pointer-events: none;
}
@keyframes liveSearchSpin {
    to { transform: rotate(360deg); }
}
.filter-select {
    min-width: 140px;
    padding: 7.5px 10px;
    border: 1px solid #E2E8F0; border-radius: 6px;
    font-size: 13px; color: #0F172A; background: #FFFFFF;
    outline: none; cursor: pointer; transition: border-color 0.15s;
}
.filter-select:focus {
    border-color: #EA580C;
    box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.08);
}
.btn-reset {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 7.5px 14px;
    background: #F1F5F9;
    color: #0F172A;
    border: 1px solid #CBD5E1;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    transition: all 0.2s ease;
    white-space: nowrap;
    height: 36px;
    box-sizing: border-box;
}
.btn-reset:hover {
    background: #F97316;
    border-color: #F97316;
    color: #FFFFFF !important;
    box-shadow: 0 2px 8px rgba(249, 115, 22, 0.28);
    transform: translateY(-1px);
    text-decoration: none;
}

/* Table */
.table-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    overflow: hidden;
    transition: opacity 0.15s ease;
}
.table-wrap { overflow-x: auto; width: 100%; }
.coupons-table { width: 100%; border-collapse: collapse; font-size: 13px; text-align: left; }
.coupons-table thead { background: #F8FAFC; border-bottom: 1px solid #E2E8F0; }
.coupons-table th {
    padding: 12px 14px;
    font-size: 11px; font-weight: 700;
    color: #64748B; text-transform: uppercase; letter-spacing: 0.04em;
    white-space: nowrap;
}
.table-row { border-bottom: 1px solid #F1F5F9; transition: background 0.12s; }
.table-row:hover { background: #F8FAFC; }
.table-row:last-child { border-bottom: none; }
.coupons-table td { padding: 13px 14px; vertical-align: middle; }

/* Coupon code */
.coupon-code {
    font-family: monospace; font-size: 13px; font-weight: 700;
    background: #FFF7ED; color: #EA580C;
    border: 1px solid #FFEDD5;
    padding: 3px 8px; border-radius: 4px;
    letter-spacing: 0.04em;
}

/* Discount */
.discount-value { font-size: 14px; font-weight: 800; color: #059669; display: block; }
.discount-type  { font-size: 11px; color: #64748B; text-transform: capitalize; margin-top: 1px; }

/* Generic data value */
.data-val  { font-size: 13px; color: #0F172A; font-weight: 500; }
.data-muted { font-size: 13px; color: #94A3B8; }

/* Usage */
.usage-col { display: flex; align-items: center; gap: 4px; }
.usage-used  { font-weight: 700; color: #0F172A; font-size: 13px; }
.usage-sep   { color: #CBD5E1; font-size: 12px; }
.usage-limit { color: #64748B; font-size: 12px; }

/* Micro tags */
.micro-tag {
    display: inline-block;
    font-size: 9px; font-weight: 800;
    padding: 1px 6px; border-radius: 3px;
    text-transform: uppercase;
    letter-spacing: 0.05em; margin-top: 3px;
}
.tag-exhausted { background: #FEF3C7; color: #D97706; border: 1px solid #FDE68A; }
.tag-expired   { background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; }
.tag-scheduled { background: #FFF7ED; color: #EA580C; border: 1px solid #FFEDD5; }

/* Validity */
.validity-perpetual { font-size: 12px; font-weight: 600; color: #059669; }
.validity-range { font-size: 12px; color: #334155; display: flex; align-items: center; gap: 4px; flex-wrap: wrap; }
.validity-to { color: #94A3B8; font-size: 11px; }

/* Status pills */
.status-pill {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: 11px; font-weight: 700;
    padding: 3px 9px; border-radius: 9999px;
    white-space: nowrap;
}
.status-dot { width: 6px; height: 6px; border-radius: 50%; }
.pill-active    { background: #ECFDF5; color: #059669; border: 1px solid #A7F3D0; }
.pill-active    .status-dot { background: #059669; }
.pill-inactive  { background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; }
.pill-inactive  .status-dot { background: #DC2626; }
.pill-expired   { background: #F1F5F9; color: #64748B; border: 1px solid #E2E8F0; }
.pill-expired   .status-dot { background: #94A3B8; }
.pill-exhausted { background: #FFFBEB; color: #D97706; border: 1px solid #FDE68A; }
.pill-exhausted .status-dot { background: #D97706; }
.pill-scheduled { background: #FFF7ED; color: #EA580C; border: 1px solid #FFEDD5; }
.pill-scheduled .status-dot { background: #EA580C; }

/* Actions */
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

/* Empty state */
.empty-cell { padding: 52px 20px; text-align: center; }
.empty-box { display: flex; flex-direction: column; align-items: center; max-width: 320px; margin: 0 auto; }
.empty-icon-wrap {
    width: 54px; height: 54px; border-radius: 12px;
    background: #F1F5F9;
    display: flex; align-items: center; justify-content: center;
    margin-bottom: 12px;
}
.empty-title   { font-size: 15px; font-weight: 700; color: #0F172A; margin-bottom: 4px; }
.empty-subtitle { font-size: 12.5px; color: #64748B; line-height: 1.4; margin-bottom: 14px; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterForm = document.getElementById('coupons-filter-form');
    const searchInput = document.getElementById('coupon-search-input');
    const clearBtn = document.getElementById('search-clear-btn');
    const liveIndicator = document.getElementById('search-live-indicator');
    const tableContainer = document.getElementById('coupons-table-container');
    const countPill = document.querySelector('.count-pill');
    const resetBtn = document.getElementById('btn-reset-filters');
    const statusSelect = document.getElementById('coupon-status-select');

    let searchTimer = null;
    let abortCtrl = null;

    function updateClearButton() {
        if (clearBtn && searchInput) {
            clearBtn.style.display = searchInput.value.trim().length > 0 ? 'flex' : 'none';
        }
    }

    function performLiveFilter(targetUrl) {
        if (!filterForm || !tableContainer) return;

        if (!targetUrl) {
            const formData = new FormData(filterForm);
            const params = new URLSearchParams();
            for (const [key, val] of formData.entries()) {
                const sVal = String(val).trim();
                if (sVal !== '') {
                    params.append(key, sVal);
                }
            }
            const baseUrl = filterForm.getAttribute('action') || window.location.pathname;
            targetUrl = baseUrl + (params.toString() ? '?' + params.toString() : '');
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
        .then(res => {
            if (!res.ok) throw new Error('Network error: ' + res.status);
            return res.text();
        })
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');

            // 1. Update Table Container
            const newTable = doc.getElementById('coupons-table-container');
            if (newTable && tableContainer) {
                tableContainer.innerHTML = newTable.innerHTML;
            }

            // 2. Update Count Pill
            const newCount = doc.querySelector('.count-pill');
            if (newCount && countPill) {
                countPill.innerHTML = newCount.innerHTML;
            }

            // 3. Update Reset Button visibility
            updateResetButtonVisibility();

            // 4. Update browser URL history seamlessly without reload
            window.history.replaceState({}, '', targetUrl);
        })
        .catch(err => {
            if (err.name !== 'AbortError') {
                console.error('Coupons filter error:', err);
            }
        })
        .finally(() => {
            if (liveIndicator) liveIndicator.style.display = 'none';
            if (tableContainer) tableContainer.style.opacity = '1';
        });
    }

    function updateResetButtonVisibility() {
        if (!resetBtn || !filterForm) return;
        let hasFilters = false;
        const checkData = new FormData(filterForm);
        for (const [k, v] of checkData.entries()) {
            const sv = String(v).trim();
            if (sv !== '') {
                hasFilters = true;
                break;
            }
        }
        resetBtn.style.display = hasFilters ? 'inline-block' : 'none';
    }

    // Input listener: typing live filters instantly while maintaining full focus
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            updateClearButton();
            updateResetButtonVisibility();
            if (searchTimer) clearTimeout(searchTimer);
            searchTimer = setTimeout(() => {
                performLiveFilter();
            }, 250);
        });

        searchInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                e.stopPropagation();
                if (searchTimer) clearTimeout(searchTimer);
                performLiveFilter();
            }
        });
    }

    if (clearBtn) {
        clearBtn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            if (searchInput) {
                searchInput.value = '';
                searchInput.focus();
            }
            updateClearButton();
            updateResetButtonVisibility();
            if (searchTimer) clearTimeout(searchTimer);
            performLiveFilter();
        });
    }

    // Dropdown filters -> Auto filter on option change
    filterForm?.querySelectorAll('select').forEach(sel => {
        sel.addEventListener('change', function (e) {
            if (e) {
                e.preventDefault();
                e.stopPropagation();
            }
            updateResetButtonVisibility();
            performLiveFilter();
        });
    });

    // Reset button click interceptor
    if (resetBtn) {
        resetBtn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            filterForm.reset();
            if (searchInput) searchInput.value = '';
            filterForm.querySelectorAll('select').forEach(s => s.selectedIndex = 0);
            updateClearButton();
            updateResetButtonVisibility();
            performLiveFilter(this.getAttribute('href') || window.location.pathname);
        });
    }

    // Form submit prevention (triggers live filter instead)
    filterForm?.addEventListener('submit', function (e) {
        e.preventDefault();
        e.stopPropagation();
        if (searchTimer) clearTimeout(searchTimer);
        performLiveFilter();
    });

    // Intercept clicks inside table (pagination links)
    if (tableContainer) {
        tableContainer.addEventListener('click', function (e) {
            const link = e.target.closest('a.pg-link, a.pg-num, .pagination a');
            if (link && link.href) {
                e.preventDefault();
                e.stopPropagation();
                performLiveFilter(link.href);
            }
        });
    }

    updateClearButton();
});
</script>
