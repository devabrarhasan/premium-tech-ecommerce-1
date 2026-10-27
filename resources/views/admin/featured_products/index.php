<div class="admin-featured-container">
    <!-- Top Header & Breadcrumb -->
    <div class="page-header-row">
        <div>
            <div class="breadcrumb-trail">
                <a href="<?= url('/admin/dashboard') ?>">Admin</a>
                <span class="sep">/</span>
                <a href="<?= url('/admin/products') ?>">Catalog</a>
                <span class="sep">/</span>
                <span class="cur">Featured Products</span>
            </div>
            <h1 class="page-heading">Featured Products Showcase</h1>
            <p class="page-subheading">
                Manage flagship products displayed in the homepage hero showcase banner. Customize the 3 key highlight features, icons, and real customer rating badges.
            </p>
        </div>
        <div class="header-actions">
            <a href="<?= url('/') ?>" target="_blank" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 8px;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                <span>View Homepage</span>
            </a>
            <a href="<?= url('/admin/products') ?>" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 8px;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"></path></svg>
                <span>Add More from Products</span>
            </a>
        </div>
    </div>

    <!-- Flash Messages -->
    <?php if ($flashSuccess = \App\Core\Session::getFlash('success')): ?>
        <div class="alert-success-banner" style="display: flex; align-items: center; gap: 12px; padding: 14px 20px; background: #ECFDF5; border: 1px solid #A7F3D0; border-radius: 12px; color: #065F46; font-size: 13.5px; font-weight: 600; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(16, 185, 129, 0.1);">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            <span><?= \App\Core\View::e($flashSuccess) ?></span>
        </div>
    <?php endif; ?>
    <?php if ($flashError = \App\Core\Session::getFlash('error')): ?>
        <div class="alert-danger-banner" style="display: flex; align-items: center; gap: 12px; padding: 14px 20px; background: #FEF2F2; border: 1px solid #FECACA; border-radius: 12px; color: #991B1B; font-size: 13.5px; font-weight: 600; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(239, 68, 68, 0.1);">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
            <span><?= \App\Core\View::e($flashError) ?></span>
        </div>
    <?php endif; ?>

    <!-- Quick Stats Bar -->
    <div class="featured-stats-banner">
        <div class="stat-pill">
            <span class="stat-num"><?= (int) ($totalCount ?? 0) ?> / 3</span>
            <span class="stat-txt">Featured Showcase Slots (Max 3)</span>
        </div>
        <div class="stat-tip">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
            <span>Tip: You can feature up to 3 products at a time for the homepage showcase. Open <strong>Catalog &rsaquo; Products</strong> and tick the checkbox icon next to any product.</span>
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
                <a href="<?= url('/admin/products') ?>" class="btn btn-primary" style="padding: 10px 24px; border-radius: 9999px;">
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
                    $currencySymbol = function_exists('setting') ? (string) setting('currency_symbol', '৳') : '৳';
                    $itemCustomImg = !empty($item['custom_image']) ? asset($item['custom_image']) : null;
                    $itemDefaultThumb = !empty($item['thumbnail']) ? asset($item['thumbnail']) : '';
                    $itemThumb = $itemCustomImg ?? $itemDefaultThumb;
                    $isCustomImg = !empty($item['custom_image']);
                ?>
                <div class="featured-card-full" id="featured-card-<?= $item['id'] ?>">
                    <div class="featured-card-inner">
                        <!-- 1. Product Image -->
                        <div class="featured-card-media">
                            <?php if (!empty($itemThumb)): ?>
                                <img src="<?= htmlspecialchars($itemThumb) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="featured-img" onerror="this.onerror=null; this.src='<?= asset('/assets/images/placeholder.png') ?>';">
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
                                    <a href="<?= url('/product/' . htmlspecialchars($item['slug'])) ?>" target="_blank" title="View product storefront page">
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
                                            <span class="price-sale"><?= $currencySymbol ?><?= number_format($salePrice, (floor($salePrice) == $salePrice ? 0 : 2)) ?></span>
                                            <span class="price-regular has-sale"><?= $currencySymbol ?><?= number_format($regularPrice, (floor($regularPrice) == $regularPrice ? 0 : 2)) ?></span>
                                        <?php else: ?>
                                            <span class="price-sale"><?= $currencySymbol ?><?= number_format($regularPrice, (floor($regularPrice) == $regularPrice ? 0 : 2)) ?></span>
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
                                            <?php if (!empty($fIcon)): ?>
                                                <div class="feature-mini-icon">
                                                    <img src="<?= htmlspecialchars(asset($fIcon)) ?>" alt="Icon <?= $i ?>" onerror="this.parentElement.style.display='none';">
                                                </div>
                                            <?php endif; ?>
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
                                class="btn btn-edit-features"
                                onclick="openFeatureModal(<?= htmlspecialchars(json_encode([
                                    'id' => $item['id'],
                                    'name' => $item['name'],
                                    'tagline' => $item['tagline'] ?? '',
                                    'custom_image' => !empty($item['custom_image']) ? asset($item['custom_image']) : '',
                                    'default_thumbnail' => !empty($item['thumbnail']) ? asset($item['thumbnail']) : '',
                                    'feature1_title' => $item['feature1_title'] ?? '',
                                    'feature1_subtitle' => $item['feature1_subtitle'] ?? '',
                                    'feature1_icon' => !empty($item['feature1_icon']) ? asset($item['feature1_icon']) : '',
                                    'feature2_title' => $item['feature2_title'] ?? '',
                                    'feature2_subtitle' => $item['feature2_subtitle'] ?? '',
                                    'feature2_icon' => !empty($item['feature2_icon']) ? asset($item['feature2_icon']) : '',
                                    'feature3_title' => $item['feature3_title'] ?? '',
                                    'feature3_subtitle' => $item['feature3_subtitle'] ?? '',
                                    'feature3_icon' => !empty($item['feature3_icon']) ? asset($item['feature3_icon']) : '',
                                ]), ENT_QUOTES, 'UTF-8') ?>)"
                            >
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                <span>Edit Features</span>
                            </button>

                            <form action="<?= url('/admin/featured-products/' . $item['id'] . '/toggle') ?>" method="POST" data-confirm="Remove '<?= addslashes($item['name']) ?>' from featured showcase products?" data-confirm-title="Remove Featured Product" data-confirm-btn="Yes, Remove" style="margin: 0; padding: 0; width: 100%; display: block;">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-danger-soft">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                    <span>Unfeature</span>
                                </button>
                            </form>

                            <a href="<?= url('/product/' . htmlspecialchars($item['slug'])) ?>" target="_blank" class="btn btn-light-soft">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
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
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 2px;">
                    <h3 class="modal-title" id="modalProductTitle">Edit 3 Key Features</h3>
                    <span id="feature-modal-dirty-badge" style="display: none; padding: 3px 10px; border-radius: 9999px; background: #FFFBEB; color: #D97706; font-size: 11.5px; font-weight: 700; border: 1px solid #FDE68A; align-items: center; gap: 5px;">
                        <span style="display: inline-block; width: 6px; height: 6px; border-radius: 50%; background: #F59E0B;"></span>
                        Unsaved Changes
                    </span>
                </div>
                <p class="modal-subtitle">Customize the 3 showcase highlight cards and promotional tagline for this featured product.</p>
            </div>
            <button type="button" class="modal-close-btn" onclick="requestCloseFeatureModal()" aria-label="Close modal">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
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

                <!-- Main Featured Product Image Upload Section -->
                <div class="form-group-card main-showcase-image-card">
                    <div class="showcase-img-header">
                        <div>
                            <div class="showcase-header-title-row">
                                <label class="form-label" style="margin-bottom: 2px;">
                                    <span>Main Showcase Product Image</span>
                                </label>
                                <span class="image-type-badge default" id="main_image_source_badge">Default Catalog Image</span>
                            </div>
                            <p class="showcase-img-hint">
                                Upload a dedicated high-resolution or angled image to be showcased on the homepage hero banner. If you don't upload an image here, the primary image from the products page will automatically be used.
                            </p>
                        </div>
                    </div>

                    <div class="main-image-edit-layout">
                        <!-- Live Preview Bubble -->
                        <div class="main-preview-container">
                            <div class="main-image-bubble">
                                <img id="main_showcase_preview_img" src="" alt="Main Showcase Preview" onerror="this.onerror=null; this.src='<?= asset('/assets/images/placeholder.png') ?>';">
                            </div>
                            <div class="main-preview-info">
                                <div class="main-preview-status" id="main_preview_status">Currently active image</div>
                                <div class="main-remove-toggle-wrap" id="main_remove_custom_wrap" style="display: none;">
                                    <label class="remove-icon-toggle" title="Check this to remove custom image and revert to the catalog main image">
                                        <input type="checkbox" name="remove_custom_image" value="1" id="remove_custom_image" onchange="toggleRemoveCustomImage(this)">
                                        <span>Remove custom image (use default)</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- File Upload Input -->
                        <div class="main-upload-controls">
                            <div class="upload-field-wrap">
                                <label class="dual-label" for="custom_image_file">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                                    <span>Upload Custom Showcase Image</span>
                                </label>
                                <input 
                                    type="file" 
                                    name="custom_image_file" 
                                    id="custom_image_file" 
                                    class="file-input-field" 
                                    accept="image/png,image/jpeg,image/webp,image/svg+xml,image/gif"
                                    onchange="handleMainImageUploadChange(this)"
                                >
                            </div>
                            <div class="upload-sub-help">
                                <span class="dot-indicator"></span>
                                <span>Optional. Leave empty to keep using the product's default catalog image.</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="features-edit-grid">
                    <?php for ($i = 1; $i <= 3; $i++): ?>
                        <div class="feature-edit-box" id="feature-box-<?= $i ?>">
                            <div class="feature-box-header">
                                <div class="feature-num-badge">Feature <?= $i ?></div>
                                <span class="feature-rule-notice">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                                    <span>All fields below are optional. If left empty, only the product's name, price, rating, and image will show.</span>
                                </span>
                            </div>

                            <!-- Feature Name / Title & Subtitle side-by-side -->
                            <div class="feature-inputs-row">
                                <div class="form-group-sub">
                                    <label class="sub-label" for="f<?= $i ?>_title">Feature Title / Name <span style="font-weight: normal; color: #94A3B8;">(Optional)</span></label>
                                    <input 
                                        type="text" 
                                        name="feature<?= $i ?>_title" 
                                        id="f<?= $i ?>_title" 
                                        class="form-control" 
                                        placeholder="<?= $i === 1 ? 'e.g. M3 Chip (Optional)' : ($i === 2 ? 'e.g. Up to 18 Hours (Optional)' : 'e.g. Liquid Retina Display (Optional)') ?>"
                                        maxlength="100"
                                    >
                                </div>

                                <div class="form-group-sub">
                                    <label class="sub-label" for="f<?= $i ?>_subtitle">Feature Subtitle / Description <span style="font-weight: normal; color: #94A3B8;">(Optional)</span></label>
                                    <input 
                                        type="text" 
                                        name="feature<?= $i ?>_subtitle" 
                                        id="f<?= $i ?>_subtitle" 
                                        class="form-control" 
                                        placeholder="<?= $i === 1 ? 'e.g. Faster. Smarter. More efficient. (Optional)' : ($i === 2 ? 'e.g. All-day battery life (Optional)' : 'e.g. Stunning visuals & colors (Optional)') ?>"
                                        maxlength="255"
                                    >
                                </div>
                            </div>

                            <!-- Current Icon Preview (if any) -->
                            <div class="current-icon-row" id="current_icon_wrap_<?= $i ?>" style="display: none;">
                                <div class="icon-preview-bubble">
                                    <img id="current_icon_img_<?= $i ?>" src="" alt="Icon Preview">
                                </div>
                                <div class="icon-preview-info">
                                    <div>
                                        <span class="icon-label">Active Icon Preview</span>
                                        <div class="icon-subtext" id="current_icon_subtext_<?= $i ?>">Currently saved for this feature</div>
                                    </div>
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
                                        <span>Option A: Upload Icon File <strong style="color: #EA580C; font-weight: 600;">(Optional but recommended for design)</strong></span>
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
                                        <span>Option B: Icon Link / URL <strong style="color: #EA580C; font-weight: 600;">(Optional but recommended for design)</strong></span>
                                    </label>
                                    <input 
                                        type="url" 
                                        name="feature<?= $i ?>_icon_link" 
                                        id="f<?= $i ?>_icon_link" 
                                        class="form-control" 
                                        placeholder="https://... (Optional but recommended for design)"
                                        oninput="handleIconLinkInput(<?= $i ?>)"
                                    >
                                    <span style="display: block; font-size: 11px; color: #64748B; margin-top: 4px;">
                                        Optional, but recommended for design (paste SVG, PNG, or CDN link).
                                    </span>
                                </div>
                            </div>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="requestCloseFeatureModal()">Cancel</button>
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
    color: #EA580C;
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
    color: #EA580C;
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
    grid-template-columns: 180px minmax(0, 1fr) 180px;
    gap: 24px;
    padding: 22px 24px;
    align-items: center;
    box-sizing: border-box;
    min-width: 0;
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
    top: 10px;
    left: 10px;
    background: #EFF6FF;
    color: #2563EB;
    border: 1px solid #BFDBFE;
    font-size: 11px;
    font-weight: 700;
    text-transform: none;
    letter-spacing: 0.01em;
    padding: 2.5px 10px;
    border-radius: 9999px;
    box-shadow: 0 1px 3px rgba(37, 99, 235, 0.08);
    display: inline-flex;
    align-items: center;
    line-height: 1.3;
}

/* Content Column */
.featured-card-content {
    display: flex;
    flex-direction: column;
    gap: 14px;
    min-width: 0;
    width: 100%;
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
    background: #FFF7ED;
    color: #EA580C;
    border: 1px solid #FFEDD5;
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
    min-width: 0;
    width: 100%;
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
    flex: 1;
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
.featured-card-actions form {
    margin: 0 !important;
    padding: 0 !important;
    width: 100% !important;
    display: block !important;
}
.featured-card-actions .btn {
    width: 100% !important;
    height: 38px;
    min-height: 38px;
    padding: 0 14px !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    line-height: 1 !important;
    border-radius: 9px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 7px !important;
    box-sizing: border-box !important;
    margin: 0 !important;
}
.featured-card-actions .btn svg {
    width: 15px !important;
    height: 15px !important;
    flex-shrink: 0 !important;
}

.btn.btn-edit-features,
.btn-edit-features {
    background: #FFF7ED !important;
    color: #EA580C !important;
    border: 1px solid #FFEDD5 !important;
    cursor: pointer;
    box-shadow: none !important;
    transition: all 0.2s ease;
}
.btn.btn-edit-features:hover,
.btn-edit-features:hover {
    background: #EA580C !important;
    border-color: #EA580C !important;
    color: #FFFFFF !important;
    box-shadow: 0 4px 12px rgba(234, 88, 12, 0.28) !important;
}
.btn.btn-edit-features svg,
.btn-edit-features svg {
    stroke: currentColor !important;
    color: inherit !important;
}

.btn.btn-danger-soft,
.btn-danger-soft {
    background: #FEF2F2 !important;
    color: #EF4444 !important;
    border: 1px solid #FEE2E2 !important;
    cursor: pointer;
    box-shadow: none !important;
    transition: all 0.2s ease;
}
.btn.btn-danger-soft:hover,
.btn-danger-soft:hover {
    background: #EF4444 !important;
    border-color: #EF4444 !important;
    color: #FFFFFF !important;
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.28) !important;
}
.btn.btn-danger-soft svg,
.btn-danger-soft svg {
    stroke: currentColor !important;
    color: inherit !important;
}

.btn.btn-light-soft,
.btn-light-soft {
    background: #EFF6FF !important;
    color: #2563EB !important;
    border: 1px solid #BFDBFE !important;
    text-decoration: none;
    box-shadow: none !important;
    transition: all 0.2s ease;
}
.btn.btn-light-soft:hover,
.btn-light-soft:hover {
    background: #2563EB !important;
    border-color: #2563EB !important;
    color: #FFFFFF !important;
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.28) !important;
}
.btn.btn-light-soft svg,
.btn-light-soft svg {
    stroke: currentColor !important;
    color: inherit !important;
}

/* ========================================================
   BASE BUTTON STYLES (Used throughout this view & modal)
   ======================================================== */
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 10px 18px;
    border-radius: 10px;
    font-family: inherit;
    font-size: 13.5px;
    font-weight: 700;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    border: 1px solid transparent;
    line-height: 1.3;
    box-sizing: border-box;
}
.btn-primary {
    background: linear-gradient(135deg, #F97316 0%, #EA580C 100%);
    color: #FFFFFF !important;
    border-color: #EA580C;
    box-shadow: 0 2px 8px rgba(249, 115, 22, 0.25);
}
.btn-primary:hover {
    background: linear-gradient(135deg, #EA580C 0%, #C2410C 100%);
    border-color: #C2410C;
    box-shadow: 0 4px 14px rgba(249, 115, 22, 0.35);
    transform: translateY(-1px);
}
.btn-primary:active {
    transform: translateY(0);
}
.btn-secondary {
    background: #FFFFFF;
    color: #475569 !important;
    border: 1px solid #CBD5E1;
}
.btn-secondary:hover {
    background: #F8FAFC;
    color: #0F172A !important;
    border-color: #94A3B8;
    transform: translateY(-1px);
}
.btn-secondary:active {
    transform: translateY(0);
}

/* ========================================================
   FORM CONTROLS
   ======================================================== */
.form-control {
    width: 100%;
    padding: 10px 14px;
    background: #FFFFFF;
    border: 1.5px solid #E2E8F0;
    border-radius: 10px;
    font-family: inherit;
    font-size: 13.5px;
    font-weight: 500;
    color: #0F172A;
    outline: none;
    transition: all 0.2s ease;
    box-sizing: border-box;
}
.form-control:focus {
    border-color: #F97316;
    background: #FFFFFF;
    box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.15);
}
.form-control::placeholder {
    color: #94A3B8;
    font-weight: 400;
}
.form-control:disabled {
    background: #F1F5F9;
    color: #94A3B8;
    cursor: not-allowed;
    border-color: #E2E8F0;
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
    background: rgba(15, 23, 42, 0.65);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    box-sizing: border-box;
}
.modal-dialog-featured {
    background: #FFFFFF;
    border-radius: 20px;
    box-shadow: 0 25px 60px -15px rgba(15, 23, 42, 0.35), 0 0 0 1px rgba(15, 23, 42, 0.05);
    width: 100%;
    max-width: 860px;
    max-height: calc(100vh - 48px);
    height: 88vh;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    animation: modalPopIn 0.22s cubic-bezier(0.16, 1, 0.3, 1);
}
@keyframes modalPopIn {
    from { opacity: 0; transform: scale(0.96) translateY(10px); }
    to { opacity: 1; transform: scale(1) translateY(0); }
}

.modal-header {
    flex-shrink: 0;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 22px 28px 18px;
    border-bottom: 1px solid #E2E8F0;
    background: #FFFFFF;
}
.modal-title {
    font-size: 18px;
    font-weight: 800;
    color: #0F172A;
    margin: 0 0 4px;
    letter-spacing: -0.01em;
}
.modal-subtitle {
    font-size: 13px;
    color: #64748B;
    margin: 0;
    line-height: 1.4;
}
.modal-close-btn {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: #F1F5F9;
    border: none;
    font-size: 20px;
    line-height: 1;
    color: #64748B;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-left: 16px;
    flex-shrink: 0;
    transition: all 0.15s ease;
}
.modal-close-btn:hover {
    background: #E2E8F0;
    color: #0F172A;
}

#featureHighlightsForm {
    display: flex;
    flex-direction: column;
    flex: 1 1 auto;
    min-height: 0;
    overflow: hidden;
    margin: 0;
}

.modal-body-scrollable {
    flex: 1 1 auto;
    min-height: 0;
    overflow-y: auto;
    overscroll-behavior: contain;
    padding: 24px 28px;
    display: flex;
    flex-direction: column;
    gap: 20px;
    background: #F8FAFC;
}
.modal-body-scrollable::-webkit-scrollbar {
    width: 7px;
}
.modal-body-scrollable::-webkit-scrollbar-track {
    background: #F1F5F9;
}
.modal-body-scrollable::-webkit-scrollbar-thumb {
    background: #CBD5E1;
    border-radius: 999px;
}
.modal-body-scrollable::-webkit-scrollbar-thumb:hover {
    background: #94A3B8;
}

/* Tagline Card */
.form-group-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    padding: 18px 20px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
}
.form-label {
    display: flex;
    flex-direction: column;
    gap: 3px;
    font-size: 13.5px;
    font-weight: 700;
    color: #0F172A;
    margin-bottom: 10px;
}
.label-hint {
    font-size: 12px;
    font-weight: 500;
    color: #64748B;
}

/* Features Grid */
.features-edit-grid {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

.feature-edit-box {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 16px;
    padding: 18px 22px;
    box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
.feature-edit-box:hover {
    border-color: #CBD5E1;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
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
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 800;
    color: #EA580C;
    background: #FFF7ED;
    border: 1px solid #FFEDD5;
    padding: 4px 10px;
    border-radius: 8px;
    text-transform: uppercase;
    letter-spacing: 0.04em;
}
.feature-num-badge::before {
    content: '';
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #EA580C;
}
.feature-rule-notice {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 11.5px;
    color: #64748B;
    background: #F1F5F9;
    padding: 3px 10px;
    border-radius: 999px;
    font-weight: 600;
}
.feature-rule-notice svg {
    color: #94A3B8;
}

.feature-inputs-row {
    display: grid;
    grid-template-columns: 1fr 1.35fr;
    gap: 14px;
    margin-bottom: 14px;
}
@media (max-width: 680px) {
    .feature-inputs-row {
        grid-template-columns: 1fr;
        gap: 10px;
    }
}

.form-group-sub {
    margin-bottom: 0;
}
.sub-label {
    display: block;
    font-size: 12px;
    font-weight: 700;
    color: #334155;
    margin-bottom: 6px;
}

/* Dual Icon Section: Upload OR Link */
.icon-input-dual {
    display: grid;
    grid-template-columns: 1fr 40px 1fr;
    gap: 14px;
    align-items: center;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 14px 16px;
    margin-top: 4px;
}
@media (max-width: 680px) {
    .icon-input-dual {
        grid-template-columns: 1fr;
        gap: 10px;
    }
}
.dual-option {
    display: flex;
    flex-direction: column;
    gap: 7px;
}
.dual-label {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 700;
    color: #475569;
}
.dual-label svg {
    color: #64748B;
    flex-shrink: 0;
}
.dual-divider {
    display: flex;
    align-items: center;
    justify-content: center;
}
.dual-divider span {
    font-size: 10.5px;
    font-weight: 800;
    color: #94A3B8;
    background: #E2E8F0;
    width: 26px;
    height: 26px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    letter-spacing: 0.05em;
}

.file-input-field {
    width: 100%;
    font-size: 12px;
    color: #475569;
    background: #FFFFFF;
    border: 1.5px dashed #CBD5E1;
    border-radius: 10px;
    padding: 7px 10px;
    cursor: pointer;
    box-sizing: border-box;
    transition: all 0.2s ease;
}
.file-input-field:hover {
    border-color: #F97316;
    background: #F8FAFC;
}
.file-input-field::file-selector-button {
    background: #FFF7ED;
    color: #EA580C;
    border: 1px solid #FFEDD5;
    padding: 5px 11px;
    border-radius: 7px;
    font-family: inherit;
    font-size: 11.5px;
    font-weight: 700;
    cursor: pointer;
    margin-right: 10px;
    transition: all 0.15s ease;
}
.file-input-field::file-selector-button:hover {
    background: #FFEDD5;
    color: #C2410C;
}
.file-input-field:disabled {
    opacity: 0.5;
    cursor: not-allowed;
    background: #F1F5F9;
    border-style: solid;
    border-color: #E2E8F0;
}
.file-input-field:disabled::file-selector-button {
    background: #E2E8F0;
    color: #94A3B8;
    border-color: #CBD5E1;
    cursor: not-allowed;
}

.current-icon-row {
    display: flex;
    align-items: center;
    gap: 14px;
    background: #FFF7ED;
    border: 1px solid #FFEDD5;
    border-radius: 10px;
    padding: 10px 14px;
    margin-bottom: 12px;
}
.icon-preview-bubble {
    width: 42px;
    height: 42px;
    background: #FFFFFF;
    border: 1.5px solid #FDBA74;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    flex-shrink: 0;
    box-shadow: 0 1px 3px rgba(249, 115, 22, 0.1);
}
.icon-preview-bubble img {
    max-width: 28px;
    max-height: 28px;
    object-fit: contain;
}
.icon-preview-info {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex: 1;
}
.icon-label {
    font-size: 12.5px;
    font-weight: 700;
    color: #9A3412;
    display: block;
}
.icon-subtext {
    font-size: 11px;
    color: #64748B;
    margin-top: 1px;
}
.remove-icon-toggle {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 11.5px;
    color: #EF4444;
    cursor: pointer;
    font-weight: 600;
    background: #FFFFFF;
    border: 1px solid #FEE2E2;
    padding: 4px 10px;
    border-radius: 6px;
    transition: all 0.15s ease;
}
.remove-icon-toggle:hover {
    background: #FEF2F2;
    border-color: #FECACA;
}
.remove-icon-toggle input {
    accent-color: #EF4444;
    cursor: pointer;
}

/* Main Showcase Image Card */
.main-showcase-image-card {
    background: linear-gradient(180deg, #F8FAFC 0%, #FFFFFF 100%);
    border: 1.5px solid #E2E8F0;
}
.showcase-img-header {
    margin-bottom: 14px;
}
.showcase-header-title-row {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}
.showcase-img-hint {
    font-size: 12px;
    color: #64748B;
    margin: 4px 0 0 0;
    line-height: 1.5;
}
.image-type-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 999px;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    line-height: 1;
}
.image-type-badge.custom {
    background: #ECFDF5;
    color: #059669;
    border: 1px solid #A7F3D0;
}
.image-type-badge.default {
    background: #F1F5F9;
    color: #475569;
    border: 1px solid #E2E8F0;
}
.image-type-badge.pending {
    background: #FFF7ED;
    color: #EA580C;
    border: 1px solid #FFEDD5;
}
.main-image-edit-layout {
    display: grid;
    grid-template-columns: 260px 1fr;
    gap: 16px;
    align-items: center;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 14px 16px;
}
@media (max-width: 680px) {
    .main-image-edit-layout {
        grid-template-columns: 1fr;
    }
}
.main-preview-container {
    display: flex;
    align-items: center;
    gap: 12px;
}
.main-image-bubble {
    width: 68px;
    height: 68px;
    border-radius: 10px;
    background: #F8FAFC;
    border: 1.5px solid #CBD5E1;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    flex-shrink: 0;
    box-shadow: 0 1px 4px rgba(15, 23, 42, 0.05);
}
.main-image-bubble img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 3px;
}
.main-preview-info {
    flex: 1;
    min-width: 0;
}
.main-preview-status {
    font-size: 12px;
    font-weight: 600;
    color: #0F172A;
    margin-bottom: 6px;
}
.main-upload-controls {
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.upload-sub-help {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 11.5px;
    color: #64748B;
}
.upload-sub-help .dot-indicator {
    width: 5px;
    height: 5px;
    border-radius: 50%;
    background: #94A3B8;
}

.modal-footer {
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 12px;
    padding: 16px 28px;
    border-top: 1px solid #E2E8F0;
    background: #FFFFFF;
    box-shadow: 0 -4px 14px rgba(15, 23, 42, 0.04);
    z-index: 2;
}

/* ========================================================
   RESPONSIVE ARCHITECTURE: TABLET & MOBILE BREAKPOINTS
   ======================================================== */

/* Tablet & Medium Screen Breakpoint (<= 1200px) */
@media (max-width: 1200px) {
    .featured-card-inner {
        display: grid !important;
        grid-template-columns: 170px minmax(0, 1fr) !important;
        grid-template-rows: auto auto !important;
        gap: 20px !important;
        padding: 20px !important;
        align-items: start !important;
    }

    .featured-card-media {
        grid-column: 1 / 2 !important;
        grid-row: 1 / 2 !important;
        width: 170px !important;
        height: 170px !important;
        max-width: 170px !important;
        flex-shrink: 0 !important;
    }

    .featured-card-content {
        grid-column: 2 / 3 !important;
        grid-row: 1 / 2 !important;
        min-width: 0 !important;
        width: 100% !important;
    }

    .features-preview-cards {
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)) !important;
        gap: 8px !important;
        min-width: 0 !important;
        width: 100% !important;
    }

    .featured-card-actions {
        grid-column: 1 / -1 !important;
        grid-row: 2 / 3 !important;
        display: grid !important;
        grid-template-columns: 1.4fr 1fr 1fr !important;
        gap: 10px !important;
        width: 100% !important;
        margin-top: 4px !important;
        padding-top: 14px !important;
        border-top: 1px solid #F1F5F9 !important;
    }

    .featured-card-actions form {
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    .featured-card-actions .btn {
        width: 100% !important;
        height: 42px !important;
        min-height: 42px !important;
        max-height: none !important;
        font-size: 13px !important;
        justify-content: center !important;
    }
}

/* Tablet & Mobile Header & Controls (<= 768px) */
@media (max-width: 768px) {
    .admin-featured-container {
        padding: 16px 12px 40px !important;
    }

    .page-header-row {
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 14px !important;
        margin-bottom: 20px !important;
    }

    .header-actions {
        width: 100% !important;
        display: grid !important;
        grid-template-columns: 1fr 1fr !important;
        gap: 10px !important;
    }

    .header-actions .btn {
        width: 100% !important;
        justify-content: center !important;
        min-height: 44px !important;
        padding: 10px 14px !important;
        font-size: 13px !important;
    }

    /* Stats & Tip Banner */
    .featured-stats-banner {
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: 12px !important;
        padding: 14px 16px !important;
    }

    .stat-pill {
        border-right: none !important;
        border-bottom: 1px solid #E2E8F0 !important;
        padding-right: 0 !important;
        padding-bottom: 10px !important;
        width: 100% !important;
    }

    .stat-tip {
        min-width: 0 !important;
        width: 100% !important;
        font-size: 12.5px !important;
    }

    /* Featured Product Card Mobile Stacking */
    .featured-card-inner {
        display: flex !important;
        flex-direction: column !important;
        gap: 16px !important;
        padding: 16px 14px !important;
        align-items: stretch !important;
    }

    .featured-card-media {
        width: 100% !important;
        max-width: 100% !important;
        height: 200px !important;
        margin: 0 auto !important;
    }

    .featured-card-content {
        width: 100% !important;
        min-width: 0 !important;
    }

    .features-preview-cards {
        grid-template-columns: 1fr !important;
        gap: 8px !important;
        width: 100% !important;
    }

    /* Featured Product Actions */
    .featured-card-actions {
        grid-column: auto !important;
        grid-row: auto !important;
        display: grid !important;
        grid-template-columns: 1.3fr 1fr 1fr !important;
        gap: 10px !important;
        width: 100% !important;
        border-top: 1px solid #F1F5F9 !important;
        padding-top: 12px !important;
        margin-top: 2px !important;
    }

    .featured-card-actions .btn {
        height: 44px !important;
        min-height: 44px !important;
        max-height: none !important;
        font-size: 13px !important;
    }

    /* Modal Responsiveness */
    .modal-backdrop {
        padding: 8px !important;
        align-items: flex-end !important;
    }

    .modal-dialog-featured {
        max-height: 94vh !important;
        height: 94vh !important;
        border-radius: 18px 18px 0 0 !important;
    }

    .modal-header {
        padding: 16px 18px !important;
    }

    .modal-title {
        font-size: 16px !important;
    }

    .modal-subtitle {
        font-size: 12px !important;
    }

    .modal-body-scrollable {
        padding: 16px 14px !important;
        gap: 16px !important;
    }

    .form-group-card {
        padding: 14px 14px !important;
        border-radius: 12px !important;
    }

    .feature-edit-box {
        padding: 14px 14px !important;
        border-radius: 14px !important;
    }

    .feature-box-header {
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: 8px !important;
    }

    .feature-inputs-row {
        grid-template-columns: 1fr !important;
        gap: 10px !important;
    }

    .icon-input-dual {
        grid-template-columns: 1fr !important;
        gap: 12px !important;
        padding: 12px !important;
    }

    .dual-divider {
        margin: 2px 0 !important;
    }

    .main-image-edit-layout {
        grid-template-columns: 1fr !important;
        gap: 12px !important;
        padding: 12px !important;
    }

    .modal-footer {
        padding: 12px 16px !important;
        flex-direction: column-reverse !important;
        gap: 8px !important;
    }

    .modal-footer .btn {
        width: 100% !important;
        min-height: 44px !important;
        justify-content: center !important;
    }
}

/* Compact Mobile Screens (<= 540px) */
@media (max-width: 540px) {
    .page-heading {
        font-size: 20px !important;
    }

    .featured-card-actions {
        grid-template-columns: 1fr !important;
        gap: 8px !important;
    }

    .featured-info-grid {
        flex-direction: column !important;
        gap: 12px !important;
        padding: 12px !important;
    }
}

/* Ultra Compact Mobile (<= 480px) */
@media (max-width: 480px) {
    .admin-featured-container {
        padding: 12px 8px 36px !important;
    }

    .header-actions {
        grid-template-columns: 1fr !important;
    }

    .featured-card-inner {
        padding: 14px 12px !important;
        gap: 14px !important;
    }

    .form-control,
    .file-input-field {
        font-size: 16px !important; /* iOS Safari auto-zoom prevention */
    }

    .featured-product-name {
        font-size: 17px !important;
    }

    .price-sale {
        font-size: 17px !important;
    }
}
</style>

<script>
// ----------------------------------------------------
// Featured Modal Dirty Tracking & Protection System
// ----------------------------------------------------
var isFeatureFormSubmitting = false;
var initialFeatureModalSnapshot = null;

function serializeFeatureModalState() {
    var form = document.getElementById('featureHighlightsForm');
    if (!form) return '';

    var parts = [];
    var elements = form.querySelectorAll('input, select, textarea');
    elements.forEach(function(el) {
        if (!el.name || el.type === 'submit' || el.type === 'button') return;
        if (el.name === 'csrf_token' || el.name === '_csrf_token') return;

        if (el.type === 'checkbox' || el.type === 'radio') {
            parts.push(el.name + '=' + (el.checked ? '1' : '0'));
        } else if (el.type === 'file') {
            if (el.files && el.files.length > 0) {
                var fInfo = [];
                for (var i = 0; i < el.files.length; i++) {
                    fInfo.push(el.files[i].name + ':' + el.files[i].size);
                }
                parts.push(el.name + '=' + fInfo.join(','));
            } else {
                parts.push(el.name + '=0');
            }
        } else {
            parts.push(el.name + '=' + encodeURIComponent(el.value || ''));
        }
    });

    return parts.sort().join('&');
}

function isFeatureModalDirty() {
    if (typeof isFeatureFormSubmitting !== 'undefined' && isFeatureFormSubmitting) return false;
    var modal = document.getElementById('featureModalBackdrop');
    if (!modal || modal.style.display === 'none') return false;
    if (!initialFeatureModalSnapshot) return false;
    return serializeFeatureModalState() !== initialFeatureModalSnapshot;
}

function updateFeatureModalDirtyBadge() {
    var badge = document.getElementById('feature-modal-dirty-badge');
    if (!badge) return;
    var dirty = isFeatureModalDirty();
    badge.style.display = dirty ? 'inline-flex' : 'none';
}

function forceCloseFeatureModal() {
    var modal = document.getElementById('featureModalBackdrop');
    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = '';
    }
    initialFeatureModalSnapshot = null;
    updateFeatureModalDirtyBadge();
}

function requestCloseFeatureModal() {
    if (!isFeatureModalDirty()) {
        forceCloseFeatureModal();
        return;
    }

    var title = 'Unsaved Feature Changes?';
    var message = 'You have unsaved changes to this product\'s feature highlights! If you close without clicking "Save Feature Highlights", all your edited data will not be saved and will be lost. (Save na kore close korle apnar edited feature highlights data haray jabe).\n\nAre you sure you want to discard your changes?';
    var confirmText = 'Yes, Discard Changes';
    var cancelText = 'Keep Editing';

    if (window.AdminConfirm) {
        window.AdminConfirm({
            title: title,
            message: message,
            confirmText: confirmText,
            cancelText: cancelText,
            type: 'warning'
        }).then(function(confirmed) {
            if (confirmed) {
                forceCloseFeatureModal();
            }
        });
    } else {
        if (confirm(message)) {
            forceCloseFeatureModal();
        }
    }
}

function closeFeatureModal() {
    requestCloseFeatureModal();
}

/**
 * Open the feature modal and populate product data.
 */
function openFeatureModal(data) {
    var modal = document.getElementById('featureModalBackdrop');
    var form = document.getElementById('featureHighlightsForm');
    var titleEl = document.getElementById('modalProductTitle');
    var taglineInput = document.getElementById('inputTagline');

    if (!modal || !form) return;

    form.action = (window.TechStoreBaseUrl || '') + '/admin/featured-products/' + data.id + '/highlights';
    titleEl.textContent = 'Edit Features — ' + data.name;
    taglineInput.value = data.tagline || '';

    // Main Showcase Image Setup
    var mainCustom = data.custom_image || '';
    var mainDefault = data.default_thumbnail || '';
    var mainPreviewImg = document.getElementById('main_showcase_preview_img');
    var mainBadge = document.getElementById('main_image_source_badge');
    var mainStatus = document.getElementById('main_preview_status');
    var mainFileInput = document.getElementById('custom_image_file');
    var mainRemoveWrap = document.getElementById('main_remove_custom_wrap');
    var mainRemoveCheck = document.getElementById('remove_custom_image');

    if (mainFileInput) mainFileInput.value = '';
    if (mainRemoveCheck) mainRemoveCheck.checked = false;

    if (mainCustom) {
        if (mainPreviewImg) {
            mainPreviewImg.src = mainCustom;
            mainPreviewImg.dataset.defaultSrc = mainDefault;
            mainPreviewImg.dataset.customSrc = mainCustom;
        }
        if (mainBadge) {
            mainBadge.textContent = 'Custom Showcase Active';
            mainBadge.className = 'image-type-badge custom';
        }
        if (mainStatus) mainStatus.textContent = 'Custom showcase image is active on homepage';
        if (mainRemoveWrap) mainRemoveWrap.style.display = 'block';
    } else {
        if (mainPreviewImg) {
            mainPreviewImg.src = mainDefault || '<?= asset('/assets/images/placeholder.png') ?>';
            mainPreviewImg.dataset.defaultSrc = mainDefault;
            mainPreviewImg.dataset.customSrc = '';
        }
        if (mainBadge) {
            mainBadge.textContent = 'Default Catalog Image';
            mainBadge.className = 'image-type-badge default';
        }
        if (mainStatus) mainStatus.textContent = 'Using primary product catalog image';
        if (mainRemoveWrap) mainRemoveWrap.style.display = 'none';
    }

    // Populate the 3 features
    for (var i = 1; i <= 3; i++) {
        var tInput = document.getElementById('f' + i + '_title');
        var sInput = document.getElementById('f' + i + '_subtitle');
        var fFileInput = document.getElementById('f' + i + '_icon_file');
        var lInput = document.getElementById('f' + i + '_icon_link');
        var currWrap = document.getElementById('current_icon_wrap_' + i);
        var currImg = document.getElementById('current_icon_img_' + i);
        var currSub = document.getElementById('current_icon_subtext_' + i);
        var remCheck = document.getElementById('f' + i + '_remove');

        if (tInput) tInput.value = data['feature' + i + '_title'] || '';
        if (sInput) sInput.value = data['feature' + i + '_subtitle'] || '';

        // Reset file input
        if (fFileInput) {
            fFileInput.value = '';
            fFileInput.disabled = false;
        }

        // Reset link input
        if (lInput) {
            lInput.value = '';
            lInput.disabled = false;
            lInput.placeholder = 'https://... (Optional but recommended for design)';
        }

        if (remCheck) remCheck.checked = false;

        var existingIcon = data['feature' + i + '_icon'] || '';
        if (currWrap) {
            currWrap.dataset.initial = existingIcon;
            if (existingIcon && currImg) {
                currImg.src = existingIcon;
                currImg.style.display = 'block';
                currWrap.style.display = 'flex';
                if (currSub) currSub.textContent = 'Currently saved for this feature';
            } else {
                currWrap.style.display = 'none';
            }
        }
    }

    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';

    // Capture clean baseline snapshot after all inputs have been populated
    setTimeout(function() {
        initialFeatureModalSnapshot = serializeFeatureModalState();
        updateFeatureModalDirtyBadge();
    }, 60);
}

/**
 * Handle new file selection for main showcase product image.
 */
function handleMainImageUploadChange(input) {
    if (!input || !input.files || !input.files[0]) return;
    var file = input.files[0];
    var reader = new FileReader();
    reader.onload = function(e) {
        var img = document.getElementById('main_showcase_preview_img');
        var badge = document.getElementById('main_image_source_badge');
        var status = document.getElementById('main_preview_status');
        var remCheck = document.getElementById('remove_custom_image');
        if (img) img.src = e.target.result;
        if (badge) {
            badge.textContent = 'New Image Selected';
            badge.className = 'image-type-badge pending';
        }
        if (status) status.textContent = 'Selected: ' + file.name + ' (will save upon submit)';
        if (remCheck) remCheck.checked = false;
    };
    reader.readAsDataURL(file);
}

/**
 * Toggle removal of custom showcase image to revert to catalog default.
 */
function toggleRemoveCustomImage(check) {
    var img = document.getElementById('main_showcase_preview_img');
    var badge = document.getElementById('main_image_source_badge');
    var status = document.getElementById('main_preview_status');
    var fileInput = document.getElementById('custom_image_file');

    if (!img) return;

    if (check.checked) {
        if (fileInput) fileInput.value = '';
        img.src = img.dataset.defaultSrc || '<?= asset('/assets/images/placeholder.png') ?>';
        if (badge) {
            badge.textContent = 'Reverting to Default';
            badge.className = 'image-type-badge default';
        }
        if (status) status.textContent = 'Will revert to default product catalog image upon save';
    } else {
        img.src = img.dataset.customSrc || img.dataset.defaultSrc || '<?= asset('/assets/images/placeholder.png') ?>';
        if (badge) {
            badge.textContent = 'Custom Showcase Active';
            badge.className = 'image-type-badge custom';
        }
        if (status) status.textContent = 'Custom showcase image is active on homepage';
    }
}

/**
 * Strict mutual exclusion: When a file is chosen, clear and disable the link input,
 * and show a live thumbnail preview.
 */
function handleIconUploadChange(idx) {
    var fileInput = document.getElementById('f' + idx + '_icon_file');
    var linkInput = document.getElementById('f' + idx + '_icon_link');
    var currWrap = document.getElementById('current_icon_wrap_' + idx);
    var currImg = document.getElementById('current_icon_img_' + idx);
    var currSub = document.getElementById('current_icon_subtext_' + idx);

    if (fileInput && fileInput.files && fileInput.files.length > 0) {
        if (linkInput) {
            linkInput.value = '';
            linkInput.placeholder = '(Upload selected — URL disabled)';
            linkInput.disabled = true;
        }

        // Live preview of the uploaded file
        if (currWrap && currImg) {
            var file = fileInput.files[0];
            try {
                currImg.src = URL.createObjectURL(file);
                currWrap.style.display = 'flex';
                if (currSub) currSub.textContent = 'New file chosen: ' + file.name;
            } catch (e) {}
        }
    } else {
        if (linkInput) {
            linkInput.disabled = false;
            linkInput.placeholder = 'https://... (SVG, PNG, CDN)';
        }
        restoreInitialIcon(idx);
    }
}

/**
 * Strict mutual exclusion: When a link is typed, clear and disable the file input,
 * and preview the image.
 */
function handleIconLinkInput(idx) {
    var fileInput = document.getElementById('f' + idx + '_icon_file');
    var linkInput = document.getElementById('f' + idx + '_icon_link');
    var currWrap = document.getElementById('current_icon_wrap_' + idx);
    var currImg = document.getElementById('current_icon_img_' + idx);
    var currSub = document.getElementById('current_icon_subtext_' + idx);

    if (linkInput && linkInput.value.trim() !== '') {
        if (fileInput) {
            fileInput.value = '';
            fileInput.disabled = true;
        }

        // Live preview of URL if valid
        var val = linkInput.value.trim();
        if (currWrap && currImg) {
            currImg.src = val;
            currWrap.style.display = 'flex';
            if (currSub) currSub.textContent = 'URL icon preview';
        }
    } else {
        if (fileInput) {
            fileInput.disabled = false;
        }
        restoreInitialIcon(idx);
    }
}

/**
 * Restore initial icon state if user clears new input.
 */
function restoreInitialIcon(idx) {
    var currWrap = document.getElementById('current_icon_wrap_' + idx);
    var currImg = document.getElementById('current_icon_img_' + idx);
    var currSub = document.getElementById('current_icon_subtext_' + idx);
    if (!currWrap) return;

    var initial = currWrap.dataset.initial || '';
    if (initial && currImg) {
        currImg.src = initial;
        currWrap.style.display = 'flex';
        if (currSub) currSub.textContent = 'Currently saved for this feature';
    } else {
        currWrap.style.display = 'none';
    }
}

// Modal Event Listeners & Dirty Protection
document.addEventListener('DOMContentLoaded', function() {
    var backdrop = document.getElementById('featureModalBackdrop');
    if (backdrop) {
        backdrop.addEventListener('click', function(e) {
            if (e.target === backdrop) {
                requestCloseFeatureModal();
            }
        });
    }

    // Escape key closes modal
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            var modal = document.getElementById('featureModalBackdrop');
            if (modal && modal.style.display !== 'none') {
                e.preventDefault();
                requestCloseFeatureModal();
            }
        }
    });

    // Monitor input & change on feature form
    document.addEventListener('input', function(e) {
        if (e.target && e.target.closest('#featureHighlightsForm')) {
            updateFeatureModalDirtyBadge();
        }
    });
    document.addEventListener('change', function(e) {
        if (e.target && e.target.closest('#featureHighlightsForm')) {
            updateFeatureModalDirtyBadge();
        }
    });

    // Mark form as submitting on save
    var featureForm = document.getElementById('featureHighlightsForm');
    if (featureForm) {
        featureForm.addEventListener('submit', function() {
            isFeatureFormSubmitting = true;
        });
    }

    // Intercept clicks on navigation links if modal is dirty
    document.addEventListener('click', function(e) {
        if (isFeatureFormSubmitting) return;
        if (!isFeatureModalDirty()) return;

        var link = e.target.closest('a');
        if (!link) return;

        var href = link.getAttribute('href');
        if (!href || href === '#' || href.startsWith('javascript:')) return;
        if (link.target === '_blank') return;

        e.preventDefault();
        e.stopPropagation();

        var title = 'Unsaved Feature Changes?';
        var message = 'You have unsaved changes to this product\'s feature highlights! If you leave without clicking "Save Feature Highlights", all your edited data will not be saved and will be lost. (Save na kore onno page a gele apnar edited feature highlights data haray jabe).\n\nAre you sure you want to discard your changes and leave?';

        if (window.AdminConfirm) {
            window.AdminConfirm({
                title: title,
                message: message,
                confirmText: 'Yes, Discard & Leave',
                cancelText: 'Keep Editing',
                type: 'warning'
            }).then(function(confirmed) {
                if (confirmed) {
                    isFeatureFormSubmitting = true;
                    window.location.href = link.href;
                }
            });
        } else {
            if (confirm(message)) {
                isFeatureFormSubmitting = true;
                window.location.href = link.href;
            }
        }
    }, true);

    // Browser tab close / reload protection
    window.addEventListener('beforeunload', function(e) {
        if (isFeatureModalDirty() && !isFeatureFormSubmitting) {
            e.preventDefault();
            e.returnValue = '';
            return '';
        }
    });
});
</script>
