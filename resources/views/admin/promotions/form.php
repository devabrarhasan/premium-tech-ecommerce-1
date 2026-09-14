<?php
/**
 * Admin Promotion Create/Edit Form View (PRD Section 95 & 96, Worklog Step 35)
 * 
 * @var ?array $promotion
 * @var array $products
 * @var int[] $selectedProductIds
 * @var string $mode
 */
$isEdit = ($mode === 'edit') && !empty($promotion);
$promoId = $isEdit ? (int) $promotion['id'] : 0;
$actionUrl = $isEdit ? "/admin/promotions/{$promoId}" : "/admin/promotions";
$heading = $isEdit ? "Edit Campaign: " . ($promotion['name'] ?? '') : "Create Promotional Campaign";
$subheading = $isEdit 
    ? "Update campaign schedule, banners, discount percentages, and assigned products." 
    : "Launch a new marketing campaign, promotional banner event, or flash sale.";

$nameVal = $promotion['name'] ?? '';
$slugVal = $promotion['slug'] ?? '';
$descVal = $promotion['description'] ?? '';
$bannerVal = $promotion['banner_image'] ?? '';
$discountTypeVal = $promotion['discount_type'] ?? 'percentage';
$discountVal = isset($promotion['discount_value']) ? (float) $promotion['discount_value'] : '';
$startDateVal = !empty($promotion['start_date']) ? date('Y-m-d\TH:i', strtotime((string) $promotion['start_date'])) : date('Y-m-d\TH:i');
$endDateVal = !empty($promotion['end_date']) ? date('Y-m-d\TH:i', strtotime((string) $promotion['end_date'])) : date('Y-m-d\TH:i', strtotime('+7 days'));
$isFlashSaleVal = !empty($promotion['is_flash_sale']) ? 1 : 0;
$statusVal = $promotion['status'] ?? 'active';

$selectedSet = array_flip($selectedProductIds ?? []);
?>

<div style="max-width: 1100px; margin: 0 auto;">
    <!-- Top Navigation Header -->
    <div style="margin-bottom: 24px;">
        <a href="/admin/promotions" style="color: var(--admin-muted); font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 8px;">
            ← Back to Promotions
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
            <!-- Left Column: Core Campaign Settings -->
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <!-- Card 1: Basic Information -->
                <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 24px;">
                    <h2 style="font-size: 15px; font-weight: 600; color: #FFF; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                        <span>🏷️</span> Campaign Details
                    </h2>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label for="name" style="display: block; font-size: 13px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                                Campaign Name <span style="color: #EF4444;">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="name" 
                                name="name" 
                                required 
                                placeholder="e.g. Ultra Tech Flash Sale, Summer Savings" 
                                value="<?= \App\Core\View::e($nameVal) ?>"
                                style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px;"
                                oninput="generateSlug(this.value)"
                            >
                        </div>

                        <div>
                            <label for="slug" style="display: block; font-size: 13px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                                Campaign Slug <span style="color: #EF4444;">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="slug" 
                                name="slug" 
                                required 
                                placeholder="e.g. ultra-tech-flash-sale" 
                                value="<?= \App\Core\View::e($slugVal) ?>"
                                style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px; font-family: monospace;"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="description" style="display: block; font-size: 13px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                            Campaign Description / Terms
                        </label>
                        <textarea 
                            id="description" 
                            name="description" 
                            rows="3" 
                            placeholder="Optional marketing description, campaign highlights, or customer disclaimer..." 
                            style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px; resize: vertical;"
                        ><?= \App\Core\View::e($descVal) ?></textarea>
                    </div>
                </div>

                <!-- Card 2: Discount & Timing -->
                <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 24px;">
                    <h2 style="font-size: 15px; font-weight: 600; color: #FFF; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                        <span>💰</span> Discount &amp; Schedule
                    </h2>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label for="discount_type" style="display: block; font-size: 13px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                                Discount Type <span style="color: #EF4444;">*</span>
                            </label>
                            <select 
                                id="discount_type" 
                                name="discount_type" 
                                style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px;"
                                onchange="updateDiscountLabel(this.value)"
                            >
                                <option value="percentage" <?= $discountTypeVal === 'percentage' ? 'selected' : '' ?>>Percentage (%)</option>
                                <option value="fixed" <?= $discountTypeVal === 'fixed' ? 'selected' : '' ?>>Fixed Amount ($)</option>
                            </select>
                        </div>

                        <div>
                            <label for="discount_value" id="discount_val_label" style="display: block; font-size: 13px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                                Discount Value <?= $discountTypeVal === 'percentage' ? '(%)' : '($)' ?> <span style="color: #EF4444;">*</span>
                            </label>
                            <input 
                                type="number" 
                                step="0.01" 
                                min="0" 
                                id="discount_value" 
                                name="discount_value" 
                                required 
                                placeholder="e.g. 15.00" 
                                value="<?= \App\Core\View::e((string) $discountVal) ?>"
                                style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px;"
                            >
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div>
                            <label for="start_date" style="display: block; font-size: 13px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                                Start Date &amp; Time <span style="color: #EF4444;">*</span>
                            </label>
                            <input 
                                type="datetime-local" 
                                id="start_date" 
                                name="start_date" 
                                required 
                                value="<?= \App\Core\View::e($startDateVal) ?>"
                                style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px;"
                            >
                        </div>

                        <div>
                            <label for="end_date" style="display: block; font-size: 13px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                                End Date &amp; Time <span style="color: #EF4444;">*</span>
                            </label>
                            <input 
                                type="datetime-local" 
                                id="end_date" 
                                name="end_date" 
                                required 
                                value="<?= \App\Core\View::e($endDateVal) ?>"
                                style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px;"
                            >
                        </div>
                    </div>
                </div>

                <!-- Card 3: Assigned Products -->
                <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 24px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 10px;">
                        <div>
                            <h2 style="font-size: 15px; font-weight: 600; color: #FFF; margin: 0; display: flex; align-items: center; gap: 8px;">
                                <span>📦</span> Assigned Products
                            </h2>
                            <p style="font-size: 12px; color: var(--admin-muted); margin: 2px 0 0 0;">Select which catalog products participate in this campaign discount.</p>
                        </div>
                        <div style="display: flex; gap: 8px;">
                            <button type="button" onclick="selectAllProducts(true)" style="background: rgba(255,255,255,0.06); border: 1px solid var(--admin-border); color: #FFF; padding: 5px 10px; border-radius: 6px; font-size: 11px; cursor: pointer;">
                                Select All
                            </button>
                            <button type="button" onclick="selectAllProducts(false)" style="background: rgba(255,255,255,0.06); border: 1px solid var(--admin-border); color: #FFF; padding: 5px 10px; border-radius: 6px; font-size: 11px; cursor: pointer;">
                                Deselect All
                            </button>
                        </div>
                    </div>

                    <!-- Search within products -->
                    <div style="margin-bottom: 12px;">
                        <input 
                            type="text" 
                            id="productSearchInput" 
                            placeholder="Filter product list by name, SKU..." 
                            oninput="filterProductCards(this.value)"
                            style="width: 100%; padding: 8px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 6px; color: #FFF; font-size: 12px;"
                        >
                    </div>

                    <!-- Product Checklist Grid -->
                    <div style="max-height: 380px; overflow-y: auto; border: 1px solid var(--admin-border); border-radius: 8px; background: #0A0D12; padding: 10px; display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 8px;">
                        <?php if (empty($products)): ?>
                            <div style="padding: 24px; text-align: center; color: var(--admin-muted); font-size: 12px;">
                                No active products in catalog.
                            </div>
                        <?php else: ?>
                            <?php foreach ($products as $prod): ?>
                                <?php 
                                    $pId = (int) $prod['id'];
                                    $isChecked = isset($selectedSet[$pId]);
                                ?>
                                <label class="product-item-card" data-search="<?= strtolower(\App\Core\View::e($prod['name'] . ' ' . $prod['sku'])) ?>" style="display: flex; align-items: center; gap: 10px; padding: 8px 10px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 6px; cursor: pointer; transition: border-color 0.15s;">
                                    <input 
                                        type="checkbox" 
                                        name="product_ids[]" 
                                        value="<?= $pId ?>" 
                                        <?= $isChecked ? 'checked' : '' ?>
                                        style="accent-color: var(--admin-accent); cursor: pointer;"
                                    >
                                    <?php if (!empty($prod['thumbnail'])): ?>
                                        <div style="width: 32px; height: 32px; border-radius: 4px; overflow: hidden; background: #000; flex-shrink: 0;">
                                            <img src="<?= \App\Core\View::e($prod['thumbnail']) ?>" alt="" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.style.display='none'">
                                        </div>
                                    <?php endif; ?>
                                    <div style="flex: 1; min-width: 0;">
                                        <div style="font-size: 12px; font-weight: 600; color: #FFF; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                            <?= \App\Core\View::e($prod['name']) ?>
                                        </div>
                                        <div style="font-size: 11px; color: var(--admin-muted); display: flex; gap: 8px;">
                                            <span>SKU: <?= \App\Core\View::e($prod['sku']) ?></span>
                                            <span>$<?= number_format((float) $prod['price'], 2) ?></span>
                                        </div>
                                    </div>
                                </label>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Right Column: Sidebar Media & Campaign Toggles -->
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <!-- Card: Status & Flash Sale Settings -->
                <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 24px;">
                    <h3 style="font-size: 14px; font-weight: 600; color: #FFF; margin-bottom: 14px;">
                        Campaign Status
                    </h3>

                    <div style="margin-bottom: 16px;">
                        <label for="status" style="display: block; font-size: 12px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                            Active Switch
                        </label>
                        <select 
                            id="status" 
                            name="status" 
                            style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px;"
                        >
                            <option value="active" <?= $statusVal === 'active' ? 'selected' : '' ?>>Active (Follows Schedule)</option>
                            <option value="inactive" <?= $statusVal === 'inactive' ? 'selected' : '' ?>>Inactive (Paused / Disabled)</option>
                        </select>
                    </div>

                    <!-- Flash Sale Checkbox (PRD Section 96) -->
                    <div style="padding: 14px; background: rgba(245, 158, 11, 0.08); border: 1px solid rgba(245, 158, 11, 0.25); border-radius: 8px;">
                        <label style="display: flex; align-items: flex-start; gap: 10px; cursor: pointer;">
                            <input 
                                type="checkbox" 
                                name="is_flash_sale" 
                                value="1" 
                                <?= $isFlashSaleVal ? 'checked' : '' ?>
                                style="accent-color: #F59E0B; margin-top: 3px; cursor: pointer;"
                            >
                            <div>
                                <strong style="font-size: 13px; color: #FBBF24; display: block;">⚡ Flash Sale Mode</strong>
                                <span style="font-size: 11px; color: var(--admin-muted); display: block; margin-top: 2px;">
                                    Enables urgency countdown timer badge and featured banner placement on storefront.
                                </span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Card: Campaign Banner Media -->
                <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 24px;">
                    <h3 style="font-size: 14px; font-weight: 600; color: #FFF; margin-bottom: 14px;">
                        Campaign Banner
                    </h3>

                    <div style="margin-bottom: 16px;">
                        <label for="banner_image" style="display: block; font-size: 12px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                            Banner Image URL
                        </label>
                        <input 
                            type="text" 
                            id="banner_image" 
                            name="banner_image" 
                            placeholder="https://... or /assets/images/..." 
                            value="<?= \App\Core\View::e($bannerVal) ?>"
                            style="width: 100%; padding: 8px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 6px; color: #FFF; font-size: 12px;"
                            onchange="previewBanner(this.value)"
                        >
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label for="banner_file" style="display: block; font-size: 12px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                            Or Upload Banner Image
                        </label>
                        <input 
                            type="file" 
                            id="banner_file" 
                            name="banner_file" 
                            accept="image/*"
                            style="width: 100%; font-size: 12px; color: var(--admin-muted);"
                            onchange="previewUploadedBanner(this)"
                        >
                    </div>

                    <!-- Banner Preview Box -->
                    <div id="bannerPreviewContainer" style="width: 100%; height: 120px; border-radius: 8px; border: 1px dashed var(--admin-border); background: #0E1117; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                        <?php if (!empty($bannerVal)): ?>
                            <img id="bannerImg" src="<?= \App\Core\View::e($bannerVal) ?>" alt="Banner Preview" style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <span id="bannerPlaceholder" style="font-size: 12px; color: var(--admin-muted);">No banner specified</span>
                            <img id="bannerImg" src="" alt="Banner Preview" style="display: none; width: 100%; height: 100%; object-fit: cover;">
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <button type="submit" style="width: 100%; background: var(--admin-accent); color: #FFF; padding: 12px; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; transition: background 0.15s;">
                        <?= $isEdit ? 'Update Promotion' : 'Publish Promotion' ?>
                    </button>
                    <a href="/admin/promotions" style="width: 100%; text-align: center; background: rgba(255, 255, 255, 0.05); color: var(--admin-muted); padding: 10px; border-radius: 8px; font-size: 13px; text-decoration: none; border: 1px solid var(--admin-border);">
                        Cancel
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function generateSlug(text) {
    <?php if (!$isEdit): ?>
    const slugInput = document.getElementById('slug');
    if (slugInput) {
        slugInput.value = text.toLowerCase()
            .trim()
            .replace(/[^\w\s-]/g, '')
            .replace(/[\s_-]+/g, '-')
            .replace(/^-+|-+$/g, '');
    }
    <?php endif; ?>
}

function updateDiscountLabel(type) {
    const label = document.getElementById('discount_val_label');
    if (label) {
        label.innerHTML = type === 'percentage' 
            ? 'Discount Value (%) <span style="color: #EF4444;">*</span>' 
            : 'Discount Value ($) <span style="color: #EF4444;">*</span>';
    }
}

function selectAllProducts(checked) {
    const checkboxes = document.querySelectorAll('input[name="product_ids[]"]');
    checkboxes.forEach(cb => cb.checked = checked);
}

function filterProductCards(query) {
    const q = query.toLowerCase().trim();
    const cards = document.querySelectorAll('.product-item-card');
    cards.forEach(card => {
        const search = card.getAttribute('data-search') || '';
        card.style.display = search.includes(q) ? 'flex' : 'none';
    });
}

function previewBanner(url) {
    const img = document.getElementById('bannerImg');
    const ph = document.getElementById('bannerPlaceholder');
    if (url && url.trim() !== '') {
        img.src = url;
        img.style.display = 'block';
        if (ph) ph.style.display = 'none';
    } else {
        img.style.display = 'none';
        if (ph) ph.style.display = 'inline';
    }
}

function previewUploadedBanner(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = document.getElementById('bannerImg');
            const ph = document.getElementById('bannerPlaceholder');
            img.src = e.target.result;
            img.style.display = 'block';
            if (ph) ph.style.display = 'none';
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
