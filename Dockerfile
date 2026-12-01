# Imagen base: PHP 8.2 con el servidor web Apache
FROM php:8.2-apache

# Extensiones que necesita Laravel para conectarse a MySQL
RUN apt-get update && apt-get install -y git unzip libzip-dev \
    && docker-php-ext-install pdo_mysql zip \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Apache tiene que servir la carpeta public de Laravel
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Composer para instalar las dependencias de Laravel
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copiamos el proyecto dentro del contenedor
WORKDIR /var/www/html
COPY . .

# Instalamos dependencias y damos permisos a las carpetas donde escribe Laravel
RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod +x docker/entrypoint.sh

# Al arrancar: espera a MySQL, carga los datos y lanza las migraciones
ENTRYPOINT ["docker/entrypoint.sh"]
CMD ["apache2-foreground"]
