<?php
session_start();

$resultado = $_SESSION['resultado_curp_rfc'] ?? [
    'errores' => ['No hay datos de registro para mostrar.'],
    'datos'   => ['curp' => '', 'rfc' => ''],
];

unset($_SESSION['resultado_curp_rfc']);

$errores = $resultado['errores'];
$datos   = $resultado['datos'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado de CURP y RFC</title>
</head>
<body>
    <?php if (!empty($errores)): ?>
        <h1>Error en el registro</h1>
        <ul>
            <?php foreach ($errores as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
        <a href="form.php">Volver al formulario de captura</a>
    <?php else: ?>
        <h1>Registro de CURP y RFC exitoso</h1>
        <ul>
            <li><strong>CURP:</strong> <?= htmlspecialchars($datos['curp'], ENT_QUOTES, 'UTF-8') ?></li>
            <li><strong>RFC:</strong> <?= htmlspecialchars($datos['rfc'], ENT_QUOTES, 'UTF-8') ?></li>
        </ul>
        <a href="form.php">Volver al formulario de captura</a>
    <?php endif; ?>
</body>
</html>