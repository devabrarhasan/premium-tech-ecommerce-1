<?php
$num = $orderNumber ?? ($order['order_number'] ?? 'NX-2026-9810');
$trackUrl = ($storeUrl ?? 'http://localhost') . '/account/track-order?order_number=' . urlencode($num);
$receiptUrl = ($storeUrl ?? 'http://localhost') . '/account/orders/' . urlencode($num);
?>
<div style="margin-bottom: 20px;">
    <span style="background: #ECFDF5; color: #047857; border: 1px solid #A7F3D0; font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 9999px; text-transform: uppercase; letter-spacing: 0.5px;">
        ✓ Delivery Completed &bull; Handed Over
    </span>
</div>

<h1 style="font-size: 22px; font-weight: 800; color: #0F172A; margin: 0 0 10px 0; letter-spacing: -0.02em;">
    Your Package Has Been Handed Over!
</h1>

<p style="margin: 0 0 20px 0; color: #334155; font-size: 14px; line-height: 1.65;">
    Dear <strong style="color: #0F172A;"><?= htmlspecialchars($order['customer_name'] ?? 'Valued Customer') ?></strong>,<br>
    Our courier partner has confirmed the successful delivery handover of Order <strong style="color: #EA580C;">#<?= htmlspecialchars($num) ?></strong>.
</p>

<!-- 30-Day Warranty Protection Box -->
<div class="info-box" style="margin-bottom: 24px; border-left: 4px solid #10B981; background: #F0FDF4; border: 1px solid #BBF7D0;">
    <div style="font-weight: 700; color: #065F46; font-size: 13.5px; margin-bottom: 8px;">
        🛡️ 30-Day Official Hardware Replacement Guarantee Active
    </div>
    <p style="margin: 0; color: #166534; font-size: 13px; line-height: 1.65;">
        Your flagship device is protected under our official distributor warranty and 30-day replacement coverage. Please retain the original manufacturer packaging and digital invoice for seamless warranty support.
    </p>
</div>

<!-- Primary Action: View Delivery Receipt on Dashboard -->
<div style="text-align: center; margin: 30px 0 16px 0;">
    <a href="<?= htmlspecialchars($receiptUrl) ?>" class="btn-primary" style="background: linear-gradient(135deg, #059669 0%, #047857 100%); padding: 14px 38px; font-size: 14px; letter-spacing: 0.3px; color: #FFFFFF !important; box-shadow: 0 4px 14px rgba(5, 150, 105, 0.25);">
        View Delivery Receipt on Dashboard &rarr;
    </a>
</div>

<p style="text-align: center; margin: 12px 0 24px 0; font-size: 13px;">
    <a href="<?= htmlspecialchars($trackUrl) ?>" style="color: #EA580C; font-weight: 600; text-decoration: underline;">
        View Final Order Tracking Timeline &amp; Handover Notes
    </a>
</p>

<div style="background: #F8FAFC; border: 1px solid #E2E8F0; padding: 14px 18px; border-radius: 8px; font-size: 12px; color: #64748B; line-height: 1.6;">
    💬 Encountered an unboxing issue or need technical driver setup? Contact our concierge team anytime at 
    <a href="mailto:<?= htmlspecialchars($supportEmail ?? 'contact@abrarhasan.dev') ?>" style="color: #EA580C; font-weight: 600; text-decoration: none;"><?= htmlspecialchars($supportEmail ?? 'contact@abrarhasan.dev') ?></a>.
</div>
