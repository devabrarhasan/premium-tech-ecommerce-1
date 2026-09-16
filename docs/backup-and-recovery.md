# TechStore Disaster Recovery & Backup Strategy

This document outlines the backup, log management, and disaster recovery procedures for the TechStore production platform according to PRD Phase 21 (Step 55).

---

## 1. Objectives & Metrics

- **Recovery Point Objective (RPO)**: <= 24 hours (maximum acceptable data loss).
  - *Mitigation*: Daily automated database snapshots scheduled at midnight via cron.
- **Recovery Time Objective (RTO)**: <= 1 hour (maximum acceptable downtime to restore operations).
  - *Mitigation*: Single-command automated restore tool (`bin/restore.php`) restoring all tables in under 30 seconds.

---

## 2. Backup Architecture & Locations

| Component | Source Path | Backup Target | Format | Schedule |
| :--- | :--- | :--- | :--- | :--- |
| **Database** | MySQL / MariaDB | `storage/backups/db/` | `.sql` & `.sql.gz` | Daily at 00:00 |
| **Media Uploads** | `public/uploads/` | `storage/backups/uploads/` | `.tar.gz` / `.zip` | Weekly |
| **Logs** | `storage/logs/app.log` | `storage/logs/` | `.log.gz` | Rotated > 10MB |

> [!IMPORTANT]
> All backup files in `storage/backups/` and `storage/logs/` are strictly ignored by `.gitignore` and shielded from web requests by `storage/.htaccess` (`Require all denied`).

---

## 3. Creating Backups via CLI

### Full Backup (Database + Uploads + Logs)
```bash
php bin/backup.php
# or
php bin/backup.php --all
```

### Component-Specific Backups
```bash
# Database backup only
php bin/backup.php --db

# Media uploads archive only
php bin/backup.php --uploads

# Check and rotate logs only
php bin/backup.php --logs
```

### Retention Policy Configuration
By default, the backup system keeps the last 10 backups and prunes backups older than 30 days:
```bash
# Keep last 15 backups, prune backups older than 60 days
php bin/backup.php --keep=15 --retention=60
```

---

## 4. Automated Backup Scheduling (Cron)

To automate daily database snapshots and scheduled maintenance, configure your server's crontab:

```bash
crontab -e
```

Add the following entries:

```cron
# Hourly maintenance (coupons, stale carts, cache cleanup)
0 * * * * php /var/www/techstore/bin/cron.php >> /var/www/techstore/storage/logs/cron.log 2>&1

# Daily database backup at 02:00 AM
0 2 * * * php /var/www/techstore/bin/cron.php --task=backup >> /var/www/techstore/storage/logs/cron.log 2>&1

# Weekly media uploads backup every Sunday at 03:00 AM
0 3 * * 0 php /var/www/techstore/bin/backup.php --uploads >> /var/www/techstore/storage/logs/cron.log 2>&1
```

---

## 5. Off-Site Replication (Cloud Storage)

For robust disaster recovery against server or data center outages, synchronize `storage/backups/` to off-site cloud object storage (e.g. AWS S3, Google Cloud Storage, or Backblaze B2):

### Using AWS S3 CLI
```bash
aws s3 sync /var/www/techstore/storage/backups/ s3://your-techstore-backups/ --delete
```

### Using Google Cloud Storage (gcloud storage / gsutil)
```bash
gcloud storage rsync -r /var/www/techstore/storage/backups/ gs://your-techstore-backups/
```

### Using Rclone (Multi-cloud)
```bash
rclone sync /var/www/techstore/storage/backups/ remote:techstore-backups
```

---

## 6. Restoration & Disaster Recovery Procedure

### Scenario A: Restoring Database from Latest Backup
When recovering from accidental data corruption or rolling back state:

```bash
# Restore latest database backup (prompts for confirmation)
php bin/restore.php --latest-db

# Non-interactive / script-driven restoration
php bin/restore.php --latest-db --force
```

### Scenario B: Restoring Database from a Specific SQL Dump
```bash
php bin/restore.php --db=storage/backups/db/db_backup_premium_tech_db_2026-09-16_125426.sql --force
```

### Scenario C: Restoring Media Uploads
```bash
# Restore latest uploads archive
php bin/restore.php --latest-uploads --force

# Restore specific archive
php bin/restore.php --uploads=storage/backups/uploads/uploads_backup_2026-09-16_125426.tar.gz --force
```

### Scenario D: Bare-Metal Server Recovery (Total Outage)
In the event of complete server failure:

1. Provision a fresh server (Ubuntu 22.04 LTS / 24.04 LTS) with PHP 8.2+ and MySQL 8.0+.
2. Clone repository from GitHub:
   ```bash
   git clone https://github.com/abrar12678/premium-tech-ecommerce-1.git /var/www/techstore
   cd /var/www/techstore
   ```
3. Copy `.env.production.example` to `.env` and configure credentials:
   ```bash
   cp .env.production.example .env
   nano .env
   ```
4. Fetch latest database dump and uploads archive from cloud storage:
   ```bash
   aws s3 sync s3://your-techstore-backups/ storage/backups/
   ```
5. Execute automated database restore:
   ```bash
   php bin/restore.php --latest-db --force
   ```
6. Execute automated uploads restore:
   ```bash
   php bin/restore.php --latest-uploads --force
   ```
7. Verify filesystem permissions:
   ```bash
   php bin/check_permissions.php
   ```
8. Verify production configuration & test suite:
   ```bash
   php tests/test_production_config.php
   ```

---

## 7. Backup Verification & Health Checks

Regularly run the automated verification test suite to ensure backup and restore mechanics operate with 100% fidelity:

```bash
php tests/test_backup_recovery.php
```
