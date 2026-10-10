<?php
/**
 * Warranty Policy Page — Step 46
 * @var string $pageTitle
 * @var string $metaDesc
 * @var array $breadcrumbs
 */
use App\Core\View;
$storeName = config('app.name', 'Nexora');
?>

<style>
.warranty-hero { padding: 52px 0 36px; background: var(--color-surface); border-bottom: 1px solid var(--color-border); text-align: center; }
.warranty-hero h1 { font-family: var(--font-display); font-size: clamp(24px, 3.5vw, 38px); font-weight: 800; letter-spacing: -0.03em; color: var(--text-primary); margin-bottom: 10px; }
.warranty-hero p { color: var(--text-secondary); font-size: 14px; max-width: 520px; margin: 0 auto; line-height: 1.6; }
.warranty-page { padding: 48px 0 80px; }
.warranty-content { max-width: 860px; margin: 0 auto; padding: 0 16px; }
.warranty-card { background: #FFFFFF; border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 28px 32px; margin-bottom: 24px; box-shadow: var(--shadow-sm); }
.warranty-card h2 { font-family: var(--font-display); font-size: 18px; font-weight: 700; color: var(--text-primary); margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid var(--color-border); display: flex; align-items: center; gap: 10px; }
.warranty-card h2 svg { color: var(--accent-primary); }
.warranty-card p { color: var(--text-secondary); font-size: 14px; line-height: 1.75; margin-bottom: 10px; }
.warranty-card p:last-child { margin-bottom: 0; }
.warranty-table { width: 100%; border-collapse: collapse; margin-top: 4px; }
.warranty-table th { background: var(--color-surface); color: var(--text-primary); font-size: 12px; text-transform: uppercase; letter-spacing: 0.06em; font-weight: 600; padding: 10px 14px; text-align: left; border-bottom: 1px solid var(--color-border); }
.warranty-table td { padding: 10px 14px; font-size: 13px; color: var(--text-secondary); border-bottom: 1px solid var(--color-border); vertical-align: middle; }
.warranty-table tr:last-child td { border-bottom: none; }
.warranty-table tr:hover td { background: var(--color-surface); }
.warranty-badge { display: inline-block; padding: 2px 9px; border-radius: var(--radius-pill); font-size: 11px; font-weight: 600; background: rgba(26,26,46,0.06); color: var(--accent-primary); border: 1px solid rgba(26,26,46,0.15); }
.claim-steps { list-style: none; padding: 0; margin: 8px 0 0; }
.claim-steps li { display: flex; align-items: flex-start; gap: 14px; padding: 10px 0; border-bottom: 1px solid rgba(255,255,255,0.04); }
.claim-steps li:last-child { border-bottom: none; }
.step-num { width: 28px; height: 28px; border-radius: 50%; background: rgba(37,99,235,0.12); border: 1px solid rgba(37,99,235,0.25); color: var(--accent-primary); font-size: 12px; font-weight: 700; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 1px; }
.step-text { font-size: 14px; color: var(--text-secondary); line-height: 1.6; }
.step-text strong { color: var(--text-primary); display: block; margin-bottom: 2px; }
.void-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px; margin-top: 8px; }
.void-item { background: rgba(239,68,68,0.05); border: 1px solid rgba(239,68,68,0.15); border-radius: var(--radius-md); padding: 12px 14px; font-size: 13px; color: var(--text-secondary); display: flex; align-items: flex-start; gap: 8px; }
.void-item::before { content: ''; width: 5px; height: 5px; border-radius: 50%; background: #EF4444; margin-top: 6px; flex-shrink: 0; }
@media (max-width: 600px) { .warranty-card { padding: 20px 18px; } .warranty-table th, .warranty-table td { padding: 8px 10px; font-size: 12px; } }
</style>

<!-- Hero -->
<section class="warranty-hero">
    <div class="container">
        <div style="display: inline-flex; align-items: center; gap: 8px; padding: 5px 14px; background: rgba(37,99,235,0.1); border: 1px solid rgba(59,130,246,0.3); border-radius: var(--radius-pill); color: #93C5FD; font-size: 12px; font-weight: 600; margin-bottom: 18px;">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            Official Manufacturer Warranty
        </div>
        <h1>Warranty Policy</h1>
        <p>Every product sold by <?= View::e($storeName) ?> carries official manufacturer warranty. We do not sell grey-market or parallel-import products.</p>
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

<section class="warranty-page">
    <div class="warranty-content">

        <!-- Warranty Coverage Table -->
        <div class="warranty-card animate-reveal">
            <h2>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg>
                Warranty Duration by Category
            </h2>
            <table class="warranty-table">
                <thead>
                    <tr>
                        <th>Product Category</th>
                        <th>Warranty Period</th>
                        <th>Service Type</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong style="color: #FFF;">Smartphones (Apple iPhone)</strong></td>
                        <td><span class="warranty-badge">1 Year</span></td>
                        <td>Apple Authorized Service</td>
                    </tr>
                    <tr>
                        <td><strong style="color: #FFF;">Laptops &amp; MacBooks</strong></td>
                        <td><span class="warranty-badge">1 Year</span></td>
                        <td>Brand Authorized Center</td>
                    </tr>
                    <tr>
                        <td><strong style="color: #FFF;">Android Smartphones (Samsung, etc.)</strong></td>
                        <td><span class="warranty-badge">1 Year</span></td>
                        <td>Brand Service Center</td>
                    </tr>
                    <tr>
                        <td><strong style="color: #FFF;">Headphones &amp; Audio (Sony, etc.)</strong></td>
                        <td><span class="warranty-badge">1 Year</span></td>
                        <td>Sony Authorized Service</td>
                    </tr>
                    <tr>
                        <td><strong style="color: #FFF;">Tablets &amp; iPads</strong></td>
                        <td><span class="warranty-badge">1 Year</span></td>
                        <td>Apple Authorized Service</td>
                    </tr>
                    <tr>
                        <td><strong style="color: #FFF;">Smart Watches &amp; Wearables</strong></td>
                        <td><span class="warranty-badge">1 Year</span></td>
                        <td>Brand Service Center</td>
                    </tr>
                    <tr>
                        <td><strong style="color: #FFF;">Cameras &amp; Photography</strong></td>
                        <td><span class="warranty-badge">1 Year</span></td>
                        <td>Brand Authorized Center</td>
                    </tr>
                    <tr>
                        <td><strong style="color: #FFF;">Accessories (Cases, Cables, Adapters)</strong></td>
                        <td><span class="warranty-badge">3–6 Months</span></td>
                        <td>Seller Warranty</td>
                    </tr>
                </tbody>
            </table>
            <p style="margin-top: 16px; font-size: 12px; color: var(--text-muted);">* Actual warranty periods are specified on each product page. Warranty starts from your delivery date, not order date. Warranty card included with every applicable product.</p>
        </div>

        <!-- How to Claim -->
        <div class="warranty-card animate-reveal animate-reveal-delay-1">
            <h2>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                How to Claim Warranty
            </h2>
            <ul class="claim-steps">
                <li>
                    <div class="step-num">1</div>
                    <div class="step-text"><strong>Check Eligibility</strong>Confirm the issue is a manufacturing defect (not physical damage or misuse) and the product is within its warranty period.</div>
                </li>
                <li>
                    <div class="step-num">2</div>
                    <div class="step-text"><strong>Contact Us for Guidance</strong>Reach out via <a href="/contact" style="color: var(--accent-primary);">contact form</a> or WhatsApp with your order number. We'll guide you to the correct service center or facilitate the claim for you.</div>
                </li>
                <li>
                    <div class="step-num">3</div>
                    <div class="step-text"><strong>Visit Authorized Service Center</strong>Bring your product, warranty card, and your <?= View::e($storeName) ?> order invoice (available in your account) to the brand's official service center in your city.</div>
                </li>
                <li>
                    <div class="step-num">4</div>
                    <div class="step-text"><strong>Service Completion</strong>The service center will repair or replace the unit within the manufacturer's standard turnaround time (typically 7–21 business days depending on parts availability).</div>
                </li>
            </ul>
        </div>

        <!-- What Voids Warranty -->
        <div class="warranty-card animate-reveal animate-reveal-delay-2">
            <h2>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/></svg>
                What Voids Warranty
            </h2>
            <p>The following circumstances will void manufacturer warranty coverage:</p>
            <div class="void-grid">
                <div class="void-item">Physical damage (drops, cracks, water damage)</div>
                <div class="void-item">Unauthorized repair or third-party servicing</div>
                <div class="void-item">Tampered, removed, or missing serial number</div>
                <div class="void-item">Use with incompatible accessories or chargers</div>
                <div class="void-item">Rooting, jailbreaking, or OS modification</div>
                <div class="void-item">Warranty period expired</div>
                <div class="void-item">Missing warranty card or proof of purchase</div>
                <div class="void-item">Normal wear and tear (battery degradation, etc.)</div>
            </div>
        </div>

        <!-- Important Notes -->
        <div class="warranty-card animate-reveal animate-reveal-delay-3">
            <h2>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                Important Notes
            </h2>
            <p><?= View::e($storeName) ?> acts as an authorized reseller, not a service center. Warranty repairs are performed directly by the manufacturer's official service network.</p>
            <p>Defects reported within <strong style="color: #FFF;">7 days of delivery</strong> are handled under our <a href="/returns" style="color: var(--accent-primary);">Returns &amp; Replacement Policy</a> for faster resolution. Manufacturer warranty covers issues arising after this period.</p>
            <p>Warranty does not cover shipping costs to and from the service center unless agreed upon in writing by <?= View::e($storeName) ?>.</p>
        </div>

    </div>
</section>
