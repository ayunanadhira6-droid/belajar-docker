
FROM php:8.3-apache

# Install ekstensi PostgreSQL untuk PHP
RUN apt-get update && apt-get install -y libpq-dev \
    && docker-php-ext-install pdo_pgsql \
    && rm -rf /var/lib/apt/lists/*

# Folder kerja Apache
WORKDIR /var/www/html
