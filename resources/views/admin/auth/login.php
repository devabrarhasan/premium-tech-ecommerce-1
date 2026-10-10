<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= \App\Core\View::e($pageTitle ?? 'Admin Sign In - ' . config('app.name')) ?></title>
    <style>
        :root {
            --bg-color: #F8FAFC;
            --surface-color: #FFFFFF;
            --card-color: #FFFFFF;
            --border-color: #E2E8F0;
            --text-color: #0F172A;
            --muted-color: #64748B;
            --accent-color: #2563EB;
            --accent-hover: #1D4ED8;
            --danger-color: #EF4444;
            --success-color: #10B981;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Inter", sans-serif;
            background: radial-gradient(circle at 50% 0%, #FFFFFF 0%, #F1F5F9 100%);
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
            border-radius: 16px;
            width: 100%;
            max-width: 420px;
            padding: 40px 36px;
            box-shadow: 0 20px 40px -15px rgba(15, 23, 42, 0.08), 0 1px 3px rgba(15, 23, 42, 0.05);
        }
        .header {
            text-align: center;
            margin-bottom: 28px;
        }
        .brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #EFF6FF;
            color: var(--accent-color);
            border: 1px solid #DBEAFE;
            padding: 4px 12px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 12px;
        }
        .brand-title {
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: #0F172A;
            margin-bottom: 6px;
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
            background: #EFF6FF;
            color: #2563EB;
            border: 1px solid #DBEAFE;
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
            padding: 11px 14px;
            background: #FFFFFF;
            border: 1px solid #CBD5E1;
            border-radius: 10px;
            color: #0F172A;
            font-size: 14px;
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .form-input::placeholder {
            color: #94A3B8;
        }
        .form-input:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
        .btn-submit {
            width: 100%;
            padding: 12px;
            background: var(--accent-color);
            color: #FFF;
            border: none;
            border-radius: 10px;
            font-size: 14.5px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s, transform 0.15s;
            margin-top: 6px;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.3);
        }
        .btn-submit:hover {
            background: var(--accent-hover);
            transform: translateY(-1px);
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
        }
        .footer-note a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="header">
            <div class="brand-badge">Admin Console</div>
            <h1 class="brand-title"><?= \App\Core\View::e(config('app.name', 'Nexora')) ?></h1>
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
                Sign In to Console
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
