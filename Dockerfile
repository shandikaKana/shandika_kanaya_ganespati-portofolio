FROM php:8.3-cli

# Install ekstensi PHP yang dibutuhkan Laravel
RUN apt-get update && apt-get install -y \
    git unzip libzip-dev libpng-dev libonig-dev libxml2-dev \
    && docker-php-ext-install pdo_mysql mbstring zip exif pcntl bcmath gd \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . .

# Install dependensi Laravel
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Buat folder cache & storage bisa ditulis
RUN chmod -R 775 storage bootstrap/cache

# Port default (sesuaikan dengan port yang diminta hosting, biasanya 8000 atau $PORT)
EXPOSE 8000

CMD sh -c "php artisan serve --host=0.0.0.0 --port=${PORT:-8000}"