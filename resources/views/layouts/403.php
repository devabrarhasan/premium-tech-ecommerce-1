<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 Forbidden - <?= htmlspecialchars((string) config('app.name', 'TechStore'), ENT_QUOTES, 'UTF-8') ?></title>
    <style>
        :root {
            --bg-color: #0B0D10;
            --surface-color: #111318;
            --border-color: #1F242D;
            --text-primary: #F6F7F9;
            --text-secondary: #8B919C;
            --accent: #2563EB;
            --danger: #EF4444;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background-color: var(--bg-color);
            color: var(--text-primary);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Inter", sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 24px;
        }
        .box {
            text-align: center;
            max-width: 480px;
            background: var(--surface-color);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 48px 32px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
        }
        .code {
            font-size: 64px;
            font-weight: 900;
            color: var(--danger);
            line-height: 1;
            margin-bottom: 12px;
            letter-spacing: -0.04em;
        }
        .badge {
            display: inline-block;
            background: rgba(239, 68, 68, 0.15);
            color: #F87171;
            border: 1px solid rgba(239, 68, 68, 0.3);
            padding: 4px 12px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 16px;
        }
        h1 { font-size: 22px; margin-bottom: 8px; font-weight: 700; }
        p { color: var(--text-secondary); font-size: 14px; margin-bottom: 24px; line-height: 1.6; }
        .actions { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--accent);
            color: #FFF;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            transition: opacity 0.2s;
        }
        .btn:hover { opacity: 0.9; }
        .btn-secondary {
            background: rgba(255, 255, 255, 0.06);
            color: var(--text-primary);
            border: 1px solid var(--border-color);
        }
    </style>
</head>
<body>
    <div class="box">
        <div class="badge">Access Denied</div>
        <div class="code">403</div>
        <h1>Access Forbidden</h1>
        <p><?= htmlspecialchars($message ?? 'You do not have administrative clearance or permission to access this secure resource.', ENT_QUOTES, 'UTF-8') ?></p>
        <div class="actions">
            <a href="/" class="btn">Return to Storefront</a>
            <a href="/login" class="btn btn-secondary">Sign In</a>
        </div>
    </div>
</body>
</html>
