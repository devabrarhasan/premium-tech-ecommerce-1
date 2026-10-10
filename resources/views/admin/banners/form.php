<?php
/**
 * Admin Banner Create/Edit Form View (PRD Section 98, Step 37)
 * Modern Executive Light UI System
 * 
 * Supports dedicated slot targeting for Top 3 Homepage Banners:
 * - 1st Banner: Homepage Big Banner (হোমপেজের বড় ব্যানার)
 * - 2nd Banner: Top Right Banner (ডানপাশের ওপরের ব্যানার)
 * - 3rd Banner: 2nd Top Right Banner (ডানপাশের ২য় ওপরের ব্যানার)
 * 
 * @var ?array $banner
 * @var bool $isEdit
 * @var int $targetSlot
 */
use App\Core\View;
use App\Core\Session;

$isEdit = !empty($isEdit) && !empty($banner);
$bannerId = $isEdit ? (int) $banner['id'] : 0;
$actionUrl = $isEdit ? "/admin/banners/{$bannerId}" : "/admin/banners";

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

$detectedSlot = (int) ($targetSlot ?? 0);
if ($detectedSlot === 0 && $positionVal === 'homepage' && in_array($sortOrderVal, [1, 2, 3], true)) {
    $detectedSlot = $sortOrderVal;
}

$slotInfo = [
    1 => [
        'badge' => '🌟 1st Banner',
        'title' => '1st Banner: Homepage Big Banner (হোমপেজের মূল বড় ব্যানার)',
        'desc' => 'Displays as the left large flagship hero banner on the homepage. Recommended image size: 1600 × 800px (or 1920 × 900px).',
        'color' => '#1D4ED8',
        'bg' => '#EFF6FF',
        'border' => '#BFDBFE',
    ],
    2 => [
        'badge' => '⚡ 2nd Banner',
        'title' => '2nd Banner: Top Right Banner (ডানপাশের ওপরের ব্যানার)',
        'desc' => 'Displays as the top right row 1 banner next to the big banner. Recommended image size: 1200 × 600px.',
        'color' => '#6D28D9',
        'bg' => '#FAF5FF',
        'border' => '#DDD6FE',
    ],
    3 => [
        'badge' => '🎯 3rd Banner',
        'title' => '3rd Banner: 2nd Top Right Banner (ডানপাশের ২য় ওপরের ব্যানার)',
        'desc' => 'Displays as the bottom right row 2 banner below the 2nd banner. Recommended image size: 1200 × 600px.',
        'color' => '#B45309',
        'bg' => '#FFFBEB',
        'border' => '#FDE68A',
    ],
];

$activeSlotConfig = $slotInfo[$detectedSlot] ?? null;

$heading = $isEdit 
    ? ($activeSlotConfig ? "Edit {$activeSlotConfig['badge']}: " . ($banner['title'] ?? '') : "Edit Banner: " . ($banner['title'] ?? ''))
    : ($activeSlotConfig ? "Create {$activeSlotConfig['badge']} — {$activeSlotConfig['title']}" : "Create New Banner");
?>

<div style="max-width: 1100px; margin: 0 auto; padding-bottom: 60px;">
    
    <!-- Top Breadcrumb & Header -->
    <div style="margin-bottom: 24px;">
        <a href="/admin/banners" style="color: #64748B; font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 10px; font-weight: 600;" onmouseover="this.style.color='#2563EB';" onmouseout="this.style.color='#64748B';">
            ← Back to Banners Management
        </a>
        <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
            <h1 style="font-size: 24px; font-weight: 800; color: #0F172A; margin: 0; letter-spacing: -0.025em;">
                <?= View::e($heading) ?>
            </h1>
            <?php if ($activeSlotConfig): ?>
                <span style="background: <?= $activeSlotConfig['bg'] ?>; color: <?= $activeSlotConfig['color'] ?>; border: 1.5px solid <?= $activeSlotConfig['border'] ?>; font-size: 12px; font-weight: 800; padding: 3px 10px; border-radius: 9999px;">
                    <?= $activeSlotConfig['badge'] ?>
                </span>
            <?php endif; ?>
        </div>
        <p style="font-size: 13.5px; color: #64748B; margin: 4px 0 0 0;">
            <?= $isEdit ? 'Update visual assets, headline copy, responsive media, and destination link.' : 'Design and publish a new storefront banner with optimized desktop and mobile layouts.' ?>
        </p>
    </div>

    <!-- Prominent Slot Notification Callout (If editing 1st, 2nd, or 3rd banner) -->
    <div id="slotCalloutBox" style="background: <?= $activeSlotConfig ? $activeSlotConfig['bg'] : '#F8FAFC' ?>; border: 1.5px solid <?= $activeSlotConfig ? $activeSlotConfig['border'] : '#E2E8F0' ?>; border-radius: 12px; padding: 16px 20px; margin-bottom: 24px; display: flex; align-items: flex-start; gap: 14px;">
        <span style="font-size: 24px; line-height: 1;">💡</span>
        <div style="flex: 1;">
            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                <strong id="calloutTitle" style="font-size: 14px; color: <?= $activeSlotConfig ? $activeSlotConfig['color'] : '#0F172A' ?>;">
                    <?= $activeSlotConfig ? $activeSlotConfig['title'] : 'Homepage Banner Slot Configuration' ?>
                </strong>
            </div>
            <p id="calloutDesc" style="font-size: 13px; color: #475569; margin: 0; line-height: 1.45;">
                <?= $activeSlotConfig ? $activeSlotConfig['desc'] : 'Select a slot below to bind this banner directly to the Homepage 3-Banner Bento Showcase (1st, 2nd, or 3rd banner).' ?>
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
    <form method="POST" action="<?= $actionUrl ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="homepage_slot" id="inputHomepageSlot" value="<?= $detectedSlot ?>">

        <!-- Slot Assignment Picker -->
        <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 14px; padding: 20px; margin-bottom: 24px; box-shadow: 0 1px 3px rgba(15,23,42,0.03);">
            <label style="display: block; font-size: 13px; font-weight: 700; color: #0F172A; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.04em;">
                Choose Homepage Slot (হোমপেজ ব্যানারের স্থান নির্ধারণ করুন):
            </label>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 12px;">
                <!-- Slot 1 -->
                <label id="slotCard1" onclick="selectSlot(1)" style="border: <?= $detectedSlot === 1 ? '2px solid #2563EB' : '1px solid #E2E8F0' ?>; background: <?= $detectedSlot === 1 ? '#EFF6FF' : '#FFFFFF' ?>; border-radius: 10px; padding: 12px 16px; cursor: pointer; transition: all 0.15s ease;">
                    <input type="radio" name="slot_choice" value="1" <?= $detectedSlot === 1 ? 'checked' : '' ?> style="display: none;">
                    <div style="font-weight: 800; font-size: 13.5px; color: #1D4ED8; margin-bottom: 2px;">
                        🌟 1st Banner
                    </div>
                    <div style="font-size: 12px; font-weight: 600; color: #0F172A;">
                        Homepage Big Banner (বড় ব্যানার)
                    </div>
                    <div style="font-size: 11px; color: #64748B; margin-top: 4px;">
                        Left Hero &bull; 1600 &times; 800px
                    </div>
                </label>

                <!-- Slot 2 -->
                <label id="slotCard2" onclick="selectSlot(2)" style="border: <?= $detectedSlot === 2 ? '2px solid #7C3AED' : '1px solid #E2E8F0' ?>; background: <?= $detectedSlot === 2 ? '#FAF5FF' : '#FFFFFF' ?>; border-radius: 10px; padding: 12px 16px; cursor: pointer; transition: all 0.15s ease;">
                    <input type="radio" name="slot_choice" value="2" <?= $detectedSlot === 2 ? 'checked' : '' ?> style="display: none;">
                    <div style="font-weight: 800; font-size: 13.5px; color: #6D28D9; margin-bottom: 2px;">
                        ⚡ 2nd Banner
                    </div>
                    <div style="font-size: 12px; font-weight: 600; color: #0F172A;">
                        Top Right Banner (ওপরের ব্যানার)
                    </div>
                    <div style="font-size: 11px; color: #64748B; margin-top: 4px;">
                        Row 1 &bull; 1200 &times; 600px
                    </div>
                </label>

                <!-- Slot 3 -->
                <label id="slotCard3" onclick="selectSlot(3)" style="border: <?= $detectedSlot === 3 ? '2px solid #D97706' : '1px solid #E2E8F0' ?>; background: <?= $detectedSlot === 3 ? '#FFFBEB' : '#FFFFFF' ?>; border-radius: 10px; padding: 12px 16px; cursor: pointer; transition: all 0.15s ease;">
                    <input type="radio" name="slot_choice" value="3" <?= $detectedSlot === 3 ? 'checked' : '' ?> style="display: none;">
                    <div style="font-weight: 800; font-size: 13.5px; color: #B45309; margin-bottom: 2px;">
                        🎯 3rd Banner
                    </div>
                    <div style="font-size: 12px; font-weight: 600; color: #0F172A;">
                        2nd Top Right Banner (নিচের ব্যানার)
                    </div>
                    <div style="font-size: 11px; color: #64748B; margin-top: 4px;">
                        Row 2 &bull; 1200 &times; 600px
                    </div>
                </label>

                <!-- Custom / Other -->
                <label id="slotCard0" onclick="selectSlot(0)" style="border: <?= $detectedSlot === 0 ? '2px solid #64748B' : '1px solid #E2E8F0' ?>; background: <?= $detectedSlot === 0 ? '#F8FAFC' : '#FFFFFF' ?>; border-radius: 10px; padding: 12px 16px; cursor: pointer; transition: all 0.15s ease;">
                    <input type="radio" name="slot_choice" value="0" <?= $detectedSlot === 0 ? 'checked' : '' ?> style="display: none;">
                    <div style="font-weight: 800; font-size: 13.5px; color: #475569; margin-bottom: 2px;">
                        ⚙️ Other Banner
                    </div>
                    <div style="font-size: 12px; font-weight: 600; color: #0F172A;">
                        Custom / General Slide
                    </div>
                    <div style="font-size: 11px; color: #64748B; margin-top: 4px;">
                        Custom placement
                    </div>
                </label>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px; align-items: start;">
            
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
                            Headline / Title (ব্যানার শিরোনাম) <span style="color: #EF4444;">*</span>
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
                            Subtitle / Tagline (উপ-শিরোনাম)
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
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div>
                            <label for="cta_text" style="display: block; font-size: 13px; font-weight: 700; color: #0F172A; margin-bottom: 6px;">
                                Button CTA Text (বাটন টেক্সট)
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
                                Button CTA Link (বাটন লিংক)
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
                        <span>🖼️</span> Visual Assets &amp; Responsive Media
                    </h2>
                    <p style="font-size: 12.5px; color: #64748B; margin: 0 0 20px 0;">
                        Support art-directed responsive imagery. Desktop displays wide aspect ratios while mobile uses dedicated framing.
                    </p>

                    <!-- Desktop Banner Image -->
                    <div style="margin-bottom: 24px; padding-bottom: 20px; border-bottom: 1px solid #F1F5F9;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                            <label for="desktop_image" style="font-size: 13px; font-weight: 700; color: #0F172A;">
                                Desktop Banner Image (ডেস্কটপ ছবি) <span style="color: #EF4444;">*</span>
                            </label>
                            <span id="formDimGuide" style="font-size: 11.5px; color: #2563EB; font-weight: 600;">
                                <?= $detectedSlot === 1 ? 'Recommended: 1600 × 800px (Wide Hero)' : 'Recommended: 1200 × 600px' ?>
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
                        <div id="deskPreviewContainer" style="width: 100%; height: 160px; border-radius: 10px; overflow: hidden; background: #0B0E14; border: 1px dashed #CBD5E1; display: flex; align-items: center; justify-content: center; position: relative;">
                            <img id="deskPreviewImg" 
                                 src="<?= View::e($desktopVal) ?>" 
                                 alt="Desktop Preview" 
                                 style="width: 100%; height: 100%; object-fit: cover; <?= empty($desktopVal) ? 'display: none;' : '' ?>">
                            <span id="deskPreviewPlaceholder" style="font-size: 12px; color: #94A3B8; <?= !empty($desktopVal) ? 'display: none;' : '' ?>">
                                🖥️ Desktop Banner Image Preview
                            </span>
                        </div>
                    </div>

                    <!-- Mobile Banner Image (Art Directed) -->
                    <div>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                            <label for="mobile_image" style="font-size: 13px; font-weight: 700; color: #0F172A;">
                                Mobile Banner Image (ঐচ্ছিক মোবাইল ছবি)
                            </label>
                            <span style="font-size: 11px; color: #64748B;">Recommended: 768 &times; 500px (Optional fallback to desktop)</span>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr; gap: 10px; margin-bottom: 10px;">
                            <input 
                                type="text" 
                                id="mobile_image" 
                                name="mobile_image" 
                                placeholder="Enter mobile image URL or upload below..." 
                                value="<?= View::e($mobileVal) ?>"
                                style="width: 100%; padding: 10px 14px; background: #F8FAFC; border: 1px solid #CBD5E1; border-radius: 8px; color: #0F172A; font-size: 13px; outline: none;"
                                oninput="updateMobPreview(this.value)"
                            >
                            
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <span style="font-size: 12px; color: #64748B;">Or upload mobile file:</span>
                                <input 
                                    type="file" 
                                    name="mobile_image_file" 
                                    accept="image/*"
                                    onchange="previewFormFile(this, 'mobPreviewImg', 'mobPreviewPlaceholder')"
                                    style="font-size: 12px; color: #475569;"
                                >
                            </div>
                        </div>

                        <!-- Mobile Preview -->
                        <div id="mobPreviewContainer" style="width: 240px; height: 140px; border-radius: 8px; overflow: hidden; background: #0B0E14; border: 1px dashed #CBD5E1; display: flex; align-items: center; justify-content: center; position: relative;">
                            <img id="mobPreviewImg" 
                                 src="<?= View::e($mobileVal) ?>" 
                                 alt="Mobile Preview" 
                                 style="width: 100%; height: 100%; object-fit: cover; <?= empty($mobileVal) ? 'display: none;' : '' ?>">
                            <span id="mobPreviewPlaceholder" style="font-size: 12px; color: #94A3B8; <?= !empty($mobileVal) ? 'display: none;' : '' ?>">
                                📱 Mobile Preview (768x500)
                            </span>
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
                            Status (স্ট্যাটাস) <span style="color: #EF4444;">*</span>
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
                        <span>📅</span> Schedule Window (ঐচ্ছিক)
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
                    <button type="submit" style="width: 100%; background: #2563EB; color: #FFFFFF; border: none; padding: 12px; border-radius: 8px; font-size: 14px; font-weight: 700; cursor: pointer; margin-bottom: 10px; box-shadow: 0 2px 6px rgba(37,99,235,0.25);">
                        <?= $isEdit ? 'Save Changes (সংরক্ষণ করুন)' : 'Create Banner (ব্যানার তৈরি করুন)' ?>
                    </button>
                    <a href="/admin/banners" style="display: block; width: 100%; text-align: center; background: #F8FAFC; color: #475569; border: 1px solid #CBD5E1; padding: 10px; border-radius: 8px; font-size: 13px; text-decoration: none; font-weight: 600;">
                        Cancel
                    </a>
                </div>

            </div>
        </div>
    </form>
</div>

<script>
const slotConfigs = {
    1: {
        title: '1st Banner: Homepage Big Banner (হোমপেজের মূল বড় ব্যানার)',
        desc: 'Displays as the left large flagship hero banner on the homepage. Recommended image size: 1600 × 800px (or 1920 × 900px).',
        dim: 'Recommended: 1600 × 800px (Wide Hero)',
        color: '#1D4ED8',
        bg: '#EFF6FF',
        border: '#BFDBFE'
    },
    2: {
        title: '2nd Banner: Top Right Banner (ডানপাশের ওপরের ব্যানার)',
        desc: 'Displays as the top right row 1 banner next to the big banner. Recommended image size: 1200 × 600px.',
        dim: 'Recommended: 1200 × 600px (Top Right)',
        color: '#6D28D9',
        bg: '#FAF5FF',
        border: '#DDD6FE'
    },
    3: {
        title: '3rd Banner: 2nd Top Right Banner (ডানপাশের ২য় ওপরের ব্যানার)',
        desc: 'Displays as the bottom right row 2 banner below the 2nd banner. Recommended image size: 1200 × 600px.',
        dim: 'Recommended: 1200 × 600px (2nd Top Right)',
        color: '#B45309',
        bg: '#FFFBEB',
        border: '#FDE68A'
    },
    0: {
        title: 'Custom / General Promotional Banner',
        desc: 'Custom slider or promotional graphic.',
        dim: 'Recommended: 1920 × 600px',
        color: '#0F172A',
        bg: '#F8FAFC',
        border: '#E2E8F0'
    }
};

function selectSlot(slot) {
    const s = parseInt(slot, 10);
    document.getElementById('inputHomepageSlot').value = s;

    // Update Radio cards
    [0, 1, 2, 3].forEach(idx => {
        const card = document.getElementById(`slotCard${idx}`);
        const radio = document.querySelector(`input[name="slot_choice"][value="${idx}"]`);
        if (card && radio) {
            if (idx === s) {
                radio.checked = true;
                const cfg = slotConfigs[idx];
                card.style.border = `2px solid ${cfg.color}`;
                card.style.background = cfg.bg;
            } else {
                radio.checked = false;
                card.style.border = '1px solid #E2E8F0';
                card.style.background = '#FFFFFF';
            }
        }
    });

    const cfg = slotConfigs[s] || slotConfigs[0];
    
    // Update callout box
    const callout = document.getElementById('slotCalloutBox');
    if (callout) {
        callout.style.background = cfg.bg;
        callout.style.borderColor = cfg.border;
        document.getElementById('calloutTitle').textContent = cfg.title;
        document.getElementById('calloutTitle').style.color = cfg.color;
        document.getElementById('calloutDesc').textContent = cfg.desc;
    }

    // Update dimension guide
    const dimGuide = document.getElementById('formDimGuide');
    if (dimGuide) {
        dimGuide.textContent = cfg.dim;
    }

    // Auto-update sort order & position
    if (s >= 1 && s <= 3) {
        document.getElementById('sort_order').value = s;
        document.getElementById('position').value = 'homepage';
    }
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
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
