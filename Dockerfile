# ---------------------------------------------------------------
# Stage 1: build the frontend (CSS/JS). Only its output is kept.
# ---------------------------------------------------------------
# Start from a small Node 22 image and name this stage "assets".
FROM node:22-alpine AS assets
# Folder inside the image where the next commands run.
WORKDIR /app
# Copy only the package files first so Docker can cache the npm install.
COPY package*.json ./
# Clean install of JS dependencies, exactly as in package-lock.json.
RUN npm ci
# Copy the rest of the project (anything in .dockerignore is skipped).
COPY . .
# Run Vite to create public/build (compiled CSS/JS).
RUN npm run build

# ---------------------------------------------------------------
# Stage 2: the final PHP image that actually runs the app.
# ---------------------------------------------------------------
# Official PHP 8.4 image, command-line version.
FROM php:8.4-cli
# Folder inside the image where the app lives.
WORKDIR /var/www

# Install system tools Composer needs, add the PHP extensions Laravel
# needs for MySQL and zip files, then delete the apt cache to keep the image small.
RUN apt-get update && apt-get install -y git unzip libzip-dev \
    && docker-php-ext-install pdo_mysql zip \
    && rm -rf /var/lib/apt/lists/*

# Copy the Composer program out of the official Composer image.
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copy only the Composer files first so this install step is cached.
COPY composer.json composer.lock ./
# Install production packages only (no dev tools). Scripts and the
# autoloader are skipped here because the app code is not copied yet.
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist

# Copy the whole project into the image.
COPY . .
# Bring in the compiled CSS/JS from stage 1.
COPY --from=assets /app/public/build public/build
# Build the optimised autoloader, then let the web user write to the
# folders Laravel writes to (logs, cache, sessions).
RUN composer dump-autoload --optimize \
    && chown -R www-data:www-data storage bootstrap/cache

# Document that the app listens on port 8000 (the port mapping is in docker-compose.yml).
EXPOSE 8000
# Docker marks the container "healthy" once Laravel's built-in /up route
# answers. php-cli has no curl, so PHP makes the request itself.
# start-period gives migrations time to finish before failures count.
HEALTHCHECK --interval=10s --timeout=5s --start-period=30s --retries=5 \
    CMD php -r 'exit(@file_get_contents("http://127.0.0.1:8000/up") === false ? 1 : 0);'

# Command that runs when the container starts: clear any cached routes, create/update
# the tables (--force skips the production prompt), then start the web server.
# --host=0.0.0.0 makes the app reachable from outside the container.
# shortcut: artisan serve is single-process, swap for nginx + php-fpm for real traffic
CMD ["sh", "-c", "php artisan route:clear && php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=8000"]
