<?php
/**
 * Admin Tabbed Reports Center View — Nexora Light Theme
 */
$type = $activeType ?? 'revenue';
$rows = $reportData['rows'] ?? [];
$totals = $reportData['totals'] ?? [];

$exportParams = array_merge(['type' => $type], array_filter($filters ?? []));
$exportUrl = '/admin/reports/export?' . http_build_query($exportParams);

$tabs = [
    'revenue'   => ['label' => 'Revenue',    'icon' => '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>'],
    'sales'     => ['label' => 'Item Sales',  'icon' => '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>'],
    'orders'    => ['label' => 'Orders',      'icon' => '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>'],
    'products'  => ['label' => 'Products',    'icon' => '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>'],
    'customers' => ['label' => 'Customers',   'icon' => '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>'],
    'inventory' => ['label' => 'Inventory',   'icon' => '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>'],
];
?>

<div style="max-width:1440px;margin:0 auto;display:flex;flex-direction:column;gap:24px;">

    <!-- Header -->
    <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:16px;">
        <div>
            <h1 style="font-size:22px;font-weight:700;color:var(--admin-text);letter-spacing:-0.02em;margin:0 0 4px;">
                Reporting &amp; Export Center
            </h1>
            <p style="font-size:13px;color:var(--admin-muted);margin:0;">
                Generate, filter, and export detailed business reports with RFC-4180 CSV encoding.
            </p>
        </div>
        <div style="display:flex;gap:10px;align-items:center;">
            <a href="/admin/analytics"
               style="display:inline-flex;align-items:center;gap:6px;padding:8px 14px;border:1px solid var(--admin-border);border-radius:8px;font-size:13px;font-weight:500;color:var(--admin-text);text-decoration:none;background:var(--admin-surface);">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                Analytics
            </a>
            <a href="<?= \App\Core\View::e($exportUrl) ?>"
               style="display:inline-flex;align-items:center;gap:6px;padding:8px 16px;background:var(--admin-accent);color:#fff;border-radius:8px;font-size:13px;font-weight:600;text-decoration:none;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                Export to CSV
            </a>
        </div>
    </div>

    <!-- Tab Navigation -->
    <div style="background:var(--admin-surface);border:1px solid var(--admin-border);border-radius:10px;padding:6px;display:flex;gap:4px;flex-wrap:wrap;">
        <?php foreach ($tabs as $k => $t):
            $isActive = ($type === $k);
        ?>
            <a href="/admin/reports?type=<?= $k ?>"
               style="display:inline-flex;align-items:center;gap:6px;padding:8px 14px;border-radius:7px;font-size:13px;font-weight:600;text-decoration:none;white-space:nowrap;transition:all 0.15s;
                      background:<?= $isActive ? 'var(--admin-accent)' : 'transparent' ?>;
                      color:<?= $isActive ? '#fff' : 'var(--admin-muted)' ?>;">
                <?= $t['icon'] ?>
                <?= $t['label'] ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Filters -->
    <div style="background:var(--admin-surface);border:1px solid var(--admin-border);border-radius:12px;padding:18px 20px;">
        <form method="GET" action="/admin/reports" style="display:flex;flex-wrap:wrap;gap:14px;align-items:flex-end;">
            <input type="hidden" name="type" value="<?= \App\Core\View::e($type) ?>">

            <?php if (in_array($type, ['revenue','sales','orders','products','customers'], true)): ?>
                <div style="display:flex;flex-direction:column;gap:5px;">
                    <label style="font-size:11px;font-weight:600;color:var(--admin-muted);text-transform:uppercase;">Start Date</label>
                    <input type="date" name="start_date" value="<?= \App\Core\View::e($filters['start_date'] ?? '') ?>"
                           style="background:var(--admin-bg);border:1px solid var(--admin-border);color:var(--admin-text);padding:8px 12px;border-radius:7px;font-size:13px;outline:none;">
                </div>
                <div style="display:flex;flex-direction:column;gap:5px;">
                    <label style="font-size:11px;font-weight:600;color:var(--admin-muted);text-transform:uppercase;">End Date</label>
                    <input type="date" name="end_date" value="<?= \App\Core\View::e($filters['end_date'] ?? '') ?>"
                           style="background:var(--admin-bg);border:1px solid var(--admin-border);color:var(--admin-text);padding:8px 12px;border-radius:7px;font-size:13px;outline:none;">
                </div>
            <?php endif; ?>

            <?php if (in_array($type, ['revenue','sales'], true)): ?>
                <div style="display:flex;flex-direction:column;gap:5px;">
                    <label style="font-size:11px;font-weight:600;color:var(--admin-muted);text-transform:uppercase;">Interval</label>
                    <select name="group_by" style="background:var(--admin-bg);border:1px solid var(--admin-border);color:var(--admin-text);padding:8px 12px;border-radius:7px;font-size:13px;outline:none;">
                        <option value="daily"   <?= ($filters['group_by'] ?? '') === 'daily'   ? 'selected' : '' ?>>Daily</option>
                        <option value="monthly" <?= ($filters['group_by'] ?? '') === 'monthly' ? 'selected' : '' ?>>Monthly</option>
                    </select>
                </div>
            <?php endif; ?>

            <?php if ($type === 'orders'): ?>
                <div style="display:flex;flex-direction:column;gap:5px;">
                    <label style="font-size:11px;font-weight:600;color:var(--admin-muted);text-transform:uppercase;">Status</label>
                    <select name="order_status" style="background:var(--admin-bg);border:1px solid var(--admin-border);color:var(--admin-text);padding:8px 12px;border-radius:7px;font-size:13px;outline:none;">
                        <option value="">All Statuses</option>
                        <?php foreach (['pending','processing','shipped','delivered','cancelled'] as $s): ?>
                            <option value="<?= $s ?>" <?= ($filters['order_status'] ?? '') === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div style="display:flex;flex-direction:column;gap:5px;">
                    <label style="font-size:11px;font-weight:600;color:var(--admin-muted);text-transform:uppercase;">Payment</label>
                    <select name="payment_method" style="background:var(--admin-bg);border:1px solid var(--admin-border);color:var(--admin-text);padding:8px 12px;border-radius:7px;font-size:13px;outline:none;">
                        <option value="">All Methods</option>
                        <option value="zinipay" <?= ($filters['payment_method'] ?? '') === 'zinipay' ? 'selected' : '' ?>>ZiniPay</option>
                        <option value="cod"     <?= ($filters['payment_method'] ?? '') === 'cod'     ? 'selected' : '' ?>>Cash on Delivery</option>
                    </select>
                </div>
            <?php endif; ?>

            <?php if (in_array($type, ['products','inventory'], true)): ?>
                <div style="display:flex;flex-direction:column;gap:5px;">
                    <label style="font-size:11px;font-weight:600;color:var(--admin-muted);text-transform:uppercase;">Category</label>
                    <select name="category_id" style="background:var(--admin-bg);border:1px solid var(--admin-border);color:var(--admin-text);padding:8px 12px;border-radius:7px;font-size:13px;outline:none;">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $cat):
                            $cId   = is_object($cat) ? $cat->id   : $cat['id'];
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
                <div style="display:flex;flex-direction:column;gap:5px;">
                    <label style="font-size:11px;font-weight:600;color:var(--admin-muted);text-transform:uppercase;">Stock</label>
                    <select name="stock_status" style="background:var(--admin-bg);border:1px solid var(--admin-border);color:var(--admin-text);padding:8px 12px;border-radius:7px;font-size:13px;outline:none;">
                        <option value="">All Inventory</option>
                        <option value="low_stock"    <?= ($filters['stock_status'] ?? '') === 'low_stock'    ? 'selected' : '' ?>>Low Stock</option>
                        <option value="out_of_stock" <?= ($filters['stock_status'] ?? '') === 'out_of_stock' ? 'selected' : '' ?>>Out of Stock</option>
                        <option value="in_stock"     <?= ($filters['stock_status'] ?? '') === 'in_stock'     ? 'selected' : '' ?>>In Stock</option>
                    </select>
                </div>
            <?php endif; ?>

            <div style="display:flex;gap:8px;align-items:center;">
                <button type="submit"
                        style="background:var(--admin-accent);color:#fff;border:none;padding:8px 16px;border-radius:7px;font-size:13px;font-weight:600;cursor:pointer;">
                    Apply
                </button>
                <a href="/admin/reports?type=<?= \App\Core\View::e($type) ?>"
                   style="color:var(--admin-muted);text-decoration:none;font-size:13px;padding:8px;">Reset</a>
            </div>
        </form>
    </div>

    <!-- Summary Cards -->
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px;">
        <?php if ($type === 'revenue'): ?>
            <?php
            $cards = [
                ['label'=>'Total Orders',    'value'=>number_format((int)($totals['total_orders'] ?? 0)),              'color'=>'#64748B'],
                ['label'=>'Gross Subtotal',  'value'=>'৳'.number_format((float)($totals['gross_subtotal'] ?? 0),2),    'color'=>'#0F172A'],
                ['label'=>'Discounts',       'value'=>'-৳'.number_format((float)($totals['total_discounts'] ?? 0),2),  'color'=>'#EF4444'],
                ['label'=>'Shipping',        'value'=>'৳'.number_format((float)($totals['total_shipping'] ?? 0),2),    'color'=>'#2563EB'],
                ['label'=>'Net Revenue',     'value'=>'৳'.number_format((float)($totals['net_revenue'] ?? 0),2),       'color'=>'#059669', 'highlight'=>true],
            ];
            ?>
        <?php elseif ($type === 'sales'): ?>
            <?php
            $cards = [
                ['label'=>'Line Items',      'value'=>number_format((int)($totals['items_count'] ?? 0)),   'color'=>'#64748B'],
                ['label'=>'Units Sold',      'value'=>number_format((int)($totals['units_sold'] ?? 0)).' pcs', 'color'=>'#2563EB'],
                ['label'=>'Sales Volume',    'value'=>'৳'.number_format((float)($totals['total_sales'] ?? 0),2), 'color'=>'#059669', 'highlight'=>true],
            ];
            ?>
        <?php elseif ($type === 'orders'): ?>
            <?php
            $cards = [
                ['label'=>'Orders Found',    'value'=>number_format((int)($totals['total_orders'] ?? 0)),          'color'=>'#64748B'],
                ['label'=>'Order Value',     'value'=>'৳'.number_format((float)($totals['total_amount'] ?? 0),2),  'color'=>'#059669', 'highlight'=>true],
            ];
            ?>
        <?php elseif ($type === 'products'): ?>
            <?php
            $cards = [
                ['label'=>'Active Products', 'value'=>number_format((int)($totals['total_products'] ?? 0)).' / 50', 'color'=>'#64748B'],
                ['label'=>'Units Sold',      'value'=>number_format((int)($totals['total_sales'] ?? 0)).' pcs',     'color'=>'#2563EB'],
                ['label'=>'Catalog Revenue', 'value'=>'৳'.number_format((float)($totals['total_revenue'] ?? 0),2), 'color'=>'#059669', 'highlight'=>true],
            ];
            ?>
        <?php elseif ($type === 'customers'): ?>
            <?php
            $cards = [
                ['label'=>'Customers',       'value'=>number_format((int)($totals['total_customers'] ?? 0)),           'color'=>'#64748B'],
                ['label'=>'Cumulative LTV',  'value'=>'৳'.number_format((float)($totals['total_spent_all'] ?? 0),2),  'color'=>'#2563EB'],
                ['label'=>'Avg Order Value', 'value'=>'৳'.number_format((float)($totals['overall_aov'] ?? 0),2),      'color'=>'#7C3AED', 'highlight'=>true],
            ];
            ?>
        <?php elseif ($type === 'inventory'): ?>
            <?php
            $cards = [
                ['label'=>'In Stock Units',  'value'=>number_format((int)($totals['total_units'] ?? 0)).' pcs',           'color'=>'#64748B'],
                ['label'=>'Valuation',       'value'=>'৳'.number_format((float)($totals['total_valuation'] ?? 0),2),     'color'=>'#059669', 'highlight'=>true],
                ['label'=>'Low Stock',       'value'=>number_format((int)($totals['low_stock_count'] ?? 0)),               'color'=>'#D97706'],
                ['label'=>'Out of Stock',    'value'=>number_format((int)($totals['out_of_stock_count'] ?? 0)),            'color'=>'#EF4444'],
            ];
            ?>
        <?php else: $cards = []; endif; ?>

        <?php foreach ($cards as $card): ?>
            <div style="background:var(--admin-surface);border:1px solid <?= !empty($card['highlight']) ? 'rgba(5,150,105,0.25)' : 'var(--admin-border)' ?>;border-radius:10px;padding:16px;">
                <div style="font-size:11px;font-weight:600;color:var(--admin-muted);text-transform:uppercase;letter-spacing:0.04em;margin-bottom:6px;">
                    <?= $card['label'] ?>
                </div>
                <div style="font-size:20px;font-weight:700;color:<?= $card['color'] ?>;">
                    <?= $card['value'] ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Data Table -->
    <div style="background:var(--admin-surface);border:1px solid var(--admin-border);border-radius:12px;overflow:hidden;">
        <div style="display:flex;justify-content:space-between;align-items:center;padding:16px 20px;border-bottom:1px solid var(--admin-border);">
            <h2 style="font-size:15px;font-weight:600;color:var(--admin-text);margin:0;">
                <?= count($rows) ?> records found
            </h2>
            <span style="font-size:12px;color:var(--admin-muted);">Aggregated per active filters</span>
        </div>

        <?php if (empty($rows)): ?>
            <div style="text-align:center;padding:60px 20px;color:var(--admin-muted);">
                <div style="font-size:32px;margin-bottom:10px;opacity:0.5;">📊</div>
                <div style="font-weight:600;font-size:15px;color:var(--admin-text);margin-bottom:4px;">No Data Available</div>
                <p style="font-size:13px;margin:0;">No records match your selected filter criteria.</p>
            </div>
        <?php else: ?>
            <div style="overflow-x:auto;">
                <table style="width:100%;border-collapse:collapse;font-size:13px;text-align:left;">

                    <?php if ($type === 'revenue'): ?>
                        <thead style="background:#F8FAFC;">
                            <tr>
                                <?php foreach (['Period','Orders','Gross Subtotal','Discounts','Shipping','Net Revenue'] as $h): ?>
                                    <th style="padding:11px 16px;font-size:11px;font-weight:600;color:var(--admin-muted);text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid var(--admin-border);"><?= $h ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rows as $r): ?>
                                <tr style="border-bottom:1px solid var(--admin-border);">
                                    <td style="padding:13px 16px;font-weight:600;color:var(--admin-text);"><?= \App\Core\View::e($r['period']) ?></td>
                                    <td style="padding:13px 16px;color:var(--admin-muted);"><?= number_format((int)$r['orders_count']) ?></td>
                                    <td style="padding:13px 16px;color:var(--admin-text);">৳<?= number_format((float)$r['subtotal_sum'],2) ?></td>
                                    <td style="padding:13px 16px;color:#EF4444;">-৳<?= number_format((float)$r['discount_sum'],2) ?></td>
                                    <td style="padding:13px 16px;color:#2563EB;">৳<?= number_format((float)$r['shipping_sum'],2) ?></td>
                                    <td style="padding:13px 16px;font-weight:700;color:#059669;">৳<?= number_format((float)$r['net_revenue'],2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    <?php elseif ($type === 'sales'): ?>
                        <thead style="background:#F8FAFC;">
                            <tr>
                                <?php foreach (['Product','SKU','Category','Units Sold','Unit Price','Total Sales'] as $h): ?>
                                    <th style="padding:11px 16px;font-size:11px;font-weight:600;color:var(--admin-muted);text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid var(--admin-border);"><?= $h ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rows as $r): ?>
                                <tr style="border-bottom:1px solid var(--admin-border);">
                                    <td style="padding:13px 16px;font-weight:600;color:var(--admin-text);"><?= \App\Core\View::e($r['product_name']) ?></td>
                                    <td style="padding:13px 16px;font-family:monospace;font-size:12px;color:var(--admin-muted);"><?= \App\Core\View::e($r['sku'] ?? 'N/A') ?></td>
                                    <td style="padding:13px 16px;color:var(--admin-muted);"><?= \App\Core\View::e($r['category_name'] ?? 'Uncategorized') ?></td>
                                    <td style="padding:13px 16px;font-weight:600;color:#2563EB;"><?= number_format((int)$r['units_sold']) ?> pcs</td>
                                    <td style="padding:13px 16px;color:var(--admin-text);">৳<?= number_format((float)$r['avg_price'],2) ?></td>
                                    <td style="padding:13px 16px;font-weight:700;color:#059669;">৳<?= number_format((float)$r['total_sales'],2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    <?php elseif ($type === 'orders'): ?>
                        <thead style="background:#F8FAFC;">
                            <tr>
                                <?php foreach (['Order #','Customer','District','Items','Amount','Payment','Status','Date'] as $h): ?>
                                    <th style="padding:11px 16px;font-size:11px;font-weight:600;color:var(--admin-muted);text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid var(--admin-border);"><?= $h ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rows as $r): ?>
                                <tr style="border-bottom:1px solid var(--admin-border);">
                                    <td style="padding:13px 16px;font-weight:600;">
                                        <a href="/admin/orders/<?= $r['id'] ?>" style="color:var(--admin-accent);text-decoration:none;">
                                            <?= \App\Core\View::e($r['order_number']) ?>
                                        </a>
                                    </td>
                                    <td style="padding:13px 16px;">
                                        <div style="font-weight:500;color:var(--admin-text);"><?= \App\Core\View::e($r['customer_name']) ?></div>
                                        <div style="font-size:11px;color:var(--admin-muted);"><?= \App\Core\View::e($r['customer_phone'] ?? $r['customer_email']) ?></div>
                                    </td>
                                    <td style="padding:13px 16px;color:var(--admin-muted);"><?= \App\Core\View::e($r['shipping_district'] ?? 'N/A') ?></td>
                                    <td style="padding:13px 16px;color:var(--admin-muted);"><?= (int)$r['items_count'] ?></td>
                                    <td style="padding:13px 16px;font-weight:700;color:#059669;">৳<?= number_format((float)$r['total_amount'],2) ?></td>
                                    <td style="padding:13px 16px;">
                                        <?php $pm = $r['payment_method']; ?>
                                        <span style="font-size:11px;padding:2px 8px;border-radius:4px;font-weight:600;text-transform:uppercase;
                                            background:<?= $pm === 'zinipay' ? '#EFF6FF' : '#FFFBEB' ?>;
                                            color:<?= $pm === 'zinipay' ? '#1D4ED8' : '#B45309' ?>;">
                                            <?= \App\Core\View::e($pm) ?>
                                        </span>
                                    </td>
                                    <td style="padding:13px 16px;">
                                        <?php
                                        $st = $r['order_status'];
                                        $stColors = ['delivered'=>['#D1FAE5','#065F46'],'shipped'=>['#DBEAFE','#1E40AF'],'processing'=>['#FEF3C7','#92400E'],'pending'=>['#F3F4F6','#374151'],'cancelled'=>['#FEE2E2','#991B1B']];
                                        [$bg,$tx] = $stColors[$st] ?? ['#F3F4F6','#374151'];
                                        ?>
                                        <span style="font-size:11px;padding:2px 8px;border-radius:4px;font-weight:600;text-transform:uppercase;background:<?= $bg ?>;color:<?= $tx ?>;">
                                            <?= \App\Core\View::e($st) ?>
                                        </span>
                                    </td>
                                    <td style="padding:13px 16px;font-size:12px;color:var(--admin-muted);"><?= date('d M Y', strtotime($r['created_at'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    <?php elseif ($type === 'products'): ?>
                        <thead style="background:#F8FAFC;">
                            <tr>
                                <?php foreach (['Product','SKU','Category','Price','Stock','Units Sold','Revenue'] as $h): ?>
                                    <th style="padding:11px 16px;font-size:11px;font-weight:600;color:var(--admin-muted);text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid var(--admin-border);"><?= $h ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rows as $r): ?>
                                <tr style="border-bottom:1px solid var(--admin-border);">
                                    <td style="padding:13px 16px;">
                                        <div style="font-weight:600;color:var(--admin-text);"><?= \App\Core\View::e($r['name']) ?></div>
                                        <div style="font-size:11px;color:var(--admin-muted);"><?= (int)$r['views_count'] ?> views · ★<?= $r['rating'] ?></div>
                                    </td>
                                    <td style="padding:13px 16px;font-family:monospace;font-size:12px;color:var(--admin-muted);"><?= \App\Core\View::e($r['sku'] ?? 'N/A') ?></td>
                                    <td style="padding:13px 16px;color:var(--admin-muted);"><?= \App\Core\View::e($r['category_name'] ?? 'N/A') ?></td>
                                    <td style="padding:13px 16px;color:var(--admin-text);">৳<?= number_format((float)($r['sale_price'] ?? $r['price']),2) ?></td>
                                    <td style="padding:13px 16px;font-weight:600;color:<?= (int)$r['stock'] <= 5 ? '#EF4444' : '#059669' ?>;"><?= (int)$r['stock'] ?></td>
                                    <td style="padding:13px 16px;font-weight:600;color:#2563EB;"><?= number_format((int)$r['sales_count']) ?> pcs</td>
                                    <td style="padding:13px 16px;font-weight:700;color:#059669;">৳<?= number_format((float)$r['revenue'],2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    <?php elseif ($type === 'customers'): ?>
                        <thead style="background:#F8FAFC;">
                            <tr>
                                <?php foreach (['Customer','Contact','Status','Orders','Total Spent','AOV','Last Order'] as $h): ?>
                                    <th style="padding:11px 16px;font-size:11px;font-weight:600;color:var(--admin-muted);text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid var(--admin-border);"><?= $h ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rows as $r): ?>
                                <tr style="border-bottom:1px solid var(--admin-border);">
                                    <td style="padding:13px 16px;">
                                        <div style="font-weight:600;color:var(--admin-text);"><?= \App\Core\View::e($r['name']) ?></div>
                                        <div style="font-size:11px;color:var(--admin-muted);">Joined <?= date('d M Y', strtotime($r['registered_at'])) ?></div>
                                    </td>
                                    <td style="padding:13px 16px;">
                                        <div style="font-size:12px;color:var(--admin-text);"><?= \App\Core\View::e($r['email']) ?></div>
                                        <div style="font-size:11px;color:var(--admin-muted);"><?= \App\Core\View::e($r['phone'] ?? 'N/A') ?></div>
                                    </td>
                                    <td style="padding:13px 16px;">
                                        <span style="font-size:11px;padding:2px 8px;border-radius:4px;font-weight:600;text-transform:uppercase;
                                            background:<?= $r['status']==='active' ? '#D1FAE5' : '#FEE2E2' ?>;
                                            color:<?= $r['status']==='active' ? '#065F46' : '#991B1B' ?>;">
                                            <?= \App\Core\View::e($r['status']) ?>
                                        </span>
                                    </td>
                                    <td style="padding:13px 16px;font-weight:600;color:#2563EB;"><?= (int)$r['orders_count'] ?></td>
                                    <td style="padding:13px 16px;font-weight:700;color:#059669;">৳<?= number_format((float)$r['total_spent'],2) ?></td>
                                    <td style="padding:13px 16px;font-weight:600;color:#7C3AED;">৳<?= number_format((float)$r['aov'],2) ?></td>
                                    <td style="padding:13px 16px;font-size:12px;color:var(--admin-muted);"><?= $r['last_order_date'] ? date('d M Y', strtotime($r['last_order_date'])) : 'Never' ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    <?php elseif ($type === 'inventory'): ?>
                        <thead style="background:#F8FAFC;">
                            <tr>
                                <?php foreach (['Product','SKU','Category','Stock','Threshold','Unit Price','Valuation'] as $h): ?>
                                    <th style="padding:11px 16px;font-size:11px;font-weight:600;color:var(--admin-muted);text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid var(--admin-border);"><?= $h ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rows as $r):
                                $isLow = (int)$r['stock'] <= (int)$r['low_stock_threshold'];
                                $isOut = (int)$r['stock'] <= 0;
                                $stockColor = $isOut ? '#EF4444' : ($isLow ? '#D97706' : '#059669');
                            ?>
                                <tr style="border-bottom:1px solid var(--admin-border);">
                                    <td style="padding:13px 16px;">
                                        <div style="font-weight:600;color:var(--admin-text);"><?= \App\Core\View::e($r['name']) ?></div>
                                        <div style="font-size:11px;color:var(--admin-muted);"><?= strtoupper($r['condition'] ?? 'BRAND_NEW') ?></div>
                                    </td>
                                    <td style="padding:13px 16px;font-family:monospace;font-size:12px;color:var(--admin-muted);"><?= \App\Core\View::e($r['sku'] ?? 'N/A') ?></td>
                                    <td style="padding:13px 16px;color:var(--admin-muted);"><?= \App\Core\View::e($r['category_name'] ?? 'N/A') ?></td>
                                    <td style="padding:13px 16px;">
                                        <span style="font-weight:700;color:<?= $stockColor ?>;"><?= (int)$r['stock'] ?></span>
                                        <?php if ($isOut): ?>
                                            <div style="font-size:10px;color:#EF4444;font-weight:700;text-transform:uppercase;">Out of Stock</div>
                                        <?php elseif ($isLow): ?>
                                            <div style="font-size:10px;color:#D97706;font-weight:700;text-transform:uppercase;">Low Stock</div>
                                        <?php endif; ?>
                                    </td>
                                    <td style="padding:13px 16px;color:var(--admin-muted);"><?= (int)$r['low_stock_threshold'] ?></td>
                                    <td style="padding:13px 16px;color:var(--admin-text);">৳<?= number_format((float)$r['unit_price'],2) ?></td>
                                    <td style="padding:13px 16px;font-weight:700;color:#059669;">৳<?= number_format((float)$r['valuation'],2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    <?php endif; ?>

                </table>
            </div>
        <?php endif; ?>
    </div>

</div>
