#!/bin/sh
# Dijalankan setiap kali container menyala di Render.
set -e

# Port diambil dari variabel PORT (Render mengisinya sendiri; default 8080).
PORT="${PORT:-8080}"
sed -i "s/^Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

php artisan config:cache
php artisan route:cache
php artisan view:cache

# Buat/perbarui tabel di database Neon.
php artisan migrate --force

# Data awal + akun demo (aman dijalankan ulang). Matikan dengan SEED_DEMO=false.
if [ "${SEED_DEMO:-true}" = "true" ]; then
    php artisan db:seed --force
fi

# Perintah artisan di atas berjalan sebagai root; serahkan kembali ke Apache.
chown -R www-data:www-data storage bootstrap/cache public

exec apache2-foreground
