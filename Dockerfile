# syntax=docker/dockerfile:1.7

FROM node:22-alpine AS assets
WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci

COPY vite.config.js ./
COPY resources ./resources
COPY public ./public

RUN npm run build

FROM php:8.5-fpm-alpine AS php-base
WORKDIR /var/www/html

RUN set -eux; \
    apk add --no-cache \
        fcgi \
        freetype \
        icu-libs \
        libjpeg-turbo \
        libpng \
        libzip \
        oniguruma; \
    apk add --no-cache --virtual .build-deps \
        $PHPIZE_DEPS \
        freetype-dev \
        icu-dev \
        libjpeg-turbo-dev \
        libpng-dev \
        libzip-dev \
        linux-headers \
        oniguruma-dev; \
    docker-php-ext-configure gd --with-freetype --with-jpeg; \
    for ext in pdo_mysql mbstring exif pcntl bcmath gd zip intl opcache; do \
        if ! php -m | grep -qiE "^(Zend )?${ext}$"; then \
            docker-php-ext-install -j"$(nproc)" "$ext"; \
        fi; \
    done; \
    apk del .build-deps

FROM php-base AS vendor
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./

RUN composer install \
    --no-dev \
    --no-scripts \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader

FROM php-base AS app

COPY docker/php/zz-production.ini /usr/local/etc/php/conf.d/zz-production.ini
COPY docker/php/zz-fpm.conf /usr/local/etc/php-fpm.d/zz-fpm.conf
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh

RUN sed -i 's/\r$//' /usr/local/bin/entrypoint.sh && chmod +x /usr/local/bin/entrypoint.sh

COPY --chown=www-data:www-data . .
COPY --from=vendor --chown=www-data:www-data /var/www/html/vendor ./vendor
COPY --from=assets --chown=www-data:www-data /app/public/build ./public/build

RUN set -eux; \
    mkdir -p \
        storage/app/private \
        storage/app/public \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache; \
    chown -R www-data:www-data storage bootstrap/cache; \
    chmod -R ug+rwX storage bootstrap/cache; \
    php artisan package:discover --ansi || true

EXPOSE 9000

HEALTHCHECK --interval=30s --timeout=5s --start-period=25s --retries=3 \
    CMD SCRIPT_NAME=/index.php SCRIPT_FILENAME=/var/www/html/public/index.php REQUEST_URI=/up REQUEST_METHOD=GET HTTP_ACCEPT=application/json cgi-fcgi -bind -connect 127.0.0.1:9000 | grep -q '"status":"up"' || exit 1

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["php-fpm"]

FROM caddy:2-alpine AS web
WORKDIR /var/www/html

COPY public ./public
COPY --from=assets /app/public/build ./public/build
COPY docker/caddy/Caddyfile /etc/caddy/Caddyfile

RUN sed -i 's/\r$//' /etc/caddy/Caddyfile
