FROM php:8.2-apache

# Habilita mod_rewrite si lo necesitas
RUN a2enmod rewrite

# Copia tu proyecto a la carpeta del servidor
COPY . /var/www/html/

# Establece el directorio público
WORKDIR /var/www/html/

# Instala dependencias de Composer (si existen)
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
RUN composer install --no-interaction --prefer-dist

EXPOSE 80

CMD ["apache2-foreground"]