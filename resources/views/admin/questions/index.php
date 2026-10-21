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
    </style>

    <!-- 2. Top 3 KPI Cards for the 3 Status Tabs (Dashboard Live Performance UI/UX Pattern) -->
    <div class="kpi-cards-grid">
        
        <!-- Card 1: All Questions (Orangish Theme) -->
        <a href="/admin/questions?search=<?= urlencode($search) ?>" class="kpi-premium-card" style="text-decoration: none; border-top: 3.5px solid #EA580C !important; border-top-color: #EA580C !important; <?= empty($currentStatus) ? 'box-shadow: 0 4px 16px rgba(234, 88, 12, 0.15);' : '' ?>">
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
        <a href="/admin/questions?status=pending&search=<?= urlencode($search) ?>" class="kpi-premium-card" style="text-decoration: none; border-top: 3.5px solid #F59E0B !important; border-top-color: #F59E0B !important; <?= $currentStatus === 'pending' ? 'box-shadow: 0 4px 16px rgba(245, 158, 11, 0.15);' : '' ?>">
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
        <a href="/admin/questions?status=answered&search=<?= urlencode($search) ?>" class="kpi-premium-card" style="text-decoration: none; border-top: 3.5px solid #10B981 !important; border-top-color: #10B981 !important; <?= $currentStatus === 'answered' ? 'box-shadow: 0 4px 16px rgba(16, 185, 129, 0.15);' : '' ?>">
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
        <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
            <?php $isAll = empty($currentStatus); ?>
            <a href="/admin/questions?search=<?= urlencode($search) ?>" class="status-tab-btn <?= $isAll ? 'tab-btn-active' : '' ?>">
                <span>All Questions</span>
                <span class="tab-btn-badge"><?= number_format((int) ($totalAll ?? $total)) ?></span>
            </a>

            <?php $isPending = ($currentStatus === 'pending'); ?>
            <a href="/admin/questions?status=pending&search=<?= urlencode($search) ?>" class="status-tab-btn <?= $isPending ? 'tab-btn-active' : '' ?>">
                <span>Pending Answers</span>
                <span class="tab-btn-badge"><?= (int) $pendingCount ?></span>
            </a>

            <?php $isAnswered = ($currentStatus === 'answered'); ?>
            <a href="/admin/questions?status=answered&search=<?= urlencode($search) ?>" class="status-tab-btn <?= $isAnswered ? 'tab-btn-active' : '' ?>">
                <span>Answered</span>
                <span class="tab-btn-badge"><?= number_format((int) ($answeredCount ?? max(0, ($totalAll ?? $total) - $pendingCount))) ?></span>
            </a>
        </div>

        <form method="GET" action="/admin/questions" style="display: flex; gap: 8px; align-items: center;">
            <?php if (!empty($currentStatus)): ?>
                <input type="hidden" name="status" value="<?= View::e($currentStatus) ?>">
            <?php endif; ?>
            <input 
                type="text" 
                name="search" 
                value="<?= View::e($search) ?>" 
                placeholder="Search question, customer, product..." 
                style="padding: 7px 12px; border: 1.5px solid #CBD5E1; border-radius: 8px; font-size: 13px; width: 260px; outline: none; transition: border-color 0.15s;"
                onfocus="this.style.borderColor='#EA580C'; this.style.boxShadow='0 0 0 3px rgba(234, 88, 12, 0.08)';"
                onblur="this.style.borderColor='#CBD5E1'; this.style.boxShadow='none';"
            >
            <button type="submit" style="background: #EA580C; color: #FFFFFF; border: none; padding: 7px 14px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; transition: background 0.15s;" onmouseover="this.style.background='#C2410C';" onmouseout="this.style.background='#EA580C';">
                Search
            </button>
            <?php if (!empty($search) || !empty($currentStatus)): ?>
                <a href="/admin/questions" style="font-size: 12.5px; color: #EA580C; text-decoration: underline; margin-left: 4px;">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- 3. Question Cards Feed -->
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
                <?php if ($hasFilterActive): ?>
                    <a href="/admin/questions" class="btn-clear-empty">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                        <span>Clear Active Filters</span>
                    </a>
                <?php endif; ?>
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

                            <form method="POST" action="/admin/questions/<?= $q->id ?>/delete" onsubmit="return confirm('Delete this question permanently?');" style="margin: 0; display: inline-block;">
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
                        <form method="POST" action="/admin/questions/<?= $q->id ?>/answer" class="ajax-answer-form" data-qid="<?= $q->id ?>">
                            <?= View::csrf() ?>
                            <label style="display: block; font-size: 12.5px; font-weight: 700; color: #334155; margin-bottom: 6px;">
                                <?= $isAnswered ? 'Edit Store Answer:' : 'Answer the question:' ?>
                            </label>
                            <textarea 
                                name="answer" 
                                rows="3" 
                                required 
                                placeholder="Type the official answer for this product inquiry..." 
                                style="width: 100%; box-sizing: border-box; padding: 10px 14px; border: 1.5px solid #CBD5E1; border-radius: 8px; font-size: 13.5px; font-family: inherit; line-height: 1.5; outline: none; transition: border-color 0.2s;"
                                onfocus="this.style.borderColor='#EA580C';"
                                onblur="this.style.borderColor='#CBD5E1';"
                            ><?= View::e($q->answer ?? '') ?></textarea>

                            <div style="display: flex; justify-content: flex-end; gap: 8px; margin-top: 8px;">
                                <?php if ($isAnswered): ?>
                                    <button type="button" onclick="toggleEditAnswer(<?= $q->id ?>)" style="background: #F1F5F9; border: 1px solid #CBD5E1; color: #475569; padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer;">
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

</div>

<script>
function toggleEditAnswer(qid) {
    var display = document.getElementById('q-answer-display-' + qid);
    var formWrap = document.getElementById('q-answer-form-wrap-' + qid);
    if (!formWrap) return;
    if (formWrap.style.display === 'none' || formWrap.style.display === '') {
        formWrap.style.display = 'block';
        if (display) display.style.display = 'none';
    } else {
        formWrap.style.display = 'none';
        if (display) display.style.display = 'block';
    }
}

// Handle AJAX answer submission for smooth interactive experience
document.querySelectorAll('.ajax-answer-form').forEach(function(form) {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        var qid = this.getAttribute('data-qid');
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
                window.location.reload();
            } else {
                alert(data.message || 'Failed to submit answer.');
            }
        })
        .catch(function(err) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
            window.location.reload();
        });
    });
});
</script>
