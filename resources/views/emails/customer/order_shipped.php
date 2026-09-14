<div style="margin-bottom: 20px;">
    <span style="background: rgba(245, 158, 11, 0.15); color: #FBBF24; border: 1px solid rgba(245, 158, 11, 0.3); font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 9999px; text-transform: uppercase;">
        🚀 En Route &bull; Dispatched
    </span>
</div>

<h1 style="font-size: 20px; font-weight: 700; color: #FFFFFF; margin: 0 0 8px 0;">
    Your Hardware is on the Way!
</h1>

<p style="margin: 0 0 20px 0; color: #CBD5E1; font-size: 14px; line-height: 1.6;">
    Dear <?= htmlspecialchars($order['customer_name'] ?? 'Customer') ?>, your order <strong style="color: #38BDF8;">#<?= htmlspecialchars($orderNumber ?? '') ?></strong> has been dispatched from our central Dhaka distribution hub.
</p>

<!-- Shipping Details Card -->
<div class="info-box" style="margin-bottom: 24px;">
    <div style="font-weight: 600; color: #FBBF24; font-size: 13px; margin-bottom: 12px;">
        📦 Dispatch &amp; Tracking Information
    </div>
    <table width="100%" cellpadding="0" cellspacing="0" style="font-size: 13px;">
        <tr>
            <td style="color: #94A3B8; padding-bottom: 6px;">Carrier Partner:</td>
            <td align="right" style="color: #FFFFFF; font-weight: 600; padding-bottom: 6px;"><?= htmlspecialchars($carrier ?? 'Steadfast Express / Dhaka Direct') ?></td>
        </tr>
        <tr>
            <td style="color: #94A3B8; padding-bottom: 6px;">Consignment / Tracking:</td>
            <td align="right" style="color: #38BDF8; font-family: monospace; font-weight: 700; padding-bottom: 6px;"><?= htmlspecialchars($trackingNumber ?: 'DHAKA-DIRECT-' . strtoupper(substr(md5($orderNumber ?? ''), 0, 8))) ?></td>
        </tr>
        <tr>
            <td style="color: #94A3B8; padding-bottom: 6px;">Delivery Destination:</td>
            <td align="right" style="color: #FFFFFF; padding-bottom: 6px;"><?= htmlspecialchars($order['shipping_district'] ?? 'Dhaka') ?></td>
        </tr>
        <tr>
            <td style="color: #94A3B8;">Contact Number:</td>
            <td align="right" style="color: #FFFFFF; font-weight: 600;"><?= htmlspecialchars($order['customer_phone'] ?? '') ?></td>
        </tr>
    </table>
</div>

<div class="info-box" style="background: rgba(30, 41, 59, 0.5); font-size: 12px; color: #94A3B8; line-height: 1.6;">
    💡 <strong>Courier Tip:</strong> Please keep your registered phone active. Our delivery rider will call you prior to arriving at your delivery location.
</div>

<div style="text-align: center; margin: 32px 0 16px 0;">
    <a href="<?= htmlspecialchars($storeUrl ?? 'http://localhost') ?>/track-order?order_number=<?= urlencode($orderNumber ?? '') ?>" class="btn-primary">
        Track Live Delivery Milestone &rarr;
    </a>
</div>
