<?php

namespace App\Model\Cable;

class CableFromPim
{
    public function __construct(
        public readonly string $nombre,
        public readonly string $marca,
        public readonly string $seccion_conductora,
        public readonly string $diametro,
        public readonly string $peso,
        public readonly string $notas,
        /** @var string[] */
        public readonly array $fabricante
    ) {
    }
}
