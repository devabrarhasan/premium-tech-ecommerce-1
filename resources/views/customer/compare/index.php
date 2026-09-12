<?php
    /**
     * Customer Product Comparison Matrix View (Step 21)
     * PRD Section 52: Product Comparison (Compare Products, rows: Price, Rating, Stock, Processor, RAM, Storage, GPU, Display, Battery, Warranty, Highlight Differences)
     * 
     * @var array<\App\Models\Product> $products
     * @var int $count
     * @var array $coreAttributes
     * @var array $specGroups
     * @var array<\App\Models\Product> $recommended
     * @var array $breadcrumbs
     * @var string $pageTitle
     */
    use App\Core\View;
    $hasSufficientProducts = $count >= 2;
?>

<div class="compare-page-container">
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

        <!-- Header Row & Controls -->
        <div class="compare-header-row">
            <div class="compare-title-wrap">
                <h1 class="compare-page-title">Compare Flagship Hardware</h1>
                <span class="compare-count-badge" id="compare-count-badge">
                    <span id="compare-count-num"><?= $count ?></span> of 4 Products Selected
                </span>
            </div>

            <?php if ($count > 0): ?>
                <div class="compare-controls-wrap">
                    <!-- Highlight Differences Toggle (PRD Section 52) -->
                    <?php if ($hasSufficientProducts): ?>
                        <label class="compare-toggle-label" title="Highlight rows where product specifications differ">
                            <input type="checkbox" id="toggle-highlight-diff" onchange="window.Compare ? window.Compare.toggleHighlightDifferences(this.checked) : null">
                            <span class="toggle-slider"></span>
                            <span class="toggle-text">Highlight Differences</span>
                        </label>
                    <?php endif; ?>

                    <button 
                        type="button" 
                        class="btn btn-ghost btn-sm" 
                        id="btn-clear-compare"
                        onclick="window.Compare ? window.Compare.clear() : null"
                        style="color: var(--status-danger); gap: 6px;"
                    >
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="3 6 5 6 21 6"/>
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                        </svg>
                        <span>Clear All</span>
                    </button>

                    <a href="/shop" class="btn btn-secondary btn-sm" style="gap: 6px;">
                        <span>Add Product</span>
                        <span style="font-size: 14px;">+</span>
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Comparison Matrix Table Area -->
        <div class="compare-content-area" id="compare-content-area">

            <?php if ($hasSufficientProducts): ?>
                
                <div class="compare-table-wrapper" id="compare-table-wrapper">
                    <div class="table-responsive">
                        <table class="compare-table" id="compare-matrix-table">
                            
                            <!-- Header Row: Product Thumbnails, Titles, and Actions -->
                            <thead>
                                <tr class="compare-sticky-header">
                                    <th class="compare-meta-col" style="width: 220px;">
                                        <div class="compare-features-label">
                                            <span>Hardware Specifications</span>
                                        </div>
                                    </th>
                                    <?php foreach ($products as $p): ?>
                                        <?php
                                            $price = (float) $p->price;
                                            $salePrice = !empty($p->sale_price) ? (float) $p->sale_price : null;
                                            $hasDiscount = $salePrice !== null && $salePrice > 0 && $salePrice < $price;
                                            $effectivePrice = $hasDiscount ? $salePrice : $price;
                                            $isOutOfStock = (int) ($p->stock ?? 0) <= 0;
                                        ?>
                                        <th class="compare-product-col" style="width: calc((100% - 220px) / <?= count($products) ?>);">
                                            <div class="compare-card-head">
                                                <button 
                                                    type="button" 
                                                    class="compare-remove-btn" 
                                                    title="Remove from comparison"
                                                    onclick="window.Compare ? window.Compare.remove(<?= (int) $p->id ?>) : null"
                                                >
                                                    ✕
                                                </button>

                                                <a href="/products/<?= View::e($p->slug) ?>" class="compare-thumb-wrap">
                                                    <?php if (!empty($p->thumbnail)): ?>
                                                        <img src="<?= View::e($p->thumbnail) ?>" alt="<?= View::e($p->name) ?>" loading="lazy">
                                                    <?php else: ?>
                                                        <div class="thumb-fallback">💻</div>
                                                    <?php endif; ?>
                                                </a>

                                                <span class="compare-brand-tag"><?= View::e($p->brand_name ?? 'Flagship') ?></span>
                                                <h3 class="compare-product-name">
                                                    <a href="/products/<?= View::e($p->slug) ?>"><?= View::e($p->name) ?></a>
                                                </h3>

                                                <div class="compare-product-price">
                                                    ৳<?= number_format($effectivePrice, 0) ?>
                                                </div>

                                                <button 
                                                    type="button" 
                                                    class="btn btn-primary btn-sm btn-compare-cart"
                                                    data-product-id="<?= (int) $p->id ?>"
                                                    data-product-name="<?= View::e($p->name) ?>"
                                                    onclick="window.Wishlist ? window.Wishlist.addToCart(<?= (int) $p->id ?>, this) : null"
                                                    <?= $isOutOfStock ? 'disabled' : '' ?>
                                                    style="width: 100%; margin-top: 10px;"
                                                >
                                                    <span><?= $isOutOfStock ? 'Sold Out' : '+ Cart' ?></span>
                                                </button>
                                            </div>
                                        </th>
                                    <?php endforeach; ?>
                                </tr>
                            </thead>

                            <tbody>

                                <!-- Section Divider: Core Commercial Specs -->
                                <tr class="compare-section-header">
                                    <td colspan="<?= count($products) + 1 ?>">
                                        <div class="section-title-wrap">
                                            <span>⚡ Commercial &amp; Availability</span>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Price Row -->
                                <tr class="compare-row <?= !empty($coreAttributes['price']['is_different']) ? 'row-different' : '' ?>">
                                    <td class="compare-label-cell">Price</td>
                                    <?php foreach ($products as $p): ?>
                                        <?php $pData = $coreAttributes['price']['values'][$p->id] ?? null; ?>
                                        <td class="compare-val-cell">
                                            <?php if ($pData): ?>
                                                <div class="compare-val-price">৳<?= number_format($pData['effective_price'], 0) ?></div>
                                                <?php if ($pData['has_discount']): ?>
                                                    <span class="compare-val-strikethrough">৳<?= number_format($pData['regular_price'], 0) ?></span>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                —
                                            <?php endif; ?>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>

                                <!-- Rating Row -->
                                <tr class="compare-row <?= !empty($coreAttributes['rating']['is_different']) ? 'row-different' : '' ?>">
                                    <td class="compare-label-cell">Rating &amp; Reviews</td>
                                    <?php foreach ($products as $p): ?>
                                        <?php $rData = $coreAttributes['rating']['values'][$p->id] ?? null; ?>
                                        <td class="compare-val-cell">
                                            <?php if ($rData): ?>
                                                <span style="color: #F59E0B;">★ <?= number_format($rData['rating'], 1) ?></span>
                                                <span style="color: var(--text-muted); font-size: 12px;">(<?= $rData['reviews_count'] ?>)</span>
                                            <?php else: ?>
                                                —
                                            <?php endif; ?>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>

                                <!-- Stock Row -->
                                <tr class="compare-row <?= !empty($coreAttributes['stock']['is_different']) ? 'row-different' : '' ?>">
                                    <td class="compare-label-cell">Stock Status</td>
                                    <?php foreach ($products as $p): ?>
                                        <?php $sData = $coreAttributes['stock']['values'][$p->id] ?? null; ?>
                                        <td class="compare-val-cell">
                                            <?php if ($sData && $sData['is_in_stock']): ?>
                                                <span class="stock-badge in-stock"><span class="stock-dot dot-green"></span> In Stock</span>
                                            <?php else: ?>
                                                <span class="stock-badge out-of-stock"><span class="stock-dot dot-red"></span> Out of Stock</span>
                                            <?php endif; ?>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>

                                <!-- Brand Row -->
                                <tr class="compare-row <?= !empty($coreAttributes['brand']['is_different']) ? 'row-different' : '' ?>">
                                    <td class="compare-label-cell">Brand</td>
                                    <?php foreach ($products as $p): ?>
                                        <td class="compare-val-cell">
                                            <strong><?= View::e($coreAttributes['brand']['values'][$p->id] ?? '—') ?></strong>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>

                                <!-- Warranty Row -->
                                <tr class="compare-row <?= !empty($coreAttributes['warranty']['is_different']) ? 'row-different' : '' ?>">
                                    <td class="compare-label-cell">Warranty</td>
                                    <?php foreach ($products as $p): ?>
                                        <td class="compare-val-cell">
                                            <?= View::e($coreAttributes['warranty']['values'][$p->id] ?? '1 Year Official') ?>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>

                                <!-- Technical Specifications Groups (PRD Section 52) -->
                                <?php foreach ($specGroups as $groupName => $fields): ?>
                                    <tr class="compare-section-header">
                                        <td colspan="<?= count($products) + 1 ?>">
                                            <div class="section-title-wrap">
                                                <span><?= View::e($groupName) ?></span>
                                            </div>
                                        </td>
                                    </tr>

                                    <?php foreach ($fields as $fieldName => $fieldData): ?>
                                        <tr class="compare-row <?= !empty($fieldData['is_different']) ? 'row-different' : '' ?>">
                                            <td class="compare-label-cell"><?= View::e($fieldName) ?></td>
                                            <?php foreach ($products as $p): ?>
                                                <td class="compare-val-cell">
                                                    <?= View::e($fieldData['values'][$p->id] ?? '—') ?>
                                                </td>
                                            <?php endforeach; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endforeach; ?>

                            </tbody>
                        </table>
                    </div>
                </div>

            <?php else: ?>

                <!-- Insufficient / Empty Comparison State -->
                <div class="compare-empty-state" id="compare-empty-state">
                    <div class="compare-empty-icon-wrap">
                        <div class="compare-empty-icon-glow"></div>
                        <span style="font-size: 40px;">⚖️</span>
                    </div>

                    <?php if ($count === 1): ?>
                        <h2 class="compare-empty-title">1 product currently selected</h2>
                        <p class="compare-empty-subtitle">Select at least one more product from our catalog to compare specifications and performance side-by-side.</p>
                    <?php else: ?>
                        <h2 class="compare-empty-title">No products selected for comparison</h2>
                        <p class="compare-empty-subtitle">Select up to 4 flagship devices across laptops, smartphones, or audio gear to analyze differences side-by-side.</p>
                    <?php endif; ?>

                    <div class="compare-empty-actions">
                        <a href="/shop" class="btn btn-primary btn-lg" style="gap: 8px;">
                            <span>Explore Flagship Hardware</span>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="5" y1="12" x2="19" y2="12"/>
                                <polyline points="12 5 19 12 12 19"/>
                            </svg>
                        </a>
                    </div>
                </div>

            <?php endif; ?>

        </div>

        <!-- Curated Recommendations Section -->
        <?php if (!empty($recommended)): ?>
            <div class="compare-recommended-section" style="margin-top: 64px;">
                <div class="section-header" style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: flex-end;">
                    <div>
                        <span class="section-tag">Flagship Comparison</span>
                        <h2 class="section-title" style="font-size: 22px; margin-top: 4px;">Compare Popular Hardware</h2>
                    </div>
                    <a href="/shop" class="btn btn-ghost btn-sm" style="color: var(--accent-primary);">
                        <span>Browse Catalog</span>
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
