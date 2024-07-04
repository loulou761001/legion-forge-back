<?php

namespace App\Repository;

use App\Entity\GameSystem;
use App\Entity\SpecialRule;
use App\Entity\Stat;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<GameSystem>
 */
class GameSystemRepository extends ServiceEntityRepository
{
  private StatRepository $statRepository;
  private SpecialRuleRepository $specialRuleRepository;
  private TagRepository $tagRepository;
  private MediaObjectsRepository $mediaObjectsRepository;

  public function __construct(
    ManagerRegistry        $registry,
    StatRepository         $statRepository,
    SpecialRuleRepository  $specialRuleRepository,
    TagRepository          $tagRepository,
    MediaObjectsRepository $mediaObjectsRepository
  )
  {
    parent::__construct($registry, GameSystem::class);
    $this->statRepository = $statRepository;
    $this->specialRuleRepository = $specialRuleRepository;
    $this->tagRepository = $tagRepository;
    $this->mediaObjectsRepository = $mediaObjectsRepository;
  }

  public function createGame($data, $user, $file = null): GameSystem
  {
    $newGame = new GameSystem();
    $newGame->setName($data["name"]);
    $newGame->setDescription($data["description"]);
    $newGame->setCreatedBy($user);
    if (isset($data["shortDescription"])) {
      $newGame->setShortDescription($data["shortDescription"]);
    }
    $rulesFile = $file;
    if ($rulesFile !== null) {
      $newFile = $this->mediaObjectsRepository->uploadFile($rulesFile, "rules", $newGame->getName());
      $newGame->setRulesPdf($newFile);
    }
    foreach ($data["tags"] as $tagId) {
      $tag = $this->tagRepository->find($tagId);
      $newGame->addTag($tag);
    }
    foreach ($data["specialRules"] as $specialRule) {
      $newRule = new SpecialRule();
      $newRule->setCreatedBy($user);
      $newRule->setName($specialRule["name"]);
      $newRule->setDescription($specialRule["description"]);
      $newRule->setType($specialRule["type"]);
      $newRule->setGame($newGame);
      $this->specialRuleRepository->save($newRule, true);
      $newGame->addSpecialRule($newRule);
    }
    foreach ($data["stats"] as $stat) {
      $newStat = new Stat();
      $newStat->setCreatedBy($user);
      $newStat->setName($stat["name"]);
      $newStat->setShortName($stat["shortName"]);
      $newStat->setType($stat["type"]);
      $newStat->setGame($newGame);
      $this->statRepository->save($newStat, true);
      $newGame->addStat($newStat);
    }
    $this->save($newGame, true);
    return $newGame;
  }

  public function save(GameSystem $entity, bool $flush = false): void
  {
    $this->getEntityManager()->persist($entity);

    if ($flush) {
      $this->getEntityManager()->flush();
    }
  }

  public function checkIfGameNameExists(string $name): bool
  {
    $game = $this->createQueryBuilder('g')
      ->where('upper(g.name) = upper(:name)')
      ->setParameter('name', $name)
      ->getQuery()
      ->execute();
    return isset($game[0]);
  }

  public function searchGame(string $searchValue)
  {
    $qb = $this->createQueryBuilder('g');
    $qb->where($qb->expr()->like('g.name', ':searchValue'))->setParameter('searchValue', '%' . $searchValue . '%');

    return $qb->getQuery()->getResult();
  }
}
