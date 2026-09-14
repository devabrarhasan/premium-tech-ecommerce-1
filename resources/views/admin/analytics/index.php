<?php
/**
 * Admin Analytics Overview View
 * Phase 14 — Step 43 (PRD Sections 76, 100, 151 & Worklog Step 43)
 */
$totalRevenue = (float) ($overview['total_revenue'] ?? 0);
$totalOrders = (int) ($overview['total_orders'] ?? 0);
$avgOrderValue = (float) ($overview['avg_order_value'] ?? 0);
$paymentDist = $overview['payment_distribution'] ?? [];
$zinipayData = $paymentDist['zinipay'] ?? ['count' => 0, 'amount' => 0, 'percentage' => 0];
$codData = $paymentDist['cod'] ?? ['count' => 0, 'amount' => 0, 'percentage' => 0];
$topCategories = $overview['top_categories'] ?? [];
$topCategoryName = !empty($topCategories) ? $topCategories[0]['name'] : 'N/A';
$topCategoryRev = !empty($topCategories) ? (float) $topCategories[0]['total_revenue'] : 0;
?>

<div style="max-width: 1440px; margin: 0 auto; display: flex; flex-direction: column; gap: 24px;">

    <!-- Top Header & Navigation -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px;">
        <div>
            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                <h1 style="font-size: 24px; font-weight: 700; color: #FFFFFF; letter-spacing: -0.02em;">
                    Store Analytics &amp; Insights
                </h1>
                <span style="font-size: 11px; background: rgba(37, 99, 235, 0.15); color: #60A5FA; border: 1px solid rgba(37, 99, 235, 0.3); padding: 2px 8px; border-radius: 9999px; font-weight: 600;">
                    LIVE METRICS
                </span>
            </div>
            <p style="font-size: 13px; color: var(--admin-muted);">
                Holistic performance intelligence, transaction distributions, and category revenue drivers.
            </p>
        </div>
        <div style="display: flex; gap: 10px; align-items: center;">
            <a href="/admin/dashboard" style="background: rgba(255, 255, 255, 0.06); border: 1px solid var(--admin-border); color: #E6EDF3; padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 500; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; transition: background 0.15s;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                Dashboard
            </a>
            <a href="/admin/reports" style="background: var(--admin-accent); color: #FFFFFF; padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 2px 8px rgba(37, 99, 235, 0.3);">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                Detailed Reports &amp; Exports
            </a>
        </div>
    </div>

    <!-- Core KPI Metrics Row -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px;">
        <!-- Total Net Revenue -->
        <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 20px; display: flex; flex-direction: column; gap: 8px; position: relative;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <span style="font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.04em; color: var(--admin-muted);">Total Net Revenue</span>
                <div style="width: 32px; height: 32px; border-radius: 8px; background: rgba(16, 185, 129, 0.15); color: #10B981; display: flex; align-items: center; justify-content: center; font-size: 14px;">
                    ৳
                </div>
            </div>
            <div style="font-size: 26px; font-weight: 700; color: #FFFFFF; letter-spacing: -0.02em;">
                ৳<?= number_format($totalRevenue, 2) ?>
            </div>
            <div style="font-size: 12px; color: var(--admin-muted);">
                Across non-cancelled transactions
            </div>
        </div>

        <!-- Total Orders -->
        <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 20px; display: flex; flex-direction: column; gap: 8px; position: relative;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <span style="font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.04em; color: var(--admin-muted);">Total Paid / Active Orders</span>
                <div style="width: 32px; height: 32px; border-radius: 8px; background: rgba(59, 130, 246, 0.15); color: #60A5FA; display: flex; align-items: center; justify-content: center; font-size: 14px;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                </div>
            </div>
            <div style="font-size: 26px; font-weight: 700; color: #FFFFFF; letter-spacing: -0.02em;">
                <?= number_format($totalOrders) ?>
            </div>
            <div style="font-size: 12px; color: var(--admin-muted);">
                Valid customer orders placed
            </div>
        </div>

        <!-- Average Order Value (AOV) -->
        <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 20px; display: flex; flex-direction: column; gap: 8px; position: relative;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <span style="font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.04em; color: var(--admin-muted);">Avg. Order Value (AOV)</span>
                <div style="width: 32px; height: 32px; border-radius: 8px; background: rgba(168, 85, 247, 0.15); color: #C084FC; display: flex; align-items: center; justify-content: center; font-size: 14px;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline><polyline points="17 6 23 6 23 12"></polyline></svg>
                </div>
            </div>
            <div style="font-size: 26px; font-weight: 700; color: #FFFFFF; letter-spacing: -0.02em;">
                ৳<?= number_format($avgOrderValue, 2) ?>
            </div>
            <div style="font-size: 12px; color: var(--admin-muted);">
                Revenue generated per order
            </div>
        </div>

        <!-- Top Category -->
        <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 20px; display: flex; flex-direction: column; gap: 8px; position: relative;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <span style="font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.04em; color: var(--admin-muted);">Top Category</span>
                <div style="width: 32px; height: 32px; border-radius: 8px; background: rgba(245, 158, 11, 0.15); color: #FBBF24; display: flex; align-items: center; justify-content: center; font-size: 14px;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                </div>
            </div>
            <div style="font-size: 20px; font-weight: 700; color: #FFFFFF; letter-spacing: -0.02em; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?= \App\Core\View::e($topCategoryName) ?>">
                <?= \App\Core\View::e($topCategoryName) ?>
            </div>
            <div style="font-size: 12px; color: #10B981; font-weight: 500;">
                ৳<?= number_format($topCategoryRev, 2) ?> generated
            </div>
        </div>
    </div>

    <!-- Payment Channels Distribution (ZiniPay vs Cash on Delivery) -->
    <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 24px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
            <div>
                <h2 style="font-size: 16px; font-weight: 600; color: #FFFFFF; letter-spacing: -0.01em;">
                    Payment Method Distribution
                </h2>
                <p style="font-size: 12px; color: var(--admin-muted); margin-top: 2px;">
                    Comparison between Online Gateway (ZiniPay: bKash/Nagad/Rocket/Cards) and Cash on Delivery (COD).
                </p>
            </div>
            <div style="display: flex; gap: 16px; font-size: 12px;">
                <span style="display: inline-flex; align-items: center; gap: 6px; color: #93C5FD;">
                    <span style="width: 10px; height: 10px; border-radius: 50%; background: #2563EB;"></span> ZiniPay Online Gateway (<?= $zinipayData['percentage'] ?>%)
                </span>
                <span style="display: inline-flex; align-items: center; gap: 6px; color: #FDE68A;">
                    <span style="width: 10px; height: 10px; border-radius: 50%; background: #F59E0B;"></span> Cash on Delivery (<?= $codData['percentage'] ?>%)
                </span>
            </div>
        </div>

        <!-- Progress Ratio Bar -->
        <div style="width: 100%; height: 14px; background: rgba(255, 255, 255, 0.05); border-radius: 9999px; overflow: hidden; display: flex; margin-bottom: 24px; border: 1px solid var(--admin-border);">
            <div style="width: <?= $zinipayData['percentage'] ?>%; background: linear-gradient(90deg, #2563EB, #3B82F6); transition: width 0.4s ease;" title="ZiniPay: <?= $zinipayData['percentage'] ?>%"></div>
            <div style="width: <?= $codData['percentage'] ?>%; background: linear-gradient(90deg, #D97706, #F59E0B); transition: width 0.4s ease;" title="COD: <?= $codData['percentage'] ?>%"></div>
        </div>

        <!-- Detail Cards for Methods -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px;">
            <!-- ZiniPay Gateway -->
            <div style="background: rgba(37, 99, 235, 0.05); border: 1px solid rgba(37, 99, 235, 0.2); border-radius: 10px; padding: 18px; display: flex; flex-direction: column; gap: 8px;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div style="font-weight: 600; color: #93C5FD; font-size: 14px; display: flex; align-items: center; gap: 8px;">
                        <span>💳</span> ZiniPay Online Gateway
                    </div>
                    <span style="font-size: 11px; background: rgba(37, 99, 235, 0.2); color: #60A5FA; padding: 2px 8px; border-radius: 4px; font-weight: 700;">
                        <?= $zinipayData['percentage'] ?>% SHARE
                    </span>
                </div>
                <div style="font-size: 22px; font-weight: 700; color: #FFFFFF;">
                    ৳<?= number_format($zinipayData['amount'], 2) ?>
                </div>
                <div style="font-size: 12px; color: var(--admin-muted);">
                    <?= number_format($zinipayData['count']) ?> orders paid instantly via bKash / Nagad / Cards
                </div>
            </div>

            <!-- Cash on Delivery -->
            <div style="background: rgba(245, 158, 11, 0.05); border: 1px solid rgba(245, 158, 11, 0.2); border-radius: 10px; padding: 18px; display: flex; flex-direction: column; gap: 8px;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div style="font-weight: 600; color: #FDE68A; font-size: 14px; display: flex; align-items: center; gap: 8px;">
                        <span>🚚</span> Cash on Delivery (COD)
                    </div>
                    <span style="font-size: 11px; background: rgba(245, 158, 11, 0.2); color: #FBBF24; padding: 2px 8px; border-radius: 4px; font-weight: 700;">
                        <?= $codData['percentage'] ?>% SHARE
                    </span>
                </div>
                <div style="font-size: 22px; font-weight: 700; color: #FFFFFF;">
                    ৳<?= number_format($codData['amount'], 2) ?>
                </div>
                <div style="font-size: 12px; color: var(--admin-muted);">
                    <?= number_format($codData['count']) ?> orders payable at customer doorstep
                </div>
            </div>
        </div>
    </div>

    <!-- Category Performance Leaderboard Table -->
    <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 24px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <div>
                <h2 style="font-size: 16px; font-weight: 600; color: #FFFFFF; letter-spacing: -0.01em;">
                    Top Category Performance
                </h2>
                <p style="font-size: 12px; color: var(--admin-muted); margin-top: 2px;">
                    Ranking categories by cumulative units sold and generated revenue.
                </p>
            </div>
            <a href="/admin/reports?type=products" style="font-size: 12px; color: var(--admin-accent); text-decoration: none; font-weight: 600;">
                View Product Report &rarr;
            </a>
        </div>

        <?php if (empty($topCategories)): ?>
            <div style="text-align: center; padding: 40px; color: var(--admin-muted);">
                <div style="font-size: 32px; margin-bottom: 8px;">📂</div>
                <div style="font-weight: 500; font-size: 14px; color: #E6EDF3;">No Category Data Yet</div>
                <p style="font-size: 12px; margin-top: 4px;">Category sales statistics will appear once orders are placed.</p>
            </div>
        <?php else: ?>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
                    <thead>
                        <tr style="border-bottom: 1px solid var(--admin-border); color: var(--admin-muted); font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em;">
                            <th style="padding: 12px 14px;">Rank</th>
                            <th style="padding: 12px 14px;">Category Name</th>
                            <th style="padding: 12px 14px; text-align: center;">Active Products</th>
                            <th style="padding: 12px 14px; text-align: center;">Units Sold</th>
                            <th style="padding: 12px 14px; text-align: right;">Generated Revenue</th>
                            <th style="padding: 12px 14px; text-align: right;">Revenue Share</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $rank = 1;
                        foreach ($topCategories as $cat): 
                            $share = $totalRevenue > 0 ? round(((float)$cat['total_revenue'] / $totalRevenue) * 100, 1) : 0;
                        ?>
                            <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.04); transition: background 0.15s;">
                                <td style="padding: 14px; color: var(--admin-muted); font-weight: 600;">
                                    #<?= $rank++ ?>
                                </td>
                                <td style="padding: 14px;">
                                    <div style="font-weight: 600; color: #FFFFFF;">
                                        <?= \App\Core\View::e($cat['name']) ?>
                                    </div>
                                </td>
                                <td style="padding: 14px; text-align: center; color: var(--admin-muted);">
                                    <?= (int) $cat['product_count'] ?> products
                                </td>
                                <td style="padding: 14px; text-align: center; font-weight: 600; color: #60A5FA;">
                                    <?= number_format((int) $cat['total_units_sold']) ?> pcs
                                </td>
                                <td style="padding: 14px; text-align: right; font-weight: 700; color: #10B981;">
                                    ৳<?= number_format((float) $cat['total_revenue'], 2) ?>
                                </td>
                                <td style="padding: 14px; text-align: right;">
                                    <div style="display: flex; align-items: center; justify-content: flex-end; gap: 8px;">
                                        <div style="width: 60px; height: 6px; background: rgba(255,255,255,0.1); border-radius: 9999px; overflow: hidden;">
                                            <div style="width: <?= min(100, $share) ?>%; height: 100%; background: #10B981;"></div>
                                        </div>
                                        <span style="font-size: 11px; font-weight: 600; color: var(--admin-muted); width: 36px;">
                                            <?= $share ?>%
                                        </span>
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
