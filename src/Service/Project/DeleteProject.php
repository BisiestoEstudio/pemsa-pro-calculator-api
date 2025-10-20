<?php

namespace App\Service\Project;

use App\Repository\ProjectRepository;
use App\Repository\SectionCableRepository;
use App\Repository\SectionRepository;

class DeleteProject
{

    public function __construct(
        private FindProject $findProject,
        private ProjectRepository $projectRepository,
        private SectionRepository $sectionRepository,
        private SectionCableRepository $sectionCableRepository
    ) {
    }

    public function __invoke(int|string $projectId): void
    {
        $project = ($this->findProject)($projectId);

        $sections = $this->sectionRepository->findBy([
            'projectId' => $project->getId()
        ]);
        foreach ($sections as $section) {
            $this->sectionRepository->delete($section);
            $sectionCables = $this->sectionCableRepository->findBy([
                'sectionId' => $section->getId()
            ]);
            foreach ($sectionCables as $sectionCable) {
                $this->sectionCableRepository->delete($sectionCable);
            }
        }

        $this->projectRepository->delete($project, true);
    }
}
