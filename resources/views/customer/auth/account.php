<div style="max-width: 800px; width: 100%; margin: 0 auto;">
    <div style="background: var(--surface-color); border: 1px solid var(--border-color); border-radius: 20px; padding: 36px; box-shadow: 0 20px 50px rgba(0,0,0,0.5);">
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border-color); padding-bottom: 20px; margin-bottom: 24px;">
            <div>
                <span style="color: #34D399; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;">Authenticated Customer</span>
                <h1 style="font-size: 26px; font-weight: 700; margin-top: 4px;">Welcome back, <?= \App\Core\View::e($user->name ?? 'Customer') ?></h1>
            </div>
            <form action="/logout" method="POST" style="margin: 0;">
                <?= csrf_field() ?>
                <button type="submit" style="background: rgba(239, 68, 68, 0.15); color: #F87171; border: 1px solid rgba(239, 68, 68, 0.3); border-radius: 10px; padding: 8px 18px; font-size: 13px; font-weight: 600; cursor: pointer;">
                    Sign Out
                </button>
            </form>
        </div>

        <?php if ($success = \App\Core\Session::getFlash('success')): ?>
            <div style="background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.3); color: #34D399; padding: 12px 16px; border-radius: 12px; font-size: 14px; margin-bottom: 24px;">
                <?= \App\Core\View::e($success) ?>
            </div>
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px;">
            <div style="background: rgba(255, 255, 255, 0.02); border: 1px solid var(--border-color); border-radius: 14px; padding: 20px;">
                <span style="color: var(--text-secondary); font-size: 12px; display: block; margin-bottom: 4px;">Email</span>
                <strong style="color: var(--text-primary); font-size: 15px;"><?= \App\Core\View::e($user->email ?? '') ?></strong>
            </div>
            <div style="background: rgba(255, 255, 255, 0.02); border: 1px solid var(--border-color); border-radius: 14px; padding: 20px;">
                <span style="color: var(--text-secondary); font-size: 12px; display: block; margin-bottom: 4px;">Phone</span>
                <strong style="color: var(--text-primary); font-size: 15px;"><?= \App\Core\View::e($user->phone ?? 'Not provided') ?></strong>
            </div>
            <div style="background: rgba(255, 255, 255, 0.02); border: 1px solid var(--border-color); border-radius: 14px; padding: 20px;">
                <span style="color: var(--text-secondary); font-size: 12px; display: block; margin-bottom: 4px;">Account Status</span>
                <span style="display: inline-block; background: rgba(16, 185, 129, 0.15); color: #34D399; padding: 2px 10px; border-radius: 9999px; font-size: 12px; font-weight: 600;">
                    <?= \App\Core\View::e(ucfirst($user->status ?? 'Active')) ?>
                </span>
            </div>
        </div>
    </div>
</div>
