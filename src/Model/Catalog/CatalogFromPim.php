<?php

namespace App\Model\Catalog;

class CatalogFromPim
{
    public function __construct(
        public readonly int $id,
        public readonly string $referencia,
        public readonly string $nombre_en,
        public readonly string $nombre_es,
        public readonly string $nombre_fr,
        public readonly string $nombre_pt,
        public readonly string $enlace_en,
        public readonly string $enlace_es,
        public readonly string $enlace_pt,
        public readonly string $enlace_fr,
    ) {
    }
}
