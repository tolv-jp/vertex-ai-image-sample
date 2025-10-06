FROM php:8.4.13-fpm

ENV TZ Asia/Tokyo

RUN apt-get update && \
	apt-get install -y git unzip libzip-dev libicu-dev libwebp-dev libpng-dev libjpeg62-turbo-dev && \
    docker-php-ext-configure gd --enable-gd --with-jpeg --with-webp && \
	docker-php-ext-install intl zip bcmath gd exif

COPY ./app/php.ini /usr/local/etc/php/php.ini

COPY --from=composer:2.0 /usr/bin/composer /usr/bin/composer
RUN composer selfupdate

WORKDIR /var/www
