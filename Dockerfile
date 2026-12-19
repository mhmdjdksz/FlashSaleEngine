FROM php:8.4-cli
RUN docker-php-ext-install pdo_mysql pcntl \
 && pecl install redis && docker-php-ext-enable redis
WORKDIR /var/www
