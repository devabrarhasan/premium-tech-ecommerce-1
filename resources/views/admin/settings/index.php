<?php
/**
 * Admin Settings Management View — Nexora Light Theme
 */
$active               = $activeTab ?? 'general';
$currentGroupSettings = $settings[$active] ?? [];

$groupIcons = [
    'general'  => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>',
    'commerce' => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>',
    'payment'  => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>',
    'shipping' => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>',
    'social'   => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>',
];

// Helper to output a standard input field
if (!function_exists('settingsField')) {
    function settingsField(string $label, string $type, string $name, string $value, string $hint = '', bool $required = false, bool $readonly = false): void {
        $req   = $required ? ' required' : '';
        $ro    = $readonly ? ' readonly' : '';
        $step  = ($type === 'number') ? ' step="any"' : '';
        $style = $readonly
            ? 'background:#F1F5F9;color:#475569;cursor:not-allowed;font-weight:600;'
            : 'background:var(--admin-bg);color:var(--admin-text);';
        echo '<div style="display:flex;flex-direction:column;gap:5px;min-width:0;width:100%;">';
        echo '<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:4px;">';
        echo '<label style="font-size:12px;font-weight:600;color:var(--admin-text);">' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . ($required ? ' <span style="color:#EF4444;">*</span>' : '') . '</label>';
        if ($readonly) {
            echo '<span style="font-size:10px;font-weight:700;color:#64748B;background:#E2E8F0;padding:2px 6px;border-radius:4px;text-transform:uppercase;letter-spacing:0.04em;">Read-Only</span>';
        }
        echo '</div>';
        echo '<input type="' . $type . '" name="' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '" value="' . htmlspecialchars($value, ENT_QUOTES, 'UTF-8') . '"' . $req . $ro . $step . ' class="admin-setting-input" style="' . $style . 'border:1px solid var(--admin-border);padding:9px 13px;border-radius:8px;font-size:13px;outline:none;width:100%;box-sizing:border-box;transition:border-color 0.15s, box-shadow 0.15s;">';
        if ($hint) echo '<span style="font-size:11px;color:var(--admin-muted);line-height:1.4;word-break:break-word;">' . htmlspecialchars($hint, ENT_QUOTES, 'UTF-8') . '</span>';
        echo '</div>';
    }
}
?>

<style>
    /* Scoped Premium Responsive Styles for Settings */
    .admin-settings-container {
        max-width: 1440px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 24px;
        width: 100% !important;
        box-sizing: border-box !important;
        overflow-x: clip !important;
    }

    /* Header Card */
    .settings-header-card {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 16px;
        width: 100%;
        box-sizing: border-box;
    }
    .settings-header-info {
        flex: 1;
        min-width: 260px;
    }
    .settings-header-title-row {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }
    .settings-header-title {
        font-size: 22px;
        font-weight: 700;
        color: var(--admin-text);
        letter-spacing: -0.02em;
        margin: 0;
    }
    .settings-header-actions {
        display: flex;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
    }

    /* Tab Navigation — Universally Touch & Drag Scrollable for Mobile & Tablet */
    .settings-tab-nav {
        background: var(--admin-surface);
        border: 1px solid var(--admin-border);
        border-radius: 10px;
        padding: 6px;
        display: flex;
        gap: 6px;
        flex-wrap: nowrap !important;
        overflow-x: auto !important;
        overflow-y: hidden !important;
        -webkit-overflow-scrolling: touch !important;
        touch-action: pan-x !important;
        scrollbar-width: none !important;
        -ms-overflow-style: none !important;
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
        cursor: grab;
        scroll-behavior: smooth !important;
        -webkit-user-select: none !important;
        user-select: none !important;
    }
    .settings-tab-nav::-webkit-scrollbar {
        display: none !important;
        width: 0 !important;
        height: 0 !important;
    }
    .settings-tab-nav:active {
        cursor: grabbing;
    }
    .settings-tab-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap !important;
        user-select: none;
        -webkit-user-select: none;
        flex-shrink: 0 !important;
        transition: all 0.15s cubic-bezier(0.16, 1, 0.3, 1);
        box-sizing: border-box;
        touch-action: pan-x !important;
    }
    .settings-tab-link.active {
        background: linear-gradient(135deg, #F97316 0%, #EA580C 100%) !important;
        color: #FFFFFF !important;
        font-weight: 700 !important;
        box-shadow: 0 2px 10px rgba(234, 88, 12, 0.35);
        border: 1px solid #EA580C;
    }
    .settings-tab-link.active svg {
        stroke: #FFFFFF !important;
    }
    .settings-tab-link.active span {
        color: #FFFFFF !important;
    }
    .settings-tab-link:not(.active) {
        background: transparent;
        color: #64748B;
        border: 1px solid transparent;
    }
    .settings-tab-link:not(.active):hover {
        background: #FFF7ED;
        color: #EA580C;
        border-color: #FFEDD5;
    }
    .settings-tab-link:not(.active):hover svg {
        stroke: #EA580C;
    }

    /* Form Card */
    .settings-form-card {
        background: var(--admin-surface);
        border: 1px solid var(--admin-border);
        border-radius: 12px;
        padding: 28px;
        width: 100%;
        box-sizing: border-box;
    }

    /* Responsive Grid Layouts */
    .settings-grid-3col {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        width: 100%;
        box-sizing: border-box;
    }
    .settings-grid-2col {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 18px;
        width: 100%;
        box-sizing: border-box;
    }
    .admin-social-2col-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        width: 100%;
        box-sizing: border-box;
    }
    .social-platform-card {
        background: var(--admin-bg);
        border: 1px solid var(--admin-border);
        border-radius: 12px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 14px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.02);
        box-sizing: border-box;
        min-width: 0;
    }
    .social-platform-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }
    .settings-subgrid-2col {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        width: 100%;
        box-sizing: border-box;
    }

    /* Save Row */
    .settings-save-row {
        display: flex;
        justify-content: flex-end;
        border-top: 1px solid var(--admin-border);
        padding-top: 20px;
        margin-top: 4px;
        width: 100%;
        box-sizing: border-box;
    }
    .btn-orange-submit {
        background: linear-gradient(135deg, #F97316 0%, #EA580C 100%) !important;
        color: #FFFFFF !important;
        border: none;
        padding: 11px 26px;
        border-radius: 9px;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 3px 12px rgba(234, 88, 12, 0.28);
        transition: all 0.15s ease;
        box-sizing: border-box;
    }
    .btn-orange-submit:hover {
        background: #C2410C !important;
        box-shadow: 0 5px 16px rgba(234, 88, 12, 0.4);
        transform: translateY(-1px);
    }
    .btn-orange-submit svg {
        stroke: #FFFFFF !important;
    }

    .admin-setting-input:focus,
    input[type="text"]:focus,
    input[type="email"]:focus,
    input[type="password"]:focus,
    input[type="number"]:focus,
    input[type="url"]:focus,
    select:focus,
    textarea:focus {
        border-color: #EA580C !important;
        box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.15) !important;
    }
    input[type="checkbox"] {
        accent-color: #EA580C !important;
    }

    /* ── MEDIA QUERIES ── */
    @media (max-width: 1024px) {
        .settings-grid-3col {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 16px !important;
        }
    }

    @media (max-width: 860px) {
        .admin-social-2col-grid {
            grid-template-columns: 1fr !important;
            gap: 16px !important;
        }
    }

    @media (max-width: 768px) {
        .admin-settings-container {
            gap: 16px !important;
        }
        .settings-form-card {
            padding: 20px 16px !important;
            border-radius: 10px !important;
        }
        .settings-grid-2col {
            grid-template-columns: 1fr !important;
            gap: 14px !important;
        }
        .settings-tab-nav {
            flex-wrap: nowrap !important;
            overflow-x: auto !important;
            overflow-y: hidden !important;
            -webkit-overflow-scrolling: touch !important;
            touch-action: pan-x !important;
            scrollbar-width: none !important;
            -ms-overflow-style: none !important;
            padding: 6px 8px !important;
            cursor: grab;
        }
        .settings-tab-nav::-webkit-scrollbar {
            display: none !important;
        }
        .settings-tab-nav:active {
            cursor: grabbing;
        }
    }

    @media (max-width: 640px) {
        .settings-grid-3col {
            grid-template-columns: 1fr !important;
            gap: 14px !important;
        }
        .social-platform-card {
            padding: 16px 14px !important;
        }
    }

    @media (max-width: 580px) {
        .settings-header-title {
            font-size: 19px !important;
        }
        .settings-header-actions {
            width: 100% !important;
        }
        .settings-header-actions a {
            width: 100% !important;
            justify-content: center !important;
            text-align: center !important;
        }
        .settings-subgrid-2col {
            grid-template-columns: 1fr !important;
            gap: 10px !important;
        }
        .settings-save-row {
            justify-content: stretch !important;
        }
        .settings-save-row .btn-orange-submit {
            width: 100% !important;
            justify-content: center !important;
            text-align: center !important;
        }
    }

    @media (max-width: 420px) {
        .settings-form-card {
            padding: 16px 12px !important;
        }
        .social-platform-card {
            padding: 14px 12px !important;
        }
    }
</style>

<div class="admin-settings-container">

    <!-- Header -->
    <div class="settings-header-card">
        <div class="settings-header-info">
            <div class="settings-header-title-row">
                <h1 class="settings-header-title">System Settings</h1>
                <span id="top-dirty-status-badge" style="display: none; align-items: center; gap: 5px; padding: 3px 10px; background: #FFF7ED; border: 1px solid #FDBA74; border-radius: 9999px; font-size: 12px; font-weight: 700; color: #EA580C; letter-spacing: 0.02em;">
                    <svg width="10" height="10" viewBox="0 0 24 24" fill="#EA580C"><circle cx="12" cy="12" r="10"/></svg>
                    <span>Unsaved Changes</span>
                </span>
            </div>
            <p style="font-size:13px;color:var(--admin-muted);margin:4px 0 0 0;">
                Store identity, catalog policies, payment gateways, delivery pricing, and SEO directives.
            </p>
        </div>
        <div class="settings-header-actions">
            <a href="<?= url('/') ?>" target="_blank" rel="noopener"
               style="display:inline-flex;align-items:center;gap:6px;padding:8px 14px;border:1px solid var(--admin-border);border-radius:8px;font-size:13px;font-weight:600;color:var(--admin-text);text-decoration:none;background:var(--admin-surface);transition:all 0.15s ease;box-sizing:border-box;"
               onmouseover="this.style.background='#FFF7ED'; this.style.borderColor='#FED7AA'; this.style.color='#EA580C';"
               onmouseout="this.style.background='var(--admin-surface)'; this.style.borderColor='var(--admin-border)'; this.style.color='var(--admin-text)';">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                <span>View Storefront</span>
            </a>
        </div>
    </div>

    <!-- Flash Messages -->
    <?php if (!empty($flashSuccess)): ?>
        <div style="background:#D1FAE5;border:1px solid #A7F3D0;color:#065F46;padding:13px 16px;border-radius:10px;font-size:13px;display:flex;align-items:center;gap:10px;box-sizing:border-box;width:100%;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
            <span><?= \App\Core\View::e($flashSuccess) ?></span>
        </div>
    <?php endif; ?>
    <?php if (!empty($flashError)): ?>
        <div style="background:#FEE2E2;border:1px solid #FECACA;color:#991B1B;padding:13px 16px;border-radius:10px;font-size:13px;display:flex;align-items:center;gap:10px;box-sizing:border-box;width:100%;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <span><?= \App\Core\View::e($flashError) ?></span>
        </div>
    <?php endif; ?>

    <!-- Tab Navigation (Touch & Drag Scrollable on Mobile/Tablet) -->
    <div class="settings-tab-nav" id="settingsTabNav">
        <?php foreach ($groups as $grpKey => $grpLabel):
            $isCurrent = ($active === $grpKey);
        ?>
            <a href="<?= url('/admin/settings?tab=' . urlencode($grpKey)) ?>"
               class="settings-tab-link <?= $isCurrent ? 'active' : '' ?>"
               style="<?= $isCurrent ? 'background:linear-gradient(135deg, #F97316 0%, #EA580C 100%) !important; color:#FFFFFF !important; border:1px solid #EA580C !important;' : '' ?>">
                <?= $groupIcons[$grpKey] ?? '⚙️' ?>
                <span style="<?= $isCurrent ? 'color:#FFFFFF !important; font-weight:700 !important;' : '' ?>"><?= \App\Core\View::e($grpLabel) ?></span>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Form Card -->
    <div class="settings-form-card">
        <form method="POST" id="settingsForm" action="<?= url('/admin/settings') ?>" enctype="multipart/form-data" style="display:flex;flex-direction:column;gap:24px;width:100%;box-sizing:border-box;">
            <?= csrf_field() ?>
            <input type="hidden" name="group" value="<?= \App\Core\View::e($active) ?>">

            <!-- ── GENERAL ── -->
            <?php if ($active === 'general'): ?>
                <div style="border-bottom:1px solid var(--admin-border);padding-bottom:14px;margin-bottom:6px;">
                    <h2 style="font-size:15px;font-weight:600;color:var(--admin-text);margin:0 0 3px;">Store Identity &amp; Branding</h2>
                    <p style="font-size:12px;color:var(--admin-muted);margin:0;">Store name, tagline, support contact, live address, logo, and favicon.</p>
                </div>

                <div style="display:flex;flex-direction:column;gap:20px;">
                    <!-- Row 1: Store Name, Tagline, Customer Support Email -->
                    <div class="settings-grid-3col">
                        <!-- 1. Store Name -->
                        <?php settingsField('Store Name', 'text', 'store_name', $currentGroupSettings['store_name'] ?? 'Ubuyee', 'Public store brand name across all storefront pages and invoices.', true, false); ?>

                        <!-- 2. Tagline (Below logo in footer) -->
                        <?php settingsField('Tagline', 'text', 'store_tagline', $currentGroupSettings['store_tagline'] ?? 'Next-Gen Premium Tech & Gadgets Flagship', 'Displayed below the logo in the storefront footer.', false, false); ?>

                        <!-- 3. Customer Support Email -->
                        <?php settingsField('Customer Support Email', 'email', 'store_email', $currentGroupSettings['store_email'] ?? 'contact@abrarhasan.dev', 'Direct support email shown across contact & order channels.', true, false); ?>
                    </div>

                    <!-- Row 2: Customer Support Phone, Customer Support WhatsApp (Required), Live Store Address -->
                    <div class="settings-grid-3col">
                        <!-- 4. Customer Support Phone -->
                        <?php settingsField('Customer Support Phone', 'text', 'store_phone', $currentGroupSettings['store_phone'] ?? '+880 1711-223344', 'Displayed in top header and order support channels.', false, false); ?>

                        <!-- 5. Customer Support WhatsApp (Required) -->
                        <?php settingsField('Customer Support WhatsApp', 'text', 'whatsapp_number', $currentGroupSettings['whatsapp_number'] ?? (function_exists('setting') ? setting('whatsapp_number', '+880 1700-000000') : '+880 1700-000000'), 'Official WhatsApp support number with country code (e.g. +880 1700-000000). Direct click opens wa.me in storefront footer.', true, false); ?>

                        <!-- 6. Live Store Address -->
                        <?php settingsField('Live Store Address', 'text', 'store_address', $currentGroupSettings['store_address'] ?? 'House #12, Road #4, Dhanmondi, Dhaka - 1205, Bangladesh', 'Official physical store & fulfillment dispatch center.', false, false); ?>
                    </div>

                    <!-- Row 3: Store Logo & Favicon -->
                    <div class="settings-grid-2col">
                        <!-- 6. Store Logo -->
                        <div style="display:flex;flex-direction:column;gap:6px;min-width:0;">
                            <label for="site_logo_file" style="font-size:12px;font-weight:600;color:var(--admin-text);">Store Logo</label>
                            <?php if (!empty($currentGroupSettings['site_logo'])): ?>
                                <div style="display:inline-flex;align-items:center;gap:10px;padding:8px 14px;background:var(--admin-bg);border:1px solid var(--admin-border);border-radius:8px;margin-bottom:4px;width:fit-content;max-width:100%;box-sizing:border-box;">
                                    <span style="font-size:11px;color:var(--admin-muted);font-weight:600;white-space:nowrap;">Active Logo:</span>
                                    <img src="<?= asset($currentGroupSettings['site_logo']) ?>?v=<?= time() ?>" alt="Store Logo" style="height:40px;max-height:48px;max-width:190px;object-fit:contain;background:#fff;padding:4px 8px;border-radius:6px;border:1px solid #e2e8f0;" onerror="this.parentElement.style.display='none';">
                                </div>
                            <?php endif; ?>
                            <input type="file" name="site_logo_file" id="site_logo_file" accept="image/png,image/jpeg,image/webp,image/svg+xml" style="font-size:12px;color:var(--admin-muted);background:var(--admin-bg);padding:8px 12px;border-radius:8px;border:1px solid var(--admin-border);width:100%;box-sizing:border-box;cursor:pointer;">
                            <input type="hidden" name="site_logo" value="<?= \App\Core\View::e($currentGroupSettings['site_logo'] ?? '') ?>">
                            <span style="font-size:11px;color:var(--admin-muted);word-break:break-word;">Replaces static brand mark across storefront navbar &amp; footer. Tip: Upload a horizontal PNG (e.g. 250×60px) without blank borders.</span>
                        </div>

                        <!-- 7. Favicon -->
                        <div style="display:flex;flex-direction:column;gap:6px;min-width:0;">
                            <label for="site_favicon_file" style="font-size:12px;font-weight:600;color:var(--admin-text);">Favicon</label>
                            <?php if (!empty($currentGroupSettings['site_favicon'])): ?>
                                <div style="display:inline-flex;align-items:center;gap:12px;padding:8px 14px;background:var(--admin-bg);border:1px solid var(--admin-border);border-radius:8px;margin-bottom:4px;width:fit-content;max-width:100%;box-sizing:border-box;">
                                    <span style="font-size:11px;color:var(--admin-muted);font-weight:600;white-space:nowrap;">Active Icon:</span>
                                    <img src="<?= asset($currentGroupSettings['site_favicon']) ?>?v=<?= time() ?>" alt="Favicon" style="width:48px;height:48px;object-fit:contain;background:#fff;padding:4px;border-radius:8px;border:1px solid #e2e8f0;box-shadow:0 2px 6px rgba(0,0,0,0.06);" onerror="this.parentElement.style.display='none';">
                                </div>
                            <?php endif; ?>
                            <input type="file" name="site_favicon_file" id="site_favicon_file" accept="image/x-icon,image/vnd.microsoft.icon,image/png,image/jpeg,image/webp,image/svg+xml,.ico" style="font-size:12px;color:var(--admin-muted);background:var(--admin-bg);padding:8px 12px;border-radius:8px;border:1px solid var(--admin-border);width:100%;box-sizing:border-box;cursor:pointer;">
                            <input type="hidden" name="site_favicon" value="<?= \App\Core\View::e($currentGroupSettings['site_favicon'] ?? '') ?>">
                            <span style="font-size:11px;color:var(--admin-muted);word-break:break-word;">Browser tab icon (standard 16×16 or 32×32 px square .ico or .png).</span>
                        </div>
                    </div>
                </div>

            <!-- ── COMMERCE ── -->
            <?php elseif ($active === 'commerce'): ?>
                <div style="border-bottom:1px solid var(--admin-border);padding-bottom:14px;margin-bottom:10px;">
                    <h2 style="font-size:15px;font-weight:600;color:var(--admin-text);margin:0 0 3px;">Commerce &amp; Catalog Policies</h2>
                    <p style="font-size:12px;color:var(--admin-muted);margin:0;">Currency specifications, taxation percentages, order thresholds, and inventory rules.</p>
                </div>

                <div style="display:flex;flex-direction:column;gap:24px;">
                    <!-- Group 1: Currency & Tax -->
                    <div>
                        <h3 style="font-size:13px;font-weight:700;color:var(--admin-text);text-transform:uppercase;letter-spacing:0.04em;margin:0 0 12px;display:flex;align-items:center;gap:6px;">
                            <span>💱 Currency &amp; Taxation</span>
                        </h3>
                        <div class="settings-grid-3col">
                            <?php settingsField('Currency Code', 'text', 'currency_code', $currentGroupSettings['currency_code'] ?? 'BDT', 'ISO-4217 Currency Code (e.g. BDT, USD).', true); ?>
                            <?php settingsField('Currency Symbol', 'text', 'currency_symbol', $currentGroupSettings['currency_symbol'] ?? '৳', 'Display symbol used across prices and orders (e.g. ৳).', true); ?>
                            <?php settingsField('Tax Rate (%)', 'number', 'tax_rate', $currentGroupSettings['tax_rate'] ?? '0.00', 'Applied during checkout. Leave 0.00% if prices are tax-inclusive.'); ?>
                        </div>
                    </div>

                    <!-- Group 2: Order & Inventory Thresholds -->
                    <div>
                        <h3 style="font-size:13px;font-weight:700;color:var(--admin-text);text-transform:uppercase;letter-spacing:0.04em;margin:0 0 12px;display:flex;align-items:center;gap:6px;">
                            <span>📦 Order Thresholds &amp; Catalog Limits</span>
                        </h3>
                        <div class="settings-grid-3col">
                            <?php settingsField('Minimum Order (৳)', 'number', 'min_order_amount', $currentGroupSettings['min_order_amount'] ?? '0.00', 'Cart subtotal required to checkout. Enter 0.00 for no minimum restriction.'); ?>
                            <?php settingsField('Product Cap', 'number', 'product_limit', $currentGroupSettings['product_limit'] ?? '50', 'Fixed at 50 active products per commercial contract.', false, true); ?>
                            <?php settingsField('Low Stock Warning Level', 'number', 'default_stock_threshold', $currentGroupSettings['default_stock_threshold'] ?? '5', 'Default threshold triggering low-stock alerts. Automatically pre-fills as default for newly created products.'); ?>
                        </div>
                    </div>

                    <!-- Group 3: Out-of-Stock Policy & Info Banner -->
                    <div style="background:var(--admin-bg);border:1px solid var(--admin-border);border-radius:10px;padding:16px;display:flex;flex-direction:column;gap:12px;box-sizing:border-box;width:100%;">
                        <label style="display:flex;align-items:flex-start;gap:10px;cursor:pointer;font-size:13px;color:var(--admin-text);">
                            <input type="checkbox" name="prevent_out_of_stock_orders" value="1"
                                   <?= ($currentGroupSettings['prevent_out_of_stock_orders'] ?? '1') === '1' ? 'checked' : '' ?>
                                   style="width:16px;height:16px;accent-color:var(--admin-accent);margin-top:2px;cursor:pointer;flex-shrink:0;">
                            <span><strong>Prevent Out-of-Stock Purchases</strong> — Disallow customer checkout when product inventory is 0.</span>
                        </label>
                        <div style="font-size:12px;color:var(--admin-muted);line-height:1.5;padding-left:26px;border-top:1px dashed var(--admin-border);padding-top:10px;">
                            💡 <strong>Minimum Order (৳) Policy:</strong> When set to any amount greater than 0 (e.g. ৳500), customers cannot checkout unless their cart subtotal meets or exceeds this amount. The cart page will inform them of the exact remaining amount required.
                        </div>
                    </div>
                </div>

            <!-- ── PAYMENT ── -->
            <?php elseif ($active === 'payment'): 
                $hasApiKey = !empty($currentGroupSettings['zinipay_api_key']);
                $isSandbox = ($currentGroupSettings['zinipay_sandbox'] ?? '1') === '1';
                $isCod = ($currentGroupSettings['cod_enabled'] ?? '1') === '1';
                $appUrl = rtrim(config('app.url', 'http://localhost'), '/');
                $webhookUrl = $appUrl . '/api/payment/zinipay/webhook';
            ?>
                <!-- Header with Live System Status Badges -->
                <div style="border-bottom:1px solid var(--admin-border);padding-bottom:14px;margin-bottom:14px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
                    <div>
                        <h2 style="font-size:15px;font-weight:600;color:var(--admin-text);margin:0 0 3px;">Payment Gateways &amp; Processing</h2>
                        <p style="font-size:12px;color:var(--admin-muted);margin:0;">Configure ZiniPay credentials, instant webhook callbacks, and Cash on Delivery rules.</p>
                    </div>
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                        <?php if ($hasApiKey): ?>
                            <span style="display:inline-flex;align-items:center;gap:6px;background:rgba(16,185,129,0.1);border:1px solid rgba(16,185,129,0.25);padding:5px 11px;border-radius:20px;font-size:11.5px;color:#10B981;font-weight:600;">
                                <span style="width:7px;height:7px;border-radius:50%;background:#10B981;box-shadow:0 0 6px #10B981;"></span>
                                ZiniPay Connected
                            </span>
                        <?php else: ?>
                            <span style="display:inline-flex;align-items:center;gap:6px;background:rgba(245,158,11,0.1);border:1px solid rgba(245,158,11,0.25);padding:5px 11px;border-radius:20px;font-size:11.5px;color:#D97706;font-weight:600;">
                                ⚠️ API Key Needed
                            </span>
                        <?php endif; ?>

                        <?php if ($isSandbox): ?>
                            <span style="display:inline-flex;align-items:center;gap:6px;background:rgba(245,158,11,0.1);border:1px solid rgba(245,158,11,0.25);padding:5px 11px;border-radius:20px;font-size:11.5px;color:#D97706;font-weight:600;">
                                🧪 Sandbox Mode
                            </span>
                        <?php else: ?>
                            <span style="display:inline-flex;align-items:center;gap:6px;background:rgba(16,185,129,0.1);border:1px solid rgba(16,185,129,0.25);padding:5px 11px;border-radius:20px;font-size:11.5px;color:#10B981;font-weight:600;">
                                🚀 Live Production
                            </span>
                        <?php endif; ?>

                        <?php if ($isCod): ?>
                            <span style="display:inline-flex;align-items:center;gap:6px;background:#FFF7ED;border:1px solid #FFEDD5;padding:5px 11px;border-radius:20px;font-size:11.5px;color:#EA580C;font-weight:700;">
                                📦 COD Active
                            </span>
                        <?php else: ?>
                            <span style="display:inline-flex;align-items:center;gap:6px;background:rgba(100,116,139,0.1);border:1px solid rgba(100,116,139,0.25);padding:5px 11px;border-radius:20px;font-size:11.5px;color:#64748B;font-weight:600;">
                                🚫 COD Disabled
                            </span>
                        <?php endif; ?>
                    </div>
                </div>

                <div style="display:flex;flex-direction:column;gap:20px;">
                    <!-- Section 1: ZiniPay Merchant Credentials -->
                    <div>
                        <h3 style="font-size:13px;font-weight:700;color:var(--admin-text);text-transform:uppercase;letter-spacing:0.04em;margin:0 0 12px;display:flex;align-items:center;gap:6px;">
                            <span>🔐 ZiniPay Merchant Credentials</span>
                        </h3>
                        <div class="settings-grid-2col">
                            <!-- ZiniPay API Key with Show/Hide -->
                            <div style="display:flex;flex-direction:column;gap:5px;min-width:0;">
                                <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:4px;">
                                    <label style="font-size:12px;font-weight:600;color:var(--admin-text);">ZiniPay API Key</label>
                                    <span style="font-size:10px;font-weight:700;color:var(--admin-muted);text-transform:uppercase;">Secret</span>
                                </div>
                                <div style="position:relative;display:flex;align-items:center;">
                                    <input type="password" id="zinipay_api_key" name="zinipay_api_key"
                                           value="<?= \App\Core\View::e($currentGroupSettings['zinipay_api_key'] ?? '') ?>"
                                           placeholder="zini_live_... or zini_test_..."
                                           style="border:1px solid var(--admin-border);padding:9px 40px 9px 13px;border-radius:8px;font-size:13px;outline:none;width:100%;box-sizing:border-box;background:var(--admin-bg);color:var(--admin-text);font-family:monospace;">
                                    <button type="button" onclick="toggleSecretVisibility('zinipay_api_key', this)" title="Show / Hide"
                                            style="position:absolute;right:8px;background:none;border:none;cursor:pointer;color:var(--admin-muted);padding:4px;display:flex;align-items:center;">
                                        👁️
                                    </button>
                                </div>
                                <span style="font-size:11px;color:var(--admin-muted);line-height:1.4;word-break:break-word;">Obtained from your ZiniPay Merchant Portal &gt; API Credentials.</span>
                            </div>

                            <!-- ZiniPay Webhook Secret with Show/Hide -->
                            <div style="display:flex;flex-direction:column;gap:5px;min-width:0;">
                                <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:4px;">
                                    <label style="font-size:12px;font-weight:600;color:var(--admin-text);">ZiniPay Webhook Secret</label>
                                    <span style="font-size:10px;font-weight:700;color:var(--admin-muted);text-transform:uppercase;">HMAC SHA-256</span>
                                </div>
                                <div style="position:relative;display:flex;align-items:center;">
                                    <input type="password" id="zinipay_webhook_secret" name="zinipay_webhook_secret"
                                           value="<?= \App\Core\View::e($currentGroupSettings['zinipay_webhook_secret'] ?? '') ?>"
                                           placeholder="whsec_..."
                                           style="border:1px solid var(--admin-border);padding:9px 40px 9px 13px;border-radius:8px;font-size:13px;outline:none;width:100%;box-sizing:border-box;background:var(--admin-bg);color:var(--admin-text);font-family:monospace;">
                                    <button type="button" onclick="toggleSecretVisibility('zinipay_webhook_secret', this)" title="Show / Hide"
                                            style="position:absolute;right:8px;background:none;border:none;cursor:pointer;color:var(--admin-muted);padding:4px;display:flex;align-items:center;">
                                        👁️
                                    </button>
                                </div>
                                <span style="font-size:11px;color:var(--admin-muted);line-height:1.4;word-break:break-word;">Used for cryptographic SHA-256 HMAC webhook signature verification (prevents fraudulent orders).</span>
                            </div>
                        </div>
                    </div>

                    <!-- Webhook IPN Callback URL Helper Box -->
                    <div style="background:var(--admin-bg);border:1px solid var(--admin-border);border-radius:10px;padding:16px;box-sizing:border-box;width:100%;">
                        <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:10px;margin-bottom:8px;">
                            <div>
                                <span style="font-size:12.5px;font-weight:700;color:var(--admin-text);display:flex;align-items:center;gap:6px;">
                                    <span>🌐 Official Webhook (IPN) Notification URL</span>
                                </span>
                                <span style="font-size:11.5px;color:var(--admin-muted);display:block;margin-top:2px;">
                                    Copy and paste this URL into your ZiniPay Merchant Dashboard under <em>Webhook / IPN Settings</em>.
                                </span>
                            </div>
                            <button type="button" onclick="copyWebhookUrl()" id="btnCopyWebhook"
                                    style="background:var(--admin-surface);border:1px solid var(--admin-border);color:var(--admin-text);padding:6px 12px;border-radius:6px;font-size:12px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:5px;transition:all 0.15s;"
                                    onmouseover="this.style.background='#FFF7ED'; this.style.borderColor='#FED7AA'; this.style.color='#EA580C';"
                                    onmouseout="this.style.background='var(--admin-surface)'; this.style.borderColor='var(--admin-border)'; this.style.color='var(--admin-text)';">
                                📋 Copy URL
                            </button>
                        </div>
                        <div style="background:#FFF7ED;border:1px solid #FFEDD5;border-radius:6px;padding:9px 13px;font-family:monospace;font-size:12px;color:#EA580C;font-weight:600;word-break:break-all;user-select:all;" id="webhookUrlText"><?= \App\Core\View::e($webhookUrl) ?></div>
                    </div>

                    <!-- Section 2: Gateways & Payment Modes (Toggles) -->
                    <div class="settings-grid-2col">
                        <!-- ZiniPay Sandbox Mode Card -->
                        <div style="background:var(--admin-bg);border:1px solid var(--admin-border);border-radius:10px;padding:16px;display:flex;flex-direction:column;gap:10px;box-sizing:border-box;">
                            <label style="display:flex;align-items:flex-start;gap:12px;cursor:pointer;">
                                <input type="checkbox" name="zinipay_sandbox" value="1"
                                       <?= $isSandbox ? 'checked' : '' ?>
                                       style="width:18px;height:18px;accent-color:var(--admin-accent);margin-top:2px;cursor:pointer;flex-shrink:0;">
                                <div>
                                    <span style="font-size:13.5px;font-weight:700;color:var(--admin-text);display:block;">ZiniPay Sandbox (Test Mode)</span>
                                    <span style="font-size:12px;color:var(--admin-muted);line-height:1.5;display:block;margin-top:2px;">
                                        When enabled, payments run through sandbox test gateway simulation without deducting real money. Uncheck when going live to collect real funds via bKash, Nagad &amp; Cards.
                                    </span>
                                </div>
                            </label>
                        </div>

                        <!-- Cash on Delivery Card -->
                        <div style="background:var(--admin-bg);border:1px solid var(--admin-border);border-radius:10px;padding:16px;display:flex;flex-direction:column;gap:10px;box-sizing:border-box;">
                            <label style="display:flex;align-items:flex-start;gap:12px;cursor:pointer;">
                                <input type="checkbox" name="cod_enabled" value="1"
                                       <?= $isCod ? 'checked' : '' ?>
                                       style="width:18px;height:18px;accent-color:var(--admin-accent);margin-top:2px;cursor:pointer;flex-shrink:0;">
                                <div>
                                    <span style="font-size:13.5px;font-weight:700;color:var(--admin-text);display:block;">Enable Cash on Delivery (COD)</span>
                                    <span style="font-size:12px;color:var(--admin-muted);line-height:1.5;display:block;margin-top:2px;">
                                        Allow customers to pay cash directly to the courier agent upon parcel delivery. If unchecked, customers must pay online via ZiniPay during checkout.
                                    </span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Supported Channels Banner -->
                    <div style="background:#FFF7ED;border:1px solid #FFEDD5;border-radius:10px;padding:14px 18px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;box-sizing:border-box;width:100%;">
                        <div style="display:flex;align-items:center;gap:10px;">
                            <span style="font-size:20px;flex-shrink:0;">🛡️</span>
                            <div>
                                <strong style="font-size:12.5px;color:var(--admin-text);">Multi-Channel Buyer Escrow Protection</strong>
                                <p style="font-size:11.5px;color:var(--admin-muted);margin:2px 0 0;">Customer payments are held in escrow and instantly reconciled via encrypted webhook payloads.</p>
                            </div>
                        </div>
                        <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
                            <span style="background:#FFFFFF;border:1px solid #FED7AA;padding:4px 10px;border-radius:6px;font-size:11px;font-weight:700;color:#EA580C;">bKash</span>
                            <span style="background:#FFFFFF;border:1px solid #FED7AA;padding:4px 10px;border-radius:6px;font-size:11px;font-weight:700;color:#EA580C;">Nagad</span>
                            <span style="background:#FFFFFF;border:1px solid #FED7AA;padding:4px 10px;border-radius:6px;font-size:11px;font-weight:700;color:#EA580C;">Rocket</span>
                            <span style="background:#FFFFFF;border:1px solid #FED7AA;padding:4px 10px;border-radius:6px;font-size:11px;font-weight:700;color:#EA580C;">Upay</span>
                            <span style="background:#FFFFFF;border:1px solid #FED7AA;padding:4px 10px;border-radius:6px;font-size:11px;font-weight:700;color:#EA580C;">Visa</span>
                            <span style="background:#FFFFFF;border:1px solid #FED7AA;padding:4px 10px;border-radius:6px;font-size:11px;font-weight:700;color:#EA580C;">Mastercard</span>
                        </div>
                    </div>
                </div>

                <script>
                    function toggleSecretVisibility(inputId, btn) {
                        const input = document.getElementById(inputId);
                        if (!input) return;
                        if (input.type === 'password') {
                            input.type = 'text';
                            btn.textContent = '🙈';
                        } else {
                            input.type = 'password';
                            btn.textContent = '👁️';
                        }
                    }

                    function copyWebhookUrl() {
                        const el = document.getElementById('webhookUrlText');
                        const text = el ? el.textContent.trim() : '';
                        if (!text) return;
                        if (navigator.clipboard && window.isSecureContext) {
                            navigator.clipboard.writeText(text).then(function() {
                                showCopiedState();
                            }).catch(function() {
                                fallbackCopy(text);
                            });
                        } else {
                            fallbackCopy(text);
                        }
                    }

                    function showCopiedState() {
                        const btn = document.getElementById('btnCopyWebhook');
                        if (!btn) return;
                        const orig = btn.innerHTML;
                        btn.innerHTML = '✓ Copied!';
                        btn.style.color = '#10B981';
                        setTimeout(function() {
                            btn.innerHTML = orig;
                            btn.style.color = '';
                        }, 2000);
                    }

                    function fallbackCopy(text) {
                        const ta = document.createElement('textarea');
                        ta.value = text;
                        ta.style.position = 'fixed';
                        ta.style.left = '-9999px';
                        document.body.appendChild(ta);
                        ta.select();
                        try {
                            document.execCommand('copy');
                            showCopiedState();
                        } catch(e) {
                            prompt('Copy Webhook URL:', text);
                        }
                        document.body.removeChild(ta);
                    }
                </script>

            <!-- ── SHIPPING ── -->
            <?php elseif ($active === 'shipping'): ?>
                <div style="border-bottom:1px solid var(--admin-border);padding-bottom:14px;margin-bottom:4px;">
                    <h2 style="font-size:15px;font-weight:600;color:var(--admin-text);margin:0 0 3px;">Shipping &amp; Delivery Logistics</h2>
                    <p style="font-size:12px;color:var(--admin-muted);margin:0;">Delivery fees for Inside / Outside Dhaka and lead times.</p>
                </div>
                <div class="settings-grid-3col">
                    <?php settingsField('Inside Dhaka Rate (৳)', 'number', 'delivery_inside_dhaka', $currentGroupSettings['delivery_inside_dhaka'] ?? '60.00', 'Standard: ৳60.00', true); ?>
                    <?php settingsField('Outside Dhaka Rate (৳)', 'number', 'delivery_outside_dhaka', $currentGroupSettings['delivery_outside_dhaka'] ?? '120.00', 'Standard: ৳120.00', true); ?>
                    <?php settingsField('Free Shipping Threshold (৳)', 'number', 'free_shipping_threshold', $currentGroupSettings['free_shipping_threshold'] ?? '50000.00', 'Orders above this get ৳0 delivery.'); ?>
                    <?php settingsField('Est. Delivery – Inside Dhaka', 'text', 'estimated_delivery_inside', $currentGroupSettings['estimated_delivery_inside'] ?? '24 - 48 Hours'); ?>
                    <?php settingsField('Est. Delivery – Outside Dhaka', 'text', 'estimated_delivery_outside', $currentGroupSettings['estimated_delivery_outside'] ?? '3 - 5 Business Days'); ?>
                </div>

            <!-- ── SOCIAL MEDIA & FOOTER LINKS ── -->
            <?php elseif ($active === 'social'): ?>
                <div style="border-bottom:1px solid var(--admin-border);padding-bottom:14px;margin-bottom:20px;">
                    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
                        <div>
                            <h2 style="font-size:16px;font-weight:700;color:var(--admin-text);margin:0 0 4px;letter-spacing:-0.01em;">Social Media &amp; Footer Links</h2>
                            <p style="font-size:12px;color:var(--admin-muted);margin:0;">Manage official brand profiles, footer direct contact email &amp; WhatsApp concierge integration.</p>
                        </div>
                        <div style="font-size:11px;font-weight:700;color:#EA580C;background:#FFF7ED;padding:5px 12px;border-radius:20px;border:1px solid #FFEDD5;">
                            ✓ Checked channels appear automatically in storefront footer
                        </div>
                    </div>
                </div>

                <!-- 7 Platforms Grid — Exactly 2 fields per row on desktop -->
                <div class="admin-social-2col-grid">

                    <!-- 1. Facebook -->
                    <div class="social-platform-card">
                        <div class="social-platform-header">
                            <div style="display:flex;align-items:center;gap:12px;">
                                <div style="width:40px;height:40px;border-radius:10px;background:#F8FAFC;border:1.5px solid #E2E8F0;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 1px 2px rgba(0,0,0,0.04);">
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="#1E293B" aria-hidden="true">
                                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                    </svg>
                                </div>
                                <div>
                                    <strong style="font-size:14px;color:var(--admin-text);display:block;">Facebook</strong>
                                    <span style="font-size:11px;color:var(--admin-muted);">Official Facebook Page</span>
                                </div>
                            </div>
                            <label style="display:inline-flex;align-items:center;gap:7px;cursor:pointer;font-size:12px;font-weight:600;color:var(--admin-text);background:var(--admin-surface);padding:5px 10px;border-radius:6px;border:1px solid var(--admin-border);">
                                <input type="hidden" name="facebook_enabled" value="0">
                                <input type="checkbox" name="facebook_enabled" value="1" data-social-channel="facebook"
                                       <?= ($currentGroupSettings['facebook_enabled'] ?? '1') === '1' ? 'checked' : '' ?>
                                       style="width:14px;height:14px;accent-color:var(--admin-accent);cursor:pointer;flex-shrink:0;">
                                <span class="social-toggle-status" id="status-facebook" style="font-size:11px;display:none;margin-left:4px;"></span>
                                <span>Show in Footer</span>
                            </label>
                        </div>
                        <div style="display:flex;flex-direction:column;gap:5px;">
                            <label style="font-size:12px;font-weight:600;color:var(--admin-text);">Facebook Page / Profile URL</label>
                            <input type="url" name="facebook_url" value="<?= \App\Core\View::e($currentGroupSettings['facebook_url'] ?? '') ?>"
                                   placeholder="https://facebook.com/yourbrand"
                                   style="background:var(--admin-surface);border:1px solid var(--admin-border);color:var(--admin-text);padding:9px 13px;border-radius:8px;font-size:13px;outline:none;width:100%;box-sizing:border-box;">
                            <span style="font-size:11px;color:var(--admin-muted);word-break:break-word;">Direct link opened when visitors click the Facebook icon in the footer.</span>
                        </div>
                    </div>

                    <!-- 2. Instagram -->
                    <div class="social-platform-card">
                        <div class="social-platform-header">
                            <div style="display:flex;align-items:center;gap:12px;">
                                <div style="width:40px;height:40px;border-radius:10px;background:#F8FAFC;border:1.5px solid #E2E8F0;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 1px 2px rgba(0,0,0,0.04);">
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#1E293B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
                                        <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
                                    </svg>
                                </div>
                                <div>
                                    <strong style="font-size:14px;color:var(--admin-text);display:block;">Instagram</strong>
                                    <span style="font-size:11px;color:var(--admin-muted);">Official Instagram Profile</span>
                                </div>
                            </div>
                            <label style="display:inline-flex;align-items:center;gap:7px;cursor:pointer;font-size:12px;font-weight:600;color:var(--admin-text);background:var(--admin-surface);padding:5px 10px;border-radius:6px;border:1px solid var(--admin-border);">
                                <input type="hidden" name="instagram_enabled" value="0">
                                <input type="checkbox" name="instagram_enabled" value="1" data-social-channel="instagram"
                                       <?= ($currentGroupSettings['instagram_enabled'] ?? '1') === '1' ? 'checked' : '' ?>
                                       style="width:14px;height:14px;accent-color:var(--admin-accent);cursor:pointer;flex-shrink:0;">
                                <span class="social-toggle-status" id="status-instagram" style="font-size:11px;display:none;margin-left:4px;"></span>
                                <span>Show in Footer</span>
                            </label>
                        </div>
                        <div style="display:flex;flex-direction:column;gap:5px;">
                            <label style="font-size:12px;font-weight:600;color:var(--admin-text);">Instagram Profile URL</label>
                            <input type="url" name="instagram_url" value="<?= \App\Core\View::e($currentGroupSettings['instagram_url'] ?? '') ?>"
                                   placeholder="https://instagram.com/yourbrand"
                                   style="background:var(--admin-surface);border:1px solid var(--admin-border);color:var(--admin-text);padding:9px 13px;border-radius:8px;font-size:13px;outline:none;width:100%;box-sizing:border-box;">
                            <span style="font-size:11px;color:var(--admin-muted);word-break:break-word;">Direct link opened when visitors click the Instagram icon in the footer.</span>
                        </div>
                    </div>

                    <!-- 3. X (Twitter) -->
                    <div class="social-platform-card">
                        <div class="social-platform-header">
                            <div style="display:flex;align-items:center;gap:12px;">
                                <div style="width:40px;height:40px;border-radius:10px;background:#F8FAFC;border:1.5px solid #E2E8F0;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 1px 2px rgba(0,0,0,0.04);">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="#1E293B" aria-hidden="true">
                                        <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                                    </svg>
                                </div>
                                <div>
                                    <strong style="font-size:14px;color:var(--admin-text);display:block;">X (Twitter)</strong>
                                    <span style="font-size:11px;color:var(--admin-muted);">Official X Broadcasts</span>
                                </div>
                            </div>
                            <label style="display:inline-flex;align-items:center;gap:7px;cursor:pointer;font-size:12px;font-weight:600;color:var(--admin-text);background:var(--admin-surface);padding:5px 10px;border-radius:6px;border:1px solid var(--admin-border);">
                                <input type="hidden" name="x_enabled" value="0">
                                <input type="checkbox" name="x_enabled" value="1" data-social-channel="x"
                                       <?= ($currentGroupSettings['x_enabled'] ?? '1') === '1' ? 'checked' : '' ?>
                                       style="width:14px;height:14px;accent-color:var(--admin-accent);cursor:pointer;flex-shrink:0;">
                                <span class="social-toggle-status" id="status-x" style="font-size:11px;display:none;margin-left:4px;"></span>
                                <span>Show in Footer</span>
                            </label>
                        </div>
                        <div style="display:flex;flex-direction:column;gap:5px;">
                            <label style="font-size:12px;font-weight:600;color:var(--admin-text);">X (Twitter) Profile URL</label>
                            <input type="url" name="x_url" value="<?= \App\Core\View::e($currentGroupSettings['x_url'] ?? '') ?>"
                                   placeholder="https://x.com/yourbrand"
                                   style="background:var(--admin-surface);border:1px solid var(--admin-border);color:var(--admin-text);padding:9px 13px;border-radius:8px;font-size:13px;outline:none;width:100%;box-sizing:border-box;">
                            <span style="font-size:11px;color:var(--admin-muted);word-break:break-word;">Direct link opened when visitors click the X icon in the footer.</span>
                        </div>
                    </div>

                    <!-- 4. YouTube -->
                    <div class="social-platform-card">
                        <div class="social-platform-header">
                            <div style="display:flex;align-items:center;gap:12px;">
                                <div style="width:40px;height:40px;border-radius:10px;background:#F8FAFC;border:1.5px solid #E2E8F0;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 1px 2px rgba(0,0,0,0.04);">
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="#1E293B" aria-hidden="true">
                                        <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                                    </svg>
                                </div>
                                <div>
                                    <strong style="font-size:14px;color:var(--admin-text);display:block;">YouTube</strong>
                                    <span style="font-size:11px;color:var(--admin-muted);">Official Video Channel</span>
                                </div>
                            </div>
                            <label style="display:inline-flex;align-items:center;gap:7px;cursor:pointer;font-size:12px;font-weight:600;color:var(--admin-text);background:var(--admin-surface);padding:5px 10px;border-radius:6px;border:1px solid var(--admin-border);">
                                <input type="hidden" name="youtube_enabled" value="0">
                                <input type="checkbox" name="youtube_enabled" value="1" data-social-channel="youtube"
                                       <?= ($currentGroupSettings['youtube_enabled'] ?? '1') === '1' ? 'checked' : '' ?>
                                       style="width:14px;height:14px;accent-color:var(--admin-accent);cursor:pointer;flex-shrink:0;">
                                <span class="social-toggle-status" id="status-youtube" style="font-size:11px;display:none;margin-left:4px;"></span>
                                <span>Show in Footer</span>
                            </label>
                        </div>
                        <div style="display:flex;flex-direction:column;gap:5px;">
                            <label style="font-size:12px;font-weight:600;color:var(--admin-text);">YouTube Channel URL</label>
                            <input type="url" name="youtube_url" value="<?= \App\Core\View::e($currentGroupSettings['youtube_url'] ?? '') ?>"
                                   placeholder="https://youtube.com/@yourchannel"
                                   style="background:var(--admin-surface);border:1px solid var(--admin-border);color:var(--admin-text);padding:9px 13px;border-radius:8px;font-size:13px;outline:none;width:100%;box-sizing:border-box;">
                            <span style="font-size:11px;color:var(--admin-muted);word-break:break-word;">Direct link opened when visitors click the YouTube icon in the footer.</span>
                        </div>
                    </div>

                    <!-- 5. LinkedIn -->
                    <div class="social-platform-card">
                        <div class="social-platform-header">
                            <div style="display:flex;align-items:center;gap:12px;">
                                <div style="width:40px;height:40px;border-radius:10px;background:#F8FAFC;border:1.5px solid #E2E8F0;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 1px 2px rgba(0,0,0,0.04);">
                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="#1E293B" aria-hidden="true">
                                        <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                                    </svg>
                                </div>
                                <div>
                                    <strong style="font-size:14px;color:var(--admin-text);display:block;">LinkedIn</strong>
                                    <span style="font-size:11px;color:var(--admin-muted);">Official LinkedIn Company Page</span>
                                </div>
                            </div>
                            <label style="display:inline-flex;align-items:center;gap:7px;cursor:pointer;font-size:12px;font-weight:600;color:var(--admin-text);background:var(--admin-surface);padding:5px 10px;border-radius:6px;border:1px solid var(--admin-border);">
                                <input type="hidden" name="linkedin_enabled" value="0">
                                <input type="checkbox" name="linkedin_enabled" value="1" data-social-channel="linkedin"
                                       <?= ($currentGroupSettings['linkedin_enabled'] ?? '1') === '1' ? 'checked' : '' ?>
                                       style="width:14px;height:14px;accent-color:var(--admin-accent);cursor:pointer;flex-shrink:0;">
                                <span class="social-toggle-status" id="status-linkedin" style="font-size:11px;display:none;margin-left:4px;"></span>
                                <span>Show in Footer</span>
                            </label>
                        </div>
                        <div style="display:flex;flex-direction:column;gap:5px;">
                            <label style="font-size:12px;font-weight:600;color:var(--admin-text);">LinkedIn Company URL</label>
                            <input type="url" name="linkedin_url" value="<?= \App\Core\View::e($currentGroupSettings['linkedin_url'] ?? 'https://linkedin.com/company/ubuyee') ?>"
                                   placeholder="https://linkedin.com/company/yourbrand"
                                   style="background:var(--admin-surface);border:1px solid var(--admin-border);color:var(--admin-text);padding:9px 13px;border-radius:8px;font-size:13px;outline:none;width:100%;box-sizing:border-box;">
                            <span style="font-size:11px;color:var(--admin-muted);word-break:break-word;">Direct link opened when visitors click the LinkedIn icon in the footer.</span>
                        </div>
                    </div>

                    <!-- 6. WhatsApp Concierge -->
                    <div class="social-platform-card">
                        <div class="social-platform-header">
                            <div style="display:flex;align-items:center;gap:12px;">
                                <div style="width:40px;height:40px;border-radius:10px;background:#F8FAFC;border:1.5px solid #E2E8F0;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 1px 2px rgba(0,0,0,0.04);">
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="#1E293B" aria-hidden="true">
                                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                                    </svg>
                                </div>
                                <div>
                                    <strong style="font-size:14px;color:var(--admin-text);display:block;">WhatsApp Concierge</strong>
                                    <span style="font-size:11px;color:var(--admin-muted);">Direct Chat &amp; Concierge</span>
                                </div>
                            </div>
                            <label style="display:inline-flex;align-items:center;gap:7px;cursor:pointer;font-size:12px;font-weight:600;color:var(--admin-text);background:var(--admin-surface);padding:5px 10px;border-radius:6px;border:1px solid var(--admin-border);">
                                <input type="hidden" name="whatsapp_enabled" value="0">
                                <input type="checkbox" name="whatsapp_enabled" value="1" data-social-channel="whatsapp"
                                       <?= ($currentGroupSettings['whatsapp_enabled'] ?? '1') === '1' ? 'checked' : '' ?>
                                       style="width:14px;height:14px;accent-color:var(--admin-accent);cursor:pointer;flex-shrink:0;">
                                <span class="social-toggle-status" id="status-whatsapp" style="font-size:11px;display:none;margin-left:4px;"></span>
                                <span>Show in Footer &amp; Chat</span>
                            </label>
                        </div>
                        <div style="display:flex;flex-direction:column;gap:5px;">
                            <label style="font-size:12px;font-weight:600;color:var(--admin-text);">WhatsApp Phone Number</label>
                            <input type="text" name="whatsapp_number" value="<?= \App\Core\View::e($currentGroupSettings['whatsapp_number'] ?? (function_exists('setting') ? setting('whatsapp_number', '+880 1700-000000') : '+880 1700-000000')) ?>"
                                   placeholder="+880 1700-000000"
                                   style="background:var(--admin-surface);border:1px solid var(--admin-border);color:var(--admin-text);padding:9px 13px;border-radius:8px;font-size:13px;outline:none;width:100%;box-sizing:border-box;">
                            <span style="font-size:11px;color:var(--admin-muted);word-break:break-word;">Synced with Customer Support WhatsApp in General Settings. Automatically opens wa.me link.</span>
                        </div>
                        <div class="settings-subgrid-2col">
                            <div style="display:flex;flex-direction:column;gap:5px;">
                                <label style="font-size:12px;font-weight:600;color:var(--admin-text);">Concierge Name</label>
                                <input type="text" name="whatsapp_support_name" value="<?= \App\Core\View::e($currentGroupSettings['whatsapp_support_name'] ?? 'ubuyee Concierge') ?>"
                                       placeholder="ubuyee Concierge"
                                       style="background:var(--admin-surface);border:1px solid var(--admin-border);color:var(--admin-text);padding:9px 13px;border-radius:8px;font-size:13px;outline:none;width:100%;box-sizing:border-box;">
                            </div>
                            <div style="display:flex;flex-direction:column;gap:5px;">
                                <label style="font-size:12px;font-weight:600;color:var(--admin-text);">Default Inquiry Greeting</label>
                                <input type="text" name="whatsapp_default_message" value="<?= \App\Core\View::e($currentGroupSettings['whatsapp_default_message'] ?? 'Hello, I have an inquiry regarding ubuyee') ?>"
                                       placeholder="Hello, I have an inquiry..."
                                       style="background:var(--admin-surface);border:1px solid var(--admin-border);color:var(--admin-text);padding:9px 13px;border-radius:8px;font-size:13px;outline:none;width:100%;box-sizing:border-box;">
                            </div>
                        </div>
                    </div>

                    <!-- 7. TikTok -->
                    <div class="social-platform-card">
                        <div class="social-platform-header">
                            <div style="display:flex;align-items:center;gap:12px;">
                                <div style="width:40px;height:40px;border-radius:10px;background:#F8FAFC;border:1.5px solid #E2E8F0;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 1px 2px rgba(0,0,0,0.04);">
                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="#1E293B" aria-hidden="true">
                                        <path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.97-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.24 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/>
                                    </svg>
                                </div>
                                <div>
                                    <strong style="font-size:14px;color:var(--admin-text);display:block;">TikTok</strong>
                                    <span style="font-size:11px;color:var(--admin-muted);">Official TikTok Account</span>
                                </div>
                            </div>
                            <label style="display:inline-flex;align-items:center;gap:7px;cursor:pointer;font-size:12px;font-weight:600;color:var(--admin-text);background:var(--admin-surface);padding:5px 10px;border-radius:6px;border:1px solid var(--admin-border);">
                                <input type="hidden" name="tiktok_enabled" value="0">
                                <input type="checkbox" name="tiktok_enabled" value="1" data-social-channel="tiktok"
                                       <?= ($currentGroupSettings['tiktok_enabled'] ?? '0') === '1' ? 'checked' : '' ?>
                                       style="width:14px;height:14px;accent-color:var(--admin-accent);cursor:pointer;flex-shrink:0;">
                                <span class="social-toggle-status" id="status-tiktok" style="font-size:11px;display:none;margin-left:4px;"></span>
                                <span>Show in Footer</span>
                            </label>
                        </div>
                        <div style="display:flex;flex-direction:column;gap:5px;">
                            <label style="font-size:12px;font-weight:600;color:var(--admin-text);">TikTok Profile URL</label>
                            <input type="url" name="tiktok_url" value="<?= \App\Core\View::e($currentGroupSettings['tiktok_url'] ?? '') ?>"
                                   placeholder="https://tiktok.com/@yourbrand"
                                   style="background:var(--admin-surface);border:1px solid var(--admin-border);color:var(--admin-text);padding:9px 13px;border-radius:8px;font-size:13px;outline:none;width:100%;box-sizing:border-box;">
                            <span style="font-size:11px;color:var(--admin-muted);word-break:break-word;">Direct link opened when visitors click the TikTok icon in the footer.</span>
                        </div>
                    </div>

                </div>

                <!-- Real-time Instant Social Channel Live Toggle Script -->
                <script>
                (function() {
                    function showSocialToast(message, type) {
                        let toast = document.getElementById("admin-social-live-toast");
                        if (!toast) {
                            toast = document.createElement("div");
                            toast.id = "admin-social-live-toast";
                            toast.style.cssText = "position:fixed;bottom:28px;right:28px;z-index:999999;padding:12px 20px;border-radius:10px;font-size:13px;font-weight:600;display:flex;align-items:center;gap:10px;box-shadow:0 12px 30px rgba(0,0,0,0.18);transition:all 0.3s cubic-bezier(0.16,1,0.3,1);opacity:0;transform:translateY(16px);pointer-events:none;";
                            document.body.appendChild(toast);
                        }

                        if (type === "success") {
                            toast.style.background = "#065F46";
                            toast.style.color = "#ECFDF5";
                            toast.style.border = "1px solid #10B981";
                        } else if (type === "info") {
                            toast.style.background = "#1E293B";
                            toast.style.color = "#F8FAFC";
                            toast.style.border = "1px solid #475569";
                        } else {
                            toast.style.background = "#991B1B";
                            toast.style.color = "#FEF2F2";
                            toast.style.border = "1px solid #EF4444";
                        }

                        toast.innerHTML = (type === "error" ? "✕ " : "✓ ") + message;
                        toast.style.opacity = "1";
                        toast.style.transform = "translateY(0)";

                        clearTimeout(toast._timeout);
                        toast._timeout = setTimeout(function() {
                            toast.style.opacity = "0";
                            toast.style.transform = "translateY(16px)";
                        }, 3500);
                    }

                    document.querySelectorAll("input[data-social-channel]").forEach(function(checkbox) {
                        checkbox.addEventListener("change", function() {
                            const channel = this.getAttribute("data-social-channel");
                            const isChecked = this.checked;
                            const statusEl = document.getElementById("status-" + channel);
                            const csrfToken = document.querySelector("input[name='_csrf_token']") ? document.querySelector("input[name='_csrf_token']").value : "";

                            if (statusEl) {
                                statusEl.style.display = "inline-block";
                                statusEl.textContent = "Saving...";
                                statusEl.style.color = "var(--admin-muted)";
                            }

                            const formData = new FormData();
                            formData.append("channel", channel);
                            formData.append("enabled", isChecked ? "1" : "0");
                            formData.append("_csrf_token", csrfToken);

                            const toggleUrl = "<?= url('/admin/settings/toggle-social') ?>";

                            fetch(toggleUrl, {
                                method: "POST",
                                body: formData,
                                headers: {
                                    "X-Requested-With": "XMLHttpRequest"
                                }
                            })
                            .then(function(res) {
                                if (!res.ok) throw new Error("HTTP " + res.status);
                                return res.json();
                            })
                            .then(function(data) {
                                if (data && data.success) {
                                    if (statusEl) {
                                        statusEl.textContent = isChecked ? "✓ Visible" : "✕ Hidden";
                                        statusEl.style.color = isChecked ? "#10B981" : "#64748B";
                                        statusEl.style.fontWeight = "700";
                                        setTimeout(function() {
                                            statusEl.style.display = "none";
                                        }, 2500);
                                    }
                                    showSocialToast(data.message || "Updated successfully", isChecked ? "success" : "info");
                                    if (typeof initialSettingsSnapshot !== 'undefined' && typeof serializeSettingsState === 'function') {
                                        initialSettingsSnapshot = serializeSettingsState();
                                        if (typeof updateSettingsDirtyBadge === 'function') updateSettingsDirtyBadge();
                                    }
                                } else {
                                    throw new Error((data && data.message) ? data.message : "Failed to update");
                                }
                            })
                            .catch(function(err) {
                                checkbox.checked = !isChecked;
                                if (statusEl) {
                                    statusEl.textContent = "Failed";
                                    statusEl.style.color = "#EF4444";
                                }
                                showSocialToast(err.message || "Error saving setting", "error");
                            });
                        });
                    });
                })();
                </script>
            <?php endif; ?>

            <!-- Save Button Row -->
            <div class="settings-save-row">
                <button type="submit"
                        class="btn-orange-submit">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    <span style="color:#FFFFFF !important;font-weight:700;">Save <?= \App\Core\View::e($groups[$active] ?? 'Settings') ?></span>
                </button>
            </div>
        </form>
    </div>

</div>

<script>
// -------------------------------------------------------------
// Settings Form Unsaved Changes Tracking & Leave/Tab Guard
// -------------------------------------------------------------
var initialSettingsSnapshot = '';
var isSettingsFormSubmitting = false;

function serializeSettingsState() {
    var form = document.getElementById('settingsForm');
    if (!form) return '';
    var elements = form.querySelectorAll('input, select, textarea');
    var state = [];
    elements.forEach(function(el) {
        if (!el.name) return;
        if (el.type === 'submit' || el.type === 'button') return;
        if (el.name === '_csrf_token') return;
        if (el.type === 'checkbox') {
            state.push(el.name + '=' + (el.checked ? '1' : '0'));
        } else if (el.type === 'radio') {
            if (el.checked) state.push(el.name + '=' + el.value);
        } else if (el.type === 'file') {
            state.push(el.name + '=[files:' + (el.files ? el.files.length : 0) + ']');
        } else {
            state.push(el.name + '=' + (el.value || ''));
        }
    });
    return state.join('&');
}

function isSettingsFormDirty() {
    if (isSettingsFormSubmitting) return false;
    var current = serializeSettingsState();
    return initialSettingsSnapshot !== '' && current !== initialSettingsSnapshot;
}

function updateSettingsDirtyBadge() {
    var badge = document.getElementById('top-dirty-status-badge');
    if (!badge) return;
    badge.style.display = isSettingsFormDirty() ? 'inline-flex' : 'none';
}

function handleSettingsLeave(destination) {
    if (!isSettingsFormDirty()) {
        isSettingsFormSubmitting = true;
        window.location.href = destination;
        return;
    }

    var title = 'Unsaved Changes';
    var message = 'You have unsaved changes in your system settings. If you switch tabs or leave this page without saving, your edits will be discarded. Do you want to discard changes?';
    var confirmBtnText = 'Discard Changes';
    var cancelBtnText = 'Keep Editing';

    if (window.AdminConfirm) {
        window.AdminConfirm({
            title: title,
            message: message,
            confirmText: confirmBtnText,
            cancelText: cancelBtnText,
            type: 'warning'
        }).then(function(confirmed) {
            if (confirmed) {
                isSettingsFormSubmitting = true;
                window.location.href = destination;
            }
        });
    } else {
        if (confirm(message)) {
            isSettingsFormSubmitting = true;
            window.location.href = destination;
        }
    }
}
window.handleSettingsLeave = handleSettingsLeave;

// Attach touch & mouse drag scrolling to horizontal tabs
function attachDragScroll(element) {
    if (!element) return;
    let isDown = false;
    let startX = 0;
    let scrollLeft = 0;
    let hasMoved = false;

    // Mouse drag support
    element.addEventListener('mousedown', function(e) {
        isDown = true;
        hasMoved = false;
        startX = e.pageX - element.offsetLeft;
        scrollLeft = element.scrollLeft;
        element.style.cursor = 'grabbing';
    });
    element.addEventListener('mouseleave', function() {
        isDown = false;
        element.style.cursor = 'grab';
    });
    element.addEventListener('mouseup', function() {
        isDown = false;
        element.style.cursor = 'grab';
    });
    element.addEventListener('mousemove', function(e) {
        if (!isDown) return;
        const x = e.pageX - element.offsetLeft;
        const walk = (x - startX) * 1.5;
        if (Math.abs(walk) > 4) {
            hasMoved = true;
        }
        element.scrollLeft = scrollLeft - walk;
    });

    // Touch support for tablets and mobile devices
    let touchStartX = 0;
    let touchScrollLeft = 0;
    let touchMoving = false;

    element.addEventListener('touchstart', function(e) {
        if (e.touches.length !== 1) return;
        hasMoved = false;
        touchStartX = e.touches[0].pageX - element.offsetLeft;
        touchScrollLeft = element.scrollLeft;
        touchMoving = true;
    }, { passive: true });

    element.addEventListener('touchmove', function(e) {
        if (!touchMoving || e.touches.length !== 1) return;
        const x = e.touches[0].pageX - element.offsetLeft;
        const walk = (x - touchStartX) * 1.2;
        if (Math.abs(walk) > 5) {
            hasMoved = true;
        }
        element.scrollLeft = touchScrollLeft - walk;
    }, { passive: true });

    element.addEventListener('touchend', function() {
        touchMoving = false;
    }, { passive: true });

    // Block accidental tab navigation click when swiping/dragging
    element.addEventListener('click', function(e) {
        if (hasMoved) {
            e.preventDefault();
            e.stopPropagation();
            hasMoved = false;
            return false;
        }
    }, true);
}

document.addEventListener('DOMContentLoaded', function() {
    var tabNav = document.getElementById('settingsTabNav');
    attachDragScroll(tabNav);

    // Automatically scroll the active tab into view on mobile/tablet view
    try {
        var activeTab = document.querySelector('.settings-tab-link.active');
        if (activeTab && activeTab.scrollIntoView) {
            activeTab.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
        }
    } catch(e) {}

    setTimeout(function() {
        initialSettingsSnapshot = serializeSettingsState();
        updateSettingsDirtyBadge();
    }, 100);

    document.addEventListener('input', function(e) {
        if (e.target && e.target.closest('#settingsForm')) {
            updateSettingsDirtyBadge();
        }
    });
    document.addEventListener('change', function(e) {
        if (e.target && e.target.closest('#settingsForm')) {
            updateSettingsDirtyBadge();
        }
    });

    var sForm = document.getElementById('settingsForm');
    if (sForm) {
        sForm.addEventListener('submit', function() {
            isSettingsFormSubmitting = true;
        });
    }

    // Intercept clicks on tab links and any navigation links on the page
    document.addEventListener('click', function(e) {
        if (isSettingsFormSubmitting) return;

        var link = e.target.closest('a');
        if (!link) return;

        var href = link.getAttribute('href');
        if (!href || href === '#' || href.startsWith('javascript:')) return;
        if (link.target === '_blank') return;

        if (isSettingsFormDirty()) {
            e.preventDefault();
            e.stopPropagation();
            handleSettingsLeave(link.href);
        }
    }, true);

    try {
        history.pushState({ page: 'settings_form' }, '', location.href);
        window.addEventListener('popstate', function() {
            if (isSettingsFormDirty() && !isSettingsFormSubmitting) {
                history.pushState({ page: 'settings_form' }, '', location.href);
                handleSettingsLeave(window.location.href);
            }
        });
    } catch(err) {}

    window.addEventListener('beforeunload', function(e) {
        if (isSettingsFormDirty() && !isSettingsFormSubmitting) {
            e.preventDefault();
            e.returnValue = '';
            return '';
        }
    });
});
</script>
