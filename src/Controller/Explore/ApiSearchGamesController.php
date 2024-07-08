<?php

declare(strict_types=1);

namespace App\Controller\Explore;

use App\Controller\AppController;
use App\Repository\GameSystemRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

class ApiSearchGamesController extends AppController
{
    private $gameSystemRepository;
    public function __construct(
        SerializerInterface $serializer,
        EntityManagerInterface $manager,
        GameSystemRepository $gameSystemRepository
    ) {
        parent::__construct($serializer, $manager);
        $this->gameSystemRepository = $gameSystemRepository;
    }

    #[Route('/api/games/search', name: 'app_api_games_search', options: [
        'security' => 'private',
        'data' => ['searchValue' => 'string'],
    ], methods: ['POST'])]
    public function searchGames(Request $request): JsonResponse
    {
        $this->checkIfUserIsActive();
        $data = json_decode($request->getContent(), true);
        $searchValue = $data['searchValue'] ?? '';
        $games = $this->gameSystemRepository->searchGame($searchValue);
        $result = [];
        foreach ($games as $game) {
            $gameHydrated = json_decode($this->serializer->serialize($game, 'json', ['groups' => 'base_info']));
            $result[] = $gameHydrated;
        }

        return $this->jsonSuccess($result);
    }
}
