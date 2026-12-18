FROM php:8.3-fpm-alpine
RUN apk add --no-cache git unzip icu-dev libzip-dev oniguruma-dev postgresql-dev nodejs npm     && docker-php-ext-install pdo_pgsql intl zip opcache
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html
COPY . .
RUN composer install --no-interaction --prefer-dist --no-dev --optimize-autoloader
RUN npm install && npm run build
RUN chown -R www-data:www-data storage bootstrap/cache
EXPOSE 9000
CMD ["sh", "-c", "php artisan storage:link || true; php-fpm"]
