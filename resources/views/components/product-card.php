<?php
    /** @var \App\Models\Product|array|null $product */
    $p = isset($product) ? (is_array($product) ? (object) $product : $product) : new \stdClass();
    $price = (float) ($p->price ?? 0);
    $salePrice = !empty($p->sale_price) ? (float) $p->sale_price : null;
    $hasDiscount = $salePrice !== null && $salePrice > 0 && $salePrice < $price;
    $discountPct = $hasDiscount ? (int) round((($price - $salePrice) / $price) * 100) : 0;
    $isOut = isset($p->stock) && (int) $p->stock <= 0;
    $isLow = !$isOut && isset($p->stock) && (int) $p->stock <= (int) ($p->low_stock_threshold ?? 5);
    $productId = (int) ($p->id ?? 0);
    $productSlug = \App\Core\View::e($p->slug ?? $p->id);
?>

<div class="product-card" data-product-id="<?= $productId ?>">
    <!-- Thumbnail & Floating Elements -->
    <div class="product-thumb-wrap">
        <a href="<?= url('/products/' . $productSlug) ?>" style="width: 100%; height: 100%; display: flex;" tabindex="-1" aria-hidden="true">
            <?php if (!empty($p->thumbnail)): ?>
                <img src="<?= \App\Core\View::e(asset($p->thumbnail)) ?>" alt="<?= \App\Core\View::e($p->name) ?>" loading="lazy" decoding="async">
            <?php else: ?>
                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: #181C24; color: var(--text-muted);">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" opacity="0.4" aria-hidden="true">
                        <rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8m-4-4v4"/>
                    </svg>
                </div>
            <?php endif; ?>
        </a>

        <!-- Floating Badges -->
        <div class="product-floating-badges">
            <?php if ($hasDiscount): ?>
                <span class="badge badge-danger">-<?= $discountPct ?>% OFF</span>
            <?php endif; ?>
            <?php if (!empty($p->is_featured)): ?>
                <span class="badge badge-warning">Featured</span>
            <?php endif; ?>
            <?php if (!empty($p->is_bestseller)): ?>
                <span class="badge badge-primary">Bestseller</span>
            <?php endif; ?>
        </div>

        <!-- Floating Quick Action Buttons -->
        <div class="product-floating-actions">
            <button 
                type="button" 
                class="action-btn-circle wishlist-btn" 
                aria-label="Save <?= \App\Core\View::e($p->name ?? 'product') ?> to Wishlist"
                data-product-id="<?= $productId ?>"
                onclick="window.Wishlist ? window.Wishlist.toggle(<?= $productId ?>, this) : null"
            >
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                </svg>
            </button>
            <button 
                type="button" 
                class="action-btn-circle compare-btn" 
                aria-label="Compare <?= \App\Core\View::e($p->name ?? 'product') ?>"
                data-product-id="<?= $productId ?>"
                onclick="window.Compare ? window.Compare.toggle(<?= $productId ?>, this) : null"
            >
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 4H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2z"/><path d="M12 8v8m-4-4h8"/>
                </svg>
            </button>
            <button 
                type="button" 
                class="action-btn-circle" 
                aria-label="Quick View <?= \App\Core\View::e($p->name ?? 'product') ?>"
                onclick="window.Modal ? window.Modal.open('modal-quickview-<?= $productId ?>') : null"
            >
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Body Information -->
    <div class="product-body">
        <div class="product-category-brand">
            <?= \App\Core\View::e($p->brand_name ?? ($p->category_name ?? 'Flagship Device')) ?>
        </div>

        <h3 class="product-title">
            <a href="<?= url('/products/' . $productSlug) ?>">
                <?= \App\Core\View::e($p->name) ?>
            </a>
        </h3>

        <!-- Rating Stars -->
        <div class="product-rating">
            <span class="stars" aria-hidden="true">★★★★★</span>
            <span><?= number_format((float) ($p->rating ?? 4.9), 1) ?></span>
            <span style="color: var(--text-muted);">(<?= (int) ($p->reviews_count ?? 18) ?>)</span>
        </div>

        <!-- Footer: Pricing & Add to Cart -->
        <div class="product-footer">
            <div class="price-box">
                <?php if ($hasDiscount): ?>
                    <span class="price-current price-sale">$<?= number_format($salePrice, 2) ?></span>
                    <span class="price-original">$<?= number_format($price, 2) ?></span>
                <?php else: ?>
                    <span class="price-current">$<?= number_format($price, 2) ?></span>
                <?php endif; ?>
            </div>

            <div>
                <?php if ($isOut): ?>
                    <span class="badge badge-danger" style="padding: 6px 10px;">Sold Out</span>
                <?php else: ?>
                    <button 
                        type="button" 
                        class="btn btn-primary btn-sm btn-card-add-cart"
                        data-product-id="<?= $productId ?>"
                        data-product-name="<?= \App\Core\View::e($p->name) ?>"
                        onclick="window.Cart ? window.Cart.add(<?= $productId ?>, 1, this) : null"
                        aria-label="Add <?= \App\Core\View::e($p->name) ?> to cart"
                        style="gap: 5px;"
                    >
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                        Cart
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
