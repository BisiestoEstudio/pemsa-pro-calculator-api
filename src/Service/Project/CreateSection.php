<?php

namespace App\Service\Project;

use App\Entity\Section;
use App\Enum\CablesPlacement;
use App\Repository\SectionRepository;
use Symfony\Component\Uid\Uuid;

class CreateSection
{

    public function __construct(private SectionRepository $sectionRepository)
    {
    }

    public function __invoke(
        Uuid $uuid,
        int|string $projectId,
        int $traySystemId,
        CablesPlacement $cablesPlacement,
        int $position
    ): Section {
        $section = new Section($uuid, (int)$projectId, $traySystemId, $cablesPlacement, position: $position);
        $this->sectionRepository->add($section);
        return $section;
    }
}
