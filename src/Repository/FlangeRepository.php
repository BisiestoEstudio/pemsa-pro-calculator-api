<?php

namespace App\Repository;

use App\Entity\Flange;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Flange>
 *
 * @method Flange|null find($id, $lockMode = null, $lockVersion = null)
 * @method Flange|null findOneBy(array $criteria, array $orderBy = null)
 * @method Flange[]    findAll()
 * @method Flange[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class FlangeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Flange::class);
    }

    public function save(Flange $entity): void
    {
        $this->getEntityManager()->persist($entity);
        $this->getEntityManager()->flush();
    }

    public function add(Flange $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Flange $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
}
