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
        try {
            $notifRepo = new \App\Repositories\NotificationRepository();
            $headerRecentNotifs = $notifRepo->getRecentForUser(null, 3);
            $headerUnreadNotifs = count(array_filter($headerRecentNotifs, fn($n) => empty($n['is_read'])));
        } catch (\Throwable $e) {}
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
        
        <!-- Mobile Menu Toggle -->
        <button type="button" class="btn-icon btn-ghost show-mobile" id="mobile-nav-toggle" onclick="window.MobileNav.toggle()" aria-label="Open Navigation Menu" aria-expanded="false" aria-controls="mobile-drawer" aria-haspopup="dialog" style="display: none; align-items: center; justify-content: center;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="3" y1="6" x2="21" y2="6"/>
                <line x1="3" y1="12" x2="21" y2="12"/>
                <line x1="3" y1="18" x2="21" y2="18"/>
            </svg>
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
        <nav class="hide-tablet ubuyee-desktop-nav" aria-label="Main Navigation">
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
        <div class="hide-mobile search-container ubuyee-search-wrap" id="header-search-container">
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
                                <?php foreach ($headerRecentNotifs as $notif): 
                                    $nId = (int) ($notif['id'] ?? 0);
                                    $nTitle = (string) ($notif['title'] ?? 'Notification');
                                    $nMsg = (string) ($notif['message'] ?? '');
                                    $nLink = !empty($notif['link']) ? $notif['link'] : '/account/notifications';
                                    $nType = strtolower((string) ($notif['type'] ?? 'system'));
                                    $nRead = !empty($notif['is_read']);
                                    $nTime = !empty($notif['time_ago']) ? $notif['time_ago'] : (!empty($notif['created_at']) ? date('d M, h:i A', strtotime($notif['created_at'])) : 'Just now');
                                    $iconSvg = match($nType) {
                                        'order' => '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>',
                                        'payment' => '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>',
                                        'stock' => '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>',
                                        'review' => '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>',
                                        default => '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>',
                                    };
                                ?>
                                    <a href="<?= url($nLink) ?>" class="notif-item <?= !$nRead ? 'unread' : '' ?>" onclick="TechHeaderDropdown.itemClicked(event, <?= $nId ?>, '<?= url($nLink) ?>')">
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
                                        <?php if (!$nRead): ?>
                                            <span style="width:7px;height:7px;border-radius:50%;background:#EA580C;margin-left:auto;margin-top:4px;flex-shrink:0;"></span>
                                        <?php endif; ?>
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
                <!-- Guest Human Icon directly navigating to Sign In page -->
                <a href="<?= url('/login') ?>" class="ubuyee-action-btn" id="header-user-btn" title="Sign In / Register" aria-label="Sign In">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                </a>

                <!-- Notification Bell Popover for Guest -->
                <div class="header-dropdown-wrap" id="header-notif-wrap" style="position: relative;">
                    <button type="button" class="ubuyee-action-btn" id="header-notif-btn" onclick="TechHeaderDropdown.toggle('header-notif-dropdown')" aria-label="Notifications" title="Notifications">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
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
                                <?php foreach ($headerRecentNotifs as $notif): 
                                    $nId = (int) ($notif['id'] ?? 0);
                                    $nTitle = (string) ($notif['title'] ?? 'Notification');
                                    $nMsg = (string) ($notif['message'] ?? '');
                                    $nLink = !empty($notif['link']) ? $notif['link'] : '/account/notifications';
                                    $nType = strtolower((string) ($notif['type'] ?? 'system'));
                                    $nRead = !empty($notif['is_read']);
                                    $nTime = !empty($notif['time_ago']) ? $notif['time_ago'] : (!empty($notif['created_at']) ? date('d M, h:i A', strtotime($notif['created_at'])) : 'Just now');
                                    $iconSvg = match($nType) {
                                        'order' => '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>',
                                        'payment' => '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>',
                                        'stock' => '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>',
                                        'review' => '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>',
                                        default => '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>',
                                    };
                                ?>
                                    <a href="<?= url($nLink) ?>" class="notif-item <?= !$nRead ? 'unread' : '' ?>" onclick="TechHeaderDropdown.itemClicked(event, <?= $nId ?>, '<?= url($nLink) ?>')">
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
                                        <?php if (!$nRead): ?>
                                            <span style="width:7px;height:7px;border-radius:50%;background:#EA580C;margin-left:auto;margin-top:4px;flex-shrink:0;"></span>
                                        <?php endif; ?>
                                    </a>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="notif-popover-empty">You're all caught up!</div>
                            <?php endif; ?>
                        </div>
                        <div style="padding:10px 14px;background:#FFF7ED;border-top:1px solid #FFEDD5;font-size:11.5px;color:#EA580C;display:flex;align-items:center;justify-content:space-between;gap:8px;">
                            <span>Sign in to track orders</span>
                            <a href="<?= url('/login') ?>" style="background:#EA580C;color:#fff;padding:4px 10px;border-radius:6px;text-decoration:none;font-weight:700;font-size:11px;">Sign In</a>
                        </div>
                    </div>
                </div>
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

<!-- Mobile Navigation Drawer -->
<div id="mobile-drawer-overlay" onclick="window.MobileNav.close()" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 998; backdrop-filter: blur(4px);" aria-hidden="true"></div>
<aside id="mobile-drawer" role="dialog" aria-modal="true" aria-label="Mobile Navigation" aria-hidden="true" style="position: fixed; top: 0; left: 0; bottom: 0; width: 280px; background: var(--color-surface-elevated); border-right: 1px solid var(--color-border); z-index: 999; transform: translateX(-100%); transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1); display: flex; flex-direction: column; padding: 24px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; padding-bottom: 16px; border-bottom: 1px solid var(--color-border);">
        <div style="display: flex; justify-content: center; align-items: center; flex: 1;">
            <?php if (!empty($headerLogo)): ?>
                <img src="<?= \App\Core\View::e(asset($headerLogo)) ?>" alt="<?= \App\Core\View::e($storeName) ?>" style="height: 42px; max-height: 46px; width: auto; max-width: 180px; object-fit: contain; display: block; margin: 0 auto;">
            <?php else: ?>
                <span style="font-weight: 800; color: var(--text-primary); font-size: 18px; font-family: var(--font-display);"><?= \App\Core\View::e($storeName) ?>.</span>
            <?php endif; ?>
        </div>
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
                    placeholder="Search for products, brands..." 
                    class="form-input" 
                    style="font-size: 13px; padding-right: 16px; border-radius: 9999px;"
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
        <a href="<?= url('/') ?>" class="btn btn-ghost" style="justify-content: flex-start; gap: 10px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            Home
        </a>
        <a href="<?= url('/products') ?>" class="btn btn-ghost" style="justify-content: flex-start; gap: 10px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="7" height="7"/><rect x="15" y="3" width="7" height="7"/><rect x="15" y="14" width="7" height="7"/><rect x="2" y="14" width="7" height="7"/></svg>
            Shop
        </a>
        <a href="<?= url('/products?category=smartphone') ?>" class="btn btn-ghost" style="justify-content: flex-start; gap: 10px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
            Smartphone
        </a>
        <a href="<?= url('/products?category=laptop') ?>" class="btn btn-ghost" style="justify-content: flex-start; gap: 10px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="14" rx="2"/><path d="M8 20h8m-4-2v2"/></svg>
            Laptop
        </a>
        <a href="<?= url('/products?category=accessories') ?>" class="btn btn-ghost" style="justify-content: flex-start; gap: 10px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg>
            Accessories
        </a>
        <a href="<?= url('/about') ?>" class="btn btn-ghost" style="justify-content: flex-start; gap: 10px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
            About
        </a>
        <a href="<?= url('/contact') ?>" class="btn btn-ghost" style="justify-content: flex-start; gap: 10px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            Contact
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
        toggle: function(id) {
            var el = document.getElementById(id);
            if (!el) return;

            var isShown = el.style.display === 'block';

            // Close all dropdowns first
            document.querySelectorAll('.header-dropdown-popover').forEach(function(pop) {
                pop.style.display = 'none';
            });

            if (!isShown) {
                el.style.display = 'block';
                if (id === 'header-notif-dropdown') {
                    this.fetchRecent();
                }
            }
        },

        closeAll: function() {
            document.querySelectorAll('.header-dropdown-popover').forEach(function(pop) {
                pop.style.display = 'none';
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
                    self.render(data.notifications || [], parseInt(data.unread_count || 0, 10));
                }
            })
            .catch(function(err) {});
        },

        itemClicked: function(e, id, link) {
            var csrf = document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') : '';
            var formData = new FormData();
            if (csrf) formData.append('_csrf_token', csrf);
            if (id) formData.append('notification_id', id);
            fetch('/account/notifications/' + id + '/read', {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            }).catch(function() {});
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

        render: function(items, unreadCount) {
            var notifBtn = document.getElementById('header-notif-btn');
            var badge = notifBtn ? notifBtn.querySelector('.header-notif-badge') : null;
            if (unreadCount > 0) {
                if (!badge && notifBtn) {
                    badge = document.createElement('span');
                    badge.className = 'header-notif-badge';
                    notifBtn.appendChild(badge);
                }
                if (badge) {
                    badge.style.display = 'inline-flex';
                    badge.textContent = unreadCount > 9 ? '9+' : unreadCount;
                }
            } else if (badge) {
                badge.style.display = 'none';
            }

            var pill = document.querySelector('.notif-count-pill');
            if (pill) {
                if (unreadCount > 0) {
                    pill.style.display = 'inline-block';
                    pill.textContent = unreadCount + ' unread';
                } else {
                    pill.style.display = 'none';
                }
            }

            var body = document.querySelector('.notif-popover-body');
            if (!body) return;

            if (!items || items.length === 0) {
                body.innerHTML = '<div class="notif-popover-empty">You\'re all caught up!</div>';
                return;
            }

            var self = this;
            var html = '';
            items.slice(0, 3).forEach(function(n) {
                var isUnread = !n.is_read;
                var timeAgo = n.time_ago || 'Just now';
                var link = n.link || '/account/notifications';
                var title = n.title || 'Notification';
                var msg = n.message || '';
                var icon = self.getIconSvg(n.type);

                html += '<a href="' + link + '" class="notif-item ' + (isUnread ? 'unread' : '') + '" onclick="TechHeaderDropdown.itemClicked(event, ' + n.id + ', \'' + link + '\')">';
                html += '  <div class="notif-item-icon">' + icon + '</div>';
                html += '  <div class="notif-item-content">';
                html += '    <div class="notif-item-title">' + self.escapeHtml(title) + '</div>';
                if (msg) {
                    html += '    <div class="notif-item-msg" style="font-size:11.5px;color:var(--text-muted,#64748B);line-height:1.35;margin-bottom:3px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">' + self.escapeHtml(msg) + '</div>';
                }
                html += '    <div class="notif-item-time">' + self.escapeHtml(timeAgo) + '</div>';
                html += '  </div>';
                if (isUnread) {
                    html += '  <span style="width:7px;height:7px;border-radius:50%;background:#EA580C;margin-left:auto;margin-top:4px;flex-shrink:0;"></span>';
                }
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

    // Close header dropdowns on outside click
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.header-dropdown-wrap')) {
            window.TechHeaderDropdown.closeAll();
        }
    });
</script>
