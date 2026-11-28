<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de registro al boletín</title>
</head>
<body>
    <h1>Formulario de registro al boletín</h1>
    <p>Solo para mayores de 18 años</p>

    <form action="procesar.php" method="post">
        <label for="nombre">Nombre completo:</label><br>
        <input type="text" id="nombre" name="nombre" ><br><br>

        <label for="email">Dirección de correo electrónico</label><br>
        <input type="email" id="email" name="email" ><br><br>

        <label for="edad">Edad:</label><br>
        <input type="number" id="edad" name="edad" min="1" ><br><br>

        <button type="submit">Enviar</button>
    </form>
</body>
</html>