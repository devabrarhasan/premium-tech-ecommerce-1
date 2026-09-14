<div style="margin-bottom: 20px;">
    <span style="background: rgba(16, 185, 129, 0.15); color: #34D399; border: 1px solid rgba(16, 185, 129, 0.3); font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 9999px; text-transform: uppercase;">
        ✓ Order Placed Successfully
    </span>
</div>

<h1 style="font-size: 20px; font-weight: 700; color: #FFFFFF; margin: 0 0 8px 0;">
    Thank you for your order, <?= htmlspecialchars($order['customer_name'] ?? 'Customer') ?>!
</h1>

<p style="margin: 0 0 20px 0; color: #CBD5E1; font-size: 14px; line-height: 1.6;">
    Your order <strong style="color: #38BDF8;">#<?= htmlspecialchars($orderNumber ?? '') ?></strong> has been received and is queued for fulfillment by our operations team.
</p>

<!-- Order Metadata Card -->
<div class="info-box" style="margin-bottom: 24px;">
    <table width="100%" cellpadding="0" cellspacing="0" style="font-size: 13px;">
        <tr>
            <td style="color: #94A3B8; padding-bottom: 6px;">Order Number:</td>
            <td align="right" style="color: #FFFFFF; font-weight: 600; padding-bottom: 6px;">#<?= htmlspecialchars($orderNumber ?? '') ?></td>
        </tr>
        <tr>
            <td style="color: #94A3B8; padding-bottom: 6px;">Payment Method:</td>
            <td align="right" style="color: #FFFFFF; font-weight: 600; padding-bottom: 6px; text-transform: uppercase;"><?= htmlspecialchars($order['payment_method'] ?? 'COD') ?></td>
        </tr>
        <tr>
            <td style="color: #94A3B8;">Estimated Delivery:</td>
            <td align="right" style="color: #34D399; font-weight: 600;">Same-Day / Next-Day Dhaka Direct</td>
        </tr>
    </table>
</div>

<!-- Itemized Hardware Summary -->
<h2 style="font-size: 14px; font-weight: 600; color: #FFFFFF; margin: 0 0 12px 0; text-transform: uppercase; letter-spacing: 0.5px;">
    Itemized Hardware Allocation
</h2>

<table width="100%" cellpadding="0" cellspacing="0" style="border-collapse: collapse; margin-bottom: 24px; font-size: 13px;">
    <thead>
        <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.1); color: #94A3B8;">
            <th align="left" style="padding: 8px 0;">Item Description</th>
            <th align="center" style="padding: 8px 0; width: 60px;">Qty</th>
            <th align="right" style="padding: 8px 0; width: 100px;">Price</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($orderItems)): ?>
            <?php foreach ($orderItems as $item): ?>
                <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.05); color: #E2E8F0;">
                    <td style="padding: 10px 0;">
                        <strong style="color: #FFF;"><?= htmlspecialchars($item['product_name'] ?? 'Product') ?></strong>
                        <?php if (!empty($item['variant_name'])): ?>
                            <div style="font-size: 11px; color: #94A3B8;"><?= htmlspecialchars($item['variant_name']) ?></div>
                        <?php endif; ?>
                    </td>
                    <td align="center" style="padding: 10px 0; color: #94A3B8;"><?= (int) ($item['quantity'] ?? 1) ?></td>
                    <td align="right" style="padding: 10px 0; font-weight: 500;">৳<?= number_format((float) ($item['price'] ?? 0), 2) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.05); color: #E2E8F0;">
                <td style="padding: 10px 0;" colspan="2">Premium Tech Hardware Package</td>
                <td align="right" style="padding: 10px 0;">৳<?= number_format((float) ($order['total_amount'] ?? 0), 2) ?></td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<!-- Financial Totals -->
<div style="background: rgba(0, 0, 0, 0.25); border-radius: 8px; padding: 16px 20px; margin-bottom: 24px;">
    <table width="100%" cellpadding="0" cellspacing="0" style="font-size: 13px;">
        <?php if (isset($order['subtotal'])): ?>
        <tr>
            <td style="color: #94A3B8; padding-bottom: 6px;">Subtotal:</td>
            <td align="right" style="color: #E2E8F0; padding-bottom: 6px;">৳<?= number_format((float) $order['subtotal'], 2) ?></td>
        </tr>
        <?php endif; ?>
        <?php if (!empty($order['discount_amount']) && (float) $order['discount_amount'] > 0): ?>
        <tr>
            <td style="color: #F87171; padding-bottom: 6px;">Coupon Discount:</td>
            <td align="right" style="color: #F87171; padding-bottom: 6px;">-৳<?= number_format((float) $order['discount_amount'], 2) ?></td>
        </tr>
        <?php endif; ?>
        <?php if (isset($order['shipping_fee'])): ?>
        <tr>
            <td style="color: #94A3B8; padding-bottom: 6px;">Shipping:</td>
            <td align="right" style="color: #E2E8F0; padding-bottom: 6px;">৳<?= number_format((float) $order['shipping_fee'], 2) ?></td>
        </tr>
        <?php endif; ?>
        <tr style="border-top: 1px solid rgba(255, 255, 255, 0.1);">
            <td style="color: #FFFFFF; font-weight: 700; font-size: 15px; padding-top: 10px;">Total Amount:</td>
            <td align="right" style="color: #38BDF8; font-weight: 800; font-size: 16px; padding-top: 10px;">৳<?= number_format((float) ($order['total_amount'] ?? 0), 2) ?></td>
        </tr>
    </table>
</div>

<!-- Delivery Address -->
<div class="info-box">
    <div style="font-weight: 600; color: #FFFFFF; font-size: 13px; margin-bottom: 6px;">
        📍 Delivery Destination:
    </div>
    <div style="color: #CBD5E1; font-size: 13px; line-height: 1.5;">
        <?= htmlspecialchars($order['shipping_address'] ?? 'Customer Address') ?><br>
        District: <?= htmlspecialchars($order['shipping_district'] ?? 'Dhaka') ?><br>
        Phone: <?= htmlspecialchars($order['customer_phone'] ?? '') ?>
    </div>
</div>

<div style="text-align: center; margin: 32px 0 16px 0;">
    <a href="<?= htmlspecialchars($storeUrl ?? 'http://localhost') ?>/track-order?order_number=<?= urlencode($orderNumber ?? '') ?>" class="btn-primary">
        Track Live Delivery Status &rarr;
    </a>
</div>
