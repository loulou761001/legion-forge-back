<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\GameSystem;
use App\Entity\SpecialRule;
use App\Entity\Stat;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Serializer\SerializerInterface;

/**
 * @extends ServiceEntityRepository<GameSystem>
 */
class GameSystemRepository extends ServiceEntityRepository
{
    private StatRepository $statRepository;
    private SpecialRuleRepository $specialRuleRepository;
    private TagRepository $tagRepository;
    private MediaObjectsRepository $mediaObjectsRepository;
    private UserRepository $userRepository;
    private SerializerInterface $serializer;

    public function __construct(
        ManagerRegistry $registry,
        StatRepository $statRepository,
        SpecialRuleRepository $specialRuleRepository,
        TagRepository $tagRepository,
        MediaObjectsRepository $mediaObjectsRepository,
        UserRepository $userRepository,
        SerializerInterface $serializer
    ) {
        parent::__construct($registry, GameSystem::class);
        $this->statRepository = $statRepository;
        $this->specialRuleRepository = $specialRuleRepository;
        $this->tagRepository = $tagRepository;
        $this->mediaObjectsRepository = $mediaObjectsRepository;
        $this->userRepository = $userRepository;
        $this->serializer = $serializer;
    }

    public function createGame($data, $user, $file = null): GameSystem
    {
        $newGame = new GameSystem();
        $newGame->setName($data['name']);
        $newGame->setDescription($data['description']);
        $newGame->setCreatedBy($user);
        if (isset($data['shortDescription'])) {
            $newGame->setShortDescription($data['shortDescription']);
        }
        $rulesFile = $file;
        if ($rulesFile !== null) {
            $newFile = $this->mediaObjectsRepository->uploadFile($rulesFile, 'rules', $newGame->getName());
            $newGame->setRulesPdf($newFile);
        }
        foreach ($data['tags'] as $tagId) {
            $tag = $this->tagRepository->find($tagId);
            $newGame->addTag($tag);
        }
        foreach ($data['specialRules'] as $specialRule) {
            $newRule = new SpecialRule();
            $newRule->setCreatedBy($user);
            $newRule->setName($specialRule['name']);
            $newRule->setDescription($specialRule['description']);
            $newRule->setType($specialRule['type']);
            $newRule->setGame($newGame);
            $this->specialRuleRepository->save($newRule, true);
            $newGame->addSpecialRule($newRule);
        }
        foreach ($data['stats'] as $stat) {
            $newStat = new Stat();
            $newStat->setCreatedBy($user);
            $newStat->setName($stat['name']);
            $newStat->setShortName($stat['shortName']);
            $newStat->setType($stat['type']);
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

    public function findGamesWithTags(array $tags, int $page)
    {
        $qb = $this->createQueryBuilder('g')->setFirstResult(($page - 1) * 10)->setMaxResults(10);
        if (count($tags) > 0) {
            $qb->innerJoin('g.tags', 't')
                ->groupBy('g.id')
                ->andWhere('t.id IN (:tags)')
                ->having('COUNT(t.id) = :tagCount')
                ->setParameter('tags', $tags)
                ->setParameter('tagCount', count($tags));
        }
        $paginator = new Paginator($qb, true);
        return ['results' => $qb->orderBy('a.id', 'DESC')->getQuery()->getResult(), 'totalCount' => $paginator->count()];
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
        return $qb->orderBy('a.name', 'ASC')->getQuery()->getResult();
    }

    public function getTagsAndAuthor($gameJson)
    {
        $createdByHydrated = $this->userRepository->find($this->getIdNumberFromString($gameJson->createdBy));
        $gameJson->createdBy = json_decode($this->serializer->serialize($createdByHydrated, 'json', ['groups' => 'user_public']));
        foreach ($gameJson->tags as $index => $tag) {
            $tagObj = $this->tagRepository->find($this->getIdNumberFromString($tag));
            $gameJson->tags[$index] = json_decode($this->serializer->serialize($tagObj, 'json', ['groups' => 'base_info']));
        }
        return $gameJson;
    }

    protected function getIdNumberFromString($idString): int
    {
        $idExploded = explode('/', $idString);
        return intval(end($idExploded));
    }
}
