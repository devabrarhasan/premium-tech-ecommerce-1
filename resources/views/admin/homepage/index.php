<div style="max-width: 1400px; margin: 0 auto;">
    <!-- Page Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <div>
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 4px;">
                <h1 style="font-size: 22px; font-weight: 700; color: #FFF;">Homepage CMS</h1>
                <span style="background: rgba(37, 99, 235, 0.15); color: #60A5FA; border: 1px solid rgba(37, 99, 235, 0.3); font-size: 12px; font-weight: 600; padding: 2px 8px; border-radius: 9999px;">
                    <?= count($sections) ?> Sections
                </span>
            </div>
            <p style="font-size: 13px; color: var(--admin-muted);">Configure storefront hero copy, category grids, featured flagship highlights, promo banners, social proof, and reorder sections.</p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="/" target="_blank" style="background: var(--admin-surface); color: var(--admin-text); border: 1px solid var(--admin-border); padding: 9px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; transition: border-color 0.15s;">
                <span>🌐</span> View Live Homepage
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
    <?php
        $totalCount = count($sections);
        $activeCount = 0;
        foreach ($sections as $s) {
            if (!empty($s['is_active'])) {
                $activeCount++;
            }
        }
        $inactiveCount = $totalCount - $activeCount;
    ?>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 24px;">
        <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 18px;">
            <div style="font-size: 12px; color: var(--admin-muted); font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">Total CMS Sections</div>
            <div style="font-size: 26px; font-weight: 700; color: #FFF;"><?= $totalCount ?></div>
            <div style="font-size: 12px; color: var(--admin-muted); margin-top: 4px;">Configurable layout blocks</div>
        </div>

        <div style="background: var(--admin-surface); border: 1px solid rgba(16, 185, 129, 0.3); border-radius: 12px; padding: 18px;">
            <div style="font-size: 12px; color: #34D399; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">Visible on Storefront</div>
            <div style="font-size: 26px; font-weight: 700; color: #34D399;"><?= $activeCount ?></div>
            <div style="font-size: 12px; color: rgba(52, 211, 153, 0.7); margin-top: 4px;">Currently rendering live</div>
        </div>

        <div style="background: var(--admin-surface); border: 1px solid rgba(239, 68, 68, 0.3); border-radius: 12px; padding: 18px;">
            <div style="font-size: 12px; color: #F87171; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">Hidden / Disabled</div>
            <div style="font-size: 26px; font-weight: 700; color: #F87171;"><?= $inactiveCount ?></div>
            <div style="font-size: 12px; color: rgba(248, 113, 113, 0.7); margin-top: 4px;">Hidden from storefront view</div>
        </div>

        <div style="background: var(--admin-surface); border: 1px solid rgba(56, 189, 248, 0.3); border-radius: 12px; padding: 18px;">
            <div style="font-size: 12px; color: #38BDF8; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">Dynamic Real-Time Sync</div>
            <div style="font-size: 26px; font-weight: 700; color: #38BDF8;">100%</div>
            <div style="font-size: 12px; color: rgba(56, 189, 248, 0.7); margin-top: 4px;">Instant zero-downtime updates</div>
        </div>
    </div>

    <!-- Sections Table Card -->
    <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; overflow: hidden;">
        <div style="padding: 16px 20px; border-bottom: 1px solid var(--admin-border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
            <div style="font-size: 14px; font-weight: 600; color: #FFF;">Homepage Layout Sequence</div>
            <div style="font-size: 12px; color: var(--admin-muted);">Order reflects top-to-bottom storefront layout</div>
        </div>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
                <thead>
                    <tr style="border-bottom: 1px solid var(--admin-border); color: var(--admin-muted); font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">
                        <th style="padding: 12px 20px; width: 80px;">Order</th>
                        <th style="padding: 12px 16px;">Section Name</th>
                        <th style="padding: 12px 16px;">Headline &amp; Badge</th>
                        <th style="padding: 12px 16px;">Key Configuration</th>
                        <th style="padding: 12px 16px; width: 140px;">Status</th>
                        <th style="padding: 12px 20px; width: 180px; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        $sectionIcons = [
                            'hero' => '🚀',
                            'categories' => '🗂️',
                            'featured' => '🌟',
                            'promotion' => '⚡',
                            'bestsellers' => '🏆',
                            'why_us' => '🛡️',
                            'reviews' => '⭐',
                            'newsletter' => '📬',
                        ];
                    ?>
                    <?php if (empty($sections)): ?>
                        <tr>
                            <td colspan="6" style="padding: 40px; text-align: center; color: var(--admin-muted);">
                                No homepage sections found.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($sections as $index => $sec): ?>
                            <?php 
                                $key = $sec['section_key'];
                                $icon = $sectionIcons[$key] ?? '📄';
                                $isActive = !empty($sec['is_active']);
                                $content = $sec['content_data'] ?? [];
                            ?>
                            <tr style="border-bottom: 1px solid var(--admin-border); transition: background 0.15s;" onmouseover="this.style.background='rgba(255,255,255,0.02)'" onmouseout="this.style.background='transparent'">
                                <!-- Sort Order Controls -->
                                <td style="padding: 16px 20px;">
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <span style="font-weight: 700; color: #94A3B8; font-size: 13px; width: 18px;">
                                            #<?= (int) ($sec['sort_order'] ?? ($index + 1)) ?>
                                        </span>
                                        <div style="display: flex; flex-direction: column; gap: 2px;">
                                            <?php if ($index > 0): ?>
                                                <?php 
                                                    $upKeys = array_column($sections, 'section_key');
                                                    $temp = $upKeys[$index];
                                                    $upKeys[$index] = $upKeys[$index - 1];
                                                    $upKeys[$index - 1] = $temp;
                                                ?>
                                                <form action="/admin/homepage/reorder" method="POST" style="margin: 0;">
                                                    <?= csrf_field() ?>
                                                    <?php foreach ($upKeys as $k): ?>
                                                        <input type="hidden" name="section_keys[]" value="<?= \App\Core\View::e($k) ?>">
                                                    <?php endforeach; ?>
                                                    <button type="submit" title="Move Up" style="background: none; border: none; color: var(--admin-muted); cursor: pointer; padding: 0; line-height: 1; font-size: 10px; transition: color 0.15s;" onmouseover="this.style.color='#38BDF8'" onmouseout="this.style.color='var(--admin-muted)'">
                                                        ▲
                                                    </button>
                                                </form>
                                            <?php endif; ?>

                                            <?php if ($index < count($sections) - 1): ?>
                                                <?php 
                                                    $downKeys = array_column($sections, 'section_key');
                                                    $temp = $downKeys[$index];
                                                    $downKeys[$index] = $downKeys[$index + 1];
                                                    $downKeys[$index + 1] = $temp;
                                                ?>
                                                <form action="/admin/homepage/reorder" method="POST" style="margin: 0;">
                                                    <?= csrf_field() ?>
                                                    <?php foreach ($downKeys as $k): ?>
                                                        <input type="hidden" name="section_keys[]" value="<?= \App\Core\View::e($k) ?>">
                                                    <?php endforeach; ?>
                                                    <button type="submit" title="Move Down" style="background: none; border: none; color: var(--admin-muted); cursor: pointer; padding: 0; line-height: 1; font-size: 10px; transition: color 0.15s;" onmouseover="this.style.color='#38BDF8'" onmouseout="this.style.color='var(--admin-muted)'">
                                                        ▼
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>

                                <!-- Section Name -->
                                <td style="padding: 16px;">
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <div style="font-size: 18px; width: 34px; height: 34px; border-radius: 8px; background: rgba(255,255,255,0.05); display: flex; align-items: center; justify-content: center; border: 1px solid var(--admin-border);">
                                            <?= $icon ?>
                                        </div>
                                        <div>
                                            <div style="font-weight: 700; color: #FFF; font-size: 14px;">
                                                <?= ucfirst(str_replace('_', ' ', $key)) ?>
                                            </div>
                                            <span style="font-size: 11px; font-family: monospace; color: var(--admin-muted);">
                                                <?= \App\Core\View::e($key) ?>
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <!-- Headline & Badge -->
                                <td style="padding: 16px; max-width: 320px;">
                                    <?php if (!empty($content['badge_text'])): ?>
                                        <div style="display: inline-block; background: rgba(59, 130, 246, 0.15); color: #93C5FD; border: 1px solid rgba(59, 130, 246, 0.3); font-size: 11px; font-weight: 600; padding: 1px 8px; border-radius: 9999px; margin-bottom: 4px;">
                                            <?= \App\Core\View::e($content['badge_text']) ?>
                                        </div>
                                    <?php endif; ?>
                                    <div style="font-weight: 600; color: #E2E8F0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        <?= strip_tags((string) $sec['title']) ?>
                                    </div>
                                    <div style="font-size: 12px; color: var(--admin-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-top: 2px;">
                                        <?= \App\Core\View::e($sec['subtitle'] ?? '') ?>
                                    </div>
                                </td>

                                <!-- Key Configuration details -->
                                <td style="padding: 16px; color: var(--admin-muted); font-size: 12px;">
                                    <?php if ($key === 'hero'): ?>
                                        <span>CTA: <?= \App\Core\View::e($content['cta_primary_text'] ?? 'Default') ?></span>
                                    <?php elseif ($key === 'promotion'): ?>
                                        <span style="color: #FBBF24;">Code: <?= \App\Core\View::e($content['discount_highlight'] ?? 'TECHPRO20') ?></span>
                                    <?php elseif ($key === 'featured'): ?>
                                        <span>Max <?= (int) ($content['max_display'] ?? 8) ?> items (<?= !empty($content['selected_product_ids']) ? count($content['selected_product_ids']) . ' custom' : 'Auto-curated' ?>)</span>
                                    <?php elseif ($key === 'categories'): ?>
                                        <span>Max <?= (int) ($content['max_display'] ?? 6) ?> categories</span>
                                    <?php elseif ($key === 'reviews'): ?>
                                        <span>Max <?= (int) ($content['max_display'] ?? 4) ?> reviews</span>
                                    <?php else: ?>
                                        <span>Core Storefront Block</span>
                                    <?php endif; ?>
                                </td>

                                <!-- Status Badge & Toggle -->
                                <td style="padding: 16px;">
                                    <form action="/admin/homepage/<?= \App\Core\View::e($key) ?>/toggle" method="POST" style="margin: 0; display: inline-flex; align-items: center; gap: 8px;">
                                        <?= csrf_field() ?>
                                        <?php if ($isActive): ?>
                                            <span style="background: rgba(16, 185, 129, 0.15); color: #34D399; border: 1px solid rgba(16, 185, 129, 0.3); font-size: 11px; font-weight: 600; padding: 3px 8px; border-radius: 9999px;">
                                                ● Visible
                                            </span>
                                            <button type="submit" title="Click to hide section on storefront" style="background: none; border: 1px solid var(--admin-border); color: var(--admin-muted); border-radius: 6px; padding: 2px 8px; font-size: 11px; cursor: pointer; transition: all 0.15s;" onmouseover="this.style.color='#F87171'; this.style.borderColor='rgba(239,68,68,0.4)';" onmouseout="this.style.color='var(--admin-muted)'; this.style.borderColor='var(--admin-border)';">
                                                Hide
                                            </button>
                                        <?php else: ?>
                                            <span style="background: rgba(239, 68, 68, 0.15); color: #F87171; border: 1px solid rgba(239, 68, 68, 0.3); font-size: 11px; font-weight: 600; padding: 3px 8px; border-radius: 9999px;">
                                                ○ Hidden
                                            </span>
                                            <button type="submit" title="Click to show section on storefront" style="background: none; border: 1px solid var(--admin-border); color: var(--admin-muted); border-radius: 6px; padding: 2px 8px; font-size: 11px; cursor: pointer; transition: all 0.15s;" onmouseover="this.style.color='#34D399'; this.style.borderColor='rgba(16,185,129,0.4)';" onmouseout="this.style.color='var(--admin-muted)'; this.style.borderColor='var(--admin-border)';">
                                                Show
                                            </button>
                                        <?php endif; ?>
                                    </form>
                                </td>

                                <!-- Actions -->
                                <td style="padding: 16px 20px; text-align: right;">
                                    <a href="/admin/homepage/<?= \App\Core\View::e($key) ?>/edit" style="background: var(--admin-accent); color: #FFF; padding: 6px 14px; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; transition: background 0.15s;">
                                        <span>Edit</span> <span>→</span>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Storefront Integration Guidance Alert -->
    <div style="margin-top: 24px; background: rgba(30, 41, 59, 0.5); border: 1px solid var(--admin-border); border-radius: 12px; padding: 20px; display: flex; gap: 16px; align-items: flex-start;">
        <span style="font-size: 24px; line-height: 1;">💡</span>
        <div>
            <h4 style="font-size: 14px; font-weight: 700; color: #FFF; margin-bottom: 4px;">Homepage CMS Architecture</h4>
            <p style="font-size: 13px; color: var(--admin-muted); line-height: 1.5; margin: 0;">
                Any edits made here are instantly propagated to the storefront homepage without requiring application restarts or database migrations. If a section is toggled to <strong>Hidden</strong>, it will be seamlessly omitted from the rendered DOM for customer sessions.
            </p>
        </div>
    </div>
</div>
