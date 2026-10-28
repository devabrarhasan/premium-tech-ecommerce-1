<?php
/**
 * Admin Top Categories Management View
 * Manage Homepage Bestselling Categories Showcase (Strictly Maximum 4 Cards)
 * 
 * @var array $categories
 * @var array $slots
 * @var int $totalActive
 * @var string $pageTitle
 */
use App\Core\View;
use App\Core\Session;

$csrfToken = csrf_token();
?>

<div class="top-cat-mgmt-container">

    <!-- 1. Header Section -->
    <div class="top-cat-page-header">
        <div class="header-left">
            <div class="breadcrumbs">
                <a href="<?= url('/admin') ?>">Dashboard</a>
                <span class="sep">/</span>
                <span>Content &amp; SEO</span>
                <span class="sep">/</span>
                <span class="current">Top Categories</span>
            </div>
            <div class="header-title-row">
                <h1 class="page-title">Top Categories Showcase</h1>
                <span class="badge-slots-count">Max 4 Homepage Cards</span>
                <span class="badge-status-live" id="liveCountBadge">
                    <span class="live-dot"></span>
                    <span id="activeCountText"><?= (int) $totalActive ?> Active on Homepage</span>
                </span>
                <span id="top-dirty-status-badge" style="display: none; align-items: center; gap: 5px; padding: 3px 10px; background: #FFF7ED; border: 1px solid #FDBA74; border-radius: 9999px; font-size: 12px; font-weight: 700; color: #EA580C; letter-spacing: 0.02em;">
                    <svg width="10" height="10" viewBox="0 0 24 24" fill="#EA580C"><circle cx="12" cy="12" r="10"/></svg>
                    <span>Unsaved Changes</span>
                </span>
            </div>
            <p class="header-subtitle">
                Manage the high-impact "Bestselling Categories" showcase on your storefront homepage. Select categories from your existing catalog for automatic product filtering links, set custom taglines, and upload high-resolution artwork.
            </p>
        </div>

        <div class="header-actions">
            <a href="<?= url('/#bestselling-categories') ?>" target="_blank" class="btn-preview-storefront">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                <span>View on Homepage</span>
            </a>
            <button type="submit" form="topCategoriesBatchForm" class="btn-save-all" id="btnSaveAllTop">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                <span>Save All 4 Cards</span>
            </button>
        </div>
    </div>

    <!-- Flash Messages -->
    <?php if ($flashSuccess = Session::getFlash('success')): ?>
        <div class="flash-alert flash-success">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            <div><?= $flashSuccess ?></div>
        </div>
    <?php endif; ?>

    <?php if ($flashError = Session::getFlash('error')): ?>
        <div class="flash-alert flash-error">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <div><?= $flashError ?></div>
        </div>
    <?php endif; ?>

    <!-- Rules & Helper Banner -->
    <div class="rules-info-banner">
        <div class="rules-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#EA580C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
        </div>
        <div class="rules-content">
            <div class="rules-title">How Top Categories Work:</div>
            <div class="rules-grid">
                <div class="rule-item">
                    <span class="rule-num">1</span>
                    <span><strong>Catalog Required:</strong> Selected categories must exist in your <a href="<?= url('/admin/categories') ?>" target="_blank">Categories catalog</a>.</span>
                </div>
                <div class="rule-item">
                    <span class="rule-num">2</span>
                    <span><strong>Auto Linking:</strong> The card and arrow button automatically link to <code>/products?category={slug}</code>.</span>
                </div>
                <div class="rule-item">
                    <span class="rule-num">3</span>
                    <span><strong>Custom URL Override:</strong> Enter a custom URL if you want to link anywhere else (e.g. custom landing page).</span>
                </div>
                <div class="rule-item">
                    <span class="rule-num">4</span>
                    <span><strong>Real-time DB Sync:</strong> Any changes made below automatically save to database and update this live preview instantly.</span>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Live Storefront Realtime Interactive Preview -->
    <div class="live-preview-section">
        <div class="preview-header">
            <div class="preview-title-group">
                <div class="preview-badge">LIVE STOREFRONT PREVIEW</div>
                <h3 class="preview-heading">Homepage Appearance</h3>
                <p class="preview-sub">Changes made below are synced to database and rendered instantly in this preview.</p>
            </div>
            <div class="preview-header-right">
                <span class="preview-indicator is-synced" id="liveSyncStatus">
                    <span class="pulse-dot dot-synced" id="syncStatusDot"></span>
                    <span id="syncStatusText">Synced with Database</span>
                </span>
                <button type="button" class="btn-preview-refresh" onclick="reloadLiveSlots()" title="Reload cards directly from Database">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 4v6h-6"></path><path d="M1 20v-6h6"></path><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path></svg>
                    <span>Refresh</span>
                </button>
            </div>
        </div>

        <div class="storefront-preview-canvas">
            <div class="preview-section-eyebrow">TOP CATEGORIES</div>
            <div class="preview-section-heading">Bestselling Categories</div>
            <div class="preview-section-sub">Explore our most popular tech categories, handpicked for you.</div>

            <div class="preview-cards-grid">
                <?php for ($i = 1; $i <= 4; $i++): ?>
                    <?php 
                        $card = $slots[$i] ?? null;
                        $pTitle = $card ? $card->getEffectiveTitle() : "Category #{$i}";
                        $pSub = $card ? ($card->subtitle ?? '') : "Subtitle for card {$i}";
                        $pImg = $card && !empty($card->image) ? asset($card->image) : asset('/assets/images/bestselling/cat_laptop.png');
                        $pActive = $card ? $card->isActive() : true;
                        $pUrl = $card ? $card->getEffectiveUrl() : '#';
                    ?>
                    <div class="preview-card <?= !$pActive ? 'is-inactive' : '' ?>" id="previewCard_<?= $i ?>">
                        <div class="preview-card-info">
                            <div>
                                <div class="preview-card-title" id="previewTitle_<?= $i ?>"><?= View::e($pTitle) ?></div>
                                <div class="preview-card-desc" id="previewSub_<?= $i ?>"><?= View::e($pSub) ?></div>
                            </div>
                            <div class="preview-card-btn">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                            </div>
                        </div>
                        <div class="preview-card-img-wrap">
                            <img src="<?= htmlspecialchars($pImg) ?>" id="previewImg_<?= $i ?>" alt="Category Preview" class="preview-card-img">
                        </div>
                        <div class="preview-inactive-overlay" id="previewOverlay_<?= $i ?>" style="<?= $pActive ? 'display:none;' : '' ?>">
                            <span>Disabled</span>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
        </div>
    </div>

    <!-- 3. Form: 4 Cards Configuration Grid -->
    <form action="<?= url('/admin/top-categories/save') ?>" method="POST" enctype="multipart/form-data" id="topCategoriesBatchForm">
        <?= csrf_field() ?>

        <div class="slots-editor-grid">
            <?php for ($i = 1; $i <= 4; $i++): ?>
                <?php 
                    $card = $slots[$i] ?? null;
                    $cardId = $card ? (int) $card->id : null;
                    $selectedCatId = $card ? (int) $card->category_id : null;
                    $cardTitle = $card ? (string) ($card->title ?? '') : '';
                    $cardSubtitle = $card ? (string) ($card->subtitle ?? '') : '';
                    $cardImage = $card ? (string) ($card->image ?? '') : '';
                    $cardCustomUrl = $card ? (string) ($card->custom_url ?? '') : '';
                    $cardIsActive = $card ? (bool) $card->is_active : true;

                    // Selected category slug for link display
                    $selectedCatSlug = '';
                    $selectedCatName = '';
                    if ($selectedCatId) {
                        foreach ($categories as $cat) {
                            if ((int) $cat->id === $selectedCatId) {
                                $selectedCatSlug = $cat->slug;
                                $selectedCatName = $cat->name;
                                break;
                            }
                        }
                    }
                ?>
                <div class="slot-editor-card" id="slotCard_<?= $i ?>">
                    <input type="hidden" name="slots[<?= $i ?>][id]" value="<?= $cardId ?? '' ?>">
                    <input type="hidden" name="slots[<?= $i ?>][has_configured]" value="1">
                    <input type="hidden" name="slots[<?= $i ?>][existing_image]" value="<?= View::e($cardImage) ?>" id="existingImage_<?= $i ?>">

                    <!-- Slot Card Header -->
                    <div class="slot-card-header">
                        <div class="slot-badge-group">
                            <span class="slot-number-badge">Card #<?= $i ?></span>
                            <span class="slot-pos-tag">Position <?= $i ?> of 4</span>
                            <span class="slot-sync-badge is-synced" id="slotSyncBadge_<?= $i ?>" title="Real-time database sync status">
                                <span class="slot-sync-dot"></span>
                                <span id="slotSyncText_<?= $i ?>"><?= $cardId ? 'Saved in DB' : 'Ready' ?></span>
                            </span>
                        </div>
                        
                        <!-- Active Toggle -->
                        <div class="slot-toggle-wrap">
                            <label class="switch-control" title="Toggle active on homepage">
                                <input type="checkbox" name="slots[<?= $i ?>][is_active]" value="1" <?= $cardIsActive ? 'checked' : '' ?> onchange="onSlotToggleChanged(<?= $i ?>, this.checked, <?= $cardId ? $cardId : 'null' ?>)">
                                <span class="switch-slider"></span>
                            </label>
                            <span class="switch-label" id="switchLabel_<?= $i ?>"><?= $cardIsActive ? 'Active' : 'Inactive' ?></span>
                        </div>
                    </div>

                    <!-- Slot Card Body -->
                    <div class="slot-card-body">

                        <!-- Field 1: Category Name (From Catalog) -->
                        <div class="form-group-custom">
                            <label class="form-label-custom">
                                Category Name <span class="req">*</span>
                                <span class="label-hint">Must exist in Categories catalog</span>
                            </label>
                            <div class="select-wrapper">
                                <select name="slots[<?= $i ?>][category_id]" class="form-select-custom category-selector" id="catSelect_<?= $i ?>" required onchange="onCategoryChanged(<?= $i ?>)">
                                    <option value="" disabled <?= empty($selectedCatId) ? 'selected' : '' ?>>-- Select a Category --</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= (int) $cat->id ?>" 
                                                data-name="<?= View::e($cat->name) ?>" 
                                                data-slug="<?= View::e($cat->slug) ?>"
                                                <?= ($selectedCatId === (int) $cat->id) ? 'selected' : '' ?>>
                                            <?= View::e($cat->name) ?> (slug: <?= View::e($cat->slug) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <svg class="select-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
                            </div>
                            <!-- Auto URL Hint -->
                            <div class="auto-link-hint" id="autoLinkHint_<?= $i ?>">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#EA580C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path></svg>
                                <span>Auto-link: <code id="autoLinkSlug_<?= $i ?>"><?= !empty($selectedCatSlug) ? '/products?category=' . View::e($selectedCatSlug) : 'Select category' ?></code></span>
                            </div>
                        </div>

                        <!-- Field 2: Custom Display Title (Optional Override) -->
                        <div class="form-group-custom">
                            <label class="form-label-custom">
                                Card Display Title
                                <span class="label-hint">Optional (Defaults to Category Name)</span>
                            </label>
                            <input type="text" name="slots[<?= $i ?>][title]" class="form-input-custom" id="titleInput_<?= $i ?>" value="<?= View::e($cardTitle) ?>" placeholder="e.g. Laptops, Smart TV's" oninput="onTitleChanged(<?= $i ?>)">
                        </div>

                        <!-- Field 3: Subtitle / Tagline Text -->
                        <div class="form-group-custom">
                            <label class="form-label-custom">
                                Subtitle / Tagline Text
                                <span class="label-hint">Text shown under category name</span>
                            </label>
                            <input type="text" name="slots[<?= $i ?>][subtitle]" class="form-input-custom" id="subInput_<?= $i ?>" value="<?= View::e($cardSubtitle) ?>" placeholder="e.g. Work. Create. Play." oninput="onSubtitleChanged(<?= $i ?>)">
                        </div>

                        <!-- Field 4: Category Image Upload -->
                        <div class="form-group-custom">
                            <label class="form-label-custom">
                                Category Image <span class="req">*</span>
                                <span class="label-hint">Transparent PNG/WebP recommended</span>
                            </label>

                            <div class="image-upload-box">
                                <div class="image-thumb-preview">
                                    <img src="<?= !empty($cardImage) ? htmlspecialchars(asset($cardImage)) : htmlspecialchars(asset('/assets/images/bestselling/cat_laptop.png')) ?>" id="cardThumb_<?= $i ?>" alt="Thumbnail">
                                </div>
                                <div class="image-upload-controls">
                                    <label class="btn-choose-file" for="fileInput_<?= $i ?>">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                                        <span>Upload New Image</span>
                                    </label>
                                    <input type="file" name="image_file_<?= $i ?>" id="fileInput_<?= $i ?>" accept="image/png,image/jpeg,image/webp,image/svg+xml" class="file-hidden-input" onchange="onImageSelected(<?= $i ?>, this)">
                                    <div class="file-selected-name" id="fileName_<?= $i ?>"><?= !empty($cardImage) ? basename($cardImage) : 'No new file chosen' ?></div>
                                </div>
                            </div>
                        </div>

                        <!-- Field 5: Custom URL Override (Optional) -->
                        <div class="form-group-custom">
                            <label class="form-label-custom">
                                Custom URL Override
                                <span class="label-hint">Optional link override</span>
                            </label>
                            <input type="text" name="slots[<?= $i ?>][custom_url]" class="form-input-custom" id="customUrlInput_<?= $i ?>" value="<?= View::e($cardCustomUrl) ?>" placeholder="e.g. /products?brand=apple or https://..." oninput="onCustomUrlChanged(<?= $i ?>)">
                        </div>

                    </div>

                    <!-- Slot Card Footer: Quick Save Button -->
                    <div class="slot-card-footer">
                        <button type="button" class="btn-quick-save" id="btnQuickSave_<?= $i ?>" onclick="quickSaveSlot(<?= $i ?>)">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            <span>Quick Save Card #<?= $i ?></span>
                        </button>
                    </div>

                </div>
            <?php endfor; ?>
        </div>

        <!-- Bottom Sticky Action Bar -->
        <div class="bottom-action-bar">
            <div class="bottom-info">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                <span>Ready to publish changes? Click below to save all 4 homepage category slots at once.</span>
            </div>
            <div class="bottom-buttons">
                <a href="<?= url('/admin/top-categories') ?>" class="btn-cancel" onclick="event.preventDefault(); handleTopCategoriesLeave('<?= url('/admin/top-categories') ?>');">Reset</a>
                <button type="submit" class="btn-save-all-large">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                    <span>Save All Changes</span>
                </button>
            </div>
        </div>

    </form>

</div>

<!-- Stylesheet -->
<style>
/* Container & Headers */
.top-cat-mgmt-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 24px 28px 80px 28px;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
}
.top-cat-page-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 24px;
    margin-bottom: 24px;
    flex-wrap: wrap;
}
.breadcrumbs {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: #64748B;
    margin-bottom: 8px;
}
.breadcrumbs a {
    color: #64748B;
    text-decoration: none;
    transition: color 0.15s ease;
}
.breadcrumbs a:hover {
    color: #0F172A;
}
.breadcrumbs .sep {
    color: #CBD5E1;
}
.breadcrumbs .current {
    color: #0F172A;
    font-weight: 600;
}
.header-title-row {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 8px;
}
.page-title {
    font-size: 26px;
    font-weight: 800;
    color: #0F172A;
    letter-spacing: -0.02em;
    margin: 0;
}
.badge-slots-count {
    background: #FFF7ED;
    color: #EA580C;
    font-size: 12px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 9999px;
    border: 1px solid #FFEDD5;
}
.badge-status-live {
    background: #ECFDF5;
    color: #059669;
    font-size: 12px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 9999px;
    border: 1px solid #A7F3D0;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.live-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #10B981;
    box-shadow: 0 0 6px rgba(16, 185, 129, 0.6);
}
.header-subtitle {
    font-size: 14.5px;
    color: #64748B;
    margin: 0;
    max-width: 820px;
    line-height: 1.5;
}
.header-actions {
    display: flex;
    align-items: center;
    gap: 12px;
}
.btn-preview-storefront {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    color: #334155;
    font-size: 13.5px;
    font-weight: 600;
    padding: 9px 16px;
    border-radius: 10px;
    text-decoration: none;
    box-shadow: 0 1px 2px rgba(0,0,0,0.03);
    transition: all 0.2s ease;
}
.btn-preview-storefront:hover {
    background: #FFF7ED;
    border-color: #FFEDD5;
    color: #EA580C;
}
.btn-save-all {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: linear-gradient(135deg, #EA580C 0%, #F97316 100%);
    border: none;
    color: #FFFFFF;
    font-size: 13.5px;
    font-weight: 700;
    padding: 9px 20px;
    border-radius: 10px;
    cursor: pointer;
    box-shadow: 0 4px 14px rgba(234, 88, 12, 0.32);
    transition: all 0.2s ease;
}
.btn-save-all:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(234, 88, 12, 0.42);
}

/* Flash Messages */
.flash-alert {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 14px 18px;
    border-radius: 12px;
    font-size: 14px;
    margin-bottom: 20px;
    line-height: 1.5;
}
.flash-success {
    background: #F0FDF4;
    border: 1px solid #BBF7D0;
    color: #166534;
}
.flash-error {
    background: #FEF2F2;
    border: 1px solid #FECACA;
    color: #991B1B;
}

/* Rules Banner */
.rules-info-banner {
    background: #FFFDF9;
    border: 1px solid #FED7AA;
    border-left: 4px solid #EA580C;
    border-radius: 14px;
    padding: 16px 20px;
    display: flex;
    align-items: flex-start;
    gap: 16px;
    margin-bottom: 28px;
}
.rules-icon {
    flex-shrink: 0;
    margin-top: 2px;
}
.rules-title {
    font-size: 14px;
    font-weight: 800;
    color: #9A3412;
    margin-bottom: 8px;
}
.rules-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
}
.rule-item {
    font-size: 12.5px;
    color: #431407;
    line-height: 1.45;
    display: flex;
    align-items: flex-start;
    gap: 8px;
}
.rule-item a {
    color: #EA580C;
    font-weight: 600;
    text-decoration: underline;
}
.rule-num {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: #FFEDD5;
    color: #C2410C;
    font-size: 11px;
    font-weight: 800;
    flex-shrink: 0;
    margin-top: 1px;
}
.rule-item code {
    background: #FFEDD5;
    padding: 1px 5px;
    border-radius: 4px;
    font-size: 11px;
    color: #9A3412;
}

/* Real-time Storefront Preview Section */
.live-preview-section {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-top: 4px solid #EA580C;
    border-radius: 18px;
    padding: 24px 28px 28px 28px;
    margin-bottom: 32px;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
}
.preview-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 24px;
    padding-bottom: 16px;
    border-bottom: 1px dashed #E2E8F0;
    flex-wrap: wrap;
    gap: 12px;
}
.preview-header-right {
    display: flex;
    align-items: center;
    gap: 10px;
}
.preview-badge {
    color: #EA580C;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    margin-bottom: 4px;
}
.preview-heading {
    font-size: 18px;
    font-weight: 800;
    color: #0F172A;
    margin: 0 0 2px 0;
}
.preview-sub {
    font-size: 13px;
    color: #64748B;
    margin: 0;
}
.preview-indicator {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: #FFF7ED;
    border: 1px solid #FFEDD5;
    color: #C2410C;
    font-size: 12px;
    font-weight: 700;
    padding: 5px 12px;
    border-radius: 9999px;
    transition: all 0.2s ease;
}
.preview-indicator.is-saving {
    background: #FFFBEB;
    border-color: #FDE68A;
    color: #B45309;
}
.preview-indicator.is-error {
    background: #FEF2F2;
    border-color: #FECACA;
    color: #DC2626;
}
.pulse-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #EA580C;
    box-shadow: 0 0 6px rgba(234, 88, 12, 0.6);
}
.pulse-dot.dot-synced {
    background: #10B981;
    box-shadow: 0 0 6px rgba(16, 185, 129, 0.6);
}
.pulse-dot.dot-saving {
    background: #F59E0B;
    box-shadow: 0 0 6px rgba(245, 158, 11, 0.6);
    animation: livePulse 1s infinite;
}
.btn-preview-refresh {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    color: #475569;
    font-size: 12px;
    font-weight: 600;
    padding: 5px 11px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s ease;
}
.btn-preview-refresh:hover {
    background: #FFF7ED;
    border-color: #FFEDD5;
    color: #EA580C;
}
@keyframes livePulse {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(234, 88, 12, 0.7); }
    70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(234, 88, 12, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(234, 88, 12, 0); }
}

.storefront-preview-canvas {
    background: #FAFAFA;
    border: 1px solid #F1F5F9;
    border-radius: 14px;
    padding: 32px 24px;
    text-align: center;
}
.preview-section-eyebrow {
    color: #FF6B00;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    margin-bottom: 6px;
}
.preview-section-heading {
    font-size: 24px;
    font-weight: 800;
    color: #0F172A;
    margin-bottom: 6px;
}
.preview-section-sub {
    font-size: 13.5px;
    color: #64748B;
    margin-bottom: 24px;
}
.preview-cards-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    text-align: left;
}
.preview-card {
    background: #FFFFFF;
    border: 1px solid #EDF2F7;
    border-radius: 16px;
    padding: 18px 16px 16px 18px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: relative;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    cursor: pointer;
}
.preview-card:hover {
    border-color: #FED7AA;
    box-shadow: 0 6px 20px rgba(234, 88, 12, 0.08);
}
.preview-card:hover .preview-card-img {
    transform: scale(1.08);
}
.preview-card.is-inactive {
    opacity: 0.55;
    filter: grayscale(0.5);
    border-style: dashed;
}
.preview-card-info {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    min-height: 95px;
    z-index: 2;
}
.preview-card-title {
    font-size: 16px;
    font-weight: 800;
    color: #0F172A;
    margin-bottom: 4px;
}
.preview-card-desc {
    font-size: 12px;
    color: #64748B;
    font-weight: 500;
}
.preview-card-btn {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: #FFF7ED;
    border: 1px solid #FFEDD5;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-top: 12px;
    color: #EA580C;
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}
.preview-card-btn svg {
    stroke: #EA580C;
    transition: stroke 0.25s ease, transform 0.25s ease;
}
.preview-card:hover .preview-card-btn,
.preview-card-btn:hover {
    background: #EA580C;
    border-color: #EA580C;
    color: #FFFFFF;
    transform: scale(1.08) translateX(2px);
    box-shadow: 0 4px 12px rgba(234, 88, 12, 0.35);
}
.preview-card:hover .preview-card-btn svg,
.preview-card-btn:hover svg {
    stroke: #FFFFFF !important;
}
.preview-card-img-wrap {
    width: 90px;
    height: 90px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.preview-card-img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
    filter: drop-shadow(0 3px 6px rgba(0, 0, 0, 0.05));
    transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1);
}
.preview-inactive-overlay {
    position: absolute;
    inset: 0;
    background: rgba(15, 23, 42, 0.06);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    font-weight: 700;
    color: #64748B;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    z-index: 10;
}

/* Slots Configuration Grid (4 slots) */
.slots-editor-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 24px;
    margin-bottom: 32px;
}
.slot-editor-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 18px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    transition: all 0.2s ease;
}
.slot-editor-card:hover {
    border-color: #FED7AA;
    box-shadow: 0 6px 20px rgba(234, 88, 12, 0.07);
}
.slot-card-header {
    background: #F8FAFC;
    border-bottom: 1px solid #E2E8F0;
    padding: 16px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.slot-badge-group {
    display: flex;
    align-items: center;
    gap: 10px;
}
.slot-number-badge {
    background: #FFF7ED;
    color: #EA580C;
    border: 1px solid #FFEDD5;
    font-size: 12px;
    font-weight: 800;
    padding: 4px 10px;
    border-radius: 8px;
    letter-spacing: -0.01em;
}
.slot-sync-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 8px;
    border-radius: 6px;
    background: #F1F5F9;
    color: #64748B;
    border: 1px solid #E2E8F0;
    transition: all 0.2s ease;
}
.slot-sync-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}
.slot-sync-badge.is-synced {
    background: #ECFDF5;
    color: #059669;
    border-color: #A7F3D0;
}
.slot-sync-badge.is-saving {
    background: #FFFBEB;
    color: #D97706;
    border-color: #FDE68A;
}
.slot-sync-badge.is-error {
    background: #FEF2F2;
    color: #DC2626;
    border-color: #FECACA;
}
.slot-pos-tag {
    font-size: 12px;
    font-weight: 600;
    color: #64748B;
}
.slot-toggle-wrap {
    display: flex;
    align-items: center;
    gap: 8px;
}
.switch-label {
    font-size: 12.5px;
    font-weight: 600;
    color: #334155;
    min-width: 50px;
}

/* Switch UI */
.switch-control {
    position: relative;
    display: inline-block;
    width: 42px;
    height: 24px;
    margin: 0;
}
.switch-control input {
    opacity: 0;
    width: 0;
    height: 0;
}
.switch-slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #CBD5E1;
    transition: .25s ease;
    border-radius: 34px;
}
.switch-slider:before {
    position: absolute;
    content: "";
    height: 18px;
    width: 18px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: .25s ease;
    border-radius: 50%;
    box-shadow: 0 1px 3px rgba(0,0,0,0.2);
}
.switch-control input:checked + .switch-slider {
    background-color: #10B981;
}
.switch-control input:checked + .switch-slider:before {
    transform: translateX(18px);
}

/* Slot Body & Form Inputs */
.slot-card-body {
    padding: 20px 22px;
    display: flex;
    flex-direction: column;
    gap: 16px;
    flex: 1;
}
.form-group-custom {
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.form-label-custom {
    font-size: 13px;
    font-weight: 700;
    color: #1E293B;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.form-label-custom .req {
    color: #EF4444;
}
.form-label-custom .label-hint {
    font-size: 11px;
    font-weight: 500;
    color: #64748B;
}
.form-input-custom {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    font-size: 13.5px;
    color: #0F172A;
    background: #FFFFFF;
    transition: all 0.2s ease;
    box-sizing: border-box;
}
.form-input-custom:focus {
    outline: none;
    border-color: #EA580C;
    box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.12);
}
.select-wrapper {
    position: relative;
    width: 100%;
}
.form-select-custom {
    width: 100%;
    padding: 10px 36px 10px 14px;
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    font-size: 13.5px;
    color: #0F172A;
    background: #FFFFFF;
    appearance: none;
    cursor: pointer;
    transition: all 0.2s ease;
    box-sizing: border-box;
}
.form-select-custom:focus {
    outline: none;
    border-color: #EA580C;
    box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.12);
}
.select-chevron {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    pointer-events: none;
    color: #64748B;
}
.auto-link-hint {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    color: #9A3412;
    margin-top: 2px;
    background: #FFF7ED;
    border: 1px solid #FFEDD5;
    padding: 5px 10px;
    border-radius: 8px;
}
.auto-link-hint code {
    color: #EA580C;
    font-weight: 700;
}

/* Image Upload Component */
.image-upload-box {
    display: flex;
    align-items: center;
    gap: 16px;
    background: #F8FAFC;
    border: 1px dashed #CBD5E1;
    border-radius: 12px;
    padding: 12px 16px;
    transition: all 0.2s ease;
}
.image-upload-box:hover {
    border-color: #94A3B8;
}
.image-thumb-preview {
    width: 64px;
    height: 64px;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    flex-shrink: 0;
}
.image-thumb-preview img {
    max-width: 90%;
    max-height: 90%;
    object-fit: contain;
}
.image-upload-controls {
    display: flex;
    flex-direction: column;
    gap: 6px;
    flex: 1;
    min-width: 0;
}
.btn-choose-file {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #FFFFFF;
    border: 1px solid #CBD5E1;
    color: #334155;
    font-size: 12.5px;
    font-weight: 600;
    padding: 6px 12px;
    border-radius: 8px;
    cursor: pointer;
    width: fit-content;
    transition: all 0.15s ease;
}
.btn-choose-file:hover {
    background: #F1F5F9;
    border-color: #94A3B8;
}
.file-hidden-input {
    display: none;
}
.file-selected-name {
    font-size: 11.5px;
    color: #64748B;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Slot Card Footer */
.slot-card-footer {
    background: #FAFAFA;
    border-top: 1px solid #F1F5F9;
    padding: 12px 20px;
    display: flex;
    align-items: center;
    justify-content: flex-end;
}
.btn-quick-save {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #FFF7ED;
    border: 1px solid #FFEDD5;
    color: #EA580C;
    font-size: 12.5px;
    font-weight: 700;
    padding: 7px 14px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}
.btn-quick-save svg {
    stroke: #EA580C;
    transition: stroke 0.2s ease, transform 0.2s ease;
}
.btn-quick-save:hover {
    background: #EA580C;
    border-color: #EA580C;
    color: #FFFFFF;
    box-shadow: 0 4px 12px rgba(234, 88, 12, 0.25);
    transform: translateY(-1px);
}
.btn-quick-save:hover svg {
    stroke: #FFFFFF;
    transform: scale(1.05);
}
.btn-quick-save:active {
    transform: translateY(0);
}
.btn-quick-save.is-saving {
    background: #FFFBEB;
    border-color: #FDE68A;
    color: #B45309;
    pointer-events: none;
}

/* Bottom Sticky Action Bar */
.bottom-action-bar {
    position: sticky;
    bottom: 20px;
    background: #0F172A;
    color: #FFFFFF;
    border-radius: 16px;
    padding: 14px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.25);
    z-index: 30;
    margin-top: 10px;
    flex-wrap: wrap;
    gap: 16px;
    border: 1px solid rgba(255, 255, 255, 0.08);
}
.bottom-info {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 13.5px;
    color: #E2E8F0;
}
.bottom-buttons {
    display: flex;
    align-items: center;
    gap: 12px;
}
.btn-cancel {
    color: #94A3B8;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    padding: 8px 16px;
    transition: color 0.15s ease;
}
.btn-cancel:hover {
    color: #FFFFFF;
}
.btn-save-all-large {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: linear-gradient(135deg, #EA580C 0%, #F97316 100%);
    border: none;
    color: #FFFFFF;
    font-size: 14px;
    font-weight: 700;
    padding: 10px 24px;
    border-radius: 10px;
    cursor: pointer;
    box-shadow: 0 4px 14px rgba(234, 88, 12, 0.35);
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}
.btn-save-all-large:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(234, 88, 12, 0.5);
    background: linear-gradient(135deg, #C2410C 0%, #EA580C 100%);
}
.btn-save-all-large:active {
    transform: translateY(0);
}

/* Responsive Styles */
@media (max-width: 1200px) {
    .rules-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
    }
    .preview-cards-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
    }
}

@media (max-width: 991px) {
    .top-cat-page-header {
        gap: 16px;
    }
    .header-left {
        max-width: 100%;
    }
    .header-actions {
        width: 100%;
        display: flex;
        flex-wrap: wrap;
    }
    .slots-editor-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
}

@media (max-width: 768px) {
    .top-cat-mgmt-container {
        padding: 16px 12px 60px 12px;
    }
    .top-cat-page-header {
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 14px !important;
        margin-bottom: 18px !important;
    }
    .header-left {
        width: 100% !important;
    }
    .header-title-row {
        gap: 8px !important;
    }
    .page-title {
        font-size: 21px !important;
    }
    .header-subtitle {
        font-size: 13px !important;
        line-height: 1.45 !important;
    }
    .header-actions {
        display: grid !important;
        grid-template-columns: 1fr 1fr !important;
        width: 100% !important;
        gap: 8px !important;
    }
    .btn-preview-storefront, .btn-save-all {
        width: 100% !important;
        height: 40px !important;
        justify-content: center !important;
        font-size: 13px !important;
        border-radius: 8px !important;
        padding: 0 12px !important;
    }

    /* Rules Banner */
    .rules-info-banner {
        padding: 14px 14px !important;
        gap: 12px !important;
        border-radius: 12px !important;
        margin-bottom: 20px !important;
    }
    .rules-grid {
        grid-template-columns: 1fr !important;
        gap: 10px !important;
    }
    .rule-item {
        font-size: 12px !important;
    }

    /* Live Preview Section */
    .live-preview-section {
        padding: 16px 14px 20px 14px !important;
        border-radius: 14px !important;
        margin-bottom: 24px !important;
    }
    .preview-header {
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 12px !important;
        margin-bottom: 16px !important;
        padding-bottom: 12px !important;
    }
    .preview-header-right {
        justify-content: space-between !important;
        width: 100% !important;
        padding-top: 10px !important;
        border-top: 1px dashed #E2E8F0 !important;
    }
    .preview-heading {
        font-size: 17px !important;
    }
    .preview-sub {
        font-size: 12.5px !important;
    }
    .storefront-preview-canvas {
        padding: 18px 12px !important;
        border-radius: 12px !important;
    }
    .preview-section-heading {
        font-size: 20px !important;
    }
    .preview-section-sub {
        font-size: 12.5px !important;
        margin-bottom: 16px !important;
    }
    .preview-cards-grid {
        grid-template-columns: 1fr !important;
        gap: 10px !important;
    }
    .preview-card {
        padding: 14px 14px !important;
        border-radius: 14px !important;
    }
    .preview-card-info {
        min-height: 80px !important;
    }
    .preview-card-title {
        font-size: 15px !important;
    }
    .preview-card-img-wrap {
        width: 75px !important;
        height: 75px !important;
    }

    /* Slots Configuration Grid */
    .slots-editor-grid {
        grid-template-columns: 1fr !important;
        gap: 16px !important;
        margin-bottom: 24px !important;
    }
    .slot-editor-card {
        border-radius: 14px !important;
    }
    .slot-card-header {
        padding: 12px 14px !important;
        flex-wrap: wrap !important;
        gap: 10px !important;
    }
    .slot-card-body {
        padding: 16px 14px !important;
        gap: 14px !important;
    }
    .form-input-custom,
    .form-select-custom {
        height: 42px !important;
        font-size: 16px !important; /* iOS zoom prevention */
    }
    .form-label-custom {
        font-size: 12.5px !important;
        flex-wrap: wrap !important;
        gap: 4px !important;
    }
    .btn-quick-save {
        width: 100% !important;
        justify-content: center !important;
        height: 40px !important;
        font-size: 13px !important;
    }

    /* Bottom Action Bar */
    .bottom-action-bar {
        position: sticky !important;
        bottom: 12px !important;
        padding: 12px 16px !important;
        border-radius: 12px !important;
        flex-direction: column !important;
        align-items: stretch !important;
        text-align: center !important;
        gap: 10px !important;
        margin-top: 10px !important;
    }
    .bottom-info {
        font-size: 12px !important;
        justify-content: center !important;
        text-align: center !important;
    }
    .bottom-buttons {
        display: grid !important;
        grid-template-columns: auto 1fr !important;
        gap: 8px !important;
        width: 100% !important;
    }
    .btn-cancel {
        height: 42px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 0 16px !important;
    }
    .btn-save-all-large {
        width: 100% !important;
        justify-content: center !important;
        height: 42px !important;
        font-size: 13.5px !important;
    }
}

/* Compact Mobile (<= 480px) */
@media (max-width: 480px) {
    .header-actions {
        grid-template-columns: 1fr !important;
    }
    .header-title-row {
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: 6px !important;
    }
    .slot-card-header {
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: 8px !important;
    }
    .slot-toggle-wrap {
        width: 100% !important;
        justify-content: space-between !important;
        padding-top: 8px !important;
        border-top: 1px dashed #E2E8F0 !important;
    }
    .image-upload-box {
        flex-direction: column !important;
        align-items: center !important;
        text-align: center !important;
        gap: 10px !important;
    }
    .image-upload-controls {
        align-items: center !important;
        width: 100% !important;
    }
    .btn-choose-file {
        width: 100% !important;
        justify-content: center !important;
    }
    .bottom-buttons {
        grid-template-columns: 1fr !important;
    }
    .btn-cancel {
        width: 100% !important;
        text-align: center !important;
    }
}

/* Ultra Small Devices (<= 340px) */
@media (max-width: 340px) {
    .preview-card {
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: 10px !important;
    }
    .preview-card-img-wrap {
        align-self: center !important;
    }
    .slot-badge-group {
        flex-wrap: wrap !important;
        gap: 6px !important;
    }
}
</style>

<!-- Live Sync & AJAX Script -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Category Selector Change -> syncs Preview Title, Auto URL hint & preview slug
    window.onCategoryChanged = function (slot) {
        var select = document.getElementById('catSelect_' + slot);
        if (!select) return;

        var selectedOpt = select.options[select.selectedIndex];
        if (!selectedOpt) return;

        var catName = selectedOpt.getAttribute('data-name') || '';
        var catSlug = selectedOpt.getAttribute('data-slug') || '';

        // Update auto-link hint
        var slugEl = document.getElementById('autoLinkSlug_' + slot);
        if (slugEl) {
            slugEl.textContent = catSlug ? ('/products?category=' + catSlug) : 'Select category';
        }

        // If custom title is empty, update the preview title with category name
        var titleInput = document.getElementById('titleInput_' + slot);
        var previewTitle = document.getElementById('previewTitle_' + slot);
        if (previewTitle) {
            if (titleInput && titleInput.value.trim() !== '') {
                previewTitle.textContent = titleInput.value.trim();
            } else {
                previewTitle.textContent = catName || ('Category #' + slot);
            }
        }
    };

    // 2. Custom Title Input -> syncs Preview Title
    window.onTitleChanged = function (slot) {
        var titleInput = document.getElementById('titleInput_' + slot);
        var previewTitle = document.getElementById('previewTitle_' + slot);
        if (!previewTitle || !titleInput) return;

        if (titleInput.value.trim() !== '') {
            previewTitle.textContent = titleInput.value.trim();
        } else {
            // Fallback to category select name
            var select = document.getElementById('catSelect_' + slot);
            var opt = select ? select.options[select.selectedIndex] : null;
            var catName = opt ? opt.getAttribute('data-name') : '';
            previewTitle.textContent = catName || ('Category #' + slot);
        }
    };

    // 3. Subtitle Input -> syncs Preview Subtitle
    window.onSubtitleChanged = function (slot) {
        var subInput = document.getElementById('subInput_' + slot);
        var previewSub = document.getElementById('previewSub_' + slot);
        if (subInput && previewSub) {
            previewSub.textContent = subInput.value.trim() || ('Subtitle for card ' + slot);
        }
    };

    // 4. Image File Selected -> Live Client Preview
    window.onImageSelected = function (slot, input) {
        if (!input.files || !input.files[0]) return;
        var file = input.files[0];

        // Update file name display
        var nameEl = document.getElementById('fileName_' + slot);
        if (nameEl) nameEl.textContent = file.name;

        // Read and set image thumbnails
        var reader = new FileReader();
        reader.onload = function (e) {
            var thumb = document.getElementById('cardThumb_' + slot);
            var previewImg = document.getElementById('previewImg_' + slot);
            if (thumb) thumb.src = e.target.result;
            if (previewImg) previewImg.src = e.target.result;
        };
        reader.readAsDataURL(file);
    };

    // 5. Active Switch Toggle -> Live AJAX update & Preview Overlay Sync
    window.onSlotToggleChanged = function (slot, isChecked, cardId) {
        var label = document.getElementById('switchLabel_' + slot);
        if (label) label.textContent = isChecked ? 'Active' : 'Inactive';

        var previewCard = document.getElementById('previewCard_' + slot);
        var previewOverlay = document.getElementById('previewOverlay_' + slot);

        if (isChecked) {
            if (previewCard) previewCard.classList.remove('is-inactive');
            if (previewOverlay) previewOverlay.style.display = 'none';
        } else {
            if (previewCard) previewCard.classList.add('is-inactive');
            if (previewOverlay) previewOverlay.style.display = 'flex';
        }

        updateLiveCountBadge();

        // If card already exists in database, trigger AJAX toggle
        if (cardId) {
            var formData = new FormData();
            formData.append('id', cardId);
            formData.append('csrf_token', '<?= $csrfToken ?>');

            fetch('<?= url('/admin/top-categories/toggle-status') ?>', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                if (data.success) {
                    showToast('Card #' + slot + ' ' + (data.is_active ? 'activated' : 'deactivated') + ' successfully.', 'success');
                } else {
                    showToast(data.error || 'Failed to update status.', 'error');
                }
            })
            .catch(function () {
                // Silently keep local switch state
            });
        }
    };

    // 6. Update Active Count Badge
    function updateLiveCountBadge() {
        var checkboxes = document.querySelectorAll('input[name$="[is_active]"]');
        var count = 0;
        checkboxes.forEach(function (cb) {
            if (cb.checked) count++;
        });
        var textEl = document.getElementById('activeCountText');
        if (textEl) {
            textEl.textContent = count + ' Active on Homepage';
        }
    }

    // 7. Quick Save Single Slot via AJAX
    window.quickSaveSlot = function (slot) {
        var btn = document.getElementById('btnQuickSave_' + slot);
        var originalBtnHtml = btn ? btn.innerHTML : '';

        var select = document.getElementById('catSelect_' + slot);
        var catId = select ? select.value : '';
        if (!catId) {
            alert('Please select a Category from the list for Card #' + slot + '.');
            if (select) select.focus();
            return;
        }

        var title = document.getElementById('titleInput_' + slot).value;
        var subtitle = document.getElementById('subInput_' + slot).value;
        var customUrl = document.getElementById('customUrlInput_' + slot).value;
        var existingImg = document.getElementById('existingImage_' + slot).value;
        var fileInput = document.getElementById('fileInput_' + slot);
        var hasFile = fileInput && fileInput.files && fileInput.files[0];

        if (!existingImg && !hasFile) {
            alert('Please upload an image for Card #' + slot + '.');
            return;
        }

        var isChecked = document.querySelector('input[name="slots[' + slot + '][is_active]"]').checked ? 1 : 0;
        var cardIdInput = document.querySelector('input[name="slots[' + slot + '][id]"]');
        var cardId = cardIdInput ? cardIdInput.value : '';

        var formData = new FormData();
        formData.append('csrf_token', '<?= $csrfToken ?>');
        formData.append('slot_number', slot);
        if (cardId) formData.append('id', cardId);
        formData.append('category_id', catId);
        formData.append('title', title);
        formData.append('subtitle', subtitle);
        formData.append('custom_url', customUrl);
        formData.append('existing_image', existingImg);
        formData.append('is_active', isChecked);
        if (hasFile) {
            formData.append('image_file_' + slot, fileInput.files[0]);
        }

        var syncBadge = document.getElementById('slotSyncBadge_' + slot);
        var syncText = document.getElementById('slotSyncText_' + slot);

        if (btn) {
            btn.disabled = true;
            btn.classList.add('is-saving');
            btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" style="width: 14px; height: 14px; border-width: 2px;"></span> <span>Saving Card...</span>';
        }
        if (syncBadge) {
            syncBadge.className = 'slot-sync-badge is-saving';
            if (syncText) syncText.textContent = 'Saving...';
        }

        fetch('<?= url('/admin/top-categories/save-slot') ?>', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(function (res) { return res.json(); })
        .then(function (data) {
            if (btn) {
                btn.disabled = false;
                btn.classList.remove('is-saving');
                btn.innerHTML = originalBtnHtml;
            }

            if (data.success) {
                if (cardIdInput && data.card_id) {
                    cardIdInput.value = data.card_id;
                }
                if (data.image) {
                    document.getElementById('existingImage_' + slot).value = data.image;
                }
                if (syncBadge) {
                    syncBadge.className = 'slot-sync-badge is-synced';
                    if (syncText) syncText.textContent = 'Saved in DB';
                }
                showToast(data.message || ('Card #' + slot + ' saved!'), 'success');
                setTimeout(function() {
                    initialTopCategoriesSnapshot = serializeTopCategoriesState();
                    updateTopCategoriesDirtyBadge();
                }, 50);
            } else {
                if (syncBadge) {
                    syncBadge.className = 'slot-sync-badge is-error';
                    if (syncText) syncText.textContent = 'Save Failed';
                }
                showToast(data.error || 'Validation error saving slot.', 'error');
            }
        })
        .catch(function (err) {
            if (btn) {
                btn.disabled = false;
                btn.classList.remove('is-saving');
                btn.innerHTML = originalBtnHtml;
            }
            if (syncBadge) {
                syncBadge.className = 'slot-sync-badge is-error';
                if (syncText) syncText.textContent = 'Error';
            }
            showToast('Network error while saving card.', 'error');
        });
    };

    // Toast Notification Utility
    function showToast(message, type) {
        var toast = document.createElement('div');
        toast.style.position = 'fixed';
        toast.style.bottom = '28px';
        toast.style.right = '28px';
        toast.style.zIndex = '9999';
        toast.style.padding = '12px 20px';
        toast.style.borderRadius = '12px';
        toast.style.boxShadow = '0 10px 25px rgba(0,0,0,0.18)';
        toast.style.fontSize = '13.5px';
        toast.style.fontWeight = '600';
        toast.style.display = 'flex';
        toast.style.alignItems = 'center';
        toast.style.gap = '8px';
        toast.style.transition = 'all 0.3s cubic-bezier(0.16, 1, 0.3, 1)';
        toast.style.transform = 'translateY(20px)';
        toast.style.opacity = '0';

        if (type === 'success') {
            toast.style.background = '#0F172A';
            toast.style.color = '#FFFFFF';
            toast.style.border = '1px solid #334155';
            toast.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg> ' + message;
        } else {
            toast.style.background = '#FEF2F2';
            toast.style.color = '#991B1B';
            toast.style.border = '1px solid #FECACA';
            toast.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#EF4444" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg> ' + message;
        }

        document.body.appendChild(toast);
        setTimeout(function () {
            toast.style.transform = 'translateY(0)';
            toast.style.opacity = '1';
        }, 10);

        setTimeout(function () {
            toast.style.transform = 'translateY(20px)';
            toast.style.opacity = '0';
            setTimeout(function () {
                if (toast.parentNode) toast.parentNode.removeChild(toast);
            }, 300);
        }, 3500);
    }

    // -------------------------------------------------------------
    // Unsaved Changes Tracking & Leave Protection
    // -------------------------------------------------------------
    var topCategoriesBaseUrl = '<?= url('/admin/top-categories') ?>';
    var initialTopCategoriesSnapshot = '';
    var isTopCategoriesSubmitting = false;

    function serializeTopCategoriesState() {
        var form = document.getElementById('topCategoriesBatchForm');
        if (!form) return '';
        var elements = form.querySelectorAll('input, select, textarea');
        var state = [];
        elements.forEach(function(el) {
            if (!el.name) return;
            if (el.type === 'submit' || el.type === 'button') return;
            if (el.type === 'checkbox') {
                state.push(el.name + '=' + (el.checked ? '1' : '0'));
            } else if (el.type === 'radio') {
                if (el.checked) state.push(el.name + '=' + el.value);
            } else if (el.type === 'file') {
                state.push(el.name + '=[files:' + (el.files ? el.files.length : 0) + ']');
            } else {
                state.push(el.name + '=' + (el.value || ''));
            }
        });
        return state.join('&');
    }

    function isTopCategoriesDirty() {
        if (isTopCategoriesSubmitting) return false;
        var current = serializeTopCategoriesState();
        return initialTopCategoriesSnapshot !== '' && current !== initialTopCategoriesSnapshot;
    }

    function updateTopCategoriesDirtyBadge() {
        var badge = document.getElementById('top-dirty-status-badge');
        if (!badge) return;
        badge.style.display = isTopCategoriesDirty() ? 'inline-flex' : 'none';
    }

    function handleTopCategoriesLeave(destination) {
        if (!isTopCategoriesDirty()) {
            isTopCategoriesSubmitting = true;
            window.location.href = destination;
            return;
        }

        var title = 'Unsaved Changes';
        var message = 'You have unsaved changes in your Top Categories showcase cards. If you leave or reset, your unsaved edits will be discarded. Do you want to discard changes?';

        if (window.AdminConfirm) {
            window.AdminConfirm({
                title: title,
                message: message,
                confirmText: 'Discard Changes',
                cancelText: 'Keep Editing',
                type: 'warning'
            }).then(function(confirmed) {
                if (confirmed) {
                    isTopCategoriesSubmitting = true;
                    window.location.href = destination;
                }
            });
        } else {
            if (confirm(message)) {
                isTopCategoriesSubmitting = true;
                window.location.href = destination;
            }
        }
    }
    window.handleTopCategoriesLeave = handleTopCategoriesLeave;

    setTimeout(function() {
        initialTopCategoriesSnapshot = serializeTopCategoriesState();
        updateTopCategoriesDirtyBadge();
    }, 100);

    document.addEventListener('input', function(e) {
        if (e.target && e.target.closest('#topCategoriesBatchForm')) {
            updateTopCategoriesDirtyBadge();
        }
    });
    document.addEventListener('change', function(e) {
        if (e.target && e.target.closest('#topCategoriesBatchForm')) {
            updateTopCategoriesDirtyBadge();
        }
    });

    var bForm = document.getElementById('topCategoriesBatchForm');
    if (bForm) {
        bForm.addEventListener('submit', function() {
            isTopCategoriesSubmitting = true;
        });
    }

    document.addEventListener('click', function(e) {
        if (isTopCategoriesSubmitting) return;

        var link = e.target.closest('a');
        if (!link) return;

        var href = link.getAttribute('href');
        if (!href || href === '#' || href.startsWith('javascript:')) return;
        if (link.target === '_blank') return;
        if (link.classList.contains('btn-cancel')) {
            return;
        }

        if (isTopCategoriesDirty()) {
            e.preventDefault();
            e.stopPropagation();
            handleTopCategoriesLeave(link.href);
        }
    }, true);

    try {
        history.pushState({ page: 'top_categories' }, '', location.href);
        window.addEventListener('popstate', function() {
            if (isTopCategoriesDirty() && !isTopCategoriesSubmitting) {
                history.pushState({ page: 'top_categories' }, '', location.href);
                handleTopCategoriesLeave(topCategoriesBaseUrl);
            }
        });
    } catch(err) {}

    window.addEventListener('beforeunload', function(e) {
        if (isTopCategoriesDirty() && !isTopCategoriesSubmitting) {
            e.preventDefault();
            e.returnValue = '';
            return '';
        }
    });
});
</script>
