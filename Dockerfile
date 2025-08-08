FROM php:8.2-fpm-alpine

RUN apk add --no-cache \
    bash git curl zip unzip \
    icu-dev oniguruma-dev libzip-dev sqlite-dev \
    && docker-php-ext-install intl mbstring pdo pdo_mysql pdo_sqlite zip \
    && rm -rf /var/cache/apk/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Default CMD handled by docker-compose (php-fpm)


