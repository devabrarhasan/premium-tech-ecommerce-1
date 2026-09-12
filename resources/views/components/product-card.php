<?php
    /** @var \App\Models\Product|array|null $product */
    $p = isset($product) ? (is_array($product) ? (object) $product : $product) : new \stdClass();
    $price = (float) ($p->price ?? 0);
    $salePrice = !empty($p->sale_price) ? (float) $p->sale_price : null;
    $hasDiscount = $salePrice !== null && $salePrice > 0 && $salePrice < $price;
    $discountPct = $hasDiscount ? (int) round((($price - $salePrice) / $price) * 100) : 0;
    $isOut = isset($p->stock) && (int) $p->stock <= 0;
    $isLow = !$isOut && isset($p->stock) && (int) $p->stock <= (int) ($p->low_stock_threshold ?? 5);
?>

<div class="product-card">
    <!-- Thumbnail & Floating Elements -->
    <div class="product-thumb-wrap">
        <a href="/products/<?= \App\Core\View::e($p->slug ?? $p->id) ?>" style="width: 100%; height: 100%; display: flex;">
            <?php if (!empty($p->thumbnail)): ?>
                <img src="<?= \App\Core\View::e($p->thumbnail) ?>" alt="<?= \App\Core\View::e($p->name) ?>" loading="lazy">
            <?php else: ?>
                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: #181C24; color: var(--text-muted); font-size: 32px;">
                    💻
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
                title="Save to Wishlist"
                data-product-id="<?= (int) ($p->id ?? 0) ?>"
                onclick="window.Wishlist ? window.Wishlist.toggle(<?= (int) ($p->id ?? 0) ?>, this) : null"
            >
                🤍
            </button>
            <button 
                type="button" 
                class="action-btn-circle compare-btn" 
                title="Compare Hardware"
                data-product-id="<?= (int) ($p->id ?? 0) ?>"
                onclick="window.Compare ? window.Compare.toggle(<?= (int) ($p->id ?? 0) ?>, this) : null"
            >
                ⚖️
            </button>
            <button 
                type="button" 
                class="action-btn-circle" 
                title="Quick View"
                onclick="window.Modal.open('modal-quickview-<?= $p->id ?>')"
            >
                👁️
            </button>
        </div>
    </div>

    <!-- Body Information -->
    <div class="product-body">
        <div class="product-category-brand">
            <?= \App\Core\View::e($p->brand_name ?? ($p->category_name ?? 'Flagship Device')) ?>
        </div>

        <h3 class="product-title">
            <a href="/products/<?= \App\Core\View::e($p->slug ?? $p->id) ?>">
                <?= \App\Core\View::e($p->name) ?>
            </a>
        </h3>

        <!-- Rating Stars -->
        <div class="product-rating">
            <span class="stars">★★★★★</span>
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
                        data-product-id="<?= (int) ($p->id ?? 0) ?>"
                        data-product-name="<?= \App\Core\View::e($p->name) ?>"
                        onclick="window.Cart ? window.Cart.add(<?= (int) ($p->id ?? 0) ?>, 1, this) : null"
                        style="gap: 4px;"
                    >
                        <span>+</span> Cart
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
