<?php

namespace App\Service\Tray;

use App\Entity\Finish;
use App\Entity\TranslatedField;
use App\Model\Project\FinishFromPim;
use App\Repository\FinishRepository;

class CreateOrUpdateFinishFromPim
{

    public function __construct(private FinishRepository $finishRepository)
    {
    }

    public function __invoke(FinishFromPim $finishFromPim, int $updatedFromPimAt): Finish
    {
        $finish = $this->finishRepository->findOneBy(['reference' => $finishFromPim->referencia]);

        $name = TranslatedField::create(
            $finishFromPim->nombre_es,
            $finishFromPim->nombre_en,
            $finishFromPim->nombre_fr,
            $finishFromPim->nombre_pt
        );

        if ($finish === null) {
            $finish = new Finish(
                reference: $finishFromPim->referencia,
                name: $name,
                updatedFromPimAt: $updatedFromPimAt
            );
            $this->finishRepository->add($finish);
        } else {
            $finish->update($name, $updatedFromPimAt);
        }

        return $finish;
    }
}
