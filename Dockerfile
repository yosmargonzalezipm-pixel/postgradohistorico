FROM php:8.2-fpm-alpine AS builder

RUN apk add --no-cache \
    curl \
    zip \
    unzip \
    libzip-dev \
    oniguruma-dev \
    && docker-php-ext-install pdo_mysql zip

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

COPY src/composer.json src/composer.lock* ./
RUN composer install --no-interaction --no-progress --no-scripts --prefer-dist

FROM nginx:stable-alpine AS nginx

COPY --from=builder /var/www /var/www
COPY nginx/default.conf /etc/nginx/conf.d/default.conf

WORKDIR /var/www

EXPOSE 80

CMD ["nginx", "-g", "daemon off;"]
