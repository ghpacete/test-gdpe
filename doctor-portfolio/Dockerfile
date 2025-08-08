FROM php:8.2-apache

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Copy app
WORKDIR /var/www/html
COPY public/ /var/www/html/
COPY Core/ /var/www/Core/
COPY app/ /var/www/app/
COPY storage/ /var/www/storage/

# Configure Apache DocumentRoot and rewrites
RUN sed -i 's#DocumentRoot /var/www/html#DocumentRoot /var/www/html#' /etc/apache2/sites-available/000-default.conf \
    && sed -i 's#<Directory /var/www/>#<Directory /var/www/>\n    AllowOverride All#' /etc/apache2/apache2.conf \
    && chown -R www-data:www-data /var/www/storage \
    && chmod -R 775 /var/www/storage

EXPOSE 80
CMD ["apache2-foreground"]