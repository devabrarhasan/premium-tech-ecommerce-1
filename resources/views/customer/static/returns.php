<?php
/**
 * Returns & Replacement Policy Page — Step 46
 * @var string $pageTitle
 * @var string $metaDesc
 * @var array $breadcrumbs
 */
use App\Core\View;
$storeName = config('app.name', 'TechStore');
?>

<style>
.returns-hero { padding: 52px 0 36px; background: radial-gradient(circle at 50% 0%, rgba(37,99,235,0.08) 0%, transparent 55%), #0B0D10; border-bottom: 1px solid var(--color-border); text-align: center; }
.returns-hero h1 { font-family: var(--font-display); font-size: clamp(24px, 3.5vw, 38px); font-weight: 800; letter-spacing: -0.03em; color: #FFF; margin-bottom: 10px; }
.returns-hero p { color: var(--text-secondary); font-size: 14px; max-width: 520px; margin: 0 auto; line-height: 1.6; }
.returns-page { padding: 48px 0 80px; }
.returns-content { max-width: 820px; margin: 0 auto; padding: 0 16px; }
.returns-card { background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 28px 32px; margin-bottom: 24px; }
.returns-card h2 { font-family: var(--font-display); font-size: 18px; font-weight: 700; color: #FFF; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid var(--color-border); display: flex; align-items: center; gap: 10px; }
.returns-card h2 svg { color: var(--accent-primary); }
.returns-card p { color: var(--text-secondary); font-size: 14px; line-height: 1.75; margin-bottom: 10px; }
.returns-card p:last-child { margin-bottom: 0; }
.eligibility-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 4px; }
.eligibility-col { background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.06); border-radius: var(--radius-md); padding: 16px 18px; }
.eligibility-col h4 { font-size: 13px; font-weight: 600; margin-bottom: 10px; display: flex; align-items: center; gap: 6px; }
.eligible h4 { color: #6EE7B7; }
.ineligible h4 { color: #FCA5A5; }
.eligibility-col ul { list-style: none; padding: 0; margin: 0; }
.eligibility-col ul li { font-size: 13px; color: var(--text-secondary); padding: 3px 0; display: flex; align-items: flex-start; gap: 7px; line-height: 1.5; }
.eligibility-col ul li::before { content: ''; width: 5px; height: 5px; border-radius: 50%; margin-top: 7px; flex-shrink: 0; }
.eligible ul li::before { background: #10B981; }
.ineligible ul li::before { background: #EF4444; }
.process-steps { list-style: none; padding: 0; margin: 8px 0 0; }
.process-steps li { display: flex; align-items: flex-start; gap: 14px; padding: 10px 0; border-bottom: 1px solid rgba(255,255,255,0.04); }
.process-steps li:last-child { border-bottom: none; }
.step-num { width: 28px; height: 28px; border-radius: 50%; background: rgba(37,99,235,0.12); border: 1px solid rgba(37,99,235,0.25); color: var(--accent-primary); font-size: 12px; font-weight: 700; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 1px; }
.step-text { font-size: 14px; color: var(--text-secondary); line-height: 1.6; }
.step-text strong { color: var(--text-primary); display: block; margin-bottom: 2px; }
@media (max-width: 640px) { .eligibility-grid { grid-template-columns: 1fr; } .returns-card { padding: 20px 18px; } }
</style>

<!-- Hero -->
<section class="returns-hero">
    <div class="container">
        <div style="display: inline-flex; align-items: center; gap: 8px; padding: 5px 14px; background: rgba(37,99,235,0.1); border: 1px solid rgba(59,130,246,0.3); border-radius: var(--radius-pill); color: #93C5FD; font-size: 12px; font-weight: 600; margin-bottom: 18px;">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.1"/></svg>
            Returns & Replacements
        </div>
        <h1>Returns &amp; Replacement Policy</h1>
        <p>We stand behind every product we sell. If something's wrong, we'll make it right within 7 days — no questions asked for eligible items.</p>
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

<section class="returns-page">
    <div class="returns-content">

        <!-- Policy Summary -->
        <div class="returns-card animate-reveal" style="background: linear-gradient(135deg, rgba(16,185,129,0.05) 0%, rgba(16,185,129,0.02) 100%); border-color: rgba(16,185,129,0.2);">
            <h2>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
                7-Day Replacement Guarantee
            </h2>
            <p>If you receive a defective, damaged, or incorrect item, report it within <strong style="color: #FFF;">7 days of delivery</strong> and we will arrange a free replacement or full refund. This guarantee applies to all products sold by <?= View::e($storeName) ?>.</p>
        </div>

        <!-- Eligibility -->
        <div class="returns-card animate-reveal animate-reveal-delay-1">
            <h2>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                What's Eligible for Return
            </h2>
            <div class="eligibility-grid">
                <div class="eligibility-col eligible">
                    <h4>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
                        Eligible
                    </h4>
                    <ul>
                        <li>Dead-on-arrival (DOA) products</li>
                        <li>Items with manufacturing defects</li>
                        <li>Wrong item delivered vs. order</li>
                        <li>Items with physical damage from shipping</li>
                        <li>Incomplete packages (missing accessories)</li>
                        <li>Reported within 7 days of delivery</li>
                    </ul>
                </div>
                <div class="eligibility-col ineligible">
                    <h4>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                        Not Eligible
                    </h4>
                    <ul>
                        <li>Change of mind (product preference)</li>
                        <li>User-caused physical damage</li>
                        <li>Products opened and used normally</li>
                        <li>Software issues (OS, app compatibility)</li>
                        <li>Reported after 7 days of delivery</li>
                        <li>Items without original packaging/accessories</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Return Process -->
        <div class="returns-card animate-reveal animate-reveal-delay-2">
            <h2>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.1"/></svg>
                How to Initiate a Return
            </h2>
            <ul class="process-steps">
                <li>
                    <div class="step-num">1</div>
                    <div class="step-text"><strong>Contact Us Within 7 Days</strong>Reach us via <a href="/contact" style="color: var(--accent-primary);">contact form</a> or WhatsApp with your order number, a description of the issue, and clear photos or video of the defect.</div>
                </li>
                <li>
                    <div class="step-num">2</div>
                    <div class="step-text"><strong>Review &amp; Approval</strong>Our team reviews your claim within 1 business day. We may request additional documentation for high-value items.</div>
                </li>
                <li>
                    <div class="step-num">3</div>
                    <div class="step-text"><strong>Courier Pickup Arranged</strong>Once approved, we arrange free courier pickup from your delivery address. Do not ship the item back on your own without confirmation.</div>
                </li>
                <li>
                    <div class="step-num">4</div>
                    <div class="step-text"><strong>Inspection</strong>The returned item is inspected at our warehouse. This typically takes 1–2 business days after receipt.</div>
                </li>
                <li>
                    <div class="step-num">5</div>
                    <div class="step-text"><strong>Replacement or Refund</strong>A replacement unit is dispatched (subject to stock) or a full refund is issued to your original payment method within 3–5 business days.</div>
                </li>
            </ul>
        </div>

        <!-- Conditions -->
        <div class="returns-card animate-reveal animate-reveal-delay-3">
            <h2>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                Important Conditions
            </h2>
            <p>All returned products must be in their <strong style="color: #FFF;">original packaging</strong> with all included accessories (charger, cable, manual, warranty card) intact.</p>
            <p>Products must not have been registered with the manufacturer's warranty system at the time of return — registration transfers ownership and voids our replacement eligibility.</p>
            <p>After-sales warranty claims (post 7-day window) should be directed to the manufacturer's official service center. See our <a href="/warranty" style="color: var(--accent-primary);">Warranty Policy</a>.</p>
            <p><?= View::e($storeName) ?> reserves the right to decline returns that do not meet these conditions. In all cases, our team will communicate our decision transparently.</p>
        </div>

        <!-- CTA -->
        <div class="returns-card animate-reveal" style="text-align: center; border-color: rgba(37,99,235,0.25); background: linear-gradient(135deg, rgba(37,99,235,0.06) 0%, transparent 100%);">
            <h2 style="justify-content: center; border-bottom: none; margin-bottom: 8px;">Need to Start a Return?</h2>
            <p style="max-width: 400px; margin: 0 auto 20px;">Contact our support team with your order number and issue details. We'll respond within 1 business day.</p>
            <a href="/contact" class="btn btn-primary">Contact Support</a>
        </div>

    </div>
</section>
