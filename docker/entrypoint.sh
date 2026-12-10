#!/bin/sh
set -e

# Update nginx listen port if PORT env variable is provided by Render
if [ -n "$PORT" ]; then
    sed -i "s/listen 80;/listen $PORT;/g" /etc/nginx/http.d/default.conf
fi

# Ensure storage directories exist
mkdir -p /var/www/html/storage/framework/sessions
mkdir -p /var/www/html/storage/framework/views
mkdir -p /var/www/html/storage/framework/cache
mkdir -p /var/www/html/storage/logs
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Create storage symlink
php artisan storage:link --force || true

# Cache config first so artisan commands use runtime Render env vars consistently
php artisan config:cache

# Run pending database migrations automatically on deploy (brief retry for TiDB Serverless wakeups)
attempt=1
until php artisan migrate --force; do
    if [ "$attempt" -ge 3 ]; then
        echo "Database migration failed after $attempt attempts."
        exit 1
    fi
    echo "Migration attempt $attempt failed, retrying in 3s..."
    attempt=$((attempt + 1))
    sleep 3
done

# Safely backfill missing SiteSetting defaults without overwriting admin edits (uses firstOrCreate)
php artisan db:seed --class=SiteSettingSeeder --force

# Cache routes and views (fail fast if any route/view cannot compile)
php artisan route:cache
php artisan view:cache

# Start PHP-FPM in background
php-fpm -D

# Start Nginx in foreground
echo "Starting Nginx..."
exec nginx -g "daemon off;"
