FROM php:8.2-fpm-alpine

# Install dependencies sistem
RUN apk add --no-cache \
    zip \
    unzip \
    curl \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    oniguruma-dev \
    libxml2-dev \
    nginx

# Install ekstensi PHP yang dibutuhkan Laravel & MySQL
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo pdo_mysql mbstring gd bcmath

# Download Composer terbaru
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www/html

# Copy semua file project ke container
COPY . .

# Install dependency vendor Laravel
RUN composer install --no-dev --optimize-autoloader

# Atur permission untuk folder storage & cache
RUN chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# Expose port
EXPOSE 8080

# Jalankan perintah awal saat container aktif
CMD php artisan config:clear && php artisan storage:link && php artisan serve --host=0.0.0.0 --port=8080