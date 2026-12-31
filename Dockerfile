# Public demo with invented data (see README, "Live demo")
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --ignore-platform-reqs --prefer-dist

FROM php:8.3-apache
RUN apt-get update \
    && apt-get install -y --no-install-recommends libzip-dev libpng-dev \
    && docker-php-ext-install zip gd \
    && rm -rf /var/lib/apt/lists/* \
    && a2enmod rewrite \
    && sed -i 's#/var/www/html#/var/www/html/public#' /etc/apache2/sites-available/000-default.conf \
    && printf '<Directory /var/www/html/public>\n    AllowOverride All\n</Directory>\nServerTokens Prod\n' > /etc/apache2/conf-enabled/app.conf

WORKDIR /var/www/html
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY --from=vendor /app/vendor vendor
COPY . .
RUN composer dump-autoload --optimize --no-dev

ENV APP_ENV=production APP_DEBUG=false LOG_CHANNEL=stderr ORG_NAME="Sample Relief Foundation" TRUSTED_PROXIES="*"
CMD ["sh", "docker-entrypoint.sh"]
