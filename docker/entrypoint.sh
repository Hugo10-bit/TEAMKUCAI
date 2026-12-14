#!/usr/bin/env bash
set -e

# Support Vercel custom PORT if provided, default to 80
PORT="${PORT:-80}"
if [ "$PORT" != "80" ]; then
    sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
    sed -i "s/:80/:${PORT}/g" /etc/apache2/sites-available/000-default.conf
fi

# Ensure APP_KEY exists if not provided via Vercel Environment Variables
if [ -z "$APP_KEY" ]; then
    export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
fi

# Prepare writable SQLite database in /tmp when using sqlite
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    DB_FILE="${DB_DATABASE:-/tmp/database.sqlite}"
    if [ ! -f "$DB_FILE" ]; then
        touch "$DB_FILE"
        chown www-data:www-data "$DB_FILE" || true
        chmod 664 "$DB_FILE" || true
    fi
fi

php artisan storage:link --no-interaction || true
php artisan migrate --force --seed --no-interaction
php artisan view:cache --no-interaction || true

exec apache2-foreground
