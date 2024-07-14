<?php

declare(strict_types=1);

namespace App\Controller\Create\Unit;

use App\Controller\AppController;
use App\Entity\Unit;
use App\Entity\User;
use App\Form\GameCreation\UnitCreation\ApiUnitCreationFormType;
use App\Repository\ArmyRepository;
use App\Repository\GameSystemRepository;
use App\Repository\UnitRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

class ApiCreateUnitController extends AppController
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

    #[Route('/api/units/create', name: 'app_api_unit_creation_create', options: [
        'security' => 'private',
        'data' => [
            'name' => 'string',
            'description' => '?string',
            'gameId' => 'int',
            'armyId' => 'int',
            'modelCount' => 'int',
            'isHq' => 'bool',
            'pointsCost' => 'int',
            'weapons' => [['weaponId' => 'int'], ['quantity' => 'int']],
            'rules' => ['ruleId' => 'int'],
        ],
    ], methods: ['POST'])]
    public function createGame(Request $request): JsonResponse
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
        $armyId = $data['armyId'] ?? null;
        if ($armyId === null) {
            return $this->JsonBadRequest('Missing army id');
        }
        $armyFound = $this->armyRepository->find($armyId);
        if ($armyFound === null) {
            return $this->JsonNotFound('No army found with this id');
        }
        if ($armyFound->getGameSystem()->getId() !== $gameFound->getId()) {
            return $this->JsonBadRequest('Bad army id');
        }

        $form = $this->createForm(ApiUnitCreationFormType::class, new Unit());
        $form->submit($data);
        if ($form->isSubmitted() && $form->isValid()) {
            $data['army'] = $armyFound;
            $newUnit = $this->unitRepository->createUnit($data, $user);
            return $this->jsonSuccess($this->serializer->serialize($newUnit, 'json', ['groups' => ['game_armies_info', 'base_info']]), 'Unit created', Response::HTTP_CREATED);
        }
        $errors = $this->getFormErrorsFormType($form);
        return $this->jsonBadRequest($errors);
    }
}
