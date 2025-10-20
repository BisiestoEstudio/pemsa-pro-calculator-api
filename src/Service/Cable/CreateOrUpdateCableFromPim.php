<?php

namespace App\Service\Cable;

use App\Entity\Cable;
use App\Model\Cable\{CableFromPim};
use App\Model\Shared\StringConverter;
use App\Repository\CableRepository;

class CreateOrUpdateCableFromPim
{

    public function __construct(private CableRepository $cableRepository)
    {
    }

    public function __invoke(CableFromPim $cableFromPim, int $updatedFromPimAt): Cable
    {
        $fabricante = $cableFromPim->fabricante[0];
        $cable = $this->cableRepository->findOneBy([
            'reference' => Cable::calculateReference($fabricante, $cableFromPim->nombre, $cableFromPim->seccion_conductora)
        ]);

        $diameter = StringConverter::toFloat($cableFromPim->diametro);
        $weight = StringConverter::toFloat($cableFromPim->peso) / 1000;

        if ($cable === null) {
            $cable = new Cable(
                manufacturer: $fabricante,
                name: $cableFromPim->nombre,
                brand: $cableFromPim->marca,
                conductingSection: $cableFromPim->seccion_conductora,
                diameter: $diameter,
                weight: $weight,
                userId: null,
                updatedFromPimAt: $updatedFromPimAt,
                notes: $cableFromPim->notas
            );
            $this->cableRepository->add($cable);
        } else {
            $cable->update([
                'manufacturer' => $fabricante,
                'brand' => $cableFromPim->marca,
                'diameter' => $diameter,
                'weight' => $weight,
                'notes' => $cableFromPim->notas,
                'updatedFromPimAt' => $updatedFromPimAt
            ]);
        }

        return $cable;
    }
}
