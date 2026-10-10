<?php
    /**
     * Customer Support Ticket Detail & Discussion Thread (Specification Section 19)
     * 
     * @var object|array $user
     * @var array $ticket
     * @var int $wishlistCount
     * @var string $activeTab
     * @var array $breadcrumbs
     * @var string $pageTitle
     */
    use App\Core\View;

    $userName = is_array($user) ? ($user['name'] ?? 'Customer') : ($user->name ?? 'Customer');
    $messages = $ticket['messages'] ?? [];
    $isClosed = in_array(strtolower($ticket['status'] ?? ''), ['closed', 'resolved']);

    $categoryLabels = [
        'order_issue' => 'Order & Delivery Issue',
        'payment_issue' => 'Payment & Billing',
        'warranty_claim' => 'Warranty & Technical Support',
        'product_inquiry' => 'Product Inquiry',
        'account_help' => 'Account & Security',
        'other' => 'General Inquiry',
    ];
    $categoryName = $categoryLabels[$ticket['category']] ?? ucwords(str_replace('_', ' ', $ticket['category'] ?? 'Support'));

    $statusClass = match (strtolower($ticket['status'] ?? 'open')) {
        'open' => 'badge-info',
        'in_progress' => 'badge-warning',
        'resolved' => 'badge-success',
        'closed' => 'badge-secondary',
        default => 'badge-light',
    };

    $priorityClass = match (strtolower($ticket['priority'] ?? 'medium')) {
        'urgent' => 'badge-danger',
        'high' => 'badge-warning',
        'medium' => 'badge-primary',
        default => 'badge-secondary',
    };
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
            <?php require __DIR__ . '/partials/sidebar.php'; ?>

            <!-- Main Ticket Thread Content -->
            <main class="account-main-content">

                <!-- Header Actions Bar -->
                <div class="ticket-view-top-bar">
                    <a href="<?= url('/account/support') ?>" class="btn btn-outline btn-sm">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                        <span>Back to All Tickets</span>
                    </a>
                    <span class="ticket-created-stamp">
                        Created on <?= date('M d, Y \a\t h:i A', strtotime($ticket['created_at'])) ?>
                    </span>
                </div>

                <!-- Ticket Info Overview Card -->
                <div class="account-card ticket-info-card">
                    <div class="ticket-header-row">
                        <div class="ticket-title-wrap">
                            <div class="ticket-meta-pills">
                                <span class="ticket-badge-pill <?= $statusClass ?>">
                                    <?= strtoupper(View::e($ticket['status'])) ?>
                                </span>
                                <span class="ticket-badge-pill <?= $priorityClass ?>">
                                    Priority: <?= ucfirst(View::e($ticket['priority'])) ?>
                                </span>
                                <span class="ticket-category-pill">
                                    <?= View::e($categoryName) ?>
                                </span>
                            </div>
                            <h1 class="ticket-subject-title"><?= View::e($ticket['subject']) ?></h1>
                            <div class="ticket-id-tag">
                                Ticket Ref: <strong>#<?= View::e($ticket['ticket_number']) ?></strong>
                            </div>
                        </div>

                        <?php if (!empty($ticket['order_number'])): ?>
                            <div class="ticket-related-order-box">
                                <span class="box-label">Related Order</span>
                                <a href="<?= url('/account/orders/' . $ticket['order_number']) ?>" class="order-link-chip">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                                    <span>#<?= View::e($ticket['order_number']) ?></span>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Discussion Messages Thread -->
                <div class="ticket-messages-wrapper">
                    <h3 class="thread-section-title">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                        Conversation History
                    </h3>

                    <div class="messages-stream">
                        <?php if (empty($messages)): ?>
                            <div class="empty-thread-state">
                                <p>No messages recorded for this ticket yet.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($messages as $msg): ?>
                                <?php $isAdmin = (bool) ($msg['is_admin'] ?? false); ?>
                                <div class="message-stream-item <?= $isAdmin ? 'item-staff' : 'item-customer' ?>">
                                    <div class="msg-sender-avatar">
                                        <?php if ($isAdmin): ?>
                                            <div class="avatar-circle avatar-staff">TS</div>
                                        <?php else: ?>
                                            <div class="avatar-circle avatar-cust">
                                                <?= strtoupper(substr($userName, 0, 1)) ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="msg-bubble-container">
                                        <div class="msg-header">
                                            <span class="msg-author-name">
                                                <?= $isAdmin ? 'Nexora Support Specialist' : View::e($userName) ?>
                                            </span>
                                            <?php if ($isAdmin): ?>
                                                <span class="verified-staff-badge">
                                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                                                    Official Staff
                                                </span>
                                            <?php endif; ?>
                                            <span class="msg-time"><?= date('M d, Y · h:i A', strtotime($msg['created_at'])) ?></span>
                                        </div>
                                        <div class="msg-body-content">
                                            <?= nl2br(View::e($msg['message'])) ?>
                                        </div>
                                        <?php if (!empty($msg['attachment_url'])): ?>
                                            <div class="msg-attachment-link">
                                                <a href="<?= url($msg['attachment_url']) ?>" target="_blank" rel="noopener noreferrer" class="attachment-chip">
                                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
                                                    <span>View Attached File</span>
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Ticket Reply Form -->
                <div class="account-card ticket-reply-card">
                    <?php if ($isClosed): ?>
                        <div class="ticket-closed-notice">
                            <div class="notice-icon">🔒</div>
                            <div class="notice-text">
                                <h4>This ticket has been marked as resolved/closed</h4>
                                <p>If you still need assistance with this matter or have a new issue, please open a new ticket.</p>
                            </div>
                            <a href="<?= url('/account/support') ?>" class="btn btn-primary btn-sm">Create New Ticket</a>
                        </div>
                    <?php else: ?>
                        <div class="reply-card-header">
                            <h3>Post a Reply</h3>
                            <span class="reply-hint">Our specialists are available 9:00 AM – 10:00 PM daily</span>
                        </div>

                        <form action="<?= url('/account/support/ticket/' . $ticket['id'] . '/reply') ?>" method="POST" enctype="multipart/form-data" class="ticket-reply-form">
                            <?= csrf_field() ?>

                            <div class="form-group">
                                <label for="reply-message" class="form-label">Your Message <span class="text-danger">*</span></label>
                                <textarea id="reply-message" name="message" class="form-control" rows="4" placeholder="Type your follow-up reply or question here in detail..." required></textarea>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Attach File or Screenshot (Optional)</label>
                                <input type="file" name="attachment" class="form-control" accept="image/*,.pdf,.doc,.docx">
                                <small class="form-hint">Accepted formats: JPG, PNG, WEBP, PDF (Max 5MB)</small>
                            </div>

                            <div class="reply-form-actions">
                                <button type="submit" class="btn btn-primary">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                                    <span>Send Reply</span>
                                </button>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>

            </main>
        </div>
    </div>
</div>
