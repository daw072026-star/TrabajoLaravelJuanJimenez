@echo off
cd /d "%~dp0"
set "PHP=php"
if exist "C:\xampp\php\php.exe" set "PHP=C:\xampp\php\php.exe"
"%PHP%" artisan migrate --force > migrar.log 2>&1
mkdir public\img\peticiones 2>nul
echo FIN >> migrar.log
