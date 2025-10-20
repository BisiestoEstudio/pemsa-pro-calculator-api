<?php

namespace App\Service\Import;

use App\Model\Cable\CableFromPim;
use App\Model\Catalog\CatalogFromPim;
use App\Model\Project\FinishFromPim;
use App\Model\Project\TrayFromPim;
use App\Model\Project\TraySystemFromPim;
use App\Model\Shared\ImportFromSalesLayerException;
use App\Repository\AppInfoRepository;
use App\Repository\TraySystemRepository;
use App\Service\AppInfo\GetAppInfo;
use App\Service\Cable\CreateOrUpdateCableFromPim;
use App\Service\Catalog\CreateOrUpdateCatalogFromPim;
use App\Service\Import\SalesLayer\SalesLayerClient;
use App\Service\Tray\{CreateOrUpdateFinishFromPim, CreateOrUpdateTrayFromPim, CreateOrUpdateTraySystemFromPim};
use CuyZ\Valinor\Mapper\Source\Source;
use CuyZ\Valinor\MapperBuilder;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Query\ResultSetMapping;
use DomainException;
use Exception;
use Psr\Log\LoggerInterface;
use Throwable;

class ImportFromPim
{

    public function __construct(
        private AppInfoRepository $appInfoRepository,
        private CreateOrUpdateCableFromPim $createOrUpdateCableFromPim,
        private CreateOrUpdateTrayFromPim $createOrUpdateTrayFromPim,
        private CreateOrUpdateCatalogFromPim $createOrUpdateCatalogFromPim,
        private CreateOrUpdateFinishFromPim $createOrUpdateFinishFromPim,
        private CreateOrUpdateTraySystemFromPim $createOrUpdateTraySystemFromPim,
        private EntityManagerInterface $em,
        private GetAppInfo $getAppInfo,
        private LoggerInterface $logger,
        private SalesLayerClient $salesLayerClient,
        private TraySystemRepository $traySystemRepository
    ) {
    }

    public function __invoke(bool $ignoreMappingErrors = false): void
    {
        $updatedFromPimAt = (new DateTimeImmutable())->getTimestamp();
        $appInfo = ($this->getAppInfo)();
        if ($appInfo->isUpdating()) {
            return;
        } else {
            $appInfo->setIsUpdating(true);
            $this->appInfoRepository->add($appInfo, true);
        }
        $previousUpdatedFromPimAt = $appInfo->getUpdatedFromPimAt();

        $pimData = $this->salesLayerClient->get();
        file_put_contents('array.tmp', json_encode($pimData));
        // return;
        $pimData = json_decode(file_get_contents('array.tmp'), true);
        $updatedCablesIds = [];

        try {
            foreach ($pimData['catalogos_por_url_pemsapro']['modified'] as $json) {
                try {
                    $catalogFromPim = $this->mapJsonToCatalogFromPim($json);
                    ($this->createOrUpdateCatalogFromPim)($catalogFromPim, $updatedFromPimAt);
                } catch (Throwable $exception) {
                    if (!$ignoreMappingErrors) {
                        throw new ImportFromSalesLayerException($exception->getMessage(), $exception, $json);
                    }
                }
            }
            foreach ($pimData['sistema_de_proteccion']['modified'] as $json) {
                try {
                    $finishFromPim = $this->mapJsonToFinishFromPim($json['data']);
                    ($this->createOrUpdateFinishFromPim)($finishFromPim, $updatedFromPimAt);
                } catch (Throwable $exception) {
                    if (!$ignoreMappingErrors) {
                        throw new ImportFromSalesLayerException($exception->getMessage(), $exception, $json);
                    }
                }
            }
            foreach ($pimData['bandejas_multidioma_pemsapro']['modified'] as $json) {
                try {
                    $traySystemFromPim = $this->mapJsonToTraySystemFromPim($json['data']);
                    ($this->createOrUpdateTraySystemFromPim)($traySystemFromPim, $updatedFromPimAt);
                } catch (Throwable $exception) {
                    if (!$ignoreMappingErrors) {
                        throw new ImportFromSalesLayerException($exception->getMessage(), $exception, $json);
                    }
                }
            }
            $this->em->flush();
            foreach ($pimData['products']['modified'] as $json) {
                try {
                    $trayFromPim = $this->mapJsonToTrayFromPim($json['data']);
                    ($this->createOrUpdateTrayFromPim)($trayFromPim, $updatedFromPimAt);
                } catch (Throwable $exception) {
                    if (!$ignoreMappingErrors) {
                        throw new ImportFromSalesLayerException($exception->getMessage(), $exception, $json);
                    }
                }
            }
            foreach ($pimData['bbdd_cables_pemsapro']['modified'] as $json) {
                try {
                    $cableFromPim = $this->mapJsonToCableFromPim($json['data']);
                    $cable = ($this->createOrUpdateCableFromPim)($cableFromPim, $updatedFromPimAt);
                    if ($cable->hasBeenUpdated()) {
                        $updatedCablesIds[] = $cable->getSafeId();
                    }
                } catch (Throwable $exception) {
                    if (!$ignoreMappingErrors) {
                        throw new ImportFromSalesLayerException($exception->getMessage(), $exception, $json);
                    }
                }
            }
        } catch (Exception $exception) {
            $appInfo->setIsUpdating(false);
            $this->em->flush();
            throw $exception;
        }
        $appInfo->finishUpdate($updatedFromPimAt);
        $this->em->flush();

        $this->deleteDeprecatedElements($previousUpdatedFromPimAt, $updatedCablesIds);
    }

    private function mapJsonToTrayFromPim(array $json): TrayFromPim
    {
        try {
            /** @var TrayFromPim */
            $trayFromPim = (new MapperBuilder())
                ->mapper()
                ->map(
                    TrayFromPim::class,
                    Source::array($json)
                );
            return $trayFromPim;
        } catch (Throwable $error) {
            $this->logger->error('Error mapping: ' . json_encode($json));
            throw $error;
        }
    }

    private function mapJsonToFinishFromPim(array $json): FinishFromPim
    {
        try {
            /** @var FinishFromPim */
            $finishFromPim = (new MapperBuilder())
                ->enableFlexibleCasting()
                ->mapper()
                ->map(
                    FinishFromPim::class,
                    Source::array($json)
                );
            return $finishFromPim;
        } catch (Throwable $error) {
            $this->logger->error('Error mapping: ' . json_encode($json));
            throw $error;
        }
    }

    private function mapJsonToTraySystemFromPim(array $json): TraySystemFromPim
    {
        try {
            /** @var TraySystemFromPim */
            $traySystemFromPim = (new MapperBuilder())
                ->enableFlexibleCasting()
                ->mapper()
                ->map(
                    TraySystemFromPim::class,
                    Source::array($json)
                );
            return $traySystemFromPim;
        } catch (Throwable $error) {
            $this->logger->error('Error mapping: ' . json_encode($json));
            throw $error;
        }
    }

    private function mapJsonToCableFromPim(array $json): CableFromPim
    {
        try {
            /** @var CableFromPim */
            $cableFromPim = (new MapperBuilder())
                ->enableFlexibleCasting()
                ->mapper()
                ->map(
                    CableFromPim::class,
                    Source::array($json)
                );
            return $cableFromPim;
        } catch (Throwable $error) {
            $this->logger->error('Error mapping: ' . json_encode($json));
            throw $error;
        }
    }

    private function mapJsonToCatalogFromPim(array $json): CatalogFromPim
    {
        return new CatalogFromPim(
            id: $json["ID"],
            referencia: $json['data']['referencia'],
            nombre_en: $json['data']['nombre_en'],
            nombre_es: $json['data']['nombre_es'],
            nombre_fr: $json['data']['nombre_fr'],
            nombre_pt: $json['data']['nombre_pt'],
            enlace_en: $json['data']['enlace_en'],
            enlace_es: $json['data']['enlace_es'],
            enlace_fr: $json['data']['enlace_fr'],
            enlace_pt: $json['data']['enlace_pt']
        );
    }

    /**
     * @param integer[] $updatedCablesIds
     */
    private function deleteDeprecatedElements(int $previousUpdatedFromPimAt, array $updatedCablesIds): void
    {
        $rsm = new ResultSetMapping();

        /***********
         * 
         * Trays
         * 
         **********/

        // Mark projects with trays that are going to be deleted as deprecated
        $query = $this->em->createNativeQuery(
            'UPDATE project p INNER JOIN section s ON s.project_id = p.id INNER JOIN tray t ON s.tray_id = t.id SET has_deprecated_info = ? WHERE t.updated_from_pim_at = ?',
            $rsm
        );
        $query->setParameter(1, true);
        $query->setParameter(2, $previousUpdatedFromPimAt);
        $query->getResult();

        // Remove tray info from section
        $query = $this->em->createNativeQuery(
            'UPDATE section s INNER JOIN tray t ON s.tray_id = t.id SET tray_id = null, load_in_span = null, load_by_support = null, max_height = null WHERE t.updated_from_pim_at = ?',
            $rsm
        );
        $query->setParameter(1, $previousUpdatedFromPimAt);
        $query->getResult();

        // Delete trays
        $query = $this->em->createNativeQuery(
            'DELETE FROM tray WHERE tray.updated_from_pim_at = ? OR tray.updated_from_pim_at = 0',
            $rsm
        );
        $query->setParameter(1, $previousUpdatedFromPimAt);
        $query->getResult();

        /***********
         * 
         * Finishes
         * 
         **********/

        // Mark projects with finishes that are going to be deleted as deprecated
        $query = $this->em->createNativeQuery(
            'UPDATE project p INNER JOIN section s ON s.project_id = p.id INNER JOIN finish f ON s.finish_id = f.id SET has_deprecated_info = ? WHERE f.updated_from_pim_at = ?',
            $rsm
        );
        $query->setParameter(1, true);
        $query->setParameter(2, $previousUpdatedFromPimAt);
        $query->getResult();

        // Remove tray info from section with finish that is going to be deleted
        $query = $this->em->createNativeQuery(
            'UPDATE section s INNER JOIN finish f ON s.finish_id = f.id SET s.finish_id = null, tray_id = null, load_in_span = null, load_by_support = null, max_height = null WHERE f.updated_from_pim_at = ?',
            $rsm
        );
        $query->setParameter(1, $previousUpdatedFromPimAt);
        $query->getResult();

        // Delete trays with finish that is going to be deleted
        $query = $this->em->createNativeQuery(
            'DELETE t.* FROM tray t INNER JOIN finish f ON t.finish_id = f.id WHERE f.updated_from_pim_at = ?',
            $rsm
        );
        $query->setParameter(1, $previousUpdatedFromPimAt);
        $query->getResult();

        // Delete finishes
        $query = $this->em->createNativeQuery(
            'DELETE FROM finish WHERE updated_from_pim_at = ?',
            $rsm
        );
        $query->setParameter(1, $previousUpdatedFromPimAt);
        $query->getResult();


        /***********
         * 
         * Tray systems
         * 
         **********/

        // Reassign tray systems 
        $query = $this->em->createNativeQuery('UPDATE section s INNER JOIN tray t ON s.tray_id = t.id SET s.tray_system_id = t.system_id', $rsm);
        $query->getResult();

        // Mark projects with tray system that is going to be deleted as deprecated
        $query = $this->em->createNativeQuery(
            'UPDATE project p INNER JOIN section s ON s.project_id = p.id INNER JOIN tray_system ts ON s.tray_system_id = ts.id SET has_deprecated_info = ? WHERE ts.updated_from_pim_at = ?',
            $rsm
        );
        $query->setParameter(1, true);
        $query->setParameter(2, $previousUpdatedFromPimAt);
        $query->getResult();

        $traySystem = $this->traySystemRepository->findOneBy(['reference' => 'Rejiband. Bandejas de Rejilla']);
        if ($traySystem === null) {
            throw new DomainException('Cannot find "Rejiband"');
        }
        // Remove tray info from section with tray system that is going to be deleted
        $query = $this->em->createNativeQuery(
            'UPDATE section s INNER JOIN tray_system ts ON s.tray_system_id = ts.id SET s.tray_system_id = ?, tray_id = null, load_in_span = null, load_by_support = null, max_height = null WHERE ts.updated_from_pim_at = ?',
            $rsm
        );
        $query->setParameter(1, $traySystem->getId());
        $query->setParameter(2, $previousUpdatedFromPimAt);
        $query->getResult();

        // Delete trays with system that is going to be deleted
        $query = $this->em->createNativeQuery(
            'DELETE t.* FROM tray t INNER JOIN tray_system ts ON t.system_id = ts.id WHERE ts.updated_from_pim_at = ?',
            $rsm
        );
        $query->setParameter(1, $previousUpdatedFromPimAt);
        $query->getResult();

        // Delete tray systems
        $query = $this->em->createNativeQuery(
            'DELETE FROM tray_system WHERE updated_from_pim_at = ?',
            $rsm
        );
        $query->setParameter(1, $previousUpdatedFromPimAt);
        $query->getResult();

        /***********
         * 
         * Flanges
         * 
         **********/

        // Mark projects with flange that is going to be deleted as deprecated
        $query = $this->em->createNativeQuery(
            'UPDATE project p INNER JOIN section s ON s.project_id = p.id INNER JOIN tray t ON s.tray_id = t.id INNER JOIN flange f ON f.id = t.flange_id SET has_deprecated_info = ? WHERE f.updated_from_pim_at = ?',
            $rsm
        );
        $query->setParameter(1, true);
        $query->setParameter(2, $previousUpdatedFromPimAt);
        $query->getResult();

        // Remove tray info from section with flange that is going to be deleted
        $query = $this->em->createNativeQuery(
            'UPDATE section s INNER JOIN tray t ON s.tray_id = t.id INNER JOIN flange f ON t.flange_id = f.id SET tray_id = null, load_in_span = null, load_by_support = null, max_height = null WHERE f.updated_from_pim_at = ?',
            $rsm
        );
        $query->setParameter(1, $previousUpdatedFromPimAt);
        $query->getResult();

        // Delete trays with system that is going to be deleted
        $query = $this->em->createNativeQuery(
            'DELETE t.* FROM tray t INNER JOIN flange f ON t.flange_id = f.id WHERE f.updated_from_pim_at = ?',
            $rsm
        );
        $query->setParameter(1, $previousUpdatedFromPimAt);
        $query->getResult();

        // Delete tray systems
        $query = $this->em->createNativeQuery(
            'DELETE FROM flange WHERE updated_from_pim_at = ?',
            $rsm
        );
        $query->setParameter(1, $previousUpdatedFromPimAt);
        $query->getResult();

        /***********
         * 
         * Cables
         * 
         **********/

        // Mark projects with cable that is going to be deleted as deprecated
        $query = $this->em->createNativeQuery(
            'UPDATE project p INNER JOIN section s ON s.project_id = p.id INNER JOIN section_cable sc ON s.id = sc.section_id INNER JOIN cable c ON sc.cable_id = c.id SET p.has_deprecated_info = ? WHERE c.updated_from_pim_at = ? OR c.id IN (?)',
            $rsm
        );
        $query->setParameter(1, true);
        $query->setParameter(2, $previousUpdatedFromPimAt);
        $query->setParameter(3, $updatedCablesIds);
        $query->getResult();

        // Remove tray info from section with cables that are going to be deleted
        $query = $this->em->createNativeQuery(
            'UPDATE section s INNER JOIN section_cable sc ON s.id = sc.section_id INNER JOIN cable c ON sc.cable_id = c.id SET tray_id = null, load_in_span = null, load_by_support = null, max_height = null WHERE c.updated_from_pim_at = ?',
            $rsm
        );;
        $query->setParameter(1, $previousUpdatedFromPimAt);
        $query->getResult();

        // Delete cables of section that are going to be deleted
        $query = $this->em->createNativeQuery(
            'DELETE sc.* FROM section_cable sc INNER JOIN cable c ON sc.cable_id = c.id WHERE c.updated_from_pim_at = ?',
            $rsm
        );
        $query->setParameter(1, $previousUpdatedFromPimAt);
        $query->getResult();

        // Delete cables
        $query = $this->em->createNativeQuery(
            'DELETE FROM cable WHERE updated_from_pim_at = ?',
            $rsm
        );
        $query->setParameter(1, $previousUpdatedFromPimAt);
        $query->getResult();

        // Mark cables of section as depecrated if the info has changed
        $query = $this->em->createNativeQuery(
            'UPDATE section_cable sc SET sc.has_deprecated_info = ? WHERE sc.cable_id IN (?)',
            $rsm
        );
        $query->setParameter(1, true);
        $query->setParameter(2, $updatedCablesIds);
        $query->getResult();

        // Delete catalogs
        $query = $this->em->createNativeQuery(
            'DELETE FROM catalog WHERE catalog.updated_from_pim_at = ?',
            $rsm
        );
        $query->setParameter(1, $previousUpdatedFromPimAt);
        $query->getResult();

        // Set tray_id = NULL in sections with deleted trays
        $query = $this->em->createNativeQuery(
            'UPDATE section s LEFT JOIN tray t ON s.tray_id = t.id SET s.tray_id = NULL WHERE s.tray_id IS NOT NULL AND t.id IS NULL',
            $rsm
        );
        $query->getResult();
    }
}
