<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ./restablecer.php');
    exit;
}

$email_crudo = trim($_POST['email'] ?? '');
$email = filter_var($email_crudo, FILTER_VALIDATE_EMAIL);

if ($email === false) {
    $_SESSION['reset_error'] = 'Ingresa un correo electrónico válido.';
    $_SESSION['reset_email_previo'] = $email_crudo;
    header('Location: ./restablecer.php');
    exit;
}

try {
    $dsn = 'pgsql:host=postgres-18;port=5432;dbname=Modulo-10';
    $pdo = new PDO($dsn, 'postgres', 'Password123.', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $stmt = $pdo->prepare('SELECT id_usuario, email FROM usuario WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => $email]);
    $usuario = $stmt->fetch();

    if ($usuario) {
        $token = bin2hex(random_bytes(32)); 
        $stmtDelete = $pdo->prepare('DELETE FROM token_restablecer WHERE id_usuario = :id_usuario');
        $stmtDelete->execute([':id_usuario' => $usuario['id_usuario']]);

        $stmtInsert = $pdo->prepare(
            'INSERT INTO token_restablecer (id_usuario, token)
             VALUES (:id_usuario, :token)'
        );
        $stmtInsert->execute([
            ':id_usuario' => $usuario['id_usuario'],
            ':token' => $token,
        ]);

       $enlace = 'http://localhost/public/restablecer/reset-password.php?token=' . urlencode($token);

        $asunto = 'Restablecer contraseña';
        $cuerpo = "Hola,\n\nUsa el siguiente enlace para restablecer tu contraseña:\n" . $enlace . "\n";
        $headers = "From: no-reply@localhost\r\nContent-Type: text/plain; charset=UTF-8";
        @mail($usuario['email'], $asunto, $cuerpo, $headers);
    }

    $_SESSION['reset_mensaje'] = 'Si el correo está registrado, se ha generado el enlace para restablecer la contraseña.';
    if ($usuario && isset($enlace)) {
        $_SESSION['reset_mensaje'] .= ' (Enlace de prueba: ' . $enlace . ')';
    }

    header('Location: ./restablecer.php');
    exit;
} catch (PDOException $e) {
    $_SESSION['reset_error'] = 'Ocurrió un error al procesar la solicitud.';
    $_SESSION['reset_email_previo'] = $email_crudo;
    header('Location: ./restablecer.php');
    exit;
}
