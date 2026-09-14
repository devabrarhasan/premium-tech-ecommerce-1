<?php
    $key = $section['section_key'];
    $content = $section['content_data'] ?? [];
    $sectionTitles = [
        'hero' => 'Hero Banner & Showcase',
        'categories' => 'Category Grid',
        'featured' => 'Featured Flagship Highlights',
        'promotion' => 'Promotional Deal Banner',
        'bestsellers' => 'Best Sellers Showcase',
        'why_us' => 'Why Choose Us / Value Prop',
        'reviews' => 'Customer Reviews & Testimonials',
        'newsletter' => 'VIP Newsletter Subscription',
    ];
    $sectionName = $sectionTitles[$key] ?? ucfirst(str_replace('_', ' ', $key));
?>
<div style="max-width: 1200px; margin: 0 auto;">
    <!-- Breadcrumb & Header -->
    <div style="margin-bottom: 24px;">
        <a href="/admin/homepage" style="color: var(--admin-muted); text-decoration: none; font-size: 13px; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 12px; transition: color 0.15s;" onmouseover="this.style.color='#FFF'" onmouseout="this.style.color='var(--admin-muted)'">
            <span>←</span> Back to Homepage CMS
        </a>
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
            <div>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <h1 style="font-size: 22px; font-weight: 700; color: #FFF;"><?= \App\Core\View::e($sectionName) ?></h1>
                    <span style="background: rgba(59, 130, 246, 0.15); color: #93C5FD; border: 1px solid rgba(59, 130, 246, 0.3); font-size: 12px; font-family: monospace; font-weight: 600; padding: 2px 8px; border-radius: 9999px;">
                        <?= \App\Core\View::e($key) ?>
                    </span>
                </div>
                <p style="font-size: 13px; color: var(--admin-muted); margin-top: 4px;">Update headlines, badges, call-to-actions, and content curation for this storefront block.</p>
            </div>
            <div>
                <a href="/#<?= \App\Core\View::e($key) ?>" target="_blank" style="background: var(--admin-surface); color: var(--admin-text); border: 1px solid var(--admin-border); padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                    <span>🌐</span> View Section Live
                </a>
            </div>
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

    <!-- Main Edit Form -->
    <form action="/admin/homepage/<?= \App\Core\View::e($key) ?>" method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px; align-items: start;">
            <!-- Left Column: Form Fields -->
            <div style="display: flex; flex-direction: column; gap: 24px;">
                <!-- General Section Settings Card -->
                <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 24px;">
                    <h3 style="font-size: 15px; font-weight: 700; color: #FFF; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                        <span>📝</span> Header &amp; Copy
                    </h3>

                    <!-- Badge Text -->
                    <div style="margin-bottom: 18px;">
                        <label for="badge_text" style="display: block; font-size: 12px; font-weight: 600; color: var(--admin-muted); margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px;">
                            Badge Tagline / Pill
                        </label>
                        <input 
                            type="text" 
                            name="badge_text" 
                            id="badge_text" 
                            value="<?= \App\Core\View::e($content['badge_text'] ?? '') ?>" 
                            placeholder="e.g. Flagship Highlights, ⚡ Launch Deal" 
                            style="width: 100%; background: var(--admin-bg); border: 1px solid var(--admin-border); border-radius: 8px; padding: 10px 14px; font-size: 13px; color: #FFF; outline: none; transition: border-color 0.15s;"
                            onfocus="this.style.borderColor='var(--admin-accent)'"
                            onblur="this.style.borderColor='var(--admin-border)'"
                        >
                    </div>

                    <!-- Title / Headline -->
                    <div style="margin-bottom: 18px;">
                        <label for="title" style="display: block; font-size: 12px; font-weight: 600; color: var(--admin-muted); margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px;">
                            Section Headline
                        </label>
                        <textarea 
                            name="title" 
                            id="title" 
                            rows="2" 
                            style="width: 100%; background: var(--admin-bg); border: 1px solid var(--admin-border); border-radius: 8px; padding: 10px 14px; font-size: 13px; color: #FFF; outline: none; transition: border-color 0.15s; font-family: inherit; line-height: 1.4;"
                            onfocus="this.style.borderColor='var(--admin-accent)'"
                            onblur="this.style.borderColor='var(--admin-border)'"
                        ><?= htmlspecialchars($section['title'] ?? '') ?></textarea>
                        <div style="font-size: 11px; color: var(--admin-muted); margin-top: 4px;">Supports basic HTML tags like &lt;br&gt; and &lt;span class="gradient-text"&gt;.</div>
                    </div>

                    <!-- Subtitle / Description -->
                    <div>
                        <label for="subtitle" style="display: block; font-size: 12px; font-weight: 600; color: var(--admin-muted); margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px;">
                            Section Subtitle / Description
                        </label>
                        <textarea 
                            name="subtitle" 
                            id="subtitle" 
                            rows="3" 
                            style="width: 100%; background: var(--admin-bg); border: 1px solid var(--admin-border); border-radius: 8px; padding: 10px 14px; font-size: 13px; color: #FFF; outline: none; transition: border-color 0.15s; font-family: inherit; line-height: 1.4;"
                            onfocus="this.style.borderColor='var(--admin-accent)'"
                            onblur="this.style.borderColor='var(--admin-border)'"
                        ><?= htmlspecialchars($section['subtitle'] ?? '') ?></textarea>
                    </div>
                </div>

                <!-- SECTION-SPECIFIC CONFIGURATION CARDS -->

                <!-- 1. HERO SECTION CONFIG -->
                <?php if ($key === 'hero'): ?>
                    <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 24px;">
                        <h3 style="font-size: 15px; font-weight: 700; color: #FFF; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                            <span>🚀</span> Hero CTAs &amp; Showcase Device
                        </h3>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 18px;">
                            <div>
                                <label for="cta_primary_text" style="display: block; font-size: 12px; font-weight: 600; color: var(--admin-muted); margin-bottom: 6px;">Primary CTA Text</label>
                                <input type="text" name="cta_primary_text" id="cta_primary_text" value="<?= \App\Core\View::e($content['cta_primary_text'] ?? 'Shop Flagship Rig') ?>" style="width: 100%; background: var(--admin-bg); border: 1px solid var(--admin-border); border-radius: 8px; padding: 10px 14px; font-size: 13px; color: #FFF; outline: none;">
                            </div>
                            <div>
                                <label for="cta_primary_link" style="display: block; font-size: 12px; font-weight: 600; color: var(--admin-muted); margin-bottom: 6px;">Primary CTA Link</label>
                                <input type="text" name="cta_primary_link" id="cta_primary_link" value="<?= \App\Core\View::e($content['cta_primary_link'] ?? '#featured') ?>" style="width: 100%; background: var(--admin-bg); border: 1px solid var(--admin-border); border-radius: 8px; padding: 10px 14px; font-size: 13px; color: #FFF; outline: none;">
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 18px;">
                            <div>
                                <label for="cta_secondary_text" style="display: block; font-size: 12px; font-weight: 600; color: var(--admin-muted); margin-bottom: 6px;">Secondary CTA Text</label>
                                <input type="text" name="cta_secondary_text" id="cta_secondary_text" value="<?= \App\Core\View::e($content['cta_secondary_text'] ?? 'Explore Best Sellers') ?>" style="width: 100%; background: var(--admin-bg); border: 1px solid var(--admin-border); border-radius: 8px; padding: 10px 14px; font-size: 13px; color: #FFF; outline: none;">
                            </div>
                            <div>
                                <label for="cta_secondary_link" style="display: block; font-size: 12px; font-weight: 600; color: var(--admin-muted); margin-bottom: 6px;">Secondary CTA Link</label>
                                <input type="text" name="cta_secondary_link" id="cta_secondary_link" value="<?= \App\Core\View::e($content['cta_secondary_link'] ?? '#bestsellers') ?>" style="width: 100%; background: var(--admin-bg); border: 1px solid var(--admin-border); border-radius: 8px; padding: 10px 14px; font-size: 13px; color: #FFF; outline: none;">
                            </div>
                        </div>

                        <!-- Flagship Device Selection -->
                        <div style="margin-bottom: 18px;">
                            <label for="flagship_product_id" style="display: block; font-size: 12px; font-weight: 600; color: var(--admin-muted); margin-bottom: 6px;">
                                Highlighted Flagship Product
                            </label>
                            <select name="flagship_product_id" id="flagship_product_id" style="width: 100%; background: var(--admin-bg); border: 1px solid var(--admin-border); border-radius: 8px; padding: 10px 14px; font-size: 13px; color: #FFF; outline: none;">
                                <option value="">-- Automatic Curated Flagship (MacBook Pro / ROG) --</option>
                                <?php foreach ($products as $p): ?>
                                    <option value="<?= (int) $p->id ?>" <?= (!empty($content['flagship_product_id']) && (int)$content['flagship_product_id'] === (int)$p->id) ? 'selected' : '' ?>>
                                        <?= \App\Core\View::e($p->name) ?> (৳<?= number_format((float) ($p->sale_price ?? $p->price), 2) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div style="font-size: 11px; color: var(--admin-muted); margin-top: 4px;">Controls the live interactive showcase card on the right side of the hero section.</div>
                        </div>

                        <!-- Custom Image URL or Upload -->
                        <div>
                            <label for="hero_image" style="display: block; font-size: 12px; font-weight: 600; color: var(--admin-muted); margin-bottom: 6px;">
                                Custom Hero Image URL (Optional)
                            </label>
                            <input type="text" name="hero_image" id="hero_image" value="<?= \App\Core\View::e($content['hero_image'] ?? '') ?>" placeholder="https://... or /assets/images/..." style="width: 100%; background: var(--admin-bg); border: 1px solid var(--admin-border); border-radius: 8px; padding: 10px 14px; font-size: 13px; color: #FFF; outline: none; margin-bottom: 8px;">
                            <input type="file" name="hero_image_file" id="hero_image_file" accept="image/*" style="font-size: 12px; color: var(--admin-muted);">
                        </div>
                    </div>
                <?php endif; ?>

                <!-- 2. CATEGORIES SECTION CONFIG -->
                <?php if ($key === 'categories'): ?>
                    <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 24px;">
                        <h3 style="font-size: 15px; font-weight: 700; color: #FFF; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                            <span>🗂️</span> Category Display &amp; Curation
                        </h3>

                        <div style="margin-bottom: 18px;">
                            <label for="max_display" style="display: block; font-size: 12px; font-weight: 600; color: var(--admin-muted); margin-bottom: 6px;">Maximum Categories to Show</label>
                            <input type="number" name="max_display" id="max_display" min="1" max="20" value="<?= (int) ($content['max_display'] ?? 6) ?>" style="width: 140px; background: var(--admin-bg); border: 1px solid var(--admin-border); border-radius: 8px; padding: 10px 14px; font-size: 13px; color: #FFF; outline: none;">
                        </div>

                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 600; color: var(--admin-muted); margin-bottom: 10px;">Select Specific Categories (Optional - defaults to featured)</label>
                            <div style="max-height: 260px; overflow-y: auto; background: var(--admin-bg); border: 1px solid var(--admin-border); border-radius: 8px; padding: 12px; display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                                <?php 
                                    $selectedCatIds = $content['selected_category_ids'] ?? [];
                                ?>
                                <?php foreach ($categories as $cat): ?>
                                    <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; color: #E2E8F0; cursor: pointer;">
                                        <input type="checkbox" name="selected_category_ids[]" value="<?= (int) $cat->id ?>" <?= in_array((int) $cat->id, $selectedCatIds, true) ? 'checked' : '' ?>>
                                        <span><?= \App\Core\View::e($cat->name) ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- 3. FEATURED PRODUCTS CONFIG -->
                <?php if ($key === 'featured'): ?>
                    <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 24px;">
                        <h3 style="font-size: 15px; font-weight: 700; color: #FFF; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                            <span>🌟</span> Featured Tech Curation
                        </h3>

                        <div style="margin-bottom: 18px;">
                            <label for="max_display" style="display: block; font-size: 12px; font-weight: 600; color: var(--admin-muted); margin-bottom: 6px;">Maximum Items to Display</label>
                            <input type="number" name="max_display" id="max_display" min="1" max="50" value="<?= (int) ($content['max_display'] ?? 8) ?>" style="width: 140px; background: var(--admin-bg); border: 1px solid var(--admin-border); border-radius: 8px; padding: 10px 14px; font-size: 13px; color: #FFF; outline: none;">
                        </div>

                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 600; color: var(--admin-muted); margin-bottom: 10px;">Hand-Pick Highlighted Products (Leave empty for auto-curated featured stock)</label>
                            <div style="max-height: 320px; overflow-y: auto; background: var(--admin-bg); border: 1px solid var(--admin-border); border-radius: 8px; padding: 12px; display: flex; flex-direction: column; gap: 8px;">
                                <?php 
                                    $selectedProdIds = $content['selected_product_ids'] ?? [];
                                ?>
                                <?php foreach ($products as $p): ?>
                                    <label style="display: flex; align-items: center; justify-content: space-between; padding: 6px 10px; border-radius: 6px; background: rgba(255,255,255,0.02); cursor: pointer;" onmouseover="this.style.background='rgba(255,255,255,0.05)'" onmouseout="this.style.background='rgba(255,255,255,0.02)'">
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <input type="checkbox" name="selected_product_ids[]" value="<?= (int) $p->id ?>" <?= in_array((int) $p->id, $selectedProdIds, true) ? 'checked' : '' ?>>
                                            <span style="font-size: 13px; color: #FFF; font-weight: 500;"><?= \App\Core\View::e($p->name) ?></span>
                                        </div>
                                        <span style="font-size: 12px; color: #38BDF8; font-weight: 600;">৳<?= number_format((float) ($p->sale_price ?? $p->price), 2) ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- 4. PROMOTION BANNER CONFIG -->
                <?php if ($key === 'promotion'): ?>
                    <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 24px;">
                        <h3 style="font-size: 15px; font-weight: 700; color: #FFF; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                            <span>⚡</span> Promotional Banner &amp; Coupon
                        </h3>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 18px;">
                            <div>
                                <label for="discount_highlight" style="display: block; font-size: 12px; font-weight: 600; color: var(--admin-muted); margin-bottom: 6px;">Discount Offer Text / Highlight</label>
                                <input type="text" name="discount_highlight" id="discount_highlight" value="<?= \App\Core\View::e($content['discount_highlight'] ?? 'Instant ৳5,000 Off Orders Over ৳50,000') ?>" style="width: 100%; background: var(--admin-bg); border: 1px solid var(--admin-border); border-radius: 8px; padding: 10px 14px; font-size: 13px; color: #FFF; outline: none;">
                            </div>
                            <div>
                                <label for="cta_text" style="display: block; font-size: 12px; font-weight: 600; color: var(--admin-muted); margin-bottom: 6px;">CTA Button Text</label>
                                <input type="text" name="cta_text" id="cta_text" value="<?= \App\Core\View::e($content['cta_text'] ?? 'Claim Exclusive Deal →') ?>" style="width: 100%; background: var(--admin-bg); border: 1px solid var(--admin-border); border-radius: 8px; padding: 10px 14px; font-size: 13px; color: #FFF; outline: none;">
                            </div>
                        </div>

                        <div style="margin-bottom: 18px;">
                            <label for="cta_link" style="display: block; font-size: 12px; font-weight: 600; color: var(--admin-muted); margin-bottom: 6px;">CTA Target Link</label>
                            <input type="text" name="cta_link" id="cta_link" value="<?= \App\Core\View::e($content['cta_link'] ?? '#featured') ?>" style="width: 100%; background: var(--admin-bg); border: 1px solid var(--admin-border); border-radius: 8px; padding: 10px 14px; font-size: 13px; color: #FFF; outline: none;">
                        </div>

                        <div>
                            <label for="banner_image" style="display: block; font-size: 12px; font-weight: 600; color: var(--admin-muted); margin-bottom: 6px;">Banner Background Image (Optional)</label>
                            <input type="text" name="banner_image" id="banner_image" value="<?= \App\Core\View::e($content['banner_image'] ?? '') ?>" placeholder="https://... or /assets/images/..." style="width: 100%; background: var(--admin-bg); border: 1px solid var(--admin-border); border-radius: 8px; padding: 10px 14px; font-size: 13px; color: #FFF; outline: none; margin-bottom: 8px;">
                            <input type="file" name="banner_file" id="banner_file" accept="image/*" style="font-size: 12px; color: var(--admin-muted);">
                        </div>
                    </div>
                <?php endif; ?>

                <!-- 5. BEST SELLERS CONFIG -->
                <?php if ($key === 'bestsellers'): ?>
                    <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 24px;">
                        <h3 style="font-size: 15px; font-weight: 700; color: #FFF; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                            <span>🏆</span> Best Sellers Configuration
                        </h3>

                        <div>
                            <label for="max_display" style="display: block; font-size: 12px; font-weight: 600; color: var(--admin-muted); margin-bottom: 6px;">Maximum Items to Display</label>
                            <input type="number" name="max_display" id="max_display" min="1" max="50" value="<?= (int) ($content['max_display'] ?? 8) ?>" style="width: 140px; background: var(--admin-bg); border: 1px solid var(--admin-border); border-radius: 8px; padding: 10px 14px; font-size: 13px; color: #FFF; outline: none;">
                            <div style="font-size: 11px; color: var(--admin-muted); margin-top: 6px;">Best sellers are automatically ranked by completed order volume and customer demand.</div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- 6. REVIEWS CONFIG -->
                <?php if ($key === 'reviews'): ?>
                    <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 24px;">
                        <h3 style="font-size: 15px; font-weight: 700; color: #FFF; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                            <span>⭐</span> Testimonials Curation
                        </h3>

                        <div style="margin-bottom: 18px;">
                            <label for="max_display" style="display: block; font-size: 12px; font-weight: 600; color: var(--admin-muted); margin-bottom: 6px;">Maximum Reviews to Display</label>
                            <input type="number" name="max_display" id="max_display" min="1" max="12" value="<?= (int) ($content['max_display'] ?? 4) ?>" style="width: 140px; background: var(--admin-bg); border: 1px solid var(--admin-border); border-radius: 8px; padding: 10px 14px; font-size: 13px; color: #FFF; outline: none;">
                        </div>

                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 600; color: var(--admin-muted); margin-bottom: 10px;">Select Specific Approved Reviews (Optional)</label>
                            <div style="max-height: 280px; overflow-y: auto; background: var(--admin-bg); border: 1px solid var(--admin-border); border-radius: 8px; padding: 12px; display: flex; flex-direction: column; gap: 8px;">
                                <?php 
                                    $selectedRevIds = $content['selected_review_ids'] ?? [];
                                ?>
                                <?php if (empty($reviews)): ?>
                                    <div style="font-size: 12px; color: var(--admin-muted); text-align: center; padding: 16px;">No approved reviews in database. Default curated reviews will be displayed.</div>
                                <?php else: ?>
                                    <?php foreach ($reviews as $rev): ?>
                                        <label style="display: flex; align-items: center; justify-content: space-between; padding: 8px 10px; border-radius: 6px; background: rgba(255,255,255,0.02); cursor: pointer;">
                                            <div style="display: flex; align-items: center; gap: 10px;">
                                                <input type="checkbox" name="selected_review_ids[]" value="<?= (int) $rev->id ?>" <?= in_array((int) $rev->id, $selectedRevIds, true) ? 'checked' : '' ?>>
                                                <div>
                                                    <div style="font-size: 13px; color: #FFF; font-weight: 600;"><?= \App\Core\View::e($rev->title) ?></div>
                                                    <div style="font-size: 11px; color: var(--admin-muted);"><?= \App\Core\View::e($rev->customer_name) ?> &bull; <?= \App\Core\View::e($rev->product_name ?? 'Product') ?></div>
                                                </div>
                                            </div>
                                            <span style="color: #FBBF24; font-size: 12px;">★★★★★</span>
                                        </label>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Right Column: Status & Publish Controls -->
            <div style="display: flex; flex-direction: column; gap: 24px;">
                <!-- Status & Order Card -->
                <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 24px;">
                    <h3 style="font-size: 15px; font-weight: 700; color: #FFF; margin-bottom: 16px;">Visibility &amp; Sequence</h3>

                    <!-- Visibility Toggle -->
                    <div style="margin-bottom: 18px;">
                        <label for="is_active" style="display: block; font-size: 12px; font-weight: 600; color: var(--admin-muted); margin-bottom: 6px; text-transform: uppercase;">
                            Storefront Visibility
                        </label>
                        <select name="is_active" id="is_active" style="width: 100%; background: var(--admin-bg); border: 1px solid var(--admin-border); border-radius: 8px; padding: 10px 14px; font-size: 13px; color: #FFF; outline: none;">
                            <option value="1" <?= !empty($section['is_active']) ? 'selected' : '' ?>>🟢 Visible on Storefront</option>
                            <option value="0" <?= empty($section['is_active']) ? 'selected' : '' ?>>🔴 Hidden from Storefront</option>
                        </select>
                    </div>

                    <!-- Sort Order -->
                    <div style="margin-bottom: 24px;">
                        <label for="sort_order" style="display: block; font-size: 12px; font-weight: 600; color: var(--admin-muted); margin-bottom: 6px; text-transform: uppercase;">
                            Sort Order (#)
                        </label>
                        <input type="number" name="sort_order" id="sort_order" min="1" max="99" value="<?= (int) ($section['sort_order'] ?? 1) ?>" style="width: 100%; background: var(--admin-bg); border: 1px solid var(--admin-border); border-radius: 8px; padding: 10px 14px; font-size: 13px; color: #FFF; outline: none;">
                    </div>

                    <!-- Save CTA -->
                    <button type="submit" style="width: 100%; background: var(--admin-accent); color: #FFF; border: none; padding: 12px 16px; border-radius: 8px; font-size: 14px; font-weight: 700; cursor: pointer; transition: background 0.15s; display: flex; align-items: center; justify-content: center; gap: 8px;">
                        <span>💾</span> Save Section Settings
                    </button>

                    <a href="/admin/homepage" style="display: block; text-align: center; margin-top: 12px; font-size: 13px; color: var(--admin-muted); text-decoration: none;">
                        Cancel
                    </a>
                </div>

                <!-- Section Metadata Card -->
                <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 20px;">
                    <div style="font-size: 12px; font-weight: 700; color: var(--admin-muted); text-transform: uppercase; margin-bottom: 12px;">Section Metadata</div>
                    <div style="display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 8px;">
                        <span style="color: var(--admin-muted);">Identifier:</span>
                        <span style="color: #FFF; font-family: monospace;"><?= \App\Core\View::e($key) ?></span>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 8px;">
                        <span style="color: var(--admin-muted);">Anchor ID:</span>
                        <span style="color: #38BDF8; font-family: monospace;">#<?= \App\Core\View::e($key) ?></span>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 12px;">
                        <span style="color: var(--admin-muted);">Last Updated:</span>
                        <span style="color: #FFF;"><?= \App\Core\View::e($section['updated_at'] ?? 'Initial Seed') ?></span>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
