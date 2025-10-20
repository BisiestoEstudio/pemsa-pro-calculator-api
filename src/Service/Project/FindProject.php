<?php

namespace App\Service\Project;

use App\Entity\Project;
use App\Repository\ProjectRepository;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class FindProject
{

    public function __construct(private ProjectRepository $projectRepository)
    {
    }

    public function __invoke(int|string $projectId): Project
    {
        $project = $this->projectRepository->find($projectId);
        if ($project === null) {
            throw new NotFoundHttpException("Project with id \"$projectId\" not found");
        }
        return $project;
    }
}
