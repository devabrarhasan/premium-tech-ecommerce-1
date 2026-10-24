<div style="margin-bottom: 20px;">
    <span style="background: #FFF7ED; color: #EA580C; border: 1px solid #FFEDD5; font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 9999px; text-transform: uppercase; letter-spacing: 0.5px;">
        🔐 Security Access Recovery
    </span>
</div>

<h1 style="font-size: 22px; font-weight: 800; color: #0F172A; margin: 0 0 12px 0; letter-spacing: -0.02em;">
    Password Recovery &amp; Reset Link
</h1>

<p style="margin: 0 0 18px 0; color: #334155; font-size: 14px; line-height: 1.65;">
    Hello <strong style="color: #0F172A;"><?= htmlspecialchars($name ?? 'Valued Customer') ?></strong>,<br>
    We received a password reset request for your official <?= htmlspecialchars($storeName ?? 'ubuyee') ?> member account. To maintain absolute vault security, please use the button below to set a new password:
</p>

<!-- Strict 3-Minute TTL Alert Box -->
<div style="background: #FEF2F2; border: 1px solid #FECACA; border-left: 4px solid #DC2626; border-radius: 8px; padding: 14px 18px; margin: 22px 0;">
    <div style="font-size: 13px; color: #991B1B; line-height: 1.6;">
        ⏱️ <strong>Strict 3-Minute TTL (180 Seconds):</strong> This security recovery link is strictly valid for <strong>180 seconds</strong> from dispatch. If not accessed within 3 minutes, you will need to request a new recovery link.
    </div>
</div>

<div style="text-align: center; margin: 30px 0 24px 0;">
    <a href="<?= htmlspecialchars($resetUrl ?? '#') ?>" class="btn-primary" style="background: linear-gradient(135deg, #F97316 0%, #EA580C 100%); padding: 14px 38px; font-size: 14px; letter-spacing: 0.3px; color: #FFFFFF !important; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25);">
        Reset Account Password Now &rarr;
    </a>
</div>

<div class="info-box" style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 12.5px; color: #475569; margin-top: 24px; line-height: 1.65;">
    🔒 <strong>Important Security Protocol:</strong> If you did not initiate this recovery request, please disregard this email immediately. Your credentials remain completely encrypted and secure. No password changes will occur without clicking the link above.
</div>

<p style="margin: 22px 0 0 0; font-size: 11.5px; color: #64748B; word-break: break-all; line-height: 1.5;">
    If the button above does not open directly, copy and paste this link into your secure browser:<br>
    <a href="<?= htmlspecialchars($resetUrl ?? '#') ?>" style="color: #EA580C; font-weight: 600; text-decoration: none;"><?= htmlspecialchars($resetUrl ?? '#') ?></a>
</p>
