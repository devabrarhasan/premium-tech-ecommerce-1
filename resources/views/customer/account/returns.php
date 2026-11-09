<?php
    /**
     * Customer Returns & Refunds Portal (User Panel)
     * Exactly 5 System Tabs:
     * 1. Returnable products (7-day reverse countdown + Request to Return modal)
     * 2. Active return requests (Return Request Submitted badge)
     * 3. Refundable products (Request Refund button)
     * 4. Active refund requests (Submitted Refund Request badge)
     * 5. Refunded products (See Proof button -> admin proof modal)
     * 
     * @var object|array $user
     * @var array $returnableItems
     * @var array $activeReturnRequests
     * @var array $refundableItems
     * @var array $activeRefundRequests
     * @var array $refundedItems
     * @var int $wishlistCount
     * @var string $activeSubTab
     * @var string $activeTab
     * @var array $breadcrumbs
     * @var string $pageTitle
     */
    use App\Core\View;

    $userName = is_array($user) ? ($user['name'] ?? 'Customer') : ($user->name ?? 'Customer');
    $selectedTab = trim((string) ($_GET['tab'] ?? ($activeSubTab ?? 'returnable')));
    if (!in_array($selectedTab, ['returnable', 'active_return', 'refundable', 'active_refund', 'refunded'], true)) {
        $selectedTab = 'returnable';
    }

    $cReturnable = count($returnableItems ?? []);
    $cActiveReturn = count($activeReturnRequests ?? []);
    $cRefundable = count($refundableItems ?? []);
    $cActiveRefund = count($activeRefundRequests ?? []);
    $cRefunded = count($refundedItems ?? []);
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

            <!-- Main Returns Content -->
            <main class="account-main-content">

                <!-- Section Header -->
                <div class="account-section-header">
                    <div class="section-title-wrap">
                        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 4px;">
                            <h1 class="page-main-heading">Returns &amp; Refunds</h1>
                            <span class="user-orders-total-badge"><?= $cReturnable + $cActiveReturn + $cRefundable + $cActiveRefund + $cRefunded ?> Total Items</span>
                        </div>
                        <p class="section-subtitle">Manage eligible returns within the 7-day window, track courier pickups, and verify settled refunds.</p>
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

                <!-- 5 Workflow Tabs (Coupons Structure) -->
                <div class="coupon-tabs-container orders-filter-bar" style="margin-bottom: 24px;">
                    <div class="coupon-filter-nav order-filter-tabs">
                        <button type="button" 
                                id="tab-btn-returnable"
                                class="coupon-tab-btn order-filter-pill <?= $selectedTab === 'returnable' ? 'active' : '' ?>" 
                                onclick="switch5Tab('returnable', this)">
                            <div class="tab-btn-content">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="1 4 1 10 7 10"/>
                                    <path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/>
                                </svg>
                                <span>Returnable Products</span>
                                <span class="tab-count-badge pill-count"><?= $cReturnable ?></span>
                            </div>
                        </button>
                        <button type="button" 
                                id="tab-btn-active_return"
                                class="coupon-tab-btn order-filter-pill <?= $selectedTab === 'active_return' ? 'active' : '' ?>" 
                                onclick="switch5Tab('active_return', this)">
                            <div class="tab-btn-content">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"/>
                                    <polyline points="12 6 12 12 14 14"/>
                                </svg>
                                <span>Active Return Requests</span>
                                <span class="tab-count-badge pill-count"><?= $cActiveReturn ?></span>
                            </div>
                        </button>
                        <button type="button" 
                                id="tab-btn-refundable"
                                class="coupon-tab-btn order-filter-pill <?= $selectedTab === 'refundable' ? 'active' : '' ?>" 
                                onclick="switch5Tab('refundable', this)">
                            <div class="tab-btn-content">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                                </svg>
                                <span>Refundable Products</span>
                                <span class="tab-count-badge pill-count"><?= $cRefundable ?></span>
                            </div>
                        </button>
                        <button type="button" 
                                id="tab-btn-active_refund"
                                class="coupon-tab-btn order-filter-pill <?= $selectedTab === 'active_refund' ? 'active' : '' ?>" 
                                onclick="switch5Tab('active_refund', this)">
                            <div class="tab-btn-content">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"/>
                                    <line x1="12" y1="8" x2="12" y2="12"/>
                                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                                </svg>
                                <span>Active Refund Requests</span>
                                <span class="tab-count-badge pill-count"><?= $cActiveRefund ?></span>
                            </div>
                        </button>
                        <button type="button" 
                                id="tab-btn-refunded"
                                class="coupon-tab-btn order-filter-pill <?= $selectedTab === 'refunded' ? 'active' : '' ?>" 
                                onclick="switch5Tab('refunded', this)">
                            <div class="tab-btn-content">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                    <polyline points="22 4 12 14.01 9 11.01"/>
                                </svg>
                                <span>Refunded Products</span>
                                <span class="tab-count-badge pill-count"><?= $cRefunded ?></span>
                            </div>
                        </button>
                    </div>
                </div>

                <!-- ============================================== -->
                <!-- TAB 1: RETURNABLE PRODUCTS                    -->
                <!-- ============================================== -->
                <div class="tab-content-panel" id="panel-returnable" style="<?= $selectedTab === 'returnable' ? 'display: block;' : 'display: none;' ?>">
                    <?php if (empty($returnableItems)): ?>
                        <div class="account-empty-card">
                            <div class="empty-card-icon">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <polyline points="1 4 1 10 7 10"/>
                                    <path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/>
                                </svg>
                            </div>
                            <h3 class="empty-card-title">No returnable products found</h3>
                            <p class="empty-card-desc">Only delivered orders within the 7-day window (COD Paid or Online Paid) are eligible for return requests.</p>
                        </div>
                    <?php else: ?>
                        <div class="returns-cards-grid">
                            <?php foreach ($returnableItems as $ord): ?>
                                <?php
                                    $oid = (int) $ord['id'];
                                    $orderNum = $ord['order_number'] ?? ('#' . $oid);
                                    $payMethod = strtolower((string) ($ord['payment_method'] ?? 'zinipay'));
                                    $payStatus = strtolower((string) ($ord['payment_status'] ?? 'pending'));
                                    $isOnlinePaid = ($payMethod !== 'cod' && in_array($payStatus, ['completed', 'paid'], true));
                                    $isCodPaid = ($payMethod === 'cod');
                                    
                                    $items = $ord['items'] ?? [];
                                    $firstItem = !empty($items) ? $items[0] : null;
                                    $productName = $firstItem['product_name'] ?? ($ord['first_item_name'] ?? 'Hardware Device');
                                    $productThumb = $firstItem['product_thumbnail'] ?? ($firstItem['thumbnail'] ?? null);
                                    $price = number_format((float) ($ord['total_amount'] ?? 0), 2);

                                    $deliveredTs = !empty($ord['delivered_at']) ? strtotime($ord['delivered_at']) : strtotime($ord['updated_at'] ?? 'now');
                                    $expireTs = $deliveredTs + (7 * 86400);
                                ?>
                                <div class="return-product-card">
                                    <div class="card-thumb-area">
                                        <?php if (!empty($productThumb)): ?>
                                            <img src="<?= View::e($productThumb) ?>" alt="<?= View::e($productName) ?>" class="card-product-img" />
                                        <?php else: ?>
                                            <div class="card-thumb-placeholder">📦</div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="card-details-area">
                                        <div class="card-top-id-row">
                                            <span class="font-mono font-bold" style="color: #EA580C;">Order #<?= View::e($orderNum) ?></span>
                                            <span class="card-status-badge badge-delivered">Delivered</span>
                                        </div>

                                        <h3 class="card-prod-name" title="<?= View::e($productName) ?>">
                                            <?= View::e($productName) ?>
                                            <?php if (count($items) > 1): ?>
                                                <span style="font-size: 11px; color: #64748B;">(+<?= count($items) - 1 ?> more items)</span>
                                            <?php endif; ?>
                                        </h3>

                                        <div class="card-price-row">
                                            <span class="card-price-val font-mono font-bold">৳<?= $price ?></span>
                                            <span class="card-payment-chip <?= $isOnlinePaid ? 'pay-online-paid' : 'pay-cod-paid' ?>">
                                                <span class="chip-dot"></span> <?= $isOnlinePaid ? 'Online Paid' : 'COD Paid' ?>
                                            </span>
                                        </div>

                                        <!-- Reverse 7-day Live Countdown -->
                                        <div class="time-countdown-box" data-expire-ts="<?= $expireTs ?>">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <circle cx="12" cy="12" r="10"/>
                                                <polyline points="12 6 12 12 16 14"/>
                                            </svg>
                                            <span class="countdown-text">Calculating time left...</span>
                                        </div>

                                        <div class="card-action-bar">
                                            <button type="button" 
                                                    class="btn btn-primary btn-sm btn-request-return" 
                                                    data-order-id="<?= $oid ?>" 
                                                    data-order-number="<?= View::e($orderNum) ?>"
                                                    data-product-name="<?= View::e($productName) ?>">
                                                <span>Request to Return</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- ============================================== -->
                <!-- TAB 2: ACTIVE RETURN REQUESTS                 -->
                <!-- ============================================== -->
                <div class="tab-content-panel" id="panel-active_return" style="<?= $selectedTab === 'active_return' ? 'display: block;' : 'display: none;' ?>">
                    <?php if (empty($activeReturnRequests)): ?>
                        <div class="account-empty-card">
                            <div class="empty-card-icon">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <circle cx="12" cy="12" r="10"/>
                                    <polyline points="12 6 12 12 16 14"/>
                                </svg>
                            </div>
                            <h3 class="empty-card-title">No active return requests</h3>
                            <p class="empty-card-desc">When you request a return, courier pickup tracking and return processing will show here.</p>
                        </div>
                    <?php else: ?>
                        <div class="returns-cards-grid">
                            <?php foreach ($activeReturnRequests as $ord): ?>
                                <?php
                                    $oid = (int) $ord['id'];
                                    $orderNum = $ord['order_number'] ?? ('#' . $oid);
                                    $payMethod = strtolower((string) ($ord['payment_method'] ?? 'zinipay'));
                                    $payStatus = strtolower((string) ($ord['payment_status'] ?? 'pending'));
                                    $isOnlinePaid = ($payMethod !== 'cod' && in_array($payStatus, ['completed', 'paid'], true));
                                    
                                    $items = $ord['items'] ?? [];
                                    $firstItem = !empty($items) ? $items[0] : null;
                                    $productName = $firstItem['product_name'] ?? ($ord['first_item_name'] ?? 'Hardware Device');
                                    $productThumb = $firstItem['product_thumbnail'] ?? ($firstItem['thumbnail'] ?? null);
                                    $price = number_format((float) ($ord['total_amount'] ?? 0), 2);
                                ?>
                                <div class="return-product-card">
                                    <div class="card-thumb-area">
                                        <?php if (!empty($productThumb)): ?>
                                            <img src="<?= View::e($productThumb) ?>" alt="<?= View::e($productName) ?>" class="card-product-img" />
                                        <?php else: ?>
                                            <div class="card-thumb-placeholder">📦</div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="card-details-area">
                                        <div class="card-top-id-row">
                                            <span class="font-mono font-bold" style="color: #EA580C;">Order #<?= View::e($orderNum) ?></span>
                                            <span class="card-status-badge badge-processing">Return Processing</span>
                                        </div>

                                        <h3 class="card-prod-name" title="<?= View::e($productName) ?>">
                                            <?= View::e($productName) ?>
                                        </h3>

                                        <div class="card-price-row">
                                            <span class="card-price-val font-mono font-bold">৳<?= $price ?></span>
                                            <span class="card-payment-chip <?= $isOnlinePaid ? 'pay-online-paid' : 'pay-cod-paid' ?>">
                                                <span class="chip-dot"></span> <?= $isOnlinePaid ? 'Online Paid' : 'COD Paid' ?>
                                            </span>
                                        </div>

                                        <?php if (!empty($ord['return_reason'])): ?>
                                            <div style="font-size: 12px; color: #64748B; background: #F8FAFC; border: 1px solid #E2E8F0; padding: 6px 10px; border-radius: 6px; margin: 8px 0;">
                                                <strong>Reason:</strong> <?= View::e($ord['return_reason']) ?>
                                            </div>
                                        <?php endif; ?>

                                        <div class="card-action-bar">
                                            <button type="button" class="btn btn-secondary btn-sm" disabled style="opacity: 0.85; background: #FEF3C7; color: #92400E; border-color: #FDE68A; cursor: default;">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                                                <span>Return Request Submitted</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- ============================================== -->
                <!-- TAB 3: REFUNDABLE PRODUCTS                    -->
                <!-- ============================================== -->
                <div class="tab-content-panel" id="panel-refundable" style="<?= $selectedTab === 'refundable' ? 'display: block;' : 'display: none;' ?>">
                    <?php if (empty($refundableItems)): ?>
                        <div class="account-empty-card">
                            <div class="empty-card-icon">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                                </svg>
                            </div>
                            <h3 class="empty-card-title">No refundable products pending</h3>
                            <p class="empty-card-desc">Orders returned to our warehouse or cancelled with completed online payment are eligible for refund application.</p>
                        </div>
                    <?php else: ?>
                        <div class="returns-cards-grid">
                            <?php foreach ($refundableItems as $ord): ?>
                                <?php
                                    $oid = (int) $ord['id'];
                                    $orderNum = $ord['order_number'] ?? ('#' . $oid);
                                    $status = strtolower((string) ($ord['order_status'] ?? 'returned'));
                                    $payMethod = strtolower((string) ($ord['payment_method'] ?? 'zinipay'));
                                    $payStatus = strtolower((string) ($ord['payment_status'] ?? 'pending'));
                                    $isOnlinePaid = ($payMethod !== 'cod' && in_array($payStatus, ['completed', 'paid'], true));
                                    
                                    $items = $ord['items'] ?? [];
                                    $firstItem = !empty($items) ? $items[0] : null;
                                    $productName = $firstItem['product_name'] ?? ($ord['first_item_name'] ?? 'Hardware Device');
                                    $productThumb = $firstItem['product_thumbnail'] ?? ($firstItem['thumbnail'] ?? null);
                                    $price = number_format((float) ($ord['total_amount'] ?? 0), 2);
                                ?>
                                <div class="return-product-card">
                                    <div class="card-thumb-area">
                                        <?php if (!empty($productThumb)): ?>
                                            <img src="<?= View::e($productThumb) ?>" alt="<?= View::e($productName) ?>" class="card-product-img" />
                                        <?php else: ?>
                                            <div class="card-thumb-placeholder">📦</div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="card-details-area">
                                        <div class="card-top-id-row">
                                            <span class="font-mono font-bold" style="color: #EA580C;">Order #<?= View::e($orderNum) ?></span>
                                            <span class="card-status-badge badge-<?= $status ?>"><?= ucfirst($status) ?></span>
                                        </div>

                                        <h3 class="card-prod-name" title="<?= View::e($productName) ?>">
                                            <?= View::e($productName) ?>
                                        </h3>

                                        <div class="card-price-row">
                                            <span class="card-price-val font-mono font-bold">৳<?= $price ?></span>
                                            <span class="card-payment-chip <?= $isOnlinePaid ? 'pay-online-paid' : 'pay-cod-paid' ?>">
                                                <span class="chip-dot"></span> <?= $isOnlinePaid ? 'Online Paid' : 'COD Paid' ?>
                                            </span>
                                        </div>

                                        <div class="card-action-bar">
                                            <form method="POST" action="<?= url('/account/returns/request-refund') ?>" class="request-refund-form">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="order_id" value="<?= $oid ?>" />
                                                <button type="submit" class="btn btn-primary btn-sm" style="background: #059669; border-color: #059669;">
                                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                        <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                                                    </svg>
                                                    <span>Request Refund</span>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- ============================================== -->
                <!-- TAB 4: ACTIVE REFUND REQUESTS                 -->
                <!-- ============================================== -->
                <div class="tab-content-panel" id="panel-active_refund" style="<?= $selectedTab === 'active_refund' ? 'display: block;' : 'display: none;' ?>">
                    <?php if (empty($activeRefundRequests)): ?>
                        <div class="account-empty-card">
                            <div class="empty-card-icon">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <circle cx="12" cy="12" r="10"/>
                                    <line x1="12" y1="8" x2="12" y2="12"/>
                                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                                </svg>
                            </div>
                            <h3 class="empty-card-title">No active refund requests</h3>
                            <p class="empty-card-desc">When you submit a refund application, account verification updates will appear here.</p>
                        </div>
                    <?php else: ?>
                        <div class="returns-cards-grid">
                            <?php foreach ($activeRefundRequests as $ord): ?>
                                <?php
                                    $oid = (int) $ord['id'];
                                    $orderNum = $ord['order_number'] ?? ('#' . $oid);
                                    $status = strtolower((string) ($ord['order_status'] ?? 'returned'));
                                    $payMethod = strtolower((string) ($ord['payment_method'] ?? 'zinipay'));
                                    $payStatus = strtolower((string) ($ord['payment_status'] ?? 'pending'));
                                    $isOnlinePaid = ($payMethod !== 'cod' && in_array($payStatus, ['completed', 'paid'], true));
                                    
                                    $items = $ord['items'] ?? [];
                                    $firstItem = !empty($items) ? $items[0] : null;
                                    $productName = $firstItem['product_name'] ?? ($ord['first_item_name'] ?? 'Hardware Device');
                                    $productThumb = $firstItem['product_thumbnail'] ?? ($firstItem['thumbnail'] ?? null);
                                    $price = number_format((float) ($ord['total_amount'] ?? 0), 2);
                                ?>
                                <div class="return-product-card">
                                    <div class="card-thumb-area">
                                        <?php if (!empty($productThumb)): ?>
                                            <img src="<?= View::e($productThumb) ?>" alt="<?= View::e($productName) ?>" class="card-product-img" />
                                        <?php else: ?>
                                            <div class="card-thumb-placeholder">📦</div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="card-details-area">
                                        <div class="card-top-id-row">
                                            <span class="font-mono font-bold" style="color: #EA580C;">Order #<?= View::e($orderNum) ?></span>
                                            <span class="card-status-badge badge-processing">Processing Settlement</span>
                                        </div>

                                        <h3 class="card-prod-name" title="<?= View::e($productName) ?>">
                                            <?= View::e($productName) ?>
                                        </h3>

                                        <div class="card-price-row">
                                            <span class="card-price-val font-mono font-bold">৳<?= $price ?></span>
                                            <span class="card-payment-chip <?= $isOnlinePaid ? 'pay-online-paid' : 'pay-cod-paid' ?>">
                                                <span class="chip-dot"></span> <?= $isOnlinePaid ? 'Online Paid' : 'COD Paid' ?>
                                            </span>
                                        </div>

                                        <div class="card-action-bar">
                                            <button type="button" class="btn btn-secondary btn-sm" disabled style="opacity: 0.9; background: #FFF7ED; color: #C2410C; border-color: #FED7AA; cursor: default;">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                                <span>Submitted Refund Request</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- ============================================== -->
                <!-- TAB 5: REFUNDED PRODUCTS                      -->
                <!-- ============================================== -->
                <div class="tab-content-panel" id="panel-refunded" style="<?= $selectedTab === 'refunded' ? 'display: block;' : 'display: none;' ?>">
                    <?php if (empty($refundedItems)): ?>
                        <div class="account-empty-card">
                            <div class="empty-card-icon">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                    <polyline points="22 4 12 14.01 9 11.01"/>
                                </svg>
                            </div>
                            <h3 class="empty-card-title">No completed refunds yet</h3>
                            <p class="empty-card-desc">Completed refunds with official bank/gateway proof attachments will be displayed here.</p>
                        </div>
                    <?php else: ?>
                        <div class="returns-cards-grid">
                            <?php foreach ($refundedItems as $ord): ?>
                                <?php
                                    $oid = (int) $ord['id'];
                                    $orderNum = $ord['order_number'] ?? ('#' . $oid);
                                    $payMethod = strtolower((string) ($ord['payment_method'] ?? 'zinipay'));
                                    $isOnlinePaid = ($payMethod !== 'cod');
                                    
                                    $items = $ord['items'] ?? [];
                                    $firstItem = !empty($items) ? $items[0] : null;
                                    $productName = $firstItem['product_name'] ?? ($ord['first_item_name'] ?? 'Hardware Device');
                                    $productThumb = $firstItem['product_thumbnail'] ?? ($firstItem['thumbnail'] ?? null);
                                    $price = number_format((float) ($ord['total_amount'] ?? 0), 2);
                                ?>
                                <div class="return-product-card">
                                    <div class="card-thumb-area">
                                        <?php if (!empty($productThumb)): ?>
                                            <img src="<?= View::e($productThumb) ?>" alt="<?= View::e($productName) ?>" class="card-product-img" />
                                        <?php else: ?>
                                            <div class="card-thumb-placeholder">📦</div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="card-details-area">
                                        <div class="card-top-id-row">
                                            <span class="font-mono font-bold" style="color: #EA580C;">Order #<?= View::e($orderNum) ?></span>
                                            <span class="card-status-badge badge-refunded">Refunded</span>
                                        </div>

                                        <h3 class="card-prod-name" title="<?= View::e($productName) ?>">
                                            <?= View::e($productName) ?>
                                        </h3>

                                        <div class="card-price-row">
                                            <span class="card-price-val font-mono font-bold">৳<?= $price ?></span>
                                            <span class="card-payment-chip pay-online-paid">
                                                <span class="chip-dot"></span> <?= $isOnlinePaid ? 'Online Paid' : 'COD Paid' ?>
                                            </span>
                                        </div>

                                        <div class="card-action-bar">
                                            <button type="button" 
                                                    class="btn btn-primary btn-sm btn-see-proof-modal" 
                                                    data-order-id="<?= $oid ?>" 
                                                    data-order-number="<?= View::e($orderNum) ?>"
                                                    style="background: #059669; border-color: #059669;">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                                    <polyline points="14 2 14 8 20 8"/>
                                                </svg>
                                                <span>See Proof</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

            </main>

        </div>
    </div>
</div>

<!-- ============================================== -->
<!-- MODAL: REQUEST TO RETURN WITH REASON          -->
<!-- ============================================== -->
<div id="request-return-modal" class="account-modal-overlay" style="display: none;">
    <div class="account-modal-dialog" style="max-width: 500px; width: 95%;">
        <div class="account-modal-header">
            <div class="modal-header-icon" style="background: #FFF7ED; color: #EA580C;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <polyline points="1 4 1 10 7 10"/>
                    <path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/>
                </svg>
            </div>
            <div>
                <h3 class="modal-title">Request to Return Product</h3>
                <p class="modal-subtitle" id="req-modal-order-tag">Order #000000</p>
            </div>
            <button type="button" class="modal-close-btn" onclick="closeReturnModal('request-return-modal')" aria-label="Close modal">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <form method="POST" action="<?= url('/account/returns/request') ?>" id="request-return-form">
            <?= csrf_field() ?>
            <input type="hidden" name="order_id" id="req-modal-order-id" value="" />

            <div class="account-modal-body">
                <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 12px; margin-bottom: 16px;">
                    <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Product:</div>
                    <div id="req-modal-prod-title" style="font-weight: 600; font-size: 13.5px; color: #0F172A; margin-top: 2px;">Product Title</div>
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label for="req-return-reason" class="form-label">Reason to Return <span style="color: #DC2626;">*</span></label>
                    <textarea 
                        name="reason" 
                        id="req-return-reason" 
                        class="form-control" 
                        rows="4" 
                        placeholder="Please describe why you wish to return this item (e.g., defective, incompatible, received wrong variant, etc.)" 
                        required 
                        style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 10px; font-size: 13.5px; line-height: 1.5;"></textarea>
                    <span style="font-size: 11.5px; color: #64748B; margin-top: 4px; display: block;">This information helps store administration process your return and arrange courier pickup promptly.</span>
                </div>
            </div>

            <div class="account-modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeReturnModal('request-return-modal')">Cancel</button>
                <button type="submit" class="btn btn-primary" style="background: linear-gradient(135deg, #F97316 0%, #EA580C 100%); border-color: #EA580C; box-shadow: 0 4px 14px rgba(249, 115, 22, 0.3); font-weight: 600;">
                    <span>Submit Return Request</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ============================================== -->
<!-- MODAL: SEE REFUND PROOF                       -->
<!-- ============================================== -->
<div id="see-refund-proof-modal" class="account-modal-overlay" style="display: none;">
    <div class="account-modal-dialog" style="max-width: 520px; width: 95%;">
        <div class="account-modal-header">
            <div class="modal-header-icon" style="background: #ECFDF5; color: #059669;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    <polyline points="9 12 11 14 15 10"/>
                </svg>
            </div>
            <div>
                <h3 class="modal-title">Admin Refund Proof</h3>
                <p class="modal-subtitle" id="see-proof-order-tag">Order #000000</p>
            </div>
            <button type="button" class="modal-close-btn" onclick="closeReturnModal('see-refund-proof-modal')" aria-label="Close modal">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <div class="account-modal-body" id="see-proof-content">
            <div style="text-align: center; padding: 40px; color: #64748B;">
                <div class="cust-spinner" style="margin: 0 auto 12px;"></div>
                Loading verified refund proof...
            </div>
        </div>

        <div class="account-modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeReturnModal('see-refund-proof-modal')">Close</button>
        </div>
    </div>
</div>

<style>
/* 5 Workflow Tabs Bar Styling (Coupons Unified) */
.orders-filter-bar,
.coupon-tabs-container {
    margin-bottom: 24px;
    border-bottom: 1px solid #E2E8F0;
    padding-bottom: 12px;
    background: transparent;
    border-radius: 0;
    padding-left: 0;
    padding-right: 0;
    padding-top: 0;
    box-shadow: none;
}
.order-filter-tabs,
.coupon-filter-nav {
    display: flex;
    align-items: center;
    gap: 10px;
    overflow-x: auto;
    flex-wrap: nowrap;
    padding: 2px 2px 8px 2px;
    scrollbar-width: thin;
    scrollbar-color: #FED7AA #F8FAFC;
    -webkit-overflow-scrolling: touch;
}
.order-filter-tabs::-webkit-scrollbar,
.coupon-filter-nav::-webkit-scrollbar {
    height: 6px;
}
.order-filter-tabs::-webkit-scrollbar-track,
.coupon-filter-nav::-webkit-scrollbar-track {
    background: #F8FAFC;
    border-radius: 9999px;
}
.order-filter-tabs::-webkit-scrollbar-thumb,
.coupon-filter-nav::-webkit-scrollbar-thumb {
    background: #FED7AA;
    border-radius: 9999px;
    transition: background 0.2s ease;
}
.order-filter-tabs::-webkit-scrollbar-thumb:hover,
.coupon-filter-nav::-webkit-scrollbar-thumb:hover {
    background: #EA580C;
}
.order-filter-pill,
.coupon-tab-btn {
    background: #F8FAFC !important;
    border: 1px solid #E2E8F0 !important;
    border-radius: 10px !important;
    padding: 9px 18px !important;
    font-size: 13.5px !important;
    font-weight: 600 !important;
    color: #475569 !important;
    cursor: pointer !important;
    transition: all 0.2s ease !important;
    display: inline-flex !important;
    align-items: center !important;
    white-space: nowrap !important;
    text-decoration: none !important;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04) !important;
}
.user-orders-total-badge {
    display: inline-flex;
    align-items: center;
    padding: 3px 10px;
    border-radius: 9999px;
    font-size: 11px;
    font-weight: 700;
    background: #FFF7ED;
    color: #EA580C;
    border: 1px solid #FED7AA;
}
.order-filter-pill:hover {
    color: #EA580C !important;
    background: #FFF7ED !important;
    border-color: #FED7AA !important;
    transform: translateY(-1px) !important;
}
.order-filter-pill.active {
    background: linear-gradient(135deg, #F97316 0%, #EA580C 100%) !important;
    color: #FFFFFF !important;
    border-color: #EA580C !important;
    box-shadow: 0 4px 14px rgba(249, 115, 22, 0.35) !important;
    transform: translateY(-1px) !important;
}
.order-filter-pill .pill-count {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    min-width: 22px !important;
    height: 20px !important;
    padding: 0 7px !important;
    border-radius: 9999px !important;
    background: #E2E8F0 !important;
    color: #1E293B !important;
    font-size: 11.5px !important;
    font-weight: 700 !important;
    line-height: 1 !important;
    transition: all 0.2s ease !important;
}
.order-filter-pill:hover .pill-count {
    background: #FED7AA !important;
    color: #C2410C !important;
}
.order-filter-pill.active .pill-count {
    background: rgba(255, 255, 255, 0.25) !important;
    color: #FFFFFF !important;
}

/* Returns 5-Tabs Grid & Cards System */
.returns-cards-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 20px;
}
.return-product-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 16px;
    display: flex;
    flex-direction: column;
    gap: 14px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04);
    transition: transform 0.15s ease, box-shadow 0.15s ease;
}
.return-product-card:hover {
    border-color: #FED7AA;
    box-shadow: 0 8px 24px -4px rgba(234, 88, 12, 0.12);
    transform: translateY(-2px);
}
.empty-card-icon {
    width: 64px;
    height: 64px;
    border-radius: 20px;
    background: #FFF7ED;
    color: #EA580C;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 18px;
}
.btn-request-return {
    background: linear-gradient(135deg, #F97316 0%, #EA580C 100%) !important;
    border: 1px solid #EA580C !important;
    color: #FFFFFF !important;
    box-shadow: 0 2px 8px rgba(249, 115, 22, 0.25) !important;
    font-weight: 600 !important;
    transition: all 0.2s ease !important;
}
.btn-request-return:hover {
    background: linear-gradient(135deg, #EA580C 0%, #C2410C 100%) !important;
    border-color: #C2410C !important;
    box-shadow: 0 4px 14px rgba(249, 115, 22, 0.35) !important;
    transform: translateY(-1px) !important;
    color: #FFFFFF !important;
}
.cust-spinner {
    width: 28px;
    height: 28px;
    border: 3px solid #E2E8F0;
    border-top-color: #EA580C;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
}
@keyframes spin {
    to { transform: rotate(360deg); }
}
#req-return-reason:focus {
    border-color: #F97316 !important;
    box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.15) !important;
    outline: none !important;
}
.card-thumb-area {
    width: 100%;
    height: 160px;
    background: #F8FAFC;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    border: 1px solid #F1F5F9;
}
.card-product-img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}
.card-thumb-placeholder {
    font-size: 38px;
}
.card-details-area {
    display: flex;
    flex-direction: column;
    flex: 1;
}
.card-top-id-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 6px;
    font-size: 13px;
}
.card-status-badge {
    font-size: 11px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 4px;
    text-transform: capitalize;
}
.card-status-badge.badge-delivered  { background: #ECFDF5; color: #047857; border: 1px solid #A7F3D0; }
.card-status-badge.badge-processing { background: #FEF3C7; color: #B45309; border: 1px solid #FDE68A; }
.card-status-badge.badge-returned   { background: #FFFBEB; color: #B45309; border: 1px solid #FDE68A; }
.card-status-badge.badge-refunded   { background: #F0FDF4; color: #15803D; border: 1px solid #86EFAC; }
.card-status-badge.badge-cancelled  { background: #F1F5F9; color: #475569; border: 1px solid #CBD5E1; }

.card-prod-name {
    font-size: 14px;
    font-weight: 700;
    color: #0F172A;
    margin: 0 0 10px 0;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.card-price-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 12px;
}
.card-price-val {
    font-size: 16px;
    color: #0F172A;
}
.card-payment-chip {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 11px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 9999px;
}
.pay-online-paid { background: #ECFDF5; color: #065F46; border: 1px solid #A7F3D0; }
.pay-online-paid .chip-dot { width: 6px; height: 6px; border-radius: 50%; background: #10B981; }
.pay-cod-paid { background: #F0FDF4; color: #15803D; border: 1px solid #BBF7D0; }
.pay-cod-paid .chip-dot { width: 6px; height: 6px; border-radius: 50%; background: #22C55E; }

/* 7-Day Live Countdown Box */
.time-countdown-box {
    display: flex;
    align-items: center;
    gap: 6px;
    background: #FFF7ED;
    border: 1px solid #FED7AA;
    color: #C2410C;
    font-size: 12px;
    font-weight: 600;
    padding: 6px 10px;
    border-radius: 6px;
    margin-bottom: 14px;
}
.time-countdown-box.countdown-expired {
    background: #FEF2F2;
    border-color: #FECACA;
    color: #991B1B;
}

.card-action-bar {
    margin-top: auto;
}
.card-action-bar .btn {
    width: 100%;
    justify-content: center;
}
</style>

<script>
function switch5Tab(tabKey, btn) {
    document.querySelectorAll('.tab-content-panel').forEach(p => p.style.display = 'none');
    document.querySelectorAll('.order-filter-pill').forEach(b => b.classList.remove('active'));

    const targetPanel = document.getElementById('panel-' + tabKey);
    if (targetPanel) {
        targetPanel.style.display = 'block';
    }
    if (btn) {
        btn.classList.add('active');
    }

    // Keep URL parameter synchronized
    const url = new URL(window.location);
    url.searchParams.set('tab', tabKey);
    window.history.replaceState({}, '', url);
}

function openReturnModal(id) {
    const el = document.getElementById(id);
    if (el) el.style.display = 'flex';
}
function closeReturnModal(id) {
    const el = document.getElementById(id);
    if (el) el.style.display = 'none';
}

document.addEventListener('DOMContentLoaded', function () {
    const defaultTab = <?= json_encode($selectedTab) ?>;
    const activeBtn = document.getElementById('tab-btn-' + defaultTab);
    if (activeBtn) {
        switch5Tab(defaultTab, activeBtn);
        setTimeout(function() {
            activeBtn.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
        }, 150);
    }

    // Horizontal mouse wheel scrolling for tabs
    const tabsBar = document.querySelector('.order-filter-tabs');
    if (tabsBar) {
        tabsBar.addEventListener('wheel', function(e) {
            if (e.deltaY !== 0) {
                e.preventDefault();
                tabsBar.scrollLeft += e.deltaY;
            }
        }, { passive: false });
    }

    // Backdrop dismiss
    document.querySelectorAll('.account-modal-overlay').forEach(layer => {
        layer.addEventListener('click', function (e) {
            if (e.target === layer) layer.style.display = 'none';
        });
    });

    // 7-day Reverse Countdown Tick
    function updateCountdowns() {
        const now = Math.floor(Date.now() / 1000);
        document.querySelectorAll('.time-countdown-box[data-expire-ts]').forEach(box => {
            const expire = parseInt(box.dataset.expireTs, 10);
            const diff = expire - now;

            if (diff <= 0) {
                box.classList.add('countdown-expired');
                box.querySelector('.countdown-text').textContent = '7-Day Return Window Closed';
                const actionBtn = box.closest('.card-details-area')?.querySelector('.btn-request-return');
                if (actionBtn) actionBtn.disabled = true;
            } else {
                const days = Math.floor(diff / 86400);
                const hours = Math.floor((diff % 86400) / 3600);
                const mins = Math.floor((diff % 3600) / 60);
                const secs = diff % 60;
                box.querySelector('.countdown-text').textContent = `${days}d ${hours}h ${mins}m ${secs}s left to return`;
            }
        });
    }

    updateCountdowns();
    setInterval(updateCountdowns, 1000);

    // Request to Return modal opener
    document.querySelectorAll('.btn-request-return').forEach(btn => {
        btn.addEventListener('click', function () {
            const orderId = this.dataset.orderId;
            const orderNum = this.dataset.orderNumber;
            const prodName = this.dataset.productName;

            document.getElementById('req-modal-order-id').value = orderId;
            document.getElementById('req-modal-order-tag').textContent = `Order #${orderNum}`;
            document.getElementById('req-modal-prod-title').textContent = prodName;
            document.getElementById('req-return-reason').value = '';

            openReturnModal('request-return-modal');
        });
    });

    // See Proof Modal Opener
    document.querySelectorAll('.btn-see-proof-modal').forEach(btn => {
        btn.addEventListener('click', async function () {
            const orderId = this.dataset.orderId;
            const orderNum = this.dataset.orderNumber;
            const content = document.getElementById('see-proof-content');
            document.getElementById('see-proof-order-tag').textContent = `Order #${orderNum}`;

            content.innerHTML = `
                <div style="text-align: center; padding: 40px; color: #64748B;">
                    <div class="cust-spinner" style="margin: 0 auto 12px;"></div>
                    Loading verified refund proof...
                </div>
            `;
            openReturnModal('see-refund-proof-modal');

            try {
                const res = await fetch(`<?= url('/account/returns/') ?>/${orderId}/proof`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                });
                const data = await res.json();
                if (data.success && data.proof) {
                    const p = data.proof;
                    const ord = data.order;
                    content.innerHTML = `
                        <div style="background: #ECFDF5; border: 1px solid #A7F3D0; border-radius: 8px; padding: 16px; margin-bottom: 16px;">
                            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px; color: #065F46; font-weight: 700; font-size: 14px;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                <span>Official Refund Verified & Settled</span>
                            </div>
                            <div style="font-size: 13px; color: #047857; line-height: 1.7;">
                                <strong>Order ID:</strong> #${escapeHtml(ord.order_number || orderId)}<br>
                                <strong>Transaction ID:</strong> <span style="font-family: monospace; font-weight: 700;">${escapeHtml(p.transaction_id || 'N/A')}</span><br>
                                <strong>Amount Settled:</strong> <span style="font-weight: 800; color: #065F46;">৳${parseFloat(p.amount || 0).toFixed(2)}</span><br>
                                <strong>Refund Date:</strong> ${escapeHtml(p.refund_date || ord.refunded_at || 'Recently')}
                            </div>
                        </div>

                        ${p.proof_image ? `
                            <div style="border: 1px solid #E2E8F0; border-radius: 8px; padding: 12px; text-align: center; background: #F8FAFC;">
                                <span style="font-size: 11.5px; font-weight: 700; color: #64748B; text-transform: uppercase; display: block; margin-bottom: 8px;">Proof Attachment / Bank Voucher</span>
                                <img src="${escapeHtml(p.proof_image)}" alt="Refund Voucher" style="max-width: 100%; max-height: 240px; border-radius: 6px; border: 1px solid #CBD5E1; margin-bottom: 8px;" />
                                <div>
                                    <a href="${escapeHtml(p.proof_image)}" target="_blank" download class="btn btn-secondary btn-sm" style="font-size: 12px;">Download Document</a>
                                </div>
                            </div>
                        ` : `
                            <p style="font-size: 12.5px; color: #64748B; font-style: italic; text-align: center;">Direct bank / electronic transaction verified by store administration.</p>
                        `}
                    `;
                } else {
                    content.innerHTML = `<p style="color: #D97706; text-align: center; padding: 20px;">Refund has been registered and verified by accounts. Official document reference will be accessible shortly.</p>`;
                }
            } catch (e) {
                content.innerHTML = `<p style="color: #DC2626; text-align: center; padding: 20px;">Could not load refund proof details.</p>`;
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
