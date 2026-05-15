<?php

namespace App\Domain;

abstract class AnimalBase
{
    public function __construct(
        protected string $numeroArete,
        protected string $nombre
    ) {}

    public function getNumeroArete(): string
    {
        return $this->numeroArete;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }
}