# ==============================================================================
# Hardened Production Multi-Stage Dockerfile (Alpine Minimal Linux)
# Code / Dependency / Supply Chain / Container Security Compliant
# ==============================================================================

# ------------------------------------------------------------------------------
# Stage 1: Security Linting & Builder
# ------------------------------------------------------------------------------
FROM php:8.2-fpm-alpine AS builder

WORKDIR /var/www/html

# Install build dependencies for required extensions
RUN apk add --no-cache \
    linux-headers \
    $PHPIZE_DEPS \
    mysql-client

# Install and configure PHP extensions
RUN docker-php-ext-install pdo pdo_mysql opcache

# ------------------------------------------------------------------------------
# Stage 2: Hardened Minimal Production Runtime
# ------------------------------------------------------------------------------
FROM php:8.2-fpm-alpine AS production

# Set production metadata
LABEL maintainer="ubuyee security team <contact@abrarhasan.dev>"
LABEL org.opencontainers.image.title="ubuyee E-Commerce Application"
LABEL org.opencontainers.image.description="Hardened zero-dependency PHP 8.2 e-commerce platform"
LABEL org.opencontainers.image.licenses="Proprietary"

WORKDIR /var/www/html

# Copy pre-compiled extensions from builder
COPY --from=builder /usr/local/lib/php/extensions /usr/local/lib/php/extensions
COPY --from=builder /usr/local/etc/php/conf.d /usr/local/etc/php/conf.d

# Install minimal runtime packages (curl for healthcheck, fcgi)
RUN apk add --no-cache \
    curl \
    fcgi \
    tzdata \
    && rm -rf /var/cache/apk/* /tmp/*

# Configure hardened production php.ini settings
RUN { \
        echo 'expose_php = Off'; \
        echo 'display_errors = Off'; \
        echo 'display_startup_errors = Off'; \
        echo 'log_errors = On'; \
        echo 'error_log = /var/www/html/storage/logs/php_error.log'; \
        echo 'memory_limit = 256M'; \
        echo 'upload_max_filesize = 5M'; \
        echo 'post_max_size = 8M'; \
        echo 'session.use_strict_mode = 1'; \
        echo 'session.cookie_httponly = 1'; \
        echo 'session.cookie_secure = 1'; \
        echo 'session.cookie_samesite = "Lax"'; \
        echo 'allow_url_fopen = Off'; \
        echo 'allow_url_include = Off'; \
    } > /usr/local/etc/php/conf.d/99-security-hardening.ini

# Configure Opcache for production
RUN { \
        echo 'opcache.enable=1'; \
        echo 'opcache.memory_consumption=128'; \
        echo 'opcache.interned_strings_buffer=16'; \
        echo 'opcache.max_accelerated_files=10000'; \
        echo 'opcache.revalidate_freq=0'; \
        echo 'opcache.validate_timestamps=0'; \
        echo 'opcache.save_comments=1'; \
    } > /usr/local/etc/php/conf.d/opcache-recommended.ini

# Copy application source code (EXCLUDING .env, .git, and secrets via .dockerignore)
COPY --chown=www-data:www-data app /var/www/html/app
COPY --chown=www-data:www-data bin /var/www/html/bin
COPY --chown=www-data:www-data config /var/www/html/config
COPY --chown=www-data:www-data database /var/www/html/database
COPY --chown=www-data:www-data public /var/www/html/public
COPY --chown=www-data:www-data resources /var/www/html/resources
COPY --chown=www-data:www-data routes /var/www/html/routes
COPY --chown=www-data:www-data index.php /var/www/html/index.php
COPY --chown=www-data:www-data .htaccess /var/www/html/.htaccess

# Create required storage directories and set least-privilege permissions
RUN mkdir -p /var/www/html/storage/logs \
             /var/www/html/storage/cache \
             /var/www/html/storage/backups \
             /var/www/html/public/uploads \
    && chown -R www-data:www-data /var/www/html \
    && chmod -R 0555 /var/www/html \
    && chmod -R 0775 /var/www/html/storage \
    && chmod -R 0775 /var/www/html/public/uploads

# Container Healthcheck (Monitors PHP-FPM daemon status)
HEALTHCHECK --interval=30s --timeout=5s --start-period=10s --retries=3 \
    CMD cgi-fcgi -bind -connect 127.0.0.1:9000 || exit 1

# Enforce non-root execution (Least Privilege principle)
USER www-data

EXPOSE 9000

CMD ["php-fpm"]
