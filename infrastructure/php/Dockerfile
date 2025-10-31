# syntax=docker/dockerfile:1
ARG PHP_VERSION=8.3
FROM php:${PHP_VERSION}-fpm-alpine

# Args to match host user (for file permissions on bind mounts)
ARG USER_ID=1000
ARG GROUP_ID=1000

# Install system dependencies and PHP extensions
RUN set -eux; \
    apk add --no-cache bash git curl libzip-dev icu-dev oniguruma-dev $PHPIZE_DEPS \
    && docker-php-ext-install -j"$(nproc)" pdo pdo_mysql opcache intl \
    && pecl install xdebug \
    && docker-php-ext-enable xdebug \
    && apk del --no-network --purge $PHPIZE_DEPS

# Configure PHP
COPY infrastructure/php/php.ini /usr/local/etc/php/php.ini
COPY infrastructure/php/conf.d/xdebug.ini /usr/local/etc/php/conf.d/99-xdebug.ini

# Optional: install Composer inside the image
ENV COMPOSER_ALLOW_SUPERUSER=1 \
    COMPOSER_HOME=/tmp
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer \
    && composer --version

# Create user to match host UID/GID
RUN set -eux; \
    addgroup -g ${GROUP_ID} -S appgroup || true; \
    adduser -S -D -H -u ${USER_ID} -G appgroup appuser || true; \
    mkdir -p /var/www/html \
    && chown -R appuser:appgroup /var/www

WORKDIR /var/www/html
USER appuser

# Default health check point
HEALTHCHECK CMD php -v || exit 1
