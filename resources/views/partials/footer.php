<!-- Storefront Global Footer (PRD Section 29 & 30) - Premium Minimalist Edition -->
<footer class="storefront-footer-premium">
    <div class="footer-ambient-glow"></div>
    <div class="container">
        <!-- Main 4-Column Grid -->
        <div class="footer-grid-wrapper">
            
            <!-- Column 1: Brand & Philosophy -->
            <div class="footer-col-brand">
                <a href="<?= url('/') ?>" class="footer-brand-link">
                    <div class="footer-brand-icon">
                        <span>N</span>
                    </div>
                    <span class="footer-brand-text">
                        <?= \App\Core\View::e(config('app.name', 'Nexora')) ?><span>.</span>
                    </span>
                </a>
                <p class="footer-philosophy">
                    Curated flagship technology engineered for power users, developers, and creative visionaries. Every unit factory-sealed with official distributor warranty.
                </p>
                <div class="footer-status-pills">
                    <div class="footer-live-status">
                        <span class="footer-pulsing-dot"></span>
                        <span>Dhaka Concierge Live</span>
                    </div>
                    <div class="footer-trust-tags">
                        <span class="footer-pill-tag tag-auth">✓ Authorized Retailer</span>
                        <span class="footer-pill-tag tag-escrow">🛡️ ZiniPay Secure</span>
                    </div>
                </div>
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
                        Direct Line: <strong class="footer-hotline-num"><?= \App\Core\View::e(whatsapp()->getFormattedNumber()) ?></strong>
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
                <span>&copy; <?= date('Y') ?> <?= \App\Core\View::e(config('app.name', 'Nexora')) ?>. All Rights Reserved.</span>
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
