<?php

namespace App\Repository;

use App\Entity\AppInfo;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<AppInfo>
 *
 * @method AppInfo|null find($id, $lockMode = null, $lockVersion = null)
 * @method AppInfo|null findOneBy(array $criteria, array $orderBy = null)
 * @method AppInfo[]    findAll()
 * @method AppInfo[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class AppInfoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, AppInfo::class);
    }

    public function add(AppInfo $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function delete(AppInfo $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
}
