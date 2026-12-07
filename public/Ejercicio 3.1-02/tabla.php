<?php
declare(strict_types=1);

$parametrosSesion = [
    'session.use_cookies',
    'session.use_only_cookies',
    'session.use_strict_mode',
    'session.cookie_httponly',
    'session.cookie_secure',
    'session.cookie_samesite',
    'session.cookie_lifetime',
    'session.cookie_domain',
    'session.cookie_partitioned',
    'session.cookie_path',
    'session.gc_maxlifetime'
];

function obtenerValorActualFormateado(string $parametro): string
{
    $valor = ini_get($parametro);

    if ($valor === false) {
        return 'bool(false)';
    }

    ob_start();
    var_dump($valor);
    $salida = ob_get_clean();

    return $salida !== false ? trim($salida) : '';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Variables que controlan la cookie de sesión</title>
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            margin: 24px;
            color: #111;
        }
        h1 {
            font-size: 1.15rem;
            margin-bottom: 14px;
        }
        table {
            border-collapse: collapse;
            min-width: 340px;
        }
        th, td {
            border: 1px solid #444;
            padding: 6px 10px;
            text-align: left;
            font-size: 0.92rem;
        }
        th {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h1>Variables que controlan la cookie de sesión</h1>

    <table>
        <thead>
            <tr>
                <th>Parámetro</th>
                <th>Valor actual</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($parametrosSesion as $parametro): ?>
                <tr>
                    <td><?= htmlspecialchars($parametro, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars(obtenerValorActualFormateado($parametro), ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>