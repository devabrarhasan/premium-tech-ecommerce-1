<div style="margin-bottom: 20px;">
    <span style="background: #FFF7ED; color: #EA580C; border: 1px solid #FFEDD5; font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 9999px; text-transform: uppercase; letter-spacing: 0.5px;">
        ⚡ Admin Alert &bull; New Order Placed
    </span>
</div>

<h1 style="font-size: 22px; font-weight: 800; color: #0F172A; margin: 0 0 10px 0; letter-spacing: -0.02em;">
    New Customer Order: #<?= htmlspecialchars($orderNumber ?? '') ?>
</h1>

<p style="margin: 0 0 20px 0; color: #334155; font-size: 14px; line-height: 1.65;">
    A new order has been submitted on the storefront. Total order value: <strong style="color: #EA580C;">৳<?= number_format((float) ($order['total_amount'] ?? 0), 2) ?></strong>.
</p>

<!-- Order Metadata Card -->
<div class="info-box" style="margin-bottom: 24px; border-left: 4px solid #EA580C; background: #F8FAFC; border: 1px solid #E2E8F0;">
    <table width="100%" cellpadding="0" cellspacing="0" style="font-size: 13px;">
        <tr>
            <td style="color: #64748B; padding-bottom: 8px;">Customer Name:</td>
            <td align="right" style="color: #0F172A; font-weight: 600; padding-bottom: 8px;"><?= htmlspecialchars($order['customer_name'] ?? 'N/A') ?></td>
        </tr>
        <tr>
            <td style="color: #64748B; padding-bottom: 8px;">Contact Phone:</td>
            <td align="right" style="color: #0F172A; font-weight: 600; padding-bottom: 8px;"><?= htmlspecialchars($order['customer_phone'] ?? 'N/A') ?></td>
        </tr>
        <tr>
            <td style="color: #64748B; padding-bottom: 8px;">Delivery District:</td>
            <td align="right" style="color: #334155; font-weight: 600; padding-bottom: 8px;"><?= htmlspecialchars($order['shipping_district'] ?? 'Dhaka') ?></td>
        </tr>
        <tr>
            <td style="color: #64748B; padding-bottom: 8px;">Payment Method:</td>
            <td align="right" style="color: #B45309; font-weight: 700; padding-bottom: 8px; text-transform: uppercase;"><?= htmlspecialchars($order['payment_method'] ?? 'COD') ?></td>
        </tr>
        <tr style="border-top: 2px solid #E2E8F0;">
            <td style="color: #0F172A; font-weight: 700; font-size: 15px; padding-top: 10px;">Order Grand Total:</td>
            <td align="right" style="color: #EA580C; font-weight: 900; font-size: 17px; padding-top: 10px;">৳<?= number_format((float) ($order['total_amount'] ?? 0), 2) ?></td>
        </tr>
    </table>
</div>

<div style="text-align: center; margin: 30px 0 16px 0;">
    <a href="<?= htmlspecialchars($storeUrl ?? 'http://localhost') ?>/admin/orders/<?= (int) ($order['id'] ?? 0) ?>" class="btn-primary" style="background: linear-gradient(135deg, #F97316 0%, #EA580C 100%); padding: 14px 38px; font-size: 14px; letter-spacing: 0.3px; color: #FFFFFF !important; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25);">
        Inspect Order &amp; Allocate Stock &rarr;
    </a>
</div>
