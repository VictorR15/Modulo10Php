<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ./registro-form.php');
    exit;
}

$nombre = trim($_POST['nombre'] ?? '');
$apellidos = trim($_POST['apellidos'] ?? '');
$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$password = $_POST['password'] ?? '';
$password_confirm = $_POST['password_confirm'] ?? '';

$guardar_error_y_redirigir = function (string $mensaje) use ($nombre, $apellidos, $email): void {
    $_SESSION['registro_error'] = $mensaje;
    $_SESSION['registro_previo'] = [
        'nombre' => $nombre,
        'apellidos' => $apellidos,
        'email' => is_string($email) ? $email : '',
    ];
    header('Location: ./registro-form.php');
    exit;
};

if ($nombre === '' || $apellidos === '' || $email === false || $email === null || $password === '' || $password_confirm === '') {
    $guardar_error_y_redirigir('Todos los campos son obligatorios y el correo debe ser válido.');
}

if (mb_strlen($nombre) > 40 || mb_strlen($apellidos) > 40) {
    $guardar_error_y_redirigir('El nombre y los apellidos no deben exceder 40 caracteres.');
}

if ($password !== $password_confirm) {
    $guardar_error_y_redirigir('Las contraseñas no coinciden.');
}

try {
    $dsn = 'pgsql:host=postgres-18;port=5432;dbname=Modulo-10';
    $pdo = new PDO($dsn, 'postgres', 'Password123.', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $stmtCheck = $pdo->prepare('SELECT id_usuario FROM usuario WHERE email = :email LIMIT 1');
    $stmtCheck->execute([':email' => $email]);
    if ($stmtCheck->fetch()) {
        $guardar_error_y_redirigir('Ese correo electrónico ya está registrado.');
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmtInsert = $pdo->prepare(
        'INSERT INTO usuario (nombre, apellidos, email, passwd)
         VALUES (:nombre, :apellidos, :email, :passwd)'
    );
    $stmtInsert->execute([
        ':nombre' => $nombre,
        ':apellidos' => $apellidos,
        ':email' => $email,
        ':passwd' => $hash,
    ]);

    header('Location: ./iniciar-sesion.php?registrado=1');
    exit;
} catch (PDOException $e) {
    $guardar_error_y_redirigir('Ocurrió un error al registrar el usuario.');
}


