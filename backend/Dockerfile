FROM php:8.2-apache
WORKDIR /var/www/html
COPY . .
RUN apt-get update && apt-get install -y unzip \
    && docker-php-ext-install pdo pdo_mysql
RUN php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');" \
    && php composer-setup.php --install-dir=/usr/local/bin --filename=composer
RUN composer install --no-interaction --no-dev --optimize-autoloader
EXPOSE 80
CMD ["apache2-foreground"]
