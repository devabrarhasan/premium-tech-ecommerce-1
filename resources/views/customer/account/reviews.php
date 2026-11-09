<?php
    /**
     * Customer Reviews View (User Panel)
     * Exactly 2 System Tabs:
     * 1. Pending Review (Awaiting admin approval)
     * 2. Approved Review (Approved and live on store)
     * 
     * @var object|array $user
     * @var array $allReviews
     * @var array $pendingReviews
     * @var array $approvedReviews
     * @var int $wishlistCount
     * @var int $unreadNotificationsCount
     * @var string $activeTab
     * @var array $breadcrumbs
     * @var string $pageTitle
     */
    use App\Core\View;
    use App\Core\Session;

    $allReviews = $allReviews ?? $submittedReviews ?? [];
    $pendingReviews = $pendingReviews ?? [];
    $approvedReviews = $approvedReviews ?? [];

    // Fallback if not partitioned by controller
    if (empty($pendingReviews) && empty($approvedReviews) && !empty($allReviews)) {
        foreach ($allReviews as $r) {
            $st = strtolower(is_object($r) ? ($r->status ?? 'pending') : ($r['status'] ?? 'pending'));
            if ($st === 'approved') {
                $approvedReviews[] = $r;
            } else {
                $pendingReviews[] = $r;
            }
        }
    }

    $cPending = count($pendingReviews);
    $cApproved = count($approvedReviews);
    $totalSubmitted = count($allReviews);

    // Initial Tab Selection: Query parameter or sensible default
    $currentSubTab = $_GET['tab'] ?? 'pending';
    if (!in_array($currentSubTab, ['pending', 'approved'], true)) {
        $currentSubTab = ($cPending === 0 && $cApproved > 0) ? 'approved' : 'pending';
    }
?>

<div class="account-page-container">
    <div class="container">

        <!-- Breadcrumb Navigation -->
        <nav class="breadcrumb-nav" aria-label="Breadcrumb">
            <ol class="breadcrumb-list">
                <?php foreach ($breadcrumbs as $crumb): ?>
                    <li class="breadcrumb-item <?= $crumb['url'] === null ? 'active' : '' ?>">
                        <?php if ($crumb['url'] !== null): ?>
                            <a href="<?= View::e($crumb['url']) ?>"><?= View::e($crumb['name']) ?></a>
                        <?php else: ?>
                            <span><?= View::e($crumb['name']) ?></span>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ol>
        </nav>

        <div class="account-layout-grid">

            <!-- Sidebar Partial -->
            <?php require __DIR__ . '/partials/sidebar.php'; ?>

            <!-- Main Reviews Content -->
            <main class="account-main-content">

                <!-- Section Header -->
                <div class="account-section-header reviews-header-flex">
                    <div class="section-title-wrap">
                        <div class="reviews-title-row">
                            <h1 class="page-main-heading">My Reviews & Ratings</h1>
                            <span class="user-orders-total-badge" id="reviews-total-badge">
                                <?= $totalSubmitted ?> <?= $totalSubmitted === 1 ? 'Review' : 'Reviews' ?>
                            </span>
                        </div>
                        <p class="section-subtitle">
                            View and manage all your submitted product reviews and ratings across your account.
                        </p>
                    </div>

                    <div class="header-actions">
                        <a href="<?= url('/shop') ?>" class="btn btn-secondary btn-sm browse-catalog-btn">
                            <span>Browse Shop</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="9 18 15 12 9 6"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Flash Notifications -->
                <?php if ($flashSuccess = Session::getFlash('success')): ?>
                    <div class="account-alert alert-success" role="alert" style="margin-bottom: 20px;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                            <polyline points="22 4 12 14.01 9 11.01"/>
                        </svg>
                        <span><?= View::e($flashSuccess) ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($flashError = Session::getFlash('error')): ?>
                    <div class="account-alert alert-danger" role="alert" style="margin-bottom: 20px;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        <span><?= View::e($flashError) ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($flashInfo = Session::getFlash('info')): ?>
                    <div class="account-alert alert-info" role="alert" style="margin-bottom: 20px; background: #FFF7ED; border: 1px solid #FED7AA; color: #C2410C;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="16" x2="12" y2="12"/>
                            <line x1="12" y1="8" x2="12.01" y2="8"/>
                        </svg>
                        <span><?= View::e($flashInfo) ?></span>
                    </div>
                <?php endif; ?>

                <!-- 2 Exactly Required Review Tabs (Coupons Structure) -->
                <div class="coupon-tabs-container orders-filter-bar" style="margin-bottom: 24px;">
                    <div class="coupon-filter-nav order-filter-tabs">
                        <button type="button" 
                                class="coupon-tab-btn order-filter-pill <?= $currentSubTab === 'pending' ? 'active' : '' ?>" 
                                id="tab-btn-pending"
                                onclick="switchReviewTab('pending', this)">
                            <div class="tab-btn-content">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"/>
                                    <polyline points="12 6 12 12 14 14"/>
                                </svg>
                                <span class="tab-label-text">Pending Review</span>
                                <span class="tab-count-badge pill-count" id="count-pending"><?= $cPending ?></span>
                            </div>
                        </button>
                        <button type="button" 
                                class="coupon-tab-btn order-filter-pill <?= $currentSubTab === 'approved' ? 'active' : '' ?>" 
                                id="tab-btn-approved"
                                onclick="switchReviewTab('approved', this)">
                            <div class="tab-btn-content">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                    <polyline points="22 4 12 14.01 9 11.01"/>
                                </svg>
                                <span class="tab-label-text">Approved Review</span>
                                <span class="tab-count-badge pill-count" id="count-approved"><?= $cApproved ?></span>
                            </div>
                        </button>
                    </div>
                </div>

                <!-- ======================================================== -->
                <!-- TAB 1: PENDING REVIEW                                    -->
                <!-- ======================================================== -->
                <div class="tab-content-panel" id="panel-pending" style="<?= $currentSubTab === 'pending' ? 'display: block;' : 'display: none;' ?>">
                    <?php if ($cPending === 0): ?>
                        <div class="account-empty-card account-empty-state">
                            <div class="empty-state-icon review-empty-icon amber-light">
                                <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <circle cx="12" cy="12" r="10"/>
                                    <polyline points="12 6 12 12 16 14"/>
                                </svg>
                            </div>
                            <h2 class="empty-state-title">No Pending Reviews</h2>
                            <p class="empty-state-desc">
                                You do not have any reviews awaiting moderation. All your submitted reviews have either been approved or you haven't written any new ones yet.
                            </p>
                            <a href="<?= url('/shop') ?>" class="btn btn-secondary">
                                <span>Explore Tech Products</span>
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="customer-reviews-list">
                            <?php foreach ($pendingReviews as $rev): ?>
                                <?php 
                                    $revId = is_object($rev) ? (int) $rev->id : (int) ($rev['id'] ?? 0);
                                    $ratingVal = is_object($rev) ? (int) ($rev->rating ?? 5) : (int) ($rev['rating'] ?? 5);
                                    $createdAt = is_object($rev) ? ($rev->created_at ?? '') : ($rev['created_at'] ?? '');
                                    $createdDate = !empty($createdAt) ? date('M d, Y', strtotime($createdAt)) : 'Recent';
                                    $prodName = is_object($rev) ? ($rev->product_name ?? 'Tech Product') : ($rev['product_name'] ?? 'Tech Product');
                                    $prodSlug = is_object($rev) ? ($rev->product_slug ?? '') : ($rev['product_slug'] ?? '');
                                    $prodThumb = is_object($rev) ? ($rev->product_thumbnail ?? '') : ($rev['product_thumbnail'] ?? '');
                                    $revTitle = is_object($rev) ? ($rev->title ?? '') : ($rev['title'] ?? '');
                                    $revComment = is_object($rev) ? ($rev->comment ?? '') : ($rev['comment'] ?? '');
                                    $revStatus = is_object($rev) ? ($rev->status ?? 'pending') : ($rev['status'] ?? 'pending');
                                ?>
                                <div class="review-display-card review-card-pending" id="review-pending-<?= $revId ?>">
                                    
                                    <div class="review-card-product-header">
                                        <div class="review-product-item">
                                            <?php if (!empty($prodThumb)): ?>
                                                <img src="<?= View::e($prodThumb) ?>" alt="<?= View::e($prodName) ?>" class="review-thumb-mini" loading="lazy" />
                                            <?php else: ?>
                                                <div class="review-thumb-fallback">
                                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                        <rect width="20" height="14" x="2" y="3" rx="2"/>
                                                        <line x1="8" x2="16" y1="21" y2="21"/>
                                                        <line x1="12" x2="12" y1="17" y2="21"/>
                                                    </svg>
                                                </div>
                                            <?php endif; ?>

                                            <div class="review-prod-details">
                                                <h3 class="review-prod-title">
                                                    <?php if (!empty($prodSlug)): ?>
                                                        <a href="<?= url('/products/' . $prodSlug) ?>"><?= View::e($prodName) ?></a>
                                                    <?php else: ?>
                                                        <?= View::e($prodName) ?>
                                                    <?php endif; ?>
                                                </h3>
                                                <div class="review-date-meta">
                                                    <span>Submitted on <?= View::e($createdDate) ?></span>
                                                    <span class="badge-verified-purchase">
                                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                                            <polyline points="20 6 9 17 4 12"/>
                                                        </svg>
                                                        <span>Verified Buyer</span>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Pending Moderation Badge -->
                                        <div class="review-status-wrap">
                                            <?php if ($revStatus === 'rejected'): ?>
                                                <span class="badge-moderation badge-rejected" title="Review was rejected by administrator">
                                                    <span class="dot-status dot-red"></span>
                                                    <span>Needs Revision</span>
                                                </span>
                                            <?php else: ?>
                                                <span class="badge-moderation badge-pending" title="Awaiting administrator moderation and publication">
                                                    <span class="dot-status dot-amber dot-pulse"></span>
                                                    <span>Pending Moderation</span>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <!-- Review Content Body -->
                                    <div class="review-card-body">
                                        <div class="review-stars-row">
                                            <div class="stars-gold" aria-label="<?= $ratingVal ?> out of 5 stars">
                                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                                    <span class="star-icon <?= $i <= $ratingVal ? 'filled' : 'empty' ?>">&#9733;</span>
                                                <?php endfor; ?>
                                            </div>
                                            <span class="rating-number font-mono font-bold"><?= number_format($ratingVal, 1) ?></span>
                                        </div>

                                        <?php if (!empty($revTitle)): ?>
                                            <h4 class="review-headline"><?= View::e($revTitle) ?></h4>
                                        <?php endif; ?>

                                        <p class="review-comment-text"><?= nl2br(View::e($revComment)) ?></p>
                                    </div>

                                    <!-- Footer Actions -->
                                    <div class="review-card-footer">
                                        <div class="footer-hint-note">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <circle cx="12" cy="12" r="10"/>
                                                <line x1="12" y1="16" x2="12" y2="12"/>
                                                <line x1="12" y1="8" x2="12.01" y2="8"/>
                                            </svg>
                                            <span>Under review by store moderators. Will appear live upon approval.</span>
                                        </div>

                                        <form action="<?= url('/account/reviews/' . $revId . '/delete') ?>" method="POST" class="inline-action-form" onsubmit="return confirm('Are you sure you want to cancel and remove this pending review?');" style="margin: 0;">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn-delete-review" title="Remove this pending review">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <polyline points="3 6 5 6 21 6"/>
                                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                                </svg>
                                                <span>Delete</span>
                                            </button>
                                        </form>
                                    </div>

                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- ======================================================== -->
                <!-- TAB 2: APPROVED REVIEW                                   -->
                <!-- ======================================================== -->
                <div class="tab-content-panel" id="panel-approved" style="<?= $currentSubTab === 'approved' ? 'display: block;' : 'display: none;' ?>">
                    <?php if ($cApproved === 0): ?>
                        <div class="account-empty-card account-empty-state">
                            <div class="empty-state-icon review-empty-icon green-light">
                                <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                    <polyline points="22 4 12 14.01 9 11.01"/>
                                </svg>
                            </div>
                            <h2 class="empty-state-title">No Approved Reviews Yet</h2>
                            <p class="empty-state-desc">
                                Once your submitted reviews are verified and approved by the store team, they will be published live on product pages and listed here.
                            </p>
                            <a href="<?= url('/shop') ?>" class="btn btn-secondary">
                                <span>Browse Catalog</span>
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="customer-reviews-list">
                            <?php foreach ($approvedReviews as $rev): ?>
                                <?php 
                                    $revId = is_object($rev) ? (int) $rev->id : (int) ($rev['id'] ?? 0);
                                    $ratingVal = is_object($rev) ? (int) ($rev->rating ?? 5) : (int) ($rev['rating'] ?? 5);
                                    $createdAt = is_object($rev) ? ($rev->created_at ?? '') : ($rev['created_at'] ?? '');
                                    $createdDate = !empty($createdAt) ? date('M d, Y', strtotime($createdAt)) : 'Recent';
                                    $prodName = is_object($rev) ? ($rev->product_name ?? 'Tech Product') : ($rev['product_name'] ?? 'Tech Product');
                                    $prodSlug = is_object($rev) ? ($rev->product_slug ?? '') : ($rev['product_slug'] ?? '');
                                    $prodThumb = is_object($rev) ? ($rev->product_thumbnail ?? '') : ($rev['product_thumbnail'] ?? '');
                                    $revTitle = is_object($rev) ? ($rev->title ?? '') : ($rev['title'] ?? '');
                                    $revComment = is_object($rev) ? ($rev->comment ?? '') : ($rev['comment'] ?? '');
                                ?>
                                <div class="review-display-card review-card-approved" id="review-approved-<?= $revId ?>">
                                    
                                    <div class="review-card-product-header">
                                        <div class="review-product-item">
                                            <?php if (!empty($prodThumb)): ?>
                                                <img src="<?= View::e($prodThumb) ?>" alt="<?= View::e($prodName) ?>" class="review-thumb-mini" loading="lazy" />
                                            <?php else: ?>
                                                <div class="review-thumb-fallback">
                                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                        <rect width="20" height="14" x="2" y="3" rx="2"/>
                                                        <line x1="8" x2="16" y1="21" y2="21"/>
                                                        <line x1="12" x2="12" y1="17" y2="21"/>
                                                    </svg>
                                                </div>
                                            <?php endif; ?>

                                            <div class="review-prod-details">
                                                <h3 class="review-prod-title">
                                                    <?php if (!empty($prodSlug)): ?>
                                                        <a href="<?= url('/products/' . $prodSlug) ?>"><?= View::e($prodName) ?></a>
                                                    <?php else: ?>
                                                        <?= View::e($prodName) ?>
                                                    <?php endif; ?>
                                                </h3>
                                                <div class="review-date-meta">
                                                    <span>Published on <?= View::e($createdDate) ?></span>
                                                    <span class="badge-verified-purchase">
                                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                                            <polyline points="20 6 9 17 4 12"/>
                                                        </svg>
                                                        <span>Verified Buyer</span>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Approved Status Badge -->
                                        <div class="review-status-wrap">
                                            <span class="badge-moderation badge-approved" title="Live and visible publicly on product page">
                                                <span class="dot-status dot-green"></span>
                                                <span>Approved &amp; Published</span>
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Review Content Body -->
                                    <div class="review-card-body">
                                        <div class="review-stars-row">
                                            <div class="stars-gold" aria-label="<?= $ratingVal ?> out of 5 stars">
                                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                                    <span class="star-icon <?= $i <= $ratingVal ? 'filled' : 'empty' ?>">&#9733;</span>
                                                <?php endfor; ?>
                                            </div>
                                            <span class="rating-number font-mono font-bold"><?= number_format($ratingVal, 1) ?></span>
                                        </div>

                                        <?php if (!empty($revTitle)): ?>
                                            <h4 class="review-headline"><?= View::e($revTitle) ?></h4>
                                        <?php endif; ?>

                                        <p class="review-comment-text"><?= nl2br(View::e($revComment)) ?></p>
                                    </div>

                                    <!-- Footer Actions -->
                                    <div class="review-card-footer">
                                        <?php if (!empty($prodSlug)): ?>
                                            <a href="<?= url('/products/' . $prodSlug) ?>#reviews" class="btn-view-live" target="_blank" rel="noopener">
                                                <span>View on Product Page</span>
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                                                    <polyline points="15 3 21 3 21 9"/>
                                                    <line x1="10" y1="14" x2="21" y2="3"/>
                                                </svg>
                                            </a>
                                        <?php endif; ?>

                                        <form action="<?= url('/account/reviews/' . $revId . '/delete') ?>" method="POST" class="inline-action-form" onsubmit="return confirm('Are you sure you want to delete this approved review? This will recalculate the product rating.');" style="margin: 0;">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn-delete-review" title="Remove this review">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <polyline points="3 6 5 6 21 6"/>
                                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                                </svg>
                                                <span>Delete</span>
                                            </button>
                                        </form>
                                    </div>

                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

            </main>

        </div>
    </div>
</div>

<style>
/* Total Badge & Header */
.reviews-header-flex {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 24px;
}
.reviews-title-row {
    display: flex;
    align-items: center;
    gap: 12px;
}
.user-orders-total-badge {
    display: inline-flex;
    align-items: center;
    padding: 3px 10px;
    border-radius: 9999px;
    font-size: 11px;
    font-weight: 700;
    background: #FFF7ED;
    color: #EA580C;
    border: 1px solid #FED7AA;
}

/* Tabs Bar (Coupons Unified) */
.orders-filter-bar,
.coupon-tabs-container {
    margin-bottom: 24px;
    border-bottom: 1px solid #E2E8F0;
    padding-bottom: 12px;
    background: transparent;
    border-radius: 0;
    padding-left: 0;
    padding-right: 0;
    padding-top: 0;
    box-shadow: none;
}
.order-filter-tabs,
.coupon-filter-nav {
    display: flex;
    align-items: center;
    gap: 10px;
    overflow-x: auto;
    flex-wrap: nowrap;
    padding: 2px 2px 8px 2px;
    scrollbar-width: thin;
    scrollbar-color: #FED7AA #F8FAFC;
    -webkit-overflow-scrolling: touch;
}
.order-filter-tabs::-webkit-scrollbar,
.coupon-filter-nav::-webkit-scrollbar {
    height: 6px;
}
.order-filter-tabs::-webkit-scrollbar-track,
.coupon-filter-nav::-webkit-scrollbar-track {
    background: #F8FAFC;
    border-radius: 9999px;
}
.order-filter-tabs::-webkit-scrollbar-thumb,
.coupon-filter-nav::-webkit-scrollbar-thumb {
    background: #FED7AA;
    border-radius: 9999px;
    transition: background 0.2s ease;
}
.order-filter-tabs::-webkit-scrollbar-thumb:hover,
.coupon-filter-nav::-webkit-scrollbar-thumb:hover {
    background: #EA580C;
}
.order-filter-pill,
.coupon-tab-btn {
    background: #F8FAFC !important;
    border: 1px solid #E2E8F0 !important;
    border-radius: 10px !important;
    padding: 9px 18px !important;
    font-size: 13.5px !important;
    font-weight: 600 !important;
    color: #475569 !important;
    cursor: pointer !important;
    transition: all 0.2s ease !important;
    display: inline-flex !important;
    align-items: center !important;
    white-space: nowrap !important;
    text-decoration: none !important;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04) !important;
}
.order-filter-pill:hover,
.coupon-tab-btn:hover {
    color: #EA580C !important;
    background: #FFF7ED !important;
    border-color: #FED7AA !important;
    transform: translateY(-1px) !important;
}
.order-filter-pill.active,
.coupon-tab-btn.active {
    background: linear-gradient(135deg, #F97316 0%, #EA580C 100%) !important;
    border-color: #EA580C !important;
    color: #FFFFFF !important;
    box-shadow: 0 4px 14px rgba(249, 115, 22, 0.35) !important;
    transform: translateY(-1px) !important;
}
.tab-btn-content {
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.tab-count-badge,
.pill-count {
    font-size: 11px !important;
    padding: 1px 7px !important;
    border-radius: 9999px !important;
    font-weight: 700 !important;
    line-height: 1.2 !important;
    background: #E2E8F0 !important;
    color: #475569 !important;
    transition: all 0.2s ease !important;
}
.order-filter-pill:hover .pill-count,
.order-filter-pill:hover .tab-count-badge,
.coupon-tab-btn:hover .tab-count-badge {
    background: #FED7AA !important;
    color: #C2410C !important;
}
.order-filter-pill.active .pill-count,
.order-filter-pill.active .tab-count-badge,
.coupon-tab-btn.active .tab-count-badge {
    background: rgba(255, 255, 255, 0.25) !important;
    color: #FFFFFF !important;
}
.browse-catalog-btn:hover {
    color: #EA580C !important;
    border-color: #FED7AA !important;
    background: #FFF7ED !important;
}
.account-empty-card .btn-secondary {
    background: linear-gradient(135deg, #F97316 0%, #EA580C 100%) !important;
    border-color: #EA580C !important;
    color: #FFFFFF !important;
    box-shadow: 0 4px 14px rgba(249, 115, 22, 0.25) !important;
    font-weight: 600;
}
.account-empty-card .btn-secondary:hover {
    background: linear-gradient(135deg, #EA580C 0%, #C2410C 100%) !important;
    border-color: #C2410C !important;
    box-shadow: 0 6px 20px rgba(249, 115, 22, 0.35) !important;
    color: #FFFFFF !important;
    transform: translateY(-1px);
}

/* Reviews List & Cards */
.customer-reviews-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
}
.review-display-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 20px 22px;
    display: flex;
    flex-direction: column;
    gap: 14px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
    transition: all 0.2s ease;
}
.review-display-card:hover {
    border-color: #FED7AA;
    box-shadow: 0 8px 24px -4px rgba(234, 88, 12, 0.1);
}
.review-card-pending {
    border-left: 4px solid #F59E0B;
}
.review-card-approved {
    border-left: 4px solid #10B981;
}

/* Card Header */
.review-card-product-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 16px;
    padding-bottom: 12px;
    border-bottom: 1px solid #F1F5F9;
    flex-wrap: wrap;
}
.review-product-item {
    display: flex;
    align-items: center;
    gap: 14px;
    min-width: 0;
}
.review-thumb-mini {
    width: 48px;
    height: 48px;
    border-radius: 8px;
    background: #F8FAFC;
    object-fit: contain;
    border: 1px solid #E2E8F0;
    flex-shrink: 0;
    padding: 2px;
}
.review-thumb-fallback {
    width: 48px;
    height: 48px;
    border-radius: 8px;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #94A3B8;
    flex-shrink: 0;
}
.review-prod-details {
    min-width: 0;
}
.review-prod-title {
    font-size: 15px;
    font-weight: 700;
    margin: 0 0 4px;
}
.review-prod-title a {
    color: #0F172A;
    text-decoration: none;
    transition: color 0.15s ease;
}
.review-prod-title a:hover {
    color: #EA580C;
}
.review-date-meta {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 12px;
    color: #64748B;
    flex-wrap: wrap;
}

/* Badges */
.badge-verified-purchase {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 11px;
    font-weight: 600;
    color: #059669;
    background: #ECFDF5;
    padding: 2px 7px;
    border-radius: 9999px;
    border: 1px solid #A7F3D0;
}
.badge-moderation {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 600;
    padding: 4px 11px;
    border-radius: 9999px;
}
.badge-moderation.badge-approved {
    background: #ECFDF5;
    color: #059669;
    border: 1px solid #A7F3D0;
}
.badge-moderation.badge-pending {
    background: #FFFBEB;
    color: #D97706;
    border: 1px solid #FDE68A;
}
.badge-moderation.badge-rejected {
    background: #FEF2F2;
    color: #DC2626;
    border: 1px solid #FECACA;
}
.dot-status {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    display: inline-block;
}
.dot-green { background: #10B981; }
.dot-amber { background: #F59E0B; }
.dot-red { background: #EF4444; }
.dot-pulse {
    box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.7);
    animation: pulseAmber 1.8s infinite;
}
@keyframes pulseAmber {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.7); }
    70% { transform: scale(1); box-shadow: 0 0 0 5px rgba(245, 158, 11, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(245, 158, 11, 0); }
}

/* Card Body & Stars */
.review-card-body {
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.review-stars-row {
    display: flex;
    align-items: center;
    gap: 8px;
}
.stars-gold {
    display: inline-flex;
    gap: 2px;
    font-size: 18px;
    line-height: 1;
}
.star-icon.filled {
    color: #F59E0B;
}
.star-icon.empty {
    color: #CBD5E1;
}
.rating-number {
    font-size: 13.5px;
    color: #334155;
}
.review-headline {
    font-size: 14.5px;
    font-weight: 700;
    color: #0F172A;
    margin: 4px 0 0;
}
.review-comment-text {
    font-size: 13.5px;
    line-height: 1.6;
    color: #475569;
    margin: 0;
}

/* Footer Actions */
.review-card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 12px;
    border-top: 1px solid #F8FAFC;
    gap: 12px;
    flex-wrap: wrap;
}
.footer-hint-note {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    color: #94A3B8;
}
.btn-view-live {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #EA580C;
    font-size: 12.5px;
    font-weight: 600;
    text-decoration: none;
    transition: color 0.15s ease;
}
.btn-view-live:hover {
    color: #C2410C;
    text-decoration: underline;
}
.btn-delete-review {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: transparent;
    border: 1px solid #F1F5F9;
    color: #94A3B8;
    padding: 5px 12px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.15s ease;
}
.btn-delete-review:hover {
    background: #FEF2F2;
    border-color: #FECACA;
    color: #EF4444;
}

/* Empty State Card */
.account-empty-card {
    background: #FFFFFF;
    border: 1px dashed #CBD5E1;
    border-radius: 12px;
    padding: 48px 24px;
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}
.review-empty-icon {
    width: 68px;
    height: 68px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 16px;
}
.review-empty-icon.amber-light {
    background: #FEF3C7;
    color: #D97706;
}
.review-empty-icon.green-light {
    background: #DCFCE7;
    color: #16A34A;
}
.empty-state-title {
    font-size: 18px;
    font-weight: 700;
    color: #0F172A;
    margin: 0 0 8px 0;
}
.empty-state-desc {
    font-size: 13.5px;
    color: #64748B;
    max-width: 440px;
    margin: 0 0 20px 0;
    line-height: 1.5;
}
</style>

<script>
/**
 * Switch between the 2 system tabs: 'pending' and 'approved'
 */
function switchReviewTab(tabName, btnElement) {
    const panelPending = document.getElementById('panel-pending');
    const panelApproved = document.getElementById('panel-approved');
    if (panelPending) panelPending.style.display = 'none';
    if (panelApproved) panelApproved.style.display = 'none';

    document.querySelectorAll('.order-filter-pill').forEach(btn => btn.classList.remove('active'));

    if (tabName === 'pending') {
        if (panelPending) panelPending.style.display = 'block';
        if (btnElement) btnElement.classList.add('active');
    } else {
        if (panelApproved) panelApproved.style.display = 'block';
        if (btnElement) btnElement.classList.add('active');
    }

    try {
        const url = new URL(window.location.href);
        url.searchParams.set('tab', tabName);
        window.history.replaceState({}, '', url.toString());
    } catch (e) {
        // Fallback
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const reviewTabsBar = document.querySelector('.order-filter-tabs, .coupon-filter-nav');
    if (reviewTabsBar) {
        reviewTabsBar.addEventListener('wheel', function(e) {
            if (e.deltaY !== 0) {
                e.preventDefault();
                reviewTabsBar.scrollLeft += e.deltaY;
            }
        }, { passive: false });
        const activeTab = reviewTabsBar.querySelector('.order-filter-pill.active, .coupon-tab-btn.active');
        if (activeTab) {
            setTimeout(function() {
                activeTab.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
            }, 100);
        }
    }
});
</script>
