# wordpress version needs to match the version found in ~/wordpress/docker/Dockerfile
FROM wordpress:7.2.0-php8.4-fpm-alpine@sha256:0eba6de257f8c74d54659fd597a1f1992db0e90cc95fe0a47ca3be6990a5383e

WORKDIR /usr/src/wordpress

RUN mv $PHP_INI_DIR/php.ini-production $PHP_INI_DIR/php.ini

RUN apk add --update linux-headers \
    && apk add --no-cache $PHPIZE_DEPS \
    && apk upgrade --no-cache imagemagick imagemagick-webp \
    && pecl install xdebug \
    && docker-php-ext-enable xdebug

RUN pecl install pcov \
    && docker-php-ext-enable pcov