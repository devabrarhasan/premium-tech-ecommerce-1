<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= \App\Core\View::e($pageTitle ?? 'Admin Console') ?></title>
    <meta name="csrf-token" content="<?= csrf_token() ?>">
    <?php
        $adminFavicon = function_exists('setting') ? setting('site_favicon') : null;
        $favVer = time();

        $adminNotifRepo = new \App\Repositories\NotificationRepository();
        $adminRecentNotifs = [];
        $adminUnreadNotifs = 0;
        try {
            $adminRecentNotifs = $adminNotifRepo->getRecentForAdmin(3);
            $adminUnreadNotifs = $adminNotifRepo->getUnreadCountAdmin();
        } catch (\Throwable $e) {}
    ?>
    <link rel="icon" type="image/png" sizes="64x64" href="<?= \App\Core\View::e(!empty($adminFavicon) ? asset($adminFavicon) : asset('favicon.ico')) ?>?v=<?= $favVer ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= \App\Core\View::e(!empty($adminFavicon) ? asset($adminFavicon) : asset('favicon.ico')) ?>?v=<?= $favVer ?>">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= \App\Core\View::e(!empty($adminFavicon) ? asset($adminFavicon) : asset('favicon.ico')) ?>?v=<?= $favVer ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= \App\Core\View::e(!empty($adminFavicon) ? asset($adminFavicon) : asset('favicon.ico')) ?>?v=<?= $favVer ?>">
    <link rel="shortcut icon" href="<?= \App\Core\View::e(!empty($adminFavicon) ? asset($adminFavicon) : asset('favicon.ico')) ?>?v=<?= $favVer ?>">
    <meta name="base-url" content="<?= base_path_url() ?>">
    <script>window.TechStoreBaseUrl = <?= json_encode(base_path_url()) ?>; window.NexoraBaseUrl = window.TechStoreBaseUrl; window.UbuyeeBaseUrl = window.TechStoreBaseUrl;</script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --admin-bg: #F8FAFC;
            --admin-sidebar: #FFFFFF;
            --admin-surface: #FFFFFF;
            --admin-border: #E2E8F0;
            --admin-border-light: #F1F5F9;
            --admin-text: #0F172A;
            --admin-muted: #64748B;
            --admin-accent: #F97316;
            --admin-accent-hover: #EA580C;
            --admin-danger: #EF4444;
            --admin-success: #10B981;
            --admin-warning: #F59E0B;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--admin-bg);
            color: var(--admin-text);
            display: flex;
            min-height: 100vh;
            font-size: 13.5px;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }
        .sidebar {
            width: 260px;
            background-color: var(--admin-sidebar);
            border-right: 1px solid var(--admin-border);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            box-shadow: 1px 0 4px rgba(15, 23, 42, 0.03);
            z-index: 50;
        }
        .sidebar-header {
            height: 68px;
            display: flex;
            align-items: center;
            padding: 0 20px;
            border-bottom: 1px solid var(--admin-border);
            gap: 12px;
            background-color: #FFFFFF;
        }
        .sidebar-brand-logo {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, #F97316 0%, #EA580C 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FFFFFF;
            box-shadow: 0 4px 10px rgba(249, 115, 22, 0.25);
            flex-shrink: 0;
        }
        .sidebar-brand-text {
            display: flex;
            flex-direction: column;
        }
        .sidebar-brand-title {
            font-size: 15px;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: #0F172A;
            line-height: 1.2;
        }
        .sidebar-badge {
            font-size: 10px;
            background: #FFF7ED;
            color: #EA580C;
            border: 1px solid #FFEDD5;
            padding: 1px 6px;
            border-radius: 4px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            align-self: flex-start;
            margin-top: 2px;
        }
        .sidebar-nav {
            padding: 16px 12px;
            overflow-y: auto;
            flex: 1;
        }
        .nav-group-title {
            font-size: 10.5px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #94A3B8;
            padding: 14px 12px 6px;
            font-weight: 700;
        }
        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 9.5px 12px;
            color: #475569;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            font-size: 13.5px;
            border: 1px solid transparent;
            border-left: 3.5px solid transparent;
            transition: all 0.15s ease;
            margin-bottom: 2px;
        }
        .nav-item svg {
            color: #64748B;
            transition: color 0.15s ease, transform 0.15s ease;
            flex-shrink: 0;
        }
        .nav-item:hover {
            background: #F8FAFC;
            color: #0F172A;
            border-color: #E2E8F0;
            border-left-color: #CBD5E1;
            transform: translateX(2px);
        }
        .nav-item:hover svg {
            color: #F97316;
        }
        .nav-item.active {
            background: #FFF7ED !important;
            color: #EA580C !important;
            border: 1px solid #FFEDD5 !important;
            border-left: 3.5px solid #F97316 !important;
            font-weight: 600 !important;
            box-shadow: 0 1px 3px rgba(249, 115, 22, 0.08) !important;
        }
        .nav-item.active svg {
            color: #EA580C !important;
            stroke: #EA580C !important;
            transform: none !important;
        }

        /* Sidebar User Footer Card */
        .sidebar-footer {
            padding: 14px 16px;
            border-top: 1px solid var(--admin-border);
            background: #FAFAFC;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .sidebar-user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #FFF7ED;
            border: 1.5px solid #FFEDD5;
            color: #EA580C;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12.5px;
            font-weight: 700;
            flex-shrink: 0;
        }
        .sidebar-user-info {
            flex: 1;
            min-width: 0;
        }
        .sidebar-user-name {
            font-size: 12.5px;
            font-weight: 600;
            color: #0F172A;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            line-height: 1.2;
        }
        .sidebar-user-role {
            font-size: 11px;
            color: #059669;
            display: flex;
            align-items: center;
            gap: 5px;
            margin-top: 2px;
            font-weight: 600;
        }
        .sidebar-user-role .status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #10B981;
            box-shadow: 0 0 6px #10B981;
        }

        .main-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
            background-color: var(--admin-bg);
        }
        .topbar {
            height: 68px;
            background: #FFFFFF;
            border-bottom: 1px solid var(--admin-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
            position: sticky;
            top: 0;
            z-index: 40;
        }
        .topbar-left {
            display: flex;
            align-items: center;
            gap: 16px;
            flex: 1;
            max-width: 500px;
        }
        .topbar-search {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            padding: 7px 14px;
            width: 100%;
            position: relative;
            transition: all 0.2s ease;
        }
        .topbar-search:focus-within {
            background: #FFFFFF;
            border-color: #F97316;
            box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.15);
        }
        .topbar-search svg {
            color: #94A3B8;
            flex-shrink: 0;
        }
        .topbar-search input {
            border: none !important;
            background: transparent !important;
            padding: 0 !important;
            box-shadow: none !important;
            font-size: 13px;
            color: #0F172A;
            width: 100%;
            outline: none !important;
        }
        .topbar-search input::placeholder {
            color: #94A3B8;
        }
        .admin-search-dropdown {
            position: absolute;
            top: calc(100% + 8px);
            left: 0;
            right: 0;
            min-width: 380px;
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            box-shadow: 0 16px 36px -4px rgba(15, 23, 42, 0.14), 0 4px 12px -2px rgba(15, 23, 42, 0.05);
            padding: 6px;
            z-index: 1000;
            max-height: 440px;
            overflow-y: auto;
        }
        .search-drop-header {
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #94A3B8;
            padding: 7px 10px 4px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .search-drop-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8.5px 10px;
            border-radius: 8px;
            text-decoration: none;
            color: #334155;
            font-size: 13px;
            font-weight: 500;
            border: 1px solid transparent;
            transition: background 0.1s ease, border-color 0.1s ease, color 0.1s ease;
            cursor: pointer;
            margin-bottom: 2px;
        }
        .search-drop-item:hover,
        .search-drop-item.selected {
            background: #FFF7ED !important;
            color: #EA580C !important;
            border-color: #FFEDD5 !important;
        }
        .search-drop-item.selected .search-drop-title,
        .search-drop-item:hover .search-drop-title {
            color: #EA580C !important;
        }
        .search-drop-item.selected .search-drop-icon,
        .search-drop-item:hover .search-drop-icon {
            background: #F97316 !important;
            color: #FFFFFF !important;
        }
        .search-drop-item.selected .search-drop-icon svg,
        .search-drop-item:hover .search-drop-icon svg {
            color: #FFFFFF !important;
            stroke: #FFFFFF !important;
        }
        .search-drop-item.selected .search-drop-arrow,
        .search-drop-item:hover .search-drop-arrow {
            color: #EA580C !important;
            transform: translateX(2px);
        }
        .search-drop-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: #F1F5F9;
            color: #64748B;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            flex-shrink: 0;
            transition: all 0.15s ease;
        }
        .search-drop-content {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }
        .search-drop-title {
            font-size: 13px;
            font-weight: 600;
            color: #0F172A;
            line-height: 1.3;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .search-drop-subtitle {
            font-size: 11px;
            color: #64748B;
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .search-drop-badge {
            font-size: 9.5px;
            font-weight: 700;
            padding: 1px 5px;
            border-radius: 4px;
            background: #F1F5F9;
            color: #475569;
            border: 1px solid #E2E8F0;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }
        .search-drop-arrow {
            font-size: 13px;
            color: #94A3B8;
            transition: transform 0.15s ease, color 0.15s ease;
            flex-shrink: 0;
        }
        .search-drop-hint-bar {
            padding: 7px 10px 4px;
            border-top: 1px solid #F1F5F9;
            margin-top: 4px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 10.5px;
            color: #94A3B8;
        }
        .search-drop-hint-bar kbd {
            font-family: inherit;
            font-size: 10px;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            padding: 1px 5px;
            border-radius: 4px;
            color: #64748B;
            font-weight: 600;
        }
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .btn-storefront {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            color: #334155;
            padding: 7px 14px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.15s ease;
        }
        .btn-storefront:hover {
            background: #FFF7ED;
            color: #EA580C;
            border-color: #FFEDD5;
        }

        /* Admin Topbar Notifications Dropdown */
        .admin-notif-wrap {
            position: relative;
        }
        .admin-notif-btn {
            position: relative;
            background: #FFFFFF;
            border: 1px solid var(--admin-border);
            color: #334155;
            width: 38px;
            height: 38px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.15s ease;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            padding: 0;
        }
        .admin-notif-btn:hover {
            background: #FFF7ED;
            color: #EA580C;
            border-color: #FED7AA;
        }
        .admin-notif-badge {
            position: absolute;
            top: -4px;
            right: -4px;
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
        }
        .admin-notif-dropdown {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            width: 360px;
            max-width: 92vw;
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.14), 0 2px 6px rgba(15, 23, 42, 0.04);
            z-index: 10000;
            display: none;
            overflow: hidden;
            animation: notifFadeIn 0.18s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes notifFadeIn {
            from { opacity: 0; transform: translateY(-6px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .admin-notif-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 16px;
            background: #F8FAFC;
            border-bottom: 1px solid #E2E8F0;
        }
        .admin-notif-all-btn {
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
        .admin-notif-all-btn:hover {
            background: #EA580C;
            color: #FFFFFF !important;
            border-color: #EA580C;
        }
        .admin-notif-close-btn {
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
        .admin-notif-close-btn:hover {
            background: #FEE2E2;
            border-color: #FCA5A5;
            color: #EF4444;
        }
        .admin-notif-list {
            max-height: 340px;
            overflow-y: auto;
        }
        .admin-notif-item {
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
        .admin-notif-item:hover {
            background: #F8FAFC;
        }
        .admin-notif-item.unread {
            background: #FFFBF7;
        }
        .admin-notif-item.unread:hover {
            background: #FFF7ED;
        }
        .admin-notif-icon-box {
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
        .admin-notif-icon-box.type-order {
            background: #EFF6FF;
            border-color: #DBEAFE;
            color: #2563EB;
        }
        .admin-notif-icon-box.type-payment {
            background: #ECFDF5;
            border-color: #D1FAE5;
            color: #059669;
        }
        .admin-notif-icon-box.type-stock {
            background: #FEF2F2;
            border-color: #FEE2E2;
            color: #DC2626;
        }
        .admin-notif-icon-box.type-review {
            background: #FAF5FF;
            border-color: #F3E8FF;
            color: #7C3AED;
        }
        .admin-notif-item-body {
            flex: 1;
            min-width: 0;
        }
        .admin-notif-item-title {
            font-size: 12.5px;
            font-weight: 700;
            color: #0F172A;
            margin-bottom: 3px;
            line-height: 1.3;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .admin-notif-item-msg {
            font-size: 11.5px;
            color: #64748B;
            margin-bottom: 4px;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .admin-notif-item-time {
            font-size: 10.5px;
            font-weight: 500;
            color: #94A3B8;
        }
        .admin-notif-unread-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #EA580C;
            flex-shrink: 0;
            margin-top: 5px;
            box-shadow: 0 0 6px rgba(234, 88, 12, 0.6);
        }
        .admin-notif-empty {
            padding: 32px 20px;
            text-align: center;
            color: #94A3B8;
            font-size: 13px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }
        .admin-notif-footer {
            padding: 10px 16px;
            background: #F8FAFC;
            border-top: 1px solid #E2E8F0;
            text-align: center;
        }
        .admin-notif-view-all {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            font-size: 12.5px;
            font-weight: 700;
            color: #EA580C;
            text-decoration: none;
            transition: gap 0.15s ease;
        }
        .admin-notif-view-all:hover {
            color: #C2410C;
            gap: 8px;
        }
        /* Universal Admin Filter Reset Button Design */
        .btn-reset, .btn-reset-custom {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 7.5px 14px !important;
            background: #F1F5F9 !important;
            color: #0F172A !important;
            border: 1px solid #CBD5E1 !important;
            border-radius: 8px !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            text-decoration: none !important;
            cursor: pointer !important;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04) !important;
            transition: all 0.2s ease !important;
            white-space: nowrap !important;
            height: 36px !important;
            box-sizing: border-box !important;
        }
        .btn-reset:hover, .btn-reset-custom:hover {
            background: #F97316 !important;
            border-color: #F97316 !important;
            color: #FFFFFF !important;
            box-shadow: 0 2px 8px rgba(249, 115, 22, 0.28) !important;
            transform: translateY(-1px) !important;
            text-decoration: none !important;
        }
        .topbar-notif-btn {
            width: 38px;
            height: 38px;
            border-radius: 8px;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748B;
            cursor: pointer;
            position: relative;
            text-decoration: none;
            transition: all 0.15s ease;
        }
        .topbar-notif-btn:hover {
            background: #F1F5F9;
            color: #0F172A;
            border-color: #CBD5E1;
        }
        .topbar-notif-badge {
            position: absolute;
            top: 7px;
            right: 7px;
            width: 8px;
            height: 8px;
            background: #EF4444;
            border: 2px solid #FFFFFF;
            border-radius: 50%;
        }
        .topbar-user-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 4px 10px 4px 6px;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 9999px;
        }
        .topbar-user-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #FFF7ED;
            color: #EA580C;
            font-size: 11px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #FFEDD5;
        }
        .topbar-role-tag {
            font-size: 10.5px;
            background: #ECFDF5;
            color: #059669;
            padding: 2px 7px;
            border-radius: 6px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .content {
            padding: 28px;
            flex: 1;
            overflow-y: auto;
            background-color: var(--admin-bg);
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
            background: #FFFFFF;
            border: 1px solid var(--admin-border);
            color: var(--admin-text);
            padding: 7px 10px;
            border-radius: 8px;
            cursor: pointer;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            transition: background 0.15s, border-color 0.15s;
        }
        .admin-sidebar-toggle:hover {
            background: #F1F5F9;
            border-color: #CBD5E1;
        }

        /* Mobile Backdrop Overlay */
        .admin-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.4);
            z-index: 999;
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
        }

        /* Global White Theme Overrides for Child Content Views */
        .content h1, .content h2, .content h3, .content h4, .content h5, .content h6,
        .content .admin-page-title,
        .content .kpi-value {
            color: #0F172A !important;
        }

        /* Catch hardcoded white / bright grey text in content views */
        .content [style*="color: #FFF"],
        .content [style*="color:#FFF"],
        .content [style*="color: #fff"],
        .content [style*="color:#fff"],
        .content [style*="color: #FFFFFF"],
        .content [style*="color:#FFFFFF"],
        .content [style*="color: #ffffff"],
        .content [style*="color:#ffffff"],
        .content [style*="color: #E6EDF3"],
        .content [style*="color:#E6EDF3"],
        .content [style*="color: #C9D1D9"],
        .content [style*="color:#C9D1D9"] {
            color: #0F172A !important;
        }

        /* Safeguard: keep text white on colored buttons, active tabs & pills */
        .content .admin-btn-primary,
        .content .admin-btn-primary *,
        .content .btn-primary,
        .content .btn-primary *,
        .content .btn-orange-primary,
        .content .btn-orange-primary *,
        .content a[style*="background: var(--admin-accent)"],
        .content a[style*="background: var(--admin-accent)"] *,
        .content button[style*="background: var(--admin-accent)"],
        .content button[style*="background: var(--admin-accent)"] *,
        .content [style*="background: #EA580C"],
        .content [style*="background: #EA580C"] *,
        .content [style*="background:#EA580C"],
        .content [style*="background:#EA580C"] *,
        .content [style*="background: #F97316"],
        .content [style*="background: #F97316"] *,
        .content [style*="background:#F97316"],
        .content [style*="background:#F97316"] *,
        .content [style*="background: #C2410C"],
        .content [style*="background: #C2410C"] *,
        .content [style*="background:#C2410C"],
        .content [style*="background:#C2410C"] *,
        .content [style*="background: linear-gradient"],
        .content [style*="background: linear-gradient"] *,
        .content [style*="background:linear-gradient"],
        .content [style*="background:linear-gradient"] *,
        .content [style*="background: #2563EB"],
        .content [style*="background: #2563EB"] *,
        .content [style*="background:#2563EB"],
        .content [style*="background:#2563EB"] *,
        .content [style*="background: #1D4ED8"],
        .content [style*="background: #1D4ED8"] *,
        .content [style*="background:#1D4ED8"],
        .content [style*="background:#1D4ED8"] *,
        .content [style*="background: #EF4444"],
        .content [style*="background: #EF4444"] *,
        .content [style*="background:#EF4444"],
        .content [style*="background:#EF4444"] *,
        .content [style*="background: #10B981"],
        .content [style*="background: #10B981"] *,
        .content [style*="background:#10B981"],
        .content [style*="background:#10B981"] *,
        .content .admin-tab-pill.active,
        .content .admin-tab-pill.active * {
            color: #FFFFFF !important;
        }

        /* Card surfaces and containers */
        .content .admin-card,
        .content .admin-kpi-card,
        .content [style*="background: var(--admin-surface)"] {
            background-color: #FFFFFF !important;
            border: 1px solid #E2E8F0 !important;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05) !important;
        }

        /* Replace dark surface backgrounds (#0E1117, #141820, #090B0E) */
        .content [style*="background: #0E1117"],
        .content [style*="background:#0E1117"],
        .content [style*="background: #141820"],
        .content [style*="background:#141820"],
        .content [style*="background: #090B0E"],
        .content [style*="background:#090B0E"] {
            background-color: #F8FAFC !important;
            border-color: #E2E8F0 !important;
            color: #0F172A !important;
        }

        /* Translucent white layers from dark mode */
        .content [style*="background: rgba(255, 255, 255, 0.04)"],
        .content [style*="background: rgba(255, 255, 255, 0.05)"],
        .content [style*="background: rgba(255, 255, 255, 0.06)"],
        .content [style*="background: rgba(255, 255, 255, 0.08)"] {
            background-color: #F1F5F9 !important;
            border-color: #E2E8F0 !important;
            color: #334155 !important;
        }

        /* Inputs, selects and textareas */
        .content input[type="text"],
        .content input[type="email"],
        .content input[type="password"],
        .content input[type="number"],
        .content input[type="date"],
        .content input[type="search"],
        .content input[type="url"],
        .content input[type="tel"],
        .content select,
        .content textarea,
        .content .input-with-icon input,
        .content .filter-field select,
        .content .filter-field input,
        .content [style*="background: #0E1117"] input,
        .content [style*="background: #0E1117"] select {
            background-color: #FFFFFF !important;
            border: 1px solid #CBD5E1 !important;
            color: #0F172A !important;
            border-radius: 8px !important;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04) !important;
        }
        .content input::placeholder,
        .content textarea::placeholder {
            color: #94A3B8 !important;
        }
        .content input:focus,
        .content select:focus,
        .content textarea:focus {
            border-color: #F97316 !important;
            outline: 2px solid rgba(249, 115, 22, 0.2) !important;
            background-color: #FFFFFF !important;
        }

        /* Tables */
        .content table,
        .content .admin-table {
            background: #FFFFFF !important;
            border-collapse: separate;
            border-spacing: 0;
            border: 1px solid #E2E8F0 !important;
            border-radius: 10px;
            overflow: hidden;
            width: 100%;
        }
        .content table th,
        .content .admin-table th,
        .content [style*="background: #0E1117"] th,
        .content tr[style*="background: #0E1117"] th {
            background-color: #F8FAFC !important;
            color: #475569 !important;
            font-weight: 600 !important;
            font-size: 11px !important;
            text-transform: uppercase !important;
            letter-spacing: 0.05em !important;
            border-bottom: 1px solid #E2E8F0 !important;
            border-top: none !important;
            padding: 12px 16px !important;
        }
        .content table td,
        .content .admin-table td {
            background-color: #FFFFFF !important;
            border-bottom: 1px solid #F1F5F9 !important;
            color: #334155 !important;
            padding: 14px 16px !important;
        }
        .content table tr:hover td,
        .content .admin-table tr:hover td {
            background-color: #F8FAFC !important;
        }

        /* Secondary and Action Buttons */
        .content .admin-btn-secondary,
        .content a[style*="background: #0E1117"],
        .content button[style*="background: #0E1117"],
        .content [style*="background: rgba(255, 255, 255, 0.06)"][style*="border: 1px solid"] {
            background-color: #FFFFFF !important;
            border: 1px solid #CBD5E1 !important;
            color: #334155 !important;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04) !important;
        }
        .content .admin-btn-secondary:hover,
        .content a[style*="background: #0E1117"]:hover,
        .content button[style*="background: #0E1117"]:hover,
        .content [style*="background: rgba(255, 255, 255, 0.06)"][style*="border: 1px solid"]:hover {
            background-color: #F1F5F9 !important;
            border-color: #94A3B8 !important;
            color: #0F172A !important;
        }

        /* Pills and Tab navigation */
        .content .admin-tab-pill {
            background-color: #FFFFFF !important;
            border: 1px solid #E2E8F0 !important;
            color: #64748B !important;
        }
        .content .admin-tab-pill:hover {
            background-color: #F1F5F9 !important;
            color: #0F172A !important;
        }
        .content .admin-tab-pill.active {
            background-color: #F97316 !important;
            border-color: #F97316 !important;
            color: #FFFFFF !important;
        }
        .content .admin-tab-pill .tab-count {
            background-color: #FFF7ED !important;
            color: #EA580C !important;
        }
        .content .admin-tab-pill.active .tab-count {
            background-color: rgba(255, 255, 255, 0.25) !important;
            color: #FFFFFF !important;
        }

        /* Light alert / status boxes */
        .content [style*="background: rgba(16, 185, 129, 0.12)"],
        .content [style*="background: rgba(16, 185, 129, 0.15)"],
        .content .admin-alert-success {
            background-color: #ECFDF5 !important;
            border: 1px solid #A7F3D0 !important;
            color: #065F46 !important;
        }
        .content [style*="background: rgba(239, 68, 68, 0.12)"],
        .content [style*="background: rgba(239, 68, 68, 0.15)"],
        .content .admin-alert-danger {
            background-color: #FEF2F2 !important;
            border: 1px solid #FECACA !important;
            color: #991B1B !important;
        }
        .content [style*="background: rgba(245, 158, 11, 0.12)"],
        .content [style*="background: rgba(245, 158, 11, 0.15)"] {
            background-color: #FFFBEB !important;
            border: 1px solid #FDE68A !important;
            color: #92400E !important;
        }
        .content [style*="background: rgba(37, 99, 235, 0.12)"],
        .content [style*="background: rgba(37, 99, 235, 0.15)"] {
            background-color: #EFF6FF !important;
            border: 1px solid #BFDBFE !important;
            color: #1E40AF !important;
        }

        /* Perpetual Product Status Badges (Always fixed colors) */
        .content .badge-bestseller, .content .card-badge-bestseller, .content .tag-best {
            background-color: #DCFCE7 !important;
            color: #15803D !important;
            border: 1px solid #BBF7D0 !important;
        }
        .content .badge-featured, .content .card-badge-featured, .content .tag-feat {
            background-color: #EFF6FF !important;
            color: #2563EB !important;
            border: 1px solid #DBEAFE !important;
        }
        .content .badge-discount, .content .card-badge-discount, .content .tag-disc, .content .discount-badge {
            background-color: #FFF7ED !important;
            color: #EA580C !important;
            border: 1px solid #FFEDD5 !important;
        }
        .content .badge-new, .content .card-badge-new, .content .tag-new {
            background-color: #F3E8FF !important;
            color: #9333EA !important;
            border: 1px solid #E9D5FF !important;
        }

        /* Code snippets and inline tags */
        .content code[style*="background: #0E1117"],
        .content code {
            background-color: #F1F5F9 !important;
            border: 1px solid #E2E8F0 !important;
            color: #0F172A !important;
        }

        /* Progress bars track */
        .content [style*="background: rgba(255, 255, 255, 0.08)"][style*="border-radius: 9999px"],
        .content [style*="height: 8px; background: #0E1117"] {
            background-color: #E2E8F0 !important;
            border-color: #CBD5E1 !important;
        }

        /* Image & icon placeholders */
        .content .prod-thumb-placeholder,
        .content [style*="background: #0E1117"][style*="border-radius: 8px"],
        .content [style*="background: #0E1117"][style*="border-radius: 6px"] {
            background-color: #F8FAFC !important;
            border-color: #E2E8F0 !important;
            color: #64748B !important;
        }

        /* Borders normalization */
        .content [style*="border-top: 1px solid rgba(255, 255, 255"],
        .content [style*="border-bottom: 1px solid rgba(255, 255, 255"],
        .content [style*="border: 1px solid rgba(255, 255, 255"] {
            border-color: #E2E8F0 !important;
        }

        /* Clean scrollbars */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #F1F5F9;
        }
        ::-webkit-scrollbar-thumb {
            background: #CBD5E1;
            border-radius: 3px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94A3B8;
        }

        /* Responsive Breakpoints */
        @media (max-width: 1366px) {
            .btn-storefront,
            #admin-topbar-storefront-btn {
                display: none !important;
            }
        }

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
                box-shadow: 0 10px 30px rgba(15, 23, 42, 0.15);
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
            .topbar-left {
                max-width: none;
            }
            .content {
                padding: 18px 16px;
            }
        }

        @media (max-width: 768px) {
            html, body {
                overflow-x: hidden !important;
                max-width: 100vw !important;
                width: 100% !important;
            }
            .main-wrapper {
                max-width: 100vw !important;
                width: 100% !important;
                min-width: 0 !important;
                overflow-x: hidden !important;
            }
            .content {
                max-width: 100vw !important;
                width: 100% !important;
                min-width: 0 !important;
                overflow-x: hidden !important;
                box-sizing: border-box !important;
            }
            .topbar-search {
                display: none;
            }
            .btn-storefront {
                display: none !important;
            }
            .topbar-user-badge strong {
                display: none;
            }
        }

        /* ─── Global Admin Floating Tooltip System ─── */
        /* Disable CSS pseudo-elements to completely eliminate double tooltips and container overflow clipping */
        [data-tooltip]::after,
        [data-tooltip]::before {
            display: none !important;
        }

        #admin-floating-tooltip {
            position: fixed;
            pointer-events: none;
            background: linear-gradient(135deg, #C2410C 0%, #F97316 55%, #EA580C 100%);
            color: #FFFFFF;
            font-size: 11px;
            font-weight: 600;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            line-height: 1.35;
            padding: 5px 11px;
            border-radius: 6px;
            box-shadow: 0 4px 16px rgba(249, 115, 22, 0.4), 0 1px 3px rgba(0, 0, 0, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.22);
            z-index: 99999999;
            opacity: 0;
            visibility: hidden;
            transform: translateY(3px);
            transition: opacity 0.15s ease, transform 0.15s ease, visibility 0.15s;
            width: max-content;
            max-width: min(300px, calc(100vw - 24px));
            white-space: normal;
            word-break: normal;
            box-sizing: border-box;
            text-align: center;
            letter-spacing: 0.01em;
        }
        #admin-floating-tooltip.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        /* =========================================================
           Admin Global Premium Confirmation Modal
           ========================================================= */
        .admin-confirm-backdrop {
            position: fixed;
            inset: 0;
            z-index: 999999;
            background: rgba(15, 23, 42, 0.62);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            opacity: 0;
            transition: opacity 0.22s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .admin-confirm-backdrop.is-active {
            opacity: 1;
        }
        .admin-confirm-card {
            position: relative;
            background: #FFFFFF;
            width: 100%;
            max-width: 440px;
            border-radius: 20px;
            border: 1px solid #F1F5F9;
            box-shadow: 0 25px 60px -15px rgba(15, 23, 42, 0.35), 0 0 0 1px rgba(15, 23, 42, 0.05);
            padding: 30px 26px 24px;
            text-align: center;
            transform: scale(0.92) translateY(10px);
            transition: transform 0.24s cubic-bezier(0.16, 1, 0.3, 1);
            box-sizing: border-box;
        }
        .admin-confirm-backdrop.is-active .admin-confirm-card {
            transform: scale(1) translateY(0);
        }
        .admin-confirm-close-btn {
            position: absolute;
            top: 14px;
            right: 14px;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1px solid transparent;
            background: transparent;
            color: #94A3B8;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.15s ease;
            padding: 0;
        }
        .admin-confirm-close-btn:hover {
            background: #F1F5F9;
            color: #0F172A;
        }
        .admin-confirm-icon-wrap {
            position: relative;
            width: 60px;
            height: 60px;
            margin: 0 auto 16px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .admin-confirm-icon-pulse {
            position: absolute;
            inset: -6px;
            border-radius: 50%;
            background: rgba(239, 68, 68, 0.15);
            animation: adminConfirmPulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        @keyframes adminConfirmPulse {
            0%, 100% { transform: scale(1); opacity: 0.7; }
            50% { transform: scale(1.15); opacity: 0.15; }
        }
        .admin-confirm-icon-inner {
            position: relative;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #FEE2E2 0%, #FEF2F2 100%);
            border: 1.5px solid #FECACA;
            color: #DC2626;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 14px rgba(220, 38, 38, 0.15);
        }
        .admin-confirm-icon-inner.is-warning {
            background: linear-gradient(135deg, #FEF3C7 0%, #FFFBEB 100%);
            border-color: #FDE68A;
            color: #D97706;
            box-shadow: 0 4px 14px rgba(217, 119, 6, 0.15);
        }
        .admin-confirm-title {
            font-size: 18px;
            font-weight: 700;
            color: #0F172A;
            margin: 0 0 8px 0;
            line-height: 1.3;
            letter-spacing: -0.01em;
        }
        .admin-confirm-msg {
            font-size: 13.5px;
            color: #64748B;
            line-height: 1.6;
            margin: 0 0 24px 0;
            word-break: break-word;
        }
        .admin-confirm-actions {
            display: flex;
            gap: 12px;
            align-items: center;
        }
        .admin-confirm-btn {
            flex: 1;
            padding: 11px 18px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.16s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            border: none;
            outline: none;
            font-family: inherit;
        }
        .admin-confirm-btn-cancel {
            background: #FFFFFF;
            border: 1.5px solid #E2E8F0;
            color: #475569;
        }
        .admin-confirm-btn-cancel:hover {
            background: #F8FAFC;
            border-color: #CBD5E1;
            color: #0F172A;
        }
        .admin-confirm-btn-danger {
            background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%);
            color: #FFFFFF;
            box-shadow: 0 4px 14px rgba(220, 38, 38, 0.28);
        }
        .admin-confirm-btn-danger:hover {
            background: linear-gradient(135deg, #DC2626 0%, #B91C1C 100%);
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(220, 38, 38, 0.38);
        }
        .admin-confirm-btn-danger:active {
            transform: translateY(0);
        }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-header">
            <?php 
                $adminLogo = function_exists('setting') ? setting('site_logo') : null;
                $adminStoreName = function_exists('setting') ? setting('store_name', config('app.name', 'ubuyee')) : config('app.name', 'ubuyee');
            ?>
            <?php if (!empty($adminLogo)): ?>
                <a href="<?= url('/admin/dashboard') ?>" style="display: flex; align-items: center; text-decoration: none; height: 100%;">
                    <img src="<?= \App\Core\View::e(asset($adminLogo)) ?>?v=<?= time() ?>" alt="<?= \App\Core\View::e($adminStoreName) ?>" style="height: 44px; max-height: 48px; max-width: 190px; width: auto; object-fit: contain; display: block; vertical-align: middle; transform: translateY(-3px);">
                </a>
            <?php else: ?>
                <div class="sidebar-brand-logo">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
                        <polyline points="2 17 12 22 22 17"></polyline>
                        <polyline points="2 12 12 17 22 12"></polyline>
                    </svg>
                </div>
                <div class="sidebar-brand-text">
                    <span class="sidebar-brand-title"><?= \App\Core\View::e($adminStoreName) ?></span>
                    <span class="sidebar-badge">Admin Console</span>
                </div>
            <?php endif; ?>
        </div>

        <?php
            $rawUri = parse_url($_SERVER['REQUEST_URI'] ?? '/admin/dashboard', PHP_URL_PATH) ?: '/admin/dashboard';
            $basePath = base_path_url();
            if ($basePath && str_starts_with($rawUri, $basePath)) {
                $currentUri = substr($rawUri, strlen($basePath)) ?: '/';
            } else {
                $currentUri = $rawUri;
            }
        ?>
        <nav class="sidebar-nav">
            <a href="<?= url('/admin/dashboard') ?>" class="nav-item <?= $currentUri === '/admin/dashboard' || $currentUri === '/admin' ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                <span>Dashboard</span>
            </a>

            <div class="nav-group-title">Catalog</div>
            <a href="<?= url('/admin/products') ?>" class="nav-item <?= $currentUri === '/admin/products' || str_starts_with($currentUri, '/admin/products/') ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                <span>Products</span>
            </a>
            <a href="<?= url('/admin/featured-products') ?>" class="nav-item <?= str_starts_with($currentUri, '/admin/featured-products') ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                <span>Featured Products</span>
            </a>
            <a href="<?= url('/admin/categories') ?>" class="nav-item <?= str_starts_with($currentUri, '/admin/categories') ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path></svg>
                <span>Categories</span>
            </a>
            <a href="<?= url('/admin/brands') ?>" class="nav-item <?= str_starts_with($currentUri, '/admin/brands') ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line></svg>
                <span>Brands</span>
            </a>

            <div class="nav-group-title">Commerce</div>
            <a href="<?= url('/admin/orders') ?>" class="nav-item <?= str_starts_with($currentUri, '/admin/orders') ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                <span>Orders</span>
            </a>
            <a href="<?= url('/admin/inventory') ?>" class="nav-item <?= str_starts_with($currentUri, '/admin/inventory') ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                <span>Inventory</span>
            </a>
            <a href="<?= url('/admin/coupons') ?>" class="nav-item <?= str_starts_with($currentUri, '/admin/coupons') ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="2"></rect><circle cx="12" cy="12" r="2"></circle><path d="M6 12h.01M18 12h.01"></path></svg>
                <span>Coupons</span>
            </a>
            <a href="<?= url('/admin/promotions') ?>" class="nav-item <?= str_starts_with($currentUri, '/admin/promotions') ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
                <span>Promotions</span>
            </a>

            <div class="nav-group-title">Customers</div>
            <a href="<?= url('/admin/customers') ?>" class="nav-item <?= str_starts_with($currentUri, '/admin/customers') ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                <span>Customers</span>
            </a>
            <a href="<?= url('/admin/reviews') ?>" class="nav-item <?= str_starts_with($currentUri, '/admin/reviews') ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                <span>Reviews</span>
            </a>
            <a href="<?= url('/admin/questions') ?>" class="nav-item <?= str_starts_with($currentUri, '/admin/questions') ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                <span>Asked Questions</span>
            </a>
            <a href="<?= url('/admin/notifications') ?>" class="nav-item <?= str_starts_with($currentUri, '/admin/notifications') ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
                <span>Notifications</span>
            </a>

            <div class="nav-group-title">Content &amp; SEO</div>
            <a href="<?= url('/admin/banners') ?>" class="nav-item <?= str_starts_with($currentUri, '/admin/banners') ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
                <span>Hero BG Image</span>
            </a>
            <a href="<?= url('/admin/top-categories') ?>" class="nav-item <?= str_starts_with($currentUri, '/admin/top-categories') ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                <span>Top Categories</span>
            </a>
            <a href="<?= url('/admin/live-stores') ?>" class="nav-item <?= str_starts_with($currentUri, '/admin/live-stores') ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M3 7v1a3 3 0 0 0 6 0V7m0 1a3 3 0 0 0 6 0V7m0 1a3 3 0 0 0 6 0V7H3"/><path d="M19 7l-2-4H7L5 7"/><path d="M5 21v-7m14 7v-7"/><path d="M9 21v-4a2 2 0 0 1 4 0v4"/></svg>
                <span>Live Stores</span>
            </a>

            <div class="nav-group-title">System</div>
            <a href="<?= url('/admin/email-logs') ?>" class="nav-item <?= (str_starts_with($currentUri, '/admin/email-logs') || str_starts_with($currentUri, '/admin/email-engine')) ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 2L11 13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                <span>SMTP &amp; Email Engine</span>
            </a>
            <a href="<?= url('/admin/analytics') ?>" class="nav-item <?= str_starts_with($currentUri, '/admin/analytics') ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                <span>Analytics</span>
            </a>
            <?php /* Reports page removed from admin panel: str_starts_with($currentUri, '/admin/reports') ? 'active' : '' */ ?>
            <a href="<?= url('/admin/settings') ?>" class="nav-item <?= str_starts_with($currentUri, '/admin/settings') ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                <span>Settings</span>
            </a>
        </nav>

        <!-- Sidebar User Footer -->
        <div class="sidebar-footer">
            <div class="sidebar-user-avatar">
                <?= strtoupper(substr(\App\Core\Session::get('admin_name', 'Admin'), 0, 2)) ?>
            </div>
            <div class="sidebar-user-info">
                <div class="sidebar-user-name"><?= \App\Core\View::e(\App\Core\Session::get('admin_name', 'System Administrator')) ?></div>
                <div class="sidebar-user-role">
                    <span class="status-dot"></span>
                    <span><?= ucfirst(\App\Core\View::e(\App\Core\Session::get('admin_role', 'Superadmin'))) ?></span>
                </div>
            </div>
        </div>
    </aside>

    <div class="main-wrapper">
        <header class="topbar">
            <div class="topbar-left">
                <button type="button" class="admin-sidebar-toggle" id="admin-sidebar-toggle" aria-label="Toggle Navigation Menu">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
                </button>
                <form action="<?= url('/admin/products') ?>" method="GET" class="topbar-search" id="admin-topbar-search-form" data-no-auto-submit="true" onsubmit="return false;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    <input type="text" id="admin-global-search" name="search" data-no-auto-submit="true" placeholder="Search menu, services, routes, products, orders..." autocomplete="off" value="<?= \App\Core\View::e($_GET['search'] ?? '') ?>">

                    <!-- Interactive Search Dropdown Popover -->
                    <div id="admin-search-dropdown" class="admin-search-dropdown" style="display: none;">
                        <div id="admin-search-results-container"></div>
                        <div class="search-drop-hint-bar">
                            <span>Navigation: <kbd>↑</kbd> <kbd>↓</kbd></span>
                            <span>Select: <kbd>↵ Enter</kbd></span>
                            <span>Close: <kbd>Esc</kbd></span>
                        </div>
                    </div>
                </form>
            </div>

            <div class="topbar-right">
                <a href="<?= url('/') ?>" target="_blank" rel="noopener" class="btn-storefront" id="admin-topbar-storefront-btn" title="Open Customer Storefront">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                    <span>Storefront</span>
                </a>

                <!-- Notification Bell Dropdown -->
                <div class="admin-notif-wrap" id="admin-notif-wrap">
                    <button type="button" class="admin-notif-btn" id="admin-notif-btn" aria-label="Notifications" title="Notifications" onclick="AdminNotifications.toggle()">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                        </svg>
                        <span id="admin-notif-badge" class="admin-notif-badge" style="display: <?= !empty($adminRecentNotifs) ? 'inline-flex' : 'none' ?>;">
                            <?= count($adminRecentNotifs) ?>
                        </span>
                    </button>

                    <!-- Dropdown Popover -->
                    <div id="admin-notif-dropdown" class="admin-notif-dropdown" style="display: none;">
                        <div class="admin-notif-head">
                            <span style="font-size: 13.5px; font-weight: 700; color: #0F172A;">Notifications</span>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <a href="<?= url('/admin/notifications') ?>" class="admin-notif-all-btn" title="View All Notifications">
                                    <span>All</span>
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
                                </a>
                                <button type="button" class="admin-notif-close-btn" onclick="AdminNotifications.close()" aria-label="Close notifications" title="Close">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <line x1="18" y1="6" x2="6" y2="18"></line>
                                        <line x1="6" y1="6" x2="18" y2="18"></line>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div id="admin-notif-list" class="admin-notif-list">
                            <?php if (!empty($adminRecentNotifs)): ?>
                                <?php foreach ($adminRecentNotifs as $n): 
                                    $nTitle = (string) ($n['title'] ?? 'Notification');
                                    $nMsg = (string) ($n['message'] ?? '');
                                    $nLink = !empty($n['link']) ? $n['link'] : '/admin/notifications';
                                    $nType = strtolower((string) ($n['type'] ?? 'system'));
                                    $nTime = !empty($n['time_ago']) ? $n['time_ago'] : (!empty($n['created_at']) ? date('d M, h:i A', strtotime($n['created_at'])) : 'Just now');
                                    $svgIcon = match($nType) {
                                        'order' => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>',
                                        'payment' => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>',
                                        'stock' => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>',
                                        'review' => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>',
                                        default => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>',
                                    };
                                ?>
                                    <a href="<?= url($nLink) ?>" class="admin-notif-item">
                                        <div class="admin-notif-icon-box type-<?= htmlspecialchars($nType) ?>">
                                            <?= $svgIcon ?>
                                        </div>
                                        <div class="admin-notif-item-body">
                                            <div class="admin-notif-item-title"><?= htmlspecialchars($nTitle) ?></div>
                                            <?php if ($nMsg): ?>
                                                <div class="admin-notif-item-msg"><?= htmlspecialchars($nMsg) ?></div>
                                            <?php endif; ?>
                                            <div class="admin-notif-item-time"><?= htmlspecialchars($nTime) ?></div>
                                        </div>
                                    </a>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="admin-notif-empty">
                                    <span style="font-size:24px;">🔔</span>
                                    <span>No notifications yet</span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="topbar-user-badge">
                    <div class="topbar-user-avatar">
                        <?= strtoupper(substr(\App\Core\Session::get('admin_name', 'A'), 0, 2)) ?>
                    </div>
                    <strong style="color: var(--admin-text); font-size: 13px; font-weight: 600;"><?= \App\Core\View::e(\App\Core\Session::get('admin_name', 'Admin')) ?></strong>
                    <span class="topbar-role-tag"><?= \App\Core\View::e(\App\Core\Session::get('admin_role', 'admin')) ?></span>
                </div>

                <form action="<?= url('/admin/logout') ?>" method="POST" style="margin: 0;">
                    <?= csrf_field() ?>
                    <button type="submit" style="background: #FFFFFF; border: 1px solid var(--admin-border); color: #64748B; padding: 7px 14px; border-radius: 8px; font-size: 12.5px; font-weight: 600; cursor: pointer; transition: all 0.2s; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04); display: inline-flex; align-items: center; gap: 6px;" onmouseover="this.style.color='#EF4444'; this.style.borderColor='#FCA5A5'; this.style.background='#FEF2F2';" onmouseout="this.style.color='#64748B'; this.style.borderColor='var(--admin-border)'; this.style.background='#FFFFFF';">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                        <span>Sign Out</span>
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
            const base = window.TechStoreBaseUrl || '';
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

            // Global Admin Service & Route Search Controller
            const searchForm = document.getElementById('admin-topbar-search-form');
            const searchInput = document.getElementById('admin-global-search');
            const searchDropdown = document.getElementById('admin-search-dropdown');
            const resultsContainer = document.getElementById('admin-search-results-container');

            const adminNavRoutes = [
                {
                    title: 'Dashboard',
                    section: 'Overview',
                    route: '/admin/dashboard',
                    keywords: 'dashboard overview home analytics kpi stats summary main panel',
                    badge: 'Main',
                    icon: '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>'
                },
                {
                    title: 'Products',
                    section: 'Catalog › Products',
                    route: '/admin/products',
                    keywords: 'products items catalog stock inventory price pricing add edit goods hardware',
                    badge: 'Catalog',
                    icon: '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>'
                },
                {
                    title: 'Add New Product',
                    section: 'Catalog › Products › New',
                    route: '/admin/products/create',
                    keywords: 'create add new product item upload publish hardware listing',
                    badge: 'Action',
                    icon: '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>'
                },
                {
                    title: 'Categories',
                    section: 'Catalog › Categories',
                    route: '/admin/categories',
                    keywords: 'categories category subcategory taxonomy hierarchy tree group classification',
                    badge: 'Catalog',
                    icon: '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path></svg>'
                },
                {
                    title: 'Add Category',
                    section: 'Catalog › Categories › New',
                    route: '/admin/categories/create',
                    keywords: 'create add new category subcategory taxonomy grouping',
                    badge: 'Action',
                    icon: '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>'
                },
                {
                    title: 'Brands',
                    section: 'Catalog › Brands',
                    route: '/admin/brands',
                    keywords: 'brands brand logos hardware manufacturers top brands showcase',
                    badge: 'Catalog',
                    icon: '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line></svg>'
                },
                {
                    title: 'Orders',
                    section: 'Commerce › Orders',
                    route: '/admin/orders',
                    keywords: 'orders order sales checkout customer orders transactions pending processing completed shipping invoices billing',
                    badge: 'Commerce',
                    icon: '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>'
                },
                {
                    title: 'Inventory',
                    section: 'Commerce › Inventory',
                    route: '/admin/inventory',
                    keywords: 'inventory stock warehouse low stock alerts threshold quantity restock logs shortage replenishment',
                    badge: 'Commerce',
                    icon: '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>'
                },
                {
                    title: 'Coupons',
                    section: 'Commerce › Coupons',
                    route: '/admin/coupons',
                    keywords: 'coupons coupon discount vouchers promo codes percentage flat promo save promotion',
                    badge: 'Commerce',
                    icon: '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="2"></rect><circle cx="12" cy="12" r="2"></circle><path d="M6 12h.01M18 12h.01"></path></svg>'
                },
                {
                    title: 'Add Coupon',
                    section: 'Commerce › Coupons › New',
                    route: '/admin/coupons/create',
                    keywords: 'create add new coupon discount code voucher promo',
                    badge: 'Action',
                    icon: '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>'
                },
                {
                    title: 'Promotions',
                    section: 'Commerce › Promotions',
                    route: '/admin/promotions',
                    keywords: 'promotions promo flash sale deals special offers campaigns banner deals discount campaigns',
                    badge: 'Commerce',
                    icon: '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>'
                },
                {
                    title: 'Customers',
                    section: 'Customers › Directory',
                    route: '/admin/customers',
                    keywords: 'customers customer users buyers accounts client list registered profile buyers members',
                    badge: 'Customers',
                    icon: '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>'
                },
                {
                    title: 'Reviews',
                    section: 'Customers › Reviews',
                    route: '/admin/reviews',
                    keywords: 'reviews ratings moderation testimonials feedback comments star ratings approve reject ratings',
                    badge: 'Customers',
                    icon: '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>'
                },
                {
                    title: 'Notifications',
                    section: 'Customers › Notifications',
                    route: '/admin/notifications',
                    keywords: 'notifications alerts system notices messages email alerts bell push notices',
                    badge: 'Alerts',
                    icon: '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>'
                },
                {
                    title: 'Hero BG Image',
                    section: 'Content & SEO › Hero BG Image',
                    route: '/admin/banners',
                    keywords: 'hero bg background image wallpapers sliders slides banner',
                    badge: 'CMS',
                    icon: '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>'
                },
                {
                    title: 'Top Categories',
                    section: 'Content & SEO › Top Categories',
                    route: '/admin/top-categories',
                    keywords: 'top categories bestselling homepage cards showcase bestselling categories',
                    badge: 'CMS',
                    icon: '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>'
                },
                {
                    title: 'Add Hero BG Image',
                    section: 'Content & SEO › Hero BG Image › New',
                    route: '/admin/banners/create',
                    keywords: 'create add new hero background bg image wallpaper slot',
                    badge: 'Action',
                    icon: '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>'
                },
                {
                    title: 'SMTP & Email Engine',
                    section: 'System › SMTP & Email Engine',
                    route: '/admin/email-logs',
                    keywords: 'email logs mail smtp test email outgoing history mailer mailgun smtp settings dispatcher templates',
                    badge: 'System',
                    icon: '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>'
                },
                {
                    title: 'Analytics',
                    section: 'System › Analytics',
                    route: '/admin/analytics',
                    keywords: 'analytics charts traffic revenue graph performance metrics visits conversion reporting kpi',
                    badge: 'System',
                    icon: '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>'
                },
                {
                    title: 'Settings',
                    section: 'System › Settings',
                    route: '/admin/settings',
                    keywords: 'settings config configuration general payment gateway stripe sslcommerz smtp currency site info configuration preferences',
                    badge: 'System',
                    icon: '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>'
                }
            ];

            let selectedSuggestionIndex = -1;

            function escapeHtml(text) {
                if (!text) return '';
                const div = document.createElement('div');
                div.textContent = text;
                return div.innerHTML;
            }

            function escapeRegex(string) {
                return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
            }

            function highlightMatch(text, query) {
                if (!query) return escapeHtml(text);
                const safeQuery = escapeRegex(query);
                const regex = new RegExp('(' + safeQuery + ')', 'gi');
                return escapeHtml(text).replace(regex, '<span style="color: #EA580C; font-weight: 700; text-decoration: underline;">$1</span>');
            }

            function updateSelectedSuggestion() {
                if (!resultsContainer) return;
                const allItems = resultsContainer.querySelectorAll('.search-drop-item');
                allItems.forEach((item, idx) => {
                    if (idx === selectedSuggestionIndex) {
                        item.classList.add('selected');
                        item.scrollIntoView({ block: 'nearest' });
                    } else {
                        item.classList.remove('selected');
                    }
                });
            }

            function renderSearchResults() {
                if (!searchInput || !resultsContainer || !searchDropdown) return;
                const rawQuery = searchInput.value.trim();
                const q = rawQuery.toLowerCase();
                let html = '';

                if (!q) {
                    // Show Quick Navigation Shortcuts
                    html += '<div class="search-drop-header"><span>Quick Navigation</span><span class="search-drop-badge">Sidebar</span></div>';
                    const shortcuts = adminNavRoutes.slice(0, 8);
                    shortcuts.forEach((item, index) => {
                        const fullUrl = (base || '') + item.route;
                        html += `
                            <a href="${fullUrl}" class="search-drop-item" data-index="${index}">
                                <span class="search-drop-icon">${item.icon}</span>
                                <div class="search-drop-content">
                                    <div class="search-drop-title">${escapeHtml(item.title)}</div>
                                    <div class="search-drop-subtitle">
                                        <span class="search-drop-badge">${escapeHtml(item.badge)}</span>
                                        <span>${escapeHtml(item.section)}</span>
                                        <span>&bull;</span>
                                        <span>${escapeHtml(item.route)}</span>
                                    </div>
                                </div>
                                <span class="search-drop-arrow">↵</span>
                            </a>
                        `;
                    });
                } else {
                    // Filter options by query terms
                    const matches = adminNavRoutes.filter(item => {
                        return item.title.toLowerCase().includes(q) ||
                               item.section.toLowerCase().includes(q) ||
                               item.route.toLowerCase().includes(q) ||
                               item.keywords.toLowerCase().includes(q);
                    });

                    let itemIndex = 0;
                    if (matches.length > 0) {
                        html += `<div class="search-drop-header"><span>Menu &amp; Services (${matches.length})</span><span class="search-drop-badge">Jump to Route</span></div>`;
                        matches.forEach(item => {
                            const fullUrl = (base || '') + item.route;
                            html += `
                                <a href="${fullUrl}" class="search-drop-item" data-index="${itemIndex++}">
                                    <span class="search-drop-icon">${item.icon}</span>
                                    <div class="search-drop-content">
                                        <div class="search-drop-title">${highlightMatch(item.title, rawQuery)}</div>
                                        <div class="search-drop-subtitle">
                                            <span class="search-drop-badge">${escapeHtml(item.badge)}</span>
                                            <span>${escapeHtml(item.section)}</span>
                                            <span>&bull;</span>
                                            <span>${escapeHtml(item.route)}</span>
                                        </div>
                                    </div>
                                    <span class="search-drop-arrow">↵</span>
                                </a>
                            `;
                        });
                    }

                    // Direct Search Actions
                    const enc = encodeURIComponent(rawQuery);
                    html += `<div class="search-drop-header"><span>Search in Data</span><span class="search-drop-badge">Query</span></div>`;
                    html += `
                        <a href="${(base || '')}/admin/products?search=${enc}" class="search-drop-item" data-index="${itemIndex++}">
                            <span class="search-drop-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg></span>
                            <div class="search-drop-content">
                                <div class="search-drop-title">Search "<strong>${escapeHtml(rawQuery)}</strong>" in Products</div>
                                <div class="search-drop-subtitle"><span>Catalog › Products Search &bull; /admin/products?search=...</span></div>
                            </div>
                            <span class="search-drop-arrow">↵</span>
                        </a>
                        <a href="${(base || '')}/admin/orders?search=${enc}" class="search-drop-item" data-index="${itemIndex++}">
                            <span class="search-drop-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg></span>
                            <div class="search-drop-content">
                                <div class="search-drop-title">Search "<strong>${escapeHtml(rawQuery)}</strong>" in Orders</div>
                                <div class="search-drop-subtitle"><span>Commerce › Orders Search &bull; /admin/orders?search=...</span></div>
                            </div>
                            <span class="search-drop-arrow">↵</span>
                        </a>
                        <a href="${(base || '')}/admin/customers?search=${enc}" class="search-drop-item" data-index="${itemIndex++}">
                            <span class="search-drop-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg></span>
                            <div class="search-drop-content">
                                <div class="search-drop-title">Search "<strong>${escapeHtml(rawQuery)}</strong>" in Customers</div>
                                <div class="search-drop-subtitle"><span>Customers › Directory Search &bull; /admin/customers?search=...</span></div>
                            </div>
                            <span class="search-drop-arrow">↵</span>
                        </a>
                    `;
                }

                resultsContainer.innerHTML = html;
                searchDropdown.style.display = 'block';

                // Initial selection on the top suggestion
                const allItems = resultsContainer.querySelectorAll('.search-drop-item');
                if (allItems.length > 0) {
                    selectedSuggestionIndex = 0;
                    updateSelectedSuggestion();
                } else {
                    selectedSuggestionIndex = -1;
                }

                // Mouse hover synchronizes selection
                allItems.forEach((el, idx) => {
                    el.addEventListener('mouseenter', function() {
                        selectedSuggestionIndex = idx;
                        updateSelectedSuggestion();
                    });
                });
            }

            if (searchInput && searchDropdown) {
                searchInput.addEventListener('focus', renderSearchResults);
                searchInput.addEventListener('input', renderSearchResults);

                // Keyboard Navigation in Search suggestions: ArrowDown, ArrowUp, Enter, Escape
                searchInput.addEventListener('keydown', function(e) {
                    const isDropdownVisible = searchDropdown.style.display === 'block';

                    if (!isDropdownVisible) {
                        if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                            e.preventDefault();
                            renderSearchResults();
                            return;
                        }
                    }

                    const allItems = resultsContainer.querySelectorAll('.search-drop-item');
                    if (allItems.length === 0) return;

                    if (e.key === 'ArrowDown') {
                        e.preventDefault();
                        selectedSuggestionIndex++;
                        if (selectedSuggestionIndex >= allItems.length) {
                            selectedSuggestionIndex = 0; // Wrap to top
                        }
                        updateSelectedSuggestion();
                    } else if (e.key === 'ArrowUp') {
                        e.preventDefault();
                        selectedSuggestionIndex--;
                        if (selectedSuggestionIndex < 0) {
                            selectedSuggestionIndex = allItems.length - 1; // Wrap to bottom
                        }
                        updateSelectedSuggestion();
                    } else if (e.key === 'Enter') {
                        e.preventDefault();
                        if (selectedSuggestionIndex >= 0 && selectedSuggestionIndex < allItems.length) {
                            const target = allItems[selectedSuggestionIndex];
                            if (target && target.href) {
                                window.location.href = target.href;
                            }
                        } else if (allItems.length > 0) {
                            window.location.href = allItems[0].href;
                        }
                    } else if (e.key === 'Escape') {
                        searchDropdown.style.display = 'none';
                        selectedSuggestionIndex = -1;
                        searchInput.blur();
                    }
                });

                // Close dropdown on outside click
                document.addEventListener('click', function(e) {
                    if (searchForm && !searchForm.contains(e.target)) {
                        searchDropdown.style.display = 'none';
                        selectedSuggestionIndex = -1;
                    }
                });
            }

            // Keyboard shortcut: Ctrl+K / Cmd+K to focus search, Esc to blur
            document.addEventListener('keydown', function(e) {
                if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                    e.preventDefault();
                    if (searchInput) {
                        searchInput.focus();
                        searchInput.select();
                        renderSearchResults();
                    }
                }
                if (e.key === 'Escape') {
                    if (searchDropdown) searchDropdown.style.display = 'none';
                    if (searchInput) searchInput.blur();
                }
            });
            // ─── Global Instant Auto-Filter across Admin Console ───
            // Submits using window.location.pathname (not form.action) to work
            // correctly when the app runs inside a subdirectory (e.g. /premium-tech-ecommerce-1/).

            function adminAutoSubmit(form) {
                // Collect all form field values into URLSearchParams
                var params = new URLSearchParams();
                var els = form.elements;
                for (var i = 0; i < els.length; i++) {
                    var el = els[i];
                    if (!el.name || el.disabled) continue;
                    if ((el.type === 'checkbox' || el.type === 'radio') && !el.checked) continue;
                    params.append(el.name, el.value);
                }
                // Navigate to current pathname + new query string (avoids hardcoded action URL)
                window.location.href = window.location.pathname + '?' + params.toString();
            }

            // 1. Dropdown (SELECT) + date inputs → immediate submit
            document.addEventListener('change', function(e) {
                var el = e.target;
                if (!el) return;
                var currentPath = (window.location.pathname || '').toLowerCase();
                if (
                    currentPath.indexOf('/admin/products') !== -1 ||
                    currentPath.indexOf('/admin/categories') !== -1 ||
                    currentPath.indexOf('/admin/brands') !== -1 ||
                    currentPath.indexOf('/admin/orders') !== -1 ||
                    currentPath.indexOf('/admin/inventory') !== -1 ||
                    currentPath.indexOf('/admin/coupons') !== -1 ||
                    currentPath.indexOf('/admin/promotions') !== -1 ||
                    currentPath.indexOf('/admin/customers') !== -1 ||
                    currentPath.indexOf('/admin/reviews') !== -1 ||
                    currentPath.indexOf('/admin/questions') !== -1
                ) {
                    return;
                }
                if (el.closest('.modal-backdrop-layer, .modal-dialog-box, .account-modal-overlay, .account-modal-dialog, .modal, [data-no-auto-submit], [role="dialog"], #products-filter-form, #categories-filter-form, #brandsSearchForm, #admin-orders-filter-form, #inventory-filter-form, #coupons-filter-form, #promotions-filter-form, #customers-filter-form, #reviews-filter-form, #questions-filter-form')) return;
                var form = el.form;
                if (!form || !form.method || form.method.toUpperCase() !== 'GET') return;
                if (form.id === 'products-filter-form' || form.id === 'categories-filter-form' || form.id === 'brandsSearchForm' || form.id === 'admin-orders-filter-form' || form.id === 'inventory-filter-form' || form.id === 'coupons-filter-form' || form.id === 'promotions-filter-form' || form.id === 'customers-filter-form' || form.id === 'reviews-filter-form' || form.id === 'questions-filter-form') return;
                if (form.hasAttribute('data-no-auto-submit') || form.dataset.noAutoSubmit || form.closest('.modal-backdrop-layer, .modal-dialog-box, .modal, [data-no-auto-submit]')) return;
                if (el.dataset.noAutoSubmit || el.hasAttribute('data-no-auto-submit') || el.closest('[data-no-auto-submit]')) return;

                if (el.tagName === 'SELECT' || el.type === 'date') {
                    adminAutoSubmit(form);
                }
            });

            // 2. Text search inputs → debounced auto-submit (400ms)
            (function() {
                var debounceTimers = {};
                document.addEventListener('input', function(e) {
                    var el = e.target;
                    if (!el || (el.tagName !== 'INPUT' && el.tagName !== 'TEXTAREA')) return;
                    var currentPath = (window.location.pathname || '').toLowerCase();
                    if (
                        currentPath.indexOf('/admin/products') !== -1 ||
                        currentPath.indexOf('/admin/categories') !== -1 ||
                        currentPath.indexOf('/admin/brands') !== -1 ||
                        currentPath.indexOf('/admin/orders') !== -1 ||
                        currentPath.indexOf('/admin/inventory') !== -1 ||
                        currentPath.indexOf('/admin/coupons') !== -1 ||
                        currentPath.indexOf('/admin/promotions') !== -1 ||
                        currentPath.indexOf('/admin/customers') !== -1 ||
                        currentPath.indexOf('/admin/reviews') !== -1 ||
                        currentPath.indexOf('/admin/questions') !== -1
                    ) {
                        return;
                    }
                    if (el.type === 'checkbox' || el.type === 'radio' || el.type === 'file' || el.type === 'hidden') return;
                    if (el.closest('.modal-backdrop-layer, .modal-dialog-box, .account-modal-overlay, .account-modal-dialog, .modal, [data-no-auto-submit], [role="dialog"], #products-filter-form, #categories-filter-form, #brandsSearchForm, #admin-orders-filter-form, #inventory-filter-form, #coupons-filter-form, #promotions-filter-form, #customers-filter-form, #reviews-filter-form, #questions-filter-form')) return;
                    var form = el.form;
                    if (!form || !form.method || form.method.toUpperCase() !== 'GET') return;
                    if (form.id === 'products-filter-form' || form.id === 'categories-filter-form' || form.id === 'brandsSearchForm' || form.id === 'admin-orders-filter-form' || form.id === 'inventory-filter-form' || form.id === 'coupons-filter-form' || form.id === 'promotions-filter-form' || form.id === 'customers-filter-form' || form.id === 'reviews-filter-form' || form.id === 'questions-filter-form') return;
                    if (form.hasAttribute('data-no-auto-submit') || form.dataset.noAutoSubmit || form.closest('.modal-backdrop-layer, .modal-dialog-box, .modal, [data-no-auto-submit]')) return;
                    if (el.dataset.noAutoSubmit || el.hasAttribute('data-no-auto-submit') || el.closest('[data-no-auto-submit]')) return;

                    var key = el.name || el.id || 'default';
                    if (debounceTimers[key]) clearTimeout(debounceTimers[key]);
                    debounceTimers[key] = setTimeout(function() {
                        adminAutoSubmit(form);
                    }, 400);
                });
            })();

            // ─── Global Admin Floating Tooltip Engine ───
            (function() {
                var tooltip = document.createElement('div');
                tooltip.id = 'admin-floating-tooltip';
                document.body.appendChild(tooltip);

                var currentTarget = null;

                function showTip(el) {
                    var text = el.getAttribute('data-tooltip') || el.getAttribute('title');
                    if (!text || !text.trim()) return;

                    // Permanently remove native title to prevent OS-level double tooltip
                    if (el.hasAttribute('title')) {
                        el.setAttribute('data-tooltip', text.trim());
                        el.removeAttribute('title');
                    }

                    currentTarget = el;
                    tooltip.textContent = text.trim();
                    tooltip.classList.add('active');

                    var rect = el.getBoundingClientRect();
                    var tipRect = tooltip.getBoundingClientRect();

                    var viewportWidth = document.documentElement.clientWidth || window.innerWidth;
                    var padding = 12;

                    // Position vertically above the hovered element (or flip below if too close to top)
                    var top = rect.top - tipRect.height - 7;
                    if (top < 6) {
                        top = rect.bottom + 7;
                    }

                    // Smart horizontal anchoring:
                    // If target is towards the right side of the screen (e.g. table action buttons),
                    // align tooltip to right edge so it expands inwards away from screen boundary
                    var left;
                    if (rect.right > viewportWidth * 0.65) {
                        left = rect.right - tipRect.width;
                    } else if (rect.left < 160) {
                        left = rect.left;
                    } else {
                        left = rect.left + (rect.width / 2) - (tipRect.width / 2);
                    }

                    // Strict boundary clamping within visible viewport
                    if (left + tipRect.width > viewportWidth - padding) {
                        left = viewportWidth - tipRect.width - padding;
                    }
                    if (left < padding) {
                        left = padding;
                    }

                    tooltip.style.top = Math.round(top) + 'px';
                    tooltip.style.left = Math.round(left) + 'px';
                }

                function hideTip() {
                    currentTarget = null;
                    tooltip.classList.remove('active');
                }

                document.addEventListener('mouseover', function(e) {
                    var target = e.target.closest('[data-tooltip], [title]');
                    if (target) {
                        showTip(target);
                    }
                }, { passive: true });

                document.addEventListener('mouseout', function(e) {
                    var target = e.target.closest('[data-tooltip], [title]');
                    if (target && target === currentTarget) {
                        hideTip();
                    }
                }, { passive: true });

                window.addEventListener('scroll', hideTip, { passive: true });
            })();

            /* Admin Dynamic Header Notifications Controller */
            window.AdminNotifications = {
                latestId: <?= !empty($adminRecentNotifs) ? (int)$adminRecentNotifs[0]['id'] : 0 ?>,
                isOpen: false,
                init: function() {
                    var badge = document.getElementById('admin-notif-badge');
                    var seenId = parseInt(localStorage.getItem('admin_notif_seen_id') || '0', 10);
                    if (badge && this.latestId > 0 && this.latestId <= seenId) {
                        badge.style.display = 'none';
                    }
                },
                toggle: function() {
                    var dd = document.getElementById('admin-notif-dropdown');
                    if (!dd) return;
                    if (this.isOpen) {
                        this.close();
                    } else {
                        this.open();
                    }
                },
                open: function() {
                    var dd = document.getElementById('admin-notif-dropdown');
                    if (!dd) return;
                    dd.style.display = 'block';
                    this.isOpen = true;
                    this.fetchRecent();
                },
                close: function() {
                    var dd = document.getElementById('admin-notif-dropdown');
                    if (dd) dd.style.display = 'none';
                    this.isOpen = false;

                    // dropdown close korar sathe sathe notification count oi icon theke shore jabe
                    var badge = document.getElementById('admin-notif-badge');
                    if (badge) {
                        badge.style.display = 'none';
                    }
                    if (this.latestId > 0) {
                        localStorage.setItem('admin_notif_seen_id', this.latestId);
                    }
                },
                fetchRecent: function() {
                    var self = this;
                    fetch('/admin/notifications/recent?limit=3', {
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
                    var list = document.getElementById('admin-notif-list');
                    if (!list) return;

                    if (!items || items.length === 0) {
                        list.innerHTML = '<div class="admin-notif-empty"><span style="font-size:24px;">🔔</span><span>No notifications yet</span></div>';
                        return;
                    }

                    var self = this;
                    var html = '';
                    items.slice(0, 3).forEach(function(n) {
                        var type = (n.type || 'system').toLowerCase();
                        var timeAgo = n.time_ago || 'Just now';
                        var link = n.link || '/admin/notifications';
                        var title = n.title || 'Notification';
                        var msg = n.message || '';
                        var icon = self.getIconSvg(type);

                        html += '<a href="' + link + '" class="admin-notif-item">';
                        html += '  <div class="admin-notif-icon-box type-' + type + '">' + icon + '</div>';
                        html += '  <div class="admin-notif-item-body">';
                        html += '    <div class="admin-notif-item-title">' + self.escapeHtml(title) + '</div>';
                        if (msg) {
                            html += '    <div class="admin-notif-item-msg">' + self.escapeHtml(msg) + '</div>';
                        }
                        html += '    <div class="admin-notif-item-time">' + self.escapeHtml(timeAgo) + '</div>';
                        html += '  </div>';
                        html += '</a>';
                    });

                    list.innerHTML = html;
                },
                escapeHtml: function(str) {
                    var div = document.createElement('div');
                    div.textContent = str;
                    return div.innerHTML;
                }
            };

            AdminNotifications.init();

            // Close on outside click
            document.addEventListener('click', function(e) {
                var wrap = document.getElementById('admin-notif-wrap');
                if (wrap && !wrap.contains(e.target)) {
                    window.AdminNotifications.close();
                }
            });

            // Close on Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    window.AdminNotifications.close();
                }
            });
        })();
    </script>

    <!-- Admin Premium Confirmation Modal -->
    <div id="admin-confirm-modal" class="admin-confirm-backdrop" role="dialog" aria-modal="true" aria-labelledby="admin-confirm-title" aria-describedby="admin-confirm-message">
        <div class="admin-confirm-card">
            <button type="button" class="admin-confirm-close-btn" id="admin-confirm-close" aria-label="Close dialog">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>

            <div class="admin-confirm-icon-wrap">
                <div class="admin-confirm-icon-pulse"></div>
                <div class="admin-confirm-icon-inner" id="admin-confirm-icon">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="3 6 5 6 21 6"></polyline>
                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                        <line x1="10" y1="11" x2="10" y2="17"></line>
                        <line x1="14" y1="11" x2="14" y2="17"></line>
                    </svg>
                </div>
            </div>

            <div class="admin-confirm-body">
                <h3 class="admin-confirm-title" id="admin-confirm-title">Confirm Deletion</h3>
                <p class="admin-confirm-msg" id="admin-confirm-message">Are you sure you want to permanently delete this item? This action cannot be undone.</p>
            </div>

            <div class="admin-confirm-actions">
                <button type="button" class="admin-confirm-btn admin-confirm-btn-cancel" id="admin-confirm-cancel">
                    Cancel
                </button>
                <button type="button" class="admin-confirm-btn admin-confirm-btn-danger" id="admin-confirm-proceed">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="3 6 5 6 21 6"></polyline>
                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                    </svg>
                    <span id="admin-confirm-proceed-text">Yes, Delete</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Admin Global Confirmation Modal Controller & Universal Form Interceptor -->
    <script>
        (function() {
            var activeModalCleanup = null;

            window.AdminConfirm = function(options) {
                return new Promise(function(resolve) {
                    if (typeof activeModalCleanup === 'function') {
                        activeModalCleanup(false);
                    }

                    options = options || {};
                    var title = options.title || 'Confirm Deletion';
                    var message = options.message || options.text || 'Are you sure you want to permanently delete this? This action cannot be undone.';
                    var confirmText = options.confirmText || 'Yes, Delete';
                    var cancelText = options.cancelText || 'Cancel';
                    var type = options.type || 'danger';

                    var modal = document.getElementById('admin-confirm-modal');
                    var titleEl = document.getElementById('admin-confirm-title');
                    var msgEl = document.getElementById('admin-confirm-message');
                    var proceedBtn = document.getElementById('admin-confirm-proceed');
                    var proceedText = document.getElementById('admin-confirm-proceed-text');
                    var cancelBtn = document.getElementById('admin-confirm-cancel');
                    var closeBtn = document.getElementById('admin-confirm-close');
                    var iconInner = document.getElementById('admin-confirm-icon');

                    if (!modal) {
                        resolve(confirm(message));
                        return;
                    }

                    titleEl.textContent = title;
                    msgEl.textContent = message;
                    proceedText.textContent = confirmText;
                    cancelBtn.textContent = cancelText;

                    var warningIconSvg = '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>';
                    var dangerIconSvg = '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>';
                    var warningBtnSvg = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>';
                    var dangerBtnSvg = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>';

                    if (iconInner) {
                        if (type === 'warning') {
                            iconInner.classList.add('is-warning');
                            iconInner.innerHTML = warningIconSvg;
                        } else {
                            iconInner.classList.remove('is-warning');
                            iconInner.innerHTML = dangerIconSvg;
                        }
                    }

                    if (proceedBtn) {
                        var btnSvgEl = proceedBtn.querySelector('svg');
                        if (type === 'warning') {
                            if (btnSvgEl) btnSvgEl.outerHTML = warningBtnSvg;
                            proceedBtn.style.background = 'linear-gradient(135deg, #EA580C 0%, #C2410C 100%)';
                            proceedBtn.style.boxShadow = '0 4px 14px rgba(234, 88, 12, 0.28)';
                        } else {
                            if (btnSvgEl) btnSvgEl.outerHTML = dangerBtnSvg;
                            proceedBtn.style.background = 'linear-gradient(135deg, #EF4444 0%, #DC2626 100%)';
                            proceedBtn.style.boxShadow = '0 4px 14px rgba(220, 38, 38, 0.28)';
                        }
                    }

                    modal.style.display = 'flex';
                    void modal.offsetWidth;
                    modal.classList.add('is-active');

                    var isResolved = false;

                    function cleanup(result) {
                        if (isResolved) return;
                        isResolved = true;
                        activeModalCleanup = null;

                        modal.classList.remove('is-active');
                        setTimeout(function() {
                            if (!modal.classList.contains('is-active')) {
                                modal.style.display = 'none';
                            }
                        }, 220);

                        proceedBtn.removeEventListener('click', onProceed);
                        cancelBtn.removeEventListener('click', onCancel);
                        closeBtn.removeEventListener('click', onCancel);
                        document.removeEventListener('keydown', onKey);
                        modal.removeEventListener('click', onBackdrop);

                        if (result) {
                            if (typeof options.onConfirm === 'function') options.onConfirm();
                            resolve(true);
                        } else {
                            if (typeof options.onCancel === 'function') options.onCancel();
                            resolve(false);
                        }
                    }

                    function onProceed() { cleanup(true); }
                    function onCancel() { cleanup(false); }

                    function onKey(e) {
                        if (e.key === 'Escape') {
                            e.preventDefault();
                            cleanup(false);
                        }
                    }

                    function onBackdrop(e) {
                        if (e.target === modal) {
                            cleanup(false);
                        }
                    }

                    activeModalCleanup = cleanup;

                    proceedBtn.addEventListener('click', onProceed);
                    cancelBtn.addEventListener('click', onCancel);
                    closeBtn.addEventListener('click', onCancel);
                    document.addEventListener('keydown', onKey);
                    modal.addEventListener('click', onBackdrop);

                    setTimeout(function() {
                        cancelBtn.focus();
                    }, 50);
                });
            };

            window.AdminConfirm.confirmDiscard = window.AdminConfirm;
            window.AdminConfirm.confirm = window.AdminConfirm;

            // Global submit interception for delete / destructive forms across all admin views
            document.addEventListener('submit', function(e) {
                var form = e.target;
                if (!form || form.tagName !== 'FORM') return;

                if (form.dataset.adminConfirmed === 'true') {
                    form.removeAttribute('data-admin-confirmed');
                    return;
                }

                var action = (form.getAttribute('action') || '').toLowerCase();
                var onsubmitStr = form.getAttribute('onsubmit') || '';
                var isExplicitConfirm = form.hasAttribute('data-confirm') || onsubmitStr.includes('confirm(');
                var isDeleteAction = action.includes('/delete') || action.includes('/cancel') || action.includes('/destroy');
                var hasDeleteButton = form.querySelector('.btn-act-del, .btn-danger, .btn-danger-soft, .btn-cancel-order, .delete-slide-form') !== null;

                if (isExplicitConfirm || isDeleteAction || hasDeleteButton) {
                    if (form.checkValidity && !form.checkValidity()) {
                        form.reportValidity();
                        return;
                    }

                    e.preventDefault();
                    e.stopImmediatePropagation();

                    var msg = form.getAttribute('data-confirm');
                    if (!msg && onsubmitStr) {
                        var match = onsubmitStr.match(/confirm\(\s*['"](.*?)['"]\s*\)/s);
                        if (match && match[1]) {
                            msg = match[1].replace(/\\'/g, "'").replace(/\\"/g, '"');
                        }
                    }
                    if (!msg) {
                        msg = 'Are you sure you want to permanently delete this item? This action cannot be undone.';
                    }

                    var title = form.getAttribute('data-confirm-title');
                    if (!title) {
                        if (action.includes('/cancel')) {
                            title = 'Cancel Order';
                        } else if (action.includes('featured') || action.includes('unfeature')) {
                            title = 'Remove Featured Product';
                        } else if (action.includes('/products/')) {
                            title = 'Delete Product';
                        } else {
                            title = 'Confirm Deletion';
                        }
                    }

                    var btnText = form.getAttribute('data-confirm-btn') || (action.includes('/cancel') ? 'Yes, Cancel' : 'Yes, Delete');

                    window.AdminConfirm({
                        title: title,
                        message: msg,
                        confirmText: btnText,
                        type: 'danger',
                        onConfirm: function() {
                            form.dataset.adminConfirmed = 'true';
                            form.submit();
                        }
                    });

                    return false;
                }
            }, true);
        })();
    </script>
</body>
</html>
