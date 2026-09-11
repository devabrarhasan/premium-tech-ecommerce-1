<div style="max-width: 1100px; margin: 0 auto;">
    <!-- Breadcrumbs & Header -->
    <div style="margin-bottom: 24px;">
        <div style="font-size: 12px; color: var(--admin-muted); margin-bottom: 6px;">
            <a href="/admin/dashboard" style="color: var(--admin-muted); text-decoration: none;">Dashboard</a>
            <span style="margin: 0 4px;">/</span>
            <a href="/admin/brands" style="color: var(--admin-muted); text-decoration: none;">Brands</a>
            <span style="margin: 0 4px;">/</span>
            <span style="color: #FFF;"><?= $mode === 'create' ? 'Add Brand' : 'Edit Brand' ?></span>
        </div>
        <h1 style="font-size: 22px; font-weight: 700; color: #FFF;">
            <?= $mode === 'create' ? 'Create New Brand' : 'Edit Brand: ' . \App\Core\View::e($brand->name) ?>
        </h1>
    </div>

    <!-- Flash Alerts -->
    <?php if ($flashError = \App\Core\Session::getFlash('error')): ?>
        <div style="background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.3); color: #F87171; padding: 12px 16px; border-radius: 8px; font-size: 13px; margin-bottom: 24px; display: flex; align-items: center; gap: 8px;">
            <span>⚠️</span> <?= \App\Core\View::e($flashError) ?>
        </div>
    <?php endif; ?>

    <form action="<?= $mode === 'create' ? '/admin/brands' : '/admin/brands/' . $brand->id ?>" method="POST">
        <?= csrf_field() ?>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px; align-items: start;">
            <!-- Left Column: Primary Details -->
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <!-- Basic Information Card -->
                <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 24px;">
                    <h2 style="font-size: 15px; font-weight: 600; color: #FFF; margin-bottom: 18px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">
                        Brand Information
                    </h2>

                    <div style="margin-bottom: 18px;">
                        <label for="name" style="display: block; font-size: 13px; font-weight: 500; color: #C9D1D9; margin-bottom: 6px;">
                            Brand Name <span style="color: #EF4444;">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            value="<?= \App\Core\View::e($brand->name ?? '') ?>" 
                            placeholder="e.g. Apple, ASUS, Logitech" 
                            required 
                            style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 14px; outline: none;"
                        >
                    </div>

                    <div style="margin-bottom: 18px;">
                        <label for="slug" style="display: block; font-size: 13px; font-weight: 500; color: #C9D1D9; margin-bottom: 6px;">
                            URL Slug
                        </label>
                        <div style="display: flex; align-items: center;">
                            <span style="background: #0E1117; border: 1px solid var(--admin-border); border-right: none; padding: 10px 12px; color: var(--admin-muted); font-size: 13px; border-radius: 8px 0 0 8px;">/</span>
                            <input 
                                type="text" 
                                id="slug" 
                                name="slug" 
                                value="<?= \App\Core\View::e($brand->slug ?? '') ?>" 
                                placeholder="apple" 
                                style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 0 8px 8px 0; color: #FFF; font-size: 14px; outline: none; font-family: monospace;"
                            >
                        </div>
                        <span style="font-size: 11px; color: var(--admin-muted); margin-top: 4px; display: block;">Leave blank to auto-generate from brand name.</span>
                    </div>

                    <div style="margin-bottom: 18px;">
                        <label for="website" style="display: block; font-size: 13px; font-weight: 500; color: #C9D1D9; margin-bottom: 6px;">
                            Official Website
                        </label>
                        <input 
                            type="url" 
                            id="website" 
                            name="website" 
                            value="<?= \App\Core\View::e($brand->website ?? '') ?>" 
                            placeholder="https://www.apple.com" 
                            style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px; outline: none;"
                        >
                    </div>

                    <div>
                        <label for="description" style="display: block; font-size: 13px; font-weight: 500; color: #C9D1D9; margin-bottom: 6px;">
                            Brand Story / Description
                        </label>
                        <textarea 
                            id="description" 
                            name="description" 
                            rows="4" 
                            placeholder="Brief description about the manufacturer or brand..."
                            style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px; outline: none; resize: vertical;"
                        ><?= \App\Core\View::e($brand->description ?? '') ?></textarea>
                    </div>
                </div>

                <!-- Brand Logo Card -->
                <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 24px;">
                    <h2 style="font-size: 15px; font-weight: 600; color: #FFF; margin-bottom: 18px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">
                        Brand Identity &amp; Logo
                    </h2>

                    <div>
                        <label for="logo" style="display: block; font-size: 13px; font-weight: 500; color: #C9D1D9; margin-bottom: 6px;">
                            Logo Image URL / Path
                        </label>
                        <input 
                            type="text" 
                            id="logo" 
                            name="logo" 
                            value="<?= \App\Core\View::e($brand->logo ?? '') ?>" 
                            placeholder="/assets/images/brands/apple.svg or https://..." 
                            style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px; outline: none;"
                        >
                        <span style="font-size: 11px; color: var(--admin-muted); margin-top: 4px; display: block;">High resolution SVG or PNG on transparent background recommended.</span>
                    </div>
                </div>

                <!-- SEO Card -->
                <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 24px;">
                    <h2 style="font-size: 15px; font-weight: 600; color: #FFF; margin-bottom: 18px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">
                        Search Engine Optimization (SEO)
                    </h2>

                    <div style="margin-bottom: 18px;">
                        <label for="meta_title" style="display: block; font-size: 13px; font-weight: 500; color: #C9D1D9; margin-bottom: 6px;">
                            SEO Meta Title
                        </label>
                        <input 
                            type="text" 
                            id="meta_title" 
                            name="meta_title" 
                            value="<?= \App\Core\View::e($brand->meta_title ?? '') ?>" 
                            placeholder="Official Apple Products &amp; Accessories | TechStore" 
                            style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px; outline: none;"
                        >
                    </div>

                    <div>
                        <label for="meta_description" style="display: block; font-size: 13px; font-weight: 500; color: #C9D1D9; margin-bottom: 6px;">
                            SEO Meta Description
                        </label>
                        <textarea 
                            id="meta_description" 
                            name="meta_description" 
                            rows="3" 
                            placeholder="Browse genuine Apple devices, MacBooks, and accessories with official warranty..."
                            style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px; outline: none; resize: vertical;"
                        ><?= \App\Core\View::e($brand->meta_description ?? '') ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Right Column: Settings & Publishing -->
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <!-- Status & Visibility Card -->
                <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 24px;">
                    <h2 style="font-size: 15px; font-weight: 600; color: #FFF; margin-bottom: 18px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">
                        Publishing Status
                    </h2>

                    <div style="margin-bottom: 18px;">
                        <label for="status" style="display: block; font-size: 13px; font-weight: 500; color: #C9D1D9; margin-bottom: 6px;">
                            Visibility Status
                        </label>
                        <select 
                            id="status" 
                            name="status" 
                            style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px; outline: none;"
                        >
                            <option value="active" <?= ($brand && $brand->status === 'inactive') ? '' : 'selected' ?>>Active (Visible in Filters &amp; Brands Page)</option>
                            <option value="inactive" <?= ($brand && $brand->status === 'inactive') ? 'selected' : '' ?>>Inactive (Hidden)</option>
                        </select>
                    </div>

                    <div style="margin-bottom: 18px;">
                        <label for="sort_order" style="display: block; font-size: 13px; font-weight: 500; color: #C9D1D9; margin-bottom: 6px;">
                            Display Order (Sort)
                        </label>
                        <input 
                            type="number" 
                            id="sort_order" 
                            name="sort_order" 
                            value="<?= (int) ($brand->sort_order ?? 0) ?>" 
                            style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px; outline: none;"
                        >
                        <span style="font-size: 11px; color: var(--admin-muted); margin-top: 4px; display: block;">Lower number appears first (0, 1, 2...).</span>
                    </div>

                    <div style="margin-bottom: 24px; padding-top: 6px;">
                        <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                            <input 
                                type="checkbox" 
                                name="is_featured" 
                                value="1" 
                                <?= (!empty($brand->is_featured)) ? 'checked' : '' ?>
                                style="width: 16px; height: 16px; accent-color: var(--admin-accent);"
                            >
                            <span style="font-size: 13px; color: #FFF; font-weight: 500;">Feature on Homepage</span>
                        </label>
                        <span style="font-size: 11px; color: var(--admin-muted); margin-left: 26px; display: block;">Highlights brand logo in the top brand marquee/slider.</span>
                    </div>

                    <!-- Actions -->
                    <div style="display: flex; flex-direction: column; gap: 10px; border-top: 1px solid var(--admin-border); padding-top: 18px;">
                        <button type="submit" style="width: 100%; background: var(--admin-accent); color: #FFF; padding: 11px; border-radius: 8px; font-size: 13px; font-weight: 600; border: none; cursor: pointer; transition: background 0.15s;">
                            <?= $mode === 'create' ? 'Save Brand' : 'Update Brand' ?>
                        </button>
                        <a href="/admin/brands" style="width: 100%; text-align: center; background: transparent; border: 1px solid var(--admin-border); color: var(--admin-muted); padding: 9px; border-radius: 8px; font-size: 13px; text-decoration: none; display: block;">
                            Cancel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    // Auto-generate slug from name if slug hasn't been manually changed
    const nameInput = document.getElementById('name');
    const slugInput = document.getElementById('slug');
    let isSlugManual = <?= $mode === 'edit' ? 'true' : 'false' ?>;

    slugInput.addEventListener('input', () => {
        isSlugManual = slugInput.value.trim() !== '';
    });

    nameInput.addEventListener('input', () => {
        if (!isSlugManual) {
            slugInput.value = nameInput.value
                .toLowerCase()
                .trim()
                .replace(/[^\w\s-]/g, '')
                .replace(/[\s_-]+/g, '-')
                .replace(/^-+|-+$/g, '');
        }
    });
</script>
