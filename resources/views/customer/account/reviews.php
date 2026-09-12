<?php
    /**
     * Customer Reviews View (PRD Section 72 & Worklog Page 19)
     * Sections:
     * 1. Eligible Products Awaiting Review
     * 2. Submitted Customer Reviews with Star Ratings & Moderation Status
     * 
     * @var object|array $user
     * @var array $submittedReviews
     * @var array $pendingProducts
     * @var int $wishlistCount
     * @var int $unreadNotificationsCount
     * @var string $activeTab
     * @var array $breadcrumbs
     * @var string $pageTitle
     */
    use App\Core\View;
    use App\Core\Session;

    $reviewsCount = count($submittedReviews);
    $pendingCount = count($pendingProducts);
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

            <!-- Sidebar Partial (PRD Section 65) -->
            <?php require __DIR__ . '/partials/sidebar.php'; ?>

            <!-- Main Reviews Content (PRD Section 72) -->
            <main class="account-main-content">

                <!-- Section Header -->
                <div class="account-section-header">
                    <div class="section-title-wrap">
                        <h1 class="page-main-heading">My Reviews & Ratings</h1>
                        <p class="section-subtitle">Share your authentic experience on delivered tech gear and help the community make informed decisions.</p>
                    </div>
                </div>

                <!-- Flash Notifications -->
                <?php if ($flashSuccess = Session::getFlash('success')): ?>
                    <div class="alert-box alert-success" role="alert">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                            <polyline points="22 4 12 14.01 9 11.01"/>
                        </svg>
                        <span><?= View::e($flashSuccess) ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($flashError = Session::getFlash('error')): ?>
                    <div class="alert-box alert-danger" role="alert">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        <span><?= View::e($flashError) ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($flashInfo = Session::getFlash('info')): ?>
                    <div class="alert-box alert-info" role="alert">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="16" x2="12" y2="12"/>
                            <line x1="12" y1="8" x2="12.01" y2="8"/>
                        </svg>
                        <span><?= View::e($flashInfo) ?></span>
                    </div>
                <?php endif; ?>

                <!-- Section 1: Eligible Products Awaiting Review (PRD Section 72) -->
                <section class="awaiting-reviews-section">
                    <div class="section-subheading-bar">
                        <h2 class="subheading-title">
                            Delivered Items Awaiting Review
                            <span class="count-pill"><?= $pendingCount ?></span>
                        </h2>
                        <span class="subheading-desc">Only verified delivered purchases are eligible for product reviews.</span>
                    </div>

                    <?php if ($pendingCount > 0): ?>
                        <div class="awaiting-products-grid">
                            <?php foreach ($pendingProducts as $item): ?>
                                <div class="awaiting-product-card" id="awaiting-product-<?= (int) $item['id'] ?>">
                                    <div class="awaiting-prod-thumb">
                                        <img src="<?= View::e($item['thumbnail'] ?: '/assets/images/placeholder-product.png') ?>" 
                                             alt="<?= View::e($item['name']) ?>" 
                                             loading="lazy" />
                                    </div>
                                    <div class="awaiting-prod-info">
                                        <h3 class="awaiting-prod-title">
                                            <a href="/product/<?= View::e($item['slug']) ?>"><?= View::e($item['name']) ?></a>
                                        </h3>
                                        <div class="awaiting-prod-meta">
                                            <span class="order-ref-badge">Delivered with Order #<?= View::e($item['order_number']) ?></span>
                                            <span class="price-tag">৳<?= number_format((float) $item['price'], 0) ?></span>
                                        </div>
                                    </div>
                                    <div class="awaiting-prod-action">
                                        <button type="button" 
                                                class="btn btn-primary btn-sm btn-open-review" 
                                                data-product-id="<?= (int) $item['id'] ?>"
                                                data-product-name="<?= View::e($item['name']) ?>"
                                                onclick="selectReviewProduct(<?= (int) $item['id'] ?>, '<?= addslashes(View::e($item['name'])) ?>')">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                                            </svg>
                                            <span>Rate & Review</span>
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="account-empty-inline">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/>
                                <polyline points="12 6 12 12 14 14"/>
                            </svg>
                            <span>No pending reviews. Items from completed and delivered orders will automatically appear here.</span>
                        </div>
                    <?php endif; ?>
                </section>

                <!-- Review Submission Modal / Card Form (PRD Section 72) -->
                <div class="account-card review-composer-card" id="review-form-section" style="<?= $pendingCount > 0 ? '' : 'display: none;' ?>">
                    <div class="card-header-clean">
                        <div class="card-title-wrap">
                            <h2 class="card-title-clean" id="composer-title">Write a Product Review</h2>
                            <span class="card-desc-clean" id="composer-desc">Your rating will contribute to the verified buyer community score.</span>
                        </div>
                    </div>

                    <form action="/account/reviews" method="POST" class="account-form" id="review-submission-form">
                        <?= csrf_field() ?>

                        <!-- Product Selection -->
                        <div class="form-group-custom">
                            <label for="review_product_id" class="form-label-custom">
                                Selected Product <span class="required-mark">*</span>
                            </label>
                            <select id="review_product_id" name="product_id" class="input-custom select-custom" required>
                                <?php if ($pendingCount === 0): ?>
                                    <option value="">No eligible delivered products awaiting review</option>
                                <?php else: ?>
                                    <?php foreach ($pendingProducts as $i => $item): ?>
                                        <option value="<?= (int) $item['id'] ?>" <?= $i === 0 ? 'selected' : '' ?>>
                                            <?= View::e($item['name']) ?> (Order #<?= View::e($item['order_number']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <!-- 5-Star Rating Selector -->
                        <div class="form-group-custom">
                            <label class="form-label-custom">
                                Your Overall Rating <span class="required-mark">*</span>
                            </label>
                            <div class="star-rating-selector" role="radiogroup" aria-label="Rating Stars">
                                <?php for ($s = 5; $s >= 1; $s--): ?>
                                    <input type="radio" id="star-<?= $s ?>" name="rating" value="<?= $s ?>" <?= $s === 5 ? 'checked' : '' ?> />
                                    <label for="star-<?= $s ?>" title="<?= $s ?> out of 5 stars">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                                        </svg>
                                    </label>
                                <?php endfor; ?>
                            </div>
                        </div>

                        <!-- Review Headline / Title -->
                        <div class="form-group-custom">
                            <label for="review_title" class="form-label-custom">
                                Review Headline <span class="helper-text">(e.g. Exceptional sound and battery life)</span>
                            </label>
                            <input type="text" 
                                   id="review_title" 
                                   name="title" 
                                   class="input-custom" 
                                   placeholder="Summarize your experience in one sentence" />
                        </div>

                        <!-- Detailed Review Comments -->
                        <div class="form-group-custom">
                            <label for="review_comment" class="form-label-custom">
                                Detailed Review Comments <span class="required-mark">*</span>
                            </label>
                            <textarea id="review_comment" 
                                      name="comment" 
                                      rows="4" 
                                      class="input-custom textarea-custom" 
                                      required 
                                      placeholder="What did you like or dislike? How does it perform in daily tech workflows?"></textarea>
                            <span class="input-hint">Focus on product build, features, and actual usage experience.</span>
                        </div>

                        <div class="form-actions-bar">
                            <button type="submit" class="btn btn-primary" <?= $pendingCount === 0 ? 'disabled' : '' ?>>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="20 6 9 17 4 12"/>
                                </svg>
                                <span>Publish Verified Review</span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Section 2: Submitted Customer Reviews (PRD Section 72) -->
                <section class="submitted-reviews-section" style="margin-top: 36px;">
                    <div class="section-subheading-bar">
                        <h2 class="subheading-title">
                            My Submitted Reviews
                            <span class="count-pill"><?= $reviewsCount ?></span>
                        </h2>
                        <span class="subheading-desc">Track review moderation status and community visibility.</span>
                    </div>

                    <?php if ($reviewsCount === 0): ?>
                        <div class="account-empty-state">
                            <div class="empty-icon-wrap">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                                </svg>
                            </div>
                            <h3>No Reviews Submitted Yet</h3>
                            <p>You haven't written any product reviews. When your tech purchases arrive, share your thoughts here!</p>
                        </div>
                    <?php else: ?>
                        <div class="customer-reviews-list">
                            <?php foreach ($submittedReviews as $rev): ?>
                                <?php 
                                    $revStatus = strtolower($rev->status ?? 'pending');
                                    $ratingVal = (int) ($rev->rating ?? 5);
                                    $createdDate = date('M d, Y', strtotime($rev->created_at ?? 'now'));
                                    $prodName = $rev->product_name ?? 'Tech Product';
                                    $prodSlug = $rev->product_slug ?? '';
                                    $prodThumb = $rev->product_thumbnail ?? '/assets/images/placeholder-product.png';
                                ?>
                                <div class="review-display-card" id="review-card-<?= (int) $rev->id ?>">
                                    <div class="review-card-product-header">
                                        <div class="review-product-item">
                                            <img src="<?= View::e($prodThumb) ?>" alt="<?= View::e($prodName) ?>" class="review-thumb-mini" />
                                            <div class="review-prod-details">
                                                <h3 class="review-prod-title">
                                                    <?php if (!empty($prodSlug)): ?>
                                                        <a href="/product/<?= View::e($prodSlug) ?>"><?= View::e($prodName) ?></a>
                                                    <?php else: ?>
                                                        <?= View::e($prodName) ?>
                                                    <?php endif; ?>
                                                </h3>
                                                <div class="review-date-meta">
                                                    <span>Reviewed on <?= View::e($createdDate) ?></span>
                                                    <?php if ($rev->isVerified()): ?>
                                                        <span class="badge-verified-purchase">
                                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><polyline points="20 6 9 17 4 12"/></svg>
                                                            Verified Buyer
                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Moderation Status Badge (PRD Section 72) -->
                                        <div class="review-status-wrap">
                                            <?php if ($revStatus === 'approved'): ?>
                                                <span class="badge-moderation badge-approved" title="Live on product page">
                                                    <span class="dot-green"></span> Approved & Published
                                                </span>
                                            <?php elseif ($revStatus === 'rejected'): ?>
                                                <span class="badge-moderation badge-rejected" title="Not published">
                                                    <span class="dot-red"></span> Rejected
                                                </span>
                                            <?php else: ?>
                                                <span class="badge-moderation badge-pending" title="Awaiting moderation">
                                                    <span class="dot-amber"></span> Pending Moderation
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <!-- Review Content Body -->
                                    <div class="review-card-body">
                                        <!-- Stars Display -->
                                        <div class="review-stars-row">
                                            <div class="stars-gold" aria-label="<?= $ratingVal ?> out of 5 stars">
                                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                                    <span class="star-icon <?= $i <= $ratingVal ? 'filled' : 'empty' ?>">&#9733;</span>
                                                <?php endfor; ?>
                                            </div>
                                            <span class="rating-number"><?= $ratingVal ?>.0</span>
                                        </div>

                                        <?php if (!empty($rev->title)): ?>
                                            <h4 class="review-headline"><?= View::e($rev->title) ?></h4>
                                        <?php endif; ?>

                                        <p class="review-comment-text"><?= nl2br(View::e($rev->comment)) ?></p>
                                    </div>

                                    <!-- Review Footer Actions -->
                                    <div class="review-card-footer">
                                        <form action="/account/reviews/<?= (int) $rev->id ?>/delete" method="POST" class="inline-action-form" onsubmit="return confirm('Are you sure you want to delete your review?');">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn-card-action btn-delete-review" title="Remove this review">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <polyline points="3 6 5 6 21 6"/>
                                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                                </svg>
                                                Delete Review
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </section>

            </main>

        </div>

    </div>
</div>

<script>
function selectReviewProduct(productId, productName) {
    const formSection = document.getElementById('review-form-section');
    if (formSection) {
        formSection.style.display = 'block';
    }
    const select = document.getElementById('review_product_id');
    if (select) {
        select.value = productId;
    }
    const title = document.getElementById('composer-title');
    if (title && productName) {
        title.innerText = 'Reviewing: ' + productName;
    }
    const commentField = document.getElementById('review_comment');
    if (commentField) {
        commentField.focus();
    }
    formSection.scrollIntoView({ behavior: 'smooth' });
}
</script>
