<div style="margin-bottom: 20px;">
    <span style="background: rgba(16, 185, 129, 0.15); color: #34D399; border: 1px solid rgba(16, 185, 129, 0.3); font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 9999px; text-transform: uppercase;">
        💰 Escrow Payment Captured
    </span>
</div>

<h1 style="font-size: 20px; font-weight: 700; color: #FFFFFF; margin: 0 0 8px 0;">
    Online Payment Verified for Order #<?= htmlspecialchars($orderNumber ?? '') ?>
</h1>

<p style="margin: 0 0 20px 0; color: #CBD5E1; font-size: 14px; line-height: 1.6;">
    An online customer payment of <strong style="color: #34D399;">৳<?= number_format((float) ($amount ?? 0), 2) ?></strong> has been captured and validated via ZiniPay digital escrow.
</p>

<!-- Transaction Summary Card -->
<div class="info-box" style="margin-bottom: 24px;">
    <table width="100%" cellpadding="0" cellspacing="0" style="font-size: 13px;">
        <tr>
            <td style="color: #94A3B8; padding-bottom: 6px;">Order Number:</td>
            <td align="right" style="color: #FFFFFF; font-weight: 600; padding-bottom: 6px;">#<?= htmlspecialchars($orderNumber ?? '') ?></td>
        </tr>
        <tr>
            <td style="color: #94A3B8; padding-bottom: 6px;">Customer Name:</td>
            <td align="right" style="color: #FFFFFF; font-weight: 600; padding-bottom: 6px;"><?= htmlspecialchars($order['customer_name'] ?? 'N/A') ?></td>
        </tr>
        <tr>
            <td style="color: #94A3B8; padding-bottom: 6px;">ZiniPay Txn ID:</td>
            <td align="right" style="color: #38BDF8; font-family: monospace; font-weight: 700; padding-bottom: 6px;"><?= htmlspecialchars($transactionId ?? 'N/A') ?></td>
        </tr>
        <tr style="border-top: 1px solid rgba(255, 255, 255, 0.1);">
            <td style="color: #FFFFFF; font-weight: 700; padding-top: 8px;">Captured Amount:</td>
            <td align="right" style="color: #34D399; font-weight: 800; font-size: 15px; padding-top: 8px;">৳<?= number_format((float) ($amount ?? 0), 2) ?></td>
        </tr>
    </table>
</div>

<p style="margin: 0 0 24px 0; color: #CBD5E1; font-size: 14px; line-height: 1.6;">
    Order status has automatically updated to <strong>Paid &bull; Confirmed</strong> and line item inventory has been deducted.
</p>

<div style="text-align: center; margin: 28px 0 16px 0;">
    <a href="<?= htmlspecialchars($storeUrl ?? 'http://localhost') ?>/admin/orders/<?= (int) ($order['id'] ?? 0) ?>" class="btn-primary">
        Review in Admin Fulfillment Console &rarr;
    </a>
</div>
