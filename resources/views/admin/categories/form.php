<div class="cat-form-container">
    <!-- Page Header -->
    <div class="cat-form-header">
        <div class="cat-header-title-wrap">
            <a href="<?= url('/admin/categories') ?>" class="btn-back-category" onclick="event.preventDefault(); handleCategoryFormLeave('<?= url('/admin/categories') ?>');" title="Back to Categories" aria-label="Back to Categories">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
            </a>
            <div class="cat-title-text-group">
                <div class="cat-title-inline">
                    <h1 class="cat-form-title">
                        <?= $mode === 'create' ? 'Add New Category' : 'Edit Category: ' . \App\Core\View::e($category->name) ?>
                    </h1>
                    <span id="top-dirty-status-badge" class="cat-dirty-badge" style="display: none;">
                        <span class="cat-dirty-dot"></span>
                        Unsaved Changes
                    </span>
                </div>
                <p class="cat-form-subtitle">Configure category name, online icon, and homepage featured status</p>
            </div>
        </div>
        <div class="cat-form-header-actions">
            <button type="button" class="btn-cancel-category cat-btn-cancel" onclick="handleCategoryFormLeave('<?= url('/admin/categories') ?>')">
                Close / Cancel
            </button>
            <button type="submit" form="category-form" class="cat-btn-submit">
                <?= $mode === 'create' ? 'Save Category' : 'Update Category' ?>
            </button>
        </div>
    </div>

    <!-- Flash Alerts -->
    <?php if ($flashError = \App\Core\Session::getFlash('error')): ?>
        <div class="cat-alert cat-alert-error" style="margin-bottom: 24px;">
            <span>⚠️</span> <?= \App\Core\View::e($flashError) ?>
        </div>
    <?php endif; ?>

    <form id="category-form" action="<?= $mode === 'create' ? url('/admin/categories') : url('/admin/categories/' . $category->id) ?>" method="POST">
        <?= csrf_field() ?>
        <input type="hidden" name="status" value="<?= \App\Core\View::e($category->status ?? 'active') ?>">
        <input type="hidden" name="sort_order" value="<?= (int) ($category->sort_order ?? 0) ?>">

        <div class="cat-form-card">
            
            <!-- 1. Category Name -->
            <div class="cat-form-group">
                <label for="name" class="cat-form-label">
                    Category Name <span style="color: #EF4444;">*</span>
                </label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    value="<?= \App\Core\View::e($category->name ?? '') ?>" 
                    placeholder="e.g. Laptops, Smartphones, Smart Watches" 
                    required 
                    autofocus
                    class="cat-form-input"
                >
            </div>

            <!-- 2. Category Icon (Online URL) with Live Preview -->
            <div class="cat-form-group">
                <label for="image" class="cat-form-label">
                    Category Icon (Online Image URL)
                </label>
                <div class="cat-icon-input-row">
                    <!-- Live Icon Preview Box -->
                    <div id="icon-preview-box" class="cat-icon-preview-box">
                        <img id="icon-preview-img" src="<?= \App\Core\View::e($category->image ?? '') ?>" alt="" style="width: 100%; height: 100%; object-fit: contain; padding: 6px; <?= empty($category->image) ? 'display: none;' : '' ?>">
                        <span id="icon-preview-empty" style="font-size: 22px; color: #94A3B8; <?= !empty($category->image) ? 'display: none;' : '' ?>">📁</span>
                    </div>

                    <div class="cat-icon-input-wrap">
                        <input 
                            type="text" 
                            id="image" 
                            name="image" 
                            value="<?= \App\Core\View::e($category->image ?? '') ?>" 
                            placeholder="Paste icon image address (e.g. https://cdn-icons-png.flaticon.com/... or /assets/...)" 
                            class="cat-form-input"
                        >
                        <div id="url-convert-notice" style="display: none; margin-top: 6px; font-size: 12px; color: #16A34A; font-weight: 600;">
                            ✓ Flaticon URL automatically converted to direct image link!
                        </div>
                        <span class="cat-input-hint">
                            💡 <strong>Tip:</strong> Right-click on any online icon (such as Flaticon) &rarr; <strong>"Copy image address"</strong> and paste here. Pasting a standard Flaticon page link will also automatically convert into a direct image link.
                        </span>
                    </div>
                </div>
            </div>

            <!-- 3. Show on Homepage Featured Categories Section (Toggle Card) -->
            <div class="cat-featured-toggle-card">
                <label class="cat-toggle-label">
                    <div class="cat-toggle-content">
                        <span class="cat-toggle-star">⭐</span>
                        <div>
                            <div class="cat-toggle-title">
                                Show on Homepage "Shop by Category" Section
                            </div>
                            <p class="cat-toggle-desc">
                                When enabled, this category and its icon will appear directly in the Shop by Category showcase on the website's homepage.
                            </p>
                        </div>
                    </div>
                    <div class="cat-toggle-check-wrap">
                        <input 
                            type="checkbox" 
                            id="is_featured"
                            name="is_featured" 
                            value="1" 
                            <?= (!empty($category->is_featured)) ? 'checked' : '' ?>
                            class="cat-toggle-checkbox"
                        >
                    </div>
                </label>
            </div>

            <!-- Bottom Action Buttons -->
            <div class="cat-form-bottom-actions">
                <button type="button" class="btn-cancel-category cat-btn-cancel" onclick="handleCategoryFormLeave('<?= url('/admin/categories') ?>')">
                    Cancel
                </button>
                <button type="submit" class="cat-btn-submit">
                    <?= $mode === 'create' ? 'Save Category' : 'Update Category' ?>
                </button>
            </div>

        </div>
    </form>
</div>

<style>
/* ========================================================
   CATEGORY FORM STYLES & RESPONSIVE ARCHITECTURE
   ======================================================== */
.cat-form-container {
    max-width: 960px;
    margin: 0 auto;
    padding-bottom: 60px;
    width: 100%;
    box-sizing: border-box;
}

.cat-form-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
    flex-wrap: wrap;
    gap: 16px;
}
.cat-header-title-wrap {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
}
.btn-back-category {
    background: #FFFFFF;
    border: 1px solid #CBD5E1;
    color: #334155;
    width: 38px;
    height: 38px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    font-size: 15px;
    transition: all 0.15s ease;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);
    flex-shrink: 0;
}
.btn-back-category:hover {
    background: #F1F5F9;
    border-color: #94A3B8;
}
.cat-title-text-group {
    min-width: 0;
}
.cat-title-inline {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 3px;
    flex-wrap: wrap;
}
.cat-form-title {
    font-size: 22px;
    font-weight: 800;
    color: #0F172A;
    letter-spacing: -0.02em;
    margin: 0;
    line-height: 1.25;
}
.cat-dirty-badge {
    padding: 3px 10px;
    border-radius: 9999px;
    background: #FFFBEB;
    color: #D97706;
    font-size: 11.5px;
    font-weight: 700;
    border: 1px solid #FDE68A;
    align-items: center;
    gap: 5px;
    line-height: 1.2;
}
.cat-dirty-dot {
    display: inline-block;
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #F59E0B;
}
.cat-form-subtitle {
    font-size: 13px;
    color: #64748B;
    margin: 0;
    line-height: 1.45;
}

.cat-form-header-actions {
    display: flex;
    gap: 10px;
    align-items: center;
}
.cat-btn-cancel {
    background: #FFFFFF;
    border: 1px solid #CBD5E1;
    color: #334155;
    padding: 9px 18px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.15s;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    box-sizing: border-box;
}
.cat-btn-cancel:hover {
    background: #F8FAFC;
    border-color: #94A3B8;
}
.cat-btn-submit {
    background: #F97316;
    background: linear-gradient(135deg, #F97316 0%, #EA580C 100%);
    color: #FFFFFF;
    border: none;
    padding: 9px 22px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.15s ease;
    box-shadow: 0 4px 12px rgba(249, 115, 22, 0.25);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    box-sizing: border-box;
}
.cat-btn-submit:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(249, 115, 22, 0.35);
}

.cat-form-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 16px;
    padding: 36px 36px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    box-sizing: border-box;
}
.cat-form-group {
    margin-bottom: 26px;
}
.cat-form-label {
    display: block;
    font-size: 13.5px;
    font-weight: 700;
    color: #0F172A;
    margin-bottom: 8px;
}
.cat-form-input {
    width: 100%;
    padding: 12px 16px;
    background: #FFFFFF;
    border: 1.5px solid #CBD5E1;
    border-radius: 10px;
    color: #0F172A;
    font-size: 14px;
    outline: none;
    transition: all 0.2s ease;
    box-sizing: border-box;
}
.cat-form-input:focus {
    border-color: #F97316;
    box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.15);
}

.cat-icon-input-row {
    display: flex;
    gap: 14px;
    align-items: center;
}
.cat-icon-preview-box {
    width: 54px;
    height: 54px;
    border-radius: 12px;
    background: #F8FAFC;
    border: 1.5px dashed #CBD5E1;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    overflow: hidden;
    position: relative;
    box-sizing: border-box;
}
.cat-icon-input-wrap {
    flex: 1;
    min-width: 0;
}
.cat-input-hint {
    font-size: 12px;
    color: #64748B;
    margin-top: 6px;
    display: block;
    line-height: 1.5;
}

.cat-featured-toggle-card {
    background: #F8FAFC !important;
    border: 1.5px solid #CBD5E1 !important;
    border-radius: 14px;
    padding: 18px 22px;
    margin-bottom: 28px;
    transition: all 0.2s ease;
    box-sizing: border-box;
}
.cat-featured-toggle-card:hover {
    border-color: #FDBA74 !important;
    background: #FFF7ED !important;
}
.cat-toggle-label {
    display: flex;
    align-items: center;
    justify-content: space-between;
    cursor: pointer;
    gap: 16px;
    user-select: none;
    width: 100%;
}
.cat-toggle-content {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    min-width: 0;
    flex: 1;
}
.cat-toggle-star {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background: #FEF3C7;
    color: #D97706;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
    margin-top: 1px;
}
.cat-toggle-title {
    font-size: 14.5px;
    font-weight: 700;
    color: #0F172A !important;
    margin-bottom: 3px;
    line-height: 1.35;
}
.cat-toggle-desc {
    font-size: 12.5px;
    color: #475569 !important;
    margin: 0;
    line-height: 1.45;
}
.cat-toggle-check-wrap {
    position: relative;
    flex-shrink: 0;
}
.cat-toggle-checkbox {
    width: 22px;
    height: 22px;
    cursor: pointer;
    accent-color: #EA580C;
    border-radius: 6px;
}

.cat-form-bottom-actions {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    border-top: 1px solid #F1F5F9;
    padding-top: 20px;
}

/* ========================================================
   RESPONSIVE FORM BREAKPOINTS
   ======================================================== */
@media (max-width: 1024px) {
    .cat-form-container {
        padding-bottom: 40px;
    }
    .cat-form-card {
        padding: 28px 24px;
    }
}

@media (max-width: 768px) {
    .cat-form-container {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        overflow-x: hidden !important;
        box-sizing: border-box !important;
        padding-bottom: 32px;
    }
    .cat-form-header {
        flex-direction: column;
        align-items: stretch;
        gap: 14px;
        margin-bottom: 18px;
    }
    .cat-header-title-wrap {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .cat-form-title {
        font-size: clamp(18px, 4.5vw, 21px);
        word-break: break-word;
    }
    .cat-form-header-actions {
        width: 100%;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }
    .cat-form-header-actions button,
    .cat-form-header-actions a {
        width: 100%;
        justify-content: center;
        min-height: 44px;
        font-size: 13.5px;
        border-radius: 9px;
    }
    .cat-form-card {
        padding: 20px 16px;
        border-radius: 14px;
        box-sizing: border-box !important;
        width: 100% !important;
        max-width: 100% !important;
    }
    .cat-form-bottom-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }
    .cat-form-bottom-actions button {
        width: 100%;
        justify-content: center;
        min-height: 44px;
        font-size: 13.5px;
    }
}

@media (max-width: 480px) {
    .cat-form-container {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        overflow-x: hidden !important;
        padding-bottom: 24px;
    }
    .btn-back-category {
        width: 36px;
        height: 36px;
        font-size: 16px;
        flex-shrink: 0;
    }
    .cat-form-title {
        font-size: 18px !important;
    }
    .cat-form-subtitle {
        font-size: 12px;
    }
    .cat-dirty-badge {
        font-size: 10.5px;
        padding: 2px 7px;
    }
    .cat-form-card {
        padding: 18px 14px !important;
        border-radius: 12px;
    }
    .cat-form-group {
        margin-bottom: 18px;
    }
    .cat-form-label {
        font-size: 13px;
        margin-bottom: 6px;
    }
    .cat-form-input {
        font-size: 16px !important; /* iOS auto-zoom prevention */
        height: 44px;
        padding: 0 14px;
        border-radius: 9px;
    }
    .cat-icon-input-row {
        display: flex;
        flex-direction: row;
        align-items: flex-start;
        gap: 10px;
    }
    .cat-icon-preview-box {
        width: 46px;
        height: 46px;
        border-radius: 10px;
        flex-shrink: 0;
        margin-top: 1px;
    }
    .cat-icon-input-wrap {
        flex: 1;
        min-width: 0;
        width: 100%;
    }
    .cat-input-hint {
        font-size: 11.5px;
        line-height: 1.45;
        margin-top: 6px;
    }
    .cat-featured-toggle-card {
        padding: 14px 14px;
        border-radius: 12px;
        margin-bottom: 22px;
    }
    .cat-toggle-label {
        gap: 10px;
    }
    .cat-toggle-content {
        gap: 10px;
    }
    .cat-toggle-star {
        width: 30px;
        height: 30px;
        font-size: 14px;
        border-radius: 7px;
    }
    .cat-toggle-title {
        font-size: 13.5px;
        line-height: 1.35;
    }
    .cat-toggle-desc {
        font-size: 11.5px;
        line-height: 1.4;
    }
    .cat-toggle-checkbox {
        width: 20px;
        height: 20px;
    }
    .cat-form-header-actions,
    .cat-form-bottom-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }
    .cat-form-header-actions button,
    .cat-form-bottom-actions button {
        min-height: 42px;
        padding: 8px 12px;
        font-size: 13px;
    }
}
</style>

<script>
    // Live Icon Preview & Smart URL Normalizer
    const imageInput = document.getElementById('image');
    const previewImg = document.getElementById('icon-preview-img');
    const previewEmpty = document.getElementById('icon-preview-empty');
    const convertNotice = document.getElementById('url-convert-notice');

    function normalizeFlaticonUrl(raw) {
        let url = (raw || '').trim();
        if (!url) return '';
        const match = url.match(/flaticon\.com\/(?:[a-z-]+\/)?(?:free-icon|premium-icon)\/[a-zA-Z0-9_-]+_(\d+)/i);
        if (match && match[1]) {
            const iconId = match[1];
            const folder = Math.floor(parseInt(iconId, 10) / 1000);
            return `https://cdn-icons-png.flaticon.com/512/${folder}/${iconId}.png`;
        }
        return url;
    }

    function updateIconPreview() {
        if (!imageInput) return;
        const rawUrl = imageInput.value.trim();
        const convertedUrl = normalizeFlaticonUrl(rawUrl);

        if (convertedUrl !== rawUrl && rawUrl !== '') {
            imageInput.value = convertedUrl;
            if (convertNotice) convertNotice.style.display = 'block';
        } else if (convertNotice) {
            convertNotice.style.display = 'none';
        }

        let displayUrl = convertedUrl;
        if (displayUrl.startsWith('/') && window.TechStoreBaseUrl) {
            displayUrl = window.TechStoreBaseUrl.replace(/\/$/, '') + displayUrl;
        }

        if (displayUrl) {
            previewImg.src = displayUrl;
            previewImg.style.display = 'block';
            previewEmpty.style.display = 'none';
            previewImg.onerror = function() {
                previewImg.style.display = 'none';
                previewEmpty.textContent = '⚠️';
                previewEmpty.title = 'Unable to load image from this URL. Please verify the URL points directly to an image.';
                previewEmpty.style.display = 'block';
            };
            previewImg.onload = function() {
                previewEmpty.style.display = 'none';
                previewImg.style.display = 'block';
            };
        } else {
            previewImg.src = '';
            previewImg.style.display = 'none';
            previewEmpty.textContent = '📁';
            previewEmpty.title = 'No icon specified';
            previewEmpty.style.display = 'block';
        }
    }

    if (imageInput) {
        imageInput.addEventListener('input', updateIconPreview);
        imageInput.addEventListener('change', updateIconPreview);
        imageInput.addEventListener('paste', () => {
            setTimeout(updateIconPreview, 50);
        });
        if (imageInput.value.trim()) {
            updateIconPreview();
        }
    }

    // ----------------------------------------------------
    // Unsaved Changes Tracking & Confirmation Modal Protection
    // ----------------------------------------------------
    var isCategoryFormSubmitting = false;
    var initialCategorySnapshot = null;
    var isCategoryEditMode = <?= $mode === 'edit' ? 'true' : 'false' ?>;
    var categoriesBaseUrl = '<?= url('/admin/categories') ?>';

    function serializeCategoryFormState() {
        var form = document.getElementById('category-form');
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

    function isCategoryFormDirty() {
        if (typeof isCategoryFormSubmitting !== 'undefined' && isCategoryFormSubmitting) return false;
        if (!initialCategorySnapshot) return false;
        return serializeCategoryFormState() !== initialCategorySnapshot;
    }

    function updateCategoryDirtyBadge() {
        if (!initialCategorySnapshot) return;
        var topBadge = document.getElementById('top-dirty-status-badge');
        var dirty = isCategoryFormDirty();
        if (topBadge) topBadge.style.display = dirty ? 'inline-flex' : 'none';
    }

    function handleCategoryFormLeave(targetUrl) {
        var destination = targetUrl || categoriesBaseUrl;
        if (!isCategoryFormDirty()) {
            isCategoryFormSubmitting = true;
            window.location.href = destination;
            return;
        }

        var title = isCategoryEditMode ? 'Unsaved Changes Detected' : 'Discard New Category?';
        var message = isCategoryEditMode
            ? 'You have unsaved changes to this category! If you close or leave without clicking "Update Category", all your edited data will not be saved and will be lost. (Update na kore close korle apnar edited data haray jabe).\n\nAre you sure you want to discard your changes?'
            : 'You have entered category details! If you close or leave without clicking "Save Category", all entered data will not be saved and will be lost. (Save Category na kore close korle data haray jabe).\n\nAre you sure you want to discard this category?';
        var confirmBtnText = isCategoryEditMode ? 'Yes, Discard Changes' : 'Yes, Discard & Close';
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
                    isCategoryFormSubmitting = true;
                    window.location.href = destination;
                }
            });
        } else {
            if (confirm(message)) {
                isCategoryFormSubmitting = true;
                window.location.href = destination;
            }
        }
    }
    window.handleCategoryFormLeave = handleCategoryFormLeave;

    document.addEventListener('DOMContentLoaded', function() {
        // Initial snapshot
        setTimeout(function() {
            initialCategorySnapshot = serializeCategoryFormState();
            updateCategoryDirtyBadge();
        }, 100);

        // Monitor inputs
        document.addEventListener('input', function(e) {
            if (e.target && e.target.closest('#category-form')) {
                updateCategoryDirtyBadge();
            }
        });
        document.addEventListener('change', function(e) {
            if (e.target && e.target.closest('#category-form')) {
                updateCategoryDirtyBadge();
            }
        });

        // Form submit
        var catForm = document.getElementById('category-form');
        if (catForm) {
            catForm.addEventListener('submit', function() {
                isCategoryFormSubmitting = true;
            });
        }

        // Intercept navigation links
        document.addEventListener('click', function(e) {
            if (isCategoryFormSubmitting) return;

            var link = e.target.closest('a');
            if (!link) return;

            var href = link.getAttribute('href');
            if (!href || href === '#' || href.startsWith('javascript:')) return;
            if (link.target === '_blank') return;
            if (link.classList.contains('btn-cancel-category') || link.classList.contains('btn-back-category')) {
                return;
            }

            if (isCategoryFormDirty()) {
                e.preventDefault();
                e.stopPropagation();
                handleCategoryFormLeave(link.href);
            }
        }, true);

        // Browser history protection
        try {
            history.pushState({ page: 'category_form' }, '', location.href);
            window.addEventListener('popstate', function() {
                if (isCategoryFormDirty() && !isCategoryFormSubmitting) {
                    history.pushState({ page: 'category_form' }, '', location.href);
                    handleCategoryFormLeave(categoriesBaseUrl);
                }
            });
        } catch(err) {}

        // Tab close / reload
        window.addEventListener('beforeunload', function(e) {
            if (isCategoryFormDirty() && !isCategoryFormSubmitting) {
                e.preventDefault();
                e.returnValue = '';
                return '';
            }
        });
    });
</script>
