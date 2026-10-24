<div style="margin-bottom: 20px;">
    <span style="background: #FFF7ED; color: #EA580C; border: 1px solid #FFEDD5; font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 9999px; text-transform: uppercase; letter-spacing: 0.5px;">
        🔐 Security Notification &bull; Credential Update
    </span>
</div>

<h1 style="font-size: 22px; font-weight: 800; color: #0F172A; margin: 0 0 12px 0; letter-spacing: -0.02em;">
    Security Alert: Password Changed
</h1>

<p style="margin: 0 0 16px 0; color: #334155; font-size: 14px; line-height: 1.65;">
    Hello <strong style="color: #0F172A;"><?= htmlspecialchars($name ?? 'Customer') ?></strong>,<br>
    The password for your official <?= htmlspecialchars($storeName ?? 'ubuyee') ?> member account was successfully updated on <strong><?= htmlspecialchars($changedAt ?? date('d M Y, h:i A')) ?></strong>.
</p>

<!-- Activity Details Card -->
<div class="info-box" style="margin: 22px 0; background: #F8FAFC; border: 1px solid #E2E8F0; border-left: 4px solid #EA580C; border-radius: 8px; padding: 18px 20px;">
    <div style="font-size: 13.5px; font-weight: 700; color: #0F172A; margin-bottom: 8px;">
        🛡️ Activity Particulars:
    </div>
    <div style="font-size: 13px; color: #475569; line-height: 1.7;">
        &bull; <strong>Timestamp:</strong> <?= htmlspecialchars($changedAt ?? date('d M Y, h:i:s A T')) ?><br>
        &bull; <strong>IP Address:</strong> <?= htmlspecialchars($ipAddress ?? 'Protected') ?><br>
        &bull; <strong>Client Environment:</strong> <?= htmlspecialchars($userAgent ?? 'Web Browser') ?>
    </div>
</div>

<!-- Security Alert Box -->
<div style="margin: 24px 0; background: #FEF2F2; border: 1px solid #FECACA; border-left: 4px solid #DC2626; border-radius: 8px; padding: 16px 18px; font-size: 13px; color: #991B1B; line-height: 1.65;">
    ⚠️ <strong>Didn't make this change?</strong><br>
    If you did not authorize this password reset, your credentials may be at risk. Contact our security response desk immediately at 
    <a href="mailto:<?= htmlspecialchars($supportEmail ?? 'contact@abrarhasan.dev') ?>" style="color: #EA580C; font-weight: 700; text-decoration: underline;"><?= htmlspecialchars($supportEmail ?? 'contact@abrarhasan.dev') ?></a>.
</div>

<p style="margin: 20px 0 0 0; font-size: 12px; color: #64748B; line-height: 1.5;">
    If you initiated this change, no further action is required and you may safely disregard this notification.
</p>
