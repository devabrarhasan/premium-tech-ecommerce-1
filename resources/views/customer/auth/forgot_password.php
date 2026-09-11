<div style="max-width: 440px; width: 100%; margin: 0 auto;">
    <div style="background: var(--surface-color); border: 1px solid var(--border-color); border-radius: 20px; padding: 36px; box-shadow: 0 20px 50px rgba(0,0,0,0.5);">
        <div style="text-align: center; margin-bottom: 28px;">
            <h1 style="font-size: 24px; font-weight: 700; letter-spacing: -0.02em; margin-bottom: 8px;">Reset Password</h1>
            <p style="color: var(--text-secondary); font-size: 14px;">Enter your email to receive a password reset link.</p>
        </div>

        <?php if ($error = \App\Core\Session::getFlash('error')): ?>
            <div style="background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.3); color: #F87171; padding: 12px 16px; border-radius: 12px; font-size: 14px; margin-bottom: 20px;">
                <?= \App\Core\View::e($error) ?>
            </div>
        <?php endif; ?>

        <?php if ($success = \App\Core\Session::getFlash('success')): ?>
            <div style="background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.3); color: #34D399; padding: 12px 16px; border-radius: 12px; font-size: 14px; margin-bottom: 20px;">
                <?= \App\Core\View::e($success) ?>
            </div>
        <?php endif; ?>

        <?php if ($demoToken = \App\Core\Session::getFlash('demo_reset_token')): ?>
            <div style="background: rgba(59, 130, 246, 0.1); border: 1px solid rgba(59, 130, 246, 0.25); color: #93C5FD; padding: 14px; border-radius: 12px; font-size: 13px; margin-bottom: 20px;">
                <strong>Local Test Reset Link:</strong><br>
                <a href="/reset-password?token=<?= urlencode($demoToken) ?>" style="color: #60A5FA; word-break: break-all; text-decoration: underline;">
                    Click here to reset password with token
                </a>
            </div>
        <?php endif; ?>

        <form action="/forgot-password" method="POST" style="display: flex; flex-direction: column; gap: 18px;">
            <?= csrf_field() ?>

            <div>
                <label for="email" style="display: block; font-size: 13px; font-weight: 500; margin-bottom: 6px; color: var(--text-primary);">Registered Email</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    required 
                    placeholder="name@example.com"
                    style="width: 100%; background: #060709; border: 1px solid var(--border-color); border-radius: 12px; padding: 12px 16px; color: #FFF; font-size: 14px; outline: none;"
                >
            </div>

            <button 
                type="submit" 
                style="width: 100%; background: var(--accent); color: #FFF; border: none; border-radius: 12px; padding: 13px; font-size: 15px; font-weight: 600; cursor: pointer; transition: opacity 0.2s; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);"
            >
                Send Reset Instructions
            </button>
        </form>

        <div style="text-align: center; margin-top: 24px; padding-top: 20px; border-top: 1px solid var(--border-color); font-size: 14px;">
            <a href="/login" style="color: var(--text-secondary); text-decoration: none;">&larr; Return to Sign In</a>
        </div>
    </div>
</div>
