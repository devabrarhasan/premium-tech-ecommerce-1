<?php
    /** @var \App\Models\Product|array|null $product */
    $p = isset($product) ? (is_array($product) ? (object) $product : $product) : new \stdClass();
    $price = (float) ($p->price ?? 0);
    $salePrice = !empty($p->sale_price) ? (float) $p->sale_price : null;
    $promoPrice = !empty($p->promo_price) ? (float) $p->promo_price : null;
    $isFlashSale = !empty($p->is_flash_sale);

    // If mobile product, take first variant price as main price per requirement
    $firstVariantId = null;
    if (!empty($p->is_mobile)) {
        if (!empty($p->variants) && is_array($p->variants)) {
            $firstVar = is_object($p->variants[0]) ? $p->variants[0] : (object) $p->variants[0];
            $price = (float) ($firstVar->price ?? $price);
            $salePrice = !empty($firstVar->sale_price) ? (float) $firstVar->sale_price : null;
            $firstVariantId = (int) ($firstVar->id ?? 0);
        } else {
            static $mobileFirstVarCache = [];
            if (!array_key_exists((int) $p->id, $mobileFirstVarCache)) {
                $vDb = \App\Core\Database::getInstance()->getConnection();
                $vStmt = $vDb->prepare("SELECT id, price, sale_price FROM product_variants WHERE product_id = :pid ORDER BY id ASC LIMIT 1");
                $vStmt->execute(['pid' => (int) $p->id]);
                $mobileFirstVarCache[(int) $p->id] = $vStmt->fetch(PDO::FETCH_ASSOC);
            }
            if (!empty($mobileFirstVarCache[(int) $p->id])) {
                $firstVarRow = $mobileFirstVarCache[(int) $p->id];
                $price = (float) $firstVarRow['price'];
                $salePrice = !empty($firstVarRow['sale_price']) ? (float) $firstVarRow['sale_price'] : null;
                $firstVariantId = (int) $firstVarRow['id'];
            }
        }
    }

    if ($promoPrice !== null && $promoPrice < $price) {
        $salePrice = ($salePrice !== null) ? min($salePrice, $promoPrice) : $promoPrice;
    }

    $hasDiscount = $salePrice !== null && $salePrice > 0 && $salePrice < $price;
    $discountPct = $hasDiscount ? (int) round((($price - $salePrice) / $price) * 100) : 0;
    $effectivePrice = $hasDiscount ? $salePrice : $price;
    $isOut = isset($p->stock) && (int) $p->stock <= 0;
    $isLow = !$isOut && isset($p->stock) && (int) $p->stock <= (int) ($p->low_stock_threshold ?? 5);
    $productId = (int) ($p->id ?? 0);
    $productSlug = \App\Core\View::e($p->slug ?? $p->id);

    // Best Seller badge: when is_bestseller = 1
    $isBestseller = !empty($p->is_bestseller);

    // New badge (Purple): automatically for next 48 hours after publishing (status = published)
    $isNew = false;
    if (!empty($p->status) && $p->status === 'published' && !empty($p->created_at)) {
        $createdAtTime = strtotime((string) $p->created_at);
        if ($createdAtTime !== false && (time() - $createdAtTime) <= 172800) {
            $isNew = true;
        }
    }

    $brandName = trim((string) ($p->brand_name ?? ($p->brand ?? '')));
    if ($brandName === '') {
        $brandName = trim((string) ($p->category_name ?? 'TECH'));
    }
?>

<div class="product-card" data-product-id="<?= $productId ?>">
    <!-- Top-Right Wishlist Floating Button -->
    <button 
        type="button" 
        class="card-wishlist-btn <?= !empty($isInWishlist) ? 'active' : '' ?>" 
        aria-label="Save to Wishlist"
        data-product-id="<?= $productId ?>"
        onclick="window.Wishlist ? window.Wishlist.toggle(<?= $productId ?>, this) : null"
        title="Add to wishlist"
    >
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
        </svg>
    </button>

    <!-- Thumbnail Area -->
    <a href="<?= url('/products/' . $productSlug) ?>" class="card-thumb-link img-skeleton-wrap" tabindex="-1">
        <?php if (!empty($p->thumbnail)): ?>
            <img src="<?= \App\Core\View::e(asset($p->thumbnail)) ?>" alt="<?= \App\Core\View::e($p->name) ?>" class="card-thumb-img" loading="lazy" decoding="async" onload="this.classList.add('is-loaded'); if(this.parentElement) this.parentElement.classList.add('loaded');">
        <?php else: ?>
            <div class="card-thumb-placeholder">
                <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="#CBD5E1" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8m-4-4v4"/>
                </svg>
            </div>
        <?php endif; ?>
    </a>

    <!-- Card Body Content -->
    <div class="card-content-wrap">
        <!-- Badges Row (Below Image) -->
        <div class="card-badges-row">
            <?php if (!empty($isFlashSale)): ?>
                <span class="card-badge card-badge-danger">⚡ FLASH SALE</span>
            <?php elseif ($hasDiscount): ?>
                <span class="card-badge card-badge-discount">-<?= $discountPct ?>% OFF</span>
            <?php endif; ?>

            <?php if (!empty($p->is_featured)): ?>
                <span class="card-badge card-badge-featured">Featured</span>
            <?php endif; ?>

            <?php if ($isBestseller): ?>
                <span class="card-badge card-badge-bestseller">Best Seller</span>
            <?php endif; ?>

            <?php if ($isNew): ?>
                <span class="card-badge card-badge-new">New</span>
            <?php endif; ?>
        </div>

        <!-- Brand Name -->
        <div class="card-brand-name">
            <?= \App\Core\View::e($brandName) ?>
        </div>

        <!-- Product Title -->
        <h3 class="card-product-title">
            <a href="<?= url('/products/' . $productSlug) ?>" title="<?= \App\Core\View::e($p->name) ?>">
                <?= \App\Core\View::e($p->name) ?>
            </a>
        </h3>

        <!-- Rating Stars & Reviews -->
        <div class="card-rating-row">
            <span class="card-stars">★★★★★</span>
            <span class="card-rating-score"><?= number_format((float) ($p->rating ?? 4.8), 1) ?></span>
            <span class="card-review-count">(<?= (int) ($p->reviews_count ?? 124) ?>)</span>
        </div>

        <!-- Pricing Row -->
        <div class="card-price-row">
            <span class="card-price-current">৳<?= number_format($effectivePrice) ?></span>
            <?php if ($hasDiscount): ?>
                <span class="card-price-old">৳<?= number_format($price) ?></span>
            <?php endif; ?>
        </div>
    </div>

    <!-- Add to Cart Button (Full Width White with Orange Outline) -->
    <div class="card-footer-action">
        <?php if ($isOut): ?>
            <button type="button" class="btn-card-cart disabled" disabled>Sold Out</button>
        <?php else: ?>
            <button 
                type="button" 
                class="btn-card-cart btn-card-add-cart"
                data-product-id="<?= $productId ?>"
                data-product-name="<?= \App\Core\View::e($p->name) ?>"
                data-product-price="<?= $effectivePrice ?>"
                data-variant-id="<?= $firstVariantId ?: '' ?>"
                onclick="window.Cart ? window.Cart.add(<?= $productId ?>, 1, this<?= $firstVariantId ? ', ' . $firstVariantId : '' ?>) : null"
                aria-label="Add <?= \App\Core\View::e($p->name) ?> to cart"
            >
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                <span>Add to Cart</span>
            </button>
        <?php endif; ?>
    </div>
</div>
