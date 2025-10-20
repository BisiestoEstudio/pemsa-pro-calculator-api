<?php

namespace App\Repository;

use App\Entity\SectionCable;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Project>
 *
 * @method SectionCable|null find($id, $lockMode = null, $lockVersion = null)
 * @method SectionCable|null findOneBy(array $criteria, array $orderBy = null)
 * @method SectionCable[]    findAll()
 * @method SectionCable[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 * @extends \Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository<SectionCable>
 */
class SectionCableRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SectionCable::class);
    }

    public function add(SectionCable $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function delete(SectionCable $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * @param int[] $cablesIds
     */
    public function markWithDeprecatedInfo(array $cablesIds): void
    {
        $queryBuilder = $this->createQueryBuilder('sc')
            ->update()
            ->where('sc.cableId IN (:cablesIds)')
            ->set('sc.hasDeprecatedInfo', true)
            ->setParameter('cablesIds', $cablesIds);
        $query = $queryBuilder->getQuery();
        $query->getResult();
    }
}
