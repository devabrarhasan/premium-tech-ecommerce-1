<div style="max-width: 440px; width: 100%; margin: 0 auto;">
    <div style="background: var(--surface-color); border: 1px solid var(--border-color); border-radius: 20px; padding: 36px; box-shadow: 0 20px 50px rgba(0,0,0,0.5);">
        <div style="text-align: center; margin-bottom: 28px;">
            <h1 style="font-size: 24px; font-weight: 700; letter-spacing: -0.02em; margin-bottom: 8px;">Create New Password</h1>
            <p style="color: var(--text-secondary); font-size: 14px;">Set a strong password for your account.</p>
        </div>

        <?php if ($error = \App\Core\Session::getFlash('error')): ?>
            <div style="background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.3); color: #F87171; padding: 12px 16px; border-radius: 12px; font-size: 14px; margin-bottom: 20px;">
                <?= \App\Core\View::e($error) ?>
            </div>
        <?php endif; ?>

        <form action="/reset-password" method="POST" style="display: flex; flex-direction: column; gap: 18px;">
            <?= csrf_field() ?>
            <input type="hidden" name="token" value="<?= \App\Core\View::e($token ?? '') ?>">

            <div>
                <label for="password" style="display: block; font-size: 13px; font-weight: 500; margin-bottom: 6px; color: var(--text-primary);">New Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    required 
                    placeholder="Minimum 8 characters"
                    style="width: 100%; background: #060709; border: 1px solid var(--border-color); border-radius: 12px; padding: 12px 16px; color: #FFF; font-size: 14px; outline: none;"
                >
            </div>

            <div>
                <label for="password_confirmation" style="display: block; font-size: 13px; font-weight: 500; margin-bottom: 6px; color: var(--text-primary);">Confirm New Password</label>
                <input 
                    type="password" 
                    id="password_confirmation" 
                    name="password_confirmation" 
                    required 
                    placeholder="Repeat new password"
                    style="width: 100%; background: #060709; border: 1px solid var(--border-color); border-radius: 12px; padding: 12px 16px; color: #FFF; font-size: 14px; outline: none;"
                >
            </div>

            <button 
                type="submit" 
                style="width: 100%; background: var(--accent); color: #FFF; border: none; border-radius: 12px; padding: 13px; font-size: 15px; font-weight: 600; cursor: pointer; transition: opacity 0.2s; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);"
            >
                Save New Password
            </button>
        </form>

        <div style="text-align: center; margin-top: 24px; padding-top: 20px; border-top: 1px solid var(--border-color); font-size: 14px;">
            <a href="/login" style="color: var(--text-secondary); text-decoration: none;">&larr; Cancel and Sign In</a>
        </div>
    </div>
</div>
