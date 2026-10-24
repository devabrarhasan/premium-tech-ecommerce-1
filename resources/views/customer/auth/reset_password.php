<?php
/**
 * Customer Reset Password View - TechStore Premium Edition
 * Production-Grade Password Reset & Validation Interface
 */
$isValidToken = $isValidToken ?? true;
$tokenError = $tokenError ?? null;
$maskedEmail = $maskedEmail ?? null;
$token = $token ?? '';
?>
<div class="auth-page-wrapper">
    <!-- Ambient Background Lighting -->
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
            <div class="skeleton-shimmer sk-input-group" style="height: 48px; margin-top: 10px;"></div>
            <div class="skeleton-shimmer sk-input-group" style="height: 48px;"></div>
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

                <?php if ($isValidToken): ?>
                    <div class="auth-status-chip">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                        <span>CREATE CREDENTIALS</span>
                    </div>
                <?php else: ?>
                    <div class="auth-status-chip auth-chip-expired">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                        <span>LINK EXPIRED</span>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($isValidToken): ?>
                <h1 class="auth-title">New Password</h1>
                <p class="auth-subtitle">Set a strong, protected password for your verified account.</p>

                <?php if (!empty($maskedEmail)): ?>
                    <div class="auth-account-badge">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                        <span>Account: <?= \App\Core\View::e($maskedEmail) ?></span>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <h1 class="auth-title">Reset Link Expired</h1>
                <p class="auth-subtitle">For your security, password reset links can only be used once and expire after 60 minutes.</p>
            <?php endif; ?>
        </div>

        <!-- Flash Alert -->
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

        <?php if (!$isValidToken): ?>
            <!-- Invalid / Expired Token Warning Screen -->
            <div class="auth-expired-card">
                <div class="auth-expired-icon-halo">
                    <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                        <line x1="12" y1="9" x2="12" y2="13"></line>
                        <line x1="12" y1="17" x2="12.01" y2="17"></line>
                    </svg>
                </div>

                <div class="auth-expired-msg">
                    <?= \App\Core\View::e($tokenError ?? 'This password reset link is invalid, expired, or has already been used.') ?>
                </div>

                <a href="<?= url('/forgot-password') ?>" class="btn-auth-primary" style="text-decoration: none; margin-top: 14px;">
                    <span>Request New Reset Link</span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </a>
            </div>
        <?php endif; ?>

        <!-- Form (always available in DOM, styled/toggled for test compatibility) -->
        <form 
            action="<?= url('/reset-password') ?>" 
            method="POST" 
            class="auth-form" 
            id="reset-form"
            style="<?= !$isValidToken ? 'display: none;' : '' ?>"
        >
            <?= csrf_field() ?>
            <input type="hidden" name="token" value="<?= \App\Core\View::e($token ?? '') ?>">

            <!-- New Password -->
            <div class="auth-form-group">
                <label for="password" class="auth-label">New Password</label>
                <div class="auth-input-wrapper">
                    <div class="auth-input-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                    </div>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        required 
                        autocomplete="new-password"
                        placeholder="Min. 8 characters"
                        class="auth-input"
                        oninput="evaluatePasswordStrength(this.value)"
                    >
                    <button type="button" class="auth-password-toggle" onclick="togglePasswordVisibility('password', this)" aria-label="Toggle password visibility">
                        <svg class="eye-show" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                        <svg class="eye-hide" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                            <line x1="1" y1="1" x2="23" y2="23"></line>
                        </svg>
                    </button>
                </div>

                <!-- Password Strength Meter -->
                <div class="pwd-strength-container" id="pwd-strength-box" style="display: none;">
                    <div class="pwd-strength-header">
                        <span class="pwd-strength-title">Password Strength:</span>
                        <span class="pwd-strength-text" id="pwd-strength-label">Too Short</span>
                    </div>
                    <div class="pwd-strength-bars">
                        <div class="pwd-bar" id="pwd-bar-1"></div>
                        <div class="pwd-bar" id="pwd-bar-2"></div>
                        <div class="pwd-bar" id="pwd-bar-3"></div>
                        <div class="pwd-bar" id="pwd-bar-4"></div>
                    </div>
                    <div class="pwd-rules-list">
                        <span class="pwd-rule-item" id="rule-len">• At least 8 characters</span>
                        <span class="pwd-rule-item" id="rule-letter">• Includes letter</span>
                        <span class="pwd-rule-item" id="rule-num">• Includes number/symbol</span>
                    </div>
                </div>
            </div>

            <!-- Confirm New Password -->
            <div class="auth-form-group">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                    <label for="password_confirmation" class="auth-label" style="margin-bottom: 0;">Confirm New Password</label>
                    <span id="pwd-match-pill" class="auth-match-pill" style="display: none;">Match</span>
                </div>
                <div class="auth-input-wrapper">
                    <div class="auth-input-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                        </svg>
                    </div>
                    <input 
                        type="password" 
                        id="password_confirmation" 
                        name="password_confirmation" 
                        required 
                        autocomplete="new-password"
                        placeholder="Repeat new password"
                        class="auth-input"
                        oninput="checkPasswordMatch()"
                    >
                    <button type="button" class="auth-password-toggle" onclick="togglePasswordVisibility('password_confirmation', this)" aria-label="Toggle confirm password visibility">
                        <svg class="eye-show" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                        <svg class="eye-hide" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                            <line x1="1" y1="1" x2="23" y2="23"></line>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Submit CTA -->
            <button type="submit" class="btn-auth-primary" id="btn-reset-submit">
                <span id="btn-reset-text">Save New Password</span>
                <svg id="btn-reset-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
                <svg id="btn-reset-spinner" class="auth-spinner" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: none;">
                    <circle cx="12" cy="12" r="10" stroke-opacity="0.25"></circle>
                    <path d="M12 2a10 10 0 0 1 10 10" stroke-linecap="round"></path>
                </svg>
            </button>
        </form>

        <!-- Return to Login -->
        <div class="auth-footer-prompt">
            <a href="<?= url('/login') ?>" class="auth-switch-link">&larr; Cancel and Return to Sign In</a>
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
   TechStore Premium Customer Reset Password Stylesheet (Orange Theme)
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
    margin-bottom: 24px;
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

.auth-chip-expired {
    background: #FEF2F2;
    border-color: #FCA5A5;
    color: #DC2626;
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

.auth-account-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 12px;
    background: #F1F5F9;
    border: 1px solid #E2E8F0;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    color: #334155;
    margin-top: 10px;
}

/* Expired Token Screen */
.auth-expired-card {
    text-align: center;
    padding: 10px 0 16px;
    display: flex;
    flex-direction: column;
    align-items: center;
}

.auth-expired-icon-halo {
    width: 68px;
    height: 68px;
    border-radius: 50%;
    background: #FEF2F2;
    border: 1px solid #FEE2E2;
    color: #EF4444;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 16px;
}

.auth-expired-msg {
    font-size: 13.5px;
    color: #475569;
    line-height: 1.5;
    margin-bottom: 12px;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 12px 16px;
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
    padding: 12px 42px 12px 42px;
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

/* Password Toggle */
.auth-password-toggle {
    position: absolute;
    right: 10px;
    background: none;
    border: none;
    padding: 6px 8px;
    color: #94A3B8;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    transition: color 0.2s ease, background 0.2s ease;
}

.auth-password-toggle:hover {
    color: #EA580C;
    background: #FFF7ED;
}

/* Password Strength Meter */
.pwd-strength-container {
    margin-top: 8px;
    padding: 10px 12px;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 10px;
}

.pwd-strength-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 11.5px;
    margin-bottom: 6px;
}

.pwd-strength-title {
    color: #64748B;
    font-weight: 500;
}

.pwd-strength-text {
    font-weight: 700;
    color: #94A3B8;
}

.pwd-strength-bars {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 4px;
    height: 4px;
    margin-bottom: 6px;
}

.pwd-bar {
    height: 100%;
    border-radius: 2px;
    background: #E2E8F0;
    transition: background-color 0.25s ease;
}

.pwd-rules-list {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    font-size: 11px;
    color: #94A3B8;
}

.pwd-rule-item.rule-passed {
    color: #10B981;
    font-weight: 600;
}

/* Match Pill */
.auth-match-pill {
    font-size: 11px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 6px;
}

.match-success {
    background: #ECFDF5;
    color: #059669;
    border: 1px solid #A7F3D0;
}

.match-fail {
    background: #FEF2F2;
    color: #DC2626;
    border: 1px solid #FECACA;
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
    width: 170px;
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

    .auth-account-badge {
        font-size: 11px;
        padding: 3px 8px;
        word-break: break-all;
    }

    .auth-input {
        height: 46px;
        font-size: 15px;
        padding: 10px 14px 10px 38px;
    }

    .auth-input-icon {
        left: 12px;
    }

    .pwd-rules-list {
        font-size: 10.5px;
        gap: 6px;
    }

    .auth-match-pill {
        font-size: 10px;
        padding: 2px 6px;
    }

    .btn-auth-primary {
        height: 48px;
        font-size: 14.5px;
    }

    .auth-expired-card {
        padding: 18px 14px;
        border-radius: 14px;
    }

    .auth-expired-msg {
        font-size: 12.5px;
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
function togglePasswordVisibility(inputId, btn) {
    const input = document.getElementById(inputId);
    if (!input) return;
    const isPassword = input.type === 'password';
    input.type = isPassword ? 'text' : 'password';
    
    const eyeShow = btn.querySelector('.eye-show');
    const eyeHide = btn.querySelector('.eye-hide');
    if (eyeShow && eyeHide) {
        eyeShow.style.display = isPassword ? 'none' : 'block';
        eyeHide.style.display = isPassword ? 'block' : 'none';
    }
}

function evaluatePasswordStrength(val) {
    const container = document.getElementById('pwd-strength-box');
    const label = document.getElementById('pwd-strength-label');
    const b1 = document.getElementById('pwd-bar-1');
    const b2 = document.getElementById('pwd-bar-2');
    const b3 = document.getElementById('pwd-bar-3');
    const b4 = document.getElementById('pwd-bar-4');

    const ruleLen = document.getElementById('rule-len');
    const ruleLetter = document.getElementById('rule-letter');
    const ruleNum = document.getElementById('rule-num');

    if (!val) {
        if (container) container.style.display = 'none';
        return;
    }
    if (container) container.style.display = 'block';

    const hasLen = val.length >= 8;
    const hasLetter = /[a-zA-Z]/.test(val);
    const hasNumOrSpec = /[0-9!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(val);
    const isLong = val.length >= 12;

    if (ruleLen) ruleLen.classList.toggle('rule-passed', hasLen);
    if (ruleLetter) ruleLetter.classList.toggle('rule-passed', hasLetter);
    if (ruleNum) ruleNum.classList.toggle('rule-passed', hasNumOrSpec);

    // Calculate score (0-4)
    let score = 0;
    if (hasLen) score++;
    if (hasLetter) score++;
    if (hasNumOrSpec) score++;
    if (isLong || (hasLetter && hasNumOrSpec && val.length >= 10)) score++;

    const bars = [b1, b2, b3, b4];
    bars.forEach(b => { if (b) b.style.backgroundColor = '#E2E8F0'; });

    if (score <= 1) {
        if (label) { label.textContent = 'Weak'; label.style.color = '#EF4444'; }
        if (b1) b1.style.backgroundColor = '#EF4444';
    } else if (score === 2) {
        if (label) { label.textContent = 'Fair'; label.style.color = '#F59E0B'; }
        if (b1) b1.style.backgroundColor = '#F59E0B';
        if (b2) b2.style.backgroundColor = '#F59E0B';
    } else if (score === 3) {
        if (label) { label.textContent = 'Good'; label.style.color = '#EA580C'; }
        if (b1) b1.style.backgroundColor = '#EA580C';
        if (b2) b2.style.backgroundColor = '#EA580C';
        if (b3) b3.style.backgroundColor = '#EA580C';
    } else {
        if (label) { label.textContent = 'Strong'; label.style.color = '#10B981'; }
        bars.forEach(b => { if (b) b.style.backgroundColor = '#10B981'; });
    }

    checkPasswordMatch();
}

function checkPasswordMatch() {
    const pwd = document.getElementById('password');
    const confirm = document.getElementById('password_confirmation');
    const matchPill = document.getElementById('pwd-match-pill');

    if (!confirm || !matchPill || !pwd) return;

    if (!confirm.value) {
        matchPill.style.display = 'none';
        return;
    }

    matchPill.style.display = 'inline-block';
    if (pwd.value === confirm.value) {
        matchPill.textContent = '✓ Passwords Match';
        matchPill.className = 'auth-match-pill match-success';
    } else {
        matchPill.textContent = '✕ Passwords Do Not Match';
        matchPill.className = 'auth-match-pill match-fail';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('reset-form');
    if (form) {
        form.addEventListener('submit', function() {
            const btn = document.getElementById('btn-reset-submit');
            const text = document.getElementById('btn-reset-text');
            const icon = document.getElementById('btn-reset-icon');
            const spinner = document.getElementById('btn-reset-spinner');

            if (btn && text) {
                btn.disabled = true;
                text.textContent = 'Securing Credentials...';
                if (icon) icon.style.display = 'none';
                if (spinner) spinner.style.display = 'block';
            }
        });
    }
});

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
