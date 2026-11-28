<?php
session_start();

$resultado = $_SESSION['resultado_password'] ?? [
    'errores'     => ['No hay datos de validación para mostrar.'],
    'password_ok' => false,
];

unset($_SESSION['resultado_password']);

$errores    = $resultado['errores'];
$passwordOk = $resultado['password_ok'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado de contraseña</title>
</head>
<body>
    <?php if (!empty($errores) || !$passwordOk): ?>
        <h1>Error al crear la contraseña</h1>
        <ul>
            <?php foreach ($errores as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
        <a href="form.php">Volver al formulario</a>
    <?php else: ?>
        <h1>Contraseña creada con éxito</h1>
        <p>Tu contraseña cumple con todas las reglas establecidas y coincide con la confirmación.</p>
        <a href="form.php">Volver al formulario</a>
    <?php endif; ?>
</body>
</html>