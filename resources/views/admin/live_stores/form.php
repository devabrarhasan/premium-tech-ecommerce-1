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
</style>

<div class="live-store-form-page" style="max-width: 900px; margin: 0 auto;">

    <!-- Top Navigation -->
    <div style="margin-bottom: 20px;">
        <a href="<?= url('/admin/live-stores') ?>" style="display: inline-flex; align-items: center; gap: 6px; color: #64748B; font-size: 13px; text-decoration: none; font-weight: 500; transition: color 0.15s ease;" onmouseover="this.style.color='#EA580C';" onmouseout="this.style.color='#64748B';">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
            <span>Back to Live Stores</span>
        </a>
    </div>

    <!-- Header -->
    <div style="margin-bottom: 24px;">
        <h1 style="font-size: 24px; font-weight: 800; color: #0F172A; margin: 0; letter-spacing: -0.02em;">
            <?= $isEdit ? 'Edit Live Store Location' : 'Add New Live Store' ?>
        </h1>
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
    <form method="POST" action="<?= $actionUrl ?>" style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 28px; box-shadow: 0 1px 3px rgba(15,23,42,0.04);">
        <?= Csrf::field() ?>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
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
                    style="width: 100%; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 14px; color: #0F172A; transition: border-color 0.15s, box-shadow 0.15s;"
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
                    style="width: 100%; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 14px; color: #0F172A; transition: border-color 0.15s, box-shadow 0.15s;"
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
                    style="width: 100%; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 14px; color: #0F172A; transition: border-color 0.15s, box-shadow 0.15s;"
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
                    style="width: 100%; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 14px; color: #0F172A; resize: vertical; font-family: inherit; transition: border-color 0.15s, box-shadow 0.15s;"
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
                    style="width: 100%; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 14px; color: #0F172A; transition: border-color 0.15s, box-shadow 0.15s;"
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
                    style="width: 100%; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 14px; color: #0F172A; transition: border-color 0.15s, box-shadow 0.15s;"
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
                    style="width: 100%; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 14px; color: #0F172A; transition: border-color 0.15s, box-shadow 0.15s;"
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
                    style="width: 100%; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 14px; color: #0F172A; transition: border-color 0.15s, box-shadow 0.15s;"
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
                    style="width: 100%; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 14px; color: #0F172A; transition: border-color 0.15s, box-shadow 0.15s;"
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
                    style="width: 100%; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 14px; color: #0F172A; transition: border-color 0.15s, box-shadow 0.15s;"
                >
                <span style="font-size: 12px; color: #64748B;">Lower numbers appear first.</span>
            </div>

            <!-- Status -->
            <div>
                <label style="display: block; font-size: 13px; font-weight: 700; color: #0F172A; margin-bottom: 6px;">
                    Store Visibility Status
                </label>
                <select name="status" style="width: 100%; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 14px; color: #0F172A; background: #FFFFFF; transition: border-color 0.15s, box-shadow 0.15s;">
                    <option value="active" <?= ($store['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Active (Visible on Customer Support Center)</option>
                    <option value="inactive" <?= ($store['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive / Draft (Hidden from Customers)</option>
                </select>
            </div>
        </div>

        <!-- Form Actions -->
        <div style="margin-top: 32px; padding-top: 20px; border-top: 1px solid #E2E8F0; display: flex; justify-content: flex-end; gap: 12px; align-items: center;">
            <a href="<?= url('/admin/live-stores') ?>" style="padding: 10px 18px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 13.5px; font-weight: 600; color: #475569; text-decoration: none; background: #FFFFFF; transition: all 0.15s ease;" onmouseover="this.style.background='#F8FAFC'; this.style.borderColor='#94A3B8';" onmouseout="this.style.background='#FFFFFF'; this.style.borderColor='#CBD5E1';">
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
