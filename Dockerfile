# Image produksi PawVibe untuk hosting Docker (Back4app, Render, dll.).
# Aset tampilan sudah ada di public/assets, jadi tidak perlu tahap build Node/Vite.
FROM php:8.3-apache

# Ekstensi PHP: pdo_pgsql (database Neon), gd (kompresi foto), intl, zip, bcmath, opcache.
# Pemasang diambil dari image resminya (bukan ADD --chmod, yang diabaikan builder Kaniko di Back4app).
COPY --from=mlocati/php-extension-installer /usr/bin/install-php-extensions /usr/local/bin/
RUN install-php-extensions pdo_pgsql gd intl zip bcmath opcache

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Apache melayani folder public/ dan membaca public/.htaccess (mod_rewrite).
# Jumlah proses dibatasi agar muat di RAM 256 MB (paket gratis Back4app).
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
 && sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf \
 && a2enmod rewrite headers \
 && mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
 && printf 'upload_max_filesize=10M\npost_max_size=12M\nexpose_php=Off\nopcache.memory_consumption=64\n' > "$PHP_INI_DIR/conf.d/pawvibe.ini" \
 && printf '<IfModule mpm_prefork_module>\n  StartServers 2\n  MinSpareServers 1\n  MaxSpareServers 3\n  MaxRequestWorkers 6\n  MaxConnectionsPerChild 500\n</IfModule>\n' > /etc/apache2/conf-available/pawvibe-mpm.conf \
 && a2enconf pawvibe-mpm

WORKDIR /var/www/html

# Pasang dependensi dulu agar layer ini di-cache selama composer.lock tidak berubah.
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction

COPY . .
RUN composer dump-autoload --optimize --no-dev --no-interaction \
 && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs storage/app/private bootstrap/cache \
 && chown -R www-data:www-data storage bootstrap/cache public

COPY docker/start.sh /usr/local/bin/start
RUN chmod +x /usr/local/bin/start

# Port bawaan; hosting seperti Render bisa menggantinya lewat variabel PORT.
ENV PORT=8080
EXPOSE 8080

CMD ["start"]
