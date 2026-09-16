<?php
    /**
     * Storefront Shop & Category Page View (Step 16)
     * 
     * @var array<\App\Models\Product> $products
     * @var int $totalProducts
     * @var int $page
     * @var int $perPage
     * @var int $totalPages
     * @var \App\Models\Category|null $currentCategory
     * @var array<\App\Models\Category> $subcategories
     * @var array<\App\Models\Category> $categoriesTree
     * @var array<\App\Models\Brand> $allBrands
     * @var array $priceRange
     * @var array $filterableSpecs
     * @var array $activeFilters
     * @var array $breadcrumbs
     * @var array $selectedBrands
     * @var float|null $minPrice
     * @var float|null $maxPrice
     * @var float|null $rating
     * @var string|null $availability
     * @var bool $discount
     * @var string $sort
     * @var string $viewMode
     * @var string $search
     * @var array $specs
     * @var \App\Core\Request $request
     */

    $baseQuery = $request->query();
    unset($baseQuery['page']); // Reset page on filter changes

    $buildFilterUrl = function(array $overrides = [], array $drops = []) use ($baseQuery): string {
        $params = $baseQuery;
        foreach ($drops as $d) {
            unset($params[$d]);
        }
        foreach ($overrides as $k => $v) {
            if ($v === null || $v === '') {
                unset($params[$k]);
            } else {
                $params[$k] = $v;
            }
        }
        $q = http_build_query($params);
        return '/products' . ($q !== '' ? '?' . $q : '');
    };
?>

<div class="container" style="padding-top: 24px; padding-bottom: 64px;">
    
    <!-- 1. Breadcrumbs Navigation -->
    <div style="margin-bottom: 20px;">
        <?php require ROOT_PATH . '/resources/views/components/breadcrumbs.php'; ?>
    </div>

    <!-- 2. Category Hero Banner (If on Category Page) -->
    <?php if ($currentCategory): ?>
        <div class="category-banner-card">
            <div style="max-width: 680px;">
                <div style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 12px; border-radius: var(--radius-pill); background: rgba(37, 99, 235, 0.15); border: 1px solid rgba(59, 130, 246, 0.3); color: #93C5FD; font-size: 11px; font-weight: 700; text-transform: uppercase; margin-bottom: 12px; letter-spacing: 0.05em;">
                    ⚡ Category Overview
                </div>
                <h1 style="font-size: 32px; font-weight: 900; color: #FFF; margin-bottom: 10px; letter-spacing: -0.03em;">
                    <?= \App\Core\View::e($currentCategory->name) ?>
                </h1>
                <p style="font-size: 15px; color: var(--text-secondary); line-height: 1.6; margin: 0;">
                    <?= \App\Core\View::e($currentCategory->description ?? "Discover high-performance {$currentCategory->name} curated for professionals and enthusiasts.") ?>
                </p>

                <!-- Subcategory Chips -->
                <?php if (!empty($subcategories)): ?>
                    <div class="subcategory-pills">
                        <span style="font-size: 12px; color: var(--text-muted); align-self: center; font-weight: 600;">Subcategories:</span>
                        <?php foreach ($subcategories as $sub): ?>
                            <a href="<?= url('/category/' . \App\Core\View::e($currentCategory->slug) . '/' . \App\Core\View::e($sub->slug)) ?>" class="subcategory-pill">
                                <span><?= \App\Core\View::e($sub->name) ?></span>
                                <span style="font-size: 10px; opacity: 0.7;">(<?= (int) ($sub->product_count ?? 0) ?>)</span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php else: ?>
        <div style="margin-bottom: 32px;">
            <h1 style="font-size: 32px; font-weight: 900; color: #FFF; margin-bottom: 8px; letter-spacing: -0.03em;">
                <?php if ($search !== ''): ?>
                    Search results for <span style="color: var(--accent-primary);">“<?= \App\Core\View::e($search) ?>”</span>
                <?php else: ?>
                    Flagship Hardware Catalog
                <?php endif; ?>
            </h1>
            <p style="font-size: 15px; color: var(--text-secondary);">
                <?php if ($search !== ''): ?>
                    Showing <strong><?= $totalProducts ?></strong> products matching your search criteria.
                <?php else: ?>
                    Discover tier-one technology built for extreme workloads, computing, and acoustic precision.
                <?php endif; ?>
            </p>
        </div>
    <?php endif; ?>

    <!-- 3. Main Shop 2-Column Layout -->
    <div class="shop-layout">
        
        <!-- LEFT SIDEBAR: FILTERS -->
        <aside class="shop-sidebar">
            <div class="filter-card-head">
                <span style="font-size: 15px; font-weight: 800; color: #FFF; display: flex; align-items: center; gap: 8px;">
                    <span>⚙️</span> Filters
                </span>
                <?php if (!empty($activeFilters)): ?>
                    <a href="<?= url($currentCategory ? '/category/' . \App\Core\View::e($currentCategory->slug) : '/products') ?>" class="clear-all-link">
                        Clear All
                    </a>
                <?php endif; ?>
            </div>

            <form action="<?= url($currentCategory ? '/category/' . \App\Core\View::e($currentCategory->slug) : '/products') ?>" method="GET" id="filter-form">
                <?php if ($search !== ''): ?>
                    <input type="hidden" name="q" value="<?= \App\Core\View::e($search) ?>">
                <?php endif; ?>
                <input type="hidden" name="sort" value="<?= \App\Core\View::e($sort) ?>">
                <input type="hidden" name="view" value="<?= \App\Core\View::e($viewMode) ?>">

                <!-- Filter: Category Tree -->
                <div class="filter-group">
                    <div class="filter-group-title">
                        <span>Categories</span>
                    </div>
                    <ul class="filter-options-list">
                        <li>
                            <a href="<?= url('/products') ?>" class="category-tree-link <?= empty($currentCategory) && empty($request->query('category')) ? 'active' : '' ?>">
                                <span>All Products</span>
                                <span class="filter-item-count"><?= $totalProducts ?></span>
                            </a>
                        </li>
                        <?php foreach ($categoriesTree as $cat): ?>
                            <?php $isCatActive = ($currentCategory && $currentCategory->id === $cat->id) || ($request->query('category') === $cat->slug); ?>
                            <li>
                                <a href="<?= url('/category/' . \App\Core\View::e($cat->slug)) ?>" class="category-tree-link <?= $isCatActive ? 'active' : '' ?>">
                                    <span><?= \App\Core\View::e($cat->name) ?></span>
                                    <span class="filter-item-count"><?= (int) ($cat->product_count ?? 0) ?></span>
                                </a>
                                <?php if (!empty($cat->children)): ?>
                                    <ul class="category-sub-tree">
                                        <?php foreach ($cat->children as $child): ?>
                                            <?php $isSubActive = ($currentCategory && $currentCategory->id === $child->id) || ($request->query('category') === $child->slug); ?>
                                            <li>
                                                <a href="<?= url('/category/' . \App\Core\View::e($child->slug)) ?>" class="category-tree-link <?= $isSubActive ? 'active' : '' ?>" style="font-size: 12px;">
                                                    <span><?= \App\Core\View::e($child->name) ?></span>
                                                    <span class="filter-item-count"><?= (int) ($child->product_count ?? 0) ?></span>
                                                </a>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Filter: Brands -->
                <div class="filter-group">
                    <div class="filter-group-title">
                        <span>Brand</span>
                    </div>
                    <ul class="filter-options-list">
                        <?php foreach ($allBrands as $brand): ?>
                            <?php $isBrandChecked = in_array($brand->slug, $selectedBrands, true); ?>
                            <li>
                                <label class="filter-item-label">
                                    <div class="filter-item-left">
                                        <input 
                                            type="checkbox" 
                                            name="brands[]" 
                                            value="<?= \App\Core\View::e($brand->slug) ?>"
                                            <?= $isBrandChecked ? 'checked' : '' ?>
                                            onchange="document.getElementById('filter-form').submit();"
                                        >
                                        <span><?= \App\Core\View::e($brand->name) ?></span>
                                    </div>
                                    <span class="filter-item-count"><?= (int) ($brand->product_count ?? 0) ?></span>
                                </label>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Filter: Price Range -->
                <div class="filter-group">
                    <div class="filter-group-title">
                        <span>Price (BDT ৳)</span>
                    </div>
                    <div class="price-inputs-row">
                        <input 
                            type="number" 
                            name="min_price" 
                            placeholder="Min" 
                            value="<?= $minPrice !== null ? (int) $minPrice : '' ?>" 
                            class="form-input"
                        >
                        <span class="price-divider">—</span>
                        <input 
                            type="number" 
                            name="max_price" 
                            placeholder="Max" 
                            value="<?= $maxPrice !== null ? (int) $maxPrice : '' ?>" 
                            class="form-input"
                        >
                        <button type="submit" class="btn btn-secondary btn-sm" style="padding: 0 12px; height: 36px;">
                            Go
                        </button>
                    </div>

                    <!-- Quick Price Brackets -->
                    <div class="quick-price-chips">
                        <a href="<?= $buildFilterUrl(['min_price' => null, 'max_price' => 25000]) ?>" class="quick-price-chip <?= $maxPrice == 25000 && $minPrice === null ? 'active' : '' ?>">
                            &lt; ৳25K
                        </a>
                        <a href="<?= $buildFilterUrl(['min_price' => 25000, 'max_price' => 50000]) ?>" class="quick-price-chip <?= $minPrice == 25000 && $maxPrice == 50000 ? 'active' : '' ?>">
                            ৳25K - ৳50K
                        </a>
                        <a href="<?= $buildFilterUrl(['min_price' => 50000, 'max_price' => 150000]) ?>" class="quick-price-chip <?= $minPrice == 50000 && $maxPrice == 150000 ? 'active' : '' ?>">
                            ৳50K - ৳150K
                        </a>
                        <a href="<?= $buildFilterUrl(['min_price' => 150000, 'max_price' => null]) ?>" class="quick-price-chip <?= $minPrice == 150000 && $maxPrice === null ? 'active' : '' ?>">
                            &gt; ৳150K
                        </a>
                    </div>
                </div>

                <!-- Filter: Customer Rating -->
                <div class="filter-group">
                    <div class="filter-group-title">
                        <span>Customer Rating</span>
                    </div>
                    <ul class="filter-options-list">
                        <li>
                            <label class="filter-item-label">
                                <div class="filter-item-left">
                                    <input 
                                        type="radio" 
                                        name="rating" 
                                        value="4.5" 
                                        <?= $rating == 4.5 ? 'checked' : '' ?>
                                        onchange="document.getElementById('filter-form').submit();"
                                    >
                                    <span style="color: #F59E0B; letter-spacing: 1px;">★★★★★</span>
                                    <span>4.5 &amp; above</span>
                                </div>
                            </label>
                        </li>
                        <li>
                            <label class="filter-item-label">
                                <div class="filter-item-left">
                                    <input 
                                        type="radio" 
                                        name="rating" 
                                        value="4.0" 
                                        <?= $rating == 4.0 ? 'checked' : '' ?>
                                        onchange="document.getElementById('filter-form').submit();"
                                    >
                                    <span style="color: #F59E0B; letter-spacing: 1px;">★★★★☆</span>
                                    <span>4.0 &amp; above</span>
                                </div>
                            </label>
                        </li>
                    </ul>
                </div>

                <!-- Filter: Availability & Deals -->
                <div class="filter-group">
                    <div class="filter-group-title">
                        <span>Availability &amp; Offers</span>
                    </div>
                    <ul class="filter-options-list">
                        <li>
                            <label class="filter-item-label">
                                <div class="filter-item-left">
                                    <input 
                                        type="checkbox" 
                                        name="availability" 
                                        value="in_stock" 
                                        <?= $availability === 'in_stock' ? 'checked' : '' ?>
                                        onchange="document.getElementById('filter-form').submit();"
                                    >
                                    <span>In Stock Only</span>
                                </div>
                            </label>
                        </li>
                        <li>
                            <label class="filter-item-label">
                                <div class="filter-item-left">
                                    <input 
                                        type="checkbox" 
                                        name="discount" 
                                        value="1" 
                                        <?= $discount ? 'checked' : '' ?>
                                        onchange="document.getElementById('filter-form').submit();"
                                    >
                                    <span style="color: #F87171; font-weight: 600;">⚡ On Sale Deals</span>
                                </div>
                            </label>
                        </li>
                    </ul>
                </div>

                <!-- Filter: Dynamic Technical Specifications -->
                <?php if (!empty($filterableSpecs)): ?>
                    <?php foreach ($filterableSpecs as $fSpec): ?>
                        <div class="filter-group">
                            <div class="filter-group-title">
                                <span><?= \App\Core\View::e($fSpec['name']) ?><?= !empty($fSpec['unit']) ? ' (' . \App\Core\View::e($fSpec['unit']) . ')' : '' ?></span>
                            </div>
                            <ul class="filter-options-list">
                                <?php foreach ($fSpec['values'] as $vItem): ?>
                                    <?php $isSpecChecked = isset($specs[$fSpec['name']]) && $specs[$fSpec['name']] === $vItem['value']; ?>
                                    <li>
                                        <label class="filter-item-label">
                                            <div class="filter-item-left">
                                                <input 
                                                    type="radio" 
                                                    name="specs[<?= \App\Core\View::e($fSpec['name']) ?>]" 
                                                    value="<?= \App\Core\View::e($vItem['value']) ?>"
                                                    <?= $isSpecChecked ? 'checked' : '' ?>
                                                    onchange="document.getElementById('filter-form').submit();"
                                                >
                                                <span><?= \App\Core\View::e($vItem['value']) ?></span>
                                            </div>
                                            <span class="filter-item-count"><?= (int) $vItem['count'] ?></span>
                                        </label>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <div style="margin-top: 20px;">
                    <a href="<?= $currentCategory ? '/category/' . \App\Core\View::e($currentCategory->slug) : '/products' ?>" class="btn btn-secondary btn-sm" style="width: 100%; justify-content: center;">
                        Reset All Filters
                    </a>
                </div>
            </form>
        </aside>

        <!-- RIGHT SECTION: TOOLBAR + ACTIVE CHIPS + PRODUCTS + PAGINATION -->
        <main style="min-width: 0;">
            
            <!-- Top Toolbar -->
            <div class="shop-toolbar">
                <div class="toolbar-stats">
                    Showing <strong><?= count($products) ?></strong> of <strong><?= $totalProducts ?></strong> products found
                </div>

                <div class="toolbar-actions">
                    <!-- Mobile Filter Trigger -->
                    <button 
                        type="button" 
                        class="btn btn-secondary btn-sm show-mobile" 
                        onclick="document.getElementById('mobile-filter-drawer').classList.add('active')"
                        style="display: none; gap: 6px;"
                    >
                        <span>⚙️</span> Filters <?= !empty($activeFilters) ? '(' . count($activeFilters) . ')' : '' ?>
                    </button>

                    <!-- Sort Dropdown -->
                    <div class="sort-select-wrap">
                        <label for="sort-dropdown" class="hide-mobile">Sort by:</label>
                        <select 
                            id="sort-dropdown" 
                            class="sort-select" 
                            onchange="location.href = '<?= $buildFilterUrl(['sort' => '__SORT__']) ?>'.replace('__SORT__', this.value);"
                        >
                            <option value="featured" <?= $sort === 'featured' ? 'selected' : '' ?>>Featured</option>
                            <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest Arrivals</option>
                            <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
                            <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
                            <option value="rating_desc" <?= $sort === 'rating_desc' ? 'selected' : '' ?>>Best Rated</option>
                            <option value="popular" <?= $sort === 'popular' ? 'selected' : '' ?>>Most Popular</option>
                            <option value="discount_desc" <?= $sort === 'discount_desc' ? 'selected' : '' ?>>Biggest Discount</option>
                        </select>
                    </div>

                    <!-- View Toggle (Grid / List) -->
                    <div class="view-toggle">
                        <a href="<?= $buildFilterUrl(['view' => 'grid']) ?>" class="view-toggle-btn <?= $viewMode === 'grid' ? 'active' : '' ?>" title="Grid View">
                            ⊞
                        </a>
                        <a href="<?= $buildFilterUrl(['view' => 'list']) ?>" class="view-toggle-btn <?= $viewMode === 'list' ? 'active' : '' ?>" title="List View">
                            ☰
                        </a>
                    </div>
                </div>
            </div>

            <!-- Active Filter Chips Bar -->
            <?php if (!empty($activeFilters)): ?>
                <div class="active-filters-bar">
                    <span style="font-size: 12px; color: var(--text-muted); font-weight: 600;">Active Filters:</span>
                    <?php foreach ($activeFilters as $chip): ?>
                        <div class="filter-chip">
                            <span><?= \App\Core\View::e($chip['label']) ?></span>
                            <a href="<?= $chip['remove_url'] ?>" class="filter-chip-remove" title="Remove filter">×</a>
                        </div>
                    <?php endforeach; ?>

                    <a href="<?= $currentCategory ? '/category/' . \App\Core\View::e($currentCategory->slug) : '/products' ?>" class="clear-all-link">
                        Clear All
                    </a>
                </div>
            <?php endif; ?>

            <!-- Products Grid or List -->
            <?php if (!empty($products)): ?>
                <?php if ($viewMode === 'list'): ?>
                    <div style="display: flex; flex-direction: column; gap: 16px;">
                        <?php foreach ($products as $product): ?>
                            <?php require ROOT_PATH . '/resources/views/components/product-card.php'; ?>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 24px;">
                        <?php foreach ($products as $product): ?>
                            <?php require ROOT_PATH . '/resources/views/components/product-card.php'; ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <!-- Pagination Component -->
                <div style="margin-top: 48px;">
                    <?php 
                        $currentPage = $page;
                        $totalPages = $totalPages;
                        $baseUrl = $currentCategory ? '/category/' . $currentCategory->slug : '/products';
                        $queryParams = $request->query();
                        require ROOT_PATH . '/resources/views/components/pagination.php'; 
                    ?>
                </div>

            <?php else: ?>
                <!-- Empty State Component -->
                <?php 
                    $title = $emptyTitle = "No Products Match Your Criteria";
                    $message = $emptyMessage = "We couldn't find any hardware matching your selected filters. Try broadening your price range or clearing active filters.";
                    $actionUrl = $emptyActionUrl = $currentCategory ? '/category/' . \App\Core\View::e($currentCategory->slug) : '/products';
                    $actionText = $emptyActionText = "Clear All Filters";
                    require ROOT_PATH . '/resources/views/components/empty-state.php'; 
                ?>
            <?php endif; ?>
        </main>
    </div>
</div>

<!-- 4. Mobile Filter Drawer -->
<div id="mobile-filter-drawer" class="mobile-filter-drawer">
    <div class="mobile-filter-backdrop" onclick="document.getElementById('mobile-filter-drawer').classList.remove('active')"></div>
    <div class="mobile-filter-content">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid var(--color-border);">
            <h3 style="font-size: 18px; font-weight: 800; color: #FFF; margin: 0;">Refine Hardware</h3>
            <button 
                type="button" 
                class="btn-icon btn-ghost" 
                onclick="document.getElementById('mobile-filter-drawer').classList.remove('active')"
                style="font-size: 20px;"
            >
                ✕
            </button>
        </div>

        <!-- Clone filter controls or mobile form -->
        <form action="<?= $currentCategory ? '/category/' . \App\Core\View::e($currentCategory->slug) : '/products' ?>" method="GET">
            <?php if ($search !== ''): ?>
                <input type="hidden" name="q" value="<?= \App\Core\View::e($search) ?>">
            <?php endif; ?>

            <div style="margin-bottom: 20px;">
                <div style="font-size: 13px; font-weight: 700; color: #FFF; margin-bottom: 8px;">Brands</div>
                <div style="display: flex; flex-direction: column; gap: 8px;">
                    <?php foreach ($allBrands as $brand): ?>
                        <label style="display: flex; align-items: center; gap: 10px; font-size: 13px; color: var(--text-secondary);">
                            <input 
                                type="checkbox" 
                                name="brands[]" 
                                value="<?= \App\Core\View::e($brand->slug) ?>"
                                <?= in_array($brand->slug, $selectedBrands, true) ? 'checked' : '' ?>
                            >
                            <span><?= \App\Core\View::e($brand->name) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <div style="font-size: 13px; font-weight: 700; color: #FFF; margin-bottom: 8px;">Price Range</div>
                <div style="display: flex; gap: 8px;">
                    <input type="number" name="min_price" placeholder="Min" value="<?= $minPrice !== null ? (int) $minPrice : '' ?>" class="form-input">
                    <input type="number" name="max_price" placeholder="Max" value="<?= $maxPrice !== null ? (int) $maxPrice : '' ?>" class="form-input">
                </div>
            </div>

            <div style="margin-bottom: 24px;">
                <label style="display: flex; align-items: center; gap: 10px; font-size: 13px; color: var(--text-secondary); margin-bottom: 10px;">
                    <input type="checkbox" name="availability" value="in_stock" <?= $availability === 'in_stock' ? 'checked' : '' ?>>
                    <span>In Stock Only</span>
                </label>
                <label style="display: flex; align-items: center; gap: 10px; font-size: 13px; color: var(--text-secondary);">
                    <input type="checkbox" name="discount" value="1" <?= $discount ? 'checked' : '' ?>>
                    <span>On Sale Deals</span>
                </label>
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center;">
                    Apply Filters
                </button>
                <a href="<?= $currentCategory ? '/category/' . \App\Core\View::e($currentCategory->slug) : '/products' ?>" class="btn btn-secondary">
                    Reset
                </a>
            </div>
        </form>
    </div>
</div>
