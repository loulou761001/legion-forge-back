<?php

declare(strict_types=1);

namespace App\Controller\Create\Game;

use App\Controller\AppController;
use App\Repository\GameSystemRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

class ApiCheckGameNameController extends AppController
{
    private GameSystemRepository $gameSystemRepository;
    public function __construct(
        SerializerInterface $serializer,
        EntityManagerInterface $manager,
        GameSystemRepository $gameSystemRepository,
    ) {
        parent::__construct($serializer, $manager);
        $this->gameSystemRepository = $gameSystemRepository;
    }

    #[Route('/api/game_creation/check_name', name: 'app_api_game_creation_check_name', options: [
        'security' => 'private',
        'data' => [
            'name' => 'string',
        ],
    ], methods: ['POST'])]
    public function checkGameName(Request $request): JsonResponse
    {
        $this->checkIfUserIsGameCreator();
        $data = json_decode($request->getContent(), true);
        $name = $data['name'];
        if ($name === null || gettype($name) !== 'string') {
            $this->jsonBadRequest('Missing name in request');
        }
        $exists = $this->gameSystemRepository->checkIfGameNameExists($name);
        return $this->jsonSuccess(['exists' => $exists]);
    }
}
