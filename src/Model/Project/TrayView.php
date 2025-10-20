<?php

namespace App\Model\Project;

use App\Entity\Flange;
use App\Model\Catalog\CatalogView;

class TrayView
{
    /**
     * @param CatalogView[] $catalogs
     */
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly ?string $description,
        public readonly string $image,
        public readonly int $finishId,
        public readonly Flange $flange,
        public readonly int $width,
        public readonly string $clientReference,
        public readonly ?float $weight,
        public readonly float $usefulSection,
        public readonly int $systemId,
        public readonly ?string $url,
        public readonly array $videos,
        public readonly array $catalogs,
        public readonly ?float $maxLoad = null,
        public readonly ?float $totalSection = null,
        public readonly ?float $cablesWeight = null,
        public readonly ?string $bc3 = null,
        public readonly ?string $rvt = null,
        public readonly ?string $acae = null,
        public readonly ?string $xls = null
    ) {;
    }
}
