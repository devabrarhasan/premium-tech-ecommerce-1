<div style="max-width: 1400px; margin: 0 auto;">
    <!-- Page Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <div>
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 4px;">
                <h1 style="font-size: 22px; font-weight: 700; color: #FFF;">Dynamic Specifications</h1>
                <span style="background: rgba(37, 99, 235, 0.15); color: #60A5FA; border: 1px solid rgba(37, 99, 235, 0.3); font-size: 12px; font-weight: 600; padding: 2px 8px; border-radius: 9999px;">
                    <?= count($groups) ?> groups
                </span>
            </div>
            <p style="font-size: 13px; color: var(--admin-muted);">Manage category-specific specification attributes (Processors, RAM, Display, GPU, etc.)</p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="/admin/specifications/groups/create<?= $selectedCategoryId ? '?category_id=' . $selectedCategoryId : '' ?>" style="background: var(--admin-accent); color: #FFF; padding: 9px 18px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; transition: background 0.15s;">
                <span>+</span> Add Group
            </a>
        </div>
    </div>

    <!-- Flash Alerts -->
    <?php if ($flashSuccess = \App\Core\Session::getFlash('success')): ?>
        <div style="background: rgba(16, 185, 129, 0.12); border: 1px solid rgba(16, 185, 129, 0.3); color: #34D399; padding: 12px 16px; border-radius: 8px; font-size: 13px; margin-bottom: 20px; display: flex; align-items: center; gap: 8px;">
            <span>✓</span> <?= \App\Core\View::e($flashSuccess) ?>
        </div>
    <?php endif; ?>

    <?php if ($flashError = \App\Core\Session::getFlash('error')): ?>
        <div style="background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.3); color: #F87171; padding: 12px 16px; border-radius: 8px; font-size: 13px; margin-bottom: 20px; display: flex; align-items: center; gap: 8px;">
            <span>⚠️</span> <?= \App\Core\View::e($flashError) ?>
        </div>
    <?php endif; ?>

    <!-- Category Filter Bar -->
    <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 16px; margin-bottom: 24px;">
        <form method="GET" action="/admin/specifications" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
            <label style="font-size: 13px; color: var(--admin-muted); font-weight: 500;">Filter by Category:</label>
            <div style="width: 240px;">
                <select name="category_id" onchange="this.form.submit()" style="width: 100%; padding: 8px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 6px; color: #FFF; font-size: 13px;">
                    <option value="">All Groups &amp; Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat->id ?>" <?= ($selectedCategoryId === (int)$cat->id) ? 'selected' : '' ?>>
                            <?= \App\Core\View::e($cat->name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php if ($selectedCategoryId !== null): ?>
                <a href="/admin/specifications" style="color: var(--admin-muted); font-size: 13px; text-decoration: none; padding: 8px 6px;">Reset Filter</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Specification Groups Cards Tree -->
    <?php if (empty($groups)): ?>
        <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 48px; text-align: center; color: var(--admin-muted);">
            <div style="font-size: 32px; margin-bottom: 8px;">⚙️</div>
            <div style="font-size: 14px; font-weight: 500; color: #FFF; margin-bottom: 4px;">No Specification Groups Found</div>
            <div style="font-size: 12px; margin-bottom: 16px;">Create your first specification group (e.g. "Processor &amp; Chipset", "Display", "Memory &amp; Storage")</div>
            <a href="/admin/specifications/groups/create" style="display: inline-block; background: var(--admin-accent); color: #FFF; padding: 7px 16px; border-radius: 6px; font-size: 12px; text-decoration: none; font-weight: 600;">+ Add Group</a>
        </div>
    <?php else: ?>
        <div style="display: flex; flex-direction: column; gap: 20px;">
            <?php foreach ($groups as $group): ?>
                <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; overflow: hidden;">
                    <!-- Group Header -->
                    <div style="background: #0E1117; padding: 16px 20px; border-bottom: 1px solid var(--admin-border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <span style="font-size: 18px;">📁</span>
                            <div>
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <strong style="color: #FFF; font-size: 15px;"><?= \App\Core\View::e($group['name']) ?></strong>
                                    <?php if (!empty($group['category_name'])): ?>
                                        <span style="font-size: 11px; background: rgba(37, 99, 235, 0.15); color: #60A5FA; border: 1px solid rgba(37, 99, 235, 0.3); padding: 2px 8px; border-radius: 4px; font-weight: 600;">
                                            <?= \App\Core\View::e($group['category_name']) ?>
                                        </span>
                                    <?php else: ?>
                                        <span style="font-size: 11px; background: rgba(16, 185, 129, 0.15); color: #10B981; border: 1px solid rgba(16, 185, 129, 0.3); padding: 2px 8px; border-radius: 4px; font-weight: 600;">
                                            Global (All Categories)
                                        </span>
                                    <?php endif; ?>
                                    <span style="font-size: 11px; color: var(--admin-muted);">Order: <?= (int)$group['sort_order'] ?></span>
                                </div>
                            </div>
                        </div>

                        <div style="display: flex; align-items: center; gap: 8px;">
                            <a href="/admin/specifications/groups/<?= $group['id'] ?>/fields/create" style="background: rgba(37, 99, 235, 0.2); color: #60A5FA; border: 1px solid rgba(37, 99, 235, 0.4); padding: 5px 12px; border-radius: 6px; font-size: 12px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 4px;">
                                <span>+</span> Add Field
                            </a>
                            <a href="/admin/specifications/groups/<?= $group['id'] ?>/edit" style="background: #0E1117; border: 1px solid var(--admin-border); color: #C9D1D9; padding: 5px 10px; border-radius: 6px; font-size: 12px; text-decoration: none;">
                                Edit Group
                            </a>
                            <form action="/admin/specifications/groups/<?= $group['id'] ?>/delete" method="POST" style="display: inline-block; margin: 0;" onsubmit="return confirm('Are you sure you want to delete this group? All nested fields will be deleted.');">
                                <?= csrf_field() ?>
                                <button type="submit" style="background: #0E1117; border: 1px solid var(--admin-border); color: var(--admin-muted); padding: 5px 10px; border-radius: 6px; font-size: 12px; cursor: pointer; transition: color 0.15s;" onmouseover="this.style.color='#EF4444'" onmouseout="this.style.color='var(--admin-muted)'">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Fields Table -->
                    <?php if (empty($group['fields'])): ?>
                        <div style="padding: 24px; text-align: center; color: var(--admin-muted); font-size: 13px;">
                            No specification fields defined in this group yet. 
                            <a href="/admin/specifications/groups/<?= $group['id'] ?>/fields/create" style="color: #60A5FA; text-decoration: none; margin-left: 4px;">+ Add first field</a>
                        </div>
                    <?php else: ?>
                        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
                            <thead>
                                <tr style="background: rgba(255, 255, 255, 0.01); border-bottom: 1px solid rgba(255, 255, 255, 0.04); color: var(--admin-muted); font-size: 11px; text-transform: uppercase;">
                                    <th style="padding: 10px 20px;">Field Name</th>
                                    <th style="padding: 10px 16px;">Type</th>
                                    <th style="padding: 10px 16px;">Unit</th>
                                    <th style="padding: 10px 16px;">Options / Preset Values</th>
                                    <th style="padding: 10px 16px; text-align: center;">Filterable</th>
                                    <th style="padding: 10px 16px; text-align: center;">Sort</th>
                                    <th style="padding: 10px 20px; text-align: right;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($group['fields'] as $field): ?>
                                    <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.03);">
                                        <td style="padding: 12px 20px; font-weight: 600; color: #FFF;">
                                            <?= \App\Core\View::e($field->name) ?>
                                        </td>
                                        <td style="padding: 12px 16px;">
                                            <?php
                                                $badgeStyle = match($field->field_type) {
                                                    'number' => 'background: rgba(168, 85, 247, 0.15); color: #C084FC; border: 1px solid rgba(168, 85, 247, 0.3);',
                                                    'select' => 'background: rgba(16, 185, 129, 0.15); color: #34D399; border: 1px solid rgba(16, 185, 129, 0.3);',
                                                    'boolean' => 'background: rgba(245, 158, 11, 0.15); color: #FBBF24; border: 1px solid rgba(245, 158, 11, 0.3);',
                                                    default => 'background: rgba(37, 99, 235, 0.15); color: #60A5FA; border: 1px solid rgba(37, 99, 235, 0.3);',
                                                };
                                            ?>
                                            <span style="font-size: 11px; padding: 2px 7px; border-radius: 4px; font-weight: 600; text-transform: uppercase; <?= $badgeStyle ?>">
                                                <?= \App\Core\View::e($field->field_type) ?>
                                            </span>
                                        </td>
                                        <td style="padding: 12px 16px; color: var(--admin-muted); font-size: 12px;">
                                            <?= !empty($field->unit) ? \App\Core\View::e($field->unit) : '&mdash;' ?>
                                        </td>
                                        <td style="padding: 12px 16px; color: var(--admin-muted); font-size: 12px; max-width: 250px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                            <?php if (!empty($field->options)): ?>
                                                <code style="background: #0E1117; padding: 2px 6px; border-radius: 4px; font-size: 11px; color: #C9D1D9;">
                                                    <?= \App\Core\View::e($field->options) ?>
                                                </code>
                                            <?php else: ?>
                                                <span>&mdash;</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="padding: 12px 16px; text-align: center;">
                                            <?php if ($field->isFilterable()): ?>
                                                <span style="color: #10B981; font-size: 12px;" title="Filterable in Storefront Search">✓ Yes</span>
                                            <?php else: ?>
                                                <span style="color: var(--admin-muted); font-size: 12px;">No</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="padding: 12px 16px; text-align: center; color: var(--admin-muted); font-size: 12px;">
                                            <?= (int) $field->sort_order ?>
                                        </td>
                                        <td style="padding: 12px 20px; text-align: right;">
                                            <div style="display: inline-flex; gap: 6px;">
                                                <a href="/admin/specifications/fields/<?= $field->id ?>/edit" style="background: #0E1117; border: 1px solid var(--admin-border); color: #C9D1D9; padding: 4px 8px; border-radius: 4px; font-size: 11px; text-decoration: none;">
                                                    Edit
                                                </a>
                                                <form action="/admin/specifications/fields/<?= $field->id ?>/delete" method="POST" style="display: inline-block; margin: 0;" onsubmit="return confirm('Are you sure you want to delete field \'<?= \App\Core\View::e($field->name) ?>\'?');">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" style="background: #0E1117; border: 1px solid var(--admin-border); color: var(--admin-muted); padding: 4px 8px; border-radius: 4px; font-size: 11px; cursor: pointer;" onmouseover="this.style.color='#EF4444'" onmouseout="this.style.color='var(--admin-muted)'">
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
