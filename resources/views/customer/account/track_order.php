<?php
    /**
     * Customer Track Order Page (User Panel)
     * Displays dedicated full-width tracking cards for running & historical customer orders.
     * 5-Step Progress System (Placed -> Confirmed -> Processing -> Shipped -> Delivered)
     * Dynamic Line Filling, Blur Overlays for Cancelled / Returned / Refunded,
     * Action Buttons (View Invoice, Cancel Order, Returns & Refunds with 7-Day Window).
     * 
     * @var object|array $user
     * @var array $orders
     * @var int $wishlistCount
     * @var string $activeTab
     * @var array $breadcrumbs
     * @var string $pageTitle
     */
    use App\Core\View;

    $userName = is_array($user) ? ($user['name'] ?? 'Customer') : ($user->name ?? 'Customer');
?>

<div class="account-page-container">
    <div class="container">

        <!-- Breadcrumbs -->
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

            <!-- Sidebar Partial -->
            <?php require __DIR__ . '/partials/sidebar.php'; ?>

            <!-- Main Tracking Content -->
            <main class="account-main-content">

                <!-- Header -->
                <div class="account-section-header">
                    <div class="section-title-wrap">
                        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 4px;">
                            <h1 class="page-main-heading">Track Order Shipment</h1>
                            <span class="user-orders-total-badge"><?= count($orders ?? []) ?> Orders</span>
                        </div>
                        <p class="section-subtitle">Real-time parcel tracking, continuous milestone progression, and courier delivery updates.</p>
                    </div>

                    <div class="header-extra-action">
                        <a href="<?= url('/account/orders') ?>" class="btn btn-secondary btn-sm">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="3" width="7" height="7"/>
                                <rect x="14" y="3" width="7" height="7"/>
                                <rect x="14" y="14" width="7" height="7"/>
                                <rect x="3" y="14" width="7" height="7"/>
                            </svg>
                            <span>All Orders Table</span>
                        </a>
                    </div>
                </div>

                <!-- Flash Messages -->
                <?php if ($flashSuccess = \App\Core\Session::getFlash('success')): ?>
                    <div class="account-alert alert-success" role="alert" style="margin-bottom: 20px;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                            <polyline points="22 4 12 14.01 9 11.01"/>
                        </svg>
                        <span><?= View::e($flashSuccess) ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($flashError = \App\Core\Session::getFlash('error')): ?>
                    <div class="account-alert alert-danger" role="alert" style="margin-bottom: 20px;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        <span><?= View::e($flashError) ?></span>
                    </div>
                <?php endif; ?>

                <?php if (empty($orders)): ?>
                    <div class="account-empty-card">
                        <div class="empty-card-icon">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <rect x="1" y="3" width="15" height="13"/>
                                <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/>
                                <circle cx="5.5" cy="18.5" r="2.5"/>
                                <circle cx="18.5" cy="18.5" r="2.5"/>
                            </svg>
                        </div>
                        <h3 class="empty-card-title">No orders to track</h3>
                        <p class="empty-card-desc">You have no active shipments in transit at the moment.</p>
                        <a href="<?= url('/shop') ?>" class="btn btn-primary" style="margin-top: 12px;">Start Shopping</a>
                    </div>
                <?php else: ?>

                    <!-- Full-Width Tracking Cards Stack -->
                    <div class="tracking-cards-stack">
                        <?php foreach ($orders as $order): ?>
                            <?php
                                $oid = (int) $order['id'];
                                $orderNum = $order['order_number'] ?? ('#' . $oid);
                                $status = strtolower((string) ($order['order_status'] ?? 'pending'));
                                $payMethod = strtolower((string) ($order['payment_method'] ?? 'zinipay'));
                                $payStatus = strtolower((string) ($order['payment_status'] ?? 'pending'));
                                
                                $isOnlinePaid = ($payMethod !== 'cod' && in_array($payStatus, ['completed', 'paid'], true));
                                $isCod = ($payMethod === 'cod');
                                $hasCodDelivered = ($isCod && !empty($order['delivered_at']));

                                $courierName = !empty($order['courier_name']) ? $order['courier_name'] : 'Steadfast Courier';
                                $trackingCode = !empty($order['tracking_code']) ? $order['tracking_code'] : ('TS-' . strtoupper(substr(md5($orderNum), 0, 8)));
                                
                                $placedDate = !empty($order['placed_at']) ? date('d M Y, h:i A', strtotime((string)$order['placed_at'])) : date('d M Y');
                                $deliveredDate = !empty($order['delivered_at']) ? date('d M Y, h:i A', strtotime((string)$order['delivered_at'])) : null;
                                
                                // 7-Day Window Calculation
                                $deliveredTs = !empty($order['delivered_at']) ? strtotime($order['delivered_at']) : strtotime($order['updated_at'] ?? 'now');
                                $isWithin7Days = ($status === 'delivered') && ((time() - $deliveredTs) <= (7 * 86400));
                                $daysRemaining = max(0, 7 - (int) floor((time() - $deliveredTs) / 86400));

                                // 5 Steps definition
                                // Step 1: Order Placed
                                // Step 2: Confirmed
                                // Step 3: Processing
                                // Step 4: Shipped
                                // Step 5: Delivered

                                $isCancelled = ($status === 'cancelled');
                                $isReturned = ($status === 'returned');
                                $isRefunded = ($status === 'refunded');
                                $isDelivered = ($status === 'delivered');

                                // Determine fill percentage & active steps
                                $progressPercent = 25; // default Placed to Confirmed initially filled
                                $stepActive = [1 => true, 2 => true, 3 => false, 4 => false, 5 => false];

                                if ($status === 'processing') {
                                    $progressPercent = 50;
                                    $stepActive = [1 => true, 2 => true, 3 => true, 4 => false, 5 => false];
                                } elseif ($status === 'shipped') {
                                    $progressPercent = 75;
                                    $stepActive = [1 => true, 2 => true, 3 => true, 4 => true, 5 => false];
                                } elseif ($status === 'delivered') {
                                    $progressPercent = 100;
                                    $stepActive = [1 => true, 2 => true, 3 => true, 4 => true, 5 => true];
                                } elseif ($isCancelled) {
                                    // Kept at filled steps before cancel
                                    $progressPercent = 25;
                                    $stepActive = [1 => true, 2 => true, 3 => false, 4 => false, 5 => false];
                                } elseif ($isReturned) {
                                    if (!empty($order['delivered_at'])) {
                                        $progressPercent = 100;
                                        $stepActive = [1 => true, 2 => true, 3 => true, 4 => true, 5 => true];
                                    } else {
                                        $progressPercent = 75;
                                        $stepActive = [1 => true, 2 => true, 3 => true, 4 => true, 5 => false];
                                    }
                                } elseif ($isRefunded) {
                                    $progressPercent = 100;
                                    $stepActive = [1 => true, 2 => true, 3 => true, 4 => true, 5 => true];
                                }

                                // Cancel button allowed on steps 1-3 (placed, confirmed, processing)
                                $showCancelBtn = in_array($status, ['pending', 'confirmed', 'processing'], true);

                                // View invoice allowed on all 5 steps (unless refunded or cancelled without items)
                                $showInvoiceBtn = in_array($status, ['pending', 'confirmed', 'processing', 'shipped', 'delivered'], true);

                                $items = $order['items'] ?? [];
                                $totalAmount = number_format((float) ($order['total_amount'] ?? 0), 2);
                            ?>

                            <div class="full-track-card" id="track-card-<?= View::e($orderNum) ?>">
                                <!-- Card Top Row: Order ID, Courier Meta & Status -->
                                <div class="track-card-top-bar">
                                    <div class="track-meta-left">
                                        <div style="display: flex; align-items: center; gap: 8px;">
                                            <span class="track-order-num font-mono font-bold">#<?= View::e($orderNum) ?></span>
                                            <span class="track-status-pill st-pill-<?= $status ?>"><?= ucfirst($status) ?></span>
                                        </div>
                                        <div class="track-sub-details">
                                            <span>Placed: <?= $placedDate ?></span>
                                            <span>&bull;</span>
                                            <span><?= count($items) ?> <?= count($items) === 1 ? 'item' : 'items' ?> (৳<?= $totalAmount ?>)</span>
                                            <span>&bull;</span>
                                            <span style="font-weight: 600;">
                                                <?= $isOnlinePaid ? 'Online Paid' : ($isCod ? ($hasCodDelivered ? 'COD Paid' : 'COD') : ucfirst($payMethod)) ?>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="track-courier-box">
                                        <div class="courier-badge">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <rect x="1" y="3" width="15" height="13"/>
                                                <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/>
                                                <circle cx="5.5" cy="18.5" r="2.5"/>
                                                <circle cx="18.5" cy="18.5" r="2.5"/>
                                            </svg>
                                            <span><strong><?= View::e($courierName) ?>:</strong> <?= View::e($trackingCode) ?></span>
                                        </div>
                                    </div>
                                </div>

                                <!-- 5-Step Timeline Area with Real-World Filling Line -->
                                <div class="track-timeline-wrapper <?= ($isCancelled || $isReturned || $isRefunded) ? 'has-blur-overlay' : '' ?>">
                                    <div class="steps-progress-container">
                                        <!-- Background Track Line -->
                                        <div class="steps-track-bg"></div>
                                        <!-- Active Filling Line -->
                                        <div class="steps-track-fill" style="width: <?= $progressPercent ?>%;"></div>

                                        <!-- 5 Step Nodes -->
                                        <div class="step-node-col <?= $stepActive[1] ? 'step-completed' : '' ?>">
                                            <div class="step-circle">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                                            </div>
                                            <span class="step-title">Order Placed</span>
                                            <span class="step-desc">Received</span>
                                        </div>

                                        <div class="step-node-col <?= $stepActive[2] ? 'step-completed' : '' ?>">
                                            <div class="step-circle">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                                            </div>
                                            <span class="step-title">Confirmed</span>
                                            <span class="step-desc">Order Verified</span>
                                        </div>

                                        <div class="step-node-col <?= $stepActive[3] ? 'step-completed' : '' ?>">
                                            <div class="step-circle">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                            </div>
                                            <span class="step-title">Processing</span>
                                            <span class="step-desc">Packaging</span>
                                        </div>

                                        <div class="step-node-col <?= $stepActive[4] ? 'step-completed' : '' ?>">
                                            <div class="step-circle">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                                            </div>
                                            <span class="step-title">Shipped</span>
                                            <span class="step-desc">In Transit</span>
                                        </div>

                                        <div class="step-node-col <?= $stepActive[5] ? 'step-completed' : '' ?>">
                                            <div class="step-circle">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
                                            </div>
                                            <span class="step-title">Delivered</span>
                                            <span class="step-desc">Fulfilled</span>
                                        </div>
                                    </div>

                                    <!-- Blur Backdrop Overlay for Cancelled -->
                                    <?php if ($isCancelled): ?>
                                        <div class="timeline-blur-overlay blur-overlay-cancelled">
                                            <div class="blur-center-card card-cancelled-theme">
                                                <div class="overlay-icon-wrap">
                                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="2.5">
                                                        <circle cx="12" cy="12" r="10"/>
                                                        <line x1="15" y1="9" x2="9" y2="15"/>
                                                        <line x1="9" y1="9" x2="15" y2="15"/>
                                                    </svg>
                                                </div>
                                                <div class="overlay-text-wrap">
                                                    <h4 class="overlay-title">Order Cancelled</h4>
                                                    <p class="overlay-desc">This shipment has been voided and hardware items restocked.</p>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Blur Backdrop Overlay for Returned -->
                                    <?php if ($isReturned): ?>
                                        <div class="timeline-blur-overlay blur-overlay-returned">
                                            <div class="blur-center-card card-returned-theme">
                                                <div class="overlay-icon-wrap">
                                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#D97706" stroke-width="2.5">
                                                        <polyline points="1 4 1 10 7 10"/>
                                                        <path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/>
                                                    </svg>
                                                </div>
                                                <div class="overlay-text-wrap">
                                                    <h4 class="overlay-title">Product Returned</h4>
                                                    <p class="overlay-desc">
                                                        <?= !empty($order['delivered_at']) 
                                                            ? 'Product safely returned to warehouse after delivery verification.' 
                                                            : 'Package returned directly by courier without acceptance.' ?>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Blur Backdrop Overlay for Refunded -->
                                    <?php if ($isRefunded): ?>
                                        <div class="timeline-blur-overlay blur-overlay-refunded">
                                            <div class="blur-center-card card-refunded-theme">
                                                <div class="overlay-icon-wrap">
                                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2.5">
                                                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                                        <polyline points="22 4 12 14.01 9 11.01"/>
                                                    </svg>
                                                </div>
                                                <div class="overlay-text-wrap">
                                                    <h4 class="overlay-title">Refund Completed</h4>
                                                    <p class="overlay-desc">Payment has been officially settled and verified by store accounts.</p>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- Card Footer Actions (Context-sensitive per user specifications) -->
                                <div class="track-card-footer-actions">
                                    <div class="footer-left-info">
                                        <?php if ($status === 'delivered'): ?>
                                            <?php if ($isWithin7Days): ?>
                                                <span class="return-window-badge">
                                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                                    Return Window Active (<?= $daysRemaining ?> days remaining)
                                                </span>
                                            <?php else: ?>
                                                <span class="return-window-expired">7-Day Return Window Concluded</span>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>

                                    <div class="footer-btn-group">
                                        <!-- View Invoice: Active on steps 1-5 -->
                                        <?php if ($showInvoiceBtn): ?>
                                            <button type="button" 
                                                    class="btn btn-secondary btn-sm btn-open-track-invoice" 
                                                    data-order-number="<?= View::e($orderNum) ?>">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                                    <polyline points="14 2 14 8 20 8"/>
                                                </svg>
                                                <span>View Invoice</span>
                                            </button>
                                        <?php endif; ?>

                                        <!-- Cancel Order: Allowed on Steps 1-3 only -->
                                        <?php if ($showCancelBtn): ?>
                                            <button type="button" 
                                                    class="btn btn-danger-outline btn-sm" 
                                                    onclick="openCancelOrderModal('<?= View::e($orderNum) ?>')">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <circle cx="12" cy="12" r="10"/>
                                                    <line x1="15" y1="9" x2="9" y2="15"/>
                                                    <line x1="9" y1="9" x2="15" y2="15"/>
                                                </svg>
                                                <span>Cancel Order</span>
                                            </button>
                                        <?php endif; ?>

                                        <!-- Delivered within 7 days: Go to Returns & Refunds -->
                                        <?php if ($status === 'delivered' && $isWithin7Days): ?>
                                            <a href="<?= url('/account/returns?tab=returnable&order=' . $orderNum) ?>" 
                                               class="btn btn-primary btn-sm" 
                                               style="background: #D97706; border-color: #D97706;">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <polyline points="1 4 1 10 7 10"/>
                                                    <path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/>
                                                </svg>
                                                <span>Request Return / Refund</span>
                                            </a>
                                        <?php endif; ?>

                                        <!-- Cancelled and Online Paid: Button to Returns & Refunds -->
                                        <?php if ($isCancelled && $isOnlinePaid): ?>
                                            <a href="<?= url('/account/returns?tab=refundable&order=' . $orderNum) ?>" 
                                               class="btn btn-primary btn-sm" 
                                               style="background: #EA580C; border-color: #EA580C;">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                                                </svg>
                                                <span>Apply for Online Refund</span>
                                            </a>
                                        <?php endif; ?>

                                        <!-- Returned and eligible for refund (Online Paid OR COD delivered): Go to Returns & Refunds -->
                                        <?php if ($isReturned && ($isOnlinePaid || $hasCodDelivered)): ?>
                                            <a href="<?= url('/account/returns?tab=refundable&order=' . $orderNum) ?>" 
                                               class="btn btn-primary btn-sm" 
                                               style="background: #059669; border-color: #059669;">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                                                </svg>
                                                <span>Claim Return Refund</span>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                <?php endif; ?>

            </main>

        </div>
    </div>
</div>

<!-- Invoice Preview Modal -->
<div id="track-invoice-modal" class="account-modal-overlay" style="display: none;">
    <div class="account-modal-dialog" style="max-width: 680px; width: 95%;">
        <div class="account-modal-header">
            <div class="modal-header-icon" style="background: #FFF7ED; color: #EA580C;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="16" y1="13" x2="8" y2="13"/>
                    <line x1="16" y1="17" x2="8" y2="17"/>
                </svg>
            </div>
            <div>
                <h3 class="modal-title" id="track-inv-order-title">Official Order Invoice</h3>
                <p class="modal-subtitle">Official verified customer receipt</p>
            </div>
            <button type="button" class="modal-close-btn" onclick="closeTrackModal('track-invoice-modal')" aria-label="Close modal">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <div class="account-modal-body" id="track-invoice-content" style="max-height: 70vh; overflow-y: auto;">
            <div style="text-align: center; padding: 40px; color: #64748B;">
                <div class="cust-spinner" style="margin: 0 auto 12px;"></div>
                Loading official invoice...
            </div>
        </div>

        <div class="account-modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeTrackModal('track-invoice-modal')">Close</button>
            <a href="#" id="track-inv-print-btn" target="_blank" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 8px;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="6 9 6 2 18 2 18 9"/>
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                    <rect x="6" y="14" width="12" height="8"/>
                </svg>
                <span>Print Invoice</span>
            </a>
        </div>
    </div>
</div>

<!-- Cancel Order Confirmation Modal -->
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
                <p class="modal-subtitle">Order <span id="cancel-modal-ordernum" class="font-mono font-bold"></span></p>
            </div>
            <button type="button" class="modal-close-btn" onclick="closeTrackModal('cancel-order-modal')" aria-label="Close modal">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <form method="POST" id="cancel-order-form" action="<?= url('/account/orders/cancel') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="order_number" id="cancel-modal-order-input" value="" />

            <div class="account-modal-body">
                <p style="font-size: 14px; color: var(--text-secondary); margin-bottom: 16px;">
                    Are you sure you want to cancel this order? Once cancelled, items will be restocked immediately.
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
                <button type="button" class="btn btn-secondary" onclick="closeTrackModal('cancel-order-modal')">
                    Keep Order
                </button>
                <button type="submit" class="btn btn-danger">
                    Cancel Order
                </button>
            </div>
        </form>
    </div>
</div>

<style>
/* Full-Width Tracking Cards Stack */
.user-orders-total-badge {
    background: #FFF7ED;
    color: #EA580C;
    border: 1px solid #FED7AA;
    font-size: 12px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 9999px;
}
.btn-primary,
.account-empty-card .btn-primary,
#track-inv-print-btn {
    background: linear-gradient(135deg, #F97316 0%, #EA580C 100%) !important;
    border-color: #EA580C !important;
    color: #FFFFFF !important;
    box-shadow: 0 4px 14px rgba(249, 115, 22, 0.3) !important;
}
.btn-primary:hover,
.account-empty-card .btn-primary:hover,
#track-inv-print-btn:hover {
    background: linear-gradient(135deg, #FB923C 0%, #EA580C 100%) !important;
    border-color: #EA580C !important;
    color: #FFFFFF !important;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(249, 115, 22, 0.45) !important;
}
.btn-customer-invoice:hover {
    background: #FFF7ED !important;
    border-color: #FED7AA !important;
    color: #EA580C !important;
}
.cust-spinner {
    width: 28px;
    height: 28px;
    border: 3px solid #E2E8F0;
    border-top-color: #EA580C;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
}
.tracking-cards-stack {
    display: flex;
    flex-direction: column;
    gap: 24px;
}
.full-track-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    box-shadow: 0 2px 8px -2px rgba(15, 23, 42, 0.05);
    overflow: hidden;
    transition: transform 0.15s ease, box-shadow 0.15s ease;
}
.full-track-card:hover {
    border-color: #FED7AA;
    box-shadow: 0 8px 24px -4px rgba(234, 88, 12, 0.12);
}
.track-card-top-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 18px 24px;
    background: #F8FAFC;
    border-bottom: 1px solid #E2E8F0;
    flex-wrap: wrap;
    gap: 12px;
}
.track-order-num {
    font-size: 16px;
    color: #EA580C;
    font-weight: 700;
}
.track-sub-details {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12.5px;
    color: #64748B;
    margin-top: 4px;
    flex-wrap: wrap;
}
.track-status-pill {
    font-size: 11.5px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 9999px;
    text-transform: capitalize;
}
.st-pill-confirmed  { background: #FFF7ED; color: #C2410C; border: 1px solid #FED7AA; }
.st-pill-processing { background: #FEF3C7; color: #B45309; border: 1px solid #FDE68A; }
.st-pill-shipped    { background: #EDE9FE; color: #6D28D9; border: 1px solid #DDD6FE; }
.st-pill-delivered  { background: #ECFDF5; color: #047857; border: 1px solid #A7F3D0; }
.st-pill-cancelled  { background: #F1F5F9; color: #475569; border: 1px solid #CBD5E1; }
.st-pill-returned   { background: #FFFBEB; color: #B45309; border: 1px solid #FDE68A; }
.st-pill-refunded   { background: #F0FDF4; color: #15803D; border: 1px solid #86EFAC; }
.st-pill-pending    { background: #F8FAFC; color: #475569; border: 1px solid #E2E8F0; }

.courier-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    background: #FFF7ED;
    border: 1px solid #FED7AA;
    color: #C2410C;
    padding: 6px 12px;
    border-radius: 8px;
}

/* 5-Step Timeline Area */
.track-timeline-wrapper {
    position: relative;
    padding: 36px 30px;
}
.steps-progress-container {
    position: relative;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    z-index: 1;
}
.steps-track-bg {
    position: absolute;
    top: 18px;
    left: 4%;
    right: 4%;
    height: 4px;
    background: #E2E8F0;
    z-index: 1;
    border-radius: 2px;
}
.steps-track-fill {
    position: absolute;
    top: 18px;
    left: 4%;
    height: 4px;
    background: linear-gradient(90deg, #F97316 0%, #10B981 100%);
    z-index: 2;
    border-radius: 2px;
    transition: width 0.4s ease;
}
.step-node-col {
    position: relative;
    z-index: 3;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    width: 100px;
}
.step-circle {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: #FFFFFF;
    border: 2px solid #CBD5E1;
    color: #94A3B8;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 8px;
    transition: all 0.2s ease;
    box-shadow: 0 2px 4px rgba(0,0,0,0.04);
}
.step-node-col.step-completed .step-circle {
    background: #EA580C;
    border-color: #EA580C;
    color: #FFFFFF;
    box-shadow: 0 0 0 4px #FFEDD5;
}
.step-title {
    font-size: 13px;
    font-weight: 700;
    color: #334155;
    margin-bottom: 2px;
}
.step-node-col.step-completed .step-title {
    color: #0F172A;
}
.step-desc {
    font-size: 11px;
    color: #94A3B8;
}

/* Blur Overlays */
.has-blur-overlay .steps-progress-container {
    filter: blur(4px);
    opacity: 0.55;
    pointer-events: none;
    user-select: none;
}
.timeline-blur-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 10;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255, 255, 255, 0.55);
    backdrop-filter: blur(3px);
}
.blur-center-card {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 16px 24px;
    border-radius: 12px;
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
    max-width: 440px;
    background: #FFFFFF;
}
.card-cancelled-theme {
    border: 1.5px solid #FECACA;
    background: #FEF2F2;
}
.card-cancelled-theme .overlay-title { color: #991B1B; }
.card-cancelled-theme .overlay-desc { color: #B91C1C; }

.card-returned-theme {
    border: 1.5px solid #FDE68A;
    background: #FFFBEB;
}
.card-returned-theme .overlay-title { color: #92400E; }
.card-returned-theme .overlay-desc { color: #B45309; }

.card-refunded-theme {
    border: 1.5px solid #A7F3D0;
    background: #ECFDF5;
}
.card-refunded-theme .overlay-title { color: #065F46; }
.card-refunded-theme .overlay-desc { color: #047857; }

.overlay-icon-wrap {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: #FFFFFF;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    box-shadow: 0 2px 4px rgba(0,0,0,0.06);
}
.overlay-title {
    font-size: 15px;
    font-weight: 800;
    margin: 0 0 2px 0;
}
.overlay-desc {
    font-size: 12px;
    margin: 0;
    line-height: 1.4;
}

/* Footer Actions */
.track-card-footer-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 24px;
    border-top: 1px solid #F1F5F9;
    background: #FFFFFF;
    flex-wrap: wrap;
    gap: 12px;
}
.return-window-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 600;
    color: #B45309;
    background: #FEF3C7;
    border: 1px solid #FDE68A;
    padding: 4px 10px;
    border-radius: 6px;
}
.return-window-expired {
    font-size: 12px;
    color: #94A3B8;
    font-weight: 500;
}
.footer-btn-group {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
</style>

<script>
function openTrackModal(id) {
    const el = document.getElementById(id);
    if (el) el.style.display = 'flex';
}
function closeTrackModal(id) {
    const el = document.getElementById(id);
    if (el) el.style.display = 'none';
}
function openCancelOrderModal(orderNumber) {
    document.getElementById('cancel-modal-ordernum').textContent = '#' + orderNumber;
    document.getElementById('cancel-modal-order-input').value = orderNumber;
    openTrackModal('cancel-order-modal');
}

document.addEventListener('DOMContentLoaded', function () {
    // Backdrop dismiss
    document.querySelectorAll('.account-modal-overlay').forEach(layer => {
        layer.addEventListener('click', function (e) {
            if (e.target === layer) layer.style.display = 'none';
        });
    });

    // Invoice View Modal
    document.querySelectorAll('.btn-open-track-invoice').forEach(btn => {
        btn.addEventListener('click', async function () {
            const orderNum = this.dataset.orderNumber;
            const content = document.getElementById('track-invoice-content');
            const printBtn = document.getElementById('track-inv-print-btn');
            document.getElementById('track-inv-order-title').textContent = `Invoice #${orderNum}`;
            printBtn.href = `<?= url('/account/orders/') ?>/${orderNum}/invoice?print=1`;

            content.innerHTML = `
                <div style="text-align: center; padding: 40px; color: #64748B;">
                    <div class="cust-spinner" style="margin: 0 auto 12px;"></div>
                    Loading official invoice...
                </div>
            `;
            openTrackModal('track-invoice-modal');

            try {
                const res = await fetch(`<?= url('/account/orders/') ?>/${orderNum}/invoice-data`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                });
                const data = await res.json();
                if (data.success && data.order) {
                    const ord = data.order;
                    let itemsHtml = '';
                    (ord.items || []).forEach((it, idx) => {
                        const lineTot = (parseFloat(it.price || 0) * parseInt(it.quantity || 1)).toFixed(2);
                        itemsHtml += `
                            <tr style="border-bottom: 1px solid #F1F5F9; font-size: 13px;">
                                <td style="padding: 10px 8px; color: #94A3B8; text-align: center;">${idx + 1}</td>
                                <td style="padding: 10px 8px;"><strong>${escapeHtml(it.product_name)}</strong></td>
                                <td style="padding: 10px 8px; text-align: center;">${it.quantity}</td>
                                <td style="padding: 10px 8px; text-align: right; font-family: monospace;">৳${parseFloat(it.price || 0).toFixed(2)}</td>
                                <td style="padding: 10px 8px; text-align: right; font-weight: 700; font-family: monospace;">৳${lineTot}</td>
                            </tr>
                        `;
                    });

                    content.innerHTML = `
                        <div style="font-size: 13px; color: #1E293B;">
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 14px; margin-bottom: 18px;">
                                <div>
                                    <span style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Delivery Recipient</span>
                                    <div style="font-weight: 700; margin-top: 4px;">${escapeHtml(ord.customer_name || 'Customer')}</div>
                                    <div style="font-size: 12px; color: #475569; margin-top: 2px;">
                                        📞 ${escapeHtml(ord.customer_phone || '')}<br>
                                        📍 ${escapeHtml(ord.shipping_address || '')}, ${escapeHtml(ord.shipping_district || '')}
                                    </div>
                                </div>
                                <div>
                                    <span style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Payment & Logistics</span>
                                    <div style="font-size: 12px; color: #475569; margin-top: 4px; line-height: 1.6;">
                                        <strong>Date:</strong> ${escapeHtml(ord.placed_at || ord.created_at || '')}<br>
                                        <strong>Payment:</strong> <span style="text-transform: uppercase; font-weight: 700;">${escapeHtml(ord.payment_method || 'Online')} (${escapeHtml(ord.payment_status || '')})</span><br>
                                        <strong>Courier:</strong> ${escapeHtml(ord.courier_name || 'Steadfast')} ${ord.tracking_code ? `(${escapeHtml(ord.tracking_code)})` : ''}
                                    </div>
                                </div>
                            </div>

                            <table style="width: 100%; border-collapse: collapse; margin-bottom: 16px;">
                                <thead>
                                    <tr style="border-bottom: 2px solid #E2E8F0; text-align: left; font-size: 11.5px; text-transform: uppercase; color: #64748B;">
                                        <th style="padding: 8px; text-align: center; width: 32px;">#</th>
                                        <th style="padding: 8px;">Product</th>
                                        <th style="padding: 8px; text-align: center; width: 50px;">Qty</th>
                                        <th style="padding: 8px; text-align: right; width: 90px;">Price</th>
                                        <th style="padding: 8px; text-align: right; width: 100px;">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${itemsHtml || '<tr><td colspan="5" style="text-align: center; color: #94A3B8; padding: 12px;">No items.</td></tr>'}
                                </tbody>
                            </table>

                            <div style="display: flex; justify-content: flex-end;">
                                <table style="width: 240px; font-size: 13px; line-height: 1.8;">
                                    <tr><td style="color: #64748B;">Subtotal:</td><td style="text-align: right; font-family: monospace;">৳${parseFloat(ord.subtotal || 0).toFixed(2)}</td></tr>
                                    ${parseFloat(ord.discount_amount || 0) > 0 ? `<tr><td style="color: #059669;">Discount:</td><td style="text-align: right; color: #059669; font-family: monospace;">-৳${parseFloat(ord.discount_amount).toFixed(2)}</td></tr>` : ''}
                                    <tr><td style="color: #64748B;">Delivery:</td><td style="text-align: right; font-family: monospace;">৳${parseFloat(ord.shipping_cost || 0).toFixed(2)}</td></tr>
                                    <tr style="border-top: 2px solid #E2E8F0; font-weight: 800; font-size: 15px;">
                                        <td style="padding-top: 6px;">Total:</td>
                                        <td style="padding-top: 6px; text-align: right; color: #EA580C; font-family: monospace;">৳${parseFloat(ord.total_amount || 0).toFixed(2)}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    `;
                } else {
                    content.innerHTML = `<p style="color: #DC2626; text-align: center; padding: 20px;">Could not load invoice.</p>`;
                }
            } catch (err) {
                content.innerHTML = `<p style="color: #DC2626; text-align: center; padding: 20px;">Network error loading invoice.</p>`;
            }
        });
    });

    function escapeHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }
});
</script>
