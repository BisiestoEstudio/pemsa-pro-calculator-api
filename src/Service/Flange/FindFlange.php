<?php

namespace App\Service\Flange;

use App\Entity\Flange;
use App\Repository\FlangeRepository;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class FindFlange
{

    public function __construct(private FlangeRepository $flangeRepository)
    {
    }

    public function __invoke(int|string $flangeId): Flange
    {
        $flange = $this->flangeRepository->find($flangeId);
        if ($flange === null) {
            throw new NotFoundHttpException("Flange with id \"$flangeId\" not found");
        }
        return $flange;
    }
}
