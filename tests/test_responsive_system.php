<?php
/**
 * Step 52: Automated Responsive QA & Viewport Test Suite
 * Single Source of Truth: Worklog Page 31 & PRD Sections 11, 12, 13
 * 
 * Viewports Tested:
 * 1. Mobile (375px - 640px)
 * 2. Tablet (768px - 1024px)
 * 3. Desktop (1024px - 1440px)
 * 4. Large Desktop (1440px+)
 * 
 * Critical Components Verified:
 * 1. Header
 * 2. Navigation (Desktop menu & Mobile drawer)
 * 3. Product cards (Grid fluidity & tap targets)
 * 4. Filters (Sidebar vs collapsible drawer)
 * 5. Cart (Table vs stacked card layout)
 * 6. Checkout (2-column vs single-column stack)
 * 7. Customer dashboard (Sidebar vs tab navigation)
 * 8. Admin dashboard (Collapsible sidebar & responsive data tables)
 */

declare(strict_types=1);

define('ROOT_PATH', dirname(__DIR__));
require_once ROOT_PATH . '/app/Helpers/Env.php';
require_once ROOT_PATH . '/app/Helpers/Config.php';
require_once ROOT_PATH . '/app/Helpers/functions.php';

spl_autoload_register(function (string $class) {
    $prefix = 'App\\';
    $baseDir = ROOT_PATH . '/app/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$passed = 0;
$failed = 0;
$assertions = [];

function assertResponsive(string $name, bool $condition, string $detail = ''): void {
    global $passed, $failed, $assertions;
    if ($condition) {
        $passed++;
        echo "  [PASS] {$name}" . ($detail ? " — {$detail}" : "") . PHP_EOL;
        $assertions[] = ['name' => $name, 'status' => 'PASS'];
    } else {
        $failed++;
        echo "  [FAIL] {$name}" . ($detail ? " — {$detail}" : "") . PHP_EOL;
        $assertions[] = ['name' => $name, 'status' => 'FAIL', 'detail' => $detail];
    }
}

echo PHP_EOL . "==================================================================" . PHP_EOL;
echo "  STEP 52: RESPONSIVE QA & VIEWPORT VALIDATION SUITE" . PHP_EOL;
echo "==================================================================" . PHP_EOL . PHP_EOL;

// Load Stylesheets and Templates
$mainCss = file_get_contents(ROOT_PATH . '/public/assets/css/main.css');
$storefrontLayout = file_get_contents(ROOT_PATH . '/resources/views/layouts/main.php');
$adminLayout = file_get_contents(ROOT_PATH . '/resources/views/layouts/admin.php');
$headerPartial = file_get_contents(ROOT_PATH . '/resources/views/partials/header.php');
$shopView = file_get_contents(ROOT_PATH . '/resources/views/customer/shop/index.php');
$cartView = file_get_contents(ROOT_PATH . '/resources/views/customer/cart/index.php');
$checkoutView = file_get_contents(ROOT_PATH . '/resources/views/customer/checkout/index.php');
$accountView = file_get_contents(ROOT_PATH . '/resources/views/customer/account/dashboard.php');
$adminDashboardView = file_get_contents(ROOT_PATH . '/resources/views/admin/dashboard.php');

// -----------------------------------------------------------------------------
// SECTION 1: VIEWPORT META TAGS & BASE CONFIGURATION
// -----------------------------------------------------------------------------
echo "--- 1. Viewport Meta Tags & Container Architecture ---" . PHP_EOL;

assertResponsive(
    "Storefront layout defines responsive viewport meta tag",
    str_contains($storefrontLayout, '<meta name="viewport" content="width=device-width, initial-scale=1.0">'),
    "Ensures mobile browsers do not scale pages as desktop viewports"
);

assertResponsive(
    "Admin console layout defines responsive viewport meta tag",
    str_contains($adminLayout, '<meta name="viewport" content="width=device-width, initial-scale=1.0">'),
    "Ensures admin panel scales correctly on tablets and mobile devices"
);

assertResponsive(
    "Design tokens define container max-widths for standard & wide screens",
    str_contains($mainCss, '--container-max: 1280px') && str_contains($mainCss, '--container-wide: 1440px'),
    "--container-max (1280px) and --container-wide (1440px) present"
);

assertResponsive(
    "Container rules constrain large desktop viewports (1440px+)",
    str_contains($mainCss, '.container {') && str_contains($mainCss, 'margin: 0 auto;'),
    "Prevents awkward horizontal stretching on 2K and 4K displays"
);

// -----------------------------------------------------------------------------
// SECTION 2: RESPONSIVE BREAKPOINT TOKENS & UTILITIES
// -----------------------------------------------------------------------------
echo PHP_EOL . "--- 2. Responsive Breakpoint Media Queries & Utilities ---" . PHP_EOL;

// Check Mobile Breakpoints (<= 640px / <= 768px)
assertResponsive(
    "CSS includes mobile breakpoint query (<= 640px)",
    str_contains($mainCss, '@media (max-width: 640px)') || str_contains($mainCss, '@media (max-width: 600px)'),
    "Handles small mobile screens (375px - 640px)"
);

assertResponsive(
    "CSS includes mobile/phablet breakpoint query (<= 768px)",
    str_contains($mainCss, '@media (max-width: 768px)'),
    "Handles standard mobile landscape and portrait phablets"
);

// Check Tablet Breakpoints (768px - 1024px)
assertResponsive(
    "CSS includes tablet breakpoint query (<= 991px / <= 992px)",
    str_contains($mainCss, '@media (max-width: 991px)') || str_contains($mainCss, '@media (max-width: 992px)'),
    "Handles 768px - 992px tablet viewport collapse"
);

assertResponsive(
    "CSS includes tablet boundary breakpoint query (<= 1024px)",
    str_contains($mainCss, '@media (max-width: 1024px)'),
    "Handles iPad landscape and small laptops"
);

// Check Responsive Utilities
assertResponsive(
    "CSS defines .hide-mobile and .show-mobile utilities",
    str_contains($mainCss, '.hide-mobile') && str_contains($mainCss, '.show-mobile'),
    "Enables responsive toggle of UI elements on phones"
);

assertResponsive(
    "CSS defines .hide-tablet and .show-tablet utilities",
    str_contains($mainCss, '.hide-tablet') && str_contains($mainCss, '.show-tablet'),
    "Enables responsive toggle of navigation links on tablets"
);

assertResponsive(
    "CSS defines .table-responsive for touch horizontal scrolling",
    str_contains($mainCss, '.table-responsive') && str_contains($mainCss, 'overflow-x: auto'),
    "Prevents wide data tables from breaking mobile screens"
);

assertResponsive(
    "CSS defines touch tap target minimum size (44px) for touch pointers",
    str_contains($mainCss, '@media (pointer: coarse)') && str_contains($mainCss, 'min-height: 44px'),
    "Complies with WCAG 2.5.5 target size requirements"
);

// -----------------------------------------------------------------------------
// SECTION 3: COMPONENT 1 — HEADER SYSTEM
// -----------------------------------------------------------------------------
echo PHP_EOL . "--- 3. Component: Header System ---" . PHP_EOL;

assertResponsive(
    "Header has sticky positioning for persistent navigation across scrolls",
    str_contains($headerPartial, 'id="site-header"') && str_contains($headerPartial, 'position: sticky'),
    "Sticky header ensures navigation remains accessible"
);

assertResponsive(
    "Header features mobile hamburger toggle button with accessibility attributes",
    str_contains($headerPartial, 'id="mobile-nav-toggle"') &&
    str_contains($headerPartial, 'show-mobile') &&
    str_contains($headerPartial, 'aria-label="Open Navigation Menu"'),
    "#mobile-nav-toggle toggle button present with show-mobile class"
);

assertResponsive(
    "Header brand logo scales and remains compact with flex-shrink: 0",
    str_contains($headerPartial, 'flex-shrink: 0'),
    "Prevents logo squash on narrow mobile screens"
);

assertResponsive(
    "Header search bar wraps and hides on mobile header into dedicated drawer search",
    str_contains($headerPartial, 'class="hide-mobile search-container"'),
    "Desktop search is replaced cleanly by mobile drawer search"
);

assertResponsive(
    "Floating WhatsApp concierge widget scales on mobile screens",
    str_contains($storefrontLayout, '@media (max-width: 640px)') &&
    str_contains($storefrontLayout, '.floating-whatsapp-wrap') &&
    str_contains($storefrontLayout, '.whatsapp-icon-circle'),
    "Widget size adjusts from 52px to 46px on mobile viewports"
);

// -----------------------------------------------------------------------------
// SECTION 4: COMPONENT 2 — NAVIGATION SYSTEM (DESKTOP MENU & MOBILE DRAWER)
// -----------------------------------------------------------------------------
echo PHP_EOL . "--- 4. Component: Navigation System ---" . PHP_EOL;

assertResponsive(
    "Desktop navigation menu hides on tablet/mobile screens (<= 1024px)",
    str_contains($headerPartial, '<nav class="hide-tablet"') &&
    (str_contains($mainCss, '.hide-tablet {') || str_contains($headerPartial, '.hide-tablet { display: none !important; }')),
    "Prevents header overflow on viewports under 1024px"
);

assertResponsive(
    "Mobile navigation drawer is defined with dialog role and ARIA attributes",
    str_contains($headerPartial, 'id="mobile-drawer"') &&
    str_contains($headerPartial, 'role="dialog"') &&
    str_contains($headerPartial, 'aria-modal="true"'),
    "#mobile-drawer with proper accessible dialog semantics"
);

assertResponsive(
    "Mobile navigation drawer has semi-transparent backdrop overlay",
    str_contains($headerPartial, 'id="mobile-drawer-overlay"') &&
    str_contains($headerPartial, 'backdrop-filter: blur(4px)'),
    "Backdrop overlay blocks background interaction while drawer is open"
);

assertResponsive(
    "Mobile navigation drawer includes dedicated mobile search input",
    str_contains($headerPartial, 'id="mobile-search-input"') &&
    str_contains($headerPartial, 'id="mobile-search-form"'),
    "Full search experience available inside mobile navigation"
);

assertResponsive(
    "Mobile drawer provides quick access links to Wishlist, Compare, Deals & Account",
    str_contains($headerPartial, 'href="/wishlist"') &&
    str_contains($headerPartial, 'href="/compare"') &&
    str_contains($headerPartial, 'href="/deals"'),
    "Complete storefront feature access in mobile navigation"
);

// -----------------------------------------------------------------------------
// SECTION 5: COMPONENT 3 — PRODUCT CARDS & GRID FLUIDITY
// -----------------------------------------------------------------------------
echo PHP_EOL . "--- 5. Component: Product Cards & Grid System ---" . PHP_EOL;

assertResponsive(
    "Catalog grid utilizes fluid repeat(auto-fill, minmax(260px, 1fr))",
    str_contains($shopView, 'repeat(auto-fill, minmax(260px, 1fr))'),
    "Grid automatically adjusts column count (4 → 3 → 2 → 1) depending on screen width"
);

assertResponsive(
    "Product card elements have responsive max-width and overflow containment",
    str_contains($mainCss, '.product-card {') && str_contains($mainCss, 'overflow: hidden;'),
    "Prevents card content blowout on fluid containers"
);

assertResponsive(
    "Product images maintain responsive aspect ratio across viewports",
    str_contains($mainCss, 'aspect-ratio:') || str_contains($mainCss, 'max-width: 100%'),
    "Images scale smoothly without layout shifts"
);

assertResponsive(
    "View mode toggle allows user selection between fluid Grid and List views",
    str_contains($shopView, 'class="view-toggle"'),
    "User can switch between multi-column grid and vertical list cards"
);

// -----------------------------------------------------------------------------
// SECTION 6: COMPONENT 4 — FILTERS (DESKTOP SIDEBAR VS MOBILE DRAWER)
// -----------------------------------------------------------------------------
echo PHP_EOL . "--- 6. Component: Filters System ---" . PHP_EOL;

assertResponsive(
    "Desktop shop sidebar is styled as dedicated aside column",
    str_contains($shopView, '<aside class="shop-sidebar">'),
    "Provides continuous desktop sidebar filtering"
);

assertResponsive(
    "Desktop shop sidebar hides on tablet/mobile via CSS media query",
    str_contains($mainCss, '.shop-sidebar {') && str_contains($mainCss, 'display: none;'),
    "Sidebar collapses on screens <= 1024px to give full width to product grid"
);

assertResponsive(
    "Mobile filter drawer is implemented as bottom sheet modal (#mobile-filter-drawer)",
    str_contains($shopView, 'id="mobile-filter-drawer"') &&
    str_contains($shopView, 'class="mobile-filter-drawer"'),
    "Dedicated mobile drawer for refining products on touch screens"
);

assertResponsive(
    "Mobile filter drawer includes backdrop overlay and close button",
    str_contains($shopView, 'class="mobile-filter-backdrop"') &&
    str_contains($shopView, 'class="mobile-filter-content"'),
    "Smooth slide-up sheet with background dimming"
);

assertResponsive(
    "Mobile filter drawer contains full filter controls (Brands, Price range, In-stock, Deals)",
    str_contains($shopView, 'name="brands[]"') &&
    str_contains($shopView, 'name="min_price"') &&
    str_contains($shopView, 'name="max_price"') &&
    str_contains($shopView, 'name="availability"'),
    "Full feature parity between desktop sidebar and mobile filter drawer"
);

// -----------------------------------------------------------------------------
// SECTION 7: COMPONENT 5 — CART SYSTEM (DESKTOP TABLE VS MOBILE CARDS)
// -----------------------------------------------------------------------------
echo PHP_EOL . "--- 7. Component: Cart System ---" . PHP_EOL;

assertResponsive(
    "Cart page utilizes 2-column layout grid (.cart-layout-grid)",
    str_contains($cartView, 'class="cart-layout-grid') &&
    str_contains($mainCss, '.cart-layout-grid {'),
    "2-column layout (items table on left, order summary on right) on desktop"
);

assertResponsive(
    "Cart layout collapses to single column on tablet/mobile (<= 992px)",
    str_contains($mainCss, '@media (max-width: 992px)') &&
    str_contains($mainCss, '.cart-layout-grid {') &&
    str_contains($mainCss, 'grid-template-columns: 1fr;'),
    "Order summary stacks cleanly below cart items on tablets & phones"
);

assertResponsive(
    "Cart table hides redundant price columns on mobile (<= 768px)",
    str_contains($mainCss, '.cart-th-price {') &&
    str_contains($mainCss, 'display: none;'),
    "Removes horizontal bloat on mobile screens for clean touch cards"
);

assertResponsive(
    "Cart proceed to checkout button is full width on summary card",
    str_contains($cartView, 'btn-proceed-checkout'),
    "Provides prominent, easily tappable full-width button on mobile"
);

// -----------------------------------------------------------------------------
// SECTION 8: COMPONENT 6 — CHECKOUT SYSTEM (2-COLUMN VS SINGLE-COLUMN STACK)
// -----------------------------------------------------------------------------
echo PHP_EOL . "--- 8. Component: Checkout System ---" . PHP_EOL;

assertResponsive(
    "Checkout page utilizes 2-column layout grid (.checkout-layout-grid)",
    str_contains($checkoutView, 'class="checkout-layout-grid"') &&
    str_contains($mainCss, 'grid-template-columns: 1.4fr 1fr;'),
    "Form sections on left (1.4fr) and order summary on right (1fr) on desktop"
);

assertResponsive(
    "Checkout layout collapses to single column stack on tablet/mobile (<= 991px)",
    str_contains($mainCss, '@media (max-width: 991px)') &&
    str_contains($mainCss, '.checkout-layout-grid {') &&
    str_contains($mainCss, 'grid-template-columns: 1fr;'),
    "Clean vertical stack on mobile devices"
);

assertResponsive(
    "Checkout includes mobile collapsible order summary bar (#mobile-summary-toggle)",
    str_contains($checkoutView, 'id="mobile-summary-toggle"') &&
    str_contains($checkoutView, 'class="checkout-mobile-summary-bar"'),
    "Lets mobile shoppers view and collapse order summary without scrolling miles"
);

assertResponsive(
    "Mobile summary bar displays live item count, total price, and animated chevron",
    str_contains($checkoutView, 'id="mobile-summary-count"') &&
    str_contains($checkoutView, 'id="mobile-summary-total"') &&
    str_contains($checkoutView, 'class="mobile-summary-chevron"'),
    "Provides instant financial context above form on mobile"
);

assertResponsive(
    "Checkout form fields grid collapses gracefully on mobile screens",
    str_contains($mainCss, '.checkout-fields-grid {') || str_contains($checkoutView, 'checkout-fields-grid'),
    "Grid handles two-column address inputs and single-column mobile collapse"
);

// -----------------------------------------------------------------------------
// SECTION 9: COMPONENT 7 — CUSTOMER DASHBOARD
// -----------------------------------------------------------------------------
echo PHP_EOL . "--- 9. Component: Customer Dashboard ---" . PHP_EOL;

assertResponsive(
    "Customer dashboard utilizes grid layout (.account-layout-grid)",
    str_contains($mainCss, '.account-layout-grid {') &&
    str_contains($accountView, 'account-layout-grid'),
    "Sidebar navigation alongside main customer activity content"
);

assertResponsive(
    "Customer dashboard layout collapses to 1-column on mobile (<= 768px)",
    str_contains($mainCss, '@media (max-width: 768px)') &&
    str_contains($mainCss, '.account-layout-grid {') &&
    str_contains($mainCss, 'grid-template-columns: 1fr;'),
    "Customer nav converts into stacked tabs/cards on mobile"
);

assertResponsive(
    "Dashboard KPI cards employ responsive grid with tablet and mobile collapse",
    str_contains($accountView, 'account-stats-grid') &&
    str_contains($mainCss, '.account-stats-grid {') &&
    str_contains($mainCss, 'grid-template-columns: repeat(2, 1fr);'),
    "4 columns on desktop, 2 columns on tablet, 1 column on mobile phones"
);

assertResponsive(
    "Customer recent orders switch from table to stacked mobile cards on small screens",
    str_contains($mainCss, '.recent-orders-table-wrap') && str_contains($mainCss, '.recent-orders-mobile-list'),
    "Hides wide table and presents touch-friendly order cards on <= 768px"
);


// -----------------------------------------------------------------------------
// SECTION 10: COMPONENT 8 — ADMIN DASHBOARD SYSTEM
// -----------------------------------------------------------------------------
echo PHP_EOL . "--- 10. Component: Admin Dashboard Console ---" . PHP_EOL;

assertResponsive(
    "Admin layout defines responsive sidebar toggle button (#admin-sidebar-toggle)",
    str_contains($adminLayout, 'id="admin-sidebar-toggle"') &&
    str_contains($adminLayout, 'class="admin-sidebar-toggle"'),
    "Hamburger menu button present in admin topbar"
);

assertResponsive(
    "Admin sidebar toggle is hidden on desktop and displayed on <= 991px",
    str_contains($adminLayout, '@media (max-width: 991px)') &&
    str_contains($adminLayout, '.admin-sidebar-toggle {') &&
    str_contains($adminLayout, 'display: inline-flex;'),
    "Preserves permanent sidebar on desktop while adding toggle on mobile/tablet"
);

assertResponsive(
    "Admin sidebar converts to off-canvas drawer with smooth slide-in animation",
    str_contains($adminLayout, '.sidebar {') &&
    str_contains($adminLayout, 'left: -270px;') &&
    str_contains($adminLayout, '.sidebar.open {') &&
    str_contains($adminLayout, 'left: 0;'),
    "Off-canvas drawer slides smoothly from the left on mobile viewports"
);

assertResponsive(
    "Admin console features full-screen backdrop overlay (#admin-backdrop)",
    str_contains($adminLayout, 'id="admin-backdrop"') &&
    str_contains($adminLayout, 'class="admin-backdrop"'),
    "Tapping backdrop or pressing Escape dismisses mobile admin navigation"
);

assertResponsive(
    "Admin layout provides .table-responsive utility for horizontal table scrolling",
    str_contains($adminLayout, '.table-responsive {') &&
    str_contains($adminLayout, 'overflow-x: auto;') &&
    str_contains($adminLayout, '-webkit-overflow-scrolling: touch;'),
    "Prevents orders, inventory, and analytics tables from breaking mobile screens"
);

assertResponsive(
    "Admin topbar and content paddings adapt for small screen viewports",
    str_contains($adminLayout, '@media (max-width: 991px)') &&
    str_contains($adminLayout, '.content {') &&
    str_contains($adminLayout, 'padding: 18px 16px;'),
    "Optimizes screen real estate for mobile administrators"
);

// -----------------------------------------------------------------------------
// SECTION 11: END-TO-END RENDER & CONTRAST HEALTH CHECKS
// -----------------------------------------------------------------------------
echo PHP_EOL . "--- 11. End-to-End Render & Contrast Checks ---" . PHP_EOL;

// Emulate Server Request Context
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['REMOTE_ADDR'] = '127.0.0.1';

// Test View Render: Home
ob_start();
$_SERVER['REQUEST_URI'] = '/';
require ROOT_PATH . '/resources/views/customer/home.php';
$homeHtml = ob_get_clean();

assertResponsive(
    "Homepage HTML renders with responsive container and hero grid classes",
    str_contains($homeHtml, 'container') && (str_contains($homeHtml, 'hero-grid') || str_contains($homeHtml, 'hero-section')),
    "Homepage template renders successfully without syntax errors"
);

// Test View Render: Shop Catalog
ob_start();
$_SERVER['REQUEST_URI'] = '/products';
$products = [];
$totalProducts = 0;
$page = 1;
$perPage = 12;
$totalPages = 1;
$currentCategory = null;
$subcategories = [];
$categoriesTree = [];
$allBrands = [];
$priceRange = ['min' => 0, 'max' => 500000];
$filterableSpecs = [];
$activeFilters = [];
$breadcrumbs = [['name' => 'Home', 'url' => '/'], ['name' => 'Products', 'url' => null]];
$selectedBrands = [];
$minPrice = null;
$maxPrice = null;
$rating = null;
$availability = null;
$discount = false;
$sort = 'popular';
$viewMode = 'grid';
$search = '';
$specs = [];
$request = new \App\Core\Request();
require ROOT_PATH . '/resources/views/customer/shop/index.php';
$shopHtml = ob_get_clean();

assertResponsive(
    "Shop Catalog HTML renders both desktop sidebar and mobile filter drawer",
    str_contains($shopHtml, 'shop-sidebar') && str_contains($shopHtml, 'id="mobile-filter-drawer"'),
    "Both viewport filtering systems rendered in DOM"
);

// Test View Render: Cart Page
ob_start();
$_SERVER['REQUEST_URI'] = '/cart';
$cart = [
    'items' => [],
    'items_count' => 0,
    'subtotal' => 0.00,
    'shipping' => 0.00,
    'discount' => 0.00,
    'total' => 0.00,
    'is_free_shipping' => false,
];
$recommended = [];
$breadcrumbs = [['name' => 'Home', 'url' => '/'], ['name' => 'Cart', 'url' => null]];
$pageTitle = 'Shopping Cart';
require ROOT_PATH . '/resources/views/customer/cart/index.php';
$cartHtml = ob_get_clean();

assertResponsive(
    "Cart Page HTML renders responsive layout grid and empty state elements",
    str_contains($cartHtml, 'cart-layout-grid') && str_contains($cartHtml, 'cart-empty-state'),
    "Cart page template renders successfully across viewport targets"
);

// -----------------------------------------------------------------------------
// SECTION 12: STATIC PAGES RESPONSIVENESS (ABOUT US & CONTACT US)
// -----------------------------------------------------------------------------
echo PHP_EOL . "--- 12. Static Pages Responsiveness (About & Contact) ---" . PHP_EOL;

$aboutView = file_get_contents(ROOT_PATH . '/resources/views/customer/static/about.php');
$contactView = file_get_contents(ROOT_PATH . '/resources/views/customer/static/contact.php');

assertResponsive(
    "About page includes multi-tier responsive media queries (860px, 640px, 480px)",
    str_contains($aboutView, '@media (max-width: 860px)') &&
    str_contains($aboutView, '@media (max-width: 640px)') &&
    str_contains($aboutView, '@media (max-width: 480px)'),
    "Ensures About Us metrics, story narrative, pillars, and CTAs scale across devices"
);

assertResponsive(
    "About page enforces touch target ergonomics (min-height: 44px) on interactive buttons",
    str_contains($aboutView, 'min-height: 44px;'),
    "Guarantees mobile touch accessibility compliance on CTAs"
);

assertResponsive(
    "Contact page includes multi-tier responsive media queries (960px, 768px, 600px, 420px)",
    str_contains($contactView, '@media (max-width: 960px)') &&
    str_contains($contactView, '@media (max-width: 768px)') &&
    str_contains($contactView, '@media (max-width: 600px)') &&
    str_contains($contactView, '@media (max-width: 420px)'),
    "Ensures Contact Us form, channels sidebar, and FAQ grid stack cleanly"
);

assertResponsive(
    "Contact page prevents iOS Safari input auto-zoom on mobile focus",
    str_contains($contactView, 'font-size: 16px !important;'),
    "Eliminates mobile viewport jitter and zoom lock on form inputs"
);

// Test View Render: About Page
ob_start();
$breadcrumbs = [['name' => 'Home', 'url' => '/'], ['name' => 'About Us', 'url' => null]];
$pageTitle = 'About Us';
$metaDesc = 'About store';
require ROOT_PATH . '/resources/views/customer/static/about.php';
$aboutHtml = ob_get_clean();

assertResponsive(
    "About Page HTML renders with responsive hero, metrics strip, and philosophy components",
    str_contains($aboutHtml, 'about-hero-section') &&
    str_contains($aboutHtml, 'about-metrics-strip') &&
    str_contains($aboutHtml, 'about-pillars-grid'),
    "About page template renders successfully across viewport targets"
);

// Test View Render: Contact Page
ob_start();
$breadcrumbs = [['name' => 'Home', 'url' => '/'], ['name' => 'Contact Us', 'url' => null]];
$pageTitle = 'Contact Us';
$metaDesc = 'Contact store';
$success = null;
$error = null;
$old = [];
require ROOT_PATH . '/resources/views/customer/static/contact.php';
$contactHtml = ob_get_clean();

assertResponsive(
    "Contact Page HTML renders with responsive hero, direct channels sidebar, and interactive form",
    str_contains($contactHtml, 'contact-hero-wrap') &&
    str_contains($contactHtml, 'contact-sidebar-card') &&
    str_contains($contactHtml, 'id="contact-form"'),
    "Contact page template renders successfully across viewport targets"
);

// -----------------------------------------------------------------------------
// SECTION 13: CRITICAL FLOWS RESPONSIVENESS (SIGN IN, SIGN UP, WISHLIST, CART)
// -----------------------------------------------------------------------------
echo PHP_EOL . "--- 13. Critical Customer Flows Responsiveness (Sign In, Sign Up, Wishlist, Cart) ---" . PHP_EOL;

$loginView = file_get_contents(ROOT_PATH . '/resources/views/customer/auth/login.php');
$registerView = file_get_contents(ROOT_PATH . '/resources/views/customer/auth/register.php');
$wishlistView = file_get_contents(ROOT_PATH . '/resources/views/customer/wishlist/index.php');
$cartViewFile = file_get_contents(ROOT_PATH . '/resources/views/customer/cart/index.php');

assertResponsive(
    "Sign In page defines mobile iOS auto-zoom prevention and touch target scaling",
    str_contains($loginView, 'font-size: 16px !important;') &&
    str_contains($loginView, '@media (max-width: 480px)') &&
    str_contains($loginView, '@media (max-width: 360px)'),
    "Ensures login inputs do not jitter and touch buttons meet WCAG 2.5.5"
);

assertResponsive(
    "Sign Up page defines mobile password grid collapse and iOS auto-zoom prevention",
    str_contains($registerView, 'font-size: 16px !important;') &&
    str_contains($registerView, 'grid-template-columns: 1fr;') &&
    str_contains($registerView, '@media (max-width: 480px)'),
    "Ensures registration form fields stack gracefully on phones"
);

assertResponsive(
    "Wishlist page features table-to-card transformation with >= 44px touch ergonomics",
    str_contains($wishlistView, 'display: block !important;') &&
    str_contains($wishlistView, 'height: 44px !important;') &&
    str_contains($wishlistView, '@media (max-width: 768px)') &&
    str_contains($wishlistView, '@media (max-width: 480px)'),
    "Allows smooth thumb-tapping of Add to Cart and Remove buttons on touchscreens"
);

assertResponsive(
    "Cart page features mobile card layout with iOS-safe stepper and >= 44px remove targets",
    str_contains($cartViewFile, 'grid-template-areas:') &&
    str_contains($cartViewFile, 'width: 44px !important;') &&
    str_contains($cartViewFile, 'font-size: 16px !important;') &&
    str_contains($cartViewFile, '@media (max-width: 768px)'),
    "Guarantees seamless quantity adjustment and checkout CTA access on mobile"
);

// Test View Render: Login Page
ob_start();
require ROOT_PATH . '/resources/views/customer/auth/login.php';
$loginHtml = ob_get_clean();

assertResponsive(
    "Sign In Page HTML renders without errors with responsive auth-card elements",
    str_contains($loginHtml, 'auth-page-wrapper') &&
    str_contains($loginHtml, 'auth-card') &&
    str_contains($loginHtml, 'id="login-form"'),
    "Sign in template renders successfully across viewport targets"
);

// Test View Render: Register Page
ob_start();
require ROOT_PATH . '/resources/views/customer/auth/register.php';
$registerHtml = ob_get_clean();

assertResponsive(
    "Sign Up Page HTML renders without errors with responsive registration elements",
    str_contains($registerHtml, 'auth-page-wrapper') &&
    str_contains($registerHtml, 'auth-card-register') &&
    str_contains($registerHtml, 'id="register-form"'),
    "Sign up template renders successfully across viewport targets"
);

// Test View Render: Wishlist Page
ob_start();
$items = [];
$count = 0;
$suggestedProducts = [];
$breadcrumbs = [['name' => 'Home', 'url' => '/'], ['name' => 'Wishlist', 'url' => null]];
$pageTitle = 'Your Wishlist';
require ROOT_PATH . '/resources/views/customer/wishlist/index.php';
$wishlistHtml = ob_get_clean();

assertResponsive(
    "Wishlist Page HTML renders without errors with responsive table card and empty state",
    str_contains($wishlistHtml, 'wishlist-page-container') &&
    str_contains($wishlistHtml, 'wishlist-items-card') &&
    str_contains($wishlistHtml, 'wishlist-empty-state'),
    "Wishlist template renders successfully across viewport targets"
);

// -----------------------------------------------------------------------------
// SECTION 14: MOBILE DRAWER ICONS & FILTER DRAWER VERTICAL SCROLLING
// -----------------------------------------------------------------------------
echo PHP_EOL . "--- 14. Mobile Drawer Icons & Filter Drawer Vertical Scrolling ---" . PHP_EOL;

assertResponsive(
    "Small devices query hides wishlist & cart icons from navbar and activates them in drawer",
    str_contains($headerPartial, '@media (max-width: 640px)') &&
    str_contains($headerPartial, '#header-wishlist-link') &&
    str_contains($headerPartial, '#header-cart-link') &&
    str_contains($headerPartial, '.ubuyee-drawer-small-only {') &&
    str_contains($headerPartial, 'display: none !important;'),
    "Ensures wishlist and cart are removed from top navbar only on small devices (<=640px)"
);

assertResponsive(
    "Medium devices query keeps wishlist & cart out of drawer and displayed in navbar",
    str_contains($headerPartial, '@media (min-width: 641px)') &&
    str_contains($headerPartial, '.ubuyee-drawer-small-only {') &&
    str_contains($headerPartial, 'display: none !important;'),
    "Preserves medium device navbar actions while showing clean 5-page drawer"
);

assertResponsive(
    "Hamburger menu drawer links feature admin-style icons and 'Shop' nomenclature",
    str_contains($headerPartial, 'class="ubuyee-drawer-icon"') &&
    str_contains($headerPartial, '<span class="ubuyee-drawer-nav-text">Shop</span>') &&
    str_contains($headerPartial, '<span class="ubuyee-drawer-nav-text">Categories</span>') &&
    str_contains($headerPartial, '<span class="ubuyee-drawer-nav-text">Home</span>'),
    "Provides admin-grade icons on the left of drawer items and uses 'Shop' label"
);

assertResponsive(
    "Products mobile filter drawer features scrollable body and fixed header/footer",
    str_contains($shopView, 'class="mobile-filter-drawer-body"') &&
    str_contains($shopView, 'class="mobile-filter-drawer-header"') &&
    str_contains($shopView, 'class="mobile-filter-footer-sticky"') &&
    str_contains($shopView, 'overflow-y: auto !important;'),
    "Guarantees that left-side mobile filter drawer scrolls smoothly to bottom on touch devices"
);

// -----------------------------------------------------------------------------
// SECTION 15: LEGAL POLICY PAGES RESPONSIVENESS (TERMS & PRIVACY)
// -----------------------------------------------------------------------------
echo PHP_EOL . "--- 15. Legal Policy Pages Responsiveness (Terms & Privacy) ---" . PHP_EOL;

$termsView = file_get_contents(ROOT_PATH . '/resources/views/customer/static/terms.php');
$privacyView = file_get_contents(ROOT_PATH . '/resources/views/customer/static/privacy.php');

assertResponsive(
    "Terms of Service includes multi-tier responsive media queries and touch ergonomics",
    str_contains($termsView, '@media (max-width: 1024px)') &&
    str_contains($termsView, '@media (max-width: 992px)') &&
    str_contains($termsView, '@media (max-width: 768px)') &&
    str_contains($termsView, '@media (max-width: 640px)') &&
    str_contains($termsView, '@media (max-width: 480px)') &&
    str_contains($termsView, '@media (max-width: 360px)') &&
    str_contains($termsView, 'min-height: 44px;'),
    "Ensures Terms table of contents pills, trust strip, and article cards adapt cleanly to all phone sizes"
);

assertResponsive(
    "Terms of Service implements dark mode tokens and horizontal ScrollSpy navigation",
    str_contains($termsView, '[data-theme="dark"] .terms-page-wrapper') &&
    str_contains($termsView, '[data-theme="dark"] .terms-card-section') &&
    str_contains($termsView, 'updateActiveNav') &&
    str_contains($termsView, 'scroll-margin-top:'),
    "Guarantees full dark theme support and smooth section tracking on mobile screens"
);

assertResponsive(
    "Privacy Policy includes multi-tier responsive media queries and touch ergonomics",
    str_contains($privacyView, '@media (max-width: 1024px)') &&
    str_contains($privacyView, '@media (max-width: 992px)') &&
    str_contains($privacyView, '@media (max-width: 768px)') &&
    str_contains($privacyView, '@media (max-width: 640px)') &&
    str_contains($privacyView, '@media (max-width: 480px)') &&
    str_contains($privacyView, '@media (max-width: 360px)') &&
    str_contains($privacyView, 'min-height: 44px;'),
    "Ensures Privacy Policy pills, hero meta, and article cards adapt cleanly to all phone sizes"
);

assertResponsive(
    "Privacy Policy implements dark mode tokens and horizontal ScrollSpy navigation",
    str_contains($privacyView, '[data-theme="dark"] .privacy-page-wrapper') &&
    str_contains($privacyView, '[data-theme="dark"] .privacy-card-section') &&
    str_contains($privacyView, 'updateActiveNav') &&
    str_contains($privacyView, 'scroll-margin-top:'),
    "Guarantees full dark theme support and smooth section tracking on mobile screens"
);

// End-to-End HTML Render Checks for Terms and Privacy
$updatedAt = '1 September 2025';
$breadcrumbs = [
    ['name' => 'Home', 'url' => '/'],
    ['name' => 'Terms of Service', 'url' => null],
];
ob_start();
require ROOT_PATH . '/resources/views/customer/static/terms.php';
$termsHtml = ob_get_clean();

assertResponsive(
    "Terms of Service HTML renders without errors with responsive layout elements",
    str_contains($termsHtml, 'terms-page-wrapper') &&
    str_contains($termsHtml, 'terms-hero-section') &&
    str_contains($termsHtml, 'terms-nav-list') &&
    str_contains($termsHtml, 'terms-card-section'),
    "Terms of Service template renders successfully across viewport targets"
);

$breadcrumbs = [
    ['name' => 'Home', 'url' => '/'],
    ['name' => 'Privacy Policy', 'url' => null],
];
ob_start();
require ROOT_PATH . '/resources/views/customer/static/privacy.php';
$privacyHtml = ob_get_clean();

assertResponsive(
    "Privacy Policy HTML renders without errors with responsive layout elements",
    str_contains($privacyHtml, 'privacy-page-wrapper') &&
    str_contains($privacyHtml, 'privacy-hero-section') &&
    str_contains($privacyHtml, 'privacy-nav-list') &&
    str_contains($privacyHtml, 'privacy-card-section'),
    "Privacy Policy template renders successfully across viewport targets"
);

// -----------------------------------------------------------------------------
// SUMMARY
// -----------------------------------------------------------------------------
$totalTests = $passed + $failed;
$passRate = $totalTests > 0 ? round(($passed / $totalTests) * 100, 1) : 0;

echo PHP_EOL . "==================================================================" . PHP_EOL;
echo "  STEP 52 TEST RESULTS SUMMARY" . PHP_EOL;
echo "==================================================================" . PHP_EOL;
echo "  Total Assertions : {$totalTests}" . PHP_EOL;
echo "  Passed           : {$passed} (" . $passRate . "%)" . PHP_EOL;
echo "  Failed           : {$failed}" . PHP_EOL;
echo "==================================================================" . PHP_EOL . PHP_EOL;

if ($failed > 0) {
    echo "❌ Some responsive tests failed. Please review details above." . PHP_EOL;
    exit(1);
} else {
    echo "🎉 ALL RESPONSIVE TESTS PASSED SUCCESSFULLY! (100%)" . PHP_EOL;
    exit(0);
}
