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

    // Active nav detection
    $rawUri = $_SERVER['REQUEST_URI'] ?? '/';
    $currentUri = parse_url($rawUri, PHP_URL_PATH) ?? '/';
?>

<!-- Announcement Bar (PRD Section 16) -->
<div style="background: linear-gradient(90deg, #12151B 0%, #1A2234 50%, #12151B 100%); border-bottom: 1px solid rgba(255,255,255,0.06); font-size: 12px; color: var(--text-secondary); text-align: center; padding: 7px 16px;">
    <div class="container" style="display: flex; justify-content: space-between; align-items: center;">
        <div style="display: flex; align-items: center; gap: 8px; margin: 0 auto;">
            <span style="color: var(--accent-primary); font-weight: 700;">⚡ EXPRESS TECH DELIVERY:</span>
            <span>Same-day dispatch on in-stock flagship devices &bull; 100% Genuine Warranty</span>
        </div>
        <div style="display: flex; gap: 16px;" class="hide-mobile">
            <a href="<?= url('/tracking') ?>" style="color: var(--text-muted); font-size: 11px;">Track Order</a>
            <a href="<?= url('/support') ?>" style="color: var(--text-muted); font-size: 11px;">Support</a>
        </div>
    </div>
</div>

<!-- Sticky Main Header -->
<header id="site-header" style="background: rgba(11, 13, 16, 0.92); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border-bottom: 1px solid var(--color-border); position: sticky; top: 0; z-index: 100;">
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
        <a href="<?= url('/') ?>" style="display: flex; align-items: center; gap: 8px; text-decoration: none; flex-shrink: 0;" aria-label="<?= \App\Core\View::e(config('app.name', 'TechStore')) ?> Home">
            <div style="width: 32px; height: 32px; border-radius: 8px; background: var(--accent-primary); display: flex; align-items: center; justify-content: center; box-shadow: var(--accent-glow);">
                <span style="color: #FFF; font-weight: 800; font-size: 18px; line-height: 1;">T</span>
            </div>
            <span style="font-size: 19px; font-weight: 800; letter-spacing: -0.03em; color: #FFF; font-family: var(--font-display);">
                <?= \App\Core\View::e(config('app.name', 'TechStore')) ?><span style="color: var(--accent-primary);">.</span>
            </span>
        </a>

        <!-- Desktop Navigation Links -->
        <nav class="hide-tablet" style="display: flex; gap: 28px;" aria-label="Main Navigation">
            <a href="<?= url('/products') ?>" class="nav-link<?= (str_starts_with($currentUri, '/products') && !str_contains($rawUri, 'category=')) ? ' active' : '' ?>">All Tech</a>
            <a href="<?= url('/products?category=laptops') ?>" class="nav-link<?= str_contains($rawUri, 'category=laptops') ? ' active' : '' ?>">Laptops</a>
            <a href="<?= url('/products?category=smartphones') ?>" class="nav-link<?= str_contains($rawUri, 'category=smartphones') ? ' active' : '' ?>">Phones</a>
            <a href="<?= url('/products?category=audio') ?>" class="nav-link<?= str_contains($rawUri, 'category=audio') ? ' active' : '' ?>">Audio</a>
            <a href="<?= url('/products?category=accessories') ?>" class="nav-link<?= str_contains($rawUri, 'category=accessories') ? ' active' : '' ?>">Accessories</a>
            <a href="<?= url('/deals') ?>" class="nav-link-accent">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" style="display: inline; vertical-align: middle; margin-right: 3px; margin-top: -2px;" aria-hidden="true"><path d="M13 2L4.09 12.5H11L10 22l9-10.5h-7L13 2z"/></svg>Deals
            </a>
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
                        style="height: 40px; font-size: 13px; border-radius: var(--radius-pill); background: #12151B; padding-right: 36px;"
                        autocomplete="off"
                        aria-label="Search products"
                        aria-autocomplete="list"
                        aria-controls="header-search-suggestions"
                        aria-expanded="false"
                    >
                    <button type="button" class="search-clear-btn" id="header-search-clear" aria-label="Clear Search">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>
                    </button>
                </div>
            </form>

            <!-- Autocomplete Popover Dropdown -->
            <div id="header-search-suggestions" class="search-suggest-popover" role="listbox" aria-label="Search suggestions"></div>
        </div>

        <!-- Right Header Actions -->
        <div style="display: flex; align-items: center; gap: 10px; flex-shrink: 0;">
            <!-- Compare -->
            <a href="/compare" class="btn-icon btn-ghost" title="Compare Hardware" style="position: relative;" id="header-compare-link" aria-label="Compare Hardware (<?= (int) $compareCount ?> items)">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 4H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2z"/><path d="M12 8v8m-4-4h8"/>
                </svg>
                <span id="header-compare-badge" class="header-compare-badge" style="position: absolute; top: 2px; right: 2px; min-width: 16px; height: 16px; padding: 0 4px; border-radius: 9999px; background: var(--accent-primary); color: #FFF; font-size: 10px; font-weight: 700; display: <?= $compareCount > 0 ? 'flex' : 'none' ?>; align-items: center; justify-content: center; line-height: 1;" aria-hidden="true">
                    <?= (int) $compareCount ?>
                </span>
            </a>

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

            <!-- Customer Account / Auth -->
            <?php if ($customerId): ?>
                <a href="<?= url('/account') ?>" class="btn btn-secondary btn-sm" style="gap: 6px;" aria-label="My Account">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                    </svg>
                    <span class="hide-mobile"><?= \App\Core\View::e($customerName ?? 'Account') ?></span>
                </a>
            <?php else: ?>
                <a href="<?= url('/login') ?>" class="btn btn-primary btn-sm">
                    Sign In
                </a>
            <?php endif; ?>
        </div>
    </div>
</header>

<!-- Mobile Navigation Drawer -->
<div id="mobile-drawer-overlay" onclick="window.MobileNav.close()" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.7); z-index: 998; backdrop-filter: blur(4px);" aria-hidden="true"></div>
<aside id="mobile-drawer" role="dialog" aria-modal="true" aria-label="Mobile Navigation" aria-hidden="true" style="position: fixed; top: 0; left: 0; bottom: 0; width: 280px; background: var(--color-surface); border-right: 1px solid var(--color-border); z-index: 999; transform: translateX(-100%); transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1); display: flex; flex-direction: column; padding: 24px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; padding-bottom: 16px; border-bottom: 1px solid var(--color-border);">
        <span style="font-weight: 800; color: #FFF; font-size: 18px; font-family: var(--font-display);"><?= \App\Core\View::e(config('app.name', 'TechStore')) ?>.</span>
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
                    style="font-size: 13px; padding-right: 36px;"
                    autocomplete="off"
                    aria-label="Search products"
                    aria-autocomplete="list"
                    aria-controls="mobile-search-suggestions"
                    aria-expanded="false"
                >
                <button type="button" class="search-clear-btn" id="mobile-search-clear" aria-label="Clear Search">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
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
        <a href="<?= url('/products?category=audio') ?>" class="btn btn-ghost" style="justify-content: flex-start; gap: 10px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg>
            Studio Audio &amp; ANC
        </a>
        <a href="<?= url('/products?category=accessories') ?>" class="btn btn-ghost" style="justify-content: flex-start; gap: 10px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93a10 10 0 0 1 1.41 13.56"/><path d="m3.51 3.51 16.97 16.97"/><path d="M4.93 4.93A10 10 0 0 0 19.07 19.07"/></svg>
            MagSafe &amp; Power
        </a>
        <a href="/compare" class="btn btn-ghost" style="justify-content: space-between; gap: 10px;">
            <span style="display: flex; align-items: center; gap: 10px;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 4H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2z"/><path d="M12 8v8m-4-4h8"/></svg>
                Compare Hardware
            </span>
            <span id="mobile-compare-badge" class="header-compare-badge" style="min-width: 18px; height: 18px; padding: 0 6px; border-radius: 9999px; background: var(--accent-primary); color: #FFF; font-size: 11px; font-weight: 700; display: <?= $compareCount > 0 ? 'inline-flex' : 'none' ?>; align-items: center; justify-content: center;" aria-hidden="true">
                <?= (int) $compareCount ?>
            </span>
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
        <a href="/deals" class="btn btn-ghost" style="justify-content: flex-start; gap: 10px; color: #F59E0B;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13 2L4.09 12.5H11L10 22l9-10.5h-7L13 2z"/></svg>
            Flash Offers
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
