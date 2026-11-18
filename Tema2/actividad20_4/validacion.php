<?php
    if(isset($_POST['idioma'])) {

        $idioma = htmlspecialchars($_POST['idioma']);

        //30 días de cookie
        setcookie('idioma', $idioma, time() + 3600 * 24 * 30);

        header("Location: destino.php");
        exit;

    }else {

        header("Location: formulario.php");
        exit;

    }

?>