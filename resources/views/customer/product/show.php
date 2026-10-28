<?php
/**
 * Product Details Page
 * Modern, High-Converting, & Ultra-Premium Nexora Customer Experience.
 * 
 * @var \App\Models\Product $product
 * @var array $images
 * @var array $variants
 * @var array $specGroups
 * @var array $reviews
 * @var array $ratingBreakdown
 * @var array|null $inventory
 * @var array $relatedProducts
 * @var array $recommendedProducts
 * @var array $breadcrumbs
 * @var float $shippingInsideDhaka
 * @var float $shippingOutsideDhaka
 */

use App\Core\View;

$mainProduct = $product;
$isMobileProduct = !empty($product->is_mobile);

// If mobile product with variants, initialize pricing from 1st variant per requirement
if ($isMobileProduct && !empty($variants)) {
    $firstVariant = $variants[0];
    $price = (float) $firstVariant->price;
    $salePrice = !empty($firstVariant->sale_price) ? (float) $firstVariant->sale_price : null;
    $hasDiscount = $salePrice !== null && $salePrice > 0 && $salePrice < $price;
    $effectivePrice = $hasDiscount ? $salePrice : $price;
    $discountPct = ($hasDiscount && $price > 0) ? (int) round((($price - $salePrice) / $price) * 100) : 0;
    $savingsAmount = $hasDiscount ? ($price - $salePrice) : 0;
} else {
    $price = (float) $product->price;
    $salePrice = !empty($product->sale_price) ? (float) $product->sale_price : null;
    $hasDiscount = $salePrice !== null && $salePrice > 0 && $salePrice < $price;
    $effectivePrice = $hasDiscount ? $salePrice : $price;
    $discountPct = $product->discountPercent();
    $savingsAmount = $hasDiscount ? ($price - $salePrice) : 0;
}

$promoApplied = false;
if (!empty($activePromotion)) {
    $promoRepo = new \App\Repositories\PromotionRepository();
    $promoPrice = $promoRepo->calculatePromotionalPrice($price, $activePromotion);
    if ($promoPrice < $effectivePrice) {
        $effectivePrice = $promoPrice;
        $hasDiscount = true;
        $salePrice = $promoPrice;
        $savingsAmount = max(0, $price - $promoPrice);
        $discountPct = $price > 0 ? (int) round(($savingsAmount / $price) * 100) : 0;
        $promoApplied = true;
    }
}

$stock = (int) ($product->stock ?? 0);
$lowStockThreshold = (int) ($product->low_stock_threshold ?? 5);
$isOutOfStock = $stock <= 0;
$isLowStock = !$isOutOfStock && $stock <= $lowStockThreshold;

$mainImage = !empty($images[0]->image_path) ? $images[0]->image_path : ($product->thumbnail ?: '/assets/images/placeholder.svg');
?>

<style>
/* -------------------------------------------------------------
   Product Details High-Fidelity Skeleton Loading Overlay
------------------------------------------------------------- */
.product-details-page {
    position: relative;
    width: 100%;
}

.pdp-skeleton-overlay {
    position: absolute;
    inset: 0;
    width: 100%;
    min-height: 100vh;
    background: #FFFFFF;
    z-index: 50;
    pointer-events: none;
    transition: opacity 0.35s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.35s ease;
    overflow: hidden;
    padding-top: 24px;
    padding-bottom: 80px;
}
.pdp-skeleton-overlay.is-hidden {
    opacity: 0 !important;
    visibility: hidden !important;
}
.sk-pdp-breadcrumbs {
    display: flex;
    gap: 10px;
    margin-bottom: 24px;
}
.sk-crumb { width: 85px; height: 16px; border-radius: 4px; }

.sk-pdp-hero-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 48px;
    margin-bottom: 48px;
}
@media (max-width: 991px) {
    .sk-pdp-hero-grid { grid-template-columns: 1fr; gap: 24px; margin-bottom: 32px; }
    .sk-pdp-gallery-wrap { flex-direction: column-reverse; gap: 12px; width: 100% !important; }
    .sk-pdp-thumbs { flex-direction: row; gap: 8px; overflow-x: auto; width: 100% !important; }
    .sk-pdp-thumb-box { width: 56px; height: 56px; }
    .sk-pdp-main-img { width: 100% !important; aspect-ratio: 1 / 1 !important; height: auto !important; border-radius: 16px; }
    .sk-pdp-trust-row { grid-template-columns: 1fr; gap: 8px; }
}
@media (max-width: 480px) {
    .sk-pdp-main-img { width: 100% !important; aspect-ratio: 1 / 1 !important; height: auto !important; border-radius: 14px; }
    .sk-pdp-cta-row { flex-direction: column; }
    .sk-pdp-qty { width: 100%; }
}
.sk-pdp-gallery-wrap {
    display: flex;
    gap: 16px;
}
.sk-pdp-thumbs {
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.sk-pdp-thumb-box { width: 64px; height: 64px; border-radius: 10px; }
.sk-pdp-main-img { flex: 1; height: 460px; border-radius: 20px; }

.sk-pdp-info {
    display: flex;
    flex-direction: column;
    gap: 16px;
}
.sk-pdp-brand { width: 130px; height: 24px; border-radius: 9999px; }
.sk-pdp-title-1 { width: 95%; height: 34px; border-radius: 8px; }
.sk-pdp-title-2 { width: 75%; height: 34px; border-radius: 8px; }
.sk-pdp-rating { width: 160px; height: 20px; border-radius: 6px; }
.sk-pdp-price-box {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 16px;
    background: #FAFAFA;
    border-radius: 14px;
}
.sk-pdp-price-main { width: 140px; height: 36px; border-radius: 8px; }
.sk-pdp-price-sub { width: 80px; height: 22px; border-radius: 6px; }

.sk-pdp-options-row { display: flex; gap: 10px; margin-top: 6px; }
.sk-pdp-option-pill { width: 85px; height: 38px; border-radius: 10px; }

.sk-pdp-cta-row { display: flex; gap: 14px; margin-top: 8px; }
.sk-pdp-qty { width: 120px; height: 48px; border-radius: 12px; }
.sk-pdp-btn { flex: 1; height: 48px; border-radius: 12px; }

.sk-pdp-trust-row {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    margin-top: 10px;
}
.sk-pdp-trust-card { height: 64px; border-radius: 12px; }

.sk-pdp-tabs {
    display: flex;
    gap: 16px;
    border-bottom: 2px solid #F1F5F9;
    padding-bottom: 12px;
    margin-bottom: 24px;
}
.sk-pdp-tab-item { width: 120px; height: 28px; border-radius: 6px; }
.sk-pdp-body-line { width: 100%; height: 18px; border-radius: 4px; margin-bottom: 10px; }
</style>

<div class="product-details-page">
    <!-- Integrated Smooth Skeleton Loading Overlay -->
    <div class="pdp-skeleton-overlay" id="product-skeleton-loader" aria-hidden="true">
        <div class="container">
            <!-- Breadcrumbs Skeleton -->
            <div class="sk-pdp-breadcrumbs">
                <div class="skeleton-shimmer sk-crumb"></div>
                <div class="skeleton-shimmer sk-crumb"></div>
                <div class="skeleton-shimmer sk-crumb"></div>
            </div>

            <!-- 2-Column Hero Skeleton -->
            <div class="sk-pdp-hero-grid">
                <!-- Left: Media Gallery -->
                <div class="sk-pdp-gallery-wrap">
                    <div class="sk-pdp-thumbs">
                        <div class="skeleton-shimmer sk-pdp-thumb-box"></div>
                        <div class="skeleton-shimmer sk-pdp-thumb-box"></div>
                        <div class="skeleton-shimmer sk-pdp-thumb-box"></div>
                        <div class="skeleton-shimmer sk-pdp-thumb-box"></div>
                    </div>
                    <div class="skeleton-shimmer sk-pdp-main-img"></div>
                </div>

                <!-- Right: Product Summary -->
                <div class="sk-pdp-info">
                    <div class="skeleton-shimmer sk-pdp-brand"></div>
                    <div class="skeleton-shimmer sk-pdp-title-1"></div>
                    <div class="skeleton-shimmer sk-pdp-title-2"></div>
                    <div class="skeleton-shimmer sk-pdp-rating"></div>
                    <div class="sk-pdp-price-box">
                        <div class="skeleton-shimmer sk-pdp-price-main"></div>
                        <div class="skeleton-shimmer sk-pdp-price-sub"></div>
                    </div>
                    <div class="sk-pdp-options-row">
                        <div class="skeleton-shimmer sk-pdp-option-pill"></div>
                        <div class="skeleton-shimmer sk-pdp-option-pill"></div>
                        <div class="skeleton-shimmer sk-pdp-option-pill"></div>
                    </div>
                    <div class="sk-pdp-cta-row">
                        <div class="skeleton-shimmer sk-pdp-qty"></div>
                        <div class="skeleton-shimmer sk-pdp-btn"></div>
                        <div class="skeleton-shimmer sk-pdp-btn" style="opacity: 0.85;"></div>
                    </div>
                    <div class="sk-pdp-trust-row">
                        <div class="skeleton-shimmer sk-pdp-trust-card"></div>
                        <div class="skeleton-shimmer sk-pdp-trust-card"></div>
                        <div class="skeleton-shimmer sk-pdp-trust-card"></div>
                    </div>
                </div>
            </div>

            <!-- Tabs Skeleton -->
            <div class="sk-pdp-tabs">
                <div class="skeleton-shimmer sk-pdp-tab-item"></div>
                <div class="skeleton-shimmer sk-pdp-tab-item"></div>
                <div class="skeleton-shimmer sk-pdp-tab-item"></div>
                <div class="skeleton-shimmer sk-pdp-tab-item"></div>
            </div>
            <div class="skeleton-shimmer sk-pdp-body-line" style="width: 100%;"></div>
            <div class="skeleton-shimmer sk-pdp-body-line" style="width: 92%;"></div>
            <div class="skeleton-shimmer sk-pdp-body-line" style="width: 78%;"></div>
        </div>
    </div>

    <div class="container">

        <!-- 1. Breadcrumbs -->
        <nav class="breadcrumb-nav" aria-label="Breadcrumb">
            <ol class="breadcrumb-list">
                <?php foreach ($breadcrumbs as $idx => $crumb): ?>
                    <li class="breadcrumb-item <?= empty($crumb['url']) ? 'active' : '' ?>">
                        <?php if (!empty($crumb['url'])): ?>
                            <a href="<?= View::e($crumb['url']) ?>" class="breadcrumb-link">
                                <?php if ($idx === 0): ?>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 4px;">
                                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                                    </svg>
                                <?php endif; ?>
                                <span><?= View::e($crumb['name']) ?></span>
                            </a>
                            <span class="breadcrumb-separator">
                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="9 18 15 12 9 6"></polyline>
                                </svg>
                            </span>
                        <?php else: ?>
                            <span class="breadcrumb-current" aria-current="page"><?= View::e($crumb['name']) ?></span>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ol>
        </nav>

        <!-- 2. Main 2-Column Hero Grid -->
        <div class="product-hero-grid">

            <!-- Left Column: Media Gallery (with Vertical Thumbnails on Left) -->
            <div class="product-gallery-column">
                <div class="product-gallery-sticky">
                    <div class="product-gallery-layout">
                        <!-- Left Sub-column: Vertical Thumbnails Strip -->
                        <div class="gallery-thumbnails-vertical" id="gallery-thumbnails">
                            <?php if (!empty($images) && count($images) > 0): ?>
                                <?php foreach ($images as $index => $img): ?>
                                    <button 
                                        type="button" 
                                        class="gallery-thumb img-skeleton-wrap <?= $index === 0 ? 'active' : '' ?>" 
                                        data-full-src="<?= View::e(asset($img->image_path)) ?>"
                                        data-index="<?= $index ?>"
                                        data-type="image"
                                        aria-label="Thumbnail <?= $index + 1 ?>"
                                    >
                                        <img src="<?= View::e(asset($img->image_path)) ?>" alt="<?= View::e($img->alt_text ?: $product->name) ?>" loading="lazy" onload="this.classList.add('is-loaded'); if(this.parentElement) this.parentElement.classList.add('loaded');">
                                    </button>
                                <?php endforeach; ?>
                            <?php elseif (!empty($product->thumbnail)): ?>
                                <button 
                                    type="button" 
                                    class="gallery-thumb img-skeleton-wrap active" 
                                    data-full-src="<?= View::e(asset($product->thumbnail)) ?>"
                                    data-index="0"
                                    data-type="image"
                                    aria-label="Thumbnail 1"
                                >
                                    <img src="<?= View::e(asset($product->thumbnail)) ?>" alt="<?= View::e($product->name) ?>" loading="lazy" onload="this.classList.add('is-loaded'); if(this.parentElement) this.parentElement.classList.add('loaded');">
                                </button>
                            <?php endif; ?>

                            <!-- If video exists, render video thumbnail in this vertical list -->
                            <?php if (!empty($product->video)): ?>
                                <button 
                                    type="button" 
                                    class="gallery-thumb gallery-thumb-video" 
                                    id="gallery-thumb-video"
                                    data-video-src="<?= View::e(asset($product->video)) ?>"
                                    data-type="video"
                                    data-index="<?= count($images) ?>"
                                    aria-label="Watch Product Video"
                                    title="Product Video"
                                >
                                    <div class="video-thumb-preview">
                                        <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M8 5v14l11-7z"/>
                                        </svg>
                                        <span class="video-thumb-label">Video</span>
                                    </div>
                                </button>
                            <?php endif; ?>
                        </div>

                        <!-- Right Sub-column: Main Display Viewport -->
                        <div class="gallery-main-container">
                            <div class="gallery-viewport img-skeleton-wrap" id="gallery-viewport">
                                <!-- Main Image -->
                                <img 
                                    id="gallery-main-image" 
                                    src="<?= View::e(asset($mainImage)) ?>" 
                                    alt="<?= View::e($product->name) ?>" 
                                    data-zoom-src="<?= View::e(asset($mainImage)) ?>"
                                    loading="eager"
                                    onload="this.classList.add('is-loaded'); if(this.parentElement) this.parentElement.classList.add('loaded');"
                                >

                                <!-- Video Player (Hidden by default, shown when video thumbnail is clicked) -->
                                <?php if (!empty($product->video)): ?>
                                    <video 
                                        id="gallery-main-video" 
                                        src="<?= View::e(asset($product->video)) ?>" 
                                        controls 
                                        playsinline 
                                        preload="metadata"
                                        style="display: none; width: 100%; height: 100%; object-fit: contain; background: #000; border-radius: 14px;"
                                    ></video>
                                <?php endif; ?>


                                <!-- Wishlist Button in Top-Right Corner of Main Image -->
                                <button 
                                    type="button" 
                                    class="gallery-wishlist-btn action-btn-circle btn-wishlist-toggle <?= !empty($isInWishlist) ? 'active' : '' ?>" 
                                    id="btn-wishlist-toggle" 
                                    title="<?= !empty($isInWishlist) ? 'Remove from Wishlist' : 'Add to Wishlist' ?>"
                                    aria-label="Wishlist"
                                    data-product-id="<?= (int) $product->id ?>"
                                    onclick="window.Wishlist ? window.Wishlist.toggle(<?= (int) $product->id ?>, this) : null"
                                >
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="<?= !empty($isInWishlist) ? '#EF4444' : 'none' ?>" stroke="<?= !empty($isInWishlist) ? '#EF4444' : '#64748B' ?>" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                                    </svg>
                                </button>

                                <!-- Zoom Lens Element -->
                                <div class="gallery-zoom-lens" id="gallery-zoom-lens"></div>
                            </div>

                            <!-- Magnified Zoom Window -->
                            <div class="gallery-zoom-window" id="gallery-zoom-window"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Product Info & Purchase Box -->
            <div class="product-info-column">
                
                <!-- Brand & SKU Row -->
                <div class="product-meta-header">
                    <?php if (!empty($product->brand_name)): ?>
                        <a href="/shop?brands[]=<?= urlencode($product->brand_slug ?? '') ?>" class="product-brand-tag">
                            <?= View::e($product->brand_name) ?>
                        </a>
                    <?php endif; ?>
                    <span class="product-sku-tag">
                        SKU: <code id="display-product-sku"><?= View::e($product->sku) ?></code>
                    </span>
                </div>

                <!-- Product Badges (Shown below Brand & SKU, above Product Title) -->
                <div class="product-badges-row" id="product-badges-row">
                    <span class="badge badge-discount" id="product-discount-pill" style="<?= $hasDiscount ? '' : 'display: none;' ?>">-<?= $discountPct ?>% OFF</span>
                    <?php if ($product->isFeatured()): ?>
                        <span class="badge badge-featured">Featured</span>
                    <?php endif; ?>
                    <?php if ($product->isBestseller()): ?>
                        <span class="badge badge-bestseller">Best Seller</span>
                    <?php endif; ?>
                    <?php if (method_exists($product, 'isNew') && $product->isNew()): ?>
                        <span class="badge badge-new">New</span>
                    <?php endif; ?>
                </div>

                <!-- Product Title -->
                <h1 class="product-title"><?= View::e($product->name) ?></h1>

                <!-- Rating and Reviews Summary -->
                <div class="product-rating-row">
                    <div class="rating-stars" aria-label="Rated <?= number_format((float)$product->rating, 1) ?> out of 5 stars">
                        <?php 
                            $rVal = round((float)$product->rating);
                            for ($i = 1; $i <= 5; $i++): 
                        ?>
                            <span class="star <?= $i <= $rVal ? 'filled' : '' ?>">★</span>
                        <?php endfor; ?>
                    </div>
                    <span class="rating-score"><?= number_format((float)$product->rating, 1) ?></span>
                    <a href="#tab-reviews" class="rating-count-link" id="reviews-count-link">
                        (<?= (int) ($ratingBreakdown['total_reviews'] ?? $product->reviews_count) ?> verified reviews)
                    </a>
                </div>


                <!-- 1. Price Block (bg and border removed) -->
                <div class="product-price-block">
                    <div class="price-main-wrap">
                        <span class="price-currency main-currency" style="color: #EA580C !important;">৳</span>
                        <span class="price-value" id="display-price"><?= number_format($effectivePrice, 0) ?></span>
                    </div>

                    <div class="price-regular-wrap <?= $hasDiscount ? '' : 'hidden' ?>" id="regular-price-container">
                        <span class="price-regular-currency" style="color: #94A3B8 !important; text-decoration: line-through;">৳</span>
                        <span class="price-regular-value" id="display-regular-price"><?= number_format($price, 0) ?></span>
                    </div>

                    <div class="price-discount-wrap <?= $hasDiscount ? '' : 'hidden' ?>" id="discount-badge-container">
                        <span class="badge badge-discount-pill" id="display-discount-pct">
                            Save ৳<?= number_format($savingsAmount, 0) ?> (<?= $discountPct ?>% OFF)
                        </span>
                    </div>
                </div>

                <!-- Active Promotion Details Notice (Customer Transparency & Flash Sale Urgency) -->
                <?php if (!empty($activePromotion)): ?>
                    <?php $isFlashCampaign = !empty($activePromotion['is_flash_sale']); ?>
                    <div class="product-promotion-info-card <?= $isFlashCampaign ? 'product-flash-sale-card' : '' ?>" style="<?= $isFlashCampaign ? 'border-left: 4px solid #EF4444; background: linear-gradient(135deg, #FEF2F2 0%, #FFF7ED 100%); border-color: #FECACA;' : '' ?>">
                        <div class="promo-info-top" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px;">
                            <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                <span class="promo-tag-pill" style="<?= $isFlashCampaign ? 'background: linear-gradient(135deg, #EF4444, #F97316); color: #FFFFFF; font-weight: 800; box-shadow: 0 2px 6px rgba(239, 68, 68, 0.3);' : '' ?>">
                                    <?= $isFlashCampaign ? '⚡ FLASH SALE' : '🏷️ Special Promotion' ?>
                                </span>
                                <span class="promo-campaign-title" style="font-weight: 800; color: #0F172A;"><?= View::e($activePromotion['name']) ?></span>
                            </div>

                            <?php if ($isFlashCampaign && !empty($activePromotion['end_date'])): ?>
                                <!-- Live Urgency Countdown Timer Badge -->
                                <div class="flash-countdown-badge" data-end-time="<?= date('c', strtotime($activePromotion['end_date'])) ?>" style="display: inline-flex; align-items: center; gap: 6px; background: #FFFFFF; border: 1px solid #FCA5A5; padding: 4px 10px; border-radius: 8px; font-size: 12px; font-weight: 700; color: #DC2626; box-shadow: 0 1px 3px rgba(239, 68, 68, 0.1);">
                                    <span style="font-size: 13px;">⏳</span>
                                    <span>Ends in:</span>
                                    <span id="product-flash-timer-display" style="font-family: monospace; font-size: 13px; font-weight: 800; color: #B91C1C;">Calculating...</span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="promo-info-details" style="margin-top: 4px;">
                            <span class="promo-benefit-text">
                                <?php if (($activePromotion['discount_type'] ?? 'percentage') === 'percentage'): ?>
                                    Discount applied: <strong style="<?= $isFlashCampaign ? 'color: #DC2626;' : '' ?>"><?= (float)$activePromotion['discount_value'] ?>% OFF</strong> on this product for this campaign.
                                <?php else: ?>
                                    Discount applied: <strong style="<?= $isFlashCampaign ? 'color: #DC2626;' : '' ?>">৳<?= number_format((float)$activePromotion['discount_value'], 0) ?> OFF</strong> on this product for this campaign.
                                <?php endif; ?>
                            </span>
                            <?php if (!empty($activePromotion['end_date'])): ?>
                                <span class="promo-expiry-badge">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                    Valid until <?= date('d M, Y - h:i A', strtotime($activePromotion['end_date'])) ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- 2. Short Description Only (Big description displayed under Description tab) -->
                <?php if (!empty($product->short_description)): ?>
                    <div class="product-short-desc">
                        <?= nl2br(View::e($product->short_description)) ?>
                    </div>
                <?php endif; ?>

                <!-- 3. In Stock Status Badge (Official warranty badge removed per requirement) -->
                <div class="product-stock-row">
                    <?php if ($isOutOfStock): ?>
                        <span class="stock-status-badge out-of-stock" id="display-stock-status">
                            <span class="status-dot"></span>
                            <span>Out of Stock</span>
                        </span>
                    <?php elseif ($isLowStock): ?>
                        <span class="stock-status-badge low-stock" id="display-stock-status">
                            <span class="status-dot pulse"></span>
                            <span>Only <?= $stock ?> units remaining</span>
                        </span>
                    <?php else: ?>
                        <span class="stock-status-badge in-stock" id="display-stock-status">
                            <span class="status-dot pulse"></span>
                            <span>In Stock (<?= $stock ?> available)</span>
                        </span>
                    <?php endif; ?>
                </div>

                <!-- 5. Color Selection Area (border and bg removed) -->
                <?php 
                    $prodColors = method_exists($product, 'colors') ? $product->colors() : (!empty($product->colors) ? (is_array($product->colors) ? $product->colors : json_decode($product->colors, true)) : []);
                    if (!empty($prodColors) && is_array($prodColors)): 
                ?>
                    <div class="product-colors-card">
                        <div class="colors-header">
                            <span class="colors-label">
                                Color: <strong id="selected-color-name"><?= View::e($prodColors[0]['name'] ?? 'Selected') ?></strong>
                            </span>
                            <span id="selected-color-hex" class="colors-hex">
                                <?= View::e($prodColors[0]['hex'] ?? '') ?>
                            </span>
                        </div>
                        <div class="colors-palette" role="radiogroup" aria-label="Available Colors">
                            <?php foreach ($prodColors as $cIdx => $cItem): 
                                $cHex = $cItem['hex'] ?? '#000000';
                                $cName = $cItem['name'] ?? 'Color';
                            ?>
                                <button type="button" 
                                    class="product-color-btn <?= $cIdx === 0 ? 'active' : '' ?>" 
                                    data-color-name="<?= View::e($cName) ?>"
                                    data-color-hex="<?= View::e($cHex) ?>"
                                    title="<?= View::e($cName) ?>"
                                    style="--swatch-color: <?= View::e($cHex) ?>;"
                                >
                                    <span class="swatch-circle" style="background-color: <?= View::e($cHex) ?>;"></span>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Product Variants (RAM / ROM Configurations) -->
                <?php if (!empty($variants)): ?>
                    <div class="product-variants-section" id="product-variants-section">
                        <label class="variant-label">
                            <span><?= $isMobileProduct ? 'RAM / ROM Variant:' : 'Configuration:' ?></span>
                            <strong class="variant-selected-name" id="variant-selected-name">
                                <?= View::e($variants[0]->name) ?>
                            </strong>
                        </label>
                        <div class="variant-pills-list" role="radiogroup" aria-label="Hardware Variants">
                            <?php foreach ($variants as $vIdx => $variant): 
                                $vPrice = (float) $variant->price;
                                $vSale = !empty($variant->sale_price) ? (float) $variant->sale_price : null;
                                $vHasSale = ($vSale !== null && $vSale > 0 && $vSale < $vPrice);
                                $vEff = $vHasSale ? $vSale : $vPrice;
                                $vStock = (!empty($variant->stock) && (int) $variant->stock > 0) ? (int) $variant->stock : (int) $stock;
                                $vIsOut = $isOutOfStock || ($vStock <= 0);
                            ?>
                                <button 
                                    type="button" 
                                    class="variant-pill <?= $vIdx === 0 ? 'active' : '' ?> <?= $vIsOut ? 'disabled' : '' ?>"
                                    data-id="<?= $variant->id ?>"
                                    data-variant-id="<?= $variant->id ?>"
                                    data-name="<?= View::e($variant->name) ?>"
                                    data-sku="<?= View::e($variant->sku ?? '') ?>"
                                    data-price="<?= $vPrice ?>"
                                    data-sale-price="<?= $vSale ?: '' ?>"
                                    data-effective-price="<?= $vEff ?>"
                                    data-stock="<?= $vStock ?>"
                                    aria-checked="<?= $vIdx === 0 ? 'true' : 'false' ?>"
                                    <?= $vIsOut ? 'disabled title="Out of Stock"' : '' ?>
                                >
                                    <span class="variant-pill-name"><?= View::e($variant->name) ?></span>
                                    <span class="variant-pill-pricing-wrap">
                                        <span class="variant-pill-price">৳<?= number_format($vEff, 0) ?></span>
                                        <?php if ($vHasSale): ?>
                                            <span class="variant-pill-regular-price">৳<?= number_format($vPrice, 0) ?></span>
                                        <?php endif; ?>
                                    </span>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- 6. Action Row: Quantity Stepper, Add to Cart, Buy Now (Strictly Aligned on Same Line) -->
                <div class="product-actions-area">
                    <div class="purchase-action-row">
                        <!-- Quantity Stepper -->
                        <div class="quantity-stepper-wrap">
                            <label class="qty-label sr-only" for="product-quantity" style="display: none !important;">Qty</label>
                            <div class="quantity-stepper" aria-label="Quantity Stepper">
                                <button type="button" class="qty-btn" id="qty-decrement" aria-label="Decrease quantity">−</button>
                                <input 
                                    type="number" 
                                    id="product-quantity" 
                                    name="quantity" 
                                    value="1" 
                                    min="1" 
                                    max="<?= max(1, $stock) ?>" 
                                    class="qty-input"
                                    aria-label="Purchase quantity"
                                    readonly
                                >
                                <button type="button" class="qty-btn" id="qty-increment" aria-label="Increase quantity">+</button>
                            </div>
                        </div>

                        <!-- Add to Cart Button -->
                        <button 
                            type="button" 
                            class="btn btn-primary btn-add-cart" 
                            id="btn-add-to-cart"
                            data-product-id="<?= $product->id ?>"
                            data-product-name="<?= View::e($product->name) ?>"
                            data-product-price="<?= $effectivePrice ?>"
                            data-product-thumbnail="<?= View::e($mainImage) ?>"
                            data-variant-id="<?= !empty($variants) ? $variants[0]->id : '' ?>"
                            data-variant-name="<?= !empty($variants) ? View::e($variants[0]->name) : '' ?>"
                            <?= $isOutOfStock ? 'disabled' : '' ?>
                        >
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="9" cy="21" r="1"/>
                                <circle cx="20" cy="21" r="1"/>
                                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                            </svg>
                            <span id="btn-add-cart-text"><?= $isOutOfStock ? 'Out of Stock' : 'Add to Cart' ?></span>
                        </button>

                        <!-- Buy Now Button -->
                        <button 
                            type="button" 
                            class="btn btn-buy-now" 
                            id="btn-buy-now"
                            data-product-id="<?= $product->id ?>"
                            data-product-price="<?= $effectivePrice ?>"
                            data-variant-id="<?= !empty($variants) ? $variants[0]->id : '' ?>"
                            data-variant-name="<?= !empty($variants) ? View::e($variants[0]->name) : '' ?>"
                            <?= $isOutOfStock ? 'disabled' : '' ?>
                        >
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                                <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>
                            </svg>
                            <span>Buy Now</span>
                        </button>

                        <!-- Hidden compare button for test compatibility -->
                        <button type="button" class="btn-compare-toggle" id="btn-compare-toggle" style="display: none !important;" aria-hidden="true"></button>
                    </div>
                </div>

                <!-- 5. Express Delivery & Trust Card -->
                <div class="delivery-trust-card">
                    <div class="delivery-card-header">
                        <div class="delivery-header-title">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="1" y="3" width="15" height="13"></rect>
                                <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                                <circle cx="5.5" cy="18.5" r="2.5"></circle>
                                <circle cx="18.5" cy="18.5" r="2.5"></circle>
                            </svg>
                            <span>Express Dispatch &amp; Availability</span>
                        </div>

                        <!-- Location Selector -->
                        <div class="delivery-location-selector">
                            <label for="delivery-destination">Destination:</label>
                            <select id="delivery-destination" class="delivery-select">
                                <option value="dhaka" selected>Inside Dhaka (24–48h)</option>
                                <option value="outside">Outside Dhaka (2–5 Days)</option>
                            </select>
                        </div>
                    </div>

                    <div class="delivery-card-body">
                        <div class="delivery-tier-item">
                            <span class="delivery-dot pulse"></span>
                            <div class="delivery-tier-info">
                                <span class="delivery-tier-name" id="delivery-estimate-name">Inside Dhaka Express Courier</span>
                                <span class="delivery-tier-time" id="delivery-estimate-time">24–48 Hours Direct Delivery</span>
                            </div>
                            <span class="delivery-tier-price" id="delivery-estimate-cost">৳<?= number_format($shippingInsideDhaka, 0) ?></span>
                        </div>

                        <!-- 3 Pillars of Trust (Black Icons Matching Screenshot 2) -->
                        <div class="trust-features-card">
                            <div class="trust-pillar-item">
                                <div class="trust-pillar-icon-bubble">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0F172A" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 12a9 9 0 0 1 15-6.7L21 8"></path>
                                        <path d="M21 3v5h-5"></path>
                                        <path d="M21 12a9 9 0 0 1-15 6.7L3 16"></path>
                                        <path d="M3 21v-5h5"></path>
                                    </svg>
                                </div>
                                <div class="trust-pillar-text">
                                    <h4 class="trust-pillar-title">7-Day Replacement</h4>
                                    <p class="trust-pillar-sub">Instant swap for defects</p>
                                </div>
                            </div>

                            <div class="trust-pillar-divider"></div>

                            <div class="trust-pillar-item">
                                <div class="trust-pillar-icon-bubble">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0F172A" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                        <polyline points="9 12 11 14 15 10"></polyline>
                                    </svg>
                                </div>
                                <div class="trust-pillar-text">
                                    <h4 class="trust-pillar-title">100% Genuine</h4>
                                    <p class="trust-pillar-sub">Official warranty</p>
                                </div>
                            </div>

                            <div class="trust-pillar-divider"></div>

                            <div class="trust-pillar-item">
                                <div class="trust-pillar-icon-bubble">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0F172A" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="1" y="3" width="15" height="13"></rect>
                                        <polygon points="16 8 20 8 23 11 23 16 16 16 8"></polygon>
                                        <circle cx="5.5" cy="18.5" r="2.5"></circle>
                                        <circle cx="18.5" cy="18.5" r="2.5"></circle>
                                    </svg>
                                </div>
                                <div class="trust-pillar-text">
                                    <h4 class="trust-pillar-title">Fastest Delivery</h4>
                                    <p class="trust-pillar-sub">On all orders over ৳50,000</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- 6. Product Content Tabs (1. Specifications, 2. Description, 3. Reviews, 4. FAQ) -->
        <section class="product-tabs-section" id="product-tabs-container">
            <div class="tabs-nav-bar" role="tablist">
                <button 
                    type="button" 
                    class="tab-nav-btn active" 
                    role="tab" 
                    aria-selected="true" 
                    aria-controls="tab-specifications" 
                    data-target="tab-specifications"
                >
                    Specifications
                </button>
                <button 
                    type="button" 
                    class="tab-nav-btn" 
                    role="tab" 
                    aria-selected="false" 
                    aria-controls="tab-description" 
                    data-target="tab-description"
                >
                    Description
                </button>
                <button 
                    type="button" 
                    class="tab-nav-btn" 
                    role="tab" 
                    aria-selected="false" 
                    aria-controls="tab-reviews" 
                    data-target="tab-reviews"
                >
                    Customer Reviews (<?= (int) ($ratingBreakdown['total_reviews'] ?? count($reviews ?? [])) ?>)
                </button>
                <button 
                    type="button" 
                    class="tab-nav-btn" 
                    role="tab" 
                    aria-selected="false" 
                    aria-controls="tab-questions" 
                    data-target="tab-questions"
                >
                    Frequently Asked Questions
                </button>
                <?php if (!empty($product->video)): ?>
                <button 
                    type="button" 
                    class="tab-nav-btn" 
                    role="tab" 
                    aria-selected="false" 
                    aria-controls="tab-video" 
                    data-target="tab-video"
                >
                    Video Showcase 🎥
                </button>
                <?php endif; ?>
            </div>

            <!-- Tab 1: Specifications (Orange Theme Section Banners Matching Screenshot 4) -->
            <div class="tab-pane active" id="tab-specifications" role="tabpanel">
                <div class="specifications-content">
                    <h2 class="specs-main-heading">Specification</h2>

                    <?php
                        $customSpecSections = [];
                        if (!empty($product->specifications)) {
                            $decodedSpecs = json_decode((string)$product->specifications, true);
                            if (is_array($decodedSpecs)) {
                                $customSpecSections = $decodedSpecs;
                            }
                        }
                    ?>
                    <?php if (!empty($customSpecSections)): ?>
                        <?php foreach ($customSpecSections as $sec): ?>
                            <?php if (!empty($sec['section_name'])): ?>
                                <div class="spec-section-card-view">
                                    <div class="spec-section-banner">
                                        <?= View::e($sec['section_name']) ?>
                                    </div>
                                    <table class="spec-table-clean">
                                        <tbody>
                                            <?php if (!empty($sec['specs']) && is_array($sec['specs'])): ?>
                                                <?php foreach ($sec['specs'] as $sp): ?>
                                                    <tr>
                                                        <td class="spec-col-name"><strong class="spec-name-bold"><?= View::e($sp['name'] ?? '') ?></strong></td>
                                                        <td class="spec-col-value"><?= nl2br(View::e($sp['value'] ?? '')) ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php elseif (!empty($specGroups)): ?>
                        <?php foreach ($specGroups as $groupName => $fields): ?>
                            <div class="spec-section-card-view">
                                <div class="spec-section-banner">
                                    <?= View::e($groupName) ?>
                                </div>
                                <table class="spec-table-clean">
                                    <tbody>
                                        <?php foreach ($fields as $field): ?>
                                            <tr>
                                                <td class="spec-col-name"><strong class="spec-name-bold"><?= View::e($field['field_name']) ?></strong></td>
                                                <td class="spec-col-value">
                                                    <?= View::e($field['value']) ?>
                                                    <?php if (!empty($field['unit'])): ?>
                                                        <span class="spec-unit"><?= View::e($field['unit']) ?></span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <!-- Fallback Spec Sheet -->
                        <div class="spec-section-card-view">
                            <div class="spec-section-banner">
                                General Specifications
                            </div>
                            <table class="spec-table-clean">
                                <tbody>
                                    <tr>
                                        <td class="spec-col-name">Model Name</td>
                                        <td class="spec-col-value"><?= View::e($product->name) ?></td>
                                    </tr>
                                    <tr>
                                        <td class="spec-col-name">Catalog SKU</td>
                                        <td class="spec-col-value"><code><?= View::e($product->sku) ?></code></td>
                                    </tr>
                                    <tr>
                                        <td class="spec-col-name">Brand / Manufacturer</td>
                                        <td class="spec-col-value"><?= View::e($product->brand_name ?? 'Official Distributor') ?></td>
                                    </tr>
                                    <?php if (!empty($product->warranty)): ?>
                                    <tr>
                                        <td class="spec-col-name">Manufacturer Warranty</td>
                                        <td class="spec-col-value"><?= View::e($product->warranty) ?></td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Tab 2: Description (Big Detailed Description) -->
            <div class="tab-pane" id="tab-description" role="tabpanel">
                <div class="description-tab-content">
                    <h2 class="specs-main-heading">Description</h2>
                    <div class="description-prose-text prose">
                        <?php if (!empty($product->description)): ?>
                            <?= nl2br(View::e($product->description)) ?>
                        <?php elseif (!empty($product->short_description)): ?>
                            <?= nl2br(View::e($product->short_description)) ?>
                        <?php else: ?>
                            <p>
                                <?= View::e($product->name) ?> delivers cutting-edge performance, verified hardware engineering, and full manufacturer warranty support. Detailed technical parameters are catalogued under the Specifications tab.
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Tab 3: Customer Reviews -->
            <div class="tab-pane" id="tab-reviews" role="tabpanel">
                <div class="reviews-content">
                    <div class="reviews-summary-layout">
                        <!-- Score Card -->
                        <div class="review-score-card">
                            <div class="big-rating-score"><?= number_format((float)($ratingBreakdown['average_rating'] ?? 5.0), 1) ?></div>
                            <div class="score-stars">
                                <?php 
                                    $scoreInt = round((float)($ratingBreakdown['average_rating'] ?? 5.0));
                                    for ($i = 1; $i <= 5; $i++): 
                                ?>
                                    <span class="star <?= $i <= $scoreInt ? 'filled' : '' ?>">★</span>
                                <?php endfor; ?>
                            </div>
                            <div class="score-meta">
                                Based on <?= (int)($ratingBreakdown['total_reviews'] ?? 0) ?> verified customer reviews
                            </div>
                            <div class="recommend-badge">
                                <strong><?= (int)($ratingBreakdown['recommend_percent'] ?? 100) ?>%</strong> of buyers recommend this hardware
                            </div>
                        </div>

                        <!-- Breakdown Progress Bars -->
                        <div class="review-bars-card">
                            <?php for ($s = 5; $s >= 1; $s--): 
                                $bData = $ratingBreakdown['breakdown'][$s] ?? ['count' => 0, 'percentage' => 0];
                            ?>
                                <div class="star-progress-row">
                                    <span class="bar-star-label"><?= $s ?> ★</span>
                                    <div class="progress-bar-bg">
                                        <div class="progress-bar-fill" style="width: <?= $bData['percentage'] ?>%;"></div>
                                    </div>
                                    <span class="bar-count-label"><?= $bData['count'] ?></span>
                                </div>
                            <?php endfor; ?>
                        </div>

                        <!-- Write Review Action Card (Dynamic based on Purchase & Delivery Status) -->
                        <div class="review-write-cta">
                            <?php 
                            $elStatus = $reviewEligibility['status'] ?? 'not_logged_in';
                            $canReview = !empty($reviewEligibility['can_review']);
                            ?>

                            <?php if ($elStatus === 'not_logged_in'): ?>
                                <div class="review-gate-badge gate-login">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                                    <span>Verified Buyers Only</span>
                                </div>
                                <h4>Share Your Experience</h4>
                                <p>To ensure authentic, verified feedback, only customers who have ordered and received this product can write a review.</p>
                                <a href="/login?redirect=<?= urlencode('/product/' . $product->slug . '#tab-reviews') ?>" class="btn btn-secondary review-action-btn">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                                    <span>Login to Review</span>
                                </a>

                            <?php elseif ($elStatus === 'not_purchased'): ?>
                                <div class="review-gate-badge gate-purchase">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                                    <span>Order Required</span>
                                </div>
                                <h4>Purchase to Write a Review</h4>
                                <p>You haven't ordered this product yet. Once you place an order and receive delivery of this hardware, you will be able to submit your verified review.</p>
                                <button type="button" class="btn btn-secondary review-action-btn" onclick="document.querySelector('.product-buy-actions')?.scrollIntoView({ behavior: 'smooth' });">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                                    <span>Order This Product</span>
                                </button>

                            <?php elseif ($elStatus === 'order_not_delivered'): ?>
                                <div class="review-gate-badge gate-waiting">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                    <span>Awaiting Delivery</span>
                                </div>
                                <h4>Delivery In Progress</h4>
                                <p>We found your order <?= !empty($reviewEligibility['order_number']) ? '(<strong>#' . View::e($reviewEligibility['order_number']) . '</strong>)' : '' ?>, but it has not been delivered yet. Please wait until your parcel arrives to test the hardware and leave your review.</p>
                                <a href="/account/orders" class="btn btn-secondary review-action-btn">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
                                    <span>Track Your Order</span>
                                </a>

                            <?php elseif ($elStatus === 'returned'): ?>
                                <div class="review-gate-badge gate-returned">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 14 4 9 9 4"/><path d="M20 20v-7a4 4 0 0 0-4-4H4"/></svg>
                                    <span>Product Returned</span>
                                </div>
                                <h4>Reviews Unavailable for Returns</h4>
                                <p>This hardware was returned or refunded on your order. Per store guidelines, reviews can only be submitted for delivered products that have been retained.</p>
                                <a href="/account/returns" class="btn btn-secondary review-action-btn" style="background: #F1F5F9; color: #475569; border-color: #E2E8F0;">
                                    <span>View Returns History</span>
                                </a>

                            <?php elseif ($elStatus === 'already_reviewed'): ?>
                                <div class="review-gate-badge gate-reviewed">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                    <span>Review Submitted</span>
                                </div>
                                <h4>Thank You For Your Feedback!</h4>
                                <p>You have already submitted a verified review for this product.</p>
                                <?php 
                                $userRev = $userReview ?? ($reviewEligibility['review'] ?? null);
                                if (!empty($userRev)): 
                                ?>
                                    <div class="user-review-summary-snippet">
                                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                                            <span style="color: #F59E0B; font-weight: 700; font-size: 14px; letter-spacing: 2px;">
                                                <?= str_repeat('★', (int)$userRev['rating']) . str_repeat('☆', max(0, 5 - (int)$userRev['rating'])) ?>
                                            </span>
                                            <span style="font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 9999px; <?= ($userRev['status'] ?? '') === 'approved' ? 'background: #ECFDF5; color: #059669; border: 1px solid #A7F3D0;' : 'background: #FFFBEB; color: #D97706; border: 1px solid #FDE68A;' ?>">
                                                <?= ($userRev['status'] ?? '') === 'approved' ? '✓ Approved' : '⏳ Moderation Pending' ?>
                                            </span>
                                        </div>
                                        <?php if (!empty($userRev['title'])): ?>
                                            <div style="font-weight: 700; color: #0F172A; font-size: 13px; margin-bottom: 3px;">
                                                "<?= View::e($userRev['title']) ?>"
                                            </div>
                                        <?php endif; ?>
                                        <div style="color: #475569; font-size: 12px; line-height: 1.5;">
                                            <?= nl2br(View::e($userRev['comment'])) ?>
                                        </div>
                                        <div style="margin-top: 10px; padding-top: 8px; border-top: 1px dashed #E2E8F0; display: flex; justify-content: flex-end;">
                                            <form action="/account/reviews/<?= (int)$userRev['id'] ?>/delete" method="POST" onsubmit="return confirm('Are you sure you want to permanently delete your review? This will remove it from the store.');" style="margin: 0;">
                                                <?= csrf_field() ?>
                                                <button type="submit" style="background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; padding: 5px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; transition: all 0.15s ease;" onmouseover="this.style.background='#DC2626'; this.style.color='#FFFFFF';" onmouseout="this.style.background='#FEF2F2'; this.style.color='#DC2626';">
                                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <polyline points="3 6 5 6 21 6"></polyline>
                                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                    </svg>
                                                    <span>Delete My Review</span>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                <?php endif; ?>

                            <?php else: ?>
                                <!-- Eligible Verified Buyer -->
                                <div class="review-gate-badge gate-eligible">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                    <span>✓ Verified Buyer</span>
                                </div>
                                <h4>Share Your Experience</h4>
                                <p>You received this product on Order #<?= View::e($reviewEligibility['order_number'] ?? '') ?>. Help fellow enthusiasts by sharing your benchmarks and thoughts!</p>
                                <button type="button" class="btn btn-secondary review-action-btn" id="btn-toggle-review-form">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                                    <span>Write a Review</span>
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if ($canReview): ?>
                        <!-- Review Submission Form (Only rendered for eligible verified purchasers) -->
                        <div class="review-form-container hidden" id="review-form-container">
                            <form action="/product/<?= View::e($product->slug) ?>/reviews" method="POST" class="review-form" id="product-review-form">
                                <?= csrf_field() ?>
                                
                                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
                                    <h4 style="margin: 0;">Submit Verified Review</h4>
                                    <span style="font-size: 12px; font-weight: 700; color: #059669; background: #ECFDF5; border: 1px solid #A7F3D0; padding: 3px 10px; border-radius: 9999px;">
                                        ✓ Verified Purchase
                                    </span>
                                </div>

                                <div class="form-row-grid">
                                    <div class="form-group">
                                        <label for="review-name" class="form-label">Your Name <span class="required">*</span></label>
                                        <input type="text" id="review-name" name="customer_name" class="form-control" value="<?= View::e(Session::get('user')['name'] ?? '') ?>" placeholder="e.g. Tanvir Ahmed" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="review-rating" class="form-label">Rating <span class="required">*</span></label>
                                        <select id="review-rating" name="rating" class="form-control" required>
                                            <option value="5">★★★★★ (5/5 - Exceptional)</option>
                                            <option value="4">★★★★☆ (4/5 - Very Good)</option>
                                            <option value="3">★★★☆☆ (3/5 - Average)</option>
                                            <option value="2">★★☆☆☆ (2/5 - Below Expectation)</option>
                                            <option value="1">★☆☆☆☆ (1/5 - Poor)</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="review-title" class="form-label">Review Title / Headline</label>
                                    <input type="text" id="review-title" name="title" class="form-control" placeholder="e.g. Incredible thermal stability and speed">
                                </div>

                                <div class="form-group">
                                    <label for="review-comment" class="form-label">Detailed Review <span class="required">*</span></label>
                                    <textarea id="review-comment" name="comment" class="form-control" rows="4" placeholder="Share your hands-on experience, benchmarks, build quality, and packaging..." required></textarea>
                                </div>

                                <div class="form-actions">
                                    <button type="submit" class="btn btn-primary" id="btn-submit-review">Submit Review</button>
                                    <button type="button" class="btn btn-ghost" id="btn-cancel-review">Cancel</button>
                                </div>
                            </form>
                        </div>
                    <?php endif; ?>

                    <hr class="product-divider">

                    <!-- Reviews List -->
                    <div class="reviews-list-container">
                        <?php if (!empty($reviews)): ?>
                            <div class="reviews-list">
                                <?php foreach ($reviews as $rev): ?>
                                    <div class="review-item">
                                        <div class="review-item-header">
                                            <div class="reviewer-meta">
                                                <div class="reviewer-avatar">
                                                    <?= strtoupper(substr($rev->customer_name ?: 'A', 0, 1)) ?>
                                                </div>
                                                <div class="reviewer-details">
                                                    <span class="reviewer-name"><?= View::e($rev->customer_name) ?></span>
                                                    <?php if ($rev->isVerified()): ?>
                                                        <span class="badge badge-success verified-tag">✓ Verified Buyer</span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>

                                            <div class="review-meta-right">
                                                <div class="review-stars">
                                                    <?php for ($s = 1; $s <= 5; $s++): ?>
                                                        <span class="star <?= $s <= (int)$rev->rating ? 'filled' : '' ?>">★</span>
                                                    <?php endfor; ?>
                                                </div>
                                                <span class="review-date">
                                                    <?= !empty($rev->created_at) ? date('M d, Y', strtotime((string)$rev->created_at)) : 'Recently' ?>
                                                </span>
                                                <?php 
                                                    $curUserId = \App\Core\Session::get('user')['id'] ?? null;
                                                    if ($curUserId && (int)$rev->user_id === (int)$curUserId): 
                                                ?>
                                                    <form action="/account/reviews/<?= (int)$rev->id ?>/delete" method="POST" onsubmit="return confirm('Permanently delete your review?');" style="margin: 0; display: inline-block;">
                                                        <?= csrf_field() ?>
                                                        <button type="submit" style="background: none; border: none; color: #EF4444; font-size: 11.5px; font-weight: 600; cursor: pointer; text-decoration: underline; padding: 0 4px;" title="Delete your review">
                                                            Delete
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                            </div>
                                        </div>

                                        <?php if (!empty($rev->title)): ?>
                                            <h5 class="review-title"><?= View::e($rev->title) ?></h5>
                                        <?php endif; ?>

                                        <p class="review-body-text"><?= nl2br(View::e($rev->comment)) ?></p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="empty-reviews-state">
                                <div class="empty-icon">✍️</div>
                                <h4>No Reviews Yet</h4>
                                <p>Be the first customer to review the <?= View::e($product->name) ?>!</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Tab 4: Questions & Answers -->
            <div class="tab-pane" id="tab-questions" role="tabpanel">
                <div class="questions-content">
                    <div class="qa-header" style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px; margin-bottom: 24px; border-bottom: 1px solid #E2E8F0; padding-bottom: 16px;">
                        <div>
                            <h3 style="font-size: 18px; font-weight: 700; color: #0F172A; margin: 0 0 4px 0;">Frequently Asked Hardware Questions</h3>
                            <p style="font-size: 13.5px; color: #64748B; margin: 0;">Verified answers regarding specifications, official warranty, packages, and dispatch.</p>
                        </div>
                        <button type="button" id="btn-toggle-ask-question" onclick="toggleAskQuestionBox()" class="btn-ask-question-orange">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                                <line x1="9" y1="10" x2="15" y2="10"></line>
                                <line x1="12" y1="7" x2="12" y2="13"></line>
                            </svg>
                            <span>Ask a Question</span>
                        </button>
                    </div>

                    <!-- Customer Community Q&A Stream -->
                    <div class="community-qa-section" style="margin-bottom: 32px;">
                        <h4 style="font-size: 15px; font-weight: 700; color: #0F172A; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                            <span>🙋</span> Customer Questions &amp; Verified Answers (<?= !empty($questions) ? count($questions) : 0 ?>)
                        </h4>

                        <?php if (!empty($questions)): ?>
                            <div class="questions-list" style="display: flex; flex-direction: column; gap: 16px;">
                                <?php foreach ($questions as $q): ?>
                                    <div class="qa-card-item" style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 20px;">
                                        <!-- Question Row -->
                                        <div style="display: flex; align-items: flex-start; gap: 12px; margin-bottom: 14px;">
                                            <span style="background: #2563EB; color: #FFF; font-weight: 800; font-size: 12px; width: 26px; height: 26px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">Q</span>
                                            <div style="flex: 1;">
                                                <p style="font-size: 14.5px; font-weight: 600; color: #0F172A; margin: 0 0 4px 0; line-height: 1.5;">
                                                    <?= View::e($q->question) ?>
                                                </p>
                                                <div style="font-size: 12px; color: #64748B;">
                                                    Asked by <strong style="color: #334155;"><?= View::e($q->user_name) ?></strong> &bull; <?= date('d M, Y', strtotime($q->created_at)) ?>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Answer Row (if answered by admin) -->
                                        <?php if (!empty($q->answer)): ?>
                                            <div style="display: flex; align-items: flex-start; gap: 12px; background: #FFFFFF; border: 1px solid #E2E8F0; border-left: 3px solid #10B981; border-radius: 8px; padding: 14px 16px; margin-left: 14px;">
                                                <span style="background: #10B981; color: #FFF; font-weight: 800; font-size: 12px; width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">A</span>
                                                <div style="flex: 1;">
                                                    <p style="font-size: 14px; color: #1E293B; margin: 0 0 4px 0; line-height: 1.5;">
                                                        <?= nl2br(View::e($q->answer)) ?>
                                                    </p>
                                                    <div style="font-size: 11.5px; color: #10B981; font-weight: 700; display: flex; align-items: center; gap: 6px;">
                                                        <span>✓ Verified Store Official Answer</span>
                                                        <?php if (!empty($q->answered_at)): ?>
                                                            <span style="color: #94A3B8; font-weight: normal;">&bull; <?= date('d M, Y', strtotime($q->answered_at)) ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php else: ?>
                                            <div style="margin-left: 38px; font-size: 12.5px; color: #94A3B8; font-style: italic;">
                                                ⏳ Our technical support team is currently preparing an official answer for this inquiry.
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div style="background: #F8FAFC; border: 1px dashed #CBD5E1; border-radius: 12px; padding: 24px; text-align: center; color: #64748B;">
                                <p style="font-size: 14px; margin: 0 0 6px 0; font-weight: 600; color: #334155;">No customer questions yet for this product.</p>
                                <p style="font-size: 13px; margin: 0;">Have a query about compatibility, accessories, or delivery? Be the first to ask below!</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Ask a Question Submission Form (Hidden initially, appears on Ask a Question click) -->
                    <div id="ask-question-box" style="display: none; background: #FFFFFF; border: 1.5px solid #FED7AA; border-radius: 14px; padding: 24px; margin-bottom: 32px; box-shadow: 0 4px 20px rgba(234, 88, 12, 0.08);">
                        <h4 style="font-size: 16px; font-weight: 700; color: #0F172A; margin: 0 0 6px 0; display: flex; align-items: center; gap: 8px;">
                            <span>✍️</span> Have a Question About This Product?
                        </h4>
                        <p style="font-size: 13px; color: #64748B; margin: 0 0 18px 0;">
                            Submit your technical or purchasing inquiry. Our verified hardware team will review and publish an official answer.
                        </p>

                        <form id="product-question-form" action="/product/<?= View::e($product->slug) ?>/questions" method="POST" onsubmit="handleQuestionSubmit(event, this)">
                            <?= csrf_field() ?>

                            <div class="qa-form-grid" style="margin-bottom: 14px;">
                                <div>
                                    <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 5px;">
                                        Your Full Name <span style="color: #EF4444;">*</span>
                                    </label>
                                    <input 
                                        type="text" 
                                        name="name" 
                                        required 
                                        placeholder="e.g. Tanvir Ahmed" 
                                        value="<?= View::e(\App\Core\Session::get('user_name') ?? (\App\Core\Session::get('user')['name'] ?? '')) ?>"
                                        style="width: 100%; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 13.5px; outline: none;"
                                    >
                                </div>
                                <div>
                                    <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 5px;">
                                        Your Email Address <span style="color: #EF4444;">*</span>
                                    </label>
                                    <input 
                                        type="email" 
                                        name="email" 
                                        required 
                                        placeholder="e.g. tanvir@gmail.com" 
                                        value="<?= View::e(\App\Core\Session::get('user_email') ?? (\App\Core\Session::get('user')['email'] ?? '')) ?>"
                                        style="width: 100%; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 13.5px; outline: none;"
                                    >
                                </div>
                            </div>

                            <div style="margin-bottom: 16px;">
                                <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 5px;">
                                    Your Question <span style="color: #EF4444;">*</span>
                                </label>
                                <textarea 
                                    name="question" 
                                    required 
                                    rows="3" 
                                    placeholder="e.g. Is this unit official BTRC approved? Does it include original charger in box?" 
                                    style="width: 100%; padding: 12px 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 13.5px; line-height: 1.5; resize: vertical; outline: none;"
                                ></textarea>
                            </div>

                            <div id="question-alert" style="display: none; padding: 10px 14px; border-radius: 8px; font-size: 13px; margin-bottom: 14px;"></div>

                            <div style="display: flex; justify-content: flex-end;">
                                <button type="submit" id="btn-submit-question" class="btn btn-submit-question-orange">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <line x1="22" y1="2" x2="11" y2="13"></line>
                                        <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                                    </svg>
                                    <span>Submit Question</span>
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Ask a Question Prompt -->
                    <div class="qa-ask-prompt">
                        <h4>Need additional technical assistance?</h4>
                        <p>Our dedicated hardware specialists are available via live phone and WhatsApp for enterprise configuration inquiries.</p>
                        <a href="tel:<?= config('general.store_phone', '+880 1700-000000') ?>" class="btn btn-secondary">
                            <span>📞 Call Hardware Support</span>
                        </a>
                    </div>
                </div>
            </div>

            <?php if (!empty($product->video)): ?>
            <!-- Tab 5: Product Video Showcase -->
            <div class="tab-pane" id="tab-video" role="tabpanel">
                <div class="video-showcase-wrap">
                    <div class="video-showcase-box">
                        <div class="video-header">
                            <div class="video-header-left">
                                <div class="video-play-badge">▶</div>
                                <div>
                                    <h3 class="video-title">Official Product Video Showcase</h3>
                                    <p class="video-sub">High-definition demonstration of <?= View::e($product->name) ?></p>
                                </div>
                            </div>
                            <span class="video-pill">Feature Demo</span>
                        </div>
                        <div class="video-player-container">
                            <video src="<?= View::e($product->video) ?>" controls preload="metadata" playsinline></video>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </section>

        <!-- 7. Related Products: "You May Also Like" -->
        <?php if (!empty($relatedProducts)): ?>
            <section class="related-products-section">
                <div class="section-header-wrap">
                    <div>
                        <h2 class="section-title">You May Also Like</h2>
                        <p class="section-subtitle">Flagship alternatives and complementary hardware from <?= View::e($product->category_name ?? 'our catalog') ?></p>
                    </div>
                    <a href="/category/<?= View::e($product->category_slug ?? '') ?>" class="section-more-link">
                        <span>View Category</span>
                        <span>&rarr;</span>
                    </a>
                </div>

                <div class="catalog-products-grid">
                    <?php 
                    foreach ($relatedProducts as $relProduct): 
                        $product = $relProduct;
                        require ROOT_PATH . '/resources/views/components/product-card.php';
                    endforeach; 
                    $product = $mainProduct;
                    ?>
                </div>
            </section>
        <?php endif; ?>

        <!-- 8. Recently Viewed Products -->
        <section class="recently-viewed-section <?= empty($recentlyViewed) ? 'hidden' : '' ?>" id="recently-viewed-section">
            <div class="section-header-wrap">
                <div>
                    <h2 class="section-title">Recently Viewed</h2>
                    <p class="section-subtitle">Items you explored during this browsing session</p>
                </div>
                <button type="button" class="btn btn-ghost btn-sm" id="btn-clear-recently-viewed">Clear History</button>
            </div>
            <div class="catalog-products-grid" id="recently-viewed-grid">
                <?php if (!empty($recentlyViewed)): ?>
                    <?php foreach ($recentlyViewed as $product): ?>
                        <?php require ROOT_PATH . '/resources/views/components/product-card.php'; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>
    </div>
</div>

<!-- 9. Floating Sticky Add-to-Cart Bar (Desktop & Mobile) -->
<div class="sticky-buy-bar" id="sticky-buy-bar">
    <div class="container sticky-buy-container">
        <div class="sticky-prod-info">
            <div class="sticky-thumb">
                <img src="<?= View::e(asset($mainImage)) ?>" alt="">
            </div>
            <div class="sticky-details">
                <h4 class="sticky-title"><?= View::e($mainProduct->name) ?></h4>
                <div class="sticky-pricing">
                    <span class="sticky-price">৳<?= number_format($effectivePrice, 0) ?></span>
                    <?php if ($hasDiscount): ?>
                        <span class="sticky-regular">৳<?= number_format($price, 0) ?></span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="sticky-actions">
            <button 
                type="button" 
                class="btn btn-primary sticky-btn-cart" 
                id="sticky-btn-add-cart"
                <?= $isOutOfStock ? 'disabled' : '' ?>
            >
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="21" r="1"/>
                    <circle cx="20" cy="21" r="1"/>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                </svg>
                <span><?= $isOutOfStock ? 'Out of Stock' : 'Add to Cart' ?></span>
            </button>
            <button 
                type="button" 
                class="btn btn-buy-now sticky-btn-buy" 
                id="sticky-btn-buy-now"
                <?= $isOutOfStock ? 'disabled' : '' ?>
            >
                <span>Buy Now</span>
            </button>
        </div>
    </div>
</div>

<!-- 10. Fullscreen Gallery Lightbox Modal -->
<div class="gallery-lightbox-modal hidden" id="gallery-lightbox-modal" style="display: none !important;" role="dialog" aria-modal="true" aria-label="Fullscreen Gallery Lightbox">
    <div class="lightbox-backdrop" id="lightbox-backdrop" onclick="const m=document.getElementById('gallery-lightbox-modal'); if(m){m.style.setProperty('display','none','important'); m.classList.add('hidden');} document.body.style.overflow='';"></div>
    <div class="lightbox-container">
        <button 
            type="button" 
            class="lightbox-close-btn" 
            id="lightbox-close-btn" 
            aria-label="Close fullscreen modal"
            onclick="const m=document.getElementById('gallery-lightbox-modal'); if(m){m.style.setProperty('display','none','important'); m.classList.add('hidden');} document.body.style.overflow='';"
            style="cursor: pointer; z-index: 10002; pointer-events: auto;"
        >✕</button>
        
        <div class="lightbox-main-wrap">
            <button type="button" class="lightbox-nav-btn prev" id="lightbox-prev-btn" aria-label="Previous image">‹</button>
            <div class="lightbox-image-viewport">
                <img id="lightbox-image" src="<?= View::e($mainImage) ?>" alt="<?= View::e($mainProduct->name) ?>">
            </div>
            <button type="button" class="lightbox-nav-btn next" id="lightbox-next-btn" aria-label="Next image">›</button>
        </div>

        <div class="lightbox-footer">
            <span class="lightbox-counter" id="lightbox-counter">Image 1 of <?= max(1, count($images)) ?></span>
            <span class="lightbox-title"><?= View::e($mainProduct->name) ?></span>
        </div>
    </div>
</div>

<!-- Metadata snippet for JS client -->
<script type="application/json" id="product-meta-json">
<?= json_encode([
    'id' => (int) $mainProduct->id,
    'name' => $mainProduct->name,
    'slug' => $mainProduct->slug,
    'price' => $effectivePrice,
    'regular_price' => $price,
    'sale_price' => $salePrice,
    'thumbnail' => $mainImage,
    'brand' => $mainProduct->brand_name ?? '',
    'stock' => $stock,
    'images' => array_map(fn($img) => $img->image_path, $images),
    'shippingInsideDhaka' => $shippingInsideDhaka,
    'shippingOutsideDhaka' => $shippingOutsideDhaka,
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>
</script>

<style>
/* ==========================================================================
   Ultra-Premium Modern Bluish Product Details Styling
   Scoped & Enhanced for World-Class E-Commerce Experience
   ========================================================================== */
/* Lightbox Modal & Utility Controls */
.gallery-lightbox-modal.hidden,
.gallery-lightbox-modal[style*="display: none"],
.hidden {
    display: none !important;
}

.gallery-lightbox-modal {
    position: fixed;
    inset: 0;
    z-index: 10000;
}

.product-details-page {
    padding-top: 16px;
    padding-bottom: 72px;
    color: #0F172A;
    background: #FFFFFF;
}

/* Breadcrumbs */
.breadcrumb-nav {
    margin-bottom: 24px;
}
.breadcrumb-list {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 4px;
    list-style: none;
    padding: 6px 14px;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 9999px;
    width: fit-content;
    font-size: 12.5px;
}
.breadcrumb-item {
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
.breadcrumb-link {
    display: inline-flex;
    align-items: center;
    color: #64748B;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.15s;
}
.breadcrumb-link:hover {
    color: #2563EB;
}
.breadcrumb-separator {
    color: #CBD5E1;
    display: inline-flex;
    align-items: center;
    margin: 0 2px;
}
.breadcrumb-current {
    color: #0F172A;
    font-weight: 600;
    max-width: 320px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* 2-Column Hero Grid */
.product-hero-grid {
    display: grid;
    grid-template-columns: 1.15fr 1fr;
    gap: 48px;
    align-items: start;
    margin-bottom: 56px;
}
@media (max-width: 991px) {
    .product-hero-grid {
        grid-template-columns: 1fr;
        gap: 32px;
    }
}

/* Gallery Column */
.product-gallery-sticky {
    position: sticky;
    top: 90px;
}
.gallery-viewport {
    position: relative;
    border-radius: 16px;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
    overflow: hidden;
    aspect-ratio: 1 / 1;
    min-height: 420px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: crosshair;
}
#gallery-main-image {
    max-width: 90%;
    max-height: 90%;
    object-fit: contain;
    transition: transform 0.25s ease, opacity 0.2s ease;
    user-select: none;
}
.gallery-floating-badges {
    position: absolute;
    top: 14px;
    left: 14px;
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    z-index: 5;
    pointer-events: none;
    max-width: 80%;
}
.badge-discount {
    background: #FFF7ED !important;
    color: #EA580C !important;
    border: 1px solid #FFEDD5 !important;
    font-size: 11px;
    font-weight: 800;
    padding: 3px 9px;
    border-radius: 9999px;
}
.badge-featured {
    background: #EFF6FF !important;
    color: #2563EB !important;
    border: 1px solid #DBEAFE !important;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 9px;
    border-radius: 9999px;
}
.badge-bestseller {
    background: #DCFCE7 !important;
    color: #15803D !important;
    border: 1px solid #BBF7D0 !important;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 9px;
    border-radius: 9999px;
}
.badge-new {
    background: #F3E8FF !important;
    color: #9333EA !important;
    border: 1px solid #E9D5FF !important;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 9999px;
}

/* Gallery Wishlist Floating Button (Top Right of Main Image) */
.gallery-wishlist-btn {
    position: absolute;
    top: 14px;
    right: 14px;
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    color: #64748B;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    z-index: 10;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
}
.gallery-wishlist-btn:hover {
    transform: scale(1.08);
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.12);
    color: #EF4444;
}
.gallery-wishlist-btn.active,
.gallery-wishlist-btn.active svg {
    color: #EF4444;
    fill: #EF4444;
    border-color: #FECACA;
    background: #FEF2F2;
}

/* Gallery Layout: Vertical Thumbnails on Left, Main Viewport on Right */
.product-gallery-layout {
    display: flex;
    gap: 16px;
    align-items: flex-start;
}

.gallery-thumbnails-vertical {
    display: flex;
    flex-direction: column;
    gap: 12px;
    width: 76px;
    flex-shrink: 0;
    max-height: 520px;
    overflow-y: auto;
    overflow-x: hidden;
    padding: 2px;
    scrollbar-width: thin;
    scrollbar-color: #CBD5E1 transparent;
}
.gallery-thumbnails-vertical::-webkit-scrollbar {
    width: 4px;
}
.gallery-thumbnails-vertical::-webkit-scrollbar-thumb {
    background: #CBD5E1;
    border-radius: 4px;
}

.gallery-thumbnails-vertical .gallery-thumb,
.gallery-thumb {
    width: 72px;
    height: 72px;
    border-radius: 12px;
    background: #FFFFFF;
    border: 1.5px solid #E2E8F0;
    padding: 3px;
    cursor: pointer;
    transition: all 0.2s ease;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
}
.gallery-thumbnails-vertical .gallery-thumb img,
.gallery-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 9px;
}
.gallery-thumbnails-vertical .gallery-thumb:hover,
.gallery-thumb:hover {
    border-color: #EA580C;
    transform: translateY(-2px);
}
.gallery-thumbnails-vertical .gallery-thumb.active,
.gallery-thumb.active {
    border: 2px solid #EA580C !important;
    box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.22) !important;
}

.gallery-thumb-video {
    background: #F8FAFC !important;
}
.video-thumb-preview {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 3px;
    color: #EA580C;
    width: 100%;
    height: 100%;
}
.video-thumb-label {
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #475569;
}

.gallery-main-container {
    flex: 1;
    min-width: 0;
    position: relative;
}

@media (max-width: 991px) {
    .product-gallery-column {
        width: 100% !important;
        max-width: 100% !important;
    }
    .product-gallery-sticky {
        position: static !important;
        top: auto !important;
        width: 100% !important;
    }
    .product-gallery-layout {
        flex-direction: column-reverse;
        gap: 14px;
        width: 100% !important;
    }
    .gallery-main-container {
        width: 100% !important;
        max-width: 100% !important;
        flex: none !important;
    }
    .gallery-thumbnails-vertical {
        flex-direction: row;
        width: 100% !important;
        max-height: none;
        overflow-x: auto;
        overflow-y: hidden;
        -webkit-overflow-scrolling: touch;
        padding: 4px 2px 8px 2px;
        gap: 10px;
    }
    .gallery-viewport {
        width: 100% !important;
        max-width: 100% !important;
        min-height: auto !important;
        max-height: none !important;
        height: auto !important;
        aspect-ratio: 1 / 1 !important;
        display: flex;
        align-items: center;
        justify-content: center;
        box-sizing: border-box;
    }
    #gallery-main-image {
        max-width: 92%;
        max-height: 92%;
        width: auto;
        height: auto;
        object-fit: contain;
    }
    .gallery-zoom-lens,
    .gallery-zoom-window {
        display: none !important;
    }
}
@media (max-width: 640px) {
    .product-gallery-layout {
        gap: 10px;
        width: 100% !important;
    }
    .gallery-main-container {
        width: 100% !important;
    }
    .gallery-viewport {
        width: 100% !important;
        max-width: 100% !important;
        height: auto !important;
        max-height: none !important;
        min-height: auto !important;
        aspect-ratio: 1 / 1 !important;
        border-radius: 16px;
        box-sizing: border-box;
    }
    .gallery-thumbnails-vertical {
        gap: 8px;
        scrollbar-width: none;
        width: 100% !important;
    }
    .gallery-thumbnails-vertical::-webkit-scrollbar {
        display: none;
    }
    .gallery-thumbnails-vertical .gallery-thumb,
    .gallery-thumb {
        width: 62px;
        height: 62px;
        border-radius: 10px;
    }
    .gallery-wishlist-btn {
        width: 40px;
        height: 40px;
        top: 12px;
        right: 12px;
    }
}
@media (max-width: 480px) {
    .gallery-viewport {
        width: 100% !important;
        max-width: 100% !important;
        height: auto !important;
        max-height: none !important;
        min-height: auto !important;
        aspect-ratio: 1 / 1 !important;
        border-radius: 14px;
        box-sizing: border-box;
    }
    .gallery-thumbnails-vertical .gallery-thumb,
    .gallery-thumb {
        width: 54px;
        height: 54px;
        border-radius: 8px;
        padding: 2px;
    }
}

/* Product Info Column */
.product-meta-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 10px;
}
.product-brand-tag {
    font-size: 11.5px;
    font-weight: 700;
    color: #EA580C !important;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    background: #FFF7ED !important;
    border: 1px solid #FFEDD5 !important;
    padding: 3px 10px;
    border-radius: 6px;
    text-decoration: none;
    transition: all 0.15s ease;
}
.product-brand-tag:hover {
    background: #EA580C !important;
    border-color: #EA580C !important;
    color: #FFFFFF !important;
}
.product-sku-tag {
    font-size: 12px;
    color: #64748B;
}
.product-sku-tag code {
    font-family: monospace;
    font-weight: 600;
    color: #475569;
    background: #F1F5F9;
    padding: 1px 5px;
    border-radius: 4px;
}

.product-badges-row {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 7px;
    margin-top: 2px;
    margin-bottom: 12px;
}
.product-badges-row .badge {
    display: inline-flex;
    align-items: center;
    font-size: 11.5px;
    font-weight: 700;
    line-height: 1;
    padding: 4px 10px;
    border-radius: 9999px;
    letter-spacing: 0.02em;
    user-select: none;
}

.product-title {
    font-size: 30px;
    font-weight: 800;
    color: #0F172A;
    line-height: 1.25;
    letter-spacing: -0.025em;
    margin: 0 0 12px 0;
    word-break: break-word;
}
@media (max-width: 991px) {
    .product-title {
        font-size: 26px;
        margin-bottom: 10px;
    }
}
@media (max-width: 640px) {
    .product-title {
        font-size: 21px;
        line-height: 1.3;
        margin-bottom: 8px;
    }
}
@media (max-width: 400px) {
    .product-title {
        font-size: 19px;
    }
}

.product-rating-row {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 18px;
}
.rating-stars {
    display: inline-flex;
    gap: 2px;
}
.rating-stars .star {
    font-size: 15px;
    color: #E2E8F0;
}
.rating-stars .star.filled {
    color: #F59E0B;
}
.rating-score {
    font-size: 14px;
    font-weight: 700;
    color: #0F172A;
}
.rating-count-link {
    font-size: 12.5px;
    color: #64748B;
    text-decoration: none;
    transition: color 0.15s;
}
.rating-count-link:hover {
    color: #2563EB;
    text-decoration: underline;
}

/* Price Block (bg and border removed) */
.product-price-block {
    display: flex;
    align-items: baseline;
    gap: 12px;
    margin-bottom: 16px;
    flex-wrap: wrap;
    background: transparent !important;
    border: none !important;
    padding: 0 !important;
}
.price-main-wrap {
    font-size: 34px;
    font-weight: 900;
    color: #0F172A;
    letter-spacing: -0.03em;
    display: flex;
    align-items: baseline;
    gap: 3px;
}
.price-currency,
.price-main-wrap .price-currency,
.price-currency.main-currency {
    font-size: 24px;
    font-weight: 700;
    color: #EA580C !important;
}
.price-regular-wrap,
.price-regular-wrap .price-regular-currency,
.price-regular-wrap .price-currency {
    font-size: 16px;
    color: #94A3B8 !important;
    text-decoration: line-through !important;
    display: flex;
    align-items: baseline;
    gap: 2px;
}
.badge-discount-pill {
    background: #FFF7ED;
    color: #EA580C;
    border: 1px solid #FFEDD5;
    font-size: 12px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 9999px;
}

/* Stock & Warranty Row */
.product-stock-row {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 18px;
    flex-wrap: wrap;
}
.stock-status-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-size: 12px;
    font-weight: 600;
    padding: 4px 12px;
    border-radius: 9999px;
}
.stock-status-badge .status-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
}
.stock-status-badge.in-stock {
    background: #ECFDF5;
    color: #065F46;
    border: 1px solid #A7F3D0;
}
.stock-status-badge.in-stock .status-dot {
    background: #059669;
}
.stock-status-badge.low-stock {
    background: #FFFBEB;
    color: #92400E;
    border: 1px solid #FDE68A;
}
.stock-status-badge.low-stock .status-dot {
    background: #D97706;
}
.stock-status-badge.out-of-stock {
    background: #FEF2F2;
    color: #991B1B;
    border: 1px solid #FECACA;
}
.stock-status-badge.out-of-stock .status-dot {
    background: #DC2626;
}

.status-dot.pulse {
    animation: statusPulse 1.8s infinite;
}
@keyframes statusPulse {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(5, 150, 105, 0.4); }
    70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(5, 150, 105, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(5, 150, 105, 0); }
}

.warranty-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 600;
    color: #334155;
    background: #F1F5F9;
    border: 1px solid #E2E8F0;
    padding: 4px 12px;
    border-radius: 9999px;
}

.product-short-desc {
    font-size: 14px;
    font-weight: 500;
    color: #475569;
    line-height: 1.6;
    margin-bottom: 10px;
}

.product-big-desc {
    font-size: 13.5px;
    color: #64748B;
    line-height: 1.7;
    margin-bottom: 18px;
}

/* Color Swatches Card (border and bg removed) */
.product-colors-card {
    background: transparent !important;
    border: none !important;
    padding: 0 !important;
    margin-bottom: 20px;
}
.colors-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 10px;
}
.colors-label {
    font-size: 12.5px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #475569;
}
.colors-label strong,
#selected-color-name {
    color: #EA580C !important;
    font-weight: 700;
    margin-left: 4px;
}
.colors-hex {
    font-size: 11px;
    font-family: monospace;
    color: #94A3B8;
}
.colors-palette {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    align-items: center;
}
.product-color-btn {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: #FFFFFF;
    border: 2px solid #E2E8F0;
    padding: 2px;
    cursor: pointer;
    transition: all 0.15s;
    display: flex;
    align-items: center;
    justify-content: center;
}
.swatch-circle {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    display: block;
}
.product-color-btn:hover {
    transform: scale(1.1);
    border-color: #EA580C;
}
.product-color-btn.active {
    border-color: #EA580C !important;
    box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.25) !important;
    transform: scale(1.08);
}

/* Variant Pills */
.product-variants-section {
    margin-bottom: 20px;
}
.variant-label {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12.5px;
    font-weight: 600;
    color: #475569;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 8px;
}
.variant-label strong,
.variant-selected-name,
#variant-selected-name {
    color: #EA580C !important;
    font-weight: 700 !important;
    letter-spacing: normal;
}
.variant-pills-list {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    align-items: center;
}
.variant-pill {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 10px 18px;
    min-height: 42px;
    border-radius: 10px;
    background: #FFFFFF;
    border: 1.5px solid #E2E8F0;
    color: #1E293B;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    line-height: 1.4;
    transition: all 0.15s ease;
    box-sizing: border-box;
}
.variant-pill:hover {
    border-color: #EA580C;
    background: #FFF7ED;
}
.variant-pill.active {
    border-color: #EA580C !important;
    background: #FFF7ED !important;
    color: #EA580C !important;
    box-shadow: 0 0 0 2px rgba(234, 88, 12, 0.25) !important;
}
.variant-pill-name {
    font-size: 14px;
    font-weight: 700 !important;
    letter-spacing: normal;
    color: #0F172A;
    line-height: 1.4;
}
.variant-pill.active .variant-pill-name {
    color: #EA580C !important;
    font-weight: 700 !important;
}
.variant-pill-pricing-wrap {
    display: inline-flex;
    align-items: baseline;
    gap: 6px;
    line-height: 1.4;
}
.variant-pill-price {
    font-size: 12.5px;
    color: #64748B;
    font-weight: 700;
    line-height: 1.4;
}
.variant-pill.active .variant-pill-price {
    color: #EA580C !important;
    font-weight: 700 !important;
}
.variant-pill-regular-price {
    font-size: 11px;
    color: #94A3B8;
    text-decoration: line-through;
    font-weight: 500;
    line-height: 1.4;
}

/* Action Area - Strictly Aligned Same-Line Buttons & Stepper */
.product-actions-area {
    margin-bottom: 24px;
}
.purchase-action-row {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: nowrap;
}
@media (max-width: 640px) {
    .purchase-action-row {
        display: grid;
        grid-template-columns: auto 1fr;
        gap: 10px;
        align-items: stretch;
    }
    .quantity-stepper-wrap {
        grid-column: 1 / 2;
    }
    .quantity-stepper {
        height: 48px;
    }
    .qty-btn {
        width: 36px;
        height: 48px;
        font-size: 18px;
    }
    .qty-input {
        width: 40px;
        height: 48px;
        font-size: 15px;
    }
    .btn-add-cart {
        grid-column: 2 / 3;
        min-width: 0;
        height: 48px;
        font-size: 14px;
        border-radius: 10px;
    }
    .btn-buy-now {
        grid-column: 1 / -1;
        width: 100%;
        min-width: 0;
        height: 48px;
        font-size: 15px;
        font-weight: 800;
        border-radius: 10px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.22);
    }
}
@media (max-width: 360px) {
    .purchase-action-row {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .quantity-stepper-wrap {
        width: 100%;
    }
    .quantity-stepper {
        width: 100%;
        justify-content: space-between;
    }
    .qty-btn {
        width: 44px;
    }
    .qty-input {
        flex: 1;
    }
    .btn-add-cart,
    .btn-buy-now {
        width: 100%;
    }
}
.quantity-stepper-wrap {
    display: inline-flex;
    align-items: center;
    margin: 0;
    padding: 0;
    flex-shrink: 0;
}
.qty-label {
    display: none !important;
}
.quantity-stepper {
    display: inline-flex;
    align-items: center;
    border: 1.5px solid #E2E8F0;
    border-radius: 8px;
    background: #FFFFFF;
    height: 46px;
    box-sizing: border-box;
    overflow: hidden;
}
.qty-btn {
    width: 38px;
    height: 46px;
    background: #F8FAFC;
    border: none;
    color: #334155;
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0;
    margin: 0;
    transition: background 0.15s;
}
.qty-btn:hover {
    background: #E2E8F0;
}
.qty-input {
    width: 44px;
    height: 46px;
    border: none;
    text-align: center;
    font-size: 14px;
    font-weight: 700;
    color: #0F172A;
    background: transparent;
    outline: none;
    padding: 0;
    margin: 0;
    box-sizing: border-box;
}

.btn-add-cart {
    flex: 2;
    min-width: 150px;
    height: 46px;
    box-sizing: border-box;
    background: #EA580C;
    background: linear-gradient(135deg, #EA580C 0%, #D97706 100%);
    color: #FFFFFF;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    cursor: pointer;
    margin: 0;
    transition: background 0.15s, transform 0.1s, box-shadow 0.15s;
    box-shadow: 0 2px 8px rgba(234, 88, 12, 0.28);
}
.btn-add-cart:hover:not(:disabled) {
    background: linear-gradient(135deg, #C2410C 0%, #B45309 100%);
    transform: translateY(-1px);
    box-shadow: 0 4px 14px rgba(234, 88, 12, 0.38);
}
.btn-add-cart:disabled {
    background: #CBD5E1;
    cursor: not-allowed;
    box-shadow: none;
}

.btn-buy-now {
    flex: 1.8;
    min-width: 130px;
    height: 46px;
    box-sizing: border-box;
    background: #0F172A;
    color: #FFFFFF;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    cursor: pointer;
    margin: 0;
    transition: all 0.15s;
    box-shadow: 0 2px 6px rgba(15, 23, 42, 0.15);
}
.btn-buy-now:hover:not(:disabled) {
    background: #1E293B;
    transform: translateY(-1px);
}
.btn-buy-now:disabled {
    background: #E2E8F0;
    color: #94A3B8;
    cursor: not-allowed;
    box-shadow: none;
}

.action-btn-circle {
    width: 44px;
    height: 44px;
    border-radius: 8px;
    background: #FFFFFF;
    border: 1.5px solid #E2E8F0;
    color: #475569;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.15s;
    flex-shrink: 0;
}
.action-btn-circle:hover {
    border-color: #2563EB;
    color: #2563EB;
    background: #EFF6FF;
}

/* WhatsApp Inquiry Box */
.whatsapp-inquiry-box {
    margin-top: 12px;
}
.btn-whatsapp-inquiry {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    padding: 10px 18px;
    background: #F0FDF4;
    color: #15803D;
    border: 1px solid #BBF7D0;
    border-radius: 8px;
    font-size: 13.5px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.15s;
}
.btn-whatsapp-inquiry:hover {
    background: #DCFCE7;
    border-color: #86EFAC;
    transform: translateY(-1px);
}
.wa-badge {
    font-size: 11px;
    background: #DCFCE7;
    color: #166534;
    padding: 2px 7px;
    border-radius: 9999px;
    font-weight: 700;
}

/* Delivery & Trust Card */
.delivery-trust-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
}
.delivery-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 18px;
    background: #F8FAFC;
    border-bottom: 1px solid #E2E8F0;
    flex-wrap: wrap;
    gap: 10px;
}
.delivery-header-title {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 700;
    color: #0F172A;
}
.delivery-location-selector {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    color: #64748B;
}
.delivery-select {
    padding: 4px 8px;
    border: 1px solid #CBD5E1;
    border-radius: 6px;
    font-size: 12px;
    color: #0F172A;
    background: #FFFFFF;
    outline: none;
    cursor: pointer;
}
.delivery-card-body {
    padding: 16px 18px;
}
.delivery-tier-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding-bottom: 14px;
    margin-bottom: 14px;
    border-bottom: 1px dashed #E2E8F0;
}
.delivery-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #059669;
    flex-shrink: 0;
}
.delivery-tier-info {
    flex: 1;
    min-width: 0;
}
.delivery-tier-name {
    display: block;
    font-size: 13px;
    font-weight: 700;
    color: #0F172A;
}
.delivery-tier-time {
    display: block;
    font-size: 11.5px;
    color: #64748B;
    margin-top: 1px;
}
.delivery-tier-price {
    font-size: 15px;
    font-weight: 800;
    color: #EA580C;
}

/* 3 Pillars of Trust (Ultra-Premium UI Matching Screenshot 3) */
/* 3 Pillars of Trust (Ultra-Premium UI Matching Screenshot 2) */
.trust-features-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 12px 14px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.02);
    gap: 12px;
    margin-top: 6px;
    min-height: auto;
    overflow: visible;
}
.trust-pillar-item {
    display: flex;
    align-items: center;
    gap: 9px;
    flex: 1;
    min-width: 0;
}
.trust-pillar-icon-bubble {
    width: 38px;
    height: 38px;
    min-width: 38px;
    border-radius: 50%;
    background: #F8FAFC;
    border: 1.5px solid #E2E8F0;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: all 0.2s ease;
}
.trust-pillar-icon-bubble svg {
    stroke: #0F172A !important;
}
.trust-features-card:hover .trust-pillar-icon-bubble {
    border-color: #CBD5E1;
    background: #F1F5F9;
}
.trust-pillar-text {
    min-width: 0;
    flex: 1;
}
.trust-pillar-title {
    font-size: 13px;
    font-weight: 700;
    color: #0F172A;
    margin: 0 0 2px 0;
    line-height: 1.25;
    white-space: nowrap;
}
.trust-pillar-sub {
    font-size: 11px;
    color: #64748B;
    margin: 0;
    line-height: 1.35;
    word-break: normal;
}
.trust-pillar-divider {
    width: 1px;
    height: 34px;
    background: #E2E8F0;
    flex-shrink: 0;
}
@media (max-width: 768px) {
    .trust-features-card {
        flex-direction: column;
        align-items: stretch;
        gap: 12px;
        padding: 14px;
    }
    .trust-pillar-divider {
        width: 100%;
        height: 1px;
    }
    .trust-pillar-title {
        white-space: normal;
    }
}
@media (max-width: 480px) {
    .delivery-card-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
        padding: 10px 14px;
    }
    .delivery-location-selector {
        width: 100%;
        justify-content: space-between;
    }
    .delivery-select {
        flex: 1;
        max-width: 200px;
    }
    .delivery-card-body {
        padding: 12px 14px;
    }
    .delivery-tier-item {
        padding-bottom: 10px;
        margin-bottom: 10px;
    }
}

/* Content Tabs */
.product-tabs-section {
    margin-top: 48px;
    margin-bottom: 56px;
}
.tabs-nav-bar {
    display: flex;
    gap: 6px;
    border-bottom: 2px solid #E2E8F0;
    overflow-x: auto;
    padding-bottom: 2px;
}
.tab-nav-btn {
    padding: 13px 22px;
    background: none;
    border: none;
    border-bottom: 2px solid transparent;
    margin-bottom: -4px;
    font-size: 14.5px;
    font-weight: 600;
    color: #64748B;
    cursor: pointer;
    transition: all 0.15s;
    white-space: nowrap;
}
.tab-nav-btn:hover {
    color: #EA580C;
}
.tab-nav-btn.active {
    color: #EA580C !important;
    border-bottom: 2px solid #EA580C !important;
    font-weight: 700 !important;
}
.tab-pane {
    display: none;
    padding-top: 28px;
}
.tab-pane.active {
    display: block;
}

/* Tab 1: Specifications (Orange Theme Section Header Boxes Matching Screenshot 4) */
.specs-main-heading {
    font-size: 18px;
    font-weight: 800;
    color: #0F172A;
    margin: 0 0 20px 0;
    letter-spacing: -0.02em;
}
.spec-section-card-view {
    margin-bottom: 24px;
}
.spec-section-banner {
    background: #FFF7ED;
    border: 1px solid #FFEDD5;
    border-left: 4px solid #EA580C;
    color: #C2410C;
    font-size: 14.5px;
    font-weight: 700;
    padding: 10px 16px;
    border-radius: 6px;
    margin-bottom: 0;
    width: 100%;
    letter-spacing: -0.01em;
    display: flex;
    align-items: center;
    gap: 8px;
}
.spec-table-clean {
    width: 100%;
    border-collapse: collapse;
    background: #FFFFFF;
}
.spec-table-clean tr {
    border-bottom: 1px solid #F1F5F9;
}
.spec-table-clean tr:last-child {
    border-bottom: 1px solid #E2E8F0;
}
.spec-table-clean .spec-col-name,
.spec-name-bold {
    width: 25%;
    min-width: 140px;
    padding: 12px 16px;
    font-size: 13.5px;
    font-weight: 700 !important;
    color: #0F172A !important;
    vertical-align: top;
    text-align: left;
}
.spec-table-clean .spec-col-value {
    padding: 12px 16px;
    font-size: 13px;
    font-weight: 500;
    color: #0F172A;
    line-height: 1.6;
    vertical-align: top;
}
.spec-unit {
    color: #64748B;
    margin-left: 3px;
}

/* Tab 2: Description */
.description-tab-content {
    max-width: 880px;
}
.description-prose-text {
    font-size: 14.5px;
    line-height: 1.8;
    color: #334155;
}

/* Video Showcase Tab */
.video-showcase-wrap {
    max-width: 880px;
    margin: 0 auto;
}
.video-showcase-box {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
}
.video-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 16px;
}
.video-header-left {
    display: flex;
    align-items: center;
    gap: 10px;
}
.video-play-badge {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background: #EFF6FF;
    color: #2563EB;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
}
.video-title {
    font-size: 15px;
    font-weight: 700;
    color: #0F172A;
    margin: 0;
}
.video-sub {
    font-size: 12px;
    color: #64748B;
    margin: 2px 0 0 0;
}
.video-pill {
    font-size: 11px;
    font-weight: 700;
    color: #0284C7;
    background: #F0F9FF;
    border: 1px solid #BAE6FD;
    padding: 3px 10px;
    border-radius: 9999px;
}
.video-player-container {
    border-radius: 12px;
    overflow: hidden;
    background: #000000;
    max-height: 500px;
}
.video-player-container video {
    width: 100%;
    max-height: 500px;
    object-fit: contain;
    display: block;
}

/* Sticky Add to Cart Bar */
.sticky-buy-bar {
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    background: #FFFFFF;
    border-top: 1px solid #E2E8F0;
    box-shadow: 0 -4px 16px rgba(0, 0, 0, 0.06);
    padding: 10px 0;
    z-index: 900;
    transform: translateY(105%);
    transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}
.sticky-buy-bar.visible {
    transform: translateY(0);
}
.sticky-buy-container {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
}
.sticky-prod-info {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
}
.sticky-thumb {
    width: 44px;
    height: 44px;
    border-radius: 8px;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    padding: 3px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
}
.sticky-thumb img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}
.sticky-details {
    min-width: 0;
}
.sticky-title {
    font-size: 13.5px;
    font-weight: 700;
    color: #0F172A;
    margin: 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 420px;
}
.sticky-pricing {
    display: flex;
    align-items: baseline;
    gap: 8px;
    margin-top: 2px;
}
.sticky-price {
    font-size: 15px;
    font-weight: 800;
    color: #EA580C;
}
.sticky-regular {
    font-size: 12px;
    color: #94A3B8;
    text-decoration: line-through;
}
.sticky-actions {
    display: flex;
    align-items: center;
    gap: 8px;
}
.sticky-btn-cart {
    height: 40px;
    padding: 0 18px;
    font-size: 13px;
    font-weight: 700;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #EA580C;
    background: linear-gradient(135deg, #EA580C 0%, #D97706 100%);
    color: #FFFFFF;
    border: none;
    cursor: pointer;
    transition: all 0.15s ease;
}
.sticky-btn-cart:hover:not(:disabled) {
    background: linear-gradient(135deg, #C2410C 0%, #B45309 100%);
}
.sticky-btn-buy {
    height: 40px;
    padding: 0 18px;
    font-size: 13px;
    font-weight: 700;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    background: #0F172A;
    color: #FFFFFF;
    border: none;
    cursor: pointer;
}
/* Review Gate Badges & Eligibility Statuses */
.review-gate-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    padding: 3px 10px;
    border-radius: 9999px;
    width: fit-content;
    margin-bottom: 4px;
}
.gate-login {
    background: #EFF6FF;
    color: #2563EB;
    border: 1px solid #BFDBFE;
}
.gate-purchase {
    background: #F1F5F9;
    color: #475569;
    border: 1px solid #CBD5E1;
}
.gate-waiting {
    background: #FFFBEB;
    color: #D97706;
    border: 1px solid #FDE68A;
}
.gate-returned {
    background: #FEF2F2;
    color: #DC2626;
    border: 1px solid #FECACA;
}
.gate-reviewed {
    background: #ECFDF5;
    color: #059669;
    border: 1px solid #A7F3D0;
}
.gate-eligible {
    background: #ECFDF5;
    color: #059669;
    border: 1px solid #A7F3D0;
}
.review-action-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    width: fit-content;
    font-weight: 700;
    font-size: 13px;
    padding: 9px 18px;
    border-radius: 8px;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.15s ease;
}
.user-review-summary-snippet {
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    padding: 12px 14px;
    margin-top: 6px;
    text-align: left;
}

/* ==========================================================================
   Suggested Products & Catalog Product Card Styles (Matching Products Page)
   ========================================================================== */
.related-products-section,
.recently-viewed-section {
    margin-top: 56px;
    padding-top: 36px;
    border-top: 1px solid #E2E8F0;
}
.section-header-wrap {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    margin-bottom: 24px;
    gap: 16px;
    flex-wrap: wrap;
}
.section-header-wrap .section-title {
    font-size: 22px;
    font-weight: 800;
    color: #0F172A;
    margin: 0 0 4px 0;
    letter-spacing: -0.02em;
}
.section-header-wrap .section-subtitle {
    font-size: 13.5px;
    color: #64748B;
    margin: 0;
}
.section-more-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #EA580C;
    font-weight: 700;
    font-size: 13.5px;
    text-decoration: none;
    transition: all 0.15s ease;
}
.section-more-link:hover {
    color: #C2410C;
    transform: translateX(2px);
}

.catalog-products-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
}
@media (max-width: 1280px) {
    .catalog-products-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}
@media (max-width: 900px) {
    .catalog-products-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
    }
}
@media (max-width: 540px) {
    .catalog-products-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }
    .product-card {
        padding: 12px 10px;
        border-radius: 12px;
    }
    .card-thumb-link {
        height: 125px;
        margin-bottom: 8px;
    }
    .card-product-title {
        font-size: 13px;
        line-height: 1.3;
    }
    .card-price-current {
        font-size: 14px;
    }
    .card-price-old {
        font-size: 11px;
    }
    .btn-card-cart {
        height: 34px;
        font-size: 12px;
        border-radius: 8px;
    }
}
@media (max-width: 340px) {
    .catalog-products-grid {
        grid-template-columns: 1fr;
    }
}

/* Screenshot Product Card Styles */
.product-card {
    background: #FFFFFF;
    border: 1px solid #F1F5F9;
    border-radius: 16px;
    padding: 16px;
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: all 0.25s ease;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
}
.product-card:hover {
    transform: translateY(-3px);
    border-color: #E2E8F0;
    box-shadow: 0 10px 24px -4px rgba(15, 23, 42, 0.07);
}
.card-wishlist-btn {
    position: absolute;
    top: 14px;
    right: 14px;
    z-index: 4;
    background: transparent;
    border: none;
    padding: 4px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #94A3B8;
    transition: all 0.2s ease;
}
.card-wishlist-btn:hover {
    color: #EF4444;
    transform: scale(1.15);
}
.card-wishlist-btn.active {
    color: #EF4444;
}
.card-wishlist-btn.active svg {
    fill: #EF4444;
}
.card-thumb-link {
    width: 100%;
    height: 155px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 12px;
    text-decoration: none;
    overflow: hidden;
}
.card-thumb-img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
    transition: transform 0.3s ease;
}
.product-card:hover .card-thumb-img {
    transform: scale(1.05);
}
.card-thumb-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #F8FAFC;
    border-radius: 10px;
}
.card-content-wrap {
    display: flex;
    flex-direction: column;
    flex: 1;
}
.card-badges-row {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
    margin-bottom: 8px;
    min-height: 22px;
}
.card-badge {
    font-size: 11px;
    font-weight: 700;
    padding: 2.5px 8px;
    border-radius: 9999px;
    display: inline-flex;
    align-items: center;
    line-height: 1.2;
}
.card-badge-discount {
    background: #FFF7ED;
    color: #EA580C;
    border: 1px solid #FFEDD5;
}
.card-badge-featured {
    background: #EFF6FF;
    color: #2563EB;
    border: 1px solid #DBEAFE;
}
.card-badge-bestseller {
    background: #DCFCE7;
    color: #16A34A;
    border: 1px solid #BBF7D0;
}
.card-badge-new {
    background: #F3E8FF;
    color: #9333EA;
    border: 1px solid #E9D5FF;
    padding: 2.5px 10px;
}
.card-badge-danger {
    background: #FEF2F2;
    color: #DC2626;
    border: 1px solid #FEE2E2;
}
.card-brand-name {
    font-size: 11px;
    font-weight: 700;
    color: #94A3B8;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    margin-bottom: 4px;
}
.card-product-title {
    font-size: 14.5px;
    font-weight: 800;
    color: #0F172A;
    line-height: 1.35;
    margin: 0 0 6px 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.card-product-title a {
    color: inherit;
    text-decoration: none;
    transition: color 0.15s;
}
.card-product-title a:hover {
    color: #EA580C;
}
.card-rating-row {
    display: flex;
    align-items: center;
    gap: 4px;
    margin-bottom: 8px;
    font-size: 12px;
}
.card-stars {
    color: #F59E0B;
    font-size: 11px;
    letter-spacing: 1px;
}
.card-rating-score {
    font-weight: 700;
    color: #475569;
    font-size: 12px;
    margin-left: 2px;
}
.card-review-count {
    color: #94A3B8;
    font-size: 12px;
}
.card-price-row {
    display: flex;
    align-items: baseline;
    gap: 6px;
    margin-bottom: 14px;
}
.card-price-current {
    color: #059669;
    font-size: 16px;
    font-weight: 800;
    letter-spacing: -0.01em;
}
.card-price-old {
    color: #94A3B8;
    font-size: 12.5px;
    text-decoration: line-through;
    font-weight: 500;
}
.card-footer-action {
    margin-top: auto;
}
.btn-card-cart {
    width: 100%;
    height: 38px;
    background: #FFFFFF;
    border: 1.5px solid #FFEDD5;
    border-radius: 10px;
    color: #EA580C;
    font-size: 13px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
}
.btn-card-cart:hover {
    background: #FFF7ED;
    border-color: #EA580C;
    color: #EA580C;
    box-shadow: 0 2px 8px rgba(234, 88, 12, 0.15);
}
.btn-card-cart.disabled {
    background: #F8FAFC;
    border-color: #E2E8F0;
    color: #94A3B8;
    cursor: not-allowed;
}
/* Orange Button Styles for Questions */
.btn-ask-question-orange {
    background: linear-gradient(135deg, #EA580C 0%, #D97706 100%);
    color: #FFFFFF !important;
    border: none;
    padding: 10px 20px;
    font-size: 13.5px;
    font-weight: 700;
    border-radius: 8px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 2px 8px rgba(234, 88, 12, 0.28);
    transition: all 0.2s ease;
}
.btn-ask-question-orange:hover {
    background: linear-gradient(135deg, #C2410C 0%, #B45309 100%);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(234, 88, 12, 0.38);
}
.btn-submit-question-orange {
    background: linear-gradient(135deg, #EA580C 0%, #D97706 100%);
    color: #FFFFFF !important;
    border: none;
    padding: 10px 26px;
    font-weight: 700;
    font-size: 14px;
    border-radius: 8px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 2px 8px rgba(234, 88, 12, 0.25);
    transition: all 0.2s ease;
}
.btn-submit-question-orange:hover {
    background: linear-gradient(135deg, #C2410C 0%, #B45309 100%);
    box-shadow: 0 4px 12px rgba(234, 88, 12, 0.35);
    transform: translateY(-1px);
}

/* ==========================================================================
   Comprehensive Production-Grade Mobile & Tablet Responsive Engine
   ========================================================================== */

/* Breadcrumbs Responsive */
@media (max-width: 640px) {
    .product-details-page {
        padding-top: 10px;
        padding-bottom: 56px;
    }
    .breadcrumb-nav {
        margin-bottom: 14px;
    }
    .breadcrumb-list {
        max-width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
        flex-wrap: nowrap;
        white-space: nowrap;
        padding: 5px 12px;
        font-size: 11.5px;
    }
    .breadcrumb-list::-webkit-scrollbar {
        display: none;
    }
    .breadcrumb-current {
        max-width: 150px;
    }
}
@media (max-width: 380px) {
    .breadcrumb-current {
        max-width: 110px;
    }
}

/* Pricing & Promotion Banner Responsive */
@media (max-width: 640px) {
    .product-price-block {
        gap: 8px;
        margin-bottom: 12px;
    }
    .price-main-wrap {
        font-size: 26px;
    }
    .price-currency,
    .price-main-wrap .price-currency,
    .price-currency.main-currency {
        font-size: 20px;
    }
    .price-regular-wrap {
        font-size: 14.5px;
    }
    .badge-discount-pill {
        font-size: 11px;
        padding: 3px 8px;
    }
    .product-promotion-info-card {
        padding: 12px 14px;
        border-radius: 12px;
    }
    .flash-countdown-badge {
        width: 100%;
        justify-content: center;
        margin-top: 6px;
    }
    .product-variants-section {
        margin-bottom: 16px;
    }
    .variant-pills-list {
        gap: 8px;
    }
    .variant-pill {
        padding: 8px 12px;
        min-height: 38px;
        font-size: 13px;
    }
    .variant-pill-name {
        font-size: 13px;
    }
    .variant-pill-price {
        font-size: 12px;
    }
    .product-colors-card {
        margin-bottom: 16px;
    }
    .product-short-desc {
        font-size: 13.5px;
        line-height: 1.55;
    }
}
@media (max-width: 380px) {
    .price-main-wrap {
        font-size: 23px;
    }
    .price-currency,
    .price-main-wrap .price-currency,
    .price-currency.main-currency {
        font-size: 18px;
    }
}

/* Tabs Navigation & Panels Responsive */
@media (max-width: 768px) {
    .product-tabs-section {
        margin-top: 36px;
        margin-bottom: 40px;
    }
    .tabs-nav-bar {
        gap: 4px;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
        padding-bottom: 0;
    }
    .tabs-nav-bar::-webkit-scrollbar {
        display: none;
    }
    .tab-nav-btn {
        padding: 10px 14px;
        font-size: 13px;
        min-height: 42px;
    }
    .tab-pane {
        padding-top: 20px;
    }
}
@media (max-width: 480px) {
    .tab-nav-btn {
        padding: 8px 11px;
        font-size: 12.5px;
    }
}

/* Specifications Table Responsive */
@media (max-width: 640px) {
    .specs-main-heading {
        font-size: 16px;
        margin-bottom: 14px;
    }
    .spec-section-card-view {
        margin-bottom: 16px;
    }
    .spec-section-banner {
        font-size: 13px;
        padding: 8px 12px;
    }
    .spec-table-clean {
        table-layout: fixed;
        width: 100%;
    }
    .spec-table-clean .spec-col-name,
    .spec-name-bold {
        width: 38% !important;
        min-width: 0 !important;
        padding: 9px 8px !important;
        font-size: 12.5px !important;
    }
    .spec-table-clean .spec-col-value {
        width: 62% !important;
        padding: 9px 8px !important;
        font-size: 12.5px !important;
        word-break: break-word;
        overflow-wrap: anywhere;
    }
}
@media (max-width: 380px) {
    .spec-table-clean .spec-col-name,
    .spec-name-bold {
        width: 42% !important;
        padding: 8px 6px !important;
        font-size: 11.5px !important;
    }
    .spec-table-clean .spec-col-value {
        width: 58% !important;
        padding: 8px 6px !important;
        font-size: 11.5px !important;
    }
}

/* Reviews Tab Responsive */
@media (max-width: 640px) {
    .reviews-summary-layout {
        padding: 18px 14px;
        gap: 16px;
        border-radius: 14px;
    }
    .big-rating-score {
        font-size: 42px;
    }
    .score-stars {
        font-size: 16px;
    }
    .review-bars-card {
        width: 100%;
    }
    .star-progress-row {
        gap: 8px;
        font-size: 11.5px;
    }
    .review-write-cta {
        width: 100%;
        text-align: center;
        align-items: center;
    }
    .review-action-btn {
        width: 100%;
        justify-content: center;
    }
    .review-form-container {
        padding: 18px 14px;
        border-radius: 14px;
    }
    .form-row-grid {
        grid-template-columns: 1fr !important;
        gap: 12px !important;
    }
    .review-item {
        padding: 16px 14px;
        border-radius: 12px;
    }
    .review-item-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }
    .review-meta-right {
        flex-direction: row;
        align-items: center;
        gap: 10px;
        width: 100%;
        justify-content: space-between;
    }
}

/* Q&A Tab Responsive */
.qa-form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}
@media (max-width: 640px) {
    .qa-header {
        flex-direction: column;
        align-items: stretch;
        gap: 12px;
    }
    .btn-ask-question-orange {
        width: 100%;
        justify-content: center;
    }
    .qa-card-item {
        padding: 14px !important;
    }
    #ask-question-box {
        padding: 16px 14px !important;
    }
    .qa-form-grid {
        grid-template-columns: 1fr !important;
        gap: 12px !important;
    }
    .btn-submit-question-orange {
        width: 100%;
        justify-content: center;
    }
    /* iOS input auto-zoom prevention */
    .review-form .form-control,
    #product-question-form input,
    #product-question-form textarea {
        font-size: 16px !important;
    }
}

/* Sticky Add to Cart Bar Responsive */
@media (max-width: 768px) {
    .sticky-title {
        max-width: 180px;
        font-size: 13px;
    }
    body.has-sticky-bar-visible .floating-whatsapp-wrap {
        bottom: 74px !important;
        transition: bottom 0.25s ease;
    }
}
@media (max-width: 640px) {
    .sticky-buy-bar {
        padding: 8px 0;
        box-shadow: 0 -4px 18px rgba(0, 0, 0, 0.1);
    }
    .sticky-buy-container {
        gap: 8px;
        padding-left: 12px;
        padding-right: 12px;
    }
    .sticky-thumb {
        width: 38px;
        height: 38px;
        border-radius: 6px;
    }
    .sticky-title {
        display: none;
    }
    .sticky-pricing {
        margin-top: 0;
    }
    .sticky-price {
        font-size: 14.5px;
    }
    .sticky-regular {
        font-size: 11px;
    }
    .sticky-actions {
        gap: 6px;
        flex: 1;
        justify-content: flex-end;
    }
    .sticky-btn-cart {
        height: 38px;
        padding: 0 10px;
        font-size: 12px;
        gap: 4px;
        border-radius: 8px;
    }
    .sticky-btn-cart svg {
        width: 15px;
        height: 15px;
    }
    .sticky-btn-buy {
        height: 38px;
        padding: 0 14px;
        font-size: 12px;
        border-radius: 8px;
    }
}
@media (max-width: 400px) {
    .sticky-thumb {
        display: none;
    }
    .sticky-btn-cart span {
        display: none;
    }
    .sticky-btn-cart {
        padding: 0 12px;
    }
    .sticky-btn-buy {
        flex: 1;
        justify-content: center;
    }
}

/* Lightbox Modal Responsive */
@media (max-width: 640px) {
    .lightbox-container {
        padding: 12px;
    }
    .lightbox-close-btn {
        top: 10px;
        right: 12px;
        width: 38px;
        height: 38px;
        font-size: 18px;
    }
    .lightbox-main-wrap {
        gap: 8px;
    }
    .lightbox-nav-btn {
        width: 40px;
        height: 40px;
        font-size: 24px;
    }
    .lightbox-image-viewport {
        max-height: 65vh;
    }
    #lightbox-image {
        max-height: 65vh;
    }
}

/* Touch device optimizations */
@media (hover: none) {
    .gallery-zoom-lens,
    .gallery-zoom-window {
        display: none !important;
    }
    .gallery-viewport {
        cursor: pointer !important;
    }
}
</style>

<script>
// Toggle Ask Question Box and auto-scroll
window.toggleAskQuestionBox = function() {
    var box = document.getElementById('ask-question-box');
    if (!box) return;
    box.style.display = 'block';
    box.scrollIntoView({ behavior: 'smooth', block: 'center' });
    var nameInput = box.querySelector('input[name="name"]');
    if (nameInput) {
        setTimeout(function() { nameInput.focus(); }, 350);
    }
};

document.addEventListener('DOMContentLoaded', function() {
    // 0. Gallery Thumbnails Interactivity (Images & Video)
    var galleryThumbs = document.querySelectorAll('.gallery-thumb');
    var mainImg = document.getElementById('gallery-main-image');
    var mainVideo = document.getElementById('gallery-main-video');
    var zoomLens = document.getElementById('gallery-zoom-lens');
    var zoomWindow = document.getElementById('gallery-zoom-window');

    galleryThumbs.forEach(function(thumb) {
        thumb.addEventListener('click', function() {
            galleryThumbs.forEach(function(t) { t.classList.remove('active'); });
            thumb.classList.add('active');

            var type = thumb.getAttribute('data-type');
            if (type === 'video') {
                if (mainImg) mainImg.style.display = 'none';
                if (zoomLens) zoomLens.style.display = 'none';
                if (zoomWindow) zoomWindow.style.display = 'none';
                if (mainVideo) {
                    mainVideo.style.display = 'block';
                    mainVideo.play().catch(function() {});
                }
            } else {
                if (mainVideo) {
                    mainVideo.pause();
                    mainVideo.style.display = 'none';
                }
                if (mainImg) {
                    mainImg.style.display = 'block';
                    var newSrc = thumb.getAttribute('data-full-src');
                    if (newSrc) {
                        var vp = document.getElementById('gallery-viewport');
                        if (vp) vp.classList.remove('loaded');
                        mainImg.classList.remove('is-loaded');
                        mainImg.style.opacity = '0';
                        var tempImg = new Image();
                        tempImg.onload = function() {
                            mainImg.src = newSrc;
                            mainImg.setAttribute('data-zoom-src', newSrc);
                            mainImg.classList.add('is-loaded');
                            if (vp) vp.classList.add('loaded');
                            mainImg.style.opacity = '1';
                        };
                        tempImg.src = newSrc;
                    }
                }
            }
        });
    });

    // 1. Color Swatch Interactivity
    var colorBtns = document.querySelectorAll('.product-color-btn');
    var colorNameEl = document.getElementById('selected-color-name');
    var colorHexEl = document.getElementById('selected-color-hex');

    colorBtns.forEach(function(btn) {
        btn.addEventListener('click', function() {
            colorBtns.forEach(function(b) { b.classList.remove('active'); });
            btn.classList.add('active');

            var name = btn.getAttribute('data-color-name') || '';
            var hex = btn.getAttribute('data-color-hex') || '';

            if (colorNameEl) colorNameEl.textContent = name;
            if (colorHexEl) colorHexEl.textContent = hex;
        });
    });

    // 2. Dynamic Variant Selection & Pricing Sync
    var whatsappBtn = document.getElementById('btn-whatsapp-chat');
    var baseName = whatsappBtn ? (whatsappBtn.getAttribute('data-product-name') || '') : '';
    var phone = whatsappBtn ? (whatsappBtn.getAttribute('data-phone') || '') : '';
    var mainCartBtn = document.getElementById('btn-add-to-cart');
    var buyNowBtn = document.getElementById('btn-buy-now');

    document.querySelectorAll('.variant-pill').forEach(function(pill) {
        pill.addEventListener('click', function() {
            // 1. Toggle active state
            document.querySelectorAll('.variant-pill').forEach(function(p) {
                p.classList.remove('active');
                p.setAttribute('aria-checked', 'false');
            });
            pill.classList.add('active');
            pill.setAttribute('aria-checked', 'true');

            // 2. Update selected variant label
            var variantName = pill.getAttribute('data-name') || '';
            var variantNameEl = document.getElementById('variant-selected-name');
            if (variantNameEl) variantNameEl.textContent = variantName;

            // 3. Read prices
            var regPrice = parseFloat(pill.getAttribute('data-price')) || 0;
            var salePrice = parseFloat(pill.getAttribute('data-sale-price')) || 0;
            var effPrice = parseFloat(pill.getAttribute('data-effective-price')) || (salePrice > 0 && salePrice < regPrice ? salePrice : regPrice);

            // 4. Update Main Price Display
            var displayPriceEl = document.getElementById('display-price');
            if (displayPriceEl) displayPriceEl.textContent = Math.round(effPrice).toLocaleString();

            // 5. Update Sticky Price if present
            var stickyPriceEl = document.querySelector('.sticky-price');
            if (stickyPriceEl) stickyPriceEl.textContent = '৳' + Math.round(effPrice).toLocaleString();
            var stickyRegularEl = document.querySelector('.sticky-regular');

            // 6. Handle Regular Price & Discount Badges
            var regContainer = document.getElementById('regular-price-container');
            var regValEl = document.getElementById('display-regular-price');
            var discountBadgeContainer = document.getElementById('discount-badge-container');
            var discountPctEl = document.getElementById('display-discount-pct');
            var brandDiscountPill = document.getElementById('product-discount-pill');

            if (salePrice > 0 && salePrice < regPrice) {
                var savings = Math.round(regPrice - salePrice);
                var pct = Math.round(((regPrice - salePrice) / regPrice) * 100);

                if (regContainer) {
                    regContainer.classList.remove('hidden');
                    regContainer.style.display = 'inline-flex';
                }
                if (regValEl) regValEl.textContent = Math.round(regPrice).toLocaleString();

                if (discountBadgeContainer) {
                    discountBadgeContainer.classList.remove('hidden');
                    discountBadgeContainer.style.display = 'inline-flex';
                }
                if (discountPctEl) discountPctEl.textContent = 'Save ৳' + savings.toLocaleString() + ' (' + pct + '% OFF)';

                if (brandDiscountPill) {
                    brandDiscountPill.textContent = '-' + pct + '% OFF';
                    brandDiscountPill.style.display = 'inline-flex';
                }

                if (stickyRegularEl) {
                    stickyRegularEl.textContent = '৳' + Math.round(regPrice).toLocaleString();
                    stickyRegularEl.style.display = 'inline';
                }
            } else {
                if (regContainer) {
                    regContainer.classList.add('hidden');
                    regContainer.style.display = 'none';
                }
                if (discountBadgeContainer) {
                    discountBadgeContainer.classList.add('hidden');
                    discountBadgeContainer.style.display = 'none';
                }
                if (brandDiscountPill) {
                    brandDiscountPill.style.display = 'none';
                }
                if (stickyRegularEl) {
                    stickyRegularEl.style.display = 'none';
                }
            }

            // 7. Update Cart & Buy Now Buttons
            var variantId = pill.getAttribute('data-variant-id') || '';
            if (mainCartBtn) {
                mainCartBtn.setAttribute('data-product-price', effPrice);
                mainCartBtn.setAttribute('data-variant-id', variantId);
                mainCartBtn.setAttribute('data-variant-name', variantName);
            }
            if (buyNowBtn) {
                buyNowBtn.setAttribute('data-product-price', effPrice);
                buyNowBtn.setAttribute('data-variant-id', variantId);
                buyNowBtn.setAttribute('data-variant-name', variantName);
            }

            // 8. Update WhatsApp link
            var sku = pill.getAttribute('data-sku') || '';
            if (whatsappBtn && phone) {
                var msg = "Hello, I'm interested in " + baseName;
                if (variantName) msg += " - " + variantName;
                if (sku) msg += " (SKU: " + sku + ")";
                msg += ".";
                whatsappBtn.href = "https://wa.me/" + phone + "?text=" + encodeURIComponent(msg);
            }
        });
    });

    // Handle AJAX question submission
    window.handleQuestionSubmit = function(e, form) {
        e.preventDefault();
        var btn = document.getElementById('btn-submit-question');
        var alertBox = document.getElementById('question-alert');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<span>Submitting Question...</span>';
        }

        var formData = new FormData(form);

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (alertBox) {
                alertBox.style.display = 'block';
                if (data && data.success) {
                    alertBox.style.background = '#ECFDF5';
                    alertBox.style.color = '#065F46';
                    alertBox.style.border = '1px solid #A7F3D0';
                    alertBox.innerHTML = '<strong>Success!</strong> ' + (data.message || 'Your question has been submitted successfully.');
                    form.reset();
                } else {
                    alertBox.style.background = '#FEF2F2';
                    alertBox.style.color = '#991B1B';
                    alertBox.style.border = '1px solid #FECACA';
                    alertBox.innerHTML = '<strong>Error:</strong> ' + (data && data.message ? data.message : 'Could not submit your question. Please check the fields and try again.');
                }
            }
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = '<span>Submit Question</span>';
            }
        })
        .catch(function(err) {
            console.error(err);
            form.submit();
        });
    };

    // 3. Floating Sticky Buy Bar
    var stickyBar = document.getElementById('sticky-buy-bar');
    var heroGrid = document.querySelector('.product-hero-grid');
    var mainAddBtn = document.getElementById('btn-add-to-cart');
    var stickyAddBtn = document.getElementById('sticky-btn-add-cart');
    var stickyBuyBtn = document.getElementById('sticky-btn-buy-now');

    if (stickyBar && heroGrid) {
        window.addEventListener('scroll', function() {
            var rect = heroGrid.getBoundingClientRect();
            // Show sticky bar when the hero grid bottom is near top of viewport
            if (rect.bottom < 100) {
                stickyBar.classList.add('visible');
                document.body.classList.add('has-sticky-bar-visible');
            } else {
                stickyBar.classList.remove('visible');
                document.body.classList.remove('has-sticky-bar-visible');
            }
        }, { passive: true });

        if (stickyAddBtn && mainAddBtn) {
            stickyAddBtn.addEventListener('click', function() {
                mainAddBtn.click();
            });
        }

        if (stickyBuyBtn) {
            stickyBuyBtn.addEventListener('click', function() {
                var buyNowBtn = document.getElementById('btn-buy-now');
                if (buyNowBtn) buyNowBtn.click();
            });
        }
    }

    // 4. Google Analytics GA4: view_item Event
    if (window.TechAnalytics) {
        window.TechAnalytics.viewItem({
            id: <?= json_encode((string) $mainProduct->id) ?>,
            name: <?= json_encode($mainProduct->name) ?>,
            price: <?= (float) $effectivePrice ?>,
            brand: <?= json_encode($mainProduct->brand_name ?? 'ubuyee') ?>,
            category: <?= json_encode($mainProduct->category_name ?? 'Hardware') ?>,
            variant: <?= json_encode(!empty($variants[0]->name) ? $variants[0]->name : '') ?>,
            quantity: 1
        });
    }

    // 5. Flash Sale Urgency Live Countdown Timer
    var fsTimerBadge = document.querySelector('.flash-countdown-badge');
    var fsTimerDisplay = document.getElementById('product-flash-timer-display');
    if (fsTimerBadge && fsTimerDisplay) {
        var fsEndTimeStr = fsTimerBadge.getAttribute('data-end-time');
        var fsEndTime = new Date(fsEndTimeStr).getTime();

        function updateFlashTimer() {
            var now = new Date().getTime();
            var diff = fsEndTime - now;
            if (diff <= 0) {
                fsTimerDisplay.textContent = 'Ended';
                fsTimerDisplay.style.color = '#64748B';
                return;
            }
            var days = Math.floor(diff / (1000 * 60 * 60 * 24));
            var hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            var mins = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            var secs = Math.floor((diff % (1000 * 60)) / 1000);

            var str = '';
            if (days > 0) str += days + 'd ';
            str += (hours < 10 ? '0' : '') + hours + 'h ' + (mins < 10 ? '0' : '') + mins + 'm ' + (secs < 10 ? '0' : '') + secs + 's';
            fsTimerDisplay.textContent = str;
        }

        updateFlashTimer();
        setInterval(updateFlashTimer, 1000);
    }

});

// Ultra-Smooth Product Details Skeleton Dismiss Handler
(function() {
    function hideProductSkeleton() {
        var sk = document.getElementById('product-skeleton-loader');
        if (sk && !sk.classList.contains('is-hidden')) {
            sk.classList.add('is-hidden');
            setTimeout(function() {
                sk.style.display = 'none';
            }, 350);
        }
    }
    if (document.readyState === 'complete') {
        setTimeout(hideProductSkeleton, 200);
    } else {
        window.addEventListener('load', function() {
            setTimeout(hideProductSkeleton, 200);
        });
        setTimeout(hideProductSkeleton, 600);
    }
})();
</script>

