<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- SEO, Canonical, Open Graph & Search Console (PRD Sections 104, 107 & Step 41) -->
    <?php
    $seoPayload = array_merge([
        'title' => $pageTitle ?? null,
        'description' => $metaDescription ?? null,
        'canonical' => $canonicalUrl ?? null,
        'image' => $ogImage ?? null,
        'type' => $ogType ?? 'website',
        'robots' => $robotsMeta ?? null,
    ], $seoData ?? []);

    $activeSchemas = $jsonLdSchemas ?? [];
    if (empty($activeSchemas) && function_exists('seo')) {
        $activeSchemas = [
            seo()->generateWebSiteSchema(),
            seo()->generateOrganizationSchema(),
        ];
    }
    ?>
    <?= function_exists('seo') ? seo()->renderHeadTags($seoPayload) : '<title>' . \App\Core\View::e($pageTitle ?? config('app.name', 'ubuyee')) . '</title><meta name="description" content="' . \App\Core\View::e($metaDescription ?? '') . '">' ?>
    <meta name="csrf-token" content="<?= csrf_token() ?>">
    <?php
        $siteFavicon = function_exists('setting') ? setting('site_favicon') : null;
        $favVer = time();
    ?>
    <link rel="icon" type="image/png" sizes="64x64" href="<?= \App\Core\View::e(!empty($siteFavicon) ? asset($siteFavicon) : asset('favicon.ico')) ?>?v=<?= $favVer ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= \App\Core\View::e(!empty($siteFavicon) ? asset($siteFavicon) : asset('favicon.ico')) ?>?v=<?= $favVer ?>">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= \App\Core\View::e(!empty($siteFavicon) ? asset($siteFavicon) : asset('favicon.ico')) ?>?v=<?= $favVer ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= \App\Core\View::e(!empty($siteFavicon) ? asset($siteFavicon) : asset('favicon.ico')) ?>?v=<?= $favVer ?>">
    <link rel="shortcut icon" href="<?= \App\Core\View::e(!empty($siteFavicon) ? asset($siteFavicon) : asset('favicon.ico')) ?>?v=<?= $favVer ?>">

    <!-- JSON-LD Structured Data (PRD Section 105 & Step 41) -->
    <?= function_exists('seo') ? seo()->renderJsonLd($activeSchemas) : '' ?>
    
    <!-- Preconnect & DNS-Prefetch for External Assets -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="dns-prefetch" href="https://fonts.googleapis.com">
    <link rel="dns-prefetch" href="https://fonts.gstatic.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800;900&display=swap">

    <!-- Global Design System Stylesheet -->
    <link rel="stylesheet" href="<?= asset('assets/css/main.css') ?>?v=<?= file_exists(ROOT_PATH . '/public/assets/css/main.css') ? filemtime(ROOT_PATH . '/public/assets/css/main.css') : '1.0' ?>">
    <link rel="stylesheet" href="<?= asset('assets/css/account.css') ?>?v=<?= file_exists(ROOT_PATH . '/public/assets/css/account.css') ? filemtime(ROOT_PATH . '/public/assets/css/account.css') : '1.0' ?>">
    
    <!-- Base URL Configuration for Client Routing & Assets -->
    <meta name="base-url" content="<?= base_path_url() ?>">
    <script>window.TechStoreBaseUrl = <?= json_encode(base_path_url()) ?>; window.NexoraBaseUrl = window.TechStoreBaseUrl; window.UbuyeeBaseUrl = window.TechStoreBaseUrl;</script>

    <!-- Optional Page Specific Styles -->
    <?php if (!empty($extraCss)): ?>
        <style><?= $extraCss ?></style>
    <?php endif; ?>

    <!-- Google Analytics GA4 (PRD Section 104 & Step 40) -->
    <?= function_exists('analytics') ? analytics()->renderHeadScript() : '' ?>

</head>
<body>
    <!-- Global Storefront Header -->
    <?php require ROOT_PATH . '/resources/views/partials/header.php'; ?>

    <!-- Main Content Slot -->
    <main id="main-content" tabindex="-1" style="flex: 1; display: flex; flex-direction: column; outline: none;">
        <?= $content ?? $slot ?? '' ?>
    </main>

    <!-- Global Storefront Footer -->
    <?php require ROOT_PATH . '/resources/views/partials/footer.php'; ?>

    <!-- Global Toast Container -->
    <div id="toast-container"></div>

    <!-- Global Floating WhatsApp Concierge Widget (PRD Section 102 & Worklog Step 39) -->
    <?php if (function_exists('whatsapp') && whatsapp()->isEnabled()): ?>
        <aside id="floating-whatsapp-widget" class="floating-whatsapp-wrap" aria-label="WhatsApp Support">
            <a 
                href="<?= \App\Core\View::e(whatsapp()->getGeneralSupportUrl()) ?>" 
                target="_blank" 
                rel="noopener noreferrer" 
                class="floating-whatsapp-btn"
                id="floating-whatsapp-link"
                title="Chat with <?= \App\Core\View::e(whatsapp()->getSupportName()) ?>"
                aria-label="Chat on WhatsApp"
            >
                <div class="whatsapp-pulse-ring"></div>
                <div class="whatsapp-icon-circle">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
                    </svg>
                </div>
                <span class="whatsapp-tooltip-pill">
                    <span class="online-indicator"></span>
                    <span>Chat on WhatsApp</span>
                </span>
            </a>
        </aside>

        <style>
        .floating-whatsapp-wrap {
            position: fixed;
            bottom: 28px;
            right: 28px;
            z-index: 998;
        }
        .floating-whatsapp-btn {
            display: flex;
            align-items: center;
            text-decoration: none;
            position: relative;
            cursor: pointer;
        }
        .whatsapp-icon-circle {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: #25D366;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 18px rgba(37, 211, 102, 0.45);
            transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.25s ease;
            position: relative;
            z-index: 2;
        }
        .whatsapp-pulse-ring {
            position: absolute;
            top: 0;
            left: 0;
            width: 52px;
            height: 52px;
            border-radius: 50%;
            border: 2px solid #25D366;
            animation: waPulse 2.4s infinite cubic-bezier(0.24, 0, 0.38, 1);
            opacity: 0.6;
            z-index: 1;
            pointer-events: none;
        }
        .whatsapp-tooltip-pill {
            position: absolute;
            right: 64px;
            background: rgba(15, 23, 42, 0.94);
            color: #FFFFFF;
            font-size: 12px;
            font-weight: 600;
            padding: 7px 14px;
            border-radius: 9999px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            white-space: nowrap;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.3);
            display: flex;
            align-items: center;
            gap: 6px;
            opacity: 0;
            transform: translateX(10px);
            transition: all 0.2s ease;
            pointer-events: none;
            backdrop-filter: blur(8px);
        }
        .online-indicator {
            width: 7px;
            height: 7px;
            background: #25D366;
            border-radius: 50%;
            box-shadow: 0 0 6px #25D366;
        }
        .floating-whatsapp-btn:hover .whatsapp-icon-circle {
            transform: scale(1.08);
            box-shadow: 0 6px 24px rgba(37, 211, 102, 0.6);
        }
        .floating-whatsapp-btn:hover .whatsapp-tooltip-pill {
            opacity: 1;
            transform: translateX(0);
        }
        @keyframes waPulse {
            0% { transform: scale(1); opacity: 0.8; }
            70% { transform: scale(1.4); opacity: 0; }
            100% { transform: scale(1.4); opacity: 0; }
        }
        @media (max-width: 768px) {
            .floating-whatsapp-wrap {
                bottom: 22px;
                right: 20px;
            }
            .whatsapp-icon-circle {
                width: 48px;
                height: 48px;
            }
            .whatsapp-pulse-ring {
                width: 48px;
                height: 48px;
            }
        }
        @media (max-width: 640px) {
            .floating-whatsapp-wrap {
                bottom: 18px;
                right: 16px;
            }
            .whatsapp-icon-circle {
                width: 46px;
                height: 46px;
            }
            .whatsapp-pulse-ring {
                width: 46px;
                height: 46px;
            }
        }
        </style>
    <?php endif; ?>

    <!-- Google Analytics Tracking Engine (Step 40) -->
    <script src="<?= asset('/assets/js/analytics.js') ?>" defer></script>

    <!-- Global Storefront JavaScript System -->
    <script src="<?= asset('assets/js/main.js') ?>?v=<?= file_exists(ROOT_PATH . '/public/assets/js/main.js') ? filemtime(ROOT_PATH . '/public/assets/js/main.js') : '1.0' ?>" defer></script>

    <!-- Customer Dashboard Interactive System (Toasts, Modals, Dropdowns) -->
    <script src="<?= asset('assets/js/account.js') ?>?v=<?= file_exists(ROOT_PATH . '/public/assets/js/account.js') ? filemtime(ROOT_PATH . '/public/assets/js/account.js') : '1.0' ?>" defer></script>

    <!-- Optional Page Specific Scripts -->
    <?php if (!empty($extraJs)): ?>
        <script><?= $extraJs ?></script>
    <?php endif; ?>
</body>
</html>

