<?php
    /**
     * Customer Order Details & Tracking View (PRD Section 68 & 69 & Worklog Step 29)
     * 
     * @var object|array $user
     * @var array $order
     * @var array $timeline ['stages' => array, 'is_cancelled' => bool, 'cancelled_status' => string, 'current_status_label' => string]
     * @var int $wishlistCount
     * @var string $activeTab
     * @var array $breadcrumbs
     * @var string $pageTitle
     */
    use App\Core\View;

    $userName = is_array($user) ? ($user['name'] ?? 'Customer') : ($user->name ?? 'Customer');
    $ordNum = $order['order_number'] ?? '';
    $displayNum = str_starts_with($ordNum, 'ORD-') ? substr($ordNum, 4) : $ordNum;
    $placedDate = !empty($order['placed_at']) ? date('d M Y, h:i A', strtotime($order['placed_at'])) : date('d M Y');
    $ordStatus = strtolower((string) ($order['order_status'] ?? 'pending'));
    $payStatus = strtolower((string) ($order['payment_status'] ?? 'pending'));
    $payMethod = $order['payment_method'] ?? 'zinipay';

    $subtotal = (float) ($order['subtotal'] ?? 0);
    $discount = (float) ($order['discount_amount'] ?? 0);
    $shipping = (float) ($order['shipping_cost'] ?? 0);
    $tax = (float) ($order['tax_amount'] ?? 0);
    $total = (float) ($order['total_amount'] ?? 0);

    $items = $order['items'] ?? [];
    $payment = $order['payment'] ?? null;
    $stages = $timeline['stages'] ?? [];
    $isCancelled = $timeline['is_cancelled'] ?? false;
    $isReturned = ($ordStatus === 'returned');
    $isRefunded = ($ordStatus === 'refunded');
    $isOnlinePaid = ($payMethod !== 'cod' && in_array($payStatus, ['completed', 'paid'], true));
    $isCodPaid = ($payMethod === 'cod' && in_array($payStatus, ['completed', 'paid'], true));
    $isEligibleForRefund = ($isReturned && ($isOnlinePaid || $isCodPaid));
    $isCodUnpaidReturn = ($isReturned && $payMethod === 'cod' && !in_array($payStatus, ['completed', 'paid'], true));

    $deliveredTime = !empty($order['delivered_at']) ? strtotime($order['delivered_at']) : strtotime($order['updated_at'] ?? 'now');
    $daysSinceDelivery = (int) floor((time() - $deliveredTime) / 86400);
    $returnDaysRemaining = max(0, 7 - $daysSinceDelivery);
    $isWithinReturnWindow = ($daysSinceDelivery <= 7);
?>

<div class="account-page-container">
    <div class="container">

        <!-- Breadcrumb Navigation -->
        <nav class="breadcrumb-nav" aria-label="Breadcrumb">
            <ol class="breadcrumb-list">
                <?php foreach ($breadcrumbs as $crumb): ?>
                    <li class="breadcrumb-item <?= $crumb['url'] === null ? 'active' : '' ?>">
                        <?php if ($crumb['url'] !== null): ?>
                            <a href="<?= View::e($crumb['url']) ?>"><?= View::e($crumb['name']) ?></a>
                        <?php else: ?>
                            <span><?= View::e($crumb['name']) ?></span>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ol>
        </nav>

        <div class="account-layout-grid">

            <!-- Sidebar Partial (PRD Section 65) -->
            <?php require __DIR__ . '/partials/sidebar.php'; ?>

            <!-- Main Order Details Area (PRD Section 68 & 69) -->
            <main class="account-main-content">

                <!-- Header & Action Bar -->
                <div class="order-detail-header-card">
                    <div class="order-headline-wrap">
                        <div class="order-title-row">
                            <span class="order-id-badge" id="order-heading-number">Order #<?= View::e($displayNum) ?></span>
                            <span class="order-status-pill status-<?= View::e($ordStatus) ?>">
                                <?= ucfirst(View::e($ordStatus)) ?>
                            </span>
                            <?php if ($payStatus === 'completed' || $payStatus === 'paid'): ?>
                                <span class="status-badge badge-success">Paid</span>
                            <?php elseif ($payStatus === 'refunded'): ?>
                                <span class="status-badge" style="background: #e0e7ff; color: #4338ca;">Refunded</span>
                            <?php elseif ($payStatus === 'failed'): ?>
                                <span class="status-badge badge-danger">Payment Failed</span>
                            <?php else: ?>
                                <span class="status-badge badge-warning">Payment Pending</span>
                            <?php endif; ?>
                        </div>
                        <p class="order-date-text">Placed on <?= View::e($placedDate) ?></p>
                    </div>

                    <div class="order-header-actions" style="display: flex; gap: 8px; flex-wrap: wrap;">
                        <!-- Track Shipment Button (Section 9 & 10) -->
                        <a href="<?= url('/account/track-order?order=' . urlencode($ordNum)) ?>" class="btn btn-secondary btn-sm" title="Track Live Order Shipment">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/>
                                <polyline points="12 6 12 12 16 14"/>
                            </svg>
                            <span>Track Order</span>
                        </a>

                        <!-- Printable Tax Invoice Button (Section 9) -->
                        <a href="<?= url('/account/orders/' . urlencode($ordNum) . '/invoice') ?>" target="_blank" class="btn btn-secondary btn-sm" title="View & Print Official Invoice">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="6 9 6 2 18 2 18 9"/>
                                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                                <rect x="6" y="14" width="12" height="8"/>
                            </svg>
                            <span>Invoice</span>
                        </a>

                        <?php if (in_array($ordStatus, ['pending', 'confirmed', 'processing'], true)): ?>
                            <!-- Cancel Order Button (Section 8 & 9) -->
                            <button type="button" class="btn btn-danger-outline btn-sm" onclick="openCancelOrderModal('<?= View::e($ordNum) ?>')">
                                <span>Cancel Order</span>
                            </button>
                        <?php elseif ($ordStatus === 'delivered'): ?>
                            <!-- Return & Review Actions for Delivered Products (Section 9) -->
                            <?php if ($isWithinReturnWindow): ?>
                                <a href="<?= url('/account/returns') ?>" class="btn btn-secondary btn-sm" title="Return eligible within 7-day window">
                                    <span>Request Return (<?= $returnDaysRemaining ?>d left)</span>
                                </a>
                            <?php endif; ?>
                            <a href="<?= url('/account/reviews') ?>" class="btn btn-secondary btn-sm">
                                <span>Write Review</span>
                            </a>
                        <?php endif; ?>

                        <!-- Re-order Button (Worklog Step 29) -->
                        <form action="<?= url('/account/orders/' . urlencode($ordNum) . '/reorder') ?>" method="POST" class="reorder-form" style="margin: 0;">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-primary btn-sm">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="1 4 1 10 7 10"/>
                                    <path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/>
                                </svg>
                                <span>Re-order</span>
                            </button>
                        </form>

                        <!-- WhatsApp Order Support Button (PRD Section 102 & Worklog Step 39) -->
                        <a 
                            href="<?= View::e(whatsapp()->getOrderSupportUrl($displayNum, (float)($order['total_amount'] ?? 0))) ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="btn btn-sm btn-whatsapp-support"
                            id="btn-whatsapp-order-support"
                            title="Instant Order Assistance via WhatsApp"
                            style="display: inline-flex; align-items: center; gap: 6px; background: rgba(37, 211, 102, 0.12); color: #25D366; border: 1px solid rgba(37, 211, 102, 0.35); text-decoration: none;"
                        >
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
                            </svg>
                            <span>WhatsApp Support</span>
                        </a>
                    </div>
                </div>

                <!-- Visual Tracking Timeline (PRD Section 69 & Worklog Page 18) -->
                <section class="order-tracking-timeline-card" aria-label="Order Tracking Timeline">
                    <div class="card-inner-header">
                        <h2 class="card-inner-title">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/>
                                <polyline points="12 6 12 12 16 14"/>
                            </svg>
                            <span>Shipment & Delivery Timeline</span>
                        </h2>
                        <?php if ($isCancelled): ?>
                            <span class="timeline-status-badge badge-cancelled">Order Cancelled</span>
                        <?php elseif ($isReturned): ?>
                            <span class="timeline-status-badge" style="background: #fff7ed; color: #c2410c; border: 1px solid #fed7aa;">Order Returned</span>
                        <?php elseif ($isRefunded): ?>
                            <span class="timeline-status-badge badge-success">Order Refunded</span>
                        <?php else: ?>
                            <span class="timeline-status-badge badge-active">Current: <?= ucfirst(View::e($ordStatus)) ?></span>
                        <?php endif; ?>
                    </div>

                    <?php if ($isCancelled): ?>
                        <div class="tracking-cancelled-alert">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/>
                                <line x1="15" y1="9" x2="9" y2="15"/>
                                <line x1="9" y1="9" x2="15" y2="15"/>
                            </svg>
                            <div>
                                <strong>This order has been cancelled.</strong>
                                <p>This order will no longer progress through shipping stages. If you require further assistance or a refund inquiry, please contact our support team.</p>
                            </div>
                        </div>
                    <?php elseif ($isReturned): ?>
                        <div style="background: #fff7ed; border: 1.5px solid #fed7aa; border-radius: 12px; padding: 18px 20px; display: flex; align-items: flex-start; gap: 14px; margin-bottom: 20px;">
                            <div style="font-size: 20px;">📦</div>
                            <div>
                                <strong style="color: #9a3412; font-size: 14.5px;">Product Returned to Store</strong>
                                <p style="margin: 3px 0 0; font-size: 13.5px; color: #7c2d12;">
                                    This product has been returned to our warehouse and recorded as <strong>Returned</strong>.
                                    <?php if ($isEligibleForRefund): ?>
                                        You can appeal for a refund below using your payment account details.
                                    <?php elseif ($isCodUnpaidReturn): ?>
                                        As this was a Cash on Delivery order returned without collecting payment, no refund appeal is applicable.
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                    <?php elseif ($isRefunded): ?>
                        <div style="background: #ecfdf5; border: 1.5px solid #a7f3d0; border-radius: 12px; padding: 18px 20px; display: flex; align-items: flex-start; gap: 14px; margin-bottom: 20px;">
                            <div style="font-size: 20px;">✅</div>
                            <div>
                                <strong style="color: #065f46; font-size: 14.5px;">Refund Completed</strong>
                                <p style="margin: 3px 0 0; font-size: 13.5px; color: #047857;">
                                    Payment refund of <strong>৳<?= number_format((float)($order['total_amount'] ?? 0), 2) ?></strong> has been successfully processed and disbursed.
                                </p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="tracking-stepper-wrap">
                        <ol class="tracking-stepper-list">
                            <?php foreach ($stages as $step): ?>
                                <li class="stepper-step step-<?= View::e($step['state']) ?> <?= $step['is_current'] ? 'is-current' : '' ?>" data-step="<?= View::e($step['key']) ?>">
                                    <div class="step-indicator-wrap">
                                        <div class="step-icon">
                                            <?php if ($step['is_complete']): ?>
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                                            <?php elseif ($step['is_current']): ?>
                                                <span class="pulsing-dot"></span>
                                            <?php else: ?>
                                                <span class="dot-future"></span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="step-line"></div>
                                    </div>
                                    <div class="step-details">
                                        <span class="step-label"><?= View::e($step['label']) ?></span>
                                        <?php if (!empty($step['timestamp'])): ?>
                                            <span class="step-time"><?= View::e($step['timestamp']) ?></span>
                                        <?php else: ?>
                                            <span class="step-pending-text">Pending</span>
                                        <?php endif; ?>
                                        <?php if (!empty($step['description'])): ?>
                                            <p class="step-desc"><?= View::e($step['description']) ?></p>
                                        <?php endif; ?>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    </div>
                </section>

                <div class="order-content-split-grid">

                    <!-- Left Column: Products List (PRD Section 68) -->
                    <section class="order-items-card" aria-label="Purchased Products">
                        <div class="card-inner-header">
                            <h2 class="card-inner-title">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="2" y="7" width="20" height="14" rx="2" ry="2"/>
                                    <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>
                                </svg>
                                <span>Ordered Items (<?= count($items) ?>)</span>
                            </h2>
                        </div>

                        <div class="order-items-table-wrap">
                            <table class="order-items-table" id="table-order-line-items">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>SKU</th>
                                        <th style="text-align: center;">Qty</th>
                                        <th style="text-align: right;">Price</th>
                                        <th style="text-align: right;">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($items as $item): ?>
                                        <?php
                                            $itemPrice = (float) ($item['price'] ?? 0);
                                            $itemQty = (int) ($item['quantity'] ?? 1);
                                            $itemSub = (float) ($item['subtotal'] ?? ($itemPrice * $itemQty));
                                            $prodName = $item['product_name'] ?? 'Product';
                                            $sku = $item['sku'] ?? 'N/A';
                                            $variant = $item['variant_info'] ?? '';
                                            $thumb = $item['thumbnail'] ?? '/assets/images/placeholder.png';
                                        ?>
                                        <tr class="item-row">
                                            <td class="col-item-product">
                                                <div class="item-product-flex">
                                                    <div class="item-thumb-box">
                                                        <img src="<?= View::e($thumb) ?>" alt="<?= View::e($prodName) ?>" loading="lazy" onerror="this.src='/assets/images/placeholder.png';">
                                                    </div>
                                                    <div class="item-meta">
                                                        <h4 class="item-title"><?= View::e($prodName) ?></h4>
                                                        <?php if (!empty($variant)): ?>
                                                            <span class="item-variant"><?= View::e($variant) ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="col-item-sku">
                                                <code class="sku-code"><?= View::e($sku) ?></code>
                                            </td>
                                            <td class="col-item-qty" style="text-align: center;">
                                                <span class="qty-badge">&times; <?= $itemQty ?></span>
                                            </td>
                                            <td class="col-item-price" style="text-align: right;">
                                                <span>৳<?= number_format($itemPrice, 0) ?></span>
                                            </td>
                                            <td class="col-item-subtotal" style="text-align: right;">
                                                <strong class="subtotal-val">৳<?= number_format($itemSub, 0) ?></strong>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Mobile Items List -->
                        <div class="order-items-mobile-list">
                            <?php foreach ($items as $item): ?>
                                <?php
                                    $itemPrice = (float) ($item['price'] ?? 0);
                                    $itemQty = (int) ($item['quantity'] ?? 1);
                                    $itemSub = (float) ($item['subtotal'] ?? ($itemPrice * $itemQty));
                                    $prodName = $item['product_name'] ?? 'Product';
                                    $sku = $item['sku'] ?? 'N/A';
                                    $variant = $item['variant_info'] ?? '';
                                    $thumb = $item['thumbnail'] ?? '/assets/images/placeholder.png';
                                ?>
                                <div class="item-mobile-row">
                                    <div class="item-thumb-box">
                                        <img src="<?= View::e($thumb) ?>" alt="<?= View::e($prodName) ?>" onerror="this.src='/assets/images/placeholder.png';">
                                    </div>
                                    <div class="item-mobile-info">
                                        <h4 class="item-title"><?= View::e($prodName) ?></h4>
                                        <div class="item-mobile-sub">
                                            <span>৳<?= number_format($itemPrice, 0) ?> &times; <?= $itemQty ?></span>
                                            <strong class="item-sub-highlight">৳<?= number_format($itemSub, 0) ?></strong>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Financial Totals Summary (PRD Section 68) -->
                        <div class="order-financial-breakdown">
                            <div class="breakdown-row">
                                <span class="b-label">Subtotal</span>
                                <span class="b-val">৳<?= number_format($subtotal, 0) ?></span>
                            </div>

                            <?php if ($discount > 0): ?>
                                <div class="breakdown-row discount-row">
                                    <span class="b-label">Coupon Discount <?= !empty($order['coupon_code']) ? '(' . View::e($order['coupon_code']) . ')' : '' ?></span>
                                    <span class="b-val">-৳<?= number_format($discount, 0) ?></span>
                                </div>
                            <?php endif; ?>

                            <div class="breakdown-row">
                                <span class="b-label">Shipping & Handling</span>
                                <span class="b-val"><?= $shipping > 0 ? '৳' . number_format($shipping, 0) : '<span class="badge-free">Free</span>' ?></span>
                            </div>

                            <?php if ($tax > 0): ?>
                                <div class="breakdown-row">
                                    <span class="b-label">VAT / Tax</span>
                                    <span class="b-val">৳<?= number_format($tax, 0) ?></span>
                                </div>
                            <?php endif; ?>

                            <div class="breakdown-row total-row">
                                <span class="b-label-total">Grand Total</span>
                                <span class="b-val-total">৳<?= number_format($total, 0) ?></span>
                            </div>
                        </div>

                    </section>

                    <!-- Right Column: Delivery & Payment Details (PRD Section 68) -->
                    <div class="order-sidebar-col">
                        
                        <!-- Shipping Destination Card (PRD Section 68) -->
                        <div class="order-info-card" id="card-shipping-destination">
                            <div class="card-inner-header">
                                <h3 class="card-sub-title">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                        <circle cx="12" cy="10" r="3"/>
                                    </svg>
                                    <span>Delivery Destination</span>
                                </h3>
                            </div>
                            <div class="card-info-content">
                                <p class="dest-recipient-name"><strong><?= View::e($order['customer_name'] ?? $userName) ?></strong></p>
                                <p class="dest-phone"><?= View::e($order['customer_phone'] ?? '') ?></p>
                                <p class="dest-email"><?= View::e($order['customer_email'] ?? '') ?></p>
                                <hr class="info-divider">
                                <address class="dest-address-text">
                                    <?= nl2br(View::e($order['shipping_address'] ?? '')) ?><br>
                                    <?php if (!empty($order['shipping_area'])): ?>
                                        <?= View::e($order['shipping_area']) ?>, 
                                    <?php endif; ?>
                                    <?= View::e($order['shipping_district'] ?? 'Dhaka') ?>
                                    <?php if (!empty($order['shipping_division'])): ?>
                                        , <?= View::e($order['shipping_division']) ?>
                                    <?php endif; ?>
                                </address>
                            </div>
                        </div>

                        <!-- Payment Information Card (PRD Section 68 & Worklog Step 29) -->
                        <div class="order-info-card" id="card-payment-details">
                            <div class="card-inner-header">
                                <h3 class="card-sub-title">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="1" y="4" width="22" height="16" rx="2" ry="2"/>
                                        <line x1="1" y1="10" x2="23" y2="10"/>
                                    </svg>
                                    <span>Payment Details</span>
                                </h3>
                            </div>
                            <div class="card-info-content">
                                <div class="info-key-val">
                                    <span class="k-label">Method:</span>
                                    <span class="k-val"><strong><?= $payMethod === 'cod' ? 'Cash on Delivery (COD)' : 'ZiniPay Gateway' ?></strong></span>
                                </div>
                                <div class="info-key-val">
                                    <span class="k-label">Payment Status:</span>
                                    <span class="k-val">
                                        <?php if ($payStatus === 'completed'): ?>
                                            <span class="status-badge badge-success">Completed (Paid)</span>
                                        <?php elseif ($payStatus === 'failed'): ?>
                                            <span class="status-badge badge-danger">Failed</span>
                                        <?php else: ?>
                                            <span class="status-badge badge-warning">Pending Payment</span>
                                        <?php endif; ?>
                                    </span>
                                </div>
                                <?php if (!empty($payment['invoice_id'])): ?>
                                    <div class="info-key-val">
                                        <span class="k-label">Invoice ID:</span>
                                        <code class="k-code"><?= View::e($payment['invoice_id']) ?></code>
                                    </div>
                                <?php endif; ?>
                                <?php if (!empty($payment['transaction_id'])): ?>
                                    <div class="info-key-val">
                                        <span class="k-label">Transaction ID:</span>
                                        <code class="k-code"><?= View::e($payment['transaction_id']) ?></code>
                                    </div>
                                <?php endif; ?>

                                <?php if ($payStatus !== 'completed' && $payMethod !== 'cod' && !$isCancelled): ?>
                                    <div class="retry-payment-cta-box">
                                        <p class="cta-note">Payment is incomplete. You can securely settle the dues online:</p>
                                        <a href="/payment/zinipay/pay/<?= urlencode($ordNum) ?>" class="btn btn-primary btn-sm btn-block">
                                            Pay Now with ZiniPay
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                    </div>

                </div>

            </main>

        </div>

    </div>
</div>

<!-- Cancel Order Confirmation Modal (Specification Section 8 & 9) -->
<div class="account-modal-overlay" id="cancel-order-modal" style="display: none;">
    <div class="account-modal-dialog">
        <div class="account-modal-header">
            <div class="modal-header-icon modal-icon-danger">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
            </div>
            <div>
                <h3 class="modal-title">Cancel this order?</h3>
                <p class="modal-subtitle">Order <span id="cancel-modal-ordernum" class="font-mono font-bold">#<?= View::e($ordNum) ?></span></p>
            </div>
            <button type="button" class="modal-close-btn" onclick="TechModal.close('cancel-order-modal')" aria-label="Close modal">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <form method="POST" id="cancel-order-form" action="<?= url('/account/orders/' . urlencode($ordNum) . '/cancel') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="order_number" id="cancel-modal-order-input" value="<?= View::e($ordNum) ?>" />

            <div class="account-modal-body">
                <p style="font-size: 14px; color: var(--text-secondary); margin-bottom: 16px;">
                    Are you sure you want to cancel order #<?= View::e($ordNum) ?>? Once cancelled, reserved stock is returned to the store inventory.
                </p>

                <div class="form-group" style="margin-bottom: 0;">
                    <label for="cancel-reason-select" class="form-label">Reason for cancellation *</label>
                    <select name="reason" id="cancel-reason-select" class="form-select" required>
                        <option value="Changed my mind">Changed my mind</option>
                        <option value="Ordered by mistake">Ordered by mistake</option>
                        <option value="Found a better price elsewhere">Found a better price elsewhere</option>
                        <option value="Delivery time is too long">Delivery time is too long</option>
                        <option value="Need to change shipping address or items">Need to change shipping address or items</option>
                        <option value="Payment issue">Payment issue</option>
                        <option value="Other reason">Other reason</option>
                    </select>
                </div>
            </div>

            <div class="account-modal-footer">
                <button type="button" class="btn btn-secondary" onclick="TechModal.close('cancel-order-modal')">
                    Keep Order
                </button>
                <button type="submit" class="btn btn-danger">
                    Cancel Order
                </button>
            </div>
        </form>
    </div>
</div>
