<?php
$num = $orderNumber ?? ($order['order_number'] ?? 'NX-2026-9810');
$trackUrl = ($storeUrl ?? 'http://localhost') . '/account/track-order?order_number=' . urlencode($num);
$carrierName = !empty($carrier) ? $carrier : 'Steadfast Logistics (Dhaka Direct)';
$trackingCode = !empty($trackingNumber) ? $trackingNumber : 'STEADFAST-BD-' . strtoupper(substr(md5($num), 0, 8));
?>
<div style="margin-bottom: 20px;">
    <span style="background: #FFF7ED; color: #C2410C; border: 1px solid #FFEDD5; font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 9999px; text-transform: uppercase; letter-spacing: 0.5px;">
        🚀 En Route &bull; Dispatched
    </span>
</div>

<h1 style="font-size: 22px; font-weight: 800; color: #0F172A; margin: 0 0 10px 0; letter-spacing: -0.02em;">
    Your Hardware is on the Way!
</h1>

<p style="margin: 0 0 20px 0; color: #334155; font-size: 14px; line-height: 1.65;">
    Dear <strong style="color: #0F172A;"><?= htmlspecialchars($order['customer_name'] ?? 'Customer') ?></strong>,<br>
    Your order <strong style="color: #EA580C;">#<?= htmlspecialchars($num) ?></strong> has been handed over to our official courier logistics partner and is now out for delivery.
</p>

<!-- Courier Logistics Card -->
<div class="info-box" style="margin-bottom: 24px; border-left: 4px solid #EA580C; background: #F8FAFC; border: 1px solid #E2E8F0;">
    <div style="font-weight: 700; color: #0F172A; font-size: 13.5px; margin-bottom: 12px;">
        📦 Courier Partner &amp; Consignment Tracking:
    </div>
    <table width="100%" cellpadding="0" cellspacing="0" style="font-size: 13px;">
        <tr>
            <td style="color: #64748B; padding-bottom: 8px;">Courier Partner:</td>
            <td align="right" style="color: #0F172A; font-weight: 700; padding-bottom: 8px;"><?= htmlspecialchars($carrierName) ?></td>
        </tr>
        <tr>
            <td style="color: #64748B; padding-bottom: 8px;">Consignment / Tracking Code:</td>
            <td align="right" style="color: #EA580C; font-family: monospace; font-weight: 800; font-size: 14px; padding-bottom: 8px;"><?= htmlspecialchars($trackingCode) ?></td>
        </tr>
        <tr>
            <td style="color: #64748B; padding-bottom: 8px;">Delivery Destination:</td>
            <td align="right" style="color: #334155; font-weight: 600; padding-bottom: 8px;"><?= htmlspecialchars($order['shipping_district'] ?? 'Dhaka') ?></td>
        </tr>
        <?php if (!empty($order['customer_phone'])): ?>
        <tr>
            <td style="color: #64748B;">Recipient Contact Phone:</td>
            <td align="right" style="color: #0F172A; font-weight: 600;"><?= htmlspecialchars($order['customer_phone']) ?></td>
        </tr>
        <?php endif; ?>
    </table>
</div>

<div class="info-box" style="background: #FFFBEB; border: 1px solid #FDE68A; font-size: 12.5px; color: #78350F; line-height: 1.6; margin-bottom: 24px;">
    💡 <strong>Courier Handover Advisory:</strong> Please keep your phone reachable. Our courier delivery rider will contact you via phone call before arriving at your designated address.
</div>

<!-- Dashboard Live Tracking Link Button -->
<div style="text-align: center; margin: 30px 0 20px 0;">
    <a href="<?= htmlspecialchars($trackUrl) ?>" class="btn-primary" style="background: linear-gradient(135deg, #F97316 0%, #EA580C 100%); padding: 14px 38px; font-size: 14px; letter-spacing: 0.3px; color: #FFFFFF !important; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25);">
        Track Live Delivery on Dashboard &rarr;
    </a>
</div>
