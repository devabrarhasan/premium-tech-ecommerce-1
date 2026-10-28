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
        <div class="cf-header-left">
            <a href="<?= url('/admin/coupons') ?>" class="btn-back-square btn-back-coupon" onclick="event.preventDefault(); handleCouponFormLeave('<?= url('/admin/coupons') ?>');" title="Back to Coupons">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            </a>
            <div>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <h1 class="cf-title"><?= View::e($heading) ?></h1>
                    <span id="top-dirty-status-badge" style="display: none; padding: 3px 10px; border-radius: 9999px; background: #FFFBEB; color: #D97706; font-size: 11.5px; font-weight: 700; border: 1px solid #FDE68A; align-items: center; gap: 5px;">
                        <span style="display: inline-block; width: 6px; height: 6px; border-radius: 50%; background: #F59E0B;"></span>
                        Unsaved Changes
                    </span>
                </div>
                <p class="cf-subtitle"><?= View::e($subheading) ?></p>
            </div>
        </div>
        <div class="cf-header-right">
            <button type="button" class="btn-cancel btn-cancel-coupon" onclick="handleCouponFormLeave('<?= url('/admin/coupons') ?>')">
                Cancel
            </button>
            <button type="submit" form="coupon-form" class="btn-submit">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                <span><?= $isEdit ? 'Update Coupon' : 'Save & Publish' ?></span>
            </button>
        </div>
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
        <form id="coupon-form" method="POST" action="<?= $actionUrl ?>">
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
                <button type="button" class="btn-cancel btn-cancel-coupon" onclick="handleCouponFormLeave('<?= url('/admin/coupons') ?>')">Cancel</button>
                <button type="submit" form="coupon-form" class="btn-submit">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                    <span><?= $isEdit ? 'Update Coupon' : 'Save & Publish' ?></span>
                </button>
            </div>

        </form>
    </div>
</div>

<style>
.coupon-form-page {
    width: 100%;
    max-width: 1380px;
    margin: 0 auto;
    padding: 4px 0 60px;
    font-family: inherit;
    color: #0F172A;
}

/* Header */
.cf-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
    flex-wrap: wrap;
    gap: 16px;
}
.cf-header-left {
    display: flex;
    align-items: center;
    gap: 12px;
}
.cf-header-right {
    display: flex;
    gap: 10px;
    align-items: center;
}
.btn-back-square {
    background: #FFFFFF;
    border: 1px solid #CBD5E1;
    color: #1E293B;
    width: 38px;
    height: 38px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    transition: all 0.15s ease;
    flex-shrink: 0;
}
.btn-back-square:hover {
    background: #F1F5F9;
    border-color: #94A3B8;
    color: #0F172A;
}
.cf-title { font-size: 22px; font-weight: 800; color: #0F172A; margin: 0 0 3px; letter-spacing: -0.02em; }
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
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
}

/* Sections */
.cf-section { padding: 22px 28px; border-bottom: 1px solid #F1F5F9; }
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
.cf-grid-2-1 { display: grid; grid-template-columns: 2fr 1fr; gap: 20px; }
.cf-grid-2   { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
.cf-grid-3   { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; }

/* Responsive Form Engine */
@media (max-width: 768px) {
    .cf-grid-2-1, .cf-grid-2, .cf-grid-3 { grid-template-columns: 1fr; }

    .coupon-form-page {
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
        padding: 4px 0 28px !important;
    }
    .cf-header {
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 14px !important;
        margin-bottom: 18px !important;
    }
    .cf-header-left {
        width: 100% !important;
        align-items: flex-start !important;
    }
    .cf-title {
        font-size: 20px !important;
    }
    .cf-subtitle {
        font-size: 12.5px !important;
    }
    .cf-header-right {
        width: 100% !important;
        display: flex !important;
        gap: 8px !important;
    }
    .cf-header-right .btn-cancel,
    .cf-header-right .btn-submit {
        flex: 1 !important;
        justify-content: center !important;
        height: 42px !important;
        font-size: 13px !important;
        box-sizing: border-box !important;
    }
    .cf-section {
        padding: 18px 16px !important;
    }
    .cf-form-actions {
        padding: 16px !important;
        flex-direction: column-reverse !important;
        gap: 10px !important;
    }
    .cf-form-actions .btn-cancel,
    .cf-form-actions .btn-submit {
        width: 100% !important;
        justify-content: center !important;
        height: 42px !important;
        box-sizing: border-box !important;
    }
    .btn-generate {
        height: 42px !important;
        padding: 0 14px !important;
    }
    .cf-input, .cf-select {
        height: 42px !important;
        box-sizing: border-box !important;
    }
}

@media (max-width: 480px) {
    .cf-title {
        font-size: 18px !important;
    }
    .cf-section {
        padding: 16px 12px !important;
    }
    .code-input-row {
        flex-direction: column !important;
        gap: 8px !important;
    }
    .code-input-row .btn-generate {
        width: 100% !important;
        justify-content: center !important;
        display: flex !important;
        align-items: center !important;
    }
    /* iOS input auto-zoom prevention */
    .cf-input, .cf-select {
        font-size: 16px !important;
    }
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
    transition: all 0.15s ease;
    width: 100%;
    box-sizing: border-box;
}
.cf-input:focus {
    border-color: #EA580C;
    box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.08);
}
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
    transition: all 0.15s ease;
    width: 100%;
    box-sizing: border-box;
}
.cf-select:focus {
    border-color: #EA580C;
    box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.08);
}
.cf-hint { font-size: 11.5px; color: #94A3B8; line-height: 1.4; }

/* Code input row */
.code-input-row { display: flex; gap: 8px; }
.code-input-row .cf-input { flex: 1; }
.btn-generate {
    padding: 0 14px;
    background: #FFF7ED;
    border: 1px solid #FFEDD5;
    border-radius: 7px;
    font-size: 12.5px;
    font-weight: 700;
    color: #EA580C;
    cursor: pointer;
    white-space: nowrap;
    transition: all 0.15s ease;
    flex-shrink: 0;
}
.btn-generate:hover {
    background: #FFEDD5;
    border-color: #FDBA74;
    color: #C2410C;
}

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
    padding: 9px 18px;
    border: 1px solid #CBD5E1;
    border-radius: 8px;
    font-size: 13px; font-weight: 600;
    color: #334155;
    text-decoration: none;
    transition: all 0.15s ease;
    background: #FFFFFF;
    display: inline-flex;
    align-items: center;
}
.btn-cancel:hover {
    background: #F8FAFC;
    border-color: #94A3B8;
    color: #0F172A;
}
.btn-submit {
    padding: 9px 22px;
    background: #F97316;
    background: linear-gradient(135deg, #F97316 0%, #EA580C 100%);
    color: #FFFFFF;
    border: none;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.15s ease;
    box-shadow: 0 4px 12px rgba(249, 115, 22, 0.3);
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.btn-submit:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(249, 115, 22, 0.4);
}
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

// ----------------------------------------------------
// Unsaved Changes Tracking & Confirmation Modal Protection
// ----------------------------------------------------
var isCouponFormSubmitting = false;
var initialCouponSnapshot = null;
var isCouponEditMode = <?= $isEdit ? 'true' : 'false' ?>;
var couponsBaseUrl = '<?= url('/admin/coupons') ?>';

function serializeCouponFormState() {
    var form = document.getElementById('coupon-form');
    if (!form) return '';

    var parts = [];
    var elements = form.querySelectorAll('input, select, textarea');
    elements.forEach(function(el) {
        if (!el.name || el.type === 'submit' || el.type === 'button') return;
        if (el.name === 'csrf_token' || el.name === '_csrf_token') return;

        if (el.type === 'checkbox' || el.type === 'radio') {
            parts.push(el.name + '=' + (el.checked ? '1' : '0'));
        } else {
            parts.push(el.name + '=' + encodeURIComponent(el.value || ''));
        }
    });

    return parts.sort().join('&');
}

function isCouponFormDirty() {
    if (typeof isCouponFormSubmitting !== 'undefined' && isCouponFormSubmitting) return false;
    if (!initialCouponSnapshot) return false;
    return serializeCouponFormState() !== initialCouponSnapshot;
}

function updateCouponDirtyBadge() {
    if (!initialCouponSnapshot) return;
    var topBadge = document.getElementById('top-dirty-status-badge');
    var dirty = isCouponFormDirty();
    if (topBadge) topBadge.style.display = dirty ? 'inline-flex' : 'none';
}

function handleCouponFormLeave(targetUrl) {
    var destination = targetUrl || couponsBaseUrl;
    if (!isCouponFormDirty()) {
        isCouponFormSubmitting = true;
        window.location.href = destination;
        return;
    }

    var title = isCouponEditMode ? 'Unsaved Changes Detected' : 'Discard New Coupon?';
    var message = isCouponEditMode
        ? 'You have unsaved changes to this coupon! If you close or leave without clicking "Update Coupon", all your edited data will not be saved and will be lost. (Update na kore close korle apnar edited data haray jabe).\n\nAre you sure you want to discard your changes?'
        : 'You have entered coupon details! If you close or leave without clicking "Save & Publish", all entered data will not be saved and will be lost. (Save & Publish na kore close korle data haray jabe).\n\nAre you sure you want to discard this coupon?';
    var confirmBtnText = isCouponEditMode ? 'Yes, Discard Changes' : 'Yes, Discard & Close';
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
                isCouponFormSubmitting = true;
                window.location.href = destination;
            }
        });
    } else {
        if (confirm(message)) {
            isCouponFormSubmitting = true;
            window.location.href = destination;
        }
    }
}
window.handleCouponFormLeave = handleCouponFormLeave;

document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        initialCouponSnapshot = serializeCouponFormState();
        updateCouponDirtyBadge();
    }, 100);

    document.addEventListener('input', function(e) {
        if (e.target && e.target.closest('#coupon-form')) {
            updateCouponDirtyBadge();
        }
    });
    document.addEventListener('change', function(e) {
        if (e.target && e.target.closest('#coupon-form')) {
            updateCouponDirtyBadge();
        }
    });

    var cForm = document.getElementById('coupon-form');
    if (cForm) {
        cForm.addEventListener('submit', function() {
            isCouponFormSubmitting = true;
        });
    }

    document.addEventListener('click', function(e) {
        if (isCouponFormSubmitting) return;

        var link = e.target.closest('a');
        if (!link) return;

        var href = link.getAttribute('href');
        if (!href || href === '#' || href.startsWith('javascript:')) return;
        if (link.target === '_blank') return;
        if (link.classList.contains('btn-cancel-coupon') || link.classList.contains('btn-back-coupon')) {
            return;
        }

        if (isCouponFormDirty()) {
            e.preventDefault();
            e.stopPropagation();
            handleCouponFormLeave(link.href);
        }
    }, true);

    try {
        history.pushState({ page: 'coupon_form' }, '', location.href);
        window.addEventListener('popstate', function() {
            if (isCouponFormDirty() && !isCouponFormSubmitting) {
                history.pushState({ page: 'coupon_form' }, '', location.href);
                handleCouponFormLeave(couponsBaseUrl);
            }
        });
    } catch(err) {}

    window.addEventListener('beforeunload', function(e) {
        if (isCouponFormDirty() && !isCouponFormSubmitting) {
            e.preventDefault();
            e.returnValue = '';
            return '';
        }
    });
});
</script>
