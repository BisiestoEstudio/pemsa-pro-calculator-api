<?php

namespace App\Service\Tray;

use App\Enum\Locale;
use App\Model\Project\SectionParameters;
use App\Model\Project\TrayView;
use App\Service\Catalog\GetCatalogsViews;
use App\Service\Flange\FindFlange;

class GetTrayView
{
    public function __construct(
        private FindTray $findTray,
        private FindFlange $findFlange,
        private GetCatalogsViews $getCatalogsViews
    ) {
    }

    public function __invoke(int $trayId, Locale $locale, float $distance, ?SectionParameters $sectionParameters = null): TrayView
    {
        $tray = ($this->findTray)($trayId);

        $url = $tray->getUrl()->getTranslation($locale);
        $bc3 = $tray->getBc3();
        $rvt = $tray->getRvt();
        $acae = $tray->getAcae();
        $xls = $tray->getXls();


        return new TrayView(
            $tray->getSafeId(),
            $tray->getName()->getTranslation($locale) ?? '',
            $tray->getDescription()->getTranslation($locale),
            $tray->getImage(),
            $tray->getFinishId(),
            ($this->findFlange)($tray->getFlangeId()),
            $tray->getWidth(),
            $tray->getClientReference(),
            $tray->getWeight(),
            $tray->getUsefulSection(),
            $tray->getSystemId(),
            $url === '' ? null : $url,
            ($this->getCatalogsViews)($tray->getVideosIds(), $locale),
            ($this->getCatalogsViews)($tray->getCatalogIds(), $locale),
            $tray->getMaxLoadForDistance($distance),
            $sectionParameters?->totalSection,
            $sectionParameters?->totalWeight,
            $bc3 === '' ? null : $bc3,
            $rvt === '' ? null : $rvt,
            $acae === '' ? null : $acae,
            $xls === '' ? null : $xls
        );
    }
}
