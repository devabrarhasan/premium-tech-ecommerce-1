<?php
/**
 * Admin Promotion Create/Edit Form View
 * Minimal, Clean, & Premium Nexora Admin Interface.
 * 
 * @var ?array $promotion
 * @var array $products
 * @var int[] $selectedProductIds
 * @var string $mode
 */

use App\Core\View;

$isEdit = ($mode === 'edit') && !empty($promotion);
$promoId = $isEdit ? (int) $promotion['id'] : 0;
$actionUrl = $isEdit ? url("/admin/promotions/{$promoId}") : url("/admin/promotions");
$heading = $isEdit ? "Edit Campaign: " . ($promotion['name'] ?? '') : "Create Promotional Campaign";
$subheading = $isEdit 
    ? "Update campaign schedule, discount percentages, and assigned products." 
    : "Launch a seasonal marketing event, promotional discount, or high-urgency flash sale.";

$nameVal = $promotion['name'] ?? '';
$slugVal = $promotion['slug'] ?? '';
$descVal = $promotion['description'] ?? '';
$discountTypeVal = $promotion['discount_type'] ?? 'percentage';
$discountVal = isset($promotion['discount_value']) ? (float) $promotion['discount_value'] : '';
$startDateVal = !empty($promotion['start_date']) ? date('Y-m-d\TH:i', strtotime((string) $promotion['start_date'])) : date('Y-m-d\TH:i');
$endDateVal = !empty($promotion['end_date']) ? date('Y-m-d\TH:i', strtotime((string) $promotion['end_date'])) : date('Y-m-d\TH:i', strtotime('+7 days'));
$alertBeforeEndVal = !empty($promotion['alert_before_end_at']) ? date('Y-m-d\TH:i', strtotime((string) $promotion['alert_before_end_at'])) : date('Y-m-d\TH:i', strtotime('+6 days'));
$isFlashSaleVal = !empty($promotion['is_flash_sale']) ? 1 : 0;
$statusVal = $promotion['status'] ?? 'active';

$selectedSet = array_flip($selectedProductIds ?? []);
?>

<div class="promo-form-page">

    <!-- Top Navigation Header -->
    <div class="form-header">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 12px;">
            <div>
                <a href="<?= url('/admin/promotions') ?>" class="btn-back btn-back-promo" onclick="event.preventDefault(); handlePromoFormLeave('<?= url('/admin/promotions') ?>');" data-tooltip="Back to Promotions Overview">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="19" y1="12" x2="5" y2="12"></line>
                        <polyline points="12 19 5 12 12 5"></polyline>
                    </svg>
                    <span>Back to Promotions</span>
                </a>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <h1 class="page-title"><?= View::e($heading) ?></h1>
                    <span id="top-dirty-status-badge" style="display: none; padding: 3px 10px; border-radius: 9999px; background: #FFFBEB; color: #D97706; font-size: 11.5px; font-weight: 700; border: 1px solid #FDE68A; align-items: center; gap: 5px;">
                        <span style="display: inline-block; width: 6px; height: 6px; border-radius: 50%; background: #F59E0B;"></span>
                        Unsaved Changes
                    </span>
                </div>
                <p class="page-subtitle"><?= View::e($subheading) ?></p>
            </div>
            <button type="button" class="btn-cancel btn-cancel-promo" onclick="handlePromoFormLeave('<?= url('/admin/promotions') ?>')" style="padding: 8px 18px; width: auto; height: 38px; cursor: pointer;">
                Cancel
            </button>
        </div>
    </div>

    <!-- Flash Alerts -->
    <?php if ($flashError = \App\Core\Session::getFlash('error')): ?>
        <div class="alert alert-danger">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <span><?= View::e($flashError) ?></span>
        </div>
    <?php endif; ?>

    <!-- Form Container -->
    <form id="promo-form" method="POST" action="<?= $actionUrl ?>" enctype="multipart/form-data" class="promo-form-grid">
        <?= csrf_field() ?>

        <!-- Left Column: Core Settings -->
        <div class="form-main-col">

            <!-- Card 1: Campaign Details -->
            <div class="form-card">
                <div class="card-head">
                    <h2 class="card-title">Campaign Details</h2>
                    <span class="card-desc">Basic information and search engine slug.</span>
                </div>

                <div class="card-body">
                    <div class="form-row-2">
                        <div class="form-group">
                            <label for="name" class="form-label">
                                Campaign Name <span class="req">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="name" 
                                name="name" 
                                required 
                                placeholder="e.g. Ultra Tech Flash Sale, Summer Savings" 
                                value="<?= View::e($nameVal) ?>"
                                class="form-input"
                                oninput="generateSlug(this.value)"
                            >
                        </div>

                        <div class="form-group">
                            <label for="slug" class="form-label">
                                Campaign Slug <span class="req">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="slug" 
                                name="slug" 
                                required 
                                placeholder="e.g. ultra-tech-flash-sale" 
                                value="<?= View::e($slugVal) ?>"
                                class="form-input font-mono"
                            >
                        </div>
                    </div>

                    <div class="form-group" style="margin-top: 14px;">
                        <label for="description" class="form-label">
                            Campaign Description / Terms
                        </label>
                        <textarea 
                            id="description" 
                            name="description" 
                            rows="3" 
                            placeholder="Optional marketing description, campaign highlights, or customer disclaimer..." 
                            class="form-textarea"
                        ><?= View::e($descVal) ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Card 2: Discount & Schedule -->
            <div class="form-card">
                <div class="card-head">
                    <h2 class="card-title">Discount &amp; Schedule</h2>
                    <span class="card-desc">Configure the promotion rate and exact campaign duration.</span>
                </div>

                <div class="card-body">
                    <div class="form-row-2">
                        <div class="form-group">
                            <label for="discount_type" class="form-label">
                                Discount Type <span class="req">*</span>
                            </label>
                            <select 
                                id="discount_type" 
                                name="discount_type" 
                                class="form-select"
                                onchange="updateDiscountLabel(this.value)"
                            >
                                <option value="percentage" <?= $discountTypeVal === 'percentage' ? 'selected' : '' ?>>Percentage (%)</option>
                                <option value="fixed" <?= $discountTypeVal === 'fixed' ? 'selected' : '' ?>>Fixed Amount ($)</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="discount_value" id="discount_val_label" class="form-label">
                                Discount Value <?= $discountTypeVal === 'percentage' ? '(%)' : '($)' ?> <span class="req">*</span>
                            </label>
                            <input 
                                type="number" 
                                step="0.01" 
                                min="0" 
                                id="discount_value" 
                                name="discount_value" 
                                required 
                                placeholder="e.g. 15.00" 
                                value="<?= View::e((string) $discountVal) ?>"
                                class="form-input"
                            >
                        </div>
                    </div>

                    <div class="form-row-2" style="margin-top: 14px;">
                        <div class="form-group">
                            <label for="start_date" class="form-label">
                                Start Date &amp; Time <span class="req">*</span>
                            </label>
                            <input 
                                type="datetime-local" 
                                id="start_date" 
                                name="start_date" 
                                required 
                                value="<?= View::e($startDateVal) ?>"
                                class="form-input"
                            >
                        </div>

                        <div class="form-group">
                            <label for="end_date" class="form-label">
                                End Date &amp; Time <span class="req">*</span>
                            </label>
                            <input 
                                type="datetime-local" 
                                id="end_date" 
                                name="end_date" 
                                required 
                                value="<?= View::e($endDateVal) ?>"
                                class="form-input"
                            >
                        </div>
                    </div>

                    <div class="form-group" style="margin-top: 14px;">
                        <label for="alert_before_end_at" class="form-label" style="display: flex; align-items: center; justify-content: space-between;">
                            <span>Ending Alert Notification Date &amp; Time <span class="req">*</span></span>
                            <span style="font-size: 11.5px; font-weight: 600; color: #EA580C;">Trigger alert before campaign ends</span>
                        </label>
                        <input 
                            type="datetime-local" 
                            id="alert_before_end_at" 
                            name="alert_before_end_at" 
                            required 
                            value="<?= View::e($alertBeforeEndVal) ?>"
                            class="form-input"
                        >
                        <span class="field-hint" style="font-size: 11.5px; color: #64748B; margin-top: 4px; display: block;">
                            Admin notification alert will automatically fire at this exact date &amp; time. Must be set strictly before the campaign End Date &amp; Time.
                        </span>
                    </div>
                </div>
            </div>

            <!-- Card 3: Assigned Products -->
            <div class="form-card">
                <div class="card-head between">
                    <div>
                        <h2 class="card-title">Assigned Products</h2>
                        <span class="card-desc">Select which catalog products participate in this campaign discount.</span>
                    </div>
                    <div class="btn-group-sm">
                        <button type="button" onclick="selectAllProducts(true)" class="btn-outline-sm">
                            Select All
                        </button>
                        <button type="button" onclick="selectAllProducts(false)" class="btn-outline-sm">
                            Deselect All
                        </button>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Search within products -->
                    <div class="product-filter-box">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                        <input 
                            type="text" 
                            id="productSearchInput" 
                            placeholder="Filter product list by name, SKU..." 
                            oninput="filterProductCards(this.value)"
                            class="filter-input"
                        >
                    </div>

                    <!-- Product Checklist Grid -->
                    <div class="products-checklist-grid">
                        <?php if (empty($products)): ?>
                            <div class="no-products-box">
                                No active products found in catalog.
                            </div>
                        <?php else: ?>
                            <?php foreach ($products as $prod): ?>
                                <?php 
                                    $pId = (int) $prod['id'];
                                    $isChecked = isset($selectedSet[$pId]);
                                ?>
                                <label class="product-check-card" data-search="<?= strtolower(View::e($prod['name'] . ' ' . $prod['sku'])) ?>">
                                    <input 
                                        type="checkbox" 
                                        name="product_ids[]" 
                                        value="<?= $pId ?>" 
                                        <?= $isChecked ? 'checked' : '' ?>
                                        class="prod-checkbox"
                                    >
                                    <div class="prod-thumb">
                                        <?php if (!empty($prod['thumbnail'])): ?>
                                            <img src="<?= View::e(asset($prod['thumbnail'])) ?>" alt="" class="thumb-img" onerror="this.onerror=null; this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='inline';">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
                                                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                                            </svg>
                                        <?php else: ?>
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                                            </svg>
                                        <?php endif; ?>
                                    </div>
                                    <div class="prod-info">
                                        <div class="prod-name">
                                            <?= View::e($prod['name']) ?>
                                        </div>
                                        <div class="prod-meta">
                                            <span>SKU: <?= View::e($prod['sku']) ?></span>
                                            <span>&bull;</span>
                                            <span class="prod-price">$<?= number_format((float) $prod['price'], 2) ?></span>
                                        </div>
                                    </div>
                                </label>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Sidebar Toggles & Media -->
        <div class="form-side-col">

            <!-- Card: Status & Flash Sale Mode -->
            <div class="form-card">
                <div class="card-head">
                    <h3 class="card-title">Campaign Status</h3>
                </div>

                <div class="card-body">
                    <div class="form-group" style="margin-bottom: 16px;">
                        <label for="status" class="form-label">
                            Status Switch
                        </label>
                        <select id="status" name="status" class="form-select">
                            <option value="active" <?= $statusVal === 'active' ? 'selected' : '' ?>>Active (Follows Schedule)</option>
                            <option value="inactive" <?= $statusVal === 'inactive' ? 'selected' : '' ?>>Inactive (Paused / Disabled)</option>
                        </select>
                    </div>

                    <!-- Flash Sale Mode Box -->
                    <div class="flash-sale-box">
                        <label class="flash-sale-label">
                            <input 
                                type="checkbox" 
                                name="is_flash_sale" 
                                value="1" 
                                <?= $isFlashSaleVal ? 'checked' : '' ?>
                                class="flash-checkbox"
                            >
                            <div>
                                <strong class="flash-title">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor">
                                        <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                                    </svg>
                                    <span>Flash Sale Mode</span>
                                </strong>
                                <span class="flash-sub">
                                    Enables countdown urgency timers and top flash sale placements on storefront.
                                </span>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Submit Action Card -->
            <div class="submit-card">
                <button type="submit" class="btn-submit">
                    <?= $isEdit ? 'Update Promotion' : 'Publish Promotion' ?>
                </button>
                <button type="button" class="btn-cancel btn-cancel-promo" onclick="handlePromoFormLeave('<?= url('/admin/promotions') ?>')" style="cursor: pointer;">
                    Cancel
                </button>
            </div>

        </div>
    </form>
</div>

<style>
/* Modern Nexora Admin Promotion Form Styles */
.promo-form-page {
    max-width: 1160px;
    margin: 0 auto;
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    color: #0F172A;
}

/* Header */
.form-header {
    margin-bottom: 22px;
}
.btn-back {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #64748B;
    font-size: 13px;
    font-weight: 500;
    text-decoration: none;
    margin-bottom: 8px;
    transition: color 0.15s;
}
.btn-back:hover {
    color: #EA580C;
}
.page-title {
    font-size: 22px;
    font-weight: 800;
    color: #0F172A;
    letter-spacing: -0.02em;
    margin: 0 0 4px 0;
}
.page-subtitle {
    font-size: 13px;
    color: #64748B;
    margin: 0;
}

/* Alerts */
.alert {
    padding: 12px 16px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 500;
    margin-bottom: 18px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.alert-danger {
    background: #FEF2F2;
    border: 1px solid #FECACA;
    color: #991B1B;
}

/* Form Layout Grid */
.promo-form-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 20px;
    align-items: start;
}
@media (max-width: 900px) {
    .promo-form-grid {
        grid-template-columns: 1fr;
    }
}

.form-main-col {
    display: flex;
    flex-direction: column;
    gap: 18px;
}
.form-side-col {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

/* Cards */
.form-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
}
.card-head {
    padding: 16px 20px;
    border-bottom: 1px solid #F1F5F9;
    background: #FAFAFA;
}
.card-head.between {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
}
.card-title {
    font-size: 14px;
    font-weight: 700;
    color: #0F172A;
    margin: 0;
}
.card-desc {
    font-size: 12px;
    color: #64748B;
    display: block;
    margin-top: 2px;
}
.card-body {
    padding: 20px;
}

/* Form Inputs */
.form-row-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}
@media (max-width: 600px) {
    .form-row-2 {
        grid-template-columns: 1fr;
    }
}
.form-group {
    display: flex;
    flex-direction: column;
}
.form-label {
    font-size: 12.5px;
    font-weight: 600;
    color: #334155;
    margin-bottom: 6px;
}
.req {
    color: #DC2626;
}
.form-input, .form-select, .form-textarea {
    width: 100%;
    padding: 8.5px 12px;
    border: 1px solid #E2E8F0;
    border-radius: 6px;
    font-size: 13px;
    color: #0F172A;
    background: #FFFFFF;
    outline: none;
    box-sizing: border-box;
    transition: border-color 0.15s, box-shadow 0.15s;
    font-family: inherit;
}
.form-input:focus, .form-select:focus, .form-textarea:focus {
    border-color: #EA580C;
    box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.08);
}
.font-mono {
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    background: #F8FAFC;
}
.text-xs {
    font-size: 12px;
}
.form-textarea {
    resize: vertical;
}
.form-file-input {
    font-size: 12px;
    color: #64748B;
}

/* Button Group SM */
.btn-group-sm {
    display: flex;
    gap: 6px;
}
.btn-outline-sm {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    color: #475569;
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.15s;
}
.btn-outline-sm:hover {
    background: #F1F5F9;
    color: #0F172A;
}

/* Product Filter Box */
.product-filter-box {
    position: relative;
    display: flex;
    align-items: center;
    margin-bottom: 12px;
}
.product-filter-box svg {
    position: absolute;
    left: 10px;
}
.filter-input {
    width: 100%;
    padding: 7px 12px 7px 32px;
    border: 1px solid #E2E8F0;
    border-radius: 6px;
    font-size: 12px;
    color: #0F172A;
    background: #FFFFFF;
    outline: none;
    transition: border-color 0.15s;
    box-sizing: border-box;
}
.filter-input:focus {
    border-color: #EA580C;
    box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.08);
}

/* Products Checklist Grid */
.products-checklist-grid {
    max-height: 380px;
    overflow-y: auto;
    border: 1px solid #E2E8F0;
    border-radius: 8px;
    background: #F8FAFC;
    padding: 8px;
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 8px;
}
.product-check-card {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 10px;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 6px;
    cursor: pointer;
    transition: border-color 0.15s, box-shadow 0.15s;
}
.product-check-card:hover {
    border-color: #CBD5E1;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
}
.prod-checkbox {
    accent-color: #EA580C;
    cursor: pointer;
    width: 15px;
    height: 15px;
}
.prod-thumb {
    width: 32px;
    height: 32px;
    border-radius: 4px;
    overflow: hidden;
    background: #F1F5F9;
    border: 1px solid #E2E8F0;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.thumb-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.prod-info {
    flex: 1;
    min-width: 0;
}
.prod-name {
    font-size: 12px;
    font-weight: 600;
    color: #0F172A;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.prod-meta {
    font-size: 11px;
    color: #64748B;
    display: flex;
    gap: 6px;
    align-items: center;
    margin-top: 1px;
}
.prod-price {
    font-weight: 600;
    color: #0F172A;
}
.no-products-box {
    grid-column: 1 / -1;
    padding: 24px;
    text-align: center;
    color: #64748B;
    font-size: 12px;
}

/* Flash Sale Mode Box */
.flash-sale-box {
    padding: 12px 14px;
    background: #FFFDF5;
    border: 1px solid #FDE68A;
    border-radius: 8px;
}
.flash-sale-label {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    cursor: pointer;
}
.flash-checkbox {
    accent-color: #D97706;
    margin-top: 3px;
    cursor: pointer;
    width: 15px;
    height: 15px;
}
.flash-title {
    font-size: 12.5px;
    color: #B45309;
    display: flex;
    align-items: center;
    gap: 5px;
}
.flash-sub {
    font-size: 11px;
    color: #64748B;
    display: block;
    margin-top: 2px;
    line-height: 1.35;
}

/* Banner Preview */
.banner-preview-box {
    width: 100%;
    height: 110px;
    border-radius: 8px;
    border: 1px dashed #CBD5E1;
    background: #F8FAFC;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}
.preview-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.preview-ph {
    font-size: 11.5px;
    color: #94A3B8;
}

/* Submit Actions */
.submit-card {
    display: flex;
    flex-direction: column;
    gap: 10px;
}
.btn-submit {
    width: 100%;
    background: #F97316;
    background: linear-gradient(135deg, #F97316 0%, #EA580C 100%);
    color: #FFFFFF;
    padding: 10px;
    border: none;
    border-radius: 8px;
    font-size: 13.5px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.15s ease;
    box-shadow: 0 4px 12px rgba(249, 115, 22, 0.28);
}
.btn-submit:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(249, 115, 22, 0.38);
}
.btn-cancel {
    width: 100%;
    text-align: center;
    background: #FFFFFF;
    color: #64748B;
    padding: 9px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    border: 1px solid #E2E8F0;
    box-sizing: border-box;
    transition: all 0.15s;
}
.btn-cancel:hover {
    background: #F8FAFC;
    color: #0F172A;
}

/* ==========================================================================
   Responsive Promotion Form Engine
   ========================================================================== */
@media (max-width: 768px) {
    .promo-form-page {
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
        padding: 4px 0 28px !important;
    }
    .form-header > div {
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 12px !important;
    }
    .page-title {
        font-size: 20px !important;
    }
    .page-subtitle {
        font-size: 12.5px !important;
        line-height: 1.45;
    }
    .form-header .btn-cancel {
        width: 100% !important;
        height: 42px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        box-sizing: border-box !important;
    }
    .promo-form-grid {
        grid-template-columns: 1fr !important;
        gap: 16px !important;
    }
    .card-head {
        padding: 14px 16px !important;
    }
    .card-body {
        padding: 16px 14px !important;
    }
    .form-row-2 {
        grid-template-columns: 1fr !important;
        gap: 12px !important;
    }
    .form-input, .form-select {
        height: 42px !important;
        box-sizing: border-box !important;
    }
    .products-checklist-grid {
        grid-template-columns: 1fr !important;
        max-height: 320px !important;
    }
    .product-check-card {
        min-height: 48px !important;
        padding: 10px !important;
    }
    .submit-card {
        gap: 10px !important;
    }
    .btn-submit, .submit-card .btn-cancel {
        height: 42px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        box-sizing: border-box !important;
    }
}

@media (max-width: 480px) {
    .page-title {
        font-size: 18px !important;
    }
    .card-body {
        padding: 14px 12px !important;
    }
    /* iOS input auto-zoom prevention */
    .form-input, .form-select, .form-textarea, .filter-input {
        font-size: 16px !important;
    }
}
</style>

<script>
function generateSlug(text) {
    <?php if (!$isEdit): ?>
    var slugInput = document.getElementById('slug');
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
    var label = document.getElementById('discount_val_label');
    if (label) {
        label.innerHTML = type === 'percentage' 
            ? 'Discount Value (%) <span class="req">*</span>' 
            : 'Discount Value ($) <span class="req">*</span>';
    }
}

function selectAllProducts(checked) {
    var checkboxes = document.querySelectorAll('input[name="product_ids[]"]');
    checkboxes.forEach(function(cb) { cb.checked = checked; });
}

function filterProductCards(query) {
    var q = query.toLowerCase().trim();
    var cards = document.querySelectorAll('.product-check-card');
    cards.forEach(function(card) {
        var search = card.getAttribute('data-search') || '';
        card.style.display = search.includes(q) ? 'flex' : 'none';
    });
}

document.addEventListener('DOMContentLoaded', function() {
    var promoForm = document.getElementById('promo-form') || document.querySelector('form');
    if (promoForm) {
        promoForm.addEventListener('submit', function(e) {
            var endInput = document.getElementById('end_date');
            var alertInput = document.getElementById('alert_before_end_at');
            if (endInput && alertInput && endInput.value && alertInput.value) {
                var endTime = new Date(endInput.value).getTime();
                var alertTime = new Date(alertInput.value).getTime();
                if (alertTime >= endTime) {
                    e.preventDefault();
                    alert('Error: The ending alert notification date & time must be strictly before the promotion End Date & Time.');
                    alertInput.focus();
                    return false;
                }
            }
        });
    }
});

// ----------------------------------------------------
// Unsaved Changes Tracking & Confirmation Modal Protection
// ----------------------------------------------------
var isPromoFormSubmitting = false;
var initialPromoSnapshot = null;
var isPromoEditMode = <?= $isEdit ? 'true' : 'false' ?>;
var promoBaseUrl = '<?= url('/admin/promotions') ?>';

function serializePromoFormState() {
    var form = document.getElementById('promo-form');
    if (!form) return '';

    var parts = [];
    var elements = form.querySelectorAll('input, select, textarea');
    elements.forEach(function(el) {
        if (!el.name || el.type === 'submit' || el.type === 'button') return;
        if (el.name === 'csrf_token' || el.name === '_csrf_token') return;

        if (el.type === 'checkbox' || el.type === 'radio') {
            if (el.checked) {
                parts.push(el.name + '=' + (el.value || '1'));
            } else {
                parts.push(el.name + '=0');
            }
        } else if (el.type === 'file') {
            parts.push(el.name + '=' + (el.files && el.files.length > 0 ? el.files[0].name : ''));
        } else {
            parts.push(el.name + '=' + encodeURIComponent(el.value || ''));
        }
    });

    return parts.sort().join('&');
}

function isPromoFormDirty() {
    if (typeof isPromoFormSubmitting !== 'undefined' && isPromoFormSubmitting) return false;
    if (!initialPromoSnapshot) return false;
    return serializePromoFormState() !== initialPromoSnapshot;
}

function updatePromoDirtyBadge() {
    if (!initialPromoSnapshot) return;
    var topBadge = document.getElementById('top-dirty-status-badge');
    var dirty = isPromoFormDirty();
    if (topBadge) topBadge.style.display = dirty ? 'inline-flex' : 'none';
}

function handlePromoFormLeave(targetUrl) {
    var destination = targetUrl || promoBaseUrl;
    if (!isPromoFormDirty()) {
        isPromoFormSubmitting = true;
        window.location.href = destination;
        return;
    }

    var title = isPromoEditMode ? 'Unsaved Campaign Changes' : 'Discard New Campaign?';
    var message = isPromoEditMode
        ? 'You have unsaved modifications to this promotional campaign! If you close or leave without saving, your edited changes will be lost permanently.\n\nAre you sure you want to discard your changes?'
        : 'You have entered campaign settings! If you close or leave without publishing, all entered details will be lost.\n\nAre you sure you want to discard this campaign?';
    var confirmBtnText = isPromoEditMode ? 'Yes, Discard Changes' : 'Yes, Discard Campaign';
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
                isPromoFormSubmitting = true;
                window.location.href = destination;
            }
        });
    } else {
        if (confirm(message)) {
            isPromoFormSubmitting = true;
            window.location.href = destination;
        }
    }
}
window.handlePromoFormLeave = handlePromoFormLeave;

document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        initialPromoSnapshot = serializePromoFormState();
        updatePromoDirtyBadge();
    }, 100);

    document.addEventListener('input', function(e) {
        if (e.target && e.target.closest('#promo-form')) {
            updatePromoDirtyBadge();
        }
    });
    document.addEventListener('change', function(e) {
        if (e.target && e.target.closest('#promo-form')) {
            updatePromoDirtyBadge();
        }
    });

    var pForm = document.getElementById('promo-form');
    if (pForm) {
        pForm.addEventListener('submit', function() {
            isPromoFormSubmitting = true;
        });
    }

    document.addEventListener('click', function(e) {
        if (isPromoFormSubmitting) return;

        var link = e.target.closest('a');
        if (!link) return;

        var href = link.getAttribute('href');
        if (!href || href === '#' || href.startsWith('javascript:')) return;
        if (link.target === '_blank') return;
        if (link.classList.contains('btn-cancel-promo') || link.classList.contains('btn-back-promo')) {
            return;
        }

        if (isPromoFormDirty()) {
            e.preventDefault();
            e.stopPropagation();
            handlePromoFormLeave(link.href);
        }
    }, true);

    try {
        history.pushState({ page: 'promo_form' }, '', location.href);
        window.addEventListener('popstate', function() {
            if (isPromoFormDirty() && !isPromoFormSubmitting) {
                history.pushState({ page: 'promo_form' }, '', location.href);
                handlePromoFormLeave(promoBaseUrl);
            }
        });
    } catch(err) {}

    window.addEventListener('beforeunload', function(e) {
        if (isPromoFormDirty() && !isPromoFormSubmitting) {
            e.preventDefault();
            e.returnValue = '';
            return '';
        }
    });
});
</script>
