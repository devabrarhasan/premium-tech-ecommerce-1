<div class="container" style="padding-top: 48px; padding-bottom: 80px;">
    
    <!-- Hero Title -->
    <div style="margin-bottom: 48px;">
        <div style="display: inline-flex; align-items: center; gap: 8px; background: var(--accent-light); color: #60A5FA; border: 1px solid var(--accent-border); padding: 4px 12px; border-radius: var(--radius-pill); font-size: 12px; font-weight: 600; margin-bottom: 12px;">
            <span style="width: 6px; height: 6px; border-radius: 50%; background: var(--accent-primary);"></span>
            Phase 05 &bull; Global Frontend System
        </div>
        <h1 class="display-title" style="margin-bottom: 12px;">
            Global Design System
        </h1>
        <p style="font-size: 17px; max-width: 680px;">
            Reusable Apple-tier UI components, typography hierarchy, responsive breakpoints, dynamic modals, and toast notifications.
        </p>
    </div>

    <!-- Active Responsive Breakpoint Indicator -->
    <div style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-md); padding: 14px 20px; margin-bottom: 40px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <span style="font-size: 18px;">📱</span>
            <span style="font-size: 13px; font-weight: 600; color: #FFF;">Active Viewport Breakpoint:</span>
            <span id="active-breakpoint-badge" class="badge badge-primary">Detecting...</span>
        </div>
        <div style="font-size: 12px; color: var(--text-muted);">
            Breakpoints: Mobile (&lt; 640px) &bull; Tablet (640px &ndash; 1024px) &bull; Desktop (&gt; 1024px)
        </div>
    </div>

    <!-- Section 1: Buttons System -->
    <section style="margin-bottom: 56px;">
        <h2 style="margin-bottom: 8px;">1. Button Components</h2>
        <p style="margin-bottom: 24px;">Configured with 10-12px radii, subtle glow elevations, and smooth cubic-bezier transitions.</p>

        <div style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 28px; display: flex; flex-direction: column; gap: 24px;">
            <!-- Variants -->
            <div>
                <div style="font-size: 12px; font-weight: 600; color: var(--text-muted); text-transform: uppercase; margin-bottom: 12px;">Style Variants</div>
                <div style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
                    <button type="button" class="btn btn-primary" onclick="window.Toast.success('Primary Button Clicked!')">Primary Button</button>
                    <button type="button" class="btn btn-secondary" onclick="window.Toast.info('Secondary Button Clicked!')">Secondary Button</button>
                    <button type="button" class="btn btn-outline" onclick="window.Toast.info('Outline Button Clicked!')">Outline Button</button>
                    <button type="button" class="btn btn-ghost" onclick="window.Toast.info('Ghost Button Clicked!')">Ghost Button</button>
                    <button type="button" class="btn btn-danger" onclick="window.Toast.error('Danger Action Triggered!')">Danger Button</button>
                    <button type="button" class="btn btn-primary disabled" disabled>Disabled State</button>
                </div>
            </div>

            <!-- Sizes -->
            <div>
                <div style="font-size: 12px; font-weight: 600; color: var(--text-muted); text-transform: uppercase; margin-bottom: 12px;">Size Hierarchy</div>
                <div style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
                    <button type="button" class="btn btn-primary btn-sm">Small (.btn-sm)</button>
                    <button type="button" class="btn btn-primary">Medium (Default)</button>
                    <button type="button" class="btn btn-primary btn-lg">Large (.btn-lg)</button>
                    <button type="button" class="btn btn-secondary btn-icon" title="Icon Only">⚡</button>
                    <button type="button" class="btn btn-secondary btn-icon btn-sm" title="Small Icon">🔍</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 2: Form Inputs & Controls -->
    <section style="margin-bottom: 56px;">
        <h2 style="margin-bottom: 8px;">2. Inputs &amp; Form Controls</h2>
        <p style="margin-bottom: 24px;">Inputs feature high-contrast surfaces, 10-12px radii, and electric blue active glow rings.</p>

        <div style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 28px;">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">
                <div class="form-group">
                    <label class="form-label">Standard Text Input</label>
                    <input type="text" class="form-input" placeholder="e.g. Space Black MacBook Pro">
                </div>

                <div class="form-group">
                    <label class="form-label">Input with Icon Prefix</label>
                    <div class="input-with-icon">
                        <span class="input-icon">🔍</span>
                        <input type="text" class="form-input" placeholder="Search devices by specs...">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Select Dropdown</label>
                    <select class="form-select">
                        <option value="">Choose Category</option>
                        <option value="laptops">Pro Laptops</option>
                        <option value="smartphones">Flagship Phones</option>
                        <option value="audio">Studio Headphones</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Validation Error State</label>
                    <input type="text" class="form-input form-input-error" value="invalid-email-address">
                    <span class="form-error-msg">⚠️ Please enter a valid email address.</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 3: Badges Component -->
    <section style="margin-bottom: 56px;">
        <h2 style="margin-bottom: 8px;">3. Badges &amp; Status Tags</h2>
        <p style="margin-bottom: 24px;">Pill badges for discounts, stock indicators, and categorical tags.</p>

        <div style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 28px; display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
            <span class="badge badge-primary">Primary Tag</span>
            <span class="badge badge-success">✓ In Stock</span>
            <span class="badge badge-warning">⚠️ Low Stock (3 Left)</span>
            <span class="badge badge-danger">🔴 Out of Stock</span>
            <span class="badge badge-danger">-25% OFF</span>
            <span class="badge badge-neutral">1 Year AppleCare</span>
        </div>
    </section>

    <!-- Section 4: Product Cards Grid -->
    <section style="margin-bottom: 56px;">
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
            <div>
                <h2>4. Reusable Product Cards</h2>
                <p>Card UI featuring image hover zoom, floating badges, interactive action triggers, and stock indicators.</p>
            </div>
            <span class="badge badge-primary">Responsive 3-Column Grid</span>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 24px;">
            <!-- Card 1: Sample Laptop -->
            <?php
                $demoProduct1 = [
                    'id' => 101,
                    'name' => 'MacBook Pro 16" M3 Max (36GB / 1TB)',
                    'slug' => 'macbook-pro-16-m3-max',
                    'brand_name' => 'Apple',
                    'price' => 3499.00,
                    'sale_price' => 3199.00,
                    'stock' => 12,
                    'rating' => 5.0,
                    'reviews_count' => 42,
                    'is_featured' => 1,
                    'thumbnail' => '',
                ];
                $product = $demoProduct1;
                require ROOT_PATH . '/resources/views/components/product-card.php';
            ?>

            <!-- Card 2: Sample Phone -->
            <?php
                $demoProduct2 = [
                    'id' => 102,
                    'name' => 'Sony WH-1000XM5 Studio Noise Cancelling',
                    'slug' => 'sony-wh-1000xm5',
                    'brand_name' => 'Sony',
                    'price' => 399.00,
                    'sale_price' => null,
                    'stock' => 4,
                    'low_stock_threshold' => 5,
                    'rating' => 4.8,
                    'reviews_count' => 88,
                    'is_bestseller' => 1,
                    'thumbnail' => '',
                ];
                $product = $demoProduct2;
                require ROOT_PATH . '/resources/views/components/product-card.php';
            ?>

            <!-- Card 3: Out of Stock Device -->
            <?php
                $demoProduct3 = [
                    'id' => 103,
                    'name' => 'NVIDIA GeForce RTX 5090 Founders Edition',
                    'slug' => 'nvidia-rtx-5090',
                    'brand_name' => 'NVIDIA',
                    'price' => 1999.00,
                    'sale_price' => null,
                    'stock' => 0,
                    'rating' => 4.9,
                    'reviews_count' => 15,
                    'thumbnail' => '',
                ];
                $product = $demoProduct3;
                require ROOT_PATH . '/resources/views/components/product-card.php';
            ?>
        </div>
    </section>

    <!-- Section 5: Modals & Toasts Interactive Demo -->
    <section style="margin-bottom: 56px;">
        <h2 style="margin-bottom: 8px;">5. Dynamic Modal &amp; Toast System</h2>
        <p style="margin-bottom: 24px;">Integrated accessible modal dialogs and notification toasts.</p>

        <div style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 28px; display: flex; flex-direction: column; gap: 20px;">
            <div>
                <div style="font-size: 13px; font-weight: 600; color: #FFF; margin-bottom: 12px;">Trigger Notification Toasts:</div>
                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <button type="button" class="btn btn-secondary btn-sm" onclick="window.Toast.success('Cart updated: Item added successfully!')">✓ Toast Success</button>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="window.Toast.error('Network Error: Unable to sync wishlist.')">✕ Toast Error</button>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="window.Toast.warning('Warning: Low inventory on this configuration.')">⚠️ Toast Warning</button>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="window.Toast.info('Pro Tip: Press ESC anytime to close modals.')">ℹ️ Toast Info</button>
                </div>
            </div>

            <div style="border-top: 1px solid var(--color-border); padding-top: 20px;">
                <div style="font-size: 13px; font-weight: 600; color: #FFF; margin-bottom: 12px;">Trigger Modal Dialog:</div>
                <button type="button" class="btn btn-primary" onclick="window.Modal.open('demo-modal')">
                    Open Interactive Modal
                </button>
            </div>
        </div>
    </section>

    <!-- Section 6: Loading States & Skeletons -->
    <section style="margin-bottom: 56px;">
        <h2 style="margin-bottom: 8px;">6. Loading &amp; Skeleton States</h2>
        <p style="margin-bottom: 24px;">Smooth pulsing gradient skeletons prevent cumulative layout shift during asynchronous content retrieval.</p>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 24px;">
            <div style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 20px;">
                <div class="skeleton" style="width: 100%; aspect-ratio: 1/1; margin-bottom: 16px;"></div>
                <div class="skeleton" style="width: 35%; height: 12px; margin-bottom: 10px;"></div>
                <div class="skeleton" style="width: 85%; height: 18px; margin-bottom: 12px;"></div>
                <div class="skeleton" style="width: 50%; height: 14px; margin-bottom: 20px;"></div>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div class="skeleton" style="width: 30%; height: 22px;"></div>
                    <div class="skeleton" style="width: 35%; height: 32px; border-radius: var(--radius-md);"></div>
                </div>
            </div>

            <div style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 28px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                <div class="spinner" style="margin-bottom: 16px;"></div>
                <div style="font-size: 13px; font-weight: 600; color: var(--text-primary);">Processing Hardware Configuration...</div>
                <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">Synchronizing inventory reservations</div>
            </div>
        </div>
    </section>

    <!-- Section 7: Breadcrumbs & Pagination -->
    <section style="margin-bottom: 56px;">
        <h2 style="margin-bottom: 8px;">7. Breadcrumbs &amp; Pagination</h2>
        <p style="margin-bottom: 24px;">Accessible navigation trails and numbered pagination controls.</p>

        <div style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 28px;">
            <div style="margin-bottom: 24px;">
                <div style="font-size: 12px; font-weight: 600; color: var(--text-muted); text-transform: uppercase; margin-bottom: 12px;">Breadcrumbs Navigation Trail</div>
                <?php
                    $items = [
                        ['title' => 'Home', 'url' => '/'],
                        ['title' => 'Catalog', 'url' => '/products'],
                        ['title' => 'Pro Laptops', 'url' => '/products?category=laptops'],
                        ['title' => 'MacBook Pro 16" M3 Max'],
                    ];
                    require ROOT_PATH . '/resources/views/components/breadcrumbs.php';
                ?>
            </div>

            <div style="border-top: 1px solid var(--color-border); padding-top: 24px;">
                <div style="font-size: 12px; font-weight: 600; color: var(--text-muted); text-transform: uppercase; margin-bottom: 8px; text-align: center;">Pagination Controls</div>
                <?php
                    $currentPage = 3;
                    $totalPages = 8;
                    $baseUrl = '/design-system';
                    $queryParams = [];
                    require ROOT_PATH . '/resources/views/components/pagination.php';
                ?>
            </div>
        </div>
    </section>

    <!-- Section 8: Empty State & Error State -->
    <section>
        <h2 style="margin-bottom: 8px;">8. Empty &amp; Error States</h2>
        <p style="margin-bottom: 24px;">Clear visual communication for zero results, empty carts, and unexpected boundaries.</p>

        <div style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 28px;">
            <?php
                $icon = '🛒';
                $title = 'Your Tech Cart is Empty';
                $message = 'Explore our collection of flagship laptops, smartphones, and accessories to find your next machine.';
                $actionText = 'Explore Catalog';
                $actionUrl = '/products';
                require ROOT_PATH . '/resources/views/components/empty-state.php';
            ?>
        </div>
    </section>

</div>

<!-- Interactive Demo Modal Component -->
<?php
    $modalId = 'demo-modal';
    $title = 'Hardware Specification Quick View';
    $size = 'md';
    $body = '
        <div style="display: flex; gap: 16px; margin-bottom: 16px;">
            <div style="width: 80px; height: 80px; border-radius: 8px; background: #181C24; display: flex; align-items: center; justify-content: center; font-size: 32px;">
                💻
            </div>
            <div>
                <h4 style="color: #FFF; margin-bottom: 4px;">MacBook Pro 16-inch M3 Max</h4>
                <div style="font-size: 13px; color: var(--accent-primary); font-weight: 700;">$3,199.00</div>
                <div style="font-size: 12px; color: var(--text-secondary); margin-top: 4px;">16-core CPU, 40-core GPU, 48GB Unified Memory</div>
            </div>
        </div>
        <p style="font-size: 13px; color: var(--text-secondary); line-height: 1.6;">
            The liquid retina XDR display delivers 1600 nits peak brightness for HDR content. Up to 22 hours of battery life.
        </p>
    ';
    $footer = '
        <button type="button" class="btn btn-secondary" onclick="window.Modal.close(\'demo-modal\')">Close</button>
        <button type="button" class="btn btn-primary" onclick="window.Toast.success(\'Added to cart from modal!\'); window.Modal.close(\'demo-modal\');">Add to Cart</button>
    ';
    require ROOT_PATH . '/resources/views/components/modal.php';
?>

<script>
    // Viewport Breakpoint Detector
    function updateBreakpoint() {
        const w = window.innerWidth;
        const badge = document.getElementById('active-breakpoint-badge');
        if (!badge) return;

        if (w < 640) {
            badge.innerText = `Mobile (${w}px)`;
            badge.className = 'badge badge-danger';
        } else if (w <= 1024) {
            badge.innerText = `Tablet (${w}px)`;
            badge.className = 'badge badge-warning';
        } else {
            badge.innerText = `Desktop (${w}px)`;
            badge.className = 'badge badge-success';
        }
    }

    window.addEventListener('resize', updateBreakpoint);
    document.addEventListener('DOMContentLoaded', updateBreakpoint);
    updateBreakpoint();
</script>
