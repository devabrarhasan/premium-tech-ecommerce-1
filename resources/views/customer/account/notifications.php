<?php
/**
 * Customer Notifications Center View
 * Executive Light Feed Design matching Admin Notifications Center
 * 
 * Features:
 * - 4 KPI Metric Cards (Total, Marked, Order, Payment)
 * - Category Pill Scroller with Live Badge Counts
 * - Mark Tab Read & Mark All Read
 * - Activity Feed with category icons, badges, timestamps, view links
 * - Individual Mark as Read (tick) and Delete (trash) with AJAX & animations
 * 
 * @var object|array $user
 * @var array $notifications
 * @var int $total
 * @var int $currentPage
 * @var int $totalPages
 * @var int $perPage
 * @var array $stats
 * @var string $activeTab
 * @var int $unreadCount
 * @var int $wishlistCount
 * @var array $breadcrumbs
 * @var string $pageTitle
 */
use App\Core\View;
use App\Core\Session;

$tab = $filterTab ?? $tab ?? ((isset($activeTab) && $activeTab !== 'notifications') ? $activeTab : 'all');
if (!in_array($tab, ['all', 'marked', 'order', 'payment', 'review', 'promotions', 'system'], true)) {
    $tab = 'all';
}
$activeTab = 'notifications';
$counts = $stats['counts'] ?? [];

// Helper for relative timestamps
if (!function_exists('customerTimeAgo')) {
    function customerTimeAgo(string $datetime): string {
        $time = strtotime($datetime);
        if (!$time) return 'Just now';
        $diff = time() - $time;
        if ($diff < 60) return 'Just now';
        if ($diff < 3600) return floor($diff / 60) . ' mins ago';
        if ($diff < 86400) return floor($diff / 3600) . ' hours ago';
        if ($diff < 604800) return floor($diff / 86400) . ' days ago';
        return date('d M Y', $time);
    }
}

// Helper to resolve customer destination URL
if (!function_exists('resolveCustomerNotificationLink')) {
    function resolveCustomerNotificationLink(array $notif): string {
        $type = strtolower((string) ($notif['type'] ?? 'system'));
        $title = (string) ($notif['title'] ?? '');
        $msg = (string) ($notif['message'] ?? '');
        $link = (string) ($notif['link'] ?? '');

        if (!empty($link)) {
            if (str_starts_with($link, '/admin/orders')) {
                return '/account/orders';
            }
            if (str_starts_with($link, '/admin/reviews')) {
                return '/account/reviews';
            }
            if (str_starts_with($link, '/admin/inventory')) {
                return '/shop';
            }
            if (str_starts_with($link, '/admin/promotions')) {
                return '/coupons';
            }
            if (!str_starts_with($link, '/admin/')) {
                return $link;
            }
        }

        if (in_array($type, ['order', 'order_status', 'delivery'], true)) {
            if (stripos($title, 'return') !== false || stripos($msg, 'return') !== false || stripos($title, 'refund') !== false || stripos($msg, 'refund') !== false) {
                return '/account/returns';
            }
            return '/account/orders';
        }

        if ($type === 'payment') {
            if (stripos($title, 'refund') !== false || stripos($msg, 'refund') !== false) {
                return '/account/returns?tab=refunded';
            }
            return '/account/orders';
        }

        if ($type === 'review') {
            return '/account/reviews';
        }

        if ($type === 'promotions' || $type === 'promotion') {
            return '/coupons';
        }

        return '/account';
    }
}

// Helper for notification type meta
if (!function_exists('getCustomerNotificationMeta')) {
    function getCustomerNotificationMeta(array $notif): array {
        $type = strtolower((string) ($notif['type'] ?? 'system'));

        switch ($type) {
            case 'order':
                return [
                    'badge' => 'Order',
                    'badge_bg' => '#FFF7ED',
                    'badge_color' => '#EA580C',
                    'icon_bg' => '#FFEDD5',
                    'icon_color' => '#C2410C',
                    'icon_svg' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>'
                ];
            case 'order_status':
            case 'delivery':
                return [
                    'badge' => 'Delivery',
                    'badge_bg' => '#FFFBEB',
                    'badge_color' => '#D97706',
                    'icon_bg' => '#FEF3C7',
                    'icon_color' => '#B45309',
                    'icon_svg' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 17h4V5H2v12h3"/><path d="M20 17h2v-3.34a4 4 0 0 0-1.17-2.83L19 9h-5v8h2"/><circle cx="7.5" cy="17.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/></svg>'
                ];
            case 'payment':
                return [
                    'badge' => 'Payment',
                    'badge_bg' => '#ECFDF5',
                    'badge_color' => '#047857',
                    'icon_bg' => '#D1FAE5',
                    'icon_color' => '#059669',
                    'icon_svg' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>'
                ];
            case 'review':
                return [
                    'badge' => 'Review',
                    'badge_bg' => '#FFFBEB',
                    'badge_color' => '#B45309',
                    'icon_bg' => '#FEF3C7',
                    'icon_color' => '#D97706',
                    'icon_svg' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>'
                ];
            case 'promotions':
            case 'promotion':
                return [
                    'badge' => 'Promotion',
                    'badge_bg' => '#FAF5FF',
                    'badge_color' => '#7E22CE',
                    'icon_bg' => '#F3E8FF',
                    'icon_color' => '#9333EA',
                    'icon_svg' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2H2v10l9.29 9.29c.94.94 2.48.94 3.42 0l6.58-6.58c.94-.94.94-2.48 0-3.42L12 2Z"/><circle cx="7" cy="7" r="1.5"/></svg>'
                ];
            default:
                return [
                    'badge' => 'System',
                    'badge_bg' => '#F1F5F9',
                    'badge_color' => '#475569',
                    'icon_bg' => '#E2E8F0',
                    'icon_color' => '#64748B',
                    'icon_svg' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>'
                ];
        }
    }
}
?>

<div class="account-page-container">
    <div class="container">

        <!-- Breadcrumbs -->
        <nav class="breadcrumb-nav" aria-label="Breadcrumb">
            <ol class="breadcrumb-list">
                <?php foreach ($breadcrumbs as $crumb): ?>
                    <li class="breadcrumb-item <?= $crumb['url'] === null ? 'active' : '' ?>">
                        <?php if ($crumb['url'] !== null): ?>
                            <a href="<?= View::e($crumb['url']) ?>"><?= View::e($crumb['name']) ?></a>
                        <?php else: ?>
                            <span><?= View::e($crumb['name']) ?></span>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ol>
        </nav>

        <div class="account-layout-grid">

            <!-- Sidebar Partial -->
            <?php 
                $activeTab = 'notifications';
                require __DIR__ . '/partials/sidebar.php'; 
            ?>

            <!-- Main Content Area -->
            <main class="account-main-content">

                <!-- 1. Header Section -->
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
                    <div>
                        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 4px;">
                            <h1 style="font-size: 24px; font-weight: 800; color: #0F172A; letter-spacing: -0.025em; margin: 0;">
                                Notifications Center
                            </h1>
                            <span id="badge-total-live" style="background: #FFF7ED; color: #EA580C; border: 1px solid #FED7AA; font-size: 12px; font-weight: 700; padding: 2px 10px; border-radius: 9999px;">
                                <?= number_format($stats['total'] ?? $total) ?> Total
                            </span>
                        </div>
                        <p style="font-size: 13.5px; color: #64748B; margin: 0;">
                            Live feed of your order updates, shipments, refund status, reviews, and exclusive offers.
                        </p>
                    </div>

                    <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                        <!-- Global Mark All Read Button -->
                        <button type="button" id="btn-global-mark-all-read" style="background: #EA580C; color: #FFFFFF; border: 1px solid #EA580C; padding: 9px 18px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 7px; box-shadow: 0 2px 6px rgba(234, 88, 12,0.25); transition: all 0.15s ease;" onmouseover="this.style.background='#C2410C';" onmouseout="this.style.background='#EA580C';">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            <span>Mark All Read</span>
                        </button>

                        <!-- Refresh Button -->
                        <a href="/account/notifications?tab=<?= urlencode($tab) ?>" style="background: #FFFFFF; border: 1px solid #CBD5E1; color: #334155; padding: 9px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05); transition: all 0.15s ease;" onmouseover="this.style.background='#F8FAFC'; this.style.borderColor='#94A3B8';" onmouseout="this.style.background='#FFFFFF'; this.style.borderColor='#CBD5E1';">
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

                <!-- 2. KPI Metric Cards (Matching Admin Structure) -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 18px; margin-bottom: 24px;">
                    
                    <!-- Card 1: Total Notifications -->
                    <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-top: 3.5px solid #EA580C; border-radius: 14px; padding: 20px 22px; display: flex; align-items: center; gap: 16px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);">
                        <div style="width: 50px; height: 50px; border-radius: 12px; background-color: #FFF7ED; border: 1.5px solid #FED7AA; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#EA580C" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                                <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                            </svg>
                        </div>
                        <div>
                            <div style="font-size: 11.5px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 3px;">
                                Total Notifications
                            </div>
                            <div id="stat-total" style="font-size: 26px; font-weight: 800; color: #0F172A; line-height: 1.1;">
                                <?= number_format($stats['total'] ?? 0) ?>
                            </div>
                            <div style="font-size: 11.5px; color: #EA580C; margin-top: 3px; font-weight: 600;">
                                All logged account alerts
                            </div>
                        </div>
                    </div>

                    <!-- Card 2: Marked Notifications -->
                    <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-top: 3.5px solid #10B981; border-radius: 14px; padding: 20px 22px; display: flex; align-items: center; gap: 16px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);">
                        <div style="width: 50px; height: 50px; border-radius: 12px; background-color: #ECFDF5; border: 1.5px solid #A7F3D0; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                        </div>
                        <div>
                            <div style="font-size: 11.5px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 3px;">
                                Marked Notifications
                            </div>
                            <div id="stat-marked" style="font-size: 26px; font-weight: 800; color: #0F172A; line-height: 1.1;">
                                <?= number_format($stats['marked'] ?? 0) ?>
                            </div>
                            <div style="font-size: 11.5px; color: #059669; margin-top: 3px; font-weight: 600;">
                                Archived &amp; reviewed items
                            </div>
                        </div>
                    </div>

                    <!-- Card 3: Order Notifications -->
                    <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-top: 3.5px solid #EA580C; border-radius: 14px; padding: 20px 22px; display: flex; align-items: center; gap: 16px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);">
                        <div style="width: 50px; height: 50px; border-radius: 12px; background-color: #FFF7ED; border: 1.5px solid #FED7AA; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#EA580C" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"></path>
                                <line x1="3" y1="6" x2="21" y2="6"></line>
                                <path d="M16 10a4 4 0 0 1-8 0"></path>
                            </svg>
                        </div>
                        <div>
                            <div style="font-size: 11.5px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 3px;">
                                Order Notifications
                            </div>
                            <div id="stat-orders" style="font-size: 26px; font-weight: 800; color: #0F172A; line-height: 1.1;">
                                <?= number_format($stats['order_alerts'] ?? 0) ?>
                            </div>
                            <div style="font-size: 11.5px; color: #EA580C; margin-top: 3px; font-weight: 600;">
                                Orders &amp; status milestones
                            </div>
                        </div>
                    </div>

                    <!-- Card 4: Payment Notifications -->
                    <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-top: 3.5px solid #F59E0B; border-radius: 14px; padding: 20px 22px; display: flex; align-items: center; gap: 16px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);">
                        <div style="width: 50px; height: 50px; border-radius: 12px; background-color: #FEF3C7; border: 1.5px solid #FDE68A; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#D97706" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="20" height="14" x="2" y="5" rx="2"></rect>
                                <line x1="2" y1="10" x2="22" y2="10"></line>
                            </svg>
                        </div>
                        <div>
                            <div style="font-size: 11.5px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 3px;">
                                Payment Notifications
                            </div>
                            <div id="stat-payments" style="font-size: 26px; font-weight: 800; color: #0F172A; line-height: 1.1;">
                                <?= number_format($stats['payment_alerts'] ?? 0) ?>
                            </div>
                            <div style="font-size: 11.5px; color: #B45309; margin-top: 3px; font-weight: 600;">
                                Completed payments &amp; refunds
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. Navigation Tabs Bar with Pill Badges -->
                <div class="coupon-tabs-container notif-tabs-bar" style="background: transparent; border: none; padding: 0; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; box-shadow: none;">
                    
                    <!-- Tabs List -->
                    <div class="coupon-filter-nav notif-tabs-scroller" style="display: flex; gap: 10px; align-items: center; overflow-x: auto; padding: 2px 2px 8px 2px;">
                        <?php
                        $tabDefinitions = [
                            'all' => [
                                'label' => 'All notifications', 
                                'count' => $counts['all'] ?? 0,
                                'icon' => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>'
                            ],
                            'marked' => [
                                'label' => 'Marked', 
                                'count' => $counts['marked'] ?? 0,
                                'icon' => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>'
                            ],
                            'order' => [
                                'label' => 'Order', 
                                'count' => $counts['order'] ?? 0,
                                'icon' => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>'
                            ],
                            'payment' => [
                                'label' => 'Payment', 
                                'count' => $counts['payment'] ?? 0,
                                'icon' => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>'
                            ],
                            'review' => [
                                'label' => 'Review', 
                                'count' => $counts['review'] ?? 0,
                                'icon' => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>'
                            ],
                            'promotions' => [
                                'label' => 'Promotions', 
                                'count' => $counts['promotions'] ?? 0,
                                'icon' => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2H2v10l9.29 9.29c.94.94 2.48.94 3.42 0l6.58-6.58c.94-.94.94-2.48 0-3.42L12 2Z"/><circle cx="7" cy="7" r="1.5"/></svg>'
                            ],
                            'system' => [
                                'label' => 'System', 
                                'count' => $counts['system'] ?? 0,
                                'icon' => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>'
                            ],
                        ];
                        ?>

                        <?php foreach ($tabDefinitions as $tKey => $tMeta): ?>
                            <?php $isActive = ($tab === $tKey); ?>
                            <a href="/account/notifications?tab=<?= $tKey ?>" 
                               class="coupon-tab-btn notif-tab-pill <?= $isActive ? 'active' : '' ?>">
                                <div class="tab-btn-content">
                                    <?= $tMeta['icon'] ?>
                                    <span><?= View::e($tMeta['label']) ?></span>
                                    <span id="badge-tab-<?= $tKey ?>" class="tab-count-badge pill-count">
                                        <?= (int) $tMeta['count'] ?>
                                    </span>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>

                    <!-- Mark This Tab Read Button -->
                    <?php if ($tab !== 'marked'): ?>
                        <div style="flex-shrink: 0;">
                            <button type="button" id="btn-mark-tab-read" data-tab="<?= View::e($tab) ?>" style="background: #F8FAFC; border: 1px solid #CBD5E1; color: #334155; padding: 7px 14px; border-radius: 8px; font-size: 12.5px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.15s ease;" onmouseover="this.style.background='#F1F5F9'; this.style.borderColor='#94A3B8';" onmouseout="this.style.background='#F8FAFC'; this.style.borderColor='#CBD5E1';">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                <span>Mark Tab Read</span>
                            </button>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- 4. Activity Feed & Live Alerts Card -->
                <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 16px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04); overflow: hidden;">
                    
                    <!-- Feed Card Header -->
                    <div style="padding: 18px 24px; border-bottom: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: space-between; background: #FFFFFF;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <span style="font-size: 18px; line-height: 1;">🔔</span>
                            <h2 style="font-size: 16px; font-weight: 800; color: #0F172A; margin: 0; letter-spacing: -0.01em;">
                                Activity Feed &amp; Live Alerts (<span id="feed-items-count"><?= count($notifications) ?></span>)
                            </h2>
                        </div>
                        <div style="font-size: 12px; font-weight: 600; color: #64748B;">
                            Tab: <strong style="color: #0F172A;"><?= ucfirst(str_replace('_', ' ', $tab)) ?></strong>
                        </div>
                    </div>

                    <!-- Feed List Container -->
                    <div id="notif-feed-container">
                        <?php if (empty($notifications)): ?>
                            <!-- Empty State -->
                            <div style="padding: 60px 24px; text-align: center;">
                                <div style="width: 56px; height: 56px; border-radius: 50%; background: #F1F5F9; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; color: #94A3B8;">
                                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                                </div>
                                <h3 style="font-size: 16px; font-weight: 700; color: #1E293B; margin: 0 0 6px;">
                                    No <?= $tab === 'marked' ? 'marked' : 'active' ?> notifications
                                </h3>
                                <p style="font-size: 13.5px; color: #64748B; margin: 0;">
                                    There are currently no alerts or activity items under the <strong><?= ucfirst(str_replace('_', ' ', $tab)) ?></strong> category.
                                </p>
                            </div>
                        <?php else: ?>
                            <div style="display: flex; flex-direction: column;">
                                <?php foreach ($notifications as $n): ?>
                                    <?php 
                                        $nId = (int) $n['id'];
                                        $meta = getCustomerNotificationMeta($n);
                                        $targetUrl = resolveCustomerNotificationLink($n);
                                        $timeStr = customerTimeAgo((string) $n['created_at']);
                                        $dateStr = date('d M Y, h:i A', strtotime((string) $n['created_at']));
                                        $isRead = (int) ($n['is_read'] ?? 0);
                                    ?>
                                    <div class="notif-feed-item" id="notif-row-<?= $nId ?>" style="padding: 18px 24px; border-bottom: 1px solid #F1F5F9; display: flex; align-items: center; justify-content: space-between; gap: 16px; transition: background-color 0.15s ease;" onmouseover="this.style.backgroundColor='#F8FAFC';" onmouseout="this.style.backgroundColor='#FFFFFF';">
                                        
                                        <!-- Left: Icon & Content -->
                                        <div style="display: flex; align-items: flex-start; gap: 16px; flex: 1; min-width: 0;">
                                            <!-- Icon Circle -->
                                            <div style="width: 44px; height: 44px; border-radius: 50%; background: <?= $meta['icon_bg'] ?>; color: <?= $meta['icon_color'] ?>; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 2px;">
                                                <?= $meta['icon_svg'] ?>
                                            </div>

                                            <!-- Text Details -->
                                            <div style="flex: 1; min-width: 0;">
                                                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 4px; flex-wrap: wrap;">
                                                    <h4 style="font-size: 14.5px; font-weight: 700; color: #0F172A; margin: 0; line-height: 1.3;">
                                                        <?= View::e($n['title']) ?>
                                                    </h4>
                                                    <span style="font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 6px; background: <?= $meta['badge_bg'] ?>; color: <?= $meta['badge_color'] ?>;">
                                                        <?= View::e($meta['badge']) ?>
                                                    </span>
                                                </div>

                                                <p style="font-size: 13.5px; color: #475569; margin: 0 0 6px; line-height: 1.45; word-break: break-word;">
                                                    <?= View::e($n['message']) ?>
                                                </p>

                                                <!-- Bottom Meta: Time & View Link -->
                                                <div style="font-size: 12px; color: #94A3B8; display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                                    <span style="display: inline-flex; align-items: center; gap: 4px;">
                                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                                        <?= $timeStr ?>
                                                    </span>
                                                    <span>•</span>
                                                    <span><?= $dateStr ?></span>
                                                    <span>•</span>
                                                    <a href="<?= View::e($targetUrl) ?>" style="font-weight: 700; color: #EA580C; text-decoration: none; display: inline-flex; align-items: center; gap: 3px;" onmouseover="this.style.textDecoration='underline';" onmouseout="this.style.textDecoration='none';">
                                                        <span>View</span>
                                                        <span>→</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Right: Action Buttons (Tick & Delete) -->
                                        <div style="display: flex; align-items: center; gap: 8px; flex-shrink: 0;">
                                            <?php if ($tab !== 'marked'): ?>
                                                <!-- Tick Button: Marks as Read / Moves to Marked tab -->
                                                <button type="button" class="btn-action-read" data-id="<?= $nId ?>" title="Mark as read (Move to Marked tab)" style="width: 34px; height: 34px; border-radius: 8px; border: 1px solid #E2E8F0; background: #FFFFFF; color: #10B981; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.15s ease;" onmouseover="this.style.background='#ECFDF5'; this.style.borderColor='#A7F3D0';" onmouseout="this.style.background='#FFFFFF'; this.style.borderColor='#E2E8F0';">
                                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                        <polyline points="20 6 9 17 4 12"/>
                                                    </svg>
                                                </button>
                                            <?php endif; ?>

                                            <!-- Delete Button: Permanent removal -->
                                            <button type="button" class="btn-action-delete" data-id="<?= $nId ?>" title="Delete permanently" style="width: 34px; height: 34px; border-radius: 8px; border: 1px solid #E2E8F0; background: #FFFFFF; color: #94A3B8; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.15s ease;" onmouseover="this.style.color='#EF4444'; this.style.borderColor='#FECACA'; this.style.background='#FEF2F2';" onmouseout="this.style.color='#94A3B8'; this.style.borderColor='#E2E8F0'; this.style.background='#FFFFFF';">
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <polyline points="3 6 5 6 21 6"/>
                                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                                </svg>
                                            </button>
                                        </div>

                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Pagination Bar if needed -->
                    <?php if ($totalPages > 1): ?>
                        <div style="padding: 16px 24px; border-top: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: space-between; background: #FAFAFA;">
                            <span style="font-size: 13px; color: #64748B;">
                                Showing page <strong><?= $currentPage ?></strong> of <strong><?= $totalPages ?></strong>
                            </span>
                            <div style="display: flex; gap: 8px;">
                                <?php if ($currentPage > 1): ?>
                                    <a href="/account/notifications?tab=<?= urlencode($tab) ?>&page=<?= $currentPage - 1 ?>" style="padding: 6px 12px; border-radius: 6px; border: 1px solid #CBD5E1; background: #FFFFFF; color: #334155; font-size: 12.5px; text-decoration: none; font-weight: 600;">Previous</a>
                                <?php endif; ?>
                                <?php if ($currentPage < $totalPages): ?>
                                    <a href="/account/notifications?tab=<?= urlencode($tab) ?>&page=<?= $currentPage + 1 ?>" style="padding: 6px 12px; border-radius: 6px; border: 1px solid #CBD5E1; background: #FFFFFF; color: #334155; font-size: 12.5px; text-decoration: none; font-weight: 600;">Next</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                </div>

            </main>

        </div>
    </div>
</div>

<!-- CSRF Token Meta for AJAX -->
<input type="hidden" id="csrf-token-val" value="<?= \App\Core\Security\Csrf::token() ?>">

<style>
.notif-tabs-scroller {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: nowrap;
    overflow-x: auto;
    padding: 2px 2px 8px 2px !important;
    scrollbar-width: thin;
    scrollbar-color: #FED7AA #F8FAFC;
    -webkit-overflow-scrolling: touch;
}
.notif-tabs-scroller::-webkit-scrollbar {
    height: 6px;
}
.notif-tabs-scroller::-webkit-scrollbar-track {
    background: #F8FAFC;
    border-radius: 9999px;
}
.notif-tabs-scroller::-webkit-scrollbar-thumb {
    background: #FED7AA;
    border-radius: 9999px;
    transition: background 0.2s ease;
}
.notif-tabs-scroller::-webkit-scrollbar-thumb:hover {
    background: #EA580C;
}
#btn-mark-tab-read:hover {
    background: #FFF7ED !important;
    border-color: #FED7AA !important;
    color: #EA580C !important;
}
</style>

<!-- Customer Notification Center AJAX Script -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Horizontal wheel scroll & auto-scroll active tab into view
    const notifScroller = document.querySelector('.notif-tabs-scroller');
    if (notifScroller) {
        notifScroller.addEventListener('wheel', function(e) {
            if (e.deltaY !== 0) {
                e.preventDefault();
                notifScroller.scrollLeft += e.deltaY;
            }
        }, { passive: false });
        const activeTabEl = notifScroller.querySelector('.notif-tab-pill.active, .coupon-tab-btn.active');
        if (activeTabEl) {
            setTimeout(function() {
                activeTabEl.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
            }, 100);
        }
    }

    const csrfToken = document.getElementById('csrf-token-val')?.value || '';
    const currentTab = '<?= View::e($tab) ?>';

    function getCustomerNotifUrl(endpoint) {
        const currentPath = window.location.pathname.replace(/\/+$/, '');
        const marker = '/account/notifications';
        const idx = currentPath.indexOf(marker);
        let base = '<?= url('/account/notifications') ?>';
        if (idx !== -1) {
            base = currentPath.substring(0, idx + marker.length);
        }
        return base + endpoint;
    }

    // Toast alert helper
    function showToast(msg, isSuccess = true) {
        const toast = document.createElement('div');
        toast.style.position = 'fixed';
        toast.style.bottom = '24px';
        toast.style.right = '24px';
        toast.style.background = isSuccess ? '#0F172A' : '#EF4444';
        toast.style.color = '#FFFFFF';
        toast.style.padding = '12px 20px';
        toast.style.borderRadius = '10px';
        toast.style.fontSize = '13.5px';
        toast.style.fontWeight = '600';
        toast.style.boxShadow = '0 10px 25px rgba(0,0,0,0.15)';
        toast.style.zIndex = '99999';
        toast.style.display = 'flex';
        toast.style.alignItems = 'center';
        toast.style.gap = '8px';
        toast.innerHTML = (isSuccess ? '✓ ' : '⚠️ ') + msg;

        document.body.appendChild(toast);
        setTimeout(() => {
            toast.style.transition = 'opacity 0.3s ease';
            toast.style.opacity = '0';
            setTimeout(() => toast.remove(), 300);
        }, 2500);
    }

    // Update Top & Tab Counts dynamically
    function updateCounts(stats) {
        if (!stats) return;
        if (stats.total !== undefined) {
            const el = document.getElementById('stat-total');
            if (el) el.textContent = Number(stats.total).toLocaleString();
            const badgeEl = document.getElementById('badge-total-live');
            if (badgeEl) badgeEl.textContent = Number(stats.total).toLocaleString() + ' Total';
        }
        if (stats.marked !== undefined) {
            const el = document.getElementById('stat-marked');
            if (el) el.textContent = Number(stats.marked).toLocaleString();
        }
        if (stats.order_alerts !== undefined) {
            const el = document.getElementById('stat-orders');
            if (el) el.textContent = Number(stats.order_alerts).toLocaleString();
        }
        if (stats.payment_alerts !== undefined) {
            const el = document.getElementById('stat-payments');
            if (el) el.textContent = Number(stats.payment_alerts).toLocaleString();
        }
        if (stats.counts) {
            for (const [k, v] of Object.entries(stats.counts)) {
                const b = document.getElementById('badge-tab-' + k);
                if (b) b.textContent = v;
            }
        }
    }

    // 1. Mark Single Notification as Read (Moves to Marked tab)
    document.querySelectorAll('.btn-action-read').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = btn.dataset.id;
            const row = document.getElementById('notif-row-' + id);
            btn.disabled = true;

            postData.append('id', id);
            postData.append('csrf_token', csrfToken);
            postData.append('_csrf_token', csrfToken);
            postData.append('tab', currentTab);

            fetch(getCustomerNotifUrl('/' + id + '/read'), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: postData.toString()
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showToast('Notification marked as read (moved to Marked tab).', true);
                    if (row) {
                        row.style.transition = 'all 0.25s ease';
                        row.style.opacity = '0';
                        row.style.transform = 'translateX(20px)';
                        setTimeout(() => row.remove(), 250);
                    }
                    if (data.stats) updateCounts(data.stats);
                } else {
                    showToast(data.message || 'Failed to update notification.', false);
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

    // 2. Delete Single Notification Permanently
    document.querySelectorAll('.btn-action-delete').forEach(btn => {
        btn.addEventListener('click', function () {
            if (!confirm('Are you sure you want to permanently delete this notification?')) return;
            const id = btn.dataset.id;
            const row = document.getElementById('notif-row-' + id);
            btn.disabled = true;

            postData.append('id', id);
            postData.append('csrf_token', csrfToken);
            postData.append('_csrf_token', csrfToken);
            postData.append('tab', currentTab);

            fetch(getCustomerNotifUrl('/' + id + '/delete'), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: postData.toString()
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showToast('Notification deleted permanently.', true);
                    if (row) {
                        row.style.transition = 'all 0.25s ease';
                        row.style.opacity = '0';
                        row.style.transform = 'translateX(-20px)';
                        setTimeout(() => row.remove(), 250);
                    }
                    setTimeout(() => window.location.reload(), 300);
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

    // 3. Global Mark All Read Button
    const globalMarkAllBtn = document.getElementById('btn-global-mark-all-read');
    if (globalMarkAllBtn) {
        globalMarkAllBtn.addEventListener('click', function () {
            if (!confirm('Mark all notifications across all categories as read?')) return;
            globalMarkAllBtn.disabled = true;

            postData.append('csrf_token', csrfToken);
            postData.append('_csrf_token', csrfToken);
            postData.append('tab', currentTab);

            fetch(getCustomerNotifUrl('/mark-all-read'), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: postData.toString()
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showToast('All notifications have been marked as read.', true);
                    setTimeout(() => window.location.reload(), 300);
                } else {
                    showToast('Failed to mark notifications.', false);
                    globalMarkAllBtn.disabled = false;
                }
            })
            .catch(err => {
                console.error(err);
                showToast('Network error.', false);
                globalMarkAllBtn.disabled = false;
            });
        });
    }

    // 4. Mark This Tab Read Button
    const markTabBtn = document.getElementById('btn-mark-tab-read');
    if (markTabBtn) {
        markTabBtn.addEventListener('click', function () {
            const targetTab = markTabBtn.dataset.tab;
            if (!confirm('Mark all notifications in the "' + targetTab + '" category as read?')) return;
            markTabBtn.disabled = true;

            postData.append('csrf_token', csrfToken);
            postData.append('_csrf_token', csrfToken);
            postData.append('tab', targetTab);

            fetch(getCustomerNotifUrl('/mark-tab-read'), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: postData.toString()
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showToast('All notifications in this category marked as read.', true);
                    setTimeout(() => window.location.reload(), 300);
                } else {
                    showToast('Failed to mark tab notifications.', false);
                    markTabBtn.disabled = false;
                }
            })
            .catch(err => {
                console.error(err);
                showToast('Network error.', false);
                markTabBtn.disabled = false;
            });
        });
    }
});
</script>
