<?php
/**
 * Admin Banner Management View
 * Ultra-Premium, Minimal & Professional Architecture
 * 
 * Rules:
 * - Homepage Hero Slider: Maximum 3 banners allowed
 * - Full-width single layout on storefront
 * - All slides link directly to /products
 * 
 * @var array $heroSlides
 * @var int $slideCount
 * @var array $stats
 * @var string $pageTitle
 */
use App\Core\View;
use App\Core\Session;

$heroSlides = $heroSlides ?? [];
$secondBanner = $secondBanner ?? null;
$thirdBanner = $thirdBanner ?? null;
$slideCount = count($heroSlides);
?>

<div class="banner-mgmt-container">

    <!-- 1. Top Header -->
    <div class="banner-page-header">
        <div class="header-left">
            <div class="header-title-row">
                <h1 class="page-title">Hero BG Images</h1>
                <span class="badge-showcase">Full Width Hero Background</span>
            </div>
            <p class="header-subtitle">
                Configure full-width storefront hero background images. Upload high-resolution background artwork (e.g. 1920 &times; 700 px or larger) that spans across the entire PC screen width.
            </p>
        </div>

        <div class="header-actions">
            <a href="/" target="_blank" class="btn-storefront">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                <span>View Storefront</span>
            </a>
            
            <?php if ($slideCount < 3): ?>
                <button type="button" onclick="openUploadModal(1, 0)" class="btn-create-banner">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    <span>Upload Hero BG Image</span>
                </button>
            <?php else: ?>
                <button type="button" disabled class="btn-create-banner btn-disabled" data-tooltip="Maximum 3 hero background images reached. Delete or replace an existing image to upload a new one.">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Upload Hero BG (Max 3/3 Reached)</span>
                </button>
            <?php endif; ?>
        </div>
    </div>

    <!-- Flash Alerts -->
    <?php if ($flashSuccess = Session::getFlash('success')): ?>
        <div class="flash-alert flash-success">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            <span><?= View::e($flashSuccess) ?></span>
        </div>
    <?php endif; ?>

    <?php if ($flashError = Session::getFlash('error')): ?>
        <div class="flash-alert flash-error">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <span><?= View::e($flashError) ?></span>
        </div>
    <?php endif; ?>

    <!-- 2. Main Layout (Homepage Hero Banner Slider - Max 3 Banners) -->
    <div class="banner-layout-single">
        
        <div class="banner-card hero-card full-width-hero">
            
            <!-- Card Header -->
            <div class="card-header">
                <div class="card-header-main">
                    <span class="slot-pill">HERO BG</span>
                    <div>
                        <h2 class="card-title">Storefront Hero Background Images</h2>
                        <div class="card-specs">
                            <span>Max 3 background images</span>
                            <span class="spec-dot">&bull;</span>
                            <span>Specs: <strong>1920 &times; 700 px+</strong> (Full Width Cover)</span>
                            <span class="spec-dot">&bull;</span>
                            <span class="destination-tag">
                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                                <span>Spans <strong>100% Screen Width</strong></span>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="card-header-actions">
                    <span class="slide-count-badge <?= $slideCount >= 3 ? 'count-full' : '' ?>">
                        <?= $slideCount ?> of 3 Active
                    </span>

                    <?php if ($slideCount < 3): ?>
                        <button type="button" onclick="openUploadModal(1, 0)" class="btn-add-slide-mini">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            <span>Add BG Image</span>
                        </button>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Slides List -->
            <div class="slides-container">
                <?php if (empty($heroSlides)): ?>
                    <div class="slides-empty-state">
                        <div class="empty-icon-wrap">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                        </div>
                        <h4 class="empty-title">No hero background images active</h4>
                        <p class="empty-desc">Upload up to 3 full-width background images that span across your PC screen width.</p>
                        <button type="button" onclick="openUploadModal(1, 0)" class="btn-create-banner" style="margin-top: 12px;">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            <span>Upload First Hero BG Image</span>
                        </button>
                    </div>
                <?php else: ?>
                    <div class="slides-list">
                        <?php foreach ($heroSlides as $idx => $slide): 
                            $sId = (int) $slide['id'];
                            $sImg = !empty($slide['desktop_image']) ? $slide['desktop_image'] : 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=1600&q=80';
                            $sTitle = !empty($slide['title']) ? $slide['title'] : ('Hero Slide #' . ($idx + 1));
                            $sLink = !empty($slide['cta_link']) ? $slide['cta_link'] : '/products';
                            $isActive = ($slide['status'] ?? 'active') === 'active';
                        ?>
                            <div class="slide-row-item">
                                <!-- Order & Thumbnail -->
                                <div class="slide-left-group">
                                    <span class="slide-index-pill">
                                        <?= sprintf('%02d', $idx + 1) ?>
                                    </span>

                                    <div class="slide-thumbnail-box">
                                        <img src="<?= View::e(asset($sImg)) ?>" alt="Banner <?= $idx + 1 ?>" loading="lazy">
                                    </div>

                                    <div class="slide-meta">
                                        <div class="slide-label">
                                            <span><?= View::e($sTitle) ?></span>
                                            <?php if ($isActive): ?>
                                                <span class="status-live-dot" data-tooltip="Live on Homepage"></span>
                                            <?php else: ?>
                                                <span class="status-inactive-badge">Inactive</span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="slide-destination">
                                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                                            <span>Destination: <code><?= View::e($sLink) ?></code></span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div class="slide-actions-group">
                                    <!-- Replace / Edit Background Image -->
                                    <button type="button" 
                                            onclick='openUploadModal(1, <?= $sId ?>, <?= json_encode($slide) ?>, <?= $idx + 1 ?>)'
                                            class="btn-act btn-act-replace"
                                            data-tooltip="Replace / Edit Background Image"
                                            aria-label="Replace Image">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                            <polyline points="17 8 12 3 7 8"/>
                                            <line x1="12" y1="3" x2="12" y2="15"/>
                                        </svg>
                                    </button>

                                    <!-- Delete Background Image -->
                                    <form method="POST" action="/admin/banners/<?= $sId ?>/delete" onsubmit="return confirm('Are you sure you want to delete this hero background image?');" class="delete-slide-form">
                                        <?= csrf_field() ?>
                                        <button type="submit" 
                                                class="btn-act btn-act-del"
                                                data-tooltip="Delete Background Image"
                                                aria-label="Delete Image">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="3 6 5 6 21 6"/>
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                                <line x1="10" y1="11" x2="10" y2="17"/>
                                                <line x1="14" y1="11" x2="14" y2="17"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($slideCount < 3): ?>
                        <div onclick="openUploadModal(1, 0)" class="add-slide-dropzone">
                            <div class="dropzone-icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            </div>
                            <span class="dropzone-text">
                                Add Banner Slide <?= sprintf('%02d', $slideCount + 1) ?> of 03 &mdash; Click to upload banner image
                            </span>
                        </div>
                    <?php endif; ?>

                <?php endif; ?>
            </div>

        </div>

    </div>

</div>

<!-- ========================================================= -->
<!-- 3. ULTRA MINIMAL & PREMIUM UPLOAD MODAL                   -->
<!-- ========================================================= -->
<div id="uploadBannerModalOverlay" class="modal-backdrop">
    <div class="modal-dialog" onclick="event.stopPropagation();">
        
        <!-- Header -->
        <div class="modal-header">
            <div class="modal-header-title-group">
                <span id="uploadModalBadge" class="modal-slot-pill">SLOT 01</span>
                <div>
                    <h3 id="uploadModalTitleText" class="modal-title">Upload Hero BG Image</h3>
                    <p id="uploadDimText" class="modal-specs-subtitle">Recommended: 1920 &times; 700 px (Full Width Cover)</p>
                </div>
            </div>
            <button type="button" onclick="closeUploadModal()" class="modal-close-btn" data-tooltip="Close dialog">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <!-- Form -->
        <form method="POST" action="/admin/banners/save-slot" enctype="multipart/form-data" class="modal-form-body">
            <?= csrf_field() ?>
            <input type="hidden" name="slot" id="uploadInputSlot" value="1">
            <input type="hidden" name="banner_id" id="uploadInputBannerId" value="0">
            <input type="hidden" name="status" id="uploadStatus" value="active">

            <!-- Title / Label Input -->
            <div class="form-group">
                <label for="uploadInputTitle" class="form-label text-muted-label">
                    <span>Background Image Title / Label (Optional)</span>
                </label>
                <input type="text" 
                       id="uploadInputTitle" 
                       name="title" 
                       placeholder="e.g. Hero Slide #1, Flagship Workstations" 
                       class="text-input-control">
            </div>

            <!-- Destination Notice Box -->
            <div id="uploadDestinationAlert" class="destination-callout">
                <div class="callout-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                </div>
                <div class="callout-text">
                    <span id="uploadDestinationText">Hero background image automatically covers 100% of the PC screen width behind the hero content.</span>
                </div>
            </div>

            <!-- Upload File Input -->
            <div class="form-group">
                <label class="form-label">
                    <span>Upload Full-Width Background Image</span>
                    <span class="required-star">*</span>
                </label>
                <div class="file-upload-wrapper">
                    <input type="file" 
                           name="desktop_image_file" 
                           id="desktopImageFileInput"
                           accept="image/*" 
                           onchange="handleImageSelection(this)" 
                           class="file-input-control">
                </div>
                <span class="form-hint">Supports high-res PNG, JPG, or WebP artwork.</span>
            </div>

            <!-- Optional Image URL Input -->
            <div class="form-group">
                <label for="uploadImageUrl" class="form-label text-muted-label">
                    <span>Or Existing Image URL (Optional)</span>
                </label>
                <input type="text" 
                       id="uploadImageUrl" 
                       name="desktop_image" 
                       placeholder="https://... or /assets/images/..." 
                       oninput="previewUrlImage(this.value)"
                       class="text-input-control">
            </div>

            <!-- Live Image Preview Box -->
            <div class="form-group">
                <label class="form-label text-muted-label">Live Preview</label>
                <div class="preview-box-wrapper">
                    <img id="uploadImgPreview" src="" alt="Banner Preview" class="modal-preview-img">
                    <div id="uploadImgPlaceholder" class="preview-placeholder">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                        <span>No image selected yet</span>
                    </div>
                </div>
            </div>

            <!-- Modal Footer Actions -->
            <div class="modal-footer-actions">
                <button type="button" onclick="closeUploadModal()" class="btn-modal-cancel">
                    Cancel
                </button>
                <button type="submit" id="uploadSubmitBtn" class="btn-modal-submit">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Save Banner</span>
                </button>
            </div>

        </form>

    </div>
</div>

<style>
/* ==========================================================================
   Banner Management - Ultra-Minimalist & High-End Design System
   ========================================================================== */
.banner-mgmt-container {
    max-width: 1320px;
    margin: 0 auto;
    padding-bottom: 70px;
}

/* 1. Page Header */
.banner-page-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 24px;
    gap: 20px;
    flex-wrap: wrap;
}
.header-left {
    max-width: 760px;
}
.header-title-row {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 6px;
    flex-wrap: wrap;
}
.page-title {
    font-size: 23px;
    font-weight: 800;
    color: #0F172A;
    letter-spacing: -0.03em;
    margin: 0;
    line-height: 1.2;
}
.badge-showcase {
    background: #F1F5F9;
    color: #475569;
    border: 1px solid #E2E8F0;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 9999px;
    letter-spacing: 0.02em;
}
.header-subtitle {
    font-size: 13px;
    color: #64748B;
    margin: 0;
    line-height: 1.5;
}
.header-actions {
    display: flex;
    gap: 10px;
    align-items: center;
}
.btn-storefront {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    color: #334155;
    padding: 8px 15px;
    border-radius: 8px;
    font-size: 12.5px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    transition: all 0.15s ease;
}
.btn-storefront:hover {
    background: #F8FAFC;
    border-color: #CBD5E1;
    color: #0F172A;
}
.btn-create-banner {
    background: #EA580C;
    color: #FFFFFF;
    border: 1px solid #C2410C;
    padding: 8px 16px;
    border-radius: 8px;
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    box-shadow: 0 1px 3px rgba(234, 88, 12, 0.25);
    transition: all 0.15s ease;
}
.btn-create-banner:hover:not(.btn-disabled) {
    background: #C2410C;
}
.btn-create-banner.btn-disabled {
    background: #F1F5F9;
    border-color: #E2E8F0;
    color: #94A3B8;
    cursor: not-allowed;
    box-shadow: none;
}

/* Flash Alerts */
.flash-alert {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 16px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 22px;
}
.flash-success {
    background: #F0FDF4;
    border: 1px solid #BBF7D0;
    color: #15803D;
}
.flash-error {
    background: #FEF2F2;
    border: 1px solid #FECACA;
    color: #B91C1C;
}

/* 2. Main Grid Layout */
.banner-layout-single {
    width: 100%;
}
.full-width-hero {
    width: 100%;
}
.banner-layout-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 24px;
    align-items: start;
}

/* Card Shell */
.banner-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 16px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04), 0 6px 16px -4px rgba(15, 23, 42, 0.02);
}
.card-header {
    background: #FFFFFF;
    border-bottom: 1px solid #F1F5F9;
    padding: 16px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}
.card-header-main {
    display: flex;
    align-items: center;
    gap: 12px;
}
.slot-pill {
    background: #F1F5F9;
    color: #475569;
    border: 1px solid #E2E8F0;
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    font-size: 10.5px;
    font-weight: 800;
    letter-spacing: 0.06em;
    padding: 3px 8px;
    border-radius: 6px;
}
.card-title {
    font-size: 14.5px;
    font-weight: 700;
    color: #0F172A;
    margin: 0 0 3px 0;
    letter-spacing: -0.01em;
}
.card-specs {
    font-size: 11.5px;
    color: #64748B;
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
}
.spec-dot {
    color: #CBD5E1;
}
.destination-tag {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    color: #EA580C;
}
.card-header-actions {
    display: flex;
    align-items: center;
    gap: 8px;
}
.slide-count-badge {
    font-size: 11.5px;
    font-weight: 600;
    color: #475569;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    padding: 3px 10px;
    border-radius: 9999px;
}
.slide-count-badge.count-full {
    color: #D97706;
    background: #FFFBEB;
    border-color: #FDE68A;
}
.btn-add-slide-mini {
    background: #EA580C;
    color: #FFFFFF;
    border: none;
    padding: 5px 12px;
    border-radius: 6px;
    font-size: 11.5px;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    transition: background 0.15s ease;
}
.btn-add-slide-mini:hover {
    background: #C2410C;
}

/* Slides List */
.slides-container {
    padding: 16px 20px;
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.slides-empty-state {
    text-align: center;
    padding: 36px 16px;
    background: #F8FAFC;
    border: 1.5px dashed #CBD5E1;
    border-radius: 12px;
}
.empty-icon-wrap {
    width: 44px;
    height: 44px;
    margin: 0 auto 10px;
    border-radius: 10px;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #94A3B8;
}
.empty-title {
    font-size: 14px;
    font-weight: 700;
    color: #1E293B;
    margin: 0 0 4px 0;
}
.empty-desc {
    font-size: 12px;
    color: #64748B;
    margin: 0;
}
.slides-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
}
.slide-row-item {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    padding: 10px 14px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
.slide-row-item:hover {
    border-color: #CBD5E1;
    box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
}
.slide-left-group {
    display: flex;
    align-items: center;
    gap: 14px;
    min-width: 0;
    flex: 1;
}
.slide-index-pill {
    background: #F8FAFC;
    color: #475569;
    border: 1px solid #E2E8F0;
    font-size: 11px;
    font-weight: 700;
    font-family: ui-monospace, monospace;
    padding: 4px 8px;
    border-radius: 6px;
    white-space: nowrap;
}
.slide-thumbnail-box {
    width: 110px;
    height: 56px;
    border-radius: 6px;
    overflow: hidden;
    background: #0B0E14;
    flex-shrink: 0;
    border: 1px solid #E2E8F0;
    box-shadow: inset 0 0 0 1px rgba(0, 0, 0, 0.05);
}
.slide-thumbnail-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.slide-meta {
    min-width: 0;
    flex: 1;
}
.slide-label {
    font-size: 13px;
    font-weight: 700;
    color: #0F172A;
    display: flex;
    align-items: center;
    gap: 7px;
    margin-bottom: 2px;
}
.status-live-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #10B981;
    display: inline-block;
}
.slide-destination {
    font-size: 11.5px;
    color: #64748B;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
.slide-destination code {
    background: #FFF7ED;
    color: #EA580C;
    padding: 1px 5px;
    border-radius: 4px;
    font-size: 10.5px;
    font-family: ui-monospace, monospace;
}
.slide-actions-group {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    flex-shrink: 0;
}
.btn-act {
    width: 32px;
    height: 32px;
    padding: 0;
    border-radius: 7px;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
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

/* Replace Action Button (Products Page Edit Icon Style) */
.btn-act-replace {
    color: #EA580C;
    border-color: #FFEDD5;
    background: #FFF7ED;
}
.btn-act-replace:hover {
    background: #EA580C;
    border-color: #EA580C;
    color: #FFFFFF;
}
.btn-act-replace:hover svg {
    stroke: #FFFFFF;
}

/* Delete Action Button (Products Page Delete Icon Style) */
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
.btn-act-del:hover svg {
    stroke: #FFFFFF;
}
.delete-slide-form {
    margin: 0;
    display: inline-block;
}

/* Add Slide Dropzone */
.add-slide-dropzone {
    border: 1.5px dashed #CBD5E1;
    background: #FAFAFA;
    border-radius: 10px;
    padding: 12px 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    cursor: pointer;
    transition: all 0.15s ease;
}
.add-slide-dropzone:hover {
    background: #FFF7ED;
    border-color: #FED7AA;
}
.dropzone-icon {
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: #E2E8F0;
    color: #475569;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.15s ease;
}
.add-slide-dropzone:hover .dropzone-icon {
    background: #EA580C;
    color: #FFFFFF;
}
.dropzone-text {
    font-size: 12px;
    font-weight: 600;
    color: #475569;
}
.add-slide-dropzone:hover .dropzone-text {
    color: #EA580C;
}


/* ==========================================================================
   3. Ultra-Clean Upload Modal
   ========================================================================== */
.modal-backdrop {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.55);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    z-index: 9999;
    align-items: center;
    justify-content: center;
    padding: 20px;
}
.modal-dialog {
    background: #FFFFFF;
    border-radius: 16px;
    width: 100%;
    max-width: 500px;
    box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25);
    overflow: hidden;
    border: 1px solid #E2E8F0;
    animation: modalSlideDown 0.18s cubic-bezier(0.16, 1, 0.3, 1);
}
@keyframes modalSlideDown {
    from { opacity: 0; transform: translateY(-12px) scale(0.98); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}
.modal-header {
    background: #FFFFFF;
    border-bottom: 1px solid #F1F5F9;
    padding: 16px 20px;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
}
.modal-header-title-group {
    display: flex;
    align-items: center;
    gap: 10px;
}
.modal-slot-pill {
    background: #FFF7ED;
    color: #EA580C;
    border: 1px solid #FFEDD5;
    font-family: ui-monospace, monospace;
    font-size: 10px;
    font-weight: 800;
    padding: 3px 7px;
    border-radius: 5px;
    letter-spacing: 0.05em;
}
.modal-title {
    margin: 0;
    font-size: 15px;
    font-weight: 700;
    color: #0F172A;
    letter-spacing: -0.01em;
}
.modal-specs-subtitle {
    margin: 2px 0 0 0;
    font-size: 11.5px;
    color: #64748B;
}
.modal-close-btn {
    background: transparent;
    border: 1px solid transparent;
    color: #94A3B8;
    width: 28px;
    height: 28px;
    border-radius: 6px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.15s ease;
}
.modal-close-btn:hover {
    color: #0F172A;
    background: #F1F5F9;
}
.modal-form-body {
    padding: 20px;
}
.destination-callout {
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    color: #334155;
    padding: 10px 14px;
    border-radius: 8px;
    font-size: 12px;
    line-height: 1.4;
    margin-bottom: 18px;
    display: flex;
    align-items: flex-start;
    gap: 10px;
}
.callout-icon {
    color: #EA580C;
    flex-shrink: 0;
    margin-top: 1px;
}
.callout-text {
    flex: 1;
}
.destination-callout.callout-support {
    background: #F0FDF4;
    border-color: #BBF7D0;
    color: #166534;
}
.destination-callout.callout-support .callout-icon {
    color: #16A34A;
}

.form-group {
    margin-bottom: 16px;
}
.form-label {
    display: flex;
    align-items: center;
    gap: 4px;
    font-size: 12.5px;
    font-weight: 600;
    color: #0F172A;
    margin-bottom: 6px;
}
.form-label.text-muted-label {
    color: #475569;
}
.required-star {
    color: #DC2626;
}
.file-upload-wrapper {
    position: relative;
}
.file-input-control {
    width: 100%;
    padding: 8px 10px;
    background: #F8FAFC;
    border: 1px solid #CBD5E1;
    border-radius: 8px;
    font-size: 12px;
    color: #334155;
    cursor: pointer;
    transition: border-color 0.15s;
}
.file-input-control:hover {
    border-color: #94A3B8;
}
.form-hint {
    display: block;
    font-size: 11px;
    color: #64748B;
    margin-top: 4px;
}
.text-input-control {
    width: 100%;
    padding: 8px 12px;
    background: #FFFFFF;
    border: 1px solid #CBD5E1;
    border-radius: 7px;
    font-size: 12.5px;
    color: #0F172A;
    outline: none;
    transition: all 0.15s;
}
.text-input-control:focus {
    border-color: #EA580C;
    box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.15);
}
.preview-box-wrapper {
    width: 100%;
    height: 140px;
    border-radius: 8px;
    overflow: hidden;
    background: #0B0E14;
    border: 1px solid #E2E8F0;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
}
.modal-preview-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: none;
}
.preview-placeholder {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
    font-size: 11.5px;
    color: #64748B;
}

.modal-footer-actions {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    border-top: 1px solid #F1F5F9;
    padding-top: 16px;
    margin-top: 18px;
}
.btn-modal-cancel {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    color: #475569;
    padding: 8px 15px;
    border-radius: 7px;
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.15s ease;
}
.btn-modal-cancel:hover {
    background: #F8FAFC;
    color: #0F172A;
}
.btn-modal-submit {
    background: #EA580C;
    color: #FFFFFF;
    border: 1px solid #C2410C;
    padding: 8px 18px;
    border-radius: 7px;
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    box-shadow: 0 1px 3px rgba(234, 88, 12, 0.25);
    transition: all 0.15s ease;
}
.btn-modal-submit:hover {
    background: #C2410C;
}
</style>

<script>
const heroBannerConfig = {
    badge: 'HERO BG',
    title: 'Upload Hero BG Image',
    specs: 'Recommended: 1920 &times; 700 px (Full Width Cover)',
    destText: 'This full-width background image spans 100% of the PC screen width behind the hero content.'
};

function openUploadModal(slot, bannerId = 0, existingData = null, slideNum = null) {
    const s = 1;
    const bId = parseInt(bannerId, 10) || 0;
    const data = existingData || {};

    document.getElementById('uploadInputSlot').value = 1;
    document.getElementById('uploadInputBannerId').value = bId;
    document.getElementById('uploadInputTitle').value = (data && data.title) ? data.title : `Hero BG Image #${slideNum || 1}`;

    const badgeEl = document.getElementById('uploadModalBadge');
    badgeEl.textContent = slideNum ? `BG 0${slideNum}` : 'HERO BG';

    let titleText = bId > 0 ? `Replace / Edit Hero BG Image ${slideNum ? '#' + slideNum : ''}` : 'Upload Hero BG Image';
    document.getElementById('uploadModalTitleText').textContent = titleText;
    document.getElementById('uploadDimText').innerHTML = heroBannerConfig.specs;

    // Destination Notice
    const destBox = document.getElementById('uploadDestinationAlert');
    destBox.classList.remove('callout-support');
    document.getElementById('uploadDestinationText').innerHTML = heroBannerConfig.destText;

    // Reset file input
    const fileInput = document.getElementById('desktopImageFileInput');
    if (fileInput) {
        fileInput.value = '';
    }

    // Image URL & Preview
    const imgUrl = (data && data.desktop_image) ? data.desktop_image : '';
    document.getElementById('uploadImageUrl').value = imgUrl;
    previewUrlImage(imgUrl);

    const overlay = document.getElementById('uploadBannerModalOverlay');
    overlay.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeUploadModal() {
    const overlay = document.getElementById('uploadBannerModalOverlay');
    overlay.style.display = 'none';
    document.body.style.overflow = '';
}

document.getElementById('uploadBannerModalOverlay').addEventListener('click', function(e) {
    if (e.target === this) {
        closeUploadModal();
    }
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeUploadModal();
    }
});

function previewUrlImage(url) {
    const img = document.getElementById('uploadImgPreview');
    const placeholder = document.getElementById('uploadImgPlaceholder');
    if (url && url.trim().length > 0) {
        let src = url.trim();
        const base = '<?= base_path_url() ?>';
        if (base && src.startsWith('/') && !src.startsWith(base) && !src.startsWith('//')) {
            src = base + src;
        }
        img.src = src;
        img.style.display = 'block';
        placeholder.style.display = 'none';
    } else {
        img.style.display = 'none';
        placeholder.style.display = 'flex';
    }
}

function handleImageSelection(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = document.getElementById('uploadImgPreview');
            const placeholder = document.getElementById('uploadImgPlaceholder');
            if (img) {
                img.src = e.target.result;
                img.style.display = 'block';
            }
            if (placeholder) {
                placeholder.style.display = 'none';
            }
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
