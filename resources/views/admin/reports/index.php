<?php
/**
 * Admin Tabbed Reports Center View
 * Phase 14 — Step 43 (PRD Sections 76, 100, 151 & Worklog Step 43)
 */
$type = $activeType ?? 'revenue';
$rows = $reportData['rows'] ?? [];
$totals = $reportData['totals'] ?? [];

// Build export URL preserving current filters
$exportParams = array_merge(['type' => $type], array_filter($filters ?? []));
$exportUrl = '/admin/reports/export?' . http_build_query($exportParams);
?>

<div style="max-width: 1440px; margin: 0 auto; display: flex; flex-direction: column; gap: 24px;">

    <!-- Top Header & Actions -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px;">
        <div>
            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                <h1 style="font-size: 24px; font-weight: 700; color: #FFFFFF; letter-spacing: -0.02em;">
                    Reporting &amp; Export Center
                </h1>
                <span style="font-size: 11px; background: rgba(16, 185, 129, 0.15); color: #34D399; border: 1px solid rgba(16, 185, 129, 0.3); padding: 2px 8px; border-radius: 9999px; font-weight: 600;">
                    RFC-4180 CSV READY
                </span>
            </div>
            <p style="font-size: 13px; color: var(--admin-muted);">
                Generate, filter, and export detailed business reports formatted with Excel-compatible UTF-8 BOM encoding.
            </p>
        </div>
        <div style="display: flex; gap: 10px; align-items: center;">
            <a href="/admin/analytics" style="background: rgba(255, 255, 255, 0.06); border: 1px solid var(--admin-border); color: #E6EDF3; padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 500; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; transition: background 0.15s;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                Analytics Overview
            </a>
            <a href="<?= \App\Core\View::e($exportUrl) ?>" style="background: #10B981; color: #FFFFFF; padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3); transition: background 0.15s;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                Export to CSV
            </a>
        </div>
    </div>

    <!-- 6-Tab Navigation Bar (PRD Section 100) -->
    <div style="display: flex; gap: 4px; border-bottom: 1px solid var(--admin-border); overflow-x: auto; padding-bottom: 2px;">
        <?php
        $tabs = [
            'revenue' => ['label' => 'Revenue Report', 'icon' => '৳'],
            'sales' => ['label' => 'Item Sales', 'icon' => '📊'],
            'orders' => ['label' => 'Orders & Fulfillment', 'icon' => '🛒'],
            'products' => ['label' => 'Product Performance', 'icon' => '📦'],
            'customers' => ['label' => 'Customer Acquisition', 'icon' => '👥'],
            'inventory' => ['label' => 'Inventory & Valuation', 'icon' => '📈'],
        ];
        foreach ($tabs as $k => $t):
            $isActive = ($type === $k);
        ?>
            <a href="/admin/reports?type=<?= $k ?>" style="padding: 10px 18px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; border-radius: 8px 8px 0 0; white-space: nowrap; border-bottom: 2px solid <?= $isActive ? 'var(--admin-accent)' : 'transparent' ?>; color: <?= $isActive ? '#FFFFFF' : 'var(--admin-muted)' ?>; background: <?= $isActive ? 'rgba(37, 99, 235, 0.08)' : 'transparent' ?>; transition: all 0.15s;">
                <span><?= $t['icon'] ?></span>
                <?= $t['label'] ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Contextual Filter Form -->
    <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 18px 20px;">
        <form method="GET" action="/admin/reports" style="display: flex; flex-wrap: wrap; gap: 14px; align-items: flex-end;">
            <input type="hidden" name="type" value="<?= \App\Core\View::e($type) ?>">

            <?php if (in_array($type, ['revenue', 'sales', 'orders', 'products', 'customers'], true)): ?>
                <!-- Start Date -->
                <div style="display: flex; flex-direction: column; gap: 6px;">
                    <label style="font-size: 11px; font-weight: 600; text-transform: uppercase; color: var(--admin-muted);">Start Date</label>
                    <input type="date" name="start_date" value="<?= \App\Core\View::e($filters['start_date'] ?? '') ?>" style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 8px 12px; border-radius: 6px; font-size: 13px; outline: none;">
                </div>

                <!-- End Date -->
                <div style="display: flex; flex-direction: column; gap: 6px;">
                    <label style="font-size: 11px; font-weight: 600; text-transform: uppercase; color: var(--admin-muted);">End Date</label>
                    <input type="date" name="end_date" value="<?= \App\Core\View::e($filters['end_date'] ?? '') ?>" style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 8px 12px; border-radius: 6px; font-size: 13px; outline: none;">
                </div>
            <?php endif; ?>

            <?php if (in_array($type, ['revenue', 'sales'], true)): ?>
                <!-- Group By -->
                <div style="display: flex; flex-direction: column; gap: 6px;">
                    <label style="font-size: 11px; font-weight: 600; text-transform: uppercase; color: var(--admin-muted);">Interval</label>
                    <select name="group_by" style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 8px 12px; border-radius: 6px; font-size: 13px; outline: none;">
                        <option value="daily" <?= ($filters['group_by'] ?? '') === 'daily' ? 'selected' : '' ?>>Daily</option>
                        <option value="monthly" <?= ($filters['group_by'] ?? '') === 'monthly' ? 'selected' : '' ?>>Monthly</option>
                    </select>
                </div>
            <?php endif; ?>

            <?php if ($type === 'orders'): ?>
                <!-- Order Status -->
                <div style="display: flex; flex-direction: column; gap: 6px;">
                    <label style="font-size: 11px; font-weight: 600; text-transform: uppercase; color: var(--admin-muted);">Order Status</label>
                    <select name="order_status" style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 8px 12px; border-radius: 6px; font-size: 13px; outline: none;">
                        <option value="">All Statuses</option>
                        <option value="pending" <?= ($filters['order_status'] ?? '') === 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="processing" <?= ($filters['order_status'] ?? '') === 'processing' ? 'selected' : '' ?>>Processing</option>
                        <option value="shipped" <?= ($filters['order_status'] ?? '') === 'shipped' ? 'selected' : '' ?>>Shipped</option>
                        <option value="delivered" <?= ($filters['order_status'] ?? '') === 'delivered' ? 'selected' : '' ?>>Delivered</option>
                        <option value="cancelled" <?= ($filters['order_status'] ?? '') === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                    </select>
                </div>

                <!-- Payment Method -->
                <div style="display: flex; flex-direction: column; gap: 6px;">
                    <label style="font-size: 11px; font-weight: 600; text-transform: uppercase; color: var(--admin-muted);">Payment</label>
                    <select name="payment_method" style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 8px 12px; border-radius: 6px; font-size: 13px; outline: none;">
                        <option value="">All Payment Methods</option>
                        <option value="zinipay" <?= ($filters['payment_method'] ?? '') === 'zinipay' ? 'selected' : '' ?>>ZiniPay (bKash/Nagad/Cards)</option>
                        <option value="cod" <?= ($filters['payment_method'] ?? '') === 'cod' ? 'selected' : '' ?>>Cash on Delivery (COD)</option>
                    </select>
                </div>
            <?php endif; ?>

            <?php if (in_array($type, ['products', 'inventory'], true)): ?>
                <!-- Category Filter -->
                <div style="display: flex; flex-direction: column; gap: 6px;">
                    <label style="font-size: 11px; font-weight: 600; text-transform: uppercase; color: var(--admin-muted);">Category</label>
                    <select name="category_id" style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 8px 12px; border-radius: 6px; font-size: 13px; outline: none;">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $cat): 
                            $cId = is_object($cat) ? $cat->id : $cat['id'];
                            $cName = is_object($cat) ? $cat->name : $cat['name'];
                        ?>
                            <option value="<?= $cId ?>" <?= ($filters['category_id'] ?? null) == $cId ? 'selected' : '' ?>>
                                <?= \App\Core\View::e($cName) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>

            <?php if ($type === 'inventory'): ?>
                <!-- Stock Status Filter -->
                <div style="display: flex; flex-direction: column; gap: 6px;">
                    <label style="font-size: 11px; font-weight: 600; text-transform: uppercase; color: var(--admin-muted);">Stock Filter</label>
                    <select name="stock_status" style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 8px 12px; border-radius: 6px; font-size: 13px; outline: none;">
                        <option value="">All Inventory</option>
                        <option value="low_stock" <?= ($filters['stock_status'] ?? '') === 'low_stock' ? 'selected' : '' ?>>Low Stock Alert</option>
                        <option value="out_of_stock" <?= ($filters['stock_status'] ?? '') === 'out_of_stock' ? 'selected' : '' ?>>Out of Stock</option>
                        <option value="in_stock" <?= ($filters['stock_status'] ?? '') === 'in_stock' ? 'selected' : '' ?>>In Stock</option>
                    </select>
                </div>
            <?php endif; ?>

            <!-- Submit and Reset Buttons -->
            <div style="display: flex; gap: 8px; align-items: center;">
                <button type="submit" style="background: var(--admin-accent); color: #FFFFFF; border: none; padding: 8px 16px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer;">
                    Filter
                </button>
                <a href="/admin/reports?type=<?= \App\Core\View::e($type) ?>" style="color: var(--admin-muted); text-decoration: none; font-size: 13px; padding: 8px 10px;">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Summary Metrics Cards for Active Report -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px;">
        <?php if ($type === 'revenue'): ?>
            <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 10px; padding: 16px;">
                <div style="font-size: 11px; color: var(--admin-muted); font-weight: 600; text-transform: uppercase;">Total Orders</div>
                <div style="font-size: 20px; font-weight: 700; color: #FFF; margin-top: 4px;"><?= number_format((int)($totals['total_orders'] ?? 0)) ?></div>
            </div>
            <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 10px; padding: 16px;">
                <div style="font-size: 11px; color: var(--admin-muted); font-weight: 600; text-transform: uppercase;">Gross Subtotal</div>
                <div style="font-size: 20px; font-weight: 700; color: #FFF; margin-top: 4px;">৳<?= number_format((float)($totals['gross_subtotal'] ?? 0), 2) ?></div>
            </div>
            <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 10px; padding: 16px;">
                <div style="font-size: 11px; color: #EF4444; font-weight: 600; text-transform: uppercase;">Discounts Given</div>
                <div style="font-size: 20px; font-weight: 700; color: #EF4444; margin-top: 4px;">-৳<?= number_format((float)($totals['total_discounts'] ?? 0), 2) ?></div>
            </div>
            <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 10px; padding: 16px;">
                <div style="font-size: 11px; color: #60A5FA; font-weight: 600; text-transform: uppercase;">Shipping Billed</div>
                <div style="font-size: 20px; font-weight: 700; color: #60A5FA; margin-top: 4px;">৳<?= number_format((float)($totals['total_shipping'] ?? 0), 2) ?></div>
            </div>
            <div style="background: rgba(16, 185, 129, 0.08); border: 1px solid rgba(16, 185, 129, 0.25); border-radius: 10px; padding: 16px;">
                <div style="font-size: 11px; color: #34D399; font-weight: 700; text-transform: uppercase;">Net Revenue</div>
                <div style="font-size: 22px; font-weight: 700; color: #10B981; margin-top: 4px;">৳<?= number_format((float)($totals['net_revenue'] ?? 0), 2) ?></div>
            </div>

        <?php elseif ($type === 'sales'): ?>
            <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 10px; padding: 16px;">
                <div style="font-size: 11px; color: var(--admin-muted); font-weight: 600; text-transform: uppercase;">Line Items Sold</div>
                <div style="font-size: 20px; font-weight: 700; color: #FFF; margin-top: 4px;"><?= number_format((int)($totals['items_count'] ?? 0)) ?></div>
            </div>
            <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 10px; padding: 16px;">
                <div style="font-size: 11px; color: #60A5FA; font-weight: 600; text-transform: uppercase;">Units Sold</div>
                <div style="font-size: 20px; font-weight: 700; color: #60A5FA; margin-top: 4px;"><?= number_format((int)($totals['units_sold'] ?? 0)) ?> pcs</div>
            </div>
            <div style="background: rgba(16, 185, 129, 0.08); border: 1px solid rgba(16, 185, 129, 0.25); border-radius: 10px; padding: 16px;">
                <div style="font-size: 11px; color: #34D399; font-weight: 700; text-transform: uppercase;">Total Sales Volume</div>
                <div style="font-size: 22px; font-weight: 700; color: #10B981; margin-top: 4px;">৳<?= number_format((float)($totals['total_sales'] ?? 0), 2) ?></div>
            </div>

        <?php elseif ($type === 'orders'): ?>
            <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 10px; padding: 16px;">
                <div style="font-size: 11px; color: var(--admin-muted); font-weight: 600; text-transform: uppercase;">Orders Filtered</div>
                <div style="font-size: 20px; font-weight: 700; color: #FFF; margin-top: 4px;"><?= number_format((int)($totals['total_orders'] ?? 0)) ?></div>
            </div>
            <div style="background: rgba(16, 185, 129, 0.08); border: 1px solid rgba(16, 185, 129, 0.25); border-radius: 10px; padding: 16px;">
                <div style="font-size: 11px; color: #34D399; font-weight: 700; text-transform: uppercase;">Total Order Value</div>
                <div style="font-size: 22px; font-weight: 700; color: #10B981; margin-top: 4px;">৳<?= number_format((float)($totals['total_amount'] ?? 0), 2) ?></div>
            </div>

        <?php elseif ($type === 'products'): ?>
            <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 10px; padding: 16px;">
                <div style="font-size: 11px; color: var(--admin-muted); font-weight: 600; text-transform: uppercase;">Active Products</div>
                <div style="font-size: 20px; font-weight: 700; color: #FFF; margin-top: 4px;"><?= number_format((int)($totals['total_products'] ?? 0)) ?> / 50 cap</div>
            </div>
            <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 10px; padding: 16px;">
                <div style="font-size: 11px; color: #60A5FA; font-weight: 600; text-transform: uppercase;">Total Units Sold</div>
                <div style="font-size: 20px; font-weight: 700; color: #60A5FA; margin-top: 4px;"><?= number_format((int)($totals['total_sales'] ?? 0)) ?> pcs</div>
            </div>
            <div style="background: rgba(16, 185, 129, 0.08); border: 1px solid rgba(16, 185, 129, 0.25); border-radius: 10px; padding: 16px;">
                <div style="font-size: 11px; color: #34D399; font-weight: 700; text-transform: uppercase;">Catalog Revenue</div>
                <div style="font-size: 22px; font-weight: 700; color: #10B981; margin-top: 4px;">৳<?= number_format((float)($totals['total_revenue'] ?? 0), 2) ?></div>
            </div>

        <?php elseif ($type === 'customers'): ?>
            <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 10px; padding: 16px;">
                <div style="font-size: 11px; color: var(--admin-muted); font-weight: 600; text-transform: uppercase;">Customers Tracked</div>
                <div style="font-size: 20px; font-weight: 700; color: #FFF; margin-top: 4px;"><?= number_format((int)($totals['total_customers'] ?? 0)) ?></div>
            </div>
            <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 10px; padding: 16px;">
                <div style="font-size: 11px; color: #60A5FA; font-weight: 600; text-transform: uppercase;">Cumulative Spent (LTV)</div>
                <div style="font-size: 20px; font-weight: 700; color: #60A5FA; margin-top: 4px;">৳<?= number_format((float)($totals['total_spent_all'] ?? 0), 2) ?></div>
            </div>
            <div style="background: rgba(168, 85, 247, 0.08); border: 1px solid rgba(168, 85, 247, 0.25); border-radius: 10px; padding: 16px;">
                <div style="font-size: 11px; color: #C084FC; font-weight: 700; text-transform: uppercase;">Average Order Value</div>
                <div style="font-size: 22px; font-weight: 700; color: #C084FC; margin-top: 4px;">৳<?= number_format((float)($totals['overall_aov'] ?? 0), 2) ?></div>
            </div>

        <?php elseif ($type === 'inventory'): ?>
            <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 10px; padding: 16px;">
                <div style="font-size: 11px; color: var(--admin-muted); font-weight: 600; text-transform: uppercase;">Total In Stock Units</div>
                <div style="font-size: 20px; font-weight: 700; color: #FFF; margin-top: 4px;"><?= number_format((int)($totals['total_units'] ?? 0)) ?> pcs</div>
            </div>
            <div style="background: rgba(16, 185, 129, 0.08); border: 1px solid rgba(16, 185, 129, 0.25); border-radius: 10px; padding: 16px;">
                <div style="font-size: 11px; color: #34D399; font-weight: 700; text-transform: uppercase;">Inventory Valuation</div>
                <div style="font-size: 22px; font-weight: 700; color: #10B981; margin-top: 4px;">৳<?= number_format((float)($totals['total_valuation'] ?? 0), 2) ?></div>
            </div>
            <div style="background: rgba(245, 158, 11, 0.08); border: 1px solid rgba(245, 158, 11, 0.25); border-radius: 10px; padding: 16px;">
                <div style="font-size: 11px; color: #FBBF24; font-weight: 700; text-transform: uppercase;">Low Stock Warnings</div>
                <div style="font-size: 20px; font-weight: 700; color: #F59E0B; margin-top: 4px;"><?= number_format((int)($totals['low_stock_count'] ?? 0)) ?></div>
            </div>
            <div style="background: rgba(239, 68, 68, 0.08); border: 1px solid rgba(239, 68, 68, 0.25); border-radius: 10px; padding: 16px;">
                <div style="font-size: 11px; color: #F87171; font-weight: 700; text-transform: uppercase;">Out of Stock Items</div>
                <div style="font-size: 20px; font-weight: 700; color: #EF4444; margin-top: 4px;"><?= number_format((int)($totals['out_of_stock_count'] ?? 0)) ?></div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Data Presentation Table -->
    <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 24px; overflow: hidden;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <h2 style="font-size: 16px; font-weight: 600; color: #FFFFFF;">
                <?= count($rows) ?> records found
            </h2>
            <span style="font-size: 12px; color: var(--admin-muted);">
                Showing aggregated data according to current filters
            </span>
        </div>

        <?php if (empty($rows)): ?>
            <div style="text-align: center; padding: 48px; color: var(--admin-muted);">
                <div style="font-size: 36px; margin-bottom: 8px;">📊</div>
                <div style="font-weight: 600; font-size: 15px; color: #FFF;">No Data Available</div>
                <p style="font-size: 13px; margin-top: 4px;">No records match your selected filter criteria.</p>
            </div>
        <?php else: ?>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
                    
                    <?php if ($type === 'revenue'): ?>
                        <thead>
                            <tr style="border-bottom: 1px solid var(--admin-border); color: var(--admin-muted); font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em;">
                                <th style="padding: 12px 14px;">Period</th>
                                <th style="padding: 12px 14px; text-align: center;">Orders</th>
                                <th style="padding: 12px 14px; text-align: right;">Gross Subtotal</th>
                                <th style="padding: 12px 14px; text-align: right;">Discounts</th>
                                <th style="padding: 12px 14px; text-align: right;">Shipping</th>
                                <th style="padding: 12px 14px; text-align: right;">Net Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rows as $r): ?>
                                <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.04);">
                                    <td style="padding: 14px; font-weight: 600; color: #FFFFFF;"><?= \App\Core\View::e($r['period']) ?></td>
                                    <td style="padding: 14px; text-align: center; color: var(--admin-muted);"><?= number_format((int)$r['orders_count']) ?></td>
                                    <td style="padding: 14px; text-align: right; color: #E6EDF3;">৳<?= number_format((float)$r['subtotal_sum'], 2) ?></td>
                                    <td style="padding: 14px; text-align: right; color: #EF4444;">-৳<?= number_format((float)$r['discount_sum'], 2) ?></td>
                                    <td style="padding: 14px; text-align: right; color: #60A5FA;">৳<?= number_format((float)$r['shipping_sum'], 2) ?></td>
                                    <td style="padding: 14px; text-align: right; font-weight: 700; color: #10B981;">৳<?= number_format((float)$r['net_revenue'], 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    <?php elseif ($type === 'sales'): ?>
                        <thead>
                            <tr style="border-bottom: 1px solid var(--admin-border); color: var(--admin-muted); font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em;">
                                <th style="padding: 12px 14px;">Product Name</th>
                                <th style="padding: 12px 14px;">SKU</th>
                                <th style="padding: 12px 14px;">Category</th>
                                <th style="padding: 12px 14px; text-align: center;">Units Sold</th>
                                <th style="padding: 12px 14px; text-align: right;">Unit Price</th>
                                <th style="padding: 12px 14px; text-align: right;">Total Sales</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rows as $r): ?>
                                <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.04);">
                                    <td style="padding: 14px; font-weight: 600; color: #FFFFFF;"><?= \App\Core\View::e($r['product_name']) ?></td>
                                    <td style="padding: 14px; font-family: monospace; font-size: 12px; color: var(--admin-muted);"><?= \App\Core\View::e($r['sku'] ?? 'N/A') ?></td>
                                    <td style="padding: 14px; color: var(--admin-muted);"><?= \App\Core\View::e($r['category_name'] ?? 'Uncategorized') ?></td>
                                    <td style="padding: 14px; text-align: center; font-weight: 600; color: #60A5FA;"><?= number_format((int)$r['units_sold']) ?> pcs</td>
                                    <td style="padding: 14px; text-align: right; color: #E6EDF3;">৳<?= number_format((float)$r['avg_price'], 2) ?></td>
                                    <td style="padding: 14px; text-align: right; font-weight: 700; color: #10B981;">৳<?= number_format((float)$r['total_sales'], 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    <?php elseif ($type === 'orders'): ?>
                        <thead>
                            <tr style="border-bottom: 1px solid var(--admin-border); color: var(--admin-muted); font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em;">
                                <th style="padding: 12px 14px;">Order #</th>
                                <th style="padding: 12px 14px;">Customer</th>
                                <th style="padding: 12px 14px;">District</th>
                                <th style="padding: 12px 14px; text-align: center;">Items</th>
                                <th style="padding: 12px 14px; text-align: right;">Total Amount</th>
                                <th style="padding: 12px 14px; text-align: center;">Payment</th>
                                <th style="padding: 12px 14px; text-align: center;">Order Status</th>
                                <th style="padding: 12px 14px; text-align: right;">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rows as $r): ?>
                                <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.04);">
                                    <td style="padding: 14px; font-weight: 600;">
                                        <a href="/admin/orders/<?= $r['id'] ?>" style="color: var(--admin-accent); text-decoration: none;">
                                            <?= \App\Core\View::e($r['order_number']) ?>
                                        </a>
                                    </td>
                                    <td style="padding: 14px;">
                                        <div style="font-weight: 500; color: #FFF;"><?= \App\Core\View::e($r['customer_name']) ?></div>
                                        <div style="font-size: 11px; color: var(--admin-muted);"><?= \App\Core\View::e($r['customer_phone'] ?? $r['customer_email']) ?></div>
                                    </td>
                                    <td style="padding: 14px; color: var(--admin-muted);"><?= \App\Core\View::e($r['shipping_district'] ?? 'N/A') ?></td>
                                    <td style="padding: 14px; text-align: center; color: var(--admin-muted);"><?= (int)$r['items_count'] ?></td>
                                    <td style="padding: 14px; text-align: right; font-weight: 700; color: #10B981;">৳<?= number_format((float)$r['total_amount'], 2) ?></td>
                                    <td style="padding: 14px; text-align: center;">
                                        <span style="font-size: 11px; padding: 2px 8px; border-radius: 4px; font-weight: 600; text-transform: uppercase; background: <?= $r['payment_method'] === 'zinipay' ? 'rgba(37, 99, 235, 0.15)' : 'rgba(245, 158, 11, 0.15)' ?>; color: <?= $r['payment_method'] === 'zinipay' ? '#60A5FA' : '#FBBF24' ?>;">
                                            <?= \App\Core\View::e($r['payment_method']) ?>
                                        </span>
                                    </td>
                                    <td style="padding: 14px; text-align: center;">
                                        <span style="font-size: 11px; padding: 2px 8px; border-radius: 4px; font-weight: 600; text-transform: uppercase; background: rgba(255, 255, 255, 0.08); color: #E6EDF3;">
                                            <?= \App\Core\View::e($r['order_status']) ?>
                                        </span>
                                    </td>
                                    <td style="padding: 14px; text-align: right; color: var(--admin-muted); font-size: 12px;"><?= date('d M Y, H:i', strtotime($r['created_at'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    <?php elseif ($type === 'products'): ?>
                        <thead>
                            <tr style="border-bottom: 1px solid var(--admin-border); color: var(--admin-muted); font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em;">
                                <th style="padding: 12px 14px;">Product Name</th>
                                <th style="padding: 12px 14px;">SKU</th>
                                <th style="padding: 12px 14px;">Category</th>
                                <th style="padding: 12px 14px; text-align: right;">Unit Price</th>
                                <th style="padding: 12px 14px; text-align: center;">Stock</th>
                                <th style="padding: 12px 14px; text-align: center;">Units Sold</th>
                                <th style="padding: 12px 14px; text-align: right;">Revenue Generated</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rows as $r): ?>
                                <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.04);">
                                    <td style="padding: 14px;">
                                        <div style="font-weight: 600; color: #FFF;"><?= \App\Core\View::e($r['name']) ?></div>
                                        <div style="font-size: 11px; color: var(--admin-muted);"><?= (int)$r['views_count'] ?> views • <?= (int)$r['reviews_count'] ?> reviews (★<?= $r['rating'] ?>)</div>
                                    </td>
                                    <td style="padding: 14px; font-family: monospace; font-size: 12px; color: var(--admin-muted);"><?= \App\Core\View::e($r['sku'] ?? 'N/A') ?></td>
                                    <td style="padding: 14px; color: var(--admin-muted);"><?= \App\Core\View::e($r['category_name'] ?? 'N/A') ?></td>
                                    <td style="padding: 14px; text-align: right; color: #E6EDF3;">৳<?= number_format((float)($r['sale_price'] ?? $r['price']), 2) ?></td>
                                    <td style="padding: 14px; text-align: center;">
                                        <span style="font-weight: 600; color: <?= (int)$r['stock'] <= 5 ? '#EF4444' : '#E6EDF3' ?>;">
                                            <?= (int)$r['stock'] ?>
                                        </span>
                                    </td>
                                    <td style="padding: 14px; text-align: center; font-weight: 600; color: #60A5FA;"><?= number_format((int)$r['sales_count']) ?> pcs</td>
                                    <td style="padding: 14px; text-align: right; font-weight: 700; color: #10B981;">৳<?= number_format((float)$r['revenue'], 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    <?php elseif ($type === 'customers'): ?>
                        <thead>
                            <tr style="border-bottom: 1px solid var(--admin-border); color: var(--admin-muted); font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em;">
                                <th style="padding: 12px 14px;">Customer Name</th>
                                <th style="padding: 12px 14px;">Contact</th>
                                <th style="padding: 12px 14px; text-align: center;">Status</th>
                                <th style="padding: 12px 14px; text-align: center;">Orders Placed</th>
                                <th style="padding: 12px 14px; text-align: right;">Total Spent (LTV)</th>
                                <th style="padding: 12px 14px; text-align: right;">AOV</th>
                                <th style="padding: 12px 14px; text-align: right;">Last Order</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rows as $r): ?>
                                <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.04);">
                                    <td style="padding: 14px;">
                                        <div style="font-weight: 600; color: #FFF;"><?= \App\Core\View::e($r['name']) ?></div>
                                        <div style="font-size: 11px; color: var(--admin-muted);">Joined <?= date('d M Y', strtotime($r['registered_at'])) ?></div>
                                    </td>
                                    <td style="padding: 14px;">
                                        <div style="color: #E6EDF3; font-size: 12px;"><?= \App\Core\View::e($r['email']) ?></div>
                                        <div style="color: var(--admin-muted); font-size: 11px;"><?= \App\Core\View::e($r['phone'] ?? 'N/A') ?></div>
                                    </td>
                                    <td style="padding: 14px; text-align: center;">
                                        <span style="font-size: 11px; padding: 2px 8px; border-radius: 4px; font-weight: 600; text-transform: uppercase; background: <?= $r['status'] === 'active' ? 'rgba(16, 185, 129, 0.15)' : 'rgba(239, 68, 68, 0.15)' ?>; color: <?= $r['status'] === 'active' ? '#34D399' : '#F87171' ?>;">
                                            <?= \App\Core\View::e($r['status']) ?>
                                        </span>
                                    </td>
                                    <td style="padding: 14px; text-align: center; font-weight: 600; color: #60A5FA;"><?= (int)$r['orders_count'] ?></td>
                                    <td style="padding: 14px; text-align: right; font-weight: 700; color: #10B981;">৳<?= number_format((float)$r['total_spent'], 2) ?></td>
                                    <td style="padding: 14px; text-align: right; color: #C084FC; font-weight: 600;">৳<?= number_format((float)$r['aov'], 2) ?></td>
                                    <td style="padding: 14px; text-align: right; color: var(--admin-muted); font-size: 12px;"><?= $r['last_order_date'] ? date('d M Y', strtotime($r['last_order_date'])) : 'Never' ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    <?php elseif ($type === 'inventory'): ?>
                        <thead>
                            <tr style="border-bottom: 1px solid var(--admin-border); color: var(--admin-muted); font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em;">
                                <th style="padding: 12px 14px;">Product</th>
                                <th style="padding: 12px 14px;">SKU</th>
                                <th style="padding: 12px 14px;">Category</th>
                                <th style="padding: 12px 14px; text-align: center;">Stock</th>
                                <th style="padding: 12px 14px; text-align: center;">Low Threshold</th>
                                <th style="padding: 12px 14px; text-align: right;">Unit Price</th>
                                <th style="padding: 12px 14px; text-align: right;">Inventory Valuation</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rows as $r): 
                                $isLow = (int)$r['stock'] <= (int)$r['low_stock_threshold'];
                                $isOut = (int)$r['stock'] <= 0;
                            ?>
                                <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.04);">
                                    <td style="padding: 14px;">
                                        <div style="font-weight: 600; color: #FFF;"><?= \App\Core\View::e($r['name']) ?></div>
                                        <div style="font-size: 11px; color: var(--admin-muted);"><?= strtoupper($r['condition'] ?? 'BRAND_NEW') ?></div>
                                    </td>
                                    <td style="padding: 14px; font-family: monospace; font-size: 12px; color: var(--admin-muted);"><?= \App\Core\View::e($r['sku'] ?? 'N/A') ?></td>
                                    <td style="padding: 14px; color: var(--admin-muted);"><?= \App\Core\View::e($r['category_name'] ?? 'N/A') ?></td>
                                    <td style="padding: 14px; text-align: center;">
                                        <span style="font-weight: 700; font-size: 14px; color: <?= $isOut ? '#EF4444' : ($isLow ? '#F59E0B' : '#10B981') ?>;">
                                            <?= (int)$r['stock'] ?>
                                        </span>
                                        <?php if ($isOut): ?>
                                            <div style="font-size: 10px; color: #EF4444; font-weight: 700; text-transform: uppercase;">Out of Stock</div>
                                        <?php elseif ($isLow): ?>
                                            <div style="font-size: 10px; color: #F59E0B; font-weight: 700; text-transform: uppercase;">Low Stock</div>
                                        <?php endif; ?>
                                    </td>
                                    <td style="padding: 14px; text-align: center; color: var(--admin-muted);"><?= (int)$r['low_stock_threshold'] ?></td>
                                    <td style="padding: 14px; text-align: right; color: #E6EDF3;">৳<?= number_format((float)$r['unit_price'], 2) ?></td>
                                    <td style="padding: 14px; text-align: right; font-weight: 700; color: #10B981;">৳<?= number_format((float)$r['valuation'], 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    <?php endif; ?>

                </table>
            </div>
        <?php endif; ?>
    </div>

</div>
