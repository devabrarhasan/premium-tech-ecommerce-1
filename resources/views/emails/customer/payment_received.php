<div style="margin-bottom: 20px;">
    <span style="background: rgba(16, 185, 129, 0.15); color: #34D399; border: 1px solid rgba(16, 185, 129, 0.3); font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 9999px; text-transform: uppercase;">
        ✓ Payment Verified &bull; Escrow Secured
    </span>
</div>

<h1 style="font-size: 20px; font-weight: 700; color: #FFFFFF; margin: 0 0 8px 0;">
    We've received your payment!
</h1>

<p style="margin: 0 0 20px 0; color: #CBD5E1; font-size: 14px; line-height: 1.6;">
    Dear <?= htmlspecialchars($order['customer_name'] ?? 'Customer') ?>, your electronic payment of <strong style="color: #38BDF8;">৳<?= number_format((float) ($amount ?? 0), 2) ?></strong> for Order <strong style="color: #FFF;">#<?= htmlspecialchars($orderNumber ?? '') ?></strong> has been verified successfully.
</p>

<!-- Transaction Receipt Card -->
<div class="info-box" style="margin-bottom: 24px;">
    <div style="font-weight: 600; color: #38BDF8; font-size: 13px; margin-bottom: 12px;">
        🧾 Electronic Payment Receipt
    </div>
    <table width="100%" cellpadding="0" cellspacing="0" style="font-size: 13px;">
        <tr>
            <td style="color: #94A3B8; padding-bottom: 6px;">Order Number:</td>
            <td align="right" style="color: #FFFFFF; font-weight: 600; padding-bottom: 6px;">#<?= htmlspecialchars($orderNumber ?? '') ?></td>
        </tr>
        <tr>
            <td style="color: #94A3B8; padding-bottom: 6px;">Transaction ID:</td>
            <td align="right" style="color: #FFFFFF; font-family: monospace; font-weight: 600; padding-bottom: 6px;"><?= htmlspecialchars($transactionId ?? 'N/A') ?></td>
        </tr>
        <tr>
            <td style="color: #94A3B8; padding-bottom: 6px;">Gateway:</td>
            <td align="right" style="color: #FFFFFF; padding-bottom: 6px;">ZiniPay Digital Escrow (bKash/Nagad/Card)</td>
        </tr>
        <tr>
            <td style="color: #94A3B8; padding-bottom: 6px;">Payment Time:</td>
            <td align="right" style="color: #FFFFFF; padding-bottom: 6px;"><?= date('d M Y, h:i A') ?></td>
        </tr>
        <tr style="border-top: 1px solid rgba(255, 255, 255, 0.1);">
            <td style="color: #FFFFFF; font-weight: 700; padding-top: 8px;">Total Paid:</td>
            <td align="right" style="color: #34D399; font-weight: 800; font-size: 15px; padding-top: 8px;">৳<?= number_format((float) ($amount ?? 0), 2) ?></td>
        </tr>
    </table>
</div>

<p style="margin: 0 0 24px 0; color: #CBD5E1; font-size: 14px; line-height: 1.6;">
    Your order has entered priority fulfillment. Our technician team will conduct quality verification tests prior to boxing and dispatch.
</p>

<div style="text-align: center; margin: 28px 0 16px 0;">
    <a href="<?= htmlspecialchars($storeUrl ?? 'http://localhost') ?>/account/orders/<?= urlencode($orderNumber ?? '') ?>" class="btn-primary">
        View Order in Dashboard &rarr;
    </a>
</div>
