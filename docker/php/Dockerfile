FROM php:8.4-fpm

# Системные зависимости + заголовки для zip/gd/pdo_mysql/mbstring
RUN apt-get update && apt-get install -y \
    libzip-dev libpng-dev libonig-dev zip unzip git curl \
 && docker-php-ext-install pdo_mysql zip mbstring gd \
 && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY docker/php/php.ini /usr/local/etc/php/php.ini
