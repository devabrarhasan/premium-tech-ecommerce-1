<?php
/**
 * Shipping & Delivery Policy Page — Step 46
 * @var string $pageTitle
 * @var string $metaDesc
 * @var array $breadcrumbs
 */
use App\Core\View;
$storeName = config('app.name', 'ubuyee');
?>

<style>
.shipping-hero { padding: 52px 0 36px; background: var(--color-surface); border-bottom: 1px solid var(--color-border); text-align: center; }
.shipping-hero h1 { font-family: var(--font-display); font-size: clamp(24px, 3.5vw, 38px); font-weight: 800; letter-spacing: -0.03em; color: var(--text-primary); margin-bottom: 10px; }
.shipping-hero p { color: var(--text-secondary); font-size: 14px; max-width: 500px; margin: 0 auto; line-height: 1.6; }
.shipping-page { padding: 48px 0 80px; }
.shipping-content { max-width: 860px; margin: 0 auto; padding: 0 16px; }
.shipping-card { background: #FFFFFF; border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 28px 32px; margin-bottom: 24px; scroll-margin-top: 90px; box-shadow: var(--shadow-sm); }
.shipping-card h2 { font-family: var(--font-display); font-size: 18px; font-weight: 700; color: var(--text-primary); margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid var(--color-border); display: flex; align-items: center; gap: 10px; }
.shipping-card h2 svg { color: var(--accent-primary); }
.shipping-card p { color: var(--text-secondary); font-size: 14px; line-height: 1.75; margin-bottom: 10px; }
.shipping-card p:last-child { margin-bottom: 0; }
.zone-table { width: 100%; border-collapse: collapse; margin-top: 4px; }
.zone-table th { background: var(--color-surface); color: var(--text-primary); font-size: 12px; text-transform: uppercase; letter-spacing: 0.06em; font-weight: 600; padding: 10px 14px; text-align: left; border-bottom: 1px solid var(--color-border); }
.zone-table td { padding: 10px 14px; font-size: 13px; color: var(--text-secondary); border-bottom: 1px solid var(--color-border); vertical-align: middle; }
.zone-table tr:last-child td { border-bottom: none; }
.zone-table tr:hover td { background: var(--color-surface); }
.zone-badge { display: inline-block; padding: 2px 8px; border-radius: var(--radius-pill); font-size: 11px; font-weight: 600; }
.badge-free { background: rgba(16,185,129,0.08); color: #059669; border: 1px solid rgba(16,185,129,0.25); }
.badge-std { background: rgba(26,26,46,0.06); color: var(--accent-primary); border: 1px solid rgba(26,26,46,0.15); }
.badge-express { background: rgba(245,158,11,0.1); color: #FCD34D; border: 1px solid rgba(245,158,11,0.2); }
.step-list { list-style: none; padding: 0; margin: 8px 0 0; }
.step-list li { display: flex; align-items: flex-start; gap: 14px; padding: 10px 0; border-bottom: 1px solid rgba(255,255,255,0.04); }
.step-list li:last-child { border-bottom: none; }
.step-num { width: 28px; height: 28px; border-radius: 50%; background: rgba(37,99,235,0.12); border: 1px solid rgba(37,99,235,0.25); color: var(--accent-primary); font-size: 12px; font-weight: 700; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 1px; }
.step-text { font-size: 14px; color: var(--text-secondary); line-height: 1.6; }
.step-text strong { color: var(--text-primary); display: block; margin-bottom: 2px; }
@media (max-width: 600px) { .shipping-card { padding: 20px 18px; } .zone-table th, .zone-table td { padding: 8px 10px; } }
</style>

<!-- Hero -->
<section class="shipping-hero">
    <div class="container">
        <div style="display: inline-flex; align-items: center; gap: 8px; padding: 5px 14px; background: rgba(37,99,235,0.1); border: 1px solid rgba(59,130,246,0.3); border-radius: var(--radius-pill); color: #93C5FD; font-size: 12px; font-weight: 600; margin-bottom: 18px;">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
            Delivery Information
        </div>
        <h1>Shipping &amp; Delivery</h1>
        <p>Fast, reliable delivery across Bangladesh. In-stock Dhaka orders dispatched same business day.</p>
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

<section class="shipping-page">
    <div class="shipping-content">

        <!-- Delivery Zones Table -->
        <div class="shipping-card animate-reveal">
            <h2>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                Delivery Zones &amp; Rates
            </h2>
            <?php
            $insideRate = (float) (function_exists('setting') ? setting('delivery_inside_dhaka', 60.00) : 60.00);
            $outsideRate = (float) (function_exists('setting') ? setting('delivery_outside_dhaka', 120.00) : 120.00);
            $freeThreshold = (float) (function_exists('setting') ? setting('free_shipping_threshold', 50000.00) : 50000.00);
            $insideLeadTime = (string) (function_exists('setting') ? setting('estimated_delivery_inside', '24 - 48 Hours') : '24 - 48 Hours');
            $outsideLeadTime = (string) (function_exists('setting') ? setting('estimated_delivery_outside', '3 - 5 Business Days') : '3 - 5 Business Days');
            ?>
            <table class="zone-table">
                <thead>
                    <tr>
                        <th>Zone</th>
                        <th>Coverage Area</th>
                        <th>Estimated Time</th>
                        <th>Shipping Fee</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong style="color: var(--text-primary, #FFF);">Dhaka Metropolitan</strong></td>
                        <td>Within Dhaka City Corporation Area</td>
                        <td><?= View::e($insideLeadTime) ?></td>
                        <td>
                            <?php if ($freeThreshold > 0): ?>
                                <span class="zone-badge badge-free">Free over ৳<?= number_format($freeThreshold, 0) ?></span>
                                <span style="margin-left: 4px; font-size: 12px;">/ ৳<?= number_format($insideRate, 0) ?> below</span>
                            <?php else: ?>
                                <span class="zone-badge badge-std">৳<?= number_format($insideRate, 0) ?> Flat</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <td><strong style="color: var(--text-primary, #FFF);">Dhaka Division (Suburbs)</strong></td>
                        <td>Gazipur, Narayanganj, Manikganj, Munshiganj, Tangail, Narsingdi</td>
                        <td><?= View::e($outsideLeadTime) ?></td>
                        <td>
                            <span class="zone-badge badge-std">৳<?= number_format($outsideRate, 0) ?></span>
                            <?php if ($freeThreshold > 0): ?>
                                <span class="zone-badge badge-free" style="margin-left: 4px;">Free over ৳<?= number_format($freeThreshold, 0) ?></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <td><strong style="color: var(--text-primary, #FFF);">Chattogram Division</strong></td>
                        <td>Chattogram Metro, Cox's Bazar, Cumilla, Feni, Brahmanbaria</td>
                        <td><?= View::e($outsideLeadTime) ?></td>
                        <td>
                            <span class="zone-badge badge-std">৳<?= number_format($outsideRate, 0) ?></span>
                            <?php if ($freeThreshold > 0): ?>
                                <span class="zone-badge badge-free" style="margin-left: 4px;">Free over ৳<?= number_format($freeThreshold, 0) ?></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <td><strong style="color: var(--text-primary, #FFF);">Sylhet Division</strong></td>
                        <td>Sylhet City, Moulvibazar, Habiganj, Sunamganj</td>
                        <td><?= View::e($outsideLeadTime) ?></td>
                        <td>
                            <span class="zone-badge badge-std">৳<?= number_format($outsideRate, 0) ?></span>
                            <?php if ($freeThreshold > 0): ?>
                                <span class="zone-badge badge-free" style="margin-left: 4px;">Free over ৳<?= number_format($freeThreshold, 0) ?></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <td><strong style="color: var(--text-primary, #FFF);">Nationwide (All 64 Districts)</strong></td>
                        <td>Rajshahi, Khulna, Barishal, Rangpur, Mymensingh &amp; all other districts</td>
                        <td><?= View::e($outsideLeadTime) ?></td>
                        <td>
                            <span class="zone-badge badge-std">৳<?= number_format($outsideRate, 0) ?></span>
                            <?php if ($freeThreshold > 0): ?>
                                <span class="zone-badge badge-free" style="margin-left: 4px;">Free over ৳<?= number_format($freeThreshold, 0) ?></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                </tbody>
            </table>
            <p style="margin-top: 16px; font-size: 12px; color: var(--text-muted);">* Delivery rates and lead times are configured directly by store administrators. Rates shown at checkout are final. Free shipping threshold (৳<?= number_format($freeThreshold, 0) ?>) applies to total cart subtotal.</p>
        </div>

        <!-- How Delivery Works -->
        <div class="shipping-card animate-reveal animate-reveal-delay-1">
            <h2>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                How Delivery Works
            </h2>
            <ul class="step-list">
                <li>
                    <div class="step-num">1</div>
                    <div class="step-text"><strong>Order Placed</strong>You place your order and payment is confirmed via ZiniPay.</div>
                </li>
                <li>
                    <div class="step-num">2</div>
                    <div class="step-text"><strong>Processing</strong>Our warehouse team picks, packs, and quality-checks your item(s). Processing takes up to 2 hours on business days.</div>
                </li>
                <li>
                    <div class="step-num">3</div>
                    <div class="step-text"><strong>Handover to Courier</strong>Your order is handed to our logistics partner. You receive a tracking update via email or WhatsApp.</div>
                </li>
                <li>
                    <div class="step-num">4</div>
                    <div class="step-text"><strong>Out for Delivery</strong>The courier contacts you on delivery day. Ensure your phone number is correct on your order.</div>
                </li>
                <li>
                    <div class="step-num">5</div>
                    <div class="step-text"><strong>Delivered</strong>Sign or confirm delivery. Inspect your package before the courier leaves. Report any damage immediately.</div>
                </li>
            </ul>
        </div>

        <!-- Important Notes -->
        <div class="shipping-card animate-reveal animate-reveal-delay-2">
            <h2>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                Important Notes
            </h2>
            <p>Orders placed before <strong style="color: #FFF;">2:00 PM (Sunday–Thursday)</strong> on a business day are dispatched the same day for in-stock items.</p>
            <p>Delivery timelines are estimates and can be affected by public holidays, courier delays, or adverse weather. We are not liable for delays caused by third-party courier services.</p>
            <p>If a delivery attempt fails due to an incorrect address or no-show, re-delivery will be attempted once. A re-delivery fee may apply.</p>
            <p>For bulky or high-value items (above ৳50,000), special handling and insurance may be arranged. <a href="/contact" style="color: var(--accent-primary);">Contact us</a> before placing such orders.</p>
        </div>

        <!-- Track Order CTA -->
        <div class="shipping-card animate-reveal animate-reveal-delay-3" style="text-align: center; background: linear-gradient(135deg, rgba(37,99,235,0.08) 0%, rgba(37,99,235,0.03) 100%); border-color: rgba(37,99,235,0.25);">
            <h2 style="justify-content: center; border-bottom: none; margin-bottom: 8px;">Track Your Order</h2>
            <p style="max-width: 400px; margin: 0 auto 20px;">Already ordered? Track your delivery in real time using your order number.</p>
            <a href="/track-order" class="btn btn-primary">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                Track My Order
            </a>
        </div>

    </div>
</section>
