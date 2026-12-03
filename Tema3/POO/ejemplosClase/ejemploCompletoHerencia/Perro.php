<?php

require_once "Animal.php";

class Perro extends Animal {

    private string $raza;

    //constructor
    public function __construct(string $nombre, int $edad, string $raza) {

        parent::__construct($nombre, $edad);
        $this->setRaza($raza);
        echo "Perro ($this->nombre) creado correctamente.<br>";


    }


    //destructor
    public function __destruct() {

        echo "Perro ($this->nombre) destruido correctamente.<br>";


    }


    //getters y setters
    public function getRaza(): string {

        return $this->raza;

    }

    public function setRaza(string $raza): void {

        $this->raza = $raza;

    }


    //funciones
    public function hacerSonido(): string {

        return "¡Guau, guau!<br>";

    }

    public function __toString(): string {

        return parent::__toString() . "Raza: $this->raza.<br>";

    }

}