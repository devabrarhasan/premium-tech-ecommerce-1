<div style="max-width: 480px; width: 100%; margin: 0 auto;">
    <div style="background: var(--surface-color); border: 1px solid var(--border-color); border-radius: 20px; padding: 36px; box-shadow: 0 20px 50px rgba(0,0,0,0.5);">
        <div style="text-align: center; margin-bottom: 28px;">
            <h1 style="font-size: 26px; font-weight: 700; letter-spacing: -0.02em; margin-bottom: 8px;">Create an Account</h1>
            <p style="color: var(--text-secondary); font-size: 14px;">Join to explore exclusive technology deals and fast checkout.</p>
        </div>

        <?php if ($error = \App\Core\Session::getFlash('error')): ?>
            <div role="alert" style="background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.3); color: #F87171; padding: 12px 16px; border-radius: 12px; font-size: 14px; margin-bottom: 20px;">
                <?= \App\Core\View::e($error) ?>
            </div>
        <?php endif; ?>

        <?php 
            $old = \App\Core\Session::getFlash('old_input', []); 
            $errors = \App\Core\Session::getFlash('errors', []);
        ?>

        <form action="/register" method="POST" style="display: flex; flex-direction: column; gap: 16px;">
            <?= csrf_field() ?>

            <div>
                <label for="name" style="display: block; font-size: 13px; font-weight: 500; margin-bottom: 6px; color: var(--text-primary);">Full Name</label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    required 
                    value="<?= \App\Core\View::e($old['name'] ?? '') ?>"
                    placeholder="Abrar Hossain"
                    style="width: 100%; background: #060709; border: 1px solid var(--border-color); border-radius: 12px; padding: 12px 16px; color: #FFF; font-size: 14px; outline: none;"
                >
                <?php if (!empty($errors['name'])): ?>
                    <span style="color: #F87171; font-size: 12px; margin-top: 4px; display: block;"><?= \App\Core\View::e($errors['name'][0]) ?></span>
                <?php endif; ?>
            </div>

            <div>
                <label for="email" style="display: block; font-size: 13px; font-weight: 500; margin-bottom: 6px; color: var(--text-primary);">Email Address</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    required 
                    value="<?= \App\Core\View::e($old['email'] ?? '') ?>"
                    placeholder="abrar@example.com"
                    style="width: 100%; background: #060709; border: 1px solid var(--border-color); border-radius: 12px; padding: 12px 16px; color: #FFF; font-size: 14px; outline: none;"
                >
                <?php if (!empty($errors['email'])): ?>
                    <span style="color: #F87171; font-size: 12px; margin-top: 4px; display: block;"><?= \App\Core\View::e($errors['email'][0]) ?></span>
                <?php endif; ?>
            </div>

            <div>
                <label for="phone" style="display: block; font-size: 13px; font-weight: 500; margin-bottom: 6px; color: var(--text-primary);">Phone Number (Optional)</label>
                <input 
                    type="text" 
                    id="phone" 
                    name="phone" 
                    value="<?= \App\Core\View::e($old['phone'] ?? '') ?>"
                    placeholder="+880 1700-000000"
                    style="width: 100%; background: #060709; border: 1px solid var(--border-color); border-radius: 12px; padding: 12px 16px; color: #FFF; font-size: 14px; outline: none;"
                >
            </div>

            <div>
                <label for="password" style="display: block; font-size: 13px; font-weight: 500; margin-bottom: 6px; color: var(--text-primary);">Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    required 
                    placeholder="Minimum 8 characters"
                    style="width: 100%; background: #060709; border: 1px solid var(--border-color); border-radius: 12px; padding: 12px 16px; color: #FFF; font-size: 14px; outline: none;"
                >
                <?php if (!empty($errors['password'])): ?>
                    <span style="color: #F87171; font-size: 12px; margin-top: 4px; display: block;"><?= \App\Core\View::e($errors['password'][0]) ?></span>
                <?php endif; ?>
            </div>

            <div>
                <label for="password_confirmation" style="display: block; font-size: 13px; font-weight: 500; margin-bottom: 6px; color: var(--text-primary);">Confirm Password</label>
                <input 
                    type="password" 
                    id="password_confirmation" 
                    name="password_confirmation" 
                    required 
                    placeholder="Repeat your password"
                    style="width: 100%; background: #060709; border: 1px solid var(--border-color); border-radius: 12px; padding: 12px 16px; color: #FFF; font-size: 14px; outline: none;"
                >
            </div>

            <button 
                type="submit" 
                style="width: 100%; background: var(--accent); color: #FFF; border: none; border-radius: 12px; padding: 13px; font-size: 15px; font-weight: 600; cursor: pointer; transition: opacity 0.2s; margin-top: 6px; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);"
            >
                Create Account
            </button>
        </form>

        <div style="text-align: center; margin-top: 24px; padding-top: 20px; border-top: 1px solid var(--border-color); font-size: 14px; color: var(--text-secondary);">
            Already have an account? <a href="/login" style="color: #60A5FA; text-decoration: none; font-weight: 600;">Sign In</a>
        </div>
    </div>
</div>
