<?php

declare(strict_types=1);

/**
 * Root Installer Bridge
 * Forwards directly to public/install.php
 */

$publicInstaller = __DIR__ . '/public/install.php';

if (file_exists($publicInstaller)) {
    require $publicInstaller;
} else {
    header('HTTP/1.1 404 Not Found');
    echo "<!DOCTYPE html><html><body style='font-family:sans-serif;background:#0f172a;color:#f8fafc;padding:40px;text-align:center;'>";
    echo "<h2>Installer Not Found</h2>";
    echo "<p>The installation file <code>public/install.php</code> was not found. If your site is already installed, this is expected.</p>";
    echo "<a href='/' style='color:#f97316;text-decoration:none;font-weight:bold;'>Go to Homepage &rarr;</a>";
    echo "</body></html>";
    exit;
}
