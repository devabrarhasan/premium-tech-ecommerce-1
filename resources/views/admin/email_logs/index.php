<?php
/**
 * SMTP & Email Engine Configuration View — ubuyee Admin
 * Matches the comprehensive master design specification.
 */

$currStatus    = strtolower($filters['status'] ?? 'all');
$searchParam   = !empty($filters['search'])   ? '&search='   . urlencode($filters['search'])   : '';
$templateParam = !empty($filters['template']) ? '&template=' . urlencode($filters['template']) : '';

$hostValue     = $smtpSettings['smtp_host'] ?: 'mail.abrarhasan.dev';
$portValue     = $smtpSettings['smtp_port'] ?: '587';
$encValue      = $smtpSettings['smtp_encryption'] ?: 'tls';
$userValue     = $smtpSettings['smtp_username'] ?: 'contact@abrarhasan.dev';
$passValue     = $smtpSettings['smtp_password'] ?: 'Ethen5264';
$senderEmail   = $smtpSettings['email_sender_address'] ?: 'contact@abrarhasan.dev';
$senderName    = $smtpSettings['email_sender_name'] ?: config('app.name', 'ubuyee');
$deliveryOn    = ($smtpSettings['smtp_delivery_enabled'] ?? '1') === '1';

$totalDispatched = (int)($stats['total'] ?? 0);
$totalSent       = (int)($stats['sent'] ?? 0);
$totalFailed     = (int)($stats['failed'] ?? 0);
$totalSimulated  = (int)($stats['simulated'] ?? 0);
?>

<style>
/* ── SMTP & EMAIL ENGINE EXECUTIVE DESIGN SYSTEM ── */
*, *::before, *::after {
    box-sizing: border-box;
}

.email-engine-page {
    width: 100% !important;
    max-width: 1440px !important;
    min-width: 0 !important;
    margin: 0 auto;
    display: flex;
    flex-direction: column;
    gap: 24px;
    padding-bottom: 40px;
    box-sizing: border-box !important;
    overflow-x: clip !important;
}

/* Page Header */
.engine-header-wrap {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
    width: 100%;
}
.engine-header-title h1 {
    font-size: 24px;
    font-weight: 800;
    color: var(--admin-text, #0F172A);
    letter-spacing: -0.025em;
    margin: 0 0 4px;
    line-height: 1.25;
}
.engine-header-title p {
    font-size: 13.5px;
    color: var(--admin-muted, #64748B);
    margin: 0;
    line-height: 1.45;
}
.engine-header-actions {
    display: flex;
    gap: 10px;
    align-items: center;
    flex-wrap: wrap;
}
.engine-btn-view-templates {
    background: #EA580C;
    color: #FFFFFF !important;
    border: 1px solid #EA580C;
    padding: 9.5px 18px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    text-decoration: none;
    box-shadow: 0 2px 8px rgba(234, 88, 12, 0.25);
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    white-space: nowrap;
    box-sizing: border-box;
}
.engine-btn-view-templates:hover {
    background: #C2410C;
    border-color: #C2410C;
    color: #FFFFFF !important;
    box-shadow: 0 4px 14px rgba(234, 88, 12, 0.35);
    transform: translateY(-1px);
}
.engine-btn-view-logs {
    background: #FFF7ED;
    color: #EA580C;
    border: 1px solid #FFEDD5;
    padding: 9.5px 18px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    text-decoration: none;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    white-space: nowrap;
    box-sizing: border-box;
}
.engine-btn-view-logs:hover {
    background: #EA580C;
    color: #FFFFFF;
    border-color: #EA580C;
    transform: translateY(-1px);
}

/* Flash Alerts */
.engine-alert {
    padding: 13px 18px;
    border-radius: 10px;
    font-size: 13px;
    display: flex;
    align-items: center;
    gap: 10px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
}
.engine-alert-success {
    background: #ECFDF5;
    border: 1px solid #A7F3D0;
    color: #065F46;
}
.engine-alert-error {
    background: #FEF2F2;
    border: 1px solid #FECACA;
    color: #991B1B;
}

/* ── 4 KPI SUMMARY CARDS (Matching Dashboard, Inventory & Coupons Performance UI) ── */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
    gap: 18px;
    margin-bottom: 4px;
    width: 100%;
}
.kpi-premium-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-top: 3.5px solid #EA580C;
    border-radius: 16px;
    padding: 22px 24px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    position: relative;
    user-select: none;
    min-width: 0;
}
.kpi-premium-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 28px -5px rgba(15, 23, 42, 0.12);
}
.kpi-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 14px;
}
.kpi-card-label {
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #64748B;
}
.kpi-icon-bubble {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    border: 1px solid transparent;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.card-metric-num {
    font-size: 27px;
    font-weight: 800;
    color: #0F172A;
    letter-spacing: -0.03em;
    margin-bottom: 6px;
    line-height: 1.2;
}
.kpi-card-footer {
    font-size: 12px;
    color: #64748B;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 14px;
    border-top: 1px solid #F1F5F9;
    padding-top: 12px;
}
.kpi-status-badge {
    font-size: 11.5px;
    font-weight: 700;
    border: 1px solid;
    padding: 2px 7px;
    border-radius: 5px;
    white-space: nowrap;
}

/* Top Section: Credentials + Live Test + Diagnostic */
.engine-top-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.75fr) minmax(320px, 1.15fr);
    gap: 22px;
    align-items: start;
    width: 100%;
}
.engine-smtp-card {
    background: var(--admin-surface, #FFFFFF);
    border: 1px solid var(--admin-border, #E2E8F0);
    border-radius: 14px;
    padding: 26px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
    min-width: 0;
}
.engine-form-row-2col {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
    min-width: 0;
}
.engine-form-row-host-port {
    display: grid;
    grid-template-columns: 1.5fr 1fr;
    gap: 14px;
    min-width: 0;
}
.engine-right-col {
    display: flex;
    flex-direction: column;
    gap: 20px;
    min-width: 0;
}
.engine-test-card {
    background: var(--admin-surface, #FFFFFF);
    border: 1px solid var(--admin-border, #E2E8F0);
    border-radius: 14px;
    padding: 24px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
    min-width: 0;
}
.engine-diag-card {
    background: #FFF7ED;
    border: 1px solid #FFEDD5;
    border-radius: 14px;
    padding: 20px;
    min-width: 0;
}

/* Form Inputs */
.engine-input {
    width: 100%;
    background: #F8FAFC;
    border: 1px solid #CBD5E1;
    color: #0F172A;
    padding: 10px 14px;
    border-radius: 8px;
    font-size: 13.5px;
    outline: none;
    box-sizing: border-box;
    transition: all 0.15s ease;
}
.engine-input:focus {
    background: #FFFFFF;
    border-color: #EA580C !important;
    box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.15) !important;
}
.engine-input[readonly],
.engine-input:disabled {
    background: #F1F5F9 !important;
    border-color: #E2E8F0 !important;
    color: #475569 !important;
    cursor: not-allowed !important;
    user-select: text;
}
.engine-input[readonly]:focus,
.engine-input:disabled:focus {
    background: #F1F5F9 !important;
    border-color: #CBD5E1 !important;
    box-shadow: none !important;
}

.status-tag {
    font-size: 10.5px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 4px;
}
.tag-green {
    background: #ECFDF5;
    color: #059669;
    border: 1px solid #A7F3D0;
}

/* ── 5. TEMPLATES SECTION (STRICT FULL-WIDTH ISOLATION & NO-OVERFLOW) ── */
.engine-templates-section {
    background: var(--admin-surface, #FFFFFF);
    border: 1px solid var(--admin-border, #E2E8F0);
    border-radius: 14px;
    padding: 26px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
    width: 100% !important;
    max-width: 100% !important;
    box-sizing: border-box !important;
    overflow: hidden !important;
    min-width: 0 !important;
}
.engine-templates-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    border-bottom: 1px solid var(--admin-border, #E2E8F0);
    padding-bottom: 16px;
    margin-bottom: 20px;
    width: 100%;
}

/* Template Filters / Search Bar */
.template-search-filter-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 20px;
    flex-wrap: wrap;
    width: 100%;
}

/* Touch-scrollable category pills */
.template-category-pills {
    display: flex !important;
    gap: 8px !important;
    flex-wrap: nowrap !important;
    overflow-x: auto !important;
    overflow-y: hidden !important;
    -webkit-overflow-scrolling: touch !important;
    scroll-behavior: smooth !important;
    touch-action: pan-x !important;
    scrollbar-width: none !important;
    -ms-overflow-style: none !important;
    padding: 3px 2px 6px 2px !important;
    width: 100% !important;
    max-width: 100% !important;
    min-width: 0 !important;
    box-sizing: border-box !important;
    cursor: grab;
}
.template-category-pills::-webkit-scrollbar {
    display: none !important;
}
.template-category-pills:active {
    cursor: grabbing;
}
.template-cat-pill {
    flex-shrink: 0 !important;
    padding: 7px 15px !important;
    border-radius: 9999px !important;
    font-size: 12.5px !important;
    font-weight: 700 !important;
    cursor: pointer !important;
    border: 1px solid #E2E8F0 !important;
    background: #FFFFFF !important;
    color: #64748B !important;
    transition: all 0.15s ease !important;
    user-select: none !important;
    white-space: nowrap !important;
    touch-action: pan-x !important;
}
.template-cat-pill:hover {
    background: #FFF7ED !important;
    color: #EA580C !important;
    border-color: #FFEDD5 !important;
}
.template-cat-pill.active {
    background: #EA580C !important;
    color: #FFFFFF !important;
    border-color: #EA580C !important;
    box-shadow: 0 2px 6px rgba(234, 88, 12, 0.25) !important;
}

.template-quick-search-box {
    display: flex;
    align-items: center;
    position: relative;
    min-width: 240px;
}
.template-quick-search-box input {
    width: 100%;
    padding: 7px 12px 7px 32px;
    border: 1px solid #CBD5E1;
    border-radius: 8px;
    font-size: 12.5px;
    outline: none;
    transition: border-color 0.15s, box-shadow 0.15s;
    background: #FFFFFF;
}
.template-quick-search-box input:focus {
    border-color: #EA580C;
    box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.15);
}
.template-quick-search-box svg {
    position: absolute;
    left: 10px;
    color: #94A3B8;
    pointer-events: none;
}

/* Templates Grid: 100% Fluid with minmax(0, 1fr) */
.engine-templates-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 16px;
    width: 100% !important;
    max-width: 100% !important;
    box-sizing: border-box !important;
    min-width: 0 !important;
}

/* Individual Template Card */
.template-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 18px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease;
    width: 100% !important;
    max-width: 100% !important;
    min-width: 0 !important;
    box-sizing: border-box !important;
    overflow: hidden !important;
    position: relative;
}
.template-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(234, 88, 12, 0.08);
    border-color: #FED7AA;
}

.template-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
    gap: 8px;
    min-width: 0;
}
.template-tag {
    font-size: 10px;
    font-weight: 800;
    padding: 2px 8px;
    border-radius: 5px;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    min-width: 0;
}

.tag-pink        { background: #FFF7ED; color: #EA580C; border: 1px solid #FFEDD5; }
.tag-cyan        { background: #ECFDF5; color: #059669; border: 1px solid #A7F3D0; }
.tag-amber       { background: #FFFBEB; color: #D97706; border: 1px solid #FDE68A; }
.tag-red         { background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; }
.tag-slate       { background: #F8FAFC; color: #475569; border: 1px solid #E2E8F0; }
.tag-blue        { background: #FFF7ED; color: #EA580C; border: 1px solid #FFEDD5; }
.tag-purple      { background: #FFF7ED; color: #EA580C; border: 1px solid #FFEDD5; }
.tag-violet      { background: #FFF7ED; color: #EA580C; border: 1px solid #FFEDD5; }
.tag-indigo      { background: #FFF7ED; color: #EA580C; border: 1px solid #FFEDD5; }
.tag-orange      { background: #FFF7ED; color: #EA580C; border: 1px solid #FFEDD5; }
.tag-emerald     { background: #ECFDF5; color: #059669; border: 1px solid #A7F3D0; }
.tag-rose        { background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; }
.tag-purple-soft { background: #FFF7ED; color: #EA580C; border: 1px solid #FFEDD5; }
.tag-crimson     { background: #FFF7ED; color: #EA580C; border: 1px solid #FFEDD5; }
.tag-red-dark    { background: #FEF2F2; color: #B91C1C; border: 1px solid #FCA5A5; }
.tag-fuchsia     { background: #FFF7ED; color: #EA580C; border: 1px solid #FFEDD5; }

.template-card-title {
    font-size: 13.5px;
    font-weight: 700;
    color: #0F172A;
    line-height: 1.4;
    margin-bottom: 6px;
    word-break: break-word !important;
    overflow-wrap: anywhere !important;
    min-width: 0;
}

.template-card-trigger {
    font-size: 11.5px;
    color: #64748B;
    line-height: 1.5;
    margin-bottom: 8px;
    word-break: break-word !important;
    overflow-wrap: anywhere !important;
    min-width: 0;
}

.template-card-subject {
    font-size: 11px;
    color: #475569;
    background: #F8FAFC;
    padding: 6px 10px;
    border-radius: 6px;
    border: 1px solid #E2E8F0;
    margin-bottom: 12px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 100% !important;
    min-width: 0 !important;
    width: 100% !important;
    box-sizing: border-box !important;
}

.template-card-actions {
    margin-top: auto;
    padding-top: 10px;
    border-top: 1px dashed #E2E8F0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    width: 100% !important;
    max-width: 100% !important;
    box-sizing: border-box !important;
    min-width: 0 !important;
}

.template-btn-preview {
    background: #FFF7ED;
    border: 1px solid #FFEDD5;
    cursor: pointer;
    color: #EA580C;
    font-size: 12.5px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 8px 12px;
    border-radius: 7px;
    transition: all 0.15s ease;
    flex: 1 1 auto;
    min-width: 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    box-sizing: border-box;
}
.template-btn-preview:hover {
    background: #EA580C;
    border-color: #EA580C;
    color: #FFFFFF !important;
}

.template-btn-tab {
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    color: #64748B;
    font-size: 13px;
    font-weight: 700;
    width: 38px;
    height: 38px;
    border-radius: 7px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.15s ease;
    flex-shrink: 0;
    box-sizing: border-box;
}
.template-btn-tab:hover {
    background: #FFF7ED;
    border-color: #FFEDD5;
    color: #EA580C;
}

/* ── 6. LOGS SECTION & FULL ISOLATED HORIZONTAL SCROLL ── */
.engine-logs-section {
    background: var(--admin-surface, #FFFFFF);
    border: 1px solid var(--admin-border, #E2E8F0);
    border-radius: 14px;
    overflow: hidden !important;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
    width: 100% !important;
    max-width: 100% !important;
    min-width: 0 !important;
    box-sizing: border-box !important;
}
.engine-logs-header {
    padding: 22px 24px 16px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    border-bottom: 1px solid var(--admin-border, #E2E8F0);
}
.engine-logs-filter-bar {
    padding: 14px 24px;
    background: #F8FAFC;
    border-bottom: 1px solid var(--admin-border, #E2E8F0);
    display: flex;
    gap: 12px;
    align-items: center;
    flex-wrap: wrap;
}
.engine-logs-status-tabs {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
    min-width: 0;
}
.engine-logs-search-form {
    margin-left: auto;
    display: flex;
    gap: 8px;
}

/* Isolated Horizontal Scrolling Table Container (NO page scroll) */
.table-responsive-container {
    width: 100% !important;
    max-width: 100% !important;
    min-width: 0 !important;
    overflow-x: auto !important;
    overflow-y: hidden !important;
    -webkit-overflow-scrolling: touch !important;
    touch-action: pan-x pan-y !important;
    box-sizing: border-box !important;
    display: block !important;
    position: relative !important;
    cursor: grab;
}
.table-responsive-container:active {
    cursor: grabbing;
}
.engine-logs-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12.5px;
    text-align: left;
    min-width: 760px !important;
}
.engine-logs-table th {
    padding: 12px 18px;
    white-space: nowrap !important;
    background: #F8FAFC;
    border-bottom: 1px solid #E2E8F0;
    color: #64748B;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
}
.engine-logs-table td {
    padding: 13px 18px;
    border-bottom: 1px solid #F1F5F9;
    white-space: nowrap !important;
}

.status-pill {
    font-size: 10px;
    font-weight: 800;
    padding: 3px 8px;
    border-radius: 4px;
    letter-spacing: 0.05em;
    display: inline-block;
}
.status-sent      { background: #ECFDF5; color: #059669; border: 1px solid #A7F3D0; }
.status-verified  { background: #ECFEFF; color: #0891B2; border: 1px solid #A5F3FC; }
.status-failed    { background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; }
.status-simulated { background: #FFF7ED; color: #EA580C; border: 1px solid #FFEDD5; }

.engine-logs-pagination {
    padding: 14px 24px;
    border-top: 1px solid #E2E8F0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #F8FAFC;
}

/* Modal Dialog */
.preview-modal-dialog {
    background: #FFFFFF;
    border-radius: 16px;
    width: 100%;
    max-width: 880px;
    max-height: 92vh;
    display: flex;
    flex-direction: column;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    overflow: hidden;
}
.preview-modal-header {
    padding: 16px 22px;
    border-bottom: 1px solid #E2E8F0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #F8FAFC;
    flex-shrink: 0;
}
.preview-modal-body {
    flex: 1;
    background: #F1F5F9;
    display: flex;
    justify-content: center;
    overflow: hidden;
    padding: 24px;
}

/* =========================================================================
   RESPONSIVE BREAKPOINTS (<= 1200px, <= 991px, <= 768px, <= 480px, <= 340px)
   ========================================================================= */

@media (max-width: 1200px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
    }
    .engine-top-grid {
        grid-template-columns: minmax(0, 1.4fr) minmax(300px, 1fr);
        gap: 18px;
    }
    .engine-templates-grid {
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    }
}

@media (max-width: 991px) {
    .engine-top-grid {
        grid-template-columns: 1fr !important;
        gap: 20px !important;
    }
    .engine-templates-grid {
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)) !important;
    }
}

/* Tablet & Mobile Screens (<= 768px) */
@media (max-width: 768px) {
    .email-engine-page {
        gap: 18px !important;
        padding-bottom: 30px !important;
    }

    /* Stack header */
    .engine-header-wrap {
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: 12px !important;
        margin-bottom: 8px !important;
    }
    .engine-header-title h1 {
        font-size: 20px !important;
    }
    .engine-header-title p {
        font-size: 12.5px !important;
        line-height: 1.45 !important;
    }

    /* Header Actions: 2-column side by side */
    .engine-header-actions {
        width: 100% !important;
        display: grid !important;
        grid-template-columns: 1fr 1fr !important;
        gap: 10px !important;
    }
    .engine-btn-view-templates,
    .engine-btn-view-logs {
        width: 100% !important;
        height: 42px !important;
        justify-content: center !important;
        font-size: 13px !important;
        padding: 0 10px !important;
        border-radius: 9px !important;
        box-sizing: border-box !important;
        white-space: nowrap !important;
    }

    /* KPI Cards on Mobile: Single Column Layout */
    .stats-grid {
        grid-template-columns: 1fr !important;
        gap: 14px !important;
        margin-bottom: 16px !important;
    }
    .kpi-premium-card {
        padding: 18px 20px !important;
        border-radius: 14px !important;
    }
    .kpi-card-header {
        margin-bottom: 10px !important;
    }
    .kpi-card-label {
        font-size: 11px !important;
        font-weight: 700 !important;
    }
    .kpi-icon-bubble {
        width: 40px !important;
        height: 40px !important;
        border-radius: 10px !important;
    }
    .kpi-icon-bubble svg {
        width: 18px !important;
        height: 18px !important;
    }
    .card-metric-num {
        font-size: 25px !important;
        font-weight: 800 !important;
        margin-bottom: 4px !important;
        line-height: 1.2 !important;
    }
    .kpi-card-footer {
        margin-top: 10px !important;
        padding-top: 10px !important;
        font-size: 11.5px !important;
    }

    /* Top Grid & Cards */
    .engine-smtp-card,
    .engine-test-card {
        padding: 20px 16px !important;
        border-radius: 12px !important;
    }
    .engine-diag-card {
        padding: 16px 14px !important;
        border-radius: 12px !important;
    }

    .engine-form-row-2col,
    .engine-form-row-host-port {
        grid-template-columns: 1fr !important;
        gap: 12px !important;
    }

    /* Prevent iOS auto-zoom */
    .email-engine-page input,
    .email-engine-page select,
    .email-engine-page textarea,
    .engine-input {
        font-size: 16px !important;
    }

    /* ── TEMPLATES SECTION MOBILE FIXES ── */
    .engine-templates-section {
        padding: 16px 14px !important;
        border-radius: 14px !important;
    }
    .engine-templates-header {
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: 10px !important;
        padding-bottom: 14px !important;
        margin-bottom: 16px !important;
    }
    .template-search-filter-bar {
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 10px !important;
        margin-bottom: 16px !important;
    }
    .template-quick-search-box {
        width: 100% !important;
        min-width: 0 !important;
    }
    .template-quick-search-box input {
        height: 38px !important;
        font-size: 14px !important;
    }

    /* Templates Grid on Mobile: Strict 1-Column with 100% fluid fit (NO blowout) */
    .engine-templates-grid {
        grid-template-columns: minmax(0, 1fr) !important;
        gap: 12px !important;
        width: 100% !important;
    }
    .template-card {
        padding: 16px !important;
        border-radius: 12px !important;
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
    }

    /* Logs Filter Bar */
    .engine-logs-filter-bar {
        padding: 12px 16px !important;
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 10px !important;
    }
    .engine-logs-status-tabs {
        overflow-x: auto !important;
        flex-wrap: nowrap !important;
        -webkit-overflow-scrolling: touch !important;
        padding-bottom: 4px !important;
        width: 100% !important;
    }
    .engine-logs-status-tabs a {
        flex-shrink: 0 !important;
        white-space: nowrap !important;
        font-size: 12px !important;
        padding: 6px 12px !important;
    }
    .engine-logs-search-form {
        margin-left: 0 !important;
        width: 100% !important;
        display: flex !important;
        gap: 8px !important;
    }
    .engine-logs-search-form input {
        flex: 1 !important;
        min-width: 0 !important;
        height: 40px !important;
        box-sizing: border-box !important;
    }
    .engine-logs-search-form button {
        height: 40px !important;
        padding: 0 16px !important;
    }

    .engine-logs-header {
        padding: 16px 18px !important;
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: 8px !important;
    }
    .engine-logs-pagination {
        padding: 12px 16px !important;
        flex-direction: column !important;
        gap: 10px !important;
        align-items: center !important;
    }

    /* Preview Modal Mobile Adjustments */
    #previewModal {
        padding: 10px !important;
    }
    .preview-modal-dialog {
        border-radius: 12px !important;
        max-height: 94vh !important;
    }
    .preview-modal-header {
        padding: 12px 14px !important;
    }
    .preview-modal-body {
        padding: 12px 8px !important;
    }
    #previewIframe {
        height: calc(88vh - 110px) !important;
    }
}

@media (max-width: 480px) {
    .engine-header-title h1 {
        font-size: 18px !important;
    }

    .engine-smtp-card,
    .engine-test-card {
        padding: 16px 12px !important;
    }
    .engine-templates-section {
        padding: 14px 10px !important;
    }
    .template-card {
        padding: 14px 12px !important;
    }
    #btnDispatchTest {
        min-height: 44px !important;
    }
    .preview-modal-header {
        flex-wrap: wrap !important;
        gap: 8px !important;
    }
    .preview-switch-group {
        display: none !important;
    }
}

@media (max-width: 360px) {
    .engine-header-title h1 {
        font-size: 16px !important;
    }
    .engine-btn-view-templates,
    .engine-btn-view-logs {
        font-size: 11.5px !important;
        padding: 0 6px !important;
        gap: 5px !important;
    }
    #previewModal {
        padding: 6px !important;
    }
}
</style>

<div class="email-engine-page">

    <!-- ── 1. PAGE HEADER & QUICK ACTIONS ── -->
    <div class="engine-header-wrap">
        <div class="engine-header-title">
            <h1>SMTP &amp; Email Engine Configuration</h1>
            <p>
                Outgoing SMTP server credentials, live mail dispatcher, and responsive HTML email templates. &bull; <span style="color:#94A3B8;">Email Notifications &amp; Logs Engine</span>
            </p>
        </div>
        <div class="engine-header-actions">
            <a href="#templates-suite" onclick="document.getElementById('templates-suite').scrollIntoView({behavior:'smooth'}); return false;" class="engine-btn-view-templates">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.3"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><line x1="3" y1="9" x2="21" y2="9"></line><line x1="9" y1="21" x2="9" y2="9"></line></svg>
                <span style="color:#FFFFFF !important;">View Templates</span>
            </a>
            <a href="#recent-logs" onclick="document.getElementById('recent-logs').scrollIntoView({behavior:'smooth'}); return false;" class="engine-btn-view-logs">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                <span>Verification Logs</span>
            </a>
        </div>
    </div>

    <!-- ── 2. FLASH NOTIFICATIONS ── -->
    <?php if ($flashSuccess = \App\Core\Session::getFlash('success')): ?>
        <div class="engine-alert engine-alert-success">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
            <span><?= \App\Core\View::e($flashSuccess) ?></span>
        </div>
    <?php endif; ?>
    <?php if ($flashError = \App\Core\Session::getFlash('error')): ?>
        <div class="engine-alert engine-alert-error">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <span><?= \App\Core\View::e($flashError) ?></span>
        </div>
    <?php endif; ?>

    <!-- ── 3. KPI SUMMARY CARDS (Matching Dashboard, Inventory & Coupons Performance UI) ── -->
    <div class="stats-grid">
        <!-- Card 1: Total Dispatched (Orange Theme) -->
        <div class="kpi-premium-card" style="border-top-color: #EA580C;">
            <div>
                <div class="kpi-card-header">
                    <span class="kpi-card-label">Total Dispatched</span>
                    <div class="kpi-icon-bubble" style="background: #FFF7ED; color: #EA580C; border-color: #FFEDD5; box-shadow: 0 2px 6px rgba(234, 88, 12, 0.12);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="22" y1="2" x2="11" y2="13"></line>
                            <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                        </svg>
                    </div>
                </div>
                <div class="card-metric-num">
                    <?= number_format($totalDispatched) ?>
                </div>
            </div>
            <div class="kpi-card-footer">
                <span>Outgoing volume:</span>
                <span class="kpi-status-badge" style="color: #EA580C; background: #FFF7ED; border-color: #FFEDD5;">
                    <?= number_format($totalDispatched) ?> logged
                </span>
            </div>
        </div>

        <!-- Card 2: Delivered / Sent (Green Theme) -->
        <div class="kpi-premium-card" style="border-top-color: #10B981;">
            <div>
                <div class="kpi-card-header">
                    <span class="kpi-card-label">Delivered / Sent</span>
                    <div class="kpi-icon-bubble" style="background: #ECFDF5; color: #059669; border-color: #A7F3D0; box-shadow: 0 2px 6px rgba(16, 185, 129, 0.12);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                    </div>
                </div>
                <div class="card-metric-num" style="color: #059669;">
                    <?= number_format($totalSent) ?>
                </div>
            </div>
            <div class="kpi-card-footer">
                <span>Delivery status:</span>
                <span class="kpi-status-badge" style="color: #059669; background: #ECFDF5; border-color: #A7F3D0;">
                    Verified Sent
                </span>
            </div>
        </div>

        <!-- Card 3: Failed / Errors (Red Theme) -->
        <div class="kpi-premium-card" style="border-top-color: #DC2626; <?= $totalFailed > 0 ? 'border-color: #FECACA;' : '' ?>">
            <div>
                <div class="kpi-card-header">
                    <span class="kpi-card-label" style="color: <?= $totalFailed > 0 ? '#DC2626' : '#64748B' ?>;">Failed / Errors</span>
                    <div class="kpi-icon-bubble" style="background: #FEF2F2; color: #DC2626; border-color: #FECACA; box-shadow: 0 2px 6px rgba(220, 38, 38, 0.12);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="15" y1="9" x2="9" y2="15"></line>
                            <line x1="9" y1="9" x2="15" y2="15"></line>
                        </svg>
                    </div>
                </div>
                <div class="card-metric-num" style="color: <?= $totalFailed > 0 ? '#DC2626' : '#0F172A' ?>;">
                    <?= number_format($totalFailed) ?>
                </div>
            </div>
            <div class="kpi-card-footer">
                <span>Handshake errors:</span>
                <span class="kpi-status-badge" style="color: <?= $totalFailed > 0 ? '#DC2626' : '#64748B' ?>; background: <?= $totalFailed > 0 ? '#FEF2F2' : '#F8FAFC' ?>; border-color: <?= $totalFailed > 0 ? '#FECACA' : '#E2E8F0' ?>;">
                    <?= $totalFailed > 0 ? 'Action required' : 'Zero failures' ?>
                </span>
            </div>
        </div>

        <!-- Card 4: Simulated Logs (Blue Theme) -->
        <div class="kpi-premium-card" style="border-top-color: #2563EB;">
            <div>
                <div class="kpi-card-header">
                    <span class="kpi-card-label">Simulated</span>
                    <div class="kpi-icon-bubble" style="background: #EFF6FF; color: #2563EB; border-color: #BFDBFE; box-shadow: 0 2px 6px rgba(37, 99, 235, 0.12);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                            <line x1="8" y1="21" x2="16" y2="21"></line>
                            <line x1="12" y1="17" x2="12" y2="21"></line>
                        </svg>
                    </div>
                </div>
                <div class="card-metric-num" style="color: #2563EB;">
                    <?= number_format($totalSimulated) ?>
                </div>
            </div>
            <div class="kpi-card-footer">
                <span>Dry-run events:</span>
                <span class="kpi-status-badge" style="color: #2563EB; background: #EFF6FF; border-color: #BFDBFE;">
                    Simulated
                </span>
            </div>
        </div>
    </div>

    <!-- ── 4. TOP SECTION: SMTP CREDENTIALS + LIVE DISPATCHER + SERVER CONFIG ── -->
    <div class="engine-top-grid">

        <!-- 1. LEFT CARD: SMTP SERVER CREDENTIALS -->
        <div class="engine-smtp-card">
            <form method="POST" action="<?= url('/admin/email-engine/smtp') ?>" style="display:flex;flex-direction:column;gap:20px;">
                <?= csrf_field() ?>

                <!-- Card Header -->
                <div style="display:flex;align-items:flex-start;gap:12px;border-bottom:1px solid var(--admin-border,#E2E8F0);padding-bottom:16px;">
                    <div style="width:38px;height:38px;border-radius:10px;background:#FFF7ED;border:1px solid #FFEDD5;display:flex;align-items:center;justify-content:center;color:#EA580C;flex-shrink:0;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                    </div>
                    <div>
                        <h2 style="font-size:16px;font-weight:800;color:var(--admin-text,#0F172A);margin:0 0 3px;">
                            SMTP Server Credentials
                        </h2>
                        <p style="font-size:12.5px;color:var(--admin-muted,#64748B);margin:0;">
                            Mail server connection settings for outgoing transactional and notification emails.
                        </p>
                    </div>
                </div>

                <!-- Enable SMTP Delivery Toggle (Pixel-Perfect Flex Toggle) -->
                <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:10px;padding:12px 16px;display:flex;justify-content:space-between;align-items:center;gap:12px;">
                    <div>
                        <div style="font-size:13px;font-weight:700;color:#0F172A;display:flex;align-items:center;gap:7px;">
                            <span>Enable SMTP Delivery</span>
                            <span class="status-tag tag-green">✔ Locked</span>
                        </div>
                        <div style="font-size:12px;color:#64748B;">Emails dispatch directly via authenticated socket handshake.</div>
                    </div>
                    <div class="smtp-toggle-switch" style="width: 44px; height: 24px; border-radius: 9999px; background: <?= $deliveryOn ? '#EA580C' : '#CBD5E1' ?>; display: flex; align-items: center; padding: 3px; box-sizing: border-box; justify-content: <?= $deliveryOn ? 'flex-end' : 'flex-start' ?>; transition: all 0.2s ease; cursor: not-allowed; flex-shrink: 0;" title="Delivery setting locked in read-only mode">
                        <input type="hidden" name="smtp_delivery_enabled" value="<?= $deliveryOn ? '1' : '0' ?>">
                        <div style="width: 18px; height: 18px; border-radius: 50%; background: #FFFFFF; box-shadow: 0 1px 3px rgba(0,0,0,0.25);"></div>
                    </div>
                </div>

                <!-- Inputs Grid: Host & Port -->
                <div class="engine-form-row-host-port">
                    <!-- SMTP Host -->
                    <div style="display:flex;flex-direction:column;gap:5px;">
                        <div style="display:flex;justify-content:space-between;align-items:center;">
                            <label style="font-size:12px;font-weight:700;color:#334155;">SMTP Host</label>
                            <span class="status-tag tag-green">✔ Locked</span>
                        </div>
                        <input type="text" name="smtp_host" value="<?= \App\Core\View::e($hostValue) ?>" readonly class="engine-input">
                    </div>

                    <!-- Port -->
                    <div style="display:flex;flex-direction:column;gap:5px;">
                        <div style="display:flex;justify-content:space-between;align-items:center;">
                            <label style="font-size:12px;font-weight:700;color:#334155;">Port</label>
                            <span class="status-tag tag-green">✔ Locked</span>
                        </div>
                        <input type="text" name="smtp_port" value="<?= \App\Core\View::e($portValue) ?>" readonly class="engine-input">
                    </div>
                </div>

                <!-- Encryption Protocol -->
                <div style="display:flex;flex-direction:column;gap:5px;">
                    <div style="display:flex;justify-content:space-between;align-items:center;">
                        <label style="font-size:12px;font-weight:700;color:#334155;">Encryption Protocol</label>
                        <span class="status-tag tag-green">✔ Locked</span>
                    </div>
                    <input type="hidden" name="smtp_encryption" value="<?= \App\Core\View::e($encValue) ?>">
                    <select disabled class="engine-input" style="height:40px;">
                        <option value="tls"  <?= $encValue === 'tls'  ? 'selected' : '' ?>>TLS (Port 587 — STARTTLS Secure Handshake)</option>
                        <option value="ssl"  <?= $encValue === 'ssl'  ? 'selected' : '' ?>>SSL (Port 465 — Direct Secure Socket)</option>
                        <option value="none" <?= $encValue === 'none' ? 'selected' : '' ?>>None (Plaintext Port 25 / 2525)</option>
                    </select>
                </div>

                <!-- Username & Password -->
                <div class="engine-form-row-2col">
                    <div style="display:flex;flex-direction:column;gap:5px;">
                        <div style="display:flex;justify-content:space-between;align-items:center;">
                            <label style="font-size:12px;font-weight:700;color:#334155;">SMTP Username</label>
                            <span class="status-tag tag-green">✔ Locked</span>
                        </div>
                        <input type="text" name="smtp_username" value="<?= \App\Core\View::e($userValue) ?>" readonly class="engine-input">
                    </div>

                    <div style="display:flex;flex-direction:column;gap:5px;">
                        <div style="display:flex;justify-content:space-between;align-items:center;">
                            <label style="font-size:12px;font-weight:700;color:#334155;">SMTP Password</label>
                            <span class="status-tag tag-green">✔ Locked</span>
                        </div>
                        <div style="position:relative;">
                            <input type="password" id="smtp_pass_field" name="smtp_password" value="<?= \App\Core\View::e($passValue) ?>" readonly class="engine-input" style="padding-right:34px;">
                            <button type="button" onclick="const f=document.getElementById('smtp_pass_field'); f.type = f.type==='password'?'text':'password';"
                                    style="position:absolute;right:8px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#94A3B8;padding:2px;" title="Toggle Password">
                                👁️
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Sender Email & Sender Name -->
                <div class="engine-form-row-2col">
                    <div style="display:flex;flex-direction:column;gap:5px;">
                        <div style="display:flex;justify-content:space-between;align-items:center;">
                            <label style="font-size:12px;font-weight:700;color:#334155;">From Sender Email</label>
                            <span class="status-tag tag-green">✔ Locked</span>
                        </div>
                        <input type="email" name="email_sender_address" value="<?= \App\Core\View::e($senderEmail) ?>" readonly class="engine-input">
                    </div>

                    <div style="display:flex;flex-direction:column;gap:5px;">
                        <div style="display:flex;justify-content:space-between;align-items:center;">
                            <label style="font-size:12px;font-weight:700;color:#334155;">From Sender Name</label>
                            <span class="status-tag tag-green">✔ Locked</span>
                        </div>
                        <input type="text" name="email_sender_name" value="<?= \App\Core\View::e($senderName) ?>" readonly class="engine-input">
                    </div>
                </div>

                <!-- Security Note -->
                <div style="display:flex;align-items:center;gap:8px;font-size:12px;color:#C2410C;background:#FFF7ED;padding:10px 14px;border-radius:8px;border:1px solid #FFEDD5;">
                    <span style="font-size:14px;">🔒</span>
                    <span>All SMTP server credentials are locked in read-only mode for production security.</span>
                </div>

                <!-- Save Active State Button -->
                <div>
                    <button type="button"
                            disabled
                            style="background:#F1F5F9;color:#94A3B8 !important;border:1px solid #CBD5E1;padding:11px 22px;border-radius:9px;font-size:13px;font-weight:700;cursor:not-allowed;display:inline-flex;align-items:center;gap:8px;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                        <span>Credentials Locked (Read-Only)</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- 2. RIGHT COLUMN: LIVE TEST DISPATCHER + SERVER CONFIG -->
        <div class="engine-right-col">

            <!-- 2.1 Live SMTP Test Dispatcher -->
            <div class="engine-test-card">
                <div style="display:flex;align-items:flex-start;gap:12px;margin-bottom:16px;">
                    <div style="width:38px;height:38px;border-radius:10px;background:#FFF7ED;border:1px solid #FFEDD5;display:flex;align-items:center;justify-content:center;color:#EA580C;flex-shrink:0;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                    </div>
                    <div>
                        <h2 style="font-size:16px;font-weight:800;color:var(--admin-text,#0F172A);margin:0 0 3px;">
                            Live SMTP Test Dispatcher
                        </h2>
                        <p style="font-size:12.5px;color:var(--admin-muted,#64748B);margin:0;">
                            Send a test email to verify socket connection and authentication.
                        </p>
                    </div>
                </div>

                <form id="liveTestForm" onsubmit="event.preventDefault(); dispatchLiveTest();" style="display:flex;flex-direction:column;gap:14px;">
                    <div style="display:flex;flex-direction:column;gap:5px;">
                        <label style="font-size:12px;font-weight:700;color:#334155;">Recipient Email Address</label>
                        <input type="email" id="testRecipientInput" value="<?= \App\Core\View::e($senderEmail) ?>" required class="engine-input" placeholder="e.g. contact@abrarhasan.dev">
                    </div>

                    <div style="display:flex;flex-direction:column;gap:5px;">
                        <label style="font-size:12px;font-weight:700;color:#334155;">Notification Type</label>
                        <select id="testTypeInput" class="engine-input" style="height:40px;">
                            <option value="welcome">1. Welcome Email (welcome.php)</option>
                            <option value="verify_email">2. 6-Digit Verification Code (verify_email.php)</option>
                            <option value="inactivity_warning_3d">3. 3-Day Inactivity Warning (inactivity_warning_3d.php)</option>
                            <option value="inactivity_warning_7d">4. 7-Day Final Deletion Warning (inactivity_warning_7d.php)</option>
                            <option value="account_purged">5. 14-Day Account Removed Notice (account_purged.php)</option>
                            <option value="password_reset">6. Password Recovery Link (password_reset.php)</option>
                            <option value="order_placed">7. Order Confirmation &amp; Itemized Invoice (order_placed.php)</option>
                            <option value="order_processing">8. Quality Check &amp; Packaging Update (order_processing.php)</option>
                            <option value="order_shipped">9. Courier Dispatch &amp; Live Tracking Link (order_shipped.php)</option>
                            <option value="order_delivered">10. Delivery Confirmation (order_delivered.php)</option>
                            <option value="order_cancelled">11. Order Cancellation (order_cancelled.php)</option>
                            <option value="return_status">12. Return Request Status Update (return_status.php)</option>
                            <option value="refund_status">13. Refund Request Status Update (refund_status.php)</option>
                            <option value="account_deleted">14. User-Requested Account Deletion (account_deleted.php)</option>
                            <option value="vip_welcome">15. VIP Lounge Newsletter Welcome (vip_welcome.php)</option>
                            <option value="vip_drop_alert">16. VIP Drop Alert (vip_drop_alert.php)</option>
                            <option value="low_stock">⚠️ Admin Low Stock System Warning</option>
                        </select>
                    </div>

                    <button type="submit" id="btnDispatchTest"
                            class="btn-orange-primary"
                            style="background:linear-gradient(135deg, #F97316 0%, #EA580C 100%);color:#FFFFFF !important;border:none;padding:12px 20px;border-radius:9px;font-size:13.5px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:8px;box-shadow:0 3px 12px rgba(234,88,12,0.28);width:100%;transition:all 0.15s ease;"
                            onmouseover="this.style.background='#C2410C'; this.style.boxShadow='0 5px 16px rgba(234,88,12,0.4)';"
                            onmouseout="this.style.background='linear-gradient(135deg, #F97316 0%, #EA580C 100%)'; this.style.boxShadow='0 3px 12px rgba(234,88,12,0.28)';">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.5"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                        <span style="color:#FFFFFF !important;">Send Test Email Now</span>
                    </button>
                    <div id="testAlertBox" style="display:none;padding:10px 14px;border-radius:8px;font-size:12px;line-height:1.5;"></div>
                </form>
            </div>

            <!-- 2.2 Mail Server Configuration Diagnostic Box -->
            <div class="engine-diag-card">
                <div style="font-size:13px;font-weight:700;color:#C2410C;margin-bottom:10px;display:flex;align-items:center;gap:7px;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#EA580C" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    <span>Mail Server Configuration</span>
                </div>
                <div style="font-size:12px;color:#9A3412;line-height:1.8;font-family:inherit;">
                    <div>• <strong>Outgoing Host:</strong> <?= \App\Core\View::e($hostValue) ?></div>
                    <div>• <strong>Port:</strong> <?= \App\Core\View::e($portValue) ?> (<?= strtoupper(\App\Core\View::e($encValue)) ?> Secure Socket)</div>
                    <div>• <strong>Sender:</strong> <?= \App\Core\View::e($senderEmail) ?></div>
                    <div>• <strong>MIME:</strong> HTML 5 + UTF-8 Multipart</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ── 5. MIDDLE SECTION: EMAIL TEMPLATES SUITE (16 OFFICIAL TEMPLATES) ── -->
    <div id="templates-suite" class="engine-templates-section">
        <!-- Section Header -->
        <div class="engine-templates-header">
            <div style="display:flex;align-items:center;gap:12px;min-width:0;">
                <div style="width:38px;height:38px;border-radius:10px;background:#FFF7ED;border:1px solid #FFEDD5;display:flex;align-items:center;justify-content:center;color:#EA580C;flex-shrink:0;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                </div>
                <div style="min-width:0;">
                    <h2 style="font-size:16px;font-weight:800;color:var(--admin-text,#0F172A);margin:0 0 2px;">
                        Email Templates Suite (16 Official Templates)
                    </h2>
                    <p style="font-size:12.5px;color:var(--admin-muted,#64748B);margin:0;">
                        Click any template to view its rendered live HTML preview
                    </p>
                </div>
            </div>
            <div style="background:#ECFDF5;border:1px solid #A7F3D0;color:#059669;padding:4px 14px;border-radius:20px;font-size:12px;font-weight:700;white-space:nowrap;flex-shrink:0;">
                16 / 16 Active &amp; Ready
            </div>
        </div>

        <!-- Interactive Template Category Filter & Search (Touch & Drag Scrollable) -->
        <div class="template-search-filter-bar">
            <div class="template-category-pills" id="templateCategoryPills">
                <button type="button" class="template-cat-pill active" onclick="filterTemplatesByCategory('all', this)">All (16)</button>
                <button type="button" class="template-cat-pill" onclick="filterTemplatesByCategory('customer', this)">Customer (6)</button>
                <button type="button" class="template-cat-pill" onclick="filterTemplatesByCategory('order', this)">Orders (5)</button>
                <button type="button" class="template-cat-pill" onclick="filterTemplatesByCategory('return', this)">Returns &amp; Refunds (2)</button>
                <button type="button" class="template-cat-pill" onclick="filterTemplatesByCategory('vip', this)">VIP &amp; Alert (3)</button>
            </div>
            <div class="template-quick-search-box">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                <input type="text" id="templateQuickSearch" placeholder="Filter 16 templates..." oninput="searchTemplatesLive(this.value)">
            </div>
        </div>

        <!-- 16 Templates Grid (Strict minmax(0, 1fr) fluid container) -->
        <div class="engine-templates-grid" id="templatesGridContainer">
            <?php foreach ($templates as $t):
                $tId = (int)$t['id'];
                // Categorize for instant filtering
                $cat = 'customer';
                if ($tId >= 7 && $tId <= 11) $cat = 'order';
                elseif ($tId === 12 || $tId === 13) $cat = 'return';
                elseif ($tId >= 14) $cat = 'vip';
            ?>
                <div class="template-card" data-category="<?= $cat ?>" data-search-text="<?= htmlspecialchars(strtolower($t['title'] . ' ' . $t['tag'] . ' ' . $t['subject']), ENT_QUOTES, 'UTF-8') ?>">
                    <!-- Top Tag & Icon -->
                    <div class="template-card-header">
                        <span class="template-tag <?= \App\Core\View::e($t['badge_class']) ?>">
                            <?= \App\Core\View::e($t['tag']) ?>
                        </span>
                        <span style="color:#EA580C;font-size:13px;flex-shrink:0;">🔒</span>
                    </div>

                    <!-- Title -->
                    <div class="template-card-title">
                        <?= \App\Core\View::e($t['title']) ?>
                    </div>

                    <!-- Trigger -->
                    <div class="template-card-trigger">
                        <?= \App\Core\View::e($t['trigger']) ?>
                    </div>

                    <!-- Subject Snippet -->
                    <div class="template-card-subject" title="<?= \App\Core\View::e($t['subject']) ?>">
                        <strong>Subject:</strong> <?= \App\Core\View::e($t['subject']) ?>
                    </div>

                    <!-- Action Buttons -->
                    <div class="template-card-actions">
                        <button type="button" class="template-btn-preview" onclick="openLivePreview(<?= $tId ?>, '<?= htmlspecialchars(addslashes($t['title']), ENT_QUOTES, 'UTF-8') ?>')">
                            <span>👁 Preview Live HTML</span>
                        </button>
                        <a href="<?= url('/admin/email-engine/preview?id=' . $tId) ?>" target="_blank" title="Open preview in new tab" class="template-btn-tab">
                            ↗
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- ── 6. BOTTOM SECTION: RECENT EMAIL DISPATCH LOGS ── -->
    <div id="recent-logs" class="engine-logs-section">
        <!-- Header -->
        <div class="engine-logs-header">
            <div style="display:flex;align-items:center;gap:12px;min-width:0;">
                <div style="width:38px;height:38px;border-radius:10px;background:#FFF7ED;border:1px solid #FFEDD5;display:flex;align-items:center;justify-content:center;color:#EA580C;flex-shrink:0;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                </div>
                <div style="min-width:0;">
                    <h2 style="font-size:16px;font-weight:800;color:var(--admin-text,#0F172A);margin:0 0 2px;">
                        Recent Email Dispatch Logs
                    </h2>
                    <p style="font-size:12.5px;color:var(--admin-muted,#64748B);margin:0;">
                        Log of sent and verified notification emails (<?= (int)($totalLogs ?? count($logs)) ?> total records)
                    </p>
                </div>
            </div>
            <div>
                <a href="<?= url('/admin/email-logs?status=all') ?>" style="font-size:13px;font-weight:700;color:#EA580C;text-decoration:none;display:inline-flex;align-items:center;gap:4px;transition:color 0.15s;white-space:nowrap;" onmouseover="this.style.color='#C2410C';" onmouseout="this.style.color='#EA580C';">
                    View All Verification Logs &rarr;
                </a>
            </div>
        </div>

        <!-- Filter & Search Bar -->
        <div class="engine-logs-filter-bar">
            <div class="engine-logs-status-tabs">
                <?php
                $statusTabs = [
                    'all'       => 'All (' . $totalDispatched . ')',
                    'sent'      => 'Sent (' . $totalSent . ')',
                    'failed'    => 'Failed (' . $totalFailed . ')',
                    'simulated' => 'Simulated (' . $totalSimulated . ')',
                ];
                foreach ($statusTabs as $k => $lbl):
                    $act = ($currStatus === $k);
                ?>
                    <a href="<?= url('/admin/email-logs?status=' . $k . $searchParam) ?>"
                       style="padding:7px 14px;border-radius:8px;font-size:12.5px;font-weight:700;text-decoration:none;transition:all 0.15s ease;
                              background:<?= $act ? '#EA580C' : '#FFFFFF' ?>;
                              color:<?= $act ? '#FFFFFF !important' : '#64748B' ?>;
                              border:1px solid <?= $act ? '#EA580C' : '#E2E8F0' ?>;
                              box-shadow:<?= $act ? '0 2px 6px rgba(234,88,12,0.25)' : 'none' ?>;"
                       onmouseover="<?= $act ? '' : "this.style.background='#FFF7ED'; this.style.color='#EA580C'; this.style.borderColor='#FFEDD5';" ?>"
                       onmouseout="<?= $act ? '' : "this.style.background='#FFFFFF'; this.style.color='#64748B'; this.style.borderColor='#E2E8F0';" ?>">
                        <?= $lbl ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <form method="GET" action="<?= url('/admin/email-logs') ?>" class="engine-logs-search-form">
                <input type="hidden" name="status" value="<?= \App\Core\View::e($currStatus) ?>">
                <input type="text" name="search" value="<?= \App\Core\View::e($filters['search'] ?? '') ?>"
                       placeholder="Filter recipient or subject..."
                       class="engine-input"
                       style="padding:8px 14px;border:1px solid #CBD5E1;border-radius:8px;font-size:12.5px;outline:none;background:#FFFFFF;min-width:230px;transition:border-color 0.15s, box-shadow 0.15s;"
                       onfocus="this.style.borderColor='#EA580C'; this.style.boxShadow='0 0 0 3px rgba(234,88,12,0.15)';"
                       onblur="this.style.borderColor='#CBD5E1'; this.style.boxShadow='none';">
                <button type="submit"
                        class="btn-orange-primary"
                        style="background:#EA580C;color:#FFFFFF !important;border:none;padding:8px 18px;border-radius:8px;font-size:12.5px;font-weight:700;cursor:pointer;box-shadow:0 2px 6px rgba(234,88,12,0.25);transition:all 0.15s ease;"
                        onmouseover="this.style.background='#C2410C';"
                        onmouseout="this.style.background='#EA580C';">
                    <span style="color:#FFFFFF !important;">Filter</span>
                </button>
            </form>
        </div>

        <!-- Isolated Horizontal Scrollable Logs Table -->
        <div class="table-responsive-container" id="engineLogsTableContainer">
            <table class="engine-logs-table">
                <thead>
                    <tr>
                        <th style="padding:12px 20px;">ID</th>
                        <th style="padding:12px 16px;">Recipient</th>
                        <th style="padding:12px 16px;">Mail Type</th>
                        <th style="padding:12px 16px;">Subject</th>
                        <th style="padding:12px 16px;text-align:center;">Code</th>
                        <th style="padding:12px 16px;text-align:center;">Status</th>
                        <th style="padding:12px 20px;text-align:right;">Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($logs)): ?>
                        <tr>
                            <td colspan="7" style="padding:40px 20px;text-align:center;color:#94A3B8;">
                                <div style="font-size:14px;font-weight:600;margin-bottom:4px;">No email records found</div>
                                <div style="font-size:12px;">Trigger a live test email above to verify your socket connection.</div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($logs as $log):
                            $code = '-';
                            if (method_exists($log, 'getPayloadArray')) {
                                $p = $log->getPayloadArray();
                                if (!empty($p['code'])) $code = (string) $p['code'];
                                elseif (!empty($p['otp'])) $code = (string) $p['otp'];
                                elseif (!empty($p['verification_code'])) $code = (string) $p['verification_code'];
                            }
                            $status = strtolower((string) $log->status);
                        ?>
                            <tr style="border-bottom:1px solid #F1F5F9;transition:background 0.1s;" onmouseover="this.style.background='#F8FAFC';" onmouseout="this.style.background='transparent';">
                                <!-- ID -->
                                <td style="padding:13px 20px;font-weight:600;color:#64748B;font-family:monospace;">
                                    #<?= (int) $log->id ?>
                                </td>

                                <!-- Recipient -->
                                <td style="padding:13px 16px;font-weight:600;color:#0F172A;">
                                    <?= \App\Core\View::e($log->recipient_email) ?>
                                </td>

                                <!-- Mail Type -->
                                <td style="padding:13px 16px;">
                                    <span style="background:#FFF7ED;color:#C2410C;border:1px solid #FFEDD5;padding:2px 8px;border-radius:4px;font-size:11px;font-weight:600;font-family:monospace;">
                                        <?= \App\Core\View::e(str_replace('customer/', '', $log->template)) ?>
                                    </span>
                                </td>

                                <!-- Subject -->
                                <td style="padding:13px 16px;color:#334155;max-width:320px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                    <?= \App\Core\View::e($log->subject) ?>
                                </td>

                                <!-- Code -->
                                <td style="padding:13px 16px;text-align:center;">
                                    <?php if ($code !== '-'): ?>
                                        <span style="background:#FFF7ED;color:#EA580C;border:1px solid #FFEDD5;padding:2px 8px;border-radius:4px;font-size:11.5px;font-weight:700;font-family:monospace;">
                                            <?= \App\Core\View::e($code) ?>
                                        </span>
                                    <?php else: ?>
                                        <span style="color:#CBD5E1;">—</span>
                                    <?php endif; ?>
                                </td>

                                <!-- Status -->
                                <td style="padding:13px 16px;text-align:center;">
                                    <?php if ($status === 'sent'): ?>
                                        <span class="status-pill status-sent">SENT</span>
                                    <?php elseif ($status === 'verified'): ?>
                                        <span class="status-pill status-verified">VERIFIED</span>
                                    <?php elseif ($status === 'failed'): ?>
                                        <span class="status-pill status-failed">FAILED</span>
                                    <?php else: ?>
                                        <span class="status-pill status-simulated"><?= strtoupper($status) ?></span>
                                    <?php endif; ?>
                                </td>

                                <!-- Time -->
                                <td style="padding:13px 20px;text-align:right;color:#64748B;font-size:11.5px;">
                                    <?= date('d M, h:i A', strtotime((string)($log->sent_at ?: $log->created_at))) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if (!empty($totalPages) && $totalPages > 1): ?>
            <div class="engine-logs-pagination">
                <div style="font-size:12px;color:#64748B;">
                    Showing page <strong><?= (int)$currentPage ?></strong> of <strong><?= (int)$totalPages ?></strong>
                </div>
                <div style="display:flex;gap:6px;">
                    <?php if ($currentPage > 1): ?>
                        <a href="<?= url('/admin/email-logs?page=' . ($currentPage - 1) . $searchParam) ?>"
                           style="padding:6px 14px;background:#fff;border:1px solid #CBD5E1;border-radius:7px;font-size:12.5px;font-weight:600;text-decoration:none;color:#0F172A;transition:all 0.15s ease;"
                           onmouseover="this.style.background='#FFF7ED'; this.style.color='#EA580C'; this.style.borderColor='#FFEDD5';"
                           onmouseout="this.style.background='#fff'; this.style.color='#0F172A'; this.style.borderColor='#CBD5E1';">
                            &larr; Previous
                        </a>
                    <?php endif; ?>
                    <?php if ($currentPage < $totalPages): ?>
                        <a href="<?= url('/admin/email-logs?page=' . ($currentPage + 1) . $searchParam) ?>"
                           style="padding:6px 14px;background:#fff;border:1px solid #CBD5E1;border-radius:7px;font-size:12.5px;font-weight:600;text-decoration:none;color:#0F172A;transition:all 0.15s ease;"
                           onmouseover="this.style.background='#FFF7ED'; this.style.color='#EA580C'; this.style.borderColor='#FFEDD5';"
                           onmouseout="this.style.background='#fff'; this.style.color='#0F172A'; this.style.borderColor='#CBD5E1';">
                            Next &rarr;
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- ── LIVE TEMPLATE PREVIEW MODAL ── -->
<div id="previewModal" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,0.65);z-index:9999;backdrop-filter:blur(4px);align-items:center;justify-content:center;padding:20px;">
    <div class="preview-modal-dialog">
        <!-- Modal Header -->
        <div class="preview-modal-header">
            <div style="display:flex;align-items:center;gap:10px;min-width:0;">
                <div style="width:30px;height:30px;border-radius:8px;background:#FFF7ED;border:1px solid #FFEDD5;display:flex;align-items:center;justify-content:center;color:#EA580C;font-size:15px;flex-shrink:0;">
                    ✉️
                </div>
                <span id="previewModalTitle" style="font-size:14.5px;font-weight:800;color:#0F172A;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">Email Preview</span>
            </div>
            <div style="display:flex;align-items:center;gap:10px;flex-shrink:0;">
                <!-- Desktop / Mobile switch -->
                <div class="preview-switch-group" style="background:#E2E8F0;padding:3px;border-radius:8px;display:flex;gap:2px;">
                    <button type="button" onclick="setPreviewWidth('100%')" id="btnDesk" style="background:#EA580C;color:#FFFFFF;border:none;padding:5px 12px;border-radius:6px;font-size:11.5px;font-weight:700;cursor:pointer;transition:all 0.15s;">Desktop</button>
                    <button type="button" onclick="setPreviewWidth('420px')" id="btnMob" style="background:transparent;border:none;padding:5px 12px;border-radius:6px;font-size:11.5px;font-weight:700;cursor:pointer;color:#64748B;transition:all 0.15s;">Mobile</button>
                </div>
                <!-- Open in Full Tab Button -->
                <a id="btnOpenNewTab" href="#" target="_blank"
                   style="padding:6px 14px;background:#FFF7ED;color:#EA580C;border:1px solid #FFEDD5;border-radius:7px;font-size:12px;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:4px;transition:all 0.15s ease;"
                   onmouseover="this.style.background='#EA580C'; this.style.borderColor='#EA580C'; this.style.color='#FFFFFF';"
                   onmouseout="this.style.background='#FFF7ED'; this.style.borderColor='#FFEDD5'; this.style.color='#EA580C';">
                    <span>Open in Tab ↗</span>
                </a>
                <button type="button" onclick="closeLivePreview()" style="background:none;border:none;cursor:pointer;font-size:18px;color:#94A3B8;padding:4px 8px;border-radius:6px;transition:color 0.15s, background 0.15s;" onmouseover="this.style.color='#EA580C'; this.style.background='#FFF7ED';" onmouseout="this.style.color='#94A3B8'; this.style.background='transparent';">✕</button>
            </div>
        </div>

        <!-- Modal Iframe Body -->
        <div class="preview-modal-body">
            <iframe id="previewIframe" src="about:blank" style="width:100%;height:600px;border:1px solid #CBD5E1;border-radius:12px;background:#FFFFFF;box-shadow:0 10px 25px rgba(0,0,0,0.08);transition:width 0.2s ease;"></iframe>
        </div>
    </div>
</div>

<script>
// Live filtering for the 16 templates by category & search
var currentTemplateCategory = 'all';

function filterTemplatesByCategory(cat, btn) {
    currentTemplateCategory = cat;
    document.querySelectorAll('.template-cat-pill').forEach(function(p) {
        p.classList.remove('active');
    });
    if (btn) btn.classList.add('active');
    applyTemplateFilters();
}

function searchTemplatesLive(query) {
    applyTemplateFilters();
}

function applyTemplateFilters() {
    var searchInput = document.getElementById('templateQuickSearch');
    var query = searchInput ? searchInput.value.toLowerCase().trim() : '';
    var cards = document.querySelectorAll('#templatesGridContainer .template-card');

    cards.forEach(function(card) {
        var cardCat = card.dataset.category || '';
        var cardSearchText = card.dataset.searchText || '';

        var matchCategory = (currentTemplateCategory === 'all' || cardCat === currentTemplateCategory);
        var matchQuery = (query === '' || cardSearchText.indexOf(query) !== -1);

        if (matchCategory && matchQuery) {
            card.style.display = 'flex';
        } else {
            card.style.display = 'none';
        }
    });
}

// Enable touch & drag scrolling on horizontal containers
function attachDragScroll(element) {
    if (!element) return;
    let isDown = false;
    let startX = 0;
    let scrollLeft = 0;

    element.addEventListener('mousedown', function(e) {
        isDown = true;
        startX = e.pageX - element.offsetLeft;
        scrollLeft = element.scrollLeft;
    });
    element.addEventListener('mouseleave', function() { isDown = false; });
    element.addEventListener('mouseup', function() { isDown = false; });
    element.addEventListener('mousemove', function(e) {
        if (!isDown) return;
        e.preventDefault();
        const x = e.pageX - element.offsetLeft;
        const walk = (x - startX) * 1.5;
        element.scrollLeft = scrollLeft - walk;
    });
}

document.addEventListener('DOMContentLoaded', function() {
    attachDragScroll(document.getElementById('templateCategoryPills'));
    attachDragScroll(document.getElementById('engineLogsTableContainer'));
});

function dispatchLiveTest() {
    const btn = document.getElementById('btnDispatchTest');
    const alertBox = document.getElementById('testAlertBox');
    const recipient = document.getElementById('testRecipientInput').value;
    const type = document.getElementById('testTypeInput').value;

    btn.disabled = true;
    btn.innerHTML = '<span style="display:inline-block;animation:spin 1s linear infinite;">⏳</span> Connecting socket...';
    alertBox.style.display = 'none';

    const csrfToken = document.querySelector('input[name="_csrf_token"]')?.value || '<?= \App\Core\Security\Csrf::token() ?>';

    const testApiUrl = '<?= url('/admin/email-engine/test') ?>';
    fetch(testApiUrl, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: '_csrf_token=' + encodeURIComponent(csrfToken) + '&recipient_email=' + encodeURIComponent(recipient) + '&test_type=' + encodeURIComponent(type)
    })
    .then(r => r.json())
    .then(data => {
        btn.disabled = false;
        btn.innerHTML = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg> <span>Send Test Email Now</span>';
        alertBox.style.display = 'block';
        if (data.success) {
            alertBox.style.background = '#ECFDF5';
            alertBox.style.color = '#065F46';
            alertBox.style.border = '1px solid #A7F3D0';
            alertBox.innerHTML = '<strong>✔ Success:</strong> ' + data.message;
            setTimeout(() => { location.reload(); }, 1800);
        } else {
            alertBox.style.background = '#FEF2F2';
            alertBox.style.color = '#991B1B';
            alertBox.style.border = '1px solid #FECACA';
            alertBox.innerHTML = '<strong>✖ Failure:</strong> ' + data.message;
        }
    })
    .catch(err => {
        btn.disabled = false;
        btn.innerHTML = '<span>Send Test Email Now</span>';
        alertBox.style.display = 'block';
        alertBox.style.background = '#FEF2F2';
        alertBox.style.color = '#991B1B';
        alertBox.innerHTML = 'Network handshake error: ' + err.message;
    });
}

function openLivePreview(id, title) {
    const previewUrl = '<?= url('/admin/email-engine/preview') ?>?id=' + id;
    document.getElementById('previewModalTitle').innerText = title;
    document.getElementById('previewIframe').src = previewUrl;
    const btnOpenTab = document.getElementById('btnOpenNewTab');
    if (btnOpenTab) {
        btnOpenTab.href = previewUrl;
    }
    document.getElementById('previewModal').style.display = 'flex';
}

function closeLivePreview() {
    document.getElementById('previewModal').style.display = 'none';
    document.getElementById('previewIframe').src = 'about:blank';
}

function setPreviewWidth(width) {
    document.getElementById('previewIframe').style.width = width;
    const btnDesk = document.getElementById('btnDesk');
    const btnMob = document.getElementById('btnMob');
    if (width === '100%') {
        btnDesk.style.background = '#EA580C'; btnDesk.style.color = '#FFFFFF';
        btnMob.style.background = 'transparent'; btnMob.style.color = '#64748B';
    } else {
        btnMob.style.background = '#EA580C'; btnMob.style.color = '#FFFFFF';
        btnDesk.style.background = 'transparent'; btnDesk.style.color = '#64748B';
    }
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeLivePreview();
});
</script>
