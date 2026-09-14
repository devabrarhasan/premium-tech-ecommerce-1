<?php
/**
 * Admin Reviews Moderation View (PRD Section 93 & Worklog Step 34)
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

<style>
.admin-reviews-page { max-width: 1400px; margin: 0 auto; padding-bottom: 40px; }
.admin-page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px; }
.admin-page-title { font-size: 22px; font-weight: 700; color: #FFF; margin-bottom: 4px; }
.admin-page-subtitle { font-size: 13px; color: var(--admin-muted); }

.admin-alert { padding: 12px 16px; border-radius: 8px; font-size: 13px; margin-bottom: 20px; display: flex; align-items: center; gap: 8px; }
.admin-alert-success { background: rgba(16, 185, 129, 0.12); border: 1px solid rgba(16, 185, 129, 0.3); color: #34D399; }
.admin-alert-info { background: rgba(59, 130, 246, 0.12); border: 1px solid rgba(59, 130, 246, 0.3); color: #60A5FA; }
.admin-alert-danger { background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.3); color: #F87171; }

.admin-kpi-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 24px; }
.admin-kpi-card { background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 20px; display: flex; align-items: center; gap: 16px; }
.kpi-icon-wrap { width: 48px; height: 48px; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.kpi-info { display: flex; flex-direction: column; gap: 4px; }
.kpi-label { font-size: 11px; font-weight: 600; color: var(--admin-muted); text-transform: uppercase; letter-spacing: 0.04em; }
.kpi-value { font-size: 22px; font-weight: 700; color: #FFF; line-height: 1.1; }

/* Status Tabs Nav (PRD Section 93: Pending, Approved, Rejected) */
.admin-tabs-nav { display: flex; gap: 8px; overflow-x: auto; padding-bottom: 8px; margin-bottom: 20px; -webkit-overflow-scrolling: touch; }
.admin-tab-pill { padding: 7px 14px; background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 20px; color: var(--admin-muted); text-decoration: none; font-size: 12px; font-weight: 500; display: inline-flex; align-items: center; gap: 6px; white-space: nowrap; transition: all 0.15s; }
.admin-tab-pill:hover { background: rgba(255,255,255,0.05); color: #FFF; }
.admin-tab-pill.active { background: var(--admin-accent); border-color: var(--admin-accent); color: #FFF; }
.tab-count { background: rgba(255,255,255,0.15); padding: 1px 6px; border-radius: 9999px; font-size: 10px; font-weight: 600; }
.admin-tab-pill.active .tab-count { background: rgba(255,255,255,0.25); color: #FFF; }

.admin-card { background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; overflow: hidden; margin-bottom: 20px; }
.filter-card { padding: 16px; }
.reviews-filter-form { display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end; }
.filter-field { display: flex; flex-direction: column; gap: 6px; }
.search-field { flex: 1; min-width: 220px; }
.filter-field label { font-size: 11px; font-weight: 600; color: var(--admin-muted); text-transform: uppercase; }
.input-with-icon { position: relative; }
.input-with-icon svg { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: var(--admin-muted); }
.input-with-icon input { width: 100%; padding: 8px 12px 8px 32px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 6px; color: #FFF; font-size: 13px; }
.filter-field select { padding: 8px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 6px; color: #FFF; font-size: 13px; }
.filter-actions { display: flex; gap: 8px; align-items: center; }

.bulk-actions-strip { display: flex; align-items: center; gap: 12px; padding: 12px 20px; background: #0E1117; border-bottom: 1px solid var(--admin-border); font-size: 13px; }
.bulk-select { padding: 6px 10px; background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 6px; color: #FFF; font-size: 12px; }

.admin-btn { padding: 8px 16px; border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; transition: background 0.15s; border: none; }
.admin-btn-primary { background: var(--admin-accent); color: #FFF; }
.admin-btn-primary:hover { background: var(--admin-accent-hover); }
.admin-btn-secondary { background: #0E1117; border: 1px solid var(--admin-border); color: #FFF; }
.admin-btn-secondary:hover { background: rgba(255,255,255,0.05); }
.btn-sm { padding: 5px 10px; font-size: 12px; border-radius: 5px; }
.btn-approve { background: rgba(16, 185, 129, 0.15); color: #34D399; border: 1px solid rgba(16, 185, 129, 0.3); }
.btn-approve:hover { background: rgba(16, 185, 129, 0.25); color: #FFF; }
.btn-reject { background: rgba(245, 158, 11, 0.15); color: #FBBF24; border: 1px solid rgba(245, 158, 11, 0.3); }
.btn-reject:hover { background: rgba(245, 158, 11, 0.25); color: #FFF; }
.btn-delete { background: rgba(239, 68, 68, 0.15); color: #F87171; border: 1px solid rgba(239, 68, 68, 0.3); }
.btn-delete:hover { background: rgba(239, 68, 68, 0.25); color: #FFF; }

.table-responsive { overflow-x: auto; }
.admin-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.admin-table th { background: #0E1117; padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; text-transform: uppercase; color: var(--admin-muted); border-bottom: 1px solid var(--admin-border); }
.admin-table td { padding: 14px 16px; border-bottom: 1px solid var(--admin-border); vertical-align: top; }
.admin-table tr:hover td { background: rgba(255, 255, 255, 0.02); }

.prod-cell { display: flex; align-items: center; gap: 12px; max-width: 260px; }
.prod-thumb { width: 44px; height: 44px; border-radius: 8px; object-fit: cover; border: 1px solid var(--admin-border); flex-shrink: 0; }
.prod-thumb-placeholder { width: 44px; height: 44px; border-radius: 8px; background: #0E1117; border: 1px solid var(--admin-border); display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; }
.prod-info { display: flex; flex-direction: column; gap: 2px; }
.prod-name { color: #FFF; font-weight: 600; font-size: 13px; text-decoration: none; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
.prod-name:hover { color: #60A5FA; text-decoration: underline; }

.reviewer-cell { display: flex; flex-direction: column; gap: 3px; min-width: 140px; }
.reviewer-name { color: #FFF; font-weight: 600; font-size: 13px; }
.reviewer-email { color: var(--admin-muted); font-size: 11px; }
.verified-tag { display: inline-flex; align-items: center; gap: 4px; font-size: 10px; font-weight: 600; color: #34D399; background: rgba(16, 185, 129, 0.12); padding: 1px 6px; border-radius: 4px; width: fit-content; }

.review-cell { display: flex; flex-direction: column; gap: 4px; max-width: 380px; }
.rating-stars { color: #FBBF24; font-size: 13px; letter-spacing: 1px; }
.review-title { color: #E2E8F0; font-weight: 600; font-size: 13px; }
.review-comment { color: var(--admin-muted); font-size: 12px; line-height: 1.4; margin: 0; word-break: break-word; }

.status-pill { font-size: 11px; font-weight: 600; padding: 3px 9px; border-radius: 9999px; text-transform: capitalize; display: inline-block; width: fit-content; }
.status-pill.status-approved { background: rgba(16, 185, 129, 0.15); color: #34D399; border: 1px solid rgba(16, 185, 129, 0.3); }
.status-pill.status-pending { background: rgba(245, 158, 11, 0.15); color: #FBBF24; border: 1px solid rgba(245, 158, 11, 0.3); }
.status-pill.status-rejected { background: rgba(239, 68, 68, 0.15); color: #F87171; border: 1px solid rgba(239, 68, 68, 0.3); }

.action-buttons-group { display: flex; gap: 6px; align-items: center; flex-wrap: wrap; justify-content: flex-end; }
.action-form { margin: 0; display: inline; }

.table-empty-cell { padding: 48px 20px; text-align: center; color: var(--admin-muted); }
.empty-state-wrap { display: flex; flex-direction: column; align-items: center; gap: 8px; }

.admin-pagination-bar { display: flex; justify-content: space-between; align-items: center; padding: 14px 20px; border-top: 1px solid var(--admin-border); flex-wrap: wrap; gap: 12px; font-size: 13px; }
.pagination-info { color: var(--admin-muted); }
.pagination-links { display: flex; gap: 4px; align-items: center; }
.page-link { padding: 5px 10px; border-radius: 5px; background: #0E1117; border: 1px solid var(--admin-border); color: #FFF; text-decoration: none; font-size: 12px; }
.page-link.active { background: var(--admin-accent); border-color: var(--admin-accent); }
</style>

<div class="admin-reviews-page">
    <!-- Header -->
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-title">Reviews Moderation</h1>
            <p class="admin-page-subtitle">Curate customer reviews, moderate social proof, and manage verified ratings.</p>
        </div>
    </div>

    <!-- Flash Messages -->
    <?php if ($msg = Session::getFlash('success')): ?>
        <div class="admin-alert admin-alert-success">
            <span>✓</span> <?= View::e($msg) ?>
        </div>
    <?php endif; ?>
    <?php if ($msg = Session::getFlash('info')): ?>
        <div class="admin-alert admin-alert-info">
            <span>ℹ</span> <?= View::e($msg) ?>
        </div>
    <?php endif; ?>
    <?php if ($msg = Session::getFlash('error')): ?>
        <div class="admin-alert admin-alert-danger">
            <span>⚠️</span> <?= View::e($msg) ?>
        </div>
    <?php endif; ?>

    <!-- KPI Metric Cards -->
    <div class="admin-kpi-grid">
        <div class="admin-kpi-card">
            <div class="kpi-icon-wrap" style="background: rgba(37, 99, 235, 0.15); color: #60A5FA;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
            </div>
            <div class="kpi-info">
                <span class="kpi-label">Total Reviews</span>
                <span class="kpi-value"><?= number_format($kpis['total_reviews'] ?? 0) ?></span>
            </div>
        </div>

        <div class="admin-kpi-card">
            <div class="kpi-icon-wrap" style="background: rgba(245, 158, 11, 0.15); color: #FBBF24;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
            </div>
            <div class="kpi-info">
                <span class="kpi-label">Pending Moderation</span>
                <span class="kpi-value" style="color: #FBBF24;"><?= number_format($kpis['pending_reviews'] ?? 0) ?></span>
            </div>
        </div>

        <div class="admin-kpi-card">
            <div class="kpi-icon-wrap" style="background: rgba(16, 185, 129, 0.15); color: #34D399;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            </div>
            <div class="kpi-info">
                <span class="kpi-label">Approved Reviews</span>
                <span class="kpi-value" style="color: #34D399;"><?= number_format($kpis['approved_reviews'] ?? 0) ?></span>
            </div>
        </div>

        <div class="admin-kpi-card">
            <div class="kpi-icon-wrap" style="background: rgba(251, 191, 36, 0.15); color: #FBBF24;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
            </div>
            <div class="kpi-info">
                <span class="kpi-label">Average Store Rating</span>
                <span class="kpi-value"><?= number_format((float) ($kpis['average_rating'] ?? 0.0), 1) ?> ★</span>
            </div>
        </div>
    </div>

    <!-- Status Tabs (PRD Section 93: Tabs: Pending, Approved, Rejected) -->
    <div class="admin-tabs-nav">
        <?php
        $baseParams = $filters;
        unset($baseParams['status']);
        $makeTabUrl = function(string $status) use ($baseParams) {
            $p = array_merge($baseParams, ['status' => $status, 'page' => 1]);
            return '/admin/reviews?' . http_build_query($p);
        };
        ?>
        <a href="<?= $makeTabUrl('pending') ?>" class="admin-tab-pill <?= $currentStatus === 'pending' ? 'active' : '' ?>">
            <span>Pending Moderation</span>
            <span class="tab-count" style="background: rgba(245, 158, 11, 0.3); color: #FBBF24;"><?= (int) ($tabCounts['pending'] ?? 0) ?></span>
        </a>
        <a href="<?= $makeTabUrl('approved') ?>" class="admin-tab-pill <?= $currentStatus === 'approved' ? 'active' : '' ?>">
            <span>Approved</span>
            <span class="tab-count" style="background: rgba(16, 185, 129, 0.3); color: #34D399;"><?= (int) ($tabCounts['approved'] ?? 0) ?></span>
        </a>
        <a href="<?= $makeTabUrl('rejected') ?>" class="admin-tab-pill <?= $currentStatus === 'rejected' ? 'active' : '' ?>">
            <span>Rejected</span>
            <span class="tab-count" style="background: rgba(239, 68, 68, 0.3); color: #F87171;"><?= (int) ($tabCounts['rejected'] ?? 0) ?></span>
        </a>
        <a href="<?= $makeTabUrl('all') ?>" class="admin-tab-pill <?= $currentStatus === 'all' ? 'active' : '' ?>">
            <span>All Reviews</span>
            <span class="tab-count"><?= (int) ($tabCounts['all'] ?? 0) ?></span>
        </a>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="admin-card filter-card">
        <form method="GET" action="/admin/reviews" class="reviews-filter-form">
            <input type="hidden" name="status" value="<?= View::e($currentStatus) ?>">

            <!-- Search Field -->
            <div class="filter-field search-field">
                <label for="searchInput">Search Reviews</label>
                <div class="input-with-icon">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    <input type="text" id="searchInput" name="search" value="<?= View::e($filters['search'] ?? '') ?>" placeholder="Product name, customer name, review text...">
                </div>
            </div>

            <!-- Star Rating Filter -->
            <div class="filter-field">
                <label for="ratingSelect">Star Rating</label>
                <select id="ratingSelect" name="rating">
                    <option value="all" <?= $currentRating === 'all' ? 'selected' : '' ?>>All Ratings</option>
                    <option value="5" <?= $currentRating === '5' ? 'selected' : '' ?>>5 Stars (★★★★★)</option>
                    <option value="4" <?= $currentRating === '4' ? 'selected' : '' ?>>4 Stars (★★★★☆)</option>
                    <option value="3" <?= $currentRating === '3' ? 'selected' : '' ?>>3 Stars (★★★☆☆)</option>
                    <option value="2" <?= $currentRating === '2' ? 'selected' : '' ?>>2 Stars (★★☆☆☆)</option>
                    <option value="1" <?= $currentRating === '1' ? 'selected' : '' ?>>1 Star (★☆☆☆☆)</option>
                </select>
            </div>

            <!-- Sort By -->
            <div class="filter-field">
                <label for="sortSelect">Sort Order</label>
                <select id="sortSelect" name="sort">
                    <option value="newest" <?= $currentSort === 'newest' ? 'selected' : '' ?>>Newest First</option>
                    <option value="oldest" <?= $currentSort === 'oldest' ? 'selected' : '' ?>>Oldest First</option>
                    <option value="rating_desc" <?= $currentSort === 'rating_desc' ? 'selected' : '' ?>>Highest Rating</option>
                    <option value="rating_asc" <?= $currentSort === 'rating_asc' ? 'selected' : '' ?>>Lowest Rating</option>
                </select>
            </div>

            <!-- Filter Buttons -->
            <div class="filter-actions">
                <button type="submit" class="admin-btn admin-btn-primary">
                    <span>🔍</span> Filter
                </button>
                <?php if (!empty($filters['search']) || ($filters['rating'] ?? 'all') !== 'all' || ($filters['sort'] ?? 'newest') !== 'newest'): ?>
                    <a href="/admin/reviews?status=<?= View::e($currentStatus) ?>" class="admin-btn admin-btn-secondary">Reset</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Reviews Table with Bulk Actions -->
    <form method="POST" action="/admin/reviews/bulk" id="bulkForm">
        <input type="hidden" name="csrf_token" value="<?= View::e(Csrf::token()) ?>">

        <div class="admin-card">
            <!-- Bulk Action Strip -->
            <div class="bulk-actions-strip">
                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; color: var(--admin-muted);">
                    <input type="checkbox" id="selectAll" style="cursor: pointer;"> Select All
                </label>
                <span style="color: var(--admin-border);">|</span>
                <select name="action" class="bulk-select" required>
                    <option value="">Bulk Actions...</option>
                    <option value="approve">Approve Selected</option>
                    <option value="reject">Reject Selected</option>
                    <option value="delete">Delete Selected</option>
                </select>
                <button type="submit" class="admin-btn admin-btn-secondary btn-sm" onclick="return confirm('Apply bulk action to selected reviews?')">
                    Apply
                </button>
            </div>

            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th style="width: 30px;"></th>
                            <th>Product</th>
                            <th>Reviewer</th>
                            <th>Rating &amp; Feedback</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th style="text-align: right; min-width: 170px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($reviews)): ?>
                            <tr>
                                <td colspan="7" class="table-empty-cell">
                                    <div class="empty-state-wrap">
                                        <span style="font-size: 32px;">⭐</span>
                                        <strong style="color: #FFF;">No reviews found</strong>
                                        <p style="font-size: 12px; margin: 0;">No reviews match the current status tab or search filters.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($reviews as $r): ?>
                                <?php
                                $statusClass = match (strtolower((string) $r['status'])) {
                                    'approved' => 'status-approved',
                                    'pending' => 'status-pending',
                                    'rejected' => 'status-rejected',
                                    default => 'status-pending',
                                };
                                ?>
                                <tr>
                                    <!-- Checkbox for Bulk Action -->
                                    <td>
                                        <input type="checkbox" name="review_ids[]" value="<?= (int) $r['id'] ?>" class="review-checkbox">
                                    </td>

                                    <!-- Product Info -->
                                    <td>
                                        <div class="prod-cell">
                                            <?php if (!empty($r['product_thumbnail'])): ?>
                                                <img src="<?= View::e($r['product_thumbnail']) ?>" alt="<?= View::e($r['product_name']) ?>" class="prod-thumb">
                                            <?php else: ?>
                                                <div class="prod-thumb-placeholder">📦</div>
                                            <?php endif; ?>
                                            <div class="prod-info">
                                                <a href="/product/<?= View::e($r['product_slug']) ?>" target="_blank" class="prod-name">
                                                    <?= View::e($r['product_name']) ?>
                                                </a>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Reviewer Info -->
                                    <td>
                                        <div class="reviewer-cell">
                                            <span class="reviewer-name"><?= View::e($r['customer_name']) ?></span>
                                            <?php if (!empty($r['customer_email'])): ?>
                                                <span class="reviewer-email"><?= View::e($r['customer_email']) ?></span>
                                            <?php endif; ?>
                                            <?php if (!empty($r['is_verified_purchase'])): ?>
                                                <span class="verified-tag">✓ Verified Buyer</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>

                                    <!-- Rating & Feedback -->
                                    <td>
                                        <div class="review-cell">
                                            <div class="rating-stars">
                                                <?= str_repeat('★', (int) $r['rating']) . str_repeat('☆', max(0, 5 - (int) $r['rating'])) ?>
                                                <span style="color: var(--admin-muted); font-size: 11px; margin-left: 4px;">
                                                    (<?= (int) $r['rating'] ?>/5)
                                                </span>
                                            </div>
                                            <?php if (!empty($r['title'])): ?>
                                                <div class="review-title">"<?= View::e($r['title']) ?>"</div>
                                            <?php endif; ?>
                                            <p class="review-comment"><?= nl2br(View::e($r['comment'])) ?></p>
                                        </div>
                                    </td>

                                    <!-- Status Pill -->
                                    <td>
                                        <span class="status-pill <?= $statusClass ?>">
                                            <?= View::e(ucfirst((string) $r['status'])) ?>
                                        </span>
                                    </td>

                                    <!-- Submission Date -->
                                    <td>
                                        <span style="color: var(--admin-muted); font-size: 12px; white-space: nowrap;">
                                            <?= date('M d, Y', strtotime((string) $r['created_at'])) ?>
                                        </span>
                                    </td>

                                    <!-- Quick Moderation Actions (PRD Section 93: Approve, Reject, Delete) -->
                                    <td style="text-align: right;">
                                        <div class="action-buttons-group">
                                            <?php if ($r['status'] !== 'approved'): ?>
                                                <button type="submit" formaction="/admin/reviews/<?= (int) $r['id'] ?>/approve" class="admin-btn btn-sm btn-approve" title="Approve review and publish">
                                                    ✓ Approve
                                                </button>
                                            <?php endif; ?>

                                            <?php if ($r['status'] !== 'rejected'): ?>
                                                <button type="submit" formaction="/admin/reviews/<?= (int) $r['id'] ?>/reject" class="admin-btn btn-sm btn-reject" title="Reject review">
                                                    ✕ Reject
                                                </button>
                                            <?php endif; ?>

                                            <button type="submit" formaction="/admin/reviews/<?= (int) $r['id'] ?>/delete" class="admin-btn btn-sm btn-delete" onclick="return confirm('Permanently delete review #<?= (int) $r['id'] ?>?')" title="Permanently delete review">
                                                🗑
                                            </button>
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
                <div class="admin-pagination-bar">
                    <div class="pagination-info">
                        Showing <strong><?= count($reviews) ?></strong> of <strong><?= number_format($total) ?></strong> reviews
                    </div>
                    <div class="pagination-links">
                        <?php
                        $queryParams = $_GET;
                        if ($currentPage > 1):
                            $queryParams['page'] = $currentPage - 1;
                        ?>
                            <a href="/admin/reviews?<?= http_build_query($queryParams) ?>" class="page-link">‹ Prev</a>
                        <?php endif; ?>

                        <?php for ($p = 1; $p <= $totalPages; $p++): 
                            if ($p === 1 || $p === $totalPages || abs($p - $currentPage) <= 2):
                                $queryParams['page'] = $p;
                        ?>
                            <a href="/admin/reviews?<?= http_build_query($queryParams) ?>" class="page-link <?= $p === $currentPage ? 'active' : '' ?>">
                                <?= $p ?>
                            </a>
                        <?php elseif ($p === 2 || $p === $totalPages - 1): ?>
                            <span style="color: var(--admin-muted); padding: 0 4px;">…</span>
                        <?php endif; endfor; ?>

                        <?php if ($currentPage < $totalPages): 
                            $queryParams['page'] = $currentPage + 1;
                        ?>
                            <a href="/admin/reviews?<?= http_build_query($queryParams) ?>" class="page-link">Next ›</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var selectAll = document.getElementById('selectAll');
    var checkboxes = document.querySelectorAll('.review-checkbox');

    if (selectAll) {
        selectAll.addEventListener('change', function() {
            checkboxes.forEach(function(cb) {
                cb.checked = selectAll.checked;
            });
        });
    }
});
</script>
