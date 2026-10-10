<?php
    $customerName = \App\Core\Session::get('user_name') ?? \App\Core\Session::get('customer_name');
    $customerId = \App\Core\Session::get('user_id') ?? \App\Core\Session::get('customer_id');
    $cartCount = \App\Core\Session::get('cart_count', 0);
    
    // Dynamically retrieve wishlist count
    $wishlistCount = \App\Core\Session::get('wishlist_count');
    if ($wishlistCount === null) {
        try {
            $wishlistCount = (new \App\Repositories\WishlistRepository())->getWishlistCount(
                $customerId ? (int) $customerId : null,
                session_id() ?: null
            );
            \App\Core\Session::set('wishlist_count', $wishlistCount);
        } catch (\Throwable $e) {
            $wishlistCount = 0;
        }
    }

    // Compare count
    $compareIds = \App\Core\Session::get('compare_ids', []);
    $compareCount = is_array($compareIds) ? count($compareIds) : 0;

    // Notifications & Customer Profile Data for Header (PRD Section 2 & 3)
    $headerUnreadNotifs = 0;
    $headerRecentNotifs = [];
    $customerAvatar = null;
    $customerEmail = '';
    $customerFirstName = '';
    $greetingMsg = 'Welcome back';
    if ($customerId) {
        try {
            $uRepo = new \App\Repositories\UserRepository();
            $uData = $uRepo->findById((int) $customerId);
            if ($uData) {
                $customerName = $uData->name ?? $customerName;
                $customerAvatar = $uData->avatar ?? null;
                $customerEmail = $uData->email ?? '';
            }
            $notifRepo = new \App\Repositories\NotificationRepository();
            $headerUnreadNotifs = $notifRepo->getUnreadCount((int) $customerId);
            $headerRecentNotifs = $notifRepo->getByUserId((int) $customerId, 5);
        } catch (\Throwable $e) {}

        // Dynamic time of day greeting
        $hour = (int) date('G');
        if ($hour >= 5 && $hour < 12) {
            $greetingMsg = 'Good morning';
        } elseif ($hour >= 12 && $hour < 17) {
            $greetingMsg = 'Good afternoon';
        } elseif ($hour >= 17 && $hour < 22) {
            $greetingMsg = 'Good evening';
        } else {
            $greetingMsg = 'Welcome back';
        }

        $parts = explode(' ', trim($customerName ?? 'Customer'));
        $customerFirstName = $parts[0] ?? $customerName;
    }
    $customerInitials = strtoupper(mb_substr(trim($customerName ?? 'Customer'), 0, 2) ?: 'C');

    // Active nav detection
    $rawUri = $_SERVER['REQUEST_URI'] ?? '/';
    $currentUri = parse_url($rawUri, PHP_URL_PATH) ?? '/';
?>

<!-- Sticky Main Header -->
<header id="site-header" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border-bottom: 1px solid var(--color-border); position: sticky; top: 0; z-index: 100;">
    <div class="container" style="display: flex; align-items: center; justify-content: space-between; height: 72px; gap: 24px;">
        
        <!-- Mobile Menu Toggle -->
        <button type="button" class="btn-icon btn-ghost show-mobile" id="mobile-nav-toggle" onclick="window.MobileNav.toggle()" aria-label="Open Navigation Menu" aria-expanded="false" aria-controls="mobile-drawer" aria-haspopup="dialog" style="display: none;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="3" y1="6" x2="21" y2="6"/>
                <line x1="3" y1="12" x2="21" y2="12"/>
                <line x1="3" y1="18" x2="21" y2="18"/>
            </svg>
        </button>

        <!-- Brand Logo -->
        <a href="<?= url('/') ?>" style="display: flex; align-items: center; gap: 8px; text-decoration: none; flex-shrink: 0;" aria-label="<?= \App\Core\View::e(config('app.name', 'Nexora')) ?> Home">
            <div style="width: 32px; height: 32px; border-radius: 8px; background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);">
                <span style="color: #FFF; font-weight: 800; font-size: 18px; line-height: 1;">N</span>
            </div>
            <span style="font-size: 19px; font-weight: 800; letter-spacing: -0.03em; color: var(--text-primary); font-family: var(--font-display);">
                <?= \App\Core\View::e(config('app.name', 'Nexora')) ?><span style="color: var(--accent-primary);">.</span>
            </span>
        </a>

        <!-- Desktop Navigation Links -->
        <nav class="hide-tablet" style="display: flex; gap: 28px;" aria-label="Main Navigation">
            <a href="<?= url('/products') ?>" class="nav-link<?= (str_starts_with($currentUri, '/products') && !str_contains($rawUri, 'category=')) ? ' active' : '' ?>">All Tech</a>
            <a href="<?= url('/products?category=laptops') ?>" class="nav-link<?= str_contains($rawUri, 'category=laptops') ? ' active' : '' ?>">Laptops</a>
            <a href="<?= url('/products?category=smartphones') ?>" class="nav-link<?= str_contains($rawUri, 'category=smartphones') ? ' active' : '' ?>">Phones</a>
            <a href="<?= url('/products?category=accessories') ?>" class="nav-link<?= str_contains($rawUri, 'category=accessories') ? ' active' : '' ?>">Accessories</a>
        </nav>

        <!-- Search Bar (PRD Section 12) -->
        <div style="flex: 1; max-width: 420px;" class="hide-mobile search-container" id="header-search-container">
            <form action="<?= url('/search') ?>" method="GET" style="margin: 0;" id="header-search-form" role="search">
                <div class="input-with-icon search-input-wrap">
                    <span class="input-icon" aria-hidden="true">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
                        </svg>
                    </span>
                    <input 
                        type="search" 
                        name="q" 
                        id="header-search-input"
                        placeholder="Search products, brands, or specifications..." 
                        class="form-input" 
                        style="height: 40px; font-size: 13px; border-radius: var(--radius-pill); background: var(--color-surface); padding-right: 16px;"
                        autocomplete="off"
                        aria-label="Search products"
                        aria-autocomplete="list"
                        aria-controls="header-search-suggestions"
                        aria-expanded="false"
                    >
                    <button type="button" class="search-clear-btn" id="header-search-clear" aria-label="Clear Search" style="display: none !important; width: 0; height: 0; padding: 0; margin: 0; border: none; visibility: hidden; pointer-events: none;" tabindex="-1"></button>
                </div>
            </form>

            <!-- Autocomplete Popover Dropdown -->
            <div id="header-search-suggestions" class="search-suggest-popover" role="listbox" aria-label="Search suggestions"></div>
        </div>

        <!-- Right Header Actions -->
        <div style="display: flex; align-items: center; gap: 10px; flex-shrink: 0;">
            <!-- Wishlist -->
            <a href="/wishlist" class="btn-icon btn-ghost" title="My Wishlist" style="position: relative;" id="header-wishlist-link" aria-label="Wishlist (<?= (int) $wishlistCount ?> items)">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                </svg>
                <span id="header-wishlist-badge" class="header-wishlist-badge" style="position: absolute; top: 2px; right: 2px; min-width: 16px; height: 16px; padding: 0 4px; border-radius: 9999px; background: var(--status-danger); color: #FFF; font-size: 10px; font-weight: 700; display: <?= $wishlistCount > 0 ? 'flex' : 'none' ?>; align-items: center; justify-content: center; line-height: 1;" aria-hidden="true">
                    <?= (int) $wishlistCount ?>
                </span>
            </a>

            <!-- Cart -->
            <a href="/cart" class="btn-icon btn-secondary" title="Shopping Cart" style="position: relative;" aria-label="Shopping Cart (<?= (int) $cartCount ?> items)">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/>
                </svg>
                <span id="header-cart-badge" style="position: absolute; top: 2px; right: 2px; width: 18px; height: 18px; border-radius: 50%; background: var(--accent-primary); color: #FFF; font-size: 10px; font-weight: 700; display: flex; align-items: center; justify-content: center;" aria-hidden="true">
                    <?= (int) $cartCount ?>
                </span>
            </a>

            <!-- Customer Account & Notifications (PRD Section 2 & 3) -->
            <?php if ($customerId): ?>
                <!-- 1. Customer User Dropdown Button (Directly next to Cart) -->
                <div class="header-dropdown-wrap" id="header-user-wrap" style="position: relative;">
                    <button type="button" class="header-user-btn" id="header-user-btn" onclick="TechHeaderDropdown.toggle('header-user-dropdown')" aria-label="User Account Menu" aria-haspopup="true">
                        <div class="header-avatar-small">
                            <?php if (!empty($customerAvatar)): ?>
                                <img src="<?= url($customerAvatar) ?>" alt="<?= \App\Core\View::e($customerName) ?>" />
                            <?php else: ?>
                                <span><?= \App\Core\View::e($customerInitials) ?></span>
                            <?php endif; ?>
                        </div>
                        <span class="header-user-name"><?= \App\Core\View::e($customerName) ?></span>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="header-user-caret">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </button>

                    <!-- Dropdown Menu Popover -->
                    <div class="header-dropdown-popover user-menu-popover" id="header-user-dropdown" style="display: none;">
                        <!-- Header with Avatar, Greeting & Name -->
                        <div class="user-menu-hero-header">
                            <div class="user-menu-avatar-wrap">
                                <?php if (!empty($customerAvatar)): ?>
                                    <img src="<?= url($customerAvatar) ?>" alt="<?= \App\Core\View::e($customerName) ?>" class="user-menu-avatar-img" />
                                <?php else: ?>
                                    <div class="user-menu-avatar-initials"><?= \App\Core\View::e($customerInitials) ?></div>
                                <?php endif; ?>
                                <span class="avatar-online-dot"></span>
                            </div>
                            <div class="user-menu-user-details">
                                <div class="user-greeting-pill">
                                    <span class="greeting-wave">👋</span>
                                    <span class="greeting-time-text"><?= $greetingMsg ?></span>
                                </div>
                                <h4 class="user-menu-display-name"><?= \App\Core\View::e($customerName) ?></h4>
                                <p class="user-menu-display-email"><?= \App\Core\View::e($customerEmail) ?></p>
                            </div>
                        </div>

                        <!-- Dashboard Highlight Action CTA -->
                        <div class="user-menu-dashboard-action">
                            <a href="<?= url('/account') ?>" class="btn-go-dashboard">
                                <div class="dashboard-cta-icon">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/></svg>
                                </div>
                                <div class="dashboard-cta-text">
                                    <span class="dashboard-cta-title">Go to Dashboard</span>
                                    <span class="dashboard-cta-desc">Manage orders, profile &amp; settings</span>
                                </div>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="dashboard-cta-arrow"><polyline points="9 18 15 12 9 6"/></svg>
                            </a>
                        </div>

                        <!-- Navigation Links List -->
                        <div class="user-menu-links-list">
                            <a href="<?= url('/account/orders') ?>" class="user-menu-nav-link">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                                <span>My Orders</span>
                            </a>
                            <a href="<?= url('/account/track-order') ?>" class="user-menu-nav-link">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                <span>Track Order</span>
                            </a>
                            <a href="<?= url('/wishlist') ?>" class="user-menu-nav-link">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                                <span>Wishlist</span>
                                <?php if ($wishlistCount > 0): ?>
                                    <span class="menu-count-badge"><?= $wishlistCount ?></span>
                                <?php endif; ?>
                            </a>
                            <a href="<?= url('/account/coupons') ?>" class="user-menu-nav-link">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="9" r="2"/><circle cx="15" cy="15" r="2"/><line x1="16" y1="8" x2="8" y2="16"/><rect x="3" y="3" width="18" height="18" rx="2"/></svg>
                                <span>My Coupons</span>
                            </a>
                            <a href="<?= url('/account/settings') ?>" class="user-menu-nav-link">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                                <span>Settings</span>
                            </a>
                        </div>

                        <!-- Footer Logout Option -->
                        <div class="user-menu-footer-box">
                            <a href="<?= url('/logout') ?>" class="btn-user-logout">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                                <span>Sign Out</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- 2. Notification Bell Popover -->
                <div class="header-dropdown-wrap" id="header-notif-wrap" style="position: relative;">
                    <button type="button" class="btn-icon btn-ghost" id="header-notif-btn" onclick="TechHeaderDropdown.toggle('header-notif-dropdown')" aria-label="Notifications" title="Notifications">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                        </svg>
                        <?php if ($headerUnreadNotifs > 0): ?>
                            <span class="header-notif-badge"><?= $headerUnreadNotifs > 9 ? '9+' : $headerUnreadNotifs ?></span>
                        <?php endif; ?>
                    </button>

                    <!-- Notification Popover -->
                    <div class="header-dropdown-popover notif-popover" id="header-notif-dropdown" style="display: none;">
                        <div class="dropdown-popover-header">
                            <div>
                                <span class="popover-title">Notifications</span>
                                <?php if ($headerUnreadNotifs > 0): ?>
                                    <span class="notif-count-pill"><?= $headerUnreadNotifs ?> unread</span>
                                <?php endif; ?>
                            </div>
                            <a href="<?= url('/account/notifications') ?>" class="popover-link-action">All</a>
                        </div>
                        <div class="notif-popover-body">
                            <?php if (!empty($headerRecentNotifs)): ?>
                                <?php foreach ($headerRecentNotifs as $notif): ?>
                                    <a href="<?= url($notif['link'] ?? '/account/notifications') ?>" class="notif-item <?= empty($notif['is_read']) ? 'unread' : '' ?>">
                                        <div class="notif-item-icon">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                        </div>
                                        <div class="notif-item-content">
                                            <div class="notif-item-title"><?= \App\Core\View::e($notif['title']) ?></div>
                                            <div class="notif-item-time"><?= date('d M, h:i A', strtotime($notif['created_at'])) ?></div>
                                        </div>
                                    </a>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="notif-popover-empty">You're all caught up!</div>
                            <?php endif; ?>
                        </div>
                        <div class="dropdown-popover-footer">
                            <a href="<?= url('/account/notifications') ?>" class="btn-popover-footer">View All Notifications →</a>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <a href="<?= url('/login') ?>" class="btn btn-ghost btn-sm" style="color: var(--text-secondary); font-weight: 600; padding: 0 10px;">
                    Sign In
                </a>
                <a href="<?= url('/register') ?>" class="btn btn-primary btn-sm" id="header-register-btn" style="white-space: nowrap; font-weight: 600;">
                    Create Account
                </a>
            <?php endif; ?>
        </div>
    </div>
</header>

<!-- Mobile Navigation Drawer -->
<div id="mobile-drawer-overlay" onclick="window.MobileNav.close()" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 998; backdrop-filter: blur(4px);" aria-hidden="true"></div>
<aside id="mobile-drawer" role="dialog" aria-modal="true" aria-label="Mobile Navigation" aria-hidden="true" style="position: fixed; top: 0; left: 0; bottom: 0; width: 280px; background: var(--color-surface-elevated); border-right: 1px solid var(--color-border); z-index: 999; transform: translateX(-100%); transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1); display: flex; flex-direction: column; padding: 24px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; padding-bottom: 16px; border-bottom: 1px solid var(--color-border);">
        <span style="font-weight: 800; color: var(--text-primary); font-size: 18px; font-family: var(--font-display);"><?= \App\Core\View::e(config('app.name', 'Nexora')) ?>.</span>
        <button type="button" onclick="window.MobileNav.close()" aria-label="Close Navigation" style="background: none; border: none; color: var(--text-muted); cursor: pointer; padding: 4px; display: flex; align-items: center;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>
        </button>
    </div>

    <!-- Mobile Search -->
    <div class="search-container" id="mobile-search-container" style="margin-bottom: 20px;">
        <form action="<?= url('/search') ?>" method="GET" id="mobile-search-form" style="margin: 0;" role="search">
            <div class="input-with-icon search-input-wrap">
                <span class="input-icon" aria-hidden="true">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
                    </svg>
                </span>
                <input 
                    type="search" 
                    name="q" 
                    id="mobile-search-input"
                    placeholder="Search products, brands..." 
                    class="form-input" 
                    style="font-size: 13px; padding-right: 16px;"
                    autocomplete="off"
                    aria-label="Search products"
                    aria-autocomplete="list"
                    aria-controls="mobile-search-suggestions"
                    aria-expanded="false"
                >
                <button type="button" class="search-clear-btn" id="mobile-search-clear" aria-label="Clear Search" style="display: none !important; width: 0; height: 0; padding: 0; margin: 0; border: none; visibility: hidden; pointer-events: none;" tabindex="-1"></button>
            </div>
        </form>
        <div id="mobile-search-suggestions" class="search-suggest-popover" style="position: static; margin-top: 8px; max-height: 340px;" role="listbox" aria-label="Search suggestions"></div>
    </div>

    <nav style="display: flex; flex-direction: column; gap: 4px; flex: 1;">
        <a href="<?= url('/products') ?>" class="btn btn-ghost" style="justify-content: flex-start; gap: 10px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="3" width="7" height="7"/><rect x="15" y="3" width="7" height="7"/><rect x="15" y="14" width="7" height="7"/><rect x="2" y="14" width="7" height="7"/></svg>
            All Products
        </a>
        <a href="<?= url('/products?category=laptops') ?>" class="btn btn-ghost" style="justify-content: flex-start; gap: 10px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="14" rx="2"/><path d="M8 20h8m-4-2v2"/></svg>
            Laptops &amp; MacBooks
        </a>
        <a href="<?= url('/products?category=smartphones') ?>" class="btn btn-ghost" style="justify-content: flex-start; gap: 10px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="2" width="14" height="20" rx="2"/><path d="M12 18h.01"/></svg>
            Flagship Smartphones
        </a>
        <a href="<?= url('/products?category=accessories') ?>" class="btn btn-ghost" style="justify-content: flex-start; gap: 10px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93a10 10 0 0 1 1.41 13.56"/><path d="m3.51 3.51 16.97 16.97"/><path d="M4.93 4.93A10 10 0 0 0 19.07 19.07"/></svg>
            MagSafe &amp; Power
        </a>
        <a href="/wishlist" class="btn btn-ghost" style="justify-content: space-between; gap: 10px;">
            <span style="display: flex; align-items: center; gap: 10px;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                My Wishlist
            </span>
            <span id="mobile-wishlist-badge" class="header-wishlist-badge" style="min-width: 18px; height: 18px; padding: 0 6px; border-radius: 9999px; background: var(--status-danger); color: #FFF; font-size: 11px; font-weight: 700; display: <?= $wishlistCount > 0 ? 'inline-flex' : 'none' ?>; align-items: center; justify-content: center;" aria-hidden="true">
                <?= (int) $wishlistCount ?>
            </span>
        </a>
        <a href="/compare" class="btn btn-ghost" style="justify-content: flex-start; gap: 10px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
            Compare Hardware
        </a>
    </nav>

    <div style="border-top: 1px solid var(--color-border); padding-top: 16px;">
        <?php if ($customerId): ?>
            <a href="<?= url('/account') ?>" class="btn btn-secondary" style="width: 100%; margin-bottom: 8px; gap: 8px;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                My Account
            </a>
            <a href="<?= url('/logout') ?>" class="btn btn-ghost btn-sm" style="width: 100%;">Sign Out</a>
        <?php else: ?>
            <a href="<?= url('/login') ?>" class="btn btn-primary" style="width: 100%; margin-bottom: 8px;">Sign In</a>
            <a href="<?= url('/register') ?>" class="btn btn-secondary" style="width: 100%;">Create Account</a>
        <?php endif; ?>
    </div>
</aside>

<style>
    @media (max-width: 1024px) {
        .hide-tablet { display: none !important; }
    }
    @media (max-width: 768px) {
        .hide-mobile { display: none !important; }
        .show-mobile { display: inline-flex !important; }
    }
</style>
