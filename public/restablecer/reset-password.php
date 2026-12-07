<?php
session_start();

$dsn = 'pgsql:host=postgres-18;port=5432;dbname=Modulo-10';
$pdoOptions = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

function limpiarSesionActual(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }
    session_destroy();
}


function invalidarSesionesDeUsuario(int $idUsuario): void
{
    
    if (isset($_SESSION['id_usuario']) && (int) $_SESSION['id_usuario'] === $idUsuario) {
        limpiarSesionActual();
    }

    $savePath = session_save_path();
    if ($savePath && is_dir($savePath) && is_readable($savePath)) {
        
        $partes = explode(';', $savePath);
        $dir = end($partes);
        if (is_dir($dir) && is_readable($dir)) {
            $archivos = glob(rtrim($dir, '/\\') . '/sess_*');
            if ($archivos) {
                foreach ($archivos as $archivo) {
                    if (is_writable($archivo)) {
                        $contenido = @file_get_contents($archivo);
                        if ($contenido !== false && strpos($contenido, 'id_usuario|i:' . $idUsuario . ';') !== false) {
                            @unlink($archivo);
                        }
                    }
                }
            }
        }
    }
}

function validarTokenVigente(PDO $pdo, string $token): ?array
{
    if ($token === '') {
        return null;
    }

    $stmt = $pdo->prepare(
        'SELECT t.id_token, t.id_usuario, t.expires_at, t.used_at
         FROM token_restablecer t
         WHERE t.token = :token
           AND t.used_at IS NULL
           AND t.expires_at > CURRENT_TIMESTAMP
         LIMIT 1'
    );
    $stmt->execute([':token' => $token]);
    $fila = $stmt->fetch();

    return $fila ?: null;
}

$tokenInvalido = false;
$passwordRestablecida = false;
$formError = '';
$tokenParam = trim($_GET['token'] ?? ($_POST['token'] ?? ''));

try {
    $pdo = new PDO($dsn, 'postgres', 'Password123.', $pdoOptions);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $registroToken = validarTokenVigente($pdo, $tokenParam);

        if (!$registroToken) {
            $tokenInvalido = true;
        } else {
            $nuevaPassword = $_POST['password'] ?? '';
            $confirmarPassword = $_POST['password_confirm'] ?? '';

            if ($nuevaPassword === '' || $confirmarPassword === '') {
                $formError = 'Debes ingresar y confirmar la nueva contraseña.';
            } elseif ($nuevaPassword !== $confirmarPassword) {
                $formError = 'Las contraseñas no coinciden.';
            } elseif (
                strlen($nuevaPassword) < 8 ||
                !preg_match('/[A-Z]/', $nuevaPassword) ||
                !preg_match('/[a-z]/', $nuevaPassword) ||
                !preg_match('/[0-9]/', $nuevaPassword)
            ) {
                $formError = 'La contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula y un número.';
            } else {
                $nuevoHash = password_hash($nuevaPassword, PASSWORD_DEFAULT);
                $idUsuario = (int) $registroToken['id_usuario'];
                $idToken = (int) $registroToken['id_token'];

                $pdo->beginTransaction();

                
                $stmtUpdateUser = $pdo->prepare(
                    'UPDATE usuario
                     SET passwd = :passwd, updated_at = CURRENT_TIMESTAMP
                     WHERE id_usuario = :id_usuario'
                );
                $stmtUpdateUser->execute([
                    ':passwd' => $nuevoHash,
                    ':id_usuario' => $idUsuario,
                ]);

                
                $stmtExpireToken = $pdo->prepare(
                    'UPDATE token_restablecer
                     SET used_at = CURRENT_TIMESTAMP, expires_at = CURRENT_TIMESTAMP
                     WHERE id_token = :id_token'
                );
                $stmtExpireToken->execute([':id_token' => $idToken]);

                $pdo->commit();

                
                invalidarSesionesDeUsuario($idUsuario);

                $passwordRestablecida = true;
            }
        }
    } else {
        
        $registroToken = validarTokenVigente($pdo, $tokenParam);
        if (!$registroToken) {
            $tokenInvalido = true;
        }
    }
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $tokenInvalido = true;
}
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
            max-width: 420px;
        }
        .mensaje-ok {
            color: #0f5132;
            background-color: #d1e7dd;
            border: 1px solid #badbcc;
            padding: 10px;
            border-radius: 4px;
            max-width: 420px;
        }
    </style>
</head>
<body>
    <h1>Restablecer contraseña</h1>

    <?php if ($passwordRestablecida): ?>
        <p class="mensaje-ok">Tu contraseña ha sido restablecida exitosamente.</p>
        <p><a href="../login-v4/login-form.php">Ir a iniciar sesión</a></p>
    <?php elseif ($tokenInvalido): ?>
        <p class="mensaje-error">El token proporcionado es inválido</p>
    <?php else: ?>
        <?php if ($formError): ?>
            <p class="mensaje-error"><?php echo htmlspecialchars($formError, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>

        <form method="post" action="">
            <input type="hidden" name="token" value="<?php echo htmlspecialchars($tokenParam, ENT_QUOTES, 'UTF-8'); ?>">

            <p>
                <label for="password">Nueva contraseña</label><br>
                <input type="password" id="password" name="password" required minlength="8">
            </p>

            <p>
                <label for="password_confirm">Confirmar nueva contraseña</label><br>
                <input type="password" id="password_confirm" name="password_confirm" required minlength="8">
            </p>

            <p>
                <button type="submit">Guardar nueva contraseña</button>
            </p>
        </form>
    <?php endif; ?>
</body>
</html>