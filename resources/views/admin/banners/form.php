<?php
/**
 * Admin Banner Create/Edit Form View (PRD Section 98, Step 37)
 * Modern Executive Light UI System
 * 
 * Supports dedicated slot targeting for Top 3 Homepage Banners:
 * - 1st Banner: Homepage Big Banner
 * - 2nd Banner: Top Right Banner
 * - 3rd Banner: 2nd Top Right Banner
 * 
 * @var ?array $banner
 * @var bool $isEdit
 * @var int $targetSlot
 */
use App\Core\View;
use App\Core\Session;

$isEdit = !empty($isEdit) && !empty($banner);
$bannerId = $isEdit ? (int) $banner['id'] : 0;
$actionUrl = $isEdit ? url("/admin/banners/{$bannerId}") : url("/admin/banners");

$titleVal = $banner['title'] ?? '';
$subtitleVal = $banner['subtitle'] ?? '';
$desktopVal = $banner['desktop_image'] ?? '';
$mobileVal = $banner['mobile_image'] ?? '';
$ctaTextVal = $banner['cta_text'] ?? '';
$ctaLinkVal = $banner['cta_link'] ?? '';
$startDateVal = !empty($banner['start_date']) ? date('Y-m-d\TH:i', strtotime((string) $banner['start_date'])) : '';
$endDateVal = !empty($banner['end_date']) ? date('Y-m-d\TH:i', strtotime((string) $banner['end_date'])) : '';
$statusVal = $banner['status'] ?? 'active';
$sortOrderVal = isset($banner['sort_order']) ? (int) $banner['sort_order'] : 0;
$positionVal = $banner['position'] ?? 'homepage';

$slideNum = isset($banner['sort_order']) ? (int) $banner['sort_order'] : (int) ($slideOrder ?? 1);
if ($slideNum < 1 || $slideNum > 3) {
    $slideNum = 1;
}

$heading = $isEdit 
    ? ("Edit Hero BG Image: " . ($banner['title'] ?? 'BG Image #' . $slideNum))
    : ("Upload Hero BG Image (BG Image #" . $slideNum . " of 3)");
?>

<style>
/* Responsive Styles for Hero BG Image Form */
@media (max-width: 991px) {
    .banner-form-main-grid {
        grid-template-columns: 1fr !important;
        gap: 20px !important;
    }
}
@media (max-width: 768px) {
    .banner-form-page-container {
        padding-left: 12px;
        padding-right: 12px;
        padding-bottom: 40px !important;
    }
    input[type="text"], input[type="number"], input[type="datetime-local"], select, textarea {
        font-size: 16px !important; /* iOS zoom prevention */
    }
    .banner-form-cta-grid {
        grid-template-columns: 1fr !important;
        gap: 12px !important;
    }
}
@media (max-width: 480px) {
    #slotCalloutBox {
        flex-direction: column !important;
        gap: 8px !important;
        padding: 14px !important;
    }
}
</style>

<div class="banner-form-page-container" style="max-width: 1100px; margin: 0 auto; padding-bottom: 60px;">
    
    <!-- Top Breadcrumb & Header -->
    <div style="margin-bottom: 24px;">
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; margin-bottom: 10px;">
            <a href="<?= url('/admin/banners') ?>" id="btn-back-banners" style="color: #64748B; font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; font-weight: 600;" onmouseover="this.style.color='#EA580C';" onmouseout="this.style.color='#64748B';">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                Back to Hero BG Images
            </a>
            <div id="top-dirty-status-badge" style="display: none; align-items: center; gap: 6px; padding: 4px 10px; background: #FFFBEB; border: 1px solid #FCD34D; border-radius: 9999px; font-size: 11.5px; font-weight: 600; color: #B45309;">
                <span style="display: inline-block; width: 7px; height: 7px; border-radius: 50%; background: #F59E0B; animation: pulse 1.5s infinite;"></span>
                <span>Unsaved Changes</span>
            </div>
        </div>
        <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
            <h1 style="font-size: 24px; font-weight: 800; color: #0F172A; margin: 0; letter-spacing: -0.025em;">
                <?= View::e($heading) ?>
            </h1>
            <span style="background: #FFF7ED; color: #EA580C; border: 1.5px solid #FFEDD5; font-size: 12px; font-weight: 800; padding: 3px 10px; border-radius: 9999px;">
                Hero BG #0<?= $slideNum ?> of 3
            </span>
        </div>
        <p style="font-size: 13.5px; color: #64748B; margin: 4px 0 0 0;">
            <?= $isEdit ? 'Update full-width hero background artwork, title metadata, and responsive media.' : 'Upload and publish a new full-width hero background image (covers 100% of the PC screen width).' ?>
        </p>
    </div>

    <!-- Prominent Slot Notification Callout -->
    <div id="slotCalloutBox" style="background: #FFF7ED; border: 1.5px solid #FFEDD5; border-radius: 12px; padding: 16px 20px; margin-bottom: 24px; display: flex; align-items: flex-start; gap: 14px;">
        <span style="font-size: 24px; line-height: 1;">🌟</span>
        <div style="flex: 1;">
            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                <strong id="calloutTitle" style="font-size: 14px; color: #EA580C;">
                    Storefront Hero Background Image (Maximum 3 Active Backgrounds)
                </strong>
            </div>
            <p id="calloutDesc" style="font-size: 13px; color: #475569; margin: 0; line-height: 1.45;">
                This image is displayed as a full-width background covering the entire monitor screen in the storefront hero section. Up to 3 hero background images can be uploaded. Recommended resolution: <strong>1920 &times; 700 px+</strong> (Full Width Cover).
            </p>
        </div>
    </div>

    <!-- Flash Alerts -->
    <?php if ($flashError = Session::getFlash('error')): ?>
        <div style="background: #FEF2F2; border: 1px solid #FECACA; color: #DC2626; padding: 12px 18px; border-radius: 10px; font-size: 13.5px; margin-bottom: 20px; font-weight: 600;">
            ⚠️ <?= View::e($flashError) ?>
        </div>
    <?php endif; ?>

    <!-- Form Container -->
    <form id="banner-form" method="POST" action="<?= $actionUrl ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="position" id="position" value="homepage_hero">

        <!-- Slide Sequence Choice (Slide 1, 2, or 3) -->
        <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 14px; padding: 20px; margin-bottom: 24px; box-shadow: 0 1px 3px rgba(15,23,42,0.03);">
            <label style="display: block; font-size: 13px; font-weight: 700; color: #0F172A; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.04em;">
                Background Image Sequence Order (Max 3 Backgrounds):
            </label>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px;">
                <?php for ($s = 1; $s <= 3; $s++): ?>
                    <label id="slotCard<?= $s ?>" onclick="selectSlideOrder(<?= $s ?>)" style="border: <?= $slideNum === $s ? '2px solid #EA580C' : '1px solid #E2E8F0' ?>; background: <?= $slideNum === $s ? '#FFF7ED' : '#FFFFFF' ?>; border-radius: 10px; padding: 12px 16px; cursor: pointer; transition: all 0.15s ease;">
                        <input type="radio" name="sort_order" id="sortOrderRadio<?= $s ?>" value="<?= $s ?>" <?= $slideNum === $s ? 'checked' : '' ?> style="display: none;">
                        <div style="font-weight: 800; font-size: 13.5px; color: #EA580C; margin-bottom: 2px;">
                            BG Image #0<?= $s ?>
                        </div>
                        <div style="font-size: 12px; font-weight: 600; color: #0F172A;">
                            <?= $s === 1 ? '1st Hero Background' : ($s === 2 ? '2nd Hero Background' : '3rd Hero Background') ?>
                        </div>
                        <div style="font-size: 11px; color: #64748B; margin-top: 4px;">
                            Full Width Cover &bull; 1920 &times; 700px+
                        </div>
                    </label>
                <?php endfor; ?>
            </div>
            <input type="hidden" name="sort_order_fallback" id="sort_order" value="<?= $slideNum ?>">
        </div>

        <div class="banner-form-main-grid" style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px; align-items: start;">
            
            <!-- Left Column: Content & Visual Media -->
            <div style="display: flex; flex-direction: column; gap: 22px;">
                
                <!-- Card 1: Text Content & CTA -->
                <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 14px; padding: 24px; box-shadow: 0 1px 3px rgba(15,23,42,0.03);">
                    <h2 style="font-size: 16px; font-weight: 700; color: #0F172A; margin: 0 0 16px 0; display: flex; align-items: center; gap: 8px;">
                        <span>✍️</span> Banner Headline &amp; Call To Action
                    </h2>

                    <!-- Title -->
                    <div style="margin-bottom: 16px;">
                        <label for="title" style="display: block; font-size: 13px; font-weight: 700; color: #0F172A; margin-bottom: 6px;">
                            Headline / Title <span style="color: #EF4444;">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="title" 
                            name="title" 
                            required 
                            placeholder="e.g. 2026 Flagship Silicon Workstations" 
                            value="<?= View::e($titleVal) ?>"
                            style="width: 100%; padding: 11px 14px; background: #F8FAFC; border: 1px solid #CBD5E1; border-radius: 8px; color: #0F172A; font-size: 14px; font-weight: 500; outline: none;"
                        >
                    </div>

                    <!-- Subtitle -->
                    <div style="margin-bottom: 16px;">
                        <label for="subtitle" style="display: block; font-size: 13px; font-weight: 700; color: #0F172A; margin-bottom: 6px;">
                            Subtitle / Tagline
                        </label>
                        <textarea 
                            id="subtitle" 
                            name="subtitle" 
                            rows="2" 
                            placeholder="e.g. Apple MacBook Pro M3 Max & ASUS ROG Zephyrus G16 with zero-throttling architecture." 
                            style="width: 100%; padding: 10px 14px; background: #F8FAFC; border: 1px solid #CBD5E1; border-radius: 8px; color: #0F172A; font-size: 13px; resize: vertical; outline: none;"
                        ><?= View::e($subtitleVal) ?></textarea>
                    </div>

                    <!-- CTA Text & Link -->
                    <div class="banner-form-cta-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div>
                            <label for="cta_text" style="display: block; font-size: 13px; font-weight: 700; color: #0F172A; margin-bottom: 6px;">
                                Button CTA Text
                            </label>
                            <input 
                                type="text" 
                                id="cta_text" 
                                name="cta_text" 
                                placeholder="e.g. Explore Workstations, Shop Now" 
                                value="<?= View::e($ctaTextVal) ?>"
                                style="width: 100%; padding: 10px 14px; background: #F8FAFC; border: 1px solid #CBD5E1; border-radius: 8px; color: #0F172A; font-size: 13px; outline: none;"
                            >
                        </div>

                        <div>
                            <label for="cta_link" style="display: block; font-size: 13px; font-weight: 700; color: #0F172A; margin-bottom: 6px;">
                                Button CTA Link
                            </label>
                            <input 
                                type="text" 
                                id="cta_link" 
                                name="cta_link" 
                                placeholder="e.g. /products/macbook-pro-16-m3-max, /deals" 
                                value="<?= View::e($ctaLinkVal) ?>"
                                style="width: 100%; padding: 10px 14px; background: #F8FAFC; border: 1px solid #CBD5E1; border-radius: 8px; color: #0F172A; font-size: 13px; outline: none;"
                            >
                        </div>
                    </div>
                </div>

                <!-- Card 2: Visual Media Assets & Art Direction -->
                <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 14px; padding: 24px; box-shadow: 0 1px 3px rgba(15,23,42,0.03);">
                    <h2 style="font-size: 16px; font-weight: 700; color: #0F172A; margin: 0 0 8px 0; display: flex; align-items: center; gap: 8px;">
                        <span>🖼️</span> Full-Width Hero Background Artwork
                    </h2>
                    <p style="font-size: 12.5px; color: #64748B; margin: 0 0 20px 0;">
                        Upload full-width background imagery that expands to fill 100% of the PC screen width behind your hero content.
                    </p>

                    <!-- Desktop Banner Image -->
                    <div style="margin-bottom: 24px; padding-bottom: 20px; border-bottom: 1px solid #F1F5F9;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                            <label for="desktop_image" style="font-size: 13px; font-weight: 700; color: #0F172A;">
                                Desktop Hero BG Image (Full Width) <span style="color: #EF4444;">*</span>
                            </label>
                            <span id="formDimGuide" style="font-size: 11.5px; color: #EA580C; font-weight: 600;">
                                Recommended: 1920 × 700 px+ (Full Width Cover)
                            </span>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr; gap: 10px; margin-bottom: 10px;">
                            <input 
                                type="text" 
                                id="desktop_image" 
                                name="desktop_image" 
                                <?= !$isEdit ? 'required' : '' ?>
                                placeholder="Enter full image URL or upload image file below..." 
                                value="<?= View::e($desktopVal) ?>"
                                style="width: 100%; padding: 10px 14px; background: #F8FAFC; border: 1px solid #CBD5E1; border-radius: 8px; color: #0F172A; font-size: 13px; outline: none;"
                                oninput="updateDeskPreview(this.value)"
                            >
                            
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <span style="font-size: 12px; color: #64748B;">Or upload file directly:</span>
                                <input 
                                    type="file" 
                                    name="desktop_image_file" 
                                    accept="image/*"
                                    onchange="previewFormFile(this, 'deskPreviewImg', 'deskPreviewPlaceholder')"
                                    style="font-size: 12px; color: #475569;"
                                >
                            </div>
                        </div>

                        <!-- Desktop Preview -->
                        <div id="deskPreviewContainer" style="width: 100%; height: 160px; border-radius: 10px; overflow: hidden; background: #F8FAFC; border: 2px dashed #CBD5E1; display: flex; align-items: center; justify-content: center; position: relative;">
                            <img id="deskPreviewImg" 
                                 src="<?= View::e($desktopVal) ?>" 
                                 alt="Desktop Hero BG Preview" 
                                 style="width: 100%; height: 100%; object-fit: cover; <?= empty($desktopVal) ? 'display: none;' : '' ?>">
                            <span id="deskPreviewPlaceholder" style="font-size: 12.5px; color: #64748B; font-weight: 600; <?= !empty($desktopVal) ? 'display: none;' : '' ?>">
                                🖥️ Desktop Hero BG Image Preview (Full Width Cover)
                            </span>
                        </div>
                    </div>

                    <!-- Mobile Banner Image (Optional / Dedicated Art) -->
                    <div style="margin-bottom: 10px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                            <label for="mobile_image" style="font-size: 13px; font-weight: 700; color: #0F172A;">
                                Mobile Hero BG Image <span style="font-size: 11.5px; font-weight: 600; color: #64748B;">(Optional / Recommended)</span>
                            </label>
                            <span style="font-size: 11.5px; color: #7C3AED; font-weight: 600;">
                                Recommended: 828 × 1200 px (Portrait / Mobile Ratio)
                            </span>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr; gap: 10px; margin-bottom: 10px;">
                            <input 
                                type="text" 
                                id="mobile_image" 
                                name="mobile_image" 
                                placeholder="Enter mobile image URL or upload image file below (leave empty to use desktop image)..." 
                                value="<?= View::e($mobileVal) ?>"
                                style="width: 100%; padding: 10px 14px; background: #FAF5FF; border: 1px solid #DDD6FE; border-radius: 8px; color: #0F172A; font-size: 13px; outline: none;"
                                oninput="updateMobPreview(this.value)"
                            >
                            
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <span style="font-size: 12px; color: #64748B;">Or upload mobile artwork directly:</span>
                                <input 
                                    type="file" 
                                    name="mobile_image_file" 
                                    accept="image/*"
                                    onchange="previewFormFile(this, 'mobPreviewImg', 'mobPreviewPlaceholder')"
                                    style="font-size: 12px; color: #475569;"
                                >
                            </div>
                        </div>

                        <!-- Mobile Preview (Phone Mockup) -->
                        <div style="display: flex; justify-content: center; padding: 12px 0; background: #FAF5FF; border: 1.5px dashed #DDD6FE; border-radius: 10px;">
                            <div style="width: 140px; height: 190px; border-radius: 12px; overflow: hidden; background: #0F172A; border: 2.5px solid #1E293B; box-shadow: 0 4px 12px rgba(0,0,0,0.12); position: relative; display: flex; align-items: center; justify-content: center;">
                                <img id="mobPreviewImg" 
                                     src="<?= View::e($mobileVal) ?>" 
                                     alt="Mobile Hero BG Preview" 
                                     style="width: 100%; height: 100%; object-fit: cover; <?= empty($mobileVal) ? 'display: none;' : '' ?>">
                                <div id="mobPreviewPlaceholder" style="font-size: 11px; color: #DDD6FE; text-align: center; padding: 8px; font-weight: 600; <?= !empty($mobileVal) ? 'display: none;' : '' ?>">
                                    📱 Mobile BG Preview<br><span style="font-size: 9.5px; color: #C4B5FD;">(Auto-adapts from desktop if left blank)</span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

            <!-- Right Column: Settings & Scheduling -->
            <div style="display: flex; flex-direction: column; gap: 22px;">
                
                <!-- Card 3: Publishing Controls -->
                <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 14px; padding: 22px; box-shadow: 0 1px 3px rgba(15,23,42,0.03);">
                    <h2 style="font-size: 15px; font-weight: 700; color: #0F172A; margin: 0 0 16px 0; display: flex; align-items: center; gap: 8px;">
                        <span>⚙️</span> Publishing Settings
                    </h2>

                    <!-- Status -->
                    <div style="margin-bottom: 16px;">
                        <label for="status" style="display: block; font-size: 13px; font-weight: 700; color: #0F172A; margin-bottom: 6px;">
                            Status <span style="color: #EF4444;">*</span>
                        </label>
                        <select 
                            id="status" 
                            name="status" 
                            style="width: 100%; padding: 10px 14px; background: #F8FAFC; border: 1px solid #CBD5E1; border-radius: 8px; color: #0F172A; font-size: 13px; outline: none; cursor: pointer;"
                        >
                            <option value="active" <?= $statusVal === 'active' ? 'selected' : '' ?>>Active (Visible on storefront)</option>
                            <option value="inactive" <?= $statusVal === 'inactive' ? 'selected' : '' ?>>Inactive (Hidden)</option>
                        </select>
                    </div>

                    <!-- Position -->
                    <div style="margin-bottom: 16px;">
                        <label for="position" style="display: block; font-size: 13px; font-weight: 700; color: #0F172A; margin-bottom: 6px;">
                            Position / Placement
                        </label>
                        <select 
                            id="position" 
                            name="position" 
                            style="width: 100%; padding: 10px 14px; background: #F8FAFC; border: 1px solid #CBD5E1; border-radius: 8px; color: #0F172A; font-size: 13px; outline: none; cursor: pointer;"
                        >
                            <option value="homepage" <?= $positionVal === 'homepage' ? 'selected' : '' ?>>Homepage Bento Showcase</option>
                            <option value="category" <?= $positionVal === 'category' ? 'selected' : '' ?>>Category Banner</option>
                            <option value="promo" <?= $positionVal === 'promo' ? 'selected' : '' ?>>Promotional Strip</option>
                        </select>
                    </div>

                    <!-- Sort Order -->
                    <div>
                        <label for="sort_order" style="display: block; font-size: 13px; font-weight: 700; color: #0F172A; margin-bottom: 6px;">
                            Sequence / Sort Priority
                        </label>
                        <input 
                            type="number" 
                            id="sort_order" 
                            name="sort_order" 
                            value="<?= $sortOrderVal ?>" 
                            min="0"
                            style="width: 100%; padding: 10px 14px; background: #F8FAFC; border: 1px solid #CBD5E1; border-radius: 8px; color: #0F172A; font-size: 13px; outline: none;"
                        >
                        <p style="font-size: 11.5px; color: #64748B; margin-top: 4px;">
                            Slot 1 = Priority 1, Slot 2 = Priority 2, Slot 3 = Priority 3.
                        </p>
                    </div>
                </div>

                <!-- Card 4: Scheduling Window -->
                <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 14px; padding: 22px; box-shadow: 0 1px 3px rgba(15,23,42,0.03);">
                    <h2 style="font-size: 15px; font-weight: 700; color: #0F172A; margin: 0 0 16px 0; display: flex; align-items: center; gap: 8px;">
                        <span>📅</span> Schedule Window (Optional)
                    </h2>

                    <!-- Start Date -->
                    <div style="margin-bottom: 16px;">
                        <label for="start_date" style="display: block; font-size: 13px; font-weight: 700; color: #0F172A; margin-bottom: 6px;">
                            Start Date &amp; Time
                        </label>
                        <input 
                            type="datetime-local" 
                            id="start_date" 
                            name="start_date" 
                            value="<?= $startDateVal ?>"
                            style="width: 100%; padding: 10px 14px; background: #F8FAFC; border: 1px solid #CBD5E1; border-radius: 8px; color: #0F172A; font-size: 13px; outline: none;"
                        >
                    </div>

                    <!-- End Date -->
                    <div style="margin-bottom: 16px;">
                        <label for="end_date" style="display: block; font-size: 13px; font-weight: 700; color: #0F172A; margin-bottom: 6px;">
                            End Date &amp; Time
                        </label>
                        <input 
                            type="datetime-local" 
                            id="end_date" 
                            name="end_date" 
                            value="<?= $endDateVal ?>"
                            style="width: 100%; padding: 10px 14px; background: #F8FAFC; border: 1px solid #CBD5E1; border-radius: 8px; color: #0F172A; font-size: 13px; outline: none;"
                        >
                    </div>

                    <p style="font-size: 11.5px; color: #64748B; line-height: 1.4; margin: 0;">
                        💡 Leave dates empty if banner should run continuously without expiration.
                    </p>
                </div>

                <!-- Card 5: Action Buttons -->
                <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 14px; padding: 20px; box-shadow: 0 1px 3px rgba(15,23,42,0.03);">
                    <button type="submit" style="width: 100%; background: #EA580C; color: #FFFFFF; border: none; padding: 12px; border-radius: 8px; font-size: 14px; font-weight: 700; cursor: pointer; margin-bottom: 10px; box-shadow: 0 2px 6px rgba(234,88,12,0.25); transition: background 0.15s ease;" onmouseover="this.style.background='#C2410C';" onmouseout="this.style.background='#EA580C';">
                        <?= $isEdit ? 'Save Changes' : 'Upload Hero BG Image' ?>
                    </button>
                    <a href="<?= url('/admin/banners') ?>" id="btn-cancel-banners" onclick="event.preventDefault(); handleBannerFormLeave('<?= url('/admin/banners') ?>');" style="display: block; width: 100%; text-align: center; background: #F8FAFC; color: #475569; border: 1px solid #CBD5E1; padding: 10px; border-radius: 8px; font-size: 13px; text-decoration: none; font-weight: 600;">
                        Cancel
                    </a>
                </div>

            </div>
        </div>
    </form>
</div>

<script>
function selectSlideOrder(order) {
    const s = parseInt(order, 10);
    [1, 2, 3].forEach(idx => {
        const card = document.getElementById(`slotCard${idx}`);
        const radio = document.getElementById(`sortOrderRadio${idx}`);
        if (card && radio) {
            if (idx === s) {
                radio.checked = true;
                card.style.border = '2px solid #EA580C';
                card.style.background = '#FFF7ED';
            } else {
                radio.checked = false;
                card.style.border = '1px solid #E2E8F0';
                card.style.background = '#FFFFFF';
            }
        }
    });

    const fallbackInput = document.getElementById('sort_order');
    if (fallbackInput) {
        fallbackInput.value = s;
    }
    setTimeout(updateBannerDirtyBadge, 50);
}

function updateDeskPreview(url) {
    const img = document.getElementById('deskPreviewImg');
    const placeholder = document.getElementById('deskPreviewPlaceholder');
    if (url && url.trim().length > 0) {
        img.src = url.trim();
        img.style.display = 'block';
        placeholder.style.display = 'none';
    } else {
        img.style.display = 'none';
        placeholder.style.display = 'block';
    }
}

function updateMobPreview(url) {
    const img = document.getElementById('mobPreviewImg');
    const placeholder = document.getElementById('mobPreviewPlaceholder');
    if (url && url.trim().length > 0) {
        img.src = url.trim();
        img.style.display = 'block';
        placeholder.style.display = 'none';
    } else {
        img.style.display = 'none';
        placeholder.style.display = 'block';
    }
}

function previewFormFile(input, targetImgId, placeholderId) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = document.getElementById(targetImgId);
            const placeholder = document.getElementById(placeholderId);
            if (img) {
                img.src = e.target.result;
                img.style.display = 'block';
            }
            if (placeholder) {
                placeholder.style.display = 'none';
            }
            setTimeout(updateBannerDirtyBadge, 50);
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// -------------------------------------------------------------
// Unsaved Changes Tracking & Leave Protection
// -------------------------------------------------------------
var bannersBaseUrl = '<?= url('/admin/banners') ?>';
var initialBannerSnapshot = '';
var isBannerFormSubmitting = false;

function serializeBannerFormState() {
    var form = document.getElementById('banner-form');
    if (!form) return '';
    var elements = form.querySelectorAll('input, select, textarea');
    var state = [];
    elements.forEach(function(el) {
        if (!el.name) return;
        if (el.type === 'submit' || el.type === 'button') return;
        if (el.type === 'checkbox') {
            state.push(el.name + '=' + (el.checked ? '1' : '0'));
        } else if (el.type === 'radio') {
            if (el.checked) {
                state.push(el.name + '=' + el.value);
            }
        } else if (el.type === 'file') {
            state.push(el.name + '=[files:' + (el.files ? el.files.length : 0) + ']');
        } else {
            state.push(el.name + '=' + (el.value || ''));
        }
    });
    return state.join('&');
}

function isBannerFormDirty() {
    if (isBannerFormSubmitting) return false;
    var current = serializeBannerFormState();
    return initialBannerSnapshot !== '' && current !== initialBannerSnapshot;
}

function updateBannerDirtyBadge() {
    var badge = document.getElementById('top-dirty-status-badge');
    if (!badge) return;
    if (isBannerFormDirty()) {
        badge.style.display = 'inline-flex';
    } else {
        badge.style.display = 'none';
    }
}

function handleBannerFormLeave(destination) {
    if (!isBannerFormDirty()) {
        isBannerFormSubmitting = true;
        window.location.href = destination;
        return;
    }

    var title = 'Unsaved Changes';
    var message = 'You have unsaved changes in this banner slot form. If you leave without saving, your edits will be discarded. Do you want to discard changes?';
    var confirmBtnText = 'Discard Changes';
    var cancelBtnText = 'Keep Editing';

    if (window.AdminConfirm) {
        window.AdminConfirm({
            title: title,
            message: message,
            confirmText: confirmBtnText,
            cancelText: cancelBtnText,
            type: 'warning'
        }).then(function(confirmed) {
            if (confirmed) {
                isBannerFormSubmitting = true;
                window.location.href = destination;
            }
        });
    } else {
        if (confirm(message)) {
            isBannerFormSubmitting = true;
            window.location.href = destination;
        }
    }
}
window.handleBannerFormLeave = handleBannerFormLeave;

document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        initialBannerSnapshot = serializeBannerFormState();
        updateBannerDirtyBadge();
    }, 100);

    document.addEventListener('input', function(e) {
        if (e.target && e.target.closest('#banner-form')) {
            updateBannerDirtyBadge();
        }
    });
    document.addEventListener('change', function(e) {
        if (e.target && e.target.closest('#banner-form')) {
            updateBannerDirtyBadge();
        }
    });

    var bForm = document.getElementById('banner-form');
    if (bForm) {
        bForm.addEventListener('submit', function() {
            isBannerFormSubmitting = true;
        });
    }

    document.addEventListener('click', function(e) {
        if (isBannerFormSubmitting) return;

        var link = e.target.closest('a');
        if (!link) return;

        var href = link.getAttribute('href');
        if (!href || href === '#' || href.startsWith('javascript:')) return;
        if (link.target === '_blank') return;
        if (link.id === 'btn-cancel-banners' || link.id === 'btn-back-banners') {
            return;
        }

        if (isBannerFormDirty()) {
            e.preventDefault();
            e.stopPropagation();
            handleBannerFormLeave(link.href);
        }
    }, true);

    try {
        history.pushState({ page: 'banner_form' }, '', location.href);
        window.addEventListener('popstate', function() {
            if (isBannerFormDirty() && !isBannerFormSubmitting) {
                history.pushState({ page: 'banner_form' }, '', location.href);
                handleBannerFormLeave(bannersBaseUrl);
            }
        });
    } catch(err) {}

    window.addEventListener('beforeunload', function(e) {
        if (isBannerFormDirty() && !isBannerFormSubmitting) {
            e.preventDefault();
            e.returnValue = '';
            return '';
        }
    });
});
</script>

