<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 Internal Server Error - <?= htmlspecialchars((string) config('app.name', 'TechStore'), ENT_QUOTES, 'UTF-8') ?></title>
    <style>
        :root {
            --bg-color: #0B0D10;
            --surface-color: #111318;
            --border-color: #1F242D;
            --text-primary: #F6F7F9;
            --text-secondary: #8B919C;
            --accent: #2563EB;
            --warning: #F59E0B;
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
            max-width: 520px;
            background: var(--surface-color);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 48px 32px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
        }
        .code {
            font-size: 64px;
            font-weight: 900;
            color: var(--warning);
            line-height: 1;
            margin-bottom: 12px;
            letter-spacing: -0.04em;
        }
        .badge {
            display: inline-block;
            background: rgba(245, 158, 11, 0.15);
            color: #FBBF24;
            border: 1px solid rgba(245, 158, 11, 0.3);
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
        <div class="badge">Server Anomaly</div>
        <div class="code">500</div>
        <h1>System Temporarily Unavailable</h1>
        <p><?= htmlspecialchars($message ?? 'Our high-performance infrastructure encountered an unexpected exception. The error has been securely logged.', ENT_QUOTES, 'UTF-8') ?></p>
        <div class="actions">
            <a href="/" class="btn">Return Home</a>
            <a href="javascript:location.reload()" class="btn btn-secondary">Retry Request</a>
        </div>
    </div>
</body>
</html>
