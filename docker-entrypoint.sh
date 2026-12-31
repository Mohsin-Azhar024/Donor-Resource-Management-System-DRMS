#!/bin/sh
# Starts the public demo: builds the invented data set, then runs Apache.
set -e

export DEMO_MODE=true
export APP_KEY="${APP_KEY:-$(php artisan key:generate --show)}"

mkdir -p storage/app/demo
rm -f storage/app/demo/*.sqlite
touch storage/app/demo/template.sqlite
DB_CONNECTION=sqlite DB_DATABASE="$PWD/storage/app/demo/template.sqlite" \
    php artisan migrate --force --seed --seeder=DemoSeeder
php artisan view:cache

chown -R www-data:www-data storage bootstrap/cache

sed -i "s/^Listen .*/Listen ${PORT:-10000}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT:-10000}>/" /etc/apache2/sites-available/000-default.conf

exec apache2-foreground
