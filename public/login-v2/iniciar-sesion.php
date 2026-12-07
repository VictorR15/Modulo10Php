<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login-form.php');
    exit;
}

$email_recibido = filter_input(INPUT_POST, 'usr_email', FILTER_VALIDATE_EMAIL);
$password_recibido = $_POST['usr_password'] ?? '';

if ($email_recibido === false || empty($password_recibido)) {
    $_SESSION['error']  = 'Las credenciales ingresadas son incorrectas';
    $_SESSION['usr_email_previo'] = $recibido;    
    header('Location: login-form.php');
    exit;    
}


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
    session_start();
    session_regenerate_id(true);
    $_SESSION['id_usuario'] = $registro_usuario['id_usuario'];
    header('Location: ./dashboard.php');
    exit;
}

$_SESSION['error']  = 'Las credenciales ingresadas son incorrectas';
$_SESSION['usr_email_previo'] = $recibido;    
header('Location: login-form.php');
exit;    

?>

