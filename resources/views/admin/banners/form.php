<?php
/**
 * Admin Banner Create/Edit Form View (PRD Section 98, Step 37)
 * 
 * @var ?array $banner
 * @var bool $isEdit
 */
$isEdit = !empty($isEdit) && !empty($banner);
$bannerId = $isEdit ? (int) $banner['id'] : 0;
$actionUrl = $isEdit ? "/admin/banners/{$bannerId}" : "/admin/banners";
$heading = $isEdit ? "Edit Banner: " . ($banner['title'] ?? '') : "Create New Banner";
$subheading = $isEdit 
    ? "Update banner visual assets, call-to-action button, responsive media, and scheduling." 
    : "Design a new high-conversion hero slide or promotional banner with art-directed mobile sizing.";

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
?>

<div style="max-width: 1100px; margin: 0 auto;">
    <!-- Top Navigation Header -->
    <div style="margin-bottom: 24px;">
        <a href="/admin/banners" style="color: var(--admin-muted); font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 8px;">
            ← Back to Banners
        </a>
        <h1 style="font-size: 22px; font-weight: 700; color: #FFF;"><?= \App\Core\View::e($heading) ?></h1>
        <p style="font-size: 13px; color: var(--admin-muted);"><?= \App\Core\View::e($subheading) ?></p>
    </div>

    <!-- Flash Alerts -->
    <?php if ($flashError = \App\Core\Session::getFlash('error')): ?>
        <div style="background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.3); color: #F87171; padding: 12px 16px; border-radius: 8px; font-size: 13px; margin-bottom: 20px;">
            ⚠️ <?= \App\Core\View::e($flashError) ?>
        </div>
    <?php endif; ?>

    <!-- Form Container -->
    <form method="POST" action="<?= $actionUrl ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px; align-items: start;">
            <!-- Left Column: Content & Visual Media -->
            <div style="display: flex; flex-direction: column; gap: 20px;">
                
                <!-- Card 1: Text Content & CTA -->
                <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 24px;">
                    <h2 style="font-size: 15px; font-weight: 600; color: #FFF; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                        <span>✍️</span> Banner Headline &amp; Call To Action
                    </h2>

                    <div style="margin-bottom: 16px;">
                        <label for="title" style="display: block; font-size: 13px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                            Headline / Title <span style="color: #EF4444;">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="title" 
                            name="title" 
                            required 
                            placeholder="e.g. Next-Gen Computing Architecture" 
                            value="<?= \App\Core\View::e($titleVal) ?>"
                            style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 14px; font-weight: 500;"
                        >
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label for="subtitle" style="display: block; font-size: 13px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                            Subtitle / Tagline
                        </label>
                        <textarea 
                            id="subtitle" 
                            name="subtitle" 
                            rows="2" 
                            placeholder="e.g. Precision engineered enterprise workstations with liquid cooling..." 
                            style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px; resize: vertical;"
                        ><?= \App\Core\View::e($subtitleVal) ?></textarea>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div>
                            <label for="cta_text" style="display: block; font-size: 13px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                                Button CTA Text
                            </label>
                            <input 
                                type="text" 
                                id="cta_text" 
                                name="cta_text" 
                                placeholder="e.g. Configure Spec, Shop Now" 
                                value="<?= \App\Core\View::e($ctaTextVal) ?>"
                                style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px;"
                            >
                        </div>

                        <div>
                            <label for="cta_link" style="display: block; font-size: 13px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                                Button CTA Link Destination
                            </label>
                            <input 
                                type="text" 
                                id="cta_link" 
                                name="cta_link" 
                                placeholder="e.g. /shop, /product/flagship-laptop" 
                                value="<?= \App\Core\View::e($ctaLinkVal) ?>"
                                style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px;"
                            >
                        </div>
                    </div>
                </div>

                <!-- Card 2: Visual Media Assets & Art Direction -->
                <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 24px;">
                    <h2 style="font-size: 15px; font-weight: 600; color: #FFF; margin-bottom: 8px; display: flex; align-items: center; gap: 8px;">
                        <span>🖼️</span> Visual Assets &amp; Responsive Media (PRD Section 98)
                    </h2>
                    <p style="font-size: 12px; color: var(--admin-muted); margin-bottom: 20px;">
                        Support art-directed responsive imagery using HTML5 <code>&lt;picture&gt;</code> tags. Desktop uses wide aspect ratios while mobile uses tailored vertical/square framing.
                    </p>

                    <!-- Desktop Banner Image -->
                    <div style="margin-bottom: 24px; padding-bottom: 20px; border-bottom: 1px solid rgba(255,255,255,0.06);">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                            <label for="desktop_image" style="font-size: 13px; font-weight: 600; color: #FFF;">
                                Desktop Banner Image <span style="color: #EF4444;">*</span>
                            </label>
                            <span style="font-size: 11px; color: var(--admin-muted);">Recommended: 1920 &times; 600px (or 16:9 widescreen)</span>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr; gap: 10px; margin-bottom: 10px;">
                            <input 
                                type="text" 
                                id="desktop_image" 
                                name="desktop_image" 
                                <?= !$isEdit ? 'required' : '' ?>
                                placeholder="/assets/images/banners/hero-desktop.webp or https://..." 
                                value="<?= \App\Core\View::e($desktopVal) ?>"
                                style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px;"
                                oninput="updateDeskPreview(this.value)"
                            >
                            
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <span style="font-size: 12px; color: var(--admin-muted);">Or upload direct file:</span>
                                <input 
                                    type="file" 
                                    name="desktop_image_file" 
                                    accept="image/*"
                                    style="font-size: 12px; color: var(--admin-muted);"
                                >
                            </div>
                        </div>

                        <!-- Desktop Preview -->
                        <div id="deskPreviewContainer" style="width: 100%; height: 140px; border-radius: 8px; overflow: hidden; background: #080B10; border: 1px dashed var(--admin-border); display: flex; align-items: center; justify-content: center; position: relative;">
                            <img id="deskPreviewImg" 
                                 src="<?= \App\Core\View::e($desktopVal) ?>" 
                                 alt="Desktop Preview" 
                                 style="width: 100%; height: 100%; object-fit: cover; <?= empty($desktopVal) ? 'display: none;' : '' ?>">
                            <span id="deskPreviewPlaceholder" style="font-size: 12px; color: var(--admin-muted); <?= !empty($desktopVal) ? 'display: none;' : '' ?>">
                                🖥️ Desktop Banner Preview (1920x600)
                            </span>
                        </div>
                    </div>

                    <!-- Mobile Banner Image (Art Directed) -->
                    <div>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                            <label for="mobile_image" style="font-size: 13px; font-weight: 600; color: #FFF;">
                                Mobile Banner Image (Art Directed)
                            </label>
                            <span style="font-size: 11px; color: var(--admin-muted);">Recommended: 768 &times; 500px (Optional fallback to desktop)</span>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr; gap: 10px; margin-bottom: 10px;">
                            <input 
                                type="text" 
                                id="mobile_image" 
                                name="mobile_image" 
                                placeholder="/assets/images/banners/hero-mobile.webp or https://..." 
                                value="<?= \App\Core\View::e($mobileVal) ?>"
                                style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px;"
                                oninput="updateMobPreview(this.value)"
                            >
                            
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <span style="font-size: 12px; color: var(--admin-muted);">Or upload mobile file:</span>
                                <input 
                                    type="file" 
                                    name="mobile_image_file" 
                                    accept="image/*"
                                    style="font-size: 12px; color: var(--admin-muted);"
                                >
                            </div>
                        </div>

                        <!-- Mobile Preview -->
                        <div id="mobPreviewContainer" style="width: 220px; height: 130px; border-radius: 8px; overflow: hidden; background: #080B10; border: 1px dashed var(--admin-border); display: flex; align-items: center; justify-content: center; position: relative;">
                            <img id="mobPreviewImg" 
                                 src="<?= \App\Core\View::e($mobileVal) ?>" 
                                 alt="Mobile Preview" 
                                 style="width: 100%; height: 100%; object-fit: cover; <?= empty($mobileVal) ? 'display: none;' : '' ?>">
                            <span id="mobPreviewPlaceholder" style="font-size: 12px; color: var(--admin-muted); <?= !empty($mobileVal) ? 'display: none;' : '' ?>">
                                📱 Mobile Preview (768x500)
                            </span>
                        </div>
                    </div>

                </div>

            </div>

            <!-- Right Column: Settings & Scheduling -->
            <div style="display: flex; flex-direction: column; gap: 20px;">
                
                <!-- Card 3: Publishing Controls -->
                <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 24px;">
                    <h2 style="font-size: 15px; font-weight: 600; color: #FFF; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                        <span>⚙️</span> Publishing Settings
                    </h2>

                    <!-- Status -->
                    <div style="margin-bottom: 16px;">
                        <label for="status" style="display: block; font-size: 13px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                            Status <span style="color: #EF4444;">*</span>
                        </label>
                        <select 
                            id="status" 
                            name="status" 
                            style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px;"
                        >
                            <option value="active" <?= $statusVal === 'active' ? 'selected' : '' ?>>Active (Visible per schedule)</option>
                            <option value="inactive" <?= $statusVal === 'inactive' ? 'selected' : '' ?>>Inactive (Hidden)</option>
                        </select>
                    </div>

                    <!-- Position -->
                    <div style="margin-bottom: 16px;">
                        <label for="position" style="display: block; font-size: 13px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                            Position / Placement
                        </label>
                        <select 
                            id="position" 
                            name="position" 
                            style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px;"
                        >
                            <option value="homepage" <?= $positionVal === 'homepage' ? 'selected' : '' ?>>Homepage Hero Carousel</option>
                            <option value="category" <?= $positionVal === 'category' ? 'selected' : '' ?>>Category Banner</option>
                            <option value="promo" <?= $positionVal === 'promo' ? 'selected' : '' ?>>Promotional Strip</option>
                        </select>
                    </div>

                    <!-- Sort Order -->
                    <div>
                        <label for="sort_order" style="display: block; font-size: 13px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                            Sequence / Sort Priority
                        </label>
                        <input 
                            type="number" 
                            id="sort_order" 
                            name="sort_order" 
                            value="<?= $sortOrderVal ?>" 
                            min="0"
                            style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px;"
                        >
                        <p style="font-size: 11px; color: var(--admin-muted); margin-top: 4px;">Lower values display first (1 before 2).</p>
                    </div>
                </div>

                <!-- Card 4: Scheduling Window -->
                <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 24px;">
                    <h2 style="font-size: 15px; font-weight: 600; color: #FFF; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                        <span>📅</span> Automated Schedule Window
                    </h2>

                    <!-- Start Date -->
                    <div style="margin-bottom: 16px;">
                        <label for="start_date" style="display: block; font-size: 13px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                            Start Date &amp; Time
                        </label>
                        <input 
                            type="datetime-local" 
                            id="start_date" 
                            name="start_date" 
                            value="<?= $startDateVal ?>"
                            style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px;"
                        >
                    </div>

                    <!-- End Date -->
                    <div style="margin-bottom: 16px;">
                        <label for="end_date" style="display: block; font-size: 13px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                            End Date &amp; Time
                        </label>
                        <input 
                            type="datetime-local" 
                            id="end_date" 
                            name="end_date" 
                            value="<?= $endDateVal ?>"
                            style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px;"
                        >
                    </div>

                    <p style="font-size: 11px; color: var(--admin-muted); line-height: 1.4;">
                        💡 Leave dates empty if banner should run continuously without expiration.
                    </p>
                </div>

                <!-- Card 5: Action Buttons -->
                <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 20px;">
                    <button type="submit" style="width: 100%; background: var(--admin-accent); color: #FFF; border: none; padding: 12px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; margin-bottom: 12px;">
                        <?= $isEdit ? 'Save Changes' : 'Create Banner' ?>
                    </button>
                    <a href="/admin/banners" style="display: block; width: 100%; text-align: center; background: transparent; color: var(--admin-muted); border: 1px solid var(--admin-border); padding: 10px; border-radius: 8px; font-size: 13px; text-decoration: none;">
                        Cancel
                    </a>
                </div>

            </div>
        </div>
    </form>
</div>

<script>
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
</script>
