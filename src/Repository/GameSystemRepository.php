<?php

namespace App\Repository;

use App\Entity\GameSystem;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<GameSystem>
 */
class GameSystemRepository extends ServiceEntityRepository
{
  public function __construct(ManagerRegistry $registry)
  {
    parent::__construct($registry, GameSystem::class);
  }

  public function save(GameSystem $entity, bool $flush = false): void
  {
    $this->getEntityManager()->persist($entity);

    if ($flush) {
      $this->getEntityManager()->flush();
    }
  }

  public function searchGame(string $searchValue)
  {
    $qb = $this->createQueryBuilder('g');
    $qb->where($qb->expr()->like('g.name', ':searchValue'))->setParameter('searchValue', '%' . $searchValue . '%');

    return $qb->getQuery()->getResult();
  }
}
