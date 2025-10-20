<?php

namespace App\Service\Catalog;

use App\Entity\Catalog;
use App\Enum\Locale;
use App\Model\Catalog\CatalogView;
use App\Repository\CatalogRepository;

class GetCatalogsViews
{

    public function __construct(private CatalogRepository $cableRepository)
    {
    }

    /**
     * @param (string|int)[] $ids
     * @return CatalogView[]
     */
    public function __invoke(array $ids, Locale $locale): array
    {
        return array_map(
            fn (Catalog $catalog) => new CatalogView(
                $catalog->getId(),
                $catalog->getReference(),
                $catalog->getName()->getTranslation($locale),
                $catalog->getLink()->getTranslation($locale)
            ),
            $this->cableRepository->findByIds($ids)
        );
    }
}
