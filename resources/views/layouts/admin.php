<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= \App\Core\View::e($pageTitle ?? 'Admin Console') ?></title>
    <meta name="csrf-token" content="<?= csrf_token() ?>">
    <meta name="base-url" content="<?= base_path_url() ?>">
    <script>window.TechStoreBaseUrl = <?= json_encode(base_path_url()) ?>;</script>
    <style>
        :root {
            --admin-bg: #090B0E;
            --admin-sidebar: #0E1117;
            --admin-surface: #141820;
            --admin-border: #1E232F;
            --admin-text: #E6EDF3;
            --admin-muted: #7D8590;
            --admin-accent: #2563EB;
            --admin-accent-hover: #1D4ED8;
            --admin-danger: #EF4444;
            --admin-success: #10B981;
            --admin-warning: #F59E0B;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Inter", sans-serif;
            background-color: var(--admin-bg);
            color: var(--admin-text);
            display: flex;
            min-height: 100vh;
            font-size: 14px;
        }
        .sidebar {
            width: 260px;
            background-color: var(--admin-sidebar);
            border-right: 1px solid var(--admin-border);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }
        .sidebar-header {
            height: 60px;
            display: flex;
            align-items: center;
            padding: 0 20px;
            border-bottom: 1px solid var(--admin-border);
            gap: 10px;
        }
        .sidebar-header strong {
            font-size: 16px;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: #FFF;
        }
        .sidebar-badge {
            font-size: 10px;
            background: rgba(37, 99, 235, 0.2);
            color: #60A5FA;
            border: 1px solid rgba(37, 99, 235, 0.4);
            padding: 2px 6px;
            border-radius: 4px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .sidebar-nav {
            padding: 16px 12px;
            overflow-y: auto;
            flex: 1;
        }
        .nav-group-title {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--admin-muted);
            padding: 12px 12px 6px;
            font-weight: 600;
        }
        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 12px;
            color: #C9D1D9;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            transition: background 0.15s, color 0.15s;
            margin-bottom: 2px;
        }
        .nav-item:hover {
            background: rgba(255, 255, 255, 0.05);
            color: #FFF;
        }
        .nav-item.active {
            background: var(--admin-accent);
            color: #FFF;
        }
        .main-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }
        .topbar {
            height: 60px;
            background: var(--admin-sidebar);
            border-bottom: 1px solid var(--admin-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
        }
        .admin-user {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .admin-role {
            font-size: 11px;
            background: rgba(16, 185, 129, 0.15);
            color: var(--admin-success);
            padding: 2px 8px;
            border-radius: 9999px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .content {
            padding: 28px;
            flex: 1;
            overflow-y: auto;
        }
        /* Responsive table utility */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        /* Sidebar toggle button (hidden on desktop) */
        .admin-sidebar-toggle {
            display: none;
            background: none;
            border: 1px solid var(--admin-border);
            color: var(--admin-text);
            padding: 6px 10px;
            border-radius: 6px;
            cursor: pointer;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            margin-right: 12px;
            transition: background 0.15s;
        }
        .admin-sidebar-toggle:hover {
            background: rgba(255, 255, 255, 0.08);
        }

        /* Mobile Backdrop Overlay */
        .admin-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.75);
            z-index: 999;
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
        }

        /* Responsive Breakpoints */
        @media (max-width: 991px) {
            .admin-sidebar-toggle {
                display: inline-flex;
            }
            .sidebar {
                position: fixed;
                top: 0;
                bottom: 0;
                left: -270px;
                z-index: 1000;
                box-shadow: 0 0 30px rgba(0, 0, 0, 0.8);
                transition: left 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            }
            .sidebar.open {
                left: 0;
            }
            .admin-backdrop.active {
                display: block;
            }
            .topbar {
                padding: 0 16px;
            }
            .content {
                padding: 18px 16px;
            }
        }

        @media (max-width: 640px) {
            .topbar-date {
                display: none;
            }
            .admin-user strong {
                display: none;
            }
        }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-header">
            <strong><?= \App\Core\View::e(config('app.name', 'TechStore')) ?></strong>
            <span class="sidebar-badge">Admin</span>
        </div>
        <?php
            $currentUri = parse_url($_SERVER['REQUEST_URI'] ?? '/admin/dashboard', PHP_URL_PATH) ?: '/admin/dashboard';
        ?>
        <nav class="sidebar-nav">
            <a href="<?= url('/admin/dashboard') ?>" class="nav-item <?= $currentUri === '/admin/dashboard' || $currentUri === '/admin' ? 'active' : '' ?>">
                <span>📊</span> Dashboard
            </a>

            <div class="nav-group-title">Catalog</div>
            <a href="<?= url('/admin/products') ?>" class="nav-item <?= str_starts_with($currentUri, '/admin/products') ? 'active' : '' ?>"><span>📦</span> Products</a>
            <a href="<?= url('/admin/categories') ?>" class="nav-item <?= str_starts_with($currentUri, '/admin/categories') ? 'active' : '' ?>"><span>📁</span> Categories</a>
            <a href="<?= url('/admin/brands') ?>" class="nav-item <?= str_starts_with($currentUri, '/admin/brands') ? 'active' : '' ?>"><span>🏷️</span> Brands</a>
            <a href="<?= url('/admin/specifications') ?>" class="nav-item <?= str_starts_with($currentUri, '/admin/specifications') ? 'active' : '' ?>"><span>⚙️</span> Specifications</a>

            <div class="nav-group-title">Commerce</div>
            <a href="<?= url('/admin/orders') ?>" class="nav-item <?= str_starts_with($currentUri, '/admin/orders') ? 'active' : '' ?>"><span>🛒</span> Orders</a>
            <a href="<?= url('/admin/inventory') ?>" class="nav-item <?= str_starts_with($currentUri, '/admin/inventory') ? 'active' : '' ?>"><span>📈</span> Inventory</a>
            <a href="<?= url('/admin/coupons') ?>" class="nav-item <?= str_starts_with($currentUri, '/admin/coupons') ? 'active' : '' ?>"><span>🎟️</span> Coupons</a>
            <a href="<?= url('/admin/promotions') ?>" class="nav-item <?= str_starts_with($currentUri, '/admin/promotions') ? 'active' : '' ?>"><span>⚡</span> Promotions</a>

            <div class="nav-group-title">Customers</div>
            <a href="<?= url('/admin/customers') ?>" class="nav-item <?= str_starts_with($currentUri, '/admin/customers') ? 'active' : '' ?>"><span>👥</span> Customers</a>
            <a href="<?= url('/admin/reviews') ?>" class="nav-item <?= str_starts_with($currentUri, '/admin/reviews') ? 'active' : '' ?>"><span>⭐</span> Reviews</a>
            <a href="<?= url('/admin/notifications') ?>" class="nav-item"><span>🔔</span> Notifications</a>

            <div class="nav-group-title">Content &amp; SEO</div>
            <a href="<?= url('/admin/homepage') ?>" class="nav-item <?= str_starts_with($currentUri, '/admin/homepage') ? 'active' : '' ?>"><span>🏠</span> Homepage CMS</a>
            <a href="<?= url('/admin/banners') ?>" class="nav-item <?= str_starts_with($currentUri, '/admin/banners') ? 'active' : '' ?>"><span>🖼️</span> Banners</a>

            <div class="nav-group-title">System</div>
            <a href="<?= url('/admin/email-logs') ?>" class="nav-item <?= str_starts_with($currentUri, '/admin/email-logs') ? 'active' : '' ?>"><span>✉️</span> Email Logs</a>
            <a href="<?= url('/admin/analytics') ?>" class="nav-item <?= str_starts_with($currentUri, '/admin/analytics') ? 'active' : '' ?>"><span>📈</span> Analytics</a>
            <a href="<?= url('/admin/reports') ?>" class="nav-item <?= str_starts_with($currentUri, '/admin/reports') ? 'active' : '' ?>"><span>📑</span> Reports</a>
            <a href="<?= url('/admin/settings') ?>" class="nav-item <?= str_starts_with($currentUri, '/admin/settings') ? 'active' : '' ?>"><span>⚙️</span> Settings</a>
        </nav>
    </aside>

    <div class="main-wrapper">
        <header class="topbar">
            <div style="display: flex; align-items: center;">
                <button type="button" class="admin-sidebar-toggle" id="admin-sidebar-toggle" aria-label="Toggle Navigation Menu">
                    <span>☰</span>
                </button>
                <div class="topbar-date" style="font-size: 13px; color: var(--admin-muted);">
                    <?= date('l, d F Y') ?>
                </div>
            </div>
            <div class="admin-user">
                <span class="admin-role"><?= \App\Core\View::e(\App\Core\Session::get('admin_role', 'admin')) ?></span>
                <strong style="color: var(--admin-text);"><?= \App\Core\View::e(\App\Core\Session::get('admin_name', 'Admin')) ?></strong>
                <form action="<?= url('/admin/logout') ?>" method="POST" style="margin: 0;">
                    <?= csrf_field() ?>
                    <button type="submit" style="background: none; border: 1px solid var(--admin-border); color: var(--admin-muted); padding: 6px 12px; border-radius: 6px; font-size: 12px; cursor: pointer; transition: color 0.2s;" onmouseover="this.style.color='#EF4444'" onmouseout="this.style.color='var(--admin-muted)'">
                        Sign Out
                    </button>
                </form>
            </div>
        </header>

        <main class="content">
            <?= $content ?? $slot ?? '' ?>
        </main>
    </div>

    <!-- Admin Mobile Drawer Backdrop -->
    <div class="admin-backdrop" id="admin-backdrop"></div>

    <script>
        (function() {
            const toggle = document.getElementById('admin-sidebar-toggle');
            const sidebar = document.querySelector('.sidebar');
            const backdrop = document.getElementById('admin-backdrop');

            function openSidebar() {
                if (sidebar) sidebar.classList.add('open');
                if (backdrop) backdrop.classList.add('active');
                document.body.style.overflow = 'hidden';
            }

            function closeSidebar() {
                if (sidebar) sidebar.classList.remove('open');
                if (backdrop) backdrop.classList.remove('active');
                document.body.style.overflow = '';
            }

            if (toggle) {
                toggle.addEventListener('click', function(e) {
                    e.stopPropagation();
                    if (sidebar && sidebar.classList.contains('open')) {
                        closeSidebar();
                    } else {
                        openSidebar();
                    }
                });
            }

            if (backdrop) {
                backdrop.addEventListener('click', closeSidebar);
            }

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') closeSidebar();
            });

            // Auto rewrite links and form actions if in subdirectory
            const base = window.TechStoreBaseUrl;
            if (base) {
                document.addEventListener('click', function(e) {
                    const link = e.target.closest('a[href^="/"]');
                    if (link) {
                        const href = link.getAttribute('href');
                        if (href && href.startsWith('/') && !href.startsWith('//') && !href.startsWith(base)) {
                            link.setAttribute('href', base + href);
                        }
                    }
                }, true);

                document.addEventListener('submit', function(e) {
                    const form = e.target;
                    if (form) {
                        const action = form.getAttribute('action');
                        if (action && action.startsWith('/') && !action.startsWith('//') && !action.startsWith(base)) {
                            form.setAttribute('action', base + action);
                        }
                    }
                }, true);
            }
        })();
    </script>
</body>
</html>
