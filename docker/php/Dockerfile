FROM php:8.2-fpm

# Устанавливаем необходимые расширения
RUN docker-php-ext-install pdo pdo_mysql

# Копируем конфигурацию PHP
COPY docker/php/php.ini /usr/local/etc/php/conf.d/

# Рабочая директория
WORKDIR /var/www/html