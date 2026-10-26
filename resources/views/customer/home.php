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
    foreach ($banners as $b) {
        $pos = $b['position'] ?? '';
        if ($pos === 'homepage_hero' || $pos === 'homepage' || empty($pos)) {
            $heroSlides[] = $b;
        }
    }

    usort($heroSlides, fn($a, $b) => ($a['sort_order'] ?? 0) <=> ($b['sort_order'] ?? 0));
    $heroSlides = array_slice($heroSlides, 0, 3);

    // Zero fake banner injection: When DB is empty, $heroSlides stays empty.
?>

<!-- FULL-WIDTH BRAND HERO SHOWCASE STYLES (WITH FULL-WIDTH HERO BG IMAGES) -->
<style>
.ubuyee-hero-section {
    width: 100%;
    position: relative;
    overflow: hidden;
    padding: 56px 0 48px;
    background: transparent;
    border: none !important;
    display: flex;
    align-items: center;
    min-height: 597px;
}
@media (min-width: 1400px) {
    .ubuyee-hero-section {
        min-height: 597px;
        padding: 58px 0 50px;
    }
}
@media (max-width: 992px) {
    .ubuyee-hero-section {
        min-height: 520px;
        padding: 54px 0 44px;
    }
}
@media (max-width: 768px) {
    .ubuyee-hero-section {
        min-height: 480px;
        padding: 42px 0 36px;
    }
}
@media (max-width: 480px) {
    .ubuyee-hero-section {
        min-height: 460px;
        padding: 36px 0 32px;
    }
}

/* Full-Width Background Slider Layer - Spanning 100% monitor width */
.ubuyee-hero-bg-container {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    overflow: hidden;
    z-index: 1;
    pointer-events: none;
}
.ubuyee-hero-bg-slide {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.6s ease;
}
.ubuyee-hero-bg-slide.active {
    opacity: 1 !important;
    visibility: visible !important;
}
.ubuyee-hero-bg-slide picture {
    display: block;
    width: 100%;
    height: 100%;
    position: absolute;
    inset: 0;
}
.ubuyee-hero-bg-img {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
    object-position: center right !important;
    display: block !important;
    opacity: 1 !important;
}

/* Dots Navigation for multi-slide background */
.ubuyee-hero-dots-bar {
    position: absolute;
    bottom: 24px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    align-items: center;
    gap: 8px;
    z-index: 10;
    pointer-events: auto;
}
.ubuyee-hero-dot {
    width: 10px;
    height: 10px;
    border-radius: 9999px;
    background: rgba(15, 23, 42, 0.25);
    border: 1.5px solid rgba(255, 255, 255, 0.85);
    cursor: pointer;
    transition: all 0.3s ease;
    padding: 0;
}
.ubuyee-hero-dot.active {
    width: 28px;
    background: #F97316;
    border-color: #F97316;
    box-shadow: 0 0 10px rgba(249, 115, 22, 0.5);
}

/* Foreground Content */
.ubuyee-hero-wrapper {
    width: 100%;
    position: relative;
    z-index: 3;
}
.ubuyee-hero-content {
    max-width: 650px;
}
.ubuyee-hero-eyebrow {
    display: inline-block;
    font-size: 13px;
    font-weight: 700;
    color: #0F172A;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    margin-bottom: 14px;
    font-family: 'Inter', -apple-system, sans-serif;
}
[data-theme="dark"] .ubuyee-hero-eyebrow {
    color: #F8FAFC;
}
.ubuyee-hero-title {
    font-size: clamp(28px, 5.2vw, 58px);
    font-weight: 800;
    color: #0F172A;
    line-height: 1.14;
    letter-spacing: -0.025em;
    margin: 0 0 16px 0;
    font-family: 'Manrope', 'Inter', -apple-system, sans-serif;
    word-break: break-word;
}
[data-theme="dark"] .ubuyee-hero-title {
    color: #FFFFFF;
}
.ubuyee-hero-title .highlight-orange {
    color: #F97316;
}
.ubuyee-hero-desc {
    font-size: 16px;
    line-height: 1.6;
    color: #475569;
    margin: 0 0 32px 0;
    font-weight: 450;
    font-family: 'Inter', -apple-system, sans-serif;
}
[data-theme="dark"] .ubuyee-hero-desc {
    color: #94A3B8;
}
.ubuyee-hero-actions {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 40px;
    flex-wrap: wrap;
}
.ubuyee-btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #F97316;
    color: #FFFFFF !important;
    font-size: 15px;
    font-weight: 700;
    padding: 13px 30px;
    border-radius: 9999px;
    text-decoration: none;
    box-shadow: 0 4px 16px rgba(249, 115, 22, 0.35);
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}
.ubuyee-btn-primary:hover {
    background: #EA580C;
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(249, 115, 22, 0.45);
    color: #FFFFFF !important;
}
.ubuyee-btn-secondary {
    display: inline-flex;
    align-items: center;
    background: #FFFFFF;
    color: #0F172A !important;
    font-size: 15px;
    font-weight: 700;
    padding: 13px 32px;
    border-radius: 9999px;
    border: 1px solid #E2E8F0;
    text-decoration: none;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}
.ubuyee-btn-secondary:hover {
    background: #F8FAFC;
    border-color: #CBD5E1;
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
    color: #0F172A !important;
}

/* Trust Value Badges Row (Desktop View Inside Hero Content - "Ager moto") */
.ubuyee-trust-row {
    display: inline-flex;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
    position: relative;
    z-index: 5;
    margin-top: 8px;
}
.ubuyee-trust-item {
    display: flex;
    align-items: center;
    gap: 10px;
}
.ubuyee-trust-icon-box {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #FFFFFF;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
    border: 1px solid rgba(226, 232, 240, 0.9);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #0F172A;
    flex-shrink: 0;
}
.ubuyee-trust-text {
    display: flex;
    flex-direction: column;
    line-height: 1.25;
}
.ubuyee-trust-title {
    font-size: 13.5px;
    font-weight: 700;
    color: #0F172A;
    margin: 0;
}
[data-theme="dark"] .ubuyee-trust-title {
    color: #F1F5F9;
}
.ubuyee-trust-sub {
    font-size: 11.5px;
    color: #64748B;
    margin: 2px 0 0 0;
}
[data-theme="dark"] .ubuyee-trust-sub {
    color: #94A3B8;
}
.ubuyee-trust-divider {
    width: 1px;
    height: 28px;
    background: #E2E8F0;
}

/* Standalone Trust Bar Section: Hidden on PC/Desktop because trust badges are inside hero */
.ubuyee-trust-bar-section {
    display: none;
    position: relative;
    z-index: 10;
    margin-top: 14px;
    margin-bottom: 24px;
}

/* Responsive Hero Media Queries */
@media (max-width: 768px) {
    main#main-content,
    .home-page-container {
        margin-top: 0 !important;
        padding-top: 0 !important;
    }
    .ubuyee-site-header {
        margin-bottom: 0 !important;
        border-bottom: 1px solid #EEF2F6 !important;
    }
    /* Hero section: takes exact 100% mobile screen width, and height auto-adjusts strictly to image aspect ratio */
    .ubuyee-hero-section {
        margin-top: 0 !important;
        padding: clamp(14px, 3.8vw, 20px) 0 clamp(8px, 2vw, 12px) !important;
        width: 100% !important;
        max-width: 100vw !important;
        /* Width = 100vw (e.g. 412px on 412px mobile). Height auto-adjusts dynamically to actual image ratio */
        height: calc(100vw * var(--hero-mob-ratio, 1.449275)) !important;
        min-height: calc(100vw * var(--hero-mob-ratio, 1.449275)) !important;
        display: flex !important;
        flex-direction: column !important;
        justify-content: space-between !important;
        background: #FFFFFF !important;
        position: relative !important;
        overflow: hidden !important;
        box-sizing: border-box !important;
    }
    [data-theme="dark"] .ubuyee-hero-section {
        background: #0F172A !important;
    }
    .ubuyee-hero-section > .container {
        width: 100% !important;
        max-width: 100% !important;
        padding-left: clamp(14px, 4.5vw, 22px) !important;
        padding-right: clamp(14px, 4.5vw, 22px) !important;
        height: 100% !important;
        display: flex !important;
        flex-direction: column !important;
        flex: 1 !important;
        box-sizing: border-box !important;
    }
    .ubuyee-hero-wrapper {
        width: 100% !important;
        position: relative !important;
        z-index: 5 !important;
        height: 100% !important;
        display: flex !important;
        flex-direction: column !important;
        flex: 1 !important;
    }
    .ubuyee-hero-content {
        max-width: 100% !important;
        display: flex !important;
        flex-direction: column !important;
        justify-content: space-between !important;
        align-items: flex-start !important;
        height: 100% !important;
        flex: 1 !important;
    }
    .ubuyee-hero-text-block {
        display: flex !important;
        flex-direction: column !important;
        align-items: flex-start !important;
        width: 100% !important;
        margin-top: clamp(16px, 4.8vw, 28px) !important;
    }
    /* Auto-adjusting hero typography & elements based on mobile width */
    .ubuyee-hero-eyebrow {
        font-size: clamp(10px, 2.7vw, 11.5px) !important;
        letter-spacing: 0.08em !important;
        font-weight: 800 !important;
        color: #0F172A !important;
        margin-bottom: clamp(10px, 2.8vw, 14px) !important;
        text-transform: uppercase !important;
    }
    .ubuyee-hero-title {
        font-size: clamp(23px, 6.4vw, 29px) !important;
        line-height: 1.2 !important;
        letter-spacing: -0.025em !important;
        margin-bottom: clamp(12px, 3.4vw, 18px) !important;
        color: #0F172A !important;
        font-weight: 900 !important;
    }
    .ubuyee-hero-title .highlight-orange {
        color: #F97316 !important;
    }
    .ubuyee-hero-desc {
        font-size: clamp(12px, 3.2vw, 13.5px) !important;
        line-height: 1.5 !important;
        color: #64748B !important;
        margin-bottom: clamp(18px, 4.8vw, 26px) !important;
        max-width: clamp(260px, 75vw, 320px) !important;
    }
    .ubuyee-hero-actions {
        display: flex !important;
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: clamp(12px, 3.2vw, 16px) !important;
        margin-top: 4px !important;
        margin-bottom: clamp(18px, 4.5vw, 26px) !important;
        width: auto !important;
    }
    .ubuyee-btn-primary {
        display: inline-flex !important;
        width: auto !important;
        max-width: fit-content !important;
        padding: clamp(9px, 2.4vw, 11px) clamp(22px, 5.5vw, 30px) !important;
        font-size: clamp(12.5px, 3.2vw, 14px) !important;
        font-weight: 700 !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 6px !important;
        border-radius: 9999px !important;
        box-sizing: border-box !important;
        background: #F97316 !important;
        color: #FFFFFF !important;
        box-shadow: 0 4px 14px rgba(249, 115, 22, 0.35) !important;
        border: none !important;
    }
    .ubuyee-btn-secondary {
        display: inline-flex !important;
        width: auto !important;
        max-width: fit-content !important;
        padding: clamp(9px, 2.4vw, 11px) clamp(22px, 5.5vw, 30px) !important;
        font-size: clamp(12.5px, 3.2vw, 14px) !important;
        font-weight: 700 !important;
        align-items: center !important;
        justify-content: center !important;
        border-radius: 9999px !important;
        box-sizing: border-box !important;
        background: #FFFFFF !important;
        color: #0F172A !important;
        border: 1px solid rgba(0, 0, 0, 0.1) !important;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04) !important;
    }
    /* Trust Value Badges Row on Mobile: Seamless & transparent like desktop view, no capsule background */
    .ubuyee-trust-row {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        width: 100% !important;
        margin-top: auto !important;
        margin-bottom: clamp(10px, 2.5vw, 14px) !important;
        padding: 0 !important;
        background: transparent !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        border: none !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        gap: clamp(4px, 1.5vw, 8px) !important;
        box-sizing: border-box !important;
        position: relative !important;
        z-index: 6 !important;
    }
    [data-theme="dark"] .ubuyee-trust-row {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
    }
    .ubuyee-trust-item {
        display: flex !important;
        align-items: center !important;
        gap: clamp(4px, 1.2vw, 6px) !important;
        flex: 1 !important;
        min-width: 0 !important;
    }
    .ubuyee-trust-icon-box {
        width: clamp(26px, 6.8vw, 32px) !important;
        height: clamp(26px, 6.8vw, 32px) !important;
        min-width: clamp(26px, 6.8vw, 32px) !important;
        border-radius: 50% !important;
        background: #FFFFFF !important;
        border: 1px solid rgba(226, 232, 240, 0.9) !important;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05) !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        color: #0F172A !important;
        flex-shrink: 0 !important;
    }
    [data-theme="dark"] .ubuyee-trust-icon-box {
        background: #1E293B !important;
        border-color: rgba(255, 255, 255, 0.12) !important;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25) !important;
        color: #F8FAFC !important;
    }
    .ubuyee-trust-icon-box svg {
        width: clamp(13px, 3.4vw, 16px) !important;
        height: clamp(13px, 3.4vw, 16px) !important;
    }
    .ubuyee-trust-text {
        display: flex !important;
        flex-direction: column !important;
        min-width: 0 !important;
        overflow: hidden !important;
    }
    .ubuyee-trust-title {
        font-size: clamp(9px, 2.5vw, 10.5px) !important;
        font-weight: 700 !important;
        color: #0F172A !important;
        line-height: 1.2 !important;
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
    }
    [data-theme="dark"] .ubuyee-trust-title {
        color: #F8FAFC !important;
    }
    .ubuyee-trust-sub {
        font-size: clamp(8px, 2.1vw, 9px) !important;
        color: #64748B !important;
        line-height: 1.2 !important;
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
    }
    [data-theme="dark"] .ubuyee-trust-sub {
        color: #94A3B8 !important;
    }
    .ubuyee-trust-divider {
        display: none !important;
    }
    /* On mobile: hide separate trust bar section outside hero */
    .ubuyee-trust-bar-section {
        display: none !important;
    }
    /* Hero background: spans 100% full screen width, edge-to-edge, touching navbar with 0 gap */
    .ubuyee-hero-bg-container {
        position: absolute !important;
        inset: 0 !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        bottom: 0 !important;
        width: 100% !important;
        height: 100% !important;
        overflow: hidden !important;
        z-index: 1 !important;
        pointer-events: none !important;
        padding: 0 !important;
        margin: 0 !important;
        display: block !important;
    }
    .ubuyee-hero-bg-slide {
        position: absolute !important;
        inset: 0 !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        bottom: 0 !important;
        width: 100% !important;
        height: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
        overflow: hidden !important;
        display: block !important;
    }
    .ubuyee-hero-bg-slide picture {
        display: block !important;
        width: 100% !important;
        height: 100% !important;
        position: absolute !important;
        inset: 0 !important;
    }
    .ubuyee-hero-bg-img {
        width: 100% !important;
        height: 100% !important;
        position: absolute !important;
        inset: 0 !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        bottom: 0 !important;
        object-fit: fill !important;
        object-position: center bottom !important;
        display: block !important;
        opacity: 1 !important;
        margin: 0 !important;
        max-width: 100% !important;
        max-height: 100% !important;
        transform: none !important;
    }
    .ubuyee-hero-bg-container::after {
        display: none !important;
    }
    .ubuyee-hero-dots-bar {
        position: absolute !important;
        bottom: 4px !important;
        left: 50% !important;
        transform: translateX(-50%) !important;
        display: flex !important;
        align-items: center !important;
        gap: 6px !important;
        z-index: 10 !important;
        pointer-events: auto !important;
        background: transparent !important;
        padding: 0 !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        border: none !important;
    }
    .ubuyee-hero-dot {
        height: 6px !important;
        border-radius: 9999px !important;
        background: #CBD5E1 !important;
        border: none !important;
        padding: 0 !important;
        transition: all 0.3s ease !important;
    }
    .ubuyee-hero-dot.active {
        width: 22px !important;
        background: #F97316 !important;
    }
    .ubuyee-hero-dot:not(.active) {
        width: 6px !important;
    }
    [data-theme="dark"] .ubuyee-hero-dots-bar {
        background: transparent !important;
    }
}

@media (max-width: 480px) {
    .ubuyee-hero-actions {
        gap: 7px !important;
        margin-bottom: clamp(12px, 3vw, 16px) !important;
    }
    .ubuyee-btn-primary,
    .ubuyee-btn-secondary {
        padding: 8px 22px !important;
        font-size: 13px !important;
    }
    .ubuyee-trust-row {
        padding: 6px 8px !important;
        gap: 4px !important;
    }
}

/* -------------------------------------------------------------
   STORE TRUST HIGHLIGHTS BAR (IMMEDIATELY AFTER HERO)
   Matching customer screenshot: 3 items with dividers & circular icon badges
------------------------------------------------------------- */
.ubuyee-trust-bar-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 16px;
    box-shadow: 0 10px 30px -5px rgba(15, 23, 42, 0.06), 0 2px 6px -1px rgba(15, 23, 42, 0.03);
    padding: 18px 28px;
    display: flex;
    align-items: center;
    justify-content: space-around;
    gap: 16px;
}
.ubuyee-trust-bar-item {
    display: flex;
    align-items: center;
    gap: 14px;
    flex: 1;
    justify-content: center;
}
.ubuyee-trust-bar-icon-box {
    width: 46px;
    height: 46px;
    min-width: 46px;
    border-radius: 50%;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #0F172A;
    flex-shrink: 0;
}
.ubuyee-trust-bar-text {
    display: flex;
    flex-direction: column;
    line-height: 1.25;
}
.ubuyee-trust-bar-title {
    font-size: 14.5px;
    font-weight: 700;
    color: #0F172A;
    letter-spacing: -0.01em;
}
.ubuyee-trust-bar-sub {
    font-size: 12.5px;
    color: #64748B;
    font-weight: 500;
    margin-top: 2px;
}
.ubuyee-trust-bar-divider {
    width: 1px;
    height: 38px;
    background: #E2E8F0;
    flex-shrink: 0;
}

[data-theme="dark"] .ubuyee-trust-bar-card {
    background: #1E293B;
    border-color: #334155;
    box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.4);
}
[data-theme="dark"] .ubuyee-trust-bar-icon-box {
    background: #0F172A;
    border-color: #334155;
    color: #F8FAFC;
}
[data-theme="dark"] .ubuyee-trust-bar-title {
    color: #F8FAFC;
}
[data-theme="dark"] .ubuyee-trust-bar-sub {
    color: #94A3B8;
}
[data-theme="dark"] .ubuyee-trust-bar-divider {
    background: #334155;
}

@media (max-width: 768px) {
    .ubuyee-trust-bar-section {
        margin-top: 14px;
        margin-bottom: 22px;
    }
    .ubuyee-trust-bar-card {
        padding: 12px 10px;
        border-radius: 14px;
        gap: 6px;
        justify-content: space-between;
    }
    .ubuyee-trust-bar-item {
        gap: 8px;
        flex: 1;
        justify-content: center;
    }
    .ubuyee-trust-bar-icon-box {
        width: 36px;
        height: 36px;
        min-width: 36px;
    }
    .ubuyee-trust-bar-icon-box svg {
        width: 18px;
        height: 18px;
    }
    .ubuyee-trust-bar-title {
        font-size: 11.5px;
        font-weight: 700;
        white-space: nowrap;
    }
    .ubuyee-trust-bar-sub {
        font-size: 9.5px;
        white-space: nowrap;
    }
    .ubuyee-trust-bar-divider {
        height: 28px;
    }
}

@media (max-width: 480px) {
    .ubuyee-trust-bar-section {
        margin-top: 10px;
        margin-bottom: 18px;
    }
    .ubuyee-trust-bar-card {
        padding: 10px 6px;
        gap: 4px;
    }
    .ubuyee-trust-bar-item {
        gap: 6px;
    }
    .ubuyee-trust-bar-icon-box {
        width: 30px;
        height: 30px;
        min-width: 30px;
    }
    .ubuyee-trust-bar-icon-box svg {
        width: 15px;
        height: 15px;
    }
    .ubuyee-trust-bar-title {
        font-size: 10.5px;
    }
    .ubuyee-trust-bar-sub {
        font-size: 8.5px;
    }
    .ubuyee-trust-bar-divider {
        height: 24px;
    }
}
</style>

<style>
/* -------------------------------------------------------------
   Homepage Part-by-Part Section Skeleton Loading System
------------------------------------------------------------- */
.home-page-container {
    position: relative;
    width: 100%;
    overflow-x: hidden;
}

.section-skeleton-overlay {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    background: #FFFFFF;
    z-index: 25;
    pointer-events: none;
    transition: opacity 0.35s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.35s ease;
    overflow: hidden;
    padding: 72px 0;
    box-sizing: border-box;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.section-skeleton-overlay.surface-bg {
    background: #F8FAFC;
    padding: 60px 0;
}

.section-skeleton-overlay.hero-bg {
    background: #FAFAFA;
    padding: 56px 0 48px;
}

.section-skeleton-overlay.flash-bg {
    background: #0B0F19;
    padding: 44px 0 40px;
}

.section-skeleton-overlay.is-hidden {
    opacity: 0 !important;
    visibility: hidden !important;
}

/* Shimmer Animation */
.skeleton-shimmer {
    background: linear-gradient(90deg, #F1F5F9 0%, #E2E8F0 50%, #F1F5F9 100%);
    background-size: 200% 100%;
    animation: secSkeletonShimmer 1.5s infinite linear;
}

.flash-bg .skeleton-shimmer {
    background: linear-gradient(90deg, #1E293B 0%, #334155 50%, #1E293B 100%);
    background-size: 200% 100%;
}

@keyframes secSkeletonShimmer {
    0% { background-position: 200% 0; }
    100% { background-position: -200% 0; }
}

/* Center Section Header Skeleton */
.sk-sec-head-center {
    text-align: center;
    margin-bottom: 40px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
}
.sk-badge-center { width: 140px; height: 20px; border-radius: 9999px; }
.sk-title-center { width: 320px; height: 34px; border-radius: 8px; }
.sk-subtitle-center { width: 440px; height: 18px; border-radius: 6px; }

/* 1. Shop by Category Grid Skeletons */
.sk-category-grid {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    gap: 16px;
}
@media (max-width: 1023px) {
    .sk-category-grid { grid-template-columns: repeat(3, 1fr); gap: 14px; }
}
@media (max-width: 640px) {
    .sk-category-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; }
}
.sk-category-card {
    background: #FFFFFF;
    border: 1px solid #EDF2F7;
    border-radius: 18px;
    padding: 28px 16px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
}
.sk-cat-icon { width: 58px; height: 58px; border-radius: 50%; }
.sk-cat-name { width: 75%; height: 16px; border-radius: 6px; }
.sk-cat-count { width: 50%; height: 12px; border-radius: 4px; }

/* 2. Hero Section Skeletons */
.sk-hero-wrap {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 48px;
    align-items: center;
}
@media (max-width: 991px) {
    .sk-hero-wrap { grid-template-columns: 1fr; }
    .sk-hero-card-col { display: none; }
}
.sk-hero-col { display: flex; flex-direction: column; gap: 16px; }
.sk-hero-eyebrow { width: 150px; height: 22px; border-radius: 9999px; }
.sk-hero-title-l1 { width: 90%; height: 46px; border-radius: 8px; }
.sk-hero-title-l2 { width: 70%; height: 46px; border-radius: 8px; }
.sk-hero-desc-l { width: 85%; height: 20px; border-radius: 6px; }
.sk-hero-btns { display: flex; gap: 14px; margin-top: 6px; }
.sk-hero-btn { width: 140px; height: 46px; border-radius: 12px; }
@media (max-width: 480px) {
    .sk-hero-btns { flex-direction: column; width: 100%; }
    .sk-hero-btn { width: 100%; }
}
.sk-hero-card-box { width: 100%; height: 360px; border-radius: 24px; }

/* 3. Featured Showcase Skeletons */
.sk-featured-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    align-items: center;
}
@media (max-width: 991px) {
    .sk-featured-grid { grid-template-columns: 1fr; }
}
@media (max-width: 640px) {
    .sk-feat-right { height: 220px; }
}
.sk-feat-left { display: flex; flex-direction: column; gap: 14px; }
.sk-feat-badge { width: 160px; height: 22px; border-radius: 9999px; }
.sk-feat-title { width: 85%; height: 38px; border-radius: 8px; }
.sk-feat-tagline { width: 75%; height: 18px; border-radius: 6px; }
.sk-feat-price { width: 180px; height: 32px; border-radius: 8px; }
.sk-feat-btn { width: 160px; height: 44px; border-radius: 12px; }
.sk-feat-right { width: 100%; height: 340px; border-radius: 20px; }

/* 4. Why-Us Skeletons */
.sk-whyus-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}
@media (max-width: 991px) {
    .sk-whyus-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 640px) {
    .sk-whyus-grid { grid-template-columns: 1fr; }
}
.sk-whyus-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
    padding: 16px;
}
.sk-whyus-icon { width: 54px; height: 54px; border-radius: 50%; }
.sk-whyus-title { width: 120px; height: 18px; border-radius: 6px; }
.sk-whyus-sub { width: 160px; height: 14px; border-radius: 4px; }

/* 5. Bestselling Categories Skeletons */
.sk-bestselling-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}
@media (max-width: 1024px) {
    .sk-bestselling-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 640px) {
    .sk-bestselling-grid { grid-template-columns: 1fr; }
}
.sk-bestselling-card {
    height: 120px;
    border-radius: 20px;
}

/* 6. Reviews Skeletons */
.sk-reviews-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
}
@media (max-width: 991px) {
    .sk-reviews-grid { grid-template-columns: 1fr; }
}
.sk-review-card {
    background: #FFFFFF;
    border: 1px solid #EDF2F7;
    border-radius: 20px;
    padding: 24px;
    display: flex;
    flex-direction: column;
    gap: 14px;
}
.sk-review-stars { width: 100px; height: 16px; border-radius: 4px; }
.sk-review-text-1 { width: 95%; height: 16px; border-radius: 4px; }
.sk-review-text-2 { width: 80%; height: 16px; border-radius: 4px; }
.sk-review-user { display: flex; align-items: center; gap: 12px; margin-top: 8px; }
.sk-review-avatar { width: 42px; height: 42px; border-radius: 50%; }
.sk-review-name { width: 110px; height: 16px; border-radius: 4px; }

/* 7. Brands Skeletons */
.sk-brands-grid {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    padding: 16px 0;
}
.sk-brand-pill {
    width: 120px;
    height: 36px;
    border-radius: 10px;
}

/* 8. Trust & Social Proof Banner Skeletons */
.sk-trust-banner {
    background: #FFFDF8;
    border: 1px solid #F6EBE2;
    border-radius: 22px;
    padding: 30px 42px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 4px 20px -2px rgba(255, 107, 0, 0.04);
}
.sk-trust-item {
    display: flex;
    align-items: center;
    gap: 16px;
    flex: 1;
    justify-content: center;
}
.sk-trust-icon {
    width: 58px;
    height: 58px;
    min-width: 58px;
    border-radius: 50%;
}
.sk-trust-text {
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.sk-trust-title {
    width: 85px;
    height: 22px;
    border-radius: 6px;
}
.sk-trust-desc {
    width: 110px;
    height: 14px;
    border-radius: 4px;
}
.sk-trust-divider {
    width: 1px;
    height: 48px;
    background: #EFE4D8;
    margin: 0 16px;
    flex-shrink: 0;
}
@media (max-width: 1024px) {
    .sk-trust-banner {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 24px 20px;
        padding: 24px 20px;
    }
    .sk-trust-divider {
        display: none;
    }
    .sk-trust-item {
        justify-content: flex-start;
    }
}
@media (max-width: 600px) {
    .sk-trust-banner {
        grid-template-columns: 1fr;
        gap: 18px;
        padding: 20px 16px;
    }
}
</style>

<div class="home-page-container">
<?php if (!empty($marqueeOffers)): ?>
<!-- DYNAMIC RUNNING MARQUEE TICKER (Right Above Banner Bento Showcase) -->
<style>
.offer-marquee-section {
    background: #0F172A; /* Nexora Midnight Slate */
    border-bottom: 1px solid rgba(37, 99, 235, 0.25);
    border-top: 1px solid rgba(255, 255, 255, 0.08);
    position: relative;
    overflow: hidden;
    height: 42px;
    display: flex;
    align-items: center;
    z-index: 10;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.12);
}
.offer-marquee-container {
    display: flex;
    align-items: center;
    width: 100%;
    position: relative;
    overflow: hidden;
}
.offer-marquee-pill {
    flex-shrink: 0;
    z-index: 4;
    background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); /* Authentic Nexora Sapphire Brand Gradient */
    color: #FFFFFF;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.06em;
    padding: 0 16px;
    height: 42px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-transform: uppercase;
    box-shadow: 4px 0 16px rgba(0, 0, 0, 0.35);
    border-right: 1px solid rgba(255, 255, 255, 0.15);
}
.offer-marquee-pill-dot {
    width: 7px;
    height: 7px;
    background: #38BDF8;
    border-radius: 50%;
    box-shadow: 0 0 8px #38BDF8;
    animation: liveOfferPulse 1.6s infinite ease-in-out;
}
@keyframes liveOfferPulse {
    0%, 100% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.6); opacity: 0.4; }
}
.offer-marquee-viewport {
    flex: 1;
    overflow: hidden;
    position: relative;
    white-space: nowrap;
    mask-image: linear-gradient(to right, transparent 0%, black 20px, black calc(100% - 20px), transparent 100%);
    -webkit-mask-image: linear-gradient(to right, transparent 0%, black 20px, black calc(100% - 20px), transparent 100%);
}
.offer-marquee-track {
    display: inline-flex;
    align-items: center;
    white-space: nowrap;
    will-change: transform;
    animation: marqueeRoll 85s linear infinite; /* Calm, comfortable, professional reading speed */
}
.offer-marquee-track:hover,
.offer-marquee-track.is-paused {
    animation-play-state: paused;
}
@keyframes marqueeRoll {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}
.offer-marquee-item {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 0 24px;
    font-size: 13px;
    color: #E2E8F0;
    text-decoration: none;
    letter-spacing: 0.01em;
}
.offer-item-tag {
    font-size: 10px;
    font-weight: 800;
    padding: 2.5px 8px;
    border-radius: 5px;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
.offer-item-tag.flash_sale {
    background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%);
    color: #FFFFFF;
    box-shadow: 0 2px 8px rgba(239, 68, 68, 0.35);
}
.offer-item-tag.promotion {
    background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
    color: #FFFFFF;
    box-shadow: 0 2px 8px rgba(37, 99, 235, 0.35);
}
.offer-item-tag.coupon {
    background: linear-gradient(135deg, #059669 0%, #047857 100%);
    color: #FFFFFF;
    box-shadow: 0 2px 8px rgba(5, 150, 105, 0.35);
}
.offer-item-title {
    font-weight: 600;
    color: #F8FAFC;
}
.offer-item-discount {
    font-weight: 800;
    color: #93C5FD;
    background: rgba(37, 99, 235, 0.2);
    padding: 2.5px 8px;
    border-radius: 6px;
    border: 1px solid rgba(96, 165, 250, 0.35);
    font-size: 12.5px;
}
.offer-coupon-copy-btn {
    background: rgba(16, 185, 129, 0.12);
    border: 1px dashed rgba(52, 211, 153, 0.55);
    color: #6EE7B7;
    font-size: 11px;
    font-weight: 700;
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    padding: 2.5px 9px;
    border-radius: 6px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: all 0.2s ease;
}
.offer-coupon-copy-btn:hover {
    background: #10B981;
    color: #FFFFFF;
    border-color: #10B981;
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(16, 185, 129, 0.35);
}
.offer-deal-link {
    color: #60A5FA;
    font-weight: 700;
    font-size: 11.5px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 2px 8px;
    border-radius: 6px;
    background: rgba(37, 99, 235, 0.12);
    border: 1px solid rgba(59, 130, 246, 0.25);
    transition: all 0.2s ease;
}
.offer-deal-link:hover {
    background: rgba(37, 99, 235, 0.25);
    color: #93C5FD;
    border-color: #60A5FA;
}
.offer-marquee-separator {
    color: rgba(148, 163, 184, 0.4);
    font-size: 10px;
    margin: 0 4px;
}
@media (max-width: 640px) {
    .offer-marquee-pill {
        padding: 0 10px;
        font-size: 10px;
        gap: 5px;
    }
    .offer-marquee-item {
        font-size: 12px;
        gap: 8px;
        padding: 0 16px;
    }
}
@media (max-width: 420px) {
    .offer-marquee-pill {
        padding: 0 8px;
        font-size: 9px;
        gap: 4px;
    }
    .offer-marquee-item {
        font-size: 11.5px;
        gap: 6px;
        padding: 0 12px;
    }
}
</style>

<div class="offer-marquee-section" aria-label="Live Special Offers Ticker">
    <div class="offer-marquee-container">
        <!-- Fixed Live Indicator Badge on Left -->
        <div class="offer-marquee-pill">
            <span class="offer-marquee-pill-dot"></span>
            <span>LIVE OFFERS</span>
        </div>

        <!-- Running Viewport -->
        <div class="offer-marquee-viewport">
            <div class="offer-marquee-track" id="offerMarqueeTrack">
                <?php
                    // Repeat elements enough to loop smoothly without causing excessive velocity
                    $baseCount = count($marqueeOffers);
                    $repeatsNeeded = $baseCount === 1 ? 4 : ($baseCount === 2 ? 3 : 2);
                ?>
                <?php for ($r = 0; $r < $repeatsNeeded * 2; $r++): ?>
                    <?php foreach ($marqueeOffers as $offer): ?>
                        <div class="offer-marquee-item">
                            <span class="offer-item-tag <?= htmlspecialchars((string) ($offer['type'] ?? 'promotion')) ?>">
                                <?= htmlspecialchars((string) ($offer['badge'] ?? '⚡ OFFER')) ?>
                            </span>
                            <span class="offer-item-title"><?= htmlspecialchars((string) ($offer['title'] ?? '')) ?></span>
                            <span class="offer-item-discount"><?= htmlspecialchars((string) ($offer['discount_text'] ?? '')) ?></span>

                            <?php if (!empty($offer['code'])): ?>
                                <button type="button" 
                                        class="offer-coupon-copy-btn" 
                                        onclick="window.copyMarqueeCode ? window.copyMarqueeCode('<?= htmlspecialchars((string) $offer['code']) ?>', this) : null"
                                        title="Click to copy coupon code">
                                    <span>CODE: <?= htmlspecialchars((string) $offer['code']) ?></span>
                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
                                </button>
                            <?php else: ?>
                                <a href="<?= htmlspecialchars((string) ($offer['link'] ?? '/deals')) ?>" class="offer-deal-link">
                                    <span>Shop Deal</span>
                                    <span>&rarr;</span>
                                </a>
                            <?php endif; ?>

                            <span class="offer-marquee-separator">✦</span>
                        </div>
                    <?php endforeach; ?>
                <?php endfor; ?>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    // 1. Click to copy coupon code with visual feedback & toast
    window.copyMarqueeCode = function(code, btn) {
        if (!code) return;
        navigator.clipboard.writeText(code).then(function() {
            var origText = btn.innerHTML;
            btn.innerHTML = '<span>✓ COPIED!</span>';
            btn.style.background = '#10B981';
            btn.style.color = '#FFFFFF';
            btn.style.borderColor = '#10B981';
            if (window.Toast) {
                window.Toast.success('Coupon code ' + code + ' copied to clipboard!');
            }
            setTimeout(function() {
                btn.innerHTML = origText;
                btn.style.background = '';
                btn.style.color = '';
                btn.style.borderColor = '';
            }, 2200);
        }).catch(function() {
            if (window.Toast) {
                window.Toast.info('Coupon code: ' + code);
            }
        });
    };

    // 2. Mobile touch pause/resume for comfortable reading
    var track = document.getElementById('offerMarqueeTrack');
    if (track) {
        track.addEventListener('touchstart', function() {
            track.classList.add('is-paused');
        }, { passive: true });
        track.addEventListener('touchend', function() {
            track.classList.remove('is-paused');
        }, { passive: true });
    }
})();
</script>
<?php endif; ?>

<?php
    $heroMobRatios = [];
    if (!empty($heroSlides)) {
        foreach ($heroSlides as $sIdx => $slide) {
            $r = 1.449275; // default 1200 / 828
            $mImg = !empty($slide['mobile_image']) ? $slide['mobile_image'] : '';
            if (empty($mImg)) {
                $mobRel = 'assets/images/banners/banner_hero_slide_' . ($sIdx + 1) . '_mob.jpg';
                if (defined('ROOT_PATH') && file_exists(ROOT_PATH . '/public/' . $mobRel)) {
                    $mImg = '/' . $mobRel;
                }
            }
            if (!empty($mImg)) {
                $cleanPath = ltrim($mImg, '/');
                $bPath = trim(base_path_url(), '/');
                if ($bPath && str_starts_with($cleanPath, $bPath)) {
                    $cleanPath = ltrim(substr($cleanPath, strlen($bPath)), '/');
                }
                if (defined('ROOT_PATH')) {
                    $fullPath = ROOT_PATH . '/public/' . $cleanPath;
                    if (file_exists($fullPath)) {
                        $sz = @getimagesize($fullPath);
                        if ($sz && $sz[0] > 0 && $sz[1] > 0) {
                            $r = round($sz[1] / $sz[0], 6);
                        }
                    }
                }
            }
            $heroMobRatios[$sIdx] = $r;
        }
    }
    $initialMobRatio = $heroMobRatios[0] ?? 1.449275;
?>

<!-- FULL-WIDTH BRAND HERO SHOWCASE (WITH FULL-WIDTH HERO BG IMAGES - MAX 3) -->
<section class="ubuyee-hero-section" id="bannerSlidesTrack" data-section="ubuyee-hero" style="position: relative; overflow: hidden; --hero-mob-ratio: <?= $initialMobRatio ?>;">
    <!-- Hero Section Dedicated Skeleton Loader -->
    <div class="section-skeleton-overlay hero-bg home-skeleton-loader" id="hero-skeleton-loader" aria-hidden="true">
        <div class="container" style="width: 100%; position: relative; z-index: 2;">
            <div class="sk-hero-wrap">
                <div class="sk-hero-col">
                    <div class="skeleton-shimmer sk-hero-eyebrow"></div>
                    <div class="skeleton-shimmer sk-hero-title-l1"></div>
                    <div class="skeleton-shimmer sk-hero-title-l2"></div>
                    <div class="skeleton-shimmer sk-hero-desc-l"></div>
                    <div class="sk-hero-btns">
                        <div class="skeleton-shimmer sk-hero-btn"></div>
                        <div class="skeleton-shimmer sk-hero-btn" style="opacity: 0.6;"></div>
                    </div>
                </div>
                <div class="sk-hero-card-col">
                    <div class="skeleton-shimmer sk-hero-card-box"></div>
                </div>
            </div>
        </div>
    </div>
    <?php if (!empty($heroSlides)): ?>
        <!-- Full-Width Background Slider Layer (Covering 100% monitor width) -->
        <div class="ubuyee-hero-bg-container" id="ubuyeeHeroBgContainer">
            <?php foreach ($heroSlides as $sIdx => $slide): 
                $sTitle = $slide['title'] ?: 'Hero Background';
                $sDeskImg = !empty($slide['desktop_image']) ? $slide['desktop_image'] : '';
                $sMobImg = !empty($slide['mobile_image']) ? $slide['mobile_image'] : '';
                if (empty($sMobImg)) {
                    $mobRel = 'assets/images/banners/banner_hero_slide_' . ($sIdx + 1) . '_mob.jpg';
                    if (defined('ROOT_PATH') && file_exists(ROOT_PATH . '/public/' . $mobRel)) {
                        $sMobImg = '/' . $mobRel;
                    }
                }
                $slideRatio = $heroMobRatios[$sIdx] ?? 1.449275;
            ?>
                <?php if (!empty($sDeskImg)): ?>
                    <div class="ubuyee-hero-bg-slide <?= $sIdx === 0 ? 'active' : '' ?>" data-bg-index="<?= $sIdx ?>" data-mob-ratio="<?= $slideRatio ?>">
                        <picture>
                            <?php if (!empty($sMobImg)): ?>
                                <source media="(max-width: 768px)" srcset="<?= htmlspecialchars(asset($sMobImg)) ?>">
                            <?php endif; ?>
                            <img src="<?= htmlspecialchars(asset($sDeskImg)) ?>" 
                                 alt="<?= htmlspecialchars($sTitle) ?>" 
                                 class="ubuyee-hero-bg-img"
                                 decoding="async">
                        </picture>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <?php if (count($heroSlides) > 1): ?>
            <!-- Hero Background Dots Indicators -->
            <div class="ubuyee-hero-dots-bar">
                <?php foreach ($heroSlides as $dIdx => $s): ?>
                    <button type="button" class="ubuyee-hero-dot <?= $dIdx === 0 ? 'active' : '' ?>" onclick="goToHeroBgSlide(<?= $dIdx ?>, event)" aria-label="Go to Background <?= $dIdx + 1 ?>"></button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="container" style="position: relative; z-index: 3;">
        <div class="ubuyee-hero-wrapper">
            <div class="ubuyee-hero-content">
                <div class="ubuyee-hero-text-block">
                    <span class="ubuyee-hero-eyebrow">WELCOME TO UBUYEE</span>
                    <h1 class="ubuyee-hero-title">
                        Premium Tech<br>
                        for a <span class="highlight-orange">Better You</span>
                    </h1>
                    <p class="ubuyee-hero-desc">
                        Discover the latest gadgets, devices and accessories<br class="hide-mobile">
                        from top brands — all in one place.
                    </p>
                    <div class="ubuyee-hero-actions">
                        <a href="<?= url('/products') ?>" class="ubuyee-btn-primary">
                            <span>Shop Now</span>
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                        </a>
                        <a href="<?= url('/products') ?>" class="ubuyee-btn-secondary">
                            <span>Explore Deals</span>
                        </a>
                    </div>
                </div>

                <!-- Trust Value Badges Row (Desktop View - "Ager moto") -->
                <div class="ubuyee-trust-row">
                    <div class="ubuyee-trust-item">
                        <div class="ubuyee-trust-icon-box" title="Free Shipping on All Orders">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13" rx="2"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
                        </div>
                        <div class="ubuyee-trust-text">
                            <span class="ubuyee-trust-title">Free Shipping</span>
                            <span class="ubuyee-trust-sub">On All Orders</span>
                        </div>
                    </div>

                    <div class="ubuyee-trust-divider" aria-hidden="true"></div>

                    <div class="ubuyee-trust-item">
                        <div class="ubuyee-trust-icon-box" title="100% Secure Payment">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><path d="M9 12l2 2 4-4"></path></svg>
                        </div>
                        <div class="ubuyee-trust-text">
                            <span class="ubuyee-trust-title">Secure Payment</span>
                            <span class="ubuyee-trust-sub">100% Secure</span>
                        </div>
                    </div>

                    <div class="ubuyee-trust-divider" aria-hidden="true"></div>

                    <div class="ubuyee-trust-item">
                        <div class="ubuyee-trust-icon-box" title="24/7 Dedicated Support">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 18v-6a9 9 0 0 1 18 0v6"></path><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"></path></svg>
                        </div>
                        <div class="ubuyee-trust-text">
                            <span class="ubuyee-trust-title">24/7 Support</span>
                            <span class="ubuyee-trust-sub">We're Here</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($heroSlides)): ?>
<script>
(function() {
    const bgContainer = document.getElementById('ubuyeeHeroBgContainer');
    const heroSec = document.querySelector('.ubuyee-hero-section');
    if (!heroSec) return;

    // -------------------------------------------------------------
    // Dynamic Mobile Hero Background Height Sync (Exact Pixel Match)
    // -------------------------------------------------------------
    function syncMobileHeroBgHeight() {
        if (window.innerWidth > 768) {
            heroSec.style.removeProperty('height');
            heroSec.style.removeProperty('min-height');
            heroSec.style.removeProperty('max-height');
            heroSec.style.removeProperty('--hero-mob-ratio');
            return;
        }

        const activeSlide = heroSec.querySelector('.ubuyee-hero-bg-slide.active') || heroSec.querySelector('.ubuyee-hero-bg-slide');
        if (!activeSlide) return;

        const screenW = heroSec.offsetWidth || window.innerWidth || document.documentElement.clientWidth;
        let ratio = parseFloat(activeSlide.getAttribute('data-mob-ratio')) || 0;

        function applyHeroRatio(r) {
            if (!r || isNaN(r) || r <= 0) r = 1.449275;
            const exactH = Math.round(screenW * r);
            heroSec.style.setProperty('--hero-mob-ratio', r);
            document.documentElement.style.setProperty('--hero-mob-ratio', r);
            heroSec.style.setProperty('height', exactH + 'px', 'important');
            heroSec.style.setProperty('min-height', exactH + 'px', 'important');
            heroSec.style.setProperty('max-height', exactH + 'px', 'important');
        }

        if (ratio > 0) {
            applyHeroRatio(ratio);
        }

        const pic = activeSlide.querySelector('picture');
        const mobSource = pic ? pic.querySelector('source[media*="768"]') : null;
        const imgEl = activeSlide.querySelector('img');
        const src = (mobSource && mobSource.srcset) ? mobSource.srcset : (imgEl ? imgEl.src : '');

        if (src) {
            const tempImg = new Image();
            tempImg.src = src;
            function onImgReady() {
                if (tempImg.naturalWidth > 0 && tempImg.naturalHeight > 0) {
                    const natRatio = tempImg.naturalHeight / tempImg.naturalWidth;
                    applyHeroRatio(natRatio);
                }
            }
            if (tempImg.complete && tempImg.naturalWidth > 0) {
                onImgReady();
            } else {
                tempImg.onload = onImgReady;
            }
        } else if (!ratio) {
            applyHeroRatio(1.449275);
        }
    }

    window.syncMobileHeroBgHeight = syncMobileHeroBgHeight;

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', syncMobileHeroBgHeight);
    } else {
        syncMobileHeroBgHeight();
    }

    window.addEventListener('resize', syncMobileHeroBgHeight, { passive: true });
    window.addEventListener('orientationchange', syncMobileHeroBgHeight, { passive: true });

    <?php if (count($heroSlides) > 1): ?>
    // -------------------------------------------------------------
    // Slider Transitions & Indicator Navigation
    // -------------------------------------------------------------
    const slides = bgContainer.querySelectorAll('.ubuyee-hero-bg-slide');
    const dots = document.querySelectorAll('.ubuyee-hero-dot');
    const total = slides.length;
    let currentIndex = 0;
    let timer = null;

    function showBgSlide(idx) {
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

        syncMobileHeroBgHeight();
    }

    function startAutoBg() {
        stopAutoBg();
        timer = setInterval(() => {
            showBgSlide(currentIndex + 1);
        }, 6000);
    }

    function stopAutoBg() {
        if (timer) {
            clearInterval(timer);
            timer = null;
        }
    }

    window.goToHeroBgSlide = function(idx, e) {
        if (e) {
            e.preventDefault();
            e.stopPropagation();
        }
        showBgSlide(idx);
        startAutoBg();
    };

    heroSec.addEventListener('mouseenter', stopAutoBg);
    heroSec.addEventListener('mouseleave', startAutoBg);
    heroSec.addEventListener('touchstart', stopAutoBg, { passive: true });
    heroSec.addEventListener('touchend', function() {
        setTimeout(startAutoBg, 4000);
    }, { passive: true });

    startAutoBg();
    <?php endif; ?>
})();
</script>
<?php endif; ?>

<!-- STORE TRUST HIGHLIGHTS BAR (IMMEDIATELY AFTER HERO) -->
<section class="ubuyee-trust-bar-section" aria-label="Store Trust Highlights">
    <div class="container">
        <div class="ubuyee-trust-bar-card">
            <!-- 1. Free Shipping -->
            <div class="ubuyee-trust-bar-item">
                <div class="ubuyee-trust-bar-icon-box" title="Free Shipping on All Orders">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13" rx="2"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
                </div>
                <div class="ubuyee-trust-bar-text">
                    <span class="ubuyee-trust-bar-title">Free Shipping</span>
                    <span class="ubuyee-trust-bar-sub">On All Orders</span>
                </div>
            </div>

            <div class="ubuyee-trust-bar-divider" aria-hidden="true"></div>

            <!-- 2. Secure Payment -->
            <div class="ubuyee-trust-bar-item">
                <div class="ubuyee-trust-bar-icon-box" title="100% Secure Payment">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><path d="M9 12l2 2 4-4"></path></svg>
                </div>
                <div class="ubuyee-trust-bar-text">
                    <span class="ubuyee-trust-bar-title">Secure Payment</span>
                    <span class="ubuyee-trust-bar-sub">100% Secure</span>
                </div>
            </div>

            <div class="ubuyee-trust-bar-divider" aria-hidden="true"></div>

            <!-- 3. 24/7 Support -->
            <div class="ubuyee-trust-bar-item">
                <div class="ubuyee-trust-bar-icon-box" title="24/7 Dedicated Support">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 18v-6a9 9 0 0 1 18 0v6"></path><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"></path></svg>
                </div>
                <div class="ubuyee-trust-bar-text">
                    <span class="ubuyee-trust-bar-title">24/7 Support</span>
                    <span class="ubuyee-trust-bar-sub">We're Here</span>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($activeFlashSale) && !empty($activeFlashSale['products'])): ?>
<!-- FLASH SALE DEALS SHOWCASE (Step 36 & Step 96: Multi-Product Responsive Carousel & Digital Countdown) -->
<style>
.flash-sale-home-section {
    padding: 36px 0 32px;
    background: linear-gradient(180deg, #FFF7F5 0%, #FFFFFF 100%);
    border-top: 1px solid rgba(239, 68, 68, 0.14);
    border-bottom: 1px solid rgba(239, 68, 68, 0.14);
    position: relative;
    overflow: hidden;
}
.flash-sale-home-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #EF4444 0%, #F97316 50%, #EF4444 100%);
}
.flash-sale-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 22px;
    flex-wrap: wrap;
}
.flash-sale-header-left {
    display: flex;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
}
.flash-badge-pill {
    background: linear-gradient(135deg, #DC2626 0%, #EA580C 100%);
    color: #FFFFFF;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 0.06em;
    padding: 6px 14px;
    border-radius: 9999px;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    box-shadow: 0 4px 14px rgba(220, 38, 38, 0.35);
    text-transform: uppercase;
}
.flash-badge-pulse {
    width: 8px;
    height: 8px;
    background: #FFFFFF;
    border-radius: 50%;
    animation: flashPulseDot 1.4s ease-in-out infinite;
}
@keyframes flashPulseDot {
    0%, 100% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.6); opacity: 0.35; }
}
.flash-header-info h2 {
    font-size: 22px;
    font-weight: 800;
    color: #0F172A;
    margin: 0;
    line-height: 1.25;
    letter-spacing: -0.01em;
}
.flash-header-info p {
    font-size: 13px;
    color: #64748B;
    margin: 3px 0 0;
}
/* Countdown Digital Clock */
.flash-clock-cluster {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    background: #0B0E14;
    padding: 8px 16px;
    border-radius: 14px;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
    border: 1px solid rgba(239, 68, 68, 0.3);
}
.flash-clock-label {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    line-height: 1;
}
.flash-clock-label-top {
    font-size: 10px;
    font-weight: 800;
    color: #F87171;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}
.flash-clock-label-sub {
    font-size: 12px;
    font-weight: 700;
    color: #E2E8F0;
    margin-top: 3px;
}
.flash-clock-boxes {
    display: flex;
    align-items: center;
    gap: 6px;
}
.flash-digit-card {
    background: #1E293B;
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 8px;
    min-width: 44px;
    padding: 4px 6px 3px;
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    box-shadow: inset 0 1px 2px rgba(0,0,0,0.5);
}
.flash-digit-card.digit-sec {
    border-color: rgba(239, 68, 68, 0.5);
    background: #2D1515;
}
.digit-value {
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    font-size: 18px;
    font-weight: 800;
    color: #FFFFFF;
    line-height: 1.1;
    letter-spacing: 0.04em;
}
.flash-digit-card.digit-sec .digit-value {
    color: #FCA5A5;
}
.digit-unit {
    font-size: 9px;
    font-weight: 700;
    color: #94A3B8;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    margin-top: 1px;
}
.flash-digit-colon {
    font-size: 18px;
    font-weight: 800;
    color: #EF4444;
    line-height: 1;
    padding: 0 1px;
    animation: colonBlink 1s infinite;
}
@keyframes colonBlink {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.35; }
}
/* Right Actions & Carousel Nav */
.flash-header-actions {
    display: flex;
    align-items: center;
    gap: 12px;
}
.flash-view-all-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    font-weight: 700;
    color: #DC2626;
    background: #FEE2E2;
    padding: 8px 16px;
    border-radius: 10px;
    text-decoration: none;
    transition: all 0.2s ease;
}
.flash-view-all-btn:hover {
    background: #FECACA;
    color: #B91C1C;
    transform: translateX(2px);
}
.flash-carousel-nav {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.flash-nav-arrow {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: #FFFFFF;
    border: 1.5px solid #E2E8F0;
    color: #0F172A;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s ease;
}
.flash-nav-arrow:hover:not(:disabled) {
    background: #0F172A;
    color: #FFFFFF;
    border-color: #0F172A;
    transform: scale(1.05);
}
.flash-nav-arrow:disabled {
    opacity: 0.35;
    cursor: not-allowed;
}

@media (max-width: 820px) {
    .flash-sale-header {
        flex-direction: column;
        align-items: stretch;
        gap: 16px;
        margin-bottom: 18px;
    }
    .flash-sale-header-left {
        justify-content: space-between;
        width: 100%;
        gap: 12px;
    }
    .flash-clock-cluster {
        width: 100%;
        justify-content: space-between;
        box-sizing: border-box;
    }
    .flash-header-actions {
        width: 100%;
        justify-content: space-between;
    }
}
@media (max-width: 480px) {
    .flash-sale-home-section {
        padding: 28px 0 24px;
    }
    .flash-clock-cluster {
        padding: 6px 10px;
        gap: 6px;
    }
    .flash-clock-label-top {
        font-size: 9px;
    }
    .flash-clock-label-sub {
        font-size: 11px;
    }
    .flash-digit-card {
        min-width: 34px;
        padding: 3px 4px;
    }
    .digit-value {
        font-size: 15px;
    }
    .digit-unit {
        font-size: 8px;
    }
    .flash-digit-colon {
        font-size: 14px;
    }
    .flash-badge-pill {
        font-size: 11px;
        padding: 5px 10px;
    }
    .flash-header-info h2 {
        font-size: 18px;
    }
}

/* CAROUSEL TRACK VIEWPORT (Handles 1 to 50+ Products Seamlessly) */
.flash-slider-viewport {
    position: relative;
    width: 100%;
}
.flash-slider-track {
    display: flex;
    gap: 16px;
    overflow-x: auto;
    scroll-snap-type: x mandatory;
    scroll-behavior: smooth;
    -webkit-overflow-scrolling: touch;
    padding: 6px 4px 14px;
    scrollbar-width: thin;
    scrollbar-color: #FCA5A5 #F8FAFC;
}
.flash-slider-track::-webkit-scrollbar {
    height: 6px;
}
.flash-slider-track::-webkit-scrollbar-track {
    background: #F8FAFC;
    border-radius: 999px;
}
.flash-slider-track::-webkit-scrollbar-thumb {
    background: #FCA5A5;
    border-radius: 999px;
}
.flash-slider-track::-webkit-scrollbar-thumb:hover {
    background: #EF4444;
}

/* FLASH PRODUCT CARD */
.flash-card-item {
    flex: 0 0 calc(25% - 12px);
    max-width: calc(25% - 12px);
    min-width: 250px;
    scroll-snap-align: start;
    box-sizing: border-box;
}
@media (max-width: 1100px) {
    .flash-card-item {
        flex: 0 0 calc(33.333% - 11px);
        max-width: calc(33.333% - 11px);
    }
}
@media (max-width: 820px) {
    .flash-card-item {
        flex: 0 0 calc(50% - 8px);
        max-width: calc(50% - 8px);
        min-width: 200px;
    }
}
@media (max-width: 540px) {
    .flash-card-item {
        flex: 0 0 78vw;
        max-width: 270px;
        min-width: 0;
    }
}
@media (max-width: 380px) {
    .flash-card-item {
        flex: 0 0 84vw;
        max-width: 250px;
        min-width: 0;
    }
    .flash-card-inner {
        padding: 11px !important;
    }
    .flash-card-thumb-link {
        height: 140px !important;
    }
}
.flash-card-inner {
    background: #FFFFFF;
    border: 1px solid #F1F5F9;
    border-radius: 14px;
    padding: 14px;
    display: flex;
    flex-direction: column;
    height: 100%;
    box-sizing: border-box;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    position: relative;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
}
.flash-card-inner:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 24px -6px rgba(239, 68, 68, 0.15);
    border-color: rgba(239, 68, 68, 0.35);
}
.flash-card-badge-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
    z-index: 2;
}
.flash-discount-badge {
    background: #EF4444;
    color: #FFFFFF;
    font-size: 11px;
    font-weight: 800;
    padding: 3px 8px;
    border-radius: 6px;
    letter-spacing: 0.02em;
    display: inline-flex;
    align-items: center;
    box-shadow: 0 2px 6px rgba(239, 68, 68, 0.3);
}
.flash-wish-btn {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    color: #64748B;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s ease;
}
.flash-wish-btn:hover {
    background: #FEE2E2;
    color: #DC2626;
    border-color: #FCA5A5;
}
.flash-card-thumb-link {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    height: 170px;
    background: #F8FAFC;
    border-radius: 10px;
    overflow: hidden;
    margin-bottom: 12px;
    text-decoration: none;
}
.flash-card-thumb-img {
    max-width: 90%;
    max-height: 90%;
    object-fit: contain;
    transition: transform 0.4s ease;
}
.flash-card-inner:hover .flash-card-thumb-img {
    transform: scale(1.06);
}
.flash-card-no-img {
    font-size: 32px;
    color: #CBD5E1;
}
.flash-card-content {
    display: flex;
    flex-direction: column;
    flex-grow: 1;
}
.flash-card-brand {
    font-size: 11px;
    font-weight: 700;
    color: #94A3B8;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: 4px;
}
.flash-card-title {
    font-size: 14px;
    font-weight: 700;
    color: #0F172A;
    line-height: 1.35;
    margin: 0 0 10px;
    height: 38px;
    overflow: hidden;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
}
.flash-card-title a {
    color: inherit;
    text-decoration: none;
    transition: color 0.2s ease;
}
.flash-card-title a:hover {
    color: #DC2626;
}
.flash-card-pricing {
    display: flex;
    align-items: baseline;
    gap: 8px;
    margin-bottom: 12px;
}
.flash-price-current {
    font-size: 17px;
    font-weight: 800;
    color: #DC2626;
}
.flash-price-old {
    font-size: 12.5px;
    color: #94A3B8;
    text-decoration: line-through;
    font-weight: 500;
}
/* Claimed Progress Bar */
.flash-stock-meter {
    margin-bottom: 14px;
}
.flash-stock-track {
    width: 100%;
    height: 7px;
    background: #FEE2E2;
    border-radius: 9999px;
    overflow: hidden;
    position: relative;
}
.flash-stock-bar-fill {
    height: 100%;
    background: linear-gradient(90deg, #EF4444 0%, #F97316 100%);
    border-radius: 9999px;
    transition: width 0.6s ease;
}
.flash-stock-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 5px;
    font-size: 11px;
}
.flash-claimed-lbl {
    font-weight: 700;
    color: #EA580C;
}
.flash-stock-lbl {
    color: #64748B;
    font-weight: 600;
}
.flash-card-action {
    margin-top: auto;
}
.flash-btn-buy {
    width: 100%;
    padding: 8px 14px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 700;
    border: none;
    cursor: pointer;
    background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%);
    color: #FFFFFF;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    transition: all 0.25s ease;
}
.flash-btn-buy:hover:not(.is-disabled) {
    background: linear-gradient(135deg, #DC2626 0%, #EA580C 100%);
    box-shadow: 0 4px 12px rgba(220, 38, 38, 0.35);
    transform: translateY(-1px);
}
.flash-btn-buy.is-disabled {
    background: #E2E8F0;
    color: #94A3B8;
    cursor: not-allowed;
}
</style>

<section class="flash-sale-home-section" id="flash-sale-section" aria-label="Limited Time Flash Deals" style="position: relative; overflow: hidden;">
    <!-- Flash Sale Dedicated Skeleton Loader -->
    <div class="section-skeleton-overlay flash-bg" id="flash-sale-skeleton-loader" aria-hidden="true">
        <div class="container" style="width: 100%;">
            <div class="sk-sec-head-center">
                <div class="skeleton-shimmer sk-badge-center"></div>
                <div class="skeleton-shimmer sk-title-center"></div>
            </div>
            <div class="sk-bestselling-grid">
                <div class="skeleton-shimmer sk-bestselling-card"></div>
                <div class="skeleton-shimmer sk-bestselling-card"></div>
                <div class="skeleton-shimmer sk-bestselling-card"></div>
                <div class="skeleton-shimmer sk-bestselling-card"></div>
            </div>
        </div>
    </div>
    <div class="container">
        <!-- Flash Sale Header Row -->
        <div class="flash-sale-header">
            <!-- Left Info -->
            <div class="flash-sale-header-left">
                <div class="flash-badge-pill">
                    <span class="flash-badge-pulse"></span>
                    <span>⚡ FLASH SALE</span>
                </div>
                <div class="flash-header-info">
                    <h2><?= htmlspecialchars($activeFlashSale['name']) ?></h2>
                    <p><?= htmlspecialchars($activeFlashSale['description'] ?: 'Lightning deals on flagship tech. Prices automatically reset when timer ends.') ?></p>
                </div>
            </div>

            <!-- Center Digital Countdown Clock -->
            <?php if (!empty($activeFlashSale['end_date'])): ?>
                <div class="flash-clock-cluster" data-end-time="<?= date('c', strtotime($activeFlashSale['end_date'])) ?>">
                    <div class="flash-clock-label">
                        <span class="flash-clock-label-top">ENDS IN</span>
                        <span class="flash-clock-label-sub">TIME LEFT</span>
                    </div>
                    <div class="flash-clock-boxes">
                        <div class="flash-digit-card">
                            <span class="digit-value" id="home-flash-days">00</span>
                            <span class="digit-unit">DAYS</span>
                        </div>
                        <span class="flash-digit-colon">:</span>
                        <div class="flash-digit-card">
                            <span class="digit-value" id="home-flash-hours">00</span>
                            <span class="digit-unit">HRS</span>
                        </div>
                        <span class="flash-digit-colon">:</span>
                        <div class="flash-digit-card">
                            <span class="digit-value" id="home-flash-mins">00</span>
                            <span class="digit-unit">MINS</span>
                        </div>
                        <span class="flash-digit-colon">:</span>
                        <div class="flash-digit-card digit-sec">
                            <span class="digit-value" id="home-flash-secs">00</span>
                            <span class="digit-unit">SECS</span>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Right Actions & Carousel Nav -->
            <div class="flash-header-actions">
                <a href="<?= url('/shop?discount=1') ?>" class="flash-view-all-btn">
                    <span>View All Deals</span>
                    <span class="flash-deals-count">(<?= count($activeFlashSale['products']) ?>)</span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </a>
                <div class="flash-carousel-nav">
                    <button type="button" class="flash-nav-arrow flash-nav-prev" id="flash-home-prev-btn" aria-label="Previous flash products" title="Scroll left">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="15 18 9 12 15 6"></polyline>
                        </svg>
                    </button>
                    <button type="button" class="flash-nav-arrow flash-nav-next" id="flash-home-next-btn" aria-label="Next flash products" title="Scroll right">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Multi-Product Carousel Viewport -->
        <div class="flash-slider-viewport">
            <div class="flash-slider-track" id="flash-home-slider-track">
                <?php foreach ($activeFlashSale['products'] as $flashProd): ?>
                    <?php
                        $pId = (int) ($flashProd['id'] ?? 0);
                        $pSlug = htmlspecialchars((string) ($flashProd['slug'] ?? $pId));
                        $pName = htmlspecialchars((string) ($flashProd['name'] ?? 'Product'));
                        $regPrice = (float) ($flashProd['price'] ?? 0);
                        $pPromoPrice = (float) ($flashProd['promo_price'] ?? $regPrice);
                        $savings = max(0, $regPrice - $pPromoPrice);
                        $discountPct = (int) ($flashProd['discount_pct'] ?? ($regPrice > 0 ? round(($savings / $regPrice) * 100) : 0));
                        $stock = (int) ($flashProd['stock'] ?? 0);
                        $salesCount = (int) ($flashProd['sales_count'] ?? 15);
                        $totalPool = max(1, $salesCount + $stock);
                        $claimedPct = min(94, max(42, (int) round(($salesCount / $totalPool) * 100)));
                        $isOutOfStock = $stock <= 0;
                        $thumb = !empty($flashProd['thumbnail']) ? asset($flashProd['thumbnail']) : '';
                        $brandName = htmlspecialchars((string) ($flashProd['brand_name'] ?? ($flashProd['category_name'] ?? 'Flagship Tech')));
                    ?>
                    <div class="flash-card-item" data-product-id="<?= $pId ?>">
                        <div class="flash-card-inner">
                            <div class="flash-card-badge-row">
                                <span class="flash-discount-badge">-<?= $discountPct ?>% OFF</span>
                                <button type="button" class="flash-wish-btn" aria-label="Save to wishlist" onclick="window.Wishlist ? window.Wishlist.toggle(<?= $pId ?>, this) : null">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                    </svg>
                                </button>
                            </div>

                            <a href="<?= url('/products/' . $pSlug) ?>" class="flash-card-thumb-link">
                                <?php if (!empty($thumb)): ?>
                                    <img src="<?= htmlspecialchars($thumb) ?>" alt="<?= $pName ?>" loading="lazy" class="flash-card-thumb-img">
                                <?php else: ?>
                                    <div class="flash-card-no-img"><span>⚡</span></div>
                                <?php endif; ?>
                            </a>

                            <div class="flash-card-content">
                                <div class="flash-card-brand"><?= $brandName ?></div>
                                <h3 class="flash-card-title">
                                    <a href="<?= url('/products/' . $pSlug) ?>" title="<?= $pName ?>"><?= $pName ?></a>
                                </h3>

                                <div class="flash-card-pricing">
                                    <span class="flash-price-current">৳<?= number_format($pPromoPrice) ?></span>
                                    <?php if ($savings > 0): ?>
                                        <span class="flash-price-old">৳<?= number_format($regPrice) ?></span>
                                    <?php endif; ?>
                                </div>

                                <div class="flash-stock-meter">
                                    <div class="flash-stock-track">
                                        <div class="flash-stock-bar-fill" style="width: <?= $claimedPct ?>%;"></div>
                                    </div>
                                    <div class="flash-stock-meta">
                                        <span class="flash-claimed-lbl">🔥 <?= $claimedPct ?>% Claimed</span>
                                        <span class="flash-stock-lbl"><?= $isOutOfStock ? 'Sold Out' : ($stock <= 5 ? "Only {$stock} left!" : 'In Stock') ?></span>
                                    </div>
                                </div>

                                <div class="flash-card-action">
                                    <?php if ($isOutOfStock): ?>
                                        <button type="button" class="flash-btn-buy is-disabled" disabled>Out of Stock</button>
                                    <?php else: ?>
                                        <button type="button" class="flash-btn-buy" onclick="window.Cart ? window.Cart.add(<?= $pId ?>, 1, this) : null">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                <circle cx="9" cy="21" r="1"></circle>
                                                <circle cx="20" cy="21" r="1"></circle>
                                                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                            </svg>
                                            <span>Add to Cart</span>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<script>
(function() {
    // 1. Digital Clock Countdown
    var cluster = document.querySelector('.flash-clock-cluster');
    if (cluster) {
        var endStr = cluster.getAttribute('data-end-time');
        var endTime = new Date(endStr).getTime();
        var elDays = document.getElementById('home-flash-days');
        var elHours = document.getElementById('home-flash-hours');
        var elMins = document.getElementById('home-flash-mins');
        var elSecs = document.getElementById('home-flash-secs');

        function updateClock() {
            var now = new Date().getTime();
            var diff = endTime - now;
            if (diff <= 0) {
                if (elDays) elDays.textContent = '00';
                if (elHours) elHours.textContent = '00';
                if (elMins) elMins.textContent = '00';
                if (elSecs) elSecs.textContent = '00';
                var lbl = cluster.querySelector('.flash-clock-label-top');
                if (lbl) lbl.textContent = 'EXPIRED';
                return;
            }
            var days = Math.floor(diff / (1000 * 60 * 60 * 24));
            var hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            var mins = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            var secs = Math.floor((diff % (1000 * 60)) / 1000);

            if (elDays) elDays.textContent = String(days).padStart(2, '0');
            if (elHours) elHours.textContent = String(hours).padStart(2, '0');
            if (elMins) elMins.textContent = String(mins).padStart(2, '0');
            if (elSecs) elSecs.textContent = String(secs).padStart(2, '0');
        }

        updateClock();
        setInterval(updateClock, 1000);
    }

    // 2. Carousel Controls & Multi-Product Navigation
    var track = document.getElementById('flash-home-slider-track');
    var prevBtn = document.getElementById('flash-home-prev-btn');
    var nextBtn = document.getElementById('flash-home-next-btn');

    if (track && prevBtn && nextBtn) {
        function checkNavButtons() {
            var scrollLeft = track.scrollLeft;
            var maxScroll = track.scrollWidth - track.clientWidth;
            prevBtn.disabled = scrollLeft <= 8;
            nextBtn.disabled = scrollLeft >= (maxScroll - 8);

            // Hide arrows if all products fit comfortably without scrolling
            if (maxScroll <= 10) {
                prevBtn.style.display = 'none';
                nextBtn.style.display = 'none';
            } else {
                prevBtn.style.display = 'inline-flex';
                nextBtn.style.display = 'inline-flex';
            }
        }

        prevBtn.addEventListener('click', function() {
            var step = Math.max(260, track.clientWidth * 0.75);
            track.scrollBy({ left: -step, behavior: 'smooth' });
        });

        nextBtn.addEventListener('click', function() {
            var step = Math.max(260, track.clientWidth * 0.75);
            track.scrollBy({ left: step, behavior: 'smooth' });
        });

        track.addEventListener('scroll', checkNavButtons, { passive: true });
        window.addEventListener('resize', checkNavButtons, { passive: true });
        setTimeout(checkNavButtons, 150);
    }
})();
</script>
<?php endif; ?>

<?php if ($isCategoriesActive): ?>
<!-- 2. TECHNOLOGY CATEGORIES GRID -->
<section style="padding: 72px 0; background: #FFFFFF; position: relative; overflow: hidden;" id="categories">
    <!-- Shop by Category Dedicated Skeleton Loader (User Requested Specific Part-by-Part Section) -->
    <div class="section-skeleton-overlay" id="categories-skeleton-loader" aria-hidden="true">
        <div class="container" style="width: 100%;">
            <div class="sk-sec-head-center">
                <div class="skeleton-shimmer sk-badge-center"></div>
                <div class="skeleton-shimmer sk-title-center"></div>
                <div class="skeleton-shimmer sk-subtitle-center"></div>
            </div>
            <div class="sk-category-grid">
                <?php for ($skC = 0; $skC < 6; $skC++): ?>
                    <div class="sk-category-card">
                        <div class="skeleton-shimmer sk-cat-icon"></div>
                        <div class="skeleton-shimmer sk-cat-name"></div>
                        <div class="skeleton-shimmer sk-cat-count"></div>
                    </div>
                <?php endfor; ?>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="section-head animate-reveal" style="text-align: center; margin-bottom: 44px;">
            <div class="section-eyebrow" style="color: #FF6B00; font-size: 13px; font-weight: 800; letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 8px;">
                <?= htmlspecialchars(!empty($categoriesSec['content_data']['badge_text']) && $categoriesSec['content_data']['badge_text'] !== 'Featured Categories' ? $categoriesSec['content_data']['badge_text'] : 'SHOP BY CATEGORY') ?>
            </div>
            <h2 class="section-title" style="font-size: 34px; font-weight: 800; color: #0F172A; letter-spacing: -0.02em; margin-bottom: 10px; line-height: 1.25;">
                <?= htmlspecialchars(!empty($categoriesSec['title']) && $categoriesSec['title'] !== 'Engineered Across Every Workflow' ? $categoriesSec['title'] : 'Find What You Need') ?>
            </h2>
            <p class="section-subtitle" style="font-size: 15px; color: #64748B; margin: 0 auto; max-width: 620px; line-height: 1.55;">
                <?= htmlspecialchars(!empty($categoriesSec['subtitle']) && $categoriesSec['subtitle'] !== 'Explore purpose-built workstations, mobile flagships, studio acoustics, and gaming peripherals.' ? $categoriesSec['subtitle'] : 'Explore our wide range of tech products, from laptops to smartphones.') ?>
            </p>
        </div>

        <style>
        .category-flaticon-img {
            width: 32px;
            height: 32px;
            object-fit: contain;
            transition: transform var(--transition-fast, 0.2s ease);
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.06));
        }
        .category-card {
            background: #FFFFFF !important;
            border: 1px solid #EDF2F7 !important;
            border-radius: 18px !important;
            padding: 28px 16px !important;
            text-decoration: none !important;
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
            text-align: center !important;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04) !important;
        }
        .category-card:hover {
            transform: translateY(-4px) !important;
            border-color: #CBD5E1 !important;
            box-shadow: 0 12px 28px -4px rgba(15, 23, 42, 0.08) !important;
        }
        .category-icon-box {
            width: 58px !important;
            height: 58px !important;
            border-radius: 50% !important;
            background: #F8FAFC !important;
            border: 1px solid #F1F5F9 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            margin-bottom: 14px !important;
            transition: all 0.25s ease !important;
        }
        .category-card:hover .category-icon-box {
            background: #F1F5F9 !important;
            transform: scale(1.08) !important;
        }
        .category-card-name {
            font-size: 15px !important;
            font-weight: 700 !important;
            color: #0F172A !important;
            margin-bottom: 4px !important;
            letter-spacing: -0.01em !important;
        }
        .category-card-count {
            font-size: 12.5px !important;
            color: #94A3B8 !important;
            font-weight: 500 !important;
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
            #categories {
                padding: 44px 0 !important;
            }
            #categories .section-title {
                font-size: 26px !important;
            }
            #categories .section-head {
                margin-bottom: 26px !important;
            }
            .category-grid {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 12px !important;
            }
            .category-card {
                padding: 16px 10px !important;
                border-radius: 14px !important;
            }
            .category-card-name {
                font-size: 13px !important;
            }
        }
        @media (max-width: 380px) {
            .category-grid {
                gap: 8px !important;
            }
            .category-card {
                padding: 14px 6px !important;
            }
            .category-icon-box {
                width: 46px !important;
                height: 46px !important;
                margin-bottom: 8px !important;
            }
            .category-flaticon-img {
                width: 24px !important;
                height: 24px !important;
            }
            .category-card-name {
                font-size: 11.5px !important;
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
<!-- 3. FEATURED PRODUCTS SHOWCASE SECTION (Flagship MacBook Air M3 Style) -->
<section style="padding: 60px 0; background: var(--color-surface, #F8FAFC); position: relative; overflow: hidden;" id="featured">
    <!-- Featured Showcase Dedicated Skeleton Loader -->
    <div class="section-skeleton-overlay surface-bg" id="featured-skeleton-loader" aria-hidden="true">
        <div class="container" style="width: 100%;">
            <div class="sk-featured-grid">
                <div class="sk-feat-left">
                    <div class="skeleton-shimmer sk-feat-badge"></div>
                    <div class="skeleton-shimmer sk-feat-title"></div>
                    <div class="skeleton-shimmer sk-feat-tagline"></div>
                    <div class="skeleton-shimmer sk-feat-price"></div>
                    <div class="skeleton-shimmer sk-feat-btn"></div>
                </div>
                <div class="sk-feat-right skeleton-shimmer"></div>
            </div>
        </div>
    </div>
    <div class="container">
        <?php if (!empty($featuredProducts)): ?>
            <div class="featured-showcase-wrapper" id="featuredShowcase">
                <?php foreach ($featuredProducts as $fIndex => $product): ?>
                    <?php
                        $regularPrice = (float) $product->price;
                        $salePrice = !empty($product->sale_price) && (float)$product->sale_price > 0 ? (float)$product->sale_price : null;
                        $realRating = (float) ($product->real_rating ?? 0);
                        $realReviewsCount = (int) ($product->real_review_count ?? 0);
                        $hasApprovedReviews = $realReviewsCount > 0;
                        $currencySymbol = function_exists('setting') ? (string) setting('currency_symbol', '৳') : '৳';

                        // Configured Custom Highlight Features (Completely Optional)
                        $featuresList = [];
                        for ($fi = 1; $fi <= 3; $fi++) {
                            $tKey = "feature{$fi}_title";
                            $sKey = "feature{$fi}_subtitle";
                            $iKey = "feature{$fi}_icon";
                            $f_title = !empty($product->{$tKey}) ? trim((string)$product->{$tKey}) : '';
                            $f_sub   = !empty($product->{$sKey}) ? trim((string)$product->{$sKey}) : '';
                            $f_icon  = !empty($product->{$iKey}) ? asset($product->{$iKey}) : null;
                            if ($f_title !== '' || $f_sub !== '' || $f_icon !== null) {
                                $featuresList[] = [
                                    'title' => $f_title,
                                    'sub'   => $f_sub,
                                    'icon'  => $f_icon,
                                ];
                            }
                        }

                        $tagline = !empty($product->tagline) 
                            ? $product->tagline 
                            : (!empty($product->short_description) ? $product->short_description : 'Supercharged performance. Built for what\'s next.');

                        $customImage = !empty($product->custom_image) ? asset($product->custom_image) : null;
                        $mainImage = $customImage ?? (!empty($product->thumbnail) ? asset($product->thumbnail) : asset('/assets/images/placeholder.png'));
                        $gallery = !empty($product->gallery_images) ? $product->gallery_images : [];
                    ?>
                    <div 
                        class="featured-showcase-card <?= $fIndex === 0 ? 'is-active' : '' ?>" 
                        id="featured-slide-<?= $fIndex ?>"
                        data-slide-index="<?= $fIndex ?>"
                        style="<?= $fIndex === 0 ? '' : 'display: none;' ?>"
                    >
                        <div class="featured-showcase-grid">
                            <!-- LEFT COLUMN: Eyebrow, Title, Tagline, Price, Button, Rating -->
                            <div class="featured-left-col">
                                <div class="featured-eyebrow">FEATURED PRODUCT</div>
                                <h2 class="featured-title">
                                    <a href="<?= url('/product/' . htmlspecialchars($product->slug ?? '')) ?>">
                                        <?= htmlspecialchars($product->name ?? '') ?>
                                    </a>
                                </h2>
                                <p class="featured-tagline">
                                    <?= htmlspecialchars($tagline) ?>
                                </p>

                                <div class="featured-price-row">
                                    <?php if ($salePrice !== null && $salePrice < $regularPrice): ?>
                                        <span class="featured-price-sale"><?= $currencySymbol ?><?= number_format($salePrice, (floor($salePrice) == $salePrice ? 0 : 2)) ?></span>
                                        <span class="featured-price-regular"><?= $currencySymbol ?><?= number_format($regularPrice, (floor($regularPrice) == $regularPrice ? 0 : 2)) ?></span>
                                    <?php else: ?>
                                        <span class="featured-price-sale"><?= $currencySymbol ?><?= number_format($regularPrice, (floor($regularPrice) == $regularPrice ? 0 : 2)) ?></span>
                                    <?php endif; ?>
                                </div>

                                <div class="featured-cta-wrap">
                                    <a href="<?= url('/product/' . htmlspecialchars($product->slug ?? '')) ?>" class="featured-cta-btn">
                                        <span>View Details</span>
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="5" y1="12" x2="19" y2="12"></line>
                                            <polyline points="12 5 19 12 12 19"></polyline>
                                        </svg>
                                    </a>
                                </div>

                                <!-- REAL RATING (STRICT: ONLY SHOWN IF REAL APPROVED CUSTOMER RATINGS EXIST) -->
                                <?php if ($hasApprovedReviews): ?>
                                    <div class="featured-rating-block">
                                        <div class="featured-rating-stars-row">
                                            <div class="stars-gold">
                                                <?php for ($s = 1; $s <= 5; $s++): ?>
                                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="#FF7A00" stroke="#FF7A00"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                                                <?php endfor; ?>
                                            </div>
                                            <span class="rating-fraction"><?= number_format($realRating, 1) ?>/5</span>
                                        </div>
                                        <div class="rating-customer-count">
                                            Based on <?= $realReviewsCount >= 1000 ? number_format($realReviewsCount) . '+' : number_format($realReviewsCount) ?> happy customers
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- CENTER COLUMN: HERO PRODUCT IMAGE -->
                            <div class="featured-center-col">
                                <div class="featured-img-wrap">
                                    <img 
                                        src="<?= htmlspecialchars($mainImage) ?>" 
                                        alt="<?= htmlspecialchars($product->name ?? '') ?>" 
                                        class="featured-hero-img" 
                                        id="featured-hero-img-<?= $fIndex ?>"
                                        onerror="this.onerror=null; this.src='<?= asset('/assets/images/placeholder.png') ?>';"
                                    >
                                    <div class="featured-img-shadow"></div>
                                </div>
                            </div>

                            <!-- RIGHT COLUMN: 3 FEATURE CARDS (IF CONFIGURED) + THUMBNAIL SWITCHER -->
                            <div class="featured-right-col <?= empty($featuresList) ? 'no-features' : '' ?>">
                                <?php if (!empty($featuresList)): ?>
                                    <div class="featured-features-stack">
                                        <?php foreach ($featuresList as $feat): ?>
                                            <div class="feature-item-card">
                                                <?php if (!empty($feat['icon'])): ?>
                                                    <div class="feature-item-icon">
                                                        <img src="<?= htmlspecialchars($feat['icon']) ?>" alt="<?= htmlspecialchars($feat['title'] ?: 'Feature') ?>" class="f-icon-img" onerror="this.onerror=null; var c = this.closest('.feature-item-icon'); if (c) c.style.display='none';">
                                                    </div>
                                                <?php endif; ?>
                                                <?php if ($feat['title'] !== '' || $feat['sub'] !== ''): ?>
                                                    <div class="feature-item-content">
                                                        <?php if ($feat['title'] !== ''): ?>
                                                            <h4 class="feature-item-title"><?= htmlspecialchars($feat['title']) ?></h4>
                                                        <?php endif; ?>
                                                        <?php if ($feat['sub'] !== ''): ?>
                                                            <p class="feature-item-sub"><?= htmlspecialchars($feat['sub']) ?></p>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <!-- THUMBNAIL SWITCHER FOR UP TO 3 FEATURED PRODUCTS -->
                                <div class="featured-thumb-nav">
                                    <div class="featured-thumbs-list">
                                        <?php foreach ($featuredProducts as $tIndex => $tProd): ?>
                                            <?php 
                                                $tCustomImg = !empty($tProd->custom_image) ? asset($tProd->custom_image) : null;
                                                $tThumb = $tCustomImg ?? (!empty($tProd->thumbnail) ? asset($tProd->thumbnail) : asset('/assets/images/placeholder.png')); 
                                            ?>
                                            <button 
                                                type="button" 
                                                class="f-thumb-btn <?= $tIndex === $fIndex ? 'active' : '' ?>" 
                                                data-thumb-index="<?= $tIndex ?>"
                                                onclick="switchFeaturedSlide(<?= $tIndex ?>, true)" 
                                                title="<?= htmlspecialchars($tProd->name ?? '') ?>"
                                                aria-label="View <?= htmlspecialchars($tProd->name ?? '') ?>"
                                            >
                                                <img src="<?= htmlspecialchars($tThumb) ?>" alt="<?= htmlspecialchars($tProd->name ?? 'Featured Product') ?>" onerror="this.onerror=null; this.src='<?= asset('/assets/images/placeholder.png') ?>';">
                                            </button>
                                        <?php endforeach; ?>
                                    </div>

                                    <?php if (count($featuredProducts) > 1): ?>
                                        <div class="featured-arrows-wrap">
                                            <button type="button" class="f-arrow-btn prev" onclick="navigateFeaturedSlide(-1)" aria-label="Previous Featured Product">
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                                            </button>
                                            <button type="button" class="f-arrow-btn next" onclick="navigateFeaturedSlide(1)" aria-label="Next Featured Product">
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                            </button>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <!-- Fallback Empty State if no featured products are marked -->
            <div class="featured-showcase-empty">
                <div class="featured-empty-icon">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#FF6B00" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                    </svg>
                </div>
                <h3>Flagship Tech Showcase Coming Soon</h3>
                <p>Curated premier devices with custom engineering highlights will be presented here shortly.</p>
                <div style="margin-top: 20px;">
                    <a href="<?= url('/products') ?>" class="btn btn-primary" style="padding: 10px 28px; border-radius: 9999px;">
                        Explore Product Catalog &rarr;
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<style>
/* ========================================================
   FLAGSHIP FEATURED PRODUCT SHOWCASE BANNER STYLES
   (Exact Match to MacBook Air M3 Reference Design)
   ======================================================== */
.featured-showcase-wrapper {
    width: 100%;
    position: relative;
}

@keyframes featuredFadeSlideIn {
    0% {
        opacity: 0.25;
        transform: translateY(6px);
    }
    100% {
        opacity: 1;
        transform: translateY(0);
    }
}

.featured-showcase-card {
    background: #FFFFFF;
    border: 1px solid rgba(226, 232, 240, 0.85);
    border-radius: 28px;
    box-shadow: 0 20px 50px -12px rgba(15, 23, 42, 0.07), 0 2px 8px rgba(15, 23, 42, 0.03);
    padding: 48px 52px;
    position: relative;
    overflow: hidden;
    transition: opacity 0.3s ease, transform 0.3s ease;
}

.featured-showcase-card.is-active {
    animation: featuredFadeSlideIn 0.35s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

.featured-showcase-grid {
    display: grid;
    grid-template-columns: 1.15fr 1.35fr 1fr;
    gap: 40px;
    align-items: center;
}

@media (max-width: 1100px) {
    .featured-showcase-card {
        padding: 36px 32px;
    }
    .featured-showcase-grid {
        grid-template-columns: 1fr 1fr;
        gap: 32px;
    }
    .featured-right-col {
        grid-column: 1 / -1;
    }
    .featured-features-stack {
        display: grid !important;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px !important;
    }
}

@media (max-width: 768px) {
    #featured {
        padding: 44px 0 !important;
    }
    .featured-showcase-card {
        padding: 26px 18px;
        border-radius: 20px;
    }
    .featured-showcase-grid {
        grid-template-columns: 1fr;
        gap: 24px;
    }
    .featured-features-stack {
        grid-template-columns: 1fr !important;
    }
    .featured-title {
        font-size: 24px !important;
    }
    .featured-price-sale {
        font-size: 24px !important;
    }
    .featured-center-col {
        order: -1;
    }
    .featured-hero-img {
        height: 240px !important;
        max-width: 300px !important;
    }
    .featured-img-wrap {
        min-height: 240px !important;
    }
}

@media (max-width: 480px) {
    .featured-showcase-card {
        padding: 20px 14px;
        border-radius: 16px;
    }
    .featured-title {
        font-size: 21px !important;
    }
    .featured-price-sale {
        font-size: 22px !important;
    }
    .featured-hero-img {
        height: 190px !important;
        max-width: 240px !important;
    }
    .featured-img-wrap {
        min-height: 190px !important;
    }
    .featured-cta-btn {
        width: 100%;
        justify-content: center;
    }
    .featured-thumb-nav {
        flex-wrap: wrap;
        gap: 10px;
        justify-content: center;
    }
}

/* Left Column */
.featured-left-col {
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.featured-eyebrow {
    font-size: 13px;
    font-weight: 800;
    color: #FF6B00;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    margin-bottom: 8px;
    display: inline-block;
}

.featured-title {
    font-size: 36px;
    font-weight: 800;
    color: #0F172A;
    line-height: 1.18;
    margin: 0 0 10px;
    letter-spacing: -0.025em;
}
.featured-title a {
    color: inherit;
    text-decoration: none;
    transition: color 0.15s ease;
}
.featured-title a:hover {
    color: #FF6B00;
}

.featured-tagline {
    font-size: 15.5px;
    color: #64748B;
    margin: 0 0 24px;
    line-height: 1.5;
    font-weight: 400;
}

.featured-price-row {
    display: flex;
    align-items: baseline;
    gap: 12px;
    margin-bottom: 24px;
}
.featured-price-sale {
    font-size: 34px;
    font-weight: 800;
    color: #0F172A;
    letter-spacing: -0.02em;
    line-height: 1;
}
.featured-price-regular {
    font-size: 19px;
    color: #94A3B8;
    text-decoration: line-through;
    font-weight: 500;
}

.featured-cta-wrap {
    margin-bottom: 8px;
}
.featured-cta-btn {
    background: #FF6B00;
    color: #FFFFFF !important;
    font-weight: 700;
    font-size: 15px;
    padding: 13px 32px;
    border-radius: 9999px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    box-shadow: 0 6px 20px rgba(255, 107, 0, 0.35);
    border: none;
}
.featured-cta-btn:hover {
    background: #E05D00;
    transform: translateY(-2px);
    box-shadow: 0 10px 28px rgba(255, 107, 0, 0.45);
    color: #FFFFFF !important;
}

/* Rating Area (Strictly only when approved customer reviews exist) */
.featured-rating-block {
    margin-top: 36px;
    display: flex;
    flex-direction: column;
    gap: 4px;
}
.featured-rating-stars-row {
    display: flex;
    align-items: center;
    gap: 6px;
}
.stars-gold {
    display: flex;
    align-items: center;
    gap: 3px;
}
.rating-fraction {
    font-size: 14px;
    font-weight: 800;
    color: #0F172A;
    margin-left: 4px;
}
.rating-customer-count {
    font-size: 13px;
    color: #64748B;
    font-weight: 500;
}

/* Center Column */
.featured-center-col {
    display: flex;
    align-items: center;
    justify-content: center;
}
.featured-img-wrap {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    min-height: 340px;
    padding: 10px;
}
.featured-hero-img {
    width: 100%;
    max-width: 460px;
    height: 340px;
    object-fit: contain;
    z-index: 2;
    filter: drop-shadow(0 20px 30px rgba(15, 23, 42, 0.12));
    transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    display: block;
    margin: 0 auto;
}
.featured-showcase-card:hover .featured-hero-img {
    transform: scale(1.04);
}
.featured-img-shadow {
    position: absolute;
    bottom: 6px;
    left: 50%;
    transform: translateX(-50%);
    width: 70%;
    max-width: 360px;
    height: 22px;
    background: radial-gradient(ellipse at center, rgba(15, 23, 42, 0.18) 0%, rgba(15, 23, 42, 0) 70%);
    border-radius: 50%;
    z-index: 1;
    pointer-events: none;
}

/* Right Column */
.featured-right-col {
    display: flex;
    flex-direction: column;
    justify-content: center;
}
.featured-right-col.no-features {
    justify-content: flex-end;
    align-items: flex-end;
    min-height: 240px;
}
.featured-features-stack {
    display: flex;
    flex-direction: column;
    gap: 14px;
    margin-bottom: 24px;
}
.feature-item-card {
    display: flex;
    align-items: center;
    gap: 16px;
    background: #FFFFFF;
    border: 1px solid #F1F5F9;
    border-radius: 16px;
    padding: 14px 18px;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
    transition: all 0.2s ease;
}
.feature-item-card:hover {
    transform: translateX(-3px);
    border-color: #E2E8F0;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
}
.feature-item-icon {
    width: 46px;
    height: 46px;
    border-radius: 13px;
    background: #FFF7ED;
    border: 1px solid #FFEDD5;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    color: #FF6B00;
    overflow: hidden;
}
.f-icon-img {
    width: 26px;
    height: 26px;
    object-fit: contain;
}
.feature-item-content {
    overflow: hidden;
    flex: 1;
}
.feature-item-title {
    font-size: 14.5px;
    font-weight: 800;
    color: #0F172A;
    margin: 0 0 2px;
    line-height: 1.25;
}
.feature-item-sub {
    font-size: 12.5px;
    color: #64748B;
    margin: 0;
    line-height: 1.35;
}

/* Bottom Gallery & Arrows */
.featured-thumb-nav {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    padding-top: 10px;
    border-top: 1px solid #F1F5F9;
}
.featured-thumbs-list {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
.f-thumb-btn {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    background: #F8FAFC;
    border: 1.5px solid #E2E8F0;
    padding: 3px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.15s ease;
}
.f-thumb-btn.active, .f-thumb-btn:hover {
    border-color: #FF6B00;
    background: #FFF7ED;
    transform: scale(1.05);
}
.f-thumb-btn img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    border-radius: 6px;
}
.featured-arrows-wrap {
    display: flex;
    align-items: center;
    gap: 6px;
}
.f-arrow-btn {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    color: #334155;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.15s ease;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
}
.f-arrow-btn:hover {
    background: #FF6B00;
    border-color: #FF6B00;
    color: #FFFFFF;
    transform: scale(1.06);
}

/* Empty State */
.featured-showcase-empty {
    background: #FFFFFF;
    border: 1px dashed #CBD5E1;
    border-radius: 24px;
    padding: 64px 24px;
    text-align: center;
    max-width: 680px;
    margin: 0 auto;
}
.featured-empty-icon {
    width: 68px;
    height: 68px;
    border-radius: 20px;
    background: #FFF7ED;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 16px;
}
.featured-showcase-empty h3 {
    font-size: 20px;
    font-weight: 800;
    color: #0F172A;
    margin: 0 0 8px;
}
.featured-showcase-empty p {
    font-size: 14px;
    color: #64748B;
    margin: 0 auto;
    max-width: 480px;
}
</style>

<script>
/**
 * Switcher controls and Auto-Swipe for the Featured Products Showcase (up to 3 distinct featured products)
 * Swipes automatically every 3 seconds (3000ms) like the hero section, pauses on hover.
 */
var currentFeaturedIndex = 0;
var totalFeaturedSlides = <?= count($featuredProducts ?? []) ?>;
var featuredAutoplayTimer = null;

function switchFeaturedSlide(targetIndex, isUserAction) {
    if (totalFeaturedSlides <= 1) return;
    if (targetIndex < 0) targetIndex = totalFeaturedSlides - 1;
    if (targetIndex >= totalFeaturedSlides) targetIndex = 0;

    for (var i = 0; i < totalFeaturedSlides; i++) {
        var slide = document.getElementById('featured-slide-' + i);
        if (slide) {
            if (i === targetIndex) {
                slide.style.display = 'block';
                slide.classList.remove('is-active');
                void slide.offsetWidth; // Force reflow for smooth re-trigger of CSS animation
                slide.classList.add('is-active');
            } else {
                slide.style.display = 'none';
                slide.classList.remove('is-active');
            }
        }
    }

    // Synchronize active thumbnail styling across all slides
    var allThumbs = document.querySelectorAll('.f-thumb-btn[data-thumb-index]');
    allThumbs.forEach(function(btn) {
        if (parseInt(btn.getAttribute('data-thumb-index'), 10) === targetIndex) {
            btn.classList.add('active');
        } else {
            btn.classList.remove('active');
        }
    });

    currentFeaturedIndex = targetIndex;

    // Reset the 3-second autoplay interval if triggered manually by the user
    if (isUserAction) {
        startFeaturedAutoplay();
    }
}

function startFeaturedAutoplay() {
    stopFeaturedAutoplay();
    if (totalFeaturedSlides > 1) {
        featuredAutoplayTimer = setInterval(function() {
            switchFeaturedSlide(currentFeaturedIndex + 1, false);
        }, 3000); // 3 seconds per user requirement
    }
}

function stopFeaturedAutoplay() {
    if (featuredAutoplayTimer) {
        clearInterval(featuredAutoplayTimer);
        featuredAutoplayTimer = null;
    }
}

function navigateFeaturedSlide(direction) {
    switchFeaturedSlide(currentFeaturedIndex + direction, true);
}

// Pause auto-swipe on hover, resume on mouse leave (Hero section behavior)
(function initFeaturedCarousel() {
    var showcaseSec = document.getElementById('featured') || document.getElementById('featuredShowcase');
    if (showcaseSec) {
        showcaseSec.addEventListener('mouseenter', stopFeaturedAutoplay);
        showcaseSec.addEventListener('mouseleave', startFeaturedAutoplay);
    }
    startFeaturedAutoplay();
})();
</script>
<?php endif; ?>


<?php if ($isWhyUsActive): ?>
<!-- 6. WHY CHOOSE US / VALUE PROPOSITION -->
<section style="padding: 72px 0; background: #FFFFFF; position: relative; overflow: hidden;" id="why-us">
    <!-- Why Us Dedicated Skeleton Loader -->
    <div class="section-skeleton-overlay" id="whyus-skeleton-loader" aria-hidden="true">
        <div class="container" style="width: 100%;">
            <div class="sk-sec-head-center">
                <div class="skeleton-shimmer sk-badge-center"></div>
                <div class="skeleton-shimmer sk-title-center"></div>
                <div class="skeleton-shimmer sk-subtitle-center"></div>
            </div>
            <div class="sk-whyus-grid">
                <?php for ($skW = 0; $skW < 4; $skW++): ?>
                    <div class="sk-whyus-item">
                        <div class="skeleton-shimmer sk-whyus-icon"></div>
                        <div class="skeleton-shimmer sk-whyus-title"></div>
                        <div class="skeleton-shimmer sk-whyus-sub"></div>
                    </div>
                <?php endfor; ?>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="section-head animate-reveal" style="text-align: center; margin-bottom: 48px;">
            <div class="section-eyebrow" style="color: #FF6B00; font-size: 13px; font-weight: 800; letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 8px;">
                <?= htmlspecialchars(!empty($whyUsSec['content_data']['badge_text']) && $whyUsSec['content_data']['badge_text'] !== 'Why Choose TechStore' && $whyUsSec['content_data']['badge_text'] !== 'Why Choose ubuyee' && $whyUsSec['content_data']['badge_text'] !== 'The Nexora Standard' ? $whyUsSec['content_data']['badge_text'] : 'WHY CHOOSE US') ?>
            </div>
            <h2 class="section-title" style="font-size: 34px; font-weight: 800; color: #0F172A; letter-spacing: -0.02em; margin-bottom: 10px; line-height: 1.25;">
                <?= htmlspecialchars(!empty($whyUsSec['title']) && $whyUsSec['title'] !== 'The Gold Standard in Tech Commerce' ? $whyUsSec['title'] : 'A Better Way to Buy Tech') ?>
            </h2>
            <p class="section-subtitle" style="font-size: 15px; color: #64748B; margin: 0 auto; max-width: 620px; line-height: 1.55;">
                <?= htmlspecialchars(!empty($whyUsSec['subtitle']) && $whyUsSec['subtitle'] !== 'We eliminate gray-market uncertainty with certified manufacturer stock, transparent escrow, and rapid dispatch.' ? $whyUsSec['subtitle'] : 'We make your shopping experience simple, secure and satisfying.') ?>
            </p>
        </div>

        <style>
        .ubuyee-whyus-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            background: #FFFFFF;
            position: relative;
        }
        .ubuyee-whyus-item {
            text-align: center;
            padding: 12px 28px;
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .ubuyee-whyus-item:not(:last-child)::after {
            content: '';
            position: absolute;
            right: 0;
            top: 15%;
            height: 70%;
            width: 1px;
            background: #EDF2F7;
        }
        .ubuyee-whyus-halo {
            width: 68px;
            height: 68px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 107, 0, 0.14) 0%, rgba(255, 107, 0, 0.05) 55%, transparent 72%);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .ubuyee-whyus-item:hover .ubuyee-whyus-halo {
            transform: scale(1.12);
        }
        .ubuyee-whyus-title {
            font-size: 16.5px;
            font-weight: 700;
            color: #0F172A;
            margin: 0 0 6px 0;
            letter-spacing: -0.01em;
            line-height: 1.3;
        }
        .ubuyee-whyus-desc {
            font-size: 13.5px;
            color: #64748B;
            margin: 0;
            line-height: 1.45;
            font-weight: 400;
        }
        @media (max-width: 992px) {
            .ubuyee-whyus-grid {
                grid-template-columns: repeat(2, 1fr);
                row-gap: 36px;
            }
            .ubuyee-whyus-item:nth-child(2)::after {
                display: none;
            }
        }
        @media (max-width: 640px) {
            #why-us {
                padding: 44px 0 !important;
            }
            #why-us .section-title {
                font-size: 26px !important;
            }
            #why-us .section-head {
                margin-bottom: 26px !important;
            }
            .ubuyee-whyus-grid {
                grid-template-columns: 1fr;
                row-gap: 22px;
            }
            .ubuyee-whyus-item {
                padding: 8px 12px;
            }
            .ubuyee-whyus-halo {
                width: 58px;
                height: 58px;
                margin-bottom: 12px;
            }
            .ubuyee-whyus-item::after {
                display: none !important;
            }
        }
        </style>

        <div class="ubuyee-whyus-grid">
            <!-- 1. Original Products -->
            <div class="ubuyee-whyus-item">
                <div class="ubuyee-whyus-halo">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#FF6B00" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    </svg>
                </div>
                <h3 class="ubuyee-whyus-title">Original Products</h3>
                <p class="ubuyee-whyus-desc">100% genuine & brand new</p>
            </div>

            <!-- 2. Secure Checkout -->
            <div class="ubuyee-whyus-item">
                <div class="ubuyee-whyus-halo">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#FF6B00" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
                        <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"></path>
                        <line x1="12" y1="12" x2="12" y2="12.01"></line>
                    </svg>
                </div>
                <h3 class="ubuyee-whyus-title">Secure Checkout</h3>
                <p class="ubuyee-whyus-desc">Multiple payment options</p>
            </div>

            <!-- 3. Fast Shipping -->
            <div class="ubuyee-whyus-item">
                <div class="ubuyee-whyus-halo">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#FF6B00" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="1" y="3" width="15" height="13" rx="2"></rect>
                        <polygon points="16 8 20 8 23 11 23 16 16 16 8"></polygon>
                        <circle cx="5.5" cy="18.5" r="2.5"></circle>
                        <circle cx="18.5" cy="18.5" r="2.5"></circle>
                    </svg>
                </div>
                <h3 class="ubuyee-whyus-title">Fast Shipping</h3>
                <p class="ubuyee-whyus-desc">Reliable express delivery</p>
            </div>

            <!-- 4. Easy Returns -->
            <div class="ubuyee-whyus-item">
                <div class="ubuyee-whyus-halo">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#FF6B00" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="1 4 1 10 7 10"></polyline>
                        <polyline points="23 20 23 14 17 14"></polyline>
                        <path d="M20.49 9A9 9 0 0 0 5.64 5.64L1 10m22 4l-4.64 4.36A9 9 0 0 1 3.51 15"></path>
                    </svg>
                </div>
                <h3 class="ubuyee-whyus-title">Easy Returns</h3>
                <p class="ubuyee-whyus-desc">Hassle-free within 7 days</p>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 6.5 BESTSELLING CATEGORIES SHOWCASE -->
<section style="padding: 72px 0; background: #FFFFFF; position: relative; overflow: hidden;" id="bestselling-categories">
    <!-- Bestselling Categories Dedicated Skeleton Loader -->
    <div class="section-skeleton-overlay" id="bestselling-cat-skeleton-loader" aria-hidden="true">
        <div class="container" style="width: 100%;">
            <div class="sk-sec-head-center">
                <div class="skeleton-shimmer sk-badge-center"></div>
                <div class="skeleton-shimmer sk-title-center"></div>
                <div class="skeleton-shimmer sk-subtitle-center"></div>
            </div>
            <div class="sk-bestselling-grid">
                <?php for ($skB = 0; $skB < 4; $skB++): ?>
                    <div class="skeleton-shimmer sk-bestselling-card"></div>
                <?php endfor; ?>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="section-head animate-reveal" style="text-align: center; margin-bottom: 44px;">
            <div class="section-eyebrow" style="color: #FF6B00; font-size: 13px; font-weight: 800; letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 8px;">
                TOP CATEGORIES
            </div>
            <h2 class="section-title" style="font-size: 34px; font-weight: 800; color: #0F172A; letter-spacing: -0.02em; margin-bottom: 10px; line-height: 1.25;">
                Bestselling Categories
            </h2>
            <p class="section-subtitle" style="font-size: 15px; color: #64748B; margin: 0 auto; max-width: 620px; line-height: 1.55;">
                Explore our most popular tech categories, handpicked for you.
            </p>
        </div>

        <style>
        .bestselling-cat-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }
        .bestselling-cat-card {
            background: #FFFFFF;
            border: 1px solid #EDF2F7;
            border-radius: 20px;
            padding: 24px 20px 20px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            text-decoration: none;
            position: relative;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .bestselling-cat-card:hover {
            transform: translateY(-4px);
            border-color: #CBD5E1;
            box-shadow: 0 14px 30px -4px rgba(15, 23, 42, 0.08);
        }
        .bestselling-cat-info {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 110px;
            z-index: 2;
        }
        .bestselling-cat-title {
            font-size: 18px;
            font-weight: 800;
            color: #0F172A;
            margin: 0 0 6px 0;
            letter-spacing: -0.015em;
            transition: color 0.2s ease;
        }
        .bestselling-cat-card:hover .bestselling-cat-title {
            color: #FF6B00;
        }
        .bestselling-cat-desc {
            font-size: 12.5px;
            color: #64748B;
            margin: 0;
            line-height: 1.45;
            font-weight: 500;
        }
        .bestselling-cat-btn {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #FFFFFF;
            border: 1px solid #F1F5F9;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-top: 16px;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            color: #FF6B00;
        }
        .bestselling-cat-card:hover .bestselling-cat-btn {
            background: #FF6B00;
            border-color: #FF6B00;
            color: #FFFFFF;
            transform: scale(1.08) translateX(2px);
            box-shadow: 0 4px 12px rgba(255, 107, 0, 0.35);
        }
        .bestselling-cat-btn svg {
            transition: stroke 0.25s ease;
        }
        .bestselling-cat-card:hover .bestselling-cat-btn svg {
            stroke: #FFFFFF;
        }
        .bestselling-cat-img-wrap {
            width: 125px;
            height: 120px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            position: relative;
        }
        .bestselling-cat-img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1);
            filter: drop-shadow(0 4px 10px rgba(0, 0, 0, 0.06));
        }
        .bestselling-cat-card:hover .bestselling-cat-img {
            transform: scale(1.08);
        }
        @media (max-width: 1100px) {
            .bestselling-cat-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 18px;
            }
        }
        @media (max-width: 640px) {
            #bestselling-categories {
                padding: 44px 0 !important;
            }
            #bestselling-categories .section-title {
                font-size: 26px !important;
            }
            #bestselling-categories .section-head {
                margin-bottom: 26px !important;
            }
            .bestselling-cat-grid {
                grid-template-columns: 1fr;
                gap: 14px;
            }
            .bestselling-cat-card {
                padding: 18px 16px;
            }
            .bestselling-cat-img-wrap {
                width: 95px;
                height: 95px;
            }
        }
        @media (max-width: 400px) {
            .bestselling-cat-card {
                padding: 14px 12px;
                gap: 10px;
            }
            .bestselling-cat-img-wrap {
                width: 76px;
                height: 76px;
            }
            .bestselling-cat-title {
                font-size: 16px;
            }
            .bestselling-cat-desc {
                font-size: 11.5px;
            }
        }
        </style>

        <div class="bestselling-cat-grid">
            <?php if (!empty($topCategories)): ?>
                <?php foreach ($topCategories as $card): ?>
                    <?php 
                        $cardTitle = !empty($card->title) ? $card->title : ($card->category_name ?? 'Category');
                        $cardSubtitle = $card->subtitle ?? '';
                        $cardUrl = !empty($card->custom_url) 
                            ? $card->custom_url 
                            : (!empty($card->category_slug) ? url('/products?category=' . urlencode($card->category_slug)) : url('/products'));
                        $cardImage = !empty($card->image) ? asset($card->image) : asset('/assets/images/bestselling/cat_laptop.png');
                    ?>
                    <a href="<?= htmlspecialchars($cardUrl) ?>" class="bestselling-cat-card">
                        <div class="bestselling-cat-info">
                            <div>
                                <h3 class="bestselling-cat-title"><?= htmlspecialchars($cardTitle) ?></h3>
                                <?php if (!empty($cardSubtitle)): ?>
                                    <p class="bestselling-cat-desc"><?= htmlspecialchars($cardSubtitle) ?></p>
                                <?php endif; ?>
                            </div>
                            <div class="bestselling-cat-btn" aria-hidden="true">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#FF6B00" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                            </div>
                        </div>
                        <div class="bestselling-cat-img-wrap">
                            <img src="<?= htmlspecialchars($cardImage) ?>" alt="<?= htmlspecialchars($cardTitle) ?>" class="bestselling-cat-img" loading="lazy">
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Fallback defaults if top_categories is empty -->
                <a href="<?= url('/products?category=laptop') ?>" class="bestselling-cat-card">
                    <div class="bestselling-cat-info">
                        <div>
                            <h3 class="bestselling-cat-title">Laptops</h3>
                            <p class="bestselling-cat-desc">Work. Create. Play.</p>
                        </div>
                        <div class="bestselling-cat-btn">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#FF6B00" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                        </div>
                    </div>
                    <div class="bestselling-cat-img-wrap">
                        <img src="<?= htmlspecialchars(asset('/assets/images/bestselling/cat_laptop.png')) ?>" alt="Laptops" class="bestselling-cat-img" loading="lazy">
                    </div>
                </a>
                <a href="<?= url('/products?category=smartphone') ?>" class="bestselling-cat-card">
                    <div class="bestselling-cat-info">
                        <div>
                            <h3 class="bestselling-cat-title">Smartphones</h3>
                            <p class="bestselling-cat-desc">Capture. Connect. Do more.</p>
                        </div>
                        <div class="bestselling-cat-btn">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#FF6B00" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                        </div>
                    </div>
                    <div class="bestselling-cat-img-wrap">
                        <img src="<?= htmlspecialchars(asset('/assets/images/bestselling/cat_smartphone.png')) ?>" alt="Smartphones" class="bestselling-cat-img" loading="lazy">
                    </div>
                </a>
                <a href="<?= url('/products?category=accessories') ?>" class="bestselling-cat-card">
                    <div class="bestselling-cat-info">
                        <div>
                            <h3 class="bestselling-cat-title">Accessories</h3>
                            <p class="bestselling-cat-desc">Small things. Big difference.</p>
                        </div>
                        <div class="bestselling-cat-btn">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#FF6B00" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                        </div>
                    </div>
                    <div class="bestselling-cat-img-wrap">
                        <img src="<?= htmlspecialchars(asset('/assets/images/bestselling/cat_accessories.png')) ?>" alt="Accessories" class="bestselling-cat-img" loading="lazy">
                    </div>
                </a>
                <a href="<?= url('/products?category=tv') ?>" class="bestselling-cat-card">
                    <div class="bestselling-cat-info">
                        <div>
                            <h3 class="bestselling-cat-title">TV's</h3>
                            <p class="bestselling-cat-desc">Cinematic view. Pure clarity.</p>
                        </div>
                        <div class="bestselling-cat-btn">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#FF6B00" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                        </div>
                    </div>
                    <div class="bestselling-cat-img-wrap">
                        <img src="<?= htmlspecialchars(asset('/assets/images/bestselling/cat_tv.png')) ?>" alt="TV's" class="bestselling-cat-img" loading="lazy">
                    </div>
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- 7. TRUST & SOCIAL PROOF METRICS -->
<section style="padding: 10px 0 60px 0; background: #FFFFFF; position: relative; overflow: hidden;" id="trust">
    <!-- Trust Metrics Dedicated Skeleton Loader -->
    <div class="section-skeleton-overlay" id="trust-skeleton-loader" style="padding: 10px 0 60px 0; background: #FFFFFF;" aria-hidden="true">
        <div class="container" style="width: 100%;">
            <div class="sk-trust-banner">
                <?php for ($skT = 0; $skT < 4; $skT++): ?>
                    <div class="sk-trust-item">
                        <div class="skeleton-shimmer sk-trust-icon"></div>
                        <div class="sk-trust-text">
                            <div class="skeleton-shimmer sk-trust-title"></div>
                            <div class="skeleton-shimmer sk-trust-desc"></div>
                        </div>
                    </div>
                    <?php if ($skT < 3): ?>
                        <div class="sk-trust-divider"></div>
                    <?php endif; ?>
                <?php endfor; ?>
            </div>
        </div>
    </div>
    <div class="container">
        <style>
        .trust-feature-banner {
            background: #FFFDF8;
            border: 1px solid #F6EBE2;
            border-radius: 22px;
            padding: 30px 42px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 20px -2px rgba(255, 107, 0, 0.04), 0 2px 8px rgba(15, 23, 42, 0.02);
        }
        .trust-feature-item {
            display: flex;
            align-items: center;
            gap: 16px;
            flex: 1;
            justify-content: center;
        }
        .trust-feature-icon {
            width: 58px;
            height: 58px;
            min-width: 58px;
            border-radius: 50%;
            background: #FFFFFF;
            border: 1px solid #FDF0E6;
            box-shadow: 0 6px 18px rgba(255, 107, 0, 0.10), 0 2px 6px rgba(0, 0, 0, 0.03);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.25s ease;
        }
        .trust-feature-item:hover .trust-feature-icon {
            transform: scale(1.08);
            box-shadow: 0 8px 22px rgba(255, 107, 0, 0.18);
        }
        .trust-feature-text {
            display: flex;
            flex-direction: column;
        }
        .trust-feature-title {
            font-size: 21px;
            font-weight: 800;
            color: #0F172A;
            line-height: 1.15;
            letter-spacing: -0.02em;
            font-family: var(--font-display, inherit);
        }
        .trust-feature-desc {
            font-size: 13px;
            font-weight: 500;
            color: #64748B;
            margin-top: 4px;
            line-height: 1.25;
        }
        .trust-feature-divider {
            width: 1px;
            height: 48px;
            background: #EFE4D8;
            margin: 0 16px;
            flex-shrink: 0;
        }
        @media (max-width: 1024px) {
            .trust-feature-banner {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 24px 20px;
                padding: 24px 20px;
            }
            .trust-feature-divider {
                display: none;
            }
            .trust-feature-item {
                justify-content: flex-start;
            }
        }
        @media (max-width: 600px) {
            .trust-feature-banner {
                grid-template-columns: 1fr;
                gap: 16px;
                padding: 18px 14px;
            }
        }
        @media (max-width: 400px) {
            .trust-feature-banner {
                padding: 14px 12px;
                gap: 12px;
            }
            .trust-feature-icon {
                width: 46px;
                height: 46px;
                min-width: 46px;
            }
            .trust-feature-title {
                font-size: 17px;
            }
            .trust-feature-desc {
                font-size: 11.5px;
            }
        }
        </style>

        <div class="trust-feature-banner">
            <!-- 1. Happy Customers -->
            <div class="trust-feature-item">
                <div class="trust-feature-icon">
                    <svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="#FF6B00" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>
                <div class="trust-feature-text">
                    <div class="trust-feature-title">15,000+</div>
                    <div class="trust-feature-desc">Happy Customers</div>
                </div>
            </div>

            <div class="trust-feature-divider"></div>

            <!-- 2. Customer Rating -->
            <div class="trust-feature-item">
                <div class="trust-feature-icon">
                    <svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="#FF6B00" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                    </svg>
                </div>
                <div class="trust-feature-text">
                    <div class="trust-feature-title">4.9/5</div>
                    <div class="trust-feature-desc">Customer Rating</div>
                </div>
            </div>

            <div class="trust-feature-divider"></div>

            <!-- 3. Original Products -->
            <div class="trust-feature-item">
                <div class="trust-feature-icon">
                    <svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="#FF6B00" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    </svg>
                </div>
                <div class="trust-feature-text">
                    <div class="trust-feature-title">100%</div>
                    <div class="trust-feature-desc">Original Products</div>
                </div>
            </div>

            <div class="trust-feature-divider"></div>

            <!-- 4. Easy Returns -->
            <div class="trust-feature-item">
                <div class="trust-feature-icon">
                    <svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="#FF6B00" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 12a9 9 0 1 1-9-9c2.52 0 4.93 1 6.74 2.74L21 8"/>
                        <polyline points="21 3 21 8 16 8"/>
                    </svg>
                </div>
                <div class="trust-feature-text">
                    <div class="trust-feature-title">7 Days</div>
                    <div class="trust-feature-desc">Easy Returns</div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if ($isReviewsActive): ?>
<!-- 8. CUSTOMER REVIEWS & FEEDBACK -->
<section style="padding: 72px 0; background: #FFFFFF; position: relative; overflow: hidden;" id="reviews">
    <!-- Reviews Dedicated Skeleton Loader -->
    <div class="section-skeleton-overlay" id="reviews-skeleton-loader" aria-hidden="true">
        <div class="container" style="width: 100%;">
            <div class="sk-sec-head-center">
                <div class="skeleton-shimmer sk-badge-center"></div>
                <div class="skeleton-shimmer sk-title-center"></div>
                <div class="skeleton-shimmer sk-subtitle-center"></div>
            </div>
            <div class="sk-reviews-grid">
                <?php for ($skR = 0; $skR < 3; $skR++): ?>
                    <div class="sk-review-card">
                        <div class="skeleton-shimmer sk-review-stars"></div>
                        <div class="skeleton-shimmer sk-review-text-1"></div>
                        <div class="skeleton-shimmer sk-review-text-2"></div>
                        <div class="sk-review-user">
                            <div class="skeleton-shimmer sk-review-avatar"></div>
                            <div class="skeleton-shimmer sk-review-name"></div>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
        </div>
    </div>
    <div class="container">
        <?php
            // 1. Initial 4 fake reviews matching user's design & screenshot (no DB storage required)
            $fakeReviews = [
                [
                    'customer_name' => 'Rohit Hasan',
                    'rating' => 5,
                    'comment' => 'Amazing experience! The product arrived earlier than expected and works perfectly.',
                    'avatar' => asset('/assets/images/reviews/avatar_rohit.jpg'),
                    'is_real' => false,
                ],
                [
                    'customer_name' => 'Samiya Akter',
                    'rating' => 5,
                    'comment' => 'Best tech store in BD. Genuine products and excellent customer support. Highly recommended!',
                    'avatar' => asset('/assets/images/reviews/avatar_samiya.jpg'),
                    'is_real' => false,
                ],
                [
                    'customer_name' => 'Tariq Ahmed',
                    'rating' => 5,
                    'comment' => 'Love the clean design and easy checkout process. Will definitely shop again.',
                    'avatar' => asset('/assets/images/reviews/avatar_tariq.jpg'),
                    'is_real' => false,
                ],
                [
                    'customer_name' => 'Fahim Rahman',
                    'rating' => 5,
                    'comment' => 'Super fast delivery and great prices. My MacBook works perfectly!',
                    'avatar' => asset('/assets/images/reviews/avatar_fahim.jpg'),
                    'is_real' => false,
                ],
            ];

            // 2. Real approved reviews from database (approved by admin)
            $realReviewsList = [];
            if (!empty($reviews)) {
                foreach ($reviews as $rev) {
                    $realReviewsList[] = [
                        'customer_name' => $rev->customer_name ?: 'Verified Customer',
                        'rating' => min(5, max(1, (int) ($rev->rating ?: 5))),
                        'comment' => $rev->comment ?: 'Great product and quick delivery.',
                        'avatar' => !empty($rev->user_avatar) ? asset($rev->user_avatar) : null,
                        'is_real' => true,
                    ];
                }
            }

            $realCount = count($realReviewsList);

            // 3. Dynamic replacement logic:
            // - Initially 4 fake reviews show
            // - When 1 real review is approved, it replaces 1 fake review (1 real + 3 fake)
            // - When 2 real reviews are approved, they replace 2 fake reviews (2 real + 2 fake)
            // - When 3 real reviews are approved, they replace 3 fake reviews (3 real + 1 fake)
            // - When 4 real reviews are approved, all 4 fake reviews are replaced (4 real + 0 fake)
            // - When > 4 real reviews are approved, all real reviews are shown with smooth infinite moving animation!
            $displayReviews = [];
            $isMarqueeActive = false;

            if ($realCount === 0) {
                $displayReviews = $fakeReviews;
            } elseif ($realCount === 1) {
                $displayReviews = [
                    $realReviewsList[0],
                    $fakeReviews[1],
                    $fakeReviews[2],
                    $fakeReviews[3]
                ];
            } elseif ($realCount === 2) {
                $displayReviews = [
                    $realReviewsList[0],
                    $realReviewsList[1],
                    $fakeReviews[2],
                    $fakeReviews[3]
                ];
            } elseif ($realCount === 3) {
                $displayReviews = [
                    $realReviewsList[0],
                    $realReviewsList[1],
                    $realReviewsList[2],
                    $fakeReviews[3]
                ];
            } elseif ($realCount === 4) {
                $displayReviews = array_slice($realReviewsList, 0, 4);
            } else {
                $displayReviews = $realReviewsList;
                $isMarqueeActive = true;
            }

            $avatarGradients = [
                'linear-gradient(135deg, #FF6B00 0%, #FF8A00 100%)',
                'linear-gradient(135deg, #0EA5E9 0%, #0284C7 100%)',
                'linear-gradient(135deg, #8B5CF6 0%, #6D28D9 100%)',
                'linear-gradient(135deg, #10B981 0%, #059669 100%)',
                'linear-gradient(135deg, #EC4899 0%, #BE185D 100%)',
            ];
        ?>

        <!-- Section Header Matching Screenshot -->
        <div style="text-align: center; margin-bottom: 42px;">
            <div style="color: #FF6B00; font-size: 12.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 8px;">
                WHAT OUR CUSTOMERS SAY
            </div>
            <h2 style="font-size: 34px; font-weight: 800; color: #0F172A; margin: 0 0 10px 0; letter-spacing: -0.02em;">
                Trusted by Thousands
            </h2>
            <p style="font-size: 15px; color: #64748B; margin: 0 auto; max-width: 620px; line-height: 1.5; font-weight: 500;">
                Real reviews from real customers, because your trust matters.
            </p>
        </div>

        <style>
        .customer-feedback-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 22px;
        }
        .customer-feedback-card {
            background: #FFFFFF;
            border: 1px solid #EDF2F7;
            border-radius: 20px;
            padding: 28px 24px 22px 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.03);
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            min-height: 220px;
        }
        .customer-feedback-card:hover {
            transform: translateY(-5px);
            border-color: #CBD5E1;
            box-shadow: 0 14px 28px -4px rgba(15, 23, 42, 0.08);
        }
        .customer-feedback-stars {
            display: flex;
            align-items: center;
            gap: 4px;
            margin-bottom: 14px;
        }
        .customer-feedback-text {
            font-size: 13.5px;
            color: #475569;
            line-height: 1.6;
            margin: 0 0 24px 0;
            font-weight: 450;
            flex-grow: 1;
        }
        .customer-feedback-author {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: auto;
        }
        .customer-feedback-avatar {
            width: 44px;
            height: 44px;
            min-width: 44px;
            border-radius: 50%;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            border: 2px solid #FFFFFF;
            background: #F1F5F9;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .customer-feedback-avatar-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .customer-feedback-avatar-fallback {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FFFFFF;
            font-size: 16px;
            font-weight: 700;
        }
        .customer-feedback-name {
            font-size: 15px;
            font-weight: 700;
            color: #0F172A;
            line-height: 1.25;
            letter-spacing: -0.01em;
        }

        /* Marquee Ticker Moving Animation (> 4 Real Reviews on Desktop) */
        .customer-feedback-marquee-wrap {
            overflow: hidden;
            position: relative;
            width: 100%;
            padding: 10px 0;
            mask-image: linear-gradient(to right, transparent, black 3%, black 97%, transparent);
            -webkit-mask-image: linear-gradient(to right, transparent, black 3%, black 97%, transparent);
        }
        .customer-feedback-marquee-track {
            display: flex;
            gap: 22px;
            width: max-content;
            animation: feedbackAutoScroll 38s linear infinite;
        }
        .customer-feedback-marquee-wrap:hover .customer-feedback-marquee-track {
            animation-play-state: paused;
        }
        .customer-feedback-marquee-track .customer-feedback-card {
            width: 310px;
            flex-shrink: 0;
        }
        @keyframes feedbackAutoScroll {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(-50%);
            }
        }

        /* Reviews Responsive Wrappers: Desktop vs Mobile */
        .reviews-desktop-wrapper {
            display: block;
        }
        .reviews-mobile-wrapper {
            display: none;
        }

        @media (max-width: 1100px) {
            .customer-feedback-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 18px;
            }
        }
        @media (max-width: 768px) {
            #reviews {
                padding: 48px 0 !important;
            }
            #reviews .section-title {
                font-size: 26px !important;
            }
            #reviews .section-head {
                margin-bottom: 26px !important;
            }
            .reviews-desktop-wrapper {
                display: none !important;
            }
            .reviews-mobile-wrapper {
                display: block !important;
                width: 100%;
                overflow: hidden;
            }
            /* On mobile: keep reviews in a continuous horizontal ROW, not a column */
            .mobile-reviews-wrap {
                overflow: hidden !important;
                position: relative !important;
                width: 100vw !important;
                margin-left: calc(-50vw + 50%) !important;
                padding: 10px 0 !important;
                mask-image: linear-gradient(to right, transparent 0%, black 5%, black 95%, transparent 100%);
                -webkit-mask-image: linear-gradient(to right, transparent 0%, black 5%, black 95%, transparent 100%);
            }
            .mobile-reviews-track {
                display: flex !important;
                flex-direction: row !important;
                flex-wrap: nowrap !important;
                gap: 16px !important;
                width: max-content !important;
                animation: mobileReviewsScroll 28s linear infinite !important;
                will-change: transform;
                padding: 0 16px;
            }
            .mobile-reviews-track.is-paused,
            .mobile-reviews-wrap:hover .mobile-reviews-track,
            .mobile-reviews-wrap:active .mobile-reviews-track {
                animation-play-state: paused !important;
            }
            .mobile-reviews-track .customer-feedback-card {
                width: 275px !important;
                min-width: 275px !important;
                max-width: 275px !important;
                flex-shrink: 0 !important;
                padding: 22px 18px 18px !important;
                border-radius: 18px !important;
                background: #FFFFFF !important;
                border: 1px solid #EDF2F7 !important;
                box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04) !important;
                min-height: 200px !important;
                display: flex !important;
                flex-direction: column !important;
                justify-content: space-between !important;
            }
            .mobile-reviews-track .customer-feedback-text {
                font-size: 13.5px !important;
                margin-bottom: 18px !important;
                line-height: 1.5 !important;
            }
        }
        @keyframes mobileReviewsScroll {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(-33.333333%);
            }
        }
        </style>

        <!-- 1. Desktop Reviews Display (Preserving 4-Card Grid or Desktop Marquee) -->
        <div class="reviews-desktop-wrapper">
            <?php if ($isMarqueeActive): ?>
                <!-- Continuous Moving Marquee Animation (Triggered on Desktop when real reviews > 4) -->
                <div class="customer-feedback-marquee-wrap">
                    <div class="customer-feedback-marquee-track">
                        <?php 
                            // Duplicate array once for seamless infinite loop
                            $loopReviews = array_merge($displayReviews, $displayReviews);
                        ?>
                        <?php foreach ($loopReviews as $idx => $revItem): 
                            $rRating = (int) ($revItem['rating'] ?? 5);
                            $rName = $revItem['customer_name'] ?? 'Customer';
                            $rComment = $revItem['comment'] ?? '';
                            $rAvatar = $revItem['avatar'] ?? null;
                        ?>
                            <div class="customer-feedback-card">
                                <div class="customer-feedback-stars" aria-label="<?= $rRating ?> out of 5 stars">
                                    <?php for ($s = 1; $s <= 5; $s++): ?>
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="<?= $s <= $rRating ? '#FF8A00' : '#E2E8F0' ?>" stroke="<?= $s <= $rRating ? '#FF8A00' : '#CBD5E1' ?>" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                                        </svg>
                                    <?php endfor; ?>
                                </div>

                                <p class="customer-feedback-text">
                                    &ldquo;<?= htmlspecialchars($rComment) ?>&rdquo;
                                </p>

                                <div class="customer-feedback-author">
                                    <div class="customer-feedback-avatar">
                                        <?php if (!empty($rAvatar)): ?>
                                            <img src="<?= htmlspecialchars($rAvatar) ?>" alt="<?= htmlspecialchars($rName) ?>" class="customer-feedback-avatar-img" loading="lazy" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                            <div class="customer-feedback-avatar-fallback" style="display: none; background: <?= $avatarGradients[$idx % count($avatarGradients)] ?>;">
                                                <?= strtoupper(substr($rName, 0, 1)) ?>
                                            </div>
                                        <?php else: ?>
                                            <div class="customer-feedback-avatar-fallback" style="background: <?= $avatarGradients[$idx % count($avatarGradients)] ?>;">
                                                <?= strtoupper(substr($rName, 0, 1)) ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="customer-feedback-name">
                                        <?= htmlspecialchars($rName) ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php else: ?>
                <!-- Static 4 Cards Grid (Desktop View) -->
                <div class="customer-feedback-grid">
                    <?php foreach ($displayReviews as $idx => $revItem): 
                        $rRating = (int) ($revItem['rating'] ?? 5);
                        $rName = $revItem['customer_name'] ?? 'Customer';
                        $rComment = $revItem['comment'] ?? '';
                        $rAvatar = $revItem['avatar'] ?? null;
                    ?>
                        <div class="customer-feedback-card">
                            <div class="customer-feedback-stars" aria-label="<?= $rRating ?> out of 5 stars">
                                <?php for ($s = 1; $s <= 5; $s++): ?>
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="<?= $s <= $rRating ? '#FF8A00' : '#E2E8F0' ?>" stroke="<?= $s <= $rRating ? '#FF8A00' : '#CBD5E1' ?>" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                                    </svg>
                                <?php endfor; ?>
                            </div>

                            <p class="customer-feedback-text">
                                &ldquo;<?= htmlspecialchars($rComment) ?>&rdquo;
                            </p>

                            <div class="customer-feedback-author">
                                <div class="customer-feedback-avatar">
                                    <?php if (!empty($rAvatar)): ?>
                                        <img src="<?= htmlspecialchars($rAvatar) ?>" alt="<?= htmlspecialchars($rName) ?>" class="customer-feedback-avatar-img" loading="lazy" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        <div class="customer-feedback-avatar-fallback" style="display: none; background: <?= $avatarGradients[$idx % count($avatarGradients)] ?>;">
                                            <?= strtoupper(substr($rName, 0, 1)) ?>
                                        </div>
                                    <?php else: ?>
                                        <div class="customer-feedback-avatar-fallback" style="background: <?= $avatarGradients[$idx % count($avatarGradients)] ?>;">
                                            <?= strtoupper(substr($rName, 0, 1)) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="customer-feedback-name">
                                    <?= htmlspecialchars($rName) ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- 2. Mobile Reviews Display: Horizontal Moving Row when > 1 review, never column -->
        <div class="reviews-mobile-wrapper">
            <?php if (count($displayReviews) > 1): ?>
                <div class="customer-feedback-marquee-wrap mobile-reviews-wrap">
                    <div class="customer-feedback-marquee-track mobile-reviews-track" id="mobileReviewsTrack">
                        <?php 
                            // Tripled array for completely seamless infinite loop on mobile
                            $mobileLoopReviews = array_merge($displayReviews, $displayReviews, $displayReviews);
                        ?>
                        <?php foreach ($mobileLoopReviews as $mIdx => $revItem): 
                            $rRating = (int) ($revItem['rating'] ?? 5);
                            $rName = $revItem['customer_name'] ?? 'Customer';
                            $rComment = $revItem['comment'] ?? '';
                            $rAvatar = $revItem['avatar'] ?? null;
                        ?>
                            <div class="customer-feedback-card">
                                <div class="customer-feedback-stars" aria-label="<?= $rRating ?> out of 5 stars">
                                    <?php for ($s = 1; $s <= 5; $s++): ?>
                                        <svg width="17" height="17" viewBox="0 0 24 24" fill="<?= $s <= $rRating ? '#FF8A00' : '#E2E8F0' ?>" stroke="<?= $s <= $rRating ? '#FF8A00' : '#CBD5E1' ?>" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                                        </svg>
                                    <?php endfor; ?>
                                </div>

                                <p class="customer-feedback-text">
                                    &ldquo;<?= htmlspecialchars($rComment) ?>&rdquo;
                                </p>

                                <div class="customer-feedback-author">
                                    <div class="customer-feedback-avatar">
                                        <?php if (!empty($rAvatar)): ?>
                                            <img src="<?= htmlspecialchars($rAvatar) ?>" alt="<?= htmlspecialchars($rName) ?>" class="customer-feedback-avatar-img" loading="lazy" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                            <div class="customer-feedback-avatar-fallback" style="display: none; background: <?= $avatarGradients[$mIdx % count($avatarGradients)] ?>;">
                                                <?= strtoupper(substr($rName, 0, 1)) ?>
                                            </div>
                                        <?php else: ?>
                                            <div class="customer-feedback-avatar-fallback" style="background: <?= $avatarGradients[$mIdx % count($avatarGradients)] ?>;">
                                                <?= strtoupper(substr($rName, 0, 1)) ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="customer-feedback-name">
                                        <?= htmlspecialchars($rName) ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php else: ?>
                <!-- Single Review Card on Mobile (Centered, no movement needed) -->
                <div style="max-width: 320px; margin: 0 auto;">
                    <?php foreach ($displayReviews as $mIdx => $revItem): 
                        $rRating = (int) ($revItem['rating'] ?? 5);
                        $rName = $revItem['customer_name'] ?? 'Customer';
                        $rComment = $revItem['comment'] ?? '';
                        $rAvatar = $revItem['avatar'] ?? null;
                    ?>
                        <div class="customer-feedback-card" style="box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);">
                            <div class="customer-feedback-stars" aria-label="<?= $rRating ?> out of 5 stars">
                                <?php for ($s = 1; $s <= 5; $s++): ?>
                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="<?= $s <= $rRating ? '#FF8A00' : '#E2E8F0' ?>" stroke="<?= $s <= $rRating ? '#FF8A00' : '#CBD5E1' ?>" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                                    </svg>
                                <?php endfor; ?>
                            </div>
                            <p class="customer-feedback-text">&ldquo;<?= htmlspecialchars($rComment) ?>&rdquo;</p>
                            <div class="customer-feedback-author">
                                <div class="customer-feedback-avatar">
                                    <?php if (!empty($rAvatar)): ?>
                                        <img src="<?= htmlspecialchars($rAvatar) ?>" alt="<?= htmlspecialchars($rName) ?>" class="customer-feedback-avatar-img" loading="lazy" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        <div class="customer-feedback-avatar-fallback" style="display: none; background: <?= $avatarGradients[0] ?>;">
                                            <?= strtoupper(substr($rName, 0, 1)) ?>
                                        </div>
                                    <?php else: ?>
                                        <div class="customer-feedback-avatar-fallback" style="background: <?= $avatarGradients[0] ?>;">
                                            <?= strtoupper(substr($rName, 0, 1)) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="customer-feedback-name"><?= htmlspecialchars($rName) ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <script>
        (function() {
            var mTrack = document.getElementById('mobileReviewsTrack');
            if (mTrack) {
                mTrack.addEventListener('touchstart', function() {
                    mTrack.classList.add('is-paused');
                }, { passive: true });
                mTrack.addEventListener('touchend', function() {
                    mTrack.classList.remove('is-paused');
                }, { passive: true });
            }
        })();
        </script>
    </div>
</section>
<?php endif; ?>

<!-- 10.5 SHOP TOP BRANDS SHOWCASE -->
<section style="padding: 72px 0; background: #FFFFFF; border-top: 1px solid #F1F5F9; position: relative; overflow: hidden;" id="top-brands">
    <!-- Top Brands Dedicated Skeleton Loader -->
    <div class="section-skeleton-overlay" id="brands-skeleton-loader" aria-hidden="true">
        <div class="container" style="width: 100%;">
            <div class="sk-sec-head-center">
                <div class="skeleton-shimmer sk-badge-center"></div>
                <div class="skeleton-shimmer sk-title-center"></div>
                <div class="skeleton-shimmer sk-subtitle-center"></div>
            </div>
            <div class="sk-brands-grid">
                <?php for ($skBr = 0; $skBr < 6; $skBr++): ?>
                    <div class="skeleton-shimmer sk-brand-pill"></div>
                <?php endfor; ?>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="section-head animate-reveal" style="text-align: center; margin-bottom: 40px;">
            <div class="section-eyebrow" style="color: #FF6B00; font-size: 13px; font-weight: 800; letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 8px;">
                TRUSTED BRANDS
            </div>
            <h2 class="section-title" style="font-size: 34px; font-weight: 800; color: #0F172A; letter-spacing: -0.02em; margin-bottom: 10px; line-height: 1.25;">
                Shop Top Brands
            </h2>
            <p class="section-subtitle" style="font-size: 15px; color: #64748B; margin: 0 auto; max-width: 620px; line-height: 1.55;">
                Get the best from the world's leading tech brands.
            </p>
        </div>

        <style>
        .brands-showcase-container {
            width: 100%;
            position: relative;
        }
        .brands-static-grid {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: clamp(16px, 3vw, 48px);
            flex-wrap: nowrap;
            padding: 16px 0;
            max-width: 1080px;
            margin: 0 auto;
            width: 100%;
        }
        .brands-marquee-wrap {
            overflow: hidden;
            position: relative;
            width: 100%;
            padding: 16px 0;
            mask-image: linear-gradient(to right, transparent, black 4%, black 96%, transparent);
            -webkit-mask-image: linear-gradient(to right, transparent, black 4%, black 96%, transparent);
        }
        .brands-marquee-track {
            display: flex;
            align-items: center;
            gap: 48px;
            width: max-content;
            animation: brandsAutoScroll 30s linear infinite;
        }
        .brands-marquee-wrap:hover .brands-marquee-track {
            animation-play-state: paused;
        }
        @keyframes brandsAutoScroll {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(-50%);
            }
        }
        .brand-showcase-item {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 36px;
            padding: 4px 6px;
            cursor: default;
            user-select: none;
            transition: all 0.25s ease;
            flex-shrink: 0;
            opacity: 0.72;
        }
        .brand-showcase-item:hover {
            opacity: 1;
            transform: translateY(-2px);
        }
        .brand-showcase-img {
            max-height: 24px;
            max-width: 90px;
            width: auto;
            height: auto;
            object-fit: contain;
            display: block;
            pointer-events: none;
            user-select: none;
            filter: brightness(0.48) contrast(1.1);
            transition: filter 0.25s ease, opacity 0.25s ease;
        }
        .brand-showcase-item:hover .brand-showcase-img {
            filter: brightness(0.18) contrast(1.2);
        }
        @media (max-width: 992px) {
            .brands-static-grid {
                gap: 24px;
                overflow-x: auto;
                justify-content: flex-start;
                padding-left: 16px;
                padding-right: 16px;
                scrollbar-width: none;
                -ms-overflow-style: none;
            }
            .brands-static-grid::-webkit-scrollbar {
                display: none;
            }
        }
        @media (max-width: 768px) {
            .brands-static-grid {
                gap: 20px;
            }
            .brands-marquee-track {
                gap: 32px;
            }
            .brand-showcase-item {
                height: 30px;
                padding: 2px 4px;
            }
            .brand-showcase-img {
                max-height: 20px;
                max-width: 75px;
            }
        }
        @media (max-width: 640px) {
            #top-brands {
                padding: 44px 0 !important;
            }
        }
        .show-mobile-brands {
            display: none !important;
        }
        .hide-mobile-brands {
            display: flex !important;
        }
        @media (max-width: 768px) {
            .show-mobile-brands {
                display: block !important;
            }
            .hide-mobile-brands {
                display: none !important;
            }
        }
        </style>

        <div class="brands-showcase-container">
            <?php 
                // Only brands that have a logo/icon uploaded are displayed in this section (no text names)
                $activeBrandList = array_values(array_filter($brands ?? [], function($b) {
                    return !empty($b->logo);
                }));
                $brandTotal = count($activeBrandList);
                $isDesktopMarquee = ($brandTotal > 8);
                $isMobileMarquee = ($brandTotal > 5);
                $marqueeBrands = ($brandTotal > 0) ? array_merge($activeBrandList, $activeBrandList) : [];
            ?>

            <?php if ($brandTotal > 0): ?>
                <?php if ($isDesktopMarquee): ?>
                    <!-- Continuous Moving Marquee Animation (Triggered when brands > 8 on all devices) -->
                    <div class="brands-marquee-wrap">
                        <div class="brands-marquee-track">
                            <?php foreach ($marqueeBrands as $b): ?>
                                <div class="brand-showcase-item" title="<?= htmlspecialchars($b->name) ?>">
                                    <img src="<?= htmlspecialchars(asset($b->logo)) ?>" alt="<?= htmlspecialchars($b->name) ?>" class="brand-showcase-img" loading="lazy">
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php elseif ($isMobileMarquee): ?>
                    <!-- Hybrid: Static on Desktop (> 768px), Continuous Moving Marquee on Mobile (<= 768px when > 5 brands) -->
                    <div class="brands-static-grid hide-mobile-brands">
                        <?php foreach ($activeBrandList as $b): ?>
                            <div class="brand-showcase-item" title="<?= htmlspecialchars($b->name) ?>">
                                <img src="<?= htmlspecialchars(asset($b->logo)) ?>" alt="<?= htmlspecialchars($b->name) ?>" class="brand-showcase-img" loading="lazy">
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="brands-marquee-wrap show-mobile-brands">
                        <div class="brands-marquee-track">
                            <?php foreach ($marqueeBrands as $b): ?>
                                <div class="brand-showcase-item" title="<?= htmlspecialchars($b->name) ?>">
                                    <img src="<?= htmlspecialchars(asset($b->logo)) ?>" alt="<?= htmlspecialchars($b->name) ?>" class="brand-showcase-img" loading="lazy">
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Static Centered Row (When brands <= 5, static on all devices) -->
                    <div class="brands-static-grid">
                        <?php foreach ($activeBrandList as $b): ?>
                            <div class="brand-showcase-item" title="<?= htmlspecialchars($b->name) ?>">
                                <img src="<?= htmlspecialchars(asset($b->logo)) ?>" alt="<?= htmlspecialchars($b->name) ?>" class="brand-showcase-img" loading="lazy">
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <!-- Clean empty state for storefront -->
                <div style="text-align: center; padding: 24px; color: #94A3B8; font-size: 14px;">
                    <span>Official authorized partners showcase. Add brand logos in Admin Panel to display here.</span>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>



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

// Progressive Part-by-Part Section Skeleton Dismiss Handler
(function() {
    function hideSectionSkeletons() {
        var skeletons = document.querySelectorAll('.section-skeleton-overlay');
        skeletons.forEach(function(sk, idx) {
            setTimeout(function() {
                if (sk && !sk.classList.contains('is-hidden')) {
                    sk.classList.add('is-hidden');
                    setTimeout(function() {
                        sk.style.display = 'none';
                    }, 350);
                }
            }, idx * 40);
        });
    }
    if (document.readyState === 'complete') {
        setTimeout(hideSectionSkeletons, 180);
    } else {
        window.addEventListener('load', function() {
            setTimeout(hideSectionSkeletons, 180);
        });
        setTimeout(hideSectionSkeletons, 600);
    }
    window.hideAllSectionSkeletons = hideSectionSkeletons;
})();
</script>
</div>

