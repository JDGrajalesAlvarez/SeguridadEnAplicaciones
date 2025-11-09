<?php

$host = 'localhost';
$dbname = 'proyecto_web';
$user = 'root';
$pass = ''; // contraseña vacía en XAMPP por defecto

$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,        
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,   
        PDO::ATTR_EMULATE_PREPARES => false,                
    ]);
} catch (PDOException $e) {
    die("Error de conexión a la base de datos: " . $e->getMessage());
}

?>