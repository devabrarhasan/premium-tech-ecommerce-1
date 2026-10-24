<!-- Storefront Global Footer — Minimalist Light Edition (Matches Exact Design) -->
<?php
    $footerLogo     = function_exists('setting') ? setting('site_logo') : null;
    $storeName      = function_exists('setting') ? setting('store_name', config('app.name', 'Ubuyee')) : config('app.name', 'Ubuyee');
    $storeTagline   = function_exists('setting') && !empty(setting('store_tagline')) ? setting('store_tagline') : 'Premium Tech. Better Tomorrow.';
    $contactEmail    = function_exists('setting') && !empty(setting('store_email')) ? setting('store_email') : 'contact@abrarhasan.dev';
    $whatsappNumber  = function_exists('setting') && !empty(setting('whatsapp_number')) ? setting('whatsapp_number') : '+880 1700-000000';
    $whatsappEnabled = (function_exists('setting') ? setting('whatsapp_enabled', '1') : '1') === '1';

    // Official 5 Social Channels matching the screenshot
    $footerSocialChannels = [
        'facebook' => [
            'name'    => 'Facebook',
            'enabled' => (function_exists('setting') ? setting('facebook_enabled', '1') : '1') === '1',
            'url'     => function_exists('setting') && !empty(setting('facebook_url')) ? setting('facebook_url') : 'https://facebook.com/ubuyee',
            'svg'     => '<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>',
        ],
        'instagram' => [
            'name'    => 'Instagram',
            'enabled' => (function_exists('setting') ? setting('instagram_enabled', '1') : '1') === '1',
            'url'     => function_exists('setting') && !empty(setting('instagram_url')) ? setting('instagram_url') : 'https://instagram.com/ubuyee',
            'svg'     => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>',
        ],
        'x' => [
            'name'    => 'X (Twitter)',
            'enabled' => (function_exists('setting') ? setting('x_enabled', '1') : '1') === '1',
            'url'     => function_exists('setting') && !empty(setting('x_url')) ? setting('x_url') : 'https://x.com/ubuyee',
            'svg'     => '<svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>',
        ],
        'youtube' => [
            'name'    => 'YouTube',
            'enabled' => (function_exists('setting') ? setting('youtube_enabled', '1') : '1') === '1',
            'url'     => function_exists('setting') && !empty(setting('youtube_url')) ? setting('youtube_url') : 'https://youtube.com/@ubuyee',
            'svg'     => '<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>',
        ],
        'whatsapp' => [
            'name'    => 'WhatsApp',
            'enabled' => $whatsappEnabled,
            'url'     => function_exists('whatsapp') ? whatsapp()->getGeneralSupportUrl() : (!empty($whatsappNumber) ? 'https://wa.me/' . preg_replace('/[^0-9]/', '', $whatsappNumber) : ''),
            'svg'     => '<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>',
        ],
        'linkedin' => [
            'name'    => 'LinkedIn',
            'enabled' => (function_exists('setting') ? setting('linkedin_enabled', '1') : '1') === '1',
            'url'     => function_exists('setting') && !empty(setting('linkedin_url')) ? setting('linkedin_url') : 'https://linkedin.com/company/ubuyee',
            'svg'     => '<svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>',
        ],
        'tiktok' => [
            'name'    => 'TikTok',
            'enabled' => (function_exists('setting') ? setting('tiktok_enabled', '0') : '0') === '1',
            'url'     => function_exists('setting') && !empty(setting('tiktok_url')) ? setting('tiktok_url') : '',
            'svg'     => '<svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.97-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.24 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>',
        ],
    ];

    $activeSocials = array_filter($footerSocialChannels, function($item) {
        return $item['enabled'] && !empty($item['url']);
    });
?>

<footer class="ubuyee-storefront-footer" role="contentinfo">
    <div class="ubuyee-footer-container">
        
        <!-- Main 4-Column Section -->
        <div class="ubuyee-footer-grid">
            
            <!-- Column 1: Brand, Tagline & Social Icons -->
            <div class="ubuyee-footer-col ubuyee-footer-brand-col">
                <a href="<?= url('/') ?>" class="ubuyee-footer-logo-link" aria-label="<?= \App\Core\View::e($storeName) ?> Home">
                    <?php if (!empty($footerLogo)): ?>
                        <img src="<?= \App\Core\View::e(asset($footerLogo)) ?>?v=<?= time() ?>" alt="<?= \App\Core\View::e($storeName) ?>" class="ubuyee-footer-logo-img">
                    <?php else: ?>
                        <div class="ubuyee-footer-logo-fallback">
                            <span class="ubuyee-logo-u-badge">u</span>buyee
                        </div>
                    <?php endif; ?>
                </a>

                <p class="ubuyee-footer-tagline">
                    <?= \App\Core\View::e($storeTagline) ?>
                </p>

                <?php if (!empty($activeSocials)): ?>
                    <div class="ubuyee-footer-social-row footer-social-section" aria-label="Social Media Links">
                        <?php foreach ($activeSocials as $sKey => $sData): ?>
                            <a href="<?= \App\Core\View::e($sData['url']) ?>" 
                               target="_blank" 
                               rel="noopener noreferrer" 
                               class="ubuyee-footer-social-btn" 
                               title="<?= \App\Core\View::e($sData['name']) ?>"
                               aria-label="<?= \App\Core\View::e($sData['name']) ?>">
                                <?= $sData['svg'] ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Column 2: Quick Links -->
            <div class="ubuyee-footer-col">
                <h3 class="ubuyee-footer-title">Quick Links</h3>
                <ul class="ubuyee-footer-links-list">
                    <li><a href="<?= url('/') ?>">Home</a></li>
                    <li><a href="<?= url('/products') ?>">Shop</a></li>
                    <li><a href="<?= url('/categories') ?>">Categories</a></li>
                    <li><a href="<?= url('/about') ?>">About Us</a></li>
                    <li><a href="<?= url('/contact') ?>">Contact</a></li>
                </ul>
            </div>

            <!-- Column 3: Customer Care -->
            <div class="ubuyee-footer-col">
                <h3 class="ubuyee-footer-title">Customer Care</h3>
                <ul class="ubuyee-footer-links-list">
                    <li><a href="<?= url('/faq') ?>">FAQ</a></li>
                    <li><a href="<?= url('/shipping') ?>">Shipping Policy</a></li>
                    <li><a href="<?= url('/returns') ?>">Return &amp; Refund Policy</a></li>
                    <li><a href="<?= url('/track-order') ?>">Track Order</a></li>
                    <li><a href="<?= url('/terms') ?>">Terms &amp; Conditions</a></li>
                    <li><a href="<?= url('/privacy') ?>">Privacy Policy</a></li>
                </ul>
            </div>

            <!-- Column 4: Newsletter & Direct Contact (Email & WhatsApp - No Payment Badges) -->
            <div class="ubuyee-footer-col ubuyee-footer-news-col">
                <h3 class="ubuyee-footer-title">Subscribe to Our Newsletter</h3>
                <p class="ubuyee-footer-news-desc">
                    Get the latest updates on new products and exclusive offers.
                </p>

                <form action="<?= url('/newsletter') ?>" method="POST" class="ubuyee-newsletter-pill" id="ubuyeeNewsletterForm">
                    <?= csrf_field() ?>
                    <input 
                        type="email" 
                        name="email" 
                        required 
                        placeholder="Your email address" 
                        class="ubuyee-newsletter-input" 
                        aria-label="Your email address for newsletter"
                    >
                    <button type="submit" class="ubuyee-newsletter-btn" aria-label="Subscribe to newsletter">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </button>
                </form>

                <!-- Dynamic Contact Email & WhatsApp set from Admin Settings (Replacing payment icons) -->
                <div class="ubuyee-footer-contact-block" aria-label="Store Direct Contact">
                    <?php if (!empty($contactEmail)): ?>
                        <a href="mailto:<?= \App\Core\View::e($contactEmail) ?>" class="ubuyee-contact-item" title="Contact Email">
                            <span class="ubuyee-contact-icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                    <polyline points="22,6 12,13 2,6"/>
                                </svg>
                            </span>
                            <span class="ubuyee-contact-text"><?= \App\Core\View::e($contactEmail) ?></span>
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($whatsappNumber) && $whatsappEnabled): ?>
                        <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $whatsappNumber) ?>" target="_blank" rel="noopener noreferrer" class="ubuyee-contact-item" title="WhatsApp Concierge Chat" id="footer-whatsapp-chat">
                            <span class="ubuyee-contact-icon ubuyee-whatsapp-icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                                </svg>
                            </span>
                            <span class="ubuyee-contact-text"><?= \App\Core\View::e($whatsappNumber) ?></span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

        </div>

        <!-- Bottom Bar: Copyright, Legal Links & Back to Top Button -->
        <div class="ubuyee-footer-bottom">
            <div class="ubuyee-footer-copy">
                &copy; <?= date('Y') ?> <?= \App\Core\View::e($storeName) ?>. All rights reserved.
            </div>

            <div class="ubuyee-footer-bottom-links">
                <a href="<?= url('/privacy') ?>">Privacy Policy</a>
                <a href="<?= url('/terms') ?>">Terms of Service</a>
                <a href="<?= url('/contact') ?>">Contact</a>
            </div>

            <!-- Scroll to top button (Matches orange circular button from screenshot) -->
            <button type="button" class="ubuyee-back-to-top" id="ubuyeeBackToTop" aria-label="Back to top" title="Scroll to top">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 19V5M5 12l7-7 7 7"/>
                </svg>
            </button>
        </div>

    </div>
</footer>

<style>
/* ─────────────────────────────────────────────────────────────
   Ubuyee Clean Minimalist Storefront Footer Styles
   ───────────────────────────────────────────────────────────── */
.ubuyee-storefront-footer {
    position: relative;
    background: #FFFFFF !important;
    border-top: 1px solid #E2E8F0;
    color: #64748B;
    margin-top: auto;
    font-family: inherit;
    width: 100%;
    box-sizing: border-box;
}

.ubuyee-footer-container {
    max-width: 1280px;
    margin: 0 auto;
    padding: 72px 28px 36px;
    box-sizing: border-box;
    position: relative;
}

/* 4-Column Grid */
.ubuyee-footer-grid {
    display: grid;
    grid-template-columns: 1.35fr 1fr 1.15fr 1.5fr;
    gap: 48px;
    padding-bottom: 56px;
    border-bottom: 1px solid #F1F5F9;
}

/* Column 1: Brand & Social */
.ubuyee-footer-brand-col {
    display: flex;
    flex-direction: column;
}

.ubuyee-footer-logo-link {
    display: inline-flex;
    align-items: center;
    text-decoration: none;
    margin-bottom: 16px;
}

.ubuyee-footer-logo-img {
    height: 38px;
    max-height: 44px;
    width: auto;
    max-width: 200px;
    object-fit: contain;
    display: block;
}

.ubuyee-footer-logo-fallback {
    font-size: 26px;
    font-weight: 800;
    color: #0F172A;
    letter-spacing: -0.03em;
    display: inline-flex;
    align-items: center;
    gap: 2px;
}

.ubuyee-logo-u-badge {
    color: #FF6B00;
}

.ubuyee-footer-tagline {
    font-size: 13.5px;
    line-height: 1.6;
    color: #64748B;
    margin: 0 0 22px 0;
    max-width: 290px;
}

.ubuyee-footer-social-row {
    display: flex;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
}

.ubuyee-footer-social-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #1E293B;
    transition: color 0.2s ease, transform 0.2s ease;
    text-decoration: none;
    line-height: 1;
}

.ubuyee-footer-social-btn:hover {
    color: #FF6B00;
    transform: translateY(-2px);
}

/* Columns 2 & 3: Titles & Lists */
.ubuyee-footer-title {
    font-size: 15px;
    font-weight: 700;
    color: #0F172A;
    letter-spacing: -0.01em;
    margin: 0 0 20px 0;
}

.ubuyee-footer-links-list {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
    flex-direction: column;
    gap: 11px;
}

.ubuyee-footer-links-list li a {
    color: #64748B;
    font-size: 13.5px;
    line-height: 1.4;
    text-decoration: none;
    transition: color 0.18s ease, transform 0.18s ease;
    display: inline-block;
}

.ubuyee-footer-links-list li a:hover {
    color: #FF6B00;
    transform: translateX(2px);
}

/* Column 4: Newsletter & Contact Details */
.ubuyee-footer-news-desc {
    font-size: 13.5px;
    color: #64748B;
    line-height: 1.5;
    margin: 0 0 18px 0;
    max-width: 360px;
}

.ubuyee-newsletter-pill {
    background: #FFFFFF;
    border: 1.5px solid #E2E8F0;
    border-radius: 9999px;
    display: flex;
    align-items: center;
    padding: 4px 5px 4px 18px;
    max-width: 380px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
    margin-bottom: 22px;
}

.ubuyee-newsletter-pill:focus-within {
    border-color: #FF6B00;
    box-shadow: 0 0 0 3px rgba(255, 107, 0, 0.12);
}

.ubuyee-newsletter-input {
    border: none;
    background: transparent;
    outline: none;
    font-size: 13.5px;
    color: #0F172A;
    flex: 1;
    min-width: 0;
    padding: 7px 0;
    font-family: inherit;
}

.ubuyee-newsletter-input::placeholder {
    color: #94A3B8;
}

.ubuyee-newsletter-btn {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: #FF6B00;
    color: #FFFFFF;
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    flex-shrink: 0;
    transition: background 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
    box-shadow: 0 2px 8px rgba(255, 107, 0, 0.35);
}

.ubuyee-newsletter-btn:hover {
    background: #E05D00;
    transform: scale(1.05);
    box-shadow: 0 4px 12px rgba(255, 107, 0, 0.45);
}

/* Contact Details replacing payment badges */
.ubuyee-footer-contact-block {
    display: flex;
    flex-direction: column;
    gap: 9px;
}

.ubuyee-contact-item {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    color: #475569;
    text-decoration: none;
    font-size: 13.5px;
    font-weight: 500;
    transition: color 0.18s ease, transform 0.18s ease;
    width: fit-content;
}

.ubuyee-contact-item:hover {
    color: #FF6B00;
    transform: translateX(2px);
}

.ubuyee-contact-icon {
    width: 28px;
    height: 28px;
    border-radius: 7px;
    background: #F1F5F9;
    color: #334155;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: background 0.2s ease, color 0.2s ease;
}

.ubuyee-contact-item:hover .ubuyee-contact-icon {
    background: rgba(255, 107, 0, 0.1);
    color: #FF6B00;
}

.ubuyee-whatsapp-icon {
    color: #16A34A;
}

.ubuyee-contact-item:hover .ubuyee-whatsapp-icon {
    background: rgba(22, 163, 74, 0.1);
    color: #16A34A;
}

/* Bottom Bar */
.ubuyee-footer-bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 32px;
    flex-wrap: wrap;
    gap: 20px;
}

.ubuyee-footer-copy {
    font-size: 13px;
    color: #64748B;
    font-weight: 400;
}

.ubuyee-footer-bottom-links {
    display: flex;
    align-items: center;
    gap: 32px;
    flex-wrap: wrap;
}

.ubuyee-footer-bottom-links a {
    font-size: 13px;
    color: #64748B;
    text-decoration: none;
    transition: color 0.18s ease;
}

.ubuyee-footer-bottom-links a:hover {
    color: #FF6B00;
}

/* Circular Orange Back to Top Button */
.ubuyee-back-to-top {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: #FF6B00;
    color: #FFFFFF;
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 4px 14px rgba(255, 107, 0, 0.35);
    transition: background 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
    flex-shrink: 0;
}

.ubuyee-back-to-top:hover {
    background: #E05D00;
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(255, 107, 0, 0.45);
}

.ubuyee-back-to-top:active {
    transform: translateY(-1px);
}

/* Responsive Breakpoints */
@media (max-width: 1024px) {
    .ubuyee-footer-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 40px;
    }
}

@media (max-width: 768px) {
    .ubuyee-footer-container {
        padding: 48px 20px calc(62px + env(safe-area-inset-bottom, 0px) + 24px);
    }
}

@media (max-width: 640px) {
    .ubuyee-footer-container {
        padding: 44px 16px calc(62px + env(safe-area-inset-bottom, 0px) + 24px);
    }
    .ubuyee-footer-grid {
        grid-template-columns: 1fr;
        gap: 32px;
        padding-bottom: 32px;
    }
    .ubuyee-footer-bottom {
        flex-direction: column;
        align-items: flex-start;
        gap: 18px;
    }
    .ubuyee-footer-bottom-links {
        display: flex;
        flex-wrap: wrap;
        gap: 14px 20px;
    }
    .ubuyee-back-to-top {
        align-self: flex-end;
    }
}
@media (max-width: 480px) {
    .ubuyee-footer-container {
        padding: 38px 14px calc(62px + env(safe-area-inset-bottom, 0px) + 20px);
    }
    .ubuyee-footer-bottom-links {
        gap: 10px 16px;
        font-size: 13px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var btt = document.getElementById('ubuyeeBackToTop');
    if (btt) {
        btt.addEventListener('click', function(e) {
            e.preventDefault();
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }
});
</script>
