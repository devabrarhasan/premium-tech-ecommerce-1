<?php
/**
 * Privacy Policy Page — Ultra-Premium Minimalist Production Edition
 * Designed with Orange Theme (#EA580C) & Integrated Skeleton Loading
 *
 * @var string $pageTitle
 * @var string $metaDesc
 * @var string $updatedAt
 * @var array $breadcrumbs
 */
use App\Core\View;
$storeName = config('app.name', 'ubuyee');
?>

<style>
/* ==========================================================================
   PRIVACY POLICY — MINIMALIST, EDITORIAL & ULTRA-PREMIUM PRODUCTION STYLES
   ========================================================================== */
.privacy-page-wrapper {
    background: #FFFFFF;
    color: #0F172A;
    padding-bottom: 96px;
    position: relative;
    font-family: inherit;
    min-height: 80vh;
    overflow-x: hidden;
}

/* 1. Page Skeleton Loader Overlay */
.policy-skeleton-overlay {
    position: absolute;
    inset: 0;
    background: #FFFFFF;
    z-index: 40;
    pointer-events: none;
    transition: opacity 0.35s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.35s ease;
    overflow: hidden;
    padding-bottom: 100px;
}
.policy-skeleton-overlay.is-hidden {
    opacity: 0 !important;
    visibility: hidden !important;
}
.sk-hero-box {
    padding: 72px 20px 48px;
    background: #FAFAFA;
    border-bottom: 1px solid #F1F5F9;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 16px;
}
.sk-hero-badge { width: 220px; height: 28px; border-radius: 9999px; }
.sk-hero-title { width: clamp(240px, 45%, 440px); height: 42px; border-radius: 10px; }
.sk-hero-meta { width: clamp(200px, 35%, 320px); height: 18px; border-radius: 6px; }
.sk-trust-strip {
    max-width: 1200px;
    margin: 32px auto 0;
    padding: 0 20px;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
}
.sk-trust-card { height: 76px; border-radius: 12px; }
.sk-main-layout {
    max-width: 1200px;
    margin: 40px auto 0;
    padding: 0 20px;
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 40px;
}
.sk-sidebar { height: 440px; border-radius: 16px; }
.sk-body-col { display: flex; flex-direction: column; gap: 24px; }
.sk-card-item { height: 160px; border-radius: 16px; }

@media (max-width: 992px) {
    .sk-trust-strip { grid-template-columns: repeat(2, 1fr); }
    .sk-main-layout { grid-template-columns: 1fr; }
    .sk-sidebar { display: none; }
}
@media (max-width: 640px) {
    .sk-trust-strip { grid-template-columns: 1fr; }
    .sk-hero-box { padding: 48px 16px 32px; }
}

/* 2. Editorial Hero Header */
.privacy-hero-section {
    padding: 68px 0 44px;
    background: linear-gradient(180deg, #FAFAFA 0%, #FFFFFF 100%);
    border-bottom: 1px solid #F1F5F9;
    position: relative;
    text-align: center;
}
.privacy-hero-inner {
    max-width: 760px;
    margin: 0 auto;
    padding: 0 16px;
}
.privacy-badge-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 14px;
    border-radius: 9999px;
    background: #FFF7ED;
    border: 1px solid #FFEDD5;
    color: #EA580C;
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    margin-bottom: 18px;
    line-height: 1;
}
.privacy-badge-pill .pill-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #EA580C;
}
.privacy-hero-title {
    font-family: 'Manrope', var(--font-display, sans-serif);
    font-size: clamp(26px, 4.2vw, 44px);
    font-weight: 800;
    letter-spacing: -0.03em;
    color: #0F172A;
    margin: 0 0 14px;
    line-height: 1.18;
    overflow-wrap: break-word;
}
.privacy-hero-subtitle {
    font-size: 15px;
    color: #64748B;
    line-height: 1.6;
    margin: 0 0 20px;
    overflow-wrap: break-word;
}
.privacy-hero-meta-row {
    display: inline-flex;
    align-items: center;
    gap: 16px;
    font-size: 13px;
    color: #64748B;
    background: #FFFFFF;
    padding: 8px 18px;
    border-radius: 9999px;
    border: 1px solid #E2E8F0;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    flex-wrap: wrap;
    justify-content: center;
    max-width: 100%;
}
.privacy-meta-item {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-weight: 500;
}
.privacy-meta-sep {
    color: #CBD5E1;
    font-size: 10px;
}

/* 3. Trust Highlights Strip */
.privacy-trust-strip {
    padding: 32px 0 12px;
}
.privacy-trust-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
}
.privacy-trust-card {
    background: #FAFAFA;
    border: 1px solid #F1F5F9;
    border-radius: 14px;
    padding: 16px 18px;
    display: flex;
    align-items: center;
    gap: 14px;
    transition: all 0.2s ease;
    min-width: 0;
}
.privacy-trust-card:hover {
    background: #FFFFFF;
    border-color: #FFEDD5;
    box-shadow: 0 6px 18px -4px rgba(234, 88, 12, 0.08);
    transform: translateY(-2px);
}
.privacy-trust-icon-box {
    width: 42px;
    height: 42px;
    border-radius: 10px;
    background: #FFF7ED;
    border: 1px solid #FFEDD5;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #EA580C;
    flex-shrink: 0;
}
.privacy-trust-card-content {
    min-width: 0;
}
.privacy-trust-card-content h4 {
    font-size: 13.5px;
    font-weight: 700;
    color: #0F172A;
    margin: 0 0 2px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.privacy-trust-card-content p {
    font-size: 12px;
    color: #64748B;
    margin: 0;
    line-height: 1.4;
}

/* 4. Two-Column Layout */
.privacy-layout-grid {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 40px;
    padding-top: 36px;
    align-items: start;
}

/* 5. Sticky Navigation Sidebar */
.privacy-sidebar-sticky {
    position: sticky;
    top: 96px;
    display: flex;
    flex-direction: column;
    gap: 20px;
}
.privacy-nav-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 16px;
    padding: 22px 20px;
    box-shadow: 0 4px 20px -4px rgba(15, 23, 42, 0.04);
}
.privacy-nav-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 14px;
    padding-bottom: 12px;
    border-bottom: 1px solid #F1F5F9;
}
.privacy-nav-header h3 {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.07em;
    color: #94A3B8;
    margin: 0;
}
.privacy-nav-count-badge {
    font-size: 10.5px;
    font-weight: 700;
    color: #EA580C;
    background: #FFF7ED;
    padding: 2px 8px;
    border-radius: 9999px;
    border: 1px solid #FFEDD5;
}
.privacy-nav-list {
    display: flex;
    flex-direction: column;
    gap: 4px;
}
.privacy-nav-link {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 12px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    color: #475569;
    text-decoration: none;
    transition: all 0.15s ease;
    border: 1px solid transparent;
}
.privacy-nav-link .nav-num {
    font-size: 11px;
    font-weight: 700;
    color: #94A3B8;
    width: 20px;
    flex-shrink: 0;
}
.privacy-nav-link:hover {
    background: #FFF7ED;
    color: #EA580C;
    transform: translateX(2px);
}
.privacy-nav-link:hover .nav-num {
    color: #EA580C;
}
.privacy-nav-link.active {
    background: #FFF7ED !important;
    color: #EA580C !important;
    border-color: #FFEDD5 !important;
    font-weight: 700 !important;
}
.privacy-nav-link.active .nav-num {
    color: #EA580C !important;
}

/* Sidebar Action Card */
.privacy-sidebar-action-card {
    background: #FAFAFA;
    border: 1px solid #E2E8F0;
    border-radius: 16px;
    padding: 18px;
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.btn-print-policy {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    min-height: 44px;
    padding: 10px 14px;
    background: #FFFFFF;
    border: 1px solid #CBD5E1;
    border-radius: 10px;
    color: #334155;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.15s ease;
}
.btn-print-policy:hover {
    background: #F8FAFC;
    border-color: #94A3B8;
    color: #0F172A;
}
.privacy-help-box {
    background: #FFFFFF;
    border: 1px solid #F1F5F9;
    border-radius: 10px;
    padding: 12px;
    font-size: 12px;
    color: #64748B;
    line-height: 1.45;
}
.privacy-help-box a {
    color: #EA580C;
    font-weight: 600;
    text-decoration: none;
}
.privacy-help-box a:hover {
    text-decoration: underline;
}

/* 6. Policy Body Sections */
.privacy-body-col {
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 22px;
}
.privacy-card-section {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 18px;
    padding: 32px 34px;
    box-shadow: 0 2px 8px -2px rgba(15, 23, 42, 0.03);
    scroll-margin-top: 110px;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
    overflow-wrap: break-word;
    word-break: break-word;
}
.privacy-card-section:hover {
    border-color: #CBD5E1;
    box-shadow: 0 8px 24px -6px rgba(15, 23, 42, 0.06);
}
.privacy-section-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 16px;
    padding-bottom: 14px;
    border-bottom: 1px solid #F1F5F9;
}
.privacy-section-num {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background: #FFF7ED;
    border: 1px solid #FFEDD5;
    color: #EA580C;
    font-size: 13px;
    font-weight: 800;
    flex-shrink: 0;
}
.privacy-card-section h2 {
    font-family: 'Manrope', var(--font-display, sans-serif);
    font-size: 19px;
    font-weight: 800;
    letter-spacing: -0.015em;
    color: #0F172A;
    margin: 0;
    line-height: 1.3;
}
.privacy-card-section p {
    font-size: 14.5px;
    line-height: 1.75;
    color: #334155;
    margin: 0 0 12px;
    overflow-wrap: break-word;
}
.privacy-card-section p:last-child {
    margin-bottom: 0;
}
.privacy-card-section ul {
    list-style: none;
    padding: 0;
    margin: 12px 0 16px;
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.privacy-card-section ul li {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    font-size: 14px;
    line-height: 1.6;
    color: #475569;
    overflow-wrap: break-word;
}
.privacy-card-section ul li::before {
    content: '';
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #EA580C;
    margin-top: 8px;
    flex-shrink: 0;
}
.privacy-highlight-callout {
    background: #FFF7ED;
    border: 1px solid #FFEDD5;
    border-radius: 12px;
    padding: 14px 18px;
    margin: 14px 0;
    display: flex;
    align-items: flex-start;
    gap: 12px;
}
.privacy-highlight-callout svg {
    color: #EA580C;
    flex-shrink: 0;
    margin-top: 2px;
}
.privacy-highlight-callout p {
    font-size: 13.5px;
    color: #9A3412;
    margin: 0;
    line-height: 1.55;
}
.privacy-highlight-callout a {
    color: #EA580C;
    font-weight: 700;
    text-decoration: underline;
}

/* ==========================================================================
   RESPONSIVE BREAKPOINTS & TOUCH ERGONOMICS (WCAG 2.5.5)
   ========================================================================== */

/* Tablet (<= 992px) */
@media (max-width: 992px) {
    .privacy-hero-section {
        padding: 48px 0 32px;
    }
    .privacy-trust-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    .privacy-layout-grid {
        grid-template-columns: 1fr;
        gap: 20px;
        padding-top: 16px;
    }
    .privacy-sidebar-sticky {
        position: sticky;
        top: 64px;
        z-index: 30;
        background: #FFFFFF;
        padding: 8px 0;
        margin-bottom: 8px;
    }
    .privacy-nav-card {
        padding: 8px 10px;
        border-radius: 14px;
        border-color: #E2E8F0;
        box-shadow: 0 4px 16px -2px rgba(15, 23, 42, 0.08);
    }
    .privacy-nav-header {
        display: none;
    }
    .privacy-nav-list {
        flex-direction: row;
        overflow-x: auto;
        gap: 8px;
        padding: 4px 2px;
        scrollbar-width: none;
        -webkit-overflow-scrolling: touch;
        scroll-snap-type: x proximity;
    }
    .privacy-nav-list::-webkit-scrollbar {
        display: none;
    }
    .privacy-nav-link {
        white-space: nowrap;
        flex-shrink: 0;
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        min-height: 44px; /* WCAG 2.5.5 touch ergonomics */
        padding: 0 16px;
        border-radius: 9999px;
        font-size: 12.5px;
        font-weight: 600;
        gap: 6px;
        display: inline-flex;
        align-items: center;
        scroll-snap-align: start;
    }
    .privacy-nav-link .nav-num {
        width: auto;
        font-size: 11px;
    }
    .privacy-sidebar-action-card {
        display: none;
    }
    .privacy-card-section {
        scroll-margin-top: 125px;
    }
}

/* Phablets & Mobile Landscape (<= 768px) */
@media (max-width: 768px) {
    .privacy-sidebar-sticky {
        top: 62px;
    }
    .privacy-card-section {
        padding: 24px 20px;
        border-radius: 16px;
        scroll-margin-top: 120px;
    }
}

/* Small Devices (<= 640px) */
@media (max-width: 640px) {
    .privacy-page-wrapper {
        padding-bottom: 60px;
    }
    .privacy-hero-title {
        font-size: clamp(22px, 6vw, 30px);
    }
    .privacy-hero-subtitle {
        font-size: 13.5px;
        margin-bottom: 16px;
    }
    .privacy-hero-meta-row {
        gap: 8px;
        padding: 6px 12px;
        font-size: 11.5px;
        border-radius: 12px;
    }
    .privacy-meta-sep {
        display: none;
    }
    .privacy-trust-grid {
        grid-template-columns: 1fr;
        gap: 12px;
    }
    .privacy-trust-card {
        padding: 12px 14px;
    }
    .privacy-card-section {
        padding: 20px 16px;
        border-radius: 14px;
    }
    .privacy-section-header {
        gap: 10px;
        margin-bottom: 12px;
        padding-bottom: 10px;
    }
    .privacy-section-num {
        width: 28px;
        height: 28px;
        font-size: 12px;
        border-radius: 6px;
    }
    .privacy-card-section h2 {
        font-size: 16.5px;
    }
    .privacy-card-section p {
        font-size: 13.5px;
        line-height: 1.65;
    }
    .privacy-card-section ul li {
        font-size: 13px;
        gap: 8px;
    }
    .privacy-highlight-callout {
        padding: 12px 14px;
        gap: 10px;
        margin: 12px 0;
    }
    .privacy-highlight-callout p {
        font-size: 12.5px;
    }
}

/* Compact Mobile (<= 480px) */
@media (max-width: 480px) {
    .privacy-hero-section {
        padding: 32px 0 22px;
    }
    .privacy-badge-pill {
        font-size: 10px;
        padding: 4px 10px;
        margin-bottom: 12px;
    }
    .privacy-trust-strip {
        padding: 18px 0 6px;
    }
    .privacy-trust-icon-box {
        width: 36px;
        height: 36px;
        border-radius: 8px;
    }
    .privacy-trust-card-content h4 {
        font-size: 13px;
    }
    .privacy-trust-card-content p {
        font-size: 11.5px;
    }
    .privacy-nav-link {
        font-size: 12px;
        padding: 0 14px;
    }
}

/* Ultra-compact (<= 360px) */
@media (max-width: 360px) {
    .privacy-card-section {
        padding: 16px 12px;
    }
    .privacy-hero-title {
        font-size: 20px;
    }
}

/* ==========================================================================
   DARK THEME PALETTE SUPPORT ([data-theme="dark"])
   ========================================================================== */
[data-theme="dark"] .privacy-page-wrapper {
    background: #0B1120;
    color: #F1F5F9;
}
[data-theme="dark"] .privacy-hero-section {
    background: linear-gradient(180deg, #0F172A 0%, #0B1120 100%);
    border-color: #1E293B;
}
[data-theme="dark"] .privacy-hero-title {
    color: #F8FAFC;
}
[data-theme="dark"] .privacy-hero-subtitle {
    color: #94A3B8;
}
[data-theme="dark"] .privacy-hero-meta-row {
    background: #1E293B;
    border-color: #334155;
    color: #94A3B8;
}
[data-theme="dark"] .privacy-trust-card {
    background: #1E293B;
    border-color: #334155;
}
[data-theme="dark"] .privacy-trust-card:hover {
    background: #243248;
    border-color: #F97316;
}
[data-theme="dark"] .privacy-trust-card-content h4 {
    color: #F8FAFC;
}
[data-theme="dark"] .privacy-trust-card-content p {
    color: #94A3B8;
}
[data-theme="dark"] .privacy-nav-card {
    background: #1E293B;
    border-color: #334155;
}
[data-theme="dark"] .privacy-sidebar-sticky {
    background: #0B1120;
}
[data-theme="dark"] .privacy-nav-link {
    color: #CBD5E1;
    background: #0F172A;
    border-color: #334155;
}
[data-theme="dark"] .privacy-nav-link:hover {
    background: rgba(234, 88, 12, 0.14);
    color: #FB923C;
}
[data-theme="dark"] .privacy-nav-link.active {
    background: rgba(234, 88, 12, 0.2) !important;
    color: #FB923C !important;
    border-color: rgba(234, 88, 12, 0.35) !important;
}
[data-theme="dark"] .privacy-card-section {
    background: #1E293B;
    border-color: #334155;
}
[data-theme="dark"] .privacy-card-section:hover {
    border-color: #475569;
}
[data-theme="dark"] .privacy-section-header {
    border-color: #334155;
}
[data-theme="dark"] .privacy-card-section h2 {
    color: #F8FAFC;
}
[data-theme="dark"] .privacy-card-section p {
    color: #CBD5E1;
}
[data-theme="dark"] .privacy-card-section ul li {
    color: #94A3B8;
}
[data-theme="dark"] .privacy-highlight-callout {
    background: rgba(234, 88, 12, 0.12);
    border-color: rgba(234, 88, 12, 0.25);
}
[data-theme="dark"] .privacy-highlight-callout p {
    color: #FDBA74;
}
[data-theme="dark"] .privacy-sidebar-action-card,
[data-theme="dark"] .privacy-help-box {
    background: #1E293B;
    border-color: #334155;
}
[data-theme="dark"] .btn-print-policy {
    background: #0F172A;
    border-color: #334155;
    color: #F8FAFC;
}
[data-theme="dark"] .policy-skeleton-overlay {
    background: #0B1120;
}
[data-theme="dark"] .sk-hero-box {
    background: #0F172A;
    border-color: #1E293B;
}

/* Print Optimization */
@media print {
    .policy-skeleton-overlay,
    .privacy-sidebar-sticky,
    .privacy-trust-strip,
    .breadcrumb-nav {
        display: none !important;
    }
    .privacy-layout-grid {
        display: block !important;
    }
    .privacy-card-section {
        box-shadow: none !important;
        border: 1px solid #CBD5E1 !important;
        page-break-inside: avoid;
    }
}
</style>

<div class="privacy-page-wrapper">
    <!-- Integrated Smooth Skeleton Loading Overlay -->
    <div class="policy-skeleton-overlay" id="privacy-skeleton-loader" aria-hidden="true">
        <div class="sk-hero-box">
            <div class="skeleton-shimmer sk-hero-badge"></div>
            <div class="skeleton-shimmer sk-hero-title"></div>
            <div class="skeleton-shimmer sk-hero-meta"></div>
        </div>
        <div class="sk-trust-strip">
            <div class="skeleton-shimmer sk-trust-card"></div>
            <div class="skeleton-shimmer sk-trust-card"></div>
            <div class="skeleton-shimmer sk-trust-card"></div>
            <div class="skeleton-shimmer sk-trust-card"></div>
        </div>
        <div class="sk-main-layout">
            <div class="skeleton-shimmer sk-sidebar"></div>
            <div class="sk-body-col">
                <div class="skeleton-shimmer sk-card-item"></div>
                <div class="skeleton-shimmer sk-card-item"></div>
                <div class="skeleton-shimmer sk-card-item"></div>
            </div>
        </div>
    </div>

    <!-- Editorial Hero Header -->
    <section class="privacy-hero-section">
        <div class="container">
            <div class="privacy-hero-inner">
                <div class="privacy-badge-pill">
                    <span class="pill-dot"></span>
                    <span>DATA PROTECTION &amp; PRIVACY STANDARD</span>
                </div>
                <h1 class="privacy-hero-title">Privacy Policy</h1>
                <p class="privacy-hero-subtitle">
                    We treat your privacy with the utmost gravity. Learn transparently how <?= View::e($storeName) ?> 
                    collects, encrypts, and respects your personal hardware shopping data.
                </p>
                <div class="privacy-hero-meta-row">
                    <span class="privacy-meta-item">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        Last updated: <?= View::e($updatedAt) ?>
                    </span>
                    <span class="privacy-meta-sep">•</span>
                    <span class="privacy-meta-item">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        Est. read: 4 minutes
                    </span>
                    <span class="privacy-meta-sep">•</span>
                    <span class="privacy-meta-item">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        GDPR &amp; ICT Act Aligned
                    </span>
                </div>
            </div>
        </div>
    </section>

    <!-- Breadcrumb Navigation -->
    <div class="container" style="padding-top: 18px;">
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

    <!-- Trust & Policy Highlights -->
    <div class="container privacy-trust-strip">
        <div class="privacy-trust-grid">
            <div class="privacy-trust-card">
                <div class="privacy-trust-icon-box">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </div>
                <div class="privacy-trust-card-content">
                    <h4>256-Bit TLS Security</h4>
                    <p>All network data transmission fully encrypted</p>
                </div>
            </div>
            <div class="privacy-trust-card">
                <div class="privacy-trust-icon-box">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </div>
                <div class="privacy-trust-card-content">
                    <h4>Bcrypt Hashed Logins</h4>
                    <p>Passwords never saved in plain human text</p>
                </div>
            </div>
            <div class="privacy-trust-card">
                <div class="privacy-trust-icon-box">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/></svg>
                </div>
                <div class="privacy-trust-card-content">
                    <h4>No Data Reselling</h4>
                    <p>We never monetize or trade your personal info</p>
                </div>
            </div>
            <div class="privacy-trust-card">
                <div class="privacy-trust-icon-box">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                </div>
                <div class="privacy-trust-card-content">
                    <h4>Full Data Control</h4>
                    <p>Right to inspect, export, or purge account</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Layout -->
    <section>
        <div class="container">
            <div class="privacy-layout-grid">

                <!-- Sticky Sidebar -->
                <aside class="privacy-sidebar-sticky">
                    <nav class="privacy-nav-card" aria-label="Privacy Policy Table of Contents">
                        <div class="privacy-nav-header">
                            <h3>Table of Contents</h3>
                            <span class="privacy-nav-count-badge">9 SECTIONS</span>
                        </div>
                        <div class="privacy-nav-list">
                            <a href="#collection" class="privacy-nav-link"><span class="nav-num">01</span><span>Information We Collect</span></a>
                            <a href="#use" class="privacy-nav-link"><span class="nav-num">02</span><span>How We Use It</span></a>
                            <a href="#sharing" class="privacy-nav-link"><span class="nav-num">03</span><span>Sharing &amp; Disclosure</span></a>
                            <a href="#cookies" class="privacy-nav-link"><span class="nav-num">04</span><span>Cookies &amp; Tracking</span></a>
                            <a href="#security" class="privacy-nav-link"><span class="nav-num">05</span><span>Data Security Safeguards</span></a>
                            <a href="#rights" class="privacy-nav-link"><span class="nav-num">06</span><span>Your Privacy Rights</span></a>
                            <a href="#retention" class="privacy-nav-link"><span class="nav-num">07</span><span>Data Retention Policy</span></a>
                            <a href="#third-party" class="privacy-nav-link"><span class="nav-num">08</span><span>Third-Party Links</span></a>
                            <a href="#contact" class="privacy-nav-link"><span class="nav-num">09</span><span>Contact &amp; DPO</span></a>
                        </div>
                    </nav>

                    <div class="privacy-sidebar-action-card">
                        <button type="button" class="btn-print-policy" onclick="window.print()">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                            <span>Print or Save PDF</span>
                        </button>
                        <div class="privacy-help-box">
                            Need personal data export or account closure? Contact our privacy team at <a href="<?= url('/contact') ?>">Data Protection Desk</a>.
                        </div>
                    </div>
                </aside>

                <!-- Policy Body Column -->
                <div class="privacy-body-col">

                    <article class="privacy-card-section" id="collection">
                        <div class="privacy-section-header">
                            <span class="privacy-section-num">01</span>
                            <h2>1. Information We Collect</h2>
                        </div>
                        <p>When you browse, register, or procure technology products through <?= View::e($storeName) ?>, we gather specific classes of user data to fulfill our commitments:</p>
                        <ul>
                            <li><strong>Account Credentials:</strong> Full name, verified email address, phone number, and password (stored cryptographically via bcrypt with high work factor — never raw text).</li>
                            <li><strong>Order Coordinates:</strong> Delivery shipping address, receiver phone, item configurations, and special courier instructions needed to dispatch hardware.</li>
                            <li><strong>Financial Metadata:</strong> Payment verification tokens managed through ZiniPay. We <em>never</em> hold or record debit/credit card numbers or mobile financial service PINs on our servers.</li>
                            <li><strong>Session &amp; Device Metrics:</strong> Browser fingerprints, IP addresses, diagnostic error dumps, and browsing paths logged via Google Analytics for platform resilience.</li>
                            <li><strong>Customer Communications:</strong> Support inquiries, warranty escalation records, and correspondence exchanged via WhatsApp or web support tickets.</li>
                        </ul>
                    </article>

                    <article class="privacy-card-section" id="use">
                        <div class="privacy-section-header">
                            <span class="privacy-section-num">02</span>
                            <h2>2. How We Use Your Information</h2>
                        </div>
                        <p>We leverage personal information strictly for legitimate commercial and administrative operations:</p>
                        <ul>
                            <li>Processing, assembling, and tracking customer hardware orders to final doorstep handover.</li>
                            <li>Sending essential transactional notifications (OTP validations, courier dispatch alerts, invoices, recovery links).</li>
                            <li>Delivering prompt technical support, order revisions, and official warranty RMA processing.</li>
                            <li>Safeguarding our storefront against robotic abuse, account credential stuffing, and payment fraud.</li>
                            <li>Analyzing aggregate shopping flows to refine product catalog variety and responsive speed.</li>
                            <li>Satisfying statutory auditing requirements established under Bangladesh tax and trade regulations.</li>
                        </ul>
                        <div class="privacy-highlight-callout">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                            <p><strong>Our Anti-Spam Pledge:</strong> We hold a strict zero-compromise stance. <?= View::e($storeName) ?> will <strong>never</strong> monetize, lease, or sell your personal details to third-party telemarketers.</p>
                        </div>
                    </article>

                    <article class="privacy-card-section" id="sharing">
                        <div class="privacy-section-header">
                            <span class="privacy-section-num">03</span>
                            <h2>3. Sharing &amp; Disclosure</h2>
                        </div>
                        <p>We share minimal essential data solely with vetted operational partners required to run our e-commerce business:</p>
                        <ul>
                            <li><strong>ZiniPay Gateway:</strong> Processing encrypted financial checkouts and handling buyer protection escrow.</li>
                            <li><strong>Licensed Courier Partners:</strong> Recipient name, destination address, and phone number provided to Pathao, Steadfast, or RedX for physical parcel handoff.</li>
                            <li><strong>Google Analytics:</strong> Aggregated, pseudonymized site interaction patterns to optimize device responsiveness.</li>
                            <li><strong>Transactional Mail Relays:</strong> Secure authenticated SMTP gateways strictly for delivering system confirmations and security resets.</li>
                        </ul>
                        <p>We may disclose records only where legally mandated by authoritative court subpoenas or statutory law enforcement directives under Bangladesh Digital Security regulations.</p>
                    </article>

                    <article class="privacy-card-section" id="cookies">
                        <div class="privacy-section-header">
                            <span class="privacy-section-num">04</span>
                            <h2>4. Cookies &amp; Local Storage</h2>
                        </div>
                        <p>Our platform uses lightweight, modern cookie storage technologies essential to functional shopping:</p>
                        <ul>
                            <li><strong>Session &amp; Auth Cookies:</strong> Preserving shopping cart state, user session tokens, and CSRF security keys across page visits.</li>
                            <li><strong>Security Tokens:</strong> Preventing cross-site request forgery and brute-force submission attempts.</li>
                            <li><strong>Performance Metrics:</strong> Google Analytics cookies gathering aggregated, anonymous browser data without recording individual identities.</li>
                        </ul>
                        <p>You can disable non-essential cookies via browser settings, though core capabilities such as shopping cart and checkout require basic session cookies.</p>
                    </article>

                    <article class="privacy-card-section" id="security">
                        <div class="privacy-section-header">
                            <span class="privacy-section-num">05</span>
                            <h2>5. Data Security Safeguards</h2>
                        </div>
                        <p><?= View::e($storeName) ?> maintains rigorous digital safeguards at both infrastructure and application tiers:</p>
                        <ul>
                            <li>Passwords hashed using PHP's native <code style="background: #F1F5F9; padding: 2px 6px; border-radius: 4px; font-size: 13px; color: #EA580C; font-weight: 600;">password_hash()</code> with bcrypt algorithms.</li>
                            <li>All database interactions handled through parameterized PDO prepared statements, barring SQL injection risks.</li>
                            <li>CSRF security tokens enforced on all POST/PUT/DELETE web endpoints.</li>
                            <li>Automated XSS sanitation applied to all customer inputs before template rendering.</li>
                            <li>Encrypted TLS/SSL communication enforced with HSTS headers on production server clusters.</li>
                        </ul>
                    </article>

                    <article class="privacy-card-section" id="rights">
                        <div class="privacy-section-header">
                            <span class="privacy-section-num">06</span>
                            <h2>6. Your Privacy Rights</h2>
                        </div>
                        <p>Every member on <?= View::e($storeName) ?> retains comprehensive autonomy over their personal record:</p>
                        <ul>
                            <li><strong>Right of Access:</strong> Review all personal profile credentials and order histories logged in our database.</li>
                            <li><strong>Right of Rectification:</strong> Edit phone numbers, delivery addresses, or personal names at any time from your account profile.</li>
                            <li><strong>Right to Erasure:</strong> Request permanent removal of your customer account and personal history, subject only to active order fulfillment.</li>
                            <li><strong>Consent Revocation:</strong> Opt out of non-essential analytical tracking at any juncture.</li>
                        </ul>
                        <p>To exercise any data rights, simply submit a formal request via <a href="<?= url('/contact') ?>" style="color: #EA580C; font-weight: 600;">our contact page</a>.</p>
                    </article>

                    <article class="privacy-card-section" id="retention">
                        <div class="privacy-section-header">
                            <span class="privacy-section-num">07</span>
                            <h2>7. Data Retention</h2>
                        </div>
                        <p>We preserve personal records only as long as necessary to administer services and satisfy statutory bookkeeping requirements. Sales records and commercial invoices are maintained for a minimum of 5 years to support official warranty auditing and revenue compliance.</p>
                        <p>Accounts idle for more than 36 consecutive months without order activity may be automatically purged following email notification.</p>
                    </article>

                    <article class="privacy-card-section" id="third-party">
                        <div class="privacy-section-header">
                            <span class="privacy-section-num">08</span>
                            <h2>8. Third-Party Links</h2>
                        </div>
                        <p>Our catalog may feature outbound links referencing external OEM manufacturer websites, software drivers, or firmware repositories. We bear no authority or liability over external privacy governance. We advise reviewing external policies independently.</p>
                    </article>

                    <article class="privacy-card-section" id="contact">
                        <div class="privacy-section-header">
                            <span class="privacy-section-num">09</span>
                            <h2>9. Contact Us &amp; Data Protection</h2>
                        </div>
                        <p>For questions regarding this Privacy Policy, personal data inquiries, or compliance correspondence, please reach our Data Protection Officer:</p>
                        <ul>
                            <li><strong>Web Helpdesk:</strong> <a href="<?= url('/contact') ?>" style="color: #EA580C; font-weight: 600;"><?= View::e(config('app.url', 'techstore.com.bd')) ?>/contact</a></li>
                            <li><strong>Direct Email:</strong> <a href="mailto:<?= View::e(setting('email.sender_email', 'privacy@techstore.com.bd')) ?>" style="color: #EA580C; font-weight: 600;"><?= View::e(setting('email.sender_email', 'privacy@techstore.com.bd')) ?></a></li>
                            <li><strong>Direct Hotline:</strong> <?= View::e(setting('store_phone', '+880 1700-000000')) ?></li>
                        </ul>
                    </article>

                </div>
            </div>
        </div>
    </section>
</div>

<script>
// Ultra-Smooth Page Skeleton Loader Handler
(function() {
    function hidePrivacySkeleton() {
        var sk = document.getElementById('privacy-skeleton-loader');
        if (sk && !sk.classList.contains('is-hidden')) {
            sk.classList.add('is-hidden');
            setTimeout(function() {
                sk.style.display = 'none';
            }, 350);
        }
    }
    if (document.readyState === 'complete') {
        setTimeout(hidePrivacySkeleton, 200);
    } else {
        window.addEventListener('load', function() {
            setTimeout(hidePrivacySkeleton, 200);
        });
        setTimeout(hidePrivacySkeleton, 600);
    }
})();

// Modern Mobile & Desktop ScrollSpy for Privacy Policy Navigation
(function() {
    var navLinks = document.querySelectorAll('.privacy-nav-link');
    var sections = document.querySelectorAll('.privacy-card-section');
    if (!navLinks.length || !sections.length) return;

    var navList = document.querySelector('.privacy-nav-list');

    function updateActiveNav() {
        var scrollPos = window.scrollY + 140;
        var currentSectionId = '';

        sections.forEach(function(sec) {
            if (sec.offsetTop <= scrollPos) {
                currentSectionId = sec.getAttribute('id');
            }
        });

        if (currentSectionId) {
            navLinks.forEach(function(link) {
                var href = link.getAttribute('href');
                if (href === '#' + currentSectionId) {
                    if (!link.classList.contains('active')) {
                        link.classList.add('active');
                        if (navList && window.innerWidth <= 992) {
                            var linkLeft = link.offsetLeft;
                            var navScroll = navList.scrollLeft;
                            var navWidth = navList.clientWidth;
                            if (linkLeft < navScroll || linkLeft > navScroll + navWidth - 100) {
                                navList.scrollTo({ left: Math.max(0, linkLeft - 24), behavior: 'smooth' });
                            }
                        }
                    }
                } else {
                    link.classList.remove('active');
                }
            });
        }
    }

    window.addEventListener('scroll', updateActiveNav, { passive: true });
    updateActiveNav();
})();
</script>
