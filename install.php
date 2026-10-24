<?php

declare(strict_types=1);

/**
 * Premium Tech E-Commerce (Ubuyee)
 * Root Web Installer Forwarder & Bridge
 *
 * Ensures direct browser access to https://yourdomain.com/install.php
 * works regardless of web server document root configuration.
 */

// Determine application root directory
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', __DIR__);
}

$publicInstaller = __DIR__ . '/public/install.php';

if (file_exists($publicInstaller)) {
    require $publicInstaller;
} else {
    // If public/install.php is somehow missing, render fallback notice
    header('HTTP/1.1 404 Not Found');
    echo "<!DOCTYPE html><html lang='en'><head><meta charset='UTF-8'><title>Installer Not Found - Ubuyee</title>";
    echo "<style>body{font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;background:#0B0F19;color:#F3F4F6;padding:50px 20px;text-align:center;line-height:1.6;}";
    echo ".card{max-width:520px;margin:0 auto;background:#111827;border:1px solid #1F2937;border-radius:16px;padding:36px;box-shadow:0 20px 40px rgba(0,0,0,0.5);}";
    echo "h2{color:#EA580C;margin-top:0;}a{color:#F97316;text-decoration:none;font-weight:700;}</style></head><body>";
    echo "<div class='card'>";
    echo "<h2>Installation File Not Found</h2>";
    echo "<p>The installation file <code>public/install.php</code> was not found on this server. If your website is already installed and running, this file was removed for security reasons.</p>";
    echo "<p><a href='/'>&larr; Return to Storefront Homepage</a> &bull; <a href='/admin/login'>Admin Portal &rarr;</a></p>";
    echo "</div></body></html>";
    exit;
}
