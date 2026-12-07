<?php
session_start();

$registro_error = $_SESSION['registro_error'] ?? '';
$datos_previos = $_SESSION['registro_previo'] ?? [
    'nombre' => '',
    'apellidos' => '',
    'email' => '',
];
unset($_SESSION['registro_error'], $_SESSION['registro_previo']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de usuario</title>
    <style>
        .mensaje-error {
            color: #842029;
            background-color: #f8d7da;
            border: 1px solid #f5c2c7;
            padding: 10px;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <h1>Crear cuenta</h1>

    <?php if ($registro_error): ?>
        <p class="mensaje-error"><?php echo htmlspecialchars($registro_error, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <form method="post" action="./registrar-usuario.php">
        <p>
            <label for="nombre">Nombre</label><br>
            <input type="text" id="nombre" name="nombre" maxlength="40" required
                   value="<?php echo htmlspecialchars($datos_previos['nombre'], ENT_QUOTES, 'UTF-8'); ?>">
        </p>

        <p>
            <label for="apellidos">Apellidos</label><br>
            <input type="text" id="apellidos" name="apellidos" maxlength="40" required
                   value="<?php echo htmlspecialchars($datos_previos['apellidos'], ENT_QUOTES, 'UTF-8'); ?>">
        </p>

        <p>
            <label for="email">Correo electrónico</label><br>
            <input type="email" id="email" name="email" required
                   value="<?php echo htmlspecialchars($datos_previos['email'], ENT_QUOTES, 'UTF-8'); ?>">
        </p>

        <p>
            <label for="password">Contraseña</label><br>
            <input type="password" id="password" name="password" required>
        </p>

        <p>
            <label for="password_confirm">Confirmar contraseña</label><br>
            <input type="password" id="password_confirm" name="password_confirm" required>
        </p>

        <p>
            <button type="submit">Registrarse</button>
            <a href="./login-form.php">Volver al login</a>
        </p>
    </form>
</body>
</html>