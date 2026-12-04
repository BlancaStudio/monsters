<?php

/* =====================================================
   DATOS DE CONEXIÓN
   - Railway: utiliza variables de entorno
   - XAMPP: utiliza los valores locales por defecto
===================================================== */

$host = getenv('MYSQLHOST') ?: 'localhost';
$puerto = getenv('MYSQLPORT') ?: '3306';
$baseDeDatos = getenv('MYSQLDATABASE') ?: 'homeopatia_aida';
$usuario = getenv('MYSQLUSER') ?: 'root';
$contrasena = getenv('MYSQLPASSWORD') ?: '';


/* =====================================================
   CREAR CONEXIÓN PDO
===================================================== */

try {

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        $host,
        $puerto,
        $baseDeDatos
    );

    $pdo = new PDO(
        $dsn,
        $usuario,
        $contrasena,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );

} catch (PDOException $error) {

    error_log(
        'Error conectando con la base de datos: ' .
        $error->getMessage()
    );

    exit(
        'No se ha podido conectar con la base de datos.'
    );

}
