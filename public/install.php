<?php

declare(strict_types=1);

/**
 * Premium Tech E-Commerce (Ubuyee)
 * Public Directory Web Installer Bridge
 *
 * Forwards requests to the master installer at ROOT_PATH/install.php
 */

if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__DIR__));
}

$rootInstaller = ROOT_PATH . '/install.php';

if (file_exists($rootInstaller)) {
    require $rootInstaller;
} else {
    header('HTTP/1.1 404 Not Found');
    echo "<!DOCTYPE html><html lang='bn'><head><meta charset='UTF-8'><title>Installer Not Found - Ubuyee</title>";
    echo "<style>body{font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;background:#0B0F19;color:#F3F4F6;padding:50px 20px;text-align:center;line-height:1.6;}";
    echo ".card{max-width:520px;margin:0 auto;background:#111827;border:1px solid #1F2937;border-radius:16px;padding:36px;box-shadow:0 20px 40px rgba(0,0,0,0.5);}";
    echo "h2{color:#EA580C;margin-top:0;}a{color:#F97316;text-decoration:none;font-weight:700;}</style></head><body>";
    echo "<div class='card'>";
    echo "<h2>ইনস্টলেশন ফাইল পাওয়া যায়নি (Installer Removed)</h2>";
    echo "<p>সাইটের নিরাপত্তার স্বার্থে <code>install.php</code> ফাইলটি ইতিমধ্যে মুছে ফেলা হয়েছে অথবা স্থানান্তরিত করা হয়েছে।</p>";
    echo "<p><a href='/'>&larr; ওয়েবসাইটের হোমপেজ</a> &bull; <a href='/admin/login'>অ্যাডমিন প্যানেল &rarr;</a></p>";
    echo "</div></body></html>";
    exit;
}
