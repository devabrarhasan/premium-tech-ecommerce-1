<div style="margin-bottom: 20px;">
    <span style="background: #ECFDF5; color: #047857; border: 1px solid #A7F3D0; font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 9999px; text-transform: uppercase; letter-spacing: 0.5px;">
        ✓ Payment Verified &bull; Escrow Secured
    </span>
</div>

<h1 style="font-size: 22px; font-weight: 800; color: #0F172A; margin: 0 0 10px 0; letter-spacing: -0.02em;">
    Payment Received &amp; Confirmed!
</h1>

<p style="margin: 0 0 20px 0; color: #334155; font-size: 14px; line-height: 1.65;">
    Dear <strong style="color: #0F172A;"><?= htmlspecialchars($order['customer_name'] ?? 'Customer') ?></strong>,<br>
    Your electronic payment of <strong style="color: #047857;">৳<?= number_format((float) ($amount ?? 0), 2) ?></strong> for Order <strong style="color: #EA580C;">#<?= htmlspecialchars($orderNumber ?? '') ?></strong> has been validated and settled into our escrow vault.
</p>

<!-- Transaction Receipt Card -->
<div class="info-box" style="margin-bottom: 24px; border-left: 4px solid #10B981; background: #F8FAFC; border: 1px solid #E2E8F0;">
    <div style="font-weight: 700; color: #065F46; font-size: 13.5px; margin-bottom: 12px;">
        🧾 Electronic Payment Receipt:
    </div>
    <table width="100%" cellpadding="0" cellspacing="0" style="font-size: 13px;">
        <tr>
            <td style="color: #64748B; padding-bottom: 8px;">Order Number:</td>
            <td align="right" style="color: #EA580C; font-weight: 700; font-family: monospace; font-size: 14px; padding-bottom: 8px;">#<?= htmlspecialchars($orderNumber ?? '') ?></td>
        </tr>
        <tr>
            <td style="color: #64748B; padding-bottom: 8px;">Transaction ID:</td>
            <td align="right" style="color: #0F172A; font-family: monospace; font-weight: 600; padding-bottom: 8px;"><?= htmlspecialchars($transactionId ?? 'N/A') ?></td>
        </tr>
        <tr>
            <td style="color: #64748B; padding-bottom: 8px;">Payment Gateway:</td>
            <td align="right" style="color: #334155; font-weight: 600; padding-bottom: 8px;">ZiniPay Digital Escrow (bKash/Nagad/Card)</td>
        </tr>
        <tr>
            <td style="color: #64748B; padding-bottom: 8px;">Payment Timestamp:</td>
            <td align="right" style="color: #64748B; padding-bottom: 8px;"><?= date('d M Y, h:i A') ?></td>
        </tr>
        <tr style="border-top: 2px solid #E2E8F0;">
            <td style="color: #0F172A; font-weight: 700; font-size: 15px; padding-top: 10px;">Total Paid:</td>
            <td align="right" style="color: #047857; font-weight: 900; font-size: 17px; padding-top: 10px;">৳<?= number_format((float) ($amount ?? 0), 2) ?></td>
        </tr>
    </table>
</div>

<p style="margin: 0 0 24px 0; color: #475569; font-size: 13.5px; line-height: 1.6;">
    Your order has entered priority fulfillment. Our technician team will conduct quality verification tests prior to boxing and dispatch.
</p>

<div style="text-align: center; margin: 28px 0 16px 0;">
    <a href="<?= htmlspecialchars($storeUrl ?? 'http://localhost') ?>/account/orders/<?= urlencode($orderNumber ?? '') ?>" class="btn-primary" style="background: linear-gradient(135deg, #F97316 0%, #EA580C 100%); padding: 14px 38px; font-size: 14px; letter-spacing: 0.3px; color: #FFFFFF !important; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25);">
        View Order in Dashboard &rarr;
    </a>
</div>
