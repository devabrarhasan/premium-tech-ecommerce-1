<?php
    /**
     * Public Order Tracking View (Worklog Page 18 & PRD Section 69)
     * 
     * @var string $orderNumber
     * @var string $phone
     * @var array|null $order
     * @var array|null $timeline
     * @var bool $searched
     * @var string|null $error
     * @var array $breadcrumbs
     * @var string $pageTitle
     */
    use App\Core\View;

    $hasOrder = !empty($order);
    $ordNum = $hasOrder ? ($order['order_number'] ?? '') : '';
    $displayNum = str_starts_with($ordNum, 'ORD-') ? substr($ordNum, 4) : $ordNum;
    $placedDate = $hasOrder && !empty($order['placed_at']) ? date('d M Y, h:i A', strtotime($order['placed_at'])) : '';
    $ordStatus = $hasOrder ? strtolower((string) ($order['order_status'] ?? 'pending')) : '';
    $payStatus = $hasOrder ? strtolower((string) ($order['payment_status'] ?? 'pending')) : '';
    $stages = $timeline['stages'] ?? [];
    $isCancelled = $timeline['is_cancelled'] ?? false;
    $items = $hasOrder ? ($order['items'] ?? []) : [];
    $total = $hasOrder ? (float) ($order['total_amount'] ?? 0) : 0;
?>

<div class="storefront-page-container">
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

        <div class="track-order-wrapper">

            <!-- Hero Section -->
            <div class="track-hero-section">
                <span class="track-badge-pill">Real-Time Logistics Tracking</span>
                <h1 class="track-main-title">Track Your Shipment</h1>
                <p class="track-sub-title">Enter your Order Number and Phone Number to monitor packaging, dispatch, and estimated delivery.</p>
            </div>

            <!-- Search Form Card -->
            <div class="track-search-card" id="public-track-search">
                <form action="/track-order" method="POST" class="track-search-form">
                    <?= csrf_field() ?>

                    <div class="track-inputs-row">
                        <div class="form-group flex-1">
                            <label for="track_order_number" class="form-label">Order Number / Order ID</label>
                            <div class="input-with-icon">
                                <svg class="input-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                                    <line x1="3" y1="6" x2="21" y2="6"/>
                                </svg>
                                <input type="text" 
                                       id="track_order_number" 
                                       name="order_number" 
                                       value="<?= View::e($orderNumber) ?>" 
                                       class="form-control" 
                                       placeholder="e.g. ORD-TN-10245 or 10245" 
                                       required>
                            </div>
                        </div>

                        <div class="form-group flex-1">
                            <label for="track_phone" class="form-label">Billing Phone / Email</label>
                            <div class="input-with-icon">
                                <svg class="input-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                                </svg>
                                <input type="text" 
                                       id="track_phone" 
                                       name="phone" 
                                       value="<?= View::e($phone) ?>" 
                                       class="form-control" 
                                       placeholder="e.g. 01712345678" 
                                       required>
                            </div>
                        </div>
                    </div>

                    <div class="track-form-submit">
                        <button type="submit" class="btn btn-primary btn-lg btn-track-submit">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="11" cy="11" r="8"/>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                            </svg>
                            <span>Track Order</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Error Notice -->
            <?php if (!empty($error)): ?>
                <div class="track-alert track-alert-error" role="alert">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    <div>
                        <strong class="alert-title">Order Lookup Failed</strong>
                        <p class="alert-desc"><?= View::e($error) ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Tracking Result Panel (PRD Section 69 & Worklog Page 18) -->
            <?php if ($hasOrder): ?>
                <div class="track-result-panel" id="track-result-container">
                    
                    <!-- Result Summary Header -->
                    <div class="track-result-header">
                        <div class="result-headline">
                            <span class="result-order-num">Order #<?= View::e($displayNum) ?></span>
                            <span class="order-status-pill status-<?= View::e($ordStatus) ?>">
                                <?= ucfirst(View::e($ordStatus)) ?>
                            </span>
                            <?php if ($payStatus === 'completed'): ?>
                                <span class="status-badge badge-success">Paid</span>
                            <?php else: ?>
                                <span class="status-badge badge-warning">Pending Payment</span>
                            <?php endif; ?>
                        </div>
                        <div class="result-date">
                            <span>Placed on <?= View::e($placedDate) ?></span>
                        </div>
                    </div>

                    <!-- 6-Stage Timeline (Worklog Page 18: Placed → Confirmed → Processing → Packed → Shipped → Delivered) -->
                    <div class="track-timeline-wrapper">
                        <h3 class="track-timeline-title">Logistics Status</h3>
                        
                        <?php if ($isCancelled): ?>
                            <div class="tracking-cancelled-alert">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"/>
                                    <line x1="15" y1="9" x2="9" y2="15"/>
                                    <line x1="9" y1="9" x2="15" y2="15"/>
                                </svg>
                                <div>
                                    <strong>This order has been cancelled.</strong>
                                    <p>Shipment processing has been stopped. Please reach out to customer support if you need further details.</p>
                                </div>
                            </div>
                        <?php elseif ($ordStatus === 'returned'): ?>
                            <div class="tracking-cancelled-alert" style="background: #fff7ed; border-color: #fed7aa; color: #9a3412;">
                                <span style="font-size: 20px;">📦</span>
                                <div>
                                    <strong style="color: #9a3412;">Product Returned to Store.</strong>
                                    <p style="color: #7c2d12;">This item has been received back by our warehouse and marked as Returned. Customers who paid online or completed COD can appeal for a refund from their customer account portal.</p>
                                    <a href="<?= url('/account/track-order?order=' . urlencode($ordNum)) ?>" class="btn btn-primary btn-sm" style="margin-top: 8px;">Go to Refund Appeal →</a>
                                </div>
                            </div>
                        <?php elseif ($ordStatus === 'refunded'): ?>
                            <div class="tracking-cancelled-alert" style="background: #ecfdf5; border-color: #a7f3d0; color: #065f46;">
                                <span style="font-size: 20px;">✅</span>
                                <div>
                                    <strong style="color: #065f46;">Refund Processed Successfully.</strong>
                                    <p style="color: #047857;">Payment refund has been completed and disbursed by admin. Thank you for shopping with us.</p>
                                </div>
                            </div>
                        <?php endif; ?>

                        <ol class="tracking-stepper-list public-stepper">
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

                    <!-- Order Snapshot & Items Breakdown -->
                    <div class="track-details-split">
                        
                        <!-- Destination Summary -->
                        <div class="track-info-block">
                            <h4 class="block-title">Shipping Destination</h4>
                            <p class="block-recipient"><strong><?= View::e($order['customer_name'] ?? 'Customer') ?></strong></p>
                            <p class="block-address">
                                <?= View::e($order['shipping_address'] ?? '') ?>, 
                                <?= View::e($order['shipping_district'] ?? 'Dhaka') ?>
                            </p>
                            <p class="block-phone">Phone: <?= View::e(substr($order['customer_phone'] ?? '', 0, 4) . '***' . substr($order['customer_phone'] ?? '', -4)) ?></p>
                        </div>

                        <!-- Items Snapshot -->
                        <div class="track-info-block">
                            <h4 class="block-title">Package Summary (<?= count($items) ?> items)</h4>
                            <ul class="track-items-summary-list">
                                <?php foreach ($items as $item): ?>
                                    <li class="track-item-entry">
                                        <span class="entry-title"><?= View::e($item['product_name'] ?? 'Product') ?></span>
                                        <span class="entry-qty">&times; <?= (int) ($item['quantity'] ?? 1) ?></span>
                                        <span class="entry-price">৳<?= number_format((float) ($item['subtotal'] ?? 0), 0) ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                            <div class="track-total-bar">
                                <span>Grand Total:</span>
                                <strong>৳<?= number_format($total, 0) ?></strong>
                            </div>
                        </div>

                    </div>

                    <!-- Footer Action -->
                    <div class="track-result-footer" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                        <a href="/track-order" class="btn btn-secondary btn-sm">Search Another Order</a>
                        <!-- WhatsApp Order Support (PRD Section 102 & Worklog Step 39) -->
                        <a 
                            href="<?= View::e(whatsapp()->getOrderSupportUrl($displayNum, (float)($order['total_amount'] ?? 0))) ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="btn btn-sm btn-whatsapp-support"
                            id="btn-whatsapp-track-support"
                            style="display: inline-flex; align-items: center; gap: 6px; background: rgba(37, 211, 102, 0.12); color: #25D366; border: 1px solid rgba(37, 211, 102, 0.35); text-decoration: none;"
                        >
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
                            </svg>
                            <span>WhatsApp Support</span>
                        </a>
                        <?php if (\App\Core\Session::get('user_id')): ?>
                            <a href="/account/orders/<?= urlencode($ordNum) ?>" class="btn btn-primary btn-sm">View Full Details in Account</a>
                        <?php else: ?>
                            <a href="/login" class="btn btn-primary btn-sm">Log in to Your Account</a>
                        <?php endif; ?>
                    </div>

                </div>
            <?php endif; ?>

        </div>

    </div>
</div>
