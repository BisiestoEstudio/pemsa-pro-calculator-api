<?php

namespace App\Service\Tray;

use App\Entity\Finish;
use App\Entity\Flange;
use App\Entity\TranslatedField;
use App\Entity\Tray;
use App\Entity\TraySystem;
use App\Model\Project\TrayFromPim;
use App\Model\Shared\StringConverter;
use App\Repository\CatalogRepository;
use App\Repository\FinishRepository;
use App\Repository\FlangeRepository;
use App\Repository\TrayRepository;
use App\Repository\TraySystemRepository;
use Exception;

class CreateOrUpdateTrayFromPim
{

    public function __construct(
        private FlangeRepository $flangeRepository,
        private FinishRepository $finishRepository,
        private CatalogRepository $catalogRepository,
        private TraySystemRepository $traySystemRepository,
        private TrayRepository $trayRepository
    ) {
    }

    public function __invoke(TrayFromPim $trayFromPim, int $updatedFromPimAt): Tray
    {
        $finish = $this->processFinish($trayFromPim);
        $finishID = 0;
        if ($finish != null) {
            $finishID = $finish->getSafeId();
        }

        $flange = $this->processFlange($trayFromPim, $updatedFromPimAt);

        $traySystem = $this->processTraySystemRepository($trayFromPim);
        if ($traySystem === null) {
            throw new Exception(sprintf('Tray System <%s> not found', $trayFromPim->sistema_pemsapro[0] ?? ''));
        }

        $tray = $this->trayRepository->findOneBy(['clientReference' => $trayFromPim->referencia]);

        $width = StringConverter::toInt($trayFromPim->ancho);
        if ($width === null) {
            throw new Exception('Cannot convert "ancho" to int');
        }

        $usefulSection = StringConverter::toFloat($trayFromPim->seccion_bandeja);
        if ($usefulSection === null) {
            throw new Exception('Cannot convert "seccion_bandeja" to float');
        }

        $load1m = StringConverter::toFloat($trayFromPim->carga_10m);
        $load2m = StringConverter::toFloat($trayFromPim->carga_20m);
        $load15m = StringConverter::toFloat($trayFromPim->carga_15m);

        [$videosFromPim, $catalogsFromPim] = $this->splitCatalogs($trayFromPim->catalogos_por_url_pemsapro);
        $name = TranslatedField::create(
            es: $trayFromPim->denominacion_es,
            en: $trayFromPim->denominacion_en,
            fr: $trayFromPim->denominacion_fr,
            pt: $trayFromPim->denominacion_pt
        );
        $description = TranslatedField::create(
            es: $trayFromPim->descripcion_nuevo_es,
            en: $trayFromPim->descripcion_nuevo_en,
            fr: $trayFromPim->descripcion_nuevo_fr,
            pt: $trayFromPim->descripcion_nuevo_pt
        );
        $url = TranslatedField::create(
            es: $trayFromPim->url_pagina_de_producto_es,
            en: $trayFromPim->url_pagina_de_producto_en,
            fr: $trayFromPim->url_pagina_de_producto_fr,
            pt: $trayFromPim->url_pagina_de_producto_pt
        );
        $weight = StringConverter::toFloat($trayFromPim->metro_peso_neto);

        $rvt = $trayFromPim->getNormalizedRvt();
        $acae = $trayFromPim->getNormalizedAcae();
        $bc3 = $trayFromPim->getNormalizedBc3();
        $xls = $trayFromPim->getNormalizedXls();

        if ($tray === null) {
            $tray = new Tray(
                finishId: $finishID,
                flangeId: $flange->getSafeId(),
                width: $width,
                clientReference: $trayFromPim->referencia,
                name: $name,
                description: $description,
                image: $trayFromPim->imagen_url,
                weight: $weight,
                usefulSection: $usefulSection,
                load1m: $load1m,
                load2m: $load2m,
                load15m: $load15m,
                systemId: $traySystem->getSafeId(),
                url: $url,
                videosIds: $videosFromPim,
                rvt: $rvt,
                acae: $acae,
                bc3: $bc3,
                xls: $xls,
                updatedFromPimAt: $updatedFromPimAt,
                catalogsIds: $catalogsFromPim
            );
            $this->trayRepository->add($tray);
        } else {
            $tray->update(
                finishId: $finishID,
                flangeId: $flange->getSafeId(),
                width: $width,
                name: $name,
                description: $description,
                image: $trayFromPim->imagen_url,
                weight: $weight,
                usefulSection: $usefulSection,
                load1m: $load1m,
                load2m: $load2m,
                load15m: $load15m,
                systemId: $traySystem->getSafeId(),
                url: $url,
                videosIds: $videosFromPim,
                rvt: $rvt,
                acae: $acae,
                bc3: $bc3,
                xls: $xls,
                updatedFromPimAt: $updatedFromPimAt,
                catalogsIds: $catalogsFromPim
            );
        }
        return $tray;
    }

    private function processFinish(TrayFromPim $trayFromPim): ?Finish
    {
        $finishReference = $trayFromPim->sistema[0] ?? '';
        return $this->finishRepository->findOneBy(['reference' => $finishReference]);
    }

    private function processFlange(TrayFromPim $trayFromPim, int $updatedFromPimAt): Flange
    {
        $flangeName = $trayFromPim->ala_alto;
        $flange = $this->flangeRepository->findOneBy(['name' => $flangeName]);
        if ($flange === null) {
            $flange = new Flange(StringConverter::toFloat($flangeName), $updatedFromPimAt);
        } else {
            $flange->setUpdatedFromPimAt($updatedFromPimAt);
        }
        $this->flangeRepository->save($flange);
        return $flange;
    }

    private function processTraySystemRepository(TrayFromPim $trayFromPim): ?TraySystem
    {
        $systemReference = $trayFromPim->sistema_pemsapro[0];
        return $this->traySystemRepository->findOneBy(['reference' => $systemReference]);
    }

    /**
     * @return array{0:array<int>,1:array<int>}
     */
    private function splitCatalogs(array $catalogsFromPim): array
    {
        $videos = [];
        $catalogs = [];
        foreach (array_keys($catalogsFromPim) as $catalogId) {
            $catalogEntity = $this->catalogRepository->find($catalogId);
            if ($catalogEntity->isVideo()) {
                $videos[] = $catalogEntity->getId();
            } else {
                $catalogs[] = $catalogEntity->getId();
            }
        }
        return [$videos, $catalogs];
    }
}
