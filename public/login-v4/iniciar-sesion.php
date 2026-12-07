<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ./login-form.php');
    exit;
}

$email_crudo = trim($_POST['usr_email'] ?? '');
$email_recibido = filter_var($email_crudo, FILTER_VALIDATE_EMAIL);
$password_recibido = $_POST['usr_password'] ?? '';

if ($email_recibido === false || empty($password_recibido)) {
    $_SESSION['error'] = 'Las credenciales ingresadas son incorrectas';
    $_SESSION['usr_email_previo'] = $email_crudo;
    header('Location: ./login-form.php');
    exit;
}

try {
    $dsn = 'pgsql:host=postgres-18;port=5432;dbname=Modulo-10';
    $pdo = new PDO($dsn, 'postgres', 'Password123.', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $stmt = $pdo->prepare(
        'SELECT id_usuario, email, passwd FROM usuario WHERE email = :email LIMIT 1'
    );
    $stmt->execute([':email' => $email_recibido]);
    $registro_usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($registro_usuario && password_verify($password_recibido, $registro_usuario['passwd'])) {
        if (password_needs_rehash($registro_usuario['passwd'], PASSWORD_DEFAULT)) {
            $nuevo_hash = password_hash($password_recibido, PASSWORD_DEFAULT);

            $stmtRehash = $pdo->prepare(
                'UPDATE usuario
                 SET passwd = :passwd, updated_at = CURRENT_TIMESTAMP
                 WHERE id_usuario = :id_usuario'
            );
            $stmtRehash->execute([
                ':passwd' => $nuevo_hash,
                ':id_usuario' => $registro_usuario['id_usuario'],
            ]);
        }

        session_regenerate_id(true);
        $_SESSION['id_usuario'] = $registro_usuario['id_usuario'];
        header('Location: ./dashboard.php');
        exit;
    }

    $_SESSION['error'] = 'Las credenciales ingresadas son incorrectas';
    $_SESSION['usr_email_previo'] = $email_crudo;
    header('Location: ./login-form.php');
    exit;
} catch (PDOException $e) {
    $_SESSION['error'] = 'Error al procesar el inicio de sesión';
    $_SESSION['usr_email_previo'] = $email_crudo;
    header('Location: ./login-form.php');
    exit;
}