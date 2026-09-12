<?php
    /**
     * Customer Notifications View (PRD Section 73 & Worklog Page 19)
     * Types: Order, Payment, Delivery, Promotion, System
     * Features: Unread indicator, Filter pills, Mark as read, Mark all as read, Delete
     * 
     * @var object|array $user
     * @var array $notifications
     * @var string $currentType
     * @var int $unreadCount
     * @var int $wishlistCount
     * @var int $unreadNotificationsCount
     * @var string $activeTab
     * @var array $breadcrumbs
     * @var string $pageTitle
     */
    use App\Core\View;
    use App\Core\Session;

    $filter = strtolower(trim($currentType ?? 'all'));
    $tabs = [
        'all' => 'All Notifications',
        'order' => 'Orders',
        'payment' => 'Payments',
        'delivery' => 'Deliveries',
        'promotion' => 'Promotions',
        'system' => 'System Updates',
    ];
?>

<div class="account-page-container">
    <div class="container">

        <!-- Breadcrumb Navigation -->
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

            <!-- Sidebar Partial (PRD Section 65) -->
            <?php require __DIR__ . '/partials/sidebar.php'; ?>

            <!-- Main Notifications Content (PRD Section 73) -->
            <main class="account-main-content">

                <!-- Section Header -->
                <div class="account-section-header">
                    <div class="section-title-wrap">
                        <div class="title-with-badge">
                            <h1 class="page-main-heading">Notifications</h1>
                            <?php if ($unreadCount > 0): ?>
                                <span class="unread-header-pill"><?= $unreadCount ?> New</span>
                            <?php endif; ?>
                        </div>
                        <p class="section-subtitle">Real-time updates regarding your shipments, payments, and account status.</p>
                    </div>

                    <?php if ($unreadCount > 0): ?>
                        <div class="header-extra-action">
                            <form action="/account/notifications/mark-all-read" method="POST" class="inline-action-form">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-secondary btn-sm" title="Mark all as read">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="20 6 9 17 4 12"/>
                                    </svg>
                                    <span>Mark All as Read</span>
                                </button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Flash Notifications -->
                <?php if ($flashSuccess = Session::getFlash('success')): ?>
                    <div class="alert-box alert-success" role="alert">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                            <polyline points="22 4 12 14.01 9 11.01"/>
                        </svg>
                        <span><?= View::e($flashSuccess) ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($flashError = Session::getFlash('error')): ?>
                    <div class="alert-box alert-danger" role="alert">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        <span><?= View::e($flashError) ?></span>
                    </div>
                <?php endif; ?>

                <!-- Filter Tabs (PRD Section 73) -->
                <div class="notifications-filter-bar">
                    <div class="notification-tabs">
                        <?php foreach ($tabs as $key => $label): ?>
                            <?php $isActive = ($filter === $key); ?>
                            <a href="/account/notifications<?= $key !== 'all' ? '?type=' . $key : '' ?>" 
                               class="notif-filter-pill <?= $isActive ? 'active' : '' ?>">
                                <span><?= View::e($label) ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Notifications Listing -->
                <?php if (empty($notifications)): ?>
                    <div class="account-empty-state">
                        <div class="empty-icon-wrap">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                                <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                            </svg>
                        </div>
                        <h3>No Notifications</h3>
                        <p>You have no notifications in this category. We will alert you here as your orders progress!</p>
                    </div>
                <?php else: ?>
                    <div class="notifications-list">
                        <?php foreach ($notifications as $notif): ?>
                            <?php 
                                $isUnread = !$notif->isRead();
                                $type = strtolower($notif->type ?? 'system');
                                $iconName = $notif->getTypeIcon();
                                $formattedTime = $notif->getFormattedTime();
                            ?>
                            <div class="notification-item-card <?= $isUnread ? 'is-unread' : 'is-read' ?>" id="notification-<?= (int) $notif->id ?>">
                                
                                <!-- Icon Column -->
                                <div class="notif-icon-wrap type-<?= View::e($type) ?>">
                                    <?php if ($type === 'order'): ?>
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                                    <?php elseif ($type === 'payment'): ?>
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                                    <?php elseif ($type === 'delivery'): ?>
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                                    <?php elseif ($type === 'promotion'): ?>
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                                    <?php else: ?>
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                                    <?php endif; ?>
                                </div>

                                <!-- Content Column -->
                                <div class="notif-content-wrap">
                                    <div class="notif-header-row">
                                        <h3 class="notif-item-title">
                                            <?= View::e($notif->title) ?>
                                            <?php if ($isUnread): ?>
                                                <span class="unread-dot" title="Unread notification"></span>
                                            <?php endif; ?>
                                        </h3>
                                        <span class="notif-timestamp"><?= View::e($formattedTime) ?></span>
                                    </div>
                                    <p class="notif-message-text"><?= nl2br(View::e($notif->message)) ?></p>

                                    <div class="notif-actions-row">
                                        <?php if (!empty($notif->link)): ?>
                                            <a href="<?= View::e($notif->link) ?>" class="btn-notif-link">
                                                <span>View Details</span>
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <line x1="5" y1="12" x2="19" y2="12"/>
                                                    <polyline points="12 5 19 12 12 19"/>
                                                </svg>
                                            </a>
                                        <?php endif; ?>

                                        <?php if ($isUnread): ?>
                                            <form action="/account/notifications/<?= (int) $notif->id ?>/read" method="POST" class="inline-action-form">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn-notif-action" title="Mark this notification as read">
                                                    Mark Read
                                                </button>
                                            </form>
                                        <?php endif; ?>

                                        <form action="/account/notifications/<?= (int) $notif->id ?>/delete" method="POST" class="inline-action-form" onsubmit="return confirm('Remove this notification?');">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn-notif-action btn-notif-delete" title="Delete notification">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <polyline points="3 6 5 6 21 6"/>
                                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                                </svg>
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>

                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

            </main>

        </div>

    </div>
</div>
