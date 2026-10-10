<?php
    /**
     * Customer Coupons & Offers View (Specification Section 14)
     * 
     * @var object|array $user
     * @var array $availableCoupons
     * @var array $usedCoupons
     * @var array $expiredCoupons
     * @var int $wishlistCount
     * @var string $activeTab
     * @var array $breadcrumbs
     * @var string $pageTitle
     */
    use App\Core\View;

    $userName = is_array($user) ? ($user['name'] ?? 'Customer') : ($user->name ?? 'Customer');
?>

<div class="account-page-container">
    <div class="container">

        <!-- Breadcrumbs -->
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

            <!-- Main Coupons Content (Section 14) -->
            <main class="account-main-content">
                
                <!-- Section Header -->
                <div class="account-section-header">
                    <div class="section-title-wrap">
                        <h1 class="page-main-heading">Coupons &amp; Offers</h1>
                        <p class="section-subtitle">Exclusive discount vouchers, festive promotions, and verified customer deals.</p>
                    </div>
                    <div class="header-extra-action">
                        <a href="<?= url('/products') ?>" class="btn btn-primary btn-sm">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                            <span>Shop Now</span>
                        </a>
                    </div>
                </div>

                <!-- Tabs for Available / Used / Expired -->
                <div class="account-tabs-bar" style="margin-bottom: 24px;">
                    <div class="order-filter-tabs">
                        <button type="button" class="order-filter-pill active" onclick="switchCouponTab('available', this)">
                            <span>Available Vouchers</span>
                            <span class="pill-count"><?= count($availableCoupons) ?></span>
                        </button>
                        <button type="button" class="order-filter-pill" onclick="switchCouponTab('used', this)">
                            <span>Used History</span>
                            <span class="pill-count"><?= count($usedCoupons) ?></span>
                        </button>
                        <button type="button" class="order-filter-pill" onclick="switchCouponTab('expired', this)">
                            <span>Expired</span>
                            <span class="pill-count"><?= count($expiredCoupons) ?></span>
                        </button>
                    </div>
                </div>

                <!-- TAB 1: Available Coupons -->
                <div class="coupon-tab-pane" id="tab-available">
                    <?php if (empty($availableCoupons)): ?>
                        <div class="account-empty-card">
                            <div class="empty-card-icon">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect width="20" height="12" x="2" y="6" rx="2"/><circle cx="12" cy="12" r="2"/></svg>
                            </div>
                            <h3 class="empty-card-title">No vouchers available right now</h3>
                            <p class="empty-card-desc">Check back soon during flash campaigns or festive sales for special promotional codes!</p>
                            <a href="<?= url('/products') ?>" class="btn btn-primary">Browse Catalog</a>
                        </div>
                    <?php else: ?>
                        <div class="coupons-grid">
                            <?php foreach ($availableCoupons as $coupon): ?>
                                <?php 
                                    $isPercent = ($coupon['discount_type'] === 'percentage');
                                    $discountDisplay = $isPercent 
                                        ? ((int)$coupon['discount_amount'] . '% OFF') 
                                        : ('৳' . number_format((float)$coupon['discount_amount'], 0) . ' OFF');
                                    $minOrder = (float)($coupon['min_order_amount'] ?? 0);
                                    $expiry = !empty($coupon['end_date']) ? date('d M Y', strtotime($coupon['end_date'])) : 'No expiration';
                                ?>
                                <div class="coupon-ticket-card">
                                    <div class="coupon-notch notch-left"></div>
                                    <div class="coupon-notch notch-right"></div>
                                    <div class="coupon-card-inner">
                                        <div class="coupon-badge-wrap">
                                            <span class="coupon-discount-tag"><?= $discountDisplay ?></span>
                                            <span class="coupon-status-pill badge-active">Available</span>
                                        </div>
                                        <div class="coupon-code-box font-mono font-bold">
                                            <?= View::e($coupon['code']) ?>
                                        </div>
                                        <div class="coupon-rules-list">
                                            <div class="rule-item">
                                                <span class="rule-bullet">•</span>
                                                <span>Min. Purchase: <strong><?= $minOrder > 0 ? ('৳' . number_format($minOrder, 0)) : 'None' ?></strong></span>
                                            </div>
                                            <div class="rule-item">
                                                <span class="rule-bullet">•</span>
                                                <span>Expires: <strong><?= $expiry ?></strong></span>
                                            </div>
                                        </div>
                                        <div class="coupon-actions">
                                            <button type="button" class="btn btn-primary btn-sm btn-block btn-copy-coupon" onclick="copyCoupon('<?= View::e($coupon['code']) ?>', this)">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/></svg>
                                                <span>Copy Code</span>
                                            </button>
                                            <a href="<?= url('/products') ?>" class="btn btn-ghost btn-sm btn-block">
                                                Shop Now →
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- TAB 2: Used Coupons -->
                <div class="coupon-tab-pane" id="tab-used" style="display: none;">
                    <?php if (empty($usedCoupons)): ?>
                        <div class="account-empty-card">
                            <div class="empty-card-icon">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 14 14"/></svg>
                            </div>
                            <h3 class="empty-card-title">You haven't used any coupons yet</h3>
                            <p class="empty-card-desc">Apply your active coupons during checkout to start saving on your hardware purchases.</p>
                        </div>
                    <?php else: ?>
                        <div class="coupons-grid">
                            <?php foreach ($usedCoupons as $coupon): ?>
                                <?php 
                                    $usedDate = !empty($coupon['used_at']) ? date('d M Y', strtotime($coupon['used_at'])) : date('d M Y');
                                    $savedAmt = number_format((float)($coupon['saved_amount'] ?? $coupon['discount_amount']), 0);
                                ?>
                                <div class="coupon-ticket-card card-used">
                                    <div class="coupon-notch notch-left"></div>
                                    <div class="coupon-notch notch-right"></div>
                                    <div class="coupon-card-inner">
                                        <div class="coupon-badge-wrap">
                                            <span class="coupon-discount-tag tag-muted">Saved ৳<?= $savedAmt ?></span>
                                            <span class="coupon-status-pill badge-used">Redeemed</span>
                                        </div>
                                        <div class="coupon-code-box font-mono" style="text-decoration: line-through; opacity: 0.7;">
                                            <?= View::e($coupon['code']) ?>
                                        </div>
                                        <div class="coupon-rules-list">
                                            <div class="rule-item">
                                                <span class="rule-bullet">•</span>
                                                <span>Used on Order: <strong>#<?= View::e($coupon['order_number'] ?? 'Order') ?></strong></span>
                                            </div>
                                            <div class="rule-item">
                                                <span class="rule-bullet">•</span>
                                                <span>Redeemed Date: <strong><?= $usedDate ?></strong></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- TAB 3: Expired Coupons -->
                <div class="coupon-tab-pane" id="tab-expired" style="display: none;">
                    <?php if (empty($expiredCoupons)): ?>
                        <div class="account-empty-card">
                            <h3 class="empty-card-title">No expired coupons</h3>
                            <p class="empty-card-desc">All campaigns are currently up to date.</p>
                        </div>
                    <?php else: ?>
                        <div class="coupons-grid">
                            <?php foreach ($expiredCoupons as $coupon): ?>
                                <?php 
                                    $expiry = !empty($coupon['end_date']) ? date('d M Y', strtotime($coupon['end_date'])) : 'Expired';
                                ?>
                                <div class="coupon-ticket-card card-expired">
                                    <div class="coupon-notch notch-left"></div>
                                    <div class="coupon-notch notch-right"></div>
                                    <div class="coupon-card-inner">
                                        <div class="coupon-badge-wrap">
                                            <span class="coupon-discount-tag tag-muted">Expired</span>
                                            <span class="coupon-status-pill badge-expired">Ended</span>
                                        </div>
                                        <div class="coupon-code-box font-mono" style="opacity: 0.6;">
                                            <?= View::e($coupon['code']) ?>
                                        </div>
                                        <div class="coupon-rules-list">
                                            <div class="rule-item">
                                                <span class="rule-bullet">•</span>
                                                <span>Ended on: <strong><?= $expiry ?></strong></span>
                                            </div>
                                        </div>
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

<script>
function switchCouponTab(tabName, btnEl) {
    document.querySelectorAll('.coupon-tab-pane').forEach(pane => pane.style.display = 'none');
    document.querySelectorAll('.account-tabs-bar .order-filter-pill').forEach(btn => btn.classList.remove('active'));
    
    const target = document.getElementById('tab-' + tabName);
    if (target) target.style.display = 'block';
    if (btnEl) btnEl.classList.add('active');
}
</script>
