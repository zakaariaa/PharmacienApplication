
# ==========================================
# STAGE 1 : BUILD
# ==========================================
FROM php@sha256:f4156d29d5d5926242b563ae311a493b2718154d3030335564a3078638a9793c AS build

RUN apt-get update \
    && apt-get upgrade -y \
    && apt-get install -y --no-install-recommends \
        libpq-dev \
        git \
        unzip \
    && docker-php-ext-install pdo pdo_pgsql bcmath \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer@sha256:7300b1d7254fa3d1db0d6b30f006f7898fc768f28db6720607cb66e59566032f /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

COPY . .

RUN composer install \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader

# ==========================================
# STAGE 2 : PRODUCTION
# ==========================================
FROM php@sha256:f4156d29d5d5926242b563ae311a493b2718154d3030335564a3078638a9793c AS production

RUN apt-get update \
    && apt-get upgrade -y \
    && apt-get install -y --no-install-recommends libpq5 \
    && apt-get purge -y --auto-remove \
        linux-libc-dev \
        libc6-dev \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www

# Extensions PHP compilées dans le stage build
COPY --from=build /usr/local/lib/php/extensions/ /usr/local/lib/php/extensions/
COPY --from=build /usr/local/etc/php/conf.d/ /usr/local/etc/php/conf.d/

# Code Laravel et dépendances Composer
COPY . .
COPY --from=build /var/www/vendor /var/www/vendor

# Permissions Laravel
RUN chown -R www-data:www-data \
    /var/www/storage \
    /var/www/bootstrap/cache

EXPOSE 9000

CMD ["php-fpm"]

