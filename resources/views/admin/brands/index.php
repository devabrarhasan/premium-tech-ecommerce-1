<?php
/**
 * Admin Brand Management View
 * Manage storefront official brands showcase with logo uploading, status toggles, and live marquee status.
 * 
 * @var array $brands
 * @var array $filters
 * @var int $totalActive
 * @var string $pageTitle
 */
use App\Core\View;
use App\Core\Session;

$csrfToken = csrf_token();
?>

<div class="brands-mgmt-container">

    <!-- 1. Page Header -->
    <div class="brands-page-header">
        <div class="header-left">
            <div class="breadcrumbs">
                <a href="<?= url('/admin') ?>">Dashboard</a>
                <span class="sep">/</span>
                <span>Catalog</span>
                <span class="sep">/</span>
                <span class="current">Brands</span>
            </div>
            <div class="header-title-row">
                <h1 class="page-title">Brand Management</h1>
                <span class="badge-total-count"><?= count($brands) ?> Total Brands</span>
                <span class="badge-status-live" id="activeBrandsBadge">
                    <span class="live-dot"></span>
                    <span id="activeCountText"><?= (int) $totalActive ?> Active</span>
                </span>
                <?php if ($totalActive > 8): ?>
                    <span class="badge-marquee-mode active">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="5 4 15 12 5 20 5 4"></polygon><line x1="19" y1="5" x2="19" y2="19"></line></svg>
                        Marquee Scrolling Active on Homepage (>8 brands)
                    </span>
                <?php else: ?>
                    <span class="badge-marquee-mode static">
                        Static Grid Mode (<?= 8 - $totalActive ?> more brand<?= (8 - $totalActive) === 1 ? '' : 's' ?> to enable auto-moving marquee)
                    </span>
                <?php endif; ?>
            </div>
            <p class="header-subtitle">
                Manage hardware brand logos and manufacturers displayed in the &ldquo;Shop Top Brands&rdquo; showcase on your storefront homepage. When you have more than 8 active brands, the homepage automatically begins smoothly auto-scrolling in an infinite marquee!
            </p>
        </div>

        <div class="header-actions">
            <a href="<?= url('/#top-brands') ?>" target="_blank" class="btn-preview-storefront">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                <span>View on Homepage</span>
            </a>
        </div>
    </div>

    <!-- Flash Messages -->
    <?php if ($flashSuccess = Session::getFlash('success')): ?>
        <div class="flash-alert flash-success">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            <div><?= View::e($flashSuccess) ?></div>
        </div>
    <?php endif; ?>

    <?php if ($flashError = Session::getFlash('error')): ?>
        <div class="flash-alert flash-error">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <div><?= View::e($flashError) ?></div>
        </div>
    <?php endif; ?>

    <!-- 2. Main Workspace (Split Grid: Add Form on Left, List on Right) -->
    <div class="brands-workspace-grid">

        <!-- Left Column: Add New Brand Card -->
        <div class="add-brand-card">
            <div class="card-head">
                <div class="card-icon-wrap">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#FF6B00" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line></svg>
                </div>
                <div>
                    <h3 class="card-title">Add New Brand</h3>
                    <p class="card-subtitle">Quickly register a brand and upload its logo.</p>
                </div>
            </div>

            <form action="<?= url('/admin/brands') ?>" method="POST" enctype="multipart/form-data" class="brand-form" id="createBrandForm">
                <?= csrf_field() ?>

                <!-- Field 1: Brand Name -->
                <div class="form-group-custom">
                    <label class="form-label-custom">
                        Brand Name <span class="req">*</span>
                    </label>
                    <input type="text" name="name" class="form-input-custom" placeholder="e.g. Apple, Samsung, ASUS, Dell" required id="newBrandName" autocomplete="off">
                </div>

                <!-- Field 2: Logo / Icon Upload or Link -->
                <div class="form-group-custom">
                    <label class="form-label-custom">
                        Brand Logo or Icon
                        <span class="label-hint">Upload file or paste link</span>
                    </label>

                    <!-- Option A: File Upload Dropzone -->
                    <div class="logo-upload-dropzone" onclick="document.getElementById('newBrandLogoInput').click()">
                        <div class="logo-preview-box" id="newLogoPreviewBox">
                            <svg class="placeholder-icon" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
                            <img src="" id="newLogoPreviewImg" alt="Preview" style="display: none;">
                        </div>
                        <div class="dropzone-text">
                            <span class="dropzone-prompt">Click to select image file</span>
                            <span class="dropzone-sub" id="newLogoFileName">PNG, SVG, WebP, or JPG</span>
                        </div>
                    </div>
                    <input type="file" name="logo" id="newBrandLogoInput" accept="image/png,image/svg+xml,image/webp,image/jpeg,image/gif" style="display: none;" onchange="previewSelectedLogo(this, 'newLogoPreviewImg', 'newLogoPreviewBox', 'newLogoFileName', 'newBrandLogoUrl')">

                    <!-- Divider: OR -->
                    <div style="display: flex; align-items: center; gap: 10px; margin: 8px 0 4px 0;">
                        <div style="flex: 1; height: 1px; background: #E2E8F0;"></div>
                        <span style="font-size: 11px; font-weight: 700; color: #94A3B8; text-transform: uppercase; letter-spacing: 0.05em;">OR PASTE IMAGE LINK</span>
                        <div style="flex: 1; height: 1px; background: #E2E8F0;"></div>
                    </div>

                    <!-- Option B: Direct Image Link (URL) -->
                    <div class="logo-url-input-wrap">
                        <input type="text" name="logo_url" id="newBrandLogoUrl" class="form-input-custom" placeholder="Paste image address (e.g. https://... or /assets/...)" autocomplete="off" oninput="previewLogoFromUrl(this.value, 'newLogoPreviewImg', 'newLogoPreviewBox', 'newLogoFileName', null, 'newBrandLogoInput')">
                        <span style="font-size: 11.5px; color: #64748B; margin-top: 4px; display: block; line-height: 1.4;">
                            💡 <strong>Tip:</strong> Paste any direct image link, CDN link, or Flaticon image address.
                        </span>
                    </div>
                </div>

                <!-- Field 3: Status Toggle -->
                <div class="form-group-custom">
                    <label class="form-label-custom">Display Status</label>
                    <div class="status-toggle-row">
                        <label class="switch-control">
                            <input type="checkbox" name="status" value="active" checked>
                            <span class="switch-slider"></span>
                        </label>
                        <span class="status-toggle-label">Show in Homepage Top Brands Section</span>
                    </div>
                    <span style="font-size: 11.5px; color: #64748B; margin-top: 5px; display: block; line-height: 1.4;">
                        When checked, this brand will be showcased in the homepage &ldquo;Shop Top Brands&rdquo; marquee. All brands will automatically appear in the Products filtering sidebar.
                    </span>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-create-brand">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                    <span>Save Brand</span>
                </button>
            </form>
        </div>

        <!-- Right Column: All Brands Table -->
        <div class="brands-list-card">
            <div class="list-head">
                <div class="list-head-title">
                    <h3 class="card-title">All Brands</h3>
                    <span class="list-count-badge"><?= count($brands) ?></span>
                </div>

                <!-- Search & Status Filter Form -->
                <form action="<?= url('/admin/brands') ?>" method="GET" class="search-filter-form" id="brandsSearchForm" data-no-auto-submit="true">
                    <div class="search-input-wrap-custom">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#64748B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                        <input type="text" name="search" id="brandSearchInput" value="<?= View::e($filters['search'] ?? '') ?>" placeholder="Search brands..." class="filter-input-custom" autocomplete="off" data-no-auto-submit="true">
                        <button type="button" id="brandSearchClear" class="clear-search-link" title="Clear search" style="<?= !empty($filters['search']) ? 'display:flex;' : 'display:none;' ?>">&times;</button>
                    </div>

                    <div class="brand-status-select-wrap">
                        <select name="status" id="brandStatusSelect" class="filter-select-custom <?= !empty($filters['status']) ? 'filter-active' : '' ?>" data-no-auto-submit="true">
                            <option value="">All Status</option>
                            <option value="active" <?= ($filters['status'] ?? '') === 'active' ? 'selected' : '' ?>>Shown on Home</option>
                            <option value="inactive" <?= ($filters['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Catalog Only</option>
                        </select>
                    </div>

                    <?php 
                        $hasActiveBrandFilters = !empty($filters['search']) || !empty($filters['status']);
                    ?>
                    <a href="<?= url('/admin/brands') ?>" id="btn-reset-brands" class="btn-reset btn-reset-custom" style="<?= $hasActiveBrandFilters ? 'display:inline-block;' : 'display:none;' ?>">Reset</a>
                </form>
            </div>

            <!-- Mobile Horizontal Touch Scroll Hint -->
            <div class="mobile-table-scroll-hint">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
                <span>Touch &amp; swipe table horizontally to view full info &amp; actions</span>
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            </div>

            <!-- Brands Table -->
            <div class="table-responsive">
                <table class="brands-table">
                    <thead>
                        <tr>
                            <th style="width: 70px;">Logo</th>
                            <th>Brand Name</th>
                            <th>Products</th>
                            <th style="width: 170px;">Homepage Display</th>
                            <th style="width: 140px; text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($brands)): ?>
                            <?php foreach ($brands as $brand): ?>
                                <tr id="brandRow_<?= $brand->id ?>">
                                    <!-- Logo Thumbnail -->
                                    <td>
                                        <div class="table-brand-logo-box">
                                            <?php if (!empty($brand->logo)): ?>
                                                <img src="<?= htmlspecialchars(asset($brand->logo)) ?>" alt="<?= View::e($brand->name) ?>" class="table-brand-logo" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                <div class="table-brand-fallback" style="display: none;">
                                                    <?= strtoupper(substr($brand->name, 0, 2)) ?>
                                                </div>
                                            <?php else: ?>
                                                <div class="table-brand-fallback">
                                                    <?= strtoupper(substr($brand->name, 0, 2)) ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </td>

                                    <!-- Name -->
                                    <td>
                                        <div class="brand-name-text"><?= View::e($brand->name) ?></div>
                                    </td>

                                    <!-- Products Count -->
                                    <td>
                                        <span class="badge-product-count">
                                            <?= (int) ($brand->product_count ?? 0) ?> product<?= (int) ($brand->product_count ?? 0) === 1 ? '' : 's' ?>
                                        </span>
                                    </td>

                                    <!-- Active Status Switch -->
                                    <td>
                                        <label class="switch-control" title="Toggle homepage top brands display">
                                            <input type="checkbox" <?= $brand->isActive() ? 'checked' : '' ?> onchange="toggleBrandStatus(<?= $brand->id ?>, this)">
                                            <span class="switch-slider"></span>
                                        </label>
                                        <span class="status-indicator-text <?= $brand->isActive() ? 'active' : 'inactive' ?>" id="statusText_<?= $brand->id ?>">
                                            <?= $brand->isActive() ? 'Shown on Home' : 'Catalog Only' ?>
                                        </span>
                                    </td>

                                    <!-- Actions -->
                                    <td style="text-align: right; padding-right: 20px;">
                                        <div class="actions-group">
                                            <!-- Edit Button -->
                                            <button type="button" class="btn-act btn-act-edit" data-tooltip="Edit Brand" aria-label="Edit Brand" title="Edit Brand" onclick='openEditModal(<?= json_encode([
                                                "id" => (int) $brand->id,
                                                "name" => $brand->name,
                                                "slug" => $brand->slug,
                                                "logo" => $brand->logo ? asset($brand->logo) : "",
                                                "raw_logo" => (string) ($brand->logo ?? ""),
                                                "status" => $brand->status,
                                            ]) ?>)'>
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                                </svg>
                                            </button>

                                            <form action="<?= url('/admin/brands/' . $brand->id . '/delete') ?>" method="POST" style="margin: 0; display: inline-block;" data-confirm="Are you sure you want to permanently delete brand '<?= addslashes(View::e($brand->name)) ?>'? This cannot be undone." data-confirm-title="Delete Brand">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn-act btn-act-del" data-tooltip="Delete Brand" aria-label="Delete Brand" title="Delete Brand">
                                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <polyline points="3 6 5 6 21 6"></polyline>
                                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                        <line x1="10" y1="11" x2="10" y2="17"></line>
                                                        <line x1="14" y1="11" x2="14" y2="17"></line>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="empty-state-cell">
                                    <div class="empty-layout">
                                        <div class="empty-icon-circle">
                                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path>
                                                <line x1="7" y1="7" x2="7.01" y2="7"></line>
                                            </svg>
                                        </div>
                                        <h4 class="empty-heading">No Brands Found</h4>
                                        <p class="empty-subtext">No brands match your search keyword or no brands have been registered yet.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>

<!-- 3. Edit Brand Modal -->
<div class="modal-backdrop-custom" id="editBrandModal" style="display: none;">
    <div class="modal-card-custom">
        <div class="modal-head-custom">
            <div style="display: flex; align-items: center; gap: 10px;">
                <h3 class="modal-title-custom">Edit Brand</h3>
                <span id="edit-brand-dirty-badge" style="display: none; align-items: center; gap: 5px; font-size: 11.5px; font-weight: 700; color: #D97706; background: #FFFBEB; border: 1px solid #FDE68A; padding: 3px 10px; border-radius: 9999px; letter-spacing: 0.02em;">
                    <span style="width: 6px; height: 6px; border-radius: 50%; background: #F59E0B; display: inline-block;"></span> Unsaved Changes
                </span>
            </div>
            <button type="button" class="btn-modal-close" onclick="requestCloseEditBrandModal()">&times;</button>
        </div>

        <form id="editBrandForm" method="POST" enctype="multipart/form-data" class="brand-form">
            <?= csrf_field() ?>
            <input type="hidden" name="id" id="editBrandId">

            <div class="modal-body-custom">
                <!-- Brand Name -->
                <div class="form-group-custom">
                    <label class="form-label-custom">Brand Name <span class="req">*</span></label>
                    <input type="text" name="name" id="editBrandName" class="form-input-custom" required>
                </div>

                <!-- Logo Upload or Link -->
                <div class="form-group-custom">
                    <label class="form-label-custom">
                        Brand Logo / Icon
                        <span class="label-hint">Upload file or paste link</span>
                    </label>

                    <!-- Option A: File Upload Dropzone -->
                    <div class="logo-upload-dropzone" onclick="document.getElementById('editBrandLogoInput').click()">
                        <div class="logo-preview-box" id="editLogoPreviewBox">
                            <img src="" id="editLogoPreviewImg" alt="Preview" style="display: none;">
                            <span id="editLogoFallbackText" style="font-weight: 800; font-size: 14px; color: #64748B;">Logo</span>
                        </div>
                        <div class="dropzone-text">
                            <span class="dropzone-prompt">Click to replace file</span>
                            <span class="dropzone-sub" id="editLogoFileName">Leave blank to keep existing</span>
                        </div>
                    </div>
                    <input type="file" name="logo" id="editBrandLogoInput" accept="image/png,image/svg+xml,image/webp,image/jpeg,image/gif" style="display: none;" onchange="previewSelectedLogo(this, 'editLogoPreviewImg', 'editLogoPreviewBox', 'editLogoFileName', 'editBrandLogoUrl')">

                    <!-- Divider: OR -->
                    <div style="display: flex; align-items: center; gap: 10px; margin: 8px 0 4px 0;">
                        <div style="flex: 1; height: 1px; background: #E2E8F0;"></div>
                        <span style="font-size: 11px; font-weight: 700; color: #94A3B8; text-transform: uppercase; letter-spacing: 0.05em;">OR IMAGE LINK</span>
                        <div style="flex: 1; height: 1px; background: #E2E8F0;"></div>
                    </div>

                    <!-- Option B: Direct Image Link (URL) -->
                    <div class="logo-url-input-wrap">
                        <input type="text" name="logo_url" id="editBrandLogoUrl" class="form-input-custom" placeholder="Paste image address (e.g. https://... or /assets/...)" autocomplete="off" oninput="previewLogoFromUrl(this.value, 'editLogoPreviewImg', 'editLogoPreviewBox', 'editLogoFileName', 'editLogoFallbackText', 'editBrandLogoInput')">
                        <span style="font-size: 11.5px; color: #64748B; margin-top: 4px; display: block; line-height: 1.4;">
                            Paste new image address or leave empty to keep current logo.
                        </span>
                    </div>
                </div>

                <!-- Status -->
                <div class="form-group-custom">
                    <label class="form-label-custom">Display Status</label>
                    <div class="status-toggle-row">
                        <label class="switch-control">
                            <input type="checkbox" name="status" value="active" id="editBrandStatus">
                            <span class="switch-slider"></span>
                        </label>
                        <span class="status-toggle-label">Show in Homepage Top Brands Section</span>
                    </div>
                    <span style="font-size: 11.5px; color: #64748B; margin-top: 5px; display: block;">
                        Uncheck to hide from homepage while still displaying in the Products filtering sidebar.
                    </span>
                </div>
            </div>

            <div class="modal-foot-custom">
                <button type="button" class="btn-cancel" onclick="requestCloseEditBrandModal()">Cancel</button>
                <button type="submit" class="btn-save-all">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<!-- Stylesheet -->
<style>
.brands-mgmt-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 24px 28px 80px 28px;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
}
.brands-page-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 24px;
    margin-bottom: 24px;
    flex-wrap: wrap;
}
.breadcrumbs {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: #64748B;
    margin-bottom: 8px;
}
.breadcrumbs a {
    color: #64748B;
    text-decoration: none;
    transition: color 0.15s ease;
}
.breadcrumbs a:hover {
    color: #0F172A;
}
.breadcrumbs .sep {
    color: #CBD5E1;
}
.breadcrumbs .current {
    color: #0F172A;
    font-weight: 600;
}
.header-title-row {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 8px;
}
.page-title {
    font-size: 26px;
    font-weight: 800;
    color: #0F172A;
    letter-spacing: -0.02em;
    margin: 0;
}
.badge-total-count {
    background: #FFF7ED;
    color: #EA580C;
    font-size: 12px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 9999px;
    border: 1px solid #FFEDD5;
}
.badge-status-live {
    background: #ECFDF5;
    color: #059669;
    font-size: 12px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 9999px;
    border: 1px solid #A7F3D0;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.live-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #10B981;
    box-shadow: 0 0 6px rgba(16, 185, 129, 0.6);
}
.badge-marquee-mode {
    font-size: 11.5px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 9999px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
.badge-marquee-mode.active {
    background: #FFF7ED;
    color: #C2410C;
    border: 1px solid #FED7AA;
}
.badge-marquee-mode.static {
    background: #F8FAFC;
    color: #475569;
    border: 1px solid #E2E8F0;
}
.header-subtitle {
    font-size: 14.5px;
    color: #64748B;
    margin: 0;
    max-width: 860px;
    line-height: 1.5;
}
.header-actions {
    display: flex;
    align-items: center;
    gap: 12px;
}
.btn-preview-storefront {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    color: #334155;
    font-size: 13.5px;
    font-weight: 600;
    padding: 9px 16px;
    border-radius: 10px;
    text-decoration: none;
    box-shadow: 0 1px 2px rgba(0,0,0,0.03);
    transition: all 0.2s ease;
}
.btn-preview-storefront:hover {
    background: #F8FAFC;
    border-color: #CBD5E1;
    color: #0F172A;
}

/* Flash Messages */
.flash-alert {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 14px 18px;
    border-radius: 12px;
    font-size: 14px;
    margin-bottom: 20px;
    line-height: 1.5;
}
.flash-success {
    background: #F0FDF4;
    border: 1px solid #BBF7D0;
    color: #166534;
}
.flash-error {
    background: #FEF2F2;
    border: 1px solid #FECACA;
    color: #991B1B;
}

/* Split Workspace Grid */
.brands-workspace-grid {
    display: grid;
    grid-template-columns: 380px 1fr;
    gap: 28px;
    align-items: flex-start;
}
@media (max-width: 1024px) {
    .brands-mgmt-container {
        padding: 16px 16px 60px 16px;
    }
    .brands-workspace-grid {
        grid-template-columns: 1fr;
        gap: 22px;
    }
    .add-brand-card {
        position: static !important;
    }
}

@media (max-width: 768px) {
    .brands-mgmt-container {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        overflow-x: hidden !important;
        padding: 4px 0 32px 0 !important;
        box-sizing: border-box !important;
    }
    .brands-page-header {
        flex-direction: column;
        align-items: stretch;
        gap: 14px;
        margin-bottom: 18px;
    }
    .page-title {
        font-size: 22px;
    }
    .header-title-row {
        gap: 8px;
    }
    .badge-marquee-mode {
        font-size: 11px;
        padding: 3px 8px;
        word-break: break-word;
    }
    .header-subtitle {
        font-size: 13px;
        line-height: 1.45;
    }
    .header-actions {
        width: 100%;
    }
    .btn-preview-storefront {
        width: 100%;
        justify-content: center;
        min-height: 42px;
        font-size: 13.5px;
        border-radius: 9px;
    }

    /* Workspace Grid */
    .brands-workspace-grid {
        grid-template-columns: 1fr !important;
        gap: 16px;
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
    }

    /* 1. Add Brand Card (Mobile) */
    .add-brand-card {
        position: static !important;
        padding: 18px 16px;
        border-radius: 14px;
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        box-sizing: border-box !important;
    }
    .card-head {
        padding-bottom: 14px;
        margin-bottom: 16px;
        gap: 10px;
    }
    .card-icon-wrap {
        width: 36px;
        height: 36px;
    }
    .card-title {
        font-size: 16px;
    }
    .card-subtitle {
        font-size: 12px;
    }
    .brand-form {
        gap: 14px;
    }
    .form-input-custom {
        font-size: 16px !important; /* Prevents iOS auto-zoom */
        height: 44px;
        padding: 0 14px;
        border-radius: 9px;
    }
    .logo-upload-dropzone {
        padding: 10px 12px;
        gap: 12px;
    }
    .logo-preview-box {
        width: 48px;
        height: 48px;
    }
    .btn-create-brand {
        width: 100%;
        justify-content: center;
        min-height: 44px;
        font-size: 14px;
        border-radius: 10px;
    }

    /* 2. Brands List Card & Table (Mobile) */
    .brands-list-card {
        border-radius: 14px;
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        overflow: hidden !important;
        box-sizing: border-box !important;
    }
    .list-head {
        flex-direction: column;
        align-items: stretch;
        gap: 12px;
        padding: 16px 14px;
    }
    .list-head-title {
        justify-content: space-between;
        width: 100%;
    }
    .search-filter-form {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        width: 100%;
    }
    .search-input-wrap-custom {
        grid-column: 1 / -1;
        width: 100% !important;
    }
    .filter-input-custom {
        height: 42px !important;
        font-size: 14px !important;
    }
    .brand-status-select-wrap {
        width: 100%;
        min-width: 0;
    }
    .filter-select-custom {
        height: 42px;
        font-size: 13.5px;
        border-radius: 8px;
    }
    .btn-reset, .btn-reset-custom {
        height: 42px !important;
        font-size: 13px !important;
        justify-content: center !important;
    }
    .mobile-table-scroll-hint {
        display: flex !important;
    }
    .table-responsive {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        overflow-x: auto !important;
        overflow-y: hidden !important;
        -webkit-overflow-scrolling: touch !important;
        touch-action: pan-x pan-y !important;
        overscroll-behavior-x: contain !important;
        display: block !important;
    }
    .brands-table {
        min-width: 680px !important;
    }
    .brands-table th,
    .brands-table td {
        padding: 12px 12px;
    }
    .table-brand-logo-box {
        width: 42px;
        height: 42px;
    }
    .actions-group .btn-act {
        width: 36px;
        height: 36px;
        border-radius: 8px;
    }

    /* 3. Edit Brand Modal (Mobile) */
    .modal-backdrop-custom {
        padding: 12px;
        z-index: 999999;
        align-items: center;
    }
    .modal-card-custom {
        max-width: 100% !important;
        width: 100% !important;
        max-height: calc(100vh - 24px);
        display: flex;
        flex-direction: column;
        border-radius: 16px;
        margin: 0 auto;
    }
    .modal-card-custom form {
        display: flex;
        flex-direction: column;
        flex: 1;
        min-height: 0;
        overflow: hidden;
    }
    .modal-head-custom {
        padding: 14px 16px;
        flex-shrink: 0;
    }
    .modal-title-custom {
        font-size: 16px;
    }
    .modal-body-custom {
        padding: 16px;
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
        gap: 14px;
        flex: 1;
    }
    .modal-foot-custom {
        padding: 12px 16px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        flex-shrink: 0;
    }
    .modal-foot-custom button {
        width: 100%;
        min-height: 44px;
        justify-content: center;
        font-size: 13.5px;
        border-radius: 9px;
    }
    .btn-cancel {
        background: #F1F5F9;
        color: #334155;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .btn-save-all {
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .page-title {
        font-size: 20px;
    }
    .header-title-row {
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
    }
    .search-filter-form {
        grid-template-columns: 1fr;
        gap: 7px;
    }
    .brands-table {
        min-width: 640px !important;
    }
    .filter-input-custom {
        font-size: 16px !important; /* Prevents auto-zoom on iOS */
    }
    .add-brand-card {
        padding: 16px 12px;
        border-radius: 12px;
    }
    .brands-list-card {
        border-radius: 12px;
    }
}

/* Add Brand Card */
.add-brand-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 18px;
    padding: 24px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    position: sticky;
    top: 90px;
}
.card-head {
    display: flex;
    align-items: center;
    gap: 12px;
    padding-bottom: 18px;
    margin-bottom: 20px;
    border-bottom: 1px solid #F1F5F9;
}
.card-icon-wrap {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: #FFF7ED;
    border: 1px solid #FFEDD5;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.card-title {
    font-size: 17px;
    font-weight: 800;
    color: #0F172A;
    margin: 0 0 2px 0;
}
.card-subtitle {
    font-size: 12.5px;
    color: #64748B;
    margin: 0;
}

/* Forms */
.brand-form {
    display: flex;
    flex-direction: column;
    gap: 18px;
}
.form-group-custom {
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.form-label-custom {
    font-size: 13px;
    font-weight: 700;
    color: #1E293B;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.form-label-custom .req {
    color: #EF4444;
}
.form-label-custom .label-hint {
    font-size: 11px;
    font-weight: 500;
    color: #64748B;
}
.form-input-custom {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    font-size: 13.5px;
    color: #0F172A;
    background: #FFFFFF;
    transition: all 0.2s ease;
    box-sizing: border-box;
}
.form-input-custom:focus {
    outline: none;
    border-color: #FF6B00;
    box-shadow: 0 0 0 3px rgba(255, 107, 0, 0.12);
}

/* Logo Upload Dropzone */
.logo-upload-dropzone {
    display: flex;
    align-items: center;
    gap: 14px;
    background: #F8FAFC;
    border: 1.5px dashed #CBD5E1;
    border-radius: 12px;
    padding: 12px 14px;
    cursor: pointer;
    transition: all 0.2s ease;
}
.logo-upload-dropzone:hover {
    border-color: #FF6B00;
    background: #FFFBF7;
}
.logo-preview-box {
    width: 54px;
    height: 54px;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    flex-shrink: 0;
}
.logo-preview-box img {
    max-width: 90%;
    max-height: 90%;
    object-fit: contain;
}
.dropzone-text {
    display: flex;
    flex-direction: column;
    gap: 2px;
    min-width: 0;
}
.dropzone-prompt {
    font-size: 13px;
    font-weight: 600;
    color: #0F172A;
}
.dropzone-sub {
    font-size: 11.5px;
    color: #64748B;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Status Switch */
.status-toggle-row {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 4px 0;
}
.status-toggle-label {
    font-size: 13px;
    font-weight: 600;
    color: #334155;
}
.switch-control {
    position: relative;
    display: inline-block;
    width: 40px;
    height: 22px;
    margin: 0;
}
.switch-control input {
    opacity: 0;
    width: 0;
    height: 0;
}
.switch-slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #CBD5E1;
    transition: .25s ease;
    border-radius: 34px;
}
.switch-slider:before {
    position: absolute;
    content: "";
    height: 16px;
    width: 16px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: .25s ease;
    border-radius: 50%;
    box-shadow: 0 1px 3px rgba(0,0,0,0.2);
}
.switch-control input:checked + .switch-slider {
    background-color: #10B981;
}
.switch-control input:checked + .switch-slider:before {
    transform: translateX(18px);
}

.btn-create-brand {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: linear-gradient(135deg, #FF6B00 0%, #FF8533 100%);
    border: none;
    color: #FFFFFF;
    font-size: 13.5px;
    font-weight: 700;
    padding: 11px 18px;
    border-radius: 10px;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(255, 107, 0, 0.28);
    transition: all 0.2s ease;
    margin-top: 6px;
}
.btn-create-brand:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(255, 107, 0, 0.38);
}

/* Brands List Card */
.brands-list-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 18px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    overflow: hidden;
}
.list-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px 24px;
    border-bottom: 1px solid #E2E8F0;
    gap: 16px;
    flex-wrap: wrap;
}
.list-head-title {
    display: flex;
    align-items: center;
    gap: 10px;
}
.list-count-badge {
    background: #F1F5F9;
    color: #475569;
    font-size: 12px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 9999px;
}
.search-filter-form {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}
.search-input-wrap-custom {
    position: relative;
    display: flex;
    align-items: center;
    width: 230px;
}
.search-input-wrap-custom svg {
    position: absolute;
    left: 11px;
    pointer-events: none;
    z-index: 2;
    color: #94A3B8;
}
.filter-input-custom {
    width: 100% !important;
    padding: 7.5px 32px 7.5px 34px !important;
    background-color: #FFFFFF !important;
    border: 1px solid #CBD5E1 !important;
    border-radius: 8px !important;
    font-size: 13px !important;
    color: #0F172A !important;
    outline: none !important;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04) !important;
    transition: border-color 0.15s ease, box-shadow 0.15s ease !important;
}
.filter-input-custom:focus {
    border-color: #F97316 !important;
    box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.15) !important;
}
.brand-status-select-wrap {
    min-width: 155px;
}
/* Premium Filter Dropdown (Matching Products & Categories) */
.filter-select-custom {
    width: 100%;
    height: 40px;
    padding: 0 32px 0 13px;
    border: 1.5px solid #CBD5E1;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 550;
    color: #1E293B;
    background-color: #FFFFFF;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%2364748B' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 11px center;
    background-size: 13px 13px;
    outline: none;
    cursor: pointer;
    appearance: none;
    -webkit-appearance: none;
    transition: all 0.18s cubic-bezier(0.16, 1, 0.3, 1);
    box-sizing: border-box;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
}
.filter-select-custom:hover {
    border-color: #94A3B8;
    background-color: #F8FAFC;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%230F172A' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    box-shadow: 0 2px 5px rgba(15, 23, 42, 0.05);
}
.filter-select-custom:focus {
    border-color: #F97316;
    background-color: #FFFFFF;
    box-shadow: 0 0 0 3.5px rgba(249, 115, 22, 0.16);
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%23EA580C' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
}
/* Active Highlight when filter is selected */
.filter-select-custom.filter-active,
.filter-select-custom:has(option:checked:not([value=""])) {
    border-color: #FDBA74 !important;
    background-color: #FFF7ED !important;
    color: #C2410C !important;
    font-weight: 700 !important;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%23EA580C' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E") !important;
    box-shadow: 0 1px 3px rgba(234, 88, 12, 0.12) !important;
}
.filter-select-custom.filter-active:hover,
.filter-select-custom:has(option:checked:not([value=""])):hover {
    border-color: #FB923C !important;
    background-color: #FFEDD5 !important;
    box-shadow: 0 2px 6px rgba(234, 88, 12, 0.18) !important;
}
.filter-select-custom option {
    font-weight: 500;
    color: #0F172A;
    background-color: #FFFFFF;
    padding: 8px 12px;
}
.filter-select-custom option:checked {
    font-weight: 700;
    color: #EA580C;
    background-color: #FFF7ED;
}
.btn-reset, .btn-reset-custom {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 7.5px 14px;
    background: #F1F5F9;
    color: #0F172A;
    border: 1px solid #CBD5E1;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    transition: all 0.2s ease;
    white-space: nowrap;
    height: 36px;
    box-sizing: border-box;
}
.btn-reset:hover, .btn-reset-custom:hover {
    background: #F97316;
    border-color: #F97316;
    color: #FFFFFF !important;
    box-shadow: 0 2px 8px rgba(249, 115, 22, 0.28);
    transform: translateY(-1px);
    text-decoration: none;
}
.clear-search-link {
    position: absolute;
    right: 8px;
    background: transparent;
    border: none;
    cursor: pointer;
    color: #94A3B8;
    text-decoration: none;
    font-size: 16px;
    line-height: 1;
    z-index: 2;
    padding: 2px 4px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.clear-search-link:hover {
    color: #0F172A;
}

/* Table */
/* Mobile Table Scroll Hint */
.mobile-table-scroll-hint {
    display: none;
    align-items: center;
    justify-content: center;
    gap: 7px;
    font-size: 11.5px;
    font-weight: 600;
    color: #EA580C;
    background: #FFF7ED;
    border-bottom: 1px solid #FFEDD5;
    padding: 8px 12px;
    text-align: center;
    line-height: 1.3;
}

.table-responsive {
    width: 100%;
    max-width: 100%;
    min-width: 0;
    overflow-x: auto;
    overflow-y: hidden;
    -webkit-overflow-scrolling: touch;
    touch-action: pan-x pan-y;
    overscroll-behavior-x: contain;
    box-sizing: border-box;
}
.table-responsive::-webkit-scrollbar {
    height: 6px;
}
.table-responsive::-webkit-scrollbar-track {
    background: #F1F5F9;
}
.table-responsive::-webkit-scrollbar-thumb {
    background: #CBD5E1;
    border-radius: 9999px;
}
.table-responsive::-webkit-scrollbar-thumb:hover {
    background: #94A3B8;
}

.brands-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13.5px;
    text-align: left;
    min-width: 680px;
}
.brands-table th {
    background: #F8FAFC;
    color: #64748B;
    font-weight: 700;
    font-size: 11.5px;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    padding: 12px 20px;
    border-bottom: 1px solid #E2E8F0;
}
.brands-table td {
    padding: 16px 20px;
    border-bottom: 1px solid #F1F5F9;
    vertical-align: middle;
}
.brands-table tr:hover td {
    background: #FAFAFA;
}
.table-brand-logo-box {
    width: 48px;
    height: 48px;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}
.table-brand-logo {
    max-width: 85%;
    max-height: 85%;
    object-fit: contain;
}
.table-brand-fallback {
    width: 100%;
    height: 100%;
    background: #F1F5F9;
    color: #475569;
    font-weight: 800;
    font-size: 13px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.brand-name-text {
    font-weight: 700;
    font-size: 14.5px;
    color: #0F172A;
}
.badge-product-count {
    background: #F1F5F9;
    color: #475569;
    font-size: 12px;
    font-weight: 600;
    padding: 3px 8px;
    border-radius: 6px;
}
.status-indicator-text {
    font-size: 12px;
    font-weight: 600;
    margin-left: 6px;
}
.status-indicator-text.active { color: #059669; }
.status-indicator-text.inactive { color: #94A3B8; }

/* Action Buttons Matching Products Catalog */
.actions-group {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.btn-act {
    width: 32px;
    height: 32px;
    padding: 0;
    border-radius: 7px;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    color: #475569;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    transition: all 0.15s cubic-bezier(0.16, 1, 0.3, 1);
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
}
.btn-act svg {
    flex-shrink: 0;
    transition: transform 0.15s ease;
}
.btn-act:hover {
    transform: translateY(-1px);
    box-shadow: 0 3px 8px rgba(15, 23, 42, 0.08);
}
.btn-act:hover svg {
    transform: scale(1.08);
}
.btn-act-edit {
    color: #EA580C;
    border-color: #FFEDD5;
    background: #FFF7ED;
}
.btn-act-edit:hover {
    background: #EA580C;
    border-color: #EA580C;
    color: #FFFFFF;
}
.btn-act-del {
    color: #EF4444;
    border-color: #FEE2E2;
    background: #FEF2F2;
}
.btn-act-del:hover {
    background: #EF4444;
    border-color: #EF4444;
    color: #FFFFFF;
}

/* Empty State (Orders Page Style) */
.empty-state-cell {
    padding: 60px 20px !important;
    text-align: center;
}
.empty-layout {
    display: flex;
    flex-direction: column;
    align-items: center;
    max-width: 360px;
    margin: 0 auto;
}
.empty-icon-circle {
    width: 58px;
    height: 58px;
    border-radius: 50%;
    background: #F1F5F9;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 14px;
}
.empty-heading {
    font-size: 16px;
    font-weight: 700;
    color: #0F172A;
    margin-bottom: 6px;
}
.empty-subtext {
    font-size: 13px;
    color: #64748B;
    line-height: 1.5;
    margin-bottom: 0;
}

/* Modal */
.modal-backdrop-custom {
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.6);
    backdrop-filter: blur(4px);
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}
.modal-card-custom {
    background: #FFFFFF;
    border-radius: 18px;
    width: 100%;
    max-width: 480px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
    overflow: hidden;
    animation: modalPop 0.2s cubic-bezier(0.16, 1, 0.3, 1);
}
@keyframes modalPop {
    from { opacity: 0; transform: scale(0.96) translateY(8px); }
    to { opacity: 1; transform: scale(1) translateY(0); }
}
.modal-head-custom {
    padding: 18px 24px;
    border-bottom: 1px solid #E2E8F0;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.modal-title-custom {
    font-size: 17px;
    font-weight: 800;
    color: #0F172A;
    margin: 0;
}
.btn-modal-close {
    background: none;
    border: none;
    font-size: 24px;
    color: #94A3B8;
    cursor: pointer;
    line-height: 1;
}
.btn-modal-close:hover {
    color: #0F172A;
}
.modal-body-custom {
    padding: 22px 24px;
    display: flex;
    flex-direction: column;
    gap: 16px;
}
.modal-foot-custom {
    padding: 16px 24px;
    background: #F8FAFC;
    border-top: 1px solid #E2E8F0;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 12px;
}
.btn-cancel {
    background: transparent;
    border: none;
    color: #64748B;
    font-size: 13.5px;
    font-weight: 600;
    cursor: pointer;
    padding: 8px 16px;
}
.btn-cancel:hover {
    color: #0F172A;
}
.btn-save-all {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: linear-gradient(135deg, #FF6B00 0%, #FF8533 100%);
    border: none;
    color: #FFFFFF;
    font-size: 13.5px;
    font-weight: 700;
    padding: 9px 20px;
    border-radius: 10px;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(255, 107, 0, 0.28);
    transition: all 0.2s ease;
}
.btn-save-all:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(255, 107, 0, 0.35);
}
</style>

<!-- JS Scripts -->
<script>
// Preview selected logo in dropzone (clears URL input if present)
function previewSelectedLogo(input, imgId, boxId, nameId, urlInputId) {
    if (!input.files || !input.files[0]) return;
    var file = input.files[0];

    if (urlInputId) {
        var urlInput = document.getElementById(urlInputId);
        if (urlInput) urlInput.value = '';
    }

    var nameEl = document.getElementById(nameId);
    if (nameEl) nameEl.textContent = file.name;

    var reader = new FileReader();
    reader.onload = function (e) {
        var img = document.getElementById(imgId);
        if (img) {
            img.src = e.target.result;
            img.style.display = 'block';
            var placeholder = document.querySelector('#' + boxId + ' .placeholder-icon');
            if (placeholder) placeholder.style.display = 'none';
            var fallback = document.getElementById('editLogoFallbackText');
            if (fallback) fallback.style.display = 'none';
        }
    };
    reader.readAsDataURL(file);
}

// Live preview logo from typed/pasted URL
function previewLogoFromUrl(url, imgId, boxId, nameId, fallbackId, fileInputId) {
    url = (url || '').trim();

    if (fileInputId) {
        var fileIn = document.getElementById(fileInputId);
        if (fileIn) fileIn.value = '';
    }

    var img = document.getElementById(imgId);
    var placeholder = document.querySelector('#' + boxId + ' .placeholder-icon');
    var fallback = fallbackId ? document.getElementById(fallbackId) : null;
    var nameEl = document.getElementById(nameId);

    // Flaticon webpage URL auto-converter to direct CDN image
    var flaticonMatch = url.match(/flaticon\.com\/(?:[a-z-]+\/)?(?:free-icon|premium-icon)\/[a-zA-Z0-9_-]+_(\d+)/i);
    if (flaticonMatch) {
        var iconId = flaticonMatch[1];
        var folder = Math.floor(parseInt(iconId, 10) / 1000);
        url = 'https://cdn-icons-png.flaticon.com/512/' + folder + '/' + iconId + '.png';
    }

    if (url) {
        if (!img) return;
        img.src = url;
        img.style.display = 'block';
        if (placeholder) placeholder.style.display = 'none';
        if (fallback) fallback.style.display = 'none';
        if (nameEl) nameEl.textContent = 'Image URL linked';

        img.onerror = function () {
            img.style.display = 'none';
            if (placeholder) placeholder.style.display = 'block';
            if (fallback) fallback.style.display = 'block';
            if (nameEl) nameEl.textContent = 'Invalid image address';
        };
        img.onload = function () {
            img.style.display = 'block';
            if (placeholder) placeholder.style.display = 'none';
            if (fallback) fallback.style.display = 'none';
            if (nameEl) nameEl.textContent = 'Image URL verified ✓';
        };
    } else {
        if (img) img.style.display = 'none';
        if (placeholder) placeholder.style.display = 'block';
        if (fallback) fallback.style.display = 'block';
        if (nameEl) nameEl.textContent = 'No file chosen';
    }
}

// Live AJAX toggle brand status
function toggleBrandStatus(brandId, checkbox) {
    checkbox.disabled = true;
    var isChecked = checkbox.checked;

    var formData = new FormData();
    formData.append('id', brandId);
    formData.append('status', isChecked ? 'active' : 'inactive');
    formData.append('is_active', isChecked ? '1' : '0');
    formData.append('csrf_token', '<?= $csrfToken ?>');
    formData.append('_csrf_token', '<?= $csrfToken ?>');

    fetch('<?= url('/admin/brands/toggle-status') ?>', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '<?= $csrfToken ?>'
        },
        credentials: 'same-origin',
        body: formData
    })
    .then(function (res) { 
        if (!res.ok) {
            throw new Error('HTTP ' + res.status);
        }
        return res.json(); 
    })
    .then(function (data) {
        if (data.success) {
            checkbox.checked = Boolean(data.is_active);
            var label = document.getElementById('statusText_' + brandId);
            if (label) {
                label.textContent = data.is_active ? 'Shown on Home' : 'Catalog Only';
                label.className = 'status-indicator-text ' + (data.is_active ? 'active' : 'inactive');
            }
            showToast(data.is_active ? 'Brand is now displayed in Homepage Top Brands showcase.' : 'Brand hidden from Homepage (still available in Products filtering).', 'success');
        } else {
            checkbox.checked = !isChecked;
            showToast(data.error || 'Failed to toggle brand status.', 'error');
        }
    })
    .catch(function (err) {
        checkbox.checked = !isChecked;
        showToast('Network error while toggling status.', 'error');
    })
    .finally(function () {
        checkbox.disabled = false;
    });
}

// --- Unsaved Changes Dirty State Tracking & Protection System ---
var isEditBrandFormSubmitting = false;
var initialEditBrandSnapshot = null;
var isCreateBrandSubmitting = false;

function serializeEditBrandState() {
    var form = document.getElementById('editBrandForm');
    if (!form) return '';
    var data = {
        name: (document.getElementById('editBrandName') ? document.getElementById('editBrandName').value : '').trim(),
        logo_url: (document.getElementById('editBrandLogoUrl') ? document.getElementById('editBrandLogoUrl').value : '').trim(),
        status: (document.getElementById('editBrandStatus') && document.getElementById('editBrandStatus').checked) ? 'active' : 'inactive',
        hasFile: (document.getElementById('editBrandLogoInput') && document.getElementById('editBrandLogoInput').files && document.getElementById('editBrandLogoInput').files.length > 0) ? '1' : '0'
    };
    return JSON.stringify(data);
}

function isEditBrandDirty() {
    var modal = document.getElementById('editBrandModal');
    if (!modal || modal.style.display === 'none' || modal.style.display === '') return false;
    if (isEditBrandFormSubmitting) return false;
    if (!initialEditBrandSnapshot) return false;
    return serializeEditBrandState() !== initialEditBrandSnapshot;
}

function updateEditBrandDirtyBadge() {
    var badge = document.getElementById('edit-brand-dirty-badge');
    if (!badge) return;
    if (isEditBrandDirty()) {
        badge.style.display = 'inline-flex';
    } else {
        badge.style.display = 'none';
    }
}

function isCreateBrandDirty() {
    if (isCreateBrandSubmitting) return false;
    var nameInput = document.getElementById('newBrandName');
    var fileInput = document.getElementById('newBrandLogoInput');
    var urlInput = document.getElementById('newBrandLogoUrl');

    var hasName = nameInput && nameInput.value.trim().length > 0;
    var hasFile = fileInput && fileInput.files && fileInput.files.length > 0;
    var hasUrl = urlInput && urlInput.value.trim().length > 0;

    return Boolean(hasName || hasFile || hasUrl);
}

// Open Edit Modal
function openEditModal(brand) {
    var modal = document.getElementById('editBrandModal');
    var form = document.getElementById('editBrandForm');
    form.action = '<?= url('/admin/brands/') ?>' + brand.id;

    document.getElementById('editBrandId').value = brand.id;
    document.getElementById('editBrandName').value = brand.name;
    document.getElementById('editBrandStatus').checked = (brand.status === 'active');

    // Reset file input
    var fileInput = document.getElementById('editBrandLogoInput');
    if (fileInput) fileInput.value = '';

    // Set URL input if brand.raw_logo or brand.logo is an online URL
    var urlInput = document.getElementById('editBrandLogoUrl');
    if (urlInput) {
        var rawLogo = brand.raw_logo || brand.logo || '';
        if (rawLogo.startsWith('http://') || rawLogo.startsWith('https://')) {
            urlInput.value = rawLogo;
        } else {
            urlInput.value = '';
        }
    }

    var img = document.getElementById('editLogoPreviewImg');
    var fallback = document.getElementById('editLogoFallbackText');
    var nameEl = document.getElementById('editLogoFileName');

    if (brand.logo) {
        img.src = brand.logo;
        img.style.display = 'block';
        if (fallback) fallback.style.display = 'none';
        if (nameEl) nameEl.textContent = 'Current logo loaded';
    } else {
        img.style.display = 'none';
        if (fallback) {
            fallback.textContent = brand.name ? brand.name.substr(0, 2).toUpperCase() : 'Logo';
            fallback.style.display = 'block';
        }
        if (nameEl) nameEl.textContent = 'No logo uploaded yet';
    }

    isEditBrandFormSubmitting = false;
    modal.style.display = 'flex';

    setTimeout(function () {
        initialEditBrandSnapshot = serializeEditBrandState();
        updateEditBrandDirtyBadge();
    }, 60);
}

function forceCloseEditBrandModal() {
    var modal = document.getElementById('editBrandModal');
    if (modal) modal.style.display = 'none';
    initialEditBrandSnapshot = null;
    isEditBrandFormSubmitting = false;
    updateEditBrandDirtyBadge();
}

function requestCloseEditBrandModal() {
    var modal = document.getElementById('editBrandModal');
    if (!modal || modal.style.display === 'none' || modal.style.display === '') return;

    if (!isEditBrandDirty()) {
        forceCloseEditBrandModal();
        return;
    }

    if (window.AdminConfirm) {
        window.AdminConfirm({
            title: 'Discard Unsaved Brand Changes?',
            message: 'You have made modifications to this brand that have not been saved. If you close now, your edits will be lost permanently.',
            confirmText: 'Yes, Discard Changes',
            cancelText: 'Keep Editing',
            type: 'warning'
        }).then(function (confirmed) {
            if (confirmed) {
                forceCloseEditBrandModal();
            }
        });
    } else {
        if (confirm('You have unsaved changes to this brand. Discard them?')) {
            forceCloseEditBrandModal();
        }
    }
}

function closeEditModal() {
    requestCloseEditBrandModal();
}

// Attach event listeners for Brand Forms & Modals
document.addEventListener('DOMContentLoaded', function () {
    var editModal = document.getElementById('editBrandModal');
    var editForm = document.getElementById('editBrandForm');
    var createForm = document.getElementById('createBrandForm');

    // Backdrop click outside modal
    if (editModal) {
        editModal.addEventListener('click', function (e) {
            if (e.target === editModal) {
                requestCloseEditBrandModal();
            }
        });
    }

    // Edit form change listeners
    if (editForm) {
        editForm.addEventListener('input', updateEditBrandDirtyBadge);
        editForm.addEventListener('change', updateEditBrandDirtyBadge);
        editForm.addEventListener('submit', function () {
            isEditBrandFormSubmitting = true;
            updateEditBrandDirtyBadge();
        });
    }

    // Create form submit listener
    if (createForm) {
        createForm.addEventListener('submit', function () {
            isCreateBrandSubmitting = true;
        });
    }
});

// Close modal on escape with confirmation if dirty
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        var modal = document.getElementById('editBrandModal');
        if (modal && modal.style.display !== 'none' && modal.style.display !== '') {
            requestCloseEditBrandModal();
        }
    }
});

// Browser tab close / reload protection
window.addEventListener('beforeunload', function (e) {
    if ((isEditBrandDirty() || isCreateBrandDirty()) && !isEditBrandFormSubmitting && !isCreateBrandSubmitting) {
        e.preventDefault();
        e.returnValue = '';
        return '';
    }
});

// Intercept link clicks if either edit modal or create brand form has unsaved edits
document.addEventListener('click', function (e) {
    if ((!isEditBrandDirty() && !isCreateBrandDirty()) || isEditBrandFormSubmitting || isCreateBrandSubmitting) {
        return;
    }

    var link = e.target.closest('a');
    if (!link) return;

    var href = link.getAttribute('href');
    if (!href || href.startsWith('#') || href.startsWith('javascript:')) return;
    if (link.getAttribute('target') === '_blank') return;

    var targetUrl = link.href;
    if (!targetUrl || targetUrl === window.location.href) return;

    e.preventDefault();
    e.stopPropagation();

    var isModalActive = isEditBrandDirty();
    var title = isModalActive ? 'Discard Unsaved Brand Changes?' : 'Leave Without Saving Brand?';
    var message = isModalActive
        ? 'You have unsaved changes in the Edit Brand modal. If you leave this page, your modifications will be lost.'
        : 'You have entered information in the Create Brand form. If you leave now, your input will not be saved.';

    if (window.AdminConfirm) {
        window.AdminConfirm({
            title: title,
            message: message,
            confirmText: 'Leave Page',
            cancelText: 'Stay Here',
            type: 'warning'
        }).then(function (confirmed) {
            if (confirmed) {
                isEditBrandFormSubmitting = true;
                isCreateBrandSubmitting = true;
                window.location.href = targetUrl;
            }
        });
    } else {
        if (confirm(message)) {
            isEditBrandFormSubmitting = true;
            isCreateBrandSubmitting = true;
            window.location.href = targetUrl;
        }
    }
}, true);

// Toast Utility
function showToast(message, type) {
    var toast = document.createElement('div');
    toast.style.position = 'fixed';
    toast.style.bottom = '28px';
    toast.style.right = '28px';
    toast.style.zIndex = '9999';
    toast.style.padding = '12px 20px';
    toast.style.borderRadius = '12px';
    toast.style.boxShadow = '0 10px 25px rgba(0,0,0,0.18)';
    toast.style.fontSize = '13.5px';
    toast.style.fontWeight = '600';
    toast.style.display = 'flex';
    toast.style.alignItems = 'center';
    toast.style.gap = '8px';
    toast.style.transition = 'all 0.3s cubic-bezier(0.16, 1, 0.3, 1)';
    toast.style.transform = 'translateY(20px)';
    toast.style.opacity = '0';

    if (type === 'success') {
        toast.style.background = '#0F172A';
        toast.style.color = '#FFFFFF';
        toast.style.border = '1px solid #334155';
        toast.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg> ' + message;
    } else {
        toast.style.background = '#FEF2F2';
        toast.style.color = '#991B1B';
        toast.style.border = '1px solid #FECACA';
        toast.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#EF4444" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg> ' + message;
    }

    document.body.appendChild(toast);
    setTimeout(function () {
        toast.style.transform = 'translateY(0)';
        toast.style.opacity = '1';
    }, 10);

    setTimeout(function () {
        toast.style.transform = 'translateY(20px)';
        toast.style.opacity = '0';
        setTimeout(function () {
            if (toast.parentNode) toast.parentNode.removeChild(toast);
        }, 300);
    }, 3500);
}

// Live AJAX Brand Search & Status Filter (maintains focus and cursor seamlessly without page refresh)
(function() {
    var searchInput = document.getElementById('brandSearchInput');
    var searchForm = document.getElementById('brandsSearchForm');
    var statusSelect = document.getElementById('brandStatusSelect');
    var clearBtn = document.getElementById('brandSearchClear');
    var resetBtn = document.getElementById('btn-reset-brands');
    var tableWrap = document.querySelector('.table-responsive');
    var countBadge = document.querySelector('.list-count-badge');
    var totalBadge = document.querySelector('.badge-total-count');
    var searchTimer = null;
    var abortCtrl = null;

    if (!searchForm) return;

    function updateClearBtn() {
        if (clearBtn && searchInput) {
            clearBtn.style.display = searchInput.value.trim().length > 0 ? 'flex' : 'none';
        }
    }

    function performBrandFilter(targetUrl) {
        if (!targetUrl) {
            var params = new URLSearchParams(new FormData(searchForm));
            var cleanParams = new URLSearchParams();
            for (var pair of params.entries()) {
                if (pair[1] !== null && pair[1].trim() !== '') {
                    cleanParams.append(pair[0], pair[1].trim());
                }
            }
            targetUrl = window.location.pathname + (cleanParams.toString() ? '?' + cleanParams.toString() : '');
        }

        if (abortCtrl) abortCtrl.abort();
        abortCtrl = new AbortController();

        if (tableWrap) tableWrap.style.opacity = '0.55';

        fetch(targetUrl, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            signal: abortCtrl.signal
        })
        .then(function(res) {
            if (!res.ok) throw new Error('Network error');
            return res.text();
        })
        .then(function(html) {
            var parser = new DOMParser();
            var doc = parser.parseFromString(html, 'text/html');

            var newTable = doc.querySelector('.table-responsive');
            if (newTable && tableWrap) {
                tableWrap.innerHTML = newTable.innerHTML;
            }

            var newCount = doc.querySelector('.list-count-badge');
            if (newCount && countBadge) {
                countBadge.innerHTML = newCount.innerHTML;
            }

            var newTotal = doc.querySelector('.badge-total-count');
            if (newTotal && totalBadge) {
                totalBadge.innerHTML = newTotal.innerHTML;
            }

            var hasFilters = false;
            var fd = new FormData(searchForm);
            for (var val of fd.values()) {
                if (val && val.trim()) { hasFilters = true; break; }
            }
            if (resetBtn) {
                resetBtn.style.display = hasFilters ? 'inline-block' : 'none';
            }

            window.history.replaceState({}, '', targetUrl);
        })
        .catch(function(err) {
            if (err.name !== 'AbortError') console.error('Brand filter error:', err);
        })
        .finally(function() {
            if (tableWrap) tableWrap.style.opacity = '1';
        });
    }

    // Intercept submit
    searchForm.addEventListener('submit', function(e) {
        e.preventDefault();
        e.stopPropagation();
        if (searchTimer) clearTimeout(searchTimer);
        performBrandFilter();
    });

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            updateClearBtn();
            if (searchTimer) clearTimeout(searchTimer);
            searchTimer = setTimeout(function() {
                performBrandFilter();
            }, 240);
        });

        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                e.stopPropagation();
                if (searchTimer) clearTimeout(searchTimer);
                performBrandFilter();
            }
        });
    }

    if (statusSelect) {
        statusSelect.addEventListener('change', function(e) {
            if (e) {
                e.preventDefault();
                e.stopPropagation();
            }
            statusSelect.classList.toggle('filter-active', Boolean(statusSelect.value));
            if (searchTimer) clearTimeout(searchTimer);
            performBrandFilter();
        });
    }

    if (clearBtn) {
        clearBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            if (searchInput) {
                searchInput.value = '';
                searchInput.focus();
                updateClearBtn();
                performBrandFilter();
            }
        });
    }

    if (resetBtn) {
        resetBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            searchForm.reset();
            if (searchInput) searchInput.value = '';
            if (statusSelect) {
                statusSelect.selectedIndex = 0;
                statusSelect.classList.remove('filter-active');
            }
            updateClearBtn();
            performBrandFilter(window.location.pathname);
        });
    }

    // Auto focus with cursor at end if page loaded with existing search query
    if (searchInput && searchInput.value.trim().length > 0) {
        var len = searchInput.value.length;
        searchInput.focus();
        searchInput.setSelectionRange(len, len);
    }
})();
</script>
