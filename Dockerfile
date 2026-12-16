FROM php:8.4-cli

# Composer берём из официального образа.
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . /app

CMD ["sh", "-c", "composer dump-autoload && php index.php"]
