<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 Not Found - <?= htmlspecialchars((string) config('app.name'), ENT_QUOTES, 'UTF-8') ?></title>
    <style>
        :root {
            --bg-color: #0B0D10;
            --surface-color: #111318;
            --border-color: #1F242D;
            --text-primary: #F6F7F9;
            --text-secondary: #8B919C;
            --accent: #2563EB;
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
            max-width: 460px;
            background: var(--surface-color);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 48px 32px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.4);
        }
        .code {
            font-size: 64px;
            font-weight: 800;
            color: var(--accent);
            line-height: 1;
            margin-bottom: 12px;
        }
        h1 { font-size: 22px; margin-bottom: 8px; }
        p { color: var(--text-secondary); font-size: 14px; margin-bottom: 24px; line-height: 1.5; }
        .btn {
            display: inline-block;
            background: var(--accent);
            color: #FFF;
            text-decoration: none;
            padding: 10px 24px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            transition: opacity 0.2s;
        }
        .btn:hover { opacity: 0.9; }
    </style>
</head>
<body>
    <div class="box">
        <div class="code">404</div>
        <h1>Page Not Found</h1>
        <p>The page or resource you requested (<code><?= htmlspecialchars($uri ?? '', ENT_QUOTES, 'UTF-8') ?></code>) could not be located.</p>
        <a href="/" class="btn">Return Home</a>
    </div>
</body>
</html>
