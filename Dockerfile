# Image produksi PawVibe untuk Render (atau hosting Docker lain).
# Aset tampilan sudah ada di public/assets, jadi tidak perlu tahap build Node/Vite.
FROM php:8.3-apache

# Ekstensi PHP: pdo_pgsql (database Neon), gd (kompresi foto), intl, zip, bcmath, opcache.
ADD --chmod=0755 https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions /usr/local/bin/
RUN install-php-extensions pdo_pgsql gd intl zip bcmath opcache

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Apache melayani folder public/ dan membaca public/.htaccess (mod_rewrite).
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
 && sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf \
 && a2enmod rewrite headers \
 && mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
 && printf 'upload_max_filesize=10M\npost_max_size=12M\nexpose_php=Off\n' > "$PHP_INI_DIR/conf.d/pawvibe.ini"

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
