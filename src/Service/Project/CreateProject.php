<?php

namespace App\Service\Project;

use App\Entity\Project;
use App\Repository\ProjectRepository;
use App\Repository\SectionCableRepository;
use App\Repository\SectionRepository;

class CreateProject
{

    public function __construct(
        private FindProject $findProject,
        private ProjectRepository $projectRepository,
        private SectionRepository $sectionRepository,
        private SectionCableRepository $sectionCableRepository
    ) {
    }

    public function __invoke(int $userId, int|string|null $sourceId): Project
    {
        if ($sourceId !== null) {
            $sourceProject = ($this->findProject)($sourceId);

            $project = $sourceProject->clone();
            $this->projectRepository->save($project);

            $sourceSections = $this->sectionRepository->findBy([
                'projectId' => $sourceProject->getId()
            ]);
            foreach ($sourceSections as $sourceSection) {
                $section = $sourceSection->clone($project->getSafeId());
                $this->sectionRepository->add($section);

                $sourceSectionCables = $this->sectionCableRepository->findBy([
                    'sectionId' => $sourceSection->getId()
                ]);
                foreach ($sourceSectionCables as $sourceSectionCable) {
                    $sectionCable = $sourceSectionCable->clone($section->getId());
                    $this->sectionCableRepository->add($sectionCable);
                }
            }
        } else {
            $project = Project::createWithUser($userId);
        }
        $this->projectRepository->save($project);

        return $project;
    }
}
