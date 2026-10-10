<div style="max-width: 1100px; margin: 0 auto; padding-bottom: 60px; width: 100%;">
    <!-- Page Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <a href="/admin/categories" style="background: #FFFFFF; border: 1px solid #CBD5E1; color: #334155; width: 38px; height: 38px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; font-size: 15px; transition: all 0.15s ease; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);" onmouseover="this.style.background='#F1F5F9'; this.style.borderColor='#94A3B8';" onmouseout="this.style.background='#FFFFFF'; this.style.borderColor='#CBD5E1';">
                &larr;
            </a>
            <div>
                <h1 style="font-size: 22px; font-weight: 800; color: #0F172A; letter-spacing: -0.02em; margin-bottom: 3px;">
                    <?= $mode === 'create' ? 'Add New Category' : 'Edit Category: ' . \App\Core\View::e($category->name) ?>
                </h1>
                <p style="font-size: 13px; color: #64748B; margin: 0;">Configure category name, online icon, and homepage featured status</p>
            </div>
        </div>
        <div style="display: flex; gap: 10px; align-items: center;">
            <a href="/admin/categories" style="background: #FFFFFF; border: 1px solid #CBD5E1; color: #334155; padding: 9px 18px; border-radius: 8px; font-size: 13px; text-decoration: none; font-weight: 600; transition: all 0.15s;" onmouseover="this.style.background='#F8FAFC'; this.style.borderColor='#94A3B8';" onmouseout="this.style.background='#FFFFFF'; this.style.borderColor='#CBD5E1';">
                Cancel
            </a>
            <button type="submit" form="category-form" style="background: #2563EB; background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); color: #FFFFFF; border: none; padding: 9px 22px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; transition: all 0.15s ease; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);" onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 6px 16px rgba(37, 99, 235, 0.35)';" onmouseout="this.style.transform='none'; this.style.boxShadow='0 4px 12px rgba(37, 99, 235, 0.25)';">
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

    <form id="category-form" action="<?= $mode === 'create' ? '/admin/categories' : '/admin/categories/' . $category->id ?>" method="POST">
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
                    onfocus="this.style.borderColor='#2563EB'; this.style.boxShadow='0 0 0 3px rgba(37, 99, 235, 0.1)';"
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
                            onfocus="this.style.borderColor='#2563EB'; this.style.boxShadow='0 0 0 3px rgba(37, 99, 235, 0.1)';"
                            onblur="this.style.borderColor='#CBD5E1'; this.style.boxShadow='none';"
                        >
                        <div id="url-convert-notice" style="display: none; margin-top: 6px; font-size: 12px; color: #16A34A; font-weight: 600;">
                            ✓ Flaticon URL automatically converted to direct image link!
                        </div>
                        <span style="font-size: 12px; color: #64748B; margin-top: 6px; display: block; line-height: 1.5;">
                            💡 <strong>পদ্ধতি:</strong> যেকোনো অনলাইন আইকনের (যেমন Flaticon) ওপর <strong>Right Click &rarr; "Copy image address"</strong> দিয়ে পেস্ট করুন। এছাড়াও Flaticon এর পেজ লিংক পেস্ট করলেও সিস্টেম স্বয়ংক্রিয়ভাবে ডিরেক্ট ইমেজ লিংকে কনভার্ট করে নিবে।
                        </span>
                    </div>
                </div>
            </div>

            <!-- 3. Show on Homepage Featured Categories Section (Toggle Card) -->
            <div style="background: #F8FAFC !important; border: 1.5px solid #CBD5E1 !important; border-radius: 14px; padding: 18px 22px; margin-bottom: 28px; transition: all 0.2s;" onmouseover="this.style.borderColor='#93C5FD'; this.style.background='#F0F9FF';" onmouseout="this.style.borderColor='#CBD5E1'; this.style.background='#F8FAFC';">
                <label style="display: flex; align-items: center; justify-content: space-between; cursor: pointer; gap: 16px; user-select: none;">
                    <div style="display: flex; align-items: flex-start; gap: 12px;">
                        <span style="width: 32px; height: 32px; border-radius: 8px; background: #FEF3C7; color: #D97706; display: inline-flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0; margin-top: 1px;">⭐</span>
                        <div>
                            <div style="font-size: 14.5px; font-weight: 700; color: #0F172A !important; margin-bottom: 3px;">
                                Show on Homepage "Featured Categories" Section
                            </div>
                            <p style="font-size: 12.5px; color: #475569 !important; margin: 0; line-height: 1.45;">
                                When enabled, this category and its icon will appear directly in the Featured Categories showcase on the website's homepage.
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
                            style="width: 22px; height: 22px; cursor: pointer; accent-color: #2563EB; border-radius: 6px;"
                        >
                    </div>
                </label>
            </div>

            <!-- Bottom Action Buttons -->
            <div style="display: flex; justify-content: flex-end; gap: 12px; border-top: 1px solid #F1F5F9; padding-top: 20px;">
                <a href="/admin/categories" style="background: #FFFFFF; border: 1px solid #CBD5E1; color: #334155; padding: 10px 22px; border-radius: 8px; font-size: 13.5px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; transition: all 0.15s;" onmouseover="this.style.background='#F8FAFC'; this.style.borderColor='#94A3B8';" onmouseout="this.style.background='#FFFFFF'; this.style.borderColor='#CBD5E1';">
                    Cancel
                </a>
                <button type="submit" style="background: #2563EB; background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); color: #FFFFFF; border: none; padding: 10px 24px; border-radius: 8px; font-size: 13.5px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.15s ease; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);" onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 6px 16px rgba(37, 99, 235, 0.35)';" onmouseout="this.style.transform='none'; this.style.boxShadow='0 4px 12px rgba(37, 99, 235, 0.25)';">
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
</script>
