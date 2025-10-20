<?php

namespace App\Service\Cable;

use App\Entity\Cable;
use App\Model\Cable\CableView;
use App\Repository\CableRepository;

class GetCables
{

    public function __construct(private CableRepository $cableRepository)
    {
    }

    /**
     * @return CableView[]
     */
    public function __invoke(int $userId, string $manufacturerId): array
    {
        $cables = $this->cableRepository->findByCriteria($userId, $manufacturerId);
        return array_map(fn (Cable $cable) => new CableView(
            $cable->getSafeId(),
            $cable->getManufacturer(),
            $cable->getName(),
            $cable->getBrand(),
            $cable->getConductingSection(),
            $cable->getDiameter(),
            $cable->getWeight(),
            $cable->getNotes(),
            $cable->getUserId() !== null
        ), $cables);
    }
}
