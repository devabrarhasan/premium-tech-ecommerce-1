<div style="margin-bottom: 20px;">
    <span style="background: #FEE2E2; color: #DC2626; border: 1px solid #FECACA; font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 9999px; text-transform: uppercase; letter-spacing: 0.5px;">
        🛡️ Confidential Account Deletion Complete
    </span>
</div>

<h1 style="font-size: 22px; font-weight: 800; color: #0F172A; margin: 0 0 12px 0; letter-spacing: -0.02em;">
    Your <?= htmlspecialchars($storeName ?? 'ubuyee') ?> Account Has Been Deleted
</h1>

<p style="margin: 0 0 18px 0; color: #334155; font-size: 14px; line-height: 1.65;">
    Hello <strong style="color: #0F172A;"><?= htmlspecialchars($name ?? 'Customer') ?></strong>,<br>
    As requested directly from your customer dashboard profile settings, your member account and personal identity credentials have been permanently deleted from our active databases.
</p>

<!-- Sanitization Details Box -->
<div class="info-box" style="border-left: 4px solid #DC2626; background: #FEF2F2; border: 1px solid #FECACA; margin-bottom: 24px;">
    <div style="font-weight: 700; color: #991B1B; font-size: 13.5px; margin-bottom: 10px;">
        🛡️ Data Privacy &amp; Sanitization Manifest:
    </div>
    <ul style="margin: 0; padding-left: 20px; color: #7F1D1D; font-size: 13px; line-height: 1.7;">
        <li>Stored passwords, security tokens, active sessions, and cookies have been irreversibly purged.</li>
        <li>Saved delivery addresses, payment preferences, and wishlists have been scrubbed.</li>
        <li>Past completed invoices are retained solely as read-only legal records for financial tax compliance.</li>
    </ul>
</div>

<p style="margin: 0 0 24px 0; color: #475569; font-size: 13.5px; line-height: 1.6;">
    Thank you for having been part of the <?= htmlspecialchars($storeName ?? 'ubuyee') ?> community. If you ever need flagship computing workstations or audio hardware in the future, you are always welcome to create a fresh account:
</p>

<!-- Register CTA -->
<div style="text-align: center; margin: 28px 0 22px 0;">
    <a href="<?= htmlspecialchars($storeUrl ?? 'http://localhost') ?>/register" class="btn-primary" style="background: linear-gradient(135deg, #DC2626 0%, #B91C1C 100%); padding: 14px 38px; font-size: 14px; letter-spacing: 0.3px; color: #FFFFFF !important;">
        Create New Member Account &rarr;
    </a>
</div>

<div style="background: #F8FAFC; border: 1px solid #E2E8F0; padding: 14px 18px; border-radius: 8px; font-size: 12px; color: #64748B; line-height: 1.6;">
    🔒 If you did not authorize this account deletion, please contact our emergency security desk immediately at 
    <a href="mailto:<?= htmlspecialchars($supportEmail ?? 'contact@abrarhasan.dev') ?>" style="color: #2563EB; font-weight: 600; text-decoration: none;"><?= htmlspecialchars($supportEmail ?? 'contact@abrarhasan.dev') ?></a>.
</div>
