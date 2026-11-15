# Production Deployment Guide — HDS Hyderabad

## Environment Configuration

### APP_URL Requirement
In production `.env`, `APP_URL` must be set to the real canonical HTTPS domain:
```ini
APP_URL=https://hdshyderabad.com
```
`config('app.url')` is used throughout the application as the sole authority for absolute canonical URLs, Open Graph metadata, sitemap indexation, and search engine structured data. Never leave it as `http://localhost` or `http://localhost:8000` in production.

### Required Production Settings
```ini
APP_NAME="HDS Hyderabad"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://hdshyderabad.com
APP_TIMEZONE=Asia/Karachi
```


### Session & Cookie Security
Ensure secure session cookies over HTTPS so credentials and session IDs cannot be intercepted:
```ini
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null
SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax
```

### Database Configuration (MySQL)
```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hds_hyderabad_production
DB_USERNAME=hds_user
DB_PASSWORD="<STRONG_PRODUCTION_PASSWORD>"
```

### Initial Administrator Credentials
Admin credentials should be provisioned securely via `.env` or environment variables for the initial setup, never using default seeders:
```ini
ADMIN_NAME="HDS Admin"
ADMIN_EMAIL="admin@hdshyderabad.com"
ADMIN_PASSWORD="<SECURE_RANDOM_PASSWORD>"
```

### HTTPS, SSL & Trusted Proxies
If deploying behind a reverse proxy or load balancer (e.g. Nginx, Cloudflare, AWS ALB), ensure trusted proxies are configured in Laravel so `Request::isSecure()` and `URL::forceScheme('https')` evaluate correctly:
In `bootstrap/app.php`:
```php
->withMiddleware(function (Middleware $middleware): void {
    $middleware->trustProxies(at: '*');
})
```
Ensure the web server (Nginx/Apache) forces HTTP to HTTPS redirection (301) and sets the `X-Forwarded-Proto https` header.

---

## Deployment & Build Steps

Run the following commands during deployment on the production server:

### 1. Install Production Dependencies
```bash
composer install --no-dev --optimize-autoloader --no-interaction
npm ci
npm run build
```

### 2. Database Migrations (NEVER Run Seeders in Production)
> [!IMPORTANT]
> **NEVER run `php artisan db:seed` or `migrate:fresh` in production.** The database seeders contain demo placeholder data (fake contact numbers, dummy categories, and test products).
> Only run migrations with the `--force` flag:
```bash
php artisan migrate --force
```

### 3. Symbolic Storage Link
Ensure public access to uploaded files (category icons, product images):
```bash
php artisan storage:link
```

### 4. Optimize & Cache Configuration, Routes, and Views
Cache all configurations, route tables, and compiled Blade views for maximum performance and security:
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```
To clear caches during zero-downtime deployments or troubleshooting:
```bash
php artisan optimize:clear
```

---

## Automated Backups & Disaster Recovery

### MySQL Backup via Cron (`mysqldump`)
Set up a daily automated database backup with gzip compression and retention pruning (e.g. at 02:00 AM every night):
```bash
# Edit crontab: crontab -e
0 2 * * * mysqldump -u hds_user -p'<PASSWORD>' --single-transaction --quick hds_hyderabad_production | gzip > /var/backups/hds/hds_backup_$(date +\%Y\%m\%d_\%H\%M\%S).sql.gz && find /var/backups/hds/ -type f -name "hds_backup_*.sql.gz" -mtime +30 -delete
```

### Restore Test Procedure
Regularly verify backup integrity in an isolated staging environment:
```bash
# 1. Unpack backup file
gunzip -c /var/backups/hds/hds_backup_YYYYMMDD_HHMMSS.sql.gz > /tmp/restore_test.sql

# 2. Restore into staging/test database (NEVER into live production)
mysql -u hds_user -p'<PASSWORD>' hds_hyderabad_staging < /tmp/restore_test.sql

# 3. Verify record counts and table integrity
php artisan tinker --execute="echo 'Orders: '.Order::count().' | Products: '.Product::count().PHP_EOL;"

# 4. Clean up temporary uncompressed dump
rm /tmp/restore_test.sql
```

---

## Rollback Plan

If an issue occurs after deploying a new release:
1. **Revert Git Release / Symlink:** Switch the current release directory back to the previous stable release commit.
2. **Revert Migrations (if necessary):** If the new release included migrations that must be undone:
   ```bash
   php artisan migrate:rollback --step=1 --force
   ```
3. **Re-cache Applications:**
   ```bash
   php artisan optimize:clear
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
4. **Restart PHP-FPM / Horizon:**
   ```bash
   sudo systemctl restart php8.4-fpm
   ```
