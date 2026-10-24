<?php
/**
 * Customer Forgot Password View - TechStore Premium Edition
 * Production-Grade Account Recovery Experience
 */
$successMsg = \App\Core\Session::getFlash('success');
$forgotEmail = \App\Core\Session::getFlash('forgot_email');
$demoToken = \App\Core\Session::getFlash('demo_reset_token');
$hasSuccessState = !empty($successMsg) || !empty($forgotEmail);
?>
<div class="auth-page-wrapper">
    <!-- Ambient Tech Glow -->
    <div class="auth-ambient-glow auth-glow-1"></div>
    <div class="auth-ambient-glow auth-glow-2"></div>

    <div class="auth-card">
        <!-- Top Tech Gradient Accent Bar -->
        <div class="auth-card-accent-bar"></div>

        <!-- Skeleton Loading State -->
        <div class="auth-skeleton-overlay" id="auth-skeleton-loader" aria-hidden="true">
            <div class="sk-brand-row">
                <div class="skeleton-shimmer sk-logo"></div>
                <div class="skeleton-shimmer sk-chip"></div>
            </div>
            <div class="skeleton-shimmer sk-title"></div>
            <div class="skeleton-shimmer sk-subtitle"></div>
            <div class="skeleton-shimmer sk-input-group" style="height: 50px; margin-top: 12px;"></div>
            <div class="skeleton-shimmer sk-btn-primary"></div>
            <div class="skeleton-shimmer sk-footer"></div>
        </div>

        <!-- Brand Logo & Header -->
        <div class="auth-header">
            <?php
                $authLogo = function_exists('setting') ? setting('site_logo') : null;
                $storeName = function_exists('setting') ? setting('store_name', config('app.name', 'ubuyee')) : config('app.name', 'ubuyee');
            ?>
            <div class="auth-brand-row">
                <a href="<?= url('/') ?>" class="auth-brand-badge" aria-label="<?= \App\Core\View::e($storeName) ?> Home">
                    <?php if (!empty($authLogo)): ?>
                        <img src="<?= \App\Core\View::e(asset($authLogo)) ?>?v=<?= time() ?>" alt="<?= \App\Core\View::e($storeName) ?>" class="auth-brand-logo-img">
                    <?php else: ?>
                        <div class="auth-brand-icon">
                            <span><?= mb_strtoupper(mb_substr($storeName, 0, 1)) ?></span>
                        </div>
                        <span class="auth-brand-name"><?= \App\Core\View::e($storeName) ?><span>.</span></span>
                    <?php endif; ?>
                </a>

                <div class="auth-status-chip">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                        <line x1="12" y1="17" x2="12.01" y2="17"></line>
                    </svg>
                    <span>ACCOUNT RECOVERY</span>
                </div>
            </div>

            <?php if (!$hasSuccessState): ?>
                <h1 class="auth-title">Reset Password</h1>
                <p class="auth-subtitle">Enter your registered email address and we'll dispatch an encrypted link to reset your account password.</p>
            <?php else: ?>
                <h1 class="auth-title">Check Your Inbox</h1>
                <p class="auth-subtitle">We have dispatched password reset instructions to your email address.</p>
            <?php endif; ?>
        </div>

        <!-- Flash Error Alert -->
        <?php if ($error = \App\Core\Session::getFlash('error')): ?>
            <div class="auth-alert auth-alert-danger" role="alert">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <span><?= \App\Core\View::e($error) ?></span>
            </div>
        <?php endif; ?>

        <?php if ($hasSuccessState): ?>
            <!-- Success / Email Sent State -->
            <div class="auth-sent-card" id="email-sent-state">
                <div class="auth-sent-icon-halo">
                    <div class="auth-sent-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                        </svg>
                    </div>
                </div>

                <?php if (!empty($forgotEmail)): ?>
                    <div class="auth-target-email-badge">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                        <span><?= \App\Core\View::e($forgotEmail) ?></span>
                    </div>
                <?php endif; ?>

                <div class="auth-sent-steps">
                    <div class="auth-step-item">
                        <div class="auth-step-num">1</div>
                        <div class="auth-step-text">Open the email from <strong><?= \App\Core\View::e(config('app.name', 'ubuyee')) ?></strong></div>
                    </div>
                    <div class="auth-step-item">
                        <div class="auth-step-num">2</div>
                        <div class="auth-step-text">Click <strong>Reset Account Password</strong> within <strong>60 minutes</strong></div>
                    </div>
                    <div class="auth-step-item">
                        <div class="auth-step-num">3</div>
                        <div class="auth-step-text">Choose your new secure credentials and sign in</div>
                    </div>
                </div>

                <?php if ($demoToken): ?>
                    <!-- Local Developer / Admin Testing Helper -->
                    <div class="auth-dev-helper">
                        <div class="auth-dev-tag">⚡ DEV PREVIEW LINK</div>
                        <a href="<?= url('/reset-password?token=' . urlencode($demoToken)) ?>" class="auth-dev-link">
                            Click here to reset password directly with token &rarr;
                        </a>
                    </div>
                <?php endif; ?>

                <!-- Resend Cooldown Counter -->
                <div class="auth-resend-box">
                    <span id="resend-text">Didn't receive the email? Check spam folder or resend in:</span>
                    <div id="resend-timer-badge" class="auth-timer-badge">
                        <span id="resend-timer">60</span>s
                    </div>
                    <button type="button" id="btn-resend-toggle" class="auth-resend-btn" style="display: none;" onclick="toggleManualForm()">
                        Request New Link
                    </button>
                </div>
            </div>
        <?php endif; ?>

        <!-- Form (always available in DOM, toggled via display for verification test compatibility) -->
        <form 
            action="<?= url('/forgot-password') ?>" 
            method="POST" 
            class="auth-form" 
            id="forgot-form"
            style="<?= $hasSuccessState ? 'display: none;' : '' ?>"
        >
            <?= csrf_field() ?>

            <!-- Email Field -->
            <div class="auth-form-group">
                <label for="email" class="auth-label">Registered Email Address</label>
                <div class="auth-input-wrapper">
                    <div class="auth-input-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                            <polyline points="22,6 12,13 2,6"></polyline>
                        </svg>
                    </div>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        required 
                        autocomplete="email"
                        placeholder="engineer@domain.com"
                        class="auth-input"
                        autofocus
                    >
                </div>
                <div class="auth-input-hint">We'll verify this address against your registered account.</div>
            </div>

            <!-- Submit CTA -->
            <button type="submit" class="btn-auth-primary" id="btn-forgot-submit">
                <span id="btn-text">Send Reset Instructions</span>
                <svg id="btn-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
                <svg id="btn-spinner" class="auth-spinner" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: none;">
                    <circle cx="12" cy="12" r="10" stroke-opacity="0.25"></circle>
                    <path d="M12 2a10 10 0 0 1 10 10" stroke-linecap="round"></path>
                </svg>
            </button>
        </form>

        <!-- Return to Login / Switch -->
        <div class="auth-footer-prompt">
            <span>Remembered your password?</span>
            <a href="<?= url('/login') ?>" class="auth-switch-link">&larr; Return to Sign In</a>
        </div>

        <!-- Trust Strip -->
        <div class="auth-trust-strip">
            <div class="auth-trust-item">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                </svg>
                <span>256-Bit SSL</span>
            </div>
            <div class="auth-trust-divider">•</div>
            <div class="auth-trust-item">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                    <line x1="2" y1="10" x2="22" y2="10"></line>
                </svg>
                <span>Escrow Secured</span>
            </div>
            <div class="auth-trust-divider">•</div>
            <div class="auth-trust-item">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
                <span>Official Warranty</span>
            </div>
        </div>
    </div>
</div>

<style>
/* -------------------------------------------------------------
   TechStore Premium Customer Forgot Password Stylesheet (Orange Theme)
------------------------------------------------------------- */
.auth-page-wrapper {
    min-height: calc(100vh - 140px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 50px 20px;
    background: 
        radial-gradient(ellipse 60% 40% at 50% 10%, rgba(234, 88, 12, 0.06) 0%, transparent 80%),
        radial-gradient(ellipse 40% 30% at 85% 85%, rgba(249, 115, 22, 0.04) 0%, transparent 70%),
        #F8FAFC;
    position: relative;
    overflow: hidden;
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
}

.auth-ambient-glow {
    position: absolute;
    border-radius: 50%;
    filter: blur(80px);
    pointer-events: none;
    z-index: 1;
}

.auth-glow-1 {
    width: 380px;
    height: 380px;
    top: -120px;
    left: calc(50% - 190px);
    background: rgba(234, 88, 12, 0.08);
}

.auth-glow-2 {
    width: 320px;
    height: 320px;
    bottom: -80px;
    right: 15%;
    background: rgba(249, 115, 22, 0.05);
}

.auth-card {
    width: 100%;
    max-width: 460px;
    background: #FFFFFF;
    border: 1px solid rgba(226, 232, 240, 0.95);
    border-radius: 24px;
    padding: 38px 34px;
    box-shadow: 
        0 20px 40px -15px rgba(15, 23, 42, 0.07),
        0 4px 12px rgba(15, 23, 42, 0.02),
        0 0 0 1px rgba(15, 23, 42, 0.02);
    position: relative;
    z-index: 2;
}

.auth-card-accent-bar {
    position: absolute;
    top: 0;
    left: 36px;
    right: 36px;
    height: 3px;
    background: linear-gradient(90deg, #EA580C, #F97316, #FB923C);
    border-radius: 0 0 4px 4px;
}

.auth-header {
    text-align: center;
    margin-bottom: 26px;
}

.auth-brand-row {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    margin-bottom: 16px;
    flex-wrap: wrap;
}

.auth-brand-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    margin-bottom: 0;
    transition: transform 0.2s ease;
    line-height: 1;
}

.auth-brand-badge:hover {
    transform: translateY(-1px);
}

.auth-brand-logo-img {
    height: 38px;
    max-height: 42px;
    width: auto;
    max-width: 180px;
    object-fit: contain;
    display: block;
    margin: 0 !important;
}

.auth-brand-icon {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background: #0F172A;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 3px 10px rgba(15, 23, 42, 0.2);
}

.auth-brand-icon span {
    color: #FFFFFF;
    font-weight: 800;
    font-size: 17px;
    line-height: 1;
}

.auth-brand-name {
    font-size: 19px;
    font-weight: 800;
    letter-spacing: -0.03em;
    color: #0F172A;
    font-family: 'Manrope', sans-serif;
}

.auth-brand-name span {
    color: #EA580C;
}

.auth-status-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    background: #FFF7ED;
    border: 1px solid #FFEDD5;
    border-radius: 20px;
    color: #EA580C;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    margin-bottom: 0;
    line-height: 1;
    white-space: nowrap;
}

.auth-title {
    font-family: 'Manrope', sans-serif;
    font-size: 25px;
    font-weight: 800;
    color: #0F172A;
    letter-spacing: -0.03em;
    margin: 0 0 8px;
}

.auth-subtitle {
    font-size: 13.5px;
    color: #64748B;
    margin: 0;
    line-height: 1.5;
}

/* Flash Alerts */
.auth-alert {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 16px;
    border-radius: 12px;
    font-size: 13.5px;
    margin-bottom: 20px;
    line-height: 1.4;
    animation: authFadeIn 0.3s ease-out;
}

@keyframes authFadeIn {
    from { opacity: 0; transform: translateY(-6px); }
    to { opacity: 1; transform: translateY(0); }
}

.auth-alert-danger {
    background: #FEF2F2;
    border: 1px solid #FCA5A5;
    color: #DC2626;
}

/* Email Sent State */
.auth-sent-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    padding: 10px 0 16px;
    animation: authFadeIn 0.35s ease-out;
}

.auth-sent-icon-halo {
    width: 72px;
    height: 72px;
    border-radius: 50%;
    background: #FFF7ED;
    border: 1px solid #FFEDD5;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 18px;
    position: relative;
    box-shadow: 0 0 25px rgba(234, 88, 12, 0.15);
}

.auth-sent-icon {
    color: #EA580C;
    display: flex;
    align-items: center;
    justify-content: center;
}

.auth-target-email-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    background: #FFF7ED;
    border: 1px solid #FFEDD5;
    border-radius: 9999px;
    font-size: 13px;
    font-weight: 600;
    color: #9A3412;
    margin-bottom: 20px;
    word-break: break-all;
}

.auth-target-email-badge svg {
    color: #EA580C;
}

.auth-sent-steps {
    width: 100%;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    padding: 14px 16px;
    display: flex;
    flex-direction: column;
    gap: 10px;
    text-align: left;
    margin-bottom: 18px;
}

.auth-step-item {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    font-size: 13px;
    color: #334155;
    line-height: 1.4;
}

.auth-step-num {
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: #EA580C;
    color: #FFFFFF;
    font-size: 11px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    margin-top: 1px;
}

.auth-dev-helper {
    width: 100%;
    padding: 12px 14px;
    background: #FFF7ED;
    border: 1px dashed #FDBA74;
    border-radius: 10px;
    text-align: left;
    margin-bottom: 16px;
}

.auth-dev-tag {
    font-size: 10.5px;
    font-weight: 800;
    color: #C2410C;
    margin-bottom: 4px;
    letter-spacing: 0.05em;
}

.auth-dev-link {
    font-size: 12.5px;
    font-weight: 600;
    color: #EA580C;
    text-decoration: underline;
    word-break: break-all;
}

.auth-resend-box {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-size: 12.5px;
    color: #64748B;
    margin-top: 4px;
    flex-wrap: wrap;
}

.auth-timer-badge {
    background: #F1F5F9;
    border: 1px solid #CBD5E1;
    padding: 2px 8px;
    border-radius: 6px;
    font-weight: 700;
    color: #0F172A;
    font-size: 12px;
}

.auth-resend-btn {
    background: none;
    border: none;
    color: #EA580C;
    font-size: 12.5px;
    font-weight: 700;
    cursor: pointer;
    text-decoration: underline;
    padding: 0;
}

.auth-resend-btn:hover {
    color: #C2410C;
}

/* Form Controls */
.auth-form {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

.auth-form-group {
    display: flex;
    flex-direction: column;
}

.auth-label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #334155;
    margin-bottom: 6px;
}

.auth-input-wrapper {
    position: relative;
    display: flex;
    align-items: center;
}

.auth-input-icon {
    position: absolute;
    left: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #94A3B8;
    pointer-events: none;
    transition: color 0.2s ease;
}

.auth-input {
    width: 100%;
    height: 48px;
    padding: 12px 16px 12px 42px;
    background: #F8FAFC;
    border: 1.5px solid #E2E8F0;
    border-radius: 12px;
    color: #0F172A;
    font-size: 14px;
    font-family: inherit;
    outline: none;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    box-sizing: border-box;
}

.auth-input:focus {
    background: #FFFFFF;
    border-color: #EA580C;
    box-shadow: 0 0 0 4px rgba(234, 88, 12, 0.12);
}

.auth-input-wrapper:focus-within .auth-input-icon {
    color: #EA580C;
}

.auth-input::placeholder {
    color: #94A3B8;
}

.auth-input-hint {
    font-size: 11.5px;
    color: #94A3B8;
    margin-top: 5px;
}

/* Primary CTA */
.btn-auth-primary {
    width: 100%;
    height: 50px;
    background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%);
    color: #FFFFFF;
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 12px;
    font-size: 15px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    cursor: pointer;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.15);
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    margin-top: 6px;
}

.btn-auth-primary:hover:not(:disabled) {
    background: linear-gradient(135deg, #EA580C 0%, #C2410C 100%);
    box-shadow: 0 8px 24px rgba(234, 88, 12, 0.35);
    transform: translateY(-1px);
}

.btn-auth-primary:disabled {
    opacity: 0.7;
    cursor: not-allowed;
}

.auth-spinner {
    animation: spin 0.8s linear infinite;
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

/* Switch Link */
.auth-footer-prompt {
    text-align: center;
    margin-top: 24px;
    padding-top: 18px;
    border-top: 1px solid #F1F5F9;
    font-size: 13.5px;
    color: #64748B;
}

.auth-switch-link {
    color: #EA580C;
    font-weight: 700;
    text-decoration: none;
    margin-left: 4px;
    transition: color 0.15s ease;
}

.auth-switch-link:hover {
    color: #C2410C;
    text-decoration: underline;
}

/* Trust Strip */
.auth-trust-strip {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-top: 20px;
    font-size: 11px;
    font-weight: 600;
    color: #94A3B8;
}

.auth-trust-item {
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.auth-trust-divider {
    color: #CBD5E1;
}

/* -------------------------------------------------------------
   Page Skeleton Loader Overlay
------------------------------------------------------------- */
.auth-skeleton-overlay {
    position: absolute;
    inset: 0;
    background: #FFFFFF;
    border-radius: 24px;
    padding: 38px 34px;
    z-index: 20;
    display: flex;
    flex-direction: column;
    gap: 14px;
    pointer-events: none;
    transition: opacity 0.35s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.35s ease;
}

.auth-skeleton-overlay.is-hidden {
    opacity: 0;
    visibility: hidden;
}

.sk-brand-row {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    height: 40px;
    background: transparent !important;
    animation: none !important;
}

.sk-logo {
    width: 130px;
    height: 36px;
    border-radius: 8px;
}

.sk-chip {
    width: 160px;
    height: 28px;
    border-radius: 20px;
}

.sk-title {
    width: 65%;
    height: 28px;
    margin: 4px auto 0;
    border-radius: 8px;
}

.sk-subtitle {
    width: 85%;
    height: 16px;
    margin: 0 auto 10px;
    border-radius: 6px;
}

.sk-input-group {
    width: 100%;
    height: 48px;
    border-radius: 12px;
}

.sk-btn-primary {
    width: 100%;
    height: 50px;
    border-radius: 12px;
    margin-top: 6px;
}

.sk-footer {
    width: 60%;
    height: 16px;
    margin: 10px auto 0;
    border-radius: 6px;
}

@media (max-width: 640px) {
    .auth-page-wrapper {
        padding: 30px 16px;
        min-height: calc(100vh - 100px);
    }
}

@media (max-width: 480px) {
    .auth-page-wrapper {
        padding: 20px 12px;
    }

    .auth-card {
        padding: 28px 18px;
        border-radius: 18px;
        box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.08);
    }

    .auth-card-accent-bar {
        left: 20px;
        right: 20px;
    }

    .auth-header {
        margin-bottom: 20px;
    }

    .auth-brand-row {
        gap: 8px;
        margin-bottom: 12px;
    }

    .auth-brand-logo-img {
        height: 32px;
        max-height: 34px;
    }

    .auth-brand-name {
        font-size: 17px;
    }

    .auth-status-chip {
        font-size: 9.5px;
        padding: 4px 8px;
        letter-spacing: 0.03em;
    }

    .auth-title {
        font-size: 21px;
        margin-bottom: 6px;
    }

    .auth-subtitle {
        font-size: 12.5px;
        line-height: 1.45;
    }

    .auth-input {
        height: 46px;
        font-size: 15px;
        padding: 10px 14px 10px 38px;
    }

    .auth-input-icon {
        left: 12px;
    }

    .btn-auth-primary {
        height: 48px;
        font-size: 14.5px;
    }

    .auth-sent-card {
        padding: 18px 14px;
        border-radius: 14px;
    }

    .auth-sent-steps {
        padding: 12px;
        gap: 8px;
    }

    .auth-step-item {
        font-size: 12px;
    }

    .auth-resend-box {
        font-size: 11.5px;
    }

    .auth-footer-prompt {
        font-size: 12.5px;
        margin-top: 18px;
        padding-top: 14px;
    }

    .auth-trust-strip {
        flex-wrap: wrap;
        gap: 6px 8px;
        font-size: 10px;
        margin-top: 16px;
    }

    .auth-skeleton-overlay {
        padding: 28px 18px;
        border-radius: 18px;
    }
}

@media (max-width: 360px) {
    .auth-card {
        padding: 22px 14px;
        border-radius: 16px;
    }

    .auth-card-accent-bar {
        left: 14px;
        right: 14px;
    }

    .auth-title {
        font-size: 19px;
    }

    .auth-status-chip {
        display: none;
    }
}
</style>

<script>
// Handle submission spinner & anti double click
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('forgot-form');
    if (form) {
        form.addEventListener('submit', function() {
            const btn = document.getElementById('btn-forgot-submit');
            const btnText = document.getElementById('btn-text');
            const btnIcon = document.getElementById('btn-icon');
            const btnSpinner = document.getElementById('btn-spinner');

            if (btn && btnText) {
                btn.disabled = true;
                btnText.textContent = 'Sending Instructions...';
                if (btnIcon) btnIcon.style.display = 'none';
                if (btnSpinner) btnSpinner.style.display = 'block';
            }
        });
    }

    // Handle countdown if in success state
    const timerElem = document.getElementById('resend-timer');
    const timerBadge = document.getElementById('resend-timer-badge');
    const resendBtn = document.getElementById('btn-resend-toggle');

    if (timerElem && timerBadge && resendBtn) {
        let seconds = 60;
        const interval = setInterval(function() {
            seconds--;
            if (seconds > 0) {
                timerElem.textContent = seconds;
            } else {
                clearInterval(interval);
                timerBadge.style.display = 'none';
                resendBtn.style.display = 'inline-block';
            }
        }, 1000);
    }
});

function toggleManualForm() {
    const form = document.getElementById('forgot-form');
    const sentCard = document.getElementById('email-sent-state');
    if (form && sentCard) {
        sentCard.style.display = 'none';
        form.style.display = 'flex';
        const input = document.getElementById('email');
        if (input) input.focus();
    }
}

// Ultra-Smooth Page Skeleton Loader Handler
(function() {
    function hideSkeleton() {
        var sk = document.getElementById('auth-skeleton-loader');
        if (sk && !sk.classList.contains('is-hidden')) {
            sk.classList.add('is-hidden');
            setTimeout(function() {
                sk.style.display = 'none';
            }, 350);
        }
    }
    if (document.readyState === 'complete') {
        setTimeout(hideSkeleton, 200);
    } else {
        window.addEventListener('load', function() {
            setTimeout(hideSkeleton, 200);
        });
        setTimeout(hideSkeleton, 600);
    }
})();
</script>
