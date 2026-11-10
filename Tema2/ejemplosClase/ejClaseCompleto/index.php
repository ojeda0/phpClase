<?php 
    session_start();
    $_SESSION['long_time'] = time();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio de sesión</title>
</head>
<body>
    <h1>Inicio de sesión</h1>

    <?php 
        if(isset($_GET['mensaje'])) {
            echo "<h3>" . $_GET['mensaje'] . "</h3>";
        }
    ?>

    <form action="login.php" method="POST">
        <label for="usuario">Usuario:</label>
        <input type="text" name="usuario" id="usuario">

        <br><br>

        <label for="contrasenya">Contraseña:</label>
        <input type="password" name="contrasenya" id="contrasenya">

        <br><br>

        <button type="submit" value="iniciar">Iniciar sesión</button>
    </form>
</body>
</html>