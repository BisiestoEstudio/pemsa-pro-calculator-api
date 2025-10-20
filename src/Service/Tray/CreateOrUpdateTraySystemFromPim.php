<?php

namespace App\Service\Tray;

use App\Entity\TranslatedField;
use App\Entity\TraySystem;
use App\Model\Project\TraySystemFromPim;
use App\Repository\TraySystemRepository;

class CreateOrUpdateTraySystemFromPim
{

    public function __construct(private TraySystemRepository $traySystemRepository)
    {
    }

    public function __invoke(TraySystemFromPim $traySystemFromPim, int $updatedFromPimAt): TraySystem
    {
        $traySystem = $this->traySystemRepository->findOneBy(['reference' => $traySystemFromPim->referencia]);

        $name = TranslatedField::create(
            $traySystemFromPim->nombre_es,
            $traySystemFromPim->nombre_en,
            $traySystemFromPim->nombre_fr,
            $traySystemFromPim->nombre_pt
        );

        if ($traySystem === null) {
            $traySystem = new TraySystem(
                reference: $traySystemFromPim->referencia,
                name: $name,
                updatedFromPimAt: $updatedFromPimAt
            );
            $this->traySystemRepository->add($traySystem);
        } else {
            $traySystem->update($name, $updatedFromPimAt);
        }

        return $traySystem;
    }
}
