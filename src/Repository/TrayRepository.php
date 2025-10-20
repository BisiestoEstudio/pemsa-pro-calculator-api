<?php

namespace App\Repository;

use App\Entity\Finish;
use App\Entity\Flange;
use App\Entity\Tray;
use App\Enum\CablesPlacement;
use App\Enum\Physics;
use App\Model\Project\SectionParameters;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Tray>
 *
 * @method Tray|null find($id, $lockMode = null, $lockVersion = null)
 * @method Tray|null findOneBy(array $criteria, array $orderBy = null)
 * @method Tray[]    findAll()
 * @method Tray[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class TrayRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Tray::class);
    }

    public function add(Tray $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function save(Tray $entity): void
    {
        $this->getEntityManager()->persist($entity);
        $this->getEntityManager()->flush();
    }

    public function remove(Tray $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * @return Tray[]
     */
    public function findByCriteria(
        int $traySystemId,
        ?int $finishId,
        CablesPlacement $cablesPlacement,
        SectionParameters $sectionParameters,
        int $flangeIncrement,
        int $widthIncrement,
        float $distance
    ): array {
        $queryBuilder = $this->createQueryBuilder('p')->join(Flange::class, 'flange', 'WITH', 'flange.id = p.flangeId');
            
        if ($finishId !== null) {
            $queryBuilder->join(Finish::class, 'finish', 'WITH', 'finish.id = p.finishId');
            $queryBuilder->andWhere('p.finishId = :finishId')->setParameter('finishId', $finishId);
        }

        $queryBuilder->andWhere('p.systemId = :traySystemId')
            ->setParameter('traySystemId', $traySystemId);



        if ($cablesPlacement === CablesPlacement::WithLayer) {
            $queryBuilder->andWhere('p.usefulSection >= :totalSection')
                ->setParameter('totalSection', $sectionParameters->totalSection);
            $queryBuilder->andWhere('flange.name > ((CEIL((:unitsOfCableWithMaxDiameter * :maxDiameter) / ((p.width - :widthIncrement ))) * :maxDiameter) + :flangeIncrement)')
                ->setParameter('unitsOfCableWithMaxDiameter', $sectionParameters->unitsOfCableWithMaxDiameter)
                ->setParameter('maxDiameter', $sectionParameters->maxDiameter)
                ->setParameter('widthIncrement', $widthIncrement)
                ->setParameter('flangeIncrement', $flangeIncrement);
            $queryBuilder->andWhere('flange.name > ((CEIL((:totalDiameter) / (p.width - :widthIncrement)) * :averageDiameter) + :flangeIncrement)')
                ->setParameter('totalDiameter', $sectionParameters->totalDiameter)
                ->setParameter('averageDiameter', $sectionParameters->averageDiameter);
        } else if ($cablesPlacement === CablesPlacement::WithoutSeparation) {
            $queryBuilder->andWhere('(p.width + 0) >= :usefulSectionWithoutSeparation')
                ->setParameter('usefulSectionWithoutSeparation', $sectionParameters->totalDiameter + $widthIncrement);
            $queryBuilder->andWhere('(flange.name + 0) > :heightWithoutSeparation')
                ->setParameter('heightWithoutSeparation', $sectionParameters->maxDiameter + $flangeIncrement);
        } else if ($cablesPlacement === CablesPlacement::WithSeparation) {
            $queryBuilder->andWhere('(p.width + 0) >= :usefulSectionWithoutSeparation')
                ->setParameter('usefulSectionWithoutSeparation', 2 * $sectionParameters->totalDiameter + $widthIncrement);
            $queryBuilder->andWhere('(flange.name + 0) > :heightWithoutSeparation')
                ->setParameter('heightWithoutSeparation', $sectionParameters->maxDiameter + $flangeIncrement);
        }

        if ($distance === 1.0) {
            $queryBuilder->andWhere(':weight <= p.load1m');
        } else if ($distance === 1.5) {
            $queryBuilder->andWhere(':weight <= p.load15m');
        } else if ($distance === 2.0) {
            $queryBuilder->andWhere(':weight <= p.load2m');
        } else if ($distance > 1 &&  $distance  < 1.5) {
            $queryBuilder->andWhere(':weight <= ((((p.load1m - p.load15m)/(1500 - 1000)) * (1500 - (:distance * 1000))) + p.load15m)');
            $queryBuilder->setParameter('distance', $distance);
        } else {
            $queryBuilder->andWhere(':weight <= ((((p.load15m - p.load2m)/(2000 - 1500)) * (2000 - (:distance * 1000))) + p.load2m)');
            $queryBuilder->setParameter('distance', $distance);
        }
        $queryBuilder->setParameter('weight', $sectionParameters->totalWeight);

        return $queryBuilder
            ->orderBy('p.clientReference', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
