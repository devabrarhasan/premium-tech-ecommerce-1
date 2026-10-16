<?php
$verifyUrl = $verificationUrl ?? (($storeUrl ?? 'http://localhost') . '/account?verify=1');
?>
<div style="margin-bottom: 20px;">
    <span style="background: #FEE2E2; color: #DC2626; border: 1px solid #FECACA; font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 9999px; text-transform: uppercase; letter-spacing: 0.5px;">
        🚨 Final Deletion Warning &bull; 2nd Notice
    </span>
</div>

<h1 style="font-size: 22px; font-weight: 800; color: #0F172A; margin: 0 0 12px 0; letter-spacing: -0.02em;">
    Final Notice: Your Account is Scheduled for Deletion
</h1>

<p style="margin: 0 0 18px 0; color: #334155; font-size: 14px; line-height: 1.65;">
    Dear <strong style="color: #0F172A;"><?= htmlspecialchars($name ?? 'Valued Customer') ?></strong>,<br>
    Your official customer profile on <?= htmlspecialchars($storeName ?? 'ubuyee') ?> has remained unverified for <strong>7 consecutive days</strong> since registration.
</p>

<!-- Urgent Final Notice Box -->
<div class="info-box" style="border-left: 4px solid #DC2626; background: #FEF2F2; border: 1px solid #FECACA; margin-bottom: 24px;">
    <div style="font-weight: 700; color: #991B1B; font-size: 13.5px; margin-bottom: 8px;">
        🚨 Final 7-Day Grace Period Activated
    </div>
    <p style="margin: 0 0 12px 0; color: #7F1D1D; font-size: 13px; line-height: 1.65;">
        In strict adherence to database hygiene and identity security policies, unverified profiles enter a final <strong>7-day grace period</strong>. On <strong>Day 14</strong>, this account and all associated preferences, saved items, and discount eligibility will be permanently purged.
    </p>
    <div style="background: #FFFFFF; border: 1px solid #FCA5A5; border-radius: 8px; padding: 10px 14px; font-size: 12px; color: #B91C1C; font-weight: 600;">
        ⚠️ <strong>Scheduled Purge Action:</strong> Permanent deletion of account credentials, cart items, and wishlist bookmarks.
    </div>
</div>

<p style="margin: 0 0 24px 0; color: #475569; font-size: 13.5px; line-height: 1.6;">
    If you wish to retain your account and maintain active customer privileges, please verify your email now before the grace period expires:
</p>

<!-- Action Button -->
<div style="text-align: center; margin: 28px 0 24px 0;">
    <a href="<?= htmlspecialchars($verifyUrl) ?>" class="btn-primary" style="background: linear-gradient(135deg, #DC2626 0%, #B91C1C 100%); padding: 14px 36px; font-size: 14px; letter-spacing: 0.3px; color: #FFFFFF !important;">
        Verify Now &amp; Keep Account Active &rarr;
    </a>
</div>

<div style="background: #F8FAFC; border: 1px solid #E2E8F0; padding: 14px 18px; border-radius: 8px; font-size: 12px; color: #64748B; line-height: 1.6;">
    🔒 If you no longer wish to maintain an account with <?= htmlspecialchars($storeName ?? 'ubuyee') ?>, no further action is required. Your profile will be automatically removed at the conclusion of the 7-day grace window.
</div>
