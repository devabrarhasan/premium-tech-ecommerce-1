<?php
/**
 * About Us Page — Ultra-Premium Flagship Edition (Orange Theme)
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
   ABOUT US PAGE — ULTRA-PREMIUM ORANGE THEME STYLES
   ========================================================================== */
.about-page-wrapper {
    padding-bottom: 80px;
    background: #F8FAFC;
    color: #1E293B;
    overflow: hidden;
}

/* 1. Hero Section */
.about-hero {
    position: relative;
    background: linear-gradient(135deg, #0B0F19 0%, #172033 100%);
    padding: 70px 0 65px;
    color: #FFFFFF;
    overflow: hidden;
    border-bottom: 1px solid rgba(234, 88, 12, 0.2);
}
.about-hero-glow-1 {
    position: absolute;
    top: -120px;
    right: -100px;
    width: 450px;
    height: 450px;
    background: radial-gradient(circle, rgba(234, 88, 12, 0.25) 0%, rgba(234, 88, 12, 0) 70%);
    border-radius: 50%;
    pointer-events: none;
}
.about-hero-glow-2 {
    position: absolute;
    bottom: -100px;
    left: -80px;
    width: 350px;
    height: 350px;
    background: radial-gradient(circle, rgba(249, 115, 22, 0.15) 0%, rgba(249, 115, 22, 0) 70%);
    border-radius: 50%;
    pointer-events: none;
}
.about-hero-content {
    position: relative;
    z-index: 2;
    max-width: 820px;
    margin: 0 auto;
    text-align: center;
}
.about-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 16px;
    border-radius: 9999px;
    background: rgba(234, 88, 12, 0.16);
    border: 1px solid rgba(234, 88, 12, 0.35);
    color: #FB923C;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    margin-bottom: 22px;
    box-shadow: 0 4px 14px rgba(234, 88, 12, 0.18);
}
.about-badge-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #EA580C;
    box-shadow: 0 0 10px #EA580C;
    animation: aboutPulseDot 1.6s infinite ease-in-out;
}
@keyframes aboutPulseDot {
    0%, 100% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.4); opacity: 0.6; }
}
.about-hero h1 {
    font-size: clamp(32px, 5vw, 50px);
    font-weight: 900;
    line-height: 1.15;
    letter-spacing: -0.03em;
    color: #FFFFFF;
    margin-bottom: 20px;
}
.about-hero h1 span.highlight {
    background: linear-gradient(135deg, #FF8A3D 0%, #EA580C 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    display: inline-block;
}
.about-hero p {
    font-size: clamp(15px, 2vw, 17px);
    line-height: 1.7;
    color: #94A3B8;
    max-width: 680px;
    margin: 0 auto 30px;
}
.about-hero-actions {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 14px;
    flex-wrap: wrap;
}
.about-btn-orange {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    background: #EA580C;
    color: #FFFFFF !important;
    font-size: 14px;
    font-weight: 700;
    padding: 12px 28px;
    border-radius: 9999px;
    text-decoration: none;
    box-shadow: 0 4px 16px rgba(234, 88, 12, 0.4);
    transition: all 0.25s ease;
}
.about-btn-orange:hover {
    background: #C2410C;
    transform: translateY(-2px);
    box-shadow: 0 6px 22px rgba(234, 88, 12, 0.55);
}
.about-btn-glass {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    background: rgba(255, 255, 255, 0.08);
    color: #FFFFFF !important;
    font-size: 14px;
    font-weight: 600;
    padding: 12px 26px;
    border-radius: 9999px;
    border: 1px solid rgba(255, 255, 255, 0.18);
    text-decoration: none;
    backdrop-filter: blur(8px);
    transition: all 0.25s ease;
}
.about-btn-glass:hover {
    background: rgba(255, 255, 255, 0.16);
    border-color: rgba(255, 255, 255, 0.35);
    transform: translateY(-2px);
}

/* 2. Stats Grid */
.about-stats-container {
    max-width: 1140px;
    margin: -35px auto 48px;
    padding: 0 20px;
    position: relative;
    z-index: 10;
}
.about-stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
}
@media (max-width: 900px) {
    .about-stats-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 480px) {
    .about-stats-grid { grid-template-columns: 1fr; }
}
.about-stat-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 16px;
    padding: 24px 20px;
    text-align: center;
    box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.06);
    position: relative;
    overflow: hidden;
    transition: all 0.25s ease;
}
.about-stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #EA580C, #FB923C);
    opacity: 0.8;
}
.about-stat-card:hover {
    transform: translateY(-4px);
    border-color: #FED7AA;
    box-shadow: 0 14px 30px -4px rgba(234, 88, 12, 0.12);
}
.about-stat-num {
    font-size: 32px;
    font-weight: 900;
    color: #EA580C;
    letter-spacing: -0.02em;
    line-height: 1.1;
    margin-bottom: 6px;
}
.about-stat-label {
    font-size: 13px;
    font-weight: 700;
    color: #0F172A;
    margin-bottom: 2px;
}
.about-stat-sub {
    font-size: 12px;
    color: #64748B;
}

/* 3. Main Sections Layout */
.about-main-container {
    max-width: 1140px;
    margin: 0 auto;
    padding: 0 20px;
}

/* Section Title Pill */
.section-title-wrap {
    text-align: center;
    margin-bottom: 40px;
}
.section-mini-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 12px;
    border-radius: 9999px;
    background: #FFF7ED;
    border: 1px solid #FFEDD5;
    color: #EA580C;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    margin-bottom: 10px;
}
.section-heading-lg {
    font-size: clamp(24px, 3.5vw, 34px);
    font-weight: 900;
    color: #0F172A;
    letter-spacing: -0.02em;
    margin: 0 0 10px;
}
.section-subtext {
    font-size: 15px;
    color: #64748B;
    max-width: 580px;
    margin: 0 auto;
    line-height: 1.6;
}

/* 4. Story & Pledge (2-Column Grid) */
.story-pledge-grid {
    display: grid;
    grid-template-columns: 1.15fr 0.85fr;
    gap: 32px;
    align-items: stretch;
    margin-bottom: 64px;
}
@media (max-width: 860px) {
    .story-pledge-grid { grid-template-columns: 1fr; }
}
.story-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 20px;
    padding: 36px 32px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
    display: flex;
    flex-direction: column;
    justify-content: center;
}
.story-card h2 {
    font-size: 24px;
    font-weight: 800;
    color: #0F172A;
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.story-card h2 svg {
    color: #EA580C;
}
.story-card p {
    font-size: 14.5px;
    line-height: 1.75;
    color: #475569;
    margin-bottom: 16px;
}
.story-card p:last-child {
    margin-bottom: 0;
}

/* Pledge Card (Dark Glass / Orange Accent) */
.pledge-card {
    background: linear-gradient(145deg, #0F172A 0%, #1E293B 100%);
    border: 1px solid rgba(234, 88, 12, 0.25);
    border-radius: 20px;
    padding: 36px 30px;
    color: #FFFFFF;
    position: relative;
    overflow: hidden;
    box-shadow: 0 10px 30px -10px rgba(15, 23, 42, 0.4);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}
.pledge-card::after {
    content: '';
    position: absolute;
    top: -40px;
    right: -40px;
    width: 160px;
    height: 160px;
    background: radial-gradient(circle, rgba(234, 88, 12, 0.3) 0%, rgba(234, 88, 12, 0) 70%);
    border-radius: 50%;
    pointer-events: none;
}
.pledge-card h3 {
    font-size: 20px;
    font-weight: 800;
    color: #FFFFFF;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.pledge-card h3 svg {
    color: #FB923C;
}
.pledge-card-intro {
    font-size: 13.5px;
    color: #94A3B8;
    margin-bottom: 22px;
    line-height: 1.6;
}
.pledge-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 14px;
}
.pledge-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    font-size: 13.5px;
    color: #E2E8F0;
    line-height: 1.5;
}
.pledge-icon-wrap {
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: rgba(234, 88, 12, 0.2);
    border: 1px solid rgba(251, 146, 60, 0.4);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #FB923C;
    flex-shrink: 0;
    margin-top: 2px;
}

/* 5. Values / Pillars 4-Card Grid */
.pillars-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 64px;
}
@media (max-width: 992px) {
    .pillars-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 540px) {
    .pillars-grid { grid-template-columns: 1fr; }
}
.pillar-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 18px;
    padding: 28px 22px;
    transition: all 0.25s ease;
    display: flex;
    flex-direction: column;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.02);
}
.pillar-card:hover {
    transform: translateY(-5px);
    border-color: #FDBA74;
    box-shadow: 0 12px 28px -6px rgba(234, 88, 12, 0.14);
}
.pillar-icon-box {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    background: #FFF7ED;
    border: 1px solid #FFEDD5;
    color: #EA580C;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 18px;
    transition: all 0.25s ease;
}
.pillar-card:hover .pillar-icon-box {
    background: #EA580C;
    color: #FFFFFF;
    border-color: #EA580C;
    box-shadow: 0 6px 16px rgba(234, 88, 12, 0.35);
}
.pillar-title {
    font-size: 16px;
    font-weight: 800;
    color: #0F172A;
    margin-bottom: 8px;
}
.pillar-desc {
    font-size: 13.5px;
    color: #64748B;
    line-height: 1.6;
    margin: 0;
}

/* 6. Process Timeline Banner */
.process-banner {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 20px;
    padding: 36px 32px;
    margin-bottom: 64px;
    box-shadow: 0 4px 18px rgba(0, 0, 0, 0.03);
}
.process-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
    position: relative;
    margin-top: 24px;
}
@media (max-width: 768px) {
    .process-grid { grid-template-columns: 1fr; gap: 20px; }
}
.process-step {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    padding: 20px;
    background: #F8FAFC;
    border: 1px solid #EDF2F7;
    border-radius: 14px;
    transition: all 0.2s ease;
}
.process-step:hover {
    background: #FFF7ED;
    border-color: #FFEDD5;
}
.process-step-num {
    font-size: 11px;
    font-weight: 800;
    color: #EA580C;
    background: #FFFFFF;
    border: 1px solid #FFEDD5;
    padding: 2px 10px;
    border-radius: 9999px;
    margin-bottom: 12px;
}
.process-step-title {
    font-size: 15px;
    font-weight: 800;
    color: #0F172A;
    margin-bottom: 6px;
}
.process-step-desc {
    font-size: 13px;
    color: #64748B;
    line-height: 1.5;
    margin: 0;
}

/* 7. Bottom CTA Banner */
.about-cta-banner {
    background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%);
    border: 1px solid rgba(234, 88, 12, 0.25);
    border-radius: 24px;
    padding: 48px 36px;
    text-align: center;
    position: relative;
    overflow: hidden;
    box-shadow: 0 16px 36px -10px rgba(15, 23, 42, 0.35);
}
.about-cta-glow {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 480px;
    height: 480px;
    background: radial-gradient(circle, rgba(234, 88, 12, 0.18) 0%, rgba(234, 88, 12, 0) 70%);
    border-radius: 50%;
    pointer-events: none;
}
.about-cta-content {
    position: relative;
    z-index: 2;
    max-width: 600px;
    margin: 0 auto;
}
.about-cta-title {
    font-size: clamp(24px, 3.5vw, 34px);
    font-weight: 900;
    color: #FFFFFF;
    margin-bottom: 14px;
    letter-spacing: -0.02em;
}
.about-cta-desc {
    font-size: 15px;
    color: #94A3B8;
    line-height: 1.6;
    margin: 0 auto 28px;
}
.about-cta-btns {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 14px;
    flex-wrap: wrap;
}
.cta-btn-whatsapp {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    background: #25D366;
    color: #FFFFFF !important;
    font-size: 14px;
    font-weight: 700;
    padding: 12px 26px;
    border-radius: 9999px;
    text-decoration: none;
    box-shadow: 0 4px 16px rgba(37, 211, 102, 0.35);
    transition: all 0.25s ease;
}
.cta-btn-whatsapp:hover {
    background: #1EBE5D;
    transform: translateY(-2px);
    box-shadow: 0 6px 22px rgba(37, 211, 102, 0.45);
}
</style>

<div class="about-page-wrapper">
    <!-- Breadcrumb Top Bar -->
    <div class="container" style="padding-top: 18px; padding-bottom: 14px;">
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
    <section class="about-hero">
        <div class="about-hero-glow-1"></div>
        <div class="about-hero-glow-2"></div>
        <div class="container">
            <div class="about-hero-content">
                <div class="about-badge">
                    <span class="about-badge-dot"></span>
                    <span>About <?= View::e($storeName) ?> Flagship Ecosystem</span>
                </div>
                <h1>
                    Engineered for <span class="highlight">Power Users</span>.<br>
                    Curated with Uncompromising Passion.
                </h1>
                <p>
                    <?= View::e($storeName) ?> is Bangladesh’s dedicated premier tech platform — uniting authentic global flagships, official manufacturer warranties, and an escrow-protected shopping experience built for serious creators, developers, and tech connoisseurs.
                </p>
                <div class="about-hero-actions">
                    <a href="/products" class="about-btn-orange">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                        Explore Flagship Catalog
                    </a>
                    <a href="/contact" class="about-btn-glass">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                        Contact Our Hardware Team
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. By The Numbers Metrics Grid -->
    <div class="about-stats-container">
        <div class="about-stats-grid">
            <div class="about-stat-card">
                <div class="about-stat-num">50,000+</div>
                <div class="about-stat-label">Happy Tech Buyers</div>
                <div class="about-stat-sub">Across 64 Districts in Bangladesh</div>
            </div>
            <div class="about-stat-card">
                <div class="about-stat-num">100%</div>
                <div class="about-stat-label">Genuine &amp; Sealed</div>
                <div class="about-stat-sub">Official Manufacturer Warranties</div>
            </div>
            <div class="about-stat-card">
                <div class="about-stat-num">2-4 Hours</div>
                <div class="about-stat-label">Fastest Express Delivery</div>
                <div class="about-stat-sub">Same-Day Priority Dispatch in Dhaka</div>
            </div>
            <div class="about-stat-card">
                <div class="about-stat-num">4.9 ★</div>
                <div class="about-stat-label">Verified Customer Score</div>
                <div class="about-stat-sub">Trusted by Devs &amp; Creators</div>
            </div>
        </div>
    </div>

    <!-- Main Content Container -->
    <div class="about-main-container">

        <!-- 3. Story & Authenticity Pledge (2 Columns) -->
        <div class="story-pledge-grid">
            <!-- Left: Our Story -->
            <div class="story-card">
                <h2>
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                    Our Origin Story &amp; Vision
                </h2>
                <p>
                    For years, buying premium tech in Bangladesh meant navigating unpredictable grey-market imports, counterfeit accessories, unverified refurbished units, and false warranty promises. Tech enthusiasts, software engineers, and digital artists lacked a dedicated place where authenticity was non-negotiable.
                </p>
                <p>
                    <strong><?= View::e($storeName) ?></strong> was founded to solve this dilemma once and for all. We envisioned a curated hardware sanctuary where every single Apple MacBook, iPhone, Sony acoustic marvel, flagship Android smartphone, and high-performance accessory is verified by serial number before it reaches your hands.
                </p>
                <p>
                    We don’t believe in bloated marketplaces with thousands of unverified sellers. We believe in meticulous curation, absolute transparency in pricing, and protecting every single taka through secure escrow payments.
                </p>
            </div>

            <!-- Right: Authenticity Pledge -->
            <div class="pledge-card">
                <div>
                    <h3>
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                        Our Authenticity Pledge
                    </h3>
                    <p class="pledge-card-intro">
                        Every transaction at <?= View::e($storeName) ?> is backed by five rigid pillars of consumer security:
                    </p>
                    <ul class="pledge-list">
                        <li class="pledge-item">
                            <div class="pledge-icon-wrap">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </div>
                            <div><strong>100% Factory-Sealed:</strong> Direct from authorized international distributors with pristine seals.</div>
                        </li>
                        <li class="pledge-item">
                            <div class="pledge-icon-wrap">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </div>
                            <div><strong>Official Warranty Claims:</strong> Hassle-free claim assistance with zero grey-market excuses.</div>
                        </li>
                        <li class="pledge-item">
                            <div class="pledge-icon-wrap">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </div>
                            <div><strong>ZiniPay Escrow Protected:</strong> Funds are held securely until you receive and verify the parcel.</div>
                        </li>
                        <li class="pledge-item">
                            <div class="pledge-icon-wrap">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </div>
                            <div><strong>7-Day Rapid Replacement:</strong> Detected any manufacturer defect? Instant replacement guaranteed.</div>
                        </li>
                        <li class="pledge-item">
                            <div class="pledge-icon-wrap">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </div>
                            <div><strong>Live Hardware Concierge:</strong> Chat directly with trained tech specialists via WhatsApp.</div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- 4. What Sets Us Apart (4 Pillars Grid) -->
        <div class="section-title-wrap">
            <div class="section-mini-pill">
                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                The <?= View::e($storeName) ?> Advantage
            </div>
            <h2 class="section-heading-lg">Why Power Users Choose Us</h2>
            <p class="section-subtext">
                Designed from the ground up to deliver a seamless, high-confidence tech acquisition journey.
            </p>
        </div>

        <div class="pillars-grid">
            <div class="pillar-card">
                <div class="pillar-icon-box">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                </div>
                <div class="pillar-title">Curated Flagships Only</div>
                <p class="pillar-desc">
                    We ignore budget filler and focus solely on the finest hardware from Apple, Sony, Samsung, Asus ROG, and Logitech.
                </p>
            </div>

            <div class="pillar-card">
                <div class="pillar-icon-box">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
                </div>
                <div class="pillar-title">Fastest Express Delivery</div>
                <p class="pillar-desc">
                    Need that new workstation machine today? Dhaka orders receive priority same-day dispatch with real-time driver tracking.
                </p>
            </div>

            <div class="pillar-card">
                <div class="pillar-icon-box">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                </div>
                <div class="pillar-title">Zero-Fraud Escrow</div>
                <p class="pillar-desc">
                    Pay securely with bKash, Nagad, Visa, or Mastercard. Your money remains safe in escrow until you unbox your parcel.
                </p>
            </div>

            <div class="pillar-card">
                <div class="pillar-icon-box">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                </div>
                <div class="pillar-title">Direct WhatsApp Support</div>
                <p class="pillar-desc">
                    Get answers from knowledgeable hardware geeks within minutes — before, during, and long after your order arrives.
                </p>
            </div>
        </div>

        <!-- 5. How It Works Process Banner -->
        <div class="process-banner">
            <div style="text-align: center; max-width: 620px; margin: 0 auto 10px;">
                <h3 style="font-size: 22px; font-weight: 800; color: #0F172A; margin: 0 0 6px;">
                    Seamless Experience in 3 Simple Steps
                </h3>
                <p style="font-size: 14px; color: #64748B; margin: 0;">
                    From order placement to your desk — speed, care, and total transparency.
                </p>
            </div>

            <div class="process-grid">
                <div class="process-step">
                    <span class="process-step-num">STEP 01</span>
                    <div class="process-step-title">Select Your Flagship</div>
                    <p class="process-step-desc">
                        Pick your configuration with live RAM, ROM, and color specs. All prices are final and include VAT.
                    </p>
                </div>
                <div class="process-step">
                    <span class="process-step-num">STEP 02</span>
                    <div class="process-step-title">Protected Checkout</div>
                    <p class="process-step-desc">
                        Checkout with instant Escrow payment or Cash on Delivery. Receive instant SMS &amp; WhatsApp tracking.
                    </p>
                </div>
                <div class="process-step">
                    <span class="process-step-num">STEP 03</span>
                    <div class="process-step-title">Unbox with Peace of Mind</div>
                    <p class="process-step-desc">
                        Unbox your pristine factory-sealed gear backed by our 7-day replacement and official warranty.
                    </p>
                </div>
            </div>
        </div>

        <!-- 6. Bottom Call to Action Banner -->
        <div class="about-cta-banner">
            <div class="about-cta-glow"></div>
            <div class="about-cta-content">
                <div class="about-badge" style="margin-bottom: 16px;">
                    <span class="about-badge-dot"></span>
                    <span>Ready to Upgrade?</span>
                </div>
                <h2 class="about-cta-title">Upgrade to True Flagship Performance</h2>
                <p class="about-cta-desc">
                    Join thousands of Bangladeshi power users who trust <?= View::e($storeName) ?> for their daily drivers and workstation gear.
                </p>
                <div class="about-cta-btns">
                    <a href="/products" class="about-btn-orange">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                        Browse All Products
                    </a>
                    <?php if (function_exists('whatsapp') && whatsapp()->isEnabled()): ?>
                        <a href="<?= View::e(whatsapp()->getGeneralSupportUrl()) ?>" target="_blank" rel="noopener noreferrer" class="cta-btn-whatsapp">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                            Instant WhatsApp Concierge
                        </a>
                    <?php else: ?>
                        <a href="/contact" class="about-btn-glass">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                            Contact Us
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</div>
