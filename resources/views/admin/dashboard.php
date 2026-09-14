<?php
/**
 * Admin Console Dashboard View
 * Phase 14 — Step 42 (PRD Sections 05, 74, 75, 77, 78, 79, 80, 81 & Worklog Step 42)
 */
?>
<div class="admin-dashboard-container" style="max-width: 1440px; margin: 0 auto; display: flex; flex-direction: column; gap: 24px;">

    <!-- Top Greeting & Action Header (PRD Section 77) -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px;">
        <div>
            <h1 style="font-size: 24px; font-weight: 700; color: #FFFFFF; letter-spacing: -0.02em; margin-bottom: 4px;">
                <?= \App\Core\View::e($greeting ?? 'Good day') ?>, <?= \App\Core\View::e($admin->name ?? 'Administrator') ?>.
            </h1>
            <p style="font-size: 13px; color: var(--admin-muted);">
                Here's what's happening with your store today.
            </p>
        </div>
        <div style="display: flex; gap: 10px; align-items: center;">
            <a href="/" target="_blank" rel="noopener" style="background: rgba(255, 255, 255, 0.06); border: 1px solid var(--admin-border); color: #E6EDF3; padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 500; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; transition: background 0.15s;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                View Storefront
            </a>
            <a href="/admin/products/create" style="background: var(--admin-accent); color: #FFFFFF; padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 2px 8px rgba(37, 99, 235, 0.3);">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                Add Product
            </a>
        </div>
    </div>

    <!-- Commercial Product Limit Tracker (PRD Section 05 & 77: 50 Products Commercial Cap) -->
    <?php
        $activeProducts = (int) ($stats['active_products'] ?? 0);
        $maxProducts = (int) ($stats['max_products'] ?? 50);
        $usagePercent = (int) ($stats['products_usage_percent'] ?? round(($activeProducts / $maxProducts) * 100));
        $isNearLimit = !empty($stats['is_near_limit']);
        $isLimitReached = !empty($stats['is_limit_reached']);
    ?>
    <div style="background: var(--admin-surface); border: 1px solid <?= $isLimitReached ? '#EF4444' : ($isNearLimit ? '#F59E0B' : 'var(--admin-border)') ?>; border-radius: 12px; padding: 16px 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; position: relative; overflow: hidden;">
        <div style="display: flex; flex-direction: column; gap: 4px;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: <?= $isLimitReached ? '#EF4444' : ($isNearLimit ? '#F59E0B' : '#60A5FA') ?>; background: <?= $isLimitReached ? 'rgba(239, 68, 68, 0.15)' : ($isNearLimit ? 'rgba(245, 158, 11, 0.15)' : 'rgba(37, 99, 235, 0.15)') ?>; padding: 2px 8px; border-radius: 4px;">
                    Commercial Catalog Limit
                </span>
                <span style="font-size: 12px; color: var(--admin-muted);">Package: $299 Single-Vendor High Performance</span>
            </div>
            <div style="font-size: 14px; color: #FFFFFF; font-weight: 600;">
                Products: <strong style="color: <?= $isLimitReached ? '#EF4444' : '#FFFFFF' ?>;"><?= $activeProducts ?></strong> / <?= $maxProducts ?> slots used
                <?php if ($isLimitReached): ?>
                    <span style="font-size: 12px; color: #EF4444; font-weight: 500; margin-left: 8px;">• Limit Reached</span>
                <?php elseif ($isNearLimit): ?>
                    <span style="font-size: 12px; color: #F59E0B; font-weight: 500; margin-left: 8px;">• Approaching Limit</span>
                <?php endif; ?>
            </div>
            <?php if ($isLimitReached): ?>
                <div style="font-size: 12px; color: #FCA5A5; margin-top: 2px;">
                    Your current plan supports up to 50 active products. Upgrade your plan to add more products.
                </div>
            <?php endif; ?>
        </div>

        <div style="width: 280px; max-width: 100%;">
            <div style="display: flex; justify-content: space-between; font-size: 11px; color: var(--admin-muted); margin-bottom: 6px;">
                <span>Slots Allocated</span>
                <span><strong><?= $usagePercent ?>%</strong> (<?= max(0, $maxProducts - $activeProducts) ?> remaining)</span>
            </div>
            <div style="background: rgba(255, 255, 255, 0.08); height: 8px; border-radius: 9999px; overflow: hidden;">
                <div style="width: <?= $usagePercent ?>%; height: 100%; background: <?= $isLimitReached ? '#EF4444' : ($isNearLimit ? '#F59E0B' : '#2563EB') ?>; border-radius: 9999px; transition: width 0.4s ease;"></div>
            </div>
        </div>
    </div>

    <!-- 5 Core KPI Summary Cards (PRD Section 77 & Worklog Step 42) -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px;">
        
        <!-- Card 1: Gross Revenue -->
        <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 20px; display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    <span style="font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--admin-muted);">Gross Revenue</span>
                    <div style="width: 32px; height: 32px; border-radius: 8px; background: rgba(16, 185, 129, 0.12); color: #10B981; display: flex; align-items: center; justify-content: center; font-size: 16px;">৳</div>
                </div>
                <div style="font-size: 24px; font-weight: 700; color: #FFFFFF; letter-spacing: -0.02em; margin-bottom: 4px;">
                    ৳ <?= number_format((float) ($stats['total_revenue'] ?? 0), 2) ?>
                </div>
            </div>
            <div style="font-size: 12px; color: var(--admin-muted); display: flex; justify-content: space-between; align-items: center; margin-top: 8px; border-top: 1px solid rgba(255, 255, 255, 0.04); padding-top: 8px;">
                <span>This month:</span>
                <span style="color: #FFFFFF; font-weight: 600;">৳ <?= number_format((float) ($stats['this_month_revenue'] ?? 0), 0) ?></span>
            </div>
        </div>

        <!-- Card 2: Total Orders -->
        <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 20px; display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    <span style="font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--admin-muted);">Total Orders</span>
                    <div style="width: 32px; height: 32px; border-radius: 8px; background: rgba(37, 99, 235, 0.12); color: #60A5FA; display: flex; align-items: center; justify-content: center;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                    </div>
                </div>
                <div style="font-size: 24px; font-weight: 700; color: #FFFFFF; letter-spacing: -0.02em; margin-bottom: 4px;">
                    <?= number_format((int) ($stats['total_orders'] ?? 0)) ?>
                </div>
            </div>
            <div style="font-size: 12px; color: var(--admin-muted); display: flex; justify-content: space-between; align-items: center; margin-top: 8px; border-top: 1px solid rgba(255, 255, 255, 0.04); padding-top: 8px;">
                <span>Needs action:</span>
                <span style="color: #F59E0B; font-weight: 600;"><?= (int) ($stats['pending_orders'] ?? 0) ?> pending</span>
            </div>
        </div>

        <!-- Card 3: Active Customers -->
        <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 20px; display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    <span style="font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--admin-muted);">Customers</span>
                    <div style="width: 32px; height: 32px; border-radius: 8px; background: rgba(139, 92, 246, 0.12); color: #A78BFA; display: flex; align-items: center; justify-content: center;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                    </div>
                </div>
                <div style="font-size: 24px; font-weight: 700; color: #FFFFFF; letter-spacing: -0.02em; margin-bottom: 4px;">
                    <?= number_format((int) ($stats['total_customers'] ?? 0)) ?>
                </div>
            </div>
            <div style="font-size: 12px; color: var(--admin-muted); display: flex; justify-content: space-between; align-items: center; margin-top: 8px; border-top: 1px solid rgba(255, 255, 255, 0.04); padding-top: 8px;">
                <span>New this month:</span>
                <span style="color: #10B981; font-weight: 600;">+<?= (int) ($stats['new_customers_this_month'] ?? 0) ?></span>
            </div>
        </div>

        <!-- Card 4: Published Products -->
        <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 20px; display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    <span style="font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--admin-muted);">Products</span>
                    <div style="width: 32px; height: 32px; border-radius: 8px; background: rgba(59, 130, 246, 0.12); color: #60A5FA; display: flex; align-items: center; justify-content: center;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
                    </div>
                </div>
                <div style="font-size: 24px; font-weight: 700; color: #FFFFFF; letter-spacing: -0.02em; margin-bottom: 4px;">
                    <?= $activeProducts ?> <span style="font-size: 14px; font-weight: 500; color: var(--admin-muted);">/ <?= $maxProducts ?></span>
                </div>
            </div>
            <div style="font-size: 12px; color: var(--admin-muted); display: flex; justify-content: space-between; align-items: center; margin-top: 8px; border-top: 1px solid rgba(255, 255, 255, 0.04); padding-top: 8px;">
                <span>Plan status:</span>
                <span style="color: #60A5FA; font-weight: 600;"><?= $usagePercent ?>% utilized</span>
            </div>
        </div>

        <!-- Card 5: Low Stock Alerts -->
        <div style="background: var(--admin-surface); border: 1px solid <?= ($stats['low_stock_count'] ?? 0) > 0 ? 'rgba(239, 68, 68, 0.3)' : 'var(--admin-border)' ?>; border-radius: 12px; padding: 20px; display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    <span style="font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--admin-muted);">Low Stock</span>
                    <div style="width: 32px; height: 32px; border-radius: 8px; background: rgba(239, 68, 68, 0.12); color: #EF4444; display: flex; align-items: center; justify-content: center;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                    </div>
                </div>
                <div style="font-size: 24px; font-weight: 700; color: <?= ($stats['low_stock_count'] ?? 0) > 0 ? '#EF4444' : '#FFFFFF' ?>; letter-spacing: -0.02em; margin-bottom: 4px;">
                    <?= (int) ($stats['low_stock_count'] ?? 0) ?>
                </div>
            </div>
            <div style="font-size: 12px; color: var(--admin-muted); display: flex; justify-content: space-between; align-items: center; margin-top: 8px; border-top: 1px solid rgba(255, 255, 255, 0.04); padding-top: 8px;">
                <span>Stock condition:</span>
                <?php if (($stats['low_stock_count'] ?? 0) > 0): ?>
                    <a href="/admin/inventory" style="color: #EF4444; font-weight: 600; text-decoration: none;">Restock required &rarr;</a>
                <?php else: ?>
                    <span style="color: #10B981; font-weight: 600;">Healthy</span>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <!-- Middle Section: Revenue Overview Chart & Order Summary (PRD Section 78 & 79) -->
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px; align-items: stretch;">
        
        <!-- Left: Revenue Overview Chart (PRD Section 78) -->
        <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 24px; display: flex; flex-direction: column;">
            
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
                <div>
                    <h2 style="font-size: 16px; font-weight: 700; color: #FFFFFF; letter-spacing: -0.01em;">
                        Revenue Overview
                    </h2>
                    <p style="font-size: 12px; color: var(--admin-muted);">
                        Period Earnings: <strong id="chart-total-rev" style="color: #10B981;">৳ <?= number_format((float) ($revenueChart['total_revenue'] ?? 0), 2) ?></strong>
                        <span style="margin: 0 4px;">•</span>
                        Orders: <strong id="chart-total-orders" style="color: #FFFFFF;"><?= (int) ($revenueChart['total_orders'] ?? 0) ?></strong>
                    </p>
                </div>

                <!-- Period Switcher Controls (PRD Section 78: 7 days, 30 days, 3 months, 12 months) -->
                <div class="chart-period-tabs" style="display: inline-flex; background: rgba(255, 255, 255, 0.04); border: 1px solid var(--admin-border); border-radius: 8px; padding: 3px; gap: 2px;">
                    <button type="button" class="period-tab-btn" data-period="7d" style="background: transparent; border: none; color: var(--admin-muted); padding: 5px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; transition: all 0.15s;">
                        7 Days
                    </button>
                    <button type="button" class="period-tab-btn active-tab" data-period="30d" style="background: var(--admin-accent); border: none; color: #FFFFFF; padding: 5px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; transition: all 0.15s;">
                        30 Days
                    </button>
                    <button type="button" class="period-tab-btn" data-period="3m" style="background: transparent; border: none; color: var(--admin-muted); padding: 5px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; transition: all 0.15s;">
                        3 Months
                    </button>
                    <button type="button" class="period-tab-btn" data-period="12m" style="background: transparent; border: none; color: var(--admin-muted); padding: 5px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; transition: all 0.15s;">
                        12 Months
                    </button>
                </div>
            </div>

            <!-- Responsive Interactive SVG Canvas Container -->
            <div id="chart-viewport" style="position: relative; flex: 1; min-height: 260px; width: 100%;">
                <div id="chart-tooltip" style="position: absolute; display: none; background: #0E1117; border: 1px solid #2D333B; padding: 8px 12px; border-radius: 6px; font-size: 11px; color: #FFF; pointer-events: none; z-index: 10; box-shadow: 0 4px 14px rgba(0, 0, 0, 0.4); min-width: 120px;">
                    <div id="tooltip-label" style="color: var(--admin-muted); margin-bottom: 2px;"></div>
                    <div id="tooltip-rev" style="font-size: 13px; font-weight: 700; color: #10B981;"></div>
                    <div id="tooltip-orders" style="color: var(--admin-muted);"></div>
                </div>
                <svg id="revenue-svg-chart" viewBox="0 0 700 240" preserveAspectRatio="none" style="width: 100%; height: 100%; display: block; overflow: visible;">
                    <defs>
                        <linearGradient id="revGrad" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#2563EB" stop-opacity="0.4"></stop>
                            <stop offset="100%" stop-color="#2563EB" stop-opacity="0.0"></stop>
                        </linearGradient>
                    </defs>
                    <!-- Chart contents injected by Vanilla JS -->
                </svg>
            </div>

        </div>

        <!-- Right: Order Summary Breakdown (PRD Section 79) -->
        <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 24px; display: flex; flex-direction: column;">
            <div style="margin-bottom: 18px;">
                <h2 style="font-size: 16px; font-weight: 700; color: #FFFFFF; letter-spacing: -0.01em; margin-bottom: 4px;">
                    Order Summary
                </h2>
                <p style="font-size: 12px; color: var(--admin-muted);">
                    <?= (int) ($orderSummary['total_orders'] ?? 0) ?> orders in system
                </p>
            </div>

            <!-- Visual Multi-segment Distribution Bar -->
            <div style="height: 10px; border-radius: 9999px; overflow: hidden; background: rgba(255, 255, 255, 0.06); display: flex; margin-bottom: 20px;">
                <?php foreach (($orderSummary['statuses'] ?? []) as $stKey => $stData): ?>
                    <?php if (($stData['percentage'] ?? 0) > 0): ?>
                        <div style="width: <?= $stData['percentage'] ?>%; height: 100%; background: <?= $stData['color'] ?>;" title="<?= $stData['label'] ?>: <?= $stData['count'] ?> (<?= $stData['percentage'] ?>%)"></div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>

            <!-- Detailed Status Breakdown List -->
            <div style="display: flex; flex-direction: column; gap: 12px; flex: 1; justify-content: space-around;">
                <?php foreach (($orderSummary['statuses'] ?? []) as $stKey => $stData): ?>
                    <div style="display: flex; justify-content: space-between; align-items: center; font-size: 13px;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span style="width: 8px; height: 8px; border-radius: 50%; background: <?= $stData['color'] ?>;"></span>
                            <span style="color: #E6EDF3; font-weight: 500;"><?= $stData['label'] ?></span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <span style="font-weight: 600; color: #FFFFFF;"><?= $stData['count'] ?></span>
                            <span style="font-size: 11px; color: var(--admin-muted); width: 36px; text-align: right;"><?= $stData['percentage'] ?>%</span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div style="border-top: 1px solid var(--admin-border); margin-top: 16px; padding-top: 12px;">
                <a href="/admin/orders" style="font-size: 12px; color: #60A5FA; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 4px;">
                    View All Orders &rarr;
                </a>
            </div>
        </div>

    </div>

    <!-- Lower Section: Top Products (PRD Sec 80) & Low Stock Widget (PRD Sec 81) -->
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px; align-items: start;">
        
        <!-- Left: Top Best-Selling Products (PRD Section 80) -->
        <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 22px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <div>
                    <h2 style="font-size: 15px; font-weight: 700; color: #FFFFFF; letter-spacing: -0.01em;">
                        Top Products
                    </h2>
                    <p style="font-size: 12px; color: var(--admin-muted);">Best performers by units sold &amp; revenue</p>
                </div>
                <a href="/admin/products" style="font-size: 12px; color: #60A5FA; text-decoration: none; font-weight: 600;">
                    Manage Products &rarr;
                </a>
            </div>

            <?php if (!empty($topProducts)): ?>
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
                        <thead>
                            <tr style="border-bottom: 1px solid var(--admin-border); color: var(--admin-muted); font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em;">
                                <th style="padding: 10px 8px; font-weight: 600;">Product</th>
                                <th style="padding: 10px 8px; font-weight: 600;">Price</th>
                                <th style="padding: 10px 8px; font-weight: 600; text-align: center;">Sold</th>
                                <th style="padding: 10px 8px; font-weight: 600; text-align: right;">Revenue</th>
                                <th style="padding: 10px 8px; font-weight: 600; text-align: right;">Stock</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($topProducts as $tp): ?>
                                <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.04);">
                                    <td style="padding: 10px 8px;">
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <?php if (!empty($tp['thumbnail'])): ?>
                                                <img src="<?= \App\Core\View::e($tp['thumbnail']) ?>" alt="" style="width: 34px; height: 34px; border-radius: 6px; object-fit: cover; background: #0E1117; flex-shrink: 0;">
                                            <?php else: ?>
                                                <div style="width: 34px; height: 34px; border-radius: 6px; background: #1C2128; display: flex; align-items: center; justify-content: center; font-size: 12px; color: var(--admin-muted);">📦</div>
                                            <?php endif; ?>
                                            <div>
                                                <div style="font-weight: 600; color: #FFFFFF; line-height: 1.3;">
                                                    <a href="/admin/products/<?= (int)$tp['id'] ?>/edit" style="color: #FFF; text-decoration: none;">
                                                        <?= \App\Core\View::e($tp['name']) ?>
                                                    </a>
                                                </div>
                                                <div style="font-size: 11px; color: var(--admin-muted);">
                                                    SKU: <?= \App\Core\View::e($tp['sku']) ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="padding: 10px 8px; color: #E6EDF3; font-weight: 500;">
                                        ৳ <?= number_format((float)($tp['sale_price'] ?? $tp['price']), 0) ?>
                                    </td>
                                    <td style="padding: 10px 8px; text-align: center;">
                                        <span style="background: rgba(37, 99, 235, 0.15); color: #60A5FA; padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: 700;">
                                            <?= (int) ($tp['units_sold'] ?? 0) ?>
                                        </span>
                                    </td>
                                    <td style="padding: 10px 8px; text-align: right; color: #10B981; font-weight: 600;">
                                        ৳ <?= number_format((float) ($tp['revenue'] ?? 0), 0) ?>
                                    </td>
                                    <td style="padding: 10px 8px; text-align: right;">
                                        <?php if ((int)$tp['stock'] <= 5): ?>
                                            <span style="color: #EF4444; font-weight: 600; font-size: 12px;"><?= (int)$tp['stock'] ?> left</span>
                                        <?php else: ?>
                                            <span style="color: var(--admin-muted); font-size: 12px;"><?= (int)$tp['stock'] ?> in stock</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p style="font-size: 13px; color: var(--admin-muted); padding: 16px 0;">No product sales recorded yet.</p>
            <?php endif; ?>
        </div>

        <!-- Right: Low Stock Widget (PRD Section 81) -->
        <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 22px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <div>
                    <h2 style="font-size: 15px; font-weight: 700; color: #FFFFFF; letter-spacing: -0.01em;">
                        Low Stock Alert
                    </h2>
                    <p style="font-size: 12px; color: var(--admin-muted);">Items requiring replenishment</p>
                </div>
                <a href="/admin/inventory" style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.25); color: #EF4444; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 600; text-decoration: none;">
                    View Inventory
                </a>
            </div>

            <?php if (!empty($lowStockProducts)): ?>
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    <?php foreach ($lowStockProducts as $lsp): ?>
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 12px; background: rgba(255, 255, 255, 0.02); border: 1px solid rgba(255, 255, 255, 0.04); border-radius: 8px;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <?php if (!empty($lsp['thumbnail'])): ?>
                                    <img src="<?= \App\Core\View::e($lsp['thumbnail']) ?>" alt="" style="width: 32px; height: 32px; border-radius: 6px; object-fit: cover; background: #0E1117;">
                                <?php else: ?>
                                    <div style="width: 32px; height: 32px; border-radius: 6px; background: #1C2128; display: flex; align-items: center; justify-content: center; font-size: 11px; color: var(--admin-muted);">📦</div>
                                <?php endif; ?>
                                <div>
                                    <div style="font-size: 13px; font-weight: 600; color: #FFFFFF; max-width: 140px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        <?= \App\Core\View::e($lsp['name']) ?>
                                    </div>
                                    <div style="font-size: 11px; color: var(--admin-muted);">
                                        Threshold: <?= (int)$lsp['low_stock_threshold'] ?>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <span style="background: <?= (int)$lsp['stock'] === 0 ? 'rgba(239, 68, 68, 0.2)' : 'rgba(245, 158, 11, 0.2)' ?>; color: <?= (int)$lsp['stock'] === 0 ? '#EF4444' : '#F59E0B' ?>; padding: 3px 8px; border-radius: 4px; font-size: 11px; font-weight: 700;">
                                    <?= (int)$lsp['stock'] === 0 ? 'Out of stock' : (int)$lsp['stock'] . ' left' ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div style="padding: 24px 0; text-align: center; color: var(--admin-muted); font-size: 13px;">
                    <span style="font-size: 24px; display: block; margin-bottom: 6px;">✓</span>
                    All inventory levels are currently above thresholds.
                </div>
            <?php endif; ?>
        </div>

    </div>

    <!-- Bottom Section: Recent Orders & Audit Logs -->
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px;">
        
        <!-- Recent Orders Table -->
        <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 22px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <div>
                    <h2 style="font-size: 15px; font-weight: 700; color: #FFFFFF; letter-spacing: -0.01em;">
                        Recent Store Orders
                    </h2>
                    <p style="font-size: 12px; color: var(--admin-muted);">Latest transactions across the storefront</p>
                </div>
                <a href="/admin/orders" style="font-size: 12px; color: #60A5FA; text-decoration: none; font-weight: 600;">
                    All Orders &rarr;
                </a>
            </div>

            <?php if (!empty($recentOrders)): ?>
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
                        <thead>
                            <tr style="border-bottom: 1px solid var(--admin-border); color: var(--admin-muted); font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em;">
                                <th style="padding: 10px 8px; font-weight: 600;">Order #</th>
                                <th style="padding: 10px 8px; font-weight: 600;">Customer</th>
                                <th style="padding: 10px 8px; font-weight: 600;">Total</th>
                                <th style="padding: 10px 8px; font-weight: 600;">Status</th>
                                <th style="padding: 10px 8px; font-weight: 600;">Payment</th>
                                <th style="padding: 10px 8px; font-weight: 600; text-align: right;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentOrders as $ro): ?>
                                <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.04);">
                                    <td style="padding: 10px 8px; font-weight: 600; color: #FFFFFF;">
                                        <a href="/admin/orders/<?= (int)$ro['id'] ?>" style="color: #60A5FA; text-decoration: none;">
                                            <?= \App\Core\View::e($ro['order_number']) ?>
                                        </a>
                                    </td>
                                    <td style="padding: 10px 8px; color: #E6EDF3;">
                                        <?= \App\Core\View::e($ro['customer_name'] ?? 'Guest') ?>
                                    </td>
                                    <td style="padding: 10px 8px; color: #FFFFFF; font-weight: 600;">
                                        ৳ <?= number_format((float)$ro['total_amount'], 2) ?>
                                    </td>
                                    <td style="padding: 10px 8px;">
                                        <?php
                                            $st = strtolower((string)$ro['order_status']);
                                            $badgeColor = match($st) {
                                                'delivered' => '#10B981',
                                                'shipped' => '#8B5CF6',
                                                'processing', 'confirmed' => '#2563EB',
                                                'cancelled' => '#EF4444',
                                                default => '#F59E0B',
                                            };
                                        ?>
                                        <span style="color: <?= $badgeColor ?>; background: <?= $badgeColor ?>22; padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: 600; text-transform: uppercase;">
                                            <?= \App\Core\View::e($st) ?>
                                        </span>
                                    </td>
                                    <td style="padding: 10px 8px;">
                                        <?php $pst = strtolower((string)$ro['payment_status']); ?>
                                        <span style="color: <?= $pst === 'paid' ? '#10B981' : '#F59E0B' ?>; font-size: 12px; font-weight: 500;">
                                            <?= ucfirst($pst) ?>
                                        </span>
                                    </td>
                                    <td style="padding: 10px 8px; text-align: right;">
                                        <a href="/admin/orders/<?= (int)$ro['id'] ?>" style="color: #60A5FA; text-decoration: none; font-size: 12px; font-weight: 500;">
                                            Manage &rarr;
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p style="font-size: 13px; color: var(--admin-muted); padding: 16px 0;">No orders found.</p>
            <?php endif; ?>
        </div>

        <!-- Recent Audit Logs -->
        <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 22px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <div>
                    <h2 style="font-size: 15px; font-weight: 700; color: #FFFFFF; letter-spacing: -0.01em;">
                        Recent Admin Audit Log
                    </h2>
                    <p style="font-size: 12px; color: var(--admin-muted);">Admin audit trail</p>
                </div>
                <span style="font-size: 10px; text-transform: uppercase; letter-spacing: 0.05em; color: var(--admin-muted); background: rgba(255, 255, 255, 0.05); padding: 2px 6px; border-radius: 4px;">PRD Sec 141</span>
            </div>

            <?php if (!empty($recentLogs)): ?>
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <?php foreach ($recentLogs as $log): ?>
                        <div style="padding: 8px 0; border-bottom: 1px solid rgba(255, 255, 255, 0.04); font-size: 12px;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                                <strong style="color: #60A5FA; text-transform: uppercase; font-size: 10px;"><?= \App\Core\View::e($log['action'] ?? 'ACTION') ?></strong>
                                <span style="font-size: 10px; color: var(--admin-muted);"><?= \App\Core\View::e($log['created_at'] ?? '') ?></span>
                            </div>
                            <div style="color: #C9D1D9; font-size: 12px;">
                                <?= \App\Core\View::e($log['description'] ?? '') ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p style="font-size: 13px; color: var(--admin-muted); padding: 16px 0;">No recent audit activity recorded.</p>
            <?php endif; ?>
        </div>

    </div>

</div>

<!-- Interactive Pure Vanilla JS Revenue Chart Controller (PRD Section 78) -->
<script>
(function() {
    // Initial payload provided by server
    let chartState = <?= json_encode($revenueChart ?? ['labels' => [], 'values' => [], 'orders' => []]) ?>;

    const svg = document.getElementById('revenue-svg-chart');
    const tooltip = document.getElementById('chart-tooltip');
    const tooltipLabel = document.getElementById('tooltip-label');
    const tooltipRev = document.getElementById('tooltip-rev');
    const tooltipOrders = document.getElementById('tooltip-orders');
    const totalRevEl = document.getElementById('chart-total-rev');
    const totalOrdersEl = document.getElementById('chart-total-orders');
    const periodButtons = document.querySelectorAll('.period-tab-btn');

    function renderChart(data) {
        if (!svg) return;

        const width = 700;
        const height = 240;
        const paddingLeft = 40;
        const paddingRight = 20;
        const paddingTop = 20;
        const paddingBottom = 35;

        const labels = data.labels || [];
        const values = data.values || [];
        const orders = data.orders || [];

        const n = values.length;
        if (n === 0) return;

        const maxVal = Math.max(...values, 1000);
        const plotWidth = width - paddingLeft - paddingRight;
        const plotHeight = height - paddingTop - paddingBottom;

        // Clear existing elements except <defs>
        const defs = svg.querySelector('defs');
        svg.innerHTML = '';
        if (defs) svg.appendChild(defs);

        // 1. Draw Grid Lines & Y Labels
        const gridSteps = 4;
        for (let i = 0; i <= gridSteps; i++) {
            const y = paddingTop + (plotHeight / gridSteps) * i;
            const val = maxVal - (maxVal / gridSteps) * i;

            // Line
            const line = document.createElementNS('http://www.w3.org/2000/svg', 'line');
            line.setAttribute('x1', paddingLeft);
            line.setAttribute('y1', y);
            line.setAttribute('x2', width - paddingRight);
            line.setAttribute('y2', y);
            line.setAttribute('stroke', 'rgba(255, 255, 255, 0.05)');
            line.setAttribute('stroke-width', '1');
            svg.appendChild(line);

            // Label
            const text = document.createElementNS('http://www.w3.org/2000/svg', 'text');
            text.setAttribute('x', paddingLeft - 8);
            text.setAttribute('y', y + 3);
            text.setAttribute('fill', '#7D8590');
            text.setAttribute('font-size', '9');
            text.setAttribute('text-anchor', 'end');
            text.textContent = val >= 1000 ? Math.round(val / 1000) + 'k' : Math.round(val);
            svg.appendChild(text);
        }

        // 2. Compute Points
        const points = [];
        const stepX = n > 1 ? plotWidth / (n - 1) : plotWidth;

        for (let i = 0; i < n; i++) {
            const x = paddingLeft + (n > 1 ? i * stepX : plotWidth / 2);
            const y = paddingTop + plotHeight - (values[i] / maxVal) * plotHeight;
            points.push({ x, y, val: values[i], order: orders[i] || 0, label: labels[i] || '' });
        }

        // 3. Build Smooth Path & Area
        let pathD = '';
        let areaD = '';

        points.forEach((pt, i) => {
            if (i === 0) {
                pathD += `M ${pt.x} ${pt.y}`;
                areaD += `M ${pt.x} ${paddingTop + plotHeight} L ${pt.x} ${pt.y}`;
            } else {
                const prev = points[i - 1];
                const cx1 = prev.x + (pt.x - prev.x) / 2;
                const cy1 = prev.y;
                const cx2 = prev.x + (pt.x - prev.x) / 2;
                const cy2 = pt.y;
                pathD += ` C ${cx1} ${cy1}, ${cx2} ${cy2}, ${pt.x} ${pt.y}`;
                areaD += ` C ${cx1} ${cy1}, ${cx2} ${cy2}, ${pt.x} ${pt.y}`;
            }
        });

        const lastPt = points[points.length - 1];
        areaD += ` L ${lastPt.x} ${paddingTop + plotHeight} Z`;

        // Area Path
        const areaPath = document.createElementNS('http://www.w3.org/2000/svg', 'path');
        areaPath.setAttribute('d', areaD);
        areaPath.setAttribute('fill', 'url(#revGrad)');
        svg.appendChild(areaPath);

        // Stroke Path
        const linePath = document.createElementNS('http://www.w3.org/2000/svg', 'path');
        linePath.setAttribute('d', pathD);
        linePath.setAttribute('fill', 'none');
        linePath.setAttribute('stroke', '#2563EB');
        linePath.setAttribute('stroke-width', '2.5');
        linePath.setAttribute('stroke-linecap', 'round');
        svg.appendChild(linePath);

        // 4. Draw Interactive Dots & X-Labels
        const labelInterval = Math.max(1, Math.ceil(n / 7));

        points.forEach((pt, i) => {
            // X Label
            if (i % labelInterval === 0 || i === n - 1) {
                const xText = document.createElementNS('http://www.w3.org/2000/svg', 'text');
                xText.setAttribute('x', pt.x);
                xText.setAttribute('y', height - 8);
                xText.setAttribute('fill', '#7D8590');
                xText.setAttribute('font-size', '9');
                xText.setAttribute('text-anchor', 'middle');
                xText.textContent = pt.label;
                svg.appendChild(xText);
            }

            // Dot
            const dot = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
            dot.setAttribute('cx', pt.x);
            dot.setAttribute('cy', pt.y);
            dot.setAttribute('r', '3.5');
            dot.setAttribute('fill', '#2563EB');
            dot.setAttribute('stroke', '#090B0E');
            dot.setAttribute('stroke-width', '1.5');
            dot.style.cursor = 'pointer';
            dot.style.transition = 'r 0.15s ease, fill 0.15s ease';

            // Hover interactions
            dot.addEventListener('mouseenter', function(e) {
                dot.setAttribute('r', '6');
                dot.setAttribute('fill', '#60A5FA');

                if (tooltip && tooltipLabel && tooltipRev && tooltipOrders) {
                    tooltipLabel.textContent = pt.label;
                    tooltipRev.textContent = '৳ ' + Number(pt.val).toLocaleString('en-US', { minimumFractionDigits: 2 });
                    tooltipOrders.textContent = pt.order + ' order(s)';

                    const rect = svg.getBoundingClientRect();
                    const tooltipX = (pt.x / width) * rect.width;
                    const tooltipY = (pt.y / height) * rect.height;

                    tooltip.style.left = Math.min(rect.width - 130, Math.max(10, tooltipX - 60)) + 'px';
                    tooltip.style.top = Math.max(0, tooltipY - 65) + 'px';
                    tooltip.style.display = 'block';
                }
            });

            dot.addEventListener('mouseleave', function() {
                dot.setAttribute('r', '3.5');
                dot.setAttribute('fill', '#2563EB');
                if (tooltip) tooltip.style.display = 'none';
            });

            svg.appendChild(dot);
        });
    }

    // Initial render
    renderChart(chartState);

    // Period switcher event listeners
    periodButtons.forEach(btn => {
        btn.addEventListener('click', async function() {
            const period = this.getAttribute('data-period');
            if (!period) return;

            // Toggle active style
            periodButtons.forEach(b => {
                b.style.background = 'transparent';
                b.style.color = 'var(--admin-muted)';
                b.classList.remove('active-tab');
            });
            this.style.background = 'var(--admin-accent)';
            this.style.color = '#FFFFFF';
            this.classList.add('active-tab');

            try {
                const res = await fetch('/admin/api/dashboard/revenue-chart?period=' + encodeURIComponent(period));
                const json = await res.json();
                if (json && json.success && json.data) {
                    chartState = json.data;
                    renderChart(chartState);

                    if (totalRevEl && chartState.total_revenue !== undefined) {
                        totalRevEl.textContent = '৳ ' + Number(chartState.total_revenue).toLocaleString('en-US', { minimumFractionDigits: 2 });
                    }
                    if (totalOrdersEl && chartState.total_orders !== undefined) {
                        totalOrdersEl.textContent = chartState.total_orders;
                    }
                }
            } catch (err) {
                console.error('Error fetching revenue chart data:', err);
            }
        });
    });

})();
</script>
