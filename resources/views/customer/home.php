<?php
    /**
     * Storefront Homepage View (Step 15 & Step 36)
     * 
     * @var array<\App\Models\Category> $categories
     * @var array<\App\Models\Product> $featuredProducts
     * @var array<\App\Models\Product> $bestSellers
     * @var array<\App\Models\Brand> $brands
     * @var array<\App\Models\Review> $reviews
     * @var \App\Models\Product|null $heroProduct
     * @var array<string, array>|null $sections
     */
    $categories = $categories ?? [];
    $featuredProducts = $featuredProducts ?? [];
    $bestSellers = $bestSellers ?? [];
    $brands = $brands ?? [];
    $reviews = $reviews ?? [];
    $heroProduct = $heroProduct ?? (!empty($featuredProducts) ? $featuredProducts[0] : null);
    $banners = $banners ?? [];

    $sections = $sections ?? null;
    $heroSec = $sections['hero'] ?? null;
    $categoriesSec = $sections['categories'] ?? null;
    $featuredSec = $sections['featured'] ?? null;
    $promoSec = $sections['promotion'] ?? null;
    $bestsellersSec = $sections['bestsellers'] ?? null;
    $whyUsSec = $sections['why_us'] ?? null;
    $reviewsSec = $sections['reviews'] ?? null;
    $newsletterSec = $sections['newsletter'] ?? null;

    $isHeroActive = ($sections === null || !empty($heroSec['is_active']));
    $isCategoriesActive = ($sections === null || !empty($categoriesSec['is_active']));
    $isFeaturedActive = ($sections === null || !empty($featuredSec['is_active']));
    $isPromoActive = ($sections === null || !empty($promoSec['is_active']));
    $isBestsellersActive = ($sections === null || !empty($bestsellersSec['is_active']));
    $isWhyUsActive = ($sections === null || !empty($whyUsSec['is_active']));
    $isReviewsActive = ($sections === null || !empty($reviewsSec['is_active']));
    $isNewsletterActive = ($sections === null || !empty($newsletterSec['is_active']));
?>

<?php if ($isHeroActive): ?>
<!-- 1. HERO SECTION -->
<section class="hero-section" id="hero">
    <div class="container">
        <div class="hero-grid">
            <!-- Left Hero Content -->
            <div class="hero-content">
                <div class="hero-badge-live">
                    <span class="hero-pulse-dot"></span>
                    <span><?= htmlspecialchars($heroSec['content_data']['badge_text'] ?? 'Next-Gen Tech Commerce • 2026 Flagship Release') ?></span>
                </div>

                <h1 class="hero-title">
                    <?= !empty($heroSec['title']) ? $heroSec['title'] : 'Extreme Performance.<br><span class="gradient-text">Precision Engineered.</span>' ?>
                </h1>

                <p class="hero-description">
                    <?= htmlspecialchars($heroSec['subtitle'] ?? 'Next-Gen Tech Commerce: Curated flagship workstations, studio acoustics, and esports hardware. Delivered same-day in Dhaka with official distributor warranty and ZiniPay instant escrow checkout.') ?>
                </p>

                <div class="hero-cta-group">
                    <a href="<?= htmlspecialchars($heroSec['content_data']['cta_primary_link'] ?? '#featured') ?>" class="btn btn-primary btn-lg" style="gap: 10px;">
                        <span><?= htmlspecialchars($heroSec['content_data']['cta_primary_text'] ?? 'Shop Flagship Rig') ?></span>
                        <span>→</span>
                    </a>
                    <a href="<?= htmlspecialchars($heroSec['content_data']['cta_secondary_link'] ?? '#bestsellers') ?>" class="btn btn-secondary btn-lg">
                        <?= htmlspecialchars($heroSec['content_data']['cta_secondary_text'] ?? 'Explore Best Sellers') ?>
                    </a>
                </div>

                <!-- Micro Trust Bar -->
                <div class="hero-trust-bar">
                    <div class="hero-trust-item">
                        <span class="icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--accent-hover);">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                            </svg>
                        </span>
                        <span>Official Brand Warranty</span>
                    </div>
                    <div class="hero-trust-item">
                        <span class="icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" style="color: var(--accent-hover);">
                                <path d="M13 2L4.09 12.5H11L10 22l9-10.5h-7L13 2z"/>
                            </svg>
                        </span>
                        <span>Same-Day Dhaka Delivery</span>
                    </div>
                    <div class="hero-trust-item">
                        <span class="icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--accent-hover);">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                        </span>
                        <span>ZiniPay Escrow Checkout</span>
                    </div>
                    <div class="hero-trust-item">
                        <span class="icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--accent-hover);">
                                <polyline points="1 4 1 10 7 10"/><polyline points="23 20 23 14 17 14"/>
                                <path d="M20.49 9A9 9 0 0 0 5.64 5.64L1 10m22 4-4.64 4.36A9 9 0 0 1 3.51 15"/>
                            </svg>
                        </span>
                        <span>30-Day Replacement</span>
                    </div>
                </div>
            </div>

            <!-- Right Hero Interactive Device Showcase -->
            <div class="hero-showcase">
                <div class="hero-card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                        <span class="badge badge-primary">Featured Flagship</span>
                        <span style="font-size: 13px; color: #10B981; font-weight: 600; display: flex; align-items: center; gap: 4px;">
                            <span style="width: 6px; height: 6px; border-radius: 50%; background: #10B981;"></span> In Stock
                        </span>
                    </div>

                    <div class="hero-card-img-wrap">
                        <?php if (!empty($heroSec['content_data']['hero_image'])): ?>
                            <img src="<?= \App\Core\View::e($heroSec['content_data']['hero_image']) ?>" alt="<?= \App\Core\View::e($heroProduct->name ?? 'Featured Flagship') ?>" fetchpriority="high" decoding="async">
                        <?php elseif (!empty($heroProduct->thumbnail)): ?>
                            <img src="<?= \App\Core\View::e($heroProduct->thumbnail) ?>" alt="<?= \App\Core\View::e($heroProduct->name) ?>" fetchpriority="high" decoding="async">
                        <?php else: ?>
                            <img src="https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=800&q=80" alt="Apple MacBook Pro M3 Max" fetchpriority="high" decoding="async">
                        <?php endif; ?>
                    </div>

                    <div style="margin-bottom: 16px;">
                        <div style="font-size: 12px; font-weight: 700; text-transform: uppercase; color: var(--accent-hover); letter-spacing: 0.05em; margin-bottom: 4px;">
                            <?= \App\Core\View::e($heroProduct->brand_name ?? 'Apple') ?>
                        </div>
                        <h3 style="font-size: 20px; font-weight: 800; color: #FFF; margin-bottom: 8px;">
                            <?= \App\Core\View::e($heroProduct->name ?? 'Apple MacBook Pro 16" M3 Max') ?>
                        </h3>
                        <div style="display: flex; align-items: baseline; gap: 12px;">
                            <span style="font-size: 24px; font-weight: 800; color: #FFF;">
                                ৳<?= number_format((float) ($heroProduct->sale_price ?? $heroProduct->price ?? 429900), 2) ?>
                            </span>
                            <?php if (!empty($heroProduct->sale_price) && $heroProduct->sale_price < $heroProduct->price): ?>
                                <span style="font-size: 15px; color: var(--text-muted); text-decoration: line-through;">
                                    ৳<?= number_format((float) $heroProduct->price, 2) ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Tech Specs Pills -->
                    <div class="hero-specs-grid">
                        <div class="hero-spec-pill">
                            <span class="label">Architecture</span>
                            <span class="val">M3 Max 16-Core</span>
                        </div>
                        <div class="hero-spec-pill">
                            <span class="label">Unified Memory</span>
                            <span class="val">128GB Unified</span>
                        </div>
                        <div class="hero-spec-pill">
                            <span class="label">Display Panel</span>
                            <span class="val">Liquid Retina XDR</span>
                        </div>
                        <div class="hero-spec-pill">
                            <span class="label">Battery Life</span>
                            <span class="val">Up to 22 Hours</span>
                        </div>
                    </div>

                    <a href="<?= url('/products/' . \App\Core\View::e($heroProduct->slug ?? 'macbook-pro-16-m3-max')) ?>" class="btn btn-primary" style="width: 100%; justify-content: center; font-weight: 700;">
                        View Full Specifications →
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($banners)): ?>
<!-- DYNAMIC RESPONSIVE BANNER SLIDER (PRD Section 98, Step 37) -->
<style>
.banner-content-overlay {
    padding: 0 48px;
}
@media (max-width: 768px) {
    .banner-content-overlay {
        padding: 0 20px !important;
        background: linear-gradient(0deg, rgba(8, 11, 16, 0.95) 0%, rgba(8, 11, 16, 0.7) 60%, rgba(8, 11, 16, 0.3) 100%) !important;
        align-items: flex-end !important;
        padding-bottom: 36px !important;
    }
}
</style>
<section class="banner-showcase-section" id="banner-showcase" style="padding: 24px 0; background: var(--color-bg);">
    <div class="container">
        <div class="banner-slider-container" style="position: relative; border-radius: var(--radius-lg, 16px); overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.5); border: 1px solid var(--color-border, rgba(255,255,255,0.08));">
            <div class="banner-slides-track" id="bannerSlidesTrack" style="display: flex; transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1);">
                <?php foreach ($banners as $idx => $ban): ?>
                    <div class="banner-slide" style="min-width: 100%; position: relative; display: flex; align-items: center;">
                        <picture style="width: 100%; height: 100%; display: block;">
                            <?php if (!empty($ban['mobile_image'])): ?>
                                <source media="(max-width: 768px)" srcset="<?= htmlspecialchars($ban['mobile_image']) ?>">
                            <?php endif; ?>
                            <img src="<?= htmlspecialchars($ban['desktop_image']) ?>" 
                                 alt="<?= htmlspecialchars($ban['title']) ?>" 
                                 class="banner-img"
                                 <?= $idx === 0 ? 'decoding="async"' : 'loading="lazy" decoding="async"' ?>
                                 style="width: 100%; height: auto; min-height: 280px; max-height: 480px; object-fit: cover; display: block;">
                        </picture>
                        <div class="banner-content-overlay" style="position: absolute; inset: 0; background: linear-gradient(90deg, rgba(8, 11, 16, 0.92) 0%, rgba(8, 11, 16, 0.6) 50%, rgba(8, 11, 16, 0.1) 100%); display: flex; align-items: center;">
                            <div style="max-width: 580px;">
                                <div style="display: inline-flex; align-items: center; gap: 6px; background: rgba(59, 130, 246, 0.2); border: 1px solid rgba(59, 130, 246, 0.4); color: #93C5FD; font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: var(--radius-pill, 9999px); margin-bottom: 12px; text-transform: uppercase; letter-spacing: 0.05em;">
                                    <span>⚡</span> <?= htmlspecialchars(strtoupper($ban['position'] ?? 'Featured')) ?>
                                </div>
                                <h2 style="font-size: clamp(20px, 3.5vw, 36px); font-weight: 800; color: #FFF; line-height: 1.2; margin-bottom: 10px; letter-spacing: -0.02em;">
                                    <?= htmlspecialchars($ban['title']) ?>
                                </h2>
                                <?php if (!empty($ban['subtitle'])): ?>
                                    <p style="font-size: clamp(13px, 1.5vw, 15px); color: #CBD5E1; line-height: 1.5; margin-bottom: 20px;">
                                        <?= htmlspecialchars($ban['subtitle']) ?>
                                    </p>
                                <?php endif; ?>
                                <?php if (!empty($ban['cta_text'])): ?>
                                    <a href="<?= htmlspecialchars($ban['cta_link'] ?: '/products') ?>" class="btn btn-primary" style="gap: 8px; font-weight: 700;">
                                        <span><?= htmlspecialchars($ban['cta_text']) ?></span>
                                        <span>→</span>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if (count($banners) > 1): ?>
                <!-- Slider Nav Arrows -->
                <button type="button" 
                        onclick="prevBannerSlide()" 
                        aria-label="Previous Banner"
                        style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); width: 40px; height: 40px; border-radius: 50%; background: rgba(0,0,0,0.6); border: 1px solid rgba(255,255,255,0.2); color: #FFF; font-size: 18px; display: flex; align-items: center; justify-content: center; cursor: pointer; backdrop-filter: blur(4px); transition: background 0.15s; z-index: 10;">
                    ‹
                </button>
                <button type="button" 
                        onclick="nextBannerSlide()" 
                        aria-label="Next Banner"
                        style="position: absolute; right: 16px; top: 50%; transform: translateY(-50%); width: 40px; height: 40px; border-radius: 50%; background: rgba(0,0,0,0.6); border: 1px solid rgba(255,255,255,0.2); color: #FFF; font-size: 18px; display: flex; align-items: center; justify-content: center; cursor: pointer; backdrop-filter: blur(4px); transition: background 0.15s; z-index: 10;">
                    ›
                </button>

                <!-- Slider Indicator Dots -->
                <div style="position: absolute; bottom: 16px; left: 50%; transform: translateX(-50%); display: flex; gap: 8px; z-index: 10;">
                    <?php foreach ($banners as $idx => $ban): ?>
                        <button type="button" 
                                onclick="goToBannerSlide(<?= $idx ?>)"
                                class="banner-dot"
                                data-slide-index="<?= $idx ?>"
                                aria-label="Go to slide <?= $idx + 1 ?>"
                                style="width: <?= $idx === 0 ? '24px' : '8px' ?>; height: 8px; border-radius: 4px; border: none; background: <?= $idx === 0 ? 'var(--color-primary, #2563EB)' : 'rgba(255,255,255,0.4)' ?>; cursor: pointer; transition: all 0.25s ease;">
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<script>
(function() {
    let currentBannerIdx = 0;
    const totalBanners = <?= count($banners) ?>;
    const track = document.getElementById('bannerSlidesTrack');
    if (!track || totalBanners <= 1) return;

    window.goToBannerSlide = function(index) {
        if (index < 0) index = totalBanners - 1;
        if (index >= totalBanners) index = 0;
        currentBannerIdx = index;
        track.style.transform = `translateX(-${currentBannerIdx * 100}%)`;
        
        document.querySelectorAll('.banner-dot').forEach((dot, i) => {
            if (i === currentBannerIdx) {
                dot.style.width = '24px';
                dot.style.background = 'var(--color-primary, #2563EB)';
            } else {
                dot.style.width = '8px';
                dot.style.background = 'rgba(255,255,255,0.4)';
            }
        });
    };

    window.nextBannerSlide = function() {
        window.goToBannerSlide(currentBannerIdx + 1);
    };

    window.prevBannerSlide = function() {
        window.goToBannerSlide(currentBannerIdx - 1);
    };

    let slideInterval = setInterval(window.nextBannerSlide, 6000);
    const container = track.closest('.banner-slider-container');
    if (container) {
        container.addEventListener('mouseenter', () => clearInterval(slideInterval));
        container.addEventListener('mouseleave', () => {
            clearInterval(slideInterval);
            slideInterval = setInterval(window.nextBannerSlide, 6000);
        });
    }
})();
</script>
<?php endif; ?>

<?php if ($isCategoriesActive): ?>
<!-- 2. TECHNOLOGY CATEGORIES GRID -->
<section style="padding: 72px 0; background: var(--color-bg);" id="categories">
    <div class="container">
        <div class="section-head animate-reveal">
            <div class="section-badge"><?= htmlspecialchars($categoriesSec['content_data']['badge_text'] ?? 'Hardware Categories') ?></div>
            <h2 class="section-title"><?= htmlspecialchars($categoriesSec['title'] ?? 'Engineered Across Every Workflow') ?></h2>
            <p class="section-subtitle">
                <?= htmlspecialchars($categoriesSec['subtitle'] ?? 'Explore purpose-built workstations, mobile flagships, studio acoustics, and gaming peripherals.') ?>
            </p>
        </div>

        <div class="category-grid">
            <?php 
                $categoryIcons = [
                    'laptops-macbooks' => '💻',
                    'smartphones-tablets' => '📱',
                    'studio-acoustics' => '🎧',
                    'displays-monitors' => '🖥️',
                    'gaming-peripherals' => '⌨️',
                    'power-accessories' => '⚡',
                ];
            ?>
            <?php if (!empty($categories)): ?>
                <?php foreach ($categories as $cat): ?>
                    <?php $icon = $categoryIcons[$cat->slug] ?? '⚡'; ?>
                    <a href="<?= url('/products?category=' . \App\Core\View::e($cat->slug)) ?>" class="category-card">
                        <div class="category-icon-box"><?= $icon ?></div>
                        <div class="category-card-name"><?= \App\Core\View::e($cat->name) ?></div>
                        <div class="category-card-count">
                            <?= (int) ($cat->product_count ?? 0) ?> Devices
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Fallback Category Cards -->
                <a href="<?= url('/products?category=laptops-macbooks') ?>" class="category-card">
                    <div class="category-icon-box">💻</div>
                    <div class="category-card-name">Laptops & MacBooks</div>
                    <div class="category-card-count">Active Stock</div>
                </a>
                <a href="<?= url('/products?category=smartphones-tablets') ?>" class="category-card">
                    <div class="category-icon-box">📱</div>
                    <div class="category-card-name">Smartphones & Tablets</div>
                    <div class="category-card-count">Active Stock</div>
                </a>
                <a href="<?= url('/products?category=studio-acoustics') ?>" class="category-card">
                    <div class="category-icon-box">🎧</div>
                    <div class="category-card-name">Studio Acoustics</div>
                    <div class="category-card-count">Active Stock</div>
                </a>
                <a href="<?= url('/products?category=displays-monitors') ?>" class="category-card">
                    <div class="category-icon-box">🖥️</div>
                    <div class="category-card-name">Displays & Monitors</div>
                    <div class="category-card-count">Active Stock</div>
                </a>
                <a href="<?= url('/products?category=gaming-peripherals') ?>" class="category-card">
                    <div class="category-icon-box">⌨️</div>
                    <div class="category-card-name">Gaming & Peripherals</div>
                    <div class="category-card-count">Active Stock</div>
                </a>
                <a href="<?= url('/products?category=power-accessories') ?>" class="category-card">
                    <div class="category-icon-box">⚡</div>
                    <div class="category-card-name">Power & Accessories</div>
                    <div class="category-card-count">Active Stock</div>
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($isFeaturedActive): ?>
<!-- 3. FEATURED PRODUCTS SECTION -->
<section style="padding: 72px 0; background: var(--color-surface);" id="featured">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 40px;" class="hide-mobile">
            <div class="section-head-start" style="margin-bottom: 0;">
                <div class="section-badge"><?= htmlspecialchars($featuredSec['content_data']['badge_text'] ?? 'Flagship Highlights') ?></div>
                <h2 class="section-title" style="margin-bottom: 6px;"><?= htmlspecialchars($featuredSec['title'] ?? 'Hand-Picked High-Performance Tech') ?></h2>
                <p class="section-subtitle">
                    <?= htmlspecialchars($featuredSec['subtitle'] ?? 'Curated tier-one devices for creators, software engineers, and competitive esports athletes.') ?>
                </p>
            </div>
            <a href="<?= url('/products') ?>" class="btn btn-secondary btn-sm" style="flex-shrink: 0;">
                Browse All Tech (<?= count($featuredProducts) ?>) →
            </a>
        </div>

        <div class="show-mobile" style="display: none; margin-bottom: 24px; text-align: center;">
            <div class="section-badge"><?= htmlspecialchars($featuredSec['content_data']['badge_text'] ?? 'Flagship Highlights') ?></div>
            <h2 class="section-title"><?= htmlspecialchars($featuredSec['title'] ?? 'Hand-Picked Tech') ?></h2>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 24px;">
            <?php if (!empty($featuredProducts)): ?>
                <?php foreach ($featuredProducts as $product): ?>
                    <?php require ROOT_PATH . '/resources/views/components/product-card.php'; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="grid-column: 1 / -1; padding: 48px; text-align: center; color: var(--text-muted);">
                    No featured products available at this moment.
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($isPromoActive): ?>
<!-- 4. HIGH-CONTRAST PROMOTIONAL BANNER -->
<section style="padding: 40px 0; background: var(--color-bg);" id="promotion">
    <div class="container">
        <div class="promo-banner" <?= !empty($promoSec['content_data']['banner_image']) ? 'style="background-image: linear-gradient(rgba(10, 15, 30, 0.88), rgba(10, 15, 30, 0.95)), url(\'' . htmlspecialchars($promoSec['content_data']['banner_image']) . '\'); background-size: cover; background-position: center;"' : '' ?>>
            <div class="promo-banner-grid">
                <div>
                    <div style="display: inline-flex; align-items: center; gap: 6px; background: rgba(59, 130, 246, 0.2); border: 1px solid rgba(59, 130, 246, 0.4); color: #93C5FD; font-size: 12px; font-weight: 700; padding: 4px 12px; border-radius: var(--radius-pill); margin-bottom: 16px; text-transform: uppercase; letter-spacing: 0.05em;">
                        <?= htmlspecialchars($promoSec['content_data']['badge_text'] ?? '⚡ Launch Deal • Limited Allocation') ?>
                    </div>
                    <h2 style="font-size: 34px; font-weight: 900; color: #FFF; line-height: 1.2; margin-bottom: 12px; letter-spacing: -0.03em;">
                        <?= htmlspecialchars($promoSec['title'] ?? 'Studio Pro Acoustics & Extreme Workstations') ?>
                    </h2>
                    <p style="font-size: 15px; color: #CBD5E1; line-height: 1.6; margin-bottom: 24px; max-width: 580px;">
                        <?= htmlspecialchars($promoSec['subtitle'] ?? 'Upgrade your creative workstation with genuine audiophile fidelity and multi-threaded compilation speed. Enjoy an instant ৳5,000 discount on your first flagship checkout.') ?>
                    </p>
                    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 16px;">
                        <button 
                            type="button" 
                            class="promo-code-pill"
                            title="Click to copy coupon code"
                            onclick="navigator.clipboard.writeText('TECHPRO20'); window.Toast.success('Coupon code TECHPRO20 copied to clipboard!');"
                        >
                            <span>CODE: TECHPRO20</span>
                            <span style="font-size: 11px; opacity: 0.8;">📋 Copy</span>
                        </button>
                        <span style="font-size: 13px; color: #94A3B8;"><?= htmlspecialchars($promoSec['content_data']['discount_highlight'] ?? 'Instant ৳5,000 Off Orders Over ৳50,000') ?></span>
                    </div>
                </div>

                <div style="text-align: right;" class="hide-mobile">
                    <a href="<?= htmlspecialchars($promoSec['content_data']['cta_link'] ?? '#featured') ?>" class="btn btn-primary btn-lg" style="box-shadow: 0 10px 25px rgba(37, 99, 235, 0.5);">
                        <?= htmlspecialchars($promoSec['content_data']['cta_text'] ?? 'Claim Exclusive Deal →') ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($isBestsellersActive): ?>
<!-- 5. BEST SELLERS SECTION -->
<section style="padding: 72px 0; background: var(--color-surface);" id="bestsellers">
    <div class="container">
        <div class="section-head">
            <div class="section-badge"><?= htmlspecialchars($bestsellersSec['content_data']['badge_text'] ?? 'Community Favorites') ?></div>
            <h2 class="section-title"><?= htmlspecialchars($bestsellersSec['title'] ?? 'Best Sellers in Bangladesh') ?></h2>
            <p class="section-subtitle">
                <?= htmlspecialchars($bestsellersSec['subtitle'] ?? 'The most requested high-performance hardware selected by developers, creators, and studio producers.') ?>
            </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 24px;">
            <?php if (!empty($bestSellers)): ?>
                <?php foreach ($bestSellers as $product): ?>
                    <?php require ROOT_PATH . '/resources/views/components/product-card.php'; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="grid-column: 1 / -1; padding: 48px; text-align: center; color: var(--text-muted);">
                    Explore our catalog for the latest high-performance releases.
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($isWhyUsActive): ?>
<!-- 6. WHY CHOOSE US / VALUE PROPOSITION -->
<section style="padding: 72px 0; background: var(--color-bg);" id="why-us">
    <div class="container">
        <div class="section-head">
            <div class="section-badge"><?= htmlspecialchars($whyUsSec['content_data']['badge_text'] ?? 'Why Choose TechStore') ?></div>
            <h2 class="section-title"><?= htmlspecialchars($whyUsSec['title'] ?? 'The Gold Standard in Tech Commerce') ?></h2>
            <p class="section-subtitle">
                <?= htmlspecialchars($whyUsSec['subtitle'] ?? 'We eliminate gray-market uncertainty with certified manufacturer stock, transparent escrow, and rapid dispatch.') ?>
            </p>
        </div>

        <div class="values-grid">
            <div class="value-card">
                <div class="value-icon-box">🛡️</div>
                <h3 class="value-title">100% Official Warranty</h3>
                <p class="value-desc">
                    Sealed factory boxes with verifiable serial numbers. Direct support coverage through Apple, Sony, ASUS & official distributor channels.
                </p>
            </div>

            <div class="value-card">
                <div class="value-icon-box">⚡</div>
                <h3 class="value-title">Rapid Same-Day Delivery</h3>
                <p class="value-desc">
                    6-hour express dispatch within Dhaka metropolitan area. Real-time GPS tracking and careful tamper-evident handling nationwide.
                </p>
            </div>

            <div class="value-card">
                <div class="value-icon-box">💳</div>
                <h3 class="value-title">ZiniPay Escrow Checkout</h3>
                <p class="value-desc">
                    Frictionless bKash, Nagad, Rocket, Visa & Mastercard checkout protected by automated bank-grade escrow security with zero fraud risk.
                </p>
            </div>

            <div class="value-card">
                <div class="value-icon-box">🛠️</div>
                <h3 class="value-title">Dedicated Tech Support</h3>
                <p class="value-desc">
                    Direct hardware diagnostics, BIOS optimization & post-purchase support by experienced system architects 7 days a week.
                </p>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 7. TRUST & SOCIAL PROOF METRICS -->
<section style="padding: 64px 0; background: var(--color-surface); border-top: 1px solid var(--color-border); border-bottom: 1px solid var(--color-border);" id="trust">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number">15,000+</div>
                <div class="stat-label">High-Performance Orders Delivered</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">4.95 / 5</div>
                <div class="stat-label">Verified Customer Satisfaction</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">100%</div>
                <div class="stat-label">Authentic Factory-Sealed Stock</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">30 Days</div>
                <div class="stat-label">Direct Replacement Guarantee</div>
            </div>
        </div>

        <div style="text-align: center; margin-top: 24px;">
            <div style="font-size: 12px; font-weight: 700; text-transform: uppercase; color: var(--text-muted); letter-spacing: 0.1em; margin-bottom: 16px;">
                Authorized Hardware & Ecosystem Partners
            </div>
            <div class="brand-ticker">
                <span class="brand-ticker-item">APPLE</span>
                <span class="brand-ticker-item">&bull;</span>
                <span class="brand-ticker-item">ASUS ROG</span>
                <span class="brand-ticker-item">&bull;</span>
                <span class="brand-ticker-item">SONY AUDIO</span>
                <span class="brand-ticker-item">&bull;</span>
                <span class="brand-ticker-item">SAMSUNG DISPLAY</span>
                <span class="brand-ticker-item">&bull;</span>
                <span class="brand-ticker-item">KEYCHRON</span>
                <span class="brand-ticker-item">&bull;</span>
                <span class="brand-ticker-item">RAZER</span>
                <span class="brand-ticker-item">&bull;</span>
                <span class="brand-ticker-item">ANKER PRIME</span>
            </div>
        </div>
    </div>
</section>

<?php if ($isReviewsActive): ?>
<!-- 8. CUSTOMER REVIEWS & TESTIMONIALS -->
<section style="padding: 72px 0; background: var(--color-bg);" id="reviews">
    <div class="container">
        <div class="section-head">
            <div class="section-badge"><?= htmlspecialchars($reviewsSec['content_data']['badge_text'] ?? 'Verified Feedback') ?></div>
            <h2 class="section-title"><?= htmlspecialchars($reviewsSec['title'] ?? 'What Flagship Owners Say') ?></h2>
            <p class="section-subtitle">
                <?= htmlspecialchars($reviewsSec['subtitle'] ?? 'Real experiences from developers, digital creators, and studio producers across Bangladesh.') ?>
            </p>
        </div>

        <div class="reviews-grid">
            <?php if (!empty($reviews)): ?>
                <?php foreach ($reviews as $rev): ?>
                    <div class="review-card">
                        <div>
                            <div class="review-header">
                                <div class="review-stars">★★★★★</div>
                                <span class="badge badge-success" style="font-size: 11px;">✓ Verified Buyer</span>
                            </div>
                            <h4 class="review-title"><?= \App\Core\View::e($rev->title) ?></h4>
                            <p class="review-comment">
                                "<?= \App\Core\View::e($rev->comment) ?>"
                            </p>
                        </div>
                        <div class="review-author">
                            <div class="review-avatar">
                                <?= strtoupper(substr($rev->customer_name ?? 'U', 0, 1)) ?>
                            </div>
                            <div>
                                <div style="font-size: 13px; font-weight: 700; color: var(--text-primary);">
                                    <?= \App\Core\View::e($rev->customer_name) ?>
                                </div>
                                <div style="font-size: 11px; color: var(--text-muted);">
                                    Purchased <?= \App\Core\View::e($rev->product_name ?? 'Flagship Hardware') ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Default Verified Reviews -->
                <div class="review-card">
                    <div>
                        <div class="review-header">
                            <div class="review-stars">★★★★★</div>
                            <span class="badge badge-success" style="font-size: 11px;">✓ Verified Buyer</span>
                        </div>
                        <h4 class="review-title">Absolute Monster for 3D & Flutter Dev</h4>
                        <p class="review-comment">
                            "Received the sealed MacBook Pro unit within 4 hours in Dhanmondi. Apple warranty verified on Apple Support site instantly. Unreal battery life and thermal stability."
                        </p>
                    </div>
                    <div class="review-author">
                        <div class="review-avatar">T</div>
                        <div>
                            <div style="font-size: 13px; font-weight: 700; color: var(--text-primary);">Tanvir Ahmed</div>
                            <div style="font-size: 11px; color: var(--text-muted);">Purchased MacBook Pro M3 Max</div>
                        </div>
                    </div>
                </div>

                <div class="review-card">
                    <div>
                        <div class="review-header">
                            <div class="review-stars">★★★★★</div>
                            <span class="badge badge-success" style="font-size: 11px;">✓ Verified Buyer</span>
                        </div>
                        <h4 class="review-title">Silence in the middle of Dhaka traffic</h4>
                        <p class="review-comment">
                            "The Sony WH-1000XM5 noise cancellation is magical. ZiniPay bKash checkout was smooth with instant SMS confirmation. Genuine distributor unit."
                        </p>
                    </div>
                    <div class="review-author">
                        <div class="review-avatar">N</div>
                        <div>
                            <div style="font-size: 13px; font-weight: 700; color: var(--text-primary);">Dr. Nusrat Jahan</div>
                            <div style="font-size: 11px; color: var(--text-muted);">Purchased Sony WH-1000XM5</div>
                        </div>
                    </div>
                </div>

                <div class="review-card">
                    <div>
                        <div class="review-header">
                            <div class="review-stars">★★★★★</div>
                            <span class="badge badge-success" style="font-size: 11px;">✓ Verified Buyer</span>
                        </div>
                        <h4 class="review-title">OLED 240Hz is mind-blowing</h4>
                        <p class="review-comment">
                            "Black levels are true pitch black and gaming at 1440p ultra hits maximum frames without throttling. Best tech purchase of 2026."
                        </p>
                    </div>
                    <div class="review-author">
                        <div class="review-avatar">F</div>
                        <div>
                            <div style="font-size: 13px; font-weight: 700; color: var(--text-primary);">Fahim Rahman</div>
                            <div style="font-size: 11px; color: var(--text-muted);">Purchased ROG Zephyrus G16</div>
                        </div>
                    </div>
                </div>

                <div class="review-card">
                    <div>
                        <div class="review-header">
                            <div class="review-stars">★★★★★</div>
                            <span class="badge badge-success" style="font-size: 11px;">✓ Verified Buyer</span>
                        </div>
                        <h4 class="review-title">The acoustic thock is perfection</h4>
                        <p class="review-comment">
                            "Double-gasket aluminum body feels indestructible. VIA keymapping on macOS worked right out of the box. Super fast dispatch."
                        </p>
                    </div>
                    <div class="review-author">
                        <div class="review-avatar">S</div>
                        <div>
                            <div style="font-size: 13px; font-weight: 700; color: var(--text-primary);">Shakil Mahmud</div>
                            <div style="font-size: 11px; color: var(--text-muted);">Purchased Keychron Q1 Pro</div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($isNewsletterActive): ?>
<!-- 9. NEWSLETTER SUBSCRIPTION SECTION -->
<section style="padding: 72px 0 88px 0; background: var(--color-surface);" id="newsletter">
    <div class="container">
        <div class="newsletter-card">
            <div style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 14px; border-radius: var(--radius-pill); background: rgba(37, 99, 235, 0.15); border: 1px solid rgba(59, 130, 246, 0.35); color: #93C5FD; font-size: 12px; font-weight: 700; margin-bottom: 16px;">
                <?= htmlspecialchars($newsletterSec['content_data']['badge_text'] ?? '📬 VIP Hardware Club') ?>
            </div>
            
            <h2 style="font-size: 32px; font-weight: 800; color: #FFF; margin-bottom: 12px; letter-spacing: -0.03em;">
                <?= htmlspecialchars($newsletterSec['title'] ?? 'Unlock Flagship Drops & Exclusive Perks') ?>
            </h2>
            
            <p style="font-size: 15px; color: var(--text-secondary); max-width: 540px; margin: 0 auto; line-height: 1.6;">
                <?= htmlspecialchars($newsletterSec['subtitle'] ?? 'Subscribe to get priority allocations on limited GPU drops, Apple Silicon arrivals, and an instant ৳5,000 welcome coupon.') ?>
            </p>

            <form action="<?= url('/newsletter/subscribe') ?>" method="POST" class="newsletter-form" id="newsletter-form">
                <input 
                    type="email" 
                    name="email" 
                    id="newsletter-email" 
                    class="form-input" 
                    placeholder="Enter your professional email..." 
                    required
                    style="flex: 1; height: 46px; border-radius: var(--radius-pill); padding: 0 20px;"
                >
                <button 
                    type="submit" 
                    class="btn btn-primary" 
                    id="newsletter-btn"
                    style="border-radius: var(--radius-pill); padding: 0 24px; height: 46px; font-weight: 700; flex-shrink: 0;"
                >
                    Get ৳5,000 Coupon
                </button>
            </form>

            <div style="font-size: 12px; color: var(--text-muted); margin-top: 14px;">
                🔒 No spam. Unsubscribe anytime with 1 click.
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Newsletter AJAX Enhancement -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('newsletter-form');
    if (!form) return;

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const emailInput = document.getElementById('newsletter-email');
        const submitBtn = document.getElementById('newsletter-btn');
        const email = emailInput ? emailInput.value.trim() : '';

        if (!email) {
            if (window.Toast) window.Toast.error('Please enter a valid email address.');
            return;
        }

        const origText = submitBtn.textContent;
        submitBtn.disabled = true;
        submitBtn.textContent = 'Subscribing...';

        fetch('/newsletter/subscribe', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: 'email=' + encodeURIComponent(email)
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                if (window.Toast) window.Toast.success(data.message);
                emailInput.value = '';
            } else {
                if (window.Toast) window.Toast.error(data.message || 'Subscription failed.');
            }
        })
        .catch(err => {
            if (window.Toast) window.Toast.error('An error occurred. Please try again.');
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.textContent = origText;
        });
    });
});
</script>
