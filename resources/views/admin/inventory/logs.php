<div style="max-width: 1400px; margin: 0 auto; padding-bottom: 40px;">
    <!-- Page Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <a href="/admin/inventory" style="background: var(--admin-surface); border: 1px solid var(--admin-border); color: #FFF; width: 36px; height: 36px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; font-size: 14px;">
                &larr;
            </a>
            <div>
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 4px;">
                    <h1 style="font-size: 22px; font-weight: 700; color: #FFF;">Inventory Audit Trail</h1>
                    <span style="background: rgba(37, 99, 235, 0.15); color: #60A5FA; border: 1px solid rgba(37, 99, 235, 0.3); font-size: 12px; font-weight: 600; padding: 2px 8px; border-radius: 9999px;">
                        <?= (int) ($total ?? count($logs)) ?> Logged Events
                    </span>
                </div>
                <p style="font-size: 13px; color: var(--admin-muted);">Immutable audit logs of all inbound shipments, outbound sales, corrections, and write-offs</p>
            </div>
        </div>
        <div>
            <a href="/admin/inventory" style="background: var(--admin-accent); color: #FFF; padding: 9px 18px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                <span>📦</span> Inventory Overview
            </a>
        </div>
    </div>

    <!-- Filter Bar -->
    <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 16px; margin-bottom: 20px;">
        <form method="GET" action="/admin/inventory/logs" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
            <div style="flex: 2; min-width: 240px;">
                <input 
                    type="text" 
                    name="search" 
                    value="<?= \App\Core\View::e($filters['search'] ?? '') ?>" 
                    placeholder="Search by product name, SKU, or adjustment reason..." 
                    style="width: 100%; padding: 8px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 6px; color: #FFF; font-size: 13px;"
                >
            </div>
            <div style="width: 170px;">
                <select name="change_type" style="width: 100%; padding: 8px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 6px; color: #FFF; font-size: 13px;">
                    <option value="">All Change Types</option>
                    <option value="restock" <?= ($filters['change_type'] ?? '') === 'restock' ? 'selected' : '' ?>>Restock (Inbound)</option>
                    <option value="adjustment" <?= ($filters['change_type'] ?? '') === 'adjustment' ? 'selected' : '' ?>>Adjustment (Manual)</option>
                    <option value="sale" <?= ($filters['change_type'] ?? '') === 'sale' ? 'selected' : '' ?>>Customer Order (Sale)</option>
                    <option value="return" <?= ($filters['change_type'] ?? '') === 'return' ? 'selected' : '' ?>>Customer Return</option>
                    <option value="refund" <?= ($filters['change_type'] ?? '') === 'refund' ? 'selected' : '' ?>>Refund Restock</option>
                </select>
            </div>
            <button type="submit" style="background: var(--admin-surface); border: 1px solid var(--admin-border); color: #FFF; padding: 8px 16px; border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer;">
                Filter
            </button>
            <?php if (!empty($filters['search']) || !empty($filters['change_type'])): ?>
                <a href="/admin/inventory/logs" style="color: var(--admin-muted); font-size: 13px; text-decoration: none; padding: 8px 6px;">Reset</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Logs Table -->
    <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; overflow: hidden; margin-bottom: 24px;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
            <thead>
                <tr style="background: #0E1117; border-bottom: 1px solid var(--admin-border); color: var(--admin-muted); font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em;">
                    <th style="padding: 14px 20px;">Timestamp</th>
                    <th style="padding: 14px 16px;">Product / SKU</th>
                    <th style="padding: 14px 16px; text-align: center;">Event Type</th>
                    <th style="padding: 14px 16px; text-align: center;">Shift</th>
                    <th style="padding: 14px 16px; text-align: center;">Stock Transition</th>
                    <th style="padding: 14px 20px;">Reason &amp; Source</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($logs)): ?>
                    <tr>
                        <td colspan="6" style="padding: 48px; text-align: center; color: var(--admin-muted);">
                            <div style="font-size: 36px; margin-bottom: 8px;">📑</div>
                            <div style="font-size: 15px; font-weight: 600; color: #FFF; margin-bottom: 4px;">No Inventory Logs Recorded</div>
                            <div style="font-size: 12px;">Stock changes and shipments will automatically be logged here.</div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($logs as $log): ?>
                        <?php
                            $diff = (int) $log->quantity_change;
                            $diffStr = $diff > 0 ? "+{$diff}" : (string) $diff;
                            $diffColor = $diff > 0 ? '#10B981' : ($diff < 0 ? '#EF4444' : '#9CA3AF');

                            $typeBadge = match ($log->change_type) {
                                'restock' => ['bg' => 'rgba(16, 185, 129, 0.15)', 'color' => '#34D399', 'border' => 'rgba(16, 185, 129, 0.3)', 'label' => 'Restock'],
                                'sale' => ['bg' => 'rgba(168, 85, 247, 0.15)', 'color' => '#C084FC', 'border' => 'rgba(168, 85, 247, 0.3)', 'label' => 'Sale'],
                                'return' => ['bg' => 'rgba(245, 158, 11, 0.15)', 'color' => '#FBBF24', 'border' => 'rgba(245, 158, 11, 0.3)', 'label' => 'Return'],
                                default => ['bg' => 'rgba(37, 99, 235, 0.15)', 'color' => '#60A5FA', 'border' => 'rgba(37, 99, 235, 0.3)', 'label' => ucfirst($log->change_type)],
                            };
                        ?>
                        <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.03); transition: background 0.1s;" onmouseover="this.style.background='rgba(255, 255, 255, 0.02)'" onmouseout="this.style.background='transparent'">
                            <!-- Timestamp -->
                            <td style="padding: 14px 20px; color: var(--admin-muted); font-size: 12px; font-family: monospace;">
                                <?= date('Y-m-d H:i:s', strtotime($log->created_at)) ?>
                            </td>

                            <!-- Product & SKU -->
                            <td style="padding: 14px 16px;">
                                <div style="font-weight: 600; color: #FFF; font-size: 13px;">
                                    <?= \App\Core\View::e($log->product_name ?? 'Product #' . $log->product_id) ?>
                                    <?php if (!empty($log->variant_name)): ?>
                                        <span style="font-size: 11px; color: #60A5FA;">(<?= \App\Core\View::e($log->variant_name) ?>)</span>
                                    <?php endif; ?>
                                </div>
                                <div style="font-size: 11px; color: var(--admin-muted); font-family: monospace;">
                                    SKU: <?= \App\Core\View::e($log->sku ?? '—') ?>
                                </div>
                            </td>

                            <!-- Type Badge -->
                            <td style="padding: 14px 16px; text-align: center;">
                                <span style="background: <?= $typeBadge['bg'] ?>; color: <?= $typeBadge['color'] ?>; border: 1px solid <?= $typeBadge['border'] ?>; font-size: 11px; font-weight: 600; padding: 2px 8px; border-radius: 9999px;">
                                    <?= $typeBadge['label'] ?>
                                </span>
                            </td>

                            <!-- Shift (+ / -) -->
                            <td style="padding: 14px 16px; text-align: center;">
                                <span style="font-size: 13px; font-weight: 700; color: <?= $diffColor ?>; font-family: monospace;">
                                    <?= $diffStr ?>
                                </span>
                            </td>

                            <!-- Transition -->
                            <td style="padding: 14px 16px; text-align: center; color: var(--admin-muted); font-size: 12px; font-family: monospace;">
                                <?= (int) $log->previous_stock ?> &rarr; <strong style="color: #FFF;"><?= (int) $log->current_stock ?></strong>
                            </td>

                            <!-- Reason & Triggered By -->
                            <td style="padding: 14px 20px;">
                                <div style="color: #FFF; font-size: 12px;">
                                    <?= \App\Core\View::e($log->reason) ?>
                                </div>
                                <div style="font-size: 11px; color: var(--admin-muted); margin-top: 2px;">
                                    By: <?= \App\Core\View::e($log->admin_name ?? 'Automated System') ?>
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
                    <a href="?page=<?= $currentPage - 1 ?>&search=<?= urlencode($filters['search'] ?? '') ?>&change_type=<?= urlencode($filters['change_type'] ?? '') ?>" style="background: var(--admin-surface); border: 1px solid var(--admin-border); color: #FFF; padding: 6px 12px; border-radius: 6px; font-size: 12px; text-decoration: none;">
                        &laquo; Previous
                    </a>
                <?php endif; ?>
                <?php if ($currentPage < $totalPages): ?>
                    <a href="?page=<?= $currentPage + 1 ?>&search=<?= urlencode($filters['search'] ?? '') ?>&change_type=<?= urlencode($filters['change_type'] ?? '') ?>" style="background: var(--admin-surface); border: 1px solid var(--admin-border); color: #FFF; padding: 6px 12px; border-radius: 6px; font-size: 12px; text-decoration: none;">
                        Next &raquo;
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
