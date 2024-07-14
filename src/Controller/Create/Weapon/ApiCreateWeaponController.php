<?php

declare(strict_types=1);

namespace App\Controller\Create\Weapon;

use App\Controller\AppController;
use App\Entity\User;
use App\Repository\GameSystemRepository;
use App\Repository\WeaponRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

class ApiCreateWeaponController extends AppController
{
    private GameSystemRepository $gameSystemRepository;
    private WeaponRepository $weaponRepository;

    public function __construct(
        SerializerInterface $serializer,
        EntityManagerInterface $manager,
        GameSystemRepository $gameSystemRepository,
        WeaponRepository $weaponRepository,
    ) {
        parent::__construct($serializer, $manager);
        $this->gameSystemRepository = $gameSystemRepository;
        $this->weaponRepository = $weaponRepository;
    }

    #[Route('/api/weapons/create', name: 'app_api_weapon_creation_create', options: [
        'security' => 'private',
        'data' => [
            'name' => 'string',
            'description' => '?string',
            'gameId' => 'int',
            'stats' => [['statId' => 'int'], ['value' => 'int']],
            'specialRules' => 'int[]',
        ],
    ], methods: ['POST'])]
    public function createGame(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        /** @var User $user */
        $user = $this->checkIfUserIsGameCreator();
        $gameId = $data['gameId'] ?? null;
        $name = $data['name'] ?? null;
        $stats = $data['stats'] ?? null;
        if ($gameId === null || $name === null || $stats === null) {
            return $this->JsonBadRequest('Missing data');
        }
        $gameFound = $this->gameSystemRepository->find($gameId);
        if ($gameFound === null) {
            return $this->JsonNotFound('No game found with this id');
        }
        if ($user->getId() !== $gameFound->getCreatedBy()->getId()) {
            return $this->JsonUnauthorized('Unauthorized');
        }

        try {
            $data['game'] = $gameFound;
            $newWeapon = $this->weaponRepository->createWeapon($data, $user);
            return $this->jsonSuccess($this->serializer->serialize($newWeapon, 'json', ['groups' => ['game_armies_info', 'base_info']]), 'Weapon created', Response::HTTP_CREATED);
        } catch (\Error $e) {
            return $this->jsonBadRequest(['message' => $e->getMessage(), 'trace' => $e->getTrace()]);
        }
    }
}
