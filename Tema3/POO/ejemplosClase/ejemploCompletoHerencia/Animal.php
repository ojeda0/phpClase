<?php

class Animal {

    protected string $nombre;
    protected int $edad;

    //constructor
    public function __construct(string $nombre, int $edad) {

        $this->setNombre($nombre);
        $this->setEdad($edad);
        echo "Animal ($this->nombre) creado correctamente.<br>";

    }


    //destructor
    public function __destruct() {

        echo "Animal ($this->nombre) destruido correctamente.<br>";

    }


    //getter y setters
    public function getNombre(): string {

        return $this->nombre;

    }

    public function setNombre(string $nombre): void {

        $this->nombre = $nombre;

    }

    public function getEdad(): int {

        return $this->edad;

    }
    
    public function setEdad(int $edad): void {

        if(is_nan($edad) || $edad < 0) {

            throw new InvalidArgumentException("La edad debe ser válida y mayor que 0.");

        }

        $this->edad = $edad;

    }


    //funciones
    public function hacerSonido(): string {

        return "Este animal hace un sonido.<br>";

    }

    public function __toString(): string {

        return "Animal: " . get_class($this) . ",<br>
        Nombre: $this->nombre,<br>
        Edad: $this->edad año(s).<br>";

    }


}