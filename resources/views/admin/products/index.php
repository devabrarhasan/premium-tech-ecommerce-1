<?php
/**
 * Admin Products Catalog View
 * Minimal, Clean, & Professional Interface.
 * 
 * @var array $products
 * @var int $total
 * @var array $limitStatus
 * @var array $categories
 * @var array $brands
 * @var array $filters
 * @var int $currentPage
 * @var int $totalPages
 * @var string $pageTitle
 */

use App\Core\View;
use App\Core\Session;

$currencySymbol = config('app.currency.symbol', '৳');
$activeCount = (int) ($limitStatus['active_count'] ?? 0);
$limit = (int) ($limitStatus['limit'] ?? 50);
$remaining = (int) ($limitStatus['remaining_slots'] ?? max(0, $limit - $activeCount));
$percent = (int) ($limitStatus['percentage'] ?? round(($activeCount / max(1, $limit)) * 100));
$isLimitReached = !empty($limitStatus['is_limit_reached']) || ($activeCount >= $limit);

$barColor = $percent >= 100 ? '#EF4444' : ($percent >= 80 ? '#F59E0B' : '#EA580C');

// Active filter count
$hasActiveFilters = !empty($filters['search']) 
    || !empty($filters['category_id']) 
    || !empty($filters['brand_id']) 
    || !empty($filters['status']) 
    || !empty($filters['stock_status']);
?>

<div class="catalog-page">

    <!-- 1. Header Section -->
    <div class="catalog-header">
        <div>
            <div class="title-row">
                <h1 class="page-title">Products Catalog</h1>
                <span class="count-pill">
                    <?= (int) ($total ?? count($products)) ?> <?= (int) ($total ?? count($products)) === 1 ? 'item' : 'items' ?>
                </span>
            </div>
            <p class="page-subtitle">Manage your tech product catalog, pricing, and inventory levels.</p>
        </div>

        <div class="header-buttons">
            <a href="/products" target="_blank" class="btn-storefront" data-tooltip="Open public shop page">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="2" y1="12" x2="22" y2="12"></line>
                    <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                </svg>
                <span>Storefront</span>
            </a>

            <?php if (empty($categories)): ?>
                <a href="<?= url('/admin/categories/create') ?>" class="btn-create btn-warning">
                    + Add Category First
                </a>
            <?php else: ?>
                <a href="<?= url('/admin/products/create') ?>" class="btn-create">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    <span>Add Product</span>
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- 2. Flash Alerts -->
    <?php if ($flashSuccess = Session::getFlash('success')): ?>
        <div class="alert alert-success">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
            <span><?= View::e($flashSuccess) ?></span>
        </div>
    <?php endif; ?>

    <?php if ($flashError = Session::getFlash('error')): ?>
        <div class="alert alert-error">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
            <span><?= View::e($flashError) ?></span>
        </div>
    <?php endif; ?>

    <?php if (empty($categories)): ?>
        <div class="alert alert-warning">
            <span>⚠️ <strong>Category Required:</strong> You need to create at least one category before adding products.</span>
            <a href="<?= url('/admin/categories/create') ?>" style="color: #92400E; font-weight: 700; text-decoration: underline; margin-left: 8px;">Create Category</a>
        </div>
    <?php endif; ?>

    <!-- 3. Minimal Commercial Capacity Banner -->
    <div class="capacity-card">
        <div class="capacity-header">
            <div class="capacity-left">
                <span class="capacity-icon">⚡</span>
                <span class="capacity-title">Commercial Catalog Capacity</span>
            </div>
            <div class="capacity-right">
                <span class="capacity-count"><?= $activeCount ?> / <?= $limit ?> Active Products</span>
                <span class="capacity-pill <?= $isLimitReached ? 'pill-danger' : 'pill-success' ?>">
                    <?= $isLimitReached ? 'CAPACITY REACHED' : "{$remaining} SLOTS AVAILABLE" ?>
                </span>
            </div>
        </div>
        <div class="capacity-bar-track">
            <div class="capacity-bar-fill" style="width: <?= min(100, $percent) ?>%; background: <?= $barColor ?>;"></div>
        </div>
    </div>

    <!-- 4. Clean & Minimal Filter Row -->
    <div class="filter-card">
        <form method="GET" action="<?= url('/admin/products') ?>" class="filter-form" id="products-filter-form" data-no-auto-submit="true">
            <div class="filter-search-box">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input 
                    type="text" 
                    name="search" 
                    id="product-search-input"
                    value="<?= View::e($filters['search'] ?? '') ?>" 
                    placeholder="Search by name, SKU, or slug..."
                    autocomplete="off"
                    data-no-auto-submit="true"
                >
                <button type="button" id="search-clear-btn" class="search-clear-btn" title="Clear search" style="<?= !empty($filters['search']) ? 'display:flex;' : 'display:none;' ?>">
                    &times;
                </button>
                <span id="search-live-indicator" class="search-live-indicator" style="display:none;"></span>
            </div>

            <select name="category_id" class="filter-select <?= !empty($filters['category_id']) ? 'filter-active' : '' ?>" data-no-auto-submit="true">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat->id ?>" <?= ($filters['category_id'] ?? '') == $cat->id ? 'selected' : '' ?>>
                        <?= View::e($cat->name) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="brand_id" class="filter-select <?= !empty($filters['brand_id']) ? 'filter-active' : '' ?>" data-no-auto-submit="true">
                <option value="">All Brands</option>
                <?php foreach ($brands as $brand): ?>
                    <option value="<?= $brand->id ?>" <?= ($filters['brand_id'] ?? '') == $brand->id ? 'selected' : '' ?>>
                        <?= View::e($brand->name) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="status" class="filter-select select-narrow <?= !empty($filters['status']) ? 'filter-active' : '' ?>" data-no-auto-submit="true">
                <option value="">All Status</option>
                <option value="published" <?= ($filters['status'] ?? '') === 'published' ? 'selected' : '' ?>>Published</option>
                <option value="draft" <?= ($filters['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
            </select>

            <select name="stock_status" class="filter-select select-narrow <?= !empty($filters['stock_status']) ? 'filter-active' : '' ?>" data-no-auto-submit="true">
                <option value="">All Stock</option>
                <option value="in_stock" <?= ($filters['stock_status'] ?? '') === 'in_stock' ? 'selected' : '' ?>>In Stock</option>
                <option value="low_stock" <?= ($filters['stock_status'] ?? '') === 'low_stock' ? 'selected' : '' ?>>Low Stock (&le; 5)</option>
                <option value="out_of_stock" <?= ($filters['stock_status'] ?? '') === 'out_of_stock' ? 'selected' : '' ?>>Out of Stock</option>
            </select>

            <a href="<?= url('/admin/products') ?>" class="btn-reset" id="btn-reset-filters" style="<?= $hasActiveFilters ? '' : 'display:none;' ?>">Reset</a>
        </form>
    </div>

    <!-- 5. Minimal Products Table -->
    <div class="table-card" id="products-table-container">
        <div class="mobile-table-scroll-hint">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="5" y1="12" x2="19" y2="12"></line>
                <polyline points="12 5 19 12 12 19"></polyline>
            </svg>
            <span>Scroll horizontally to view category, price, stock &amp; actions</span>
        </div>
        <div class="table-wrap">
            <table class="product-table">
                <thead>
                    <tr>
                        <th style="padding-left: 20px;">PRODUCT</th>
                        <th>CATEGORY &amp; BRAND</th>
                        <th>PRICE</th>
                        <th style="text-align: center;">STOCK</th>
                        <th style="text-align: center;">STATUS</th>
                        <th style="padding-right: 20px; text-align: right;">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="6" class="empty-state-cell">
                                <div class="empty-layout">
                                    <div class="empty-icon-circle">
                                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                                            <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                                            <line x1="12" y1="22.08" x2="12" y2="12"></line>
                                        </svg>
                                    </div>
                                    <h4 class="empty-heading">No Products Found</h4>
                                    <p class="empty-subtext">No products match your current filters or catalog is empty.</p>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($products as $prod): ?>
                            <?php 
                                $salePrice = !empty($prod->sale_price) && (float)$prod->sale_price < (float)$prod->price ? (float)$prod->sale_price : null;
                                $regularPrice = (float)$prod->price;
                                $hasDiscount = $salePrice !== null;
                                $discountPct = $hasDiscount && $regularPrice > 0 ? (int) round((($regularPrice - $salePrice) / $regularPrice) * 100) : 0;
                            ?>
                            <tr class="table-row">
                                <!-- Product & Thumbnail -->
                                <td style="padding-left: 20px;">
                                    <div class="product-col">
                                        <div class="thumb-container">
                                            <?php if (!empty($prod->thumbnail)): ?>
                                                <img src="<?= View::e($prod->thumbnail) ?>" alt="" class="thumb-img" onerror="this.src='/assets/images/placeholder.svg';">
                                            <?php else: ?>
                                                <span class="thumb-fallback">💻</span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="product-details">
                                            <a href="<?= url('/admin/products/' . $prod->id . '/edit') ?>" class="product-name">
                                                <?= View::e($prod->name) ?>
                                            </a>
                                            <div class="product-sub">
                                                <span class="sku-tag">SKU: <?= View::e($prod->sku) ?></span>
                                                <?php if ($prod->isFeatured()): ?>
                                                    <span class="tag-feat">Featured</span>
                                                <?php endif; ?>
                                                <?php if ($prod->isBestseller()): ?>
                                                    <span class="tag-best">Best Seller</span>
                                                <?php endif; ?>
                                                <?php if ($prod->isNew()): ?>
                                                    <span class="tag-new" title="New Product (Added within 48 hours)">New</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Category & Brand -->
                                <td>
                                    <div class="cat-brand-col">
                                        <div class="cat-name"><?= View::e($prod->category_name ?? 'Unassigned') ?></div>
                                        <div class="brand-name"><?= !empty($prod->brand_name) ? View::e($prod->brand_name) : '—' ?></div>
                                    </div>
                                </td>

                                <!-- Price -->
                                <td>
                                    <div class="price-col">
                                        <?php if ($hasDiscount): ?>
                                            <div class="price-sale">
                                                <span><?= $currencySymbol ?><?= number_format($salePrice, 2) ?></span>
                                                <span class="discount-badge">-<?= $discountPct ?>%</span>
                                            </div>
                                            <div class="price-old"><?= $currencySymbol ?><?= number_format($regularPrice, 2) ?></div>
                                        <?php else: ?>
                                            <div class="price-regular"><?= $currencySymbol ?><?= number_format($regularPrice, 2) ?></div>
                                        <?php endif; ?>
                                    </div>
                                </td>

                                <!-- Stock -->
                                <td style="text-align: center;">
                                    <?php if ($prod->isOutOfStock()): ?>
                                        <span class="stock-pill stock-out">Out of stock</span>
                                    <?php elseif ($prod->isLowStock()): ?>
                                        <span class="stock-pill stock-low"><?= (int) $prod->stock ?> low</span>
                                    <?php else: ?>
                                        <span class="stock-pill stock-ok"><?= (int) $prod->stock ?> in stock</span>
                                    <?php endif; ?>
                                </td>

                                <!-- Status -->
                                <td style="text-align: center;">
                                    <?php
                                        $pillClass = match ($prod->status) {
                                            'published' => 'status-pub',
                                            'draft' => 'status-draft',
                                            'hidden' => 'status-hidden',
                                            'out_of_stock' => 'status-out',
                                            'archived' => 'status-archived',
                                            default => 'status-draft',
                                        };
                                        $label = match ($prod->status) {
                                            'published' => 'Published',
                                            'draft' => 'Draft',
                                            'hidden' => 'Hidden',
                                            'out_of_stock' => 'Out of stock',
                                            'archived' => 'Archived',
                                            default => ucfirst($prod->status),
                                        };
                                    ?>
                                    <span class="status-pill <?= $pillClass ?>"><?= $label ?></span>
                                </td>

                                <!-- Actions -->
                                <td style="padding-right: 20px; text-align: right;">
                                    <div class="actions-group">
                                        <!-- Toggle Status -->
                                        <form action="<?= url('/admin/products/' . $prod->id . '/toggle-status') ?>" method="POST" style="margin: 0; display: inline-block;">
                                            <?= csrf_field() ?>
                                            <button 
                                                type="submit" 
                                                class="btn-act btn-act-toggle <?= $prod->status === 'published' ? 'is-published' : 'is-draft' ?>" 
                                                data-tooltip="<?= $prod->status === 'published' ? 'Unpublish to Draft' : 'Publish Product' ?>"
                                                aria-label="<?= $prod->status === 'published' ? 'Unpublish to Draft' : 'Publish Product' ?>"
                                            >
                                                <?php if ($prod->status === 'published'): ?>
                                                    <!-- Pause Icon (Click to unpublish to draft) -->
                                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor">
                                                        <rect x="6" y="4" width="4" height="16" rx="1.5"></rect>
                                                        <rect x="14" y="4" width="4" height="16" rx="1.5"></rect>
                                                    </svg>
                                                <?php else: ?>
                                                    <!-- Play Icon (Click to publish) -->
                                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor">
                                                        <polygon points="6 4 19 12 6 20"></polygon>
                                                    </svg>
                                                <?php endif; ?>
                                            </button>
                                        </form>

                                        <!-- Toggle Featured Checkbox -->
                                        <form action="<?= url('/admin/products/' . $prod->id . '/toggle-featured') ?>" method="POST" style="margin: 0; display: inline-block;" class="form-toggle-featured">
                                            <?= csrf_field() ?>
                                            <button 
                                                type="submit" 
                                                class="btn-act btn-act-featured <?= (int) $prod->is_featured === 1 ? 'is-featured' : 'not-featured' ?>" 
                                                data-id="<?= $prod->id ?>"
                                                data-featured="<?= (int) $prod->is_featured ?>"
                                                data-tooltip="<?= (int) $prod->is_featured === 1 ? 'Featured on Storefront (Click to unfeature)' : 'Mark as Featured (Add to Featured Products)' ?>"
                                                aria-label="<?= (int) $prod->is_featured === 1 ? 'Featured on Storefront' : 'Mark as Featured' ?>"
                                            >
                                                <?php if ((int) $prod->is_featured === 1): ?>
                                                    <!-- Checkbox Checked Icon -->
                                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                                                        <rect x="3" y="3" width="18" height="18" rx="4" fill="currentColor" fill-opacity="0.18"></rect>
                                                        <polyline points="9 11.5 11.5 14 16 8.5"></polyline>
                                                    </svg>
                                                <?php else: ?>
                                                    <!-- Checkbox Unchecked Icon -->
                                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <rect x="3" y="3" width="18" height="18" rx="4"></rect>
                                                    </svg>
                                                <?php endif; ?>
                                            </button>
                                        </form>

                                        <!-- Edit -->
                                        <a href="<?= url('/admin/products/' . $prod->id . '/edit') ?>" class="btn-act btn-act-edit" data-tooltip="Edit Product" aria-label="Edit Product">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                            </svg>
                                        </a>

                                        <!-- Delete Product -->
                                        <form 
                                            action="<?= url('/admin/products/' . $prod->id . '/delete') ?>" 
                                            method="POST" 
                                            style="margin: 0; display: inline-block;"
                                            data-confirm="Are you sure you want to permanently delete '<?= View::e(addslashes($prod->name)) ?>'? This product will be completely removed from the entire website, store catalog, and database. This action cannot be undone."
                                            data-confirm-title="Delete Product"
                                            data-confirm-btn="Yes, Delete"
                                        >
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn-act btn-act-del" data-tooltip="Delete Product" aria-label="Delete Product">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <polyline points="3 6 5 6 21 6"></polyline>
                                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                    <line x1="10" y1="11" x2="10" y2="17"></line>
                                                    <line x1="14" y1="11" x2="14" y2="17"></line>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- 6. Clean Pagination -->
        <?php if (!empty($products) && ($totalPages ?? 1) > 1): ?>
            <div class="pagination-footer">
                <div class="pagination-text">
                    Page <?= (int) $currentPage ?> of <?= (int) $totalPages ?> (Total <?= (int) ($total ?? count($products)) ?>)
                </div>
                <div class="pagination-links">
                    <?php 
                        $queryArgs = $filters;
                        unset($queryArgs['page']);
                        $queryString = http_build_query(array_filter($queryArgs));
                        $basePageUrl = url('/admin/products') . '?' . ($queryString ? $queryString . '&' : '');
                    ?>
                    <?php if ($currentPage > 1): ?>
                        <a href="<?= $basePageUrl ?>page=<?= $currentPage - 1 ?>" class="pg-link">&laquo; Prev</a>
                    <?php endif; ?>

                    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                        <?php if ($p == 1 || $p == $totalPages || abs($p - $currentPage) <= 2): ?>
                            <a href="<?= $basePageUrl ?>page=<?= $p ?>" class="pg-num <?= $p == $currentPage ? 'pg-active' : '' ?>">
                                <?= $p ?>
                            </a>
                        <?php elseif (abs($p - $currentPage) == 3): ?>
                            <span class="pg-dots">...</span>
                        <?php endif; ?>
                    <?php endfor; ?>

                    <?php if ($currentPage < $totalPages): ?>
                        <a href="<?= $basePageUrl ?>page=<?= $currentPage + 1 ?>" class="pg-link">Next &raquo;</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

</div>

<!-- CSS (Minimal, Clean, Professional) -->
<style>
.catalog-page {
    width: 100%;
    max-width: 1380px;
    min-width: 0;
    margin: 0 auto;
    padding: 4px 0 32px;
    font-family: inherit;
    color: #0F172A;
    box-sizing: border-box;
}

/* Header */
.catalog-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 22px;
    flex-wrap: wrap;
    gap: 16px;
}
.title-row {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 3px;
}
.page-title {
    font-size: 22px;
    font-weight: 800;
    color: #0F172A;
    letter-spacing: -0.02em;
    margin: 0;
}
.count-pill {
    background: #FFF7ED;
    color: #EA580C;
    border: 1px solid #FFEDD5;
    font-size: 11.5px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 9999px;
}
.page-subtitle {
    font-size: 13px;
    color: #64748B;
    margin: 0;
}
.header-buttons {
    display: flex;
    align-items: center;
    gap: 10px;
}
.btn-storefront {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 14px;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    color: #475569;
    text-decoration: none;
    transition: all 0.15s ease;
}
.btn-storefront:hover {
    background: #F8FAFC;
    color: #0F172A;
    border-color: #CBD5E1;
}
.btn-create {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8.5px 16px;
    background: #F97316;
    background: linear-gradient(135deg, #F97316 0%, #EA580C 100%);
    color: #FFFFFF;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.15s ease;
    box-shadow: 0 2px 6px rgba(249, 115, 22, 0.25);
}
.btn-create:hover {
    background: #EA580C;
    box-shadow: 0 4px 12px rgba(249, 115, 22, 0.35);
}
.btn-warning {
    background: #D97706 !important;
}
.btn-warning:hover {
    background: #B45309 !important;
}

/* Alerts */
.alert {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 11px 16px;
    border-radius: 8px;
    font-size: 13px;
    margin-bottom: 18px;
}
.alert-success {
    background: #ECFDF5;
    border: 1px solid #A7F3D0;
    color: #065F46;
}
.alert-error {
    background: #FEF2F2;
    border: 1px solid #FECACA;
    color: #991B1B;
}
.alert-warning {
    background: #FFFBEB;
    border: 1px solid #FDE68A;
    color: #92400E;
}

/* Capacity Banner */
.capacity-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    padding: 14px 18px;
    margin-bottom: 18px;
}
.capacity-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
    flex-wrap: wrap;
    gap: 8px;
}
.capacity-left {
    display: flex;
    align-items: center;
    gap: 6px;
}
.capacity-icon {
    font-size: 14px;
}
.capacity-title {
    font-size: 13px;
    font-weight: 600;
    color: #0F172A;
}
.capacity-right {
    display: flex;
    align-items: center;
    gap: 10px;
}
.capacity-count {
    font-size: 12.5px;
    font-weight: 700;
    color: #0F172A;
}
.capacity-pill {
    font-size: 10.5px;
    font-weight: 700;
    padding: 2px 7px;
    border-radius: 9999px;
    letter-spacing: 0.03em;
}
.pill-success {
    background: #ECFDF5;
    color: #059669;
    border: 1px solid #A7F3D0;
}
.pill-danger {
    background: #FEF2F2;
    color: #DC2626;
    border: 1px solid #FECACA;
}
.capacity-bar-track {
    width: 100%;
    height: 6px;
    background: #F1F5F9;
    border-radius: 9999px;
    overflow: hidden;
}
.capacity-bar-fill {
    height: 100%;
    border-radius: 9999px;
    transition: width 0.3s ease;
}

/* Filter Card */
.filter-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 14px 18px;
    margin-bottom: 20px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
}
.filter-form {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}
.filter-search-box {
    flex: 2;
    min-width: 220px;
    position: relative;
    display: flex;
    align-items: center;
}
.filter-search-box svg {
    position: absolute;
    left: 12px;
    pointer-events: none;
}
.filter-search-box input {
    width: 100%;
    height: 40px;
    padding: 0 36px 0 36px;
    border: 1.5px solid #CBD5E1;
    border-radius: 9px;
    font-size: 13.5px;
    color: #0F172A;
    background: #FFFFFF;
    outline: none;
    transition: all 0.15s ease;
    box-sizing: border-box;
}
.filter-search-box input:focus {
    border-color: #F97316;
    box-shadow: 0 0 0 3.5px rgba(249, 115, 22, 0.15);
}
.search-clear-btn {
    position: absolute;
    right: 9px;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: #E2E8F0;
    color: #64748B;
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    line-height: 1;
    cursor: pointer;
    transition: all 0.12s ease;
    padding: 0;
}
.search-clear-btn:hover {
    background: #CBD5E1;
    color: #0F172A;
}
.search-live-indicator {
    position: absolute;
    right: 32px;
    width: 12px;
    height: 12px;
    border: 2px solid #FFEDD5;
    border-top-color: #F97316;
    border-radius: 50%;
    animation: liveSearchSpin 0.6s linear infinite;
}
@keyframes liveSearchSpin {
    to { transform: rotate(360deg); }
}
#products-table-container {
    transition: opacity 0.15s ease;
}

/* Premium Filter Dropdowns */
.filter-select {
    flex: 1;
    min-width: 130px;
    height: 40px;
    padding: 0 32px 0 13px;
    border: 1.5px solid #CBD5E1;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 550;
    color: #1E293B;
    background-color: #FFFFFF;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%2364748B' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 11px center;
    background-size: 13px 13px;
    outline: none;
    cursor: pointer;
    appearance: none;
    -webkit-appearance: none;
    transition: all 0.18s cubic-bezier(0.16, 1, 0.3, 1);
    box-sizing: border-box;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
}

.filter-select:hover {
    border-color: #94A3B8;
    background-color: #F8FAFC;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%230F172A' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    box-shadow: 0 2px 5px rgba(15, 23, 42, 0.05);
}

.filter-select:focus {
    border-color: #F97316;
    background-color: #FFFFFF;
    box-shadow: 0 0 0 3.5px rgba(249, 115, 22, 0.16);
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%23EA580C' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
}

/* Active Highlight when filter is selected */
.filter-select.filter-active,
.filter-select:has(option:checked:not([value=""])) {
    border-color: #FDBA74 !important;
    background-color: #FFF7ED !important;
    color: #C2410C !important;
    font-weight: 700 !important;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%23EA580C' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E") !important;
    box-shadow: 0 1px 3px rgba(234, 88, 12, 0.12) !important;
}

.filter-select.filter-active:hover,
.filter-select:has(option:checked:not([value=""])):hover {
    border-color: #FB923C !important;
    background-color: #FFEDD5 !important;
    box-shadow: 0 2px 6px rgba(234, 88, 12, 0.18) !important;
}

.filter-select option {
    font-weight: 500;
    color: #0F172A;
    background-color: #FFFFFF;
    padding: 8px 12px;
}
.filter-select option:checked {
    font-weight: 700;
    color: #EA580C;
    background-color: #FFF7ED;
}

.select-narrow {
    min-width: 115px;
}
.btn-filter {
    padding: 7.5px 16px;
    background: #FFFFFF;
    border: 1px solid #CBD5E1;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
    color: #334155;
    cursor: pointer;
    transition: all 0.15s;
}
.btn-filter:hover {
    background: #F8FAFC;
    color: #0F172A;
    border-color: #94A3B8;
}
.btn-reset {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 40px;
    padding: 0 16px;
    background: #FFFFFF;
    color: #334155;
    border: 1.5px solid #CBD5E1;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    transition: all 0.15s ease;
    white-space: nowrap;
    box-sizing: border-box;
}
.btn-reset:hover {
    background: #F8FAFC;
    border-color: #94A3B8;
    color: #0F172A;
    box-shadow: 0 2px 5px rgba(15, 23, 42, 0.06);
}

/* Products Table */
.table-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    overflow: hidden;
    width: 100%;
    max-width: 100%;
    min-width: 0;
    box-sizing: border-box;
}
.table-wrap {
    overflow-x: auto;
    overflow-y: hidden;
    width: 100%;
    max-width: 100%;
    min-width: 0;
    -webkit-overflow-scrolling: touch;
    touch-action: pan-x pan-y;
    overscroll-behavior-x: contain;
    box-sizing: border-box;
}
.product-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
    text-align: left;
}
.product-table thead {
    background: #F8FAFC;
    border-bottom: 1px solid #E2E8F0;
}
.product-table th {
    padding: 12px 14px;
    font-size: 11px;
    font-weight: 700;
    color: #64748B;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    white-space: nowrap;
}
.product-table tbody tr {
    border-bottom: 1px solid #F1F5F9;
    transition: background 0.12s ease;
}
.product-table tbody tr:hover {
    background: #F8FAFC;
}
.product-table tbody tr:last-child {
    border-bottom: none;
}
.product-table td {
    padding: 12px 14px;
    vertical-align: middle;
}

/* Product Column */
.product-col {
    display: flex;
    align-items: center;
    gap: 12px;
}
.thumb-container {
    width: 44px;
    height: 44px;
    border-radius: 8px;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.thumb-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.thumb-fallback {
    font-size: 18px;
    opacity: 0.7;
}
.product-details {
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.product-name {
    font-weight: 600;
    color: #0F172A;
    font-size: 13.5px;
    text-decoration: none;
    line-height: 1.3;
    transition: color 0.15s;
}
.product-name:hover {
    color: #EA580C;
}
.product-sub {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 11px;
    color: #64748B;
}
.sku-tag {
    font-family: monospace;
}
.tag-feat,
.tag-best,
.tag-new {
    display: inline-flex;
    align-items: center;
    font-size: 10px;
    font-weight: 700;
    padding: 1.5px 7px;
    border-radius: 9999px;
    line-height: 1.3;
    letter-spacing: 0.01em;
}
.tag-feat {
    background: #EFF6FF !important;
    color: #2563EB !important;
    border: 1px solid #DBEAFE !important;
}
.tag-best {
    background: #DCFCE7 !important;
    color: #15803D !important;
    border: 1px solid #BBF7D0 !important;
}
.tag-new {
    background: #F3E8FF !important;
    color: #9333EA !important;
    border: 1px solid #E9D5FF !important;
}

/* Category & Brand Column */
.cat-brand-col {
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.cat-name {
    font-weight: 500;
    color: #0F172A;
    font-size: 12.5px;
}
.brand-name {
    font-size: 11.5px;
    color: #64748B;
}

/* Price Column */
.price-col {
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.price-sale {
    display: flex;
    align-items: center;
    gap: 4px;
    font-weight: 700;
    color: #059669;
    font-size: 13.5px;
}
.discount-badge {
    background: #FFF7ED !important;
    color: #EA580C !important;
    border: 1px solid #FFEDD5 !important;
    font-size: 10px;
    font-weight: 700;
    padding: 1.5px 5px;
    border-radius: 4px;
}
.price-old {
    font-size: 11px;
    color: #94A3B8;
    text-decoration: line-through;
}
.price-regular {
    font-weight: 600;
    color: #0F172A;
    font-size: 13.5px;
}

/* Stock Pill */
.stock-pill {
    display: inline-block;
    font-size: 11.5px;
    font-weight: 600;
    padding: 3px 9px;
    border-radius: 6px;
}
.stock-ok {
    background: #ECFDF5;
    color: #065F46;
}
.stock-low {
    background: #FFFBEB;
    color: #92400E;
}
.stock-out {
    background: #FEF2F2;
    color: #991B1B;
}

/* Status Pill */
.status-pill {
    display: inline-block;
    font-size: 11px;
    font-weight: 600;
    padding: 3px 9px;
    border-radius: 9999px;
}
.status-pub {
    background: #ECFDF5;
    color: #065F46;
}
.status-draft {
    background: #F1F5F9;
    color: #475569;
}
.status-hidden {
    background: #FFFBEB;
    color: #92400E;
}
.status-out {
    background: #FEF2F2;
    color: #991B1B;
}
.status-archived {
    background: #F8FAFC;
    color: #94A3B8;
    border: 1px solid #E2E8F0;
}

/* Actions Group */
.actions-group {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.btn-act {
    width: 32px;
    height: 32px;
    padding: 0;
    border-radius: 7px;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    color: #475569;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    transition: all 0.15s cubic-bezier(0.16, 1, 0.3, 1);
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
}
.btn-act svg {
    flex-shrink: 0;
    transition: transform 0.15s ease;
}
.btn-act:hover {
    transform: translateY(-1px);
    box-shadow: 0 3px 8px rgba(15, 23, 42, 0.08);
}
.btn-act:hover svg {
    transform: scale(1.08);
}

/* Status Toggle Button */
.btn-act-toggle.is-published {
    color: #059669;
    border-color: #D1FAE5;
    background: #F0FDF4;
}
.btn-act-toggle.is-published:hover {
    background: #059669;
    border-color: #059669;
    color: #FFFFFF;
}
.btn-act-toggle.is-draft {
    color: #D97706;
    background: #FFFBEB;
    border-color: #FDE68A;
}
.btn-act-toggle.is-draft:hover {
    background: #D97706;
    border-color: #D97706;
    color: #FFFFFF;
}

/* Featured Checkbox Action Button */
.btn-act-featured.is-featured {
    color: #2563EB;
    border-color: #BFDBFE;
    background: #EFF6FF;
}
.btn-act-featured.is-featured:hover {
    background: #2563EB;
    border-color: #2563EB;
    color: #FFFFFF;
}
.btn-act-featured.not-featured {
    color: #94A3B8;
    background: #F8FAFC;
    border-color: #E2E8F0;
}
.btn-act-featured.not-featured:hover {
    background: #2563EB;
    border-color: #2563EB;
    color: #FFFFFF;
}

/* Edit Button */
.btn-act-edit {
    color: #EA580C;
    border-color: #FFEDD5;
    background: #FFF7ED;
}
.btn-act-edit:hover {
    background: #EA580C;
    border-color: #EA580C;
    color: #FFFFFF;
}

/* Archive / Delete Button */
.btn-act-del {
    color: #EF4444;
    border-color: #FEE2E2;
    background: #FEF2F2;
}
.btn-act-del:hover {
    background: #EF4444;
    border-color: #EF4444;
    color: #FFFFFF;
}

/* Empty State (Orders Page Style) */
.empty-state-cell {
    padding: 60px 20px !important;
    text-align: center;
}
.empty-layout {
    display: flex;
    flex-direction: column;
    align-items: center;
    max-width: 360px;
    margin: 0 auto;
}
.empty-icon-circle {
    width: 58px;
    height: 58px;
    border-radius: 50%;
    background: #F1F5F9;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 14px;
}
.empty-heading {
    font-size: 16px;
    font-weight: 700;
    color: #0F172A;
    margin-bottom: 6px;
}
.empty-subtext {
    font-size: 13px;
    color: #64748B;
    line-height: 1.5;
    margin-bottom: 0;
}

/* Pagination Footer */
.pagination-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 18px;
    border-top: 1px solid #E2E8F0;
    background: #FFFFFF;
    font-size: 12.5px;
    color: #64748B;
    flex-wrap: wrap;
    gap: 10px;
}
.pagination-links {
    display: flex;
    align-items: center;
    gap: 4px;
}
.pg-link, .pg-num {
    padding: 5px 9px;
    border-radius: 5px;
    border: 1px solid #E2E8F0;
    background: #FFFFFF;
    color: #475569;
    text-decoration: none;
    font-size: 12px;
    font-weight: 500;
    transition: all 0.12s;
}
.pg-link:hover, .pg-num:hover:not(.pg-active) {
    background: #F8FAFC;
    color: #0F172A;
}
.pg-active {
    background: #F97316 !important;
    border-color: #EA580C !important;
    color: #FFFFFF !important;
}
.pg-dots {
    padding: 0 4px;
    color: #94A3B8;
}

/* Mobile Table Scroll Hint */
.mobile-table-scroll-hint {
    display: none;
    align-items: center;
    justify-content: center;
    gap: 7px;
    font-size: 11.5px;
    font-weight: 600;
    color: #EA580C;
    background: #FFF7ED;
    border-bottom: 1px solid #FFEDD5;
    padding: 8px 12px;
    text-align: center;
    line-height: 1.3;
}

/* Custom Sleek Scrollbar for Touch Devices */
.table-wrap {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    width: 100%;
}
.table-wrap::-webkit-scrollbar {
    height: 6px;
}
.table-wrap::-webkit-scrollbar-track {
    background: #F1F5F9;
}
.table-wrap::-webkit-scrollbar-thumb {
    background: #CBD5E1;
    border-radius: 9999px;
}
.table-wrap::-webkit-scrollbar-thumb:hover {
    background: #94A3B8;
}

/* ==========================================================================
   TABLET RESPONSIVENESS (<= 1024px)
   ========================================================================== */
@media (max-width: 1024px) {
    .catalog-page {
        padding: 4px 6px 32px;
    }
    .btn-storefront {
        display: none !important;
    }
    .header-buttons {
        gap: 8px;
    }
    .btn-create {
        padding: 9px 16px;
        min-height: 42px;
        font-size: 13px;
    }
    .capacity-card {
        padding: 14px 16px;
        border-radius: 12px;
    }
    .filter-card {
        padding: 14px 16px;
        border-radius: 12px;
    }
    .filter-form {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1fr 1fr auto;
        gap: 8px;
        align-items: center;
    }
    .filter-search-box {
        min-width: 0;
    }
    .filter-select {
        min-width: 0;
        width: 100%;
        padding: 8px 10px;
    }
    .product-table {
        min-width: 760px;
    }
    .product-table th,
    .product-table td {
        padding: 10px 10px;
    }
    .actions-group .btn-act {
        width: 34px;
        height: 34px;
    }
}

/* ==========================================================================
   MOBILE PHABLET & STANDARD MOBILE (<= 768px)
   ========================================================================== */
@media (max-width: 768px) {
    .catalog-page {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        overflow-x: hidden !important;
        box-sizing: border-box !important;
    }
    .table-card {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        overflow: hidden !important;
        box-sizing: border-box !important;
    }
    .table-wrap {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        overflow-x: auto !important;
        overflow-y: hidden !important;
        -webkit-overflow-scrolling: touch !important;
        touch-action: pan-x pan-y !important;
        overscroll-behavior-x: contain !important;
        display: block !important;
    }
    .catalog-header {
        flex-direction: column;
        align-items: stretch;
        gap: 14px;
        margin-bottom: 16px;
    }
    .title-row {
        justify-content: space-between;
    }
    .page-title {
        font-size: 20px;
    }
    .header-buttons {
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .btn-storefront {
        display: none !important;
    }
    .btn-create {
        width: 100%;
        justify-content: center;
        min-height: 44px;
        font-size: 14px;
        border-radius: 10px;
        box-shadow: 0 3px 10px rgba(249, 115, 22, 0.28);
    }
    .capacity-card {
        padding: 12px 14px;
        border-radius: 10px;
        margin-bottom: 14px;
    }
    .capacity-header {
        flex-direction: column;
        align-items: stretch;
        gap: 8px;
    }
    .capacity-left {
        justify-content: space-between;
        width: 100%;
    }
    .capacity-right {
        width: 100%;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .capacity-count {
        font-size: 12px;
    }
    .capacity-pill {
        font-size: 10px;
        padding: 2.5px 8px;
    }
    .filter-card {
        padding: 12px 12px;
        border-radius: 10px;
        margin-bottom: 14px;
    }
    .filter-form {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        width: 100%;
    }
    .filter-search-box {
        grid-column: 1 / -1;
        width: 100%;
        min-width: 0;
    }
    .filter-search-box input {
        height: 42px;
        font-size: 14px;
        padding-left: 34px;
        border-radius: 8px;
    }
    .filter-select {
        width: 100%;
        min-width: 0;
        height: 42px;
        font-size: 13.5px;
        border-radius: 9px;
        box-sizing: border-box;
        padding: 0 32px 0 12px;
    }
    .btn-reset {
        grid-column: 1 / -1;
        width: 100%;
        height: 40px;
        border-radius: 9px;
        font-size: 13.5px;
        font-weight: 600;
        justify-content: center;
    }
    .mobile-table-scroll-hint {
        display: flex;
    }
    .product-table {
        min-width: 720px;
    }
    .product-table th {
        padding: 10px 10px;
        font-size: 10.5px;
    }
    .product-table td {
        padding: 10px 10px;
    }
    .product-col {
        gap: 10px;
    }
    .thumb-container {
        width: 40px;
        height: 40px;
        border-radius: 7px;
    }
    .product-name {
        font-size: 13px;
        max-width: 200px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .cat-brand-col {
        max-width: 130px;
    }
    .cat-name {
        font-size: 12px;
    }
    .brand-name {
        font-size: 11px;
    }
    .actions-group {
        gap: 6px;
    }
    .actions-group .btn-act {
        width: 36px;
        height: 36px;
        border-radius: 8px;
    }
    .actions-group .btn-act svg {
        width: 14px;
        height: 14px;
    }
    .pagination-footer {
        flex-direction: column;
        align-items: center;
        gap: 12px;
        padding: 14px 12px;
        text-align: center;
    }
    .pagination-links {
        flex-wrap: wrap;
        justify-content: center;
        gap: 5px;
    }
    .pg-link, .pg-num {
        padding: 6px 12px;
        min-height: 38px;
        min-width: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12.5px;
        border-radius: 6px;
    }
}

/* ==========================================================================
   COMPACT MOBILE (<= 480px)
   ========================================================================== */
@media (max-width: 480px) {
    .catalog-page {
        padding: 2px 0 24px;
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
    }
    .table-card {
        border-radius: 8px;
    }
    .page-title {
        font-size: 18px !important;
    }
    .page-subtitle {
        font-size: 12px;
    }
    .count-pill {
        font-size: 10.5px;
        padding: 1.5px 7px;
    }
    .filter-search-box input {
        font-size: 16px !important; /* Prevents iOS auto-zoom lock */
    }
    .filter-form {
        grid-template-columns: 1fr;
        gap: 7px;
    }
    .capacity-right {
        flex-direction: column;
        align-items: flex-start;
        gap: 4px;
    }
    .product-table {
        min-width: 680px;
    }
    .actions-group .btn-act {
        width: 36px;
        height: 36px;
    }
    .pagination-text {
        font-size: 11.5px;
    }
}
</style>

<script>
(function() {
    var filterForm = document.getElementById('products-filter-form');
    if (!filterForm) return;

    var searchInput = document.getElementById('product-search-input');
    var clearBtn = document.getElementById('search-clear-btn');
    var liveIndicator = document.getElementById('search-live-indicator');
    var tableContainer = document.getElementById('products-table-container');
    var countPill = document.querySelector('.count-pill');
    var capacityRight = document.querySelector('.capacity-right');
    var resetBtn = document.getElementById('btn-reset-filters');

    var searchTimer = null;
    var abortCtrl = null;

    function updateClearButton() {
        if (clearBtn && searchInput) {
            clearBtn.style.display = searchInput.value.trim().length > 0 ? 'flex' : 'none';
        }
    }

    function performLiveFilter(targetUrl) {
        if (!targetUrl) {
            var params = new URLSearchParams(new FormData(filterForm));
            var cleanParams = new URLSearchParams();
            for (var pair of params.entries()) {
                if (pair[1] !== null && pair[1].trim() !== '') {
                    cleanParams.append(pair[0], pair[1].trim());
                }
            }
            targetUrl = window.location.pathname + (cleanParams.toString() ? '?' + cleanParams.toString() : '');
        }

        if (abortCtrl) {
            abortCtrl.abort();
        }
        abortCtrl = new AbortController();

        if (liveIndicator) liveIndicator.style.display = 'inline-block';
        if (tableContainer) tableContainer.style.opacity = '0.55';

        fetch(targetUrl, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            signal: abortCtrl.signal
        })
        .then(function(res) {
            if (!res.ok) throw new Error('Network error');
            return res.text();
        })
        .then(function(html) {
            var parser = new DOMParser();
            var doc = parser.parseFromString(html, 'text/html');

            // 1. Update Table Container
            var newTable = doc.getElementById('products-table-container') || doc.querySelector('.table-card');
            if (newTable && tableContainer) {
                tableContainer.innerHTML = newTable.innerHTML;
            }

            // 2. Update Count Pill
            var newCount = doc.querySelector('.count-pill');
            if (newCount && countPill) {
                countPill.innerHTML = newCount.innerHTML;
            }

            // 3. Update Capacity Banner
            var newCap = doc.querySelector('.capacity-right');
            if (newCap && capacityRight) {
                capacityRight.innerHTML = newCap.innerHTML;
            }

            // 4. Update Reset button visibility
            var hasFilters = false;
            var formData = new FormData(filterForm);
            for (var val of formData.values()) {
                if (val && val.trim()) { hasFilters = true; break; }
            }
            if (resetBtn) {
                resetBtn.style.display = hasFilters ? 'inline-block' : 'none';
            }

            // 5. Update browser URL history seamlessly without reload
            window.history.replaceState({}, '', targetUrl);
        })
        .catch(function(err) {
            if (err.name !== 'AbortError') {
                console.error('Filter error:', err);
            }
        })
        .finally(function() {
            if (liveIndicator) liveIndicator.style.display = 'none';
            if (tableContainer) tableContainer.style.opacity = '1';
        });
    }

    // Prevent ANY default form submission from reloading the page
    filterForm.addEventListener('submit', function(e) {
        e.preventDefault();
        e.stopPropagation();
        if (searchTimer) clearTimeout(searchTimer);
        performLiveFilter();
    });

    // Input listener with debounce (typing never reloads the page, cursor never lost)
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            updateClearButton();
            if (searchTimer) clearTimeout(searchTimer);
            searchTimer = setTimeout(function() {
                performLiveFilter();
            }, 260);
        });

        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                e.stopPropagation();
                if (searchTimer) clearTimeout(searchTimer);
                performLiveFilter();
            }
        });
    }

    // Dropdown filters (Category, Brand, Status, Stock)
    var selects = filterForm.querySelectorAll('select');
    selects.forEach(function(sel) {
        sel.addEventListener('change', function(e) {
            if (e) {
                e.preventDefault();
                e.stopPropagation();
            }
            sel.classList.toggle('filter-active', Boolean(sel.value));
            if (searchTimer) clearTimeout(searchTimer);
            performLiveFilter();
        });
    });

    // Clear search button
    if (clearBtn) {
        clearBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            if (searchInput) {
                searchInput.value = '';
                searchInput.focus();
                updateClearButton();
                performLiveFilter();
            }
        });
    }

    // Reset all filters button
    if (resetBtn) {
        resetBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            filterForm.reset();
            if (searchInput) searchInput.value = '';
            selects.forEach(function(s) { 
                s.selectedIndex = 0; 
                s.classList.remove('filter-active');
            });
            updateClearButton();
            performLiveFilter(window.location.pathname);
        });
    }

    // Intercept clicks inside table (pagination links & clear filter button)
    if (tableContainer) {
        tableContainer.addEventListener('click', function(e) {
            var link = e.target.closest('a.pg-link, a.pg-num, a.btn-clear-filter');
            if (link && link.href) {
                e.preventDefault();
                e.stopPropagation();
                performLiveFilter(link.href);
            }
        });

        // Intercept submit on Featured Checkbox toggle buttons for instant AJAX feedback
        tableContainer.addEventListener('submit', function(e) {
            var form = e.target.closest('form.form-toggle-featured');
            if (!form) return;
            e.preventDefault();

            var btn = form.querySelector('.btn-act-featured');
            if (!btn || btn.disabled) return;
            btn.disabled = true;

            var currentIsFeatured = parseInt(btn.getAttribute('data-featured') || '0', 10);
            var nextVal = currentIsFeatured === 1 ? 0 : 1;

            var formData = new FormData(form);
            formData.append('is_featured', nextVal);

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(function(res) { return res.json(); })
            .then(function(data) {
                if (data && data.success) {
                    var isFeatured = parseInt(data.is_featured, 10) === 1;
                    btn.setAttribute('data-featured', isFeatured ? '1' : '0');
                    if (isFeatured) {
                        btn.className = 'btn-act btn-act-featured is-featured';
                        btn.setAttribute('data-tooltip', 'Featured on Storefront (Click to unfeature)');
                        btn.setAttribute('aria-label', 'Featured on Storefront');
                        btn.innerHTML = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="4" fill="currentColor" fill-opacity="0.18"></rect><polyline points="9 11.5 11.5 14 16 8.5"></polyline></svg>';
                    } else {
                        btn.className = 'btn-act btn-act-featured not-featured';
                        btn.setAttribute('data-tooltip', 'Mark as Featured (Add to Featured Products)');
                        btn.setAttribute('aria-label', 'Mark as Featured');
                        btn.innerHTML = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="4"></rect></svg>';
                    }
                    if (typeof window.showToast === 'function') {
                        window.showToast(data.message || (isFeatured ? 'Product marked as Featured.' : 'Product unfeatured.'), 'success');
                    }
                } else {
                    if (typeof window.showToast === 'function') {
                        window.showToast((data && data.message) ? data.message : 'Failed to update featured status.', 'error');
                    }
                }
            })
            .catch(function() {
                form.submit();
            })
            .finally(function() {
                btn.disabled = false;
            });
        });
    }
})();
</script>
