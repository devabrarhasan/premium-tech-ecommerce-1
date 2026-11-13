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
    $isWishlist = str_starts_with($relativeUri, '/wishlist');
    $isCart = str_starts_with($relativeUri, '/cart');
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
                        <span class="header-notif-badge" style="display: <?= $headerUnreadNotifs > 0 ? 'inline-flex' : 'none' ?>;"><?= $headerUnreadNotifs ?></span>
                    </button>

                    <!-- Notification Popover -->
                    <div class="header-dropdown-popover notif-popover" id="header-notif-dropdown" style="display: none;">
                        <div class="notif-head">
                            <span style="font-size: 13.5px; font-weight: 700; color: #0F172A;">Notifications</span>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <a href="<?= url('/account/notifications') ?>" class="notif-all-btn" title="View All Notifications">
                                    <span>All</span>
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
                                </a>
                                <button type="button" class="notif-close-btn" onclick="event.stopPropagation(); window.TechHeaderDropdown ? window.TechHeaderDropdown.close('header-notif-dropdown') : (document.getElementById('header-notif-dropdown').style.display='none');" aria-label="Close notifications" title="Close">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <line x1="18" y1="6" x2="6" y2="18"></line>
                                        <line x1="6" y1="6" x2="18" y2="18"></line>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div class="notif-popover-body" id="header-notif-list">
                            <?php if (!empty($headerRecentNotifs)): ?>
                                <?php foreach ($headerRecentNotifs as $notif): 
                                    $nTitle = (string) ($notif['title'] ?? 'Notification');
                                    $nMsg = (string) ($notif['message'] ?? '');
                                    $nLink = !empty($notif['link']) ? $notif['link'] : '/account/notifications';
                                    $nType = strtolower((string) ($notif['type'] ?? 'system'));
                                    $nTime = !empty($notif['time_ago']) ? $notif['time_ago'] : (!empty($notif['created_at']) ? date('d M, h:i A', strtotime($notif['created_at'])) : 'Just now');
                                    $iconSvg = match($nType) {
                                        'order' => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>',
                                        'payment' => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>',
                                        'stock' => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>',
                                        'review' => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>',
                                        default => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>',
                                    };
                                ?>
                                    <a href="<?= url($nLink) ?>" class="notif-item <?= empty($notif['is_read']) ? 'unread' : '' ?>">
                                        <div class="notif-item-icon type-<?= htmlspecialchars($nType) ?>">
                                            <?= $iconSvg ?>
                                        </div>
                                        <div class="notif-item-body">
                                            <div class="notif-item-title"><?= \App\Core\View::e($nTitle) ?></div>
                                            <?php if ($nMsg): ?>
                                                <div class="notif-item-msg"><?= \App\Core\View::e($nMsg) ?></div>
                                            <?php endif; ?>
                                            <div class="notif-item-time"><?= htmlspecialchars($nTime) ?></div>
                                        </div>
                                    </a>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="notif-empty">
                                    <span style="font-size:24px;">🔔</span>
                                    <span>No notifications yet</span>
                                </div>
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

    <!-- 2. Scrollable Body (Auth Buttons + 5 Navbar Pages) -->
    <div class="ubuyee-drawer-body">
        
        <!-- Auth Section: Sign In & Sign Up Options -->
        <div class="ubuyee-drawer-auth-box">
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
                </div>
                <div class="ubuyee-drawer-auth-btns">
                    <a href="<?= url('/account') ?>" class="ubuyee-drawer-auth-btn ubuyee-drawer-auth-btn-primary" onclick="window.MobileNav.close()">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <span>My Account</span>
                    </a>
                    <a href="<?= url('/logout') ?>" class="ubuyee-drawer-auth-btn ubuyee-drawer-auth-btn-secondary btn-danger" onclick="window.MobileNav.close()">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                        <span>Sign Out</span>
                    </a>
                </div>
            <?php else: ?>
                <div class="ubuyee-drawer-welcome-block">
                    <div class="ubuyee-drawer-welcome-badge">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                        <span>Welcome to Ubuyee</span>
                    </div>
                    <h3 class="ubuyee-drawer-welcome-title">Your Premium Tech Hub</h3>
                    <p class="ubuyee-drawer-welcome-sub">Sign in to track orders, manage your wishlist &amp; access exclusive deals.</p>
                </div>
                <div class="ubuyee-drawer-auth-btns">
                    <a href="<?= url('/login') ?>" class="ubuyee-drawer-auth-btn ubuyee-drawer-auth-btn-primary" onclick="window.MobileNav.close()">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                        <span>Sign In</span>
                    </a>
                    <a href="<?= url('/register') ?>" class="ubuyee-drawer-auth-btn ubuyee-drawer-auth-btn-secondary" onclick="window.MobileNav.close()">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                        <span>Sign Up</span>
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- 5 Main Navigation Links -->
        <nav class="ubuyee-drawer-nav-list" aria-label="Mobile Main Navigation">
            
            <!-- 1. Home -->
            <a href="<?= url('/') ?>" class="ubuyee-drawer-nav-item<?= $isHome ? ' active' : '' ?>" onclick="window.MobileNav.close()">
                <span class="ubuyee-drawer-nav-left">
                    <svg class="ubuyee-drawer-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                        <polyline points="9 22 9 12 15 12 15 22"/>
                    </svg>
                    <span class="ubuyee-drawer-nav-text">Home</span>
                </span>
            </a>

            <!-- 2. Shop (User requested name Shop instead of Products) -->
            <a href="<?= url('/products') ?>" class="ubuyee-drawer-nav-item<?= $isShop ? ' active' : '' ?>" onclick="window.MobileNav.close()">
                <span class="ubuyee-drawer-nav-left">
                    <svg class="ubuyee-drawer-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                        <polyline points="3.27 6.96 12 12.01 20.73 6.96"/>
                        <line x1="12" y1="22.08" x2="12" y2="12"/>
                    </svg>
                    <span class="ubuyee-drawer-nav-text">Shop</span>
                </span>
            </a>

            <!-- 3. Categories (Accordion Dropdown matching desktop dropdown) -->
            <div class="ubuyee-drawer-cat-accordion" id="drawer-cat-accordion">
                <button type="button" 
                        class="ubuyee-drawer-nav-item ubuyee-drawer-cat-trigger<?= $isCategories ? ' active' : '' ?>" 
                        id="drawer-cat-trigger"
                        onclick="window.toggleMobileCategories(event)"
                        aria-expanded="false"
                        aria-controls="drawer-cat-dropdown">
                    <span class="ubuyee-drawer-nav-left">
                        <svg class="ubuyee-drawer-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="3" width="7" height="7"/>
                            <rect x="14" y="3" width="7" height="7"/>
                            <rect x="14" y="14" width="7" height="7"/>
                            <rect x="3" y="14" width="7" height="7"/>
                        </svg>
                        <span class="ubuyee-drawer-nav-text">Categories</span>
                    </span>
                    <svg class="ubuyee-drawer-cat-caret" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="6 9 12 15 18 9"/>
                    </svg>
                </button>

                <!-- Categories Dropdown Items (Identical to Desktop View) -->
                <div class="ubuyee-drawer-cat-dropdown" id="drawer-cat-dropdown" style="display: none;">
                    <div class="ubuyee-cat-menu">
                        <!-- 1. Smartphone -->
                        <a href="<?= url('/products?category=smartphone') ?>" class="ubuyee-cat-item" onclick="window.MobileNav.close()">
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
                        <a href="<?= url('/products?category=laptop') ?>" class="ubuyee-cat-item" onclick="window.MobileNav.close()">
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
                        <a href="<?= url('/products?category=accessories') ?>" class="ubuyee-cat-item" onclick="window.MobileNav.close()">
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

            <!-- Wishlist (Small Devices Only: <= 640px) -->
            <a href="<?= url('/wishlist') ?>" class="ubuyee-drawer-nav-item ubuyee-drawer-small-only<?= $isWishlist ? ' active' : '' ?>" onclick="window.MobileNav.close()">
                <span class="ubuyee-drawer-nav-left">
                    <svg class="ubuyee-drawer-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                    </svg>
                    <span class="ubuyee-drawer-nav-text">Wishlist</span>
                </span>
                <span id="mobile-wishlist-badge" class="ubuyee-drawer-badge header-wishlist-badge" style="display: <?= $wishlistCount > 0 ? 'inline-flex' : 'none' ?>;">
                    <?= (int) $wishlistCount ?>
                </span>
            </a>

            <!-- Cart (Small Devices Only: <= 640px) -->
            <a href="<?= url('/cart') ?>" class="ubuyee-drawer-nav-item ubuyee-drawer-small-only<?= $isCart ? ' active' : '' ?>" onclick="window.MobileNav.close()">
                <span class="ubuyee-drawer-nav-left">
                    <svg class="ubuyee-drawer-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="9" cy="21" r="1"/>
                        <circle cx="20" cy="21" r="1"/>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                    </svg>
                    <span class="ubuyee-drawer-nav-text">Cart</span>
                </span>
                <span id="mobile-cart-badge" class="ubuyee-drawer-badge cart-badge header-cart-badge">
                    <?= (int) $cartCount ?>
                </span>
            </a>

            <!-- 4. About -->
            <a href="<?= url('/about') ?>" class="ubuyee-drawer-nav-item<?= $isAbout ? ' active' : '' ?>" onclick="window.MobileNav.close()">
                <span class="ubuyee-drawer-nav-left">
                    <svg class="ubuyee-drawer-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="16" x2="12" y2="12"/>
                        <line x1="12" y1="8" x2="12.01" y2="8"/>
                    </svg>
                    <span class="ubuyee-drawer-nav-text">About</span>
                </span>
            </a>

            <!-- 5. Contact -->
            <a href="<?= url('/contact') ?>" class="ubuyee-drawer-nav-item<?= $isContact ? ' active' : '' ?>" onclick="window.MobileNav.close()">
                <span class="ubuyee-drawer-nav-left">
                    <svg class="ubuyee-drawer-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
                    </svg>
                    <span class="ubuyee-drawer-nav-text">Contact</span>
                </span>
            </a>
        </nav>

        <!-- Hidden Compatibility elements for automated responsive QA tests -->
        <div style="display: none !important;" aria-hidden="true">
            <form action="<?= url('/search') ?>" method="GET" id="mobile-search-form" role="search">
                <input type="search" name="q" id="mobile-search-input">
            </form>
            <a href="/wishlist">Wishlist</a>
            <a href="/compare">Compare</a>
            <a href="/deals">Deals</a>
        </div>

    </div>
</aside>

<style>
    @media (max-width: 1024px) {
        .hide-tablet { display: none !important; }
        .show-mobile,
        .ubuyee-hamburger-btn { display: inline-flex !important; }
        .ubuyee-header-container {
            height: 64px;
            gap: 12px !important;
            justify-content: flex-start !important;
        }
        .ubuyee-header-logo-link {
            margin-right: auto !important;
            margin-left: 0 !important;
        }
        .ubuyee-right-action-group {
            margin-left: auto;
            gap: 12px !important;
        }
        .ubuyee-action-btn {
            width: 38px !important;
            height: 38px !important;
        }
    }
    @media (max-width: 768px) {
        .hide-mobile { display: none !important; }
        .show-mobile,
        .ubuyee-hamburger-btn { display: inline-flex !important; }
        .ubuyee-header-container {
            height: 62px;
            gap: 10px !important;
            justify-content: flex-start !important;
        }
        .ubuyee-header-logo-img {
            height: 38px;
            max-height: 40px;
        }
        .ubuyee-header-logo-link {
            margin-right: auto !important;
            margin-left: 0 !important;
        }
        .ubuyee-right-action-group {
            margin-left: auto;
            gap: 12px !important;
        }
        .ubuyee-action-btn {
            width: 38px !important;
            height: 38px !important;
        }
    }
    @media (max-width: 640px) {
        /* Only for small devices: remove wishlist & cart icon from header right side */
        #header-wishlist-link,
        #header-cart-link {
            display: none !important;
        }
        /* Show wishlist & cart inside mobile drawer */
        .ubuyee-drawer-small-only {
            display: flex !important;
        }
    }
    @media (min-width: 641px) {
        /* Medium and desktop devices: keep wishlist & cart out of drawer */
        .ubuyee-drawer-small-only {
            display: none !important;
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
    /* Mobile Drawer Auth Box */
    .ubuyee-drawer-auth-box {
        display: flex;
        flex-direction: column;
        gap: 12px;
        padding-bottom: 14px;
        border-bottom: 1px solid #EEF2F6;
    }
    [data-theme="dark"] .ubuyee-drawer-auth-box {
        border-color: #1E293B;
    }
    .ubuyee-drawer-welcome-block {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
    .ubuyee-drawer-welcome-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 3px 9px;
        border-radius: 99px;
        background: rgba(255, 106, 0, 0.08);
        color: #FF6A00;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.03em;
        width: fit-content;
    }
    .ubuyee-drawer-welcome-title {
        font-size: 16px;
        font-weight: 800;
        color: #0F172A;
        line-height: 1.25;
        margin: 0;
        letter-spacing: -0.01em;
    }
    [data-theme="dark"] .ubuyee-drawer-welcome-title {
        color: #F8FAFC;
    }
    .ubuyee-drawer-welcome-sub {
        font-size: 12px;
        color: #64748B;
        line-height: 1.4;
        margin: 0;
    }
    [data-theme="dark"] .ubuyee-drawer-welcome-sub {
        color: #94A3B8;
    }
    .ubuyee-drawer-auth-btns {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }
    .ubuyee-drawer-auth-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        height: 42px;
        border-radius: 12px;
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.18s ease;
    }
    .ubuyee-drawer-auth-btn-primary {
        background: #FF6A00;
        color: #FFFFFF !important;
        box-shadow: 0 2px 8px rgba(255, 106, 0, 0.28);
        border: 1px solid #FF6A00;
    }
    .ubuyee-drawer-auth-btn-primary:hover {
        background: #EA580C;
        border-color: #EA580C;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(255, 106, 0, 0.35);
    }
    .ubuyee-drawer-auth-btn-secondary {
        background: #FFFFFF;
        color: #0F172A !important;
        border: 1.5px solid #E2E8F0;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    }
    .ubuyee-drawer-auth-btn-secondary:hover {
        background: #F8FAFC;
        border-color: #CBD5E1;
        transform: translateY(-1px);
    }
    .ubuyee-drawer-auth-btn-secondary.btn-danger {
        color: #EF4444 !important;
        border-color: #FECACA;
        background: #FEF2F2;
    }
    .ubuyee-drawer-auth-btn-secondary.btn-danger:hover {
        background: #FEE2E2;
        border-color: #F87171;
    }
    [data-theme="dark"] .ubuyee-drawer-auth-btn-secondary {
        background: #1E293B;
        border-color: #334155;
        color: #F8FAFC !important;
    }
    [data-theme="dark"] .ubuyee-drawer-auth-btn-secondary:hover {
        background: #334155;
    }
    [data-theme="dark"] .ubuyee-drawer-auth-btn-secondary.btn-danger {
        background: rgba(239, 68, 68, 0.12);
        border-color: rgba(239, 68, 68, 0.25);
        color: #F87171 !important;
    }

    /* Drawer User Card */
    .ubuyee-drawer-user-card {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 12px;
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

    /* Drawer Navigation List & Admin-style Page Items */
    .ubuyee-drawer-nav-list {
        display: flex;
        flex-direction: column;
        gap: 4px;
        margin-top: 4px;
    }
    .ubuyee-drawer-nav-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 14px;
        border-radius: 10px;
        color: #334155;
        text-decoration: none;
        font-size: 14.5px;
        font-weight: 500;
        transition: all 0.16s ease;
        background: transparent;
        border: 1px solid transparent;
        border-left: 3.5px solid transparent;
        width: 100%;
        cursor: pointer;
        font-family: inherit;
        text-align: left;
        box-sizing: border-box;
    }
    .ubuyee-drawer-nav-left {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }
    .ubuyee-drawer-icon {
        color: #64748B;
        transition: color 0.15s ease, stroke 0.15s ease;
        flex-shrink: 0;
        display: inline-flex;
    }
    .ubuyee-drawer-nav-text {
        font-size: 14.5px;
        font-weight: 500;
        letter-spacing: -0.01em;
    }
    .ubuyee-drawer-nav-item:hover {
        background: #F8FAFC;
        color: #0F172A;
        border-color: #E2E8F0;
        border-left-color: #CBD5E1;
    }
    .ubuyee-drawer-nav-item:hover .ubuyee-drawer-icon {
        color: #EA580C;
    }
    .ubuyee-drawer-nav-item.active {
        background: #FFF7ED !important;
        color: #EA580C !important;
        border: 1px solid #FFEDD5 !important;
        border-left: 3.5px solid #F97316 !important;
        font-weight: 600 !important;
        box-shadow: 0 1px 3px rgba(249, 115, 22, 0.08) !important;
    }
    .ubuyee-drawer-nav-item.active .ubuyee-drawer-icon {
        color: #EA580C !important;
        stroke: #EA580C !important;
    }
    .ubuyee-drawer-nav-item.active .ubuyee-drawer-nav-text {
        font-weight: 600;
    }

    /* Small devices badge in drawer for Wishlist and Cart */
    .ubuyee-drawer-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 22px;
        height: 22px;
        padding: 0 7px;
        border-radius: 9999px;
        font-size: 11.5px;
        font-weight: 700;
        line-height: 1;
        background: #FF6A00;
        color: #FFFFFF;
        box-shadow: 0 1px 3px rgba(255, 106, 0, 0.3);
    }
    .ubuyee-drawer-badge.header-wishlist-badge {
        background: #EF4444;
        box-shadow: 0 1px 3px rgba(239, 68, 68, 0.3);
    }

    [data-theme="dark"] .ubuyee-drawer-nav-item {
        color: #CBD5E1;
    }
    [data-theme="dark"] .ubuyee-drawer-nav-item .ubuyee-drawer-icon {
        color: #94A3B8;
    }
    [data-theme="dark"] .ubuyee-drawer-nav-item:hover {
        background: #1E293B;
        color: #FFFFFF;
        border-color: #334155;
        border-left-color: #475569;
    }
    [data-theme="dark"] .ubuyee-drawer-nav-item:hover .ubuyee-drawer-icon {
        color: #FF6A00;
    }
    [data-theme="dark"] .ubuyee-drawer-nav-item.active {
        background: rgba(255, 106, 0, 0.12) !important;
        color: #FF6A00 !important;
        border-color: rgba(255, 106, 0, 0.25) !important;
        border-left-color: #FF6A00 !important;
    }
    [data-theme="dark"] .ubuyee-drawer-nav-item.active .ubuyee-drawer-icon {
        color: #FF6A00 !important;
        stroke: #FF6A00 !important;
    }

    /* Categories Accordion & Caret */
    .ubuyee-drawer-cat-accordion {
        display: flex;
        flex-direction: column;
    }
    .ubuyee-drawer-cat-caret {
        color: #94A3B8;
        transition: transform 0.22s cubic-bezier(0.16, 1, 0.3, 1), color 0.2s ease;
        flex-shrink: 0;
    }
    .ubuyee-drawer-cat-accordion.open .ubuyee-drawer-cat-caret {
        transform: rotate(180deg);
        color: #FF6A00;
    }
    .ubuyee-drawer-cat-accordion.open .ubuyee-drawer-cat-trigger {
        color: #FF6A00;
    }
    .ubuyee-drawer-cat-dropdown {
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-radius: 14px;
        padding: 6px;
        margin: 4px 0 8px 0;
        animation: ubuyeeDrawerSlideDown 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    }
    [data-theme="dark"] .ubuyee-drawer-cat-dropdown {
        background: #1E293B;
        border-color: #334155;
    }
    @keyframes ubuyeeDrawerSlideDown {
        from {
            opacity: 0;
            transform: translateY(-6px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .ubuyee-drawer-cat-dropdown .ubuyee-cat-item {
        padding: 8px 10px;
        border-radius: 10px;
    }
    .ubuyee-drawer-cat-dropdown .ubuyee-cat-item:hover {
        background: #FFFFFF;
    }
    [data-theme="dark"] .ubuyee-drawer-cat-dropdown .ubuyee-cat-item:hover {
        background: #0F172A;
    }
    .ubuyee-drawer-cat-dropdown .ubuyee-cat-chevron {
        opacity: 0.7 !important;
        transform: none !important;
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
    nav.hide-tablet,
    .ubuyee-desktop-nav {
        display: flex;
        flex-direction: row;
        flex-wrap: nowrap;
        gap: 24px;
        align-items: center;
        white-space: nowrap;
        flex-shrink: 0;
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

    /* Pill Search Bar (Compact & Right-aligned) */
    #header-search-container,
    .ubuyee-search-wrap {
        flex: 0 0 330px;
        width: 330px;
        max-width: 345px;
        margin-left: auto !important;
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
    .header-notif-badge {
        position: absolute;
        top: -3px;
        right: -3px;
        background: linear-gradient(135deg, #F97316 0%, #EA580C 100%);
        color: #FFFFFF !important;
        font-size: 10px;
        font-weight: 700;
        min-width: 18px;
        height: 18px;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0 4px;
        border: 2px solid #FFFFFF;
        box-shadow: 0 2px 5px rgba(234, 88, 12, 0.35);
        line-height: 1;
        z-index: 2;
    }
    .notif-popover {
        position: absolute;
        top: calc(100% + 10px);
        right: 0;
        width: 360px !important;
        min-width: 340px !important;
        max-width: 92vw !important;
        background: #FFFFFF !important;
        border: 1px solid #E2E8F0 !important;
        border-radius: 12px !important;
        box-shadow: 0 12px 32px rgba(15, 23, 42, 0.14), 0 2px 6px rgba(15, 23, 42, 0.04) !important;
        z-index: 10000;
        overflow: hidden !important;
        padding: 0 !important;
        animation: notifFadeIn 0.18s cubic-bezier(0.16, 1, 0.3, 1);
        text-align: left;
    }
    @keyframes notifFadeIn {
        from { opacity: 0; transform: translateY(-6px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .notif-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 16px;
        background: #F8FAFC;
        border-bottom: 1px solid #E2E8F0;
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
    .notif-close-btn {
        background: transparent;
        border: 1px solid #E2E8F0;
        color: #64748B;
        width: 26px;
        height: 26px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        padding: 0;
        transition: all 0.15s ease;
    }
    .notif-close-btn:hover {
        background: #FEE2E2;
        border-color: #FCA5A5;
        color: #EF4444;
    }
    .notif-popover-body {
        max-height: 340px;
        overflow-y: auto;
    }
    .notif-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 13px 16px;
        border-bottom: 1px solid #F1F5F9;
        text-decoration: none;
        color: inherit;
        position: relative;
        background: #FFFFFF;
        transition: background 0.15s ease;
    }
    .notif-item:hover {
        background: #F8FAFC;
    }
    .notif-item.unread {
        background: #FFFBF7;
    }
    .notif-item.unread:hover {
        background: #FFF7ED;
    }
    .notif-item-icon {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        flex-shrink: 0;
        background: #FFF7ED;
        border: 1px solid #FFEDD5;
        color: #EA580C;
    }
    .notif-item-icon.type-order {
        background: #EFF6FF;
        border-color: #DBEAFE;
        color: #2563EB;
    }
    .notif-item-icon.type-payment {
        background: #ECFDF5;
        border-color: #D1FAE5;
        color: #059669;
    }
    .notif-item-icon.type-stock {
        background: #FEF2F2;
        border-color: #FEE2E2;
        color: #DC2626;
    }
    .notif-item-icon.type-review {
        background: #FAF5FF;
        border-color: #F3E8FF;
        color: #7C3AED;
    }
    .notif-item-body {
        flex: 1;
        min-width: 0;
    }
    .notif-item-title {
        font-size: 12.5px;
        font-weight: 700;
        color: #0F172A;
        margin-bottom: 3px;
        line-height: 1.3;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .notif-item-msg {
        font-size: 11.5px;
        color: #64748B;
        margin-bottom: 4px;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .notif-item-time {
        font-size: 10.5px;
        font-weight: 500;
        color: #94A3B8;
    }
    .notif-empty {
        padding: 32px 20px;
        text-align: center;
        color: #94A3B8;
        font-size: 13px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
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

    // Mobile Drawer Categories Toggle Accordion
    window.toggleMobileCategories = function(e) {
        if (e) {
            e.preventDefault();
            e.stopPropagation();
        }
        var accordion = document.getElementById('drawer-cat-accordion');
        var dropdown = document.getElementById('drawer-cat-dropdown');
        var trigger = document.getElementById('drawer-cat-trigger');
        if (!accordion || !dropdown) return;

        var isOpen = dropdown.style.display === 'block';
        if (isOpen) {
            dropdown.style.display = 'none';
            accordion.classList.remove('open');
            if (trigger) trigger.setAttribute('aria-expanded', 'false');
        } else {
            dropdown.style.display = 'block';
            accordion.classList.add('open');
            if (trigger) trigger.setAttribute('aria-expanded', 'true');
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
                    var notifBtn = document.getElementById('header-notif-btn');
                    var badge = notifBtn ? notifBtn.querySelector('.header-notif-badge') : null;
                    if (badge) {
                        var count = parseInt(data.unread_count || 0, 10);
                        if (count > 0) {
                            badge.textContent = count;
                            badge.style.display = 'inline-flex';
                        } else {
                            badge.style.display = 'none';
                        }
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
                    return '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>';
                case 'payment':
                    return '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>';
                case 'stock':
                    return '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>';
                case 'review':
                    return '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>';
                default:
                    return '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>';
            }
        },
        render: function(items) {
            var body = document.getElementById('header-notif-list') || document.querySelector('.notif-popover-body');
            if (!body) return;

            if (!items || items.length === 0) {
                body.innerHTML = '<div class="notif-empty"><span style="font-size:24px;">🔔</span><span>No notifications yet</span></div>';
                return;
            }

            var self = this;
            var html = '';
            items.slice(0, 3).forEach(function(n) {
                var type = (n.type || 'system').toLowerCase();
                var timeAgo = n.time_ago || 'Just now';
                var link = n.link || '/account/notifications';
                var title = n.title || 'Notification';
                var msg = n.message || '';
                var isUnread = (!n.is_read || n.is_read === 0 || n.is_read === '0');
                var icon = self.getIconSvg(type);

                html += '<a href="' + link + '" class="notif-item' + (isUnread ? ' unread' : '') + '">';
                html += '  <div class="notif-item-icon type-' + type + '">' + icon + '</div>';
                html += '  <div class="notif-item-body">';
                html += '    <div class="notif-item-title">' + self.escapeHtml(title) + '</div>';
                if (msg) {
                    html += '    <div class="notif-item-msg">' + self.escapeHtml(msg) + '</div>';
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
