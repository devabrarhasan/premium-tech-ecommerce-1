<?php
    use App\Core\View;

    $ordNum = $order['order_number'] ?? '';
    $placedDate = !empty($order['placed_at']) ? date('d M Y, h:i A', strtotime($order['placed_at'])) : date('d M Y');
    $items = $order['items'] ?? [];
    $subtotal = (float) ($order['subtotal'] ?? 0);
    $discount = (float) ($order['discount_amount'] ?? 0);
    $shipping = (float) ($order['shipping_cost'] ?? 0);
    $tax = (float) ($order['tax_amount'] ?? 0);
    $total = (float) ($order['total_amount'] ?? 0);
    $payMethod = $order['payment_method'] ?? 'zinipay';
    $payStatus = strtolower((string) ($order['payment_status'] ?? 'pending'));
?>
<div class="invoice-container" style="max-width: 800px; margin: 30px auto; background: #FFFFFF; padding: 40px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.06); border: 1px solid #E2E8F0;">
    
    <!-- Action Bar (Hidden on print) -->
    <div class="no-print" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid #E2E8F0;">
        <a href="<?= url('/account/orders/' . $ordNum) ?>" class="btn btn-secondary btn-sm" style="text-decoration: none;">
            ← Back to Order
        </a>
        <button type="button" class="btn btn-primary btn-sm" onclick="window.print()">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: inline-block; vertical-align: middle; margin-right: 4px;"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
            Print Invoice
        </button>
    </div>

    <!-- Header & Brand -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 36px;">
        <div>
            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
                <div style="width: 32px; height: 32px; border-radius: 8px; background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); display: flex; align-items: center; justify-content: center;">
                    <span style="color: #FFF; font-weight: 800; font-size: 18px;">N</span>
                </div>
                <span style="font-size: 20px; font-weight: 800; color: #0F172A; font-family: system-ui, sans-serif;">
                    <?= View::e(config('app.name', 'Nexora')) ?>.
                </span>
            </div>
            <p style="margin: 0; font-size: 13px; color: #64748B; line-height: 1.5;">
                Curated Flagship Technology &amp; Hardware<br />
                Dhaka, Bangladesh • support@nexora.com<br />
                Hotline: +880 9612-000000
            </p>
        </div>
        <div style="text-align: right;">
            <h2 style="margin: 0 0 4px; font-size: 24px; font-weight: 800; color: #1E293B; letter-spacing: -0.02em;">TAX INVOICE</h2>
            <div style="font-family: monospace; font-size: 14px; font-weight: 700; color: #1A1A2E;">#INV-<?= View::e($ordNum) ?></div>
            <div style="font-size: 13px; color: #64748B; margin-top: 4px;">Date: <?= $placedDate ?></div>
        </div>
    </div>

    <!-- Billing / Shipping Details -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; background: #F8FAFC; padding: 20px; border-radius: 8px; margin-bottom: 30px;">
        <div>
            <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #64748B;">Billed &amp; Shipped To</span>
            <div style="font-weight: 700; color: #1E293B; font-size: 15px; margin: 4px 0 2px;">
                <?= View::e($order['customer_name'] ?? 'Customer') ?>
            </div>
            <div style="font-size: 13px; color: #475569; line-height: 1.5;">
                📞 <?= View::e($order['customer_phone'] ?? '') ?><br />
                ✉️ <?= View::e($order['customer_email'] ?? '') ?><br />
                <?= nl2br(View::e($order['shipping_address'] ?? '')) ?><br />
                <?= View::e($order['shipping_area'] ? $order['shipping_area'] . ', ' : '') ?><?= View::e($order['shipping_district'] ?? 'Dhaka') ?>
            </div>
        </div>
        <div>
            <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #64748B;">Payment Summary</span>
            <div style="font-size: 13px; color: #475569; margin-top: 6px; line-height: 1.6;">
                <strong>Method:</strong> <?= $payMethod === 'cod' ? 'Cash on Delivery (COD)' : 'ZiniPay Online Payment' ?><br />
                <strong>Status:</strong> <span style="text-transform: capitalize; font-weight: 700; color: <?= $payStatus === 'completed' ? '#10B981' : '#F59E0B' ?>;"><?= $payStatus ?></span><br />
                <strong>Order Status:</strong> <span style="text-transform: capitalize; font-weight: 600;"><?= View::e($order['order_status'] ?? 'pending') ?></span>
            </div>
        </div>
    </div>

    <!-- Items Table -->
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 24px;">
        <thead>
            <tr style="border-bottom: 2px solid #E2E8F0; text-align: left; font-size: 12px; text-transform: uppercase; color: #64748B;">
                <th style="padding: 10px 8px;">#</th>
                <th style="padding: 10px 8px;">Product Description</th>
                <th style="padding: 10px 8px; text-align: center;">Qty</th>
                <th style="padding: 10px 8px; text-align: right;">Unit Price</th>
                <th style="padding: 10px 8px; text-align: right;">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $idx => $item): ?>
                <tr style="border-bottom: 1px solid #F1F5F9; font-size: 14px;">
                    <td style="padding: 12px 8px; color: #94A3B8;"><?= $idx + 1 ?></td>
                    <td style="padding: 12px 8px;">
                        <strong style="color: #1E293B;"><?= View::e($item['product_name']) ?></strong>
                        <?php if (!empty($item['sku'])): ?>
                            <div style="font-size: 12px; color: #64748B; font-family: monospace;">SKU: <?= View::e($item['sku']) ?></div>
                        <?php endif; ?>
                    </td>
                    <td style="padding: 12px 8px; text-align: center; color: #1E293B;"><?= (int)$item['quantity'] ?></td>
                    <td style="padding: 12px 8px; text-align: right; color: #1E293B; font-family: monospace;">৳<?= number_format((float)$item['price'], 0) ?></td>
                    <td style="padding: 12px 8px; text-align: right; font-weight: 700; color: #1E293B; font-family: monospace;">৳<?= number_format((float)($item['subtotal'] ?? ($item['price'] * $item['quantity'])), 0) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Totals Area -->
    <div style="display: flex; justify-content: flex-end; margin-bottom: 36px;">
        <div style="width: 280px; font-size: 14px;">
            <div style="display: flex; justify-content: space-between; padding: 6px 0; color: #475569;">
                <span>Subtotal:</span>
                <span style="font-family: monospace;">৳<?= number_format($subtotal, 0) ?></span>
            </div>
            <?php if ($discount > 0): ?>
                <div style="display: flex; justify-content: space-between; padding: 6px 0; color: #10B981;">
                    <span>Discount:</span>
                    <span style="font-family: monospace;">-৳<?= number_format($discount, 0) ?></span>
                </div>
            <?php endif; ?>
            <div style="display: flex; justify-content: space-between; padding: 6px 0; color: #475569;">
                <span>Shipping Cost:</span>
                <span style="font-family: monospace;">৳<?= number_format($shipping, 0) ?></span>
            </div>
            <?php if ($tax > 0): ?>
                <div style="display: flex; justify-content: space-between; padding: 6px 0; color: #475569;">
                    <span>VAT / Tax:</span>
                    <span style="font-family: monospace;">৳<?= number_format($tax, 0) ?></span>
                </div>
            <?php endif; ?>
            <div style="display: flex; justify-content: space-between; padding: 12px 0; font-size: 18px; font-weight: 800; color: #1A1A2E; border-top: 2px solid #E2E8F0; margin-top: 6px;">
                <span>Grand Total:</span>
                <span style="font-family: monospace;">৳<?= number_format($total, 0) ?></span>
            </div>
        </div>
    </div>

    <!-- Invoice Footer -->
    <div style="border-top: 1px solid #E2E8F0; padding-top: 20px; text-align: center; font-size: 12px; color: #94A3B8; line-height: 1.5;">
        Thank you for shopping with <?= View::e(config('app.name', 'Nexora')) ?>!<br />
        This is a computer-generated tax invoice and does not require an ink signature. For return or warranty claims, please retain this document.
    </div>
</div>
