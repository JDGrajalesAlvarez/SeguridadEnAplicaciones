<?php

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/funciones.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido');
}

$input = [
    'nombre' => filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_STRING),
    'email' => filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL),
    'fecha_nacimiento' => $_POST['fecha_nacimiento'] ?? '',
    'telefono' => filter_input(INPUT_POST, 'telefono', FILTER_SANITIZE_STRING),
    'password' => $_POST['password'] ?? '',
];

$errors = validar_usuario($input);

if (!empty($errors)) {
    $mensaje_alerta = "¡Errores de Validación!\n\n";
    foreach ($errors as $k => $v) {
        $mensaje_alerta .= strtoupper($k) . ": " . $v . "\n";
    }

    $mensaje_js = json_encode($mensaje_alerta); 
    echo "<script>alert($mensaje_js); window.history.back();</script>";
    exit;
}

$nombre = trim($input['nombre']);
$email = trim($input['email']);
$fecha = $input['fecha_nacimiento'] ?: null;
$telefono = $input['telefono'] ?: null;
$password_has = password_hash($input['password'], PASSWORD_DEFAULT);

try {
    $sql = "INSERT INTO usuarios (nombre, email, fecha_nacimiento, telefono, contraseña) 
            VALUES (:nombre, :email, :fecha, :telefono, :ph)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nombre' => $nombre,
        ':email' => $email,
        ':fecha' => $fecha,
        ':telefono' => $telefono,
        ':ph' => $password_has
    ]);
    
       echo "<script>
            alert('✅ Registro exitoso. ¡Bienvenido!');
            window.location.href = '../public/index.php';
          </script>";

    exit;
} catch (PDOException $e) {
     if ($e->getCode() === '23000') {
        exit('Error: el correo ya existe.');
    }

    die('Error en la base de datos: ' . $e->getMessage());
}
