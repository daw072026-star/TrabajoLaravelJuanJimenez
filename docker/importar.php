<?php
// Espera a que MySQL acepte conexiones y, si la base de datos está vacía,
// carga los datos exportados de XAMPP (docker/datos.sql).
$host = getenv('DB_HOST') ?: 'db';
$port = getenv('DB_PORT') ?: '3306';
$db   = getenv('DB_DATABASE') ?: 'monolitic_change';
$user = getenv('DB_USERNAME') ?: 'root';
$pass = getenv('DB_PASSWORD') ?: '';

$pdo = null;
for ($i = 1; $i <= 60; $i++) {
    try {
        $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        break;
    } catch (PDOException $e) {
        echo "Esperando a MySQL ($i/60)...\n";
        sleep(2);
    }
}
if (!$pdo) {
    fwrite(STDERR, "No se ha podido conectar con MySQL\n");
    exit(1);
}

$hayTablas = $pdo->query("SHOW TABLES LIKE 'peticiones'")->rowCount() > 0;
$fichero = __DIR__ . '/datos.sql';
if (!$hayTablas && is_file($fichero) && filesize($fichero) > 0) {
    echo "Cargando datos de docker/datos.sql...\n";
    $pdo->exec(file_get_contents($fichero));
    echo "Datos cargados.\n";
}
