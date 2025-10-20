<?php

namespace App\Service\Project;

use App\Entity\SectionCable;
use App\Repository\SectionCableRepository;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class FindSectionCable
{

    public function __construct(private SectionCableRepository $sectionCableRepository)
    {
    }

    public function __invoke(int|string $sectionCableId): SectionCable
    {
        $sectionCable = $this->sectionCableRepository->find($sectionCableId);
        if ($sectionCable === null) {
            throw new NotFoundHttpException("Section cable with id \"$sectionCableId\" not found");
        }
        return $sectionCable;
    }
}
