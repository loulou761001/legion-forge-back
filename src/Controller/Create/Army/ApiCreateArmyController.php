<?php

declare(strict_types=1);

namespace App\Controller\Create\Army;

use App\Controller\AppController;
use App\Entity\Army;
use App\Entity\User;
use App\Form\GameCreation\UnitCreation\ApiArmyCreationFormType;
use App\Repository\ArmyRepository;
use App\Repository\GameSystemRepository;
use App\Repository\UnitRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

class ApiCreateArmyController extends AppController
{
    private GameSystemRepository $gameSystemRepository;
    private UnitRepository $unitRepository;
    private ArmyRepository $armyRepository;

    public function __construct(
        SerializerInterface $serializer,
        EntityManagerInterface $manager,
        GameSystemRepository $gameSystemRepository,
        UnitRepository $unitRepository,
        ArmyRepository $armyRepository,
    ) {
        parent::__construct($serializer, $manager);
        $this->gameSystemRepository = $gameSystemRepository;
        $this->unitRepository = $unitRepository;
        $this->armyRepository = $armyRepository;
    }

    #[Route('/api/armies/create', name: 'app_api_army_creation_create', options: [
        'security' => 'private',
        'data' => [
            'name' => 'string',
            'description' => 'string',
            'shortDescription' => '?string',
            'gameId' => 'int',
            'tags' => ['int'],
        ],
    ], methods: ['POST'])]
    public function createArmy(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        /** @var User $user */
        $user = $this->checkIfUserIsGameCreator();
        $gameId = $data['gameId'] ?? null;
        if ($gameId === null) {
            return $this->JsonBadRequest('Missing game id');
        }
        $gameFound = $this->gameSystemRepository->find($gameId);
        if ($gameFound === null) {
            return $this->JsonNotFound('No game found with this id');
        }
        if ($user->getId() !== $gameFound->getCreatedBy()->getId()) {
            return $this->JsonUnauthorized('Unauthorized');
        }

        $form = $this->createForm(ApiArmyCreationFormType::class, new Army());
        $form->submit($data);
        if ($form->isSubmitted() && $form->isValid()) {
            $data['game'] = $gameFound;
            $newArmy = $this->armyRepository->createArmy($data, $user);
            return $this->jsonSuccess($this->serializer->serialize($newArmy, 'json', ['groups' => ['game_armies_info', 'base_info']]), 'Unit created', Response::HTTP_CREATED);
        }
        $errors = $this->getFormErrorsFormType($form);
        return $this->jsonBadRequest($errors);
    }
}
