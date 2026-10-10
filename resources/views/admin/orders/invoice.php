<?php
/**
 * Official Printable Tax Invoice View for Admin.
 * 
 * @var array $order
 * @var string $pageTitle
 */
use App\Core\View;

$oid         = (int) ($order['id'] ?? 0);
$ordNum      = $order['order_number'] ?? (string) $oid;
$placedDate  = !empty($order['placed_at']) ? date('d M Y, h:i A', strtotime($order['placed_at'])) : date('d M Y');
$items       = $order['items'] ?? [];
$subtotal    = (float) ($order['subtotal'] ?? 0);
$discount    = (float) ($order['discount_amount'] ?? 0);
$shipping    = (float) ($order['shipping_cost'] ?? 0);
$tax         = (float) ($order['tax_amount'] ?? 0);
$total       = (float) ($order['total_amount'] ?? 0);
$payMethod   = strtolower((string) ($order['payment_method'] ?? 'zinipay'));
$payStatus   = strtolower((string) ($order['payment_status'] ?? 'pending'));
$orderStatus = strtolower((string) ($order['order_status'] ?? 'confirmed'));
$courierName = $order['courier_name'] ?? null;
$trackingCode = $order['tracking_code'] ?? null;
$autoPrint   = isset($_GET['print']) && $_GET['print'] == '1';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= View::e($pageTitle ?? ('Invoice #' . $ordNum)) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: #F8FAFC;
            color: #0F172A;
            line-height: 1.5;
            padding: 30px 15px;
        }
        .invoice-sheet {
            max-width: 820px;
            margin: 0 auto;
            background: #FFFFFF;
            padding: 44px;
            border-radius: 12px;
            box-shadow: 0 4px 24px rgba(15, 23, 42, 0.06);
            border: 1px solid #E2E8F0;
        }
        .invoice-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
            padding-bottom: 18px;
            border-bottom: 1px solid #E2E8F0;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.15s ease;
        }
        .btn-outline {
            background: #FFFFFF;
            border: 1px solid #CBD5E1;
            color: #334155;
        }
        .btn-outline:hover { background: #F1F5F9; color: #0F172A; }
        .btn-primary {
            background: #2563EB;
            border: 1px solid #2563EB;
            color: #FFFFFF;
        }
        .btn-primary:hover { background: #1D4ED8; }
        
        /* Header */
        .invoice-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 32px;
            flex-wrap: wrap;
            gap: 20px;
        }
        .brand-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
        }
        .brand-icon {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FFF;
            font-weight: 800;
            font-size: 20px;
        }
        .brand-title {
            font-size: 22px;
            font-weight: 800;
            color: #0F172A;
            letter-spacing: -0.02em;
        }
        .store-info {
            font-size: 12.5px;
            color: #64748B;
            line-height: 1.6;
        }
        .invoice-meta {
            text-align: right;
        }
        .invoice-title {
            font-size: 26px;
            font-weight: 800;
            color: #1E293B;
            letter-spacing: -0.03em;
            margin-bottom: 4px;
        }
        .invoice-number {
            font-family: monospace;
            font-size: 15px;
            font-weight: 700;
            color: #2563EB;
            margin-bottom: 4px;
        }
        .invoice-date {
            font-size: 12.5px;
            color: #64748B;
        }

        /* 2-Col Info Cards */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            padding: 22px;
            margin-bottom: 28px;
        }
        .info-col-title {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #64748B;
            margin-bottom: 8px;
        }
        .customer-name {
            font-size: 15px;
            font-weight: 700;
            color: #0F172A;
            margin-bottom: 4px;
        }
        .customer-contact {
            font-size: 12.5px;
            color: #475569;
            line-height: 1.6;
        }

        /* Table */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
        }
        .items-table th {
            text-align: left;
            padding: 10px 12px;
            background: #F1F5F9;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #475569;
            border-top: 1px solid #E2E8F0;
            border-bottom: 1px solid #CBD5E1;
        }
        .items-table td {
            padding: 14px 12px;
            font-size: 13px;
            border-bottom: 1px solid #F1F5F9;
            vertical-align: top;
        }
        .items-table th.num-col, .items-table td.num-col { text-align: right; }
        .items-table th.center-col, .items-table td.center-col { text-align: center; }
        .item-sku { font-size: 11px; color: #64748B; font-family: monospace; margin-top: 2px; }

        /* Summary section */
        .summary-wrap {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 24px;
            margin-bottom: 30px;
        }
        .payment-meta-box {
            flex: 1;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 8px;
            padding: 16px;
            font-size: 12.5px;
            color: #475569;
            line-height: 1.7;
        }
        .summary-table {
            width: 280px;
            border-collapse: collapse;
            font-size: 13px;
        }
        .summary-table td { padding: 6px 0; }
        .summary-table td:last-child { text-align: right; font-weight: 600; font-family: monospace; }
        .summary-total-row td {
            padding-top: 10px;
            border-top: 2px solid #E2E8F0;
            font-size: 16px;
            font-weight: 800;
            color: #0F172A;
        }
        .summary-total-row td:last-child { color: #2563EB; font-size: 18px; }

        .invoice-footer {
            border-top: 1px dashed #CBD5E1;
            padding-top: 20px;
            text-align: center;
            font-size: 12px;
            color: #64748B;
            line-height: 1.6;
        }

        /* Print Media styles */
        @media print {
            body { background: #FFFFFF; padding: 0; }
            .invoice-sheet { border: none; box-shadow: none; padding: 0; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>

    <div class="invoice-sheet">
        <!-- Print Action Bar -->
        <div class="invoice-actions no-print">
            <a href="<?= url('/admin/orders') ?>" class="btn btn-outline">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="15 18 9 12 15 6"/></svg>
                Back to Orders
            </a>
            <div style="display: flex; gap: 8px;">
                <button type="button" onclick="window.print()" class="btn btn-primary">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                    Print / Download Invoice
                </button>
            </div>
        </div>

        <!-- Head / Branding -->
        <div class="invoice-head">
            <div>
                <div class="brand-logo">
                    <div class="brand-icon">T</div>
                    <span class="brand-title"><?= View::e(config('app.name', 'TechStore')) ?></span>
                </div>
                <div class="store-info">
                    Authorized Flagship Technology &amp; Hardware Store<br>
                    Level 5, Gulshan Commerce Center, Dhaka 1212, Bangladesh<br>
                    Hotline: +880 9612-000000 &middot; Email: billing@techstore.com.bd
                </div>
            </div>
            <div class="invoice-meta">
                <h1 class="invoice-title">TAX INVOICE</h1>
                <div class="invoice-number">#<?= View::e($ordNum) ?></div>
                <div class="invoice-date">Date: <?= $placedDate ?></div>
                <div class="invoice-date" style="margin-top: 2px;">
                    Order Status: <strong style="text-transform: capitalize; color: #0F172A;"><?= View::e($orderStatus) ?></strong>
                </div>
            </div>
        </div>

        <!-- Info Grid -->
        <div class="info-grid">
            <div>
                <div class="info-col-title">Billed &amp; Delivered To</div>
                <div class="customer-name"><?= View::e($order['customer_name'] ?? 'Guest Customer') ?></div>
                <div class="customer-contact">
                    📞 <?= View::e($order['customer_phone'] ?? 'N/A') ?><br>
                    ✉️ <?= View::e($order['customer_email'] ?? 'N/A') ?><br>
                    📍 <?= nl2br(View::e($order['shipping_address'] ?? '')) ?><br>
                    <?= View::e($order['shipping_area'] ? $order['shipping_area'] . ', ' : '') ?><?= View::e($order['shipping_district'] ?? 'Dhaka') ?><?= !empty($order['shipping_division']) ? (', ' . View::e($order['shipping_division'])) : '' ?>
                </div>
            </div>
            <div>
                <div class="info-col-title">Fulfillment &amp; Logistics</div>
                <div class="customer-contact">
                    <strong>Payment Method:</strong> <?= $payMethod === 'cod' ? 'Cash on Delivery (COD)' : 'Online Payment (Escrow Gateway)' ?><br>
                    <strong>Payment Status:</strong> 
                    <span style="font-weight: 700; text-transform: uppercase; color: <?= $payStatus === 'completed' ? '#059669' : ($payStatus === 'refunded' ? '#9333EA' : ($payStatus === 'failed' ? '#DC2626' : '#D97706')) ?>;">
                        <?= View::e($payStatus) ?>
                    </span><br>
                    <strong>Courier Partner:</strong> <?= !empty($courierName) ? View::e($courierName) : 'Standard TechStore Logistics' ?><br>
                    <strong>Tracking Code:</strong> <span style="font-family: monospace; font-weight: 600;"><?= !empty($trackingCode) ? View::e($trackingCode) : '-' ?></span>
                </div>
            </div>
        </div>

        <!-- Items Table -->
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 36px; text-align: center;">#</th>
                    <th>Product Description</th>
                    <th class="center-col" style="width: 70px;">Qty</th>
                    <th class="num-col" style="width: 120px;">Unit Price</th>
                    <th class="num-col" style="width: 130px;">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($items)): ?>
                    <tr>
                        <td colspan="5" style="text-align: center; color: #64748B; padding: 20px;">No product items attached to this order.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($items as $idx => $it): ?>
                        <?php 
                        $itemQty = (int) ($it['quantity'] ?? 1);
                        $itemPrice = (float) ($it['price'] ?? 0);
                        $itemLineTotal = (float) ($it['subtotal'] ?? ($itemPrice * $itemQty));
                        ?>
                        <tr>
                            <td class="center-col" style="color: #94A3B8;"><?= $idx + 1 ?></td>
                            <td>
                                <strong style="color: #0F172A;"><?= View::e($it['product_name']) ?></strong>
                                <?php if (!empty($it['sku'])): ?>
                                    <div class="item-sku">SKU: <?= View::e($it['sku']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="center-col"><?= $itemQty ?></td>
                            <td class="num-col">৳<?= number_format($itemPrice, 2) ?></td>
                            <td class="num-col" style="font-weight: 700; color: #0F172A;">৳<?= number_format($itemLineTotal, 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Summary & Totals -->
        <div class="summary-wrap">
            <div class="payment-meta-box">
                <strong>Payment &amp; Terms Note:</strong><br>
                <?php if ($payMethod === 'cod'): ?>
                    Please collect <strong>৳<?= number_format($total, 2) ?></strong> in cash upon delivery. Unbox and inspect seal in front of delivery representative.
                <?php else: ?>
                    Paid electronically via secure checkout. No additional payment collection required upon delivery.
                <?php endif; ?>
                <?php if (!empty($order['customer_notes'])): ?>
                    <div style="margin-top: 8px; border-top: 1px solid #E2E8F0; padding-top: 6px;">
                        <strong>Customer Note:</strong> <?= View::e($order['customer_notes']) ?>
                    </div>
                <?php endif; ?>
            </div>
            <div>
                <table class="summary-table">
                    <tr>
                        <td style="color: #64748B;">Subtotal:</td>
                        <td>৳<?= number_format($subtotal, 2) ?></td>
                    </tr>
                    <?php if ($discount > 0): ?>
                        <tr>
                            <td style="color: #059669;">Coupon Discount:</td>
                            <td style="color: #059669;">-৳<?= number_format($discount, 2) ?></td>
                        </tr>
                    <?php endif; ?>
                    <tr>
                        <td style="color: #64748B;">Delivery Fee:</td>
                        <td><?= $shipping <= 0 ? 'FREE' : ('৳' . number_format($shipping, 2)) ?></td>
                    </tr>
                    <?php if ($tax > 0): ?>
                        <tr>
                            <td style="color: #64748B;">VAT / Tax:</td>
                            <td>৳<?= number_format($tax, 2) ?></td>
                        </tr>
                    <?php endif; ?>
                    <tr class="summary-total-row">
                        <td>Grand Total:</td>
                        <td>৳<?= number_format($total, 2) ?></td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Footer -->
        <div class="invoice-footer">
            <p>Thank you for shopping with <?= View::e(config('app.name', 'TechStore')) ?>!</p>
            <p style="margin-top: 4px; font-size: 11px;">Computer-generated tax invoice. Eligible for official manufacturer warranty and return policies. All rights reserved.</p>
        </div>
    </div>

    <?php if ($autoPrint): ?>
        <script>
            window.addEventListener('DOMContentLoaded', function() {
                window.print();
            });
        </script>
    <?php endif; ?>

</body>
</html>
