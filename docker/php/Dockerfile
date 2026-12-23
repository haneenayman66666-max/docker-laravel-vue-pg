# PHP 8.3 with FPM (nginx talks to it)
FROM php:8.3-fpm

# Tools + PostgreSQL driver for PHP
RUN apt-get update && apt-get install -y git unzip libpq-dev libzip-dev \
    && docker-php-ext-install pdo pdo_pgsql zip bcmath \
    && rm -rf /var/lib/apt/lists/*

# Add Composer (copied from the official composer image)
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
