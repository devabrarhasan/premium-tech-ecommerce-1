<?php
/**
 * Admin Reviews Moderation View
 * Modern, High-Contrast Executive Light Design System
 * 
 * @var array $reviews
 * @var int $total
 * @var int $currentPage
 * @var int $totalPages
 * @var int $perPage
 * @var array $tabCounts
 * @var array $kpis
 * @var array $filters
 * @var string $pageTitle
 */
use App\Core\View;
use App\Core\Session;
use App\Core\Security\Csrf;

$currentStatus = $filters['status'] ?? 'all';
$currentRating = $filters['rating'] ?? 'all';
$currentSort = $filters['sort'] ?? 'newest';
?>

<div style="max-width: 1400px; margin: 0 auto; padding-bottom: 60px;">

    <!-- 1. Header Section -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <div>
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 4px;">
                <h1 style="font-size: 24px; font-weight: 800; color: #0F172A; letter-spacing: -0.025em; margin: 0;">
                    Reviews Moderation
                </h1>
                <span id="reviews-total-badge" style="background: #FFF7ED; color: #EA580C; border: 1px solid #FFEDD5; font-size: 12px; font-weight: 700; padding: 2px 10px; border-radius: 9999px;">
                    <?= number_format($kpis['total_reviews'] ?? $total) ?> Total
                </span>
            </div>
            <p style="font-size: 13.5px; color: #64748B; margin: 0;">
                Curate customer feedback, moderate social proof, and manage verified ratings for your store.
            </p>
        </div>

        <div style="display: flex; gap: 10px; align-items: center;">
            <a href="<?= url('/admin/reviews') ?>" style="background: #FFFFFF; border: 1px solid #CBD5E1; color: #334155; padding: 9px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05); transition: all 0.15s ease;" onmouseover="this.style.background='#F8FAFC'; this.style.borderColor='#94A3B8';" onmouseout="this.style.background='#FFFFFF'; this.style.borderColor='#CBD5E1';">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"/></svg>
                <span>Refresh</span>
            </a>
        </div>
    </div>

    <!-- Flash Alerts -->
    <?php if ($msg = Session::getFlash('success')): ?>
        <div style="background: #ECFDF5; border: 1px solid #A7F3D0; color: #059669; padding: 12px 16px; border-radius: 10px; font-size: 13.5px; margin-bottom: 22px; display: flex; align-items: center; gap: 10px; font-weight: 600; box-shadow: 0 1px 2px rgba(16, 185, 129, 0.05);">
            <span style="font-size: 16px;">✓</span> <?= View::e($msg) ?>
        </div>
    <?php endif; ?>

    <?php if ($msg = Session::getFlash('info')): ?>
        <div style="background: #FFF7ED; border: 1px solid #FFEDD5; color: #EA580C; padding: 12px 16px; border-radius: 10px; font-size: 13.5px; margin-bottom: 22px; display: flex; align-items: center; gap: 10px; font-weight: 600; box-shadow: 0 1px 2px rgba(234, 88, 12, 0.05);">
            <span style="font-size: 16px;">ℹ</span> <?= View::e($msg) ?>
        </div>
    <?php endif; ?>

    <?php if ($msg = Session::getFlash('error')): ?>
        <div style="background: #FEF2F2; border: 1px solid #FECACA; color: #DC2626; padding: 12px 16px; border-radius: 10px; font-size: 13.5px; margin-bottom: 22px; display: flex; align-items: center; gap: 10px; font-weight: 600; box-shadow: 0 1px 2px rgba(239, 68, 68, 0.05);">
            <span style="font-size: 16px;">⚠️</span> <?= View::e($msg) ?>
        </div>
    <?php endif; ?>

    <style>
    /* Scoped High-Contrast Styles for Reviews Page */
    .kpi-cards-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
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
    .btn-act-print {
        color: #475569;
        border-color: #CBD5E1;
        background: #F8FAFC;
    }
    .btn-act-print:hover {
        background: #0F172A;
        border-color: #0F172A;
        color: #FFFFFF;
    }
    .btn-act-del {
        color: #EF4444;
        border-color: #FECACA;
        background: #FEF2F2;
    }
    .btn-act-del:hover {
        background: #EF4444;
        border-color: #EF4444;
        color: #FFFFFF;
    }

    /* Empty State (Customers & Promotions Page Style) */
    .empty-state-cell {
        padding: 56px 20px;
        text-align: center;
    }
    .empty-box {
        display: flex;
        flex-direction: column;
        align-items: center;
        max-width: 420px;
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
        line-height: 1.45;
        margin-bottom: 16px;
    }
    .btn-clear-empty {
        background: #F1F5F9;
        border: 1px solid #E2E8F0;
        color: #334155;
        padding: 7px 16px;
        border-radius: 7px;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s ease;
    }
    .btn-clear-empty:hover {
        background: #FFF7ED;
        color: #EA580C;
        border-color: #FFEDD5;
    }

    /* Status Tabs (Orders Page Orange Theme - 1st Screenshot) */
    .review-tab-item {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 14px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        color: #64748B;
        text-decoration: none;
        background: transparent;
        transition: all 0.15s ease;
        border: 1px solid transparent;
        white-space: nowrap;
    }
    .review-tab-item:hover {
        color: #0F172A;
        background: #F1F5F9;
    }
    .review-tab-item.active {
        color: #EA580C !important;
        background: #FFF7ED !important;
        border-color: #FFEDD5 !important;
        font-weight: 700 !important;
        box-shadow: none !important;
    }
    .tab-counter {
        background: #E2E8F0;
        color: #475569;
        font-size: 11px;
        font-weight: 700;
        padding: 1px 7px;
        border-radius: 9999px;
        transition: all 0.15s;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        line-height: 1.4;
    }
    .review-tab-item.active .tab-counter {
        background: #EA580C !important;
        color: #FFFFFF !important;
    }

    /* Status Pills */
    .status-badge {
        font-size: 11.5px;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 9999px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        width: fit-content;
        letter-spacing: 0.02em;
    }
    .status-badge.status-approved {
        background: #ECFDF5;
        color: #059669;
        border: 1px solid #A7F3D0;
    }
    .status-badge.status-pending {
        background: #FFFBEB;
        color: #D97706;
        border: 1px solid #FDE68A;
    }
    .status-badge.status-rejected {
        background: #FEF2F2;
        color: #DC2626;
        border: 1px solid #FECACA;
    }

    /* Review Text */
    .review-text-quote {
        font-size: 13px;
        color: #334155;
        line-height: 1.5;
        background: #F8FAFC;
        border-left: 3px solid #CBD5E1;
        padding: 8px 12px;
        border-radius: 0 8px 8px 0;
        margin-top: 4px;
        word-break: break-word;
    }

    /* Filter Search Box (Orders Page Style) */
    .filter-search-box {
        position: relative;
        display: flex;
        align-items: center;
        width: 100%;
    }
    .filter-search-box .search-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        pointer-events: none;
        color: #94A3B8;
        z-index: 2;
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
        background: #FFFFFF;
        box-shadow: 0 0 0 3.5px rgba(249, 115, 22, 0.16);
    }
    .filter-search-box input::placeholder {
        color: #94A3B8;
    }

    /* Premium Filter Dropdowns */
    .filter-select {
        width: 100%;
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

    /* Search clear & live spinner */
    .search-clear-btn {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        background: #E2E8F0;
        color: #475569;
        border: none;
        width: 19px;
        height: 19px;
        border-radius: 50%;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        line-height: 1;
        font-weight: 700;
        transition: all 0.15s ease;
        padding: 0;
        z-index: 2;
    }
    .search-clear-btn:hover {
        background: #CBD5E1;
        color: #0F172A;
    }
    .search-live-indicator {
        position: absolute;
        right: 32px;
        top: 50%;
        transform: translateY(-50%);
        width: 14px;
        height: 14px;
        border: 2px solid #FFEDD5;
        border-top-color: #EA580C;
        border-radius: 50%;
        animation: spin 0.6s linear infinite;
        pointer-events: none;
        z-index: 2;
    }
    @keyframes spin {
        to { transform: translateY(-50%) rotate(360deg); }
    }
    #reviews-table-container {
        transition: opacity 0.15s ease;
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
        .kpi-cards-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }
    }

    /* Tablet Portrait & Large Mobile (<= 991px) */
    @media (max-width: 991px) {
        .kpi-cards-grid {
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

    /* Standard Mobile & Tablet (<= 768px) - Full Isolation Matching Dashboard & Orders */
    @media (max-width: 768px) {
        /* KPI Cards on Mobile - Single Column Layout with identical height to Dashboard & Orders cards */
        .kpi-cards-grid {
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

        /* Filter Form on Mobile */
        #reviews-filter-form {
            display: grid !important;
            grid-template-columns: 1fr 1fr !important;
            gap: 10px !important;
            width: 100% !important;
        }
        #reviews-filter-form > div:first-child {
            grid-column: 1 / -1 !important;
            width: 100% !important;
            min-width: 0 !important;
        }
        .filter-search-box input {
            height: 42px !important;
            font-size: 14px !important;
            padding-left: 34px !important;
            border-radius: 8px !important;
        }
        .filter-select {
            width: 100% !important;
            min-width: 0 !important;
            height: 42px !important;
            font-size: 13px !important;
            border-radius: 8px !important;
            box-sizing: border-box !important;
        }
        #reviews-filter-form > div:last-child {
            grid-column: 1 / -1 !important;
            width: 100% !important;
        }
        .btn-reset {
            width: 100% !important;
            height: 40px !important;
            border-radius: 8px !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            justify-content: center !important;
        }

        /* Table Container & Isolated Touch Horizontal Scrolling */
        #reviews-table-container {
            width: 100% !important;
            max-width: 100% !important;
            min-width: 0 !important;
            overflow: hidden !important;
            box-sizing: border-box !important;
            border-radius: 12px !important;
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
            display: flex !important;
        }
        .reviews-table {
            min-width: 900px !important;
        }
        .reviews-table th {
            padding: 10px 12px !important;
            font-size: 10.5px !important;
        }
        .reviews-table td {
            padding: 10px 12px !important;
            font-size: 12.5px !important;
        }
    }

    /* Compact Mobile (<= 480px) */
    @media (max-width: 480px) {
        .kpi-cards-grid {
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
        #reviews-filter-form {
            grid-template-columns: 1fr !important;
            gap: 8px !important;
        }
        .reviews-table {
            min-width: 860px !important;
        }
    }
    </style>

    <!-- 2. KPI Metric Cards (Dashboard Live Performance UI/UX Pattern) -->
    <div class="kpi-cards-grid">
        
        <!-- Card 1: Total Reviews (Orangish Theme) -->
        <div class="kpi-premium-card" style="border-top: 3.5px solid #EA580C !important; border-top-color: #EA580C !important;">
            <div>
                <div class="kpi-card-header">
                    <span class="kpi-card-label">Total Reviews</span>
                    <div class="kpi-icon-bubble" style="background: #FFF7ED; color: #EA580C; border-color: #FFEDD5; box-shadow: 0 2px 6px rgba(234, 88, 12, 0.12);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                        </svg>
                    </div>
                </div>
                <div class="card-metric-num">
                    <?= number_format($kpis['total_reviews'] ?? 0) ?>
                </div>
            </div>
            <div class="kpi-card-footer">
                <span>Feedback volume:</span>
                <span class="kpi-status-badge" style="color: #EA580C; background: #FFF7ED; border-color: #FFEDD5;">
                    All user submissions
                </span>
            </div>
        </div>

        <!-- Card 2: Pending Moderation (Amber Theme) -->
        <div class="kpi-premium-card" style="border-top: 3.5px solid #F59E0B !important; border-top-color: #F59E0B !important;">
            <div>
                <div class="kpi-card-header">
                    <span class="kpi-card-label" style="color: <?= ($kpis['pending_reviews'] ?? 0) > 0 ? '#D97706' : '#64748B' ?>;">Pending Moderation</span>
                    <div class="kpi-icon-bubble" style="background: #FFFBEB; color: #D97706; border-color: #FDE68A; box-shadow: 0 2px 6px rgba(245, 158, 11, 0.12);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                    </div>
                </div>
                <div class="card-metric-num" style="color: <?= ($kpis['pending_reviews'] ?? 0) > 0 ? '#D97706' : '#0F172A' ?>;">
                    <?= number_format($kpis['pending_reviews'] ?? 0) ?>
                </div>
            </div>
            <div class="kpi-card-footer">
                <span>Moderation queue:</span>
                <span class="kpi-status-badge" style="color: #D97706; background: #FFFBEB; border-color: #FDE68A;">
                    <?= ($kpis['pending_reviews'] ?? 0) > 0 ? 'Requires review' : 'Queue clear' ?>
                </span>
            </div>
        </div>

        <!-- Card 3: Approved Reviews (Emerald Theme) -->
        <div class="kpi-premium-card" style="border-top: 3.5px solid #10B981 !important; border-top-color: #10B981 !important;">
            <div>
                <div class="kpi-card-header">
                    <span class="kpi-card-label">Approved Reviews</span>
                    <div class="kpi-icon-bubble" style="background: #ECFDF5; color: #059669; border-color: #A7F3D0; box-shadow: 0 2px 6px rgba(16, 185, 129, 0.12);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                    </div>
                </div>
                <div class="card-metric-num" style="color: #059669;">
                    <?= number_format($kpis['approved_reviews'] ?? 0) ?>
                </div>
            </div>
            <div class="kpi-card-footer">
                <span>Storefront status:</span>
                <span class="kpi-status-badge" style="color: #059669; background: #ECFDF5; border-color: #A7F3D0;">
                    Live on storefront
                </span>
            </div>
        </div>

        <!-- Card 4: Average Store Rating (Gold Theme) -->
        <div class="kpi-premium-card" style="border-top: 3.5px solid #EAB308 !important; border-top-color: #EAB308 !important;">
            <div>
                <div class="kpi-card-header">
                    <span class="kpi-card-label">Average Store Rating</span>
                    <div class="kpi-icon-bubble" style="background: #FEF9C3; color: #CA8A04; border-color: #FDE047; box-shadow: 0 2px 6px rgba(234, 179, 8, 0.12);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="#CA8A04" stroke="#CA8A04" stroke-width="1.5">
                            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                        </svg>
                    </div>
                </div>
                <div class="card-metric-num">
                    <?= number_format((float) ($kpis['average_rating'] ?? 0.0), 1) ?> <span style="font-size: 20px; color: #EAB308;">★</span>
                </div>
            </div>
            <div class="kpi-card-footer">
                <span>Customer sentiment:</span>
                <span class="kpi-status-badge" style="color: #CA8A04; background: #FEF9C3; border-color: #FDE047;">
                    Overall satisfaction
                </span>
            </div>
        </div>

    </div>

    <!-- 3. Status Tabs Navigation (3 Tabs: All Reviews, Pending Reviews, Approved Reviews) -->
    <div id="reviews-tabs-container" style="display: flex; gap: 8px; overflow-x: auto; padding-bottom: 6px; margin-bottom: 22px; -webkit-overflow-scrolling: touch;">
        <?php
        $baseParams = $filters;
        unset($baseParams['status']);
        $makeTabUrl = function(string $status) use ($baseParams) {
            $p = array_merge($baseParams, ['status' => $status, 'page' => 1]);
            return url('/admin/reviews') . '?' . http_build_query($p);
        };
        ?>
        <a href="<?= $makeTabUrl('all') ?>" class="review-tab-item <?= $currentStatus === 'all' ? 'active' : '' ?>">
            <span>All Reviews</span>
            <span class="tab-counter"><?= (int) ($tabCounts['all'] ?? 0) ?></span>
        </a>
        <a href="<?= $makeTabUrl('pending') ?>" class="review-tab-item <?= $currentStatus === 'pending' ? 'active' : '' ?>">
            <span>Pending Reviews</span>
            <span class="tab-counter"><?= (int) ($tabCounts['pending'] ?? 0) ?></span>
        </a>
        <a href="<?= $makeTabUrl('approved') ?>" class="review-tab-item <?= $currentStatus === 'approved' ? 'active' : '' ?>">
            <span>Approved Reviews</span>
            <span class="tab-counter"><?= (int) ($tabCounts['approved'] ?? 0) ?></span>
        </a>
    </div>

    <!-- 4. Smart Search & Filter Toolbar -->
    <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 20px 22px; margin-bottom: 24px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);">
        <form id="reviews-filter-form" data-no-auto-submit="true" method="GET" action="<?= url('/admin/reviews') ?>" style="display: flex; gap: 14px; flex-wrap: wrap; align-items: flex-end;">
            <input type="hidden" name="status" value="<?= View::e($currentStatus) ?>">

            <!-- Search Field (Orders Page Style with Search Icon & Auto-Searching) -->
            <div style="flex: 1; min-width: 260px;">
                <label for="searchInput" style="display: block; font-size: 11.5px; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 8px;">
                    Search Reviews
                </label>
                <div class="filter-search-box">
                    <svg class="search-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <input
                        type="text"
                        id="searchInput"
                        name="search"
                        data-no-auto-submit="true"
                        autocomplete="off"
                        value="<?= View::e($filters['search'] ?? '') ?>"
                        placeholder="Search product name, customer name, review comment..."
                    >
                    <button type="button" id="search-clear-btn" class="search-clear-btn" style="display: none;" title="Clear search">&times;</button>
                    <span id="search-live-indicator" class="search-live-indicator" style="display: none;" title="Filtering..."></span>
                </div>
            </div>

            <!-- Star Rating Filter -->
            <div style="flex: 1; min-width: 170px;">
                <label for="ratingSelect" style="display: block; font-size: 11.5px; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 8px;">
                    Star Rating
                </label>
                <select id="ratingSelect" name="rating" data-no-auto-submit="true" class="filter-select select-narrow <?= ($currentRating !== 'all') ? 'filter-active' : '' ?>">
                    <option value="all" <?= $currentRating === 'all' ? 'selected' : '' ?>>All Ratings (1–5 ★)</option>
                    <option value="5" <?= $currentRating === '5' ? 'selected' : '' ?>>5 Stars (★★★★★)</option>
                    <option value="4" <?= $currentRating === '4' ? 'selected' : '' ?>>4 Stars (★★★★☆)</option>
                    <option value="3" <?= $currentRating === '3' ? 'selected' : '' ?>>3 Stars (★★★☆☆)</option>
                    <option value="2" <?= $currentRating === '2' ? 'selected' : '' ?>>2 Stars (★★☆☆☆)</option>
                    <option value="1" <?= $currentRating === '1' ? 'selected' : '' ?>>1 Star (★☆☆☆☆)</option>
                </select>
            </div>

            <!-- Sort By -->
            <div style="flex: 1; min-width: 170px;">
                <label for="sortSelect" style="display: block; font-size: 11.5px; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 8px;">
                    Sort Order
                </label>
                <select id="sortSelect" name="sort" data-no-auto-submit="true" class="filter-select select-narrow <?= ($currentSort !== 'newest') ? 'filter-active' : '' ?>">
                    <option value="newest" <?= $currentSort === 'newest' ? 'selected' : '' ?>>Newest First</option>
                    <option value="oldest" <?= $currentSort === 'oldest' ? 'selected' : '' ?>>Oldest First</option>
                    <option value="rating_desc" <?= $currentSort === 'rating_desc' ? 'selected' : '' ?>>Highest Rating</option>
                    <option value="rating_asc" <?= $currentSort === 'rating_asc' ? 'selected' : '' ?>>Lowest Rating</option>
                </select>
            </div>

            <!-- Filter Actions -->
            <div style="display: flex; gap: 8px; align-items: center;">
                <?php
                $hasFilters = (!empty($filters['search']) || ($filters['rating'] ?? 'all') !== 'all' || ($filters['sort'] ?? 'newest') !== 'newest' || $currentStatus !== 'all');
                ?>
                <a href="<?= url('/admin/reviews') ?>" id="filter-reset-btn" class="btn-reset" style="<?= $hasFilters ? 'display:inline-flex;' : 'display:none;' ?>">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- 5. Reviews Table Card (Bulk Action Bar Removed) -->
    <input type="hidden" id="reviewCsrfToken" value="<?= View::e(Csrf::token()) ?>">

    <div id="reviews-table-container" style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 16px; overflow: hidden; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04), 0 4px 12px rgba(15, 23, 42, 0.02); transition: opacity 0.15s ease;">
        
        <!-- Table Top Header Strip -->
        <div style="background: #F8FAFC; border-bottom: 1px solid #E2E8F0; padding: 14px 22px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px;">
            <div style="font-size: 13.5px; font-weight: 700; color: #0F172A; display: flex; align-items: center; gap: 8px;">
                <span>Customer Reviews List</span>
            </div>
            <div style="font-size: 12.5px; color: #64748B;">
                Showing <strong><?= count($reviews) ?></strong> of <strong><?= number_format($total) ?></strong> entries
            </div>
        </div>

        <!-- Touch scroll hint for mobile -->
        <div class="mobile-table-scroll-hint">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6"></polyline>
            </svg>
            <span>Swipe horizontally to view full review details</span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="9 18 15 12 9 6"></polyline>
            </svg>
        </div>

        <!-- Table Responsive Container -->
        <div class="table-wrap" style="overflow-x: auto;">
            <table class="reviews-table" style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
                <thead>
                    <tr style="background: #F8FAFC; border-bottom: 1px solid #E2E8F0;">
                        <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; text-transform: uppercase; color: #475569; letter-spacing: 0.05em; min-width: 220px;">Product</th>
                        <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; text-transform: uppercase; color: #475569; letter-spacing: 0.05em; min-width: 180px;">Reviewer</th>
                        <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; text-transform: uppercase; color: #475569; letter-spacing: 0.05em; min-width: 320px;">Rating &amp; Feedback</th>
                        <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; text-transform: uppercase; color: #475569; letter-spacing: 0.05em; min-width: 140px;">Status</th>
                        <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; text-transform: uppercase; color: #475569; letter-spacing: 0.05em; min-width: 110px;">Date</th>
                        <th style="padding: 14px 20px; font-size: 11.5px; font-weight: 700; text-transform: uppercase; color: #475569; letter-spacing: 0.05em; text-align: right; min-width: 110px;">Actions</th>
                    </tr>
                </thead>
                <tbody style="divide-y: 1px solid #F1F5F9;">
                    <?php if (empty($reviews)): ?>
                        <?php $hasFilterActive = (!empty($filters['search']) || ($filters['rating'] ?? 'all') !== 'all' || $currentStatus !== 'all'); ?>
                        <tr>
                            <td colspan="6" class="empty-state-cell">
                                <div class="empty-box">
                                    <div class="empty-icon-wrap">
                                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                                        </svg>
                                    </div>
                                    <div class="empty-title">No Reviews Found</div>
                                    <div class="empty-subtitle">
                                        <?= $hasFilterActive 
                                            ? 'No customer reviews match your active status tab, rating selection, or search keyword.' 
                                            : 'There are currently no reviews in this queue. When customers review products, they will appear here.' ?>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($reviews as $r): ?>
                            <?php
                            $status = strtolower((string) $r['status']);
                            if ($status !== 'approved') {
                                $status = 'pending';
                            }

                            // Reviewer initials avatar
                            $reviewerName = !empty($r['customer_name']) ? trim((string) $r['customer_name']) : 'Customer';
                            $initials = strtoupper(substr($reviewerName, 0, 1) ?: 'C');
                            ?>
                            <tr style="border-bottom: 1px solid #F1F5F9; transition: background 0.15s ease;" onmouseover="this.style.background='#F8FAFC';" onmouseout="this.style.background='#FFFFFF';">
                                
                                <!-- Product Info -->
                                <td style="padding: 16px 18px; vertical-align: top;">
                                    <div style="display: flex; align-items: flex-start; gap: 12px;">
                                        <?php if (!empty($r['product_thumbnail'])): ?>
                                            <img src="<?= View::e($r['product_thumbnail']) ?>" alt="<?= View::e($r['product_name']) ?>" style="width: 46px; height: 46px; border-radius: 10px; object-fit: cover; border: 1px solid #E2E8F0; flex-shrink: 0; background: #FFFFFF;">
                                        <?php else: ?>
                                            <div style="width: 46px; height: 46px; border-radius: 10px; background: #F1F5F9; border: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0;">
                                                📦
                                            </div>
                                        <?php endif; ?>
                                        <div style="display: flex; flex-direction: column; gap: 2px;">
                                            <a href="/product/<?= View::e($r['product_slug']) ?>" target="_blank" style="color: #0F172A; font-weight: 700; font-size: 13.5px; text-decoration: none; line-height: 1.35; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; transition: color 0.15s;" onmouseover="this.style.color='#EA580C';" onmouseout="this.style.color='#0F172A';">
                                                <?= View::e($r['product_name']) ?>
                                            </a>
                                            <span style="font-size: 11px; color: #94A3B8;">Product ID: #<?= (int) ($r['product_id'] ?? 0) ?></span>
                                        </div>
                                    </div>
                                </td>

                                <!-- Reviewer Info -->
                                <td style="padding: 16px 18px; vertical-align: top;">
                                    <div style="display: flex; align-items: flex-start; gap: 10px;">
                                        <div style="width: 34px; height: 34px; border-radius: 9999px; background: #FFF7ED; border: 1px solid #FFEDD5; color: #EA580C; font-weight: 800; font-size: 13px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                            <?= View::e($initials) ?>
                                        </div>
                                        <div style="display: flex; flex-direction: column; gap: 2px;">
                                            <span style="color: #0F172A; font-weight: 700; font-size: 13.5px;">
                                                <?= View::e($reviewerName) ?>
                                            </span>
                                            <?php if (!empty($r['customer_email'])): ?>
                                                <span style="color: #64748B; font-size: 11.5px;">
                                                    <?= View::e($r['customer_email']) ?>
                                                </span>
                                            <?php endif; ?>
                                            <?php if (!empty($r['is_verified_purchase'])): ?>
                                                <span style="display: inline-flex; align-items: center; gap: 4px; font-size: 10.5px; font-weight: 700; color: #059669; background: #ECFDF5; border: 1px solid #A7F3D0; padding: 2px 7px; border-radius: 9999px; width: fit-content; margin-top: 3px;">
                                                    ✓ Verified Buyer
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>

                                <!-- Rating & Feedback -->
                                <td style="padding: 16px 18px; vertical-align: top;">
                                    <div style="display: flex; flex-direction: column; gap: 5px;">
                                        <div style="display: flex; align-items: center; gap: 8px;">
                                            <span style="color: #F59E0B; font-size: 15px; letter-spacing: 2px;">
                                                <?= str_repeat('★', (int) $r['rating']) . str_repeat('☆', max(0, 5 - (int) $r['rating'])) ?>
                                            </span>
                                            <span style="background: #FFFBEB; color: #B45309; border: 1px solid #FDE68A; font-size: 11px; font-weight: 800; padding: 1px 6px; border-radius: 6px;">
                                                <?= (int) $r['rating'] ?>.0 / 5.0
                                            </span>
                                        </div>
                                        <?php if (!empty($r['title'])): ?>
                                            <div style="color: #0F172A; font-weight: 700; font-size: 13.5px;">
                                                "<?= View::e($r['title']) ?>"
                                            </div>
                                        <?php endif; ?>
                                        <div class="review-text-quote">
                                            <?= nl2br(View::e($r['comment'])) ?>
                                        </div>
                                    </div>
                                </td>

                                <!-- Status Dropdown (Pending / Approved) -->
                                <td style="padding: 16px 18px; vertical-align: top;">
                                    <div style="position: relative; display: inline-block;">
                                        <select class="review-status-select" 
                                                data-review-id="<?= (int) $r['id'] ?>" 
                                                data-original-status="<?= View::e($status) ?>"
                                                style="padding: 6px 28px 6px 12px; border-radius: 9999px; font-size: 12px; font-weight: 700; cursor: pointer; outline: none; transition: all 0.2s ease; appearance: none; -webkit-appearance: none; <?= $status === 'approved' ? 'background: #ECFDF5; color: #059669; border: 1.5px solid #A7F3D0;' : 'background: #FFFBEB; color: #D97706; border: 1.5px solid #FDE68A;' ?>">
                                            <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>⏳ Pending</option>
                                            <option value="approved" <?= $status === 'approved' ? 'selected' : '' ?>>✓ Approved</option>
                                        </select>
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); pointer-events: none; color: <?= $status === 'approved' ? '#059669' : '#D97706' ?>;">
                                            <polyline points="6 9 12 15 18 9"></polyline>
                                        </svg>
                                    </div>
                                </td>

                                <!-- Submission Date -->
                                <td style="padding: 16px 18px; vertical-align: top; white-space: nowrap;">
                                    <div style="color: #334155; font-size: 12.5px; font-weight: 600;">
                                        <?= date('M d, Y', strtotime((string) $r['created_at'])) ?>
                                    </div>
                                    <div style="color: #94A3B8; font-size: 11px;">
                                        <?= date('h:i A', strtotime((string) $r['created_at'])) ?>
                                    </div>
                                </td>

                                <!-- Actions: Eye Icon & Print Icon (Products Page Style) -->
                                <td style="padding: 14px 20px; vertical-align: top; text-align: right;">
                                    <div class="actions-group" style="justify-content: flex-end;">
                                        <!-- Eye Icon: View Details Modal -->
                                        <button type="button" 
                                                class="btn-act btn-act-view review-btn-view"
                                                title="View Review Details"
                                                data-tooltip="View Details"
                                                aria-label="View Details"
                                                data-customer-name="<?= View::e($reviewerName) ?>"
                                                data-product-name="<?= View::e($r['product_name'] ?? '') ?>"
                                                data-rating="<?= (int) $r['rating'] ?>"
                                                data-comment="<?= View::e($r['comment'] ?? '') ?>">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                        </button>

                                        <!-- Print Icon: Print Details -->
                                        <button type="button" 
                                                class="btn-act btn-act-print review-btn-print"
                                                title="Print Review Details"
                                                data-tooltip="Print Review"
                                                aria-label="Print Review"
                                                data-customer-name="<?= View::e($reviewerName) ?>"
                                                data-product-name="<?= View::e($r['product_name'] ?? '') ?>"
                                                data-rating="<?= (int) $r['rating'] ?>"
                                                data-comment="<?= View::e($r['comment'] ?? '') ?>">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="6 9 6 2 18 2 18 9"></polyline>
                                                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                                                <rect x="6" y="14" width="12" height="8"></rect>
                                            </svg>
                                        </button>

                                        <!-- Delete Icon: Products Page Style -->
                                        <form method="POST" action="<?= url('/admin/reviews/' . (int) $r['id'] . '/delete') ?>" style="margin: 0; display: inline-block;"
                                              data-confirm="Permanently delete review #<?= (int) $r['id'] ?> from <?= View::e(addslashes($reviewerName)) ?>? This action cannot be undone."
                                              data-confirm-title="Delete Review">
                                            <?= csrf_field() ?>
                                            <button type="submit" 
                                                    class="btn-act btn-act-del" 
                                                    title="Delete Review" 
                                                    data-tooltip="Delete Review" 
                                                    aria-label="Delete Review">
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

        <!-- Pagination Bar -->
        <?php if ($totalPages > 1): ?>
            <div style="display: flex; justify-content: space-between; align-items: center; padding: 16px 22px; border-top: 1px solid #E2E8F0; background: #F8FAFC; flex-wrap: wrap; gap: 14px;">
                <div style="font-size: 13px; color: #64748B;">
                    Showing page <strong><?= $currentPage ?></strong> of <strong><?= $totalPages ?></strong> (Total <strong><?= number_format($total) ?></strong> reviews)
                </div>
                <div style="display: flex; gap: 5px; align-items: center;">
                    <?php
                    $queryParams = $_GET;
                    if ($currentPage > 1):
                        $queryParams['page'] = $currentPage - 1;
                    ?>
                        <a href="<?= url('/admin/reviews') ?>?<?= http_build_query($queryParams) ?>" style="padding: 6px 12px; border-radius: 8px; background: #FFFFFF; border: 1px solid #CBD5E1; color: #334155; text-decoration: none; font-size: 12.5px; font-weight: 600; box-shadow: 0 1px 2px rgba(15,23,42,0.03);">
                            ‹ Previous
                        </a>
                    <?php endif; ?>

                    <?php for ($p = 1; $p <= $totalPages; $p++): 
                        if ($p === 1 || $p === $totalPages || abs($p - $currentPage) <= 2):
                            $queryParams['page'] = $p;
                            $isActive = ($p === $currentPage);
                    ?>
                        <a href="<?= url('/admin/reviews') ?>?<?= http_build_query($queryParams) ?>" style="padding: 6px 12px; border-radius: 8px; <?= $isActive ? 'background: #EA580C; border: 1px solid #EA580C; color: #FFFFFF; font-weight: 700; box-shadow: 0 2px 4px rgba(234,88,12,0.25);' : 'background: #FFFFFF; border: 1px solid #CBD5E1; color: #334155; font-weight: 600;' ?> text-decoration: none; font-size: 12.5px;">
                            <?= $p ?>
                        </a>
                    <?php elseif ($p === 2 || $p === $totalPages - 1): ?>
                        <span style="color: #94A3B8; padding: 0 4px; font-size: 12px;">…</span>
                    <?php endif; endfor; ?>

                    <?php if ($currentPage < $totalPages): 
                        $queryParams['page'] = $currentPage + 1;
                    ?>
                        <a href="<?= url('/admin/reviews') ?>?<?= http_build_query($queryParams) ?>" style="padding: 6px 12px; border-radius: 8px; background: #FFFFFF; border: 1px solid #CBD5E1; color: #334155; text-decoration: none; font-size: 12.5px; font-weight: 600; box-shadow: 0 1px 2px rgba(15,23,42,0.03);">
                            Next ›
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Review Details Modal -->
    <div id="reviewDetailsModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px); z-index: 9999; align-items: center; justify-content: center; padding: 20px;">
        <div style="background: #FFFFFF; border-radius: 20px; width: 100%; max-width: 580px; box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25); border: 1px solid #E2E8F0; overflow: hidden; animation: modalPop 0.2s ease-out;">
            <!-- Modal Header -->
            <div style="padding: 20px 24px; border-bottom: 1px solid #E2E8F0; display: flex; justify-content: space-between; align-items: center; background: #F8FAFC;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="width: 36px; height: 36px; border-radius: 10px; background: #FFF7ED; border: 1.5px solid #FFEDD5; display: flex; align-items: center; justify-content: center; color: #EA580C;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                    </div>
                    <h3 style="margin: 0; font-size: 18px; font-weight: 800; color: #0F172A; letter-spacing: -0.01em;">Review Details</h3>
                </div>
                <button type="button" id="closeReviewModal" style="background: #F1F5F9; border: none; width: 32px; height: 32px; border-radius: 8px; font-size: 20px; line-height: 1; cursor: pointer; color: #64748B; display: flex; align-items: center; justify-content: center; transition: all 0.15s;" onmouseover="this.style.background='#E2E8F0'; this.style.color='#0F172A';" onmouseout="this.style.background='#F1F5F9'; this.style.color='#64748B';">&times;</button>
            </div>

            <!-- Modal Body (Customer Name, Product, Rating, Feedback Message) -->
            <div style="padding: 24px; display: flex; flex-direction: column; gap: 16px;">
                <!-- 1. Customer Name -->
                <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 14px 16px;">
                    <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 4px;">Customer Name</div>
                    <div id="modalCustomerName" style="font-size: 15px; font-weight: 700; color: #0F172A;">-</div>
                </div>

                <!-- 2. Product Name -->
                <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 14px 16px;">
                    <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 4px;">Product</div>
                    <div id="modalProductName" style="font-size: 15px; font-weight: 700; color: #EA580C;">-</div>
                </div>

                <!-- 3. Rating -->
                <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 14px 16px; display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 4px;">Rating</div>
                        <div id="modalRatingText" style="font-size: 16px; font-weight: 800; color: #0F172A;">-</div>
                    </div>
                    <div id="modalRatingStars" style="font-size: 20px; color: #F59E0B; letter-spacing: 3px;">★★★★★</div>
                </div>

                <!-- 4. Feedback Message -->
                <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 14px 16px;">
                    <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 6px;">Feedback Message</div>
                    <div id="modalFeedbackMessage" style="font-size: 14px; color: #334155; line-height: 1.6; white-space: pre-wrap; word-break: break-word;">-</div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div style="padding: 16px 24px; border-top: 1px solid #E2E8F0; display: flex; justify-content: flex-end; gap: 10px; background: #F8FAFC;">
                <button type="button" id="modalPrintBtn" style="background: #FFFFFF; border: 1px solid #CBD5E1; color: #0F172A; font-weight: 700; font-size: 13px; padding: 9px 18px; border-radius: 8px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.15s;" onmouseover="this.style.background='#F1F5F9';" onmouseout="this.style.background='#FFFFFF';">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                    <span>Print</span>
                </button>
                <button type="button" id="modalCloseBtn" style="background: #EA580C; border: 1px solid #EA580C; color: #FFFFFF; font-weight: 700; font-size: 13px; padding: 9px 20px; border-radius: 8px; cursor: pointer;">
                    Close
                </button>
            </div>
        </div>
    </div>

    <!-- Floating Toast Notification -->
    <div id="reviewToast" style="position: fixed; bottom: 24px; right: 24px; z-index: 10000; background: #0F172A; color: #FFFFFF; padding: 12px 20px; border-radius: 10px; font-size: 13.5px; font-weight: 600; box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.4); display: none; align-items: center; gap: 10px; transition: all 0.3s ease;">
        <span id="toastIcon" style="color: #10B981; font-size: 16px;">✓</span>
        <span id="toastMsg"></span>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterForm = document.getElementById('reviews-filter-form');
    const searchInput = document.getElementById('searchInput');
    const ratingSelect = document.getElementById('ratingSelect');
    const sortSelect = document.getElementById('sortSelect');
    const clearBtn = document.getElementById('search-clear-btn');
    const liveIndicator = document.getElementById('search-live-indicator');
    const tableContainer = document.getElementById('reviews-table-container');
    const tabsContainer = document.getElementById('reviews-tabs-container');
    const totalBadge = document.getElementById('reviews-total-badge');
    const resetBtn = document.getElementById('filter-reset-btn');
    const csrfToken = document.getElementById('reviewCsrfToken')?.value || '';

    // Modal elements
    const modal = document.getElementById('reviewDetailsModal');
    const closeBtn = document.getElementById('closeReviewModal');
    const modalCloseBtn = document.getElementById('modalCloseBtn');
    const modalPrintBtn = document.getElementById('modalPrintBtn');
    const modalCustName = document.getElementById('modalCustomerName');
    const modalProdName = document.getElementById('modalProductName');
    const modalRatingText = document.getElementById('modalRatingText');
    const modalRatingStars = document.getElementById('modalRatingStars');
    const modalFeedback = document.getElementById('modalFeedbackMessage');

    // Toast elements
    const toast = document.getElementById('reviewToast');
    const toastIcon = document.getElementById('toastIcon');
    const toastMsg = document.getElementById('toastMsg');
    let toastTimer = null;

    let currentModalData = null;
    let searchTimer = null;
    let abortController = null;

    function showToast(msg, isSuccess = true) {
        if (!toast || !toastMsg) return;
        toastMsg.textContent = msg;
        if (toastIcon) {
            toastIcon.textContent = isSuccess ? '✓' : '⚠️';
            toastIcon.style.color = isSuccess ? '#10B981' : '#EF4444';
        }
        toast.style.display = 'flex';
        toast.style.opacity = '1';
        if (toastTimer) clearTimeout(toastTimer);
        toastTimer = setTimeout(() => {
            toast.style.opacity = '0';
            setTimeout(() => { toast.style.display = 'none'; }, 300);
        }, 3000);
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text || '';
        return div.innerHTML;
    }

    function printReviewDetails(customerName, productName, rating, comment) {
        const printWindow = window.open('', '_blank', 'width=700,height=600');
        if (!printWindow) {
            alert('Please allow popups to print the review details.');
            return;
        }
        const numericRating = Math.min(5, Math.max(1, parseInt(rating) || 5));
        const stars = '★'.repeat(numericRating) + '☆'.repeat(5 - numericRating);
        const html = `<!DOCTYPE html>
<html>
<head>
    <title>Customer Review — ${escapeHtml(customerName)}</title>
    <meta charset="utf-8">
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; padding: 40px; color: #0F172A; max-width: 600px; margin: 0 auto; }
        .header { border-bottom: 2px solid #0F172A; padding-bottom: 14px; margin-bottom: 24px; display: flex; justify-content: space-between; align-items: flex-end; }
        .header h1 { margin: 0; font-size: 20px; font-weight: 800; color: #0F172A; text-transform: uppercase; letter-spacing: 0.05em; }
        .header .date { font-size: 12px; color: #64748B; }
        .info-card { background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 16px 20px; margin-bottom: 16px; }
        .label { font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 4px; }
        .value { font-size: 15px; font-weight: 700; color: #0F172A; }
        .product-val { color: #EA580C; }
        .rating-box { display: flex; align-items: center; justify-content: space-between; }
        .stars { font-size: 20px; color: #F59E0B; letter-spacing: 2px; }
        .feedback-box { background: #FFFFFF; border: 1.5px solid #CBD5E1; border-radius: 12px; padding: 18px 20px; margin-top: 18px; }
        .feedback-text { font-size: 14px; line-height: 1.6; color: #334155; white-space: pre-wrap; word-break: break-word; }
        .footer { margin-top: 36px; padding-top: 14px; border-top: 1px solid #E2E8F0; font-size: 11px; color: #94A3B8; text-align: center; }
        @media print {
            body { padding: 20px; }
            @page { margin: 15mm; }
        }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <h1>Customer Review Details</h1>
        </div>
        <div class="date">${new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })}</div>
    </div>
    <div class="info-card">
        <div class="label">Customer Name</div>
        <div class="value">${escapeHtml(customerName)}</div>
    </div>
    <div class="info-card">
        <div class="label">Product</div>
        <div class="value product-val">${escapeHtml(productName)}</div>
    </div>
    <div class="info-card rating-box">
        <div>
            <div class="label">Rating</div>
            <div class="value">${numericRating}.0 / 5.0</div>
        </div>
        <div class="stars">${stars}</div>
    </div>
    <div class="feedback-box">
        <div class="label" style="margin-bottom: 8px;">Feedback Message</div>
        <div class="feedback-text">${escapeHtml(comment)}</div>
    </div>
    <div class="footer">
        Printed from Store Administration System
    </div>
    <script>
        window.onload = function() {
            window.print();
        };
    <\/script>
</body>
</html>`;
        printWindow.document.open();
        printWindow.document.write(html);
        printWindow.document.close();
    }

    function openModal(data) {
        if (!modal) return;
        currentModalData = data;
        if (modalCustName) modalCustName.textContent = data.customerName || '-';
        if (modalProdName) modalProdName.textContent = data.productName || '-';
        const rating = parseInt(data.rating) || 5;
        if (modalRatingText) modalRatingText.textContent = rating + '.0 / 5.0';
        if (modalRatingStars) {
            modalRatingStars.textContent = '★'.repeat(rating) + '☆'.repeat(5 - rating);
        }
        if (modalFeedback) modalFeedback.textContent = data.comment || 'No feedback message provided.';

        modal.style.display = 'flex';
    }

    function closeModal() {
        if (modal) modal.style.display = 'none';
        currentModalData = null;
    }

    closeBtn?.addEventListener('click', closeModal);
    modalCloseBtn?.addEventListener('click', closeModal);
    modal?.addEventListener('click', function(e) {
        if (e.target === modal) closeModal();
    });
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal && modal.style.display === 'flex') {
            closeModal();
        }
    });

    modalPrintBtn?.addEventListener('click', function() {
        if (currentModalData) {
            printReviewDetails(
                currentModalData.customerName,
                currentModalData.productName,
                currentModalData.rating,
                currentModalData.comment
            );
        }
    });

    function updateClearButton() {
        if (!clearBtn || !searchInput) return;
        clearBtn.style.display = searchInput.value.trim().length > 0 ? 'inline-flex' : 'none';
    }

    function bindTableEvents() {
        // 1. Status Dropdown Handlers
        const statusSelects = document.querySelectorAll('.review-status-select');
        statusSelects.forEach(function (sel) {
            sel.addEventListener('change', function () {
                const reviewId = sel.dataset.reviewId;
                const newStatus = sel.value;
                const prevStatus = sel.dataset.originalStatus || 'pending';
                const currentTab = filterForm?.querySelector('input[name="status"]')?.value || 'all';

                sel.disabled = true;
                sel.style.opacity = '0.6';

                const postData = new URLSearchParams();
                postData.append('status', newStatus);
                postData.append('csrf_token', csrfToken);

                fetch('<?= url('/admin/reviews') ?>/' + reviewId + '/status', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: postData.toString()
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message || `Review #${reviewId} status updated to ${newStatus}.`, true);
                        sel.dataset.originalStatus = newStatus;

                        // Visual color updates
                        if (newStatus === 'approved') {
                            sel.style.background = '#ECFDF5';
                            sel.style.color = '#059669';
                            sel.style.border = '1.5px solid #A7F3D0';
                            const svg = sel.nextElementSibling;
                            if (svg) svg.style.color = '#059669';
                        } else {
                            sel.style.background = '#FFFBEB';
                            sel.style.color = '#D97706';
                            sel.style.border = '1.5px solid #FDE68A';
                            const svg = sel.nextElementSibling;
                            if (svg) svg.style.color = '#D97706';
                        }

                        // If user is inside pending or approved tab, this row belongs to the other tab now!
                        if (currentTab === 'pending' || currentTab === 'approved') {
                            const tr = sel.closest('tr');
                            if (tr) {
                                tr.style.transition = 'all 0.3s ease';
                                tr.style.opacity = '0';
                                tr.style.transform = 'scale(0.98)';
                                setTimeout(() => {
                                    performLiveFilter();
                                }, 300);
                            } else {
                                performLiveFilter();
                            }
                        } else {
                            // Update tab counts
                            performLiveFilter();
                        }
                    } else {
                        showToast(data.message || 'Failed to update review status.', false);
                        sel.value = prevStatus;
                    }
                })
                .catch(err => {
                    console.error('Status update error:', err);
                    showToast('Network error while updating status.', false);
                    sel.value = prevStatus;
                })
                .finally(() => {
                    sel.disabled = false;
                    sel.style.opacity = '1';
                });
            });
        });

        // 2. Eye Icon Button (View Details Modal)
        const viewBtns = document.querySelectorAll('.review-btn-view');
        viewBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                openModal({
                    customerName: btn.dataset.customerName || 'Customer',
                    productName: btn.dataset.productName || 'Product',
                    rating: btn.dataset.rating || '5',
                    comment: btn.dataset.comment || ''
                });
            });
        });

        // 3. Print Icon Button
        const printBtns = document.querySelectorAll('.review-btn-print');
        printBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                printReviewDetails(
                    btn.dataset.customerName || 'Customer',
                    btn.dataset.productName || 'Product',
                    btn.dataset.rating || '5',
                    btn.dataset.comment || ''
                );
            });
        });
    }

    // Intercept pagination clicks inside table container
    tableContainer?.addEventListener('click', function (e) {
        const link = e.target.closest('a');
        if (!link || !tableContainer.contains(link)) return;
        const href = link.getAttribute('href');
        if (href && href.startsWith('/admin/reviews') && !href.includes('/product/')) {
            e.preventDefault();
            performLiveFilter(href);
        }
    });

    // Intercept tab clicks
    tabsContainer?.addEventListener('click', function (e) {
        const tabLink = e.target.closest('.review-tab-item');
        if (!tabLink) return;
        const href = tabLink.getAttribute('href');
        if (href && href.startsWith('/admin/reviews')) {
            e.preventDefault();
            const urlObj = new URL(href, window.location.origin);
            const newStatus = urlObj.searchParams.get('status') || 'all';
            const statusInput = filterForm?.querySelector('input[name="status"]');
            if (statusInput) statusInput.value = newStatus;

            tabsContainer.querySelectorAll('.review-tab-item').forEach(t => t.classList.remove('active'));
            tabLink.classList.add('active');

            performLiveFilter(href);
        }
    });

    function performLiveFilter(overrideUrl = null) {
        if (abortController) {
            abortController.abort();
        }
        abortController = new AbortController();

        let targetUrl = overrideUrl;
        if (!targetUrl && filterForm) {
            const formData = new FormData(filterForm);
            const params = new URLSearchParams();
            for (const [key, value] of formData.entries()) {
                const str = String(value).trim();
                if (str !== '' && str !== 'all') {
                    params.set(key, str);
                } else if (key === 'status') {
                    params.set(key, str || 'all');
                }
            }
            params.set('page', '1');
            targetUrl = '/admin/reviews?' + params.toString();
        }

        if (!targetUrl) return;

        if (liveIndicator) liveIndicator.style.display = 'block';
        if (tableContainer) tableContainer.style.opacity = '0.55';

        fetch(targetUrl, {
            signal: abortController.signal,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => {
            if (!res.ok) throw new Error('Network error ' + res.status);
            return res.text();
        })
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');

            // 1. Update Table Container
            const newTable = doc.getElementById('reviews-table-container');
            if (newTable && tableContainer) {
                tableContainer.innerHTML = newTable.innerHTML;
            }

            // 2. Update Tabs Container Counters & active status
            const newTabs = doc.getElementById('reviews-tabs-container');
            if (newTabs && tabsContainer) {
                tabsContainer.innerHTML = newTabs.innerHTML;
            }

            // 3. Update Total Badge
            const newBadge = doc.getElementById('reviews-total-badge');
            if (newBadge && totalBadge) {
                totalBadge.innerHTML = newBadge.innerHTML;
            }

            // 4. Update KPI cards grid
            const newKpis = doc.querySelector('.kpi-cards-grid');
            const currentKpis = document.querySelector('.kpi-cards-grid');
            if (newKpis && currentKpis) {
                currentKpis.innerHTML = newKpis.innerHTML;
            }

            // 5. Update Reset Button
            updateResetButtonVisibility();

            // 6. Update browser URL history seamlessly without reload
            window.history.replaceState({}, '', targetUrl);

            // 7. Rebind table events
            bindTableEvents();
        })
        .catch(err => {
            if (err.name !== 'AbortError') {
                console.error('Reviews filter error:', err);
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
            if (k === 'search' && sv !== '') hasFilters = true;
            if (k === 'rating' && sv !== '' && sv !== 'all') hasFilters = true;
            if (k === 'sort' && sv !== '' && sv !== 'newest') hasFilters = true;
            if (k === 'status' && sv !== '' && sv !== 'all') hasFilters = true;
        }
        resetBtn.style.display = hasFilters ? 'inline-flex' : 'none';
    }

    // Input listener: typing live filters instantly while maintaining full focus
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            updateClearButton();
            updateResetButtonVisibility();
            if (searchTimer) clearTimeout(searchTimer);
            searchTimer = setTimeout(() => {
                performLiveFilter();
            }, 260);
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

    function syncFilterActiveClasses() {
        if (ratingSelect) {
            ratingSelect.classList.toggle('filter-active', ratingSelect.value && ratingSelect.value !== 'all');
        }
        if (sortSelect) {
            sortSelect.classList.toggle('filter-active', sortSelect.value && sortSelect.value !== 'newest');
        }
    }

    // Dropdown filters
    if (ratingSelect) {
        ratingSelect.addEventListener('change', function (e) {
            if (e) {
                e.preventDefault();
                e.stopPropagation();
            }
            syncFilterActiveClasses();
            updateResetButtonVisibility();
            performLiveFilter();
        });
    }

    if (sortSelect) {
        sortSelect.addEventListener('change', function (e) {
            if (e) {
                e.preventDefault();
                e.stopPropagation();
            }
            syncFilterActiveClasses();
            updateResetButtonVisibility();
            performLiveFilter();
        });
    }

    // Status tabs click interceptor (Live Tab Switching without reload)
    tabsContainer?.addEventListener('click', function (e) {
        const tabLink = e.target.closest('.review-tab-item');
        if (!tabLink) return;
        const href = tabLink.getAttribute('href');
        if (href) {
            e.preventDefault();
            e.stopPropagation();
            const urlObj = new URL(href, window.location.origin);
            const newStatus = urlObj.searchParams.get('status') || 'all';
            const statusInput = filterForm?.querySelector('input[name="status"]');
            if (statusInput) statusInput.value = newStatus;

            tabsContainer.querySelectorAll('.review-tab-item').forEach(t => t.classList.remove('active'));
            tabLink.classList.add('active');

            updateResetButtonVisibility();
            performLiveFilter(href);
        }
    });

    // Reset button click interceptor
    if (resetBtn) {
        resetBtn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            if (searchInput) searchInput.value = '';
            if (ratingSelect) ratingSelect.value = 'all';
            if (sortSelect) sortSelect.value = 'newest';
            const statusInput = filterForm?.querySelector('input[name="status"]');
            if (statusInput) statusInput.value = 'all';
            tabsContainer?.querySelectorAll('.review-tab-item').forEach(t => {
                const href = t.getAttribute('href') || '';
                t.classList.toggle('active', href.indexOf('status=all') !== -1 || href === '/admin/reviews');
            });
            syncFilterActiveClasses();
            updateClearButton();
            updateResetButtonVisibility();
            performLiveFilter('<?= url('/admin/reviews?status=all') ?>');
        });
    }

    // Table pagination click interceptor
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

    // Form submit prevention (triggers live filter instead)
    filterForm?.addEventListener('submit', function (e) {
        e.preventDefault();
        e.stopPropagation();
        if (searchTimer) clearTimeout(searchTimer);
        performLiveFilter();
    });

    syncFilterActiveClasses();
    updateClearButton();
    updateResetButtonVisibility();
    bindTableEvents();
});
</script>
