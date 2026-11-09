<?php
    /**
     * Customer Coupons & Offers View (User Panel)
     * Two Tabs: Available Vouchers & Used Coupons
     * Dynamically driven by database with strict 1-time usage per customer.
     * 
     * @var object|array $user
     * @var array $availableCoupons
     * @var array $usedCoupons
     * @var int $wishlistCount
     * @var int $unreadNotificationsCount
     * @var string $activeTab
     * @var array $breadcrumbs
     * @var string $pageTitle
     */
    use App\Core\View;

    $availableCount = count($availableCoupons ?? []);
    $usedCount = count($usedCoupons ?? []);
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

            <!-- Sidebar Partial (PRD Section 65) -->
            <?php require __DIR__ . '/partials/sidebar.php'; ?>

            <!-- Main Coupons Content -->
            <main class="account-main-content">
                
                <!-- Section Header -->
                <div class="account-section-header coupons-header-flex">
                    <div class="section-title-wrap">
                        <div class="coupons-title-row">
                            <h1 class="page-main-heading">Coupons &amp; Offers</h1>
                            <span class="account-badge badge-primary coupons-main-pill">
                                <span><?= $availableCount ?></span> Available
                            </span>
                        </div>
                        <p class="section-subtitle">
                            Find and redeem exclusive discounts, seasonal promotions, and vouchers for premium tech.
                        </p>
                    </div>

                    <div class="header-extra-action">
                        <a href="<?= url('/shop') ?>" class="btn btn-secondary btn-sm browse-shop-btn">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="9" cy="21" r="1"/>
                                <circle cx="20" cy="21" r="1"/>
                                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                            </svg>
                            <span>Browse Catalog</span>
                        </a>
                    </div>
                </div>

                <!-- 2 Modern Filter Tabs: Available & Used -->
                <div class="coupon-tabs-container">
                    <div class="coupon-filter-nav">
                        <button type="button" class="coupon-tab-btn active" id="btn-tab-available" onclick="switchCouponTab('available', this)">
                            <div class="tab-btn-content">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/>
                                    <line x1="7" y1="7" x2="7.01" y2="7"/>
                                </svg>
                                <span>Available Vouchers</span>
                                <span class="tab-count-badge count-available-badge"><?= $availableCount ?></span>
                            </div>
                        </button>

                        <button type="button" class="coupon-tab-btn" id="btn-tab-used" onclick="switchCouponTab('used', this)">
                            <div class="tab-btn-content">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"/>
                                    <polyline points="12 6 12 12 14 14"/>
                                </svg>
                                <span>Used History</span>
                                <span class="tab-count-badge count-used-badge"><?= $usedCount ?></span>
                            </div>
                        </button>
                    </div>
                </div>

                <!-- TAB 1: Available Coupons -->
                <div class="coupon-tab-pane" id="tab-available">
                    <?php if (empty($availableCoupons)): ?>
                        <div class="account-empty-card">
                            <div class="empty-state-icon coupon-empty-icon">
                                <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/>
                                    <line x1="7" y1="7" x2="7.01" y2="7"/>
                                </svg>
                            </div>
                            <h2 class="empty-state-title">No Vouchers Available Right Now</h2>
                            <p class="empty-state-desc">
                                All active promotions have concluded or have already been redeemed on your account. Check back soon for new flash deals and festive vouchers!
                            </p>
                            <a href="<?= url('/shop') ?>" class="btn btn-primary">
                                <span>Explore Tech Store</span>
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="coupons-grid">
                            <?php foreach ($availableCoupons as $coupon): ?>
                                <?php 
                                    $isPercent = ($coupon['discount_type'] === 'percentage');
                                    $discountDisplay = $isPercent 
                                        ? ((int) $coupon['discount_amount'] . '% OFF') 
                                        : ('৳' . number_format((float) $coupon['discount_amount'], 0) . ' OFF');
                                    $minOrder = (float) ($coupon['min_order_amount'] ?? 0);
                                    $maxDiscount = !empty($coupon['max_discount_amount']) ? (float) $coupon['max_discount_amount'] : null;
                                    $expiry = !empty($coupon['end_date']) ? date('d M Y', strtotime($coupon['end_date'])) : 'Ongoing offer';
                                ?>
                                <div class="coupon-ticket-card" id="coupon-card-<?= (int) $coupon['id'] ?>">
                                    <!-- Decorative Ticket Notches -->
                                    <div class="coupon-notch notch-left"></div>
                                    <div class="coupon-notch notch-right"></div>

                                    <div class="coupon-card-header">
                                        <div class="coupon-discount-tag font-bold">
                                            <?= $discountDisplay ?>
                                        </div>
                                        <span class="coupon-status-badge badge-active">
                                            <span class="dot-live"></span> Available
                                        </span>
                                    </div>

                                    <div class="coupon-card-body">
                                        <!-- Code Box with 1-Click Copy -->
                                        <div class="coupon-code-box">
                                            <div class="code-text font-mono font-bold"><?= View::e($coupon['code']) ?></div>
                                            <button type="button" 
                                                    class="btn-copy-code" 
                                                    title="Copy voucher code" 
                                                    onclick="copyCoupon('<?= View::e($coupon['code']) ?>', this)">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="copy-icon">
                                                    <rect width="14" height="14" x="8" y="8" rx="2" ry="2"/>
                                                    <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/>
                                                </svg>
                                                <span class="copy-label">Copy Code</span>
                                            </button>
                                        </div>

                                        <!-- Rules & Limits -->
                                        <div class="coupon-rules-list">
                                            <div class="rule-item">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <polyline points="20 6 9 17 4 12"/>
                                                </svg>
                                                <span>Min. Purchase: <strong><?= $minOrder > 0 ? ('৳' . number_format($minOrder, 0)) : 'None' ?></strong></span>
                                            </div>

                                            <?php if ($maxDiscount !== null && $maxDiscount > 0): ?>
                                                <div class="rule-item">
                                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                        <polyline points="20 6 9 17 4 12"/>
                                                    </svg>
                                                    <span>Max Discount: <strong>৳<?= number_format($maxDiscount, 0) ?></strong></span>
                                                </div>
                                            <?php endif; ?>

                                            <div class="rule-item">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <circle cx="12" cy="12" r="10"/>
                                                    <polyline points="12 6 12 12 14 14"/>
                                                </svg>
                                                <span>Valid Until: <strong><?= $expiry ?></strong></span>
                                            </div>

                                            <div class="rule-item rule-highlight">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                                    <circle cx="9" cy="7" r="4"/>
                                                </svg>
                                                <span>Usage: <strong>1 time per customer</strong></span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Card Footer CTA -->
                                    <div class="coupon-card-footer">
                                        <a href="<?= url('/shop') ?>" class="btn-coupon-apply">
                                            <span>Apply at Checkout</span>
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <line x1="5" y1="12" x2="19" y2="12"/>
                                                <polyline points="12 5 19 12 12 19"/>
                                            </svg>
                                        </a>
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
                            <div class="empty-state-icon coupon-used-empty-icon">
                                <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <circle cx="12" cy="12" r="10"/>
                                    <polyline points="12 6 12 12 14 14"/>
                                </svg>
                            </div>
                            <h2 class="empty-state-title">You Haven't Used Any Coupons Yet</h2>
                            <p class="empty-state-desc">
                                When you apply active promotional vouchers during checkout, your redemption history will automatically be tracked here.
                            </p>
                            <button type="button" class="btn btn-primary" onclick="switchCouponTab('available', document.getElementById('btn-tab-available'))">
                                <span>View Available Vouchers</span>
                            </button>
                        </div>
                    <?php else: ?>
                        <div class="coupons-grid">
                            <?php foreach ($usedCoupons as $coupon): ?>
                                <?php 
                                    $usedDate = !empty($coupon['used_at']) ? date('d M Y, h:i A', strtotime($coupon['used_at'])) : 'Recent';
                                    $savedAmt = number_format((float) ($coupon['saved_amount'] ?? $coupon['discount_amount']), 0);
                                    $orderNum = $coupon['order_number'] ?? null;
                                ?>
                                <div class="coupon-ticket-card card-used" id="coupon-used-<?= (int) $coupon['id'] ?>">
                                    <!-- Decorative Ticket Notches -->
                                    <div class="coupon-notch notch-left"></div>
                                    <div class="coupon-notch notch-right"></div>

                                    <div class="coupon-card-header">
                                        <div class="coupon-discount-tag tag-saved font-bold">
                                            Saved ৳<?= $savedAmt ?>
                                        </div>
                                        <span class="coupon-status-badge badge-used">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                                <polyline points="20 6 9 17 4 12"/>
                                            </svg>
                                            Redeemed
                                        </span>
                                    </div>

                                    <div class="coupon-card-body">
                                        <!-- Strikethrough Used Code -->
                                        <div class="coupon-code-box box-used">
                                            <div class="code-text font-mono code-strikethrough"><?= View::e($coupon['code']) ?></div>
                                            <span class="badge-redeemed-text">Used Once</span>
                                        </div>

                                        <!-- Usage Details -->
                                        <div class="coupon-rules-list">
                                            <?php if (!empty($orderNum)): ?>
                                                <div class="rule-item">
                                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                        <rect width="16" height="20" x="4" y="2" rx="2"/>
                                                        <line x1="8" x2="16" y1="6" y2="6"/>
                                                        <line x1="8" x2="16" y1="10" y2="10"/>
                                                    </svg>
                                                    <span>Used on Order: 
                                                        <a href="<?= url('/account/orders/' . View::e($orderNum)) ?>" class="order-link-bold">
                                                            #<?= View::e($orderNum) ?>
                                                        </a>
                                                    </span>
                                                </div>
                                            <?php endif; ?>

                                            <div class="rule-item">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <circle cx="12" cy="12" r="10"/>
                                                    <polyline points="12 6 12 12 14 14"/>
                                                </svg>
                                                <span>Redeemed Date: <strong><?= $usedDate ?></strong></span>
                                            </div>

                                            <?php if (!empty($coupon['end_date'])): ?>
                                                <div class="rule-item">
                                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                        <circle cx="12" cy="12" r="10"/>
                                                        <polyline points="12 6 12 12 14 14"/>
                                                    </svg>
                                                    <span>Offer Valid Until: <strong><?= date('d M Y', strtotime($coupon['end_date'])) ?></strong></span>
                                                </div>
                                            <?php endif; ?>

                                            <div class="rule-item rule-exhausted">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <circle cx="12" cy="12" r="10"/>
                                                    <line x1="15" y1="9" x2="9" y2="15"/>
                                                    <line x1="9" y1="9" x2="15" y2="15"/>
                                                </svg>
                                                <span>Status: <strong>Single-use limit reached</strong></span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="coupon-card-footer footer-used">
                                        <span class="used-helper-text">Campaign active until <?= !empty($coupon['end_date']) ? date('d M Y', strtotime($coupon['end_date'])) : 'conclusion' ?> &bull; Cannot be reused</span>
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
/* Header & Title */
.coupons-header-flex {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 24px;
}
.coupons-title-row {
    display: flex;
    align-items: center;
    gap: 10px;
}
.coupons-main-pill {
    font-size: 11.5px;
    padding: 3px 10px;
    border-radius: 9999px;
    background: #FFF7ED !important;
    color: #EA580C !important;
    border: 1px solid #FED7AA !important;
    font-weight: 700;
}
.browse-shop-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

/* Tabs Bar */
.coupon-tabs-container {
    margin-bottom: 24px !important;
    background: transparent !important;
    border: none !important;
    border-bottom: none !important;
    box-shadow: none !important;
    padding: 0 !important;
}
.coupon-filter-nav {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: nowrap;
    overflow-x: auto;
    padding: 2px 2px 8px 2px;
    scrollbar-width: thin;
    scrollbar-color: #FED7AA #F8FAFC;
    -webkit-overflow-scrolling: touch;
}
.coupon-filter-nav::-webkit-scrollbar {
    height: 6px;
}
.coupon-filter-nav::-webkit-scrollbar-track {
    background: #F8FAFC;
    border-radius: 9999px;
}
.coupon-filter-nav::-webkit-scrollbar-thumb {
    background: #FED7AA;
    border-radius: 9999px;
    transition: background 0.2s ease;
}
.coupon-filter-nav::-webkit-scrollbar-thumb:hover {
    background: #EA580C;
}
.coupon-tab-btn {
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    padding: 9px 18px;
    font-size: 13.5px;
    font-weight: 600;
    color: #475569;
    cursor: pointer;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
}
.coupon-tab-btn:hover {
    background: #FFF7ED;
    color: #EA580C;
    border-color: #FED7AA;
}
.coupon-tab-btn.active {
    background: linear-gradient(135deg, #F97316 0%, #EA580C 100%) !important;
    border-color: #EA580C !important;
    color: #FFFFFF !important;
    box-shadow: 0 4px 14px rgba(249, 115, 22, 0.35) !important;
}
.tab-btn-content {
    display: flex;
    align-items: center;
    gap: 8px;
}
.tab-count-badge {
    font-size: 11px;
    padding: 1px 7px;
    border-radius: 9999px;
    font-weight: 700;
}
.coupon-tab-btn.active .tab-count-badge {
    background: rgba(255, 255, 255, 0.25);
    color: #FFFFFF;
}
.coupon-tab-btn:not(.active) .tab-count-badge {
    background: #E2E8F0;
    color: #475569;
}
.coupon-tab-btn:not(.active):hover .tab-count-badge {
    background: #FED7AA;
    color: #C2410C;
}

/* Coupons Grid */
.coupons-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 20px;
}
@media (max-width: 640px) {
    .coupons-grid {
        grid-template-columns: 1fr;
    }
}

/* Ticket Card */
.coupon-ticket-card {
    position: relative;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    padding: 20px 22px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    overflow: hidden;
}
.coupon-ticket-card:hover {
    border-color: #FDBA74;
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(234, 88, 12, 0.08);
}

/* Decorative Ticket Notches */
.coupon-notch {
    position: absolute;
    top: 50%;
    width: 14px;
    height: 14px;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 50%;
    transform: translateY(-50%);
    z-index: 1;
}
.notch-left {
    left: -8px;
}
.notch-right {
    right: -8px;
}

/* Card Header */
.coupon-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 14px;
}
.coupon-discount-tag {
    font-size: 19px;
    color: #C2410C;
    background: #FFF7ED;
    border: 1px solid #FED7AA;
    padding: 3px 12px;
    border-radius: 8px;
    letter-spacing: -0.3px;
}
.coupon-status-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 9px;
    border-radius: 9999px;
    text-transform: uppercase;
    letter-spacing: 0.4px;
}
.badge-active {
    background: #ECFDF5;
    color: #059669;
    border: 1px solid #A7F3D0;
}
.dot-live {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #10B981;
    display: inline-block;
}

/* Card Body */
.coupon-card-body {
    display: flex;
    flex-direction: column;
    gap: 14px;
    flex: 1;
}

/* Coupon Code Box */
.coupon-code-box {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #F8FAFC;
    border: 1.5px dashed #FDBA74;
    border-radius: 9px;
    padding: 8px 12px;
    gap: 8px;
}
.code-text {
    font-size: 16px;
    letter-spacing: 1px;
    color: #0F172A;
}
.btn-copy-code {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: #EA580C;
    color: #FFFFFF;
    border: none;
    border-radius: 6px;
    padding: 5px 10px;
    font-size: 11.5px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.15s ease;
}
.btn-copy-code:hover {
    background: #C2410C;
}
.btn-copy-code.copied {
    background: #059669;
}

/* Rules List */
.coupon-rules-list {
    display: flex;
    flex-direction: column;
    gap: 6px;
    font-size: 12.5px;
    color: #475569;
}
.rule-item {
    display: flex;
    align-items: center;
    gap: 7px;
}
.rule-item svg {
    color: #94A3B8;
    flex-shrink: 0;
}
.rule-highlight {
    color: #EA580C;
}
.rule-highlight svg {
    color: #EA580C;
}

/* Card Footer */
.coupon-card-footer {
    margin-top: 16px;
    padding-top: 12px;
    border-top: 1px dashed #E2E8F0;
}
.btn-coupon-apply {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 6px;
    width: 100%;
    background: #F8FAFC;
    color: #EA580C;
    border: 1px solid #FED7AA;
    border-radius: 8px;
    padding: 8px 14px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.15s ease;
}
.btn-coupon-apply:hover {
    background: #EA580C;
    color: #FFFFFF;
    border-color: #EA580C;
}

/* Used Card Styles */
.card-used {
    background: #FBFBFC;
    border-color: #E2E8F0;
    opacity: 0.95;
}
.card-used:hover {
    border-color: #CBD5E1;
    transform: none;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
}
.tag-saved {
    background: #F1F5F9;
    color: #475569;
    border-color: #E2E8F0;
}
.badge-used {
    background: #F1F5F9;
    color: #64748B;
    border: 1px solid #E2E8F0;
}
.box-used {
    border-color: #CBD5E1;
    background: #F1F5F9;
}
.code-strikethrough {
    text-decoration: line-through;
    color: #64748B;
}
.badge-redeemed-text {
    font-size: 11px;
    color: #64748B;
    font-weight: 600;
}
.order-link-bold {
    color: #EA580C;
    font-weight: 700;
    text-decoration: none;
}
.order-link-bold:hover {
    text-decoration: underline;
}
.rule-exhausted {
    color: #DC2626;
}
.rule-exhausted svg {
    color: #DC2626;
}
.footer-used {
    display: flex;
    justify-content: center;
}
.used-helper-text {
    font-size: 11.5px;
    color: #94A3B8;
    font-style: italic;
}

/* Empty States */
.coupon-empty-icon {
    background: #FFF7ED;
    color: #EA580C;
}
.browse-shop-btn:hover {
    color: #EA580C !important;
    border-color: #FED7AA !important;
    background: #FFF7ED !important;
}
.account-empty-card .btn-primary {
    background: linear-gradient(135deg, #F97316 0%, #EA580C 100%) !important;
    border-color: #EA580C !important;
    color: #FFFFFF !important;
    box-shadow: 0 4px 14px rgba(249, 115, 22, 0.25) !important;
}
.account-empty-card .btn-primary:hover {
    background: linear-gradient(135deg, #EA580C 0%, #C2410C 100%) !important;
    border-color: #C2410C !important;
    box-shadow: 0 6px 20px rgba(249, 115, 22, 0.35) !important;
    transform: translateY(-1px);
    color: #FFFFFF !important;
}
.coupon-used-empty-icon {
    background: #F1F5F9;
    color: #64748B;
}
</style>

<script>
function switchCouponTab(tabName, btnEl) {
    document.querySelectorAll('.coupon-tab-pane').forEach(function(pane) {
        pane.style.display = 'none';
    });
    document.querySelectorAll('.coupon-tab-btn').forEach(function(btn) {
        btn.classList.remove('active');
    });

    var targetPane = document.getElementById('tab-' + tabName);
    if (targetPane) {
        targetPane.style.display = 'block';
    }

    if (btnEl) {
        btnEl.classList.add('active');
    }
}

function copyCoupon(code, btnEl) {
    if (!code) return;

    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(code).then(function() {
            showCopiedFeedback(btnEl);
        }).catch(function() {
            fallbackCopy(code, btnEl);
        });
    } else {
        fallbackCopy(code, btnEl);
    }
}

function fallbackCopy(code, btnEl) {
    var tempInput = document.createElement('input');
    tempInput.value = code;
    document.body.appendChild(tempInput);
    tempInput.select();
    try {
        document.execCommand('copy');
        showCopiedFeedback(btnEl);
    } catch (e) {
        // Fallback
    }
    document.body.removeChild(tempInput);
}

function showCopiedFeedback(btnEl) {
    if (!btnEl) return;
    var origHtml = btnEl.innerHTML;
    btnEl.classList.add('copied');
    btnEl.innerHTML = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg> <span>Copied!</span>';

    setTimeout(function() {
        btnEl.classList.remove('copied');
        btnEl.innerHTML = origHtml;
    }, 2000);
}

document.addEventListener('DOMContentLoaded', function() {
    const couponNav = document.querySelector('.coupon-filter-nav');
    if (couponNav) {
        couponNav.addEventListener('wheel', function(e) {
            if (e.deltaY !== 0) {
                e.preventDefault();
                couponNav.scrollLeft += e.deltaY;
            }
        }, { passive: false });
        const activeTab = couponNav.querySelector('.coupon-tab-btn.active');
        if (activeTab) {
            setTimeout(function() {
                activeTab.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
            }, 100);
        }
    }
});
</script>
