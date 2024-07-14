<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Army;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Serializer\SerializerInterface;

/**
 * @extends ServiceEntityRepository<Army>
 */
class ArmyRepository extends ServiceEntityRepository
{
    private $userRepository;
    private $tagRepository;
    private $serializer;

    public function __construct(ManagerRegistry $registry, UserRepository $userRepository, TagRepository $tagRepository, SerializerInterface $serializer)
    {
        parent::__construct($registry, Army::class);
        $this->userRepository = $userRepository;
        $this->tagRepository = $tagRepository;
        $this->serializer = $serializer;
    }

    public function findArmiesWithTags(array $tags, int $page, ?int $gameId = null)
    {
        $qb = $this->createQueryBuilder('a')->setFirstResult(($page - 1) * 10)->setMaxResults(10);
        if (count($tags) > 0) {
            $qb->innerJoin('a.tags', 't')
                ->groupBy('a.id')
                ->andWhere('t.id IN (:tags)')
                ->having('COUNT(t.id) = :tagCount')
                ->setParameter('tags', $tags)
                ->setParameter('tagCount', count($tags));
        }
        if ($gameId) {
            $qb->innerJoin('a.gameSystem', 'g')
                ->andWhere('g.id = (:gameId)')
                ->setParameter('gameId', $gameId);
        }
        $paginator = new Paginator($qb, true);
        return ['results' => $qb->orderBy('a.id', 'DESC')->getQuery()->getResult(), 'totalCount' => $paginator->count()];
    }

    public function getTagsAndAuthor($armyJson)
    {
        $createdByHydrated = $this->userRepository->find($this->getIdNumberFromString($armyJson->createdBy));
        $armyJson->createdBy = json_decode($this->serializer->serialize($createdByHydrated, 'json', ['groups' => 'user_public']));
        foreach ($armyJson->tags as $index => $tag) {
            $tagObj = $this->tagRepository->find($this->getIdNumberFromString($tag));
            $armyJson->tags[$index] = json_decode($this->serializer->serialize($tagObj, 'json', ['groups' => 'base_info']));
        }
        return $armyJson;
    }

    public function createArmy($data, $user): Army
    {
        $newArmy = new Army();
        $newArmy->setDescription($data['description']);
        $newArmy->setName($data['name']);
        $newArmy->setGameSystem($data['game']);
        if (isset($data['shortDescription'])) {
            $newArmy->setShortDescription($data['shortDescription']);
        }
        $newArmy->setCreatedBy($user);

        foreach ($data['tags'] as $tag) {
            $tagFound = $this->tagRepository->find($tag);
            if ($tagFound !== null) {
                $newArmy->addTag($tagFound);
            }
        }

        if ($newArmy->getCreatedBy() === $newArmy->getGameSystem()->getCreatedBy()) {
            $tagFound = $this->tagRepository->findOneBy(['name' => 'Official']);
            $newArmy->addTag($tagFound);
        }

        $this->save($newArmy, true);
        return $newArmy;
    }

    public function save(Army $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    protected function getIdNumberFromString($idString): int
    {
        $idExploded = explode('/', $idString);
        return intval(end($idExploded));
    }
}
