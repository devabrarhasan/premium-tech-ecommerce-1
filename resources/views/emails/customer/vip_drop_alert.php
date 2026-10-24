<?php
$dropName = $name ?? 'Valued VIP Member';
$itemTitle = $productTitle ?? ($product['title'] ?? 'Sony WH-1000XM5 ANC Flagship Headphones (Midnight Black)');
$itemPrice = (float) ($price ?? ($product['price'] ?? 34999.00));
$itemUrl = $productUrl ?? (($storeUrl ?? 'http://localhost') . '/shop');
?>
<div style="margin-bottom: 20px;">
    <span style="background: #FFF7ED; color: #EA580C; border: 1px solid #FFEDD5; font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 9999px; text-transform: uppercase; letter-spacing: 0.5px;">
        🔥 Exclusive VIP Drop &bull; Early Access
    </span>
</div>

<h1 style="font-size: 22px; font-weight: 800; color: #0F172A; margin: 0 0 12px 0; letter-spacing: -0.02em;">
    New Exclusive Drop: <?= htmlspecialchars($itemTitle) ?>
</h1>

<p style="margin: 0 0 18px 0; color: #334155; font-size: 14px; line-height: 1.65;">
    Greetings <strong style="color: #0F172A;"><?= htmlspecialchars($dropName) ?></strong>,<br>
    As a privileged member of the <?= htmlspecialchars($storeName ?? 'ubuyee') ?> VIP Lounge, you receive <strong>24-hour priority reservation</strong> on newly arrived flagship hardware before public catalog release!
</p>

<!-- Product Spotlight Card -->
<div class="info-box" style="border-left: 4px solid #EA580C; background: #FFF7ED; border: 1px solid #FFEDD5; margin-bottom: 24px;">
    <div style="font-weight: 700; color: #9A3412; font-size: 13.5px; margin-bottom: 12px;">
        🚀 Limited Edition Drop Particulars:
    </div>
    <table width="100%" cellpadding="0" cellspacing="0" style="font-size: 13px;">
        <tr>
            <td style="color: #64748B; padding-bottom: 8px;">Hardware Device:</td>
            <td align="right" style="color: #0F172A; font-weight: 700; padding-bottom: 8px;"><?= htmlspecialchars($itemTitle) ?></td>
        </tr>
        <tr>
            <td style="color: #64748B; padding-bottom: 8px;">VIP Member Price:</td>
            <td align="right" style="color: #EA580C; font-weight: 900; font-size: 16px; padding-bottom: 8px;">৳<?= number_format($itemPrice, 2) ?></td>
        </tr>
        <tr>
            <td style="color: #64748B; padding-bottom: 8px;">Warranty Coverage:</td>
            <td align="right" style="color: #047857; font-weight: 600; padding-bottom: 8px;">Official 1-Year Brand Warranty</td>
        </tr>
        <tr>
            <td style="color: #64748B;">Batch Availability:</td>
            <td align="right" style="color: #B45309; font-weight: 700;">Limited VIP Reservation Run</td>
        </tr>
    </table>
</div>

<p style="margin: 0 0 24px 0; color: #475569; font-size: 13.5px; line-height: 1.6;">
    Reserve your unit now to guarantee same-day Dhaka direct dispatch and bypass the public queue:
</p>

<!-- Claim Early Access Button -->
<div style="text-align: center; margin: 28px 0 22px 0;">
    <a href="<?= htmlspecialchars($itemUrl) ?>" class="btn-primary" style="background: linear-gradient(135deg, #F97316 0%, #EA580C 100%); padding: 14px 38px; font-size: 14px; letter-spacing: 0.3px; color: #FFFFFF !important; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25);">
        Claim VIP Early Reservation &rarr;
    </a>
</div>

<div style="background: #F8FAFC; border: 1px solid #E2E8F0; padding: 14px 18px; border-radius: 8px; font-size: 12px; color: #64748B; line-height: 1.6;">
    🔒 This is an exclusive notification for registered VIP Lounge members. Priority reservation window remains active for 24 hours.
</div>
