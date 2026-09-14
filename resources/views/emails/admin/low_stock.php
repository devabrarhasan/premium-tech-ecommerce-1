<div style="margin-bottom: 20px;">
    <span style="background: rgba(239, 68, 68, 0.15); color: #F87171; border: 1px solid rgba(239, 68, 68, 0.3); font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 9999px; text-transform: uppercase;">
        ⚠️ Inventory Alert &bull; Reorder Threshold Triggered
    </span>
</div>

<h1 style="font-size: 20px; font-weight: 700; color: #FFFFFF; margin: 0 0 8px 0;">
    Low Stock Notice (<?= (int) ($count ?? count($products ?? [])) ?> Item<?= (isset($count) && $count === 1) ? '' : 's' ?>)
</h1>

<p style="margin: 0 0 20px 0; color: #CBD5E1; font-size: 14px; line-height: 1.6;">
    Inventory levels for the following flagship hardware items have fallen to or below designated safety stock thresholds:
</p>

<table width="100%" cellpadding="0" cellspacing="0" style="border-collapse: collapse; margin-bottom: 24px; font-size: 13px;">
    <thead>
        <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.1); color: #94A3B8;">
            <th align="left" style="padding: 8px 0;">Product / SKU</th>
            <th align="center" style="padding: 8px 0; width: 80px;">Remaining</th>
            <th align="right" style="padding: 8px 0; width: 80px;">Threshold</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($products as $p): ?>
            <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.05); color: #E2E8F0;">
                <td style="padding: 10px 0;">
                    <strong style="color: #FFF;"><?= htmlspecialchars($p['name'] ?? 'Hardware Device') ?></strong>
                    <div style="font-size: 11px; color: #94A3B8; font-family: monospace;">SKU: <?= htmlspecialchars($p['sku'] ?? 'N/A') ?></div>
                </td>
                <td align="center" style="padding: 10px 0;">
                    <span style="background: rgba(239, 68, 68, 0.2); color: #F87171; font-weight: 700; padding: 2px 8px; border-radius: 4px;">
                        <?= (int) ($p['quantity'] ?? 0) ?> units
                    </span>
                </td>
                <td align="right" style="padding: 10px 0; color: #94A3B8;">
                    <?= (int) ($p['low_stock_threshold'] ?? 5) ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div style="text-align: center; margin: 32px 0 16px 0;">
    <a href="<?= htmlspecialchars($storeUrl ?? 'http://localhost') ?>/admin/inventory" class="btn-primary">
        Open Inventory Management &rarr;
    </a>
</div>
