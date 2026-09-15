<div style="max-width: 440px; width: 100%; margin: 0 auto;">
    <div style="background: var(--surface-color); border: 1px solid var(--border-color); border-radius: 20px; padding: 36px; box-shadow: 0 20px 50px rgba(0,0,0,0.5);">
        <div style="text-align: center; margin-bottom: 28px;">
            <h1 style="font-size: 26px; font-weight: 700; letter-spacing: -0.02em; margin-bottom: 8px;">Welcome Back</h1>
            <p style="color: var(--text-secondary); font-size: 14px;">Sign in to access your orders, wishlist, and profile.</p>
        </div>

        <?php if ($error = \App\Core\Session::getFlash('error')): ?>
            <div role="alert" style="background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.3); color: #F87171; padding: 12px 16px; border-radius: 12px; font-size: 14px; margin-bottom: 20px;">
                <?= \App\Core\View::e($error) ?>
            </div>
        <?php endif; ?>

        <?php if ($success = \App\Core\Session::getFlash('success')): ?>
            <div role="status" style="background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.3); color: #34D399; padding: 12px 16px; border-radius: 12px; font-size: 14px; margin-bottom: 20px;">
                <?= \App\Core\View::e($success) ?>
            </div>
        <?php endif; ?>

        <?php if ($info = \App\Core\Session::getFlash('info')): ?>
            <div role="status" style="background: rgba(59, 130, 246, 0.15); border: 1px solid rgba(59, 130, 246, 0.3); color: #60A5FA; padding: 12px 16px; border-radius: 12px; font-size: 14px; margin-bottom: 20px;">
                <?= \App\Core\View::e($info) ?>
            </div>
        <?php endif; ?>

        <form action="/login" method="POST" style="display: flex; flex-direction: column; gap: 18px;">
            <?= csrf_field() ?>

            <div>
                <label for="email" style="display: block; font-size: 13px; font-weight: 500; margin-bottom: 6px; color: var(--text-primary);">Email Address</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    required 
                    value="<?= \App\Core\View::e(\App\Core\Session::getFlash('old_email', '')) ?>"
                    placeholder="name@example.com"
                    style="width: 100%; background: #060709; border: 1px solid var(--border-color); border-radius: 12px; padding: 12px 16px; color: #FFF; font-size: 14px; outline: none; transition: border-color 0.2s;"
                    onfocus="this.style.borderColor='var(--accent)'"
                    onblur="this.style.borderColor='var(--border-color)'"
                >
            </div>

            <div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                    <label for="password" style="font-size: 13px; font-weight: 500; color: var(--text-primary);">Password</label>
                    <a href="/forgot-password" style="color: #60A5FA; font-size: 12px; text-decoration: none;">Forgot password?</a>
                </div>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    required 
                    placeholder="Enter your password"
                    style="width: 100%; background: #060709; border: 1px solid var(--border-color); border-radius: 12px; padding: 12px 16px; color: #FFF; font-size: 14px; outline: none; transition: border-color 0.2s;"
                    onfocus="this.style.borderColor='var(--accent)'"
                    onblur="this.style.borderColor='var(--border-color)'"
                >
            </div>

            <button 
                type="submit" 
                style="width: 100%; background: var(--accent); color: #FFF; border: none; border-radius: 12px; padding: 13px; font-size: 15px; font-weight: 600; cursor: pointer; transition: opacity 0.2s; margin-top: 6px; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);"
                onmouseover="this.style.opacity='0.9'"
                onmouseout="this.style.opacity='1'"
            >
                Sign In
            </button>
        </form>

        <div style="text-align: center; margin-top: 24px; padding-top: 20px; border-top: 1px solid var(--border-color); font-size: 14px; color: var(--text-secondary);">
            Don't have an account? <a href="/register" style="color: #60A5FA; text-decoration: none; font-weight: 600;">Create account</a>
        </div>
    </div>
</div>
