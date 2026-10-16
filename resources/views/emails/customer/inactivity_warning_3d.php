<?php
$verifyUrl = $verificationUrl ?? (($storeUrl ?? 'http://localhost') . '/account?verify=1');
?>
<div style="margin-bottom: 20px;">
    <span style="background: #FEF3C7; color: #B45309; border: 1px solid #FDE68A; font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 9999px; text-transform: uppercase; letter-spacing: 0.5px;">
        ⚠️ 3-Day Inactivity Notice &bull; 1st Reminder
    </span>
</div>

<h1 style="font-size: 22px; font-weight: 800; color: #0F172A; margin: 0 0 12px 0; letter-spacing: -0.02em;">
    Action Required: Verify Your <?= htmlspecialchars($storeName ?? 'ubuyee') ?> Account
</h1>

<p style="margin: 0 0 18px 0; color: #334155; font-size: 14px; line-height: 1.65;">
    Hello <strong style="color: #0F172A;"><?= htmlspecialchars($name ?? 'Valued Customer') ?></strong>,<br>
    We noticed you registered your official member profile on <?= htmlspecialchars($storeName ?? 'ubuyee') ?> <strong>3 days ago</strong>, but you haven't verified your email address yet.
</p>

<!-- Warning Box with Timeline -->
<div class="info-box" style="border-left: 4px solid #F59E0B; background: #FFFBEB; border: 1px solid #FDE68A; margin-bottom: 24px;">
    <div style="font-weight: 700; color: #92400E; font-size: 13.5px; margin-bottom: 8px;">
        ⚠️ Unverified Account Notice (Day 3 of 14)
    </div>
    <p style="margin: 0 0 12px 0; color: #78350F; font-size: 13px; line-height: 1.65;">
        To ensure genuine hardware warranty registration, escrow protection on checkout, and return claims, unverified accounts are required to confirm their identity.
    </p>
    <div style="background: #FFFFFF; border: 1px solid #FCD34D; border-radius: 8px; padding: 10px 14px; font-size: 12px; color: #B45309; font-weight: 600;">
        ⏱️ <strong>Lifecycle Timeline:</strong> You have 4 remaining days before the 7-day final deletion notice, and 11 days before full account purge.
    </div>
</div>

<p style="margin: 0 0 24px 0; color: #475569; font-size: 13.5px; line-height: 1.6;">
    It only takes 30 seconds to verify. Click the button below to go directly to your customer dashboard and enter your verification OTP:
</p>

<!-- Direct Dashboard Link Button -->
<div style="text-align: center; margin: 28px 0 24px 0;">
    <a href="<?= htmlspecialchars($verifyUrl) ?>" class="btn-primary" style="background: linear-gradient(135deg, #D97706 0%, #B45309 100%); padding: 14px 36px; font-size: 14px; letter-spacing: 0.3px; color: #FFFFFF !important;">
        Verify Now on Dashboard &rarr;
    </a>
</div>

<div style="background: #F8FAFC; border: 1px solid #E2E8F0; padding: 14px 18px; border-radius: 8px; font-size: 12px; color: #64748B; line-height: 1.6;">
    ℹ️ <strong>Didn't sign up?</strong> If you did not create an account on <?= htmlspecialchars($storeName ?? 'ubuyee') ?>, you may safely disregard this notification. The unverified profile will automatically be purged.
</div>
