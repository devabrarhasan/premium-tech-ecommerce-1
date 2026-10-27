<?php
/**
 * Contact Us Page — Minimalist, Professional & Production-Ready Edition (Orange Accent)
 * 
 * @var string $pageTitle
 * @var string $metaDesc
 * @var array $breadcrumbs
 * @var bool|null $success
 * @var string|null $error
 * @var array $old
 */
use App\Core\View;
$storeName = config('app.name', 'ubuyee');
$old = $old ?? [];
?>

<style>
/* ==========================================================================
   CONTACT PAGE — MINIMALIST & PROFESSIONAL PRODUCTION RESPONSIVE STYLES
   ========================================================================== */
.contact-page-wrapper {
    position: relative;
    background: #FFFFFF;
    color: #0F172A;
    padding-bottom: 80px;
    font-family: inherit;
    min-height: 80vh;
}

/* Skeleton Loading Overlay */
.contact-skeleton-overlay {
    position: absolute;
    inset: 0;
    background: #FFFFFF;
    z-index: 40;
    pointer-events: none;
    transition: opacity 0.35s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.35s ease;
    overflow: hidden;
    padding-bottom: 80px;
}
.contact-skeleton-overlay.is-hidden {
    opacity: 0 !important;
    visibility: hidden !important;
}
.sk-contact-hero {
    padding: 64px 20px 48px;
    background: #FAFAFA;
    border-bottom: 1px solid #F1F5F9;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 16px;
}
.sk-contact-pill { width: 140px; height: 26px; border-radius: 9999px; }
.sk-contact-title { width: clamp(220px, 45%, 440px); height: 40px; border-radius: 10px; }
.sk-contact-desc { width: clamp(240px, 60%, 580px); height: 20px; border-radius: 6px; }
.sk-contact-layout {
    max-width: 1200px;
    margin: 40px auto 0;
    padding: 0 20px;
    display: grid;
    grid-template-columns: 360px 1fr;
    gap: 32px;
}
.sk-contact-info-col { height: 460px; border-radius: 18px; }
.sk-contact-form-col { height: 460px; border-radius: 18px; }

@media (max-width: 900px) {
    .sk-contact-hero { padding: 44px 16px 32px; }
    .sk-contact-layout { grid-template-columns: 1fr; gap: 24px; padding: 0 16px; }
    .sk-contact-info-col { height: 320px; }
}
@media (max-width: 480px) {
    .sk-contact-hero { padding: 32px 14px 24px; }
    .sk-contact-layout { padding: 0 12px; }
}

/* 1. Hero Header */
.contact-hero-wrap {
    padding: 64px 0 48px;
    background: #FAFAFA;
    border-bottom: 1px solid #F1F5F9;
    text-align: center;
}
.contact-hero-inner {
    max-width: 680px;
    margin: 0 auto;
    padding: 0 20px;
}
.contact-mini-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 13px;
    border-radius: 9999px;
    background: #FFF7ED;
    border: 1px solid #FFEDD5;
    color: #EA580C;
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    margin-bottom: 16px;
}
.contact-mini-tag::before {
    content: '';
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #EA580C;
}
.contact-hero-title {
    font-size: clamp(26px, 5vw, 44px);
    font-weight: 800;
    letter-spacing: -0.03em;
    line-height: 1.2;
    color: #0F172A;
    margin: 0 0 14px;
    word-break: break-word;
}
.contact-hero-title span.accent-orange {
    color: #EA580C;
}
.contact-hero-desc {
    font-size: clamp(14px, 2.2vw, 15.5px);
    line-height: 1.65;
    color: #475569;
    margin: 0;
    padding: 0 6px;
}

/* 2. Main Layout */
.contact-main-grid {
    display: grid;
    grid-template-columns: 0.85fr 1.15fr;
    gap: 40px;
    padding-top: 48px;
    padding-bottom: 64px;
    align-items: start;
}

/* Left: Direct Channels Card */
.contact-sidebar-card {
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 16px;
    padding: 32px 28px;
    display: flex;
    flex-direction: column;
    gap: 24px;
    box-sizing: border-box;
}
.contact-sidebar-heading {
    font-size: 18px;
    font-weight: 800;
    letter-spacing: -0.01em;
    color: #0F172A;
    margin: 0 0 6px;
}
.contact-sidebar-sub {
    font-size: 13px;
    color: #64748B;
    margin: 0;
    line-height: 1.5;
}

/* Direct Channels */
.contact-channel-item {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    padding-bottom: 20px;
    border-bottom: 1px solid #EDF2F7;
}
.contact-channel-item:last-of-type {
    border-bottom: none;
    padding-bottom: 0;
}
.channel-icon-box {
    width: 42px;
    height: 42px;
    border-radius: 10px;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #EA580C;
    flex-shrink: 0;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
}
.channel-icon-box.whatsapp-box {
    color: #25D366;
    background: #F0FDF4;
    border-color: #DCFCE7;
}
.channel-icon-box.email-box {
    color: #EA580C;
    background: #FFF7ED;
    border-color: #FFEDD5;
}
.channel-icon-box.location-box {
    color: #2563EB;
    background: #EFF6FF;
    border-color: #DBEAFE;
}
.channel-text-wrap {
    flex: 1;
    min-width: 0;
}
.channel-label {
    display: block;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #64748B;
    margin-bottom: 3px;
}
.channel-value-link {
    font-size: 14px;
    font-weight: 600;
    color: #0F172A;
    text-decoration: none;
    transition: color 0.15s ease;
    word-break: break-word;
    display: inline-block;
    min-height: 24px;
}
.channel-value-link:hover {
    color: #EA580C;
}
.channel-hint {
    display: block;
    font-size: 12px;
    color: #94A3B8;
    margin-top: 3px;
}

/* Self-service Quick Links Box */
.quick-help-box {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 18px 20px;
    margin-top: 8px;
}
.quick-help-title {
    font-size: 12.5px;
    font-weight: 700;
    color: #0F172A;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin: 0 0 10px;
}
.quick-help-links {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.quick-help-links li a {
    font-size: 13px;
    color: #475569;
    text-decoration: none;
    display: flex;
    align-items: center;
    justify-content: space-between;
    transition: color 0.15s ease;
    min-height: 32px;
}
.quick-help-links li a:hover {
    color: #EA580C;
}

/* Right: Form Card */
.contact-form-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 16px;
    padding: 36px 32px;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.03);
    position: relative;
    box-sizing: border-box;
}
.form-header-row {
    margin-bottom: 24px;
}
.form-header-title {
    font-size: clamp(18px, 3vw, 22px);
    font-weight: 800;
    letter-spacing: -0.01em;
    color: #0F172A;
    margin: 0 0 6px;
}
.form-header-sub {
    font-size: 13.5px;
    color: #64748B;
    margin: 0;
    line-height: 1.5;
}

/* Form Fields */
.contact-form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    margin-bottom: 16px;
}
.form-field-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
    margin-bottom: 16px;
}
.form-field-group label {
    font-size: 13px;
    font-weight: 600;
    color: #334155;
}
.form-field-group label span.req {
    color: #EA580C;
}
.contact-input,
.contact-select,
.contact-textarea {
    width: 100%;
    padding: 11px 14px;
    min-height: 44px;
    font-size: 14.5px;
    border: 1px solid #CBD5E1;
    border-radius: 10px;
    background: #FFFFFF;
    color: #0F172A;
    outline: none;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
    font-family: inherit;
    box-sizing: border-box;
}
.contact-input:focus,
.contact-select:focus,
.contact-textarea:focus {
    border-color: #EA580C;
    box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.15);
}
.contact-textarea {
    resize: vertical;
    min-height: 120px;
    line-height: 1.6;
}

/* Button & Status */
.btn-submit-contact {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    padding: 13px 24px;
    min-height: 48px;
    background: #EA580C;
    color: #FFFFFF !important;
    font-size: 15px;
    font-weight: 700;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.2s ease;
    box-shadow: 0 1px 3px rgba(234, 88, 12, 0.25);
    margin-top: 6px;
    box-sizing: border-box;
}
.btn-submit-contact:hover:not(:disabled) {
    background: #C2410C;
    transform: translateY(-1px);
    box-shadow: 0 4px 14px rgba(234, 88, 12, 0.35);
}
.btn-submit-contact:disabled {
    opacity: 0.65;
    cursor: not-allowed;
    transform: none !important;
}

/* Alert Banners */
.contact-alert-box {
    padding: 14px 18px;
    border-radius: 10px;
    font-size: 13.5px;
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 22px;
    line-height: 1.5;
}
.alert-success {
    background: #F0FDF4;
    border: 1px solid #BBF7D0;
    color: #166534;
}
.alert-error {
    background: #FEF2F2;
    border: 1px solid #FECACA;
    color: #991B1B;
}

/* Interactive Success Card Replacement State */
.contact-success-state {
    text-align: center;
    padding: 40px 20px;
    display: none;
}
.contact-success-icon {
    width: 56px;
    height: 56px;
    border-radius: 50%;
    background: #FFF7ED;
    border: 2px solid #FFEDD5;
    color: #EA580C;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 18px;
}
.contact-success-state h3 {
    font-size: 20px;
    font-weight: 800;
    color: #0F172A;
    margin: 0 0 8px;
}
.contact-success-state p {
    font-size: 14px;
    color: #64748B;
    max-width: 440px;
    margin: 0 auto 24px;
    line-height: 1.6;
}

/* 3. Bottom Minimalist FAQ Section */
.contact-faq-wrap {
    max-width: 860px;
    margin: 0 auto;
    border-top: 1px solid #F1F5F9;
    padding-top: 56px;
}
.contact-faq-heading {
    text-align: center;
    margin-bottom: 32px;
}
.contact-faq-heading h2 {
    font-size: clamp(20px, 3.5vw, 26px);
    font-weight: 800;
    letter-spacing: -0.02em;
    color: #0F172A;
    margin: 0 0 6px;
}
.contact-faq-heading p {
    font-size: 14px;
    color: #64748B;
    margin: 0;
}
.contact-faq-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}
.faq-box-item {
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 22px 20px;
    box-sizing: border-box;
}
.faq-q-title {
    font-size: 14.5px;
    font-weight: 700;
    color: #0F172A;
    margin: 0 0 8px;
    display: flex;
    align-items: flex-start;
    gap: 8px;
    line-height: 1.4;
}
.faq-q-title svg {
    color: #EA580C;
    flex-shrink: 0;
    margin-top: 2px;
}
.faq-a-desc {
    font-size: 13px;
    color: #64748B;
    line-height: 1.6;
    margin: 0;
}

/* ==========================================================================
   PRODUCTION RESPONSIVE BREAKPOINTS (Tablets, Phablets, Mobile Screens)
   ========================================================================== */

/* Tablets & Small Laptops (<= 960px) */
@media (max-width: 960px) {
    .contact-main-grid {
        grid-template-columns: 1fr;
        gap: 32px;
        padding-top: 36px;
        padding-bottom: 48px;
    }
}

/* Medium Tablets & Phablets (<= 768px) */
@media (max-width: 768px) {
    .contact-hero-wrap {
        padding: 44px 0 32px;
    }
    .contact-form-grid {
        grid-template-columns: 1fr;
        gap: 0;
    }
    /* Prevent iOS Safari auto-zoom on input focus by ensuring >= 16px font */
    .contact-input,
    .contact-select,
    .contact-textarea {
        font-size: 16px !important;
    }
    .contact-faq-wrap {
        padding-top: 40px;
    }
    .contact-faq-heading {
        margin-bottom: 24px;
    }
    .contact-faq-grid {
        grid-template-columns: 1fr;
        gap: 14px;
    }
}

/* Small Screens & Mobile Phones (<= 600px) */
@media (max-width: 600px) {
    .contact-page-wrapper {
        padding-bottom: 60px;
    }
    .contact-sidebar-card {
        padding: 22px 18px;
        border-radius: 14px;
        gap: 18px;
    }
    .contact-channel-item {
        gap: 12px;
        padding-bottom: 16px;
    }
    .channel-icon-box {
        width: 38px;
        height: 38px;
    }
    .contact-form-card {
        padding: 24px 18px;
        border-radius: 14px;
    }
    .form-header-row {
        margin-bottom: 20px;
    }
    .quick-help-box {
        padding: 14px 16px;
    }
}

/* Ultra Narrow Phones (<= 420px) */
@media (max-width: 420px) {
    .contact-hero-wrap {
        padding: 32px 0 24px;
    }
    .contact-mini-tag {
        font-size: 10.5px;
        padding: 4px 10px;
        margin-bottom: 12px;
    }
    .contact-sidebar-card,
    .contact-form-card {
        padding: 20px 14px;
        border-radius: 12px;
    }
    .faq-box-item {
        padding: 16px 14px;
    }
}
</style>

<div class="contact-page-wrapper">
    <!-- Contact Page Skeleton Loading Overlay -->
    <div class="contact-skeleton-overlay" id="contact-skeleton-loader" aria-hidden="true">
        <div class="sk-contact-hero">
            <div class="skeleton-shimmer sk-contact-pill"></div>
            <div class="skeleton-shimmer sk-contact-title"></div>
            <div class="skeleton-shimmer sk-contact-desc"></div>
        </div>
        <div class="sk-contact-layout">
            <div class="skeleton-shimmer sk-contact-info-col"></div>
            <div class="skeleton-shimmer sk-contact-form-col"></div>
        </div>
    </div>
    <!-- Breadcrumb Bar -->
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

    <!-- 1. Hero Header -->
    <section class="contact-hero-wrap">
        <div class="container">
            <div class="contact-hero-inner">
                <div class="contact-mini-tag">
                    Customer Care &amp; Support
                </div>
                <h1 class="contact-hero-title">
                    We're here to <span class="accent-orange">help.</span>
                </h1>
                <p class="contact-hero-desc">
                    Have a question regarding device specifications, order delivery, or warranty coverage? Our dedicated hardware team is available daily with prompt, genuine assistance.
                </p>
            </div>
        </div>
    </section>

    <!-- 2. Main Layout (Sidebar + Form) -->
    <section>
        <div class="container">
            <div class="contact-main-grid">

                <!-- Left Column: Direct Channels & Information -->
                <aside class="contact-sidebar-card">
                    <div>
                        <h2 class="contact-sidebar-heading">Direct Channels</h2>
                        <p class="contact-sidebar-sub">Reach our specialist team through your preferred channel.</p>
                    </div>

                    <!-- Channel: WhatsApp (Fastest) -->
                    <?php if (function_exists('whatsapp') && whatsapp()->isEnabled()): ?>
                        <div class="contact-channel-item">
                            <div class="channel-icon-box whatsapp-box">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                            </div>
                            <div class="channel-text-wrap">
                                <span class="channel-label">WhatsApp Concierge (Fastest)</span>
                                <a href="<?= View::e(whatsapp()->getGeneralSupportUrl()) ?>" target="_blank" rel="noopener noreferrer" class="channel-value-link">
                                    <?= View::e(whatsapp()->getFormattedNumber()) ?>
                                </a>
                                <span class="channel-hint">Instant replies • 10:00 AM – 10:00 PM daily</span>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Channel: Email -->
                    <div class="contact-channel-item">
                        <div class="channel-icon-box email-box">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        </div>
                        <div class="channel-text-wrap">
                            <span class="channel-label">Email Support</span>
                            <a href="mailto:<?= View::e(setting('store_email', setting('email.sender_email', 'contact@abrarhasan.dev'))) ?>" class="channel-value-link">
                                <?= View::e(setting('store_email', setting('email.sender_email', 'contact@abrarhasan.dev'))) ?>
                            </a>
                            <span class="channel-hint">Average response time: &lt; 30 minutes</span>
                        </div>
                    </div>

                    <!-- Channel: Live Experience Hub -->
                    <div class="contact-channel-item">
                        <div class="channel-icon-box location-box">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        </div>
                        <div class="channel-text-wrap">
                            <span class="channel-label">Experience Store &amp; Hub</span>
                            <span style="font-size: 13.5px; font-weight: 600; color: #0F172A; display: block; line-height: 1.4;">
                                <?= View::e(setting('store_address', setting('general.address', 'Gulshan-2, Dhaka, Bangladesh'))) ?>
                            </span>
                            <span class="channel-hint">Saturday – Thursday: 10:00 AM – 8:00 PM</span>
                        </div>
                    </div>

                    <!-- Self-service Quick Links -->
                    <div class="quick-help-box">
                        <div class="quick-help-title">Quick Self-Service</div>
                        <ul class="quick-help-links">
                            <li>
                                <a href="/track-order">
                                    <span>Track Live Order Status</span>
                                    <span>&rarr;</span>
                                </a>
                            </li>
                            <li>
                                <a href="/returns">
                                    <span>7-Day Replacement Policy</span>
                                    <span>&rarr;</span>
                                </a>
                            </li>
                            <li>
                                <a href="/warranty">
                                    <span>Official Warranty Coverage</span>
                                    <span>&rarr;</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </aside>

                <!-- Right Column: Interactive Production Contact Form -->
                <div class="contact-form-card" id="contact-form-container">
                    <div class="form-header-row">
                        <h2 class="form-header-title">Send a Message</h2>
                        <p class="form-header-sub">Fill out the form below. We log every request and reply directly to your email or WhatsApp.</p>
                    </div>

                    <!-- Flash Banners for Server-side fallback -->
                    <?php if ($success): ?>
                        <div class="contact-alert-box alert-success" role="alert">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
                            <div>
                                <strong>Message Sent Successfully!</strong> We have received your query and will reply within 30 minutes during business hours.
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($error): ?>
                        <div class="contact-alert-box alert-error" role="alert">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            <div><?= View::e($error) ?></div>
                        </div>
                    <?php endif; ?>

                    <!-- Dynamic Client Alert Container -->
                    <div id="contact-client-alert" style="display: none;"></div>

                    <!-- Form Element -->
                    <form action="/contact" method="POST" id="contact-form" novalidate>
                        <?= csrf_field() ?>

                        <!-- Anti-spam Honeypot (Invisible to real users, catches automated bots) -->
                        <div style="display: none;" aria-hidden="true">
                            <input type="text" name="website_hp_check" tabindex="-1" autocomplete="off">
                        </div>

                        <!-- Row 1: Name & Email -->
                        <div class="contact-form-grid">
                            <div class="form-field-group">
                                <label for="contact-name">Your Full Name <span class="req">*</span></label>
                                <input 
                                    type="text" 
                                    id="contact-name" 
                                    name="name" 
                                    class="contact-input" 
                                    placeholder="e.g. Tanvir Ahmed" 
                                    value="<?= View::e($old['name'] ?? '') ?>" 
                                    required 
                                    autocomplete="name"
                                >
                            </div>
                            <div class="form-field-group">
                                <label for="contact-email">Email Address <span class="req">*</span></label>
                                <input 
                                    type="email" 
                                    id="contact-email" 
                                    name="email" 
                                    class="contact-input" 
                                    placeholder="tanvir@example.com" 
                                    value="<?= View::e($old['email'] ?? '') ?>" 
                                    required 
                                    autocomplete="email"
                                >
                            </div>
                        </div>

                        <!-- Row 2: Phone & Topic -->
                        <div class="contact-form-grid">
                            <div class="form-field-group">
                                <label for="contact-phone">Phone Number <span style="font-weight: 400; color: #94A3B8;">(Optional)</span></label>
                                <input 
                                    type="tel" 
                                    id="contact-phone" 
                                    name="phone" 
                                    class="contact-input" 
                                    placeholder="+88017XXXXXXXX" 
                                    value="<?= View::e($old['phone'] ?? '') ?>"
                                    autocomplete="tel"
                                >
                            </div>
                            <div class="form-field-group">
                                <label for="contact-topic">Inquiry Topic <span class="req">*</span></label>
                                <select id="contact-topic" name="topic" class="contact-select" required>
                                    <option value="">— Select a topic —</option>
                                    <?php
                                    $topics = [
                                        'General Inquiry'                 => 'General Store Question',
                                        'Order Status & Tracking'         => 'Order Status & Delivery Tracking',
                                        'Pre-Purchase Hardware Advice'    => 'Pre-Purchase Technical Advice',
                                        'Warranty & 7-Day Replacement'    => 'Warranty & 7-Day Replacement Claim',
                                        'Payment or Escrow Query'         => 'Payment or Escrow Assistance',
                                        'Corporate / Bulk Procurement'    => 'Corporate & Bulk Hardware Orders',
                                        'Other'                           => 'Other Inquiries'
                                    ];
                                    $selectedTopic = $old['topic'] ?? ($old['subject'] ?? '');
                                    foreach ($topics as $val => $lbl): ?>
                                        <option value="<?= View::e($val) ?>" <?= $selectedTopic === $val ? 'selected' : '' ?>>
                                            <?= View::e($lbl) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <!-- Row 3: Subject -->
                        <div class="form-field-group">
                            <label for="contact-subject">Subject Line <span class="req">*</span></label>
                            <input 
                                type="text" 
                                id="contact-subject" 
                                name="subject" 
                                class="contact-input" 
                                placeholder="Brief summary of your inquiry..." 
                                value="<?= View::e($old['subject'] ?? '') ?>" 
                                required
                            >
                        </div>

                        <!-- Row 4: Detailed Message -->
                        <div class="form-field-group">
                            <label for="contact-message">Message <span class="req">*</span></label>
                            <textarea 
                                id="contact-message" 
                                name="message" 
                                class="contact-textarea" 
                                placeholder="Describe your inquiry, order number, or device details..." 
                                required
                            ><?= View::e($old['message'] ?? '') ?></textarea>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn-submit-contact" id="contact-submit-btn">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                            <span id="submit-btn-text">Send Message</span>
                        </button>
                    </form>

                    <!-- Interactive Success Card (Revealed after successful AJAX submission) -->
                    <div class="contact-success-state" id="contact-success-state">
                        <div class="contact-success-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
                        </div>
                        <h3>Inquiry Received</h3>
                        <p id="success-state-msg">
                            Thank you! Your message has been logged in our system. A hardware specialist will review your details and respond within 30 minutes.
                        </p>
                        <div style="display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;">
                            <button type="button" class="btn-minimal-secondary" onclick="resetContactFormUI();">
                                Send Another Message
                            </button>
                            <?php if (function_exists('whatsapp') && whatsapp()->isEnabled()): ?>
                                <a href="<?= View::e(whatsapp()->getGeneralSupportUrl()) ?>" target="_blank" rel="noopener noreferrer" class="btn-minimal-primary">
                                    Chat on WhatsApp
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>

    <!-- 3. Minimalist FAQ Section -->
    <section class="contact-faq-wrap">
        <div class="container">
            <div class="contact-faq-heading">
                <h2>Frequently Asked Questions</h2>
                <p>Quick answers to common questions about our store and services.</p>
            </div>

            <div class="contact-faq-grid">
                <div class="faq-box-item">
                    <h4 class="faq-q-title">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                        How fast is order delivery?
                    </h4>
                    <p class="faq-a-desc">
                        In-stock orders inside Dhaka are dispatched the same business day (2–4 hours express). Orders outside Dhaka are delivered within 24–48 hours via priority courier.
                    </p>
                </div>

                <div class="faq-box-item">
                    <h4 class="faq-q-title">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                        How does the 7-day replacement guarantee work?
                    </h4>
                    <p class="faq-a-desc">
                        If you receive a unit with any hardware malfunction, report it within 7 days via this form or WhatsApp. We provide immediate inspection and rapid replacement.
                    </p>
                </div>

                <div class="faq-box-item">
                    <h4 class="faq-q-title">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                        Are all products genuine with official warranty?
                    </h4>
                    <p class="faq-a-desc">
                        Yes, 100%. We only source factory-sealed devices directly from authorized brand distributors. Every unit includes verified serial numbers and official warranty coverage.
                    </p>
                </div>

                <div class="faq-box-item">
                    <h4 class="faq-q-title">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                        How does ZiniPay Escrow protect my payment?
                    </h4>
                    <p class="faq-a-desc">
                        When you pay via bKash, Nagad, or cards, your funds are safely held in escrow. The store only receives payment once you confirm receipt of your device.
                    </p>
                </div>
            </div>
        </div>
    </section>

</div>

<!-- Production-Grade Interactive Client Form Script -->
<script>
(function() {
    var form = document.getElementById('contact-form');
    var submitBtn = document.getElementById('contact-submit-btn');
    var btnText = document.getElementById('submit-btn-text');
    var alertBox = document.getElementById('contact-client-alert');
    var successState = document.getElementById('contact-success-state');
    var topicSelect = document.getElementById('contact-topic');
    var subjectInput = document.getElementById('contact-subject');

    // Auto-fill subject from topic selection if empty
    if (topicSelect && subjectInput) {
        topicSelect.addEventListener('change', function() {
            if (!subjectInput.value || subjectInput.value.trim() === '') {
                subjectInput.value = topicSelect.value;
            }
        });
    }

    // Interactive AJAX Form Handling
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            // Client-Side Basic Validation
            var name = document.getElementById('contact-name').value.trim();
            var email = document.getElementById('contact-email').value.trim();
            var subject = subjectInput ? subjectInput.value.trim() : '';
            var message = document.getElementById('contact-message').value.trim();

            if (name.length < 2) {
                showAlert('Please enter your full name (at least 2 characters).', 'error');
                document.getElementById('contact-name').focus();
                return;
            }

            var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                showAlert('Please enter a valid email address.', 'error');
                document.getElementById('contact-email').focus();
                return;
            }

            if (!subject || subject.length < 2) {
                showAlert('Please select a topic or enter a subject.', 'error');
                if (subjectInput) subjectInput.focus();
                return;
            }

            if (message.length < 8) {
                showAlert('Please enter a detailed message (minimum 8 characters).', 'error');
                document.getElementById('contact-message').focus();
                return;
            }

            // Spinner & Loading State
            submitBtn.disabled = true;
            var originalBtnHtml = submitBtn.innerHTML;
            submitBtn.innerHTML = '<span class="spinner" style="width:16px;height:16px;border-width:2px;display:inline-block;vertical-align:middle;margin-right:8px;"></span> Sending...';
            hideAlert();

            var formData = new FormData(form);

            fetch(form.action || '/contact', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(function(res) {
                return res.json().then(function(data) {
                    return { status: res.status, data: data };
                });
            })
            .then(function(response) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnHtml;

                if (response.data && response.data.success) {
                    // Show smooth success state
                    form.style.display = 'none';
                    if (successState) {
                        var msgEl = document.getElementById('success-state-msg');
                        if (msgEl && response.data.message) {
                            msgEl.textContent = response.data.message;
                        }
                        successState.style.display = 'block';
                    }
                    if (window.Toast) {
                        window.Toast.success(response.data.message || 'Inquiry submitted successfully!');
                    }
                } else {
                    var errorMsg = (response.data && response.data.message) ? response.data.message : 'Failed to send message. Please try again.';
                    showAlert(errorMsg, 'error');
                }
            })
            .catch(function(err) {
                // Network or fallback error — fall back to standard form submit
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnHtml;
                form.submit();
            });
        });
    }

    function showAlert(msg, type) {
        if (!alertBox) return;
        alertBox.className = 'contact-alert-box alert-' + type;
        alertBox.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg><div>' + msg + '</div>';
        alertBox.style.display = 'flex';
        alertBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function hideAlert() {
        if (!alertBox) return;
        alertBox.style.display = 'none';
        alertBox.innerHTML = '';
    }

    window.resetContactFormUI = function() {
        if (form) {
            form.reset();
            form.style.display = 'block';
        }
        if (successState) successState.style.display = 'none';
        hideAlert();
    };

    // Ultra-Smooth Page Skeleton Loader Handler
    function hideContactSkeleton() {
        var sk = document.getElementById('contact-skeleton-loader');
        if (sk && !sk.classList.contains('is-hidden')) {
            sk.classList.add('is-hidden');
            setTimeout(function() {
                sk.style.display = 'none';
            }, 350);
        }
    }
    if (document.readyState === 'complete') {
        setTimeout(hideContactSkeleton, 200);
    } else {
        window.addEventListener('load', function() {
            setTimeout(hideContactSkeleton, 200);
        });
        setTimeout(hideContactSkeleton, 600);
    }
})();
</script>
