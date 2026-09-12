<?php
/**
 * Admin Customer Profile Details & Connected Tabs View (PRD Section 92 & Worklog Step 33)
 * 
 * @var array $customer
 * @var string $activeTab
 * @var array $orders
 * @var array $reviews
 * @var array $wishlist
 * @var array $addresses
 * @var string $pageTitle
 */
use App\Core\View;
use App\Core\Session;
use App\Core\Security\Csrf;

$stats = $customer['stats'] ?? [];
$statusClass = match (strtolower((string) $customer['status'])) {
    'active' => 'status-active',
    'inactive' => 'status-inactive',
    'banned' => 'status-banned',
    default => 'status-inactive',
};

$initials = '';
$words = explode(' ', trim((string) $customer['name']));
foreach (array_slice($words, 0, 2) as $w) {
    $initials .= strtoupper(mb_substr($w, 0, 1));
}
$initials = $initials ?: 'U';
?>

<style>
.admin-customer-details { max-width: 1400px; margin: 0 auto; padding-bottom: 40px; }
.back-link-bar { margin-bottom: 16px; }
.back-link { color: var(--admin-muted); text-decoration: none; font-size: 13px; display: inline-flex; align-items: center; gap: 6px; }
.back-link:hover { color: #FFF; }

.admin-alert { padding: 12px 16px; border-radius: 8px; font-size: 13px; margin-bottom: 20px; display: flex; align-items: center; gap: 8px; }
.admin-alert-success { background: rgba(16, 185, 129, 0.12); border: 1px solid rgba(16, 185, 129, 0.3); color: #34D399; }
.admin-alert-danger { background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.3); color: #F87171; }

.customer-profile-hero { background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 24px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px; }
.customer-hero-left { display: flex; align-items: center; gap: 20px; }
.hero-avatar { width: 64px; height: 64px; border-radius: 50%; background: #1E232F; border: 2px solid var(--admin-border); display: flex; align-items: center; justify-content: center; font-size: 24px; font-weight: 700; color: #60A5FA; flex-shrink: 0; }
.hero-avatar img { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; }
.hero-info { display: flex; flex-direction: column; gap: 4px; }
.hero-name-row { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
.hero-customer-name { font-size: 22px; font-weight: 700; color: #FFF; margin: 0; }
.hero-id-tag { font-size: 12px; color: var(--admin-muted); font-family: monospace; background: rgba(255,255,255,0.05); padding: 2px 8px; border-radius: 4px; }
.hero-contacts { display: flex; gap: 16px; font-size: 13px; color: var(--admin-muted); flex-wrap: wrap; margin-top: 2px; }
.hero-contacts span { display: inline-flex; align-items: center; gap: 4px; color: #E2E8F0; }

.hero-actions-right { display: flex; align-items: center; gap: 12px; }
.status-change-form { display: flex; align-items: center; gap: 8px; background: #0E1117; padding: 6px 10px; border-radius: 8px; border: 1px solid var(--admin-border); }
.status-change-form select { background: transparent; border: none; color: #FFF; font-size: 13px; font-weight: 500; cursor: pointer; padding-right: 4px; }
.status-change-form select:focus { outline: none; }

.status-pill { font-size: 11px; font-weight: 600; padding: 3px 9px; border-radius: 9999px; text-transform: capitalize; display: inline-block; }
.status-pill.status-active { background: rgba(16, 185, 129, 0.15); color: #34D399; border: 1px solid rgba(16, 185, 129, 0.3); }
.status-pill.status-inactive { background: rgba(245, 158, 11, 0.15); color: #FBBF24; border: 1px solid rgba(245, 158, 11, 0.3); }
.status-pill.status-banned { background: rgba(239, 68, 68, 0.15); color: #F87171; border: 1px solid rgba(239, 68, 68, 0.3); }

.admin-kpi-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 14px; margin-bottom: 24px; }
.admin-kpi-card { background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 16px; display: flex; flex-direction: column; gap: 4px; }
.kpi-label { font-size: 11px; font-weight: 600; color: var(--admin-muted); text-transform: uppercase; letter-spacing: 0.04em; }
.kpi-value { font-size: 20px; font-weight: 700; color: #FFF; line-height: 1.2; }
.kpi-sub { font-size: 11px; color: var(--admin-muted); }

/* Tabs Bar */
.admin-tabs-nav { display: flex; gap: 8px; border-bottom: 1px solid var(--admin-border); margin-bottom: 24px; overflow-x: auto; padding-bottom: 2px; }
.admin-tab-item { padding: 10px 18px; color: var(--admin-muted); text-decoration: none; font-size: 13px; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; border-bottom: 2px solid transparent; transition: all 0.15s; white-space: nowrap; }
.admin-tab-item:hover { color: #FFF; }
.admin-tab-item.active { color: var(--admin-accent); border-bottom-color: var(--admin-accent); }
.tab-badge { background: rgba(255,255,255,0.08); padding: 2px 7px; border-radius: 9999px; font-size: 11px; }
.admin-tab-item.active .tab-badge { background: rgba(37, 99, 235, 0.25); color: #60A5FA; }

.admin-card { background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; overflow: hidden; margin-bottom: 24px; }
.card-header { padding: 16px 20px; border-bottom: 1px solid var(--admin-border); display: flex; justify-content: space-between; align-items: center; }
.card-title { font-size: 15px; font-weight: 600; color: #FFF; margin: 0; }
.card-body { padding: 20px; }

.admin-btn { padding: 8px 16px; border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; transition: background 0.15s; border: none; }
.admin-btn-primary { background: var(--admin-accent); color: #FFF; }
.admin-btn-primary:hover { background: var(--admin-accent-hover); }
.admin-btn-secondary { background: #0E1117; border: 1px solid var(--admin-border); color: #FFF; }
.admin-btn-secondary:hover { background: rgba(255,255,255,0.05); }
.btn-sm { padding: 5px 10px; font-size: 12px; border-radius: 4px; }

.table-responsive { overflow-x: auto; }
.admin-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.admin-table th { background: #0E1117; padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; text-transform: uppercase; color: var(--admin-muted); border-bottom: 1px solid var(--admin-border); }
.admin-table td { padding: 14px 16px; border-bottom: 1px solid var(--admin-border); vertical-align: middle; }
.admin-table tr:hover td { background: rgba(255, 255, 255, 0.02); }

.order-link { color: #60A5FA; font-weight: 600; font-family: monospace; text-decoration: none; }
.order-link:hover { text-decoration: underline; }

.empty-tab-state { padding: 48px 20px; text-align: center; color: var(--admin-muted); }
.empty-tab-state span { font-size: 32px; display: block; margin-bottom: 8px; }

/* Profile Grid */
.profile-details-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; }
.detail-item { display: flex; flex-direction: column; gap: 4px; }
.detail-label { font-size: 11px; font-weight: 600; color: var(--admin-muted); text-transform: uppercase; }
.detail-value { font-size: 14px; color: #FFF; }

/* Address Cards */
.addresses-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 16px; }
.address-card { background: #0E1117; border: 1px solid var(--admin-border); border-radius: 10px; padding: 18px; display: flex; flex-direction: column; gap: 8px; position: relative; }
.address-card.default-addr { border-color: rgba(37, 99, 235, 0.4); }
.address-header { display: flex; justify-content: space-between; align-items: center; }
.addr-type-badge { font-size: 10px; font-weight: 600; text-transform: uppercase; padding: 2px 6px; border-radius: 4px; background: rgba(255,255,255,0.08); color: var(--admin-muted); }
.default-badge { font-size: 10px; font-weight: 600; text-transform: uppercase; padding: 2px 6px; border-radius: 4px; background: rgba(37, 99, 235, 0.2); color: #60A5FA; }

/* Reviews List */
.review-item-card { background: #0E1117; border: 1px solid var(--admin-border); border-radius: 10px; padding: 18px; margin-bottom: 12px; display: flex; gap: 16px; }
.review-prod-thumb { width: 56px; height: 56px; border-radius: 8px; object-fit: cover; border: 1px solid var(--admin-border); flex-shrink: 0; }
.review-prod-thumb-placeholder { width: 56px; height: 56px; border-radius: 8px; background: #141820; border: 1px solid var(--admin-border); display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
.review-content-wrap { flex: 1; display: flex; flex-direction: column; gap: 6px; }
.review-prod-title { font-size: 14px; font-weight: 600; color: #FFF; text-decoration: none; }
.review-prod-title:hover { color: #60A5FA; }
.stars-row { color: #FBBF24; font-size: 13px; }
.review-headline { font-size: 13px; font-weight: 600; color: #E2E8F0; }
.review-body-text { font-size: 13px; color: var(--admin-muted); line-height: 1.5; margin: 0; }

/* Wishlist Table */
.wish-thumb { width: 40px; height: 40px; border-radius: 6px; object-fit: cover; border: 1px solid var(--admin-border); }
.wish-thumb-placeholder { width: 40px; height: 40px; border-radius: 6px; background: #0E1117; border: 1px solid var(--admin-border); display: flex; align-items: center; justify-content: center; font-size: 16px; }
</style>

<div class="admin-customer-details">
    <!-- Back Navigation -->
    <div class="back-link-bar">
        <a href="/admin/customers" class="back-link">
            ← Back to Customers List
        </a>
    </div>

    <!-- Flash Messages -->
    <?php if ($msg = Session::getFlash('success')): ?>
        <div class="admin-alert admin-alert-success">
            <span>✓</span> <?= View::e($msg) ?>
        </div>
    <?php endif; ?>
    <?php if ($msg = Session::getFlash('error')): ?>
        <div class="admin-alert admin-alert-danger">
            <span>⚠️</span> <?= View::e($msg) ?>
        </div>
    <?php endif; ?>

    <!-- Customer Profile Header Hero -->
    <div class="customer-profile-hero">
        <div class="customer-hero-left">
            <div class="hero-avatar">
                <?php if (!empty($customer['avatar'])): ?>
                    <img src="<?= View::e($customer['avatar']) ?>" alt="<?= View::e($customer['name']) ?>">
                <?php else: ?>
                    <span><?= View::e($initials) ?></span>
                <?php endif; ?>
            </div>
            <div class="hero-info">
                <div class="hero-name-row">
                    <h1 class="hero-customer-name"><?= View::e($customer['name']) ?></h1>
                    <span class="hero-id-tag">#CUST-<?= str_pad((string) $customer['id'], 5, '0', STR_PAD_LEFT) ?></span>
                    <span class="status-pill <?= $statusClass ?>"><?= View::e(ucfirst((string) $customer['status'])) ?></span>
                </div>
                <div class="hero-contacts">
                    <span>✉ <?= View::e($customer['email']) ?></span>
                    <?php if (!empty($customer['phone'])): ?>
                        <span>📞 <?= View::e($customer['phone']) ?></span>
                    <?php endif; ?>
                    <span>📅 Joined <?= date('M d, Y', strtotime((string) $customer['created_at'])) ?></span>
                </div>
            </div>
        </div>

        <!-- Quick Status Changer Form -->
        <div class="hero-actions-right">
            <form method="POST" action="/admin/customers/<?= (int) $customer['id'] ?>/status" class="status-change-form">
                <input type="hidden" name="csrf_token" value="<?= View::e(Csrf::token()) ?>">
                <label for="statusChanger" style="font-size: 11px; font-weight: 600; color: var(--admin-muted); text-transform: uppercase;">Status:</label>
                <select id="statusChanger" name="status" onchange="this.form.submit()">
                    <option value="active" <?= $customer['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="inactive" <?= $customer['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                    <option value="banned" <?= $customer['status'] === 'banned' ? 'selected' : '' ?>>Banned / Suspended</option>
                </select>
                <button type="submit" class="admin-btn admin-btn-secondary btn-sm">Update</button>
            </form>
        </div>
    </div>

    <!-- Aggregated Lifetime Stats Strip (PRD Section 92) -->
    <div class="admin-kpi-grid">
        <div class="admin-kpi-card">
            <span class="kpi-label">Total Orders</span>
            <span class="kpi-value"><?= number_format((int) ($stats['total_orders'] ?? 0)) ?></span>
            <span class="kpi-sub"><?= number_format((int) ($stats['delivered_orders'] ?? 0)) ?> delivered</span>
        </div>

        <div class="admin-kpi-card">
            <span class="kpi-label">Lifetime Spend</span>
            <span class="kpi-value" style="color: #10B981;">৳<?= number_format((float) ($stats['total_spent'] ?? 0), 2) ?></span>
            <span class="kpi-sub">Completed orders</span>
        </div>

        <div class="admin-kpi-card">
            <span class="kpi-label">Active Orders</span>
            <span class="kpi-value" style="color: #60A5FA;"><?= number_format((int) (($stats['pending_orders'] ?? 0) + ($stats['processing_orders'] ?? 0) + ($stats['shipped_orders'] ?? 0))) ?></span>
            <span class="kpi-sub">In pipeline</span>
        </div>

        <div class="admin-kpi-card">
            <span class="kpi-label">Product Reviews</span>
            <span class="kpi-value"><?= number_format((int) ($stats['reviews_count'] ?? 0)) ?></span>
            <span class="kpi-sub">Feedback entries</span>
        </div>

        <div class="admin-kpi-card">
            <span class="kpi-label">Wishlist Items</span>
            <span class="kpi-value"><?= number_format((int) ($stats['wishlist_count'] ?? 0)) ?></span>
            <span class="kpi-sub">Saved products</span>
        </div>

        <div class="admin-kpi-card">
            <span class="kpi-label">Saved Addresses</span>
            <span class="kpi-value"><?= number_format((int) ($stats['address_count'] ?? 0)) ?></span>
            <span class="kpi-sub">Delivery locations</span>
        </div>
    </div>

    <!-- Navigation Tabs Bar (PRD Section 92: Profile, Orders, Reviews, Wishlist, Addresses) -->
    <div class="admin-tabs-nav">
        <a href="/admin/customers/<?= (int) $customer['id'] ?>?tab=profile" class="admin-tab-item <?= $activeTab === 'profile' ? 'active' : '' ?>">
            <span>👤 Profile</span>
        </a>
        <a href="/admin/customers/<?= (int) $customer['id'] ?>?tab=orders" class="admin-tab-item <?= $activeTab === 'orders' ? 'active' : '' ?>">
            <span>🛒 Orders</span>
            <span class="tab-badge"><?= count($orders) ?></span>
        </a>
        <a href="/admin/customers/<?= (int) $customer['id'] ?>?tab=reviews" class="admin-tab-item <?= $activeTab === 'reviews' ? 'active' : '' ?>">
            <span>⭐ Reviews</span>
            <span class="tab-badge"><?= count($reviews) ?></span>
        </a>
        <a href="/admin/customers/<?= (int) $customer['id'] ?>?tab=wishlist" class="admin-tab-item <?= $activeTab === 'wishlist' ? 'active' : '' ?>">
            <span>❤️ Wishlist</span>
            <span class="tab-badge"><?= count($wishlist) ?></span>
        </a>
        <a href="/admin/customers/<?= (int) $customer['id'] ?>?tab=addresses" class="admin-tab-item <?= $activeTab === 'addresses' ? 'active' : '' ?>">
            <span>📍 Addresses</span>
            <span class="tab-badge"><?= count($addresses) ?></span>
        </a>
    </div>

    <!-- ==================================================================== -->
    <!-- TAB 1: PROFILE & CONTACT -->
    <!-- ==================================================================== -->
    <?php if ($activeTab === 'profile'): ?>
        <div class="admin-card">
            <div class="card-header">
                <h3 class="card-title">Customer Information &amp; Account Settings</h3>
            </div>
            <div class="card-body">
                <div class="profile-details-grid">
                    <div class="detail-item">
                        <span class="detail-label">Full Name</span>
                        <span class="detail-value"><?= View::e($customer['name']) ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Email Address</span>
                        <span class="detail-value"><?= View::e($customer['email']) ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Phone Number</span>
                        <span class="detail-value"><?= View::e($customer['phone'] ?: 'None recorded') ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Account Status</span>
                        <span class="detail-value">
                            <span class="status-pill <?= $statusClass ?>">
                                <?= View::e(ucfirst((string) $customer['status'])) ?>
                            </span>
                        </span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Email Verification</span>
                        <span class="detail-value" style="color: <?= !empty($customer['email_verified_at']) ? '#34D399' : 'var(--admin-muted)' ?>;">
                            <?= !empty($customer['email_verified_at']) ? 'Verified on ' . date('M d, Y', strtotime($customer['email_verified_at'])) : 'Unverified' ?>
                        </span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Registration Date</span>
                        <span class="detail-value"><?= date('F j, Y, g:i a', strtotime((string) $customer['created_at'])) ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Last Activity / Order</span>
                        <span class="detail-value">
                            <?= !empty($stats['last_order_at']) ? date('F j, Y', strtotime($stats['last_order_at'])) : 'No orders placed yet' ?>
                        </span>
                    </div>
                </div>

                <hr style="border: 0; border-top: 1px solid var(--admin-border); margin: 24px 0;">

                <h4 style="font-size: 14px; font-weight: 600; color: #FFF; margin-bottom: 12px;">Account Status Control</h4>
                <p style="font-size: 13px; color: var(--admin-muted); margin-bottom: 16px;">
                    Setting status to <strong>Banned</strong> or <strong>Inactive</strong> immediately prevents the customer from logging into the storefront, accessing cart sessions, or completing purchases.
                </p>

                <form method="POST" action="/admin/customers/<?= (int) $customer['id'] ?>/status" style="display: flex; gap: 12px; align-items: center; max-width: 400px;">
                    <input type="hidden" name="csrf_token" value="<?= View::e(Csrf::token()) ?>">
                    <select name="status" style="padding: 8px 12px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 6px; color: #FFF; font-size: 13px; flex: 1;">
                        <option value="active" <?= $customer['status'] === 'active' ? 'selected' : '' ?>>Active (Full Access)</option>
                        <option value="inactive" <?= $customer['status'] === 'inactive' ? 'selected' : '' ?>>Inactive (Blocked)</option>
                        <option value="banned" <?= $customer['status'] === 'banned' ? 'selected' : '' ?>>Banned / Suspended (Blocked)</option>
                    </select>
                    <button type="submit" class="admin-btn admin-btn-primary">Save Status</button>
                </form>
            </div>
        </div>
    <?php endif; ?>

    <!-- ==================================================================== -->
    <!-- TAB 2: ORDER HISTORY -->
    <!-- ==================================================================== -->
    <?php if ($activeTab === 'orders'): ?>
        <div class="admin-card">
            <div class="card-header">
                <h3 class="card-title">Customer Orders (<?= count($orders) ?>)</h3>
            </div>
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Date Placed</th>
                            <th>Items</th>
                            <th>Payment</th>
                            <th>Order Status</th>
                            <th>Total</th>
                            <th style="text-align: right;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($orders)): ?>
                            <tr>
                                <td colspan="7">
                                    <div class="empty-tab-state">
                                        <span>🛒</span>
                                        <p style="margin: 0;">This customer has not placed any orders yet.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($orders as $o): ?>
                                <?php
                                $stClass = match (strtolower((string) $o['order_status'])) {
                                    'pending' => 'status-pending',
                                    'confirmed' => 'status-confirmed',
                                    'processing' => 'status-processing',
                                    'packed' => 'status-packed',
                                    'shipped' => 'status-shipped',
                                    'delivered' => 'status-delivered',
                                    'cancelled', 'failed' => 'status-cancelled',
                                    'returned', 'refunded' => 'status-refunded',
                                    default => 'status-pending',
                                };
                                ?>
                                <tr>
                                    <td>
                                        <a href="/admin/orders/<?= (int) $o['id'] ?>" class="order-link">
                                            #<?= View::e($o['order_number']) ?>
                                        </a>
                                    </td>
                                    <td>
                                        <span style="color: var(--admin-muted); font-size: 12px;">
                                            <?= date('M d, Y, g:i a', strtotime((string) $o['placed_at'])) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span style="color: #FFF; font-weight: 500;">
                                            <?= (int) ($o['item_count'] ?? 1) ?> items
                                        </span>
                                    </td>
                                    <td>
                                        <span style="text-transform: uppercase; font-size: 11px; font-weight: 600; color: #60A5FA;">
                                            <?= View::e($o['payment_method']) ?>
                                        </span>
                                        <span style="color: var(--admin-muted); font-size: 11px;">
                                            (<?= View::e($o['payment_status']) ?>)
                                        </span>
                                    </td>
                                    <td>
                                        <span class="order-status-badge <?= $stClass ?>" style="font-size: 11px; font-weight: 600; padding: 2px 8px; border-radius: 9999px;">
                                            <?= View::e(ucfirst((string) $o['order_status'])) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span style="color: #FFF; font-weight: 600;">
                                            ৳<?= number_format((float) $o['total_amount'], 2) ?>
                                        </span>
                                    </td>
                                    <td style="text-align: right;">
                                        <a href="/admin/orders/<?= (int) $o['id'] ?>" class="admin-btn admin-btn-secondary btn-sm">
                                            Inspect →
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <!-- ==================================================================== -->
    <!-- TAB 3: PRODUCT REVIEWS -->
    <!-- ==================================================================== -->
    <?php if ($activeTab === 'reviews'): ?>
        <div class="admin-card">
            <div class="card-header">
                <h3 class="card-title">Submitted Product Reviews (<?= count($reviews) ?>)</h3>
            </div>
            <div class="card-body">
                <?php if (empty($reviews)): ?>
                    <div class="empty-tab-state">
                        <span>⭐</span>
                        <p style="margin: 0;">This customer has not submitted any product reviews.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($reviews as $r): ?>
                        <div class="review-item-card">
                            <?php if (!empty($r['product_thumbnail'])): ?>
                                <img src="<?= View::e($r['product_thumbnail']) ?>" alt="<?= View::e($r['product_name']) ?>" class="review-prod-thumb">
                            <?php else: ?>
                                <div class="review-prod-thumb-placeholder">📦</div>
                            <?php endif; ?>

                            <div class="review-content-wrap">
                                <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; flex-wrap: wrap;">
                                    <div>
                                        <a href="/product/<?= View::e($r['product_slug'] ?? '') ?>" target="_blank" class="review-prod-title">
                                            <?= View::e($r['product_name']) ?>
                                        </a>
                                        <div class="stars-row" style="margin-top: 2px;">
                                            <?= str_repeat('★', (int) $r['rating']) . str_repeat('☆', max(0, 5 - (int) $r['rating'])) ?>
                                            <span style="color: var(--admin-muted); font-size: 11px; margin-left: 6px;">
                                                <?= (int) $r['rating'] ?>.0 Rating
                                            </span>
                                            <?php if (!empty($r['is_verified_purchase'])): ?>
                                                <span style="background: rgba(16, 185, 129, 0.15); color: #34D399; font-size: 10px; font-weight: 600; padding: 1px 6px; border-radius: 4px; margin-left: 8px;">
                                                    ✓ Verified Purchase
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <span class="status-pill status-<?= View::e($r['status']) ?>" style="font-size: 10px;">
                                            <?= View::e(ucfirst((string) $r['status'])) ?>
                                        </span>
                                        <span style="color: var(--admin-muted); font-size: 11px;">
                                            <?= date('M d, Y', strtotime((string) $r['created_at'])) ?>
                                        </span>
                                    </div>
                                </div>

                                <?php if (!empty($r['title'])): ?>
                                    <div class="review-headline">"<?= View::e($r['title']) ?>"</div>
                                <?php endif; ?>

                                <p class="review-body-text"><?= nl2br(View::e($r['comment'])) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- ==================================================================== -->
    <!-- TAB 4: WISHLIST -->
    <!-- ==================================================================== -->
    <?php if ($activeTab === 'wishlist'): ?>
        <div class="admin-card">
            <div class="card-header">
                <h3 class="card-title">Saved Wishlist Items (<?= count($wishlist) ?>)</h3>
            </div>
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Category</th>
                            <th>SKU</th>
                            <th>Price</th>
                            <th>Inventory</th>
                            <th>Added Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($wishlist)): ?>
                            <tr>
                                <td colspan="6">
                                    <div class="empty-tab-state">
                                        <span>❤️</span>
                                        <p style="margin: 0;">This customer's wishlist is currently empty.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($wishlist as $w): ?>
                                <tr>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 12px;">
                                            <?php if (!empty($w['product_thumbnail'])): ?>
                                                <img src="<?= View::e($w['product_thumbnail']) ?>" alt="<?= View::e($w['product_name']) ?>" class="wish-thumb">
                                            <?php else: ?>
                                                <div class="wish-thumb-placeholder">📦</div>
                                            <?php endif; ?>
                                            <div>
                                                <a href="/product/<?= View::e($w['product_slug']) ?>" target="_blank" style="color: #FFF; font-weight: 500; text-decoration: none;">
                                                    <?= View::e($w['product_name']) ?>
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span style="color: var(--admin-muted); font-size: 12px;">
                                            <?= View::e($w['category_name'] ?? 'General') ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span style="font-family: monospace; color: var(--admin-muted); font-size: 12px;">
                                            <?= View::e($w['product_sku']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span style="color: #10B981; font-weight: 600;">
                                            ৳<?= number_format((float) ($w['product_sale_price'] ?: $w['product_price']), 2) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php $stock = (int) ($w['product_stock'] ?? 0); ?>
                                        <?php if ($stock > 5): ?>
                                            <span style="color: #34D399; font-size: 12px;">In Stock (<?= $stock ?>)</span>
                                        <?php elseif ($stock > 0): ?>
                                            <span style="color: #FBBF24; font-size: 12px;">Low Stock (<?= $stock ?>)</span>
                                        <?php else: ?>
                                            <span style="color: #F87171; font-size: 12px;">Out of Stock</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span style="color: var(--admin-muted); font-size: 12px;">
                                            <?= date('M d, Y', strtotime((string) $w['added_at'])) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <!-- ==================================================================== -->
    <!-- TAB 5: SAVED ADDRESSES -->
    <!-- ==================================================================== -->
    <?php if ($activeTab === 'addresses'): ?>
        <div class="admin-card">
            <div class="card-header">
                <h3 class="card-title">Saved Delivery Addresses (<?= count($addresses) ?>)</h3>
            </div>
            <div class="card-body">
                <?php if (empty($addresses)): ?>
                    <div class="empty-tab-state">
                        <span>📍</span>
                        <p style="margin: 0;">This customer has not saved any delivery addresses yet.</p>
                    </div>
                <?php else: ?>
                    <div class="addresses-grid">
                        <?php foreach ($addresses as $a): ?>
                            <div class="address-card <?= !empty($a['is_default']) ? 'default-addr' : '' ?>">
                                <div class="address-header">
                                    <span class="addr-type-badge"><?= View::e(strtoupper((string) $a['type'])) ?></span>
                                    <?php if (!empty($a['is_default'])): ?>
                                        <span class="default-badge">DEFAULT</span>
                                    <?php endif; ?>
                                </div>
                                <div style="color: #FFF; font-weight: 600; font-size: 14px;">
                                    <?= View::e($a['name']) ?>
                                </div>
                                <div style="color: var(--admin-muted); font-size: 12px;">
                                    📞 <?= View::e($a['phone']) ?>
                                </div>
                                <div style="color: #E2E8F0; font-size: 13px; line-height: 1.4; margin-top: 4px;">
                                    <?= nl2br(View::e($a['address'])) ?>
                                </div>
                                <div style="color: var(--admin-muted); font-size: 12px; margin-top: 2px;">
                                    <?= View::e($a['area'] ? $a['area'] . ', ' : '') ?><?= View::e($a['district']) ?><?= View::e($a['division'] ? ', ' . $a['division'] : '') ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
