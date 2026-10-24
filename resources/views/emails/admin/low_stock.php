<div style="margin-bottom: 20px;">
    <span style="background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 9999px; text-transform: uppercase; letter-spacing: 0.5px;">
        ⚠️ Inventory Alert &bull; Reorder Threshold Triggered
    </span>
</div>

<h1 style="font-size: 22px; font-weight: 800; color: #0F172A; margin: 0 0 10px 0; letter-spacing: -0.02em;">
    Low Stock Notice (<?= (int) ($count ?? count($products ?? [])) ?> Item<?= (isset($count) && $count === 1) ? '' : 's' ?>)
</h1>

<p style="margin: 0 0 20px 0; color: #334155; font-size: 14px; line-height: 1.65;">
    Inventory levels for the following flagship hardware items have fallen to or below designated safety stock thresholds:
</p>

<div style="margin-bottom: 24px; border: 1px solid #E2E8F0; border-radius: 10px; overflow: hidden;">
    <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse: collapse; font-size: 13px;">
        <thead>
            <tr style="background: #F8FAFC; border-bottom: 1px solid #E2E8F0; color: #64748B; font-size: 11.5px; text-transform: uppercase; letter-spacing: 0.5px;">
                <th align="left" style="padding: 10px 16px;">Product / SKU</th>
                <th align="center" style="padding: 10px 8px; width: 90px;">Remaining</th>
                <th align="right" style="padding: 10px 16px; width: 80px;">Threshold</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $p): ?>
                <tr style="border-bottom: 1px solid #F1F5F9; color: #334155;">
                    <td style="padding: 12px 16px;">
                        <strong style="color: #0F172A; font-size: 13.5px;"><?= htmlspecialchars($p['name'] ?? 'Hardware Device') ?></strong>
                        <div style="font-size: 11.5px; color: #64748B; font-family: monospace; margin-top: 2px;">SKU: <?= htmlspecialchars($p['sku'] ?? 'N/A') ?></div>
                    </td>
                    <td align="center" style="padding: 12px 8px;">
                        <span style="background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; font-weight: 700; padding: 3px 8px; border-radius: 5px; font-size: 11.5px;">
                            <?= (int) ($p['quantity'] ?? 0) ?> units
                        </span>
                    </td>
                    <td align="right" style="padding: 12px 16px; color: #64748B; font-weight: 600;">
                        <?= (int) ($p['low_stock_threshold'] ?? 5) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div style="text-align: center; margin: 30px 0 16px 0;">
    <a href="<?= htmlspecialchars($storeUrl ?? 'http://localhost') ?>/admin/inventory" class="btn-primary" style="background: linear-gradient(135deg, #F97316 0%, #EA580C 100%); padding: 14px 38px; font-size: 14px; letter-spacing: 0.3px; color: #FFFFFF !important; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25);">
        Open Inventory Management &rarr;
    </a>
</div>
