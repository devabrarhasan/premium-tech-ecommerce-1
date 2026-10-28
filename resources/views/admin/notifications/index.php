<?php
/**
 * Admin Notifications Center View
 * Modern, High-Contrast Executive Light Activity Feed Design
 * 
 * @var array $notifications
 * @var int $total
 * @var int $currentPage
 * @var int $totalPages
 * @var int $perPage
 * @var array $stats
 * @var string $activeTab
 * @var string $pageTitle
 */
use App\Core\View;
use App\Core\Session;

$tab = $activeTab ?? 'all';
$counts = $stats['counts'] ?? [];

// Helper to determine relative time
function timeAgo(string $datetime): string {
    $time = strtotime($datetime);
    if (!$time) return 'Just now';
    $diff = time() - $time;
    if ($diff < 60) return 'Just now';
    if ($diff < 3600) return floor($diff / 60) . ' mins ago';
    if ($diff < 86400) return floor($diff / 3600) . ' hours ago';
    if ($diff < 604800) return floor($diff / 86400) . ' days ago';
    return date('d M Y', $time);
}

// Helper to determine destination URL based on notification attributes
function resolveNotificationLink(array $notif): string {
    $type = strtolower((string) ($notif['type'] ?? 'system'));
    $title = (string) ($notif['title'] ?? '');
    $msg = (string) ($notif['message'] ?? '');
    $savedLink = (string) ($notif['link'] ?? '');
    $uid = !empty($notif['user_id']) ? (int) $notif['user_id'] : 0;

    if ($type === 'account' || $type === 'customer') {
        if (!empty($savedLink) && str_starts_with($savedLink, '/admin/customers/')) {
            return $savedLink;
        }
        return $uid > 0 ? "/admin/customers/{$uid}" : "/admin/customers";
    }

    if ($type === 'order') {
        if (stripos($title, 'cancel') !== false || stripos($msg, 'cancel') !== false) {
            return "/admin/orders?status=cancelled";
        }
        return "/admin/orders?status=confirmed";
    }

    if ($type === 'order_status') {
        $statuses = ['delivered', 'returned', 'refunded', 'shipped', 'packed', 'processing', 'confirmed', 'cancelled'];
        foreach ($statuses as $st) {
            if (stripos($title, $st) !== false || stripos($msg, $st) !== false) {
                return "/admin/orders?status={$st}";
            }
        }
        return !empty($savedLink) ? $savedLink : "/admin/orders";
    }

    if ($type === 'payment') {
        return "/admin/orders?status=confirmed&payment_status=completed";
    }

    if ($type === 'review') {
        if (stripos($title, 'approved') !== false || stripos($msg, 'approved') !== false) {
            return "/admin/reviews?status=approved";
        }
        return "/admin/reviews?status=pending";
    }

    if ($type === 'stock') {
        return "/admin/inventory";
    }

    if ($type === 'promotions' || $type === 'promotion') {
        return "/admin/promotions";
    }

    if ($type === 'question') {
        return !empty($savedLink) ? $savedLink : "/admin/questions";
    }

    return !empty($savedLink) ? $savedLink : "/admin/orders";
}

// Helper for type icons, colors and badges
function getNotificationMeta(array $notif): array {
    $type = strtolower((string) ($notif['type'] ?? 'system'));
    $title = (string) ($notif['title'] ?? '');

    switch ($type) {
        case 'account':
        case 'customer':
            return [
                'badge' => 'Customer',
                'badge_bg' => '#FFF7ED',
                'badge_color' => '#C2410C',
                'icon_bg' => '#FFEDD5',
                'icon_color' => '#EA580C',
                'icon_svg' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>'
            ];
        case 'order':
            return [
                'badge' => 'Order',
                'badge_bg' => '#EEF2FF',
                'badge_color' => '#4338CA',
                'icon_bg' => '#E0E7FF',
                'icon_color' => '#4F46E5',
                'icon_svg' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>'
            ];
        case 'order_status':
            return [
                'badge' => 'Order Status',
                'badge_bg' => '#ECFEFF',
                'badge_color' => '#0E7490',
                'icon_bg' => '#CFFAFE',
                'icon_color' => '#0891B2',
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
        case 'stock':
            return [
                'badge' => 'Stock',
                'badge_bg' => '#FFF1F2',
                'badge_color' => '#BE123C',
                'icon_bg' => '#FFE4E6',
                'icon_color' => '#E11D48',
                'icon_svg' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>'
            ];
        case 'promotions':
        case 'promotion':
            return [
                'badge' => 'Promotions',
                'badge_bg' => '#FAF5FF',
                'badge_color' => '#7E22CE',
                'icon_bg' => '#F3E8FF',
                'icon_color' => '#9333EA',
                'icon_svg' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2H2v10l9.29 9.29c.94.94 2.48.94 3.42 0l6.58-6.58c.94-.94.94-2.48 0-3.42L12 2Z"/><circle cx="7" cy="7" r="1.5"/></svg>'
            ];
        case 'question':
            return [
                'badge' => 'Question',
                'badge_bg' => '#FFF7ED',
                'badge_color' => '#C2410C',
                'icon_bg' => '#FFEDD5',
                'icon_color' => '#EA580C',
                'icon_svg' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>'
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
?>

<style>
/* ==========================================================================
   Scoped High-Contrast Styles for Notifications Page
   ========================================================================== */

/* Container & Main Layout */
.admin-notifications-page {
    max-width: 1350px;
    margin: 0 auto;
    padding-bottom: 60px;
}

/* Header Section */
.notifications-header-card {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
    flex-wrap: wrap;
    gap: 16px;
}
.header-title-wrap {
    min-width: 0;
}
.header-title-row {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 4px;
    flex-wrap: wrap;
}
.page-main-title {
    font-size: 24px;
    font-weight: 800;
    color: #0F172A;
    letter-spacing: -0.025em;
    margin: 0;
    line-height: 1.25;
}
.notif-total-badge {
    background: #FFF7ED;
    color: #EA580C;
    border: 1px solid #FFEDD5;
    font-size: 12px;
    font-weight: 700;
    padding: 2.5px 10px;
    border-radius: 9999px;
    display: inline-flex;
    align-items: center;
    white-space: nowrap;
}
.page-subtitle {
    font-size: 13.5px;
    color: #64748B;
    margin: 0;
    line-height: 1.45;
}
.header-actions-group {
    display: flex;
    gap: 10px;
    align-items: center;
    flex-wrap: wrap;
}

/* Header Buttons */
.btn-mark-all-read-top {
    background: #EA580C !important;
    color: #FFFFFF !important;
    border: 1px solid #EA580C !important;
    padding: 9.5px 18px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    box-shadow: 0 2px 6px rgba(234, 88, 12, 0.25);
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    box-sizing: border-box;
    white-space: nowrap;
}
.btn-mark-all-read-top,
.btn-mark-all-read-top span,
.btn-mark-all-read-top svg {
    color: #FFFFFF !important;
    stroke: #FFFFFF !important;
}
.btn-mark-all-read-top:hover {
    background: #C2410C !important;
    border-color: #C2410C !important;
    color: #FFFFFF !important;
    box-shadow: 0 4px 12px rgba(234, 88, 12, 0.35);
    transform: translateY(-1px);
}
.btn-mark-all-read-top:hover span,
.btn-mark-all-read-top:hover svg {
    color: #FFFFFF !important;
    stroke: #FFFFFF !important;
}

.btn-delete-all-top {
    background: #FEF2F2 !important;
    color: #DC2626 !important;
    border: 1px solid #FECACA !important;
    padding: 9.5px 18px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    box-shadow: 0 1px 2px rgba(220, 38, 38, 0.08);
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    white-space: nowrap;
    text-decoration: none;
    box-sizing: border-box;
}
.btn-delete-all-top svg {
    stroke: #DC2626 !important;
    transition: stroke 0.2s ease;
}
.btn-delete-all-top span {
    color: #DC2626 !important;
    transition: color 0.2s ease;
}
.btn-delete-all-top:hover {
    background: #DC2626 !important;
    border-color: #DC2626 !important;
    color: #FFFFFF !important;
    box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
    transform: translateY(-1px);
}
.btn-delete-all-top:hover span,
.btn-delete-all-top:hover svg {
    color: #FFFFFF !important;
    stroke: #FFFFFF !important;
}

.btn-refresh-top {
    background: #FFFFFF;
    border: 1px solid #CBD5E1;
    color: #334155;
    padding: 9.5px 16px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);
    transition: all 0.15s cubic-bezier(0.16, 1, 0.3, 1);
    box-sizing: border-box;
    white-space: nowrap;
}
.btn-refresh-top:hover {
    background: #F8FAFC;
    border-color: #94A3B8;
    color: #0F172A;
    transform: translateY(-1px);
}

/* KPI Cards Grid */
.kpi-cards-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 18px;
    margin-bottom: 24px;
}
.kpi-premium-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 16px;
    padding: 22px 24px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    position: relative;
    user-select: none;
    min-height: 156px;
}
.kpi-premium-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 28px -5px rgba(15, 23, 42, 0.12);
}
.kpi-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 14px;
}
.kpi-card-label {
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #64748B;
}
.kpi-icon-bubble {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    border: 1px solid transparent;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.card-metric-num {
    font-size: 27px;
    font-weight: 800;
    color: #0F172A;
    letter-spacing: -0.03em;
    margin-bottom: 6px;
    line-height: 1.2;
}
.kpi-card-footer {
    font-size: 12px;
    color: #64748B;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 14px;
    border-top: 1px solid #F1F5F9;
    padding-top: 12px;
}
.kpi-status-badge {
    font-size: 11.5px;
    font-weight: 700;
    border: 1px solid;
    padding: 2px 7px;
    border-radius: 5px;
    white-space: nowrap;
}

/* Tabs Bar */
.notif-tabs-bar {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    padding: 12px 18px;
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
}
.notif-tabs-scroller {
    display: flex;
    gap: 6px;
    align-items: center;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    touch-action: pan-x;
    padding-bottom: 2px;
    scrollbar-width: thin;
    scrollbar-color: #E2E8F0 transparent;
}
.notif-tabs-scroller::-webkit-scrollbar {
    height: 4px;
}
.notif-tabs-scroller::-webkit-scrollbar-thumb {
    background: #E2E8F0;
    border-radius: 4px;
}
.notif-tab-pill {
    padding: 7px 14px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    white-space: nowrap;
    transition: all 0.15s ease;
    background: transparent;
    color: #475569;
    border: 1px solid transparent;
    flex-shrink: 0;
}
.notif-tab-pill:hover {
    color: #0F172A;
    background: #F1F5F9;
}
.notif-tab-pill.active {
    background: #FFF7ED !important;
    border-color: #FFEDD5 !important;
    color: #EA580C !important;
    font-weight: 700 !important;
    box-shadow: none !important;
}
.notif-tab-badge {
    font-size: 11px;
    padding: 1px 7px;
    border-radius: 9999px;
    font-weight: 700;
    background: #E2E8F0;
    color: #475569;
    transition: all 0.15s;
}
.notif-tab-pill.active .notif-tab-badge {
    background: #EA580C !important;
    color: #FFFFFF !important;
}

.tab-actions-group {
    flex-shrink: 0;
    display: flex;
    gap: 8px;
    align-items: center;
    flex-wrap: wrap;
}
.btn-tab-reset-style {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 7.5px 14px;
    background: #F1F5F9;
    color: #0F172A !important;
    border: 1px solid #CBD5E1;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    transition: all 0.2s ease;
    white-space: nowrap;
    box-sizing: border-box;
    text-decoration: none;
}
.btn-tab-reset-style svg {
    stroke: #0F172A;
    transition: stroke 0.2s ease;
}
.btn-tab-reset-style span {
    color: #0F172A;
    transition: color 0.2s ease;
}
.btn-tab-reset-style:hover {
    background: #EA580C !important;
    border-color: #EA580C !important;
    color: #FFFFFF !important;
    box-shadow: 0 2px 8px rgba(234, 88, 12, 0.28);
    transform: translateY(-1px);
}
.btn-tab-reset-style:hover svg {
    stroke: #FFFFFF !important;
}
.btn-tab-reset-style:hover span {
    color: #FFFFFF !important;
}

.btn-tab-delete-style {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 7.5px 14px;
    background: #FEF2F2;
    color: #DC2626 !important;
    border: 1px solid #FECACA;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    box-shadow: 0 1px 2px rgba(220, 38, 38, 0.05);
    transition: all 0.2s ease;
    white-space: nowrap;
    box-sizing: border-box;
    text-decoration: none;
}
.btn-tab-delete-style svg {
    stroke: #DC2626;
    transition: stroke 0.2s ease;
}
.btn-tab-delete-style span {
    color: #DC2626;
    transition: color 0.2s ease;
}
.btn-tab-delete-style:hover {
    background: #DC2626 !important;
    border-color: #DC2626 !important;
    color: #FFFFFF !important;
    box-shadow: 0 2px 8px rgba(220, 38, 38, 0.28);
    transform: translateY(-1px);
}
.btn-tab-delete-style:hover svg {
    stroke: #FFFFFF !important;
}
.btn-tab-delete-style:hover span {
    color: #FFFFFF !important;
}

/* Feed Container */
.notif-feed-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 16px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    overflow: hidden;
}
.feed-card-header {
    padding: 16px 24px;
    border-bottom: 1px solid #E2E8F0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #FFFFFF;
    flex-wrap: wrap;
    gap: 12px;
}
.feed-card-title-group {
    display: flex;
    align-items: center;
    gap: 10px;
}
.feed-card-controls {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}
.feed-search-wrap {
    position: relative;
    display: flex;
    align-items: center;
    min-width: 250px;
}
.feed-search-wrap svg {
    position: absolute;
    left: 12px;
    pointer-events: none;
}
.notif-search-input {
    width: 100%;
    height: 38px;
    padding: 0 32px 0 36px;
    border: 1.5px solid #E2E8F0;
    border-radius: 8px;
    font-size: 13px;
    color: #0F172A;
    background: #F8FAFC;
    transition: all 0.2s ease;
    box-sizing: border-box;
}
.notif-search-input:focus {
    background: #FFFFFF;
    border-color: #EA580C;
    outline: none;
    box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.12);
}
.notif-search-clear {
    position: absolute;
    right: 8px;
    top: 50%;
    transform: translateY(-50%);
    background: transparent;
    border: none;
    color: #94A3B8;
    cursor: pointer;
    font-size: 14px;
    padding: 4px;
    line-height: 1;
    display: none;
}
.notif-search-clear:hover {
    color: #0F172A;
}

/* Feed Items */
.notif-feed-item {
    padding: 18px 24px;
    border-bottom: 1px solid #F1F5F9;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    transition: background-color 0.15s ease;
}
.notif-feed-item:hover {
    background-color: #F8FAFC;
}
.feed-item-left {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    flex: 1;
    min-width: 0;
}
.feed-icon-circle {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    margin-top: 2px;
}
.feed-item-content {
    flex: 1;
    min-width: 0;
}
.feed-item-heading {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 4px;
    flex-wrap: wrap;
}
.feed-item-title {
    font-size: 14.5px;
    font-weight: 700;
    color: #0F172A;
    margin: 0;
    line-height: 1.3;
}
.feed-item-badge {
    font-size: 11px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 6px;
    white-space: nowrap;
}
.feed-item-message {
    font-size: 13.5px;
    color: #475569;
    margin: 0 0 6px;
    line-height: 1.45;
    word-break: break-word;
}
.feed-item-meta {
    font-size: 12px;
    color: #94A3B8;
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
.feed-meta-time {
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
.meta-dot {
    color: #CBD5E1;
}
.feed-meta-link {
    font-weight: 700;
    color: #EA580C;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 3px;
    transition: color 0.15s ease;
}
.feed-meta-link:hover {
    text-decoration: underline;
    color: #C2410C;
}

/* Actions Group */
.actions-group {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    flex-shrink: 0;
}
.btn-act {
    width: 32px;
    height: 32px;
    padding: 0;
    border-radius: 7px;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    color: #475569;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    transition: all 0.15s cubic-bezier(0.16, 1, 0.3, 1);
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
}
.btn-act svg {
    flex-shrink: 0;
    transition: transform 0.15s ease;
}
.btn-act:hover {
    transform: translateY(-1px);
    box-shadow: 0 3px 8px rgba(15, 23, 42, 0.08);
}
.btn-act:hover svg {
    transform: scale(1.08);
}
.btn-act-read {
    color: #059669;
    border-color: #A7F3D0;
    background: #ECFDF5;
}
.btn-act-read:hover {
    background: #059669;
    border-color: #059669;
    color: #FFFFFF;
}
.btn-act-del {
    color: #EF4444;
    border-color: #FECACA;
    background: #FEF2F2;
}
.btn-act-del:hover {
    background: #EF4444;
    border-color: #EF4444;
    color: #FFFFFF;
}

/* Pagination Bar */
.notif-pagination-bar {
    padding: 16px 24px;
    border-top: 1px solid #E2E8F0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #FAFAFA;
    flex-wrap: wrap;
    gap: 12px;
}

/* ==========================================================================
   Responsive Breakpoints - Matching Dashboard, Orders & Reviews Standards
   ========================================================================== */

/* Tablet Landscape & Laptops (<= 1200px) */
@media (max-width: 1200px) {
    .kpi-cards-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
    }
}

/* Tablet Portrait & Large Mobile (<= 991px) */
@media (max-width: 991px) {
    .kpi-cards-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }
    .kpi-premium-card {
        padding: 22px 24px;
    }
    .card-metric-num {
        font-size: 27px;
    }
    .notifications-header-card {
        flex-direction: column;
        align-items: stretch;
        gap: 14px;
    }
    .header-actions-group {
        width: 100%;
        display: flex;
        flex-wrap: wrap;
    }
    .notif-tabs-bar {
        flex-direction: column;
        align-items: stretch;
        gap: 12px;
    }
    .tab-actions-group {
        width: 100%;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
        gap: 8px;
    }
}

/* Standard Mobile & Small Tablet (<= 768px) - Full Parity with Dashboard & Orders */
@media (max-width: 768px) {
    /* Top KPI Cards on Mobile - Single Column Layout with identical height to Dashboard & Orders cards */
    .kpi-cards-grid {
        grid-template-columns: 1fr !important;
        gap: 14px !important;
        margin-bottom: 18px !important;
    }
    .kpi-premium-card {
        padding: 22px 24px !important;
        border-radius: 16px !important;
        min-height: auto !important;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04) !important;
    }
    .kpi-card-header {
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        margin-bottom: 14px !important;
    }
    .kpi-card-label {
        font-size: 11.5px !important;
        font-weight: 700 !important;
        letter-spacing: 0.06em !important;
    }
    .kpi-icon-bubble {
        width: 44px !important;
        height: 44px !important;
        border-radius: 12px !important;
    }
    .kpi-icon-bubble svg {
        width: 20px !important;
        height: 20px !important;
    }
    .card-metric-num {
        font-size: 27px !important;
        font-weight: 800 !important;
        margin-bottom: 6px !important;
        line-height: 1.2 !important;
    }
    .kpi-card-footer {
        margin-top: 14px !important;
        padding-top: 12px !important;
        font-size: 12px !important;
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
    }
    .kpi-status-badge {
        font-size: 11.5px !important;
        font-weight: 700 !important;
        padding: 2px 7px !important;
        border-radius: 5px !important;
    }

    /* Header Actions Group on Mobile */
    .header-actions-group {
        display: grid !important;
        grid-template-columns: 1fr 1fr !important;
        gap: 8px !important;
        width: 100% !important;
    }
    .btn-mark-all-read-top {
        grid-column: 1 / -1 !important;
        width: 100% !important;
        height: 40px !important;
        justify-content: center !important;
        font-size: 13px !important;
    }
    .btn-delete-all-top {
        width: 100% !important;
        height: 40px !important;
        justify-content: center !important;
        font-size: 13px !important;
    }
    .btn-refresh-top {
        width: 100% !important;
        height: 40px !important;
        justify-content: center !important;
        font-size: 13px !important;
    }

    /* Tabs Bar on Mobile */
    .notif-tabs-bar {
        padding: 12px 14px !important;
        border-radius: 12px !important;
        margin-bottom: 18px !important;
    }
    .notif-tabs-scroller {
        width: 100% !important;
        padding-bottom: 4px !important;
    }
    .notif-tab-pill {
        padding: 8px 12px !important;
        font-size: 12.5px !important;
    }
    .tab-actions-group {
        display: grid !important;
        grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)) !important;
        width: 100% !important;
        gap: 8px !important;
    }
    .btn-tab-reset-style,
    .btn-tab-delete-style {
        width: 100% !important;
        height: 40px !important;
        justify-content: center !important;
        font-size: 13px !important;
        border-radius: 8px !important;
    }

    /* Feed Card & Controls on Mobile */
    .feed-card-header {
        padding: 14px 16px !important;
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 12px !important;
    }
    .feed-card-title-group {
        justify-content: space-between !important;
    }
    .feed-card-controls {
        width: 100% !important;
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 8px !important;
    }
    .feed-search-wrap {
        width: 100% !important;
        min-width: 0 !important;
    }
    .notif-search-input {
        width: 100% !important;
        height: 40px !important;
        font-size: 16px !important; /* iOS auto-zoom prevention */
    }

    /* Feed Items on Mobile */
    .notif-feed-item {
        padding: 14px 16px !important;
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 12px !important;
    }
    .feed-item-left {
        gap: 12px !important;
        width: 100% !important;
    }
    .feed-icon-circle {
        width: 38px !important;
        height: 38px !important;
        margin-top: 0 !important;
    }
    .feed-icon-circle svg {
        width: 18px !important;
        height: 18px !important;
    }
    .feed-item-title {
        font-size: 14px !important;
    }
    .feed-item-message {
        font-size: 13px !important;
        line-height: 1.45 !important;
    }
    .feed-actions-group {
        display: flex !important;
        justify-content: flex-end !important;
        align-items: center !important;
        gap: 8px !important;
        width: 100% !important;
        padding-top: 10px !important;
        border-top: 1px dashed #F1F5F9 !important;
    }
    .feed-actions-group .btn-act {
        width: 38px !important;
        height: 38px !important;
        border-radius: 8px !important;
    }
    .feed-actions-group .btn-act svg {
        width: 16px !important;
        height: 16px !important;
    }
}

/* Compact Mobile (<= 480px) */
@media (max-width: 480px) {
    .kpi-cards-grid {
        gap: 12px !important;
    }
    .kpi-premium-card {
        padding: 22px 24px !important;
    }
    .page-main-title {
        font-size: 20px !important;
    }
    .page-subtitle {
        font-size: 12.5px !important;
    }
    .notif-pagination-bar {
        flex-direction: column !important;
        align-items: center !important;
        gap: 10px !important;
        padding: 12px 14px !important;
        text-align: center !important;
    }
    .pagination-buttons {
        width: 100% !important;
        display: flex !important;
        gap: 8px !important;
    }
    .pagination-buttons a {
        flex: 1 !important;
        text-align: center !important;
        padding: 8px 12px !important;
    }
}

/* Ultra-compact Devices (<= 340px) */
@media (max-width: 340px) {
    .header-actions-group {
        grid-template-columns: 1fr !important;
    }
    .tab-actions-group {
        grid-template-columns: 1fr !important;
    }
    .feed-item-meta {
        font-size: 11px !important;
        gap: 4px !important;
    }
}
</style>

<div class="admin-notifications-page" style="max-width: 1350px; margin: 0 auto; padding-bottom: 60px;">

    <!-- 1. Header Section -->
    <div class="notifications-header-card">
        <div class="header-title-wrap">
            <div class="header-title-row">
                <h1 class="page-main-title">
                    Notifications Center
                </h1>
                <span id="badge-total-live" class="notif-total-badge">
                    <?= number_format($stats['total'] ?? $total) ?> Total
                </span>
            </div>
            <p class="page-subtitle">
                Live feed of user activity, customer registrations, commerce orders, status updates, reviews, and stock alerts.
            </p>
        </div>

        <div class="header-actions-group">
            <!-- Global Mark All Read Button (Orangish Theme with Pure White Text & Icon) -->
            <button type="button" id="btn-global-mark-all-read" class="btn-mark-all-read-top">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                <span>Mark All Read</span>
            </button>

            <!-- Global Delete All Button (Deletes all notifications across all categories/tabs) -->
            <button type="button" id="btn-global-delete-all" class="btn-delete-all-top">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                <span>Delete All</span>
            </button>

            <!-- Refresh Button -->
            <a href="<?= url('/admin/notifications?tab=' . urlencode($tab)) ?>" class="btn-refresh-top">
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

    <!-- 2. KPI Metric Cards (Live Performance Dashboard Style) -->
    <div class="kpi-cards-grid">
        
        <!-- Card 1: Total Notifications (Orange Theme) -->
        <div class="kpi-premium-card" style="border-top: 3.5px solid #EA580C !important; border-top-color: #EA580C !important;">
            <div>
                <div class="kpi-card-header">
                    <span class="kpi-card-label">Total Notifications</span>
                    <div class="kpi-icon-bubble" style="background: #FFF7ED; color: #EA580C; border-color: #FFEDD5; box-shadow: 0 2px 6px rgba(234, 88, 12, 0.12);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                        </svg>
                    </div>
                </div>
                <div id="stat-total" class="card-metric-num">
                    <?= number_format($stats['total'] ?? 0) ?>
                </div>
            </div>
            <div class="kpi-card-footer">
                <span>Activity stream:</span>
                <span class="kpi-status-badge" style="color: #EA580C; background: #FFF7ED; border-color: #FFEDD5;">
                    All logged alerts
                </span>
            </div>
        </div>

        <!-- Card 2: Marked Notifications (Emerald) -->
        <div class="kpi-premium-card" style="border-top: 3.5px solid #10B981 !important; border-top-color: #10B981 !important;">
            <div>
                <div class="kpi-card-header">
                    <span class="kpi-card-label">Marked Notifications</span>
                    <div class="kpi-icon-bubble" style="background: #ECFDF5; color: #059669; border-color: #A7F3D0; box-shadow: 0 2px 6px rgba(16, 185, 129, 0.12);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                    </div>
                </div>
                <div id="stat-marked" class="card-metric-num">
                    <?= number_format($stats['marked'] ?? 0) ?>
                </div>
            </div>
            <div class="kpi-card-footer">
                <span>Read history:</span>
                <span class="kpi-status-badge" style="color: #059669; background: #ECFDF5; border-color: #A7F3D0;">
                    Archived &amp; reviewed
                </span>
            </div>
        </div>

        <!-- Card 3: Order Notifications (Indigo) -->
        <div class="kpi-premium-card" style="border-top: 3.5px solid #6366F1 !important; border-top-color: #6366F1 !important;">
            <div>
                <div class="kpi-card-header">
                    <span class="kpi-card-label">Order Notifications</span>
                    <div class="kpi-icon-bubble" style="background: #EEF2FF; color: #4F46E5; border-color: #C7D2FE; box-shadow: 0 2px 6px rgba(99, 102, 241, 0.12);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"></path>
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <path d="M16 10a4 4 0 0 1-8 0"></path>
                        </svg>
                    </div>
                </div>
                <div id="stat-orders" class="card-metric-num">
                    <?= number_format($stats['order_alerts'] ?? 0) ?>
                </div>
            </div>
            <div class="kpi-card-footer">
                <span>Commerce alerts:</span>
                <span class="kpi-status-badge" style="color: #4F46E5; background: #EEF2FF; border-color: #C7D2FE;">
                    Orders &amp; milestones
                </span>
            </div>
        </div>

        <!-- Card 4: Payment Notifications (Amber) -->
        <div class="kpi-premium-card" style="border-top: 3.5px solid #F59E0B !important; border-top-color: #F59E0B !important;">
            <div>
                <div class="kpi-card-header">
                    <span class="kpi-card-label">Payment Notifications</span>
                    <div class="kpi-icon-bubble" style="background: #FEF3C7; color: #D97706; border-color: #FDE68A; box-shadow: 0 2px 6px rgba(245, 158, 11, 0.12);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="20" height="14" x="2" y="5" rx="2"></rect>
                            <line x1="2" y1="10" x2="22" y2="10"></line>
                        </svg>
                    </div>
                </div>
                <div id="stat-payments" class="card-metric-num">
                    <?= number_format($stats['payment_alerts'] ?? 0) ?>
                </div>
            </div>
            <div class="kpi-card-footer">
                <span>Financial log:</span>
                <span class="kpi-status-badge" style="color: #D97706; background: #FEF3C7; border-color: #FDE68A;">
                    Transaction alerts
                </span>
            </div>
        </div>
    </div>

    <!-- 3. Navigation Tabs Bar (Requirement 4: 9 Tabs) -->
    <div class="notif-tabs-bar">
        
        <!-- Tabs List -->
        <div class="notif-tabs-scroller">
            <?php
            $tabDefinitions = [
                'all' => ['label' => 'All notifications', 'count' => $counts['all'] ?? 0],
                'marked' => ['label' => 'Marked', 'count' => $counts['marked'] ?? 0],
                'account' => ['label' => 'Account', 'count' => $counts['account'] ?? 0],
                'order' => ['label' => 'Order', 'count' => $counts['order'] ?? 0],
                'order_status' => ['label' => 'Order Status', 'count' => $counts['order_status'] ?? 0],
                'payment' => ['label' => 'Payment', 'count' => $counts['payment'] ?? 0],
                'review' => ['label' => 'Review', 'count' => $counts['review'] ?? 0],
                'stock' => ['label' => 'Stock', 'count' => $counts['stock'] ?? 0],
                'promotions' => ['label' => 'Promotions', 'count' => $counts['promotions'] ?? 0],
                'question' => ['label' => 'Questions', 'count' => $counts['question'] ?? 0],
            ];
            ?>

            <?php foreach ($tabDefinitions as $tKey => $tMeta): ?>
                <?php $isActive = ($tab === $tKey); ?>
                <a href="<?= url('/admin/notifications?tab=' . $tKey) ?>" 
                   class="notif-tab-pill <?= $isActive ? 'active' : '' ?>">
                    <span><?= View::e($tMeta['label']) ?></span>
                    <span id="badge-tab-<?= $tKey ?>" class="notif-tab-badge">
                        <?= (int) $tMeta['count'] ?>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Action Buttons for Tab -->
        <div class="tab-actions-group">
            <?php if ($tab !== 'marked'): ?>
                <button type="button" id="btn-mark-tab-read" class="btn-tab-reset-style" data-tab="<?= View::e($tab) ?>">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Mark Tab Read</span>
                </button>
            <?php endif; ?>

            <!-- Delete All in Selected Tab Button -->
            <button type="button" id="btn-delete-tab" class="btn-tab-delete-style" data-tab="<?= View::e($tab) ?>">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                <span>Delete Tab</span>
            </button>
        </div>
    </div>

    <!-- 4. Activity Feed & Live Alerts (Matching 1st Screenshot) -->
    <div class="notif-feed-card">
        
        <!-- Feed Card Header -->
        <div class="feed-card-header">
            <div class="feed-card-title-group">
                <span style="font-size: 18px; line-height: 1;">🔔</span>
                <h2 style="font-size: 16px; font-weight: 800; color: #0F172A; margin: 0; letter-spacing: -0.01em;">
                    Activity Feed &amp; Live Alerts (<span id="feed-items-count"><?= count($notifications) ?></span>)
                </h2>
            </div>
            <div class="feed-card-controls">
                <!-- Live Search Box inside Feed Header -->
                <div class="feed-search-wrap">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input type="text" id="notif-live-search" placeholder="Filter alerts by title, order, message..." class="notif-search-input" autocomplete="off">
                    <button type="button" id="notif-search-clear" class="notif-search-clear" title="Clear search">✕</button>
                </div>
                <div style="font-size: 12px; font-weight: 600; color: #64748B; white-space: nowrap;">
                    Tab: <strong style="color: #0F172A;"><?= ucfirst(str_replace('_', ' ', $tab)) ?></strong>
                </div>
            </div>
        </div>

        <!-- Feed List Items -->
        <div id="notif-feed-container">
            <!-- No Search Matches Notice (Hidden by default) -->
            <div id="notif-no-search-results" style="display: none; padding: 48px 24px; text-align: center;">
                <div style="width: 48px; height: 48px; border-radius: 50%; background: #F1F5F9; display: flex; align-items: center; justify-content: center; margin: 0 auto 14px; color: #94A3B8;">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                </div>
                <h3 style="font-size: 15px; font-weight: 700; color: #1E293B; margin: 0 0 4px;">
                    No notifications match your search
                </h3>
                <p style="font-size: 13px; color: #64748B; margin: 0 0 14px;">
                    Try searching with a different keyword or reset the filter.
                </p>
                <button type="button" id="btn-reset-search-state" class="btn-tab-reset-style" style="margin: 0 auto;">
                    Reset Search
                </button>
            </div>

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
                            $meta = getNotificationMeta($n);
                            $targetUrl = resolveNotificationLink($n);
                            $timeStr = timeAgo((string) $n['created_at']);
                            $dateStr = date('d M Y, h:i A', strtotime((string) $n['created_at']));
                            $isRead = (int) ($n['is_read'] ?? 0);
                        ?>
                        <div class="notif-feed-item" id="notif-row-<?= $nId ?>">
                            
                            <!-- Left: Icon & Content -->
                            <div class="feed-item-left">
                                <!-- Icon Circle -->
                                <div class="feed-icon-circle" style="background: <?= $meta['icon_bg'] ?>; color: <?= $meta['icon_color'] ?>;">
                                    <?= $meta['icon_svg'] ?>
                                </div>

                                <!-- Text Details -->
                                <div class="feed-item-content">
                                    <div class="feed-item-heading">
                                        <h4 class="feed-item-title">
                                            <?= View::e($n['title']) ?>
                                        </h4>
                                        <span class="feed-item-badge" style="background: <?= $meta['badge_bg'] ?>; color: <?= $meta['badge_color'] ?>;">
                                            <?= View::e($meta['badge']) ?>
                                        </span>
                                    </div>

                                    <p class="feed-item-message">
                                        <?= View::e($n['message']) ?>
                                    </p>

                                    <!-- Bottom Meta Line: Time & View Link -->
                                    <div class="feed-item-meta">
                                        <span class="feed-meta-time">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                            <?= $timeStr ?>
                                        </span>
                                        <span class="meta-dot">•</span>
                                        <span class="feed-meta-date"><?= $dateStr ?></span>
                                        <span class="meta-dot">•</span>
                                        <a href="<?= View::e($targetUrl) ?>" class="feed-meta-link">
                                            <span>View</span>
                                            <span>→</span>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Right: Action Buttons (Tick & Delete - Products Page Style) -->
                            <div class="actions-group feed-actions-group">
                                <?php if ($tab !== 'marked'): ?>
                                    <!-- Tick Button: Marks as Read / Moves to Marked tab -->
                                    <button type="button" class="btn-act btn-act-read btn-action-read" data-id="<?= $nId ?>" title="Mark as read (Move to Marked tab)" aria-label="Mark as read">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="20 6 9 17 4 12"/>
                                        </svg>
                                    </button>
                                <?php endif; ?>

                                <!-- Delete Button: Permanent removal from DB, backend, frontend -->
                                <button type="button" class="btn-act btn-act-del btn-action-delete" data-id="<?= $nId ?>" title="Delete permanently" aria-label="Delete permanently">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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
            <div class="notif-pagination-bar">
                <span class="pagination-info" style="font-size: 13px; color: #64748B;">
                    Showing page <strong><?= $currentPage ?></strong> of <strong><?= $totalPages ?></strong>
                </span>
                <div class="pagination-buttons" style="display: flex; gap: 8px;">
                    <?php if ($currentPage > 1): ?>
                        <a href="<?= url('/admin/notifications?tab=' . urlencode($tab) . '&page=' . ($currentPage - 1)) ?>" style="padding: 6px 12px; border-radius: 6px; border: 1px solid #CBD5E1; background: #FFFFFF; color: #334155; font-size: 12.5px; text-decoration: none; font-weight: 600; transition: all 0.15s ease;" onmouseover="this.style.background='#FFF7ED'; this.style.borderColor='#FFEDD5'; this.style.color='#EA580C';" onmouseout="this.style.background='#FFFFFF'; this.style.borderColor='#CBD5E1'; this.style.color='#334155';">Previous</a>
                    <?php endif; ?>
                    <?php if ($currentPage < $totalPages): ?>
                        <a href="<?= url('/admin/notifications?tab=' . urlencode($tab) . '&page=' . ($currentPage + 1)) ?>" style="padding: 6px 12px; border-radius: 6px; border: 1px solid #CBD5E1; background: #FFFFFF; color: #334155; font-size: 12.5px; text-decoration: none; font-weight: 600; transition: all 0.15s ease;" onmouseover="this.style.background='#FFF7ED'; this.style.borderColor='#FFEDD5'; this.style.color='#EA580C';" onmouseout="this.style.background='#FFFFFF'; this.style.borderColor='#CBD5E1'; this.style.color='#334155';">Next</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

    </div>

</div>

<!-- CSRF Token Meta for AJAX -->
<input type="hidden" id="csrf-token-val" value="<?= \App\Core\Security\Csrf::token() ?>">

<!-- Notification Center AJAX Script -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.getElementById('csrf-token-val')?.value || '';
    const currentTab = '<?= View::e($tab) ?>';

    // Robust URL builder that preserves any subfolder paths (e.g. /premium-tech-ecommerce-1/admin/notifications)
    function getNotifUrl(endpoint) {
        const currentPath = window.location.pathname.replace(/\/+$/, '');
        const marker = '/admin/notifications';
        const idx = currentPath.indexOf(marker);
        let base = '<?= url('/admin/notifications') ?>';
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
        btn.addEventListener('click', async function () {
            const id = btn.dataset.id;
            const row = document.getElementById('notif-row-' + id);
            btn.disabled = true;

            const postData = new URLSearchParams();
            postData.append('id', id);
            postData.append('csrf_token', csrfToken);
            postData.append('_csrf_token', csrfToken);
            postData.append('tab', currentTab);

            try {
                const res = await fetch(getNotifUrl('/' + id + '/read'), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: postData.toString()
                });

                let data;
                try {
                    data = await res.json();
                } catch (e) {
                    showToast('Server returned an error (Status ' + res.status + ').', false);
                    btn.disabled = false;
                    return;
                }

                if (data && data.success) {
                    showToast('Notification marked as read (moved to Marked tab).', true);
                    if (row) {
                        row.style.transition = 'all 0.25s ease';
                        row.style.opacity = '0';
                        row.style.transform = 'translateX(20px)';
                        setTimeout(() => {
                            row.remove();
                            const feedCount = document.getElementById('feed-items-count');
                            if (feedCount) {
                                const currentCount = parseInt(feedCount.textContent, 10) || 0;
                                feedCount.textContent = Math.max(0, currentCount - 1);
                            }
                            const remaining = document.querySelectorAll('.notif-feed-item');
                            if (remaining.length === 0) {
                                setTimeout(() => window.location.reload(), 200);
                            }
                        }, 250);
                    }
                    if (data.stats) updateCounts(data.stats);
                } else {
                    showToast(data.message || 'Failed to update notification.', false);
                    btn.disabled = false;
                }
            } catch (err) {
                console.error(err);
                showToast('Network error while updating.', false);
                btn.disabled = false;
            }
        });
    });

    // 2. Delete Single Notification Permanently
    document.querySelectorAll('.btn-action-delete').forEach(btn => {
        btn.addEventListener('click', async function () {
            const ok = await window.AdminConfirm({
                title: 'Delete Notification',
                message: 'Are you sure you want to permanently delete this notification? This action cannot be undone.',
                confirmText: 'Yes, Delete',
                type: 'danger'
            });
            if (!ok) return;
            const id = btn.dataset.id;
            const row = document.getElementById('notif-row-' + id);
            btn.disabled = true;

            const postData = new URLSearchParams();
            postData.append('id', id);
            postData.append('csrf_token', csrfToken);
            postData.append('_csrf_token', csrfToken);
            postData.append('tab', currentTab);

            try {
                const res = await fetch(getNotifUrl('/' + id + '/delete'), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: postData.toString()
                });

                let data;
                try {
                    data = await res.json();
                } catch (e) {
                    console.error('Non-JSON response from server:', res.status, res.statusText);
                    showToast('Server returned an error (Status ' + res.status + ').', false);
                    btn.disabled = false;
                    return;
                }

                if (data && data.success) {
                    showToast('Notification deleted permanently.', true);
                    if (row) {
                        row.style.transition = 'all 0.25s ease';
                        row.style.opacity = '0';
                        row.style.transform = 'translateX(-20px)';
                        setTimeout(() => {
                            row.remove();
                            // Update feed items count
                            const feedCount = document.getElementById('feed-items-count');
                            if (feedCount) {
                                const currentCount = parseInt(feedCount.textContent, 10) || 0;
                                feedCount.textContent = Math.max(0, currentCount - 1);
                            }
                            const remaining = document.querySelectorAll('.notif-feed-item');
                            if (remaining.length === 0) {
                                setTimeout(() => window.location.reload(), 200);
                            }
                        }, 250);
                    }
                    if (data.stats) updateCounts(data.stats);
                } else {
                    showToast(data.message || 'Failed to delete notification.', false);
                    btn.disabled = false;
                }
            } catch (err) {
                console.error('Delete request error:', err);
                showToast('Network error while deleting.', false);
                btn.disabled = false;
            }
        });
    });

    // 3. Global Mark All Read Button
    const globalMarkAllBtn = document.getElementById('btn-global-mark-all-read');
    if (globalMarkAllBtn) {
        globalMarkAllBtn.addEventListener('click', async function () {
            const ok = await window.AdminConfirm({
                title: 'Mark All Read',
                message: 'Mark all notifications across all categories as read?',
                confirmText: 'Yes, Mark Read',
                type: 'warning'
            });
            if (!ok) return;
            globalMarkAllBtn.disabled = true;

            const postData = new URLSearchParams();
            postData.append('csrf_token', csrfToken);
            postData.append('_csrf_token', csrfToken);
            postData.append('tab', currentTab);

            fetch(getNotifUrl('/mark-all-read'), {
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
        markTabBtn.addEventListener('click', async function () {
            const targetTab = markTabBtn.dataset.tab;
            const ok = await window.AdminConfirm({
                title: 'Mark Tab Read',
                message: 'Mark all notifications in the "' + targetTab + '" tab as read?',
                confirmText: 'Yes, Mark Read',
                type: 'warning'
            });
            if (!ok) return;
            markTabBtn.disabled = true;

            const postData = new URLSearchParams();
            postData.append('csrf_token', csrfToken);
            postData.append('_csrf_token', csrfToken);
            postData.append('tab', targetTab);

            fetch(getNotifUrl('/mark-tab-read'), {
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
                    showToast('All notifications in this tab marked as read.', true);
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

    // 5. Global Delete All Notifications (Across All Tabs & Categories)
    const globalDeleteAllBtn = document.getElementById('btn-global-delete-all');
    if (globalDeleteAllBtn) {
        globalDeleteAllBtn.addEventListener('click', async function () {
            const ok = await window.AdminConfirm({
                title: 'Delete All Notifications',
                message: 'Are you sure you want to permanently delete ALL notifications across all tabs? This action cannot be undone.',
                confirmText: 'Yes, Delete All',
                type: 'danger'
            });
            if (!ok) return;
            globalDeleteAllBtn.disabled = true;

            const postData = new URLSearchParams();
            postData.append('csrf_token', csrfToken);
            postData.append('_csrf_token', csrfToken);
            postData.append('tab', currentTab);

            try {
                const res = await fetch(getNotifUrl('/delete-all'), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: postData.toString()
                });

                let data;
                try {
                    data = await res.json();
                } catch (e) {
                    showToast('Server returned an error (Status ' + res.status + ').', false);
                    globalDeleteAllBtn.disabled = false;
                    return;
                }

                if (data && data.success) {
                    showToast('All notifications have been permanently deleted.', true);
                    setTimeout(() => window.location.reload(), 300);
                } else {
                    showToast(data.message || 'Failed to delete notifications.', false);
                    globalDeleteAllBtn.disabled = false;
                }
            } catch (err) {
                console.error('Delete all error:', err);
                showToast('Network error while deleting all notifications.', false);
                globalDeleteAllBtn.disabled = false;
            }
        });
    }

    // 6. Delete Selected Tab Notifications
    const deleteTabBtn = document.getElementById('btn-delete-tab');
    if (deleteTabBtn) {
        deleteTabBtn.addEventListener('click', async function () {
            const targetTab = deleteTabBtn.dataset.tab;
            const ok = await window.AdminConfirm({
                title: 'Delete Tab Notifications',
                message: 'Are you sure you want to permanently delete all notifications in the "' + targetTab + '" tab? This action cannot be undone.',
                confirmText: 'Yes, Delete Tab',
                type: 'danger'
            });
            if (!ok) return;
            deleteTabBtn.disabled = true;

            const postData = new URLSearchParams();
            postData.append('csrf_token', csrfToken);
            postData.append('_csrf_token', csrfToken);
            postData.append('tab', targetTab);

            try {
                const res = await fetch(getNotifUrl('/delete-tab'), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: postData.toString()
                });

                let data;
                try {
                    data = await res.json();
                } catch (e) {
                    showToast('Server returned an error (Status ' + res.status + ').', false);
                    deleteTabBtn.disabled = false;
                    return;
                }

                if (data && data.success) {
                    showToast('All notifications in this tab have been deleted.', true);
                    setTimeout(() => window.location.reload(), 300);
                } else {
                    showToast(data.message || 'Failed to delete tab notifications.', false);
                    deleteTabBtn.disabled = false;
                }
            } catch (err) {
                console.error('Delete tab error:', err);
                showToast('Network error while deleting tab notifications.', false);
                deleteTabBtn.disabled = false;
            }
        });
    }

    // 7. Live Search Filter for feed items
    const liveSearchInput = document.getElementById('notif-live-search');
    const searchClearBtn = document.getElementById('notif-search-clear');
    const noResultsEl = document.getElementById('notif-no-search-results');
    const resetSearchBtn = document.getElementById('btn-reset-search-state');
    const feedCountEl = document.getElementById('feed-items-count');

    function filterFeed(term) {
        term = (term || '').trim().toLowerCase();
        if (searchClearBtn) {
            searchClearBtn.style.display = term ? 'block' : 'none';
        }

        const items = document.querySelectorAll('.notif-feed-item');
        let visibleCount = 0;

        items.forEach(item => {
            if (!term) {
                item.style.display = '';
                visibleCount++;
            } else {
                const text = item.innerText.toLowerCase();
                if (text.includes(term)) {
                    item.style.display = '';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            }
        });

        if (feedCountEl) {
            feedCountEl.textContent = visibleCount;
        }

        if (noResultsEl) {
            noResultsEl.style.display = (visibleCount === 0 && items.length > 0) ? 'block' : 'none';
        }
    }

    if (liveSearchInput) {
        liveSearchInput.addEventListener('input', function () {
            filterFeed(this.value);
        });
    }

    if (searchClearBtn) {
        searchClearBtn.addEventListener('click', function () {
            if (liveSearchInput) {
                liveSearchInput.value = '';
                filterFeed('');
                liveSearchInput.focus();
            }
        });
    }

    if (resetSearchBtn) {
        resetSearchBtn.addEventListener('click', function () {
            if (liveSearchInput) {
                liveSearchInput.value = '';
                filterFeed('');
                liveSearchInput.focus();
            }
        });
    }

    // 8. Auto-scroll active tab into view horizontally on mobile
    const activeTabPill = document.querySelector('.notif-tab-pill.active');
    if (activeTabPill) {
        activeTabPill.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
    }
});
</script>
