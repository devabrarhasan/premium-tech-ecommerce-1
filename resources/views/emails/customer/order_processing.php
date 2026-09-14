<div style="margin-bottom: 20px;">
    <span style="background: rgba(56, 189, 248, 0.15); color: #38BDF8; border: 1px solid rgba(56, 189, 248, 0.3); font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 9999px; text-transform: uppercase;">
        ⚡ Fulfillment Stage: Processing
    </span>
</div>

<h1 style="font-size: 20px; font-weight: 700; color: #FFFFFF; margin: 0 0 8px 0;">
    Your Hardware is Being Prepared
</h1>

<p style="margin: 0 0 20px 0; color: #CBD5E1; font-size: 14px; line-height: 1.6;">
    Hello <?= htmlspecialchars($order['customer_name'] ?? 'Customer') ?>, your order <strong style="color: #38BDF8;">#<?= htmlspecialchars($orderNumber ?? '') ?></strong> has transitioned to the fulfillment pipeline.
</p>

<!-- Process Highlights -->
<div class="info-box">
    <div style="font-weight: 600; color: #FFFFFF; font-size: 13px; margin-bottom: 8px;">
        ⚙️ What is happening right now:
    </div>
    <ul style="margin: 0; padding-left: 20px; color: #94A3B8; font-size: 13px; line-height: 1.6;">
        <li>Physical inventory allocated and serial numbers scanned.</li>
        <li>Authenticity seals verified against distributor databases.</li>
        <li>Electrostatic-safe antistatic packaging applied for courier transit.</li>
    </ul>
</div>

<p style="margin: 0 0 24px 0; color: #CBD5E1; font-size: 14px; line-height: 1.6;">
    Once our dispatch courier accepts the shipment, you will receive an automated tracking notification with real-time delivery milestones.
</p>

<div style="text-align: center; margin: 28px 0 16px 0;">
    <a href="<?= htmlspecialchars($storeUrl ?? 'http://localhost') ?>/track-order?order_number=<?= urlencode($orderNumber ?? '') ?>" class="btn-primary">
        Track Order Timeline &rarr;
    </a>
</div>
