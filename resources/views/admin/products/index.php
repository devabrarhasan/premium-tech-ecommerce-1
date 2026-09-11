<div style="max-width: 1400px; margin: 0 auto;">
    <!-- Page Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <div>
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 4px;">
                <h1 style="font-size: 22px; font-weight: 700; color: #FFF;">Products Catalog</h1>
                <span style="background: rgba(37, 99, 235, 0.15); color: #60A5FA; border: 1px solid rgba(37, 99, 235, 0.3); font-size: 12px; font-weight: 600; padding: 2px 8px; border-radius: 9999px;">
                    <?= (int) ($total ?? count($products)) ?> total
                </span>
            </div>
            <p style="font-size: 13px; color: var(--admin-muted);">Manage your premium tech catalog, specifications, variants, and stock levels</p>
        </div>
        <div style="display: flex; gap: 10px; align-items: center;">
            <a href="/admin/products/create" style="background: var(--admin-accent); color: #FFF; padding: 9px 18px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; transition: background 0.15s;" onmouseover="this.style.background='var(--admin-accent-hover)'" onmouseout="this.style.background='var(--admin-accent)'">
                <span>+</span> Add Product
            </a>
        </div>
    </div>

    <!-- Commercial Limit Widget (PRD Section 05 & 77: Strict 50 Active Products Cap) -->
    <?php
        $activeCount = $limitStatus['active_count'] ?? 0;
        $limit = $limitStatus['limit'] ?? 50;
        $remaining = $limitStatus['remaining_slots'] ?? 50;
        $percent = $limitStatus['percentage'] ?? 0;
        $isLimitReached = $limitStatus['is_limit_reached'] ?? false;
        
        $barColor = $percent >= 100 ? '#EF4444' : ($percent >= 80 ? '#F59E0B' : '#2563EB');
        $badgeBg = $isLimitReached ? 'rgba(239, 68, 68, 0.15)' : 'rgba(16, 185, 129, 0.15)';
        $badgeColor = $isLimitReached ? '#F87171' : '#34D399';
        $badgeBorder = $isLimitReached ? 'rgba(239, 68, 68, 0.3)' : 'rgba(16, 185, 129, 0.3)';
    ?>
    <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 18px 20px; margin-bottom: 24px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; flex-wrap: wrap; gap: 10px;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <span style="font-size: 16px;">⚡</span>
                <span style="font-size: 13px; font-weight: 600; color: #FFF;">Commercial Catalog Capacity</span>
                <span style="font-size: 12px; color: var(--admin-muted);">($299 High-Performance Tier)</span>
            </div>
            <div style="display: flex; align-items: center; gap: 10px;">
                <span style="font-size: 13px; font-weight: 700; color: #FFF;"><?= $activeCount ?> / <?= $limit ?> Active Products</span>
                <span style="font-size: 11px; font-weight: 600; padding: 3px 8px; border-radius: 9999px; background: <?= $badgeBg ?>; color: <?= $badgeColor ?>; border: 1px solid <?= $badgeBorder ?>;">
                    <?= $isLimitReached ? 'CAPACITY REACHED' : "{$remaining} SLOTS AVAILABLE" ?>
                </span>
            </div>
        </div>
        <div style="width: 100%; height: 8px; background: #0E1117; border-radius: 9999px; overflow: hidden; border: 1px solid var(--admin-border);">
            <div style="width: <?= min(100, $percent) ?>%; height: 100%; background: <?= $barColor ?>; border-radius: 9999px; transition: width 0.3s ease;"></div>
        </div>
        <?php if ($isLimitReached): ?>
            <div style="margin-top: 8px; font-size: 12px; color: #F87171;">
                ⚠️ Maximum commercial limit of 50 active products reached. Archive inactive products to free up capacity or upgrade plan.
            </div>
        <?php endif; ?>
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
        <form method="GET" action="/admin/products" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
            <div style="flex: 2; min-width: 220px;">
                <input 
                    type="text" 
                    name="search" 
                    value="<?= \App\Core\View::e($filters['search'] ?? '') ?>" 
                    placeholder="Search by name, SKU, or slug..." 
                    style="width: 100%; padding: 8px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 6px; color: #FFF; font-size: 13px;"
                >
            </div>
            <div style="flex: 1; min-width: 150px;">
                <select name="category_id" style="width: 100%; padding: 8px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 6px; color: #FFF; font-size: 13px;">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat->id ?>" <?= ($filters['category_id'] ?? '') == $cat->id ? 'selected' : '' ?>>
                            <?= \App\Core\View::e($cat->name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="flex: 1; min-width: 140px;">
                <select name="brand_id" style="width: 100%; padding: 8px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 6px; color: #FFF; font-size: 13px;">
                    <option value="">All Brands</option>
                    <?php foreach ($brands as $brand): ?>
                        <option value="<?= $brand->id ?>" <?= ($filters['brand_id'] ?? '') == $brand->id ? 'selected' : '' ?>>
                            <?= \App\Core\View::e($brand->name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="width: 130px;">
                <select name="status" style="width: 100%; padding: 8px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 6px; color: #FFF; font-size: 13px;">
                    <option value="">All Status</option>
                    <option value="published" <?= ($filters['status'] ?? '') === 'published' ? 'selected' : '' ?>>Published</option>
                    <option value="draft" <?= ($filters['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
                    <option value="hidden" <?= ($filters['status'] ?? '') === 'hidden' ? 'selected' : '' ?>>Hidden</option>
                    <option value="out_of_stock" <?= ($filters['status'] ?? '') === 'out_of_stock' ? 'selected' : '' ?>>Out of Stock</option>
                    <option value="archived" <?= ($filters['status'] ?? '') === 'archived' ? 'selected' : '' ?>>Archived</option>
                </select>
            </div>
            <div style="width: 140px;">
                <select name="stock_status" style="width: 100%; padding: 8px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 6px; color: #FFF; font-size: 13px;">
                    <option value="">All Stock</option>
                    <option value="in_stock" <?= ($filters['stock_status'] ?? '') === 'in_stock' ? 'selected' : '' ?>>In Stock (> 0)</option>
                    <option value="low_stock" <?= ($filters['stock_status'] ?? '') === 'low_stock' ? 'selected' : '' ?>>Low Stock (<= 5)</option>
                    <option value="out_of_stock" <?= ($filters['stock_status'] ?? '') === 'out_of_stock' ? 'selected' : '' ?>>Out of Stock (0)</option>
                </select>
            </div>
            <button type="submit" style="background: var(--admin-surface); border: 1px solid var(--admin-border); color: #FFF; padding: 8px 16px; border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer;">
                Filter
            </button>
            <?php if (!empty($filters['search']) || !empty($filters['category_id']) || !empty($filters['brand_id']) || !empty($filters['status']) || !empty($filters['stock_status'])): ?>
                <a href="/admin/products" style="color: var(--admin-muted); font-size: 13px; text-decoration: none; padding: 8px 6px;">Reset</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Products Data Table -->
    <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; overflow: hidden; margin-bottom: 24px;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
            <thead>
                <tr style="background: #0E1117; border-bottom: 1px solid var(--admin-border); color: var(--admin-muted); font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em;">
                    <th style="padding: 14px 20px;">Product</th>
                    <th style="padding: 14px 16px;">Category &amp; Brand</th>
                    <th style="padding: 14px 16px;">Price</th>
                    <th style="padding: 14px 16px; text-align: center;">Stock</th>
                    <th style="padding: 14px 16px; text-align: center;">Status</th>
                    <th style="padding: 14px 20px; text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr>
                        <td colspan="6" style="padding: 48px; text-align: center; color: var(--admin-muted);">
                            <div style="font-size: 36px; margin-bottom: 8px;">📦</div>
                            <div style="font-size: 15px; font-weight: 600; color: #FFF; margin-bottom: 4px;">No Products Found</div>
                            <div style="font-size: 12px; margin-bottom: 16px;">Add your first tech product or adjust your filters.</div>
                            <a href="/admin/products/create" style="display: inline-block; background: var(--admin-accent); color: #FFF; padding: 8px 18px; border-radius: 6px; font-size: 13px; text-decoration: none; font-weight: 600;">+ Add Product</a>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($products as $prod): ?>
                        <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.03); transition: background 0.1s;" onmouseover="this.style.background='rgba(255, 255, 255, 0.02)'" onmouseout="this.style.background='transparent'">
                            <!-- Product thumbnail & info -->
                            <td style="padding: 14px 20px;">
                                <div style="display: flex; align-items: center; gap: 14px;">
                                    <div style="width: 44px; height: 44px; border-radius: 8px; background: #0E1117; border: 1px solid var(--admin-border); overflow: hidden; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                        <?php if (!empty($prod->thumbnail)): ?>
                                            <img src="<?= \App\Core\View::e($prod->thumbnail) ?>" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                                        <?php else: ?>
                                            <span style="font-size: 20px; color: var(--admin-muted);">💻</span>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <div style="font-weight: 600; color: #FFF; font-size: 13px; line-height: 1.3;">
                                            <a href="/admin/products/<?= $prod->id ?>/edit" style="color: #FFF; text-decoration: none;" onmouseover="this.style.color='var(--admin-accent)'" onmouseout="this.style.color='#FFF'">
                                                <?= \App\Core\View::e($prod->name) ?>
                                            </a>
                                            <?php if ($prod->isFeatured()): ?>
                                                <span style="background: rgba(245, 158, 11, 0.15); color: #FBBF24; border: 1px solid rgba(245, 158, 11, 0.3); font-size: 10px; padding: 1px 5px; border-radius: 4px; margin-left: 6px; font-weight: 600;">Featured</span>
                                            <?php endif; ?>
                                            <?php if ($prod->isBestseller()): ?>
                                                <span style="background: rgba(168, 85, 247, 0.15); color: #C084FC; border: 1px solid rgba(168, 85, 247, 0.3); font-size: 10px; padding: 1px 5px; border-radius: 4px; margin-left: 4px; font-weight: 600;">Bestseller</span>
                                            <?php endif; ?>
                                        </div>
                                        <div style="font-size: 11px; color: var(--admin-muted); font-family: monospace; margin-top: 2px;">
                                            SKU: <?= \App\Core\View::e($prod->sku) ?>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Category & Brand -->
                            <td style="padding: 14px 16px;">
                                <div style="color: #FFF; font-size: 12px; font-weight: 500;">
                                    <?= \App\Core\View::e($prod->category_name ?? 'Unassigned') ?>
                                </div>
                                <div style="color: var(--admin-muted); font-size: 11px;">
                                    <?= \App\Core\View::e($prod->brand_name ?? '—') ?>
                                </div>
                            </td>

                            <!-- Pricing -->
                            <td style="padding: 14px 16px;">
                                <?php if ($prod->hasDiscount()): ?>
                                    <div style="font-weight: 700; color: #10B981; font-size: 13px;">
                                        $<?= number_format((float) $prod->sale_price, 2) ?>
                                        <span style="background: rgba(16, 185, 129, 0.15); color: #34D399; font-size: 10px; padding: 1px 4px; border-radius: 3px; margin-left: 2px;">
                                            -<?= $prod->discountPercent() ?>%
                                        </span>
                                    </div>
                                    <div style="font-size: 11px; color: var(--admin-muted); text-decoration: line-through;">
                                        $<?= number_format((float) $prod->price, 2) ?>
                                    </div>
                                <?php else: ?>
                                    <div style="font-weight: 600; color: #FFF; font-size: 13px;">
                                        $<?= number_format((float) $prod->price, 2) ?>
                                    </div>
                                <?php endif; ?>
                            </td>

                            <!-- Stock -->
                            <td style="padding: 14px 16px; text-align: center;">
                                <?php if ($prod->isOutOfStock()): ?>
                                    <span style="background: rgba(239, 68, 68, 0.12); color: #F87171; border: 1px solid rgba(239, 68, 68, 0.3); font-size: 11px; font-weight: 600; padding: 3px 8px; border-radius: 6px;">
                                        0 (Out)
                                    </span>
                                <?php elseif ($prod->isLowStock()): ?>
                                    <span style="background: rgba(245, 158, 11, 0.12); color: #FBBF24; border: 1px solid rgba(245, 158, 11, 0.3); font-size: 11px; font-weight: 600; padding: 3px 8px; border-radius: 6px;">
                                        <?= (int) $prod->stock ?> Low
                                    </span>
                                <?php else: ?>
                                    <span style="background: rgba(16, 185, 129, 0.12); color: #34D399; border: 1px solid rgba(16, 185, 129, 0.2); font-size: 11px; font-weight: 600; padding: 3px 8px; border-radius: 6px;">
                                        <?= (int) $prod->stock ?> in stock
                                    </span>
                                <?php endif; ?>
                            </td>

                            <!-- Status -->
                            <td style="padding: 14px 16px; text-align: center;">
                                <?php
                                    $statusBadge = match ($prod->status) {
                                        'published' => ['bg' => 'rgba(16, 185, 129, 0.15)', 'color' => '#34D399', 'border' => 'rgba(16, 185, 129, 0.3)', 'label' => 'Published'],
                                        'draft' => ['bg' => 'rgba(255, 255, 255, 0.08)', 'color' => '#9CA3AF', 'border' => 'rgba(255, 255, 255, 0.15)', 'label' => 'Draft'],
                                        'hidden' => ['bg' => 'rgba(245, 158, 11, 0.15)', 'color' => '#FBBF24', 'border' => 'rgba(245, 158, 11, 0.3)', 'label' => 'Hidden'],
                                        'out_of_stock' => ['bg' => 'rgba(239, 68, 68, 0.15)', 'color' => '#F87171', 'border' => 'rgba(239, 68, 68, 0.3)', 'label' => 'Out of Stock'],
                                        'archived' => ['bg' => 'rgba(107, 114, 128, 0.2)', 'color' => '#9CA3AF', 'border' => 'rgba(107, 114, 128, 0.3)', 'label' => 'Archived'],
                                        default => ['bg' => 'rgba(255, 255, 255, 0.05)', 'color' => '#FFF', 'border' => 'var(--admin-border)', 'label' => $prod->status],
                                    };
                                ?>
                                <span style="background: <?= $statusBadge['bg'] ?>; color: <?= $statusBadge['color'] ?>; border: 1px solid <?= $statusBadge['border'] ?>; font-size: 11px; font-weight: 600; padding: 3px 8px; border-radius: 9999px;">
                                    <?= $statusBadge['label'] ?>
                                </span>
                            </td>

                            <!-- Actions -->
                            <td style="padding: 14px 20px; text-align: right;">
                                <div style="display: inline-flex; gap: 6px; align-items: center;">
                                    <!-- Toggle publish / draft button -->
                                    <form action="/admin/products/<?= $prod->id ?>/toggle-status" method="POST" style="margin: 0;">
                                        <?= csrf_field() ?>
                                        <button 
                                            type="submit" 
                                            title="<?= $prod->status === 'published' ? 'Unpublish to Draft' : 'Publish Product' ?>" 
                                            style="background: #0E1117; border: 1px solid var(--admin-border); color: #FFF; padding: 6px 9px; border-radius: 6px; font-size: 12px; cursor: pointer; transition: background 0.15s;"
                                            onmouseover="this.style.background='rgba(255,255,255,0.06)'" 
                                            onmouseout="this.style.background='#0E1117'"
                                        >
                                            <?= $prod->status === 'published' ? '⏸️' : '▶️' ?>
                                        </button>
                                    </form>

                                    <!-- Edit button -->
                                    <a 
                                        href="/admin/products/<?= $prod->id ?>/edit" 
                                        style="background: #0E1117; border: 1px solid var(--admin-border); color: #FFF; padding: 6px 12px; border-radius: 6px; font-size: 12px; text-decoration: none; font-weight: 500; display: inline-flex; align-items: center; gap: 4px; transition: background 0.15s;"
                                        onmouseover="this.style.background='rgba(255,255,255,0.06)'" 
                                        onmouseout="this.style.background='#0E1117'"
                                    >
                                        Edit
                                    </a>

                                    <!-- Archive / Delete button -->
                                    <?php if ($prod->status !== 'archived'): ?>
                                        <form action="/admin/products/<?= $prod->id ?>/delete" method="POST" style="margin: 0;" onsubmit="return confirm('Archive product \'<?= \App\Core\View::e(addslashes($prod->name)) ?>\'? This frees up a commercial slot while preserving order history.');">
                                            <?= csrf_field() ?>
                                            <button 
                                                type="submit" 
                                                style="background: #0E1117; border: 1px solid var(--admin-border); color: #EF4444; padding: 6px 9px; border-radius: 6px; font-size: 12px; cursor: pointer; transition: background 0.15s;" 
                                                onmouseover="this.style.background='rgba(239, 68, 68, 0.1)'" 
                                                onmouseout="this.style.background='#0E1117'"
                                                title="Archive Product"
                                            >
                                                🗑️
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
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
                    <a href="?page=<?= $currentPage - 1 ?>&search=<?= urlencode($filters['search'] ?? '') ?>&category_id=<?= urlencode((string)($filters['category_id'] ?? '')) ?>&brand_id=<?= urlencode((string)($filters['brand_id'] ?? '')) ?>&status=<?= urlencode($filters['status'] ?? '') ?>" style="background: var(--admin-surface); border: 1px solid var(--admin-border); color: #FFF; padding: 6px 12px; border-radius: 6px; font-size: 12px; text-decoration: none;">
                        &laquo; Previous
                    </a>
                <?php endif; ?>
                <?php if ($currentPage < $totalPages): ?>
                    <a href="?page=<?= $currentPage + 1 ?>&search=<?= urlencode($filters['search'] ?? '') ?>&category_id=<?= urlencode((string)($filters['category_id'] ?? '')) ?>&brand_id=<?= urlencode((string)($filters['brand_id'] ?? '')) ?>&status=<?= urlencode($filters['status'] ?? '') ?>" style="background: var(--admin-surface); border: 1px solid var(--admin-border); color: #FFF; padding: 6px 12px; border-radius: 6px; font-size: 12px; text-decoration: none;">
                        Next &raquo;
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
