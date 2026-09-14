<div style="margin-bottom: 20px;">
    <span style="background: rgba(16, 185, 129, 0.15); color: #34D399; border: 1px solid rgba(16, 185, 129, 0.3); font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 9999px; text-transform: uppercase;">
        ✓ Delivery Completed
    </span>
</div>

<h1 style="font-size: 20px; font-weight: 700; color: #FFFFFF; margin: 0 0 8px 0;">
    Your Package Has Been Handed Over!
</h1>

<p style="margin: 0 0 20px 0; color: #CBD5E1; font-size: 14px; line-height: 1.6;">
    Dear <?= htmlspecialchars($order['customer_name'] ?? 'Customer') ?>, our courier partner has confirmed the successful handover of Order <strong style="color: #38BDF8;">#<?= htmlspecialchars($orderNumber ?? '') ?></strong>.
</p>

<!-- Warranty Card -->
<div class="info-box">
    <div style="font-weight: 600; color: #34D399; font-size: 13px; margin-bottom: 8px;">
        🛡️ 30-Day Hardware Replacement Guarantee
    </div>
    <p style="margin: 0; color: #94A3B8; font-size: 13px; line-height: 1.5;">
        Your flagship hardware is protected under our official distributor warranty and 30-day no-hassle replacement coverage. Please retain your original box and invoice for warranty registration.
    </p>
</div>

<p style="margin: 24px 0 20px 0; color: #CBD5E1; font-size: 14px; line-height: 1.6;">
    How is your new gear performing? We'd love to hear your feedback and benchmark results.
</p>

<div style="text-align: center; margin: 28px 0 16px 0;">
    <a href="<?= htmlspecialchars($storeUrl ?? 'http://localhost') ?>/account/reviews" class="btn-primary">
        Write a Product Review &rarr;
    </a>
</div>

<p style="margin: 24px 0 0 0; font-size: 12px; color: #64748B;">
    Encountered an issue or need driver assistance? Contact our technical team anytime at 
    <a href="mailto:<?= htmlspecialchars($supportEmail ?? 'support@techstore.com') ?>" style="color: #38BDF8;"><?= htmlspecialchars($supportEmail ?? 'support@techstore.com') ?></a>.
</p>
