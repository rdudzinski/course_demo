FROM php:8.3-cli-alpine

ENV COMPOSER_ALLOW_SUPERUSER=1

RUN set -eux; \
    apk add --no-cache \
        bash \
        git \
        icu \
        libpq \
        libzip \
        rabbitmq-c \
        unzip; \
    apk add --no-cache --virtual .build-deps \
        $PHPIZE_DEPS \
        icu-dev \
        libzip-dev \
        postgresql-dev \
        rabbitmq-c-dev; \
    docker-php-ext-install intl pdo_pgsql zip; \
    pecl install amqp; \
    docker-php-ext-enable amqp; \
    apk del .build-deps

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/course_demo

COPY . .

RUN composer install --no-interaction --prefer-dist --no-progress
