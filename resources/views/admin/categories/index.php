<div class="cat-page-container">
    <!-- 1. Page Header -->
    <div class="cat-page-header">
        <div class="cat-header-left">
            <div class="cat-title-row">
                <h1 class="cat-page-title">Categories</h1>
                <span class="count-pill cat-count-pill" id="categories-total-count">
                    <?= count($categories) ?> total
                </span>
            </div>
            <p class="cat-page-subtitle">Manage product catalog categories, icons, and homepage showcase</p>
        </div>
        <div class="cat-header-actions">
            <a href="<?= url('/admin/categories/create') ?>" class="btn-create-category">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                <span>Add Category</span>
            </a>
        </div>
    </div>

    <!-- 2. Flash Alerts -->
    <?php if ($flashSuccess = \App\Core\Session::getFlash('success')): ?>
        <div class="cat-alert cat-alert-success">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            <div><?= \App\Core\View::e($flashSuccess) ?></div>
        </div>
    <?php endif; ?>

    <?php if ($flashError = \App\Core\Session::getFlash('error')): ?>
        <div class="cat-alert cat-alert-error">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <div><?= \App\Core\View::e($flashError) ?></div>
        </div>
    <?php endif; ?>

    <!-- 3. Search and Filter Bar -->
    <div class="cat-filter-card">
        <form method="GET" action="<?= url('/admin/categories') ?>" id="categories-filter-form" data-no-auto-submit="true" class="cat-filter-form">
            <div class="cat-search-box">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="cat-search-icon">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input 
                    type="text" 
                    name="search" 
                    id="category-search-input"
                    value="<?= \App\Core\View::e($filters['search'] ?? '') ?>" 
                    placeholder="Search category by name or slug..." 
                    autocomplete="off"
                    data-no-auto-submit="true"
                    class="cat-search-input"
                >
                <button type="button" id="category-search-clear" class="cat-search-clear" title="Clear search" style="<?= !empty($filters['search']) ? 'display:flex;' : 'display:none;' ?>">
                    &times;
                </button>
                <span id="category-search-spinner" class="cat-search-spinner" style="display:none;"></span>
            </div>
            <div class="cat-select-box">
                <select name="is_featured" id="category-featured-select" data-no-auto-submit="true" class="cat-filter-select <?= ($filters['is_featured'] ?? '') !== '' && isset($filters['is_featured']) && $filters['is_featured'] !== null ? 'filter-active' : '' ?>">
                    <option value="">All Categories</option>
                    <option value="1" <?= ($filters['is_featured'] ?? '') === '1' ? 'selected' : '' ?>>Added to Homepage</option>
                    <option value="0" <?= ($filters['is_featured'] ?? '') === '0' ? 'selected' : '' ?>>Not on Homepage</option>
                </select>
            </div>
            <?php 
                $hasActiveCatFilters = !empty($filters['search']) || (isset($filters['is_featured']) && $filters['is_featured'] !== null && $filters['is_featured'] !== '');
            ?>
            <a href="<?= url('/admin/categories') ?>" id="btn-reset-categories" class="cat-btn-reset btn-reset" style="<?= $hasActiveCatFilters ? 'display:inline-flex;' : 'display:none;' ?>">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
                <span>Reset</span>
            </a>
        </form>
    </div>

    <!-- 4. Categories Data Container (Dual Desktop/Tablet Table & Mobile Cards) -->
    <div id="categories-table-container" class="cat-data-container">
        <?php if (empty($categories)): ?>
            <div class="empty-state-card">
                <div class="empty-layout">
                    <div class="empty-icon-circle">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
                        </svg>
                    </div>
                    <h4 class="empty-heading">No Categories Found</h4>
                    <p class="empty-subtext">No categories match your search filters or the catalog is empty.</p>
                    <?php if (!empty($filters['search']) || (isset($filters['is_featured']) && $filters['is_featured'] !== null && $filters['is_featured'] !== '')): ?>
                        <a href="<?= url('/admin/categories') ?>" id="btn-clear-cat-filters" class="btn-clear-table-filters">
                            Clear All Filters
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php else: ?>
            <!-- A. Desktop & Tablet Table View (Visible > 768px) -->
            <div class="cat-table-responsive">
                <table class="cat-table">
                    <thead>
                        <tr>
                            <th class="col-category">Category</th>
                            <th class="col-slug">Slug</th>
                            <th class="col-products">Products</th>
                            <th class="col-homepage">Homepage</th>
                            <th class="col-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $cat): ?>
                            <tr>
                                <!-- 1. Category (Icon + Name + Description) -->
                                <td class="col-category">
                                    <div class="cat-info-flex">
                                        <div class="cat-icon-box">
                                            <?php if (!empty($cat->image)): ?>
                                                <img src="<?= htmlspecialchars(asset($cat->image)) ?>" 
                                                     alt="<?= \App\Core\View::e($cat->name) ?>" 
                                                     class="cat-icon-img"
                                                     loading="lazy"
                                                     onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='inline';">
                                                <span class="cat-icon-fallback" style="display: none;">📁</span>
                                            <?php else: ?>
                                                <span class="cat-icon-fallback">📁</span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="cat-text-wrap">
                                            <div class="cat-name-link">
                                                <?= \App\Core\View::e($cat->name) ?>
                                            </div>
                                            <?php if (!empty($cat->description)): ?>
                                                <div class="cat-desc-text" title="<?= \App\Core\View::e($cat->description) ?>">
                                                    <?= \App\Core\View::e($cat->description) ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>

                                <!-- 2. Slug -->
                                <td class="col-slug">
                                    <span class="slug-pill">/<?= \App\Core\View::e($cat->slug) ?></span>
                                </td>

                                <!-- 3. Products Count -->
                                <td class="col-products">
                                    <span class="product-count-badge">
                                        <?= (int) ($cat->product_count ?? 0) ?>
                                    </span>
                                </td>

                                <!-- 4. Homepage Status -->
                                <td class="col-homepage">
                                    <?php if ($cat->isFeatured()): ?>
                                        <span class="status-pill status-featured">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                                            <span>Added to Homepage</span>
                                        </span>
                                    <?php else: ?>
                                        <span class="status-pill status-unfeatured">
                                            <span>Not on Homepage</span>
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <!-- 5. Actions -->
                                <td class="col-actions">
                                    <div class="actions-group">
                                        <a href="<?= url('/admin/categories/' . $cat->id . '/edit') ?>" class="btn-act btn-act-edit" data-tooltip="Edit Category" aria-label="Edit Category">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                            </svg>
                                        </a>
                                        <form action="<?= url('/admin/categories/' . $cat->id . '/delete') ?>" method="POST" style="display: inline-block; margin: 0;" data-confirm="Are you sure you want to permanently delete category '<?= \App\Core\View::e(addslashes($cat->name)) ?>'? All associated relations will be updated." data-confirm-title="Delete Category">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn-act btn-act-del" data-tooltip="Delete Category" aria-label="Delete Category">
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
                    </tbody>
                </table>
            </div>

            <!-- B. Mobile Card List (Visible <= 768px) -->
            <div class="cat-mobile-cards">
                <?php foreach ($categories as $cat): ?>
                    <div class="cat-mobile-card">
                        <!-- Top Header: Icon + Name + Actions -->
                        <div class="cat-card-header">
                            <div class="cat-card-left">
                                <div class="cat-icon-box">
                                    <?php if (!empty($cat->image)): ?>
                                        <img src="<?= htmlspecialchars(asset($cat->image)) ?>" 
                                             alt="<?= \App\Core\View::e($cat->name) ?>" 
                                             class="cat-icon-img"
                                             loading="lazy"
                                             onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='inline';">
                                        <span class="cat-icon-fallback" style="display: none;">📁</span>
                                    <?php else: ?>
                                        <span class="cat-icon-fallback">📁</span>
                                    <?php endif; ?>
                                </div>
                                <div class="cat-card-title-col">
                                    <div class="cat-card-title"><?= \App\Core\View::e($cat->name) ?></div>
                                    <span class="slug-pill">/<?= \App\Core\View::e($cat->slug) ?></span>
                                </div>
                            </div>
                            <div class="actions-group">
                                <a href="<?= url('/admin/categories/' . $cat->id . '/edit') ?>" class="btn-act btn-act-edit" data-tooltip="Edit Category" aria-label="Edit Category">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                    </svg>
                                </a>
                                <form action="<?= url('/admin/categories/' . $cat->id . '/delete') ?>" method="POST" style="display: inline-block; margin: 0;" data-confirm="Are you sure you want to permanently delete category '<?= \App\Core\View::e(addslashes($cat->name)) ?>'? All associated relations will be updated." data-confirm-title="Delete Category">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn-act btn-act-del" data-tooltip="Delete Category" aria-label="Delete Category">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="3 6 5 6 21 6"></polyline>
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                            <line x1="10" y1="11" x2="10" y2="17"></line>
                                            <line x1="14" y1="11" x2="14" y2="17"></line>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Description (if present) -->
                        <?php if (!empty($cat->description)): ?>
                            <div class="cat-card-desc">
                                <?= \App\Core\View::e($cat->description) ?>
                            </div>
                        <?php endif; ?>

                        <!-- Card Footer Meta (Products count + Homepage status) -->
                        <div class="cat-card-meta">
                            <span class="cat-meta-products">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#64748B" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                                <strong><?= (int) ($cat->product_count ?? 0) ?></strong> <?= ((int) ($cat->product_count ?? 0) === 1) ? 'Product' : 'Products' ?>
                            </span>

                            <?php if ($cat->isFeatured()): ?>
                                <span class="status-pill status-featured">
                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                                    <span>Added to Homepage</span>
                                </span>
                            <?php else: ?>
                                <span class="status-pill status-unfeatured">
                                    <span>Not on Homepage</span>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
/* ========================================================
   ADMIN CATEGORIES STYLES: CLEAN MODERN ARCHITECTURE
   ======================================================== */
.cat-page-container {
    max-width: 1400px;
    margin: 0 auto;
    padding-bottom: 60px;
    box-sizing: border-box;
    width: 100%;
}

/* Page Header */
.cat-page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
    flex-wrap: wrap;
    gap: 16px;
}
.cat-header-left {
    min-width: 0;
}
.cat-title-row {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 4px;
    flex-wrap: wrap;
}
.cat-page-title {
    font-size: 22px;
    font-weight: 800;
    color: #0F172A;
    letter-spacing: -0.02em;
    margin: 0;
    line-height: 1.25;
}
.cat-count-pill {
    background: #FFF7ED;
    color: #EA580C;
    border: 1px solid #FFEDD5;
    font-size: 12px;
    font-weight: 700;
    padding: 2.5px 10px;
    border-radius: 9999px;
    display: inline-flex;
    align-items: center;
    line-height: 1;
}
.cat-page-subtitle {
    font-size: 13px;
    color: #64748B;
    margin: 0;
    line-height: 1.45;
}
.cat-header-actions {
    display: flex;
    gap: 10px;
    align-items: center;
}
.btn-create-category {
    background: #F97316;
    background: linear-gradient(135deg, #F97316 0%, #EA580C 100%);
    color: #FFFFFF !important;
    padding: 9px 20px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    box-shadow: 0 4px 12px rgba(249, 115, 22, 0.25);
    transition: all 0.18s cubic-bezier(0.16, 1, 0.3, 1);
    border: none;
    cursor: pointer;
    white-space: nowrap;
}
.btn-create-category:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(249, 115, 22, 0.35);
    color: #FFFFFF !important;
}

/* Flash Alerts */
.cat-alert {
    padding: 12px 16px;
    border-radius: 10px;
    font-size: 13px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 600;
    line-height: 1.4;
    word-break: break-word;
}
.cat-alert svg {
    flex-shrink: 0;
}
.cat-alert-success {
    background: #ECFDF5;
    border: 1px solid #A7F3D0;
    color: #059669;
}
.cat-alert-error {
    background: #FEF2F2;
    border: 1px solid #FECACA;
    color: #DC2626;
}

/* Search & Filter Bar */
.cat-filter-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    padding: 14px 18px;
    margin-bottom: 20px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
}
.cat-filter-form {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    align-items: center;
}
.cat-search-box {
    flex: 1;
    min-width: 240px;
    position: relative;
    display: flex;
    align-items: center;
}
.cat-search-icon {
    position: absolute;
    left: 12px;
    pointer-events: none;
    flex-shrink: 0;
}
.cat-search-input {
    width: 100%;
    height: 40px;
    padding: 0 36px 0 36px;
    background: #FFFFFF;
    border: 1.5px solid #CBD5E1;
    border-radius: 9px;
    color: #0F172A;
    font-size: 13.5px;
    outline: none;
    transition: all 0.15s ease;
    box-sizing: border-box;
}
.cat-search-input:focus {
    border-color: #F97316;
    box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.15);
}
.cat-search-clear {
    position: absolute;
    right: 11px;
    width: 19px;
    height: 19px;
    border-radius: 50%;
    background: #E2E8F0;
    color: #64748B;
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    line-height: 1;
    cursor: pointer;
    transition: all 0.12s ease;
    padding: 0;
}
.cat-search-clear:hover {
    background: #CBD5E1;
    color: #0F172A;
}
.cat-search-spinner {
    position: absolute;
    right: 34px;
    width: 13px;
    height: 13px;
    border: 2px solid #FFEDD5;
    border-top-color: #EA580C;
    border-radius: 50%;
    animation: catSpin 0.6s linear infinite;
}
@keyframes catSpin {
    to { transform: rotate(360deg); }
}

.cat-select-box {
    width: 220px;
    position: relative;
    display: flex;
    align-items: center;
}
.cat-filter-select {
    width: 100%;
    height: 40px;
    padding: 0 34px 0 13px;
    background-color: #FFFFFF;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%2364748B' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
    background-size: 13px 13px;
    border: 1.5px solid #CBD5E1;
    border-radius: 9px;
    color: #1E293B;
    font-size: 13px;
    font-weight: 550;
    outline: none;
    cursor: pointer;
    appearance: none;
    -webkit-appearance: none;
    transition: all 0.18s cubic-bezier(0.16, 1, 0.3, 1);
    box-sizing: border-box;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
}

.cat-filter-select:hover {
    border-color: #94A3B8;
    background-color: #F8FAFC;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%230F172A' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    box-shadow: 0 2px 5px rgba(15, 23, 42, 0.05);
}

.cat-filter-select:focus {
    border-color: #F97316;
    background-color: #FFFFFF;
    box-shadow: 0 0 0 3.5px rgba(249, 115, 22, 0.16);
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%23EA580C' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
}

/* Active Filtering State */
.cat-filter-select.filter-active,
.cat-filter-select:has(option:checked:not([value=""])) {
    border-color: #FDBA74 !important;
    background-color: #FFF7ED !important;
    color: #C2410C !important;
    font-weight: 700 !important;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%23EA580C' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E") !important;
    box-shadow: 0 1px 3px rgba(234, 88, 12, 0.12) !important;
}

.cat-filter-select.filter-active:hover,
.cat-filter-select:has(option:checked:not([value=""])):hover {
    border-color: #FB923C !important;
    background-color: #FFEDD5 !important;
    box-shadow: 0 2px 6px rgba(234, 88, 12, 0.18) !important;
}

.cat-filter-select option {
    font-weight: 500;
    color: #0F172A;
    background-color: #FFFFFF;
    padding: 8px 12px;
}
.cat-filter-select option:checked {
    font-weight: 700;
    color: #EA580C;
    background-color: #FFF7ED;
}
.cat-btn-reset {
    height: 40px;
    padding: 0 16px;
    background: #FFFFFF;
    border: 1.5px solid #CBD5E1;
    border-radius: 9px;
    color: #334155;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    transition: all 0.15s ease;
    box-sizing: border-box;
    cursor: pointer;
    white-space: nowrap;
}
.cat-btn-reset:hover {
    background: #F8FAFC;
    border-color: #94A3B8;
    color: #0F172A;
}

/* Data Table Container */
.cat-data-container {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    transition: opacity 0.15s ease;
}

/* Desktop & Tablet Table */
.cat-table-responsive {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}
.cat-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
    font-size: 13px;
    min-width: 680px;
}
.cat-table thead tr {
    background: #F8FAFC;
    border-bottom: 1px solid #E2E8F0;
    color: #475569;
    font-size: 11.5px;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    font-weight: 700;
}
.cat-table th {
    padding: 14px 20px;
}
.cat-table th.col-products,
.cat-table th.col-homepage {
    text-align: center;
}
.cat-table th.col-actions {
    text-align: right;
}
.cat-table tbody tr {
    border-bottom: 1px solid #F1F5F9;
    transition: background 0.15s ease;
}
.cat-table tbody tr:hover {
    background: #F8FAFC;
}
.cat-table tbody tr:last-child {
    border-bottom: none;
}
.cat-table td {
    padding: 14px 20px;
    vertical-align: middle;
}
.cat-table td.col-products,
.cat-table td.col-homepage {
    text-align: center;
}
.cat-table td.col-actions {
    text-align: right;
}

/* Category Column Flex */
.cat-info-flex {
    display: flex;
    align-items: center;
    gap: 12px;
}
.cat-icon-box {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    background: #F8FAFC;
    border: 1.5px solid #E2E8F0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
    overflow: hidden;
    padding: 4px;
    box-sizing: border-box;
}
.cat-icon-img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}
.cat-icon-fallback {
    font-size: 18px;
    line-height: 1;
}
.cat-text-wrap {
    min-width: 0;
}
.cat-name-link {
    font-weight: 700;
    color: #0F172A;
    font-size: 14px;
    line-height: 1.3;
}
.cat-desc-text {
    font-size: 12px;
    color: #64748B;
    max-width: 280px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    margin-top: 2px;
}

/* Slug Pill */
.slug-pill {
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
    font-size: 12px;
    color: #475569;
    font-weight: 600;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    padding: 2.5px 8px;
    border-radius: 6px;
    display: inline-block;
}

/* Products Count Badge */
.product-count-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 28px;
    padding: 3px 10px;
    border-radius: 9999px;
    background: #F1F5F9;
    color: #0F172A;
    font-weight: 700;
    font-size: 13px;
    border: 1px solid #E2E8F0;
}

/* Homepage Status Pill */
.status-pill {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    font-size: 11.5px;
    font-weight: 700;
    padding: 4px 13px;
    border-radius: 9999px;
    line-height: 1.2;
    white-space: nowrap;
}
.status-pill.status-featured {
    background: #ECFDF5;
    color: #047857;
    border: 1px solid #A7F3D0;
}
.status-pill.status-unfeatured {
    background: #F1F5F9;
    color: #64748B;
    border: 1px solid #E2E8F0;
}

/* Action Buttons */
.actions-group {
    display: inline-flex;
    align-items: center;
    gap: 7px;
}
.btn-act {
    width: 34px;
    height: 34px;
    padding: 0;
    border-radius: 8px;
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
    box-sizing: border-box;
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

/* Empty State Card */
.empty-state-card {
    padding: 60px 20px;
    text-align: center;
}
.empty-layout {
    display: flex;
    flex-direction: column;
    align-items: center;
    max-width: 380px;
    margin: 0 auto;
}
.empty-icon-circle {
    width: 60px;
    height: 60px;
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
    margin: 0 0 6px;
}
.empty-subtext {
    font-size: 13px;
    color: #64748B;
    line-height: 1.5;
    margin: 0;
}
.btn-clear-table-filters {
    background: #FFFFFF;
    border: 1px solid #CBD5E1;
    color: #334155;
    padding: 8px 16px;
    border-radius: 8px;
    font-size: 12.5px;
    font-weight: 600;
    text-decoration: none;
    transition: background 0.15s;
    margin-top: 14px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.btn-clear-table-filters:hover {
    background: #F8FAFC;
    color: #0F172A;
}

/* Mobile Category Cards View (Hidden on Desktop & Tablet) */
.cat-mobile-cards {
    display: none;
}
.cat-mobile-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 14px 16px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
    transition: all 0.15s ease;
}
.cat-mobile-card:hover {
    border-color: #CBD5E1;
}
.cat-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}
.cat-card-left {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
    flex: 1;
}
.cat-card-title-col {
    min-width: 0;
    flex: 1;
}
.cat-card-title {
    font-size: 15px;
    font-weight: 800;
    color: #0F172A;
    line-height: 1.3;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    margin-bottom: 2px;
}
.cat-card-desc {
    font-size: 12.5px;
    color: #64748B;
    line-height: 1.45;
    margin-top: 8px;
    word-break: break-word;
}
.cat-card-meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 12px;
    padding-top: 10px;
    border-top: 1px solid #F1F5F9;
}
.cat-meta-products {
    font-size: 12px;
    color: #475569;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

/* ========================================================
   RESPONSIVE BREAKPOINTS (TABLET & MOBILE)
   ======================================================== */

/* Tablet & iPad Screens (<= 1024px) */
@media (max-width: 1024px) {
    .cat-page-container {
        padding-bottom: 40px;
    }
    .cat-page-header {
        margin-bottom: 20px;
    }
    .cat-table th,
    .cat-table td {
        padding: 12px 14px;
    }
    .cat-desc-text {
        max-width: 200px;
    }
}

/* Medium Tablets & Large Phones (<= 900px) */
@media (max-width: 900px) {
    .cat-select-box {
        width: 180px;
    }
}

/* Mobile & Phablet Breakpoint (<= 768px) */
@media (max-width: 768px) {
    .cat-page-container {
        padding-bottom: 32px;
    }

    /* Stack header */
    .cat-page-header {
        flex-direction: column;
        align-items: stretch;
        gap: 14px;
        margin-bottom: 16px;
    }
    .cat-header-actions {
        width: 100%;
    }
    .btn-create-category {
        width: 100%;
        justify-content: center;
        min-height: 44px;
        font-size: 13.5px;
        border-radius: 10px;
    }

    /* Filter Form Stack */
    .cat-filter-card {
        padding: 12px 14px;
        border-radius: 12px;
        margin-bottom: 16px;
    }
    .cat-filter-form {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        width: 100%;
    }
    .cat-search-box {
        grid-column: 1 / -1;
        width: 100%;
        min-width: 0;
    }
    .cat-search-input {
        height: 42px;
        font-size: 14px;
    }
    .cat-select-box {
        grid-column: 1 / -1;
        width: 100%;
    }
    .cat-filter-select {
        height: 42px;
        font-size: 13.5px;
    }
    .cat-btn-reset {
        grid-column: 1 / -1;
        width: 100%;
        height: 40px;
        justify-content: center;
    }

    /* Switch from table view to sleek mobile card view */
    .cat-table-responsive {
        display: none !important;
    }
    .cat-mobile-cards {
        display: flex !important;
        flex-direction: column;
        gap: 12px;
        padding: 12px;
    }
    .cat-data-container {
        background: transparent;
        border: none;
        box-shadow: none;
    }
    .empty-state-card {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 14px;
        padding: 44px 16px;
    }
}

/* Small Smartphone Screen Breakpoint (<= 480px) */
@media (max-width: 480px) {
    .cat-page-title {
        font-size: 19px;
    }
    .cat-page-subtitle {
        font-size: 12px;
    }
    .cat-count-pill {
        font-size: 11px;
        padding: 2px 8px;
    }
    .cat-card-header {
        align-items: flex-start;
    }
    .cat-card-title {
        font-size: 14.5px;
    }
    .slug-pill {
        font-size: 11px;
    }
    .cat-card-meta {
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
    }
    .status-pill {
        font-size: 11px;
        padding: 3.5px 10px;
    }
    .btn-act {
        width: 36px;
        height: 36px;
    }
}
</style>

<script>
(function() {
    var form = document.getElementById('categories-filter-form');
    if (!form) return;

    var input = document.getElementById('category-search-input');
    var clearBtn = document.getElementById('category-search-clear');
    var spinner = document.getElementById('category-search-spinner');
    var select = document.getElementById('category-featured-select');
    var resetBtn = document.getElementById('btn-reset-categories');
    var tableContainer = document.getElementById('categories-table-container');
    var countBadge = document.getElementById('categories-total-count');

    var timer = null;
    var abortCtrl = null;

    function updateClearBtn() {
        if (clearBtn && input) {
            clearBtn.style.display = input.value.trim().length > 0 ? 'flex' : 'none';
        }
    }

    function performLiveFilter(targetUrl) {
        if (!targetUrl) {
            var params = new URLSearchParams(new FormData(form));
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

        if (spinner) spinner.style.display = 'inline-block';
        if (tableContainer) tableContainer.style.opacity = '0.55';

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

            var newTable = doc.getElementById('categories-table-container');
            if (newTable && tableContainer) {
                tableContainer.innerHTML = newTable.innerHTML;
            }

            var newCount = doc.getElementById('categories-total-count');
            if (newCount && countBadge) {
                countBadge.innerHTML = newCount.innerHTML;
            }

            var hasActive = false;
            var fd = new FormData(form);
            for (var val of fd.values()) {
                if (val && val.trim()) { hasActive = true; break; }
            }
            if (resetBtn) resetBtn.style.display = hasActive ? 'inline-flex' : 'none';

            window.history.replaceState({}, '', targetUrl);
        })
        .catch(function(err) {
            if (err.name !== 'AbortError') console.error('Filter error:', err);
        })
        .finally(function() {
            if (spinner) spinner.style.display = 'none';
            if (tableContainer) tableContainer.style.opacity = '1';
        });
    }

    // Prevent default form submit from reloading the page
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        e.stopPropagation();
        if (timer) clearTimeout(timer);
        performLiveFilter();
    });

    if (input) {
        input.addEventListener('input', function() {
            updateClearBtn();
            if (timer) clearTimeout(timer);
            timer = setTimeout(function() {
                performLiveFilter();
            }, 260);
        });

        input.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                e.stopPropagation();
                if (timer) clearTimeout(timer);
                performLiveFilter();
            }
        });
    }

    if (select) {
        select.addEventListener('change', function(e) {
            if (e) {
                e.preventDefault();
                e.stopPropagation();
            }
            select.classList.toggle('filter-active', Boolean(select.value));
            if (timer) clearTimeout(timer);
            performLiveFilter();
        });
    }

    if (clearBtn) {
        clearBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            if (input) {
                input.value = '';
                input.focus();
                updateClearBtn();
                performLiveFilter();
            }
        });
    }

    if (resetBtn) {
        resetBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            form.reset();
            if (input) input.value = '';
            if (select) {
                select.selectedIndex = 0;
                select.classList.remove('filter-active');
            }
            updateClearBtn();
            performLiveFilter(window.location.pathname);
        });
    }

    // Intercept clicks on clear filters in empty state
    if (tableContainer) {
        tableContainer.addEventListener('click', function(e) {
            var clearLink = e.target.closest('#btn-clear-cat-filters');
            if (clearLink) {
                e.preventDefault();
                form.reset();
                if (input) input.value = '';
                if (select) select.selectedIndex = 0;
                updateClearBtn();
                performLiveFilter(window.location.pathname);
            }
        });
    }
})();
</script>
