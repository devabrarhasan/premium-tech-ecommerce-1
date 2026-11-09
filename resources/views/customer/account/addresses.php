<?php
    /**
     * Customer Saved Addresses View (PRD Section 71 & Worklog Step 30)
     * Real dynamic database data, clean cards-only view, and interactive modal dialog.
     * 
     * @var object|array $user
     * @var array $addresses
     * @var ?array $editingAddress
     * @var int $wishlistCount
     * @var string $activeTab
     * @var array $breadcrumbs
     * @var string $pageTitle
     */
    use App\Core\View;
    use App\Core\Session;

    $userName = is_array($user) ? ($user['name'] ?? '') : ($user->name ?? '');
    $userPhone = is_array($user) ? ($user['phone'] ?? '') : ($user->phone ?? '');
    $divisions = ['Dhaka', 'Chittagong', 'Rajshahi', 'Khulna', 'Barisal', 'Sylhet', 'Rangpur', 'Mymensingh'];
?>

<div class="account-page-container">
    <div class="container">

        <!-- Breadcrumb Navigation -->
        <nav class="breadcrumb-nav" aria-label="Breadcrumb">
            <ol class="breadcrumb-list">
                <?php foreach ($breadcrumbs as $crumb): ?>
                    <li class="breadcrumb-item <?= $crumb['url'] === null ? 'active' : '' ?>">
                        <?php if ($crumb['url'] !== null): ?>
                            <a href="<?= View::e($crumb['url']) ?>"><?= View::e($crumb['name']) ?></a>
                        <?php else: ?>
                            <span><?= View::e($crumb['name']) ?></span>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ol>
        </nav>

        <div class="account-layout-grid">

            <!-- Sidebar Partial (PRD Section 65) -->
            <?php require __DIR__ . '/partials/sidebar.php'; ?>

            <!-- Main Addresses Area (PRD Section 71) -->
            <main class="account-main-content">

                <!-- Section Header -->
                <div class="account-section-header">
                    <div class="section-title-wrap">
                        <div class="title-with-badge">
                            <h1 class="page-main-heading">Saved Addresses</h1>
                            <span class="count-pill-modern"><?= count($addresses) ?> <?= count($addresses) === 1 ? 'Destination' : 'Destinations' ?></span>
                        </div>
                        <p class="section-subtitle">Manage your delivery destinations for fast, one-click checkout across Bangladesh.</p>
                    </div>
                    <div class="header-extra-action">
                        <button type="button" class="btn btn-primary btn-sm btn-open-address-modal" id="btn-add-new-address" onclick="openAddressModal()">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="12" y1="5" x2="12" y2="19"/>
                                <line x1="5" y1="12" x2="19" y2="12"/>
                            </svg>
                            <span>Add New Address</span>
                        </button>
                    </div>
                </div>

                <!-- Flash Notifications -->
                <?php if ($flashSuccess = Session::getFlash('success')): ?>
                    <div class="alert-box alert-success" role="alert">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                            <polyline points="22 4 12 14.01 9 11.01"/>
                        </svg>
                        <span><?= View::e($flashSuccess) ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($flashError = Session::getFlash('error')): ?>
                    <div class="alert-box alert-danger" role="alert">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        <span><?= View::e($flashError) ?></span>
                    </div>
                <?php endif; ?>

                <!-- Saved Addresses Cards Grid (PRD Section 71) -->
                <?php if (empty($addresses)): ?>
                    <div class="account-empty-state empty-address-box">
                        <div class="empty-icon-wrap icon-pulse-subtle">
                            <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                        </div>
                        <h3>No Saved Addresses Yet</h3>
                        <p>Save your home, apartment, or office delivery address to experience lightning-fast, 1-click checkout on all future orders.</p>
                        <button type="button" class="btn btn-primary" onclick="openAddressModal()" style="margin-top: 14px;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="12" y1="5" x2="12" y2="19"/>
                                <line x1="5" y1="12" x2="19" y2="12"/>
                            </svg>
                            <span>Add Your First Address</span>
                        </button>
                    </div>
                <?php else: ?>
                    <div class="address-cards-grid">
                        <?php foreach ($addresses as $addr): ?>
                            <?php 
                                $isDef = !empty($addr['is_default']);
                                $addrType = strtolower($addr['type'] ?? 'home');
                                $typeLabel = $addrType === 'office' ? 'Office' : ($addrType === 'other' ? 'Other' : 'Home');
                                $jsonPayload = json_encode($addr, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
                            ?>
                            <div class="address-card <?= $isDef ? 'address-card-default' : '' ?>" id="address-card-<?= (int) $addr['id'] ?>">
                                
                                <div class="address-card-header">
                                    <div class="address-type-tag type-<?= View::e($addrType) ?>">
                                        <?php if ($addrType === 'office'): ?>
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <rect x="2" y="7" width="20" height="14" rx="2" ry="2"/>
                                                <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>
                                            </svg>
                                        <?php elseif ($addrType === 'other'): ?>
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <circle cx="12" cy="12" r="10"/>
                                                <polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/>
                                            </svg>
                                        <?php else: ?>
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                                                <polyline points="9 22 9 12 15 12 15 22"/>
                                            </svg>
                                        <?php endif; ?>
                                        <span><?= View::e($typeLabel) ?></span>
                                    </div>

                                    <?php if ($isDef): ?>
                                        <span class="badge-default-address" title="Primary delivery address used for automatic checkout">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor">
                                                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                                            </svg>
                                            Default Shipping
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <div class="address-card-body">
                                    <h3 class="address-recipient-name"><?= View::e($addr['name']) ?></h3>
                                    <p class="address-recipient-phone">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                                        </svg>
                                        <span><?= View::e($addr['phone']) ?></span>
                                    </p>
                                    <div class="address-text-details">
                                        <p class="address-line"><?= View::e($addr['address']) ?></p>
                                        <p class="address-location">
                                            <?= !empty($addr['area']) ? View::e($addr['area']) . ', ' : '' ?>
                                            <?= View::e($addr['district'] ?? 'Dhaka') ?>
                                            <?= !empty($addr['division']) ? ', ' . View::e($addr['division']) : '' ?>
                                        </p>
                                        <?php if (!empty($addr['description'])): ?>
                                            <p class="address-description-note">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <circle cx="12" cy="12" r="10"/>
                                                    <line x1="12" y1="16" x2="12" y2="12"/>
                                                    <line x1="12" y1="8" x2="12.01" y2="8"/>
                                                </svg>
                                                <span><?= View::e($addr['description']) ?></span>
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="address-card-actions">
                                    <?php if (!$isDef): ?>
                                        <form action="<?= url('/account/addresses/' . (int) $addr['id'] . '/set-default') ?>" method="POST" class="inline-action-form">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn-card-action btn-set-default" title="Set as default shipping address">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                                                </svg>
                                                Set Default
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                    <button type="button" 
                                            class="btn-card-action btn-edit-address" 
                                            data-address="<?= View::e($jsonPayload) ?>" 
                                            onclick="openEditAddressModal(this)">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                        </svg>
                                        <span>Edit</span>
                                    </button>

                                    <form action="<?= url('/account/addresses/' . (int) $addr['id'] . '/delete') ?>" method="POST" class="inline-action-form" onsubmit="return confirm('Are you sure you want to delete this address?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn-card-action btn-delete-address" title="Delete address">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <polyline points="3 6 5 6 21 6"/>
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                            </svg>
                                            <span>Delete</span>
                                        </button>
                                    </form>
                                </div>

                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

            </main>

        </div>

    </div>
</div>

<!-- ========================================================================= -->
<!-- ADD / EDIT ADDRESS MODAL DIALOG (PRD Section 71)                          -->
<!-- ========================================================================= -->
<div class="address-modal-backdrop" id="address-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="modal-title" style="display: none;">
    <div class="address-modal-container" id="address-modal-container">
        
        <!-- Modal Header -->
        <div class="address-modal-header">
            <div class="modal-header-icon-title">
                <div class="modal-icon-badge" id="modal-icon-badge">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#EA580C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                        <circle cx="12" cy="10" r="3"/>
                    </svg>
                </div>
                <div>
                    <h2 class="modal-title-text" id="modal-title">Add New Delivery Address</h2>
                    <p class="modal-subtitle-text" id="modal-subtitle">Enter accurate details to ensure timely parcel dispatch across Bangladesh.</p>
                </div>
            </div>
            <button type="button" class="modal-close-btn" onclick="closeAddressModal()" aria-label="Close dialog">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"/>
                    <line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>

        <!-- Modal Form Body -->
        <form action="<?= url('/account/addresses') ?>" method="POST" id="address-modal-form" class="address-modal-form">
            <?= csrf_field() ?>
            <input type="hidden" name="address_id" id="modal_address_id" value="" />

            <div class="modal-body-scrollable">
                <div class="form-row-grid">
                    <!-- Recipient Full Name -->
                    <div class="form-group-custom">
                        <label for="modal_address_name" class="form-label-custom">
                            Recipient Full Name <span class="required-mark">*</span>
                        </label>
                        <input type="text" 
                               id="modal_address_name" 
                               name="name" 
                               class="input-custom" 
                               required 
                               placeholder="e.g. Md Alif Hasan" 
                               autocomplete="name" />
                    </div>

                    <!-- Contact Phone -->
                    <div class="form-group-custom">
                        <label for="modal_address_phone" class="form-label-custom">
                            Contact Phone Number <span class="required-mark">*</span>
                        </label>
                        <input type="tel" 
                               id="modal_address_phone" 
                               name="phone" 
                               class="input-custom" 
                               required 
                               placeholder="e.g. 01712345678" 
                               autocomplete="tel" />
                    </div>
                </div>

                <!-- Detailed Street Address -->
                <div class="form-group-custom" style="margin-top: 14px;">
                    <label for="modal_address_details" class="form-label-custom">
                        Detailed Street Address <span class="required-mark">*</span>
                    </label>
                    <textarea id="modal_address_details" 
                              name="address" 
                              rows="3" 
                              class="input-custom textarea-custom" 
                              required 
                              placeholder="House/Apartment #, Flat, Road #, Sector/Block"></textarea>
                </div>

                <div class="form-row-grid-3" style="margin-top: 14px;">
                    <!-- District (City) -->
                    <div class="form-group-custom">
                        <label for="modal_address_district" class="form-label-custom">
                            District / City <span class="required-mark">*</span>
                        </label>
                        <input type="text" 
                               id="modal_address_district" 
                               name="district" 
                               class="input-custom" 
                               required 
                               placeholder="e.g. Dhaka, Chittagong" />
                    </div>

                    <!-- Area / Thana -->
                    <div class="form-group-custom">
                        <label for="modal_address_area" class="form-label-custom">
                            Area / Thana <span class="required-mark">*</span>
                        </label>
                        <input type="text" 
                               id="modal_address_area" 
                               name="area" 
                               class="input-custom" 
                               required 
                               placeholder="e.g. Dhanmondi, Banani" />
                    </div>

                    <!-- Division -->
                    <div class="form-group-custom">
                        <label for="modal_address_division" class="form-label-custom">
                            Division <span class="required-mark">*</span>
                        </label>
                        <select id="modal_address_division" name="division" class="input-custom select-custom" required>
                            <option value="">Select Division</option>
                            <?php foreach ($divisions as $div): ?>
                                <option value="<?= View::e($div) ?>"><?= View::e($div) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Description / Delivery Notes (Optional) -->
                <div class="form-group-custom" style="margin-top: 14px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                        <label for="modal_address_description" class="form-label-custom" style="margin-bottom: 0;">
                            Address Description / Delivery Notes
                        </label>
                        <span style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.04em;">Optional</span>
                    </div>
                    <textarea id="modal_address_description" 
                              name="description" 
                              rows="2" 
                              class="input-custom textarea-custom" 
                              placeholder="e.g. Landmark, nearby bank/school, 3rd floor, gate code, or delivery instructions (optional)"></textarea>
                </div>

                <!-- Address Type Pills -->
                <div class="form-group-custom" style="margin-top: 16px;">
                    <label class="form-label-custom">Address Type</label>
                    <div class="address-type-radios-modal">
                        <label class="type-pill-item selected" id="type-pill-home" onclick="selectAddressType('home')">
                            <input type="radio" name="type" id="type_radio_home" value="home" checked style="display:none;" />
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                                <polyline points="9 22 9 12 15 12 15 22"/>
                            </svg>
                            <span>Home</span>
                        </label>
                        <label class="type-pill-item" id="type-pill-office" onclick="selectAddressType('office')">
                            <input type="radio" name="type" id="type_radio_office" value="office" style="display:none;" />
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="2" y="7" width="20" height="14" rx="2" ry="2"/>
                                <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>
                            </svg>
                            <span>Office</span>
                        </label>
                        <label class="type-pill-item" id="type-pill-other" onclick="selectAddressType('other')">
                            <input type="radio" name="type" id="type_radio_other" value="other" style="display:none;" />
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/>
                                <polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/>
                            </svg>
                            <span>Other</span>
                        </label>
                    </div>
                </div>

                <!-- Set as Default Checkbox -->
                <div class="form-group-custom" style="margin-top: 16px;">
                    <label class="checkbox-custom-label">
                        <input type="checkbox" 
                               name="is_default" 
                               id="modal_is_default" 
                               value="1" 
                               <?= empty($addresses) ? 'checked' : '' ?> 
                               class="checkbox-custom-input" />
                        <span class="checkbox-custom-text">
                            Set as default shipping address for speedy checkout
                        </span>
                    </label>
                </div>
            </div>

            <!-- Modal Actions Footer -->
            <div class="address-modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeAddressModal()">
                    Cancel
                </button>
                <button type="submit" class="btn btn-primary" id="modal-submit-btn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                        <polyline points="17 21 17 13 7 13 7 21"/>
                        <polyline points="7 3 7 8 15 8"/>
                    </svg>
                    <span id="modal-submit-text">Save Address</span>
                </button>
            </div>
        </form>

    </div>
</div>

<style>
/* ==========================================================================
   SAVED ADDRESSES HEADER & EMPTY STATE ENHANCEMENTS
   ========================================================================== */
.required-mark {
    color: #EF4444;
    font-weight: 700;
    margin-left: 3px;
    font-size: 14px;
}
.address-description-note {
    margin-top: 8px;
    font-size: 12px;
    line-height: 1.4;
    color: #475569;
    background: #FFF7ED;
    padding: 7px 11px;
    border-radius: 8px;
    border: 1px solid #FED7AA;
    border-left: 3px solid #EA580C;
    display: flex;
    align-items: flex-start;
    gap: 7px;
    word-break: break-word;
}
.address-description-note svg {
    flex-shrink: 0;
    margin-top: 2px;
    color: #EA580C;
}
.btn-open-address-modal,
.empty-address-box .btn-primary,
.address-modal-footer .btn-primary {
    background: linear-gradient(135deg, #F97316 0%, #EA580C 100%) !important;
    border-color: #EA580C !important;
    color: #FFFFFF !important;
    box-shadow: 0 4px 14px rgba(249, 115, 22, 0.35) !important;
    font-weight: 600 !important;
}
.btn-open-address-modal:hover,
.empty-address-box .btn-primary:hover,
.address-modal-footer .btn-primary:hover {
    background: linear-gradient(135deg, #EA580C 0%, #C2410C 100%) !important;
    border-color: #C2410C !important;
    box-shadow: 0 6px 20px rgba(249, 115, 22, 0.45) !important;
    color: #FFFFFF !important;
    transform: translateY(-1px);
}
.address-card:hover {
    border-color: #FED7AA !important;
    box-shadow: 0 10px 24px -4px rgba(234, 88, 12, 0.12) !important;
    transform: translateY(-2px);
}
.address-modal-container input:focus,
.address-modal-container select:focus,
.address-modal-container textarea:focus {
    border-color: #F97316 !important;
    box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.15) !important;
    outline: none !important;
}
.title-with-badge {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}
.count-pill-modern {
    display: inline-flex;
    align-items: center;
    background: #FFF7ED;
    color: #EA580C;
    border: 1px solid #FED7AA;
    font-size: 12px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 9999px;
    letter-spacing: 0.02em;
}
.empty-address-box {
    background: #FFFFFF;
    border: 1.5px dashed #CBD5E1;
    border-radius: 20px;
    padding: 48px 24px;
    text-align: center;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.02);
}
.icon-pulse-subtle {
    width: 76px;
    height: 76px;
    margin: 0 auto 18px auto;
    background: #FFF7ED;
    color: #EA580C;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 0 0 8px rgba(234, 88, 12, 0.08);
}

/* ==========================================================================
   MODAL BACKDROP & DIALOG STYLES
   ========================================================================== */
.address-modal-backdrop {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(15, 23, 42, 0.65);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    z-index: 99999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.24s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.24s cubic-bezier(0.16, 1, 0.3, 1);
}
.address-modal-backdrop.modal-open {
    opacity: 1;
    visibility: visible;
}
.address-modal-container {
    background: #FFFFFF;
    border-radius: 20px;
    width: 100%;
    max-width: 660px;
    max-height: 90vh;
    display: flex;
    flex-direction: column;
    box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25), 0 0 0 1px rgba(15, 23, 42, 0.06);
    transform: scale(0.94) translateY(12px);
    transition: transform 0.26s cubic-bezier(0.16, 1, 0.3, 1);
    overflow: hidden;
}
.address-modal-backdrop.modal-open .address-modal-container {
    transform: scale(1) translateY(0);
}
.address-modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 22px 26px;
    border-bottom: 1px solid #E2E8F0;
    background: #FFFFFF;
}
.modal-header-icon-title {
    display: flex;
    align-items: center;
    gap: 14px;
}
.modal-icon-badge {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: #FFF7ED;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border: 1px solid #FFEDD5;
}
.modal-title-text {
    font-size: 18px;
    font-weight: 700;
    color: #0F172A;
    margin: 0;
    line-height: 1.25;
}
.modal-subtitle-text {
    font-size: 13px;
    color: #64748B;
    margin: 3px 0 0 0;
}
.modal-close-btn {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    border: 1px solid #E2E8F0;
    background: #F8FAFC;
    color: #64748B;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.18s ease;
}
.modal-close-btn:hover {
    background: #F1F5F9;
    color: #0F172A;
    border-color: #CBD5E1;
    transform: rotate(90deg);
}
.modal-body-scrollable {
    padding: 24px 26px;
    overflow-y: auto;
    max-height: calc(90vh - 150px);
}
.address-modal-footer {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 12px;
    padding: 16px 26px;
    background: #F8FAFC;
    border-top: 1px solid #E2E8F0;
}
.address-type-radios-modal {
    display: flex;
    gap: 12px;
}
.type-pill-item {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 10px 14px;
    border-radius: 10px;
    border: 1.5px solid #E2E8F0;
    background: #FFFFFF;
    color: #475569;
    font-size: 13.5px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.18s ease;
}
.type-pill-item:hover {
    border-color: #CBD5E1;
    background: #F8FAFC;
    color: #0F172A;
}
.type-pill-item.selected {
    border-color: #EA580C;
    background: #FFF7ED;
    color: #EA580C;
    box-shadow: 0 0 0 2px rgba(234, 88, 12, 0.12);
}

@media (max-width: 640px) {
    .address-modal-container {
        max-width: 100%;
        max-height: 96vh;
        border-radius: 16px;
    }
    .modal-body-scrollable {
        padding: 18px;
    }
    .address-modal-header,
    .address-modal-footer {
        padding: 16px 18px;
    }
    .form-row-grid,
    .form-row-grid-3 {
        grid-template-columns: 1fr;
        gap: 12px;
    }
}
</style>

<script>
/**
 * Address Management Modal Controller
 * Supports dynamic addition, editing, type toggle, and responsive interaction.
 */
var defaultUserName = <?= json_encode($userName) ?>;
var defaultUserPhone = <?= json_encode($userPhone) ?>;
var baseAddressAction = <?= json_encode(url('/account/addresses')) ?>;

function openAddressModal() {
    var backdrop = document.getElementById('address-modal-backdrop');
    var form = document.getElementById('address-modal-form');
    
    // Set Add Mode
    document.getElementById('modal-title').textContent = 'Add New Delivery Address';
    document.getElementById('modal-subtitle').textContent = 'Enter accurate details to ensure timely parcel dispatch across Bangladesh.';
    document.getElementById('modal-submit-text').textContent = 'Save Address';
    document.getElementById('modal_address_id').value = '';
    form.action = baseAddressAction;

    // Pre-fill Defaults
    document.getElementById('modal_address_name').value = defaultUserName || '';
    document.getElementById('modal_address_phone').value = defaultUserPhone || '';
    document.getElementById('modal_address_details').value = '';
    document.getElementById('modal_address_description').value = '';
    document.getElementById('modal_address_district').value = 'Dhaka';
    document.getElementById('modal_address_area').value = '';
    document.getElementById('modal_address_division').value = 'Dhaka';

    selectAddressType('home');

    // Show modal with animation
    backdrop.style.display = 'flex';
    setTimeout(function() {
        backdrop.classList.add('modal-open');
        document.body.style.overflow = 'hidden';
        document.getElementById('modal_address_name').focus();
    }, 10);
}

function openEditAddressModal(btn) {
    var raw = btn.getAttribute('data-address');
    if (!raw) return;

    try {
        var addr = JSON.parse(raw);
        var backdrop = document.getElementById('address-modal-backdrop');
        var form = document.getElementById('address-modal-form');

        // Set Edit Mode
        document.getElementById('modal-title').textContent = 'Edit Delivery Address';
        document.getElementById('modal-subtitle').textContent = 'Modify address details and save your updates.';
        document.getElementById('modal-submit-text').textContent = 'Update Address';
        document.getElementById('modal_address_id').value = addr.id;
        form.action = baseAddressAction + '/' + addr.id;

        // Fill Data
        document.getElementById('modal_address_name').value = addr.name || '';
        document.getElementById('modal_address_phone').value = addr.phone || '';
        document.getElementById('modal_address_details').value = addr.address || '';
        document.getElementById('modal_address_description').value = addr.description || '';
        document.getElementById('modal_address_district').value = addr.district || 'Dhaka';
        document.getElementById('modal_address_area').value = addr.area || '';
        document.getElementById('modal_address_division').value = addr.division || '';

        // Address Type
        selectAddressType(addr.type || 'home');

        // Default checkbox
        var defCheck = document.getElementById('modal_is_default');
        if (defCheck) {
            defCheck.checked = (parseInt(addr.is_default) === 1);
        }

        // Show modal with animation
        backdrop.style.display = 'flex';
        setTimeout(function() {
            backdrop.classList.add('modal-open');
            document.body.style.overflow = 'hidden';
            document.getElementById('modal_address_name').focus();
        }, 10);
    } catch (e) {
        console.error('Failed to parse address data', e);
    }
}

function closeAddressModal() {
    var backdrop = document.getElementById('address-modal-backdrop');
    backdrop.classList.remove('modal-open');
    document.body.style.overflow = '';
    setTimeout(function() {
        backdrop.style.display = 'none';
    }, 250);
}

function selectAddressType(type) {
    ['home', 'office', 'other'].forEach(function(t) {
        var pill = document.getElementById('type-pill-' + t);
        var radio = document.getElementById('type_radio_' + t);
        if (pill && radio) {
            if (t === type) {
                pill.classList.add('selected');
                radio.checked = true;
            } else {
                pill.classList.remove('selected');
                radio.checked = false;
            }
        }
    });
}

// Close on backdrop click
document.addEventListener('click', function(e) {
    var backdrop = document.getElementById('address-modal-backdrop');
    if (e.target === backdrop) {
        closeAddressModal();
    }
});

// Close on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' || e.keyCode === 27) {
        var backdrop = document.getElementById('address-modal-backdrop');
        if (backdrop && backdrop.classList.contains('modal-open')) {
            closeAddressModal();
        }
    }
});

<?php if (!empty($editingAddress)): ?>
// Auto-open modal if editing query parameter was passed
document.addEventListener('DOMContentLoaded', function() {
    var editData = <?= json_encode($editingAddress, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    var dummyBtn = document.createElement('button');
    dummyBtn.setAttribute('data-address', JSON.stringify(editData));
    openEditAddressModal(dummyBtn);
});
<?php endif; ?>
</script>

