# TechStore Production Deployment Guide

This document provides complete instructions for deploying the TechStore application to a production Linux/Unix or cloud environment.

---

## 1. System Requirements

- **PHP**: 8.2 or higher
  - Required Extensions: `pdo`, `pdo_mysql`, `curl`, `json`, `mbstring`, `openssl`, `fileinfo`, `gd`
- **Web Server**: Apache 2.4+ (with `mod_rewrite`, `mod_headers`, `mod_deflate`, `mod_expires`) or Nginx
- **Database**: MySQL 8.0+ or MariaDB 10.5+ with `utf8mb4` support
- **SSL Certificate**: Valid TLS/SSL certificate (Let's Encrypt, Cloudflare, or commercial)

---

## 2. Directory & Web Server Configuration

### Apache DocumentRoot
Ensure the Apache VirtualHost points strictly to the `public/` subdirectory, never to the application root:

```apache
<VirtualHost *:443>
    ServerName techstore.com
    ServerAlias www.techstore.com
    DocumentRoot /var/www/techstore/public

    SSLEngine on
    SSLCertificateFile /etc/letsencrypt/live/techstore.com/fullchain.pem
    SSLCertificateKeyFile /etc/letsencrypt/live/techstore.com/privkey.pem

    <Directory /var/www/techstore/public>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/techstore_error.log
    CustomLog ${APACHE_LOG_DIR}/techstore_access.log combined
</VirtualHost>
```

---

## 3. Environment Configuration (.env)

1. Copy the production template:
   ```bash
   cp .env.production.example .env
   ```
2. Update the values in `.env`:
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_URL=https://techstore.com`
   - Set secure, unique credentials for MySQL `DB_USER` and `DB_PASSWORD`.
   - Set live ZiniPay credentials:
     - `ZINIPAY_MODE=live`
     - `ZINIPAY_BASE_URL=https://api.zinipay.com`
     - `ZINIPAY_API_KEY=your_live_key`
     - `ZINIPAY_WEBHOOK_SECRET=your_live_secret`
   - Set SMTP credentials (SendGrid, Mailgun, Amazon SES, or custom SMTP):
     - `MAIL_HOST=smtp.sendgrid.net`
     - `MAIL_PORT=587`
     - `MAIL_ENCRYPTION=tls`
3. **Never** commit `.env` to Git (it is blocked by `.gitignore` and `.htaccess`).

---

## 4. File Permissions & Ownership

Run the following commands on your production server to set strict POSIX permissions:

```bash
# 1. Set web server ownership (e.g. www-data on Ubuntu/Debian, nginx on CentOS/RHEL)
sudo chown -R www-data:www-data /var/www/techstore

# 2. Set default directory permissions to 755
sudo find /var/www/techstore -type d -exec chmod 755 {} \;

# 3. Set default file permissions to 644
sudo find /var/www/techstore -type f -exec chmod 644 {} \;

# 4. Grant write access to storage and uploads
sudo chmod -R 775 /var/www/techstore/storage
sudo chmod -R 775 /var/www/techstore/public/uploads

# 5. Restrict permissions on .env
sudo chmod 600 /var/www/techstore/.env

# 6. Verify permissions using the built-in auditor:
php bin/check_permissions.php
```

---

## 5. Database Setup & Migrations

Execute all database schema migrations and seed baseline data:

```bash
# Test connection
php database/manage.php test-connection

# Run migrations
php database/manage.php migrate

# (Optional) Seed initial catalog and settings if fresh install
php database/manage.php seed
```

---

## 6. Scheduled Maintenance Tasks (Cron)

Set up a crontab entry for scheduled maintenance (coupon expiration, cart pruning, cache cleanup, log rotation):

```bash
crontab -e
```

Add the following schedule to execute hourly or daily:

```cron
# Run TechStore scheduled maintenance every hour
0 * * * * php /var/www/techstore/bin/cron.php >> /var/www/techstore/storage/logs/cron.log 2>&1
```

---

## 7. ZiniPay Live Webhook Configuration

In your ZiniPay Merchant Dashboard:
1. Set the Webhook Notification URL to:
   `https://techstore.com/payment/zinipay/webhook`
2. Ensure HTTP method is `POST`.
3. Copy the generated Webhook Secret into your `.env` (`ZINIPAY_WEBHOOK_SECRET`).

---

## 8. Pre-Flight Verification Checklist

Run the automated production configuration test suite:

```bash
php tests/test_production_config.php
```

All 12 criteria must report `[PASS]` before opening traffic to customers.
