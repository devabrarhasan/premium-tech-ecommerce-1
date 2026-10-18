<?php
    /**
     * Storefront Shop & Category Page View - Ultra-Premium Nexora Flagship Edition
     * 
     * @var array<\App\Models\Product> $products
     * @var int $totalProducts
     * @var int $page
     * @var int $perPage
     * @var int $totalPages
     * @var \App\Models\Category|null $currentCategory
     * @var array<\App\Models\Category> $subcategories
     * @var array<\App\Models\Category> $categoriesTree
     * @var array $priceRange
     * @var array $activeFilters
     * @var array $breadcrumbs
     * @var float|null $minPrice
     * @var float|null $maxPrice
     * @var string|null $availability
     * @var string $sort
     * @var string $viewMode
     * @var string $search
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

    $resetUrl = url($currentCategory ? '/category/' . \App\Core\View::e($currentCategory->slug) : '/products');
    $hasActiveFilters = !empty($activeFilters) || $minPrice !== null || $maxPrice !== null || !empty($availability) || (!empty($request->query('category')) && empty($currentCategory));
?>

<div class="container" style="padding-top: 28px; padding-bottom: 72px;">
    
    <!-- 1. Breadcrumbs Navigation -->
    <div style="margin-bottom: 24px;">
        <?php require ROOT_PATH . '/resources/views/components/breadcrumbs.php'; ?>
    </div>

    <!-- 2. Category Hero Banner or Catalog Header -->
    <?php if ($currentCategory): ?>
        <div class="category-hero-card" style="background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%); border: 1px solid rgba(59, 130, 246, 0.2); border-radius: 20px; padding: 40px 36px; margin-bottom: 36px; position: relative; overflow: hidden; box-shadow: 0 10px 30px -10px rgba(15, 23, 42, 0.4);">
            <!-- Subtle decorative background light -->
            <div style="position: absolute; top: -60px; right: -60px; width: 280px; height: 280px; background: radial-gradient(circle, rgba(37, 99, 235, 0.25) 0%, rgba(37, 99, 235, 0) 70%); border-radius: 50%; pointer-events: none;"></div>
            
            <div style="position: relative; z-index: 2; max-width: 720px;">
                <div style="display: inline-flex; align-items: center; gap: 8px; padding: 5px 14px; border-radius: 9999px; background: rgba(37, 99, 235, 0.2); border: 1px solid rgba(96, 165, 250, 0.3); color: #93C5FD; font-size: 11px; font-weight: 700; text-transform: uppercase; margin-bottom: 14px; letter-spacing: 0.06em;">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                    Flagship Category
                </div>
                <h1 style="font-size: 34px; font-weight: 900; color: #FFFFFF; margin-bottom: 12px; letter-spacing: -0.03em; line-height: 1.2;">
                    <?= \App\Core\View::e($currentCategory->name) ?>
                </h1>
                <p style="font-size: 15px; color: #94A3B8; line-height: 1.6; margin: 0; max-width: 640px;">
                    <?= \App\Core\View::e($currentCategory->description ?? "Explore precision-engineered {$currentCategory->name} with official manufacturer warranty and express delivery.") ?>
                </p>
            </div>
        </div>
    <?php else: ?>
        <div class="catalog-header" style="margin-bottom: 32px; display: flex; align-items: flex-end; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
            <div>
                <div style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 12px; border-radius: 9999px; background: rgba(37, 99, 235, 0.08); border: 1px solid rgba(37, 99, 235, 0.2); color: var(--accent-primary); font-size: 11px; font-weight: 700; text-transform: uppercase; margin-bottom: 10px; letter-spacing: 0.05em;">
                    <span style="display: inline-block; width: 6px; height: 6px; border-radius: 50%; background: var(--accent-primary);"></span>
                    ubuyee Official Catalog
                </div>
                <h1 style="font-size: 32px; font-weight: 900; color: var(--text-primary); margin: 0 0 8px 0; letter-spacing: -0.03em;">
                    <?php if ($search !== ''): ?>
                        Search results for <span style="color: var(--accent-primary);">“<?= \App\Core\View::e($search) ?>”</span>
                    <?php else: ?>
                        Flagship Hardware Catalog
                    <?php endif; ?>
                </h1>
                <p style="font-size: 15px; color: var(--text-secondary); margin: 0;">
                    <?php if ($search !== ''): ?>
                        Found <strong><?= $totalProducts ?></strong> items matching your search criteria.
                    <?php else: ?>
                        Discover tier-one technology built for extreme workloads, computing, and acoustic precision.
                    <?php endif; ?>
                </p>
            </div>
        </div>
    <?php endif; ?>

    <!-- 3. Main Shop 2-Column Layout -->
    <div class="shop-layout">
        
        <!-- ==========================================
             LEFT SIDEBAR: STRICT 3-FACET FILTERS
             1. Categories
             2. Price (BDT ৳)
             3. Availability (In Stock)
             ========================================== -->
        <aside class="shop-sidebar">
            <div class="filter-card-head">
                <span class="filter-head-title">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--accent-primary);"><line x1="4" y1="21" x2="4" y2="14"></line><line x1="4" y1="10" x2="4" y2="3"></line><line x1="12" y1="21" x2="12" y2="12"></line><line x1="12" y1="8" x2="12" y2="3"></line><line x1="20" y1="21" x2="20" y2="16"></line><line x1="20" y1="12" x2="20" y2="3"></line><line x1="1" y1="14" x2="7" y2="14"></line><line x1="9" y1="8" x2="15" y2="8"></line><line x1="17" y1="16" x2="23" y2="16"></line></svg>
                    Filters
                </span>
                <?php if ($hasActiveFilters): ?>
                    <a href="<?= $resetUrl ?>" class="clear-all-link">
                        Reset
                    </a>
                <?php endif; ?>
            </div>

            <form action="<?= url($currentCategory ? '/category/' . \App\Core\View::e($currentCategory->slug) : '/products') ?>" method="GET" id="filter-form">
                <?php if ($search !== ''): ?>
                    <input type="hidden" name="q" value="<?= \App\Core\View::e($search) ?>">
                <?php endif; ?>
                <input type="hidden" name="sort" value="<?= \App\Core\View::e($sort) ?>">
                <input type="hidden" name="view" value="<?= \App\Core\View::e($viewMode) ?>">

                <!-- FACET 1: CATEGORIES -->
                <div class="filter-group">
                    <div class="filter-group-title">
                        <span style="display: flex; align-items: center; gap: 8px;">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--accent-primary);"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                            Categories
                        </span>
                    </div>
                    <ul class="filter-options-list">
                        <li>
                            <a href="<?= url('/products') ?>" class="category-tree-link <?= empty($currentCategory) && empty($request->query('category')) ? 'active' : '' ?>">
                                <span class="cat-link-title">All Products</span>
                                <span class="filter-item-count"><?= $totalProducts ?></span>
                            </a>
                        </li>
                        <?php foreach ($categoriesTree as $cat): ?>
                            <?php $isCatActive = ($currentCategory && $currentCategory->id === $cat->id) || ($request->query('category') === $cat->slug); ?>
                            <li>
                                <a href="<?= url('/category/' . \App\Core\View::e($cat->slug)) ?>" class="category-tree-link <?= $isCatActive ? 'active' : '' ?>">
                                    <span class="cat-link-title"><?= \App\Core\View::e($cat->name) ?></span>
                                    <span class="filter-item-count"><?= (int) ($cat->product_count ?? 0) ?></span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- FACET 2: PRICE RANGE (BDT ৳) -->
                <div class="filter-group">
                    <div class="filter-group-title">
                        <span style="display: flex; align-items: center; gap: 8px;">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--accent-primary);"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                            Price Range (৳)
                        </span>
                    </div>
                    
                    <div class="price-inputs-row">
                        <div class="price-input-wrapper">
                            <span class="price-currency-tag">৳</span>
                            <input 
                                type="number" 
                                name="min_price" 
                                placeholder="Min" 
                                value="<?= $minPrice !== null ? (int) $minPrice : '' ?>" 
                                class="form-input price-input-field"
                                min="0"
                            >
                        </div>
                        <span class="price-divider">—</span>
                        <div class="price-input-wrapper">
                            <span class="price-currency-tag">৳</span>
                            <input 
                                type="number" 
                                name="max_price" 
                                placeholder="Max" 
                                value="<?= $maxPrice !== null ? (int) $maxPrice : '' ?>" 
                                class="form-input price-input-field"
                                min="0"
                            >
                        </div>
                        <button type="submit" class="btn btn-primary price-apply-btn" title="Apply price filter">
                            Go
                        </button>
                    </div>

                    <!-- Quick Price Preset Chips -->
                    <div class="quick-price-chips" style="margin-top: 12px;">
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

                <!-- FACET 3: AVAILABILITY (IN STOCK) -->
                <div class="filter-group">
                    <div class="filter-group-title">
                        <span style="display: flex; align-items: center; gap: 8px;">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--accent-primary);"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                            Availability
                        </span>
                    </div>
                    <ul class="filter-options-list">
                        <li>
                            <label class="filter-item-label custom-availability-label">
                                <div class="filter-item-left">
                                    <input 
                                        type="checkbox" 
                                        name="availability" 
                                        value="in_stock" 
                                        <?= $availability === 'in_stock' ? 'checked' : '' ?>
                                        onchange="document.getElementById('filter-form').submit();"
                                        class="custom-filter-checkbox"
                                    >
                                    <span style="font-weight: 500;">In Stock Only</span>
                                </div>
                                <span class="stock-live-pulse" title="Ready for dispatch"></span>
                            </label>
                        </li>
                    </ul>
                </div>

                <!-- Sidebar Actions -->
                <div style="margin-top: 24px; display: flex; flex-direction: column; gap: 10px;">
                    <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; height: 42px; font-weight: 700; border-radius: 12px; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.25);">
                        Apply Filters
                    </button>
                    <?php if ($hasActiveFilters): ?>
                        <a href="<?= $resetUrl ?>" class="btn btn-secondary btn-sm" style="width: 100%; justify-content: center; border-radius: 10px;">
                            Clear All Filters
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </aside>

        <!-- ==========================================
             RIGHT SECTION: TOOLBAR + CHIPS + PRODUCTS
             ========================================== -->
        <main style="min-width: 0;">
            
            <!-- Top Toolbar -->
            <div class="shop-toolbar">
                <div class="toolbar-stats">
                    Showing <strong style="color: var(--accent-primary);"><?= count($products) ?></strong> of <strong><?= $totalProducts ?></strong> products found
                </div>

                <div class="toolbar-actions">
                    <!-- Mobile Filter Trigger -->
                    <button 
                        type="button" 
                        class="btn btn-secondary btn-sm show-mobile" 
                        onclick="document.getElementById('mobile-filter-drawer').classList.add('active')"
                        style="display: none; gap: 8px; font-weight: 600;"
                    >
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="21" x2="4" y2="14"></line><line x1="4" y1="10" x2="4" y2="3"></line><line x1="12" y1="21" x2="12" y2="12"></line><line x1="12" y1="8" x2="12" y2="3"></line><line x1="20" y1="21" x2="20" y2="16"></line><line x1="20" y1="12" x2="20" y2="3"></line><line x1="1" y1="14" x2="7" y2="14"></line><line x1="9" y1="8" x2="15" y2="8"></line><line x1="17" y1="16" x2="23" y2="16"></line></svg>
                        Filters <?= !empty($activeFilters) ? '<span class="mobile-badge">' . count($activeFilters) . '</span>' : '' ?>
                    </button>

                    <!-- Sort Dropdown -->
                    <div class="sort-select-wrap">
                        <label for="sort-dropdown" class="hide-mobile" style="font-weight: 600; color: var(--text-secondary);">Sort by:</label>
                        <div style="position: relative;">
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
                            </select>
                        </div>
                    </div>

                    <!-- View Toggle (Grid / List) -->
                    <div class="view-toggle">
                        <a href="<?= $buildFilterUrl(['view' => 'grid']) ?>" class="view-toggle-btn <?= $viewMode === 'grid' ? 'active' : '' ?>" title="Grid View">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                        </a>
                        <a href="<?= $buildFilterUrl(['view' => 'list']) ?>" class="view-toggle-btn <?= $viewMode === 'list' ? 'active' : '' ?>" title="List View">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"></line><line x1="8" y1="12" x2="21" y2="12"></line><line x1="8" y1="18" x2="21" y2="18"></line><line x1="3" y1="6" x2="3.01" y2="6"></line><line x1="3" y1="12" x2="3.01" y2="12"></line><line x1="3" y1="18" x2="3.01" y2="18"></line></svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Active Filter Chips Bar -->
            <?php if (!empty($activeFilters)): ?>
                <div class="active-filters-bar">
                    <span style="font-size: 13px; color: var(--text-muted); font-weight: 600; display: flex; align-items: center; gap: 6px;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon></svg>
                        Active Filters:
                    </span>
                    <div style="display: flex; flex-wrap: wrap; gap: 8px; align-items: center;">
                        <?php foreach ($activeFilters as $chip): ?>
                            <div class="filter-chip">
                                <span><?= \App\Core\View::e($chip['label']) ?></span>
                                <a href="<?= $chip['remove_url'] ?>" class="filter-chip-remove" title="Remove this filter">
                                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <a href="<?= $resetUrl ?>" class="clear-all-link">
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
                    <div class="catalog-products-grid">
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
                    $message = $emptyMessage = "We couldn't find any hardware matching your selected criteria. Try adjusting your price range or clearing active filters.";
                    $actionUrl = $emptyActionUrl = $resetUrl;
                    $actionText = $emptyActionText = "Clear All Filters";
                    require ROOT_PATH . '/resources/views/components/empty-state.php'; 
                ?>
            <?php endif; ?>
        </main>
    </div>
</div>

<!-- ==========================================
     4. MOBILE FILTER DRAWER (Strictly 3 Facets)
     ========================================== -->
<div id="mobile-filter-drawer" class="mobile-filter-drawer">
    <div class="mobile-filter-backdrop" onclick="document.getElementById('mobile-filter-drawer').classList.remove('active')"></div>
    <div class="mobile-filter-content">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; padding-bottom: 14px; border-bottom: 1px solid var(--color-border);">
            <div style="display: flex; align-items: center; gap: 8px;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--accent-primary);"><line x1="4" y1="21" x2="4" y2="14"></line><line x1="4" y1="10" x2="4" y2="3"></line><line x1="12" y1="21" x2="12" y2="12"></line><line x1="12" y1="8" x2="12" y2="3"></line><line x1="20" y1="21" x2="20" y2="16"></line><line x1="20" y1="12" x2="20" y2="3"></line><line x1="1" y1="14" x2="7" y2="14"></line><line x1="9" y1="8" x2="15" y2="8"></line><line x1="17" y1="16" x2="23" y2="16"></line></svg>
                <h3 style="font-size: 18px; font-weight: 800; color: var(--text-primary); margin: 0;">Refine Hardware</h3>
            </div>
            <button 
                type="button" 
                class="btn-icon btn-ghost" 
                onclick="document.getElementById('mobile-filter-drawer').classList.remove('active')"
                style="width: 32px; height: 32px; border-radius: 50%; font-size: 16px;"
            >
                ✕
            </button>
        </div>

        <form action="<?= url($currentCategory ? '/category/' . \App\Core\View::e($currentCategory->slug) : '/products') ?>" method="GET">
            <?php if ($search !== ''): ?>
                <input type="hidden" name="q" value="<?= \App\Core\View::e($search) ?>">
            <?php endif; ?>
            <input type="hidden" name="sort" value="<?= \App\Core\View::e($sort) ?>">
            <input type="hidden" name="view" value="<?= \App\Core\View::e($viewMode) ?>">

            <!-- Mobile Facet 1: Categories -->
            <div style="margin-bottom: 22px;">
                <div style="font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-primary); margin-bottom: 10px;">
                    Category
                </div>
                <div style="display: flex; flex-direction: column; gap: 6px; max-height: 200px; overflow-y: auto; padding-right: 4px;">
                    <a href="<?= url('/products') ?>" class="category-tree-link <?= empty($currentCategory) && empty($request->query('category')) ? 'active' : '' ?>">
                        <span>All Products</span>
                        <span class="filter-item-count"><?= $totalProducts ?></span>
                    </a>
                    <?php foreach ($categoriesTree as $cat): ?>
                        <?php $isCatActive = ($currentCategory && $currentCategory->id === $cat->id) || ($request->query('category') === $cat->slug); ?>
                        <a href="<?= url('/category/' . \App\Core\View::e($cat->slug)) ?>" class="category-tree-link <?= $isCatActive ? 'active' : '' ?>">
                            <span><?= \App\Core\View::e($cat->name) ?></span>
                            <span class="filter-item-count"><?= (int) ($cat->product_count ?? 0) ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Mobile Facet 2: Price Range -->
            <div style="margin-bottom: 22px;">
                <div style="font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-primary); margin-bottom: 10px;">
                    Price Range (BDT ৳)
                </div>
                <div style="display: flex; gap: 8px;">
                    <input type="number" name="min_price" placeholder="Min (৳)" value="<?= $minPrice !== null ? (int) $minPrice : '' ?>" class="form-input" style="flex: 1;">
                    <input type="number" name="max_price" placeholder="Max (৳)" value="<?= $maxPrice !== null ? (int) $maxPrice : '' ?>" class="form-input" style="flex: 1;">
                </div>
            </div>

            <!-- Mobile Facet 3: Availability -->
            <div style="margin-bottom: 26px;">
                <div style="font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-primary); margin-bottom: 10px;">
                    Availability
                </div>
                <label style="display: flex; align-items: center; gap: 10px; font-size: 14px; color: var(--text-primary); cursor: pointer; margin-bottom: 8px;">
                    <input type="checkbox" name="availability" value="in_stock" <?= $availability === 'in_stock' ? 'checked' : '' ?> class="custom-filter-checkbox">
                    <span style="font-weight: 500;">In Stock Only</span>
                </label>
            </div>

            <!-- Mobile Facet 4: Brands -->
            <div style="margin-bottom: 26px;">
                <div style="font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-primary); margin-bottom: 10px;">
                    Brands
                </div>
                <?php if (!empty($allBrands)): ?>
                    <div style="display: flex; flex-direction: column; gap: 8px; max-height: 180px; overflow-y: auto;">
                        <?php foreach ($allBrands as $brandItem): ?>
                            <?php 
                                $bSlug = is_array($brandItem) ? ($brandItem['slug'] ?? '') : ($brandItem->slug ?? '');
                                $bName = is_array($brandItem) ? ($brandItem['name'] ?? '') : ($brandItem->name ?? '');
                                $isBChecked = in_array($bSlug, (array) ($selectedBrands ?? []), true);
                            ?>
                            <label style="display: flex; align-items: center; gap: 10px; font-size: 13px; color: var(--text-primary); cursor: pointer;">
                                <input type="checkbox" name="brands[]" value="<?= \App\Core\View::e($bSlug) ?>" <?= $isBChecked ? 'checked' : '' ?> class="custom-filter-checkbox">
                                <span><?= \App\Core\View::e($bName) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <label style="display: flex; align-items: center; gap: 10px; font-size: 13px; color: var(--text-secondary);">
                        <input type="checkbox" name="brands[]" value="" style="display:none;">
                        <span>All Brands</span>
                    </label>
                <?php endif; ?>
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center; height: 44px; font-weight: 700; border-radius: 12px; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.25);">
                    Apply Filters
                </button>
                <a href="<?= $resetUrl ?>" class="btn btn-secondary" style="height: 44px; border-radius: 12px; font-weight: 600;">
                    Reset
                </a>
            </div>
        </form>
    </div>
</div>

<style>
.catalog-products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 20px;
}
.view-toggle-btn.active, .view-toggle-btn:hover {
    background: #FFFFFF !important;
    color: #FF6B00 !important;
    box-shadow: 0 1px 4px rgba(255, 107, 0, 0.25) !important;
}
</style>
