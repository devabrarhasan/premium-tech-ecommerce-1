<div style="max-width: 1100px; margin: 0 auto; padding-bottom: 60px; width: 100%;">
    <!-- Page Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <a href="<?= url('/admin/categories') ?>" class="btn-back-category" onclick="event.preventDefault(); handleCategoryFormLeave('<?= url('/admin/categories') ?>');" style="background: #FFFFFF; border: 1px solid #CBD5E1; color: #334155; width: 38px; height: 38px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; font-size: 15px; transition: all 0.15s ease; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);" onmouseover="this.style.background='#F1F5F9'; this.style.borderColor='#94A3B8';" onmouseout="this.style.background='#FFFFFF'; this.style.borderColor='#CBD5E1';" title="Back to Categories">
                &larr;
            </a>
            <div>
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 3px;">
                    <h1 style="font-size: 22px; font-weight: 800; color: #0F172A; letter-spacing: -0.02em; margin: 0;">
                        <?= $mode === 'create' ? 'Add New Category' : 'Edit Category: ' . \App\Core\View::e($category->name) ?>
                    </h1>
                    <span id="top-dirty-status-badge" style="display: none; padding: 3px 10px; border-radius: 9999px; background: #FFFBEB; color: #D97706; font-size: 11.5px; font-weight: 700; border: 1px solid #FDE68A; align-items: center; gap: 5px;">
                        <span style="display: inline-block; width: 6px; height: 6px; border-radius: 50%; background: #F59E0B;"></span>
                        Unsaved Changes
                    </span>
                </div>
                <p style="font-size: 13px; color: #64748B; margin: 0;">Configure category name, online icon, and homepage featured status</p>
            </div>
        </div>
        <div style="display: flex; gap: 10px; align-items: center;">
            <button type="button" class="btn-cancel-category" onclick="handleCategoryFormLeave('<?= url('/admin/categories') ?>')" style="background: #FFFFFF; border: 1px solid #CBD5E1; color: #334155; padding: 9px 18px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.15s; display: inline-flex; align-items: center; gap: 6px;" onmouseover="this.style.background='#F8FAFC'; this.style.borderColor='#94A3B8';" onmouseout="this.style.background='#FFFFFF'; this.style.borderColor='#CBD5E1';">
                Close / Cancel
            </button>
            <button type="submit" form="category-form" style="background: #F97316; background: linear-gradient(135deg, #F97316 0%, #EA580C 100%); color: #FFFFFF; border: none; padding: 9px 22px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; transition: all 0.15s ease; box-shadow: 0 4px 12px rgba(249, 115, 22, 0.25);" onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 6px 16px rgba(249, 115, 22, 0.35)';" onmouseout="this.style.transform='none'; this.style.boxShadow='0 4px 12px rgba(249, 115, 22, 0.25)';">
                <?= $mode === 'create' ? 'Save Category' : 'Update Category' ?>
            </button>
        </div>
    </div>

    <!-- Flash Alerts -->
    <?php if ($flashError = \App\Core\Session::getFlash('error')): ?>
        <div style="background: #FEF2F2; border: 1px solid #FECACA; color: #DC2626; padding: 12px 16px; border-radius: 8px; font-size: 13px; margin-bottom: 24px; display: flex; align-items: center; gap: 8px; font-weight: 600;">
            <span>⚠️</span> <?= \App\Core\View::e($flashError) ?>
        </div>
    <?php endif; ?>

    <form id="category-form" action="<?= $mode === 'create' ? url('/admin/categories') : url('/admin/categories/' . $category->id) ?>" method="POST">
        <?= csrf_field() ?>
        <input type="hidden" name="status" value="<?= \App\Core\View::e($category->status ?? 'active') ?>">
        <input type="hidden" name="sort_order" value="<?= (int) ($category->sort_order ?? 0) ?>">

        <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 36px 36px; box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);">
            
            <!-- 1. Category Name -->
            <div style="margin-bottom: 26px;">
                <label for="name" style="display: block; font-size: 13.5px; font-weight: 700; color: #0F172A; margin-bottom: 8px;">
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
                    style="width: 100%; padding: 12px 16px; background: #FFFFFF; border: 1.5px solid #CBD5E1; border-radius: 10px; color: #0F172A; font-size: 14.5px; outline: none; transition: all 0.2s;"
                    onfocus="this.style.borderColor='#F97316'; this.style.boxShadow='0 0 0 3px rgba(249, 115, 22, 0.15)';"
                    onblur="this.style.borderColor='#CBD5E1'; this.style.boxShadow='none';"
                >
            </div>

            <!-- 2. Category Icon (Online URL) with Live Preview -->
            <div style="margin-bottom: 28px;">
                <label for="image" style="display: block; font-size: 13.5px; font-weight: 700; color: #0F172A; margin-bottom: 8px;">
                    Category Icon (Online Image URL)
                </label>
                <div style="display: flex; gap: 14px; align-items: center;">
                    <!-- Live Icon Preview Box -->
                    <div id="icon-preview-box" style="width: 54px; height: 54px; border-radius: 12px; background: #F8FAFC; border: 1.5px dashed #CBD5E1; display: flex; align-items: center; justify-content: center; flex-shrink: 0; overflow: hidden; position: relative;">
                        <img id="icon-preview-img" src="<?= \App\Core\View::e($category->image ?? '') ?>" alt="" style="width: 100%; height: 100%; object-fit: contain; padding: 6px; <?= empty($category->image) ? 'display: none;' : '' ?>">
                        <span id="icon-preview-empty" style="font-size: 22px; color: #94A3B8; <?= !empty($category->image) ? 'display: none;' : '' ?>">📁</span>
                    </div>

                    <div style="flex: 1;">
                        <input 
                            type="text" 
                            id="image" 
                            name="image" 
                            value="<?= \App\Core\View::e($category->image ?? '') ?>" 
                            placeholder="Paste icon image address (e.g. https://cdn-icons-png.flaticon.com/... or /assets/...)" 
                            style="width: 100%; padding: 12px 16px; background: #FFFFFF; border: 1.5px solid #CBD5E1; border-radius: 10px; color: #0F172A; font-size: 13.5px; outline: none; transition: all 0.2s;"
                            onfocus="this.style.borderColor='#F97316'; this.style.boxShadow='0 0 0 3px rgba(249, 115, 22, 0.15)';"
                            onblur="this.style.borderColor='#CBD5E1'; this.style.boxShadow='none';"
                        >
                        <div id="url-convert-notice" style="display: none; margin-top: 6px; font-size: 12px; color: #16A34A; font-weight: 600;">
                            ✓ Flaticon URL automatically converted to direct image link!
                        </div>
                        <span style="font-size: 12px; color: #64748B; margin-top: 6px; display: block; line-height: 1.5;">
                            💡 <strong>Tip:</strong> Right-click on any online icon (such as Flaticon) &rarr; <strong>"Copy image address"</strong> and paste here. Pasting a standard Flaticon page link will also automatically convert into a direct image link.
                        </span>
                    </div>
                </div>
            </div>

            <!-- 3. Show on Homepage Featured Categories Section (Toggle Card) -->
            <div style="background: #F8FAFC !important; border: 1.5px solid #CBD5E1 !important; border-radius: 14px; padding: 18px 22px; margin-bottom: 28px; transition: all 0.2s;" onmouseover="this.style.borderColor='#FDBA74'; this.style.background='#FFF7ED';" onmouseout="this.style.borderColor='#CBD5E1'; this.style.background='#F8FAFC';">
                <label style="display: flex; align-items: center; justify-content: space-between; cursor: pointer; gap: 16px; user-select: none;">
                    <div style="display: flex; align-items: flex-start; gap: 12px;">
                        <span style="width: 32px; height: 32px; border-radius: 8px; background: #FEF3C7; color: #D97706; display: inline-flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0; margin-top: 1px;">⭐</span>
                        <div>
                            <div style="font-size: 14.5px; font-weight: 700; color: #0F172A !important; margin-bottom: 3px;">
                                Show on Homepage "Shop by Category" Section
                            </div>
                            <p style="font-size: 12.5px; color: #475569 !important; margin: 0; line-height: 1.45;">
                                When enabled, this category and its icon will appear directly in the Shop by Category showcase on the website's homepage.
                            </p>
                        </div>
                    </div>
                    <div style="position: relative; flex-shrink: 0;">
                        <input 
                            type="checkbox" 
                            id="is_featured"
                            name="is_featured" 
                            value="1" 
                            <?= (!empty($category->is_featured)) ? 'checked' : '' ?>
                            style="width: 22px; height: 22px; cursor: pointer; accent-color: #EA580C; border-radius: 6px;"
                        >
                    </div>
                </label>
            </div>

            <!-- Bottom Action Buttons -->
            <div style="display: flex; justify-content: flex-end; gap: 12px; border-top: 1px solid #F1F5F9; padding-top: 20px;">
                <button type="button" class="btn-cancel-category" onclick="handleCategoryFormLeave('<?= url('/admin/categories') ?>')" style="background: #FFFFFF; border: 1px solid #CBD5E1; color: #334155; padding: 10px 22px; border-radius: 8px; font-size: 13.5px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.15s;" onmouseover="this.style.background='#F8FAFC'; this.style.borderColor='#94A3B8';" onmouseout="this.style.background='#FFFFFF'; this.style.borderColor='#CBD5E1';">
                    Cancel
                </button>
                <button type="submit" style="background: #F97316; background: linear-gradient(135deg, #F97316 0%, #EA580C 100%); color: #FFFFFF; border: none; padding: 10px 24px; border-radius: 8px; font-size: 13.5px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.15s ease; box-shadow: 0 4px 12px rgba(249, 115, 22, 0.25);" onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 6px 16px rgba(249, 115, 22, 0.35)';" onmouseout="this.style.transform='none'; this.style.boxShadow='0 4px 12px rgba(249, 115, 22, 0.25)';">
                    <?= $mode === 'create' ? 'Save Category' : 'Update Category' ?>
                </button>
            </div>

        </div>
    </form>
</div>

<script>
    // Live Icon Preview & Smart URL Normalizer
    const imageInput = document.getElementById('image');
    const previewImg = document.getElementById('icon-preview-img');
    const previewEmpty = document.getElementById('icon-preview-empty');
    const convertNotice = document.getElementById('url-convert-notice');

    function normalizeFlaticonUrl(raw) {
        let url = (raw || '').trim();
        if (!url) return '';
        // Match: https://www.flaticon.com/free-icon/air-conditioner_1530297?term=ac...
        // or https://www.flaticon.com/premium-icon/..._12345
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
