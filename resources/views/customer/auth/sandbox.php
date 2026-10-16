<?php
/**
 * Developer OAuth Sandbox Simulation Screen
 * Shown when third-party Client ID is unset or during developer simulation.
 */
$provider = $provider ?? 'google';
$state = $state ?? '';
$mode = $mode ?? 'login';
$isGoogle = ($provider === 'google');
?>
<div class="auth-page-wrapper">
    <div class="auth-ambient-glow auth-glow-1"></div>
    <div class="auth-ambient-glow auth-glow-2"></div>

    <div class="auth-card" style="max-width: 520px;">
        <div class="auth-card-accent-bar" style="background: <?= $isGoogle ? 'linear-gradient(90deg, #4285F4, #34A853, #FBBC05, #EA4335)' : 'linear-gradient(90deg, #1877F2, #0D65D9, #084EB2)' ?>;"></div>

        <div class="auth-header">
            <div style="display:inline-flex;align-items:center;justify-content:center;width:56px;height:56px;border-radius:14px;background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);margin-bottom:12px;box-shadow:0 8px 24px rgba(0,0,0,0.2);">
                <?php if ($isGoogle): ?>
                    <svg width="28" height="28" viewBox="0 0 24 24">
                        <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.8-2.4 3.66v3.05h3.88c2.27-2.09 3.66-5.17 3.66-9.15z"/>
                        <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.25v3.15C3.26 21.36 7.34 24 12 24z"/>
                        <path fill="#FBBC05" d="M5.28 14.27c-.25-.72-.38-1.49-.38-2.27s.13-1.55.38-2.27V6.58H1.25C.45 8.18 0 9.98 0 12s.45 3.82 1.25 5.42l4.03-3.15z"/>
                        <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.34 0 3.26 2.64 1.25 6.58l4.03 3.15c.95-2.83 3.6-4.98 6.72-4.98z"/>
                    </svg>
                <?php else: ?>
                    <svg width="28" height="28" viewBox="0 0 24 24">
                        <path fill="#1877F2" d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                    </svg>
                <?php endif; ?>
            </div>

            <div class="auth-status-chip" style="background: rgba(59, 130, 246, 0.12); color: #60A5FA; border-color: rgba(59, 130, 246, 0.25);">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                <span>DEVELOPER OAUTH SANDBOX</span>
            </div>

            <h1 class="auth-title">Simulate <?= $isGoogle ? 'Google' : 'Facebook' ?> OAuth</h1>
            <p class="auth-subtitle">
                Third-party credentials are not yet populated in <code>.env</code> or <code>Admin Settings</code>. You can test the complete real-world login &amp; registration flow using this simulation console.
            </p>
        </div>

        <form action="<?= url('/auth/sandbox/simulate') ?>" method="POST" class="auth-form" style="gap:16px;">
            <?= csrf_field() ?>
            <input type="hidden" name="provider" value="<?= \App\Core\View::e($provider) ?>">
            <input type="hidden" name="state" value="<?= \App\Core\View::e($state) ?>">

            <div class="auth-form-group">
                <label class="auth-label">Full Name</label>
                <div class="auth-input-wrapper">
                    <input type="text" name="name" value="<?= $isGoogle ? 'Abrar Hossain' : 'Abrar Hasan' ?>" required class="auth-input">
                </div>
            </div>

            <div class="auth-form-group">
                <label class="auth-label">Email Address (Verified Profile)</label>
                <div class="auth-input-wrapper">
                    <input type="email" name="email" value="<?= $isGoogle ? 'contact@abrarhasan.dev' : 'abrar.facebook@example.com' ?>" required class="auth-input">
                </div>
                <span style="font-size:11px;color:var(--admin-muted,#94A3B8);margin-top:4px;display:block;">
                    Matching existing emails will automatically link account without creating duplicates.
                </span>
            </div>

            <div class="auth-form-group">
                <label class="auth-label">Provider Unique User ID</label>
                <div class="auth-input-wrapper">
                    <input type="text" name="provider_id" value="<?= ($isGoogle ? 'goog_sub_' : 'fb_uid_') . time() ?>" required class="auth-input" style="font-family:monospace;font-size:12px;">
                </div>
            </div>

            <button type="submit" class="btn-auth-primary" style="background: <?= $isGoogle ? '#4285F4' : '#1877F2' ?>; border-color: transparent;">
                <span>Authorize &amp; Continue with <?= $isGoogle ? 'Google' : 'Facebook' ?></span>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </button>
        </form>

        <div class="auth-footer-prompt" style="margin-top:20px;">
            <a href="<?= url('/login') ?>" class="auth-switch-link">&larr; Return to Sign In</a>
        </div>
    </div>
</div>
