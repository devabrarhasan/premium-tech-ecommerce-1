<div style="max-width: 1400px; margin: 0 auto; padding-bottom: 40px;">
    <!-- Page Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <div>
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 4px;">
                <h1 style="font-size: 22px; font-weight: 700; color: #FFF;">Inventory Management</h1>
                <span style="background: rgba(37, 99, 235, 0.15); color: #60A5FA; border: 1px solid rgba(37, 99, 235, 0.3); font-size: 12px; font-weight: 600; padding: 2px 8px; border-radius: 9999px;">
                    <?= (int) ($stats['total_units'] ?? 0) ?> Total Units In Hand
                </span>
            </div>
            <p style="font-size: 13px; color: var(--admin-muted);">Monitor real-time warehouse stock levels, configure low stock thresholds, and record stock adjustments</p>
        </div>
        <div style="display: flex; gap: 10px; align-items: center;">
            <a href="/admin/inventory/logs" style="background: var(--admin-surface); border: 1px solid var(--admin-border); color: #FFF; padding: 9px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; transition: background 0.15s;" onmouseover="this.style.background='rgba(255,255,255,0.05)'" onmouseout="this.style.background='var(--admin-surface)'">
                <span>📑</span> Audit Logs
            </a>
            <a href="/admin/products" style="background: #0E1117; border: 1px solid var(--admin-border); color: var(--admin-muted); padding: 9px 16px; border-radius: 8px; font-size: 13px; font-weight: 500; text-decoration: none;">
                Catalog
            </a>
        </div>
    </div>

    <!-- 4 KPI Overview Cards (PRD Section 88) -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 24px;">
        <!-- Total Tracked Products -->
        <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 20px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                <span style="font-size: 12px; font-weight: 600; color: var(--admin-muted); text-transform: uppercase; letter-spacing: 0.04em;">Tracked Items</span>
                <span style="font-size: 18px;">📦</span>
            </div>
            <div style="font-size: 26px; font-weight: 700; color: #FFF; line-height: 1;">
                <?= (int) ($stats['total_items'] ?? 0) ?>
            </div>
            <div style="font-size: 12px; color: var(--admin-muted); margin-top: 8px;">
                <?= (int) ($stats['total_units'] ?? 0) ?> total units recorded
            </div>
        </div>

        <!-- In Stock -->
        <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 20px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                <span style="font-size: 12px; font-weight: 600; color: var(--admin-muted); text-transform: uppercase; letter-spacing: 0.04em;">In Stock</span>
                <span style="font-size: 18px;">🟢</span>
            </div>
            <div style="font-size: 26px; font-weight: 700; color: #10B981; line-height: 1;">
                <?= (int) ($stats['in_stock_count'] ?? 0) ?>
            </div>
            <div style="font-size: 12px; color: #34D399; margin-top: 8px;">
                Healthy inventory levels
            </div>
        </div>

        <!-- Low Stock Alert -->
        <div style="background: var(--admin-surface); border: 1px solid <?= ($stats['low_stock_count'] ?? 0) > 0 ? 'rgba(245, 158, 11, 0.4)' : 'var(--admin-border)' ?>; border-radius: 12px; padding: 20px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                <span style="font-size: 12px; font-weight: 600; color: var(--admin-muted); text-transform: uppercase; letter-spacing: 0.04em;">Low Stock Alert</span>
                <span style="font-size: 18px;">⚠️</span>
            </div>
            <div style="font-size: 26px; font-weight: 700; color: #F59E0B; line-height: 1;">
                <?= (int) ($stats['low_stock_count'] ?? 0) ?>
            </div>
            <div style="font-size: 12px; color: #FBBF24; margin-top: 8px;">
                At or below alert threshold
            </div>
        </div>

        <!-- Out of Stock -->
        <div style="background: var(--admin-surface); border: 1px solid <?= ($stats['out_of_stock_count'] ?? 0) > 0 ? 'rgba(239, 68, 68, 0.4)' : 'var(--admin-border)' ?>; border-radius: 12px; padding: 20px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                <span style="font-size: 12px; font-weight: 600; color: var(--admin-muted); text-transform: uppercase; letter-spacing: 0.04em;">Out of Stock</span>
                <span style="font-size: 18px;">🔴</span>
            </div>
            <div style="font-size: 26px; font-weight: 700; color: #EF4444; line-height: 1;">
                <?= (int) ($stats['out_of_stock_count'] ?? 0) ?>
            </div>
            <div style="font-size: 12px; color: #F87171; margin-top: 8px;">
                Restock required immediately
            </div>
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

    <!-- Filters Toolbar -->
    <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 16px; margin-bottom: 20px;">
        <form method="GET" action="/admin/inventory" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
            <div style="flex: 2; min-width: 220px;">
                <input 
                    type="text" 
                    name="search" 
                    value="<?= \App\Core\View::e($filters['search'] ?? '') ?>" 
                    placeholder="Search by product name or SKU..." 
                    style="width: 100%; padding: 8px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 6px; color: #FFF; font-size: 13px;"
                >
            </div>
            <div style="width: 150px;">
                <select name="status" style="width: 100%; padding: 8px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 6px; color: #FFF; font-size: 13px;">
                    <option value="">All Statuses</option>
                    <option value="in_stock" <?= ($filters['status'] ?? '') === 'in_stock' ? 'selected' : '' ?>>In Stock</option>
                    <option value="low_stock" <?= ($filters['status'] ?? '') === 'low_stock' ? 'selected' : '' ?>>Low Stock</option>
                    <option value="out_of_stock" <?= ($filters['status'] ?? '') === 'out_of_stock' ? 'selected' : '' ?>>Out of Stock</option>
                </select>
            </div>
            <div style="width: 180px;">
                <select name="category_id" style="width: 100%; padding: 8px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 6px; color: #FFF; font-size: 13px;">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat->id ?>" <?= ($filters['category_id'] ?? '') == $cat->id ? 'selected' : '' ?>>
                            <?= \App\Core\View::e($cat->name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="width: 160px;">
                <select name="sort" style="width: 100%; padding: 8px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 6px; color: #FFF; font-size: 13px;">
                    <option value="priority" <?= ($filters['sort'] ?? '') === 'priority' ? 'selected' : '' ?>>Urgency (Low first)</option>
                    <option value="stock_asc" <?= ($filters['sort'] ?? '') === 'stock_asc' ? 'selected' : '' ?>>Stock: Low to High</option>
                    <option value="stock_desc" <?= ($filters['sort'] ?? '') === 'stock_desc' ? 'selected' : '' ?>>Stock: High to Low</option>
                    <option value="name_asc" <?= ($filters['sort'] ?? '') === 'name_asc' ? 'selected' : '' ?>>Product Name (A-Z)</option>
                    <option value="updated_desc" <?= ($filters['sort'] ?? '') === 'updated_desc' ? 'selected' : '' ?>>Recently Updated</option>
                </select>
            </div>
            <button type="submit" style="background: var(--admin-surface); border: 1px solid var(--admin-border); color: #FFF; padding: 8px 16px; border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer;">
                Filter
            </button>
            <?php if (!empty($filters['search']) || !empty($filters['status']) || !empty($filters['category_id']) || ($filters['sort'] ?? 'priority') !== 'priority'): ?>
                <a href="/admin/inventory" style="color: var(--admin-muted); font-size: 13px; text-decoration: none; padding: 8px 6px;">Reset</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Inventory Data Table -->
    <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; overflow: hidden; margin-bottom: 24px;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
            <thead>
                <tr style="background: #0E1117; border-bottom: 1px solid var(--admin-border); color: var(--admin-muted); font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em;">
                    <th style="padding: 14px 20px;">Product &amp; SKU</th>
                    <th style="padding: 14px 16px;">Category</th>
                    <th style="padding: 14px 16px; text-align: center;">Current Stock</th>
                    <th style="padding: 14px 16px; text-align: center;">Alert Threshold</th>
                    <th style="padding: 14px 16px; text-align: center;">Status</th>
                    <th style="padding: 14px 20px; text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($items)): ?>
                    <tr>
                        <td colspan="6" style="padding: 48px; text-align: center; color: var(--admin-muted);">
                            <div style="font-size: 36px; margin-bottom: 8px;">📦</div>
                            <div style="font-size: 15px; font-weight: 600; color: #FFF; margin-bottom: 4px;">No Inventory Items Found</div>
                            <div style="font-size: 12px; margin-bottom: 16px;">Create products in the catalog or adjust filter criteria.</div>
                            <a href="/admin/products/create" style="display: inline-block; background: var(--admin-accent); color: #FFF; padding: 8px 18px; border-radius: 6px; font-size: 13px; text-decoration: none; font-weight: 600;">+ Add Product</a>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($items as $item): ?>
                        <?php
                            $qty = (int) $item->quantity;
                            $threshold = (int) ($item->low_stock_threshold ?? 5);
                            $isOut = $qty <= 0;
                            $isLow = !$isOut && $qty <= $threshold;
                            
                            $statusPill = match ($item->status) {
                                'out_of_stock' => ['bg' => 'rgba(239, 68, 68, 0.15)', 'color' => '#F87171', 'border' => 'rgba(239, 68, 68, 0.3)', 'label' => 'Out of Stock'],
                                'low_stock' => ['bg' => 'rgba(245, 158, 11, 0.15)', 'color' => '#FBBF24', 'border' => 'rgba(245, 158, 11, 0.3)', 'label' => 'Low Stock Alert'],
                                default => ['bg' => 'rgba(16, 185, 129, 0.15)', 'color' => '#34D399', 'border' => 'rgba(16, 185, 129, 0.2)', 'label' => 'In Stock'],
                            };
                        ?>
                        <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.03); transition: background 0.1s;" onmouseover="this.style.background='rgba(255, 255, 255, 0.02)'" onmouseout="this.style.background='transparent'">
                            <!-- Product Name & Thumbnail -->
                            <td style="padding: 14px 20px;">
                                <div style="display: flex; align-items: center; gap: 14px;">
                                    <div style="width: 42px; height: 42px; border-radius: 8px; background: #0E1117; border: 1px solid var(--admin-border); overflow: hidden; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                        <?php if (!empty($item->product_thumbnail)): ?>
                                            <img src="<?= \App\Core\View::e($item->product_thumbnail) ?>" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                                        <?php else: ?>
                                            <span style="font-size: 18px;">📦</span>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <div style="font-weight: 600; color: #FFF; font-size: 13px;">
                                            <a href="/admin/products/<?= $item->product_id ?>/edit" style="color: #FFF; text-decoration: none;" onmouseover="this.style.color='var(--admin-accent)'" onmouseout="this.style.color='#FFF'">
                                                <?= \App\Core\View::e($item->product_name ?? 'Product #' . $item->product_id) ?>
                                            </a>
                                            <?php if (!empty($item->variant_name)): ?>
                                                <span style="background: rgba(37, 99, 235, 0.15); color: #60A5FA; border: 1px solid rgba(37, 99, 235, 0.3); font-size: 10px; font-weight: 600; padding: 1px 6px; border-radius: 4px; margin-left: 6px;">
                                                    <?= \App\Core\View::e($item->variant_name) ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <div style="font-size: 11px; color: var(--admin-muted); font-family: monospace; margin-top: 2px;">
                                            SKU: <?= \App\Core\View::e($item->sku) ?>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Category -->
                            <td style="padding: 14px 16px; color: var(--admin-muted); font-size: 12px;">
                                <?= \App\Core\View::e($item->category_name ?? '—') ?>
                            </td>

                            <!-- Current Stock Units -->
                            <td style="padding: 14px 16px; text-align: center;">
                                <span style="font-size: 16px; font-weight: 700; color: <?= $isOut ? '#EF4444' : ($isLow ? '#F59E0B' : '#FFF') ?>;">
                                    <?= $qty ?>
                                </span>
                                <span style="font-size: 11px; color: var(--admin-muted); margin-left: 2px;">units</span>
                            </td>

                            <!-- Alert Threshold -->
                            <td style="padding: 14px 16px; text-align: center;">
                                <button 
                                    type="button" 
                                    onclick="openThresholdModal(<?= (int) $item->product_id ?>, '<?= \App\Core\View::e(addslashes($item->product_name ?? '')) ?>', <?= $threshold ?>, <?= $item->variant_id ? (int)$item->variant_id : 'null' ?>)"
                                    style="background: #0E1117; border: 1px solid var(--admin-border); color: #FFF; padding: 4px 10px; border-radius: 6px; font-size: 12px; cursor: pointer;"
                                    title="Click to change threshold"
                                >
                                    &le; <?= $threshold ?> units ✏️
                                </button>
                            </td>

                            <!-- Status Pill -->
                            <td style="padding: 14px 16px; text-align: center;">
                                <span style="background: <?= $statusPill['bg'] ?>; color: <?= $statusPill['color'] ?>; border: 1px solid <?= $statusPill['border'] ?>; font-size: 11px; font-weight: 600; padding: 3px 10px; border-radius: 9999px;">
                                    <?= $statusPill['label'] ?>
                                </span>
                            </td>

                            <!-- Action -->
                            <td style="padding: 14px 20px; text-align: right;">
                                <button 
                                    type="button"
                                    onclick="openAdjustModal(<?= (int) $item->product_id ?>, '<?= \App\Core\View::e(addslashes($item->product_name ?? '')) ?>', '<?= \App\Core\View::e(addslashes($item->sku)) ?>', <?= $qty ?>, <?= $item->variant_id ? (int)$item->variant_id : 'null' ?>)"
                                    style="background: var(--admin-accent); color: #FFF; border: none; padding: 6px 14px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 4px; transition: background 0.15s;"
                                    onmouseover="this.style.background='var(--admin-accent-hover)'"
                                    onmouseout="this.style.background='var(--admin-accent)'"
                                >
                                    <span>⚡</span> Adjust Stock
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if (($totalPages ?? 1) > 1): ?>
        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 16px;">
            <div style="font-size: 12px; color: var(--admin-muted);">
                Page <?= (int) $currentPage ?> of <?= (int) $totalPages ?>
            </div>
            <div style="display: flex; gap: 6px;">
                <?php if ($currentPage > 1): ?>
                    <a href="?page=<?= $currentPage - 1 ?>&search=<?= urlencode($filters['search'] ?? '') ?>&status=<?= urlencode($filters['status'] ?? '') ?>&category_id=<?= urlencode((string)($filters['category_id'] ?? '')) ?>&sort=<?= urlencode($filters['sort'] ?? '') ?>" style="background: var(--admin-surface); border: 1px solid var(--admin-border); color: #FFF; padding: 6px 12px; border-radius: 6px; font-size: 12px; text-decoration: none;">
                        &laquo; Previous
                    </a>
                <?php endif; ?>
                <?php if ($currentPage < $totalPages): ?>
                    <a href="?page=<?= $currentPage + 1 ?>&search=<?= urlencode($filters['search'] ?? '') ?>&status=<?= urlencode($filters['status'] ?? '') ?>&category_id=<?= urlencode((string)($filters['category_id'] ?? '')) ?>&sort=<?= urlencode($filters['sort'] ?? '') ?>" style="background: var(--admin-surface); border: 1px solid var(--admin-border); color: #FFF; padding: 6px 12px; border-radius: 6px; font-size: 12px; text-decoration: none;">
                        Next &raquo;
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Stock Adjustment Modal (PRD Section 89) -->
<div id="adjust-modal" style="display: none; position: fixed; inset: 0; background: rgba(0, 0, 0, 0.75); z-index: 9999; align-items: center; justify-content: center; padding: 20px;">
    <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 14px; width: 100%; max-width: 480px; overflow: hidden; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.5);">
        <div style="padding: 20px 24px; border-bottom: 1px solid var(--admin-border); display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h3 style="font-size: 16px; font-weight: 700; color: #FFF; margin: 0;">Stock Adjustment</h3>
                <div id="modal-sku" style="font-size: 11px; color: var(--admin-muted); font-family: monospace; margin-top: 2px;"></div>
            </div>
            <button type="button" onclick="closeAdjustModal()" style="background: none; border: none; color: var(--admin-muted); font-size: 18px; cursor: pointer;">✕</button>
        </div>

        <form id="adjust-form" method="POST" action="" style="padding: 24px;">
            <?= csrf_field() ?>
            <input type="hidden" id="modal-variant-id" name="variant_id" value="">

            <div style="margin-bottom: 18px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; padding: 12px 16px; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <div style="font-size: 11px; color: var(--admin-muted); text-transform: uppercase;">Product</div>
                    <div id="modal-prod-name" style="font-size: 13px; font-weight: 600; color: #FFF; margin-top: 2px;"></div>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 11px; color: var(--admin-muted); text-transform: uppercase;">Current Stock</div>
                    <div id="modal-curr-stock" style="font-size: 18px; font-weight: 700; color: #60A5FA; margin-top: 2px;">0</div>
                </div>
            </div>

            <!-- Operation Type Selector -->
            <div style="margin-bottom: 18px;">
                <label style="display: block; font-size: 12px; font-weight: 600; color: #FFF; margin-bottom: 8px;">
                    Adjustment Operation
                </label>
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 8px;">
                    <label style="display: flex; flex-direction: column; align-items: center; padding: 10px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; cursor: pointer; text-align: center;">
                        <input type="radio" name="adjustment_type" value="add" checked onchange="updatePreview()" style="margin-bottom: 4px; accent-color: var(--admin-accent);">
                        <span style="font-size: 12px; font-weight: 600; color: #10B981;">+ Add Stock</span>
                        <span style="font-size: 10px; color: var(--admin-muted);">Restock / Inbound</span>
                    </label>

                    <label style="display: flex; flex-direction: column; align-items: center; padding: 10px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; cursor: pointer; text-align: center;">
                        <input type="radio" name="adjustment_type" value="subtract" onchange="updatePreview()" style="margin-bottom: 4px; accent-color: var(--admin-accent);">
                        <span style="font-size: 12px; font-weight: 600; color: #EF4444;">- Remove</span>
                        <span style="font-size: 10px; color: var(--admin-muted);">Damage / Loss</span>
                    </label>

                    <label style="display: flex; flex-direction: column; align-items: center; padding: 10px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; cursor: pointer; text-align: center;">
                        <input type="radio" name="adjustment_type" value="set" onchange="updatePreview()" style="margin-bottom: 4px; accent-color: var(--admin-accent);">
                        <span style="font-size: 12px; font-weight: 600; color: #60A5FA;">= Set Exact</span>
                        <span style="font-size: 10px; color: var(--admin-muted);">Physical Recount</span>
                    </label>
                </div>
            </div>

            <!-- Amount Input -->
            <div style="margin-bottom: 18px;">
                <label style="display: block; font-size: 12px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                    Quantity / Amount <span style="color: #EF4444;">*</span>
                </label>
                <input 
                    type="number" 
                    min="0" 
                    id="modal-amount" 
                    name="amount" 
                    value="10" 
                    required 
                    oninput="updatePreview()"
                    style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 15px; font-weight: 700;"
                >
            </div>

            <!-- Reason Selector & Input -->
            <div style="margin-bottom: 22px;">
                <label style="display: block; font-size: 12px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                    Adjustment Reason <span style="color: #EF4444;">*</span>
                </label>
                <select 
                    id="reason-presets" 
                    onchange="if(this.value !== 'other') document.getElementById('modal-reason').value = this.value;" 
                    style="width: 100%; padding: 8px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px; margin-bottom: 8px;"
                >
                    <option value="Supplier Shipment / Restock">Supplier Shipment / Restock</option>
                    <option value="Physical Warehouse Inventory Audit">Physical Warehouse Inventory Audit</option>
                    <option value="Damaged / Defective Stock Written Off">Damaged / Defective Stock Written Off</option>
                    <option value="Customer Return Stocked In">Customer Return Stocked In</option>
                    <option value="Retail Store Display Unit Allocated">Retail Store Display Unit Allocated</option>
                    <option value="other">Custom Reason...</option>
                </select>
                <input 
                    type="text" 
                    id="modal-reason" 
                    name="reason" 
                    value="Supplier Shipment / Restock" 
                    placeholder="Enter specific adjustment details..." 
                    required 
                    style="width: 100%; padding: 8px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px;"
                >
            </div>

            <!-- Preview Card -->
            <div style="background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; padding: 12px 16px; margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center;">
                <span style="font-size: 12px; color: var(--admin-muted);">Projected Stock:</span>
                <span id="modal-projected" style="font-size: 14px; font-weight: 700; color: #10B981;">0 &rarr; 10 units</span>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" onclick="closeAdjustModal()" style="background: var(--admin-surface); border: 1px solid var(--admin-border); color: #FFF; padding: 9px 16px; border-radius: 8px; font-size: 13px; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" style="background: var(--admin-accent); color: #FFF; border: none; padding: 9px 20px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer;">
                    Confirm &amp; Log Adjustment
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Threshold Edit Modal -->
<div id="threshold-modal" style="display: none; position: fixed; inset: 0; background: rgba(0, 0, 0, 0.75); z-index: 9999; align-items: center; justify-content: center; padding: 20px;">
    <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 14px; width: 100%; max-width: 400px; overflow: hidden;">
        <div style="padding: 18px 20px; border-bottom: 1px solid var(--admin-border); display: flex; justify-content: space-between; align-items: center;">
            <h3 style="font-size: 15px; font-weight: 700; color: #FFF; margin: 0;">Alert Threshold</h3>
            <button type="button" onclick="closeThresholdModal()" style="background: none; border: none; color: var(--admin-muted); font-size: 16px; cursor: pointer;">✕</button>
        </div>
        <form id="threshold-form" method="POST" action="" style="padding: 20px;">
            <?= csrf_field() ?>
            <input type="hidden" id="thresh-variant-id" name="variant_id" value="">
            <div style="font-size: 12px; color: var(--admin-muted); margin-bottom: 12px;" id="thresh-prod-name"></div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 12px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                    Low Stock Threshold (Units)
                </label>
                <input 
                    type="number" 
                    min="1" 
                    id="thresh-input" 
                    name="threshold" 
                    required 
                    style="width: 100%; padding: 9px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 14px; font-weight: 700;"
                >
                <span style="font-size: 11px; color: var(--admin-muted); margin-top: 4px; display: block;">
                    The system will display a warning badge when stock reaches or falls below this number.
                </span>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" onclick="closeThresholdModal()" style="background: var(--admin-surface); border: 1px solid var(--admin-border); color: #FFF; padding: 8px 14px; border-radius: 6px; font-size: 12px; cursor: pointer;">Cancel</button>
                <button type="submit" style="background: var(--admin-accent); color: #FFF; border: none; padding: 8px 16px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer;">Save Threshold</button>
            </div>
        </form>
    </div>
</div>

<script>
    let currentStockForModal = 0;

    function openAdjustModal(productId, prodName, sku, currentStock, variantId) {
        currentStockForModal = currentStock;
        document.getElementById('modal-prod-name').innerText = prodName;
        document.getElementById('modal-sku').innerText = 'SKU: ' + sku;
        document.getElementById('modal-curr-stock').innerText = currentStock;
        document.getElementById('modal-variant-id').value = variantId || '';
        document.getElementById('modal-amount').value = 10;
        document.getElementById('adjust-form').action = '/admin/inventory/' + productId + '/adjust';
        
        updatePreview();
        const modal = document.getElementById('adjust-modal');
        modal.style.display = 'flex';
    }

    function closeAdjustModal() {
        document.getElementById('adjust-modal').style.display = 'none';
    }

    function updatePreview() {
        const amount = parseInt(document.getElementById('modal-amount').value) || 0;
        const op = document.querySelector('input[name="adjustment_type"]:checked').value;
        const projEl = document.getElementById('modal-projected');

        let newStock = currentStockForModal;
        if (op === 'add') {
            newStock = currentStockForModal + amount;
            projEl.style.color = '#10B981';
        } else if (op === 'subtract') {
            newStock = Math.max(0, currentStockForModal - amount);
            projEl.style.color = '#EF4444';
        } else if (op === 'set') {
            newStock = amount;
            projEl.style.color = '#60A5FA';
        }

        projEl.innerText = currentStockForModal + ' → ' + newStock + ' units';
    }

    function openThresholdModal(productId, prodName, threshold, variantId) {
        document.getElementById('thresh-prod-name').innerText = prodName;
        document.getElementById('thresh-input').value = threshold;
        document.getElementById('thresh-variant-id').value = variantId || '';
        document.getElementById('threshold-form').action = '/admin/inventory/' + productId + '/threshold';
        document.getElementById('threshold-modal').style.display = 'flex';
    }

    function closeThresholdModal() {
        document.getElementById('threshold-modal').style.display = 'none';
    }
</script>
