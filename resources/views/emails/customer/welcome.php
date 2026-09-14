<h1 style="font-size: 20px; font-weight: 700; color: #FFFFFF; margin: 0 0 16px 0;">
    Welcome to <?= htmlspecialchars($storeName ?? 'TechStore') ?>, <?= htmlspecialchars($name ?? 'Valued Customer') ?>!
</h1>

<p style="margin: 0 0 16px 0; color: #CBD5E1; font-size: 14px; line-height: 1.6;">
    Your customer account has been created successfully. You now have privileged access to curated computing workstations, esports peripherals, and studio acoustic monitoring hardware.
</p>

<div class="info-box">
    <div style="font-weight: 600; color: #38BDF8; font-size: 13px; margin-bottom: 8px;">
        🌟 Exclusive Customer Advantages:
    </div>
    <ul style="margin: 0; padding-left: 20px; color: #94A3B8; font-size: 13px; line-height: 1.6;">
        <li>100% genuine products backed by official manufacturer warranty.</li>
        <li>Rapid same-day dispatch and delivery across Dhaka metropolitan area.</li>
        <li>Instant escrow-protected digital checkout via ZiniPay (bKash, Nagad, Cards).</li>
        <li>30-day hardware replacement coverage on all flagship devices.</li>
    </ul>
</div>

<p style="margin: 0 0 24px 0; color: #CBD5E1; font-size: 14px;">
    Get started by configuring your workstation or browsing our newly seeded flagship inventory.
</p>

<div style="text-align: center; margin: 28px 0;">
    <a href="<?= htmlspecialchars($storeUrl ?? 'http://localhost') ?>/shop" class="btn-primary">
        Explore Flagship Hardware &rarr;
    </a>
</div>

<p style="margin: 24px 0 0 0; font-size: 12px; color: #64748B;">
    Need tailored hardware consultation? Reply directly to this email or contact our Dhaka engineering desk at 
    <a href="mailto:<?= htmlspecialchars($supportEmail ?? 'support@techstore.com') ?>" style="color: #38BDF8;"><?= htmlspecialchars($supportEmail ?? 'support@techstore.com') ?></a>.
</p>
