#!/bin/sh
set -e
cd /var/www/html

# Espera a que MySQL esté listo y, si la base de datos está vacía, carga docker/datos.sql
php docker/importar.php

# Crea las tablas que falten (si ya existen no hace nada)
php artisan migrate --force
php artisan view:clear

exec "$@"
