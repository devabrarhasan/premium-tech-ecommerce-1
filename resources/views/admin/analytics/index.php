<?php
/**
 * Admin Analytics Overview View — Nexora Light Theme
 */
$totalRevenue    = (float) ($overview['total_revenue'] ?? 0);
$totalOrders     = (int)   ($overview['total_orders']  ?? 0);
$avgOrderValue   = (float) ($overview['avg_order_value'] ?? 0);
$paymentDist     = $overview['payment_distribution'] ?? [];
$zinipayData     = $paymentDist['zinipay'] ?? ['count'=>0,'amount'=>0,'percentage'=>0];
$codData         = $paymentDist['cod']     ?? ['count'=>0,'amount'=>0,'percentage'=>0];
$topCategories   = $overview['top_categories'] ?? [];
$topCategoryName = !empty($topCategories) ? $topCategories[0]['name']          : 'N/A';
$topCategoryRev  = !empty($topCategories) ? (float)$topCategories[0]['total_revenue'] : 0;
?>

<div style="max-width:1440px;margin:0 auto;display:flex;flex-direction:column;gap:24px;">

    <!-- Header -->
    <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:16px;">
        <div>
            <h1 style="font-size:22px;font-weight:700;color:var(--admin-text);letter-spacing:-0.02em;margin:0 0 4px;">
                Store Analytics &amp; Insights
            </h1>
            <p style="font-size:13px;color:var(--admin-muted);margin:0;">
                Holistic performance intelligence, transaction distributions, and category revenue drivers.
            </p>
        </div>
        <div style="display:flex;gap:10px;align-items:center;">
            <a href="/admin/dashboard"
               style="display:inline-flex;align-items:center;gap:6px;padding:8px 14px;border:1px solid var(--admin-border);border-radius:8px;font-size:13px;font-weight:500;color:var(--admin-text);text-decoration:none;background:var(--admin-surface);">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                Dashboard
            </a>
            <a href="/admin/reports"
               style="display:inline-flex;align-items:center;gap:6px;padding:8px 16px;background:var(--admin-accent);color:#fff;border-radius:8px;font-size:13px;font-weight:600;text-decoration:none;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                Detailed Reports
            </a>
        </div>
    </div>

    <!-- KPI Cards -->
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;">

        <!-- Net Revenue -->
        <div style="background:var(--admin-surface);border:1px solid var(--admin-border);border-radius:12px;padding:20px;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                <span style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:0.04em;color:var(--admin-muted);">Total Net Revenue</span>
                <div style="width:32px;height:32px;border-radius:8px;background:#D1FAE5;color:#059669;display:flex;align-items:center;justify-content:center;font-size:15px;font-weight:700;">৳</div>
            </div>
            <div style="font-size:26px;font-weight:700;color:var(--admin-text);letter-spacing:-0.02em;margin-bottom:4px;">
                ৳<?= number_format($totalRevenue,2) ?>
            </div>
            <div style="font-size:12px;color:var(--admin-muted);">Across non-cancelled transactions</div>
        </div>

        <!-- Total Orders -->
        <div style="background:var(--admin-surface);border:1px solid var(--admin-border);border-radius:12px;padding:20px;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                <span style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:0.04em;color:var(--admin-muted);">Total Orders</span>
                <div style="width:32px;height:32px;border-radius:8px;background:#DBEAFE;color:#1D4ED8;display:flex;align-items:center;justify-content:center;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                </div>
            </div>
            <div style="font-size:26px;font-weight:700;color:var(--admin-text);letter-spacing:-0.02em;margin-bottom:4px;">
                <?= number_format($totalOrders) ?>
            </div>
            <div style="font-size:12px;color:var(--admin-muted);">Valid customer orders placed</div>
        </div>

        <!-- AOV -->
        <div style="background:var(--admin-surface);border:1px solid var(--admin-border);border-radius:12px;padding:20px;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                <span style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:0.04em;color:var(--admin-muted);">Avg. Order Value (AOV)</span>
                <div style="width:32px;height:32px;border-radius:8px;background:#EDE9FE;color:#6D28D9;display:flex;align-items:center;justify-content:center;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
                </div>
            </div>
            <div style="font-size:26px;font-weight:700;color:var(--admin-text);letter-spacing:-0.02em;margin-bottom:4px;">
                ৳<?= number_format($avgOrderValue,2) ?>
            </div>
            <div style="font-size:12px;color:var(--admin-muted);">Revenue generated per order</div>
        </div>

        <!-- Top Category -->
        <div style="background:var(--admin-surface);border:1px solid var(--admin-border);border-radius:12px;padding:20px;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                <span style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:0.04em;color:var(--admin-muted);">Top Category</span>
                <div style="width:32px;height:32px;border-radius:8px;background:#FEF3C7;color:#D97706;display:flex;align-items:center;justify-content:center;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                </div>
            </div>
            <div style="font-size:18px;font-weight:700;color:var(--admin-text);letter-spacing:-0.01em;margin-bottom:4px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"
                 title="<?= \App\Core\View::e($topCategoryName) ?>">
                <?= \App\Core\View::e($topCategoryName) ?>
            </div>
            <div style="font-size:12px;color:#059669;font-weight:500;">৳<?= number_format($topCategoryRev,2) ?> generated</div>
        </div>
    </div>

    <!-- Payment Distribution -->
    <div style="background:var(--admin-surface);border:1px solid var(--admin-border);border-radius:12px;padding:24px;">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;margin-bottom:20px;">
            <div>
                <h2 style="font-size:16px;font-weight:600;color:var(--admin-text);margin:0 0 4px;">Payment Method Distribution</h2>
                <p style="font-size:12px;color:var(--admin-muted);margin:0;">ZiniPay (bKash / Nagad / Cards) vs Cash on Delivery.</p>
            </div>
            <div style="display:flex;gap:16px;font-size:12px;color:var(--admin-muted);">
                <span style="display:inline-flex;align-items:center;gap:6px;">
                    <span style="width:10px;height:10px;border-radius:50%;background:#2563EB;display:inline-block;"></span>
                    ZiniPay (<?= $zinipayData['percentage'] ?>%)
                </span>
                <span style="display:inline-flex;align-items:center;gap:6px;">
                    <span style="width:10px;height:10px;border-radius:50%;background:#F59E0B;display:inline-block;"></span>
                    COD (<?= $codData['percentage'] ?>%)
                </span>
            </div>
        </div>

        <!-- Ratio bar -->
        <div style="width:100%;height:10px;background:#F1F5F9;border-radius:9999px;overflow:hidden;display:flex;margin-bottom:20px;">
            <div style="width:<?= $zinipayData['percentage'] ?>%;background:#2563EB;transition:width 0.4s;"></div>
            <div style="width:<?= $codData['percentage'] ?>%;background:#F59E0B;transition:width 0.4s;"></div>
        </div>

        <!-- Detail cards -->
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:16px;">
            <div style="border:1px solid #DBEAFE;border-radius:10px;padding:18px;background:#F8FBFF;">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                    <div style="font-weight:600;color:#1D4ED8;font-size:14px;display:flex;align-items:center;gap:8px;">
                        <span>💳</span> ZiniPay Online Gateway
                    </div>
                    <span style="font-size:11px;background:#DBEAFE;color:#1D4ED8;padding:2px 8px;border-radius:4px;font-weight:700;">
                        <?= $zinipayData['percentage'] ?>% SHARE
                    </span>
                </div>
                <div style="font-size:22px;font-weight:700;color:var(--admin-text);margin-bottom:4px;">
                    ৳<?= number_format($zinipayData['amount'],2) ?>
                </div>
                <div style="font-size:12px;color:var(--admin-muted);">
                    <?= number_format($zinipayData['count']) ?> orders via bKash / Nagad / Cards
                </div>
            </div>

            <div style="border:1px solid #FEF3C7;border-radius:10px;padding:18px;background:#FFFDF5;">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                    <div style="font-weight:600;color:#92400E;font-size:14px;display:flex;align-items:center;gap:8px;">
                        <span>🚚</span> Cash on Delivery
                    </div>
                    <span style="font-size:11px;background:#FEF3C7;color:#92400E;padding:2px 8px;border-radius:4px;font-weight:700;">
                        <?= $codData['percentage'] ?>% SHARE
                    </span>
                </div>
                <div style="font-size:22px;font-weight:700;color:var(--admin-text);margin-bottom:4px;">
                    ৳<?= number_format($codData['amount'],2) ?>
                </div>
                <div style="font-size:12px;color:var(--admin-muted);">
                    <?= number_format($codData['count']) ?> orders payable at doorstep
                </div>
            </div>
        </div>
    </div>

    <!-- Category Leaderboard -->
    <div style="background:var(--admin-surface);border:1px solid var(--admin-border);border-radius:12px;overflow:hidden;">
        <div style="display:flex;justify-content:space-between;align-items:center;padding:18px 20px;border-bottom:1px solid var(--admin-border);">
            <div>
                <h2 style="font-size:16px;font-weight:600;color:var(--admin-text);margin:0 0 2px;">Top Category Performance</h2>
                <p style="font-size:12px;color:var(--admin-muted);margin:0;">Ranked by cumulative units sold and revenue.</p>
            </div>
            <a href="/admin/reports?type=products" style="font-size:13px;color:var(--admin-accent);text-decoration:none;font-weight:600;">
                Product Report &rarr;
            </a>
        </div>

        <?php if (empty($topCategories)): ?>
            <div style="text-align:center;padding:48px 20px;color:var(--admin-muted);">
                <div style="font-size:32px;margin-bottom:10px;opacity:0.5;">📂</div>
                <div style="font-weight:600;font-size:15px;color:var(--admin-text);margin-bottom:4px;">No Category Data Yet</div>
                <p style="font-size:13px;margin:0;">Category stats will appear once orders are placed.</p>
            </div>
        <?php else: ?>
            <div style="overflow-x:auto;">
                <table style="width:100%;border-collapse:collapse;font-size:13px;text-align:left;">
                    <thead style="background:#F8FAFC;">
                        <tr>
                            <?php foreach (['Rank','Category','Products','Units Sold','Revenue','Share'] as $h): ?>
                                <th style="padding:11px 16px;font-size:11px;font-weight:600;color:var(--admin-muted);text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid var(--admin-border);"><?= $h ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $rank = 1; foreach ($topCategories as $cat):
                            $share = $totalRevenue > 0 ? round(((float)$cat['total_revenue'] / $totalRevenue) * 100, 1) : 0;
                        ?>
                            <tr style="border-bottom:1px solid var(--admin-border);">
                                <td style="padding:14px 16px;color:var(--admin-muted);font-weight:600;">#<?= $rank++ ?></td>
                                <td style="padding:14px 16px;font-weight:600;color:var(--admin-text);"><?= \App\Core\View::e($cat['name']) ?></td>
                                <td style="padding:14px 16px;color:var(--admin-muted);"><?= (int)$cat['product_count'] ?></td>
                                <td style="padding:14px 16px;font-weight:600;color:#2563EB;"><?= number_format((int)$cat['total_units_sold']) ?> pcs</td>
                                <td style="padding:14px 16px;font-weight:700;color:#059669;">৳<?= number_format((float)$cat['total_revenue'],2) ?></td>
                                <td style="padding:14px 16px;">
                                    <div style="display:flex;align-items:center;gap:8px;">
                                        <div style="width:80px;height:6px;background:#F1F5F9;border-radius:9999px;overflow:hidden;">
                                            <div style="width:<?= min(100,$share) ?>%;height:100%;background:#059669;"></div>
                                        </div>
                                        <span style="font-size:12px;font-weight:600;color:var(--admin-muted);"><?= $share ?>%</span>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

</div>
