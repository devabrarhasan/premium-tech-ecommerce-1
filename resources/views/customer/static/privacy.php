<?php
/**
 * Privacy Policy Page — Step 46
 * @var string $pageTitle
 * @var string $metaDesc
 * @var string $updatedAt
 * @var array $breadcrumbs
 */
use App\Core\View;
$storeName = config('app.name', 'TechStore');
?>

<style>
.policy-hero { padding: 52px 0 36px; background: radial-gradient(circle at 50% 0%, rgba(37,99,235,0.08) 0%, transparent 55%), #0B0D10; border-bottom: 1px solid var(--color-border); text-align: center; }
.policy-hero h1 { font-family: var(--font-display); font-size: clamp(24px, 3.5vw, 38px); font-weight: 800; letter-spacing: -0.03em; color: #FFF; margin-bottom: 10px; }
.policy-hero p { color: var(--text-secondary); font-size: 14px; }
.policy-layout { display: grid; grid-template-columns: 220px 1fr; gap: 36px; padding: 48px 0 80px; align-items: start; }
.policy-nav { position: sticky; top: 90px; background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 20px; }
.policy-nav h3 { font-size: 11px; text-transform: uppercase; letter-spacing: 0.08em; color: var(--text-muted); font-weight: 600; margin-bottom: 12px; padding-bottom: 8px; border-bottom: 1px solid var(--color-border); }
.policy-nav a { display: block; font-size: 13px; color: var(--text-secondary); text-decoration: none; padding: 5px 0; transition: color var(--transition-fast); border-left: 2px solid transparent; padding-left: 10px; margin-left: -10px; }
.policy-nav a:hover { color: var(--accent-primary); border-left-color: var(--accent-primary); }
.policy-body { min-width: 0; }
.policy-section { background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 28px 32px; margin-bottom: 20px; scroll-margin-top: 90px; }
.policy-section h2 { font-family: var(--font-display); font-size: 18px; font-weight: 700; color: #FFF; margin-bottom: 14px; padding-bottom: 12px; border-bottom: 1px solid var(--color-border); }
.policy-section p { color: var(--text-secondary); font-size: 14px; line-height: 1.75; margin-bottom: 10px; }
.policy-section ul { list-style: none; padding: 0; margin: 8px 0 12px; }
.policy-section ul li { display: flex; align-items: flex-start; gap: 8px; color: var(--text-secondary); font-size: 14px; line-height: 1.6; padding: 3px 0; }
.policy-section ul li::before { content: ''; width: 5px; height: 5px; border-radius: 50%; background: var(--accent-primary); margin-top: 8px; flex-shrink: 0; }
.policy-section p:last-child { margin-bottom: 0; }
@media (max-width: 860px) { .policy-layout { grid-template-columns: 1fr; } .policy-nav { position: static; } }
@media (max-width: 600px) { .policy-section { padding: 20px 18px; } }
</style>

<!-- Hero -->
<section class="policy-hero">
    <div class="container">
        <div style="display: inline-flex; align-items: center; gap: 8px; padding: 5px 14px; background: rgba(37,99,235,0.1); border: 1px solid rgba(59,130,246,0.3); border-radius: var(--radius-pill); color: #93C5FD; font-size: 12px; font-weight: 600; margin-bottom: 18px;">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            Legal
        </div>
        <h1>Privacy Policy</h1>
        <p>Last updated: <?= View::e($updatedAt) ?></p>
    </div>
</section>

<!-- Breadcrumb -->
<div class="container" style="padding-top: 20px;">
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
</div>

<section>
    <div class="container">
        <div class="policy-layout">

            <!-- Sticky Side Nav -->
            <nav class="policy-nav" aria-label="Policy sections">
                <h3>Contents</h3>
                <a href="#collection">Information We Collect</a>
                <a href="#use">How We Use It</a>
                <a href="#sharing">Sharing & Disclosure</a>
                <a href="#cookies">Cookies</a>
                <a href="#security">Data Security</a>
                <a href="#rights">Your Rights</a>
                <a href="#retention">Data Retention</a>
                <a href="#third-party">Third-Party Links</a>
                <a href="#contact">Contact</a>
            </nav>

            <!-- Policy Body -->
            <div class="policy-body">

                <div class="policy-section" id="collection">
                    <h2>1. Information We Collect</h2>
                    <p>When you use <?= View::e($storeName) ?>, we collect the following categories of information:</p>
                    <ul>
                        <li><strong>Account Information:</strong> Name, email address, and password (stored as a bcrypt hash — never plain text).</li>
                        <li><strong>Order Information:</strong> Delivery address, phone number, and order contents required to fulfill your purchase.</li>
                        <li><strong>Payment Information:</strong> Payments are processed by ZiniPay. We do not store card numbers or banking credentials on our servers.</li>
                        <li><strong>Usage Data:</strong> Pages visited, products viewed, search queries, and device/browser information collected via Google Analytics.</li>
                        <li><strong>Communications:</strong> Messages you send through our contact form or WhatsApp channel.</li>
                    </ul>
                </div>

                <div class="policy-section" id="use">
                    <h2>2. How We Use Your Information</h2>
                    <p>We use the data we collect to:</p>
                    <ul>
                        <li>Process and fulfill your orders, including delivery coordination.</li>
                        <li>Send transactional emails (order confirmation, shipping updates, password reset).</li>
                        <li>Provide customer support via email or WhatsApp.</li>
                        <li>Improve our product catalog and website experience using aggregated analytics.</li>
                        <li>Detect and prevent fraudulent transactions or policy abuse.</li>
                        <li>Comply with applicable legal and regulatory obligations.</li>
                    </ul>
                    <p>We will <strong>never</strong> sell your personal information to third parties or use it for unsolicited marketing without your explicit consent.</p>
                </div>

                <div class="policy-section" id="sharing">
                    <h2>3. Sharing &amp; Disclosure</h2>
                    <p>We only share your information with trusted service providers necessary to operate our business:</p>
                    <ul>
                        <li><strong>ZiniPay:</strong> Payment processing and escrow management.</li>
                        <li><strong>Delivery Partners:</strong> Your name and delivery address are shared with courier services to complete your order.</li>
                        <li><strong>Google Analytics:</strong> Anonymized usage data to help us understand site performance.</li>
                        <li><strong>Email Service Providers:</strong> SMTP providers used to deliver transactional emails.</li>
                    </ul>
                    <p>We may disclose your information if required by law, court order, or to protect the rights and safety of <?= View::e($storeName) ?> or its customers.</p>
                </div>

                <div class="policy-section" id="cookies">
                    <h2>4. Cookies</h2>
                    <p>We use essential session cookies required for the site to function — including login state, shopping cart persistence, and CSRF security tokens. These cannot be disabled without breaking core functionality.</p>
                    <p>Google Analytics uses non-essential cookies to collect aggregated, anonymized traffic data. You can opt out of Analytics tracking via browser extensions or your browser's Do Not Track setting.</p>
                </div>

                <div class="policy-section" id="security">
                    <h2>5. Data Security</h2>
                    <p><?= View::e($storeName) ?> implements industry-standard security measures:</p>
                    <ul>
                        <li>All passwords are hashed using PHP's <code style="background: rgba(255,255,255,0.05); padding: 1px 5px; border-radius: 3px; font-size: 13px;">password_hash()</code> with bcrypt — never stored in plain text.</li>
                        <li>All database queries use PDO prepared statements to prevent SQL injection.</li>
                        <li>CSRF tokens are validated on all form submissions.</li>
                        <li>All output is XSS-escaped before rendering in HTML.</li>
                        <li>Secure session cookies are enforced on HTTPS-enabled deployments.</li>
                    </ul>
                    <p>While we take every reasonable precaution, no system is 100% immune to security threats. We will notify affected users promptly in the event of a data breach.</p>
                </div>

                <div class="policy-section" id="rights">
                    <h2>6. Your Rights</h2>
                    <p>You have the right to:</p>
                    <ul>
                        <li>Access the personal data we hold about you.</li>
                        <li>Request correction of inaccurate information.</li>
                        <li>Request deletion of your account and associated data.</li>
                        <li>Withdraw consent for non-essential data processing at any time.</li>
                    </ul>
                    <p>To exercise any of these rights, please <a href="/contact" style="color: var(--accent-primary);">contact us</a> directly.</p>
                </div>

                <div class="policy-section" id="retention">
                    <h2>7. Data Retention</h2>
                    <p>We retain your account and order data for as long as necessary to provide our services and comply with legal obligations. Order records are kept for a minimum of 5 years for accounting and warranty purposes. You may request deletion of your account at any time, subject to any outstanding orders.</p>
                </div>

                <div class="policy-section" id="third-party">
                    <h2>8. Third-Party Links</h2>
                    <p>Our website may contain links to external websites (e.g., manufacturer product pages). We are not responsible for the privacy practices of those sites. We recommend reviewing their privacy policies independently.</p>
                </div>

                <div class="policy-section" id="contact">
                    <h2>9. Contact Us</h2>
                    <p>If you have any questions or concerns about this Privacy Policy, please reach out:</p>
                    <ul>
                        <li><strong>Contact Form:</strong> <a href="/contact" style="color: var(--accent-primary);"><?= View::e(config('app.url', 'techstore.com.bd')) ?>/contact</a></li>
                        <li><strong>Email:</strong> <a href="mailto:<?= View::e(setting('email.sender_email', 'privacy@techstore.com.bd')) ?>" style="color: var(--accent-primary);"><?= View::e(setting('email.sender_email', 'privacy@techstore.com.bd')) ?></a></li>
                    </ul>
                </div>

            </div>
        </div>
    </div>
</section>
