<?php
    /**
     * Customer Account Navigation Sidebar (PRD Section 65 & Phase 09)
     * Single Source of Truth: PRD Section 65
     * Menu: Dashboard, Orders, Wishlist, Recently Viewed, Reviews, Addresses, Profile, Security, Notifications, Logout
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
    $wlCount = isset($wishlistCount) ? (int) $wishlistCount : 0;
    $unreadNotifCount = isset($unreadNotificationsCount) ? (int) $unreadNotificationsCount : 0;
    $uid = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
    if ($unreadNotifCount === 0 && $uid > 0) {
        $unreadNotifCount = (new \App\Repositories\NotificationRepository())->getUnreadCount($uid);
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

    <!-- Navigation Menu (PRD Section 65) -->
    <nav class="account-nav-menu">
        <ul class="account-nav-list">
            
            <!-- 1. Dashboard -->
            <li class="account-nav-item">
                <a href="/account" class="account-nav-link <?= $currentTab === 'dashboard' ? 'active' : '' ?>">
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
            <li class="account-nav-item">
                <a href="/account/orders" class="account-nav-link <?= $currentTab === 'orders' ? 'active' : '' ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <path d="M16 10a4 4 0 0 1-8 0"/>
                    </svg>
                    <span>Orders</span>
                </a>
            </li>

            <!-- 3. Wishlist -->
            <li class="account-nav-item">
                <a href="/wishlist" class="account-nav-link <?= $currentTab === 'wishlist' ? 'active' : '' ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                    </svg>
                    <span>Wishlist</span>
                    <?php if ($wlCount > 0): ?>
                        <span class="account-nav-pill"><?= $wlCount ?></span>
                    <?php endif; ?>
                </a>
            </li>

            <!-- 4. Recently Viewed -->
            <li class="account-nav-item">
                <a href="/account/recently-viewed" class="account-nav-link <?= $currentTab === 'recently-viewed' ? 'active' : '' ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12 6 12 12 16 14"/>
                    </svg>
                    <span>Recently Viewed</span>
                </a>
            </li>

            <!-- 5. Reviews -->
            <li class="account-nav-item">
                <a href="/account/reviews" class="account-nav-link <?= $currentTab === 'reviews' ? 'active' : '' ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                    </svg>
                    <span>Reviews</span>
                </a>
            </li>

            <!-- 6. Addresses -->
            <li class="account-nav-item">
                <a href="/account/addresses" class="account-nav-link <?= $currentTab === 'addresses' ? 'active' : '' ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                        <circle cx="12" cy="10" r="3"/>
                    </svg>
                    <span>Addresses</span>
                </a>
            </li>

            <!-- 7. Profile -->
            <li class="account-nav-item">
                <a href="/account/profile" class="account-nav-link <?= $currentTab === 'profile' ? 'active' : '' ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                    <span>Profile</span>
                </a>
            </li>

            <!-- 8. Security -->
            <li class="account-nav-item">
                <a href="/account/security" class="account-nav-link <?= $currentTab === 'security' ? 'active' : '' ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                    <span>Security</span>
                </a>
            </li>

            <!-- 9. Notifications -->
            <li class="account-nav-item">
                <a href="/account/notifications" class="account-nav-link <?= $currentTab === 'notifications' ? 'active' : '' ?>">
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

            <!-- 10. Logout -->
            <li class="account-nav-item nav-logout-item">
                <form action="/logout" method="POST" class="account-logout-form">
                    <?= csrf_field() ?>
                    <button type="submit" class="account-nav-link btn-logout-action">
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
