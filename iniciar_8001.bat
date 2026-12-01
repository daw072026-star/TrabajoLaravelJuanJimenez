@echo off
cd /d "%~dp0"
php artisan view:clear
start "" http://127.0.0.1:8001
php artisan serve --port=8001
