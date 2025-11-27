# syntax=docker/dockerfile:1

###### Composer Stage ######
FROM composer:2.3 as composer

###### PHP Base ######
FROM php:8.2-apache

RUN apt-get update && apt-get install -y \
    git \
    zip \
    unzip

COPY --from=composer:2.3 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY src/ ./src/
COPY index.php .
COPY composer.json .

# Install Prod deps only (Tests run in CI)
RUN composer install --no-dev --optimize-autoloader
