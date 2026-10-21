<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= \App\Core\View::e($pageTitle ?? 'Admin Sign In - ' . config('app.name')) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-color: #FAFAFA;
            --surface-color: #FFFFFF;
            --card-color: #FFFFFF;
            --border-color: #E2E8F0;
            --text-color: #0F172A;
            --muted-color: #64748B;
            --accent-color: #F97316;
            --accent-hover: #EA580C;
            --accent-light: #FFF7ED;
            --accent-border: #FFEDD5;
            --accent-glow: rgba(249, 115, 22, 0.25);
            --danger-color: #EF4444;
            --success-color: #10B981;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: radial-gradient(circle at 50% 0%, #FFF7ED 0%, #FAFAFA 55%, #F1F5F9 100%);
            color: var(--text-color);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .login-card {
            background-color: var(--card-color);
            border: 1px solid var(--border-color);
            border-top: 4px solid var(--accent-color);
            border-radius: 18px;
            width: 100%;
            max-width: 420px;
            padding: 40px 36px;
            box-shadow: 0 20px 40px -15px rgba(249, 115, 22, 0.08), 0 10px 25px -5px rgba(15, 23, 42, 0.06), 0 1px 3px rgba(15, 23, 42, 0.04);
            position: relative;
        }
        .header {
            text-align: center;
            margin-bottom: 28px;
        }
        .logo-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 16px;
            min-height: 52px;
        }
        .logo-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: transform 0.2s ease;
        }
        .logo-link:hover {
            transform: scale(1.02);
        }
        .site-logo-img {
            max-height: 54px;
            max-width: 220px;
            width: auto;
            height: auto;
            object-fit: contain;
            display: block;
        }
        .logo-icon-wrap {
            display: flex;
            justify-content: center;
        }
        .logo-icon {
            width: 50px;
            height: 50px;
            border-radius: 14px;
            background: linear-gradient(135deg, #F97316 0%, #EA580C 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FFFFFF;
            font-weight: 800;
            font-size: 24px;
            box-shadow: 0 8px 20px rgba(249, 115, 22, 0.35);
        }
        .brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--accent-light);
            color: var(--accent-hover);
            border: 1px solid var(--accent-border);
            padding: 5px 14px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-bottom: 10px;
        }
        .brand-subtitle {
            font-size: 13.5px;
            color: var(--muted-color);
        }
        .alert {
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
        }
        .alert-error {
            background: #FEF2F2;
            color: #DC2626;
            border: 1px solid #FEE2E2;
        }
        .alert-success {
            background: #ECFDF5;
            color: #059669;
            border: 1px solid #A7F3D0;
        }
        .alert-info {
            background: var(--accent-light);
            color: #C2410C;
            border: 1px solid var(--accent-border);
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }
        .form-input {
            width: 100%;
            padding: 12px 14px;
            background: #FFFFFF;
            border: 1px solid #CBD5E1;
            border-radius: 11px;
            color: #0F172A;
            font-size: 14px;
            outline: none;
            transition: all 0.2s ease;
        }
        .form-input::placeholder {
            color: #94A3B8;
        }
        .form-input:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px var(--accent-glow);
        }
        .btn-submit {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #F97316 0%, #EA580C 100%);
            color: #FFF;
            border: none;
            border-radius: 11px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-top: 6px;
            box-shadow: 0 6px 18px rgba(249, 115, 22, 0.35);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .btn-submit:hover {
            background: linear-gradient(135deg, #FB923C 0%, #F97316 100%);
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(249, 115, 22, 0.45);
        }
        .btn-submit:active {
            transform: translateY(0);
        }
        .footer-note {
            margin-top: 24px;
            text-align: center;
            font-size: 12.5px;
            color: var(--muted-color);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }
        .footer-note a {
            color: var(--accent-color);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.15s;
        }
        .footer-note a:hover {
            color: var(--accent-hover);
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="header">
            <?php
                $siteLogo = function_exists('setting') ? setting('site_logo') : null;
                if (empty($siteLogo)) {
                    $siteLogo = '/uploads/settings/logo_6acd132a1012d.png';
                }
                $storeName = function_exists('setting') ? setting('store_name', config('app.name', 'Ubuyee')) : config('app.name', 'Ubuyee');
            ?>

            <div class="logo-wrapper">
                <a href="<?= url('/') ?>" class="logo-link" title="<?= \App\Core\View::e($storeName) ?>">
                    <?php if (!empty($siteLogo)): ?>
                        <img 
                            src="<?= \App\Core\View::e(asset($siteLogo)) ?>?v=<?= time() ?>" 
                            alt="<?= \App\Core\View::e($storeName) ?>" 
                            class="site-logo-img"
                            onerror="this.style.display='none'; document.getElementById('logo-fallback-wrap').style.display='flex';"
                        >
                    <?php endif; ?>
                    <div id="logo-fallback-wrap" class="logo-icon-wrap" style="<?= !empty($siteLogo) ? 'display:none;' : '' ?>">
                        <div class="logo-icon">U</div>
                    </div>
                </a>
            </div>

            <div class="brand-badge">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                <span>Admin Console</span>
            </div>
            
            <p class="brand-subtitle">Enter your administrator credentials</p>
        </div>

        <?php if ($error = \App\Core\Session::getFlash('error')): ?>
            <div class="alert alert-error">
                <span>⚠️</span>
                <span><?= \App\Core\View::e($error) ?></span>
            </div>
        <?php endif; ?>

        <?php if ($success = \App\Core\Session::getFlash('success')): ?>
            <div class="alert alert-success">
                <span>✓</span>
                <span><?= \App\Core\View::e($success) ?></span>
            </div>
        <?php endif; ?>

        <?php if ($info = \App\Core\Session::getFlash('info')): ?>
            <div class="alert alert-info">
                <span>ℹ️</span>
                <span><?= \App\Core\View::e($info) ?></span>
            </div>
        <?php endif; ?>

        <form action="<?= url('/admin/login') ?>" method="POST">
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="email" class="form-label">Admin Email</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    class="form-input" 
                    value="<?= \App\Core\View::e(\App\Core\Session::getFlash('old_email', '')) ?>" 
                    placeholder="admin@techstore.com"
                    required 
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    class="form-input" 
                    placeholder="••••••••••••"
                    required
                >
            </div>

            <button type="submit" class="btn-submit">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path><polyline points="10 17 15 12 10 7"></polyline><line x1="15" y1="12" x2="3" y2="12"></line></svg>
                <span>Sign In to Console</span>
            </button>
        </form>

        <div class="footer-note">
            <span>🔒 Strict Access Control</span>
            <span>&bull;</span>
            <a href="<?= url('/') ?>">Return to Storefront</a>
        </div>
    </div>
</body>
</html>
