<?php

namespace App\Domain;

class AnimalPesable extends AnimalBase
{
    private array $registrosPeso = [];

    public function agregarRegistroPeso(RegistroPeso $registro): void
    {
        $this->registrosPeso[] = $registro;
    }

    public function calcularGananciaDiariaPromedio(): ?float
    {
        if (count($this->registrosPeso) < 2) {
            return null;
        }

        $primerPeso = $this->registrosPeso[0]->pesoKg;
        $ultimoPeso = end($this->registrosPeso)->pesoKg;

        return $ultimoPeso - $primerPeso;
    }

    public function calcularIndiceCondicionCorporal(): float
    {
        return 5.0;
    }
}