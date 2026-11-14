<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($subject ?? 'ubuyee Notification') ?></title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #F1F5F9;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            color: #334155;
            -webkit-font-smoothing: antialiased;
        }
        table {
            border-spacing: 0;
        }
        td {
            padding: 0;
        }
        img {
            border: 0;
            outline: none;
            text-decoration: none;
            -ms-interpolation-mode: bicubic;
        }
        /* Bulletproof inline emoji & inline icon support for Gmail & Webmail */
        img.emoji, img.CToWUd, .emoji {
            display: inline !important;
            vertical-align: middle !important;
            height: 14px !important;
            width: 14px !important;
            border: 0 !important;
            margin: 0 4px 0 0 !important;
            padding: 0 !important;
        }
        .wrapper {
            width: 100%;
            table-layout: fixed;
            background-color: #F1F5F9;
            padding: 36px 0 50px;
        }
        .main-table {
            background-color: #FFFFFF;
            margin: 0 auto;
            width: 100%;
            max-width: 600px;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #E2E8F0;
            border-top: 4px solid #EA580C;
            box-shadow: 0 6px 24px rgba(15, 23, 42, 0.08);
        }
        .header {
            background-color: #FFFFFF;
            padding: 32px 36px 24px;
            border-bottom: 1px solid #F1F5F9;
            text-align: center;
        }
        .brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }
        .logo-mark {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, #F97316 0%, #EA580C 100%);
            display: inline-block;
            vertical-align: middle;
            text-align: center;
            line-height: 38px;
            color: #FFFFFF;
            font-weight: 800;
            font-size: 18px;
            box-shadow: 0 4px 12px rgba(234, 88, 12, 0.25);
        }
        .brand-logo-text {
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.5px;
            color: #0F172A;
            display: inline-block;
            vertical-align: middle;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        .brand-logo-text span {
            color: #EA580C;
        }
        .tagline {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #64748B;
            margin-top: 8px;
            font-weight: 600;
        }
        .content {
            padding: 36px;
            color: #334155;
            line-height: 1.65;
            font-size: 14px;
            background-color: #FFFFFF;
        }
        .btn-primary {
            background: linear-gradient(135deg, #F97316 0%, #EA580C 100%);
            color: #FFFFFF !important;
            padding: 13px 32px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
            box-shadow: 0 4px 14px rgba(234, 88, 12, 0.3);
            letter-spacing: 0.3px;
        }
        .info-box {
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-left: 3px solid #EA580C;
            border-radius: 10px;
            padding: 20px 22px;
            margin: 22px 0;
            color: #334155;
        }
        .trust-grid {
            background: #F8FAFC;
            border-top: 1px solid #F1F5F9;
            padding: 16px 36px;
            text-align: center;
        }
        .footer {
            padding: 28px 36px;
            text-align: center;
            font-size: 12px;
            color: #64748B;
            line-height: 1.6;
            background-color: #F8FAFC;
            border-top: 1px solid #E2E8F0;
        }
        .footer a {
            color: #EA580C;
            font-weight: 600;
            text-decoration: none;
        }
        .footer a:hover {
            text-decoration: underline;
        }
        @media only screen and (max-width: 600px) {
            .content {
                padding: 24px !important;
            }
            .header {
                padding: 24px 20px 20px !important;
            }
            .footer {
                padding: 20px !important;
            }
        }
    </style>
</head>
<body>
    <center class="wrapper">
        <table class="main-table" width="600" cellpadding="0" cellspacing="0">
            <!-- Header with Store Logo (Configured from Admin Settings / Store Identity) -->
            <tr>
                <td class="header" align="center" style="background-color: #FFFFFF; padding: 32px 36px 24px; border-bottom: 1px solid #F1F5F9; text-align: center;">
                    <?php
                        $customLogo = function_exists('setting') ? setting('site_logo') : null;
                        $storeBaseUrl = $storeUrl ?? (function_exists('config') ? config('app.url', 'https://ubuyee.abrarhasan.dev') : 'https://ubuyee.abrarhasan.dev');
                        if (empty($storeBaseUrl) || str_contains($storeBaseUrl, 'localhost') || str_contains($storeBaseUrl, '127.0.0.1')) {
                            $storeBaseUrl = 'https://ubuyee.abrarhasan.dev';
                        }
                        $storeBaseUrl = rtrim($storeBaseUrl, '/');
                        $currentStoreName = $storeName ?? (function_exists('setting') ? setting('store_name', 'ubuyee') : 'ubuyee');
                        $storeTagline = function_exists('setting') && !empty(setting('store_tagline')) ? setting('store_tagline') : 'ENGINEERED HARDWARE • STUDIO ACOUSTICS • OFFICIAL WARRANTY';

                        $logoUrl = null;
                        $logoHeight = 42;
                        $logoWidth = 118;

                        if (!empty($customLogo)) {
                            if (str_starts_with($customLogo, 'http://') || str_starts_with($customLogo, 'https://')) {
                                $logoUrl = $customLogo;
                            } else {
                                $logoUrl = $storeBaseUrl . '/' . ltrim($customLogo, '/');
                            }
                            if (str_starts_with($logoUrl, 'http://')) {
                                $logoUrl = 'https://' . substr($logoUrl, 7);
                            }

                            // Dynamic dimension & cache-buster calculation
                            $localLogoRel = ltrim($customLogo, '/');
                            $localLogoPath = (defined('ROOT_PATH') ? ROOT_PATH : dirname(__DIR__, 4)) . '/public/' . $localLogoRel;
                            $fileMtime = (file_exists($localLogoPath) && is_readable($localLogoPath)) ? filemtime($localLogoPath) : time();
                            $logoUrl .= (str_contains($logoUrl, '?') ? '&' : '?') . 'v=' . $fileMtime;

                            if (file_exists($localLogoPath) && is_readable($localLogoPath)) {
                                $imgDims = @getimagesize($localLogoPath);
                                if (!empty($imgDims[0]) && !empty($imgDims[1]) && $imgDims[1] > 0) {
                                    $aspect = $imgDims[0] / $imgDims[1];
                                    $logoWidth = (int) round($logoHeight * $aspect);
                                    if ($logoWidth > 220) {
                                        $logoWidth = 220;
                                        $logoHeight = (int) round($logoWidth / $aspect);
                                    }
                                }
                            }
                        }
                    ?>
                    <table align="center" cellpadding="0" cellspacing="0" border="0" style="margin: 0 auto;">
                        <tr>
                            <td align="center">
                                <a href="<?= htmlspecialchars($storeBaseUrl) ?>" style="text-decoration: none; display: inline-block;" target="_blank">
                                    <?php if (!empty($logoUrl)): ?>
                                        <img src="<?= htmlspecialchars($logoUrl) ?>"
                                             alt="<?= htmlspecialchars($currentStoreName) ?>"
                                             width="<?= $logoWidth ?>"
                                             height="<?= $logoHeight ?>"
                                             border="0"
                                             style="display: block; width: <?= $logoWidth ?>px; height: <?= $logoHeight ?>px; max-width: 220px; max-height: 48px; margin: 0 auto; border: 0; outline: none; text-decoration: none; -ms-interpolation-mode: bicubic;">
                                    <?php else: ?>
                                        <table cellpadding="0" cellspacing="0" border="0" style="display: inline-table; vertical-align: middle; margin: 0 auto;">
                                            <tr>
                                                <td style="padding-right: 10px; vertical-align: middle;">
                                                    <table cellpadding="0" cellspacing="0" border="0" style="width: 38px; height: 38px; background-color: #EA580C; background: linear-gradient(135deg, #F97316 0%, #EA580C 100%); border-radius: 10px; box-shadow: 0 4px 12px rgba(234,88,12,0.25);">
                                                        <tr>
                                                            <td align="center" valign="middle" style="width: 38px; height: 38px; color: #FFFFFF; font-size: 19px; font-weight: 800; line-height: 1; text-align: center; vertical-align: middle;">
                                                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="display: block; margin: 0 auto;">
                                                                    <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
                                                                    <polyline points="2 17 12 22 22 17"></polyline>
                                                                    <polyline points="2 12 12 17 22 12"></polyline>
                                                                </svg>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                                <td style="vertical-align: middle; text-align: left;">
                                                    <span style="font-size: 24px; font-weight: 800; letter-spacing: -0.5px; color: #0F172A; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; line-height: 1;">
                                                        <?= htmlspecialchars($currentStoreName) ?><span style="color: #EA580C;">.</span>
                                                    </span>
                                                </td>
                                            </tr>
                                        </table>
                                    <?php endif; ?>
                                </a>
                                <div class="tagline" style="font-size: 10px; text-transform: uppercase; letter-spacing: 1.5px; color: #64748B; margin-top: 8px; font-weight: 600; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
                                    <?= htmlspecialchars(strtoupper($storeTagline)) ?>
                                </div>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>

            <!-- Main Content Slot -->
            <tr>
                <td class="content">
                    <?= $content ?? '' ?>
                </td>
            </tr>

            <!-- Trust Bar -->
            <tr>
                <td class="trust-grid">
                    <table width="100%" cellpadding="0" cellspacing="0">
                        <tr>
                            <td align="center" style="font-size: 11.5px; color: #64748B; padding: 4px; line-height: 1.8;">
                                <span>🛡️ Official Brand Warranty</span> &nbsp;&bull;&nbsp; 
                                <span>⚡ Same-Day Dhaka Direct</span> &nbsp;&bull;&nbsp; 
                                <span>🔒 ZiniPay Escrow Checkout</span>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>

            <!-- Footer -->
            <tr>
                <td class="footer">
                    <p style="margin: 0 0 10px 0;">
                        This email was sent to <strong style="color: #0F172A;"><?= htmlspecialchars($recipientEmail ?? '') ?></strong> regarding your account or orders on 
                        <a href="<?= htmlspecialchars($storeBaseUrl) ?>"><?= htmlspecialchars($currentStoreName) ?></a>.
                    </p>
                    <p style="margin: 0 0 10px 0; color: #64748B;">
                        Need assistance? Contact our concierge team at 
                        <a href="mailto:<?= htmlspecialchars($supportEmail ?? 'contact@abrarhasan.dev') ?>"><?= htmlspecialchars($supportEmail ?? 'contact@abrarhasan.dev') ?></a>
                        or call <span style="color: #0F172A; font-weight: 600;"><?= htmlspecialchars(function_exists('setting') ? setting('store_phone', '+880 1700-000000') : '+880 1700-000000') ?></span>.
                    </p>
                    <p style="margin: 0; color: #94A3B8; font-size: 11px;">
                        &copy; <?= date('Y') ?> <?= htmlspecialchars($currentStoreName) ?> Inc. Banani, Dhaka, Bangladesh. All rights reserved.
                    </p>
                </td>
            </tr>
        </table>
    </center>
</body>
</html>
