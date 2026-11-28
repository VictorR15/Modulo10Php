<?php
session_start();

$errores = [];
$curp    = '';
$rfc     = '';

// Expresiones regulares
$regExCurp = '/^[A-Z]{4}\d{6}[HM][A-Z]{2}[B-DF-HJ-NP-TV-Z]{3}[A-Z\d]\d$/';
$regExRfc  = '/^[A-Z&Ñ]{4}\d{6}(?:[A-Z\d]{3})?$/u';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $curp = strtoupper(trim($_POST['curp'] ?? ''));
    $rfc  = strtoupper(trim($_POST['rfc'] ?? ''));

    if ($curp === '' || !preg_match($regExCurp, $curp)) {
        $errores[] = 'El formato de la CURP no es válido (debe tener 18 caracteres con estructura oficial).';
    }

    if ($rfc === '' || !preg_match($regExRfc, $rfc)) {
        $errores[] = 'El formato del RFC no es válido.';
    }
} else {
    $errores[] = 'Acceso no válido. Completa el formulario primero.';
}

$_SESSION['resultado_curp_rfc'] = [
    'errores' => $errores,
    'datos'   => [
        'curp' => $curp,
        'rfc'  => $rfc,
    ],
];

header('Location: resultado.php');
exit;