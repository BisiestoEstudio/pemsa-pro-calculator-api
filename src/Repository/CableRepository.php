<?php

namespace App\Repository;

use App\Entity\Cable;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Project>
 *
 * @method Cable|null find($id, $lockMode = null, $lockVersion = null)
 * @method Cable|null findOneBy(array $criteria, array $orderBy = null)
 * @method Cable[]    findAll()
 * @method Cable[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 * @extends \Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository<Cable>
 */
class CableRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Cable::class);
    }

    public function add(Cable $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function save(Cable $entity): void
    {
        $this->getEntityManager()->persist($entity);
        $this->getEntityManager()->flush();
    }

    public function remove(Cable $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * @return array{'manufacturer':string}[]
     */
    public function findManufacturers(int $userId): array
    {
        return $this->createQueryBuilder('c')
            ->select('DISTINCT(c.manufacturer) as manufacturer')
            ->andWhere('c.userId IS NULL OR c.userId = :userId')
            ->setParameter('userId', $userId)
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Cable[]
     */
    public function findByCriteria(int $userId, string $manufacturerId): array
    {
        $queryBuilder = $this->createQueryBuilder('c');
        if ($manufacturerId === Cable::USER_CABLES_MANUFACTURER) {
            $queryBuilder
                ->andWhere('c.userId = :userId')
                ->setParameter('userId', $userId);
        } else {
            $queryBuilder
                ->andWhere('c.userId IS NULL OR c.userId = :userId')
                ->andWhere('c.manufacturer = :manufacturerId')
                ->setParameter('userId', $userId)
                ->setParameter('manufacturerId', $manufacturerId);
        }
        return $queryBuilder
            ->getQuery()
            ->getResult();
    }
}
