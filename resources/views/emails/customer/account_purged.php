<div style="margin-bottom: 20px;">
    <span style="background: #F1F5F9; color: #475569; border: 1px solid #CBD5E1; font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 9999px; text-transform: uppercase; letter-spacing: 0.5px;">
        🗑️ 14-Day Inactivity Purge Completed
    </span>
</div>

<h1 style="font-size: 22px; font-weight: 800; color: #0F172A; margin: 0 0 12px 0; letter-spacing: -0.02em;">
    Your Unverified Account Has Been Removed
</h1>

<p style="margin: 0 0 18px 0; color: #334155; font-size: 14px; line-height: 1.65;">
    Dear <strong style="color: #0F172A;"><?= htmlspecialchars($name ?? 'Customer') ?></strong>,<br>
    Your unverified member profile on <?= htmlspecialchars($storeName ?? 'ubuyee') ?> has been automatically removed and suspended following our 14-day inactivity lifecycle policy.
</p>

<!-- Purge Confirmation Box -->
<div class="info-box" style="border-left: 4px solid #64748B; background: #F8FAFC; border: 1px solid #E2E8F0; margin-bottom: 24px;">
    <div style="font-weight: 700; color: #0F172A; font-size: 13.5px; margin-bottom: 8px;">
        🗑️ Account Sanitization Details:
    </div>
    <ul style="margin: 0; padding-left: 20px; color: #475569; font-size: 13px; line-height: 1.7;">
        <li>All login credentials, personal profile details, and preferences have been permanently purged.</li>
        <li>Unverified customer token references have been detached from database clusters.</li>
        <li>Your email address has been released from active member records.</li>
    </ul>
</div>

<p style="margin: 0 0 24px 0; color: #334155; font-size: 14px; line-height: 1.6;">
    You are always warmly welcome back. If you wish to shop with us or browse our flagship hardware catalog in the future, you may register a fresh account at any time:
</p>

<!-- Register CTA -->
<div style="text-align: center; margin: 28px 0 24px 0;">
    <a href="<?= htmlspecialchars($storeUrl ?? 'http://localhost') ?>/register" class="btn-primary" style="background: linear-gradient(135deg, #F97316 0%, #EA580C 100%); padding: 14px 34px; font-size: 14px; letter-spacing: 0.3px; color: #FFFFFF !important; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25);">
        Create Fresh Member Account &rarr;
    </a>
</div>

<div style="background: #F8FAFC; border: 1px solid #E2E8F0; padding: 14px 18px; border-radius: 8px; font-size: 12px; color: #64748B; line-height: 1.6;">
    💬 Need assistance or feel this purge was an error? Contact our engineering desk at 
    <a href="mailto:<?= htmlspecialchars($supportEmail ?? 'contact@abrarhasan.dev') ?>" style="color: #EA580C; font-weight: 600; text-decoration: none;"><?= htmlspecialchars($supportEmail ?? 'contact@abrarhasan.dev') ?></a>.
</div>
