<?php

namespace App\Repository;

use App\Entity\Section;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Query\ResultSetMapping;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Uid\Uuid;

/**
 * @extends ServiceEntityRepository<Section>
 *
 * @method Section|null find($id, $lockMode = null, $lockVersion = null)
 * @method Section|null findOneBy(array $criteria, array $orderBy = null)
 * @method Section[]    findAll()
 * @method Section[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class SectionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Section::class);
    }

    public function add(Section $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function delete(Section $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }


    public function consolidateTraySystems(): void
    {
        $rsm = new ResultSetMapping();
        $query = $this->_em->createNativeQuery('UPDATE section s INNER JOIN tray t ON section.tray_id = tray.id SET s.tray_system_id = t.system_id', $rsm);
        $query->getResult();
    }

    /**
     * @param Uuid[] $sectionsIds
     * @param int[] $traysIds
     */
    public function removeTrayInfo(?array $sectionsIds = null, ?array $traysIds = null): void
    {
        $queryBuilder = $this->createQueryBuilder('s')
            ->update()
            ->set('s.trayId', null)
            ->set('s.loadInSpan', null)
            ->set('s.loadBySupport', null)
            ->set('s.maxHeight', null);
        if ($traysIds !== null) {
            $queryBuilder
                ->where('s.trayId IN :traysIds')
                ->setParameter(':traysIds', sprintf('(%s)', implode(',', $traysIds)));
        }
        if ($sectionsIds !== null) {
            $queryBuilder
                ->where('s.id IN (:sectionsIds)')
                ->setParameter('sectionsIds', $sectionsIds);
        }
        $query = $queryBuilder->getQuery();
        $query->getResult();
    }

    /**
     * @param int[] $finishesIds
     */
    public function removeFinishInfo(array $finishesIds): void
    {
        $queryBuilder = $this->createQueryBuilder('s')
            ->update()
            ->where('s.finishId IN (:finishesIds)')
            ->set('trayId', null)
            ->set('loadInSpan', null)
            ->set('loadBySupport', null)
            ->set('maxHeight', null)
            ->set('finishId', null)
            ->setParameter('finishesIds', $finishesIds);
        $query = $queryBuilder->getQuery();
        $query->getResult();
    }

    /**
     * @param int[] $traySystemsIds
     */
    public function removeTraySystemInfo(array $traySystemsIds): void
    {
        $queryBuilder = $this->createQueryBuilder('s')
            ->update()
            ->where('s.traySystemId IN (:traySystemsIds)')
            ->set('trayId', null)
            ->set('loadInSpan', null)
            ->set('loadBySupport', null)
            ->set('maxHeight', null)
            ->set('traySystemId', null)
            ->setParameter('traySystemsIds', $traySystemsIds);
        $query = $queryBuilder->getQuery();
        $query->getResult();
    }
}
