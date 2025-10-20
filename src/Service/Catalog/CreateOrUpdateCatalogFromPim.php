<?php

namespace App\Service\Catalog;

use App\Entity\Catalog;
use App\Entity\TranslatedField;
use App\Model\Catalog\CatalogFromPim;
use App\Repository\CatalogRepository;

class CreateOrUpdateCatalogFromPim
{

    public function __construct(private CatalogRepository $cableRepository)
    {
    }

    public function __invoke(CatalogFromPim $catalogFromPim, int $updatedFromPimAt): Catalog
    {
        $catalog = $this->cableRepository->find($catalogFromPim->id);

        $name = TranslatedField::create(
            $catalogFromPim->nombre_es,
            $catalogFromPim->nombre_en,
            $catalogFromPim->nombre_fr,
            $catalogFromPim->nombre_pt
        );
        $link = TranslatedField::create(
            $catalogFromPim->enlace_es,
            $catalogFromPim->enlace_en,
            $catalogFromPim->enlace_fr,
            $catalogFromPim->enlace_pt
        );
        if ($catalog === null) {
            $catalog = new Catalog(
                id: $catalogFromPim->id,
                name: $name,
                reference: $catalogFromPim->referencia,
                link: $link,
                updatedFromPimAt: $updatedFromPimAt
            );
            $this->cableRepository->add($catalog);
        } else {
            $catalog->update(
                id: $catalogFromPim->id,
                name: $name,
                reference: $catalogFromPim->referencia,
                link: $link,
                updatedFromPimAt: $updatedFromPimAt
            );
        }

        return $catalog;
    }
}
