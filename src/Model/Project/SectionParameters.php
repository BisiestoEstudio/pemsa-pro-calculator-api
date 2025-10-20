<?php

namespace App\Model\Project;

class SectionParameters
{
    public function __construct(
        public readonly float $maxDiameter,
        public readonly float $unitsOfCableWithMaxDiameter,
        public readonly float $totalCables,
        public readonly float $totalDiameter,
        public readonly float $averageDiameter,
        public readonly float $totalWeight,
        public readonly float $totalSection,
    ) {
    }
}
