# Imagen de demostración: PHP 8.3 + Apache. La base de datos va en otro contenedor (ver docker-compose.yml).
FROM php:8.3-apache
RUN docker-php-ext-install mysqli
COPY . /var/www/html/
RUN sed -ri 's#DocumentRoot /var/www/html#DocumentRoot /var/www/html/public#' /etc/apache2/sites-available/000-default.conf
EXPOSE 80
