<?php
    /**
     * Customer Account Wishlist View (User Panel)
     * 100% Dynamic Database Driven, Premium Tech Aesthetic
     * Theme: Orange (#EA580C)
     * 
     * @var object|array $user
     * @var array<\App\Models\WishlistItem> $items
     * @var int $count
     * @var array<\App\Models\Product> $suggestedProducts
     * @var int $wishlistCount
     * @var string $activeTab
     * @var array $breadcrumbs
     * @var string $pageTitle
     */
    use App\Core\View;
    use App\Core\Session;

    $userName = is_array($user) ? ($user['name'] ?? 'Customer') : ($user->name ?? 'Customer');
    $count = (int) ($count ?? count($items ?? []));
    $inStockCount = 0;
    foreach ($items as $it) {
        if ((int) ($it->product_stock ?? 0) > 0) {
            $inStockCount++;
        }
    }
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

            <!-- Main Wishlist Content -->
            <main class="account-main-content">

                <!-- Section Header -->
                <div class="account-section-header wishlist-header-flex">
                    <div class="section-title-wrap">
                        <div class="wishlist-title-badge-row">
                            <h1 class="page-main-heading">My Wishlist</h1>
                            <span class="wishlist-count-badge" id="wishlist-page-count-badge">
                                <span id="wishlist-page-count-num"><?= $count ?></span> <?= $count === 1 ? 'Item' : 'Items' ?>
                            </span>
                        </div>
                        <p class="section-subtitle">
                            Saved gadgets, accessories, and flagship hardware for your next upgrade. Items stay permanently synced to your account.
                        </p>
                    </div>

                    <div class="header-actions" id="wishlist-header-actions" style="<?= $count === 0 ? 'display: none;' : '' ?>">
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
                            class="btn btn-ghost btn-sm btn-clear-wishlist-act" 
                            id="btn-clear-wishlist"
                            onclick="window.Wishlist ? window.Wishlist.clear() : null"
                        >
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="3 6 5 6 21 6"/>
                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                            </svg>
                            <span>Clear Wishlist</span>
                        </button>

                        <a href="<?= url('/shop') ?>" class="btn btn-secondary btn-sm">
                            <span>Continue Shopping</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="9 18 15 12 9 6"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Flash Notifications -->
                <?php if ($flashSuccess = Session::getFlash('success')): ?>
                    <div class="account-alert alert-success" role="alert">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                            <polyline points="22 4 12 14.01 9 11.01"/>
                        </svg>
                        <span><?= View::e($flashSuccess) ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($flashError = Session::getFlash('error')): ?>
                    <div class="account-alert alert-danger" role="alert">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        <span><?= View::e($flashError) ?></span>
                    </div>
                <?php endif; ?>

                <!-- Wishlist Content Area -->
                <div class="wishlist-content-area" id="wishlist-content-area">

                    <!-- Wishlist Table Card (Desktop) -->
                    <div class="account-card wishlist-card-wrapper" id="wishlist-table-wrapper" style="<?= $count === 0 ? 'display: none;' : '' ?>">
                        <div class="account-table-responsive hide-mobile">
                            <table class="account-table wishlist-table" id="wishlist-table" aria-label="Customer Wishlist Table">
                                <thead>
                                    <tr>
                                        <th style="width: 44%;">Product</th>
                                        <th style="width: 20%;">Price</th>
                                        <th style="width: 16%;">Stock Status</th>
                                        <th style="width: 20%; text-align: right;">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="wishlist-items-tbody">
                                    <?php foreach ($items as $item): ?>
                                        <?php
                                            $productId = (int) ($item->product_id ?? 0);
                                            $price = (float) ($item->product_price ?? 0);
                                            $salePrice = !empty($item->product_sale_price) ? (float) $item->product_sale_price : null;
                                            $hasDiscount = $salePrice !== null && $salePrice > 0 && $salePrice < $price;
                                            $effectivePrice = $hasDiscount ? $salePrice : $price;
                                            $discountPct = $hasDiscount ? (int) round((($price - $salePrice) / $price) * 100) : 0;
                                            $stock = (int) ($item->product_stock ?? 0);
                                            $isOutOfStock = $stock <= 0;
                                            $productSlug = $item->product_slug ?? (string) $productId;
                                            $productName = $item->product_name ?? 'Product';
                                            $productSku = $item->product_sku ?? '';
                                            $brandName = $item->brand_name ?? '';
                                            $catName = $item->category_name ?? '';
                                            $thumbnail = $item->product_thumbnail ?? '';
                                        ?>
                                        <tr class="wishlist-row" id="wishlist-item-row-<?= $productId ?>">
                                            
                                            <!-- Product Column -->
                                            <td>
                                                <div class="wishlist-product-cell">
                                                    <a href="<?= url('/products/' . $productSlug) ?>" class="wishlist-thumb-link">
                                                        <?php if (!empty($thumbnail)): ?>
                                                            <img 
                                                                src="<?= View::e($thumbnail) ?>" 
                                                                alt="<?= View::e($productName) ?>" 
                                                                class="wishlist-thumb-img" 
                                                                loading="lazy"
                                                            >
                                                        <?php else: ?>
                                                            <div class="wishlist-thumb-fallback">
                                                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                                    <rect width="20" height="14" x="2" y="3" rx="2"/>
                                                                    <line x1="8" x2="16" y1="21" y2="21"/>
                                                                    <line x1="12" x2="12" y1="17" y2="21"/>
                                                                </svg>
                                                            </div>
                                                        <?php endif; ?>
                                                    </a>

                                                    <div class="wishlist-product-details">
                                                        <div class="wishlist-meta-badges">
                                                            <?php if (!empty($brandName)): ?>
                                                                <span class="wishlist-brand-pill"><?= View::e($brandName) ?></span>
                                                            <?php endif; ?>
                                                            <?php if (!empty($catName)): ?>
                                                                <span class="wishlist-category-pill"><?= View::e($catName) ?></span>
                                                            <?php endif; ?>
                                                        </div>

                                                        <h3 class="wishlist-item-title">
                                                            <a href="<?= url('/products/' . $productSlug) ?>" title="<?= View::e($productName) ?>">
                                                                <?= View::e($productName) ?>
                                                            </a>
                                                        </h3>

                                                        <?php if (!empty($productSku)): ?>
                                                            <div class="wishlist-item-sku font-mono">
                                                                SKU: <span><?= View::e($productSku) ?></span>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </td>

                                            <!-- Price Column -->
                                            <td>
                                                <div class="wishlist-price-wrap">
                                                    <div class="wishlist-current-price font-mono font-bold">
                                                        ৳<?= number_format($effectivePrice, 0) ?>
                                                    </div>
                                                    <?php if ($hasDiscount): ?>
                                                        <div class="wishlist-regular-price">
                                                            <span class="strikethrough font-mono">৳<?= number_format($price, 0) ?></span>
                                                            <span class="badge badge-danger badge-xs">-<?= $discountPct ?>%</span>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </td>

                                            <!-- Stock Status Column -->
                                            <td>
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
                                            <td style="text-align: right;">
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
                                                        title="<?= $isOutOfStock ? 'Item is sold out' : 'Add item to shopping cart' ?>"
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
                                                        class="btn-icon btn-ghost btn-remove-wishlist"
                                                        title="Remove from Wishlist"
                                                        aria-label="Remove <?= View::e($productName) ?> from Wishlist"
                                                        onclick="window.Wishlist ? window.Wishlist.remove(<?= $productId ?>) : null"
                                                    >
                                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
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

                        <!-- Mobile Wishlist Cards -->
                        <div class="account-mobile-cards show-mobile">
                            <?php foreach ($items as $item): ?>
                                <?php
                                    $productId = (int) ($item->product_id ?? 0);
                                    $price = (float) ($item->product_price ?? 0);
                                    $salePrice = !empty($item->product_sale_price) ? (float) $item->product_sale_price : null;
                                    $hasDiscount = $salePrice !== null && $salePrice > 0 && $salePrice < $price;
                                    $effectivePrice = $hasDiscount ? $salePrice : $price;
                                    $stock = (int) ($item->product_stock ?? 0);
                                    $isOutOfStock = $stock <= 0;
                                    $productSlug = $item->product_slug ?? (string) $productId;
                                    $productName = $item->product_name ?? 'Product';
                                    $thumbnail = $item->product_thumbnail ?? '';
                                ?>
                                <div class="account-order-card" id="wishlist-mobile-row-<?= $productId ?>" style="padding: 16px; border: 1px solid #E2E8F0; border-radius: 12px; margin-bottom: 12px; background: #FFFFFF;">
                                    <div style="display: flex; gap: 14px; align-items: flex-start; margin-bottom: 12px;">
                                        <a href="<?= url('/products/' . $productSlug) ?>" style="flex-shrink: 0;">
                                            <?php if (!empty($thumbnail)): ?>
                                                <img src="<?= View::e($thumbnail) ?>" alt="" style="width: 60px; height: 60px; border-radius: 10px; object-fit: contain; border: 1px solid #E2E8F0; padding: 4px; background: #F8FAFC;" />
                                            <?php else: ?>
                                                <div style="width: 60px; height: 60px; border-radius: 10px; background: #F8FAFC; border: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: center; color: #94A3B8;">💻</div>
                                            <?php endif; ?>
                                        </a>
                                        <div style="flex: 1; min-width: 0;">
                                            <a href="<?= url('/products/' . $productSlug) ?>" style="font-size: 14px; font-weight: 700; color: #0F172A; text-decoration: none; display: block; margin-bottom: 4px; line-height: 1.35;">
                                                <?= View::e($productName) ?>
                                            </a>
                                            <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                                <span class="font-mono font-bold" style="font-size: 15px; color: #0F172A;">৳<?= number_format($effectivePrice, 0) ?></span>
                                                <?php if ($isOutOfStock): ?>
                                                    <span class="stock-badge-pill stock-badge-out" style="font-size: 11px; padding: 2px 8px;">Out of Stock</span>
                                                <?php else: ?>
                                                    <span class="stock-badge-pill stock-badge-in" style="font-size: 11px; padding: 2px 8px;">In Stock</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <button 
                                            type="button" 
                                            class="btn-icon btn-ghost btn-remove-wishlist" 
                                            style="color: #94A3B8; width: 30px; height: 30px;"
                                            title="Remove item"
                                            onclick="window.Wishlist ? window.Wishlist.remove(<?= $productId ?>) : null"
                                        >
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <line x1="18" y1="6" x2="6" y2="18"/>
                                                <line x1="6" y1="6" x2="18" y2="18"/>
                                            </svg>
                                        </button>
                                    </div>
                                    <div>
                                        <button 
                                            type="button" 
                                            class="btn btn-primary btn-sm btn-wishlist-cart" 
                                            style="width: 100%; justify-content: center; height: 38px;"
                                            onclick="window.Wishlist ? window.Wishlist.addToCart(<?= $productId ?>, this) : null"
                                            <?= $isOutOfStock ? 'disabled' : '' ?>
                                        >
                                            <?= $isOutOfStock ? 'Sold Out' : 'Add to Cart' ?>
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Empty State (PRD Section 53) -->
                    <div class="account-empty-card account-empty-state" id="wishlist-empty-state" style="<?= $count > 0 ? 'display: none;' : '' ?>">
                        <div class="empty-state-icon wishlist-empty-icon">
                            <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="#EA580C" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                            </svg>
                        </div>
                        <h2 class="empty-state-title">Your Wishlist is Empty</h2>
                        <p class="empty-state-desc">
                            Save products you love and come back later. Explore our catalog of flagship tech gadgets, laptops, and custom workstation hardware.
                        </p>
                        <a href="<?= url('/shop') ?>" class="btn btn-primary" style="background: #EA580C; border-color: #EA580C; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.3); border-radius: 8px;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="9" cy="21" r="1"/>
                                <circle cx="20" cy="21" r="1"/>
                                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                            </svg>
                            <span>Explore Flagship Hardware</span>
                        </a>
                    </div>

                </div>

                <!-- Suggested Products from Wishlisted Categories (Requirement 3) -->
                <?php if ($count > 0 && !empty($suggestedProducts)): ?>
                    <div class="wishlist-recommended-section" style="margin-top: 40px; padding-top: 32px; border-top: 1px solid #E2E8F0;">
                        <div class="section-header" style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 12px;">
                            <div>
                                <span class="section-tag" style="color: #EA580C; font-weight: 700; font-size: 11px; text-transform: uppercase; letter-spacing: 0.06em; background: #FFF7ED; padding: 3px 8px; border-radius: 4px; border: 1px solid #FED7AA; display: inline-block; margin-bottom: 4px;">Recommended For You</span>
                                <h2 class="account-card-title" style="font-size: 18px; font-weight: 800; color: #0F172A; margin: 0;">More from Your Wishlisted Categories</h2>
                            </div>
                            <a href="<?= url('/shop') ?>" class="btn btn-secondary btn-xs" style="color: #EA580C; font-weight: 600;">
                                <span>Explore All</span>
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
                            </a>
                        </div>

                        <div class="wishlist-suggestions-grid recommended-grid">
                            <?php foreach ($suggestedProducts as $product): ?>
                                <?php require ROOT_PATH . '/resources/views/components/product-card.php'; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

            </main>

        </div>
    </div>
</div>

<style>
/* Account Wishlist Styling (Orange Theme #EA580C) */
.btn-primary,
.account-main-content .btn-primary,
.btn-add-all-cart {
    background: linear-gradient(135deg, #F97316 0%, #EA580C 100%) !important;
    border: 1px solid #EA580C !important;
    color: #FFFFFF !important;
    box-shadow: 0 4px 14px rgba(249, 115, 22, 0.35) !important;
}
.btn-primary:hover,
.account-main-content .btn-primary:hover,
.btn-add-all-cart:hover {
    background: linear-gradient(135deg, #FB923C 0%, #EA580C 100%) !important;
    border-color: #EA580C !important;
    color: #FFFFFF !important;
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(249, 115, 22, 0.45) !important;
}
.wishlist-header-flex {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 24px;
}
.section-title-wrap,
.wishlist-title-wrap {
    display: flex !important;
    flex-direction: column !important;
    align-items: flex-start !important;
    gap: 6px !important;
}
.wishlist-title-badge-row {
    display: flex !important;
    align-items: center !important;
    gap: 12px !important;
}
.wishlist-count-badge {
    font-size: 11.5px;
    padding: 3px 10px;
    border-radius: 9999px;
    background: #FFF7ED !important;
    color: #EA580C !important;
    border: 1px solid #FED7AA !important;
    font-weight: 700;
}
.btn-clear-wishlist-act {
    color: #94A3B8 !important;
    border: 1px solid #E2E8F0 !important;
    border-radius: 8px !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12.5px;
    font-weight: 600;
}
.btn-clear-wishlist-act:hover {
    background: #FEF2F2 !important;
    color: #EF4444 !important;
    border-color: #FECACA !important;
}

/* Product cell inside table */
.wishlist-product-cell {
    display: flex;
    align-items: center;
    gap: 14px;
}
.wishlist-thumb-link {
    display: block;
    flex-shrink: 0;
}
.wishlist-thumb-img {
    width: 60px;
    height: 60px;
    border-radius: 10px;
    object-fit: contain;
    border: 1px solid #E2E8F0;
    background: #F8FAFC;
    padding: 4px;
    transition: transform 0.2s ease, border-color 0.2s ease;
}
.wishlist-thumb-link:hover .wishlist-thumb-img {
    transform: scale(1.04);
    border-color: #EA580C;
}
.wishlist-thumb-fallback {
    width: 60px;
    height: 60px;
    border-radius: 10px;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #94A3B8;
}
.wishlist-product-details {
    display: flex;
    flex-direction: column;
    gap: 2px;
    min-width: 0;
}
.wishlist-meta-badges {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
    margin-bottom: 2px;
}
.wishlist-brand-pill {
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    background: #FFF7ED;
    color: #EA580C;
    padding: 1px 6px;
    border-radius: 4px;
    border: 1px solid #FED7AA;
}
.wishlist-category-pill {
    font-size: 10px;
    color: #64748B;
}
.wishlist-item-title {
    font-size: 14px;
    font-weight: 700;
    color: #0F172A;
    margin: 0;
    line-height: 1.35;
}
.wishlist-item-title a {
    color: #0F172A;
    text-decoration: none;
    transition: color 0.15s ease;
}
.wishlist-item-title a:hover {
    color: #EA580C;
}
.wishlist-item-sku {
    font-size: 11.5px;
    color: #64748B;
    margin-top: 2px;
}

/* Price Wrap */
.wishlist-price-wrap {
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.wishlist-current-price {
    font-size: 15px;
    color: #0F172A;
}
.wishlist-regular-price {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
}
.strikethrough {
    text-decoration: line-through;
    color: #94A3B8;
}

/* Stock Badges */
.stock-badge-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 11.5px;
    font-weight: 600;
    padding: 3px 10px;
    border-radius: 9999px;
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
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 14px !important;
    font-size: 12.5px !important;
    font-weight: 600 !important;
    border-radius: 8px !important;
    background: #EA580C !important;
    border-color: #EA580C !important;
    color: #FFFFFF !important;
    box-shadow: 0 2px 6px rgba(234, 88, 12, 0.22);
    transition: all 0.18s ease;
}
.btn-wishlist-cart:hover:not(:disabled) {
    background: #C2410C !important;
    border-color: #C2410C !important;
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(234, 88, 12, 0.35);
}
.btn-wishlist-cart:disabled {
    opacity: 0.55 !important;
    cursor: not-allowed !important;
    background: #94A3B8 !important;
    border-color: #94A3B8 !important;
    box-shadow: none !important;
}
.btn-remove-wishlist {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #94A3B8;
    background: transparent;
    border: 1px solid transparent;
    transition: all 0.15s ease;
    cursor: pointer;
}
.btn-remove-wishlist:hover {
    color: #EF4444;
    background: #FEF2F2;
    border-color: #FECACA;
}

/* Empty State */
.wishlist-empty-icon {
    width: 88px;
    height: 88px;
    border-radius: 50%;
    background: #FFF7ED;
    border: 1px solid #FED7AA;
    color: #EA580C;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    box-shadow: 0 8px 24px -4px rgba(234, 88, 12, 0.15);
}

/* Suggestions Grid */
.wishlist-suggestions-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
}
@media (max-width: 900px) {
    .wishlist-suggestions-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
@media (max-width: 520px) {
    .wishlist-suggestions-grid {
        grid-template-columns: 1fr;
    }
}
</style>
