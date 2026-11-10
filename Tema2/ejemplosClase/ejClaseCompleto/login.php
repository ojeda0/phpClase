<?php
    include "session_check.php";

    if($_POST['usuario'] == "david" && $_POST['contrasenya'] == "1234") {
        //Si son correctos los guardo en la sesión
        $_SESSION['usuario'] = $_POST['usuario'];
        $_SESSION['contrasenya'] = $_POST['contrasenya'];

        header("Location: home.php");

    }else {

        header("Location: index.php?mensaje=Usuario o contraseña incorrecta.");

    }

?>