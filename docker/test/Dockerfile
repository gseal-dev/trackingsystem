# ============================================================================
#  Document Tracking System - LOCAL TESTING image
#  PHP 8.5.12 + SQLite (matches the production Dockerfile). Self-contained:
#  no MariaDB, no nginx, no Synology needed.
#  Build once, then `docker compose up` and open http://localhost:8000
# ============================================================================

FROM php:8.5.12-fpm-alpine

# System deps + PHP extensions Laravel needs
RUN apk add --no-cache \
        git unzip curl \
        libzip-dev libpng-dev libjpeg-turbo-dev freetype-dev \
        libxml2-dev icu-dev sqlite-dev oniguruma-dev \
    && docker-php-ext-install -j"$(nproc)" \
        pdo pdo_sqlite pdo_mysql mbstring xml bcmath zip intl \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" gd \
    && apk del --no-cache libzip-dev libpng-dev libjpeg-turbo-dev freetype-dev libxml2-dev icu-dev

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Install dependencies (composer.lock must be present for reproducible builds)
COPY composer.json composer.lock ./
RUN composer install --no-dev --prefer-dist --no-interaction --no-progress --no-scripts --no-autoloader

# Application code
COPY . .

# Writable dirs + sqlite database file
RUN mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && touch database/database.sqlite \
    && chmod -R u+rwX,g+rwX storage bootstrap/cache database \
    && composer dump-autoload --no-dev --optimize --no-interaction

EXPOSE 8000

CMD ["sh", "/app/docker/test/start.sh"]
