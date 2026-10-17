<div class="admin-featured-container">
    <!-- Top Header & Breadcrumb -->
    <div class="page-header-row">
        <div>
            <div class="breadcrumb-trail">
                <a href="/admin/dashboard">Admin</a>
                <span class="sep">/</span>
                <a href="/admin/products">Catalog</a>
                <span class="sep">/</span>
                <span class="cur">Featured Products</span>
            </div>
            <h1 class="page-heading">Featured Products Showcase</h1>
            <p class="page-subheading">
                Manage flagship products displayed in the homepage hero showcase banner. Customize the 3 key highlight features, icons, and real customer rating badges.
            </p>
        </div>
        <div class="header-actions">
            <a href="/" target="_blank" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 8px;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                <span>View Homepage</span>
            </a>
            <a href="/admin/products" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 8px;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"></path></svg>
                <span>Add More from Products</span>
            </a>
        </div>
    </div>

    <!-- Quick Stats Bar -->
    <div class="featured-stats-banner">
        <div class="stat-pill">
            <span class="stat-num"><?= (int) ($totalCount ?? 0) ?></span>
            <span class="stat-txt">Featured Products</span>
        </div>
        <div class="stat-tip">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
            <span>Tip: To add or remove any product from this list, open <strong>Catalog &rsaquo; Products</strong> and tick or untick the checkbox action icon next to that product.</span>
        </div>
    </div>

    <?php if (empty($featuredProducts)): ?>
        <!-- Empty State -->
        <div class="empty-featured-state">
            <div class="empty-featured-icon">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                </svg>
            </div>
            <h2>No Featured Products Selected</h2>
            <p>
                No products are currently marked as featured. Head over to your Products list and click the checkbox action icon in any row to immediately promote that product to this showcase!
            </p>
            <div style="margin-top: 24px;">
                <a href="/admin/products" class="btn btn-primary" style="padding: 10px 24px; border-radius: 9999px;">
                    Browse Product Catalog &rarr;
                </a>
            </div>
        </div>
    <?php else: ?>
        <!-- Full-Width Featured Cards List -->
        <div class="featured-cards-list">
            <?php foreach ($featuredProducts as $item): ?>
                <?php
                    $regularPrice = (float) $item['price'];
                    $salePrice = !empty($item['sale_price']) && (float)$item['sale_price'] > 0 ? (float)$item['sale_price'] : null;
                    $realRating = (float) ($item['real_rating'] ?? 0);
                    $realReviewsCount = (int) ($item['real_review_count'] ?? 0);
                    $hasApprovedReviews = $realReviewsCount > 0;
                ?>
                <div class="featured-card-full" id="featured-card-<?= $item['id'] ?>">
                    <div class="featured-card-inner">
                        <!-- 1. Product Image -->
                        <div class="featured-card-media">
                            <?php if (!empty($item['thumbnail'])): ?>
                                <img src="<?= htmlspecialchars($item['thumbnail']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="featured-img" onerror="this.onerror=null; this.src='/assets/images/placeholder.png';">
                            <?php else: ?>
                                <div class="featured-img-placeholder">
                                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
                                </div>
                            <?php endif; ?>
                            <span class="featured-badge-pill">Featured</span>
                        </div>

                        <!-- 2. Product Core Info (Name, Prices, Real Rating, Highlights preview) -->
                        <div class="featured-card-content">
                            <div class="featured-card-top">
                                <div class="featured-brand-cat">
                                    <?php if (!empty($item['brand_name'])): ?>
                                        <span class="meta-tag brand-tag"><?= htmlspecialchars($item['brand_name']) ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($item['category_name'])): ?>
                                        <span class="meta-tag cat-tag"><?= htmlspecialchars($item['category_name']) ?></span>
                                    <?php endif; ?>
                                </div>
                                <h2 class="featured-product-name">
                                    <a href="/product/<?= htmlspecialchars($item['slug']) ?>" target="_blank" title="View product storefront page">
                                        <?= htmlspecialchars($item['name']) ?>
                                    </a>
                                </h2>
                                <?php if (!empty($item['tagline'])): ?>
                                    <p class="featured-product-tagline">"<?= htmlspecialchars($item['tagline']) ?>"</p>
                                <?php endif; ?>
                            </div>

                            <!-- Prices & Real Rating Row -->
                            <div class="featured-info-grid">
                                <!-- Price Info -->
                                <div class="info-block price-block">
                                    <div class="info-label">Pricing</div>
                                    <div class="price-wrap">
                                        <?php if ($salePrice !== null && $salePrice < $regularPrice): ?>
                                            <span class="price-sale">$<?= number_format($salePrice, 2) ?></span>
                                            <span class="price-regular has-sale">$<?= number_format($regularPrice, 2) ?></span>
                                        <?php else: ?>
                                            <span class="price-sale">$<?= number_format($regularPrice, 2) ?></span>
                                            <span class="price-regular">Regular Price</span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Real Customer Rating (Strictly approved customer reviews) -->
                                <div class="info-block rating-block">
                                    <div class="info-label">Verified Rating</div>
                                    <?php if ($hasApprovedReviews): ?>
                                        <div class="real-rating-active">
                                            <div class="stars-row">
                                                <span class="star-icon">&#9733;</span>
                                                <strong class="rating-val"><?= number_format($realRating, 1) ?>/5</strong>
                                            </div>
                                            <div class="review-count-note">
                                                Based on <?= number_format($realReviewsCount) ?> approved customer <?= $realReviewsCount === 1 ? 'review' : 'reviews' ?>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <div class="real-rating-empty">
                                            <span class="no-rating-pill">No approved customer ratings</span>
                                            <span class="no-rating-sub">Will not show rating on homepage until real customers review and you approve.</span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- 3 Configured Features Preview -->
                            <div class="featured-highlights-preview">
                                <div class="info-label">Showcase Features (3 Highlights)</div>
                                <div class="features-preview-cards">
                                    <?php for ($i = 1; $i <= 3; $i++): ?>
                                        <?php
                                            $fTitle = $item["feature{$i}_title"] ?? '';
                                            $fSub = $item["feature{$i}_subtitle"] ?? '';
                                            $fIcon = $item["feature{$i}_icon"] ?? '';
                                            $hasFeature = !empty($fTitle) || !empty($fSub) || !empty($fIcon);
                                        ?>
                                        <div class="feature-mini-pill <?= $hasFeature ? 'configured' : 'empty' ?>">
                                            <div class="feature-mini-icon">
                                                <?php if (!empty($fIcon)): ?>
                                                    <img src="<?= htmlspecialchars($fIcon) ?>" alt="Icon <?= $i ?>" onerror="this.onerror=null; this.src='/assets/images/placeholder.png';">
                                                <?php else: ?>
                                                    <span><?= $i ?></span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="feature-mini-text">
                                                <div class="feature-mini-title">
                                                    <?= !empty($fTitle) ? htmlspecialchars($fTitle) : "Feature #{$i} Not Set" ?>
                                                </div>
                                                <div class="feature-mini-sub">
                                                    <?= !empty($fSub) ? htmlspecialchars($fSub) : "Click Edit to customize" ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endfor; ?>
                                </div>
                            </div>
                        </div>

                        <!-- 3. Actions Column -->
                        <div class="featured-card-actions">
                            <button 
                                type="button" 
                                class="btn btn-primary btn-edit-features"
                                onclick="openFeatureModal(<?= htmlspecialchars(json_encode([
                                    'id' => $item['id'],
                                    'name' => $item['name'],
                                    'tagline' => $item['tagline'] ?? '',
                                    'feature1_title' => $item['feature1_title'] ?? '',
                                    'feature1_subtitle' => $item['feature1_subtitle'] ?? '',
                                    'feature1_icon' => $item['feature1_icon'] ?? '',
                                    'feature2_title' => $item['feature2_title'] ?? '',
                                    'feature2_subtitle' => $item['feature2_subtitle'] ?? '',
                                    'feature2_icon' => $item['feature2_icon'] ?? '',
                                    'feature3_title' => $item['feature3_title'] ?? '',
                                    'feature3_subtitle' => $item['feature3_subtitle'] ?? '',
                                    'feature3_icon' => $item['feature3_icon'] ?? '',
                                ]), ENT_QUOTES, 'UTF-8') ?>)"
                            >
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                <span>Edit Features</span>
                            </button>

                            <form action="/admin/featured-products/<?= $item['id'] ?>/toggle" method="POST" onsubmit="return confirm('Remove \'<?= addslashes($item['name']) ?>\' from featured products?');">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-danger-soft">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                    <span>Unfeature</span>
                                </button>
                            </form>

                            <a href="/product/<?= htmlspecialchars($item['slug']) ?>" target="_blank" class="btn btn-light-soft">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                <span>Preview</span>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- ========================================== -->
<!-- MODAL: EDIT FEATURED PRODUCT HIGHLIGHTS   -->
<!-- ========================================== -->
<div class="modal-backdrop" id="featureModalBackdrop" style="display: none;">
    <div class="modal-dialog-featured">
        <div class="modal-header">
            <div>
                <h3 class="modal-title" id="modalProductTitle">Edit 3 Key Features</h3>
                <p class="modal-subtitle">Customize the 3 showcase highlight cards and promotional tagline for this featured product.</p>
            </div>
            <button type="button" class="modal-close-btn" onclick="closeFeatureModal()" aria-label="Close modal">&times;</button>
        </div>

        <form id="featureHighlightsForm" action="" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="modal-body-scrollable">
                <!-- Tagline Field -->
                <div class="form-group-card">
                    <label class="form-label" for="inputTagline">
                        <span>Showcase Tagline / Subtitle</span>
                        <span class="label-hint">Shown under product title on the hero banner card</span>
                    </label>
                    <input 
                        type="text" 
                        name="tagline" 
                        id="inputTagline" 
                        class="form-control" 
                        placeholder="e.g. Supercharged by M3. Built for what's next."
                        maxlength="255"
                    >
                </div>

                <div class="features-edit-grid">
                    <?php for ($i = 1; $i <= 3; $i++): ?>
                        <div class="feature-edit-box" id="feature-box-<?= $i ?>">
                            <div class="feature-box-header">
                                <div class="feature-num-badge">Feature <?= $i ?></div>
                                <span class="feature-rule-notice">Upload icon OR enter image link (only one)</span>
                            </div>

                            <!-- Feature Name / Title -->
                            <div class="form-group-sub">
                                <label class="sub-label" for="f<?= $i ?>_title">Feature Title / Name</label>
                                <input 
                                    type="text" 
                                    name="feature<?= $i ?>_title" 
                                    id="f<?= $i ?>_title" 
                                    class="form-control" 
                                    placeholder="<?= $i === 1 ? 'e.g. M3 Chip' : ($i === 2 ? 'e.g. Up to 18 Hours' : 'e.g. Liquid Retina Display') ?>"
                                    maxlength="100"
                                >
                            </div>

                            <!-- Feature Subtitle / Description -->
                            <div class="form-group-sub">
                                <label class="sub-label" for="f<?= $i ?>_subtitle">Feature Subtitle / Description</label>
                                <input 
                                    type="text" 
                                    name="feature<?= $i ?>_subtitle" 
                                    id="f<?= $i ?>_subtitle" 
                                    class="form-control" 
                                    placeholder="<?= $i === 1 ? 'e.g. Faster. Smarter. More efficient.' : ($i === 2 ? 'e.g. All-day battery life' : 'e.g. Stunning visuals & colors') ?>"
                                    maxlength="255"
                                >
                            </div>

                            <!-- Current Icon Preview (if any) -->
                            <div class="current-icon-row" id="current_icon_wrap_<?= $i ?>" style="display: none;">
                                <div class="icon-preview-bubble">
                                    <img id="current_icon_img_<?= $i ?>" src="" alt="Icon Preview">
                                </div>
                                <div class="icon-preview-info">
                                    <span class="icon-label">Current Icon Active</span>
                                    <label class="remove-icon-toggle">
                                        <input type="checkbox" name="feature<?= $i ?>_remove_icon" value="1" id="f<?= $i ?>_remove">
                                        <span>Remove this icon</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Dual Icon Input: Upload File OR Image Link (strictly mutually exclusive) -->
                            <div class="icon-input-dual">
                                <div class="dual-option upload-side">
                                    <label class="dual-label" for="f<?= $i ?>_icon_file">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                                        <span>Option A: Upload Icon File</span>
                                    </label>
                                    <input 
                                        type="file" 
                                        name="feature<?= $i ?>_icon_file" 
                                        id="f<?= $i ?>_icon_file" 
                                        class="file-input-field" 
                                        accept="image/png,image/jpeg,image/webp,image/svg+xml,image/gif"
                                        onchange="handleIconUploadChange(<?= $i ?>)"
                                    >
                                </div>

                                <div class="dual-divider">
                                    <span>OR</span>
                                </div>

                                <div class="dual-option link-side">
                                    <label class="dual-label" for="f<?= $i ?>_icon_link">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path></svg>
                                        <span>Option B: Icon Link / URL</span>
                                    </label>
                                    <input 
                                        type="url" 
                                        name="feature<?= $i ?>_icon_link" 
                                        id="f<?= $i ?>_icon_link" 
                                        class="form-control" 
                                        placeholder="https://... (SVG, PNG, CDN)"
                                        oninput="handleIconLinkInput(<?= $i ?>)"
                                    >
                                </div>
                            </div>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeFeatureModal()">Cancel</button>
                <button type="submit" class="btn btn-primary" id="saveFeaturesBtn">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>
                    <span>Save Feature Highlights</span>
                </button>
            </div>
        </form>
    </div>
</div>

<style>
/* ========================================================
   ADMIN FEATURED PRODUCTS STYLES
   ======================================================== */
.admin-featured-container {
    padding: 24px 28px 48px;
    max-width: 1400px;
    margin: 0 auto;
}

.page-header-row {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 24px;
    flex-wrap: wrap;
}

.breadcrumb-trail {
    font-size: 12.5px;
    color: #94A3B8;
    margin-bottom: 6px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.breadcrumb-trail a {
    color: #64748B;
    text-decoration: none;
    font-weight: 500;
}
.breadcrumb-trail a:hover {
    color: #2563EB;
}
.breadcrumb-trail .cur {
    color: #0F172A;
    font-weight: 600;
}

.page-heading {
    font-size: 24px;
    font-weight: 800;
    color: #0F172A;
    letter-spacing: -0.02em;
    margin: 0 0 6px;
}
.page-subheading {
    font-size: 13.5px;
    color: #64748B;
    margin: 0;
    max-width: 780px;
    line-height: 1.5;
}

.header-actions {
    display: flex;
    align-items: center;
    gap: 12px;
}

/* Stats & Tip Banner */
.featured-stats-banner {
    display: flex;
    align-items: center;
    gap: 20px;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    padding: 14px 20px;
    margin-bottom: 24px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
    flex-wrap: wrap;
}
.stat-pill {
    display: flex;
    align-items: center;
    gap: 8px;
    padding-right: 20px;
    border-right: 1px solid #E2E8F0;
}
.stat-num {
    font-size: 22px;
    font-weight: 800;
    color: #EA580C;
    line-height: 1;
}
.stat-txt {
    font-size: 13px;
    font-weight: 700;
    color: #334155;
}
.stat-tip {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: #64748B;
    flex: 1;
    min-width: 280px;
}
.stat-tip svg {
    color: #2563EB;
    flex-shrink: 0;
}

/* Empty State */
.empty-featured-state {
    background: #FFFFFF;
    border: 1px dashed #CBD5E1;
    border-radius: 20px;
    padding: 64px 24px;
    text-align: center;
    max-width: 680px;
    margin: 32px auto;
}
.empty-featured-icon {
    width: 72px;
    height: 72px;
    border-radius: 20px;
    background: #FFF7ED;
    color: #EA580C;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 18px;
}
.empty-featured-state h2 {
    font-size: 20px;
    font-weight: 800;
    color: #0F172A;
    margin: 0 0 8px;
}
.empty-featured-state p {
    font-size: 14px;
    color: #64748B;
    margin: 0 auto;
    max-width: 520px;
    line-height: 1.6;
}

/* Full Width Featured Cards */
.featured-cards-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}
.featured-card-full {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 18px;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
    transition: all 0.2s ease;
    overflow: hidden;
}
.featured-card-full:hover {
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
    border-color: #CBD5E1;
}

.featured-card-inner {
    display: grid;
    grid-template-columns: 180px 1fr 180px;
    gap: 24px;
    padding: 22px 24px;
    align-items: center;
}

@media (max-width: 992px) {
    .featured-card-inner {
        grid-template-columns: 1fr;
        gap: 18px;
    }
}

/* Media Column */
.featured-card-media {
    position: relative;
    width: 180px;
    height: 170px;
    border-radius: 14px;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}
.featured-img {
    max-width: 90%;
    max-height: 90%;
    object-fit: contain;
    transition: transform 0.25s ease;
}
.featured-card-full:hover .featured-img {
    transform: scale(1.05);
}
.featured-badge-pill {
    position: absolute;
    top: 8px;
    left: 8px;
    background: #EA580C;
    color: #FFFFFF;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    padding: 3px 8px;
    border-radius: 6px;
    box-shadow: 0 2px 6px rgba(234, 88, 12, 0.35);
}

/* Content Column */
.featured-card-content {
    display: flex;
    flex-direction: column;
    gap: 14px;
}
.featured-brand-cat {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 4px;
}
.meta-tag {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    padding: 2px 7px;
    border-radius: 5px;
}
.brand-tag {
    background: #EFF6FF;
    color: #2563EB;
}
.cat-tag {
    background: #F1F5F9;
    color: #475569;
}

.featured-product-name {
    font-size: 19px;
    font-weight: 800;
    color: #0F172A;
    margin: 0;
    letter-spacing: -0.015em;
    line-height: 1.3;
}
.featured-product-name a {
    color: inherit;
    text-decoration: none;
    transition: color 0.15s ease;
}
.featured-product-name a:hover {
    color: #EA580C;
}

.featured-product-tagline {
    font-size: 13.5px;
    color: #64748B;
    font-style: italic;
    margin: 3px 0 0;
}

/* Pricing and Verified Rating */
.featured-info-grid {
    display: flex;
    gap: 28px;
    align-items: flex-start;
    flex-wrap: wrap;
    background: #F8FAFC;
    border: 1px solid #EDF2F7;
    border-radius: 12px;
    padding: 10px 16px;
}
.info-block {
    display: flex;
    flex-direction: column;
    gap: 4px;
}
.info-label {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #94A3B8;
}

.price-wrap {
    display: flex;
    align-items: baseline;
    gap: 8px;
}
.price-sale {
    font-size: 18px;
    font-weight: 800;
    color: #0F172A;
}
.price-regular {
    font-size: 13px;
    color: #94A3B8;
}
.price-regular.has-sale {
    text-decoration: line-through;
    color: #94A3B8;
}

.stars-row {
    display: flex;
    align-items: center;
    gap: 5px;
}
.star-icon {
    color: #F59E0B;
    font-size: 16px;
    line-height: 1;
}
.rating-val {
    font-size: 14px;
    font-weight: 800;
    color: #0F172A;
}
.review-count-note {
    font-size: 11.5px;
    color: #059669;
    font-weight: 600;
}

.no-rating-pill {
    display: inline-block;
    font-size: 11.5px;
    font-weight: 600;
    color: #94A3B8;
    background: #F1F5F9;
    padding: 2px 8px;
    border-radius: 5px;
}
.no-rating-sub {
    font-size: 10.5px;
    color: #94A3B8;
    display: block;
    margin-top: 2px;
    max-width: 320px;
}

/* Feature preview pills inside card */
.features-preview-cards {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px;
    margin-top: 4px;
}
@media (max-width: 768px) {
    .features-preview-cards {
        grid-template-columns: 1fr;
    }
}
.feature-mini-pill {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 12px;
    border-radius: 10px;
    border: 1px solid #E2E8F0;
    background: #FFFFFF;
}
.feature-mini-pill.configured {
    background: #FAFAFA;
    border-color: #E2E8F0;
}
.feature-mini-pill.empty {
    opacity: 0.65;
    border-style: dashed;
}
.feature-mini-icon {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background: #FFF7ED;
    border: 1px solid #FFEDD5;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    color: #EA580C;
    font-weight: 800;
    font-size: 12px;
}
.feature-mini-icon img {
    max-width: 20px;
    max-height: 20px;
    object-fit: contain;
}
.feature-mini-text {
    overflow: hidden;
}
.feature-mini-title {
    font-size: 12.5px;
    font-weight: 700;
    color: #0F172A;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.feature-mini-sub {
    font-size: 11px;
    color: #64748B;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Actions Column */
.featured-card-actions {
    display: flex;
    flex-direction: column;
    gap: 9px;
    justify-content: center;
}
.btn-edit-features {
    width: 100%;
    padding: 9px 14px;
    background: #EA580C;
    border-color: #EA580C;
    font-weight: 700;
    font-size: 13px;
    justify-content: center;
    border-radius: 9px;
    box-shadow: 0 2px 8px rgba(234, 88, 12, 0.25);
}
.btn-edit-features:hover {
    background: #C2410C;
    border-color: #C2410C;
}
.btn-danger-soft {
    width: 100%;
    padding: 7px 12px;
    background: #FEF2F2;
    color: #EF4444;
    border: 1px solid #FEE2E2;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    cursor: pointer;
    transition: all 0.15s ease;
}
.btn-danger-soft:hover {
    background: #EF4444;
    color: #FFFFFF;
}
.btn-light-soft {
    width: 100%;
    padding: 7px 12px;
    background: #F8FAFC;
    color: #64748B;
    border: 1px solid #E2E8F0;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    text-decoration: none;
    transition: all 0.15s ease;
}
.btn-light-soft:hover {
    color: #0F172A;
    background: #EDF2F7;
}

/* ========================================================
   MODAL DIALOG STYLES
   ======================================================== */
.modal-backdrop {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(15, 23, 42, 0.6);
    backdrop-filter: blur(4px);
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}
.modal-dialog-featured {
    background: #FFFFFF;
    border-radius: 20px;
    box-shadow: 0 24px 60px -12px rgba(15, 23, 42, 0.28);
    width: 100%;
    max-width: 860px;
    max-height: 90vh;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    animation: modalPopIn 0.2s cubic-bezier(0.16, 1, 0.3, 1);
}
@keyframes modalPopIn {
    from { opacity: 0; transform: scale(0.96) translateY(8px); }
    to { opacity: 1; transform: scale(1) translateY(0); }
}

.modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 20px 28px 16px;
    border-bottom: 1px solid #E2E8F0;
    background: #F8FAFC;
}
.modal-title {
    font-size: 18px;
    font-weight: 800;
    color: #0F172A;
    margin: 0 0 4px;
}
.modal-subtitle {
    font-size: 13px;
    color: #64748B;
    margin: 0;
}
.modal-close-btn {
    background: transparent;
    border: none;
    font-size: 26px;
    line-height: 1;
    color: #94A3B8;
    cursor: pointer;
    padding: 0;
    margin-left: 16px;
    transition: color 0.15s ease;
}
.modal-close-btn:hover {
    color: #0F172A;
}

.modal-body-scrollable {
    padding: 24px 28px;
    overflow-y: auto;
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.form-group-card {
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 14px 18px;
}
.form-label {
    display: flex;
    flex-direction: column;
    gap: 3px;
    font-size: 13.5px;
    font-weight: 700;
    color: #0F172A;
    margin-bottom: 8px;
}
.label-hint {
    font-size: 12px;
    font-weight: 500;
    color: #64748B;
}

.features-edit-grid {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

.feature-edit-box {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    padding: 16px 20px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
}
.feature-box-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 14px;
    padding-bottom: 10px;
    border-bottom: 1px solid #F1F5F9;
}
.feature-num-badge {
    font-size: 12.5px;
    font-weight: 800;
    color: #EA580C;
    background: #FFF7ED;
    border: 1px solid #FFEDD5;
    padding: 3px 10px;
    border-radius: 6px;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}
.feature-rule-notice {
    font-size: 11.5px;
    color: #64748B;
    font-weight: 600;
}

.form-group-sub {
    margin-bottom: 12px;
}
.sub-label {
    display: block;
    font-size: 12px;
    font-weight: 700;
    color: #334155;
    margin-bottom: 5px;
}

/* Dual Icon Section: Upload OR Link */
.icon-input-dual {
    display: grid;
    grid-template-columns: 1fr auto 1fr;
    gap: 14px;
    align-items: center;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 14px;
    margin-top: 10px;
}
@media (max-width: 680px) {
    .icon-input-dual {
        grid-template-columns: 1fr;
    }
}
.dual-option {
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.dual-label {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 11.5px;
    font-weight: 700;
    color: #475569;
}
.dual-divider {
    font-size: 11px;
    font-weight: 800;
    color: #94A3B8;
    text-align: center;
    padding: 0 4px;
}
.file-input-field {
    font-size: 12px;
    color: #475569;
}

.current-icon-row {
    display: flex;
    align-items: center;
    gap: 14px;
    background: #FFF7ED;
    border: 1px solid #FFEDD5;
    border-radius: 10px;
    padding: 8px 14px;
    margin-bottom: 12px;
}
.icon-preview-bubble {
    width: 38px;
    height: 38px;
    background: #FFFFFF;
    border: 1px solid #FDBA74;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}
.icon-preview-bubble img {
    max-width: 26px;
    max-height: 26px;
    object-fit: contain;
}
.icon-preview-info {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex: 1;
}
.icon-label {
    font-size: 12px;
    font-weight: 700;
    color: #9A3412;
}
.remove-icon-toggle {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 11.5px;
    color: #EF4444;
    cursor: pointer;
    font-weight: 600;
}

.modal-footer {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 12px;
    padding: 16px 28px;
    border-top: 1px solid #E2E8F0;
    background: #F8FAFC;
}
</style>

<script>
/**
 * Open the feature modal and populate product data.
 */
function openFeatureModal(data) {
    var modal = document.getElementById('featureModalBackdrop');
    var form = document.getElementById('featureHighlightsForm');
    var titleEl = document.getElementById('modalProductTitle');
    var taglineInput = document.getElementById('inputTagline');

    if (!modal || !form) return;

    form.action = '/admin/featured-products/' + data.id + '/highlights';
    titleEl.textContent = 'Edit Features — ' + data.name;
    taglineInput.value = data.tagline || '';

    // Populate the 3 features
    for (var i = 1; i <= 3; i++) {
        var tInput = document.getElementById('f' + i + '_title');
        var sInput = document.getElementById('f' + i + '_subtitle');
        var fFileInput = document.getElementById('f' + i + '_icon_file');
        var lInput = document.getElementById('f' + i + '_icon_link');
        var currWrap = document.getElementById('current_icon_wrap_' + i);
        var currImg = document.getElementById('current_icon_img_' + i);
        var remCheck = document.getElementById('f' + i + '_remove');

        if (tInput) tInput.value = data['feature' + i + '_title'] || '';
        if (sInput) sInput.value = data['feature' + i + '_subtitle'] || '';
        if (fFileInput) fFileInput.value = '';
        if (lInput) lInput.value = '';
        if (remCheck) remCheck.checked = false;

        var existingIcon = data['feature' + i + '_icon'] || '';
        if (existingIcon && currWrap && currImg) {
            currImg.src = existingIcon;
            currWrap.style.display = 'flex';
        } else if (currWrap) {
            currWrap.style.display = 'none';
        }
    }

    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeFeatureModal() {
    var modal = document.getElementById('featureModalBackdrop');
    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = '';
    }
}

/**
 * Strict mutual exclusion: When a file is chosen, clear the link input.
 */
function handleIconUploadChange(idx) {
    var fileInput = document.getElementById('f' + idx + '_icon_file');
    var linkInput = document.getElementById('f' + idx + '_icon_link');
    if (fileInput && fileInput.files && fileInput.files.length > 0) {
        if (linkInput) {
            linkInput.value = '';
            linkInput.placeholder = '(File selected above)';
        }
    } else {
        if (linkInput) {
            linkInput.placeholder = 'https://... (SVG, PNG, CDN)';
        }
    }
}

/**
 * Strict mutual exclusion: When a link is typed, clear the file input.
 */
function handleIconLinkInput(idx) {
    var fileInput = document.getElementById('f' + idx + '_icon_file');
    var linkInput = document.getElementById('f' + idx + '_icon_link');
    if (linkInput && linkInput.value.trim() !== '') {
        if (fileInput) {
            fileInput.value = '';
        }
    }
}

// Close modal when clicking backdrop
document.addEventListener('DOMContentLoaded', function() {
    var backdrop = document.getElementById('featureModalBackdrop');
    if (backdrop) {
        backdrop.addEventListener('click', function(e) {
            if (e.target === backdrop) {
                closeFeatureModal();
            }
        });
    }

    // Escape key closes modal
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeFeatureModal();
        }
    });
});
</script>
