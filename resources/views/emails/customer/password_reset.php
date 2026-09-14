<h1 style="font-size: 20px; font-weight: 700; color: #FFFFFF; margin: 0 0 16px 0;">
    Reset Your Account Password
</h1>

<p style="margin: 0 0 16px 0; color: #CBD5E1; font-size: 14px; line-height: 1.6;">
    Hello <?= htmlspecialchars($name ?? 'Customer') ?>,
</p>

<p style="margin: 0 0 20px 0; color: #CBD5E1; font-size: 14px; line-height: 1.6;">
    We received a request to reset your <?= htmlspecialchars($storeName ?? 'TechStore') ?> account password. Click the button below to choose a new secure password:
</p>

<div style="text-align: center; margin: 32px 0;">
    <a href="<?= htmlspecialchars($resetUrl ?? '#') ?>" class="btn-primary">
        Reset Account Password &rarr;
    </a>
</div>

<div class="info-box" style="font-size: 12px; color: #94A3B8;">
    🔒 <strong>Security Warning:</strong> This password reset link expires in 60 minutes. If you did not request a password reset, your account credentials remain secure and you can safely disregard this email.
</div>

<p style="margin: 20px 0 0 0; font-size: 12px; color: #64748B; word-break: break-all;">
    Direct reset link:<br>
    <a href="<?= htmlspecialchars($resetUrl ?? '#') ?>" style="color: #38BDF8;"><?= htmlspecialchars($resetUrl ?? '#') ?></a>
</p>
