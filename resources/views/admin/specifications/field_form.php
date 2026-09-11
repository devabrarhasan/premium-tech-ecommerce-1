<div style="max-width: 760px; margin: 0 auto;">
    <!-- Breadcrumbs & Header -->
    <div style="margin-bottom: 24px;">
        <div style="font-size: 12px; color: var(--admin-muted); margin-bottom: 6px;">
            <a href="/admin/dashboard" style="color: var(--admin-muted); text-decoration: none;">Dashboard</a>
            <span style="margin: 0 4px;">/</span>
            <a href="/admin/specifications" style="color: var(--admin-muted); text-decoration: none;">Specifications</a>
            <span style="margin: 0 4px;">/</span>
            <span style="color: #FFF;"><?= $mode === 'create' ? 'Add Field' : 'Edit Field' ?></span>
        </div>
        <h1 style="font-size: 22px; font-weight: 700; color: #FFF;">
            <?= $mode === 'create' ? 'Create Specification Field' : 'Edit Specification Field: ' . \App\Core\View::e($field->name) ?>
        </h1>
        <?php if ($targetGroup): ?>
            <p style="font-size: 13px; color: #60A5FA; margin-top: 4px;">
                Adding into group: <strong><?= \App\Core\View::e($targetGroup->name) ?></strong>
            </p>
        <?php endif; ?>
    </div>

    <!-- Flash Alerts -->
    <?php if ($flashError = \App\Core\Session::getFlash('error')): ?>
        <div style="background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.3); color: #F87171; padding: 12px 16px; border-radius: 8px; font-size: 13px; margin-bottom: 24px; display: flex; align-items: center; gap: 8px;">
            <span>⚠️</span> <?= \App\Core\View::e($flashError) ?>
        </div>
    <?php endif; ?>

    <?php
        $formAction = $mode === 'create' 
            ? '/admin/specifications/groups/' . ($targetGroup->id ?? '') . '/fields'
            : '/admin/specifications/fields/' . $field->id;
    ?>

    <form action="<?= $formAction ?>" method="POST">
        <?= csrf_field() ?>

        <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 28px;">
            <!-- Group Selection (only if not preset) -->
            <?php if (!$targetGroup): ?>
                <div style="margin-bottom: 20px;">
                    <label for="group_id" style="display: block; font-size: 13px; font-weight: 500; color: #C9D1D9; margin-bottom: 6px;">
                        Specification Group <span style="color: #EF4444;">*</span>
                    </label>
                    <select 
                        id="group_id" 
                        name="group_id" 
                        required 
                        style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 14px; outline: none;"
                    >
                        <?php foreach ($allGroups as $grp): ?>
                            <option value="<?= $grp->id ?>" <?= ($field && (int)$field->group_id === (int)$grp->id) ? 'selected' : '' ?>>
                                <?= \App\Core\View::e($grp->name) ?> (<?= !empty($grp->category_name) ? \App\Core\View::e($grp->category_name) : 'Global' ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php else: ?>
                <input type="hidden" name="group_id" value="<?= $targetGroup->id ?>">
            <?php endif; ?>

            <div style="margin-bottom: 20px;">
                <label for="name" style="display: block; font-size: 13px; font-weight: 500; color: #C9D1D9; margin-bottom: 6px;">
                    Field Name <span style="color: #EF4444;">*</span>
                </label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    value="<?= \App\Core\View::e($field->name ?? '') ?>" 
                    placeholder="e.g. CPU Model, RAM Capacity, Refresh Rate, Battery Size" 
                    required 
                    autofocus
                    style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 14px; outline: none;"
                >
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 20px;">
                <div>
                    <label for="field_type" style="display: block; font-size: 13px; font-weight: 500; color: #C9D1D9; margin-bottom: 6px;">
                        Data Type <span style="color: #EF4444;">*</span>
                    </label>
                    <select 
                        id="field_type" 
                        name="field_type" 
                        required 
                        onchange="toggleOptionsInput(this.value)"
                        style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 14px; outline: none;"
                    >
                        <?php $currentType = $field->field_type ?? 'text'; ?>
                        <option value="text" <?= $currentType === 'text' ? 'selected' : '' ?>>Text (e.g. "Intel Core i9-14900HX")</option>
                        <option value="number" <?= $currentType === 'number' ? 'selected' : '' ?>>Number (e.g. 16, 144, 5000)</option>
                        <option value="select" <?= $currentType === 'select' ? 'selected' : '' ?>>Select / Dropdown (Predefined options)</option>
                        <option value="boolean" <?= $currentType === 'boolean' ? 'selected' : '' ?>>Boolean / Yes-No (e.g. Backlit Keyboard)</option>
                    </select>
                </div>

                <div>
                    <label for="unit" style="display: block; font-size: 13px; font-weight: 500; color: #C9D1D9; margin-bottom: 6px;">
                        Unit of Measurement
                    </label>
                    <input 
                        type="text" 
                        id="unit" 
                        name="unit" 
                        value="<?= \App\Core\View::e($field->unit ?? '') ?>" 
                        placeholder="e.g. GB, GHz, Hz, Inch, W, mAh" 
                        style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 14px; outline: none;"
                    >
                </div>
            </div>

            <!-- Predefined Options (for select type) -->
            <div id="options-container" style="margin-bottom: 20px; <?= ($field && $field->field_type === 'select') ? '' : 'display: none;' ?>">
                <label for="options" style="display: block; font-size: 13px; font-weight: 500; color: #C9D1D9; margin-bottom: 6px;">
                    Select Options (Comma-separated)
                </label>
                <input 
                    type="text" 
                    id="options" 
                    name="options" 
                    value="<?= \App\Core\View::e($field->options ?? '') ?>" 
                    placeholder="8GB, 16GB, 32GB, 64GB" 
                    style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 14px; outline: none;"
                >
                <span style="font-size: 11px; color: var(--admin-muted); margin-top: 4px; display: block;">Enter available choices separated by commas.</span>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 28px; align-items: center;">
                <div>
                    <label for="sort_order" style="display: block; font-size: 13px; font-weight: 500; color: #C9D1D9; margin-bottom: 6px;">
                        Sort Order
                    </label>
                    <input 
                        type="number" 
                        id="sort_order" 
                        name="sort_order" 
                        value="<?= (int) ($field->sort_order ?? 0) ?>" 
                        style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 14px; outline: none;"
                    >
                </div>

                <div style="padding-top: 24px;">
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                        <input 
                            type="checkbox" 
                            name="is_filterable" 
                            value="1" 
                            <?= (!isset($field) || !empty($field->is_filterable)) ? 'checked' : '' ?>
                            style="width: 16px; height: 16px; accent-color: var(--admin-accent);"
                        >
                        <span style="font-size: 13px; color: #FFF; font-weight: 500;">Filterable in Storefront Search</span>
                    </label>
                </div>
            </div>

            <div style="display: flex; gap: 12px; border-top: 1px solid var(--admin-border); padding-top: 20px;">
                <button type="submit" style="background: var(--admin-accent); color: #FFF; padding: 10px 24px; border-radius: 8px; font-size: 13px; font-weight: 600; border: none; cursor: pointer; transition: background 0.15s;">
                    <?= $mode === 'create' ? 'Save Field' : 'Update Field' ?>
                </button>
                <a href="/admin/specifications" style="background: transparent; border: 1px solid var(--admin-border); color: var(--admin-muted); padding: 10px 20px; border-radius: 8px; font-size: 13px; text-decoration: none; display: inline-block;">
                    Cancel
                </a>
            </div>
        </div>
    </form>
</div>

<script>
    function toggleOptionsInput(val) {
        const container = document.getElementById('options-container');
        if (val === 'select') {
            container.style.display = 'block';
        } else {
            container.style.display = 'none';
        }
    }
</script>
