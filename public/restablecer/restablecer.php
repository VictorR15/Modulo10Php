<?php
session_start();

$mensaje = $_SESSION['reset_mensaje'] ?? '';
$error = $_SESSION['reset_error'] ?? '';
$email_previo = $_SESSION['reset_email_previo'] ?? '';
unset($_SESSION['reset_mensaje'], $_SESSION['reset_error'], $_SESSION['reset_email_previo']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Restablecer contraseña</title>
    <style>
        .mensaje-error {
            color: #842029;
            background-color: #f8d7da;
            border: 1px solid #f5c2c7;
            padding: 10px;
            border-radius: 4px;
            max-width: 400px;
        }
        .mensaje-ok {
            color: #0f5132;
            background-color: #d1e7dd;
            border: 1px solid #badbcc;
            padding: 10px;
            border-radius: 4px;
            max-width: 400px;
        }
    </style>
</head>
<body>
    <h1>Restablecer contraseña</h1>

    <?php if ($error): ?>
        <p class="mensaje-error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <?php if ($mensaje): ?>
        <p class="mensaje-ok"><?php echo htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <form method="post" action="./procesar-restablecer.php">
        <p>
            <label for="email">Email</label><br>
            <input type="email" id="email" name="email" required
                   value="<?php echo htmlspecialchars($email_previo, ENT_QUOTES, 'UTF-8'); ?>">
        </p>
        <p>
            <button type="submit">Restablecer</button>
        </p>
    </form>
</body>
</html>