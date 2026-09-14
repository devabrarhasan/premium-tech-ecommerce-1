<!-- Storefront Global Footer (PRD Section 29 & 30) -->
<footer style="background: #090B0E; border-top: 1px solid var(--color-border); margin-top: auto; padding-top: 64px;">
    <div class="container">
        <!-- 4-Column Grid -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 40px; padding-bottom: 48px; border-bottom: 1px solid var(--color-border);">
            
            <!-- Column 1: Brand & Philosophy -->
            <div style="display: flex; flex-direction: column; gap: 16px;">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <div style="width: 28px; height: 28px; border-radius: 6px; background: var(--accent-primary); display: flex; align-items: center; justify-content: center;">
                        <span style="color: #FFF; font-weight: 800; font-size: 16px;">T</span>
                    </div>
                    <span style="font-size: 18px; font-weight: 800; color: #FFF; letter-spacing: -0.02em;">
                        <?= \App\Core\View::e(config('app.name', 'TechStore')) ?>.
                    </span>
                </div>
                <p style="font-size: 13px; color: var(--text-secondary); line-height: 1.6;">
                    Curated flagship technology engineered for power users, developers, and creative visionaries. Every device backed by manufacturer warranty.
                </p>
                <div style="display: flex; gap: 10px; margin-top: 4px;">
                    <span style="background: rgba(16, 185, 129, 0.1); color: #34D399; border: 1px solid rgba(16, 185, 129, 0.25); font-size: 11px; font-weight: 600; padding: 3px 8px; border-radius: 4px;">
                        ✓ Authorized Retailer
                    </span>
                    <span style="background: rgba(37, 99, 235, 0.1); color: #60A5FA; border: 1px solid rgba(37, 99, 235, 0.25); font-size: 11px; font-weight: 600; padding: 3px 8px; border-radius: 4px;">
                        🛡️ ZiniPay Secure
                    </span>
                </div>
            </div>

            <!-- Column 2: Tech Categories -->
            <div>
                <h4 style="font-size: 14px; font-weight: 700; color: #FFF; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 18px;">
                    Flagship Catalog
                </h4>
                <ul style="list-style: none; display: flex; flex-direction: column; gap: 10px; font-size: 13px; color: var(--text-secondary);">
                    <li><a href="/products?category=laptops" style="transition: color 0.15s;" onmouseover="this.style.color='#FFF'" onmouseout="this.style.color='var(--text-secondary)'">Pro Laptops &amp; MacBooks</a></li>
                    <li><a href="/products?category=smartphones" style="transition: color 0.15s;" onmouseover="this.style.color='#FFF'" onmouseout="this.style.color='var(--text-secondary)'">Flagship Smartphones</a></li>
                    <li><a href="/products?category=audio" style="transition: color 0.15s;" onmouseover="this.style.color='#FFF'" onmouseout="this.style.color='var(--text-secondary)'">Studio Audio &amp; Acoustics</a></li>
                    <li><a href="/products?category=accessories" style="transition: color 0.15s;" onmouseover="this.style.color='#FFF'" onmouseout="this.style.color='var(--text-secondary)'">MagSafe &amp; Thunderbolt Docks</a></li>
                    <li><a href="/deals" style="color: #F59E0B; font-weight: 600;">Flash Sales &amp; Bundles</a></li>
                    <li><a href="/compare" style="transition: color 0.15s;" onmouseover="this.style.color='#FFF'" onmouseout="this.style.color='var(--text-secondary)'">⚖️ Compare Hardware</a></li>
                </ul>
            </div>

            <!-- Column 3: Customer Care & Policies -->
            <div>
                <h4 style="font-size: 14px; font-weight: 700; color: #FFF; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 18px;">
                    Customer Care
                </h4>
                <ul style="list-style: none; display: flex; flex-direction: column; gap: 10px; font-size: 13px; color: var(--text-secondary);">
                    <li><a href="/tracking" style="transition: color 0.15s;" onmouseover="this.style.color='#FFF'" onmouseout="this.style.color='var(--text-secondary)'">Track Order Status</a></li>
                    <li><a href="/warranty" style="transition: color 0.15s;" onmouseover="this.style.color='#FFF'" onmouseout="this.style.color='var(--text-secondary)'">Official Warranty Policy</a></li>
                    <li><a href="/shipping" style="transition: color 0.15s;" onmouseover="this.style.color='#FFF'" onmouseout="this.style.color='var(--text-secondary)'">Express Courier Delivery</a></li>
                    <li><a href="/returns" style="transition: color 0.15s;" onmouseover="this.style.color='#FFF'" onmouseout="this.style.color='var(--text-secondary)'">7-Day Replacement Policy</a></li>
                    <li><a href="/support" style="transition: color 0.15s;" onmouseover="this.style.color='#FFF'" onmouseout="this.style.color='var(--text-secondary)'">24/7 Dedicated Support</a></li>
                </ul>
            </div>

            <!-- Column 4: Newsletter & Contact -->
            <div style="display: flex; flex-direction: column; gap: 14px;">
                <h4 style="font-size: 14px; font-weight: 700; color: #FFF; text-transform: uppercase; letter-spacing: 0.05em;">
                    Stay Updated
                </h4>
                <p style="font-size: 13px; color: var(--text-secondary);">
                    Receive drop alerts for new hardware launches, restocks, and member-only pricing.
                </p>
                <form action="/newsletter" method="POST" style="display: flex; gap: 8px;">
                    <?= csrf_field() ?>
                    <input 
                        type="email" 
                        name="email" 
                        required 
                        placeholder="Enter your email..." 
                        class="form-input" 
                        style="height: 38px; font-size: 12px; border-radius: var(--radius-sm);"
                    >
                    <button type="submit" class="btn btn-primary btn-sm" style="flex-shrink: 0;">
                        Join
                    </button>
                </form>
                <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px; display: flex; flex-direction: column; gap: 5px;">
                    <div>Direct Hotline: <strong style="color: #FFF;"><?= \App\Core\View::e(whatsapp()->getFormattedNumber()) ?></strong></div>
                    <?php if (whatsapp()->isEnabled()): ?>
                        <div>
                            <a href="<?= \App\Core\View::e(whatsapp()->getGeneralSupportUrl()) ?>" target="_blank" rel="noopener noreferrer" id="footer-whatsapp-chat" style="color: #25D366; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; font-weight: 500; transition: color 0.15s;" onmouseover="this.style.color='#34D399'" onmouseout="this.style.color='#25D366'">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
                                </svg>
                                <span>WhatsApp Concierge Chat</span>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>

        <!-- Bottom Bar: Copyright & Payment Badges -->
        <div style="padding: 24px 0; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; font-size: 12px; color: var(--text-muted);">
            <div>
                &copy; <?= date('Y') ?> <?= \App\Core\View::e(config('app.name', 'TechStore')) ?>. All Rights Reserved. Built with Raw OOP PHP MVC.
            </div>
            <div style="display: flex; gap: 16px; align-items: center;">
                <span>Payment Secured by:</span>
                <span style="background: rgba(255,255,255,0.06); padding: 3px 8px; border-radius: 4px; color: #FFF; font-weight: 600; font-size: 11px;">ZiniPay</span>
                <span style="background: rgba(255,255,255,0.06); padding: 3px 8px; border-radius: 4px; color: #FFF; font-weight: 600; font-size: 11px;">bKash</span>
                <span style="background: rgba(255,255,255,0.06); padding: 3px 8px; border-radius: 4px; color: #FFF; font-weight: 600; font-size: 11px;">Nagad</span>
                <span style="background: rgba(255,255,255,0.06); padding: 3px 8px; border-radius: 4px; color: #FFF; font-weight: 600; font-size: 11px;">Visa / MC</span>
            </div>
        </div>
    </div>
</footer>
