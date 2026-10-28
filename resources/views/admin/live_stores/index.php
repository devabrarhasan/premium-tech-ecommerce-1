<?php
/**
 * Admin Live Store Management Listing View
 *
 * @var array $stores
 * @var array $filters
 * @var string $pageTitle
 */
use App\Core\View;
use App\Core\Session;
use App\Core\Security\Csrf;

$totalStores = count($stores);
$activeStores = count(array_filter($stores, fn($s) => ($s['status'] ?? 'active') === 'active'));
$inactiveStores = $totalStores - $activeStores;
?>

<style>
/* Base input focus styles */
.live-stores-page input:focus,
.live-stores-page textarea:focus,
.live-stores-page select:focus,
#store-modal-box input:focus,
#store-modal-box textarea:focus,
#store-modal-box select:focus {
    border-color: #EA580C !important;
    box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.15) !important;
    outline: none !important;
}

/* Ensure action button text & svg icons stay white */
#btn-add-more-addresses,
#btn-add-more-addresses *,
#btn-center-add-store,
#btn-center-add-store *,
#modal-submit-btn,
#modal-submit-btn *,
.btn-orange-primary,
.btn-orange-primary * {
    color: #FFFFFF !important;
    stroke: #FFFFFF !important;
}

/* Ensure empty state store icon is vibrant orange and not turned white */
.store-empty-icon,
.store-empty-icon *,
.store-empty-icon svg,
.store-empty-icon svg * {
    color: #EA580C !important;
    stroke: #EA580C !important;
}

/* Store Cards Grid Layout */
.stores-cards-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
    gap: 22px;
}

/* Store Card Actions Layout */
.store-card-actions {
    padding-top: 14px;
    border-top: 1px solid #F1F5F9;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}
.store-card-actions .store-btn-edit {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #FFF7ED;
    border: 1px solid #FFEDD5;
    border-radius: 8px;
    padding: 7px 14px;
    font-size: 13px;
    font-weight: 600;
    color: #EA580C;
    cursor: pointer;
    transition: all 0.2s ease;
}
.store-card-actions .store-btn-edit:hover {
    background: #EA580C;
    border-color: #EA580C;
    color: #FFFFFF;
}
.store-card-actions .store-delete-form {
    display: inline;
    margin: 0;
}
.store-card-actions .store-btn-delete {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #FEF2F2;
    border: 1px solid #FECACA;
    border-radius: 8px;
    padding: 7px 14px;
    font-size: 13px;
    font-weight: 600;
    color: #DC2626;
    cursor: pointer;
    transition: all 0.15s ease;
}
.store-card-actions .store-btn-delete:hover {
    background: #FEE2E2;
    border-color: #FCA5A5;
}

/* Modal Responsive Container */
#store-modal-box {
    background: #FFFFFF;
    border-radius: 16px;
    width: 100%;
    max-width: 540px;
    box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25);
    overflow: hidden;
    transform: scale(0.95);
    opacity: 0;
    transition: transform 0.2s ease, opacity 0.2s ease;
    display: flex;
    flex-direction: column;
    max-height: 92vh;
}
.store-modal-body-form {
    padding: 24px;
    margin: 0;
    overflow-y: auto;
    -webkit-overflow-scrolling: touch;
}
.store-modal-actions {
    margin-top: 24px;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 12px;
}

/* =========================================================================
   RESPONSIVE BREAKPOINTS (1200px, 991px, 768px, 480px, 340px)
   ========================================================================= */

@media (max-width: 1200px) {
    .stores-cards-grid {
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 18px;
    }
}

@media (max-width: 991px) {
    .stores-cards-grid {
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 16px;
    }
}

@media (max-width: 768px) {
    .live-stores-page {
        padding-bottom: 30px !important;
    }

    /* Stack page header vertically */
    .stores-header-wrap {
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 14px !important;
        margin-bottom: 20px !important;
    }
    .stores-header-title h1 {
        font-size: 21px !important;
    }
    #btn-add-more-addresses {
        width: 100% !important;
        min-height: 42px !important;
        justify-content: center !important;
    }

    /* Single-column grid for mobile */
    .stores-cards-grid {
        grid-template-columns: 1fr !important;
        gap: 14px !important;
    }

    .store-card {
        padding: 18px !important;
        border-radius: 12px !important;
    }

    /* Empty state responsive padding */
    .stores-empty-state {
        min-height: 340px !important;
        padding: 36px 18px !important;
    }

    /* Prevent iOS auto-zoom inside modal */
    #store-modal-box input,
    #store-modal-box textarea,
    #store-modal-box select {
        font-size: 16px !important;
    }

    /* Modal adjustments for mobile */
    #store-modal-overlay {
        padding: 12px !important;
    }
    #store-modal-box {
        max-width: 100% !important;
        border-radius: 14px !important;
        max-height: 94vh !important;
    }
    .store-modal-header {
        padding: 16px 18px !important;
    }
    .store-modal-body-form {
        padding: 18px 16px !important;
    }
}

@media (max-width: 480px) {
    .stores-header-title h1 {
        font-size: 19px !important;
    }
    .stores-header-title p {
        font-size: 12.5px !important;
    }

    .stores-empty-state {
        min-height: 300px !important;
        padding: 28px 14px !important;
    }
    .stores-empty-state .store-empty-icon {
        width: 60px !important;
        height: 60px !important;
        margin-bottom: 16px !important;
    }
    .stores-empty-state .store-empty-icon svg {
        width: 28px !important;
        height: 28px !important;
    }
    .stores-empty-state h2 {
        font-size: 18px !important;
    }
    .stores-empty-state p {
        font-size: 13px !important;
        margin-bottom: 20px !important;
    }
    #btn-center-add-store {
        width: 100% !important;
        min-height: 44px !important;
        justify-content: center !important;
        font-size: 14px !important;
        padding: 12px 18px !important;
    }

    /* Store card actions: full width split buttons on small mobile */
    .store-card {
        padding: 16px !important;
    }
    .store-card-actions {
        gap: 8px !important;
    }
    .store-card-actions .store-btn-edit {
        flex: 1 1 50% !important;
        justify-content: center !important;
        min-height: 38px !important;
        font-size: 13px !important;
        padding: 8px 12px !important;
    }
    .store-card-actions .store-delete-form {
        flex: 1 1 50% !important;
        display: flex !important;
    }
    .store-card-actions .store-btn-delete {
        width: 100% !important;
        justify-content: center !important;
        min-height: 38px !important;
        font-size: 13px !important;
        padding: 8px 12px !important;
    }

    /* Modal action buttons: stacked full-width */
    .store-modal-actions {
        flex-direction: column-reverse !important;
        gap: 10px !important;
        width: 100% !important;
    }
    .store-modal-actions button,
    .store-modal-actions #modal-submit-btn {
        width: 100% !important;
        min-height: 42px !important;
        justify-content: center !important;
        text-align: center !important;
    }
}

@media (max-width: 340px) {
    .stores-header-title h1 {
        font-size: 17px !important;
    }
    .store-card h3 {
        font-size: 15px !important;
    }
    #store-modal-overlay {
        padding: 8px !important;
    }
}
</style>

<div class="live-stores-page" style="max-width: 1280px; margin: 0 auto; padding-bottom: 40px;">

    <!-- Top Header -->
    <div class="stores-header-wrap" style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <div class="stores-header-title">
            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <h1 style="font-size: 24px; font-weight: 800; color: #0F172A; margin: 0; letter-spacing: -0.02em;">Live Store Locations</h1>
                <?php if ($totalStores > 0): ?>
                    <span id="stores-count-badge" style="font-size: 12px; font-weight: 700; background: #FFF7ED; color: #EA580C; border: 1px solid #FFEDD5; padding: 3px 10px; border-radius: 999px;">
                        <?= $totalStores ?> <?= $totalStores === 1 ? 'Store' : 'Stores' ?>
                    </span>
                <?php endif; ?>
            </div>
            <p style="font-size: 13.5px; color: #64748B; margin: 4px 0 0 0;">
                Manage offline retail outlets, showrooms, and service centers displayed to customers on the Support Center.
            </p>
        </div>

        <?php if ($totalStores > 0): ?>
            <!-- Add More Addresses Button (Top Right when stores exist) -->
            <button
                type="button"
                id="btn-add-more-addresses"
                onclick="openStoreModal('create')"
                class="btn-primary btn-orange-primary"
                style="display: inline-flex; align-items: center; gap: 8px; background: #EA580C; color: #FFFFFF !important; font-weight: 600; font-size: 13.5px; padding: 10px 20px; border-radius: 9px; border: none; cursor: pointer; box-shadow: 0 2px 8px rgba(234,88,12,0.28); transition: all 0.15s ease;"
                onmouseover="this.style.background='#C2410C'; this.style.boxShadow='0 4px 12px rgba(234,88,12,0.35)';"
                onmouseout="this.style.background='#EA580C'; this.style.boxShadow='0 2px 8px rgba(234,88,12,0.28)';"
            >
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: #FFFFFF !important; stroke: #FFFFFF !important;">
                    <line x1="12" y1="5" x2="12" y2="19"/>
                    <line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                <span style="color: #FFFFFF !important;">Add More Addresses</span>
            </button>
        <?php endif; ?>
    </div>

    <!-- Flash Alerts -->
    <?php if ($flashSuccess = Session::getFlash('success')): ?>
        <div style="background: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; padding: 12px 18px; border-radius: 10px; margin-bottom: 24px; display: flex; align-items: center; gap: 10px; font-size: 13.5px; font-weight: 500;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            <span><?= View::e($flashSuccess) ?></span>
        </div>
    <?php endif; ?>

    <?php if ($flashError = Session::getFlash('error')): ?>
        <div style="background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; padding: 12px 18px; border-radius: 10px; margin-bottom: 24px; display: flex; align-items: center; gap: 10px; font-size: 13.5px; font-weight: 500;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <span><?= View::e($flashError) ?></span>
        </div>
    <?php endif; ?>

    <?php if ($totalStores === 0): ?>
        <!-- Center Button & Empty State when NO stores exist -->
        <div class="stores-empty-state" style="min-height: 440px; display: flex; align-items: center; justify-content: center; background: #FFFFFF; border: 1px dashed #CBD5E1; border-radius: 16px; padding: 48px 24px; text-align: center; margin-top: 10px;">
            <div style="max-width: 480px; margin: 0 auto; display: flex; flex-direction: column; align-items: center;">
                <div class="store-empty-icon" style="width: 72px; height: 72px; border-radius: 20px; background: #FFF7ED; color: #EA580C !important; display: flex; align-items: center; justify-content: center; margin-bottom: 20px; box-shadow: 0 4px 14px rgba(234,88,12,0.15); border: 1px solid #FFEDD5;">
                    <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#EA580C" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" style="color: #EA580C !important; stroke: #EA580C !important;">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" style="stroke: #EA580C !important;"/>
                        <polyline points="9 22 9 12 15 12 15 22" style="stroke: #EA580C !important;"/>
                    </svg>
                </div>
                <h2 style="font-size: 20px; font-weight: 800; color: #0F172A; margin: 0 0 8px;">No Store Addresses Added Yet</h2>
                <p style="font-size: 14px; color: #64748B; margin: 0 0 24px; line-height: 1.6;">
                    Add physical offline store addresses for your showrooms, retail outlets, and customer support experience centers. Once added, they will appear below as cards and on the customer Support Center.
                </p>
                <!-- Centered Add Store Addresses Button -->
                <button
                    type="button"
                    id="btn-center-add-store"
                    onclick="openStoreModal('create')"
                    class="btn-orange-primary"
                    style="display: inline-flex; align-items: center; gap: 10px; background: #EA580C; color: #FFFFFF !important; font-weight: 700; font-size: 15px; padding: 13px 28px; border-radius: 10px; border: none; cursor: pointer; box-shadow: 0 4px 14px rgba(234,88,12,0.35); transition: transform 0.15s ease, background 0.15s ease, box-shadow 0.15s ease;"
                    onmouseover="this.style.background='#C2410C'; this.style.transform='translateY(-1px)'; this.style.boxShadow='0 6px 18px rgba(234,88,12,0.4)';"
                    onmouseout="this.style.background='#EA580C'; this.style.transform='none'; this.style.boxShadow='0 4px 14px rgba(234,88,12,0.35)';"
                >
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: #FFFFFF !important; stroke: #FFFFFF !important;">
                        <line x1="12" y1="5" x2="12" y2="19"/>
                        <line x1="5" y1="12" x2="19" y2="12"/>
                    </svg>
                    <span style="color: #FFFFFF !important;">Add Store Addresses</span>
                </button>
            </div>
        </div>

    <?php else: ?>

        <!-- Stores Card Grid -->
        <div class="stores-cards-grid">
            <?php foreach ($stores as $store): ?>
                <?php
                    $sId = (int)$store['id'];
                    $sName = $store['name'] ?? 'Store Outlet';
                    $sAddress = $store['address'] ?? '';
                    $sContact = $store['phone'] ?? ($store['contact'] ?? '');
                    $sHours = $store['operating_hours'] ?? ($store['hours'] ?? '');
                    $sStatus = ($store['status'] ?? 'active') === 'active' ? 'active' : 'inactive';
                    $isActive = $sStatus === 'active';
                ?>
                <div
                    class="store-card"
                    id="store-card-<?= $sId ?>"
                    data-id="<?= $sId ?>"
                    data-name="<?= View::e($sName) ?>"
                    data-address="<?= View::e($sAddress) ?>"
                    data-contact="<?= View::e($sContact) ?>"
                    data-hours="<?= View::e($sHours) ?>"
                    data-status="<?= $sStatus ?>"
                    style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 14px; padding: 22px; display: flex; flex-direction: column; justify-content: space-between; box-shadow: 0 1px 3px rgba(15,23,42,0.04); transition: transform 0.2s ease, box-shadow 0.2s ease;"
                    onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 20px rgba(15,23,42,0.08)';"
                    onmouseout="this.style.transform='none'; this.style.boxShadow='0 1px 3px rgba(15,23,42,0.04)';"
                >
                    <!-- Card Top Header: Store Name -->
                    <div>
                        <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; margin-bottom: 16px;">
                            <h3 style="font-size: 17px; font-weight: 700; color: #0F172A; margin: 0; line-height: 1.4; word-break: break-word;">
                                <?= View::e($sName) ?>
                            </h3>
                        </div>

                        <!-- Card Fields (Address, Contact, Hours) -->
                        <div style="display: flex; flex-direction: column; gap: 12px; margin-bottom: 20px;">
                            
                            <!-- Address -->
                            <div style="display: flex; align-items: flex-start; gap: 10px;">
                                <div style="width: 28px; height: 28px; border-radius: 6px; background: #FFF7ED; color: #EA580C; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 1px;">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                        <circle cx="12" cy="10" r="3"/>
                                    </svg>
                                </div>
                                <div style="font-size: 13.5px; color: #334155; line-height: 1.5; word-break: break-word;">
                                    <?= nl2br(View::e($sAddress)) ?>
                                </div>
                            </div>

                            <!-- Contact -->
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 28px; height: 28px; border-radius: 6px; background: #ECFDF5; color: #059669; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                                    </svg>
                                </div>
                                <div style="font-size: 13.5px; color: #334155; font-weight: 500; word-break: break-word;">
                                    <?php if (!empty($sContact)): ?>
                                        <a href="tel:<?= preg_replace('/[^0-9+]/', '', $sContact) ?>" style="color: #EA580C; text-decoration: none; font-weight: 600;">
                                             <?= View::e($sContact) ?>
                                        </a>
                                    <?php else: ?>
                                        <span style="color: #94A3B8; font-style: italic;">No contact phone provided</span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Hours -->
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 28px; height: 28px; border-radius: 6px; background: #FFFBEB; color: #D97706; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"/>
                                        <polyline points="12 6 12 12 16 14"/>
                                    </svg>
                                </div>
                                <div style="font-size: 13.5px; color: #334155; word-break: break-word;">
                                    <?php if (!empty($sHours)): ?>
                                        <span><?= View::e($sHours) ?></span>
                                    <?php else: ?>
                                        <span style="color: #94A3B8; font-style: italic;">Operating hours not set</span>
                                    <?php endif; ?>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Card Actions: Edit, Delete -->
                    <div class="store-card-actions">
                        <button
                            type="button"
                            class="store-btn-edit"
                            onclick="editStore(<?= $sId ?>)"
                        >
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                            <span>Edit</span>
                        </button>

                        <!-- Delete Form: Permanently deletes from DB -->
                        <form method="POST" action="<?= url('/admin/live-stores/' . $sId . '/delete') ?>" data-confirm="Are you sure you want to permanently delete this store address from the database? This action cannot be undone." data-confirm-title="Delete Store Location" class="store-delete-form">
                            <?= Csrf::field() ?>
                            <button
                                type="submit"
                                title="Delete store permanently"
                                class="store-btn-delete"
                            >
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                <span>Delete</span>
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    <?php endif; ?>

</div>

<!-- ========================================================================= -->
<!-- Store Address Modal (Used for both "Add Store Addresses" & "Add More Addresses" / Edit) -->
<!-- ========================================================================= -->
<div id="store-modal-overlay" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.65); backdrop-filter: blur(4px); z-index: 9999; align-items: center; justify-content: center; padding: 20px;">
    <div id="store-modal-box">
        <!-- Modal Header -->
        <div class="store-modal-header" style="padding: 20px 24px; border-bottom: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: space-between; background: #F8FAFC; flex-shrink: 0;">
            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <div>
                    <h3 id="store-modal-title" style="margin: 0; font-size: 18px; font-weight: 800; color: #0F172A; letter-spacing: -0.01em;">
                        Add Store Address
                    </h3>
                    <p id="store-modal-subtitle" style="margin: 3px 0 0 0; font-size: 12.5px; color: #64748B;">
                        Enter the offline physical store details to display on Support Center.
                    </p>
                </div>
                <span id="store-modal-dirty-badge" style="display: none; align-items: center; gap: 4px; padding: 2px 8px; background: #FFF7ED; border: 1px solid #FDBA74; border-radius: 9999px; font-size: 11px; font-weight: 700; color: #EA580C; letter-spacing: 0.02em;">
                    Unsaved
                </span>
            </div>
            <button
                type="button"
                onclick="requestCloseStoreModal()"
                style="background: transparent; border: none; font-size: 20px; line-height: 1; color: #94A3B8; cursor: pointer; padding: 6px; border-radius: 8px; display: flex; align-items: center; justify-content: center; transition: color 0.15s, background 0.15s;"
                onmouseover="this.style.color='#EA580C'; this.style.background='#FFF7ED';"
                onmouseout="this.style.color='#94A3B8'; this.style.background='transparent';"
            >
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <!-- Modal Form with the 4 fields -->
        <form id="store-modal-form" class="store-modal-body-form" method="POST" action="<?= url('/admin/live-stores') ?>">
            <?= Csrf::field() ?>
            <input type="hidden" name="store_id" id="modal-store-id" value="">

            <div style="display: flex; flex-direction: column; gap: 18px;">
                
                <!-- 1. Store Name -->
                <div>
                    <label for="modal-store-name" style="display: block; font-size: 13px; font-weight: 700; color: #0F172A; margin-bottom: 6px;">
                        Store Name <span style="color: #DC2626;">*</span>
                    </label>
                    <input
                        type="text"
                        name="name"
                        id="modal-store-name"
                        required
                        placeholder="e.g. Banani Experience Center"
                        style="width: 100%; box-sizing: border-box; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 14px; color: #0F172A; outline: none; transition: border-color 0.15s, box-shadow 0.15s;"
                        onfocus="this.style.borderColor='#EA580C'; this.style.boxShadow='0 0 0 3px rgba(234,88,12,0.15)';"
                        onblur="this.style.borderColor='#CBD5E1'; this.style.boxShadow='none';"
                    >
                </div>

                <!-- 2. Address -->
                <div>
                    <label for="modal-store-address" style="display: block; font-size: 13px; font-weight: 700; color: #0F172A; margin-bottom: 6px;">
                        Address <span style="color: #DC2626;">*</span>
                    </label>
                    <textarea
                        name="address"
                        id="modal-store-address"
                        required
                        rows="3"
                        placeholder="e.g. House 42, Road 11, Block D, Banani, Dhaka-1213"
                        style="width: 100%; box-sizing: border-box; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 14px; color: #0F172A; font-family: inherit; line-height: 1.5; outline: none; resize: vertical; transition: border-color 0.15s, box-shadow 0.15s;"
                        onfocus="this.style.borderColor='#EA580C'; this.style.boxShadow='0 0 0 3px rgba(234,88,12,0.15)';"
                        onblur="this.style.borderColor='#CBD5E1'; this.style.boxShadow='none';"
                    ></textarea>
                </div>

                <!-- 3. Contact -->
                <div>
                    <label for="modal-store-contact" style="display: block; font-size: 13px; font-weight: 700; color: #0F172A; margin-bottom: 6px;">
                        Contact <span style="color: #DC2626;">*</span>
                    </label>
                    <input
                        type="text"
                        name="contact"
                        id="modal-store-contact"
                        required
                        placeholder="e.g. +880 1711-223344"
                        style="width: 100%; box-sizing: border-box; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 14px; color: #0F172A; outline: none; transition: border-color 0.15s, box-shadow 0.15s;"
                        onfocus="this.style.borderColor='#EA580C'; this.style.boxShadow='0 0 0 3px rgba(234,88,12,0.15)';"
                        onblur="this.style.borderColor='#CBD5E1'; this.style.boxShadow='none';"
                    >
                </div>

                <!-- 4. Hours -->
                <div>
                    <label for="modal-store-hours" style="display: block; font-size: 13px; font-weight: 700; color: #0F172A; margin-bottom: 6px;">
                        Hours <span style="color: #DC2626;">*</span>
                    </label>
                    <input
                        type="text"
                        name="hours"
                        id="modal-store-hours"
                        required
                        placeholder="e.g. 10:00 AM – 8:30 PM (Open 7 Days)"
                        style="width: 100%; box-sizing: border-box; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 14px; color: #0F172A; outline: none; transition: border-color 0.15s, box-shadow 0.15s;"
                        onfocus="this.style.borderColor='#EA580C'; this.style.boxShadow='0 0 0 3px rgba(234,88,12,0.15)';"
                        onblur="this.style.borderColor='#CBD5E1'; this.style.boxShadow='none';"
                    >
                </div>

            </div>

            <!-- Modal Actions -->
            <div class="store-modal-actions">
                <button
                    type="button"
                    onclick="requestCloseStoreModal()"
                    style="padding: 10px 18px; border: 1px solid #CBD5E1; background: #FFFFFF; color: #475569; border-radius: 8px; font-size: 13.5px; font-weight: 600; cursor: pointer; transition: background 0.15s;"
                    onmouseover="this.style.background='#F8FAFC';"
                    onmouseout="this.style.background='#FFFFFF';"
                >
                    Cancel
                </button>
                <button
                    type="submit"
                    id="modal-submit-btn"
                    class="btn-orange-primary"
                    style="padding: 10px 22px; background: #EA580C; color: #FFFFFF !important; border: none; border-radius: 8px; font-size: 13.5px; font-weight: 700; cursor: pointer; box-shadow: 0 2px 8px rgba(234,88,12,0.28); transition: all 0.15s ease;"
                    onmouseover="this.style.background='#C2410C'; this.style.boxShadow='0 4px 12px rgba(234,88,12,0.35)';"
                    onmouseout="this.style.background='#EA580C'; this.style.boxShadow='0 2px 8px rgba(234,88,12,0.28)';"
                >
                    <span style="color: #FFFFFF !important;">Save Store Address</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
var initialStoreModalSnapshot = '';
var isStoreModalSubmitting = false;

function serializeStoreModalState() {
    var form = document.getElementById('store-modal-form');
    if (!form) return '';
    var elements = form.querySelectorAll('input:not([type="hidden"]), textarea, select');
    var state = [];
    elements.forEach(function(el) {
        if (!el.name) return;
        state.push(el.name + '=' + (el.value || ''));
    });
    return state.join('&');
}

function isStoreModalDirty() {
    if (isStoreModalSubmitting) return false;
    var overlay = document.getElementById('store-modal-overlay');
    if (!overlay || overlay.style.display === 'none' || overlay.style.display === '') return false;
    var current = serializeStoreModalState();
    return initialStoreModalSnapshot !== '' && current !== initialStoreModalSnapshot;
}

function updateStoreModalDirtyBadge() {
    var badge = document.getElementById('store-modal-dirty-badge');
    if (!badge) return;
    badge.style.display = isStoreModalDirty() ? 'inline-flex' : 'none';
}

function forceCloseStoreModal() {
    const overlay = document.getElementById('store-modal-overlay');
    const box = document.getElementById('store-modal-box');
    box.style.transform = 'scale(0.95)';
    box.style.opacity = '0';
    setTimeout(() => {
        overlay.style.display = 'none';
        initialStoreModalSnapshot = '';
        updateStoreModalDirtyBadge();
    }, 150);
}

function requestCloseStoreModal() {
    if (!isStoreModalDirty()) {
        forceCloseStoreModal();
        return;
    }

    var title = 'Discard Changes?';
    var message = 'You have unsaved changes in this store location. If you close now, your edits will be discarded. Do you want to discard changes?';

    if (window.AdminConfirm) {
        window.AdminConfirm({
            title: title,
            message: message,
            confirmText: 'Discard Changes',
            cancelText: 'Keep Editing',
            type: 'warning'
        }).then(function(confirmed) {
            if (confirmed) {
                forceCloseStoreModal();
            }
        });
    } else {
        if (confirm(message)) {
            forceCloseStoreModal();
        }
    }
}

function closeStoreModal() {
    requestCloseStoreModal();
}

function openStoreModal(mode, data = {}) {
    const overlay = document.getElementById('store-modal-overlay');
    const box = document.getElementById('store-modal-box');
    const form = document.getElementById('store-modal-form');
    const title = document.getElementById('store-modal-title');
    const subtitle = document.getElementById('store-modal-subtitle');
    const submitBtn = document.getElementById('modal-submit-btn');

    const idInput = document.getElementById('modal-store-id');
    const nameInput = document.getElementById('modal-store-name');
    const addressInput = document.getElementById('modal-store-address');
    const contactInput = document.getElementById('modal-store-contact');
    const hoursInput = document.getElementById('modal-store-hours');

    isStoreModalSubmitting = false;

    if (mode === 'edit' && data.id) {
        title.textContent = 'Edit Store Address';
        subtitle.textContent = 'Update information for this offline store.';
        submitBtn.innerHTML = '<span style="color: #FFFFFF !important;">Update Store Address</span>';
        form.action = '<?= url('/admin/live-stores/') ?>/' + data.id;

        idInput.value = data.id;
        nameInput.value = data.name || '';
        addressInput.value = data.address || '';
        contactInput.value = data.contact || '';
        hoursInput.value = data.hours || '';
    } else {
        title.textContent = 'Add Store Address';
        subtitle.textContent = 'Enter the offline physical store details to display on Support Center.';
        submitBtn.innerHTML = '<span style="color: #FFFFFF !important;">Save Store Address</span>';
        form.action = '<?= url('/admin/live-stores') ?>';

        idInput.value = '';
        nameInput.value = '';
        addressInput.value = '';
        contactInput.value = '';
        hoursInput.value = '';
    }

    overlay.style.display = 'flex';
    requestAnimationFrame(() => {
        box.style.transform = 'scale(1)';
        box.style.opacity = '1';
        nameInput.focus();
        setTimeout(function() {
            initialStoreModalSnapshot = serializeStoreModalState();
            updateStoreModalDirtyBadge();
        }, 50);
    });
}

function editStore(id) {
    const card = document.getElementById('store-card-' + id);
    if (!card) return;
    const data = {
        id: id,
        name: card.dataset.name || '',
        address: card.dataset.address || '',
        contact: card.dataset.contact || '',
        hours: card.dataset.hours || ''
    };
    openStoreModal('edit', data);
}

// Close modal on Escape or click outside
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const overlay = document.getElementById('store-modal-overlay');
        if (overlay && overlay.style.display === 'flex') {
            requestCloseStoreModal();
        }
    }
});

document.getElementById('store-modal-overlay')?.addEventListener('click', function(e) {
    if (e.target === this) {
        requestCloseStoreModal();
    }
});

document.addEventListener('DOMContentLoaded', function() {
    document.addEventListener('input', function(e) {
        if (e.target && e.target.closest('#store-modal-form')) {
            updateStoreModalDirtyBadge();
        }
    });
    document.addEventListener('change', function(e) {
        if (e.target && e.target.closest('#store-modal-form')) {
            updateStoreModalDirtyBadge();
        }
    });

    const mForm = document.getElementById('store-modal-form');
    if (mForm) {
        mForm.addEventListener('submit', function() {
            isStoreModalSubmitting = true;
        });
    }
});
</script>
