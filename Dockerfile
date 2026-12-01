FROM php:8.2-cli

RUN apt-get update \
    && apt-get install --no-install-recommends --yes git unzip libonig-dev \
    && docker-php-ext-install mbstring \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

ENV COMPOSER_ALLOW_SUPERUSER=1 \
    SYMFONY_REQUIRE=5.4.*

CMD ["sleep", "infinity"]
