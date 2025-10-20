<?php

namespace App\Model\Project;

class TraySystemFromPim
{
    public function __construct(
        public readonly string $referencia,
        public readonly string $nombre_en,
        public readonly string $nombre_es,
        public readonly string $nombre_fr,
        public readonly string $nombre_pt
    ) {
    }
}
