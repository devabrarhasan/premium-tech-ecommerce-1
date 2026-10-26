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
            $headerRecentNotifs = $notifRepo->getRecentForUser((int) $customerId, 3);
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
    } else {
        $headerRecentNotifs = [];
        $headerUnreadNotifs = 0;
    }
    $customerInitials = strtoupper(mb_substr(trim($customerName ?? 'Customer'), 0, 2) ?: 'C');

    // Active nav detection
    $rawUri = $_SERVER['REQUEST_URI'] ?? '/';
    $currentUri = parse_url($rawUri, PHP_URL_PATH) ?? '/';
    $basePath = function_exists('base_path_url') ? base_path_url() : '';
    $relativeUri = $currentUri;
    if ($basePath !== '' && str_starts_with($relativeUri, $basePath)) {
        $relativeUri = substr($relativeUri, strlen($basePath)) ?: '/';
    }
    $isHome = ($relativeUri === '/' || $relativeUri === '' || $relativeUri === '/index.php');
    $isShop = (str_starts_with($relativeUri, '/products') && !str_contains($rawUri, 'category='));
    $isCategories = str_contains($rawUri, 'category=') || str_starts_with($relativeUri, '/category');
    $isAbout = str_starts_with($relativeUri, '/about');
    $isContact = str_starts_with($relativeUri, '/contact');
?>

<!-- Sticky Main Header -->
<header id="site-header" class="ubuyee-site-header">
    <div class="container ubuyee-header-container">
        
        <!-- Mobile Menu Toggle (Modern Animated Hamburger Button) -->
        <button type="button" class="btn-icon btn-ghost show-mobile ubuyee-hamburger-btn" id="mobile-nav-toggle" onclick="window.MobileNav.toggle()" aria-label="Open Navigation Menu" aria-expanded="false" aria-controls="mobile-drawer" aria-haspopup="dialog">
            <span class="ubuyee-hamburger-icon" aria-hidden="true">
                <span class="bar bar-1"></span>
                <span class="bar bar-2"></span>
                <span class="bar bar-3"></span>
            </span>
        </button>

        <!-- Brand Logo (Left Side) -->
        <a href="<?= url('/') ?>" class="ubuyee-header-logo-link" aria-label="<?= \App\Core\View::e(setting('store_name', config('app.name', 'ubuyee'))) ?> Home" data-brand="techstore ubuyee">
            <?php 
                $headerLogo = function_exists('setting') ? setting('site_logo') : null;
                $storeName = function_exists('setting') ? setting('store_name', config('app.name', 'ubuyee')) : config('app.name', 'ubuyee');
            ?>
            <?php if (!empty($headerLogo)): ?>
                <img src="<?= \App\Core\View::e(asset($headerLogo)) ?>?v=<?= time() ?>" alt="<?= \App\Core\View::e($storeName) ?>" class="ubuyee-header-logo-img">
            <?php else: ?>
                <span class="ubuyee-header-logo-fallback">
                    <?= \App\Core\View::e($storeName) ?><span>.</span>
                </span>
            <?php endif; ?>
        </a>

        <!-- Desktop Navigation Links (Home, Shop, Categories ⌵, About, Contact) -->
        <nav class="hide-tablet" aria-label="Main Navigation">
            <a href="<?= url('/') ?>" class="ubuyee-nav-link<?= $isHome ? ' active' : '' ?>">Home</a>
            <a href="<?= url('/products') ?>" class="ubuyee-nav-link<?= $isShop ? ' active' : '' ?>">Shop</a>
            
            <!-- Categories Dropdown Trigger (Click to Open) -->
            <div class="ubuyee-dropdown-wrap" id="header-cat-wrap">
                <button type="button" 
                        class="ubuyee-nav-link ubuyee-cat-btn<?= $isCategories ? ' active' : '' ?>" 
                        id="header-cat-btn" 
                        onclick="window.UbuyeeCategories.toggle(event)" 
                        aria-haspopup="true" 
                        aria-expanded="false" 
                        aria-label="Product Categories">
                    <span>Categories</span>
                    <svg class="cat-caret-icon" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="6 9 12 15 18 9"/>
                    </svg>
                </button>

                <!-- Premium Categories Dropdown Menu (Mobile, Laptop, Accessories) -->
                <div class="header-dropdown-popover ubuyee-cat-dropdown" id="header-cat-dropdown" style="display: none;">
                    <div class="ubuyee-cat-menu">
                        <!-- 1. Smartphone -->
                        <a href="<?= url('/products?category=smartphone') ?>" class="ubuyee-cat-item">
                            <div class="ubuyee-cat-icon icon-mobile">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="5" y="2" width="14" height="20" rx="2" ry="2"/>
                                    <line x1="12" y1="18" x2="12.01" y2="18"/>
                                </svg>
                            </div>
                            <div class="ubuyee-cat-text">
                                <span class="ubuyee-cat-title">Smartphone</span>
                                <span class="ubuyee-cat-subtitle">Smartphones &amp; devices</span>
                            </div>
                            <svg class="ubuyee-cat-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="9 18 15 12 9 6"/>
                            </svg>
                        </a>

                        <!-- 2. Laptop -->
                        <a href="<?= url('/products?category=laptop') ?>" class="ubuyee-cat-item">
                            <div class="ubuyee-cat-icon icon-laptop">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="2" y="4" width="20" height="14" rx="2"/>
                                    <line x1="2" y1="20" x2="22" y2="20"/>
                                </svg>
                            </div>
                            <div class="ubuyee-cat-text">
                                <span class="ubuyee-cat-title">Laptop</span>
                                <span class="ubuyee-cat-subtitle">MacBooks &amp; workstations</span>
                            </div>
                            <svg class="ubuyee-cat-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="9 18 15 12 9 6"/>
                            </svg>
                        </a>

                        <!-- 3. Accessories -->
                        <a href="<?= url('/products?category=accessories') ?>" class="ubuyee-cat-item">
                            <div class="ubuyee-cat-icon icon-accessories">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 18v-6a9 9 0 0 1 18 0v6"/>
                                    <path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/>
                                </svg>
                            </div>
                            <div class="ubuyee-cat-text">
                                <span class="ubuyee-cat-title">Accessories</span>
                                <span class="ubuyee-cat-subtitle">Audio, power &amp; gear</span>
                            </div>
                            <svg class="ubuyee-cat-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="9 18 15 12 9 6"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <a href="<?= url('/about') ?>" class="ubuyee-nav-link<?= $isAbout ? ' active' : '' ?>">About</a>
            <a href="<?= url('/contact') ?>" class="ubuyee-nav-link<?= $isContact ? ' active' : '' ?>">Contact</a>
        </nav>

        <!-- Pill Search Bar (PRD Section 12) -->
        <div class="hide-mobile search-container" id="header-search-container">
            <form action="<?= url('/search') ?>" method="GET" style="margin: 0;" id="header-search-form" role="search">
                <div class="input-with-icon search-input-wrap ubuyee-search-pill-box">
                    <span class="input-icon ubuyee-search-icon-span" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
                        </svg>
                    </span>
                    <input 
                        type="search" 
                        name="q" 
                        id="header-search-input"
                        placeholder="Search for products, brands..." 
                        class="form-input ubuyee-search-pill-input" 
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

        <!-- Right Header Actions (Human, Wishlist, Cart) -->
        <div class="ubuyee-right-action-group">
            
            <!-- 1. Human / Account Icon -->
            <?php if ($customerId): ?>
                <div class="header-dropdown-wrap" id="header-user-wrap" style="position: relative;">
                    <button type="button" class="ubuyee-action-btn" id="header-user-btn" onclick="TechHeaderDropdown.toggle('header-user-dropdown')" aria-label="User Account Menu" aria-haspopup="true" title="<?= \App\Core\View::e($customerName) ?>">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                        <span class="avatar-online-dot-mini" aria-hidden="true"></span>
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

                <!-- Notification Bell Popover -->
                <div class="header-dropdown-wrap" id="header-notif-wrap" style="position: relative;">
                    <button type="button" class="ubuyee-action-btn" id="header-notif-btn" onclick="TechHeaderDropdown.toggle('header-notif-dropdown')" aria-label="Notifications" title="Notifications">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                        </svg>
                        <span class="header-notif-badge" style="display: <?= !empty($headerRecentNotifs) ? 'inline-flex' : 'none' ?>;"><?= count($headerRecentNotifs) ?></span>
                    </button>

                    <!-- Notification Popover -->
                    <div class="header-dropdown-popover notif-popover" id="header-notif-dropdown" style="display: none;">
                        <div class="dropdown-popover-header">
                            <span class="popover-title">Notifications</span>
                            <a href="<?= url('/account/notifications') ?>" class="notif-all-btn">
                                <span>All</span>
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
                            </a>
                        </div>
                        <div class="notif-popover-body">
                            <?php if (!empty($headerRecentNotifs)): ?>
                                <?php foreach ($headerRecentNotifs as $notif): 
                                    $nTitle = (string) ($notif['title'] ?? 'Notification');
                                    $nMsg = (string) ($notif['message'] ?? '');
                                    $nLink = !empty($notif['link']) ? $notif['link'] : '/account/notifications';
                                    $nType = strtolower((string) ($notif['type'] ?? 'system'));
                                    $nTime = !empty($notif['time_ago']) ? $notif['time_ago'] : (!empty($notif['created_at']) ? date('d M, h:i A', strtotime($notif['created_at'])) : 'Just now');
                                    $iconSvg = match($nType) {
                                        'order' => '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>',
                                        'payment' => '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>',
                                        'stock' => '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>',
                                        'review' => '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>',
                                        default => '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>',
                                    };
                                ?>
                                    <a href="<?= url($nLink) ?>" class="notif-item">
                                        <div class="notif-item-icon">
                                            <?= $iconSvg ?>
                                        </div>
                                        <div class="notif-item-content">
                                            <div class="notif-item-title"><?= \App\Core\View::e($nTitle) ?></div>
                                            <?php if ($nMsg): ?>
                                                <div class="notif-item-msg" style="font-size:11.5px;color:var(--text-muted,#64748B);line-height:1.35;margin-bottom:3px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;"><?= \App\Core\View::e($nMsg) ?></div>
                                            <?php endif; ?>
                                            <div class="notif-item-time"><?= htmlspecialchars($nTime) ?></div>
                                        </div>
                                    </a>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="notif-popover-empty">You're all caught up!</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <!-- Guest Human Icon directly navigating to Sign In page -->
                <a href="<?= url('/login') ?>" class="ubuyee-action-btn" id="header-user-btn" title="Sign In / Register" aria-label="Sign In">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                </a>
            <?php endif; ?>

            <!-- 2. Wishlist Heart Icon -->
            <a href="<?= url('/wishlist') ?>" class="ubuyee-action-btn" title="My Wishlist" id="header-wishlist-link" aria-label="Wishlist (<?= (int) $wishlistCount ?> items)">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                </svg>
                <span id="header-wishlist-badge" class="ubuyee-wishlist-badge-circle" style="display: <?= $wishlistCount > 0 ? 'flex' : 'none' ?>;" aria-hidden="true">
                    <?= (int) $wishlistCount ?>
                </span>
            </a>

            <!-- 3. Cart Icon with Orange Badge -->
            <a href="<?= url('/cart') ?>" class="ubuyee-action-btn ubuyee-cart-btn" title="Shopping Cart" id="header-cart-link" aria-label="Shopping Cart (<?= (int) $cartCount ?> items)">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="9" cy="21" r="1"/>
                    <circle cx="20" cy="21" r="1"/>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                </svg>
                <span id="header-cart-badge" class="ubuyee-cart-badge-circle" aria-hidden="true">
                    <?= (int) $cartCount ?>
                </span>
            </a>

        </div>
    </div>
</header>

<!-- Mobile Navigation Drawer Overlay -->
<div id="mobile-drawer-overlay" class="ubuyee-mobile-drawer-overlay" onclick="window.MobileNav.close()" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.5); z-index: 998; backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px);" aria-hidden="true"></div>

<!-- Mobile Navigation Drawer (State-of-the-Art Off-Canvas Experience) -->
<aside id="mobile-drawer" class="ubuyee-mobile-drawer" role="dialog" aria-modal="true" aria-label="Mobile Navigation" aria-hidden="true" style="position: fixed; top: 0; left: 0; bottom: 0; width: min(86vw, 340px); background: #FFFFFF; border-right: 1px solid #E2E8F0; z-index: 999; transform: translateX(-100%); transition: transform 0.32s cubic-bezier(0.16, 1, 0.3, 1); display: flex; flex-direction: column;">
    
    <!-- 1. Drawer Header -->
    <div class="ubuyee-drawer-header">
        <a href="<?= url('/') ?>" class="ubuyee-drawer-logo-wrap" onclick="window.MobileNav.close()" aria-label="<?= \App\Core\View::e($storeName) ?>">
            <?php if (!empty($headerLogo)): ?>
                <img src="<?= \App\Core\View::e(asset($headerLogo)) ?>" alt="<?= \App\Core\View::e($storeName) ?>" class="ubuyee-drawer-logo-img">
            <?php else: ?>
                <span class="ubuyee-drawer-logo-fallback"><?= \App\Core\View::e($storeName) ?><span>.</span></span>
            <?php endif; ?>
        </a>
        <button type="button" class="ubuyee-drawer-close-btn" onclick="window.MobileNav.close()" aria-label="Close Navigation">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
    </div>

    <!-- 2. Scrollable Body -->
    <div class="ubuyee-drawer-body">
        
        <!-- User Status / Greeting Card -->
        <?php if ($customerId): ?>
            <div class="ubuyee-drawer-user-card">
                <div class="ubuyee-drawer-avatar">
                    <?php if (!empty($customerAvatar)): ?>
                        <img src="<?= url($customerAvatar) ?>" alt="<?= \App\Core\View::e($customerName) ?>" class="ubuyee-drawer-avatar-img" />
                    <?php else: ?>
                        <span class="ubuyee-drawer-avatar-initials"><?= \App\Core\View::e($customerInitials) ?></span>
                    <?php endif; ?>
                </div>
                <div class="ubuyee-drawer-user-meta">
                    <span class="ubuyee-drawer-user-greeting">Signed in as</span>
                    <strong class="ubuyee-drawer-user-name"><?= \App\Core\View::e($customerName) ?></strong>
                </div>
                <a href="<?= url('/account') ?>" class="ubuyee-drawer-user-arrow" onclick="window.MobileNav.close()" aria-label="Dashboard">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                </a>
            </div>
        <?php else: ?>
            <div class="ubuyee-drawer-auth-card">
                <div class="ubuyee-drawer-auth-text">
                    <strong>Welcome to Ubuyee</strong>
                    <span>Sign in to unlock cart, wishlist &amp; orders</span>
                </div>
                <div class="ubuyee-drawer-auth-actions">
                    <a href="<?= url('/login') ?>" class="ubuyee-drawer-btn-signin" onclick="window.MobileNav.close()">
                        <span>Sign In</span>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </a>
                    <a href="<?= url('/register') ?>" class="ubuyee-drawer-btn-signup" onclick="window.MobileNav.close()">Register</a>
                </div>
            </div>
        <?php endif; ?>

        <!-- Dedicated Mobile Search -->
        <div class="search-container ubuyee-drawer-search-wrap" id="mobile-search-container">
            <form action="<?= url('/search') ?>" method="GET" id="mobile-search-form" role="search" style="margin: 0;">
                <div class="input-with-icon search-input-wrap ubuyee-drawer-search-box">
                    <span class="input-icon" aria-hidden="true">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
                        </svg>
                    </span>
                    <input 
                        type="search" 
                        name="q" 
                        id="mobile-search-input"
                        placeholder="Search gadgets, smartphones, laptops..." 
                        class="form-input ubuyee-drawer-search-input" 
                        autocomplete="off"
                        aria-label="Search products"
                        aria-autocomplete="list"
                        aria-controls="mobile-search-suggestions"
                        aria-expanded="false"
                    >
                    <button type="button" class="search-clear-btn" id="mobile-search-clear" aria-label="Clear Search" style="display: none !important; width: 0; height: 0; padding: 0; margin: 0; border: none; visibility: hidden; pointer-events: none;" tabindex="-1"></button>
                </div>
            </form>
            <div id="mobile-search-suggestions" class="search-suggest-popover ubuyee-drawer-search-suggestions" role="listbox" aria-label="Search suggestions"></div>
        </div>

        <!-- 1. Main Navigation Links -->
        <div class="ubuyee-drawer-nav-section">
            <div class="ubuyee-drawer-nav-label">MAIN MENU</div>
            <nav class="ubuyee-drawer-nav-items" aria-label="Primary Navigation">
                <a href="<?= url('/') ?>" class="ubuyee-drawer-link<?= $isHome ? ' active' : '' ?>" onclick="window.MobileNav.close()">
                    <span class="ubuyee-drawer-link-icon icon-home">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    </span>
                    <span class="ubuyee-drawer-link-title">Home</span>
                    <?php if ($isHome): ?>
                        <span class="ubuyee-drawer-link-pill">Active</span>
                    <?php endif; ?>
                </a>

                <a href="<?= url('/products') ?>" class="ubuyee-drawer-link<?= $isShop ? ' active' : '' ?>" onclick="window.MobileNav.close()">
                    <span class="ubuyee-drawer-link-icon icon-shop">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="7" height="7"/><rect x="15" y="3" width="7" height="7"/><rect x="15" y="14" width="7" height="7"/><rect x="2" y="14" width="7" height="7"/></svg>
                    </span>
                    <span class="ubuyee-drawer-link-title">Shop All Products</span>
                    <span class="ubuyee-drawer-badge-pill">Catalog</span>
                </a>

                <a href="/deals" class="ubuyee-drawer-link link-deals" onclick="window.MobileNav.close()">
                    <span class="ubuyee-drawer-link-icon icon-deals">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                    </span>
                    <span class="ubuyee-drawer-link-title">Hot Deals &amp; Offers</span>
                    <span class="ubuyee-drawer-fire-badge">🔥 Hot</span>
                </a>
            </nav>
        </div>

        <!-- 2. Featured Tech Categories -->
        <div class="ubuyee-drawer-nav-section">
            <div class="ubuyee-drawer-nav-label">POPULAR CATEGORIES</div>
            <div class="ubuyee-drawer-categories-grid">
                <a href="<?= url('/products?category=smartphone') ?>" class="ubuyee-drawer-cat-item" onclick="window.MobileNav.close()">
                    <div class="ubuyee-drawer-cat-icon-box cat-phone">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
                    </div>
                    <div class="ubuyee-drawer-cat-info">
                        <span class="ubuyee-drawer-cat-title">Smartphones</span>
                        <span class="ubuyee-drawer-cat-sub">iOS &amp; Android Phones</span>
                    </div>
                    <svg class="ubuyee-drawer-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                </a>

                <a href="<?= url('/products?category=laptop') ?>" class="ubuyee-drawer-cat-item" onclick="window.MobileNav.close()">
                    <div class="ubuyee-drawer-cat-icon-box cat-laptop">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="14" rx="2"/><path d="M8 20h8m-4-2v2"/></svg>
                    </div>
                    <div class="ubuyee-drawer-cat-info">
                        <span class="ubuyee-drawer-cat-title">Laptops</span>
                        <span class="ubuyee-drawer-cat-sub">MacBooks, Ultrabooks &amp; PCs</span>
                    </div>
                    <svg class="ubuyee-drawer-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                </a>

                <a href="<?= url('/products?category=accessories') ?>" class="ubuyee-drawer-cat-item" onclick="window.MobileNav.close()">
                    <div class="ubuyee-drawer-cat-icon-box cat-audio">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg>
                    </div>
                    <div class="ubuyee-drawer-cat-info">
                        <span class="ubuyee-drawer-cat-title">Accessories</span>
                        <span class="ubuyee-drawer-cat-sub">Audio, Watches &amp; Power</span>
                    </div>
                    <svg class="ubuyee-drawer-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                </a>
            </div>
        </div>

        <!-- 3. Customer Tools & Quick Access -->
        <div class="ubuyee-drawer-nav-section">
            <div class="ubuyee-drawer-nav-label">TOOLS &amp; ASSISTANCE</div>
            <nav class="ubuyee-drawer-nav-items">
                <a href="/wishlist" class="ubuyee-drawer-link" onclick="window.MobileNav.close()">
                    <span class="ubuyee-drawer-link-icon icon-wishlist">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                    </span>
                    <span class="ubuyee-drawer-link-title">My Wishlist</span>
                    <span id="mobile-wishlist-badge" class="ubuyee-drawer-count-badge" style="display: <?= $wishlistCount > 0 ? 'inline-flex' : 'none' ?>;">
                        <?= (int) $wishlistCount ?>
                    </span>
                </a>

                <a href="/compare" class="ubuyee-drawer-link" onclick="window.MobileNav.close()">
                    <span class="ubuyee-drawer-link-icon icon-compare">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                    </span>
                    <span class="ubuyee-drawer-link-title">Compare Hardware</span>
                </a>

                <a href="<?= url('/about') ?>" class="ubuyee-drawer-link<?= $isAbout ? ' active' : '' ?>" onclick="window.MobileNav.close()">
                    <span class="ubuyee-drawer-link-icon icon-about">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                    </span>
                    <span class="ubuyee-drawer-link-title">About Ubuyee</span>
                </a>

                <a href="<?= url('/contact') ?>" class="ubuyee-drawer-link<?= $isContact ? ' active' : '' ?>" onclick="window.MobileNav.close()">
                    <span class="ubuyee-drawer-link-icon icon-contact">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                    </span>
                    <span class="ubuyee-drawer-link-title">Help &amp; Contact</span>
                </a>
            </nav>
        </div>

        <!-- 24/7 Support Card -->
        <div class="ubuyee-drawer-help-card">
            <div class="ubuyee-drawer-help-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            </div>
            <div class="ubuyee-drawer-help-text">
                <span class="ubuyee-drawer-help-title">24/7 Dedicated Support</span>
                <span class="ubuyee-drawer-help-sub">Expert assistance for all devices</span>
            </div>
        </div>

    </div>

    <!-- 3. Drawer Bottom Action Footer -->
    <div class="ubuyee-drawer-bottom-bar">
        <?php if ($customerId): ?>
            <a href="<?= url('/account') ?>" class="ubuyee-drawer-bottom-btn btn-account" onclick="window.MobileNav.close()">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                <span>My Dashboard</span>
            </a>
            <a href="<?= url('/logout') ?>" class="ubuyee-drawer-bottom-btn btn-logout" onclick="window.MobileNav.close()" title="Sign Out">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                <span>Sign Out</span>
            </a>
        <?php else: ?>
            <div class="ubuyee-drawer-trust-badge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                <span>100% Genuine Tech &bull; Official Warranty</span>
            </div>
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
        .ubuyee-header-container {
            height: 62px;
            gap: 12px;
        }
        .ubuyee-header-logo-img {
            height: 38px;
            max-height: 40px;
        }
        .ubuyee-right-action-group {
            gap: 2px !important;
        }
        .ubuyee-action-btn {
            width: 34px !important;
            height: 34px !important;
        }
    }

    /* ============================================================
       Modern Premium Mobile Hamburger Toggle & Navigation Drawer
       ============================================================ */
    .ubuyee-hamburger-btn {
        width: 38px !important;
        height: 38px !important;
        border-radius: 10px !important;
        background: #FFFFFF !important;
        border: 1px solid #E2E8F0 !important;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04) !important;
        display: none;
        align-items: center !important;
        justify-content: center !important;
        cursor: pointer !important;
        padding: 0 !important;
        color: #0F172A !important;
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
        flex-shrink: 0 !important;
        outline: none !important;
    }
    @media (max-width: 768px) {
        .ubuyee-hamburger-btn.show-mobile {
            display: inline-flex !important;
        }
    }
    .ubuyee-hamburger-btn:hover {
        background: #F8FAFC !important;
        border-color: #CBD5E1 !important;
        transform: translateY(-1px);
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.06) !important;
    }
    .ubuyee-hamburger-btn:active {
        transform: scale(0.96) !important;
    }
    [data-theme="dark"] .ubuyee-hamburger-btn {
        background: #1E293B !important;
        border-color: #334155 !important;
        color: #F8FAFC !important;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2) !important;
    }
    [data-theme="dark"] .ubuyee-hamburger-btn:hover {
        background: #334155 !important;
        border-color: #475569 !important;
    }
    .ubuyee-hamburger-icon {
        width: 18px;
        height: 13px;
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        pointer-events: none;
    }
    .ubuyee-hamburger-icon .bar {
        height: 2px;
        background: currentColor;
        border-radius: 99px;
        transition: transform 0.24s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.2s ease, width 0.2s ease;
        transform-origin: center;
    }
    .ubuyee-hamburger-icon .bar-1 { width: 18px; }
    .ubuyee-hamburger-icon .bar-2 { width: 13px; }
    .ubuyee-hamburger-btn:hover .ubuyee-hamburger-icon .bar-2 { width: 18px; }
    .ubuyee-hamburger-icon .bar-3 { width: 18px; }
    
    .ubuyee-hamburger-btn.is-active .ubuyee-hamburger-icon .bar-1,
    .ubuyee-hamburger-btn[aria-expanded="true"] .ubuyee-hamburger-icon .bar-1 {
        transform: translateY(5.5px) rotate(45deg);
    }
    .ubuyee-hamburger-btn.is-active .ubuyee-hamburger-icon .bar-2,
    .ubuyee-hamburger-btn[aria-expanded="true"] .ubuyee-hamburger-icon .bar-2 {
        opacity: 0;
        transform: scaleX(0);
    }
    .ubuyee-hamburger-btn.is-active .ubuyee-hamburger-icon .bar-3,
    .ubuyee-hamburger-btn[aria-expanded="true"] .ubuyee-hamburger-icon .bar-3 {
        transform: translateY(-5.5px) rotate(-45deg);
        width: 18px;
    }

    /* Mobile Drawer Overlay */
    .ubuyee-mobile-drawer-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.48);
        z-index: 998;
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        transition: opacity 0.25s ease;
    }
    /* Mobile Drawer Aside */
    .ubuyee-mobile-drawer {
        position: fixed;
        top: 0;
        left: 0;
        bottom: 0;
        width: min(86vw, 340px);
        max-width: 100vw;
        background: #FFFFFF;
        border-right: 1px solid #E2E8F0;
        z-index: 999;
        transform: translateX(-100%);
        transition: transform 0.32s cubic-bezier(0.16, 1, 0.3, 1);
        display: flex;
        flex-direction: column;
        box-shadow: 0 24px 48px -8px rgba(15, 23, 42, 0.22);
    }
    [data-theme="dark"] .ubuyee-mobile-drawer {
        background: #0F172A;
        border-color: #334155;
        box-shadow: 0 24px 48px -8px rgba(0, 0, 0, 0.6);
    }
    .ubuyee-drawer-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 18px;
        border-bottom: 1px solid #EEF2F6;
        flex-shrink: 0;
    }
    [data-theme="dark"] .ubuyee-drawer-header {
        border-color: #1E293B;
    }
    .ubuyee-drawer-logo-wrap {
        display: inline-flex;
        align-items: center;
        text-decoration: none;
    }
    .ubuyee-drawer-logo-img {
        height: 36px;
        max-height: 40px;
        width: auto;
        max-width: 150px;
        object-fit: contain;
    }
    .ubuyee-drawer-logo-fallback {
        font-size: 20px;
        font-weight: 800;
        color: #0F172A;
        font-family: var(--font-display, inherit);
    }
    .ubuyee-drawer-logo-fallback span {
        color: #FF6A00;
    }
    [data-theme="dark"] .ubuyee-drawer-logo-fallback {
        color: #F8FAFC;
    }
    .ubuyee-drawer-close-btn {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #F1F5F9;
        border: 1px solid #E2E8F0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #475569;
        cursor: pointer;
        transition: all 0.2s ease;
        padding: 0;
    }
    .ubuyee-drawer-close-btn:hover {
        background: #E2E8F0;
        color: #0F172A;
        transform: rotate(90deg);
    }
    [data-theme="dark"] .ubuyee-drawer-close-btn {
        background: #1E293B;
        border-color: #334155;
        color: #94A3B8;
    }
    [data-theme="dark"] .ubuyee-drawer-close-btn:hover {
        background: #334155;
        color: #F8FAFC;
    }
    .ubuyee-drawer-body {
        flex: 1;
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
        padding: 16px 18px 20px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    /* User / Auth Card */
    .ubuyee-drawer-user-card {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 14px;
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-radius: 14px;
    }
    [data-theme="dark"] .ubuyee-drawer-user-card {
        background: #1E293B;
        border-color: #334155;
    }
    .ubuyee-drawer-avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: linear-gradient(135deg, #FF6A00, #EA580C);
        color: #FFFFFF;
        font-weight: 700;
        font-size: 13.5px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        flex-shrink: 0;
    }
    .ubuyee-drawer-avatar-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .ubuyee-drawer-user-meta {
        display: flex;
        flex-direction: column;
        line-height: 1.25;
        min-width: 0;
        flex: 1;
    }
    .ubuyee-drawer-user-greeting {
        font-size: 11px;
        color: #64748B;
    }
    .ubuyee-drawer-user-name {
        font-size: 13.5px;
        font-weight: 700;
        color: #0F172A;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    [data-theme="dark"] .ubuyee-drawer-user-name {
        color: #F8FAFC;
    }
    .ubuyee-drawer-user-arrow {
        color: #94A3B8;
        padding: 4px;
        display: flex;
        align-items: center;
        transition: transform 0.15s ease;
    }
    .ubuyee-drawer-user-card:hover .ubuyee-drawer-user-arrow {
        transform: translateX(2px);
        color: #FF6A00;
    }

    .ubuyee-drawer-auth-card {
        padding: 12px 14px;
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-radius: 14px;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    [data-theme="dark"] .ubuyee-drawer-auth-card {
        background: #1E293B;
        border-color: #334155;
    }
    .ubuyee-drawer-auth-text strong {
        font-size: 13px;
        color: #0F172A;
        display: block;
        line-height: 1.2;
    }
    [data-theme="dark"] .ubuyee-drawer-auth-text strong {
        color: #F8FAFC;
    }
    .ubuyee-drawer-auth-text span {
        font-size: 11px;
        color: #64748B;
        line-height: 1.3;
        display: block;
        margin-top: 2px;
    }
    [data-theme="dark"] .ubuyee-drawer-auth-text span {
        color: #94A3B8;
    }
    .ubuyee-drawer-auth-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }
    .ubuyee-drawer-btn-signin {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 7px 12px;
        border-radius: 99px;
        background: #FF6A00;
        color: #FFFFFF !important;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 2px 8px rgba(255, 106, 0, 0.25);
        transition: all 0.18s ease;
    }
    .ubuyee-drawer-btn-signin:hover {
        background: #EA580C;
    }
    .ubuyee-drawer-btn-signup {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 7px 12px;
        border-radius: 99px;
        background: #FFFFFF;
        border: 1px solid #CBD5E1;
        color: #0F172A !important;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.18s ease;
    }
    .ubuyee-drawer-btn-signup:hover {
        background: #F1F5F9;
        border-color: #94A3B8;
    }
    [data-theme="dark"] .ubuyee-drawer-btn-signup {
        background: #0F172A;
        border-color: #334155;
        color: #F8FAFC !important;
    }

    /* Drawer Search */
    .ubuyee-drawer-search-wrap {
        position: relative;
    }
    .ubuyee-drawer-search-box {
        background: #F1F5F9;
        border: 1px solid #E2E8F0;
        border-radius: 99px;
        display: flex;
        align-items: center;
        padding: 2px 12px;
        transition: all 0.2s ease;
    }
    .ubuyee-drawer-search-box:focus-within {
        background: #FFFFFF;
        border-color: #FF6A00;
        box-shadow: 0 0 0 3px rgba(255, 106, 0, 0.12);
    }
    [data-theme="dark"] .ubuyee-drawer-search-box {
        background: #1E293B;
        border-color: #334155;
    }
    .ubuyee-drawer-search-input {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        font-size: 12.5px !important;
        padding: 7px 6px 7px 4px !important;
        color: #0F172A !important;
        width: 100% !important;
    }
    [data-theme="dark"] .ubuyee-drawer-search-input {
        color: #F8FAFC !important;
    }
    .ubuyee-drawer-search-suggestions {
        position: static;
        margin-top: 6px;
        max-height: 240px;
        border-radius: 12px;
        overflow-y: auto;
    }

    /* Navigation Groups */
    .ubuyee-drawer-nav-section {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
    .ubuyee-drawer-nav-label {
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.08em;
        color: #94A3B8;
        padding: 0 6px;
        margin-bottom: 1px;
    }
    .ubuyee-drawer-nav-items {
        display: flex;
        flex-direction: column;
        gap: 3px;
    }
    .ubuyee-drawer-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8.5px 10px;
        border-radius: 10px;
        color: #334155;
        text-decoration: none;
        font-size: 13.5px;
        font-weight: 600;
        transition: all 0.15s ease;
    }
    .ubuyee-drawer-link:hover {
        background: #F1F5F9;
        color: #0F172A;
    }
    [data-theme="dark"] .ubuyee-drawer-link {
        color: #CBD5E1;
    }
    [data-theme="dark"] .ubuyee-drawer-link:hover {
        background: #1E293B;
        color: #F8FAFC;
    }
    .ubuyee-drawer-link.active {
        background: rgba(255, 106, 0, 0.09);
        color: #FF6A00;
        font-weight: 700;
    }
    .ubuyee-drawer-link-icon {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        color: #475569;
        flex-shrink: 0;
        transition: all 0.15s ease;
    }
    [data-theme="dark"] .ubuyee-drawer-link-icon {
        background: #1E293B;
        border-color: #334155;
        color: #94A3B8;
    }
    .ubuyee-drawer-link:hover .ubuyee-drawer-link-icon {
        background: #FFFFFF;
        color: #FF6A00;
        border-color: rgba(255, 106, 0, 0.4);
    }
    .ubuyee-drawer-link.active .ubuyee-drawer-link-icon {
        background: #FF6A00;
        color: #FFFFFF;
        border-color: #FF6A00;
    }
    .ubuyee-drawer-link-title {
        flex: 1;
    }
    .ubuyee-drawer-link-pill {
        font-size: 10px;
        font-weight: 700;
        background: #FF6A00;
        color: #FFFFFF;
        padding: 2px 7px;
        border-radius: 99px;
    }
    .ubuyee-drawer-badge-pill {
        font-size: 10px;
        font-weight: 600;
        background: #F1F5F9;
        color: #64748B;
        padding: 2px 7px;
        border-radius: 99px;
    }
    [data-theme="dark"] .ubuyee-drawer-badge-pill {
        background: #1E293B;
        color: #94A3B8;
    }
    .ubuyee-drawer-fire-badge {
        font-size: 10px;
        font-weight: 700;
        background: linear-gradient(135deg, #FF6A00, #EF4444);
        color: #FFFFFF;
        padding: 2px 8px;
        border-radius: 99px;
        box-shadow: 0 2px 6px rgba(239, 68, 68, 0.25);
    }
    .ubuyee-drawer-count-badge {
        font-size: 10.5px;
        font-weight: 700;
        background: #EF4444;
        color: #FFFFFF;
        min-width: 18px;
        height: 18px;
        padding: 0 5px;
        border-radius: 99px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    /* Categories Grid inside Drawer */
    .ubuyee-drawer-categories-grid {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ubuyee-drawer-cat-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 10px;
        border-radius: 12px;
        background: #F8FAFC;
        border: 1px solid #EEF2F6;
        text-decoration: none;
        transition: all 0.18s ease;
    }
    .ubuyee-drawer-cat-item:hover {
        background: #FFFFFF;
        border-color: #CBD5E1;
        transform: translateX(3px);
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.04);
    }
    [data-theme="dark"] .ubuyee-drawer-cat-item {
        background: #1E293B;
        border-color: #334155;
    }
    [data-theme="dark"] .ubuyee-drawer-cat-item:hover {
        background: #243248;
        border-color: #475569;
    }
    .ubuyee-drawer-cat-icon-box {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        color: #0F172A;
    }
    [data-theme="dark"] .ubuyee-drawer-cat-icon-box {
        background: #0F172A;
        border-color: #334155;
        color: #F8FAFC;
    }
    .cat-phone { color: #2563EB; }
    .cat-laptop { color: #7C3AED; }
    .cat-audio { color: #EA580C; }
    .ubuyee-drawer-cat-info {
        display: flex;
        flex-direction: column;
        line-height: 1.25;
        flex: 1;
        min-width: 0;
    }
    .ubuyee-drawer-cat-title {
        font-size: 12.5px;
        font-weight: 700;
        color: #0F172A;
    }
    [data-theme="dark"] .ubuyee-drawer-cat-title {
        color: #F8FAFC;
    }
    .ubuyee-drawer-cat-sub {
        font-size: 10.5px;
        color: #64748B;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .ubuyee-drawer-chevron {
        color: #94A3B8;
        flex-shrink: 0;
    }

    /* Help Card */
    .ubuyee-drawer-help-card {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px 12px;
        background: #FFF7ED;
        border: 1px solid #FFEDD5;
        border-radius: 12px;
        margin-top: 2px;
    }
    [data-theme="dark"] .ubuyee-drawer-help-card {
        background: rgba(255, 106, 0, 0.08);
        border-color: rgba(255, 106, 0, 0.2);
    }
    .ubuyee-drawer-help-icon {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: #FF6A00;
        color: #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .ubuyee-drawer-help-text {
        display: flex;
        flex-direction: column;
        line-height: 1.25;
    }
    .ubuyee-drawer-help-title {
        font-size: 11.5px;
        font-weight: 700;
        color: #C2410C;
    }
    [data-theme="dark"] .ubuyee-drawer-help-title {
        color: #FB923C;
    }
    .ubuyee-drawer-help-sub {
        font-size: 10px;
        color: #9A3412;
    }
    [data-theme="dark"] .ubuyee-drawer-help-sub {
        color: #FDBA74;
    }

    /* Bottom Bar */
    .ubuyee-drawer-bottom-bar {
        padding: 12px 18px;
        border-top: 1px solid #EEF2F6;
        display: flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
        background: #FAFAFA;
    }
    [data-theme="dark"] .ubuyee-drawer-bottom-bar {
        background: #0B1120;
        border-color: #1E293B;
    }
    .ubuyee-drawer-bottom-btn {
        flex: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 8px 12px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.15s ease;
    }
    .ubuyee-drawer-bottom-btn.btn-account {
        background: #0F172A;
        color: #FFFFFF !important;
    }
    [data-theme="dark"] .ubuyee-drawer-bottom-btn.btn-account {
        background: #FF6A00;
    }
    .ubuyee-drawer-bottom-btn.btn-logout {
        background: #FFFFFF;
        border: 1px solid #CBD5E1;
        color: #EF4444 !important;
        flex: 0 0 auto;
        padding: 8px 12px;
    }
    [data-theme="dark"] .ubuyee-drawer-bottom-btn.btn-logout {
        background: #1E293B;
        border-color: #334155;
    }
    .ubuyee-drawer-trust-badge {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        width: 100%;
        font-size: 11px;
        font-weight: 600;
        color: #64748B;
    }
    .ubuyee-drawer-trust-badge svg {
        color: #10B981;
    }
    [data-theme="dark"] .ubuyee-drawer-trust-badge {
        color: #94A3B8;
    }

    /* Ubuyee Custom Header Styles */
    .ubuyee-site-header {
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-bottom: 1px solid #EEF2F6;
        position: sticky;
        top: 0;
        z-index: 100;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    }
    .ubuyee-header-container {
        display: flex;
        align-items: center;
        justify-content: space-between;
        height: 72px;
        gap: 22px;
    }
    .ubuyee-header-logo-link {
        display: flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        flex-shrink: 0;
        height: 100%;
    }
    .ubuyee-header-logo-img {
        height: 50px;
        max-height: 52px;
        width: auto;
        max-width: 220px;
        object-fit: contain;
        display: block;
        vertical-align: middle;
        transform: translateY(-2px);
    }
    .ubuyee-header-logo-fallback {
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -0.03em;
        color: var(--text-primary);
        font-family: var(--font-display);
        display: flex;
        align-items: center;
    }
    .ubuyee-header-logo-fallback span {
        color: #FF6A00;
    }

    /* Desktop Navigation */
    .ubuyee-desktop-nav {
        display: flex;
        gap: 26px;
        align-items: center;
        white-space: nowrap;
    }
    .ubuyee-nav-link {
        position: relative;
        font-size: 14.5px;
        font-weight: 500;
        color: #334155;
        text-decoration: none;
        padding: 6px 0;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: color 0.18s ease;
        background: none;
        border: none;
        cursor: pointer;
        font-family: inherit;
        line-height: 1.2;
    }
    .ubuyee-nav-link:hover {
        color: #FF6A00;
    }
    .ubuyee-nav-link.active {
        color: #0F172A;
        font-weight: 700;
    }
    .ubuyee-nav-link.active::after {
        content: '';
        position: absolute;
        bottom: -6px;
        left: 0;
        right: 0;
        height: 3px;
        background: #FF6A00;
        border-radius: 99px;
    }

    /* Categories Dropdown */
    .ubuyee-dropdown-wrap {
        position: relative;
        display: inline-flex;
        align-items: center;
    }
    .cat-caret-icon {
        transition: transform 0.22s ease;
        color: #64748B;
    }
    .ubuyee-dropdown-wrap.open .cat-caret-icon {
        transform: rotate(180deg);
        color: #FF6A00;
    }
    .ubuyee-cat-dropdown {
        position: absolute;
        top: calc(100% + 14px);
        left: 50%;
        transform: translateX(-50%);
        width: 270px;
        background: #FFFFFF;
        border-radius: 16px;
        border: 1px solid rgba(226, 232, 240, 0.95);
        box-shadow: 0 16px 36px -6px rgba(15, 23, 42, 0.12), 0 6px 14px -3px rgba(15, 23, 42, 0.05);
        padding: 8px;
        z-index: 105;
        animation: ubuyeePopIn 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    }
    @keyframes ubuyeePopIn {
        from {
            opacity: 0;
            transform: translateX(-50%) translateY(8px) scale(0.97);
        }
        to {
            opacity: 1;
            transform: translateX(-50%) translateY(0) scale(1);
        }
    }
    .ubuyee-cat-menu {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .ubuyee-cat-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 9px 12px;
        border-radius: 12px;
        text-decoration: none;
        transition: all 0.16s ease;
    }
    .ubuyee-cat-item:hover {
        background: #F8FAFC;
        transform: translateX(2px);
    }
    .ubuyee-cat-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: transform 0.18s ease;
    }
    .ubuyee-cat-item:hover .ubuyee-cat-icon {
        transform: scale(1.06);
    }
    .icon-mobile {
        background: rgba(255, 106, 0, 0.1);
        color: #FF6A00;
    }
    .icon-laptop {
        background: rgba(37, 99, 235, 0.1);
        color: #2563EB;
    }
    .icon-accessories {
        background: rgba(16, 185, 129, 0.1);
        color: #10B981;
    }
    .ubuyee-cat-text {
        display: flex;
        flex-direction: column;
        flex: 1;
    }
    .ubuyee-cat-title {
        font-size: 14px;
        font-weight: 600;
        color: #0F172A;
        line-height: 1.25;
        transition: color 0.16s ease;
    }
    .ubuyee-cat-item:hover .ubuyee-cat-title {
        color: #FF6A00;
    }
    .ubuyee-cat-subtitle {
        font-size: 11.5px;
        color: #64748B;
        line-height: 1.2;
    }
    .ubuyee-cat-chevron {
        color: #CBD5E1;
        transition: all 0.18s ease;
        opacity: 0;
        transform: translateX(-3px);
    }
    .ubuyee-cat-item:hover .ubuyee-cat-chevron {
        opacity: 1;
        transform: translateX(0);
        color: #FF6A00;
    }

    /* Pill Search Bar */
    .ubuyee-search-wrap {
        flex: 0 0 280px;
        width: 280px;
        max-width: 300px;
        margin-left: auto;
        position: relative;
    }
    .ubuyee-search-pill-box {
        border-radius: 9999px !important;
        overflow: hidden;
        position: relative;
        width: 100%;
    }
    .ubuyee-search-pill-input,
    .ubuyee-search-input {
        height: 38px !important;
        font-size: 13px !important;
        border-radius: 9999px !important;
        background: #F8FAFC !important;
        border: 1px solid #E2E8F0 !important;
        padding-left: 36px !important;
        padding-right: 14px !important;
        transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
        color: #1E293B !important;
        width: 100% !important;
        box-sizing: border-box !important;
    }
    .ubuyee-search-pill-input::placeholder,
    .ubuyee-search-input::placeholder {
        color: #94A3B8;
        font-size: 13px;
    }
    .ubuyee-search-pill-input:focus,
    .ubuyee-search-input:focus {
        background: #FFFFFF !important;
        border-color: #FF6A00 !important;
        box-shadow: 0 0 0 3px rgba(255, 106, 0, 0.12) !important;
        outline: none !important;
    }
    .ubuyee-search-icon-span {
        left: 12px;
        color: #64748B;
        position: absolute;
        display: flex;
        align-items: center;
        pointer-events: none;
    }

    /* Right Action Icons */
    .ubuyee-right-action-group {
        display: flex;
        align-items: center;
        gap: 14px;
        flex-shrink: 0;
    }
    .ubuyee-action-btn {
        position: relative;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #334155;
        background: transparent;
        border: none;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.18s ease;
        padding: 0;
    }
    .ubuyee-action-btn:hover {
        color: #FF6A00;
        background: #F8FAFC;
    }
    .ubuyee-cart-badge-circle {
        position: absolute;
        top: -2px;
        right: -3px;
        min-width: 18px;
        height: 18px;
        border-radius: 9999px;
        background: #FF6A00;
        color: #FFFFFF;
        font-size: 11px;
        font-weight: 700;
        line-height: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0 4px;
        box-shadow: 0 2px 4px rgba(255, 106, 0, 0.35);
    }
    .ubuyee-wishlist-badge-circle {
        position: absolute;
        top: -2px;
        right: -3px;
        min-width: 16px;
        height: 16px;
        border-radius: 9999px;
        background: #EF4444;
        color: #FFFFFF;
        font-size: 10px;
        font-weight: 700;
        line-height: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0 3px;
    }
    .avatar-online-dot-mini {
        position: absolute;
        bottom: 5px;
        right: 5px;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #10B981;
        border: 2px solid #FFFFFF;
    }
    .notif-all-btn {
        font-size: 12px;
        font-weight: 700;
        color: #EA580C;
        background: #FFF7ED;
        border: 1px solid #FFEDD5;
        padding: 3.5px 10px;
        border-radius: 6px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: all 0.15s ease;
    }
    .notif-all-btn:hover {
        background: #EA580C;
        color: #FFFFFF !important;
        border-color: #EA580C;
    }
</style>

<script>
    window.UbuyeeCategories = {
        toggle: function(e) {
            if (e) {
                e.preventDefault();
                e.stopPropagation();
            }
            var dropdown = document.getElementById('header-cat-dropdown');
            var wrap = document.getElementById('header-cat-wrap');
            var btn = document.getElementById('header-cat-btn');
            if (!dropdown || !wrap) return;

            var isCurrentlyOpen = dropdown.style.display === 'block';

            // Close other popovers if open
            document.querySelectorAll('.header-dropdown-popover').forEach(function(pop) {
                if (pop !== dropdown) pop.style.display = 'none';
            });
            document.querySelectorAll('.ubuyee-dropdown-wrap').forEach(function(w) {
                if (w !== wrap) w.classList.remove('open');
            });

            if (isCurrentlyOpen) {
                dropdown.style.display = 'none';
                wrap.classList.remove('open');
                if (btn) btn.setAttribute('aria-expanded', 'false');
            } else {
                dropdown.style.display = 'block';
                wrap.classList.add('open');
                if (btn) btn.setAttribute('aria-expanded', 'true');
            }
        },
        close: function() {
            var dropdown = document.getElementById('header-cat-dropdown');
            var wrap = document.getElementById('header-cat-wrap');
            var btn = document.getElementById('header-cat-btn');
            if (dropdown) dropdown.style.display = 'none';
            if (wrap) wrap.classList.remove('open');
            if (btn) btn.setAttribute('aria-expanded', 'false');
        }
    };

    // Close on outside click
    document.addEventListener('click', function(e) {
        var wrap = document.getElementById('header-cat-wrap');
        if (wrap && !wrap.contains(e.target)) {
            window.UbuyeeCategories.close();
        }
    });

    // Close on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            window.UbuyeeCategories.close();
            if (window.TechHeaderDropdown) window.TechHeaderDropdown.closeAll();
        }
    });

    // Customer Header Dropdowns System & Dynamic Notifications
    window.TechHeaderDropdown = {
        latestId: <?= !empty($headerRecentNotifs) ? (int)$headerRecentNotifs[0]['id'] : 0 ?>,
        isOpen: false,
        init: function() {
            var notifBtn = document.getElementById('header-notif-btn');
            var badge = notifBtn ? notifBtn.querySelector('.header-notif-badge') : null;
            var seenId = parseInt(localStorage.getItem('user_notif_seen_id') || '0', 10);
            if (badge && this.latestId > 0 && this.latestId <= seenId) {
                badge.style.display = 'none';
            }
        },
        toggle: function(id) {
            var el = document.getElementById(id);
            if (!el) return;
            var isShown = el.style.display === 'block';

            if (isShown) {
                this.close(id);
            } else {
                this.open(id);
            }
        },
        open: function(id) {
            this.closeAll();
            var el = document.getElementById(id);
            if (el) {
                el.style.display = 'block';
                if (id === 'header-notif-dropdown') {
                    this.isOpen = true;
                    this.fetchRecent();
                }
            }
        },
        close: function(id) {
            var el = document.getElementById(id);
            if (el) el.style.display = 'none';
            if (id === 'header-notif-dropdown') {
                this.isOpen = false;
                // dropdown close korar sathe sathe notification count oi icon theke shore jabe
                var notifBtn = document.getElementById('header-notif-btn');
                var badge = notifBtn ? notifBtn.querySelector('.header-notif-badge') : null;
                if (badge) {
                    badge.style.display = 'none';
                }
                if (this.latestId > 0) {
                    localStorage.setItem('user_notif_seen_id', this.latestId);
                }
            }
        },
        closeAll: function() {
            var self = this;
            document.querySelectorAll('.header-dropdown-popover').forEach(function(pop) {
                if (pop.style.display === 'block') {
                    self.close(pop.id);
                }
            });
        },
        fetchRecent: function() {
            var self = this;
            fetch('/account/notifications/recent?limit=3', {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(function(res) {
                if (!res.ok) throw new Error('HTTP ' + res.status);
                return res.json();
            })
            .then(function(data) {
                if (data && data.success) {
                    var list = data.notifications || [];
                    if (list.length > 0) {
                        var maxId = 0;
                        list.forEach(function(item) {
                            if (item.id && item.id > maxId) maxId = item.id;
                        });
                        self.latestId = maxId;
                    }
                    self.render(list);
                }
            })
            .catch(function(err) {});
        },
        getIconSvg: function(type) {
            type = (type || 'system').toLowerCase();
            switch (type) {
                case 'order':
                    return '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>';
                case 'payment':
                    return '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>';
                case 'stock':
                    return '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>';
                case 'review':
                    return '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>';
                default:
                    return '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>';
            }
        },
        render: function(items) {
            var body = document.querySelector('.notif-popover-body');
            if (!body) return;

            if (!items || items.length === 0) {
                body.innerHTML = '<div class="notif-popover-empty">You\'re all caught up!</div>';
                return;
            }

            var self = this;
            var html = '';
            items.slice(0, 3).forEach(function(n) {
                var timeAgo = n.time_ago || 'Just now';
                var link = n.link || '/account/notifications';
                var title = n.title || 'Notification';
                var msg = n.message || '';
                var icon = self.getIconSvg(n.type);

                html += '<a href="' + link + '" class="notif-item">';
                html += '  <div class="notif-item-icon">' + icon + '</div>';
                html += '  <div class="notif-item-content">';
                html += '    <div class="notif-item-title">' + self.escapeHtml(title) + '</div>';
                if (msg) {
                    html += '    <div class="notif-item-msg" style="font-size:11.5px;color:var(--text-muted,#64748B);line-height:1.35;margin-bottom:3px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">' + self.escapeHtml(msg) + '</div>';
                }
                html += '    <div class="notif-item-time">' + self.escapeHtml(timeAgo) + '</div>';
                html += '  </div>';
                html += '</a>';
            });
            body.innerHTML = html;
        },
        escapeHtml: function(str) {
            var div = document.createElement('div');
            div.textContent = str;
            return div.innerHTML;
        }
    };

    TechHeaderDropdown.init();

    // Close header dropdowns on outside click
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.header-dropdown-wrap')) {
            window.TechHeaderDropdown.closeAll();
        }
    });
</script>
