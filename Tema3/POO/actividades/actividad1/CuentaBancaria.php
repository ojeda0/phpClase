<?php

class CuentaBancaria {

    //atributos
    private string $usuario;
    private int $pin;
    private float $saldo;
    private array $ingresos;
    private array $retiros;


    //constructor
    public function __construct(string $usuario, int $pin) {

        $this->usuario = $usuario;
        $this->cambiaPin($pin);

        $this->saldo = 0.0;
        $this->ingresos = [];
        $this->retiros = [];

    }


    //getters y setters solicitados
    public function getSaldo(): float {

        return $this->saldo;

    }

    public function getEntradas(): array {

        return $this->ingresos;

    }

    public function getSalidas(): array {

        return $this->retiros;

    }

    
    //metodos
    public function cambiaPin(int $pin): void {

        $this->pin = $pin;

    }

    public function validaUsuario(string $usuario, int $pin): bool {

        return $this->usuario === $usuario && $this->pin === $pin;

    }

    public function ingresar(float $cantidad): void {

        if($cantidad <= 0) {

            throw new InvalidArgumentException("La cantidad a ingresar debe ser mayor a 0.");

        }

        $this->saldo += $cantidad;
        $this->ingresos[] = $cantidad;

    }

    public function sacar(float $cantidad): void {

        if($cantidad <= 0) {

            throw new InvalidArgumentException("La cantidad a retirar debe ser mayor a 0.");

        }elseif($cantidad > $this->saldo) {

            throw new InvalidArgumentException("La cantidad a retirar debe ser menor o igual que el saldo disponible.");

        }

        $this->saldo -= $cantidad;
        $this->retiros[] = $cantidad;

    }



}