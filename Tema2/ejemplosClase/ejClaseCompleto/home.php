<?php
    include "session_check.php";


    if(!isset($_SESSION['usuario'])){

        header("Location: index.php?mensaje=Debes iniciar sesión.");

    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Hola <?php echo $_SESSION['usuario']; ?></h1>

    <br>

    <a href="logout.php">Cerrar sesión</a>
</body>
</html>