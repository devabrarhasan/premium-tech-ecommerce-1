<?php
/**
 * Admin Notifications Center View
 * Modern, High-Contrast Executive Light Design System
 * 
 * @var array $notifications
 * @var int $total
 * @var int $currentPage
 * @var int $totalPages
 * @var int $perPage
 * @var array $stats
 * @var array $filters
 * @var array $customers
 * @var string $pageTitle
 */
use App\Core\View;
use App\Core\Session;
use App\Core\Security\Csrf;

$currentType = $filters['type'] ?? 'all';
$currentStatus = $filters['status'] ?? 'all';
$searchQuery = $filters['search'] ?? '';
?>

<div style="max-width: 1400px; margin: 0 auto; padding-bottom: 60px;">

    <!-- 1. Header Section -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <div>
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 4px;">
                <h1 style="font-size: 24px; font-weight: 800; color: #0F172A; letter-spacing: -0.025em; margin: 0;">
                    Notifications Center
                </h1>
                <span id="notif-total-badge" style="background: #EFF6FF; color: #2563EB; border: 1px solid #BFDBFE; font-size: 12px; font-weight: 700; padding: 2px 10px; border-radius: 9999px;">
                    <?= number_format($stats['total'] ?? $total) ?> Total
                </span>
                <?php if (($stats['unread'] ?? 0) > 0): ?>
                    <span id="notif-unread-badge" style="background: #FEF3C7; color: #B45309; border: 1px solid #FDE68A; font-size: 12px; font-weight: 700; padding: 2px 10px; border-radius: 9999px;">
                        <?= (int) $stats['unread'] ?> Unread
                    </span>
                <?php endif; ?>
            </div>
            <p style="font-size: 13.5px; color: #64748B; margin: 0;">
                Monitor customer activity alerts, order event notifications, system triggers, and broadcast announcements.
            </p>
        </div>

        <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
            <!-- Compose Notification Button -->
            <button type="button" id="btn-open-compose-modal" style="background: #2563EB; color: #FFFFFF; border: 1px solid #2563EB; padding: 9px 18px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 2px 6px rgba(37,99,235,0.25); transition: all 0.15s ease;" onmouseover="this.style.background='#1D4ED8';" onmouseout="this.style.background='#2563EB';">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                <span>Send Notification</span>
            </button>

            <!-- Mark All Read Button -->
            <button type="button" id="btn-mark-all-read" style="background: #FFFFFF; border: 1px solid #CBD5E1; color: #334155; padding: 9px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05); transition: all 0.15s ease;" onmouseover="this.style.background='#F8FAFC'; this.style.borderColor='#94A3B8';" onmouseout="this.style.background='#FFFFFF'; this.style.borderColor='#CBD5E1';">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                <span>Mark All Read</span>
            </button>

            <!-- Refresh Button -->
            <a href="/admin/notifications" style="background: #FFFFFF; border: 1px solid #CBD5E1; color: #334155; padding: 9px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05); transition: all 0.15s ease;" onmouseover="this.style.background='#F8FAFC'; this.style.borderColor='#94A3B8';" onmouseout="this.style.background='#FFFFFF'; this.style.borderColor='#CBD5E1';">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"/></svg>
                <span>Refresh</span>
            </a>
        </div>
    </div>

    <!-- Flash Alerts -->
    <?php if ($msg = Session::getFlash('success')): ?>
        <div style="background: #ECFDF5; border: 1px solid #A7F3D0; color: #059669; padding: 12px 16px; border-radius: 10px; font-size: 13.5px; margin-bottom: 22px; display: flex; align-items: center; gap: 10px; font-weight: 600; box-shadow: 0 1px 2px rgba(16, 185, 129, 0.05);">
            <span style="font-size: 16px;">✓</span> <?= View::e($msg) ?>
        </div>
    <?php endif; ?>

    <?php if ($msg = Session::getFlash('error')): ?>
        <div style="background: #FEF2F2; border: 1px solid #FECACA; color: #DC2626; padding: 12px 16px; border-radius: 10px; font-size: 13.5px; margin-bottom: 22px; display: flex; align-items: center; gap: 10px; font-weight: 600; box-shadow: 0 1px 2px rgba(239, 68, 68, 0.05);">
            <span style="font-size: 16px;">⚠️</span> <?= View::e($msg) ?>
        </div>
    <?php endif; ?>

    <!-- 2. KPI Metric Cards (4 Cards Grid) -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 18px; margin-bottom: 24px;">
        
        <!-- Card 1: Total Notifications -->
        <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-top: 3.5px solid #2563EB; border-radius: 16px; padding: 22px 24px; display: flex; align-items: center; gap: 18px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04), 0 4px 12px rgba(15, 23, 42, 0.02); transition: all 0.2s ease;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(37, 99, 235, 0.10)';" onmouseout="this.style.transform='none'; this.style.boxShadow='0 1px 3px rgba(15, 23, 42, 0.04), 0 4px 12px rgba(15, 23, 42, 0.02)';">
            <div style="width: 52px; height: 52px; border-radius: 14px; background-color: #EFF6FF; border: 1.5px solid #BFDBFE; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#2563EB" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                    <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                </svg>
            </div>
            <div>
                <div style="font-size: 11.5px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 4px;">
                    Total Alerts
                </div>
                <div style="font-size: 26px; font-weight: 800; color: #0F172A; line-height: 1.1; letter-spacing: -0.02em;">
                    <?= number_format($stats['total'] ?? 0) ?>
                </div>
                <div style="font-size: 11.5px; color: #2563EB; margin-top: 4px; font-weight: 600;">
                    🔔 All system dispatches
                </div>
            </div>
        </div>

        <!-- Card 2: Unread Notices -->
        <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-top: 3.5px solid #F59E0B; border-radius: 16px; padding: 22px 24px; display: flex; align-items: center; gap: 18px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04), 0 4px 12px rgba(15, 23, 42, 0.02); transition: all 0.2s ease;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(245, 158, 11, 0.10)';" onmouseout="this.style.transform='none'; this.style.boxShadow='0 1px 3px rgba(15, 23, 42, 0.04), 0 4px 12px rgba(15, 23, 42, 0.02)';">
            <div style="width: 52px; height: 52px; border-radius: 14px; background-color: #FFFBEB; border: 1.5px solid #FDE68A; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#D97706" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
            </div>
            <div>
                <div style="font-size: 11.5px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 4px;">
                    Unread Alerts
                </div>
                <div style="font-size: 26px; font-weight: 800; color: #0F172A; line-height: 1.1; letter-spacing: -0.02em;">
                    <?= number_format($stats['unread'] ?? 0) ?>
                </div>
                <div style="font-size: 11.5px; color: <?= ($stats['unread'] ?? 0) > 0 ? '#D97706' : '#64748B' ?>; margin-top: 4px; font-weight: 600;">
                    <?= ($stats['unread'] ?? 0) > 0 ? '⚠️ Requires attention' : '✓ All caught up' ?>
                </div>
            </div>
        </div>

        <!-- Card 3: Orders & Deliveries -->
        <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-top: 3.5px solid #10B981; border-radius: 16px; padding: 22px 24px; display: flex; align-items: center; gap: 18px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04), 0 4px 12px rgba(15, 23, 42, 0.02); transition: all 0.2s ease;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(16, 185, 129, 0.10)';" onmouseout="this.style.transform='none'; this.style.boxShadow='0 1px 3px rgba(15, 23, 42, 0.04), 0 4px 12px rgba(15, 23, 42, 0.02)';">
            <div style="width: 52px; height: 52px; border-radius: 14px; background-color: #ECFDF5; border: 1.5px solid #A7F3D0; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="1" y="3" width="15" height="13"></rect>
                    <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                    <circle cx="5.5" cy="18.5" r="2.5"></circle>
                    <circle cx="18.5" cy="18.5" r="2.5"></circle>
                </svg>
            </div>
            <div>
                <div style="font-size: 11.5px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 4px;">
                    Order &amp; Deliveries
                </div>
                <div style="font-size: 26px; font-weight: 800; color: #0F172A; line-height: 1.1; letter-spacing: -0.02em;">
                    <?= number_format($stats['order_alerts'] ?? 0) ?>
                </div>
                <div style="font-size: 11.5px; color: #059669; margin-top: 4px; font-weight: 600;">
                    📦 Commerce events
                </div>
            </div>
        </div>

        <!-- Card 4: System & Stock Notices -->
        <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-top: 3.5px solid #8B5CF6; border-radius: 16px; padding: 22px 24px; display: flex; align-items: center; gap: 18px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04), 0 4px 12px rgba(15, 23, 42, 0.02); transition: all 0.2s ease;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(139, 92, 246, 0.10)';" onmouseout="this.style.transform='none'; this.style.boxShadow='0 1px 3px rgba(15, 23, 42, 0.04), 0 4px 12px rgba(15, 23, 42, 0.02)';">
            <div style="width: 52px; height: 52px; border-radius: 14px; background-color: #F5F3FF; border: 1.5px solid #DDD6FE; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#7C3AED" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2L2 7l10 5 10-5-10-5z"></path>
                    <path d="M2 17l10 5 10-5"></path>
                    <path d="M2 12l10 5 10-5"></path>
                </svg>
            </div>
            <div>
                <div style="font-size: 11.5px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 4px;">
                    System &amp; Stock
                </div>
                <div style="font-size: 26px; font-weight: 800; color: #0F172A; line-height: 1.1; letter-spacing: -0.02em;">
                    <?= number_format($stats['system_alerts'] ?? 0) ?>
                </div>
                <div style="font-size: 11.5px; color: #7C3AED; margin-top: 4px; font-weight: 600;">
                    ⚙️ Store triggers
                </div>
            </div>
        </div>

    </div>

    <!-- 3. Notification Type Tabs -->
    <div id="notif-tabs-container" style="display: flex; gap: 8px; overflow-x: auto; padding-bottom: 6px; margin-bottom: 22px; -webkit-overflow-scrolling: touch;">
        <?php
        $baseParams = $filters;
        unset($baseParams['type']);
        $makeTypeUrl = function(string $type) use ($baseParams) {
            $p = array_merge($baseParams, ['type' => $type, 'page' => 1]);
            return '/admin/notifications?' . http_build_query($p);
        };
        $typesList = [
            'all' => ['label' => '📋 All Alerts', 'bg' => '#F1F5F9', 'color' => '#475569'],
            'order' => ['label' => '📦 Orders', 'bg' => '#EFF6FF', 'color' => '#2563EB'],
            'payment' => ['label' => '💳 Payments', 'bg' => '#ECFDF5', 'color' => '#059669'],
            'delivery' => ['label' => '🚚 Delivery', 'bg' => '#FFFBEB', 'color' => '#D97706'],
            'system' => ['label' => '🔔 System', 'bg' => '#F5F3FF', 'color' => '#7C3AED'],
            'stock' => ['label' => '⚠️ Stock', 'bg' => '#FEF2F2', 'color' => '#DC2626'],
            'promotion' => ['label' => '🏷️ Promotions', 'bg' => '#FDF2F8', 'color' => '#DB2777'],
        ];
        ?>
        <?php foreach ($typesList as $typeKey => $tInfo): ?>
            <a href="<?= $makeTypeUrl($typeKey) ?>" class="notif-tab-item <?= $currentType === $typeKey ? 'active' : '' ?>" style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; border-radius: 9999px; text-decoration: none; font-size: 13px; font-weight: 600; white-space: nowrap; transition: all 0.15s ease; <?= $currentType === $typeKey ? 'background: #2563EB; color: #FFFFFF; box-shadow: 0 2px 8px rgba(37,99,235,0.3);' : 'background: #FFFFFF; color: #475569; border: 1px solid #E2E8F0;' ?>">
                <span><?= $tInfo['label'] ?></span>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- 4. Search & Status Filter Toolbar -->
    <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 20px 22px; margin-bottom: 24px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);">
        <form id="notif-filter-form" data-no-auto-submit="true" method="GET" action="/admin/notifications" style="display: flex; gap: 14px; flex-wrap: wrap; align-items: flex-end;">
            <input type="hidden" name="type" value="<?= View::e($currentType) ?>">

            <!-- Search Field -->
            <div style="flex: 1; min-width: 260px;">
                <label for="searchInput" style="display: block; font-size: 11.5px; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 8px;">
                    Search Notifications
                </label>
                <div style="position: relative;">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); pointer-events: none;">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <input type="text" id="searchInput" name="search" data-no-auto-submit="true" autocomplete="off" value="<?= View::e($filters['search'] ?? '') ?>" placeholder="Search notification title, message, or customer name..." style="width: 100%; padding: 10px 42px 10px 42px; background: #F8FAFC; border: 1px solid #CBD5E1; border-radius: 10px; color: #0F172A; font-size: 13.5px; outline: none; transition: all 0.15s ease;" onfocus="this.style.borderColor='#2563EB'; this.style.background='#FFFFFF'; this.style.boxShadow='0 0 0 3px rgba(37,99,235,0.1)';" onblur="this.style.borderColor='#CBD5E1'; this.style.background='#F8FAFC'; this.style.boxShadow='none';">
                    <span id="search-live-indicator" style="display: none; position: absolute; right: 38px; top: 50%; width: 14px; height: 14px; border: 2px solid #CBD5E1; border-top-color: #2563EB; border-radius: 50%; animation: spin 0.6s linear infinite; pointer-events: none;"></span>
                    <button type="button" id="search-clear-btn" style="display: <?= !empty($filters['search']) ? 'inline-flex' : 'none' ?>; position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; font-size: 18px; color: #94A3B8; cursor: pointer; line-height: 1;" title="Clear search">&times;</button>
                </div>
            </div>

            <!-- Read Status Filter -->
            <div style="min-width: 170px;">
                <label for="statusSelect" style="display: block; font-size: 11.5px; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 8px;">
                    Read Status
                </label>
                <select id="statusSelect" name="status" data-no-auto-submit="true" style="width: 100%; padding: 10px 14px; background: #F8FAFC; border: 1px solid #CBD5E1; border-radius: 10px; color: #0F172A; font-size: 13.5px; outline: none; transition: all 0.15s ease; cursor: pointer;" onfocus="this.style.borderColor='#2563EB'; this.style.background='#FFFFFF';" onblur="this.style.borderColor='#CBD5E1'; this.style.background='#F8FAFC';">
                    <option value="all" <?= $currentStatus === 'all' ? 'selected' : '' ?>>All Statuses</option>
                    <option value="unread" <?= $currentStatus === 'unread' ? 'selected' : '' ?>>⚠️ Unread Only</option>
                    <option value="read" <?= $currentStatus === 'read' ? 'selected' : '' ?>>✓ Read Only</option>
                </select>
            </div>

            <!-- Reset Button -->
            <div style="display: flex; gap: 8px; align-items: center;">
                <?php
                $hasFilters = (!empty($filters['search']) || ($filters['status'] ?? 'all') !== 'all' || ($filters['type'] ?? 'all') !== 'all');
                ?>
                <a href="/admin/notifications" id="filter-reset-btn" style="background: #FFFFFF; border: 1px solid #CBD5E1; color: #64748B; padding: 10px 16px; border-radius: 10px; font-size: 13.5px; font-weight: 600; text-decoration: none; display: <?= $hasFilters ? 'inline-flex' : 'none' ?>; align-items: center; gap: 6px; transition: all 0.15s ease;" onmouseover="this.style.background='#F8FAFC'; this.style.color='#0F172A';" onmouseout="this.style.background='#FFFFFF'; this.style.color='#64748B';">
                    <span>Reset</span>
                </a>
            </div>
        </form>
    </div>

    <!-- 5. Notifications List Table Card -->
    <input type="hidden" id="notifCsrfToken" value="<?= View::e(Csrf::token()) ?>">

    <div id="notif-table-container" style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 16px; overflow: hidden; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04), 0 4px 12px rgba(15, 23, 42, 0.02); transition: opacity 0.15s ease;">
        
        <!-- Table Top Header Strip -->
        <div style="background: #F8FAFC; border-bottom: 1px solid #E2E8F0; padding: 14px 22px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px;">
            <div style="font-size: 13.5px; font-weight: 700; color: #0F172A; display: flex; align-items: center; gap: 8px;">
                <span>Dispatched Notifications Log</span>
            </div>
            <div style="font-size: 12.5px; color: #64748B;">
                Showing <strong><?= count($notifications) ?></strong> of <strong><?= number_format($total) ?></strong> entries
            </div>
        </div>

        <!-- Table Responsive Container -->
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
                <thead>
                    <tr style="background: #F8FAFC; border-bottom: 1px solid #E2E8F0;">
                        <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; text-transform: uppercase; color: #475569; letter-spacing: 0.05em; min-width: 130px;">Type</th>
                        <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; text-transform: uppercase; color: #475569; letter-spacing: 0.05em; min-width: 320px;">Notification Details</th>
                        <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; text-transform: uppercase; color: #475569; letter-spacing: 0.05em; min-width: 180px;">Recipient</th>
                        <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; text-transform: uppercase; color: #475569; letter-spacing: 0.05em; min-width: 120px;">Status</th>
                        <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; text-transform: uppercase; color: #475569; letter-spacing: 0.05em; min-width: 140px;">Date &amp; Time</th>
                        <th style="padding: 14px 20px; font-size: 11.5px; font-weight: 700; text-transform: uppercase; color: #475569; letter-spacing: 0.05em; text-align: right; min-width: 110px;">Actions</th>
                    </tr>
                </thead>
                <tbody style="divide-y: 1px solid #F1F5F9;">
                    <?php if (empty($notifications)): ?>
                        <tr>
                            <td colspan="6" style="padding: 56px 24px; text-align: center;">
                                <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; max-width: 400px; margin: 0 auto;">
                                    <div style="width: 68px; height: 68px; border-radius: 20px; background: #F8FAFC; border: 1.5px solid #E2E8F0; display: flex; align-items: center; justify-content: center; font-size: 30px; margin-bottom: 16px; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);">
                                        🔔
                                    </div>
                                    <h3 style="font-size: 17px; font-weight: 800; color: #0F172A; margin: 0 0 6px 0;">
                                        No Notifications Found
                                    </h3>
                                    <p style="font-size: 13.5px; color: #64748B; margin: 0 0 16px 0; line-height: 1.5;">
                                        <?php if (!empty($filters['search']) || ($filters['status'] ?? 'all') !== 'all' || ($filters['type'] ?? 'all') !== 'all'): ?>
                                            No notifications matched your filter criteria. Try resetting filters.
                                        <?php else: ?>
                                            There are no notifications logged in the system yet.
                                        <?php endif; ?>
                                    </p>
                                    <?php if (!empty($filters['search']) || ($filters['status'] ?? 'all') !== 'all' || ($filters['type'] ?? 'all') !== 'all'): ?>
                                        <a href="/admin/notifications" style="background: #2563EB; color: #FFFFFF; padding: 8px 18px; border-radius: 8px; font-size: 13px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 2px 6px rgba(37,99,235,0.2);">
                                            Clear Filters
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($notifications as $n): ?>
                            <?php
                            $isRead = !empty($n['is_read']);
                            $typeKey = strtolower((string) ($n['type'] ?? 'system'));
                            $typeBadge = match ($typeKey) {
                                'order' => ['label' => 'Order', 'bg' => '#EFF6FF', 'color' => '#2563EB', 'border' => '#BFDBFE'],
                                'payment' => ['label' => 'Payment', 'bg' => '#ECFDF5', 'color' => '#059669', 'border' => '#A7F3D0'],
                                'delivery' => ['label' => 'Delivery', 'bg' => '#FFFBEB', 'color' => '#D97706', 'border' => '#FDE68A'],
                                'stock' => ['label' => 'Stock Alert', 'bg' => '#FEF2F2', 'color' => '#DC2626', 'border' => '#FECACA'],
                                'promotion' => ['label' => 'Promotion', 'bg' => '#FDF2F8', 'color' => '#DB2777', 'border' => '#FBCFE8'],
                                default => ['label' => 'System', 'bg' => '#F5F3FF', 'color' => '#7C3AED', 'border' => '#DDD6FE'],
                            };
                            $recipientName = !empty($n['user_name']) ? $n['user_name'] : (!empty($n['user_id']) ? 'Customer #' . $n['user_id'] : 'All Customers (Broadcast)');
                            ?>
                            <tr style="border-bottom: 1px solid #F1F5F9; <?= !$isRead ? 'background: #FAF5FF;' : '' ?> transition: background 0.15s ease;" onmouseover="this.style.background='#F8FAFC';" onmouseout="this.style.background='<?= !$isRead ? '#FAF5FF' : '#FFFFFF' ?>';">
                                
                                <!-- Type Badge -->
                                <td style="padding: 16px 18px; vertical-align: top;">
                                    <span style="display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: 9999px; font-size: 11px; font-weight: 700; background: <?= $typeBadge['bg'] ?>; color: <?= $typeBadge['color'] ?>; border: 1px solid <?= $typeBadge['border'] ?>;">
                                        <?= View::e($typeBadge['label']) ?>
                                    </span>
                                </td>

                                <!-- Notification Content -->
                                <td style="padding: 16px 18px; vertical-align: top;">
                                    <div style="display: flex; flex-direction: column; gap: 4px;">
                                        <div style="font-size: 13.5px; font-weight: 700; color: #0F172A;">
                                            <?= View::e($n['title']) ?>
                                        </div>
                                        <div style="font-size: 12.5px; color: #475569; line-height: 1.5; max-width: 520px; white-space: pre-wrap; word-break: break-word;">
                                            <?= View::e($n['message']) ?>
                                        </div>
                                        <?php if (!empty($n['link'])): ?>
                                            <div style="margin-top: 4px;">
                                                <a href="<?= View::e($n['link']) ?>" target="_blank" style="display: inline-flex; align-items: center; gap: 4px; font-size: 11.5px; font-weight: 600; color: #2563EB; text-decoration: none;">
                                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                                                    <span>View Target Link</span>
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </td>

                                <!-- Recipient -->
                                <td style="padding: 16px 18px; vertical-align: top;">
                                    <div style="display: flex; flex-direction: column; gap: 2px;">
                                        <span style="font-size: 13px; font-weight: 700; color: #0F172A;">
                                            <?= View::e($recipientName) ?>
                                        </span>
                                        <?php if (!empty($n['user_email'])): ?>
                                            <span style="font-size: 11.5px; color: #64748B;">
                                                <?= View::e($n['user_email']) ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </td>

                                <!-- Status Badge -->
                                <td style="padding: 16px 18px; vertical-align: top;">
                                    <?php if ($isRead): ?>
                                        <span style="display: inline-flex; align-items: center; gap: 4px; padding: 2px 8px; border-radius: 9999px; font-size: 11px; font-weight: 700; background: #F1F5F9; color: #64748B;">
                                            ✓ Read
                                        </span>
                                    <?php else: ?>
                                        <span style="display: inline-flex; align-items: center; gap: 4px; padding: 2px 8px; border-radius: 9999px; font-size: 11px; font-weight: 700; background: #FEF3C7; color: #B45309; border: 1px solid #FDE68A;">
                                            <span style="width: 6px; height: 6px; border-radius: 50%; background: #D97706; display: inline-block;"></span>
                                            Unread
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <!-- Date & Time -->
                                <td style="padding: 16px 18px; vertical-align: top; white-space: nowrap;">
                                    <div style="font-size: 12.5px; font-weight: 600; color: #334155;">
                                        <?= date('M d, Y', strtotime((string) $n['created_at'])) ?>
                                    </div>
                                    <div style="font-size: 11px; color: #94A3B8;">
                                        <?= date('h:i A', strtotime((string) $n['created_at'])) ?>
                                    </div>
                                </td>

                                <!-- Actions -->
                                <td style="padding: 16px 20px; vertical-align: top; text-align: right;">
                                    <div style="display: flex; gap: 6px; align-items: center; justify-content: flex-end;">
                                        <!-- Eye Icon: View Details Modal -->
                                        <button type="button" 
                                                class="btn-notif-view"
                                                title="View Details"
                                                data-title="<?= View::e($n['title']) ?>"
                                                data-message="<?= View::e($n['message']) ?>"
                                                data-type="<?= View::e(ucfirst($typeKey)) ?>"
                                                data-recipient="<?= View::e($recipientName) ?>"
                                                data-date="<?= date('M d, Y h:i A', strtotime((string) $n['created_at'])) ?>"
                                                data-link="<?= View::e($n['link'] ?? '') ?>"
                                                style="width: 34px; height: 34px; border-radius: 8px; background: #EFF6FF; border: 1px solid #BFDBFE; color: #2563EB; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.15s ease;">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                        </button>

                                        <!-- Mark as Read Icon (if unread) -->
                                        <?php if (!$isRead): ?>
                                            <button type="button" 
                                                    class="btn-notif-mark-read"
                                                    title="Mark as Read"
                                                    data-id="<?= (int) $n['id'] ?>"
                                                    style="width: 34px; height: 34px; border-radius: 8px; background: #ECFDF5; border: 1px solid #A7F3D0; color: #059669; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.15s ease;">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                    <polyline points="20 6 9 17 4 12"></polyline>
                                                </svg>
                                            </button>
                                        <?php endif; ?>

                                        <!-- Delete Icon -->
                                        <button type="button" 
                                                class="btn-notif-delete"
                                                title="Delete Notification"
                                                data-id="<?= (int) $n['id'] ?>"
                                                style="width: 34px; height: 34px; border-radius: 8px; background: #FEF2F2; border: 1px solid #FECACA; color: #DC2626; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.15s ease;">
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="3 6 5 6 21 6"></polyline>
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination Bar -->
        <?php if ($totalPages > 1): ?>
            <div style="display: flex; justify-content: space-between; align-items: center; padding: 16px 22px; border-top: 1px solid #E2E8F0; background: #F8FAFC; flex-wrap: wrap; gap: 14px;">
                <div style="font-size: 13px; color: #64748B;">
                    Showing page <strong><?= $currentPage ?></strong> of <strong><?= $totalPages ?></strong> (Total <strong><?= number_format($total) ?></strong> entries)
                </div>
                <div style="display: flex; gap: 5px; align-items: center;">
                    <?php
                    $queryParams = $_GET;
                    if ($currentPage > 1):
                        $queryParams['page'] = $currentPage - 1;
                    ?>
                        <a href="/admin/notifications?<?= http_build_query($queryParams) ?>" style="padding: 6px 12px; border-radius: 8px; background: #FFFFFF; border: 1px solid #CBD5E1; color: #334155; text-decoration: none; font-size: 12.5px; font-weight: 600; box-shadow: 0 1px 2px rgba(15,23,42,0.03);">
                            ‹ Previous
                        </a>
                    <?php endif; ?>

                    <?php for ($p = 1; $p <= $totalPages; $p++): 
                        if ($p === 1 || $p === $totalPages || abs($p - $currentPage) <= 2):
                            $queryParams['page'] = $p;
                            $isActive = ($p === $currentPage);
                    ?>
                        <a href="/admin/notifications?<?= http_build_query($queryParams) ?>" style="padding: 6px 12px; border-radius: 8px; <?= $isActive ? 'background: #2563EB; border: 1px solid #2563EB; color: #FFFFFF; font-weight: 700; box-shadow: 0 2px 4px rgba(37,99,235,0.2);' : 'background: #FFFFFF; border: 1px solid #CBD5E1; color: #334155; font-weight: 600;' ?> text-decoration: none; font-size: 12.5px;">
                            <?= $p ?>
                        </a>
                    <?php elseif ($p === 2 || $p === $totalPages - 1): ?>
                        <span style="color: #94A3B8; padding: 0 4px; font-size: 12px;">…</span>
                    <?php endif; endfor; ?>

                    <?php if ($currentPage < $totalPages): 
                        $queryParams['page'] = $currentPage + 1;
                    ?>
                        <a href="/admin/notifications?<?= http_build_query($queryParams) ?>" style="padding: 6px 12px; border-radius: 8px; background: #FFFFFF; border: 1px solid #CBD5E1; color: #334155; text-decoration: none; font-size: 12.5px; font-weight: 600; box-shadow: 0 1px 2px rgba(15,23,42,0.03);">
                            Next ›
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Notification Details Modal -->
    <div id="notifDetailsModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px); z-index: 9999; align-items: center; justify-content: center; padding: 20px;">
        <div style="background: #FFFFFF; border-radius: 20px; width: 100%; max-width: 540px; box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25); border: 1px solid #E2E8F0; overflow: hidden; animation: modalPop 0.2s ease-out;">
            <div style="padding: 20px 24px; border-bottom: 1px solid #E2E8F0; display: flex; justify-content: space-between; align-items: center; background: #F8FAFC;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="width: 36px; height: 36px; border-radius: 10px; background: #EFF6FF; border: 1.5px solid #BFDBFE; display: flex; align-items: center; justify-content: center; color: #2563EB;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
                    </div>
                    <h3 style="margin: 0; font-size: 17px; font-weight: 800; color: #0F172A;">Alert Details</h3>
                </div>
                <button type="button" id="closeNotifDetailsModal" style="background: #F1F5F9; border: none; width: 32px; height: 32px; border-radius: 8px; font-size: 20px; line-height: 1; cursor: pointer; color: #64748B;">&times;</button>
            </div>

            <div style="padding: 24px; display: flex; flex-direction: column; gap: 14px;">
                <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 12px 16px;">
                    <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; margin-bottom: 3px;">Title</div>
                    <div id="modalNotifTitle" style="font-size: 15px; font-weight: 800; color: #0F172A;">-</div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 12px 16px;">
                        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; margin-bottom: 3px;">Type</div>
                        <div id="modalNotifType" style="font-size: 13.5px; font-weight: 700; color: #2563EB;">-</div>
                    </div>
                    <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 12px 16px;">
                        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; margin-bottom: 3px;">Recipient</div>
                        <div id="modalNotifRecipient" style="font-size: 13.5px; font-weight: 700; color: #0F172A;">-</div>
                    </div>
                </div>

                <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 14px 16px;">
                    <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; margin-bottom: 6px;">Message</div>
                    <div id="modalNotifMessage" style="font-size: 13.5px; color: #334155; line-height: 1.6; white-space: pre-wrap; word-break: break-word;">-</div>
                </div>

                <div id="modalNotifLinkBox" style="display: none; background: #EFF6FF; border: 1px solid #BFDBFE; border-radius: 12px; padding: 12px 16px;">
                    <div style="font-size: 11px; font-weight: 700; color: #2563EB; text-transform: uppercase; margin-bottom: 3px;">Attached Link</div>
                    <a id="modalNotifLink" href="#" target="_blank" style="font-size: 13px; font-weight: 600; color: #1D4ED8; word-break: break-all;">-</a>
                </div>
            </div>

            <div style="padding: 16px 24px; border-top: 1px solid #E2E8F0; display: flex; justify-content: flex-end; background: #F8FAFC;">
                <button type="button" id="btnDismissModal" style="background: #2563EB; border: 1px solid #2563EB; color: #FFFFFF; font-weight: 700; font-size: 13px; padding: 9px 22px; border-radius: 8px; cursor: pointer;">
                    Close
                </button>
            </div>
        </div>
    </div>

    <!-- Compose Notification Modal -->
    <div id="composeNotifModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px); z-index: 9999; align-items: center; justify-content: center; padding: 20px;">
        <div style="background: #FFFFFF; border-radius: 20px; width: 100%; max-width: 580px; box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25); border: 1px solid #E2E8F0; overflow: hidden; animation: modalPop 0.2s ease-out;">
            <form action="/admin/notifications/send" method="POST" style="margin: 0;">
                <input type="hidden" name="csrf_token" value="<?= View::e(Csrf::token()) ?>">
                
                <div style="padding: 20px 24px; border-bottom: 1px solid #E2E8F0; display: flex; justify-content: space-between; align-items: center; background: #F8FAFC;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div style="width: 36px; height: 36px; border-radius: 10px; background: #EFF6FF; border: 1.5px solid #BFDBFE; display: flex; align-items: center; justify-content: center; color: #2563EB;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                        </div>
                        <h3 style="margin: 0; font-size: 17px; font-weight: 800; color: #0F172A;">Send Notification</h3>
                    </div>
                    <button type="button" id="closeComposeModal" style="background: #F1F5F9; border: none; width: 32px; height: 32px; border-radius: 8px; font-size: 20px; line-height: 1; cursor: pointer; color: #64748B;">&times;</button>
                </div>

                <div style="padding: 24px; display: flex; flex-direction: column; gap: 16px;">
                    <!-- Recipient Selection -->
                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px;">
                            Target Recipient <span style="color: #EF4444;">*</span>
                        </label>
                        <select name="target_user" required style="width: 100%; padding: 10px 14px; background: #F8FAFC; border: 1px solid #CBD5E1; border-radius: 10px; font-size: 13.5px; color: #0F172A; outline: none;">
                            <option value="all">📢 All Registered Customers (Broadcast)</option>
                            <?php foreach ($customers as $c): ?>
                                <option value="<?= (int) $c['id'] ?>">👤 <?= View::e($c['name']) ?> (<?= View::e($c['email']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Type Selection -->
                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px;">
                            Notification Type <span style="color: #EF4444;">*</span>
                        </label>
                        <select name="type" required style="width: 100%; padding: 10px 14px; background: #F8FAFC; border: 1px solid #CBD5E1; border-radius: 10px; font-size: 13.5px; color: #0F172A; outline: none;">
                            <option value="system">🔔 System Announcement</option>
                            <option value="promotion">🏷️ Promotion / Deal Alert</option>
                            <option value="order">📦 Order Update</option>
                            <option value="delivery">🚚 Delivery Notice</option>
                            <option value="stock">⚠️ Stock / Inventory Notice</option>
                        </select>
                    </div>

                    <!-- Title -->
                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px;">
                            Title <span style="color: #EF4444;">*</span>
                        </label>
                        <input type="text" name="title" required placeholder="e.g. Flash Sale Live: 20% Off RTX GPUs" style="width: 100%; padding: 10px 14px; background: #F8FAFC; border: 1px solid #CBD5E1; border-radius: 10px; font-size: 13.5px; color: #0F172A; outline: none;">
                    </div>

                    <!-- Message Body -->
                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px;">
                            Message Content <span style="color: #EF4444;">*</span>
                        </label>
                        <textarea name="message" rows="3" required placeholder="Write clear and concise message for customers..." style="width: 100%; padding: 10px 14px; background: #F8FAFC; border: 1px solid #CBD5E1; border-radius: 10px; font-size: 13.5px; color: #0F172A; outline: none; line-height: 1.5;"></textarea>
                    </div>

                    <!-- Action Link (Optional) -->
                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px;">
                            Target Link (Optional)
                        </label>
                        <input type="text" name="link" placeholder="e.g. /shop or /product/intel-core-i9" style="width: 100%; padding: 10px 14px; background: #F8FAFC; border: 1px solid #CBD5E1; border-radius: 10px; font-size: 13.5px; color: #0F172A; outline: none;">
                    </div>
                </div>

                <div style="padding: 16px 24px; border-top: 1px solid #E2E8F0; display: flex; justify-content: flex-end; gap: 10px; background: #F8FAFC;">
                    <button type="button" id="btnCancelCompose" style="background: #FFFFFF; border: 1px solid #CBD5E1; color: #334155; font-weight: 700; font-size: 13px; padding: 9px 18px; border-radius: 8px; cursor: pointer;">
                        Cancel
                    </button>
                    <button type="submit" style="background: #2563EB; border: 1px solid #2563EB; color: #FFFFFF; font-weight: 700; font-size: 13px; padding: 9px 24px; border-radius: 8px; cursor: pointer; box-shadow: 0 2px 6px rgba(37,99,235,0.25);">
                        Send Now
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Floating Toast Notification -->
    <div id="notifToast" style="position: fixed; bottom: 24px; right: 24px; z-index: 10000; background: #0F172A; color: #FFFFFF; padding: 12px 20px; border-radius: 10px; font-size: 13.5px; font-weight: 600; box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.4); display: none; align-items: center; gap: 10px; transition: all 0.3s ease;">
        <span id="toastIcon" style="color: #10B981; font-size: 16px;">✓</span>
        <span id="toastMsg"></span>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterForm = document.getElementById('notif-filter-form');
    const searchInput = document.getElementById('searchInput');
    const statusSelect = document.getElementById('statusSelect');
    const clearBtn = document.getElementById('search-clear-btn');
    const liveIndicator = document.getElementById('search-live-indicator');
    const tableContainer = document.getElementById('notif-table-container');
    const tabsContainer = document.getElementById('notif-tabs-container');
    const totalBadge = document.getElementById('notif-total-badge');
    const unreadBadge = document.getElementById('notif-unread-badge');
    const resetBtn = document.getElementById('filter-reset-btn');
    const csrfToken = document.getElementById('notifCsrfToken')?.value || '';

    // Details Modal
    const detailsModal = document.getElementById('notifDetailsModal');
    const closeDetailsBtn = document.getElementById('closeNotifDetailsModal');
    const dismissDetailsBtn = document.getElementById('btnDismissModal');
    const modalTitle = document.getElementById('modalNotifTitle');
    const modalType = document.getElementById('modalNotifType');
    const modalRecipient = document.getElementById('modalNotifRecipient');
    const modalMessage = document.getElementById('modalNotifMessage');
    const modalLinkBox = document.getElementById('modalNotifLinkBox');
    const modalLink = document.getElementById('modalNotifLink');

    // Compose Modal
    const composeModal = document.getElementById('composeNotifModal');
    const openComposeBtn = document.getElementById('btn-open-compose-modal');
    const closeComposeBtn = document.getElementById('closeComposeModal');
    const cancelComposeBtn = document.getElementById('btnCancelCompose');

    // Mark All Read Button
    const markAllReadBtn = document.getElementById('btn-mark-all-read');

    // Toast
    const toast = document.getElementById('notifToast');
    const toastIcon = document.getElementById('toastIcon');
    const toastMsg = document.getElementById('toastMsg');
    let toastTimer = null;

    let searchTimer = null;
    let abortController = null;

    function showToast(msg, isSuccess = true) {
        if (!toast || !toastMsg) return;
        toastMsg.textContent = msg;
        if (toastIcon) {
            toastIcon.textContent = isSuccess ? '✓' : '⚠️';
            toastIcon.style.color = isSuccess ? '#10B981' : '#EF4444';
        }
        toast.style.display = 'flex';
        toast.style.opacity = '1';
        if (toastTimer) clearTimeout(toastTimer);
        toastTimer = setTimeout(() => {
            toast.style.opacity = '0';
            setTimeout(() => { toast.style.display = 'none'; }, 300);
        }, 3000);
    }

    function openDetails(data) {
        if (!detailsModal) return;
        if (modalTitle) modalTitle.textContent = data.title || '-';
        if (modalType) modalType.textContent = data.type || 'System';
        if (modalRecipient) modalRecipient.textContent = data.recipient || 'Customer';
        if (modalMessage) modalMessage.textContent = data.message || '-';
        if (data.link && modalLink && modalLinkBox) {
            modalLink.textContent = data.link;
            modalLink.href = data.link;
            modalLinkBox.style.display = 'block';
        } else if (modalLinkBox) {
            modalLinkBox.style.display = 'none';
        }
        detailsModal.style.display = 'flex';
    }

    function closeDetails() {
        if (detailsModal) detailsModal.style.display = 'none';
    }

    closeDetailsBtn?.addEventListener('click', closeDetails);
    dismissDetailsBtn?.addEventListener('click', closeDetails);
    detailsModal?.addEventListener('click', function(e) {
        if (e.target === detailsModal) closeDetails();
    });

    // Compose Modal Handlers
    openComposeBtn?.addEventListener('click', function() {
        if (composeModal) composeModal.style.display = 'flex';
    });
    function closeCompose() {
        if (composeModal) composeModal.style.display = 'none';
    }
    closeComposeBtn?.addEventListener('click', closeCompose);
    cancelComposeBtn?.addEventListener('click', closeCompose);
    composeModal?.addEventListener('click', function(e) {
        if (e.target === composeModal) closeCompose();
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeDetails();
            closeCompose();
        }
    });

    // Mark All As Read Handler
    markAllReadBtn?.addEventListener('click', function () {
        if (!confirm('Mark all unread notifications as read?')) return;
        
        markAllReadBtn.disabled = true;
        markAllReadBtn.style.opacity = '0.6';

        const postData = new URLSearchParams();
        postData.append('csrf_token', csrfToken);

        fetch('/admin/notifications/mark-all-read', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: postData.toString()
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                showToast(data.message || 'All notifications marked as read.', true);
                performLiveFilter();
            } else {
                showToast('Failed to update notifications.', false);
            }
        })
        .catch(err => {
            console.error(err);
            showToast('Network error while marking all read.', false);
        })
        .finally(() => {
            markAllReadBtn.disabled = false;
            markAllReadBtn.style.opacity = '1';
        });
    });

    function bindTableActions() {
        // View Details
        document.querySelectorAll('.btn-notif-view').forEach(btn => {
            btn.addEventListener('click', function() {
                openDetails({
                    title: btn.dataset.title,
                    message: btn.dataset.message,
                    type: btn.dataset.type,
                    recipient: btn.dataset.recipient,
                    link: btn.dataset.link
                });
            });
        });

        // Mark Single As Read
        document.querySelectorAll('.btn-notif-mark-read').forEach(btn => {
            btn.addEventListener('click', function() {
                const id = btn.dataset.id;
                btn.disabled = true;

                const postData = new URLSearchParams();
                postData.append('csrf_token', csrfToken);

                fetch('/admin/notifications/' + id + '/read', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: postData.toString()
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message || 'Notification marked as read.', true);
                        performLiveFilter();
                    } else {
                        showToast('Failed to update notification.', false);
                        btn.disabled = false;
                    }
                })
                .catch(err => {
                    console.error(err);
                    showToast('Network error.', false);
                    btn.disabled = false;
                });
            });
        });

        // Delete Single
        document.querySelectorAll('.btn-notif-delete').forEach(btn => {
            btn.addEventListener('click', function() {
                if (!confirm('Are you sure you want to delete this notification?')) return;
                const id = btn.dataset.id;
                btn.disabled = true;

                const postData = new URLSearchParams();
                postData.append('csrf_token', csrfToken);

                fetch('/admin/notifications/' + id + '/delete', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: postData.toString()
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message || 'Notification deleted.', true);
                        const tr = btn.closest('tr');
                        if (tr) {
                            tr.style.opacity = '0';
                            setTimeout(() => { performLiveFilter(); }, 250);
                        } else {
                            performLiveFilter();
                        }
                    } else {
                        showToast('Failed to delete notification.', false);
                        btn.disabled = false;
                    }
                })
                .catch(err => {
                    console.error(err);
                    showToast('Network error.', false);
                    btn.disabled = false;
                });
            });
        });
    }

    function performLiveFilter(overrideUrl = null) {
        if (abortController) abortController.abort();
        abortController = new AbortController();

        let targetUrl = overrideUrl;
        if (!targetUrl && filterForm) {
            const formData = new FormData(filterForm);
            const params = new URLSearchParams();
            for (const [key, value] of formData.entries()) {
                const str = String(value).trim();
                if (str !== '' && str !== 'all') {
                    params.set(key, str);
                } else if (key === 'type' || key === 'status') {
                    params.set(key, str || 'all');
                }
            }
            params.set('page', '1');
            targetUrl = '/admin/notifications?' + params.toString();
        }

        if (!targetUrl) return;

        if (liveIndicator) liveIndicator.style.display = 'block';
        if (tableContainer) tableContainer.style.opacity = '0.55';

        fetch(targetUrl, {
            signal: abortController.signal,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => {
            if (!res.ok) throw new Error('Network error ' + res.status);
            return res.text();
        })
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');

            const newTable = doc.getElementById('notif-table-container');
            if (newTable && tableContainer) {
                tableContainer.innerHTML = newTable.innerHTML;
            }

            const newTotal = doc.getElementById('notif-total-badge');
            if (newTotal && totalBadge) {
                totalBadge.innerHTML = newTotal.innerHTML;
            }

            const newUnread = doc.getElementById('notif-unread-badge');
            if (unreadBadge) {
                if (newUnread) {
                    unreadBadge.innerHTML = newUnread.innerHTML;
                    unreadBadge.style.display = 'inline-block';
                } else {
                    unreadBadge.style.display = 'none';
                }
            }

            window.history.replaceState({}, '', targetUrl);
            bindTableActions();
        })
        .catch(err => {
            if (err.name !== 'AbortError') console.error('Filter error:', err);
        })
        .finally(() => {
            if (liveIndicator) liveIndicator.style.display = 'none';
            if (tableContainer) tableContainer.style.opacity = '1';
        });
    }

    // Live search typing listener (preserves full input focus)
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            if (clearBtn) clearBtn.style.display = searchInput.value.trim().length > 0 ? 'inline-flex' : 'none';
            if (searchTimer) clearTimeout(searchTimer);
            searchTimer = setTimeout(() => { performLiveFilter(); }, 250);
        });

        searchInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                if (searchTimer) clearTimeout(searchTimer);
                performLiveFilter();
            }
        });
    }

    if (clearBtn) {
        clearBtn.addEventListener('click', function () {
            if (searchInput) {
                searchInput.value = '';
                searchInput.focus();
            }
            clearBtn.style.display = 'none';
            if (searchTimer) clearTimeout(searchTimer);
            performLiveFilter();
        });
    }

    statusSelect?.addEventListener('change', function () {
        performLiveFilter();
    });

    filterForm?.addEventListener('submit', function (e) {
        e.preventDefault();
        performLiveFilter();
    });

    bindTableActions();
});
</script>
