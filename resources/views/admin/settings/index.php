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
    'email'    => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>',
    'social'   => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>',
    'seo'      => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>',
];

// Helper to output a standard input field
if (!function_exists('settingsField')) {
    function settingsField(string $label, string $type, string $name, string $value, string $hint = '', bool $required = false, bool $readonly = false): void {
        $req   = $required ? ' required' : '';
        $ro    = $readonly ? ' readonly' : '';
        $style = $readonly
            ? 'background:#F8FAFC;color:#94A3B8;cursor:not-allowed;'
            : 'background:var(--admin-bg);';
        echo '<div style="display:flex;flex-direction:column;gap:5px;">';
        echo '<label style="font-size:12px;font-weight:600;color:var(--admin-text);">' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . ($required ? ' <span style="color:#EF4444;">*</span>' : '') . '</label>';
        echo '<input type="' . $type . '" name="' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '" value="' . htmlspecialchars($value, ENT_QUOTES, 'UTF-8') . '"' . $req . $ro . ' style="' . $style . 'border:1px solid var(--admin-border);color:var(--admin-text);padding:9px 13px;border-radius:8px;font-size:13px;outline:none;width:100%;box-sizing:border-box;">';
        if ($hint) echo '<span style="font-size:11px;color:var(--admin-muted);">' . htmlspecialchars($hint, ENT_QUOTES, 'UTF-8') . '</span>';
        echo '</div>';
    }
}
?>

<div style="max-width:1440px;margin:0 auto;display:flex;flex-direction:column;gap:24px;">

    <!-- Header -->
    <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:16px;">
        <div>
            <h1 style="font-size:22px;font-weight:700;color:var(--admin-text);letter-spacing:-0.02em;margin:0 0 4px;">System Settings</h1>
            <p style="font-size:13px;color:var(--admin-muted);margin:0;">
                Store identity, catalog policies, payment gateways, delivery pricing, and SEO directives.
            </p>
        </div>
        <div style="display:flex;gap:10px;align-items:center;">
            <a href="/" target="_blank" rel="noopener"
               style="display:inline-flex;align-items:center;gap:6px;padding:8px 14px;border:1px solid var(--admin-border);border-radius:8px;font-size:13px;font-weight:500;color:var(--admin-text);text-decoration:none;background:var(--admin-surface);">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                View Storefront
            </a>
        </div>
    </div>

    <!-- Flash Messages -->
    <?php if (!empty($flashSuccess)): ?>
        <div style="background:#D1FAE5;border:1px solid #A7F3D0;color:#065F46;padding:13px 16px;border-radius:10px;font-size:13px;display:flex;align-items:center;gap:10px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
            <?= \App\Core\View::e($flashSuccess) ?>
        </div>
    <?php endif; ?>
    <?php if (!empty($flashError)): ?>
        <div style="background:#FEE2E2;border:1px solid #FECACA;color:#991B1B;padding:13px 16px;border-radius:10px;font-size:13px;display:flex;align-items:center;gap:10px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <?= \App\Core\View::e($flashError) ?>
        </div>
    <?php endif; ?>

    <!-- Tab Navigation -->
    <div style="background:var(--admin-surface);border:1px solid var(--admin-border);border-radius:10px;padding:6px;display:flex;gap:4px;flex-wrap:wrap;">
        <?php foreach ($groups as $grpKey => $grpLabel):
            $isCurrent = ($active === $grpKey);
        ?>
            <a href="/admin/settings?tab=<?= urlencode($grpKey) ?>"
               style="display:inline-flex;align-items:center;gap:7px;padding:8px 14px;border-radius:7px;font-size:13px;font-weight:600;text-decoration:none;white-space:nowrap;transition:all 0.15s;
                      background:<?= $isCurrent ? 'var(--admin-accent)' : 'transparent' ?>;
                      color:<?= $isCurrent ? '#fff' : 'var(--admin-muted)' ?>;">
                <?= $groupIcons[$grpKey] ?? '⚙️' ?>
                <?= \App\Core\View::e($grpLabel) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Form Card -->
    <div style="background:var(--admin-surface);border:1px solid var(--admin-border);border-radius:12px;padding:28px;">
        <form method="POST" action="/admin/settings" enctype="multipart/form-data" style="display:flex;flex-direction:column;gap:24px;">
            <?= csrf_field() ?>
            <input type="hidden" name="group" value="<?= \App\Core\View::e($active) ?>">

            <!-- ── GENERAL ── -->
            <?php if ($active === 'general'): ?>
                <div style="border-bottom:1px solid var(--admin-border);padding-bottom:14px;margin-bottom:4px;">
                    <h2 style="font-size:15px;font-weight:600;color:var(--admin-text);margin:0 0 3px;">Store Identity &amp; Branding</h2>
                    <p style="font-size:12px;color:var(--admin-muted);margin:0;">Company name, contact info, logo, and favicon.</p>
                </div>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:18px;">
                    <?php settingsField('Store Name', 'text', 'store_name', $currentGroupSettings['store_name'] ?? '', 'Appears on navbar, invoices, and title tags.', true); ?>
                    <?php settingsField('Customer Support Email', 'email', 'store_email', $currentGroupSettings['store_email'] ?? '', 'Shown in footer and order support channels.', true); ?>
                    <?php settingsField('Customer Support Phone', 'text', 'store_phone', $currentGroupSettings['store_phone'] ?? '', 'Displayed in top header and order tracking.'); ?>
                    <?php settingsField('Corporate Address', 'text', 'store_address', $currentGroupSettings['store_address'] ?? '', 'Appears on invoices and structured data.'); ?>

                    <div style="display:flex;flex-direction:column;gap:5px;">
                        <label style="font-size:12px;font-weight:600;color:var(--admin-text);">Store Logo</label>
                        <input type="text" name="site_logo" value="<?= \App\Core\View::e($currentGroupSettings['site_logo'] ?? '') ?>" placeholder="/assets/images/logo.png"
                               style="background:var(--admin-bg);border:1px solid var(--admin-border);color:var(--admin-text);padding:9px 13px;border-radius:8px;font-size:13px;outline:none;width:100%;box-sizing:border-box;margin-bottom:6px;">
                        <input type="file" name="site_logo_file" accept="image/*" style="font-size:12px;color:var(--admin-muted);">
                    </div>
                    <div style="display:flex;flex-direction:column;gap:5px;">
                        <label style="font-size:12px;font-weight:600;color:var(--admin-text);">Favicon</label>
                        <input type="text" name="site_favicon" value="<?= \App\Core\View::e($currentGroupSettings['site_favicon'] ?? '') ?>" placeholder="/assets/images/favicon.ico"
                               style="background:var(--admin-bg);border:1px solid var(--admin-border);color:var(--admin-text);padding:9px 13px;border-radius:8px;font-size:13px;outline:none;width:100%;box-sizing:border-box;margin-bottom:6px;">
                        <input type="file" name="site_favicon_file" accept="image/*,.ico" style="font-size:12px;color:var(--admin-muted);">
                    </div>
                </div>

            <!-- ── COMMERCE ── -->
            <?php elseif ($active === 'commerce'): ?>
                <div style="border-bottom:1px solid var(--admin-border);padding-bottom:14px;margin-bottom:4px;">
                    <h2 style="font-size:15px;font-weight:600;color:var(--admin-text);margin:0 0 3px;">Commerce &amp; Catalog Policies</h2>
                    <p style="font-size:12px;color:var(--admin-muted);margin:0;">Currency, taxation, stock thresholds, and package limits.</p>
                </div>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:18px;">
                    <?php settingsField('Currency Code', 'text', 'currency_code', $currentGroupSettings['currency_code'] ?? 'BDT', 'Default: BDT', true); ?>
                    <?php settingsField('Currency Symbol', 'text', 'currency_symbol', $currentGroupSettings['currency_symbol'] ?? '৳', 'Default: ৳ (Bangladeshi Taka)', true); ?>
                    <?php settingsField('Tax Rate (%)', 'number', 'tax_rate', $currentGroupSettings['tax_rate'] ?? '0.00', '0.00% if product prices are tax-inclusive.'); ?>
                    <?php settingsField('Minimum Order (৳)', 'number', 'min_order_amount', $currentGroupSettings['min_order_amount'] ?? '0.00', 'Cart total threshold required to checkout.'); ?>
                    <?php settingsField('Product Cap', 'number', 'product_limit', $currentGroupSettings['product_limit'] ?? '50', 'Fixed at 50 active products per commercial contract.', false, true); ?>
                    <?php settingsField('Low Stock Warning Level', 'number', 'default_stock_threshold', $currentGroupSettings['default_stock_threshold'] ?? '5', 'Triggers low-stock inventory alerts.'); ?>
                </div>
                <div>
                    <label style="display:flex;align-items:center;gap:10px;cursor:pointer;font-size:13px;color:var(--admin-text);">
                        <input type="checkbox" name="prevent_out_of_stock_orders" value="1"
                               <?= ($currentGroupSettings['prevent_out_of_stock_orders'] ?? '1') === '1' ? 'checked' : '' ?>
                               style="width:15px;height:15px;accent-color:var(--admin-accent);">
                        <span><strong>Prevent Out-of-Stock Purchases</strong> — Disallow checkout when inventory reaches 0.</span>
                    </label>
                </div>

            <!-- ── PAYMENT ── -->
            <?php elseif ($active === 'payment'): ?>
                <div style="border-bottom:1px solid var(--admin-border);padding-bottom:14px;margin-bottom:4px;">
                    <h2 style="font-size:15px;font-weight:600;color:var(--admin-text);margin:0 0 3px;">Payment Gateways &amp; Processing</h2>
                    <p style="font-size:12px;color:var(--admin-muted);margin:0;">Configure ZiniPay credentials and Cash on Delivery rules.</p>
                </div>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:18px;">
                    <?php settingsField('ZiniPay API Key', 'text', 'zinipay_api_key', $currentGroupSettings['zinipay_api_key'] ?? '', 'Provided in your ZiniPay Merchant Portal.'); ?>
                    <?php settingsField('ZiniPay Webhook Secret', 'text', 'zinipay_webhook_secret', $currentGroupSettings['zinipay_webhook_secret'] ?? '', 'Used for SHA-256 HMAC webhook verification.'); ?>
                </div>
                <div style="display:flex;flex-direction:column;gap:12px;">
                    <label style="display:flex;align-items:center;gap:10px;cursor:pointer;font-size:13px;color:var(--admin-text);">
                        <input type="checkbox" name="zinipay_sandbox" value="1"
                               <?= ($currentGroupSettings['zinipay_sandbox'] ?? '1') === '1' ? 'checked' : '' ?>
                               style="width:15px;height:15px;accent-color:var(--admin-accent);">
                        <span><strong>ZiniPay Sandbox (Test Mode)</strong> — Use test gateway URLs and dummy accounts.</span>
                    </label>
                    <label style="display:flex;align-items:center;gap:10px;cursor:pointer;font-size:13px;color:var(--admin-text);">
                        <input type="checkbox" name="cod_enabled" value="1"
                               <?= ($currentGroupSettings['cod_enabled'] ?? '1') === '1' ? 'checked' : '' ?>
                               style="width:15px;height:15px;accent-color:var(--admin-accent);">
                        <span><strong>Enable Cash on Delivery (COD)</strong> — Allow customers to pay at doorstep.</span>
                    </label>
                </div>

            <!-- ── SHIPPING ── -->
            <?php elseif ($active === 'shipping'): ?>
                <div style="border-bottom:1px solid var(--admin-border);padding-bottom:14px;margin-bottom:4px;">
                    <h2 style="font-size:15px;font-weight:600;color:var(--admin-text);margin:0 0 3px;">Shipping &amp; Delivery Logistics</h2>
                    <p style="font-size:12px;color:var(--admin-muted);margin:0;">Delivery fees for Inside / Outside Dhaka and lead times.</p>
                </div>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:18px;">
                    <?php settingsField('Inside Dhaka Rate (৳)', 'number', 'delivery_inside_dhaka', $currentGroupSettings['delivery_inside_dhaka'] ?? '60.00', 'Standard: ৳60.00', true); ?>
                    <?php settingsField('Outside Dhaka Rate (৳)', 'number', 'delivery_outside_dhaka', $currentGroupSettings['delivery_outside_dhaka'] ?? '120.00', 'Standard: ৳120.00', true); ?>
                    <?php settingsField('Free Shipping Threshold (৳)', 'number', 'free_shipping_threshold', $currentGroupSettings['free_shipping_threshold'] ?? '50000.00', 'Orders above this get ৳0 delivery.'); ?>
                    <?php settingsField('Est. Delivery – Inside Dhaka', 'text', 'estimated_delivery_inside', $currentGroupSettings['estimated_delivery_inside'] ?? '24 - 48 Hours'); ?>
                    <?php settingsField('Est. Delivery – Outside Dhaka', 'text', 'estimated_delivery_outside', $currentGroupSettings['estimated_delivery_outside'] ?? '3 - 5 Business Days'); ?>
                </div>

            <!-- ── EMAIL ── -->
            <?php elseif ($active === 'email'): ?>
                <div style="border-bottom:1px solid var(--admin-border);padding-bottom:14px;margin-bottom:4px;">
                    <h2 style="font-size:15px;font-weight:600;color:var(--admin-text);margin:0 0 3px;">Email Notifications &amp; SMTP</h2>
                    <p style="font-size:12px;color:var(--admin-muted);margin:0;">Configure outgoing transactional mail and admin alerts.</p>
                </div>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:18px;">
                    <?php settingsField('From Display Name', 'text', 'email_sender_name', $currentGroupSettings['email_sender_name'] ?? '', '', true); ?>
                    <?php settingsField('From Email Address', 'email', 'email_sender_address', $currentGroupSettings['email_sender_address'] ?? '', '', true); ?>
                    <?php settingsField('Admin Alert Recipient', 'email', 'order_notification_email', $currentGroupSettings['order_notification_email'] ?? '', 'Receives new order and low-stock alerts.'); ?>
                    <?php settingsField('SMTP Host', 'text', 'smtp_host', $currentGroupSettings['smtp_host'] ?? '', 'e.g. smtp.mailtrap.io'); ?>
                    <?php settingsField('SMTP Port', 'text', 'smtp_port', $currentGroupSettings['smtp_port'] ?? '587'); ?>
                    <div style="display:flex;flex-direction:column;gap:5px;">
                        <label style="font-size:12px;font-weight:600;color:var(--admin-text);">Encryption</label>
                        <select name="smtp_encryption"
                                style="background:var(--admin-bg);border:1px solid var(--admin-border);color:var(--admin-text);padding:9px 13px;border-radius:8px;font-size:13px;outline:none;">
                            <option value="tls" <?= ($currentGroupSettings['smtp_encryption'] ?? '') === 'tls' ? 'selected' : '' ?>>TLS (Port 587)</option>
                            <option value="ssl" <?= ($currentGroupSettings['smtp_encryption'] ?? '') === 'ssl' ? 'selected' : '' ?>>SSL (Port 465)</option>
                            <option value="none" <?= ($currentGroupSettings['smtp_encryption'] ?? '') === 'none' ? 'selected' : '' ?>>None</option>
                        </select>
                    </div>
                    <?php settingsField('SMTP Username', 'text', 'smtp_username', $currentGroupSettings['smtp_username'] ?? ''); ?>
                    <div style="display:flex;flex-direction:column;gap:5px;">
                        <label style="font-size:12px;font-weight:600;color:var(--admin-text);">SMTP Password</label>
                        <input type="password" name="smtp_password" placeholder="••••••••"
                               style="background:var(--admin-bg);border:1px solid var(--admin-border);color:var(--admin-text);padding:9px 13px;border-radius:8px;font-size:13px;outline:none;width:100%;box-sizing:border-box;">
                        <span style="font-size:11px;color:var(--admin-muted);">Leave empty to keep existing password.</span>
                    </div>
                </div>

            <!-- ── SOCIAL ── -->
            <?php elseif ($active === 'social'): ?>
                <div style="border-bottom:1px solid var(--admin-border);padding-bottom:14px;margin-bottom:4px;">
                    <h2 style="font-size:15px;font-weight:600;color:var(--admin-text);margin:0 0 3px;">Social Channels &amp; WhatsApp Concierge</h2>
                    <p style="font-size:12px;color:var(--admin-muted);margin:0;">Chat widget configuration and social profile links.</p>
                </div>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:18px;">
                    <?php settingsField('WhatsApp Number', 'text', 'whatsapp_number', $currentGroupSettings['whatsapp_number'] ?? '+880 1700-000000', 'With country code (e.g. +880 1700-000000).', true); ?>
                    <?php settingsField('Concierge Display Name', 'text', 'whatsapp_support_name', $currentGroupSettings['whatsapp_support_name'] ?? 'Nexora Concierge'); ?>
                    <div style="display:flex;flex-direction:column;gap:5px;grid-column:1/-1;">
                        <label style="font-size:12px;font-weight:600;color:var(--admin-text);">Default Inquiry Message</label>
                        <input type="text" name="whatsapp_default_message" value="<?= \App\Core\View::e($currentGroupSettings['whatsapp_default_message'] ?? 'Hello, I have an inquiry regarding Nexora') ?>"
                               style="background:var(--admin-bg);border:1px solid var(--admin-border);color:var(--admin-text);padding:9px 13px;border-radius:8px;font-size:13px;outline:none;width:100%;box-sizing:border-box;">
                        <span style="font-size:11px;color:var(--admin-muted);">Prefilled greeting when customer clicks the floating WhatsApp widget.</span>
                    </div>
                    <?php settingsField('Facebook Page URL', 'url', 'facebook_url', $currentGroupSettings['facebook_url'] ?? ''); ?>
                    <?php settingsField('Instagram Profile URL', 'url', 'instagram_url', $currentGroupSettings['instagram_url'] ?? ''); ?>
                </div>
                <div>
                    <label style="display:flex;align-items:center;gap:10px;cursor:pointer;font-size:13px;color:var(--admin-text);">
                        <input type="checkbox" name="whatsapp_enabled" value="1"
                               <?= ($currentGroupSettings['whatsapp_enabled'] ?? '1') === '1' ? 'checked' : '' ?>
                               style="width:15px;height:15px;accent-color:var(--admin-accent);">
                        <span><strong>Enable Floating WhatsApp Widget</strong> — Shows chat button on storefront pages.</span>
                    </label>
                </div>

            <!-- ── SEO ── -->
            <?php elseif ($active === 'seo'): ?>
                <div style="border-bottom:1px solid var(--admin-border);padding-bottom:14px;margin-bottom:4px;">
                    <h2 style="font-size:15px;font-weight:600;color:var(--admin-text);margin:0 0 3px;">Search Engine Optimization &amp; Analytics</h2>
                    <p style="font-size:12px;color:var(--admin-muted);margin:0;">Default metadata, verification tokens, and analytics tracking.</p>
                </div>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:18px;">
                    <div style="display:flex;flex-direction:column;gap:5px;grid-column:1/-1;">
                        <label style="font-size:12px;font-weight:600;color:var(--admin-text);">Global Site Title <span style="color:#EF4444;">*</span></label>
                        <input type="text" name="site_title" value="<?= \App\Core\View::e($currentGroupSettings['site_title'] ?? '') ?>" required
                               style="background:var(--admin-bg);border:1px solid var(--admin-border);color:var(--admin-text);padding:9px 13px;border-radius:8px;font-size:13px;outline:none;width:100%;box-sizing:border-box;">
                        <span style="font-size:11px;color:var(--admin-muted);">Fallback title for storefront header and Open Graph tags.</span>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:5px;grid-column:1/-1;">
                        <label style="font-size:12px;font-weight:600;color:var(--admin-text);">Global Meta Description <span style="color:#EF4444;">*</span></label>
                        <textarea name="meta_description" rows="3" required
                                  style="background:var(--admin-bg);border:1px solid var(--admin-border);color:var(--admin-text);padding:9px 13px;border-radius:8px;font-size:13px;outline:none;resize:vertical;width:100%;box-sizing:border-box;"><?= \App\Core\View::e($currentGroupSettings['meta_description'] ?? '') ?></textarea>
                        <span style="font-size:11px;color:var(--admin-muted);">Recommended: 140–160 characters for optimal SERP display.</span>
                    </div>
                    <?php settingsField('Google Analytics 4 Measurement ID', 'text', 'analytics_id', $currentGroupSettings['analytics_id'] ?? 'G-PREMIUMTECH', ''); ?>
                    <?php settingsField('Search Console Verification Token', 'text', 'google_verification_code', $currentGroupSettings['google_verification_code'] ?? ''); ?>
                    <?php settingsField('Canonical Base URL', 'url', 'canonical_base_url', $currentGroupSettings['canonical_base_url'] ?? '', 'e.g. https://techstore.com.bd'); ?>
                    <?php settingsField('Default OG Share Image', 'text', 'og_default_image', $currentGroupSettings['og_default_image'] ?? '', '/assets/images/og-default.jpg'); ?>
                    <div style="display:flex;flex-direction:column;gap:5px;">
                        <label style="font-size:12px;font-weight:600;color:var(--admin-text);">Robots Indexing</label>
                        <select name="robots_indexing"
                                style="background:var(--admin-bg);border:1px solid var(--admin-border);color:var(--admin-text);padding:9px 13px;border-radius:8px;font-size:13px;outline:none;">
                            <option value="index, follow"   <?= ($currentGroupSettings['robots_indexing'] ?? '') === 'index, follow'   ? 'selected' : '' ?>>index, follow (Allow Search Engines)</option>
                            <option value="noindex, nofollow" <?= ($currentGroupSettings['robots_indexing'] ?? '') === 'noindex, nofollow' ? 'selected' : '' ?>>noindex, nofollow (Staging / Disallow)</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label style="display:flex;align-items:center;gap:10px;cursor:pointer;font-size:13px;color:var(--admin-text);">
                        <input type="checkbox" name="analytics_enabled" value="1"
                               <?= ($currentGroupSettings['analytics_enabled'] ?? '1') === '1' ? 'checked' : '' ?>
                               style="width:15px;height:15px;accent-color:var(--admin-accent);">
                        <span><strong>Enable Google Analytics 4 Script</strong> — Injects GA4 gtag snippet on storefront.</span>
                    </label>
                </div>
            <?php endif; ?>

            <!-- Save Button -->
            <div style="display:flex;justify-content:flex-end;border-top:1px solid var(--admin-border);padding-top:20px;margin-top:4px;">
                <button type="submit"
                        style="background:var(--admin-accent);color:#fff;border:none;padding:10px 24px;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:7px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    Save <?= \App\Core\View::e($groups[$active] ?? 'Settings') ?>
                </button>
            </div>
        </form>
    </div>

</div>
