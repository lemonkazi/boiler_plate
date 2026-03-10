FROM mamun/php82-fpm-node:1.0

LABEL laravel-app="true"

# Set working directory
WORKDIR /var/www/html

COPY php.ini/zz-docker.conf /usr/local/etc/php-fpm.d/zz-docker.conf
COPY docker-compose/php/uploads.ini /usr/local/etc/php/conf.d/uploads.ini
# Copy composer files first
COPY composer.json composer.lock* ./

# Increase Composer timeout
ENV COMPOSER_PROCESS_TIMEOUT=600

# Install composer dependencies
RUN composer install --prefer-dist --no-interaction --optimize-autoloader --no-scripts

# Copy the entire application code
COPY . .

# Debug: Check what files are present
RUN echo "=== Listing files before npm build ===" && \
    ls -la && \
    echo "=== Checking for vite.config.js ===" && \
    ls -la vite.config.js || echo "vite.config.js not found" && \
    echo "=== Checking resources directory ===" && \
    ls -la resources/ && \
    echo "=== Checking package.json ===" && \
    cat package.json || echo "package.json not found"

# Ensure correct architecture for Rollup
ENV npm_config_arch=x64
ENV npm_config_platform=linux
ENV npm_config_target_arch=x64
ENV npm_config_target_platform=linux

# Remove existing node_modules and package-lock.json if they exist
RUN rm -rf node_modules package-lock.json

# Install npm dependencies
RUN npm install -g yarn
RUN yarn install --frozen-lockfile

# Build assets with debugging
# RUN echo "=== Building assets ===" && \
#     npm run build 2>&1 || (echo "Build failed, checking error..." && cat /tmp/build.log 2>/dev/null || true)

# # Verify the build was created
# RUN echo "=== Checking build output ===" && \
#     ls -la public/ && \
#     echo "=== Checking for build directory ===" && \
#     ls -la public/build/ 2>/dev/null || echo "public/build directory not found" && \
#     echo "=== Checking for manifest.json ===" && \
#     ls -la public/build/manifest.json 2>/dev/null || echo "manifest.json not found"

# Set permissions
# FIX: Set proper permissions BEFORE npm install
RUN mkdir -p /var/www/html/storage/framework/views \
    /var/www/html/storage/framework/cache \
    /var/www/html/storage/framework/sessions \
    /var/www/html/storage/logs \
    /var/www/html/bootstrap/cache \
    /var/lib/php/sessions \
    /var/www/html/cronlog \
 && chown -R www-data:www-data /var/www/html \
    && chmod -R 775 /var/www/html/storage \
    && chmod -R 775 /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/lib/php/sessions \
    && chmod -R 775 /var/www/html/cronlog \
    # Create and set permissions for specific files
 && touch /var/www/html/storage/logs/laravel.log \
 && chown www-data:www-data /var/www/html/storage/logs/laravel.log \
 && chmod 664 /var/www/html/storage/logs/laravel.log \
 && touch /var/www/html/cronlog/cron.log \
    && chown www-data:www-data /var/www/html/cronlog/cron.log \
    && chmod 664 /var/www/html/cronlog/cron.log \
    && chown -R www-data:www-data /var/lib/php/sessions \
 && chmod 700 /var/lib/php/sessions

# Copy and configure cron
COPY crontab /etc/cron.d/laravel-scheduler
RUN chmod 0644 /etc/cron.d/laravel-scheduler \
    && crontab -u www-data /etc/cron.d/laravel-scheduler

# Clear Laravel caches
RUN php artisan package:discover --ansi || true
RUN php artisan route:clear
RUN php artisan config:clear

EXPOSE 9000 5173

# Create startup script
COPY start.sh /usr/local/bin/start.sh
RUN chmod +x /usr/local/bin/start.sh

CMD ["/usr/local/bin/start.sh"]
