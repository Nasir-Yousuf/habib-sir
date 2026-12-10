FROM php:8.2-fpm-alpine

# Install system dependencies & PHP extensions (including OPcache, GD WebP, and CA certs)
RUN apk add --no-cache \
    nginx \
    ca-certificates \
    git \
    curl \
    libpng-dev \
    libwebp-dev \
    libjpeg-turbo-dev \
    libxml2-dev \
    zip \
    unzip \
    oniguruma-dev \
    libzip-dev \
    && update-ca-certificates \
    && docker-php-ext-configure gd --with-webp --with-jpeg \
    && docker-php-ext-install pdo pdo_mysql mbstring exif pcntl bcmath gd zip opcache

# Configure PHP OPcache and upload size limits for production
RUN { \
    echo 'opcache.enable=1'; \
    echo 'opcache.enable_cli=1'; \
    echo 'opcache.memory_consumption=128'; \
    echo 'opcache.interned_strings_buffer=16'; \
    echo 'opcache.max_accelerated_files=10000'; \
    echo 'opcache.validate_timestamps=0'; \
    echo 'opcache.save_comments=1'; \
    echo 'opcache.fast_shutdown=1'; \
} > /usr/local/etc/php/conf.d/opcache-prod.ini \
&& { \
    echo 'upload_max_filesize=20M'; \
    echo 'post_max_size=64M'; \
    echo 'max_file_uploads=20'; \
    echo 'max_execution_time=120'; \
    echo 'max_input_time=120'; \
    echo 'memory_limit=192M'; \
} > /usr/local/etc/php/conf.d/uploads.ini \
&& { \
    echo '[www]'; \
    echo 'pm = dynamic'; \
    echo 'pm.max_children = 4'; \
    echo 'pm.start_servers = 2'; \
    echo 'pm.min_spare_servers = 1'; \
    echo 'pm.max_spare_servers = 3'; \
    echo 'pm.max_requests = 500'; \
} > /usr/local/etc/php-fpm.d/zz-render-pool.conf

# Get latest Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www/html

# Copy project files
COPY . .

# Install PHP dependencies
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Set permissions
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Copy Nginx config and entrypoint script
COPY docker/nginx.conf /etc/nginx/http.d/default.conf
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

# Expose HTTP port (Render uses $PORT or 80/10000)
EXPOSE 80

CMD ["/usr/local/bin/entrypoint.sh"]
