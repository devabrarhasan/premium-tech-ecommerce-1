<?php
    /**
     * Customer Dashboard Overview (Specification Section 5 & 6)
     * 
     * @var object|array $user
     * @var array $stats ['total_orders' => int, 'pending_orders' => int, 'processing_orders' => int, 'delivered_orders' => int, 'wishlist_count' => int, 'total_spent' => float]
     * @var array $recentOrders
     * @var int $wishlistCount
     * @var string $activeTab
     * @var array $breadcrumbs
     * @var string $pageTitle
     */
    use App\Core\View;

    $userName = is_array($user) ? ($user['name'] ?? 'Customer') : ($user->name ?? 'Customer');

    // Time-of-day greeting (Section 5)
    $hour = (int) date('H');
    if ($hour < 12) {
        $greetingTime = 'Good Morning';
    } elseif ($hour < 18) {
        $greetingTime = 'Good Afternoon';
    } else {
        $greetingTime = 'Good Evening';
    }

    $totalOrders = (int) ($stats['total_orders'] ?? 0);
    $processingOrders = (int) ($stats['processing_orders'] ?? $stats['pending_orders'] ?? 0);
    $deliveredOrders = (int) ($stats['delivered_orders'] ?? 0);
    $wlCount = (int) ($stats['wishlist_count'] ?? $wishlistCount ?? 0);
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

            <!-- Sidebar Partial (PRD Section 4) -->
            <?php require __DIR__ . '/partials/sidebar.php'; ?>

            <!-- Main Dashboard Area (Section 5 & 6) -->
            <main class="account-main-content">
                
                <!-- Welcome Banner Card (Section 5) -->
                <section class="account-welcome-banner">
                    <div class="welcome-banner-text">
                        <span class="welcome-subtitle">Account Overview</span>
                        <h1 class="welcome-title"><?= $greetingTime ?>, <?= View::e($userName) ?> 👋</h1>
                        <p class="welcome-desc">Here's what's happening with your account today.</p>
                    </div>
                    <div class="welcome-banner-cta">
                        <a href="<?= url('/products') ?>" class="btn btn-primary btn-sm">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="9" cy="21" r="1"/>
                                <circle cx="20" cy="21" r="1"/>
                                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                            </svg>
                            <span>Explore Tech</span>
                        </a>
                    </div>
                </section>

                <!-- 4 Summary Clickable Cards (Section 5) -->
                <section class="account-stats-grid" aria-label="Account Summary">
                    
                    <!-- Card 1: Total Orders -> My Orders (All) -->
                    <a href="<?= url('/account/orders') ?>" class="account-stat-card card-stat-orders" id="stat-total-orders">
                        <div class="stat-card-header">
                            <span class="stat-label">Total Orders</span>
                            <div class="stat-icon-wrap stat-icon-blue">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                                    <line x1="3" y1="6" x2="21" y2="6"/>
                                    <path d="M16 10a4 4 0 0 1-8 0"/>
                                </svg>
                            </div>
                        </div>
                        <div class="stat-card-body">
                            <span class="stat-number"><?= $totalOrders ?></span>
                            <span class="stat-desc">Lifetime orders placed</span>
                        </div>
                        <div class="stat-card-footer">
                            <span>Show all orders</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
                        </div>
                    </a>

                    <!-- Card 2: Processing -> My Orders (Processing Filter) -->
                    <a href="<?= url('/account/orders?status=processing') ?>" class="account-stat-card card-stat-pending" id="stat-processing-orders">
                        <div class="stat-card-header">
                            <span class="stat-label">Processing</span>
                            <div class="stat-icon-wrap stat-icon-amber">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"/>
                                    <polyline points="12 6 12 12 16 14"/>
                                </svg>
                            </div>
                        </div>
                        <div class="stat-card-body">
                            <span class="stat-number"><?= $processingOrders ?></span>
                            <span class="stat-desc">In preparation &amp; transit</span>
                        </div>
                        <div class="stat-card-footer">
                            <span>Filter processing</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
                        </div>
                    </a>

                    <!-- Card 3: Delivered -> My Orders (Delivered Filter) -->
                    <a href="<?= url('/account/orders?status=delivered') ?>" class="account-stat-card card-stat-delivered" id="stat-delivered-orders">
                        <div class="stat-card-header">
                            <span class="stat-label">Delivered</span>
                            <div class="stat-icon-wrap stat-icon-emerald">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                    <polyline points="22 4 12 14.01 9 11.01"/>
                                </svg>
                            </div>
                        </div>
                        <div class="stat-card-body">
                            <span class="stat-number"><?= $deliveredOrders ?></span>
                            <span class="stat-desc">Completed shipments</span>
                        </div>
                        <div class="stat-card-footer">
                            <span>Filter delivered</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
                        </div>
                    </a>

                    <!-- Card 4: Wishlist -> Wishlist Page -->
                    <a href="<?= url('/wishlist') ?>" class="account-stat-card card-stat-wishlist" id="stat-wishlist-items">
                        <div class="stat-card-header">
                            <span class="stat-label">Wishlist</span>
                            <div class="stat-icon-wrap stat-icon-rose">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="stat-card-body">
                            <span class="stat-number"><?= $wlCount ?></span>
                            <span class="stat-desc">Saved items</span>
                        </div>
                        <div class="stat-card-footer">
                            <span>Go to wishlist</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
                        </div>
                    </a>

                </section>

                <!-- Quick Action Shortcuts Bar -->
                <section class="account-shortcuts-bar" style="margin-bottom: 32px;">
                    <div class="shortcuts-track">
                        <a href="<?= url('/account/track-order') ?>" class="shortcut-pill">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            <span>Track Order</span>
                        </a>
                        <a href="<?= url('/account/coupons') ?>" class="shortcut-pill">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="12" x="2" y="6" rx="2"/><circle cx="12" cy="12" r="2"/></svg>
                            <span>Coupons &amp; Offers</span>
                        </a>
                        <a href="<?= url('/account/addresses') ?>" class="shortcut-pill">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            <span>Saved Addresses</span>
                        </a>
                        <a href="<?= url('/account/returns') ?>" class="shortcut-pill">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M10 9a3 3 0 1 1 5 2l-3 3h3"/></svg>
                            <span>Returns &amp; Refunds</span>
                        </a>
                        <a href="<?= url('/account/support') ?>" class="shortcut-pill">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                            <span>Get Support</span>
                        </a>
                    </div>
                </section>

                <!-- Recent Orders Section (Section 6) -->
                <section class="account-card" aria-labelledby="heading-recent-orders">
                    <div class="account-card-header">
                        <div>
                            <h2 id="heading-recent-orders" class="account-card-title">Recent Orders</h2>
                            <p class="account-card-subtitle">Your latest orders and live status updates.</p>
                        </div>
                        <?php if (!empty($recentOrders)): ?>
                            <a href="<?= url('/account/orders') ?>" class="btn btn-secondary btn-sm">
                                <span>View All Orders</span>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
                            </a>
                        <?php endif; ?>
                    </div>

                    <?php if (empty($recentOrders)): ?>
                        <!-- Meaningful Empty State (Section 25) -->
                        <div class="account-empty-state">
                            <div class="empty-state-icon">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                                    <line x1="3" y1="6" x2="21" y2="6"/>
                                    <path d="M16 10a4 4 0 0 1-8 0"/>
                                </svg>
                            </div>
                            <h3 class="empty-state-title">You haven't placed any orders yet</h3>
                            <p class="empty-state-desc">Explore our premium catalog of laptops, flagship phones, and hardware accessories.</p>
                            <a href="<?= url('/products') ?>" class="btn btn-primary">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                                <span>Start Shopping</span>
                            </a>
                        </div>
                    <?php else: ?>
                        <!-- Desktop Order Table (Section 6) -->
                        <div class="account-table-responsive hide-mobile">
                            <table class="account-table" aria-label="Recent Orders Table">
                                <thead>
                                    <tr>
                                        <th scope="col">Order ID</th>
                                        <th scope="col">Date</th>
                                        <th scope="col">Products</th>
                                        <th scope="col">Total</th>
                                        <th scope="col">Payment</th>
                                        <th scope="col">Status</th>
                                        <th scope="col" style="text-align: right;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentOrders as $order): ?>
                                        <?php 
                                            $orderNum = $order['order_number'] ?? ('#' . $order['id']);
                                            $status = strtolower((string) ($order['order_status'] ?? 'pending'));
                                            $payStatus = strtolower((string) ($order['payment_status'] ?? 'pending'));
                                            $date = !empty($order['placed_at']) ? date('d M Y', strtotime((string)$order['placed_at'])) : date('d M Y');
                                            $total = number_format((float) ($order['total_amount'] ?? 0), 0);
                                            $itemCount = (int) ($order['item_count'] ?? 1);
                                        ?>
                                        <tr>
                                            <td>
                                                <a href="<?= url('/account/orders/' . $orderNum) ?>" class="order-id-link font-mono">
                                                    #<?= View::e($orderNum) ?>
                                                </a>
                                            </td>
                                            <td><span class="order-date-text"><?= $date ?></span></td>
                                            <td>
                                                <div class="order-item-summary">
                                                    <span class="order-item-count"><?= $itemCount ?> <?= $itemCount === 1 ? 'item' : 'items' ?></span>
                                                </div>
                                            </td>
                                            <td><span class="order-amount-text">৳<?= $total ?></span></td>
                                            <td>
                                                <span class="account-badge badge-payment-<?= $payStatus ?>">
                                                    <?= ucfirst($payStatus) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="account-badge badge-<?= $status ?>">
                                                    <?= ucfirst($status) ?>
                                                </span>
                                            </td>
                                            <td style="text-align: right;">
                                                <div style="display: inline-flex; gap: 6px;">
                                                    <a href="<?= url('/account/track-order?order=' . $orderNum) ?>" class="btn btn-ghost btn-sm" title="Track Order">
                                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                                        <span>Track</span>
                                                    </a>
                                                    <a href="<?= url('/account/orders/' . $orderNum) ?>" class="btn btn-secondary btn-sm">
                                                        <span>Details</span>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Mobile Order Cards (Section 23) -->
                        <div class="account-mobile-cards show-mobile">
                            <?php foreach ($recentOrders as $order): ?>
                                <?php 
                                    $orderNum = $order['order_number'] ?? ('#' . $order['id']);
                                    $status = strtolower((string) ($order['order_status'] ?? 'pending'));
                                    $payStatus = strtolower((string) ($order['payment_status'] ?? 'pending'));
                                    $date = !empty($order['placed_at']) ? date('d M Y', strtotime((string)$order['placed_at'])) : date('d M Y');
                                    $total = number_format((float) ($order['total_amount'] ?? 0), 0);
                                    $itemCount = (int) ($order['item_count'] ?? 1);
                                ?>
                                <div class="account-order-card">
                                    <div class="order-card-header">
                                        <div class="order-card-id font-mono">#<?= View::e($orderNum) ?></div>
                                        <span class="account-badge badge-<?= $status ?>"><?= ucfirst($status) ?></span>
                                    </div>
                                    <div class="order-card-meta">
                                        <span class="meta-date"><?= $date ?></span>
                                        <span class="meta-dot">•</span>
                                        <span class="meta-items"><?= $itemCount ?> <?= $itemCount === 1 ? 'item' : 'items' ?></span>
                                        <span class="meta-dot">•</span>
                                        <span class="meta-pay badge-payment-<?= $payStatus ?>"><?= ucfirst($payStatus) ?></span>
                                    </div>
                                    <div class="order-card-footer">
                                        <div class="order-card-total">৳<?= $total ?></div>
                                        <div style="display: flex; gap: 8px;">
                                            <a href="<?= url('/account/track-order?order=' . $orderNum) ?>" class="btn btn-ghost btn-sm">Track</a>
                                            <a href="<?= url('/account/orders/' . $orderNum) ?>" class="btn btn-secondary btn-sm">Details</a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </section>

            </main>

        </div>
    </div>
</div>
