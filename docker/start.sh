#!/bin/sh
# Dijalankan setiap kali container menyala di hosting.
# Langkah database tidak boleh menahan Apache: kalau gagal, web tetap menyala
# dan pesan kesalahannya terlihat di log.

log() { echo "[start] $*"; }

# Port diambil dari variabel PORT (default 8080).
PORT="${PORT:-8080}"
log "port $PORT"
sed -i "s/^Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Batas waktu koneksi PostgreSQL (libpq), agar tidak menunggu tanpa akhir.
export PGCONNECT_TIMEOUT="${PGCONNECT_TIMEOUT:-10}"

log "cache konfigurasi"
php artisan config:cache || log "config:cache gagal"
php artisan route:cache || log "route:cache gagal"
php artisan view:cache || log "view:cache gagal"

# Buat/perbarui tabel di database Neon.
log "migrasi database"
if timeout 120 php artisan migrate --force; then
    log "migrasi selesai"
    # Data awal + akun demo (aman dijalankan ulang). Matikan dengan SEED_DEMO=false.
    if [ "${SEED_DEMO:-true}" = "true" ]; then
        log "isi data awal"
        timeout 120 php artisan db:seed --force || log "db:seed gagal"
    fi
else
    log "migrasi GAGAL - periksa DB_URL dan koneksi ke database"
fi

# Perintah artisan di atas berjalan sebagai root; serahkan kembali ke Apache.
chown -R www-data:www-data storage bootstrap/cache public

log "menjalankan Apache"
exec apache2-foreground
