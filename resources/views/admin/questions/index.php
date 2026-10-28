<?php
/**
 * Admin Asked Questions Moderation Page
 * 
 * @var array $questions
 * @var int $total
 * @var int $currentPage
 * @var int $totalPages
 * @var int $perPage
 * @var array $filters
 * @var int $pendingCount
 */
use App\Core\View;
use App\Core\Session;

$currentStatus = $filters['status'] ?? '';
$search = $filters['search'] ?? '';
?>

<div style="max-width: 1200px; margin: 0 auto; padding-bottom: 60px;">

    <!-- 1. Header Section -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <div>
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 4px;">
                <h1 style="font-size: 24px; font-weight: 800; color: #0F172A; letter-spacing: -0.025em; margin: 0;">
                    Asked Questions
                </h1>
                <span style="background: #FFF7ED; color: #EA580C; border: 1px solid #FFEDD5; font-size: 12px; font-weight: 700; padding: 2px 10px; border-radius: 9999px;">
                    <?= number_format($totalAll ?? $total) ?> Total
                </span>
                <?php if ($pendingCount > 0): ?>
                    <span style="background: #FEF3C7; color: #B45309; border: 1px solid #FDE68A; font-size: 12px; font-weight: 700; padding: 2px 10px; border-radius: 9999px;">
                        <?= number_format($pendingCount) ?> Pending
                    </span>
                <?php endif; ?>
            </div>
            <p style="font-size: 13.5px; color: #64748B; margin: 0;">
                Customer inquiries asked on product details pages. Provide verified official answers visible to all shoppers.
            </p>
        </div>

        <div style="display: flex; gap: 10px; align-items: center;">
            <a href="/admin/questions" style="background: #FFFFFF; border: 1px solid #CBD5E1; color: #334155; padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"/></svg>
                <span>Refresh</span>
            </a>
        </div>
    </div>

    <!-- Flash Messages -->
    <?php if ($msg = Session::getFlash('success')): ?>
        <div style="background: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; padding: 12px 16px; border-radius: 10px; font-size: 13.5px; margin-bottom: 22px; display: flex; align-items: center; gap: 10px; font-weight: 600;">
            <span>✓</span> <?= View::e($msg) ?>
        </div>
    <?php endif; ?>
    <?php if ($msg = Session::getFlash('error')): ?>
        <div style="background: #FEF2F2; border: 1px solid #FECACA; color: #DC2626; padding: 12px 16px; border-radius: 10px; font-size: 13.5px; margin-bottom: 22px; display: flex; align-items: center; gap: 10px; font-weight: 600;">
            <span>⚠️</span> <?= View::e($msg) ?>
        </div>
    <?php endif; ?>

    <style>
    /* Scoped Styles for Asked Questions Dashboard Live Performance Cards */
    .kpi-cards-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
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

    /* Status Tabs (Orders Page Style) */
    .status-tab-btn {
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
    }
    .status-tab-btn:hover {
        color: #0F172A;
        background: #F1F5F9;
    }
    .tab-btn-active {
        color: #EA580C !important;
        background: #FFF7ED !important;
        border-color: #FFEDD5 !important;
        font-weight: 700 !important;
    }
    .tab-btn-badge {
        background: #E2E8F0;
        color: #475569;
        font-size: 11px;
        font-weight: 700;
        padding: 1px 7px;
        border-radius: 9999px;
        transition: all 0.15s;
    }
    .tab-btn-active .tab-btn-badge {
        background: #EA580C;
        color: #FFFFFF;
    }

    /* Empty State (Customers & Promotions Page Style) */
    .empty-state-card {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 16px;
        padding: 56px 24px;
        text-align: center;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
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

    /* Filter Search Box (Orders Page Style) */
    .filter-search-box {
        position: relative;
        display: flex;
        align-items: center;
        min-width: 260px;
    }
    .filter-search-box .search-icon {
        position: absolute;
        left: 11px;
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
        right: 30px;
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
    #questions-feed-container {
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
       Mobile Responsive Engine (Asked Questions)
       ========================================================================== */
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

        /* Filter & Search Bar */
        #questions-tabs-container {
            width: 100% !important;
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch !important;
            flex-wrap: nowrap !important;
            padding-bottom: 6px !important;
            scrollbar-width: none !important;
        }
        #questions-filter-form {
            width: 100% !important;
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 8px !important;
        }
        .filter-search-box {
            width: 100% !important;
            min-width: 0 !important;
        }
        .filter-search-box input {
            height: 42px !important;
            font-size: 14px !important;
            padding-left: 34px !important;
            border-radius: 8px !important;
        }
        .btn-reset {
            width: 100% !important;
            height: 40px !important;
            border-radius: 8px !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            justify-content: center !important;
        }

        /* Question Admin Cards */
        .question-admin-card {
            padding: 16px 14px !important;
            border-radius: 12px !important;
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
        textarea[id^="q-textarea-"] {
            font-size: 16px !important;
        }
    }
    </style>

    <!-- 2. Top 3 KPI Cards for the 3 Status Tabs (Dashboard Live Performance UI/UX Pattern) -->
    <div class="kpi-cards-grid" id="questions-kpi-grid">
        
        <!-- Card 1: All Questions (Orangish Theme) -->
        <a href="<?= url('/admin/questions?search=' . urlencode($search)) ?>" class="kpi-premium-card" style="text-decoration: none; border-top: 3.5px solid #EA580C !important; border-top-color: #EA580C !important; <?= empty($currentStatus) ? 'box-shadow: 0 4px 16px rgba(234, 88, 12, 0.15);' : '' ?>">
            <div>
                <div class="kpi-card-header">
                    <span class="kpi-card-label">All Questions</span>
                    <div class="kpi-icon-bubble" style="background: #FFF7ED; color: #EA580C; border-color: #FFEDD5; box-shadow: 0 2px 6px rgba(234, 88, 12, 0.12);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                            <circle cx="9" cy="10" r="1"></circle>
                            <circle cx="12" cy="10" r="1"></circle>
                            <circle cx="15" cy="10" r="1"></circle>
                        </svg>
                    </div>
                </div>
                <div class="card-metric-num" style="color: #0F172A;">
                    <?= number_format((int) ($totalAll ?? $total)) ?>
                </div>
            </div>
            <div class="kpi-card-footer">
                <span>Inquiry catalogue:</span>
                <span class="kpi-status-badge" style="color: #EA580C; background: #FFF7ED; border-color: #FFEDD5;">
                    Total customer questions
                </span>
            </div>
        </a>

        <!-- Card 2: Pending Answers (Amber Theme) -->
        <a href="<?= url('/admin/questions?status=pending&search=' . urlencode($search)) ?>" class="kpi-premium-card" style="text-decoration: none; border-top: 3.5px solid #F59E0B !important; border-top-color: #F59E0B !important; <?= $currentStatus === 'pending' ? 'box-shadow: 0 4px 16px rgba(245, 158, 11, 0.15);' : '' ?>">
            <div>
                <div class="kpi-card-header">
                    <span class="kpi-card-label" style="color: <?= $pendingCount > 0 ? '#D97706' : '#64748B' ?>;">Pending Answers</span>
                    <div class="kpi-icon-bubble" style="background: #FFFBEB; color: #D97706; border-color: #FDE68A; box-shadow: 0 2px 6px rgba(245, 158, 11, 0.12);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                    </div>
                </div>
                <div class="card-metric-num" style="color: <?= $pendingCount > 0 ? '#D97706' : '#0F172A' ?>;">
                    <?= number_format((int) $pendingCount) ?>
                </div>
            </div>
            <div class="kpi-card-footer">
                <span>Moderation queue:</span>
                <span class="kpi-status-badge" style="color: #D97706; background: #FFFBEB; border-color: #FDE68A;">
                    <?= $pendingCount > 0 ? 'Requires answer' : 'Queue clear' ?>
                </span>
            </div>
        </a>

        <!-- Card 3: Answered Questions (Emerald Theme) -->
        <a href="<?= url('/admin/questions?status=answered&search=' . urlencode($search)) ?>" class="kpi-premium-card" style="text-decoration: none; border-top: 3.5px solid #10B981 !important; border-top-color: #10B981 !important; <?= $currentStatus === 'answered' ? 'box-shadow: 0 4px 16px rgba(16, 185, 129, 0.15);' : '' ?>">
            <div>
                <div class="kpi-card-header">
                    <span class="kpi-card-label">Answered Questions</span>
                    <div class="kpi-icon-bubble" style="background: #ECFDF5; color: #059669; border-color: #A7F3D0; box-shadow: 0 2px 6px rgba(16, 185, 129, 0.12);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                    </div>
                </div>
                <div class="card-metric-num" style="color: #059669;">
                    <?= number_format((int) ($answeredCount ?? max(0, ($totalAll ?? $total) - $pendingCount))) ?>
                </div>
            </div>
            <div class="kpi-card-footer">
                <span>Storefront status:</span>
                <span class="kpi-status-badge" style="color: #059669; background: #ECFDF5; border-color: #A7F3D0;">
                    Official answers live
                </span>
            </div>
        </a>

    </div>

    <!-- 3. Filter & Search Bar -->
    <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 14px 20px; margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
        <div id="questions-tabs-container" style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
            <?php $isAll = empty($currentStatus); ?>
            <a href="<?= url('/admin/questions?search=' . urlencode($search)) ?>" class="status-tab-btn <?= $isAll ? 'tab-btn-active' : '' ?>">
                <span>All Questions</span>
                <span class="tab-btn-badge"><?= number_format((int) ($totalAll ?? $total)) ?></span>
            </a>

            <?php $isPending = ($currentStatus === 'pending'); ?>
            <a href="<?= url('/admin/questions?status=pending&search=' . urlencode($search)) ?>" class="status-tab-btn <?= $isPending ? 'tab-btn-active' : '' ?>">
                <span>Pending Answers</span>
                <span class="tab-btn-badge"><?= (int) $pendingCount ?></span>
            </a>

            <?php $isAnswered = ($currentStatus === 'answered'); ?>
            <a href="<?= url('/admin/questions?status=answered&search=' . urlencode($search)) ?>" class="status-tab-btn <?= $isAnswered ? 'tab-btn-active' : '' ?>">
                <span>Answered</span>
                <span class="tab-btn-badge"><?= number_format((int) ($answeredCount ?? max(0, ($totalAll ?? $total) - $pendingCount))) ?></span>
            </a>
        </div>

        <form id="questions-filter-form" method="GET" action="<?= url('/admin/questions') ?>" data-no-auto-submit="true" style="display: flex; gap: 8px; align-items: center; margin: 0;">
            <input type="hidden" name="status" value="<?= View::e($currentStatus) ?>">
            <div class="filter-search-box">
                <svg class="search-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input 
                    type="text" 
                    id="questions-search-input"
                    name="search" 
                    value="<?= View::e($search) ?>" 
                    placeholder="Search question, customer, product..." 
                    autocomplete="off"
                    data-no-auto-submit="true"
                >
                <button type="button" id="search-clear-btn" class="search-clear-btn" style="<?= !empty($search) ? 'display:flex;' : 'display:none;' ?>" title="Clear search">&times;</button>
                <span id="search-live-indicator" class="search-live-indicator" style="display:none;" title="Searching..."></span>
            </div>
            <?php $hasActiveQuestionFilters = !empty($search) || !empty($currentStatus); ?>
            <a href="<?= url('/admin/questions') ?>" id="btn-reset-filters" class="btn-reset" style="<?= $hasActiveQuestionFilters ? 'display:inline-flex;' : 'display:none;' ?>">
                Reset
            </a>
        </form>
    </div>

    <!-- 3. Question Cards Feed Container -->
    <div id="questions-feed-container">
    <?php if (empty($questions)): ?>
        <?php $hasFilterActive = (!empty($search) || !empty($currentStatus)); ?>
        <div class="empty-state-card">
            <div class="empty-box">
                <div class="empty-icon-wrap">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                        <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                        <line x1="12" y1="17" x2="12.01" y2="17"></line>
                    </svg>
                </div>
                <div class="empty-title">No Asked Questions Found</div>
                <div class="empty-subtitle">
                    <?= $hasFilterActive 
                        ? 'No product questions match your current status filter or search keyword.' 
                        : 'Customer product questions will appear here once submitted on product details pages.' ?>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div style="display: flex; flex-direction: column; gap: 20px;">
            <?php foreach ($questions as $q): ?>
                <?php 
                    $isAnswered = $q->isAnswered();
                    $cardBorderColor = $isAnswered ? '#E2E8F0' : '#FDBA74';
                ?>
                <div class="question-admin-card" id="q-card-<?= $q->id ?>" style="background: #FFFFFF; border: 1.5px solid <?= $cardBorderColor ?>; border-radius: 14px; padding: 22px 24px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04); transition: border-color 0.2s;">
                    
                    <!-- Top Row: Product Info & Question Status -->
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; margin-bottom: 16px; padding-bottom: 16px; border-bottom: 1px solid #F1F5F9; flex-wrap: wrap;">
                        
                        <!-- Product Details -->
                        <div style="display: flex; align-items: center; gap: 14px;">
                            <?php $thumb = $q->product_thumbnail ?: '/assets/images/placeholder.svg'; ?>
                            <img src="<?= View::e($thumb) ?>" alt="<?= View::e($q->product_name) ?>" style="width: 54px; height: 54px; object-fit: contain; border-radius: 8px; border: 1px solid #E2E8F0; background: #F8FAFC; padding: 3px; flex-shrink: 0;">
                            <div>
                                <a href="/product/<?= View::e($q->product_slug) ?>" target="_blank" style="font-size: 15px; font-weight: 700; color: #0F172A; text-decoration: none;" onmouseover="this.style.color='#EA580C'" onmouseout="this.style.color='#0F172A'">
                                    <?= View::e($q->product_name) ?> ↗
                                </a>
                                <div style="display: flex; gap: 8px; align-items: center; margin-top: 3px; font-size: 12px; color: #64748B;">
                                    <?php if (!empty($q->product_sku)): ?>
                                        <span style="font-family: monospace;">SKU: <?= View::e($q->product_sku) ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($q->category_name)): ?>
                                        <span>•</span>
                                        <span>Category: <?= View::e($q->category_name) ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Status Badge & Date -->
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <?php if ($isAnswered): ?>
                                <span class="q-status-badge" style="background: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0; font-size: 11.5px; font-weight: 700; padding: 3px 10px; border-radius: 9999px;">
                                    ✓ Answered
                                </span>
                            <?php else: ?>
                                <span class="q-status-badge" style="background: #FFF7ED; color: #EA580C; border: 1px solid #FFEDD5; font-size: 11.5px; font-weight: 700; padding: 3px 10px; border-radius: 9999px;">
                                    ⏳ Pending Answer
                                </span>
                            <?php endif; ?>

                            <span style="font-size: 12px; color: #94A3B8;">
                                Asked <?= date('d M Y, h:i A', strtotime($q->created_at)) ?>
                            </span>

                            <form method="POST" action="<?= url('/admin/questions/' . $q->id . '/delete') ?>" data-confirm="Are you sure you want to permanently delete this customer question? This action cannot be undone." data-confirm-title="Delete Question" style="margin: 0; display: inline-block;">
                                <?= View::csrf() ?>
                                <button type="submit" class="btn-act btn-act-del" title="Delete Question" data-tooltip="Delete Question" aria-label="Delete Question">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="3 6 5 6 21 6"></polyline>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        <line x1="10" y1="11" x2="10" y2="17"></line>
                                        <line x1="14" y1="11" x2="14" y2="17"></line>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Customer Info -->
                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px; font-size: 13px; color: #475569;">
                        <span style="width: 26px; height: 26px; border-radius: 50%; background: #FFF7ED; color: #EA580C; border: 1px solid #FFEDD5; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; font-size: 11.5px;">
                            <?= strtoupper(substr($q->author_name, 0, 1)) ?>
                        </span>
                        <strong style="color: #1E293B;"><?= View::e($q->author_name) ?></strong>
                        <?php if (!empty($q->author_email)): ?>
                            <span style="color: #64748B;">(<?= View::e($q->author_email) ?>)</span>
                        <?php endif; ?>
                    </div>

                    <!-- Question Content -->
                    <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 14px 18px; margin-bottom: 16px;">
                        <div style="display: flex; gap: 10px; align-items: flex-start;">
                            <span style="font-weight: 800; color: #EA580C; font-size: 15px; line-height: 1.4;">Q:</span>
                            <div style="font-size: 14px; font-weight: 600; color: #0F172A; line-height: 1.5;">
                                <?= nl2br(View::e($q->question)) ?>
                            </div>
                        </div>
                    </div>

                    <!-- Existing Answer Display (If already answered) -->
                    <?php if ($isAnswered): ?>
                        <div id="q-answer-display-<?= $q->id ?>" style="background: #FFF7ED; border: 1px solid #FFEDD5; border-left: 4px solid #EA580C; border-radius: 10px; padding: 14px 18px; margin-bottom: 14px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                                <div style="display: flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 700; color: #EA580C;">
                                    <span>🏪 Store Verified Answer</span>
                                    <span style="color: #94A3B8; font-weight: 400;">
                                        by <?= View::e($q->admin_name ?: 'Store Admin') ?> • <?= !empty($q->answered_at) ? date('d M Y, h:i A', strtotime($q->answered_at)) : '' ?>
                                    </span>
                                </div>
                                <button type="button" onclick="toggleEditAnswer(<?= $q->id ?>)" style="background: transparent; border: none; color: #EA580C; font-size: 12px; font-weight: 700; cursor: pointer; text-decoration: underline;">
                                    Edit Answer
                                </button>
                            </div>
                            <div style="font-size: 13.5px; color: #1E293B; line-height: 1.5;" id="q-answer-text-<?= $q->id ?>">
                                <?= nl2br(View::e($q->answer)) ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Answer Form -->
                    <div id="q-answer-form-wrap-<?= $q->id ?>" style="<?= $isAnswered ? 'display: none;' : 'display: block;' ?> margin-top: 10px;">
                        <form method="POST" action="<?= url('/admin/questions/' . $q->id . '/answer') ?>" class="ajax-answer-form" data-qid="<?= $q->id ?>">
                            <?= View::csrf() ?>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                                <label style="display: block; font-size: 12.5px; font-weight: 700; color: #334155; margin: 0;">
                                    <?= $isAnswered ? 'Edit Store Answer:' : 'Answer the question:' ?>
                                </label>
                                <div id="q-dirty-badge-<?= $q->id ?>" style="display: none; align-items: center; gap: 5px; padding: 2px 8px; background: #FFFBEB; border: 1px solid #FCD34D; border-radius: 9999px; font-size: 11px; font-weight: 600; color: #B45309;">
                                    <span style="display: inline-block; width: 6px; height: 6px; border-radius: 50%; background: #F59E0B;"></span>
                                    <span>Unsaved Answer</span>
                                </div>
                            </div>
                            <textarea 
                                id="q-textarea-<?= $q->id ?>"
                                name="answer" 
                                rows="3" 
                                required 
                                data-original-val="<?= View::e($q->answer ?? '') ?>"
                                placeholder="Type the official answer for this product inquiry..." 
                                style="width: 100%; box-sizing: border-box; padding: 10px 14px; border: 1.5px solid #CBD5E1; border-radius: 8px; font-size: 13.5px; font-family: inherit; line-height: 1.5; outline: none; transition: border-color 0.2s;"
                                onfocus="this.style.borderColor='#EA580C';"
                                onblur="this.style.borderColor='#CBD5E1';"
                            ><?= View::e($q->answer ?? '') ?></textarea>

                            <div style="display: flex; justify-content: flex-end; gap: 8px; margin-top: 8px;">
                                <?php if ($isAnswered): ?>
                                    <button type="button" onclick="cancelEditAnswer(<?= $q->id ?>)" style="background: #F1F5F9; border: 1px solid #CBD5E1; color: #475569; padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer;">
                                        Cancel
                                    </button>
                                <?php endif; ?>
                                <button type="submit" style="background: #EA580C; color: #FFFFFF; border: none; padding: 8px 20px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 2px 6px rgba(234, 88, 12, 0.25);" onmouseover="this.style.background='#C2410C';" onmouseout="this.style.background='#EA580C';">
                                    <span><?= $isAnswered ? 'Update Answer' : 'Publish Answer' ?></span>
                                    <span>&rarr;</span>
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
            <?php endforeach; ?>
        </div>

        <!-- 4. Pagination -->
        <?php if ($totalPages > 1): ?>
            <div style="display: flex; justify-content: center; gap: 6px; margin-top: 36px;">
                <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                    <a href="/admin/questions?page=<?= $p ?>&status=<?= urlencode($currentStatus) ?>&search=<?= urlencode($search) ?>" 
                       style="padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: <?= $p === $currentPage ? '800' : '600' ?>; text-decoration: none; <?= $p === $currentPage ? 'background: #EA580C; color: #FFFFFF; box-shadow: 0 2px 6px rgba(234, 88, 12, 0.25);' : 'background: #FFFFFF; border: 1px solid #CBD5E1; color: #334155;' ?>">
                        <?= $p ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
    </div> <!-- /#questions-feed-container -->

</div>

<script>
function isQuestionDirty(qid) {
    var ta = document.getElementById('q-textarea-' + qid);
    if (!ta) return false;
    var current = (ta.value || '').trim();
    var original = (ta.dataset.originalVal || '').trim();
    return current !== original;
}

function updateQuestionDirtyBadge(qid) {
    var badge = document.getElementById('q-dirty-badge-' + qid);
    if (badge) {
        badge.style.display = isQuestionDirty(qid) ? 'inline-flex' : 'none';
    }
}

function isAnyQuestionDirty() {
    var dirty = false;
    document.querySelectorAll('.ajax-answer-form textarea[name="answer"]').forEach(function(ta) {
        var current = (ta.value || '').trim();
        var original = (ta.dataset.originalVal || '').trim();
        if (current !== original) dirty = true;
    });
    return dirty;
}

function toggleEditAnswer(qid) {
    var display = document.getElementById('q-answer-display-' + qid);
    var formWrap = document.getElementById('q-answer-form-wrap-' + qid);
    if (!formWrap) return;
    if (formWrap.style.display === 'none' || formWrap.style.display === '') {
        formWrap.style.display = 'block';
        if (display) display.style.display = 'none';
        var ta = document.getElementById('q-textarea-' + qid);
        if (ta) ta.focus();
    } else {
        formWrap.style.display = 'none';
        if (display) display.style.display = 'block';
    }
}

function cancelEditAnswer(qid) {
    if (isQuestionDirty(qid)) {
        if (window.AdminConfirm) {
            window.AdminConfirm({
                title: 'Discard Answer Edits?',
                message: 'You have entered answer text without publishing. Are you sure you want to discard your changes?',
                confirmText: 'Discard Changes',
                cancelText: 'Keep Editing',
                type: 'warning'
            }).then(function (confirmed) {
                if (confirmed) {
                    var ta = document.getElementById('q-textarea-' + qid);
                    if (ta) ta.value = ta.dataset.originalVal || '';
                    updateQuestionDirtyBadge(qid);
                    toggleEditAnswer(qid);
                }
            });
        } else {
            if (confirm('You have entered answer text without publishing. Discard changes?')) {
                var ta = document.getElementById('q-textarea-' + qid);
                if (ta) ta.value = ta.dataset.originalVal || '';
                updateQuestionDirtyBadge(qid);
                toggleEditAnswer(qid);
            }
        }
    } else {
        toggleEditAnswer(qid);
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('questions-search-input');
    const clearBtn = document.getElementById('search-clear-btn');
    const liveIndicator = document.getElementById('search-live-indicator');
    const filterForm = document.getElementById('questions-filter-form');
    const feedContainer = document.getElementById('questions-feed-container');
    const tabsContainer = document.getElementById('questions-tabs-container');
    const kpiGrid = document.getElementById('questions-kpi-grid');
    const resetBtn = document.getElementById('btn-reset-filters');

    let searchTimer = null;
    let abortController = null;

    function updateClearButton() {
        if (!clearBtn || !searchInput) return;
        clearBtn.style.display = searchInput.value.trim().length > 0 ? 'inline-flex' : 'none';
    }

    function bindFeedEvents() {
        // Monitor textarea inputs for dirty badge updates
        document.querySelectorAll('.ajax-answer-form').forEach(function(form) {
            var qid = form.getAttribute('data-qid');
            var ta = form.querySelector('textarea[name="answer"]');
            if (ta && qid) {
                ta.addEventListener('input', function() { updateQuestionDirtyBadge(qid); });
                ta.addEventListener('change', function() { updateQuestionDirtyBadge(qid); });
            }
        });

        // Handle AJAX answer submission for smooth interactive experience
        document.querySelectorAll('.ajax-answer-form').forEach(function(form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                var qid = this.getAttribute('data-qid');
                var ta = this.querySelector('textarea[name="answer"]');
                var formData = new FormData(this);
                var submitBtn = this.querySelector('button[type="submit"]');
                var originalText = submitBtn.innerHTML;
                submitBtn.disabled = true;
                submitBtn.innerHTML = 'Publishing...';

                fetch(this.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(function(res) { return res.json(); })
                .then(function(data) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                    if (data.success) {
                        if (ta) ta.dataset.originalVal = ta.value;
                        updateQuestionDirtyBadge(qid);
                        performLiveFilter();
                    } else {
                        alert(data.message || 'Failed to submit answer.');
                    }
                })
                .catch(function(err) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                    performLiveFilter();
                });
            });
        });
    }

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
                if (str !== '') {
                    params.set(key, str);
                }
            }
            params.set('page', '1');
            targetUrl = '<?= url('/admin/questions') ?>?' + params.toString();
        }

        if (!targetUrl) return;

        if (liveIndicator) liveIndicator.style.display = 'block';
        if (feedContainer) feedContainer.style.opacity = '0.55';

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

            // 1. Update Feed Container
            const newFeed = doc.getElementById('questions-feed-container');
            if (newFeed && feedContainer) {
                feedContainer.innerHTML = newFeed.innerHTML;
            }

            // 2. Update Tabs Container
            const newTabs = doc.getElementById('questions-tabs-container');
            if (newTabs && tabsContainer) {
                tabsContainer.innerHTML = newTabs.innerHTML;
            }

            // 3. Update KPI Grid
            const newKpis = doc.getElementById('questions-kpi-grid');
            if (newKpis && kpiGrid) {
                kpiGrid.innerHTML = newKpis.innerHTML;
            }

            // 4. Update Reset Button Visibility
            updateResetButtonVisibility();

            // 5. Update browser URL history seamlessly without reload
            window.history.replaceState({}, '', targetUrl);

            // 6. Rebind feed events
            bindFeedEvents();
        })
        .catch(err => {
            if (err.name !== 'AbortError') {
                console.error('Questions filter error:', err);
            }
        })
        .finally(() => {
            if (liveIndicator) liveIndicator.style.display = 'none';
            if (feedContainer) feedContainer.style.opacity = '1';
        });
    }

    function updateResetButtonVisibility() {
        if (!resetBtn || !filterForm) return;
        const searchVal = (searchInput ? searchInput.value : '').trim();
        const statusInput = filterForm.querySelector('input[name="status"]');
        const statusVal = (statusInput ? statusInput.value : '').trim();
        const hasFilters = searchVal !== '' || (statusVal !== '' && statusVal !== 'all');
        resetBtn.style.display = hasFilters ? 'inline-flex' : 'none';
    }

    function confirmIfDirtyAndRun(callback) {
        if (!isAnyQuestionDirty()) {
            callback();
            return;
        }

        const msg = 'You have entered answer text without publishing. If you leave now, your edits will be discarded.';

        if (window.AdminConfirm) {
            window.AdminConfirm({
                title: 'Discard Unsaved Answer?',
                message: msg,
                confirmText: 'Discard Changes',
                cancelText: 'Keep Editing',
                type: 'warning'
            }).then(function (confirmed) {
                if (confirmed) {
                    document.querySelectorAll('.ajax-answer-form textarea[name="answer"]').forEach(function(ta) {
                        ta.value = ta.dataset.originalVal || '';
                    });
                    callback();
                }
            });
        } else {
            if (confirm(msg)) {
                document.querySelectorAll('.ajax-answer-form textarea[name="answer"]').forEach(function(ta) {
                    ta.value = ta.dataset.originalVal || '';
                });
                callback();
            }
        }
    }

    // Input listener: typing live filters instantly while keeping focus
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            updateClearButton();
            updateResetButtonVisibility();
            if (searchTimer) clearTimeout(searchTimer);
            searchTimer = setTimeout(() => {
                confirmIfDirtyAndRun(() => performLiveFilter());
            }, 260);
        });

        searchInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                e.stopPropagation();
                if (searchTimer) clearTimeout(searchTimer);
                confirmIfDirtyAndRun(() => performLiveFilter());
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
            confirmIfDirtyAndRun(() => performLiveFilter());
        });
    }

    // Reset button click interceptor
    if (resetBtn) {
        resetBtn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            confirmIfDirtyAndRun(function() {
                if (searchInput) searchInput.value = '';
                const statusInput = filterForm?.querySelector('input[name="status"]');
                if (statusInput) statusInput.value = '';
                tabsContainer?.querySelectorAll('.status-tab-btn').forEach((t, idx) => {
                    t.classList.toggle('tab-btn-active', idx === 0);
                });
                updateClearButton();
                updateResetButtonVisibility();
                performLiveFilter('<?= url('/admin/questions') ?>');
            });
        });
    }

    // Intercept tab clicks inside tabs container (Live Tab Switching without reload)
    tabsContainer?.addEventListener('click', function (e) {
        const tabLink = e.target.closest('.status-tab-btn');
        if (!tabLink) return;
        const href = tabLink.getAttribute('href');
        if (href && (href.startsWith('/admin/questions') || href.includes('/admin/questions'))) {
            e.preventDefault();
            e.stopPropagation();
            confirmIfDirtyAndRun(function() {
                const urlObj = new URL(href, window.location.origin);
                const newStatus = urlObj.searchParams.get('status') || '';
                const statusInput = filterForm?.querySelector('input[name="status"]');
                if (statusInput) statusInput.value = newStatus;

                tabsContainer.querySelectorAll('.status-tab-btn').forEach(t => t.classList.remove('tab-btn-active'));
                tabLink.classList.add('tab-btn-active');

                updateResetButtonVisibility();
                performLiveFilter(href);
            });
        }
    });

    // Intercept pagination clicks or links inside feed container
    feedContainer?.addEventListener('click', function (e) {
        const link = e.target.closest('a');
        if (!link || !feedContainer.contains(link)) return;
        const href = link.getAttribute('href');
        if (href && (href.startsWith('/admin/questions') || href.includes('/admin/questions'))) {
            e.preventDefault();
            e.stopPropagation();
            confirmIfDirtyAndRun(function() {
                performLiveFilter(href);
            });
        }
    });

    // Intercept KPI card clicks
    kpiGrid?.addEventListener('click', function (e) {
        const cardLink = e.target.closest('.kpi-premium-card');
        if (!cardLink) return;
        const href = cardLink.getAttribute('href');
        if (href && (href.startsWith('/admin/questions') || href.includes('/admin/questions'))) {
            e.preventDefault();
            e.stopPropagation();
            confirmIfDirtyAndRun(function() {
                const urlObj = new URL(href, window.location.origin);
                const newStatus = urlObj.searchParams.get('status') || '';
                const statusInput = filterForm?.querySelector('input[name="status"]');
                if (statusInput) statusInput.value = newStatus;

                updateResetButtonVisibility();
                performLiveFilter(href);
            });
        }
    });

    // General link clicks departing page
    document.addEventListener('click', function (e) {
        if (!isAnyQuestionDirty()) return;

        const link = e.target.closest('a');
        if (!link) return;

        const href = link.getAttribute('href');
        if (!href || href.startsWith('#') || href.startsWith('javascript:')) return;
        if (link.getAttribute('target') === '_blank') return;

        const targetUrl = link.href;
        if (!targetUrl || targetUrl === window.location.href) return;

        e.preventDefault();
        e.stopPropagation();
        confirmIfDirtyAndRun(function () {
            window.location.href = targetUrl;
        });
    }, true);

    // Browser tab close protection
    window.addEventListener('beforeunload', function (e) {
        if (isAnyQuestionDirty()) {
            e.preventDefault();
            e.returnValue = '';
            return '';
        }
    });

    filterForm?.addEventListener('submit', function (e) {
        e.preventDefault();
        e.stopPropagation();
        if (searchTimer) clearTimeout(searchTimer);
        confirmIfDirtyAndRun(() => performLiveFilter());
    });

    updateClearButton();
    updateResetButtonVisibility();
    bindFeedEvents();
});
</script>
