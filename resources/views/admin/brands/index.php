<div style="max-width: 1400px; margin: 0 auto;">
    <!-- Page Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <div>
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 4px;">
                <h1 style="font-size: 22px; font-weight: 700; color: #FFF;">Brands</h1>
                <span style="background: rgba(37, 99, 235, 0.15); color: #60A5FA; border: 1px solid rgba(37, 99, 235, 0.3); font-size: 12px; font-weight: 600; padding: 2px 8px; border-radius: 9999px;">
                    <?= count($brands) ?> total
                </span>
            </div>
            <p style="font-size: 13px; color: var(--admin-muted);">Manage verified hardware and tech brands (Apple, ASUS, Dell, Lenovo, etc.)</p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="/admin/brands/create" style="background: var(--admin-accent); color: #FFF; padding: 9px 18px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; transition: background 0.15s;">
                <span>+</span> Add Brand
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

    <!-- Search and Filter Bar -->
    <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 16px; margin-bottom: 20px;">
        <form method="GET" action="/admin/brands" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
            <div style="flex: 1; min-width: 240px;">
                <input 
                    type="text" 
                    name="search" 
                    value="<?= \App\Core\View::e($filters['search'] ?? '') ?>" 
                    placeholder="Search brand by name, slug, or website..." 
                    style="width: 100%; padding: 8px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 6px; color: #FFF; font-size: 13px;"
                >
            </div>
            <div style="width: 140px;">
                <select name="status" style="width: 100%; padding: 8px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 6px; color: #FFF; font-size: 13px;">
                    <option value="">All Status</option>
                    <option value="active" <?= ($filters['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="inactive" <?= ($filters['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>
            <button type="submit" style="background: var(--admin-surface); border: 1px solid var(--admin-border); color: #FFF; padding: 8px 16px; border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer;">
                Filter
            </button>
            <?php if (!empty($filters['search']) || !empty($filters['status'])): ?>
                <a href="/admin/brands" style="color: var(--admin-muted); font-size: 13px; text-decoration: none; padding: 8px 6px;">Reset</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Brands Data Table -->
    <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; overflow: hidden;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
            <thead>
                <tr style="background: #0E1117; border-bottom: 1px solid var(--admin-border); color: var(--admin-muted); font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em;">
                    <th style="padding: 14px 20px;">Brand</th>
                    <th style="padding: 14px 16px;">Slug</th>
                    <th style="padding: 14px 16px;">Official Website</th>
                    <th style="padding: 14px 16px; text-align: center;">Products</th>
                    <th style="padding: 14px 16px; text-align: center;">Sort</th>
                    <th style="padding: 14px 16px; text-align: center;">Status</th>
                    <th style="padding: 14px 20px; text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($brands)): ?>
                    <tr>
                        <td colspan="7" style="padding: 48px; text-align: center; color: var(--admin-muted);">
                            <div style="font-size: 32px; margin-bottom: 8px;">🏷️</div>
                            <div style="font-size: 14px; font-weight: 500; color: #FFF; margin-bottom: 4px;">No Brands Found</div>
                            <div style="font-size: 12px; margin-bottom: 16px;">Add your first brand or refine your search parameters.</div>
                            <a href="/admin/brands/create" style="display: inline-block; background: var(--admin-accent); color: #FFF; padding: 7px 16px; border-radius: 6px; font-size: 12px; text-decoration: none; font-weight: 600;">+ Add Brand</a>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($brands as $brand): ?>
                        <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.03); transition: background 0.1s;" onmouseover="this.style.background='rgba(255, 255, 255, 0.02)'" onmouseout="this.style.background='transparent'">
                            <td style="padding: 14px 20px;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div style="width: 36px; height: 36px; border-radius: 6px; background: #FFF; display: flex; align-items: center; justify-content: center; font-size: 14px; flex-shrink: 0; overflow: hidden; padding: 2px;">
                                        <?php if (!empty($brand->logo)): ?>
                                            <img src="<?= \App\Core\View::e($brand->logo) ?>" alt="<?= \App\Core\View::e($brand->name) ?>" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                        <?php else: ?>
                                            <span style="color: #0E1117; font-weight: 700; font-size: 12px;"><?= strtoupper(substr($brand->name, 0, 2)) ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <div style="font-weight: 600; color: #FFF; font-size: 14px;">
                                            <?= \App\Core\View::e($brand->name) ?>
                                            <?php if ($brand->isFeatured()): ?>
                                                <span style="font-size: 10px; background: rgba(245, 158, 11, 0.15); color: #F59E0B; padding: 1px 6px; border-radius: 4px; margin-left: 6px; font-weight: 600;">★ Featured</span>
                                            <?php endif; ?>
                                        </div>
                                        <?php if (!empty($brand->description)): ?>
                                            <div style="font-size: 12px; color: var(--admin-muted); max-width: 260px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                                <?= \App\Core\View::e($brand->description) ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td style="padding: 14px 16px; font-family: monospace; font-size: 12px; color: #60A5FA;">
                                /<?= \App\Core\View::e($brand->slug) ?>
                            </td>
                            <td style="padding: 14px 16px; font-size: 12px;">
                                <?php if (!empty($brand->website)): ?>
                                    <a href="<?= \App\Core\View::e($brand->website) ?>" target="_blank" rel="noopener noreferrer" style="color: var(--admin-muted); text-decoration: none; display: inline-flex; align-items: center; gap: 4px;" onmouseover="this.style.color='#60A5FA'" onmouseout="this.style.color='var(--admin-muted)'">
                                        <?= \App\Core\View::e(preg_replace('#^https?://#', '', $brand->website)) ?> ↗
                                    </a>
                                <?php else: ?>
                                    <span style="color: var(--admin-muted);">&mdash;</span>
                                <?php endif; ?>
                            </td>
                            <td style="padding: 14px 16px; text-align: center; font-weight: 600; color: #FFF;">
                                <?= (int) ($brand->product_count ?? 0) ?>
                            </td>
                            <td style="padding: 14px 16px; text-align: center; color: var(--admin-muted); font-size: 12px;">
                                <?= (int) $brand->sort_order ?>
                            </td>
                            <td style="padding: 14px 16px; text-align: center;">
                                <form action="/admin/brands/<?= $brand->id ?>/toggle-status" method="POST" style="display: inline-block; margin: 0;">
                                    <?= csrf_field() ?>
                                    <button type="submit" style="background: none; border: none; cursor: pointer; padding: 0;">
                                        <?php if ($brand->isActive()): ?>
                                            <span style="display: inline-flex; align-items: center; gap: 4px; background: rgba(16, 185, 129, 0.15); color: #10B981; font-size: 11px; font-weight: 600; padding: 3px 8px; border-radius: 9999px; text-transform: uppercase;">
                                                <span style="width: 6px; height: 6px; background: #10B981; border-radius: 50%;"></span> Active
                                            </span>
                                        <?php else: ?>
                                            <span style="display: inline-flex; align-items: center; gap: 4px; background: rgba(239, 68, 68, 0.15); color: #EF4444; font-size: 11px; font-weight: 600; padding: 3px 8px; border-radius: 9999px; text-transform: uppercase;">
                                                <span style="width: 6px; height: 6px; background: #EF4444; border-radius: 50%;"></span> Inactive
                                            </span>
                                        <?php endif; ?>
                                    </button>
                                </form>
                            </td>
                            <td style="padding: 14px 20px; text-align: right;">
                                <div style="display: inline-flex; gap: 8px;">
                                    <a href="/admin/brands/<?= $brand->id ?>/edit" style="background: #0E1117; border: 1px solid var(--admin-border); color: #C9D1D9; padding: 5px 10px; border-radius: 6px; font-size: 12px; text-decoration: none; font-weight: 500; transition: color 0.15s;" onmouseover="this.style.color='#60A5FA'" onmouseout="this.style.color='#C9D1D9'">
                                        Edit
                                    </a>
                                    <form action="/admin/brands/<?= $brand->id ?>/delete" method="POST" style="display: inline-block; margin: 0;" onsubmit="return confirm('Are you sure you want to delete brand \'<?= \App\Core\View::e($brand->name) ?>\'?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" style="background: #0E1117; border: 1px solid var(--admin-border); color: var(--admin-muted); padding: 5px 10px; border-radius: 6px; font-size: 12px; cursor: pointer; transition: color 0.15s;" onmouseover="this.style.color='#EF4444'" onmouseout="this.style.color='var(--admin-muted)'">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
