<div style="max-width: 1400px; margin: 0 auto;">
    <!-- Welcome Header -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px;">
        <div>
            <h1 style="font-size: 24px; font-weight: 700; color: #FFF; margin-bottom: 4px;">
                Dashboard
            </h1>
            <p style="font-size: 13px; color: var(--admin-muted);">
                Welcome back, <strong><?= \App\Core\View::e($admin->name ?? 'Administrator') ?></strong>. Here is what is happening today.
            </p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="/admin/products/create" style="background: var(--admin-accent); color: #FFF; padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                <span>+</span> Add Product
            </a>
        </div>
    </div>

    <!-- Commercial Limit Banner (PRD Section 05 & 77: 50 Products Commercial Cap) -->
    <?php
        $activeProducts = $stats['active_products'] ?? 0;
        $maxProducts = 50;
        $usagePercent = min(100, round(($activeProducts / $maxProducts) * 100));
        $isNearLimit = $activeProducts >= 45;
    ?>
    <div style="background: var(--admin-surface); border: 1px solid <?= $isNearLimit ? 'rgba(239, 68, 68, 0.4)' : 'var(--admin-border)' ?>; border-radius: 12px; padding: 18px 24px; margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
        <div>
            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
                <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: <?= $isNearLimit ? '#EF4444' : '#60A5FA' ?>; background: <?= $isNearLimit ? 'rgba(239, 68, 68, 0.15)' : 'rgba(37, 99, 235, 0.15)' ?>; padding: 2px 8px; border-radius: 4px;">
                    Commercial Catalog Limit
                </span>
                <span style="font-size: 12px; color: var(--admin-muted);">Package: $299 Single-Vendor High Performance</span>
            </div>
            <div style="font-size: 14px; color: #FFF; font-weight: 600;">
                Active Products: <?= $activeProducts ?> / <?= $maxProducts ?> slots used
            </div>
        </div>
        <div style="width: 240px; max-width: 100%;">
            <div style="display: flex; justify-content: space-between; font-size: 11px; color: var(--admin-muted); margin-bottom: 4px;">
                <span>Usage</span>
                <span><?= $usagePercent ?>%</span>
            </div>
            <div style="background: rgba(255, 255, 255, 0.08); height: 8px; border-radius: 9999px; overflow: hidden;">
                <div style="width: <?= $usagePercent ?>%; height: 100%; background: <?= $isNearLimit ? '#EF4444' : '#2563EB' ?>; border-radius: 9999px; transition: width 0.3s;"></div>
            </div>
        </div>
    </div>

    <!-- Quick Stat Cards -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 18px; margin-bottom: 28px;">
        <!-- Card 1: Total Sales -->
        <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 20px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                <span style="font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.04em; color: var(--admin-muted);">Gross Revenue</span>
                <span style="font-size: 16px;">💰</span>
            </div>
            <div style="font-size: 24px; font-weight: 700; color: #FFF; margin-bottom: 4px;">
                ৳ <?= number_format($stats['total_revenue'] ?? 0, 2) ?>
            </div>
            <div style="font-size: 11px; color: var(--admin-muted);">Lifetime platform sales</div>
        </div>

        <!-- Card 2: Total Orders -->
        <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 20px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                <span style="font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.04em; color: var(--admin-muted);">Orders</span>
                <span style="font-size: 16px;">🛒</span>
            </div>
            <div style="font-size: 24px; font-weight: 700; color: #FFF; margin-bottom: 4px;">
                <?= number_format($stats['total_orders'] ?? 0) ?>
            </div>
            <div style="font-size: 11px; color: var(--admin-muted);">Orders processed</div>
        </div>

        <!-- Card 3: Active Products -->
        <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 20px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                <span style="font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.04em; color: var(--admin-muted);">Products</span>
                <span style="font-size: 16px;">📦</span>
            </div>
            <div style="font-size: 24px; font-weight: 700; color: #FFF; margin-bottom: 4px;">
                <?= $activeProducts ?>
            </div>
            <div style="font-size: 11px; color: var(--admin-muted);"><?= $maxProducts - $activeProducts ?> slots available</div>
        </div>

        <!-- Card 4: Registered Customers -->
        <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 20px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                <span style="font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.04em; color: var(--admin-muted);">Customers</span>
                <span style="font-size: 16px;">👥</span>
            </div>
            <div style="font-size: 24px; font-weight: 700; color: #FFF; margin-bottom: 4px;">
                <?= number_format($stats['total_users'] ?? 0) ?>
            </div>
            <div style="font-size: 11px; color: var(--admin-muted);">Active customer accounts</div>
        </div>
    </div>

    <!-- Secondary Grid: System Status & Recent Logs -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
        <!-- Admin Profile Info -->
        <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 22px;">
            <h2 style="font-size: 15px; font-weight: 600; color: #FFF; margin-bottom: 16px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px;">
                Admin Session Information
            </h2>
            <div style="display: grid; grid-template-columns: 140px 1fr; gap: 10px; font-size: 13px;">
                <span style="color: var(--admin-muted);">Name:</span>
                <span style="color: #FFF; font-weight: 500;"><?= \App\Core\View::e($admin->name ?? 'Administrator') ?></span>

                <span style="color: var(--admin-muted);">Email:</span>
                <span style="color: #FFF; font-weight: 500;"><?= \App\Core\View::e($admin->email ?? 'admin@techstore.com') ?></span>

                <span style="color: var(--admin-muted);">Role:</span>
                <span>
                    <span style="background: rgba(16, 185, 129, 0.15); color: #10B981; padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: 600; text-transform: uppercase;">
                        <?= \App\Core\View::e($admin->role ?? 'superadmin') ?>
                    </span>
                </span>

                <span style="color: var(--admin-muted);">Last Login:</span>
                <span style="color: var(--admin-muted);"><?= \App\Core\View::e($admin->last_login_at ?? 'Current Session') ?></span>

                <span style="color: var(--admin-muted);">Security Mode:</span>
                <span style="color: #10B981; font-weight: 500;">✓ CSRF &amp; Rate-Limiting Enforced</span>
            </div>
        </div>

        <!-- Recent Audit Logs -->
        <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 22px;">
            <h2 style="font-size: 15px; font-weight: 600; color: #FFF; margin-bottom: 16px; border-bottom: 1px solid var(--admin-border); padding-bottom: 10px; display: flex; justify-content: space-between; align-items: center;">
                <span>Recent Admin Audit Log</span>
                <span style="font-size: 11px; color: var(--admin-muted);">PRD Sec 141</span>
            </h2>
            <?php if (!empty($recentLogs)): ?>
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <?php foreach ($recentLogs as $log): ?>
                        <div style="display: flex; justify-content: space-between; align-items: center; font-size: 12px; padding: 8px 0; border-bottom: 1px solid rgba(255, 255, 255, 0.04);">
                            <div>
                                <span style="font-weight: 600; color: #FFF; text-transform: uppercase; margin-right: 6px;">[<?= \App\Core\View::e($log['action'] ?? 'action') ?>]</span>
                                <span style="color: var(--admin-muted);"><?= \App\Core\View::e($log['description'] ?? '') ?></span>
                            </div>
                            <span style="font-size: 11px; color: var(--admin-muted);"><?= \App\Core\View::e($log['created_at'] ?? '') ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p style="font-size: 13px; color: var(--admin-muted); padding: 12px 0;">No recent audit activity recorded.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
