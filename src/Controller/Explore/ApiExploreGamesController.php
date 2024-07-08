<?php

declare(strict_types=1);

namespace App\Controller\Explore;

use App\Controller\AppController;
use App\Repository\ArmyRepository;
use App\Repository\GameSystemRepository;
use App\Repository\MediaObjectsRepository;
use App\Repository\WeaponRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

class ApiExploreGamesController extends AppController
{
    private $armyRepository;
    private $gameSystemRepository;
    private $weaponRepository;
    private $mediaObjectsRepository;
    public function __construct(
        SerializerInterface $serializer,
        EntityManagerInterface $manager,
        ArmyRepository $armyRepository,
        GameSystemRepository $gameSystemRepository,
        MediaObjectsRepository $mediaObjectsRepository,
        WeaponRepository $weaponRepository
    ) {
        parent::__construct($serializer, $manager);
        $this->armyRepository = $armyRepository;
        $this->gameSystemRepository = $gameSystemRepository;
        $this->mediaObjectsRepository = $mediaObjectsRepository;
        $this->weaponRepository = $weaponRepository;
    }

    #[Route('/api/games/explore', name: 'app_api_games_explore', options: [
        'security' => 'private',
        'data' => [
            'tags' => 'Array',
            'game' => 'int',
            'page' => 'int',
        ],
    ], methods: ['POST'])]
    public function exploreGames(Request $request): JsonResponse
    {
        $this->checkIfUserIsActive();
        $data = json_decode($request->getContent(), true);
        $queryResult = $this->gameSystemRepository->findGamesWithTags($data['tags'], $data['page'] ?? 1);
        $games = $queryResult['results'];
        $totalCount = $queryResult['totalCount'];
        $result = [];
        foreach ($games as $game) {
            $gameHydrated = json_decode($this->serializer->serialize($game, 'json', ['groups' => 'explore_info']));
            $gameHydrated = $this->gameSystemRepository->getTagsAndAuthor($gameHydrated);
            $result[] = $gameHydrated;
        }

        return $this->jsonSuccess(['collection' => $result, 'totalCount' => $totalCount]);
    }

    #[Route('/api/games/explore/details/{gameSlug}', name: 'app_api_games_explore_details', options: [
        'security' => 'private',
    ], methods: ['GET'])]
    public function exploreGamesDetails(Request $request, string $gameSlug): JsonResponse
    {
        $this->checkIfUserIsActive();
        $game = $this->gameSystemRepository->findOneBy(['slug' => $gameSlug]);
        if ($game === null) {
            return $this->jsonNotFound('Game');
        }

        $userIsAuthor = $this->getUser()->getId() === $game->getCreatedBy()->getId();
        $gameHydrated = json_decode($this->serializer->serialize($game, 'json', ['groups' => ['details_info', 'user_public']]));
        return $this->jsonSuccess(json_encode($gameHydrated));
    }
}
