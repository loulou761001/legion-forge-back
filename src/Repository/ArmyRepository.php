<?php

namespace App\Repository;

use App\Entity\Army;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Army>
 */
class ArmyRepository extends ServiceEntityRepository
{
  public function __construct(ManagerRegistry $registry)
  {
    parent::__construct($registry, Army::class);
  }

  public function findArmiesWithTags(array $tags, int $gameId = null)
  {
    $qb = $this->createQueryBuilder('a');
    if (count($tags) > 0) {
      $qb->innerJoin('a.tags', 't')
        ->groupBy('a.id')
        ->andWhere('t.id IN (:tags)')
        ->having('COUNT(t.id) = :tagCount')
        ->setParameter('tags', $tags)
        ->setParameter('tagCount', count($tags));
    };
    if ($gameId) {
      $qb->innerJoin('a.gameSystem', 'g')
        ->andWhere('g.id = (:gameId)')
        ->setParameter('gameId', $gameId);
    };


    return $qb->getQuery()->getResult();
  }
}
