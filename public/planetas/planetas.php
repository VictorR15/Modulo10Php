<?php

$planetas = [
    [
        'nombre' => 'Mercurio',
        'descripcion' => 'El planeta más cercano al Sol y el más pequeño del sistema solar, con temperaturas extremas.',
    ],
    [
        'nombre' => 'Venus',
        'descripcion' => 'El más caliente debido a su densa atmósfera de dióxido de carbono con fuerte efecto invernadero.',
    ],
    [
        'nombre' => 'Tierra',
        'descripcion' => 'El tercer planeta desde el Sol y el único conocido con vida. Tiene agua líquida en su superficie y una atmósfera rica en nitrógeno y oxígeno.',
    ],
    [
        'nombre' => 'Marte',
        'descripcion' => 'Conocido como el planeta rojo por el óxido de hierro en su superficie; posee volcanes y cañones gigantes.',
    ],
    [
        'nombre' => 'Júpiter',
        'descripcion' => 'El planeta más grande del sistema solar, un gigante gaseoso con bandas de nubes y la Gran Mancha Roja.',
    ],
    [
        'nombre' => 'Saturno',
        'descripcion' => 'Gigante gaseoso famoso por su extenso y brillante sistema de anillos de hielo y roca.',
    ],
    [
        'nombre' => 'Urano',
        'descripcion' => 'Gigante de hielo con un eje de rotación altamente inclinado que parece rodar de lado.',
    ],
    [
        'nombre' => 'Neptuno',
        'descripcion' => 'El planeta más lejano al Sol, un gigante de hielo con vientos supersónicos e intensa actividad atmosférica.',
    ],
];

$param = $_GET['planeta'] ?? $_GET['id'] ?? null;

// Validar que sea un entero válido (evita cadenas como "2abc", decimales o negativos)
$indiceValido = filter_var(
    $param,
    FILTER_VALIDATE_INT,
    [
        'options' => [
            'min_range' => 0,
            'max_range' => count($planetas) - 1,
        ],
    ]
);

$planetaSeleccionado = $indiceValido !== false ? $planetas[$indiceValido] : null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planetas</title>
</head>
<body>
    <h1>Planetas</h1>

    <?php if ($planetaSeleccionado !== null): ?>
        <h2><?= htmlspecialchars($planetaSeleccionado['nombre'], ENT_QUOTES, 'UTF-8') ?></h2>
        <p><?= htmlspecialchars($planetaSeleccionado['descripcion'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php else: ?>
        <p>Indique un número válido de planeta (0 al 7) para conocer su descripción.</p>
    <?php endif; ?>
</body>
</html>