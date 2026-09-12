<?php
    /**
     * Customer Recently Viewed Products View (Step 20)
     * PRD Section 54: Recently Viewed (Max 8 products, Guest: Local storage, Logged-in: Database)
     * 
     * @var array<\App\Models\Product> $products
     * @var bool $isLoggedIn
     * @var array<\App\Models\Product> $recommended
     * @var array $breadcrumbs
     * @var string $pageTitle
     */
    use App\Core\View;
    $count = count($products);
?>

<div class="recently-viewed-page-container">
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

        <!-- Header Row -->
        <div class="recently-viewed-header-row">
            <div class="recently-viewed-title-wrap">
                <h1 class="recently-viewed-page-title">Recently Viewed</h1>
                <span class="recently-viewed-count-badge" id="recently-viewed-page-badge" style="<?= $count === 0 ? 'display: none;' : '' ?>">
                    <span id="recently-viewed-count-num"><?= $count ?></span> <?= $count === 1 ? 'Item' : 'Items' ?>
                </span>
            </div>

            <div class="recently-viewed-header-actions" id="recently-viewed-header-actions" style="<?= $count === 0 ? 'display: none;' : '' ?>">
                <button 
                    type="button" 
                    class="btn btn-ghost btn-sm" 
                    id="btn-page-clear-recent"
                    onclick="window.RecentlyViewed ? window.RecentlyViewed.clear() : null"
                    style="color: var(--status-danger); gap: 6px;"
                >
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="3 6 5 6 21 6"/>
                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                    </svg>
                    <span>Clear History</span>
                </button>

                <a href="/shop" class="btn btn-secondary btn-sm" style="gap: 6px;">
                    <span>Continue Shopping</span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="9 18 15 12 9 6"/>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Products Grid Container -->
        <div class="recently-viewed-content-area" id="recently-viewed-content-area">
            
            <div class="products-grid grid-4-col" id="recently-viewed-main-grid" style="<?= $count === 0 ? 'display: none;' : '' ?>">
                <?php foreach ($products as $product): ?>
                    <?php require ROOT_PATH . '/resources/views/components/product-card.php'; ?>
                <?php endforeach; ?>
            </div>

            <!-- Empty State (PRD Section 54) -->
            <div class="recently-viewed-empty-state" id="recently-viewed-empty-state" style="<?= $count > 0 ? 'display: none;' : '' ?>">
                <div class="recently-viewed-empty-icon-wrap">
                    <div class="recently-viewed-empty-icon-glow"></div>
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="var(--text-muted)" stroke-width="1.75">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12 6 12 12 16 14"/>
                    </svg>
                </div>

                <h2 class="recently-viewed-empty-title">No recently viewed products</h2>
                <p class="recently-viewed-empty-subtitle">You haven't explored any products yet. Browse our hardware catalog to get started.</p>

                <div class="recently-viewed-empty-actions">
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

        <!-- Curated Recommendations Section -->
        <?php if (!empty($recommended)): ?>
            <div class="recently-viewed-recommended-section" style="margin-top: 64px;">
                <div class="section-header" style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: flex-end;">
                    <div>
                        <span class="section-tag">Flagship Hardware</span>
                        <h2 class="section-title" style="font-size: 22px; margin-top: 4px;">Recommended For You</h2>
                    </div>
                    <a href="/shop" class="btn btn-ghost btn-sm" style="color: var(--accent-primary);">
                        <span>View Catalog</span>
                        <span style="font-size: 14px;">→</span>
                    </a>
                </div>

                <div class="products-grid grid-4-col">
                    <?php foreach ($recommended as $product): ?>
                        <?php require ROOT_PATH . '/resources/views/components/product-card.php'; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

    </div>
</div>

<script>
    // Hydrate guest localStorage if not logged in and server returned empty
    document.addEventListener('DOMContentLoaded', () => {
        const isLoggedIn = <?= $isLoggedIn ? 'true' : 'false' ?>;
        if (!isLoggedIn && window.RecentlyViewed) {
            window.RecentlyViewed.hydratePageGrid();
        }
    });
</script>
