<?php
    /**
     * Customer Account Navigation Sidebar (PRD Section 4 & Specification)
     * Complete 14-Item Navigation:
     * 1. Dashboard
     * 2. My Orders
     * 3. Track Order
     * 4. Wishlist
     * 5. Recently Viewed
     * 6. My Reviews
     * 7. Coupons & Offers
     * 8. Returns & Refunds
     * 9. Warranty & Service
     * 10. Addresses
     * 11. Notifications
     * 12. Support Center
     * 13. Account Settings (Unified Profile & Security)
     * 14. Logout
     * 
     * @var object|array $user
     * @var string $activeTab
     * @var int $wishlistCount
     */
    use App\Core\View;

    $userName = is_array($user) ? ($user['name'] ?? 'Customer') : ($user->name ?? 'Customer');
    $userEmail = is_array($user) ? ($user['email'] ?? '') : ($user->email ?? '');
    $userAvatar = is_array($user) ? ($user['avatar'] ?? null) : ($user->avatar ?? null);
    $userInitials = strtoupper(mb_substr(trim($userName), 0, 2) ?: 'C');
    $currentTab = $activeTab ?? 'dashboard';
    $requestUri = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?? '';
    if (str_contains($requestUri, '/account/notifications')) {
        $currentTab = 'notifications';
    }
    $wlCount = isset($wishlistCount) ? (int) $wishlistCount : 0;
    $unreadNotifCount = isset($unreadNotificationsCount) ? (int) $unreadNotificationsCount : 0;
    $recentCount = isset($recentlyViewedCount) ? (int) $recentlyViewedCount : 0;
    $uid = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
    if ($unreadNotifCount === 0 && $uid > 0) {
        try {
            $unreadNotifCount = (new \App\Repositories\NotificationRepository())->getUnreadCount($uid);
        } catch (\Throwable $e) {}
    }
    if ($recentCount === 0 && $uid > 0) {
        try {
            $recentCount = count((new \App\Repositories\RecentlyViewedRepository())->getRecentProductIdsForUser($uid, 20));
        } catch (\Throwable $e) {}
    }
?>

<aside class="account-sidebar" aria-label="Customer Account Navigation">
    
    <!-- Customer Profile Header Card -->
    <div class="account-user-card">
        <div class="account-avatar-wrap">
            <?php if (!empty($userAvatar)): ?>
                <img src="<?= View::e($userAvatar) ?>" alt="<?= View::e($userName) ?>" class="account-avatar-img" />
            <?php else: ?>
                <div class="account-avatar-initials"><?= View::e($userInitials) ?></div>
            <?php endif; ?>
        </div>
        <div class="account-user-info">
            <h3 class="account-user-name"><?= View::e($userName) ?></h3>
            <p class="account-user-email"><?= View::e($userEmail) ?></p>
            <span class="account-badge badge-active">Active Customer</span>
        </div>
    </div>

    <!-- Navigation Menu (14 Items from Spec) -->
    <nav class="account-nav-menu">
        <ul class="account-nav-list">
            
            <!-- 1. Dashboard -->
            <li class="account-nav-item <?= $currentTab === 'dashboard' ? 'active' : '' ?>">
                <a href="<?= url('/account') ?>" class="account-nav-link <?= $currentTab === 'dashboard' ? 'active' : '' ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="7"/>
                        <rect x="14" y="3" width="7" height="7"/>
                        <rect x="14" y="14" width="7" height="7"/>
                        <rect x="3" y="14" width="7" height="7"/>
                    </svg>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- 2. Orders -->
            <li class="account-nav-item <?= $currentTab === 'orders' ? 'active' : '' ?>">
                <a href="<?= url('/account/orders') ?>" class="account-nav-link <?= $currentTab === 'orders' ? 'active' : '' ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <path d="M16 10a4 4 0 0 1-8 0"/>
                    </svg>
                    <span>Orders</span>
                </a>
            </li>

            <!-- 3. Track Order -->
            <li class="account-nav-item <?= $currentTab === 'track-order' ? 'active' : '' ?>">
                <a href="<?= url('/account/track-order') ?>" class="account-nav-link <?= $currentTab === 'track-order' ? 'active' : '' ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12 6 12 12 16 14"/>
                    </svg>
                    <span>Track Order</span>
                </a>
            </li>

            <!-- 4. Wishlist -->
            <li class="account-nav-item <?= $currentTab === 'wishlist' ? 'active' : '' ?>">
                <a href="<?= url('/wishlist') ?>" class="account-nav-link <?= $currentTab === 'wishlist' ? 'active' : '' ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                    </svg>
                    <span>Wishlist</span>
                    <?php if ($wlCount > 0): ?>
                        <span class="account-nav-pill"><?= $wlCount ?></span>
                    <?php endif; ?>
                </a>
            </li>

            <!-- 5. Recently Viewed -->
            <li class="account-nav-item <?= in_array($currentTab, ['recently-viewed', 'recent'], true) ? 'active' : '' ?>">
                <a href="<?= url('/recently-viewed') ?>" class="account-nav-link <?= in_array($currentTab, ['recently-viewed', 'recent'], true) ? 'active' : '' ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                    <span>Recently Viewed</span>
                    <?php if ($recentCount > 0): ?>
                        <span class="account-nav-pill"><?= $recentCount ?></span>
                    <?php endif; ?>
                </a>
            </li>

            <!-- 6. Reviews -->
            <li class="account-nav-item <?= $currentTab === 'reviews' ? 'active' : '' ?>">
                <a href="<?= url('/account/reviews') ?>" class="account-nav-link <?= $currentTab === 'reviews' ? 'active' : '' ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                    </svg>
                    <span>Reviews</span>
                </a>
            </li>

            <!-- 7. Coupons & Offers -->
            <li class="account-nav-item <?= $currentTab === 'coupons' ? 'active' : '' ?>">
                <a href="<?= url('/account/coupons') ?>" class="account-nav-link <?= $currentTab === 'coupons' ? 'active' : '' ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="20" height="12" x="2" y="6" rx="2"/>
                        <circle cx="12" cy="12" r="2"/>
                        <path d="M6 12h.01M18 12h.01"/>
                    </svg>
                    <span>Coupons &amp; Offers</span>
                </a>
            </li>

            <!-- 8. Returns & Refunds -->
            <li class="account-nav-item <?= $currentTab === 'returns' ? 'active' : '' ?>">
                <a href="<?= url('/account/returns') ?>" class="account-nav-link <?= $currentTab === 'returns' ? 'active' : '' ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                        <polyline points="9 22 9 12 15 12 15 22"/>
                        <path d="M10 9a3 3 0 1 1 5 2l-3 3h3"/>
                    </svg>
                    <span>Returns &amp; Refunds</span>
                </a>
            </li>

            <!-- 9. Addresses -->
            <li class="account-nav-item <?= $currentTab === 'addresses' ? 'active' : '' ?>">
                <a href="<?= url('/account/addresses') ?>" class="account-nav-link <?= $currentTab === 'addresses' ? 'active' : '' ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                        <circle cx="12" cy="10" r="3"/>
                    </svg>
                    <span>Addresses</span>
                </a>
            </li>

            <!-- 10. Notifications -->
            <li class="account-nav-item <?= ($currentTab === 'notifications' || str_contains($requestUri, '/account/notifications')) ? 'active' : '' ?>">
                <a href="<?= url('/account/notifications') ?>" class="account-nav-link <?= ($currentTab === 'notifications' || str_contains($requestUri, '/account/notifications')) ? 'active' : '' ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>
                    <span>Notifications</span>
                    <?php if ($unreadNotifCount > 0): ?>
                        <span class="account-nav-pill badge-unread-notif"><?= $unreadNotifCount ?></span>
                    <?php endif; ?>
                </a>
            </li>

            <!-- 11. Support -->
            <li class="account-nav-item <?= $currentTab === 'support' ? 'active' : '' ?>">
                <a href="<?= url('/account/support') ?>" class="account-nav-link <?= $currentTab === 'support' ? 'active' : '' ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
                    </svg>
                    <span>Support Center</span>
                </a>
            </li>

            <!-- 12. Account Settings (Unified Profile & Security) -->
            <li class="account-nav-item <?= in_array($currentTab, ['settings', 'profile', 'security'], true) ? 'active' : '' ?>">
                <a href="<?= url('/account/settings') ?>" class="account-nav-link <?= in_array($currentTab, ['settings', 'profile', 'security'], true) ? 'active' : '' ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="3"/>
                        <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0 2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                    </svg>
                    <span>Account Settings</span>
                </a>
            </li>

            <!-- 14. Logout -->
            <li class="account-nav-item nav-logout-item">
                <form action="<?= url('/logout') ?>" method="POST" class="account-logout-form" style="margin: 0; padding: 0;">
                    <?= csrf_field() ?>
                    <button type="submit" class="account-nav-link btn-logout-action" style="background: none; border: none; width: 100%; cursor: pointer; text-align: left; font-family: inherit; font-size: 13.5px; font-weight: 600; display: flex; align-items: center; gap: 12px; padding: 10px 14px; border-radius: 10px; color: #EF4444; margin: 0; outline: none; box-shadow: none;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                            <polyline points="16 17 21 12 16 7"/>
                            <line x1="21" y1="12" x2="9" y2="12"/>
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            </li>

        </ul>
    </nav>

</aside>
