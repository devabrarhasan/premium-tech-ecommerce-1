<?php
/**
 * Admin Analytics Overview View — Orangish Brand Theme
 * Modernized with Brand Orange (#EA580C, #F97316), Deep Slate Contrast (#0F172A),
 * Enhanced Metric Cards, Dual-axis Trend Chart, and Interactive Telemetry.
 */
use App\Core\View;

$totalRevenue    = (float) ($overview['total_revenue'] ?? 0);
$totalOrders     = (int)   ($overview['total_orders']  ?? 0);
$avgOrderValue   = (float) ($overview['avg_order_value'] ?? 0);
$totalUnitsSold  = (int)   ($overview['total_units_sold'] ?? 0);
$totalCustomers  = (int)   ($overview['total_customers'] ?? 0);
$grossSubtotal   = (float) ($overview['gross_subtotal'] ?? 0);
$totalDiscount   = (float) ($overview['total_discount'] ?? 0);
$totalShipping   = (float) ($overview['total_shipping'] ?? 0);

$paymentDist     = $overview['payment_distribution'] ?? [];
$zinipayData     = $paymentDist['zinipay'] ?? ['count' => 0, 'amount' => 0, 'percentage' => 0];
$codData         = $paymentDist['cod']     ?? ['count' => 0, 'amount' => 0, 'percentage' => 0];
$deliveryZones   = $overview['delivery_zones'] ?? [];

$topCategories   = $overview['top_categories'] ?? [];
$salesTrend      = $overview['sales_trend'] ?? [];

$activePeriod    = $filters['period'] ?? ($overview['filters']['period'] ?? 'all');
$filterStartDate = $filters['start_date'] ?? ($overview['filters']['start_date'] ?? '');
$filterEndDate   = $filters['end_date'] ?? ($overview['filters']['end_date'] ?? '');

// Format Date Range String for Trend Chart Header
if (!empty($filterStartDate) && !empty($filterEndDate)) {
    $dateRangeDisplay = date('d M Y', strtotime($filterStartDate)) . ' — ' . date('d M Y', strtotime($filterEndDate));
} elseif ($activePeriod === 'today') {
    $dateRangeDisplay = date('d M Y');
} elseif ($activePeriod === 'yesterday') {
    $dateRangeDisplay = date('d M Y', strtotime('-1 day'));
} elseif ($activePeriod === '7d') {
    $dateRangeDisplay = date('d M Y', strtotime('-7 days')) . ' — ' . date('d M Y');
} elseif ($activePeriod === '30d') {
    $dateRangeDisplay = date('d M Y', strtotime('-30 days')) . ' — ' . date('d M Y');
} elseif ($activePeriod === '90d') {
    $dateRangeDisplay = date('d M Y', strtotime('-90 days')) . ' — ' . date('d M Y');
} elseif ($activePeriod === 'year') {
    $dateRangeDisplay = date('01 Jan Y') . ' — ' . date('d M Y');
} else {
    $dateRangeDisplay = date('d M Y', strtotime('-30 days')) . ' — ' . date('d M Y');
}
?>

<!-- Load Chart.js for Interactive Visualizations -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    /* Scoped Orangish Theme & UX Polish for Admin Analytics */
    .analytics-container {
        max-width: 1440px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 24px;
        width: 100% !important;
        box-sizing: border-box !important;
        overflow-x: clip !important;
    }
    .telemetry-beacon {
        display: inline-block;
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #EA580C;
        box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.22);
        animation: telemetryPulse 2s infinite ease-in-out;
    }
    @keyframes telemetryPulse {
        0%, 100% { opacity: 1; transform: scale(1); box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.22); }
        50% { opacity: 0.65; transform: scale(1.15); box-shadow: 0 0 0 5px rgba(234, 88, 12, 0.12); }
    }
    .btn-orange-primary {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 18px;
        background: linear-gradient(135deg, #F97316 0%, #EA580C 100%) !important;
        color: #FFFFFF !important;
        border: none;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 2px 8px rgba(234, 88, 12, 0.28);
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        cursor: pointer;
        box-sizing: border-box;
    }
    .btn-orange-primary:hover {
        background: linear-gradient(135deg, #EA580C 0%, #C2410C 100%) !important;
        color: #FFFFFF !important;
        box-shadow: 0 4px 14px rgba(234, 88, 12, 0.38);
        transform: translateY(-1px);
    }
    .btn-outline-neutral {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        text-decoration: none;
        transition: all 0.15s ease;
        cursor: pointer;
        box-sizing: border-box;
    }
    .btn-outline-neutral:hover {
        border-color: #FED7AA;
        background: #FFF7ED;
        color: #EA580C;
    }
    .period-pill {
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.15s ease;
        display: inline-flex;
        align-items: center;
        white-space: nowrap;
        user-select: none;
        flex-shrink: 0;
    }
    .period-pill.active {
        background: #EA580C;
        color: #FFFFFF !important;
        box-shadow: 0 2px 8px rgba(234, 88, 12, 0.3);
        border: 1px solid #EA580C;
        font-weight: 700;
    }
    .period-pill:not(.active) {
        background: #FFFFFF;
        color: #64748B;
        border: 1px solid #E2E8F0;
    }
    .period-pill:not(.active):hover {
        background: #FFF7ED;
        color: #EA580C;
        border-color: #FED7AA;
    }

    /* Header Card */
    .analytics-header-card {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 14px;
        padding: 22px 24px;
        display: flex;
        flex-direction: column;
        gap: 18px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
        box-sizing: border-box;
        width: 100%;
    }
    .analytics-header-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 16px;
        width: 100%;
    }
    .analytics-header-info {
        flex: 1;
        min-width: 260px;
    }
    .analytics-header-title {
        font-size: 24px;
        font-weight: 800;
        color: #0F172A;
        letter-spacing: -0.02em;
        margin: 0 0 6px;
        line-height: 1.25;
    }
    .analytics-header-subtitle {
        font-size: 13px;
        color: #64748B;
        margin: 0;
        line-height: 1.45;
    }
    .analytics-header-actions {
        display: flex;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
    }

    /* Timeframe Filter Bar */
    .analytics-timeframe-bar {
        display: flex;
        align-items: center;
        gap: 10px;
        border-top: 1px dashed #E2E8F0;
        padding-top: 16px;
        width: 100%;
        box-sizing: border-box;
    }
    .analytics-timeframe-label {
        font-size: 12px;
        font-weight: 700;
        color: #64748B;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-right: 4px;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .analytics-timeframe-scroll {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        width: 100%;
        min-width: 0;
    }

    /* Live Store Sync Bar */
    .analytics-sync-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 4px;
        width: 100%;
        box-sizing: border-box;
    }
    .analytics-sync-title-group {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .analytics-sync-actions {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    /* 4 Core KPI Summary Cards */
    .analytics-kpi-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
        width: 100%;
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
        box-sizing: border-box;
        min-width: 0;
    }
    .kpi-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 14px;
        gap: 10px;
    }
    .kpi-title-text {
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #64748B;
        line-height: 1.3;
    }
    .kpi-icon-box {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .kpi-value-text {
        font-size: 27px;
        font-weight: 800;
        color: #0F172A;
        letter-spacing: -0.03em;
        margin-bottom: 6px;
        line-height: 1.2;
        word-break: break-word;
    }
    .kpi-footer-row {
        font-size: 12px;
        color: #64748B;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 14px;
        border-top: 1px solid #F1F5F9;
        padding-top: 12px;
        flex-wrap: wrap;
        gap: 6px;
    }

    /* Revenue & Orders Trend Chart Card */
    .trend-chart-card {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 14px;
        padding: 22px 24px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
        width: 100%;
        box-sizing: border-box;
    }
    .trend-chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 14px;
        flex-wrap: wrap;
        gap: 10px;
    }
    .trend-chart-legend {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 24px;
        margin-bottom: 16px;
        flex-wrap: wrap;
    }
    .trend-chart-container {
        position: relative;
        height: 340px;
        width: 100%;
        max-width: 100%;
    }

    /* Middle Breakdown Grid */
    .middle-breakdown-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        width: 100%;
        box-sizing: border-box;
    }
    .breakdown-card {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 14px;
        padding: 22px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-sizing: border-box;
        min-width: 0;
    }
    .breakdown-row-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 6px;
        flex-wrap: wrap;
        gap: 6px;
    }
    .breakdown-footer {
        margin-top: 20px;
        padding-top: 14px;
        border-top: 1px dashed #E2E8F0;
        display: flex;
        justify-content: space-between;
        font-size: 12px;
        color: #64748B;
        flex-wrap: wrap;
        gap: 8px;
    }

    /* Top Performer Category Leaderboard Card */
    .leaderboard-card {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
        width: 100%;
        box-sizing: border-box;
    }
    .leaderboard-header {
        padding: 20px 24px;
        border-bottom: 1px solid #E2E8F0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }
    .leaderboard-row {
        border-bottom: 1px solid #E2E8F0;
        transition: background-color 0.15s ease;
    }
    .leaderboard-row:hover {
        background-color: #FFFBF7 !important;
    }
    .cat-table-link {
        color: #0F172A;
        text-decoration: none;
        transition: color 0.15s;
    }
    .cat-table-link:hover {
        color: #EA580C;
    }

    /* Isolated Horizontal Table Container */
    .analytics-table-container {
        overflow-x: auto !important;
        overflow-y: hidden !important;
        -webkit-overflow-scrolling: touch !important;
        touch-action: pan-x pan-y !important;
        display: block !important;
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
        scrollbar-width: thin;
    }
    .analytics-table {
        width: 100% !important;
        min-width: 780px !important;
        border-collapse: collapse !important;
        font-size: 13px !important;
        text-align: left !important;
    }
    .analytics-table th,
    .analytics-table td {
        white-space: nowrap !important;
    }

    /* ── RESPONSIVE MEDIA QUERIES ── */
    @media (max-width: 1200px) {
        .analytics-kpi-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 16px !important;
        }
    }

    @media (max-width: 900px) {
        .middle-breakdown-grid {
            grid-template-columns: 1fr !important;
            gap: 16px !important;
        }
    }

    @media (max-width: 768px) {
        .analytics-container {
            gap: 16px !important;
        }
        .analytics-header-card {
            padding: 16px 16px !important;
            gap: 14px !important;
        }
        .analytics-header-title {
            font-size: 20px !important;
        }
        .analytics-header-actions {
            width: 100% !important;
            display: grid !important;
            grid-template-columns: 1fr 1fr auto !important;
            gap: 8px !important;
        }
        .analytics-header-actions .btn-outline-neutral,
        .analytics-header-actions .btn-orange-primary {
            justify-content: center !important;
            padding: 8px 12px !important;
            font-size: 12.5px !important;
            text-align: center !important;
        }
        .analytics-timeframe-bar {
            padding-top: 12px !important;
            flex-direction: column !important;
            align-items: flex-start !important;
            gap: 8px !important;
        }
        .analytics-timeframe-scroll {
            flex-wrap: nowrap !important;
            overflow-x: auto !important;
            overflow-y: hidden !important;
            -webkit-overflow-scrolling: touch !important;
            touch-action: pan-x !important;
            scrollbar-width: none !important;
            -ms-overflow-style: none !important;
            padding: 2px 2px 6px 2px !important;
            cursor: grab;
        }
        .analytics-timeframe-scroll::-webkit-scrollbar {
            display: none !important;
        }
        .trend-chart-card {
            padding: 16px 16px !important;
        }
        .trend-chart-container {
            height: 280px !important;
        }
        .breakdown-card {
            padding: 16px 16px !important;
        }
        .leaderboard-header {
            padding: 16px 16px !important;
        }
    }

    @media (max-width: 580px) {
        .analytics-kpi-grid {
            grid-template-columns: 1fr !important;
            gap: 12px !important;
        }
        .kpi-premium-card {
            padding: 16px 16px !important;
        }
        .kpi-value-text {
            font-size: 23px !important;
        }
        .analytics-header-actions {
            grid-template-columns: 1fr auto !important;
        }
        .analytics-header-actions .btn-export-full {
            grid-column: 1 / -1 !important;
            width: 100% !important;
        }
        .analytics-sync-bar {
            flex-direction: column !important;
            align-items: flex-start !important;
            gap: 10px !important;
        }
        .analytics-sync-actions {
            width: 100% !important;
            justify-content: space-between !important;
        }
        .trend-chart-header {
            flex-direction: column !important;
            align-items: flex-start !important;
            gap: 8px !important;
        }
        .trend-chart-legend {
            gap: 12px !important;
            font-size: 11px !important;
        }
        .trend-chart-container {
            height: 250px !important;
        }
        .leaderboard-header {
            flex-direction: column !important;
            align-items: flex-start !important;
            gap: 12px !important;
        }
        .leaderboard-header-btn {
            width: 100% !important;
            justify-content: center !important;
            text-align: center !important;
        }
    }

    @media (max-width: 380px) {
        .analytics-header-card,
        .trend-chart-card,
        .breakdown-card,
        .leaderboard-header {
            padding: 14px 12px !important;
        }
        .kpi-value-text {
            font-size: 21px !important;
        }
        .breakdown-footer {
            flex-direction: column !important;
            gap: 6px !important;
            align-items: flex-start !important;
        }
    }
</style>

<div class="analytics-container">

    <!-- ── 1. HEADER & CONTROLS ── -->
    <div class="analytics-header-card">
        <div class="analytics-header-top">
            <div class="analytics-header-info">
                <!-- Orangish Live Telemetry Badge -->
                <div style="display:inline-flex;align-items:center;gap:7px;padding:5px 12px;border-radius:9999px;background:#FFF7ED;border:1px solid #FFEDD5;color:#EA580C;font-size:11px;font-weight:700;text-transform:uppercase;margin-bottom:8px;letter-spacing:0.04em;">
                    <span class="telemetry-beacon"></span>
                    Live Production Telemetry
                </div>
                <h1 class="analytics-header-title">
                    Store Analytics &amp; Insights
                </h1>
                <p class="analytics-header-subtitle">
                    Holistic performance intelligence, transaction distributions, and category revenue drivers.
                </p>
            </div>
            
            <div class="analytics-header-actions">
                <a href="/admin/dashboard" class="btn-outline-neutral">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    <span>Dashboard</span>
                </a>
                <a href="/admin/reports/export?type=revenue" class="btn-orange-primary btn-export-full">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    <span>Export Revenue CSV</span>
                </a>
                <button type="button" onclick="window.location.reload()" title="Refresh telemetry" class="btn-outline-neutral" style="padding:8px 12px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
                </button>
            </div>
        </div>

        <!-- Time Range Filter Toolbar (Clean Touch/Scrollable Pills) -->
        <div class="analytics-timeframe-bar">
            <span class="analytics-timeframe-label">Timeframe:</span>
            <div class="analytics-timeframe-scroll" id="analyticsTimeframeScroll">
                <?php
                $periods = [
                    'all' => 'All Time',
                    'today' => 'Today',
                    'yesterday' => 'Yesterday',
                    '7d' => 'Last 7 Days',
                    '30d' => 'Last 30 Days',
                    '90d' => 'Last 90 Days',
                    'year' => 'This Year',
                ];
                foreach ($periods as $pKey => $pLabel):
                    $isActive = ($activePeriod === $pKey);
                ?>
                    <a href="/admin/analytics?period=<?= $pKey ?>" class="period-pill <?= $isActive ? 'active' : '' ?>">
                        <?= $pLabel ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Real-Time Data Sync Header & Controls (Matching Dashboard Style) -->
    <div class="analytics-sync-bar">
        <div class="analytics-sync-title-group">
            <h2 style="font-size: 15.5px; font-weight: 800; color: #0F172A; letter-spacing: -0.01em; margin: 0;">
                Live Store Performance
            </h2>
            <span style="display: inline-flex; align-items: center; gap: 6px; background: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; padding: 3px 10px; border-radius: 9999px; font-size: 11px; font-weight: 700; letter-spacing: 0.02em;">
                <span style="width: 7px; height: 7px; border-radius: 50%; background: #10B981; box-shadow: 0 0 6px #10B981; display: inline-block;"></span>
                Live DB Sync
            </span>
        </div>
        <div class="analytics-sync-actions">
            <span style="font-size: 12px; color: #64748B; font-weight: 500;">
                Synced just now
            </span>
            <button type="button" onclick="window.location.reload()" style="background: #FFFFFF; border: 1px solid #CBD5E1; color: #334155; padding: 6px 14px; border-radius: 8px; font-size: 12px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.15s ease; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);" onmouseover="this.style.background='#F8FAFC'; this.style.borderColor='#94A3B8';" onmouseout="this.style.background='#FFFFFF'; this.style.borderColor='#CBD5E1';">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21.5 2v6h-6M2.5 22v-6h6M2 11.5a10 10 0 0 1 18.8-4.3M22 12.5a10 10 0 0 1-18.8 4.2"/></svg>
                <span>Sync Now</span>
            </button>
        </div>
    </div>

    <!-- ── 2. 4 CORE KPI SUMMARY CARDS (MATCHING DASHBOARD LIVE PERFORMANCE CARDS DESIGN & UI) ── -->
    <div class="analytics-kpi-grid">
        
        <!-- Card 1: Gross Revenue -->
        <div class="kpi-premium-card" style="border-top: 3.5px solid #10B981;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 28px -5px rgba(16, 185, 129, 0.15)'; this.style.borderColor='#A7F3D0'; this.style.borderTopColor='#10B981';" onmouseout="this.style.transform='none'; this.style.boxShadow='0 1px 3px rgba(15, 23, 42, 0.04)'; this.style.borderColor='#E2E8F0'; this.style.borderTopColor='#10B981';">
            <div>
                <div class="kpi-card-header">
                    <span class="kpi-title-text">Total Net Revenue</span>
                    <div class="kpi-icon-box" style="background: #ECFDF5; color: #059669; border: 1px solid #A7F3D0; font-size: 20px; font-weight: 800; box-shadow: 0 2px 6px rgba(16, 185, 129, 0.12);">৳</div>
                </div>
                <div class="kpi-value-text">
                    ৳ <?= number_format($totalRevenue, 2) ?>
                </div>
            </div>
            <div class="kpi-footer-row">
                <span>Gross subtotal:</span>
                <span style="color: #059669; font-weight: 700; background: #ECFDF5; border: 1px solid #A7F3D0; padding: 2px 7px; border-radius: 5px;">৳ <?= number_format($grossSubtotal, 2) ?></span>
            </div>
        </div>

        <!-- Card 2: Total Orders -->
        <div class="kpi-premium-card" style="border-top: 3.5px solid #EA580C;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 28px -5px rgba(234, 88, 12, 0.15)'; this.style.borderColor='#FFEDD5'; this.style.borderTopColor='#EA580C';" onmouseout="this.style.transform='none'; this.style.boxShadow='0 1px 3px rgba(15, 23, 42, 0.04)'; this.style.borderColor='#E2E8F0'; this.style.borderTopColor='#EA580C';">
            <div>
                <div class="kpi-card-header">
                    <span class="kpi-title-text">Total Orders</span>
                    <div class="kpi-icon-box" style="background: #FFF7ED; color: #EA580C; border: 1px solid #FFEDD5; box-shadow: 0 2px 6px rgba(234, 88, 12, 0.12);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                    </div>
                </div>
                <div class="kpi-value-text">
                    <?= number_format($totalOrders) ?>
                </div>
            </div>
            <div class="kpi-footer-row">
                <span>Order flow:</span>
                <span style="color: #EA580C; font-weight: 700; background: #FFF7ED; border: 1px solid #FFEDD5; padding: 2px 7px; border-radius: 5px;"><?= $totalOrders > 0 ? 'Active Volume' : 'Ready' ?></span>
            </div>
        </div>

        <!-- Card 3: Avg. Order Value (AOV) -->
        <div class="kpi-premium-card" style="border-top: 3.5px solid #7C3AED;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 28px -5px rgba(124, 58, 237, 0.15)'; this.style.borderColor='#DDD6FE'; this.style.borderTopColor='#7C3AED';" onmouseout="this.style.transform='none'; this.style.boxShadow='0 1px 3px rgba(15, 23, 42, 0.04)'; this.style.borderColor='#E2E8F0'; this.style.borderTopColor='#7C3AED';">
            <div>
                <div class="kpi-card-header">
                    <span class="kpi-title-text">Avg. Order Value (AOV)</span>
                    <div class="kpi-icon-box" style="background: #F5F3FF; color: #7C3AED; border: 1px solid #DDD6FE; box-shadow: 0 2px 6px rgba(124, 58, 237, 0.12);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline><polyline points="17 6 23 6 23 12"></polyline></svg>
                    </div>
                </div>
                <div class="kpi-value-text">
                    ৳ <?= number_format($avgOrderValue, 2) ?>
                </div>
            </div>
            <div class="kpi-footer-row">
                <span>Per transaction:</span>
                <span style="color: #7C3AED; font-weight: 700; background: #F5F3FF; border: 1px solid #DDD6FE; padding: 2px 7px; border-radius: 5px;">৳ <?= number_format($avgOrderValue, 0) ?></span>
            </div>
        </div>

        <!-- Card 4: Hardware Units Sold -->
        <div class="kpi-premium-card" style="border-top: 3.5px solid #F59E0B;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 28px -5px rgba(245, 158, 11, 0.15)'; this.style.borderColor='#FDE68A'; this.style.borderTopColor='#F59E0B';" onmouseout="this.style.transform='none'; this.style.boxShadow='0 1px 3px rgba(15, 23, 42, 0.04)'; this.style.borderColor='#E2E8F0'; this.style.borderTopColor='#F59E0B';">
            <div>
                <div class="kpi-card-header">
                    <span class="kpi-title-text">Units Dispatched</span>
                    <div class="kpi-icon-box" style="background: #FEF3C7; color: #D97706; border: 1px solid #FDE68A; box-shadow: 0 2px 6px rgba(217, 119, 6, 0.12);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                    </div>
                </div>
                <div class="kpi-value-text">
                    <?= number_format($totalUnitsSold) ?> <span style="font-size: 15px; font-weight: 600; color: #94A3B8;">pcs</span>
                </div>
            </div>
            <div class="kpi-footer-row">
                <span>Volume dispatched:</span>
                <span style="color: #D97706; font-weight: 700; background: #FFFBEB; border: 1px solid #FDE68A; padding: 2px 7px; border-radius: 5px;"><?= number_format($totalUnitsSold) ?> items</span>
            </div>
        </div>

    </div>

    <!-- ── 3. REVENUE & ORDERS TREND (ORANGE BAR & DEEP SLATE CONTRAST LINE) ── -->
    <div class="trend-chart-card">
        <div class="trend-chart-header">
            <div style="display:flex;align-items:center;gap:8px;">
                <div style="width:32px;height:32px;border-radius:8px;background:#FFF7ED;border:1px solid #FFEDD5;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#EA580C" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 20V10M12 20V4M6 20v-6"/>
                    </svg>
                </div>
                <h2 style="font-size:16px;font-weight:800;color:#0F172A;margin:0;letter-spacing:-0.01em;">
                    Revenue &amp; Orders Trend
                </h2>
            </div>
            <div style="font-size:12px;font-weight:600;color:#64748B;background:#F8FAFC;border:1px solid #E2E8F0;padding:4px 10px;border-radius:6px;white-space:nowrap;">
                <?= htmlspecialchars($dateRangeDisplay) ?>
            </div>
        </div>

        <!-- Chart Legend with Brand Orange & Deep Slate -->
        <div class="trend-chart-legend">
            <div style="display:inline-flex;align-items:center;gap:8px;font-size:12px;font-weight:700;color:#334155;">
                <span style="display:inline-block;width:14px;height:14px;border-radius:3px;background:linear-gradient(135deg, #F97316 0%, #EA580C 100%);box-shadow:0 1px 3px rgba(234,88,12,0.3);flex-shrink:0;"></span>
                <span>Revenue (৳)</span>
            </div>
            <div style="display:inline-flex;align-items:center;gap:8px;font-size:12px;font-weight:700;color:#334155;">
                <span style="display:inline-block;width:12px;height:12px;border:2.5px solid #0F172A;border-radius:3px;background:#FFFFFF;flex-shrink:0;"></span>
                <span>Orders Count</span>
            </div>
        </div>

        <!-- Canvas Container -->
        <div class="trend-chart-container">
            <canvas id="revenueTrendCanvas"></canvas>
        </div>
    </div>

    <!-- ── 4. MIDDLE BREAKDOWN: PAYMENT METHODS & DELIVERY ZONES ── -->
    <div class="middle-breakdown-grid">

        <!-- Left: Revenue by Payment Method -->
        <div class="breakdown-card">
            <div>
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:18px;">
                    <div style="width:30px;height:30px;border-radius:8px;background:#FFF7ED;border:1px solid #FFEDD5;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#EA580C" stroke-width="2.2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                    </div>
                    <h3 style="font-size:15px;font-weight:800;color:#0F172A;margin:0;">Revenue by Payment Method</h3>
                </div>

                <div style="display:flex;flex-direction:column;gap:18px;">
                    <!-- Cash on Delivery (COD) -->
                    <div>
                        <div class="breakdown-row-header">
                            <span style="color:#0F172A;">Cash on delivery (COD) <span style="font-weight:500;color:#64748B;">(<?= number_format($codData['count']) ?> orders)</span></span>
                            <span style="color:#0F172A;">৳<?= number_format($codData['amount'], 2) ?> <span style="color:#EA580C;font-weight:700;">(<?= $codData['percentage'] ?>%)</span></span>
                        </div>
                        <div style="height:8px;background:#F1F5F9;border-radius:9999px;overflow:hidden;">
                            <div style="height:100%;width:<?= $codData['percentage'] ?>%;background:linear-gradient(90deg, #FB923C, #EA580C);border-radius:9999px;transition:width 0.4s;"></div>
                        </div>
                    </div>

                    <!-- Online Payment (ZiniPay / bKash) -->
                    <div>
                        <div class="breakdown-row-header">
                            <span style="color:#0F172A;">ONLINE (ZiniPay / bKash) <span style="font-weight:500;color:#64748B;">(<?= number_format($zinipayData['count']) ?> orders)</span></span>
                            <span style="color:#0F172A;">৳<?= number_format($zinipayData['amount'], 2) ?> <span style="color:#7C3AED;font-weight:700;">(<?= $zinipayData['percentage'] ?>%)</span></span>
                        </div>
                        <div style="height:8px;background:#F1F5F9;border-radius:9999px;overflow:hidden;">
                            <div style="height:100%;width:<?= $zinipayData['percentage'] ?>%;background:linear-gradient(90deg, #A855F7, #7C3AED);border-radius:9999px;transition:width 0.4s;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="breakdown-footer">
                <span>Total Payment Inflow: <strong style="color:#0F172A;">৳<?= number_format($totalRevenue, 2) ?></strong></span>
                <span>Active Channels: <strong style="color:#EA580C;">2 Gateways</strong></span>
            </div>
        </div>

        <!-- Right: Orders by Delivery Zone -->
        <div class="breakdown-card">
            <div>
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:18px;">
                    <div style="width:30px;height:30px;border-radius:8px;background:#FFF7ED;border:1px solid #FFEDD5;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#EA580C" stroke-width="2.2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    </div>
                    <h3 style="font-size:15px;font-weight:800;color:#0F172A;margin:0;">Orders by Delivery Zone</h3>
                </div>

                <div style="display:flex;flex-direction:column;gap:18px;">
                    <?php if (empty($deliveryZones)): ?>
                        <div>
                            <div class="breakdown-row-header">
                                <span style="color:#0F172A;">Inside Dhaka Metro <span style="font-weight:500;color:#64748B;">(<?= $totalOrders ?> orders)</span></span>
                                <span style="color:#0F172A;">৳<?= number_format($totalRevenue, 2) ?> <span style="color:#EA580C;font-weight:700;">(100%)</span></span>
                            </div>
                            <div style="height:8px;background:#F1F5F9;border-radius:9999px;overflow:hidden;">
                                <div style="height:100%;width:100%;background:linear-gradient(90deg, #FB923C, #EA580C);border-radius:9999px;"></div>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php
                        $zoneColors = ['#EA580C', '#F97316', '#FB923C', '#F59E0B', '#10B981', '#8B5CF6'];
                        $zIdx = 0;
                        foreach ($deliveryZones as $zone):
                            $zColor = $zoneColors[$zIdx % count($zoneColors)];
                            $zIdx++;
                        ?>
                            <div>
                                <div class="breakdown-row-header">
                                    <span style="color:#0F172A;"><?= View::e($zone['zone_name']) ?> <span style="font-weight:500;color:#64748B;">(<?= number_format($zone['order_count']) ?> orders)</span></span>
                                    <span style="color:#0F172A;">৳<?= number_format($zone['total_revenue'], 2) ?> <span style="color:#EA580C;font-weight:700;">(<?= $zone['percentage'] ?>%)</span></span>
                                </div>
                                <div style="height:8px;background:#F1F5F9;border-radius:9999px;overflow:hidden;">
                                    <div style="height:100%;width:<?= $zone['percentage'] ?>%;background:<?= $zColor ?>;border-radius:9999px;transition:width 0.4s;"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="breakdown-footer">
                <span>Delivery Coverage: <strong style="color:#0F172A;">All Bangladesh Districts</strong></span>
                <span>Fulfilled Orders: <strong style="color:#EA580C;"><?= number_format($totalOrders) ?></strong></span>
            </div>
        </div>

    </div>

    <!-- ── 5. TOP PERFORMER CATEGORY (TOP 5 MOST SELLING CATEGORIES FROM DB) ── -->
    <div class="leaderboard-card">
        <div class="leaderboard-header">
            <div>
                <div style="display:inline-flex;align-items:center;gap:6px;padding:3px 10px;border-radius:9999px;background:#FFF7ED;border:1px solid #FFEDD5;color:#EA580C;font-size:11px;font-weight:800;text-transform:uppercase;margin-bottom:6px;">
                    <span>🏆</span> Top 5 Most Selling Categories
                </div>
                <h2 style="font-size:18px;font-weight:800;color:#0F172A;margin:0 0 2px;">
                    Top Performer Category Leaderboard
                </h2>
                <p style="font-size:12px;color:#64748B;margin:0;">
                    Ranked dynamically by total units sold and gross revenue from database records.
                </p>
            </div>
            <a href="<?= url('/admin/categories') ?>" class="btn-outline-neutral leaderboard-header-btn" style="font-size:12px;font-weight:700;">
                <span>Manage Categories &rarr;</span>
            </a>
        </div>

        <?php if (empty($topCategories)): ?>
            <div style="text-align:center;padding:56px 20px;color:#64748B;">
                <div style="font-size:36px;margin-bottom:10px;opacity:0.5;">📂</div>
                <div style="font-weight:700;font-size:16px;color:#0F172A;margin-bottom:4px;">No Category Sales Recorded</div>
                <p style="font-size:13px;margin:0;">Top selling categories will automatically update as customer orders are fulfilled.</p>
            </div>
        <?php else: ?>
            <div class="analytics-table-container" id="analyticsTableContainer">
                <table class="analytics-table">
                    <thead style="background:#F8FAFC;">
                        <tr>
                            <th style="padding:12px 18px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #E2E8F0;width:70px;">Rank</th>
                            <th style="padding:12px 18px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #E2E8F0;">Category Name</th>
                            <th style="padding:12px 18px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #E2E8F0;">Catalog Hardware</th>
                            <th style="padding:12px 18px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #E2E8F0;">Units Sold</th>
                            <th style="padding:12px 18px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #E2E8F0;">Total Revenue</th>
                            <th style="padding:12px 18px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #E2E8F0;">Orders</th>
                            <th style="padding:12px 18px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #E2E8F0;width:160px;">Revenue Share</th>
                            <th style="padding:12px 18px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #E2E8F0;">Performance Tier</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $rank = 1;
                        $rankBadges = [
                            1 => ['bg' => '#FEF3C7', 'color' => '#B45309', 'label' => '🥇 #1'],
                            2 => ['bg' => '#F1F5F9', 'color' => '#475569', 'label' => '🥈 #2'],
                            3 => ['bg' => '#FFEDD5', 'color' => '#C2410C', 'label' => '🥉 #3'],
                        ];

                        foreach ($topCategories as $cat):
                            $catRevenue = (float) ($cat['total_revenue'] ?? 0);
                            $catUnits   = (int)   ($cat['total_units_sold'] ?? 0);
                            $catOrders  = (int)   ($cat['total_orders'] ?? 0);
                            $share = $totalRevenue > 0 
                                ? round(($catRevenue / $totalRevenue) * 100, 1) 
                                : ($catUnits > 0 && $totalUnitsSold > 0 ? round(($catUnits / $totalUnitsSold) * 100, 1) : 0);
                            $badge = $rankBadges[$rank] ?? ['bg' => '#F1F5F9', 'color' => '#64748B', 'label' => '#' . $rank];
                        ?>
                            <tr class="leaderboard-row">
                                <td style="padding:16px 18px;">
                                    <span style="display:inline-block;padding:4px 8px;border-radius:6px;font-size:11px;font-weight:800;background:<?= $badge['bg'] ?>;color:<?= $badge['color'] ?>;">
                                        <?= $badge['label'] ?>
                                    </span>
                                </td>
                                <td style="padding:16px 18px;">
                                    <div style="font-weight:800;color:#0F172A;font-size:14px;">
                                        <a href="/admin/products?category_id=<?= (int)$cat['id'] ?>" class="cat-table-link">
                                            <?= View::e($cat['name']) ?>
                                        </a>
                                    </div>
                                    <div style="font-size:11px;color:#64748B;">Slug: <?= View::e($cat['slug'] ?? 'cat-' . $cat['id']) ?></div>
                                </td>
                                <td style="padding:16px 18px;color:#64748B;font-weight:600;">
                                    <?= (int) ($cat['product_count'] ?? 0) ?> active items
                                </td>
                                <td style="padding:16px 18px;">
                                    <span style="font-weight:800;color:#EA580C;font-size:14px;">
                                        <?= number_format($catUnits) ?> pcs
                                    </span>
                                </td>
                                <td style="padding:16px 18px;">
                                    <span style="font-weight:800;color:#059669;font-size:14px;">
                                        ৳<?= number_format($catRevenue, 2) ?>
                                    </span>
                                </td>
                                <td style="padding:16px 18px;color:#0F172A;font-weight:600;">
                                    <?= number_format($catOrders) ?>
                                </td>
                                <td style="padding:16px 18px;">
                                    <div style="display:flex;align-items:center;gap:8px;">
                                        <div style="flex:1;height:7px;background:#F1F5F9;border-radius:9999px;overflow:hidden;border:1px solid #E2E8F0;">
                                            <div style="width:<?= min(100, $share) ?>%;height:100%;background:linear-gradient(90deg, #EA580C, #10B981);border-radius:9999px;"></div>
                                        </div>
                                        <span style="font-size:12px;font-weight:700;color:#0F172A;min-width:38px;"><?= $share ?>%</span>
                                    </div>
                                </td>
                                <td style="padding:16px 18px;">
                                    <?php if ($rank === 1 && $catUnits > 0): ?>
                                        <span style="display:inline-flex;align-items:center;gap:4px;padding:4px 10px;border-radius:9999px;font-size:11px;font-weight:800;background:#DCFCE7;color:#15803D;">
                                            👑 Market Leader
                                        </span>
                                    <?php elseif ($catUnits > 0): ?>
                                        <span style="display:inline-flex;align-items:center;gap:4px;padding:4px 10px;border-radius:9999px;font-size:11px;font-weight:700;background:#FFF7ED;color:#EA580C;border:1px solid #FFEDD5;">
                                            🔥 High Demand
                                        </span>
                                    <?php else: ?>
                                        <span style="display:inline-flex;align-items:center;gap:4px;padding:4px 10px;border-radius:9999px;font-size:11px;font-weight:600;background:#F8FAFC;color:#64748B;border:1px solid #E2E8F0;">
                                            📦 Catalog Ready
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php $rank++; endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

</div>

<!-- ── 6. CHART.JS CLIENT INITIALIZATION (BRAND ORANGE & DEEP SLATE CONTRAST) ── -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Attach touch & mouse drag scroll to horizontal containers
    function attachDragScroll(element) {
        if (!element) return;
        let isDown = false;
        let startX = 0;
        let scrollLeft = 0;

        element.addEventListener('mousedown', function(e) {
            isDown = true;
            startX = e.pageX - element.offsetLeft;
            scrollLeft = element.scrollLeft;
        });
        element.addEventListener('mouseleave', function() { isDown = false; });
        element.addEventListener('mouseup', function() { isDown = false; });
        element.addEventListener('mousemove', function(e) {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - element.offsetLeft;
            const walk = (x - startX) * 1.5;
            element.scrollLeft = scrollLeft - walk;
        });
    }

    attachDragScroll(document.getElementById('analyticsTimeframeScroll'));
    attachDragScroll(document.getElementById('analyticsTableContainer'));

    const trendCtx = document.getElementById('revenueTrendCanvas');
    if (!trendCtx || typeof Chart === 'undefined') return;

    const trendData = <?= json_encode($salesTrend) ?>;
    
    let labels = [];
    let revenues = [];
    let orders = [];

    if (trendData && trendData.length > 1) {
        trendData.forEach(item => {
            const d = new Date(item.sale_date + 'T00:00:00');
            const formatted = d.toLocaleDateString('en-GB', { day: '2-digit', month: 'short' });
            labels.push(formatted);
            revenues.push(parseFloat(item.day_revenue || 0));
            orders.push(parseInt(item.orders_count || 0));
        });
    } else if (trendData && trendData.length === 1) {
        const single = trendData[0];
        const d = new Date(single.sale_date + 'T00:00:00');
        // Generate past 5 days with zero metrics so line curve and bars render beautifully
        for (let i = 5; i >= 1; i--) {
            const past = new Date(d);
            past.setDate(d.getDate() - i);
            labels.push(past.toLocaleDateString('en-GB', { day: '2-digit', month: 'short' }));
            revenues.push(0);
            orders.push(0);
        }
        labels.push(d.toLocaleDateString('en-GB', { day: '2-digit', month: 'short' }));
        revenues.push(parseFloat(single.day_revenue || 0));
        orders.push(parseInt(single.orders_count || 0));
    } else {
        const today = new Date();
        for (let i = 6; i >= 0; i--) {
            const past = new Date(today);
            past.setDate(today.getDate() - i);
            labels.push(past.toLocaleDateString('en-GB', { day: '2-digit', month: 'short' }));
            revenues.push(0);
            orders.push(0);
        }
    }

    new Chart(trendCtx, {
        data: {
            labels: labels,
            datasets: [
                {
                    type: 'bar',
                    label: 'Revenue (৳)',
                    data: revenues,
                    backgroundColor: '#EA580C',
                    hoverBackgroundColor: '#C2410C',
                    borderRadius: 6,
                    barPercentage: 0.45,
                    categoryPercentage: 0.7,
                    yAxisID: 'y',
                    order: 2
                },
                {
                    type: 'line',
                    label: 'Orders Count',
                    data: orders,
                    borderColor: '#0F172A',
                    backgroundColor: '#0F172A',
                    borderWidth: 2.5,
                    tension: 0.35,
                    fill: false,
                    pointBackgroundColor: '#0F172A',
                    pointBorderColor: '#FFFFFF',
                    pointBorderWidth: 2,
                    pointRadius: 5.5,
                    pointHoverRadius: 7.5,
                    yAxisID: 'y1',
                    order: 1
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: {
                        font: { size: 11, weight: '600' },
                        color: '#64748B'
                    }
                },
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    grid: {
                        color: 'rgba(226, 232, 240, 0.7)',
                        drawBorder: false
                    },
                    ticks: {
                        font: { size: 11 },
                        color: '#64748B',
                        callback: function(val) {
                            return '৳' + val.toLocaleString();
                        }
                    },
                    title: {
                        display: true,
                        text: 'Revenue (৳)',
                        color: '#EA580C',
                        font: { size: 11, weight: '700' }
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    grid: { drawOnChartArea: false },
                    ticks: {
                        font: { size: 11 },
                        color: '#64748B',
                        stepSize: 1,
                        precision: 0
                    },
                    title: {
                        display: true,
                        text: 'Orders',
                        color: '#0F172A',
                        font: { size: 11, weight: '700' }
                    }
                }
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0F172A',
                    titleFont: { size: 12, weight: 'bold' },
                    bodyFont: { size: 12 },
                    padding: 12,
                    cornerRadius: 8,
                    borderColor: 'rgba(234, 88, 12, 0.3)',
                    borderWidth: 1,
                    callbacks: {
                        label: function(context) {
                            if (context.dataset.label === 'Revenue (৳)') {
                                return 'Revenue: ৳' + context.parsed.y.toLocaleString(undefined, {minimumFractionDigits: 2});
                            }
                            return 'Orders: ' + context.parsed.y + ' orders';
                        }
                    }
                }
            }
        }
    });
});
</script>
