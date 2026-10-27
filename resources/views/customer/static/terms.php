<?php
/**
 * Terms of Service Page — Ultra-Premium Minimalist Production Edition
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
   TERMS OF SERVICE — MINIMALIST, EDITORIAL & ULTRA-PREMIUM PRODUCTION STYLES
   ========================================================================== */
.terms-page-wrapper {
    background: #FFFFFF;
    color: #0F172A;
    padding-bottom: 96px;
    position: relative;
    font-family: inherit;
    min-height: 80vh;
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
.sk-hero-badge { width: 180px; height: 28px; border-radius: 9999px; }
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

@media (max-width: 1024px) {
    .sk-trust-strip { grid-template-columns: repeat(2, 1fr); }
    .sk-main-layout { grid-template-columns: 1fr; }
    .sk-sidebar { display: none; }
}
@media (max-width: 640px) {
    .sk-trust-strip { grid-template-columns: 1fr; }
    .sk-hero-box { padding: 48px 16px 32px; }
}

/* 2. Editorial Hero Header */
.terms-hero-section {
    padding: 68px 0 44px;
    background: linear-gradient(180deg, #FAFAFA 0%, #FFFFFF 100%);
    border-bottom: 1px solid #F1F5F9;
    position: relative;
    text-align: center;
}
.terms-hero-inner {
    max-width: 760px;
    margin: 0 auto;
    padding: 0 16px;
}
.legal-badge-pill {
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
.legal-badge-pill .pill-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #EA580C;
}
.terms-hero-title {
    font-family: 'Manrope', var(--font-display, sans-serif);
    font-size: clamp(24px, 4.2vw, 44px);
    font-weight: 800;
    letter-spacing: -0.03em;
    color: #0F172A;
    margin: 0 0 14px;
    line-height: 1.18;
    overflow-wrap: break-word;
}
.terms-hero-subtitle {
    font-size: 15px;
    color: #64748B;
    line-height: 1.6;
    margin: 0 0 20px;
    overflow-wrap: break-word;
}
.terms-hero-meta-row {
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
.terms-meta-item {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-weight: 500;
}
.terms-meta-sep {
    color: #CBD5E1;
    font-size: 10px;
}

/* 3. Trust Highlights Strip */
.terms-trust-strip {
    padding: 24px 0 8px;
    width: 100%;
}
.terms-trust-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    width: 100%;
    box-sizing: border-box;
}
.terms-trust-card {
    background: #FFFFFF;
    border: 1.5px solid #F1F5F9;
    border-radius: 14px;
    padding: 16px 18px;
    display: flex;
    align-items: center;
    gap: 14px;
    transition: all 0.2s ease;
    min-width: 0;
    box-sizing: border-box;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
}
.terms-trust-card:hover {
    background: #FFFFFF;
    border-color: #FFEDD5;
    box-shadow: 0 6px 18px -4px rgba(234, 88, 12, 0.08);
    transform: translateY(-2px);
}
.terms-trust-icon-box {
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
.terms-trust-card-content {
    min-width: 0;
}
.terms-trust-card-content h4 {
    font-size: 13.5px;
    font-weight: 700;
    color: #0F172A;
    margin: 0 0 2px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.terms-trust-card-content p {
    font-size: 12px;
    color: #64748B;
    margin: 0;
    line-height: 1.4;
}

/* 4. Main Two-Column Layout (Desktop) */
.terms-layout-grid {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 40px;
    padding-top: 36px;
    align-items: start;
    width: 100%;
    min-width: 0;
    box-sizing: border-box;
}

/* 5. Sticky Navigation Sidebar */
.terms-sidebar-sticky {
    position: sticky;
    top: 96px;
    display: flex;
    flex-direction: column;
    gap: 20px;
    min-width: 0;
    max-width: 100%;
    box-sizing: border-box;
}
.terms-nav-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 16px;
    padding: 22px 20px;
    box-shadow: 0 4px 20px -4px rgba(15, 23, 42, 0.04);
    min-width: 0;
    box-sizing: border-box;
}
.terms-nav-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 14px;
    padding-bottom: 12px;
    border-bottom: 1px solid #F1F5F9;
}
.terms-nav-header h3 {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.07em;
    color: #94A3B8;
    margin: 0;
}
.terms-nav-count-badge {
    font-size: 10.5px;
    font-weight: 700;
    color: #EA580C;
    background: #FFF7ED;
    padding: 2px 8px;
    border-radius: 9999px;
    border: 1px solid #FFEDD5;
}
.terms-nav-list {
    display: flex;
    flex-direction: column;
    gap: 4px;
    min-width: 0;
    box-sizing: border-box;
}
.terms-nav-link {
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
.terms-nav-link .nav-num {
    font-size: 11px;
    font-weight: 700;
    color: #94A3B8;
    width: 20px;
    flex-shrink: 0;
}
.terms-nav-link:hover {
    background: #FFF7ED;
    color: #EA580C;
    transform: translateX(2px);
}
.terms-nav-link:hover .nav-num {
    color: #EA580C;
}
.terms-nav-link.active {
    background: #FFF7ED !important;
    color: #EA580C !important;
    border-color: #FFEDD5 !important;
    font-weight: 700 !important;
}
.terms-nav-link.active .nav-num {
    color: #EA580C !important;
}

/* Mobile Quick Jump Trigger Button (hidden on desktop > 1024px) */
.terms-mobile-quick-jump {
    display: none;
}
.terms-mobile-toc-btn {
    width: 100%;
    min-height: 48px;
    padding: 8px 14px;
    border-radius: 14px;
    border: 1.5px solid #E2E8F0;
    background: #FFFFFF;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    cursor: pointer;
    box-shadow: 0 2px 8px -2px rgba(15, 23, 42, 0.06);
    transition: all 0.2s ease;
    text-align: left;
    outline: none;
}
.terms-mobile-toc-btn:hover {
    border-color: #EA580C;
    box-shadow: 0 4px 14px -3px rgba(234, 88, 12, 0.15);
}
.terms-toc-btn-left {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
    flex: 1;
}
.terms-toc-btn-icon {
    width: 28px;
    height: 28px;
    border-radius: 8px;
    background: #FFF7ED;
    color: #EA580C;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.terms-toc-active-title {
    font-size: 13.5px;
    font-weight: 700;
    color: #0F172A;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.terms-toc-btn-right {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
}
.terms-toc-count-pill {
    font-size: 11px;
    font-weight: 700;
    color: #EA580C;
    background: #FFF7ED;
    padding: 3px 9px;
    border-radius: 9999px;
    border: 1px solid #FFEDD5;
}
.terms-toc-btn-arrow {
    color: #64748B;
    transition: transform 0.2s ease;
}

/* Mobile & Tablet Bottom Sheet Drawer Modal */
.terms-toc-sheet-drawer {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 2000;
}
.terms-toc-sheet-drawer.active {
    display: block;
}
.terms-toc-sheet-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.55);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    animation: termsFadeIn 0.2s ease forwards;
}
.terms-toc-sheet-content {
    position: fixed;
    left: 0;
    right: 0;
    bottom: 0;
    max-height: 82vh;
    background: #FFFFFF;
    border-radius: 24px 24px 0 0;
    z-index: 2001;
    display: flex;
    flex-direction: column;
    box-shadow: 0 -10px 40px rgba(15, 23, 42, 0.2);
    animation: termsSlideUp 0.28s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    overflow: hidden;
}
@keyframes termsFadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}
@keyframes termsSlideUp {
    from { transform: translateY(100%); }
    to { transform: translateY(0); }
}

@media (min-width: 641px) and (max-width: 1024px) {
    .terms-toc-sheet-content {
        left: 50% !important;
        right: auto !important;
        bottom: 50% !important;
        transform: translate(-50%, 50%) !important;
        width: 90% !important;
        max-width: 480px !important;
        max-height: 75vh !important;
        border-radius: 20px !important;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.25) !important;
        animation: termsPopIn 0.25s cubic-bezier(0.16, 1, 0.3, 1) forwards !important;
    }
    @keyframes termsPopIn {
        from { opacity: 0; transform: translate(-50%, 46%) scale(0.96); }
        to { opacity: 1; transform: translate(-50%, 50%) scale(1); }
    }
}

.terms-sheet-handle {
    width: 38px;
    height: 4px;
    border-radius: 9999px;
    background: #E2E8F0;
    margin: 10px auto 4px;
    flex-shrink: 0;
}
.terms-sheet-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 20px 14px;
    border-bottom: 1px solid #F1F5F9;
    flex-shrink: 0;
}
.terms-sheet-header-title {
    display: flex;
    align-items: center;
    gap: 12px;
}
.terms-sheet-icon-box {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: #FFF7ED;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.terms-sheet-header h3 {
    font-size: 16px;
    font-weight: 800;
    color: #0F172A;
    margin: 0;
    letter-spacing: -0.01em;
}
.terms-sheet-subtitle {
    font-size: 12px;
    color: #64748B;
    margin: 2px 0 0 0;
}
.terms-sheet-close-btn {
    width: 34px;
    height: 34px;
    border-radius: 9999px;
    background: #F1F5F9;
    border: none;
    color: #64748B;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.15s ease;
}
.terms-sheet-close-btn:hover {
    background: #E2E8F0;
    color: #0F172A;
}

/* Sheet Search Box */
.terms-sheet-search-wrap {
    padding: 12px 20px;
    position: relative;
    border-bottom: 1px solid #F1F5F9;
    background: #FAFAFA;
    flex-shrink: 0;
}
.terms-sheet-search-icon {
    position: absolute;
    left: 32px;
    top: 50%;
    transform: translateY(-50%);
    pointer-events: none;
}
.terms-sheet-search-input {
    width: 100%;
    height: 40px;
    padding: 0 36px 0 38px;
    border-radius: 10px;
    border: 1px solid #E2E8F0;
    background: #FFFFFF;
    font-size: 13.5px;
    color: #0F172A;
    outline: none;
    box-sizing: border-box;
    transition: border-color 0.15s ease;
}
.terms-sheet-search-input:focus {
    border-color: #EA580C;
    box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.1);
}
.terms-sheet-search-clear {
    position: absolute;
    right: 30px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #94A3B8;
    cursor: pointer;
    padding: 4px;
}

/* Sheet Items List */
.terms-sheet-body {
    padding: 12px 16px 24px;
    overflow-y: auto;
    -webkit-overflow-scrolling: touch;
    flex: 1 1 auto;
    max-height: calc(82vh - 150px);
}
.terms-sheet-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 11px 14px;
    border-radius: 12px;
    border: 1px solid #F1F5F9;
    background: #FFFFFF;
    margin-bottom: 6px;
    text-decoration: none;
    transition: all 0.15s ease;
    cursor: pointer;
}
.terms-sheet-item:hover {
    background: #FFF7ED;
    border-color: #FFEDD5;
}
.terms-sheet-item.active {
    background: #FFF7ED !important;
    border-color: #FED7AA !important;
    box-shadow: 0 2px 6px rgba(234, 88, 12, 0.08);
}
.terms-sheet-item-num {
    width: 28px;
    height: 28px;
    border-radius: 8px;
    background: #F1F5F9;
    color: #64748B;
    font-size: 11.5px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: all 0.15s ease;
}
.terms-sheet-item.active .terms-sheet-item-num {
    background: #EA580C;
    color: #FFFFFF;
}
.terms-sheet-item-text {
    font-size: 13.5px;
    font-weight: 600;
    color: #334155;
    flex: 1;
}
.terms-sheet-item.active .terms-sheet-item-text {
    color: #EA580C;
    font-weight: 700;
}
.terms-sheet-item-check {
    color: transparent;
    transition: all 0.15s ease;
    display: flex;
    align-items: center;
}
.terms-sheet-item.active .terms-sheet-item-check {
    color: #EA580C;
}
.terms-sheet-empty-state {
    padding: 30px 16px;
    text-align: center;
    color: #94A3B8;
    font-size: 13.5px;
}

/* Sidebar Action Card */
.terms-sidebar-action-card {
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
.terms-help-box {
    background: #FFFFFF;
    border: 1px solid #F1F5F9;
    border-radius: 10px;
    padding: 12px;
    font-size: 12px;
    color: #64748B;
    line-height: 1.45;
}
.terms-help-box a {
    color: #EA580C;
    font-weight: 600;
    text-decoration: none;
}
.terms-help-box a:hover {
    text-decoration: underline;
}

/* 6. Policy Body Sections */
.terms-body-col {
    min-width: 0;
    max-width: 100%;
    display: flex;
    flex-direction: column;
    gap: 22px;
    box-sizing: border-box;
}
.terms-card-section {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 18px;
    padding: 32px 34px;
    box-shadow: 0 2px 8px -2px rgba(15, 23, 42, 0.03);
    scroll-margin-top: 110px;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
    overflow-wrap: break-word;
    word-break: break-word;
    min-width: 0;
    max-width: 100%;
    box-sizing: border-box;
}
.terms-card-section:hover {
    border-color: #CBD5E1;
    box-shadow: 0 8px 24px -6px rgba(15, 23, 42, 0.06);
}
.terms-section-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 16px;
    padding-bottom: 14px;
    border-bottom: 1px solid #F1F5F9;
}
.terms-section-num {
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
.terms-card-section h2 {
    font-family: 'Manrope', var(--font-display, sans-serif);
    font-size: 19px;
    font-weight: 800;
    letter-spacing: -0.015em;
    color: #0F172A;
    margin: 0;
    line-height: 1.3;
}
.terms-card-section p {
    font-size: 14.5px;
    line-height: 1.75;
    color: #334155;
    margin: 0 0 12px;
    overflow-wrap: break-word;
}
.terms-card-section p:last-child {
    margin-bottom: 0;
}
.terms-card-section ul {
    list-style: none;
    padding: 0;
    margin: 12px 0 16px;
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.terms-card-section ul li {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    font-size: 14px;
    line-height: 1.6;
    color: #475569;
    overflow-wrap: break-word;
}
.terms-card-section ul li::before {
    content: '';
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #EA580C;
    margin-top: 8px;
    flex-shrink: 0;
}
.terms-highlight-callout {
    background: #FFF7ED;
    border: 1px solid #FFEDD5;
    border-radius: 12px;
    padding: 14px 18px;
    margin: 14px 0;
    display: flex;
    align-items: flex-start;
    gap: 12px;
    max-width: 100%;
    box-sizing: border-box;
}
.terms-highlight-callout svg {
    color: #EA580C;
    flex-shrink: 0;
    margin-top: 2px;
}
.terms-highlight-callout p {
    font-size: 13.5px;
    color: #9A3412;
    margin: 0;
    line-height: 1.55;
}
.terms-highlight-callout a {
    color: #EA580C;
    font-weight: 700;
    text-decoration: underline;
}

/* ==========================================================================
   PRODUCTION RESPONSIVE BREAKPOINTS (Tablets <= 1024px & Mobile)
   ========================================================================== */

/* Tablets & Small Laptops (<= 1024px) */
@media (max-width: 1024px) {
    .terms-hero-section {
        padding: 48px 0 32px;
    }
    .terms-trust-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
    }
    /* Switch from 2-column grid to full-width block to eliminate any grid overflow */
    .terms-layout-grid {
        display: block !important;
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        padding-top: 18px !important;
        margin: 0 !important;
    }
    .terms-sidebar-sticky {
        position: sticky !important;
        top: 64px !important;
        z-index: 25 !important;
        background: rgba(255, 255, 255, 0.98) !important;
        backdrop-filter: blur(12px) !important;
        -webkit-backdrop-filter: blur(12px) !important;
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        box-sizing: border-box !important;
        padding: 10px 0 12px 0 !important;
        margin: 0 0 20px 0 !important;
        border-bottom: 1px solid #EEF2F6 !important;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03) !important;
    }
    .terms-mobile-quick-jump {
        display: block !important;
        width: 100% !important;
        margin-bottom: 8px !important;
        box-sizing: border-box !important;
    }
    .terms-nav-card {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        padding: 0 !important;
        border: none !important;
        background: transparent !important;
        box-shadow: none !important;
        box-sizing: border-box !important;
    }
    .terms-nav-header {
        display: none !important;
    }
    .terms-nav-list {
        display: flex !important;
        flex-direction: row !important;
        flex-wrap: nowrap !important;
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch !important;
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        box-sizing: border-box !important;
        gap: 8px !important;
        padding: 4px 2px !important;
        scrollbar-width: none !important;
    }
    .terms-nav-list::-webkit-scrollbar {
        display: none !important;
    }
    .terms-nav-link {
        flex: 0 0 auto !important;
        white-space: nowrap !important;
        display: inline-flex !important;
        align-items: center !important;
        min-height: 44px !important;
        padding: 0 16px !important;
        border-radius: 9999px !important;
        background: #F8FAFC !important;
        border: 1.5px solid #E2E8F0 !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        color: #475569 !important;
        gap: 6px !important;
        box-sizing: border-box !important;
    }
    .terms-nav-link:hover {
        background: #FFF7ED !important;
        border-color: #FFEDD5 !important;
        color: #EA580C !important;
    }
    .terms-nav-link.active {
        background: #EA580C !important;
        border-color: #EA580C !important;
        color: #FFFFFF !important;
        box-shadow: 0 2px 8px rgba(234, 88, 12, 0.3) !important;
    }
    .terms-nav-link.active .nav-num {
        color: #FFFFFF !important;
    }
    .terms-sidebar-action-card {
        display: none !important;
    }
    .terms-body-col {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        box-sizing: border-box !important;
        gap: 18px !important;
    }
    .terms-card-section {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        padding: 24px 22px !important;
        border-radius: 16px !important;
        scroll-margin-top: 140px !important;
        box-sizing: border-box !important;
    }
}

/* Standard Tablets (<= 992px) */
@media (max-width: 992px) {
    .terms-hero-section {
        padding: 44px 0 28px;
    }
}

/* Phablets & Mobile Devices (<= 768px) */
@media (max-width: 768px) {
    .terms-sidebar-sticky {
        top: 62px !important;
        padding: 8px 0 !important;
    }
    .terms-trust-grid {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 12px !important;
    }
    .terms-card-section {
        scroll-margin-top: 135px !important;
    }
}

/* Small Devices (<= 640px) */
@media (max-width: 640px) {
    .terms-page-wrapper {
        padding-bottom: 60px;
    }
    .terms-hero-section {
        padding: 38px 0 26px;
    }
    .terms-trust-grid {
        grid-template-columns: 1fr !important;
        gap: 10px !important;
    }
    .terms-hero-title {
        font-size: clamp(22px, 6vw, 30px);
    }
    .terms-hero-subtitle {
        font-size: 13.5px;
        margin-bottom: 16px;
    }
    .terms-hero-meta-row {
        gap: 8px;
        padding: 6px 12px;
        font-size: 11.5px;
        border-radius: 12px;
    }
    .terms-meta-sep {
        display: none;
    }
    .terms-trust-card {
        padding: 12px 14px;
    }
    .terms-card-section {
        padding: 20px 16px !important;
        border-radius: 14px !important;
    }
    .terms-section-header {
        gap: 10px;
        margin-bottom: 12px;
        padding-bottom: 10px;
    }
    .terms-section-num {
        width: 28px;
        height: 28px;
        font-size: 12px;
        border-radius: 6px;
    }
    .terms-card-section h2 {
        font-size: 16.5px;
    }
    .terms-card-section p {
        font-size: 13.5px;
        line-height: 1.65;
    }
    .terms-card-section ul li {
        font-size: 13px;
        gap: 8px;
    }
    .terms-highlight-callout {
        padding: 12px 14px;
        gap: 10px;
        margin: 12px 0;
    }
    .terms-highlight-callout p {
        font-size: 12.5px;
    }
}

/* Compact Mobile (<= 480px) */
@media (max-width: 480px) {
    .terms-hero-section {
        padding: 30px 0 20px;
    }
    .legal-badge-pill {
        font-size: 10px;
        padding: 4px 10px;
        margin-bottom: 12px;
    }
    .terms-trust-strip {
        padding: 18px 0 6px;
    }
    .terms-trust-icon-box {
        width: 36px;
        height: 36px;
        border-radius: 8px;
    }
    .terms-trust-card-content h4 {
        font-size: 13px;
    }
    .terms-trust-card-content p {
        font-size: 11.5px;
    }
    .terms-card-section {
        padding: 16px 14px !important;
        border-radius: 12px !important;
    }
}

/* Ultra-compact (<= 360px) */
@media (max-width: 360px) {
    .terms-card-section {
        padding: 14px 10px !important;
    }
    .terms-hero-title {
        font-size: 20px;
    }
}

/* ==========================================================================
   DARK THEME PALETTE SUPPORT ([data-theme="dark"])
   ========================================================================== */
[data-theme="dark"] .terms-page-wrapper {
    background: #0B1120;
    color: #F1F5F9;
}
[data-theme="dark"] .terms-hero-section {
    background: linear-gradient(180deg, #0F172A 0%, #0B1120 100%);
    border-color: #1E293B;
}
[data-theme="dark"] .terms-hero-title {
    color: #F8FAFC;
}
[data-theme="dark"] .terms-hero-subtitle {
    color: #94A3B8;
}
[data-theme="dark"] .terms-hero-meta-row {
    background: #1E293B;
    border-color: #334155;
    color: #94A3B8;
}
[data-theme="dark"] .terms-trust-card {
    background: #1E293B;
    border-color: #334155;
}
[data-theme="dark"] .terms-trust-card:hover {
    background: #243248;
    border-color: #F97316;
}
[data-theme="dark"] .terms-trust-card-content h4 {
    color: #F8FAFC;
}
[data-theme="dark"] .terms-trust-card-content p {
    color: #94A3B8;
}
[data-theme="dark"] .terms-nav-card {
    background: #1E293B;
    border-color: #334155;
}
[data-theme="dark"] .terms-sidebar-sticky {
    background: #0B1120 !important;
    border-color: #1E293B !important;
}
[data-theme="dark"] .terms-mobile-toc-btn {
    background: #1E293B;
    border-color: #334155;
    color: #F8FAFC;
}
[data-theme="dark"] .terms-toc-active-title {
    color: #F8FAFC;
}
[data-theme="dark"] .terms-toc-btn-icon {
    background: rgba(234, 88, 12, 0.15);
    color: #FB923C;
}
[data-theme="dark"] .terms-toc-sheet-content {
    background: #0F172A;
    border-top: 1px solid #1E293B;
}
[data-theme="dark"] .terms-sheet-handle {
    background: #334155;
}
[data-theme="dark"] .terms-sheet-header {
    border-color: #1E293B;
}
[data-theme="dark"] .terms-sheet-header h3 {
    color: #F8FAFC;
}
[data-theme="dark"] .terms-sheet-subtitle {
    color: #94A3B8;
}
[data-theme="dark"] .terms-sheet-close-btn {
    background: #1E293B;
    color: #94A3B8;
}
[data-theme="dark"] .terms-sheet-search-wrap {
    background: #0B1120;
    border-color: #1E293B;
}
[data-theme="dark"] .terms-sheet-search-input {
    background: #1E293B;
    border-color: #334155;
    color: #F8FAFC;
}
[data-theme="dark"] .terms-sheet-item {
    background: #1E293B;
    border-color: #334155;
}
[data-theme="dark"] .terms-sheet-item:hover {
    background: #243248;
}
[data-theme="dark"] .terms-sheet-item-num {
    background: #0F172A;
    color: #94A3B8;
}
[data-theme="dark"] .terms-sheet-item-text {
    color: #CBD5E1;
}
[data-theme="dark"] .terms-sheet-item.active {
    background: rgba(234, 88, 12, 0.16) !important;
    border-color: rgba(234, 88, 12, 0.35) !important;
}
[data-theme="dark"] .terms-sheet-item.active .terms-sheet-item-text {
    color: #FB923C;
}
[data-theme="dark"] .terms-mobile-toc-select {
    background: #1E293B;
    border-color: #334155;
    color: #F8FAFC;
}
[data-theme="dark"] .terms-nav-link {
    color: #CBD5E1;
    background: #0F172A;
    border-color: #334155;
}
[data-theme="dark"] .terms-nav-link:hover {
    background: rgba(234, 88, 12, 0.14);
    color: #FB923C;
}
[data-theme="dark"] .terms-nav-link.active {
    background: #EA580C !important;
    color: #FFFFFF !important;
    border-color: #EA580C !important;
}
[data-theme="dark"] .terms-card-section {
    background: #1E293B;
    border-color: #334155;
}
[data-theme="dark"] .terms-card-section:hover {
    border-color: #475569;
}
[data-theme="dark"] .terms-section-header {
    border-color: #334155;
}
[data-theme="dark"] .terms-card-section h2 {
    color: #F8FAFC;
}
[data-theme="dark"] .terms-card-section p {
    color: #CBD5E1;
}
[data-theme="dark"] .terms-card-section ul li {
    color: #94A3B8;
}
[data-theme="dark"] .terms-highlight-callout {
    background: rgba(234, 88, 12, 0.12);
    border-color: rgba(234, 88, 12, 0.25);
}
[data-theme="dark"] .terms-highlight-callout p {
    color: #FDBA74;
}
[data-theme="dark"] .terms-sidebar-action-card,
[data-theme="dark"] .terms-help-box {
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
    .terms-sidebar-sticky,
    .terms-trust-strip,
    .breadcrumb-nav {
        display: none !important;
    }
    .terms-layout-grid {
        display: block !important;
    }
    .terms-card-section {
        box-shadow: none !important;
        border: 1px solid #CBD5E1 !important;
        page-break-inside: avoid;
    }
}
</style>

<div class="terms-page-wrapper">
    <!-- Integrated Smooth Skeleton Loading Overlay -->
    <div class="policy-skeleton-overlay" id="terms-skeleton-loader" aria-hidden="true">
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
    <section class="terms-hero-section">
        <div class="container">
            <div class="terms-hero-inner">
                <div class="legal-badge-pill">
                    <span class="pill-dot"></span>
                    <span>OFFICIAL LEGAL AGREEMENT</span>
                </div>
                <h1 class="terms-hero-title">Terms of Service</h1>
                <p class="terms-hero-subtitle">
                    Please read these terms carefully before accessing or ordering hardware from <?= View::e($storeName) ?>. 
                    By using our portal, you enter into a binding contract governed by Bangladesh e-commerce regulations.
                </p>
                <div class="terms-hero-meta-row">
                    <span class="terms-meta-item">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        Last revised: <?= View::e($updatedAt) ?>
                    </span>
                    <span class="terms-meta-sep">•</span>
                    <span class="terms-meta-item">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        Est. read: 5 minutes
                    </span>
                    <span class="terms-meta-sep">•</span>
                    <span class="terms-meta-item">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        Verified Legal Documentation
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
    <div class="terms-trust-strip">
        <div class="container">
            <div class="terms-trust-grid">
                <div class="terms-trust-card">
                    <div class="terms-trust-icon-box">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    </div>
                    <div class="terms-trust-card-content">
                        <h4>Escrow Protected</h4>
                        <p>ZiniPay holds payment until parcel arrival</p>
                    </div>
                </div>
                <div class="terms-trust-card">
                    <div class="terms-trust-icon-box">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    </div>
                    <div class="terms-trust-card-content">
                        <h4>100% Genuine Tech</h4>
                        <p>Direct authentic manufacturer sourcing</p>
                    </div>
                </div>
                <div class="terms-trust-card">
                    <div class="terms-trust-icon-box">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 14 14"/></svg>
                    </div>
                    <div class="terms-trust-card-content">
                        <h4>7-Day Replacements</h4>
                        <p>Transparent return &amp; exchange process</p>
                    </div>
                </div>
                <div class="terms-trust-card">
                    <div class="terms-trust-icon-box">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                    </div>
                    <div class="terms-trust-card-content">
                        <h4>Official Warranty</h4>
                        <p>Full manufacturer warranty honoring</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Layout -->
    <section>
        <div class="container">
            <div class="terms-layout-grid">

                <!-- Sticky Sidebar -->
                <aside class="terms-sidebar-sticky">
                    <!-- Mobile / Tablet Quick Jump Trigger Button -->
                    <div class="terms-mobile-quick-jump">
                        <button type="button" class="terms-mobile-toc-btn" id="terms-mobile-toc-btn" onclick="window.openTermsTocSheet()" aria-label="Open Table of Contents">
                            <div class="terms-toc-btn-left">
                                <span class="terms-toc-btn-icon">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M4 6h16M4 12h16M4 18h12"/></svg>
                                </span>
                                <span class="terms-toc-active-title" id="terms-toc-active-title">01. Acceptance of Terms</span>
                            </div>
                            <div class="terms-toc-btn-right">
                                <span class="terms-toc-count-pill">12 Sections</span>
                                <svg class="terms-toc-btn-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                            </div>
                        </button>
                    </div>

                    <nav class="terms-nav-card" aria-label="Terms of Service Table of Contents">
                        <div class="terms-nav-header">
                            <h3>Table of Contents</h3>
                            <span class="terms-nav-count-badge">12 SECTIONS</span>
                        </div>
                        <div class="terms-nav-list">
                            <a href="#acceptance" class="terms-nav-link"><span class="nav-num">01</span><span>Acceptance of Terms</span></a>
                            <a href="#eligibility" class="terms-nav-link"><span class="nav-num">02</span><span>Eligibility &amp; Age</span></a>
                            <a href="#ordering" class="terms-nav-link"><span class="nav-num">03</span><span>Placing Orders</span></a>
                            <a href="#pricing" class="terms-nav-link"><span class="nav-num">04</span><span>Pricing &amp; Payment</span></a>
                            <a href="#delivery" class="terms-nav-link"><span class="nav-num">05</span><span>Delivery &amp; Transit</span></a>
                            <a href="#returns-terms" class="terms-nav-link"><span class="nav-num">06</span><span>Returns &amp; Replacements</span></a>
                            <a href="#warranty-terms" class="terms-nav-link"><span class="nav-num">07</span><span>Official Warranty</span></a>
                            <a href="#accounts" class="terms-nav-link"><span class="nav-num">08</span><span>Accounts &amp; Security</span></a>
                            <a href="#ip" class="terms-nav-link"><span class="nav-num">09</span><span>Intellectual Property</span></a>
                            <a href="#liability" class="terms-nav-link"><span class="nav-num">10</span><span>Limitation of Liability</span></a>
                            <a href="#changes" class="terms-nav-link"><span class="nav-num">11</span><span>Changes to Terms</span></a>
                            <a href="#governing" class="terms-nav-link"><span class="nav-num">12</span><span>Governing Law</span></a>
                        </div>
                    </nav>
                </aside>

                <!-- Policy Body Column -->
                <div class="terms-body-col">

                    <article class="terms-card-section" id="acceptance">
                        <div class="terms-section-header">
                            <span class="terms-section-num">01</span>
                            <h2>1. Acceptance of Terms</h2>
                        </div>
                        <p>By accessing, browsing, or using <?= View::e($storeName) ?> ("the Site", "our platform"), registering an account, or purchasing consumer technology items, you explicitly confirm that you have read, understood, and consented to be legally bound by these Terms of Service.</p>
                        <p>If you disagree with any portion of these provisions, you must immediately terminate your session and refrain from placing orders.</p>
                    </article>

                    <article class="terms-card-section" id="eligibility">
                        <div class="terms-section-header">
                            <span class="terms-section-num">02</span>
                            <h2>2. Eligibility</h2>
                        </div>
                        <p>To conclude a commercial transaction on <?= View::e($storeName) ?>, you must be at least 18 years of age or possess authorized consent from a legal guardian under Bangladesh Contract Act 1872.</p>
                        <p>By checking out, you guarantee that all credentials, delivery coordinates, and payment ownership proofs submitted are accurate, current, and legally valid.</p>
                    </article>

                    <article class="terms-card-section" id="ordering">
                        <div class="terms-section-header">
                            <span class="terms-section-num">03</span>
                            <h2>3. Placing Orders</h2>
                        </div>
                        <p>All checkout submissions on <?= View::e($storeName) ?> represent purchase offers subject to commercial verification and stock validation. We reserve explicit discretion to decline or void orders under justifiable circumstances, including:</p>
                        <ul>
                            <li>Unforeseen catalog discrepancies, stock exhaustion, or supplier allocation delays.</li>
                            <li>Pricing typographical errors or algorithmic calculation anomalies.</li>
                            <li>High-risk fraud score alerts triggered by our automated checkout firewall.</li>
                            <li>ZiniPay payment gateway clearance refusal or unverified transaction tokens.</li>
                        </ul>
                        <div class="terms-highlight-callout">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            <p><strong>Order Acceptance Notice:</strong> Dispatch notice via SMS/Email constitutes legal contract fulfillment. Prior automated receipts simply confirm digital cart submission.</p>
                        </div>
                    </article>

                    <article class="terms-card-section" id="pricing">
                        <div class="terms-section-header">
                            <span class="terms-section-num">04</span>
                            <h2>4. Pricing &amp; Payment</h2>
                        </div>
                        <p>All prices listed across our catalog are denominated in <strong>Bangladeshi Taka (BDT ৳)</strong> and incorporate applicable VAT and taxes unless explicitly itemized otherwise during final checkout calculation.</p>
                        <p>Payments are transacted through <strong>ZiniPay</strong>, an accredited financial gateway operating with rigorous 256-bit TLS encryption and escrow mechanisms. Buyer funds are safeguarded in transit until successful parcel handoff.</p>
                        <p>In the rare event of an inadvertent pricing oversight, we will promptly notify you prior to parcel packaging, offering either order re-confirmation at the verified price or a 100% immediate refund.</p>
                    </article>

                    <article class="terms-card-section" id="delivery">
                        <div class="terms-section-header">
                            <span class="terms-section-num">05</span>
                            <h2>5. Delivery</h2>
                        </div>
                        <p>Delivery timelines indicated during checkout represent standard courier expectations across Dhaka Metro and regional districts. While we dispatch 96% of verified orders within 24 hours, <?= View::e($storeName) ?> cannot be held liable for third-party courier disruptions, extreme weather, or regional transit constraints.</p>
                        <p>For complete breakdown of zone thresholds and free shipping privileges, please consult our official <a href="<?= url('/shipping') ?>" style="color: #EA580C; font-weight: 600;">Shipping Policy</a>.</p>
                    </article>

                    <article class="terms-card-section" id="returns-terms">
                        <div class="terms-section-header">
                            <span class="terms-section-num">06</span>
                            <h2>6. Returns &amp; Replacements</h2>
                        </div>
                        <p>Eligible hardware items exhibiting factory faults or transit discrepancies must be registered for return inspection within <strong>7 calendar days</strong> following courier parcel delivery.</p>
                        <ul>
                            <li>Hardware must remain unblemished with original protective films, serial number stickers, and packaging intact.</li>
                            <li>Proof of purchase (invoice or digital order ID) must accompany all customer return parcels.</li>
                            <li>Consumables and software activation licenses are exempt from return privileges once unsealed.</li>
                        </ul>
                        <p>Detailed escalation procedures and RMA claim documentation are outlined in our <a href="<?= url('/returns') ?>" style="color: #EA580C; font-weight: 600;">Returns Policy</a>.</p>
                    </article>

                    <article class="terms-card-section" id="warranty-terms">
                        <div class="terms-section-header">
                            <span class="terms-section-num">07</span>
                            <h2>7. Warranty</h2>
                        </div>
                        <p>Every flagship unit sold via <?= View::e($storeName) ?> carries authentic manufacturer warranty certificates honored by accredited brand service centers throughout Bangladesh.</p>
                        <p>Physical trauma, liquid infiltration, improper overclocking, unauthorized disassembly, or altered serial labels instantly invalidate warranty coverage. See our dedicated <a href="<?= url('/warranty') ?>" style="color: #EA580C; font-weight: 600;">Warranty Policy</a>.</p>
                    </article>

                    <article class="terms-card-section" id="accounts">
                        <div class="terms-section-header">
                            <span class="terms-section-num">08</span>
                            <h2>8. Accounts &amp; Security</h2>
                        </div>
                        <p>Registered members hold sole responsibility for safeguarding their authentication credentials. We strongly advise using high-entropy passwords and distinct logins.</p>
                        <p>If you observe suspicious activity on your profile, notify our security officers immediately through <a href="<?= url('/contact') ?>" style="color: #EA580C; font-weight: 600;">our contact portal</a>. We reserve statutory rights to suspend or terminate accounts that breach platform safety.</p>
                    </article>

                    <article class="terms-card-section" id="ip">
                        <div class="terms-section-header">
                            <span class="terms-section-num">09</span>
                            <h2>9. Intellectual Property</h2>
                        </div>
                        <p>All graphical assets, typography, custom codebases, user interfaces, branding badges, and product copy presented on <?= View::e($storeName) ?> remain the intellectual property of <?= View::e($storeName) ?> or its licensed partners.</p>
                        <p>Manufacturer logos, brand names, and hardware trademarks belong entirely to their respective proprietary holders and are referenced strictly for customer hardware identification.</p>
                    </article>

                    <article class="terms-card-section" id="liability">
                        <div class="terms-section-header">
                            <span class="terms-section-num">10</span>
                            <h2>10. Limitation of Liability</h2>
                        </div>
                        <p>In no event shall <?= View::e($storeName) ?>, its founders, directors, or logistics partners be held responsible for indirect, punitive, or consequential damages resulting from digital platform usage or hardware operation.</p>
                        <p>Our cumulative financial liability for any validated dispute is strictly capped at the exact total amount paid by the customer for the specific item in question.</p>
                    </article>

                    <article class="terms-card-section" id="changes">
                        <div class="terms-section-header">
                            <span class="terms-section-num">11</span>
                            <h2>11. Changes to Terms</h2>
                        </div>
                        <p>We retain full prerogative to update, restructure, or amend these Terms of Service periodically to mirror regulatory enhancements or store feature upgrades.</p>
                        <p>The revised timestamp displayed at the apex of this document denotes current legal standing. Continued engagement with our services following updates indicates complete agreement.</p>
                    </article>

                    <article class="terms-card-section" id="governing">
                        <div class="terms-section-header">
                            <span class="terms-section-num">12</span>
                            <h2>12. Governing Law</h2>
                        </div>
                        <p>These Terms shall be interpreted, construed, and enforced in full accordance with the legal statutes of the <strong>People's Republic of Bangladesh</strong>, including the Digital Security Act and Consumer Rights Protection Act 2009.</p>
                        <p>Any unresolved dispute arising hereunder shall fall under the exclusive judicial jurisdiction of the competent courts of <strong>Dhaka, Bangladesh</strong>.</p>
                        <p>Questions or contractual inquiries? <a href="<?= url('/contact') ?>" style="color: #EA580C; font-weight: 700;">Reach out to our customer compliance team</a>.</p>
                    </article>

                </div>
            </div>
        </div>
    </section>

    <!-- Mobile & Tablet Table of Contents Bottom Sheet / Modal Drawer -->
    <div id="terms-toc-sheet-drawer" class="terms-toc-sheet-drawer" aria-hidden="true">
        <div class="terms-toc-sheet-backdrop" onclick="window.closeTermsTocSheet()"></div>
        <div class="terms-toc-sheet-content" role="dialog" aria-modal="true" aria-labelledby="terms-sheet-title">
            <div class="terms-sheet-handle"></div>

            <div class="terms-sheet-header">
                <div class="terms-sheet-header-title">
                    <div class="terms-sheet-icon-box">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#EA580C" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 6h16M4 12h16M4 18h12"/></svg>
                    </div>
                    <div>
                        <h3 id="terms-sheet-title">Table of Contents</h3>
                        <p class="terms-sheet-subtitle">Select a section to jump directly</p>
                    </div>
                </div>
                <button type="button" class="terms-sheet-close-btn" onclick="window.closeTermsTocSheet()" aria-label="Close Table of Contents">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>

            <div class="terms-sheet-search-wrap">
                <svg class="terms-sheet-search-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" id="terms-sheet-search-input" class="terms-sheet-search-input" placeholder="Search section by name or topic..." oninput="window.filterTermsSheetSections(this.value)" autocomplete="off">
                <button type="button" class="terms-sheet-search-clear" id="terms-sheet-search-clear" onclick="window.clearTermsSheetSearch()" style="display: none;" aria-label="Clear Search">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>

            <div class="terms-sheet-body" id="terms-sheet-items-list">
                <a href="#acceptance" class="terms-sheet-item active" data-section-id="acceptance" onclick="window.jumpTermsSection('acceptance', event)">
                    <span class="terms-sheet-item-num">01</span>
                    <span class="terms-sheet-item-text">Acceptance of Terms</span>
                    <span class="terms-sheet-item-check">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    </span>
                </a>
                <a href="#eligibility" class="terms-sheet-item" data-section-id="eligibility" onclick="window.jumpTermsSection('eligibility', event)">
                    <span class="terms-sheet-item-num">02</span>
                    <span class="terms-sheet-item-text">Eligibility &amp; Age</span>
                    <span class="terms-sheet-item-check">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    </span>
                </a>
                <a href="#ordering" class="terms-sheet-item" data-section-id="ordering" onclick="window.jumpTermsSection('ordering', event)">
                    <span class="terms-sheet-item-num">03</span>
                    <span class="terms-sheet-item-text">Placing Orders</span>
                    <span class="terms-sheet-item-check">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    </span>
                </a>
                <a href="#pricing" class="terms-sheet-item" data-section-id="pricing" onclick="window.jumpTermsSection('pricing', event)">
                    <span class="terms-sheet-item-num">04</span>
                    <span class="terms-sheet-item-text">Pricing &amp; Payment</span>
                    <span class="terms-sheet-item-check">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    </span>
                </a>
                <a href="#delivery" class="terms-sheet-item" data-section-id="delivery" onclick="window.jumpTermsSection('delivery', event)">
                    <span class="terms-sheet-item-num">05</span>
                    <span class="terms-sheet-item-text">Delivery &amp; Transit</span>
                    <span class="terms-sheet-item-check">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    </span>
                </a>
                <a href="#returns-terms" class="terms-sheet-item" data-section-id="returns-terms" onclick="window.jumpTermsSection('returns-terms', event)">
                    <span class="terms-sheet-item-num">06</span>
                    <span class="terms-sheet-item-text">Returns &amp; Replacements</span>
                    <span class="terms-sheet-item-check">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    </span>
                </a>
                <a href="#warranty-terms" class="terms-sheet-item" data-section-id="warranty-terms" onclick="window.jumpTermsSection('warranty-terms', event)">
                    <span class="terms-sheet-item-num">07</span>
                    <span class="terms-sheet-item-text">Official Warranty</span>
                    <span class="terms-sheet-item-check">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    </span>
                </a>
                <a href="#accounts" class="terms-sheet-item" data-section-id="accounts" onclick="window.jumpTermsSection('accounts', event)">
                    <span class="terms-sheet-item-num">08</span>
                    <span class="terms-sheet-item-text">Accounts &amp; Security</span>
                    <span class="terms-sheet-item-check">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    </span>
                </a>
                <a href="#ip" class="terms-sheet-item" data-section-id="ip" onclick="window.jumpTermsSection('ip', event)">
                    <span class="terms-sheet-item-num">09</span>
                    <span class="terms-sheet-item-text">Intellectual Property</span>
                    <span class="terms-sheet-item-check">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    </span>
                </a>
                <a href="#liability" class="terms-sheet-item" data-section-id="liability" onclick="window.jumpTermsSection('liability', event)">
                    <span class="terms-sheet-item-num">10</span>
                    <span class="terms-sheet-item-text">Limitation of Liability</span>
                    <span class="terms-sheet-item-check">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    </span>
                </a>
                <a href="#changes" class="terms-sheet-item" data-section-id="changes" onclick="window.jumpTermsSection('changes', event)">
                    <span class="terms-sheet-item-num">11</span>
                    <span class="terms-sheet-item-text">Changes to Terms</span>
                    <span class="terms-sheet-item-check">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    </span>
                </a>
                <a href="#governing" class="terms-sheet-item" data-section-id="governing" onclick="window.jumpTermsSection('governing', event)">
                    <span class="terms-sheet-item-num">12</span>
                    <span class="terms-sheet-item-text">Governing Law</span>
                    <span class="terms-sheet-item-check">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    </span>
                </a>
                <div id="terms-sheet-empty-state" class="terms-sheet-empty-state" style="display: none;">
                    <p>No matching sections found</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Ultra-Smooth Page Skeleton Loader Handler
(function() {
    function hideTermsSkeleton() {
        var sk = document.getElementById('terms-skeleton-loader');
        if (sk && !sk.classList.contains('is-hidden')) {
            sk.classList.add('is-hidden');
            setTimeout(function() {
                sk.style.display = 'none';
            }, 350);
        }
    }
    if (document.readyState === 'complete') {
        setTimeout(hideTermsSkeleton, 200);
    } else {
        window.addEventListener('load', function() {
            setTimeout(hideTermsSkeleton, 200);
        });
        setTimeout(hideTermsSkeleton, 600);
    }
})();

// Mobile Table of Contents Bottom Sheet Controller
(function() {
    window.openTermsTocSheet = function() {
        var drawer = document.getElementById('terms-toc-sheet-drawer');
        if (drawer) {
            drawer.classList.add('active');
            drawer.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            var searchInput = document.getElementById('terms-sheet-search-input');
            if (searchInput) {
                searchInput.value = '';
                window.filterTermsSheetSections('');
                setTimeout(function() {
                    searchInput.focus();
                }, 150);
            }
        }
    };

    window.closeTermsTocSheet = function() {
        var drawer = document.getElementById('terms-toc-sheet-drawer');
        if (drawer) {
            drawer.classList.remove('active');
            drawer.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }
    };

    window.jumpTermsSection = function(sectionId, event) {
        if (event) event.preventDefault();
        window.closeTermsTocSheet();
        var target = document.getElementById(sectionId);
        if (target) {
            target.scrollIntoView({ behavior: 'smooth' });
            var item = document.querySelector('.terms-sheet-item[data-section-id="' + sectionId + '"]');
            if (item) {
                var titleText = item.querySelector('.terms-sheet-item-text');
                var numText = item.querySelector('.terms-sheet-item-num');
                var activeLabel = document.getElementById('terms-toc-active-title');
                if (activeLabel && titleText && numText) {
                    activeLabel.textContent = numText.textContent + '. ' + titleText.textContent;
                }
            }
        }
    };

    window.filterTermsSheetSections = function(query) {
        var items = document.querySelectorAll('.terms-sheet-item');
        var clearBtn = document.getElementById('terms-sheet-search-clear');
        var emptyState = document.getElementById('terms-sheet-empty-state');
        var trimmed = (query || '').toLowerCase().trim();
        var matchCount = 0;

        if (clearBtn) {
            clearBtn.style.display = trimmed.length > 0 ? 'block' : 'none';
        }

        items.forEach(function(item) {
            var text = item.textContent.toLowerCase();
            if (!trimmed || text.indexOf(trimmed) !== -1) {
                item.style.display = 'flex';
                matchCount++;
            } else {
                item.style.display = 'none';
            }
        });

        if (emptyState) {
            emptyState.style.display = matchCount === 0 ? 'block' : 'none';
        }
    };

    window.clearTermsSheetSearch = function() {
        var input = document.getElementById('terms-sheet-search-input');
        if (input) {
            input.value = '';
            input.focus();
            window.filterTermsSheetSections('');
        }
    };

    // Close on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            window.closeTermsTocSheet();
        }
    });
})();

// Modern Mobile & Desktop ScrollSpy for Terms Navigation
(function() {
    var navLinks = document.querySelectorAll('.terms-nav-link');
    var sections = document.querySelectorAll('.terms-card-section');
    if (!navLinks.length || !sections.length) return;

    var navList = document.querySelector('.terms-nav-list');

    function updateActiveNav() {
        var scrollPos = window.scrollY + 150;
        var currentSectionId = '';

        sections.forEach(function(sec) {
            if (sec.offsetTop <= scrollPos) {
                currentSectionId = sec.getAttribute('id');
            }
        });

        if (currentSectionId) {
            var activeLabel = document.getElementById('terms-toc-active-title');
            var sheetItems = document.querySelectorAll('.terms-sheet-item');

            sheetItems.forEach(function(item) {
                if (item.getAttribute('data-section-id') === currentSectionId) {
                    item.classList.add('active');
                    if (activeLabel) {
                        var titleText = item.querySelector('.terms-sheet-item-text');
                        var numText = item.querySelector('.terms-sheet-item-num');
                        if (titleText && numText) {
                            activeLabel.textContent = numText.textContent + '. ' + titleText.textContent;
                        }
                    }
                } else {
                    item.classList.remove('active');
                }
            });

            navLinks.forEach(function(link) {
                var href = link.getAttribute('href');
                if (href === '#' + currentSectionId) {
                    if (!link.classList.contains('active')) {
                        link.classList.add('active');
                        if (navList && window.innerWidth <= 1024) {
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
