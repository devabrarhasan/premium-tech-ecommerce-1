<h1 style="font-size: 20px; font-weight: 700; color: #FFFFFF; margin: 0 0 16px 0;">
    Verify Your Email Address
</h1>

<p style="margin: 0 0 16px 0; color: #CBD5E1; font-size: 14px; line-height: 1.6;">
    Hello <?= htmlspecialchars($name ?? 'Customer') ?>,
</p>

<p style="margin: 0 0 20px 0; color: #CBD5E1; font-size: 14px; line-height: 1.6;">
    Thank you for choosing <?= htmlspecialchars($storeName ?? 'TechStore') ?>. Please verify your email address to ensure full account access, real-time dispatch tracking, and expedited checkout.
</p>

<div style="text-align: center; margin: 32px 0;">
    <a href="<?= htmlspecialchars($verificationUrl ?? '#') ?>" class="btn-primary">
        Verify Account Now &rarr;
    </a>
</div>

<div class="info-box" style="font-size: 12px; color: #94A3B8;">
    🔒 <strong>Security Notice:</strong> This verification link is valid for 24 hours. If you did not create an account on <?= htmlspecialchars($storeName ?? 'TechStore') ?>, please disregard this email.
</div>

<p style="margin: 20px 0 0 0; font-size: 12px; color: #64748B; word-break: break-all;">
    If the button above does not work, copy and paste this link into your browser:<br>
    <a href="<?= htmlspecialchars($verificationUrl ?? '#') ?>" style="color: #38BDF8;"><?= htmlspecialchars($verificationUrl ?? '#') ?></a>
</p>
