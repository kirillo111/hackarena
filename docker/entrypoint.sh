#!/bin/sh
# Запуск онлайн-демо: порт від хостингу, ключ застосунку, свіжа база з демоданими.
set -e

PORT="${PORT:-10000}"
sed -ri "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

cd /var/www/html

# Ключ шифрування: з налаштувань хостингу або новий при кожному запуску
# (база й сесії однаково створюються наново).
if [ -z "$APP_KEY" ]; then
    APP_KEY="base64:$(head -c 32 /dev/urandom | base64)"
    export APP_KEY
fi

touch database/database.sqlite
php artisan migrate:fresh --seed --force
php artisan storage:link --force > /dev/null 2>&1 || true
php artisan optimize

chown -R www-data:www-data storage bootstrap/cache database

exec apache2-foreground
