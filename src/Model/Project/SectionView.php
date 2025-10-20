<?php

namespace App\Model\Project;

use App\Enum\CablesPlacement;
use App\Enum\ExtensionType;
use Symfony\Component\Uid\Uuid;

readonly class SectionView
{

    /**
     * @param SectionCableView[] $cables
     */
    public function __construct(
        public Uuid $id,
        public ?string $name,
        public ?string $notes,
        public float $length,
        public float $distance,
        public ExtensionType $extensionType,
        public float $extension,
        public int $traySystemId,
        public string $traySystemName,
        public ?int $finishId,
        public ?string $finishName,
        public CablesPlacement $cablesPlacement,
        public ?float $totalSection,
        public ?float $maxHeight,
        public ?float $totalWeight,
        public ?float $maxDiameter,
        public ?float $loadInSpan,
        public ?float $loadBySupport,
        public array $cables,
        public ?TrayView $tray,
        public int $position
    ) {
    }
}
