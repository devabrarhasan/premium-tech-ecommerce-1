<?php
$num = $orderNumber ?? ($order['order_number'] ?? 'NX-2026-9810');
$cancelReason = !empty($reason) ? $reason : 'Order cancelled upon request / customer fulfillment update';
$catalogUrl = ($storeUrl ?? 'http://localhost') . '/shop';
?>
<div style="margin-bottom: 20px;">
    <span style="background: #FFF1F2; color: #BE123C; border: 1px solid #FECDD3; font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 9999px; text-transform: uppercase; letter-spacing: 0.5px;">
        ✕ Order Cancellation Notice
    </span>
</div>

<h1 style="font-size: 22px; font-weight: 800; color: #0F172A; margin: 0 0 10px 0; letter-spacing: -0.02em;">
    Order #<?= htmlspecialchars($num) ?> Has Been Cancelled
</h1>

<p style="margin: 0 0 20px 0; color: #334155; font-size: 14px; line-height: 1.65;">
    Dear <strong style="color: #0F172A;"><?= htmlspecialchars($order['customer_name'] ?? 'Valued Customer') ?></strong>,<br>
    We are writing to confirm that your order <strong style="color: #EA580C;">#<?= htmlspecialchars($num) ?></strong> has been cancelled.
</p>

<!-- Cancellation Detail Card -->
<div class="info-box" style="margin-bottom: 24px; border-left: 4px solid #EA580C; background: #F8FAFC; border: 1px solid #E2E8F0;">
    <div style="font-weight: 700; color: #0F172A; font-size: 13.5px; margin-bottom: 12px;">
        📋 Cancellation Particulars:
    </div>
    <table width="100%" cellpadding="0" cellspacing="0" style="font-size: 13px;">
        <tr>
            <td style="color: #64748B; padding-bottom: 8px;">Order Reference:</td>
            <td align="right" style="color: #0F172A; font-weight: 700; padding-bottom: 8px;">#<?= htmlspecialchars($num) ?></td>
        </tr>
        <tr>
            <td style="color: #64748B; padding-bottom: 8px;">Total Order Amount:</td>
            <td align="right" style="color: #DC2626; font-weight: 800; font-size: 14px; padding-bottom: 8px;">৳<?= number_format((float) ($order['total_amount'] ?? 0), 2) ?></td>
        </tr>
        <tr>
            <td style="color: #64748B; padding-bottom: 8px;">Payment Method:</td>
            <td align="right" style="color: #0F172A; font-weight: 600; padding-bottom: 8px; text-transform: uppercase;"><?= htmlspecialchars($order['payment_method'] ?? 'COD') ?></td>
        </tr>
        <tr>
            <td style="color: #64748B; padding-bottom: 8px;">Cancellation Reason:</td>
            <td align="right" style="color: #B45309; font-weight: 700; padding-bottom: 8px;"><?= htmlspecialchars($cancelReason) ?></td>
        </tr>
        <tr>
            <td style="color: #64748B;">Cancellation Timestamp:</td>
            <td align="right" style="color: #64748B;"><?= date('d M Y, h:i A') ?></td>
        </tr>
    </table>
</div>

<!-- Refund Policy & Escrow Settlement Info -->
<div class="info-box" style="background: #FFF7ED; border: 1px solid #FFEDD5; border-left: 4px solid #EA580C; margin-bottom: 24px; font-size: 13px; color: #9A3412; line-height: 1.65;">
    <strong style="color: #9A3412; display: block; margin-bottom: 6px; font-size: 13.5px;">🛡️ Official Refund &amp; Settlement Policy:</strong>
    <?php if (strtolower((string) ($order['payment_method'] ?? '')) === 'cod'): ?>
        Since your order was scheduled as <strong>Cash on Delivery (COD)</strong>, no payment was deducted and no financial balance is pending.
    <?php else: ?>
        If your order was prepaid via <strong>ZiniPay (bKash, Nagad, Cards)</strong>, the escrow hold has been released. The full purchase amount will reverse back to your originating account within <strong>3 to 5 business days</strong> per banking clearing house regulations.
    <?php endif; ?>
</div>

<p style="margin: 0 0 24px 0; color: #475569; font-size: 13px; line-height: 1.6;">
    If you did not initiate this cancellation or if you have any questions, our support concierge is standing by to assist you.
</p>

<!-- Action Button -->
<div style="text-align: center; margin: 28px 0 20px 0;">
    <a href="<?= htmlspecialchars($catalogUrl) ?>" class="btn-primary" style="background: linear-gradient(135deg, #F97316 0%, #EA580C 100%); padding: 14px 38px; font-size: 14px; letter-spacing: 0.3px; color: #FFFFFF !important; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25);">
        Explore Flagship Store Catalog &rarr;
    </a>
</div>
