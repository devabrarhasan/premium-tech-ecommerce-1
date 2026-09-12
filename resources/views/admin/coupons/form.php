<?php
/**
 * Admin Coupon Create/Edit Form View (PRD Section 94)
 * 
 * @var ?\App\Models\Coupon $coupon
 * @var string $mode
 */
$isEdit = $mode === 'edit' && $coupon !== null;
$actionUrl = $isEdit ? "/admin/coupons/{$coupon->id}" : "/admin/coupons";
$heading = $isEdit ? "Edit Coupon: {$coupon->code}" : "Create New Coupon";
$subheading = $isEdit 
    ? "Modify discount values, limits, and active date boundaries." 
    : "Deploy a new promotional coupon code for customer cart checkout.";

$codeVal = $coupon ? $coupon->code : '';
$discountTypeVal = $coupon ? $coupon->discount_type : 'percentage';
$discountAmountVal = $coupon ? (float) $coupon->discount_amount : '';
$minOrderVal = $coupon ? (float) $coupon->min_order_amount : '0';
$maxDiscountVal = $coupon && $coupon->max_discount_amount !== null ? (float) $coupon->max_discount_amount : '';
$usageLimitVal = $coupon && $coupon->usage_limit !== null ? (int) $coupon->usage_limit : '';
$perCustomerVal = $coupon ? (int) $coupon->per_customer_limit : '1';
$startDateVal = $coupon && !empty($coupon->start_date) ? date('Y-m-d\TH:i', strtotime((string) $coupon->start_date)) : '';
$endDateVal = $coupon && !empty($coupon->end_date) ? date('Y-m-d\TH:i', strtotime((string) $coupon->end_date)) : '';
$statusVal = $coupon ? $coupon->status : 'active';
?>

<div style="max-width: 900px; margin: 0 auto;">
    <!-- Top Header -->
    <div style="margin-bottom: 24px;">
        <a href="/admin/coupons" style="color: var(--admin-muted); font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 8px;">
            ← Back to Coupons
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

    <!-- Coupon Form Card -->
    <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 28px;">
        <form method="POST" action="<?= $actionUrl ?>">
            <?= csrf_field() ?>

            <!-- Section 1: Coupon Code & Status -->
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label for="code" style="display: block; font-size: 13px; font-weight: 600; color: #FFF; margin-bottom: 8px;">
                        Coupon Code <span style="color: #EF4444;">*</span>
                    </label>
                    <div style="display: flex; gap: 8px;">
                        <input 
                            type="text" 
                            id="code" 
                            name="code" 
                            required 
                            placeholder="e.g. TECH2026, FLAGSHIP10" 
                            value="<?= \App\Core\View::e($codeVal) ?>"
                            style="flex: 1; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 14px; font-family: monospace; font-weight: 700; text-transform: uppercase;"
                            oninput="this.value = this.value.toUpperCase().replace(/[^A-Z0-9_-]/g, '')"
                        >
                        <button 
                            type="button" 
                            onclick="generateRandomCode()"
                            style="background: rgba(255, 255, 255, 0.05); border: 1px solid var(--admin-border); color: #FFF; padding: 0 14px; border-radius: 8px; font-size: 12px; cursor: pointer; white-space: nowrap;"
                        >
                            🎲 Generate
                        </button>
                    </div>
                    <span style="display: block; font-size: 12px; color: var(--admin-muted); margin-top: 4px;">
                        Customer enters this code at cart checkout. Auto-capitalized.
                    </span>
                </div>

                <div>
                    <label for="status" style="display: block; font-size: 13px; font-weight: 600; color: #FFF; margin-bottom: 8px;">
                        Status
                    </label>
                    <select 
                        id="status" 
                        name="status" 
                        style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 14px;"
                    >
                        <option value="active" <?= $statusVal === 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="inactive" <?= $statusVal === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>
            </div>

            <!-- Section 2: Discount Type & Amount -->
            <div style="background: rgba(255, 255, 255, 0.02); border: 1px solid var(--admin-border); border-radius: 10px; padding: 20px; margin-bottom: 24px;">
                <h3 style="font-size: 14px; font-weight: 600; color: #FFF; margin-bottom: 16px;">Discount Rules</h3>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px;">
                    <div>
                        <label for="discount_type" style="display: block; font-size: 13px; font-weight: 600; color: #FFF; margin-bottom: 8px;">
                            Discount Type <span style="color: #EF4444;">*</span>
                        </label>
                        <select 
                            id="discount_type" 
                            name="discount_type" 
                            onchange="handleTypeChange(this.value)"
                            style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 14px;"
                        >
                            <option value="percentage" <?= $discountTypeVal === 'percentage' ? 'selected' : '' ?>>Percentage (%)</option>
                            <option value="fixed" <?= $discountTypeVal === 'fixed' ? 'selected' : '' ?>>Fixed Amount (৳ BDT)</option>
                        </select>
                    </div>

                    <div>
                        <label for="discount_amount" id="label-discount-amount" style="display: block; font-size: 13px; font-weight: 600; color: #FFF; margin-bottom: 8px;">
                            Discount Value (%) <span style="color: #EF4444;">*</span>
                        </label>
                        <input 
                            type="number" 
                            step="0.01" 
                            min="0.01" 
                            id="discount_amount" 
                            name="discount_amount" 
                            required 
                            placeholder="e.g. 15 or 500" 
                            value="<?= \App\Core\View::e((string) $discountAmountVal) ?>"
                            style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 14px;"
                        >
                    </div>

                    <div id="col-max-discount">
                        <label for="max_discount_amount" style="display: block; font-size: 13px; font-weight: 600; color: #FFF; margin-bottom: 8px;">
                            Max Discount Cap (৳)
                        </label>
                        <input 
                            type="number" 
                            step="0.01" 
                            min="0" 
                            id="max_discount_amount" 
                            name="max_discount_amount" 
                            placeholder="e.g. 2000 (Optional)" 
                            value="<?= \App\Core\View::e((string) $maxDiscountVal) ?>"
                            style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 14px;"
                        >
                        <span style="display: block; font-size: 11px; color: var(--admin-muted); margin-top: 4px;">Caps percentage discount</span>
                    </div>
                </div>
            </div>

            <!-- Section 3: Requirements & Limits -->
            <div style="background: rgba(255, 255, 255, 0.02); border: 1px solid var(--admin-border); border-radius: 10px; padding: 20px; margin-bottom: 24px;">
                <h3 style="font-size: 14px; font-weight: 600; color: #FFF; margin-bottom: 16px;">Thresholds &amp; Usage Limits</h3>

                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px;">
                    <div>
                        <label for="min_order_amount" style="display: block; font-size: 13px; font-weight: 600; color: #FFF; margin-bottom: 8px;">
                            Min Order Amount (৳)
                        </label>
                        <input 
                            type="number" 
                            step="0.01" 
                            min="0" 
                            id="min_order_amount" 
                            name="min_order_amount" 
                            placeholder="0 for no minimum" 
                            value="<?= \App\Core\View::e((string) $minOrderVal) ?>"
                            style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 14px;"
                        >
                        <span style="display: block; font-size: 11px; color: var(--admin-muted); margin-top: 4px;">Minimum cart subtotal needed</span>
                    </div>

                    <div>
                        <label for="usage_limit" style="display: block; font-size: 13px; font-weight: 600; color: #FFF; margin-bottom: 8px;">
                            Total Usage Limit
                        </label>
                        <input 
                            type="number" 
                            min="1" 
                            id="usage_limit" 
                            name="usage_limit" 
                            placeholder="Leave empty for unlimited" 
                            value="<?= \App\Core\View::e((string) $usageLimitVal) ?>"
                            style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 14px;"
                        >
                        <span style="display: block; font-size: 11px; color: var(--admin-muted); margin-top: 4px;">Max times coupon can be used storewide</span>
                    </div>

                    <div>
                        <label for="per_customer_limit" style="display: block; font-size: 13px; font-weight: 600; color: #FFF; margin-bottom: 8px;">
                            Per-Customer Limit
                        </label>
                        <input 
                            type="number" 
                            min="1" 
                            id="per_customer_limit" 
                            name="per_customer_limit" 
                            required 
                            placeholder="1" 
                            value="<?= \App\Core\View::e((string) $perCustomerVal) ?>"
                            style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 14px;"
                        >
                        <span style="display: block; font-size: 11px; color: var(--admin-muted); margin-top: 4px;">Max times single customer can use code</span>
                    </div>
                </div>
            </div>

            <!-- Section 4: Schedule / Date Range -->
            <div style="background: rgba(255, 255, 255, 0.02); border: 1px solid var(--admin-border); border-radius: 10px; padding: 20px; margin-bottom: 28px;">
                <h3 style="font-size: 14px; font-weight: 600; color: #FFF; margin-bottom: 16px;">Campaign Schedule</h3>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div>
                        <label for="start_date" style="display: block; font-size: 13px; font-weight: 600; color: #FFF; margin-bottom: 8px;">
                            Start Date &amp; Time
                        </label>
                        <input 
                            type="datetime-local" 
                            id="start_date" 
                            name="start_date" 
                            value="<?= \App\Core\View::e($startDateVal) ?>"
                            style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 14px;"
                        >
                        <span style="display: block; font-size: 11px; color: var(--admin-muted); margin-top: 4px;">Leave empty for immediate activation</span>
                    </div>

                    <div>
                        <label for="end_date" style="display: block; font-size: 13px; font-weight: 600; color: #FFF; margin-bottom: 8px;">
                            Expiration Date &amp; Time
                        </label>
                        <input 
                            type="datetime-local" 
                            id="end_date" 
                            name="end_date" 
                            value="<?= \App\Core\View::e($endDateVal) ?>"
                            style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 14px;"
                        >
                        <span style="display: block; font-size: 11px; color: var(--admin-muted); margin-top: 4px;">Leave empty for perpetual validity</span>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div style="display: flex; justify-content: flex-end; gap: 12px; border-top: 1px solid var(--admin-border); padding-top: 20px;">
                <a href="/admin/coupons" style="background: transparent; border: 1px solid var(--admin-border); color: var(--admin-muted); padding: 10px 20px; border-radius: 8px; font-size: 13px; font-weight: 500; text-decoration: none;">
                    Cancel
                </a>
                <button type="submit" style="background: var(--admin-accent); color: #FFF; border: none; padding: 10px 24px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer;">
                    <?= $isEdit ? 'Update Coupon' : 'Create Coupon' ?>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function generateRandomCode() {
    var prefixes = ['FLAGSHIP', 'TECH', 'DEAL', 'SUPER', 'BOOST', 'PROMO'];
    var prefix = prefixes[Math.floor(Math.random() * prefixes.length)];
    var randomNum = Math.floor(100 + Math.random() * 900);
    var input = document.getElementById('code');
    if (input) {
        input.value = prefix + randomNum;
    }
}

function handleTypeChange(val) {
    var label = document.getElementById('label-discount-amount');
    var maxCol = document.getElementById('col-max-discount');
    var amountInput = document.getElementById('discount_amount');

    if (val === 'percentage') {
        if (label) label.innerHTML = 'Discount Value (%) <span style="color: #EF4444;">*</span>';
        if (maxCol) maxCol.style.display = 'block';
        if (amountInput) {
            amountInput.max = '100';
            amountInput.placeholder = 'e.g. 15 (for 15%)';
        }
    } else {
        if (label) label.innerHTML = 'Discount Value (৳ BDT) <span style="color: #EF4444;">*</span>';
        if (maxCol) maxCol.style.display = 'none';
        if (amountInput) {
            amountInput.removeAttribute('max');
            amountInput.placeholder = 'e.g. 500 (for ৳500 off)';
        }
    }
}

// Initial trigger
document.addEventListener('DOMContentLoaded', function() {
    var select = document.getElementById('discount_type');
    if (select) {
        handleTypeChange(select.value);
    }
});
</script>
