FROM php:8.4-cli

# Ekstensi PHP yang dibutuhkan Laravel + MySQL
RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip libzip-dev \
    && docker-php-ext-install pdo_mysql zip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Untuk deploy ke cloud: kode ikut di-copy ke image.
# Saat development, folder ini ditimpa oleh volume di docker-compose.yml.
COPY . .
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-scripts || true

EXPOSE 8000
CMD ["sh", "docker/start.sh"]
