<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

        if(isset($_COOKIE['idioma'])) {

            $idioma = $_COOKIE['idioma'];

        }else {

            $idioma = "es";

        }

        if($idioma == "es") {

            echo "Bienvenido a nuestra página en español.";

        }elseif($idioma == "en") {

            echo "Welcome to our website in English.";

        }

    ?>
</body>
</html>