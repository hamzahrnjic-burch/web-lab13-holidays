FROM php:8.3-apache

# Composer and the tools it needs to unpack packages
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
RUN apt-get update && apt-get install -y --no-install-recommends unzip && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html
COPY . .
# --no-dev: PHPUnit is not needed on the server
RUN composer install --no-dev --no-interaction --optimize-autoloader

# Only public/ is reachable from the web
RUN sed -i 's#/var/www/html#/var/www/html/public#' /etc/apache2/sites-available/000-default.conf

# At start: keep exactly one Apache MPM (prefork, needed by PHP) and listen on $PORT
ENV PORT=8080
CMD ["sh", "-c", "rm -f /etc/apache2/mods-enabled/mpm_event.* /etc/apache2/mods-enabled/mpm_worker.*; sed -i \"s/^Listen .*/Listen $PORT/\" /etc/apache2/ports.conf; sed -i \"s/<VirtualHost .*>/<VirtualHost *:$PORT>/\" /etc/apache2/sites-available/000-default.conf; exec apache2-foreground"]
