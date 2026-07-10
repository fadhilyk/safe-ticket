#!/bin/sh
set -e

# Ensure DB directory exists and is writable
DB_DIR=$(dirname "$DB_DATABASE")
mkdir -p "$DB_DIR"
touch "$DB_DATABASE"
chown www-data:www-data "$DB_DIR" "$DB_DATABASE"

# Run migrations
php artisan migrate --force

# Start supervisor (nginx + php-fpm)
exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf
