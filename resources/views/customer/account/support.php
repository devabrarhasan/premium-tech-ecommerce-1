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
                <section class="support-hero-banner" style="border-top: 3.5px solid #EA580C; box-shadow: 0 10px 30px -5px rgba(234, 88, 12, 0.15);">
                    <div class="support-hero-text">
                        <span class="support-hero-subtitle" style="color: #FB923C;">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            Dedicated Customer Care &amp; Support Desk
                        </span>
                        <h1 class="support-hero-heading">How can our team help you, <?= View::e($userName) ?>?</h1>
                        <p class="support-hero-desc">Connect directly with our dedicated technical support engineers and customer care concierge. We are here to assist with your orders, shipments, returns, and product questions.</p>
                    </div>
                    <div class="support-hero-cta">
                        <div class="support-status-badge" style="background: rgba(234, 88, 12, 0.15); border: 1px solid rgba(234, 88, 12, 0.35); color: #FB923C;">
                            <span class="pulse-dot" style="background: #EA580C; box-shadow: 0 0 0 4px rgba(234, 88, 12, 0.25);"></span>
                            <span>Support Team Online</span>
                        </div>
                    </div>
                </section>

                <!-- Section: Direct Contact Channels (Audio 6) -->
                <div class="account-section-header" style="margin-bottom: 16px;">
                    <div class="section-title-wrap">
                        <h2 class="page-main-heading" style="font-size: 20px;">Direct Assistance Channels</h2>
                        <p class="section-subtitle">Reach out directly via phone, WhatsApp, or official email.</p>
                    </div>
                </div>

                <div class="support-channels-grid">
                    
                    <?php
                        $dynPhone = function_exists('setting') ? setting('store_phone', '+880 1711-223344') : '+880 1711-223344';
                        $dynEmail = function_exists('setting') ? setting('store_email', 'contact@abrarhasan.dev') : 'contact@abrarhasan.dev';
                    ?>
                    <!-- Channel 1: Phone Hotline -->
                    <a href="tel:<?= preg_replace('/[^0-9+]/', '', $dynPhone) ?>" class="support-channel-card" style="border-top: 3.5px solid #EA580C;">
                        <div>
                            <div class="support-channel-icon-wrap icon-orange-gradient icon-blue-gradient">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            </div>
                            <h3 class="channel-title">Phone Hotline</h3>
                            <p class="channel-main-contact"><?= View::e($dynPhone) ?></p>
                            <p class="channel-desc">Sat – Thu: 9:00 AM – 10:00 PM<br>Fri: 2:00 PM – 10:00 PM</p>
                        </div>
                        <div class="channel-action-row">
                            <span>Call Hotline Now</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
                        </div>
                    </a>

                    <!-- Channel 2: WhatsApp Live Concierge -->
                    <a href="https://wa.me/8801700112233" target="_blank" rel="noopener noreferrer" class="support-channel-card" style="border-top: 3.5px solid #10B981;">
                        <div>
                            <div class="support-channel-icon-wrap icon-green-gradient">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                            </div>
                            <h3 class="channel-title">WhatsApp Concierge</h3>
                            <p class="channel-main-contact" style="color: #059669;">+880 1700-112233</p>
                            <p class="channel-desc">Instant replies for product specs, stock inquiries, and live delivery updates.</p>
                        </div>
                        <div class="channel-action-row" style="color: #059669;">
                            <span>Chat on WhatsApp</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
                        </div>
                    </a>

                    <!-- Channel 3: Official Support Email -->
                    <a href="mailto:<?= View::e($dynEmail) ?>" class="support-channel-card" style="border-top: 3.5px solid #EA580C;">
                        <div>
                            <div class="support-channel-icon-wrap icon-orange-gradient icon-blue-gradient">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            </div>
                            <h3 class="channel-title">Priority Email</h3>
                            <p class="channel-main-contact"><?= View::e($dynEmail) ?></p>
                            <p class="channel-desc">Official email inbox for billing questions, invoice queries, and customer support.</p>
                        </div>
                        <div class="channel-action-row">
                            <span>Send an Email</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
                        </div>
                    </a>

                </div>

                <?php if (!empty($liveStores)): ?>
                    <!-- Section: Offline Store Addresses (Visible only if stores are added by Admin) -->
                    <div class="account-section-header" style="margin-top: 32px; margin-bottom: 20px;">
                        <div class="section-title-wrap">
                            <h2 class="page-main-heading" style="font-size: 20px;">Offline Store Addresses</h2>
                            <p class="section-subtitle">Visit our official retail outlets, experience hubs, and service centers in person.</p>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 22px; margin-bottom: 32px;">
                        <?php foreach ($liveStores as $store): ?>
                            <?php
                                $sName = is_array($store) ? ($store['name'] ?? 'Store Outlet') : ($store->name ?? 'Store Outlet');
                                $sAddress = is_array($store) ? ($store['address'] ?? '') : ($store->address ?? '');
                                $sContact = is_array($store) ? ($store['phone'] ?? ($store['contact'] ?? '')) : ($store->phone ?? ($store->contact ?? ''));
                                $sHours = is_array($store) ? ($store['operating_hours'] ?? ($store['hours'] ?? '')) : ($store->operating_hours ?? ($store->hours ?? ''));
                            ?>
                            <div
                                class="store-card"
                                style="background: #FFFFFF; border: 1px solid #E2E8F0; border-top: 3.5px solid #EA580C; border-radius: 14px; padding: 22px; display: flex; flex-direction: column; justify-content: space-between; box-shadow: 0 1px 3px rgba(15,23,42,0.04); transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;"
                                onmouseover="this.style.transform='translateY(-3px)'; this.style.borderColor='#FED7AA'; this.style.boxShadow='0 10px 24px -4px rgba(234,88,12,0.12)';"
                                onmouseout="this.style.transform='none'; this.style.borderColor='#E2E8F0'; this.style.boxShadow='0 1px 3px rgba(15,23,42,0.04)';"
                            >
                                <div>
                                    <!-- Store Name -->
                                    <div style="margin-bottom: 16px;">
                                        <h3 style="font-size: 17px; font-weight: 700; color: #0F172A; margin: 0; line-height: 1.4;">
                                            <?= View::e($sName) ?>
                                        </h3>
                                    </div>

                                    <!-- Card Fields (Address, Contact, Hours) -->
                                    <div style="display: flex; flex-direction: column; gap: 12px;">
                                        
                                        <!-- Address -->
                                        <div style="display: flex; align-items: flex-start; gap: 10px;">
                                            <div style="width: 28px; height: 28px; border-radius: 6px; background: #FFF7ED; color: #EA580C; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 1px;">
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                                    <circle cx="12" cy="10" r="3"/>
                                                </svg>
                                            </div>
                                            <div style="font-size: 13.5px; color: #334155; line-height: 1.5; word-break: break-word;">
                                                <?= nl2br(View::e($sAddress)) ?>
                                            </div>
                                        </div>

                                        <!-- Contact -->
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <div style="width: 28px; height: 28px; border-radius: 6px; background: #ECFDF5; color: #059669; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                                                </svg>
                                            </div>
                                            <div style="font-size: 13.5px; color: #334155; font-weight: 500;">
                                                <?php if (!empty($sContact)): ?>
                                                    <a href="tel:<?= preg_replace('/[^0-9+]/', '', $sContact) ?>" style="color: #EA580C; text-decoration: none; font-weight: 600;">
                                                        <?= View::e($sContact) ?>
                                                    </a>
                                                <?php else: ?>
                                                    <span style="color: #94A3B8; font-style: italic;">No contact phone provided</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>

                                        <!-- Hours -->
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <div style="width: 28px; height: 28px; border-radius: 6px; background: #FFFBEB; color: #D97706; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <circle cx="12" cy="12" r="10"/>
                                                    <polyline points="12 6 12 12 16 14"/>
                                                </svg>
                                            </div>
                                            <div style="font-size: 13.5px; color: #334155;">
                                                <?php if (!empty($sHours)): ?>
                                                    <span><?= View::e($sHours) ?></span>
                                                <?php else: ?>
                                                    <span style="color: #94A3B8; font-style: italic;">Operating hours not set</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>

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
