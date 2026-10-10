<?php
/**
 * Admin Coupon Create/Edit Form View
 * Minimal, Clean & Premium Nexora Admin Interface.
 *
 * @var ?\App\Models\Coupon $coupon
 * @var string $mode
 */
use App\Core\View;
use App\Core\Session;

$isEdit    = $mode === 'edit' && $coupon !== null;
$actionUrl = $isEdit ? url("/admin/coupons/{$coupon->id}") : url("/admin/coupons");
$heading   = $isEdit ? "Edit Coupon: {$coupon->code}" : "Create New Coupon";
$subheading = $isEdit
    ? "Modify discount values, usage limits, and active date boundaries."
    : "Deploy a new promotional coupon code for customer cart checkout.";

$codeVal          = $coupon ? $coupon->code : '';
$discountTypeVal  = $coupon ? $coupon->discount_type : 'percentage';
$discountAmountVal = $coupon ? (float) $coupon->discount_amount : '';
$minOrderVal      = $coupon ? (float) $coupon->min_order_amount : '0';
$maxDiscountVal   = $coupon && $coupon->max_discount_amount !== null ? (float) $coupon->max_discount_amount : '';
$usageLimitVal    = $coupon && $coupon->usage_limit !== null ? (int) $coupon->usage_limit : '';
$perCustomerVal   = $coupon ? (int) $coupon->per_customer_limit : '1';
$startDateVal     = $coupon && !empty($coupon->start_date) ? date('Y-m-d\TH:i', strtotime((string) $coupon->start_date)) : '';
$endDateVal       = $coupon && !empty($coupon->end_date) ? date('Y-m-d\TH:i', strtotime((string) $coupon->end_date)) : '';
$statusVal        = $coupon ? $coupon->status : 'active';
?>

<div class="coupon-form-page">

    <!-- Header -->
    <div class="cf-header">
        <a href="<?= url('/admin/coupons') ?>" class="btn-back">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
            Back to Coupons
        </a>
        <h1 class="cf-title"><?= View::e($heading) ?></h1>
        <p class="cf-subtitle"><?= View::e($subheading) ?></p>
    </div>

    <!-- Flash Alerts -->
    <?php if ($flashError = Session::getFlash('error')): ?>
        <div class="cf-alert alert-danger">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <span><?= View::e($flashError) ?></span>
        </div>
    <?php endif; ?>

    <!-- Form Card -->
    <div class="cf-card">
        <form method="POST" action="<?= $actionUrl ?>">
            <?= csrf_field() ?>

            <!-- Section 1: Code & Status -->
            <div class="cf-section">
                <div class="cf-section-title">Coupon Identification</div>
                <div class="cf-grid-2-1">
                    <div class="form-group">
                        <label class="cf-label" for="code">Coupon Code <span class="req">*</span></label>
                        <div class="code-input-row">
                            <input
                                type="text"
                                id="code"
                                name="code"
                                required
                                placeholder="e.g. TECH2026, FLAGSHIP10"
                                value="<?= View::e($codeVal) ?>"
                                class="cf-input cf-input-code"
                                oninput="this.value = this.value.toUpperCase().replace(/[^A-Z0-9_-]/g, '')"
                            >
                            <button type="button" onclick="generateRandomCode()" class="btn-generate" data-tooltip="Generate random coupon code">
                                🎲 Generate
                            </button>
                        </div>
                        <span class="cf-hint">Customer enters this at checkout. Auto-capitalized, letters/numbers/hyphens only.</span>
                    </div>
                    <div class="form-group">
                        <label class="cf-label" for="status">Status</label>
                        <select id="status" name="status" class="cf-select">
                            <option value="active"   <?= $statusVal === 'active'   ? 'selected' : '' ?>>Active</option>
                            <option value="inactive" <?= $statusVal === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Section 2: Discount Rules -->
            <div class="cf-section cf-section-box">
                <div class="cf-section-title">Discount Rules</div>
                <div class="cf-grid-3">
                    <div class="form-group">
                        <label class="cf-label" for="discount_type">Discount Type <span class="req">*</span></label>
                        <select id="discount_type" name="discount_type" onchange="handleTypeChange(this.value)" class="cf-select">
                            <option value="percentage" <?= $discountTypeVal === 'percentage' ? 'selected' : '' ?>>Percentage (%)</option>
                            <option value="fixed"      <?= $discountTypeVal === 'fixed'      ? 'selected' : '' ?>>Fixed Amount (৳ BDT)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="cf-label" for="discount_amount" id="label-discount-amount">
                            Discount Value (%) <span class="req">*</span>
                        </label>
                        <input
                            type="number" step="0.01" min="0.01"
                            id="discount_amount" name="discount_amount" required
                            placeholder="e.g. 15 or 500"
                            value="<?= View::e((string) $discountAmountVal) ?>"
                            class="cf-input"
                        >
                    </div>
                    <div class="form-group" id="col-max-discount">
                        <label class="cf-label" for="max_discount_amount">Max Discount Cap (৳)</label>
                        <input
                            type="number" step="0.01" min="0"
                            id="max_discount_amount" name="max_discount_amount"
                            placeholder="e.g. 2000 (Optional)"
                            value="<?= View::e((string) $maxDiscountVal) ?>"
                            class="cf-input"
                        >
                        <span class="cf-hint">Caps percentage discount at a max BDT amount.</span>
                    </div>
                </div>
            </div>

            <!-- Section 3: Thresholds & Limits -->
            <div class="cf-section cf-section-box">
                <div class="cf-section-title">Thresholds & Usage Limits</div>
                <div class="cf-grid-3">
                    <div class="form-group">
                        <label class="cf-label" for="min_order_amount">Min Order Amount (৳)</label>
                        <input
                            type="number" step="0.01" min="0"
                            id="min_order_amount" name="min_order_amount"
                            placeholder="0 for no minimum"
                            value="<?= View::e((string) $minOrderVal) ?>"
                            class="cf-input"
                        >
                        <span class="cf-hint">Minimum cart subtotal required to apply code.</span>
                    </div>
                    <div class="form-group">
                        <label class="cf-label" for="usage_limit">Total Usage Limit</label>
                        <input
                            type="number" min="1"
                            id="usage_limit" name="usage_limit"
                            placeholder="Leave empty for unlimited"
                            value="<?= View::e((string) $usageLimitVal) ?>"
                            class="cf-input"
                        >
                        <span class="cf-hint">Max times usable storewide across all customers.</span>
                    </div>
                    <div class="form-group">
                        <label class="cf-label" for="per_customer_limit">Per-Customer Limit <span class="req">*</span></label>
                        <input
                            type="number" min="1"
                            id="per_customer_limit" name="per_customer_limit" required
                            placeholder="1"
                            value="<?= View::e((string) $perCustomerVal) ?>"
                            class="cf-input"
                        >
                        <span class="cf-hint">Max uses per individual customer account.</span>
                    </div>
                </div>
            </div>

            <!-- Section 4: Schedule -->
            <div class="cf-section cf-section-box">
                <div class="cf-section-title">Campaign Schedule</div>
                <div class="cf-grid-2">
                    <div class="form-group">
                        <label class="cf-label" for="start_date">Start Date & Time</label>
                        <input
                            type="datetime-local"
                            id="start_date" name="start_date"
                            value="<?= View::e($startDateVal) ?>"
                            class="cf-input"
                        >
                        <span class="cf-hint">Leave empty for immediate activation.</span>
                    </div>
                    <div class="form-group">
                        <label class="cf-label" for="end_date">Expiration Date & Time</label>
                        <input
                            type="datetime-local"
                            id="end_date" name="end_date"
                            value="<?= View::e($endDateVal) ?>"
                            class="cf-input"
                        >
                        <span class="cf-hint">Leave empty for perpetual (never expires) validity.</span>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="cf-form-actions">
                <a href="<?= url('/admin/coupons') ?>" class="btn-cancel">Cancel</a>
                <button type="submit" class="btn-submit">
                    <?= $isEdit ? 'Update Coupon' : 'Create Coupon' ?>
                </button>
            </div>

        </form>
    </div>
</div>

<style>
.coupon-form-page {
    max-width: 860px;
    margin: 0 auto;
    padding: 4px 0 36px;
    font-family: inherit;
    color: #0F172A;
}

/* Header */
.cf-header { margin-bottom: 22px; }
.btn-back {
    display: inline-flex; align-items: center; gap: 6px;
    color: #64748B; font-size: 13px; text-decoration: none;
    margin-bottom: 10px;
    transition: color 0.15s;
}
.btn-back:hover { color: #2563EB; }
.cf-title { font-size: 22px; font-weight: 800; color: #0F172A; margin: 0 0 4px; letter-spacing: -0.02em; }
.cf-subtitle { font-size: 13px; color: #64748B; margin: 0; }

/* Alert */
.cf-alert {
    display: flex; align-items: center; gap: 10px;
    padding: 11px 16px; border-radius: 8px; font-size: 13px; margin-bottom: 18px;
}
.alert-danger { background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; }

/* Card */
.cf-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    overflow: hidden;
}

/* Sections */
.cf-section { padding: 20px 24px; border-bottom: 1px solid #F1F5F9; }
.cf-section:last-child { border-bottom: none; }
.cf-section-box {
    background: #FAFBFC;
}
.cf-section-title {
    font-size: 12px; font-weight: 700; color: #64748B;
    text-transform: uppercase; letter-spacing: 0.05em;
    margin-bottom: 16px;
}

/* Grids */
.cf-grid-2-1 { display: grid; grid-template-columns: 2fr 1fr; gap: 16px; }
.cf-grid-2   { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.cf-grid-3   { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; }
@media (max-width: 640px) {
    .cf-grid-2-1, .cf-grid-2, .cf-grid-3 { grid-template-columns: 1fr; }
}

/* Form groups */
.form-group { display: flex; flex-direction: column; gap: 6px; }
.cf-label {
    font-size: 13px; font-weight: 600; color: #0F172A;
}
.req { color: #DC2626; }

/* Inputs */
.cf-input {
    padding: 9px 12px;
    border: 1px solid #E2E8F0;
    border-radius: 7px;
    font-size: 13.5px;
    color: #0F172A;
    background: #FFFFFF;
    outline: none;
    transition: border-color 0.15s;
    width: 100%;
    box-sizing: border-box;
}
.cf-input:focus { border-color: #2563EB; box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.07); }
.cf-input-code {
    font-family: monospace;
    font-weight: 700;
    font-size: 14px;
    letter-spacing: 0.04em;
    text-transform: uppercase;
}
.cf-select {
    padding: 9px 12px;
    border: 1px solid #E2E8F0;
    border-radius: 7px;
    font-size: 13.5px;
    color: #0F172A;
    background: #FFFFFF;
    outline: none;
    cursor: pointer;
    transition: border-color 0.15s;
    width: 100%;
    box-sizing: border-box;
}
.cf-select:focus { border-color: #2563EB; }
.cf-hint { font-size: 11.5px; color: #94A3B8; line-height: 1.4; }

/* Code input row */
.code-input-row { display: flex; gap: 8px; }
.code-input-row .cf-input { flex: 1; }
.btn-generate {
    padding: 0 14px;
    background: #F1F5F9;
    border: 1px solid #E2E8F0;
    border-radius: 7px;
    font-size: 12.5px;
    font-weight: 600;
    color: #475569;
    cursor: pointer;
    white-space: nowrap;
    transition: all 0.15s;
    flex-shrink: 0;
}
.btn-generate:hover { background: #E2E8F0; color: #0F172A; }

/* Form actions */
.cf-form-actions {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 10px;
    padding: 18px 24px;
    border-top: 1px solid #E2E8F0;
    background: #FAFBFC;
}
.btn-cancel {
    padding: 9px 20px;
    border: 1px solid #E2E8F0;
    border-radius: 7px;
    font-size: 13px; font-weight: 600;
    color: #64748B;
    text-decoration: none;
    transition: all 0.15s;
    background: #FFFFFF;
}
.btn-cancel:hover { background: #F8FAFC; color: #0F172A; border-color: #CBD5E1; }
.btn-submit {
    padding: 9px 22px;
    background: #2563EB;
    color: #FFFFFF;
    border: none;
    border-radius: 7px;
    font-size: 13px; font-weight: 600;
    cursor: pointer;
    transition: background 0.15s;
}
.btn-submit:hover { background: #1D4ED8; }
</style>

<script>
function generateRandomCode() {
    var prefixes = ['FLAGSHIP', 'TECH', 'DEAL', 'SUPER', 'BOOST', 'PROMO'];
    var prefix = prefixes[Math.floor(Math.random() * prefixes.length)];
    var randomNum = Math.floor(100 + Math.random() * 900);
    var input = document.getElementById('code');
    if (input) input.value = prefix + randomNum;
}

function handleTypeChange(val) {
    var label    = document.getElementById('label-discount-amount');
    var maxCol   = document.getElementById('col-max-discount');
    var amtInput = document.getElementById('discount_amount');

    if (val === 'percentage') {
        if (label)    label.innerHTML = 'Discount Value (%) <span class="req">*</span>';
        if (maxCol)   maxCol.style.display = '';
        if (amtInput) { amtInput.max = '100'; amtInput.placeholder = 'e.g. 15 (for 15%)'; }
    } else {
        if (label)    label.innerHTML = 'Discount Value (৳ BDT) <span class="req">*</span>';
        if (maxCol)   maxCol.style.display = 'none';
        if (amtInput) { amtInput.removeAttribute('max'); amtInput.placeholder = 'e.g. 500 (for ৳500 off)'; }
    }
}

document.addEventListener('DOMContentLoaded', function() {
    var sel = document.getElementById('discount_type');
    if (sel) handleTypeChange(sel.value);
});
</script>
