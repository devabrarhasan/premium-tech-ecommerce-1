<?php
$num = $orderNumber ?? ($order['order_number'] ?? 'NX-2026-9810');
$trackUrl = ($storeUrl ?? 'http://localhost') . '/account/track-order?order_number=' . urlencode($num);
?>
<div style="margin-bottom: 20px;">
    <span style="background: #ECFDF5; color: #047857; border: 1px solid #A7F3D0; font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 9999px; text-transform: uppercase; letter-spacing: 0.5px;">
        ✓ Order Confirmed &bull; Queued for Fulfillment
    </span>
</div>

<h1 style="font-size: 22px; font-weight: 800; color: #0F172A; margin: 0 0 10px 0; letter-spacing: -0.02em;">
    Order Confirmed: #<?= htmlspecialchars($num) ?>
</h1>

<p style="margin: 0 0 20px 0; color: #334155; font-size: 14px; line-height: 1.65;">
    Thank you for choosing <?= htmlspecialchars($storeName ?? 'ubuyee') ?>, <strong style="color: #0F172A;"><?= htmlspecialchars($order['customer_name'] ?? 'Valued Customer') ?></strong>!<br>
    Your order has been confirmed and transferred to our central Dhaka fulfillment desk for serial allocation and inspection.
</p>

<!-- Order Metadata Card -->
<div class="info-box" style="margin-bottom: 24px; background: #F8FAFC; border: 1px solid #E2E8F0; border-left: 3px solid #EA580C;">
    <table width="100%" cellpadding="0" cellspacing="0" style="font-size: 13px;">
        <tr>
            <td style="color: #64748B; padding-bottom: 8px;">Order Reference:</td>
            <td align="right" style="color: #EA580C; font-weight: 700; font-family: monospace; font-size: 14px; padding-bottom: 8px;">#<?= htmlspecialchars($num) ?></td>
        </tr>
        <tr>
            <td style="color: #64748B; padding-bottom: 8px;">Payment Method:</td>
            <td align="right" style="color: #0F172A; font-weight: 600; padding-bottom: 8px; text-transform: uppercase;"><?= htmlspecialchars($order['payment_method'] ?? 'COD') ?></td>
        </tr>
        <tr>
            <td style="color: #64748B; padding-bottom: 8px;">Order Placement Date:</td>
            <td align="right" style="color: #334155; padding-bottom: 8px;"><?= htmlspecialchars($order['placed_at'] ?? date('d M Y, h:i A')) ?></td>
        </tr>
        <tr>
            <td style="color: #64748B;">Estimated Delivery:</td>
            <td align="right" style="color: #059669; font-weight: 600;">Same-Day / Next-Day Dhaka Direct</td>
        </tr>
    </table>
</div>

<!-- Itemized Hardware Allocation Table -->
<div style="margin-bottom: 24px; border: 1px solid #E2E8F0; border-radius: 10px; overflow: hidden;">
    <div style="background: #F8FAFC; padding: 12px 16px; border-bottom: 1px solid #E2E8F0; font-size: 12.5px; font-weight: 700; color: #0F172A; text-transform: uppercase; letter-spacing: 0.5px;">
        📦 Itemized Hardware Allocation
    </div>

    <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse: collapse; font-size: 13px;">
        <thead>
            <tr style="background: #FFFFFF; border-bottom: 1px solid #E2E8F0; color: #64748B; font-size: 11.5px; text-transform: uppercase; letter-spacing: 0.5px;">
                <th align="left" style="padding: 10px 16px;">Item Description</th>
                <th align="center" style="padding: 10px 8px; width: 60px;">Qty</th>
                <th align="right" style="padding: 10px 16px; width: 110px;">Price</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($orderItems)): ?>
                <?php foreach ($orderItems as $item): ?>
                    <tr style="border-bottom: 1px solid #F1F5F9; color: #334155;">
                        <td style="padding: 12px 16px;">
                            <strong style="color: #0F172A; font-size: 13.5px;"><?= htmlspecialchars($item['product_name'] ?? 'Product') ?></strong>
                            <?php if (!empty($item['variant_name'])): ?>
                                <div style="font-size: 11.5px; color: #64748B; margin-top: 2px;"><?= htmlspecialchars($item['variant_name']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td align="center" style="padding: 12px 8px; color: #64748B;"><?= (int) ($item['quantity'] ?? 1) ?></td>
                        <td align="right" style="padding: 12px 16px; font-weight: 600; color: #0F172A;">৳<?= number_format((float) ($item['price'] ?? 0), 2) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr style="border-bottom: 1px solid #F1F5F9; color: #334155;">
                    <td style="padding: 12px 16px;">
                        <strong style="color: #0F172A;">Flagship Tech Hardware Package</strong>
                        <div style="font-size: 11.5px; color: #64748B;">Certified Official Distributor Unit</div>
                    </td>
                    <td align="center" style="padding: 12px 8px; color: #64748B;">1</td>
                    <td align="right" style="padding: 12px 16px; font-weight: 600; color: #0F172A;">৳<?= number_format((float) ($order['total_amount'] ?? 0), 2) ?></td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Financial Totals -->
<div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 18px 22px; margin-bottom: 24px;">
    <table width="100%" cellpadding="0" cellspacing="0" style="font-size: 13px;">
        <?php if (isset($order['subtotal'])): ?>
        <tr>
            <td style="color: #64748B; padding-bottom: 8px;">Subtotal:</td>
            <td align="right" style="color: #334155; padding-bottom: 8px;">৳<?= number_format((float) $order['subtotal'], 2) ?></td>
        </tr>
        <?php endif; ?>
        <?php if (!empty($order['discount_amount']) && (float) $order['discount_amount'] > 0): ?>
        <tr>
            <td style="color: #DC2626; padding-bottom: 8px;">Coupon Discount:</td>
            <td align="right" style="color: #DC2626; font-weight: 600; padding-bottom: 8px;">-৳<?= number_format((float) $order['discount_amount'], 2) ?></td>
        </tr>
        <?php endif; ?>
        <?php if (isset($order['shipping_fee'])): ?>
        <tr>
            <td style="color: #64748B; padding-bottom: 8px;">Shipping Fee:</td>
            <td align="right" style="color: #334155; padding-bottom: 8px;">৳<?= number_format((float) $order['shipping_fee'], 2) ?></td>
        </tr>
        <?php endif; ?>
        <tr style="border-top: 2px solid #E2E8F0;">
            <td style="color: #0F172A; font-weight: 700; font-size: 15px; padding-top: 10px;">Grand Total:</td>
            <td align="right" style="color: #EA580C; font-weight: 900; font-size: 17px; padding-top: 10px;">৳<?= number_format((float) ($order['total_amount'] ?? 0), 2) ?></td>
        </tr>
    </table>
</div>

<!-- Delivery Destination Block -->
<div class="info-box" style="margin-bottom: 24px; background: #F8FAFC; border: 1px solid #E2E8F0;">
    <div style="font-weight: 700; color: #0F172A; font-size: 13px; margin-bottom: 6px;">
        📍 Delivery Destination:
    </div>
    <div style="color: #334155; font-size: 13px; line-height: 1.6;">
        <?= htmlspecialchars($order['shipping_address'] ?? 'Customer Delivery Address') ?><br>
        District: <?= htmlspecialchars($order['shipping_district'] ?? 'Dhaka') ?><br>
        <?php if (!empty($order['customer_phone'])): ?>
            Recipient Phone: <strong style="color: #0F172A;"><?= htmlspecialchars($order['customer_phone']) ?></strong>
        <?php endif; ?>
    </div>
</div>

<!-- Dashboard Live Tracking Link Button -->
<div style="text-align: center; margin: 30px 0 20px 0;">
    <a href="<?= htmlspecialchars($trackUrl) ?>" class="btn-primary" style="background: linear-gradient(135deg, #F97316 0%, #EA580C 100%); padding: 14px 38px; font-size: 14px; letter-spacing: 0.3px; color: #FFFFFF !important; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25);">
        Track Live Delivery on Dashboard &rarr;
    </a>
</div>
