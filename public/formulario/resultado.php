<?php
session_start();

$resultado = $_SESSION['resultado_registro'] ?? [
    'errores' => ['No hay datos de registro para mostrar.'],
    'datos'   => ['nombre' => '', 'email' => '', 'edad' => ''],
];

// Limpiamos la sesión para que al recargar no repita el mensaje anterior
unset($_SESSION['resultado_registro']);

$errores = $resultado['errores'];
$datos   = $resultado['datos'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado del registro</title>
</head>
<body>
    <?php if (!empty($errores)): ?>
        <h1>Error en el registro</h1>
        <ul>
            <?php foreach ($errores as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
        <a href="form.php">Volver al formulario</a>
    <?php else: ?>
        <h1>Registro exitoso</h1>
        <ul>
            <li><strong>Email:</strong> <?= htmlspecialchars((string) $datos['email'], ENT_QUOTES, 'UTF-8') ?></li>
            <li><strong>Edad:</strong> <?= htmlspecialchars((string) $datos['edad'], ENT_QUOTES, 'UTF-8') ?></li>
            <li><strong>Nombre:</strong> <?= htmlspecialchars((string) $datos['nombre'], ENT_QUOTES, 'UTF-8') ?></li>
        </ul>
        <a href="form.php">Volver al formulario</a>
    <?php endif; ?>
</body>
</html>