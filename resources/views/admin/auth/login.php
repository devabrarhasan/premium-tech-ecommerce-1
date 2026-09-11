<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= \App\Core\View::e($pageTitle ?? 'Admin Sign In - ' . config('app.name')) ?></title>
    <style>
        :root {
            --bg-color: #090B0E;
            --surface-color: #0E1117;
            --card-color: #141820;
            --border-color: #1E232F;
            --text-color: #E6EDF3;
            --muted-color: #7D8590;
            --accent-color: #2563EB;
            --accent-hover: #1D4ED8;
            --danger-color: #EF4444;
            --success-color: #10B981;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Inter", sans-serif;
            background-color: var(--bg-color);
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
            border-radius: 12px;
            width: 100%;
            max-width: 420px;
            padding: 36px 32px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }
        .header {
            text-align: center;
            margin-bottom: 28px;
        }
        .brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(37, 99, 235, 0.15);
            color: #60A5FA;
            border: 1px solid rgba(37, 99, 235, 0.3);
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 12px;
        }
        .brand-title {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: #FFF;
            margin-bottom: 6px;
        }
        .brand-subtitle {
            font-size: 13px;
            color: var(--muted-color);
        }
        .alert {
            padding: 12px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .alert-error {
            background: rgba(239, 68, 68, 0.12);
            color: #F87171;
            border: 1px solid rgba(239, 68, 68, 0.25);
        }
        .alert-success {
            background: rgba(16, 185, 129, 0.12);
            color: #34D399;
            border: 1px solid rgba(16, 185, 129, 0.25);
        }
        .alert-info {
            background: rgba(37, 99, 235, 0.12);
            color: #60A5FA;
            border: 1px solid rgba(37, 99, 235, 0.25);
        }
        .form-group {
            margin-bottom: 18px;
        }
        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #C9D1D9;
            margin-bottom: 6px;
        }
        .form-input {
            width: 100%;
            padding: 10px 14px;
            background: var(--surface-color);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            color: #FFF;
            font-size: 14px;
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .form-input:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2);
        }
        .btn-submit {
            width: 100%;
            padding: 11px;
            background: var(--accent-color);
            color: #FFF;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s;
            margin-top: 6px;
        }
        .btn-submit:hover {
            background: var(--accent-hover);
        }
        .footer-note {
            margin-top: 24px;
            text-align: center;
            font-size: 12px;
            color: var(--muted-color);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }
        .footer-note a {
            color: var(--muted-color);
            text-decoration: none;
        }
        .footer-note a:hover {
            color: #FFF;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="header">
            <div class="brand-badge">Admin Console</div>
            <h1 class="brand-title"><?= \App\Core\View::e(config('app.name', 'TechStore')) ?></h1>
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

        <form action="/admin/login" method="POST">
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
            <a href="/">Return to Storefront</a>
        </div>
    </div>
</body>
</html>
