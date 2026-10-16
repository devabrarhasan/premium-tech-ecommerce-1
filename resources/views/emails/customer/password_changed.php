<h1 style="font-size: 20px; font-weight: 700; color: #FFFFFF; margin: 0 0 16px 0;">
    Security Alert: Password Changed
</h1>

<p style="margin: 0 0 16px 0; color: #CBD5E1; font-size: 14px; line-height: 1.6;">
    Hello <?= htmlspecialchars($name ?? 'Customer') ?>,
</p>

<p style="margin: 0 0 20px 0; color: #CBD5E1; font-size: 14px; line-height: 1.6;">
    The password for your <?= htmlspecialchars($storeName ?? 'ubuyee') ?> account was successfully updated on <strong><?= htmlspecialchars($changedAt ?? date('Y-m-d H:i:s')) ?></strong>.
</p>

<div class="info-box" style="margin: 20px 0; background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 8px; padding: 16px;">
    <div style="font-size: 13px; color: #E2E8F0; margin-bottom: 6px;">
        <strong>Activity Details:</strong>
    </div>
    <div style="font-size: 12px; color: #94A3B8; line-height: 1.6;">
        &bull; <strong>Time:</strong> <?= htmlspecialchars($changedAt ?? date('Y-m-d H:i:s T')) ?><br>
        &bull; <strong>IP Address:</strong> <?= htmlspecialchars($ipAddress ?? 'Hidden') ?><br>
        &bull; <strong>Device / Browser:</strong> <?= htmlspecialchars($userAgent ?? 'Web Browser') ?>
    </div>
</div>

<div class="warning-box" style="margin: 24px 0; background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); border-radius: 8px; padding: 14px; font-size: 13px; color: #FCA5A5;">
    ⚠️ <strong>Didn't make this change?</strong><br>
    If you did not reset your password, your account may be compromised. Please contact our security desk immediately at <a href="mailto:<?= htmlspecialchars($supportEmail ?? 'support@techstore.com') ?>" style="color: #F87171; text-decoration: underline;"><?= htmlspecialchars($supportEmail ?? 'support@techstore.com') ?></a>.
</div>

<p style="margin: 20px 0 0 0; font-size: 12px; color: #64748B;">
    If you did make this change, no further action is required and you can safely ignore this message.
</p>
