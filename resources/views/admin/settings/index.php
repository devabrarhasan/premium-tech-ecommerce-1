<?php
/**
 * Admin Settings Management View
 * Phase 15 — Step 44 (PRD Section 101, 151 & Worklog Step 44)
 */

$active = $activeTab ?? 'general';
$currentGroupSettings = $settings[$active] ?? [];

$groupIcons = [
    'general' => '🏢',
    'commerce' => '🛍️',
    'payment' => '💳',
    'shipping' => '🚚',
    'email' => '✉️',
    'social' => '💬',
    'seo' => '🔍',
];
?>

<div style="max-width: 1440px; margin: 0 auto; display: flex; flex-direction: column; gap: 24px;">

    <!-- Top Header -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px;">
        <div>
            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                <h1 style="font-size: 24px; font-weight: 700; color: #FFFFFF; letter-spacing: -0.02em;">
                    System Settings
                </h1>
                <span style="font-size: 11px; background: rgba(37, 99, 235, 0.15); color: #60A5FA; border: 1px solid rgba(37, 99, 235, 0.3); padding: 2px 8px; border-radius: 9999px; font-weight: 600;">
                    LIVE CONFIGURATION
                </span>
            </div>
            <p style="font-size: 13px; color: var(--admin-muted);">
                Centralized management for store identity, catalog policies, payment gateways, delivery pricing, and SEO directives.
            </p>
        </div>
        <div style="display: flex; gap: 10px; align-items: center;">
            <a href="/" target="_blank" rel="noopener" style="background: rgba(255, 255, 255, 0.06); border: 1px solid var(--admin-border); color: #E6EDF3; padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 500; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; transition: background 0.15s;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                View Storefront
            </a>
            <a href="/admin/dashboard" style="background: var(--admin-surface); border: 1px solid var(--admin-border); color: #E6EDF3; padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 500; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                Dashboard
            </a>
        </div>
    </div>

    <!-- Flash Alert Messages -->
    <?php if (!empty($flashSuccess)): ?>
        <div style="background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.3); color: #34D399; padding: 14px 18px; border-radius: 10px; font-size: 13px; display: flex; align-items: center; gap: 10px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
            <span><?= \App\Core\View::e($flashSuccess) ?></span>
        </div>
    <?php endif; ?>

    <?php if (!empty($flashError)): ?>
        <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); color: #F87171; padding: 14px 18px; border-radius: 10px; font-size: 13px; display: flex; align-items: center; gap: 10px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
            <span><?= \App\Core\View::e($flashError) ?></span>
        </div>
    <?php endif; ?>

    <!-- 7-Tab Navigation Bar (PRD Section 101) -->
    <div style="display: flex; gap: 4px; border-bottom: 1px solid var(--admin-border); overflow-x: auto; padding-bottom: 2px;">
        <?php foreach ($groups as $grpKey => $grpLabel):
            $isCurrent = ($active === $grpKey);
        ?>
            <a href="/admin/settings?tab=<?= urlencode($grpKey) ?>" style="padding: 12px 18px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; border-radius: 8px 8px 0 0; white-space: nowrap; border-bottom: 2px solid <?= $isCurrent ? 'var(--admin-accent)' : 'transparent' ?>; color: <?= $isCurrent ? '#FFFFFF' : 'var(--admin-muted)' ?>; background: <?= $isCurrent ? 'rgba(37, 99, 235, 0.08)' : 'transparent' ?>; transition: all 0.15s;">
                <span><?= $groupIcons[$grpKey] ?? '⚙️' ?></span>
                <?= \App\Core\View::e($grpLabel) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Active Settings Group Form Container -->
    <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 28px;">
        <form method="POST" action="/admin/settings" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 24px;">
            <?= csrf_field() ?>
            <input type="hidden" name="group" value="<?= \App\Core\View::e($active) ?>">

            <!-- TAB 1: GENERAL SETTINGS -->
            <?php if ($active === 'general'): ?>
                <div style="border-bottom: 1px solid var(--admin-border); padding-bottom: 16px; margin-bottom: 8px;">
                    <h2 style="font-size: 16px; font-weight: 600; color: #FFFFFF;">Store Identity &amp; Branding</h2>
                    <p style="font-size: 12px; color: var(--admin-muted); margin-top: 2px;">Company name, contact coordinates, logo, and favicon.</p>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 20px;">
                    <!-- Store Name -->
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #E6EDF3;">Store Name *</label>
                        <input type="text" name="store_name" value="<?= \App\Core\View::e($currentGroupSettings['store_name'] ?? '') ?>" required style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 10px 14px; border-radius: 8px; font-size: 13px; outline: none;">
                        <span style="font-size: 11px; color: var(--admin-muted);">Appears on navbar, invoices, and title tags.</span>
                    </div>

                    <!-- Store Email -->
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #E6EDF3;">Customer Support Email *</label>
                        <input type="email" name="store_email" value="<?= \App\Core\View::e($currentGroupSettings['store_email'] ?? '') ?>" required style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 10px 14px; border-radius: 8px; font-size: 13px; outline: none;">
                        <span style="font-size: 11px; color: var(--admin-muted);">Publicly shown in footer and order support channels.</span>
                    </div>

                    <!-- Store Phone -->
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #E6EDF3;">Customer Support Phone</label>
                        <input type="text" name="store_phone" value="<?= \App\Core\View::e($currentGroupSettings['store_phone'] ?? '') ?>" style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 10px 14px; border-radius: 8px; font-size: 13px; outline: none;">
                        <span style="font-size: 11px; color: var(--admin-muted);">Displayed on top header and order tracking.</span>
                    </div>

                    <!-- Store Address -->
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #E6EDF3;">Store Corporate Address</label>
                        <input type="text" name="store_address" value="<?= \App\Core\View::e($currentGroupSettings['store_address'] ?? '') ?>" style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 10px 14px; border-radius: 8px; font-size: 13px; outline: none;">
                        <span style="font-size: 11px; color: var(--admin-muted);">Appears on invoices and structured organization data.</span>
                    </div>

                    <!-- Site Logo -->
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #E6EDF3;">Store Logo URL or File</label>
                        <input type="text" name="site_logo" value="<?= \App\Core\View::e($currentGroupSettings['site_logo'] ?? '') ?>" placeholder="/assets/images/logo.png" style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 10px 14px; border-radius: 8px; font-size: 13px; outline: none;">
                        <input type="file" name="site_logo_file" accept="image/*" style="font-size: 12px; color: var(--admin-muted); margin-top: 4px;">
                    </div>

                    <!-- Site Favicon -->
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #E6EDF3;">Favicon URL or File</label>
                        <input type="text" name="site_favicon" value="<?= \App\Core\View::e($currentGroupSettings['site_favicon'] ?? '') ?>" placeholder="/assets/images/favicon.ico" style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 10px 14px; border-radius: 8px; font-size: 13px; outline: none;">
                        <input type="file" name="site_favicon_file" accept="image/*,.ico" style="font-size: 12px; color: var(--admin-muted); margin-top: 4px;">
                    </div>
                </div>

            <!-- TAB 2: COMMERCE SETTINGS -->
            <?php elseif ($active === 'commerce'): ?>
                <div style="border-bottom: 1px solid var(--admin-border); padding-bottom: 16px; margin-bottom: 8px;">
                    <h2 style="font-size: 16px; font-weight: 600; color: #FFFFFF;">Commerce &amp; Catalog Policies</h2>
                    <p style="font-size: 12px; color: var(--admin-muted); margin-top: 2px;">Currency representation, taxation, stock thresholds, and package limits.</p>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 20px;">
                    <!-- Currency Code -->
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #E6EDF3;">Currency Code</label>
                        <input type="text" name="currency_code" value="<?= \App\Core\View::e($currentGroupSettings['currency_code'] ?? 'BDT') ?>" required style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 10px 14px; border-radius: 8px; font-size: 13px; outline: none;">
                        <span style="font-size: 11px; color: var(--admin-muted);">Default: BDT</span>
                    </div>

                    <!-- Currency Symbol -->
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #E6EDF3;">Currency Symbol</label>
                        <input type="text" name="currency_symbol" value="<?= \App\Core\View::e($currentGroupSettings['currency_symbol'] ?? '৳') ?>" required style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 10px 14px; border-radius: 8px; font-size: 13px; outline: none;">
                        <span style="font-size: 11px; color: var(--admin-muted);">Default: ৳ (Bangladeshi Taka)</span>
                    </div>

                    <!-- Tax Rate -->
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #E6EDF3;">Tax Rate (%)</label>
                        <input type="number" step="0.01" name="tax_rate" value="<?= \App\Core\View::e($currentGroupSettings['tax_rate'] ?? '0.00') ?>" style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 10px 14px; border-radius: 8px; font-size: 13px; outline: none;">
                        <span style="font-size: 11px; color: var(--admin-muted);">0.00% if product prices are tax-inclusive.</span>
                    </div>

                    <!-- Minimum Order Amount -->
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #E6EDF3;">Minimum Order Amount (৳)</label>
                        <input type="number" step="0.01" name="min_order_amount" value="<?= \App\Core\View::e($currentGroupSettings['min_order_amount'] ?? '0.00') ?>" style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 10px 14px; border-radius: 8px; font-size: 13px; outline: none;">
                        <span style="font-size: 11px; color: var(--admin-muted);">Cart total threshold required to checkout.</span>
                    </div>

                    <!-- Commercial Product Limit -->
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #E6EDF3;">Commercial Product Cap ($299 Package)</label>
                        <input type="number" name="product_limit" value="<?= \App\Core\View::e($currentGroupSettings['product_limit'] ?? '50') ?>" readonly style="background: rgba(255, 255, 255, 0.03); border: 1px solid var(--admin-border); color: #9CA3AF; padding: 10px 14px; border-radius: 8px; font-size: 13px; outline: none; cursor: not-allowed;">
                        <span style="font-size: 11px; color: #60A5FA;">Fixed at 50 active products according to commercial package contract.</span>
                    </div>

                    <!-- Default Low Stock Threshold -->
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #E6EDF3;">Default Low Stock Warning Level</label>
                        <input type="number" name="default_stock_threshold" value="<?= \App\Core\View::e($currentGroupSettings['default_stock_threshold'] ?? '5') ?>" min="1" max="100" style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 10px 14px; border-radius: 8px; font-size: 13px; outline: none;">
                        <span style="font-size: 11px; color: var(--admin-muted);">Triggers admin low-stock inventory alerts.</span>
                    </div>
                </div>

                <!-- Toggles -->
                <div style="margin-top: 10px;">
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; color: #E6EDF3; font-size: 13px;">
                        <input type="checkbox" name="prevent_out_of_stock_orders" value="1" <?= ($currentGroupSettings['prevent_out_of_stock_orders'] ?? '1') === '1' ? 'checked' : '' ?> style="width: 16px; height: 16px; accent-color: var(--admin-accent);">
                        <span><strong>Prevent Out of Stock Purchases:</strong> Disallow customers from checking out items when inventory reaches 0.</span>
                    </label>
                </div>

            <!-- TAB 3: PAYMENT SETTINGS -->
            <?php elseif ($active === 'payment'): ?>
                <div style="border-bottom: 1px solid var(--admin-border); padding-bottom: 16px; margin-bottom: 8px;">
                    <h2 style="font-size: 16px; font-weight: 600; color: #FFFFFF;">Payment Gateways &amp; Processing</h2>
                    <p style="font-size: 12px; color: var(--admin-muted); margin-top: 2px;">Configure ZiniPay merchant credentials and Cash on Delivery rules.</p>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 20px;">
                    <!-- ZiniPay API Key -->
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #E6EDF3;">ZiniPay API Key</label>
                        <input type="text" name="zinipay_api_key" value="<?= \App\Core\View::e($currentGroupSettings['zinipay_api_key'] ?? '') ?>" style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 10px 14px; border-radius: 8px; font-size: 13px; outline: none; font-family: monospace;">
                        <span style="font-size: 11px; color: var(--admin-muted);">Provided in your ZiniPay Merchant Portal.</span>
                    </div>

                    <!-- ZiniPay Webhook Secret -->
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #E6EDF3;">ZiniPay Webhook Secret</label>
                        <input type="text" name="zinipay_webhook_secret" value="<?= \App\Core\View::e($currentGroupSettings['zinipay_webhook_secret'] ?? '') ?>" style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 10px 14px; border-radius: 8px; font-size: 13px; outline: none; font-family: monospace;">
                        <span style="font-size: 11px; color: var(--admin-muted);">Used for SHA-256 HMAC signature verification of webhook calls.</span>
                    </div>
                </div>

                <!-- Mode Toggles -->
                <div style="display: flex; flex-direction: column; gap: 14px; margin-top: 10px;">
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; color: #E6EDF3; font-size: 13px;">
                        <input type="checkbox" name="zinipay_sandbox" value="1" <?= ($currentGroupSettings['zinipay_sandbox'] ?? '1') === '1' ? 'checked' : '' ?> style="width: 16px; height: 16px; accent-color: var(--admin-accent);">
                        <span><strong>ZiniPay Sandbox (Test Mode):</strong> Use test gateway URLs and dummy mobile money accounts.</span>
                    </label>

                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; color: #E6EDF3; font-size: 13px;">
                        <input type="checkbox" name="cod_enabled" value="1" <?= ($currentGroupSettings['cod_enabled'] ?? '1') === '1' ? 'checked' : '' ?> style="width: 16px; height: 16px; accent-color: var(--admin-accent);">
                        <span><strong>Enable Cash on Delivery (COD):</strong> Allow customers to pay when products are delivered to their doorstep.</span>
                    </label>
                </div>

            <!-- TAB 4: SHIPPING SETTINGS -->
            <?php elseif ($active === 'shipping'): ?>
                <div style="border-bottom: 1px solid var(--admin-border); padding-bottom: 16px; margin-bottom: 8px;">
                    <h2 style="font-size: 16px; font-weight: 600; color: #FFFFFF;">Shipping &amp; Delivery Logistics</h2>
                    <p style="font-size: 12px; color: var(--admin-muted); margin-top: 2px;">Delivery fees for Inside/Outside Dhaka and delivery lead times.</p>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 20px;">
                    <!-- Inside Dhaka Delivery Fee -->
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #E6EDF3;">Inside Dhaka Delivery Rate (৳) *</label>
                        <input type="number" step="0.01" name="delivery_inside_dhaka" value="<?= \App\Core\View::e($currentGroupSettings['delivery_inside_dhaka'] ?? '60.00') ?>" required style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 10px 14px; border-radius: 8px; font-size: 13px; outline: none;">
                        <span style="font-size: 11px; color: var(--admin-muted);">Standard: ৳60.00</span>
                    </div>

                    <!-- Outside Dhaka Delivery Fee -->
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #E6EDF3;">Outside Dhaka Delivery Rate (৳) *</label>
                        <input type="number" step="0.01" name="delivery_outside_dhaka" value="<?= \App\Core\View::e($currentGroupSettings['delivery_outside_dhaka'] ?? '120.00') ?>" required style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 10px 14px; border-radius: 8px; font-size: 13px; outline: none;">
                        <span style="font-size: 11px; color: var(--admin-muted);">Standard: ৳120.00</span>
                    </div>

                    <!-- Free Shipping Threshold -->
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #E6EDF3;">Free Shipping Spend Threshold (৳)</label>
                        <input type="number" step="0.01" name="free_shipping_threshold" value="<?= \App\Core\View::e($currentGroupSettings['free_shipping_threshold'] ?? '50000.00') ?>" style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 10px 14px; border-radius: 8px; font-size: 13px; outline: none;">
                        <span style="font-size: 11px; color: var(--admin-muted);">Orders above this subtotal get ৳0 delivery charges.</span>
                    </div>

                    <!-- Estimated Delivery Inside Dhaka -->
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #E6EDF3;">Estimated Time (Inside Dhaka)</label>
                        <input type="text" name="estimated_delivery_inside" value="<?= \App\Core\View::e($currentGroupSettings['estimated_delivery_inside'] ?? '24 - 48 Hours') ?>" style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 10px 14px; border-radius: 8px; font-size: 13px; outline: none;">
                    </div>

                    <!-- Estimated Delivery Outside Dhaka -->
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #E6EDF3;">Estimated Time (Outside Dhaka)</label>
                        <input type="text" name="estimated_delivery_outside" value="<?= \App\Core\View::e($currentGroupSettings['estimated_delivery_outside'] ?? '3 - 5 Business Days') ?>" style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 10px 14px; border-radius: 8px; font-size: 13px; outline: none;">
                    </div>
                </div>

            <!-- TAB 5: EMAIL SETTINGS -->
            <?php elseif ($active === 'email'): ?>
                <div style="border-bottom: 1px solid var(--admin-border); padding-bottom: 16px; margin-bottom: 8px;">
                    <h2 style="font-size: 16px; font-weight: 600; color: #FFFFFF;">Email Notifications &amp; SMTP</h2>
                    <p style="font-size: 12px; color: var(--admin-muted); margin-top: 2px;">Configure outgoing transactional mail delivery and admin alert recipients.</p>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 20px;">
                    <!-- Sender Name -->
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #E6EDF3;">From Display Name *</label>
                        <input type="text" name="email_sender_name" value="<?= \App\Core\View::e($currentGroupSettings['email_sender_name'] ?? '') ?>" required style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 10px 14px; border-radius: 8px; font-size: 13px; outline: none;">
                    </div>

                    <!-- Sender Email Address -->
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #E6EDF3;">From Email Address *</label>
                        <input type="email" name="email_sender_address" value="<?= \App\Core\View::e($currentGroupSettings['email_sender_address'] ?? '') ?>" required style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 10px 14px; border-radius: 8px; font-size: 13px; outline: none;">
                    </div>

                    <!-- Admin Notification Recipient -->
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #E6EDF3;">Admin Alert Recipient Email</label>
                        <input type="email" name="order_notification_email" value="<?= \App\Core\View::e($currentGroupSettings['order_notification_email'] ?? '') ?>" style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 10px 14px; border-radius: 8px; font-size: 13px; outline: none;">
                        <span style="font-size: 11px; color: var(--admin-muted);">Receives new order and low-stock notification alerts.</span>
                    </div>

                    <!-- SMTP Host -->
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #E6EDF3;">SMTP Host</label>
                        <input type="text" name="smtp_host" value="<?= \App\Core\View::e($currentGroupSettings['smtp_host'] ?? '') ?>" placeholder="smtp.mailtrap.io" style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 10px 14px; border-radius: 8px; font-size: 13px; outline: none;">
                    </div>

                    <!-- SMTP Port -->
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #E6EDF3;">SMTP Port</label>
                        <input type="text" name="smtp_port" value="<?= \App\Core\View::e($currentGroupSettings['smtp_port'] ?? '587') ?>" style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 10px 14px; border-radius: 8px; font-size: 13px; outline: none;">
                    </div>

                    <!-- SMTP Encryption -->
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #E6EDF3;">Encryption</label>
                        <select name="smtp_encryption" style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 10px 14px; border-radius: 8px; font-size: 13px; outline: none;">
                            <option value="tls" <?= ($currentGroupSettings['smtp_encryption'] ?? '') === 'tls' ? 'selected' : '' ?>>TLS (Port 587)</option>
                            <option value="ssl" <?= ($currentGroupSettings['smtp_encryption'] ?? '') === 'ssl' ? 'selected' : '' ?>>SSL (Port 465)</option>
                            <option value="none" <?= ($currentGroupSettings['smtp_encryption'] ?? '') === 'none' ? 'selected' : '' ?>>None</option>
                        </select>
                    </div>

                    <!-- SMTP Username -->
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #E6EDF3;">SMTP Username</label>
                        <input type="text" name="smtp_username" value="<?= \App\Core\View::e($currentGroupSettings['smtp_username'] ?? '') ?>" style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 10px 14px; border-radius: 8px; font-size: 13px; outline: none;">
                    </div>

                    <!-- SMTP Password -->
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #E6EDF3;">SMTP Password</label>
                        <input type="password" name="smtp_password" placeholder="••••••••" style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 10px 14px; border-radius: 8px; font-size: 13px; outline: none;">
                        <span style="font-size: 11px; color: var(--admin-muted);">Leave empty to keep existing password unchanged.</span>
                    </div>
                </div>

            <!-- TAB 6: SOCIAL & WHATSAPP SETTINGS -->
            <?php elseif ($active === 'social'): ?>
                <div style="border-bottom: 1px solid var(--admin-border); padding-bottom: 16px; margin-bottom: 8px;">
                    <h2 style="font-size: 16px; font-weight: 600; color: #FFFFFF;">Social Channels &amp; WhatsApp Concierge</h2>
                    <p style="font-size: 12px; color: var(--admin-muted); margin-top: 2px;">Support widget configuration and official social media profile links.</p>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 20px;">
                    <!-- WhatsApp Number -->
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #E6EDF3;">WhatsApp Number *</label>
                        <input type="text" name="whatsapp_number" value="<?= \App\Core\View::e($currentGroupSettings['whatsapp_number'] ?? '+880 1700-000000') ?>" required style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 10px 14px; border-radius: 8px; font-size: 13px; outline: none;">
                        <span style="font-size: 11px; color: var(--admin-muted);">With country code (e.g. +880 1700-000000).</span>
                    </div>

                    <!-- WhatsApp Support Name -->
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #E6EDF3;">Concierge Display Name</label>
                        <input type="text" name="whatsapp_support_name" value="<?= \App\Core\View::e($currentGroupSettings['whatsapp_support_name'] ?? 'TechStore Concierge') ?>" style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 10px 14px; border-radius: 8px; font-size: 13px; outline: none;">
                    </div>

                    <!-- WhatsApp Default Message -->
                    <div style="display: flex; flex-direction: column; gap: 6px; grid-column: 1 / -1;">
                        <label style="font-size: 12px; font-weight: 600; color: #E6EDF3;">Default Inquiry Message</label>
                        <input type="text" name="whatsapp_default_message" value="<?= \App\Core\View::e($currentGroupSettings['whatsapp_default_message'] ?? 'Hello, I have an inquiry regarding Premium Tech Store') ?>" style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 10px 14px; border-radius: 8px; font-size: 13px; outline: none;">
                        <span style="font-size: 11px; color: var(--admin-muted);">Prefilled greeting when customer clicks floating WhatsApp widget.</span>
                    </div>

                    <!-- Facebook Page URL -->
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #E6EDF3;">Facebook Page URL</label>
                        <input type="url" name="facebook_url" value="<?= \App\Core\View::e($currentGroupSettings['facebook_url'] ?? '') ?>" placeholder="https://facebook.com/techstore" style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 10px 14px; border-radius: 8px; font-size: 13px; outline: none;">
                    </div>

                    <!-- Instagram URL -->
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #E6EDF3;">Instagram Profile URL</label>
                        <input type="url" name="instagram_url" value="<?= \App\Core\View::e($currentGroupSettings['instagram_url'] ?? '') ?>" placeholder="https://instagram.com/techstore" style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 10px 14px; border-radius: 8px; font-size: 13px; outline: none;">
                    </div>
                </div>

                <!-- Toggles -->
                <div style="margin-top: 10px;">
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; color: #E6EDF3; font-size: 13px;">
                        <input type="checkbox" name="whatsapp_enabled" value="1" <?= ($currentGroupSettings['whatsapp_enabled'] ?? '1') === '1' ? 'checked' : '' ?> style="width: 16px; height: 16px; accent-color: var(--admin-accent);">
                        <span><strong>Enable Floating WhatsApp Concierge Widget:</strong> Displays chat button across product and storefront pages.</span>
                    </label>
                </div>

            <!-- TAB 7: SEO & ANALYTICS SETTINGS -->
            <?php elseif ($active === 'seo'): ?>
                <div style="border-bottom: 1px solid var(--admin-border); padding-bottom: 16px; margin-bottom: 8px;">
                    <h2 style="font-size: 16px; font-weight: 600; color: #FFFFFF;">Search Engine Optimization &amp; Analytics</h2>
                    <p style="font-size: 12px; color: var(--admin-muted); margin-top: 2px;">Default metadata, search console verification, and web analytics tracking.</p>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 20px;">
                    <!-- Site Title -->
                    <div style="display: flex; flex-direction: column; gap: 6px; grid-column: 1 / -1;">
                        <label style="font-size: 12px; font-weight: 600; color: #E6EDF3;">Global Site Title *</label>
                        <input type="text" name="site_title" value="<?= \App\Core\View::e($currentGroupSettings['site_title'] ?? '') ?>" required style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 10px 14px; border-radius: 8px; font-size: 13px; outline: none;">
                        <span style="font-size: 11px; color: var(--admin-muted);">Fallback page title for storefront header and Open Graph tags.</span>
                    </div>

                    <!-- Meta Description -->
                    <div style="display: flex; flex-direction: column; gap: 6px; grid-column: 1 / -1;">
                        <label style="font-size: 12px; font-weight: 600; color: #E6EDF3;">Global Meta Description *</label>
                        <textarea name="meta_description" rows="3" required style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 10px 14px; border-radius: 8px; font-size: 13px; outline: none; resize: vertical;"><?= \App\Core\View::e($currentGroupSettings['meta_description'] ?? '') ?></textarea>
                        <span style="font-size: 11px; color: var(--admin-muted);">Recommended length: 140 - 160 characters for optimal SERP display.</span>
                    </div>

                    <!-- Google Analytics ID -->
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #E6EDF3;">Google Analytics 4 Measurement ID</label>
                        <input type="text" name="analytics_id" value="<?= \App\Core\View::e($currentGroupSettings['analytics_id'] ?? 'G-PREMIUMTECH') ?>" placeholder="G-XXXXXXXXXX" style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 10px 14px; border-radius: 8px; font-size: 13px; outline: none; font-family: monospace;">
                    </div>

                    <!-- Search Console Verification Token -->
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #E6EDF3;">Google Search Console Verification Token</label>
                        <input type="text" name="google_verification_code" value="<?= \App\Core\View::e($currentGroupSettings['google_verification_code'] ?? '') ?>" placeholder="google-site-verification token" style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 10px 14px; border-radius: 8px; font-size: 13px; outline: none; font-family: monospace;">
                    </div>

                    <!-- Canonical Base URL -->
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #E6EDF3;">Canonical Base URL</label>
                        <input type="url" name="canonical_base_url" value="<?= \App\Core\View::e($currentGroupSettings['canonical_base_url'] ?? '') ?>" placeholder="https://techstore.com.bd" style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 10px 14px; border-radius: 8px; font-size: 13px; outline: none;">
                    </div>

                    <!-- Default OG Image -->
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #E6EDF3;">Default Social Share Card Image (OG)</label>
                        <input type="text" name="og_default_image" value="<?= \App\Core\View::e($currentGroupSettings['og_default_image'] ?? '') ?>" placeholder="/assets/images/og-default.jpg" style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 10px 14px; border-radius: 8px; font-size: 13px; outline: none;">
                    </div>

                    <!-- Robots Indexing -->
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #E6EDF3;">Robots Indexing Directives</label>
                        <select name="robots_indexing" style="background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 10px 14px; border-radius: 8px; font-size: 13px; outline: none;">
                            <option value="index, follow" <?= ($currentGroupSettings['robots_indexing'] ?? '') === 'index, follow' ? 'selected' : '' ?>>index, follow (Allow Search Engines)</option>
                            <option value="noindex, nofollow" <?= ($currentGroupSettings['robots_indexing'] ?? '') === 'noindex, nofollow' ? 'selected' : '' ?>>noindex, nofollow (Disallow Indexing / Staging)</option>
                        </select>
                    </div>
                </div>

                <!-- Toggles -->
                <div style="margin-top: 10px;">
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; color: #E6EDF3; font-size: 13px;">
                        <input type="checkbox" name="analytics_enabled" value="1" <?= ($currentGroupSettings['analytics_enabled'] ?? '1') === '1' ? 'checked' : '' ?> style="width: 16px; height: 16px; accent-color: var(--admin-accent);">
                        <span><strong>Enable Google Analytics 4 Script Tracking:</strong> Injects GA4 gtag snippet on storefront header.</span>
                    </label>
                </div>
            <?php endif; ?>

            <!-- Action Buttons -->
            <div style="display: flex; justify-content: flex-end; gap: 12px; border-top: 1px solid var(--admin-border); padding-top: 20px; margin-top: 8px;">
                <button type="submit" style="background: var(--admin-accent); color: #FFFFFF; border: none; padding: 10px 24px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 2px 8px rgba(37, 99, 235, 0.3);">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                    Save <?= \App\Core\View::e($groups[$active] ?? 'Settings') ?>
                </button>
            </div>
        </form>
    </div>

</div>
