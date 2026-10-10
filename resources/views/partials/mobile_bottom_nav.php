<?php
    $rawUri = $_SERVER['REQUEST_URI'] ?? '/';
    $currentPath = parse_url($rawUri, PHP_URL_PATH) ?? '/';
    $userId = \App\Core\Session::get('user_id') ?? \App\Core\Session::get('customer_id');

    // Counts
    $mbWishlistCount = (int) (\App\Core\Session::get('wishlist_count', 0));
    $mbUnreadNotifs = 0;
    if ($userId) {
        try {
            $mbUnreadNotifs = (new \App\Repositories\NotificationRepository())->getUnreadCount((int) $userId);
        } catch (\Throwable $e) {
            $mbUnreadNotifs = 0;
        }
    }
?>

<!-- Mobile Bottom Navigation Bar (PRD Section 23) -->
<nav class="mobile-bottom-nav" aria-label="Mobile Navigation">
    <!-- 1. Home -->
    <a href="<?= url('/') ?>" class="mobile-bottom-item <?= ($currentPath === '/' || $currentPath === '/premium-tech-ecommerce-1/') ? 'active' : '' ?>">
        <div class="mobile-bottom-icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                <polyline points="9 22 9 12 15 12 15 22"/>
            </svg>
        </div>
        <span class="mobile-bottom-label">Home</span>
    </a>

    <!-- 2. Orders -->
    <a href="<?= url('/account/orders') ?>" class="mobile-bottom-item <?= str_contains($currentPath, '/account/orders') ? 'active' : '' ?>">
        <div class="mobile-bottom-icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                <line x1="3" y1="6" x2="21" y2="6"/>
                <path d="M16 10a4 4 0 0 1-8 0"/>
            </svg>
        </div>
        <span class="mobile-bottom-label">Orders</span>
    </a>

    <!-- 3. Wishlist -->
    <a href="<?= url('/wishlist') ?>" class="mobile-bottom-item <?= str_contains($currentPath, '/wishlist') ? 'active' : '' ?>">
        <div class="mobile-bottom-icon has-badge">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
            </svg>
            <?php if ($mbWishlistCount > 0): ?>
                <span class="mobile-bottom-badge"><?= $mbWishlistCount ?></span>
            <?php endif; ?>
        </div>
        <span class="mobile-bottom-label">Wishlist</span>
    </a>

    <!-- 4. Notifications -->
    <a href="<?= url('/account/notifications') ?>" class="mobile-bottom-item <?= str_contains($currentPath, '/account/notifications') ? 'active' : '' ?>">
        <div class="mobile-bottom-icon has-badge">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
            </svg>
            <?php if ($mbUnreadNotifs > 0): ?>
                <span class="mobile-bottom-badge badge-unread-notif"><?= $mbUnreadNotifs ?></span>
            <?php endif; ?>
        </div>
        <span class="mobile-bottom-label">Alerts</span>
    </a>

    <!-- 5. Account -->
    <a href="<?= url('/account') ?>" class="mobile-bottom-item <?= (str_contains($currentPath, '/account') && !str_contains($currentPath, '/account/orders') && !str_contains($currentPath, '/account/notifications')) ? 'active' : '' ?>">
        <div class="mobile-bottom-icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                <circle cx="12" cy="7" r="4"/>
            </svg>
        </div>
        <span class="mobile-bottom-label">Account</span>
    </a>
</nav>
