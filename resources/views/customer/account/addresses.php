<?php
    /**
     * Customer Saved Addresses View (PRD Section 71 & Worklog Step 30)
     * Actions: Add, Edit, Delete, Set Default
     * Fields: Name, Phone, Division, District, Area, Address, Type (home/office/other), is_default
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

    $isEditing = !empty($editingAddress);
    $formAction = $isEditing 
        ? url('/account/addresses/' . (int) $editingAddress['id']) 
        : url('/account/addresses');
    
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
                        <h1 class="page-main-heading">Saved Addresses</h1>
                        <p class="section-subtitle">Manage your delivery destinations for fast, one-click checkout across Bangladesh.</p>
                    </div>
                    <div class="header-extra-action">
                        <a href="#address-form" class="btn btn-primary btn-sm" onclick="document.getElementById('address_name').focus();">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="12" y1="5" x2="12" y2="19"/>
                                <line x1="5" y1="12" x2="19" y2="12"/>
                            </svg>
                            <span>Add New Address</span>
                        </a>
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
                    <div class="account-empty-state">
                        <div class="empty-icon-wrap">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                        </div>
                        <h3>No Saved Addresses Yet</h3>
                        <p>Add your home or office address below to enjoy swift checkout when placing orders.</p>
                    </div>
                <?php else: ?>
                    <div class="address-cards-grid">
                        <?php foreach ($addresses as $addr): ?>
                            <?php 
                                $isDef = !empty($addr['is_default']);
                                $addrType = strtolower($addr['type'] ?? 'home');
                                $typeLabel = $addrType === 'office' ? 'Office' : ($addrType === 'other' ? 'Other' : 'Home');
                            ?>
                            <div class="address-card <?= $isDef ? 'address-card-default' : '' ?>" id="address-card-<?= (int) $addr['id'] ?>">
                                
                                <div class="address-card-header">
                                    <div class="address-type-tag type-<?= View::e($addrType) ?>">
                                        <?php if ($addrType === 'office'): ?>
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                                        <?php else: ?>
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                                        <?php endif; ?>
                                        <span><?= View::e($typeLabel) ?></span>
                                    </div>

                                    <?php if ($isDef): ?>
                                        <span class="badge-default-address" title="Primary address used for automatic checkout">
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
                                        <?= View::e($addr['phone']) ?>
                                    </p>
                                    <div class="address-text-details">
                                        <p class="address-line"><?= View::e($addr['address']) ?></p>
                                        <p class="address-location">
                                            <?= !empty($addr['area']) ? View::e($addr['area']) . ', ' : '' ?>
                                            <?= View::e($addr['district'] ?? 'Dhaka') ?>
                                            <?= !empty($addr['division']) ? ', ' . View::e($addr['division']) : '' ?>
                                        </p>
                                    </div>
                                </div>

                                 <div class="address-card-actions">
                                     <?php if (!$isDef): ?>
                                         <form action="<?= url('/account/addresses/' . (int) $addr['id'] . '/set-default') ?>" method="POST" class="inline-action-form">
                                             <?= csrf_field() ?>
                                             <button type="submit" class="btn-card-action btn-set-default" title="Set as default shipping address">
                                                 Set Default
                                             </button>
                                         </form>
                                     <?php endif; ?>

                                     <a href="<?= url('/account/addresses?edit=' . (int) $addr['id']) ?>#address-form" class="btn-card-action btn-edit-address">
                                         <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                             <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                             <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                         </svg>
                                         Edit
                                     </a>

                                     <form action="<?= url('/account/addresses/' . (int) $addr['id'] . '/delete') ?>" method="POST" class="inline-action-form" onsubmit="return confirm('Are you sure you want to delete this address?');">
                                         <?= csrf_field() ?>
                                         <button type="submit" class="btn-card-action btn-delete-address" title="Delete address">
                                             <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                 <polyline points="3 6 5 6 21 6"/>
                                                 <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                             </svg>
                                             Delete
                                         </button>
                                     </form>
                                 </div>

                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <!-- Add / Edit Address Form (PRD Section 71) -->
                <div class="account-card address-form-container" id="address-form" style="margin-top: 36px;">
                    <div class="card-header-clean">
                        <div class="card-title-wrap">
                            <h2 class="card-title-clean">
                                <?= $isEditing ? 'Edit Delivery Address' : 'Add New Delivery Address' ?>
                            </h2>
                            <span class="card-desc-clean">
                                <?= $isEditing ? 'Modify address information below and save your changes.' : 'Enter accurate details to ensure timely parcel dispatch.' ?>
                            </span>
                        </div>
                        <?php if ($isEditing): ?>
                            <a href="<?= url('/account/addresses') ?>" class="btn btn-secondary btn-sm">
                                Cancel Editing
                            </a>
                        <?php endif; ?>
                    </div>

                    <form action="<?= View::e($formAction) ?>" method="POST" class="account-form">
                        <?= csrf_field() ?>
                        <?php if ($isEditing): ?>
                            <input type="hidden" name="address_id" value="<?= (int) $editingAddress['id'] ?>" />
                        <?php endif; ?>

                        <div class="form-row-grid">
                            <!-- Recipient Full Name -->
                            <div class="form-group-custom">
                                <label for="address_name" class="form-label-custom">
                                    Recipient Full Name <span class="required-mark">*</span>
                                </label>
                                <input type="text" 
                                       id="address_name" 
                                       name="name" 
                                       value="<?= View::e($editingAddress['name'] ?? (is_array($user) ? ($user['name'] ?? '') : ($user->name ?? ''))) ?>" 
                                       class="input-custom" 
                                       required 
                                       placeholder="Person receiving parcel" />
                            </div>

                            <!-- Contact Phone -->
                            <div class="form-group-custom">
                                <label for="address_phone" class="form-label-custom">
                                    Contact Phone Number <span class="required-mark">*</span>
                                </label>
                                <input type="tel" 
                                       id="address_phone" 
                                       name="phone" 
                                       value="<?= View::e($editingAddress['phone'] ?? (is_array($user) ? ($user['phone'] ?? '') : ($user->phone ?? ''))) ?>" 
                                       class="input-custom" 
                                       required 
                                       placeholder="e.g. 01712345678" />
                            </div>
                        </div>

                        <!-- Street Address Details -->
                        <div class="form-group-custom">
                            <label for="address_details" class="form-label-custom">
                                Detailed Street Address <span class="required-mark">*</span>
                            </label>
                            <textarea id="address_details" 
                                      name="address" 
                                      rows="3" 
                                      class="input-custom textarea-custom" 
                                      required 
                                      placeholder="House/Apartment #, Flat, Road #, Sector/Block"><?= View::e($editingAddress['address'] ?? '') ?></textarea>
                        </div>

                        <div class="form-row-grid-3">
                            <!-- District (City) -->
                            <div class="form-group-custom">
                                <label for="address_district" class="form-label-custom">
                                    District / City <span class="required-mark">*</span>
                                </label>
                                <input type="text" 
                                       id="address_district" 
                                       name="district" 
                                       value="<?= View::e($editingAddress['district'] ?? 'Dhaka') ?>" 
                                       class="input-custom" 
                                       required 
                                       placeholder="e.g. Dhaka, Chittagong, Sylhet" />
                            </div>

                            <!-- Area / Thana -->
                            <div class="form-group-custom">
                                <label for="address_area" class="form-label-custom">
                                    Area / Thana
                                </label>
                                <input type="text" 
                                       id="address_area" 
                                       name="area" 
                                       value="<?= View::e($editingAddress['area'] ?? '') ?>" 
                                       class="input-custom" 
                                       placeholder="e.g. Banani, Dhanmondi, Agrabad" />
                            </div>

                            <!-- Division -->
                            <div class="form-group-custom">
                                <label for="address_division" class="form-label-custom">
                                    Division
                                </label>
                                <select id="address_division" name="division" class="input-custom select-custom">
                                    <option value="">Select Division</option>
                                    <?php 
                                        $currentDiv = $editingAddress['division'] ?? 'Dhaka';
                                        foreach ($divisions as $div): 
                                    ?>
                                        <option value="<?= View::e($div) ?>" <?= $currentDiv === $div ? 'selected' : '' ?>>
                                            <?= View::e($div) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <!-- Address Type Selection (home/office/other) -->
                        <div class="form-group-custom">
                            <label class="form-label-custom">Address Type</label>
                            <?php $currType = $editingAddress['type'] ?? 'home'; ?>
                            <div class="address-type-radios">
                                <label class="type-radio-item <?= $currType === 'home' ? 'selected' : '' ?>">
                                    <input type="radio" name="type" value="home" <?= $currType === 'home' ? 'checked' : '' ?> />
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                                    <span>Home</span>
                                </label>
                                <label class="type-radio-item <?= $currType === 'office' ? 'selected' : '' ?>">
                                    <input type="radio" name="type" value="office" <?= $currType === 'office' ? 'checked' : '' ?> />
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                                    <span>Office</span>
                                </label>
                                <label class="type-radio-item <?= $currType === 'other' ? 'selected' : '' ?>">
                                    <input type="radio" name="type" value="other" <?= $currType === 'other' ? 'checked' : '' ?> />
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
                                    <span>Other</span>
                                </label>
                            </div>
                        </div>

                        <!-- Set as Default Checkbox -->
                        <div class="form-group-custom" style="margin-top: 16px;">
                            <label class="checkbox-custom-label">
                                <input type="checkbox" 
                                       name="is_default" 
                                       value="1" 
                                       <?= !empty($editingAddress['is_default']) || empty($addresses) ? 'checked' : '' ?> 
                                       class="checkbox-custom-input" />
                                <span class="checkbox-custom-text">
                                    Set as default shipping address for speedy checkout
                                </span>
                            </label>
                        </div>

                        <div class="form-actions-bar">
                            <button type="submit" class="btn btn-primary">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                                    <polyline points="17 21 17 13 7 13 7 21"/>
                                    <polyline points="7 3 7 8 15 8"/>
                                </svg>
                                <span><?= $isEditing ? 'Update Address' : 'Save Address' ?></span>
                            </button>
                            <?php if ($isEditing): ?>
                                <a href="/account/addresses" class="btn btn-secondary">
                                    Cancel
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

            </main>

        </div>

    </div>
</div>
