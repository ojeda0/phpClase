<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de registro</title>
</head>
<body>
    <h1>Registro de usuario</h1>

    <form action="validar.php" method="POST">
        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" id="nombre">

        <br><br>

        <label for="apellidos">Apellidos:</label>
        <input type="text" name="apellidos" id="apellidos">

        <br><br>

        <label for="direccion">Dirección:</label>
        <input type="text" name="direccion" id="direccion">

        <br><br>

        <label for="poblacion">Población:</label>
        <input type="text" name="poblacion" id="poblacion">

        <br><br>

        <label for="genero">Género:</label>
        <br>
        <input type="radio" name="genero" id="genero">Masculino</input>
        <br>
        <input type="radio" name="genero" id="genero">Femenino</input>

        <br><br>

        <label for="condiciones">He leído y acepto las condiciones</label>
        <input type="checkbox" name="condiciones">

        <br>

        <button type="submit">Enviar</button>
    </form>
</body>
</html>