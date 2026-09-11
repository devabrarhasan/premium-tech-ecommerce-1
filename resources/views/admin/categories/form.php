<div style="max-width: 1100px; margin: 0 auto;">
    <!-- Breadcrumbs & Header -->
    <div style="margin-bottom: 24px;">
        <div style="font-size: 12px; color: var(--admin-muted); margin-bottom: 6px;">
            <a href="/admin/dashboard" style="color: var(--admin-muted); text-decoration: none;">Dashboard</a>
            <span style="margin: 0 4px;">/</span>
            <a href="/admin/categories" style="color: var(--admin-muted); text-decoration: none;">Categories</a>
            <span style="margin: 0 4px;">/</span>
            <span style="color: #FFF;"><?= $mode === 'create' ? 'Add Category' : 'Edit Category' ?></span>
        </div>
        <h1 style="font-size: 22px; font-weight: 700; color: #FFF;">
            <?= $mode === 'create' ? 'Create New Category' : 'Edit Category: ' . \App\Core\View::e($category->name) ?>
        </h1>
    </div>

    <!-- Flash Alerts -->
    <?php if ($flashError = \App\Core\Session::getFlash('error')): ?>
        <div style="background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.3); color: #F87171; padding: 12px 16px; border-radius: 8px; font-size: 13px; margin-bottom: 24px; display: flex; align-items: center; gap: 8px;">
            <span>⚠️</span> <?= \App\Core\View::e($flashError) ?>
        </div>
    <?php endif; ?>

    <form action="<?= $mode === 'create' ? '/admin/categories' : '/admin/categories/' . $category->id ?>" method="POST">
        <?= csrf_field() ?>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px; align-items: start;">
            <!-- Left Column: Primary Details -->
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <!-- Basic Card -->
                <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 24px;">
                    <h2 style="font-size: 15px; font-weight: 600; color: #FFF; margin-bottom: 18px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">
                        Basic Information
                    </h2>

                    <div style="margin-bottom: 18px;">
                        <label for="name" style="display: block; font-size: 13px; font-weight: 500; color: #C9D1D9; margin-bottom: 6px;">
                            Category Name <span style="color: #EF4444;">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            value="<?= \App\Core\View::e($category->name ?? '') ?>" 
                            placeholder="e.g. Laptops &amp; Notebooks" 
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
                                value="<?= \App\Core\View::e($category->slug ?? '') ?>" 
                                placeholder="laptops-notebooks" 
                                style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 0 8px 8px 0; color: #FFF; font-size: 14px; outline: none; font-family: monospace;"
                            >
                        </div>
                        <span style="font-size: 11px; color: var(--admin-muted); margin-top: 4px; display: block;">Leave blank to auto-generate from title. Must be unique.</span>
                    </div>

                    <div style="margin-bottom: 18px;">
                        <label for="parent_id" style="display: block; font-size: 13px; font-weight: 500; color: #C9D1D9; margin-bottom: 6px;">
                            Parent Category (Hierarchy)
                        </label>
                        <select 
                            id="parent_id" 
                            name="parent_id" 
                            style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 14px; outline: none;"
                        >
                            <option value="">None (Top-Level Root Category)</option>
                            <?php foreach ($parents as $parent): ?>
                                <option value="<?= $parent->id ?>" <?= ($category && (int)$category->parent_id === (int)$parent->id) ? 'selected' : '' ?>>
                                    <?= \App\Core\View::e($parent->name) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <span style="font-size: 11px; color: var(--admin-muted); margin-top: 4px; display: block;">Select a parent category to create a subcategory (e.g. Laptops &gt; Ultrabooks).</span>
                    </div>

                    <div>
                        <label for="description" style="display: block; font-size: 13px; font-weight: 500; color: #C9D1D9; margin-bottom: 6px;">
                            Description
                        </label>
                        <textarea 
                            id="description" 
                            name="description" 
                            rows="4" 
                            placeholder="Brief description of this product category..."
                            style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px; outline: none; resize: vertical;"
                        ><?= \App\Core\View::e($category->description ?? '') ?></textarea>
                    </div>
                </div>

                <!-- Media Assets Card -->
                <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 24px;">
                    <h2 style="font-size: 15px; font-weight: 600; color: #FFF; margin-bottom: 18px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">
                        Media &amp; Imagery
                    </h2>

                    <div style="margin-bottom: 18px;">
                        <label for="image" style="display: block; font-size: 13px; font-weight: 500; color: #C9D1D9; margin-bottom: 6px;">
                            Category Icon / Thumbnail URL
                        </label>
                        <input 
                            type="text" 
                            id="image" 
                            name="image" 
                            value="<?= \App\Core\View::e($category->image ?? '') ?>" 
                            placeholder="/assets/images/categories/laptop.png or https://..." 
                            style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px; outline: none;"
                        >
                    </div>

                    <div>
                        <label for="banner" style="display: block; font-size: 13px; font-weight: 500; color: #C9D1D9; margin-bottom: 6px;">
                            Category Banner URL (Catalog Header)
                        </label>
                        <input 
                            type="text" 
                            id="banner" 
                            name="banner" 
                            value="<?= \App\Core\View::e($category->banner ?? '') ?>" 
                            placeholder="/assets/images/banners/laptops-header.jpg or https://..." 
                            style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px; outline: none;"
                        >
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
                            value="<?= \App\Core\View::e($category->meta_title ?? '') ?>" 
                            placeholder="Buy High-Performance Laptops in Bangladesh | TechStore" 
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
                            placeholder="Shop genuine laptops with official warranty and fast home delivery..."
                            style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px; outline: none; resize: vertical;"
                        ><?= \App\Core\View::e($category->meta_description ?? '') ?></textarea>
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
                            <option value="active" <?= ($category && $category->status === 'inactive') ? '' : 'selected' ?>>Active (Visible on Storefront)</option>
                            <option value="inactive" <?= ($category && $category->status === 'inactive') ? 'selected' : '' ?>>Inactive (Hidden)</option>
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
                            value="<?= (int) ($category->sort_order ?? 0) ?>" 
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
                                <?= (!empty($category->is_featured)) ? 'checked' : '' ?>
                                style="width: 16px; height: 16px; accent-color: var(--admin-accent);"
                            >
                            <span style="font-size: 13px; color: #FFF; font-weight: 500;">Feature on Homepage</span>
                        </label>
                        <span style="font-size: 11px; color: var(--admin-muted); margin-left: 26px; display: block;">Displays in the top category grid on the storefront homepage.</span>
                    </div>

                    <!-- Actions -->
                    <div style="display: flex; flex-direction: column; gap: 10px; border-top: 1px solid var(--admin-border); padding-top: 18px;">
                        <button type="submit" style="width: 100%; background: var(--admin-accent); color: #FFF; padding: 11px; border-radius: 8px; font-size: 13px; font-weight: 600; border: none; cursor: pointer; transition: background 0.15s;">
                            <?= $mode === 'create' ? 'Save Category' : 'Update Category' ?>
                        </button>
                        <a href="/admin/categories" style="width: 100%; text-align: center; background: transparent; border: 1px solid var(--admin-border); color: var(--admin-muted); padding: 9px; border-radius: 8px; font-size: 13px; text-decoration: none; display: block;">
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
