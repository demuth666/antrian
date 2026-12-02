# Stage 1: Build asset frontend (Vite + Tailwind + Bunny Fonts)
FROM node:24-alpine AS assets

WORKDIR /app

COPY src/package.json src/package-lock.json ./
RUN npm ci

COPY src/ ./
RUN npm run build

# Stage 2: Runtime produksi (PHP 8.4 FPM + Nginx) untuk Render
FROM php:8.4-fpm-alpine

ENV COMPOSER_ALLOW_SUPERUSER=1 \
    APP_ENV=production \
    APP_DEBUG=false

RUN apk add --no-cache \
        bash \
        curl \
        freetype \
        icu-libs \
        imagemagick \
        libjpeg-turbo \
        libpng \
        libpq \
        libzip \
        nginx \
        oniguruma \
    && apk add --no-cache --virtual .build-deps \
        $PHPIZE_DEPS \
        freetype-dev \
        icu-dev \
        imagemagick-dev \
        libjpeg-turbo-dev \
        libpng-dev \
        libzip-dev \
        oniguruma-dev \
        postgresql-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" \
        bcmath \
        exif \
        gd \
        intl \
        mbstring \
        opcache \
        pcntl \
        pdo_pgsql \
        zip \
    && pecl install imagick \
    && docker-php-ext-enable imagick \
    && apk del .build-deps \
    && rm -rf /tmp/pear

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY src/ ./
COPY --from=assets /app/public/build ./public/build

RUN composer install \
        --no-dev \
        --prefer-dist \
        --no-interaction \
        --optimize-autoloader \
    && rm -rf /root/.composer/cache

COPY docker/render/php.ini /usr/local/etc/php/conf.d/zz-render.ini
COPY docker/render/php-fpm.conf /usr/local/etc/php-fpm.d/zz-render.conf
COPY docker/render/nginx.conf.template /etc/nginx/templates/default.conf.template
COPY docker/render/entrypoint.sh /usr/local/bin/render-entrypoint.sh

RUN mkdir -p /etc/nginx/http.d /run/nginx \
    && chmod +x /usr/local/bin/render-entrypoint.sh

EXPOSE 10000

ENTRYPOINT ["/usr/local/bin/render-entrypoint.sh"]
