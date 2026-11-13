<table cellpadding="0" cellspacing="0" border="0" style="margin-bottom: 22px;">
    <tr>
        <td style="background-color: #FFF7ED; border: 1px solid #FFEDD5; border-radius: 6px; padding: 5px 14px; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
            <table cellpadding="0" cellspacing="0" border="0" style="display: inline-table; vertical-align: middle;">
                <tr>
                    <td valign="middle" style="vertical-align: middle; padding-right: 6px; font-size: 13px; line-height: 1; mso-line-height-rule: exactly;">
                        ✨
                    </td>
                    <td valign="middle" style="vertical-align: middle; font-size: 11px; font-weight: 700; color: #EA580C; text-transform: uppercase; letter-spacing: 0.5px; line-height: 16px; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; white-space: nowrap;">
                        Official Member Welcome
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>

<h1 style="font-size: 22px; font-weight: 800; color: #0F172A; margin: 0 0 12px 0; letter-spacing: -0.02em;">
    Welcome to <?= htmlspecialchars($storeName ?? 'ubuyee') ?>, <?= htmlspecialchars($name ?? 'Valued Customer') ?>!
</h1>

<p style="margin: 0 0 18px 0; color: #334155; font-size: 14px; line-height: 1.65;">
    Your official customer account has been created successfully. You now have privileged access to authentic premium hardware, high-performance computing components, flagship acoustics, and esports grade peripherals.
</p>

<!-- Exclusive Member Advantages -->
<div class="info-box" style="margin-bottom: 24px; border-left: 4px solid #EA580C; background: #F8FAFC; border: 1px solid #E2E8F0;">
    <div style="font-weight: 700; color: #0F172A; font-size: 13.5px; margin-bottom: 12px;">
        🌟 Your Official Member Advantages:
    </div>
    <table width="100%" cellpadding="0" cellspacing="0" style="font-size: 13px; color: #475569; line-height: 1.7;">
        <tr>
            <td style="padding-bottom: 10px; vertical-align: top; width: 24px;">🛡️</td>
            <td style="padding-bottom: 10px;"><strong style="color: #0F172A;">100% Authentic Hardware:</strong> Sourced directly from certified brand distributors with valid manufacturer warranty.</td>
        </tr>
        <tr>
            <td style="padding-bottom: 10px; vertical-align: top; width: 24px;">⚡</td>
            <td style="padding-bottom: 10px;"><strong style="color: #0F172A;">Dhaka Direct Same-Day Dispatch:</strong> Express doorstep delivery across metropolitan zones with live courier GPS tracking.</td>
        </tr>
        <tr>
            <td style="padding-bottom: 10px; vertical-align: top; width: 24px;">🔒</td>
            <td style="padding-bottom: 10px;"><strong style="color: #0F172A;">Escrow-Protected Checkout:</strong> Secure digital payments via ZiniPay (bKash, Nagad, Cards) and Cash on Delivery.</td>
        </tr>
        <tr>
            <td style="vertical-align: top; width: 24px;">🔄</td>
            <td><strong style="color: #0F172A;">30-Day Replacement Guarantee:</strong> Hassle-free replacement claim portal for all flagship devices.</td>
        </tr>
    </table>
</div>

<p style="margin: 0 0 24px 0; color: #475569; font-size: 13.5px; line-height: 1.6;">
    Get started by setting up your delivery addresses, exploring newly arrived inventory, or configuring your custom setup.
</p>

<div style="text-align: center; margin: 30px 0 24px 0;">
    <a href="<?= htmlspecialchars($storeUrl ?? 'http://localhost') ?>/shop" class="btn-primary" style="background: linear-gradient(135deg, #F97316 0%, #EA580C 100%); padding: 14px 34px; font-size: 14px; letter-spacing: 0.3px; color: #FFFFFF !important; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25);">
        Explore Flagship Hardware &rarr;
    </a>
</div>

<div style="background: #F8FAFC; border: 1px solid #E2E8F0; padding: 14px 18px; border-radius: 8px; font-size: 12px; color: #64748B; line-height: 1.6;">
    💬 <strong>Hardware Consultation:</strong> Need assistance picking the right components? Reply directly to this email or contact our Dhaka engineering concierge desk at 
    <a href="mailto:<?= htmlspecialchars($supportEmail ?? 'contact@abrarhasan.dev') ?>" style="color: #EA580C; font-weight: 600; text-decoration: none;"><?= htmlspecialchars($supportEmail ?? 'contact@abrarhasan.dev') ?></a>.
</div>
