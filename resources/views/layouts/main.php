<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? config('app.name', 'TechStore'), ENT_QUOTES, 'UTF-8') ?></title>
    <style>
        :root {
            --bg-color: #0B0D10;
            --surface-color: #111318;
            --border-color: #1F242D;
            --text-primary: #F6F7F9;
            --text-secondary: #8B919C;
            --accent: #2563EB;
            --accent-glow: rgba(37, 99, 235, 0.15);
            --success: #10B981;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Inter", sans-serif;
            background-color: var(--bg-color);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 24px;
            width: 100%;
        }
        .header {
            border-bottom: 1px solid var(--border-color);
            background: rgba(17, 19, 24, 0.8);
            backdrop-filter: blur(12px);
            position: sticky;
            top: 0;
            z-index: 50;
        }
        .header-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 64px;
        }
        .logo {
            font-size: 20px;
            font-weight: 700;
            color: var(--text-primary);
            text-decoration: none;
            letter-spacing: -0.02em;
        }
        .nav-links {
            display: flex;
            gap: 20px;
            list-style: none;
        }
        .nav-links a {
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: color 0.2s;
        }
        .nav-links a:hover {
            color: var(--text-primary);
        }
        main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 0;
        }
        .footer {
            border-top: 1px solid var(--border-color);
            padding: 24px 0;
            text-align: center;
            color: var(--text-secondary);
            font-size: 13px;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container header-content">
            <a href="/" class="logo"><?= htmlspecialchars((string) config('app.name', 'TechStore'), ENT_QUOTES, 'UTF-8') ?></a>
            <nav>
                <ul class="nav-links">
                    <li><a href="/">Home</a></li>
                    <li><a href="/test-mvc">MVC Flow Test</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
        <?= $content ?? $slot ?? '' ?>
    </main>

    <footer class="footer">
        <div class="container">
            &copy; 2026 <?= htmlspecialchars((string) config('app.name'), ENT_QUOTES, 'UTF-8') ?>. All rights reserved.
        </div>
    </footer>
</body>
</html>
