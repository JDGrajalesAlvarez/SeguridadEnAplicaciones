<?php

declare(strict_types=1);
session_start();

function esc_str(string $s): string {
    return trim($s);
}

function validar_usuario(array $data): array {
    $errors = [];

    $nombre = trim($data['nombre'] ?? '');
    if ($nombre === '') {
        $errors['nombre'] = 'El nombre es obligatorio.';
    } elseif (mb_strlen($nombre) > 100) {
        $errors['nombre'] = 'El nombre es muy largo.';
    }

    $email = trim($data['email'] ?? '');
    if ($email === '') {
        $errors['email'] = 'El email es obligatorio.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Email no válido.';
    } elseif (mb_strlen($email) > 150) {
        $errors['email'] = 'Email demasiado largo.';
    }

    $password = $data['password'] ?? '';
    if ($password === '') {
        $errors['password'] = 'La contraseña es obligatoria.';
    } elseif (mb_strlen($password) < 8) {
        $errors['password'] = 'La contraseña debe tener al menos 8 caracteres.';
    }

    if (!empty($data['fecha_nacimiento'])) {
        $d = $data['fecha_nacimiento'];
        $date = DateTime::createFromFormat('Y-m-d', $d);
        if (!$date || $date->format('Y-m-d') !== $d) {
            $errors['fecha_nacimiento'] = 'Fecha inválida.';
        }
    }

    if (!empty($data['telefono'])) {
        if (!preg_match('/^[0-9+\-\s\(\)]{4,30}$/', $data['telefono'])) {
            $errors['telefono'] = 'Teléfono inválido.';
        }
    }

    return $errors;
}

function h(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
