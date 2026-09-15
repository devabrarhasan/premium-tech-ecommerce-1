<?php
/**
 * Terms of Service Page — Step 46
 * @var string $pageTitle
 * @var string $metaDesc
 * @var string $updatedAt
 * @var array $breadcrumbs
 */
use App\Core\View;
$storeName = config('app.name', 'TechStore');
?>

<!-- Reuse policy styles from privacy page (both share layouts/main) -->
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
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            Legal
        </div>
        <h1>Terms of Service</h1>
        <p>Last updated: <?= View::e($updatedAt) ?> — By using <?= View::e($storeName) ?>, you agree to these terms.</p>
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

            <!-- Side Nav -->
            <nav class="policy-nav" aria-label="Terms sections">
                <h3>Contents</h3>
                <a href="#acceptance">Acceptance</a>
                <a href="#eligibility">Eligibility</a>
                <a href="#ordering">Placing Orders</a>
                <a href="#pricing">Pricing & Payment</a>
                <a href="#delivery">Delivery</a>
                <a href="#returns-terms">Returns</a>
                <a href="#warranty-terms">Warranty</a>
                <a href="#accounts">Accounts</a>
                <a href="#ip">Intellectual Property</a>
                <a href="#liability">Liability</a>
                <a href="#changes">Changes</a>
                <a href="#governing">Governing Law</a>
            </nav>

            <!-- Body -->
            <div class="policy-body">

                <div class="policy-section" id="acceptance">
                    <h2>1. Acceptance of Terms</h2>
                    <p>By accessing or using <?= View::e($storeName) ?> ("the Site"), placing an order, or creating an account, you confirm that you have read, understood, and agree to be bound by these Terms of Service. If you do not agree, you must not use this Site.</p>
                </div>

                <div class="policy-section" id="eligibility">
                    <h2>2. Eligibility</h2>
                    <p>To place an order on <?= View::e($storeName) ?>, you must be at least 18 years of age or have explicit parental consent. By placing an order, you confirm that all information you provide is accurate and complete.</p>
                </div>

                <div class="policy-section" id="ordering">
                    <h2>3. Placing Orders</h2>
                    <p>All orders placed through <?= View::e($storeName) ?> are subject to acceptance. We reserve the right to refuse or cancel any order for reasons including but not limited to:</p>
                    <ul>
                        <li>Product unavailability or stock discrepancy at time of processing.</li>
                        <li>Errors in product description or pricing.</li>
                        <li>Suspected fraudulent activity or policy violations.</li>
                        <li>Failure of payment verification by ZiniPay.</li>
                    </ul>
                    <p>You will receive an email confirmation when your order is successfully placed. This confirmation does not constitute acceptance — acceptance occurs when we dispatch your order.</p>
                </div>

                <div class="policy-section" id="pricing">
                    <h2>4. Pricing &amp; Payment</h2>
                    <p>All prices displayed on the Site are in Bangladeshi Taka (BDT) and include applicable taxes unless otherwise stated. We reserve the right to change prices at any time without notice.</p>
                    <p>Payments are processed securely via ZiniPay. ZiniPay holds funds in escrow until delivery is confirmed, protecting both buyer and seller. We do not store your payment credentials.</p>
                    <p>In the event of a pricing error, we will notify you and offer the option to proceed at the correct price or receive a full refund.</p>
                </div>

                <div class="policy-section" id="delivery">
                    <h2>5. Delivery</h2>
                    <p>Delivery timelines are estimates and not guaranteed. <?= View::e($storeName) ?> is not responsible for delays caused by courier services, weather, or circumstances beyond our control. See our <a href="/shipping" style="color: var(--accent-primary);">Shipping Policy</a> for detailed zone and rate information.</p>
                </div>

                <div class="policy-section" id="returns-terms">
                    <h2>6. Returns &amp; Replacements</h2>
                    <p>Products eligible for return or replacement must be reported within 7 days of delivery. Products must be unused, in original packaging, and accompanied by proof of purchase. See our full <a href="/returns" style="color: var(--accent-primary);">Returns Policy</a> for details and exclusions.</p>
                </div>

                <div class="policy-section" id="warranty-terms">
                    <h2>7. Warranty</h2>
                    <p>All products sold by <?= View::e($storeName) ?> are covered by the official manufacturer warranty. We do not provide any additional warranty beyond what the manufacturer offers. See our <a href="/warranty" style="color: var(--accent-primary);">Warranty Policy</a> for claim procedures.</p>
                </div>

                <div class="policy-section" id="accounts">
                    <h2>8. Accounts &amp; Security</h2>
                    <p>You are responsible for maintaining the confidentiality of your account credentials. Do not share your password with anyone. Notify us immediately at <a href="/contact" style="color: var(--accent-primary);">our contact page</a> if you suspect unauthorized access to your account.</p>
                    <p><?= View::e($storeName) ?> reserves the right to suspend or terminate accounts that violate these Terms or engage in fraudulent behavior.</p>
                </div>

                <div class="policy-section" id="ip">
                    <h2>9. Intellectual Property</h2>
                    <p>All content on this Site — including text, images, logos, UI design, and source code — is the property of <?= View::e($storeName) ?> or its licensors. You may not reproduce, distribute, or create derivative works without explicit written permission.</p>
                    <p>Product names and trademarks belong to their respective manufacturers and are used solely for identification purposes.</p>
                </div>

                <div class="policy-section" id="liability">
                    <h2>10. Limitation of Liability</h2>
                    <p><?= View::e($storeName) ?> is not liable for indirect, incidental, or consequential damages arising from the use of our Site or products. Our maximum liability in any claim is limited to the value of the order in question.</p>
                    <p>We do not guarantee uninterrupted access to the Site. Scheduled maintenance, security updates, or unforeseen technical issues may cause temporary unavailability.</p>
                </div>

                <div class="policy-section" id="changes">
                    <h2>11. Changes to Terms</h2>
                    <p>We may update these Terms at any time. The "Last Updated" date at the top of this page reflects the most recent revision. Continued use of the Site following any changes constitutes your acceptance of the updated Terms.</p>
                </div>

                <div class="policy-section" id="governing">
                    <h2>12. Governing Law</h2>
                    <p>These Terms are governed by and construed in accordance with the laws of the People's Republic of Bangladesh. Any disputes arising from these Terms shall be subject to the exclusive jurisdiction of the courts of Dhaka, Bangladesh.</p>
                    <p>Questions? <a href="/contact" style="color: var(--accent-primary);">Contact us</a>.</p>
                </div>

            </div>
        </div>
    </div>
</section>
