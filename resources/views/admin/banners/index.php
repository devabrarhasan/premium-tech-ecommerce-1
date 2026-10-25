<?php
/**
 * Admin Banner Management View
 * Ultra-Premium, Minimal & Professional Architecture
 * 
 * Rules:
 * - Homepage Hero Slider: Maximum 3 banners allowed
 * - PC Desktop View: Full-width cover background (Max 3)
 * - Mobile View: Dedicated mobile hero background (Max 3), auto-fits any size/aspect ratio
 * - All slides link directly to /products
 * 
 * @var array $heroSlides
 * @var int $slideCount
 * @var int $mobileSlideCount
 * @var array $stats
 * @var string $pageTitle
 */
use App\Core\View;
use App\Core\Session;

$heroSlides = $heroSlides ?? [];
$slideCount = count($heroSlides);
$mobileSlideCount = $mobileSlideCount ?? count(array_filter($heroSlides, fn($s) => !empty($s['mobile_image'])));
?>

<div class="banner-mgmt-container">

    <!-- 1. Top Header -->
    <div class="banner-page-header">
        <div class="header-left">
            <div class="header-title-row">
                <h1 class="page-title">Hero BG Images</h1>
                <span class="badge-showcase">Desktop &amp; Mobile Hero Backgrounds</span>
            </div>
            <p class="header-subtitle">
                Configure storefront hero background images for PC screens and mobile view. Maximum 3 images allowed for Desktop and 3 for Mobile. Any uploaded mobile image automatically adjusts, scales, and covers the mobile hero section.
            </p>
        </div>

        <div class="header-actions">
            <a href="<?= url('/') ?>" target="_blank" class="btn-storefront">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                <span>View Storefront</span>
            </a>
            
            <?php if ($slideCount < 3): ?>
                <button type="button" onclick="openUploadModal(1, 0, null, <?= $slideCount + 1 ?>, 'desktop')" class="btn-create-banner">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    <span>Upload Desktop BG</span>
                </button>
                <button type="button" onclick="openUploadModal(1, 0, null, <?= $slideCount + 1 ?>, 'mobile')" class="btn-create-mobile-banner">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
                    <span>Upload Mobile BG</span>
                </button>
            <?php else: ?>
                <button type="button" disabled class="btn-create-banner btn-disabled" data-tooltip="Maximum 3 hero background images reached. Delete or replace an existing image to upload a new one.">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Hero BG (Max 3/3 Reached)</span>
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

    <!-- View Switcher (Desktop View / Mobile View / Both) -->
    <div class="hero-device-switcher-bar">
        <div class="device-segmented-control" role="tablist">
            <button type="button" class="device-tab-btn active" id="btnTabDesktop" onclick="switchHeroView('desktop')" role="tab" aria-selected="true">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                <span>🖥️ Desktop View</span>
                <span class="tab-badge <?= $slideCount >= 3 ? 'tab-badge-full' : '' ?>"><?= $slideCount ?>/3</span>
            </button>
            <button type="button" class="device-tab-btn" id="btnTabMobile" onclick="switchHeroView('mobile')" role="tab" aria-selected="false">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
                <span>📱 Mobile View (Auto-Fit)</span>
                <span class="tab-badge <?= $mobileSlideCount >= 3 ? 'tab-badge-full' : '' ?>"><?= $mobileSlideCount ?>/3</span>
            </button>
            <button type="button" class="device-tab-btn" id="btnTabBoth" onclick="switchHeroView('both')" role="tab" aria-selected="false">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                <span>Show Both Views</span>
            </button>
        </div>
        <div class="switcher-hint">
            <span>✨ Responsive Hero System: Desktop &amp; Mobile versions can be managed independently</span>
        </div>
    </div>

    <!-- 2. Main Layout Cards -->
    <div class="banner-layout-single">
        
        <!-- ========================================================= -->
        <!-- CARD 1: STOREFRONT PC DESKTOP HERO BACKGROUNDS (MAX 3)    -->
        <!-- ========================================================= -->
        <div class="banner-card hero-card full-width-hero" id="desktopHeroSection">
            
            <!-- Card Header -->
            <div class="card-header">
                <div class="card-header-main">
                    <span class="slot-pill">🖥️ DESKTOP BG</span>
                    <div>
                        <h2 class="card-title">Storefront Desktop Hero Background Images</h2>
                        <div class="card-specs">
                            <span>Max 3 background images</span>
                            <span class="spec-dot">&bull;</span>
                            <span>Specs: <strong>1920 &times; 700 px+</strong> (Full Width Cover)</span>
                            <span class="spec-dot">&bull;</span>
                            <span class="destination-tag">
                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                                <span>Spans <strong>100% PC Screen Width</strong></span>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="card-header-actions">
                    <span class="slide-count-badge <?= $slideCount >= 3 ? 'count-full' : '' ?>">
                        <?= $slideCount ?> of 3 Active
                    </span>

                    <?php if ($slideCount < 3): ?>
                        <button type="button" onclick="openUploadModal(1, 0, null, <?= $slideCount + 1 ?>, 'desktop')" class="btn-add-slide-mini">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            <span>Add Desktop BG</span>
                        </button>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Slides List (Desktop) -->
            <div class="slides-container">
                <?php if (empty($heroSlides)): ?>
                    <div class="slides-empty-state">
                        <div class="empty-icon-wrap">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                        </div>
                        <h4 class="empty-title">No desktop hero background images active</h4>
                        <p class="empty-desc">Upload up to 3 full-width background images that span across your PC screen width.</p>
                        <button type="button" onclick="openUploadModal(1, 0, null, 1, 'desktop')" class="btn-create-banner" style="margin-top: 12px;">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            <span>Upload First Desktop BG Image</span>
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
                                                <span class="status-live-dot" data-tooltip="Live on Homepage Desktop"></span>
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
                                            onclick='openUploadModal(1, <?= $sId ?>, <?= json_encode($slide) ?>, <?= $idx + 1 ?>, "desktop")'
                                            class="btn-act btn-act-replace"
                                            data-tooltip="Replace / Edit Desktop Background Image"
                                            aria-label="Replace Image">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                            <polyline points="17 8 12 3 7 8"/>
                                            <line x1="12" y1="3" x2="12" y2="15"/>
                                        </svg>
                                        <span class="btn-act-text">Replace</span>
                                    </button>

                                    <!-- Delete Background Image -->
                                    <form method="POST" action="<?= url('/admin/banners/' . $sId . '/delete') ?>" data-confirm="Are you sure you want to permanently delete this hero background image? This action cannot be undone." data-confirm-title="Delete Background Image" class="delete-slide-form">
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
                        <div onclick="openUploadModal(1, 0, null, <?= $slideCount + 1 ?>, 'desktop')" class="add-slide-dropzone">
                            <div class="dropzone-icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            </div>
                            <span class="dropzone-text">
                                Add Desktop Banner Slide <?= sprintf('%02d', $slideCount + 1) ?> of 03 &mdash; Click to upload desktop image (1920&times;700 px)
                            </span>
                        </div>
                    <?php endif; ?>

                <?php endif; ?>
            </div>

        </div>

        <!-- ========================================================= -->
        <!-- CARD 2: STOREFRONT MOBILE HERO BACKGROUNDS (MAX 3)        -->
        <!-- ========================================================= -->
        <div class="banner-card hero-card full-width-hero mobile-hero-card" id="mobileHeroSection">
            
            <!-- Card Header -->
            <div class="card-header">
                <div class="card-header-main">
                    <span class="slot-pill slot-pill-mobile">📱 MOBILE HERO BG</span>
                    <div>
                        <h2 class="card-title">Mobile View Hero Background Images</h2>
                        <div class="card-specs">
                            <span>Max 3 mobile background images</span>
                            <span class="spec-dot">&bull;</span>
                            <span class="destination-tag destination-mobile">
                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
                                <span><strong>Auto-Fits Any Size / Aspect Ratio</strong> on Mobile Screens</span>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="card-header-actions">
                    <span class="slide-count-badge slide-count-mobile <?= $mobileSlideCount >= 3 ? 'count-full' : '' ?>">
                        <?= $mobileSlideCount ?> of 3 Configured
                    </span>

                    <?php if ($slideCount < 3): ?>
                        <button type="button" onclick="openUploadModal(1, 0, null, <?= $slideCount + 1 ?>, 'mobile')" class="btn-add-slide-mini btn-add-mobile">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            <span>Add Mobile BG</span>
                        </button>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Mobile Feature Callout Banner -->
            <div class="mobile-feature-callout">
                <div class="callout-icon-phone">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
                </div>
                <div class="callout-content">
                    <div class="callout-heading">Adaptive Mobile Hero Background System (Maximum 3)</div>
                    <div class="callout-sub">
                        Upload custom background artwork for mobile devices &amp; tablets (width &le; 768px). <strong>Whatever dimensions or aspect ratio you upload</strong> (portrait 9:16, square 1:1, tall, or landscape), it automatically scales, fits, and covers 100% of the mobile hero section's width and height seamlessly without distortion.
                    </div>
                </div>
            </div>

            <!-- Slides List (Mobile) -->
            <div class="slides-container">
                <?php if (empty($heroSlides)): ?>
                    <div class="slides-empty-state">
                        <div class="empty-icon-wrap empty-icon-mobile">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
                        </div>
                        <h4 class="empty-title">No mobile hero background images active</h4>
                        <p class="empty-desc">Upload up to 3 mobile background images. Any uploaded size will automatically adapt to the mobile hero section's dimensions.</p>
                        <button type="button" onclick="openUploadModal(1, 0, null, 1, 'mobile')" class="btn-create-mobile-banner" style="margin-top: 12px;">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            <span>Upload First Mobile BG Image</span>
                        </button>
                    </div>
                <?php else: ?>
                    <div class="slides-list">
                        <?php foreach ($heroSlides as $idx => $slide): 
                            $sId = (int) $slide['id'];
                            $hasCustomMob = !empty($slide['mobile_image']);
                            $sMobImg = $hasCustomMob ? $slide['mobile_image'] : $slide['desktop_image'];
                            $sTitle = !empty($slide['title']) ? $slide['title'] : ('Hero Slide #' . ($idx + 1));
                            $isActive = ($slide['status'] ?? 'active') === 'active';
                        ?>
                            <div class="slide-row-item slide-row-mobile">
                                <!-- Order & Thumbnail -->
                                <div class="slide-left-group">
                                    <span class="slide-index-pill slide-index-mobile">
                                        <?= sprintf('%02d', $idx + 1) ?>
                                    </span>

                                    <!-- Phone Frame Thumbnail -->
                                    <div class="mobile-phone-thumb-box <?= !$hasCustomMob ? 'is-fallback' : '' ?>">
                                        <img src="<?= View::e(asset($sMobImg)) ?>" alt="Mobile Banner <?= $idx + 1 ?>" loading="lazy">
                                        <?php if (!$hasCustomMob): ?>
                                            <span class="thumb-fallback-tag">Fallback</span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="slide-meta">
                                        <div class="slide-label">
                                            <span><?= View::e($sTitle) ?></span>
                                            <?php if ($hasCustomMob): ?>
                                                <span class="badge-auto-fit">
                                                    <span class="dot-green"></span>
                                                    <span>Live on Mobile View &bull; Auto-Fits Screen</span>
                                                </span>
                                            <?php else: ?>
                                                <span class="badge-fallback">
                                                    <span class="dot-orange"></span>
                                                    <span>Using Desktop Fallback (No Mobile Image)</span>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="slide-specs-hint">
                                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                                            <span>Auto-adjusts to 100% height &amp; width on mobile screen &bull; Slot <?= $idx + 1 ?> of 3</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div class="slide-actions-group">
                                    <!-- Upload / Replace Mobile BG Image -->
                                    <button type="button" 
                                            onclick='openUploadModal(1, <?= $sId ?>, <?= json_encode($slide) ?>, <?= $idx + 1 ?>, "mobile")'
                                            class="btn-act btn-act-mobile-edit"
                                            data-tooltip="<?= $hasCustomMob ? 'Replace Mobile Background Image' : 'Upload Dedicated Mobile BG Image' ?>"
                                            aria-label="Upload Mobile BG">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                            <polyline points="17 8 12 3 7 8"/>
                                            <line x1="12" y1="3" x2="12" y2="15"/>
                                        </svg>
                                        <span class="btn-act-text"><?= $hasCustomMob ? 'Change Mobile BG' : 'Set Mobile BG' ?></span>
                                    </button>

                                    <!-- Remove Mobile Image (revert to desktop fallback) -->
                                    <?php if ($hasCustomMob): ?>
                                        <form method="POST" action="<?= url('/admin/banners/' . $sId . '/delete-mobile') ?>" data-confirm="Remove custom mobile background image? Storefront will fall back to using the desktop background image on mobile." data-confirm-title="Remove Mobile Background" class="delete-slide-form">
                                            <?= csrf_field() ?>
                                            <button type="submit" 
                                                    class="btn-act btn-act-del"
                                                    data-tooltip="Remove Mobile Image (Use Desktop Fallback)"
                                                    aria-label="Remove Mobile Image">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <circle cx="12" cy="12" r="10"/>
                                                    <line x1="15" y1="9" x2="9" y2="15"/>
                                                    <line x1="9" y1="9" x2="15" y2="15"/>
                                                </svg>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($slideCount < 3): ?>
                        <div onclick="openUploadModal(1, 0, null, <?= $slideCount + 1 ?>, 'mobile')" class="add-slide-dropzone add-slide-mobile-dropzone">
                            <div class="dropzone-icon dropzone-icon-mobile">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
                            </div>
                            <span class="dropzone-text">
                                Add Mobile Banner Slide <?= sprintf('%02d', $slideCount + 1) ?> of 03 &mdash; Click to upload mobile background image (Auto-Fits Mobile Screen)
                            </span>
                        </div>
                    <?php endif; ?>

                <?php endif; ?>
            </div>

        </div>

    </div>

</div>

<!-- ========================================================= -->
<!-- 3. ULTRA MINIMAL & PREMIUM UPLOAD MODAL (DESKTOP & MOBILE) -->
<!-- ========================================================= -->
<div id="uploadBannerModalOverlay" class="modal-backdrop">
    <div class="modal-dialog" onclick="event.stopPropagation();">
        
        <!-- Header -->
        <div class="modal-header">
            <div class="modal-header-title-group" style="align-items: center; display: flex; gap: 10px;">
                <span id="uploadModalBadge" class="modal-slot-pill">SLOT 01</span>
                <div>
                    <h3 id="uploadModalTitleText" class="modal-title">Upload Hero BG Image</h3>
                    <p id="uploadDimText" class="modal-specs-subtitle">Recommended: 1920 &times; 700 px (Full Width Cover)</p>
                </div>
                <span id="uploadModalDirtyBadge" style="display: none; align-items: center; gap: 4px; padding: 2px 8px; background: #FFF7ED; border: 1px solid #FDBA74; border-radius: 9999px; font-size: 11px; font-weight: 700; color: #EA580C; letter-spacing: 0.02em;">
                    Unsaved
                </span>
            </div>
            <button type="button" onclick="requestCloseUploadModal()" class="modal-close-btn" data-tooltip="Close dialog">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <!-- Target Device Segmented Toggle Inside Modal -->
        <div class="modal-device-segmented">
            <button type="button" class="modal-segment-btn active" id="modalSegDesktop" onclick="setModalDeviceMode('desktop')">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                <span>🖥️ Desktop BG (1920&times;700+)</span>
            </button>
            <button type="button" class="modal-segment-btn" id="modalSegMobile" onclick="setModalDeviceMode('mobile')">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
                <span>📱 Mobile BG (Auto-Fit Any Size)</span>
            </button>
        </div>

        <!-- Form -->
        <form method="POST" id="uploadBannerForm" action="<?= url('/admin/banners/save-slot') ?>" enctype="multipart/form-data" class="modal-form-body">
            <?= csrf_field() ?>
            <input type="hidden" name="slot" id="uploadInputSlot" value="1">
            <input type="hidden" name="banner_id" id="uploadInputBannerId" value="0">
            <input type="hidden" name="status" id="uploadStatus" value="active">
            <input type="hidden" name="target_device" id="uploadInputDevice" value="desktop">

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

            <!-- ============================================= -->
            <!-- 1. DESKTOP UPLOAD SECTION                     -->
            <!-- ============================================= -->
            <div id="desktopUploadFields">
                <div class="form-group">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                        <label class="form-label" style="margin-bottom: 0;">
                            <span>Desktop Background Artwork</span>
                            <span class="required-star">*</span>
                        </label>
                        <span style="font-size: 11.5px; color: #EA580C; font-weight: 600;">
                            1920 &times; 700 px+ (Full Width Cover)
                        </span>
                    </div>

                    <!-- Unified Dropzone & Preview Box for Desktop -->
                    <div id="heroDropzone" class="hero-upload-card" onclick="triggerHeroFileInput()">
                        <input type="file" 
                               name="desktop_image_file" 
                               id="desktopImageFileInput"
                               accept="image/png,image/jpeg,image/webp,image/avif" 
                               onchange="handleDesktopImageSelection(this)" 
                               style="display: none;">

                        <!-- Placeholder -->
                        <div id="uploadImgPlaceholder" class="upload-empty-placeholder">
                            <div class="upload-icon-circle">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <polyline points="17 8 12 3 7 8"></polyline>
                                    <line x1="12" y1="3" x2="12" y2="15"></line>
                                </svg>
                            </div>
                            <div class="upload-primary-text">
                                <span class="upload-browse-highlight">Click to browse</span> or drag & drop desktop artwork
                            </div>
                            <div class="upload-sub-text">
                                Supports high-res PNG, JPG, WEBP &bull; Max 10MB
                            </div>
                        </div>

                        <!-- Live Desktop Preview -->
                        <div id="uploadPreviewWrapper" class="upload-live-preview-box" style="display: none;">
                            <img id="uploadImgPreview" src="" alt="Desktop Hero Background Preview" class="upload-preview-img">
                            <div class="preview-overlay-bar">
                                <span class="preview-status-pill">
                                    <span class="preview-live-dot"></span>
                                    <span>Desktop Preview</span>
                                </span>
                                <button type="button" class="btn-change-image" onclick="event.stopPropagation(); triggerHeroFileInput();">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                                    <span>Change Artwork</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Desktop URL Accordion -->
                <div class="form-group" style="margin-top: 10px; margin-bottom: 18px;">
                    <button type="button" id="toggleUrlBtn" class="btn-toggle-url" onclick="toggleUrlField()">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                        <span>Or enter external Desktop image URL</span>
                        <svg id="urlToggleChevron" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="transition: transform 0.2s;"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div id="urlInputContainer" style="display: none; margin-top: 8px;">
                        <input type="text" 
                               id="uploadImageUrl" 
                               name="desktop_image" 
                               placeholder="https://... or /assets/images/..." 
                               oninput="previewDesktopUrlImage(this.value)"
                               class="text-input-control">
                    </div>
                </div>
            </div>

            <!-- ============================================= -->
            <!-- 2. MOBILE UPLOAD SECTION                      -->
            <!-- ============================================= -->
            <div id="mobileUploadFields" style="display: none;">
                <div class="form-group">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                        <label class="form-label" style="margin-bottom: 0;">
                            <span>Mobile Background Artwork</span>
                            <span class="required-star">*</span>
                        </label>
                        <span style="font-size: 11.5px; color: #7C3AED; font-weight: 600;">
                            Auto-Fits Any Size / Aspect Ratio
                        </span>
                    </div>

                    <!-- Dropzone & Smartphone Viewport Preview for Mobile -->
                    <div id="mobileDropzone" class="hero-upload-card mobile-upload-card" onclick="triggerMobileFileInput()">
                        <input type="file" 
                               name="mobile_image_file" 
                               id="mobileImageFileInput"
                               accept="image/png,image/jpeg,image/webp,image/avif" 
                               onchange="handleMobileImageSelection(this)" 
                               style="display: none;">

                        <!-- Placeholder -->
                        <div id="uploadMobileImgPlaceholder" class="upload-empty-placeholder">
                            <div class="upload-icon-circle upload-icon-purple">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="5" y="2" width="14" height="20" rx="2" ry="2"/>
                                    <line x1="12" y1="18" x2="12.01" y2="18"/>
                                </svg>
                            </div>
                            <div class="upload-primary-text">
                                <span class="upload-browse-highlight" style="color: #7C3AED;">Click to browse</span> or drag & drop mobile artwork
                            </div>
                            <div class="upload-sub-text">
                                Square, Portrait (9:16), Tall or Landscape &bull; Max 10MB
                            </div>
                            <div class="upload-badge-autofit">
                                <span>⚡ Automatically adapts to 100% of mobile hero section</span>
                            </div>
                        </div>

                        <!-- Live Mobile Preview inside Smartphone Bezel -->
                        <div id="uploadMobilePreviewWrapper" class="upload-live-preview-box mobile-preview-wrapper" style="display: none;">
                            <div class="phone-mockup-frame">
                                <img id="uploadMobileImgPreview" src="" alt="Mobile Hero Background Preview" class="upload-mobile-preview-img">
                                <div class="phone-screen-overlay">
                                    <span class="phone-pill">Auto-Fits Screen</span>
                                </div>
                            </div>
                            <div class="preview-overlay-bar" style="margin-top: 10px;">
                                <span class="preview-status-pill preview-status-purple">
                                    <span class="preview-live-dot" style="background: #7C3AED;"></span>
                                    <span>Mobile View Preview</span>
                                </span>
                                <button type="button" class="btn-change-image" onclick="event.stopPropagation(); triggerMobileFileInput();">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                                    <span>Change Artwork</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mobile URL Accordion -->
                <div class="form-group" style="margin-top: 10px; margin-bottom: 18px;">
                    <button type="button" id="toggleMobileUrlBtn" class="btn-toggle-url" onclick="toggleMobileUrlField()">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                        <span>Or enter external Mobile image URL</span>
                        <svg id="urlMobileToggleChevron" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="transition: transform 0.2s;"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div id="urlMobileInputContainer" style="display: none; margin-top: 8px;">
                        <input type="text" 
                               id="uploadMobileImageUrl" 
                               name="mobile_image" 
                               placeholder="https://... or /assets/images/..." 
                               oninput="previewMobileUrlImage(this.value)"
                               class="text-input-control">
                    </div>
                </div>
            </div>

            <!-- Modal Footer Actions -->
            <div class="modal-footer-actions">
                <button type="button" onclick="requestCloseUploadModal()" class="btn-modal-cancel">
                    Cancel
                </button>
                <button type="submit" id="uploadSubmitBtn" class="btn-modal-submit">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    <span id="uploadSubmitBtnText">Save Background Image</span>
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
    margin-bottom: 20px;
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
    flex-wrap: wrap;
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
    box-shadow: 0 2px 6px rgba(234, 88, 12, 0.35);
}
.btn-create-mobile-banner {
    background: #7C3AED;
    color: #FFFFFF;
    border: 1px solid #6D28D9;
    padding: 8px 16px;
    border-radius: 8px;
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    box-shadow: 0 1px 3px rgba(124, 58, 237, 0.25);
    transition: all 0.15s ease;
}
.btn-create-mobile-banner:hover {
    background: #6D28D9;
    box-shadow: 0 2px 6px rgba(124, 58, 237, 0.35);
}
.btn-disabled {
    opacity: 0.6;
    cursor: not-allowed;
    background: #94A3B8 !important;
    border-color: #64748B !important;
    box-shadow: none !important;
}

/* Device Switcher Segmented Control */
.hero-device-switcher-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 22px;
    flex-wrap: wrap;
    gap: 12px;
}
.device-segmented-control {
    display: inline-flex;
    background: #F1F5F9;
    padding: 4px;
    border-radius: 10px;
    border: 1px solid #E2E8F0;
    gap: 4px;
}
.device-tab-btn {
    border: none;
    background: transparent;
    color: #475569;
    font-size: 13px;
    font-weight: 600;
    padding: 7px 16px;
    border-radius: 7px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.15s ease;
}
.device-tab-btn:hover {
    color: #0F172A;
}
.device-tab-btn.active {
    background: #FFFFFF;
    color: #0F172A;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08);
}
.tab-badge {
    background: #E2E8F0;
    color: #475569;
    font-size: 11px;
    font-weight: 700;
    padding: 1px 6px;
    border-radius: 9999px;
}
.device-tab-btn.active .tab-badge {
    background: #FFF7ED;
    color: #EA580C;
}
.device-tab-btn#btnTabMobile.active .tab-badge {
    background: #F3E8FF;
    color: #7C3AED;
}
.tab-badge-full {
    background: #DCFCE7 !important;
    color: #15803D !important;
}
.switcher-hint {
    font-size: 12px;
    color: #64748B;
    font-weight: 500;
}

/* Flash alerts */
.flash-alert {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 11px 16px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 20px;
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

/* Layout */
.banner-layout-single {
    display: flex;
    flex-direction: column;
    gap: 24px;
}
.banner-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
}
.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 18px 24px;
    border-bottom: 1px solid #F1F5F9;
    background: #FFFFFF;
    flex-wrap: wrap;
    gap: 14px;
}
.card-header-main {
    display: flex;
    align-items: center;
    gap: 14px;
}
.slot-pill {
    background: #FFF7ED;
    color: #EA580C;
    border: 1.5px solid #FFEDD5;
    font-size: 11px;
    font-weight: 800;
    padding: 4px 10px;
    border-radius: 7px;
    letter-spacing: 0.04em;
}
.slot-pill-mobile {
    background: #F3E8FF;
    color: #7C3AED;
    border-color: #DDD6FE;
}
.card-title {
    font-size: 16px;
    font-weight: 700;
    color: #0F172A;
    margin: 0 0 3px 0;
    letter-spacing: -0.015em;
}
.card-specs {
    font-size: 12.5px;
    color: #64748B;
    display: flex;
    align-items: center;
    gap: 7px;
    flex-wrap: wrap;
}
.spec-dot {
    color: #CBD5E1;
}
.destination-tag {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    color: #475569;
}
.destination-mobile {
    color: #7C3AED;
}
.card-header-actions {
    display: flex;
    align-items: center;
    gap: 10px;
}
.slide-count-badge {
    background: #F8FAFC;
    color: #475569;
    border: 1px solid #E2E8F0;
    font-size: 12px;
    font-weight: 700;
    padding: 4px 12px;
    border-radius: 9999px;
}
.slide-count-badge.count-full {
    background: #ECFDF5;
    color: #059669;
    border-color: #A7F3D0;
}
.slide-count-mobile.count-full {
    background: #F3E8FF;
    color: #7C3AED;
    border-color: #DDD6FE;
}
.btn-add-slide-mini {
    background: #FFFFFF;
    border: 1px solid #CBD5E1;
    color: #0F172A;
    font-size: 12px;
    font-weight: 600;
    padding: 5px 12px;
    border-radius: 7px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: all 0.15s ease;
}
.btn-add-slide-mini:hover {
    background: #FFF7ED;
    border-color: #EA580C;
    color: #EA580C;
}
.btn-add-mobile:hover {
    background: #F3E8FF;
    border-color: #7C3AED;
    color: #7C3AED;
}

/* Mobile feature callout banner */
.mobile-feature-callout {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    padding: 14px 22px;
    background: #FAF5FF;
    border-bottom: 1px solid #F3E8FF;
}
.callout-icon-phone {
    width: 36px;
    height: 36px;
    border-radius: 9px;
    background: #EDE9FE;
    color: #7C3AED;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.callout-heading {
    font-size: 13.5px;
    font-weight: 700;
    color: #5B21B6;
    margin-bottom: 2px;
}
.callout-sub {
    font-size: 12px;
    color: #6B21A8;
    line-height: 1.45;
}

/* Slides List */
.slides-container {
    padding: 16px 24px 24px;
}
.slides-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-bottom: 14px;
}
.slide-row-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px 18px;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 11px;
    transition: all 0.15s ease;
    gap: 16px;
    flex-wrap: wrap;
}
.slide-row-item:hover {
    background: #FFFFFF;
    border-color: #CBD5E1;
    box-shadow: 0 2px 6px rgba(15, 23, 42, 0.05);
}
.slide-left-group {
    display: flex;
    align-items: center;
    gap: 16px;
    flex: 1;
    min-width: 280px;
}
.slide-index-pill {
    background: #FFFFFF;
    border: 1px solid #CBD5E1;
    color: #475569;
    font-size: 12px;
    font-weight: 800;
    font-family: monospace;
    width: 32px;
    height: 32px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.slide-index-mobile {
    border-color: #DDD6FE;
    color: #7C3AED;
}
.slide-thumbnail-box {
    width: 140px;
    height: 60px;
    border-radius: 8px;
    overflow: hidden;
    background: #0F172A;
    border: 1px solid #CBD5E1;
    flex-shrink: 0;
}
.slide-thumbnail-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

/* Smartphone-style thumbnail box for mobile section */
.mobile-phone-thumb-box {
    width: 64px;
    height: 84px;
    border-radius: 10px;
    overflow: hidden;
    background: #0F172A;
    border: 2px solid #CBD5E1;
    flex-shrink: 0;
    position: relative;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
}
.mobile-phone-thumb-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.mobile-phone-thumb-box.is-fallback {
    border-style: dashed;
    border-color: #FDBA74;
}
.thumb-fallback-tag {
    position: absolute;
    bottom: 3px;
    left: 50%;
    transform: translateX(-50%);
    background: rgba(15, 23, 42, 0.75);
    color: #FDBA74;
    font-size: 9px;
    font-weight: 700;
    padding: 1px 5px;
    border-radius: 4px;
    white-space: nowrap;
}

.slide-meta {
    display: flex;
    flex-direction: column;
    gap: 4px;
    flex: 1;
}
.slide-label {
    font-size: 14px;
    font-weight: 700;
    color: #0F172A;
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
.status-live-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #10B981;
    display: inline-block;
    box-shadow: 0 0 6px rgba(16, 185, 129, 0.6);
}
.status-inactive-badge {
    background: #F1F5F9;
    color: #64748B;
    font-size: 10.5px;
    font-weight: 700;
    padding: 1px 6px;
    border-radius: 4px;
}
.badge-auto-fit {
    background: #ECFDF5;
    border: 1px solid #A7F3D0;
    color: #065F46;
    font-size: 11px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 9999px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
.badge-fallback {
    background: #FFFBEB;
    border: 1px solid #FDE68A;
    color: #92400E;
    font-size: 11px;
    font-weight: 600;
    padding: 2px 8px;
    border-radius: 9999px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
.dot-green {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #10B981;
}
.dot-orange {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #F59E0B;
}
.slide-destination, .slide-specs-hint {
    font-size: 12px;
    color: #64748B;
    display: flex;
    align-items: center;
    gap: 5px;
}
.slide-destination code {
    background: #E2E8F0;
    padding: 1px 6px;
    border-radius: 4px;
    font-size: 11.5px;
    color: #334155;
}

/* Actions */
.slide-actions-group {
    display: flex;
    align-items: center;
    gap: 8px;
}
.btn-act {
    background: #FFFFFF;
    border: 1px solid #CBD5E1;
    color: #334155;
    padding: 6px 11px;
    border-radius: 7px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: all 0.15s ease;
}
.btn-act:hover {
    background: #F8FAFC;
    border-color: #94A3B8;
    color: #0F172A;
}
.btn-act-replace:hover {
    background: #FFF7ED;
    border-color: #EA580C;
    color: #EA580C;
}
.btn-act-mobile-edit:hover {
    background: #FAF5FF;
    border-color: #7C3AED;
    color: #7C3AED;
}
.btn-act-del {
    color: #94A3B8;
    padding: 6px 8px;
}
.btn-act-del:hover {
    background: #FEF2F2;
    border-color: #F87171;
    color: #DC2626;
}

/* Add slide dropzone */
.add-slide-dropzone {
    border: 2px dashed #CBD5E1;
    background: #F8FAFC;
    border-radius: 11px;
    padding: 18px 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    cursor: pointer;
    transition: all 0.15s ease;
}
.add-slide-dropzone:hover {
    background: #FFF7ED;
    border-color: #EA580C;
}
.add-slide-mobile-dropzone:hover {
    background: #FAF5FF;
    border-color: #7C3AED;
}
.dropzone-icon {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: #FFFFFF;
    border: 1px solid #CBD5E1;
    color: #EA580C;
    display: flex;
    align-items: center;
    justify-content: center;
}
.dropzone-icon-mobile {
    color: #7C3AED;
}
.dropzone-text {
    font-size: 12.5px;
    font-weight: 600;
    color: #475569;
}
.add-slide-dropzone:hover .dropzone-text {
    color: #EA580C;
}
.add-slide-mobile-dropzone:hover .dropzone-text {
    color: #7C3AED;
}

/* ==========================================================================
   Upload Modal
   ========================================================================== */
.modal-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.65);
    backdrop-filter: blur(4px);
    z-index: 9999;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 20px;
    overflow-y: auto;
}
.modal-dialog {
    background: #FFFFFF;
    border-radius: 16px;
    box-shadow: 0 20px 45px rgba(15, 23, 42, 0.22);
    width: 100%;
    max-width: 620px;
    overflow: hidden;
    position: relative;
    border: 1px solid #E2E8F0;
    animation: modalSlideUp 0.2s cubic-bezier(0.16, 1, 0.3, 1);
}
@keyframes modalSlideUp {
    from { opacity: 0; transform: translateY(14px) scale(0.98); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}
.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 22px;
    border-bottom: 1px solid #F1F5F9;
}
.modal-slot-pill {
    background: #FFF7ED;
    color: #EA580C;
    border: 1px solid #FFEDD5;
    font-size: 11px;
    font-weight: 800;
    padding: 3px 8px;
    border-radius: 6px;
}
.modal-slot-pill.pill-purple {
    background: #F3E8FF;
    color: #7C3AED;
    border-color: #DDD6FE;
}
.modal-title {
    font-size: 16px;
    font-weight: 700;
    color: #0F172A;
    margin: 0;
}
.modal-specs-subtitle {
    font-size: 12px;
    color: #64748B;
    margin: 2px 0 0 0;
}
.modal-close-btn {
    border: none;
    background: transparent;
    color: #94A3B8;
    cursor: pointer;
    padding: 4px;
    border-radius: 6px;
    display: flex;
}
.modal-close-btn:hover {
    color: #0F172A;
    background: #F1F5F9;
}

/* Modal Device Segmented Toggle */
.modal-device-segmented {
    display: flex;
    background: #F8FAFC;
    padding: 6px 20px;
    border-bottom: 1px solid #F1F5F9;
    gap: 8px;
}
.modal-segment-btn {
    flex: 1;
    border: 1px solid #E2E8F0;
    background: #FFFFFF;
    color: #475569;
    padding: 7px 12px;
    border-radius: 7px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    transition: all 0.15s ease;
}
.modal-segment-btn:hover {
    color: #0F172A;
}
.modal-segment-btn.active {
    background: #FFF7ED;
    border-color: #FDBA74;
    color: #C2410C;
    font-weight: 700;
}
.modal-segment-btn#modalSegMobile.active {
    background: #F5F3FF;
    border-color: #DDD6FE;
    color: #6D28D9;
}

.modal-form-body {
    padding: 18px 22px;
}
.form-group {
    margin-bottom: 16px;
}
.form-label {
    display: block;
    font-size: 12.5px;
    font-weight: 700;
    color: #0F172A;
    margin-bottom: 6px;
}
.required-star {
    color: #EF4444;
}
.text-input-control {
    width: 100%;
    padding: 9px 12px;
    background: #F8FAFC;
    border: 1px solid #CBD5E1;
    border-radius: 8px;
    font-size: 13px;
    color: #0F172A;
    outline: none;
    transition: border-color 0.15s ease;
    box-sizing: border-box;
}
.text-input-control:focus {
    border-color: #EA580C;
    background: #FFFFFF;
}

.destination-callout {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 10px 14px;
    background: #FFF7ED;
    border: 1px solid #FED7AA;
    border-radius: 8px;
    margin-bottom: 16px;
    font-size: 12px;
    color: #9A3412;
    line-height: 1.45;
}
.destination-callout.callout-purple {
    background: #FAF5FF;
    border-color: #DDD6FE;
    color: #5B21B6;
}
.destination-callout .callout-icon {
    flex-shrink: 0;
    margin-top: 1px;
}

/* Upload Cards */
.hero-upload-card {
    border: 2px dashed #CBD5E1;
    border-radius: 12px;
    background: #F8FAFC;
    padding: 24px 18px;
    text-align: center;
    cursor: pointer;
    transition: all 0.15s ease;
}
.hero-upload-card:hover, .hero-upload-card.drag-over {
    border-color: #EA580C;
    background: #FFF7ED;
}
.mobile-upload-card:hover, .mobile-upload-card.drag-over {
    border-color: #7C3AED;
    background: #FAF5FF;
}
.upload-empty-placeholder {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
}
.upload-icon-circle {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    color: #EA580C;
    display: flex;
    align-items: center;
    justify-content: center;
}
.upload-icon-purple {
    color: #7C3AED;
}
.upload-primary-text {
    font-size: 13px;
    font-weight: 600;
    color: #334155;
}
.upload-browse-highlight {
    color: #EA580C;
    text-decoration: underline;
}
.upload-sub-text {
    font-size: 11.5px;
    color: #64748B;
}
.upload-badge-autofit {
    margin-top: 4px;
    background: #EDE9FE;
    color: #6D28D9;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 9999px;
}

/* Desktop Preview Box */
.upload-live-preview-box {
    width: 100%;
}
.upload-preview-img {
    width: 100%;
    max-height: 180px;
    object-fit: cover;
    border-radius: 8px;
    display: block;
}

/* Smartphone Mockup Frame in Modal */
.mobile-preview-wrapper {
    display: flex;
    flex-direction: column;
    align-items: center;
}
.phone-mockup-frame {
    width: 160px;
    height: 220px;
    border-radius: 14px;
    overflow: hidden;
    background: #0F172A;
    border: 3px solid #1E293B;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.16);
    position: relative;
    margin: 0 auto;
}
.upload-mobile-preview-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.phone-screen-overlay {
    position: absolute;
    bottom: 8px;
    left: 50%;
    transform: translateX(-50%);
    pointer-events: none;
}
.phone-pill {
    background: rgba(15, 23, 42, 0.75);
    color: #34D399;
    font-size: 9.5px;
    font-weight: 700;
    padding: 2px 7px;
    border-radius: 9999px;
    backdrop-filter: blur(4px);
    white-space: nowrap;
}

.preview-overlay-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 10px;
    padding: 0 4px;
    width: 100%;
}
.preview-status-pill {
    font-size: 11px;
    font-weight: 700;
    color: #10B981;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
.preview-status-purple {
    color: #7C3AED;
}
.preview-live-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #10B981;
}
.btn-change-image {
    background: #FFFFFF;
    border: 1px solid #CBD5E1;
    color: #334155;
    font-size: 11.5px;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 6px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.btn-toggle-url {
    background: transparent;
    border: none;
    color: #64748B;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 0;
}
.btn-toggle-url:hover {
    color: #0F172A;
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
.btn-modal-submit.submit-purple {
    background: #7C3AED;
    border-color: #6D28D9;
    box-shadow: 0 1px 3px rgba(124, 58, 237, 0.25);
}
.btn-modal-submit.submit-purple:hover {
    background: #6D28D9;
}
</style>

<script>
// Switch between Desktop, Mobile, or Both views on the main management page
function switchHeroView(view) {
    const dSec = document.getElementById('desktopHeroSection');
    const mSec = document.getElementById('mobileHeroSection');
    const btnD = document.getElementById('btnTabDesktop');
    const btnM = document.getElementById('btnTabMobile');
    const btnB = document.getElementById('btnTabBoth');

    [btnD, btnM, btnB].forEach(b => b.classList.remove('active'));

    if (view === 'desktop') {
        if (dSec) dSec.style.display = 'block';
        if (mSec) mSec.style.display = 'none';
        if (btnD) btnD.classList.add('active');
    } else if (view === 'mobile') {
        if (dSec) dSec.style.display = 'none';
        if (mSec) mSec.style.display = 'block';
        if (btnM) btnM.classList.add('active');
    } else {
        if (dSec) dSec.style.display = 'block';
        if (mSec) mSec.style.display = 'block';
        if (btnB) btnB.classList.add('active');
    }
}

// Modal State Management
let currentModalDevice = 'desktop';
let currentSlideData = null;

function setModalDeviceMode(device) {
    currentModalDevice = device;
    document.getElementById('uploadInputDevice').value = device;

    const segDesk = document.getElementById('modalSegDesktop');
    const segMob = document.getElementById('modalSegMobile');
    const dFields = document.getElementById('desktopUploadFields');
    const mFields = document.getElementById('mobileUploadFields');
    const submitBtn = document.getElementById('uploadSubmitBtn');
    const submitBtnText = document.getElementById('uploadSubmitBtnText');
    const destBox = document.getElementById('uploadDestinationAlert');
    const destText = document.getElementById('uploadDestinationText');
    const badgeEl = document.getElementById('uploadModalBadge');
    const titleEl = document.getElementById('uploadModalTitleText');
    const dimEl = document.getElementById('uploadDimText');

    const sNum = badgeEl.dataset.slideNum || '1';
    const bId = parseInt(document.getElementById('uploadInputBannerId').value, 10) || 0;

    if (device === 'mobile') {
        if (segDesk) segDesk.classList.remove('active');
        if (segMob) segMob.classList.add('active');
        if (dFields) dFields.style.display = 'none';
        if (mFields) mFields.style.display = 'block';
        if (submitBtn) submitBtn.classList.add('submit-purple');
        if (submitBtnText) submitBtnText.textContent = 'Save Mobile Background';

        badgeEl.textContent = `📱 MOBILE 0${sNum}`;
        badgeEl.classList.add('pill-purple');
        titleEl.textContent = bId > 0 ? `Update Mobile Hero BG #0${sNum}` : 'Upload Mobile Hero BG Image';
        dimEl.innerHTML = 'Auto-fits mobile hero section width &amp; height. Any size or aspect ratio is supported.';

        destBox.classList.add('callout-purple');
        destText.innerHTML = '📱 <strong>Adaptive Mobile Hero Cover:</strong> Whatever dimensions or aspect ratio you upload (square 1:1, portrait 9:16, tall, or landscape), it automatically fits and covers 100% of the mobile hero section seamlessly without stretching or distortion.';
    } else {
        if (segDesk) segDesk.classList.add('active');
        if (segMob) segMob.classList.remove('active');
        if (dFields) dFields.style.display = 'block';
        if (mFields) mFields.style.display = 'none';
        if (submitBtn) submitBtn.classList.remove('submit-purple');
        if (submitBtnText) submitBtnText.textContent = 'Save Desktop Background';

        badgeEl.textContent = `🖥️ DESKTOP 0${sNum}`;
        badgeEl.classList.remove('pill-purple');
        titleEl.textContent = bId > 0 ? `Replace Desktop Hero BG #0${sNum}` : 'Upload Desktop Hero BG Image';
        dimEl.innerHTML = 'Recommended: 1920 &times; 700 px+ (Full Width Cover)';

        destBox.classList.remove('callout-purple');
        destText.innerHTML = 'Desktop hero background image automatically covers 100% of the PC screen width behind the hero content.';
    }
}

function openUploadModal(slot, bannerId = 0, existingData = null, slideNum = 1, defaultDevice = 'desktop') {
    const bId = parseInt(bannerId, 10) || 0;
    const data = existingData || {};
    currentSlideData = data;

    document.getElementById('uploadInputSlot').value = slot || 1;
    document.getElementById('uploadInputBannerId').value = bId;
    document.getElementById('uploadInputTitle').value = (data && data.title) ? data.title : `Hero Slide #${slideNum || 1}`;

    const badgeEl = document.getElementById('uploadModalBadge');
    badgeEl.dataset.slideNum = slideNum || '1';

    // Reset Desktop fields
    const dFileInput = document.getElementById('desktopImageFileInput');
    if (dFileInput) dFileInput.value = '';
    const dUrlInput = document.getElementById('uploadImageUrl');
    const dImg = (data && data.desktop_image) ? data.desktop_image : '';
    if (dUrlInput) dUrlInput.value = dImg;
    if (dImg && dImg.trim().length > 0) {
        showDesktopPreview(dImg);
    } else {
        hideDesktopPreview();
    }

    // Reset Mobile fields
    const mFileInput = document.getElementById('mobileImageFileInput');
    if (mFileInput) mFileInput.value = '';
    const mUrlInput = document.getElementById('uploadMobileImageUrl');
    const mImg = (data && data.mobile_image) ? data.mobile_image : '';
    if (mUrlInput) mUrlInput.value = mImg;
    if (mImg && mImg.trim().length > 0) {
        showMobilePreview(mImg);
    } else {
        hideMobilePreview();
    }

    // Collapse URL toggles
    const dUrlCont = document.getElementById('urlInputContainer');
    const mUrlCont = document.getElementById('urlMobileInputContainer');
    if (dUrlCont) dUrlCont.style.display = 'none';
    if (mUrlCont) mUrlCont.style.display = 'none';

    // Set initial device mode
    setModalDeviceMode(defaultDevice);

    const overlay = document.getElementById('uploadBannerModalOverlay');
    overlay.style.display = 'flex';
    document.body.style.overflow = 'hidden';

    setTimeout(function() {
        initialUploadModalSnapshot = serializeUploadModalState();
        updateUploadModalDirtyBadge();
    }, 60);
}

// -------------------------------------------------------------
// Dirty Checking & Close Handling
// -------------------------------------------------------------
var initialUploadModalSnapshot = '';
var isUploadModalSubmitting = false;

function serializeUploadModalState() {
    var form = document.getElementById('uploadBannerForm');
    if (!form) return '';
    var elements = form.querySelectorAll('input:not([type="hidden"]), textarea, select');
    var state = [];
    elements.forEach(function(el) {
        if (!el.name) return;
        if (el.type === 'file') {
            state.push(el.name + '=[files:' + (el.files ? el.files.length : 0) + ']');
        } else {
            state.push(el.name + '=' + (el.value || ''));
        }
    });
    return state.join('&');
}

function isUploadModalDirty() {
    if (isUploadModalSubmitting) return false;
    var overlay = document.getElementById('uploadBannerModalOverlay');
    if (!overlay || overlay.style.display === 'none' || overlay.style.display === '') return false;
    var current = serializeUploadModalState();
    return initialUploadModalSnapshot !== '' && current !== initialUploadModalSnapshot;
}

function updateUploadModalDirtyBadge() {
    var badge = document.getElementById('uploadModalDirtyBadge');
    if (!badge) return;
    badge.style.display = isUploadModalDirty() ? 'inline-flex' : 'none';
}

function forceCloseUploadModal() {
    const overlay = document.getElementById('uploadBannerModalOverlay');
    if (overlay) overlay.style.display = 'none';
    document.body.style.overflow = '';
    initialUploadModalSnapshot = '';
    updateUploadModalDirtyBadge();
}

function requestCloseUploadModal() {
    if (!isUploadModalDirty()) {
        forceCloseUploadModal();
        return;
    }

    var title = 'Discard Changes?';
    var message = 'You have unsaved changes in this artwork upload. If you close now, your edits will be discarded. Do you want to discard changes?';

    if (window.AdminConfirm) {
        window.AdminConfirm({
            title: title,
            message: message,
            confirmText: 'Discard Changes',
            cancelText: 'Keep Editing',
            type: 'warning'
        }).then(function(confirmed) {
            if (confirmed) {
                forceCloseUploadModal();
            }
        });
    } else {
        if (confirm(message)) {
            forceCloseUploadModal();
        }
    }
}

document.getElementById('uploadBannerModalOverlay').addEventListener('click', function(e) {
    if (e.target === this) {
        requestCloseUploadModal();
    }
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const overlay = document.getElementById('uploadBannerModalOverlay');
        if (overlay && overlay.style.display !== 'none' && overlay.style.display !== '') {
            requestCloseUploadModal();
        }
    }
});

// -------------------------------------------------------------
// Desktop Upload Triggers & Previews
// -------------------------------------------------------------
function triggerHeroFileInput() {
    const fileInput = document.getElementById('desktopImageFileInput');
    if (fileInput) fileInput.click();
}

function toggleUrlField() {
    const container = document.getElementById('urlInputContainer');
    const chevron = document.getElementById('urlToggleChevron');
    if (!container) return;
    if (container.style.display === 'none' || container.style.display === '') {
        container.style.display = 'block';
        if (chevron) chevron.style.transform = 'rotate(180deg)';
        const input = document.getElementById('uploadImageUrl');
        if (input) input.focus();
    } else {
        container.style.display = 'none';
        if (chevron) chevron.style.transform = 'rotate(0deg)';
    }
}

function showDesktopPreview(src) {
    const img = document.getElementById('uploadImgPreview');
    const previewWrap = document.getElementById('uploadPreviewWrapper');
    const placeholder = document.getElementById('uploadImgPlaceholder');
    const dropzone = document.getElementById('heroDropzone');
    
    if (img && previewWrap && placeholder) {
        let fullSrc = src;
        const base = '<?= base_path_url() ?>';
        if (base && fullSrc.startsWith('/') && !fullSrc.startsWith(base) && !fullSrc.startsWith('//')) {
            fullSrc = base + fullSrc;
        }
        img.src = fullSrc;
        placeholder.style.display = 'none';
        previewWrap.style.display = 'block';
        if (dropzone) {
            dropzone.style.padding = '8px';
            dropzone.style.borderStyle = 'solid';
            dropzone.style.borderColor = '#E2E8F0';
        }
    }
}

function hideDesktopPreview() {
    const img = document.getElementById('uploadImgPreview');
    const previewWrap = document.getElementById('uploadPreviewWrapper');
    const placeholder = document.getElementById('uploadImgPlaceholder');
    const dropzone = document.getElementById('heroDropzone');
    
    if (img && previewWrap && placeholder) {
        img.src = '';
        previewWrap.style.display = 'none';
        placeholder.style.display = 'flex';
        if (dropzone) {
            dropzone.style.padding = '24px 18px';
            dropzone.style.borderStyle = 'dashed';
            dropzone.style.borderColor = '#CBD5E1';
        }
    }
}

function previewDesktopUrlImage(url) {
    if (url && url.trim().length > 0) {
        showDesktopPreview(url.trim());
    } else {
        hideDesktopPreview();
    }
}

function handleDesktopImageSelection(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            showDesktopPreview(e.target.result);
            setTimeout(updateUploadModalDirtyBadge, 50);
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// -------------------------------------------------------------
// Mobile Upload Triggers & Previews
// -------------------------------------------------------------
function triggerMobileFileInput() {
    const fileInput = document.getElementById('mobileImageFileInput');
    if (fileInput) fileInput.click();
}

function toggleMobileUrlField() {
    const container = document.getElementById('urlMobileInputContainer');
    const chevron = document.getElementById('urlMobileToggleChevron');
    if (!container) return;
    if (container.style.display === 'none' || container.style.display === '') {
        container.style.display = 'block';
        if (chevron) chevron.style.transform = 'rotate(180deg)';
        const input = document.getElementById('uploadMobileImageUrl');
        if (input) input.focus();
    } else {
        container.style.display = 'none';
        if (chevron) chevron.style.transform = 'rotate(0deg)';
    }
}

function showMobilePreview(src) {
    const img = document.getElementById('uploadMobileImgPreview');
    const previewWrap = document.getElementById('uploadMobilePreviewWrapper');
    const placeholder = document.getElementById('uploadMobileImgPlaceholder');
    const dropzone = document.getElementById('mobileDropzone');
    
    if (img && previewWrap && placeholder) {
        let fullSrc = src;
        const base = '<?= base_path_url() ?>';
        if (base && fullSrc.startsWith('/') && !fullSrc.startsWith(base) && !fullSrc.startsWith('//')) {
            fullSrc = base + fullSrc;
        }
        img.src = fullSrc;
        placeholder.style.display = 'none';
        previewWrap.style.display = 'flex';
        if (dropzone) {
            dropzone.style.padding = '12px';
            dropzone.style.borderStyle = 'solid';
            dropzone.style.borderColor = '#DDD6FE';
        }
    }
}

function hideMobilePreview() {
    const img = document.getElementById('uploadMobileImgPreview');
    const previewWrap = document.getElementById('uploadMobilePreviewWrapper');
    const placeholder = document.getElementById('uploadMobileImgPlaceholder');
    const dropzone = document.getElementById('mobileDropzone');
    
    if (img && previewWrap && placeholder) {
        img.src = '';
        previewWrap.style.display = 'none';
        placeholder.style.display = 'flex';
        if (dropzone) {
            dropzone.style.padding = '24px 18px';
            dropzone.style.borderStyle = 'dashed';
            dropzone.style.borderColor = '#CBD5E1';
        }
    }
}

function previewMobileUrlImage(url) {
    if (url && url.trim().length > 0) {
        showMobilePreview(url.trim());
    } else {
        hideMobilePreview();
    }
}

function handleMobileImageSelection(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            showMobilePreview(e.target.result);
            setTimeout(updateUploadModalDirtyBadge, 50);
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// -------------------------------------------------------------
// Drag & drop support
// -------------------------------------------------------------
document.addEventListener('DOMContentLoaded', function() {
    // Desktop Drag & Drop
    const dDrop = document.getElementById('heroDropzone');
    if (dDrop) {
        ['dragenter', 'dragover'].forEach(name => {
            dDrop.addEventListener(name, function(e) {
                e.preventDefault();
                e.stopPropagation();
                dDrop.classList.add('drag-over');
            }, false);
        });
        ['dragleave', 'drop'].forEach(name => {
            dDrop.addEventListener(name, function(e) {
                e.preventDefault();
                e.stopPropagation();
                dDrop.classList.remove('drag-over');
            }, false);
        });
        dDrop.addEventListener('drop', function(e) {
            const dt = e.dataTransfer;
            if (dt && dt.files && dt.files.length > 0) {
                const fileInput = document.getElementById('desktopImageFileInput');
                if (fileInput) {
                    fileInput.files = dt.files;
                    handleDesktopImageSelection(fileInput);
                }
            }
        }, false);
    }

    // Mobile Drag & Drop
    const mDrop = document.getElementById('mobileDropzone');
    if (mDrop) {
        ['dragenter', 'dragover'].forEach(name => {
            mDrop.addEventListener(name, function(e) {
                e.preventDefault();
                e.stopPropagation();
                mDrop.classList.add('drag-over');
            }, false);
        });
        ['dragleave', 'drop'].forEach(name => {
            mDrop.addEventListener(name, function(e) {
                e.preventDefault();
                e.stopPropagation();
                mDrop.classList.remove('drag-over');
            }, false);
        });
        mDrop.addEventListener('drop', function(e) {
            const dt = e.dataTransfer;
            if (dt && dt.files && dt.files.length > 0) {
                const fileInput = document.getElementById('mobileImageFileInput');
                if (fileInput) {
                    fileInput.files = dt.files;
                    handleMobileImageSelection(fileInput);
                }
            }
        }, false);
    }

    // Dirty state listening
    document.addEventListener('input', function(e) {
        if (e.target && e.target.closest('#uploadBannerForm')) {
            updateUploadModalDirtyBadge();
        }
    });
    document.addEventListener('change', function(e) {
        if (e.target && e.target.closest('#uploadBannerForm')) {
            updateUploadModalDirtyBadge();
        }
    });

    const uForm = document.getElementById('uploadBannerForm');
    if (uForm) {
        uForm.addEventListener('submit', function() {
            isUploadModalSubmitting = true;
        });
    }
});
</script>
