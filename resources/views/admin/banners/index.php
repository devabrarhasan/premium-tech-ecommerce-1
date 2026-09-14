<div style="max-width: 1400px; margin: 0 auto;">
    <!-- Page Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <div>
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 4px;">
                <h1 style="font-size: 22px; font-weight: 700; color: #FFF;">Banner Management</h1>
                <span style="background: rgba(37, 99, 235, 0.15); color: #60A5FA; border: 1px solid rgba(37, 99, 235, 0.3); font-size: 12px; font-weight: 600; padding: 2px 8px; border-radius: 9999px;">
                    <?= (int) ($stats['total'] ?? count($banners)) ?> total
                </span>
            </div>
            <p style="font-size: 13px; color: var(--admin-muted);">Manage desktop &amp; mobile responsive hero slides, promotional banners, scheduling, and display priority (PRD Section 98).</p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="/" target="_blank" style="background: var(--admin-surface); color: var(--admin-text); border: 1px solid var(--admin-border); padding: 9px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                <span>🌐</span> View Storefront
            </a>
            <a href="/admin/banners/create" style="background: var(--admin-accent); color: #FFF; padding: 9px 18px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                <span>+</span> Create Banner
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
            <div style="font-size: 12px; color: var(--admin-muted); font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">Total Banners</div>
            <div style="font-size: 26px; font-weight: 700; color: #FFF;"><?= (int) ($stats['total'] ?? 0) ?></div>
            <div style="font-size: 12px; color: var(--admin-muted); margin-top: 4px;">Configured across store</div>
        </div>

        <!-- Card 2: Active Now -->
        <div style="background: var(--admin-surface); border: 1px solid rgba(16, 185, 129, 0.3); border-radius: 12px; padding: 18px;">
            <div style="font-size: 12px; color: #34D399; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">Currently Active</div>
            <div style="font-size: 26px; font-weight: 700; color: #34D399;"><?= (int) ($stats['active'] ?? 0) ?></div>
            <div style="font-size: 12px; color: rgba(52, 211, 153, 0.7); margin-top: 4px;">Live on storefront right now</div>
        </div>

        <!-- Card 3: Scheduled -->
        <div style="background: var(--admin-surface); border: 1px solid rgba(56, 189, 248, 0.3); border-radius: 12px; padding: 18px;">
            <div style="font-size: 12px; color: #38BDF8; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">Upcoming / Scheduled</div>
            <div style="font-size: 26px; font-weight: 700; color: #38BDF8;"><?= (int) ($stats['scheduled'] ?? 0) ?></div>
            <div style="font-size: 12px; color: rgba(56, 189, 248, 0.7); margin-top: 4px;">Starts on future date</div>
        </div>

        <!-- Card 4: Expired -->
        <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 18px;">
            <div style="font-size: 12px; color: var(--admin-muted); font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">Past / Expired</div>
            <div style="font-size: 26px; font-weight: 700; color: #9CA3AF;"><?= (int) ($stats['expired'] ?? 0) ?></div>
            <div style="font-size: 12px; color: var(--admin-muted); margin-top: 4px;">Past campaign end date</div>
        </div>

        <!-- Card 5: Inactive -->
        <div style="background: var(--admin-surface); border: 1px solid rgba(239, 68, 68, 0.3); border-radius: 12px; padding: 18px;">
            <div style="font-size: 12px; color: #F87171; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">Disabled</div>
            <div style="font-size: 26px; font-weight: 700; color: #F87171;"><?= (int) ($stats['inactive'] ?? 0) ?></div>
            <div style="font-size: 12px; color: rgba(248, 113, 113, 0.7); margin-top: 4px;">Manually toggled off</div>
        </div>
    </div>

    <!-- Status Tabs -->
    <?php
        $currStatus = strtolower($filters['status'] ?? 'all');
        $searchParam = !empty($filters['search']) ? '&search=' . urlencode($filters['search']) : '';
        $posParam = !empty($filters['position']) ? '&position=' . urlencode($filters['position']) : '';
    ?>
    <div style="display: flex; gap: 8px; border-bottom: 1px solid var(--admin-border); margin-bottom: 20px; overflow-x: auto; padding-bottom: 2px;">
        <a href="/admin/banners?status=all<?= $searchParam ?><?= $posParam ?>" 
           style="padding: 10px 16px; font-size: 13px; font-weight: 600; text-decoration: none; border-bottom: 2px solid <?= $currStatus === 'all' ? 'var(--admin-accent)' : 'transparent' ?>; color: <?= $currStatus === 'all' ? '#FFF' : 'var(--admin-muted)' ?>; white-space: nowrap;">
            All (<?= (int) ($stats['total'] ?? 0) ?>)
        </a>
        <a href="/admin/banners?status=active<?= $searchParam ?><?= $posParam ?>" 
           style="padding: 10px 16px; font-size: 13px; font-weight: 600; text-decoration: none; border-bottom: 2px solid <?= $currStatus === 'active' ? 'var(--admin-accent)' : 'transparent' ?>; color: <?= $currStatus === 'active' ? '#FFF' : 'var(--admin-muted)' ?>; white-space: nowrap;">
            Active Now (<?= (int) ($stats['active'] ?? 0) ?>)
        </a>
        <a href="/admin/banners?status=scheduled<?= $searchParam ?><?= $posParam ?>" 
           style="padding: 10px 16px; font-size: 13px; font-weight: 600; text-decoration: none; border-bottom: 2px solid <?= $currStatus === 'scheduled' ? 'var(--admin-accent)' : 'transparent' ?>; color: <?= $currStatus === 'scheduled' ? '#FFF' : 'var(--admin-muted)' ?>; white-space: nowrap;">
            Scheduled (<?= (int) ($stats['scheduled'] ?? 0) ?>)
        </a>
        <a href="/admin/banners?status=expired<?= $searchParam ?><?= $posParam ?>" 
           style="padding: 10px 16px; font-size: 13px; font-weight: 600; text-decoration: none; border-bottom: 2px solid <?= $currStatus === 'expired' ? 'var(--admin-accent)' : 'transparent' ?>; color: <?= $currStatus === 'expired' ? '#FFF' : 'var(--admin-muted)' ?>; white-space: nowrap;">
            Expired (<?= (int) ($stats['expired'] ?? 0) ?>)
        </a>
        <a href="/admin/banners?status=inactive<?= $searchParam ?><?= $posParam ?>" 
           style="padding: 10px 16px; font-size: 13px; font-weight: 600; text-decoration: none; border-bottom: 2px solid <?= $currStatus === 'inactive' ? 'var(--admin-accent)' : 'transparent' ?>; color: <?= $currStatus === 'inactive' ? '#FFF' : 'var(--admin-muted)' ?>; white-space: nowrap;">
            Inactive (<?= (int) ($stats['inactive'] ?? 0) ?>)
        </a>
    </div>

    <!-- Search and Filter Bar -->
    <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 16px; margin-bottom: 24px;">
        <form method="GET" action="/admin/banners" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
            <input type="hidden" name="status" value="<?= \App\Core\View::e($currStatus) ?>">
            
            <div style="flex: 1; min-width: 260px; position: relative;">
                <input type="text" 
                       name="search" 
                       value="<?= \App\Core\View::e($filters['search'] ?? '') ?>" 
                       placeholder="Search banners by title, subtitle, or CTA..." 
                       style="width: 100%; background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 9px 14px 9px 36px; border-radius: 8px; font-size: 13px; outline: none;">
                <span style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--admin-muted); font-size: 14px;">🔍</span>
            </div>

            <div style="min-width: 180px;">
                <select name="position" style="width: 100%; background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 9px 12px; border-radius: 8px; font-size: 13px; outline: none;">
                    <option value="">All Positions</option>
                    <option value="homepage" <?= ($filters['position'] ?? '') === 'homepage' ? 'selected' : '' ?>>Homepage Hero</option>
                    <option value="category" <?= ($filters['position'] ?? '') === 'category' ? 'selected' : '' ?>>Category Banner</option>
                    <option value="promo" <?= ($filters['position'] ?? '') === 'promo' ? 'selected' : '' ?>>Promotional Strip</option>
                </select>
            </div>

            <button type="submit" style="background: var(--admin-accent); color: #FFF; border: none; padding: 9px 18px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer;">
                Filter
            </button>

            <?php if (!empty($filters['search']) || !empty($filters['position']) || $currStatus !== 'all'): ?>
                <a href="/admin/banners" style="background: transparent; color: var(--admin-muted); border: 1px solid var(--admin-border); padding: 9px 14px; border-radius: 8px; font-size: 13px; text-decoration: none;">
                    Reset
                </a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Banners Table Card -->
    <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; overflow: hidden;">
        <div style="padding: 16px 20px; border-bottom: 1px solid var(--admin-border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
            <div>
                <h2 style="font-size: 15px; font-weight: 600; color: #FFF; margin: 0;">Banners &amp; Sliders List</h2>
                <div style="font-size: 12px; color: var(--admin-muted); margin-top: 2px;">
                    Order determines sequence in hero carousel. Use arrow buttons to adjust priority.
                </div>
            </div>
            <div style="font-size: 12px; color: var(--admin-muted);">
                Showing <strong><?= count($banners) ?></strong> banner<?= count($banners) !== 1 ? 's' : '' ?>
            </div>
        </div>

        <?php if (empty($banners)): ?>
            <div style="text-align: center; padding: 60px 20px;">
                <div style="font-size: 42px; margin-bottom: 12px; opacity: 0.6;">🖼️</div>
                <h3 style="font-size: 16px; font-weight: 600; color: #FFF; margin-bottom: 6px;">No banners found</h3>
                <p style="font-size: 13px; color: var(--admin-muted); max-width: 420px; margin: 0 auto 20px;">
                    <?= !empty($filters['search']) || !empty($filters['position']) || $currStatus !== 'all' ? 'Try adjusting your search criteria or status filter.' : 'Create your first flagship hero banner to showcase products on the storefront.' ?>
                </p>
                <a href="/admin/banners/create" style="background: var(--admin-accent); color: #FFF; padding: 9px 18px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                    <span>+</span> Create New Banner
                </a>
            </div>
        <?php else: ?>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;" id="bannersTable">
                    <thead>
                        <tr style="border-bottom: 1px solid var(--admin-border); background: rgba(255,255,255,0.02);">
                            <th style="padding: 12px 16px; color: var(--admin-muted); font-weight: 600; width: 80px;">Order</th>
                            <th style="padding: 12px 16px; color: var(--admin-muted); font-weight: 600; width: 140px;">Preview</th>
                            <th style="padding: 12px 16px; color: var(--admin-muted); font-weight: 600;">Title / Position</th>
                            <th style="padding: 12px 16px; color: var(--admin-muted); font-weight: 600;">Call to Action</th>
                            <th style="padding: 12px 16px; color: var(--admin-muted); font-weight: 600;">Schedule</th>
                            <th style="padding: 12px 16px; color: var(--admin-muted); font-weight: 600; text-align: center;">Status</th>
                            <th style="padding: 12px 16px; color: var(--admin-muted); font-weight: 600; text-align: right; width: 140px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $totalBanners = count($banners);
                        foreach ($banners as $index => $b): 
                            $bModel = new \App\Models\Banner($b);
                            $lifecycle = $bModel->getLifecycleStatus();
                        ?>
                            <tr style="border-bottom: 1px solid var(--admin-border); transition: background 0.15s;" data-banner-id="<?= (int) $b['id'] ?>">
                                <!-- Order & Arrows -->
                                <td style="padding: 14px 16px; vertical-align: middle;">
                                    <div style="display: flex; align-items: center; gap: 6px;">
                                        <span style="font-weight: 700; color: #FFF; font-size: 13px; min-width: 20px;">
                                            <?= (int) ($b['sort_order'] ?? ($index + 1)) ?>
                                        </span>
                                        <div style="display: flex; flex-direction: column; gap: 2px;">
                                            <button type="button" 
                                                    onclick="moveBanner(<?= (int) $b['id'] ?>, -1)" 
                                                    <?= $index === 0 ? 'disabled style="opacity: 0.3; cursor: not-allowed;"' : 'style="cursor: pointer;"' ?>
                                                    title="Move Up" 
                                                    style="background: transparent; border: 1px solid var(--admin-border); color: var(--admin-text); border-radius: 4px; padding: 1px 4px; font-size: 9px; line-height: 1;">
                                                ▲
                                            </button>
                                            <button type="button" 
                                                    onclick="moveBanner(<?= (int) $b['id'] ?>, 1)" 
                                                    <?= $index === $totalBanners - 1 ? 'disabled style="opacity: 0.3; cursor: not-allowed;"' : 'style="cursor: pointer;"' ?>
                                                    title="Move Down" 
                                                    style="background: transparent; border: 1px solid var(--admin-border); color: var(--admin-text); border-radius: 4px; padding: 1px 4px; font-size: 9px; line-height: 1;">
                                                ▼
                                            </button>
                                        </div>
                                    </div>
                                </td>

                                <!-- Thumbnail Previews -->
                                <td style="padding: 14px 16px; vertical-align: middle;">
                                    <div style="display: flex; flex-direction: column; gap: 4px;">
                                        <!-- Desktop preview -->
                                        <div style="width: 120px; height: 50px; border-radius: 6px; overflow: hidden; background: #111; border: 1px solid var(--admin-border); position: relative;" title="Desktop View (1920x600)">
                                            <?php if (!empty($b['desktop_image'])): ?>
                                                <img src="<?= \App\Core\View::e($b['desktop_image']) ?>" alt="Desktop Banner" style="width: 100%; height: 100%; object-fit: cover;">
                                            <?php else: ?>
                                                <div style="display: flex; align-items: center; justify-content: center; height: 100%; font-size: 10px; color: var(--admin-muted);">No Desktop</div>
                                            <?php endif; ?>
                                            <span style="position: absolute; bottom: 2px; right: 4px; background: rgba(0,0,0,0.7); color: #FFF; font-size: 8px; padding: 1px 3px; border-radius: 3px; font-family: monospace;">DESK</span>
                                        </div>

                                        <!-- Mobile preview badge/indicator -->
                                        <?php if (!empty($b['mobile_image'])): ?>
                                            <div style="display: flex; align-items: center; gap: 4px; font-size: 10px; color: #38BDF8;">
                                                <span>📱</span> <span>Mobile Art Directed</span>
                                            </div>
                                        <?php else: ?>
                                            <div style="display: flex; align-items: center; gap: 4px; font-size: 10px; color: var(--admin-muted);">
                                                <span>📱</span> <span>Desktop Fallback</span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </td>

                                <!-- Title, Subtitle, Position -->
                                <td style="padding: 14px 16px; vertical-align: middle;">
                                    <div style="font-weight: 600; color: #FFF; font-size: 14px; margin-bottom: 2px;">
                                        <?= \App\Core\View::e($b['title']) ?>
                                    </div>
                                    <?php if (!empty($b['subtitle'])): ?>
                                        <div style="font-size: 12px; color: var(--admin-muted); margin-bottom: 6px; max-width: 320px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                            <?= \App\Core\View::e($b['subtitle']) ?>
                                        </div>
                                    <?php endif; ?>
                                    <div style="display: flex; align-items: center; gap: 6px;">
                                        <span style="display: inline-block; background: rgba(255,255,255,0.06); color: var(--admin-muted); font-size: 10px; font-weight: 600; padding: 2px 6px; border-radius: 4px; text-transform: uppercase; letter-spacing: 0.5px;">
                                            📍 <?= \App\Core\View::e($b['position'] ?? 'homepage') ?>
                                        </span>
                                    </div>
                                </td>

                                <!-- Call to Action -->
                                <td style="padding: 14px 16px; vertical-align: middle;">
                                    <?php if (!empty($b['cta_text'])): ?>
                                        <div style="font-weight: 500; color: #FFF; font-size: 12px;">
                                            <?= \App\Core\View::e($b['cta_text']) ?>
                                        </div>
                                        <div style="font-size: 11px; color: #60A5FA; max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                            <?= \App\Core\View::e($b['cta_link'] ?: '#') ?>
                                        </div>
                                    <?php else: ?>
                                        <span style="color: var(--admin-muted); font-size: 12px;">None</span>
                                    <?php endif; ?>
                                </td>

                                <!-- Schedule -->
                                <td style="padding: 14px 16px; vertical-align: middle;">
                                    <div style="display: flex; flex-direction: column; gap: 4px;">
                                        <!-- Lifecycle Status Badge -->
                                        <?php if ($lifecycle === 'active'): ?>
                                            <span style="display: inline-flex; align-items: center; gap: 4px; width: fit-content; background: rgba(16, 185, 129, 0.15); color: #34D399; border: 1px solid rgba(16, 185, 129, 0.3); font-size: 11px; font-weight: 600; padding: 2px 7px; border-radius: 9999px;">
                                                <span style="width: 6px; height: 6px; border-radius: 50%; background: #34D399;"></span> Live
                                            </span>
                                        <?php elseif ($lifecycle === 'scheduled'): ?>
                                            <span style="display: inline-flex; align-items: center; gap: 4px; width: fit-content; background: rgba(56, 189, 248, 0.15); color: #38BDF8; border: 1px solid rgba(56, 189, 248, 0.3); font-size: 11px; font-weight: 600; padding: 2px 7px; border-radius: 9999px;">
                                                <span>⏳</span> Upcoming
                                            </span>
                                        <?php elseif ($lifecycle === 'expired'): ?>
                                            <span style="display: inline-flex; align-items: center; gap: 4px; width: fit-content; background: rgba(107, 114, 128, 0.15); color: #9CA3AF; border: 1px solid rgba(107, 114, 128, 0.3); font-size: 11px; font-weight: 600; padding: 2px 7px; border-radius: 9999px;">
                                                <span>⏰</span> Expired
                                            </span>
                                        <?php else: ?>
                                            <span style="display: inline-flex; align-items: center; gap: 4px; width: fit-content; background: rgba(239, 68, 68, 0.15); color: #F87171; border: 1px solid rgba(239, 68, 68, 0.3); font-size: 11px; font-weight: 600; padding: 2px 7px; border-radius: 9999px;">
                                                <span>✖</span> Disabled
                                            </span>
                                        <?php endif; ?>

                                        <!-- Date range text -->
                                        <div style="font-size: 11px; color: var(--admin-muted);">
                                            <?php if (!empty($b['start_date']) && !empty($b['end_date'])): ?>
                                                <?= date('M d, Y', strtotime($b['start_date'])) ?> &rarr; <?= date('M d, Y', strtotime($b['end_date'])) ?>
                                            <?php elseif (!empty($b['start_date'])): ?>
                                                From <?= date('M d, Y', strtotime($b['start_date'])) ?>
                                            <?php elseif (!empty($b['end_date'])): ?>
                                                Until <?= date('M d, Y', strtotime($b['end_date'])) ?>
                                            <?php else: ?>
                                                Always Active (No limits)
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>

                                <!-- Toggle Status -->
                                <td style="padding: 14px 16px; vertical-align: middle; text-align: center;">
                                    <form method="POST" action="/admin/banners/<?= (int) $b['id'] ?>/toggle-status" style="display: inline;">
                                        <?= csrf_field() ?>
                                        <button type="submit" 
                                                title="Click to toggle active status"
                                                style="background: <?= $b['status'] === 'active' ? 'rgba(16, 185, 129, 0.15)' : 'rgba(239, 68, 68, 0.15)' ?>; 
                                                       color: <?= $b['status'] === 'active' ? '#34D399' : '#F87171' ?>; 
                                                       border: 1px solid <?= $b['status'] === 'active' ? 'rgba(16, 185, 129, 0.3)' : 'rgba(239, 68, 68, 0.3)' ?>; 
                                                       padding: 5px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer;">
                                            <?= $b['status'] === 'active' ? 'Active' : 'Inactive' ?>
                                        </button>
                                    </form>
                                </td>

                                <!-- Actions -->
                                <td style="padding: 14px 16px; vertical-align: middle; text-align: right;">
                                    <div style="display: flex; gap: 8px; justify-content: flex-end;">
                                        <a href="/admin/banners/<?= (int) $b['id'] ?>/edit" 
                                           style="background: var(--admin-surface); color: var(--admin-text); border: 1px solid var(--admin-border); padding: 5px 10px; border-radius: 6px; font-size: 12px; text-decoration: none; font-weight: 500;">
                                            Edit
                                        </a>
                                        <form method="POST" action="/admin/banners/<?= (int) $b['id'] ?>/delete" onsubmit="return confirm('Are you sure you want to delete this banner?');" style="display: inline;">
                                            <?= csrf_field() ?>
                                            <button type="submit" 
                                                    style="background: rgba(239, 68, 68, 0.15); color: #F87171; border: 1px solid rgba(239, 68, 68, 0.3); padding: 5px 10px; border-radius: 6px; font-size: 12px; font-weight: 500; cursor: pointer;">
                                                Delete
                                            </button>
                                        </form>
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

<!-- Reorder Script -->
<script>
function moveBanner(bannerId, direction) {
    const table = document.getElementById('bannersTable');
    if (!table) return;
    
    const rows = Array.from(table.querySelectorAll('tbody tr'));
    const currentIndex = rows.findIndex(row => parseInt(row.getAttribute('data-banner-id')) === bannerId);
    
    if (currentIndex === -1) return;
    const targetIndex = currentIndex + direction;
    if (targetIndex < 0 || targetIndex >= rows.length) return;
    
    // Swap IDs in array
    const ids = rows.map(r => parseInt(r.getAttribute('data-banner-id')));
    const temp = ids[currentIndex];
    ids[currentIndex] = ids[targetIndex];
    ids[targetIndex] = temp;
    
    // Post new order
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '/admin/banners/reorder';
    
    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '_csrf_token';
    csrfInput.value = '<?= csrf_token() ?>';
    form.appendChild(csrfInput);
    
    ids.forEach(id => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'banner_ids[]';
        input.value = id;
        form.appendChild(input);
    });
    
    document.body.appendChild(form);
    form.submit();
}
</script>
