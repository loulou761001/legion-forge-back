<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\UnitWeapon;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<UnitWeapon>
 */
class UnitWeaponRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, UnitWeapon::class);
    }

    public function save(UnitWeapon $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

  //    /**
  //     * @return UnitWeapon[] Returns an array of UnitWeapon objects
  //     */
  //    public function findByExampleField($value): array
  //    {
  //        return $this->createQueryBuilder('u')
  //            ->andWhere('u.exampleField = :val')
  //            ->setParameter('val', $value)
  //            ->orderBy('u.id', 'ASC')
  //            ->setMaxResults(10)
  //            ->getQuery()
  //            ->getResult()
  //        ;
  //    }

  //    public function findOneBySomeField($value): ?UnitWeapon
  //    {
  //        return $this->createQueryBuilder('u')
  //            ->andWhere('u.exampleField = :val')
  //            ->setParameter('val', $value)
  //            ->getQuery()
  //            ->getOneOrNullResult()
  //        ;
  //    }
}
