<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($subject ?? 'TechStore Notification') ?></title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #0A0F1A;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            color: #E2E8F0;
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
        }
        .wrapper {
            width: 100%;
            table-layout: fixed;
            background-color: #0A0F1A;
            padding-bottom: 40px;
        }
        .main-table {
            background-color: #111827;
            margin: 0 auto;
            width: 100%;
            max-width: 600px;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .header {
            background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%);
            padding: 28px 36px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            text-align: center;
        }
        .brand-logo {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.5px;
            color: #FFFFFF;
            text-decoration: none;
            display: inline-block;
        }
        .brand-logo span {
            color: #38BDF8;
        }
        .tagline {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #94A3B8;
            margin-top: 4px;
        }
        .content {
            padding: 36px;
            color: #E2E8F0;
            line-height: 1.6;
            font-size: 14px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
            color: #FFFFFF !important;
            padding: 12px 28px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);
        }
        .info-box {
            background: #1E293B;
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 8px;
            padding: 18px 20px;
            margin: 20px 0;
        }
        .trust-grid {
            background: #0B1120;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            padding: 20px 36px;
            text-align: center;
        }
        .footer {
            padding: 24px 36px;
            text-align: center;
            font-size: 12px;
            color: #64748B;
            line-height: 1.5;
        }
        .footer a {
            color: #38BDF8;
            text-decoration: none;
        }
        @media only screen and (max-width: 600px) {
            .content {
                padding: 24px !important;
            }
            .header {
                padding: 20px !important;
            }
        }
    </style>
</head>
<body>
    <center class="wrapper">
        <table class="main-table" width="600" cellpadding="0" cellspacing="0">
            <!-- Header -->
            <tr>
                <td class="header">
                    <a href="<?= htmlspecialchars($storeUrl ?? 'http://localhost') ?>" class="brand-logo">
                        <?= htmlspecialchars($storeName ?? 'TechStore') ?><span>.</span>
                    </a>
                    <div class="tagline">Engineered Hardware &bull; Studio Acoustics</div>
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
                            <td align="center" style="font-size: 11px; color: #94A3B8; padding: 4px;">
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
                    <p style="margin: 0 0 8px 0;">
                        This email was sent to <?= htmlspecialchars($recipientEmail ?? '') ?> regarding your account or orders on 
                        <a href="<?= htmlspecialchars($storeUrl ?? 'http://localhost') ?>"><?= htmlspecialchars($storeName ?? 'TechStore') ?></a>.
                    </p>
                    <p style="margin: 0; color: #475569;">
                        &copy; <?= date('Y') ?> <?= htmlspecialchars($storeName ?? 'TechStore') ?> Inc. Banani, Dhaka, Bangladesh. All rights reserved.
                    </p>
                </td>
            </tr>
        </table>
    </center>
</body>
</html>
