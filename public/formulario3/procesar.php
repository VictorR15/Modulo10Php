<?php
session_start();

$errores = [];
$passwordOk = false;

$regExPassword = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9\s])[^\s]{8,24}$/';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newPassword     = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (empty($newPassword)) {
        $errores[] = 'La nueva contraseña es obligatoria.';
    } elseif (preg_match($regExPassword, $newPassword) === 1) {
        $passwordOk = true;
    } else {
        $errores[] = 'La contraseña no cumple con las reglas de seguridad (8 a 24 caracteres, sin espacios ni saltos de línea, con al menos 1 minúscula, 1 mayúscula, 1 número y 1 caracter especial).';
    }

    if (empty($confirmPassword)) {
        $errores[] = 'Debes confirmar tu contraseña.';
    } elseif ($newPassword !== $confirmPassword) {
        $errores[] = 'Las contraseñas no coinciden.';
    }
} else {
    $errores[] = 'Acceso no válido. Completa el formulario primero.';
}

$_SESSION['resultado_password'] = [
    'errores'     => $errores,
    'password_ok' => $passwordOk && empty($errores),
];

header('Location: resultado.php');
exit;