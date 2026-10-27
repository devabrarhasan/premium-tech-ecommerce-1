<?php
/**
 * Customer Registration View - TechStore Premium Edition
 * PRD Section 08-14 & CustomerAuthController Integration
 */

$old = \App\Core\Session::getFlash('old_input', []);
$errors = \App\Core\Session::getFlash('errors', []);
?>
<div class="auth-page-wrapper">
    <!-- Ambient Background Lighting -->
    <div class="auth-ambient-glow auth-glow-1"></div>
    <div class="auth-ambient-glow auth-glow-2"></div>

    <div class="auth-card auth-card-register">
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
            <div class="skeleton-shimmer sk-btn-social"></div>
            <div class="skeleton-shimmer sk-btn-social"></div>
            <div class="skeleton-shimmer sk-divider"></div>
            <div class="skeleton-shimmer sk-input-group"></div>
            <div class="skeleton-shimmer sk-input-group"></div>
            <div class="sk-row-2col">
                <div class="skeleton-shimmer sk-input-half"></div>
                <div class="skeleton-shimmer sk-input-half"></div>
            </div>
            <div class="skeleton-shimmer sk-btn-primary"></div>
            <div class="skeleton-shimmer sk-footer"></div>
        </div>

        <!-- Brand Logo & Registration Header -->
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
                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="8.5" cy="7" r="4"></circle>
                        <line x1="20" y1="8" x2="20" y2="14"></line>
                        <line x1="23" y1="11" x2="17" y2="11"></line>
                    </svg>
                    <span>NEW MEMBER REGISTRATION</span>
                </div>
            </div>

            <h1 class="auth-title">Create an Account</h1>
            <p class="auth-subtitle">Join 12,000+ engineers &amp; creators for verified hardware, priority dispatch, and escrow protection.</p>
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

        <!-- Social Authentication Options -->
        <div class="auth-social-buttons">
            <a href="<?= url('/auth/google?mode=register') ?>" class="btn-auth-social btn-auth-google" id="btn-google-register" title="Sign up with Google">
                <svg class="social-icon" width="20" height="20" viewBox="0 0 24 24">
                    <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.8-2.4 3.66v3.05h3.88c2.27-2.09 3.66-5.17 3.66-9.15z"/>
                    <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.25v3.15C3.26 21.36 7.34 24 12 24z"/>
                    <path fill="#FBBC05" d="M5.28 14.27c-.25-.72-.38-1.49-.38-2.27s.13-1.55.38-2.27V6.58H1.25C.45 8.18 0 9.98 0 12s.45 3.82 1.25 5.42l4.03-3.15z"/>
                    <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.34 0 3.26 2.64 1.25 6.58l4.03 3.15c.95-2.83 3.6-4.98 6.72-4.98z"/>
                </svg>
                <span>Sign up with Google</span>
            </a>

            <a href="<?= url('/auth/facebook?mode=register') ?>" class="btn-auth-social btn-auth-facebook" id="btn-facebook-register" title="Sign up with Facebook">
                <svg class="social-icon" width="20" height="20" viewBox="0 0 24 24">
                    <path fill="#FFFFFF" d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                </svg>
                <span>Sign up with Facebook</span>
            </a>
        </div>

        <!-- Divider -->
        <div class="auth-divider">
            <span class="auth-divider-line"></span>
            <span class="auth-divider-text">Or register with email</span>
            <span class="auth-divider-line"></span>
        </div>

        <!-- Sign Up Form -->
        <form action="<?= url('/register') ?>" method="POST" class="auth-form" id="register-form">
            <?= csrf_field() ?>

            <!-- Full Name -->
            <div class="auth-form-group">
                <label for="name" class="auth-label">Full Name</label>
                <div class="auth-input-wrapper <?= !empty($errors['name']) ? 'has-error' : '' ?>">
                    <div class="auth-input-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </div>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        required 
                        autocomplete="name"
                        value="<?= \App\Core\View::e($old['name'] ?? '') ?>"
                        placeholder="e.g. Abrar Hossain"
                        class="auth-input"
                    >
                </div>
                <?php if (!empty($errors['name'])): ?>
                    <span class="auth-field-error"><?= \App\Core\View::e($errors['name'][0]) ?></span>
                <?php endif; ?>
            </div>

            <!-- Email Address -->
            <div class="auth-form-group">
                <label for="email" class="auth-label">Email Address</label>
                <div class="auth-input-wrapper <?= !empty($errors['email']) ? 'has-error' : '' ?>">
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
                        value="<?= \App\Core\View::e($old['email'] ?? '') ?>"
                        placeholder="abrar@example.com"
                        class="auth-input"
                    >
                </div>
                <?php if (!empty($errors['email'])): ?>
                    <span class="auth-field-error"><?= \App\Core\View::e($errors['email'][0]) ?></span>
                <?php endif; ?>
            </div>

            <!-- Phone Number (Optional) -->
            <div class="auth-form-group">
                <div class="auth-label-row">
                    <label for="phone" class="auth-label">Phone Number</label>
                    <span class="auth-label-hint">For courier SMS updates</span>
                </div>
                <div class="auth-input-wrapper <?= !empty($errors['phone']) ? 'has-error' : '' ?>">
                    <div class="auth-input-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                        </svg>
                    </div>
                    <input 
                        type="tel" 
                        id="phone" 
                        name="phone" 
                        autocomplete="tel"
                        value="<?= \App\Core\View::e($old['phone'] ?? '') ?>"
                        placeholder="+880 1700-000000"
                        class="auth-input"
                    >
                </div>
                <?php if (!empty($errors['phone'])): ?>
                    <span class="auth-field-error"><?= \App\Core\View::e($errors['phone'][0]) ?></span>
                <?php endif; ?>
            </div>

            <!-- Password Fields Grid -->
            <div class="auth-form-row">
                <!-- Password -->
                <div class="auth-form-group">
                    <label for="password" class="auth-label">Password</label>
                    <div class="auth-input-wrapper <?= !empty($errors['password']) ? 'has-error' : '' ?>">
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
                    <?php if (!empty($errors['password'])): ?>
                        <span class="auth-field-error"><?= \App\Core\View::e($errors['password'][0]) ?></span>
                    <?php endif; ?>
                </div>

                <!-- Confirm Password -->
                <div class="auth-form-group">
                    <label for="password_confirmation" class="auth-label">Confirm Password</label>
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
                            placeholder="Repeat password"
                            class="auth-input"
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
            </div>

            <!-- Password Requirement Notice -->
            <div class="auth-password-hint">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="16" x2="12" y2="12"></line>
                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                </svg>
                <span>Password must be at least 8 characters with numbers &amp; letters</span>
            </div>

            <!-- Submit CTA -->
            <button type="submit" class="btn-auth-primary" id="btn-register-submit">
                <span>Create ubuyee Account</span>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            </button>

            <!-- Terms notice -->
            <p class="auth-terms-note">
                By creating an account, you agree to ubuyee's 
                <a href="<?= url('/terms') ?>">Terms of Service</a> &amp; 
                <a href="<?= url('/privacy') ?>">Privacy Policy</a>.
            </p>
        </form>

        <!-- Switch to Login -->
        <div class="auth-footer-prompt">
            <span>Already registered with ubuyee?</span>
            <a href="<?= url('/login') ?>" class="auth-switch-link">Sign In &rarr;</a>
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
   TechStore Premium Customer Registration Stylesheet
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
    width: 420px;
    height: 420px;
    top: -120px;
    left: calc(50% - 210px);
    background: rgba(234, 88, 12, 0.08);
}

.auth-glow-2 {
    width: 360px;
    height: 360px;
    bottom: -80px;
    right: 15%;
    background: rgba(249, 115, 22, 0.05);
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

.auth-card-register {
    max-width: 500px;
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

/* Social Authentication */
.auth-social-buttons {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-bottom: 6px;
}

.btn-auth-social {
    width: 100%;
    height: 46px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    padding: 10px 16px;
    border-radius: 12px;
    font-size: 13.5px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    box-sizing: border-box;
    cursor: pointer;
    user-select: none;
}

.btn-auth-google {
    background: #FFFFFF;
    color: #1E293B;
    border: 1.5px solid #E2E8F0;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
}

.btn-auth-google:hover {
    background: #F8FAFC;
    border-color: #CBD5E1;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
    transform: translateY(-1px);
    color: #0F172A;
}

.btn-auth-google:active {
    transform: translateY(0);
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);
}

.btn-auth-facebook {
    background: #1877F2;
    color: #FFFFFF;
    border: 1.5px solid #1877F2;
    box-shadow: 0 2px 6px rgba(24, 119, 242, 0.25);
}

.btn-auth-facebook:hover {
    background: #166FE5;
    border-color: #166FE5;
    box-shadow: 0 4px 14px rgba(24, 119, 242, 0.35);
    transform: translateY(-1px);
    color: #FFFFFF;
}

.btn-auth-facebook:active {
    transform: translateY(0);
}

.btn-auth-social .social-icon {
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Auth Divider */
.auth-divider {
    display: flex;
    align-items: center;
    gap: 14px;
    margin: 18px 0 20px;
}

.auth-divider-line {
    flex: 1;
    height: 1px;
    background: #E2E8F0;
}

.auth-divider-text {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.06em;
    color: #94A3B8;
    text-transform: uppercase;
    white-space: nowrap;
}

/* Form Controls */
.auth-form {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.auth-form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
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

.auth-label-hint {
    font-size: 11.5px;
    color: #94A3B8;
}

.auth-input-wrapper {
    position: relative;
    display: flex;
    align-items: center;
}

.auth-input-wrapper.has-error .auth-input {
    border-color: #EF4444;
    background: #FFF5F5;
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
    box-shadow: 0 0 0 4px rgba(234, 88, 12, 0.15);
}

.auth-input-wrapper:focus-within .auth-input-icon {
    color: #EA580C;
}

.auth-input::placeholder {
    color: #94A3B8;
}

/* Field Inline Error */
.auth-field-error {
    color: #DC2626;
    font-size: 12px;
    margin-top: 5px;
    display: block;
    font-weight: 500;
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

/* Password hint */
.auth-password-hint {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    color: #64748B;
    background: #F8FAFC;
    padding: 8px 12px;
    border-radius: 8px;
    border: 1px solid #E2E8F0;
}

.auth-password-hint svg {
    color: #EA580C;
    flex-shrink: 0;
}

/* Terms note */
.auth-terms-note {
    font-size: 12px;
    color: #64748B;
    text-align: center;
    line-height: 1.5;
    margin: 4px 0 0;
}

.auth-terms-note a {
    color: #EA580C;
    text-decoration: none;
    font-weight: 500;
}

.auth-terms-note a:hover {
    color: #C2410C;
    text-decoration: underline;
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
    margin-top: 4px;
}

.btn-auth-primary:hover:not(:disabled) {
    background: linear-gradient(135deg, #EA580C 0%, #C2410C 100%);
    box-shadow: 0 8px 24px rgba(234, 88, 12, 0.35);
    transform: translateY(-1px);
}

.btn-auth-primary:active {
    transform: translateY(0);
}

.btn-auth-primary:disabled {
    opacity: 0.7;
    cursor: not-allowed;
}

.btn-auth-primary svg {
    transition: transform 0.2s ease;
}

.btn-auth-primary:hover:not(:disabled) svg {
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

/* Auth Card Skeleton Loading Overlay */
.auth-skeleton-overlay {
    position: absolute;
    inset: 0;
    background: #FFFFFF;
    border-radius: 24px;
    padding: 38px 34px;
    z-index: 20;
    display: flex;
    flex-direction: column;
    gap: 13px;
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
    margin: 0 auto 8px;
    border-radius: 6px;
}

.sk-btn-social {
    width: 100%;
    height: 46px;
    border-radius: 12px;
}

.sk-divider {
    width: 70%;
    height: 12px;
    margin: 4px auto;
    border-radius: 4px;
}

.sk-input-group {
    width: 100%;
    height: 48px;
    border-radius: 12px;
}

.sk-row-2col {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}

.sk-input-half {
    width: 100%;
    height: 48px;
    border-radius: 12px;
}

.sk-btn-primary {
    width: 100%;
    height: 50px;
    border-radius: 12px;
    margin-top: 4px;
}

.sk-footer {
    width: 60%;
    height: 16px;
    margin: 8px auto 0;
    border-radius: 6px;
}

@media (max-width: 768px) {
    .auth-input {
        font-size: 16px !important; /* Prevents iOS Safari auto-zoom on focus */
    }
}

@media (max-width: 640px) {
    .auth-page-wrapper {
        padding: 30px 16px;
        min-height: calc(100vh - 100px);
    }

    .auth-card-register {
        max-width: 100%;
        padding: 32px 22px;
    }

    .auth-form-row {
        grid-template-columns: 1fr;
        gap: 16px;
    }

    .sk-row-2col {
        grid-template-columns: 1fr;
        gap: 14px;
    }
}

@media (max-width: 480px) {
    .auth-page-wrapper {
        padding: 20px 12px;
    }

    .auth-card {
        padding: 26px 16px;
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
        font-size: clamp(20px, 5vw, 22px);
        margin-bottom: 6px;
    }

    .auth-subtitle {
        font-size: 12.5px;
        line-height: 1.45;
    }

    .btn-auth-social {
        height: 46px;
        min-height: 44px;
        font-size: 13px;
        padding: 8px 12px;
        gap: 10px;
    }

    .auth-input {
        height: 48px;
        min-height: 44px;
        font-size: 16px !important;
        padding: 10px 14px 10px 38px;
    }

    .auth-input-icon {
        left: 12px;
    }

    .auth-password-toggle {
        min-width: 44px;
        min-height: 44px;
    }

    .auth-password-hint {
        font-size: 11.5px;
        gap: 6px;
        padding: 8px 10px;
    }

    .btn-auth-primary {
        height: 50px;
        min-height: 48px;
        font-size: 15px;
    }

    .auth-terms-note {
        font-size: 11.5px;
        line-height: 1.5;
        margin-top: 10px;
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
        padding: 26px 16px;
        border-radius: 18px;
    }
}

@media (max-width: 360px) {
    .auth-page-wrapper {
        padding: 16px 8px;
    }

    .auth-card {
        padding: 20px 12px;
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

    .btn-auth-social {
        font-size: 12px;
        padding: 6px 10px;
    }

    .btn-auth-social .social-icon {
        width: 17px;
        height: 17px;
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
