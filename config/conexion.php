<?php

$host = getenv("DB_HOST");
$port = getenv("DB_PORT") ?: "3306";
$user = getenv("DB_USER");
$password = getenv("DB_PASSWORD");
$database = getenv("DB_NAME");
$charset = "utf8mb4";

if (!$host || !$user || !$database) {
    die("Faltan variables de conexión a la base de datos");
}

$dsn = "mysql:host=$host;port=$port;dbname=$database;charset=$charset";

try {

    $pdo = new PDO($dsn, $user, $password);

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $pdo->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );

} catch (PDOException $e) {

    die("Error de conexión a la base de datos");
}
?>