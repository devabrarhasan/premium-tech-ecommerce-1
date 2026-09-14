<?php
/**
 * Search Results Page (PRD Section 41)
 * Displays filtered search results, refinement bar, active filter chips, 
 * empty state with recommended categories & popular search terms.
 */
?>

<div class="container" style="padding-top: 24px; padding-bottom: 64px;">
    
    <!-- 1. Breadcrumbs Navigation -->
    <nav class="breadcrumb-trail" aria-label="Breadcrumb" style="margin-bottom: 24px;">
        <ol style="list-style: none; display: flex; align-items: center; gap: 8px; margin: 0; padding: 0; font-size: 13px; color: var(--text-muted); flex-wrap: wrap;">
            <?php foreach ($breadcrumbs as $idx => $crumb): ?>
                <?php if ($idx > 0): ?>
                    <li style="opacity: 0.5;">/</li>
                <?php endif; ?>
                <li>
                    <?php if (!empty($crumb['url'])): ?>
                        <a href="<?= \App\Core\View::e($crumb['url']) ?>" style="color: var(--text-secondary); text-decoration: none; transition: color 0.15s;" onmouseover="this.style.color='var(--accent-primary)'" onmouseout="this.style.color='var(--text-secondary)'">
                            <?= \App\Core\View::e($crumb['label']) ?>
                        </a>
                    <?php else: ?>
                        <span style="color: var(--text-primary); font-weight: 600;">
                            <?= \App\Core\View::e($crumb['label']) ?>
                        </span>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ol>
    </nav>

    <!-- 2. Search Page Hero & Refinement Bar -->
    <div class="search-hero-card" style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 32px; margin-bottom: 36px; position: relative; overflow: hidden;">
        <div style="position: absolute; top: -60px; right: -60px; width: 220px; height: 220px; border-radius: 50%; background: radial-gradient(circle, rgba(37, 99, 235, 0.12) 0%, transparent 70%); pointer-events: none;"></div>

        <div style="max-width: 760px;">
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                <span style="font-size: 18px;">🔍</span>
                <span style="font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: var(--accent-primary);">
                    Storefront Search
                </span>
            </div>

            <h1 style="font-size: clamp(24px, 4vw, 32px); font-weight: 900; color: #FFF; margin-bottom: 8px; letter-spacing: -0.03em;">
                <?php if ($search !== ''): ?>
                    Search results for <span style="color: var(--accent-primary);">“<?= \App\Core\View::e($search) ?>”</span>
                <?php else: ?>
                    Search Flagship Hardware Catalog
                <?php endif; ?>
            </h1>

            <p style="font-size: 14px; color: var(--text-secondary); margin-bottom: 24px;">
                <?php if ($search !== ''): ?>
                    Found <strong><?= $totalProducts ?></strong> matching <?= $totalProducts === 1 ? 'product' : 'products' ?> in commercial inventory.
                <?php else: ?>
                    Enter a model name, component specification, SKU, or brand to find genuine flagship devices.
                <?php endif; ?>
            </p>

            <!-- On-Page Search Input Refinement -->
            <form action="/search" method="GET" style="display: flex; gap: 8px; max-width: 580px; margin-bottom: 16px;">
                <div class="input-with-icon" style="flex: 1;">
                    <span class="input-icon">🔍</span>
                    <input 
                        type="text" 
                        name="q" 
                        value="<?= \App\Core\View::e($search) ?>" 
                        placeholder="Search products, brands, or specifications..." 
                        class="form-input" 
                        style="height: 44px; font-size: 14px; border-radius: var(--radius-md);"
                    >
                </div>
                <button type="submit" class="btn btn-primary" style="padding: 0 20px; font-weight: 700;">
                    Search
                </button>
            </form>

            <!-- Popular Quick-Search Suggestions (PRD Section 12 & 41) -->
            <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                <span style="font-size: 12px; color: var(--text-muted); font-weight: 600;">Popular Searches:</span>
                <?php foreach ($popularSearches as $popQuery): ?>
                    <a href="/search?q=<?= urlencode($popQuery) ?>" class="popular-search-pill" style="font-size: 12px; padding: 4px 10px; background: rgba(255,255,255,0.04); border: 1px solid var(--color-border); border-radius: var(--radius-pill); color: var(--text-secondary); text-decoration: none; transition: all 0.15s;">
                        <?= \App\Core\View::e($popQuery) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- 3. Main 2-Column Search Layout -->
    <div class="shop-layout">
        
        <!-- LEFT SIDEBAR: FILTERS -->
        <aside class="shop-sidebar">
            <div class="filter-card-head">
                <span style="font-size: 15px; font-weight: 800; color: #FFF; display: flex; align-items: center; gap: 8px;">
                    <span>⚙️</span> Filters
                </span>
                <?php if (!empty($activeFilters)): ?>
                    <a href="<?= '/search' . ($search !== '' ? '?q=' . urlencode($search) : '') ?>" class="clear-all-link">
                        Clear All
                    </a>
                <?php endif; ?>
            </div>

            <form action="/search" method="GET" id="filter-form">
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
                            <a href="<?= $buildFilterUrl(['category' => null]) ?>" class="category-tree-link <?= empty($categorySlug) ? 'active' : '' ?>">
                                <span>All Categories</span>
                                <span class="filter-item-count"><?= $totalProducts ?></span>
                            </a>
                        </li>
                        <?php foreach ($categoriesTree as $cat): ?>
                            <?php $isCatActive = ($categorySlug === $cat->slug); ?>
                            <li>
                                <a href="<?= $buildFilterUrl(['category' => $cat->slug]) ?>" class="category-tree-link <?= $isCatActive ? 'active' : '' ?>">
                                    <span><?= \App\Core\View::e($cat->name) ?></span>
                                    <span class="filter-item-count"><?= (int) ($cat->product_count ?? 0) ?></span>
                                </a>
                                <?php if (!empty($cat->children)): ?>
                                    <ul class="category-sub-tree">
                                        <?php foreach ($cat->children as $sub): ?>
                                            <?php $isSubActive = ($categorySlug === $sub->slug); ?>
                                            <li>
                                                <a href="<?= $buildFilterUrl(['category' => $sub->slug]) ?>" class="category-tree-link <?= $isSubActive ? 'active' : '' ?>">
                                                    <span><?= \App\Core\View::e($sub->name) ?></span>
                                                    <span class="filter-item-count"><?= (int) ($sub->product_count ?? 0) ?></span>
                                                </a>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Filter: Brands (Multi-select checkbox) -->
                <div class="filter-group">
                    <div class="filter-group-title">
                        <span>Brands</span>
                    </div>
                    <ul class="filter-options-list">
                        <?php foreach ($allBrands as $brandItem): ?>
                            <?php $isBrandChecked = in_array($brandItem->slug, $selectedBrands, true) || $brandSlug === $brandItem->slug; ?>
                            <li>
                                <label class="filter-item-label">
                                    <div class="filter-item-left">
                                        <input 
                                            type="checkbox" 
                                            name="brands[]" 
                                            value="<?= \App\Core\View::e($brandItem->slug) ?>" 
                                            <?= $isBrandChecked ? 'checked' : '' ?>
                                            onchange="document.getElementById('filter-form').submit();"
                                        >
                                        <span><?= \App\Core\View::e($brandItem->name) ?></span>
                                    </div>
                                    <span class="filter-item-count"><?= (int) ($brandItem->product_count ?? 0) ?></span>
                                </label>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Filter: Price Range -->
                <div class="filter-group">
                    <div class="filter-group-title">
                        <span>Price Range (BDT)</span>
                    </div>
                    <div class="price-input-row" style="display: flex; gap: 8px; margin-bottom: 12px;">
                        <input 
                            type="number" 
                            name="min_price" 
                            placeholder="Min" 
                            value="<?= $minPrice !== null ? (float) $minPrice : '' ?>"
                            class="form-input"
                            style="font-size: 13px; height: 36px;"
                        >
                        <span style="color: var(--text-muted); align-self: center;">–</span>
                        <input 
                            type="number" 
                            name="max_price" 
                            placeholder="Max" 
                            value="<?= $maxPrice !== null ? (float) $maxPrice : '' ?>"
                            class="form-input"
                            style="font-size: 13px; height: 36px;"
                        >
                    </div>
                    <button type="submit" class="btn btn-secondary btn-sm" style="width: 100%; justify-content: center;">
                        Apply Price
                    </button>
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
                    <a href="<?= '/search' . ($search !== '' ? '?q=' . urlencode($search) : '') ?>" class="btn btn-secondary btn-sm" style="width: 100%; justify-content: center;">
                        Reset Filters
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

                    <a href="<?= '/search' . ($search !== '' ? '?q=' . urlencode($search) : '') ?>" class="clear-all-link">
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
                        $baseUrl = '/search';
                        $queryParams = $request->query();
                        require ROOT_PATH . '/resources/views/components/pagination.php'; 
                    ?>
                </div>

            <?php else: ?>
                <!-- Search Empty State (PRD Section 41) -->
                <div class="search-empty-state" style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 48px 32px; text-align: center;">
                    <div style="font-size: 48px; margin-bottom: 16px;">🔎</div>
                    
                    <h2 style="font-size: 24px; font-weight: 800; color: #FFF; margin-bottom: 12px; letter-spacing: -0.02em;">
                        <?php if ($search !== ''): ?>
                            We couldn't find anything matching <span style="color: #F87171;">“<?= \App\Core\View::e($search) ?>”</span>
                        <?php else: ?>
                            No Products Match Your Criteria
                        <?php endif; ?>
                    </h2>
                    
                    <p style="font-size: 15px; color: var(--text-secondary); max-width: 520px; margin: 0 auto 28px; line-height: 1.6;">
                        Check for spelling mistakes, try more general keywords, or explore our top technology categories below.
                    </p>

                    <div style="display: flex; justify-content: center; gap: 12px; margin-bottom: 40px; flex-wrap: wrap;">
                        <a href="/products" class="btn btn-primary">
                            Browse All Hardware
                        </a>
                        <a href="/search" class="btn btn-secondary">
                            Reset Search
                        </a>
                    </div>

                    <!-- Recommended Popular Categories Grid -->
                    <div style="border-top: 1px solid var(--color-border); padding-top: 36px; text-align: left;">
                        <h3 style="font-size: 16px; font-weight: 700; color: #FFF; margin-bottom: 20px; display: flex; align-items: center; gap: 8px;">
                            <span>⚡</span> Try These Popular Categories:
                        </h3>

                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 16px;">
                            <?php foreach (array_slice($popularCategories, 0, 4) as $recCat): ?>
                                <a href="/category/<?= \App\Core\View::e($recCat->slug) ?>" class="card card-interactive" style="padding: 16px; text-decoration: none; display: flex; align-items: center; gap: 12px;">
                                    <div style="width: 44px; height: 44px; border-radius: var(--radius-md); overflow: hidden; background: #12151B; flex-shrink: 0;">
                                        <?php if (!empty($recCat->image)): ?>
                                            <img src="<?= \App\Core\View::e($recCat->image) ?>" alt="<?= \App\Core\View::e($recCat->name) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                        <?php else: ?>
                                            <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-size: 18px;">💻</div>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <div style="font-size: 14px; font-weight: 700; color: #FFF; margin-bottom: 2px;">
                                            <?= \App\Core\View::e($recCat->name) ?>
                                        </div>
                                        <div style="font-size: 12px; color: var(--text-muted);">
                                            <?= (int) ($recCat->product_count ?? 0) ?> items &rarr;
                                        </div>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </main>
    </div>
</div>

<!-- 4. Mobile Filter Drawer -->
<div id="mobile-filter-drawer" class="mobile-filter-drawer">
    <div class="mobile-filter-backdrop" onclick="document.getElementById('mobile-filter-drawer').classList.remove('active')"></div>
    <div class="mobile-filter-content">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid var(--color-border);">
            <h3 style="font-size: 18px; font-weight: 800; color: #FFF; margin: 0;">Filter Search</h3>
            <button 
                type="button" 
                class="btn-icon btn-ghost" 
                onclick="document.getElementById('mobile-filter-drawer').classList.remove('active')"
                style="font-size: 20px;"
            >
                ✕
            </button>
        </div>

        <form action="/search" method="GET">
            <?php if ($search !== ''): ?>
                <input type="hidden" name="q" value="<?= \App\Core\View::e($search) ?>">
            <?php endif; ?>
            <input type="hidden" name="sort" value="<?= \App\Core\View::e($sort) ?>">

            <!-- Mobile Brand Select -->
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 13px; font-weight: 700; color: #FFF; margin-bottom: 8px;">Brand</label>
                <select name="brand" class="form-input">
                    <option value="">All Brands</option>
                    <?php foreach ($allBrands as $b): ?>
                        <option value="<?= \App\Core\View::e($b->slug) ?>" <?= $brandSlug === $b->slug ? 'selected' : '' ?>>
                            <?= \App\Core\View::e($b->name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Mobile Price Range -->
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 13px; font-weight: 700; color: #FFF; margin-bottom: 8px;">Price (BDT)</label>
                <div style="display: flex; gap: 8px;">
                    <input type="number" name="min_price" placeholder="Min" value="<?= $minPrice ?>" class="form-input">
                    <input type="number" name="max_price" placeholder="Max" value="<?= $maxPrice ?>" class="form-input">
                </div>
            </div>

            <!-- Mobile Availability -->
            <div style="margin-bottom: 24px;">
                <label style="display: flex; align-items: center; gap: 8px; font-size: 14px; color: var(--text-secondary); cursor: pointer;">
                    <input type="checkbox" name="availability" value="in_stock" <?= $availability === 'in_stock' ? 'checked' : '' ?>>
                    <span>In Stock Only</span>
                </label>
            </div>

            <div style="display: flex; gap: 12px;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">
                    Apply Filters
                </button>
                <a href="<?= '/search' . ($search !== '' ? '?q=' . urlencode($search) : '') ?>" class="btn btn-secondary">
                    Reset
                </a>
            </div>
        </form>
    </div>
</div>

<?php if (!empty($search)): ?>
<!-- Google Analytics GA4: search Event (PRD Section 106 & Step 40) -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (window.TechAnalytics) {
        window.TechAnalytics.search(<?= json_encode($search) ?>);
    }
});
</script>
<?php endif; ?>
