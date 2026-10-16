<h1 style="font-size: 20px; font-weight: 700; color: #FFFFFF; margin: 0 0 16px 0;">
    🪙 You've Earned +৳<?= number_format((float)($coinsEarned ?? 200), 2) ?> Loyalty Reward Coins!
</h1>

<p style="margin: 0 0 16px 0; color: #CBD5E1; font-size: 14px; line-height: 1.6;">
    Congratulations <?= htmlspecialchars($name ?? 'Valued Customer') ?>! Your recent activity on <?= htmlspecialchars($storeName ?? 'ubuyee') ?> has earned you premium loyalty coins.
</p>

<div class="info-box" style="border-left: 4px solid #EC4899; background: rgba(236, 72, 153, 0.08);">
    <div style="font-weight: 600; color: #F472B6; font-size: 13px; margin-bottom: 8px;">
        ✨ Reward Details:
    </div>
    <ul style="margin: 0; padding-left: 20px; color: #CBD5E1; font-size: 13px; line-height: 1.6;">
        <li><strong>Coins Credited:</strong> +৳<?= number_format((float)($coinsEarned ?? 200), 2) ?></li>
        <li><strong>Activity Trigger:</strong> <?= htmlspecialchars($reason ?? 'Verified Product Review / Flagship Order') ?></li>
        <li><strong>New Wallet Balance:</strong> ৳<?= number_format((float)($totalBalance ?? 450), 2) ?></li>
    </ul>
</div>

<p style="margin: 20px 0 24px 0; color: #CBD5E1; font-size: 14px;">
    You can redeem your reward balance directly at checkout toward any audio equipment, computing peripherals, or accessories.
</p>

<div style="text-align: center; margin: 28px 0;">
    <a href="<?= htmlspecialchars($storeUrl ?? 'http://localhost') ?>/account" class="btn-primary" style="background: linear-gradient(135deg, #EC4899 0%, #DB2777 100%);">
        View Reward Wallet &rarr;
    </a>
</div>
