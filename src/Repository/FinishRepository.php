<?php

namespace App\Repository;

use App\Entity\{Finish, Tray};
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Finish>
 *
 * @method Finish|null find($id, $lockMode = null, $lockVersion = null)
 * @method Finish|null findOneBy(array $criteria, array $orderBy = null)
 * @method Finish[]    findAll()
 * @method Finish[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class FinishRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Finish::class);
    }

    public function add(Finish $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function save(Finish $entity): void
    {
        $this->getEntityManager()->persist($entity);
        $this->getEntityManager()->flush();
    }

    public function remove(Finish $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * @return Finish[]
     */
    public function findByTraySystemId(int $traySystemId): array
    {
        return $this->createQueryBuilder('f')
            ->join(Tray::class, 't', 'WITH', 't.finishId = f.id')
            ->andWhere('t.systemId = :traySystemId')
            ->setParameter('traySystemId', $traySystemId)
            ->getQuery()
            ->getResult();
    }
}
