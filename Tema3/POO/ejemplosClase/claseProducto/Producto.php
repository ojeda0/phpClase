<?php

class Producto {

    private string $nombre;

    public function __construct(string $nombre) {

        $this->nombre = $nombre;

    }

    public function crearOtroProducto() : Producto {

        return new self("Otro producto");

    }

    public function getNombre() : string {

        return $this->nombre;

    }

}

$productoOriginal = new Producto("Producto A");
$productoClonado = clone $productoOriginal;

echo $productoOriginal->getNombre();
echo $productoClonado->getNombre();

$nuevoProducto = $productoOriginal->crearOtroProducto();
echo $nuevoProducto->getNombre();

