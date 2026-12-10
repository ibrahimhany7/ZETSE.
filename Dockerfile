# =========================================================
# ZETSE - Laravel 12 / PHP 8.2
# ملف واحد يكفي: بيبني الواجهة (لو فيه Vite) وبعدها يجهز التطبيق
# =========================================================

# ---------- المرحلة 1: بناء ملفات الواجهة (CSS/JS) ----------
FROM node:22-alpine AS assets
WORKDIR /app
COPY . .
RUN mkdir -p public/build && \
    if [ -f package.json ]; then \
      if [ -f package-lock.json ]; then npm ci --no-audit --no-fund; else npm install --no-audit --no-fund; fi; \
      if node -e "process.exit((require('./package.json').scripts||{}).build?0:1)"; then npm run build; fi; \
    fi

# ---------- المرحلة 2: التطبيق نفسه ----------
FROM serversideup/php:8.2-fpm-nginx

USER root

ENV COMPOSER_ALLOW_SUPERUSER=1 \
    COMPOSER_HOME=/tmp/composer \
    PHP_OPCACHE_ENABLE=1 \
    AUTORUN_ENABLED=true \
    AUTORUN_LARAVEL_MIGRATION_FORCE=true \
    AUTORUN_LARAVEL_MIGRATION_TIMEOUT=120 \
    AUTORUN_LARAVEL_OPTIMIZE=false \
    AUTORUN_LARAVEL_ROUTE_CACHE=false \
    LOG_CHANNEL=stderr

WORKDIR /var/www/html

COPY . .
COPY --from=assets /app/public/build ./public/build

RUN mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
 && composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader \
 && chown -R www-data:www-data storage bootstrap/cache public/build

USER www-data

EXPOSE 8080
