<div style="max-width: 1400px; margin: 0 auto;">
    <!-- Page Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <div>
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 4px;">
                <h1 style="font-size: 22px; font-weight: 700; color: #FFF;">Coupons &amp; Discounts</h1>
                <span style="background: rgba(37, 99, 235, 0.15); color: #60A5FA; border: 1px solid rgba(37, 99, 235, 0.3); font-size: 12px; font-weight: 600; padding: 2px 8px; border-radius: 9999px;">
                    <?= count($coupons) ?> total
                </span>
            </div>
            <p style="font-size: 13px; color: var(--admin-muted);">Manage promotional voucher codes, percentage discounts, minimum cart requirements, and usage quotas (PRD Section 94).</p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="/admin/coupons/create" style="background: var(--admin-accent); color: #FFF; padding: 9px 18px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; transition: background 0.15s;">
                <span>+</span> Create Coupon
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

    <!-- Search and Filter Bar -->
    <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 16px; margin-bottom: 20px;">
        <form method="GET" action="/admin/coupons" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
            <div style="flex: 1; min-width: 240px;">
                <input 
                    type="text" 
                    name="search" 
                    value="<?= \App\Core\View::e($filters['search'] ?? '') ?>" 
                    placeholder="Search coupon code (e.g. TECH10, FLAGSHIP500)..." 
                    style="width: 100%; padding: 8px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 6px; color: #FFF; font-size: 13px;"
                >
            </div>
            <div style="width: 160px;">
                <select name="status" style="width: 100%; padding: 8px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 6px; color: #FFF; font-size: 13px;">
                    <option value="">All Statuses</option>
                    <option value="active" <?= ($filters['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active Only</option>
                    <option value="inactive" <?= ($filters['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive Only</option>
                </select>
            </div>
            <button type="submit" style="background: var(--admin-surface); border: 1px solid var(--admin-border); color: #FFF; padding: 8px 16px; border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer;">
                Filter
            </button>
            <?php if (!empty($filters['search']) || !empty($filters['status'])): ?>
                <a href="/admin/coupons" style="color: var(--admin-muted); font-size: 13px; text-decoration: none; padding: 8px 6px;">Reset</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Coupons Table Card -->
    <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; overflow: hidden;">
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
                <thead>
                    <tr style="border-bottom: 1px solid var(--admin-border); background: rgba(255,255,255,0.02);">
                        <th style="padding: 14px 20px; font-weight: 600; color: var(--admin-muted); width: 180px;">Coupon Code</th>
                        <th style="padding: 14px 20px; font-weight: 600; color: var(--admin-muted);">Discount</th>
                        <th style="padding: 14px 20px; font-weight: 600; color: var(--admin-muted);">Min Order</th>
                        <th style="padding: 14px 20px; font-weight: 600; color: var(--admin-muted);">Max Cap</th>
                        <th style="padding: 14px 20px; font-weight: 600; color: var(--admin-muted);">Usage / Limit</th>
                        <th style="padding: 14px 20px; font-weight: 600; color: var(--admin-muted);">Customer Limit</th>
                        <th style="padding: 14px 20px; font-weight: 600; color: var(--admin-muted);">Validity Period</th>
                        <th style="padding: 14px 20px; font-weight: 600; color: var(--admin-muted);">Status</th>
                        <th style="padding: 14px 20px; font-weight: 600; color: var(--admin-muted); text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($coupons)): ?>
                        <tr>
                            <td colspan="9" style="padding: 48px 20px; text-align: center; color: var(--admin-muted);">
                                <div style="font-size: 32px; margin-bottom: 12px;">🎟️</div>
                                <div style="font-size: 15px; font-weight: 600; color: #FFF; margin-bottom: 6px;">No coupons found</div>
                                <p style="font-size: 13px; max-width: 360px; margin: 0 auto 16px;">Create your first promo code or adjust your search filters to view existing campaigns.</p>
                                <a href="/admin/coupons/create" style="background: var(--admin-accent); color: #FFF; padding: 8px 16px; border-radius: 6px; font-size: 13px; text-decoration: none; font-weight: 500; display: inline-block;">+ Create Coupon</a>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($coupons as $c): ?>
                            <?php
                                $isExpired = !empty($c['is_expired']);
                                $notStarted = !empty($c['not_started']);
                                $isExhausted = !empty($c['is_exhausted']);
                                $isActive = $c['status'] === 'active' && !$isExpired && !$notStarted && !$isExhausted;
                            ?>
                            <tr style="border-bottom: 1px solid var(--admin-border); transition: background 0.15s;">
                                <!-- Code -->
                                <td style="padding: 14px 20px;">
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <code style="background: rgba(37, 99, 235, 0.15); color: #60A5FA; border: 1px solid rgba(37, 99, 235, 0.3); font-weight: 700; padding: 3px 8px; border-radius: 4px; font-size: 13px; letter-spacing: 0.04em;">
                                            <?= \App\Core\View::e($c['code']) ?>
                                        </code>
                                    </div>
                                </td>

                                <!-- Discount -->
                                <td style="padding: 14px 20px;">
                                    <span style="font-weight: 700; color: #34D399; font-size: 14px;">
                                        <?= \App\Core\View::e($c['display_discount']) ?>
                                    </span>
                                    <div style="font-size: 11px; color: var(--admin-muted); text-transform: capitalize;">
                                        <?= \App\Core\View::e($c['discount_type']) ?> discount
                                    </div>
                                </td>

                                <!-- Min Order -->
                                <td style="padding: 14px 20px; color: #FFF;">
                                    <?php if ($c['min_order_amount'] > 0): ?>
                                        ৳<?= number_format($c['min_order_amount'], 0) ?>
                                    <?php else: ?>
                                        <span style="color: var(--admin-muted);">None (৳0)</span>
                                    <?php endif; ?>
                                </td>

                                <!-- Max Cap -->
                                <td style="padding: 14px 20px; color: #FFF;">
                                    <?php if (!empty($c['max_discount_amount'])): ?>
                                        ৳<?= number_format($c['max_discount_amount'], 0) ?>
                                    <?php else: ?>
                                        <span style="color: var(--admin-muted);">No Cap</span>
                                    <?php endif; ?>
                                </td>

                                <!-- Usage / Limit -->
                                <td style="padding: 14px 20px;">
                                    <div style="display: flex; align-items: center; gap: 6px;">
                                        <span style="font-weight: 600; color: #FFF;"><?= $c['used_count'] ?></span>
                                        <span style="color: var(--admin-muted);">/</span>
                                        <span style="color: var(--admin-muted);"><?= $c['usage_limit'] !== null ? $c['usage_limit'] : '∞' ?></span>
                                    </div>
                                    <?php if ($isExhausted): ?>
                                        <span style="font-size: 10px; color: #EF4444; font-weight: 600;">MAX USAGE REACHED</span>
                                    <?php endif; ?>
                                </td>

                                <!-- Per Customer -->
                                <td style="padding: 14px 20px; color: #FFF;">
                                    <?= $c['per_customer_limit'] ?> <?= $c['per_customer_limit'] === 1 ? 'use' : 'uses' ?> / user
                                </td>

                                <!-- Validity Period -->
                                <td style="padding: 14px 20px;">
                                    <?php if (empty($c['start_date']) && empty($c['end_date'])): ?>
                                        <span style="color: #34D399; font-size: 12px; font-weight: 500;">Perpetual</span>
                                    <?php else: ?>
                                        <div style="font-size: 12px; color: #E6EDF3;">
                                            <?= !empty($c['start_date']) ? date('M j, Y', strtotime($c['start_date'])) : 'Any' ?>
                                            <span style="color: var(--admin-muted);">to</span>
                                            <?= !empty($c['end_date']) ? date('M j, Y', strtotime($c['end_date'])) : 'Ongoing' ?>
                                        </div>
                                        <?php if ($isExpired): ?>
                                            <span style="font-size: 10px; color: #EF4444; font-weight: 600;">EXPIRED</span>
                                        <?php elseif ($notStarted): ?>
                                            <span style="font-size: 10px; color: #F59E0B; font-weight: 600;">SCHEDULED</span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </td>

                                <!-- Status -->
                                <td style="padding: 14px 20px;">
                                    <?php if ($c['status'] === 'inactive'): ?>
                                        <span style="display: inline-flex; align-items: center; gap: 4px; background: rgba(239, 68, 68, 0.15); color: #F87171; padding: 3px 8px; border-radius: 9999px; font-size: 11px; font-weight: 600;">
                                            <span style="width: 6px; height: 6px; border-radius: 50%; background: #EF4444;"></span> Inactive
                                        </span>
                                    <?php elseif ($isExpired): ?>
                                        <span style="display: inline-flex; align-items: center; gap: 4px; background: rgba(107, 114, 128, 0.2); color: #9CA3AF; padding: 3px 8px; border-radius: 9999px; font-size: 11px; font-weight: 600;">
                                            <span style="width: 6px; height: 6px; border-radius: 50%; background: #6B7280;"></span> Expired
                                        </span>
                                    <?php elseif ($isExhausted): ?>
                                        <span style="display: inline-flex; align-items: center; gap: 4px; background: rgba(245, 158, 11, 0.15); color: #FBBF24; padding: 3px 8px; border-radius: 9999px; font-size: 11px; font-weight: 600;">
                                            <span style="width: 6px; height: 6px; border-radius: 50%; background: #F59E0B;"></span> Exhausted
                                        </span>
                                    <?php else: ?>
                                        <span style="display: inline-flex; align-items: center; gap: 4px; background: rgba(16, 185, 129, 0.15); color: #34D399; padding: 3px 8px; border-radius: 9999px; font-size: 11px; font-weight: 600;">
                                            <span style="width: 6px; height: 6px; border-radius: 50%; background: #10B981;"></span> Active
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <!-- Actions -->
                                <td style="padding: 14px 20px; text-align: right;">
                                    <div style="display: inline-flex; gap: 6px; align-items: center;">
                                        <a href="/admin/coupons/<?= $c['id'] ?>/edit" style="color: #60A5FA; background: rgba(37, 99, 235, 0.1); border: 1px solid rgba(37, 99, 235, 0.2); padding: 5px 10px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: 500;">
                                            Edit
                                        </a>

                                        <form method="POST" action="/admin/coupons/<?= $c['id'] ?>/toggle-status" style="display: inline;">
                                            <?= csrf_field() ?>
                                            <button type="submit" style="background: transparent; border: 1px solid var(--admin-border); color: var(--admin-muted); padding: 5px 10px; border-radius: 6px; font-size: 12px; cursor: pointer;">
                                                <?= $c['status'] === 'active' ? 'Disable' : 'Enable' ?>
                                            </button>
                                        </form>

                                        <form method="POST" action="/admin/coupons/<?= $c['id'] ?>/delete" onsubmit="return confirm('Are you sure you want to delete coupon <?= \App\Core\View::e($c['code']) ?>?');" style="display: inline;">
                                            <?= csrf_field() ?>
                                            <button type="submit" style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); color: #F87171; padding: 5px 10px; border-radius: 6px; font-size: 12px; cursor: pointer;">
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
