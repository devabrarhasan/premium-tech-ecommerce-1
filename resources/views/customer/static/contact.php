<?php
/**
 * Contact Us Page — Step 46
 * @var string $pageTitle
 * @var string $metaDesc
 * @var array $breadcrumbs
 * @var bool|null $success
 * @var string|null $error
 * @var array $old  Previous form values on validation error
 */
use App\Core\View;
$storeName = config('app.name', 'ubuyee');
$old = $old ?? [];
?>

<style>
.contact-hero { padding: 56px 0 40px; background: var(--color-surface); border-bottom: 1px solid var(--color-border); text-align: center; }
.contact-hero h1 { font-family: var(--font-display); font-size: clamp(26px, 4vw, 40px); font-weight: 800; letter-spacing: -0.03em; color: var(--text-primary); margin-bottom: 12px; }
.contact-hero p { color: var(--text-secondary); font-size: 15px; max-width: 500px; margin: 0 auto; }
.contact-layout { display: grid; grid-template-columns: 1fr 1.6fr; gap: 32px; padding: 56px 0 80px; }
.contact-info-card { background: #FFFFFF; border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 28px; display: flex; flex-direction: column; gap: 24px; height: fit-content; box-shadow: var(--shadow-sm); }
.contact-info-card h2 { font-family: var(--font-display); font-size: 18px; font-weight: 700; color: var(--text-primary); margin-bottom: 4px; }
.contact-method { display: flex; align-items: flex-start; gap: 14px; }
.contact-method-icon { width: 40px; height: 40px; border-radius: 10px; background: rgba(26,26,46,0.06); border: 1px solid rgba(26,26,46,0.12); display: flex; align-items: center; justify-content: center; color: var(--accent-primary); flex-shrink: 0; }
.contact-method-text label { display: block; font-size: 11px; text-transform: uppercase; letter-spacing: 0.06em; color: var(--text-muted); font-weight: 600; margin-bottom: 3px; }
.contact-method-text a, .contact-method-text span { font-size: 14px; color: var(--text-primary); text-decoration: none; transition: color var(--transition-fast); }
.contact-method-text a:hover { color: var(--accent-primary); }
.contact-form-card { background: #FFFFFF; border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 32px 36px; box-shadow: var(--shadow-sm); }
.contact-form-card h2 { font-family: var(--font-display); font-size: 20px; font-weight: 700; color: var(--text-primary); margin-bottom: 24px; }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.form-group { display: flex; flex-direction: column; gap: 6px; margin-bottom: 16px; }
.form-group label { font-size: 13px; font-weight: 500; color: var(--text-secondary); }
.success-banner { background: rgba(16,185,129,0.08); border: 1px solid rgba(16,185,129,0.3); border-radius: var(--radius-md); padding: 16px 20px; display: flex; align-items: center; gap: 12px; margin-bottom: 24px; }
.success-banner svg { color: #10B981; flex-shrink: 0; }
.success-banner span { color: #065F46; font-size: 14px; font-weight: 500; }
.error-banner { background: rgba(239,68,68,0.08); border: 1px solid rgba(239,68,68,0.3); border-radius: var(--radius-md); padding: 16px 20px; display: flex; align-items: center; gap: 12px; margin-bottom: 24px; }
.error-banner svg { color: #EF4444; flex-shrink: 0; }
.error-banner span { color: #FCA5A5; font-size: 14px; }
@media (max-width: 900px) { .contact-layout { grid-template-columns: 1fr; } .contact-info-card { order: 2; } .contact-form-card { order: 1; } }
@media (max-width: 600px) { .form-row { grid-template-columns: 1fr; } .contact-form-card { padding: 24px 20px; } }
</style>

<!-- Hero -->
<section class="contact-hero">
    <div class="container">
        <div style="display: inline-flex; align-items: center; gap: 8px; padding: 5px 14px; background: rgba(37,99,235,0.1); border: 1px solid rgba(59,130,246,0.3); border-radius: var(--radius-pill); color: #93C5FD; font-size: 12px; font-weight: 600; margin-bottom: 20px;">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
            Get In Touch
        </div>
        <h1>Contact <?= View::e($storeName) ?></h1>
        <p>Questions about a product? Need post-sale support? Our team is available every day and typically responds within 30 minutes.</p>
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
        <div class="contact-layout">

            <!-- Left: Contact Info -->
            <div class="contact-info-card">
                <div>
                    <h2>Reach Us Directly</h2>
                    <p style="font-size: 13px; color: var(--text-muted); margin-top: 4px;">We're here to help — before, during, and after your purchase.</p>
                </div>

                <?php if (function_exists('whatsapp') && whatsapp()->isEnabled()): ?>
                <div class="contact-method">
                    <div class="contact-method-icon" style="background: rgba(37,211,102,0.1); border-color: rgba(37,211,102,0.2); color: #25D366;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                    </div>
                    <div class="contact-method-text">
                        <label>WhatsApp (Fastest)</label>
                        <a href="<?= View::e(whatsapp()->getGeneralSupportUrl()) ?>" target="_blank" rel="noopener noreferrer"><?= View::e(whatsapp()->getFormattedNumber()) ?></a>
                    </div>
                </div>
                <?php endif; ?>

                <div class="contact-method">
                    <div class="contact-method-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    </div>
                    <div class="contact-method-text">
                        <label>Email Support</label>
                        <a href="mailto:<?= View::e(setting('store_email', setting('email.sender_email', 'contact@abrarhasan.dev'))) ?>"><?= View::e(setting('store_email', setting('email.sender_email', 'contact@abrarhasan.dev'))) ?></a>
                    </div>
                </div>

                <div class="contact-method">
                    <div class="contact-method-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    </div>
                    <div class="contact-method-text">
                        <label>Live Store Address</label>
                        <span><?= View::e(setting('store_address', setting('general.address', 'Gulshan-2, Dhaka, Bangladesh'))) ?></span>
                    </div>
                </div>

                <div class="contact-method">
                    <div class="contact-method-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <div class="contact-method-text">
                        <label>Business Hours</label>
                        <span>Saturday – Thursday: 10AM – 8PM</span>
                    </div>
                </div>

                <div style="padding-top: 8px; border-top: 1px solid var(--color-border);">
                    <p style="font-size: 12px; color: var(--text-muted); margin: 0;">For order tracking, visit <a href="/track-order" style="color: var(--accent-primary);">Track Order</a>. For returns, see our <a href="/returns" style="color: var(--accent-primary);">Returns Policy</a>.</p>
                </div>
            </div>

            <!-- Right: Contact Form -->
            <div class="contact-form-card">
                <h2>Send Us a Message</h2>

                <?php if ($success): ?>
                    <div class="success-banner" role="alert">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
                        <span>Message received! We'll get back to you within 30 minutes during business hours.</span>
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="error-banner" role="alert">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        <span><?= View::e($error) ?></span>
                    </div>
                <?php endif; ?>

                <form action="/contact" method="POST" id="contact-form" novalidate>
                    <?= csrf_field() ?>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="contact-name">Your Name <span style="color: var(--status-danger);">*</span></label>
                            <input type="text" id="contact-name" name="name" class="form-input" placeholder="e.g. Ahmed Rahman" value="<?= View::e($old['name'] ?? '') ?>" required autocomplete="name">
                        </div>
                        <div class="form-group">
                            <label for="contact-email">Email Address <span style="color: var(--status-danger);">*</span></label>
                            <input type="email" id="contact-email" name="email" class="form-input" placeholder="you@example.com" value="<?= View::e($old['email'] ?? '') ?>" required autocomplete="email">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="contact-subject">Subject <span style="color: var(--status-danger);">*</span></label>
                        <select id="contact-subject" name="subject" class="form-input form-select">
                            <option value="">— Select a topic —</option>
                            <?php
                            $subjects = ['Pre-purchase Inquiry', 'Order Status', 'Payment Issue', 'Warranty Claim', 'Returns & Replacement', 'Technical Support', 'Product Availability', 'Other'];
                            $selectedSubject = $old['subject'] ?? '';
                            foreach ($subjects as $s): ?>
                                <option value="<?= View::e($s) ?>" <?= $selectedSubject === $s ? 'selected' : '' ?>><?= View::e($s) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="contact-message">Message <span style="color: var(--status-danger);">*</span></label>
                        <textarea id="contact-message" name="message" class="form-input form-textarea" rows="5" placeholder="Describe your query in detail..." required style="resize: vertical; min-height: 120px;"><?= View::e($old['message'] ?? '') ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 4px;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                        Send Message
                    </button>

                    <p style="font-size: 12px; color: var(--text-muted); text-align: center; margin-top: 12px;">
                        For fastest response, use
                        <?php if (function_exists('whatsapp') && whatsapp()->isEnabled()): ?>
                            <a href="<?= View::e(whatsapp()->getGeneralSupportUrl()) ?>" target="_blank" style="color: #25D366;">WhatsApp</a> instead.
                        <?php else: ?>
                            our email instead.
                        <?php endif; ?>
                    </p>
                </form>
            </div>

        </div>
    </div>
</section>
