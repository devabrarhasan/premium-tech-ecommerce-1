<?php
    $isEdit = ($mode ?? 'create') === 'edit' && !empty($product);
    $actionUrl = $isEdit ? "/admin/products/{$product->id}" : "/admin/products";
    $pageHeading = $isEdit ? "Edit Product: " . \App\Core\View::e($product->name) : "Add New Tech Product";

    // Map existing specifications for easy lookup: [field_id => value]
    $specMap = [];
    if (!empty($specifications)) {
        foreach ($specifications as $s) {
            $specMap[(int) $s->field_id] = $s->value;
        }
    }
?>

<div style="max-width: 1200px; margin: 0 auto; padding-bottom: 60px;">
    <!-- Page Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <a href="/admin/products" style="background: var(--admin-surface); border: 1px solid var(--admin-border); color: #FFF; width: 36px; height: 36px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; font-size: 14px;">
                &larr;
            </a>
            <div>
                <h1 style="font-size: 22px; font-weight: 700; color: #FFF;"><?= $pageHeading ?></h1>
                <p style="font-size: 13px; color: var(--admin-muted);">Configure catalog data, specifications, pricing, gallery, and variants</p>
            </div>
        </div>
        <div style="display: flex; gap: 10px; align-items: center;">
            <a href="/admin/products" style="background: var(--admin-surface); border: 1px solid var(--admin-border); color: #FFF; padding: 9px 16px; border-radius: 8px; font-size: 13px; text-decoration: none; font-weight: 500;">
                Cancel
            </a>
            <button type="submit" form="product-form" style="background: var(--admin-accent); color: #FFF; border: none; padding: 9px 20px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; transition: background 0.15s;" onmouseover="this.style.background='var(--admin-accent-hover)'" onmouseout="this.style.background='var(--admin-accent)'">
                <?= $isEdit ? 'Update Product' : 'Create Product' ?>
            </button>
        </div>
    </div>

    <!-- Commercial Limit Warning Banner if Reached -->
    <?php if (!$isEdit && !empty($limitStatus['is_limit_reached'])): ?>
        <div style="background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.3); color: #F87171; padding: 14px 18px; border-radius: 10px; font-size: 13px; margin-bottom: 24px; display: flex; align-items: center; gap: 10px;">
            <span style="font-size: 18px;">⚠️</span>
            <div>
                <strong>Commercial Catalog Cap Reached (50 / 50 Products).</strong>
                <div>This package is strictly capped at 50 active products. You must archive an existing product before creating a new active product.</div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Flash Alerts -->
    <?php if ($flashError = \App\Core\Session::getFlash('error')): ?>
        <div style="background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.3); color: #F87171; padding: 12px 16px; border-radius: 8px; font-size: 13px; margin-bottom: 24px; display: flex; align-items: center; gap: 8px;">
            <span>⚠️</span> <?= \App\Core\View::e($flashError) ?>
        </div>
    <?php endif; ?>

    <form id="product-form" method="POST" action="<?= $actionUrl ?>">
        <?= csrf_field() ?>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px; align-items: start;">
            <!-- Left Column: Main Content -->
            <div style="display: flex; flex-direction: column; gap: 24px;">

                <!-- 1. Basic Information -->
                <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 24px;">
                    <h3 style="font-size: 15px; font-weight: 600; color: #FFF; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                        <span>📋</span> Basic Information
                    </h3>
                    
                    <div style="display: flex; flex-direction: column; gap: 16px;">
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                                Product Name <span style="color: #EF4444;">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="product-name"
                                name="name" 
                                required 
                                value="<?= \App\Core\View::e($product->name ?? '') ?>" 
                                placeholder="e.g. MacBook Pro 16-inch M3 Max" 
                                style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 14px;"
                            >
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                            <div>
                                <label style="display: block; font-size: 12px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                                    SKU (Stock Keeping Unit) <span style="color: #EF4444;">*</span>
                                </label>
                                <div style="display: flex; gap: 8px;">
                                    <input 
                                        type="text" 
                                        id="product-sku"
                                        name="sku" 
                                        required 
                                        value="<?= \App\Core\View::e($product->sku ?? ($suggestedSku ?? '')) ?>" 
                                        placeholder="TECH-XXXXXX" 
                                        style="flex: 1; padding: 9px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px; font-family: monospace;"
                                    >
                                    <button 
                                        type="button" 
                                        onclick="generateRandomSku()"
                                        style="background: var(--admin-surface); border: 1px solid var(--admin-border); color: #60A5FA; padding: 0 12px; border-radius: 8px; font-size: 11px; font-weight: 600; cursor: pointer;"
                                    >
                                        Auto
                                    </button>
                                </div>
                            </div>

                            <div>
                                <label style="display: block; font-size: 12px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                                    URL Slug
                                </label>
                                <input 
                                    type="text" 
                                    id="product-slug"
                                    name="slug" 
                                    value="<?= \App\Core\View::e($product->slug ?? '') ?>" 
                                    placeholder="macbook-pro-16-m3-max" 
                                    style="width: 100%; padding: 9px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px;"
                                >
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                            <div>
                                <label style="display: block; font-size: 12px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                                    Category
                                </label>
                                <select 
                                    id="product-category"
                                    name="category_id" 
                                    onchange="loadCategorySpecifications(this.value)"
                                    style="width: 100%; padding: 9px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px;"
                                >
                                    <option value="">-- Select Category --</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= $cat->id ?>" <?= (!empty($product->category_id) && $product->category_id == $cat->id) ? 'selected' : '' ?>>
                                            <?= \App\Core\View::e($cat->name) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div>
                                <label style="display: block; font-size: 12px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                                    Brand
                                </label>
                                <select 
                                    name="brand_id" 
                                    style="width: 100%; padding: 9px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px;"
                                >
                                    <option value="">-- Select Brand --</option>
                                    <?php foreach ($brands as $brand): ?>
                                        <option value="<?= $brand->id ?>" <?= (!empty($product->brand_id) && $product->brand_id == $brand->id) ? 'selected' : '' ?>>
                                            <?= \App\Core\View::e($brand->name) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. Pricing & Commercial Calculation -->
                <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 24px;">
                    <h3 style="font-size: 15px; font-weight: 600; color: #FFF; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                        <span>💰</span> Pricing &amp; Discounts
                    </h3>

                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; align-items: center;">
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                                Regular Price ($) <span style="color: #EF4444;">*</span>
                            </label>
                            <input 
                                type="number" 
                                step="0.01" 
                                min="0" 
                                id="product-price"
                                name="price" 
                                required 
                                value="<?= \App\Core\View::e($product->price ?? '') ?>" 
                                placeholder="999.00" 
                                oninput="calculateDiscount()"
                                style="width: 100%; padding: 9px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 14px; font-weight: 600;"
                            >
                        </div>

                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                                Sale Price ($) <span style="font-size: 11px; color: var(--admin-muted);">(Optional)</span>
                            </label>
                            <input 
                                type="number" 
                                step="0.01" 
                                min="0" 
                                id="product-sale-price"
                                name="sale_price" 
                                value="<?= \App\Core\View::e($product->sale_price ?? '') ?>" 
                                placeholder="899.00" 
                                oninput="calculateDiscount()"
                                style="width: 100%; padding: 9px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 14px;"
                            >
                        </div>

                        <div style="padding: 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; text-align: center;">
                            <div style="font-size: 11px; color: var(--admin-muted); text-transform: uppercase;">Discount Badge</div>
                            <div id="discount-badge" style="font-size: 15px; font-weight: 700; color: #10B981; margin-top: 2px;">
                                <?= $isEdit && $product->hasDiscount() ? '-' . $product->discountPercent() . '%' : 'No Discount' ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. Descriptions & Warranty -->
                <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 24px;">
                    <h3 style="font-size: 15px; font-weight: 600; color: #FFF; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                        <span>📝</span> Descriptions &amp; Warranty
                    </h3>

                    <div style="display: flex; flex-direction: column; gap: 16px;">
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                                Short Summary Description (Max 500 chars)
                            </label>
                            <textarea 
                                name="short_description" 
                                rows="2" 
                                placeholder="Key highlights, target audience, standout flagship features..." 
                                style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px; resize: vertical;"
                            ><?= \App\Core\View::e($product->short_description ?? '') ?></textarea>
                        </div>

                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                                Detailed Description &amp; Marketing Story
                            </label>
                            <textarea 
                                name="description" 
                                rows="6" 
                                placeholder="Full editorial review, engineering breakdown, specs deep-dive..." 
                                style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px; resize: vertical; line-height: 1.5;"
                            ><?= \App\Core\View::e($product->description ?? '') ?></textarea>
                        </div>

                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                                Warranty Period
                            </label>
                            <input 
                                type="text" 
                                name="warranty" 
                                value="<?= \App\Core\View::e($product->warranty ?? '1 Year Official Manufacturer Warranty') ?>" 
                                placeholder="e.g. 2 Years International AppleCare" 
                                style="width: 100%; padding: 9px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px;"
                            >
                        </div>
                    </div>
                </div>

                <!-- 4. Media & Gallery Images -->
                <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 24px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                        <h3 style="font-size: 15px; font-weight: 600; color: #FFF; display: flex; align-items: center; gap: 8px; margin: 0;">
                            <span>🖼️</span> Product Gallery &amp; Images
                        </h3>
                        <button 
                            type="button" 
                            onclick="addImageRow()" 
                            style="background: #0E1117; border: 1px solid var(--admin-border); color: #60A5FA; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer;"
                        >
                            + Add Gallery Image
                        </button>
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-size: 12px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                            Main Thumbnail Image URL
                        </label>
                        <input 
                            type="text" 
                            name="thumbnail" 
                            value="<?= \App\Core\View::e($product->thumbnail ?? '') ?>" 
                            placeholder="https://images.unsplash.com/... or /uploads/products/macbook.jpg" 
                            style="width: 100%; padding: 9px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px;"
                        >
                    </div>

                    <div id="gallery-container" style="display: flex; flex-direction: column; gap: 10px;">
                        <?php if (!empty($images)): ?>
                            <?php foreach ($images as $idx => $img): ?>
                                <div class="gallery-row" style="display: flex; gap: 8px; align-items: center;">
                                    <input 
                                        type="text" 
                                        name="images[]" 
                                        value="<?= \App\Core\View::e($img->image_path) ?>" 
                                        placeholder="Gallery Image URL..." 
                                        style="flex: 1; padding: 8px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 6px; color: #FFF; font-size: 13px;"
                                    >
                                    <button 
                                        type="button" 
                                        onclick="this.parentElement.remove()" 
                                        style="background: #0E1117; border: 1px solid var(--admin-border); color: #EF4444; padding: 8px 12px; border-radius: 6px; font-size: 12px; cursor: pointer;"
                                    >
                                        Remove
                                    </button>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- 5. Dynamic Specifications (Auto-loaded via category) -->
                <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 24px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                        <h3 style="font-size: 15px; font-weight: 600; color: #FFF; display: flex; align-items: center; gap: 8px; margin: 0;">
                            <span>⚙️</span> Dynamic Technical Specifications
                        </h3>
                        <span id="spec-status" style="font-size: 11px; color: var(--admin-muted);">
                            Template mapped to selected category
                        </span>
                    </div>

                    <div id="specifications-wrapper">
                        <?php if (!empty($categoryTemplate)): ?>
                            <?php foreach ($categoryTemplate as $grp): ?>
                                <div style="margin-bottom: 20px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; padding: 16px;">
                                    <div style="font-size: 13px; font-weight: 700; color: #60A5FA; margin-bottom: 12px; text-transform: uppercase; letter-spacing: 0.05em;">
                                        <?= \App\Core\View::e($grp['name']) ?>
                                    </div>
                                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                                        <?php foreach ($grp['fields'] as $fld): ?>
                                            <div>
                                                <label style="display: block; font-size: 12px; color: #C9D1D9; margin-bottom: 4px;">
                                                    <?= \App\Core\View::e($fld['name']) ?>
                                                    <?php if (!empty($fld['unit'])): ?>
                                                        <span style="color: var(--admin-muted);">(<?= \App\Core\View::e($fld['unit']) ?>)</span>
                                                    <?php endif; ?>
                                                </label>
                                                <?php $val = $specMap[$fld['id']] ?? ''; ?>
                                                <?php if ($fld['field_type'] === 'select' && !empty($fld['options'])): ?>
                                                    <?php $opts = array_filter(array_map('trim', explode(',', $fld['options']))); ?>
                                                    <select name="specifications[<?= $fld['id'] ?>]" style="width: 100%; padding: 8px 12px; background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 6px; color: #FFF; font-size: 13px;">
                                                        <option value="">-- Choose Option --</option>
                                                        <?php foreach ($opts as $opt): ?>
                                                            <option value="<?= \App\Core\View::e($opt) ?>" <?= $val === $opt ? 'selected' : '' ?>>
                                                                <?= \App\Core\View::e($opt) ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                <?php elseif ($fld['field_type'] === 'number'): ?>
                                                    <input 
                                                        type="number" 
                                                        step="any" 
                                                        name="specifications[<?= $fld['id'] ?>]" 
                                                        value="<?= \App\Core\View::e($val) ?>" 
                                                        style="width: 100%; padding: 8px 12px; background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 6px; color: #FFF; font-size: 13px;"
                                                    >
                                                <?php else: ?>
                                                    <input 
                                                        type="text" 
                                                        name="specifications[<?= $fld['id'] ?>]" 
                                                        value="<?= \App\Core\View::e($val) ?>" 
                                                        placeholder="Enter <?= \App\Core\View::e($fld['name']) ?>..." 
                                                        style="width: 100%; padding: 8px 12px; background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 6px; color: #FFF; font-size: 13px;"
                                                    >
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div style="padding: 24px; text-align: center; color: var(--admin-muted); font-size: 13px;">
                                Select a category above to load its structured specification groups and fields.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- 6. Product Variants Table -->
                <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 24px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                        <div>
                            <h3 style="font-size: 15px; font-weight: 600; color: #FFF; display: flex; align-items: center; gap: 8px; margin: 0;">
                                <span>🔀</span> Product Variants
                            </h3>
                            <p style="font-size: 12px; color: var(--admin-muted); margin-top: 2px;">
                                Configurations such as RAM, Storage, Colorway, or Screen Size
                            </p>
                        </div>
                        <button 
                            type="button" 
                            onclick="addVariantRow()" 
                            style="background: #0E1117; border: 1px solid var(--admin-border); color: #60A5FA; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer;"
                        >
                            + Add Variant
                        </button>
                    </div>

                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse; font-size: 12px; text-align: left;">
                            <thead>
                                <tr style="background: #0E1117; border-bottom: 1px solid var(--admin-border); color: var(--admin-muted); font-size: 11px; text-transform: uppercase;">
                                    <th style="padding: 8px 10px;">Variant Name</th>
                                    <th style="padding: 8px 10px;">SKU</th>
                                    <th style="padding: 8px 10px;">Price ($)</th>
                                    <th style="padding: 8px 10px;">Sale ($)</th>
                                    <th style="padding: 8px 10px;">Stock</th>
                                    <th style="padding: 8px 10px; text-align: center;">Status</th>
                                    <th style="padding: 8px 10px; text-align: right;">Action</th>
                                </tr>
                            </thead>
                            <tbody id="variants-tbody">
                                <?php if (!empty($variants)): ?>
                                    <?php foreach ($variants as $vIdx => $variant): ?>
                                        <tr class="variant-row" style="border-bottom: 1px solid rgba(255,255,255,0.03);">
                                            <input type="hidden" name="variants[<?= $vIdx ?>][id]" value="<?= $variant->id ?>">
                                            <td style="padding: 8px 10px;">
                                                <input type="text" name="variants[<?= $vIdx ?>][name]" value="<?= \App\Core\View::e($variant->name) ?>" placeholder="e.g. 32GB / 1TB" required style="width: 100%; padding: 6px 8px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 4px; color: #FFF; font-size: 12px;">
                                            </td>
                                            <td style="padding: 8px 10px;">
                                                <input type="text" name="variants[<?= $vIdx ?>][sku]" value="<?= \App\Core\View::e($variant->sku) ?>" placeholder="VAR-SKU" style="width: 100%; padding: 6px 8px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 4px; color: #FFF; font-size: 12px; font-family: monospace;">
                                            </td>
                                            <td style="padding: 8px 10px;">
                                                <input type="number" step="0.01" min="0" name="variants[<?= $vIdx ?>][price]" value="<?= \App\Core\View::e($variant->price) ?>" required style="width: 80px; padding: 6px 8px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 4px; color: #FFF; font-size: 12px;">
                                            </td>
                                            <td style="padding: 8px 10px;">
                                                <input type="number" step="0.01" min="0" name="variants[<?= $vIdx ?>][sale_price]" value="<?= \App\Core\View::e($variant->sale_price ?? '') ?>" style="width: 80px; padding: 6px 8px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 4px; color: #FFF; font-size: 12px;">
                                            </td>
                                            <td style="padding: 8px 10px;">
                                                <input type="number" min="0" name="variants[<?= $vIdx ?>][stock]" value="<?= (int)$variant->stock ?>" style="width: 60px; padding: 6px 8px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 4px; color: #FFF; font-size: 12px;">
                                            </td>
                                            <td style="padding: 8px 10px; text-align: center;">
                                                <select name="variants[<?= $vIdx ?>][status]" style="padding: 6px 8px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 4px; color: #FFF; font-size: 11px;">
                                                    <option value="active" <?= $variant->status === 'active' ? 'selected' : '' ?>>Active</option>
                                                    <option value="inactive" <?= $variant->status === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                                </select>
                                            </td>
                                            <td style="padding: 8px 10px; text-align: right;">
                                                <button type="button" onclick="this.closest('tr').remove()" style="background: none; border: none; color: #EF4444; font-size: 14px; cursor: pointer;">✕</button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- 7. SEO Metadata -->
                <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 24px;">
                    <h3 style="font-size: 15px; font-weight: 600; color: #FFF; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                        <span>🔍</span> Search Engine Optimization (SEO)
                    </h3>

                    <div style="display: flex; flex-direction: column; gap: 16px;">
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                                Meta Title (Browser &amp; Search Engine)
                            </label>
                            <input 
                                type="text" 
                                name="meta_title" 
                                value="<?= \App\Core\View::e($product->meta_title ?? '') ?>" 
                                placeholder="Flagship High Performance Laptop | TechStore" 
                                style="width: 100%; padding: 9px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px;"
                            >
                        </div>

                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                                Meta Description
                            </label>
                            <textarea 
                                name="meta_description" 
                                rows="2" 
                                placeholder="Buy with official warranty, same-day delivery, and lowest price guarantee..." 
                                style="width: 100%; padding: 9px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px; resize: vertical;"
                            ><?= \App\Core\View::e($product->meta_description ?? '') ?></textarea>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right Column: Sidebar Settings -->
            <div style="display: flex; flex-direction: column; gap: 24px;">

                <!-- Publishing & Visibility -->
                <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 24px;">
                    <h3 style="font-size: 14px; font-weight: 600; color: #FFF; margin-bottom: 16px;">
                        Publishing &amp; Status
                    </h3>

                    <div style="display: flex; flex-direction: column; gap: 16px;">
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                                Catalog Status
                            </label>
                            <select 
                                name="status" 
                                style="width: 100%; padding: 9px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px;"
                            >
                                <option value="published" <?= (!empty($product->status) && $product->status === 'published') ? 'selected' : '' ?>>Published (Live)</option>
                                <option value="draft" <?= (empty($product->status) || $product->status === 'draft') ? 'selected' : '' ?>>Draft (Unpublished)</option>
                                <option value="hidden" <?= (!empty($product->status) && $product->status === 'hidden') ? 'selected' : '' ?>>Hidden (Direct Link Only)</option>
                                <option value="out_of_stock" <?= (!empty($product->status) && $product->status === 'out_of_stock') ? 'selected' : '' ?>>Out of Stock</option>
                                <option value="archived" <?= (!empty($product->status) && $product->status === 'archived') ? 'selected' : '' ?>>Archived (Frees Cap)</option>
                            </select>
                        </div>

                        <div style="border-top: 1px solid var(--admin-border); padding-top: 14px; display: flex; flex-direction: column; gap: 12px;">
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 13px; color: #FFF;">
                                <input 
                                    type="checkbox" 
                                    name="is_featured" 
                                    value="1" 
                                    <?= !empty($product->is_featured) ? 'checked' : '' ?>
                                    style="accent-color: var(--admin-accent); width: 16px; height: 16px;"
                                >
                                Featured on Homepage
                            </label>

                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 13px; color: #FFF;">
                                <input 
                                    type="checkbox" 
                                    name="is_bestseller" 
                                    value="1" 
                                    <?= !empty($product->is_bestseller) ? 'checked' : '' ?>
                                    style="accent-color: var(--admin-accent); width: 16px; height: 16px;"
                                >
                                Bestseller Highlight
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Inventory Control -->
                <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 24px;">
                    <h3 style="font-size: 14px; font-weight: 600; color: #FFF; margin-bottom: 16px;">
                        Inventory Management
                    </h3>

                    <div style="display: flex; flex-direction: column; gap: 16px;">
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                                Total Stock In Hand
                            </label>
                            <input 
                                type="number" 
                                min="0" 
                                name="stock" 
                                value="<?= isset($product->stock) ? (int)$product->stock : 10 ?>" 
                                style="width: 100%; padding: 9px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 14px; font-weight: 600;"
                            >
                        </div>

                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                                Low Stock Alert Threshold
                            </label>
                            <input 
                                type="number" 
                                min="1" 
                                name="low_stock_threshold" 
                                value="<?= isset($product->low_stock_threshold) ? (int)$product->low_stock_threshold : 5 ?>" 
                                style="width: 100%; padding: 9px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px;"
                            >
                            <span style="font-size: 11px; color: var(--admin-muted); margin-top: 4px; display: block;">
                                Alerts trigger when stock drops below this number
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Commercial Tier Meter -->
                <div style="background: #0E1117; border: 1px solid var(--admin-border); border-radius: 12px; padding: 18px;">
                    <div style="font-size: 12px; font-weight: 700; color: #FFF; margin-bottom: 4px;">Commercial Package</div>
                    <div style="font-size: 11px; color: var(--admin-muted); margin-bottom: 12px;">
                        Active catalog: <?= $limitStatus['active_count'] ?? 0 ?> / <?= $limitStatus['limit'] ?? 50 ?> products
                    </div>
                    <div style="width: 100%; height: 6px; background: var(--admin-surface); border-radius: 9999px; overflow: hidden; margin-bottom: 8px;">
                        <div style="width: <?= min(100, $limitStatus['percentage'] ?? 0) ?>%; height: 100%; background: var(--admin-accent); border-radius: 9999px;"></div>
                    </div>
                    <div style="font-size: 11px; color: #60A5FA;">
                        <?= $limitStatus['remaining_slots'] ?? 50 ?> commercial slots remaining
                    </div>
                </div>

            </div>
        </div>
    </form>
</div>

<script>
    // Live discount calculator
    function calculateDiscount() {
        const priceInput = document.getElementById('product-price');
        const salePriceInput = document.getElementById('product-sale-price');
        const badge = document.getElementById('discount-badge');

        const price = parseFloat(priceInput.value) || 0;
        const salePrice = parseFloat(salePriceInput.value) || 0;

        if (salePrice > 0 && salePrice < price) {
            const pct = Math.round(((price - salePrice) / price) * 100);
            badge.innerText = '-' + pct + '% (' + (price - salePrice).toFixed(2) + ' OFF)';
            badge.style.color = '#10B981';
        } else {
            badge.innerText = 'No Discount';
            badge.style.color = 'var(--admin-muted)';
        }
    }

    // Auto-generate SKU
    function generateRandomSku() {
        const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        let code = '';
        for (let i = 0; i < 6; i++) {
            code += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        document.getElementById('product-sku').value = 'TECH-' + code;
    }

    // Slug auto-generation on product name input (only if slug is empty)
    const nameInput = document.getElementById('product-name');
    const slugInput = document.getElementById('product-slug');
    if (nameInput && slugInput) {
        nameInput.addEventListener('blur', function() {
            if (!slugInput.value.trim() && nameInput.value.trim()) {
                slugInput.value = nameInput.value.toLowerCase()
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/^-+|-+$/g, '');
            }
        });
    }

    // Dynamic gallery row adder
    function addImageRow() {
        const container = document.getElementById('gallery-container');
        const row = document.createElement('div');
        row.className = 'gallery-row';
        row.style.cssText = 'display: flex; gap: 8px; align-items: center;';
        row.innerHTML = `
            <input 
                type="text" 
                name="images[]" 
                placeholder="Gallery Image URL..." 
                style="flex: 1; padding: 8px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 6px; color: #FFF; font-size: 13px;"
            >
            <button 
                type="button" 
                onclick="this.parentElement.remove()" 
                style="background: #0E1117; border: 1px solid var(--admin-border); color: #EF4444; padding: 8px 12px; border-radius: 6px; font-size: 12px; cursor: pointer;"
            >
                Remove
            </button>
        `;
        container.appendChild(row);
    }

    // Dynamic variant row adder
    let variantCounter = <?= !empty($variants) ? count($variants) : 0 ?>;
    function addVariantRow() {
        const tbody = document.getElementById('variants-tbody');
        const tr = document.createElement('tr');
        tr.className = 'variant-row';
        tr.style.cssText = 'border-bottom: 1px solid rgba(255,255,255,0.03);';
        
        const idx = variantCounter++;
        const defaultPrice = document.getElementById('product-price').value || '0.00';
        
        tr.innerHTML = `
            <td style="padding: 8px 10px;">
                <input type="text" name="variants[${idx}][name]" placeholder="e.g. 16GB / 512GB" required style="width: 100%; padding: 6px 8px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 4px; color: #FFF; font-size: 12px;">
            </td>
            <td style="padding: 8px 10px;">
                <input type="text" name="variants[${idx}][sku]" placeholder="VAR-SKU" style="width: 100%; padding: 6px 8px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 4px; color: #FFF; font-size: 12px; font-family: monospace;">
            </td>
            <td style="padding: 8px 10px;">
                <input type="number" step="0.01" min="0" name="variants[${idx}][price]" value="${defaultPrice}" required style="width: 80px; padding: 6px 8px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 4px; color: #FFF; font-size: 12px;">
            </td>
            <td style="padding: 8px 10px;">
                <input type="number" step="0.01" min="0" name="variants[${idx}][sale_price]" style="width: 80px; padding: 6px 8px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 4px; color: #FFF; font-size: 12px;">
            </td>
            <td style="padding: 8px 10px;">
                <input type="number" min="0" name="variants[${idx}][stock]" value="5" style="width: 60px; padding: 6px 8px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 4px; color: #FFF; font-size: 12px;">
            </td>
            <td style="padding: 8px 10px; text-align: center;">
                <select name="variants[${idx}][status]" style="padding: 6px 8px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 4px; color: #FFF; font-size: 11px;">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </td>
            <td style="padding: 8px 10px; text-align: right;">
                <button type="button" onclick="this.closest('tr').remove()" style="background: none; border: none; color: #EF4444; font-size: 14px; cursor: pointer;">✕</button>
            </td>
        `;
        tbody.appendChild(tr);
    }

    // Dynamic specification template loader when Category changes
    function loadCategorySpecifications(categoryId) {
        const wrapper = document.getElementById('specifications-wrapper');
        const statusEl = document.getElementById('spec-status');
        
        if (!categoryId) {
            wrapper.innerHTML = '<div style="padding: 24px; text-align: center; color: var(--admin-muted); font-size: 13px;">Select a category above to load its structured specification groups and fields.</div>';
            return;
        }

        statusEl.innerText = 'Loading specifications...';
        fetch('/admin/products/category-specs/' + categoryId)
            .then(res => res.json())
            .then(data => {
                statusEl.innerText = 'Template updated';
                if (!data.template || data.template.length === 0) {
                    wrapper.innerHTML = '<div style="padding: 24px; text-align: center; color: var(--admin-muted); font-size: 13px;">No specifications configured for this category yet. You can add them in Admin -> Specifications.</div>';
                    return;
                }

                let html = '';
                data.template.forEach(grp => {
                    html += `
                        <div style="margin-bottom: 20px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; padding: 16px;">
                            <div style="font-size: 13px; font-weight: 700; color: #60A5FA; margin-bottom: 12px; text-transform: uppercase; letter-spacing: 0.05em;">
                                ${escapeHtml(grp.name)}
                            </div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    `;

                    (grp.fields || []).forEach(fld => {
                        const unitLabel = fld.unit ? ` <span style="color: var(--admin-muted);">(${escapeHtml(fld.unit)})</span>` : '';
                        html += `
                            <div>
                                <label style="display: block; font-size: 12px; color: #C9D1D9; margin-bottom: 4px;">
                                    ${escapeHtml(fld.name)}${unitLabel}
                                </label>
                        `;

                        if (fld.field_type === 'select' && fld.options) {
                            const opts = fld.options.split(',').map(s => s.trim()).filter(Boolean);
                            html += `<select name="specifications[${fld.id}]" style="width: 100%; padding: 8px 12px; background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 6px; color: #FFF; font-size: 13px;"><option value="">-- Choose Option --</option>`;
                            opts.forEach(opt => {
                                html += `<option value="${escapeHtml(opt)}">${escapeHtml(opt)}</option>`;
                            });
                            html += `</select>`;
                        } else if (fld.field_type === 'number') {
                            html += `<input type="number" step="any" name="specifications[${fld.id}]" placeholder="Numeric value..." style="width: 100%; padding: 8px 12px; background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 6px; color: #FFF; font-size: 13px;">`;
                        } else {
                            html += `<input type="text" name="specifications[${fld.id}]" placeholder="Enter ${escapeHtml(fld.name)}..." style="width: 100%; padding: 8px 12px; background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 6px; color: #FFF; font-size: 13px;">`;
                        }

                        html += `</div>`;
                    });

                    html += `</div></div>`;
                });

                wrapper.innerHTML = html;
            })
            .catch(err => {
                statusEl.innerText = 'Failed to load template';
            });
    }

    function escapeHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }
</script>
