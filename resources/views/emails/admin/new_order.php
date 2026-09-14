<div style="margin-bottom: 20px;">
    <span style="background: rgba(37, 99, 235, 0.15); color: #60A5FA; border: 1px solid rgba(37, 99, 235, 0.3); font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 9999px; text-transform: uppercase;">
        ⚡ Admin Alert &bull; New Order Placed
    </span>
</div>

<h1 style="font-size: 20px; font-weight: 700; color: #FFFFFF; margin: 0 0 8px 0;">
    New Customer Order: #<?= htmlspecialchars($orderNumber ?? '') ?>
</h1>

<p style="margin: 0 0 20px 0; color: #CBD5E1; font-size: 14px; line-height: 1.6;">
    A new order has been submitted on the storefront. Total order value: <strong style="color: #38BDF8;">৳<?= number_format((float) ($order['total_amount'] ?? 0), 2) ?></strong>.
</p>

<!-- Order Metadata Card -->
<div class="info-box" style="margin-bottom: 24px;">
    <table width="100%" cellpadding="0" cellspacing="0" style="font-size: 13px;">
        <tr>
            <td style="color: #94A3B8; padding-bottom: 6px;">Customer Name:</td>
            <td align="right" style="color: #FFFFFF; font-weight: 600; padding-bottom: 6px;"><?= htmlspecialchars($order['customer_name'] ?? 'N/A') ?></td>
        </tr>
        <tr>
            <td style="color: #94A3B8; padding-bottom: 6px;">Contact Phone:</td>
            <td align="right" style="color: #FFFFFF; font-weight: 600; padding-bottom: 6px;"><?= htmlspecialchars($order['customer_phone'] ?? 'N/A') ?></td>
        </tr>
        <tr>
            <td style="color: #94A3B8; padding-bottom: 6px;">Delivery District:</td>
            <td align="right" style="color: #FFFFFF; font-weight: 600; padding-bottom: 6px;"><?= htmlspecialchars($order['shipping_district'] ?? 'Dhaka') ?></td>
        </tr>
        <tr>
            <td style="color: #94A3B8; padding-bottom: 6px;">Payment Method:</td>
            <td align="right" style="color: #FBBF24; font-weight: 600; padding-bottom: 6px; text-transform: uppercase;"><?= htmlspecialchars($order['payment_method'] ?? 'COD') ?></td>
        </tr>
        <tr style="border-top: 1px solid rgba(255, 255, 255, 0.1);">
            <td style="color: #FFFFFF; font-weight: 700; padding-top: 8px;">Order Grand Total:</td>
            <td align="right" style="color: #38BDF8; font-weight: 800; font-size: 15px; padding-top: 8px;">৳<?= number_format((float) ($order['total_amount'] ?? 0), 2) ?></td>
        </tr>
    </table>
</div>

<div style="text-align: center; margin: 32px 0 16px 0;">
    <a href="<?= htmlspecialchars($storeUrl ?? 'http://localhost') ?>/admin/orders/<?= (int) ($order['id'] ?? 0) ?>" class="btn-primary">
        Inspect Order &amp; Allocate Stock &rarr;
    </a>
</div>
