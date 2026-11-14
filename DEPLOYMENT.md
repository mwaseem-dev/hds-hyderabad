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
