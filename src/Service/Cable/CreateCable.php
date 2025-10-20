<?php

namespace App\Service\Cable;

use App\Entity\Cable;
use App\Model\Cable\{CableForm, CableView};
use App\Model\Shared\StringConverter;
use App\Repository\CableRepository;

class CreateCable
{

    public function __construct(private CableRepository $cableRepository)
    {
    }

    public function __invoke(CableForm $cableForm, int $userId): CableView
    {
        $cable = new Cable(
            $cableForm->getValidatedManufacturer(),
            $cableForm->getValidatedName(),
            $cableForm->getValidatedBrand(),
            $cableForm->getValidatedConductingSection(),
            StringConverter::toFloat($cableForm->getValidatedDiameter()),
            StringConverter::toFloat($cableForm->getValidatedWeight()),
            $userId
        );
        $this->cableRepository->save($cable);

        $cableView = new CableView(
            $cable->getSafeId(),
            $cable->getManufacturer(),
            $cable->getName(),
            $cable->getBrand(),
            $cable->getConductingSection(),
            $cable->getDiameter(),
            $cable->getWeight(),
            $cable->getNotes(),
            $cable->getUserId() !== null
        );
        return $cableView;
    }
}
