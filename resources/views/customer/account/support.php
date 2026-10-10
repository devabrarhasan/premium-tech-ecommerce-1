<?php
    /**
     * Customer Support Center — Concierge Directory (Audio 6 Overhaul)
     * Dedicated direct customer care channels: Hotline, WhatsApp, Email, Experience Hubs, and Instant Guides.
     * 
     * @var object|array $user
     * @var int $wishlistCount
     * @var string $activeTab
     * @var array $breadcrumbs
     * @var string $pageTitle
     */
    use App\Core\View;

    $userName = is_array($user) ? ($user['name'] ?? 'Customer') : ($user->name ?? 'Customer');
    $userEmail = is_array($user) ? ($user['email'] ?? '') : ($user->email ?? '');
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

            <!-- Main Support Content Area -->
            <main class="account-main-content">

                <!-- Support Hero Banner -->
                <section class="support-hero-banner">
                    <div class="support-hero-text">
                        <span class="support-hero-subtitle">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            Dedicated Customer Care &amp; Support Desk
                        </span>
                        <h1 class="support-hero-heading">How can our team help you, <?= View::e($userName) ?>?</h1>
                        <p class="support-hero-desc">Connect directly with our dedicated technical support engineers and customer care concierge. We are here to assist with your orders, shipments, returns, and product questions.</p>
                    </div>
                    <div class="support-hero-cta">
                        <div class="support-status-badge">
                            <span class="pulse-dot"></span>
                            <span>Support Team Online</span>
                        </div>
                    </div>
                </section>

                <!-- Section: Direct Contact Channels (Audio 6) -->
                <div class="account-section-header" style="margin-bottom: 16px;">
                    <div class="section-title-wrap">
                        <h2 class="page-main-heading" style="font-size: 20px;">Direct Assistance Channels</h2>
                        <p class="section-subtitle">Reach out directly via phone, WhatsApp, email, or our live order tracking.</p>
                    </div>
                </div>

                <div class="support-channels-grid">
                    
                    <!-- Channel 1: Phone Hotline -->
                    <a href="tel:+8809612345678" class="support-channel-card">
                        <div>
                            <div class="support-channel-icon-wrap icon-blue-gradient">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            </div>
                            <h3 class="channel-title">Phone Hotline</h3>
                            <p class="channel-main-contact">+880 9612-345678</p>
                            <p class="channel-desc">Sat – Thu: 9:00 AM – 10:00 PM<br>Fri: 2:00 PM – 10:00 PM</p>
                        </div>
                        <div class="channel-action-row">
                            <span>Call Hotline Now</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
                        </div>
                    </a>

                    <!-- Channel 2: WhatsApp Live Concierge -->
                    <a href="https://wa.me/8801700112233" target="_blank" rel="noopener noreferrer" class="support-channel-card">
                        <div>
                            <div class="support-channel-icon-wrap icon-green-gradient">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                            </div>
                            <h3 class="channel-title">WhatsApp Concierge</h3>
                            <p class="channel-main-contact">+880 1700-112233</p>
                            <p class="channel-desc">Instant replies for product specs, stock inquiries, and live delivery updates.</p>
                        </div>
                        <div class="channel-action-row">
                            <span>Chat on WhatsApp</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
                        </div>
                    </a>

                    <!-- Channel 3: Official Support Email -->
                    <a href="mailto:support@techstore.com" class="support-channel-card">
                        <div>
                            <div class="support-channel-icon-wrap icon-purple-gradient">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            </div>
                            <h3 class="channel-title">Priority Email</h3>
                            <p class="channel-main-contact">support@techstore.com</p>
                            <p class="channel-desc">Official email inbox for billing questions, invoice queries, and customer support.</p>
                        </div>
                        <div class="channel-action-row">
                            <span>Send an Email</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
                        </div>
                    </a>

                    <!-- Channel 4: Live Order Tracking Self-Service -->
                    <a href="<?= url('/account/track-order') ?>" class="support-channel-card">
                        <div>
                            <div class="support-channel-icon-wrap icon-amber-gradient">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            </div>
                            <h3 class="channel-title">Live Tracking Portal</h3>
                            <p class="channel-main-contact">Real-Time Dispatch</p>
                            <p class="channel-desc">Track package courier status, estimated arrival date, and warehouse processing.</p>
                        </div>
                        <div class="channel-action-row">
                            <span>Track My Order</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
                        </div>
                    </a>

                </div>

                <!-- Section: Physical Service & Experience Hubs in Dhaka -->
                <div class="account-section-header" style="margin-top: 16px; margin-bottom: 16px;">
                    <div class="section-title-wrap">
                        <h2 class="page-main-heading" style="font-size: 20px;">Physical Experience &amp; Service Hubs</h2>
                        <p class="section-subtitle">Visit our official retail lounges and customer service centers in Dhaka.</p>
                    </div>
                </div>

                <div class="support-hubs-grid">
                    
                    <div class="support-hub-card">
                        <span class="hub-badge">Flagship Store</span>
                        <h3 class="hub-title">Banani Experience Center</h3>
                        <p class="hub-address">House 42, Road 11, Block D, Banani, Dhaka-1213 (Near Kemal Ataturk Avenue)</p>
                        <div class="hub-hours">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            <span>10:00 AM – 8:30 PM (Open 7 Days)</span>
                        </div>
                    </div>

                    <div class="support-hub-card">
                        <span class="hub-badge">Customer Hub</span>
                        <h3 class="hub-title">Dhanmondi Tech Lounge</h3>
                        <p class="hub-address">Level 4, Plaza AR, Road 14/A, Satmasjid Road, Dhanmondi, Dhaka-1209</p>
                        <div class="hub-hours">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            <span>10:00 AM – 8:00 PM (Closed Tuesdays)</span>
                        </div>
                    </div>

                    <div class="support-hub-card">
                        <span class="hub-badge">Corporate Desk</span>
                        <h3 class="hub-title">Motijheel Business Center</h3>
                        <p class="hub-address">Suite 702, City Centre, 90/1 Motijheel C/A, Dhaka-1000</p>
                        <div class="hub-hours">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            <span>9:30 AM – 6:00 PM (Sun – Thu)</span>
                        </div>
                    </div>

                </div>

                <!-- Section: Instant FAQ & Self-Service Guides -->
                <div class="support-faq-card">
                    <div class="settings-card-header" style="margin-bottom: 16px;">
                        <div class="settings-card-icon icon-blue">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                        </div>
                        <div>
                            <h3 class="settings-card-title">Instant Help &amp; Common Inquiries</h3>
                            <p class="settings-card-sub">Quick answers to frequently asked customer questions.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-q">
                            <span>How do I check the live dispatch status of my order?</span>
                        </div>
                        <p class="faq-a">
                            You can monitor real-time fulfillment milestones, courier assignment, and estimated delivery dates directly in our <a href="<?= url('/account/track-order') ?>">Live Order Tracker</a> or under <a href="<?= url('/account/orders') ?>">My Orders</a>.
                        </p>
                    </div>

                    <div class="faq-item">
                        <div class="faq-q">
                            <span>Can I cancel or edit my order after placement?</span>
                        </div>
                        <p class="faq-a">
                            Yes! As long as your order is in <em>Pending</em> or <em>Processing</em> state before courier handover, you can cancel it with one click directly from <a href="<?= url('/account/orders') ?>">My Orders</a>, or call our hotline for immediate delivery address updates.
                        </p>
                    </div>

                    <div class="faq-item">
                        <div class="faq-q">
                            <span>What is the return &amp; refund policy for tech products?</span>
                        </div>
                        <p class="faq-a">
                            We offer a 7-day hassle-free return guarantee on delivered hardware with genuine defects, missing accessories, or wrong items. You can submit and track return requests online via <a href="<?= url('/account/returns') ?>">Returns &amp; Refunds</a>.
                        </p>
                    </div>

                    <div class="faq-item">
                        <div class="faq-q">
                            <span>How are payments verified with bKash, Nagad, and Cards?</span>
                        </div>
                        <p class="faq-a">
                            Digital payments processed via our secure ZiniPay gateway are verified instantly and automatically attached to your invoice. If you encounter any payment timeout, our WhatsApp concierge will reconcile your transaction in real-time.
                        </p>
                    </div>

                </div>

            </main>
        </div>
    </div>
</div>
