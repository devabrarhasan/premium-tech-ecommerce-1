<?php
/**
 * Admin Live Store Create / Edit Form
 *
 * @var array|null $store
 * @var string $mode
 * @var string $pageTitle
 */
use App\Core\View;
use App\Core\Session;
use App\Core\Security\Csrf;

$isEdit = $mode === 'edit';
$actionUrl = $isEdit ? url('/admin/live-stores/' . $store['id']) : url('/admin/live-stores');
?>

<style>
.live-store-form-page input:focus,
.live-store-form-page textarea:focus,
.live-store-form-page select:focus {
    border-color: #EA580C !important;
    box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.15) !important;
    outline: none !important;
}

/* Ensure action button text & svg icons stay white */
.live-store-form-page .btn-orange-primary,
.live-store-form-page .btn-orange-primary * {
    color: #FFFFFF !important;
    stroke: #FFFFFF !important;
}

.store-form-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 28px;
    box-shadow: 0 1px 3px rgba(15,23,42,0.04);
}

.store-form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.store-form-actions {
    margin-top: 32px;
    padding-top: 20px;
    border-top: 1px solid #E2E8F0;
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    align-items: center;
}

/* =========================================================================
   RESPONSIVE BREAKPOINTS (768px, 480px, 340px)
   ========================================================================= */

@media (max-width: 768px) {
    .live-store-form-page {
        padding-bottom: 24px;
    }
    .store-form-card {
        padding: 20px 16px !important;
        border-radius: 10px !important;
    }
    .store-form-grid {
        grid-template-columns: 1fr !important;
        gap: 16px !important;
    }
    .store-form-grid > div {
        grid-column: span 1 !important;
    }
    /* iOS auto-zoom prevention */
    .live-store-form-page input,
    .live-store-form-page select,
    .live-store-form-page textarea {
        font-size: 16px !important;
    }
    .store-form-header h1 {
        font-size: 21px !important;
    }
}

@media (max-width: 480px) {
    .store-form-card {
        padding: 16px 12px !important;
    }
    .store-form-header h1 {
        font-size: 19px !important;
    }
    .store-form-header p {
        font-size: 12.5px !important;
    }
    .store-form-actions {
        flex-direction: column-reverse !important;
        gap: 10px !important;
        width: 100% !important;
    }
    .store-form-actions a,
    .store-form-actions button {
        width: 100% !important;
        min-height: 42px !important;
        justify-content: center !important;
        display: inline-flex !important;
        align-items: center !important;
        text-align: center !important;
        box-sizing: border-box !important;
    }
}

@media (max-width: 340px) {
    .store-form-header h1 {
        font-size: 17px !important;
    }
}
</style>

<div class="live-store-form-page" style="max-width: 900px; margin: 0 auto;">

    <!-- Top Navigation -->
    <div style="margin-bottom: 20px;">
        <a href="<?= url('/admin/live-stores') ?>" id="btn-back-store" onclick="event.preventDefault(); handleStoreFormLeave('<?= url('/admin/live-stores') ?>');" style="display: inline-flex; align-items: center; gap: 6px; color: #64748B; font-size: 13px; text-decoration: none; font-weight: 500; transition: color 0.15s ease;" onmouseover="this.style.color='#EA580C';" onmouseout="this.style.color='#64748B';">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
            <span>Back to Live Stores</span>
        </a>
    </div>

    <!-- Header -->
    <div class="store-form-header" style="margin-bottom: 24px;">
        <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
            <h1 style="font-size: 24px; font-weight: 800; color: #0F172A; margin: 0; letter-spacing: -0.02em;">
                <?= $isEdit ? 'Edit Live Store Location' : 'Add New Live Store' ?>
            </h1>
            <span id="top-dirty-status-badge" style="display: none; align-items: center; gap: 5px; padding: 3px 10px; background: #FFF7ED; border: 1px solid #FDBA74; border-radius: 9999px; font-size: 12px; font-weight: 700; color: #EA580C; letter-spacing: 0.02em;">
                <svg width="10" height="10" viewBox="0 0 24 24" fill="#EA580C"><circle cx="12" cy="12" r="10"/></svg>
                <span>Unsaved Changes</span>
            </span>
        </div>
        <p style="font-size: 13.5px; color: #64748B; margin: 4px 0 0 0;">
            <?= $isEdit ? 'Update physical store details, address, contact hotline, or operating schedule.' : 'Register a new offline store or experience center address for customer discovery.' ?>
        </p>
    </div>

    <!-- Flash Alerts -->
    <?php if ($flashError = Session::getFlash('error')): ?>
        <div style="background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; font-size: 13.5px; font-weight: 500;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <span><?= View::e($flashError) ?></span>
        </div>
    <?php endif; ?>

    <!-- Form Card -->
    <form method="POST" id="liveStoreForm" action="<?= $actionUrl ?>" class="store-form-card">
        <?= Csrf::field() ?>

        <div class="store-form-grid">
            <!-- Store Name -->
            <div style="grid-column: span 2;">
                <label style="display: block; font-size: 13px; font-weight: 700; color: #0F172A; margin-bottom: 6px;">
                    Store / Center Name <span style="color: #DC2626;">*</span>
                </label>
                <input
                    type="text"
                    name="name"
                    required
                    value="<?= View::e($store['name'] ?? '') ?>"
                    placeholder="e.g. Bashundhara City Flagship Store"
                    style="width: 100%; box-sizing: border-box; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 14px; color: #0F172A; transition: border-color 0.15s, box-shadow 0.15s;"
                >
            </div>

            <!-- Branch / Area Subtitle -->
            <div>
                <label style="display: block; font-size: 13px; font-weight: 700; color: #0F172A; margin-bottom: 6px;">
                    Branch / Area Name
                </label>
                <input
                    type="text"
                    name="branch_name"
                    value="<?= View::e($store['branch_name'] ?? '') ?>"
                    placeholder="e.g. Panthapath Outlet / Level 5"
                    style="width: 100%; box-sizing: border-box; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 14px; color: #0F172A; transition: border-color 0.15s, box-shadow 0.15s;"
                >
            </div>

            <!-- Badge / Tag -->
            <div>
                <label style="display: block; font-size: 13px; font-weight: 700; color: #0F172A; margin-bottom: 6px;">
                    Badge Label
                </label>
                <input
                    type="text"
                    name="badge"
                    value="<?= View::e($store['badge'] ?? 'Live Store') ?>"
                    placeholder="e.g. Flagship Store, Experience Center, Lounge"
                    style="width: 100%; box-sizing: border-box; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 14px; color: #0F172A; transition: border-color 0.15s, box-shadow 0.15s;"
                >
            </div>

            <!-- Full Address -->
            <div style="grid-column: span 2;">
                <label style="display: block; font-size: 13px; font-weight: 700; color: #0F172A; margin-bottom: 6px;">
                    Physical Address <span style="color: #DC2626;">*</span>
                </label>
                <textarea
                    name="address"
                    rows="3"
                    required
                    placeholder="Enter complete showroom address, building, road, and postal code..."
                    style="width: 100%; box-sizing: border-box; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 14px; color: #0F172A; resize: vertical; font-family: inherit; transition: border-color 0.15s, box-shadow 0.15s;"
                ><?= View::e($store['address'] ?? '') ?></textarea>
            </div>

            <!-- City -->
            <div>
                <label style="display: block; font-size: 13px; font-weight: 700; color: #0F172A; margin-bottom: 6px;">
                    City / Division
                </label>
                <input
                    type="text"
                    name="city"
                    value="<?= View::e($store['city'] ?? 'Dhaka') ?>"
                    placeholder="e.g. Dhaka, Chittagong, Sylhet"
                    style="width: 100%; box-sizing: border-box; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 14px; color: #0F172A; transition: border-color 0.15s, box-shadow 0.15s;"
                >
            </div>

            <!-- Phone / Hotline -->
            <div>
                <label style="display: block; font-size: 13px; font-weight: 700; color: #0F172A; margin-bottom: 6px;">
                    Store Phone / Hotline
                </label>
                <input
                    type="text"
                    name="phone"
                    value="<?= View::e($store['phone'] ?? '') ?>"
                    placeholder="e.g. +880 1711-223344"
                    style="width: 100%; box-sizing: border-box; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 14px; color: #0F172A; transition: border-color 0.15s, box-shadow 0.15s;"
                >
            </div>

            <!-- Email -->
            <div>
                <label style="display: block; font-size: 13px; font-weight: 700; color: #0F172A; margin-bottom: 6px;">
                    Store Email Address
                </label>
                <input
                    type="email"
                    name="email"
                    value="<?= View::e($store['email'] ?? '') ?>"
                    placeholder="e.g. banani.store@techstore.com"
                    style="width: 100%; box-sizing: border-box; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 14px; color: #0F172A; transition: border-color 0.15s, box-shadow 0.15s;"
                >
            </div>

            <!-- Operating Hours -->
            <div>
                <label style="display: block; font-size: 13px; font-weight: 700; color: #0F172A; margin-bottom: 6px;">
                    Operating Hours / Schedule
                </label>
                <input
                    type="text"
                    name="operating_hours"
                    value="<?= View::e($store['operating_hours'] ?? '10:00 AM – 8:30 PM (Open 7 Days)') ?>"
                    placeholder="e.g. 10:00 AM – 8:30 PM (Open 7 Days)"
                    style="width: 100%; box-sizing: border-box; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 14px; color: #0F172A; transition: border-color 0.15s, box-shadow 0.15s;"
                >
            </div>

            <!-- Google Map Directions Link -->
            <div style="grid-column: span 2;">
                <label style="display: block; font-size: 13px; font-weight: 700; color: #0F172A; margin-bottom: 6px;">
                    Google Maps / Directions Link
                </label>
                <input
                    type="url"
                    name="map_link"
                    value="<?= View::e($store['map_link'] ?? '') ?>"
                    placeholder="e.g. https://maps.google.com/?q=23.7508,90.3928 or Google Maps share URL"
                    style="width: 100%; box-sizing: border-box; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 14px; color: #0F172A; transition: border-color 0.15s, box-shadow 0.15s;"
                >
            </div>

            <!-- Display Order -->
            <div>
                <label style="display: block; font-size: 13px; font-weight: 700; color: #0F172A; margin-bottom: 6px;">
                    Display Sort Order
                </label>
                <input
                    type="number"
                    name="sort_order"
                    min="0"
                    value="<?= (int)($store['sort_order'] ?? 0) ?>"
                    style="width: 100%; box-sizing: border-box; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 14px; color: #0F172A; transition: border-color 0.15s, box-shadow 0.15s;"
                >
                <span style="font-size: 12px; color: #64748B;">Lower numbers appear first.</span>
            </div>

            <!-- Status -->
            <div>
                <label style="display: block; font-size: 13px; font-weight: 700; color: #0F172A; margin-bottom: 6px;">
                    Store Visibility Status
                </label>
                <select name="status" style="width: 100%; box-sizing: border-box; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 14px; color: #0F172A; background: #FFFFFF; transition: border-color 0.15s, box-shadow 0.15s;">
                    <option value="active" <?= ($store['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Active (Visible on Customer Support Center)</option>
                    <option value="inactive" <?= ($store['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive / Draft (Hidden from Customers)</option>
                </select>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="store-form-actions">
            <a href="<?= url('/admin/live-stores') ?>" id="btn-cancel-store" onclick="event.preventDefault(); handleStoreFormLeave('<?= url('/admin/live-stores') ?>');" style="padding: 10px 18px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 13.5px; font-weight: 600; color: #475569; text-decoration: none; background: #FFFFFF; transition: all 0.15s ease;" onmouseover="this.style.background='#F8FAFC'; this.style.borderColor='#94A3B8';" onmouseout="this.style.background='#FFFFFF'; this.style.borderColor='#CBD5E1';">
                Cancel
            </a>
            <button
                type="submit"
                class="btn-orange-primary"
                style="background: #EA580C; color: #FFFFFF !important; border: none; padding: 10px 24px; border-radius: 8px; font-size: 13.5px; font-weight: 600; cursor: pointer; box-shadow: 0 2px 8px rgba(234,88,12,0.28); transition: all 0.15s ease;"
                onmouseover="this.style.background='#C2410C'; this.style.boxShadow='0 4px 12px rgba(234,88,12,0.35)';"
                onmouseout="this.style.background='#EA580C'; this.style.boxShadow='0 2px 8px rgba(234,88,12,0.28)';"
            >
                <span style="color: #FFFFFF !important;"><?= $isEdit ? 'Save Changes' : 'Create Live Store' ?></span>
            </button>
        </div>
    </form>

</div>

<script>
// -------------------------------------------------------------
// Live Store Form Dirty Tracking & Confirmation Guard
// -------------------------------------------------------------
var storesBaseUrl = '<?= url('/admin/live-stores') ?>';
var initialStoreSnapshot = '';
var isStoreFormSubmitting = false;

function serializeStoreFormState() {
    var form = document.getElementById('liveStoreForm');
    if (!form) return '';
    var elements = form.querySelectorAll('input, select, textarea');
    var state = [];
    elements.forEach(function(el) {
        if (!el.name) return;
        if (el.type === 'submit' || el.type === 'button') return;
        if (el.type === 'checkbox') {
            state.push(el.name + '=' + (el.checked ? '1' : '0'));
        } else if (el.type === 'radio') {
            if (el.checked) state.push(el.name + '=' + el.value);
        } else {
            state.push(el.name + '=' + (el.value || ''));
        }
    });
    return state.join('&');
}

function isStoreFormDirty() {
    if (isStoreFormSubmitting) return false;
    var current = serializeStoreFormState();
    return initialStoreSnapshot !== '' && current !== initialStoreSnapshot;
}

function updateStoreDirtyBadge() {
    var badge = document.getElementById('top-dirty-status-badge');
    if (!badge) return;
    badge.style.display = isStoreFormDirty() ? 'inline-flex' : 'none';
}

function handleStoreFormLeave(destination) {
    if (!isStoreFormDirty()) {
        isStoreFormSubmitting = true;
        window.location.href = destination;
        return;
    }

    var title = 'Unsaved Changes';
    var message = 'You have unsaved changes in this store location form. If you leave without saving, your edits will be discarded. Do you want to discard changes?';

    if (window.AdminConfirm) {
        window.AdminConfirm({
            title: title,
            message: message,
            confirmText: 'Discard Changes',
            cancelText: 'Keep Editing',
            type: 'warning'
        }).then(function(confirmed) {
            if (confirmed) {
                isStoreFormSubmitting = true;
                window.location.href = destination;
            }
        });
    } else {
        if (confirm(message)) {
            isStoreFormSubmitting = true;
            window.location.href = destination;
        }
    }
}
window.handleStoreFormLeave = handleStoreFormLeave;

document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        initialStoreSnapshot = serializeStoreFormState();
        updateStoreDirtyBadge();
    }, 100);

    document.addEventListener('input', function(e) {
        if (e.target && e.target.closest('#liveStoreForm')) {
            updateStoreDirtyBadge();
        }
    });
    document.addEventListener('change', function(e) {
        if (e.target && e.target.closest('#liveStoreForm')) {
            updateStoreDirtyBadge();
        }
    });

    var sForm = document.getElementById('liveStoreForm');
    if (sForm) {
        sForm.addEventListener('submit', function() {
            isStoreFormSubmitting = true;
        });
    }

    document.addEventListener('click', function(e) {
        if (isStoreFormSubmitting) return;

        var link = e.target.closest('a');
        if (!link) return;

        var href = link.getAttribute('href');
        if (!href || href === '#' || href.startsWith('javascript:')) return;
        if (link.target === '_blank') return;
        if (link.id === 'btn-cancel-store' || link.id === 'btn-back-store') {
            return;
        }

        if (isStoreFormDirty()) {
            e.preventDefault();
            e.stopPropagation();
            handleStoreFormLeave(link.href);
        }
    }, true);

    try {
        history.pushState({ page: 'store_form' }, '', location.href);
        window.addEventListener('popstate', function() {
            if (isStoreFormDirty() && !isStoreFormSubmitting) {
                history.pushState({ page: 'store_form' }, '', location.href);
                handleStoreFormLeave(storesBaseUrl);
            }
        });
    } catch(err) {}

    window.addEventListener('beforeunload', function(e) {
        if (isStoreFormDirty() && !isStoreFormSubmitting) {
            e.preventDefault();
            e.returnValue = '';
            return '';
        }
    });
});
</script>
