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
?>

<!-- Announcement Bar (PRD Section 16) -->
<div style="background: linear-gradient(90deg, #12151B 0%, #1A2234 50%, #12151B 100%); border-bottom: 1px solid rgba(255,255,255,0.06); font-size: 12px; color: var(--text-secondary); text-align: center; padding: 7px 16px;">
    <div class="container" style="display: flex; justify-content: space-between; align-items: center;">
        <div style="display: flex; align-items: center; gap: 8px; margin: 0 auto;">
            <span style="color: var(--accent-primary); font-weight: 700;">⚡ EXPRESS TECH DELIVERY:</span>
            <span>Same-day dispatch on in-stock flagship devices &bull; 100% Genuine Warranty</span>
        </div>
        <div style="display: flex; gap: 16px;" class="hide-mobile">
            <a href="/tracking" style="color: var(--text-muted); font-size: 11px;">Track Order</a>
            <a href="/support" style="color: var(--text-muted); font-size: 11px;">Support</a>
        </div>
    </div>
</div>

<!-- Sticky Main Header -->
<header style="background: rgba(11, 13, 16, 0.88); backdrop-filter: blur(16px); border-bottom: 1px solid var(--color-border); position: sticky; top: 0; z-index: 100;">
    <div class="container" style="display: flex; align-items: center; justify-content: space-between; height: 72px; gap: 24px;">
        
        <!-- Mobile Menu Toggle -->
        <button type="button" class="btn-icon btn-ghost show-mobile" onclick="window.MobileNav.toggle()" aria-label="Open Navigation Menu" style="display: none; font-size: 20px;">
            ☰
        </button>

        <!-- Brand Logo -->
        <a href="/" style="display: flex; align-items: center; gap: 8px; text-decoration: none; flex-shrink: 0;">
            <div style="width: 32px; height: 32px; border-radius: 8px; background: var(--accent-primary); display: flex; align-items: center; justify-content: center; box-shadow: var(--accent-glow);">
                <span style="color: #FFF; font-weight: 800; font-size: 18px; line-height: 1;">T</span>
            </div>
            <span style="font-size: 19px; font-weight: 800; letter-spacing: -0.03em; color: #FFF;">
                <?= \App\Core\View::e(config('app.name', 'TechStore')) ?><span style="color: var(--accent-primary);">.</span>
            </span>
        </a>

        <!-- Desktop Navigation Links -->
        <nav class="hide-tablet" style="display: flex; gap: 24px;">
            <a href="/products" style="font-size: 14px; font-weight: 500; color: var(--text-primary); transition: color 0.15s;" onmouseover="this.style.color='var(--accent-primary)'" onmouseout="this.style.color='var(--text-primary)'">All Tech</a>
            <a href="/products?category=laptops" style="font-size: 14px; font-weight: 500; color: var(--text-secondary); transition: color 0.15s;" onmouseover="this.style.color='var(--text-primary)'" onmouseout="this.style.color='var(--text-secondary)'">Laptops</a>
            <a href="/products?category=smartphones" style="font-size: 14px; font-weight: 500; color: var(--text-secondary); transition: color 0.15s;" onmouseover="this.style.color='var(--text-primary)'" onmouseout="this.style.color='var(--text-secondary)'">Phones</a>
            <a href="/products?category=audio" style="font-size: 14px; font-weight: 500; color: var(--text-secondary); transition: color 0.15s;" onmouseover="this.style.color='var(--text-primary)'" onmouseout="this.style.color='var(--text-secondary)'">Audio</a>
            <a href="/products?category=accessories" style="font-size: 14px; font-weight: 500; color: var(--text-secondary); transition: color 0.15s;" onmouseover="this.style.color='var(--text-primary)'" onmouseout="this.style.color='var(--text-secondary)'">Accessories</a>
            <a href="/deals" style="font-size: 14px; font-weight: 600; color: #F59E0B; transition: opacity 0.15s;" onmouseover="this.style.opacity='0.8'" onmouseout="this.style.opacity='1'">⚡ Deals</a>
        </nav>

        <!-- Search Bar (PRD Section 12) -->
        <div style="flex: 1; max-width: 420px;" class="hide-mobile search-container" id="header-search-container">
            <form action="/search" method="GET" style="margin: 0;" id="header-search-form">
                <div class="input-with-icon search-input-wrap">
                    <span class="input-icon">🔍</span>
                    <input 
                        type="text" 
                        name="q" 
                        id="header-search-input"
                        placeholder="Search MacBook, RTX 4090, iPhone..." 
                        class="form-input" 
                        style="height: 40px; font-size: 13px; border-radius: var(--radius-pill); background: #12151B; padding-right: 36px;"
                        autocomplete="off"
                    >
                    <button type="button" class="search-clear-btn" id="header-search-clear" aria-label="Clear Search">✕</button>
                </div>
            </form>

            <!-- Autocomplete Popover Dropdown -->
            <div id="header-search-suggestions" class="search-suggest-popover"></div>
        </div>

        <!-- Right Header Actions -->
        <div style="display: flex; align-items: center; gap: 12px; flex-shrink: 0;">
            <!-- Compare -->
            <a href="/compare" class="btn-icon btn-ghost" title="Compare Hardware" style="position: relative;" id="header-compare-link">
                <span style="font-size: 17px;">⚖️</span>
                <span id="header-compare-badge" class="header-compare-badge" style="position: absolute; top: 4px; right: 4px; min-width: 16px; height: 16px; padding: 0 4px; border-radius: 9999px; background: var(--accent-primary); color: #FFF; font-size: 10px; font-weight: 700; display: <?= $compareCount > 0 ? 'flex' : 'none' ?>; align-items: center; justify-content: center; line-height: 1;">
                    <?= (int) $compareCount ?>
                </span>
            </a>

            <!-- Wishlist -->
            <a href="/wishlist" class="btn-icon btn-ghost" title="Wishlist" style="position: relative;" id="header-wishlist-link">
                <span style="font-size: 18px;">🤍</span>
                <span id="header-wishlist-badge" class="header-wishlist-badge" style="position: absolute; top: 4px; right: 4px; min-width: 16px; height: 16px; padding: 0 4px; border-radius: 9999px; background: var(--accent-primary); color: #FFF; font-size: 10px; font-weight: 700; display: <?= $wishlistCount > 0 ? 'flex' : 'none' ?>; align-items: center; justify-content: center; line-height: 1;">
                    <?= (int) $wishlistCount ?>
                </span>
            </a>

            <!-- Cart Drawer Trigger -->
            <a href="/cart" class="btn-icon btn-secondary" title="Shopping Cart" style="position: relative;">
                <span style="font-size: 17px;">🛒</span>
                <span id="header-cart-badge" style="position: absolute; top: 4px; right: 4px; width: 18px; height: 18px; border-radius: 50%; background: var(--accent-primary); color: #FFF; font-size: 10px; font-weight: 700; display: flex; align-items: center; justify-content: center;">
                    <?= (int) $cartCount ?>
                </span>
            </a>

            <!-- Customer Account / Auth -->
            <?php if ($customerId): ?>
                <a href="/account" class="btn btn-secondary btn-sm" style="gap: 6px;">
                    <span style="font-size: 14px;">👤</span>
                    <span class="hide-mobile"><?= \App\Core\View::e($customerName ?? 'Account') ?></span>
                </a>
            <?php else: ?>
                <a href="/login" class="btn btn-primary btn-sm">
                    Sign In
                </a>
            <?php endif; ?>
        </div>
    </div>
</header>

<!-- Mobile Navigation Drawer -->
<div id="mobile-drawer-overlay" onclick="window.MobileNav.close()" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.7); z-index: 998; backdrop-filter: blur(4px);"></div>
<aside id="mobile-drawer" style="position: fixed; top: 0; left: 0; bottom: 0; width: 280px; background: var(--color-surface); border-right: 1px solid var(--color-border); z-index: 999; transform: translateX(-100%); transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1); display: flex; flex-direction: column; padding: 24px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; padding-bottom: 16px; border-bottom: 1px solid var(--color-border);">
        <span style="font-weight: 800; color: #FFF; font-size: 18px;">TechStore.</span>
        <button type="button" onclick="window.MobileNav.close()" style="background: none; border: none; color: var(--text-muted); font-size: 20px; cursor: pointer;">✕</button>
    </div>

    <!-- Mobile Search -->
    <div class="search-container" id="mobile-search-container" style="margin-bottom: 20px;">
        <form action="/search" method="GET" id="mobile-search-form" style="margin: 0;">
            <div class="input-with-icon search-input-wrap">
                <span class="input-icon">🔍</span>
                <input 
                    type="text" 
                    name="q" 
                    id="mobile-search-input"
                    placeholder="Search products, brands, or specifications..." 
                    class="form-input" 
                    style="font-size: 13px; padding-right: 36px;"
                    autocomplete="off"
                >
                <button type="button" class="search-clear-btn" id="mobile-search-clear" aria-label="Clear Search">✕</button>
            </div>
        </form>
        <div id="mobile-search-suggestions" class="search-suggest-popover" style="position: static; margin-top: 8px; max-height: 340px;"></div>
    </div>

    <nav style="display: flex; flex-direction: column; gap: 8px; flex: 1;">
        <a href="/products" class="btn btn-ghost" style="justify-content: flex-start;">All Products</a>
        <a href="/products?category=laptops" class="btn btn-ghost" style="justify-content: flex-start;">Laptops &amp; MacBooks</a>
        <a href="/products?category=smartphones" class="btn btn-ghost" style="justify-content: flex-start;">Flagship Smartphones</a>
        <a href="/products?category=audio" class="btn btn-ghost" style="justify-content: flex-start;">Studio Audio &amp; ANC</a>
        <a href="/products?category=accessories" class="btn btn-ghost" style="justify-content: flex-start;">MagSafe &amp; Power</a>
        <a href="/compare" class="btn btn-ghost" style="justify-content: space-between;">
            <span>⚖️ Compare Hardware</span>
            <span id="mobile-compare-badge" class="header-compare-badge" style="min-width: 18px; height: 18px; padding: 0 6px; border-radius: 9999px; background: var(--accent-primary); color: #FFF; font-size: 11px; font-weight: 700; display: <?= $compareCount > 0 ? 'inline-flex' : 'none' ?>; align-items: center; justify-content: center;">
                <?= (int) $compareCount ?>
            </span>
        </a>
        <a href="/wishlist" class="btn btn-ghost" style="justify-content: space-between;">
            <span>🤍 My Wishlist</span>
            <span id="mobile-wishlist-badge" class="header-wishlist-badge" style="min-width: 18px; height: 18px; padding: 0 6px; border-radius: 9999px; background: var(--accent-primary); color: #FFF; font-size: 11px; font-weight: 700; display: <?= $wishlistCount > 0 ? 'inline-flex' : 'none' ?>; align-items: center; justify-content: center;">
                <?= (int) $wishlistCount ?>
            </span>
        </a>
        <a href="/deals" class="btn btn-ghost" style="justify-content: flex-start; color: #F59E0B;">⚡ Flash Offers</a>
    </nav>

    <div style="border-top: 1px solid var(--color-border); padding-top: 16px;">
        <?php if ($customerId): ?>
            <a href="/account" class="btn btn-secondary" style="width: 100%; margin-bottom: 8px;">My Account</a>
            <a href="/logout" class="btn btn-ghost btn-sm" style="width: 100%;">Sign Out</a>
        <?php else: ?>
            <a href="/login" class="btn btn-primary" style="width: 100%; margin-bottom: 8px;">Sign In</a>
            <a href="/register" class="btn btn-secondary" style="width: 100%;">Create Account</a>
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
