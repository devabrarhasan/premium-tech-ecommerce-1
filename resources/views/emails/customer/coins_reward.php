<div style="margin-bottom: 20px;">
    <span style="background: #FFF7ED; color: #EA580C; border: 1px solid #FFEDD5; font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 9999px; text-transform: uppercase; letter-spacing: 0.5px;">
        🪙 Loyalty Coins Credited &bull; Wallet Upgrade
    </span>
</div>

<h1 style="font-size: 22px; font-weight: 800; color: #0F172A; margin: 0 0 12px 0; letter-spacing: -0.02em;">
    You've Earned +৳<?= number_format((float)($coinsEarned ?? 200), 2) ?> Loyalty Reward Coins!
</h1>

<p style="margin: 0 0 18px 0; color: #334155; font-size: 14px; line-height: 1.65;">
    Congratulations <strong style="color: #0F172A;"><?= htmlspecialchars($name ?? 'Valued Customer') ?></strong>! Your recent activity on <?= htmlspecialchars($storeName ?? 'ubuyee') ?> has qualified your wallet for instant cashback coins.
</p>

<!-- Reward Details Card -->
<div class="info-box" style="border-left: 4px solid #EA580C; background: #FFF7ED; border: 1px solid #FFEDD5; margin-bottom: 24px;">
    <div style="font-weight: 700; color: #9A3412; font-size: 13.5px; margin-bottom: 12px;">
        ✨ Reward Ledger Particulars:
    </div>
    <table width="100%" cellpadding="0" cellspacing="0" style="font-size: 13px;">
        <tr>
            <td style="color: #64748B; padding-bottom: 8px;">Coins Credited:</td>
            <td align="right" style="color: #EA580C; font-weight: 900; font-size: 16px; padding-bottom: 8px;">+৳<?= number_format((float)($coinsEarned ?? 200), 2) ?></td>
        </tr>
        <tr>
            <td style="color: #64748B; padding-bottom: 8px;">Activity Trigger:</td>
            <td align="right" style="color: #0F172A; font-weight: 600; padding-bottom: 8px;"><?= htmlspecialchars($reason ?? 'Verified Product Review / Flagship Order') ?></td>
        </tr>
        <tr style="border-top: 1px solid #FED7AA;">
            <td style="color: #0F172A; font-weight: 700; padding-top: 8px;">New Wallet Balance:</td>
            <td align="right" style="color: #047857; font-weight: 900; font-size: 16px; padding-top: 8px;">৳<?= number_format((float)($totalBalance ?? 450), 2) ?></td>
        </tr>
    </table>
</div>

<p style="margin: 0 0 24px 0; color: #475569; font-size: 13.5px; line-height: 1.6;">
    You can redeem your reward balance directly at checkout toward any high-performance audio equipment, computing peripherals, or studio acoustics.
</p>

<div style="text-align: center; margin: 28px 0 20px 0;">
    <a href="<?= htmlspecialchars($storeUrl ?? 'http://localhost') ?>/account" class="btn-primary" style="background: linear-gradient(135deg, #F97316 0%, #EA580C 100%); padding: 14px 38px; font-size: 14px; letter-spacing: 0.3px; color: #FFFFFF !important; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25);">
        View Reward Wallet &rarr;
    </a>
</div>
