<?php

    if(isset($_COOKIE['color'])) {

        $color = $_COOKIE['color'];

    }else {

        $color = "blanco";

    }

    if($color == "blanco") {
        
        echo "
            <style>
                body { background-color: white; }
            </style>
        ";

    }elseif($color == "rojo") {

        echo "
            <style>
                body { background-color: red; }
            </style>
        ";

    }elseif($color == "verde") {

        echo "
            <style>
                body { background-color: green; }
            </style>
        ";

    }elseif($color == "azul") {

        echo "
            <style>
                body { background-color: blue; }
            </style>
        ";

    }

?>