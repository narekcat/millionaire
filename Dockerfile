# This image intentionally reproduces the project's legacy PHP generation.
# It is for local portfolio/demo use and must not be exposed directly online.
FROM php:7.0-cli@sha256:950fa73e35e650ee1d5fff5b053feadcd1dc8c6e83bba07d6c7fd17c44868e22

# Stretch archive signatures are expired; this is another reason the image
# must remain an isolated local-demo artifact rather than a public service.
RUN sed -i s@deb.debian.org/debian@archive.debian.org/debian@g /etc/apt/sources.list \
    && sed -i s@security.debian.org/debian-security@archive.debian.org/debian-security@g /etc/apt/sources.list \
    && sed -i /stretch-updates/d /etc/apt/sources.list \
    && apt-get -o Acquire::Check-Valid-Until=false update \
    && apt-get install -y --allow-unauthenticated --no-install-recommends git libicu-dev unzip \
    && docker-php-ext-install intl pdo_mysql \
    && rm -rf /var/lib/apt/lists/*

RUN curl -fsSL https://getcomposer.org/download/2.2.29/composer.phar \
        -o /usr/local/bin/composer \
    && chmod +x /usr/local/bin/composer

ENV COMPOSER_ALLOW_SUPERUSER=1
WORKDIR /app

COPY . /app

RUN composer install --no-dev --no-interaction --no-plugins --no-progress --prefer-dist \
    && ln -s /app/vendor/cakephp/migrations /app/plugins/Migrations \
    && mkdir -p /app/logs /app/tmp/cache/models /app/tmp/cache/persistent \
        /app/tmp/cache/views /app/tmp/sessions /app/tmp/tests

EXPOSE 8765

CMD ["php", "bin/cake.php", "server", "-H", "0.0.0.0", "-p", "8765"]
