<?php
$num = $orderNumber ?? ($order['order_number'] ?? 'NX-2026-9810');
$customerName = $name ?? ($order['customer_name'] ?? 'Valued Customer');
$returnsUrl = ($storeUrl ?? 'http://localhost') . '/account/returns';
$currentStatus = !empty($returnStatus) ? $returnStatus : 'Returned / Inspection Complete';
$resolutionNote = !empty($resolution) ? $resolution : 'Official 30-Day Hardware Replacement / Direct Settlement';
?>
<div style="margin-bottom: 20px;">
    <span style="background: #FAF5FF; color: #7E22CE; border: 1px solid #F3E8FF; font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 9999px; text-transform: uppercase; letter-spacing: 0.5px;">
        📦 Return Request Status Update
    </span>
</div>

<h1 style="font-size: 22px; font-weight: 800; color: #0F172A; margin: 0 0 12px 0; letter-spacing: -0.02em;">
    Return Claim Update: Order #<?= htmlspecialchars($num) ?>
</h1>

<p style="margin: 0 0 18px 0; color: #334155; font-size: 14px; line-height: 1.65;">
    Hello <strong style="color: #0F172A;"><?= htmlspecialchars($customerName) ?></strong>,<br>
    Our technical inspection team has reviewed and updated your return claim for Order <strong style="color: #EA580C;">#<?= htmlspecialchars($num) ?></strong>.
</p>

<!-- Return Claim Assessment Card -->
<div class="info-box" style="margin-bottom: 24px; border-left: 4px solid #EA580C; background: #F8FAFC; border: 1px solid #E2E8F0;">
    <div style="font-weight: 700; color: #0F172A; font-size: 13.5px; margin-bottom: 12px;">
        📋 Claim Assessment &amp; Inspection Particulars:
    </div>
    <table width="100%" cellpadding="0" cellspacing="0" style="font-size: 13px;">
        <tr>
            <td style="color: #64748B; padding-bottom: 8px;">Order Reference:</td>
            <td align="right" style="color: #0F172A; font-weight: 700; padding-bottom: 8px;">#<?= htmlspecialchars($num) ?></td>
        </tr>
        <tr>
            <td style="color: #64748B; padding-bottom: 8px;">Return Claim Status:</td>
            <td align="right" style="color: #EA580C; font-weight: 800; text-transform: uppercase; padding-bottom: 8px;"><?= htmlspecialchars($currentStatus) ?></td>
        </tr>
        <tr>
            <td style="color: #64748B; padding-bottom: 8px;">Claim Resolution:</td>
            <td align="right" style="color: #334155; font-weight: 600; padding-bottom: 8px;"><?= htmlspecialchars($resolutionNote) ?></td>
        </tr>
        <tr>
            <td style="color: #64748B;">Courier Logistics:</td>
            <td align="right" style="color: #64748B;">Scheduled via Dhaka Direct / Steadfast</td>
        </tr>
    </table>
</div>

<p style="margin: 0 0 24px 0; color: #475569; font-size: 13.5px; line-height: 1.6;">
    You can monitor your return progress, submit additional diagnostic proofs, or track courier pickup status in your customer portal:
</p>

<!-- Direct Link to Customer Returns Portal -->
<div style="text-align: center; margin: 28px 0 22px 0;">
    <a href="<?= htmlspecialchars($returnsUrl) ?>" class="btn-primary" style="background: linear-gradient(135deg, #F97316 0%, #EA580C 100%); padding: 14px 38px; font-size: 14px; letter-spacing: 0.3px; color: #FFFFFF !important; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25);">
        View Returns &amp; Refunds Portal &rarr;
    </a>
</div>

<div style="background: #F8FAFC; border: 1px solid #E2E8F0; padding: 14px 18px; border-radius: 8px; font-size: 12px; color: #64748B; line-height: 1.6;">
    💬 Have questions regarding this return claim? Contact our technical inspection desk at 
    <a href="mailto:<?= htmlspecialchars($supportEmail ?? 'contact@abrarhasan.dev') ?>" style="color: #EA580C; font-weight: 600; text-decoration: none;"><?= htmlspecialchars($supportEmail ?? 'contact@abrarhasan.dev') ?></a>.
</div>
