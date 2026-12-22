#!/bin/sh
# Sengaja TIDAK menjalankan migrate/seed: container bisa menyala berkali-kali dan
# lebih dari satu sekaligus. Migrasi dijalankan manual sekali per perubahan skema.
set -e
cd /var/www/html

if [ -z "$APP_KEY" ]; then
    echo "APP_KEY belum diisi di Environment Variables Vercel." >&2
    exit 1
fi

# Dijalankan saat start karena nilai env Vercel dibaca saat container menyala.
php artisan config:cache
php artisan route:cache
chown -R www-data:www-data storage bootstrap/cache

php-fpm -D
exec nginx -g 'daemon off;'
