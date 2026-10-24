<div style="margin-bottom: 20px;">
    <span style="background: #ECFDF5; color: #047857; border: 1px solid #A7F3D0; font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 9999px; text-transform: uppercase; letter-spacing: 0.5px;">
        💰 Escrow Payment Captured
    </span>
</div>

<h1 style="font-size: 22px; font-weight: 800; color: #0F172A; margin: 0 0 10px 0; letter-spacing: -0.02em;">
    Online Payment Verified for Order #<?= htmlspecialchars($orderNumber ?? '') ?>
</h1>

<p style="margin: 0 0 20px 0; color: #334155; font-size: 14px; line-height: 1.65;">
    An online customer payment of <strong style="color: #047857;">৳<?= number_format((float) ($amount ?? 0), 2) ?></strong> has been captured and validated via ZiniPay digital escrow for Order <strong style="color: #EA580C;">#<?= htmlspecialchars($orderNumber ?? '') ?></strong>.
</p>

<!-- Transaction Summary Card -->
<div class="info-box" style="margin-bottom: 24px; border-left: 4px solid #10B981; background: #F8FAFC; border: 1px solid #E2E8F0;">
    <div style="font-weight: 700; color: #065F46; font-size: 13.5px; margin-bottom: 12px;">
        🧾 Escrow Transaction Ledger:
    </div>
    <table width="100%" cellpadding="0" cellspacing="0" style="font-size: 13px;">
        <tr>
            <td style="color: #64748B; padding-bottom: 8px;">Order Number:</td>
            <td align="right" style="color: #EA580C; font-weight: 700; font-family: monospace; font-size: 14px; padding-bottom: 8px;">#<?= htmlspecialchars($orderNumber ?? '') ?></td>
        </tr>
        <tr>
            <td style="color: #64748B; padding-bottom: 8px;">Customer Name:</td>
            <td align="right" style="color: #0F172A; font-weight: 600; padding-bottom: 8px;"><?= htmlspecialchars($order['customer_name'] ?? 'N/A') ?></td>
        </tr>
        <tr>
            <td style="color: #64748B; padding-bottom: 8px;">ZiniPay Txn ID:</td>
            <td align="right" style="color: #0F172A; font-family: monospace; font-weight: 600; padding-bottom: 8px;"><?= htmlspecialchars($transactionId ?? 'N/A') ?></td>
        </tr>
        <tr style="border-top: 2px solid #E2E8F0;">
            <td style="color: #0F172A; font-weight: 700; font-size: 15px; padding-top: 10px;">Captured Amount:</td>
            <td align="right" style="color: #047857; font-weight: 900; font-size: 17px; padding-top: 10px;">৳<?= number_format((float) ($amount ?? 0), 2) ?></td>
        </tr>
    </table>
</div>

<p style="margin: 0 0 24px 0; color: #475569; font-size: 13.5px; line-height: 1.6;">
    Order status has automatically updated to <strong>Paid &bull; Confirmed</strong> and line item inventory has been deducted.
</p>

<div style="text-align: center; margin: 30px 0 16px 0;">
    <a href="<?= htmlspecialchars($storeUrl ?? 'http://localhost') ?>/admin/orders/<?= (int) ($order['id'] ?? 0) ?>" class="btn-primary" style="background: linear-gradient(135deg, #F97316 0%, #EA580C 100%); padding: 14px 38px; font-size: 14px; letter-spacing: 0.3px; color: #FFFFFF !important; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25);">
        Review in Admin Fulfillment Console &rarr;
    </a>
</div>
