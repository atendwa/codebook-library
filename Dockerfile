FROM composer:2 AS app
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --ignore-platform-reqs --no-interaction
COPY . .
RUN cp .env.example .env && composer dump-autoload --no-dev --ignore-platform-reqs && mkdir -p storage/books && chmod -R a+rwX storage bootstrap/cache

FROM php:8.4-cli
COPY --from=node:22-slim /usr/local/bin/node /usr/local/bin/node
COPY --from=app /app /app
WORKDIR /app
ENV PHP_CLI_SERVER_WORKERS=4
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000", "--no-reload"]
