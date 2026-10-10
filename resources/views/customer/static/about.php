<?php
/**
 * About Us Page — Step 46
 * @var string $pageTitle
 * @var string $metaDesc
 * @var array $breadcrumbs
 */
use App\Core\View;
$storeName = config('app.name', 'Nexora');
?>

<style>
.static-page { padding: 64px 0 80px; }
.static-hero { padding: 56px 0 48px; background: var(--color-surface); border-bottom: 1px solid var(--color-border); text-align: center; }
.static-hero-badge { display: inline-flex; align-items: center; gap: 8px; padding: 5px 14px; background: rgba(26,26,46,0.06); border: 1px solid rgba(26,26,46,0.15); border-radius: var(--radius-pill); color: var(--accent-primary); font-size: 12px; font-weight: 600; margin-bottom: 20px; }
.static-hero h1 { font-family: var(--font-display); font-size: clamp(28px, 4vw, 44px); font-weight: 800; letter-spacing: -0.03em; color: var(--text-primary); margin-bottom: 16px; }
.static-hero p { font-size: 16px; color: var(--text-secondary); max-width: 560px; margin: 0 auto; line-height: 1.7; }
.static-content { max-width: 820px; margin: 0 auto; padding: 0 16px; }
.static-card { background: #FFFFFF; border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 32px 36px; margin-bottom: 24px; box-shadow: var(--shadow-sm); }
.static-card h2 { font-family: var(--font-display); font-size: 22px; font-weight: 700; color: var(--text-primary); margin-bottom: 14px; display: flex; align-items: center; gap: 10px; }
.static-card h2 svg { color: var(--accent-primary); flex-shrink: 0; }
.static-card p { color: var(--text-secondary); line-height: 1.7; margin-bottom: 12px; }
.static-card p:last-child { margin-bottom: 0; }
.value-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-top: 8px; }
.value-item { background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-md); padding: 20px; }
.value-item-icon { width: 40px; height: 40px; border-radius: 10px; background: rgba(26,26,46,0.08); display: flex; align-items: center; justify-content: center; color: var(--accent-primary); margin-bottom: 12px; }
.value-item h4 { font-size: 15px; font-weight: 600; color: var(--text-primary); margin-bottom: 6px; }
.value-item p { font-size: 13px; color: var(--text-secondary); margin: 0; line-height: 1.5; }
.stat-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-top: 8px; }
.stat-box { text-align: center; padding: 20px 12px; background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-md); }
.stat-box .num { font-family: var(--font-display); font-size: 28px; font-weight: 800; color: var(--accent-primary); }
.stat-box .lbl { font-size: 12px; color: var(--text-secondary); margin-top: 4px; }
@media(max-width:640px) { .static-card { padding: 24px 20px; } .stat-row { grid-template-columns: 1fr 1fr; } }
</style>

<!-- Hero -->
<section class="static-hero">
    <div class="container">
        <div class="static-hero-badge">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            About <?= View::e($storeName) ?>
        </div>
        <h1>The Premium Tech Store<br>Built for Power Users</h1>
        <p><?= View::e($storeName) ?> is Bangladesh's curated technology e-commerce platform — bringing flagship devices, genuine warranties, and a world-class shopping experience to your doorstep.</p>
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

<section class="static-page">
    <div class="static-content">

        <!-- Stats -->
        <div class="static-card animate-reveal">
            <h2>
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                By the Numbers
            </h2>
            <div class="stat-row">
                <div class="stat-box"><div class="num">50+</div><div class="lbl">Flagship Products</div></div>
                <div class="stat-box"><div class="num">100%</div><div class="lbl">Genuine Warranty</div></div>
                <div class="stat-box"><div class="num">24/7</div><div class="lbl">WhatsApp Support</div></div>
            </div>
        </div>

        <!-- Mission -->
        <div class="static-card animate-reveal animate-reveal-delay-1">
            <h2>
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg>
                Our Mission
            </h2>
            <p><?= View::e($storeName) ?> was built on a single belief: serious technology buyers deserve a serious purchasing experience. Not cluttered marketplaces with counterfeit risks — but a focused, curated store where every product is hand-vetted, every price is transparent, and every purchase is protected by official manufacturer warranty.</p>
            <p>We specialize in flagship-tier technology: Apple MacBooks and iPhones, Sony headphones, flagship Android devices, and pro-grade accessories that power developers, designers, creators, and gamers across Bangladesh.</p>
        </div>

        <!-- Values -->
        <div class="static-card animate-reveal animate-reveal-delay-2">
            <h2>
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                What Sets Us Apart
            </h2>
            <div class="value-grid">
                <div class="value-item">
                    <div class="value-item-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
                    <h4>Official Warranty</h4>
                    <p>Every product ships with full manufacturer warranty — no grey-market imports.</p>
                </div>
                <div class="value-item">
                    <div class="value-item-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M13 2L4.09 12.5H11L10 22l9-10.5h-7L13 2z"/></svg></div>
                    <h4>Same-Day Dispatch</h4>
                    <p>In-stock items in Dhaka are dispatched the same business day you order.</p>
                </div>
                <div class="value-item">
                    <div class="value-item-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></div>
                    <h4>Escrow Payments</h4>
                    <p>ZiniPay escrow holds your payment until you confirm delivery — zero fraud risk.</p>
                </div>
                <div class="value-item">
                    <div class="value-item-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="1 4 1 10 7 10"/><polyline points="23 20 23 14 17 14"/><path d="M20.49 9A9 9 0 0 0 5.64 5.64L1 10m22 4-4.64 4.36A9 9 0 0 1 3.51 15"/></svg></div>
                    <h4>7-Day Replacement</h4>
                    <p>Receive a defective unit? We replace it, no questions asked, within 7 days.</p>
                </div>
            </div>
        </div>

        <!-- Contact CTA -->
        <div class="static-card animate-reveal animate-reveal-delay-3" style="text-align: center; background: linear-gradient(135deg, rgba(37,99,235,0.08) 0%, rgba(37,99,235,0.04) 100%); border-color: rgba(37,99,235,0.25);">
            <h2 style="justify-content: center;">Have Questions?</h2>
            <p style="max-width: 440px; margin: 0 auto 24px;">We're available every day via WhatsApp, email, and our contact form. Our team typically responds within 30 minutes during business hours.</p>
            <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
                <a href="/contact" class="btn btn-primary">Contact Us</a>
                <?php if (function_exists('whatsapp') && whatsapp()->isEnabled()): ?>
                    <a href="<?= View::e(whatsapp()->getGeneralSupportUrl()) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-secondary" style="gap: 8px;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                        WhatsApp Chat
                    </a>
                <?php endif; ?>
            </div>
        </div>

    </div>
</section>
