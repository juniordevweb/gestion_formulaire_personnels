FROM php:8.3-cli-alpine

RUN apk add --no-cache \
    curl zip unzip git pkgconfig \
    libpng-dev libjpeg-turbo-dev freetype-dev \
    libzip-dev autoconf g++ make openssl-dev

RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install gd zip

RUN pecl install mongodb \
    && docker-php-ext-enable mongodb

RUN apk del autoconf g++ make \
    && rm -rf /tmp/pear /var/cache/apk/*

COPY --from=composer:2.7 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY --chown=www-data:www-data composer.json composer.lock ./
RUN composer install --no-dev --optimize-autoloader \
    --ignore-platform-reqs --no-scripts

COPY --chown=www-data:www-data . .

RUN composer run-script post-autoload-dump 2>/dev/null || true

RUN chmod -R 775 storage bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache

EXPOSE 8000
USER www-data

CMD ["sh", "-c", "\
  php artisan config:clear && \
  php artisan config:cache && \
  php artisan route:cache && \
  php artisan serve --host=0.0.0.0 --port=8000"]