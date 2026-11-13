<?php
$verificationOtp = $code ?? ($otp ?? ($verification_code ?? '416915'));
$expirationTime = (int) ($ttlMinutes ?? 15);
$verifyUrl = $verificationUrl ?? (($storeUrl ?? 'http://localhost') . '/account?verify=1');
?>
<table cellpadding="0" cellspacing="0" border="0" style="margin-bottom: 22px;">
    <tr>
        <td style="background-color: #FFF7ED; border: 1px solid #FFEDD5; border-radius: 6px; padding: 5px 14px; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
            <table cellpadding="0" cellspacing="0" border="0" style="display: inline-table; vertical-align: middle;">
                <tr>
                    <td valign="middle" style="vertical-align: middle; padding-right: 6px; font-size: 13px; line-height: 1; mso-line-height-rule: exactly;">
                        🛡️
                    </td>
                    <td valign="middle" style="vertical-align: middle; font-size: 11px; font-weight: 700; color: #EA580C; text-transform: uppercase; letter-spacing: 0.5px; line-height: 16px; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; white-space: nowrap;">
                        Account Verification Required
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>

<h1 style="font-size: 22px; font-weight: 800; color: #0F172A; margin: 0 0 12px 0; letter-spacing: -0.02em;">
    Your 6-Digit Verification Code (OTP)
</h1>

<p style="margin: 0 0 18px 0; color: #334155; font-size: 14px; line-height: 1.65;">
    Hello <strong style="color: #0F172A;"><?= htmlspecialchars($name ?? 'Valued Customer') ?></strong>,<br>
    You recently requested verification for your official <?= htmlspecialchars($storeName ?? 'ubuyee') ?> member account. Use the official 6-digit confirmation code below to complete your identity verification:
</p>

<!-- Clean White/Light OTP Code Box -->
<div style="background: #FFFBF7; border: 1px solid #FFEDD5; border-radius: 14px; padding: 26px 20px; text-align: center; margin: 26px 0;">
    <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 2px; color: #9A3412; font-weight: 700; margin-bottom: 12px;">
        Official 6-Digit Verification Code
    </div>
    
    <div style="display: inline-block; background: #FFFFFF; border: 2px solid #FED7AA; border-radius: 12px; padding: 14px 34px; margin: 0 auto; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.08);">
        <span style="font-family: 'SF Mono', Consolas, Monaco, monospace; font-size: 36px; font-weight: 900; letter-spacing: 12px; color: #EA580C; display: inline-block; padding-left: 12px;">
            <?= htmlspecialchars((string) $verificationOtp) ?>
        </span>
    </div>

    <div style="margin-top: 14px; font-size: 12.5px; color: #C2410C; font-weight: 700;">
        ⏱️ Code strictly expires in <strong><?= $expirationTime ?> minutes</strong>
    </div>
</div>

<!-- Step Instructions -->
<div class="info-box" style="margin-bottom: 24px; background: #F8FAFC; border: 1px solid #E2E8F0; border-left: 3px solid #EA580C;">
    <div style="font-weight: 700; color: #0F172A; font-size: 13.5px; margin-bottom: 10px;">
        📌 How to complete your verification:
    </div>
    <ol style="margin: 0; padding-left: 20px; color: #475569; font-size: 13px; line-height: 1.7;">
        <li>Return to your <?= htmlspecialchars($storeName ?? 'ubuyee') ?> customer dashboard tab or click the button below.</li>
        <li>Enter the 6-digit verification code shown above into the verification modal.</li>
        <li>Your account will be instantly upgraded to <strong>Verified Member</strong> with full order warranty benefits.</li>
    </ol>
</div>

<!-- CTA Button -->
<div style="text-align: center; margin: 30px 0 22px 0;">
    <a href="<?= htmlspecialchars($verifyUrl) ?>" class="btn-primary" style="background: linear-gradient(135deg, #F97316 0%, #EA580C 100%); padding: 14px 36px; font-size: 14px; letter-spacing: 0.5px; color: #FFFFFF !important; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25);">
        Verify Account on Dashboard &rarr;
    </a>
</div>

<!-- Security Reminder -->
<div style="background: #FFFBEB; border-left: 3px solid #F59E0B; padding: 14px 18px; border-radius: 6px; margin-top: 24px; font-size: 12px; color: #78350F; line-height: 1.65;">
    🔒 <strong>Security Warning:</strong> Never disclose this 6-digit code to anyone. Official <?= htmlspecialchars($storeName ?? 'ubuyee') ?> representatives will never ask for your verification code or password. If you did not initiate this request, your account remains secure and you can safely disregard this email.
</div>
