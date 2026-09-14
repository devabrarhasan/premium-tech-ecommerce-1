<div style="max-width: 1400px; margin: 0 auto;">
    <!-- Page Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <div>
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 4px;">
                <h1 style="font-size: 22px; font-weight: 700; color: #FFF;">Promotions &amp; Flash Sales</h1>
                <span style="background: rgba(37, 99, 235, 0.15); color: #60A5FA; border: 1px solid rgba(37, 99, 235, 0.3); font-size: 12px; font-weight: 600; padding: 2px 8px; border-radius: 9999px;">
                    <?= (int) ($stats['total_promotions'] ?? count($promotions)) ?> total
                </span>
            </div>
            <p style="font-size: 13px; color: var(--admin-muted);">Manage marketing campaigns, campaign banners, multi-product discounts, and high-urgency flash sales (PRD Section 95 &amp; 96).</p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="/admin/promotions/create" style="background: var(--admin-accent); color: #FFF; padding: 9px 18px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; transition: background 0.15s;">
                <span>+</span> Create Promotion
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

    <!-- KPI Metric Cards -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
        <!-- Card 1: Total -->
        <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 18px;">
            <div style="font-size: 12px; color: var(--admin-muted); font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">Total Campaigns</div>
            <div style="font-size: 26px; font-weight: 700; color: #FFF;"><?= (int) ($stats['total_promotions'] ?? 0) ?></div>
            <div style="font-size: 12px; color: var(--admin-muted); margin-top: 4px;">All scheduled &amp; active</div>
        </div>

        <!-- Card 2: Active Now -->
        <div style="background: var(--admin-surface); border: 1px solid rgba(16, 185, 129, 0.3); border-radius: 12px; padding: 18px;">
            <div style="font-size: 12px; color: #34D399; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">Active Right Now</div>
            <div style="font-size: 26px; font-weight: 700; color: #34D399;"><?= (int) ($stats['active_promotions'] ?? 0) ?></div>
            <div style="font-size: 12px; color: rgba(52, 211, 153, 0.7); margin-top: 4px;">Currently live on storefront</div>
        </div>

        <!-- Card 3: Scheduled -->
        <div style="background: var(--admin-surface); border: 1px solid rgba(56, 189, 248, 0.3); border-radius: 12px; padding: 18px;">
            <div style="font-size: 12px; color: #38BDF8; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">Upcoming / Scheduled</div>
            <div style="font-size: 26px; font-weight: 700; color: #38BDF8;"><?= (int) ($stats['scheduled_promotions'] ?? 0) ?></div>
            <div style="font-size: 12px; color: rgba(56, 189, 248, 0.7); margin-top: 4px;">Starts in future dates</div>
        </div>

        <!-- Card 4: Expired -->
        <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 18px;">
            <div style="font-size: 12px; color: var(--admin-muted); font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">Ended / Expired</div>
            <div style="font-size: 26px; font-weight: 700; color: #9CA3AF;"><?= (int) ($stats['expired_promotions'] ?? 0) ?></div>
            <div style="font-size: 12px; color: var(--admin-muted); margin-top: 4px;">Completed campaigns</div>
        </div>

        <!-- Card 5: Flash Sales -->
        <div style="background: var(--admin-surface); border: 1px solid rgba(245, 158, 11, 0.3); border-radius: 12px; padding: 18px;">
            <div style="font-size: 12px; color: #FBBF24; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">⚡ Flash Sales</div>
            <div style="font-size: 26px; font-weight: 700; color: #FBBF24;"><?= (int) ($stats['flash_sales_count'] ?? 0) ?></div>
            <div style="font-size: 12px; color: rgba(251, 191, 36, 0.7); margin-top: 4px;">Countdown deal events</div>
        </div>
    </div>

    <!-- Status Tabs -->
    <?php
        $currStatus = strtolower($filters['status'] ?? 'all');
    ?>
    <div style="display: flex; gap: 8px; border-bottom: 1px solid var(--admin-border); margin-bottom: 20px; overflow-x: auto; padding-bottom: 2px;">
        <a href="/admin/promotions?status=all<?= !empty($filters['search']) ? '&search=' . urlencode($filters['search']) : '' ?>" 
           style="padding: 10px 16px; font-size: 13px; font-weight: 600; text-decoration: none; border-bottom: 2px solid <?= $currStatus === 'all' ? 'var(--admin-accent)' : 'transparent' ?>; color: <?= $currStatus === 'all' ? '#FFF' : 'var(--admin-muted)' ?>; white-space: nowrap;">
            All Campaigns (<?= (int) ($stats['total_promotions'] ?? 0) ?>)
        </a>
        <a href="/admin/promotions?status=active<?= !empty($filters['search']) ? '&search=' . urlencode($filters['search']) : '' ?>" 
           style="padding: 10px 16px; font-size: 13px; font-weight: 600; text-decoration: none; border-bottom: 2px solid <?= $currStatus === 'active' ? '#10B981' : 'transparent' ?>; color: <?= $currStatus === 'active' ? '#34D399' : 'var(--admin-muted)' ?>; white-space: nowrap;">
            Active Now (<?= (int) ($stats['active_promotions'] ?? 0) ?>)
        </a>
        <a href="/admin/promotions?status=scheduled<?= !empty($filters['search']) ? '&search=' . urlencode($filters['search']) : '' ?>" 
           style="padding: 10px 16px; font-size: 13px; font-weight: 600; text-decoration: none; border-bottom: 2px solid <?= $currStatus === 'scheduled' ? '#38BDF8' : 'transparent' ?>; color: <?= $currStatus === 'scheduled' ? '#38BDF8' : 'var(--admin-muted)' ?>; white-space: nowrap;">
            Scheduled (<?= (int) ($stats['scheduled_promotions'] ?? 0) ?>)
        </a>
        <a href="/admin/promotions?status=expired<?= !empty($filters['search']) ? '&search=' . urlencode($filters['search']) : '' ?>" 
           style="padding: 10px 16px; font-size: 13px; font-weight: 600; text-decoration: none; border-bottom: 2px solid <?= $currStatus === 'expired' ? '#9CA3AF' : 'transparent' ?>; color: <?= $currStatus === 'expired' ? '#9CA3AF' : 'var(--admin-muted)' ?>; white-space: nowrap;">
            Expired (<?= (int) ($stats['expired_promotions'] ?? 0) ?>)
        </a>
        <a href="/admin/promotions?status=flash_sales<?= !empty($filters['search']) ? '&search=' . urlencode($filters['search']) : '' ?>" 
           style="padding: 10px 16px; font-size: 13px; font-weight: 600; text-decoration: none; border-bottom: 2px solid <?= $currStatus === 'flash_sales' ? '#F59E0B' : 'transparent' ?>; color: <?= $currStatus === 'flash_sales' ? '#FBBF24' : 'var(--admin-muted)' ?>; white-space: nowrap;">
            ⚡ Flash Sales (<?= (int) ($stats['flash_sales_count'] ?? 0) ?>)
        </a>
        <a href="/admin/promotions?status=inactive<?= !empty($filters['search']) ? '&search=' . urlencode($filters['search']) : '' ?>" 
           style="padding: 10px 16px; font-size: 13px; font-weight: 600; text-decoration: none; border-bottom: 2px solid <?= $currStatus === 'inactive' ? '#EF4444' : 'transparent' ?>; color: <?= $currStatus === 'inactive' ? '#F87171' : 'var(--admin-muted)' ?>; white-space: nowrap;">
            Inactive / Paused (<?= (int) ($stats['inactive_promotions'] ?? 0) ?>)
        </a>
    </div>

    <!-- Search Toolbar -->
    <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 16px; margin-bottom: 20px;">
        <form method="GET" action="/admin/promotions" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
            <input type="hidden" name="status" value="<?= \App\Core\View::e($filters['status'] ?? 'all') ?>">
            <div style="flex: 1; min-width: 260px;">
                <input 
                    type="text" 
                    name="search" 
                    value="<?= \App\Core\View::e($filters['search'] ?? '') ?>" 
                    placeholder="Search by campaign name or slug (e.g. Flash Summer, tech-mega)..." 
                    style="width: 100%; padding: 8px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 6px; color: #FFF; font-size: 13px;"
                >
            </div>
            <button type="submit" style="background: var(--admin-surface); border: 1px solid var(--admin-border); color: #FFF; padding: 8px 18px; border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer;">
                Search
            </button>
            <?php if (!empty($filters['search']) || ($filters['status'] ?? 'all') !== 'all'): ?>
                <a href="/admin/promotions" style="color: var(--admin-muted); font-size: 13px; text-decoration: none; padding: 8px 8px;">Clear Filters</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Campaigns Table -->
    <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; overflow: hidden;">
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
                <thead>
                    <tr style="border-bottom: 1px solid var(--admin-border); background: rgba(255,255,255,0.02);">
                        <th style="padding: 14px 20px; font-weight: 600; color: var(--admin-muted); width: 280px;">Campaign Details</th>
                        <th style="padding: 14px 20px; font-weight: 600; color: var(--admin-muted);">Discount</th>
                        <th style="padding: 14px 20px; font-weight: 600; color: var(--admin-muted);">Assigned Products</th>
                        <th style="padding: 14px 20px; font-weight: 600; color: var(--admin-muted);">Active Dates</th>
                        <th style="padding: 14px 20px; font-weight: 600; color: var(--admin-muted);">Status</th>
                        <th style="padding: 14px 20px; font-weight: 600; color: var(--admin-muted); text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($promotions)): ?>
                        <tr>
                            <td colspan="6" style="padding: 56px 20px; text-align: center; color: var(--admin-muted);">
                                <div style="font-size: 36px; margin-bottom: 12px;">⚡</div>
                                <div style="font-size: 16px; font-weight: 600; color: #FFF; margin-bottom: 6px;">No promotion campaigns found</div>
                                <p style="font-size: 13px; max-width: 400px; margin: 0 auto 16px;">Create a promotional event, seasonal sale, or flash sale campaign to highlight discounted tech products.</p>
                                <a href="/admin/promotions/create" style="background: var(--admin-accent); color: #FFF; padding: 8px 18px; border-radius: 6px; font-size: 13px; text-decoration: none; font-weight: 500; display: inline-block;">+ Create Promotion</a>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($promotions as $p): ?>
                            <?php
                                $lifecycle = $p['lifecycle_status'] ?? 'inactive';
                                $badgeBg = '#1E232F';
                                $badgeColor = '#9CA3AF';
                                $badgeLabel = 'Inactive';

                                if ($lifecycle === 'active') {
                                    $badgeBg = 'rgba(16, 185, 129, 0.15)';
                                    $badgeColor = '#34D399';
                                    $badgeLabel = 'Active Now';
                                } elseif ($lifecycle === 'scheduled') {
                                    $badgeBg = 'rgba(56, 189, 248, 0.15)';
                                    $badgeColor = '#38BDF8';
                                    $badgeLabel = 'Scheduled';
                                } elseif ($lifecycle === 'expired') {
                                    $badgeBg = 'rgba(156, 163, 175, 0.12)';
                                    $badgeColor = '#9CA3AF';
                                    $badgeLabel = 'Expired';
                                }
                            ?>
                            <tr style="border-bottom: 1px solid var(--admin-border); transition: background 0.15s;" onmouseover="this.style.background='rgba(255,255,255,0.015)'" onmouseout="this.style.background='transparent'">
                                <!-- Campaign Details -->
                                <td style="padding: 16px 20px; vertical-align: middle;">
                                    <div style="display: flex; align-items: center; gap: 14px;">
                                        <?php if (!empty($p['banner_image'])): ?>
                                            <div style="width: 54px; height: 38px; border-radius: 6px; overflow: hidden; background: #0E1117; border: 1px solid var(--admin-border); flex-shrink: 0;">
                                                <img src="<?= \App\Core\View::e($p['banner_image']) ?>" alt="Banner" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.style.display='none'">
                                            </div>
                                        <?php else: ?>
                                            <div style="width: 54px; height: 38px; border-radius: 6px; background: #141820; border: 1px solid var(--admin-border); display: flex; align-items: center; justify-content: center; color: var(--admin-muted); font-size: 16px; flex-shrink: 0;">
                                                ⚡
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <div style="display: flex; align-items: center; gap: 8px;">
                                                <strong style="color: #FFF; font-size: 14px;"><?= \App\Core\View::e($p['name']) ?></strong>
                                                <?php if (!empty($p['is_flash_sale'])): ?>
                                                    <span style="background: rgba(245, 158, 11, 0.15); color: #FBBF24; border: 1px solid rgba(245, 158, 11, 0.3); font-size: 10px; font-weight: 700; padding: 1px 6px; border-radius: 4px; text-transform: uppercase;">⚡ Flash Sale</span>
                                                <?php endif; ?>
                                            </div>
                                            <div style="font-size: 11px; color: var(--admin-muted); margin-top: 2px;">
                                                slug: <code><?= \App\Core\View::e($p['slug']) ?></code>
                                            </div>
                                            <?php if (!empty($p['description'])): ?>
                                                <div style="font-size: 12px; color: #9CA3AF; margin-top: 4px; max-width: 240px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                                    <?= \App\Core\View::e($p['description']) ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>

                                <!-- Discount -->
                                <td style="padding: 16px 20px; vertical-align: middle;">
                                    <div style="display: inline-flex; align-items: center; gap: 6px; background: rgba(37, 99, 235, 0.12); color: #60A5FA; border: 1px solid rgba(37, 99, 235, 0.25); padding: 4px 10px; border-radius: 6px; font-weight: 700; font-size: 13px;">
                                        <?= \App\Core\View::e($p['display_discount']) ?>
                                    </div>
                                    <div style="font-size: 11px; color: var(--admin-muted); margin-top: 4px; text-transform: capitalize;">
                                        <?= \App\Core\View::e($p['discount_type']) ?> discount
                                    </div>
                                </td>

                                <!-- Assigned Products -->
                                <td style="padding: 16px 20px; vertical-align: middle;">
                                    <div style="display: inline-flex; align-items: center; gap: 6px; background: #0E1117; border: 1px solid var(--admin-border); padding: 4px 10px; border-radius: 6px; font-size: 12px; color: #FFF; font-weight: 500;">
                                        <span>📦</span> <?= (int) $p['products_count'] ?> products
                                    </div>
                                </td>

                                <!-- Active Dates -->
                                <td style="padding: 16px 20px; vertical-align: middle;">
                                    <div style="font-size: 12px; color: #FFF; font-weight: 500;">
                                        <?= date('M d, Y H:i', strtotime($p['start_date'])) ?>
                                    </div>
                                    <div style="font-size: 11px; color: var(--admin-muted); margin-top: 2px;">
                                        to <?= date('M d, Y H:i', strtotime($p['end_date'])) ?>
                                    </div>
                                </td>

                                <!-- Status Badge & Toggle -->
                                <td style="padding: 16px 20px; vertical-align: middle;">
                                    <div style="display: flex; flex-direction: column; gap: 6px;">
                                        <span style="background: <?= $badgeBg ?>; color: <?= $badgeColor ?>; font-size: 11px; font-weight: 600; padding: 2px 8px; border-radius: 9999px; display: inline-block; width: fit-content;">
                                            <?= $badgeLabel ?>
                                        </span>
                                        <form action="/admin/promotions/<?= (int) $p['id'] ?>/toggle-status" method="POST" style="margin: 0;">
                                            <?= csrf_field() ?>
                                            <button type="submit" style="background: none; border: none; padding: 0; color: var(--admin-muted); font-size: 11px; cursor: pointer; text-decoration: underline;" onmouseover="this.style.color='#FFF'" onmouseout="this.style.color='var(--admin-muted)'">
                                                <?= $p['status'] === 'active' ? 'Pause Campaign' : 'Resume Campaign' ?>
                                            </button>
                                        </form>
                                    </div>
                                </td>

                                <!-- Actions -->
                                <td style="padding: 16px 20px; vertical-align: middle; text-align: right;">
                                    <div style="display: inline-flex; align-items: center; gap: 8px;">
                                        <a href="/admin/promotions/<?= (int) $p['id'] ?>/edit" style="background: rgba(255,255,255,0.06); color: #FFF; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 500; text-decoration: none; border: 1px solid var(--admin-border); transition: background 0.15s;" onmouseover="this.style.background='rgba(255,255,255,0.1)'" onmouseout="this.style.background='rgba(255,255,255,0.06)'">
                                            Edit
                                        </a>
                                        <form action="/admin/promotions/<?= (int) $p['id'] ?>/delete" method="POST" style="margin: 0;" onsubmit="return confirm('Are you sure you want to permanently delete this promotion campaign?');">
                                            <?= csrf_field() ?>
                                            <button type="submit" style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.25); color: #F87171; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 500; cursor: pointer; transition: background 0.15s;" onmouseover="this.style.background='rgba(239, 68, 68, 0.2)'" onmouseout="this.style.background='rgba(239, 68, 68, 0.1)'">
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
</div>
