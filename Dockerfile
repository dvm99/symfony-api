FROM php:8.4-apache

# System deps for PHP extensions
RUN apt-get update && apt-get install -y \
    git unzip libicu-dev libzip-dev libpq-dev \
  && docker-php-ext-install intl pdo pdo_pgsql pdo_mysql opcache \
  && a2enmod rewrite \
  && rm -rf /var/lib/apt/lists/*

# Set Apache DocumentRoot to Symfony's public/
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf /etc/apache2/apache2.conf

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
