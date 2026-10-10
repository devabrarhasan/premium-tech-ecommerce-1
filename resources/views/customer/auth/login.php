<?php
/**
 * Customer Sign In View - TechStore Premium Edition
 * PRD Section 08-14 & Auth Controller Integration
 */
?>
<div class="auth-page-wrapper">
    <!-- Ambient Background Lighting -->
    <div class="auth-ambient-glow auth-glow-1"></div>
    <div class="auth-ambient-glow auth-glow-2"></div>

    <div class="auth-card">
        <!-- Top Tech Gradient Accent Bar -->
        <div class="auth-card-accent-bar"></div>

        <!-- Brand Monogram & Portal Header -->
        <div class="auth-header">
            <a href="<?= url('/') ?>" class="auth-brand-badge" aria-label="Nexora Home">
                <div class="auth-brand-icon">
                    <span>N</span>
                </div>
                <span class="auth-brand-name"><?= \App\Core\View::e(config('app.name', 'Nexora')) ?><span>.</span></span>
            </a>

            <div class="auth-status-chip">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg>
                <span>SECURE MEMBER ACCESS</span>
            </div>

            <h1 class="auth-title">Welcome Back</h1>
            <p class="auth-subtitle">Sign in to access your curated hardware, track orders, and manage escrow guarantees.</p>
        </div>

        <!-- Alert Notifications -->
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

        <?php if ($success = \App\Core\Session::getFlash('success')): ?>
            <div class="auth-alert auth-alert-success" role="status">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
                <span><?= \App\Core\View::e($success) ?></span>
            </div>
        <?php endif; ?>

        <?php if ($info = \App\Core\Session::getFlash('info')): ?>
            <div class="auth-alert auth-alert-info" role="status">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="16" x2="12" y2="12"></line>
                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                </svg>
                <span><?= \App\Core\View::e($info) ?></span>
            </div>
        <?php endif; ?>

        <!-- Sign In Form -->
        <form action="<?= url('/login') ?>" method="POST" class="auth-form" id="login-form">
            <?= csrf_field() ?>

            <!-- Email Field -->
            <div class="auth-form-group">
                <label for="email" class="auth-label">Email Address</label>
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
                        value="<?= \App\Core\View::e(\App\Core\Session::getFlash('old_email', '')) ?>"
                        placeholder="engineer@domain.com"
                        class="auth-input"
                    >
                </div>
            </div>

            <!-- Password Field -->
            <div class="auth-form-group">
                <div class="auth-label-row">
                    <label for="password" class="auth-label">Password</label>
                    <a href="<?= url('/forgot-password') ?>" class="auth-forgot-link">Forgot password?</a>
                </div>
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
                        autocomplete="current-password"
                        placeholder="••••••••••••"
                        class="auth-input"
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
            </div>

            <!-- Remember Me Row -->
            <div class="auth-options-row">
                <label class="auth-remember-label">
                    <input type="checkbox" name="remember" value="1" class="auth-checkbox">
                    <span>Keep me signed in</span>
                </label>
            </div>

            <!-- Submit CTA -->
            <button type="submit" class="btn-auth-primary" id="btn-login-submit">
                <span>Sign In to Nexora</span>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            </button>
        </form>

        <!-- Switch to Register -->
        <div class="auth-footer-prompt">
            <span>New to Nexora?</span>
            <a href="<?= url('/register') ?>" class="auth-switch-link">Create an account &rarr;</a>
        </div>

        <!-- Trust & Security Badges -->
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
   TechStore Premium Customer Authentication Stylesheet
------------------------------------------------------------- */
.auth-page-wrapper {
    min-height: calc(100vh - 140px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 50px 20px;
    background: 
        radial-gradient(ellipse 60% 40% at 50% 10%, rgba(37, 99, 235, 0.05) 0%, transparent 80%),
        radial-gradient(ellipse 40% 30% at 85% 85%, rgba(99, 102, 241, 0.03) 0%, transparent 70%),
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
    background: rgba(37, 99, 235, 0.07);
}

.auth-glow-2 {
    width: 320px;
    height: 320px;
    bottom: -80px;
    right: 15%;
    background: rgba(59, 130, 246, 0.04);
}

.auth-card {
    width: 100%;
    max-width: 440px;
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
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}

.auth-card-accent-bar {
    position: absolute;
    top: 0;
    left: 36px;
    right: 36px;
    height: 3px;
    background: linear-gradient(90deg, #2563EB, #3B82F6, #6366F1);
    border-radius: 0 0 4px 4px;
}

.auth-header {
    text-align: center;
    margin-bottom: 26px;
}

.auth-brand-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    margin-bottom: 14px;
    transition: transform 0.2s ease;
}

.auth-brand-badge:hover {
    transform: translateY(-1px);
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
    color: #2563EB;
}

.auth-status-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    background: rgba(37, 99, 235, 0.06);
    border: 1px solid rgba(37, 99, 235, 0.15);
    border-radius: 20px;
    color: #2563EB;
    font-size: 10.5px;
    font-weight: 700;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    margin-bottom: 12px;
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

.auth-alert-success {
    background: #ECFDF5;
    border: 1px solid #6EE7B7;
    color: #059669;
}

.auth-alert-info {
    background: #EFF6FF;
    border: 1px solid #93C5FD;
    color: #2563EB;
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

.auth-label-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 6px;
}

.auth-label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #334155;
    margin-bottom: 6px;
}

.auth-label-row .auth-label {
    margin-bottom: 0;
}

.auth-forgot-link {
    font-size: 12.5px;
    color: #2563EB;
    font-weight: 600;
    text-decoration: none;
    transition: color 0.15s ease;
}

.auth-forgot-link:hover {
    color: #1D4ED8;
    text-decoration: underline;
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
    border-color: #2563EB;
    box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
}

.auth-input-wrapper:focus-within .auth-input-icon {
    color: #2563EB;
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
    color: #334155;
    background: #F1F5F9;
}

/* Remember Me */
.auth-options-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-top: -4px;
}

.auth-remember-label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: #475569;
    cursor: pointer;
    user-select: none;
}

.auth-checkbox {
    width: 16px;
    height: 16px;
    border-radius: 4px;
    accent-color: #2563EB;
    cursor: pointer;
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

.btn-auth-primary:hover {
    background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
    box-shadow: 0 8px 24px rgba(37, 99, 235, 0.3);
    transform: translateY(-1px);
}

.btn-auth-primary:active {
    transform: translateY(0);
}

.btn-auth-primary svg {
    transition: transform 0.2s ease;
}

.btn-auth-primary:hover svg {
    transform: translateX(3px);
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
    color: #2563EB;
    font-weight: 700;
    text-decoration: none;
    margin-left: 4px;
    transition: color 0.15s ease;
}

.auth-switch-link:hover {
    color: #1D4ED8;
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

@media (max-width: 480px) {
    .auth-card {
        padding: 30px 22px;
        border-radius: 20px;
    }
    .auth-title {
        font-size: 22px;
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
</script>
