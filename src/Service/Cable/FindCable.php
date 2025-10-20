<?php

namespace App\Service\Cable;

use App\Entity\Cable;
use App\Repository\CableRepository;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class FindCable
{

    public function __construct(private CableRepository $cableRepository)
    {
    }

    public function __invoke(int|string $cableId): Cable
    {
        $cable = $this->cableRepository->find($cableId);
        if ($cable === null) {
            throw new NotFoundHttpException("Cable with id \"$cableId\" not found");
        }
        return $cable;
    }
}
