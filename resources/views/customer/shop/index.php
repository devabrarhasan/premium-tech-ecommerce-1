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

<style>
/* -------------------------------------------------------------
   Shop Page Part-by-Part Localized Skeleton Loading System
------------------------------------------------------------- */
.shop-part-skeleton {
    position: absolute;
    inset: 0;
    background: #FFFFFF;
    z-index: 25;
    pointer-events: none;
    transition: opacity 0.35s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.35s ease;
    overflow: hidden;
}
.shop-part-skeleton.is-hidden {
    opacity: 0 !important;
    visibility: hidden !important;
}

/* 1. Breadcrumbs Skeleton */
.sk-shop-breadcrumbs-overlay {
    display: flex;
    align-items: center;
    gap: 8px;
    background: #FFFFFF;
    padding: 2px 0;
}

/* 2. Category Hero / Catalog Header Skeletons */
.sk-hero-card-overlay {
    background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%) !important;
    padding: 40px 36px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    border-radius: 20px;
}
.sk-hero-card-overlay .skeleton-shimmer {
    background: linear-gradient(90deg, rgba(255,255,255,0.05) 0%, rgba(255,255,255,0.14) 50%, rgba(255,255,255,0.05) 100%) !important;
    background-size: 200% 100% !important;
}

.sk-catalog-header-overlay {
    background: #FFFFFF;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    gap: 10px;
    padding-bottom: 4px;
}

/* 3. Sidebar Filters Skeleton */
.sk-shop-sidebar {
    background: #FFFFFF;
    padding: 24px 22px;
    border-radius: 20px;
    box-sizing: border-box;
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
}

/* 4. Toolbar Skeleton */
.sk-shop-toolbar-overlay {
    background: #FFFFFF;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px 22px;
    border-radius: 16px;
}

/* 5. Products Grid Skeleton */
.sk-shop-grid {
    background: #FFFFFF;
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 18px;
    align-content: start;
    border-radius: 16px;
}
@media (min-width: 1280px) {
    .sk-shop-grid {
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }
}
@media (max-width: 1279px) and (min-width: 992px) {
    .sk-shop-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
    }
}
@media (max-width: 991px) and (min-width: 641px) {
    .sk-shop-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
    }
}
@media (max-width: 640px) {
    .sk-shop-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }
}
@media (max-width: 340px) {
    .sk-shop-grid {
        grid-template-columns: 1fr;
        gap: 12px;
    }
}

/* 6. Pagination Skeleton */
.sk-shop-pagination-overlay {
    background: #FFFFFF;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    height: 44px;
    border-radius: 12px;
}
</style>

<div class="container shop-main-container" style="padding-top: 28px; padding-bottom: 72px;">
    
    <!-- 1. Breadcrumbs Navigation -->
    <div class="shop-breadcrumbs-wrapper" style="position: relative; margin-bottom: 24px; min-height: 22px;">
        <!-- Part 1: Breadcrumbs Dedicated Skeleton -->
        <div class="shop-part-skeleton sk-shop-breadcrumbs-overlay" id="shop-breadcrumbs-skeleton" aria-hidden="true">
            <div class="skeleton-shimmer" style="width: 52px; height: 15px; border-radius: 4px;"></div>
            <span style="color: #CBD5E1; font-size: 14px; user-select: none;">›</span>
            <div class="skeleton-shimmer" style="width: 78px; height: 15px; border-radius: 4px;"></div>
            <span style="color: #CBD5E1; font-size: 14px; user-select: none;">›</span>
            <div class="skeleton-shimmer" style="width: 110px; height: 15px; border-radius: 4px;"></div>
        </div>
        <?php require ROOT_PATH . '/resources/views/components/breadcrumbs.php'; ?>
    </div>

    <!-- 2. Category Hero Banner or Catalog Header -->
    <?php if ($currentCategory): ?>
        <div class="category-hero-card" style="background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%); border: 1px solid rgba(234, 88, 12, 0.2); border-radius: 20px; padding: 40px 36px; margin-bottom: 36px; position: relative; overflow: hidden; box-shadow: 0 10px 30px -10px rgba(15, 23, 42, 0.4);">
            <!-- Part 2a: Category Hero Banner Dedicated Skeleton (Dark Theme) -->
            <div class="shop-part-skeleton sk-hero-card-overlay" id="shop-header-skeleton" aria-hidden="true">
                <div class="skeleton-shimmer" style="width: 140px; height: 26px; border-radius: 9999px; margin-bottom: 14px;"></div>
                <div class="skeleton-shimmer" style="width: 340px; max-width: 85%; height: 38px; border-radius: 8px; margin-bottom: 12px;"></div>
                <div class="skeleton-shimmer" style="width: 580px; max-width: 95%; height: 18px; border-radius: 6px;"></div>
            </div>

            <!-- Subtle decorative background light -->
            <div style="position: absolute; top: -60px; right: -60px; width: 280px; height: 280px; background: radial-gradient(circle, rgba(234, 88, 12, 0.25) 0%, rgba(234, 88, 12, 0) 70%); border-radius: 50%; pointer-events: none;"></div>
            
            <div style="position: relative; z-index: 2; max-width: 720px;">
                <div style="display: inline-flex; align-items: center; gap: 8px; padding: 5px 14px; border-radius: 9999px; background: rgba(234, 88, 12, 0.2); border: 1px solid rgba(251, 146, 60, 0.35); color: #FED7AA; font-size: 11px; font-weight: 700; text-transform: uppercase; margin-bottom: 14px; letter-spacing: 0.06em;">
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
        <div class="catalog-header" style="margin-bottom: 32px; display: flex; align-items: flex-end; justify-content: space-between; flex-wrap: wrap; gap: 16px; position: relative; min-height: 85px;">
            <!-- Part 2b: Catalog Header Dedicated Skeleton (Light Theme) -->
            <div class="shop-part-skeleton sk-catalog-header-overlay" id="shop-header-skeleton" aria-hidden="true">
                <div class="skeleton-shimmer" style="width: 145px; height: 24px; border-radius: 9999px; margin-bottom: 10px;"></div>
                <div class="skeleton-shimmer" style="width: 380px; max-width: 85%; height: 34px; border-radius: 8px; margin-bottom: 8px;"></div>
                <div class="skeleton-shimmer" style="width: 520px; max-width: 90%; height: 18px; border-radius: 6px;"></div>
            </div>

            <div>
                <div style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 12px; border-radius: 9999px; background: #FFF7ED; border: 1px solid rgba(234, 88, 12, 0.22); color: #EA580C; font-size: 11px; font-weight: 700; text-transform: uppercase; margin-bottom: 10px; letter-spacing: 0.05em;">
                    <span style="display: inline-block; width: 6px; height: 6px; border-radius: 50%; background: #EA580C;"></span>
                    ubuyee Official Catalog
                </div>
                <h1 style="font-size: 32px; font-weight: 900; color: var(--text-primary); margin: 0 0 8px 0; letter-spacing: -0.03em;">
                    <?php if ($search !== ''): ?>
                        Search results for <span style="color: #EA580C;">“<?= \App\Core\View::e($search) ?>”</span>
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
             LEFT SIDEBAR: MODERN SHOP FILTERS (SCREENSHOT 2 DESIGN)
             1. Filters Header & Clear All
             2. Categories (Dynamic with counts)
             3. Price Range (Orange Dual Slider)
             4. Brand (Dynamic from admin brands page)
             5. Rating (5-star ratings breakdown)
             6. Free Shipping Promo Banner
             ========================================== -->
        <aside class="shop-sidebar">
            <!-- Part 3: Shop Sidebar Filters Dedicated Skeleton (Specific to every filter block & element) -->
            <div class="shop-part-skeleton sk-shop-sidebar" id="shop-sidebar-skeleton" aria-hidden="true">
                <!-- Sidebar Header: Filters Title & Clear All -->
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; padding-bottom: 14px; border-bottom: 1px solid #F1F5F9;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div class="skeleton-shimmer" style="width: 18px; height: 18px; border-radius: 4px;"></div>
                        <div class="skeleton-shimmer" style="width: 80px; height: 20px; border-radius: 5px;"></div>
                    </div>
                    <div class="skeleton-shimmer" style="width: 55px; height: 14px; border-radius: 4px;"></div>
                </div>

                <!-- Filter Block 1: Categories -->
                <div style="margin-bottom: 22px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                        <div class="skeleton-shimmer" style="width: 95px; height: 16px; border-radius: 4px;"></div>
                        <div class="skeleton-shimmer" style="width: 14px; height: 14px; border-radius: 3px;"></div>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 9px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; height: 28px;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div class="skeleton-shimmer" style="width: 16px; height: 16px; border-radius: 4px;"></div>
                                <div class="skeleton-shimmer" style="width: 95px; height: 14px; border-radius: 4px;"></div>
                            </div>
                            <div class="skeleton-shimmer" style="width: 26px; height: 18px; border-radius: 9999px;"></div>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; height: 28px;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div class="skeleton-shimmer" style="width: 16px; height: 16px; border-radius: 4px;"></div>
                                <div class="skeleton-shimmer" style="width: 115px; height: 14px; border-radius: 4px;"></div>
                            </div>
                            <div class="skeleton-shimmer" style="width: 22px; height: 18px; border-radius: 9999px;"></div>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; height: 28px;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div class="skeleton-shimmer" style="width: 16px; height: 16px; border-radius: 4px;"></div>
                                <div class="skeleton-shimmer" style="width: 85px; height: 14px; border-radius: 4px;"></div>
                            </div>
                            <div class="skeleton-shimmer" style="width: 24px; height: 18px; border-radius: 9999px;"></div>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; height: 28px;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div class="skeleton-shimmer" style="width: 16px; height: 16px; border-radius: 4px;"></div>
                                <div class="skeleton-shimmer" style="width: 130px; height: 14px; border-radius: 4px;"></div>
                            </div>
                            <div class="skeleton-shimmer" style="width: 20px; height: 18px; border-radius: 9999px;"></div>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; height: 28px;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div class="skeleton-shimmer" style="width: 16px; height: 16px; border-radius: 4px;"></div>
                                <div class="skeleton-shimmer" style="width: 100px; height: 14px; border-radius: 4px;"></div>
                            </div>
                            <div class="skeleton-shimmer" style="width: 24px; height: 18px; border-radius: 9999px;"></div>
                        </div>
                    </div>
                </div>

                <!-- Filter Block 2: Price Range (Dual Slider) -->
                <div style="margin-bottom: 22px; padding-top: 14px; border-top: 1px solid #F1F5F9;">
                    <div class="skeleton-shimmer" style="width: 90px; height: 16px; border-radius: 4px; margin-bottom: 14px;"></div>
                    <div class="skeleton-shimmer" style="width: 100%; height: 6px; border-radius: 9999px; margin-bottom: 14px;"></div>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="skeleton-shimmer" style="width: 68px; height: 26px; border-radius: 6px;"></div>
                        <div class="skeleton-shimmer" style="width: 82px; height: 26px; border-radius: 6px;"></div>
                    </div>
                </div>

                <!-- Filter Block 3: Brand -->
                <div style="margin-bottom: 22px; padding-top: 14px; border-top: 1px solid #F1F5F9;">
                    <div class="skeleton-shimmer" style="width: 60px; height: 16px; border-radius: 4px; margin-bottom: 12px;"></div>
                    <div style="display: flex; flex-direction: column; gap: 8px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; height: 28px;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div class="skeleton-shimmer" style="width: 16px; height: 16px; border-radius: 4px;"></div>
                                <div class="skeleton-shimmer" style="width: 80px; height: 14px; border-radius: 4px;"></div>
                            </div>
                            <div class="skeleton-shimmer" style="width: 22px; height: 18px; border-radius: 9999px;"></div>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; height: 28px;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div class="skeleton-shimmer" style="width: 16px; height: 16px; border-radius: 4px;"></div>
                                <div class="skeleton-shimmer" style="width: 68px; height: 14px; border-radius: 4px;"></div>
                            </div>
                            <div class="skeleton-shimmer" style="width: 20px; height: 18px; border-radius: 9999px;"></div>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; height: 28px;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div class="skeleton-shimmer" style="width: 16px; height: 16px; border-radius: 4px;"></div>
                                <div class="skeleton-shimmer" style="width: 95px; height: 14px; border-radius: 4px;"></div>
                            </div>
                            <div class="skeleton-shimmer" style="width: 24px; height: 18px; border-radius: 9999px;"></div>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; height: 28px;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div class="skeleton-shimmer" style="width: 16px; height: 16px; border-radius: 4px;"></div>
                                <div class="skeleton-shimmer" style="width: 74px; height: 14px; border-radius: 4px;"></div>
                            </div>
                            <div class="skeleton-shimmer" style="width: 20px; height: 18px; border-radius: 9999px;"></div>
                        </div>
                    </div>
                </div>

                <!-- Filter Block 4: Rating -->
                <div style="padding-top: 14px; border-top: 1px solid #F1F5F9;">
                    <div class="skeleton-shimmer" style="width: 60px; height: 16px; border-radius: 4px; margin-bottom: 12px;"></div>
                    <div style="display: flex; flex-direction: column; gap: 8px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; height: 26px;">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <div class="skeleton-shimmer" style="width: 72px; height: 13px; border-radius: 3px;"></div>
                                <div class="skeleton-shimmer" style="width: 48px; height: 12px; border-radius: 3px;"></div>
                            </div>
                            <div class="skeleton-shimmer" style="width: 22px; height: 16px; border-radius: 9999px;"></div>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; height: 26px;">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <div class="skeleton-shimmer" style="width: 72px; height: 13px; border-radius: 3px;"></div>
                                <div class="skeleton-shimmer" style="width: 70px; height: 12px; border-radius: 3px;"></div>
                            </div>
                            <div class="skeleton-shimmer" style="width: 20px; height: 16px; border-radius: 9999px;"></div>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; height: 26px;">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <div class="skeleton-shimmer" style="width: 72px; height: 13px; border-radius: 3px;"></div>
                                <div class="skeleton-shimmer" style="width: 70px; height: 12px; border-radius: 3px;"></div>
                            </div>
                            <div class="skeleton-shimmer" style="width: 18px; height: 16px; border-radius: 9999px;"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="filter-card-head">
                <span class="filter-head-title">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#0F172A" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="21" x2="4" y2="14"></line><line x1="4" y1="10" x2="4" y2="3"></line><line x1="12" y1="21" x2="12" y2="12"></line><line x1="12" y1="8" x2="12" y2="3"></line><line x1="20" y1="21" x2="20" y2="16"></line><line x1="20" y1="12" x2="20" y2="3"></line><line x1="1" y1="14" x2="7" y2="14"></line><line x1="9" y1="8" x2="15" y2="8"></line><line x1="17" y1="16" x2="23" y2="16"></line></svg>
                    <span>Filters</span>
                </span>
                <a href="<?= url('/products') ?>" class="clear-all-link">
                    Clear All
                </a>
            </div>

            <form action="<?= url($currentCategory ? '/category/' . \App\Core\View::e($currentCategory->slug) : '/products') ?>" method="GET" id="filter-form">
                <?php if ($search !== ''): ?>
                    <input type="hidden" name="q" value="<?= \App\Core\View::e($search) ?>">
                <?php endif; ?>
                <input type="hidden" name="sort" value="<?= \App\Core\View::e($sort) ?>">
                <input type="hidden" name="view" value="<?= \App\Core\View::e($viewMode) ?>">

                <!-- SECTION 1: CATEGORIES -->
                <div class="filter-section-block">
                    <div class="filter-section-head-row" onclick="toggleFilterCollapse('filterCategoryList', this)">
                        <span class="filter-section-heading">Categories</span>
                        <svg class="section-collapse-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"></polyline></svg>
                    </div>
                    <div class="filter-section-body" id="filterCategoryList">
                        <!-- All Products Option -->
                        <?php $isAllCatActive = empty($currentCategory) && empty($request->query('category')); ?>
                        <a href="<?= $buildFilterUrl(['category' => null]) ?>" class="filter-option-row <?= $isAllCatActive ? 'is-selected' : '' ?>">
                            <div class="filter-option-left">
                                <span class="custom-chk <?= $isAllCatActive ? 'checked' : '' ?>">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                </span>
                                <span class="filter-option-name">All Products</span>
                            </div>
                            <span class="filter-count-pill"><?= (int) ($totalCatalogCount ?? $totalProducts) ?></span>
                        </a>

                        <!-- Categories from database -->
                        <?php foreach ($categoriesTree as $cat): ?>
                            <?php $isCatActive = ($currentCategory && $currentCategory->id === $cat->id) || ($request->query('category') === $cat->slug); ?>
                            <a href="<?= $buildFilterUrl(['category' => $isCatActive ? null : $cat->slug]) ?>" class="filter-option-row <?= $isCatActive ? 'is-selected' : '' ?>">
                                <div class="filter-option-left">
                                    <span class="custom-chk <?= $isCatActive ? 'checked' : '' ?>">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    </span>
                                    <span class="filter-option-name"><?= \App\Core\View::e($cat->name) ?></span>
                                </div>
                                <span class="filter-count-pill"><?= (int) ($cat->product_count ?? 0) ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- SECTION 2: PRICE RANGE (DUAL SLIDER IN ORANGE) -->
                <div class="filter-section-block">
                    <div class="filter-section-head-row">
                        <span class="filter-section-heading">Price Range</span>
                    </div>
                    <div class="filter-section-body">
                        <div class="dual-slider-container">
                            <div class="dual-slider-track-bg"></div>
                            <div class="dual-slider-track-fill" id="dualSliderFill"></div>
                            <input 
                                type="range" 
                                id="rangeMin" 
                                min="0" 
                                max="<?= (int) max(100000, ($priceRange['max_price'] ?? 500000)) ?>" 
                                value="<?= (int) ($minPrice ?? 0) ?>" 
                                step="1000"
                                class="slider-range-thumb"
                                oninput="onPriceSliderChange()"
                                onchange="applyPriceFilterSubmit()"
                            >
                            <input 
                                type="range" 
                                id="rangeMax" 
                                min="0" 
                                max="<?= (int) max(100000, ($priceRange['max_price'] ?? 500000)) ?>" 
                                value="<?= (int) ($maxPrice ?? max(100000, ($priceRange['max_price'] ?? 500000))) ?>" 
                                step="1000"
                                class="slider-range-thumb"
                                oninput="onPriceSliderChange()"
                                onchange="applyPriceFilterSubmit()"
                            >
                        </div>
                        <div class="price-range-indicators">
                            <span class="price-ind-min" id="labelMinPrice">৳ <?= number_format($minPrice ?? 0) ?></span>
                            <span class="price-ind-max" id="labelMaxPrice">৳ <?= number_format($maxPrice ?? max(100000, ($priceRange['max_price'] ?? 500000))) ?>+</span>
                        </div>
                        <input type="hidden" name="min_price" id="filterInputMinPrice" value="<?= $minPrice !== null ? (int) $minPrice : '' ?>">
                        <input type="hidden" name="max_price" id="filterInputMaxPrice" value="<?= $maxPrice !== null ? (int) $maxPrice : '' ?>">
                    </div>
                </div>

                <!-- SECTION 3: BRAND (DYNAMIC FROM DATABASE) -->
                <div class="filter-section-block">
                    <div class="filter-section-head-row">
                        <span class="filter-section-heading">Brand</span>
                    </div>
                    <div class="filter-section-body">
                        <div class="brands-options-scroll">
                            <?php foreach ($allBrands as $brandItem): ?>
                                <?php 
                                    $bSlug = is_array($brandItem) ? ($brandItem['slug'] ?? '') : ($brandItem->slug ?? '');
                                    $bName = is_array($brandItem) ? ($brandItem['name'] ?? '') : ($brandItem->name ?? '');
                                    $bCount = is_array($brandItem) ? ($brandItem['product_count'] ?? 0) : ($brandItem->product_count ?? 0);
                                    $isBChecked = in_array($bSlug, (array) ($selectedBrands ?? []), true);
                                ?>
                                <label class="filter-option-row <?= $isBChecked ? 'is-selected' : '' ?>">
                                    <div class="filter-option-left">
                                        <input 
                                            type="checkbox" 
                                            name="brands[]" 
                                            value="<?= \App\Core\View::e($bSlug) ?>" 
                                            <?= $isBChecked ? 'checked' : '' ?>
                                            onchange="document.getElementById('filter-form').submit();"
                                            class="filter-native-chk"
                                        >
                                        <span class="custom-chk <?= $isBChecked ? 'checked' : '' ?>">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        </span>
                                        <span class="filter-option-name"><?= \App\Core\View::e($bName) ?></span>
                                    </div>
                                    <span class="filter-count-pill"><?= (int) $bCount ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- SECTION 4: RATING -->
                <div class="filter-section-block">
                    <div class="filter-section-head-row">
                        <span class="filter-section-heading">Rating</span>
                    </div>
                    <div class="filter-section-body">
                        <?php for ($star = 5; $star >= 1; $star--): ?>
                            <?php 
                                $isStarActive = ($rating !== null && (int)$rating === $star);
                                $starCount = $ratingCounts[$star] ?? 0;
                            ?>
                            <a href="<?= $buildFilterUrl(['rating' => $isStarActive ? null : $star]) ?>" class="filter-option-row <?= $isStarActive ? 'is-selected' : '' ?>">
                                <div class="filter-option-left">
                                    <div class="stars-gold-row">
                                        <?php for ($s = 1; $s <= 5; $s++): ?>
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="<?= $s <= $star ? '#F59E0B' : '#E2E8F0' ?>" stroke="<?= $s <= $star ? '#F59E0B' : '#CBD5E1' ?>" stroke-width="1.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                                        <?php endfor; ?>
                                    </div>
                                    <span class="filter-option-name" style="margin-left: 6px;"><?= $star === 5 ? '5 Star' : "{$star} Star &amp; Up" ?></span>
                                </div>
                                <span class="filter-count-pill"><?= (int) $starCount ?></span>
                            </a>
                        <?php endfor; ?>
                    </div>
                </div>

            </form>
        </aside>

        <!-- ==========================================
             RIGHT SECTION: TOOLBAR + CHIPS + PRODUCTS
             ========================================== -->
        <main style="min-width: 0;">
            
            <!-- Top Toolbar -->
            <div class="shop-toolbar" style="position: relative; overflow: hidden;">
                <!-- Part 4: Top Toolbar Dedicated Skeleton -->
                <div class="shop-part-skeleton sk-shop-toolbar-overlay" id="shop-toolbar-skeleton" aria-hidden="true">
                    <div class="skeleton-shimmer" style="width: 210px; max-width: 45%; height: 20px; border-radius: 6px;"></div>
                    <div style="display: flex; align-items: center; gap: 14px;">
                        <div class="skeleton-shimmer" style="width: 160px; height: 38px; border-radius: 8px;"></div>
                        <div class="skeleton-shimmer" style="width: 72px; height: 38px; border-radius: 8px;"></div>
                    </div>
                </div>

                <div class="toolbar-stats">
                    Showing <strong style="color: #FF6B00; font-weight: 800;"><?= count($products) ?></strong> of <strong><?= $totalProducts ?></strong> products found
                </div>

                <div class="toolbar-actions">
                    <!-- Mobile Filter Trigger -->
                    <button 
                        type="button" 
                        class="btn btn-secondary btn-sm show-mobile shop-mobile-filter-btn" 
                        onclick="document.getElementById('mobile-filter-drawer').classList.add('active')"
                        aria-label="Open Filter Menu"
                    >
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="21" x2="4" y2="14"></line><line x1="4" y1="10" x2="4" y2="3"></line><line x1="12" y1="21" x2="12" y2="12"></line><line x1="12" y1="8" x2="12" y2="3"></line><line x1="20" y1="21" x2="20" y2="16"></line><line x1="20" y1="12" x2="20" y2="3"></line><line x1="1" y1="14" x2="7" y2="14"></line><line x1="9" y1="8" x2="15" y2="8"></line><line x1="17" y1="16" x2="23" y2="16"></line></svg>
                        <span>Filters</span> <?= !empty($activeFilters) ? '<span class="mobile-badge">' . count($activeFilters) . '</span>' : '' ?>
                    </button>

                    <!-- Sort Dropdown -->
                    <div class="sort-select-wrap">
                        <label for="sort-dropdown" class="hide-mobile" style="font-weight: 600; color: var(--text-secondary);">Sort by:</label>
                        <div style="position: relative;">
                            <select 
                                id="sort-dropdown" 
                                class="sort-select" 
                                onchange="applyShopSort(this.value);"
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

            <!-- Products Grid or List Container -->
            <div class="catalog-products-container" style="position: relative; min-height: 480px;">
                <!-- Part 5: Catalog Products Grid Dedicated Skeleton (8 Cards) -->
                <div class="shop-part-skeleton sk-shop-grid" id="shop-skeleton-loader" aria-hidden="true">
                    <?php for ($sI = 0; $sI < 8; $sI++): ?>
                        <div class="skeleton-product-card" aria-hidden="true">
                            <div class="skeleton-shimmer sk-thumb"></div>
                            <div class="sk-badge-row">
                                <div class="skeleton-shimmer sk-badge"></div>
                            </div>
                            <div class="skeleton-shimmer sk-brand"></div>
                            <div class="skeleton-shimmer sk-title-1"></div>
                            <div class="skeleton-shimmer sk-title-2"></div>
                            <div class="skeleton-shimmer sk-rating"></div>
                            <div class="sk-price-row">
                                <div class="skeleton-shimmer sk-price"></div>
                                <div class="skeleton-shimmer sk-btn"></div>
                            </div>
                        </div>
                    <?php endfor; ?>
                </div>

                <!-- Products Grid or List -->
                <?php if (!empty($products)): ?>
                    <?php if ($viewMode === 'list'): ?>
                        <div class="catalog-products-list">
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
            </div>

            <!-- Part 6: Pagination Dedicated Skeleton & Component -->
            <?php if (!empty($products) && $totalPages > 1): ?>
                <div class="shop-pagination-wrap" style="position: relative; margin-top: 48px; min-height: 44px;">
                    <div class="shop-part-skeleton sk-shop-pagination-overlay" id="shop-pagination-skeleton" aria-hidden="true">
                        <div class="skeleton-shimmer" style="width: 38px; height: 38px; border-radius: 10px;"></div>
                        <div class="skeleton-shimmer" style="width: 38px; height: 38px; border-radius: 10px;"></div>
                        <div class="skeleton-shimmer" style="width: 38px; height: 38px; border-radius: 10px;"></div>
                        <div class="skeleton-shimmer" style="width: 38px; height: 38px; border-radius: 10px;"></div>
                    </div>
                    <?php 
                        $currentPage = $page;
                        $totalPages = $totalPages;
                        $baseUrl = $currentCategory ? '/category/' . $currentCategory->slug : '/products';
                        $queryParams = $request->query();
                        require ROOT_PATH . '/resources/views/components/pagination.php'; 
                    ?>
                </div>
            <?php endif; ?>
        </main>
    </div>
</div>

<!-- ==========================================
     4. MOBILE FILTER DRAWER
     ========================================== -->
<div id="mobile-filter-drawer" class="mobile-filter-drawer">
    <div class="mobile-filter-backdrop" onclick="window.closeMobileFilterDrawer ? window.closeMobileFilterDrawer() : document.getElementById('mobile-filter-drawer').classList.remove('active')"></div>
    <div class="mobile-filter-content">
        <form action="<?= url($currentCategory ? '/category/' . \App\Core\View::e($currentCategory->slug) : '/products') ?>" method="GET" class="mobile-filter-form">
            <?php if ($search !== ''): ?>
                <input type="hidden" name="q" value="<?= \App\Core\View::e($search) ?>">
            <?php endif; ?>
            <input type="hidden" name="sort" value="<?= \App\Core\View::e($sort) ?>">
            <input type="hidden" name="view" value="<?= \App\Core\View::e($viewMode) ?>">

            <!-- 1. Drawer Header (Fixed at Top) -->
            <div class="mobile-filter-drawer-header">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#FF6B00" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="21" x2="4" y2="14"></line><line x1="4" y1="10" x2="4" y2="3"></line><line x1="12" y1="21" x2="12" y2="12"></line><line x1="12" y1="8" x2="12" y2="3"></line><line x1="20" y1="21" x2="20" y2="16"></line><line x1="20" y1="12" x2="20" y2="3"></line><line x1="1" y1="14" x2="7" y2="14"></line><line x1="9" y1="8" x2="15" y2="8"></line><line x1="17" y1="16" x2="23" y2="16"></line></svg>
                    <h3 style="font-size: 17px; font-weight: 800; color: #0F172A; margin: 0; letter-spacing: -0.01em;">Refine Products</h3>
                    <?php if (!empty($activeFilters)): ?>
                        <span class="filter-count-pill" style="background: #FFF7ED; color: #EA580C; font-weight: 700;"><?= count($activeFilters) ?></span>
                    <?php endif; ?>
                </div>
                <button 
                    type="button" 
                    class="mobile-filter-close-btn" 
                    onclick="window.closeMobileFilterDrawer ? window.closeMobileFilterDrawer() : document.getElementById('mobile-filter-drawer').classList.remove('active')"
                    aria-label="Close Filter Drawer"
                >
                    ✕
                </button>
            </div>

            <!-- 2. Scrollable Body (Smooth full vertical scrolling without nested traps) -->
            <div class="mobile-filter-drawer-body">
                <!-- Mobile Facet 1: Categories -->
                <div style="margin-bottom: 22px;">
                    <div style="font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #0F172A; margin-bottom: 10px;">
                        Categories
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 6px;">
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
                    <div style="font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #0F172A; margin-bottom: 10px;">
                        Price Range (BDT ৳)
                    </div>
                    <div style="display: flex; gap: 8px; align-items: center;">
                        <div style="position: relative; flex: 1;">
                            <input type="number" name="min_price" placeholder="Min ৳" value="<?= $minPrice !== null ? (int) $minPrice : '' ?>" class="form-input" style="width: 100%; height: 42px; border-radius: 10px; font-weight: 600;">
                        </div>
                        <span style="color: #94A3B8; font-weight: 600;">—</span>
                        <div style="position: relative; flex: 1;">
                            <input type="number" name="max_price" placeholder="Max ৳" value="<?= $maxPrice !== null ? (int) $maxPrice : '' ?>" class="form-input" style="width: 100%; height: 42px; border-radius: 10px; font-weight: 600;">
                        </div>
                    </div>
                </div>

                <!-- Mobile Facet 3: Availability -->
                <div style="margin-bottom: 22px;">
                    <div style="font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #0F172A; margin-bottom: 10px;">
                        Availability
                    </div>
                    <label style="display: flex; align-items: center; gap: 10px; font-size: 14px; color: #1E293B; cursor: pointer; padding: 6px 0;">
                        <input type="checkbox" name="availability" value="in_stock" <?= $availability === 'in_stock' ? 'checked' : '' ?> class="custom-filter-checkbox" style="accent-color: #FF6B00; width: 18px; height: 18px;">
                        <span style="font-weight: 600;">In Stock Only</span>
                    </label>
                </div>

                <!-- Mobile Facet 4: Brands -->
                <div style="margin-bottom: 22px;">
                    <div style="font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #0F172A; margin-bottom: 10px;">
                        Brands
                    </div>
                    <?php if (!empty($allBrands)): ?>
                        <div style="display: flex; flex-direction: column; gap: 8px;">
                            <?php foreach ($allBrands as $brandItem): ?>
                                <?php 
                                    $bSlug = is_array($brandItem) ? ($brandItem['slug'] ?? '') : ($brandItem->slug ?? '');
                                    $bName = is_array($brandItem) ? ($brandItem['name'] ?? '') : ($brandItem->name ?? '');
                                    $isBChecked = in_array($bSlug, (array) ($selectedBrands ?? []), true);
                                ?>
                                <label style="display: flex; align-items: center; gap: 10px; font-size: 13.5px; color: #1E293B; cursor: pointer; padding: 3px 0;">
                                    <input type="checkbox" name="brands[]" value="<?= \App\Core\View::e($bSlug) ?>" <?= $isBChecked ? 'checked' : '' ?> class="custom-filter-checkbox" style="accent-color: #FF6B00; width: 17px; height: 17px;">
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

                <!-- Mobile Facet 5: Customer Rating -->
                <div style="margin-bottom: 14px;">
                    <div style="font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #0F172A; margin-bottom: 10px;">
                        Rating
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <?php for ($star = 5; $star >= 3; $star--): ?>
                            <?php 
                                $isStarActive = ($rating !== null && (int)$rating === $star);
                            ?>
                            <label style="display: flex; align-items: center; gap: 10px; font-size: 13.5px; color: #1E293B; cursor: pointer; padding: 4px 0;">
                                <input type="radio" name="rating" value="<?= $star ?>" <?= $isStarActive ? 'checked' : '' ?> style="accent-color: #FF6B00; width: 16px; height: 16px;">
                                <span style="display: inline-flex; align-items: center; gap: 4px;">
                                    <span style="color: #F59E0B; letter-spacing: 1px;">★</span>
                                    <span style="font-weight: 600;"><?= $star === 5 ? '5 Star Only' : "{$star} Stars & Up" ?></span>
                                </span>
                            </label>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>

            <!-- 3. Sticky Bottom Apply & Reset Actions (Fixed at Bottom) -->
            <div class="mobile-filter-footer-sticky">
                <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center; height: 46px; font-weight: 700; border-radius: 12px; background: #FF6B00; border: none; box-shadow: 0 4px 14px rgba(255, 107, 0, 0.3); font-size: 15px;">
                    Apply Filters
                </button>
                <a href="<?= $resetUrl ?>" class="btn btn-secondary" style="height: 46px; border-radius: 12px; font-weight: 600; padding: 0 20px; display: flex; align-items: center; justify-content: center;">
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
    gap: 18px;
}
@media (min-width: 1280px) {
    .catalog-products-grid {
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }
}
@media (max-width: 1279px) and (min-width: 992px) {
    .catalog-products-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
    }
}
@media (max-width: 991px) and (min-width: 641px) {
    .catalog-products-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
    }
}
@media (max-width: 640px) {
    .catalog-products-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }
}
@media (max-width: 340px) {
    .catalog-products-grid {
        grid-template-columns: 1fr;
        gap: 12px;
    }
}

.view-toggle-btn.active, .view-toggle-btn:hover {
    background: #FFFFFF !important;
    color: #FF6B00 !important;
    box-shadow: 0 1px 4px rgba(255, 107, 0, 0.25) !important;
}

/* --- SCREENSHOT PRODUCT CARD STYLES --- */
.product-card {
    background: #FFFFFF;
    border: 1px solid #F1F5F9;
    border-radius: 16px;
    padding: 16px;
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: all 0.25s ease;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    overflow: hidden;
}
.product-card:hover {
    transform: translateY(-3px);
    border-color: #E2E8F0;
    box-shadow: 0 10px 24px -4px rgba(15, 23, 42, 0.07);
}
.card-wishlist-btn {
    position: absolute;
    top: 14px;
    right: 14px;
    z-index: 4;
    background: transparent;
    border: none;
    padding: 4px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #94A3B8;
    transition: all 0.2s ease;
}
.card-wishlist-btn:hover {
    color: #EF4444;
    transform: scale(1.15);
}
.card-wishlist-btn.active {
    color: #EF4444;
}
.card-wishlist-btn.active svg {
    fill: #EF4444;
}
.card-thumb-link {
    width: 100%;
    height: 155px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 12px;
    text-decoration: none;
    overflow: hidden;
    position: relative;
}
.card-thumb-img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
    transition: transform 0.3s ease;
}
.product-card:hover .card-thumb-img {
    transform: scale(1.05);
}
.card-thumb-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #F8FAFC;
    border-radius: 10px;
}
.card-content-wrap {
    display: flex;
    flex-direction: column;
    flex: 1;
}
.card-badges-row {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
    margin-bottom: 8px;
    min-height: 22px;
}
.card-badge {
    font-size: 11px;
    font-weight: 700;
    padding: 2.5px 8px;
    border-radius: 9999px;
    display: inline-flex;
    align-items: center;
    line-height: 1.2;
}
.card-badge-discount {
    background: #FFF7ED;
    color: #EA580C;
    border: 1px solid #FFEDD5;
}
.card-badge-featured {
    background: #EFF6FF;
    color: #2563EB;
    border: 1px solid #DBEAFE;
}
.card-badge-bestseller {
    background: #DCFCE7;
    color: #16A34A;
    border: 1px solid #BBF7D0;
}
.card-badge-new {
    background: #F3E8FF;
    color: #9333EA;
    border: 1px solid #E9D5FF;
    padding: 2.5px 10px;
}
.card-badge-danger {
    background: #FEF2F2;
    color: #DC2626;
    border: 1px solid #FEE2E2;
}
.card-brand-name {
    font-size: 11px;
    font-weight: 700;
    color: #94A3B8;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    margin-bottom: 4px;
}
.card-product-title {
    font-size: 14.5px;
    font-weight: 800;
    color: #0F172A;
    line-height: 1.35;
    margin: 0 0 6px 0;
    height: 38px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
}
.card-product-title a {
    color: inherit;
    text-decoration: none;
    transition: color 0.15s;
}
.card-product-title a:hover {
    color: #FF6B00;
}
.card-rating-row {
    display: flex;
    align-items: center;
    gap: 4px;
    margin-bottom: 8px;
    font-size: 12px;
}
.card-stars {
    color: #F59E0B;
    font-size: 11px;
    letter-spacing: 1px;
}
.card-rating-score {
    font-weight: 700;
    color: #475569;
    font-size: 12px;
    margin-left: 2px;
}
.card-review-count {
    color: #94A3B8;
    font-size: 12px;
}
.card-price-row {
    display: flex;
    align-items: baseline;
    gap: 6px;
    margin-bottom: 14px;
}
.card-price-current {
    color: #059669;
    font-size: 16px;
    font-weight: 800;
    letter-spacing: -0.01em;
}
.card-price-old {
    color: #94A3B8;
    font-size: 12.5px;
    text-decoration: line-through;
    font-weight: 500;
}
.card-footer-action {
    margin-top: auto;
}
.btn-card-cart {
    width: 100%;
    height: 38px;
    background: #FFFFFF;
    border: 1.5px solid #FFEDD5;
    border-radius: 10px;
    color: #FF6B00;
    font-size: 13px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
}
.btn-card-cart:hover {
    background: #FFF7ED;
    border-color: #FF6B00;
    color: #FF6B00;
    box-shadow: 0 2px 8px rgba(255, 107, 0, 0.15);
}
.btn-card-cart.disabled {
    background: #F8FAFC;
    border-color: #E2E8F0;
    color: #94A3B8;
    cursor: not-allowed;
}

/* List View Container & Styles */
.catalog-products-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
}
.catalog-products-list .product-card {
    flex-direction: row;
    align-items: center;
    gap: 20px;
    padding: 16px 20px;
}
.catalog-products-list .card-thumb-link {
    width: 140px;
    height: 120px;
    flex-shrink: 0;
    margin-bottom: 0;
}
.catalog-products-list .card-content-wrap {
    flex: 1;
}
.catalog-products-list .card-footer-action {
    width: 170px;
    flex-shrink: 0;
    margin-top: 0;
}

/* Mobile & Tablet Product Card Responsive Overrides */
@media (max-width: 640px) {
    .product-card {
        padding: 10px 10px 12px 10px;
        border-radius: 12px;
    }
    .card-thumb-link {
        height: 125px;
        margin-bottom: 8px;
    }
    .card-wishlist-btn {
        top: 6px;
        right: 6px;
        padding: 4px;
    }
    .card-wishlist-btn svg {
        width: 15px;
        height: 15px;
    }
    .card-badges-row {
        gap: 4px;
        margin-bottom: 4px;
        min-height: 18px;
    }
    .card-badge {
        font-size: 9px;
        padding: 1.5px 5px;
    }
    .card-brand-name {
        font-size: 9.5px;
        margin-bottom: 2px;
    }
    .card-product-title {
        font-size: 12.5px;
        line-height: 1.3;
        margin: 0 0 4px 0;
        height: 32px;
    }
    .card-rating-row {
        gap: 2px;
        margin-bottom: 4px;
        font-size: 10.5px;
    }
    .card-stars {
        font-size: 9.5px;
        letter-spacing: 0.5px;
    }
    .card-rating-score, .card-review-count {
        font-size: 10.5px;
    }
    .card-price-row {
        gap: 4px;
        margin-bottom: 8px;
    }
    .card-price-current {
        font-size: 14px;
    }
    .card-price-old {
        font-size: 11px;
    }
    .btn-card-cart {
        height: 32px;
        font-size: 11.5px;
        border-radius: 8px;
        padding: 0 4px;
        gap: 4px;
    }
    .btn-card-cart svg {
        width: 12px;
        height: 12px;
    }
    .skeleton-product-card {
        padding: 10px 10px 12px 10px;
        min-height: 270px;
    }
    .skeleton-product-card .sk-thumb {
        height: 125px;
        margin-bottom: 8px;
    }

    /* List view on mobile stacks neatly */
    .catalog-products-list .product-card {
        flex-direction: column;
        align-items: stretch;
        gap: 8px;
        padding: 12px;
    }
    .catalog-products-list .card-thumb-link {
        width: 100%;
        height: 140px;
    }
    .catalog-products-list .card-footer-action {
        width: 100%;
    }
}

/* Pagination Styles (Screenshot Design) */
.pagination {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    list-style: none;
    margin-top: 36px;
    padding: 0;
}
.page-item .page-link {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border-radius: 50% !important;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    color: #475569;
    font-size: 13.5px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s ease;
}
.page-item .page-link:hover {
    background: #F8FAFC;
    border-color: #CBD5E1;
    color: #0F172A;
}
.page-item.active .page-link {
    background: #FF6B00 !important;
    border-color: #FF6B00 !important;
    color: #FFFFFF !important;
    box-shadow: 0 2px 8px rgba(255, 107, 0, 0.3) !important;
}

/* --- SCREENSHOT 2 SIDEBAR STYLES --- */
.shop-sidebar {
    position: sticky;
    top: 96px;
    background: #FFFFFF;
    border: 1px solid #F1F5F9;
    border-radius: 20px;
    padding: 24px 22px;
    max-height: calc(100vh - 110px);
    overflow-y: auto !important;
    overflow-x: hidden !important;
    overscroll-behavior: contain;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: thin;
    scrollbar-color: rgba(234, 88, 12, 0.35) transparent;
    box-shadow: 0 4px 24px -2px rgba(15, 23, 42, 0.04);
}
.shop-sidebar:has(#shop-sidebar-skeleton:not(.is-hidden)) {
    overflow-y: hidden !important;
}
.shop-sidebar::-webkit-scrollbar {
    width: 6px;
}
.shop-sidebar::-webkit-scrollbar-track {
    background: #F8FAFC;
    border-radius: 8px;
}
.shop-sidebar::-webkit-scrollbar-thumb {
    background: #CBD5E1;
    border-radius: 8px;
    transition: background 0.2s ease;
}
.shop-sidebar::-webkit-scrollbar-thumb:hover {
    background: #EA580C;
}
.filter-card-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 22px;
    padding-bottom: 16px;
    border-bottom: 1px solid #F1F5F9;
}
.filter-head-title {
    font-size: 16px;
    font-weight: 800;
    color: #0F172A;
    display: flex;
    align-items: center;
    gap: 8px;
    letter-spacing: -0.01em;
}
.clear-all-link {
    font-size: 13px;
    font-weight: 700;
    color: #FF6B00 !important;
    text-decoration: none;
    transition: opacity 0.2s;
}
.clear-all-link:hover {
    opacity: 0.8;
    text-decoration: underline;
}
.filter-section-block {
    margin-bottom: 24px;
}
.filter-section-head-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 12px;
    cursor: pointer;
    user-select: none;
}
.filter-section-heading {
    font-size: 14px;
    font-weight: 700;
    color: #0F172A;
    letter-spacing: -0.01em;
}
.section-collapse-chevron {
    color: #94A3B8;
    transition: transform 0.2s ease;
}
.section-collapse-chevron.collapsed {
    transform: rotate(180deg);
}
.filter-option-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 6.5px 0;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.15s ease;
    user-select: none;
}
.filter-option-left {
    display: flex;
    align-items: center;
    gap: 9px;
    min-width: 0;
    flex: 1;
}
.filter-option-name {
    font-size: 13.5px;
    font-weight: 500;
    color: #334155;
    transition: color 0.15s;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.filter-option-row:hover .filter-option-name {
    color: #0F172A;
}
.filter-option-row.is-selected .filter-option-name {
    color: #0F172A;
    font-weight: 700;
}
.filter-native-chk {
    position: absolute;
    opacity: 0;
    pointer-events: none;
    width: 0;
    height: 0;
}
.custom-chk {
    width: 17px;
    height: 17px;
    border-radius: 4px;
    border: 1.5px solid #CBD5E1;
    background: #FFFFFF;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: all 0.15s ease;
}
.custom-chk svg {
    width: 12px;
    height: 12px;
    stroke: #FFFFFF;
    display: none;
}
.custom-chk.checked {
    background: #FF6B00;
    border-color: #FF6B00;
}
.custom-chk.checked svg {
    display: block;
}
.filter-count-pill {
    background: #EEF2F6;
    color: #64748B;
    font-size: 11px;
    font-weight: 600;
    padding: 2px 8px;
    border-radius: 9999px;
    flex-shrink: 0;
}
.brands-options-scroll {
    max-height: none;
    overflow: visible;
    height: auto;
}

/* Dual Range Slider in Orange */
.dual-slider-container {
    position: relative;
    height: 24px;
    display: flex;
    align-items: center;
    margin: 8px 0 6px 0;
}
.dual-slider-track-bg {
    position: absolute;
    width: 100%;
    height: 4px;
    background: #FFEDD5;
    border-radius: 4px;
}
.dual-slider-track-fill {
    position: absolute;
    height: 4px;
    background: #FF6B00;
    border-radius: 4px;
}
.slider-range-thumb {
    position: absolute;
    width: 100%;
    height: 4px;
    background: none;
    pointer-events: none;
    -webkit-appearance: none;
    margin: 0;
}
.slider-range-thumb::-webkit-slider-thumb {
    pointer-events: auto;
    -webkit-appearance: none;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: #FFFFFF;
    border: 3px solid #FF6B00;
    cursor: pointer;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.15);
    transition: transform 0.15s ease;
}
.slider-range-thumb::-webkit-slider-thumb:hover {
    transform: scale(1.15);
}
.slider-range-thumb::-moz-range-thumb {
    pointer-events: auto;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: #FFFFFF;
    border: 3px solid #FF6B00;
    cursor: pointer;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.15);
}
.price-range-indicators {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 4px;
}
.price-ind-min {
    font-size: 13px;
    font-weight: 700;
    color: #FF6B00;
}
.price-ind-max {
    font-size: 13px;
    font-weight: 700;
    color: #475569;
}
.stars-gold-row {
    display: flex;
    align-items: center;
    gap: 2px;
}

/* Sidebar Promo Free Shipping Banner */
.sidebar-promo-banner {
    background: #FFFDF9;
    border: 1px solid #FFEDD5;
    border-radius: 16px;
    padding: 16px;
    margin-top: 24px;
    display: flex;
    gap: 12px;
    align-items: flex-start;
}
.promo-icon-circle {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: #FFF7ED;
    border: 1px solid #FFEDD5;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.promo-title {
    font-size: 14px;
    font-weight: 800;
    color: #1E293B;
    margin-bottom: 2px;
}
.promo-subtitle {
    font-size: 12px;
    color: #64748B;
    margin-bottom: 8px;
}
.promo-cta-link {
    font-size: 12.5px;
    font-weight: 700;
    color: #FF6B00;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    transition: gap 0.2s;
}
.promo-cta-link:hover {
    gap: 7px;
}

/* ============================================================
   RESPONSIVE PRODUCTION SYSTEM FOR PRODUCTS & CATALOG PAGE
   ============================================================ */

/* Mobile Filter Trigger Button */
.shop-mobile-filter-btn {
    display: none !important;
}
@media (max-width: 1024px) {
    .shop-mobile-filter-btn {
        display: inline-flex !important;
        align-items: center;
        gap: 8px;
        font-weight: 700;
        height: 38px;
        padding: 0 14px;
        border-radius: 10px;
        border: 1.5px solid #FFEDD5;
        background: #FFF7ED;
        color: #EA580C;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .shop-mobile-filter-btn:hover {
        background: #FFEDD5;
        border-color: #EA580C;
    }
}

/* Mobile & Tablet Left Filter Off-Canvas Drawer System */
.mobile-filter-drawer {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 1200;
}
.mobile-filter-drawer.active {
    display: block;
}
.mobile-filter-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.55);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    transition: opacity 0.3s ease;
    animation: fadeInBackdrop 0.25s ease forwards;
    z-index: 1201;
}
.mobile-filter-content {
    position: fixed;
    top: 0;
    left: 0;
    bottom: 0;
    width: 320px;
    max-width: 86vw;
    height: 100%;
    height: 100vh;
    height: 100dvh;
    background: #FFFFFF;
    border-right: 1px solid #E2E8F0;
    border-radius: 0 20px 20px 0;
    padding: 0;
    margin: 0;
    box-shadow: 10px 0 40px rgba(15, 23, 42, 0.22);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    z-index: 1202;
    animation: slideInFromLeft 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}
.mobile-filter-form {
    display: flex;
    flex-direction: column;
    height: 100%;
    width: 100%;
    min-height: 0;
    margin: 0;
    overflow: hidden;
}
.mobile-filter-drawer-header {
    flex-shrink: 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 20px;
    border-bottom: 1px solid #F1F5F9;
    background: #FFFFFF;
    z-index: 5;
}
.mobile-filter-drawer-body {
    flex: 1 1 auto;
    min-height: 0;
    overflow-y: auto !important;
    overscroll-behavior: contain;
    -webkit-overflow-scrolling: touch;
    padding: 18px 20px 24px 20px;
}
.mobile-filter-close-btn {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: #F1F5F9;
    border: none;
    color: #475569;
    font-size: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s;
}
.mobile-filter-close-btn:hover {
    background: #E2E8F0;
    color: #0F172A;
}
.mobile-filter-footer-sticky {
    flex-shrink: 0;
    padding: 14px 20px;
    background: #FFFFFF;
    border-top: 1px solid #F1F5F9;
    display: flex;
    gap: 10px;
    box-shadow: 0 -4px 14px rgba(0, 0, 0, 0.05);
    z-index: 10;
}
[data-theme="dark"] .mobile-filter-content,
[data-theme="dark"] .mobile-filter-drawer-header,
[data-theme="dark"] .mobile-filter-footer-sticky {
    background: #0F172A;
    border-color: #1E293B;
}
[data-theme="dark"] .mobile-filter-drawer-header h3 {
    color: #F8FAFC !important;
}
[data-theme="dark"] .mobile-filter-close-btn {
    background: #1E293B;
    color: #94A3B8;
}
[data-theme="dark"] .mobile-filter-close-btn:hover {
    background: #334155;
    color: #F8FAFC;
}

/* Tablet & Mobile Layout Adaptations */
@media (max-width: 1024px) {
    .shop-layout {
        grid-template-columns: 1fr !important;
        gap: 0 !important;
    }
    .shop-sidebar {
        display: none !important;
    }
}

@media (max-width: 768px) {
    .shop-main-container {
        padding-top: 16px !important;
        padding-bottom: 48px !important;
    }
    .shop-breadcrumbs-wrapper {
        margin-bottom: 16px !important;
        overflow-x: auto;
        white-space: nowrap;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
    }
    .shop-breadcrumbs-wrapper::-webkit-scrollbar {
        display: none;
    }
    .category-hero-card {
        padding: 22px 18px !important;
        margin-bottom: 20px !important;
        border-radius: 14px !important;
    }
    .catalog-header {
        margin-bottom: 20px !important;
    }
}

@media (max-width: 640px) {
    .shop-toolbar {
        padding: 10px 14px !important;
        border-radius: 12px !important;
        margin-bottom: 16px !important;
        gap: 10px !important;
    }
    .toolbar-stats {
        font-size: 12.5px !important;
        width: 100% !important;
    }
    .toolbar-actions {
        width: 100% !important;
        justify-content: space-between !important;
        gap: 8px !important;
    }
    .shop-mobile-filter-btn {
        height: 36px !important;
        padding: 0 10px !important;
        font-size: 12px !important;
    }
    .sort-select {
        height: 36px !important;
        padding: 6px 10px !important;
        font-size: 12px !important;
        max-width: 140px !important;
    }
    .view-toggle-btn {
        width: 34px !important;
        height: 34px !important;
    }
    .page-item .page-link {
        width: 32px !important;
        height: 32px !important;
        font-size: 12.5px !important;
    }
}
</style>

<script>
function onPriceSliderChange() {
    var minR = document.getElementById('rangeMin');
    var maxR = document.getElementById('rangeMax');
    if (!minR || !maxR) return;

    var minVal = parseInt(minR.value) || 0;
    var maxVal = parseInt(maxR.value) || 0;
    var totalMax = parseInt(minR.max) || 500000;

    if (minVal > maxVal) {
        var temp = minVal;
        minVal = maxVal;
        maxVal = temp;
    }

    var leftPercent = (minVal / totalMax) * 100;
    var rightPercent = 100 - (maxVal / totalMax) * 100;

    var fill = document.getElementById('dualSliderFill');
    if (fill) {
        fill.style.left = leftPercent + '%';
        fill.style.right = rightPercent + '%';
    }

    var minLbl = document.getElementById('labelMinPrice');
    var maxLbl = document.getElementById('labelMaxPrice');
    if (minLbl) minLbl.textContent = '৳ ' + minVal.toLocaleString();
    if (maxLbl) maxLbl.textContent = '৳ ' + maxVal.toLocaleString() + (maxVal >= totalMax ? '+' : '');

    var hMin = document.getElementById('filterInputMinPrice');
    var hMax = document.getElementById('filterInputMaxPrice');
    if (hMin) hMin.value = minVal > 0 ? minVal : '';
    if (hMax) hMax.value = maxVal < totalMax ? maxVal : '';
}

window.showShopSkeleton = function() {
    var skGrid = document.getElementById('shop-skeleton-loader');
    if (skGrid) {
        skGrid.style.display = '';
        skGrid.classList.remove('is-hidden');
    }
    var skToolbar = document.getElementById('shop-toolbar-skeleton');
    if (skToolbar) {
        skToolbar.style.display = '';
        skToolbar.classList.remove('is-hidden');
    }
    var grid = document.querySelector('.catalog-products-grid');
    if (grid && (!skGrid || skGrid.classList.contains('is-hidden'))) {
        grid.classList.add('is-loading-skeleton');
        var card = '<div class="skeleton-product-card" aria-hidden="true">' +
            '<div class="skeleton-shimmer sk-thumb"></div>' +
            '<div class="sk-badge-row">' +
                '<div class="skeleton-shimmer sk-badge"></div>' +
            '</div>' +
            '<div class="skeleton-shimmer sk-brand"></div>' +
            '<div class="skeleton-shimmer sk-title-1"></div>' +
            '<div class="skeleton-shimmer sk-title-2"></div>' +
            '<div class="skeleton-shimmer sk-rating"></div>' +
            '<div class="sk-price-row">' +
                '<div class="skeleton-shimmer sk-price"></div>' +
                '<div class="skeleton-shimmer sk-btn"></div>' +
            '</div>' +
        '</div>';
        var count = Math.max(4, grid.children.length || 8);
        var html = '';
        for (var i = 0; i < count; i++) {
            html += card;
        }
        grid.innerHTML = html;
    }
};

function applyShopSort(sortVal) {
    if (window.showShopSkeleton) window.showShopSkeleton();
    var targetUrl = '<?= $buildFilterUrl(['sort' => '__SORT__']) ?>'.replace('__SORT__', sortVal);
    location.href = targetUrl;
}

function applyPriceFilterSubmit() {
    if (window.showShopSkeleton) window.showShopSkeleton();
    var form = document.getElementById('filter-form');
    if (form) form.submit();
}

function toggleFilterCollapse(contentId, headerEl) {
    var content = document.getElementById(contentId);
    if (!content) return;
    var isHidden = content.style.display === 'none';
    content.style.display = isHidden ? 'block' : 'none';
    var chevron = headerEl.querySelector('.section-collapse-chevron');
    if (chevron) {
        chevron.classList.toggle('collapsed', !isHidden);
    }
}

document.addEventListener('DOMContentLoaded', function() {
    onPriceSliderChange();

    // Hook filter and pagination clicks for instant skeleton feedback
    var filterLinks = document.querySelectorAll('.category-tree-link, .filter-option-row, .filter-chip-remove, .clear-all-link, .pagination a');
    filterLinks.forEach(function(link) {
        link.addEventListener('click', function() {
            if (window.showShopSkeleton) window.showShopSkeleton();
        });
    });

    var filterForms = document.querySelectorAll('#filter-form, #mobile-filter-drawer form');
    filterForms.forEach(function(form) {
        form.addEventListener('submit', function() {
            if (window.showShopSkeleton) window.showShopSkeleton();
        });
    });
});

// Progressive Part-by-Part Shop Page Skeleton Dismiss Handler
(function() {
    function hideShopSkeletons() {
        var sb = document.querySelector('.shop-sidebar');
        if (sb) {
            sb.style.overflowY = 'auto';
        }
        var skeletons = document.querySelectorAll('.shop-part-skeleton');
        if (!skeletons || !skeletons.length) {
            if (sb) sb.style.overflowY = 'auto';
            return;
        }
        skeletons.forEach(function(sk, index) {
            setTimeout(function() {
                sk.classList.add('is-hidden');
                setTimeout(function() {
                    sk.style.display = 'none';
                    if (sb) sb.style.overflowY = 'auto';
                }, 350);
            }, index * 35);
        });
    }

    if (document.readyState === 'complete') {
        setTimeout(hideShopSkeletons, 180);
    } else {
        window.addEventListener('load', function() {
            setTimeout(hideShopSkeletons, 180);
        });
        setTimeout(hideShopSkeletons, 600);
    }
})();

// Mobile Filter Drawer State & Body Scroll Lock
window.openMobileFilterDrawer = function() {
    var drawer = document.getElementById('mobile-filter-drawer');
    if (drawer) {
        drawer.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
};
window.closeMobileFilterDrawer = function() {
    var drawer = document.getElementById('mobile-filter-drawer');
    if (drawer) {
        drawer.classList.remove('active');
        document.body.style.overflow = '';
    }
};
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        window.closeMobileFilterDrawer();
    }
});
</script>

