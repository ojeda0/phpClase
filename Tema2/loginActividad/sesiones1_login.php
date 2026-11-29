<?php

    function comprobarUsuario($usuario, $contrasenya) {

        if($usuario === "usuario" && $contrasenya === "1234") {

            return ['nombre' => "usuario", 'rol' => 0];

        }elseif($usuario === "admin" && $contrasenya === "1234") {

            return ['nombre' => "admin", 'rol' => 1];

        }else {

            return FALSE;

        }

    }

    if($_SERVER['REQUEST_METHOD'] == "POST") {

        $usu = comprobarUsuario(trim(htmlspecialchars($_POST['usuario'])), trim(htmlspecialchars($_POST['contrasenya'])));

        if($usu == FALSE) {

            $error = TRUE; // marcar error de login
            $usuario = $_POST['usuario'];

        }else {

            session_start();
            session_regenerate_id();
            $_SESSION['usuario'] = $usu['nombre'];
            $_SESSION['rol'] = $usu['rol'];
            header("Location: sesiones1_principal.php");
            exit;

        }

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
    <?php

        if(isset($_GET['redirigido'])) {

            echo "<p>Por favor, inicia sesión.</p>";
        
        }

        if(isset($error) && $error == TRUE) {

            echo "<p>Campos inválidos.</p>";
        
        }

    ?>

    <h1>Inicio de sesión</h1>
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
        <label for="usuario">Usuario:</label>
        <input type="text" name="usuario" id="usuario" value="<?php if(isset($usuario)) echo $usuario; ?>">

        <br><br>

        <label for="contrasenya">Contraseña:</label>
        <input type="password" name="contrasenya" id="contrasenya">

        <br><br>

        <button type="submit">Enviar</button>
    </form>
</body>
</html>