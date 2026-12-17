# Образ для онлайн-демо HackArena (Render, безкоштовний тариф).
# Локальна розробка й курсова працюють через Laravel Herd + MySQL; тут — SQLite,
# яка заповнюється демоданими під час кожного запуску контейнера.

# 1. PHP-залежності (без dev-пакетів)
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --no-scripts --no-autoloader --ignore-platform-reqs

# 2. Фронтенд: Vite + Tailwind CSS
FROM node:24-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY . .
COPY --from=vendor /app/vendor ./vendor
RUN npm run build

# 3. Застосунок: PHP 8.5 + Apache
FROM php:8.5-apache

ENV APP_NAME=HackArena \
    APP_ENV=production \
    APP_DEBUG=false \
    APP_URL=https://hackarena.onrender.com \
    APP_LOCALE=uk \
    APP_FALLBACK_LOCALE=uk \
    APP_TIMEZONE=Europe/Kyiv \
    DB_CONNECTION=sqlite \
    SESSION_DRIVER=database \
    CACHE_STORE=database \
    QUEUE_CONNECTION=sync \
    FILESYSTEM_DISK=public \
    LOG_CHANNEL=stderr \
    TRUSTED_PROXIES=* \
    HACKARENA_DEMO=true \
    HACKARENA_GITHUB_URL=https://github.com/kirillo111 \
    HACKARENA_LINKEDIN_URL=https://www.linkedin.com/in/kyrylo-sharudylo-bbb016319/

RUN a2enmod rewrite headers \
    && mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
COPY docker/php.ini "$PHP_INI_DIR/conf.d/hackarena.ini"
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .
COPY --from=vendor /app/vendor ./vendor
COPY --from=assets /app/public/build ./public/build

RUN composer dump-autoload --no-dev --optimize --no-interaction \
    && chmod +x docker/entrypoint.sh \
    && chown -R www-data:www-data storage bootstrap/cache database

EXPOSE 10000
ENTRYPOINT ["docker/entrypoint.sh"]
