# Stage 1: Frontend
FROM node:20-alpine AS frontend
WORKDIR /app
COPY package*.json ./
RUN npm ci
COPY . .
RUN npm run build

# Stage 2: PHP
FROM php:8.3-cli-alpine
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

ENV COMPOSER_PROCESS_TIMEOUT=0 \
    COMPOSER_MAX_PARALLEL_HTTP=2 \
    COMPOSER_CACHE_DIR=/tmp/composer-cache

WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN --mount=type=cache,target=/tmp/composer-cache \
    php -d default_socket_timeout=1800 /usr/bin/composer install \
    --no-dev --no-scripts --no-autoloader --no-interaction

COPY . .
COPY --from=frontend /app/public/build ./public/build

RUN cp .env.example .env \
    && mkdir -p database storage/framework/sessions storage/framework/views storage/framework/cache bootstrap/cache \
    && touch database/database.sqlite \
    && composer dump-autoload --no-dev --optimize --no-interaction \
    && php artisan key:generate --force \
    && php artisan migrate:fresh --seed --force \
    && chmod -R 777 storage bootstrap/cache database

EXPOSE 80
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=80"]
