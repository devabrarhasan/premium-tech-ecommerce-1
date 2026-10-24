<?php
$vipName = $name ?? 'Valued VIP Member';
$catalogUrl = ($storeUrl ?? 'http://localhost') . '/shop';
?>
<div style="margin-bottom: 20px;">
    <span style="background: #FFF7ED; color: #EA580C; border: 1px solid #FFEDD5; font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 9999px; text-transform: uppercase; letter-spacing: 0.5px;">
        💎 VIP Lounge Membership Confirmed
    </span>
</div>

<h1 style="font-size: 22px; font-weight: 800; color: #0F172A; margin: 0 0 12px 0; letter-spacing: -0.02em;">
    Welcome to the <?= htmlspecialchars($storeName ?? 'ubuyee') ?> VIP Lounge!
</h1>

<p style="margin: 0 0 18px 0; color: #334155; font-size: 14px; line-height: 1.65;">
    Greetings <strong style="color: #0F172A;"><?= htmlspecialchars($vipName) ?></strong>,<br>
    Your subscription to our VIP Lounge Dispatch has been confirmed! You are now among an exclusive circle of power users, creators, and audiophiles who enjoy insider privileges.
</p>

<!-- VIP Exclusive Privileges Box -->
<div class="info-box" style="border-left: 4px solid #EA580C; background: #FFF7ED; border: 1px solid #FFEDD5; margin-bottom: 24px;">
    <div style="font-weight: 700; color: #9A3412; font-size: 13.5px; margin-bottom: 10px;">
        💎 Your Exclusive VIP Privileges:
    </div>
    <table width="100%" cellpadding="0" cellspacing="0" style="font-size: 13px; color: #475569; line-height: 1.7;">
        <tr>
            <td style="padding-bottom: 10px; vertical-align: top; width: 24px;">🚀</td>
            <td style="padding-bottom: 10px;"><strong style="color: #0F172A;">24-Hour Early Drop Access:</strong> Reserve limited-edition tech hardware before official public retail release.</td>
        </tr>
        <tr>
            <td style="padding-bottom: 10px; vertical-align: top; width: 24px;">🎟️</td>
            <td style="padding-bottom: 10px;"><strong style="color: #0F172A;">Private VIP Discount Codes:</strong> Exclusive monthly coupon codes and secret cashback promotions directly to your inbox.</td>
        </tr>
        <tr>
            <td style="vertical-align: top; width: 24px;">🎧</td>
            <td><strong style="color: #0F172A;">Audiophile &amp; Hardware Benchmarks:</strong> In-depth acoustic response graphs and performance teardowns from our Dhaka engineering lab.</td>
        </tr>
    </table>
</div>

<p style="margin: 0 0 24px 0; color: #475569; font-size: 13.5px; line-height: 1.6;">
    Take advantage of your VIP privileges today by browsing our flagship computing and audio lineup:
</p>

<!-- VIP Catalog CTA -->
<div style="text-align: center; margin: 28px 0 22px 0;">
    <a href="<?= htmlspecialchars($catalogUrl) ?>" class="btn-primary" style="background: linear-gradient(135deg, #F97316 0%, #EA580C 100%); padding: 14px 38px; font-size: 14px; letter-spacing: 0.3px; color: #FFFFFF !important; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25);">
        Access VIP Member Catalog &rarr;
    </a>
</div>

<div style="background: #F8FAFC; border: 1px solid #E2E8F0; padding: 14px 18px; border-radius: 8px; font-size: 12px; color: #64748B; line-height: 1.6;">
    💌 <strong>VIP Concierge:</strong> You can manage your VIP preferences or unsubscribe anytime by clicking the link in the footer of our newsletters.
</div>
