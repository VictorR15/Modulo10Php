<?php
session_start();

$errores = [];
$nombre  = '';
$email   = '';
$edad    = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre  = trim($_POST['nombre'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $edadRaw = $_POST['edad'] ?? '';

    if ($nombre === '') {
        $errores[] = 'El nombre completo es obligatorio.';
    }

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'Ingresa una dirección de correo electrónico válida.';
    }

    $edad = filter_var($edadRaw, FILTER_VALIDATE_INT);
    if ($edad === false || ($edad <= 18 && $edad >= 100)) {
        $errores[] = 'Debes ser mayor de 18 años para registrarte.';
    }
} else {
    $errores[] = 'Acceso no válido. Completa el formulario primero.';
}

$_SESSION['resultado_registro'] = [
    'errores' => $errores,
    'datos'   => [
        'nombre' => $nombre,
        'email'  => $email,
        'edad'   => $edad,
    ],
];

header('Location: resultado.php');
exit;