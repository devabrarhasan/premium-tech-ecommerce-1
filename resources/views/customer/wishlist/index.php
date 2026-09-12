<?php
    /**
     * Customer Wishlist Page View (Step 19)
     * PRD Section 53: Wishlist (Heading, Image, Name, Price, Stock, Add to Cart, Remove, Empty State)
     * 
     * @var array<\App\Models\WishlistItem> $items
     * @var int $count
     * @var array<\App\Models\Product> $recommended
     * @var array $breadcrumbs
     * @var string $pageTitle
     */
    use App\Core\View;
?>

<div class="wishlist-page-container">
    <div class="container">
        
        <!-- Breadcrumb Navigation -->
        <nav class="breadcrumb-nav" aria-label="Breadcrumb">
            <ol class="breadcrumb-list">
                <?php foreach ($breadcrumbs as $index => $crumb): ?>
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

        <!-- Wishlist Header -->
        <div class="wishlist-header-row">
            <div class="wishlist-title-wrap">
                <h1 class="wishlist-page-title">Your Wishlist</h1>
                <span class="wishlist-count-badge" id="wishlist-page-count-badge">
                    <span id="wishlist-page-count-num"><?= (int) $count ?></span> <?= $count === 1 ? 'Item' : 'Items' ?>
                </span>
            </div>

            <div class="wishlist-header-actions" id="wishlist-header-actions" style="<?= $count === 0 ? 'display: none;' : '' ?>">
                <button 
                    type="button" 
                    class="btn btn-ghost btn-sm" 
                    id="btn-clear-wishlist"
                    onclick="window.Wishlist ? window.Wishlist.clear() : null"
                    style="color: var(--status-danger); gap: 6px;"
                >
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="3 6 5 6 21 6"/>
                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                    </svg>
                    <span>Clear Wishlist</span>
                </button>

                <a href="/shop" class="btn btn-secondary btn-sm" style="gap: 6px;">
                    <span>Continue Shopping</span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="9 18 15 12 9 6"/>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Wishlist Items Table Container -->
        <div class="wishlist-content-area" id="wishlist-content-area">
            
            <div class="wishlist-items-card" id="wishlist-table-wrapper" style="<?= $count === 0 ? 'display: none;' : '' ?>">
                <div class="table-responsive">
                    <table class="wishlist-table" id="wishlist-table">
                        <thead>
                            <tr>
                                <th style="width: 45%;">Product</th>
                                <th style="width: 18%;">Price</th>
                                <th style="width: 15%;">Stock Status</th>
                                <th style="width: 22%; text-align: right;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="wishlist-items-tbody">
                            <?php foreach ($items as $item): ?>
                                <?php
                                    $price = (float) ($item->product_price ?? 0);
                                    $salePrice = !empty($item->product_sale_price) ? (float) $item->product_sale_price : null;
                                    $hasDiscount = $salePrice !== null && $salePrice > 0 && $salePrice < $price;
                                    $effectivePrice = $hasDiscount ? $salePrice : $price;
                                    $discountPct = $hasDiscount ? (int) round((($price - $salePrice) / $price) * 100) : 0;
                                    $stock = (int) ($item->product_stock ?? 0);
                                    $isOutOfStock = $stock <= 0;
                                ?>
                                <tr class="wishlist-row" id="wishlist-item-row-<?= (int) $item->product_id ?>">
                                    
                                    <!-- Product Info Column -->
                                    <td class="wishlist-product-col">
                                        <div class="wishlist-product-cell">
                                            <a href="/products/<?= View::e($item->product_slug) ?>" class="wishlist-thumb-link">
                                                <?php if (!empty($item->product_thumbnail)): ?>
                                                    <img 
                                                        src="<?= View::e($item->product_thumbnail) ?>" 
                                                        alt="<?= View::e($item->product_name) ?>" 
                                                        class="wishlist-thumb-img" 
                                                        loading="lazy"
                                                    >
                                                <?php else: ?>
                                                    <div class="wishlist-thumb-fallback">💻</div>
                                                <?php endif; ?>
                                            </a>

                                            <div class="wishlist-product-details">
                                                <?php if (!empty($item->brand_name)): ?>
                                                    <span class="wishlist-brand-tag"><?= View::e($item->brand_name) ?></span>
                                                <?php endif; ?>

                                                <h3 class="wishlist-item-title">
                                                    <a href="/products/<?= View::e($item->product_slug) ?>">
                                                        <?= View::e($item->product_name) ?>
                                                    </a>
                                                </h3>

                                                <div class="wishlist-item-sku">
                                                    SKU: <span><?= View::e($item->product_sku) ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Price Column -->
                                    <td class="wishlist-price-col">
                                        <div class="wishlist-price-wrap">
                                            <div class="wishlist-current-price">
                                                ৳<?= number_format($effectivePrice, 0) ?>
                                            </div>
                                            <?php if ($hasDiscount): ?>
                                                <div class="wishlist-regular-price">
                                                    <span class="strikethrough">৳<?= number_format($price, 0) ?></span>
                                                    <span class="badge badge-danger badge-xs">-<?= $discountPct ?>%</span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </td>

                                    <!-- Stock Status Column -->
                                    <td class="wishlist-stock-col">
                                        <?php if ($isOutOfStock): ?>
                                            <span class="stock-badge out-of-stock">
                                                <span class="stock-dot dot-red"></span>
                                                <span>Out of Stock</span>
                                            </span>
                                        <?php else: ?>
                                            <span class="stock-badge in-stock">
                                                <span class="stock-dot dot-green"></span>
                                                <span>In Stock</span>
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <!-- Action Column -->
                                    <td class="wishlist-actions-col">
                                        <div class="wishlist-actions-group">
                                            <button 
                                                type="button" 
                                                class="btn btn-primary btn-sm btn-wishlist-cart"
                                                data-product-id="<?= (int) $item->product_id ?>"
                                                data-product-name="<?= View::e($item->product_name) ?>"
                                                data-product-price="<?= $effectivePrice ?>"
                                                data-product-thumbnail="<?= View::e($item->product_thumbnail ?? '') ?>"
                                                onclick="window.Wishlist ? window.Wishlist.addToCart(<?= (int) $item->product_id ?>, this) : null"
                                                <?= $isOutOfStock ? 'disabled' : '' ?>
                                            >
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <circle cx="9" cy="21" r="1"/>
                                                    <circle cx="20" cy="21" r="1"/>
                                                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                                                </svg>
                                                <span><?= $isOutOfStock ? 'Sold Out' : 'Add to Cart' ?></span>
                                            </button>

                                            <button 
                                                type="button" 
                                                class="btn-icon btn-ghost btn-remove-wishlist"
                                                title="Remove from Wishlist"
                                                aria-label="Remove <?= View::e($item->product_name) ?> from Wishlist"
                                                onclick="window.Wishlist ? window.Wishlist.remove(<?= (int) $item->product_id ?>) : null"
                                            >
                                                ✕
                                            </button>
                                        </div>
                                    </td>

                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Empty State (PRD Section 53: "Save products you love and come back later.") -->
            <div class="wishlist-empty-state" id="wishlist-empty-state" style="<?= $count > 0 ? 'display: none;' : '' ?>">
                <div class="wishlist-empty-icon-wrap">
                    <div class="wishlist-empty-icon-glow"></div>
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="var(--text-muted)" stroke-width="1.75">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                    </svg>
                </div>

                <h2 class="wishlist-empty-title">Your Wishlist is empty</h2>
                <p class="wishlist-empty-subtitle">Save products you love and come back later.</p>

                <div class="wishlist-empty-actions">
                    <a href="/shop" class="btn btn-primary btn-lg" style="gap: 8px;">
                        <span>Explore Flagship Hardware</span>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="5" y1="12" x2="19" y2="12"/>
                            <polyline points="12 5 19 12 12 19"/>
                        </svg>
                    </a>
                </div>
            </div>

        </div>

        <!-- Recommended Hardware Catalog Carousel / Grid -->
        <?php if (!empty($recommended)): ?>
            <div class="wishlist-recommended-section">
                <div class="section-header" style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: flex-end;">
                    <div>
                        <span class="section-tag">Curated Flagships</span>
                        <h2 class="section-title" style="font-size: 22px; margin-top: 4px;">Recommended For You</h2>
                    </div>
                    <a href="/shop" class="btn btn-ghost btn-sm" style="color: var(--accent-primary);">
                        <span>View Catalog</span>
                        <span style="font-size: 14px;">→</span>
                    </a>
                </div>

                <div class="grid grid-cols-4 gap-6 recommended-grid">
                    <?php foreach ($recommended as $product): ?>
                        <?php require ROOT_PATH . '/resources/views/components/product-card.php'; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

    </div>
</div>
