<?php

namespace App\Domain;

class RegistroPeso
{
    public function __construct(
        public float $pesoKg,
        public string $fecha
    ) {}
}