<?php

namespace App\Domain;

class AnimalRecienNacido extends AnimalBase
{
    public function registrarPesoInicial(float $pesoKg): AnimalPesable
    {
        $animalPesable = new AnimalPesable(
            $this->numeroArete,
            $this->nombre
        );

        $animalPesable->agregarRegistroPeso(
            new RegistroPeso($pesoKg, date('Y-m-d'))
        );

        return $animalPesable;
    }
}