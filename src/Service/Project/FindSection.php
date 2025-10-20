<?php

namespace App\Service\Project;

use App\Entity\Section;
use App\Repository\SectionRepository;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Uid\Uuid;

class FindSection
{

    public function __construct(private SectionRepository $sectionRepository)
    {
    }

    public function __invoke(Uuid $sectionId): Section
    {
        $section = $this->sectionRepository->find($sectionId);
        if ($section === null) {
            throw new NotFoundHttpException(sprintf("Section with id \"%s\" not found", $sectionId->toRfc4122()));
        }
        return $section;
    }
}
