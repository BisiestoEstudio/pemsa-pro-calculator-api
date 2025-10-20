<?php

namespace App\Service\Cable;

use App\Model\Cable\CableView;
use App\Model\Cable\CableForm;
use App\Repository\CableRepository;

class UpdateCable
{

    public function __construct(private FindCable $findCable, private CableRepository $cableRepository)
    {
    }

    public function __invoke(int|string $id, CableForm $cableForm): CableView
    {
        $cable = ($this->findCable)($id);
        $cable->update([
            'manufacturer' => $cableForm->manufacturer,
            'name' => $cableForm->name,
            'brand' => $cableForm->brand
        ]);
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
