<?php

namespace App\Model\Project;

class SectionCableView
{
    public function __construct(
        public readonly int $id,
        public readonly string $sectionCableId,
        public readonly string $manufacturer,
        public readonly string $name,
        public readonly string $brand,
        public readonly string $conductingSection,
        public readonly float $diameter,
        public readonly float $weight,
        public readonly ?string $notes,
        public readonly int $units,
        public readonly bool $hasDeprecatedInfo
    ) {
    }
}
