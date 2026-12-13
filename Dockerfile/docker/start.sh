#!/bin/sh
set -e

php artisan migrate --force

if [ "$SEED_ON_BOOT" = "true" ]; then
    php artisan db:seed --force
fi

if [ -n "$ADMIN_EMAIL" ] && [ -n "$ADMIN_PASSWORD" ]; then
    php artisan make:filament-user --name="Admin" --email="$ADMIN_EMAIL" --password="$ADMIN_PASSWORD" --no-interaction || true
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

exec php -S 0.0.0.0:"${PORT:-8080}" -t public public/index.php