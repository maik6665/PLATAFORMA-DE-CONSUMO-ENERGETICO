<?php
// php/connect.php
// Conexión PDO a PostgreSQL

$DB_HOST = '127.0.0.1';
$DB_PORT = '5432';
$DB_NAME = 'ader_db';
$DB_USER = 'michael';
$DB_PASS = '0000';

try {
    $dsn = "pgsql:host=$DB_HOST;port=$DB_PORT;dbname=$DB_NAME;";
    // Opciones: excepciones de errores y fetch por defecto a ASSOC
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, $options);
} catch (PDOException $e) {
    // En producción no muestres detalles; aquí para debug local
    die("Error de conexión a la base de datos: " . $e->getMessage());
}
