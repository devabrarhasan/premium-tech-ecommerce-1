<?php
/**
 * Admin Product Form (Create & Edit)
 * Modern Professional White/Dark Theme - Restructured with Custom Fields
 * 
 * Fields:
 * - Product Name
 * - Category (Select from DB categories)
 * - Brand (Free text input, auto-created or linked)
 * - Pricing & Discount (Currency: BDT ৳, live calculation)
 * - Stock & Low Stock Threshold
 * - Descriptions (Short description & Detailed description)
 * - Multi-Colors Manager (Color name, Color picker, HEX code, RGB code, unlimited colors)
 * - Product Images (Direct file upload only, max 5 images, preview, 1st is thumbnail)
 * - Product Video (Direct file upload, max 60 seconds duration check & preview)
 * - Dynamic Technical Specifications (Category template + Custom Key-Value pairs)
 * - Removed: Variants, SEO metadata, Warranty
 */

$isEdit = ($mode ?? 'create') === 'edit' && !empty($product);
$actionUrl = $isEdit ? url("/admin/products/{$product->id}") : url("/admin/products");
$pageHeading = $isEdit ? "Edit Product: " . \App\Core\View::e($product->name) : "Add New Tech Product";

// Map existing specifications for easy lookup: [field_id => value]
$specMap = [];
if (!empty($specifications)) {
    foreach ($specifications as $s) {
        $specMap[(int) $s->field_id] = $s->value;
    }
}

// Decode existing colors
$existingColors = $isEdit && method_exists($product, 'colors') ? $product->colors() : [];
if (!is_array($existingColors)) {
    $existingColors = [];
}

// Check mobile status
$isMobileProduct = !empty(old('is_mobile', $product->is_mobile ?? 0));

// Mobile RAM/ROM variants
$existingVariants = [];
if (!empty($variants)) {
    foreach ($variants as $v) {
        $existingVariants[] = [
            'id' => is_array($v) ? ($v['id'] ?? '') : ($v->id ?? ''),
            'name' => is_array($v) ? ($v['name'] ?? '') : ($v->name ?? ''),
            'price' => is_array($v) ? ($v['price'] ?? '') : ($v->price ?? ''),
            'sale_price' => is_array($v) ? ($v['sale_price'] ?? '') : ($v->sale_price ?? ''),
        ];
    }
}

// Specifications sections
$existingSpecSections = [];
if (!empty($product->specifications)) {
    $decodedSpecs = json_decode((string)$product->specifications, true);
    if (is_array($decodedSpecs)) {
        $existingSpecSections = $decodedSpecs;
    }
}
?>

<style>
.images-dropzone-box {
    border: 2px dashed #CBD5E1 !important;
    border-radius: 12px !important;
    padding: 36px 20px !important;
    text-align: center !important;
    background-color: #F8FAFC !important;
    cursor: pointer !important;
    transition: all 0.2s ease !important;
}
.images-dropzone-box:hover {
    border-color: #F97316 !important;
    background-color: #FFF7ED !important;
}

.btn-add-color {
    background-color: #FFF7ED !important;
    border: 1px solid #FFEDD5 !important;
    color: #EA580C !important;
    padding: 8px 16px !important;
    border-radius: 8px !important;
    font-size: 12.5px !important;
    font-weight: 700 !important;
    cursor: pointer !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
    transition: all 0.2s ease !important;
    box-shadow: 0 1px 3px rgba(249, 115, 22, 0.08) !important;
}
.btn-add-color:hover {
    background-color: #FFEDD5 !important;
    border-color: #FDBA74 !important;
    color: #C2410C !important;
    transform: translateY(-1px) !important;
    box-shadow: 0 3px 8px rgba(249, 115, 22, 0.16) !important;
}
.btn-add-color:active {
    transform: translateY(0) !important;
}

.color-row-box {
    display: flex;
    gap: 12px;
    align-items: center;
    background-color: #F8FAFC !important;
    border: 1px solid #E2E8F0 !important;
    border-radius: 10px !important;
    padding: 12px 14px !important;
    flex-wrap: wrap;
    transition: all 0.15s ease;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
}
.color-row-box:hover {
    border-color: #CBD5E1 !important;
    background-color: #F1F5F9 !important;
}
.color-row-input {
    width: 100% !important;
    padding: 9px 12px !important;
    background-color: #FFFFFF !important;
    border: 1px solid #CBD5E1 !important;
    border-radius: 7px !important;
    color: #0F172A !important;
    font-size: 13px !important;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
.color-row-input:focus {
    border-color: #F97316 !important;
    outline: none !important;
    box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.15) !important;
}
.btn-remove-color {
    background-color: #FEE2E2 !important;
    border: 1px solid #FECACA !important;
    color: #DC2626 !important;
    width: 36px !important;
    height: 36px !important;
    padding: 0 !important;
    border-radius: 7px !important;
    cursor: pointer !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    transition: all 0.15s ease !important;
}
.btn-remove-color:hover {
    background-color: #FCA5A5 !important;
    color: #991B1B !important;
}

/* Product Images Dual System Modern Styling */
.image-upload-card {
    background: #F8FAFC !important;
    border: 2px dashed #CBD5E1 !important;
    border-radius: 14px !important;
    padding: 22px 18px !important;
    text-align: center !important;
    cursor: pointer !important;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1) !important;
    position: relative !important;
}
.image-upload-card:hover {
    background: #FFF7ED !important;
    border-color: #F97316 !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 6px 16px rgba(249, 115, 22, 0.12) !important;
}
.image-external-card {
    background: #F8FAFC !important;
    border: 1px solid #E2E8F0 !important;
    border-radius: 14px !important;
    padding: 20px 18px !important;
    display: flex !important;
    flex-direction: column !important;
    justify-content: center !important;
    transition: all 0.2s ease !important;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04) !important;
}
.image-external-card:hover {
    border-color: #CBD5E1 !important;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06) !important;
}
.input-external-url {
    flex: 1 !important;
    padding: 10px 14px !important;
    background: #FFFFFF !important;
    border: 1px solid #CBD5E1 !important;
    border-radius: 8px !important;
    color: #0F172A !important;
    font-size: 13px !important;
    transition: all 0.15s ease !important;
}
.input-external-url:focus {
    border-color: #F97316 !important;
    outline: none !important;
    box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.15) !important;
}
.btn-submit-external-url {
    background: linear-gradient(135deg, #F97316 0%, #EA580C 100%) !important;
    color: #FFFFFF !important;
    border: none !important;
    padding: 10px 18px !important;
    border-radius: 8px !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    cursor: pointer !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
    white-space: nowrap !important;
    box-shadow: 0 2px 6px rgba(249, 115, 22, 0.25) !important;
    transition: all 0.15s ease !important;
}
.btn-submit-external-url:hover:not(:disabled) {
    background: #EA580C !important;
    transform: translateY(-1px) !important;
    box-shadow: 0 4px 12px rgba(249, 115, 22, 0.35) !important;
}
.btn-submit-external-url:disabled {
    opacity: 0.5 !important;
    cursor: not-allowed !important;
    transform: none !important;
    box-shadow: none !important;
}
.gallery-image-card {
    position: relative !important;
    background: #FFFFFF !important;
    border: 1px solid #E2E8F0 !important;
    border-radius: 12px !important;
    overflow: hidden !important;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05) !important;
    display: flex !important;
    flex-direction: column !important;
    transition: all 0.2s ease !important;
}
.gallery-image-card.is-main-thumbnail {
    border-color: #F97316 !important;
    box-shadow: 0 0 0 2px #F97316, 0 4px 12px rgba(249, 115, 22, 0.15) !important;
}
.gallery-image-card:hover {
    transform: translateY(-2px) !important;
    box-shadow: 0 6px 16px rgba(15, 23, 42, 0.08) !important;
}

/* ==========================================================================
   Modern Technical Specifications System
   ========================================================================== */
.spec-main-card {
    background: #FFFFFF !important;
    border: 1px solid #E2E8F0 !important;
    border-radius: 14px !important;
    padding: 24px !important;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03) !important;
}

.spec-main-header {
    display: flex !important;
    justify-content: space-between !important;
    align-items: center !important;
    margin-bottom: 20px !important;
    flex-wrap: wrap !important;
    gap: 16px !important;
}

.spec-main-header-info {
    flex: 1;
    min-width: 280px;
}

.spec-main-icon-title {
    display: flex;
    align-items: flex-start;
    gap: 12px;
}

.spec-main-icon-bubble,
.card-header-icon-bubble {
    width: 32px !important;
    height: 32px !important;
    min-width: 32px !important;
    min-height: 32px !important;
    border-radius: 8px !important;
    background: #FFF7ED !important;
    border: 1px solid #FFEDD5 !important;
    color: #EA580C !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    flex-shrink: 0 !important;
}

.spec-main-icon-bubble svg,
.card-header-icon-bubble svg {
    width: 16px !important;
    height: 16px !important;
    stroke-width: 2.2 !important;
    flex-shrink: 0 !important;
}

.spec-main-title {
    font-size: 15px !important;
    font-weight: 700 !important;
    color: #0F172A !important;
    margin: 0 0 4px 0 !important;
    display: flex;
    align-items: center;
    gap: 6px;
}

.spec-main-subtitle {
    font-size: 12.5px !important;
    color: #64748B !important;
    margin: 0 !important;
    line-height: 1.45;
}

.btn-add-section-top {
    background: #F97316 !important;
    background: linear-gradient(135deg, #F97316 0%, #EA580C 100%) !important;
    color: #FFFFFF !important;
    border: none !important;
    padding: 9px 18px !important;
    border-radius: 8px !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    cursor: pointer !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 8px !important;
    box-shadow: 0 2px 8px rgba(249, 115, 22, 0.25) !important;
    transition: all 0.2s ease !important;
}

.btn-add-section-top:hover {
    transform: translateY(-1px) !important;
    box-shadow: 0 4px 14px rgba(249, 115, 22, 0.35) !important;
}

.spec-sections-grid-container {
    display: flex !important;
    flex-direction: column !important;
    gap: 20px !important;
}

/* Individual Specification Section Card */
.spec-section-card {
    background: #F8FAFC !important;
    border: 1px solid #E2E8F0 !important;
    border-radius: 12px !important;
    padding: 20px !important;
    display: flex !important;
    flex-direction: column !important;
    gap: 16px !important;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.02) !important;
    transition: border-color 0.2s ease, box-shadow 0.2s ease !important;
}

.spec-section-card:hover {
    border-color: #CBD5E1 !important;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05) !important;
}

.spec-section-header {
    display: flex !important;
    justify-content: space-between !important;
    align-items: flex-start !important;
    gap: 16px !important;
    border-bottom: 1px solid #E2E8F0 !important;
    padding-bottom: 16px !important;
    flex-wrap: wrap !important;
}

.spec-section-title-wrap {
    flex: 1;
    min-width: 280px;
}

.spec-section-badge-bar {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 8px;
}

.spec-section-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 3px 10px;
    background: #FFF7ED;
    border: 1px solid #FFEDD5;
    color: #EA580C;
    font-size: 11px;
    font-weight: 700;
    border-radius: 20px;
    text-transform: uppercase;
    letter-spacing: 0.04em;
}

.spec-section-badge-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #EA580C;
}

.spec-section-label {
    display: block !important;
    font-size: 12px !important;
    font-weight: 700 !important;
    color: #1E293B !important;
    margin-bottom: 6px !important;
}

.spec-section-name-input {
    width: 100% !important;
    padding: 10px 14px !important;
    background-color: #FFFFFF !important;
    border: 1.5px solid #CBD5E1 !important;
    border-radius: 8px !important;
    color: #0F172A !important;
    font-size: 13.5px !important;
    font-weight: 600 !important;
    transition: all 0.15s ease !important;
}

.spec-section-name-input:focus {
    border-color: #F97316 !important;
    box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.15) !important;
    outline: none !important;
}

.spec-quick-presets {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 6px;
    margin-top: 8px;
}

.spec-preset-hint {
    font-size: 11px;
    color: #64748B;
    font-weight: 600;
    margin-right: 2px;
}

.spec-preset-chip {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    color: #475569;
    padding: 3px 9px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.15s ease;
    user-select: none;
    line-height: 1.3;
}

.spec-preset-chip:hover {
    background: #FFF7ED;
    border-color: #FFEDD5;
    color: #EA580C;
    transform: translateY(-1px);
}

.btn-remove-spec-section {
    background: #FEF2F2 !important;
    border: 1px solid #FECACA !important;
    color: #DC2626 !important;
    padding: 8px 14px !important;
    border-radius: 8px !important;
    font-size: 12px !important;
    font-weight: 700 !important;
    cursor: pointer !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
    transition: all 0.15s ease !important;
    white-space: nowrap !important;
}

.btn-remove-spec-section:hover {
    background: #FEE2E2 !important;
    border-color: #F87171 !important;
    color: #B91C1C !important;
}

/* Specification Items Table Header & Rows */
.spec-items-wrapper {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.spec-items-table-header {
    display: grid;
    grid-template-columns: 1fr 2fr 40px;
    gap: 12px;
    padding: 0 6px;
    font-size: 11px;
    font-weight: 700;
    color: #64748B;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.spec-items-container {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.spec-item-row {
    display: grid !important;
    grid-template-columns: 1fr 2fr 40px !important;
    gap: 12px !important;
    align-items: center !important;
    background: #FFFFFF !important;
    border: 1px solid #E2E8F0 !important;
    border-radius: 8px !important;
    padding: 8px 10px !important;
    transition: all 0.15s ease !important;
}

.spec-item-row:hover {
    border-color: #CBD5E1 !important;
    box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03) !important;
}

.spec-field-input {
    width: 100% !important;
    padding: 8px 12px !important;
    background-color: #F8FAFC !important;
    border: 1px solid #CBD5E1 !important;
    border-radius: 6px !important;
    color: #0F172A !important;
    font-size: 13px !important;
    transition: all 0.15s ease !important;
}

.spec-field-input:focus {
    background-color: #FFFFFF !important;
    border-color: #F97316 !important;
    box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.15) !important;
    outline: none !important;
}

.btn-remove-spec-item {
    background: #FFFFFF !important;
    border: 1px solid #E2E8F0 !important;
    color: #94A3B8 !important;
    width: 36px !important;
    height: 36px !important;
    border-radius: 6px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    cursor: pointer !important;
    font-size: 14px !important;
    font-weight: 700 !important;
    transition: all 0.15s ease !important;
}

.btn-remove-spec-item:hover {
    background: #FEF2F2 !important;
    border-color: #FECACA !important;
    color: #DC2626 !important;
}

.spec-section-footer {
    display: flex !important;
    justify-content: flex-start !important;
    margin-top: 4px !important;
    padding-top: 12px !important;
    border-top: 1px dashed #E2E8F0 !important;
}

.btn-add-spec-field {
    background-color: #FFF7ED !important;
    border: 1px dashed #F97316 !important;
    color: #EA580C !important;
    padding: 8px 16px !important;
    border-radius: 8px !important;
    font-size: 12.5px !important;
    font-weight: 700 !important;
    cursor: pointer !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
    transition: all 0.15s ease !important;
}

.btn-add-spec-field:hover {
    background-color: #FFEDD5 !important;
    border-style: solid !important;
    color: #C2410C !important;
    transform: translateY(-1px) !important;
}

/* Modern Mobile Variant Row */
.mobile-variant-row {
    background: #F8FAFC !important;
    border: 1px solid #E2E8F0 !important;
    border-radius: 10px !important;
    padding: 16px !important;
    display: grid !important;
    grid-template-columns: 2fr 1.5fr 1.5fr 40px !important;
    gap: 14px !important;
    align-items: end !important;
    transition: all 0.15s ease !important;
}

.mobile-variant-row:hover {
    border-color: #CBD5E1 !important;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04) !important;
}

.mobile-variant-label {
    display: block !important;
    font-size: 12px !important;
    font-weight: 700 !important;
    color: #1E293B !important;
    margin-bottom: 6px !important;
}

.mobile-variant-input {
    width: 100% !important;
    padding: 9px 12px !important;
    background: #FFFFFF !important;
    border: 1px solid #CBD5E1 !important;
    border-radius: 7px !important;
    color: #0F172A !important;
    font-size: 13px !important;
    transition: all 0.15s ease !important;
}

.mobile-variant-input:focus {
    border-color: #F97316 !important;
    box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.15) !important;
    outline: none !important;
}

.btn-remove-variant {
    background: #FEF2F2 !important;
    border: 1px solid #FECACA !important;
    color: #DC2626 !important;
    width: 36px !important;
    height: 36px !important;
    border-radius: 7px !important;
    cursor: pointer !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-size: 14px !important;
    font-weight: 700 !important;
    transition: all 0.15s ease !important;
}

.btn-remove-variant:hover {
    background: #FEE2E2 !important;
    border-color: #F87171 !important;
    color: #B91C1C !important;
}
@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

/* ==========================================================================
   Responsive Architecture for Admin Product Create/Edit Form
   Supports Desktop (>1024px), Tablet (768px-1024px), Mobile (<=768px), Compact (<=480px)
   ========================================================================== */
.product-form-container {
    width: 100%;
    max-width: 1380px;
    margin: 0 auto;
    padding: 0 4px 60px;
    box-sizing: border-box;
}

.product-form-card {
    transition: padding 0.2s ease, border-radius 0.2s ease;
    box-sizing: border-box;
}

.spec-mobile-label {
    display: none;
}

.product-form-grid-2col {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}

.pricing-grid-3col {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 16px;
    align-items: center;
}

.form-grid-auto-col {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px;
    align-items: center;
}

/* Tablet & Mobile Adaptations (<= 1024px) */
@media (max-width: 1024px) {
    .product-form-container {
        padding: 0 8px 60px;
    }
    .spec-main-card {
        padding: 20px !important;
    }
}

/* Standard Mobile & Tablet (<= 768px) */
@media (max-width: 768px) {
    .product-form-container {
        padding: 0 0 60px;
    }
    
    .product-form-header {
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 14px !important;
        margin-bottom: 20px !important;
    }
    
    .product-form-header-title-wrap {
        width: 100%;
    }
    
    .product-form-heading {
        font-size: 19px !important;
        line-height: 1.3 !important;
    }
    
    .product-form-subheading {
        font-size: 12px !important;
    }
    
    .product-form-header-actions {
        width: 100% !important;
        display: grid !important;
        grid-template-columns: 1fr 1.5fr !important;
        gap: 10px !important;
    }
    
    .btn-cancel-product,
    .btn-submit-product {
        width: 100% !important;
        justify-content: center !important;
        min-height: 44px !important;
        padding: 10px 14px !important;
        font-size: 13.5px !important;
    }

    .product-form-card {
        padding: 18px 16px !important;
        border-radius: 12px !important;
    }

    .pricing-grid-3col {
        grid-template-columns: 1fr 1fr !important;
        gap: 14px !important;
    }
    
    .pricing-grid-3col > div:nth-child(3) {
        grid-column: 1 / -1 !important;
    }

    /* Mobile Variants Row on Tablets & Phones */
    .mobile-variant-row {
        grid-template-columns: 1fr 1fr !important;
        gap: 12px !important;
        position: relative !important;
        padding: 16px 14px 14px !important;
    }
    
    .mobile-variant-row .variant-field-name {
        grid-column: 1 / -1 !important;
        padding-right: 44px !important; /* Avoid overlap with absolute remove button */
    }
    
    .mobile-variant-row .variant-field-price {
        grid-column: 1 / 2 !important;
    }
    
    .mobile-variant-row .variant-field-saleprice {
        grid-column: 2 / 3 !important;
    }
    
    .mobile-variant-row .variant-field-remove {
        position: absolute !important;
        top: 14px !important;
        right: 14px !important;
    }

    /* Specifications Header */
    .spec-main-header {
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 14px !important;
    }

    .spec-main-header-info {
        min-width: 0 !important;
        width: 100% !important;
    }

    .btn-add-section-top {
        width: 100% !important;
        justify-content: center !important;
        min-height: 44px !important;
    }

    .spec-section-header {
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 12px !important;
    }

    .spec-section-title-wrap {
        min-width: 0 !important;
        width: 100% !important;
    }

    .btn-remove-spec-section {
        align-self: flex-start !important;
        min-height: 38px !important;
    }

    /* Bottom Action Bar */
    .product-form-bottom-bar {
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 14px !important;
        padding: 16px !important;
    }

    .product-form-bottom-bar > div:last-child {
        width: 100% !important;
        display: grid !important;
        grid-template-columns: 1fr 1.5fr !important;
        gap: 10px !important;
    }

    .product-form-bottom-bar .btn-cancel-product,
    .product-form-bottom-bar .btn-submit-product {
        width: 100% !important;
        justify-content: center !important;
        min-height: 44px !important;
    }
}

/* Compact Mobile Screens (<= 640px) */
@media (max-width: 640px) {
    .product-form-grid-2col {
        grid-template-columns: 1fr !important;
        gap: 14px !important;
    }

    .form-grid-auto-col {
        grid-template-columns: 1fr !important;
        gap: 14px !important;
    }

    /* Specifications Table to Stacked Cards */
    .spec-items-table-header {
        display: none !important;
    }

    .spec-mobile-label {
        display: block !important;
        font-size: 11px !important;
        font-weight: 700 !important;
        color: #64748B !important;
        margin-bottom: 5px !important;
        text-transform: uppercase !important;
        letter-spacing: 0.04em !important;
    }

    .spec-item-row {
        display: flex !important;
        flex-direction: column !important;
        gap: 10px !important;
        position: relative !important;
        padding: 14px 12px !important;
    }

    .spec-field-name-wrap {
        width: calc(100% - 46px) !important;
    }

    .spec-field-val-wrap {
        width: 100% !important;
    }

    .spec-field-remove-wrap {
        position: absolute !important;
        top: 14px !important;
        right: 12px !important;
    }

    /* Colors Row Box Grid Collapse */
    .color-row-box {
        display: grid !important;
        grid-template-columns: auto 1fr auto !important;
        gap: 10px !important;
        align-items: center !important;
        padding: 12px 10px !important;
    }

    .color-picker-wrap {
        grid-column: 1 / 2 !important;
        grid-row: 1 / 2 !important;
    }

    .color-name-wrap {
        grid-column: 2 / 3 !important;
        grid-row: 1 / 2 !important;
        min-width: 0 !important;
        width: 100% !important;
    }

    .color-remove-wrap {
        grid-column: 3 / 4 !important;
        grid-row: 1 / 2 !important;
    }

    .color-hex-wrap {
        grid-column: 1 / 2 !important;
        grid-row: 2 / 3 !important;
        min-width: 0 !important;
        width: 100% !important;
    }

    .color-rgb-wrap {
        grid-column: 2 / 4 !important;
        grid-row: 2 / 3 !important;
        min-width: 0 !important;
        width: 100% !important;
    }

    .image-external-card .input-external-url {
        min-width: 0 !important;
    }
}

/* Ultra Compact Mobile (<= 480px) */
@media (max-width: 480px) {
    /* iOS Auto-zoom prevention: inputs at least 16px */
    .product-form-container input:not([type="checkbox"]):not([type="radio"]):not([type="color"]),
    .product-form-container select,
    .product-form-container textarea {
        font-size: 16px !important;
    }

    .product-form-card {
        padding: 14px 12px !important;
    }

    .product-form-header-actions {
        grid-template-columns: 1fr !important;
    }

    .product-form-bottom-bar > div:last-child {
        grid-template-columns: 1fr !important;
    }

    .pricing-grid-3col {
        grid-template-columns: 1fr !important;
    }

    .mobile-variant-row {
        grid-template-columns: 1fr !important;
    }

    .mobile-variant-row .variant-field-price,
    .mobile-variant-row .variant-field-saleprice {
        grid-column: 1 / -1 !important;
    }

    .external-url-input-group {
        flex-direction: column !important;
    }

    .btn-submit-external-url {
        width: 100% !important;
        justify-content: center !important;
        min-height: 42px !important;
    }

    #image-previews-grid {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 10px !important;
    }

    .spec-preset-chip {
        padding: 4px 10px !important;
        font-size: 11.5px !important;
    }

    .btn-add-spec-field,
    .btn-add-color {
        width: 100% !important;
        justify-content: center !important;
        min-height: 42px !important;
    }
}
</style>

<div class="product-form-container">
    <!-- Page Header -->
    <div class="product-form-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <div class="product-form-header-title-wrap" style="display: flex; align-items: center; gap: 12px;">
            <a href="<?= url('/admin/products') ?>" class="btn-back-product" onclick="event.preventDefault(); handleProductFormLeave('<?= url('/admin/products') ?>');" style="background: #FFFFFF; border: 1px solid #CBD5E1; color: #1E293B; width: 38px; height: 38px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; transition: all 0.15s ease;" onmouseover="this.style.background='#F1F5F9';" onmouseout="this.style.background='#FFFFFF';" title="Back to Products">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            </a>
            <div>
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 3px; flex-wrap: wrap;">
                    <h1 class="product-form-heading" style="font-size: 22px; font-weight: 800; color: #0F172A; letter-spacing: -0.02em; margin: 0;"><?= $pageHeading ?></h1>
                    <span id="top-dirty-status-badge" style="display: none; padding: 3px 10px; border-radius: 9999px; background: #FFFBEB; color: #D97706; font-size: 11.5px; font-weight: 700; border: 1px solid #FDE68A; align-items: center; gap: 5px;">
                        <span style="display: inline-block; width: 6px; height: 6px; border-radius: 50%; background: #F59E0B;"></span>
                        Unsaved Changes
                    </span>
                </div>
                <p class="product-form-subheading" style="font-size: 13px; color: #64748B; margin: 0;">Configure catalog info, BDT pricing, direct media uploads, and available colors</p>
            </div>
        </div>
        <div class="product-form-header-actions" style="display: flex; gap: 10px; align-items: center;">
            <button type="button" class="btn-cancel-product" onclick="handleProductFormLeave('<?= url('/admin/products') ?>')" style="background: #FFFFFF; border: 1px solid #CBD5E1; color: #334155; padding: 9px 18px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.15s ease; display: inline-flex; align-items: center; gap: 6px;" onmouseover="this.style.background='#F8FAFC'; this.style.borderColor='#94A3B8';" onmouseout="this.style.background='#FFFFFF'; this.style.borderColor='#CBD5E1';">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                <span>Close</span>
            </button>
            <button type="submit" form="product-form" class="btn-submit-product" <?= empty($categories) ? 'disabled title="Please create a category first" style="background: #94A3B8; color: #FFFFFF; border: none; padding: 9px 22px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: not-allowed; display: inline-flex; align-items: center; gap: 8px;"' : 'style="background: #F97316; background: linear-gradient(135deg, #F97316 0%, #EA580C 100%); color: #FFF; border: none; padding: 9px 22px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; transition: all 0.15s ease; box-shadow: 0 4px 12px rgba(249, 115, 22, 0.3); display: inline-flex; align-items: center; gap: 8px;" onmouseover="this.style.transform=\'translateY(-1px)\'; this.style.boxShadow=\'0 6px 16px rgba(249, 115, 22, 0.4)\';" onmouseout="this.style.transform=\'none\'; this.style.boxShadow=\'0 4px 12px rgba(249, 115, 22, 0.3)\';"' ?>>
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                <span><?= $isEdit ? 'Update Product' : 'Save & Publish' ?></span>
            </button>
        </div>
    </div>

    <!-- Commercial Catalog Capacity (Top Banner) -->
    <?php
        $activeCount = $limitStatus['active_count'] ?? 0;
        $limit = $limitStatus['limit'] ?? 50;
        $remaining = $limitStatus['remaining_slots'] ?? 50;
        $percent = $limitStatus['percentage'] ?? 0;
        $isLimitReached = $limitStatus['is_limit_reached'] ?? false;
        
        $barColor = $percent >= 100 ? '#EF4444' : ($percent >= 80 ? '#F59E0B' : '#EA580C');
        $badgeBg = $isLimitReached ? '#FEE2E2' : '#DCFCE7';
        $badgeColor = $isLimitReached ? '#DC2626' : '#166534';
        $badgeBorder = $isLimitReached ? '#FECACA' : '#BBF7D0';
    ?>
    <div class="product-form-card" style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 18px 20px; margin-bottom: 24px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; flex-wrap: wrap; gap: 10px;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <span class="card-header-icon-bubble">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
                </span>
                <span style="font-size: 14px; font-weight: 700; color: #0F172A;">Commercial Catalog Capacity</span>
            </div>
            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <span style="font-size: 13px; font-weight: 700; color: #0F172A;"><?= $activeCount ?> / <?= $limit ?> Active Products</span>
                <span style="font-size: 11px; font-weight: 700; padding: 3px 9px; border-radius: 9999px; background: <?= $badgeBg ?>; color: <?= $badgeColor ?>; border: 1px solid <?= $badgeBorder ?>;">
                    <?= $isLimitReached ? 'CAPACITY REACHED' : "{$remaining} SLOTS AVAILABLE" ?>
                </span>
            </div>
        </div>
        <div style="width: 100%; height: 8px; background: #F1F5F9; border-radius: 9999px; overflow: hidden; border: 1px solid #E2E8F0;">
            <div style="width: <?= min(100, $percent) ?>%; height: 100%; background: <?= $barColor ?>; border-radius: 9999px; transition: width 0.3s ease;"></div>
        </div>
        <?php if ($isLimitReached): ?>
            <div style="margin-top: 10px; font-size: 12.5px; color: #DC2626; font-weight: 600; display: flex; align-items: center; gap: 6px;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                <span>Maximum commercial limit of 50 active products reached. Archive inactive products to free up capacity.</span>
            </div>
        <?php endif; ?>
    </div>

    <!-- Flash Alerts -->
    <?php if ($flashError = \App\Core\Session::getFlash('error')): ?>
        <div style="background: #FEF2F2; border: 1px solid #FECACA; color: #DC2626; padding: 12px 16px; border-radius: 8px; font-size: 13px; margin-bottom: 24px; display: flex; align-items: center; gap: 10px; font-weight: 500;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
            <span><?= \App\Core\View::e($flashError) ?></span>
        </div>
    <?php endif; ?>

    <?php if (empty($categories)): ?>
        <div style="background: #FFF7ED; border: 1.5px solid #FDBA74; color: #C2410C; padding: 16px 20px; border-radius: 12px; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
            <div style="display: flex; align-items: center; gap: 14px;">
                <span style="display: inline-flex; align-items: center; justify-content: center; width: 42px; height: 42px; border-radius: 10px; background: #FFEDD5; color: #EA580C; flex-shrink: 0;">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"></line></svg>
                </span>
                <div>
                    <strong style="font-size: 14px; color: #9A3412; display: block; margin-bottom: 2px;">Category Required Before Adding Products</strong>
                    <span style="font-size: 13px; color: #C2410C;">No active category exists in the system. You cannot create a product without at least one category.</span>
                </div>
            </div>
            <a href="<?= url('/admin/categories/create') ?>" style="background: #EA580C; color: #FFF; padding: 9px 18px; border-radius: 8px; font-size: 13px; font-weight: 700; text-decoration: none; white-space: nowrap; box-shadow: 0 2px 6px rgba(234, 88, 12, 0.25); display: inline-flex; align-items: center; gap: 6px;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                <span>Create Category First</span>
            </a>
        </div>
    <?php endif; ?>

    <div id="dynamic-form-alert" style="display: none; padding: 14px 18px; border-radius: 10px; margin-bottom: 24px; font-size: 13.5px; font-weight: 600;"></div>

    <form id="product-form" method="POST" action="<?= $actionUrl ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div style="display: flex; flex-direction: column; gap: 24px; width: 100%;">

                <!-- 1. Basic Information (Name, Category Dropdown, Free-Text Brand) -->
                <div class="product-form-card" style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 14px; padding: 24px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03); width: 100%;">
                    <h3 style="font-size: 15px; font-weight: 700; color: #0F172A; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                        <span class="card-header-icon-bubble">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                        </span>
                        Basic Information
                    </h3>
                    
                    <div style="display: flex; flex-direction: column; gap: 16px;">
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: #1E293B; margin-bottom: 6px;">
                                Product Name <span style="color: #EF4444;">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="product-name"
                                name="name" 
                                required 
                                value="<?= \App\Core\View::e(old('name', $product->name ?? '')) ?>" 
                                placeholder="e.g. MacBook Pro 16-inch M3 Max" 
                                style="width: 100%; padding: 10px 14px; background: #FFFFFF; border: 1px solid #CBD5E1; border-radius: 8px; color: #0F172A; font-size: 14px; font-weight: 500;"
                            >
                        </div>

                        <div class="product-form-grid-2col">
                            <!-- Category Dropdown (Select from DB) -->
                            <div>
                                <label style="display: block; font-size: 12px; font-weight: 700; color: #1E293B; margin-bottom: 6px;">
                                    Category <span style="color: #EF4444;">*</span>
                                </label>
                                <select 
                                    id="product-category"
                                    name="category_id" 
                                    required
                                    <?= empty($categories) ? 'disabled' : '' ?>
                                    style="width: 100%; padding: 10px 12px; background: #FFFFFF; border: 1px solid <?= empty($categories) ? '#EF4444' : '#CBD5E1' ?>; border-radius: 8px; color: #0F172A; font-size: 13px; cursor: pointer;"
                                >
                                    <option value="">-- Select Category --</option>
                                    <?php if (empty($categories)): ?>
                                        <option value="" disabled selected>No categories available! Please create a category first</option>
                                    <?php endif; ?>
                                    <?php foreach ($categories as $cat): 
                                        $catId = is_object($cat) ? $cat->id : ($cat['id'] ?? '');
                                        $catName = is_object($cat) ? $cat->name : ($cat['name'] ?? '');
                                        $selectedCatId = old('category_id', $product->category_id ?? '');
                                    ?>
                                        <option value="<?= $catId ?>" <?= ((string)$selectedCatId === (string)$catId) ? 'selected' : '' ?>>
                                             <?= \App\Core\View::e($catName) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if (empty($categories)): ?>
                                    <span style="font-size: 11px; color: #DC2626; margin-top: 5px; display: flex; align-items: center; gap: 4px; font-weight: 600;">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                                        You must <a href="<?= url('/admin/categories/create') ?>" style="color: #EA580C; text-decoration: underline; margin-left: 2px;">create a category</a> before you can save this product.
                                    </span>
                                <?php else: ?>
                                    <span style="font-size: 11px; color: #64748B; margin-top: 4px; display: block;">
                                        Choose the primary category for this product.
                                    </span>
                                <?php endif; ?>
                            </div>

                            <!-- Brand (Free Text Input, Required) -->
                            <div>
                                <label style="display: block; font-size: 12px; font-weight: 700; color: #1E293B; margin-bottom: 6px;">
                                    Brand <span style="color: #EF4444;">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    name="brand_name" 
                                    id="product-brand"
                                    required
                                    list="brand-suggestions"
                                    value="<?= \App\Core\View::e(old('brand_name', $product->brand_name ?? '')) ?>" 
                                    placeholder="e.g. Apple, Sony, ASUS ROG, Samsung..." 
                                    autocomplete="off"
                                    style="width: 100%; padding: 10px 14px; background: #FFFFFF; border: 1px solid #CBD5E1; border-radius: 8px; color: #0F172A; font-size: 13px;"
                                >
                                <datalist id="brand-suggestions">
                                    <?php if (!empty($brands)): ?>
                                        <?php foreach ($brands as $b): ?>
                                            <option value="<?= \App\Core\View::e($b->name) ?>"></option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </datalist>
                                <span style="font-size: 11px; color: #64748B; margin-top: 4px; display: block;">
                                    Required: Type any brand name freely or choose from existing suggestions.
                                </span>
                            </div>
                        </div>

                        <div class="product-form-grid-2col">
                            <div>
                                <label style="display: flex; justify-content: space-between; align-items: center; font-size: 12px; font-weight: 700; color: #1E293B; margin-bottom: 6px;">
                                    <span>SKU (Stock Keeping Unit) <span style="color: #EF4444;">*</span></span>
                                    <span style="font-size: 11px; color: #EA580C; font-weight: 600;">(Type, Auto, or System fills)</span>
                                </label>
                                <div style="display: flex; gap: 8px;">
                                    <input 
                                        type="text" 
                                        id="product-sku"
                                        name="sku" 
                                        value="<?= \App\Core\View::e($product->sku ?? ($suggestedSku ?? '')) ?>" 
                                        placeholder="TECH-XXXXXX" 
                                        style="flex: 1; padding: 9px 12px; background: #FFFFFF; border: 1px solid #CBD5E1; border-radius: 8px; color: #0F172A; font-size: 13px; font-family: monospace;"
                                    >
                                    <button 
                                        type="button" 
                                        onclick="generateRandomSku()"
                                        style="background: #FFF7ED; border: 1px solid #FFEDD5; color: #EA580C; padding: 0 14px; border-radius: 8px; font-size: 11.5px; font-weight: 700; cursor: pointer; transition: all 0.15s ease; display: inline-flex; align-items: center; gap: 5px;"
                                        data-tooltip="Click to generate random SKU"
                                    >
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"/></svg>
                                        <span>Auto</span>
                                    </button>
                                </div>
                            </div>

                            <div>
                                <label style="display: flex; justify-content: space-between; align-items: center; font-size: 12px; font-weight: 700; color: #1E293B; margin-bottom: 6px;">
                                    <span>URL Slug</span>
                                    <span style="font-size: 11px; color: #64748B; font-weight: 500;">(Auto-generated &amp; Read-only)</span>
                                </label>
                                <input 
                                    type="text" 
                                    id="product-slug"
                                    name="slug" 
                                    readonly
                                    value="<?= \App\Core\View::e($product->slug ?? '') ?>" 
                                    placeholder="auto-generated-from-name" 
                                    style="width: 100%; padding: 9px 12px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; color: #64748B; font-size: 13px; font-family: monospace; cursor: not-allowed;"
                                    data-tooltip="Auto-generated in real-time from Product Name"
                                >
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mobile Checkbox & RAM/ROM Variants -->
                <div class="product-form-card" style="background: #FFF7ED; border: 1.5px solid #FED7AA; border-radius: 12px; padding: 18px 24px;">
                    <label for="is_mobile_checkbox" style="font-size: 14.5px; font-weight: 700; color: #9A3412; cursor: pointer; display: flex; align-items: center; gap: 10px; margin: 0;">
                        <input 
                            type="checkbox" 
                            id="is_mobile_checkbox" 
                            name="is_mobile" 
                            value="1" 
                            <?= $isMobileProduct ? 'checked' : '' ?>
                            onchange="toggleMobilePricingMode(this.checked)"
                            style="width: 18px; height: 18px; accent-color: #EA580C; cursor: pointer;"
                        >
                        <span>This is mobile</span>
                        <span style="font-size: 11px; background: #FFEDD5; color: #C2410C; padding: 2px 8px; border-radius: 6px; border: 1px solid #FDBA74; font-weight: 700;">RAM / ROM Variants</span>
                    </label>
                    <p style="font-size: 12px; color: #7C2D12; margin: 6px 0 0 28px; line-height: 1.4;">
                        Check this box if this product is a mobile phone. Standard pricing will be replaced with dynamic RAM/ROM configuration variants &amp; pricing.
                    </p>
                </div>

                <!-- Mobile RAM/ROM Variants Card -->
                <div id="mobile-variants-card" class="product-form-card" style="background: #FFFFFF; border: 1.5px solid #F97316; border-radius: 14px; padding: 24px; display: <?= $isMobileProduct ? 'block' : 'none' ?>; box-shadow: 0 2px 8px rgba(234, 88, 12, 0.06);">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 12px;">
                        <div>
                            <h3 style="font-size: 15px; font-weight: 700; color: #0F172A; margin: 0 0 4px 0; display: flex; align-items: center; gap: 8px;">
                                <span class="card-header-icon-bubble">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"></rect><line x1="12" y1="18" x2="12.01" y2="18"></line></svg>
                                </span>
                                Mobile Variants (RAM / ROM &amp; Pricing)
                            </h3>
                            <p style="font-size: 12px; color: #64748B; margin: 0;">
                                Define the RAM/ROM configurations and pricing for this phone. The 1st variant will be selected by default on the details page.
                            </p>
                        </div>
                        <button 
                            type="button" 
                            id="btn-add-variant" 
                            onclick="addMobileVariantRow('', '', '')"
                            style="background: linear-gradient(135deg, #EA580C 0%, #C2410C 100%); color: #FFF; border: none; padding: 8px 16px; border-radius: 8px; font-size: 12.5px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 2px 8px rgba(234, 88, 12, 0.3);"
                        >
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                            <span>Add More Variant</span>
                        </button>
                    </div>

                    <div id="mobile-variants-container" style="display: flex; flex-direction: column; gap: 12px;">
                        <!-- Dynamic variant rows rendered via JS -->
                    </div>
                </div>

                <!-- 2. Standard Pricing & Discounts (BDT ৳) -->
                <div id="standard-pricing-card" class="product-form-card" style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 14px; padding: 24px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03); <?= $isMobileProduct ? 'display: none;' : '' ?>;">
                    <h3 style="font-size: 15px; font-weight: 700; color: #0F172A; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                        <span class="card-header-icon-bubble">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line></svg>
                        </span>
                        Pricing &amp; Discounts (BDT ৳)
                    </h3>

                    <div class="pricing-grid-3col">
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: #1E293B; margin-bottom: 6px;">
                                Regular Price (৳ BDT) <span style="color: #EF4444;">*</span>
                            </label>
                            <input 
                                type="number" 
                                step="any" 
                                min="0" 
                                id="product-price"
                                name="price" 
                                required 
                                value="<?= \App\Core\View::e(old('price', $product->price ?? '')) ?>" 
                                placeholder="150000.00" 
                                oninput="calculateDiscount()"
                                style="width: 100%; padding: 9px 12px; background: #FFFFFF; border: 1px solid #CBD5E1; border-radius: 8px; color: #0F172A; font-size: 14px; font-weight: 700;"
                            >
                        </div>

                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: #1E293B; margin-bottom: 6px;">
                                Sale Price (৳ BDT) <span style="font-size: 11px; color: #64748B; font-weight: normal;">(Optional)</span>
                            </label>
                            <input 
                                type="number" 
                                step="any" 
                                min="0" 
                                id="product-sale-price"
                                name="sale_price" 
                                value="<?= \App\Core\View::e(old('sale_price', $product->sale_price ?? '')) ?>" 
                                placeholder="135000.00" 
                                oninput="calculateDiscount()"
                                style="width: 100%; padding: 9px 12px; background: #FFFFFF; border: 1px solid #CBD5E1; border-radius: 8px; color: #0F172A; font-size: 14px;"
                            >
                        </div>

                        <div style="padding: 12px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; text-align: center;">
                            <div style="font-size: 11px; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 700;">Discount Badge</div>
                            <div id="discount-badge" style="font-size: 14px; font-weight: 800; color: #059669; margin-top: 3px;">
                                <?= $isEdit && $product->hasDiscount() ? '-' . $product->discountPercent() . '% (৳ ' . number_format((float)$product->price - (float)$product->sale_price, 0) . ' OFF)' : 'No Discount' ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. Descriptions (Short Summary & Big Detailed Description) -->
                <div class="product-form-card" style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 14px; padding: 24px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03); width: 100%;">
                    <h3 style="font-size: 15px; font-weight: 700; color: #0F172A; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                        <span class="card-header-icon-bubble">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="17" y1="10" x2="3" y2="10"></line><line x1="21" y1="6" x2="3" y2="6"></line><line x1="21" y1="14" x2="3" y2="14"></line><line x1="17" y1="18" x2="3" y2="18"></line></svg>
                        </span>
                        Descriptions
                    </h3>

                    <div style="display: flex; flex-direction: column; gap: 16px;">
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: #1E293B; margin-bottom: 6px;">
                                Short Description <span style="color: #EF4444;">*</span> <span style="font-size: 11px; color: #64748B; font-weight: normal;">(Standout highlights, max 500 chars)</span>
                            </label>
                            <textarea 
                                name="short_description" 
                                required
                                maxlength="500"
                                rows="3" 
                                placeholder="Key standout features, flagship specs, and highlights..." 
                                style="width: 100%; padding: 10px 14px; background: #FFFFFF; border: 1px solid #CBD5E1; border-radius: 8px; color: #0F172A; font-size: 13px; resize: vertical; line-height: 1.5;"
                            ><?= \App\Core\View::e(old('short_description', $product->short_description ?? '')) ?></textarea>
                        </div>

                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: #1E293B; margin-bottom: 6px;">
                                Big / Detailed Description <span style="color: #EF4444;">*</span>
                            </label>
                            <textarea 
                                name="description" 
                                required
                                rows="8" 
                                placeholder="Complete detailed breakdown, technical overview, build quality, and comprehensive product information..." 
                                style="width: 100%; padding: 12px 14px; background: #FFFFFF; border: 1px solid #CBD5E1; border-radius: 8px; color: #0F172A; font-size: 13px; resize: vertical; line-height: 1.6;"
                            ><?= \App\Core\View::e(old('description', $product->description ?? '')) ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Specifications Card (Required: Sections & Spec Name / Detail Pairs) -->
                <div class="spec-main-card product-form-card">
                    <div class="spec-main-header">
                        <div class="spec-main-header-info">
                            <div class="spec-main-icon-title">
                                <div class="card-header-icon-bubble">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="3"></circle>
                                        <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="spec-main-title">
                                        Specifications <span style="color: #EF4444;">*</span>
                                    </h3>
                                    <p class="spec-main-subtitle">
                                        Structured specifications organized by section (e.g. Display, Camera, Battery, Platform) for the storefront technical specs tab.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <button 
                            type="button" 
                            id="btn-add-spec-section" 
                            onclick="addSpecSection('', [])"
                            class="btn-add-section-top"
                        >
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle;"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                            <span>Add More Section</span>
                        </button>
                    </div>

                    <div id="spec-sections-container" class="spec-sections-grid-container">
                        <!-- Dynamic sections rendered via JS -->
                    </div>
                </div>

                <!-- 4. Product Colors Manager (Optional: Unlimited Colors, Name, HEX, RGB 2-way Sync) -->
                <div class="product-form-card" style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 14px; padding: 24px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03); width: 100%;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 10px;">
                        <div>
                            <h3 style="font-size: 15px; font-weight: 700; color: #0F172A; display: flex; align-items: center; gap: 8px; margin: 0;">
                                <span class="card-header-icon-bubble">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="13.5" cy="6.5" r=".5"></circle><circle cx="17.5" cy="10.5" r=".5"></circle><circle cx="8.5" cy="7.5" r=".5"></circle><circle cx="6.5" cy="12.5" r=".5"></circle><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z"></path></svg>
                                </span>
                                Product Colors &amp; Swatches <span style="font-size: 11px; color: #64748B; font-weight: normal;">(Optional)</span>
                            </h3>
                            <p style="font-size: 12px; color: #64748B; margin: 3px 0 0 0;">
                                Optional: Add colors if this product has color variants. Type color name, select from picker, or enter HEX and RGB codes.
                            </p>
                        </div>
                        <button 
                            type="button" 
                            onclick="addColorRow()" 
                            class="btn-add-color"
                        >
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle;"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                            <span>Add Color</span>
                        </button>
                    </div>

                    <div id="colors-container" style="display: flex; flex-direction: column; gap: 12px;">
                        <!-- Dynamic color rows rendered here -->
                    </div>

                    <div id="no-colors-msg" style="padding: 24px; text-align: center; color: #64748B; font-size: 13px; background: #F8FAFC; border: 1px dashed #CBD5E1; border-radius: 10px; margin-top: 8px; display: <?= empty($existingColors) ? 'block' : 'none' ?>;">
                        No colors added yet. Click <strong>"+ Add Color"</strong> above to add available color variants for this product.
                    </div>
                </div>

                <!-- 5. Product Media (Direct File Upload & External URLs, Max 5 Images & Max 60s Video) -->
                <div class="product-form-card" style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 24px; width: 100%;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
                        <div>
                            <h3 style="font-size: 15px; font-weight: 700; color: #0F172A; margin-bottom: 4px; display: flex; align-items: center; gap: 8px;">
                                <span class="card-header-icon-bubble">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
                                </span>
                                Product Images
                                <span style="color: #EF4444;">*</span>
                            </h3>
                            <p style="font-size: 12.5px; color: var(--admin-muted); margin: 0;">
                                Select up to 5 images using direct file upload, external URLs, or both. The 1st image is the Main Thumbnail.
                            </p>
                        </div>
                        <div id="image-counter-badge" style="font-size: 12px; font-weight: 700; padding: 6px 14px; border-radius: 9999px; display: inline-flex; align-items: center; gap: 6px; transition: all 0.2s ease;">
                            0 / 5 Selected
                        </div>
                    </div>

                    <!-- Dual Input Row (Local File Upload + External URL) -->
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px; margin-bottom: 16px;" id="dual-image-inputs-container">
                        <!-- Method 1: Local File Upload -->
                        <div 
                            id="images-dropzone" 
                            class="image-upload-card"
                            onclick="triggerImageFilePicker()"
                        >
                            <div style="width: 36px; height: 36px; margin: 0 auto 10px; border-radius: 10px; background: #FFF7ED; color: #EA580C; display: flex; align-items: center; justify-content: center;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <polyline points="17 8 12 3 7 8"></polyline>
                                    <line x1="12" y1="3" x2="12" y2="15"></line>
                                </svg>
                            </div>
                            <div style="font-size: 14px; font-weight: 700; color: #0F172A; margin-bottom: 4px;">
                                Upload from Device
                            </div>
                            <div style="font-size: 12px; color: #64748B; line-height: 1.4;">
                                Drag &amp; drop or click to browse JPG, PNG, WEBP, GIF, AVIF <br>
                                <span style="font-size: 11px; color: #94A3B8;">(Max 10MB per image)</span>
                            </div>
                            <input 
                                type="file" 
                                id="product-images-input" 
                                name="product_images[]" 
                                multiple 
                                accept="image/jpeg,image/png,image/webp,image/gif,image/jfif,image/avif,image/svg+xml" 
                                style="display: none;"
                                onchange="handleImageFileSelection(this)"
                            >
                        </div>

                        <!-- Method 2: External Image URL -->
                        <div id="external-url-box" class="image-external-card">
                            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                                <div style="width: 36px; height: 36px; border-radius: 10px; background: #FFF7ED; color: #EA580C; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
                                        <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
                                    </svg>
                                </div>
                                <div>
                                    <div style="font-size: 14px; font-weight: 700; color: #0F172A;">
                                        Add External Image URL
                                    </div>
                                    <div style="font-size: 12px; color: #64748B;">
                                        Paste direct link from Unsplash, CDN, or Cloud Storage
                                    </div>
                                </div>
                            </div>
                            <div class="external-url-input-group" style="display: flex; gap: 8px; margin-top: 4px;">
                                <input 
                                    type="url" 
                                    id="external-image-url-input" 
                                    placeholder="https://images.unsplash.com/... or direct image link" 
                                    class="input-external-url"
                                    onkeydown="if(event.key === 'Enter') { event.preventDefault(); addExternalImageUrl(); }"
                                >
                                <button 
                                    type="button" 
                                    id="btn-add-external-url" 
                                    onclick="addExternalImageUrl()" 
                                    class="btn-submit-external-url"
                                >
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                                    <span>Add URL</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Maximum 5 Notice -->
                    <div id="max-images-notice" style="display: none; padding: 12px 16px; background: #FFFBEB; border: 1px solid #FDE68A; border-radius: 10px; color: #92400E; font-size: 12.5px; margin-bottom: 16px; align-items: center; gap: 10px;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#D97706" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                        <span><strong>Maximum 5 images reached.</strong> To add another image or URL, please remove an existing card below first.</span>
                    </div>

                    <!-- Image Previews Grid (5 Slots) -->
                    <div id="image-previews-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 14px; margin-top: 14px;">
                        <?php if (!empty($images)): ?>
                            <?php foreach ($images as $idx => $img): ?>
                                <div class="gallery-image-card <?= $idx === 0 ? 'is-main-thumbnail' : '' ?>" data-source="existing" data-path="<?= \App\Core\View::e($img->image_path) ?>">
                                    <input type="hidden" name="existing_images[]" value="<?= \App\Core\View::e($img->image_path) ?>">
                                    <input type="hidden" name="image_order[]" value="existing:<?= \App\Core\View::e($img->image_path) ?>">
                                    
                                    <div style="height: 110px; width: 100%; background: #F8FAFC; overflow: hidden; position: relative;">
                                        <img src="<?= \App\Core\View::e(asset($img->image_path)) ?>" alt="" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                                        <span class="img-source-badge" style="position: absolute; top: 6px; left: 6px; font-size: 9.5px; font-weight: 700; padding: 2px 7px; border-radius: 5px; background: rgba(15, 23, 42, 0.82); color: <?= str_starts_with($img->image_path, 'http') ? '#FDBA74' : '#86EFAC' ?>; backdrop-filter: blur(4px); display: inline-flex; align-items: center; gap: 4px;">
                                            <?php if (str_starts_with($img->image_path, 'http')): ?>
                                                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path></svg>
                                                External
                                            <?php else: ?>
                                                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                                                Upload
                                            <?php endif; ?>
                                        </span>
                                    </div>

                                    <div class="img-slot-badge" style="padding: 6px 8px; font-size: 11px; font-weight: 700; text-align: center; border-top: 1px solid #E2E8F0; border-bottom: 1px solid #E2E8F0; background: <?= $idx === 0 ? '#FFF7ED' : '#F8FAFC' ?>; color: <?= $idx === 0 ? '#EA580C' : '#64748B' ?>;">
                                        <?php if ($idx === 0): ?>
                                            <span style="display: inline-flex; align-items: center; justify-content: center; gap: 4px;">
                                                <svg width="11" height="11" viewBox="0 0 24 24" fill="#EA580C" stroke="#EA580C" stroke-width="1.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                                                Main Thumbnail
                                            </span>
                                        <?php else: ?>
                                            Gallery #<?= $idx + 1 ?>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Controls: Move left, Move right, Remove -->
                                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 6px 8px; background: #FFFFFF;">
                                        <div style="display: flex; gap: 4px;">
                                            <button type="button" class="btn-move-left" onclick="moveImageCard(this, -1)" style="width: 26px; height: 26px; border-radius: 6px; background: #F1F5F9; border: 1px solid #CBD5E1; color: #334155; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.15s;" data-tooltip="Move towards Thumbnail">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                                            </button>
                                            <button type="button" class="btn-move-right" onclick="moveImageCard(this, 1)" style="width: 26px; height: 26px; border-radius: 6px; background: #F1F5F9; border: 1px solid #CBD5E1; color: #334155; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.15s;" data-tooltip="Move right">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                            </button>
                                        </div>
                                        <button type="button" onclick="removeImageCard(this)" style="width: 26px; height: 26px; border-radius: 6px; background: #FEE2E2; border: 1px solid #FECACA; color: #DC2626; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.15s;" data-tooltip="Remove Image">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <!-- B. Product Video Upload (Max 60 Seconds) -->
                    <div style="margin-top: 24px; padding-top: 20px; border-top: 1px solid var(--admin-border);">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; flex-wrap: wrap; gap: 8px;">
                            <label style="font-size: 15px; font-weight: 700; color: #0F172A; display: flex; align-items: center; gap: 8px;">
                                <span class="card-header-icon-bubble">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polygon points="23 7 16 12 23 17 23 7"></polygon><rect x="1" y="5" width="15" height="14" rx="2" ry="2"></rect></svg>
                                </span>
                                Product Video
                                <span style="font-size: 11.5px; color: var(--admin-muted); font-weight: 500;">(Optional • Max 60 Seconds duration)</span>
                            </label>
                            <span id="video-status-badge" style="font-size: 11.5px; color: var(--admin-muted); font-weight: 600;">
                                <?= !empty($product->video) ? '<span style="display:inline-flex;align-items:center;gap:4px;color:#10B981;"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg> Current video saved</span>' : 'No video selected' ?>
                            </span>
                        </div>

                        <div style="display: flex; gap: 16px; align-items: flex-start; flex-wrap: wrap;">
                            <div style="flex: 1; min-width: 260px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 16px;">
                                <input 
                                    type="file" 
                                    id="product-video-input" 
                                    name="product_video" 
                                    accept="video/mp4,video/webm,video/quicktime,video/ogg" 
                                    onchange="handleVideoFileSelection(this)"
                                    style="width: 100%; padding: 10px 12px; background: #FFFFFF; border: 1px solid #CBD5E1; border-radius: 8px; color: #0F172A; font-size: 12.5px; cursor: pointer;"
                                >
                                <span style="font-size: 11.5px; color: #64748B; margin-top: 8px; display: block;">
                                    Supported formats: MP4, WebM, MOV. Maximum duration: <strong>60 seconds</strong>.
                                </span>
                            </div>

                            <!-- Video Preview Player Container -->
                            <div id="video-preview-container" style="width: 260px; max-width: 100%; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 12px; display: <?= !empty($product->video) ? 'block' : 'none' ?>;">
                                <video id="video-player" controls style="width: 100%; max-height: 140px; border-radius: 8px; background: #000;">
                                    <source id="video-source" src="<?= \App\Core\View::e($product->video ?? '') ?>" type="video/mp4">
                                </video>
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 8px;">
                                    <span id="video-duration-info" style="font-size: 11.5px; color: #10B981; font-weight: 700;">
                                        <?= !empty($product->video) ? 'Saved Product Video' : '' ?>
                                    </span>
                                    <?php if ($isEdit && !empty($product->video)): ?>
                                        <label style="font-size: 11.5px; color: #EF4444; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 4px;">
                                            <input type="checkbox" name="remove_video" value="1"> Remove
                                        </label>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- 6. Publishing & Status -->
                <div class="product-form-card" style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 14px; padding: 24px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03); width: 100%;">
                    <h3 style="font-size: 15px; font-weight: 700; color: #0F172A; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                        <span class="card-header-icon-bubble">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
                        </span>
                        Publishing &amp; Status
                    </h3>

                    <div class="form-grid-auto-col" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; align-items: center;">
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: #1E293B; margin-bottom: 6px;">
                                Catalog Status <span style="color: #EF4444;">*</span>
                            </label>
                            <select 
                                name="status" 
                                required
                                style="width: 100%; padding: 10px 14px; background: #FFFFFF; border: 1px solid #CBD5E1; border-radius: 8px; color: #0F172A; font-size: 13.5px; cursor: pointer;"
                            >
                                <option value="published" <?= (!empty($product->status) && $product->status === 'published') ? 'selected' : '' ?>>Live in Store</option>
                                <option value="draft" <?= (empty($product->status) || $product->status === 'draft') ? 'selected' : '' ?>>Draft</option>
                            </select>
                        </div>

                        <!-- Best Seller Badge Option -->
                        <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 14px 18px;">
                            <label style="display: flex; align-items: flex-start; gap: 12px; cursor: pointer; margin: 0;">
                                <input 
                                    type="checkbox" 
                                    name="is_bestseller" 
                                    value="1" 
                                    <?= (!empty($product->is_bestseller) || old('is_bestseller')) ? 'checked' : '' ?>
                                    style="width: 18px; height: 18px; margin-top: 2px; accent-color: #10B981; cursor: pointer; flex-shrink: 0;"
                                >
                                <div>
                                    <span style="font-size: 13.5px; font-weight: 700; color: #0F172A; display: flex; align-items: center; gap: 8px;">
                                        Best Seller Badge
                                        <span style="background: #DCFCE7; color: #166534; font-size: 10.5px; font-weight: 700; padding: 2px 8px; border-radius: 9999px; border: 1px solid #BBF7D0;">
                                            Best Seller
                                        </span>
                                    </span>
                                    <span style="font-size: 12px; color: #64748B; margin-top: 4px; display: block; line-height: 1.4;">
                                        Tick this box to display the green &ldquo;Best Seller&rdquo; badge on this product's card and details page.
                                    </span>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- 7. Inventory Management -->
                <div class="product-form-card" style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 14px; padding: 24px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03); width: 100%;">
                    <h3 style="font-size: 15px; font-weight: 700; color: #0F172A; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                        <span class="card-header-icon-bubble">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                        </span>
                        Inventory Management
                    </h3>

                    <div class="form-grid-auto-col" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: #1E293B; margin-bottom: 6px;">
                                Total Stock In Hand <span style="color: #EF4444;">*</span>
                            </label>
                            <input 
                                type="number" 
                                min="0" 
                                name="stock" 
                                required
                                value="<?= \App\Core\View::e(old('stock', isset($product->stock) ? (int)$product->stock : 10)) ?>" 
                                style="width: 100%; padding: 10px 14px; background: #FFFFFF; border: 1px solid #CBD5E1; border-radius: 8px; color: #0F172A; font-size: 14px; font-weight: 700;"
                            >
                        </div>

                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: #1E293B; margin-bottom: 6px;">
                                Low Stock Alert Threshold <span style="font-size: 11px; color: #64748B; font-weight: normal;">(Optional)</span>
                            </label>
                            <?php
                            $fallbackStockThreshold = (int) (function_exists('setting') ? setting('default_stock_threshold', 5) : 5);
                            if ($fallbackStockThreshold <= 0) {
                                $fallbackStockThreshold = 5;
                            }
                            $currentStockThreshold = (isset($product->low_stock_threshold) && $product->low_stock_threshold !== '' && $product->low_stock_threshold !== null)
                                ? (int) $product->low_stock_threshold
                                : $fallbackStockThreshold;
                            ?>
                            <input 
                                type="number" 
                                min="1" 
                                name="low_stock_threshold" 
                                id="product-low-stock-threshold"
                                value="<?= $currentStockThreshold ?>" 
                                placeholder="<?= $fallbackStockThreshold ?>"
                                style="width: 100%; padding: 10px 14px; background: #FFFFFF; border: 1px solid #CBD5E1; border-radius: 8px; color: #0F172A; font-size: 13.5px;"
                            >
                            <span style="font-size: 11px; color: #64748B; margin-top: 4px; display: block;">
                                Alerts trigger on dashboard when stock drops to or below this number (Default from Settings: <?= $fallbackStockThreshold ?>)
                            </span>
                        </div>
                    </div>
                </div>

            <!-- Bottom Save / Discard Action Bar -->
            <div class="product-form-bottom-bar" style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 14px; padding: 18px 24px; display: flex; justify-content: space-between; align-items: center; margin-top: 12px; box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04); flex-wrap: wrap; gap: 12px;">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <span style="font-size: 13.5px; color: #475569;">
                        <?= $isEdit ? 'Editing: <strong style="color: #0F172A;">' . \App\Core\View::e($product->name) . '</strong>' : 'Creating: <strong style="color: #0F172A;">New Tech Product</strong>' ?>
                    </span>
                    <span id="form-dirty-status-badge" style="display: none; padding: 3px 10px; border-radius: 9999px; background: #FFFBEB; color: #D97706; font-size: 11.5px; font-weight: 700; border: 1px solid #FDE68A; align-items: center; gap: 5px;">
                        <span style="display: inline-block; width: 6px; height: 6px; border-radius: 50%; background: #F59E0B;"></span>
                        Unsaved Changes
                    </span>
                </div>
                <div style="display: flex; gap: 10px; align-items: center;">
                    <button type="button" class="btn-cancel-product" onclick="handleProductFormLeave('<?= url('/admin/products') ?>')" style="background: #FFFFFF; border: 1px solid #CBD5E1; color: #334155; padding: 9px 18px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.15s ease; display: inline-flex; align-items: center; gap: 6px;" onmouseover="this.style.background='#F8FAFC'; this.style.borderColor='#94A3B8';" onmouseout="this.style.background='#FFFFFF'; this.style.borderColor='#CBD5E1';">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                        <span>Close / Discard</span>
                    </button>
                    <button type="submit" form="product-form" class="btn-submit-product" <?= empty($categories) ? 'disabled title="Please create a category first" style="background: #94A3B8; color: #FFFFFF; border: none; padding: 9px 24px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: not-allowed; display: inline-flex; align-items: center; gap: 8px;"' : 'style="background: #F97316; background: linear-gradient(135deg, #F97316 0%, #EA580C 100%); color: #FFF; border: none; padding: 9px 24px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; transition: all 0.15s ease; box-shadow: 0 4px 12px rgba(249, 115, 22, 0.3); display: inline-flex; align-items: center; gap: 8px;" onmouseover="this.style.transform=\'translateY(-1px)\'; this.style.boxShadow=\'0 6px 16px rgba(249, 115, 22, 0.4)\';" onmouseout="this.style.transform=\'none\'; this.style.boxShadow=\'0 4px 12px rgba(249, 115, 22, 0.3)\';"' ?>>
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                        <span><?= $isEdit ? 'Update Product' : 'Save & Publish' ?></span>
                    </button>
                </div>
            </div>

        </div>
    </form>
</div>

<!-- Hidden video test element for duration measurement -->
<video id="video-duration-tester" style="display: none;"></video>

<script>
    // ----------------------------------------------------
    // Product Form Dirty Tracking & State Management (Global)
    // ----------------------------------------------------
    var isFormSubmitting = false;
    var initialFormSnapshot = null;
    var isEditMode = <?= $isEdit ? 'true' : 'false' ?>;

    // ----------------------------------------------------
    // 1. Live Discount Calculator in BDT (৳)
    // ----------------------------------------------------
    // Prevent accidental trackpad / mouse-wheel decrementing on all number inputs during scrolling
    document.addEventListener('wheel', function(e) {
        if (document.activeElement && document.activeElement.type === 'number') {
            document.activeElement.blur();
        }
    }, { passive: true });

    document.querySelectorAll('input[type="number"]').forEach(function(input) {
        input.addEventListener('wheel', function(e) {
            e.preventDefault();
        }, { passive: false });
    });

    function calculateDiscount() {
        const priceInput = document.getElementById('product-price');
        const salePriceInput = document.getElementById('product-sale-price');
        const badge = document.getElementById('discount-badge');

        const price = parseFloat(priceInput.value) || 0;
        const salePrice = parseFloat(salePriceInput.value) || 0;

        if (salePrice > 0 && salePrice < price) {
            const pct = Math.round(((price - salePrice) / price) * 100);
            const savings = Math.round(price - salePrice);
            badge.innerText = '-' + pct + '% (৳ ' + savings.toLocaleString() + ' OFF)';
            badge.style.color = '#10B981';
        } else {
            badge.innerText = 'No Discount';
            badge.style.color = 'var(--admin-muted)';
        }
    }

    // ----------------------------------------------------
    // 2. Auto-generate SKU & Slug
    // ----------------------------------------------------
    function generateRandomSku() {
        const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        let code = '';
        for (let i = 0; i < 6; i++) {
            code += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        document.getElementById('product-sku').value = 'TECH-' + code;
    }

    const nameInput = document.getElementById('product-name');
    const slugInput = document.getElementById('product-slug');

    function textToSlug(text) {
        return text
            .toString()
            .toLowerCase()
            .trim()
            .replace(/[^\w\s-]/g, '')     // remove non-word characters except spaces & dashes
            .replace(/[\s_-]+/g, '-')     // replace spaces and underscores with a hyphen
            .replace(/^-+|-+$/g, '');     // trim leading & trailing hyphens
    }

    if (nameInput && slugInput) {
        nameInput.addEventListener('input', function() {
            slugInput.value = textToSlug(this.value);
        });
    }

    // ----------------------------------------------------
    // 3. Multi-Color Manager (Real-time 2-Way Sync for HEX, RGB & Picker)
    // ----------------------------------------------------
    let colorCounter = 0;

    function parseHex(raw) {
        if (!raw) return null;
        let s = raw.toString().trim();
        if (s.startsWith('#')) s = s.slice(1);
        if (/^[0-9a-fA-F]{3}$/.test(s)) {
            const r = s[0] + s[0];
            const g = s[1] + s[1];
            const b = s[2] + s[2];
            return ('#' + r + g + b).toLowerCase();
        }
        if (/^[0-9a-fA-F]{6}$/.test(s)) {
            return ('#' + s).toLowerCase();
        }
        return null;
    }

    function parseRgb(raw) {
        if (!raw) return null;
        let s = raw.toString().trim();
        s = s.replace(/^rgba?\s*\(/i, '').replace(/\)$/, '');
        const parts = s.split(/[\s,]+/).filter(Boolean);
        if (parts.length >= 3) {
            const r = parseInt(parts[0], 10);
            const g = parseInt(parts[1], 10);
            const b = parseInt(parts[2], 10);
            if (!isNaN(r) && !isNaN(g) && !isNaN(b)) {
                const cr = Math.max(0, Math.min(255, r));
                const cg = Math.max(0, Math.min(255, g));
                const cb = Math.max(0, Math.min(255, b));
                const hex = '#' + [cr, cg, cb].map(x => x.toString(16).padStart(2, '0')).join('');
                return {
                    hex: hex.toLowerCase(),
                    rgb: `rgb(${cr}, ${cg}, ${cb})`
                };
            }
        }
        return null;
    }

    function detectColor(raw) {
        if (!raw) return null;
        const s = raw.toString().trim();
        // 1. Try Hex (3-digit or 6-digit)
        const hex = parseHex(s);
        if (hex) {
            const num = parseInt(hex.slice(1), 16);
            return {
                hex: hex,
                rgb: `rgb(${(num >> 16) & 255}, ${(num >> 8) & 255}, ${num & 255})`
            };
        }
        // 2. Try RGB (rgb(r,g,b) or r,g,b or r g b)
        const rgb = parseRgb(s);
        if (rgb) return rgb;

        // 3. Try Named CSS Color (e.g. red, blue, silver, black, gold)
        if (/^[a-zA-Z]{3,}$/.test(s)) {
            const dummy = document.createElement('div');
            dummy.style.color = s.toLowerCase();
            if (dummy.style.color) {
                document.body.appendChild(dummy);
                const cs = window.getComputedStyle(dummy).color;
                document.body.removeChild(dummy);
                if (cs) {
                    const fromComputed = parseRgb(cs);
                    if (fromComputed) return fromComputed;
                }
            }
        }
        return null;
    }

    function addColorRow(name = '', hex = '#F97316', rgb = '') {
        const container = document.getElementById('colors-container');
        const noMsg = document.getElementById('no-colors-msg');
        if (noMsg) noMsg.style.display = 'none';

        const idx = colorCounter++;
        const detected = detectColor(hex) || { hex: '#F97316', rgb: 'rgb(249, 115, 22)' };
        const initHex = detected.hex;
        const initRgb = rgb || detected.rgb;

        const row = document.createElement('div');
        row.className = 'color-row-item color-row-box';
        row.id = 'color-row-' + idx;

        row.innerHTML = `
            <!-- Color Swatch & Native Picker -->
            <div class="color-picker-wrap" style="display: flex; align-items: center; gap: 8px;">
                <div id="swatch-circle-${idx}" style="width: 34px; height: 34px; border-radius: 50%; background: ${initHex}; border: 2px solid #CBD5E1; box-shadow: 0 1px 4px rgba(0,0,0,0.12); flex-shrink: 0; transition: background 0.15s ease;"></div>
                <input 
                    type="color" 
                    id="picker-input-${idx}" 
                    value="${initHex}" 
                    oninput="syncFromColorPicker(${idx}, this.value)"
                    onchange="syncFromColorPicker(${idx}, this.value)"
                    style="width: 32px; height: 32px; border: 1px solid #CBD5E1; border-radius: 6px; background: #FFFFFF; cursor: pointer; padding: 2px;"
                    data-tooltip="Click to pick color visually"
                >
            </div>

            <!-- Color Name -->
            <div class="color-name-wrap" style="flex: 2; min-width: 140px;">
                <input 
                    type="text" 
                    name="colors[${idx}][name]" 
                    value="${escapeHtml(name)}" 
                    placeholder="Color Name (e.g. Space Black)" 
                    class="color-row-input"
                >
            </div>

            <!-- HEX Code Input -->
            <div class="color-hex-wrap" style="flex: 1.2; min-width: 110px;">
                <input 
                    type="text" 
                    id="hex-input-${idx}"
                    name="colors[${idx}][hex]" 
                    value="${initHex.toUpperCase()}" 
                    placeholder="#FFFFFF" 
                    class="color-row-input"
                    style="font-family: monospace;"
                    oninput="syncFromHexInput(${idx}, this.value)"
                    onchange="syncFromHexInput(${idx}, this.value)"
                    onkeyup="syncFromHexInput(${idx}, this.value)"
                >
            </div>

            <!-- RGB Code Input -->
            <div class="color-rgb-wrap" style="flex: 1.5; min-width: 140px;">
                <input 
                    type="text" 
                    id="rgb-input-${idx}"
                    name="colors[${idx}][rgb]" 
                    value="${escapeHtml(initRgb)}" 
                    placeholder="rgb(37, 99, 235) or 37, 99, 235" 
                    class="color-row-input"
                    style="font-family: monospace;"
                    oninput="syncFromRgbInput(${idx}, this.value)"
                    onchange="syncFromRgbInput(${idx}, this.value)"
                    onkeyup="syncFromRgbInput(${idx}, this.value)"
                >
            </div>

            <!-- Delete Button -->
            <div class="color-remove-wrap" style="display: flex; align-items: center; justify-content: center;">
                <button 
                    type="button" 
                    onclick="removeColorRow(${idx})" 
                    class="btn-remove-color"
                    data-tooltip="Remove Color"
                >
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
        `;

        container.appendChild(row);
    }

    function syncFromColorPicker(idx, hex) {
        const color = detectColor(hex);
        const swatch = document.getElementById('swatch-circle-' + idx);
        const hexInput = document.getElementById('hex-input-' + idx);
        const rgbInput = document.getElementById('rgb-input-' + idx);

        if (color) {
            if (swatch) swatch.style.background = color.hex;
            if (hexInput) hexInput.value = color.hex.toUpperCase();
            if (rgbInput) rgbInput.value = color.rgb;
        }
    }

    function syncFromHexInput(idx, rawHex) {
        const color = detectColor(rawHex);
        const swatch = document.getElementById('swatch-circle-' + idx);
        const picker = document.getElementById('picker-input-' + idx);
        const rgbInput = document.getElementById('rgb-input-' + idx);

        if (color) {
            if (swatch) swatch.style.background = color.hex;
            if (picker) picker.value = color.hex;
            if (rgbInput) rgbInput.value = color.rgb;
        }
    }

    function syncFromRgbInput(idx, rawRgb) {
        const color = detectColor(rawRgb);
        const swatch = document.getElementById('swatch-circle-' + idx);
        const picker = document.getElementById('picker-input-' + idx);
        const hexInput = document.getElementById('hex-input-' + idx);

        if (color) {
            if (swatch) swatch.style.background = color.hex;
            if (picker) picker.value = color.hex;
            if (hexInput) hexInput.value = color.hex.toUpperCase();
        }
    }

    function removeColorRow(idx) {
        const row = document.getElementById('color-row-' + idx);
        if (row) row.remove();
        const container = document.getElementById('colors-container');
        const noMsg = document.getElementById('no-colors-msg');
        if (container.children.length === 0 && noMsg) {
            noMsg.style.display = 'block';
        }
    }

    // Populate existing colors on page load
    const preloadedColors = <?= json_encode($existingColors, JSON_UNESCAPED_UNICODE) ?>;
    if (Array.isArray(preloadedColors) && preloadedColors.length > 0) {
        preloadedColors.forEach(c => {
            addColorRow(c.name || '', c.hex || '#F97316', c.rgb || '');
        });
    }

    // ----------------------------------------------------
    // 4. Dual Image Upload & External URL Handler (Max 5)
    // ----------------------------------------------------
    let uploadedFilesDT = new DataTransfer();

    function triggerImageFilePicker() {
        const previewGrid = document.getElementById('image-previews-grid');
        const currentCount = previewGrid ? previewGrid.querySelectorAll('.gallery-image-card').length : 0;
        if (currentCount >= 5) {
            alert('Maximum 5 images reached. Please remove an existing image first.');
            return;
        }
        document.getElementById('product-images-input').click();
    }

    function updateImageBadge() {
        const previewGrid = document.getElementById('image-previews-grid');
        const cards = previewGrid ? Array.from(previewGrid.querySelectorAll('.gallery-image-card')) : [];
        const totalSelectedImages = cards.length;
        
        const badge = document.getElementById('image-counter-badge');
        if (badge) {
            if (totalSelectedImages === 0) {
                badge.innerHTML = `<span style="width: 7px; height: 7px; border-radius: 50%; background: #EF4444; display: inline-block;"></span> 0 / 5 Selected (Min 1 required)`;
                badge.style.background = '#FEF2F2';
                badge.style.color = '#DC2626';
                badge.style.border = '1px solid #FECACA';
            } else if (totalSelectedImages >= 5) {
                badge.innerHTML = `<span style="display: inline-flex; align-items: center; gap: 4px;"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg> 5 / 5 Max Reached</span>`;
                badge.style.background = '#ECFDF5';
                badge.style.color = '#059669';
                badge.style.border = '1px solid #A7F3D0';
            } else {
                badge.innerHTML = `<span style="width: 7px; height: 7px; border-radius: 50%; background: #F97316; display: inline-block;"></span> ${totalSelectedImages} / 5 Selected`;
                badge.style.background = '#FFF7ED';
                badge.style.color = '#EA580C';
                badge.style.border = '1px solid #FFEDD5';
            }
        }

        // Toggle Max Notice & Input controls
        const maxNotice = document.getElementById('max-images-notice');
        const dropzone = document.getElementById('images-dropzone');
        const urlInput = document.getElementById('external-image-url-input');
        const btnAddUrl = document.getElementById('btn-add-external-url');

        if (totalSelectedImages >= 5) {
            if (maxNotice) maxNotice.style.display = 'flex';
            if (dropzone) {
                dropzone.style.opacity = '0.45';
                dropzone.style.pointerEvents = 'none';
            }
            if (urlInput) urlInput.disabled = true;
            if (btnAddUrl) btnAddUrl.disabled = true;
        } else {
            if (maxNotice) maxNotice.style.display = 'none';
            if (dropzone) {
                dropzone.style.opacity = '1';
                dropzone.style.pointerEvents = 'auto';
            }
            if (urlInput) urlInput.disabled = false;
            if (btnAddUrl) btnAddUrl.disabled = false;
        }

        // Update Slot Badges & Move button states
        cards.forEach((card, i) => {
            const isMain = (i === 0);
            if (isMain) {
                card.classList.add('is-main-thumbnail');
            } else {
                card.classList.remove('is-main-thumbnail');
            }

            const slotBadge = card.querySelector('.img-slot-badge');
            if (slotBadge) {
                if (isMain) {
                    slotBadge.innerHTML = '<span style="display: inline-flex; align-items: center; justify-content: center; gap: 4px;"><svg width="11" height="11" viewBox="0 0 24 24" fill="#EA580C" stroke="#EA580C" stroke-width="1.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg> Main Thumbnail</span>';
                    slotBadge.style.background = '#FFF7ED';
                    slotBadge.style.color = '#EA580C';
                    slotBadge.style.fontWeight = '800';
                } else {
                    slotBadge.innerHTML = `Gallery #${i + 1}`;
                    slotBadge.style.background = '#F8FAFC';
                    slotBadge.style.color = '#64748B';
                    slotBadge.style.fontWeight = '600';
                }
            }

            const btnLeft = card.querySelector('.btn-move-left');
            const btnRight = card.querySelector('.btn-move-right');
            if (btnLeft) {
                btnLeft.disabled = (i === 0);
                btnLeft.style.opacity = (i === 0) ? '0.35' : '1';
                btnLeft.style.cursor = (i === 0) ? 'not-allowed' : 'pointer';
            }
            if (btnRight) {
                btnRight.disabled = (i === cards.length - 1);
                btnRight.style.opacity = (i === cards.length - 1) ? '0.35' : '1';
                btnRight.style.cursor = (i === cards.length - 1) ? 'not-allowed' : 'pointer';
            }
        });

        if (typeof updateDirtyBadge === 'function') {
            updateDirtyBadge();
        }
    }

    function addExternalImageUrl() {
        const input = document.getElementById('external-image-url-input');
        if (!input) return;
        const rawUrl = input.value.trim();
        if (!rawUrl) {
            alert('Please enter or paste an image URL.');
            input.focus();
            return;
        }

        if (!rawUrl.startsWith('http://') && !rawUrl.startsWith('https://') && !rawUrl.startsWith('//')) {
            alert('Please enter a valid web image URL starting with http:// or https://');
            input.focus();
            return;
        }

        const previewGrid = document.getElementById('image-previews-grid');
        const currentCount = previewGrid ? previewGrid.querySelectorAll('.gallery-image-card').length : 0;
        if (currentCount >= 5) {
            alert('Maximum 5 images reached. Please remove an existing image first.');
            return;
        }

        const card = document.createElement('div');
        card.className = 'gallery-image-card';
        card.dataset.source = 'external';
        card.dataset.url = rawUrl;

        const safeUrl = rawUrl.replace(/"/g, '&quot;');
        card.innerHTML = `
            <input type="hidden" name="external_image_urls[]" value="${safeUrl}">
            <input type="hidden" name="image_order[]" value="ext:${safeUrl}">
            <div style="height: 110px; width: 100%; background: #F8FAFC; overflow: hidden; position: relative;">
                <img src="${safeUrl}" alt="" style="width: 100%; height: 100%; object-fit: cover; display: block;" onerror="this.src='/assets/images/placeholder.svg'; this.title='Image could not be loaded';">
                <span class="img-source-badge" style="position: absolute; top: 6px; left: 6px; font-size: 9.5px; font-weight: 700; padding: 2px 7px; border-radius: 5px; background: rgba(15, 23, 42, 0.82); color: #FDBA74; backdrop-filter: blur(4px); display: inline-flex; align-items: center; gap: 4px;">
                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path></svg> External
                </span>
            </div>
            <div class="img-slot-badge" style="padding: 6px 8px; font-size: 11px; font-weight: 700; text-align: center; border-top: 1px solid #E2E8F0; border-bottom: 1px solid #E2E8F0; background: #F8FAFC; color: #64748B;">
                Gallery
            </div>
            <div style="display: flex; justify-content: space-between; align-items: center; padding: 6px 8px; background: #FFFFFF;">
                <div style="display: flex; gap: 4px;">
                    <button type="button" class="btn-move-left" onclick="moveImageCard(this, -1)" style="width: 26px; height: 26px; border-radius: 6px; background: #F1F5F9; border: 1px solid #CBD5E1; color: #334155; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.15s;" data-tooltip="Move towards Thumbnail">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                    </button>
                    <button type="button" class="btn-move-right" onclick="moveImageCard(this, 1)" style="width: 26px; height: 26px; border-radius: 6px; background: #F1F5F9; border: 1px solid #CBD5E1; color: #334155; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.15s;" data-tooltip="Move right">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                    </button>
                </div>
                <button type="button" onclick="removeImageCard(this)" style="width: 26px; height: 26px; border-radius: 6px; background: #FEE2E2; border: 1px solid #FECACA; color: #DC2626; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.15s;" data-tooltip="Remove Image">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
        `;

        previewGrid.appendChild(card);
        input.value = '';
        updateImageBadge();
    }

    function handleImageFileSelection(source) {
        let files = [];
        if (source instanceof FileList || Array.isArray(source)) {
            files = Array.from(source);
        } else if (source && source.files) {
            files = Array.from(source.files);
        }
        if (!files || files.length === 0) return;

        const previewGrid = document.getElementById('image-previews-grid');
        const currentCount = previewGrid ? previewGrid.querySelectorAll('.gallery-image-card').length : 0;
        const availableSlots = 5 - currentCount;

        if (availableSlots <= 0) {
            alert('You can upload a maximum of 5 images per product. Please remove an existing image first.');
            const fileInput = document.getElementById('product-images-input');
            if (fileInput) fileInput.value = '';
            return;
        }

        if (files.length > availableSlots) {
            alert(`You can only add ${availableSlots} more image(s). Only the first ${availableSlots} file(s) will be added.`);
        }

        const filesToProcess = files.slice(0, availableSlots);

        filesToProcess.forEach(file => {
            const validExts = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'jfif', 'avif', 'svg'];
            const ext = file.name.split('.').pop().toLowerCase();
            if (!validExts.includes(ext) && !file.type.startsWith('image/')) {
                alert(`"${file.name}" is not a supported image file format.`);
                return;
            }

            if (file.size > 10 * 1024 * 1024) {
                alert(`"${file.name}" exceeds the 10MB maximum file size limit.`);
                return;
            }

            uploadedFilesDT.items.add(file);
            const reader = new FileReader();
            reader.onload = function(e) {
                const card = document.createElement('div');
                card.className = 'gallery-image-card';
                card.dataset.source = 'file';
                card.dataset.fileName = file.name;
                card.dataset.fileSize = file.size;

                card.innerHTML = `
                    <input type="hidden" name="image_order[]" value="file:new">
                    <div style="height: 110px; width: 100%; background: #F8FAFC; overflow: hidden; position: relative;">
                        <img src="${e.target.result}" alt="" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                        <span class="img-source-badge" style="position: absolute; top: 6px; left: 6px; font-size: 9.5px; font-weight: 700; padding: 2px 7px; border-radius: 5px; background: rgba(15, 23, 42, 0.82); color: #86EFAC; backdrop-filter: blur(4px); display: inline-flex; align-items: center; gap: 4px;">
                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg> Upload
                        </span>
                    </div>
                    <div class="img-slot-badge" style="padding: 6px 8px; font-size: 11px; font-weight: 700; text-align: center; border-top: 1px solid #E2E8F0; border-bottom: 1px solid #E2E8F0; background: #F8FAFC; color: #64748B;">
                        Gallery
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 6px 8px; background: #FFFFFF;">
                        <div style="display: flex; gap: 4px;">
                            <button type="button" class="btn-move-left" onclick="moveImageCard(this, -1)" style="width: 26px; height: 26px; border-radius: 6px; background: #F1F5F9; border: 1px solid #CBD5E1; color: #334155; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.15s;" data-tooltip="Move towards Thumbnail">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                            </button>
                            <button type="button" class="btn-move-right" onclick="moveImageCard(this, 1)" style="width: 26px; height: 26px; border-radius: 6px; background: #F1F5F9; border: 1px solid #CBD5E1; color: #334155; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.15s;" data-tooltip="Move right">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            </button>
                        </div>
                        <button type="button" onclick="removeImageCard(this)" style="width: 26px; height: 26px; border-radius: 6px; background: #FEE2E2; border: 1px solid #FECACA; color: #DC2626; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.15s;" data-tooltip="Remove Image">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                        </button>
                    </div>
                `;

                previewGrid.appendChild(card);
                updateImageBadge();
            };
            reader.readAsDataURL(file);
        });

        const fileInput = document.getElementById('product-images-input');
        if (fileInput) {
            try {
                fileInput.files = uploadedFilesDT.files;
            } catch (err) {}
        }
        updateImageBadge();
    }

    // Setup Drag & Drop listeners on #images-dropzone
    const imagesDropzone = document.getElementById('images-dropzone');
    if (imagesDropzone) {
        ['dragenter', 'dragover'].forEach(eventName => {
            imagesDropzone.addEventListener(eventName, function(e) {
                e.preventDefault();
                e.stopPropagation();
                imagesDropzone.style.borderColor = '#F97316';
                imagesDropzone.style.backgroundColor = 'rgba(249, 115, 22, 0.08)';
            });
        });

        ['dragleave', 'dragend'].forEach(eventName => {
            imagesDropzone.addEventListener(eventName, function(e) {
                e.preventDefault();
                e.stopPropagation();
                imagesDropzone.style.borderColor = '';
                imagesDropzone.style.backgroundColor = '';
            });
        });

        imagesDropzone.addEventListener('drop', function(e) {
            e.preventDefault();
            e.stopPropagation();
            imagesDropzone.style.borderColor = '';
            imagesDropzone.style.backgroundColor = '';
            if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                handleImageFileSelection(e.dataTransfer.files);
            }
        });
    }

    // Prevent default drag & drop on window so dropping an image doesn't open the image and refresh page
    window.addEventListener('dragover', function(e) { e.preventDefault(); }, false);
    window.addEventListener('drop', function(e) { e.preventDefault(); }, false);

    function removeImageCard(btn) {
        const card = btn.closest('.gallery-image-card');
        if (!card) return;

        if (card.dataset.source === 'file') {
            const fileName = card.dataset.fileName;
            const fileSize = card.dataset.fileSize;
            const newDT = new DataTransfer();
            for (let i = 0; i < uploadedFilesDT.files.length; i++) {
                const f = uploadedFilesDT.files[i];
                if (f.name === fileName && String(f.size) === String(fileSize)) {
                    // Skip removed file
                    continue;
                }
                newDT.items.add(f);
            }
            uploadedFilesDT = newDT;
            const fileInput = document.getElementById('product-images-input');
            if (fileInput) fileInput.files = uploadedFilesDT.files;
        }

        card.remove();
        updateImageBadge();
    }

    function moveImageCard(btn, direction) {
        const card = btn.closest('.gallery-image-card');
        if (!card) return;
        const parent = card.parentElement;

        if (direction === -1 && card.previousElementSibling) {
            parent.insertBefore(card, card.previousElementSibling);
        } else if (direction === 1 && card.nextElementSibling) {
            parent.insertBefore(card.nextElementSibling, card);
        }
        updateImageBadge();
    }

    // Initialize badge on page load
    updateImageBadge();

    // ----------------------------------------------------
    // 5. Video File Upload Handler (Strict Max 60 Seconds)
    // ----------------------------------------------------
    function handleVideoFileSelection(input) {
        const file = input.files[0];
        if (!file) return;

        const durationInfo = document.getElementById('video-duration-info');
        const videoStatus = document.getElementById('video-status-badge');
        const playerContainer = document.getElementById('video-preview-container');
        const videoPlayer = document.getElementById('video-player');
        const videoSource = document.getElementById('video-source');
        const tester = document.getElementById('video-duration-tester');

        const objectUrl = URL.createObjectURL(file);
        tester.src = objectUrl;

        tester.onloadedmetadata = function() {
            const duration = Math.round(tester.duration);
            if (duration > 60) {
                alert(`Video duration exceeds limit!\n\nThe selected video is ${duration} seconds long. A product video can have a maximum length of 60 seconds.`);
                input.value = '';
                URL.revokeObjectURL(objectUrl);
                return;
            }

            // Duration is within 60s limit
            if (videoSource) videoSource.src = objectUrl;
            if (videoPlayer) {
                videoPlayer.load();
                if (playerContainer) playerContainer.style.display = 'block';
            }
            if (durationInfo) {
                durationInfo.innerText = `Duration: ${duration}s / 60s max`;
                durationInfo.style.color = '#10B981';
            }
            if (videoStatus) {
                videoStatus.innerText = `Valid video ready (${duration}s)`;
                videoStatus.style.color = '#10B981';
            }
        };

        tester.onerror = function() {
            // In case browser could not decode preview metadata, allow upload if size reasonable
            if (videoSource) videoSource.src = objectUrl;
            if (videoPlayer) {
                videoPlayer.load();
                if (playerContainer) playerContainer.style.display = 'block';
            }
        };
    }

    function escapeHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    // ----------------------------------------------------
    // 6. Dynamic Form Alert Display (No Refresh on Validation Errors)
    // ----------------------------------------------------
    function showFormAlert(type, message) {
        let alertBox = document.getElementById('dynamic-form-alert');
        if (!alertBox) {
            alertBox = document.createElement('div');
            alertBox.id = 'dynamic-form-alert';
            const formTop = document.getElementById('product-form');
            if (formTop && formTop.parentNode) {
                formTop.parentNode.insertBefore(alertBox, formTop);
            }
        }
        const isError = (type === 'error');
        alertBox.style.display = 'flex';
        alertBox.style.alignItems = 'center';
        alertBox.style.gap = '10px';
        alertBox.style.padding = '14px 18px';
        alertBox.style.borderRadius = '10px';
        alertBox.style.marginBottom = '20px';
        alertBox.style.fontSize = '13.5px';
        alertBox.style.fontWeight = '600';
        alertBox.style.background = isError ? 'rgba(239, 68, 68, 0.15)' : 'rgba(16, 185, 129, 0.15)';
        alertBox.style.border = isError ? '1px solid rgba(239, 68, 68, 0.4)' : '1px solid rgba(16, 185, 129, 0.4)';
        alertBox.style.color = isError ? '#F87171' : '#34D399';
        const alertIcon = isError 
            ? '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>'
            : '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>';
        alertBox.innerHTML = `${alertIcon} <span>${escapeHtml(message)}</span>`;
        alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    // ----------------------------------------------------
    // 7. Form Submission Handler (FormData AJAX with Direct File Streaming)
    // ----------------------------------------------------
    const productForm = document.getElementById('product-form');
    if (productForm) {
        productForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            // A. Auto-generate SKU if empty
            const skuInput = document.getElementById('product-sku');
            if (skuInput && !skuInput.value.trim()) {
                generateRandomSku();
            }

            // Auto-add any pending URL that was typed/pasted but "+ Add URL" was not clicked
            const pendingUrlInput = document.getElementById('external-image-url-input');
            if (pendingUrlInput && pendingUrlInput.value.trim() !== '') {
                const pendingUrl = pendingUrlInput.value.trim();
                if (pendingUrl.startsWith('http://') || pendingUrl.startsWith('https://') || pendingUrl.startsWith('//')) {
                    const previewGrid = document.getElementById('image-previews-grid');
                    const currentCount = previewGrid ? previewGrid.querySelectorAll('.gallery-image-card').length : 0;
                    if (currentCount < 5) {
                        addExternalImageUrl();
                    }
                }
            }

            // B. Enforce minimum 1 product image (supports uploaded files, external URLs, or existing images)
            const cards = document.querySelectorAll('#image-previews-grid .gallery-image-card');
            const externalUrls = document.querySelectorAll('input[name="external_image_urls[]"]');
            const existingImages = document.querySelectorAll('input[name="existing_images[]"]');
            const fileInput = document.getElementById('product-images-input');
            
            const hasCards = cards && cards.length > 0;
            const hasNewFiles = (uploadedFilesDT && uploadedFilesDT.files && uploadedFilesDT.files.length > 0) || (fileInput && fileInput.files && fileInput.files.length > 0);
            const hasExternal = externalUrls && externalUrls.length > 0;
            const hasExisting = existingImages && existingImages.length > 0;

            if (!hasCards && !hasNewFiles && !hasExternal && !hasExisting) {
                showFormAlert('error', 'Product Image Required: Please upload at least 1 image from your device or enter an external image URL.');
                const container = document.getElementById('dual-image-inputs-container');
                if (container) {
                    container.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
                return false;
            }

            // C. Validate Required Text Fields Client-Side with Helpful Messages
            const nameInput = document.getElementById('product-name');
            const catSelect = document.getElementById('product-category');
            const priceInput = document.getElementById('product-price');
            const shortDescArea = document.querySelector('textarea[name="short_description"]');
            const descArea = document.querySelector('textarea[name="description"]');

            if (!nameInput || !nameInput.value.trim()) {
                showFormAlert('error', 'Product Name is required.');
                nameInput?.focus();
                return false;
            }
            if (!catSelect || !catSelect.value) {
                showFormAlert('error', 'Please select a product category.');
                catSelect?.focus();
                return false;
            }
            const brandInput = document.getElementById('product-brand') || document.querySelector('input[name="brand_name"]');
            if (!brandInput || !brandInput.value.trim()) {
                showFormAlert('error', 'Brand is required. Please type or select a brand name.');
                brandInput?.focus();
                return false;
            }
            if (!priceInput || priceInput.value === '' || parseFloat(priceInput.value) < 0) {
                showFormAlert('error', 'Regular Price is required and must be greater than or equal to 0.');
                priceInput?.focus();
                return false;
            }
            if (!shortDescArea || !shortDescArea.value.trim()) {
                showFormAlert('error', 'Short Description is required.');
                shortDescArea?.focus();
                return false;
            }
            if (!descArea || !descArea.value.trim()) {
                showFormAlert('error', 'Big Detailed Description is required.');
                descArea?.focus();
                return false;
            }

            // D. Sync native input.files right before constructing FormData
            if (fileInput && uploadedFilesDT) {
                try {
                    fileInput.files = uploadedFilesDT.files;
                } catch(err) {}
            }

            // E. Show Loading Spinner on Submit Buttons
            const submitBtns = document.querySelectorAll('button[type="submit"][form="product-form"], button[type="submit"]');
            submitBtns.forEach(b => {
                b.disabled = true;
                b.dataset.origText = b.innerHTML;
                b.innerHTML = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="animation: spin 1s linear infinite; vertical-align: middle; margin-right: 6px;"><line x1="12" y1="2" x2="12" y2="6"></line><line x1="12" y1="18" x2="12" y2="22"></line><line x1="4.93" y1="4.93" x2="7.76" y2="7.76"></line><line x1="16.24" y1="16.24" x2="19.07" y2="19.07"></line><line x1="2" y1="12" x2="6" y2="12"></line><line x1="18" y1="12" x2="22" y2="12"></line><line x1="4.93" y1="19.07" x2="7.76" y2="16.24"></line><line x1="16.24" y1="7.76" x2="19.07" y2="4.93"></line></svg> Saving Product & Uploading Media...';
            });

            try {
                const formData = new FormData(productForm);

                // Explicitly bind all files from uploadedFilesDT to guarantee zero loss
                formData.delete('product_images[]');
                if (uploadedFilesDT && uploadedFilesDT.files.length > 0) {
                    for (let i = 0; i < uploadedFilesDT.files.length; i++) {
                        formData.append('product_images[]', uploadedFilesDT.files[i]);
                    }
                }

                const response = await fetch(productForm.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });

                const result = await response.json().catch(() => null);

                if (response.ok && result && result.success) {
                    isFormSubmitting = true;
                    showFormAlert('success', result.message || 'Product saved successfully! Redirecting...');
                    setTimeout(() => {
                        window.location.href = (result && result.redirect_url) ? result.redirect_url : '<?= url('/admin/products') ?>';
                    }, 700);
                } else {
                    isFormSubmitting = false;
                    const errorMsg = (result && result.message) ? result.message : 'An error occurred while saving the product. Please check the fields and try again.';
                    showFormAlert('error', errorMsg);
                    submitBtns.forEach(b => {
                        b.disabled = false;
                        if (b.dataset.origText) b.innerHTML = b.dataset.origText;
                    });
                }
            } catch (err) {
                console.error('AJAX submit failed, falling back to standard submit:', err);
                if (fileInput && uploadedFilesDT) {
                    try { fileInput.files = uploadedFilesDT.files; } catch(e) {}
                }
                isFormSubmitting = true;
                productForm.submit();
            }
        });
    }

    // ----------------------------------------------------
    // 5. Mobile Variants & Dynamic Pricing Management
    // ----------------------------------------------------
    let variantRowIndex = 0;

    function toggleMobilePricingMode(isMobile) {
        const stdCard = document.getElementById('standard-pricing-card');
        const mobCard = document.getElementById('mobile-variants-card');
        const priceInput = document.getElementById('product-price');

        if (isMobile) {
            if (stdCard) stdCard.style.display = 'none';
            if (priceInput) priceInput.removeAttribute('required');
            if (mobCard) mobCard.style.display = 'block';

            const container = document.getElementById('mobile-variants-container');
            if (container && container.children.length === 0) {
                addMobileVariantRow('', '', '');
            }
        } else {
            if (stdCard) stdCard.style.display = 'block';
            if (priceInput) priceInput.setAttribute('required', 'required');
            if (mobCard) mobCard.style.display = 'none';
        }
    }

    function addMobileVariantRow(name = '', price = '', salePrice = '', id = '') {
        const container = document.getElementById('mobile-variants-container');
        if (!container) return;

        const curIdx = variantRowIndex++;
        const rowId = 'variant-row-' + curIdx;
        const div = document.createElement('div');
        div.id = rowId;
        div.className = 'mobile-variant-row';

        div.innerHTML = `
            ${id ? `<input type="hidden" name="variants[${curIdx}][id]" value="${escapeFormHtml(String(id))}">` : ''}
            <div class="variant-field-name">
                <label class="mobile-variant-label">
                    RAM / ROM <span style="color: #EF4444;">*</span>
                </label>
                <input 
                    type="text" 
                    name="variants[${curIdx}][name]" 
                    value="${name ? escapeFormHtml(name) : ''}" 
                    placeholder="e.g. 8GB/128GB, 12GB/256GB" 
                    required 
                    class="mobile-variant-input"
                >
            </div>
            <div class="variant-field-price">
                <label class="mobile-variant-label">
                    Regular Price (৳) <span style="color: #EF4444;">*</span>
                </label>
                <input 
                    type="number" 
                    step="any" 
                    min="0" 
                    name="variants[${curIdx}][price]" 
                    value="${price !== '' ? price : ''}" 
                    placeholder="125000" 
                    required 
                    class="mobile-variant-input"
                    style="font-weight: 700;"
                >
            </div>
            <div class="variant-field-saleprice">
                <label class="mobile-variant-label">
                    Sale Price (৳) <span style="font-size: 11px; color: #64748B; font-weight: normal;">(Optional)</span>
                </label>
                <input 
                    type="number" 
                    step="any" 
                    min="0" 
                    name="variants[${curIdx}][sale_price]" 
                    value="${salePrice !== '' ? salePrice : ''}" 
                    placeholder="115000" 
                    class="mobile-variant-input"
                >
            </div>
            <div class="variant-field-remove">
                <button 
                    type="button" 
                    class="btn-remove-variant"
                    onclick="removeMobileVariantRow('${rowId}')" 
                    title="Remove Variant"
                    style="display: flex; align-items: center; justify-content: center;"
                >
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
        `;

        container.appendChild(div);
    }

    function removeMobileVariantRow(rowId) {
        const el = document.getElementById(rowId);
        if (el) {
            const container = document.getElementById('mobile-variants-container');
            if (container.children.length > 1) {
                el.remove();
            } else {
                alert('At least one mobile variant is required when "This is mobile" is checked.');
            }
        }
    }

    // ----------------------------------------------------
    // 6. Dynamic Specification Sections & Spec Details
    // ----------------------------------------------------
    let specSectionIndex = 0;
    let specItemCounters = {};

    function addSpecSection(sectionName = '', specs = []) {
        const container = document.getElementById('spec-sections-container');
        if (!container) return;

        const sIndex = specSectionIndex++;
        const secBox = document.createElement('div');
        secBox.id = 'spec-section-' + sIndex;
        secBox.className = 'spec-section-card';

        secBox.innerHTML = `
            <div class="spec-section-header">
                <div class="spec-section-title-wrap">
                    <div class="spec-section-badge-bar">
                        <span class="spec-section-badge">
                            <span class="spec-section-badge-dot"></span>
                            Section ${sIndex + 1}
                        </span>
                    </div>
                    <label class="spec-section-label" for="spec-sec-input-${sIndex}">
                        Section Name <span style="color: #EF4444;">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="spec-sec-input-${sIndex}"
                        name="spec_sections[${sIndex}][section_name]" 
                        value="${sectionName ? escapeFormHtml(sectionName) : ''}" 
                        placeholder="e.g. Display, Camera, Battery, Processor, Platform, General" 
                        required 
                        class="spec-section-name-input"
                    >
                    <div class="spec-quick-presets">
                        <span class="spec-preset-hint">Quick Presets:</span>
                        <button type="button" class="spec-preset-chip" onclick="setSpecSectionName(${sIndex}, 'General')">General</button>
                        <button type="button" class="spec-preset-chip" onclick="setSpecSectionName(${sIndex}, 'Display')">Display</button>
                        <button type="button" class="spec-preset-chip" onclick="setSpecSectionName(${sIndex}, 'Performance & Processor')">Processor</button>
                        <button type="button" class="spec-preset-chip" onclick="setSpecSectionName(${sIndex}, 'Camera & Video')">Camera</button>
                        <button type="button" class="spec-preset-chip" onclick="setSpecSectionName(${sIndex}, 'Battery & Charging')">Battery</button>
                        <button type="button" class="spec-preset-chip" onclick="setSpecSectionName(${sIndex}, 'Memory & Storage')">Storage</button>
                        <button type="button" class="spec-preset-chip" onclick="setSpecSectionName(${sIndex}, 'Connectivity & Ports')">Connectivity</button>
                    </div>
                </div>
                <button 
                    type="button" 
                    class="btn-remove-spec-section"
                    onclick="removeSpecSection('spec-section-${sIndex}')" 
                    title="Remove Entire Section" 
                >
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                    Remove Section
                </button>
            </div>

            <div class="spec-items-wrapper">
                <div class="spec-items-table-header">
                    <span>Spec Name / Feature</span>
                    <span>Specification Details & Values</span>
                    <span></span>
                </div>
                <div id="spec-items-container-${sIndex}" class="spec-items-container">
                    <!-- Spec Items -->
                </div>
            </div>

            <div class="spec-section-footer">
                <button 
                    type="button" 
                    class="btn-add-spec-field"
                    onclick="addSpecItem(${sIndex}, '', '')" 
                    style="display: inline-flex; align-items: center; gap: 6px;"
                >
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                    <span>Add More Spec Field</span>
                </button>
            </div>
        `;

        container.appendChild(secBox);

        if (Array.isArray(specs) && specs.length > 0) {
            specs.forEach(sp => {
                addSpecItem(sIndex, sp.name || '', sp.value || '');
            });
        } else {
            addSpecItem(sIndex, '', '');
        }
    }

    function setSpecSectionName(sIndex, name) {
        const input = document.getElementById('spec-sec-input-' + sIndex);
        if (input) {
            input.value = name;
            input.focus();
        }
    }

    function addSpecItem(sIndex, name = '', value = '') {
        const container = document.getElementById(`spec-items-container-${sIndex}`);
        if (!container) return;

        if (!specItemCounters[sIndex]) specItemCounters[sIndex] = 0;
        const itemIndex = specItemCounters[sIndex]++;

        const row = document.createElement('div');
        row.id = `spec-item-${sIndex}-${itemIndex}`;
        row.className = 'spec-item-row';

        row.innerHTML = `
            <div class="spec-field-name-wrap">
                <label class="spec-mobile-label">Spec Name / Feature</label>
                <input 
                    type="text" 
                    name="spec_sections[${sIndex}][specs][${itemIndex}][name]" 
                    value="${name ? escapeFormHtml(name) : ''}" 
                    placeholder="e.g. Size, Resolution, Refresh Rate" 
                    required 
                    class="spec-field-input"
                >
            </div>
            <div class="spec-field-val-wrap">
                <label class="spec-mobile-label">Specification Details &amp; Values</label>
                <input 
                    type="text" 
                    name="spec_sections[${sIndex}][specs][${itemIndex}][value]" 
                    value="${value ? escapeFormHtml(value) : ''}" 
                    placeholder="e.g. 6.8-inch Dynamic AMOLED 2X, 120Hz" 
                    required 
                    class="spec-field-input"
                >
            </div>
            <div class="spec-field-remove-wrap" style="display: flex; justify-content: center;">
                <button 
                    type="button" 
                    class="btn-remove-spec-item"
                    onclick="removeSpecItem('spec-item-${sIndex}-${itemIndex}')" 
                    title="Remove Spec Field" 
                    style="display: flex; align-items: center; justify-content: center;"
                >
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
        `;

        container.appendChild(row);
    }

    function removeSpecSection(secId) {
        const el = document.getElementById(secId);
        if (el) {
            const container = document.getElementById('spec-sections-container');
            if (container.children.length > 1) {
                el.remove();
            } else {
                alert('At least one specification section is required.');
            }
        }
    }

    function removeSpecItem(itemId) {
        const el = document.getElementById(itemId);
        if (el) {
            const parent = el.parentElement;
            if (parent.children.length > 1) {
                el.remove();
            } else {
                alert('At least one specification field is required in this section.');
            }
        }
    }

    function escapeFormHtml(str) {
        if (!str) return '';
        return str.toString()
                  .replace(/&/g, "&amp;")
                  .replace(/</g, "&lt;")
                  .replace(/>/g, "&gt;")
                  .replace(/"/g, "&quot;")
                  .replace(/'/g, "&#039;");
    }

    // ----------------------------------------------------
    // 7. Initial Bootstrap
    // ----------------------------------------------------
    document.addEventListener('DOMContentLoaded', function() {
        // Mobile variants bootstrap
        const existingVariants = <?= json_encode($existingVariants) ?>;
        const isMobileChecked = <?= $isMobileProduct ? 'true' : 'false' ?>;

        if (Array.isArray(existingVariants) && existingVariants.length > 0) {
            existingVariants.forEach(function(v) {
                addMobileVariantRow(v.name, v.price, v.sale_price, v.id);
            });
        } else if (isMobileChecked) {
            addMobileVariantRow('', '', '');
        }

        if (isMobileChecked) {
            toggleMobilePricingMode(true);
        }

        // Specifications bootstrap
        const existingSpecSections = <?= json_encode($existingSpecSections) ?>;
        if (Array.isArray(existingSpecSections) && existingSpecSections.length > 0) {
            existingSpecSections.forEach(function(sec) {
                addSpecSection(sec.section_name, sec.specs || []);
            });
        } else {
            addSpecSection('General', []);
        }

        // Capture clean baseline snapshot after all dynamic sections load
        setTimeout(function() {
            captureInitialSnapshot();
        }, 350);
    });

    // ====================================================
    // 8. Production-Grade Unsaved Changes Protection System
    // ====================================================
    function serializeFormState() {
        const form = document.getElementById('product-form');
        if (!form) return '';

        const parts = [];

        // 1. Regular inputs, selects, textareas
        const elements = form.querySelectorAll('input, select, textarea');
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

        // 2. Images in gallery cards (uploaded files + existing + external)
        const cards = document.querySelectorAll('#image-previews-grid .gallery-image-card');
        const imgSignatures = [];
        cards.forEach(function(c) {
            imgSignatures.push((c.dataset.source || 'img') + ':' + (c.dataset.fileName || c.dataset.url || ''));
        });
        parts.push('gallery=' + imgSignatures.join('|'));

        // 3. Uploaded DT file count & names
        if (typeof uploadedFilesDT !== 'undefined' && uploadedFilesDT && uploadedFilesDT.files) {
            var dtFiles = [];
            for (var j = 0; j < uploadedFilesDT.files.length; j++) {
                dtFiles.push(uploadedFilesDT.files[j].name + ':' + uploadedFilesDT.files[j].size);
            }
            parts.push('dt_files=' + dtFiles.join('|'));
        }

        return parts.sort().join('&');
    }

    function isFormDirty() {
        if (typeof isFormSubmitting !== 'undefined' && isFormSubmitting) return false;
        if (!initialFormSnapshot) return false;
        return serializeFormState() !== initialFormSnapshot;
    }

    function updateDirtyBadge() {
        if (!initialFormSnapshot) return;
        const badge = document.getElementById('form-dirty-status-badge');
        const topBadge = document.getElementById('top-dirty-status-badge');
        const dirty = isFormDirty();
        if (badge) badge.style.display = dirty ? 'inline-flex' : 'none';
        if (topBadge) topBadge.style.display = dirty ? 'inline-flex' : 'none';
    }

    function captureInitialSnapshot() {
        initialFormSnapshot = serializeFormState();
        updateDirtyBadge();
    }

    // Monitor all inputs, selects, and textareas
    document.addEventListener('input', function(e) {
        if (e.target && e.target.closest('#product-form')) {
            updateDirtyBadge();
        }
    });
    document.addEventListener('change', function(e) {
        if (e.target && e.target.closest('#product-form')) {
            updateDirtyBadge();
        }
    });

    // Observe dynamic DOM additions/removals (specs, colors, variants, images)
    try {
        const productFormEl = document.getElementById('product-form');
        if (productFormEl && window.MutationObserver) {
            const formObserver = new MutationObserver(function() {
                updateDirtyBadge();
            });
            formObserver.observe(productFormEl, {
                childList: true,
                subtree: true
            });
        }
    } catch(err) {}

    // Main Leave & Discard Handler
    function handleProductFormLeave(targetUrl) {
        if (!isFormDirty()) {
            isFormSubmitting = true;
            window.location.href = targetUrl || '<?= url('/admin/products') ?>';
            return;
        }

        const title = isEditMode ? 'Unsaved Changes Detected' : 'Discard New Product?';
        const message = isEditMode
            ? 'You have unsaved changes to this product! If you close or leave without clicking "Update Product", all your edited data will not be saved and will be lost. (Update na kore close korle apnar edited data haray jabe).\n\nAre you sure you want to discard your changes?'
            : 'You have entered product details! If you close or leave without clicking "Save & Publish", all entered data will not be saved and will be lost. (Save & Publish na kore close korle product data haray jabe).\n\nAre you sure you want to discard this product?';
        const confirmBtnText = isEditMode ? 'Yes, Discard Changes' : 'Yes, Discard & Close';
        const cancelBtnText = 'Keep Editing';

        if (window.AdminConfirm) {
            window.AdminConfirm({
                title: title,
                message: message,
                confirmText: confirmBtnText,
                cancelText: cancelBtnText,
                type: 'warning'
            }).then(function(confirmed) {
                if (confirmed) {
                    isFormSubmitting = true;
                    window.location.href = targetUrl || '<?= url('/admin/products') ?>';
                }
            });
        } else {
            if (confirm(message)) {
                isFormSubmitting = true;
                window.location.href = targetUrl || '<?= url('/admin/products') ?>';
            }
        }
    }
    window.handleProductFormLeave = handleProductFormLeave;

    // Intercept clicks on links that navigate away from page
    document.addEventListener('click', function(e) {
        if (isFormSubmitting) return;

        const link = e.target.closest('a');
        if (!link) return;

        // Skip submit buttons or internal in-page anchors
        const href = link.getAttribute('href');
        if (!href || href === '#' || href.startsWith('javascript:')) return;
        if (link.target === '_blank') return;
        if (link.classList.contains('btn-cancel-product') || link.classList.contains('btn-back-product')) {
            return;
        }

        if (isFormDirty()) {
            e.preventDefault();
            e.stopPropagation();
            window.handleProductFormLeave(link.href);
        }
    }, true);

    // Browser History Back/Forward Protection
    try {
        history.pushState({ page: 'product_form' }, '', location.href);
        window.addEventListener('popstate', function(e) {
            if (isFormDirty() && !isFormSubmitting) {
                history.pushState({ page: 'product_form' }, '', location.href);
                window.handleProductFormLeave('<?= url('/admin/products') ?>');
            }
        });
    } catch(err) {}

    // Browser tab close / reload protection
    window.addEventListener('beforeunload', function(e) {
        if (isFormDirty() && !isFormSubmitting) {
            e.preventDefault();
            e.returnValue = '';
            return '';
        }
    });
</script>
