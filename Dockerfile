# fix forbidden
FROM php:8.4-apache
RUN apt-get update && apt-get install -y git unzip zip libzip-dev libpng-dev libonig-dev libxml2-dev libsqlite3-dev && docker-php-ext-install pdo pdo_mysql pdo_sqlite zip mbstring bcmath
RUN a2enmod rewrite
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
COPY . /var/www/html/
WORKDIR /var/www/html
RUN composer install --no-dev --optimize-autoloader --no-interaction --ignore-platform-reqs --no-scripts
RUN touch database/database.sqlite
RUN chown -R www-data:www-data storage bootstrap/cache database
RUN printf '<VirtualHost *:80>\nDocumentRoot /var/www/html/public\n<Directory /var/www/html/public>\nAllowOverride All\nRequire all granted\n</Directory>\n</VirtualHost>\n' > /etc/apache2/sites-available/000-default.conf
EXPOSE 80
CMD bash -c "php artisan migrate --force && apache2-foreground"
