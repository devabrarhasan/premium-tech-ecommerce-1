<?php
    /**
     * Customer Account Recently Viewed Products View (User Panel)
     * 100% Dynamic Database Driven, Matching Premium Aesthetic
     *
     * @var object|array $user
     * @var array<\App\Models\Product> $products
     * @var int $wishlistCount
     * @var string $activeTab
     * @var array $breadcrumbs
     * @var string $pageTitle
     */
    use App\Core\View;
    use App\Core\Session;

    $userName = is_array($user) ? ($user['name'] ?? 'Customer') : ($user->name ?? 'Customer');
    $count = count($products ?? []);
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

            <!-- Main Recently Viewed Content -->
            <main class="account-main-content">

                <!-- Section Header -->
                <div class="account-section-header recent-header-flex">
                    <div class="section-title-wrap">
                        <div class="recent-title-badge-row">
                            <h1 class="page-main-heading">Recently Viewed</h1>
                            <span class="account-badge badge-primary recent-count-pill" id="recent-page-count-badge">
                                <span id="recent-page-count-num"><?= $count ?></span> <?= $count === 1 ? 'Product' : 'Products' ?>
                            </span>
                        </div>
                        <p class="section-subtitle">
                            Products you explored while logged into your account. Your browsing timeline stays permanently synchronized.
                        </p>
                    </div>

                    <?php if ($count > 0): ?>
                        <div class="header-actions" id="recent-header-actions">
                            <form action="<?= url('/account/recently-viewed/clear') ?>" method="POST" onsubmit="return confirm('Are you sure you want to clear your recently viewed history?');" style="margin: 0;">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-ghost btn-sm btn-clear-recent-act" id="btn-clear-recent-history">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="3 6 5 6 21 6"/>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                    </svg>
                                    <span>Clear History</span>
                                </button>
                            </form>

                            <a href="<?= url('/shop') ?>" class="btn btn-secondary btn-sm">
                                <span>Browse Catalog</span>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="9 18 15 12 9 6"/>
                                </svg>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Flash Messages -->
                <?php if ($flashSuccess = Session::getFlash('success')): ?>
                    <div class="account-alert alert-success" role="alert">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                            <polyline points="22 4 12 14.01 9 11.01"/>
                        </svg>
                        <span><?= View::e($flashSuccess) ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($flashInfo = Session::getFlash('info')): ?>
                    <div class="account-alert alert-info" role="alert" style="background: #FFF7ED; border: 1px solid #FED7AA; color: #C2410C;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="16" x2="12" y2="12"/>
                            <line x1="12" y1="8" x2="12.01" y2="8"/>
                        </svg>
                        <span><?= View::e($flashInfo) ?></span>
                    </div>
                <?php endif; ?>

                <!-- Product Grid or Empty State -->
                <?php if ($count > 0): ?>
                    <div class="recent-products-grid" id="recently-viewed-grid">
                        <?php foreach ($products as $product): ?>
                            <?php
                                $pid = (int) $product->id;
                                $price = (float) $product->price;
                                $salePrice = !empty($product->sale_price) ? (float) $product->sale_price : null;
                                $hasDiscount = $salePrice !== null && $salePrice > 0 && $salePrice < $price;
                                $effectivePrice = $hasDiscount ? $salePrice : $price;
                                $discountPct = $hasDiscount ? (int) round((($price - $salePrice) / $price) * 100) : 0;
                                $stock = (int) ($product->stock ?? 0);
                                $isOutOfStock = $stock <= 0;
                                $slug = $product->slug ?? (string) $pid;
                                $thumbnail = $product->thumbnail ?? '';
                                $brand = $product->brand_name ?? '';
                                $category = $product->category_name ?? '';
                                $viewedAt = !empty($product->viewed_at) ? strtotime($product->viewed_at) : null;
                                $viewedTimeText = $viewedAt ? date('d M, h:i A', $viewedAt) : '';
                            ?>
                            <div class="recent-product-card" id="recent-item-card-<?= $pid ?>">
                                
                                <!-- Card Image & Badges -->
                                <div class="recent-card-thumb-wrap">
                                    <a href="<?= url('/products/' . $slug) ?>" class="recent-card-img-link">
                                        <?php if (!empty($thumbnail)): ?>
                                            <img src="<?= View::e($thumbnail) ?>" alt="<?= View::e($product->name) ?>" class="recent-card-img" loading="lazy" />
                                        <?php else: ?>
                                            <div class="recent-card-img-fallback">
                                                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                    <rect width="20" height="14" x="2" y="3" rx="2"/>
                                                    <line x1="8" x2="16" y1="21" y2="21"/>
                                                    <line x1="12" x2="12" y1="17" y2="21"/>
                                                </svg>
                                            </div>
                                        <?php endif; ?>
                                    </a>

                                    <!-- Quick Remove from history button -->
                                    <form action="<?= url('/account/recently-viewed/remove/' . $pid) ?>" method="POST" class="remove-recent-form" onsubmit="return confirm('Remove this product from your recently viewed history?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="recent-remove-btn" title="Remove from history" aria-label="Remove <?= View::e($product->name) ?>">
                                            ✕
                                        </button>
                                    </form>

                                    <!-- Discount Badge -->
                                    <?php if ($hasDiscount): ?>
                                        <span class="recent-discount-tag">-<?= $discountPct ?>%</span>
                                    <?php endif; ?>
                                </div>

                                <!-- Card Body -->
                                <div class="recent-card-body">
                                    <div class="recent-meta-row">
                                        <?php if (!empty($brand)): ?>
                                            <span class="recent-brand-pill"><?= View::e($brand) ?></span>
                                        <?php endif; ?>
                                        <?php if (!empty($viewedTimeText)): ?>
                                            <span class="recent-view-time font-mono" title="Viewed on <?= $viewedTimeText ?>">
                                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <circle cx="12" cy="12" r="10"/>
                                                    <polyline points="12 6 12 12 16 14"/>
                                                </svg>
                                                <span><?= $viewedTimeText ?></span>
                                            </span>
                                        <?php endif; ?>
                                    </div>

                                    <h3 class="recent-card-title">
                                        <a href="<?= url('/products/' . $slug) ?>" title="<?= View::e($product->name) ?>">
                                            <?= View::e($product->name) ?>
                                        </a>
                                    </h3>

                                    <div class="recent-price-stock-row">
                                        <div class="recent-price-box">
                                            <span class="recent-current-price font-mono font-bold">৳<?= number_format($effectivePrice, 0) ?></span>
                                            <?php if ($hasDiscount): ?>
                                                <span class="recent-strikethrough font-mono">৳<?= number_format($price, 0) ?></span>
                                            <?php endif; ?>
                                        </div>

                                        <?php if ($isOutOfStock): ?>
                                            <span class="recent-stock-badge stock-out">Out of Stock</span>
                                        <?php else: ?>
                                            <span class="recent-stock-badge stock-in">In Stock (<?= $stock ?>)</span>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Card Actions -->
                                    <div class="recent-card-actions">
                                        <button 
                                            type="button" 
                                            class="btn btn-primary btn-sm btn-recent-cart"
                                            onclick="window.Cart ? window.Cart.add(<?= $pid ?>, 1) : null"
                                            <?= $isOutOfStock ? 'disabled' : '' ?>
                                        >
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <circle cx="9" cy="21" r="1"/>
                                                <circle cx="20" cy="21" r="1"/>
                                                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                                            </svg>
                                            <span><?= $isOutOfStock ? 'Sold Out' : 'Add to Cart' ?></span>
                                        </button>

                                        <button 
                                            type="button" 
                                            class="btn-icon btn-ghost btn-recent-wishlist"
                                            title="Save to Wishlist"
                                            onclick="window.Wishlist ? window.Wishlist.toggle(<?= $pid ?>, this) : null"
                                        >
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <!-- Empty State -->
                    <div class="account-empty-card account-empty-state" id="recently-viewed-empty-state">
                        <div class="empty-state-icon recent-empty-icon">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <circle cx="12" cy="12" r="10"/>
                                <polyline points="12 6 12 12 16 14"/>
                            </svg>
                        </div>
                        <h2 class="empty-state-title">No Recently Viewed Products</h2>
                        <p class="empty-state-desc">
                            You haven't browsed any products yet while logged into your account. Explore our flagship tech devices, and they will automatically appear here.
                        </p>
                        <a href="<?= url('/shop') ?>" class="btn btn-primary">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="9" cy="21" r="1"/>
                                <circle cx="20" cy="21" r="1"/>
                                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                            </svg>
                            <span>Explore Flagship Hardware</span>
                        </a>
                    </div>
                <?php endif; ?>

            </main>

        </div>
    </div>
</div>

<style>
/* Recently Viewed Header & Actions */
.recent-header-flex {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 24px;
}
.recent-title-badge-row {
    display: flex;
    align-items: center;
    gap: 10px;
}
.recent-count-pill {
    font-size: 11px;
    padding: 3px 10px;
    border-radius: 9999px;
    background: #FFF7ED !important;
    color: #EA580C !important;
    border: 1px solid #FED7AA !important;
    font-weight: 700;
}
.btn-clear-recent-act {
    color: #EF4444 !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12.5px;
    font-weight: 600;
}
.btn-clear-recent-act:hover {
    background: #FEF2F2 !important;
    color: #DC2626 !important;
}

/* Products Grid */
.recent-products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
    gap: 20px;
}
@media (max-width: 640px) {
    .recent-products-grid {
        grid-template-columns: 1fr;
    }
}

/* Product Card */
.recent-product-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    transition: all 0.22s ease;
    position: relative;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
}
.recent-product-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 24px rgba(234, 88, 12, 0.12);
    border-color: #FED7AA;
}

/* Thumbnail Wrap */
.recent-card-thumb-wrap {
    position: relative;
    width: 100%;
    height: 180px;
    background: #F8FAFC;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    border-bottom: 1px solid #F1F5F9;
}
.recent-card-img-link {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
}
.recent-card-img {
    max-width: 85%;
    max-height: 85%;
    object-fit: contain;
    transition: transform 0.25s ease;
}
.recent-product-card:hover .recent-card-img {
    transform: scale(1.05);
}
.recent-card-img-fallback {
    color: #94A3B8;
}

/* Remove button */
.remove-recent-form {
    position: absolute;
    top: 8px;
    right: 8px;
    z-index: 5;
    margin: 0;
}
.recent-remove-btn {
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.9);
    border: 1px solid #E2E8F0;
    color: #94A3B8;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    cursor: pointer;
    transition: all 0.15s ease;
    backdrop-filter: blur(4px);
}
.recent-remove-btn:hover {
    background: #FEF2F2;
    border-color: #FECACA;
    color: #EF4444;
}

/* Discount tag */
.recent-discount-tag {
    position: absolute;
    top: 8px;
    left: 8px;
    background: #EF4444;
    color: #FFFFFF;
    font-size: 10.5px;
    font-weight: 700;
    padding: 2px 7px;
    border-radius: 4px;
    letter-spacing: 0.02em;
}

/* Card Body */
.recent-card-body {
    padding: 14px 16px 16px;
    display: flex;
    flex-direction: column;
    flex: 1;
}
.recent-meta-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 6px;
}
.recent-brand-pill {
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    background: #F1F5F9;
    color: #475569;
    padding: 1px 6px;
    border-radius: 4px;
}
.recent-view-time {
    font-size: 10.5px;
    color: #94A3B8;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
.recent-card-title {
    font-size: 14px;
    font-weight: 700;
    line-height: 1.35;
    margin: 0 0 10px 0;
    min-height: 38px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.recent-card-title a {
    color: #0F172A;
    text-decoration: none;
    transition: color 0.15s ease;
}
.recent-card-title a:hover {
    color: #EA580C;
}

/* Price & Stock */
.recent-price-stock-row {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 14px;
}
.recent-price-box {
    display: flex;
    align-items: baseline;
    gap: 6px;
}
.recent-current-price {
    font-size: 15px;
    color: #0F172A;
}
.recent-strikethrough {
    font-size: 11.5px;
    color: #94A3B8;
    text-decoration: line-through;
}
.recent-stock-badge {
    font-size: 10.5px;
    font-weight: 700;
    padding: 2px 7px;
    border-radius: 9999px;
}
.recent-stock-badge.stock-in {
    background: #ECFDF5;
    color: #059669;
    border: 1px solid #A7F3D0;
}
.recent-stock-badge.stock-out {
    background: #FEF2F2;
    color: #DC2626;
    border: 1px solid #FECACA;
}

/* Card Actions */
.recent-card-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: auto;
}
.btn-recent-cart {
    flex: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 7px 12px !important;
    font-size: 12px !important;
    font-weight: 600 !important;
    border-radius: 8px !important;
    background: linear-gradient(135deg, #F97316 0%, #EA580C 100%) !important;
    border: 1px solid #EA580C !important;
    color: #FFFFFF !important;
    box-shadow: 0 2px 8px rgba(249, 115, 22, 0.25) !important;
    transition: all 0.2s ease !important;
}
.btn-recent-cart:hover {
    background: linear-gradient(135deg, #EA580C 0%, #C2410C 100%) !important;
    border-color: #C2410C !important;
    box-shadow: 0 4px 14px rgba(249, 115, 22, 0.35) !important;
    transform: translateY(-1px);
    color: #FFFFFF !important;
}
.btn-recent-wishlist {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    border: 1px solid #E2E8F0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #64748B;
    background: #FFFFFF;
    transition: all 0.15s ease;
    cursor: pointer;
    flex-shrink: 0;
}
.btn-recent-wishlist:hover {
    color: #EF4444;
    border-color: #FECACA;
    background: #FEF2F2;
}

/* Empty State */
.recent-empty-icon {
    background: #FFF7ED;
    color: #EA580C;
}
</style>
