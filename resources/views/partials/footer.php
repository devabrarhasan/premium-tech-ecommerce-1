<!-- Storefront Global Footer (PRD Section 29 & 30) - Premium Minimalist Edition -->
<footer class="storefront-footer-premium">
    <div class="footer-ambient-glow"></div>
    <div class="container">
        <!-- Main 4-Column Grid -->
        <div class="footer-grid-wrapper">
            
            <!-- Column 1: Brand & Philosophy -->
            <div class="footer-col-brand">
                <?php
                    $footerLogo = function_exists('setting') ? setting('site_logo') : null;
                    $storeName = function_exists('setting') ? setting('store_name', config('app.name', 'ubuyee')) : config('app.name', 'ubuyee');
                    $storeTagline = function_exists('setting') ? setting('store_tagline') : null;
                    if (empty($storeTagline)) {
                        $storeTagline = 'Curated flagship technology engineered for power users, developers, and creative visionaries. Every unit factory-sealed with official distributor warranty.';
                    }
                ?>
                <a href="<?= url('/') ?>" class="footer-brand-link" aria-label="<?= \App\Core\View::e($storeName) ?>">
                    <?php if (!empty($footerLogo)): ?>
                        <img src="<?= \App\Core\View::e(asset($footerLogo)) ?>?v=<?= time() ?>" alt="<?= \App\Core\View::e($storeName) ?>" class="footer-brand-img" style="height: 54px; max-height: 60px; width: auto; max-width: 250px; object-fit: contain; display: block;">
                    <?php else: ?>
                        <span class="footer-brand-text">
                            <?= \App\Core\View::e($storeName) ?><span>.</span>
                        </span>
                    <?php endif; ?>
                </a>
                <p class="footer-philosophy">
                    <?= \App\Core\View::e($storeTagline) ?>
                </p>
                <div class="footer-status-pills">
                    <div class="footer-live-status">
                        <span class="footer-pulsing-dot"></span>
                        <span><?= \App\Core\View::e(function_exists('setting') ? setting('store_address', 'Gulshan-2, Dhaka, Bangladesh') : 'Gulshan-2, Dhaka, Bangladesh') ?></span>
                    </div>
                    <div class="footer-trust-tags">
                        <span class="footer-pill-tag tag-auth">✓ Authorized Retailer</span>
                        <span class="footer-pill-tag tag-escrow">🛡️ ZiniPay Secure</span>
                    </div>
                </div>

                <!-- Official Social Media Channels (Managed via Admin Settings) -->
                <?php
                    $footerSocialPlatforms = [
                        'facebook' => [
                            'name'    => 'Facebook',
                            'enabled' => (function_exists('setting') ? setting('facebook_enabled', '1') : '1') === '1',
                            'url'     => function_exists('setting') ? setting('facebook_url', '') : '',
                            'svg'     => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="12" fill="#1877F2"/><path fill="#FFFFFF" d="M16.671 15.469l.532-3.47h-3.328v-2.25c0-.949.465-1.874 1.956-1.874h1.543V4.922s-1.374-.235-2.686-.235c-2.741 0-4.533 1.662-4.533 4.669v2.569H7.078v3.47h3.047v8.385h3.75v-8.385h2.796z"/></svg>',
                        ],
                        'whatsapp' => [
                            'name'    => 'WhatsApp',
                            'enabled' => (function_exists('setting') ? setting('whatsapp_enabled', '1') : '1') === '1',
                            'url'     => function_exists('whatsapp') ? whatsapp()->getGeneralSupportUrl() : (function_exists('setting') && setting('whatsapp_number') ? 'https://wa.me/' . preg_replace('/[^0-9]/', '', setting('whatsapp_number')) : ''),
                            'svg'     => '<svg width="18" height="18" viewBox="0 0 24 24" fill="#25D366"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>',
                        ],
                        'youtube' => [
                            'name'    => 'YouTube',
                            'enabled' => (function_exists('setting') ? setting('youtube_enabled', '1') : '1') === '1',
                            'url'     => function_exists('setting') ? setting('youtube_url', '') : '',
                            'svg'     => '<svg width="18" height="18" viewBox="0 0 24 24"><path fill="#FF0000" d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814z"/><polygon fill="#FFFFFF" points="9.545,15.568 9.545,8.432 15.818,12"/></svg>',
                        ],
                        'instagram' => [
                            'name'    => 'Instagram',
                            'enabled' => (function_exists('setting') ? setting('instagram_enabled', '1') : '1') === '1',
                            'url'     => function_exists('setting') ? setting('instagram_url', '') : '',
                            'svg'     => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none"><defs><radialGradient id="igFootGrad" cx="30%" cy="107%" r="150%"><stop offset="0%" stop-color="#fdf497"/><stop offset="5%" stop-color="#fdf497"/><stop offset="45%" stop-color="#fd5949"/><stop offset="60%" stop-color="#d6249f"/><stop offset="90%" stop-color="#285AEB"/></radialGradient></defs><rect width="24" height="24" rx="6" fill="url(#igFootGrad)"/><path fill="#ffffff" d="M12 5.838c2.007 0 2.245.008 3.037.044.734.034 1.132.156 1.397.26.35.137.6.3.864.564.264.264.427.514.564.864.104.265.226.663.26 1.397.036.792.044 1.03.044 3.037 0 2.007-.008 2.245-.044 3.037-.034.734-.156 1.132-.26 1.397a2.388 2.388 0 0 1-.564.864c-.264.264-.514.427-.864.564-.265.104-.663.226-1.397.26-.792.036-1.03.044-3.037.044-2.007 0-2.245-.008-3.037-.044-.734-.034-1.132-.156-1.397-.26a2.388 2.388 0 0 1-.864-.564 2.388 2.388 0 0 1-.564-.864c-.104-.265-.226-.663-.26-1.397-.036-.792-.044-1.03-.044-3.037 0-2.007.008-2.245.044-3.037.034-.734.156-1.132.26-1.397.137-.35.3-.6.564-.864.264-.264.514-.427.864-.564.265-.104.663-.226 1.397-.26.792-.036 1.03-.044 3.037-.044M12 4.341c-2.041 0-2.296.009-3.098.045-.8.037-1.35.163-1.83.35a3.888 3.888 0 0 0-1.405.915 3.888 3.888 0 0 0-.915 1.405c-.187.48-.313 1.03-.35 1.83-.036.802-.045 1.057-.045 3.098 0 2.041.009 2.296.045 3.098.037.8.163 1.35.35 1.83.18.47.41.87.915 1.405.535.505.935.735 1.405.915.48.187 1.03.313 1.83.35.802.036 1.057.045 3.098.045 2.041 0 2.296-.009 3.098-.045.8-.037 1.35-.163 1.83-.35a3.888 3.888 0 0 0 1.405-.915 3.888 3.888 0 0 0 .915-1.405c.187-.48.313-1.03.35-1.83.036-.802.045-1.057.045-3.098 0-2.041-.009-2.296-.045-3.098-.037-.8-.163-1.35-.35-1.83a3.888 3.888 0 0 0-.915-1.405 3.888 3.888 0 0 0-1.405-.915c-.48-.187-1.03-.313-1.83-.35-.802-.036-1.057-.045-3.098-.045zm0 3.727a3.932 3.932 0 1 0 0 7.864 3.932 3.932 0 0 0 0-7.864zm0 6.368a2.436 2.436 0 1 1 0-4.872 2.436 2.436 0 0 1 0 4.872zm4.088-6.98a.919.919 0 1 0 0 1.838.919.919 0 0 0 0-1.838z"/></svg>',
                        ],
                        'tiktok' => [
                            'name'    => 'TikTok',
                            'enabled' => (function_exists('setting') ? setting('tiktok_enabled', '0') : '0') === '1',
                            'url'     => function_exists('setting') ? setting('tiktok_url', '') : '',
                            'svg'     => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path fill="#25F4EE" d="M16.5 7.82a4.49 4.49 0 0 1-2.92-1.3 4.54 4.54 0 0 1-1.08-2.52h-2.18v9.98a2.6 2.6 0 0 1-2.6 2.6 2.6 2.6 0 0 1 2.6-2.6c.3 0 .58.05.84.14V9.24a4.85 4.85 0 0 0-.84-.07 4.86 4.86 0 0 0-4.86 4.86 4.86 4.86 0 0 0 4.86 4.86 4.86 4.86 0 0 0 4.86-4.86V9.45c1.1.78 2.45 1.25 3.92 1.3V8.57c-.6-.04-1.22-.29-1.84-.75z"/><path fill="#FE2C55" d="M17.5 7.82a4.49 4.49 0 0 1-2.92-1.3 4.54 4.54 0 0 1-1.08-2.52h-1.18v.98a4.54 4.54 0 0 0 1.08 2.52 4.49 4.49 0 0 0 2.92 1.3v2.18c-1.47-.05-2.82-.52-3.92-1.3v4.58a4.86 4.86 0 0 1-4.86 4.86c-.98 0-1.9-.3-2.66-.8a4.85 4.85 0 0 0 3.66 1.8 4.86 4.86 0 0 0 4.86-4.86V9.45c1.1.78 2.45 1.25 3.92 1.3V7.82z"/><path fill="#FFFFFF" d="M16.5 7.82a4.49 4.49 0 0 1-2.92-1.3 4.54 4.54 0 0 1-1.08-2.52h-2.18v9.98a2.6 2.6 0 0 1-2.6 2.6 2.6 2.6 0 0 1 2.6-2.6c.3 0 .58.05.84.14V9.24a4.85 4.85 0 0 0-.84-.07 4.86 4.86 0 0 0 4.86 4.86 4.86 4.86 0 0 0 4.86-4.86V9.45c1.1.78 2.45 1.25 3.92 1.3V8.57c-.6-.04-1.22-.29-1.84-.75z"/></svg>',
                        ],
                        'x' => [
                            'name'    => 'X (Twitter)',
                            'enabled' => (function_exists('setting') ? setting('x_enabled', '1') : '1') === '1',
                            'url'     => function_exists('setting') ? setting('x_url', '') : '',
                            'svg'     => '<svg width="15" height="15" viewBox="0 0 24 24" fill="#FFFFFF"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>',
                        ],
                    ];

                    $activeFooterSocials = array_filter($footerSocialPlatforms, function($channel) {
                        return $channel['enabled'] && !empty(trim((string)$channel['url']));
                    });
                ?>
                <?php if (!empty($activeFooterSocials)): ?>
                    <div class="footer-social-section">
                        <span class="footer-social-heading">Connect With Us</span>
                        <div class="footer-social-links-grid">
                            <?php foreach ($activeFooterSocials as $sKey => $sData): ?>
                                <a href="<?= \App\Core\View::e($sData['url']) ?>"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="footer-social-btn footer-social-btn-<?= \App\Core\View::e($sKey) ?>"
                                   title="<?= \App\Core\View::e($sData['name']) ?>"
                                   aria-label="<?= \App\Core\View::e($sData['name']) ?>">
                                    <?= $sData['svg'] ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Column 2: Tech Categories -->
            <div class="footer-col">
                <h4 class="footer-col-title">Flagship Catalog</h4>
                <ul class="footer-links-list">
                    <li><a href="<?= url('/products?category=laptop') ?>" class="footer-nav-link">Pro Laptops &amp; MacBooks</a></li>
                    <li><a href="<?= url('/products?category=mobile') ?>" class="footer-nav-link">Flagship Smartphones</a></li>
                    <li><a href="<?= url('/products?category=ear-buds') ?>" class="footer-nav-link">Studio Audio &amp; Acoustics</a></li>
                    <li><a href="<?= url('/products') ?>" class="footer-nav-link">Flagship Hardware</a></li>
                    <li><a href="<?= url('/compare') ?>" class="footer-nav-link">⚖️ Compare Hardware</a></li>
                </ul>
            </div>

            <!-- Column 3: Customer Care & Policies -->
            <div class="footer-col">
                <h4 class="footer-col-title">Customer Care</h4>
                <ul class="footer-links-list">
                    <li><a href="<?= url('/tracking') ?>" class="footer-nav-link">Track Order Status</a></li>
                    <li><a href="<?= url('/warranty') ?>" class="footer-nav-link">Official Warranty Policy</a></li>
                    <li><a href="<?= url('/shipping') ?>" class="footer-nav-link">Express Courier Delivery</a></li>
                    <li><a href="<?= url('/returns') ?>" class="footer-nav-link">7-Day Replacement Policy</a></li>
                    <li><a href="<?= url('/support') ?>" class="footer-nav-link">24/7 Dedicated Support</a></li>
                </ul>
            </div>

            <!-- Column 4: Newsletter & Direct Hotline -->
            <div class="footer-col">
                <h4 class="footer-col-title">Stay Updated</h4>
                <p class="footer-col-subtitle">
                    Receive direct drop alerts for new hardware arrivals, flash allocations, and restocks.
                </p>
                <form action="<?= url('/newsletter') ?>" method="POST" class="footer-mini-form">
                    <?= csrf_field() ?>
                    <input 
                        type="email" 
                        name="email" 
                        required 
                        placeholder="Enter your email..." 
                        class="footer-mini-input"
                        aria-label="Email for newsletter"
                    >
                    <button type="submit" class="footer-mini-btn">
                        Join
                    </button>
                </form>

                <div class="footer-hotline-wrap">
                    <div class="footer-hotline-text">
                        Direct Line: <strong class="footer-hotline-num"><?= \App\Core\View::e(function_exists('setting') ? setting('store_phone', whatsapp()->getFormattedNumber()) : whatsapp()->getFormattedNumber()) ?></strong>
                    </div>
                    <?php if (whatsapp()->isEnabled()): ?>
                        <div>
                            <a href="<?= \App\Core\View::e(whatsapp()->getGeneralSupportUrl()) ?>" target="_blank" rel="noopener noreferrer" id="footer-whatsapp-chat" class="footer-whatsapp-pill" aria-label="Chat on WhatsApp">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
                                </svg>
                                <span>WhatsApp Concierge Chat</span>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>

        <!-- Bottom Bar: Minimalist Copyright & Payments -->
        <div class="footer-bottom-bar">
            <div class="footer-copyright-wrap">
                <span>&copy; <?= date('Y') ?> <?= \App\Core\View::e(function_exists('setting') ? setting('store_name', config('app.name', 'ubuyee')) : config('app.name', 'ubuyee')) ?>. All Rights Reserved.</span>
                <span class="footer-divider-dot">•</span>
                <span class="footer-motto">Official Hardware Distribution</span>
            </div>
            
            <div class="footer-payments-wrap">
                <span class="footer-sec-label">Secured by:</span>
                <div class="footer-badges-cluster">
                    <span class="footer-pay-badge">ZiniPay</span>
                    <span class="footer-pay-badge">bKash</span>
                    <span class="footer-pay-badge">Nagad</span>
                    <span class="footer-pay-badge">Rocket</span>
                    <span class="footer-pay-badge">Visa / MC</span>
                </div>
            </div>
        </div>
    </div>
</footer>

<style>
.storefront-footer-premium {
    position: relative;
    background: #0A0D14;
    border-top: 1px solid rgba(255, 255, 255, 0.07);
    color: #94A3B8;
    padding-top: 68px;
    margin-top: auto;
    overflow: hidden;
    font-family: inherit;
}
.footer-ambient-glow {
    position: absolute;
    top: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 600px;
    height: 1px;
    background: radial-gradient(circle, rgba(59, 130, 246, 0.5) 0%, rgba(37, 99, 235, 0.2) 40%, transparent 80%);
    box-shadow: 0 0 35px 8px rgba(59, 130, 246, 0.15);
    pointer-events: none;
}
.footer-grid-wrapper {
    display: grid;
    grid-template-columns: 1.4fr 1fr 1fr 1.2fr;
    gap: 48px;
    padding-bottom: 52px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.06);
}
.footer-brand-link {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
    margin-bottom: 14px;
}
.footer-brand-icon {
    width: 32px;
    height: 32px;
    border-radius: 9px;
    background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
    border: 1px solid rgba(255, 255, 255, 0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 14px rgba(37, 99, 235, 0.4);
}
.footer-brand-icon span {
    color: #FFFFFF;
    font-weight: 900;
    font-size: 16px;
    line-height: 1;
}
.footer-brand-text {
    font-size: 20px;
    font-weight: 800;
    color: #FFFFFF;
    letter-spacing: -0.03em;
    font-family: var(--font-display, inherit);
}
.footer-brand-text span {
    color: #3B82F6;
}
.footer-philosophy {
    font-size: 13.5px;
    line-height: 1.65;
    color: #94A3B8;
    margin-bottom: 18px;
    max-width: 340px;
}
.footer-status-pills {
    display: flex;
    flex-direction: column;
    gap: 10px;
}
.footer-live-status {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
    font-weight: 600;
    color: #E2E8F0;
}
.footer-pulsing-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #10B981;
    box-shadow: 0 0 10px #10B981;
    animation: footerPulse 2s infinite ease-in-out;
}
@keyframes footerPulse {
    0% { transform: scale(0.95); opacity: 0.8; }
    50% { transform: scale(1.25); opacity: 1; }
    100% { transform: scale(0.95); opacity: 0.8; }
}
.footer-trust-tags {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}
.footer-pill-tag {
    font-size: 11px;
    font-weight: 600;
    padding: 3px 9px;
    border-radius: 6px;
    backdrop-filter: blur(4px);
}
.tag-auth {
    background: rgba(16, 185, 129, 0.08);
    color: #34D399;
    border: 1px solid rgba(16, 185, 129, 0.2);
}
.tag-escrow {
    background: rgba(59, 130, 246, 0.08);
    color: #93C5FD;
    border: 1px solid rgba(59, 130, 246, 0.2);
}
.footer-social-section {
    margin-top: 22px;
}
.footer-social-heading {
    display: block;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #64748B;
    margin-bottom: 11px;
}
.footer-social-links-grid {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
.footer-social-btn {
    width: 36px;
    height: 36px;
    border-radius: 9px;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    text-decoration: none;
    color: #FFFFFF;
    flex-shrink: 0;
}
.footer-social-btn:hover {
    background: rgba(255, 255, 255, 0.12);
    border-color: rgba(255, 255, 255, 0.25);
    transform: translateY(-2px);
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.4);
}
.footer-social-btn svg {
    display: block;
    transition: transform 0.2s ease;
}
.footer-social-btn:hover svg {
    transform: scale(1.12);
}
.footer-social-btn-facebook:hover {
    border-color: rgba(24, 119, 242, 0.5);
    background: rgba(24, 119, 242, 0.15);
}
.footer-social-btn-whatsapp:hover {
    border-color: rgba(37, 211, 102, 0.5);
    background: rgba(37, 211, 102, 0.15);
}
.footer-social-btn-youtube:hover {
    border-color: rgba(255, 0, 0, 0.5);
    background: rgba(255, 0, 0, 0.15);
}
.footer-social-btn-instagram:hover {
    border-color: rgba(225, 48, 108, 0.5);
    background: rgba(225, 48, 108, 0.15);
}
.footer-social-btn-tiktok:hover {
    border-color: rgba(37, 244, 238, 0.5);
    background: rgba(1, 1, 1, 0.4);
}
.footer-social-btn-x:hover {
    border-color: rgba(255, 255, 255, 0.4);
    background: rgba(255, 255, 255, 0.15);
}
.footer-col-title {
    font-size: 11.5px;
    font-weight: 700;
    color: #F1F5F9;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    margin-bottom: 20px;
    font-family: var(--font-display, inherit);
}
.footer-col-subtitle {
    font-size: 13px;
    line-height: 1.6;
    color: #94A3B8;
    margin-bottom: 14px;
}
.footer-links-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 11px;
}
.footer-nav-link {
    color: #94A3B8;
    text-decoration: none;
    font-size: 13px;
    transition: color 0.2s ease, transform 0.2s ease;
    display: inline-flex;
    align-items: center;
}
.footer-nav-link:hover {
    color: #FFFFFF;
    transform: translateX(3px);
}
.link-highlight {
    color: #F59E0B !important;
    font-weight: 600;
}
.link-highlight:hover {
    color: #FBBF24 !important;
}
.footer-mini-form {
    display: flex;
    gap: 6px;
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: var(--radius-pill, 9999px);
    padding: 4px 4px 4px 14px;
    transition: border-color 0.2s ease;
    margin-bottom: 16px;
}
.footer-mini-form:focus-within {
    border-color: rgba(59, 130, 246, 0.6);
    box-shadow: 0 0 12px rgba(59, 130, 246, 0.2);
}
.footer-mini-input {
    flex: 1;
    background: transparent;
    border: none;
    outline: none;
    color: #FFFFFF;
    font-size: 12.5px;
}
.footer-mini-input::placeholder {
    color: #64748B;
}
.footer-mini-btn {
    background: #2563EB;
    color: #FFFFFF;
    border: none;
    border-radius: var(--radius-pill, 9999px);
    padding: 7px 16px;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: background 0.2s ease;
    flex-shrink: 0;
}
.footer-mini-btn:hover {
    background: #1D4ED8;
}
.footer-hotline-wrap {
    display: flex;
    flex-direction: column;
    gap: 8px;
    padding-top: 12px;
    border-top: 1px dashed rgba(255, 255, 255, 0.08);
}
.footer-hotline-text {
    font-size: 12.5px;
    color: #94A3B8;
}
.footer-hotline-num {
    color: #F1F5F9;
    font-weight: 700;
}
.footer-whatsapp-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #10B981;
    text-decoration: none;
    font-size: 12.5px;
    font-weight: 600;
    transition: color 0.2s ease, transform 0.2s ease;
}
.footer-whatsapp-pill:hover {
    color: #34D399;
    transform: translateX(2px);
}
.footer-bottom-bar {
    padding: 28px 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
    font-size: 12px;
    color: #64748B;
}
.footer-copyright-wrap {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
.footer-divider-dot {
    opacity: 0.4;
}
.footer-motto {
    color: #64748B;
}
.footer-payments-wrap {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}
.footer-sec-label {
    color: #64748B;
    font-size: 11.5px;
}
.footer-badges-cluster {
    display: flex;
    gap: 8px;
    align-items: center;
    flex-wrap: wrap;
}
.footer-pay-badge {
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(255, 255, 255, 0.08);
    padding: 4px 9px;
    border-radius: 5px;
    color: #CBD5E1;
    font-weight: 600;
    font-size: 11px;
    letter-spacing: 0.02em;
    transition: border-color 0.2s ease, color 0.2s ease;
}
.footer-pay-badge:hover {
    border-color: rgba(255, 255, 255, 0.2);
    color: #FFFFFF;
}
@media (max-width: 1024px) {
    .footer-grid-wrapper {
        grid-template-columns: repeat(2, 1fr);
        gap: 36px;
    }
}
@media (max-width: 640px) {
    .footer-grid-wrapper {
        grid-template-columns: 1fr;
        gap: 32px;
        padding-bottom: 40px;
    }
    .footer-bottom-bar {
        flex-direction: column;
        align-items: flex-start;
        gap: 14px;
    }
}
</style>
