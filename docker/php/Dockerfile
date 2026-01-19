FROM php:8.2-fpm

# Устанавливаем необходимые расширения
RUN docker-php-ext-install pdo pdo_mysql

# Устанавливаем системные зависимости
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    && docker-php-ext-install pdo pdo_mysql mbstring exif pcntl bcmath gd zip

RUN apt-get update && apt-get install -y sass

# Устанавливаем Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Копируем конфигурацию PHP
COPY docker/php/php.ini /usr/local/etc/php/conf.d/

# Рабочая директория
WORKDIR /var/www/html