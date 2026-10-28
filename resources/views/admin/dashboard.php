<?php
/**
 * Admin Console Dashboard View - Modern Professional White Theme
 * Phase 14 — Step 42 (PRD Sections 05, 74, 75, 77, 78, 79, 80, 81 & Worklog Step 42)
 */

$hour = (int) date('H');
if ($hour < 12) {
    $timeGreeting = 'Good morning';
} elseif ($hour < 18) {
    $timeGreeting = 'Good afternoon';
} else {
    $timeGreeting = 'Good evening';
}
$adminDisplayName = $admin->name ?? \App\Core\Session::get('admin_name', 'Administrator');

$activeProducts = (int) ($stats['active_products'] ?? 0);
$maxProducts = (int) ($stats['max_products'] ?? 50);
$usagePercent = (int) ($stats['products_usage_percent'] ?? round(($activeProducts / $maxProducts) * 100));
$isNearLimit = !empty($stats['is_near_limit']);
$isLimitReached = !empty($stats['is_limit_reached']);
?>

<style>
/* ==========================================================================
   PRODUCTION RESPONSIVE ADMIN DASHBOARD STYLES
   ========================================================================== */
.admin-dashboard-container {
    max-width: 1440px;
    margin: 0 auto;
    display: flex;
    flex-direction: column;
    gap: 24px;
    width: 100%;
    min-width: 0;
    box-sizing: border-box;
}

/* 1. Header Card */
.admin-dash-header-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 16px;
    padding: 24px 28px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    min-width: 0;
    box-sizing: border-box;
}
.admin-dash-header-left {
    min-width: 0;
    flex: 1 1 auto;
}
.admin-dash-header-actions {
    display: flex;
    gap: 12px;
    align-items: center;
    flex-wrap: wrap;
    flex-shrink: 0;
}

/* 2. Limit Banner */
.admin-dash-limit-banner {
    background: #FFFFFF;
    border-radius: 16px;
    padding: 18px 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
    position: relative;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    min-width: 0;
    box-sizing: border-box;
}
.admin-dash-limit-info {
    display: flex;
    flex-direction: column;
    gap: 4px;
    min-width: 0;
    flex: 1 1 auto;
}
.admin-dash-limit-progress-wrap {
    width: 320px;
    max-width: 100%;
    flex-shrink: 0;
}

/* 3. Live Sync Header */
.admin-dash-sync-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 4px;
    min-width: 0;
    box-sizing: border-box;
}

/* 4. 5 KPI Cards Grid */
.admin-dash-kpi-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
    gap: 18px;
    width: 100%;
    min-width: 0;
    box-sizing: border-box;
}
.kpi-premium-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 16px;
    padding: 22px 24px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    position: relative;
    min-width: 0;
    box-sizing: border-box;
}
.kpi-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 14px;
}
.kpi-card-value {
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

/* 5. Split Grids (Chart + Summary, Top Products + Stock, Orders + Logs) */
.admin-dash-split-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 20px;
    align-items: stretch;
    width: 100%;
    min-width: 0;
    box-sizing: border-box;
}
.admin-dash-split-grid.align-start {
    align-items: start;
}
.admin-dash-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    display: flex;
    flex-direction: column;
    min-width: 0;
    box-sizing: border-box;
    width: 100%;
}

/* Revenue Chart Header & Period Tabs */
.revenue-chart-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    flex-wrap: wrap;
    gap: 14px;
}
.revenue-chart-header-left {
    min-width: 0;
}
.chart-period-tabs {
    display: inline-flex;
    background: #F1F5F9;
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    padding: 3px;
    gap: 3px;
    max-width: 100%;
    box-sizing: border-box;
}
.period-tab-btn {
    white-space: nowrap;
    border: none;
    font-family: inherit;
    color: #64748B;
    background: transparent;
    cursor: pointer;
    border-radius: 8px;
    padding: 6px 14px;
    min-height: 42px;
    display: inline-flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 1px;
    transition: all 0.15s ease;
    -webkit-tap-highlight-color: transparent;
}
.period-tab-btn .period-num {
    font-size: 14px;
    font-weight: 800;
    line-height: 1.1;
    letter-spacing: -0.02em;
    color: inherit;
}
.period-tab-btn .period-unit {
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    line-height: 1.1;
    opacity: 0.9;
    color: inherit;
}
.period-tab-btn:hover:not(.active-tab) {
    background: #E2E8F0;
    color: #1E293B;
}
.period-tab-btn.active-tab {
    background: linear-gradient(135deg, #F97316 0%, #EA580C 100%);
    color: #FFFFFF !important;
    box-shadow: 0 2px 6px rgba(249, 115, 22, 0.3);
}
.period-tab-btn.active-tab .period-num,
.period-tab-btn.active-tab .period-unit {
    color: #FFFFFF !important;
}

/* Table Responsive Container */
.admin-table-responsive {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    border-radius: 10px;
    margin-top: 6px;
    box-sizing: border-box;
    scrollbar-width: thin;
}
.admin-table-clean {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    text-align: left;
    font-size: 13px;
    min-width: 580px;
}

/* ==========================================================================
   TABLET & MOBILE STOREFRONT TOPBAR HIDE (<= 1366px)
   ========================================================================== */
@media (max-width: 1366px) {
    .btn-storefront,
    #admin-topbar-storefront-btn {
        display: none !important;
    }
}

/* ==========================================================================
   TABLET RESPONSIVENESS (<= 1024px)
   ========================================================================== */
@media (max-width: 1024px) {
    .admin-dashboard-container {
        gap: 20px;
    }
    .admin-dash-header-card {
        padding: 20px 22px;
    }
    .admin-dash-kpi-grid {
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 16px;
    }
    /* Collapse split grid to single-column to give full width to widgets and tables */
    .admin-dash-split-grid {
        grid-template-columns: 1fr !important;
        gap: 20px;
    }
    .admin-dash-card {
        padding: 22px;
    }
    .revenue-chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
    }
    .chart-period-tabs {
        display: inline-flex;
        padding: 4px;
        gap: 4px;
        border-radius: 10px;
    }
    .period-tab-btn {
        min-height: 44px;
        padding: 6px 14px;
    }
    .period-tab-btn .period-num {
        font-size: 14px;
    }
    .period-tab-btn .period-unit {
        font-size: 9.5px;
    }
}

/* ==========================================================================
   PHABLET & MOBILE RESPONSIVENESS (<= 768px)
   ========================================================================== */
@media (max-width: 768px) {
    .admin-dashboard-container {
        gap: 16px;
    }
    .admin-dash-header-card {
        padding: 18px 18px;
        flex-direction: column;
        align-items: stretch;
        justify-content: flex-start;
        gap: 14px;
    }
    .admin-dash-header-left {
        flex: 0 0 auto !important;
        width: 100%;
    }
    .admin-dash-header-left h1 {
        font-size: clamp(19px, 5vw, 22px) !important;
    }
    .admin-dash-header-actions {
        width: 100%;
        display: flex;
        gap: 10px;
        margin-top: 2px;
    }
    .admin-dash-header-actions a {
        flex: 1 1 auto;
        justify-content: center;
        min-height: 42px;
        text-align: center;
        padding: 10px 14px !important;
    }

    .admin-dash-limit-banner {
        padding: 18px 18px;
        flex-direction: column;
        align-items: stretch;
        justify-content: flex-start;
        gap: 12px;
    }
    .admin-dash-limit-info {
        flex: 0 0 auto !important;
        width: 100%;
    }
    .admin-dash-limit-progress-wrap {
        width: 100%;
        flex: 0 0 auto !important;
        margin-top: 2px;
    }

    .admin-dash-sync-bar {
        gap: 10px;
    }
    .admin-dash-sync-left h2 {
        font-size: 14.5px !important;
    }

    /* 2 Columns on mobile for compact professional dashboard layout */
    .admin-dash-kpi-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }
    .admin-dash-kpi-grid > .kpi-premium-card:last-child {
        grid-column: span 2;
    }
    .kpi-premium-card {
        padding: 16px 16px;
        border-radius: 14px;
    }
    .kpi-card-header {
        margin-bottom: 10px !important;
    }
    .kpi-card-value {
        font-size: 23px !important;
        margin-bottom: 4px !important;
    }
    .kpi-card-icon {
        width: 38px !important;
        height: 38px !important;
        border-radius: 10px !important;
        font-size: 17px !important;
    }
    .kpi-card-footer {
        margin-top: 10px !important;
        padding-top: 10px !important;
        font-size: 11px !important;
    }

    .admin-dash-card {
        padding: 18px 16px;
        border-radius: 14px;
    }
    .revenue-chart-header {
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 14px !important;
        margin-bottom: 16px !important;
    }
    .revenue-chart-header-left {
        width: 100% !important;
    }
    .chart-period-tabs {
        display: grid !important;
        grid-template-columns: repeat(4, 1fr) !important;
        width: 100% !important;
        max-width: 100% !important;
        gap: 4px !important;
        padding: 4px !important;
        box-sizing: border-box !important;
        background: #F1F5F9 !important;
        border: 1px solid #E2E8F0 !important;
        border-radius: 10px !important;
        overflow: visible !important;
    }
    .period-tab-btn {
        width: 100% !important;
        min-width: 0 !important;
        padding: 6px 2px !important;
        min-height: 44px !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        text-align: center !important;
        box-sizing: border-box !important;
        gap: 1px !important;
    }
    .period-tab-btn .period-num {
        font-size: 14px !important;
        font-weight: 800 !important;
        line-height: 1.1 !important;
    }
    .period-tab-btn .period-unit {
        font-size: 9.5px !important;
        font-weight: 700 !important;
        letter-spacing: 0.03em !important;
        line-height: 1.1 !important;
        text-transform: uppercase !important;
    }
    #chart-viewport {
        min-height: 260px !important;
    }
}

/* ==========================================================================
   COMPACT MOBILE (<= 480px)
   ========================================================================== */
@media (max-width: 480px) {
    .admin-dash-header-card {
        padding: 16px 16px;
        gap: 12px;
    }
    .admin-dash-header-left h1 {
        font-size: 18px !important;
    }
    .admin-dash-header-actions {
        flex-direction: column;
        gap: 8px;
        margin-top: 2px;
    }
    .admin-dash-header-actions a {
        width: 100%;
    }
    .admin-dash-limit-banner {
        padding: 16px 16px;
        gap: 12px;
    }
    .admin-dash-kpi-grid {
        grid-template-columns: 1fr;
        gap: 10px;
    }
    .admin-dash-kpi-grid > .kpi-premium-card:last-child {
        grid-column: span 1;
    }
    .admin-dash-card {
        padding: 16px 14px;
        border-radius: 12px;
    }
    .chart-period-tabs {
        gap: 3px !important;
        padding: 3px !important;
    }
    .period-tab-btn {
        padding: 6px 1px !important;
        min-height: 42px !important;
    }
    .period-tab-btn .period-num {
        font-size: 13px !important;
    }
    .period-tab-btn .period-unit {
        font-size: 9px !important;
        letter-spacing: 0.02em !important;
    }
    .admin-table-clean {
        min-width: 520px;
    }
}

@media (max-width: 360px) {
    .period-tab-btn {
        min-height: 40px !important;
        padding: 5px 1px !important;
    }
    .period-tab-btn .period-num {
        font-size: 12px !important;
    }
    .period-tab-btn .period-unit {
        font-size: 8.5px !important;
    }
}
</style>

<div class="admin-dashboard-container">

    <!-- Top Greeting & Action Header -->
    <div class="admin-dash-header-card">
        <div class="admin-dash-header-left">
            <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 8px; margin-bottom: 4px;">
                <span style="white-space: nowrap; flex-shrink: 0; display: inline-flex; align-items: center; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #EA580C; background: #FFF7ED; padding: 3px 8px; border-radius: 6px; border: 1px solid #FFEDD5; line-height: 1.2;">
                    Console Overview
                </span>
                <span style="font-size: 12px; color: #94A3B8;">•</span>
                <span style="font-size: 12.5px; color: #64748B; font-weight: 500; white-space: nowrap;">
                    <?= date('l, d F Y') ?>
                </span>
            </div>
            <h1 style="font-size: 24px; font-weight: 800; color: #0F172A; letter-spacing: -0.02em; margin-bottom: 4px;">
                <?= \App\Core\View::e($greeting ?? $timeGreeting) ?>, <?= \App\Core\View::e($adminDisplayName) ?> 👋
            </h1>
            <p style="font-size: 13.5px; color: #64748B; margin: 0;">
                Here's what's happening with your store today. Everything is running smoothly.
            </p>
        </div>
        <div class="admin-dash-header-actions">
            <a href="/" target="_blank" rel="noopener" style="background: #FFFFFF; border: 1px solid #CBD5E1; color: #334155; padding: 9px 16px; border-radius: 10px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; transition: all 0.15s ease; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);" onmouseover="this.style.background='#F8FAFC'; this.style.borderColor='#94A3B8';" onmouseout="this.style.background='#FFFFFF'; this.style.borderColor='#CBD5E1';">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                View Storefront
            </a>
            <a href="/admin/products/create" class="admin-btn-primary" style="background: #F97316; background: linear-gradient(135deg, #F97316 0%, #EA580C 100%); color: #FFFFFF !important; padding: 9px 18px; border-radius: 10px; font-size: 13px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(249, 115, 22, 0.3); transition: all 0.15s ease;" onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 6px 16px rgba(249, 115, 22, 0.4)';" onmouseout="this.style.transform='none'; this.style.boxShadow='0 4px 12px rgba(249, 115, 22, 0.3)';">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: #FFFFFF !important;"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                <span style="color: #FFFFFF !important; font-weight: 700;">Add Product</span>
            </a>
        </div>
    </div>

    <!-- Commercial Product Limit Tracker Banner -->
    <div class="admin-dash-limit-banner" style="border: 1px solid <?= $isLimitReached ? '#FCA5A5' : ($isNearLimit ? '#FDE68A' : '#E2E8F0') ?>;">
        <div class="admin-dash-limit-info">
            <div style="display: flex; align-items: center; gap: 8px;">
                <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: <?= $isLimitReached ? '#B91C1C' : ($isNearLimit ? '#B45309' : '#EA580C') ?>; background: <?= $isLimitReached ? '#FEF2F2' : ($isNearLimit ? '#FFFBEB' : '#FFF7ED') ?>; border: 1px solid <?= $isLimitReached ? '#FECACA' : ($isNearLimit ? '#FDE68A' : '#FFEDD5') ?>; padding: 2px 8px; border-radius: 6px;">
                    Commercial Catalog Limit
                </span>
            </div>
            <div style="font-size: 14.5px; color: #0F172A; font-weight: 700; margin-top: 2px;">
                Products: <span id="kpi-banner-active-products" style="color: <?= $isLimitReached ? '#EF4444' : '#EA580C' ?>;"><?= $activeProducts ?></span> / <?= $maxProducts ?> slots used
                <?php if ($isLimitReached): ?>
                    <span style="font-size: 12px; color: #EF4444; font-weight: 600; margin-left: 8px; background: #FEF2F2; padding: 2px 6px; border-radius: 4px;">• Limit Reached</span>
                <?php elseif ($isNearLimit): ?>
                    <span style="font-size: 12px; color: #F59E0B; font-weight: 600; margin-left: 8px; background: #FFFBEB; padding: 2px 6px; border-radius: 4px;">• Approaching Limit</span>
                <?php endif; ?>
            </div>
            <?php if ($isLimitReached): ?>
                <div style="font-size: 12px; color: #DC2626; margin-top: 2px;">
                    Your current plan supports up to 50 active products. Upgrade your plan to add more products.
                </div>
            <?php endif; ?>
        </div>

        <div class="admin-dash-limit-progress-wrap">
            <div style="display: flex; justify-content: space-between; font-size: 12px; color: #64748B; margin-bottom: 8px; font-weight: 500;">
                <span>Slots Allocated</span>
                <span><strong id="kpi-banner-usage-text" style="color: #0F172A; font-weight: 700;"><?= $usagePercent ?>%</strong> (<span id="kpi-banner-remaining"><?= max(0, $maxProducts - $activeProducts) ?></span> remaining)</span>
            </div>
            <div style="background: #F1F5F9; height: 10px; border-radius: 9999px; overflow: hidden; border: 1px solid #E2E8F0;">
                <div id="kpi-banner-progress-bar" style="width: <?= $usagePercent ?>%; height: 100%; background: <?= $isLimitReached ? '#EF4444' : ($isNearLimit ? '#F59E0B' : 'linear-gradient(90deg, #F97316, #EA580C)') ?>; border-radius: 9999px; transition: width 0.4s ease;"></div>
            </div>
        </div>
    </div>

    <!-- Real-Time Data Sync Header & Controls -->
    <div class="admin-dash-sync-bar">
        <div class="admin-dash-sync-left" style="display: flex; align-items: center; gap: 10px;">
            <h2 style="font-size: 15.5px; font-weight: 800; color: #0F172A; letter-spacing: -0.01em; margin: 0;">
                Live Store Performance
            </h2>
            <span style="display: inline-flex; align-items: center; gap: 6px; background: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; padding: 3px 10px; border-radius: 9999px; font-size: 11px; font-weight: 700; letter-spacing: 0.02em;">
                <span style="width: 7px; height: 7px; border-radius: 50%; background: #10B981; box-shadow: 0 0 6px #10B981; display: inline-block;"></span>
                Live DB Sync
            </span>
        </div>
        <div class="admin-dash-sync-right" style="display: flex; align-items: center; gap: 12px;">
            <span id="kpi-last-synced-time" style="font-size: 12px; color: #64748B; font-weight: 500;">
                Synced just now
            </span>
            <button type="button" id="btn-refresh-kpis" style="background: #FFFFFF; border: 1px solid #CBD5E1; color: #334155; padding: 6px 14px; border-radius: 8px; font-size: 12px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.15s ease; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);" onmouseover="this.style.background='#F8FAFC'; this.style.borderColor='#94A3B8';" onmouseout="this.style.background='#FFFFFF'; this.style.borderColor='#CBD5E1';" data-tooltip="Fetch fresh metrics from database">
                <svg id="refresh-kpi-icon" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="transition: transform 0.4s ease;"><path d="M21.5 2v6h-6M2.5 22v-6h6M2 11.5a10 10 0 0 1 18.8-4.3M22 12.5a10 10 0 0 1-18.8 4.2"/></svg>
                <span>Sync Now</span>
            </button>
        </div>
    </div>

    <!-- 5 Core KPI Summary Cards -->
    <div class="admin-dash-kpi-grid">
        
        <!-- Card 1: Gross Revenue -->
        <div class="kpi-premium-card" style="background: #FFFFFF; border: 1px solid #E2E8F0; border-top: 3.5px solid #10B981; border-radius: 16px; padding: 22px 24px; display: flex; flex-direction: column; justify-content: space-between; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04); transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1); position: relative;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 28px -5px rgba(16, 185, 129, 0.12)'; this.style.borderColor='#A7F3D0'; this.style.borderTopColor='#10B981';" onmouseout="this.style.transform='none'; this.style.boxShadow='0 1px 3px rgba(15, 23, 42, 0.04)'; this.style.borderColor='#E2E8F0'; this.style.borderTopColor='#10B981';">
            <div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
                    <span style="font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: #64748B;">Gross Revenue</span>
                    <div style="width: 44px; height: 44px; border-radius: 12px; background: #ECFDF5; color: #059669; border: 1px solid #A7F3D0; display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: 800; box-shadow: 0 2px 6px rgba(16, 185, 129, 0.12);">৳</div>
                </div>
                <div style="font-size: 27px; font-weight: 800; color: #0F172A; letter-spacing: -0.03em; margin-bottom: 6px; line-height: 1.2;">
                    ৳ <span id="kpi-total-revenue"><?= number_format((float) ($stats['total_revenue'] ?? 0), 2) ?></span>
                </div>
            </div>
            <div style="font-size: 12px; color: #64748B; display: flex; justify-content: space-between; align-items: center; margin-top: 14px; border-top: 1px solid #F1F5F9; padding-top: 12px;">
                <span>This month:</span>
                <span style="color: #059669; font-weight: 700; background: #ECFDF5; border: 1px solid #A7F3D0; padding: 2px 7px; border-radius: 5px;">৳ <span id="kpi-this-month-revenue"><?= number_format((float) ($stats['this_month_revenue'] ?? 0), 0) ?></span></span>
            </div>
        </div>

        <!-- Card 2: Total Orders -->
        <div class="kpi-premium-card" style="background: #FFFFFF; border: 1px solid #E2E8F0; border-top: 3.5px solid #2563EB; border-radius: 16px; padding: 22px 24px; display: flex; flex-direction: column; justify-content: space-between; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04); transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1); position: relative;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 28px -5px rgba(37, 99, 235, 0.12)'; this.style.borderColor='#BFDBFE'; this.style.borderTopColor='#2563EB';" onmouseout="this.style.transform='none'; this.style.boxShadow='0 1px 3px rgba(15, 23, 42, 0.04)'; this.style.borderColor='#E2E8F0'; this.style.borderTopColor='#2563EB';">
            <div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
                    <span style="font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: #64748B;">Total Orders</span>
                    <div style="width: 44px; height: 44px; border-radius: 12px; background: #EFF6FF; color: #2563EB; border: 1px solid #BFDBFE; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 6px rgba(37, 99, 235, 0.12);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                    </div>
                </div>
                <div style="font-size: 27px; font-weight: 800; color: #0F172A; letter-spacing: -0.03em; margin-bottom: 6px; line-height: 1.2;">
                    <span id="kpi-total-orders"><?= number_format((int) ($stats['total_orders'] ?? 0)) ?></span>
                </div>
            </div>
            <div style="font-size: 12px; color: #64748B; display: flex; justify-content: space-between; align-items: center; margin-top: 14px; border-top: 1px solid #F1F5F9; padding-top: 12px;">
                <span>Pending action:</span>
                <span style="color: #B45309; font-weight: 700; background: #FEF3C7; border: 1px solid #FDE68A; padding: 2px 7px; border-radius: 5px;"><span id="kpi-pending-orders"><?= (int) ($stats['pending_orders'] ?? 0) ?></span> pending</span>
            </div>
        </div>

        <!-- Card 3: Active Customers -->
        <div class="kpi-premium-card" style="background: #FFFFFF; border: 1px solid #E2E8F0; border-top: 3.5px solid #7C3AED; border-radius: 16px; padding: 22px 24px; display: flex; flex-direction: column; justify-content: space-between; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04); transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1); position: relative;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 28px -5px rgba(124, 58, 237, 0.12)'; this.style.borderColor='#DDD6FE'; this.style.borderTopColor='#7C3AED';" onmouseout="this.style.transform='none'; this.style.boxShadow='0 1px 3px rgba(15, 23, 42, 0.04)'; this.style.borderColor='#E2E8F0'; this.style.borderTopColor='#7C3AED';">
            <div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
                    <span style="font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: #64748B;">Customers</span>
                    <div style="width: 44px; height: 44px; border-radius: 12px; background: #F5F3FF; color: #7C3AED; border: 1px solid #DDD6FE; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 6px rgba(124, 58, 237, 0.12);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                    </div>
                </div>
                <div style="font-size: 27px; font-weight: 800; color: #0F172A; letter-spacing: -0.03em; margin-bottom: 6px; line-height: 1.2;">
                    <span id="kpi-total-customers"><?= number_format((int) ($stats['total_customers'] ?? 0)) ?></span>
                </div>
            </div>
            <div style="font-size: 12px; color: #64748B; display: flex; justify-content: space-between; align-items: center; margin-top: 14px; border-top: 1px solid #F1F5F9; padding-top: 12px;">
                <span>New this month:</span>
                <span style="color: #059669; font-weight: 700; background: #ECFDF5; border: 1px solid #A7F3D0; padding: 2px 7px; border-radius: 5px;">+<span id="kpi-new-customers"><?= (int) ($stats['new_customers_this_month'] ?? 0) ?></span> joined</span>
            </div>
        </div>

        <!-- Card 4: Published Products -->
        <div class="kpi-premium-card" style="background: #FFFFFF; border: 1px solid #E2E8F0; border-top: 3.5px solid #EA580C; border-radius: 16px; padding: 22px 24px; display: flex; flex-direction: column; justify-content: space-between; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04); transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1); position: relative;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 28px -5px rgba(234, 88, 12, 0.12)'; this.style.borderColor='#FFEDD5'; this.style.borderTopColor='#EA580C';" onmouseout="this.style.transform='none'; this.style.boxShadow='0 1px 3px rgba(15, 23, 42, 0.04)'; this.style.borderColor='#E2E8F0'; this.style.borderTopColor='#EA580C';">
            <div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
                    <span style="font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: #64748B;">Products</span>
                    <div style="width: 44px; height: 44px; border-radius: 12px; background: #FFF7ED; color: #EA580C; border: 1px solid #FFEDD5; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 6px rgba(234, 88, 12, 0.12);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
                    </div>
                </div>
                <div style="font-size: 27px; font-weight: 800; color: #0F172A; letter-spacing: -0.03em; margin-bottom: 6px; line-height: 1.2;">
                    <span id="kpi-active-products"><?= $activeProducts ?></span> <span style="font-size: 15px; font-weight: 600; color: #94A3B8;">/ <span id="kpi-max-products"><?= $maxProducts ?></span></span>
                </div>
            </div>
            <div style="font-size: 12px; color: #64748B; display: flex; justify-content: space-between; align-items: center; margin-top: 14px; border-top: 1px solid #F1F5F9; padding-top: 12px;">
                <span>Plan status:</span>
                <span style="color: #EA580C; font-weight: 700; background: #FFF7ED; border: 1px solid #FFEDD5; padding: 2px 7px; border-radius: 5px;"><span id="kpi-usage-percent"><?= $usagePercent ?></span>% utilized</span>
            </div>
        </div>

        <!-- Card 5: Low Stock Alerts -->
        <div class="kpi-premium-card" style="background: #FFFFFF; border: 1px solid <?= ($stats['low_stock_count'] ?? 0) > 0 ? '#FECACA' : '#E2E8F0' ?>; border-top: 3.5px solid #DC2626; border-radius: 16px; padding: 22px 24px; display: flex; flex-direction: column; justify-content: space-between; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04); transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1); position: relative;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 28px -5px rgba(220, 38, 38, 0.12)'; this.style.borderColor='#FECACA'; this.style.borderTopColor='#DC2626';" onmouseout="this.style.transform='none'; this.style.boxShadow='0 1px 3px rgba(15, 23, 42, 0.04)'; this.style.borderColor='<?= ($stats['low_stock_count'] ?? 0) > 0 ? '#FECACA' : '#E2E8F0' ?>'; this.style.borderTopColor='#DC2626';">
            <div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
                    <span id="kpi-low-stock-label" style="font-size: 11.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.06em; color: #DC2626;">Low Stock</span>
                    <div id="kpi-low-stock-icon-wrap" style="width: 44px; height: 44px; border-radius: 12px; background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 6px rgba(220, 38, 38, 0.12);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                    </div>
                </div>
                <div style="font-size: 27px; font-weight: 800; color: <?= ($stats['low_stock_count'] ?? 0) > 0 ? '#DC2626' : '#0F172A' ?>; letter-spacing: -0.03em; margin-bottom: 6px; line-height: 1.2;">
                    <span id="kpi-low-stock"><?= (int) ($stats['low_stock_count'] ?? 0) ?></span>
                </div>
            </div>
            <div style="font-size: 12px; color: #64748B; display: flex; justify-content: space-between; align-items: center; margin-top: 14px; border-top: 1px solid #F1F5F9; padding-top: 12px;">
                <span>Stock condition:</span>
                <span id="kpi-stock-condition-wrap">
                    <?php if (($stats['low_stock_count'] ?? 0) > 0): ?>
                        <a href="/admin/inventory" style="color: #DC2626; font-weight: 700; text-decoration: none; background: #FEF2F2; border: 1px solid #FECACA; padding: 2px 7px; border-radius: 5px;">Restock required &rarr;</a>
                    <?php else: ?>
                        <span style="color: #059669; font-weight: 700; background: #ECFDF5; border: 1px solid #A7F3D0; padding: 2px 7px; border-radius: 5px;">Healthy</span>
                    <?php endif; ?>
                </span>
            </div>
        </div>

    </div>

    <!-- Middle Section: Revenue Overview Chart & Order Summary -->
    <div class="admin-dash-split-grid" style="align-items: stretch;">
        
        <!-- Left: Revenue Overview Chart -->
        <div class="admin-dash-card">
            
            <div class="revenue-chart-header">
                <div class="revenue-chart-header-left">
                    <h2 style="font-size: 16px; font-weight: 700; color: #0F172A; letter-spacing: -0.01em; margin-bottom: 3px;">
                        Revenue Overview
                    </h2>
                    <p style="font-size: 12.5px; color: #64748B; margin: 0;">
                        Period Earnings: <strong id="chart-total-rev" style="color: #059669; font-weight: 700;">৳ <?= number_format((float) ($revenueChart['total_revenue'] ?? 0), 2) ?></strong>
                        <span style="margin: 0 6px; color: #CBD5E1;">•</span>
                        Orders: <strong id="chart-total-orders" style="color: #0F172A; font-weight: 700;"><?= (int) ($revenueChart['total_orders'] ?? 0) ?></strong>
                    </p>
                </div>

                <!-- Period Switcher Controls -->
                <div class="chart-period-tabs">
                    <button type="button" class="period-tab-btn" data-period="7d">
                        <span class="period-num">7</span>
                        <span class="period-unit">Days</span>
                    </button>
                    <button type="button" class="period-tab-btn active-tab" data-period="30d">
                        <span class="period-num">30</span>
                        <span class="period-unit">Days</span>
                    </button>
                    <button type="button" class="period-tab-btn" data-period="3m">
                        <span class="period-num">3</span>
                        <span class="period-unit">Months</span>
                    </button>
                    <button type="button" class="period-tab-btn" data-period="12m">
                        <span class="period-num">12</span>
                        <span class="period-unit">Months</span>
                    </button>
                </div>
            </div>

            <!-- Responsive Interactive SVG Canvas Container -->
            <div id="chart-viewport" style="position: relative; flex: 1; min-height: 260px; width: 100%;">
                <div id="chart-tooltip" style="position: absolute; display: none; background: #0F172A; border: 1px solid #1E293B; padding: 10px 14px; border-radius: 8px; font-size: 12px; color: #FFFFFF; pointer-events: none; z-index: 10; box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.25); min-width: 130px;">
                    <div id="tooltip-label" style="color: #94A3B8; font-size: 11px; margin-bottom: 2px;"></div>
                    <div id="tooltip-rev" style="font-size: 14px; font-weight: 700; color: #34D399;"></div>
                    <div id="tooltip-orders" style="color: #CBD5E1; font-size: 11px;"></div>
                </div>
                <svg id="revenue-svg-chart" viewBox="0 0 700 260" preserveAspectRatio="none" style="width: 100%; height: 100%; display: block; overflow: visible;">
                    <defs>
                        <linearGradient id="revGrad" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#F97316" stop-opacity="0.22"></stop>
                            <stop offset="100%" stop-color="#F97316" stop-opacity="0.0"></stop>
                        </linearGradient>
                    </defs>
                </svg>
            </div>

        </div>

        <!-- Right: Order Summary Breakdown -->
        <div class="admin-dash-card">
            <div style="margin-bottom: 18px;">
                <h2 style="font-size: 16px; font-weight: 700; color: #0F172A; letter-spacing: -0.01em; margin-bottom: 4px;">
                    Order Summary
                </h2>
                <p style="font-size: 12.5px; color: #64748B; margin: 0;">
                    <span id="order-summary-total-count"><?= (int) ($orderSummary['total_orders'] ?? 0) ?></span> orders in system
                </p>
            </div>

            <!-- Visual Multi-segment Distribution Bar -->
            <div id="order-summary-progress-bar" style="height: 10px; border-radius: 9999px; overflow: hidden; background: #F1F5F9; display: flex; margin-bottom: 22px; border: 1px solid #E2E8F0;">
                <?php foreach (($orderSummary['statuses'] ?? []) as $stKey => $stData): ?>
                    <?php if (($stData['percentage'] ?? 0) > 0): ?>
                        <div style="width: <?= $stData['percentage'] ?>%; height: 100%; background: <?= $stData['color'] ?>;" title="<?= $stData['label'] ?>: <?= $stData['count'] ?> (<?= $stData['percentage'] ?>%)"></div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>

            <!-- Detailed Status Breakdown List -->
            <div id="order-summary-list" style="display: flex; flex-direction: column; gap: 14px; flex: 1; justify-content: space-around;">
                <?php foreach (($orderSummary['statuses'] ?? []) as $stKey => $stData): ?>
                    <div style="display: flex; justify-content: space-between; align-items: center; font-size: 13px;">
                        <div style="display: flex; align-items: center; gap: 9px;">
                            <span style="width: 9px; height: 9px; border-radius: 50%; background: <?= $stData['color'] ?>; flex-shrink: 0;"></span>
                            <span style="color: #334155; font-weight: 600;"><?= $stData['label'] ?></span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <span style="font-weight: 700; color: #0F172A;"><?= $stData['count'] ?></span>
                            <span style="font-size: 11px; color: #64748B; background: #F1F5F9; padding: 2px 6px; border-radius: 4px; font-weight: 600; min-width: 38px; text-align: right;"><?= $stData['percentage'] ?>%</span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div style="border-top: 1px solid #F1F5F9; margin-top: 18px; padding-top: 14px;">
                <a href="/admin/orders" style="font-size: 12.5px; color: #EA580C; text-decoration: none; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; transition: color 0.15s;" onmouseover="this.style.color='#C2410C'" onmouseout="this.style.color='#EA580C'">
                    View All Orders &rarr;
                </a>
            </div>
        </div>

    </div>

    <!-- Lower Section: Top Products & Low Stock Widget -->
    <div class="admin-dash-split-grid align-start">
        
        <!-- Left: Top Best-Selling Products -->
        <div class="admin-dash-card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; flex-wrap: wrap; gap: 10px;">
                <div>
                    <h2 style="font-size: 16px; font-weight: 700; color: #0F172A; letter-spacing: -0.01em; margin-bottom: 3px;">
                        Top Products
                    </h2>
                    <p style="font-size: 12.5px; color: #64748B; margin: 0;">Best performers by units sold &amp; revenue</p>
                </div>
                <a href="/admin/products" style="font-size: 12.5px; color: #EA580C; text-decoration: none; font-weight: 700; transition: color 0.15s;" onmouseover="this.style.color='#C2410C'" onmouseout="this.style.color='#EA580C'">
                    Manage Products &rarr;
                </a>
            </div>

            <div id="top-products-container">
            <?php if (!empty($topProducts)): ?>
                <div class="admin-table-responsive">
                    <table class="admin-table-clean">
                        <thead>
                            <tr style="background: #F8FAFC; color: #475569; font-size: 11px; text-transform: uppercase; letter-spacing: 0.06em; border-bottom: 1px solid #E2E8F0;">
                                <th style="padding: 10px 12px; font-weight: 700; border-top-left-radius: 8px; border-bottom-left-radius: 8px;">Product</th>
                                <th style="padding: 10px 12px; font-weight: 700;">Price</th>
                                <th style="padding: 10px 12px; font-weight: 700; text-align: center;">Sold</th>
                                <th style="padding: 10px 12px; font-weight: 700; text-align: right;">Revenue</th>
                                <th style="padding: 10px 12px; font-weight: 700; text-align: right; border-top-right-radius: 8px; border-bottom-right-radius: 8px;">Stock</th>
                            </tr>
                        </thead>
                        <tbody id="top-products-tbody">
                            <?php foreach ($topProducts as $tp): ?>
                                <tr style="border-bottom: 1px solid #F1F5F9; transition: background 0.15s;" onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background='transparent'">
                                    <td style="padding: 12px; border-bottom: 1px solid #F1F5F9;">
                                        <div style="display: flex; align-items: center; gap: 12px;">
                                            <?php if (!empty($tp['thumbnail'])): ?>
                                                <img src="<?= \App\Core\View::e($tp['thumbnail']) ?>" alt="" style="width: 38px; height: 38px; border-radius: 8px; object-fit: cover; background: #F8FAFC; border: 1px solid #E2E8F0; flex-shrink: 0;">
                                            <?php else: ?>
                                                <div style="width: 38px; height: 38px; border-radius: 8px; background: #F1F5F9; border: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: center; font-size: 14px; color: #64748B; flex-shrink: 0;">📦</div>
                                            <?php endif; ?>
                                            <div>
                                                <div style="font-weight: 600; color: #0F172A; line-height: 1.3;">
                                                    <a href="/admin/products/<?= (int)$tp['id'] ?>/edit" style="color: #0F172A; text-decoration: none; transition: color 0.15s;" onmouseover="this.style.color='#EA580C'" onmouseout="this.style.color='#0F172A'">
                                                        <?= \App\Core\View::e($tp['name']) ?>
                                                    </a>
                                                </div>
                                                <div style="font-size: 11px; color: #64748B; margin-top: 2px;">
                                                    SKU: <?= \App\Core\View::e($tp['sku']) ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="padding: 12px; color: #334155; font-weight: 600; border-bottom: 1px solid #F1F5F9;">
                                        ৳ <?= number_format((float)($tp['sale_price'] ?? $tp['price']), 0) ?>
                                    </td>
                                    <td style="padding: 12px; text-align: center; border-bottom: 1px solid #F1F5F9;">
                                        <span style="background: #FFF7ED; color: #EA580C; border: 1px solid #FFEDD5; padding: 3px 9px; border-radius: 6px; font-size: 11.5px; font-weight: 700;">
                                            <?= (int) ($tp['units_sold'] ?? 0) ?>
                                        </span>
                                    </td>
                                    <td style="padding: 12px; text-align: right; color: #059669; font-weight: 700; border-bottom: 1px solid #F1F5F9;">
                                        ৳ <?= number_format((float) ($tp['revenue'] ?? 0), 0) ?>
                                    </td>
                                    <td style="padding: 12px; text-align: right; border-bottom: 1px solid #F1F5F9;">
                                        <?php if ((int)$tp['stock'] <= 5): ?>
                                            <span style="color: #DC2626; font-weight: 700; font-size: 12px; background: #FEF2F2; padding: 2px 7px; border-radius: 4px;"><?= (int)$tp['stock'] ?> left</span>
                                        <?php else: ?>
                                            <span style="color: #64748B; font-size: 12px; font-weight: 500;"><?= (int)$tp['stock'] ?> in stock</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div style="padding: 44px 20px; text-align: center; color: #64748B; background: #F8FAFC; border: 1px dashed #CBD5E1; border-radius: 12px; margin-top: 6px;">
                    <div style="width: 48px; height: 48px; border-radius: 12px; background: #FFFFFF; border: 1px solid #E2E8F0; color: #94A3B8; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
                    </div>
                    <div style="font-size: 14px; font-weight: 700; color: #1E293B; margin-bottom: 4px;">No Sales Recorded Yet</div>
                    <p style="font-size: 12.5px; color: #64748B; margin: 0 auto; max-width: 320px; line-height: 1.5;">
                        Top performing products by units sold and revenue will appear here dynamically as real orders are placed.
                    </p>
                </div>
            <?php endif; ?>
            </div>
        </div>

        <!-- Right: Low Stock Widget -->
        <div class="admin-dash-card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; flex-wrap: wrap; gap: 10px;">
                <div>
                    <h2 style="font-size: 16px; font-weight: 700; color: #0F172A; letter-spacing: -0.01em; margin-bottom: 3px;">
                        Low Stock Alert
                    </h2>
                    <p style="font-size: 12.5px; color: #64748B; margin: 0;">Items requiring replenishment</p>
                </div>
                <a href="/admin/inventory" style="background: #FEF2F2; border: 1px solid #FECACA; color: #DC2626; padding: 5px 12px; border-radius: 8px; font-size: 11.5px; font-weight: 700; text-decoration: none;">
                    View Inventory
                </a>
            </div>

            <?php if (!empty($lowStockProducts)): ?>
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    <?php foreach ($lowStockProducts as $lsp): ?>
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 12px 14px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; transition: all 0.15s ease;" onmouseover="this.style.borderColor='#CBD5E1'; this.style.background='#F1F5F9';" onmouseout="this.style.borderColor='#E2E8F0'; this.style.background='#F8FAFC';">
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <?php if (!empty($lsp['thumbnail'])): ?>
                                    <img src="<?= \App\Core\View::e($lsp['thumbnail']) ?>" alt="" style="width: 36px; height: 36px; border-radius: 8px; object-fit: cover; background: #FFFFFF; border: 1px solid #E2E8F0;">
                                <?php else: ?>
                                    <div style="width: 36px; height: 36px; border-radius: 8px; background: #FFFFFF; border: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: center; font-size: 12px; color: #64748B;">📦</div>
                                <?php endif; ?>
                                <div>
                                    <div style="font-size: 13px; font-weight: 700; color: #0F172A; max-width: 140px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        <?= \App\Core\View::e($lsp['name']) ?>
                                    </div>
                                    <div style="font-size: 11px; color: #64748B; margin-top: 1px;">
                                        Threshold: <?= (int)$lsp['low_stock_threshold'] ?>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <span style="background: <?= (int)$lsp['stock'] === 0 ? '#FEF2F2' : '#FFFBEB' ?>; color: <?= (int)$lsp['stock'] === 0 ? '#DC2626' : '#B45309' ?>; border: 1px solid <?= (int)$lsp['stock'] === 0 ? '#FECACA' : '#FDE68A' ?>; padding: 3px 9px; border-radius: 6px; font-size: 11px; font-weight: 700;">
                                    <?= (int)$lsp['stock'] === 0 ? 'Out of stock' : (int)$lsp['stock'] . ' left' ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div style="padding: 24px 0; text-align: center; color: #64748B; font-size: 13px;">
                    <div style="width: 44px; height: 44px; border-radius: 50%; background: #ECFDF5; color: #059669; display: flex; align-items: center; justify-content: center; font-size: 18px; margin: 0 auto 10px;">✓</div>
                    All inventory levels are currently healthy and above thresholds.
                </div>
            <?php endif; ?>
        </div>

    </div>

    <!-- Bottom Section: Recent Orders & Audit Logs -->
    <div class="admin-dash-split-grid align-start">
        
        <!-- Recent Orders Table -->
        <div class="admin-dash-card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; flex-wrap: wrap; gap: 10px;">
                <div>
                    <h2 style="font-size: 16px; font-weight: 700; color: #0F172A; letter-spacing: -0.01em; margin-bottom: 3px;">
                        Recent Store Orders
                    </h2>
                    <p style="font-size: 12.5px; color: #64748B; margin: 0;">Latest transactions across the storefront</p>
                </div>
                <a href="/admin/orders" style="font-size: 12.5px; color: #EA580C; text-decoration: none; font-weight: 700; transition: color 0.15s;" onmouseover="this.style.color='#C2410C'" onmouseout="this.style.color='#EA580C'">
                    All Orders &rarr;
                </a>
            </div>

            <div id="recent-orders-container">
            <?php if (!empty($recentOrders)): ?>
                <div class="admin-table-responsive">
                    <table class="admin-table-clean">
                        <thead>
                            <tr style="background: #F8FAFC; color: #475569; font-size: 11px; text-transform: uppercase; letter-spacing: 0.06em; border-bottom: 1px solid #E2E8F0;">
                                <th style="padding: 10px 12px; font-weight: 700; border-top-left-radius: 8px; border-bottom-left-radius: 8px;">Order #</th>
                                <th style="padding: 10px 12px; font-weight: 700;">Customer</th>
                                <th style="padding: 10px 12px; font-weight: 700;">Total</th>
                                <th style="padding: 10px 12px; font-weight: 700;">Status</th>
                                <th style="padding: 10px 12px; font-weight: 700;">Payment</th>
                                <th style="padding: 10px 12px; font-weight: 700; text-align: right; border-top-right-radius: 8px; border-bottom-right-radius: 8px;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="recent-orders-tbody">
                            <?php foreach ($recentOrders as $ro): ?>
                                <tr style="border-bottom: 1px solid #F1F5F9; transition: background 0.15s;" onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background='transparent'">
                                    <td style="padding: 12px; font-weight: 700; border-bottom: 1px solid #F1F5F9;">
                                        <a href="/admin/orders/<?= (int)$ro['id'] ?>" style="color: #EA580C; text-decoration: none; font-family: monospace; font-size: 12.5px;">
                                            <?= \App\Core\View::e($ro['order_number']) ?>
                                        </a>
                                    </td>
                                    <td style="padding: 12px; color: #334155; font-weight: 500; border-bottom: 1px solid #F1F5F9;">
                                        <?= \App\Core\View::e($ro['customer_name'] ?? 'Guest') ?>
                                    </td>
                                    <td style="padding: 12px; color: #0F172A; font-weight: 700; border-bottom: 1px solid #F1F5F9;">
                                        ৳ <?= number_format((float)$ro['total_amount'], 2) ?>
                                    </td>
                                    <td style="padding: 12px; border-bottom: 1px solid #F1F5F9;">
                                        <?php
                                             $st = strtolower((string)$ro['order_status']);
                                             $badgeStyle = match($st) {
                                                 'delivered' => 'background: #ECFDF5; color: #047857; border: 1px solid #A7F3D0;',
                                                 'shipped' => 'background: #F5F3FF; color: #6D28D9; border: 1px solid #DDD6FE;',
                                                 'processing', 'confirmed' => 'background: #FFF7ED; color: #C2410C; border: 1px solid #FFEDD5;',
                                                 'cancelled' => 'background: #FEF2F2; color: #B91C1C; border: 1px solid #FECACA;',
                                                 default => 'background: #FEF3C7; color: #B45309; border: 1px solid #FDE68A;',
                                             };
                                        ?>
                                        <span style="<?= $badgeStyle ?> padding: 3px 9px; border-radius: 6px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em;">
                                            <?= \App\Core\View::e($st) ?>
                                        </span>
                                    </td>
                                    <td style="padding: 12px; border-bottom: 1px solid #F1F5F9;">
                                        <?php $pst = strtolower((string)$ro['payment_status']); ?>
                                        <span style="color: <?= $pst === 'paid' || $pst === 'completed' ? '#047857' : '#B45309' ?>; background: <?= $pst === 'paid' || $pst === 'completed' ? '#ECFDF5' : '#FEF3C7' ?>; border: 1px solid <?= $pst === 'paid' || $pst === 'completed' ? '#A7F3D0' : '#FDE68A' ?>; font-size: 11px; font-weight: 700; padding: 2px 7px; border-radius: 5px;">
                                            <?= ucfirst($pst) ?>
                                        </span>
                                    </td>
                                    <td style="padding: 12px; text-align: right; border-bottom: 1px solid #F1F5F9;">
                                        <a href="/admin/orders/<?= (int)$ro['id'] ?>" style="background: #F8FAFC; border: 1px solid #CBD5E1; color: #334155; padding: 5px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; transition: all 0.15s;" onmouseover="this.style.background='#FFF7ED'; this.style.borderColor='#FFEDD5'; this.style.color='#EA580C';" onmouseout="this.style.background='#F8FAFC'; this.style.borderColor='#CBD5E1'; this.style.color='#334155';">
                                            Manage &rarr;
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div style="padding: 44px 20px; text-align: center; color: #64748B; background: #F8FAFC; border: 1px dashed #CBD5E1; border-radius: 12px; margin-top: 6px;">
                    <div style="width: 48px; height: 48px; border-radius: 12px; background: #FFFFFF; border: 1px solid #E2E8F0; color: #94A3B8; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                    </div>
                    <div style="font-size: 14px; font-weight: 700; color: #1E293B; margin-bottom: 4px;">No Store Orders Yet</div>
                    <p style="font-size: 12.5px; color: #64748B; margin: 0 auto; max-width: 340px; line-height: 1.5;">
                        New customer orders placed through the store checkout will appear here in real time.
                    </p>
                </div>
            <?php endif; ?>
            </div>
        </div>

        <!-- Recent Audit Logs -->
        <div class="admin-dash-card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px;">
                <div>
                    <h2 style="font-size: 16px; font-weight: 700; color: #0F172A; letter-spacing: -0.01em; margin-bottom: 3px;">
                        Recent Audit Trail
                    </h2>
                    <p style="font-size: 12.5px; color: #64748B; margin: 0;">Administrative activity logs</p>
                </div>
                <span style="font-size: 10px; text-transform: uppercase; letter-spacing: 0.05em; color: #64748B; background: #F1F5F9; border: 1px solid #E2E8F0; padding: 2px 7px; border-radius: 6px; font-weight: 600;">PRD SEC 141</span>
            </div>

            <?php if (!empty($recentLogs)): ?>
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    <?php foreach ($recentLogs as $log): ?>
                        <div style="padding: 10px 12px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; font-size: 12px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                                <strong style="color: #EA580C; text-transform: uppercase; font-size: 10.5px; font-weight: 700;"><?= \App\Core\View::e($log['action'] ?? 'ACTION') ?></strong>
                                <span style="font-size: 11px; color: #94A3B8;"><?= \App\Core\View::e($log['created_at'] ?? '') ?></span>
                            </div>
                            <div style="color: #334155; font-size: 12px; line-height: 1.4;">
                                <?= \App\Core\View::e($log['description'] ?? '') ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p style="font-size: 13px; color: #64748B; padding: 16px 0;">No recent audit activity recorded.</p>
            <?php endif; ?>
        </div>

    </div>

</div>

<!-- Interactive Pure Vanilla JS Revenue Chart Controller -->
<script>
(function() {
    // Initial payload provided by server
    let chartState = <?= json_encode($revenueChart ?? ['labels' => [], 'values' => [], 'orders' => []]) ?>;

    const svg = document.getElementById('revenue-svg-chart');
    const tooltip = document.getElementById('chart-tooltip');
    const tooltipLabel = document.getElementById('tooltip-label');
    const tooltipRev = document.getElementById('tooltip-rev');
    const tooltipOrders = document.getElementById('tooltip-orders');
    const totalRevEl = document.getElementById('chart-total-rev');
    const totalOrdersEl = document.getElementById('chart-total-orders');
    const periodButtons = document.querySelectorAll('.period-tab-btn');

    function renderChart(data) {
        if (!svg) return;

        const width = 700;
        const height = 260;
        const paddingLeft = 45;
        const paddingRight = 20;
        const paddingTop = 20;
        const paddingBottom = 55;

        const labels = data.labels || [];
        const values = data.values || [];
        const orders = data.orders || [];

        const n = values.length;
        if (n === 0) return;

        const maxVal = Math.max(...values, 1000);
        const plotWidth = width - paddingLeft - paddingRight;
        const plotHeight = height - paddingTop - paddingBottom;

        // Clear existing elements except <defs>
        const defs = svg.querySelector('defs');
        svg.innerHTML = '';
        if (defs) svg.appendChild(defs);

        // 1. Draw Grid Lines & Y Labels
        const gridSteps = 4;
        for (let i = 0; i <= gridSteps; i++) {
            const y = paddingTop + (plotHeight / gridSteps) * i;
            const val = maxVal - (maxVal / gridSteps) * i;

            // Line
            const line = document.createElementNS('http://www.w3.org/2000/svg', 'line');
            line.setAttribute('x1', paddingLeft);
            line.setAttribute('y1', y);
            line.setAttribute('x2', width - paddingRight);
            line.setAttribute('y2', y);
            line.setAttribute('stroke', '#F1F5F9');
            line.setAttribute('stroke-width', '1.2');
            svg.appendChild(line);

            // Label
            const text = document.createElementNS('http://www.w3.org/2000/svg', 'text');
            text.setAttribute('x', paddingLeft - 8);
            text.setAttribute('y', y + 3);
            text.setAttribute('fill', '#94A3B8');
            text.setAttribute('font-size', '9.5');
            text.setAttribute('font-weight', '500');
            text.setAttribute('text-anchor', 'end');
            text.textContent = val >= 1000 ? Math.round(val / 1000) + 'k' : Math.round(val);
            svg.appendChild(text);
        }

        // 2. Compute Points
        const points = [];
        const stepX = n > 1 ? plotWidth / (n - 1) : plotWidth;

        for (let i = 0; i < n; i++) {
            const x = paddingLeft + (n > 1 ? i * stepX : plotWidth / 2);
            const y = paddingTop + plotHeight - (values[i] / maxVal) * plotHeight;
            points.push({ x, y, val: values[i], order: orders[i] || 0, label: labels[i] || '' });
        }

        // 3. Build Smooth Path & Area
        let pathD = '';
        let areaD = '';

        points.forEach((pt, i) => {
            if (i === 0) {
                pathD += `M ${pt.x} ${pt.y}`;
                areaD += `M ${pt.x} ${paddingTop + plotHeight} L ${pt.x} ${pt.y}`;
            } else {
                const prev = points[i - 1];
                const cx1 = prev.x + (pt.x - prev.x) / 2;
                const cy1 = prev.y;
                const cx2 = prev.x + (pt.x - prev.x) / 2;
                const cy2 = pt.y;
                pathD += ` C ${cx1} ${cy1}, ${cx2} ${cy2}, ${pt.x} ${pt.y}`;
                areaD += ` C ${cx1} ${cy1}, ${cx2} ${cy2}, ${pt.x} ${pt.y}`;
            }
        });

        const lastPt = points[points.length - 1];
        areaD += ` L ${lastPt.x} ${paddingTop + plotHeight} Z`;

        // Area Path
        const areaPath = document.createElementNS('http://www.w3.org/2000/svg', 'path');
        areaPath.setAttribute('d', areaD);
        areaPath.setAttribute('fill', 'url(#revGrad)');
        svg.appendChild(areaPath);

        // Stroke Path
        const linePath = document.createElementNS('http://www.w3.org/2000/svg', 'path');
        linePath.setAttribute('d', pathD);
        linePath.setAttribute('fill', 'none');
        linePath.setAttribute('stroke', '#F97316');
        linePath.setAttribute('stroke-width', '2.5');
        linePath.setAttribute('stroke-linecap', 'round');
        svg.appendChild(linePath);

        // 4. Draw Interactive Dots & X-Labels
        const labelInterval = Math.max(1, Math.ceil(n / 7));

        points.forEach((pt, i) => {
            // X Label: rotated 45 degrees to the left (-45 deg) with end-anchoring for clean diagonal orientation
            if (i % labelInterval === 0 || i === n - 1) {
                const xText = document.createElementNS('http://www.w3.org/2000/svg', 'text');
                const rotX = pt.x - 3;
                const rotY = paddingTop + plotHeight + 14;
                xText.setAttribute('x', rotX);
                xText.setAttribute('y', rotY);
                xText.setAttribute('fill', '#64748B');
                xText.setAttribute('font-size', '10');
                xText.setAttribute('font-weight', '600');
                xText.setAttribute('text-anchor', 'end');
                xText.setAttribute('transform', `rotate(-45, ${rotX}, ${rotY})`);
                xText.textContent = pt.label;
                svg.appendChild(xText);
            }

            // Dot
            const dot = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
            dot.setAttribute('cx', pt.x);
            dot.setAttribute('cy', pt.y);
            dot.setAttribute('r', '4');
            dot.setAttribute('fill', '#FFFFFF');
            dot.setAttribute('stroke', '#F97316');
            dot.setAttribute('stroke-width', '2');
            dot.style.cursor = 'pointer';
            dot.style.transition = 'all 0.15s ease';

            // Hover & Touch interactions
            function showDotTooltip() {
                dot.setAttribute('r', '6.5');
                dot.setAttribute('fill', '#EA580C');
                dot.setAttribute('stroke', '#FFFFFF');

                if (tooltip && tooltipLabel && tooltipRev && tooltipOrders) {
                    tooltipLabel.textContent = pt.label;
                    tooltipRev.textContent = '৳ ' + Number(pt.val).toLocaleString('en-US', { minimumFractionDigits: 2 });
                    tooltipOrders.textContent = pt.order + ' order(s)';

                    const rect = svg.getBoundingClientRect();
                    const tooltipX = (pt.x / width) * rect.width;
                    const tooltipY = (pt.y / height) * rect.height;

                    tooltip.style.left = Math.min(rect.width - 140, Math.max(10, tooltipX - 65)) + 'px';
                    tooltip.style.top = Math.max(0, tooltipY - 70) + 'px';
                    tooltip.style.display = 'block';
                }
            }

            function hideDotTooltip() {
                dot.setAttribute('r', '4');
                dot.setAttribute('fill', '#FFFFFF');
                dot.setAttribute('stroke', '#F97316');
                if (tooltip) tooltip.style.display = 'none';
            }

            dot.addEventListener('mouseenter', showDotTooltip);
            dot.addEventListener('mouseleave', hideDotTooltip);
            dot.addEventListener('touchstart', function(e) {
                e.stopPropagation();
                showDotTooltip();
            }, { passive: true });

            svg.appendChild(dot);
        });

        // Hide tooltip on outside touch
        document.addEventListener('touchstart', function(e) {
            if (tooltip && !svg.contains(e.target) && !tooltip.contains(e.target)) {
                tooltip.style.display = 'none';
            }
        }, { passive: true });
    }

    // Initial render
    renderChart(chartState);

    // Period switcher event listeners
    periodButtons.forEach(btn => {
        btn.addEventListener('click', async function() {
            const period = this.getAttribute('data-period');
            if (!period) return;

            // Toggle active style
            periodButtons.forEach(b => {
                b.style.background = 'transparent';
                b.style.color = '#64748B';
                b.style.boxShadow = 'none';
                b.classList.remove('active-tab');
            });
            this.style.background = 'linear-gradient(135deg, #F97316 0%, #EA580C 100%)';
            this.style.color = '#FFFFFF';
            this.style.boxShadow = '0 2px 6px rgba(249, 115, 22, 0.3)';
            this.classList.add('active-tab');

            try {
                const baseUrl = window.TechStoreBaseUrl || '';
                const res = await fetch(baseUrl + '/admin/api/dashboard/revenue-chart?period=' + encodeURIComponent(period));
                const json = await res.json();
                if (json && json.success && json.data) {
                    chartState = json.data;
                    renderChart(chartState);

                    if (totalRevEl && chartState.total_revenue !== undefined) {
                        totalRevEl.textContent = '৳ ' + Number(chartState.total_revenue).toLocaleString('en-US', { minimumFractionDigits: 2 });
                    }
                    if (totalOrdersEl && chartState.total_orders !== undefined) {
                        totalOrdersEl.textContent = chartState.total_orders;
                    }
                }
            } catch (err) {
                console.error('Error fetching revenue chart data:', err);
            }
        });
    });

    // ----------------------------------------------------
    // Real-Time Dynamic KPI Card Sync Controller
    // ----------------------------------------------------
    const btnRefreshKpis = document.getElementById('btn-refresh-kpis');
    const refreshKpiIcon = document.getElementById('refresh-kpi-icon');
    const lastUpdatedText = document.getElementById('kpi-last-synced-time');
    const baseUrl = window.TechStoreBaseUrl || '';

    let isSyncing = false;

    function escapeHtml(str) {
        if (!str) return '';
        return String(str).replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'})[m]);
    }

    async function fetchKpiStats(isManual = false) {
        if (isSyncing) return;
        isSyncing = true;

        if (isManual && refreshKpiIcon) {
            refreshKpiIcon.style.transition = 'transform 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
            refreshKpiIcon.style.transform = 'rotate(360deg)';
        }

        try {
            const res = await fetch(baseUrl + '/admin/api/dashboard/stats', {
                headers: { 'Accept': 'application/json' },
                cache: 'no-store'
            });

            if (!res.ok) throw new Error('Network error ' + res.status);
            const json = await res.json();

            if (json && json.success && json.data) {
                const d = json.data;
                const totalRevEl = document.getElementById('kpi-total-revenue');
                const thisMonthRevEl = document.getElementById('kpi-this-month-revenue');
                const totalOrdersEl = document.getElementById('kpi-total-orders');
                const pendingOrdersEl = document.getElementById('kpi-pending-orders');
                const totalCustomersEl = document.getElementById('kpi-total-customers');
                const newCustomersEl = document.getElementById('kpi-new-customers');
                const activeProductsEl = document.getElementById('kpi-active-products');
                const maxProductsEl = document.getElementById('kpi-max-products');
                const usagePercentEl = document.getElementById('kpi-usage-percent');
                const lowStockEl = document.getElementById('kpi-low-stock');
                const stockConditionWrap = document.getElementById('kpi-stock-condition-wrap');
                const lowStockIconWrap = document.getElementById('kpi-low-stock-icon-wrap');
                const bannerActive = document.getElementById('kpi-banner-active-products');
                const bannerUsage = document.getElementById('kpi-banner-usage-text');
                const bannerRemaining = document.getElementById('kpi-banner-remaining');
                const bannerProgress = document.getElementById('kpi-banner-progress-bar');

                if (totalRevEl && d.formatted_total_revenue) totalRevEl.textContent = d.formatted_total_revenue;
                if (thisMonthRevEl && d.formatted_this_month_revenue) thisMonthRevEl.textContent = d.formatted_this_month_revenue;
                if (totalOrdersEl && d.formatted_total_orders) totalOrdersEl.textContent = d.formatted_total_orders;
                if (pendingOrdersEl && d.pending_orders !== undefined) pendingOrdersEl.textContent = d.pending_orders;
                if (totalCustomersEl && d.formatted_total_customers) totalCustomersEl.textContent = d.formatted_total_customers;
                if (newCustomersEl && d.new_customers_this_month !== undefined) newCustomersEl.textContent = d.new_customers_this_month;
                if (activeProductsEl && d.active_products !== undefined) activeProductsEl.textContent = d.active_products;
                if (maxProductsEl && d.max_products !== undefined) maxProductsEl.textContent = d.max_products;
                if (usagePercentEl && d.products_usage_percent !== undefined) usagePercentEl.textContent = d.products_usage_percent;
                if (bannerActive && d.active_products !== undefined) bannerActive.textContent = d.active_products;
                if (bannerUsage && d.products_usage_percent !== undefined) bannerUsage.textContent = d.products_usage_percent + '%';
                if (bannerRemaining && d.remaining_slots !== undefined) bannerRemaining.textContent = d.remaining_slots;
                if (bannerProgress && d.products_usage_percent !== undefined) bannerProgress.style.width = d.products_usage_percent + '%';

                if (lowStockEl && d.low_stock_count !== undefined) {
                    lowStockEl.textContent = d.low_stock_count;
                    if (d.low_stock_count > 0) {
                        lowStockEl.style.color = '#DC2626';
                        if (stockConditionWrap) {
                            stockConditionWrap.innerHTML = '<a href="' + baseUrl + '/admin/inventory" style="color: #DC2626; font-weight: 700; text-decoration: none; background: #FEF2F2; border: 1px solid #FECACA; padding: 2px 7px; border-radius: 5px;">Restock required &rarr;</a>';
                        }
                    } else {
                        lowStockEl.style.color = '#0F172A';
                        if (stockConditionWrap) {
                            stockConditionWrap.innerHTML = '<span style="color: #059669; font-weight: 700; background: #ECFDF5; border: 1px solid #A7F3D0; padding: 2px 7px; border-radius: 5px;">Healthy</span>';
                        }
                    }
                    if (lowStockIconWrap) {
                        lowStockIconWrap.style.background = '#FEF2F2';
                        lowStockIconWrap.style.color = '#DC2626';
                        lowStockIconWrap.style.borderColor = '#FECACA';
                    }
                    const lowStockLabel = document.getElementById('kpi-low-stock-label');
                    if (lowStockLabel) {
                        lowStockLabel.style.color = '#DC2626';
                    }
                }

                // 1. Top Products Table or Empty State
                const topProductsContainer = document.getElementById('top-products-container');
                if (topProductsContainer) {
                    if (Array.isArray(d.top_products) && d.top_products.length > 0) {
                        const rowsHtml = d.top_products.map(tp => {
                            const thumbHtml = tp.thumbnail 
                                ? `<img src="${escapeHtml(tp.thumbnail)}" alt="" style="width: 38px; height: 38px; border-radius: 8px; object-fit: cover; background: #F8FAFC; border: 1px solid #E2E8F0; flex-shrink: 0;">`
                                : `<div style="width: 38px; height: 38px; border-radius: 8px; background: #F1F5F9; border: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: center; font-size: 14px; color: #64748B; flex-shrink: 0;">📦</div>`;
                            
                            const stockHtml = tp.stock <= 5 
                                ? `<span style="color: #DC2626; font-weight: 700; font-size: 12px; background: #FEF2F2; padding: 2px 7px; border-radius: 4px;">${tp.stock} left</span>`
                                : `<span style="color: #64748B; font-size: 12px; font-weight: 500;">${tp.stock} in stock</span>`;

                            return `
                                <tr style="border-bottom: 1px solid #F1F5F9; transition: background 0.15s;" onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background='transparent'">
                                    <td style="padding: 12px; border-bottom: 1px solid #F1F5F9;">
                                        <div style="display: flex; align-items: center; gap: 12px;">
                                            ${thumbHtml}
                                            <div>
                                                <div style="font-weight: 600; color: #0F172A; line-height: 1.3;">
                                                    <a href="${baseUrl}/admin/products/${tp.id}/edit" style="color: #0F172A; text-decoration: none; transition: color 0.15s;" onmouseover="this.style.color='#EA580C'" onmouseout="this.style.color='#0F172A'">
                                                        ${escapeHtml(tp.name)}
                                                    </a>
                                                </div>
                                                <div style="font-size: 11px; color: #64748B; margin-top: 2px;">
                                                    SKU: ${escapeHtml(tp.sku || '')}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="padding: 12px; color: #334155; font-weight: 600; border-bottom: 1px solid #F1F5F9;">
                                        ৳ ${tp.formatted_price}
                                    </td>
                                    <td style="padding: 12px; text-align: center; border-bottom: 1px solid #F1F5F9;">
                                        <span style="background: #FFF7ED; color: #EA580C; border: 1px solid #FFEDD5; padding: 3px 9px; border-radius: 6px; font-size: 11.5px; font-weight: 700;">
                                            ${tp.units_sold}
                                        </span>
                                    </td>
                                    <td style="padding: 12px; text-align: right; color: #059669; font-weight: 700; border-bottom: 1px solid #F1F5F9;">
                                        ৳ ${tp.formatted_revenue}
                                    </td>
                                    <td style="padding: 12px; text-align: right; border-bottom: 1px solid #F1F5F9;">
                                        ${stockHtml}
                                    </td>
                                </tr>
                            `;
                        }).join('');

                        topProductsContainer.innerHTML = `
                            <div class="admin-table-responsive">
                                <table class="admin-table-clean">
                                    <thead>
                                        <tr style="background: #F8FAFC; color: #475569; font-size: 11px; text-transform: uppercase; letter-spacing: 0.06em; border-bottom: 1px solid #E2E8F0;">
                                            <th style="padding: 10px 12px; font-weight: 700; border-top-left-radius: 8px; border-bottom-left-radius: 8px;">Product</th>
                                            <th style="padding: 10px 12px; font-weight: 700;">Price</th>
                                            <th style="padding: 10px 12px; font-weight: 700; text-align: center;">Sold</th>
                                            <th style="padding: 10px 12px; font-weight: 700; text-align: right;">Revenue</th>
                                            <th style="padding: 10px 12px; font-weight: 700; text-align: right; border-top-right-radius: 8px; border-bottom-right-radius: 8px;">Stock</th>
                                        </tr>
                                    </thead>
                                    <tbody id="top-products-tbody">
                                        ${rowsHtml}
                                    </tbody>
                                </table>
                            </div>
                        `;
                    } else {
                        topProductsContainer.innerHTML = `
                            <div style="padding: 44px 20px; text-align: center; color: #64748B; background: #F8FAFC; border: 1px dashed #CBD5E1; border-radius: 12px; margin-top: 6px;">
                                <div style="width: 48px; height: 48px; border-radius: 12px; background: #FFFFFF; border: 1px solid #E2E8F0; color: #94A3B8; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);">
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
                                </div>
                                <div style="font-size: 14px; font-weight: 700; color: #1E293B; margin-bottom: 4px;">No Sales Recorded Yet</div>
                                <p style="font-size: 12.5px; color: #64748B; margin: 0 auto; max-width: 320px; line-height: 1.5;">
                                    Top performing products by units sold and revenue will appear here dynamically as real orders are placed.
                                </p>
                            </div>
                        `;
                    }
                }

                // 2. Recent Orders Table or Empty State
                const recentOrdersContainer = document.getElementById('recent-orders-container');
                if (recentOrdersContainer) {
                    if (Array.isArray(d.recent_orders) && d.recent_orders.length > 0) {
                        const orderRowsHtml = d.recent_orders.map(ro => {
                            let badgeStyle = 'background: #FEF3C7; color: #B45309; border: 1px solid #FDE68A;';
                            if (ro.order_status === 'delivered') badgeStyle = 'background: #ECFDF5; color: #047857; border: 1px solid #A7F3D0;';
                            else if (ro.order_status === 'shipped') badgeStyle = 'background: #F5F3FF; color: #6D28D9; border: 1px solid #DDD6FE;';
                            else if (ro.order_status === 'processing' || ro.order_status === 'confirmed') badgeStyle = 'background: #FFF7ED; color: #C2410C; border: 1px solid #FFEDD5;';
                            else if (ro.order_status === 'cancelled') badgeStyle = 'background: #FEF2F2; color: #B91C1C; border: 1px solid #FECACA;';

                            const isPaid = (ro.payment_status === 'paid' || ro.payment_status === 'completed');
                            const payStyle = isPaid 
                                ? 'color: #047857; background: #ECFDF5; border: 1px solid #A7F3D0;'
                                : 'color: #B45309; background: #FEF3C7; border: 1px solid #FDE68A;';

                            return `
                                <tr style="border-bottom: 1px solid #F1F5F9; transition: background 0.15s;" onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background='transparent'">
                                    <td style="padding: 12px; font-weight: 700; border-bottom: 1px solid #F1F5F9;">
                                        <a href="${baseUrl}/admin/orders/${ro.id}" style="color: #EA580C; text-decoration: none; font-family: monospace; font-size: 12.5px;">
                                            ${escapeHtml(ro.order_number)}
                                        </a>
                                    </td>
                                    <td style="padding: 12px; color: #334155; font-weight: 500; border-bottom: 1px solid #F1F5F9;">
                                        ${escapeHtml(ro.customer_name)}
                                    </td>
                                    <td style="padding: 12px; color: #0F172A; font-weight: 700; border-bottom: 1px solid #F1F5F9;">
                                        ৳ ${ro.formatted_total}
                                    </td>
                                    <td style="padding: 12px; border-bottom: 1px solid #F1F5F9;">
                                        <span style="${badgeStyle} padding: 3px 9px; border-radius: 6px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em;">
                                            ${escapeHtml(ro.order_status)}
                                        </span>
                                    </td>
                                    <td style="padding: 12px; border-bottom: 1px solid #F1F5F9;">
                                        <span style="${payStyle} font-size: 11px; font-weight: 700; padding: 2px 7px; border-radius: 5px; text-transform: capitalize;">
                                            ${escapeHtml(ro.payment_status)}
                                        </span>
                                    </td>
                                    <td style="padding: 12px; text-align: right; border-bottom: 1px solid #F1F5F9;">
                                        <a href="${baseUrl}/admin/orders/${ro.id}" style="background: #F8FAFC; border: 1px solid #CBD5E1; color: #334155; padding: 5px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; transition: all 0.15s;" onmouseover="this.style.background='#FFF7ED'; this.style.borderColor='#FFEDD5'; this.style.color='#EA580C';" onmouseout="this.style.background='#F8FAFC'; this.style.borderColor='#CBD5E1'; this.style.color='#334155';">
                                            Manage &rarr;
                                        </a>
                                    </td>
                                </tr>
                            `;
                        }).join('');

                        recentOrdersContainer.innerHTML = `
                            <div class="admin-table-responsive">
                                <table class="admin-table-clean">
                                    <thead>
                                        <tr style="background: #F8FAFC; color: #475569; font-size: 11px; text-transform: uppercase; letter-spacing: 0.06em; border-bottom: 1px solid #E2E8F0;">
                                            <th style="padding: 10px 12px; font-weight: 700; border-top-left-radius: 8px; border-bottom-left-radius: 8px;">Order #</th>
                                            <th style="padding: 10px 12px; font-weight: 700;">Customer</th>
                                            <th style="padding: 10px 12px; font-weight: 700;">Total</th>
                                            <th style="padding: 10px 12px; font-weight: 700;">Status</th>
                                            <th style="padding: 10px 12px; font-weight: 700;">Payment</th>
                                            <th style="padding: 10px 12px; font-weight: 700; text-align: right; border-top-right-radius: 8px; border-bottom-right-radius: 8px;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="recent-orders-tbody">
                                        ${orderRowsHtml}
                                    </tbody>
                                </table>
                            </div>
                        `;
                    } else {
                        recentOrdersContainer.innerHTML = `
                            <div style="padding: 44px 20px; text-align: center; color: #64748B; background: #F8FAFC; border: 1px dashed #CBD5E1; border-radius: 12px; margin-top: 6px;">
                                <div style="width: 48px; height: 48px; border-radius: 12px; background: #FFFFFF; border: 1px solid #E2E8F0; color: #94A3B8; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);">
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                                </div>
                                <div style="font-size: 14px; font-weight: 700; color: #1E293B; margin-bottom: 4px;">No Store Orders Yet</div>
                                <p style="font-size: 12.5px; color: #64748B; margin: 0 auto; max-width: 340px; line-height: 1.5;">
                                    New customer orders placed through the store checkout will appear here in real time.
                                </p>
                            </div>
                        `;
                    }
                }

                // 3. Dynamic Order Summary Breakdown
                if (d.order_summary) {
                    const totalCountEl = document.getElementById('order-summary-total-count');
                    if (totalCountEl && d.order_summary.total_orders !== undefined) {
                        totalCountEl.textContent = d.order_summary.total_orders;
                    }

                    const progressBarEl = document.getElementById('order-summary-progress-bar');
                    if (progressBarEl && d.order_summary.statuses) {
                        let barHtml = '';
                        Object.keys(d.order_summary.statuses).forEach(k => {
                            const st = d.order_summary.statuses[k];
                            if (st && st.percentage > 0) {
                                barHtml += `<div class="order-summary-bar-seg" data-status="${escapeHtml(k)}" style="width: ${st.percentage}%; height: 100%; background: ${st.color};" title="${escapeHtml(st.label)}: ${st.count} (${st.percentage}%)"></div>`;
                            }
                        });
                        progressBarEl.innerHTML = barHtml;
                    }

                    const listEl = document.getElementById('order-summary-list');
                    if (listEl && d.order_summary.statuses) {
                        let listHtml = '';
                        Object.keys(d.order_summary.statuses).forEach(k => {
                            const st = d.order_summary.statuses[k];
                            if (st) {
                                listHtml += `
                                    <div class="order-summary-row" data-status="${escapeHtml(k)}" style="display: flex; justify-content: space-between; align-items: center; font-size: 13px;">
                                        <div style="display: flex; align-items: center; gap: 9px;">
                                            <span style="width: 9px; height: 9px; border-radius: 50%; background: ${st.color}; flex-shrink: 0;"></span>
                                            <span style="color: #334155; font-weight: 600;">${escapeHtml(st.label)}</span>
                                        </div>
                                        <div style="display: flex; align-items: center; gap: 12px;">
                                            <span class="order-summary-count" style="font-weight: 700; color: #0F172A;">${st.count}</span>
                                            <span class="order-summary-percent" style="font-size: 11px; color: #64748B; background: #F1F5F9; padding: 2px 6px; border-radius: 4px; font-weight: 600; min-width: 38px; text-align: right;">${st.percentage}%</span>
                                        </div>
                                    </div>
                                `;
                            }
                        });
                        listEl.innerHTML = listHtml;
                    }
                }

                if (lastUpdatedText && json.timestamp) {
                    lastUpdatedText.textContent = 'Synced at ' + json.timestamp;
                }
            }
        } catch (err) {
            console.error('Error auto-syncing dashboard stats:', err);
            if (lastUpdatedText && isManual) {
                lastUpdatedText.textContent = 'Sync failed';
            }
        } finally {
            isSyncing = false;
            if (isManual && refreshKpiIcon) {
                setTimeout(() => {
                    refreshKpiIcon.style.transition = 'none';
                    refreshKpiIcon.style.transform = 'rotate(0deg)';
                }, 600);
            }
        }
    }

    if (btnRefreshKpis) {
        btnRefreshKpis.addEventListener('click', () => fetchKpiStats(true));
    }

    // Auto polling every 15 seconds
    setInterval(() => {
        if (!document.hidden) {
            fetchKpiStats(false);
        }
    }, 15000);

    // Immediate sync when tab becomes visible again
    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) {
            fetchKpiStats(false);
        }
    });

})();
</script>
