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
    font-size: clamp(24px, 4.2vw, 44px);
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
    padding: 24px 0 8px;
    width: 100%;
}
.privacy-trust-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    width: 100%;
    box-sizing: border-box;
}
.privacy-trust-card {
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

/* 4. Main Two-Column Layout (Desktop) */
.privacy-layout-grid {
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
.privacy-sidebar-sticky {
    position: sticky;
    top: 96px;
    display: flex;
    flex-direction: column;
    gap: 20px;
    min-width: 0;
    max-width: 100%;
    box-sizing: border-box;
}
.privacy-nav-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 16px;
    padding: 22px 20px;
    box-shadow: 0 4px 20px -4px rgba(15, 23, 42, 0.04);
    min-width: 0;
    box-sizing: border-box;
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
    min-width: 0;
    box-sizing: border-box;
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

/* Mobile Quick Jump Trigger Button (hidden on desktop > 1024px) */
.privacy-mobile-quick-jump {
    display: none;
}
.privacy-mobile-toc-btn {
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
.privacy-mobile-toc-btn:hover {
    border-color: #EA580C;
    box-shadow: 0 4px 14px -3px rgba(234, 88, 12, 0.15);
}
.privacy-toc-btn-left {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
    flex: 1;
}
.privacy-toc-btn-icon {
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
.privacy-toc-active-title {
    font-size: 13.5px;
    font-weight: 700;
    color: #0F172A;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.privacy-toc-btn-right {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
}
.privacy-toc-count-pill {
    font-size: 11px;
    font-weight: 700;
    color: #EA580C;
    background: #FFF7ED;
    padding: 3px 9px;
    border-radius: 9999px;
    border: 1px solid #FFEDD5;
}
.privacy-toc-btn-arrow {
    color: #64748B;
    transition: transform 0.2s ease;
}

/* Mobile & Tablet Bottom Sheet Drawer Modal */
.privacy-toc-sheet-drawer {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 2000;
}
.privacy-toc-sheet-drawer.active {
    display: block;
}
.privacy-toc-sheet-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.55);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    animation: privacyFadeIn 0.2s ease forwards;
}
.privacy-toc-sheet-content {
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
    animation: privacySlideUp 0.28s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    overflow: hidden;
}
@keyframes privacyFadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}
@keyframes privacySlideUp {
    from { transform: translateY(100%); }
    to { transform: translateY(0); }
}

@media (min-width: 641px) and (max-width: 1024px) {
    .privacy-toc-sheet-content {
        left: 50% !important;
        right: auto !important;
        bottom: 50% !important;
        transform: translate(-50%, 50%) !important;
        width: 90% !important;
        max-width: 480px !important;
        max-height: 75vh !important;
        border-radius: 20px !important;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.25) !important;
        animation: privacyPopIn 0.25s cubic-bezier(0.16, 1, 0.3, 1) forwards !important;
    }
    @keyframes privacyPopIn {
        from { opacity: 0; transform: translate(-50%, 46%) scale(0.96); }
        to { opacity: 1; transform: translate(-50%, 50%) scale(1); }
    }
}

.privacy-sheet-handle {
    width: 38px;
    height: 4px;
    border-radius: 9999px;
    background: #E2E8F0;
    margin: 10px auto 4px;
    flex-shrink: 0;
}
.privacy-sheet-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 20px 14px;
    border-bottom: 1px solid #F1F5F9;
    flex-shrink: 0;
}
.privacy-sheet-header-title {
    display: flex;
    align-items: center;
    gap: 12px;
}
.privacy-sheet-icon-box {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: #FFF7ED;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.privacy-sheet-header h3 {
    font-size: 16px;
    font-weight: 800;
    color: #0F172A;
    margin: 0;
    letter-spacing: -0.01em;
}
.privacy-sheet-subtitle {
    font-size: 12px;
    color: #64748B;
    margin: 2px 0 0 0;
}
.privacy-sheet-close-btn {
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
.privacy-sheet-close-btn:hover {
    background: #E2E8F0;
    color: #0F172A;
}

/* Sheet Search Box */
.privacy-sheet-search-wrap {
    padding: 12px 20px;
    position: relative;
    border-bottom: 1px solid #F1F5F9;
    background: #FAFAFA;
    flex-shrink: 0;
}
.privacy-sheet-search-icon {
    position: absolute;
    left: 32px;
    top: 50%;
    transform: translateY(-50%);
    pointer-events: none;
}
.privacy-sheet-search-input {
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
.privacy-sheet-search-input:focus {
    border-color: #EA580C;
    box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.1);
}
.privacy-sheet-search-clear {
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
.privacy-sheet-body {
    padding: 12px 16px 24px;
    overflow-y: auto;
    -webkit-overflow-scrolling: touch;
    flex: 1 1 auto;
    max-height: calc(82vh - 150px);
}
.privacy-sheet-item {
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
.privacy-sheet-item:hover {
    background: #FFF7ED;
    border-color: #FFEDD5;
}
.privacy-sheet-item.active {
    background: #FFF7ED !important;
    border-color: #FED7AA !important;
    box-shadow: 0 2px 6px rgba(234, 88, 12, 0.08);
}
.privacy-sheet-item-num {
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
.privacy-sheet-item.active .privacy-sheet-item-num {
    background: #EA580C;
    color: #FFFFFF;
}
.privacy-sheet-item-text {
    font-size: 13.5px;
    font-weight: 600;
    color: #334155;
    flex: 1;
}
.privacy-sheet-item.active .privacy-sheet-item-text {
    color: #EA580C;
    font-weight: 700;
}
.privacy-sheet-item-check {
    color: transparent;
    transition: all 0.15s ease;
    display: flex;
    align-items: center;
}
.privacy-sheet-item.active .privacy-sheet-item-check {
    color: #EA580C;
}
.privacy-sheet-empty-state {
    padding: 30px 16px;
    text-align: center;
    color: #94A3B8;
    font-size: 13.5px;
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
    max-width: 100%;
    display: flex;
    flex-direction: column;
    gap: 22px;
    box-sizing: border-box;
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
    min-width: 0;
    max-width: 100%;
    box-sizing: border-box;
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
    max-width: 100%;
    box-sizing: border-box;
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
   PRODUCTION RESPONSIVE BREAKPOINTS (Tablets <= 1024px & Mobile)
   ========================================================================== */

/* Tablets & Small Laptops (<= 1024px) */
@media (max-width: 1024px) {
    .privacy-hero-section {
        padding: 48px 0 32px;
    }
    .privacy-trust-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
    }
    /* Switch from 2-column grid to full-width block to eliminate any grid overflow */
    .privacy-layout-grid {
        display: block !important;
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        padding-top: 18px !important;
        margin: 0 !important;
    }
    .privacy-sidebar-sticky {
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
    .privacy-mobile-quick-jump {
        display: block !important;
        width: 100% !important;
        margin-bottom: 8px !important;
        box-sizing: border-box !important;
    }
    .privacy-nav-card {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        padding: 0 !important;
        border: none !important;
        background: transparent !important;
        box-shadow: none !important;
        box-sizing: border-box !important;
    }
    .privacy-nav-header {
        display: none !important;
    }
    .privacy-nav-list {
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
    .privacy-nav-list::-webkit-scrollbar {
        display: none !important;
    }
    .privacy-nav-link {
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
    .privacy-nav-link:hover {
        background: #FFF7ED !important;
        border-color: #FFEDD5 !important;
        color: #EA580C !important;
    }
    .privacy-nav-link.active {
        background: #EA580C !important;
        border-color: #EA580C !important;
        color: #FFFFFF !important;
        box-shadow: 0 2px 8px rgba(234, 88, 12, 0.3) !important;
    }
    .privacy-nav-link.active .nav-num {
        color: #FFFFFF !important;
    }
    .privacy-sidebar-action-card {
        display: none !important;
    }
    .privacy-body-col {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        box-sizing: border-box !important;
        gap: 18px !important;
    }
    .privacy-card-section {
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
    .privacy-hero-section {
        padding: 44px 0 28px;
    }
}

/* Phablets & Mobile Devices (<= 768px) */
@media (max-width: 768px) {
    .privacy-sidebar-sticky {
        top: 62px !important;
        padding: 8px 0 !important;
    }
    .privacy-trust-grid {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 12px !important;
    }
    .privacy-card-section {
        scroll-margin-top: 135px !important;
    }
}

/* Small Devices (<= 640px) */
@media (max-width: 640px) {
    .privacy-page-wrapper {
        padding-bottom: 60px;
    }
    .privacy-hero-section {
        padding: 38px 0 26px;
    }
    .privacy-trust-grid {
        grid-template-columns: 1fr !important;
        gap: 10px !important;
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
    .privacy-trust-card {
        padding: 12px 14px;
    }
    .privacy-card-section {
        padding: 20px 16px !important;
        border-radius: 14px !important;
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
        padding: 30px 0 20px;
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
    .privacy-card-section {
        padding: 16px 14px !important;
        border-radius: 12px !important;
    }
}

/* Ultra-compact (<= 360px) */
@media (max-width: 360px) {
    .privacy-card-section {
        padding: 14px 10px !important;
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
    background: #0B1120 !important;
    border-color: #1E293B !important;
}
[data-theme="dark"] .privacy-mobile-toc-btn {
    background: #1E293B;
    border-color: #334155;
    color: #F8FAFC;
}
[data-theme="dark"] .privacy-toc-active-title {
    color: #F8FAFC;
}
[data-theme="dark"] .privacy-toc-btn-icon {
    background: rgba(234, 88, 12, 0.15);
    color: #FB923C;
}
[data-theme="dark"] .privacy-toc-sheet-content {
    background: #0F172A;
    border-top: 1px solid #1E293B;
}
[data-theme="dark"] .privacy-sheet-handle {
    background: #334155;
}
[data-theme="dark"] .privacy-sheet-header {
    border-color: #1E293B;
}
[data-theme="dark"] .privacy-sheet-header h3 {
    color: #F8FAFC;
}
[data-theme="dark"] .privacy-sheet-subtitle {
    color: #94A3B8;
}
[data-theme="dark"] .privacy-sheet-close-btn {
    background: #1E293B;
    color: #94A3B8;
}
[data-theme="dark"] .privacy-sheet-search-wrap {
    background: #0B1120;
    border-color: #1E293B;
}
[data-theme="dark"] .privacy-sheet-search-input {
    background: #1E293B;
    border-color: #334155;
    color: #F8FAFC;
}
[data-theme="dark"] .privacy-sheet-item {
    background: #1E293B;
    border-color: #334155;
}
[data-theme="dark"] .privacy-sheet-item:hover {
    background: #243248;
}
[data-theme="dark"] .privacy-sheet-item-num {
    background: #0F172A;
    color: #94A3B8;
}
[data-theme="dark"] .privacy-sheet-item-text {
    color: #CBD5E1;
}
[data-theme="dark"] .privacy-sheet-item.active {
    background: rgba(234, 88, 12, 0.16) !important;
    border-color: rgba(234, 88, 12, 0.35) !important;
}
[data-theme="dark"] .privacy-sheet-item.active .privacy-sheet-item-text {
    color: #FB923C;
}
[data-theme="dark"] .privacy-mobile-toc-select {
    background: #1E293B;
    border-color: #334155;
    color: #F8FAFC;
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
    background: #EA580C !important;
    color: #FFFFFF !important;
    border-color: #EA580C !important;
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
    <div class="privacy-trust-strip">
        <div class="container">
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
    </div>

    <!-- Main Content Layout -->
    <section>
        <div class="container">
            <div class="privacy-layout-grid">

                <!-- Sticky Sidebar -->
                <aside class="privacy-sidebar-sticky">
                    <!-- Mobile / Tablet Quick Jump Trigger Button -->
                    <div class="privacy-mobile-quick-jump">
                        <button type="button" class="privacy-mobile-toc-btn" id="privacy-mobile-toc-btn" onclick="window.openPrivacyTocSheet()" aria-label="Open Table of Contents">
                            <div class="privacy-toc-btn-left">
                                <span class="privacy-toc-btn-icon">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M4 6h16M4 12h16M4 18h12"/></svg>
                                </span>
                                <span class="privacy-toc-active-title" id="privacy-toc-active-title">01. Information We Collect</span>
                            </div>
                            <div class="privacy-toc-btn-right">
                                <span class="privacy-toc-count-pill">9 Sections</span>
                                <svg class="privacy-toc-btn-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                            </div>
                        </button>
                    </div>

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

    <!-- Mobile & Tablet Table of Contents Bottom Sheet / Modal Drawer -->
    <div id="privacy-toc-sheet-drawer" class="privacy-toc-sheet-drawer" aria-hidden="true">
        <div class="privacy-toc-sheet-backdrop" onclick="window.closePrivacyTocSheet()"></div>
        <div class="privacy-toc-sheet-content" role="dialog" aria-modal="true" aria-labelledby="privacy-sheet-title">
            <div class="privacy-sheet-handle"></div>

            <div class="privacy-sheet-header">
                <div class="privacy-sheet-header-title">
                    <div class="privacy-sheet-icon-box">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#EA580C" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 6h16M4 12h16M4 18h12"/></svg>
                    </div>
                    <div>
                        <h3 id="privacy-sheet-title">Table of Contents</h3>
                        <p class="privacy-sheet-subtitle">Select a section to jump directly</p>
                    </div>
                </div>
                <button type="button" class="privacy-sheet-close-btn" onclick="window.closePrivacyTocSheet()" aria-label="Close Table of Contents">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>

            <div class="privacy-sheet-search-wrap">
                <svg class="privacy-sheet-search-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" id="privacy-sheet-search-input" class="privacy-sheet-search-input" placeholder="Search section by name or topic..." oninput="window.filterPrivacySheetSections(this.value)" autocomplete="off">
                <button type="button" class="privacy-sheet-search-clear" id="privacy-sheet-search-clear" onclick="window.clearPrivacySheetSearch()" style="display: none;" aria-label="Clear Search">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>

            <div class="privacy-sheet-body" id="privacy-sheet-items-list">
                <a href="#collection" class="privacy-sheet-item active" data-section-id="collection" onclick="window.jumpPrivacySection('collection', event)">
                    <span class="privacy-sheet-item-num">01</span>
                    <span class="privacy-sheet-item-text">Information We Collect</span>
                    <span class="privacy-sheet-item-check">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    </span>
                </a>
                <a href="#use" class="privacy-sheet-item" data-section-id="use" onclick="window.jumpPrivacySection('use', event)">
                    <span class="privacy-sheet-item-num">02</span>
                    <span class="privacy-sheet-item-text">How We Use It</span>
                    <span class="privacy-sheet-item-check">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    </span>
                </a>
                <a href="#sharing" class="privacy-sheet-item" data-section-id="sharing" onclick="window.jumpPrivacySection('sharing', event)">
                    <span class="privacy-sheet-item-num">03</span>
                    <span class="privacy-sheet-item-text">Sharing &amp; Disclosure</span>
                    <span class="privacy-sheet-item-check">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    </span>
                </a>
                <a href="#cookies" class="privacy-sheet-item" data-section-id="cookies" onclick="window.jumpPrivacySection('cookies', event)">
                    <span class="privacy-sheet-item-num">04</span>
                    <span class="privacy-sheet-item-text">Cookies &amp; Tracking</span>
                    <span class="privacy-sheet-item-check">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    </span>
                </a>
                <a href="#security" class="privacy-sheet-item" data-section-id="security" onclick="window.jumpPrivacySection('security', event)">
                    <span class="privacy-sheet-item-num">05</span>
                    <span class="privacy-sheet-item-text">Data Security Safeguards</span>
                    <span class="privacy-sheet-item-check">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    </span>
                </a>
                <a href="#rights" class="privacy-sheet-item" data-section-id="rights" onclick="window.jumpPrivacySection('rights', event)">
                    <span class="privacy-sheet-item-num">06</span>
                    <span class="privacy-sheet-item-text">Your Privacy Rights</span>
                    <span class="privacy-sheet-item-check">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    </span>
                </a>
                <a href="#retention" class="privacy-sheet-item" data-section-id="retention" onclick="window.jumpPrivacySection('retention', event)">
                    <span class="privacy-sheet-item-num">07</span>
                    <span class="privacy-sheet-item-text">Data Retention Policy</span>
                    <span class="privacy-sheet-item-check">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    </span>
                </a>
                <a href="#third-party" class="privacy-sheet-item" data-section-id="third-party" onclick="window.jumpPrivacySection('third-party', event)">
                    <span class="privacy-sheet-item-num">08</span>
                    <span class="privacy-sheet-item-text">Third-Party Links</span>
                    <span class="privacy-sheet-item-check">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    </span>
                </a>
                <a href="#contact" class="privacy-sheet-item" data-section-id="contact" onclick="window.jumpPrivacySection('contact', event)">
                    <span class="privacy-sheet-item-num">09</span>
                    <span class="privacy-sheet-item-text">Contact &amp; DPO</span>
                    <span class="privacy-sheet-item-check">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    </span>
                </a>
                <div id="privacy-sheet-empty-state" class="privacy-sheet-empty-state" style="display: none;">
                    <p>No matching sections found</p>
                </div>
            </div>
        </div>
    </div>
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

// Mobile Table of Contents Bottom Sheet Controller
(function() {
    window.openPrivacyTocSheet = function() {
        var drawer = document.getElementById('privacy-toc-sheet-drawer');
        if (drawer) {
            drawer.classList.add('active');
            drawer.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            var searchInput = document.getElementById('privacy-sheet-search-input');
            if (searchInput) {
                searchInput.value = '';
                window.filterPrivacySheetSections('');
                setTimeout(function() {
                    searchInput.focus();
                }, 150);
            }
        }
    };

    window.closePrivacyTocSheet = function() {
        var drawer = document.getElementById('privacy-toc-sheet-drawer');
        if (drawer) {
            drawer.classList.remove('active');
            drawer.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }
    };

    window.jumpPrivacySection = function(sectionId, event) {
        if (event) event.preventDefault();
        window.closePrivacyTocSheet();
        var target = document.getElementById(sectionId);
        if (target) {
            target.scrollIntoView({ behavior: 'smooth' });
            var item = document.querySelector('.privacy-sheet-item[data-section-id="' + sectionId + '"]');
            if (item) {
                var titleText = item.querySelector('.privacy-sheet-item-text');
                var numText = item.querySelector('.privacy-sheet-item-num');
                var activeLabel = document.getElementById('privacy-toc-active-title');
                if (activeLabel && titleText && numText) {
                    activeLabel.textContent = numText.textContent + '. ' + titleText.textContent;
                }
            }
        }
    };

    window.filterPrivacySheetSections = function(query) {
        var items = document.querySelectorAll('.privacy-sheet-item');
        var clearBtn = document.getElementById('privacy-sheet-search-clear');
        var emptyState = document.getElementById('privacy-sheet-empty-state');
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

    window.clearPrivacySheetSearch = function() {
        var input = document.getElementById('privacy-sheet-search-input');
        if (input) {
            input.value = '';
            input.focus();
            window.filterPrivacySheetSections('');
        }
    };

    // Close on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            window.closePrivacyTocSheet();
        }
    });
})();

// Modern Mobile & Desktop ScrollSpy for Privacy Policy Navigation
(function() {
    var navLinks = document.querySelectorAll('.privacy-nav-link');
    var sections = document.querySelectorAll('.privacy-card-section');
    if (!navLinks.length || !sections.length) return;

    var navList = document.querySelector('.privacy-nav-list');

    function updateActiveNav() {
        var scrollPos = window.scrollY + 150;
        var currentSectionId = '';

        sections.forEach(function(sec) {
            if (sec.offsetTop <= scrollPos) {
                currentSectionId = sec.getAttribute('id');
            }
        });

        if (currentSectionId) {
            var activeLabel = document.getElementById('privacy-toc-active-title');
            var sheetItems = document.querySelectorAll('.privacy-sheet-item');

            sheetItems.forEach(function(item) {
                if (item.getAttribute('data-section-id') === currentSectionId) {
                    item.classList.add('active');
                    if (activeLabel) {
                        var titleText = item.querySelector('.privacy-sheet-item-text');
                        var numText = item.querySelector('.privacy-sheet-item-num');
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
