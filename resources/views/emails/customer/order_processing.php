<?php
$num = $orderNumber ?? ($order['order_number'] ?? 'NX-2026-9810');
$trackUrl = ($storeUrl ?? 'http://localhost') . '/account/track-order?order_number=' . urlencode($num);
?>
<div style="margin-bottom: 20px;">
    <span style="background: #FFF7ED; color: #EA580C; border: 1px solid #FFEDD5; font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 9999px; text-transform: uppercase; letter-spacing: 0.5px;">
        ⚡ Fulfillment Stage: Quality Check &amp; Packaging
    </span>
</div>

<h1 style="font-size: 22px; font-weight: 800; color: #0F172A; margin: 0 0 10px 0; letter-spacing: -0.02em;">
    Your Hardware is Being Packaged &amp; Verified
</h1>

<p style="margin: 0 0 20px 0; color: #334155; font-size: 14px; line-height: 1.65;">
    Hello <strong style="color: #0F172A;"><?= htmlspecialchars($order['customer_name'] ?? 'Valued Customer') ?></strong>,<br>
    Your order <strong style="color: #EA580C;">#<?= htmlspecialchars($num) ?></strong> has entered the quality control and precision packaging stage at our central technical facility.
</p>

<!-- Packaging & QC Highlights -->
<div class="info-box" style="border-left: 4px solid #EA580C; background: #F8FAFC; border: 1px solid #E2E8F0; margin-bottom: 24px;">
    <div style="font-weight: 700; color: #0F172A; font-size: 13.5px; margin-bottom: 10px;">
        ⚙️ What is happening right now:
    </div>
    <table width="100%" cellpadding="0" cellspacing="0" style="font-size: 13px; color: #475569; line-height: 1.7;">
        <tr>
            <td style="padding-bottom: 10px; vertical-align: top; width: 24px;">🔍</td>
            <td style="padding-bottom: 10px;"><strong style="color: #0F172A;">Serial Registration &amp; QC:</strong> Device serial numbers and factory holographic seals are scanned and matched against official warranty registries.</td>
        </tr>
        <tr>
            <td style="padding-bottom: 10px; vertical-align: top; width: 24px;">🛡️</td>
            <td style="padding-bottom: 10px;"><strong style="color: #0F172A;">Electrostatic Antistatic Packaging:</strong> Secure ESD packaging and multi-layered bubble cushions applied to prevent transit shock.</td>
        </tr>
        <tr>
            <td style="vertical-align: top; width: 24px;">📋</td>
            <td><strong style="color: #0F172A;">Invoice &amp; Warranty Certificate:</strong> Official itemized tax invoice and warranty card enclosed inside package.</td>
        </tr>
    </table>
</div>

<p style="margin: 0 0 24px 0; color: #475569; font-size: 13.5px; line-height: 1.6;">
    As soon as our courier partner accepts the consignment for dispatch, you will receive an instant dispatch alert with courier details and live GPS tracking.
</p>

<!-- Live Tracking CTA -->
<div style="text-align: center; margin: 30px 0 20px 0;">
    <a href="<?= htmlspecialchars($trackUrl) ?>" class="btn-primary" style="background: linear-gradient(135deg, #F97316 0%, #EA580C 100%); padding: 14px 38px; font-size: 14px; letter-spacing: 0.3px; color: #FFFFFF !important; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25);">
        Track Order Timeline on Dashboard &rarr;
    </a>
</div>
