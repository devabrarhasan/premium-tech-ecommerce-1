<?php
/**
 * About Us Page — Minimalist, Professional & Premium Edition (Orange Accent)
 * 
 * @var string $pageTitle
 * @var string $metaDesc
 * @var array $breadcrumbs
 */
use App\Core\View;
$storeName = config('app.name', 'ubuyee');
?>

<style>
/* ==========================================================================
   ABOUT PAGE — MINIMALIST, REFINED & PROFESSIONAL RESPONSIVE UI/UX
   ========================================================================== */
.about-minimal-page {
    position: relative;
    background: #FFFFFF;
    color: #0F172A;
    padding-bottom: 80px;
    font-family: inherit;
    min-height: 80vh;
}

/* Skeleton Loading Overlay */
.about-skeleton-overlay {
    position: absolute;
    inset: 0;
    background: #FFFFFF;
    z-index: 40;
    pointer-events: none;
    transition: opacity 0.35s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.35s ease;
    overflow: hidden;
    padding-bottom: 80px;
}
.about-skeleton-overlay.is-hidden {
    opacity: 0 !important;
    visibility: hidden !important;
}
.sk-about-hero {
    padding: 72px 20px 56px;
    background: #FAFAFA;
    border-bottom: 1px solid #F1F5F9;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 16px;
}
.sk-about-pill { width: 140px; height: 26px; border-radius: 9999px; }
.sk-about-title-1 { width: clamp(220px, 45%, 460px); height: 40px; border-radius: 10px; }
.sk-about-title-2 { width: clamp(180px, 35%, 380px); height: 40px; border-radius: 10px; }
.sk-about-desc { width: clamp(240px, 60%, 620px); height: 20px; border-radius: 6px; }
.sk-about-actions { display: flex; gap: 12px; margin-top: 8px; flex-wrap: wrap; justify-content: center; }
.sk-about-btn { width: 150px; height: 44px; border-radius: 10px; }

.sk-about-metrics-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 40px;
}
.sk-metric-box { height: 90px; border-radius: 14px; }
.sk-about-mission-grid {
    display: grid;
    grid-template-columns: 1.1fr 0.9fr;
    gap: 32px;
}
.sk-mission-left { height: 320px; border-radius: 16px; }
.sk-mission-right { height: 320px; border-radius: 16px; }

@media (max-width: 900px) {
    .sk-about-hero { padding: 48px 16px 36px; }
    .sk-about-metrics-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; }
    .sk-about-mission-grid { grid-template-columns: 1fr; gap: 24px; }
}
@media (max-width: 480px) {
    .sk-about-hero { padding: 36px 14px 28px; }
    .sk-about-actions { width: 100%; flex-direction: column; align-items: stretch; }
    .sk-about-btn { width: 100%; }
    .sk-about-metrics-grid { grid-template-columns: 1fr; }
}

/* 1. Hero Section — Clean, Editorial & Spacious */
.about-hero-section {
    padding: 72px 0 56px;
    background: #FAFAFA;
    border-bottom: 1px solid #F1F5F9;
    position: relative;
}
.about-hero-inner {
    max-width: 780px;
    margin: 0 auto;
    text-align: center;
}
.about-pill-label {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 5px 14px;
    border-radius: 9999px;
    background: #FFF7ED;
    border: 1px solid #FFEDD5;
    color: #EA580C;
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    margin-bottom: 18px;
}
.about-pill-label::before {
    content: '';
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #EA580C;
}
.about-hero-title {
    font-size: clamp(26px, 5.2vw, 48px);
    font-weight: 800;
    letter-spacing: -0.03em;
    line-height: 1.18;
    color: #0F172A;
    margin: 0 0 16px;
    word-break: break-word;
}
.about-hero-title span.accent-orange {
    color: #EA580C;
}
.about-hero-desc {
    font-size: clamp(14px, 2.2vw, 16px);
    line-height: 1.7;
    color: #475569;
    max-width: 640px;
    margin: 0 auto 28px;
    padding: 0 6px;
}
.about-hero-actions {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    flex-wrap: wrap;
}
.btn-minimal-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: #EA580C;
    color: #FFFFFF !important;
    font-size: 14px;
    font-weight: 700;
    padding: 12px 24px;
    min-height: 44px;
    border-radius: 10px;
    text-decoration: none;
    transition: all 0.2s ease;
    box-shadow: 0 1px 3px rgba(234, 88, 12, 0.2);
    box-sizing: border-box;
}
.btn-minimal-primary:hover {
    background: #C2410C;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(234, 88, 12, 0.3);
}
.btn-minimal-secondary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: #FFFFFF;
    color: #334155 !important;
    font-size: 14px;
    font-weight: 600;
    padding: 12px 22px;
    min-height: 44px;
    border-radius: 10px;
    border: 1px solid #E2E8F0;
    text-decoration: none;
    transition: all 0.2s ease;
    box-sizing: border-box;
}
.btn-minimal-secondary:hover {
    background: #F8FAFC;
    border-color: #CBD5E1;
    color: #0F172A !important;
}

/* 2. Key Metrics Strip */
.about-metrics-strip {
    max-width: 1060px;
    margin: -24px auto 64px;
    padding: 0 20px;
    position: relative;
    z-index: 5;
}
.about-metrics-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
    overflow: hidden;
}
.about-metric-cell {
    padding: 24px 20px;
    text-align: center;
    border-right: 1px solid #F1F5F9;
    box-sizing: border-box;
}
.about-metric-cell:last-child {
    border-right: none;
}
.about-metric-num {
    font-size: clamp(24px, 3.5vw, 30px);
    font-weight: 800;
    color: #EA580C;
    letter-spacing: -0.02em;
    line-height: 1.15;
    margin-bottom: 4px;
}
.about-metric-label {
    font-size: 13px;
    font-weight: 700;
    color: #0F172A;
    margin-bottom: 2px;
}
.about-metric-sub {
    font-size: 11.5px;
    color: #64748B;
}

/* 3. Story & Standard (Editorial 2-Column) */
.about-section-container {
    max-width: 1060px;
    margin: 0 auto;
    padding: 0 20px;
}
.about-editorial-grid {
    display: grid;
    grid-template-columns: 1.1fr 0.9fr;
    gap: 48px;
    align-items: start;
    margin-bottom: 72px;
}
.about-narrative h2 {
    font-size: clamp(22px, 3vw, 28px);
    font-weight: 800;
    letter-spacing: -0.02em;
    color: #0F172A;
    margin: 0 0 16px;
}
.about-narrative p {
    font-size: 14.5px;
    line-height: 1.75;
    color: #475569;
    margin-bottom: 14px;
}
.about-narrative p:last-child {
    margin-bottom: 0;
}

/* Standard Box (Clean Slate Bordered Card) */
.about-standard-card {
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    padding: 30px 26px;
}
.about-standard-card h3 {
    font-size: 17px;
    font-weight: 800;
    color: #0F172A;
    margin: 0 0 6px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.about-standard-card h3 svg {
    color: #EA580C;
    flex-shrink: 0;
}
.about-standard-sub {
    font-size: 13px;
    color: #64748B;
    margin: 0 0 20px;
    line-height: 1.5;
}
.about-standard-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 14px;
}
.about-standard-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    font-size: 13px;
    line-height: 1.55;
    color: #334155;
}
.standard-num-tag {
    font-size: 11px;
    font-weight: 800;
    color: #EA580C;
    background: #FFF7ED;
    border: 1px solid #FFEDD5;
    padding: 2px 7px;
    border-radius: 5px;
    flex-shrink: 0;
    margin-top: 1px;
}

/* 4. Core Pillars (Minimalist Grid) */
.about-section-header {
    text-align: center;
    max-width: 600px;
    margin: 0 auto 36px;
}
.about-section-header h2 {
    font-size: clamp(22px, 3vw, 28px);
    font-weight: 800;
    letter-spacing: -0.02em;
    color: #0F172A;
    margin: 0 0 8px;
}
.about-section-header p {
    font-size: 14px;
    color: #64748B;
    margin: 0;
    line-height: 1.6;
}
.about-pillars-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 72px;
}
.about-pillar-box {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 26px 22px;
    transition: border-color 0.2s ease, transform 0.2s ease;
    box-sizing: border-box;
}
.about-pillar-box:hover {
    border-color: #EA580C;
    transform: translateY(-2px);
}
.pillar-icon-wrap {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: #FFF7ED;
    color: #EA580C;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 16px;
    flex-shrink: 0;
}
.pillar-title {
    font-size: 16px;
    font-weight: 700;
    color: #0F172A;
    margin-bottom: 6px;
}
.pillar-desc {
    font-size: 13.5px;
    color: #64748B;
    line-height: 1.6;
    margin: 0;
}

/* 5. Minimal Quote / Philosophy */
.about-philosophy-quote {
    background: #F8FAFC;
    border-left: 4px solid #EA580C;
    padding: 22px 28px;
    border-radius: 0 12px 12px 0;
    margin-bottom: 64px;
}
.philosophy-text {
    font-size: clamp(13.5px, 2vw, 15px);
    font-weight: 600;
    color: #1E293B;
    font-style: italic;
    line-height: 1.65;
    margin: 0 0 6px;
}
.philosophy-author {
    font-size: 12.5px;
    font-weight: 700;
    color: #EA580C;
    margin: 0;
}

/* 6. Minimalist Bottom CTA */
.about-cta-minimal {
    background: #0F172A;
    border-radius: 16px;
    padding: 44px 32px;
    text-align: center;
    color: #FFFFFF;
}
.about-cta-minimal h3 {
    font-size: clamp(20px, 3.2vw, 26px);
    font-weight: 800;
    color: #FFFFFF;
    margin: 0 0 10px;
    letter-spacing: -0.02em;
}
.about-cta-minimal p {
    font-size: 14px;
    color: #94A3B8;
    max-width: 500px;
    margin: 0 auto 24px;
    line-height: 1.6;
    padding: 0 8px;
}
.about-cta-actions {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    flex-wrap: wrap;
}
.btn-whatsapp-minimal {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: #25D366;
    color: #FFFFFF !important;
    font-size: 14px;
    font-weight: 700;
    padding: 12px 24px;
    min-height: 44px;
    border-radius: 10px;
    text-decoration: none;
    transition: opacity 0.2s ease;
    box-sizing: border-box;
}
.btn-whatsapp-minimal:hover {
    opacity: 0.9;
}

/* ==========================================================================
   PRODUCTION RESPONSIVE BREAKPOINTS (Tablets, Phablets, Mobile Screens)
   ========================================================================== */

/* Tablet Viewports (769px - 1024px) */
@media (max-width: 1024px) {
    .about-pillars-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
    }
    .about-pillar-box {
        padding: 22px 18px;
    }
}

/* Medium Tablets & Phablets (<= 860px) */
@media (max-width: 860px) {
    .about-hero-section {
        padding: 56px 0 44px;
    }
    .about-metrics-strip {
        margin: 16px auto 48px;
        padding: 0 16px;
    }
    .about-metrics-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    .about-metric-cell {
        border-right: 1px solid #F1F5F9;
        border-bottom: 1px solid #F1F5F9;
        padding: 20px 16px;
    }
    .about-metric-cell:nth-child(2n) {
        border-right: none;
    }
    .about-metric-cell:nth-last-child(-n+2) {
        border-bottom: none;
    }
    .about-editorial-grid {
        grid-template-columns: 1fr;
        gap: 32px;
        margin-bottom: 56px;
    }
    .about-pillars-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin-bottom: 56px;
    }
    .about-pillars-grid .about-pillar-box:last-child {
        grid-column: span 2;
    }
    .about-philosophy-quote {
        margin-bottom: 48px;
    }
}

/* Small Screens & Mobile Phones (<= 640px) */
@media (max-width: 640px) {
    .about-minimal-page {
        padding-bottom: 60px;
    }
    .about-hero-section {
        padding: 44px 0 32px;
    }
    .about-hero-inner {
        padding: 0 16px;
    }
    .about-pill-label {
        font-size: 11px;
        padding: 4px 11px;
        margin-bottom: 14px;
    }
    .about-hero-desc {
        font-size: 14.5px;
        line-height: 1.6;
        margin-bottom: 22px;
    }
    .about-section-container {
        padding: 0 16px;
    }
    .about-section-header {
        margin-bottom: 24px;
    }
    .about-pillars-grid {
        grid-template-columns: 1fr;
        gap: 14px;
        margin-bottom: 40px;
    }
    .about-pillars-grid .about-pillar-box:last-child {
        grid-column: span 1;
    }
    .about-standard-card {
        padding: 22px 18px;
        border-radius: 12px;
    }
    .about-standard-card h3 {
        font-size: 16px;
    }
    .about-standard-sub {
        font-size: 12.5px;
        margin-bottom: 16px;
    }
    .about-philosophy-quote {
        padding: 16px 18px;
        margin-bottom: 36px;
        border-radius: 0 10px 10px 0;
    }
    .about-cta-minimal {
        padding: 32px 20px;
        border-radius: 14px;
    }
    .about-cta-minimal p {
        margin-bottom: 20px;
    }
}

/* Ultra Narrow Phones (<= 480px) */
@media (max-width: 480px) {
    .about-hero-actions {
        flex-direction: column;
        width: 100%;
        gap: 10px;
    }
    .about-hero-actions .btn-minimal-primary,
    .about-hero-actions .btn-minimal-secondary {
        width: 100%;
        max-width: 100%;
    }
    .about-metrics-strip {
        margin: 12px auto 36px;
        padding: 0 12px;
    }
    .about-metrics-grid {
        grid-template-columns: 1fr;
        border-radius: 12px;
    }
    .about-metric-cell {
        border-right: none !important;
        border-bottom: 1px solid #F1F5F9 !important;
        padding: 16px 14px;
    }
    .about-metric-cell:last-child {
        border-bottom: none !important;
    }
    .about-metric-num {
        font-size: 26px;
    }
    .about-metric-label {
        font-size: 12.5px;
    }
    .about-cta-actions {
        flex-direction: column;
        width: 100%;
        gap: 10px;
    }
    .about-cta-actions .btn-minimal-primary,
    .about-cta-actions .btn-whatsapp-minimal,
    .about-cta-actions .btn-minimal-secondary {
        width: 100%;
        max-width: 100%;
    }
}
</style>

<div class="about-minimal-page">
    <!-- About Page Skeleton Loading Overlay -->
    <div class="about-skeleton-overlay" id="about-skeleton-loader" aria-hidden="true">
        <div class="sk-about-hero">
            <div class="skeleton-shimmer sk-about-pill"></div>
            <div class="skeleton-shimmer sk-about-title-1"></div>
            <div class="skeleton-shimmer sk-about-title-2"></div>
            <div class="skeleton-shimmer sk-about-desc"></div>
            <div class="sk-about-actions">
                <div class="skeleton-shimmer sk-about-btn"></div>
                <div class="skeleton-shimmer sk-about-btn"></div>
            </div>
        </div>
        <div class="container" style="padding-top: 36px;">
            <div class="sk-about-metrics-grid">
                <div class="skeleton-shimmer sk-metric-box"></div>
                <div class="skeleton-shimmer sk-metric-box"></div>
                <div class="skeleton-shimmer sk-metric-box"></div>
                <div class="skeleton-shimmer sk-metric-box"></div>
            </div>
            <div class="sk-about-mission-grid">
                <div class="skeleton-shimmer sk-mission-left"></div>
                <div class="skeleton-shimmer sk-mission-right"></div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Nav -->
    <div class="container" style="padding-top: 18px; padding-bottom: 12px;">
        <nav class="breadcrumb-nav" aria-label="Breadcrumb">
            <ol class="breadcrumb-list">
                <?php foreach ($breadcrumbs as $crumb): ?>
                    <li class="breadcrumb-item <?= $crumb['url'] === null ? 'active' : '' ?>">
                        <?php if ($crumb['url'] !== null): ?>
                            <a href="<?= View::e($crumb['url']) ?>"><?= View::e($crumb['name']) ?></a>
                        <?php else: ?>
                            <span><?= View::e($crumb['name']) ?></span>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ol>
        </nav>
    </div>

    <!-- 1. Hero Section -->
    <section class="about-hero-section">
        <div class="container">
            <div class="about-hero-inner">
                <div class="about-pill-label">
                    About <?= View::e($storeName) ?>
                </div>
                <h1 class="about-hero-title">
                    Authentic Technology.<br>
                    <span class="accent-orange">Zero Compromise.</span>
                </h1>
                <p class="about-hero-desc">
                    <?= View::e($storeName) ?> was built for serious tech enthusiasts across Bangladesh — uniting authentic global flagships, verified manufacturer warranties, and an escrow-protected checkout experience.
                </p>
                <div class="about-hero-actions">
                    <a href="/products" class="btn-minimal-primary">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                        Explore Products
                    </a>
                    <a href="/contact" class="btn-minimal-secondary">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                        Contact Team
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Minimal Metrics Strip -->
    <div class="about-metrics-strip">
        <div class="about-metrics-grid">
            <div class="about-metric-cell">
                <div class="about-metric-num">50K+</div>
                <div class="about-metric-label">Orders Delivered</div>
                <div class="about-metric-sub">Across 64 Districts</div>
            </div>
            <div class="about-metric-cell">
                <div class="about-metric-num">100%</div>
                <div class="about-metric-label">Factory Sealed</div>
                <div class="about-metric-sub">Genuine Hardware Only</div>
            </div>
            <div class="about-metric-cell">
                <div class="about-metric-num">Same-Day</div>
                <div class="about-metric-label">Express Dhaka Dispatch</div>
                <div class="about-metric-sub">Priority Logistics Network</div>
            </div>
            <div class="about-metric-cell">
                <div class="about-metric-num">4.9 ★</div>
                <div class="about-metric-label">Customer Rating</div>
                <div class="about-metric-sub">Verified Buyer Feedback</div>
            </div>
        </div>
    </div>

    <!-- Main Container -->
    <div class="about-section-container">

        <!-- 3. Editorial Story & Standards (2-Column) -->
        <div class="about-editorial-grid">
            <!-- Left Narrative -->
            <div class="about-narrative">
                <h2>Our Vision</h2>
                <p>
                    Purchasing premium tech in Bangladesh often comes with uncertainty — counterfeit accessories, unverified grey-market imports, and disputed warranties. Serious tech buyers, software developers, and creators deserve better.
                </p>
                <p>
                    <strong><?= View::e($storeName) ?></strong> was founded to provide a dependable, premium standard: a curated catalog where every device is authentic, every box is factory-sealed, and pricing is transparent with zero hidden fees.
                </p>
                <p>
                    We focus exclusively on tier-one devices from Apple, Sony, Samsung, Asus ROG, and Logitech — delivering the exact specifications you ordered with full after-sales support.
                </p>
            </div>

            <!-- Right Standards Card -->
            <div class="about-standard-card">
                <h3>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                    The <?= View::e($storeName) ?> Standard
                </h3>
                <p class="about-standard-sub">
                    Four non-negotiable principles on every single order:
                </p>
                <ul class="about-standard-list">
                    <li class="about-standard-item">
                        <span class="standard-num-tag">01</span>
                        <div><strong>Factory-Sealed Integrity:</strong> Sourced through verified distribution channels with unbroken manufacturer seals.</div>
                    </li>
                    <li class="about-standard-item">
                        <span class="standard-num-tag">02</span>
                        <div><strong>Official Warranty:</strong> Real warranty coverage with streamlined local claim assistance.</div>
                    </li>
                    <li class="about-standard-item">
                        <span class="standard-num-tag">03</span>
                        <div><strong>ZiniPay Escrow:</strong> Your funds stay protected in escrow until you receive and verify your package.</div>
                    </li>
                    <li class="about-standard-item">
                        <span class="standard-num-tag">04</span>
                        <div><strong>7-Day Replacement:</strong> Instant replacement guarantee if any hardware defect is detected upon unboxing.</div>
                    </li>
                </ul>
            </div>
        </div>

        <!-- 4. Three Pillars Grid -->
        <div class="about-section-header">
            <h2>Why Power Users Choose Us</h2>
            <p>Thoughtfully engineered to make acquiring top-tier technology effortless and secure.</p>
        </div>

        <div class="about-pillars-grid">
            <div class="about-pillar-box">
                <div class="pillar-icon-wrap">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                </div>
                <div class="pillar-title">Curated Selection</div>
                <p class="pillar-desc">
                    We only stock devices we would use ourselves. No knockoffs, no grey inventory, and no confusing tiers.
                </p>
            </div>

            <div class="about-pillar-box">
                <div class="pillar-icon-wrap">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
                </div>
                <div class="pillar-title">Priority Delivery</div>
                <p class="pillar-desc">
                    Fast, carefully packaged dispatch. In-stock Dhaka orders ship the same business day with live status tracking.
                </p>
            </div>

            <div class="about-pillar-box">
                <div class="pillar-icon-wrap">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                </div>
                <div class="pillar-title">Escrow Protection</div>
                <p class="pillar-desc">
                    Shop with confidence via bKash, Nagad, or cards. Your funds remain guarded in escrow until delivery is complete.
                </p>
            </div>
        </div>

        <!-- 5. Minimalist Philosophy Quote -->
        <div class="about-philosophy-quote">
            <p class="philosophy-text">
                “We believe purchasing a daily driver or workstation tool should be as refined, reliable, and straightforward as the machine itself.”
            </p>
            <p class="philosophy-author">— The <?= View::e($storeName) ?> Hardware Team</p>
        </div>

        <!-- 6. Minimalist Bottom CTA -->
        <div class="about-cta-minimal">
            <h3>Ready to Upgrade Your Hardware?</h3>
            <p>Explore our latest inventory or speak with a specialist to find the ideal setup for your workflow.</p>
            <div class="about-cta-actions">
                <a href="/products" class="btn-minimal-primary">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                    Browse Catalog
                </a>
                <?php if (function_exists('whatsapp') && whatsapp()->isEnabled()): ?>
                    <a href="<?= View::e(whatsapp()->getGeneralSupportUrl()) ?>" target="_blank" rel="noopener noreferrer" class="btn-whatsapp-minimal">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                        WhatsApp Specialist
                    </a>
                <?php else: ?>
                    <a href="/contact" class="btn-minimal-secondary" style="background: rgba(255,255,255,0.1); color: #FFF !important; border-color: rgba(255,255,255,0.2);">
                        Contact Us
                    </a>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<script>
// Ultra-Smooth Page Skeleton Loader Handler
(function() {
    function hideAboutSkeleton() {
        var sk = document.getElementById('about-skeleton-loader');
        if (sk && !sk.classList.contains('is-hidden')) {
            sk.classList.add('is-hidden');
            setTimeout(function() {
                sk.style.display = 'none';
            }, 350);
        }
    }
    if (document.readyState === 'complete') {
        setTimeout(hideAboutSkeleton, 200);
    } else {
        window.addEventListener('load', function() {
            setTimeout(hideAboutSkeleton, 200);
        });
        setTimeout(hideAboutSkeleton, 600);
    }
})();
</script>
