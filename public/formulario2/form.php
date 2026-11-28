<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de registro con CURP y RFC</title>
</head>
<body>
    <h1>Formulario de registro con CURP y RFC</h1>

    <form action="procesar.php" method="post">
        <label for="curp">CURP:</label><br>
        <input type="text" id="curp" name="curp" required><br><br>

        <label for="rfc">RFC</label><br>
        <input type="text" id="rfc" name="rfc" required><br><br>

        <button type="submit">Enviar</button>
    </form>
</body>
</html>