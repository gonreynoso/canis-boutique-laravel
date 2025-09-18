FROM php:8.3-apache

# Instalar extensiones
RUN apt-get update && apt-get install -y \
    libpq-dev \
    unzip \
    git \
    && docker-php-ext-install pdo pdo_pgsql

# Habilitar mod_rewrite
RUN a2enmod rewrite

# Copiar la config de Apache
COPY ./docker/apache/apache-laravel.conf /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html
