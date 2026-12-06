#!/usr/bin/env bash
set -e

PORT="${PORT:-10000}"

# Configure Apache to listen on Render's dynamic $PORT
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Ensure storage symlink exists
php artisan storage:link || true

# Run migrations if database is configured and reachable
php artisan migrate --force || echo "Warning: Migration skipped or failed (check DB env vars)"

# Clear and cache config/routes/views for production
php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

exec apache2-foreground
