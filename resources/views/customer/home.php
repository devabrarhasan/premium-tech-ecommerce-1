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



<?php
    $heroSlides = [];
    $sideBanner1 = null;
    $sideBanner2 = null;

    foreach ($banners as $b) {
        $pos = $b['position'] ?? '';
        $sort = (int) ($b['sort_order'] ?? 0);
        if ($pos === 'homepage_hero' || ($pos === 'homepage' && $sort === 1)) {
            $heroSlides[] = $b;
        } elseif ($pos === 'homepage_top_right_1' || ($pos === 'homepage' && $sort === 2)) {
            if (!$sideBanner1) $sideBanner1 = $b;
        } elseif ($pos === 'homepage_top_right_2' || ($pos === 'homepage' && $sort === 3)) {
            if (!$sideBanner2) $sideBanner2 = $b;
        }
    }

    usort($heroSlides, fn($a, $b) => ($a['sort_order'] ?? 0) <=> ($b['sort_order'] ?? 0));
    $heroSlides = array_slice($heroSlides, 0, 5);

    if (empty($heroSlides)) {
        $heroSlides[] = [
            'title' => '2026 Flagship Silicon Workstations',
            'subtitle' => 'Apple MacBook Pro M3 Max & ASUS ROG Zephyrus G16 with zero-throttling architecture.',
            'desktop_image' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=1600&q=80',
            'mobile_image' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=800&q=80',
            'cta_text' => 'Explore Workstations',
            'cta_link' => '/products/macbook-pro-16-m3-max',
            'position' => 'Homepage',
        ];
    }

    $sideBanner1 = $sideBanner1 ?? [
        'title' => 'Audiophile Fidelity & ANC',
        'subtitle' => 'Genuine distributor sealed Sony WH-1000XM5 and studio-grade reference acoustic monitors.',
        'desktop_image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=1200&q=80',
        'mobile_image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=600&q=80',
        'cta_text' => 'Shop Acoustics',
        'cta_link' => '/products?category=studio-acoustics',
        'position' => 'Acoustics',
    ];

    $sideBanner2 = $sideBanner2 ?? [
        'title' => 'ZiniPay Escrow 24-Hour Flash Allocation',
        'subtitle' => 'Up to ৳5,000 instant discount on checkout with official distributor warranty.',
        'desktop_image' => 'https://images.unsplash.com/photo-1550745165-9bc0b252726f?auto=format&fit=crop&w=1200&q=80',
        'mobile_image' => 'https://images.unsplash.com/photo-1550745165-9bc0b252726f?auto=format&fit=crop&w=600&q=80',
        'cta_text' => 'Explore Hardware',
        'cta_link' => '/products',
        'position' => 'Flash Deal',
    ];
?>

<!-- 3-BANNER BENTO SHOWCASE (Left 5-Slide Hero Slider + Right 2-Row Static Banners) -->
<style>
.banner-bento-section {
    padding: 24px 0 16px;
    background: var(--color-bg, #FFFFFF);
}
.banner-bento-grid {
    display: grid;
    grid-template-columns: 3.8fr 1fr;
    gap: 20px;
    align-items: stretch;
}
.banner-card-box {
    position: relative;
    border-radius: var(--radius-lg, 16px);
    overflow: hidden;
    background: #0B0E14;
    border: 1px solid var(--color-border, #E2E8F0);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.35s ease, border-color 0.35s ease;
    display: flex;
    text-decoration: none;
}
.banner-card-box:hover {
    transform: translateY(-3px);
    box-shadow: 0 14px 34px rgba(0, 0, 0, 0.12);
    border-color: rgba(26, 26, 46, 0.25);
}
.banner-card-box .banner-card-img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
    will-change: transform;
}
.banner-card-box:hover .banner-card-img {
    transform: scale(1.04);
}
.banner-card-box .banner-card-overlay {
    position: relative;
    z-index: 2;
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
}
.banner-card-primary {
    min-height: 480px;
}
.banner-card-primary .banner-card-overlay {
    padding: 44px 44px;
    background: linear-gradient(90deg, rgba(8, 12, 22, 0.90) 0%, rgba(8, 12, 22, 0.62) 55%, rgba(8, 12, 22, 0.15) 100%);
}
.banner-right-rows {
    display: grid;
    grid-template-rows: 1fr 1fr;
    gap: 20px;
}
.banner-card-secondary {
    min-height: 230px;
}
.banner-card-secondary .banner-card-overlay {
    padding: 16px 18px;
    background: linear-gradient(180deg, rgba(8, 12, 22, 0.2) 0%, rgba(8, 12, 22, 0.6) 45%, rgba(8, 12, 22, 0.92) 100%);
    justify-content: flex-end;
}
.banner-pill-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(255, 255, 255, 0.16);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    border: 1px solid rgba(255, 255, 255, 0.28);
    color: #FFFFFF;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 9999px;
    margin-bottom: 12px;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    width: fit-content;
}
.banner-pill-badge-sm {
    font-size: 9.5px;
    padding: 2px 7px;
    margin-bottom: 6px;
    letter-spacing: 0.03em;
}
.banner-main-title {
    font-size: clamp(24px, 2.7vw, 36px);
    font-weight: 800;
    color: #FFFFFF;
    line-height: 1.2;
    margin-bottom: 10px;
    letter-spacing: -0.025em;
}
.banner-main-desc {
    font-size: clamp(13px, 1.1vw, 15px);
    color: rgba(241, 245, 249, 0.92);
    line-height: 1.5;
    margin-bottom: 22px;
    max-width: 540px;
}
.banner-sub-title {
    font-size: 14.5px;
    font-weight: 700;
    color: #FFFFFF;
    line-height: 1.25;
    margin-bottom: 4px;
    letter-spacing: -0.015em;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.banner-sub-desc {
    font-size: 11.5px;
    color: rgba(226, 232, 240, 0.88);
    line-height: 1.35;
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
    margin-bottom: 10px;
}
.banner-action-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #FFFFFF;
    color: #0F172A !important;
    font-size: 14px;
    font-weight: 700;
    padding: 10px 20px;
    border-radius: var(--radius-md, 8px);
    text-decoration: none;
    transition: all 0.25s ease;
    width: fit-content;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.18);
}
.banner-card-box:hover .banner-action-btn {
    background: #F8FAFC;
    transform: translateX(3px);
}
.banner-action-btn-sm {
    font-size: 11.5px;
    padding: 6px 12px;
    border-radius: 6px;
    gap: 5px;
}

/* 1st Big Banner Slider Styles */
.hero-slider-box {
    position: relative;
    user-select: none;
}
.hero-slides-wrapper {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
}
.hero-slide-item {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.65s cubic-bezier(0.4, 0, 0.2, 1), transform 0.65s cubic-bezier(0.4, 0, 0.2, 1);
    transform: scale(1.015);
    z-index: 1;
}
.hero-slide-item.active {
    opacity: 1;
    visibility: visible;
    transform: scale(1);
    z-index: 2;
}
.hero-slider-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: rgba(15, 23, 42, 0.45);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    border: 1px solid rgba(255, 255, 255, 0.25);
    color: #FFFFFF;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 10;
    transition: all 0.2s ease;
    opacity: 0;
}
.hero-slider-box:hover .hero-slider-nav {
    opacity: 1;
}
.hero-slider-prev {
    left: 18px;
}
.hero-slider-next {
    right: 18px;
}
.hero-slider-nav:hover {
    background: #FFFFFF;
    color: #0F172A;
    transform: translateY(-50%) scale(1.08);
}
.hero-slider-dots-bar {
    position: absolute;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    align-items: center;
    gap: 8px;
    z-index: 10;
}
.hero-slider-dot {
    width: 9px;
    height: 9px;
    border-radius: 9999px;
    background: rgba(255, 255, 255, 0.4);
    border: 1px solid rgba(255, 255, 255, 0.6);
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    padding: 0;
}
.hero-slider-dot.active {
    width: 26px;
    background: #FFFFFF;
    border-color: #FFFFFF;
    box-shadow: 0 0 10px rgba(255, 255, 255, 0.6);
}

@media (max-width: 992px) {
    .banner-bento-grid {
        grid-template-columns: 1fr;
    }
    .banner-card-primary {
        min-height: 340px;
    }
    .banner-right-rows {
        grid-template-columns: 1fr 1fr;
        grid-template-rows: auto;
    }
    .banner-card-secondary {
        min-height: 200px;
    }
}
@media (max-width: 768px) {
    .hero-slider-nav {
        opacity: 0.85;
        width: 34px;
        height: 34px;
    }
    .hero-slider-dots-bar {
        left: 50%;
        bottom: 14px;
        transform: translateX(-50%);
    }
}
@media (max-width: 640px) {
    .banner-card-primary {
        min-height: 280px;
    }
    .banner-card-primary .banner-card-overlay {
        padding: 24px 20px;
    }
    .banner-right-rows {
        grid-template-columns: 1fr;
    }
    .banner-card-secondary {
        min-height: 175px;
    }
    .banner-card-secondary .banner-card-overlay {
        padding: 20px;
    }
}
</style>

<section class="banner-bento-section banner-showcase-section hero-section" id="bannerSlidesTrack" data-section="banner-showcase">
    <div class="container">
        <div class="banner-bento-grid hero-grid">
            
            <!-- LEFT: Big Flagship Banner Slider (Up to 5 slides) -->
            <div class="banner-card-box banner-card-primary hero-slider-box" id="heroBannerSliderContainer">
                <div class="hero-slides-wrapper">
                    <?php foreach ($heroSlides as $sIdx => $slide): 
                        $sTitle = $slide['title'] ?: 'Flagship Tech Hardware';
                        $sSub = $slide['subtitle'] ?: '';
                        $sCta = $slide['cta_text'] ?: 'Shop Products';
                        $sDeskImg = !empty($slide['desktop_image']) ? $slide['desktop_image'] : 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=1600&q=80';
                        $sMobImg = !empty($slide['mobile_image']) ? $slide['mobile_image'] : null;
                        $sPos = $slide['position'] ?? 'Featured';
                    ?>
                        <div class="hero-slide-item <?= $sIdx === 0 ? 'active' : '' ?>" data-slide-index="<?= $sIdx ?>">
                            <!-- Clicking anywhere on the 1st banner takes user to /products -->
                            <a href="/products" style="display: block; width: 100%; height: 100%; text-decoration: none; position: relative;" aria-label="<?= htmlspecialchars($sTitle) ?>">
                                <picture style="position: absolute; inset: 0; width: 100%; height: 100%;">
                                    <?php if (!empty($sMobImg) && $sMobImg !== $sDeskImg): ?>
                                        <source media="(max-width: 768px)" srcset="<?= htmlspecialchars(asset($sMobImg)) ?>">
                                    <?php endif; ?>
                                    <img src="<?= htmlspecialchars(asset($sDeskImg)) ?>" 
                                         alt="<?= htmlspecialchars($sTitle) ?>" 
                                         class="banner-card-img"
                                         decoding="async">
                                </picture>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>

                <?php if (count($heroSlides) > 1): ?>
                    <!-- Prev / Next Navigation Arrows -->
                    <button type="button" class="hero-slider-nav hero-slider-prev" onclick="prevHeroSlide(event)" aria-label="Previous Banner Slide">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                    </button>
                    <button type="button" class="hero-slider-nav hero-slider-next" onclick="nextHeroSlide(event)" aria-label="Next Banner Slide">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                    </button>

                    <!-- Indicator Dots -->
                    <div class="hero-slider-dots-bar">
                        <?php foreach ($heroSlides as $dIdx => $s): ?>
                            <button type="button" class="hero-slider-dot <?= $dIdx === 0 ? 'active' : '' ?>" onclick="goToHeroSlide(<?= $dIdx ?>, event)" aria-label="Go to Slide <?= $dIdx + 1 ?>"></button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- RIGHT: 2-Row Stacked Banners -->
            <div class="banner-right-rows">
                <!-- Row 1 Banner (2nd Banner) -> goes to /products -->
                <a href="/products" class="banner-card-box banner-card-secondary" aria-label="<?= htmlspecialchars($sideBanner1['title'] ?? 'Products') ?>">
                    <picture style="position: absolute; inset: 0; width: 100%; height: 100%;">
                        <?php if (!empty($sideBanner1['mobile_image']) && $sideBanner1['mobile_image'] !== $sideBanner1['desktop_image']): ?>
                            <source media="(max-width: 768px)" srcset="<?= htmlspecialchars(asset($sideBanner1['mobile_image'])) ?>">
                        <?php endif; ?>
                        <img src="<?= htmlspecialchars(asset($sideBanner1['desktop_image'])) ?>" 
                             alt="<?= htmlspecialchars($sideBanner1['title'] ?? 'Products') ?>" 
                             class="banner-card-img"
                             loading="lazy" decoding="async">
                    </picture>
                </a>

                <!-- Row 2 Banner (3rd Banner) -> goes to /contact (Support / Contact page) -->
                <a href="/contact" class="banner-card-box banner-card-secondary" aria-label="<?= htmlspecialchars($sideBanner2['title'] ?? 'Support') ?>">
                    <picture style="position: absolute; inset: 0; width: 100%; height: 100%;">
                        <?php if (!empty($sideBanner2['mobile_image']) && $sideBanner2['mobile_image'] !== $sideBanner2['desktop_image']): ?>
                            <source media="(max-width: 768px)" srcset="<?= htmlspecialchars(asset($sideBanner2['mobile_image'])) ?>">
                        <?php endif; ?>
                        <img src="<?= htmlspecialchars(asset($sideBanner2['desktop_image'])) ?>" 
                             alt="<?= htmlspecialchars($sideBanner2['title'] ?? 'Support') ?>" 
                             class="banner-card-img"
                             loading="lazy" decoding="async">
                    </picture>
                </a>
            </div>

        </div>
    </div>
</section>

<script>
(function() {
    const slider = document.getElementById('heroBannerSliderContainer');
    if (!slider) return;

    const slides = slider.querySelectorAll('.hero-slide-item');
    const dots = slider.querySelectorAll('.hero-slider-dot');
    const total = slides.length;
    if (total <= 1) return;

    let currentIndex = 0;
    let autoSlideTimer = null;

    function showSlide(idx) {
        if (idx < 0) idx = total - 1;
        if (idx >= total) idx = 0;
        currentIndex = idx;

        slides.forEach((s, i) => {
            if (i === currentIndex) {
                s.classList.add('active');
            } else {
                s.classList.remove('active');
            }
        });

        dots.forEach((d, i) => {
            if (i === currentIndex) {
                d.classList.add('active');
            } else {
                d.classList.remove('active');
            }
        });
    }

    function startAutoSlide() {
        stopAutoSlide();
        autoSlideTimer = setInterval(() => {
            showSlide(currentIndex + 1);
        }, 5000);
    }

    function stopAutoSlide() {
        if (autoSlideTimer) {
            clearInterval(autoSlideTimer);
            autoSlideTimer = null;
        }
    }

    window.prevHeroSlide = function(e) {
        if (e) {
            e.preventDefault();
            e.stopPropagation();
        }
        showSlide(currentIndex - 1);
        startAutoSlide();
    };

    window.nextHeroSlide = function(e) {
        if (e) {
            e.preventDefault();
            e.stopPropagation();
        }
        showSlide(currentIndex + 1);
        startAutoSlide();
    };

    window.goToHeroSlide = function(idx, e) {
        if (e) {
            e.preventDefault();
            e.stopPropagation();
        }
        showSlide(idx);
        startAutoSlide();
    };

    slider.addEventListener('mouseenter', stopAutoSlide);
    slider.addEventListener('mouseleave', startAutoSlide);

    // Touch swipe for mobile devices
    let touchStartX = 0;
    slider.addEventListener('touchstart', function(e) {
        touchStartX = e.changedTouches[0].screenX;
    }, {passive: true});

    slider.addEventListener('touchend', function(e) {
        const touchEndX = e.changedTouches[0].screenX;
        const diff = touchEndX - touchStartX;
        if (Math.abs(diff) > 40) {
            if (diff < 0) {
                nextHeroSlide();
            } else {
                prevHeroSlide();
            }
        }
    }, {passive: true});

    startAutoSlide();
})();
</script>

<?php if ($isCategoriesActive): ?>
<!-- 2. TECHNOLOGY CATEGORIES GRID -->
<section style="padding: 72px 0; background: var(--color-bg);" id="categories">
    <div class="container">
        <div class="section-head animate-reveal">
            <div class="section-badge"><?= htmlspecialchars($categoriesSec['content_data']['badge_text'] ?? 'Featured Categories') ?></div>
            <h2 class="section-title"><?= htmlspecialchars($categoriesSec['title'] ?? 'Engineered Across Every Workflow') ?></h2>
            <p class="section-subtitle">
                <?= htmlspecialchars($categoriesSec['subtitle'] ?? 'Explore purpose-built workstations, mobile flagships, studio acoustics, and gaming peripherals.') ?>
            </p>
        </div>

        <style>
        .category-flaticon-img {
            width: 36px;
            height: 36px;
            object-fit: contain;
            transition: transform var(--transition-fast, 0.2s ease);
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.08));
        }
        .category-card:hover .category-flaticon-img {
            transform: scale(1.15);
        }
        @media (min-width: 1024px) {
            .category-grid {
                grid-template-columns: repeat(6, 1fr) !important;
                gap: 16px !important;
            }
        }
        @media (min-width: 641px) and (max-width: 1023px) {
            .category-grid {
                grid-template-columns: repeat(3, 1fr) !important;
                gap: 14px !important;
            }
        }
        @media (max-width: 640px) {
            .category-grid {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 12px !important;
            }
            .category-card {
                padding: 16px 12px !important;
            }
            .category-card-name {
                font-size: 13px !important;
            }
        }
        </style>

        <div class="category-grid">
            <?php if (!empty($categories)): ?>
                <?php foreach ($categories as $cat): ?>
                    <a href="<?= url('/products?category=' . \App\Core\View::e($cat->slug)) ?>" class="category-card">
                        <div class="category-icon-box">
                            <?php if (!empty($cat->image)): ?>
                                <img src="<?= htmlspecialchars(asset($cat->image)) ?>" 
                                     alt="<?= \App\Core\View::e($cat->name) ?>" 
                                     class="category-flaticon-img" 
                                     width="36" 
                                     height="36" 
                                     loading="lazy"
                                     onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='inline';">
                                <span class="category-emoji-fallback" style="display: none; font-size: 24px;">📁</span>
                            <?php else: ?>
                                <span style="font-size: 24px;">📁</span>
                            <?php endif; ?>
                        </div>
                        <div class="category-card-name"><?= \App\Core\View::e($cat->name) ?></div>
                        <div class="category-card-count">
                            <?= (int) ($cat->product_count ?? 0) ?> <?= ((int) ($cat->product_count ?? 0) === 1) ? 'Product' : 'Products' ?>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Meaningful Empty State when no categories exist or none are marked for homepage -->
                <div class="category-empty-state" style="grid-column: 1 / -1; padding: 64px 36px; text-align: center; background: var(--color-surface, #FFFFFF); border: 1.5px dashed var(--color-border, #E2E8F0); border-radius: 20px; max-width: 980px; margin: 16px auto; width: 100%; box-shadow: 0 2px 12px rgba(15, 23, 42, 0.03);">
                    <div style="width: 68px; height: 68px; margin: 0 auto 20px; border-radius: 18px; background: rgba(37, 99, 235, 0.08); color: #2563EB; display: flex; align-items: center; justify-content: center; font-size: 32px;">
                        📁
                    </div>
                    <h3 style="font-size: 20px; font-weight: 800; color: var(--color-text, #0F172A); margin-bottom: 8px; letter-spacing: -0.01em;">
                        No Featured Categories Available
                    </h3>
                    <p style="font-size: 14.5px; color: var(--color-muted, #64748B); margin: 0 auto; max-width: 640px; line-height: 1.6;">
                        Categories will appear here once added in the admin dashboard with the <strong style="color: var(--color-text, #0F172A);">"Show on Homepage"</strong> option enabled.
                    </p>
                    <div style="margin-top: 24px;">
                        <a href="<?= url('/products') ?>" class="btn btn-secondary" style="border-radius: 9999px; padding: 10px 28px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; font-size: 14px;">
                            <span>Browse All Products</span> &rarr;
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($isFeaturedActive): ?>
<!-- 3. FEATURED PRODUCTS SECTION -->
<section style="padding: 72px 0; background: var(--color-surface);" id="featured">
    <div class="container">
        <div class="section-head animate-reveal">
            <div class="section-badge"><?= htmlspecialchars($featuredSec['content_data']['badge_text'] ?? 'Featured Products') ?></div>
            <h2 class="section-title"><?= htmlspecialchars($featuredSec['title'] ?? 'Hand-Picked High-Performance Tech') ?></h2>
            <p class="section-subtitle">
                <?= htmlspecialchars($featuredSec['subtitle'] ?? 'Curated tier-one devices for creators, software engineers, and competitive esports athletes.') ?>
            </p>
            <div style="margin-top: 18px;">
                <a href="<?= url('/products') ?>" class="btn btn-secondary btn-sm" style="border-radius: var(--radius-pill); padding: 8px 22px; font-weight: 600;">
                    Browse All Tech (<?= count($featuredProducts) ?>) →
                </a>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 24px;">
            <?php if (!empty($featuredProducts)): ?>
                <?php foreach ($featuredProducts as $product): ?>
                    <?php require ROOT_PATH . '/resources/views/components/product-card.php'; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="product-empty-state" style="grid-column: 1 / -1; padding: 64px 36px; text-align: center; background: #FFFFFF; border: 1px dashed var(--color-border); border-radius: 20px; max-width: 980px; margin: 16px auto; width: 100%;">
                    <div style="width: 64px; height: 64px; margin: 0 auto 16px; border-radius: 18px; background: rgba(37, 99, 235, 0.08); color: var(--accent-primary); display: flex; align-items: center; justify-content: center;">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><line x1="2" y1="20" x2="22" y2="20"></line></svg>
                    </div>
                    <h3 style="font-size: 20px; font-weight: 800; color: var(--color-text, #0F172A); margin-bottom: 8px; letter-spacing: -0.01em;">
                        No Featured Products Available
                    </h3>
                    <p style="font-size: 14.5px; color: var(--color-muted, #64748B); margin: 0 auto; max-width: 640px; line-height: 1.6;">
                        Top selling hardware and flagship devices will dynamically appear here once added and published in the store catalog.
                    </p>
                    <div style="margin-top: 24px;">
                        <a href="<?= url('/products') ?>" class="btn btn-secondary" style="border-radius: 9999px; padding: 10px 28px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; font-size: 14px;">
                            <span>Browse Product Catalog</span> &rarr;
                        </a>
                    </div>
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
        <div class="section-head animate-reveal">
            <div class="section-badge"><?= htmlspecialchars($whyUsSec['content_data']['badge_text'] ?? 'Why Choose Nexora') ?></div>
            <h2 class="section-title"><?= htmlspecialchars($whyUsSec['title'] ?? 'The Gold Standard in Tech Commerce') ?></h2>
            <p class="section-subtitle">
                <?= htmlspecialchars($whyUsSec['subtitle'] ?? 'We eliminate gray-market uncertainty with certified manufacturer stock, transparent escrow, and rapid dispatch.') ?>
            </p>
        </div>

        <style>
        .values-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 22px;
        }
        .value-card {
            background: #FFFFFF;
            border: 1px solid var(--color-border, #E2E8F0);
            border-radius: var(--radius-lg, 16px);
            padding: 30px 22px 24px;
            display: flex;
            flex-direction: column;
            position: relative;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.03);
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s ease, border-color 0.3s ease;
            overflow: hidden;
        }
        .value-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 16px 36px rgba(0, 0, 0, 0.08);
            border-color: rgba(26, 26, 46, 0.25);
        }
        .value-top-accent {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #1A1A2E, #2563EB);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .value-card:hover .value-top-accent {
            opacity: 1;
        }
        .value-icon-box {
            width: 58px;
            height: 58px;
            border-radius: 14px;
            background: linear-gradient(135deg, rgba(26, 26, 46, 0.04) 0%, rgba(37, 99, 235, 0.08) 100%);
            border: 1px solid rgba(26, 26, 46, 0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
            transition: transform 0.3s ease;
        }
        .value-card:hover .value-icon-box {
            transform: scale(1.1);
        }
        .value-flaticon-img {
            width: 38px;
            height: 38px;
            object-fit: contain;
            filter: drop-shadow(0 3px 5px rgba(0, 0, 0, 0.08));
        }
        .value-badge-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 3px 8px;
            border-radius: 6px;
            margin-bottom: 10px;
            align-self: flex-start;
        }
        .value-title {
            font-size: 17px;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 8px;
            letter-spacing: -0.02em;
        }
        .value-desc {
            font-size: 13px;
            line-height: 1.6;
            color: var(--text-secondary);
            margin-bottom: 16px;
            flex-grow: 1;
        }
        .value-bullets {
            display: flex;
            flex-direction: column;
            gap: 6px;
            padding-top: 14px;
            border-top: 1px dashed var(--color-border, #E2E8F0);
            font-size: 12px;
            color: var(--text-muted);
            font-weight: 600;
        }
        .value-bullet-item {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .value-bullet-item svg {
            color: #10B981;
            flex-shrink: 0;
        }
        @media (max-width: 1024px) {
            .values-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 640px) {
            .values-grid {
                grid-template-columns: 1fr;
            }
        }
        </style>

        <div class="values-grid">
            <div class="value-card">
                <div class="value-top-accent"></div>
                <div class="value-icon-box">
                    <img src="<?= htmlspecialchars(asset('/assets/images/features/warranty.png')) ?>" alt="100% Official Warranty" class="value-flaticon-img" width="38" height="38" loading="lazy">
                </div>
                <span class="value-badge-pill" style="color: #2563EB; background: rgba(37, 99, 235, 0.08);">Certified Authentic</span>
                <h3 class="value-title">100% Official Warranty</h3>
                <p class="value-desc">
                    Sealed factory boxes with verifiable serial numbers. Direct support coverage through Apple, Sony, ASUS & official distributor channels.
                </p>
                <div class="value-bullets">
                    <span class="value-bullet-item">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        Serial Verifiable on Official Portal
                    </span>
                    <span class="value-bullet-item">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        30 Days Replacement Guarantee
                    </span>
                </div>
            </div>

            <div class="value-card">
                <div class="value-top-accent"></div>
                <div class="value-icon-box">
                    <img src="<?= htmlspecialchars(asset('/assets/images/features/delivery.png')) ?>" alt="Rapid Same-Day Delivery" class="value-flaticon-img" width="38" height="38" loading="lazy">
                </div>
                <span class="value-badge-pill" style="color: #D97706; background: rgba(245, 158, 11, 0.1);">6-Hour Express</span>
                <h3 class="value-title">Rapid Same-Day Delivery</h3>
                <p class="value-desc">
                    6-hour express dispatch within Dhaka metropolitan area. Real-time GPS tracking and careful tamper-evident handling nationwide.
                </p>
                <div class="value-bullets">
                    <span class="value-bullet-item">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        Live GPS Delivery Tracking
                    </span>
                    <span class="value-bullet-item">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        Tamper-Evident Security Seal
                    </span>
                </div>
            </div>

            <div class="value-card">
                <div class="value-top-accent"></div>
                <div class="value-icon-box">
                    <img src="<?= htmlspecialchars(asset('/assets/images/features/escrow.png')) ?>" alt="ZiniPay Escrow Checkout" class="value-flaticon-img" width="38" height="38" loading="lazy">
                </div>
                <span class="value-badge-pill" style="color: #059669; background: rgba(16, 185, 129, 0.1);">Zero Buyer Risk</span>
                <h3 class="value-title">ZiniPay Escrow Checkout</h3>
                <p class="value-desc">
                    Frictionless bKash, Nagad, Rocket, Visa & Mastercard checkout protected by automated bank-grade escrow security with zero fraud risk.
                </p>
                <div class="value-bullets">
                    <span class="value-bullet-item">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        Funds Released Post Inspection
                    </span>
                    <span class="value-bullet-item">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        Instant Automated Escrow Refund
                    </span>
                </div>
            </div>

            <div class="value-card">
                <div class="value-top-accent"></div>
                <div class="value-icon-box">
                    <img src="<?= htmlspecialchars(asset('/assets/images/features/support.png')) ?>" alt="Dedicated Tech Support" class="value-flaticon-img" width="38" height="38" loading="lazy">
                </div>
                <span class="value-badge-pill" style="color: #7C3AED; background: rgba(139, 92, 246, 0.1);">Level-3 Techs</span>
                <h3 class="value-title">Dedicated Tech Support</h3>
                <p class="value-desc">
                    Direct hardware diagnostics, BIOS optimization & post-purchase support by experienced system architects 7 days a week.
                </p>
                <div class="value-bullets">
                    <span class="value-bullet-item">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        7 Days Dedicated WhatsApp Hotline
                    </span>
                    <span class="value-bullet-item">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        Remote BIOS Tuning & Diagnostics
                    </span>
                </div>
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
        <div class="section-head animate-reveal">
            <div class="section-badge"><?= htmlspecialchars($reviewsSec['content_data']['badge_text'] ?? 'Verified Feedback') ?></div>
            <h2 class="section-title"><?= htmlspecialchars($reviewsSec['title'] ?? 'What Flagship Owners Say') ?></h2>
            <p class="section-subtitle">
                <?= htmlspecialchars($reviewsSec['subtitle'] ?? 'Real experiences from developers, digital creators, and studio producers across Bangladesh.') ?>
            </p>
            <div style="margin-top: 14px; display: inline-flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 600; color: var(--text-secondary); background: rgba(26, 26, 46, 0.04); padding: 6px 16px; border-radius: var(--radius-pill); border: 1px solid var(--color-border);">
                <span style="color: #F59E0B; letter-spacing: 1px;">★★★★★</span>
                <span style="color: var(--text-primary); font-weight: 700;">4.95 / 5.0</span>
                <span>•</span>
                <span>1,240+ Verified Buyers Across Bangladesh</span>
            </div>
        </div>

        <style>
        .reviews-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 22px;
        }
        .review-card {
            background: #FFFFFF;
            border: 1px solid var(--color-border, #E2E8F0);
            border-radius: var(--radius-lg, 16px);
            padding: 26px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.03);
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s ease, border-color 0.3s ease;
        }
        .review-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 16px 36px rgba(0, 0, 0, 0.08);
            border-color: rgba(26, 26, 46, 0.25);
        }
        .review-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }
        .review-stars {
            color: #F59E0B;
            letter-spacing: 2px;
            font-size: 14px;
        }
        .review-product-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            font-weight: 600;
            background: rgba(26, 26, 46, 0.04);
            border: 1px solid var(--color-border, #E2E8F0);
            padding: 3px 10px;
            border-radius: var(--radius-pill);
            color: var(--text-secondary);
            margin-bottom: 14px;
            align-self: flex-start;
        }
        .review-product-icon {
            width: 15px;
            height: 15px;
            object-fit: contain;
        }
        .review-title {
            font-size: 15.5px;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 8px;
            line-height: 1.35;
            letter-spacing: -0.01em;
        }
        .review-comment {
            font-size: 13px;
            color: var(--text-secondary);
            line-height: 1.65;
            margin-bottom: 20px;
            flex-grow: 1;
            font-style: italic;
        }
        .review-author {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-top: 16px;
            border-top: 1px solid var(--color-border, #E2E8F0);
        }
        .review-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            overflow: hidden;
            flex-shrink: 0;
            border: 2px solid #FFFFFF;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            background: rgba(26, 26, 46, 0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: var(--accent-primary);
        }
        .review-avatar-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        </style>

        <div class="reviews-grid">
            <?php if (!empty($reviews)): ?>
                <?php 
                    $avatarMap = [
                        'Tanvir Ahmed' => '/assets/images/reviews/tanvir.jpg',
                        'Dr. Nusrat Jahan' => '/assets/images/reviews/nusrat.jpg',
                        'Fahim Rahman' => '/assets/images/reviews/fahim.jpg',
                        'Shakil Mahmud' => '/assets/images/reviews/shakil.jpg',
                    ];
                    $sampleAvatars = [
                        '/assets/images/reviews/tanvir.jpg',
                        '/assets/images/reviews/nusrat.jpg',
                        '/assets/images/reviews/fahim.jpg',
                        '/assets/images/reviews/shakil.jpg',
                    ];
                    $categoryIconMap = [
                        'laptop' => '/assets/images/categories/laptop.png',
                        'macbook' => '/assets/images/categories/laptop.png',
                        'sony' => '/assets/images/categories/ear-buds.png',
                        'wh-1000' => '/assets/images/categories/ear-buds.png',
                        'audio' => '/assets/images/categories/ear-buds.png',
                        'headphones' => '/assets/images/categories/ear-buds.png',
                        'rog' => '/assets/images/categories/gaming.png',
                        'zephyrus' => '/assets/images/categories/gaming.png',
                        'gaming' => '/assets/images/categories/gaming.png',
                        'keychron' => '/assets/images/categories/keyboard.png',
                        'keyboard' => '/assets/images/categories/keyboard.png',
                    ];
                ?>
                <?php foreach ($reviews as $idx => $rev): ?>
                    <?php
                        $cName = $rev->customer_name ?? 'Customer';
                        $avatarImg = $avatarMap[$cName] ?? $sampleAvatars[$idx % count($sampleAvatars)];
                        $prodLower = strtolower(($rev->product_name ?? '') . ' ' . ($rev->title ?? ''));
                        $iconPath = '/assets/images/categories/laptop.png';
                        foreach ($categoryIconMap as $key => $p) {
                            if (str_contains($prodLower, $key)) {
                                $iconPath = $p;
                                break;
                            }
                        }
                    ?>
                    <div class="review-card">
                        <div>
                            <div class="review-header">
                                <div class="review-stars">★★★★★</div>
                                <span class="badge badge-success" style="font-size: 11px;">✓ Verified Buyer</span>
                            </div>
                            <div class="review-product-tag">
                                <img src="<?= htmlspecialchars(asset($iconPath)) ?>" alt="Hardware" class="review-product-icon">
                                <span><?= \App\Core\View::e($rev->product_name ?? 'Flagship Hardware') ?></span>
                            </div>
                            <h4 class="review-title"><?= \App\Core\View::e($rev->title) ?></h4>
                            <p class="review-comment">
                                "<?= \App\Core\View::e($rev->comment) ?>"
                            </p>
                        </div>
                        <div class="review-author">
                            <div class="review-avatar">
                                <img src="<?= htmlspecialchars(asset($avatarImg)) ?>" alt="<?= \App\Core\View::e($cName) ?>" class="review-avatar-img" width="42" height="42" loading="lazy" onerror="this.style.display='none'; this.parentElement.innerText='<?= strtoupper(substr($cName, 0, 1)) ?>';">
                            </div>
                            <div>
                                <div style="font-size: 13.5px; font-weight: 700; color: var(--text-primary);">
                                    <?= \App\Core\View::e($rev->customer_name) ?>
                                </div>
                                <div style="font-size: 11px; color: var(--text-muted);">
                                    Verified Hardware Owner • Dhaka
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Default Realistic Verified Reviews -->
                <div class="review-card">
                    <div>
                        <div class="review-header">
                            <div class="review-stars">★★★★★</div>
                            <span class="badge badge-success" style="font-size: 11px;">✓ Verified Buyer</span>
                        </div>
                        <div class="review-product-tag">
                            <img src="<?= htmlspecialchars(asset('/assets/images/categories/laptop.png')) ?>" alt="Laptop" class="review-product-icon">
                            <span>MacBook Pro M3 Max • 64GB</span>
                        </div>
                        <h4 class="review-title">Absolute Monster for 3D & Flutter Dev</h4>
                        <p class="review-comment">
                            "Received the sealed MacBook Pro unit within 4 hours in Dhanmondi. Apple warranty verified on Apple Support site instantly. Unreal battery life and thermal stability."
                        </p>
                    </div>
                    <div class="review-author">
                        <div class="review-avatar">
                            <img src="<?= htmlspecialchars(asset('/assets/images/reviews/tanvir.jpg')) ?>" alt="Tanvir Ahmed" class="review-avatar-img" width="42" height="42" loading="lazy">
                        </div>
                        <div>
                            <div style="font-size: 13.5px; font-weight: 700; color: var(--text-primary);">Tanvir Ahmed</div>
                            <div style="font-size: 11px; color: var(--text-muted);">Senior Flutter Architect, Dhanmondi</div>
                        </div>
                    </div>
                </div>

                <div class="review-card">
                    <div>
                        <div class="review-header">
                            <div class="review-stars">★★★★★</div>
                            <span class="badge badge-success" style="font-size: 11px;">✓ Verified Buyer</span>
                        </div>
                        <div class="review-product-tag">
                            <img src="<?= htmlspecialchars(asset('/assets/images/categories/ear-buds.png')) ?>" alt="Audio" class="review-product-icon">
                            <span>Sony WH-1000XM5 ANC</span>
                        </div>
                        <h4 class="review-title">Silence in the middle of Dhaka traffic</h4>
                        <p class="review-comment">
                            "The Sony WH-1000XM5 noise cancellation is magical. ZiniPay bKash checkout was smooth with instant SMS confirmation. Genuine distributor unit."
                        </p>
                    </div>
                    <div class="review-author">
                        <div class="review-avatar">
                            <img src="<?= htmlspecialchars(asset('/assets/images/reviews/nusrat.jpg')) ?>" alt="Dr. Nusrat Jahan" class="review-avatar-img" width="42" height="42" loading="lazy">
                        </div>
                        <div>
                            <div style="font-size: 13.5px; font-weight: 700; color: var(--text-primary);">Dr. Nusrat Jahan</div>
                            <div style="font-size: 11px; color: var(--text-muted);">Consultant Radiologist, Uttara</div>
                        </div>
                    </div>
                </div>

                <div class="review-card">
                    <div>
                        <div class="review-header">
                            <div class="review-stars">★★★★★</div>
                            <span class="badge badge-success" style="font-size: 11px;">✓ Verified Buyer</span>
                        </div>
                        <div class="review-product-tag">
                            <img src="<?= htmlspecialchars(asset('/assets/images/categories/gaming.png')) ?>" alt="Gaming" class="review-product-icon">
                            <span>ROG Zephyrus G16 RTX 4080</span>
                        </div>
                        <h4 class="review-title">OLED 240Hz is mind-blowing</h4>
                        <p class="review-comment">
                            "Black levels are true pitch black and gaming at 1440p ultra hits maximum frames without throttling. Best tech purchase of 2026."
                        </p>
                    </div>
                    <div class="review-author">
                        <div class="review-avatar">
                            <img src="<?= htmlspecialchars(asset('/assets/images/reviews/fahim.jpg')) ?>" alt="Fahim Rahman" class="review-avatar-img" width="42" height="42" loading="lazy">
                        </div>
                        <div>
                            <div style="font-size: 13.5px; font-weight: 700; color: var(--text-primary);">Fahim Rahman</div>
                            <div style="font-size: 11px; color: var(--text-muted);">Lead Game Developer, Banani</div>
                        </div>
                    </div>
                </div>

                <div class="review-card">
                    <div>
                        <div class="review-header">
                            <div class="review-stars">★★★★★</div>
                            <span class="badge badge-success" style="font-size: 11px;">✓ Verified Buyer</span>
                        </div>
                        <div class="review-product-tag">
                            <img src="<?= htmlspecialchars(asset('/assets/images/categories/keyboard.png')) ?>" alt="Keyboard" class="review-product-icon">
                            <span>Keychron Q1 Pro Wireless</span>
                        </div>
                        <h4 class="review-title">The acoustic thock is perfection</h4>
                        <p class="review-comment">
                            "Double-gasket aluminum body feels indestructible. VIA keymapping on macOS worked right out of the box. Super fast dispatch."
                        </p>
                    </div>
                    <div class="review-author">
                        <div class="review-avatar">
                            <img src="<?= htmlspecialchars(asset('/assets/images/reviews/shakil.jpg')) ?>" alt="Shakil Mahmud" class="review-avatar-img" width="42" height="42" loading="lazy">
                        </div>
                        <div>
                            <div style="font-size: 13.5px; font-weight: 700; color: var(--text-primary);">Shakil Mahmud</div>
                            <div style="font-size: 11px; color: var(--text-muted);">Sound Engineer, Gulshan</div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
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
