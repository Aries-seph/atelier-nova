
FROM php:8.5-cli

RUN apt-get update && apt-get install -y --no-install-recommends \
    git unzip libcurl4-openssl-dev libonig-dev libxml2-dev \
    libzip-dev libsqlite3-dev \
    && docker-php-ext-install \
    bcmath curl exif mbstring pcntl pdo_sqlite xml zip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .

RUN composer install --no-dev --optimize-autoloader --no-interaction

RUN mkdir -p storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

EXPOSE 10000

CMD ["sh", "-c", "php artisan serve --host=0.0.0.0 --port=${PORT:-10000}"]
