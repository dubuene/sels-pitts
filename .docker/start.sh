#!/bin/sh
set -e

echo "Starting Laravel application..."

# Run migrations
echo "Running database migrations..."
php artisan migrate --force

# Start PHP-FPM in background
php-fpm &

# Start Nginx in foreground
exec nginx -g "daemon off;"
