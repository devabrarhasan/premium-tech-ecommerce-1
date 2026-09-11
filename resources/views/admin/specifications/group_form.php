<div style="max-width: 720px; margin: 0 auto;">
    <!-- Breadcrumbs & Header -->
    <div style="margin-bottom: 24px;">
        <div style="font-size: 12px; color: var(--admin-muted); margin-bottom: 6px;">
            <a href="/admin/dashboard" style="color: var(--admin-muted); text-decoration: none;">Dashboard</a>
            <span style="margin: 0 4px;">/</span>
            <a href="/admin/specifications" style="color: var(--admin-muted); text-decoration: none;">Specifications</a>
            <span style="margin: 0 4px;">/</span>
            <span style="color: #FFF;"><?= $mode === 'create' ? 'Add Group' : 'Edit Group' ?></span>
        </div>
        <h1 style="font-size: 22px; font-weight: 700; color: #FFF;">
            <?= $mode === 'create' ? 'Create Specification Group' : 'Edit Specification Group: ' . \App\Core\View::e($group->name) ?>
        </h1>
    </div>

    <!-- Flash Alerts -->
    <?php if ($flashError = \App\Core\Session::getFlash('error')): ?>
        <div style="background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.3); color: #F87171; padding: 12px 16px; border-radius: 8px; font-size: 13px; margin-bottom: 24px; display: flex; align-items: center; gap: 8px;">
            <span>⚠️</span> <?= \App\Core\View::e($flashError) ?>
        </div>
    <?php endif; ?>

    <form action="<?= $mode === 'create' ? '/admin/specifications/groups' : '/admin/specifications/groups/' . $group->id ?>" method="POST">
        <?= csrf_field() ?>

        <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 28px;">
            <div style="margin-bottom: 20px;">
                <label for="name" style="display: block; font-size: 13px; font-weight: 500; color: #C9D1D9; margin-bottom: 6px;">
                    Group Name <span style="color: #EF4444;">*</span>
                </label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    value="<?= \App\Core\View::e($group->name ?? '') ?>" 
                    placeholder="e.g. Processor &amp; Chipset, Memory &amp; Storage, Display" 
                    required 
                    autofocus
                    style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 14px; outline: none;"
                >
                <span style="font-size: 11px; color: var(--admin-muted); margin-top: 4px; display: block;">Logical cluster name for technical attributes.</span>
            </div>

            <div style="margin-bottom: 20px;">
                <label for="category_id" style="display: block; font-size: 13px; font-weight: 500; color: #C9D1D9; margin-bottom: 6px;">
                    Assigned Category
                </label>
                <select 
                    id="category_id" 
                    name="category_id" 
                    style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 14px; outline: none;"
                >
                    <option value="">Global (Applicable to All Products)</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat->id ?>" <?= ($selectedCatId !== null && (int)$selectedCatId === (int)$cat->id) ? 'selected' : '' ?>>
                            Category: <?= \App\Core\View::e($cat->name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <span style="font-size: 11px; color: var(--admin-muted); margin-top: 4px; display: block;">Link this specification group to a specific category (e.g. Laptops) or leave Global.</span>
            </div>

            <div style="margin-bottom: 28px;">
                <label for="sort_order" style="display: block; font-size: 13px; font-weight: 500; color: #C9D1D9; margin-bottom: 6px;">
                    Sort Order
                </label>
                <input 
                    type="number" 
                    id="sort_order" 
                    name="sort_order" 
                    value="<?= (int) ($group->sort_order ?? 0) ?>" 
                    style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 14px; outline: none;"
                >
                <span style="font-size: 11px; color: var(--admin-muted); margin-top: 4px; display: block;">Lower numbers appear first in the specification table.</span>
            </div>

            <div style="display: flex; gap: 12px; border-top: 1px solid var(--admin-border); padding-top: 20px;">
                <button type="submit" style="background: var(--admin-accent); color: #FFF; padding: 10px 24px; border-radius: 8px; font-size: 13px; font-weight: 600; border: none; cursor: pointer; transition: background 0.15s;">
                    <?= $mode === 'create' ? 'Create Group' : 'Update Group' ?>
                </button>
                <a href="/admin/specifications" style="background: transparent; border: 1px solid var(--admin-border); color: var(--admin-muted); padding: 10px 20px; border-radius: 8px; font-size: 13px; text-decoration: none; display: inline-block;">
                    Cancel
                </a>
            </div>
        </div>
    </form>
</div>
