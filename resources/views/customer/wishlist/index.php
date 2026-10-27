<?php
    /**
     * Customer Wishlist Page View (Step 19)
     * Ultra-Premium, Minimalist, Professional Real-World E-Commerce UI/UX
     * Theme: Orange (#EA580C)
     * 
     * @var array<\App\Models\WishlistItem> $items
     * @var int $count
     * @var array<\App\Models\Product> $suggestedProducts
     * @var array $breadcrumbs
     * @var string $pageTitle
     */
    use App\Core\View;

    $count = (int) ($count ?? count($items ?? []));
    $inStockCount = 0;
    foreach ($items as $it) {
        if ((int) ($it->product_stock ?? 0) > 0) {
            $inStockCount++;
        }
    }
?>

<div class="wishlist-page-container">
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

        <!-- Wishlist Header (2-line layout: Title + Badge on row 1, Subtitle on row 2) -->
        <div class="wishlist-header-row">
            <div class="wishlist-title-wrap">
                <div class="wishlist-title-badge-row">
                    <h1 class="wishlist-page-title">Your Wishlist</h1>
                    <span class="wishlist-count-badge" id="wishlist-page-count-badge">
                        <span id="wishlist-page-count-num"><?= $count ?></span> <?= $count === 1 ? 'Item' : 'Items' ?>
                    </span>
                </div>
                <p class="wishlist-header-subtitle">
                    Save products you love, track availability, and move them seamlessly to your cart whenever you're ready to upgrade.
                </p>
            </div>

            <div class="wishlist-header-actions" id="wishlist-header-actions" style="<?= $count === 0 ? 'display: none;' : '' ?>">
                <?php if ($inStockCount > 0): ?>
                    <button 
                        type="button" 
                        class="btn btn-primary btn-sm btn-add-all-cart" 
                        id="btn-add-all-wishlist-cart"
                        onclick="window.Wishlist && typeof window.Wishlist.addAllToCart === 'function' ? window.Wishlist.addAllToCart(this) : null"
                    >
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="9" cy="21" r="1"/>
                            <circle cx="20" cy="21" r="1"/>
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                        </svg>
                        <span>Move In-Stock to Cart</span>
                    </button>
                <?php endif; ?>

                <button 
                    type="button" 
                    class="btn btn-ghost btn-sm btn-clear-wishlist-top" 
                    id="btn-clear-wishlist"
                    onclick="window.Wishlist ? window.Wishlist.clear() : null"
                >
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="3 6 5 6 21 6"/>
                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                    </svg>
                    <span>Clear Wishlist</span>
                </button>

                <a href="/shop" class="btn btn-secondary btn-sm btn-continue-browse">
                    <span>Continue Shopping</span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="9 18 15 12 9 6"/>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Wishlist Content Area -->
        <div class="wishlist-content-area" id="wishlist-content-area">
            
            <!-- Items Table Card (Desktop + Tablet) -->
            <div class="wishlist-items-card" id="wishlist-table-wrapper" style="<?= $count === 0 ? 'display: none;' : '' ?>">
                <div class="table-responsive">
                    <table class="wishlist-table" id="wishlist-table">
                        <thead>
                            <tr>
                                <th style="width: 44%;">Product</th>
                                <th style="width: 18%;">Price</th>
                                <th style="width: 16%;">Stock Status</th>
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
                                    $productId = (int) $item->product_id;
                                    $productSlug = $item->product_slug ?? (string) $productId;
                                    $productName = $item->product_name ?? 'Product';
                                    $brandName = $item->brand_name ?? '';
                                    $productSku = $item->product_sku ?? '';
                                    $thumbnail = $item->product_thumbnail ?? '';
                                ?>
                                <tr class="wishlist-row" id="wishlist-item-row-<?= $productId ?>">
                                    
                                    <!-- Product Info Column -->
                                    <td class="wishlist-product-col">
                                        <div class="wishlist-product-cell">
                                            <a href="/products/<?= View::e($productSlug) ?>" class="wishlist-thumb-link" aria-label="View <?= View::e($productName) ?>">
                                                <?php if (!empty($thumbnail)): ?>
                                                    <img 
                                                        src="<?= View::e($thumbnail) ?>" 
                                                        alt="<?= View::e($productName) ?>" 
                                                        class="wishlist-thumb-img" 
                                                        loading="lazy"
                                                    >
                                                <?php else: ?>
                                                    <div class="wishlist-thumb-fallback">
                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                            <rect width="20" height="14" x="2" y="3" rx="2"/>
                                                            <line x1="8" x2="16" y1="21" y2="21"/>
                                                            <line x1="12" x2="12" y1="17" y2="21"/>
                                                        </svg>
                                                    </div>
                                                <?php endif; ?>
                                            </a>

                                            <div class="wishlist-product-details">
                                                <?php if (!empty($brandName)): ?>
                                                    <span class="wishlist-brand-tag"><?= View::e($brandName) ?></span>
                                                <?php endif; ?>

                                                <h3 class="wishlist-item-title">
                                                    <a href="/products/<?= View::e($productSlug) ?>">
                                                        <?= View::e($productName) ?>
                                                    </a>
                                                </h3>

                                                <?php if (!empty($productSku)): ?>
                                                    <div class="wishlist-item-sku">
                                                        SKU: <span class="font-mono"><?= View::e($productSku) ?></span>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Price Column -->
                                    <td class="wishlist-price-col">
                                        <div class="wishlist-price-wrap">
                                            <div class="wishlist-current-price font-mono">
                                                ৳<?= number_format($effectivePrice, 0) ?>
                                            </div>
                                            <?php if ($hasDiscount): ?>
                                                <div class="wishlist-regular-price">
                                                    <span class="strikethrough font-mono">৳<?= number_format($price, 0) ?></span>
                                                    <span class="wishlist-discount-badge">-<?= $discountPct ?>%</span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </td>

                                    <!-- Stock Status Column -->
                                    <td class="wishlist-stock-col">
                                        <?php if ($isOutOfStock): ?>
                                            <span class="stock-badge-pill stock-badge-out">
                                                <span class="stock-dot dot-red"></span>
                                                <span>Out of Stock</span>
                                            </span>
                                        <?php else: ?>
                                            <span class="stock-badge-pill stock-badge-in">
                                                <span class="stock-dot dot-green"></span>
                                                <span>In Stock<?= $stock > 0 && $stock <= 5 ? " ({$stock} left)" : '' ?></span>
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <!-- Action Column -->
                                    <td class="wishlist-actions-col">
                                        <div class="wishlist-actions-group">
                                            <button 
                                                type="button" 
                                                class="btn btn-primary btn-sm btn-wishlist-cart"
                                                data-product-id="<?= $productId ?>"
                                                data-product-name="<?= View::e($productName) ?>"
                                                data-product-price="<?= $effectivePrice ?>"
                                                data-product-thumbnail="<?= View::e($thumbnail) ?>"
                                                onclick="window.Wishlist ? window.Wishlist.addToCart(<?= $productId ?>, this) : null"
                                                <?= $isOutOfStock ? 'disabled' : '' ?>
                                                title="<?= $isOutOfStock ? 'Item is currently out of stock' : 'Add to cart' ?>"
                                            >
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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
                                                aria-label="Remove <?= View::e($productName) ?> from Wishlist"
                                                onclick="window.Wishlist ? window.Wishlist.remove(<?= $productId ?>) : null"
                                            >
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <line x1="18" y1="6" x2="6" y2="18"/>
                                                    <line x1="6" y1="6" x2="18" y2="18"/>
                                                </svg>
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
                    <svg width="46" height="46" viewBox="0 0 24 24" fill="none" stroke="#EA580C" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                    </svg>
                </div>

                <h2 class="wishlist-empty-title">Your Wishlist is empty</h2>
                <p class="wishlist-empty-subtitle">Save products you love and come back later. Keep track of flagship tech gear, compare specifications, or move items to your cart when you're ready.</p>

                <div class="wishlist-empty-actions">
                    <a href="/shop" class="btn btn-primary btn-lg" style="gap: 8px;">
                        <span>Explore Flagship Hardware</span>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"/>
                            <polyline points="12 5 19 12 12 19"/>
                        </svg>
                    </a>
                </div>
            </div>

        </div>

        <!-- Suggested Products from Wishlisted Categories (Requirement 3 & Test assertions) -->
        <?php if (!empty($suggestedProducts)): ?>
            <div class="wishlist-recommended-section">
                <div class="section-header" style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 12px;">
                    <div>
                        <span class="section-tag" style="color: #EA580C; font-weight: 700; font-size: 11.5px; text-transform: uppercase; letter-spacing: 0.06em; background: #FFF7ED; padding: 4px 10px; border-radius: 6px; border: 1px solid #FFEDD5; display: inline-block; margin-bottom: 6px;">Recommended For You</span>
                        <h2 class="section-title" style="font-size: 22px; font-weight: 800; color: #0F172A; margin: 0; letter-spacing: -0.02em;">More from Your Wishlisted Categories</h2>
                    </div>
                    <a href="/shop" class="btn btn-ghost btn-sm" style="color: #EA580C; font-weight: 600; gap: 6px;">
                        <span>Explore Full Catalog</span>
                        <span style="font-size: 14px;">→</span>
                    </a>
                </div>

                <div class="wishlist-suggestions-grid recommended-grid">
                    <?php foreach ($suggestedProducts as $product): ?>
                        <?php require ROOT_PATH . '/resources/views/components/product-card.php'; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

    </div>
</div>

<style>
/* ==========================================================================
   Ultra-Premium Wishlist UI/UX Styles (Orange Theme #EA580C)
   ========================================================================== */
.wishlist-page-container {
    padding: 32px 0 88px;
    background: transparent;
}

/* Header Row: 2-line layout matching Shopping Cart */
.wishlist-header-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 28px;
    padding-bottom: 20px;
    border-bottom: 1px solid #E2E8F0;
}

.wishlist-title-wrap {
    display: flex !important;
    flex-direction: column !important;
    align-items: flex-start !important;
    gap: 6px !important;
    max-width: 620px;
}

.wishlist-title-badge-row,
.wishlist-title-heading-wrap {
    display: flex !important;
    align-items: center !important;
    gap: 12px !important;
    margin-bottom: 4px;
}

.wishlist-page-title {
    color: #0F172A !important;
    font-size: 30px !important;
    font-weight: 800 !important;
    letter-spacing: -0.025em !important;
    margin: 0 !important;
    line-height: 1.2 !important;
}

.wishlist-count-badge {
    background: #FFF7ED !important;
    color: #EA580C !important;
    border: 1px solid #FFEDD5 !important;
    font-weight: 700 !important;
    font-size: 12.5px !important;
    padding: 4px 12px !important;
    border-radius: 9999px !important;
    display: inline-flex !important;
    align-items: center !important;
    letter-spacing: 0.02em !important;
}

.wishlist-header-subtitle {
    font-size: 14px !important;
    color: #64748B !important;
    margin: 0 !important;
    line-height: 1.5 !important;
    display: block !important;
}

.wishlist-header-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.btn-add-all-cart {
    background: #EA580C !important;
    border-color: #EA580C !important;
    color: #FFFFFF !important;
    font-weight: 600 !important;
    border-radius: 8px !important;
    padding: 8px 16px !important;
    box-shadow: 0 4px 12px rgba(234, 88, 12, 0.25) !important;
    transition: all 0.2s ease !important;
    gap: 6px;
}

.btn-add-all-cart:hover {
    background: #C2410C !important;
    border-color: #C2410C !important;
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(234, 88, 12, 0.35) !important;
}

.btn-clear-wishlist-top {
    color: #94A3B8 !important;
    background: transparent !important;
    border: 1px solid #E2E8F0 !important;
    border-radius: 8px !important;
    padding: 8px 14px !important;
    font-size: 12.5px !important;
    font-weight: 600 !important;
    transition: all 0.2s ease !important;
    gap: 6px;
}

.btn-clear-wishlist-top:hover {
    color: #EF4444 !important;
    background: #FEF2F2 !important;
    border-color: #FECACA !important;
}

.btn-continue-browse {
    border-radius: 8px !important;
    padding: 8px 14px !important;
    font-size: 12.5px !important;
    gap: 6px;
}

/* Items Card & Table */
.wishlist-items-card {
    background: #FFFFFF !important;
    border: 1px solid #E2E8F0 !important;
    border-radius: 16px !important;
    overflow: hidden !important;
    box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.04) !important;
}

.wishlist-table {
    width: 100%;
    border-collapse: collapse;
}

.wishlist-table th {
    background: #F8FAFC !important;
    color: #64748B !important;
    border-bottom: 1px solid #E2E8F0 !important;
    font-size: 12px !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.05em !important;
    padding: 16px 20px !important;
}

.wishlist-table td {
    border-bottom: 1px solid #F1F5F9 !important;
    color: #0F172A !important;
    padding: 18px 20px !important;
    vertical-align: middle;
}

.wishlist-row {
    transition: background-color 0.15s ease, opacity 0.3s ease, transform 0.3s ease;
}

.wishlist-row:hover {
    background: #FAFAFA !important;
}

.wishlist-row:last-child td {
    border-bottom: none !important;
}

/* Product Info Cell */
.wishlist-product-cell {
    display: flex;
    align-items: center;
    gap: 16px;
}

.wishlist-thumb-link {
    width: 76px;
    height: 76px;
    border-radius: 12px;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    flex-shrink: 0;
    transition: transform 0.2s ease, border-color 0.2s ease;
    padding: 6px;
}

.wishlist-thumb-link:hover {
    transform: scale(1.04);
    border-color: #EA580C;
}

.wishlist-thumb-img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}

.wishlist-thumb-fallback {
    color: #94A3B8;
    display: flex;
    align-items: center;
    justify-content: center;
}

.wishlist-product-details {
    display: flex;
    flex-direction: column;
    gap: 3px;
    min-width: 0;
}

.wishlist-brand-tag {
    font-size: 10.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    background: #FFF7ED;
    color: #EA580C;
    border: 1px solid #FFEDD5;
    padding: 2px 7px;
    border-radius: 4px;
    width: fit-content;
}

.wishlist-item-title {
    font-size: 15px;
    font-weight: 700;
    margin: 0;
    line-height: 1.35;
}

.wishlist-item-title a {
    color: #0F172A !important;
    text-decoration: none;
    transition: color 0.15s ease;
}

.wishlist-item-title a:hover {
    color: #EA580C !important;
}

.wishlist-item-sku {
    font-size: 11.5px;
    color: #64748B;
}

/* Pricing */
.wishlist-price-wrap {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.wishlist-current-price {
    color: #0F172A !important;
    font-size: 17px !important;
    font-weight: 800 !important;
    letter-spacing: -0.01em;
}

.wishlist-regular-price {
    display: flex;
    align-items: center;
    gap: 6px;
}

.wishlist-regular-price .strikethrough {
    font-size: 12px;
    color: #94A3B8;
    text-decoration: line-through;
}

.wishlist-discount-badge {
    background: #FEF2F2;
    color: #DC2626;
    border: 1px solid #FECACA;
    font-size: 10.5px;
    font-weight: 700;
    padding: 1px 6px;
    border-radius: 4px;
}

/* Stock Badges */
.stock-badge-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 9999px;
    letter-spacing: 0.01em;
}

.stock-badge-in {
    background: #ECFDF5;
    color: #059669;
    border: 1px solid #A7F3D0;
}

.stock-badge-out {
    background: #FEF2F2;
    color: #DC2626;
    border: 1px solid #FECACA;
}

.stock-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    display: inline-block;
}

.dot-green {
    background: #10B981;
    box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.25);
}

.dot-red {
    background: #EF4444;
}

/* Actions Group */
.wishlist-actions-group {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    justify-content: flex-end;
}

.btn-wishlist-cart {
    background: #EA580C !important;
    border-color: #EA580C !important;
    color: #FFFFFF !important;
    font-weight: 600 !important;
    font-size: 13px !important;
    border-radius: 8px !important;
    padding: 8px 16px !important;
    box-shadow: 0 2px 8px rgba(234, 88, 12, 0.22) !important;
    transition: all 0.2s ease !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
}

.btn-wishlist-cart:hover:not(:disabled) {
    background: #C2410C !important;
    border-color: #C2410C !important;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(234, 88, 12, 0.35) !important;
}

.btn-wishlist-cart:disabled {
    opacity: 0.55 !important;
    cursor: not-allowed !important;
    background: #94A3B8 !important;
    border-color: #94A3B8 !important;
    box-shadow: none !important;
}

.btn-remove-wishlist {
    width: 34px !important;
    height: 34px !important;
    border-radius: 8px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    color: #94A3B8 !important;
    background: transparent !important;
    border: 1px solid transparent !important;
    transition: all 0.15s ease !important;
    cursor: pointer !important;
    padding: 0 !important;
}

.btn-remove-wishlist:hover {
    color: #EF4444 !important;
    background: #FEF2F2 !important;
    border-color: #FECACA !important;
}

/* Empty State Card */
.wishlist-empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 80px 24px !important;
    background: #FFFFFF !important;
    border: 1px solid #E2E8F0 !important;
    border-radius: 16px !important;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03) !important;
}

.wishlist-empty-icon-wrap {
    width: 96px !important;
    height: 96px !important;
    border-radius: 50% !important;
    background: #FFF7ED !important;
    border: 1px solid #FFEDD5 !important;
    box-shadow: 0 10px 25px -5px rgba(234, 88, 12, 0.15) !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    margin-bottom: 22px !important;
    transition: transform 0.3s ease;
}

.wishlist-empty-icon-wrap:hover {
    transform: scale(1.05);
}

.wishlist-empty-title {
    font-size: 26px !important;
    font-weight: 800 !important;
    color: #0F172A !important;
    margin: 0 0 10px !important;
    letter-spacing: -0.02em !important;
}

.wishlist-empty-subtitle {
    font-size: 15px !important;
    color: #64748B !important;
    margin: 0 0 28px !important;
    max-width: 500px !important;
    line-height: 1.6 !important;
}

.wishlist-empty-actions .btn-primary {
    background: #EA580C !important;
    border-color: #EA580C !important;
    box-shadow: 0 6px 20px -2px rgba(234, 88, 12, 0.35) !important;
    border-radius: 10px !important;
    padding: 13px 26px !important;
    font-weight: 700 !important;
}

.wishlist-empty-actions .btn-primary:hover {
    background: #C2410C !important;
    border-color: #C2410C !important;
    transform: translateY(-2px);
    box-shadow: 0 10px 25px -2px rgba(234, 88, 12, 0.45) !important;
}

/* Recommended Grid */
.wishlist-recommended-section {
    margin-top: 56px;
    padding-top: 36px;
    border-top: 1px solid #E2E8F0;
}

.wishlist-suggestions-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}

@media (max-width: 1100px) {
    .wishlist-suggestions-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 768px) {
    .wishlist-page-container {
        padding: 20px 0 60px;
    }

    .wishlist-header-row {
        flex-direction: column;
        align-items: stretch;
        gap: 16px;
        margin-bottom: 20px;
        padding-bottom: 16px;
    }

    .wishlist-page-title {
        font-size: clamp(22px, 5vw, 26px) !important;
    }

    .wishlist-header-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        width: 100%;
    }

    .wishlist-header-actions .btn {
        flex: 1 1 calc(50% - 8px);
        min-height: 44px;
        justify-content: center;
        padding: 10px 14px !important;
        font-size: 13px !important;
        box-sizing: border-box;
    }

    /* Transform Table into Responsive Cards */
    .wishlist-items-card {
        border-radius: 14px !important;
    }

    .wishlist-table,
    .wishlist-table thead,
    .wishlist-table tbody,
    .wishlist-table tr,
    .wishlist-table td {
        display: block !important;
        width: 100% !important;
    }

    .wishlist-table thead {
        display: none !important;
    }

    .wishlist-row {
        padding: 16px !important;
        border-bottom: 1px solid #F1F5F9 !important;
        display: flex !important;
        flex-direction: column !important;
        gap: 12px !important;
        box-sizing: border-box !important;
    }

    .wishlist-row:last-child {
        border-bottom: none !important;
    }

    .wishlist-table td {
        padding: 0 !important;
        border: none !important;
    }

    .wishlist-product-cell {
        display: flex !important;
        gap: 14px !important;
        align-items: flex-start !important;
    }

    .wishlist-thumb-link {
        width: 72px !important;
        height: 72px !important;
        border-radius: 10px !important;
        flex-shrink: 0 !important;
    }

    .wishlist-item-title {
        font-size: 14.5px !important;
        line-height: 1.38 !important;
    }

    .wishlist-price-wrap {
        flex-direction: row !important;
        align-items: center !important;
        gap: 8px !important;
        flex-wrap: wrap !important;
    }

    .wishlist-current-price {
        font-size: 16.5px !important;
    }

    .wishlist-stock-col {
        display: flex !important;
        align-items: center !important;
    }

    .wishlist-actions-col {
        padding-top: 12px !important;
        border-top: 1px dashed #E2E8F0 !important;
        margin-top: 2px !important;
    }

    .wishlist-actions-group {
        display: flex !important;
        width: 100% !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 10px !important;
    }

    .btn-wishlist-cart {
        flex: 1 !important;
        height: 44px !important;
        min-height: 44px !important;
        justify-content: center !important;
        font-size: 13.5px !important;
        padding: 0 16px !important;
        border-radius: 10px !important;
    }

    .btn-remove-wishlist {
        width: 44px !important;
        height: 44px !important;
        min-width: 44px !important;
        min-height: 44px !important;
        flex-shrink: 0 !important;
        background: #F8FAFC !important;
        border: 1px solid #E2E8F0 !important;
        border-radius: 10px !important;
    }

    .wishlist-suggestions-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }

    .wishlist-empty-state {
        padding: 48px 16px !important;
        border-radius: 14px !important;
    }

    .wishlist-empty-title {
        font-size: 22px !important;
    }

    .wishlist-empty-subtitle {
        font-size: 13.5px !important;
        margin-bottom: 22px !important;
    }
}

@media (max-width: 480px) {
    .wishlist-header-actions .btn {
        flex: 1 1 100%;
        width: 100%;
    }

    .wishlist-product-cell {
        gap: 12px !important;
    }

    .wishlist-thumb-link {
        width: 64px !important;
        height: 64px !important;
    }

    .wishlist-item-title {
        font-size: 14px !important;
    }

    .wishlist-suggestions-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }
}

@media (max-width: 360px) {
    .wishlist-suggestions-grid {
        grid-template-columns: 1fr;
    }

    .wishlist-thumb-link {
        width: 56px !important;
        height: 56px !important;
    }

    .wishlist-row {
        padding: 12px 10px !important;
    }
}
</style>
