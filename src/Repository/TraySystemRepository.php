<?php

namespace App\Repository;

use App\Entity\TraySystem;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<TraySystem>
 *
 * @method TraySystem|null find($id, $lockMode = null, $lockVersion = null)
 * @method TraySystem|null findOneBy(array $criteria, array $orderBy = null)
 * @method TraySystem[]    findAll()
 * @method TraySystem[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class TraySystemRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, TraySystem::class);
    }

    public function save(TraySystem $entity): void
    {
        $this->getEntityManager()->persist($entity);
        $this->getEntityManager()->flush();
    }

    public function add(TraySystem $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(TraySystem $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
}
