FROM php:8.4-cli
COPY --from=node:22-slim /usr/local/bin/node /usr/local/bin/node
ENV PHP_CLI_SERVER_WORKERS=4
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000", "--no-reload"]
