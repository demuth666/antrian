#!/bin/sh
set -eu

PORT_VALUE="${PORT:-10000}"

sed "s/__PORT__/${PORT_VALUE}/g" /etc/nginx/templates/default.conf.template > /etc/nginx/http.d/default.conf

mkdir -p \
    /run/nginx \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

chown -R www-data:www-data storage bootstrap/cache
chmod -R ug+rwX storage bootstrap/cache

if [ -n "${APP_KEY:-}" ]; then
    php artisan config:clear --no-interaction >/dev/null 2>&1 || true
    php artisan config:cache --no-interaction
    php artisan route:cache --no-interaction
    php artisan view:cache --no-interaction
else
    echo "Peringatan: APP_KEY belum diset, caching konfigurasi dilewati." >&2
fi

if [ "${RUN_MIGRATIONS:-false}" = "true" ] && { [ -n "${DB_URL:-}" ] || [ -n "${DB_HOST:-}" ]; }; then
    php artisan migrate --force --no-interaction
fi

if [ "${RUN_SEEDERS:-false}" = "true" ] && { [ -n "${DB_URL:-}" ] || [ -n "${DB_HOST:-}" ]; }; then
    php artisan db:seed --force --no-interaction
fi

php-fpm -D
exec nginx -g "daemon off;"
