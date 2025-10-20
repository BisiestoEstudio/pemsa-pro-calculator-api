<?php

namespace App\Model\Cable;

class CableView
{
    public function __construct(
        public readonly int $id,
        public readonly string $manufacturer,
        public readonly string $name,
        public readonly string $brand,
        public readonly string $conductingSection,
        public readonly float $diameter,
        public readonly float $weight,
        public readonly ?string $notes,
        public readonly bool $isEditable
    ) {
    }
}
