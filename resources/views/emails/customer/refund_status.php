<?php
$num = $orderNumber ?? ($order['order_number'] ?? 'NX-2026-9810');
$customerName = $name ?? ($order['customer_name'] ?? 'Valued Customer');
$refundAmount = (float) ($amount ?? ($order['total_amount'] ?? 0));
$txnId = !empty($transactionId) ? $transactionId : 'ZINI_TXN_' . strtoupper(substr(md5($num), 0, 10));
$portalUrl = ($storeUrl ?? 'http://localhost') . '/account/returns?tab=refunded';
?>
<div style="margin-bottom: 20px;">
    <span style="background: #ECFDF5; color: #047857; border: 1px solid #A7F3D0; font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 9999px; text-transform: uppercase; letter-spacing: 0.5px;">
        💳 Refund Processed &bull; Settled
    </span>
</div>

<h1 style="font-size: 22px; font-weight: 800; color: #0F172A; margin: 0 0 12px 0; letter-spacing: -0.02em;">
    Refund Disbursed: Order #<?= htmlspecialchars($num) ?>
</h1>

<p style="margin: 0 0 18px 0; color: #334155; font-size: 14px; line-height: 1.65;">
    Dear <strong style="color: #0F172A;"><?= htmlspecialchars($customerName) ?></strong>,<br>
    Our accounts department has processed and released the refund for your order <strong style="color: #EA580C;">#<?= htmlspecialchars($num) ?></strong>.
</p>

<!-- Refund Particulars Card -->
<div class="info-box" style="margin-bottom: 24px; border-left: 4px solid #10B981; background: #F8FAFC; border: 1px solid #E2E8F0;">
    <div style="font-weight: 700; color: #0F172A; font-size: 13.5px; margin-bottom: 12px;">
        💰 Settlement Particulars &amp; Audit Reference:
    </div>
    <table width="100%" cellpadding="0" cellspacing="0" style="font-size: 13px;">
        <tr>
            <td style="color: #64748B; padding-bottom: 8px;">Order Reference:</td>
            <td align="right" style="color: #0F172A; font-weight: 700; padding-bottom: 8px;">#<?= htmlspecialchars($num) ?></td>
        </tr>
        <tr>
            <td style="color: #64748B; padding-bottom: 8px;">Disbursed Refund Amount:</td>
            <td align="right" style="color: #047857; font-weight: 900; font-size: 16px; padding-bottom: 8px;">৳<?= number_format($refundAmount, 2) ?></td>
        </tr>
        <tr>
            <td style="color: #64748B; padding-bottom: 8px;">Payment Method / Gateway:</td>
            <td align="right" style="color: #0F172A; font-weight: 600; padding-bottom: 8px; text-transform: uppercase;"><?= htmlspecialchars($order['payment_method'] ?? 'Online / Escrow') ?></td>
        </tr>
        <tr>
            <td style="color: #64748B; padding-bottom: 8px;">Transaction / Gateway ID:</td>
            <td align="right" style="color: #EA580C; font-family: monospace; font-weight: 800; font-size: 13px; padding-bottom: 8px;"><?= htmlspecialchars($txnId) ?></td>
        </tr>
        <?php if (!empty($proofNote)): ?>
        <tr>
            <td style="color: #64748B; padding-bottom: 8px;">Bank Audit Reference:</td>
            <td align="right" style="color: #334155; font-family: monospace; font-size: 12px; padding-bottom: 8px;"><?= htmlspecialchars($proofNote) ?></td>
        </tr>
        <?php endif; ?>
        <tr>
            <td style="color: #64748B;">Settlement Release Date:</td>
            <td align="right" style="color: #64748B;"><?= date('d M Y, h:i A') ?></td>
        </tr>
    </table>
</div>

<!-- Banking Timeline Box -->
<div class="info-box" style="background: #FFF7ED; border: 1px solid #FFEDD5; border-left: 3px solid #EA580C; font-size: 12.5px; color: #9A3412; line-height: 1.65; margin-bottom: 24px;">
    ℹ️ <strong>Banking &amp; MFS Clearance Timeline:</strong> Depending on your financial institution or mobile wallet provider (bKash, Nagad, Visa, Mastercard, AMEX), funds typically reflect in your account within <strong>1 to 5 business days</strong>.
</div>

<!-- Direct Link to /account/returns?tab=refunded -->
<div style="text-align: center; margin: 28px 0 22px 0;">
    <a href="<?= htmlspecialchars($portalUrl) ?>" class="btn-primary" style="background: linear-gradient(135deg, #059669 0%, #047857 100%); padding: 14px 38px; font-size: 14px; letter-spacing: 0.3px; color: #FFFFFF !important; box-shadow: 0 4px 14px rgba(5, 150, 105, 0.25);">
        View in Returns &amp; Refunds Portal &rarr;
    </a>
</div>

<div style="background: #F8FAFC; border: 1px solid #E2E8F0; padding: 14px 18px; border-radius: 8px; font-size: 12px; color: #64748B; line-height: 1.6;">
    💬 If this transaction is not reflected in your originating payment method within 5 working days, please reach out to our concierge at 
    <a href="mailto:<?= htmlspecialchars($supportEmail ?? 'contact@abrarhasan.dev') ?>" style="color: #EA580C; font-weight: 600; text-decoration: none;"><?= htmlspecialchars($supportEmail ?? 'contact@abrarhasan.dev') ?></a>.
</div>
