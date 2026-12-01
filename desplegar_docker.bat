@echo off
cd /d "%~dp0"
set LOG=docker\despliegue.log
echo ===== DESPLIEGUE %date% %time% ===== > %LOG%
echo Desplegando en Docker... (el detalle se guarda en docker\despliegue.log)

echo.
echo [1/4] Exportando la base de datos Monolitic_Change de XAMPP...
echo [1/4] Exportar datos de XAMPP >> %LOG%
if exist C:\xampp\mysql\bin\mysqldump.exe (
    C:\xampp\mysql\bin\mysqldump.exe -u root --default-character-set=utf8mb4 Monolitic_Change > docker\datos.sql 2>> %LOG%
    if errorlevel 1 (
        del docker\datos.sql
        echo No se han podido exportar los datos ^(XAMPP MySQL apagado?^). Se crearan las tablas vacias. >> %LOG%
    ) else (
        echo Datos exportados a docker\datos.sql >> %LOG%
    )
) else (
    echo No se encuentra C:\xampp\mysql\bin\mysqldump.exe >> %LOG%
)

echo [2/4] Borrando el proyecto anterior change-monolitico...
echo [2/4] Borrar change-monolitico >> %LOG%
docker rm -f change_app change_db change_phpmyadmin >> %LOG% 2>&1
docker network rm change-monolitico_default >> %LOG% 2>&1
docker volume rm change-monolitico_app_storage change-monolitico_db_data change-monolitico_peticiones_img >> %LOG% 2>&1
docker rmi change-monolitico-app:1.0 >> %LOG% 2>&1

echo [3/4] Construyendo y arrancando change-bueno (puede tardar unos minutos)...
echo [3/4] docker compose up >> %LOG%
docker compose up -d --build >> %LOG% 2>&1
echo RESULTADO_COMPOSE=%errorlevel% >> %LOG%

echo [4/4] Esperando a que arranque la web...
timeout /t 25 /nobreak > nul
docker logs change_bueno_app >> %LOG% 2>&1
echo ===== FIN ===== >> %LOG%
start "" http://localhost:8080
echo.
echo Listo. Web: http://localhost:8080   phpMyAdmin: http://localhost:8081
pause
